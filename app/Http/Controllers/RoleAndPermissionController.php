<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RoleAndPermissionController extends Controller
{
    public function index(){
        $roleAndPermissions = Role::where('status', 1)->latest()->paginate(10);
        return view('admin.pages.role-and-permissions.index', compact(
            'roleAndPermissions',
        ));
    }

    public function create(){
        return view('admin.pages.role-and-permissions.create');
    }

    public function store(Request $request){
        try {
            $request->validate([
                'name' => 'required',
                'desc' => 'required',
            ]);
    
            $array = [
                'name' => $request['name'],
                'desc' => $request['desc'],
            ];
    
            Role::create($array);
    
            return redirect()->route('admin.role-and-permission.index')->with('success', 'Data has been created successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function show($id){
        $roleAndPermission = Role::find($id);
        return view('admin.pages.role-and-permissions.show', compact(
            'roleAndPermission',
        ));
    }

    public function edit($id){
        $roleAndPermission = Role::find($id);
        return view('admin.pages.role-and-permissions.edit', compact(
            'roleAndPermission',
        ));
    }

    public function update(Request $request, $id){
        try {
            $roleAndPermission = Role::find($id);

            $request->validate([
                'name' => 'required',
                'desc' => 'required',
            ]);

            $array = [
                'name' => $request['name'],
                'desc' => $request['desc'],
            ];

            $roleAndPermission->update($array);

            return redirect()->route('admin.role-and-permission.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            $roleAndPermission = Role::find($id);
    
            $roleAndPermission->update([
                'status' => 0,
            ]);
    
            return redirect()->route('admin.role-and-permission.index')->with('error', 'Data has been deleted successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
