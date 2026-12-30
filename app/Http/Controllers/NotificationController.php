<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{

      /**
    * Mark all notifications as read.
    *
    * @return \Illuminate\Http\JsonResponse
    */
    public function markAsRead(Request $request)
    {
        // Assuming you're using Laravel's built-in notifications
        auth()->user()->unreadNotifications->markAsRead();

        // Return a response to indicate success
        return response()->json(['success' => true]);
    }
}
