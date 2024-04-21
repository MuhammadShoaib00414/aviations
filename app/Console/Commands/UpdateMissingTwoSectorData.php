<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateMissingTwoSectorData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-missing-two-sector-data {date}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom function for updating missing 2 sector data from Scraped Data';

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

        $flight = Flight::select('id','flight_info','flight_day','flight_datetime')
                ->whereDate('flight_datetime', $dateArgument)
                ->where('scrapper_failed', 0)
                ->where(function($query) {
                    $query->where('departure_airport_id', '')
                        ->orWhere('departure_airport_id', 0)
                        ->orWhere('departure_airport_id', null)
                        ->orWhere('arrival_airport_id', '')
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhere('arrival_airport_id', null)
                        ->orWhereNull('std')
                        ->orWhereNull('abn')
                        ->orWhereNull('sta')
                        ->orWhereNull('tdn');
                })
                ->whereHas('sector_ldm', function($query){
                    $query->whereNotNull('arrival_id');
                })
                ->first();

        if($flight && function_exists('getFlightData')) {
            $flight_q       = strtolower(str_replace([' ', '-'], '', $flight->flight_info));
            $flight_date    = Carbon::parse($flight->flight_datetime)->format('Y-m-d');
            $response       = getSectorFlightData($flight_date, $flight_q);

           if($response and is_array($response)) {
               $response    = collect($response);
               $flights     = Flight::where('flight_info', $flight->flight_info)
                           ->where('flight_day', $flight->flight_day)
                           ->whereDate('flight_datetime', $flight->flight_datetime)
                           ->get();

               foreach($flights as $flight) {
                   $response_flight = $response
                                        ->where('date', $flight_date)
                                        ->where('from', $flight->departureAirport->iata_code)
                                        ->where('to', $flight->arrivalAirport->iata_code)
                                        ->first();

                   if($response_flight) {
                        if (empty($flight->std) && !empty($response_flight['std'])) {
                           $flight->std = $flight_date.' '.$response_flight['std'];
                        }
                        if (empty($flight->abn) && !empty($response_flight['abn'])) {
                           $flight->abn = $flight_date.' '.$response_flight['abn'];
                        }
                        if (empty($flight->sta) && !empty($response_flight['sta'])) {
                           $flight->sta = $flight_date.' '.$response_flight['sta'];
                        }
                        if (empty($flight->tdn) && !empty($response_flight['tdn'])) {
                           $flight->tdn = $flight_date.' '.$response_flight['tdn'];
                        }
                       $flight->scrapper_failed = 1;
                       $flight->save();
                   }
               }
           }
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
