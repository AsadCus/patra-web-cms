<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PermissionController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:permission-index')->only('index');
        $this->middleware('permission:permission-create')->only('create');
        $this->middleware('permission:permission-show')->only('show');
        $this->middleware('permission:permission-edit')->only('edit');
        $this->middleware('permission:permission-delete')->only('destroy');
    }

    public function index(){
        $permissions = Permission::latest()->get();
        return view('admin.pages.permissions.index', compact(
            'permissions',
        ));
    }

    public function create(){
        return view('admin.pages.permissions.create');
    }

    public function store(Request $request){
        try {
            DB::beginTransaction();

            $request->validate([
                'name' => 'required',
            ]);
    
            $array = [
                'name' => $request['name'],
            ];
    
            Permission::create($array);

            DB::commit();
    
            return redirect()->route('admin.permission.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function show($id){
        $permission = Permission::find($id);
        return view('admin.pages.permissions.show', compact(
            'permission',
        ));
    }

    public function edit($id){
        $permission = Permission::find($id);
        return view('admin.pages.permissions.edit', compact(
            'permission',
        ));
    }

    public function update(Request $request, $id){
        try {
            DB::beginTransaction();

            $permission = Permission::find($id);

            $request->validate([
                'name' => 'required',
            ]);

            $array = [
                'name' => $request['name'],
            ];

            $permission->update($array);

            DB::commit();

            return redirect()->route('admin.permission.index')->with('success', 'The data has been successfully edited. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy($id){
        try {
            DB::beginTransaction();

            $permission = Permission::find($id);
    
            $permission->update([
                'status' => 0,
            ]);
    
            DB::commit();
            return redirect()->route('admin.permission.index')->with('success', 'The data has been successfully deleted. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }
}
