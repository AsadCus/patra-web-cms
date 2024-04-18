<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CallHistory;
use App\Models\LogCall;
use Illuminate\Http\Request;
use App\Models\ContactPerson;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CallHistoryController extends Controller
{
    public function index(){
        $callHistories = LogCall::whereNot('time_start', null)->latest()->paginate(10);
        return view('admin.pages.histories.index', compact(
            'callHistories',
        ));
    }

    public function search(Request $request) {
        $query = $request->input('search');
        $callHistories = LogCall::where('final_dn', 'like', "%$query%")
        ->orWhere('from_no', 'like', "%$query%")
        ->orWhere('dial_no', 'like', "%$query%")
        ->orWhere('time_answered', 'like', "%$query%")
        ->orWhere('final_dispname', 'like', "%$query%")
        ->orWhere('from_dn', 'like', "%$query%")
        ->paginate(10);
        return view('admin.pages.histories.search', compact('callHistories'))->render();
    }

    public function addNewContact(Request $request){
        try {
            DB::beginTransaction();

            $request->validate([
                'name' => 'required',
                'phone_number' => 'required',
            ]);

            $array = [
                'name' => $request['name'],
                'phone_number' => $request['phone_number'],
            ];

            ContactPerson::create($array);

            DB::commit();

            return back()->with('success', 'The new contact has been successfully added. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function editContact(Request $request, $id){
        try {
            DB::beginTransaction();

            $contact = ContactPerson::find($id);

            $request->validate([
                'name' => 'required',
                'phone_number' => 'required',
            ]);

            $array = [
                'name' => $request['name'],
                'phone_number' => $request['phone_number'],
            ];

            $contact->update($array);

            DB::commit();

            return back()->with('success', 'The new contact has been successfully added. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function history(){
        // $callHistories = CallHistory::latest()->get()->take(5);
        // $html = view('admin.pages.calls.recentCallHistory', compact('callHistories'))->render();

        $callHistories = LogCall::whereNot('time_start', null)->latest()->get()->take(5);
        $html = view('admin.pages.calls.recentCallHistoryv2', compact('callHistories'))->render();

        return response()->json(['html' => $html]);
    }

    public function historyWithoutAction(){
        // $callHistories = CallHistory::latest()->get()->take(5);
        // $html = view('admin.pages.calls.recentCallHistoryWithoutAction', compact('callHistories'))->render();

        $callHistories = LogCall::whereNot('time_start', null)->latest()->get()->take(5);
        $html = view('admin.pages.calls.recentCallHistoryWithoutActionv2', compact('callHistories'))->render();

        return response()->json(['html' => $html]);
    }

    public function abandoned(){

        $callHistories = LogCall::whereNot('time_start', null)->whereNot('time_end'. null)->whereNot('from_dn', 'QCB')->where('from_no', 'NOT LIKE', '%Ext.%' )->latest()->get()->take(5);
        $html = view('admin.pages.calls.abandonedStatisticHistory', compact('callHistories'))->render();

        return response()->json(['html' => $html]);
    }

    public function callback(){

        // $data = LogCall::where('from_dn', 'QCB')->count();
        $callHistories = LogCall::where('from_dn', 'QCB')->latest()->get()->take(5);
        $html = view('admin.pages.calls.callbackStatisticHistory', compact('callHistories'))->render();

        return response()->json(['html' => $html]);
    }

    public function outbound(){
        $callHistories = CallHistory::whereIn('status', ['makecall'])->latest()->get()->take(10);
        $html = view('admin.pages.calls.outboundStatisticHistory', compact('callHistories'))->render();

        return response()->json(['html' => $html]);
    }

    public function agentBusy(){
        $agents = User::where('role_id', 3)->where('busy', 1)->latest()->get()->take(10);
        $html = view('admin.pages.calls.agentCallStatisticHistory', compact('agents'))->render();

        return response()->json(['html' => $html]);
    }

    public function answered(){
        // $data = LogCall::where('from_dn', 'QCB')->count();
        $callHistories = LogCall::where('final_number', 'like', '%'.'Ext.'.'%')->whereNot('from_dn', 'QCB')->whereNotIn('final_dn', ["7001", "7002"])->get()->take(5);
        $html = view('admin.pages.calls.answeredStatisticHistory', compact('callHistories'))->render();

        return response()->json(['html' => $html]);
    }
}
