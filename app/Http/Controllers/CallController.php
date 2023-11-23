<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class CallController extends Controller
{
    public function index(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 2);
        })->latest()->get();

        return view('admin.pages.calls.index', compact(
            'tickets',
        ));
    }

    public function make(Request $request){
        dd($request);
        return view('admin.pages.calls.make');
    }
}
