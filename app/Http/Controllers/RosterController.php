<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\HRM\Roster;
use App\Models\HRM\RosterService;
use App\Models\HRM\RosterServiceClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;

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

    // public function index()
    // {
    //     $airports = DB::table('airports')->where('handling_airport', 1)->get();
    //     $airlines = DB::table('airline')->get();
    //     $draftPublishedAirline = Roster::get();
    //     // staff roster
    //     $rosters = RosterServiceClient::with(['roster', 'employee'])->get();
    //     // dd( $rosters);
    //     $groupedRosters = $rosters->groupBy('employee_id');
    //     // dd($draftPublishedAirline);

    //     // flight roster
    //     $groupedFlightRosters = RosterService::with(['roster','service','rosterServiceEmployees'])->get();
    //     // $groupedFlightRosters = $flightRosters->groupBy('flight_id');


    //     return view('pages.apps.hr-module.staff-roaster.staff-roster', compact('airports', 'airlines','rosters', 'groupedRosters','groupedFlightRosters','draftPublishedAirline'));


    // }
    public function updateStatus(Request $request)
    {
        // dd($request->input('key'));
        try {
            // Decrypt the roster ID
            $rosterId = decrypt($request->input('key'));
    
            // Find the roster and update its status
            $roster = Roster::findOrFail($rosterId);
            $roster->status = 1; // Assuming 1 is the 'Published' status
            $roster->save();
    
            return response()->json(['message' => 'The airline has been published successfully.'], 200);
    
        } catch (\Exception $e) {
            // Log error for debugging
            \Log::error('Error updating status: ' . $e->getMessage());
    
            return response()->json(['message' => 'Failed to update status.'], 500);
        }
    }
    
    public function index(Request $request)
    {
        // Check if the encrypted key is present in the request
        $decryptedId = null;
        if ($request->has('key')) {
            try {
                // Decrypt the key to get the original ID
                $decryptedId = decrypt($request->query('key'));
                // Now you can use the decrypted ID, for example:
                    $selectedRoster = Roster::find($decryptedId);
                    
                    $airports = DB::table('airports')->where('handling_airport', 1)->get();
                    $airlines = DB::table('airline')->get();
                    $draftPublishedAirline = Roster::get();
                    // Staff roster
                    $rosters = RosterServiceClient::with(['roster', 'employee'])->get();
                    $groupedRosters = $rosters->where('roster_id',$decryptedId )->groupBy('employee_id');
                    // dd($groupedRosters);
                // Flight roster
                $groupedFlightRosters = RosterService::with(['roster', 'service', 'rosterServiceEmployees'])->get();
                // Pass all necessary data to the view, including the decrypted ID if available
                return view('pages.apps.hr-module.staff-roaster.staff-roster', compact(
                    'airports',
                    'airlines',
                    'rosters',
                    'groupedRosters',
                    'groupedFlightRosters',
                    'draftPublishedAirline',
                    'selectedRoster' // This is the roster fetched using the decrypted ID
                ));

                // If needed, pass the selected roster or other details to the view
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                // Handle the error if the decryption fails
                abort(404, 'Invalid key.');
            }
        }
        if ($request->has('staff-list')) {
            try {
                // dd('sa');
                // Decrypt the key to get the original ID
                // $decryptedId = decrypt($request->query('key'));
                // Now you can use the decrypted ID, for example:
                    $selectedRoster = Roster::where('status',1)->pluck('id');
                    // dd($selectedRoster);
                    $airports = DB::table('airports')->where('handling_airport', 1)->get();
                    $airlines = DB::table('airline')->get();
                    $draftPublishedAirline = Roster::get();
                    // Staff roster
                    $rosters = RosterServiceClient::with(['roster', 'employee'])->get();
                    // $rosterID = DB::table('roster')->where('status', 1)->pluck('id');
                            // dd($rosterID);
                    $groupedRosters = $rosters->whereIn('roster_id',$selectedRoster)->groupBy('employee_id');
                    // dd($groupedRosters);
    
                // Flight roster
                $groupedFlightRosters = RosterService::with(['roster', 'service', 'rosterServiceEmployees'])->get();
                // Pass all necessary data to the view, including the decrypted ID if available
                return view('pages.apps.hr-module.staff-roaster.staff-list', compact(
                    'airports',
                    'airlines',
                    'rosters',
                    'groupedRosters',
                    'groupedFlightRosters',
                    'draftPublishedAirline',
                    'selectedRoster' // This is the roster fetched using the decrypted ID
                ));

                // If needed, pass the selected roster or other details to the view
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                // Handle the error if the decryption fails
                abort(404, 'Invalid key.');
            }
        }
        // dd('sa');
        $selectedRoster = Roster::where('status',1)->pluck('id');

        // Existing code to fetch data
        $airports = DB::table('airports')->where('handling_airport', 1)->get();
        $airlines = DB::table('airline')->get();
        $draftPublishedAirline = Roster::get();
        // Staff roster
        $rosters = RosterServiceClient::with(['roster', 'employee'])->get();
        // $groupedRosters = $rosters->groupBy('employee_id');
        // Flight roster
        $groupedFlightRosters = RosterService::with(['roster', 'service', 'rosterServiceEmployees'])->get();

        $groupedRosters = $rosters->whereIn('roster_id',$selectedRoster)->groupBy('employee_id');
        // Pass all necessary data to the view, including the decrypted ID if available
        return view('pages.apps.hr-module.staff-roaster.staff-roster', compact(
            'airports',
            'airlines',
            'rosters',
            'groupedRosters',
            'groupedFlightRosters',
            'draftPublishedAirline',
            'selectedRoster' // This is the roster fetched using the decrypted ID
        ));
    }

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
            ->leftJoin('airline_sla_services', 'airline_sla.service_id', '=', 'airline_sla_services.id')
            ->whereIn('airline_sla.airline_id', $airline_ids)
            ->where('airline_sla.airport_id', $airportId)
            ->where(function ($query) {
                $query->where('airline_sla_services.departure_service', 1)
                    ->orWhere('airline_sla_services.arrival_service', 1)
                    ->orWhere('airline_sla_services.turnaround_service', 1);
            })
            ->select('airline_sla.*', 'airline_sla_services.*', 'airline_sla_services.name as service_name', 'airline_sla_services.abbr as service_abbr')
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
            'html' => view('pages.apps.hr-module.staff-roaster.partial.flights-service', compact('departureCombinedData', 'employees', 'airportName', 'airportId', 'airline_ids', 'fromDate', 'toDate', 'employeeDetails'))->render()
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
                'type' => 'Manual Roster',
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
