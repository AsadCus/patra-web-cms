<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use App\Models\Driver;
use App\Models\Source;
use App\Models\Ticket;
use App\Models\Vehicle;
use App\Models\Category;
use App\Models\Division;
use App\Models\Province;
use Illuminate\Http\Request;
use App\Models\TicketHistory;

class CallController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create']);
        $this->middleware('permission:ticket-index')->only('index');
        $this->middleware('permission:ticket-create')->only('create');
    }

    public function index(){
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

    public function create(){
        $categories = Category::where('status', 1)->get();
        $vehicles = Vehicle::where('status', 1)->get();
        $drivers = Driver::where('status', 1)->get();
        $sources = Source::where('status', 1)->get();
        $provinces = Province::all();
        return view('admin.pages.calls.create', compact(
            'categories',
            'vehicles',
            'drivers',
            'provinces',
            'sources',
        ));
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
        
        return view('admin.pages.calls.show', compact(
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
}