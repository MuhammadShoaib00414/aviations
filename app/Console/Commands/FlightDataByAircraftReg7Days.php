<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use App\Models\Admin\Airport;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class FlightDataByAircraftReg7Days extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:flight-data-by-aircraft-reg-7-days';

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
        if(function_exists('flightCreateByFlightInfo')) {
            flightCreateByFlightInfo();
        }
        /*$h_airports =   Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $flight = Flight::where('is_processed', 0)
            ->select('id','flight_info','flight_datetime')
            ->whereNotNull('airline_id')
            ->whereNotNull('departure_airport_id')
            ->whereNotNull('arrival_airport_id')
            ->whereBetween('flight_datetime', [Carbon::tomorrow(), Carbon::now()->addDays(8)])
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                      ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->orderBy('flight_datetime', 'ASC')
            ->first();
        if($flight && function_exists('getFlightDataByAircraftReg7Days')) {
            Log::info("Starting create flight using FlightDataByAircraftReg7Days: ".$flight->id.' '.$flight->flight_info);
            getFlightDataByAircraftReg7Days($flight->id);
        }*/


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
