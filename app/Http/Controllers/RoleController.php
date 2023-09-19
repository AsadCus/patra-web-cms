<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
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
        $roles = Role::where('status', 1)->latest()->paginate(10);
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
            $request->validate([
                'name' => 'required',
                'desc' => 'required',
                'permissions' => 'required|array',
            ]);
    
            $array = [
                'name' => $request['name'],
                'desc' => $request['desc'],
            ];
    
            $role = Role::create($array);

            $role->permissions()->attach($request['permissions']);
    
            return redirect()->route('admin.role.index')->with('success', 'Data has been created successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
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
            $role = Role::find($id);

            $request->validate([
                'name' => 'required',
                'desc' => 'required',
                'permissions' => 'required|array',
            ]);

            $array = [
                'name' => $request['name'],
                'desc' => $request['desc'],
            ];

            $role->update($array);

            $role->permissions()->sync($request['permissions']);

            return redirect()->route('admin.role.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            $role = Role::find($id);
    
            $role->update([
                'status' => 0,
            ]);
    
            return redirect()->route('admin.role.index')->with('error', 'Data has been deleted successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
