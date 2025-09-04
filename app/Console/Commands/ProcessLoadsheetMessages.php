<?php

namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use App\Models\Admin\IMAPMsgs;
use App\Models\Admin\Messages;
use App\Models\Loadsheet;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Jobs\ProcessLoadsheetMessageJob;
use Google\Protobuf\Internal\Message;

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
    // public function handle()
    // {

    //     $today = Carbon::today();
    //     $messages = Messages::where('message_type', 'LDS')

    //     ->get();


    //     $totalMessages = $messages->count();
    //    dd($totalMessages);
    //     $this->info("Found {$totalMessages} LDS messages to process");

    //     $processedCount = 0;
    //     $skippedCount = 0;

    //     foreach ($messages as $msg) {
    //         // Check if loadsheet already exists for this message
    //         $existingLoadsheet = Loadsheet::where('message_id', $msg->id)->first();
    //         if ($existingLoadsheet) {
    //             $skippedCount++;
    //             continue;
    //         }   
    //         ProcessLoadsheetMessageJob::dispatch($msg)->onQueue('process-loadsheet-messages');
    //         $processedCount++;
    //     }
    //     return 0; // Success
    // }
    public function handle()
    {
        $today = Carbon::today();

        $messages = Messages::where('message_type', 'LDS')->get();
        $totalMessages = $messages->count();
        // dd($totalMessages);
        $this->info("Found {$totalMessages} LDS messages to process");

        $processedCount = 0;

        foreach ($messages as $msg) {
            // Always dispatch the job, no skipping
            $this->info("Dispatching job for message: {$msg->id}");
            ProcessLoadsheetMessageJob::dispatch($msg)->onQueue('process-loadsheet-messages');
            $processedCount++;
        }

        $this->info("Dispatched {$processedCount} LDS messages for processing.");

        return 0; // Success
    }

}
