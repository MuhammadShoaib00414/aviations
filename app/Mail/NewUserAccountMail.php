<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewUserAccountMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user; 

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function build()
    {
        return $this->subject('Your Account Has Been Created')
                    ->view('email.new_user_account'); 
    }
}