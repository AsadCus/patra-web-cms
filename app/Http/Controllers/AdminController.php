<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attachment;
use App\Models\FileUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:admin-index')->only('index');
        $this->middleware('permission:admin-create')->only('create');
        $this->middleware('permission:admin-show')->only('show');
        $this->middleware('permission:admin-edit')->only('edit');
        $this->middleware('permission:admin-delete')->only('delete');
    }

    public function index(){
        $admins = User::where('role_id', 2)->where('status', 1)->latest()->get();
        return view('admin.pages.admins.index', compact(
            'admins',
        ));
    }

    public function create(){
        return view('admin.pages.admins.create');
    }

    public function store(Request $request){
        try {
            DB::beginTransaction();
            
            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required',
            ]);

            $fileUpload = null;

            if ($request->hasFile('attachment')) {
                $fileUpload = FileUpload::create([
                    'name' => 'admins',
                    'table_ref' => 'users',
                    'pk_ref' => 'id',
                ]);
        
                foreach ($request->file('attachment') as $attachment) {
                    $fileNameWithoutExtension = pathinfo($attachment->getClientOriginalName(), PATHINFO_FILENAME);
                    $fileExtension = $attachment->getClientOriginalExtension();
                    $fileHash = hash('sha256', $fileNameWithoutExtension);
                    $fileName = date('YmdHis') . '-' . $fileHash . '.' . $fileExtension;
                    $publicPath = public_path('attachments/admins/');
                    $filePath = url('/attachments/admins/');
                    $attachment->move($publicPath, $fileName);
        
                    Attachment::create([
                        'file_upload_id' => $fileUpload->id,
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'file_hash' => $fileName,
                    ]);
                }
            }
    
            User::create([
                'name' => $request['name'],
                'email' => $request['email'],
                'password' => bcrypt($request['password']),
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
                'file_upload_id' => optional($fileUpload)->id,
                'role_id' => 2,
            ]);

            DB::commit();

            return redirect()->route('admin.admin.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function show($id){
        $admin = User::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.admins.show', compact(
            'admin',
        ));
    }

    public function edit($id){
        $admin = User::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.admins.edit', compact(
            'admin',
        ));
    }

    public function update(Request $request, $id){
        try {
            DB::beginTransaction();

            $admin = User::with('fileUpload', 'fileUpload.attachments')->find($id);

            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$admin->id,
            ]);

            $array = [
                'name' => $request['name'],
                'email' => $request['email'],
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
            ];

            if ($admin->file_upload_id == null) {
                $fileUpload = null;

                if ($request->hasFile('attachment')) {
                    $fileUpload = FileUpload::create([
                        'name' => 'admins',
                        'table_ref' => 'users',
                        'pk_ref' => 'id',
                    ]);
            
                    foreach ($request->file('attachment') as $attachment) {
                        $fileNameWithoutExtension = pathinfo($attachment->getClientOriginalName(), PATHINFO_FILENAME);
                        $fileExtension = $attachment->getClientOriginalExtension();
                        $fileHash = hash('sha256', $fileNameWithoutExtension);
                        $fileName = date('YmdHis') . '-' . $fileHash . '.' . $fileExtension;
                        $publicPath = public_path('attachments/admins/');
                        $filePath = url('/attachments/admins/');
                        $attachment->move($publicPath, $fileName);
            
                        Attachment::create([
                            'file_upload_id' => $fileUpload->id,
                            'file_name' => $fileName,
                            'file_path' => $filePath,
                            'file_hash' => $fileName,
                        ]);
                    }
                }

                $array = [
                    'file_upload_id' => optional($fileUpload)->id,
                ];

            } else {
                if ($request->has('preloaded')) {
                    $preloadedArray = $request->input('preloaded');
                
                    $adminPreloadedArray = $admin->fileUpload->attachments->pluck('id')->toArray();
                
                    $divArrays = array_diff($adminPreloadedArray, $preloadedArray);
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
                        $publicPath = public_path('attachments/admins/');
                        $filePath = url('/attachments/admins/');
                        
                        $fileHash = hash('sha256', $fileNameWithoutExtension);
                        $fileExtension = $attachment->getClientOriginalExtension();
                        $attachment->move($publicPath, $fileHash . '.' . $fileExtension);
                        Attachment::create([
                            'file_upload_id' => $admin->fileUpload->id,
                            'file_name' => $fileName,
                            'file_path' => $filePath,
                            'file_hash' => $fileHash . '.' . $fileExtension,
                        ]);
                    }
                }
            }

            if($request['password']){
                $array['password'] = bcrypt($request['password']);
            }

            $admin->update($array);

            DB::commit();

            return redirect()->route('admin.admin.index')->with('success', 'The data has been successfully edited. This action was completed at ' . now());
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            DB::beginTransaction();

            $admin = User::find($id);
    
            $admin->update([
                'status' => 0,
            ]);

            DB::commit();
    
            return redirect()->route('admin.admin.index')->with('success', 'The data has been successfully deleted. This action was completed at ' . now());
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with($e->getMessage());
        }
    }
}
