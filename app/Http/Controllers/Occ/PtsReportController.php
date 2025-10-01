<?php

namespace App\Http\Controllers\Occ;

use Carbon\Carbon;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\FlightNumber;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Support\Facades\Auth;

class PtsReportController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }


    public function index(Request $request)
    {

        // Save User Page Activity

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $module = Module::where('name', 'Pts Report')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('id', 'name', 'icao', 'iata')->get();
        $flightno = FlightNumber::whereIn('airline_id', $AuthEmployeeAirlineIds)->where(function ($query) use ($AuthEmployeeAirportIds) {
            $query->whereIn('departure_airport_id', $AuthEmployeeAirportIds)
                ->orWhereIn('arrival_airport_id', $AuthEmployeeAirportIds);
        })->select('id', 'flight_info')->get();
        $handling = airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->get();

        $itineraries = Flight::whereNotNull('itinerary')->distinct()->pluck('itinerary');
        return view('pages.apps.occ.pts-report', [
            'handling' => $handling,
            'airlines' => $airlines,
            'flightno' => $flightno,
            'itineraries' => $itineraries,
        ]);
    }

    public function getPtsData(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');

        $flights = Flight::query()
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->where(function ($query) use ($AuthEmployeeAirportIds) {
                $query->whereIn('departure_airport_id', $AuthEmployeeAirportIds)
                    ->orWhereIn('arrival_airport_id', $AuthEmployeeAirportIds);
            })
            ->with([
                'flightNumber:id,flight_number',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft.aircraftType:id,icao',
                'flightDelays',
                'airline:id,name',
                'chat_ssr',
                'flight_comm_ckin',
                'hrm_emp',
                'Pts',
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,pax_y_actual,pax_a_actual,pax_c_actual,pax_inf_actual,std,atd,sta,ata,tdn'
            ])->whereIn('departure_airport_id', $handlingAirportIds)
            ->whereHas('Pts');



        if ($request->has('type') && !empty($request->type)) {
            $depart = $request->type;
            if ($depart !== 'all') {
                $flights->whereIn($depart, $handlingAirportIds);
            }
        }

        if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
            $airlinesIds = is_array($request->airlines_ids) ? $request->airlines_ids : [$request->airlines_ids];
            $flights->whereIn('airline_id', $airlinesIds);
        }

        if ($request->has('airport_iata_code') && !empty($request->airport_iata_code)) {
            $flights->whereHas('departureAirport', function ($query) use ($request) {
                $query->whereIn('iata_code', $request->airport_iata_code);
            });
        }
        if ($request->has('flight_number') && !empty($request->flight_number)) {
            $flights->whereIn('flight_info', $request->flight_number);
        }

        if ($request->has('itern') && !empty($request->itern)) {
            $flights->whereIn('itinerary', $request->itern);
        }
        $currentYear = Carbon::now()->year;

        if ($request->has('fromDate') && !empty($request->fromDate) && $request->has('toDate') && !empty($request->toDate)) {
            // $flights->whereBetween('flight_datetime', [$request->fromDate, $request->toDate]);
            $flights->where('flight_datetime', '>=', $request->fromDate);
            $toDate = Carbon::parse($request->toDate)->endOfDay()->toDateTimeString();
            $flights->where('flight_datetime', '<=', $toDate);
        } else {

            if ($request->has('year') && !empty($request->year)) {
                $flights->whereYear('flight_datetime', $request->year);
            } else {
                $flights->whereYear('flight_datetime', $currentYear);
            }


            if ($request->has('month') && !empty($request->month)) {
                $flights->whereMonth('flight_datetime', $request->month);
            }


            if ($request->has('period') && !empty($request->period)) {
                $period = $request->period;

                if (str_contains($period, 'monthly')) {
                    $flights->whereYear('flight_datetime', $request->year ?? $currentYear)
                        ->whereMonth('flight_datetime', $request->month);
                }

                if (str_contains($period, 'bi-monthly-1-15')) {
                    $startDate = ($request->year ?? $currentYear) . '-' . $request->month . '-01 00:00:00';
                    $endDate = ($request->year ?? $currentYear) . '-' . $request->month . '-15 23:59:59';
                    $flights->whereBetween('flight_datetime', [$startDate, $endDate]);
                }

                if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
                    $endOfMonth = $matches[1];
                    $startDate = ($request->year ?? $currentYear) . '-' . $request->month . '-16 00:00:00';
                    $endDate = ($request->year ?? $currentYear) . '-' . $request->month . '-' . $endOfMonth . ' 23:59:59';
                    $flights->whereBetween('flight_datetime', [$startDate, $endDate]);
                }
            }
        }

        // Now map over the results
        $flightsData = $flights->get()->map(function ($flight) {
            $flight_number = $flight->flight_info ?? '-';
            $flight_link = '<a href="/flight-tracker-history/' . $flight->id . '" target="_blank">' . $flight_number . '</a>';
            $convertToMinutes = function ($delay_time) {
                if (preg_match('/^\d{4}$/', $delay_time)) {
                    $hours = (int)substr($delay_time, 0, 2);
                    $minutes = (int)substr($delay_time, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0;
            };


            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });


            $totalDelayHours = $totalDelayMinutes / 60;


            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {

                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }


            $sta = $flight->flightSequence?->pairedFlight?->sta
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->sta)
                : null;

            $ata = $flight->flightSequence?->pairedFlight?->ata
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->ata)
                : null;

            $lateArrivalMinutes = null;
            if ($sta && $ata && $ata->greaterThan($sta)) {
                $lateArrivalMinutes = $ata->diffInMinutes($sta);
            }

            // Sum all delay times (delay_date) and format as HH:mm
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) {
                // Parse each delay_date (e.g., '0012') into minutes
                if (preg_match('/^\d{4}$/', $delay->delay_date)) {
                    $hours = (int)substr($delay->delay_date, 0, 2);
                    $minutes = (int)substr($delay->delay_date, 2, 2);
                    return ($hours * 60) + $minutes;
                }
                return 0;
            });

            // Convert total minutes to HH:mm format
            $totalDelayTime = $totalDelayMinutes > 0
                ? sprintf(
                    '%02d:%02d',
                    intdiv($totalDelayMinutes, 60), // Hours
                    $totalDelayMinutes % 60
                )
                : '';

            return [
                'flight_datetime'        => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('Y-m-d') : '',
                'departure_airport_code' => $flight->departureAirport->iata_code ?? '',
                'flight_info'            => $flight_link,
                'arrival_airport_code'   => $flight->arrivalAirport->iata_code ?? '',

                'std'                    => $flight->std
                    ? \Carbon\Carbon::parse($flight->std)->format('d H:i')
                    : '',

                'fo'                     => $flight->flightSequence?->pairedFlight?->flight_info ?? '', // Only include flight_info of pairedFlight
                'statime'                => $flight->flightSequence?->pairedFlight?->sta
                    ? (\Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->format('H:i')
                        : \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->format('d H:i'))
                    : '',
                'ACR'                    => $flight->aircraft ? $flight->aircraft->icao_code : '',
                'aircraft_type'          => $flight->aircraft?->aircraftType ? $flight->aircraft->aircraftType->icao : '',

                'atatime'                => $flight->flightSequence?->pairedFlight?->ata
                    ? (\Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->format('H:i')
                        : \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->format('d H:i'))
                    : '',

                'atd'                    => $flight->atd
                    ? \Carbon\Carbon::parse($flight->atd)->format('d H:i')
                    : '',

                'delay_code'             => $flight->flightDelays->pluck('delay_code')->implode('/'),
                'delay_type'             => $flight->flightDelays->pluck('delay_type')->unique()->implode('/'),
                'delay_time_combined'    => $flight->flightDelays->pluck('delay_date')
                    ->map(function ($delay_time) {
                        // Check if the delay time is in the format of 'HHMM' (4 digits)
                        if (preg_match('/^\d{4}$/', $delay_time)) {
                            // Format each delay_time as HH:mm (e.g., '0008' => '00:08')
                            return \Carbon\Carbon::createFromFormat('Hi', $delay_time)->format('H:i');
                        }
                        // If it's not in the 'HHMM' format, return the raw value (e.g., 'CTOT 1005')
                        return $delay_time;
                    })
                    ->implode('/'),  // Concatenate formatted delay times with '/'

                'total_delay_time'      => $totalDelayTime, // Total delay time in HH:mm
                'jetway_steps' => $flight->pts?->jetway_steps ?? '',
                'jetway_on' => $flight->pts?->jetway_on
                    ? date('H:i', strtotime($flight->pts->jetway_on))
                    : '',

                'first_pax_off' => $flight->pts?->first_pax_off
                    ? date('H:i', strtotime($flight->pts->first_pax_off))
                    : '',

                'last_pax_off' => $flight->pts?->last_pax_off
                    ? date('H:i', strtotime($flight->pts->last_pax_off))
                    : '',

                'clearners_on_board' => $flight->pts?->clearners_on_board
                    ? date('H:i', strtotime($flight->pts->clearners_on_board))
                    : '',

                'fueling_start' => $flight->pts?->fueling_start
                    ? date('H:i', strtotime($flight->pts->fueling_start))
                    : '',
                'boarding_start_time' => $flight->pts?->boarding_start_time
                    ? date('H:i', strtotime($flight->pts->boarding_start_time))
                    : '',

                'clearners_off_board' => $flight->pts?->clearners_off_board
                    ? date('H:i', strtotime($flight->pts->clearners_off_board))
                    : '',

                'pilot_headset' => $flight->pts?->pilot_headset
                    ? date('H:i', strtotime($flight->pts->pilot_headset))
                    : '',

                'board_pax' => $flight->pts?->first_pax_boarding_at_gate
                    ? date('H:i', strtotime($flight->pts->first_pax_boarding_at_gate))
                    : '',

                'accepted_pax' => $flight->pts?->accepted_pax
                    ? date('H:i', strtotime($flight->pts->accepted_pax))
                    : '',

                'first_bag_loaded' => $flight->pts?->first_bag_loaded
                    ? date('H:i', strtotime($flight->pts->first_bag_loaded))
                    : '',

                'loadsheet_on_board' => $flight->pts?->loadsheet_on_board
                    ? date('H:i', strtotime($flight->pts->loadsheet_on_board))
                    : '',

                'all_doors_closed' => $flight->pts?->all_doors_closed
                    ? date('H:i', strtotime($flight->pts->all_doors_closed))
                    : '',
                'tug_connected' => $flight->pts?->tug_connected
                    ? date('H:i', strtotime($flight->pts->tug_connected))
                    : '',
                'jetway_steps_off' => $flight->pts?->jetway_steps_off
                    ? date('H:i', strtotime($flight->pts->jetway_steps_off))
                    : '',

                'pushback' => $flight->pts?->pushback
                    ? date('H:i', strtotime($flight->pts->pushback))
                    : '',

                'final_walk_around' => $flight->pts?->final_walk_around
                    ? date('H:i', strtotime($flight->pts->final_walk_around))
                    : '',
                'all_doors_and_panels_are_closed' => $flight->pts?->all_doors_and_panels_are_closed == 1 ? 'Yes' : 'No',
                'back_steps_used' => $flight->pts?->back_steps_used ?? '',
                'cabin_bags_at_checkin' => $flight->pts?->cabin_bags_at_checkin
                    ? date('H:i', strtotime($flight->pts->cabin_bags_at_checkin))
                    : '',

                'cabin_bags_at_gate' => $flight->pts?->cabin_bags_at_gate
                    ? date('H:i', strtotime($flight->pts->cabin_bags_at_gate))
                    : '',

                'ckin_open' => $flight->pts?->ckin_open
                    ? date('H:i', strtotime($flight->pts->ckin_open))
                    : '',

                'ckin_closed' => $flight->pts?->ckin_closed
                    ? date('H:i', strtotime($flight->pts->ckin_closed))
                    : '',
                'mhb_ahl' => $flight->pts?->mhb_ahl ?? '',
                'mhb_ohd' => $flight->pts?->mhb_ohd ?? '',
                'mhb_dhr' => $flight->pts?->mhb_dhr ?? '',
            ];
        });

        return response()->json([
            'data' => $flightsData,
        ]);
    }
}
