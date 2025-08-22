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
            'minimum_duty_hours' => 'nullable|numeric',
            'maximum_duty_hours' => 'nullable|numeric',
            'allowed_overlapping_minutes' => 'nullable|numeric',
            'allowed_overlapping' => 'nullable|in:yes,no',
            'exclude_service_id' => 'nullable|array',
            'single_line_service_id' => 'nullable|array',
            'assigned_service_id' => 'nullable'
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
