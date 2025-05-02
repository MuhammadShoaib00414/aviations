<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class helpercontroller extends Controller
{
    public function updateFlightInfo($flightid)
    {
        $flightId = $flightid;
        $callFunction = 'something';
    
        updateFlight($flightId, $callFunction);
    
        return response()->json(['status' => 'Flight updated successfully']);
    }
}
