<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DivisionController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:division-index')->only('index');
        $this->middleware('permission:division-create')->only('create');
        $this->middleware('permission:division-show')->only('show');
        $this->middleware('permission:division-edit')->only('edit');
        $this->middleware('permission:division-delete')->only('delete');
    }

    public function index(){
        $divisions = Division::where('status', 1)->latest()->paginate(10);
        return view('admin.pages.divisions.index', compact(
            'divisions',
        ));
    }

    public function create(){
        return view('admin.pages.divisions.create');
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
    
            Division::create($array);

            return redirect()->route('admin.division.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function show($id){
        $division = Division::find($id);
        return view('admin.pages.divisions.show', compact(
            'division',
        ));
    }

    public function edit($id){
        $division = Division::find($id);
        return view('admin.pages.divisions.edit', compact(
            'division',
        ));
    }

    public function update(Request $request, $id){
        try {
            $division = Division::find($id);

            $request->validate([
                'name' => 'required',
                'desc' => 'required',
            ]);

            $array = [
                'name' => $request['name'],
                'desc' => $request['desc'],
            ];

            $division->update($array);

            return redirect()->route('admin.division.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            $division = Division::find($id);
    
            $division->update([
                'status' => 0,
            ]);
    
            return redirect()->route('admin.division.index')->with('error', 'Data has been deleted successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
