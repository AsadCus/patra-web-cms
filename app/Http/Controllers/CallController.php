<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ticket;
use App\Models\Pemohon;
use App\Models\CallHistory;
use App\Models\HistoryCall;
use App\Models\LogCall;
use Illuminate\Http\Request;
use App\Models\ContactPerson;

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
        $callHistories = CallHistory::latest()->get();
        return view('admin.pages.calls.index', compact(
            'tickets',
            'callHistories',
        ));
    }

    public function make(Request $request)
    {
        if ($request['status'] == 'makecall') {
            $callHistory = CallHistory::create([
                'to_number' => $request['phoneNumber'],
                'from_number' => $request['userExtension'],
                'ref_id' => $request['historyId'],
                'status' => 'makecall',
            ]);

            $user = User::where('extension', $request['userExtension'])->first();
            $user->update([
                'busy' => 1,
            ]);
        } elseif ($request['status'] == 'transfer') {
            CallHistory::create([
                'to_number' => $request['phoneNumber'],
                'from_number' => $request['userExtension'],
                'ref_id' => $request['historyId'],
                'status' => 'transfer',
            ]);

            $phoneNumber = User::where('extension', $request['phoneNumber'])->first();
            if ($phoneNumber) {
                $phoneNumber->update([
                    'busy' => 1,
                ]);
            }

            $userExtension = User::where('extension', $request['userExtension'])->first();
            $userExtension->update([
                'busy' => 0,
            ]);
        }

        return response()->json(['id' => $callHistory['id']]);
    }

    public function hangup(Request $request)
    {
        $user = User::where('extension', $request['userExtension'])->first();
        $user->update([
            'busy' => 0,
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
                $user = User::where('extension', $contact->phone_number)->first();

                $label = $user ? $user->name : $contact->name;

                $result[] = [
                    'label' => $label,
                    'value' => $contact->phone_number
                ];
            }

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function total(){
        $data = LogCall::whereNot('time_start', null)->count();
        return response()->json($data);
    }

    public function callback(){
        $data = LogCall::where('from_dn', 'QCB')->count();
        return response()->json($data);
    }

    public function abandoned(){
        $data = LogCall::where('reason_terminated', 'TerminatedBySrc')->whereNot('final_dn', null)->whereNot('from_dn', 'QCB')->orWhere(function ($query) {
            $query->whereIn('reason_terminated', ['TerminatedBySrc', 'TerminatedByDst'])
                ->where('reason_changed', 'ReplacedDst')
                ->whereIn('final_dn', ["7001", "7002", "8004"]);
        })->count();
        return response()->json($data);
    }

    public function outbound(){
        $data = LogCall::where('from_no', 'like', '%'.'Ext.'.'%')->whereNot('from_dn', 'QCB')->count();
        return response()->json($data);
    }

    public function answered(){
        $data = LogCall::where('final_number', 'like', '%'.'Ext.'.'%')->whereNot('from_dn', 'QCB')->whereNotIn('final_dn', ["7001", "7002"])->count();
        return response()->json($data);
    }

    public function agentBusy(){
        $data = User::where('role_id', 3)->where('busy', 1)->count();
        return response()->json($data);
    }

    public function getContactName(Request $request)
    {
        $term = $request->input('term');

        $contacts = ContactPerson::where('name', $term)->first();

        return response()->json($contacts);
    }

    public function contact($phone_number){
        $phone_number = str_replace("+62", "0", $phone_number);
        $contactPerson = ContactPerson::where('phone_number', $phone_number)->first();
        if ($contactPerson) {
            $name = $contactPerson->name;
        }else{
            $name = '';
        }
        return response()->json($name);
    }

    public function callbackChecking($phone_number){
        // $phone_number = str_replace("+62", "0", urldecode($phone_number));
        $contactPerson = HistoryCall::where('ep', $phone_number)->where('for', 'QCB')->where('aktif', 1)->first();
        if ($contactPerson) {
            $check = $contactPerson->check;
        }else{
            $check = '';
        }
        return response()->json($check);
    }

    public function keren(){
        return response()->json(true);

    }

}
