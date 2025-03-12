<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LicenseReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $emailData; // Array to hold email data

    /**
     * Create a new message instance.
     */
    public function __construct(array $emailData) // Accept array as argument
    {
        $this->emailData = $emailData;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject($this->emailData['email_subject'])
                    ->view('email.license_reminder')
                    ->with([
                        'emailBody' => $this->emailData['email_body'],
                    ]);
    }
}