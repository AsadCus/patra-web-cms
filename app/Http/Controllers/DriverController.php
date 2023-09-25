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
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:driver-index')->only('index');
        $this->middleware('permission:driver-create')->only('create');
        $this->middleware('permission:driver-show')->only('show');
        $this->middleware('permission:driver-edit')->only('edit');
        $this->middleware('permission:driver-delete')->only('delete');
    }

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
                'phone_number' => 'required',
                'gender' => 'required',
                'password' => 'required',
            ]);

            if ($request->has('attachment')) {
                $array = [
                    'name' => 'driver',
                    'table_ref' => 'drivers',
                    'pk_ref' => 'id',
                ];
            
                $fileUpload = FileUpload::create($array);
            
                foreach ($request->file('attachment') as $attachment) {
                    $originalFileName = $attachment->getClientOriginalName();
                    
                    $fileNameWithoutExtension = pathinfo($originalFileName, PATHINFO_FILENAME);
                    
                    $fileName = date('YmdHis') . '-' . $originalFileName;
                    $publicPath = public_path('attachments/drivers/');
                    $filePath = url('/attachments/drivers/');
                    
                    $fileHash = hash('sha256', $fileNameWithoutExtension);
                    $fileExtension = $attachment->getClientOriginalExtension();
                    $attachment->move($publicPath, $fileHash . '.' . $fileExtension);
                    Attachment::create([
                        'file_upload_id' => $fileUpload->id,
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'file_hash' => $fileHash . '.' . $fileExtension,
                    ]);
                }
            }
    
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

            if ($request->has('preloaded')) {
                $preloadedArray = $request->input('preloaded');
            
                $driverPreloadedArray = $driver->fileUpload->attachments->pluck('id')->toArray();
            
                $divArrays = array_diff($driverPreloadedArray, $preloadedArray);
                foreach($divArrays as $divArray){
                    Attachment::find($divArray)->update([
                        'status' => 0,
                    ]);
                }
            }

            if($request->has('attachment')){
                foreach ($request->file('attachment') as $attachment) {
                    $originalFileName = $attachment->getClientOriginalName();
                    
                    $fileNameWithoutExtension = pathinfo($originalFileName, PATHINFO_FILENAME);
                    
                    $fileName = date('YmdHis') . '-' . $originalFileName;
                    $publicPath = public_path('attachments/drivers/');
                    $filePath = url('/attachments/drivers/');
                    
                    $fileHash = hash('sha256', $fileNameWithoutExtension);
                    $fileExtension = $attachment->getClientOriginalExtension();
                    $attachment->move($publicPath, $fileHash . '.' . $fileExtension);
                    Attachment::create([
                        'file_upload_id' => $driver->fileUpload->id,
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'file_hash' => $fileHash . '.' . $fileExtension,
                    ]);
                }
            }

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
