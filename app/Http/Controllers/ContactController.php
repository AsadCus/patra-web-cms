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
        $callHistories = CallHistory::latest()->get();
        $user = auth()->user();

        $callHistoriesModalData = CallHistory::where(function ($query) use ($contacts) {
            foreach ($contacts as $contact) {
                $query->orWhere('to_number', $contact->phone_number)
                      ->orWhere('from_number', $contact->phone_number);
            }
        })->latest()->get();

        $ticketHistoriesModalData = Ticket::with('pemohon')
        ->whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })
        ->whereHas('pemohon', function ($query) use ($contacts) {
            foreach ($contacts as $contact) {
                $query->orWhere('phone_number', $contact->phone_number);
            }
        })
        ->latest()
        ->get();


        return view('admin.pages.contacts.index', compact(
            'contacts',
            'callHistoriesModalData',
            'ticketHistoriesModalData',
            'callHistories',
        ));
    }
}
