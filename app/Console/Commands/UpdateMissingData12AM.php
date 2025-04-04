<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UpdateMissingData12AM extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-missing-data-12am';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom function for updating missing data at 12 AM';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // $flight = Flight::where('scrapper_failed', 0)
        //         ->whereNotNull('airline_id')
        //         // ->where(function($query) {
        //         //     $query->where('departure_airport_id', '')
        //         //             ->orWhere('departure_airport_id', 0)
        //         //             ->orWhere('departure_airport_id', null)
        //         //             ->orWhere('arrival_airport_id', '')
        //         //             ->orWhere('arrival_airport_id', 0)
        //         //             ->orWhere('arrival_airport_id', null)
        //         //             ->orWhereNull('std')
        //         //             ->orWhereNull('abn')
        //         //             ->orWhereNull('sta')
        //         //             ->orWhereNull('tdn');
        //         // })
        //         ->where('scheduled_arrival_time', '>=', Carbon::now()->subDays(1)->toDateTimeString())
        //         ->whereDoesntHave('sector_ldm')
        //         ->first();
        // if($flight && function_exists('getFlightData')) {
            if (config('app.url') == "https://dh.avsysdev.com") {
                updateFlightData12AM();
            }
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
