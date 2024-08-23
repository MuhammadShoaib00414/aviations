<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\HRM\Roaster;
use App\Models\HRM\RoasterService;
use App\Models\HRM\RoasterServiceClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class RosterController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function StaffRosterProfile()
    {
        $airports = DB::table('airports')->where('handling_airport', 1)->get();
        return view('pages.apps.hr-module.staff-profile.roaster-profile', compact('airports'));
    }

    public function index()
    {
        $airports = DB::table('airports')->where('handling_airport', 1)->get();
        $airlines = DB::table('airline')->get();

        return view('pages.apps.hr-module.staff-roaster.staff-roster', compact('airports', 'airlines'));
    }
    //     SELECT * FROM `flights` WHERE flight_day = 08 AND airline_id = 49 AND (departure_airport_id = 337 OR arrival_airport_id = 337)
    // ORDER BY `flights`.`id` DESC;
    // SELECT * FROM `flights`  WHERE DATE(flight_datetime) = '2024-08-08'
    // AND airline_id = 49
    // AND (departure_airport_id = 337  OR arrival_airport_id = 337)
    // ORDER BY `flights`.`id` DESC;
    // public function generateReport(Request $request)
    // {
    //     $validated = $request->validate([
    //         'airport_id' => 'required|exists:airports,id',
    //         'airline_ids' => 'required|array',
    //         'airline_ids.*' => 'exists:airline,id',
    //         'from_date' => 'required|date',
    //         'to_date' => 'required|date|after_or_equal:from_date',
    //         'time_zone' => 'required|in:UTC',
    //     ]);

    //     $airportId = $validated['airport_id'];
    //     $airline_ids = $validated['airline_ids'];
    //     $fromDate = $validated['from_date'];
    //     $toDate = $validated['to_date'];

    //     // dd($fromDate, $toDate);

    //     // Fetch departure flights
    //     $departureFlights = DB::table('flights')
    //         ->where(function ($query) use ($airportId) {
    //             $query->where('departure_airport_id', $airportId)
    //                 ->orWhere('arrival_airport_id', $airportId);
    //         })
    //         ->whereIn('airline_id', $airline_ids)
    //         ->whereBetween('flight_datetime', [$fromDate, $toDate])
    //         ->get();



    //     $departureAirlineSlaData = DB::table('airline_sla')
    //         ->leftJoin('services', 'airline_sla.service_id', '=', 'services.id')
    //         ->whereIn('airline_sla.airline_id', $airline_ids)
    //         ->where('airline_sla.airport_id', $airportId)
    //         ->where(function ($query) {
    //             $query->where('services.departure_service', 1)
    //                 ->orWhere('services.arrival_service', 1);
    //         })
    //         ->select('airline_sla.*', 'services.*', 'services.name as service_name', 'services.abbr as service_abbr')
    //         ->get();
    //     // dd(count($departureAirlineSlaData));
    //     $departureCombinedData = $departureFlights->map(function ($flight) use ($departureAirlineSlaData) {
    //         // dd($departureAirlineSlaData);
    //         $services = $departureAirlineSlaData->where('airline_id', $flight->airline_id);
    //         $flight->services = $services->values();
    //         return $flight;
    //     })->filter(function ($flight) {
    //         return $flight->services->isNotEmpty();
    //     });

    //     $employees = User::where('type', 'employee')->get();

    //     if ($departureCombinedData->isEmpty()) {
    //         return response()->json(['message' => 'No records found.'], 404);
    //     }
    //     $airportName = Airport::find($airportId);
    //     return response()->json([
    //         'html' => view('pages.apps.staff-roaster.partiial.flights-service', compact('departureCombinedData', 'employees', 'airportName'))->render()
    //     ]);
    // }


    public function generateReport(Request $request)
    {
        $validated = $request->validate([
            'airport_id' => 'required|exists:airports,id',
            'airline_ids' => 'required|array',
            'airline_ids.*' => 'exists:airline,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'time_zone' => 'required|in:UTC',
        ]);

        $airportId = $validated['airport_id'];
        $airline_ids = $validated['airline_ids'];
        $fromDate = $validated['from_date'];
        $toDate = $validated['to_date'];

        // Fetch departure flights
        $departureFlights = DB::table('flights')
            ->where(function ($query) use ($airportId) {
                $query->where('departure_airport_id', $airportId)
                    ->orWhere('arrival_airport_id', $airportId);
            })
            ->whereIn('airline_id', $airline_ids)
            // ->whereBetween('flight_datetime', [$fromDate, $toDate])
            ->whereBetween(DB::raw('DATE(flight_datetime)'), [$fromDate, $toDate])
            ->get();

        $departureAirlineSlaData = DB::table('airline_sla')
            ->leftJoin('services', 'airline_sla.service_id', '=', 'services.id')
            ->whereIn('airline_sla.airline_id', $airline_ids)
            ->where('airline_sla.airport_id', $airportId)
            ->where(function ($query) {
                $query->where('services.departure_service', 1)
                    ->orWhere('services.arrival_service', 1)
                    ->orWhere('services.turnaround_service', 1);
            })
            ->select('airline_sla.*', 'services.*', 'services.name as service_name', 'services.abbr as service_abbr')
            ->get();
        // dd($departureAirlineSlaData->pluck('turnaround_service'));
        $departureCombinedData = $departureFlights->map(function ($flight) use ($departureAirlineSlaData) {
            $services = $departureAirlineSlaData->where('airline_id', $flight->airline_id);
            $flight->services = $services->values();
            return $flight;
        });

        $employees = User::where('type', 'employee')->get();

        if ($departureCombinedData->isEmpty()) {
            return response()->json(['message' => 'No records found.'], 404);
        }
        // dd($departureCombinedData);
        $airportName = Airport::find($airportId);
        return response()->json([
            'html' => view('pages.apps.hr-module.staff-roaster.partial.flights-service', compact('departureCombinedData', 'employees', 'airportName', 'airportId', 'airline_ids', 'fromDate', 'toDate'))->render()
        ]);
    }


    public function saveFlightData(Request $request)
    {
        $roaster = Roaster::create([
            'airport_id' => $request->airport_id,
            'airline_id' => json_encode($request->airline_ids), // Storing as JSON
            'from' => $request->fromDate,
            'to' => $request->toDate,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($request->users_ids as $flightId => $services) {
            foreach ($services as $serviceId => $userIds) {
                $userIds = array_unique($userIds);
                $roasterService = RoasterService::create([
                    'roaster_id' => $roaster->id,
                    'flight_id' => $flightId,
                    'service_id' => $serviceId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($userIds as $userId) {
                    RoasterServiceClient::create([
                        'roaster_id' => $roaster->id,
                        'roaster_service_id' => $roasterService->id,
                        'employee_id' => $userId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        session()->flash('success', 'Roaster created successfully.');

        return response()->json(['success' => true]);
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
