<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\HRM\Roster;
use App\Models\HRM\RosterService;
use App\Models\HRM\RosterServiceClient;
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



        $rosters = RosterServiceClient::with(['roster', 'employee'])->get();

        // Group rosters by employee ID
        $groupedRosters = $rosters->groupBy('employee_id');

        return view('pages.apps.hr-module.staff-roaster.staff-roster', compact('airports', 'airlines','rosters', 'groupedRosters'));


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
        $employeeDetails = \DB::table('hrm_employees')
                        ->whereIn('user_id', $employees->pluck('id'))
                        ->get()
                        ->keyBy('user_id');

        if ($departureCombinedData->isEmpty()) {
            return response()->json(['message' => 'No records found.'], 404);
        }
        // dd($departureCombinedData);
        $airportName = Airport::find($airportId);
        return response()->json([
            'html' => view('pages.apps.hr-module.staff-roaster.partial.flights-service', compact('departureCombinedData', 'employees', 'airportName', 'airportId', 'airline_ids', 'fromDate', 'toDate','employeeDetails'))->render()
        ]);
    }



    // public function saveFlightData(Request $request)
    // {
    //     // dd($request->all());
    //     try {
    //         $airlineIdsArray = explode(',', $request->airline_ids);

    //         // Step 1: Validate the request
    //         $validatedData = $request->validate([
    //             'airport_id' => 'required|integer',
    //             'airline_ids' => 'required',
    //             'fromDate' => 'required|date',
    //             'toDate' => 'required|date',
    //             'flight_ids' => 'required|array',
    //             'service_ids' => 'required|array',
    //             'users_ids' => 'required|array',
    //         ]);

    //         // Step 2: Create the roster
    //         $roster = Roster::create([
    //             'airport_id' => $request->airport_id,
    //             'airline_id' => json_encode($airlineIdsArray), // Storing as JSON
    //             'from' => $request->fromDate,
    //             'to' => $request->toDate,
    //             'max_hours' => $request->max_hours,
    //             'min_hours' => $request->min_hours,
    //             'min_res_time' => $request->min_res_time,
    //             'airport_license' => $request->airport_license,
    //             'airline_license' => $request->airline_license,
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);
    //         // dd($request->users_ids);

    //         // Step 3: Create roster services and clients
    //         foreach ($request->users_ids as $flightId => $services) {
    //             foreach ($services as $serviceId => $userIds) {
    //                 $userIds = array_unique($userIds);
    //                 $rosterService = RosterService::create([
    //                     'roster_id' => $roster->id,
    //                     'flight_id' => $flightId,
    //                     'service_id' => $serviceId,
    //                     'created_at' => now(),
    //                     'updated_at' => now(),
    //                 ]);

    //                 foreach ($userIds as $userId) {
    //                     RosterServiceClient::create([
    //                         'roster_id' => $roster->id,
    //                         'roster_service_id' => $rosterService->id,
    //                         'employee_id' => $userId,
    //                         'created_at' => now(),
    //                         'updated_at' => now(),
    //                     ]);
    //                 }
    //             }
    //         }

    //         // Step 4: Flash success message and return response
    //         session()->flash('success', 'Roster created successfully.');

    //         return response()->json(['success' => true]);
    //     } catch (\Exception $e) {
    //         // Handle any exceptions that may occur
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'An error occurred while creating the roster: ' . $e->getMessage(),
    //         ], 500);
    //     }
    // }

    public function saveFlightData(Request $request)
    {
        \DB::beginTransaction();
        try {
            $validatedData = $request->validate([
                'airport_id' => 'required|integer',
                'airline_ids' => 'required|string',
                'fromDate' => 'required|date',
                'toDate' => 'required|date',
                'flight_ids' => 'required|array',
                'service_ids' => 'required|array',
                'users_ids' => 'required|array',
                'max_hours' => 'nullable|numeric',
                'min_hours' => 'nullable|numeric',
                'min_res_time' => 'nullable|numeric',
                'airport_license' => 'nullable|string',
                'airline_license' => 'nullable|string',
            ]);

            // Step 2: Create the roster
            $airlineIdsArray = explode(',', $request->airline_ids);
            $roster = Roster::create([
                'airport_id' => $request->airport_id,
                'airline_id' => json_encode($airlineIdsArray),
                'from' => $request->fromDate,
                'to' => $request->toDate,
                'max_hours' => $request->max_hours,
                'min_hours' => $request->min_hours,
                'min_res_time' => $request->min_res_time,
                'airport_license' => $request->airport_license,
                'airline_license' => $request->airline_license,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Step 3: Track processed combinations of flight_id and service_id
            $processedCombinations = [];

            foreach ($request->flight_ids as $flightId) {

                if (isset($request->service_ids[$flightId])) {
                    foreach ($request->service_ids[$flightId] as $serviceId) {
                        $combinationKey = $flightId . '_' . $serviceId;

                        // Check if this combination has already been processed
                        if (!isset($processedCombinations[$combinationKey])) {
                            // Mark this combination as processed
                            $processedCombinations[$combinationKey] = true;

                            // Create RosterService record
                            $rosterService = RosterService::create([
                                'roster_id' => $roster->id,
                                'flight_id' => $flightId,
                                'service_id' => $serviceId,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);

                            // Save RosterServiceClient records
                            if (isset($request->users_ids[$flightId][$serviceId])) {
                                $uniqueUserIds = array_unique($request->users_ids[$flightId][$serviceId]);
                                foreach ($uniqueUserIds as $userId) {
                                    RosterServiceClient::create([
                                        'roster_id' => $roster->id,
                                        'roster_service_id' => $rosterService->id,
                                        'employee_id' => $userId,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ]);
                                }
                            }
                        }
                    }
                }
            }

            \DB::commit();

            session()->flash('success', 'Roster created successfully.');

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            \DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the roster: ' . $e->getMessage(),
            ], 500);
        }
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
