<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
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
        $flight = Flight::where('scrapper_failed', 4)
            ->whereNotNull('airline_id')
            // ->where('scheduled_arrival_time', '>=', Carbon::now()->subDays(1)->toDateTimeString())
            ->whereBetween('scheduled_arrival_time', [
                Carbon::yesterday()->startOfDay()->toDateTimeString(),  // Yesterday 00:00:00
                Carbon::now()->endOfDay()->toDateTimeString()           // Today 23:59:59
            ])
            ->whereDoesntHave('sector_ldm')
            ->first();
        if ($flight && function_exists('getFlightDataApi')) {
            
            Log::info("Starting Update Missing Data Command using FlightAware API for Flight#" . $flight->id);
            getFlightDataApi($flight->id);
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
