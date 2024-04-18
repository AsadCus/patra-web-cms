<?php

namespace App\Http\Controllers;

use App\Models\LogAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;


class AuthenticationController extends Controller
{
    public function login(){
        return view('admin.pages.authentications.login');
    }

    public function postLogin(Request $request){
        $this->validate($request, [
            'email' => 'required|email|exists:users,email',
            'password' => 'required',
        ]);

        $credentials = array(
            'email' => $request['email'],
            'password' => $request['password'],
        );

        if (Auth::guard('web')->attempt($credentials)) {
            $user = auth()->user();

            if ($user->status == 1) {
                if ($user->role_id == 5) {
                    Auth::guard('web')->logout();
                    return redirect()->route('admin.login')->with('error', 'You are not allowed to log in.');
                }

                LogAuth::create([
                    'user_id' => $user->id,
                    'label_id' => 1,
                    'status' => 1,
                ]);
                // dd($user);

                if($user->role_id == 3){
                    $client = new Client();
                    $client->get(env("APP_PATRA_3CX").'/setstatus/'.(Auth::user()->extension ?? '').'/avail', [
                    ]);
                }

                return redirect()->route('admin.dashboard');
            } else {
                Auth::guard('web')->logout();
                return redirect()->route('admin.login')->with('error', 'Your account has been deactivated. Please contact support for assistance.');
            }
        } else {
            return back()->with('error', 'The email or password you entered is incorrect. Please try again.');
        }

    }

    public function logout() {
        $user = Auth::id();
        $logout = LogAuth::create([
            'user_id' => $user,
            'label_id' => 6,
            'status' => 0,
        ]);


        if(auth()->user()->role_id == 3){
            $client = new Client();
            $client->get(env("APP_PATRA_3CX").'/setstatus/'.(Auth::user()->extension ?? '').'/oof', [
            ]);
        }


        if($logout){
            Auth::guard('web')->logout();
        }


        return redirect()->route('admin.login')->with('success', 'You have been successfully logged out.');
    }
}
