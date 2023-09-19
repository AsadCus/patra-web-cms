<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:category-index')->only('index');
        $this->middleware('permission:category-create')->only('create');
        $this->middleware('permission:category-show')->only('show');
        $this->middleware('permission:category-edit')->only('edit');
        $this->middleware('permission:category-delete')->only('delete');
    }

    public function index(){
        $categories = Category::where('status', 1)->latest()->paginate(10);
        return view('admin.pages.categories.index', compact(
            'categories',
        ));
    }

    public function create(){
        return view('admin.pages.categories.create');
    }

    public function store(Request $request){
        try {
            $request->validate([
                'name' => 'required',
                'icon_url' => 'required',
            ]);
    
            $array = [
                'name' => $request['name'],
                'acronym' => strtoupper(implode('', array_map(fn($word) => $word[0], preg_split('/\s+/', $request['name'])))),
                'icon_url' => $request['icon_url'],
                'input_file' => $request['input_file'],
                'input_location' => $request['input_location'],
                'input_number_plate' => $request['input_number_plate'],
                'input_driver_code' => $request['input_driver_code'],
            ];
    
            Category::create($array);
    
            return redirect()->route('admin.category.index')->with('success', 'Data has been created successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function show($id){
        $category = Category::find($id);
        return view('admin.pages.categories.show', compact(
            'category',
        ));
    }

    public function edit($id){
        $category = Category::find($id);
        return view('admin.pages.categories.edit', compact(
            'category',
        ));
    }

    public function update(Request $request, $id){
        try {
            $category = Category::find($id);

            $request->validate([
                'name' => 'required',
                'icon_url' => 'required',
            ]);

            $array = [
                'name' => $request['name'],
                'acronym' => strtoupper(implode('', array_map(fn($word) => $word[0], preg_split('/\s+/', $request['name'])))),
                'icon_url' => $request['icon_url'],
                'input_file' => $request->has('input_file') ? 1 : null,
                'input_location' => $request->has('input_location') ? 1 : null,
                'input_number_plate' => $request->has('input_number_plate') ? 1 : null,
                'input_driver_code' => $request->has('input_driver_code') ? 1 : null,
            ];

            $category->update($array);

            return redirect()->route('admin.category.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            $category = Category::find($id);
    
            $category->update([
                'status' => 0,
            ]);
    
            return redirect()->route('admin.category.index')->with('error', 'Data has been deleted successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
