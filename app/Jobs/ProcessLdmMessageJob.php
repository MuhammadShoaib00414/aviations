<?php

namespace App\Jobs;

use App\Models\Admin\Messages;
use App\Models\FlightSectorLdm;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Exception;
use App\Models\Admin\Flight;
use App\Models\Admin\Messages as AdminMessages;
use App\libraries\LDMMessageParser;

class ProcessLdmMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $message;
    public $timeout = 300; // 5 minutes timeout
    public $tries = 3; // Retry up to 3 times

    /**
     * Create a new job instance.
     *
     * @param AdminMessages $message
     */
    public function __construct(AdminMessages $message)
    {
        $this->message = $message;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $parsed_LDM = (new LDMMessageParser($this->message->message))->parse();
            
            // Use the new ParseLDMHandler that only saves to FlightSectorLdm table
            if ($this->message->flight_id) {
                ParseLDMHandler($parsed_LDM, $this->message, $this->message->flight_id);
            } else {
                // Fallback to original handler if no flight_id is available
                LDMHandler($parsed_LDM, $this->message);
            }
        } catch (Exception $e) {
            Log::error('Failed to process LDM message: ' . $e->getMessage(), [
                'message_id' => $this->message->id,
                'exception' => $e
            ]);
            throw $e;
        }
    }
}
