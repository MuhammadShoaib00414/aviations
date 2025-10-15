<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\Admin\Sla;
use App\Models\HRM\Employee;
use App\Models\HRM\StaffAirlineSla;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Models\HRM\Document;
use App\Models\HRM\Branch;
use App\Models\HRM\Department;
use App\Models\HRM\Designation;
use App\Models\HRM\Asset;
use Illuminate\Support\Facades\Auth;
use App\Models\HRM\EmployeeNotAvailability;
use Illuminate\Support\Facades\DB;
use App\Models\HRM\Leave as LocalLeave;
use App\Models\HRM\Service;
use App\Models\HRM\Airline;
use Flasher\Laravel\Facade\Flasher;
use App\Models\StaffAirport;
use App\Services\EmployeePermissionService;

class StaffModulePermissionController extends Controller
{

    private EmployeePermissionService $employeePermissionService;

     public function __construct()
    {
        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index($id)
    {
        // $id = Crypt::decrypt($id);
        // dd($id);
        $user = Employee::where('id', $id)->select('user_id')->first();


        $employeeAirlineAirport = StaffAirport::with('airport', 'airline')
            ->where('employee_id', $id)
            ->get()
            ->groupBy('airline_id')
            ->map(function ($group) {
                return [
                    'airline_name' => $group->first()->airline->name . ' | ' . $group->first()->airline->iata_code . ' | ' . $group->first()->airline->icao_code,
                    'airports' => array_unique(
                        $group->map(fn($item) => $item->airport->iata_code)->toArray()
                    ),
                ];
            });



        $documents = Document::where('created_by', \Auth::user()->creatorId())->get();
        $branches = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $departments = Department::get()->pluck('name', 'id');
        $designations = Designation::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $employee = Employee::find($id);
        $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);
        $assets = Asset::where('created_by', '=', \Auth::user()->creatorId())->get();
        // dd($assets );
        $userDetail = Employee::with('user', 'user.airport', 'user.staffAirlineServices')->find($id);
        $employeenotavailability = EmployeeNotAvailability::where('employee_id', $id)->get();

        $leaves = LocalLeave::where('employee_id', '=', $id)->with(['employees', 'leaveType'])->get();

        $instance = Airline::query()->orderBy('picture', 'desc');


        $services = Service::distinct('abbr')->get();
        $airlineData = Airline::with('country', 'airlineSlas')
            ->orderByDesc('picture')->get();
        // dd($airlineData[0]->airlineSlas);
        $userDetail = Employee::with('user', 'airports')->find($id);
        $reportToPositionId = $userDetail->report_id;
        $employeesReportingTo = Employee::where('report_id', $reportToPositionId)
            ->where('id', '!=', $id)
            ->first();

        $airports = DB::table('airports')->where('handling_airport', 1)->get();
        $airlines = Airline::all();

        // return view('pages.apps.hr-module.staff-list.module-permissions', compact('employeeAirlineAirport', 'employee', 'airports', 'airlines', 'employeesReportingTo', 'airlineData', 'services', 'instance', 'leaves', 'employeenotavailability', 'userDetail', 'assets', 'employeesId', 'branches', 'departments', 'designations', 'documents'));
        return  compact('employeeAirlineAirport', 'employee', 'airports', 'airlines', 'employeesReportingTo', 'airlineData', 'services', 'instance', 'leaves', 'employeenotavailability', 'userDetail', 'assets', 'employeesId', 'branches', 'departments', 'designations', 'documents');
    }
    /**
     * Display a listing of the resource.
     */

