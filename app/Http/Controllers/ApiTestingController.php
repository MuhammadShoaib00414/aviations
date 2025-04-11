<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApiTestingController extends Controller
{

    public function flightAware($flightId)
    {
        $callFrom   =   'UpdateMissingData';
            updateFlight($flightId,$callFrom);
            
        // flightAware15Min($flightId,'fr_status',1);
    }

    public function flightSequences($date)
    {
        flightSequenceByFlightNumber($date);
    }

    public function futureFlightSequences()
    {
        futureFlightSequenceByFlightNumber();
    }

    
//     Route::get('/fn_sequences/{date}', function ($date) {
//     futureFlightSequenceByFlightNumber();
//     die("Done");
// });

}
