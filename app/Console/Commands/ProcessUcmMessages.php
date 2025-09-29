<?php

namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use App\Models\Admin\IMAPMsgs;
use App\Models\Admin\Messages;
use App\Models\UCMMessage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Jobs\ProcessUcmMessageJob;

class ProcessUcmMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ucm-loadsheet:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process all UCM messages stored in the database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = Carbon::today();

        $messages = Messages::where('message_type', 'UCM')->select('id','flight_id','message_id','message')->get()->take(2);
        $totalMessages = $messages->count();
       
        $this->info("Found {$totalMessages} UCM messages to process");

        $processedCount = 0;

        foreach ($messages as $msg) {
            
            $this->info("Dispatching job for message: {$msg->id}");
            ProcessUcmMessageJob::dispatch($msg,$msg->flight_id)->onQueue('process-ucm-messages');
            $processedCount++;
        }

        $this->info("Dispatched {$processedCount} UCM messages for processing.");

        return 0; // Success
    }
}
