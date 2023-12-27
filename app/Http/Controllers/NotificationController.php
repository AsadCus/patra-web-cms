<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function notification()
    {
        $userId = auth()->user()->id;
        $userDivisionId = auth()->user()->division_id;
        $notifications = Chat::with('user')
        ->whereNull('read_at')
        ->whereHas('ticket', function ($query) use ($userDivisionId) {
            $query->where('status', 1)
            ->whereHas('ticketHistories', function ($subquery) use ($userDivisionId) {
                $subquery->where('division_id', $userDivisionId);
            });
        })
        ->where(function ($query) use ($userId) {
            $query->where('read_user_id', 'not like', "%{$userId}%")
                ->orWhereNull('read_user_id');
        })
        ->latest()
        ->get();

        $response = [
            'notifications' => $notifications,
            'notification_count' => $notifications->count(),
        ];

        return response()->json($response);
    }
}
