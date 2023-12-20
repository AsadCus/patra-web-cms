<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function notification()
    {
        $notifications = Chat::with('user')->whereNull('read_at')->latest()->get();
        return response()->json($notifications);
    }
}
