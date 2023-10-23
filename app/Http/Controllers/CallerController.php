<?php

namespace App\Http\Controllers;

use App\Models\Pemohon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CallerController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index']);
        $this->middleware('permission:caller-index')->only('index');
    }

    public function index(){
        $callers = Pemohon::where('status', 1)->latest()->get();
        return view('admin.pages.callers.index', compact(
            'callers',
        ));
    }
}
