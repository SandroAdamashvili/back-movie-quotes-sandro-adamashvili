<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(User $user)
    {
        $notifications = $user->notifications()
            ->with('actor')
            ->latest()
            ->get();

        return response()->json($notifications);
    }

    public function markAsRead(Notification $notification)
    {
        $notification->update([
            'read' => true,
        ]);
    }

    public function markAllAsRead(Request $request)
    {
        $user = $request->user();

        $user->notifications()
            ->where('read', false)
            ->update(['read' => true]);
    }
}
