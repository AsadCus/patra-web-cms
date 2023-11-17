<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use App\Models\Driver;
use App\Models\Source;
use App\Models\Ticket;
use App\Models\Vehicle;
use App\Models\Category;
use App\Models\Division;
use App\Models\Province;
use Illuminate\Http\Request;
use App\Models\TicketHistory;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;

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
        })->where('type', 2)->latest()->get();

        return view('admin.pages.calls.index', compact(
            'tickets',
        ));
    }

    public function create($phone_number){
        $categories = Category::where('status', 1)->get();
        $vehicles = Vehicle::where('status', 1)->get();
        $drivers = Driver::where('status', 1)->get();
        $sources = Source::where('status', 1)->get();
        $provinces = Province::all();
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })->latest()->get();

        $client = new Client();
        $client->get(env("APP_PATRA_3CX").'/answer/'.(Auth::user()->extension ?? ''), [
        ]);

        $client = new Client();
        $client->get(env("APP_PATRA_3CX").'/record/'.(Auth::user()->extension ?? '').'/0', [
        ]);

        return view('admin.pages.calls.create', compact(
            'phone_number',
            'categories',
            'vehicles',
            'drivers',
            'provinces',
            'sources',
            'tickets',
        ));
    }
}
