<?php

namespace App\Http\Controllers;

use App\Models\LogAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class StatusController extends Controller
{
    public function status(Request $request){
        try {
            DB::beginTransaction();

            $request->validate([
                'label_id' => 'required',
            ]);

            $array = [
                'user_id' => Auth::id(),
                'label_id' => $request['label_id'],
            ];

            LogAuth::create($array);

            DB::commit();

            return back();
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }
}
