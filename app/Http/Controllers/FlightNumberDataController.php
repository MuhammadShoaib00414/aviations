<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\Admin\FlightNumber;
use Illuminate\Http\Request;

class FlightNumberDataController extends Controller
{
    // public function index()
    // {

    //     $FlightNumbers = FlightNumber::all();
    //     $airports = Airport::select('id', 'name', 'iata_code', 'icao_code', 'latitude', 'longitude')->get();
    //     $handlingAirportIds = Airport::where('handling_airport', 1)->get();
    //     $non_handling_airports = $airports->filter(function ($records) use ($handlingAirportIds) {
    //         return !in_array($records->id, $handlingAirportIds);
    //     });


    // }

    public function updateNullDirectionDistance()
    {
        
        $flightNumbers = FlightNumber::whereNull('bound')
            ->orWhereNull('distance')
            ->with(['departureAirport', 'arrivalAirport'])
            ->get();

        foreach ($flightNumbers as $flight) {

            if (!$flight->departureAirport || !$flight->arrivalAirport) {
                continue;
            }

            
            $depAirport = $flight->departureAirport;
            $arrAirport = $flight->arrivalAirport;

            
            $direction = $arrAirport->handling_airport ? 'In Bound' : 'Out Bound';

            $distance = $this->calculateDistance(
                $depAirport->latitude,
                $depAirport->longitude,
                $arrAirport->latitude,
                $arrAirport->longitude
            );

            // Update the flight record
            $flight->update([
                'bound' => $direction,
                'distance' => $distance
            ]);
        }

        return response()->json(['message' => 'Updated ' . count($flightNumbers) . ' records']);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $R = 6371; // Earth's radius in km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $R * $c;

        return round($distance);
    }
}
