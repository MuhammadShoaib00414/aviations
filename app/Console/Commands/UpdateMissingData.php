<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class UpdateMissingData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-missing-data';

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
        DB::transaction(function () {
            // Step 1: Soft delete flights (set deleted_at)
            DB::statement("
                UPDATE flights f
                LEFT JOIN (
                  SELECT MIN(id) AS keep_id
                  FROM flights
                  GROUP BY flight_identifier, DATE(flight_datetime)
                ) k ON f.id = k.keep_id
                SET f.deleted_at = NOW()
                WHERE k.keep_id IS NULL
                  AND f.rtr IS NULL
                  AND f.fr IS NULL
                  AND f.frb IS NULL;
            ");

            // Step 2: Delete related flight_sequences
            DB::statement("
                DELETE fs
                FROM flight_sequences fs
                JOIN flights f ON fs.flight_id = f.id
                WHERE f.deleted_at IS NOT NULL;
            ");
        });
        
        $flight = Flight::where('scrapper_failed', 0)
            ->whereNotNull('airline_id')
            ->where(function ($query) {
                $query->whereIn('departure_airport_id', ['', 0, null])
                      ->orWhereIn('arrival_airport_id', ['', 0, null])
                      ->orWhereNull('std')
                      ->orWhereNull('abn')
                      ->orWhereNull('sta')
                      ->orWhereNull('tdn');
            })
            ->whereBetween('scheduled_arrival_time', [
                Carbon::yesterday()->startOfDay()->toDateTimeString(),  // Yesterday 00:00:00
                Carbon::now()->addDays(6)->endOfDay()->toDateTimeString()
            ])
            // ->where('scheduled_arrival_time', '>=', Carbon::today()->startOfDay()->toDateTimeString())
            ->whereDoesntHave('sector_ldm')
            ->orderBy('scheduled_departure_time', 'ASC')
            ->first();
        if($flight && function_exists('updateFlight')) {
            $callFrom   =   'UpdateMissingData';
            updateFlight($flight->id,$callFrom);
            // updateFlightStackDataApi($flight->id,$callFrom);
        }
        /*$flight = Flight::where('scrapper_failed', 0)
            ->whereNotNull('airline_id')
            ->where(function ($query) {
                $query->whereIn('departure_airport_id', ['', 0, null])
                      ->orWhereIn('arrival_airport_id', ['', 0, null])
                      ->orWhereNull('std')
                      ->orWhereNull('abn')
                      ->orWhereNull('sta')
                      ->orWhereNull('tdn');
            })
            ->whereBetween('scheduled_arrival_time', [
                Carbon::yesterday()->startOfDay()->toDateTimeString(),  // Yesterday 00:00:00
                // Carbon::now()->endOfDay()->toDateTimeString()           // Today 23:59:59
                Carbon::tomorrow()->endOfDay()->toDateTimeString()
            ])
            ->whereDoesntHave('sector_ldm')
            ->orderBy('scheduled_departure_time', 'ASC')
            ->first();
        if($flight && function_exists('updateFlightStackDataApi')) {
            $callFrom   =   'UpdateMissingData';
            updateFlight($flight->id,$callFrom);
            // updateFlightStackDataApi($flight->id,$callFrom);
        }*/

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
