<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\FrequentlyAskedQuestions;
use Illuminate\Validation\ValidationException;

class FrequentlyAskedQuestionsController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:faq-index')->only('index');
        $this->middleware('permission:faq-create')->only('create');
        $this->middleware('permission:faq-show')->only('show');
        $this->middleware('permission:faq-edit')->only('edit');
        $this->middleware('permission:faq-delete')->only('delete');
    }

    public function index(){
        $faqs = FrequentlyAskedQuestions::where('status', 1)->latest()->get();
        return view('admin.pages.faqs.index', compact(
            'faqs',
        ));
    }

    public function create(){
        return view('admin.pages.faqs.create');
    }

    public function store(Request $request){
        try {
            DB::beginTransaction();

            $request->validate([
                'pertanyaan' => 'required',
                'jawaban' => 'required',
            ]);

            $array = [
                'pertanyaan' => $request['pertanyaan'],
                'jawaban' => $request['jawaban'],
                'tag' => implode(',', $request['tags']),
            ];

            FrequentlyAskedQuestions::create($array);

            DB::commit();

            return redirect()->route('admin.faq.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function show($id){
        $faq = FrequentlyAskedQuestions::find($id);
        return view('admin.pages.faqs.show', compact(
            'faq',
        ));
    }

    public function edit($id){
        $faq = FrequentlyAskedQuestions::find($id);
        return view('admin.pages.faqs.edit', compact(
            'faq',
        ));
    }

    public function update(Request $request, $id){
        try {
            DB::beginTransaction();

            $faq = FrequentlyAskedQuestions::find($id);

            $request->validate([
                'pertanyaan' => 'required',
                'jawaban' => 'required',
            ]);

            $array = [
                'pertanyaan' => $request['pertanyaan'],
                'jawaban' => $request['jawaban'],
                'tag' => implode(',', $request['tags']),
            ];

            $faq->update($array);

            DB::commit();

            return redirect()->route('admin.faq.index')->with('success', 'The data has been successfully edited. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy($id){
        try {
            DB::beginTransaction();

            $faq = FrequentlyAskedQuestions::find($id);

            $faq->update([
                'status' => 0,
            ]);

            DB::commit();
            return redirect()->route('admin.faq.index')->with('success', 'The data has been successfully deleted. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }
}