    public function saveAirlines(Request $request)
    {
        // Validate the input
        $request->validate([
            'airline_ids' => 'required|array',
        ]);

        // try {
        $employeeId = $request->input('employee_id');
        $airlineIds = $request->input('airline_ids');

        // Clear previous records
        // DB::table('staff_airline_slas')->where('staff_id', $employeeId)->delete();

        // Insert new records
        foreach ($airlineIds as $airlineId) {
            DB::table('staff_airline_slas')->insert([
                'staff_id' => $employeeId,
                'airline_id' => $airlineId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Fetch updated airlines for response
        $updatedAirlines = DB::table('airline')
            ->whereIn('id', $airlineIds)
            ->select('id', 'iata', 'icao', 'name') // Adjust fields as needed
            ->get();

        Flasher::addSuccess('Airlines saved');

        // Return success response with updated data
        return response()->json(['success' => true, 'data' => $updatedAirlines]);
        // } catch (\Exception $e) {
        //     \Log::error('Error saving airlines: ' . $e->getMessage());
        //     return response()->json(['message' => 'An error occurred while saving airlines.'], 500);
        // }
    }


    public function deleteEmployeeAirline($id)
    {
        $staffAirport = StaffAirport::find($id);

        if (!$staffAirport) {
            Flasher::addError('Record Not Found');
            return response()->json(['error' => 'Record not found', 'flasher' => Flasher::render()], 404);
        }

        $staffServices = StaffAirlineSla::where(['staff_id' => $staffAirport->employee_id, 'airline_id' => $staffAirport->airline_id, 'airport_id' => $staffAirport->airport_id, 'deleted_at' => null])->get();

        if (!empty($staffServices)) {
            foreach ($staffServices as $item) {
                $item->delete();
            }
        }

        $staffAirport->delete();

        Flasher::addSuccess('Employee Airport Deleted');
        return response()->json(['success' => 'Employee Airline Deleted', 'flasher' => Flasher::render()]);
    }

    // public function saveAirlinesAndAirports(Request $request)
    // {
    //     $airlineIds = $request->input('airline_ids');
    //     $airportIds = $request->input('airport_ids');
    //     $employeeId = $request->input('employee_id');

    //     // Process the data
    //     $airlines = Airline::whereIn('id', $airlineIds)->get();
    //     $airports = Airport::whereIn('id', $airportIds)->get();

    //     // Save or update logic here

    //     return response()->json([
    //         'success' => true,
    //         'data' => [
    //             'airlines' => $airlines,
    //             'airports' => $airports,
    //         ]
    //     ]);
    // }


    // public function saveAirlinesAndAirports(Request $request)
    // {

    //     // Validate the input data
    //     // $validated = $request->validate([
    //     //     'employee_id' => 'required|integer|exists:hrm_employees,id',
    //     //     'airline_id' => 'required|integer|exists:airline,id',
    //     //     'airport_ids' => 'required|array',
    //     //     'airport_ids.*' => 'integer|exists:airports,id',
    //     // ]);
    //     $employeeId = $request->input('employee_id');
    //     $airlineIds = $request->input('airline_ids');
    //     $airportIds = $request->input('airport_ids');

    //     // If airline or airport_ids are empty, return a flasher error
    //     if (empty($airlineId) || empty($airportIds)) {
    //         Flasher::addError('Airline or Airports cannot be empty');
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Airline or Airports cannot be empty',
    //         ]);
    //     }

    //     // Clear previous records for this employee and airline with the selected airports
    //     DB::table('staff_airport')
    //         ->where('employee_id', $employeeId)
    //         ->where('airline_id', $airlineId)
    //         ->whereIn('airport_id', $airportIds)
    //         ->delete();

    //     // Prepare the data for bulk insert
    //     $data = array_map(function ($airportId) use ($employeeId, $airlineId) {
    //         return [
    //             'employee_id' => $employeeId,
    //             'airline_id' => $airlineId,
    //             'airport_id' => $airportId,
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ];
    //     }, $airportIds);

    //     // Insert the new records into the table
    //     DB::table('staff_airport')->insert($data);
    //     Flasher::addSuccess('Staff Airlines saved');
    //     $employeeAirlineAirport = StaffAirport::with('airport', 'airline')
    //         ->get()
    //         ->groupBy('airline_id')
    //         ->map(function ($group) {
    //             return [
    //                 'airline_name' => $group->first()->airline->name, // Replace 'name' with the actual column for airline name
    //                 'airports' => $group->map(fn($item) => $item->airport->icao_code . ' | ' . $item->airport->iata_code)->toArray(), // Replace 'name' with the actual column for airport name
    //             ];
    //         });

    //     // Return a success response
    //     return response()->json([
    //         'airports' => $employeeAirlineAirport,
    //         'success' => true,
    //         'message' => 'Airports assigned',
    //     ]);
    // }

    // public function saveAirlinesAndAirports(Request $request)
    // {

    //     // Validate the input data
    //     $employeeId = $request->input('employee_id');
    //     $airlineIds = $request->input('airline_ids');
    //     $airportIds = $request->input('airport_ids');

    //     // Prepare the data for Cartesian product, checking existing entries
    //     $data = [];
    //     foreach ($airlineIds as $airlineId) {
    //         $staff_sla = \DB::table('airline_sla')
    //             ->whereIn('airline_id', $airlineIds)
    //             ->whereIn('airport_id', $airportIds)
    //             ->exit();
    //         foreach ($airportIds as $airportId) {
    //             $exists = DB::table('staff_airport')
    //                 ->where('employee_id', $employeeId)
    //                 ->where('airline_id', $airlineId)
    //                 ->where('airport_id', $airportId)
    //                 ->exists();

    //             if (!$exists) {
    //                 $data[] = [
    //                     'employee_id' => $employeeId,
    //                     'airline_id' => $airlineId,
    //                     'airport_id' => $airportId,
    //                     'created_at' => now(),
    //                     'updated_at' => now(),
    //                 ];
    //             }
    //         }
    //     }

    //     // Insert the Cartesian product data if new entries exist
    //     if (!empty($data)) {
    //         DB::table('staff_airport')->insert($data);
    //     }

    //     // Fetch updated airlines and airports for response
    //     $employeeAirlineAirport = StaffAirport::with('airport', 'airline')
    //         ->where('employee_id', $employeeId)
    //         ->get()
    //         ->groupBy('airline_id')
    //         ->map(function ($group) {
    //             return [
    //                 'airline_name' => $group->first()->airline->name,
    //                 'airports' => $group->map(fn($item) => $item->airport->icao_code . ' | ' . $item->airport->iata_code)->toArray(),
    //             ];
    //         })
    //         ->values(); // Ensure it is returned as an array

    //     Flasher::addSuccess('Staff Airlines saved');

    //     // Return success response
    //     return response()->json([
    //         'airports' => $employeeAirlineAirport,
    //         'success' => true,
    //         'message' => 'Airlines and Airports assigned',
    //     ]);
    // }

    public function saveAirlinesAndAirports(Request $request)
    {
        // Validate the input data
        $employeeId = $request->input('employee_id');
        $airlineIds = $request->input('airline_ids');
        $airportIds = $request->input('airport_ids');

        // Prepare the data for insertion
        $data = [];
        foreach ($airlineIds as $airlineId) {
            foreach ($airportIds as $airportId) {
                // Check if the airline ID is associated with the airport ID
                $airlineHasAirport = \DB::table('airline_sla')
                    ->where('airline_id', $airlineId)
                    ->where('airport_id', $airportId)
                    ->exists();

                // If the airline-airport pair exists, check if it is already assigned
                if ($airlineHasAirport) {
                    $exists = DB::table('staff_airport')
                        ->where('employee_id', $employeeId)
                        ->where('airline_id', $airlineId)
                        ->where('airport_id', $airportId)
                        ->exists();

                    // If not already assigned, prepare data for insertion
                    if (!$exists) {
                        $data[] = [
                            'employee_id' => $employeeId,
                            'airline_id' => $airlineId,
                            'airport_id' => $airportId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }
            }
        }

        // Insert the data if new entries exist
        if (!empty($data)) {
            DB::table('staff_airport')->insert($data);
        }

        // Fetch updated airlines and airports for the response
        $employeeAirlineAirport = StaffAirport::with('airport', 'airline')
            ->where('employee_id', $employeeId)
            ->get()
            ->groupBy('airline_id')
            ->map(function ($group) {
                $first = $group->first();
                return [
                    'airline_name' => $first && $first->airline
                        ? $first->airline->name . ' | ' . $first->airline->iata_code . ' | ' . $first->airline->icao_code
                        : 'Unknown Airline',
                    'airports' => $group->map(function ($item) {
                        return $item->airport ? $item->airport->iata_code : 'Unknown Airport';
                    })->toArray(),
                ];
            })

            ->values(); // Ensure it is returned as an array

        Flasher::addSuccess('Staff Airlines saved');

        // Return success response
        return response()->json([
            'airports' => $employeeAirlineAirport,
            'success' => true,
            'message' => 'Airlines and Airports assigned',
        ]);
    }



    public function getAirportsByAirlines(Request $request)
    {

        $airlineIds = $request->input('airline_id');
        $employeeId = $request->input('employee_id');
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($employeeId);

        $slaData = Sla::whereIn('airline_id', $airlineIds)->get();

        $uniqueAirports = collect($slaData)->unique('airport_id');

        $airports = Airport::whereIn('id',$AuthEmployeeAirportIds)->whereIn('id', $uniqueAirports->pluck('airport_id'))->get(['id', 'icao_code', 'iata_code']);
        //    dd($airports);
        return response()->json(['airports' => $airports]);
    }


    // public function getAirlinesByAirports(Request $request)
    // {
    //     $airlineIds = $request->input('airport_id');

    //     $slaData = Sla::where('airport_id', $airlineIds)->get();

    //     $uniqueAirports = collect($slaData)->unique('airline_id');

    //     $airlines = Airline::whereIn('id', $uniqueAirports->pluck('airline_id'))->get(['id', 'icao', 'iata','name']);

    //     return response()->json(['airlines' => $airlines]);

    // }
    public function getAirlinesByAirports(Request $request)
    {
        $airportIds = $request->input('airport_id');
        $employeeId = $request->input('employee_id');
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($employeeId);

        if (!$airportIds || !is_array($airportIds)) {
            return response()->json(['airlines' => []]); // Return an empty array if input is invalid
        }

        $uniqueAirlineIds = Sla::whereIn('airport_id', $airportIds)
            ->distinct()
            ->pluck('airline_id');

        $airlines = Airline::whereIn('id',$AuthEmployeeAirlineIds)->whereIn('id', $uniqueAirlineIds)
            ->get(['id', 'icao', 'iata', 'name']);

        return response()->json(['airlines' => $airlines]);
    }

    public function SavePriorityLevelData(Request $request)
    {

        // 
        $staffAirports = StaffAirport::where('employee_id', $request->employeeId);
        $staffAirportsCollection = $staffAirports->get();

        if ($staffAirportsCollection->isEmpty()) {
            Flasher::addError('Records Not Found');
            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'message' => 'Records Not Found.',
            ]);
        }

        StaffAirlineSla::where('staff_id', $request->employeeId)->update(['priority_level' => null]);

        if (!empty($request->firstPriorityData)) {
            $records = StaffAirport::where('employee_id', $request->employeeId)
                ->whereIn('id', $request->firstPriorityData)
                ->get();
            // dd($records->pluck('id')->toArray());
            foreach ($records as $item) {
                StaffAirlineSla::where(['staff_id' => $request->employeeId, 'airline_id' => $item->airline_id, 'airport_id' => $item->airport_id])->update(['priority_level' => 1]);
            }
        }

        if (!empty($request->secondPriorityData)) {
            $records =  StaffAirport::where('employee_id', $request->employeeId)
                ->whereIn('id', $request->secondPriorityData)
                ->get();

            foreach ($records as $item) {
                StaffAirlineSla::where(['staff_id' => $request->employeeId, 'airline_id' => $item->airline_id, 'airport_id' => $item->airport_id])->update(['priority_level' => 2]);
            }
        }

        if (!empty($request->thirdPriorityData)) {
            $records =  StaffAirport::where('employee_id', $request->employeeId)
                ->whereIn('id', $request->thirdPriorityData)
                ->get();

            foreach ($records as $item) {
                StaffAirlineSla::where(['staff_id' => $request->employeeId, 'airline_id' => $item->airline_id, 'airport_id' => $item->airport_id])->update(['priority_level' => 3]);
            }
        }

        Flasher::addSuccess('Priority levels updated');
        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
            'message' => 'Priority levels updated.',
        ]);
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
