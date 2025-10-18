<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


class IMAPMsgFailedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $message_id;

    public function __construct($message_id)
    {
        $this->message_id = $message_id;
    }

    public function build()
    {
        return $this->subject('IMAP Message processing failed')
            ->view('email.imap_message_failed');

    }

}
