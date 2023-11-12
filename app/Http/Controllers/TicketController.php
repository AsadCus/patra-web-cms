<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Chat;
use App\Models\User;
use App\Helpers\Email;
use GuzzleHttp\Client;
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
use App\Models\DraftTicket;
use App\Models\DetailTicket;
use Illuminate\Http\Request;
use App\Models\ActionHistory;
use App\Models\TicketHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class TicketController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete', 'open', 'forwading', 'process', 'done', 'closed', 'reopen']);
        $this->middleware('permission:ticket-index')->only('index');
        $this->middleware('permission:ticket-create')->only('create');
        $this->middleware('permission:ticket-show')->only('show');
        $this->middleware('permission:ticket-edit')->only('edit');
        $this->middleware('permission:ticket-delete')->only('delete');
        $this->middleware('permission:ticket-open')->only('open');
        $this->middleware('permission:ticket-forwading')->only('forwading');
        $this->middleware('permission:ticket-process')->only('process');
        $this->middleware('permission:ticket-done')->only('done');
        $this->middleware('permission:ticket-closed')->only('closed');
        $this->middleware('permission:ticket-reopen')->only('reopen');
    }

    /* ---------------------------- draft --------------------------- */
    public function saveDraft(Request $request){
        dd($request);
        $request->validate([
            'user_id' => 'nullable',
            'category_id' => 'nullable',
            'number_plate' => 'nullable',
            'driver_code' => 'nullable',
            'subject' => 'nullable',
            'content' => 'nullable',
            'location' => 'nullable',
            'lat' => 'nullable',
            'long' => 'nullable',
            'province' => 'nullable',
            'city' => 'nullable',
            'district' => 'nullable',
            'subdistrict' => 'nullable',
            'location_details' => 'nullable',
            'email' => 'nullable',
            'name' => 'nullable',
            'phone_number' => 'nullable',
            'gender' => 'nullable',
        ]);

        DraftTicket::create([
            'user_id' => $request['user_id'],
            'category_id' => $request['category_id'],
            'number_plate' => $request['number_plate'],
            'driver_code' => $request['driver_code'],
            'subject' => $request['subject'],
            'content' => $request['content'],
            'location' => $request['location'],
            'lat' => $request['lat'],
            'long' => $request['long'],
            'province' => $request['province'],
            'city' => $request['city'],
            'district' => $request['district'],
            'subdistrict' => $request['subdistrict'],
            'location_details' => $request['location_details'],
            'email' => $request['email'],
            'name' => $request['name'],
            'phone_number' => $request['phone_number'],
            'gender' => $request['gender'],
        ]);

        return response()->json(['message' => 'Draft ticket saved successfully'], 201);
    }

    /* ---------------------------- get subcategories --------------------------- */
    public function getSubcategories($categoryID){
        $subcategories = Category::where('ref_id', $categoryID)->get();
        return response()->json($subcategories);
    }

    /* ---------------------------- get user by email --------------------------- */
    public function getUserEmails(Request $request){
        $term = $request['term'];
        $userEmail = Pemohon::where('email', 'like', "%$term%")->groupBy('id', 'email')->orderBy('id', 'DESC')->pluck('email')->first();

        if (!$userEmail) {
            $userEmail = User::where('email', 'like', "%$term%")->where('role_id', '5')->groupBy('id', 'email')->orderBy('id', 'DESC')->pluck('email')->first();
        }

        return response()->json(['email' => $userEmail]);
    }

    public function getUserByEmail(Request $request){
        $user = Pemohon::where('email', $request['email'])->first();

        if (!$user) {
            $user = User::where('email', $request['email'])->first();
        }

        return response()->json($user);
    }

    /* ---------------------------- get user by phone number --------------------------- */
    public function getUserPhoneNumbers(Request $request){
        $term = $request['term'];
        $userPhoneNumber = Pemohon::where('phone_number', 'like', "%$term%")->groupBy('id', 'phone_number')->orderBy('id', 'DESC')->pluck('phone_number')->first();

        if (!$userPhoneNumber) {
            $userPhoneNumber = User::where('phone_number', 'like', "%$term%")->groupBy('id', 'phone_number')->orderBy('id', 'DESC')->pluck('phone_number')->first();
        }

        return response()->json(['phone_number' => $userPhoneNumber]);
    }

    public function getUserByPhoneNumber(Request $request){
        $user = Pemohon::where('phone_number', $request['phone_number'])->first();

        if (!$user) {
            $user = User::where('phone_number', $request['phone_number'])->first();
        }

        return response()->json($user);
    }

    /* ---------------------------- get user by driver code --------------------------- */
    public function getUserByDriverCode(Request $request){
        $driver = Driver::where('id', $request['id'])->first();

        if ($driver) {
            $user = User::find($driver->user_id);
        } else {
            $user = Pemohon::where('driver_id', $request['id'])->first();
        }

        return response()->json($user);
    }

    public function open(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1)->where('activity_id', 1);
        })->latest()->get();

        return view('admin.pages.tickets.open', compact('tickets'));
    }

    public function forwarding(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1)->where('activity_id', 2);
        })->latest()->get();

        return view('admin.pages.tickets.forwarding', compact(
            'tickets',
        ));
    }

    public function postForwarding2(Request $request, $id){
        try {
            $activeTab = $request->input('active_tab');

            if ($activeTab === 'process-list-item') {
                $request->validate([
                    'notes' => 'required',
                ]);

                $ticket = Ticket::with('pemohon')->find($id);

                $ticketHistory = TicketHistory::where('ticket_id', $id)
                    ->orderBy('created_at', 'DESC')
                    ->first();

                $ticketHistory->update([
                    'status' => 0,
                    'time_out' => now(),
                ]);

                $array = [
                    'ticket_id' => $id,
                    'division_id' => $ticketHistory ? $ticketHistory->division_id : null,
                    'added_by' => Auth::id(),
                    'status' => 1,
                    'activity_id' => 3,
                    'time_in' => now(),
                    'time_out' => null,
                    'notes' => $request['notes'],
                ];

                TicketHistory::create($array);

                
                if ($ticket->pemohon['email']) {
                    $dataEmail = [
                        'subject' => 'Process ticket dengan code ' . $ticket['ticket_code'],
                        'email' => $ticket->pemohon['email'],
                        'ticket_code' => $ticket['ticket_code'],
                        'name' => $ticket->pemohon['name'],
                        'url' => route('admin.ticket.show', $ticket->id),
                        'logo' => asset('PRIMA2.png'),
                    ];
                    
                    if (env('APP_SEND_EMAIL') == true) {
                        Mail::to($ticket->pemohon['email'])->send(new SendEmail($dataEmail));
                    }
                }

                return back()->with('success', 'Data has been edited successfully at ' . now());
            } elseif ($activeTab === 'forwarding-list-item') {
                $ticket = Ticket::with('pemohon')->find($id);

                $ticketHistory = TicketHistory::where('ticket_id', $id)
                    ->orderBy('created_at', 'DESC')
                    ->first();

                if ($ticketHistory) {
                    $ticketHistory->update([
                        'status' => 0,
                        'time_out' => now(),
                    ]);
                }

                $array = [
                    'ticket_id' => $id,
                    'added_by' => Auth::id(),
                    'division_id' => $request['division_id'],
                    'status' => 1,
                    'activity_id' => 2,
                    'time_in' => now(),
                    'time_out' => null,
                    'notes' => $request['notes'],
                ];

                $ticketHistory2 = TicketHistory::create($array);

                if ($ticket->pemohon['email']) {
                    $dataEmail = [
                        'subject' => 'Forwarding ticket dengan code ' . $ticket['ticket_code'] . ' ke ' . $ticketHistory2->division->name,
                        'email' => $ticket->pemohon['email'],
                        'ticket_code' => $ticket['ticket_code'],
                        'name' => $ticket->pemohon['name'],
                        'url' => route('admin.ticket.show', $ticket->id),
                        'logo' => asset('PRIMA2.png'),
                    ];
                    
                    if (env('APP_SEND_EMAIL') == true) {
                        Mail::to($ticket->pemohon['email'])->send(new SendEmail($dataEmail));
                    }
                }

                return back()->with('success', 'Data has been edited successfully at ' . now());
            } elseif ($activeTab === 'assign-to-list-item') {
                $ticket = Ticket::with('pemohon')->find($id);

                $ticketHistory = TicketHistory::where('ticket_id', $id)
                    ->orderBy('created_at', 'DESC')
                    ->first();

                if ($ticketHistory) {
                    $ticketHistory->update([
                        'status' => 0,
                        'time_out' => now(),
                    ]);
                }

                $array = [
                    'ticket_id' => $id,
                    'division_id' => Auth::user()->division_id,
                    'added_by' => Auth::id(),
                    'user_id' => $request['user_id'],
                    'status' => 1,
                    'activity_id' => 2,
                    'time_in' => now(),
                    'time_out' => null,
                    'notes' => $request['notes'],
                ];

                $ticketHistory2 = TicketHistory::create($array);

                if ($ticket->pemohon['email']) {
                    $dataEmail = [
                        'subject' => 'Assign to ticket dengan code ' . $ticket['ticket_code'] . ' ke ' . $ticketHistory2->user->driver->driver_code . ' - ' . $ticketHistory2->user->name,
                        'email' => $ticket->pemohon['email'],
                        'ticket_code' => $ticket['ticket_code'],
                        'name' => $ticket->pemohon['name'],
                        'url' => route('admin.ticket.show', $ticket->id),
                        'logo' => asset('PRIMA2.png'),
                    ];
                    
                    if (env('APP_SEND_EMAIL') == true) {
                        Mail::to($ticket->pemohon['email'])->send(new SendEmail($dataEmail));
                    }
                }

                return back()->with('success', 'Data has been successfully forwarded to ' . $ticketHistory2->user->name . ' at ' . now());
            }else{
                return back();
            }

        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    /* ------------------------------ post process ------------------------------ */
    public function postProcess(Request $request, $id){
        try {
            DB::beginTransaction();

            $request->validate([
                'notes' => 'required',
            ]);

            $ticket = Ticket::with('pemohon')->find($id);

            $oldTicketHistory = TicketHistory::where('ticket_id', $id)->orderBy('created_at', 'DESC')->first();

            $oldTicketHistory->update([
                'status' => 0,
                'time_out' => now(),
            ]);

            $arrayTicketHistory = [
                'ticket_id' => $id,
                'division_id' => $oldTicketHistory ? $oldTicketHistory->division_id : null,
                'added_by' => Auth::id(),
                'status' => 1,
                'activity_id' => 3,
                'time_in' => now(),
                'time_out' => null,
                'notes' => $request['notes'],
            ];

            $newTicketHistory = TicketHistory::create($arrayTicketHistory);

            if ($newTicketHistory) {
                if ($request['emails']) {
                    foreach ($request['emails'] as $email) {
                        $user = User::find($email);
    
                        $dataEmail = [
                            'email' => $user->email,
                            'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' sedang diprocess.',
                            'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' sedang diprocess.',
                            'ticketCode' => $ticket['ticket_code'],
                            'desc' => $newTicketHistory->notes,
                            'executionDate' => $newTicketHistory['time_in'],
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'url' => route('admin.ticket.show', $ticket->id),
                        ];
                        
                        Mail::to($user->email)->send(new SendEmail($dataEmail));

                        $arrayActionHistory = [
                            'ticket_id' => $id,
                            'ticket_history_id' => $newTicketHistory->id,
                            'action_id' => 3,
                            'email' => $user->email,
                            'message' => $newTicketHistory->notes,
                        ];
            
                        ActionHistory::create($arrayActionHistory);
                    }
                }
                
                if ($ticket->pemohon['email']) {
                    $dataEmail = [
                        'email' => $ticket->pemohon['email'],
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' sedang diprocess.',
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' sedang diprocess.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->notes,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to($ticket->pemohon['email'])->send(new SendEmail($dataEmail));
                }

                if (auth()->user()->email) {
                    $dataEmail = [
                        'email' => auth()->user()->email,
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' sedang diprocess.',
                            'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' sedang diprocess.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->content,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                }
            }

            DB::commit();

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* ----------------------------- post forwarding ---------------------------- */
    public function postForwarding(Request $request, $id){
        try {
            DB::beginTransaction();

            $request->validate([
                'notes' => 'required',
            ]);

            $ticket = Ticket::with('pemohon')->find($id);

            $oldTicketHistory = TicketHistory::where('ticket_id', $id)->orderBy('created_at', 'DESC')->first();

            $oldTicketHistory->update([
                'status' => 0,
                'time_out' => now(),
            ]);

            $arrayTicketHistory = [
                'ticket_id' => $id,
                'division_id' => $request['division_id'],
                'added_by' => Auth::id(),
                'status' => 1,
                'activity_id' => 2,
                'time_in' => now(),
                'time_out' => null,
                'notes' => $request['notes'],
            ];

            $newTicketHistory = TicketHistory::create($arrayTicketHistory);

            if ($newTicketHistory) {
                if ($request['emails']) {
                    foreach ($request['emails'] as $email) {
                        $user = User::find($email);
    
                        $dataEmail = [
                            'email' => $user->email,
                            'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                            'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                            'ticketCode' => $ticket['ticket_code'],
                            'desc' => $newTicketHistory->notes,
                            'executionDate' => $newTicketHistory['time_in'],
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'url' => route('admin.ticket.show', $ticket->id),
                        ];
                        
                        Mail::to($user->email)->send(new SendEmail($dataEmail));

                        $arrayActionHistory = [
                            'ticket_id' => $id,
                            'ticket_history_id' => $newTicketHistory->id,
                            'action_id' => 3,
                            'email' => $user->email,
                            'message' => $newTicketHistory->notes,
                        ];
            
                        ActionHistory::create($arrayActionHistory);
                    }
                }

                if ($request['division_id']) {
                    $users = User::where('division_id', $request['division_id'])->get();
                    foreach ($users as $user) {
    
                        $dataEmail = [
                            'email' => $user->email,
                            'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                            'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                            'ticketCode' => $ticket['ticket_code'],
                            'desc' => $newTicketHistory->notes,
                            'executionDate' => $newTicketHistory['time_in'],
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'url' => route('admin.ticket.show', $ticket->id),
                        ];
                        
                        Mail::to($user->email)->send(new SendEmail($dataEmail));
                    }
                }
                
                if ($ticket->pemohon['email']) {
                    $dataEmail = [
                        'email' => $ticket->pemohon['email'],
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->notes,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to($ticket->pemohon['email'])->send(new SendEmail($dataEmail));
                }

                if (auth()->user()->email) {
                    $dataEmail = [
                        'email' => auth()->user()->email,
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->content,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                }
            }

            DB::commit();

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* ----------------------------- post assign to ---------------------------- */
    public function postAssignTo(Request $request, $id){
        try {
            DB::beginTransaction();

            $request->validate([
                'notes' => 'required',
            ]);

            $ticket = Ticket::with('pemohon')->find($id);

            $oldTicketHistory = TicketHistory::where('ticket_id', $id)->orderBy('created_at', 'DESC')->first();

            $oldTicketHistory->update([
                'status' => 0,
                'time_out' => now(),
            ]);

            $arrayTicketHistory = [
                'ticket_id' => $id,
                'user_id' => $request['user_id'],
                'division_id' => $oldTicketHistory ? $oldTicketHistory->division_id : null,
                'added_by' => Auth::id(),
                'status' => 1,
                'activity_id' => 2,
                'time_in' => now(),
                'time_out' => null,
                'notes' => $request['notes'],
            ];

            $newTicketHistory = TicketHistory::create($arrayTicketHistory);

            if ($newTicketHistory) {
                if ($request['emails']) {
                    foreach ($request['emails'] as $email) {
                        $user = User::find($email);
    
                        $dataEmail = [
                            'email' => $user->email,
                            'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                            'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                            'ticketCode' => $ticket['ticket_code'],
                            'desc' => $newTicketHistory->notes,
                            'executionDate' => $newTicketHistory['time_in'],
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'url' => route('admin.ticket.show', $ticket->id),
                        ];
                        
                        Mail::to($user->email)->send(new SendEmail($dataEmail));

                        $arrayActionHistory = [
                            'ticket_id' => $id,
                            'ticket_history_id' => $newTicketHistory->id,
                            'action_id' => 3,
                            'email' => $user->email,
                            'message' => $newTicketHistory->notes,
                        ];
            
                        ActionHistory::create($arrayActionHistory);
                    }
                }

                if ($request['user_id']) {
                    $user = User::find($request['user_id']);

                    $dataEmail = [
                        'email' => $user->email,
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->notes,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to($user->email)->send(new SendEmail($dataEmail));
                }

                if ($ticket->pemohon['email']) {
                    $dataEmail = [
                        'email' => $ticket->pemohon['email'],
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->notes,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to($ticket->pemohon['email'])->send(new SendEmail($dataEmail));
                }

                if (auth()->user()->email) {
                    $dataEmail = [
                        'email' => auth()->user()->email,
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' diforwarding ke ' . $newTicketHistory->division->name . '.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->content,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                }
            }

            DB::commit();

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* ------------------------------ post done ------------------------------ */
    public function postDone(Request $request, $id){
        try {
            DB::beginTransaction();

            $request->validate([
                'notes' => 'required',
            ]);

            $ticket = Ticket::with('pemohon')->find($id);

            $oldTicketHistory = TicketHistory::where('ticket_id', $id)->orderBy('created_at', 'DESC')->first();

            $oldTicketHistory->update([
                'status' => 0,
                'time_out' => now(),
            ]);

            $arrayTicketHistory = [
                'ticket_id' => $id,
                'division_id' => $oldTicketHistory ? $oldTicketHistory->division_id : null,
                'added_by' => Auth::id(),
                'status' => 1,
                'activity_id' => 4,
                'time_in' => now(),
                'time_out' => null,
                'notes' => $request['notes'],
            ];

            $newTicketHistory = TicketHistory::create($arrayTicketHistory);

            if ($newTicketHistory) {
                if ($request['emails']) {
                    foreach ($request['emails'] as $email) {
                        $user = User::find($email);
    
                        $dataEmail = [
                            'email' => $user->email,
                            'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' done.',
                            'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' done.',
                            'ticketCode' => $ticket['ticket_code'],
                            'desc' => $newTicketHistory->notes,
                            'executionDate' => $newTicketHistory['time_in'],
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'url' => route('admin.ticket.show', $ticket->id),
                        ];
                        
                        Mail::to($user->email)->send(new SendEmail($dataEmail));

                        $arrayActionHistory = [
                            'ticket_id' => $id,
                            'ticket_history_id' => $newTicketHistory->id,
                            'action_id' => 3,
                            'email' => $user->email,
                            'message' => $newTicketHistory->notes,
                        ];
            
                        ActionHistory::create($arrayActionHistory);
                    }
                }
                
                if ($ticket->pemohon['email']) {
                    $dataEmail = [
                        'email' => $ticket->pemohon['email'],
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' done.',
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' done.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->notes,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to($ticket->pemohon['email'])->send(new SendEmail($dataEmail));
                }

                if (auth()->user()->email) {
                    $dataEmail = [
                        'email' => auth()->user()->email,
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' done.',
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' done.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->content,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                }
            }

            DB::commit();

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* ------------------------------ post reopen ------------------------------ */
    public function postReopen(Request $request, $id){
        try {
            DB::beginTransaction();

            $request->validate([
                'notes' => 'required',
            ]);

            $ticket = Ticket::with('pemohon')->find($id);

            $oldTicketHistory = TicketHistory::where('ticket_id', $id)->orderBy('created_at', 'DESC')->first();

            $oldTicketHistory->update([
                'status' => 0,
                'time_out' => now(),
            ]);

            $arrayTicketHistory = [
                'ticket_id' => $id,
                'division_id' => $oldTicketHistory ? $oldTicketHistory->division_id : null,
                'added_by' => Auth::id(),
                'status' => 1,
                'activity_id' => 6,
                'time_in' => now(),
                'time_out' => null,
                'notes' => $request['notes'],
            ];

            $newTicketHistory = TicketHistory::create($arrayTicketHistory);

            if ($newTicketHistory) {
                if ($request['emails']) {
                    foreach ($request['emails'] as $email) {
                        $user = User::find($email);
    
                        $dataEmail = [
                            'email' => $user->email,
                            'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' direopen.',
                            'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' direopen.',
                            'ticketCode' => $ticket['ticket_code'],
                            'desc' => $newTicketHistory->notes,
                            'executionDate' => $newTicketHistory['time_in'],
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'url' => route('admin.ticket.show', $ticket->id),
                        ];
                        
                        Mail::to($user->email)->send(new SendEmail($dataEmail));

                        $arrayActionHistory = [
                            'ticket_id' => $id,
                            'ticket_history_id' => $newTicketHistory->id,
                            'action_id' => 3,
                            'email' => $user->email,
                            'message' => $newTicketHistory->notes,
                        ];
            
                        ActionHistory::create($arrayActionHistory);
                    }
                }
                
                if ($ticket->pemohon['email']) {
                    $dataEmail = [
                        'email' => $ticket->pemohon['email'],
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' direopen.',
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' direopen.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->notes,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to($ticket->pemohon['email'])->send(new SendEmail($dataEmail));
                }

                if (auth()->user()->email) {
                    $dataEmail = [
                        'email' => auth()->user()->email,
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' direopen.',
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' direopen.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->content,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                }
            }

            DB::commit();

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* ------------------------------ post closed ------------------------------ */
    public function postClosed(Request $request, $id){
        try {
            DB::beginTransaction();

            $request->validate([
                'notes' => 'required',
            ]);

            $ticket = Ticket::with('pemohon')->find($id);

            $oldTicketHistory = TicketHistory::where('ticket_id', $id)->orderBy('created_at', 'DESC')->first();

            $oldTicketHistory->update([
                'status' => 0,
                'time_out' => now(),
            ]);

            $arrayTicketHistory = [
                'ticket_id' => $id,
                'division_id' => $oldTicketHistory ? $oldTicketHistory->division_id : null,
                'added_by' => Auth::id(),
                'status' => 1,
                'activity_id' => 5,
                'time_in' => now(),
                'time_out' => null,
                'notes' => $request['notes'],
            ];

            $newTicketHistory = TicketHistory::create($arrayTicketHistory);

            if ($newTicketHistory) {
                if ($request['emails']) {
                    foreach ($request['emails'] as $email) {
                        $user = User::find($email);
    
                        $dataEmail = [
                            'email' => $user->email,
                            'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' diclosed.',
                            'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' diclosed.',
                            'ticketCode' => $ticket['ticket_code'],
                            'desc' => $newTicketHistory->notes,
                            'executionDate' => $newTicketHistory['time_in'],
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'url' => route('admin.ticket.show', $ticket->id),
                        ];
                        
                        Mail::to($user->email)->send(new SendEmail($dataEmail));

                        $arrayActionHistory = [
                            'ticket_id' => $id,
                            'ticket_history_id' => $newTicketHistory->id,
                            'action_id' => 3,
                            'email' => $user->email,
                            'message' => $newTicketHistory->notes,
                        ];
            
                        ActionHistory::create($arrayActionHistory);
                    }
                }
                
                if ($ticket->pemohon['email']) {
                    $dataEmail = [
                        'email' => $ticket->pemohon['email'],
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' diclosed.',
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' diclosed.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->notes,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to($ticket->pemohon['email'])->send(new SendEmail($dataEmail));
                }

                if (auth()->user()->email) {
                    $dataEmail = [
                        'email' => auth()->user()->email,
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'] . ' diclosed.',
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'] . ' diclosed.',
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $newTicketHistory->content,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                }
            }

            DB::commit();

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function process(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1)->where('activity_id', 3);
        })->latest()->get();

        return view('admin.pages.tickets.process', compact(
            'tickets',
        ));
    }

    public function done(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1)->where('activity_id', 4);
        })->latest()->get();

        return view('admin.pages.tickets.done', compact(
            'tickets',
        ));
    }

    public function closed(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1)->where('activity_id', 5);
        })->latest()->get();

        return view('admin.pages.tickets.closed', compact(
            'tickets',
        ));
    }

    public function reopen(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1)->where('activity_id', 6);
        })->latest()->get();

        return view('admin.pages.tickets.reopen', compact(
            'tickets',
        ));
    }

    public function postMessage(Request $request, $id){
        try {
            $request->validate([
                'content' => 'required',
            ]);

            $array = [
                'ticket_id' => $id,
                'user_id' => Auth::id(),
                'content' => $request['content'],
            ];

            Chat::create($array);

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function call(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })->latest()->get();

        return view('admin.pages.calls.index', compact(
            'tickets',
        ));
    }

    public function index(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })->latest()->get();

        return view('admin.pages.tickets.index', compact(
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
        
        $categories = Category::whereNull('ref_id')->where('status', 1)->get();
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

            $detailTicket = DetailTicket::create($array2);

            if(Auth::user()->role_id == 4){
                $array3 = [
                    'ticket_id' => $ticket->id,
                    'added_by' => Auth::id(),
                    'division_id' => Auth::user()->division->id,
                    'status' => 1,
                    'activity_id' => 1,
                    'time_in' => now(),
                    'time_out' => null,
                    'notes' => null,
                ];

                $newTicketHistory = TicketHistory::create($array3);
            }else{
                $array3 = [
                    'ticket_id' => $ticket->id,
                    'added_by' => Auth::id(),
                    'status' => 1,
                    'activity_id' => 1,
                    'time_in' => now(),
                    'time_out' => null,
                    'notes' => null,
                ];

                $newTicketHistory = TicketHistory::create($array3);
            }

            $client = new Client();
            $client->get('{{ env("APP_URL_PATRA") }}/api/pusher/ticket/store');

            if ($newTicketHistory) {
                if (auth()->user()->email) {
                    $dataEmail = [
                        'email' => auth()->user()->email,
                        'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'],
                        'title' => 'Ticket dengan code ' . $ticket['ticket_code'],
                        'ticketCode' => $ticket['ticket_code'],
                        'desc' => $detailTicket->content,
                        'executionDate' => $newTicketHistory['time_in'],
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'url' => route('admin.ticket.show', $ticket->id),
                    ];
                    
                    Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                }
    
                if ($pemohon->email) {
                    if ($request['email']) {
                        $dataEmail = [
                            'email' => $request['email'],
                            'subject' => 'Pemberitahuan. Ticket dengan code ' . $ticket['ticket_code'],
                            'title' => 'Ticket dengan code ' . $ticket['ticket_code'],
                            'ticketCode' => $ticket['ticket_code'],
                            'desc' => $detailTicket->content,
                            'executionDate' => $newTicketHistory['time_in'],
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'url' => route('admin.ticket.show', $ticket->id),
                        ];
                        
                        Mail::to($request['email'])->send(new SendEmail($dataEmail));
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.ticket.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function show($id){
        $userEmails = User::where('status', 1)->get();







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
            'userEmails',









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
