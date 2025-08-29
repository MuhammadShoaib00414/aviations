<?php

namespace App\Http\Controllers;

use App\Models\Admin\Sla;
use App\Models\HRM\Shift;
use App\Models\HRM\Roster;
use App\Models\HRM\Airline;
use App\Models\Admin\Flight;
use App\Models\HRM\Employee;
use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use App\Models\Admin\Service;
use App\Models\HRM\Condition;
use App\Models\HRM\RosterService;
use Illuminate\Support\Facades\DB;
use App\Models\HRM\StaffAirlineSla;

use Flasher\Laravel\Facade\Flasher;
use function Laravel\Prompts\select;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\HRM\RosterServiceClient;
use App\Models\Module;
use App\Models\User;
use App\Models\UserActivity;
use App\Services\EmployeePermissionService;
use Carbon\Carbon;

class TrainingsAndOfficeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {
        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {

        $module = Module::where('name', 'Trainigs And Office Dutie')->first();


        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $conditions = Condition::where('deleted_at', null)->orderBy('name')->get()->map(function ($item) {
            $item->name = strtoupper($item->name);
            return $item;
        });
        $flights = Flight::select(DB::raw('MAX(id) as id'), 'flight_info', 'airline_id')
            ->groupBy('flight_info', 'airline_id')
            ->with('airline')
            ->orderBy('flight_info')
            ->get();
        $employees = Employee::whereIn('airport_id', $AuthEmployeeAirportIds)->where('deleted_at', null)->select('id', 'first_name', 'last_name', 'user_id') // always include 'id' for relationships
            ->with(['user' => function ($q) {
                $q->select('id', 'name', 'airport_id'); // include 'airport_id' for the airport relation
            }, 'user.airport' => function ($q) {
                $q->select('id', 'icao_code', 'iata_code'); // or any other airport fields you need
            }])->orderBy('first_name')
            ->get();
        $shifts = Shift::orderBy('shift_name')->get();
        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->where('deleted_at', null)->select('id', 'name', 'iata', 'icao')->orderBy('name')->get();

        // $sla = DB::table('services')->select('abbr', 'id')->orderBy('abbr')->get();
        $sla = Service::select('abbr', 'id')->orderBy('abbr')->get();
        $handling_airlines = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)
            ->select('id', 'iata_code', 'icao_code')
            ->orderBy('iata_code')
            ->get();

        return view('pages.apps.hr-module.trainings-and-office-duties.index', compact('handling_airlines', 'flights', 'employees', 'shifts', 'conditions', 'airlines', 'sla'));
    }
    public function getSlaDetails(Request $request)
    {
        $airlineId = $request->query('airline_id');
        // $airportId = $request->query('airport_id');
        // Fetch the SLA mapping
        $sla = Sla::where('airline_id', $airlineId)
            ->pluck('service_id');

        if (!$sla) {
            return response()->json(['error' => 'SLA not found'], 404);
        }

        // Fetch the SLA service details
        $service = Service::whereIn('id', $sla)->select('id', 'abbr')->orderBy('abbr')->get();

        if (!$service) {
            return response()->json(['error' => 'Service not found'], 404);
        }

        return response()->json($service);
    }

    public function checkSlaAssignment(Request $request)
    {
        $staffId = $request->input('staff_id');
        $serviceId = $request->input('service_id');
        $airlineId = $request->input('airline_id');
        $airportId = $request->input('airport_id');

        $exists = StaffAirlineSla::where('staff_id', $staffId)
            ->where('service_id', $serviceId)
            ->where('airline_id', $airlineId)
            ->where('airport_id', $airportId)
            ->exists();

        Flasher::addWarning("Staff not approved for SLA");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
            'assigned' => $exists
        ]);
        // return response()->json(['assigned' => $exists]);
    }


    // Trainings and Office Duties Log Data 

    public function TrainingsAndOfficeDutiesLogs(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $modules = Module::whereIn('name', ['Condition', 'Query', 'Office Dutie Create'])->pluck('id', 'subname')->toArray();
        $Logs = UserActivity::whereIn('module_id', array_values($modules))->with(['module', 'user'])->whereHas('user', function ($query) use ($AuthEmployeeAirportIds) {
            $query->whereIn('airport_id', $AuthEmployeeAirportIds);
        })->get();

        $module = Module::where('name', 'Trainigs And Office Duties Log')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $data = $Logs->map(function ($log) {


            $action = '';

            if ($log->action == 'Created') {
                $action = '<span class="text-success">Created</span>';
            } else if ($log->action == 'Updated') {
                $action = '<span class="text-info">Updated</span>';
            } else if ($log->action == 'Deleted') {
                $action = '<span class="text-danger">Deleted</span>';
            }

            $user = User::find($log->user_id);
            $employee = null;

            if ($log->staff_id) {
                $employee = Employee::find($log->staff_id);
            }



            return [
                'name' => ucwords($log->name) ?? '-',
                'type' => ucwords($log->module->subname),
                'staff' => $employee ? '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) . '" target="_blank">' . $employee->name . '</a>' : '-',
                'action' => $action,
                'user' =>  $user ? ucwords($user->name) : '',
                'time' => $log->time  ? Carbon::parse($log->time)->format('Y-m-d H:i') : '-',
            ];
        });

        return datatables()->of($data)
            ->addIndexColumn()
            ->rawColumns(['action', 'staff'])
            ->make(true);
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
