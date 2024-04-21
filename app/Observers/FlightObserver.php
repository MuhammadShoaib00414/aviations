<?php

namespace App\Observers;

use App\Models\Admin\Flight;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class FlightObserver implements ShouldHandleEventsAfterCommit
{
    /**
     * Handle the Flight "created" event.
     */
    public function created(Flight $flight): void
    {
        $flight_dates = getAvailableDateTime($flight->id);

        $flight_datetime    = $flight->flight_datetime;
        $arrival_datetime   = $flight->scheduled_arrival_time;
        $departure_datetime = $flight->scheduled_departure_time;

        if(!empty($flight_dates['arrival']) and !empty($flight_dates['departure'])) {
            $flight->scheduled_arrival_time     = $flight_dates['arrival']; //$this->checkDateTime($flight_dates['arrival'], $flight_dates['departure']);
            $flight->scheduled_departure_time   = $flight_dates['departure'];
            $flight->saveQuietly();
        }else if(!empty($flight_dates['arrival']) and empty($flight_dates['departure'])) {
            $newArrivalTime = Carbon::parse($flight_dates['arrival']);
            $flight->scheduled_arrival_time     = $flight_dates['arrival'];
            $flight->scheduled_departure_time   = $newArrivalTime->subHours(2);
            $flight->saveQuietly();
        }else if(empty($flight_dates['arrival']) and !empty($flight_dates['departure'])) {
            $newDepartureTime = Carbon::parse($flight_dates['departure']);
            $flight->scheduled_arrival_time     = $newDepartureTime->addHours(2);
            $flight->scheduled_departure_time   = $flight_dates['departure'];
            $flight->saveQuietly();
        }else if(empty($arrival_datetime) and !empty($departure_datetime)) {
            $departureTime                      = Carbon::parse($departure_datetime);
            $flight->scheduled_arrival_time     = $departureTime->addHours(2);
            $flight->saveQuietly();
        }else if(!empty($arrival_datetime) and empty($departure_datetime)) {
            $arrivalTime                        = Carbon::parse($arrival_datetime);
            $flight->scheduled_departure_time   = $arrivalTime->subHours(2);
            $flight->saveQuietly();
        }else if(empty($arrival_datetime) and empty($departure_datetime) and !empty($flight_datetime)) {
            $flightTime                         = Carbon::parse($flight_datetime);
            $flight->scheduled_arrival_time     = $flightTime->toDateTimeString();
            $flight->scheduled_departure_time   = $flightTime->subHours(2);
            $flight->saveQuietly();
        }
    }

    /**
     * Handle the Flight "updated" event.
     */
    public function updated(Flight $flight): void
    {
        $flight_dates = getAvailableDateTime($flight->id);

        $flight_datetime    = $flight->flight_datetime;
        $arrival_datetime   = $flight->scheduled_arrival_time;
        $departure_datetime = $flight->scheduled_departure_time;

        if(!empty($flight_dates['arrival']) and !empty($flight_dates['departure'])) {
            $flight->scheduled_arrival_time     = $flight_dates['arrival']; //$this->checkDateTime($flight_dates['arrival'], $flight_dates['departure']);
            $flight->scheduled_departure_time   = $flight_dates['departure'];
            $flight->saveQuietly();
        }else if(!empty($flight_dates['arrival']) and empty($flight_dates['departure'])) {
            $newArrivalTime = Carbon::parse($flight_dates['arrival']);
            $flight->scheduled_arrival_time     = $flight_dates['arrival'];
            $flight->scheduled_departure_time   = $newArrivalTime->subHours(2);
            $flight->saveQuietly();
        }else if(empty($flight_dates['arrival']) and !empty($flight_dates['departure'])) {
            $newDepartureTime = Carbon::parse($flight_dates['departure']);
            $flight->scheduled_arrival_time     = $newDepartureTime->addHours(2);
            $flight->scheduled_departure_time   = $flight_dates['departure'];
            $flight->saveQuietly();
        }else if(empty($arrival_datetime) and !empty($departure_datetime)) {
            $departureTime                      = Carbon::parse($departure_datetime);
            $flight->scheduled_arrival_time     = $departureTime->addHours(2);
            $flight->saveQuietly();
        }else if(!empty($arrival_datetime) and empty($departure_datetime)) {
            $arrivalTime                        = Carbon::parse($arrival_datetime);
            $flight->scheduled_departure_time   = $arrivalTime->subHours(2);
            $flight->saveQuietly();
        }else if(empty($arrival_datetime) and empty($departure_datetime) and !empty($flight_datetime)) {
            $flightTime                         = Carbon::parse($flight_datetime);
            $flight->scheduled_arrival_time     = $flightTime->toDateTimeString();
            $flight->scheduled_departure_time   = $flightTime->subHours(2);
            $flight->saveQuietly();
        }
    }

    /**
     * Handle the Flight "deleted" event.
     */
    public function deleted(Flight $flight): void
    {
        //
    }

    /**
     * Handle the Flight "restored" event.
     */
    public function restored(Flight $flight): void
    {
        //
    }

    /**
     * Handle the Flight "force deleted" event.
     */
    public function forceDeleted(Flight $flight): void
    {
        //
    }

    /*private function checkDateTime($scheduled_arrival_time, $scheduled_departure_time) {
        $scheduled_arrival_time = Carbon::parse($scheduled_arrival_time, 'UTC');
        $scheduled_departure_time = Carbon::parse($scheduled_departure_time, 'UTC');
        if($scheduled_arrival_time < $scheduled_departure_time) {
            $scheduled_arrival_time = $scheduled_arrival_time->addDay();
            Flight::query()->whereNotNull('sta')->update(['sta' => DB::raw('DATE_ADD(sta, INTERVAL 1 DAY)')]);
            Flight::query()->whereNotNull('pta')->update(['pta' => DB::raw('DATE_ADD(pta, INTERVAL 1 DAY)')]);
            Flight::query()->whereNotNull('eta')->update(['eta' => DB::raw('DATE_ADD(eta, INTERVAL 1 DAY)')]);
            Flight::query()->whereNotNull('ata')->update(['ata' => DB::raw('DATE_ADD(ata, INTERVAL 1 DAY)')]);
            Flight::query()->whereNotNull('tdn')->update(['tdn' => DB::raw('DATE_ADD(tdn, INTERVAL 1 DAY)')]);
        }
        return $scheduled_arrival_time;
    }*/
}
