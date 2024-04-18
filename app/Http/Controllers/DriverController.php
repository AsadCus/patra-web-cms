<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Driver;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class DriverController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:driver-index')->only('index');
        $this->middleware('permission:driver-create')->only('create');
        $this->middleware('permission:driver-show')->only('show');
        $this->middleware('permission:driver-edit')->only('edit');
        $this->middleware('permission:driver-delete')->only('delete');
    }

    public function driverVerification(){
        $users = User::where('status', 1)->where('verification_status', 0)->latest()->paginate(10);
        return view('admin.pages.drivers.verification', compact(
            'users',
        ));
    }

    public function driverPostVerification($id){
        $user = User::find($id);
        $user->update([
            'verification_status' => 1,
        ]);

        if($user){
            $array = [
                'user_id' => $id,
                'driver_code' => 'DRIVER' . (Driver::count() + 1),
            ];

            $driver = Driver::create($array);

            if($driver){
                $mail_data = [
                    'recipient' => $user->email,
                    'from_email' => 'noreply.par@prima-armada-raya.com',
                    'from_nama' => 'Prima Armada Raya',
                    'subject' => 'Email Verification',
                ];

                Mail::send('admin.email.driver-verification', $mail_data, function($message) use ($mail_data){
                    $message->to($mail_data['recipient'])
                    ->from($mail_data['from_email'], $mail_data['from_nama'])
                    ->subject($mail_data['subject']);
                });
            }
        }

        $client = new Client();
        $URI = env("APP_URL_LOCAL_PATRA").'/api/pusher/driver';
        $params['form_params'] = [
            'user_id' => $id,
        ];
        $client->post($URI, $params);

        return redirect()->route('admin.driver.verification')->with('success', 'Data has been verification successfully at ' . now());
    }

    public function index(){
        $drivers = Driver::where('status', 1)->whereHas('user', function($query) {
                        $query->where('verification_status', 1);
                    })->latest()->paginate(10);
        return view('admin.pages.drivers.index', compact(
            'drivers',
        ));
    }

    public function create(){
        return view('admin.pages.drivers.create');
    }

    public function store(Request $request){
        try {
            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'phone_number' => 'required',
                'gender' => 'required',
                'password' => 'required',
            ]);

            $array2 = [
                'name' => $request['name'],
                'email' => $request['email'],
                'password' => bcrypt($request['password']),
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
                'role_id' => 5,
            ];

            $user = User::create($array2);

            $array3 = [
                'user_id' => $user->id,
                'driver_code' => 'DRIVER' . (Driver::count() + 1),
            ];

            $driver = Driver::create($array3);

            $client = new Client();
            $URI = env("APP_URL_LOCAL_PATRA").'/api/pusher/driver';
            $params['form_params'] = [
                'user_id' => $user->id,
            ];
            $client->post($URI, $params);

            return redirect()->route('admin.driver.index')->with('success', 'Data has been created successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function show($id){
        $driver = Driver::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.drivers.show', compact(
            'driver',
        ));
    }

    public function edit($id){
        $driver = Driver::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.drivers.edit', compact(
            'driver',
        ));
    }

    public function update(Request $request, $id){
        try {
            $driver = Driver::with('user', 'fileUpload', 'fileUpload.attachments')->find($id);

            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$driver->user->id,
                'phone_number' => 'required',
                'gender' => 'required',
            ]);

            $array = [
                'name' => $request['name'],
                'email' => $request['email'],
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
            ];

            if($request['password']){
                $array['password'] = bcrypt($request['password']);
            }

            $driver->user->update($array);

            return redirect()->route('admin.driver.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            $driver = Driver::find($id);

            $driver->update([
                'status' => 0,
            ]);

            return redirect()->route('admin.driver.index')->with('error', 'Data has been deleted successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
