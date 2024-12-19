<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use App\Models\Admin\DelayCode;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;


class DelayNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

//    public $delayDetails;

    public $delayCode;
//    public $subject;

//    public function __construct($delayDetails)
//    {
//        $this->delayDetails = $delayDetails;
//    }

    public function __construct(DelayCode $delayCode)
    {
        $this->delayCode = $delayCode;
    }

//    public function build()
//    {
//        return $this->subject('Flight Delay Notification')
//            ->view('emails.delay_notification')
//            ->with('delayDetails', $this->delayDetails);
//    }

    public function build()
    {
        return $this->subject('New Delay Code Added')
            ->view('email.delay_notification');

    }

}
