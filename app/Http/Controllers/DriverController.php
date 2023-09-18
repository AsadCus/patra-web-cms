<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Attachment;
use App\Models\FileUpload;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DriverController extends Controller
{
    public function index(){
        $drivers = Driver::where('status', 1)->latest()->paginate(10);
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
                'password' => 'required',
            ]);

            $array = [
                'name' => 'vehicle',
                'table_ref' => 'drivers',
                'pk_ref' => 'id',
            ];
    
            $fileUpload = FileUpload::create($array);

            if ($request->has('attachment')) {
                $attachments = $request->file('attachment');
            
                foreach ($attachments as $attachment) {
                    $attachmentName = date('YmdHis') . '-' . $attachment->getClientOriginalName();
                    $attachmentPath = 'attachments/drivers/';
            
                    $attachment->move(public_path($attachmentPath), $attachmentName);
                    $filePath = env('APP_URL') . '/' . $attachmentPath . $attachmentName;
            
                    if (file_exists(public_path($attachmentPath . $attachmentName))) {
                        Attachment::create([
                            'file_upload_id' => $fileUpload->id,
                            'file_name' => $attachmentName,
                            'file_path' => $filePath,
                            'file_hash' => hash_file('sha256', public_path($attachmentPath . $attachmentName)),
                        ]);
                    }
                }
            }
    
            $array2 = [
                'name' => $request['name'],
                'email' => $request['email'],
                'password' => bcrypt($request['password']),
                'role_id' => 4,
            ];
    
            $user = User::create($array2);

            $array3 = [
                'user_id' => $user->id,
                'driver_code' => 'DRIVER' . str_pad(Driver::count() + 1, 5, '0', STR_PAD_LEFT),
                'file_upload_id' => $fileUpload->id,
            ];
    
            Driver::create($array3);
    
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
            $driver = Driver::find($id);

            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$driver->user->id,
            ]);

            $array = [
                'name' => $request['name'],
                'email' => $request['email'],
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
