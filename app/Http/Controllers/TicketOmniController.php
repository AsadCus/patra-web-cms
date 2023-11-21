<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class TicketOmniController extends Controller
{
    public function index(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })->where('type', 3)->latest()->get();

        return view('admin.pages.ticket-omnis.index', compact(
            'tickets',
        ));
    }
}
