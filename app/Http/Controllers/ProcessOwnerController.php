<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Division;
use App\Models\Attachment;
use App\Models\FileUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProcessOwnerController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:process-owner-index')->only('index');
        $this->middleware('permission:process-owner-create')->only('create');
        $this->middleware('permission:process-owner-show')->only('show');
        $this->middleware('permission:process-owner-edit')->only('edit');
        $this->middleware('permission:process-owner-delete')->only('delete');
    }

    public function index(){
        $processOwners = User::with('division')->where('role_id', 4)->where('status', 1)->latest()->get();
        return view('admin.pages.process-owners.index', compact(
            'processOwners',
        ));
    }

    public function create(){
        $divisions = Division::where('status', 1)->get();
        return view('admin.pages.process-owners.create', compact(
            'divisions',
        ));
    }

    public function store(Request $request){
        try {
            DB::beginTransaction();
            
            $request->validate([
                'division_id' => 'required',
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required',
            ]);

            $fileUpload = null;

            if ($request->hasFile('attachment')) {
                $fileUpload = FileUpload::create([
                    'name' => 'process-owner',
                    'table_ref' => 'users',
                    'pk_ref' => 'id',
                ]);
        
                foreach ($request->file('attachment') as $attachment) {
                    $fileNameWithoutExtension = pathinfo($attachment->getClientOriginalName(), PATHINFO_FILENAME);
                    $fileExtension = $attachment->getClientOriginalExtension();
                    $fileHash = hash('sha256', $fileNameWithoutExtension);
                    $fileName = date('YmdHis') . '-' . $fileHash . '.' . $fileExtension;
                    $publicPath = public_path('attachments/process-owners/');
                    $filePath = url('/attachments/process-owners/');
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
                'division_id' => $request['division_id'],
                'name' => $request['name'],
                'email' => $request['email'],
                'password' => bcrypt($request['password']),
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
                'file_upload_id' => optional($fileUpload)->id,
                'role_id' => 4,
            ]);

            DB::commit();

            return redirect()->route('admin.process-owner.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with($e->getMessage());
        }
    }

    public function show($id){
        $processOwner = User::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.process-owners.show', compact(
            'processOwner',
        ));
    }

    public function edit($id){
        $processOwner = User::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        $divisions = Division::where('status', 1)->get();
        return view('admin.pages.process-owners.edit', compact(
            'processOwner',
            'divisions',
        ));
    }

    public function update(Request $request, $id){
        try {
            DB::beginTransaction();

            $processOwner = User::with('fileUpload', 'fileUpload.attachments')->find($id);

            $request->validate([
                'division_id' => 'required',
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$processOwner->id,
            ]);

            $array = [
                'division_id' => $request['division_id'],
                'name' => $request['name'],
                'email' => $request['email'],
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
            ];

            if ($request->has('preloaded')) {
                $preloadedArray = $request->input('preloaded');
            
                $processOwnerPreloadedArray = $processOwner->fileUpload->attachments->pluck('id')->toArray();
            
                $divArrays = array_diff($processOwnerPreloadedArray, $preloadedArray);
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
                    $publicPath = public_path('attachments/process-owners/');
                    $filePath = url('/attachments/process-owners/');
                    
                    $fileHash = hash('sha256', $fileNameWithoutExtension);
                    $fileExtension = $attachment->getClientOriginalExtension();
                    $attachment->move($publicPath, $fileHash . '.' . $fileExtension);
                    Attachment::create([
                        'file_upload_id' => $processOwner->fileUpload->id,
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'file_hash' => $fileHash . '.' . $fileExtension,
                    ]);
                }
            }

            if($request['password']){
                $array['password'] = bcrypt($request['password']);
            }

            $processOwner->update($array);

            DB::commit();

            return redirect()->route('admin.process-owner.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            DB::beginTransaction();

            $processOwner = User::find($id);
    
            $processOwner->update([
                'status' => 0,
            ]);

            DB::commit();
    
            return redirect()->route('admin.process-owner.index')->with('success', 'The data has been successfully deleted. This action was completed at ' . now());
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with($e->getMessage());
        }
    }
}
