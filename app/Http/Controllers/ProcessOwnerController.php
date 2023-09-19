<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Division;
use Illuminate\Http\Request;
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
        $processOwners = User::where('role_id', 4)->where('status', 1)->latest()->paginate(10);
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
            $request->validate([
                'division_id' => 'required',
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required',
            ]);

            $array = [
                'division_id' => $request['division_id'],
                'name' => $request['name'],
                'email' => $request['email'],
                'password' => bcrypt($request['password']),
                'role_id' => 4,
            ];
    
            User::create($array);

            return redirect()->route('admin.process-owner.index')->with('success', 'Data has been created successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function show($id){
        $processOwner = User::find($id);
        return view('admin.pages.process-owners.show', compact(
            'processOwner',
        ));
    }

    public function edit($id){
        $processOwner = User::find($id);
        $divisions = Division::where('status', 1)->get();
        return view('admin.pages.process-owners.edit', compact(
            'processOwner',
            'divisions',
        ));
    }

    public function update(Request $request, $id){
        try {
            $processOwner = User::find($id);

            $request->validate([
                'division_id' => 'required',
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$processOwner->id,
            ]);

            $array = [
                'division_id' => $request['division_id'],
                'name' => $request['name'],
                'email' => $request['email'],
            ];

            if($request['password']){
                $array['password'] = bcrypt($request['password']);
            }

            $processOwner->update($array);

            return redirect()->route('admin.process-owner.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            $processOwner = User::find($id);
    
            $processOwner->update([
                'status' => 0,
            ]);
    
            return redirect()->route('admin.process-owner.index')->with('error', 'Data has been deleted successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
