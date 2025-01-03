<?php

namespace App\Jobs;

use App\Mail\DelayNotificationMail;
use App\Models\DelayCode;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendDelayNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $email;
    protected $delayDetails;

    public $delayCode;


    /**
     * Create a new job instance.
     */
//    public function __construct()
//    {
//        //
//        $this->email = $email;
//        $this->delayDetails = $delayDetails;
//    }

    public function __construct(DelayCode $delayCode)
    {
        $this->delayCode = $delayCode;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $emails = explode(',', $this->delayCode->emailNotificationGroup->email_addresses);

        // Send the email using the mailable class
        Mail::to($emails)
            ->send(new DelayNotificationMail($this->delayCode));
    }
}
