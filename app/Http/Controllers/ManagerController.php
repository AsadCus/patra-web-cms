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

            User::create([
                'name' => $request['name'],
                'email' => $request['email'],
                'password' => bcrypt($request['password']),
                'phone_number' => $request['phone_number'],
                'gender' => $request['gender'],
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
