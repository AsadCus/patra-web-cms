<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Source;
use App\Models\Ticket;
use App\Models\Vehicle;
use App\Models\Category;
use App\Models\Province;
use Illuminate\Http\Request;

class CallController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create']);
        $this->middleware('permission:ticket-index')->only('index');
        $this->middleware('permission:ticket-create')->only('create');
    }

    public function index(){
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })->latest()->get();
        
        return view('admin.pages.calls.index', compact(
            'tickets',
        ));
    }

    public function create(){
        $categories = Category::where('status', 1)->get();
        $vehicles = Vehicle::where('status', 1)->get();
        $drivers = Driver::where('status', 1)->get();
        $sources = Source::where('status', 1)->get();
        $provinces = Province::all();
        return view('admin.pages.calls.create', compact(
            'categories',
            'vehicles',
            'drivers',
            'provinces',
            'sources',
        ));
    }
}
