<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAllAsRead()
    {
        $admin = auth()->user();
        foreach ($admin->unreadNotifications as $notification) {
            $notification->markAsRead();
        }

        return redirect()->back()->with('success', 'All notifications marked as read!');
    }
}
