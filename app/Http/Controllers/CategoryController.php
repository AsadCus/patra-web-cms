<?php

namespace App\Http\Controllers;

use App\Models\Icon;
use App\Models\Category;
use App\Models\Division;
use App\Models\Priority;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $categories = Category::with('division')->where('status', 1)->latest()->get();
        return view('admin.pages.categories.index', compact(
            'categories',
        ));
    }

    public function create(){
        $divisions = Division::where('status', 1)->get();
        $iconUrls = Icon::all();
        $priorities = Priority::all();
        $categories = Category::whereNull('ref_id')->get();
        return view('admin.pages.categories.create', compact(
            'iconUrls',
            'priorities',
            'categories',
            'divisions',
        ));
    }

    public function store(Request $request){
        try {
            DB::beginTransaction();

            $request->validate([
                'category_or_subcategory' => 'required',
                'ref_id' => 'required_if:category_or_subcategory,subcategory',
                'name' => 'required',
                'division_id' => 'required',
                'priority_id' => 'required',
                'range_time' => 'required',
                'icon_url' => 'required',
            ]);

            $array = [
                'ref_id' => $request['ref_id'],
                'name' => $request['name'],
                'acronym' => strtoupper(implode('', array_map(fn($word) => $word[0], preg_split('/\s+/', $request['name'])))),
                'icon_url' => $request['icon_url'],
                'division_id' => $request['division_id'],
                'priority_id' => $request['priority_id'],
                'range_time' => $request['range_time'],
                'input_file' => $request['input_file'],
                'input_location' => $request['input_location'],
                'input_number_plate' => $request['input_number_plate'],
                'input_driver_code' => $request['input_driver_code'],
            ];

            Category::create($array);

            DB::commit();

            return redirect()->route('admin.category.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function show($id){
        $category = Category::with('priority', 'icon', 'division')->find($id);
        return view('admin.pages.categories.show', compact(
            'category',
        ));
    }

    public function edit($id){
        $divisions = Division::where('status', 1)->get();
        $iconUrls = Icon::all();
        $category = Category::with('priority', 'division')->find($id);
        $priorities = Priority::all();
        $categories = Category::whereNull('ref_id')->whereNotIn('id', [$id])->get();
        return view('admin.pages.categories.edit', compact(
            'iconUrls',
            'category',
            'priorities',
            'categories',
            'divisions',
        ));
    }

    public function update(Request $request, $id){
        try {
            DB::beginTransaction();

            $category = Category::with('priority')->find($id);

            $request->validate([
                'category_or_subcategory' => 'required',
                'ref_id' => 'required_if:category_or_subcategory,subcategory',
                'name' => 'required',
                'priority_id' => 'required',
                'division_id' => 'required',
                'range_time' => 'required',
                'icon_url' => 'required',
            ]);

            $array = [
                'ref_id' => $request['ref_id'],
                'name' => $request['name'],
                'acronym' => strtoupper(implode('', array_map(fn($word) => $word[0], preg_split('/\s+/', $request['name'])))),
                'icon_url' => $request['icon_url'],
                'range_time' => $request['range_time'],
                'division_id' => $request['division_id'],
                'priority_id' => $request['priority_id'],
                'input_file' => $request->has('input_file') ? 1 : null,
                'input_location' => $request->has('input_location') ? 1 : null,
                'input_number_plate' => $request->has('input_number_plate') ? 1 : null,
                'input_driver_code' => $request->has('input_driver_code') ? 1 : null,
            ];

            $category->update($array);

            DB::commit();

            return redirect()->route('admin.category.index')->with('success', 'The data has been successfully edited. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy($id){
        try {
            DB::beginTransaction();

            $category = Category::find($id);

            $category->update([
                'status' => 0,
            ]);

            DB::commit();
            return redirect()->route('admin.category.index')->with('success', 'The data has been successfully deleted. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }
}
