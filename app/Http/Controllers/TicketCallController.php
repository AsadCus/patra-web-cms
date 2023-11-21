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
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;

class TicketCallController extends Controller
{
    public function index(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })->where('type', 2)->latest()->get();

        return view('admin.pages.ticket-calls.index', compact(
            'tickets',
        ));
    }
}
