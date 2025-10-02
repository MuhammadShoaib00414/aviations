<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ETDAdjustFlightTimings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:etd-adjust-flight-timings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom command for adjusting eta for flights.';

    /**
     * Execute the console command.
     */
    public function handle()
    {

      
        $flight = Flight::where(function($query) {
            $query->whereNotNull('scheduled_arrival_time')
            ->whereNotNull('scheduled_departure_time')
            ->whereNotNull('etd')
            ->whereNull('eta');
            
        })
        ->first();

            if(isset($flight)){
                $std = Carbon::parse($flight->scheduled_departure_time);
                $sta = Carbon::parse($flight->scheduled_arrival_time);
                $etd = Carbon::parse($flight->etd);
                $hours_diff = $std->diffInHours($sta);
                $minutes_diff = $hours_diff * 60;
                $eta = $etd->copy()->addMinutes($minutes_diff);
                $flight->eta = $eta;
                $flight->save();
                // Log::info('ETA add for flight# '.$flight->id);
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
