<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\Admin\Service;
use App\Models\AirportTerminal;
use App\Models\Department;
use App\Models\HRM\Shift;
use App\Models\RosterSetting;
use App\Models\ServiceGracePeriod;
use App\Models\ServiceReleasePeriod;
use App\Models\TerminalDistance;
use App\Services\EmployeePermissionService;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RosterSettingController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index()
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $handling_airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->orderBy('iata_code', 'asc')->get();
        $services = Service::orderBy('abbr', 'asc')->get();
        $shifts = Shift::orderBy('shift_name', 'asc')->get();
        $departments = Department::orderBy('name', 'asc')->get();
        return view('pages.apps.hr-module.RosterSetting.index', compact('services', 'handling_airports', 'departments','shifts'));
    }

    public function fetch(Request $request)
    {

        $airportTerminals = AirportTerminal::whereIn('airport_id', [$request->airport_id])->pluck('terminal_name')->toArray();
        $airportTerminalData = TerminalDistance::whereIn('airport_id', [$request->airport_id])->get();
        $setting = RosterSetting::where('airport_id', $request->airport_id)->first();

        return response()->json([
            'setting' => $setting,
            'airportTerminals' => $airportTerminals,
            'airportTerminalData' => $airportTerminalData,
        ]);
    }

    public function store(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'selected_handling_airports' => 'required|array',
            'allowed_gap' => 'nullable|numeric',
            'break_time' => 'nullable|numeric',
            'exclude_service_id' => 'nullable|array',
            'minimum_duty_hours' => 'nullable|numeric',
            'maximum_duty_hours' => 'nullable|numeric',
            'allowed_overlapping_minutes' => 'nullable|numeric',
            'break_type' => 'nullable',
            'group_flight' => 'nullable',
            'allowed_overlapping' => 'nullable|in:yes,no',
            'reporting_time_variance' => 'nullable|in:by_sla,all_slas,by_default',
            'reporting_time_sla' => 'required_if:reporting_time_variance,by_sla|array',
            'reporting_time_sla_time' => 'required_if:reporting_time_variance,by_sla|array',
            'reporting_time_sla.*' => ['required_if:reporting_time_variance,by_sla', function ($attribute, $value, $fail) use ($request) {
                $services = $request->reporting_time_sla;
                // Remove null/empty values before checking duplicates
                $filteredServices = array_filter($services, function ($val) {
                    return !is_null($val) && $val !== '';
                });

                $duplicates = array_diff_assoc($filteredServices, array_unique($filteredServices));

                if (!empty($duplicates)) {
                    $fail('Each service can only be selected once for SLA reporting time.');
                }
            }],
            'reporting_time_sla_time.*' => 'required_if:reporting_time_variance,by_sla',
            'reporting_start_of_duty' => 'required_if:reporting_time_variance,all_slas',

            'release_time_variance' => 'nullable|in:by_sla,all_slas,by_default',
            'release_time_sla' => 'required_if:release_time_variance,by_sla|array',
            'release_time_sla_time' => 'required_if:release_time_variance,by_sla|array',
            'release_time_sla.*' => ['required_if:release_time_variance,by_sla', function ($attribute, $value, $fail) use ($request) {
                $services = $request->release_time_sla;
                // Remove null/empty values before checking duplicates
                $filteredServices = array_filter($services, function ($val) {
                    return !is_null($val) && $val !== '';
                });

                $duplicates = array_diff_assoc($filteredServices, array_unique($filteredServices));

                if (!empty($duplicates)) {
                    $fail('Each service can only be selected once for SLA release time.');
                }
            }],
            'release_time_sla_time.*' => 'required_if:release_time_variance,by_sla',
            'release_start_of_duty' => 'required_if:release_time_variance,all_slas',
            'department_type' => 'nullable|in:by_staff,by_sla',
            'airline_type' => 'nullable|in:with_staff,without_staff',
            'mandatory_days_off' => 'nullable',
            'auto_day_off_type' => 'nullable|in:alternative,default',
            'first_week' => 'required_if:auto_day_off_type,alternative',
            'second_week' => 'required_if:auto_day_off_type,alternative',
            'default_day' => 'required_if:auto_day_off_type,default',

        ], [
            'selected_handling_airports.required' => 'Please select at least one handling airport.',
            'allowed_gap.numeric' => 'Allowed gap must be a number.',
            'break_time.numeric' => 'Break time must be a number.',
            'minimum_duty_hours.numeric' => 'Minimum duty hours must be a number.',
            'maximum_duty_hours.numeric' => 'Maximum duty hours must be a number.',
            'allowed_overlapping_minutes.numeric' => 'Allowed overlapping minutes must be a number.',
            'allowed_overlapping.in' => 'Allowed overlapping must be either "yes" or "no".',
            'reporting_time_variance.in' => 'Reporting time variance must be either "start of SLA" or "start of duty".',
            'reporting_time_sla.required_if' => 'Please select at least one service for SLA reporting time.',
            'reporting_time_sla_time.required_if' => 'Please provide SLA reporting times for the selected services.',
            'reporting_time_sla_time.*.required_if' => 'Please provide SLA reporting time for service :position.',
            'reporting_start_of_duty.required_if' => 'Please provide the reporting start of duty time.',
            'reporting_time_sla.required_if' => 'Please select at least one service for SLA reporting time.',
            'reporting_time_sla.*.required_if' => 'The service selection is required when reporting time variance is start of SLA.',
            'reporting_time_sla_time.required_if' => 'Please provide SLA reporting times for the selected services.',
            'reporting_time_sla_time.*.required_if' => 'The reporting time is required when reporting time variance is start of SLA.',

            'release_time_variance.in' => 'Release time variance must be either "start of SLA" or "start of duty".',
            'release_time_sla.required_if' => 'Please select at least one service for SLA release time.',
            'release_time_sla_time.required_if' => 'Please provide SLA release times for the selected services.',
            'release_time_sla_time.*.required_if' => 'Please provide SLA release time for service :position.',
            'release_start_of_duty.required_if' => 'Please provide the release start of duty time.',
            'release_time_sla.required_if' => 'Please select at least one service for SLA release time.',
            'release_time_sla.*.required_if' => 'The service selection is required when release time variance is start of SLA.',
            'release_time_sla_time.required_if' => 'Please provide SLA release times for the selected services.',
            'release_time_sla_time.*.required_if' => 'The release time is required when release time variance is start of SLA.',
        ]);

        if (count($request->selected_handling_airports) == 1) {
            $validation->after(function ($validator) use ($request) {
                foreach ($request->terminal_from as $index => $terminalFrom) {
                    $terminalTo = $request->terminal_to[$index] ?? null;
                    $distance = $request->time[$index] ?? null;

                    if ($terminalFrom && (!$terminalTo || !$distance)) {
                        $validator->errors()->add("terminal_to.$index", 'Terminal to and time are required when terminal from is provided');
                        $validator->errors()->add("time.$index", 'Terminal to and time are required when terminal from is provided');
                    }

                    if ($terminalTo && (!$terminalFrom || !$distance)) {
                        $validator->errors()->add("terminal_from.$index", 'Terminal from and time are required when terminal to is provided');
                        $validator->errors()->add("time.$index", 'Terminal from and time are required when terminal to is provided');
                    }

                    if ($distance && (!$terminalFrom || !$terminalTo)) {
                        $validator->errors()->add("terminal_from.$index", 'Terminal from and terminal to are required when time is provided');
                        $validator->errors()->add("terminal_to.$index", 'Terminal from and terminal to are required when time is provided');
                    }
                }
            });

            $validation->after(function ($validator) use ($request) {
                $terminalFrom = $request->terminal_from ?? [];
                $terminalTo = $request->terminal_to ?? [];

                foreach ($terminalFrom as $index => $from) {
                    $to = $terminalTo[$index] ?? null;

                    if ($from && $to && $from === $to) {
                        $validator->errors()->add(
                            "terminal_from.$index",
                            "Terminal from and terminal to cannot be the same for row " . ($index + 1)
                        );
                        $validator->errors()->add(
                            "terminal_to.$index",
                            "Terminal from and terminal to cannot be the same for row " . ($index + 1)
                        );
                    }
                }
            });
        }


        if ($validation->fails()) {
            $firstErrorMessage = $validation->errors()->first();
            Flasher::addError($firstErrorMessage);
            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
                'errors' => $validation->errors(),
            ]);
        }


        $data = [
            'allowed_gap' => $request->allowed_gap,
            'break_time' => $request->break_time,
            'minimum_duty_hours' => $request->minimum_duty_hours,
            'maximum_duty_hours' => $request->maximum_duty_hours,
            'allowed_overlapping' => $request->allowed_overlapping,
            'allowed_overlapping_minutes' => $request->allowed_overlapping == 'yes' ? $request->allowed_overlapping_minutes : 0,
            'exclude_services' => $request->exclude_service_id ? json_encode($request->exclude_service_id) : null,
            'single_line_services' => $request->single_line_service_id ? json_encode($request->single_line_service_id) : null,
            'shift_department' => $request->shift_department ? json_encode($request->shift_department) : null,
            'assigned_services' => $request->assigned_service_id ?? null,
            'break_type' => $request->break_type ? $request->break_type : null,
            'min_duty_before_break' => $request->min_duty_before_break ?? 0,
            'flight_group' =>  $request->group_flight == "yes" ? true : false,
            'department_type' => $request->department_type,
            'airline_type' => $request->airline_type,
            'terminal_setting' => $request->terminal_setting == "yes" ? true : false,
            'mandatory_days_off' => $request->mandatory_days_off,
            'auto_day_off_type' => $request->auto_day_off_type ?? 'default',
        ];

        if ($request->filled('reporting_time_variance')) {
            $data['reporting_type'] = $request->reporting_time_variance;
            if ($request->input('reporting_time_variance') == 'all_slas') {
                $data['reporting_minutes'] = $request->reporting_start_of_duty;
                $data['reporting_slas'] = null;
            } else if ($request->input('reporting_time_variance') == 'by_sla') {
                $data['reporting_minutes'] = 0;
                $reportingSlasArray = [];
                if (isset($request->reporting_time_sla)) {
                    foreach ($request->reporting_time_sla as $index => $serviceId) {
                        if (!empty($serviceId) && isset($request->reporting_time_sla_time[$index])) {
                            $time = $request->reporting_time_sla_time[$index];
                            $reportingSlasArray[$serviceId] = (int)$time;
                        }
                    }
                }


                // $result ab [[34, 56], [10, 39]] hoga
                $data['reporting_slas'] = !empty($reportingSlasArray) ? json_encode($reportingSlasArray) : null;
            } else if ($request->input('reporting_time_variance') == 'by_default') {
                $data['reporting_minutes'] = 0;
                $data['reporting_slas'] = null;
            }
        }

        if ($request->filled('release_time_variance')) {
            $data['release_type'] = $request->release_time_variance;
            if ($request->input('release_time_variance') == 'all_slas') {
                $data['release_minutes'] = $request->release_start_of_duty;
                $data['release_slas'] = null;
            } else if ($request->input('release_time_variance') == 'by_sla') {
                $data['release_minutes'] = 0;
                $releaseSlasArray = [];
                if (isset($request->release_time_sla)) {
                    foreach ($request->release_time_sla as $index => $serviceId) {
                        if (!empty($serviceId) && isset($request->release_time_sla_time[$index])) {
                            $time = $request->release_time_sla_time[$index];
                            $releaseSlasArray[$serviceId] = (int)$time;
                        }
                    }
                }
                $data['release_slas'] = !empty($releaseSlasArray) ? json_encode($releaseSlasArray) : null;
            } else if ($request->input('reporting_time_variance') == 'by_default') {
                $data['release_minutes'] = 0;
                $data['release_slas'] = null;
            }
        }

        if ($request->filled('auto_day_off_type') && $request->auto_day_off_type == 'alternative') {
            $DayRecord = [$request->first_week, $request->second_week];
            $data['alternative_days'] = json_encode($DayRecord);
            $data['default_days'] = null;
        } else if ($request->filled('auto_day_off_type') && $request->auto_day_off_type == 'default') {
            $data['default_days'] = $request->default_day;
            $data['alternative_days'] = null;
        }

        foreach ($request->selected_handling_airports as $airport) {
            $RosterSetting = RosterSetting::updateOrCreate(
                ['airport_id' => $airport],
                $data
            );

            if (count($request->selected_handling_airports) == 1) {
                TerminalDistance::whereIn('airport_id', [$airport])->delete();
                if (isset($request->terminal_from) && !empty($request->terminal_from)) {
                    foreach ($request->terminal_from as $index => $terminal) {
                        if ($terminal) {
                            TerminalDistance::create([
                                'airport_id' => $airport,
                                'terminal_from' => $terminal,
                                'terminal_to' => $request->terminal_to[$index],
                                'distance' => $request->time[$index],
                            ]);
                        }
                    }
                }
            }
        }



        Flasher::addSuccess('Roster settings updated');

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
            'message' => 'Roster settings updated',
        ]);
    }
}
