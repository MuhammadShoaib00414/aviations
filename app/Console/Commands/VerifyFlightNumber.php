<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class VerifyFlightNumber extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:flight-number-verify';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Flight numbers verify.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       
        if(function_exists('flightNumberVerify')) {
            flightNumberVerify();
            // Log::info("flightNumberVerify");
        }
        return Command::SUCCESS;
    }

    /**
     * Validate the format of a date.
     *
     * @param  string  $format
     * @param  string  $date
     * @return bool
     */
    protected function validateDateFormat($format, $date)
    {
        $parsed = date_parse_from_format($format, $date);
        // Check for a correct format and if the date actually exists.
        return $parsed['error_count'] === 0 && $parsed['warning_count'] === 0 && checkdate($parsed['month'], $parsed['day'], $parsed['year']);
    }
}
