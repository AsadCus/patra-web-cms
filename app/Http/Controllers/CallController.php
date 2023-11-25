<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\CallHistory;
use App\Models\ContactPerson;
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

    public function make(Request $request)
    {
        CallHistory::create([
            'to_number' => $request['phoneNumber'],
            'from_number' => $request['userExtension'],
            'status' => $request['status'],
        ]);

        return response()->json(['message' => 'Lorem ipsum dolor sit amet consectetur adipiscing.']);
    }

    public function getContact(Request $request){
        try {
            $term = $request->input('term');
    
            $contacts = ContactPerson::where('name', 'like', '%' . $term . '%')
                ->orWhere('phone_number', 'like', '%' . $term . '%')
                ->orderBy('id', 'DESC')
                ->get();
    
            $result = [];
            foreach ($contacts as $contact) {
                $result[] = [
                    'label' => $contact->name,
                    'value' => $contact->phone_number
                ];
            }
    
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getContactPerson(Request $request){
        $contactPerson = ContactPerson::where('name', $request['name'])->first();

        return response()->json($contactPerson);
    }
}
