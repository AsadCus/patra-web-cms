<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Ticket;
use App\Models\Vehicle;
use App\Models\Category;
use App\Models\Attachment;
use App\Models\FileUpload;
use App\Models\DetailTicket;
use App\Models\Priority;
use Illuminate\Http\Request;
use App\Models\TicketHistory;
use Illuminate\Support\Facades\Auth;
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

    public function index(){
        $tickets = Ticket::where('status', 1)->latest()->paginate(10);
        return view('admin.pages.tickets.index', compact(
            'tickets',
        ));
    }

    public function open(){
        $tickets = Ticket::whereHas('ticketHistories', function ($query) {
            $query->where('status', 1)
                  ->where('activity_id', 1);
        })->latest()->paginate(10);
    
        return view('admin.pages.tickets.open', compact('tickets'));
    }

    public function forwading(){
        $tickets = Ticket::whereHas('ticketHistories', function ($query) {
            $query->where('status', 1)
                  ->where('activity_id', 2);
        })->latest()->paginate(10);

        return view('admin.pages.tickets.forwading', compact(
            'tickets',
        ));
    }

    public function process(){
        $tickets = Ticket::whereHas('ticketHistories', function ($query) {
            $query->where('status', 1)
                  ->where('activity_id', 3);
        })->latest()->paginate(10);
        
        return view('admin.pages.tickets.process', compact(
            'tickets',
        ));
    }

    public function done(){
        $tickets = Ticket::whereHas('ticketHistories', function ($query) {
            $query->where('status', 1)
                  ->where('activity_id', 4);
        })->latest()->paginate(10);
        
        return view('admin.pages.tickets.done', compact(
            'tickets',
        ));
    }

    public function closed(){
        $tickets = Ticket::whereHas('ticketHistories', function ($query) {
            $query->where('status', 1)
                  ->where('activity_id', 5);
        })->latest()->paginate(10);
        
        return view('admin.pages.tickets.closed', compact(
            'tickets',
        ));
    }

    public function reopen(){
        $tickets = Ticket::whereHas('ticketHistories', function ($query) {
            $query->where('status', 1)
                  ->where('activity_id', 6);
        })->latest()->paginate(10);
        
        return view('admin.pages.tickets.reopen', compact(
            'tickets',
        ));
    }

    public function create(){
        $categories = Category::where('status', 1)->get();
        $priorities = Priority::where('status', 1)->get();
        $vehicles = Vehicle::where('status', 1)->get();
        $drivers = Driver::where('status', 1)->get();
        return view('admin.pages.tickets.create', compact(
            'categories',
            'priorities',
            'vehicles',
            'drivers',
        ));
    }

    public function store(Request $request){
        try {
            $request->validate([
                'category_id' => 'required',
                'priority_id' => 'required',
                'range_time' => 'required|after:yesterday',
                'subject' => 'required',
                'content' => 'required',
            ]);
    
            $category = Category::find($request['category_id']);

            $array = [
                'ticket_code' => $category->acronym . date('ymd') . (Ticket::count() + 1),
                'category_id' => $request['category_id'],
                'priority_id' => $request['priority_id'],
                'range_time' => $request['range_time'],
                'start_time' => now(),
            ];

            $ticket = Ticket::create($array);
    
            if ($request->has('attachment')) {
                $array2 = [
                    'name' => 'ticket',
                    'table_ref' => 'detail_tickets',
                    'pk_ref' => 'id',
                ];
            
                $fileUpload = FileUpload::create($array2);
            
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
                        'file_upload_id' => $fileUpload->id,
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'file_hash' => $fileHash . '.' . $fileExtension,
                    ]);
                }
            }

            $array3 = [
                'ticket_id' => $ticket->id,
                'subject' => $request['subject'],
                'content' => $request['content'],
                'location' => $request['location'],
                'file_upload_id' => $fileUpload->id,
                'number_plate' => $request['number_plate'],
                'driver_code' => $request['driver_code'],
            ];
    
            DetailTicket::create($array3);

            $array4 = [
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'added_by' => Auth::id(),
                'status' => 1,
                'activity_id' => 1,
                'time_in' => now(),
                'time_out' => null,
                'notes' => null,
            ];
    
            TicketHistory::create($array4);
    
            return redirect()->route('admin.ticket.index')->with('success', 'Data has been created successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function show($id){
        $ticket = Ticket::find($id);
        return view('admin.pages.tickets.show', compact(
            'ticket',
        ));
    }

    public function edit($id){
        $categories = Category::where('status', 1)->get();
        $priorities = Priority::where('status', 1)->get();
        $vehicles = Vehicle::where('status', 1)->get();
        $drivers = Driver::where('status', 1)->get();
        $ticket = Ticket::find($id);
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
            $ticket = Ticket::find($id);

            $request->validate([
                'category_id' => 'required',
                'priority_id' => 'required',
                'range_time' => 'required|after:yesterday',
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

            $fileUpload = FileUpload::find($detailTicket->file_upload_id);

            if ($request->has('attachment')) {
                $attachments = $request->file('attachment');
            
                foreach ($attachments as $attachment) {
                    $attachmentName = date('YmdHis') . '-' . $attachment->getClientOriginalName();
                    $attachmentPath = 'attachments/detail-tickets/';
            
                    $attachment->move(public_path($attachmentPath), $attachmentName);
                    $filePath = env('APP_URL') . '/' . $attachmentPath . $attachmentName;
            
                    if (file_exists(public_path($attachmentPath . $attachmentName))) {
                        Attachment::create([
                            'file_upload_id' => $fileUpload->id,
                            'file_name' => $attachmentName,
                            'file_path' => $filePath,
                            'file_hash' => hash_file('sha256', public_path($attachmentPath . $attachmentName)),
                        ]);
                    }
                }
            }

            $array3 = [
                'subject' => $request['subject'],
                'content' => $request['content'],
                'location' => $request['location'],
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
