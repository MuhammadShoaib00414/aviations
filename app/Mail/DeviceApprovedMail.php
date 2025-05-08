<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DeviceApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $device;

    public function __construct($device)
    {
        $this->device = $device;
    }

    public function build()
    {
        return $this->subject('Your Device Has Been Approved')
                    ->view('email.device_approved');
    }
}
