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
        $currentDate = Carbon::now();
        $today = $currentDate->format('l, d F Y');

        // Join flight_positions with flights table to get flight information
        // $loginLocations = DB::table('flight_positions')
        //     ->leftJoin('flights', 'flight_positions.flight_id', '=', 'flights.id')
        //     ->select(
        //         'flight_positions.*',
        //         'flights.flight_info',
        //         'flights.flight_number_id',
        //         'flights.scheduled_arrival_time',
        //         'flights.scheduled_departure_time'
        //     )
        //     ->whereDate('flight_positions.created_at', $currentDate)
        //     ->orderByDesc('flight_positions.created_at')

        //     ->get();
        $now = Carbon::now();
        $date = $now->toDateString(); // e.g., '2025-05-15'

        $loginLocations = DB::table('flight_positions')
            ->leftJoin('flights', 'flight_positions.flight_id', '=', 'flights.id')
            ->select(
                'flight_positions.*',
                'flights.flight_info',
                'flights.flight_number_id',
                'flights.scheduled_arrival_time',
                'flights.scheduled_departure_time'
            )
            ->whereDate('flight_positions.created_at', $currentDate)
            ->whereTime('flights.scheduled_departure_time', '<=', $now->toTimeString())
            ->whereTime('flights.scheduled_arrival_time', '>=', $now->toTimeString())
            ->whereNotNull('flights.aircraft_id')
            ->where('flights.aircraft_id', '!=', 0)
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
        $date = $now->toDateString(); // e.g., '2025-05-15'

        $flights = DB::table('flights')
            ->whereDate('scheduled_departure_time', $date)
            ->whereDate('scheduled_arrival_time', $date)
            // ->whereTime('scheduled_departure_time', '<=', $now->toTimeString())
            // ->whereTime('scheduled_arrival_time', '>=', $now->toTimeString())
            ->whereNotNull('aircraft_id')
            ->where('aircraft_id', '!=', 0)
            // ->select('id as flight_id', 'aircraft_id')
            // ->limit(1)
            ->get();
        // dd($flights);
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