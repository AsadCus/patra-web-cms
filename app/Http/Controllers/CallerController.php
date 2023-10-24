<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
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
        $callersGroupByPhoneNumbers = Pemohon::where('status', 1)->latest()->get()->groupBy('phone_number')->map(function ($group) {
            return $group->first();
        });
        $user = auth()->user();

        $tickets = Ticket::with('pemohon')
        ->whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })
        ->latest()->get();
        
        return view('admin.pages.callers.index', compact(
            'callers',
            'callersGroupByPhoneNumbers',
            'tickets',
        ));
    }
}
