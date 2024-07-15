<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Chat;
use App\Models\User;
use App\Models\Driver;
use App\Models\Source;
use App\Models\Ticket;
use GuzzleHttp\Client;
use App\Mail\SendEmail;
use App\Models\LogAuth;
use App\Models\LogCall;
use App\Models\Pemohon;
use App\Models\Vehicle;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Division;
use App\Models\Priority;
use App\Models\Province;
use App\Models\Attachment;
use App\Models\FileUpload;
use App\Models\TicketCode;
use App\Models\DraftTicket;
use App\Models\DetailTicket;
use Illuminate\Http\Request;
use App\Models\ActionHistory;
use App\Models\LogStatusCall;
use App\Models\TicketHistory;
use App\Models\CustomerMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\CustomerMessageHistory;
use Illuminate\Support\Facades\Redirect;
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

    public function deteleFile($id){
        $attachment = Attachment::find($id);
        $attachment->update([
            'status' => 0,
        ]);

        return back();
    }

    /* -------------------------------------------------------------------------- */
    /*                              get subcategories                             */
    /* -------------------------------------------------------------------------- */
    public function getSubcategories($category_id)
    {
        $subcategories = Category::where('ref_id', $category_id)->get();
        return response()->json($subcategories);
    }

    /* -------------------------------------------------------------------------- */
    /*                              get user email                             */
    /* -------------------------------------------------------------------------- */
    public function getUserEmails(Request $request){
        $term = $request['term'];
        $userEmail = Pemohon::where('email', 'like', "%$term%")->groupBy('id', 'email')->orderBy('id', 'DESC')->pluck('email')->first();

        if (!$userEmail) {
            $userEmail = User::where('email', 'like', "%$term%")->where('role_id', '5')->groupBy('id', 'email')->orderBy('id', 'DESC')->pluck('email')->first();
        }

        return response()->json(['email' => $userEmail]);
    }

    /* -------------------------------------------------------------------------- */
    /*                              get user by email                             */
    /* -------------------------------------------------------------------------- */
    public function getUserByEmail(Request $request){
        $user = Pemohon::where('email', $request['email'])->first();

        if (!$user) {
            $user = User::where('email', $request['email'])->first();
        }

        return response()->json($user);
    }

    /* -------------------------------------------------------------------------- */
    /*                          get user phone number                          */
    /* -------------------------------------------------------------------------- */
    public function getUserPhoneNumbers(Request $request){
        $term = $request['term'];
        $userPhoneNumber = Pemohon::where('phone_number', 'like', "%$term%")->groupBy('id', 'phone_number')->orderBy('id', 'DESC')->pluck('phone_number')->first();

        if (!$userPhoneNumber) {
            $userPhoneNumber = User::where('phone_number', 'like', "%$term%")->groupBy('id', 'phone_number')->orderBy('id', 'DESC')->pluck('phone_number')->first();
        }

        return response()->json(['phone_number' => $userPhoneNumber]);
    }

    /* -------------------------------------------------------------------------- */
    /*                          get user by phone number                          */
    /* -------------------------------------------------------------------------- */
    public function getUserByPhoneNumber(Request $request){
        $user = Pemohon::where('phone_number', $request['phone_number'])->first();

        if (!$user) {
            $user = User::where('phone_number', $request['phone_number'])->first();
        }

        return response()->json($user);
    }

    /* -------------------------------------------------------------------------- */
    /*                           get user by driver code                          */
    /* -------------------------------------------------------------------------- */
    public function getUserByDriverCode(Request $request){
        $driver = Driver::where('id', $request['id'])->first();

        if ($driver) {
            $user = User::find($driver->user_id);
        } else {
            $user = Pemohon::where('driver_id', $request['id'])->first();
        }

        return response()->json($user);
    }

    public function followUpByPhoneNumber(Request $request){
        $phoneNumber = $request->input('phone_number');

        $ticket = Ticket::whereHas('pemohon', function ($query) use ($phoneNumber) {
            $query->where('phone_number', $phoneNumber);
        })->first();

        return response()->json(['ticket' => $ticket]);
    }

    /* -------------------------------------------------------------------------- */
    /*                                post message                                */
    /* -------------------------------------------------------------------------- */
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

    /* -------------------------------------------------------------------------- */
    /*                                post process                                */
    /* -------------------------------------------------------------------------- */
    public function postProcess(Request $request, $id){
        try {
            DB::beginTransaction();

            $request->validate([
                'notes' => 'required',
            ]);

            $ticket = Ticket::with('pemohon', 'category')->find($id);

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

            $client = new Client();
            $URI = env("APP_URL_LOCAL_PATRA").'/api/pusher/ticket';
            $params['form_params'] = [
                'ticket_id' => $id,
                'status' => 'process',
                'type' => ($ticket->type == 1) ? 'ticket' : (($ticket->type == 2) ? 'call' : (($ticket->type == 3) ? 'omni' : null)),
            ];
            $client->post($URI, $params);

            if ($newTicketHistory) {
                if ($request['emails']) {
                    foreach ($request['emails'] as $email) {
                        $dataEmail = [
                            'email' => $email,
                            'subject' => 'Process Ticket ' . $ticket->ticket_code,
                            'ticketCode' => $ticket->ticket_code,
                            'ticketSubject' => $ticket->detailTicket->subject,
                            'ticketCategory' => $ticket->category->name,
                            'ticketComplaint' => $ticket->detailTicket->content,
                            'ticketStatus' => 'Process',
                            'ticketProcessDescription' => $newTicketHistory->notes,
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'ticketUrl' => env('APP_URL')."/show-email-using-email/".$ticket->id,
                        ];

                        if (env('APP_SEND_EMAIL') == true) {
                            Mail::to($email)->send(new SendEmail($dataEmail));
                        }

                        $arrayActionHistory = [
                            'ticket_id' => $id,
                            'ticket_history_id' => $newTicketHistory->id,
                            'action_id' => 1,
                            'email' => $email,
                            'message' => $newTicketHistory->notes,
                        ];

                        ActionHistory::create($arrayActionHistory);
                    }
                }
            }

            DB::commit();

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* -------------------------------------------------------------------------- */
    /*                               post forwarding                              */
    /* -------------------------------------------------------------------------- */
    public function postForwarding(Request $request, $id){
        try {
            DB::beginTransaction();

            $request->validate([
                'notes' => 'required',
            ]);

            $ticket = Ticket::with('pemohon', 'detailTicket', 'category')->find($id);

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

            $client = new Client();
            $URI = env("APP_URL_LOCAL_PATRA").'/api/pusher/ticket';
            $params['form_params'] = [
                'ticket_id' => $id,
                'status' => 'forwarding',
                'type' => ($ticket->type == 1) ? 'ticket' : (($ticket->type == 2) ? 'call' : (($ticket->type == 3) ? 'omni' : null)),
            ];
            $client->post($URI, $params);

            if ($newTicketHistory) {
                if ($request['emails']) {
                    foreach ($request['emails'] as $email) {
                        $dataEmail = [
                            'email' => $email,
                            'subject' => 'Forwarding Ticket ' . $ticket->ticket_code . ' to ' . $newTicketHistory->division->name,
                            'ticketCode' => $ticket->ticket_code,
                            'ticketSubject' => $ticket->detailTicket->subject,
                            'ticketCategory' => $ticket->category->name,
                            'ticketComplaint' => $ticket->detailTicket->content,
                            'ticketStatus' => 'Forwarding',
                            'ticketProcessDescription' => $newTicketHistory->notes,
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'ticketUrl' => env('APP_URL')."/show-email-using-email/".$ticket->id,
                        ];

                        if (env('APP_SEND_EMAIL') == true) {
                            Mail::to($email)->send(new SendEmail($dataEmail));
                        }

                        $arrayActionHistory = [
                            'ticket_id' => $id,
                            'ticket_history_id' => $newTicketHistory->id,
                            'action_id' => 1,
                            'email' => $email,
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
                            'subject' => 'Forwarding Ticket ' . $ticket->ticket_code . ' to ' . $newTicketHistory->division->name,
                            'ticketCode' => $ticket->ticket_code,
                            'ticketSubject' => $ticket->detailTicket->subject,
                            'ticketCategory' => $ticket->category->name,
                            'ticketComplaint' => $ticket->detailTicket->content,
                            'ticketStatus' => 'Forwarding',
                            'ticketProcessDescription' => $newTicketHistory->notes,
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'ticketUrl' => env('APP_URL') . "/admin/ticket/" . $ticket->id,
                        ];

                        if (env('APP_SEND_EMAIL') == true) {
                            Mail::to($user->email)->send(new SendEmail($dataEmail));
                        }
                    }
                }

                if (auth()->user()->email) {
                    $dataEmail = [
                        'email' => auth()->user()->email,
                        'subject' => 'Forwarding Ticket ' . $ticket->ticket_code . ' to ' . $newTicketHistory->division->name,
                        'ticketCode' => $ticket->ticket_code,
                        'ticketSubject' => $ticket->detailTicket->subject,
                        'ticketCategory' => $ticket->category->name,
                        'ticketComplaint' => $ticket->detailTicket->content,
                        'ticketStatus' => 'Forwarding',
                        'ticketProcessDescription' => $newTicketHistory->notes,
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'ticketUrl' => env('APP_URL') . "/admin/ticket/" . $ticket->id,
                    ];

                    if (env('APP_SEND_EMAIL') == true) {
                        Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                    }
                }
            }

            DB::commit();

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* -------------------------------------------------------------------------- */
    /*                               post assign to                               */
    /* -------------------------------------------------------------------------- */
    public function postAssignTo(Request $request, $id){
        try {
            DB::beginTransaction();

            $request->validate([
                'notes' => 'required',
            ]);

            $ticket = Ticket::with('pemohon', 'detailTicket', 'category')->find($id);

            $oldTicketHistory = TicketHistory::where('ticket_id', $id)->orderBy('created_at', 'DESC')->first();

            $oldTicketHistory->update([
                'status' => 0,
                'time_out' => now(),
            ]);

            $arrayTicketHistory = [
                'ticket_id' => $id,
                'user_id' => $request['user_id'],
                'added_by' => Auth::id(),
                'status' => 1,
                'activity_id' => 2,
                'time_in' => now(),
                'time_out' => null,
                'notes' => $request['notes'],
            ];

            $newTicketHistory = TicketHistory::create($arrayTicketHistory);

            $client = new Client();
            $URI = env("APP_URL_LOCAL_PATRA").'/api/pusher/ticket';
            $params['form_params'] = [
                'ticket_id' => $id,
                'status' => 'forwarding',
                'type' => ($ticket->type == 1) ? 'ticket' : (($ticket->type == 2) ? 'call' : (($ticket->type == 3) ? 'omni' : null)),
            ];
            $client->post($URI, $params);

            if ($newTicketHistory) {
                if ($request['emails']) {
                    foreach ($request['emails'] as $email) {

                        $dataEmail = [
                            'email' => $email,
                            'subject' => 'Assign To Ticket ' . $ticket->ticket_code . ' to ' . $newTicketHistory->user->driver->driver_code,
                            'ticketCode' => $ticket->ticket_code,
                            'ticketSubject' => $ticket->detailTicket->subject,
                            'ticketCategory' => $ticket->category->name,
                            'ticketComplaint' => $ticket->detailTicket->content,
                            'ticketStatus' => 'Assign To',
                            'ticketProcessDescription' => $newTicketHistory->notes,
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'ticketUrl' => env('APP_URL')."/show-email-using-email/".$ticket->id,
                        ];

                        if (env('APP_SEND_EMAIL') == true) {
                            Mail::to($email)->send(new SendEmail($dataEmail));
                        }

                        $arrayActionHistory = [
                            'ticket_id' => $id,
                            'ticket_history_id' => $newTicketHistory->id,
                            'action_id' => 2,
                            'email' => $email,
                            'message' => $newTicketHistory->notes,
                        ];

                        ActionHistory::create($arrayActionHistory);
                    }
                }

                if ($request['user_id']) {
                    $user = User::find($request['user_id']);

                    $dataEmail = [
                        'email' => $user->email,
                        'subject' => 'Assign To Ticket ' . $ticket->ticket_code . ' to ' . $newTicketHistory->user->driver->driver_code,
                        'ticketCode' => $ticket->ticket_code,
                        'ticketSubject' => $ticket->detailTicket->subject,
                        'ticketCategory' => $ticket->category->name,
                        'ticketComplaint' => $ticket->detailTicket->content,
                        'ticketStatus' => 'Assign To',
                        'ticketProcessDescription' => $newTicketHistory->notes,
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'ticketUrl' => env('APP_URL')."/show-email-using-email/".$ticket->id,
                    ];

                    if (env('APP_SEND_EMAIL') == true) {
                        Mail::to($user->email)->send(new SendEmail($dataEmail));
                    }
                }

                if (auth()->user()->email) {

                    $dataEmail = [
                        'email' => auth()->user()->email,
                        'subject' => 'Assign To Ticket ' . $ticket->ticket_code . ' to ' . $newTicketHistory->user->driver->driver_code,
                        'ticketCode' => $ticket->ticket_code,
                        'ticketSubject' => $ticket->detailTicket->subject,
                        'ticketCategory' => $ticket->category->name,
                        'ticketComplaint' => $ticket->detailTicket->content,
                        'ticketStatus' => 'Assign To',
                        'ticketProcessDescription' => $newTicketHistory->notes,
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'ticketUrl' => env('APP_URL') . "/admin/ticket/" . $ticket->id,
                    ];

                    if (env('APP_SEND_EMAIL') == true) {
                        Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                    }
                }
            }

            DB::commit();

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* -------------------------------------------------------------------------- */
    /*                                  post done                                 */
    /* -------------------------------------------------------------------------- */
    public function postDone(Request $request, $id){
        try {
            DB::beginTransaction();

            $request->validate([
                'notes' => 'required',
            ]);

            $ticket = Ticket::with('pemohon', 'detailTicket', 'category')->find($id);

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

            $client = new Client();
            $URI = env("APP_URL_LOCAL_PATRA").'/api/pusher/ticket';
            $params['form_params'] = [
                'ticket_id' => $id,
                'status' => 'done',
                'type' => ($ticket->type == 1) ? 'ticket' : (($ticket->type == 2) ? 'call' : (($ticket->type == 3) ? 'omni' : null)),
            ];
            $client->post($URI, $params);

            if ($newTicketHistory) {
                if ($request['emails']) {
                    foreach ($request['emails'] as $email) {

                        $dataEmail = [
                            'email' => $email,
                            'subject' => 'Done Ticket ' . $ticket->ticket_code,
                            'ticketCode' => $ticket->ticket_code,
                            'ticketSubject' => $ticket->detailTicket->subject,
                            'ticketCategory' => $ticket->category->name,
                            'ticketComplaint' => $ticket->detailTicket->content,
                            'ticketStatus' => 'Done',
                            'ticketProcessDescription' => $newTicketHistory->notes,
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'ticketUrl' => env('APP_URL')."/show-email-using-email/".$ticket->id,
                        ];

                        if (env('APP_SEND_EMAIL') == true) {
                            Mail::to($email)->send(new SendEmail($dataEmail));
                        }

                        $arrayActionHistory = [
                            'ticket_id' => $id,
                            'ticket_history_id' => $newTicketHistory->id,
                            'action_id' => 1,
                            'email' => $email,
                            'message' => $newTicketHistory->notes,
                        ];

                        ActionHistory::create($arrayActionHistory);
                    }
                }

                if (auth()->user()->email) {
                    $dataEmail = [
                        'email' => auth()->user()->email,
                        'subject' => 'Done Ticket ' . $ticket->ticket_code,
                        'ticketCode' => $ticket->ticket_code,
                        'ticketSubject' => $ticket->detailTicket->subject,
                        'ticketCategory' => $ticket->category->name,
                        'ticketComplaint' => $ticket->detailTicket->content,
                        'ticketStatus' => 'Done',
                        'ticketProcessDescription' => $newTicketHistory->notes,
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'ticketUrl' => env('APP_URL') . "/admin/ticket/" . $ticket->id,
                    ];

                    if (env('APP_SEND_EMAIL') == true) {
                        Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                    }
                }
            }

            DB::commit();

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* -------------------------------------------------------------------------- */
    /*                                 post reopen                                */
    /* -------------------------------------------------------------------------- */
    public function postReopen(Request $request, $id){
        try {
            DB::beginTransaction();

            $request->validate([
                'notes' => 'required',
            ]);

            $ticket = Ticket::with('pemohon', 'detailTicket', 'category')->find($id);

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

            $client = new Client();
            $URI = env("APP_URL_LOCAL_PATRA").'/api/pusher/ticket';
            $params['form_params'] = [
                'ticket_id' => $id,
                'status' => 'reopen',
                'type' => ($ticket->type == 1) ? 'ticket' : (($ticket->type == 2) ? 'call' : (($ticket->type == 3) ? 'omni' : null)),
            ];
            $client->post($URI, $params);

            if ($newTicketHistory) {
                if ($request['emails']) {
                    foreach ($request['emails'] as $email) {

                        $dataEmail = [
                            'email' => $email,
                            'subject' => 'Reopen Ticket ' . $ticket->ticket_code,
                            'ticketCode' => $ticket->ticket_code,
                            'ticketSubject' => $ticket->detailTicket->subject,
                            'ticketCategory' => $ticket->category->name,
                            'ticketComplaint' => $ticket->detailTicket->content,
                            'ticketStatus' => 'Reopen',
                            'ticketProcessDescription' => $newTicketHistory->notes,
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'ticketUrl' => env('APP_URL')."/show-email-using-email/".$ticket->id,
                        ];

                        if (env('APP_SEND_EMAIL') == true) {
                            Mail::to($email)->send(new SendEmail($dataEmail));
                        }

                        $arrayActionHistory = [
                            'ticket_id' => $id,
                            'ticket_history_id' => $newTicketHistory->id,
                            'action_id' => 2,
                            'email' => $email,
                            'message' => $newTicketHistory->notes,
                        ];

                        ActionHistory::create($arrayActionHistory);
                    }
                }

                if ($oldTicketHistory->division_id) {
                    $processOwners = User::where('role_id', 4)->where('division_id', $oldTicketHistory->division_id)->get();
                    foreach ($processOwners as $emailProcessOwner) {
                        $dataEmailDivision = [
                            'email' => $emailProcessOwner,
                            'subject' => 'Reopen Ticket ' . $ticket->ticket_code,
                            'ticketCode' => $ticket->ticket_code,
                            'ticketSubject' => $ticket->detailTicket->subject,
                            'ticketCategory' => $ticket->category->name,
                            'ticketComplaint' => $ticket->detailTicket->content,
                            'ticketStatus' => 'Reopen',
                            'ticketProcessDescription' => $newTicketHistory->notes,
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'ticketUrl' => env('APP_URL')."/show-email-using-email/".$ticket->id,
                        ];

                        if (env('APP_SEND_EMAIL') == true) {
                            Mail::to($emailProcessOwner)->send(new SendEmail($dataEmailDivision));
                        }
                    }
                }

                if (auth()->user()->email) {
                    $dataEmail = [
                        'email' => auth()->user()->email,
                        'subject' => 'Reopen Ticket ' . $ticket->ticket_code,
                        'ticketCode' => $ticket->ticket_code,
                        'ticketSubject' => $ticket->detailTicket->subject,
                        'ticketCategory' => $ticket->category->name,
                        'ticketComplaint' => $ticket->detailTicket->content,
                        'ticketStatus' => 'Reopen',
                        'ticketProcessDescription' => $newTicketHistory->notes,
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'ticketUrl' => env('APP_URL') . "/admin/ticket/" . $ticket->id,
                    ];

                    if (env('APP_SEND_EMAIL') == true) {
                        Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                    }
                }
            }

            DB::commit();

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* -------------------------------------------------------------------------- */
    /*                                 post closed                                */
    /* -------------------------------------------------------------------------- */
    public function postClosed(Request $request, $id){
        try {
            DB::beginTransaction();

            $request->validate([
                'notes' => 'required',
            ]);

            $ticket = Ticket::with('pemohon', 'detailTicket', 'category')->find($id);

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

            $client = new Client();
            $URI = env("APP_URL_LOCAL_PATRA").'/api/pusher/ticket';
            $params['form_params'] = [
                'ticket_id' => $id,
                'status' => 'closed',
                'type' => ($ticket->type == 1) ? 'ticket' : (($ticket->type == 2) ? 'call' : (($ticket->type == 3) ? 'omni' : null)),
            ];
            $client->post($URI, $params);

            if ($newTicketHistory) {
                if ($request['emails']) {
                    foreach ($request['emails'] as $email) {
                        User::where('email', $email)->first();

                        $dataEmail = [
                            'email' => $email,
                            'subject' => 'Closed Ticket ' . $ticket->ticket_code,
                            'ticketCode' => $ticket->ticket_code,
                            'ticketSubject' => $ticket->detailTicket->subject,
                            'ticketCategory' => $ticket->category->name,
                            'ticketComplaint' => $ticket->detailTicket->content,
                            'ticketStatus' => 'Closed',
                            'ticketProcessDescription' => $newTicketHistory->notes,
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'ticketUrl' => env('APP_URL') . '/' . "show-email-using-email" . '/' . $ticket->id,
                        ];

                        if (env('APP_SEND_EMAIL') == true) {
                            Mail::to($email)->send(new SendEmail($dataEmail));
                        }

                        $arrayActionHistory = [
                            'ticket_id' => $id,
                            'ticket_history_id' => $newTicketHistory->id,
                            'action_id' => 2,
                            'email' => $email,
                            'message' => $newTicketHistory->notes,
                        ];

                        ActionHistory::create($arrayActionHistory);
                    }
                }

                if (auth()->user()->email) {

                    $dataEmail = [
                        'email' => auth()->user()->email,
                        'subject' => 'Closed Ticket ' . $ticket->ticket_code,
                        'ticketCode' => $ticket->ticket_code,
                        'ticketSubject' => $ticket->detailTicket->subject,
                        'ticketCategory' => $ticket->category->name,
                        'ticketComplaint' => $ticket->detailTicket->content,
                        'ticketStatus' => 'Closed',
                        'ticketProcessDescription' => $newTicketHistory->notes,
                        'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                        'ticketUrl' => env('APP_URL') . "/admin/ticket/" . $ticket->id,
                    ];

                    if (env('APP_SEND_EMAIL') == true) {
                        Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                    }
                }
            }

            DB::commit();

            return back()->with('success', 'Data has been edited successfully at ' . now());

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* -------------------------------------------------------------------------- */
    /*                                    open                                    */
    /* -------------------------------------------------------------------------- */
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

    /* -------------------------------------------------------------------------- */
    /*                                 forwarding                                 */
    /* -------------------------------------------------------------------------- */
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

    /* -------------------------------------------------------------------------- */
    /*                                   process                                  */
    /* -------------------------------------------------------------------------- */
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

    /* -------------------------------------------------------------------------- */
    /*                                    done                                    */
    /* -------------------------------------------------------------------------- */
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

    /* -------------------------------------------------------------------------- */
    /*                                   closed                                   */
    /* -------------------------------------------------------------------------- */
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

    /* -------------------------------------------------------------------------- */
    /*                                   reopen                                   */
    /* -------------------------------------------------------------------------- */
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

    /* -------------------------------------------------------------------------- */
    /*                                    call                                    */
    /* -------------------------------------------------------------------------- */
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

    /* -------------------------------------------------------------------------- */
    /*                           show ticket using email                          */
    /* -------------------------------------------------------------------------- */
    public function showTicketUsingEmail($id){
        $userEmails = User::where('status', 1)->get();
        $ticket = Ticket::find($id);
        $drivers = User::where('status', 1)->where('role_id', 5)->get();
        $divisions = Division::where('status', 1)->get();
        $ticketHistory = TicketHistory::where('ticket_id', $id)->orderBy('created_at', 'DESC')->first();
        $chats = Chat::with('user', 'user.fileUpload', 'user.fileUpload.attachments')->where('ticket_id', $id)->get();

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

        $checkIfHasOpen = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 1)->exists();
        $checkIfHasForwarding = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 2)->exists();
        $checkIfHasProcess = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 3)->exists();
        $checkIfHasDone = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 4)->exists();
        $checkIfHasClosed = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 5)->exists();
        $checkIfHasReopen = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 6)->exists();

        return view('admin.pages.tickets.show-ticket-using-email', compact(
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
            'checkIfHasOpen',
            'checkIfHasForwarding',
            'checkIfHasProcess',
            'checkIfHasDone',
            'checkIfHasClosed',
            'checkIfHasReopen',
        ));
    }

    /* -------------------------------------------------------------------------- */
    /*                                    index                                   */
    /* -------------------------------------------------------------------------- */
    public function index(){
        $user = auth()->user();
        $tickets = Ticket::with('user')->whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
        })->latest()->get();

        return view('admin.pages.tickets.index', compact(
            'tickets',
        ));
    }

    /* -------------------------------------------------------------------------- */
    /*                                   create                                   */
    /* -------------------------------------------------------------------------- */
    public function create(Request $request){
        $categories = Category::whereNull('ref_id')->where('status', 1)->get();
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })->latest()->get();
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

        if($request['ticket_type'] == 'call'){
            if (env('APP_3CX') == true) {
                $client = new Client();
                $client->get(env("APP_URL_LOCALIP_PATRA").'/api/v2/answer/'.(Auth::user()->extension ?? ''), [
                ]);
            }

            // $logCalls = LogCall::create([
            //     'from_number' => $request['phone_number'],
            // ]);

            $phoneNumber = User::where('extension', (Auth::user()->extension ?? ''))->first();
            if ($phoneNumber) {
                $phoneNumber->update([
                    'busy' => 1,
                ]);
            }

            $logAuth = LogAuth::create([
                'user_id' => Auth::id(),
                'label_id' => 1,
                'status' => 1,
            ]);

            if($logAuth){
                $logStatusCall = LogStatusCall::create([
                    'user_id' => Auth::id(),
                    'log_auth_id' => $logAuth->id,
                    'from_number' => $request['phone_number'],
                    'to_number' => auth()->user()->extension,
                    'status' => 1,
                ]);
            }
        }

        $lastTicketCode = TicketCode::orderBy('id', 'desc')->value('ticket_code');
        $ticketCode = TicketCode::create([
            'ticket_code' => $lastTicketCode + 1,
        ]);


        return view('admin.pages.tickets.create', compact(
            'ticketCode',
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
                'ticket_type' => 'required',
                'ticket_code' => 'required',
            ]);

            $pemohonData = [
                'driver_id' => $request['driver_id'],
                'name' => $request['name'],
                'email' => $request['email'],
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
            ];

            $pemohon = Pemohon::create($pemohonData);

            $array = [
                'ticket_code' => $request['ticket_code'],
                'category_id' => $request['category_id'] ?? 1,
                'subcategory_id' => $request['subcategory_id'],
                'pemohon_id' => $pemohon->id,
                'range_time' => $request['range_time'],
                'start_time' => now(),
                'type' => ($request['ticket_type'] == 'ticket') ? 1 : (($request['ticket_type'] == 'call') ? 2 : (($request['ticket_type'] == 'omni') ? 3 : null)),
                'status' => $request['status'] ?? 1,
            ];

            $ticket = Ticket::create($array);

            $customerMessages = explode(',', request()->input('customer_messages'));
            foreach ($customerMessages as $customerMessageId) {
                $customerMessage = CustomerMessage::where('customer_message_id', $customerMessageId)->first();
                CustomerMessageHistory::create([
                    'ticket_id' => $ticket->id,
                    'customer_message_id' => $customerMessage->id,
                ]);
            }

            $fileUpload = null;

            $fileUpload = FileUpload::create([
                'name' => 'tickets',
                'table_ref' => 'users',
                'pk_ref' => 'id',
            ]);

            if ($request->hasFile('attachment')) {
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
                'source_id' => $request['ticket_type'] == 'omni' ? $request['source_id'] : null,
                'subject' => $request['subject'],
                'customer_id' => $request['customer_id'],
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

            // if (env('APP_3CX') == true) {
                // $client = new Client();
                // $client->get(env("APP_URL_LOCAL_PATRA").'/api/v2/answer/'.(Auth::user()->extension ?? ''), [
                // ]);

                // $client = new Client();
                // $client->get(env("APP_URL_LOCAL_PATRA").'/record/'.(Auth::user()->extension ?? '').'/0', [
                // ]);
            // }

            if ($ticket->status == 1) {
                if ($newTicketHistory) {
                    if (auth()->user()->email) {
                        $dataEmail = [
                            'email' => auth()->user()->email,
                            'subject' => 'Ticket Baru ' . $ticket->ticket_code,
                            'ticketCode' => $ticket->ticket_code,
                            'ticketSubject' => $ticket->detailTicket->subject,
                            'ticketCategory' => $ticket->category->name,
                            'ticketComplaint' => $ticket->detailTicket->content,
                            'ticketStatus' => 'Process',
                            'ticketProcessDescription' => 'Keluhan Anda sedang dalam proses penanganan oleh tim kami. Kami akan memberikan update mengenai perkembangan status keluhan Anda segera.',
                            'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                            'ticketUrl' => env('APP_URL') . "/admin/ticket/" . $ticket->id,
                        ];

                        if (env('APP_SEND_EMAIL') == true) {
                            Mail::to(auth()->user()->email)->send(new SendEmail($dataEmail));
                        }
                    }

                    if ($pemohon->email) {
                        if ($request['email']) {
                            $dataEmail = [
                                'email' => $request['email'],
                                'subject' => 'Ticket Baru ' . $ticket->ticket_code,
                                'ticketCode' => $ticket->ticket_code,
                                'ticketSubject' => $ticket->detailTicket->subject,
                                'ticketCategory' => $ticket->category->name,
                                'ticketComplaint' => $ticket->detailTicket->content,
                                'ticketStatus' => 'Process',
                                'ticketProcessDescription' => 'Keluhan Anda sedang dalam proses penanganan oleh tim kami. Kami akan memberikan update mengenai perkembangan status keluhan Anda segera.',
                                'executionBy' => $newTicketHistory->addedBy->division_id === null ? $newTicketHistory->addedBy->name : $newTicketHistory->addedBy->name . ' - ' . $newTicketHistory->addedBy->division->name,
                                'ticketUrl' => env('APP_URL')."/show-email-using-email/".$ticket->id,
                            ];

                            if (env('APP_SEND_EMAIL') == true) {
                                Mail::to($request['email'])->send(new SendEmail($dataEmail));
                            }
                        }
                    }
                }
            }

            DB::commit();

            if (env('APP_PUSHER') == true) {
                $client = new Client();
                $URI = env("APP_URL_LOCAL_PATRA").'/api/pusher/ticket';
                $params['form_params'] = [
                    'ticket_id' => $ticket->id,
                    'status' => 'open',
                    'type' => $request['ticket_type'],
                ];
                $oke = $client->post($URI, $params);
            }

            $url = 'https://service-chat.qontak.com/api/open/v1/rooms/' . $request['customer_id'] . '/resolve';
            $token = env('API_TOKEN');

            $client = new Client();
            $response = $client->put($url, [
                'headers' => [
                    'Authorization' => $token,
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'id' => $request['customer_id'],
                ],
            ]);

            $customer = Customer::where('customer_id', $request['customer_id'])->first();
            $customer->update([
                'status' => 'resolved',
                'resolved_at' => now(),
            ]);

            if($request['response_ticket'] == 'draft'){
                return response()->json([
                    'status' => 'success',
                    'message' => 'Draft saved successfully.',
                    'ticket_id' => $ticket->id,
                ]);
            }else{
                if($request['ticket_type'] == 'call'){
                    return redirect()->route('admin.ticket.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
                }elseif($request['ticket_type'] == 'omni'){
                    $customerId = $request->input('customer_id');
                    $url = route('admin.chat') . "?customer-id=$customerId";

                    return Redirect::to($url)->with('success', 'The data has been successfully created. This action was completed at ' . now());
                }else{
                    return redirect()->route('admin.ticket.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
                }
            }
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* -------------------------------------------------------------------------- */
    /*                                    show                                    */
    /* -------------------------------------------------------------------------- */
    public function show($id){
        $chats = Chat::with('user', 'user.fileUpload', 'user.fileUpload.attachments')->where('ticket_id', $id)->orderBy('created_at', 'asc')
        ->get();
        $currentUser = auth()->user();
        $currentUserId = $currentUser->id;
        foreach ($chats as $chat) {
            $unreadUserIds = $chat->unread_user_id ? explode(',', $chat->unread_user_id) : [];
            if (!in_array($currentUserId, $unreadUserIds)) {
                $unreadUserIds[] = $currentUserId;
                $chat->update(['read_user_id' => implode(',', $unreadUserIds)]);
            }
        }

        $userEmails = User::where('status', 1)->get();
        $ticket = Ticket::with(['customerMessages', 'detailTicket', 'detailTicket.fileUpload' => function ($query) {
            $query->with(['attachments' => function ($query) {
                $query->where('status', 1);
            }]);
        }])->find($id);
        $drivers = User::where('status', 1)->where('role_id', 5)->get();
        $divisions = Division::where('status', 1)->get();
        $ticketHistory = TicketHistory::where('ticket_id', $id)->orderBy('created_at', 'DESC')->first();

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

        $checkIfHasOpen = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 1)->exists();
        $checkIfHasForwarding = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 2)->exists();
        $checkIfHasProcess = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 3)->exists();
        $checkIfHasProcessUserId = TicketHistory::where('ticket_id', $id)->where('status', 1)->where('activity_id', 3)->where('division_id', auth()->user()->division_id)->exists();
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
            'checkIfHasOpen',
            'checkIfHasForwarding',
            'checkIfHasProcessUserId',
            'checkIfHasProcess',
            'checkIfHasDone',
            'checkIfHasClosed',
            'checkIfHasReopen',
        ));
    }

    /* -------------------------------------------------------------------------- */
    /*                                    edit                                    */
    /* -------------------------------------------------------------------------- */
    public function edit($id){
        $categories = Category::whereNull('ref_id')->where('status', 1)->get();
        $priorities = Priority::all();
        $vehicles = Vehicle::where('status', 1)->get();
        $drivers = Driver::where('status', 1)->get();
        $provinces = Province::all();
        $ticket = Ticket::with('detailTicket', 'detailTicket.fileUpload', 'detailTicket.fileUpload.attachments')->find($id);
        $numberPlateId = $ticket->detailTicket->number_plate;
        $vehicleWithSameNumberPlate = Vehicle::where('number_plate', $numberPlateId)->first();
        $driverCodeId = $ticket->detailTicket->driver_code;
        $driverWithSameDriverCode = Vehicle::where('number_plate', $driverCodeId)->first();
        return view('admin.pages.tickets.edit', compact(
            'categories',
            'priorities',
            'vehicles',
            'drivers',
            'ticket',
            'provinces',
            'vehicleWithSameNumberPlate',
            'driverWithSameDriverCode',
        ));
    }

    /* -------------------------------------------------------------------------- */
    /*                                   update                                   */
    /* -------------------------------------------------------------------------- */
    public function update(Request $request, $id){
        try {
            DB::beginTransaction();

            $ticket = Ticket::with('detailTicket', 'detailTicket.fileUpload', 'detailTicket.fileUpload.attachments')->find($id);

            $request->validate([]);

            $ticket->pemohon->update([
                'driver_id' => $request['driver_id'],
                'name' => $request['name'],
                'email' => $request['email'],
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
            ]);

            $ticket->update([
                'category_id' => $request['category_id'] ?? 1,
                'subcategory_id' => $request['subcategory_id'],
                'range_time' => $request['range_time'],
                'status' => $request['status'] ?? 1,
            ]);

            if ($request->hasFile('attachment')) {
                foreach ($request->file('attachment') as $attachment) {
                    $fileNameWithoutExtension = pathinfo($attachment->getClientOriginalName(), PATHINFO_FILENAME);
                    $fileExtension = $attachment->getClientOriginalExtension();
                    $fileHash = hash('sha256', $fileNameWithoutExtension);
                    $fileName = date('YmdHis') . '-' . $fileHash . '.' . $fileExtension;
                    $publicPath = public_path('attachments/tickets/');
                    $filePath = url('/attachments/tickets/');
                    $attachment->move($publicPath, $fileName);

                    Attachment::create([
                        'file_upload_id' => $ticket->detailTicket->fileUpload->id,
                        'file_name' => $fileNameWithoutExtension . '.' . $fileExtension,
                        'file_path' => $filePath,
                        'file_hash' => $fileName,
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
                'file_upload_id' => $ticket->detailTicket->file_upload_id,
                'number_plate' => $request['number_plate'],
                'driver_code' => $request['driver_code'],
            ];

            $ticket->detailTicket->update($array3);

            DB::commit();

            if($request['response_ticket'] == 'draft'){
                return response()->json([
                    'status' => 'success',
                    'message' => 'Draft saved successfully.',
                    'ticket_id' => $ticket->id,
                ]);
            }else{
                return redirect()->route('admin.ticket.index')->with('success', 'Data has been edited successfully at ' . now());
            }
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* -------------------------------------------------------------------------- */
    /*                                   destroy                                  */
    /* -------------------------------------------------------------------------- */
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
