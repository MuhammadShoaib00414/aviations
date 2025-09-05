<?php

namespace App\Http\Controllers\Admin;

use App\Models\Module;
use App\Models\HRM\Service;
use App\Models\HRM\Employee;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Services\EmployeePermissionService;

class FlightStaffController extends Controller
{
    private EmployeePermissionService $employeePermissionService;
    public function __construct()
    {
        $this->employeePermissionService =  new EmployeePermissionService();
    }
    
    public function index(Request $request)
    {
        // Save User Page Visit Activity

        $module = Module::where('name', 'Staff Watch')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        addCssFile('datetimepicker/jquery.datetimepicker.css');
        addCssFile('assets/js/custom/staff-timeline/timeline.css');
        addCssFile('assets/js/custom/staff-timeline/timeline-theme.css');
        addCssFile('https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.css');
        addCssFile('assets/css/custom.mini.css');

        addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js');
        addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js');
        addJavascriptFile('datetimepicker/jquery.datetimepicker.full.min.js');


        addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.js');
        addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.ui.position.js');

        addJavascriptFile('https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js');

        addJavascriptFile('https://www.gstatic.com/charts/loader.js');
        addJavascriptFile('assets/js/custom/staff-timeline/timeline_variables.js');
        addJavascriptFile('assets/js/custom/staff-timeline/timeline.js');
        addJavascriptFile('assets/js/custom/staff-timeline/timeline_002.js');

        $dates = [];
        $threeDaysAgo = strtotime('-3 days');
        for ($i = 0; $i < 7; $i++) {
            $dates[] = date('d M y', strtotime("+$i days", $threeDaysAgo));
        }
        $authEmployeeId = optional(Auth::user()?->employee()?->first())->id ?? null;

        $airports = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $all_airport            = Airport::whereIn('id', $airports)->select('id', 'iata_code', 'icao_code', 'name', 'handling_airport')->orderby('name')->get();
        $departments            = DB::table('departments')->select('id', 'abbr')->where('deleted_at', null)->orderby('abbr')->get();
        // $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        
        $airports               = collect($all_airport)->filter(function ($airport) {
            return $airport->handling_airport == 1;
        });
        $airlines = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        $airlines               = Airline::query()->whereIn('id', $airlines)->select('id', 'name', 'icao', 'iata')->where('active', '=', 'Y')->orderBy('name', 'asc')->get();
        $master_aircraftTypes   = $aircraftTypes = AircraftType::select('id', 'name', 'iata_name', 'icao', 'airline_id')->orderBy('name', 'asc')->get();
        $aircrafts              = Aircraft::select('id', 'name', 'mvt_name')->orderBy('name', 'asc')->get();
        $services               = Service::orderBy('name', 'asc')->get();

        return view('pages.staff-watch.index', compact('dates', 'airlines', 'airports', 'aircrafts', 'master_aircraftTypes', 'aircraftTypes', 'all_airport', 'departments', 'services'));
    }

    public function staffSequence()
    {
        addCssFile('datetimepicker/jquery.datetimepicker.css');
        addCssFile('assets/js/custom/staff-sequence-timeline/timeline.css');
        addCssFile('assets/js/custom/staff-sequence-timeline/timeline-theme.css');
        addCssFile('https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.css');
        addCssFile('assets/css/custom.mini.css');

        addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js');
        addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js');
        addJavascriptFile('datetimepicker/jquery.datetimepicker.full.min.js');


        addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.js');
        addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.ui.position.js');

        addJavascriptFile('https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js');

        addJavascriptFile('https://www.gstatic.com/charts/loader.js');
        addJavascriptFile('assets/js/custom/staff-sequence-timeline/timeline_variables.js');
        addJavascriptFile('assets/js/custom/staff-sequence-timeline/timeline.js');
        addJavascriptFile('assets/js/custom/staff-sequence-timeline/timeline_002.js');

        $dates = [];
        $threeDaysAgo = strtotime('-3 days');
        for ($i = 0; $i < 7; $i++) {
            $dates[] = date('d M y', strtotime("+$i days", $threeDaysAgo));
        }
        $authEmployeeId = optional(Auth::user()?->employee()?->first())->id ?? null;

        $airports = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $all_airport            = Airport::whereIn('id', $airports)->select('id', 'iata_code', 'icao_code', 'name', 'handling_airport')->orderby('name')->get();
        $departments            = DB::table('departments')->select('id', 'abbr')->where('deleted_at', null)->orderby('abbr')->get();
        $airports               = collect($all_airport)->filter(function ($airport) {
            return $airport->handling_airport == 1;
        });
        $airlines = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        $airlines               = Airline::query()->whereIn('id', $airlines)->select('id', 'name', 'icao', 'iata')->where('active', '=', 'Y')->orderBy('name', 'asc')->get();
        $master_aircraftTypes   = $aircraftTypes = AircraftType::select('id', 'name', 'iata_name', 'icao', 'airline_id')->orderBy('name', 'asc')->get();
        $aircrafts              = Aircraft::select('id', 'name', 'mvt_name')->orderBy('name', 'asc')->get();

        return view('pages.staff-sequence.index', compact('dates', 'airlines', 'airports', 'aircrafts', 'master_aircraftTypes', 'aircraftTypes', 'all_airport', 'departments'));
    }

    public function staffSequenceCreate()
    {

        $all_airport            = Airport::select('id', 'iata_code', 'icao_code', 'name', 'handling_airport')->orderby('name')->get();
        $airports               = collect($all_airport)->filter(function ($airport) {
            return $airport->handling_airport == 1;
        });
        return view('pages.staff-sequence.create', compact('airports'));
    }
}
