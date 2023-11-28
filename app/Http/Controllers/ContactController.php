<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Pemohon;
use App\Models\CallHistory;
use Illuminate\Http\Request;
use App\Models\ContactPerson;

class ContactController extends Controller
{
    public function index(){
        $contacts = ContactPerson::where('status', 1)->latest()->get();

        $user = auth()->user();
        $callers = Pemohon::where('status', 1)->latest()->get();
        $callersGroupByPhoneNumbers = Pemohon::where('status', 1)->latest()->get()->groupBy('phone_number')->map(function ($group) {
            return $group->first();
        });
        $user = auth()->user();

        $tickets = Ticket::with('pemohon')
        ->whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })
        ->latest()->get();


        $callHistories = CallHistory::latest()->get();
        return view('admin.pages.contacts.index', compact(
            'contacts',
            'callers',
            'callersGroupByPhoneNumbers',
            'tickets',
            'callHistories',
        ));
    }
}
