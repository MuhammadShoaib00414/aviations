<?php

namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use App\Models\Admin\IMAPMsgs;
use App\Models\Admin\Messages;
use App\Models\CpmParsedMessage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Jobs\ProcessCpmMessageJob;

class ProcessCpmMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cpm-loadsheet:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process all CPM messages stored in the database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = Carbon::today();

        $messages = Messages::where('message_type', 'CPM')->get()->take(2);
        $totalMessages = $messages->count();
        
        $this->info("Found {$totalMessages} CPM messages to process");

        $processedCount = 0;

        foreach ($messages as $msg) {
            
            $this->info("Dispatching job for message: {$msg->id}");
            ProcessCpmMessageJob::dispatch($msg)->onQueue('process-cpm-messages');
            $processedCount++;
        }

        $this->info("Dispatched {$processedCount} CPM messages for processing.");

        return 0; // Success
    }
}
