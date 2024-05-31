<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class FlightSequences extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:flight-sequences {date}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom command for generating flight sequences for the specified day.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dateArgument = $this->argument('date');
        // Validate the date format
        if (!$this->validateDateFormat('Y-m-d', $dateArgument)) {
            $this->error('The date format is invalid. Please use "yyyy-mm-dd".');
            return Command::FAILURE;
        }

        if(function_exists('flightSequenceByFlightNumber')) {
            flightSequenceByFlightNumber($dateArgument);
            // flightSequenceStoreNew($dateArgument);
            Log::info("Update flight sequences : ".$dateArgument);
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
