<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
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
class StaffModulePermissionController extends Controller
{


    public function index($id)
    {
        $id = Crypt::decrypt($id);
        $user = Employee::where('id', $id)->select('user_id')->first();

        $employee_airline = StaffAirlineSla::with('airline')->where('staff_id', $user->user_id)->pluck('airline_id')->toArray();
        $employee_airport = $staffAirports = StaffAirport::pluck('airport_id')->toArray();
        //Employee::with('airports')->where('id', $id)->toArray();

    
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

        // if ($request->has('filter_status')) {
        //     $instance->whereActive($request->get('filter_status'));
        // } else {
        //     $instance->whereActive('Y');
        // }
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

        return view('pages.apps.hr-module.staff-list.module-permissions', compact('employee_airport','employee', 'airports', 'airlines', 'employeesReportingTo', 'airlineData', 'services', 'instance', 'leaves', 'employeenotavailability', 'userDetail', 'assets', 'employee_airline', 'employeesId', 'branches', 'departments', 'designations', 'documents'));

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

            Flasher::addSuccess('Airlines saved successfully!');

            // Return success response with updated data
            return response()->json(['success' => true, 'data' => $updatedAirlines]);
        // } catch (\Exception $e) {
        //     \Log::error('Error saving airlines: ' . $e->getMessage());
        //     return response()->json(['message' => 'An error occurred while saving airlines.'], 500);
        // }
    }

    public function saveAirports(Request $request)
    {

        if ($request->type == 'airports') {

            // try {
                $employeeId = $request->input('employee_id');
                $airportIds = $request->input('airport_ids');

                // Clear previous records
                DB::table('staff_airport')
                ->where('user_id', $employeeId)
                ->whereIn('airport_id', $airportIds)
                
                ->delete();

                // Insert new records
                foreach ($airportIds as $aiportId) {
                    DB::table('staff_airport')->insert([
                        'user_id' => $employeeId,
                        'airport_id' => $aiportId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Fetch updated airlines for response
                $updatedAirports = DB::table('airports')
                    ->whereIn('id', $airportIds)
                    ->select('id', 'iata_code', 'icao_code') // Adjust fields as needed
                    ->get();

                Flasher::addSuccess('Airport saved successfully!');

                // Return success response with updated data
                return response()->json(['success' => true, 'data' => $updatedAirports]);
            // } catch (\Exception $e) {
            //     \Log::error('Error saving airlines: ' . $e->getMessage());
            //     return response()->json(['message' => 'An error occurred while saving airlines.'], 500);
            // }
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
