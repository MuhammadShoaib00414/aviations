<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FlightDivertedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $flight_id;
    /**
     * Create a new job instance.
     */
    public function __construct($flightId)
    {
        $this->flight_id = $flightId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        \Log::info("Flight Diverted ".$this->flight_id);
        flightDiverted($this->flight_id);
    }
}
