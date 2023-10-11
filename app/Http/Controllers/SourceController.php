<?php

namespace App\Http\Controllers;

use App\Models\Source;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SourceController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:source-index')->only('index');
        $this->middleware('permission:source-create')->only('create');
        $this->middleware('permission:source-show')->only('show');
        $this->middleware('permission:source-edit')->only('edit');
        $this->middleware('permission:source-delete')->only('delete');
    }

    public function index(){
        $sources = Source::where('status', 1)->latest()->paginate(10);
        return view('admin.pages.sources.index', compact(
            'sources',
        ));
    }

    public function create(){
        return view('admin.pages.sources.create');
    }

    public function store(Request $request){
        try {
            $request->validate([
                'name' => 'required',
                'url' => 'required',
                'icon_url' => 'required',
            ]);
    
            $array = [
                'name' => $request['name'],
                'url' => $request['url'],
                'icon_url' => $request['icon_url'],
            ];
    
            $source = Source::create($array);

    
            return redirect()->route('admin.source.index')->with('success', 'Data has been created successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function show($id){
        $source = Source::find($id);
        return view('admin.pages.sources.show', compact(
            'source',
        ));
    }

    public function edit($id){
        $source = Source::find($id);
        return view('admin.pages.sources.edit', compact(
            'source',
        ));
    }

    public function update(Request $request, $id){
        try {
            $source = Source::find($id);

            $request->validate([
                'name' => 'required',
                'url' => 'required',
                'icon_url' => 'required',
            ]);

            $array = [
                'name' => $request['name'],
                'url' => $request['url'],
                'icon_url' => $request['icon_url'],
            ];

            $source->update($array);

            return redirect()->route('admin.source.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy($id){
        try {
            $source = Source::find($id);
    
            $source->update([
                'status' => 0,
            ]);
    
            return redirect()->route('admin.source.index')->with('error', 'Data has been deleted successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
