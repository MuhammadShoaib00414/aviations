<?php

namespace App\Jobs;

use App\Models\Admin\Messages;
use App\Models\UCMMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Exception;
use App\Models\Admin\Flight;
use App\Models\Admin\Messages as AdminMessages;
use App\libraries\UCMMessageParser;

class ProcessUcmMessageJob implements ShouldQueue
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
            $parsed_UCM = (new UCMMessageParser($this->message->message))->parse();
            UCMHandler($parsed_UCM, $this->message, $this->message->message);
        } catch (Exception $e) {
            Log::error('Failed to process UCM message: ' . $e->getMessage(), [
                'message_id' => $this->message->id,
                'exception' => $e
            ]);
            throw $e;
        }
    }
}
