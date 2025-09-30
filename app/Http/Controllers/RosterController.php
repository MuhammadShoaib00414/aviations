<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Chat;
use App\Models\User;
use App\Models\Module;
use App\Models\Admin\Sla;
use App\Models\HRM\Shift;
use App\Models\HRM\Roster;
use Carbon\CarbonInterval;
use App\Models\HRM\Airline;
use App\Models\Admin\Flight;
use App\Models\HRM\Employee;
use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use App\Models\Admin\Service;
use App\Models\ChatRecipient;
use App\Models\HRM\Condition;
use App\Models\HRM\RosterService;
use App\Models\HRM\StaffSequence;
use App\Models\RosterServiceEvent;
use App\Models\StaffPlanningEvent;
use App\Traits\FlightCalculations;
use Illuminate\Support\Facades\DB;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Models\Admin\AirlineSlaService;
use App\Models\HRM\RosterServiceClient;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use App\Services\EmployeePermissionService;

class RosterController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    use FlightCalculations;

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function StaffRosterProfile()
    {
        $airports = DB::table('airports')->where('handling_airportsaveFlightData', 1)->get();
        return view('pages.apps.hr-module.staff-profile.roster-profile', compact('airports'));
    }

    public function updateStatus(Request $request)
    {
        try {
            $decryptedId = decrypt($request->input('key'));

            $roster = Roster::findOrFail($decryptedId);
            $roster->status = 1; // Set to published
            $roster->published_on = now();
            $roster->published_by = auth()->id(); // Record who published the roster
            $roster->save();
            Flasher::addSuccess('Roster published');

            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
            // return response()->json(['success' => true, 'message' => $response]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    public function searchListReport(Request $request)
    {
        $module = Module::where('name', 'Office Dutie List')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'trainings-and-other-duties/list',
        ]);

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $listData = RosterServiceClient::where('roster_service_employee.airport_id', $request->airport)->where(function ($query) use ($AuthEmployeeAirlineIds) {
            $query->whereIn('roster_service_employee.airline_id', $AuthEmployeeAirlineIds)
                ->orWhereNull('roster_service_employee.airline_id');
        })
            ->with(['shift', 'airline'])
            ->leftJoin('hrm_employees', 'roster_service_employee.employee_id', '=', 'hrm_employees.id')
            ->leftJoin('conditions', 'roster_service_employee.condition_id', '=', 'conditions.id')
            ->leftJoin('positions', 'hrm_employees.designation_id', '=', 'positions.id')
            ->leftJoin('airports', 'hrm_employees.airport_id', '=', 'airports.id')
            ->leftJoin('users as creator', 'roster_service_employee.created_by', '=', 'creator.id')
            ->leftJoin('users as updater', 'roster_service_employee.updated_by', '=', 'updater.id')
            ->select(
                'hrm_employees.first_name',
                'hrm_employees.last_name',
                'airports.iata_code as airportiata',
                'airports.icao_code as airporticao',
                'hrm_employees.airport_id as airport',
                'hrm_employees.company as company',
                'hrm_employees.staff_no as staff_no',
                'conditions.name as condition_name',
                'roster_service_employee.time_in as time_in',
                'roster_service_employee.time_out as time_out',
                'roster_service_employee.actual_time_in as actual_time_in',
                'roster_service_employee.actual_time_out as actual_time_out',
                'roster_service_employee.remark as remark',
                'roster_service_employee.created_at as created_at',
                'roster_service_employee.updated_at as updated_at',
                'positions.name as position_name',
                'roster_service_employee.shift_id',
                'roster_service_employee.airline_id',
                'roster_service_employee.created_by',
                'roster_service_employee.updated_by',
                'creator.name as created_by_name',
                'updater.name as updated_by_name',
            )
            ->where('roster_service_employee.roster_type_id', 2)->get();
        // dd($listData);
        return DataTables::of($listData)
            ->addIndexColumn()
            ->addColumn('airlinebase', function ($row) {
                if ($row?->airportiata && $row?->airporticao) {
                    return $row?->airportiata . ' | ' . $row?->airporticao;
                }

                return '-';
            })
            ->addColumn('airline', function ($row) {
                return optional($row->airline)->icao && optional($row->airline)->iata
                    ? $row->airline->iata . ' | ' . $row->airline->icao
                    : (optional($row->airline)->icao ?? '-');
            })
            ->addColumn('costcenter', function ($row) {
                return $row->company === 'XYZ Corp' ? '' : '';
            })
            ->addColumn('shift', function ($row) {
                return optional($row->shift)->shift_name ?? '-';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('Y-m-d H:i') : '';
            })
            ->editColumn('time_in', function ($row) {
                return $row->time_in ? Carbon::parse($row->time_in)->format('Y-m-d H:i') : '';
            })
            ->editColumn('time_out', function ($row) {
                return $row->time_out ? Carbon::parse($row->time_out)->format('Y-m-d H:i') : '';
            })
            ->editColumn('actual_time_in', function ($row) {
                return $row->actual_time_in ? Carbon::parse($row->actual_time_in)->format('Y-m-d H:i') : '';
            })
            ->editColumn('actual_time_out', function ($row) {
                return $row->actual_time_out ? Carbon::parse($row->actual_time_out)->format('Y-m-d H:i') : '';
            })
            ->editColumn('created_by', function ($row) {
                return $row->created_by_name ?? '-';
            })
            ->editColumn('updated_at', function ($row) {
                return $row->updated_at ? $row->updated_at->format('Y-m-d H:i') : '';
            })
            ->editColumn('updated_by', function ($row) {
                return $row->updated_by_name ?? '-';
            })
            ->make(true);
    }

    public function index(Request $request)
    {
        if (!\Auth::user()->can('Staff Roster')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        // Save User Visit Activity

        $module = Module::where('name', 'Staff Roster')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $conditions = Condition::all();
        $flights = Flight::all();
        $employees = Employee::with(['user.airport'])->get();

        $shifts = Shift::all();
        $airlines = Airline::all();
        $sla = DB::table('services')->select('abbr', 'id')->get();


        $handling_airlines = Airport::where('handling_airport', 1)->get();

        $QueryTabData = RosterServiceClient::with(['rosterService.flight', 'rosterService.slaService'])
            ->whereHas('roster', function ($query) {
                $query->where('status', 1);
            })
            ->get();

        $listData = RosterServiceClient::with(['shift', 'airline'])->join('hrm_employees', 'roster_service_employee.employee_id', '=', 'hrm_employees.id')
            ->join('conditions', 'roster_service_employee.condition_id', '=', 'conditions.id')
            ->join('positions', 'hrm_employees.designation_id', '=', 'positions.id')
            ->select(
                'hrm_employees.first_name',
                'hrm_employees.last_name',
                'hrm_employees.company as company',
                'hrm_employees.staff_no as staff_no',
                'conditions.name as condition_name',
                'roster_service_employee.time_in as time_in',
                'roster_service_employee.time_out as time_out',
                'roster_service_employee.actual_time_in as actual_time_in',
                'roster_service_employee.actual_time_out as actual_time_out',
                'roster_service_employee.remark as remark',
                'roster_service_employee.created_at as created_at',
                'roster_service_employee.updated_at as updated_at',
                'positions.name as position_name',
                'roster_service_employee.shift_id',
                'roster_service_employee.airline_id'

            )->where('roster_service_employee.roster_type_id', 2)->get();

        // Check if the encrypted key is present in the request
        $decryptedId = null;
        if ($request->has('key')) {

            try {
                // dd('sa');
                // Decrypt the key to get the original ID
                $decryptedId = decrypt($request->query('key'));
                // dd($decryptedId);
                // Now you can use the decrypted ID, for example:
                $selectedRoster = Roster::find($decryptedId);
                // dd($decryptedId);
                $airports = DB::table('airports')->where('handling_airport', 1)->get();
                // $airlines = DB::table('airline')->get();
                $draftPublishedAirline = Roster::where('airline_id', '!=', -1)->get();
                // Staff roster
                $rosters = RosterServiceClient::with(['roster', 'employee'])->get();
                $groupedRosters = $rosters->where('roster_id', $decryptedId)->groupBy('employee_id');
                // dd($groupedRosters);
                // Flight roster
                $groupedFlightRosters = RosterService::with(['roster', 'service', 'rosterServiceEmployees'])->where('roster_id', $decryptedId)->get();
                // dd($groupedFlightRosters);
                // Pass all necessary data to the view, including the decrypted ID if available
                return view('pages.apps.hr-module.staff-roaster.staff-roster', compact(
                    'airports',
                    'airlines',
                    'rosters',
                    'groupedRosters',
                    'groupedFlightRosters',
                    'draftPublishedAirline',
                    'employees',
                    'conditions',
                    'shifts',
                    'selectedRoster',
                    'listData',
                    'sla',
                    'QueryTabData',
                    'handling_airlines',
                    'flights',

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
                $draftPublishedAirline = Roster::where('airline_id', '!=', -1)->get();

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
                    'selectedRoster',
                    'listData',
                    'sla',
                    'QueryTabData',
                    'flights',
                    'handling_airlines' // This is the roster fetched using the decrypted ID
                ));

                // If needed, pass the selected roster or other details to the view
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                // Handle the error if the decryption fails
                abort(404, 'Invalid key.');
            }
        }

        $selectedRosters = Roster::where('status', 1)->pluck('id');

        $selectedRoster = Roster::first();

        // Existing code to fetch data
        $airports = DB::table('airports')->where('handling_airport', 1)->get();
        // $airlines = DB::table('airline')->get();
        $draftPublishedAirline = Roster::where('airline_id', '!=', -1)->get();

        // Staff roster
        $rosters = RosterServiceClient::where('roster_type_id', operator: 1)->with(['roster', 'employee'])->get();
        // $groupedRosters = $rosters->groupBy('employee_id');

        // Flight roster
        $groupedFlightRosters = RosterService::with(['roster', 'service', 'rosterServiceEmployees'])->get();

        $groupedRosters = $rosters->whereIn('roster_id', $selectedRosters)->groupBy('employee_id');
        // Pass all necessary data to the view, including the decrypted ID if available
        return view('pages.apps.hr-module.staff-roaster.staff-roster', compact(
            'airports',
            'rosters',
            'groupedRosters',
            'groupedFlightRosters',
            'draftPublishedAirline',
            'selectedRoster', // This is the roster fetched using the decrypted ID
            'employees',
            'shifts',
            'conditions',
            'flights',
            'airlines',
            'sla',
            'QueryTabData',
            'listData',
            'handling_airlines'
        ));
    }


    public function generateReport(Request $request)
    {


        // $airportId = 337; // Airport ID
        // $airline_ids = '[
        //     "21", "32", "37", "38", "39", "40", "41", "43", "44", "45",
        //     "47", "48", "49", "51", "52", "53", "54", "55", "56", "57",
        //     "58", "59", "60", "72", "73"
        // ]'; // This needs to be converted to an array
        // $fromDate = '2024-08-01'; // From date
        // $toDate = '2024-09-27'; // To date
        // $airline_ids = json_decode($airline_ids, true);
        // dd($request->all());
        $validated = $request->validate([
            'airport_id' => 'required|exists:airports,id',
            'airline_ids' => 'required|array',
            'airline_ids.*' => 'exists:airline,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'time_zone' => 'required|in:UTC',
            // 'max_hours' => 'nullable|required_if:min_hours,!=null|min_res_time,!=null',
            // 'min_hours' => 'nullable|required_if:max_hours,!=null|min_res_time,!=null',
            // 'min_res_time' => 'nullable|required_if:max_hours,!=null|min_hours,!=null',

            // 'manual_roster' => 'required',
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
            ->paginate(50); // Pagination
        // ->get();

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

        $employees = User::where('airport_id', $request->airport_id)
            ->select('id', 'name') // Select only 'id' and 'name' columns
            ->get();

        $employeeDetails = \DB::table('hrm_employees')
            ->whereIn('user_id', $employees->pluck('id'))
            ->get()
            ->keyBy('user_id');

        if ($departureCombinedData->isEmpty()) {
            return response()->json(['message' => 'No records found.'], 404);
        }

        $include_roster_staff = $request->include_roster_staff;
        // dd($departureFlights);
        $airportName = Airport::find($airportId);
        $nextPageUrl = $departureFlights->nextPageUrl();
        $lastPage = $departureFlights->lastPage();
        $time_zone = $request->time_zone;
        $html = view('pages.apps.hr-module.staff-roaster.partial.flights-service', compact(
            'departureFlights',
            'departureCombinedData',
            'employees',
            'airportName',
            'airportId',
            'airline_ids',
            'fromDate',
            'toDate',
            'employeeDetails',
            'include_roster_staff',
            'time_zone',
            'nextPageUrl'
        ))->render();
        return response()->json([
            'html' => $html,
            'nextPageUrl' => $nextPageUrl,
            'lastPage' => $lastPage,
            'airportId' => $airportId,
            'airline_ids' => $airline_ids,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'time_zone' => $time_zone
        ]);
    }

    public function generateReposssrt(Request $request)
    {
        $validated = $request->validate([
            'airport_id' => 'required|exists:airports,id',
            'airline_ids' => 'required|array',
            'airline_ids.*' => 'exists:airlines,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'time_zone' => 'required|in:UTC',
            'manual_roster' => 'required',
        ]);

        $airportId = $validated['airport_id'];
        $airline_ids = $validated['airline_ids'];
        $fromDate = $validated['from_date'];
        $toDate = $validated['to_date'];

        if ($request->ajax()) {

            // Fetch flights with pagination (30 per page)
            $departureFlights = DB::table('flights')
                ->where(function ($query) use ($airportId) {
                    $query->where('departure_airport_id', $airportId)
                        ->orWhere('arrival_airport_id', $airportId);
                })
                ->whereIn('airline_id', $airline_ids)
                ->whereBetween(DB::raw('DATE(flight_datetime)'), [$fromDate, $toDate])

                ->paginate(30); // Pagination

            // Fetch Airline SLA data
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
                $services = $departureAirlineSlaData->where('airline_id', $flight->airline_id);
                $flight->services = $services->values();
                return $flight;
            });

            $employees = User::where('airport_id', $airportId)->select('id', 'name')->get();
            $employeeDetails = DB::table('hrm_employees')
                ->whereIn('user_id', $employees->pluck('id'))
                ->get()
                ->keyBy('user_id');

            if ($departureCombinedData->isEmpty()) {
                return response()->json(['message' => 'No records found.'], 404);
            }

            $include_roster_staff = $request->include_roster_staff;
            $airportName = Airport::find($airportId);

            // Returning paginated data's next page
            return response()->json([
                'html' => view('pages.apps.hr-module.staff-roaster.partial.flights-service', compact(
                    'departureFlights',
                    'departureCombinedData',
                    'employees',
                    'airportName',
                    'airportId',
                    'airline_ids',
                    'fromDate',
                    'toDate',
                    'employeeDetails',
                    'include_roster_staff'
                ))->render(),
                'nextPage' => $departureFlights->nextPageUrl() // Updated to use the paginated data's nextPageUrl
            ]);
        }
    }

    // Search Query Report
    public function searchQueryReport(Request $request)
    {

        $module = Module::where('name', 'Query')->first();
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'trainings-and-other-duties/query',
        ]);

        $time_in = $request->start ? date('Y-m-d', strtotime($request->start)) : Carbon::today()->format('Y-m-d');
        $time_out = $request->end ? date('Y-m-d', strtotime($request->end)) : Carbon::today()->addDays(7)->format('Y-m-d');

        $rosters = RosterServiceClient::query()
            ->with([
                'getEmployee',
                'airport',
                'empCondition',
                'shift',
                'airline',
                'service',
                'sla',
                'servicesairline',
                'airlineSla',
                'airlineSlaService',
                'createdByUser',
                'updatedByUser'
            ])->where('is_active', 1)->whereIn('airport_id', $AuthEmployeeAirportIds)->where(function ($query) use ($AuthEmployeeAirlineIds) {
                $query->whereIn('airline_id', $AuthEmployeeAirlineIds)
                    ->orWhereNull('airline_id');
            })

            ->when($request->roster_type_id, function ($q) use ($request) {
                $typeIds = (array) $request->roster_type_id;

                if (!in_array('all', $typeIds)) {
                    return $q->whereIn('roster_type_id', $typeIds);
                }
                return $q;
            })
            ->whereBetween('date', [$time_in, $time_out])
            ->when($request->staff_id, function ($q) use ($request) {
                return $q->whereIn('employee_id', $request->staff_id);
            })
            ->when($request->condition_id, function ($q) use ($request) {
                return $q->whereIn('condition_id', $request->condition_id);
            })
            ->when($request->sla_id, function ($q) use ($request) {
                return $q->whereIn('sla_id', $request->sla_id);
            })
            ->when($request->airport_id, function ($q) use ($request) {
                return $q->whereHas('airport', function ($subQuery) use ($request) {
                    $subQuery->whereIn('id', $request->airport_id);
                });
            })
            ->when($request->airline_id, function ($q) use ($request) {
                return $q->whereIn('airline_id', $request->airline_id);
            })
            ->when($request->shift_id, function ($q) use ($request) {
                return $q->whereIn('shift_id', $request->shift_id);
            });

        $data = $rosters->get()->map(function ($roster) {
            return [
                // 'no' => $roster + 1,
                'staff' => $roster->getEmployee ? ($roster->getEmployee->first_name . ' ' . $roster->getEmployee->last_name) : 'N/A',
                'station' => $roster->airport->iata_code . ' | ' . $roster->airport->icao_code ?? '-',
                'condition' => $roster->empCondition->name ?? '-',
                'shift' => $roster->shift->shift_name ?? '-',
                'airline' => optional($roster->airline)->iata && optional($roster->airline)->icao
                    ? optional($roster->airline)->iata . ' | ' . optional($roster->airline)->icao
                    : '-',
                'service' => $roster->roster_type_id == 2
                    ? ($roster->airlineSlaService->abbr ?? '-')
                    : ($roster->servicesairline->abbr ?? '-'),
                'note' => $roster->remark ?? '-',
                'time_in' => $roster->time_in ? date('Y-M-d H:i', strtotime($roster->time_in)) : '-',
                'actual_time_in' => $roster->actual_time_in ? date('Y-M-d H:i', strtotime($roster->actual_time_in)) : '-',
                'time_out' => $roster->time_out ? date('Y-M-d H:i', strtotime($roster->time_out)) : '-',
                'actual_time_out' => $roster->actual_time_out ? date('Y-M-d H:i', strtotime($roster->actual_time_out)) : '-',
                'id' => $roster->id,
                'created_at' => ($roster->created_at && $roster->created_at != '0000-00-00 00:00:00')
                    ? \Carbon\Carbon::parse($roster->created_at)->format('Y-m-d H:i')
                    : '-',
                'created_by' => optional($roster->createdByUser)->name ?? '-',
                'updated_at' => ($roster->updated_at && $roster->updated_at != '0000-00-00 00:00:00')
                    ? \Carbon\Carbon::parse($roster->updated_at)->format('Y-m-d H:i')
                    : '-',
                'updated_by' => optional($roster->updatedByUser)->name ?? '-',
            ];
        });

        return response()->json(['data' => $data]);
    }

    // Edit Query Report
    public function editQueryReport($id)
    {
        $rosterServiceClient = RosterServiceClient::findOrFail($id);

        $serviceId = null;
        if ($rosterServiceClient->roster_type_id == 2) {
            $service = $rosterServiceClient->airlineSlaService;
            $serviceId = $service?->id ?? null;
        } else {
            $serviceId = $rosterServiceClient->sla_id;
        }

        $employee = Employee::where('id', $rosterServiceClient->employee_id)->first();
        $employee_name = $employee->name;

        $conditions = Condition::all();
        $shifts = Shift::all();
        $airlines = Airline::all();
        $slas = DB::table('services')->select('abbr', 'id')->get();

        return response()->json([
            'id' => $rosterServiceClient->id,
            'staff' => $employee_name,
            'condition_ids' => $rosterServiceClient->condition_id,
            'sla_ids' => $serviceId,
            'airline_ids' => $rosterServiceClient->airline_id,
            'shift_ids' => $rosterServiceClient->shift_id,
            'start' => \Carbon\Carbon::parse($rosterServiceClient->time_in)->format('Y-m-d H:i'),
            'end' => \Carbon\Carbon::parse($rosterServiceClient->time_out)->format('Y-m-d H:i'),
            'conditions' => $conditions,
            'shifts' => $shifts,
            'airlines' => $airlines,
            'slas' => $slas,
        ]);
    }

    // Update Query Data
    public function updateQueryData(Request $request, $id)
    {
        $rosterServiceClient = RosterServiceClient::findOrFail($id);
        $sla = null;
        if ($rosterServiceClient->roster_type_id == 2) {
            $sla = Sla::where('airline_id', $request->airline_id)
                ->where('service_id', $request->sla_id)
                ->first();
        }

        // User Activity Log Store Here

        $condition = $rosterServiceClient->condition_id ? Condition::find($rosterServiceClient->condition_id) : null;
        $service =   $rosterServiceClient->sla_id ? Service::find($rosterServiceClient->sla_id) : null;
        $airline = $rosterServiceClient->airline_id ? Airline::find($rosterServiceClient->airline_id) : null;
        $shift = $rosterServiceClient->shift_id ? Shift::find($rosterServiceClient->shift_id) : null;




        $oldValues = [
            'Condition' => $condition ? $condition->name : '',
            'Service' => $service ? $service->name : '',
            'Airline' => $airline ? $airline->iata . " | " . $airline->icao : '',
            'Shift' => $shift ? $shift->shift_name : '',
            'Time In' => $rosterServiceClient->time_in ? Carbon::parse($rosterServiceClient->time_in)->format('Y-m-d H:i') : '',
            'Time Out' => $rosterServiceClient->time_out ? Carbon::parse($rosterServiceClient->time_out)->format('Y-m-d H:i') : '',
        ];

        $newCondition = $request->condition_id ? Condition::find($request->condition_id) : null;
        $newservice =   $request->sla_id ? Service::find($request->sla_id) : null;
        $newAirline = $request->airline_id ? Airline::find($request->airline_id) : null;
        $newShift = $request->shift_id ? Shift::find($request->shift_id) : null;



        $NewValues = [
            'Condition' => $newCondition ? $newCondition->name : '',
            'Service' => $newservice ? $newservice->name : '',
            'Airline' => $newAirline ? $newAirline->iata . " | " . $newAirline->icao : '',
            'Shift' => $newShift ? $newShift->shift_name : '',
            'Time In' => $request->start ? Carbon::parse($request->start)->format('Y-m-d H:i') : '',
            'Time Out' => $request->end ? Carbon::parse($request->end)->format('Y-m-d H:i') : '',
        ];

        $changedValues = [];

        foreach ($NewValues as $key => $newValue) {
            if ($oldValues[$key] != $newValue) {
                $changedValues[] = [
                    'key' => $key,
                    'old_value' => $oldValues[$key],
                    'new_value' => $newValue
                ];
            }
        }

        if (!empty($changedValues)) {
            $module = Module::where('name', 'Query')->first();


            $previousValues = [];
            $updatedValues = [];

            foreach ($changedValues as $change) {
                $previousValues[] = [
                    'key' => $change['key'],
                    'value' => $change['old_value']
                ];

                $updatedValues[] = [
                    'key' => $change['key'],
                    'value' => $change['new_value']
                ];
            }

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'createdValue' =>  $previousValues,
                    'updatedValue' =>   $updatedValues,
                    'name' => $newCondition ? $newCondition->name : null,
                    'staffId' => $rosterServiceClient->employee_id,
                ]
            );
        }


        // dd($request->all(), $sla);
        $rosterServiceClient->condition_id = $request->condition_id;
        $rosterServiceClient->sla_id = ($rosterServiceClient->roster_type_id == 2 && $sla) ? $sla->id : $request->sla_id;
        $rosterServiceClient->airline_id = $request->airline_id;
        $rosterServiceClient->shift_id = $request->shift_id;
        $rosterServiceClient->time_in = $request->start;
        $rosterServiceClient->time_out = $request->end;
        $rosterServiceClient->updated_at = now();
        $rosterServiceClient->updated_by = auth()->id();

        $rosterServiceClient->save();



        Flasher::addSuccess("Office Duty Updated!");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
        ]);
    }

    public function deleteQueryData($id)
    {
        $rosterServiceClient = RosterServiceClient::findOrFail($id);

        $name = '';
        if ($rosterServiceClient->condition_id != null) {
            $condition = Condition::where('id', $rosterServiceClient->condition_id)->first();
            $name = $condition->name;
        }

        $module = Module::where('name', 'Query')->first();
        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' => $name,
                'staffId' => $rosterServiceClient->employee_id,
            ]
        );


        $rosterServiceClient->delete();

        Flasher::addSuccess("Office Duty Deleted!");
        return response()->json([
            'status' => true,
            'flasher' =>  Flasher::render(),
        ]);
        // return response()->json(['message' => 'Data deleted successfully.']);

    }


    public function saveFlightData(Request $request)
    {

        // \DB::beginTransaction();
        // try {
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
        $existingRosters = Roster::where(DB::raw('DATE(`from`)'), '<=', $toDate)
            ->where(DB::raw('DATE(`to`)'), '>=', $fromDate)
            ->get();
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
            'type' => 1,
            'created_by' => auth()->id(),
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
                        // $baseTime = $service && $service->arrival_service == 1
                        //     ? \Carbon\Carbon::parse($flight->scheduled_arrival_time)
                        //     : \Carbon\Carbon::parse($flight->scheduled_departure_time);

                        // // Calculate time_in (start time)
                        // $reportTime = intval($service->dep_report_time);
                        // $timeIn = $baseTime->copy()->subMinutes($reportTime);

                        // // Calculate time_out (end time)
                        // $releaseTime = intval($service->dep_release_time);
                        // $timeOut = $releaseTime > 0
                        //     ? $baseTime->copy()->addMinutes($releaseTime)
                        //     : $baseTime;

                        // // Format times
                        // $formattedDate = $timeIn->format('j-M-y');
                        // $formattedTimeIn = $timeIn->format('j-M-y H:i');
                        // $formattedTimeOut = $timeOut->format('j-M-y H:i');
                        $airportId = $request->airport_id;
                        $checkFlight = DB::table('flights')
                            ->select(
                                'flights.*',
                                DB::raw("
                                        CASE
                                            WHEN departure_airport_id = $airportId THEN 'departureflight'
                                            WHEN arrival_airport_id = $airportId THEN 'arrivalflight'
                                            ELSE null
                                        END as flight_type
                                    ")
                            )
                            ->where(function ($query) use ($airportId) {
                                $query->where('departure_airport_id', $airportId)
                                    ->orWhere('arrival_airport_id', $airportId);
                            })
                            ->whereIn('airline_id', $airlineIdsArray)
                            ->whereBetween(DB::raw('DATE(flight_datetime)'), [$fromDate, $toDate])
                            ->first();


                        if ($service) {
                            // $formattedDate = null;//$timeIn->format('Y-m-d');
                            // $formattedTimeIn = null;//$timeIn->format('Y-m-d H:i');
                            // $formattedTimeOut = null;//$timeOut->format('Y-m-d H:i');

                            // Determine if the flight type is arrival or departure
                            if ($checkFlight->flight_type == 'arrivalflight' && $service->arrival_service == 1) {

                                $baseTime = \Carbon\Carbon::parse($flight->sta);

                                // Calculate report time for arrival
                                if ($service->arr_report_type == 'After Arrival') {
                                    $reportTime = intval($service->arr_report_time);
                                    $timeIn = $baseTime->copy()->addMinutes($reportTime);
                                } elseif ($service->arr_report_type == 'Before Arrival') {
                                    $reportTime = intval($service->arr_report_time);
                                    $timeIn = $baseTime->copy()->subMinutes($reportTime);
                                }

                                // Calculate release time for arrival
                                if ($service->arr_release_type == 'After Arrival') {
                                    $releaseTime = intval($service->arr_release_time);
                                    $timeOut = $releaseTime > 0 ? $baseTime->copy()->addMinutes($releaseTime) : $baseTime;
                                } elseif ($service->arr_release_type == 'Before Arrival') {
                                    $releaseTime = intval($service->arr_release_time);
                                    $timeOut = $releaseTime > 0 ? $baseTime->copy()->subMinutes($releaseTime) : $baseTime;
                                }
                            } elseif ($checkFlight->flight_type == 'arrivalflight' && $service->departure_service == 1) {
                                $baseTime = \Carbon\Carbon::parse($flight->std);

                                // Calculate report time for departure
                                if ($service->dep_report_type == 'After Departure') {
                                    $reportTime = intval($service->dep_report_time);
                                    $timeIn = $baseTime->copy()->addMinutes($reportTime);
                                } elseif ($service->dep_report_type == 'Before Departure') {
                                    $reportTime = intval($service->dep_report_time);
                                    $timeIn = $baseTime->copy()->subMinutes($reportTime);
                                }

                                // Calculate release time for departure
                                if ($service->dep_release_type == 'After Departure') {
                                    $releaseTime = intval($service->dep_release_time);
                                    $timeOut = $releaseTime > 0 ? $baseTime->copy()->addMinutes($releaseTime) : $baseTime;
                                } elseif ($service->dep_release_type == 'Before Departure') {
                                    $releaseTime = intval($service->dep_release_time);
                                    $timeOut = $releaseTime > 0 ? $baseTime->copy()->subMinutes($releaseTime) : $baseTime;
                                }
                            } elseif ($checkFlight->flight_type == 'departureflight' && $service->departure_service == 1) {
                                $baseTime = \Carbon\Carbon::parse($flight->std);

                                // Calculate report time for departure
                                if ($service->dep_report_type == 'After Departure') {
                                    $reportTime = intval($service->dep_report_time);
                                    $timeIn = $baseTime->copy()->addMinutes($reportTime);
                                } elseif ($service->dep_report_type == 'Before Departure') {
                                    $reportTime = intval($service->dep_report_time);
                                    $timeIn = $baseTime->copy()->subMinutes($reportTime);
                                }

                                // Calculate release time for departure
                                if ($service->dep_release_type == 'After Departure') {
                                    $releaseTime = intval($service->dep_release_time);
                                    $timeOut = $releaseTime > 0 ? $baseTime->copy()->addMinutes($releaseTime) : $baseTime;
                                } elseif ($service->dep_release_type == 'Before Departure') {
                                    $releaseTime = intval($service->dep_release_time);
                                    $timeOut = $releaseTime > 0 ? $baseTime->copy()->subMinutes($releaseTime) : $baseTime;
                                }
                                // Formatting date and time regardless of flight type

                            }
                            $formattedDate = $timeIn->format('Y-m-d');
                            $formattedTimeIn = $timeIn->format('Y-m-d H:i');
                            $formattedTimeOut = $timeOut->format('Y-m-d H:i');
                        }

                        // Save RosterServiceClient records
                        if (isset($request->users_ids[$flightId][$serviceId])) {
                            $uniqueUserIds = array_unique($request->users_ids[$flightId][$serviceId]);

                            foreach ($uniqueUserIds as $userId) {
                                $emp_id = Employee::where('id', $userId)->first();
                                $airlineId = Flight::where('id', $flightId)->first();

                                RosterServiceClient::create([
                                    'roster_id' => $roster?->id,
                                    'roster_service_id' => $rosterService?->id,
                                    'employee_id' => $emp_id?->id, //$userId,
                                    'is_active' => 0,
                                    'date' => $formattedDate,
                                    'time_in' => $formattedTimeIn,
                                    'time_out' => $formattedTimeOut,
                                    'dep_service' => $service->departure_service,
                                    'arr_service' => $service->arrival_service,
                                    'turn_around_service' => 0,
                                    'last_modified_by_id' => \Auth::user()->id,
                                    'user_ip' => request()->ip(),
                                    'airline_id' => $airlineId->airline_id,
                                    'airport_id' => $request->airport_id,
                                    'sla_id' => $serviceId,
                                    'flight_id' => $flightId,
                                    'department_id' => $emp_id?->department_id, //$userId,
                                    'sla_time_in' => $formattedTimeIn,
                                    'sla_time_out' => $formattedTimeOut,
                                    'user_id' => \Auth::user()->id,
                                    'roster_type_id' => 1,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                            }
                        }
                    }
                }
            }
        }

        // \DB::commit();
        session()->flash('success', 'Roster created.');
        return response()->json(['success' => true]);
        // } catch (\Exception $e) {
        //     \DB::rollBack();
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'An error occurred while creating the roster: ' . $e->getMessage(),
        //     ], 500);
        // }
    }

    public function assignEmployee(Request $request)
    {
        DB::beginTransaction();
        try {
            //            dd($request->all());
            $validatedData = $request->validate([
                'airport_id' => 'required|integer',
                'date' => 'required|date',
                'airline_id' => 'required|integer',
                'flight_id' => 'required|integer',
            ]);
            $date = Carbon::createFromFormat('d-M-Y', $request->date)->format('Y-m-d');
            $airport_id = $request->airport_id;
            $airline_id = $request->airline_id;
            $flight_id = $request->flight_id;
            $services = $request->services;
            $serviceTimes = $request->serviceTimes;

            $roster = Roster::whereDate('from', $date)
                ->whereDate('to', $date)
                ->where('airport_id', $airport_id)
                ->first();
            if ($roster) {
                $airline_ids = json_decode($roster['airline_id'], true);
                if (!in_array($airline_id, $airline_ids)) {
                    $airline_ids[] = $airline_id;
                }
                $roster->update(['airline_id' => json_encode($airline_ids), 'status' => 1]);
            } else {
                $roster = Roster::create([
                    'airport_id' => $airport_id,
                    'airline_id' => json_encode([$airline_id]),
                    'from' => $date,
                    'to' => $date,
                    'airport_license' => 1,
                    'airline_license' => 1,
                    'status' => 1,
                    'type' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $rosterServiceIds = RosterService::where('roster_id', $roster->id)->where('flight_id', $flight_id)->pluck('id');
            RosterServiceClient::whereIn('roster_service_id', $rosterServiceIds)->update(['is_active' => 0]);
            if ($services) {
                foreach ($services as $key => $service) {
                    $employee_id = $service['employee_id'];
                    $department_id = $service['department_id'];
                    $service_id = $service['service_id'];
                    $departure_service = $service['departure_service'];
                    $arrival_service = $service['arrival_service'];
                    $turnaround_service = $service['turnaround_service'];
                    $startTimeSla = $serviceTimes[$key]['startTimeSla'];
                    $releaseTimeSla = $serviceTimes[$key]['releaseTimeSla'];
                    $startTimePln = $serviceTimes[$key]['startTimePln'];
                    $releaseTimePln = $serviceTimes[$key]['releaseTimePln'];
                    $startTimeAct = $serviceTimes[$key]['startTimeAct'];
                    $releaseTimeAct = $serviceTimes[$key]['releaseTimeAct'];

                    if ($employee_id) {

                        $rosterService = RosterService::updateOrCreate(
                            ['roster_id' => $roster->id, 'flight_id' => $flight_id, 'service_id' => $service_id],
                            [
                                'roster_id' => $roster->id,
                                'flight_id' => $flight_id,
                                'service_id' => $service_id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]
                        );

                        $formattedDate = Carbon::parse($startTimeSla)->format('Y-m-d');

                        $sla_time_in = Carbon::parse($startTimeSla)->format('Y-m-d H:i');
                        $sla_time_out = Carbon::parse($releaseTimeSla)->format('Y-m-d H:i');
                        $start_time_act = null;
                        $release_time_act = null;
                        $start_time_pln = null;
                        $release_time_pln = null;
                        if ($startTimeAct) {
                            $start_time_act = Carbon::parse($startTimeAct)->format('Y-m-d H:i');
                        }
                        if ($releaseTimeAct) {
                            $release_time_act = Carbon::parse($releaseTimeAct)->format('Y-m-d H:i');
                        }
                        if ($startTimePln) {
                            $start_time_pln = Carbon::parse($startTimePln)->format('Y-m-d H:i');
                        }
                        if ($releaseTimePln) {
                            $release_time_pln = Carbon::parse($releaseTimePln)->format('Y-m-d H:i');
                        }
                        RosterServiceClient::create([
                            'roster_id' => $roster->id,
                            'roster_service_id' => $rosterService->id,
                            'employee_id' => $employee_id,
                            'airline_id' => $airline_id,
                            'flight_id' => $flight_id,
                            'airport_id' => $airport_id,
                            'department_id' => $department_id,
                            'roster_type_id' => 1,
                            'sla_id' => $service_id,
                            'is_active' => 1,
                            'date' => $formattedDate,
                            'time_in' => $start_time_pln ?? Null,
                            'time_out' => $release_time_pln ?? Null,
                            'actual_time_in' => $start_time_act ?? Null,
                            'actual_time_out' => $release_time_act ?? Null,
                            'dep_service' => $departure_service ?? 0,
                            'arr_service' => $arrival_service ?? 0,
                            'turn_around_service' => $turnaround_service,
                            'last_modified_by_id' => Auth::user()->id,
                            'user_ip' => request()->ip(),
                            'sla_time_in' => $sla_time_in,
                            'sla_time_out' => $sla_time_out,
                            'user_id' => Auth::user()->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            if (isset($request->sendChat) && $request->sendChat == 1) {
                $chat  = $this->sendChat($request);
                //                dd($chat);
            }


            DB::commit();
            return response()->json(['success' => true, 'message' => 'Roster created. ']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the roster: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function sendChat($request)
    {
        if (!empty($request->services)) {
            $group = '';
            $group .= '<table class="table chat-table">
            <thead>
                <tr>
                    <th>Service Name</th>
                    <th>Employee Name</th>
                </tr>
            </thead>
            <tbody>';

            $grouped = collect($request->services)->groupBy('service_id');

            foreach ($grouped as $service_id => $serviceGroup) {
                $service = AirlineSlaService::find($service_id);
                $serviceName = $service ? $service->abbr : 'Unknown';

                $isFirstRow = true;

                foreach ($serviceGroup as $entry) {
                    $employee = Employee::find($entry['employee_id']);
                    $employeeName = $employee ? $employee->first_name . ' ' . $employee->last_name : 'Unknown';

                    $group .= '<tr>';
                    $group .= $isFirstRow ? '<td>' . $serviceName . '</td>' : '<td></td>';
                    $group .= '<td>' . $employeeName . '</td>';
                    $group .= '</tr>';

                    $isFirstRow = false;
                }
            }

            $group .= '</tbody></table>';

            $group = trim(preg_replace('/\s+/', ' ', $group));

            $data = [
                'flight_id' => $request->flight_id,
                'sender_id' => Auth::user()->id,
                'other' => "<div class='rounded'>{$group}</div>",
                'message_from' => 'STAFF',
            ];

            $chat = Chat::create($data);

            if (!empty($chat)) {
                $users = User::where('id', '!=', Auth::user()->id)->pluck('id');

                $recipients = $users->map(function ($user_id) use ($chat) {
                    return [
                        'chat_id' => $chat->id,
                        'recipient_id' => $user_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                });

                ChatRecipient::insert($recipients->toArray());
            }

            return $chat;
        }

        return null;
    }



    public function assignEmployeeDrag(Request $request)
    {

        DB::beginTransaction();
        try {
            $validatedData = $request->validate([
                'airport_id' => 'required|integer',
                'date' => 'required|date',
                'airline_id' => 'required|integer',
                'flight_id' => 'required',
                'employee_id' => 'required',
                'service_id' => 'required',
                'sla_id' => 'required',
            ]);
            $date = Carbon::createFromFormat('d-M-Y', $request->date)->format('Y-m-d');
            $airport_id = $request->airport_id;
            $airline_id = $request->airline_id;
            $flightId = explode('-', $request->flight_id);
            $flight_id = $flightId[1];
            $employee_id = $request->employee_id;
            $service_id = $request->service_id;
            $sla_id = $request->sla_id;
            $type = $request->type;
            $startTimeSla = $request->departuretime;
            $releaseTimeSla = $request->arrivaltime;
            $rosterClientId = $request->roster_client_id;

            // $fDate = Carbon::parse($startTimeSla)->format('Y-m-d');
            $serviceMatch = Employee::where('id', $employee_id)
                ->where('is_active', 1)
                ->whereHas('staffAirlineServices', function ($query) use ($airport_id, $airline_id, $sla_id) {
                    $query->where('airport_id', $airport_id)
                        ->where('airline_id', $airline_id)
                        ->where('service_id', $sla_id);
                })
                // ->whereHas('rosterServiceClient', function ($query) use ($employee_id, $airline_id, $airport_id, $sla_id, $fDate) {
                //         $query->where('employee_id', $employee_id)
                //             ->where('airline_id', $airline_id)
                //             ->where('airport_id', $airport_id)
                //             ->where('sla_id', $sla_id)
                //             ->where('date', $fDate);
                //     })
                ->exists();
            // dd($serviceMatch);
            if (!$serviceMatch) {
                return response()->json([
                    'success' => false,
                    'message' => 'Employee is not authorized  for this service.',
                ], 500);
            }

            $employeeData = Employee::where('id', $employee_id)->where('is_active', 1)->select('department_id')->first();




            // if ($serviceMatch) {
            if ($type == 1) {
                $arrival_service = 1;
            }
            if ($type == 2) {
                $departure_service = 1;
            }
            if ($type == 3) {
                $turnaround_service = 1;
            }


            $roster = Roster::whereDate('from', $date)
                ->whereDate('to', $date)
                ->where('airport_id', $airport_id)
                ->first();
            // dd($request->all(),$roster);

            if ($roster) {
                $airline_ids = json_decode($roster['airline_id'], true);
                if (!in_array($airline_id, $airline_ids)) {
                    $airline_ids[] = $airline_id;
                }
                $roster->update(['airline_id' => json_encode($airline_ids), 'status' => 1]);
            } else {
                $roster = Roster::create([
                    'airport_id' => $airport_id,
                    'airline_id' => json_encode([$airline_id]),
                    'from' => $date,
                    'to' => $date,
                    'airport_license' => 1,
                    'airline_license' => 1,
                    'status' => 1,
                    'type' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            // $rosterServiceIds = RosterService::where('roster_id', $roster->id)->where('flight_id', $flight_id)->pluck('id');
            // RosterServiceClient::whereIn('roster_service_id', $rosterServiceIds)->update(['is_active' => 0]);

            if ($employee_id) {
                // $newStart = Carbon::parse($startTimeSla);
                // $newEnd   = Carbon::parse($releaseTimeSla);

                // $findAssignedRoaster = RosterServiceClient::where('employee_id', $employee_id)
                //     ->whereDate('date', $date)
                //     ->orderBy('time_in')
                //     ->get();

                // if ($findAssignedRoaster->isEmpty()) {
                //     // dd('No assigned rosters found.');
                // }else{
                // $firstIn  = Carbon::parse($findAssignedRoaster->first()->time_in);
                // $lastOut  = Carbon::parse($findAssignedRoaster->last()->time_out);

                // // Include the new service in the duration calculation
                // $earliestStart = $newStart < $firstIn ? $newStart : $firstIn;
                // $latestEnd     = $newEnd > $lastOut ? $newEnd : $lastOut;

                // $totalDuration = $earliestStart->diffInMinutes($latestEnd);

                // if ($totalDuration > 600) {
                //     return response()->json([
                //         'success' => false,
                //         'message' => 'Roster exceeding 10 hours. Assignment not allowed.'
                //     ], 500);
                // }

                // // Existing relation check (optional)
                // if ($newEnd <= $firstIn) {
                //     $relation = 'Starts before existing assigned time'; // Early
                // } elseif ($newStart >= $lastOut) {
                //     $relation = 'Starts after existing assigned time';  // Latest
                // } elseif (
                //     ($newStart < $lastOut && $newEnd > $firstIn)
                // ) {
                //     $relation = 'Overlapping with existing time';
                // } else {
                //     $relation = 'Unrelated'; // Shouldn't happen in most cases
                // }

                // // dd([
                // //     'new_start'       => $newStart->toDateTimeString(),
                // //     'new_end'         => $newEnd->toDateTimeString(),
                // //     'first_time_in'   => $firstIn->toDateTimeString(),
                // //     'last_time_out'   => $lastOut->toDateTimeString(),
                // //     'total_minutes'   => $totalDuration,
                // //     'total_hours'     => round($totalDuration / 60, 2),
                // //     'relation'        => $relation
                // // ]);
                // }
                $rosterService = RosterService::updateOrCreate(
                    ['roster_id' => $roster->id, 'flight_id' => $flight_id, 'service_id' => $service_id],
                    [
                        'roster_id' => $roster->id,
                        'flight_id' => $flight_id,
                        'service_id' => $service_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

                $formattedDate = Carbon::parse($startTimeSla)->format('Y-m-d');

                $sla_time_in = Carbon::parse($startTimeSla)->format('Y-m-d H:i');
                $sla_time_out = Carbon::parse($releaseTimeSla)->format('Y-m-d H:i');

                RosterServiceClient::create([
                    'roster_id' => $roster->id,
                    'roster_service_id' => $rosterService->id,
                    'employee_id' => $employee_id,
                    'airline_id' => $airline_id,
                    'flight_id' => $flight_id,
                    'airport_id' => $airport_id,
                    'department_id' => $employeeData->department_id,
                    'roster_type_id' => 1,
                    'sla_id' => $service_id,
                    'is_active' => 1,
                    'date' => $formattedDate,
                    'dep_service' => $departure_service ?? 0,
                    'arr_service' => $arrival_service ?? 0,
                    'turn_around_service' => $turnaround_service ?? 0,
                    'last_modified_by_id' => Auth::user()->id,
                    'user_ip' => request()->ip(),
                    'sla_time_in' => $sla_time_in,
                    'sla_time_out' => $sla_time_out,
                    'time_in' => $sla_time_in,
                    'time_out' => $sla_time_out,
                    'user_id' => Auth::user()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            if ($rosterClientId) {
                $this->removeEmployeeService(app(Request::class), $rosterClientId);
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Roster created. ']);
            // } else {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'Service Doesnot Match ',
            //     ], 500);
            //     return response()->json(['success' => true, 'message' => 'Roster created. ']);
            // }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the roster: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function staffSequencePublishData(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'airport_id' => 'required|integer',
                'date' => 'required|date',
            ]);
            $airport_id = $request->get('airport_id');
            $startDate = Carbon::parse($request->date);
            $endDate = Carbon::parse($request->endDate);
            $datesArray = $startDate->daysUntil($endDate)->toArray();

            foreach ($datesArray as $item) {
                $date = $item;
                $removeData = StaffSequence::where('airport_id', $airport_id)
                    ->where('date', $date)
                    ->where('employee_id', '!=', null)
                    ->select('flight_id')
                    ->groupBy('flight_id')
                    ->get();
                $roster = Roster::whereDate('from', $date)
                    ->whereDate('to', $date)
                    ->where('airport_id', $airport_id)
                    ->first();
                // foreach ($removeData as $key => $remove) {
                //     $remove_flight_id = $remove->flight_id;

                //     if ($roster) {
                //         $rosterServiceIds = RosterService::where('roster_id', $roster->id)->whereIn('flight_id', [$remove_flight_id, -1])->pluck('id');
                //         RosterServiceClient::whereIn('roster_service_id', $rosterServiceIds)->update(['is_active' => 0]);
                //     }
                // }
                RosterServiceClient::whereDate('date', $date)
                    ->where('airport_id', $airport_id)
                    ->where(function ($query) {
                        $query->where('roster_type_id', 1)
                            ->orWhere(function ($q) {
                                $q->where('roster_type_id', 2)
                                    ->where('shift_type', 1);
                            });
                    })
                    ->update(['is_active' => 0]);


                // $staffSequences = StaffSequence::where('airport_id', $airport_id)
                //     ->where('date', $date)
                //     ->where('employee_id', '!=', null)
                //     ->whereNotIn('row', [300, 499,495,494,493,492,491,497,496,498]) // Exclude special rows
                //     ->get();
                $staffSequences = StaffSequence::where('airport_id', $airport_id)
                    ->whereDate('date', $date)
                    ->whereNotIn('row', [498])
                    ->get();

                $staffPlanningevents = StaffPlanningEvent::select(
                    'staff_planning_events.id as event_id',
                    'staff_planning_events.row',
                    'staff_planning_events.airport_id',
                    'staff_planning_events.date',
                    'staff_planning_events.abbr',
                    'staff_planning_events.type',
                    'staff_planning_events.sla_time_in',
                    'staff_planning_events.sla_time_out',
                    DB::raw('(
                    SELECT employee_id 
                    FROM staff_sequences 
                    WHERE staff_sequences.row = staff_planning_events.row
                      AND staff_sequences.airport_id = staff_planning_events.airport_id
                      AND DATE(staff_sequences.date) = DATE(staff_planning_events.date)
                      AND staff_sequences.employee_id IS NOT NULL
                    LIMIT 1
                ) as employee_id')
                )
                    ->where('staff_planning_events.airport_id', $airport_id)
                    ->whereDate('staff_planning_events.date', $date)
                    ->get();

                $roster_services = $staffSequences->concat($staffPlanningevents)->sortBy('row')->values();
                if ($roster) {
                    RosterServiceEvent::where('roster_id', $roster->id)->delete();
                }
                foreach ($roster_services as $key => $staffSequence) {
                    $airline_id         = $staffSequence->airline_id;
                    $flight_id          = $staffSequence->flight_id;
                    $employee_id        = $staffSequence->employee_id;
                    $service_id         = $staffSequence->sla_id;
                    $departure_service  = $staffSequence->dep_service;
                    $arrival_service    = $staffSequence->arr_service;
                    $row                = $staffSequence->row;
                    $turnaround_service = $staffSequence->turn_around_service;
                    $start              = $staffSequence->sla_time_in;
                    $end                = carbon::parse($staffSequence->sla_time_out);
                    $startTimeSla       = $staffSequence->sla_time_in;
                    $releaseTimeSla     = carbon::parse($staffSequence->sla_time_out);
                    $type               = $staffSequence->type;
                    $abbr               = $staffSequence->abbr;
                    // if($staffSequence->type){
                    //     dd($staffSequence);
                    // }

                    // $roster = Roster::whereDate('from', $date)
                    //                 ->whereDate('to', $date)
                    //                 ->where('airport_id', $airport_id)
                    //                 ->first();
                    if (!$staffSequence->is_info) {

                        if ($roster) {
                            $airline_ids = json_decode($roster['airline_id'], true);
                            if (!in_array($airline_id, $airline_ids)) {
                                $airline_ids[] = $airline_id;
                            }
                            $roster->update(['airline_id' => json_encode($airline_ids), 'status' => 1]);
                        } else {
                            $roster = Roster::create([
                                'airport_id' => $airport_id,
                                'airline_id' => json_encode([$airline_id]),
                                'from' => $date,
                                'to' => $date,
                                'airport_license' => 1,
                                'airline_license' => 1,
                                'status' => 1,
                                'type' => !$staffSequence->shift_type ? 1 : 2,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }

                        // $rosterServiceIds = RosterService::where('roster_id', $roster->id)->where('flight_id', $flight_id)->pluck('id');
                        // RosterServiceClient::whereIn('roster_service_id', $rosterServiceIds)->update(['is_active' => 0]);

                        if ($employee_id && is_null($type)) {

                            $rosterService = RosterService::updateOrCreate(
                                ['roster_id' => $roster->id, 'flight_id' => $flight_id ?? -1, 'service_id' => $service_id ?? -1],
                                [
                                    'roster_id' => $roster->id,
                                    'flight_id' => $flight_id ?? -1,
                                    'service_id' => $service_id ?? -1,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]
                            );

                            $formattedDate = Carbon::parse($startTimeSla)->format('Y-m-d');

                            $sla_time_in = Carbon::parse($startTimeSla)->format('Y-m-d H:i');
                            $sla_time_out = Carbon::parse($releaseTimeSla)->format('Y-m-d H:i');
                            if ($staffSequence->is_break) {
                                $break = 1;
                            } else {
                                $break = 0;
                            }
                            if ($staffSequence->is_travel) {
                                $travel = 1;
                                $terminal_name = $staffSequence->terminal_name;
                            } else {
                                $travel = 0;
                                $terminal_name = null;
                            }
                            if ($staffSequence->is_training) {
                                $training = 1;
                            } else {
                                $training = 0;
                            }
                            if ($staffSequence->shift_type) {
                                $shift_type = 1;
                            } else {
                                $shift_type = 0;
                            }
                            RosterServiceClient::create([
                                'roster_id'         => $roster->id,
                                'roster_service_id' => $rosterService->id,
                                'employee_id'       => $employee_id,
                                'terminal_name'     => $terminal_name,
                                'airline_id'        => $airline_id,
                                'flight_id'         => $flight_id ?? 0,
                                'airport_id'        => $airport_id,
                                'roster_type_id'    => !$staffSequence->shift_type ? 1 : 2,
                                'sla_id'            => $service_id ?? 0,
                                'is_active'         => 1,
                                'shift_type'        => $shift_type,
                                'is_break'          => $break,
                                'is_travel'         => $travel,
                                'is_training'       => $training,
                                'date'              => $formattedDate,
                                'time_in'           => $start ?? Null,
                                'time_out'          => $end ?? Null,
                                'actual_time_in'    => $start_time_act ?? Null,
                                'actual_time_out'   => $release_time_act ?? Null,
                                'dep_service'       => $departure_service ?? 0,
                                'arr_service'       => $arrival_service ?? 0,
                                'turn_around_service' => $turnaround_service ?? 0,
                                'last_modified_by_id' => Auth::user()->id,
                                'user_ip'           => request()->ip(),
                                'sla_time_in'       => $sla_time_in,
                                'sla_time_out'      => $sla_time_out,
                                'user_id'           => Auth::user()->id,
                                'created_at'        => now(),
                                'updated_at'        => now(),
                            ]);
                        } else {
                            $formattedDate = Carbon::parse($startTimeSla)->format('Y-m-d');

                            $sla_time_in = Carbon::parse($startTimeSla)->format('Y-m-d H:i');
                            $sla_time_out = Carbon::parse($releaseTimeSla)->format('Y-m-d H:i');

                            RosterServiceEvent::create([
                                'roster_id'         => $roster->id,
                                'roster_service_id' => null,
                                'employee_id'       => $employee_id,
                                // 'row'               => $row,
                                'abbr'              => $abbr,
                                'type'              => $type,
                                // 'airport_id'        => $airport_id,
                                'date'              => $formattedDate,
                                'time_in'           => $start ?? Null,
                                'time_out'          => $end ?? Null,
                                'sla_time_in'       => $sla_time_in,
                                'sla_time_out'      => $sla_time_out,
                                'created_at'        => now(),
                                'updated_at'        => now(),
                            ]);
                        }
                    }
                    $staffSequence->update(['is_published' => true]);
                }
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Roster created. ']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the roster: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function removeEmployeeService(Request $request, $id = null)
    {
        $rosterClientId = $id ?? $request->id;
        DB::beginTransaction();
        try {
            RosterServiceClient::where('id', $rosterClientId)->update(['is_active' => 0]);
            DB::commit();
            return response()->json(['success' => true, 'message' => ' successfully. ']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the roster: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function assignServiceEmployee(Request $request)
    {
        DB::beginTransaction();
        try {
            $validatedData = $request->validate([
                'airport_id' => 'required|integer',
                'date' => 'required|date',
                'services' => 'required|array',
            ]);
            $date = Carbon::createFromFormat('d-M-Y', $request->date)->format('Y-m-d');
            $airport_id = $request->airport_id;
            $services = $request->services;
            $serviceTimes = $request->serviceTimes;
            $roster = Roster::whereDate('from', $date)
                ->whereDate('to', $date)
                ->where('airport_id', $airport_id)
                ->first();
            if (!$roster) {
                $roster = Roster::create([
                    'airport_id' => $airport_id,
                    'from' => $date,
                    'to' => $date,
                    'airport_license' => 1,
                    'airline_license' => 1,
                    'status' => 1,
                    'type' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            foreach ($services as $key => $service) {

                $employee_id = $service['employee_id'];
                $department_id = $service['department_id'];
                $service_id = $service['service_id'];
                $departure_service = $service['departure_service'];
                $arrival_service = $service['arrival_service'];
                $turnaround_service = $service['turnaround_service'];
                $dep_report_time = $service['dep_report_time'];
                $dep_release_time = $service['dep_release_time'];
                $airline_id = $service['airline_id'];
                $flight_id = $service['flight_id'];
                $scheduled_arrival_time = $service['scheduled_arrival_time'];
                $scheduled_departure_time = $service['scheduled_departure_time'];
                $arr_report_time = $service['arr_report_time'];
                $arr_release_time = $service['arr_release_time'];
                $arr_report_type = $service['arr_report_type'];
                $arr_release_type = $service['arr_release_type'];
                $dep_report_type = $service['dep_report_type'];
                $dep_release_type = $service['dep_release_type'];
                $ischecked = $service['ischecked'];


                $startTimeSla = $serviceTimes[$key]['startTimeSla'];
                $releaseTimeSla = $serviceTimes[$key]['releaseTimeSla'];
                $startTimePln = $serviceTimes[$key]['startTimePln'];
                $releaseTimePln = $serviceTimes[$key]['releaseTimePln'];
                $startTimeAct = $serviceTimes[$key]['startTimeAct'];
                $releaseTimeAct = $serviceTimes[$key]['releaseTimeAct'];

                $airline_ids = json_decode($roster['airline_id'] ?? json_encode([]), true);
                if (!in_array($airline_id, $airline_ids)) {
                    $airline_ids[] = $airline_id;
                }
                $roster->update(['airline_id' => json_encode($airline_ids), 'status' => 1]);

                if ($employee_id && $ischecked == 1) {
                    $rosterService = RosterService::updateOrCreate(
                        ['roster_id' => $roster->id, 'flight_id' => $flight_id, 'service_id' => $service_id],
                        [
                            'roster_id' => $roster->id,
                            'flight_id' => $flight_id,
                            'service_id' => $service_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );


                    $timeIn = Carbon::parse($startTimeSla);
                    $timeOut = Carbon::parse($releaseTimeSla);
                    $formattedDate = $timeIn->format('Y-m-d');

                    $sla_time_in = $timeIn->format('Y-m-d H:i');
                    $sla_time_out = $timeOut->format('Y-m-d H:i');
                    $start_time_act = null;
                    $release_time_act = null;
                    $start_time_pln = null;
                    $release_time_pln = null;

                    if ($startTimeAct) {
                        $start_time_act = Carbon::parse($startTimeAct)->format('Y-m-d H:i');
                    }
                    if ($releaseTimeAct) {
                        $release_time_act = Carbon::parse($releaseTimeAct)->format('Y-m-d H:i');
                    }
                    if ($startTimePln) {
                        $start_time_pln = Carbon::parse($startTimePln)->format('Y-m-d H:i');
                    }
                    if ($releaseTimePln) {
                        $release_time_pln = Carbon::parse($releaseTimePln)->format('Y-m-d H:i');
                    }

                    RosterServiceClient::create([
                        'roster_id' => $roster->id,
                        'roster_service_id' => $rosterService->id,
                        'employee_id' => $employee_id,
                        'department_id' => $department_id,
                        'airline_id' => $airline_id,
                        'flight_id' => $flight_id,
                        'airport_id' => $airport_id,
                        'roster_type_id' => 1,
                        'sla_id' => $service_id,
                        'is_active' => 1,
                        'date' => $formattedDate,
                        'time_in' => $start_time_pln ?? Null,
                        'time_out' => $release_time_pln ?? Null,
                        'actual_time_in' => $start_time_act ?? Null,
                        'actual_time_out' => $release_time_act ?? Null,
                        'dep_service' => $departure_service ?? 0,
                        'arr_service' => $arrival_service ?? 0,
                        'turn_around_service' => $turnaround_service ?? 0,
                        'last_modified_by_id' => Auth::user()->id,
                        'user_ip' => request()->ip(),
                        'sla_time_in' => $sla_time_in,
                        'sla_time_out' => $sla_time_out,
                        'user_id' => Auth::user()->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Roster created. ']);
        } catch (\Exception $e) {
            DB::rollBack();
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
    public function getEmployeesByAirport(Request $request)
    {
        $employees = Employee::where('deleted_at', null)->with([
            'user' => function ($query) {
                $query->select('id', 'name', 'airport_id')
                    ->with(['airport' => function ($airportQuery) {
                        $airportQuery->select('id', 'iata_code');
                    }]);
            }
        ])
            ->select('id', 'first_name', 'last_name', 'airport_id', 'user_id')
            ->whereHas('user', function ($query) use ($request) {
                $query->where('airport_id', $request->airport_id);
            })
            ->get();

        return response()->json(['employees' => $employees]);
    }

    public function getFlightNumber(Request $request)
    {
        $flights = Flight::select('id', 'flight_info', 'airline_id', 'departure_airport_id', 'arrival_airport_id')
            ->where('airline_id', $request->airline_id)
            ->when($request->filled('airport_id'), function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('departure_airport_id', $request->airport_id)
                        ->orWhere('arrival_airport_id', $request->airport_id);
                });
            })
            ->with(['airline', 'departureAirport', 'arrivalAirport'])
            ->orderBy('flight_info')
            ->get()
            ->unique('flight_info')
            ->values();


        return response()->json(['flights' => $flights]);
    }
    // public function getEmployeesByAirport(Request $request)
    // {
    //     $employees = Employee::with([
    //         'user' => function ($query) {
    //             $query->select('id', 'name', 'airport_id')
    //                 ->with(['airport' => function ($airportQuery) {
    //                     $airportQuery->select('id', 'iata_code');
    //                 }]);
    //         }
    //     ])
    //     ->select('id', 'first_name', 'last_name', 'airport_id', 'user_id')
    //     ->whereHas('user', function ($query) use ($request) {
    //         $query->where('airport_id', $request->airport_id);
    //     })
    //     ->get()
    //     ->map(function ($employee) {
    //         return [
    //             'id' => $employee->id,
    //             'first_name' => $employee->first_name,
    //             'last_name' => $employee->last_name,
    //             'airport_id' => $employee->airport_id,
    //             'user_id' => $employee->user_id,   // <-- Add this line
    //             'user' => [
    //                 'id' => $employee->user->id ?? null,
    //                 'name' => $employee->user->name ?? null,
    //                 'airport_id' => $employee->user->airport_id ?? null,
    //                 'airport' => [
    //                     'id' => $employee->user->airport->id ?? null,
    //                     'iata_code' => $employee->user->airport->iata_code ?? null,
    //                 ]
    //             ],
    //         ];
    //     });

    //     return response()->json(['employees' => $employees]);
    // }
    public function store(Request $request)
    {
        // dd($request->all());

        // $validatedData = $request->validate([
        //     'employee_id.*' => 'required',
        //     'condition_id.*' => 'required|integer',
        //     'airline_id.*' => 'nullable',
        //     'dates' => 'required',
        //     //'shift_id.*' => 'required',
        //     'time_in.*' => 'required|date_format:H:i',
        //     'time_out.*' => 'required|date_format:H:i',
        //     'remarks.*' => 'nullable',
        //     'sla_id.*' => 'nullable|string',
        //     'airport_id' => 'required|integer',
        // ]);
        // dd($request->all());

        // Custom message agar dono fields missing hain
        $messages = [
            'condition_id.*.required_without' => 'Either Condition  or SLA  is required',
            'sla_id.*.required_without' => 'Either Condition  or SLA  is required',
        ];

        $validator = Validator::make($request->all(), [
            'employee_id.*' => 'required',
            'condition_id.*' => 'required_without:sla_id.*|nullable',
            'airline_id.*' => 'nullable',
            'dates' => 'required',
            'time_in.*' => 'required|date_format:H:i',
            'time_out.*' => 'required|date_format:H:i',
            'remarks.*' => 'nullable',
            'sla_id.*' => 'required_without:condition_id.*|nullable|string',
            'airport_id' => 'required|integer',
        ], $messages);

        $validator->after(function ($validator) use ($request) {
            foreach ($request->input('employee_id', []) as $index => $employeeId) {
                $conditionId = $request->input("condition_id.{$index}");
                $slaId = $request->input("sla_id.{$index}");

                // Convert "null" string to actual null
                $slaId = ($slaId === 'null') ? null : $slaId;

                if (empty($conditionId) && empty($slaId)) {
                    $validator->errors()->add(
                        "row_{$index}",
                        "Either Condition  or SLA  is required"
                    );
                }
            }
        });

        if ($validator->fails()) {
            $firstErrorMessage = $validator->errors()->first();
            Flasher::addError($firstErrorMessage);
            return redirect()->back();
        }

        $timeIns = [];
        $timeOuts = [];

        foreach ($request->employee_id as $index => $employeeId) {
            $dateString = $request->dates[$index];
            preg_match('/^\d{2}/', $dateString, $matches);
            $day = $matches[0];

            $parsedDate = substr($request->dates[$index], 0, 10);
            $date = Carbon::parse($parsedDate);
            $combinedDate = \Carbon\Carbon::create($date);

            $timeIn = \Carbon\Carbon::parse($combinedDate->format('Y-m-d') . ' ' . $request->time_in[$index])->format('Y-m-d');
            $timeOut = \Carbon\Carbon::parse($combinedDate->format('Y-m-d') . ' ' . $request->time_out[$index])->format('Y-m-d');

            $timeIns[] = $timeIn;
            $timeOuts[] = $timeOut;
        }
        foreach ($request->employee_id as $index => $employeeId) {
            $dateString = $request->dates[$index];
            preg_match('/^\d{2}/', $dateString, $matches);
            $day = $matches[0];

            $parsedDate = substr($request->dates[$index], 0, 10);
            $date = Carbon::parse($parsedDate);
            $combinedDate = \Carbon\Carbon::create($date);

            $timeIn = \Carbon\Carbon::parse($combinedDate->format('Y-m-d') . ' ' . $request->time_in[$index])->format('Y-m-d H:i');
            $timeOut = \Carbon\Carbon::parse($combinedDate->format('Y-m-d') . ' ' . $request->time_out[$index])->format('Y-m-d H:i');



            $airlineId = $request->airline_id[$index] === "null" ? null : $request->airline_id[$index];
            $flight_id = $request->flight_id[$index] === "null" ? null : $request->flight_id[$index];

            $roster = Roster::whereDate('from', $date)
                ->whereDate('to', $date)
                ->where('airport_id', $request->airport_id)
                ->first();
            // dd($roster);
            if ($roster) {
                $airline_ids = json_decode($roster['airline_id'], true);
                if (!in_array($airlineId, $airline_ids)) {
                    $airline_ids[] = $airlineId;
                }
                $roster->update(['airline_id' => json_encode($airline_ids), 'status' => 1]);
            } else {
                $roster = Roster::create([
                    'airport_id' => $request->airport_id,
                    'airline_id' => json_encode([$airlineId]),
                    'from' => $date,
                    'to' => $date,
                    'airport_license' => 1,
                    'airline_license' => 1,
                    'status' => 1,
                    'type' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            // // Create Roster (per employee)
            // $roster = Roster::create([
            //     'from' => $timeIn,
            //     'to' => $timeOut,
            //     'airline_id' => json_encode([$airlineId]),
            //     'type' => '2',
            //     'status' => 1,
            //     'created_at' => now(),
            //     'updated_at' => now(),
            //     'airport_id' => $request->airport_id,
            // ]);

            // Create RosterService for this Roster
            $rosterService = RosterService::updateOrCreate(
                ['roster_id' => $roster->id, 'flight_id' => '-1', 'service_id' => '-1'],
                [
                    'roster_id' => $roster->id,
                    'flight_id' => '-1',
                    'service_id' => '-1',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            // Get SLA (if any)
            $serviceId = $request->sla_id[$index] ?? null;
            $sla = Sla::where('airport_id', $request->airport_id)
                ->where('service_id', $serviceId)
                ->first();

            // Create RosterServiceClient
            $arrEmpIds = explode(",", $employeeId);
            foreach ($arrEmpIds as $empId) {
                $employee = \App\Models\Employee::find($empId);
                $userId = $employee->user_id;
                $departmentId = $employee->department_id;

                RosterServiceClient::create([
                    'employee_id' => $empId,
                    'condition_id' => $request->condition_id[$index],
                    'airline_id' => $airlineId,
                    'flight_id' => $flight_id,
                    'shift_id' => $request->shift_id[$index],
                    'time_in' => $timeIn,
                    'time_out' => $timeOut,
                    'date' => $combinedDate->format('Y-m-d'),
                    'remark' => $request->remarks[$index] ?? null,
                    'sla_id' => $sla->id ?? null,
                    'airport_id' => $request->airport_id,
                    'entry_time' => now(),
                    'user_id' => $userId,
                    'created_by' => auth()->id(),
                    'roster_type_id' => 2,
                    'is_active' => 1,
                    'updated_at' => null,
                    'updated_by' => null,
                    'roster_id' => $roster->id,
                    'roster_service_id' => $rosterService->id,
                    'department_id' => $departmentId,
                ]);
            }
        }

        // Save User Activity Here 


        $airport = Airport::find($request->airport_id);
        $airline = Airline::find($request->airline_id[0]);
        $staff = Employee::find($request->employee_id[0]);
        $condition = Condition::find($request->condition_id[0]);
        $service = Service::find($request->sla_id[0]);
        $flight = Flight::find($request->flight_id[0]);
        $shift = Shift::find($request->shift_id[0]);




        $CreatedValue = [
            ['key' => 'Airport', 'value' => $airport ? $airport->iata_code . ' | ' . $airport->icao_code  : ''],
            ['key' => 'Airline', 'value' => $airline ? $airline->iata . ' | ' . $airline->icao . ' | ' . $airline->name : ''],
            ['key' => 'Staff', 'value' => $staff ? ucwords($staff->first_name) . ' ' . ucwords($staff->last_name)  : ''],
            ['key' => 'Condition', 'value' => $condition ? ucwords($condition->name) : ''],
            ['key' => 'Service', 'value' => $service ? $service->abbr : ''],
            ['key' => 'Remark', 'value' => $request->remarks[0] ? $request->remarks[0] : ''],
            ['key' => 'Flight', 'value' => $flight ?  $flight->flight_info : ''],
            ['key' => 'Dates', 'value' => implode(' | ', $request->dates)],
            ['key' => 'Shift', 'value' => $shift ? ucwords($shift->shift_name)  : ''],
            ['key' => 'Time In', 'value' => $request->time_in[0] ?? ''],
            ['key' => 'Time Out', 'value' => $request->time_out[0] ?? ''],
        ];

        $module = Module::where('name', 'Office Dutie Create')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' => $condition ? $condition->name : '',
                'staffId' => $staff->id,
            ]
        );


        return redirect()->back()->with('success', 'Office Duties Added');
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

    public function getOffDays(Request $request)
    {
        $employeeId = $request->input('employee_id');

        $offDays = DB::table('employee_off_days')
            ->where('employee_id', $employeeId)
            ->pluck('off_days');

        $offDaysArray = [];
        foreach ($offDays as $offDay) {
            $offDaysArray = array_merge($offDaysArray, json_decode($offDay));
        }

        // Fetch leave days from the hrm_leaves table
        $leaveDays = DB::table('hrm_leaves')
            ->where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->select('start_date', 'end_date')
            ->get();

        // Convert leave periods to individual leave days
        $leaveDaysArray = [];
        // foreach ($leaveDays as $leave) {
        //     $start = new \DateTime($leave->start_date);
        //     $end = new \DateTime($leave->end_date);

        //     while ($start <= $end) {
        //         $leaveDaysArray[] = $start->format('Y-m-d');
        //         $start->modify('+1 day');
        //     }
        // }
        foreach ($leaveDays as $leave) {
            $start = new \DateTime($leave->start_date);
            $start->setTime(0, 0); // Ensures midnight time

            $end = new \DateTime($leave->end_date);

            while ($start <= $end) {
                $leaveDaysArray[] = $start->format('Y-m-d');
                $start->modify('+1 day');
            }
        }


        // Fetch unavailable times from hrm_employee_not_availability table (using 'days' instead of 'day_of_week')
        $notAvailableTimes = DB::table('hrm_employee_not_availability')
            ->where('employee_id', $employeeId)
            ->select('days', 'from', 'to')
            ->get();

        $notAvailableArray = [];
        foreach ($notAvailableTimes as $time) {
            $notAvailableArray[$time->days][] = [
                'start' => $time->from,
                'end' => $time->to
            ];
        }
        return response()->json([
            'off_days' => $offDaysArray,
            'leave_days' => $leaveDaysArray,
            'not_available_times' => $notAvailableArray,
        ]);
    }

    public function fetchAvailableEmployees(Request $request)
    {
        // dd($request->all());
        $flightId = $request->input('flight_id');
        $serviceId = $request->input('service_id');
        $flight = Flight::find($flightId);
        // $service = Service::find($serviceId);
        // Fetch employees related to the flight and service
        $employees = User::where('airport_id', $request->airport_id)
            ->select('id', 'name') // Select only 'id' and 'name' columns
            ->get();

        // dd($employeeDetails);


        $serviceName = DB::table('airline_sla_services')->where('id', $request->service_id)->first();

        $airlineId = DB::table('services')->where('abbr', $serviceName->abbr)->first();

        // dd($airlineId->id);
        $servicesGroupedByUser = DB::table('staff_airline_slas')
            ->where('airport_id', $request->airport_id)
            ->where('service_id', $airlineId->id)
            ->whereIn('airline_id', $request->airline_ids)
            ->get()
            // ->select('service_id')
            // ->groupBy('service_id')
            ->pluck('staff_id')
            ->toArray();
        // dd($employeeDetails);
        // dd($servicesGroupedByUser);

        $employeeDetails = Employee::whereIn('user_id', $servicesGroupedByUser)
            ->orderBy('first_name', 'asc')
            ->get()
            // ->take(1)
            ->keyBy('user_id');
        // dd(count($employeeDetails));
        $availableEmployees = [];
        foreach ($employeeDetails as $employee) {
            // dd($employee, $servicesGroupedByUser);
            //   if (in_array($employee->user_id, $servicesGroupedByUser)) {

            $flightDateTime = Carbon::parse($flight->flight_datetime);
            // $emp = \DB::table('hrm_employees')->where('user_id', $employee->id)->first();
            $empDetails = [
                'id' => $employee->id,
                'user_id' => $employee->user_id,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'onLeave' => $employee->isOnLeaveDuring($flightDateTime, $employee),  // Your logic to check leave
                'hasOffDay' => $employee->hasOffDayOn($flightDateTime, $employee),    // Your logic to check off days
                'notAvailable' => $employee->hasNotAvailable($flightDateTime, $employee),
                'notAvailableDate' => $employee->hasNotAvailableDate($flightDateTime, $employee)

            ];

            $availableEmployees[] = $empDetails;
            //   }

        }
        return response()->json([
            'success' => true,
            'employees' => $availableEmployees
        ]);
    }

    public function RosterLoadAndPublish(Request $request)
    {

        $rosterdata = RosterService::with('roster')->get();

        $module = Module::where('name', 'Load And Publish')->first();
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        // Check if a key is provided in the request
        if ($request->has('key')) {
            try {
                // Decrypt the key to get the original ID
                $decryptedId = decrypt($request->query('key'));

                // Find the selected roster
                $selectedRoster = Roster::find($decryptedId);

                // Get necessary data
                $airports = DB::table('airports')->where('handling_airport', 1)->get();
                $airlines = DB::table('airline')->get();
                $draftPublishedAirline = Roster::where('airline_id', '!=', -1)->get();

                // Staff roster
                $rosters = RosterServiceClient::with(['roster', 'employee'])->get();
                $groupedRosters = $rosters->where('roster_id', $decryptedId)->groupBy('employee_id');

                // Flight roster
                $groupedFlightRosters = RosterService::with(['roster', 'service', 'rosterServiceEmployees'])
                    ->where('roster_id', $decryptedId)
                    ->get();

                // Pass all necessary data to the view
                return view('pages.apps.hr-module.roster-load-and-publish.index', compact(
                    'airports',
                    'airlines',
                    'rosters',
                    'groupedRosters',
                    'groupedFlightRosters',
                    'draftPublishedAirline',
                    'selectedRoster'
                ));
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                // Handle error if decryption fails
                abort(404, 'Invalid key.');
            }
        }

        // If no key is provided, show the initial view with roster list
        $airports = DB::table('airports')->whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->get();

        // Get roster data with airport information and creator details
        $rostersQuery = Roster::where('airline_id', '!=', -1)
            ->with(['createdBy', 'publishedBy', 'airport']);

        // Apply filters
        if ($request->filled('airport_id')) {
            $rostersQuery->where('airport_id', $request->airport_id);
        }

        if ($request->filled('from_date')) {
            $rostersQuery->where('from', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $rostersQuery->where('to', '<=', $request->to_date);
        }

        if ($request->filled('status') && in_array($request->status, ['0', '1'])) {
            $rostersQuery->where('status', $request->status);
        }

        // Order by created date descending
        $rostersQuery->orderBy('created_at', 'desc');

        // Paginate the results
        $rosters = $rostersQuery->paginate(10);

        // Format data for the table
        $formattedRosters = collect();
        foreach ($rosters as $roster) {
            $airport = $roster->airport;

            // Format dates
            $fromDate = \Carbon\Carbon::parse($roster->from)->format('Y-m-d');
            $toDate = \Carbon\Carbon::parse($roster->to)->format('Y-m-d');
            $createdDate = \Carbon\Carbon::parse($roster->created_at)->format('Y-m-d');
            $publishedDate = $roster->published_on ? \Carbon\Carbon::parse($roster->published_on)->format('Y-m-d') : null;

            // Creator and publisher names
            $createdByName = $roster->createdBy ? $roster->createdBy->name : 'N/A';
            $publishedByName = $roster->publishedBy ? $roster->publishedBy->name : '';

            // Encrypt ID for secure URLs
            $encryptedId = encrypt($roster->id);

            $formattedRosters->push([
                'id' => $roster->id,
                'encrypted_id' => $encryptedId,
                'roster_id' => $roster->roster_id ?? $roster->id,
                'airport_code' => $airport ? $airport->iata_code : 'N/A',
                'from' => $fromDate,
                'to' => $toDate,
                'created_by' => $createdByName,
                'created_date' => $createdDate,
                'published_by' => $publishedByName,
                'published_date' => $publishedDate,
                'status' => $roster->status // 0 for draft, 1 for published
            ]);
        }

        // Create a custom paginator to maintain pagination with the formatted data
        $formattedRosters = new \Illuminate\Pagination\LengthAwarePaginator(
            $formattedRosters,
            $rosters->total(),
            $rosters->perPage(),
            $rosters->currentPage(),
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
        );

        $draftPublishedAirline = Roster::where('airline_id', '!=', -1)->get();

        return view('pages.apps.hr-module.roster-load-and-publish.index', compact(
            'airports',
            'draftPublishedAirline',
            'rosterdata',
            'formattedRosters'
        ));
    }

    /**
     * Delete a roster record and its associated data
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deleteRoster(Request $request)
    {
        try {
            $decryptedId = decrypt($request->input('key'));

            // Begin transaction
            \Illuminate\Support\Facades\DB::beginTransaction();

            // First delete related records from roster_service_employee
            $rosterServiceIds = RosterService::where('roster_id', $decryptedId)->pluck('id')->toArray();
            if (!empty($rosterServiceIds)) {
                RosterServiceClient::whereIn('roster_service_id', $rosterServiceIds)->delete();
            }

            // Delete roster services
            RosterService::where('roster_id', $decryptedId)->delete();

            // Finally delete the roster
            $roster = Roster::findOrFail($decryptedId);
            $roster->delete();

            // Commit transaction
            \Illuminate\Support\Facades\DB::commit();
            Flasher::addSuccess('Roster deleted');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
            return response()->json(['success' => true, 'message' => $response]);
        } catch (\Exception $e) {
            // Rollback in case of error
            \Illuminate\Support\Facades\DB::rollBack();

            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Process DataTables ajax request for roster data
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function indexData(Request $request)
    {
        $rostersQuery = Roster::where('airline_id', '!=', -1)
            ->with(['createdBy', 'publishedBy', 'airport']);

        // Apply filters
        if ($request->filled('airport_id')) {
            $rostersQuery->where('airport_id', $request->airport_id);
        }

        if ($request->filled('from_date')) {
            $rostersQuery->where('from', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $rostersQuery->where('to', '<=', $request->to_date);
        }

        if ($request->filled('status') && in_array($request->status, ['0', '1'])) {
            $rostersQuery->where('status', $request->status);
        }

        return DataTables::of($rostersQuery)
            ->addIndexColumn()
            ->addColumn('roster_id', function ($roster) {
                return $roster->roster_id ?? $roster->id;
            })
            ->addColumn('airport_code', function ($roster) {
                return $roster->airport ? $roster->airport->iata_code : 'N/A';
            })
            ->addColumn('from', function ($roster) {
                return \Carbon\Carbon::parse($roster->from)->format('Y-m-d');
            })
            ->addColumn('to', function ($roster) {
                return \Carbon\Carbon::parse($roster->to)->format('Y-m-d');
            })
            ->addColumn('created_by', function ($roster) {
                return $roster->createdBy ? $roster->createdBy->name : 'N/A';
            })
            ->addColumn('created_date', function ($roster) {
                return \Carbon\Carbon::parse($roster->created_at)->format('Y-m-d');
            })
            ->addColumn('published_by', function ($roster) {
                return $roster->publishedBy ? $roster->publishedBy->name : '';
            })
            ->addColumn('published_date', function ($roster) {
                return $roster->published_on ? \Carbon\Carbon::parse($roster->published_on)->format('Y-m-d') : '';
            })
            ->addColumn('status_display', function ($roster) {
                return $roster->status == 0 ?
                    '<span class="badge bg-warning">Draft</span>' :
                    '<span class="badge bg-success">Published</span>';
            })
            ->addColumn('action', function ($roster) {
                $encryptedId = encrypt($roster->id);
                $viewUrl = url('roster-load-and-publish?key=' . $encryptedId);

                $buttons = '<div class="d-flex">';
                $buttons .= '<a href="' . $viewUrl . '" class="btn btn-sm btn-primary me-2"><i class="ti ti-eye"></i></a>';

                if ($roster->status == 0) {
                    $buttons .= '<button class="btn btn-sm btn-success me-2 publish-btn" data-id="' . $encryptedId . '"><i class="ti ti-send"></i></button>';
                }

                $buttons .= '<button class="btn btn-sm btn-danger delete-btn" data-id="' . $encryptedId . '"><i class="ti ti-trash"></i></button>';
                $buttons .= '</div>';

                return $buttons;
            })
            ->rawColumns(['status_display', 'action'])
            ->make(true);
    }
}
