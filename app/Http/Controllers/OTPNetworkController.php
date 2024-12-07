<?php

namespace App\Http\Controllers;

use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightDelays;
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
        $query = Flight::with(['airline', 'flightDelays', 'aircraft.aircraftType']);
        if ($request->filled('airline_id')) {
            $query->whereIn('airline_id', $request->airline_id);
        }
        if ($request->filled('airport_id')) {
            $query->where(function ($subQuery) use ($request) {
                $subQuery->whereIn('departure_airport_id', $request->airport_id)
                         ->orWhereIn('arrival_airport_id', $request->airport_id);
            });
        }
        if ($request->filled('type')) {
            $query->where(function ($subQuery) use ($request) {
                if (in_array('Departure', $request->type)) {
                    $subQuery->whereIn('departure_airport_id', Flight::pluck('departure_airport_id')->toArray());
                }
                if (in_array('Arrival', $request->type)) {
                    $subQuery->orWhereIn('arrival_airport_id', Flight::pluck('arrival_airport_id')->toArray());
                }
            });
        } else {
            // Default to searching both if type is not provided
            $query->where(function ($subQuery) {
                $departure_airport_ids = Flight::pluck('departure_airport_id')->toArray();
                $arrival_airport_ids = Flight::pluck('arrival_airport_id')->toArray();
                
                $subQuery->whereIn('departure_airport_id', $departure_airport_ids)
                         ->orWhereIn('arrival_airport_id', $arrival_airport_ids);
            });
        }
        
    
        if ($request->filled('sector')) {
            $query->orWhereIn('itinerary',  $request->sector);
        }
        if ($request->filled('flight_number')) {
            $query->orWhereIn('flight_info',  $request->flight_number);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('flight_datetime', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('flight_datetime', '<=', $request->to_date);
        }
        if ($request->filled('year')) {
            $query->whereYear('flight_datetime', $request->year);
        }
        if ($request->filled('month')) {
            $query->whereMonth('flight_datetime', $request->month);
        }
        if ($request->filled('period')) {
            // Handle period grouping logic if required
        }
        $delayFlights = $query->get();
        // dd( $delayFlights);
        $data = $delayFlights->map(function ($flight, $key) {
            $itineraryParts = explode('-', $flight->itinerary ?? '');
            $aircraft = $flight->aircraft;
            $aircraft_type = $aircraft ? $aircraft->aircraftType : null;
            $delays = [
                'dl1' => 'N/A',
                'time1' => 'N/A',
                'dl2' => 'N/A',
                'time2' => 'N/A',
                'dl3' => 'N/A',
                'time3' => 'N/A',
            ];
            foreach ($flight->flightDelays as $index => $delay) {
                if ($index < 3) {
                    $delays["dl" . ($index + 1)] = $delay->delay_code ?? 'N/A';
                    $delays["time" . ($index + 1)] = $delay->delay_date
                        ?? 'N/A';
                }
            }
            return [
                'no' => $key + 1,
                'airline' => [
                    'name' => $flight->airline->name ?? 'N/A',
                    'logo_url' => $flight->airline->picture ?? null,
                ],
                'date' => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-y') : '---',
                'flight_number' => $flight->flight_info ?? 'N/A',
                'note' => $flight->note ?? '',
                'from' => $itineraryParts[0] ?? 'N/A',
                'to' => $itineraryParts[1] ?? 'N/A',
                'ac' => $aircraft->name ?? 'N/A',
                'ac_type' => $aircraft_type->icao ?? 'N/A',
                'std' => $flight->std ? \Carbon\Carbon::parse($flight->std)->format('d-M-y H:i') : '---',
                'ptd' => $flight->ptd ? \Carbon\Carbon::parse($flight->ptd)->format('H:i') : '---',
                'etd' => $flight->etd ? \Carbon\Carbon::parse($flight->etd)->format('H:i') : '---',
                'abn' => $flight->abn ? \Carbon\Carbon::parse($flight->abn)->format('H:i') : '---',
                'dl1' => $delays['dl1'],
                'time1' => $delays['time1'],
                'dl2' => $delays['dl2'],
                'time2' => $delays['time2'],
                'dl3' => $delays['dl3'],
                'time3' => $delays['time3'],
                'sta' => $flight->sta ? \Carbon\Carbon::parse($flight->sta)->format('d-M-y H:i') : '---',
                'pta' => $flight->pta ? \Carbon\Carbon::parse($flight->pta)->format('H:i') : '---',
                'eta' => $flight->eta ? \Carbon\Carbon::parse($flight->eta)->format('H:i') : '---',
                'ata' => $flight->ata ? \Carbon\Carbon::parse($flight->ata)->format('H:i') : '---',
                'tdn' => $flight->tdn ? \Carbon\Carbon::parse($flight->tdn)->format('H:i') : '---',
            ];
        });
    
        return response()->json(['data' => $data]);
    }
    
    public function getOptDataOld(Request $request)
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
                'sta' => $flight->sta ? \Carbon\Carbon::parse($flight->sta)->format('d-M-y H:i') : '---',
                'pta' => $flight->pta ? \Carbon\Carbon::parse($flight->pta)->format('H:i') : '---',
                'eta' => $flight->eta ? \Carbon\Carbon::parse($flight->eta)->format('H:i') : '---',
                'ata' => $flight->ata ? \Carbon\Carbon::parse($flight->ata)->format('H:i') : '---',
                'tdn' => $flight->tdn ? \Carbon\Carbon::parse($flight->tdn)->format('H:i') : '---',
            ];
        });

        return response()->json(['data' => $data]);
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
