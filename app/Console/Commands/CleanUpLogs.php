<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Log;

class CleanUpLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'logs:cleanup';
    protected $description = 'Clean up old logs from the database';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Retain logs for the last 30 days
        Log::where('created_at', '<', now()->subDays(30))->delete();
        $this->info('Old logs cleaned up successfully.');
    }
}
