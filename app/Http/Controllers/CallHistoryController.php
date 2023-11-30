<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CallHistory;
use Illuminate\Http\Request;
use App\Models\ContactPerson;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CallHistoryController extends Controller
{
    public function index(){
        $callHistories = CallHistory::latest()->get();
        return view('admin.pages.histories.index', compact(
            'callHistories',
        ));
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

    public function history(){
        $callHistories = CallHistory::latest()->get()->take(7);
        $html = view('admin.pages.calls.history', compact('callHistories'))->render();

        return response()->json(['html' => $html]);
    }

    public function callback(){
        $callHistories = CallHistory::whereNotNull('ref_id')->latest()->get();
        $html = view('admin.pages.calls.history', compact('callHistories'))->render();

        return response()->json(['html' => $html]);
    }

    public function outbound(){
        $callHistories = CallHistory::whereNull('ref_id')->latest()->get();
        $html = view('admin.pages.calls.history', compact('callHistories'))->render();

        return response()->json(['html' => $html]);
    }
    
    public function agentBusy(){
        $callHistories = User::where('role_id', 3)->where('busy', 1)->latest()->get();
        $html = view('admin.pages.calls.agent', compact('callHistories'))->render();

        return response()->json(['html' => $html]);
    }
}
