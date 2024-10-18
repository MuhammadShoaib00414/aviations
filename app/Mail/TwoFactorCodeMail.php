<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TwoFactorCodeMail extends Mailable
{
    use Queueable, SerializesModels;
    public $twoFactorCode;
    public $user;
    /**
     * Create a new message instance.
     */
    public function __construct($twoFactorCode,$user)
    {
        $this->twoFactorCode = $twoFactorCode;
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('email.two-factor-code')
                    ->subject('Your 2FA Code - ' . env('APP_NAME'))
                    ->with([
                        'twoFactorCode' => $this->twoFactorCode,
                        'user' => $this->user
                    ]);
    }
}
