<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use App\Models\Admin\Airport;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UpdateFlightSDTOneHourData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-std-one-hour-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom function for updating STD between 1 hour missing data from Scraped Data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $currentDateTime = Carbon::now();

        $thirtyMinutesNow = $currentDateTime->copy()->addMinutes(100);

        $flight = Flight::select('id')->whereBetween('scheduled_departure_time', [$currentDateTime, $thirtyMinutesNow])
            ->where('sdt_one_hour',0)
            ->first();
        if($flight && function_exists('updateFlightStackDataApi')) {
            $callFrom   =   'UpdateFlightSDTOneHourData';
            updateFlight($flight->id,$callFrom);
            // updateFlightStackDataApi($flight->id,$callFrom);
            // getFlightSDTOneHourData($flight->id);
        }

        if (config('app.url') == "https://dh.avsysdev.com") {
            //New logic
            $h_airports =   Airport::where('handling_airport', 1)->pluck('id')->toArray();
            $startDate = Carbon::yesterday()->startOfDay();
            $endDate = Carbon::today()->endOfDay();

            $cutoffTime = Carbon::now()->addMinutes(20);

            $flight = Flight::select('id','airline_id','flight_info','scheduled_departure_time','atd','ata','tdn','abn')
                        ->where('fr_sat_status', 0)
                        ->where('flight_datetime', '>=', $startDate)
                        ->where('flight_datetime', '<=', $endDate)
                        ->where('scheduled_arrival_time', '>', $cutoffTime)
                        ->where(function ($query) {
                            $query->whereNull('ata')
                                  ->orWhereNull('atd')
                                  ->orWhereNull('tdn')
                                  ->orWhereNull('abn');
                        })
                        ->where(function ($query) use ($h_airports) {
                            $query->whereIn('departure_airport_id', $h_airports)
                                  ->orWhereIn('arrival_airport_id', $h_airports);
                        })
                        ->whereHas('airline')
                        ->orderBy('scheduled_departure_time', 'asc')
                        ->first();
            if (!empty($flight)) {
                flightAware15Min($flight->id,'fr_sat_status',1);
            }
            //New logic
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
