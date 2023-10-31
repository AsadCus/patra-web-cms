<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Chat;
use App\Models\User;
use App\Models\Driver;
use App\Models\Source;
use App\Models\Ticket;
use App\Mail\SendEmail;
use App\Models\Pemohon;
use App\Models\Vehicle;
use App\Models\Category;
use App\Models\Division;
use App\Models\Priority;
use App\Models\Province;
use App\Models\Attachment;
use App\Models\FileUpload;
use App\Models\DetailTicket;
use Illuminate\Http\Request;
use App\Models\TicketHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class OmniController extends Controller
{
    public function index(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })
        ->whereHas('detailTicket', function ($query) {
            $query->whereNotNull('source_id');
        })
        ->latest()->get();

        return view('admin.pages.omnis.index', compact(
            'tickets',
        ));
    }

    public function create(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })->latest()->get();

        $categories = Category::where('status', 1)->get();
        $vehicles = Vehicle::where('status', 1)->get();
        $drivers = Driver::where('status', 1)->get();
        $phoneNumbers = Pemohon::select('phone_number')
            ->groupBy('id', 'phone_number')
            ->orderBy('id', 'DESC')
            ->where('status', 1)
            ->get();
        $emails = Pemohon::select('email')
            ->groupBy('id', 'email')
            ->orderBy('id', 'DESC')
            ->where('status', 1)
            ->get();
        $sources = Source::where('status', 1)->get();
        $provinces = Province::all();
        return view('admin.pages.tickets.create', compact(
            'tickets',
            'categories',
            'vehicles',
            'drivers',
            'phoneNumbers',
            'emails',
            'provinces',
            'sources',
        ));
    }

    public function store(Request $request){
        try {
            DB::beginTransaction();

            $request->validate([
                'category_id' => 'required',
                'subject' => 'required',
                'content' => 'required',
            ]);

            $pemohonData = [
                'driver_id' => $request['driver_id'],
                'name' => $request['name'],
                'email' => $request['email'],
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
            ];

            $pemohon = Pemohon::create($pemohonData);

            $category = Category::find($request['category_id']);

            $deadline = Carbon::now()->addHours($request['range_time'])->format('Y-m-d H:i:s');

            $array = [
                'ticket_code' => $category->acronym . date('dmy') . (Ticket::count() + 1),
                'category_id' => $request['category_id'],
                'pemohon_id' => $pemohon->id,
                'range_time' => $deadline,
                'start_time' => now(),
            ];

            $ticket = Ticket::create($array);

            $fileUpload = null;

            if ($request->hasFile('attachment')) {
                $fileUpload = FileUpload::create([
                    'name' => 'tickets',
                    'table_ref' => 'users',
                    'pk_ref' => 'id',
                ]);

                foreach ($request->file('attachment') as $attachment) {
                    $fileNameWithoutExtension = pathinfo($attachment->getClientOriginalName(), PATHINFO_FILENAME);
                    $fileExtension = $attachment->getClientOriginalExtension();
                    $fileHash = hash('sha256', $fileNameWithoutExtension);
                    $fileName = date('YmdHis') . '-' . $fileHash . '.' . $fileExtension;
                    $publicPath = public_path('attachments/tickets/');
                    $filePath = url('/attachments/tickets/');
                    $attachment->move($publicPath, $fileName);

                    Attachment::create([
                        'file_upload_id' => $fileUpload->id,
                        'file_name' => $fileNameWithoutExtension . '.' . $fileExtension,
                        'file_path' => $filePath,
                        'file_hash' => $fileName,
                    ]);
                }
            }

            $array2 = [
                'ticket_id' => $ticket->id,
                'subject' => $request['subject'],
                'content' => $request['content'],
                'location' => $request['location'],
                'location_details' => $request['location_details'],
                'lat' => $request['lat'],
                'long' => $request['long'],
                'province_id' => $request['province'],
                'file_upload_id' => optional($fileUpload)->id,
                'number_plate' => $request['number_plate'],
                'driver_code' => $request['driver_code'],
            ];

            DetailTicket::create($array2);

            $array3 = [
                'ticket_id' => $ticket->id,
                'added_by' => Auth::id(),
                'status' => 1,
                'activity_id' => 1,
                'time_in' => now(),
                'time_out' => null,
                'notes' => null,
            ];

            TicketHistory::create($array3);

            DB::commit();

            if ($request->has('email')) {
                $dataEmail = [
                    'email' => $request['email'],
                    'ticket_code' => $ticket['ticket_code'],
                    'name' => $pemohon['name'],
                ];
                Mail::to($request['email'])->send(new SendEmail($dataEmail));
            }

            return redirect()->route('admin.ticket.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function show($id){
        $ticket = Ticket::find($id);
        $drivers = User::where('status', 1)->where('role_id', 5)->get();
        $divisions = Division::where('status', 1)->get();
        $ticketHistory = TicketHistory::where('ticket_id', $id)->orderBy('created_at', 'DESC')->first();
        $chats = Chat::where('ticket_id', $id)->get();

        if ($ticketHistory) {
            if ($ticketHistory->activity_id == 2) {
                if ($ticketHistory->division_id == auth()->user()->division_id) {
                    $ticketHistory->update([
                        'read_at' => now(),
                        'read_by' => auth()->user()->id,
                    ]);
                }
            } else {
                if (in_array(auth()->user()->role_id, [1, 2, 3])) {
                    $ticketHistory->update([
                        'read_at' => now(),
                        'read_by' => auth()->user()->id,
                    ]);
                }
            }
        }

        $latestTicketHistory = $ticket->ticketHistories()
        ->where('status', 1)
        ->latest()
        ->first();

        $comments = $ticket->ticketHistories()
        ->where('activity_id', 3)
        ->get();

        $uniqueActivities = [];

        $filteredHistories = [];
        foreach ($ticket->ticketHistories as $ticketHistory) {
            if (!in_array($ticketHistory->activity_id, $uniqueActivities)) {
                $filteredHistories[] = $ticketHistory;
                $uniqueActivities[] = $ticketHistory->activity_id;
            }
        }

        $hasActivityId3 = false;

        foreach ($ticket->ticketHistories as $history) {
            if ($history->activity_id == 3) {
                $hasActivityId3 = true;
                break;
            }
        }

        $hasActivityId4 = false;

        foreach ($ticket->ticketHistories as $history) {
            if ($history->activity_id == 4) {
                $hasActivityId4 = true;
                break;
            }
        }

        $timelines = $ticket->ticketHistories()->latest()->get();

        $checkIfHasForwarding = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 2)->exists();
        $checkIfHasProcess = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 3)->exists();
        $checkIfHasDone = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 4)->exists();
        $checkIfHasClosed = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 5)->exists();
        $checkIfHasReopen = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 6)->exists();

        return view('admin.pages.tickets.show', compact(
            'ticket',
            'drivers',
            'divisions',
            'latestTicketHistory',
            'comments',
            'filteredHistories',
            'hasActivityId3',
            'hasActivityId4',
            'chats',
            'timelines',
            'checkIfHasForwarding',
            'checkIfHasProcess',
            'checkIfHasDone',
            'checkIfHasClosed',
            'checkIfHasReopen',
        ));
    }

    public function edit($id){
        $categories = Category::where('status', 1)->get();
        $priorities = Priority::all();
        $vehicles = Vehicle::where('status', 1)->get();
        $drivers = Driver::where('status', 1)->get();
        $ticket = Ticket::with('detailTicket', 'detailTicket.fileUpload', 'detailTicket.fileUpload.attachments')->find($id);
        return view('admin.pages.tickets.edit', compact(
            'categories',
            'priorities',
            'vehicles',
            'drivers',
            'ticket',
        ));
    }

    public function update(Request $request, $id){
        try {
            $ticket = Ticket::with('detailTicket', 'detailTicket.fileUpload', 'detailTicket.fileUpload.attachments')->find($id);

            $request->validate([
                'category_id' => 'required',
                'subject' => 'required',
                'content' => 'required',
            ]);

            $array = [
                'category_id' => $request['category_id'],
                'priority_id' => $request['priority_id'],
                'range_time' => $request['range_time'],
            ];

            $ticket->update($array);

            $detailTicket = DetailTicket::find($ticket->id);

            $fileUpload = FileUpload::find($detailTicket->id);

            if ($request->has('preloaded')) {
                $preloadedArray = $request->input('preloaded');

                $ticketPreloadedArray = $ticket->detailTicket->fileUpload->attachments->pluck('id')->toArray();

                $divArrays = array_diff($ticketPreloadedArray, $preloadedArray);
                foreach($divArrays as $divArray){
                    Attachment::find($divArray)->update([
                        'status' => 0,
                    ]);
                }
            }

            if($request->has('attachment')){
                foreach ($request->file('attachment') as $attachment) {
                    $originalFileName = $attachment->getClientOriginalName();

                    $fileNameWithoutExtension = pathinfo($originalFileName, PATHINFO_FILENAME);

                    $fileName = date('YmdHis') . '-' . $originalFileName;
                    $publicPath = public_path('attachments/tickets/');
                    $filePath = url('/attachments/tickets/');

                    $fileHash = hash('sha256', $fileNameWithoutExtension);
                    $fileExtension = $attachment->getClientOriginalExtension();
                    $attachment->move($publicPath, $fileHash . '.' . $fileExtension);
                    Attachment::create([
                        'file_upload_id' => $ticket->fileUpload->id,
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'file_hash' => $fileHash . '.' . $fileExtension,
                    ]);
                }
            }

            $array3 = [
                'subject' => $request['subject'],
                'content' => $request['content'],
                'location' => $request['location'],
                'location_details' => $request['location_details'],
                'lat' => $request['lat'],
                'long' => $request['long'],
                'file_upload_id' => $fileUpload->id,
                'number_plate' => $request['number_plate'],
                'driver_code' => $request['driver_code'],
            ];

            $detailTicket->update($array3);

            return redirect()->route('admin.ticket.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            $ticket = Ticket::find($id);

            $ticket->update([
                'status' => 0,
            ]);

            return redirect()->route('admin.ticket.index')->with('error', 'Data has been deleted successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
