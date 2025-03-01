<?php

namespace App\Jobs;

  

use Illuminate\Bus\Queueable;

use Illuminate\Contracts\Queue\ShouldBeUnique;

use Illuminate\Contracts\Queue\ShouldQueue;

use Illuminate\Foundation\Bus\Dispatchable;

use Illuminate\Queue\InteractsWithQueue;

use Illuminate\Queue\SerializesModels;

use App\Mail\TestMail;

use Mail;
use Illuminate\Support\Facades\Log;
use PDF;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;

  

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $details;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    public function __construct($details)
    {

        $this->details = $details;
    }

  

    /**
     * Execute the job.
     *
     * @return void
     */

    // public function handle()
    // {
    //     $email = new TestMail();
    //     Mail::to($this->details['email'])->queue($email->delay(now()->addMinutes($this->details['delay'])));
    //     // Mail::to($this->details['email'])->send($email);
    // }
    public function handle()
    {
        try {
            if (!isset($this->details['email'])) {
                Log::error('Email is missing in SendEmailJob.');
                return;
            }
    
            $email = new TestMail(['flight_id' => $this->details['flight_id'] ?? null]);
            Mail::to($this->details['email'])->queue($email);
        } catch (\Exception $e) {
            Log::error('Error in SendEmailJob: ', ['exception' => $e]);
    
            // Send a simple fallback email
            $fallbackEmail = new TestMail(['flight_id' => $this->details['flight_id'] ?? null]);
            Mail::to($this->details['email'])->send($fallbackEmail);
    
            Log::info('Fallback email sent due to error in FHR report generation.');
        }
    }
    

}