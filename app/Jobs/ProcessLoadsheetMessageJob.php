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
use App\Models\Admin\Messages as AdminMessages;
use App\libraries\LDSMessageParser;
use App\Models\Admin\IMAPMsgs;


class ProcessLoadsheetMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $messageId;
    public $timeout = 300;
    public $tries = 3;

    public function __construct($messageId)
    {
        $this->messageId = $messageId;
    }


    // public function handle()
    // {
    // //    $parsed_LDS = (new LDSMessageParser($this->message->message))->parse();
    // //    LDSHandler($parsed_LDS, $this->message, $this->message->message);

    //     createFlightSchedule($this->message);
    //     Log::info('Successfully processed message.', ['message_id' => $this->message->id ?? null]);
    // }
    public function handle()
    {
        $message = IMAPMsgs::find($this->messageId); 

        if (!$message) {
            Log::warning('Message not found.', ['message_id' => $this->messageId]);
            return;
        }

        try {
            createFlightSchedule($message);
            Log::info('Successfully processed message.', ['message_id' => $message->id ?? null]);
        } catch (\Exception $e) {
            Log::error('Error processing LDS message.', [
                'message_id' => $message->id ?? null,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
