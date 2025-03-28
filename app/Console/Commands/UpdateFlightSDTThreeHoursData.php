<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UpdateFlightSDTThreeHoursData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-std-three-hours-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom function for updating STD after between 3 hours missing data from Scraped Data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $currentDateTime = Carbon::now();

        $threeHoursFromNow = $currentDateTime->copy()->addHours(3);

        $flight = Flight::select('id')->whereBetween('scheduled_departure_time', [$currentDateTime, $threeHoursFromNow])
            ->where('sdt_three_hours',0)
            ->first();
        
        if($flight && function_exists('updateFlightStackDataApi')) {
            $callFrom   =   'UpdateFlightSDTThreeHoursData';
            updateFlight($flight->id,$callFrom);
            // updateFlightStackDataApi($flight->id,$callFrom);
            // getFlightSDTThreeHoursData($flight->id);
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
