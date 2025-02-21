<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use App\Models\Admin\Airport;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UpdateMissingDataFlightAware extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-missing-data-flightaware';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom function for updating missing data from Scraped Data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $flight = Flight::where('scrapper_failed', 1)
                ->whereNotNull('airline_id')
                ->where('scheduled_arrival_time', '>=', Carbon::now()->subDays(1)->toDateTimeString())
                ->whereDoesntHave('sector_ldm')
                ->first();
        if($flight && function_exists('getFlightDataApi')) {
            Log::info("Starting Update Missing Data Command using FlightAware API for Flight#".$flight->id);
            getFlightDataApi($flight->id);
        }
        sleep(3);
        //New logic
        $h_airports = Airport::where('handling_airport',1)->orderBy('iata_code','ASC')->pluck('id')->toArray();

        $startDate = Carbon::yesterday()->startOfDay();
        $endDate = Carbon::today()->endOfDay();

        $flight = Flight::select('id','airline_id','flight_info','scheduled_departure_time','atd','ata')
                    ->where('is_processed', '<>', 4)
                    ->where('flight_datetime', '>=', $startDate)
                    ->where('flight_datetime', '<=', $endDate)
                    ->where('scheduled_departure_time', '<', Carbon::now())
                    ->where(function ($query) {
                        $query->whereNull('ata')
                              ->orWhereNull('atd');
                    })
                    ->where(function ($query) use ($h_airports) {
                        $query->whereIn('departure_airport_id', $h_airports)
                              ->orWhereIn('arrival_airport_id', $h_airports);
                    })
                    ->whereHas('airline')
                    ->orderBy('scheduled_departure_time', 'asc')
                    ->first();
        if (!empty($flight)) {
            updateFlightTimeup($flight->id);
        }
        //New logic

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
