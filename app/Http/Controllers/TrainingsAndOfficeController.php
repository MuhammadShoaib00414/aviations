<?php

namespace App\Http\Controllers;

use App\Models\HRM\Shift;
use App\Models\HRM\Roster;
use App\Models\HRM\Airline;
use App\Models\Admin\Flight;
use App\Models\HRM\Employee;
use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use App\Models\HRM\Condition;
use App\Models\HRM\RosterService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\HRM\RosterServiceClient;

use function Laravel\Prompts\select;

class TrainingsAndOfficeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $conditions = Condition::all();
        // $flights = Cache::remember('flight_list', 60, function () {
        //     return Flight::with('airline')->get(['id', 'flight_info', 'airline_id']);
        // });
        $flights = Flight::select(DB::raw('MAX(id) as id'), 'flight_info', 'airline_id')
            ->groupBy('flight_info', 'airline_id')
            ->with('airline')
            ->get();
        // $employees = Employee::with(['user.airport'])->limit(1)->get();

        $employees = Employee::select('id', 'first_name', 'last_name','user_id') // always include 'id' for relationships
            ->with(['user' => function ($q) {
                $q->select('id', 'name', 'airport_id'); // include 'airport_id' for the airport relation
            }, 'user.airport' => function ($q) {
                $q->select('id','icao_code','iata_code'); // or any other airport fields you need
            }])
            ->get();
        $shifts = Shift::all();
        // dd($employees);

        // $airlines = Cache::remember('airline_list', 3600, function () {
        //     return Airline::select('id', 'name', 'iata', 'icao')->get();
        // });
        $airlines = Airline::select('id', 'name', 'iata', 'icao')->get();

        $sla = DB::table('services')->select('abbr', 'id')->get();

        $handling_airlines = Airport::where('handling_airport', 1)
            ->select('id', 'iata_code', 'icao_code')
            ->get();
        // $QueryTabData = RosterServiceClient::with(['rosterService.flight', 'rosterService.slaService'])
        //     ->whereHas('roster', function ($query) {
        //         $query->where('status', 1);
        //     })->get();
        // dd($QueryTabData);

        // $listData = RosterServiceClient::with(['shift', 'airline'])->join('hrm_employees', 'roster_service_employee.employee_id', '=', 'hrm_employees.id')
        //     ->join('conditions', 'roster_service_employee.condition_id', '=', 'conditions.id')
        //     ->join('positions', 'hrm_employees.designation_id', '=', 'positions.id')
        //     ->select(
        //         'hrm_employees.first_name',
        //         'hrm_employees.last_name',
        //         'hrm_employees.company as company',
        //         'hrm_employees.staff_no as staff_no',
        //         'conditions.name as condition_name',
        //         'roster_service_employee.time_in as time_in',
        //         'roster_service_employee.time_out as time_out',
        //         'roster_service_employee.actual_time_in as actual_time_in',
        //         'roster_service_employee.actual_time_out as actual_time_out',
        //         'roster_service_employee.remark as remark',
        //         'roster_service_employee.created_at as created_at',
        //         'roster_service_employee.updated_at as updated_at',
        //         'positions.name as position_name',
        //         'roster_service_employee.shift_id',
        //         'roster_service_employee.airline_id'

        //     )->where('roster_service_employee.roster_type_id', 2)->limit(500)->get();

        return view('pages.apps.hr-module.trainings-and-office-duties.index', compact('handling_airlines', 'flights', 'employees', 'shifts', 'conditions', 'airlines', 'sla'));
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
