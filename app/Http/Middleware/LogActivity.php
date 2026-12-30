<?php

namespace App\Http\Middleware;

use App\Helpers\LogHelper;
use App\Models\Log;
use Closure;
use Illuminate\Support\Facades\Auth;

class LogActivity
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if (Auth::check()) {
            $userId = Auth::id();
            $action = $request->method() . ' ' . $request->path();
            $details = $request->fullUrl();
            $ipAddress = $request->ip();

            Log::create([
                'user_id' => $userId,
                'action' => $action,
                'details' => $details,
                'ip_address' => $ipAddress,
            ]);
        }

        return $response;
    }
}
