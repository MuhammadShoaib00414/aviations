<?php

namespace App\Http\Controllers;

use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airport;
use App\Models\FlightPosition;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlightPositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function index()
    {
        $currentDate = Carbon::now();
        $today = $currentDate->format('l, d F Y');
        $loginLocations = DB::table('flight_positions')
        ->whereDate('created_at', $currentDate) // fetches only records created today
            ->orderByDesc('created_at')
            // ->limit(10)
            ->get();
        $airports = Airport::where('handling_airport', 1)->get();
        return view('pages.apps.airport-map-view.index', compact('loginLocations', 'today','airports'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function syncFromRemote()
    {
        $aircrafts = Aircraft::all();
        $types = AircraftType::all();
        return response()->json([
            'aircrafts_count' => count($aircrafts),
            'aircrafts_types_count' => count($types),
            'aircrafts' => $aircrafts,
            'aircraft_types' => $types
        ]);
    }

    public function syncFlightPosition()
    {
        // $flightsPositions = FlightPosition::all();

        $flightsPositions = DB::table('flight_positions')->get();
        
        return response()->json([
            'flightspositions' => $flightsPositions
        ]);
    }
}