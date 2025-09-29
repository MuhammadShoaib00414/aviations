<?php

namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use App\Models\Admin\IMAPMsgs;
use App\Models\Admin\Messages;
use App\Models\FlightSectorLdm;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Jobs\ProcessLdmMessageJob;

class ProcessLdmMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ldm-loadsheet:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process all LDM messages stored in the database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = Carbon::today();

        $messages = Messages::where('message_type', 'LDM')->get();
      
        $totalMessages = $messages->count();
        
        $this->info("Found {$totalMessages} LDM messages to process");

        $processedCount = 0;

        foreach ($messages as $msg) {
            
            $this->info("Dispatching job for message: {$msg->id}");
            ProcessLdmMessageJob::dispatch($msg)->onQueue('process-ldm-messages');
            $processedCount++;
        }

        $this->info("Dispatched {$processedCount} LDM messages for processing.");

        return 0; // Success
    }
}
