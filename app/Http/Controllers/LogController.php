<?php

namespace App\Http\Controllers;

use App\Models\Log;
use Illuminate\Http\Request;

class LogController extends Controller
{


    
    public function showLogs(Request $request)
    {
        // Get today's date
        $today = now()->startOfDay();

        // Retrieve logs for today with pagination
        $logs = Log::whereDate('created_at', $today->format('Y-m-d'))
                    ->orderBy('created_at', 'desc') // Optional: Order logs by date
                    ->paginate(50); // Adjust the number of items per page as needed

        return view('logs.index', compact('logs'));
    }
}
