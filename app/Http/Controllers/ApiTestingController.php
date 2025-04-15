<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApiTestingController extends Controller
{

    public function flightAware($flightId)
    {
        updateFlightByFlightAwareJob(57128);
        die();
        flightAware15Min($flightId,'fr_status',1);
    }

    public function flightRadar($flightId)
    {
        $callFrom   =   'UpdateMissingData';
        updateFlight($flightId,$callFrom);            
    }

    public function flightSequences($date)
    {
        flightSequenceByFlightNumber($date);
    }

    public function futureFlightSequences()
    {
        futureFlightSequenceByFlightNumber();
    }

    public function syncAircraftTypes()
    {
        $aircraftTypes =  \App\Models\Admin\AircraftType::all();
        foreach ($aircraftTypes as $key => $aircraftType) {
            $mat = \App\Models\Admin\MasterAircraftType::where(['icao'=>$aircraftType->icao,'iata' =>$aircraftType->iata_name])->first();
            if (!empty($mat)) {
                $aircraftType->update(['aircraft_type_master_id' => $mat->id]);
            } else {
                $mat = \App\Models\Admin\MasterAircraftType::create([
                    'name'=>$aircraftType->name,
                    'icao'=>$aircraftType->icao,
                    'iata' =>$aircraftType->iata_name
                ]);
                if (!empty($mat)) {
                    $aircraftType->update(['aircraft_type_master_id' => $mat->id]);
                }
            }
        }
    }

}
