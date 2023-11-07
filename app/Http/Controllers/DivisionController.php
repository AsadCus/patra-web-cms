<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class DivisionController extends Controller
{
    /* ------------------------------- permission ------------------------------- */
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:division-index')->only('index');
        $this->middleware('permission:division-create')->only('create');
        $this->middleware('permission:division-show')->only('show');
        $this->middleware('permission:division-edit')->only('edit');
        $this->middleware('permission:division-delete')->only('delete');
    }

    /* ---------------------------------- index --------------------------------- */
    public function index(){
        $divisions = Division::where('status', 1)->latest()->paginate(10);
        return view('admin.pages.divisions.index', compact(
            'divisions',
        ));
    }

    /* --------------------------------- create --------------------------------- */
    public function create(){
        return view('admin.pages.divisions.create');
    }

    /* ---------------------------------- store --------------------------------- */
    public function store(Request $request){
        try {
            DB::beginTransaction();
            
            $request->validate([
                'name' => 'required',
                'acroynm' => 'required|max:5',
            ]);

            $array = [
                'name' => $request['name'],
                'acroynm' => $request['acroynm'],
                'desc' => $request['desc'],
            ];
    
            Division::create($array);

            DB::commit();

            return redirect()->route('admin.division.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* ---------------------------------- show ---------------------------------- */
    public function show($id){
        $division = Division::find($id);
        return view('admin.pages.divisions.show', compact(
            'division',
        ));
    }

    /* ---------------------------------- edit ---------------------------------- */
    public function edit($id){
        $division = Division::find($id);
        return view('admin.pages.divisions.edit', compact(
            'division',
        ));
    }

    /* --------------------------------- update --------------------------------- */
    public function update(Request $request, $id){
        try {
            DB::beginTransaction();

            $division = Division::find($id);

            $request->validate([
                'name' => 'required',
                'acroynm' => 'required|max:5',
            ]);

            $array = [
                'name' => $request['name'],
                'acroynm' => $request['acroynm'],
                'desc' => $request['desc'],
            ];

            $division->update($array);

            DB::commit();

            return redirect()->route('admin.division.index')->with('success', 'The data has been successfully edited. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* --------------------------------- destroy -------------------------------- */
    public function destroy($id){
        try {
            DB::beginTransaction();            

            $division = Division::find($id);
    
            $division->update([
                'status' => 0,
            ]);

            DB::commit();

            return redirect()->route('admin.division.index')->with('success', 'The data has been successfully deleted. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }
}
