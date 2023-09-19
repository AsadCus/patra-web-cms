<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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

    public function index(){
        $operators = User::where('role_id', 3)->where('status', 1)->latest()->paginate(10);
        return view('admin.pages.operators.index', compact(
            'operators',
        ));
    }

    public function create(){
        return view('admin.pages.operators.create');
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
                'role_id' => 3,
            ];
    
            User::create($array);

            return redirect()->route('admin.operator.index')->with('success', 'Data has been created successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function show($id){
        $operator = User::find($id);
        return view('admin.pages.operators.show', compact(
            'operator',
        ));
    }

    public function edit($id){
        $operator = User::find($id);
        return view('admin.pages.operators.edit', compact(
            'operator',
        ));
    }

    public function update(Request $request, $id){
        try {
            $operator = User::find($id);

            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$operator->id,
            ]);

            $array = [
                'name' => $request['name'],
                'email' => $request['email'],
            ];

            if($request['password']){
                $array['password'] = bcrypt($request['password']);
            }

            $operator->update($array);

            return redirect()->route('admin.operator.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            $operator = User::find($id);
    
            $operator->update([
                'status' => 0,
            ]);
    
            return redirect()->route('admin.operator.index')->with('error', 'Data has been deleted successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
