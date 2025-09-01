<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\Admin\Service;
use App\Models\RosterSetting;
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
        $setting = RosterSetting::where('airport_id', $request->airport_id)->first();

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
        foreach ($request->selected_handling_airports as $airport) {
            RosterSetting::updateOrCreate(
                ['airport_id' => $airport],
                [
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
                ]
            );
        }


        Flasher::addSuccess('Roster settings updated');

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
            'message' => 'Roster settings updated',
        ]);
    }
}
