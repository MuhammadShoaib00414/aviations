<?php

namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use App\Models\Admin\IMAPMsgs;
use App\Models\Admin\Messages;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Jobs\ProcessLoadsheetMessageJob;

class ProcessLoadsheetMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loadsheet:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process all LDS messages stored in the database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting LDS message processing...');
        Log::info('ProcessLoadsheetMessages command started');

        $today = Carbon::today();
        $messages = IMAPMsgs::where('message_type','LDS')->whereDate('created_at', $today)->get();

        $totalMessages = $messages->count();
        $processedCount = 0;

        foreach ($messages as $msg) {
            ProcessLoadsheetMessageJob::dispatch($msg)->onQueue('process-loadsheet-messages');
            $processedCount++;
        }
        return 0; // Success
    }

   
}
