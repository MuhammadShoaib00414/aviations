<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FlightDelayNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $emailContent;

    /**
     * Create a new message instance.
     */
    public function __construct($emailContent)
    {
        $this->emailContent = $emailContent;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject($this->emailContent['email_subject'])
                    ->view('email.flight_delay_notification')
                    ->with([
                        'emailBody' => $this->emailContent['email_body'],
                    ]);
    }
}