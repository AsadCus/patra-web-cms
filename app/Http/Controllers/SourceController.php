<?php

namespace App\Http\Controllers;

use App\Models\Icon;
use App\Models\Source;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SourceController extends Controller
{
    /* ------------------------------- permission ------------------------------- */
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:source-index')->only('index');
        $this->middleware('permission:source-create')->only('create');
        $this->middleware('permission:source-show')->only('show');
        $this->middleware('permission:source-edit')->only('edit');
        $this->middleware('permission:source-delete')->only('delete');
    }

    /* ---------------------------------- index --------------------------------- */
    public function index(){
        $sources = Source::where('status', 1)->latest()->paginate(10);
        return view('admin.pages.sources.index', compact(
            'sources',
        ));
    }

    /* --------------------------------- create --------------------------------- */
    public function create(){
        $iconUrls = Icon::all();
        return view('admin.pages.sources.create', compact(
            'iconUrls',
        ));
    }

    /* ---------------------------------- store --------------------------------- */
    public function store(Request $request){
        try {
            DB::beginTransaction();

            $request->validate([
                'name' => 'required',
                'icon_url' => 'required',
                'color' => 'required',
            ]);
    
            $array = [
                'name' => $request['name'],
                'url' => $request['url'],
                'icon_url' => $request['icon_url'],
                'color' => $request['color'],
            ];
    
            Source::create($array);
    
            DB::commit();

            return redirect()->route('admin.source.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* ---------------------------------- show ---------------------------------- */
    public function show($id){
        $source = Source::with('icon')->find($id);
        return view('admin.pages.sources.show', compact(
            'source',
        ));
    }

    /* ---------------------------------- edit ---------------------------------- */
    public function edit($id){
        $iconUrls = Icon::all();
        $source = Source::find($id);
        return view('admin.pages.sources.edit', compact(
            'iconUrls',
            'source',
        ));
    }

    /* --------------------------------- update --------------------------------- */
    public function update(Request $request, $id){
        try {
            DB::beginTransaction();

            $source = Source::find($id);

            $request->validate([
                'name' => 'required',
                'icon_url' => 'required',
                'color' => 'required',
            ]);

            $array = [
                'name' => $request['name'],
                'url' => $request['url'],
                'icon_url' => $request['icon_url'],
                'color' => $request['color'],
            ];

            $source->update($array);

            DB::commit();

            return redirect()->route('admin.source.index')->with('success', 'The data has been successfully edited. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy($id){
        try {
            DB::beginTransaction();

            $source = Source::find($id);
    
            $source->update([
                'status' => 0,
            ]);

            DB::commit();
    
            return redirect()->route('admin.source.index')->with('error', 'The data has been successfully deleted. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }
}
