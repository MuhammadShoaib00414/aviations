<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UpdateScheduleMissingData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-schedule-missing-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom function for updating schedule missing data from Scraped Data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $flight = Flight::where('scrapper_failed', 4)
                ->whereNotNull('airline_id')
                ->where('scheduled_arrival_time', '>=', Carbon::now())
                ->where('scheduled_arrival_time', '<=', Carbon::now()->addDays(1)->toDateTimeString())
                ->whereDoesntHave('sector_ldm')
                ->orderBy('scheduled_arrival_time','ASC')
                ->first();
        if($flight && function_exists('getFlightScheduleData')) {
            Log::info("Starting Update schedule Missing Data Command for Flight#".$flight->id);
            getFlightScheduleData($flight->id);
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
