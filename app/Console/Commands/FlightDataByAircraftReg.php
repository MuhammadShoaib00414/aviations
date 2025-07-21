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
        $h_airports =   Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $flight     =   Flight::where('is_processed', 0)
            ->select('id','flight_info','flight_datetime')
            ->whereNotNull('airline_id')
            ->whereNotNull('departure_airport_id')
            ->whereNotNull('arrival_airport_id')
            ->whereDate('flight_datetime', Carbon::today())
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                      ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->where('status','Active')
            ->orderBy('flight_datetime', 'ASC')
            ->first();
        if($flight && function_exists('getFlightDataByAircraftReg')) {
            Log::info("Starting create flight using FlightDataByAircraftReg: ".$flight->id.' '.$flight->flight_info);
            getFlightDataByAircraftReg($flight->id);
        }
        
        // if (config('app.url') == "https://dh.avsysdev.com") {
        //     //New logic
        //     $startDate = Carbon::yesterday()->startOfDay();
        //     $endDate = Carbon::today()->endOfDay();

        //     $cutoffTime = Carbon::now()->subMinutes(15);

        //     $flight = Flight::select('id','airline_id','flight_info','scheduled_departure_time','atd','ata')
        //                 ->where('is_processed', '<>', 5)
        //                 ->where('is_processed', '<>', 4)
        //                 ->where('flight_datetime', '>=', $startDate)
        //                 ->where('flight_datetime', '<=', $endDate)
        //                 ->where('scheduled_departure_time', '<', $cutoffTime)
        //                 ->where(function ($query) {
        //                     $query->whereNull('ata')
        //                           ->orWhereNull('atd')
        //                           ->orWhereNull('tdn')
        //                           ->orWhereNull('abn');
        //                 })
        //                 ->where(function ($query) use ($h_airports) {
        //                     $query->whereIn('departure_airport_id', $h_airports)
        //                           ->orWhereIn('arrival_airport_id', $h_airports);
        //                 })
        //                 ->whereHas('airline')
        //                 ->orderBy('scheduled_departure_time', 'asc')
        //                 ->first();
        //     if (!empty($flight)) {
        //         updateFlightTimeup($flight->id);
        //     }
        //     //New logic
        // }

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
