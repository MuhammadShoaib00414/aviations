<?php

namespace App\Http\Controllers;

use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightStaff;
use Illuminate\Http\Request;

class OTPNetworkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch dynamic data
        $airlines = Airline::all(); // Assuming Airline is a model
       
        $airports = Airport::where('handling_airport', 1)->get(); // Assuming Airport is a model
        $flights = Flight::all(); // Assuming Flight is a model
        

        $types = ['Departure', 'Arrival', 'All'];
        $years = $flights->map(function ($flight) {
            return date('Y', strtotime($flight->flight_datetime));
        })->unique();
        $months = [
            '01' => 'Jan',
            '02' => 'Feb',
            '03' => 'Mar',
            '04' => 'Apr',
            '05' => 'May',
            '06' => 'Jun',
            '07' => 'Jul',
            '08' => 'Aug',
            '09' => 'Sep',
            '10' => 'Oct',
            '11' => 'Nov',
            '12' => 'Dec'
        ];
        $delayFlights = Flight::with('airline')->get();
        return view('pages.apps.occ.punctuality.punctuality-network', compact('airlines', 'airports', 'flights', 'types', 'years', 'months', 'delayFlights'));
    }

    public function getOptData(Request $request)
    {
        // Retrieve flights with airline data
        $airlines = Airline::all(); // Assuming Airline is a model
       
        $delayFlights = Flight::with('airline')->get();

        $data = $delayFlights->map(function ($flight, $key) {
            $itineraryParts = explode('-', string: $flight->itinerary ?? '');
            $aircraft = Aircraft::where('airline_id', $flight->airline_id)->first();

            if ($aircraft) {
                $aircraft_type = AircraftType::where('id', $aircraft->aircraft_type_id)->first();
                // Continue processing with $aircraft_type
            }
            
            return [
                'no' => $key + 1,
                'airline' => [
                    'name' => $flight->airline->name ?? 'N/A',
                    'logo_url' => $flight->airline->picture ?? null, // Add image URL here
                ],
                'date' => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-y') : '---',
                'flight_number' => $flight->flight_info ?? 'N/A',
                'note' => $flight->note ?? '',
                'from' => $itineraryParts[0] ?? 'N/A', // First part of itinerary is "From"
                'to' => $itineraryParts[1] ?? 'N/A', // Second part of itinerary is "To"
                'ac' => $aircraft->name ?? 'N/A',
                'ac_type' => $aircraft_type->icao ?? 'N/A',
                'std' => $flight->std ? \Carbon\Carbon::parse($flight->std)->format('d-M-y H:i') : '---',
                'ptd' => $flight->ptd ? \Carbon\Carbon::parse($flight->ptd)->format('H:i') : '---',
                'etd' => $flight->etd ? \Carbon\Carbon::parse($flight->etd)->format('H:i') : '---',
                'abn' => $flight->abn ? \Carbon\Carbon::parse($flight->abn)->format('H:i') : '---',
                'dl1' => $flight->delay_1 ?? 'N/A',
                'time1' => $flight->delay_time_1 ?? 'N/A',
                'dl2' => $flight->delay_2 ?? 'N/A',
                'time2' => $flight->delay_time_2 ?? 'N/A',
                'dl3' => $flight->delay_3 ?? 'N/A',
                'time3' => $flight->delay_time_3 ?? 'N/A',
                'sta' =>  $flight->sta ? \Carbon\Carbon::parse($flight->sta)->format('d-M-y H:i') : '---',
                'pta' =>  $flight->pta ? \Carbon\Carbon::parse($flight->pta)->format('H:i') : '---',
                'eta' => $flight->eta ? \Carbon\Carbon::parse($flight->eta)->format('H:i') : '---',
                'ata' => $flight->ata ? \Carbon\Carbon::parse($flight->ata)->format('H:i') : '---',
                'tdn' => $flight->tdn ? \Carbon\Carbon::parse($flight->tdn)->format('H:i') : '---',
            ];
        });

        return response()->json(['data' => $data]);
    }


    public function filter(Request $request)
    {
        $query = Flight::query();

        // Apply filters
        if ($request->filled('airline_id')) {
            $query->where('airline_id', $request->airline_id);
        }
        if ($request->filled('airport_id')) {
            $query->where('airport_id', $request->airport_id);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
        }

        // Fetch results
        $filteredFlights = $query->get();

        return view('pages.apps.occ.punctuality.punctuality-network', compact('filteredFlights'));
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
}
