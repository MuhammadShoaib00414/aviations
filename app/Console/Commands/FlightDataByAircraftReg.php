<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use App\Models\Admin\Airport;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class FlightDataByAircraftReg extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:flight-data-by-aircraft-reg';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom function for flight creation from Scraped Data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $flight = Flight::select('id')->where('is_processed', 0)
                    ->whereNotNull('airline_id')
                    ->whereNotNull('aircraft_id')
                    ->whereNotNull('arrival_airport_id')
                    ->whereIn('arrival_airport_id',$h_airports)
                    ->whereDate('scheduled_arrival_time', '>=', Carbon::now()->format('Y-m-d'))
                    ->orderBy('scheduled_arrival_time','ASC')
                    ->first();
        if($flight && function_exists('getFlightDataByAircraftReg')) {
            Log::info("Starting create flight by aircraft reg#".$flight->id);
            getFlightDataByAircraftReg($flight->id);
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
