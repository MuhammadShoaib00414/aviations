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
use Carbon\CarbonInterval;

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
                // dd('sa');
                // Decrypt the key to get the original ID
                $decryptedId = decrypt($request->query('key'));
                // Now you can use the decrypted ID, for example:
                $selectedRoster = Roster::find($decryptedId);
                // dd($selectedRoster);
                $airports = DB::table('airports')->where('handling_airport', 1)->get();
                $airlines = DB::table('airline')->get();
                $draftPublishedAirline = Roster::get();
                // Staff roster
                $rosters = RosterServiceClient::with(['roster', 'employee'])->get();
                $groupedRosters = $rosters->where('roster_id', $decryptedId)->groupBy('employee_id');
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
                $selectedRoster = Roster::where('status', 1)->pluck('id');
                // dd($selectedRoster);
                $airports = DB::table('airports')->where('handling_airport', 1)->get();
                $airlines = DB::table('airline')->get();
                $draftPublishedAirline = Roster::get();
                // Staff roster
                $rosters = RosterServiceClient::with(['roster', 'employee'])->get();
                // $rosterID = DB::table('roster')->where('status', 1)->pluck('id');
                // dd($rosterID);
                $groupedRosters = $rosters->whereIn('roster_id', $selectedRoster)->groupBy('employee_id');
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
        $selectedRosters = Roster::where('status', 1)->pluck('id');

        $selectedRoster = Roster::first();

        // Existing code to fetch data
        $airports = DB::table('airports')->where('handling_airport', 1)->get();
        $airlines = DB::table('airline')->get();
        $draftPublishedAirline = Roster::get();
        // Staff roster
        $rosters = RosterServiceClient::with(['roster', 'employee'])->get();
        // $groupedRosters = $rosters->groupBy('employee_id');
        // Flight roster
        $groupedFlightRosters = RosterService::with(['roster', 'service', 'rosterServiceEmployees'])->get();

        $groupedRosters = $rosters->whereIn('roster_id', $selectedRosters)->groupBy('employee_id');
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
        // dd($request->all())
        $validated = $request->validate([
            'airport_id' => 'required|exists:airports,id',
            'airline_ids' => 'required|array',
            'airline_ids.*' => 'exists:airline,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'time_zone' => 'required|in:UTC',
            'manual_roster' => 'required',
        ]);

        $airportId = $validated['airport_id'];
        $airline_ids = $validated['airline_ids'];
        $fromDate = $validated['from_date'];
        $toDate = $validated['to_date'];


        $departureFlights = DB::table('flights')
            ->where(function ($query) use ($airportId) {
                $query->where('departure_airport_id', $airportId)
                    ->orWhere('arrival_airport_id', $airportId);
            })
            ->whereIn('airline_id', $airline_ids)

            ->whereBetween(DB::raw('DATE(flight_datetime)'), [$fromDate, $toDate])
            ->get();

            $departureAirlineSlaData = DB::table('airline_sla')
            ->leftJoin('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->whereIn('airline_sla.airline_id', $airline_ids)
            ->where('airline_sla.airport_id', $airportId)
            ->where(function ($query) {
                $query->where('airline_sla_services.departure_service', 1)
                    ->orWhere('airline_sla_services.arrival_service', 1)
                    ->orWhere('airline_sla_services.turnaround_service', 1);
            })
            ->select('airline_sla.*', 'airline_sla_services.*', 'airline_sla_services.name as service_name', 'airline_sla_services.abbr as service_abbr')
            ->get();

        $departureCombinedData = $departureFlights->map(function ($flight) use ($departureAirlineSlaData) {
            // dd( $flight->airline_id);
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
        $include_roster_staff = $request->include_roster_staff;
        // dd($departureCombinedData);
        $airportName = Airport::find($airportId);
        return response()->json([
            'html' => view('pages.apps.hr-module.staff-roaster.partial.flights-service', compact('departureCombinedData', 'employees', 'airportName', 'airportId', 'airline_ids', 'fromDate', 'toDate', 'employeeDetails', 'include_roster_staff'))->render()
        ]);
    }




    // public function saveFlightData(Request $request)
    // {

    //     \DB::beginTransaction();
    //     try {
    //         $validatedData = $request->validate([
    //             'airport_id' => 'required|integer',
    //             'airline_ids' => 'required|string',
    //             'fromDate' => 'required|date',
    //             'toDate' => 'required|date',
    //             'flight_ids' => 'required|array',
    //             'service_ids' => 'required|array',
    //             'users_ids' => 'required|array',
    //             'max_hours' => 'nullable|numeric',
    //             'min_hours' => 'nullable|numeric',
    //             'min_res_time' => 'nullable|numeric',
    //             'airport_license' => 'nullable|string',
    //             'airline_license' => 'nullable|string',
    //         ]);

    //         // Step 1: Check if a roster already exists in the date range
    //         $fromDate = \Carbon\Carbon::parse($request->fromDate)->startOfDay();
    //         $toDate = \Carbon\Carbon::parse($request->toDate)->endOfDay();

    //         // Fetch existing rosters that fall within the given date range
    //         $existingRosters = Roster::where('from', '<=', $toDate)
    //             ->where('to', '>=', $fromDate)
    //             ->get();
    //             // dd($existingRosters);
    //         // If any existing rosters are found, update 'is_active' for roster_service_clients
    //         if ($existingRosters->isNotEmpty()) {
    //             foreach ($existingRosters as $roster) {
    //                 RosterServiceClient::where('roster_id', $roster->id)
    //                     ->update(['is_active' => 0]);  // Deactivate previous clients within this roster
    //             }
    //         }




    //         // Step 2: Create the roster
    //         $airlineIdsArray = explode(',', $request->airline_ids);
    //         $roster = Roster::create([
    //             'airport_id' => $request->airport_id,
    //             'airline_id' => json_encode($airlineIdsArray),
    //             'from' => $request->fromDate,
    //             'to' => $request->toDate,
    //             'max_hours' => $request->max_hours,
    //             'min_hours' => $request->min_hours,
    //             'min_res_time' => $request->min_res_time,
    //             'airport_license' => $request->airport_license,
    //             'airline_license' => $request->airline_license,
    //             'type' => 'Manual Roster',
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);

    //         $service = \DB::table(
    //             'airline_sla_services',
    //         )->find($roster->service->service_id);

    //         $flight = \App\Models\Admin\Flight::find(
    //             $roster->service->flight_id,
    //         );
    //         $departure_airport = \App\Models\Admin\Airport::find(
    //             $flight->departure_airport_id,
    //         );
    //         $arrival_airport = \App\Models\Admin\Airport::find(
    //             $flight->arrival_airport_id,
    //         );
    //         $service_sla = \DB::table('services')
    //             ->where(
    //                 'id',
    //                 $roster->service->service_id,
    //             )
    //             ->first();
    //         $flightsArrivalTime =
    //             $service &&
    //             $service->arrival_service == 1
    //                 ? \Carbon\Carbon::parse(
    //                     $flight->scheduled_arrival_time,
    //                 )
    //                 : \Carbon\Carbon::parse(
    //                     $flight->scheduled_departure_time,
    //                 );
    //         $depReportTime = intval(
    //             $service->dep_report_time,
    //         );
    //         $depReleaseTime = intval(
    //             $service->dep_release_time,
    //         );
    //         $depReportInterval = CarbonInterval::minutes(
    //             $depReportTime,
    //         );
    //         $startTime = $flightsArrivalTime
    //             ->copy()
    //             ->sub($depReportInterval);
    //         $endTime =
    //             $depReleaseTime && $depReleaseTime != 0
    //                 ? $flightsArrivalTime
    //                     ->copy()
    //                     ->addMinutes($depReleaseTime)
    //                 : $flightsArrivalTime;
    //         $durationDifference =
    //             $startTime && $endTime
    //                 ? $endTime
    //                     ->diff($startTime)
    //                     ->format('%H:%I')
    //                 : 'N/A';
    //         $formattedStartTime = $startTime
    //             ? $startTime->format('j-M-y H:i')
    //             : 'N/A';
    //         $formattedEndTime = $endTime
    //             ? $endTime->format('j-M-y H:i')
    //             : 'N/A';



    //         // Step 3: Track processed combinations of flight_id and service_id
    //         $processedCombinations = [];

    //         foreach ($request->flight_ids as $flightId) {

    //             if (isset($request->service_ids[$flightId])) {
    //                 foreach ($request->service_ids[$flightId] as $serviceId) {
    //                     $combinationKey = $flightId . '_' . $serviceId;

    //                     // Check if this combination has already been processed
    //                     if (!isset($processedCombinations[$combinationKey])) {
    //                         // Mark this combination as processed
    //                         $processedCombinations[$combinationKey] = true;

    //                         // Create RosterService record
    //                         $rosterService = RosterService::create([
    //                             'roster_id' => $roster->id,
    //                             'flight_id' => $flightId,
    //                             'service_id' => $serviceId,
    //                             'created_at' => now(),
    //                             'updated_at' => now(),
    //                         ]);

    //                         // Save RosterServiceClient records
    //                         if (isset($request->users_ids[$flightId][$serviceId])) {
    //                             $uniqueUserIds = array_unique($request->users_ids[$flightId][$serviceId]);
    //                             foreach ($uniqueUserIds as $userId) {
    //                                 RosterServiceClient::create([
    //                                     'roster_id' => $roster->id,
    //                                     'roster_service_id' => $rosterService->id,
    //                                     'employee_id' => $userId,
    //                                     'is_active' => 1,
    //                                     'time_in' => $formattedStartTime,
    //                                     'time_out' => $formattedEndTime,
    //                                     'created_at' => now(),
    //                                     'updated_at' => now(),
    //                                 ]);
    //                             }
    //                         }
    //                     }
    //                 }
    //             }
    //         }

    //         \DB::commit();

    //         session()->flash('success', 'Roster created successfully.');

    //         return response()->json(['success' => true]);
    //     } catch (\Exception $e) {
    //         \DB::rollBack();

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

            // Check if a roster already exists in the date range and deactivate clients in existing rosters
            $fromDate = \Carbon\Carbon::parse($request->fromDate)->startOfDay();
            $toDate = \Carbon\Carbon::parse($request->toDate)->endOfDay();
            $existingRosters = Roster::where('from', '<=', $toDate)->where('to', '>=', $fromDate)->get();
            if ($existingRosters->isNotEmpty()) {
                foreach ($existingRosters as $roster) {
                    RosterServiceClient::where('roster_id', $roster->id)->update(['is_active' => 0]);
                }
            }

            // Create the roster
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

            // Track processed combinations of flight_id and service_id
            $processedCombinations = [];

            foreach ($request->flight_ids as $flightId) {
                if (isset($request->service_ids[$flightId])) {
                    foreach ($request->service_ids[$flightId] as $serviceId) {
                        $combinationKey = $flightId . '_' . $serviceId;

                        if (!isset($processedCombinations[$combinationKey])) {
                            $processedCombinations[$combinationKey] = true;

                            // Create RosterService record
                            $rosterService = RosterService::create([
                                'roster_id' => $roster->id,
                                'flight_id' => $flightId,
                                'service_id' => $serviceId,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);

                            // Get flight and service details for time calculations
                            $flight = \App\Models\Admin\Flight::find($flightId);
                            $service = \DB::table('airline_sla_services')->find($serviceId);

                            // Determine the base time (arrival or departure time)
                            $baseTime = $service && $service->arrival_service == 1
                                        ? \Carbon\Carbon::parse($flight->scheduled_arrival_time)
                                        : \Carbon\Carbon::parse($flight->scheduled_departure_time);

                            // Calculate time_in (start time)
                            $reportTime = intval($service->dep_report_time);
                            $timeIn = $baseTime->copy()->subMinutes($reportTime);

                            // Calculate time_out (end time)
                            $releaseTime = intval($service->dep_release_time);
                            $timeOut = $releaseTime > 0
                                       ? $baseTime->copy()->addMinutes($releaseTime)
                                       : $baseTime;

                            // Format times
                            $formattedDate = $timeIn->format('j-M-y');
                            $formattedTimeIn = $timeIn->format('j-M-y H:i');
                            $formattedTimeOut = $timeOut->format('j-M-y H:i');

                            // Save RosterServiceClient records
                            if (isset($request->users_ids[$flightId][$serviceId])) {
                                $uniqueUserIds = array_unique($request->users_ids[$flightId][$serviceId]);
                                foreach ($uniqueUserIds as $userId) {
                                    RosterServiceClient::create([
                                        'roster_id' => $roster->id,
                                        'roster_service_id' => $rosterService->id,
                                        'employee_id' => $userId,
                                        'is_active' => 1,
                                        'date' => $formattedDate,
                                        'time_in' => $formattedTimeIn,
                                        'time_out' => $formattedTimeOut,
                                        'dep_service' => $service->departure_service,
                                        'arr_service' => $service->arrival_service,
                                        'sla_time_in' => $formattedTimeIn,
                                        'sla_time_out' => $formattedTimeOut,

                                        'user_id' => \Auth::user()->id,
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
