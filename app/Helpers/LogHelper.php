<?php

namespace App\Helpers;

use App\Models\Log;

class LogHelper
{
    public static function logActivity($userId, $action, $details = null, $ipAddress = null)
    {
        Log::create([
            'user_id' => auth()->id(),  // Assuming you're logging the current authenticated user
            'action' => $action,
            'details' => $details,
            'ip_address' => $ipAddress,
        ]);
    }
}
