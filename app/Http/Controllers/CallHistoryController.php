<?php

namespace App\Http\Controllers;

use App\Models\CallHistory;
use App\Models\ContactPerson;
use Illuminate\Http\Request;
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
        $callHistories = CallHistory::latest()->get()->take(5);
        $html = view('admin.pages.calls.histories', compact('callHistories'))->render();

        return response()->json(['html' => $html]);
    }
}
