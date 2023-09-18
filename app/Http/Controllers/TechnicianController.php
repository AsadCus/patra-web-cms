<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TechnicianController extends Controller
{
    public function index(){
        $technicians = User::where('role_id', 6)->where('status', 1)->latest()->paginate(10);
        return view('admin.pages.technicians.index', compact(
            'technicians',
        ));
    }

    public function create(){
        $divisions = Division::where('status', 1)->get();
        return view('admin.pages.technicians.create', compact(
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
                'role_id' => 6,
            ];
    
            User::create($array);

            return redirect()->route('admin.technician.index')->with('success', 'Data has been created successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function show($id){
        $technician = User::find($id);
        return view('admin.pages.technicians.show', compact(
            'technician',
        ));
    }

    public function edit($id){
        $technician = User::find($id);
        $divisions = Division::where('status', 1)->get();
        return view('admin.pages.technicians.edit', compact(
            'technician',
            'divisions',
        ));
    }

    public function update(Request $request, $id){
        try {
            $technician = User::find($id);

            $request->validate([
                'division_id' => 'required',
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$technician->id,
            ]);

            $array = [
                'division_id' => $request['division_id'],
                'name' => $request['name'],
                'email' => $request['email'],
            ];

            if($request['password']){
                $array['password'] = bcrypt($request['password']);
            }

            $technician->update($array);

            return redirect()->route('admin.technician.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            $technician = User::find($id);
    
            $technician->update([
                'status' => 0,
            ]);
    
            return redirect()->route('admin.technician.index')->with('error', 'Data has been deleted successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
