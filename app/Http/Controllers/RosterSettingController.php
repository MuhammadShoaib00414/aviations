<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\Admin\Service;
use App\Models\RosterSetting;
use App\Models\ServiceGracePeriod;
use App\Models\ServiceReleasePeriod;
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
        return view('pages.apps.hr-module.RosterSetting.index', compact('services', 'handling_airports'));
    }

    public function fetch(Request $request)
    {
        $setting = RosterSetting::where('airport_id', $request->airport_id)->with(['gracePeriods', 'releasePeriods'])->first();

        return response()->json($setting);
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
            'reporting_time_variance' => 'nullable|in:start_of_sla,start_of_duty',
            'reporting_time_sla' => 'required_if:reporting_time_variance,start_of_sla|array',
            'reporting_time_sla_time' => 'required_if:reporting_time_variance,start_of_sla|array',
            'reporting_time_sla.*' => ['required_if:reporting_time_variance,start_of_sla', function ($attribute, $value, $fail) use ($request) {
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
            'reporting_time_sla_time.*' => 'required_if:reporting_time_variance,start_of_sla',
            'reporting_start_of_duty' => 'required_if:reporting_time_variance,start_of_duty',

            'release_time_variance' => 'nullable|in:start_of_sla,start_of_duty',
            'release_time_sla' => 'required_if:release_time_variance,start_of_sla|array',
            'release_time_sla_time' => 'required_if:release_time_variance,start_of_sla|array',
            'release_time_sla.*' => ['required_if:release_time_variance,start_of_sla', function ($attribute, $value, $fail) use ($request) {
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
            'release_time_sla_time.*' => 'required_if:release_time_variance,start_of_sla',
            'release_start_of_duty' => 'required_if:release_time_variance,start_of_duty',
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
            'assigned_services' => $request->assigned_service_id ?? null,
            'break_type' => $request->break_type ? $request->break_type : null,
            'flight_group' =>  $request->group_flight ? true : false,
        ];

        if ($request->filled('reporting_time_variance')) {
            $data['reporting_time_variance'] = $request->reporting_time_variance;
            if ($request->input('reporting_time_variance') == 'start_of_duty') {
                $data['start_of_duty_time'] = $request->reporting_start_of_duty;
            } else {
                $data['start_of_duty_time'] = 0;
            }
        }

        if ($request->filled('release_time_variance')) {
            $data['release_time_variance'] = $request->release_time_variance;
            if ($request->input('release_time_variance') == 'start_of_duty') {
                $data['release_start_of_duty_time'] = $request->release_start_of_duty;
            } else {
                $data['release_start_of_duty_time'] = 0;
            }
        }

        foreach ($request->selected_handling_airports as $airport) {
            $RosterSetting = RosterSetting::updateOrCreate(
                ['airport_id' => $airport],
                $data
            );


            ServiceGracePeriod::where(['roster_setting_id' => $RosterSetting->id, 'airport_id' => $airport])->delete();
            ServiceReleasePeriod::where(['roster_setting_id' => $RosterSetting->id, 'airport_id' => $airport])->delete();

            if (isset($request->reporting_time_sla)) {
                foreach ($request->reporting_time_sla as $index => $serviceId) {
                    ServiceGracePeriod::updateOrCreate([
                        'roster_setting_id' => $RosterSetting->id,
                        'airport_id' => $airport,
                        'sla_id' => $serviceId,
                    ], [
                        'sla_time' => $request->reporting_time_sla_time[$index],
                    ]);
                }
            }

            if (isset($request->release_time_sla)) {
                foreach ($request->release_time_sla as $index => $serviceId) {
                    ServiceReleasePeriod::updateOrCreate([
                        'roster_setting_id' => $RosterSetting->id,
                        'airport_id' => $airport,
                        'sla_id' => $serviceId,
                    ], [
                        'sla_time' => $request->release_time_sla_time[$index],
                    ]);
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
