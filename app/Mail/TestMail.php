<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $content;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($content = null)
    {
        $this->content = $content;
    }

    /**
     * Set the email content.
     *
     * @param string $content
     * @return void
     */
    public function setContent($content)
    {
        $this->content = $content;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
// TestMail.php - build method
public function build()
{
    $mailContent = $this->content ?? "No content available for this report.";
    
    return $this->markdown('email.test_email')
                ->subject('Flight Handling Report - ' . env('APP_NAME'))
                ->with(['content' => $mailContent]);
}
}