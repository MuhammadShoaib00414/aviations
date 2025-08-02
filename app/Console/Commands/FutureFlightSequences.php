<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\Admin\UpcomingFlightUpdate;
use App\Models\Admin\Flight;

class FutureFlightSequences extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:future-flight-sequences {startDate?} {endDate?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom command for generating flight sequences for the future flights.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $startDate = $this->argument('startDate');
        $endDate  = $this->argument('endDate');
        if (empty($startDate) && empty($endDate)) {
            $startDate = Carbon::now()->addDays(2)->format('Y-m-d');
            $endDate = Carbon::now()->addMonthsNoOverflow(6)->format('Y-m-d');
        }
        \Log::info("FutureFlightSequences working from {$startDate} to {$endDate}");
        futureFlightSequenceByFlightNumber($startDate,$endDate);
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
        /*$last_flight = Flight::select("updated_at")
            ->whereNotNull("updated_at")
            ->where('updated_at', '>', now()->addDay())
            ->orderBy('id', 'desc')
            ->first();
        Log::info(json_encode($last_flight));

        if ($last_flight) {
            $c = UpcomingFlightUpdate::count();

            if ($c > 0) {
                $uc = UpcomingFlightUpdate::where('last_update', '<', $last_flight->updated_at)->first();

                if ($uc) {
                    Log::info("Future flight sequence called (existing update).");
                    $uc->update(['last_update' => $last_flight->updated_at]);
                }
            } else {
                Log::info("Future flight sequence called (new update).");
                futureFlightSequenceByFlightNumber();
                UpcomingFlightUpdate::create(['last_update' => $last_flight->updated_at]);
            }
        } else {
            Log::info("No flight found in the database.");
        }*/
        $parsed = date_parse_from_format($format, $date);
        // Check for a correct format and if the date actually exists.
        return $parsed['error_count'] === 0 && $parsed['warning_count'] === 0 && checkdate($parsed['month'], $parsed['day'], $parsed['year']);
    }
}
