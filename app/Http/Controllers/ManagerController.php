<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attachment;
use App\Models\FileUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManagerController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:manager-index')->only('index');
        $this->middleware('permission:manager-create')->only('create');
        $this->middleware('permission:manager-show')->only('show');
        $this->middleware('permission:manager-edit')->only('edit');
        $this->middleware('permission:manager-delete')->only('delete');
    }

    public function index(){
        $managers = User::where('role_id', 6)->where('status', 1)->latest()->get();
        return view('admin.pages.managers.index', compact(
            'managers',
        ));
    }

    public function create(){
        return view('admin.pages.managers.create');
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
                    'name' => 'manager',
                    'table_ref' => 'users',
                    'pk_ref' => 'id',
                ]);
        
                foreach ($request->file('attachment') as $attachment) {
                    $fileNameWithoutExtension = pathinfo($attachment->getClientOriginalName(), PATHINFO_FILENAME);
                    $fileExtension = $attachment->getClientOriginalExtension();
                    $fileHash = hash('sha256', $fileNameWithoutExtension);
                    $fileName = date('YmdHis') . '-' . $fileHash . '.' . $fileExtension;
                    $publicPath = public_path('attachments/managers/');
                    $filePath = url('/attachments/managers/');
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
                'role_id' => 6,
            ]);

            DB::commit();

            return redirect()->route('admin.manager.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with($e->getMessage());
        }
    }

    public function show($id){
        $manager = User::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.managers.show', compact(
            'manager',
        ));
    }

    public function edit($id){
        $manager = User::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.managers.edit', compact(
            'manager',
        ));
    }

    public function update(Request $request, $id){
        try {
            DB::beginTransaction();

            $manager = User::with('fileUpload', 'fileUpload.attachments')->find($id);

            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$manager->id,
            ]);

            $array = [
                'name' => $request['name'],
                'email' => $request['email'],
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
            ];

            if ($request->has('preloaded')) {
                $preloadedArray = $request->input('preloaded');
            
                $managerPreloadedArray = $manager->fileUpload->attachments->pluck('id')->toArray();
            
                $divArrays = array_diff($managerPreloadedArray, $preloadedArray);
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
                    $publicPath = public_path('attachments/managers/');
                    $filePath = url('/attachments/managers/');
                    
                    $fileHash = hash('sha256', $fileNameWithoutExtension);
                    $fileExtension = $attachment->getClientOriginalExtension();
                    $attachment->move($publicPath, $fileHash . '.' . $fileExtension);
                    Attachment::create([
                        'file_upload_id' => $manager->fileUpload->id,
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'file_hash' => $fileHash . '.' . $fileExtension,
                    ]);
                }
            }

            if($request['password']){
                $array['password'] = bcrypt($request['password']);
            }

            $manager->update($array);

            DB::commit();

            return redirect()->route('admin.manager.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            DB::beginTransaction();

            $manager = User::find($id);
    
            $manager->update([
                'status' => 0,
            ]);

            DB::commit();
    
            return redirect()->route('admin.manager.index')->with('success', 'The data has been successfully deleted. This action was completed at ' . now());
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with($e->getMessage());
        }
    }
}
