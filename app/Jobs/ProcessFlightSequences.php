<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessFlightSequences implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public array $flight_dates) {
        $this->onQueue('flight-removal-sequence'); 
    }

    public function handle()
    {
        foreach ($this->flight_dates as $date) {
            flightSequenceByFlightNumber($date);
        }
    }
}
