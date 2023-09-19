<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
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
        $admins = User::where('role_id', 2)->where('status', 1)->latest()->paginate(10);
        return view('admin.pages.admins.index', compact(
            'admins',
        ));
    }

    public function create(){
        return view('admin.pages.admins.create');
    }

    public function store(Request $request){
        try {
            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required',
            ]);

            $array = [
                'name' => $request['name'],
                'email' => $request['email'],
                'password' => bcrypt($request['password']),
                'role_id' => 2,
            ];
    
            User::create($array);

            return redirect()->route('admin.admin.index')->with('success', 'Data has been created successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function show($id){
        $admin = User::find($id);
        return view('admin.pages.admins.show', compact(
            'admin',
        ));
    }

    public function edit($id){
        $admin = User::find($id);
        return view('admin.pages.admins.edit', compact(
            'admin',
        ));
    }

    public function update(Request $request, $id){
        try {
            $admin = User::find($id);

            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$admin->id,
            ]);

            $array = [
                'name' => $request['name'],
                'email' => $request['email'],
            ];

            if($request['password']){
                $array['password'] = bcrypt($request['password']);
            }

            $admin->update($array);

            return redirect()->route('admin.admin.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            $admin = User::find($id);
    
            $admin->update([
                'status' => 0,
            ]);
    
            return redirect()->route('admin.admin.index')->with('error', 'Data has been deleted successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
