<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Admin\Flight;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UpdateFlightIdentifier extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-flight-identifier';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $flights = Flight::with('departureAirport','arrivalAirport')
                    ->whereDate('created_at', '<=', '2025-09-24')
                    ->whereNull('flight_identifier')
                    ->orderBy('id','DESC')
                    ->limit(30)
                    ->get();
        if (count($flights) > 0) {
            $updateData     =   [];
            foreach ($flights as $key => $flight) {
                $departureAirportTZ    =   $flight?->departureAirport?->tz_database_time_zone;
                $arrivalAirportTZ      =   $flight?->arrivalAirport?->tz_database_time_zone;

                $std_offset     =   null;
                $sta_offset     =   null;
                if (!empty($departureAirportTZ)) {
                    $std_offset = getTimezoneOffsetAt($departureAirportTZ, $flight->scheduled_departure_time);
                }

                if (!empty($arrivalAirportTZ)) {
                    $sta_offset = getTimezoneOffsetAt($arrivalAirportTZ, $flight->scheduled_arrival_time);
                }

                $flight_identifier = preg_replace('/\s+/', '', $flight->flight_info).'/'.$flight->flight_day;
            
                $updateData[]   =   [
                    'id'            =>  $flight->id,
                    'std_offset'    =>  $std_offset,
                    'sta_offset'    =>  $sta_offset,
                    'flight_identifier' => $flight_identifier
                ];
            }


            if (count($updateData) > 0) {
                $ids = collect($updateData)->pluck('id')->toArray();

                $stdOffsetSql = "CASE id ";
                $staOffsetSql = "CASE id ";
                $flightIdentifierSql = "CASE id ";

                foreach ($updateData as $data) {
                    $id = $data['id'];
                    $stdOffsetSql .= "WHEN {$id} THEN '{$data['std_offset']}' ";
                    $staOffsetSql .= "WHEN {$id} THEN '{$data['sta_offset']}' ";
                    $flightIdentifierSql .= "WHEN {$id} THEN '{$data['flight_identifier']}' ";
                }

                $stdOffsetSql .= "END";
                $staOffsetSql .= "END";
                $flightIdentifierSql .= "END";

                \DB::update("
                    UPDATE flights
                    SET std_offset = {$stdOffsetSql},
                        sta_offset = {$staOffsetSql},
                        flight_identifier = {$flightIdentifierSql}
                    WHERE id IN (" . implode(',', $ids) . ")
                ");
            }
        }
    
    }
}
