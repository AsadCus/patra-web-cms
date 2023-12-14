<?php

namespace App\Http\Controllers;

use App\Models\Source;
use App\Models\Ticket;
use App\Models\CallHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['dashboard']);
        $this->middleware('permission:dashboard')->only('dashboard');
    }

    public function dashboard(){
        $ticketCall = Ticket::where('type', 2)->where('status', 1)->count();
        $ticketOmni = Ticket::where('type', 3)->where('status', 1)->count();

        if(auth()->user()->division_id == null){
            $ticket = Ticket::where('type', 1)->where('status', 1)->whereHas('ticketHistories', function ($query) { $query->where('status', 1)->whereNot('activity_id', 5); })->count();
            $totalTicket = Ticket::where('type', 1)->where('status', 1)->whereHas('ticketHistories', function ($query) { $query->where('status', 1); })->count();
            $ticketOpen = Ticket::whereHas('ticketHistories', function ($query) { $query->where('status', 1)->where('activity_id', 1); })->count();
            $ticketForwarding = Ticket::whereHas('ticketHistories', function ($query) { $query->where('status', 1)->where('activity_id', 2); })->count();
            $ticketProcess = Ticket::whereHas('ticketHistories', function ($query) { $query->where('status', 1)->where('activity_id', 3); })->count();
            $ticketDone = Ticket::whereHas('ticketHistories', function ($query) { $query->where('status', 1)->where('activity_id', 4); })->count();
            $ticketClosed = Ticket::whereHas('ticketHistories', function ($query) { $query->where('status', 1)->where('activity_id', 5); })->count();
            $ticketReopen = Ticket::whereHas('ticketHistories', function ($query) { $query->where('status', 1)->where('activity_id', 6); })->count();
        }else{
            $userDivisionId = auth()->user()->division_id;

            $totalTicket = Ticket::where('type', 1)
                ->where('status', 1)
                ->whereHas('ticketHistories', function ($query) use ($userDivisionId) {
                    $query->where('status', 1)->where('division_id', $userDivisionId)->where('activity_id', '!=', 5);
                })
                ->count();

            $ticket = Ticket::where('type', 1)
                ->where('status', 1)
                ->whereHas('ticketHistories', function ($query) use ($userDivisionId) {
                    $query->where('status', 1)->where('division_id', $userDivisionId)->where('activity_id', '!=', 5);
                })
                ->count();

            $ticketOpen = Ticket::whereHas('ticketHistories', function ($query) use ($userDivisionId) {
                $query->where('status', 1)->where('division_id', $userDivisionId)->where('activity_id', 1);
            })->count();

            $ticketForwarding = Ticket::whereHas('ticketHistories', function ($query) use ($userDivisionId) {
                $query->where('status', 1)->where('division_id', $userDivisionId)->where('activity_id', 2);
            })->count();

            $ticketProcess = Ticket::whereHas('ticketHistories', function ($query) use ($userDivisionId) {
                $query->where('status', 1)->where('division_id', $userDivisionId)->where('activity_id', 3);
            })->count();

            $ticketDone = Ticket::whereHas('ticketHistories', function ($query) use ($userDivisionId) {
                $query->where('status', 1)->where('division_id', $userDivisionId)->where('activity_id', 4);
            })->count();

            $ticketClosed = Ticket::whereHas('ticketHistories', function ($query) use ($userDivisionId) {
                $query->where('status', 1)->where('division_id', $userDivisionId)->where('activity_id', 5);
            })->count();

            $ticketReopen = Ticket::whereHas('ticketHistories', function ($query) use ($userDivisionId) {
                $query->where('status', 1)->where('division_id', $userDivisionId)->where('activity_id', 6);
            })->count();
        }

        $ticketOmniHistories = Ticket::where('type', 3)->where('status', 1)->latest()->paginate(5);
        $ticketOmniOpen = Ticket::where('type', 2)->whereHas('ticketHistories', function ($query) { $query->where('status', 1)->where('activity_id', 1); })->count();
        $ticketOmniForwarding = Ticket::where('type', 2)->whereHas('ticketHistories', function ($query) { $query->where('status', 1)->where('activity_id', 2); })->count();
        $ticketOmniProcess = Ticket::where('type', 2)->whereHas('ticketHistories', function ($query) { $query->where('status', 1)->where('activity_id', 3); })->count();
        $ticketOmniDone = Ticket::where('type', 2)->whereHas('ticketHistories', function ($query) { $query->where('status', 1)->where('activity_id', 4); })->count();
        $ticketOmniClosed = Ticket::where('type', 2)->whereHas('ticketHistories', function ($query) { $query->where('status', 1)->where('activity_id', 5); })->count();
        $ticketOmniReopen = Ticket::where('type', 2)->whereHas('ticketHistories', function ($query) { $query->where('status', 1)->where('activity_id', 6); })->count();

        $activeTicket = $totalTicket - $ticketClosed;
        $sources = Source::where('status', 1)->get();
        $chartData = [
            'labels' => [],
            'data' => [],
            'backgroundColor' => [],
        ];

        foreach ($sources as $source) {
            $chartData['labels'][] = $source->name;
            $chartData['data'][] = $source->detailTickets ? $source->detailTickets->count() : 0;
            $chartData['backgroundColor'][] = $source->color;
        }

        $callHistories = CallHistory::latest()->paginate(7);

        return view('admin.pages.dashboards.dashboard', compact(
            'activeTicket',
            'ticket',
            'ticketCall',
            'ticketOmni',
            'ticketOpen',
            'ticketForwarding',
            'ticketProcess',
            'ticketDone',
            'ticketClosed',
            'ticketReopen',
            'ticketOmniHistories',
            'ticketOmniOpen',
            'ticketOmniForwarding',
            'ticketOmniProcess',
            'ticketOmniDone',
            'ticketOmniClosed',
            'ticketOmniReopen',

            'sources',
            'chartData',

            'callHistories',
        ));
    }

    public function angga(){
        return view('admin.pages.dashboards.angga');
    }
}
