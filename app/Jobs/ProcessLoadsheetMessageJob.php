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


class ProcessLoadsheetMessageJob implements ShouldQueue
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

   
    public function handle()
    {
       $parsed_LDS = (new LDSMessageParser($this->message->message))->parse();
       LDSHandler($parsed_LDS, $this->message, $this->message->message);
    }
}
