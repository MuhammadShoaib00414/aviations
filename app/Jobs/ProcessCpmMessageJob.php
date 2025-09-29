<?php

namespace App\Jobs;

use App\Models\Admin\Messages;
use App\Models\CpmParsedMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Exception;
use App\Models\Admin\Flight;
use App\Models\Admin\Messages as AdminMessages;
use App\libraries\CPMMessageParser;

class ProcessCpmMessageJob implements ShouldQueue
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
            $parsed_CPM = (new CPMMessageParser($this->message->message))->parse();
            CPMHandler($parsed_CPM, $this->message, $this->message->message,$this->message->flight_id);
        } catch (Exception $e) {
            Log::error('Failed to process CPM message: ' . $e->getMessage(), [
                'message_id' => $this->message->id,
                'exception' => $e
            ]);
            throw $e;
        }
    }
}
