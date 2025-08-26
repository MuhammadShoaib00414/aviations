<?php

namespace App\Jobs;

use App\Models\Admin\Messages;
use App\Models\Loadsheet;
use App\Services\LoadsheetParserService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Exception;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightCommPDF;
use App\Models\TRC;
use App\Models\ZoneSeating;
use App\Models\Admin\IMAPMsgs;

class ProcessLoadsheetMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $message;
    public $timeout = 300; // 5 minutes timeout
    public $tries = 3; // Retry up to 3 times

    /**
     * Create a new job instance.
     *
     * @param Messages $message
     */
    public function __construct(IMAPMsgs $message)
    {
        $this->message = $message;
    }

   
    public function handle()
    {
        Log::info('ProcessLoadsheetMessageJob started processing message', [
            'message_id' => $this->message->id,
            'message_type' => $this->message->message_type ?? 'unknown',
            'received_datetime' => $this->message->received_datetime ?? 'unknown'
        ]);
        
        createFlightSchedule($this->message);
    }
}
