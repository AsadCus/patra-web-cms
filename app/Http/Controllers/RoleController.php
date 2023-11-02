<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RoleController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:role-index')->only('index');
        $this->middleware('permission:role-create')->only('create');
        $this->middleware('permission:role-show')->only('show');
        $this->middleware('permission:role-edit')->only('edit');
        $this->middleware('permission:role-delete')->only('delete');
    }

    public function index(){
        $roles = Role::where('status', 1)->where('id', '!=', 1)->latest()->paginate(10);
        return view('admin.pages.roles.index', compact(
            'roles',
        ));
    }

    public function create(){
        $permissions = Permission::all();
        return view('admin.pages.roles.create', compact(
            'permissions',
        ));
    }

    public function store(Request $request){
        try {
            DB::beginTransaction();

            $request->validate([
                'name' => 'required',
                'desc' => 'required',
                'permissions' => 'required',
            ]);
    
            $array = [
                'name' => $request['name'],
                'desc' => $request['desc'],
            ];
    
            $role = Role::create($array);

            $role->permissions()->attach($request['permissions']);

            DB::commit();
    
            return redirect()->route('admin.role.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function show($id){
        $role = Role::with('permissions')->find($id);
        $permissions = Permission::all();
        return view('admin.pages.roles.show', compact(
            'role',
            'permissions',
        ));
    }

    public function edit($id){
        $role = Role::with('permissions')->find($id);
        $permissions = Permission::all();
        return view('admin.pages.roles.edit', compact(
            'role',
            'permissions',
        ));
    }

    public function update(Request $request, $id){
        try {
            DB::beginTransaction();

            $role = Role::find($id);

            $request->validate([
                'name' => 'required',
                'desc' => 'required',
                'permissions' => 'required',
            ]);

            $array = [
                'name' => $request['name'],
                'desc' => $request['desc'],
            ];

            $role->update($array);

            $role->permissions()->sync($request['permissions']);

            DB::commit();

            return redirect()->route('admin.role.index')->with('success', 'The data has been successfully edited. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy($id){
        try {
            DB::beginTransaction();

            $role = Role::find($id);
    
            $role->update([
                'status' => 0,
            ]);
    
            DB::commit();
            return redirect()->route('admin.role.index')->with('success', 'The data has been successfully deleted. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }
}
