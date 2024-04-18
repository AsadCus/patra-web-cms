<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Helpers\Email;
use App\Models\Attachment;
use App\Models\FileUpload;
use App\Models\LogAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperatorController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:operator-index')->only('index');
        $this->middleware('permission:operator-create')->only('create');
        $this->middleware('permission:operator-show')->only('show');
        $this->middleware('permission:operator-edit')->only('edit');
        $this->middleware('permission:operator-delete')->only('delete');
    }

    public function history(){
        $operators = LogAuth::whereHas('user', function ($query){
            $query->where('role_id', 3)->where('status', 1);

        })->where('label_id', '!=', null)->latest()->paginate(10);
        return view('admin.pages.operators.history', compact(
            'operators',
        ));
    }

    public function search(Request $request) {
        $query = $request->input('search');

    $operators = LogAuth::whereHas('user', function ($query){
            $query->where('role_id', 3)->where('status', 1);
        })
        ->where('label_id', '!=', null)
        ->where(function($q) use ($query) {
            $q->whereHas('user', function ($q) use ($query) {
                    $q->where('email', 'LIKE', "%$query%")
                      ->orWhere('name', 'LIKE', "%$query%");
                })
              ->orWhereHas('label', function ($q) use ($query) {
                    $q->where('label', 'LIKE', "%$query%");
                })
              ->orWhere('status', 'LIKE', "%$query%");
        })
        ->latest()
        ->paginate(10);

        return view('admin.pages.operators.search', compact('operators'));
    }


    public function index(){
        $operators = User::where('role_id', 3)->where('status', 1)->latest()->get();
        return view('admin.pages.operators.index', compact(
            'operators',
        ));
    }

    public function create(){
        return view('admin.pages.operators.create');
    }

    public function store(Request $request){
        try {
            DB::beginTransaction();

            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required',
            ]);

            User::create([
                'name' => $request['name'],
                'email' => $request['email'],
                'password' => bcrypt($request['password']),
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
                'role_id' => 3,
            ]);

            DB::commit();

            return redirect()->route('admin.operator.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with($e->getMessage());
        }
    }

    public function show($id){
        $operator = User::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.operators.show', compact(
            'operator',
        ));
    }

    public function edit($id){
        $operator = User::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.operators.edit', compact(
            'operator',
        ));
    }

    public function update(Request $request, $id){
        try {
            DB::beginTransaction();

            $operator = User::with('fileUpload', 'fileUpload.attachments')->find($id);

            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$operator->id,
            ]);

            $array = [
                'name' => $request['name'],
                'email' => $request['email'],
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
            ];

            // if ($request->has('preloaded')) {
            //     $preloadedArray = $request->input('preloaded');

            //     $operatorPreloadedArray = $operator->fileUpload->attachments->pluck('id')->toArray();

            //     $divArrays = array_diff($operatorPreloadedArray, $preloadedArray);
            //     foreach($divArrays as $divArray){
            //         Attachment::find($divArray)->update([
            //             'status' => 0,
            //         ]);
            //     }
            // }

            // if($request->has('attachment')){
            //     foreach ($request->file('attachment') as $attachment) {
            //         $originalFileName = $attachment->getClientOriginalName();

            //         $fileNameWithoutExtension = pathinfo($originalFileName, PATHINFO_FILENAME);

            //         $fileName = date('YmdHis') . '-' . $originalFileName;
            //         $publicPath = public_path('attachments/operators/');
            //         $filePath = url('/attachments/operators/');

            //         $fileHash = hash('sha256', $fileNameWithoutExtension);
            //         $fileExtension = $attachment->getClientOriginalExtension();
            //         $attachment->move($publicPath, $fileHash . '.' . $fileExtension);
            //         Attachment::create([
            //             'file_upload_id' => $operator->fileUpload->id,
            //             'file_name' => $fileName,
            //             'file_path' => $filePath,
            //             'file_hash' => $fileHash . '.' . $fileExtension,
            //         ]);
            //     }
            // }

            if($request['password']){
                $array['password'] = bcrypt($request['password']);
            }

            $operator->update($array);

            DB::commit();

            return redirect()->route('admin.operator.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            DB::beginTransaction();

            $operator = User::find($id);

            $operator->update([
                'status' => 0,
            ]);

            DB::commit();

            return redirect()->route('admin.operator.index')->with('success', 'The data has been successfully deleted. This action was completed at ' . now());
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with($e->getMessage());
        }
    }
}
