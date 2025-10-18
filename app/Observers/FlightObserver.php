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

        $handling_flight_datetime = fetchHandlingFlightDateTime($flight);
        if (!empty($handling_flight_datetime)) {
            $flight->handling_flight_datetime = $handling_flight_datetime;
        }
        

        if(!empty($flight_dates['arrival']) and !empty($flight_dates['departure'])) {
            // $flight->scheduled_arrival_time     = $flight_dates['arrival'];
            // $flight->scheduled_departure_time   = $flight_dates['departure'];
            $flight->scheduled_arrival_time     = Carbon::parse($flight_dates['arrival'])->toDateTimeString();
            $flight->scheduled_departure_time   = Carbon::parse($flight_dates['departure'])->toDateTimeString();
            $flight->saveQuietly();
        }else if(!empty($flight_dates['arrival']) and empty($flight_dates['departure'])) {
            $newArrivalTime = Carbon::parse($flight_dates['arrival']);
            $flight->scheduled_arrival_time = $newArrivalTime->toDateTimeString();
            $departureTime = $newArrivalTime->copy()->subHours(2);
            if ($departureTime->isSameDay($newArrivalTime)) {
                $flight->scheduled_departure_time = $departureTime->toDateTimeString();
            } else {
                // Agar previous date ban rahi ho to bas utna hi minus karo jitna same date me possible ho
                $midnight = $newArrivalTime->copy()->startOfDay();
                $diffInMinutes = $newArrivalTime->diffInMinutes($midnight); 

                $flight->scheduled_departure_time = $newArrivalTime->copy()->subMinutes($diffInMinutes)->toDateTimeString();
            }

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
            $departureTime = $arrivalTime->copy()->subHours(2);
            // $flight->scheduled_departure_time   = $arrivalTime->subHours(2);
            if ($departureTime->isSameDay($arrivalTime)) {
                $flight->scheduled_departure_time = $departureTime->toDateTimeString();
            } else {
                $midnight = $arrivalTime->copy()->startOfDay();
                $diffInMinutes = $arrivalTime->diffInMinutes($midnight);
                $flight->scheduled_departure_time = $arrivalTime->copy()->subMinutes($diffInMinutes)->toDateTimeString();
            }
            $flight->saveQuietly();
        }else if(empty($arrival_datetime) and empty($departure_datetime) and !empty($flight_datetime)) {
            $flightTime                         = Carbon::parse($flight_datetime);
            $flight->scheduled_arrival_time     = $flightTime->toDateTimeString();
            // $flight->scheduled_departure_time   = $flightTime->subHours(2);
            $departureTime = $flightTime->copy()->subHours(2);

            // Agar subHours(2) karne se date previous din me chali gayi ho
            if ($departureTime->isSameDay($flightTime)) {
                // Safe hai, 2 hours subtract kar do
                $flight->scheduled_departure_time = $departureTime->toDateTimeString();
            } else {
                // Agar previous day ho gaya to midnight se zyada subtract na karo
                $midnight = $flightTime->copy()->startOfDay();
                $diffInMinutes = $flightTime->diffInMinutes($midnight); // jitna same din me peechay available hai
                
                $flight->scheduled_departure_time = $flightTime->copy()->subMinutes($diffInMinutes)->toDateTimeString();
            }

            $flight->saveQuietly();
        } else {
            $flight->saveQuietly();
        }

        \Log::info("Create FlightObserver working flight_id". $flight->id);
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

        $handling_flight_datetime = fetchHandlingFlightDateTime($flight);
        if (!empty($handling_flight_datetime)) {
            $flight->handling_flight_datetime = $handling_flight_datetime;
        }

        if(!empty($flight_dates['arrival']) and !empty($flight_dates['departure'])) {
            $flight->scheduled_arrival_time     = Carbon::parse($flight_dates['arrival'])->toDateTimeString();
            $flight->scheduled_departure_time   = Carbon::parse($flight_dates['departure'])->toDateTimeString();
            $flight->saveQuietly();
        }else if(!empty($flight_dates['arrival']) and empty($flight_dates['departure'])) {
            $newArrivalTime = Carbon::parse($flight_dates['arrival']);
            $flight->scheduled_arrival_time = $newArrivalTime->toDateTimeString();
            $departureTime = $newArrivalTime->copy()->subHours(2);
            if ($departureTime->isSameDay($newArrivalTime)) {
                $flight->scheduled_departure_time = $departureTime->toDateTimeString();
            } else {
                // Agar previous date ban rahi ho to bas utna hi minus karo jitna same date me possible ho
                $midnight = $newArrivalTime->copy()->startOfDay();
                $diffInMinutes = $newArrivalTime->diffInMinutes($midnight); 

                $flight->scheduled_departure_time = $newArrivalTime->copy()->subMinutes($diffInMinutes)->toDateTimeString();
            }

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
            $departureTime = $arrivalTime->copy()->subHours(2);
            if ($departureTime->isSameDay($arrivalTime)) {
                $flight->scheduled_departure_time = $departureTime->toDateTimeString();
            } else {
                $midnight = $arrivalTime->copy()->startOfDay();
                $diffInMinutes = $arrivalTime->diffInMinutes($midnight);
                $flight->scheduled_departure_time = $arrivalTime->copy()->subMinutes($diffInMinutes)->toDateTimeString();
            }
            $flight->saveQuietly();
        }else if(empty($arrival_datetime) and empty($departure_datetime) and !empty($flight_datetime)) {
            $flightTime                         = Carbon::parse($flight_datetime);
            $flight->scheduled_arrival_time     = $flightTime->toDateTimeString();
            // $flight->scheduled_departure_time   = $flightTime->subHours(2);
            $departureTime = $flightTime->copy()->subHours(2);

            // Agar subHours(2) karne se date previous din me chali gayi ho
            if ($departureTime->isSameDay($flightTime)) {
                // Safe hai, 2 hours subtract kar do
                $flight->scheduled_departure_time = $departureTime->toDateTimeString();
            } else {
                // Agar previous day ho gaya to midnight se zyada subtract na karo
                $midnight = $flightTime->copy()->startOfDay();
                $diffInMinutes = $flightTime->diffInMinutes($midnight); // jitna same din me peechay available hai
                
                $flight->scheduled_departure_time = $flightTime->copy()->subMinutes($diffInMinutes)->toDateTimeString();
            }

            $flight->saveQuietly();
        } else {
            $flight->saveQuietly();
        }

        \Log::info("Update FlightObserver working flight_id". $flight->id);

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
}
