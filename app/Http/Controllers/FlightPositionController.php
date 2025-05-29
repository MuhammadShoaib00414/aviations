<?php

namespace App\Http\Controllers;

use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\FlightPosition;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Jobs\SyncFlightPositionDataJob;
use App\Jobs\SyncAircraftDataJob;
use App\Jobs\SyncFlightDataJob;
class FlightPositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function index()
    {
        $now = Carbon::now();
        $date = $now->toDateString(); // e.g., '2025-05-15'
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();

        $flights_id = DB::table('flights')
            ->whereDate('scheduled_departure_time', $date)
            ->whereDate('scheduled_arrival_time', $date)
            ->whereTime('scheduled_departure_time', '<=', $now->toTimeString())
            ->whereTime('scheduled_arrival_time', '>=', $now->toTimeString())
            ->where('airline_id', '=', 49)
            ->select('id as flight_id', 'flight_info')
            // ->limit(1)
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->pluck('flight_id')->toArray();
        $currentDate = Carbon::now();
        $today = $currentDate->format('l, d F Y');
        $loginLocations = DB::table('flight_positions')
            ->leftJoin('flights', 'flight_positions.flight_id', '=', 'flights.id')
            ->leftJoin('airline', 'flights.airline_id',  '=', 'airline.id')
            ->leftJoin('aircraft', 'flights.aircraft_id', '=', 'aircraft.id')
            ->leftJoin('aircraft_types', 'aircraft_types.id', '=', 'flights.aircraft_type_id')
            ->select(
                'flight_positions.lat',
                'flight_positions.lon',
                'flight_positions.fr24_id',
                'flight_positions.label',
                'flight_positions.ac_type',
                'flight_positions.route',
                'flight_positions.reg',
                'flight_positions.callsign',
                'flight_positions.flight',
                'flight_positions.operator',
                'flight_positions.schd_from',
                'flight_positions.schd_to',
                'flight_positions.last_updated_date',
                'flights.flight_info',
                'flights.call_sign',
                'flights.std',
                'flights.sta',
                'flights.flight_number_id',
                'flights.scheduled_arrival_time',
                'flights.scheduled_departure_time',
                'airline.picture', 
                'aircraft.name',
                'aircraft_types.icao'
            )
            ->whereIn('flight_positions.flight_id', $flights_id)
            ->orderByDesc('flight_positions.created_at')
            ->get();
    
        $airports = Airport::where('handling_airport', 1)->get();
        return view('pages.apps.airport-map-view.index', compact('loginLocations', 'today', 'airports'));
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
        // Join flight_positions with flights table to get flight information
        $flightsPositions = DB::table('flight_positions')
            ->leftJoin('flights', 'flight_positions.flight_id', '=', 'flights.id')
            ->select(
                'flight_positions.*',
                'flights.flight_info',
                'flights.flight_number_id',
                'flights.scheduled_arrival_time',
                'flights.scheduled_departure_time'
            )
            ->get();

        return response()->json([
            'flightspositions' => $flightsPositions
        ]);
    }


    public function syncFlightPositionData()
    {
        set_time_limit(0);

        $now = Carbon::now();
        $date = $now->toDateString(); // e.g., '2025-05-27'

        $flights = DB::table('flights')->whereDate('flight_datetime', $date)->orderBy('id', 'asc')->get();
        return response()->json([
            'flight_count' => count($flights),
            'flight' => $flights,
        ]);
    }

    public function dispatchFlightData()
    {
        SyncFlightDataJob::dispatch()->onQueue('update-flight-data');

        return response()->json(['message' => 'Flight sync job dispatched']);
    }

    public function dispatchSyncAircraftDataJob()
    {
        SyncAircraftDataJob::dispatch()->onQueue('update-aircraft-data');

        return response()->json(['message' => 'Aircraft sync job dispatched.']);
    }

    public function dispatchSyncFlightPositionJob()
    {
        SyncFlightPositionDataJob::dispatch()->onQueue('update-flight-position');
        return response()->json(['message' => 'Flight Position sync job dispatched.']);
    }
}