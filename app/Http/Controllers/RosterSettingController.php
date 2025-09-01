<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\Admin\Service;
use App\Models\RosterSetting;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RosterSettingController extends Controller
{
    public function index()
    {

        $handling_airports = Airport::select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->orderBy('iata_code', 'asc')->get();
        $setting = RosterSetting::first();
        $services = Service::orderBy('abbr', 'asc')->get();
        return view('pages.apps.hr-module.RosterSetting.index', compact('setting', 'services','handling_airports'));
    }

    public function store(Request $request)
    {

        $validation = Validator::make($request->all(), [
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

        $setting = RosterSetting::firstOrNew();
        $setting->allowed_gap = $request->allowed_gap;
        $setting->break_time = $request->break_time;
        $setting->minimum_duty_hours = $request->minimum_duty_hours;
        $setting->maximum_duty_hours = $request->maximum_duty_hours;
        $setting->allowed_overlapping = $request->allowed_overlapping;
        $setting->allowed_overlapping_minutes = $request->allowed_overlapping == 'yes' ? $request->allowed_overlapping_minutes : 0;
        $setting->exclude_services = $request->exclude_service_id ? json_encode($request->exclude_service_id) : null;
        $setting->single_line_services = $request->single_line_service_id ? json_encode($request->single_line_service_id) : null;
        $setting->assigned_services = $request->assigned_service_id ? $request->assigned_service_id : null;
        $setting->break_type = $request->break_type ? $request->break_type : null;
        $setting->flight_group = $request->group_flight ? true : false;
        $setting->save();

        Flasher::addSuccess('Roster settings updated');

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
            'message' => 'Roster settings updated',
        ]);
    }
}
