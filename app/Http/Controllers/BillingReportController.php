<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use App\Exports\AirlineDataExport;
use App\Exports\MonthlyDataExport;
use Illuminate\Support\Facades\DB;
use App\Exports\AirlineDataExport1;
use App\Exports\MonthlyDataExport2;
use App\Exports\BillingReportExport;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class BillingReportController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index2(Request $request)
    {
        // Save User Visit Activity Here
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        $module = Module::where('name', 'View 2')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $handling = DB::table('airports')
            ->select('id', 'iata_code', 'icao_code')
            ->whereIn('id', $AuthEmployeeAirportIds)
            ->where('handling_airport', 1)
            ->orderBy('iata_code', 'asc')
            ->get();

        $airlines = DB::table('airline')
            ->whereIn('id', $AuthEmployeeAirlineIds)
            ->where('deleted_at', null)
            ->select('id', 'name', 'icao', 'iata')
            ->orderBy('name', 'asc') // Ascending order
            ->get();

        return view('pages.apps.Finance.billingreport2', [
            'handling' => $handling,
            'airlines' => $airlines,
        ]); // Render the Blade page
    }

    public function getBillingReportData2(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        // Apply filters conditionally
        if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
            return response()->json([
                'error' => true,
                'message' => 'Airline selection is mandatory. Please select an airline.'
            ], 400); // HTTP 400 Bad Request
        }
        // dd($request->all());
        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');

        // Initialize $flights with a default query
        $flights = Flight::query()
            ->with([
                'flightNumber:id,flight_number',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft.aircraftType:id,icao',
                'aircraft',
                'flightDelays',
                'airline:id,name',
                'chat_ssr',
                'flight_comm_ckin',
                'hrm_emp',
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,pax_y_actual,pax_a_actual,pax_c_actual,pax_inf_actual,std,atd,sta,ata,tdn'
            ]);

        $flights->whereIn('departure_airport_id', $handlingAirportIds);


        // if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
        //     $flights->where('airline_id', $request->airlines_ids);
        // }
        if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
            $airlinesIds = is_array($request->airlines_ids) ? $request->airlines_ids : [$request->airlines_ids];
            $flights->whereIn('airline_id', $airlinesIds);
        }
        if ($request->has('airport_iata_code') && !empty($request->airport_iata_code)) {
            $flights->whereHas('departureAirport', function ($query) use ($request) {
                $query->whereIn('iata_code', $request->airport_iata_code);
            });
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
            $convertToMinutes = function ($delay_time) {
                if (preg_match('/^\d{4}$/', $delay_time)) {
                    $hours = (int)substr($delay_time, 0, 2);
                    $minutes = (int)substr($delay_time, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0; // Default to 0 if delay time is invalid
            };
            $flight_number = $flight->flight_info ?? '-';
            $flight_link = '<a class="text-danger" href="/flight-tracker-history/' . $flight->id . '" target="_blank">' . $flight_number . '</a>';
            // Calculate the total delay by summing up all delays
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });

            // Convert total delay minutes to hours (rounded to 2 decimal places)
            $totalDelayHours = $totalDelayMinutes / 60;

            // If there is no delay, return an empty string
            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {
                // Otherwise, round to the nearest 0.25
                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }
            return [
                'flight_datetime' => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('Y-m-d') : '',
                'departure_airport_code' => $flight->departureAirport->iata_code ?? '',
                'flight_info' =>  $flight_link,
                'ACR' => $flight->aircraft ? $flight->aircraft->icao_code : '',
                'aircraft_type' => $flight->aircraft?->aircraftType ? $flight->aircraft->aircraftType->icao : '',
                'fo' => $flight->flightSequence?->pairedFlight?->flight_info ?? '', // Only include flight_info of pairedFlight

                'std'                    => $flight->std
                    ? (\Carbon\Carbon::parse($flight->std)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->std)->format('H:i')
                        : \Carbon\Carbon::parse($flight->std)->format('d H:i'))
                    : '',

                'atd'                    => $flight->atd
                    ? (\Carbon\Carbon::parse($flight->atd)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->atd)->format('H:i')
                        : \Carbon\Carbon::parse($flight->atd)->format('d H:i'))
                    : '',
                // 'delays' => $flight->flightDelays->map(function ($delay) {
                //     return [
                //         'id' => $delay->id,
                //         'delay_code' => $delay->delay_code,
                //         'delay_time' => $delay->delay_date,
                //         'delay_type' => $delay->delay_type,
                //         'delay_flight_id' => $delay->flight_id,
                //     ];
                // }),
                'delay_code' => $flight->flightDelays->pluck('delay_code')->implode('/'),

                'delay_type' => $flight->flightDelays->pluck('delay_type')->unique()->implode('/'),
                'delay_code_type' => $flight->flightDelays->map(function ($delay) {
                    return $delay->delay_code . ' ' . $delay->delay_type; // Concatenate delay_code and delay_type
                })->implode(' / '), // Join the concatenated strings with " / "
                'delay_time_combined' => $flight->flightDelays->pluck('delay_date')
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
                // 'total_delay' => 'total_delay',
                'total_delay' => $totalDelayHours ? number_format($totalDelayHours, 2) : '', // Format the total delay in hours

                'total_pax_In' => (
                    isset($flight->flightSequence?->pairedFlight?->pax_y_actual, $flight->flightSequence?->pairedFlight?->pax_a_actual, $flight->flightSequence?->pairedFlight?->pax_c_actual)
                    ? ((int) ($flight->flightSequence?->pairedFlight?->pax_y_actual ?? 0)
                        + (int) ($flight->flightSequence?->pairedFlight?->pax_a_actual ?? 0)
                        + (int) ($flight->flightSequence?->pairedFlight?->pax_c_actual ?? 0))
                    : ''
                ),
                'pax_inf_fo' => isset($flight->flightSequence?->pairedFlight?->pax_inf_actual)
                    ? (int) $flight->flightSequence?->pairedFlight?->pax_inf_actual
                    : '',

                'total_pax_out' => (
                    isset($flight->pax_y_actual, $flight->pax_a_actual, $flight->pax_c_actual)
                    ? ((int) ($flight->pax_y_actual ?? 0)
                        + (int) ($flight->pax_a_actual ?? 0)
                        + (int) ($flight->pax_c_actual ?? 0))
                    : ''
                ),

                'pax_inf_actual' => isset($flight->pax_inf_actual)
                    ? (int) $flight->pax_inf_actual
                    : '',
                'umnr_out_value' => $flight->chat_ssr?->ssr_name === 'UMNR'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'umnr_value' => $flight->chat_ssr?->ssr_name === 'UMNR'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'Mass_out_value' => $flight->chat_ssr?->ssr_name === 'MAAS'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'Mass_value' => $flight->chat_ssr?->ssr_name === 'MAAS'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'VIP_out_value' => $flight->chat_ssr?->ssr_name === 'VIP'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'VIP_value' => $flight->chat_ssr?->ssr_name === 'VIP'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'No_Of_Ckin' => $flight->flight_comm_ckin?->desk_no,
                'No_Of_staff' => 'delay_time_combined',
                'No_Of_Ckin2' => 'delay_time_combined',
                'cancel_by_name' => $flight->hrm_emp?->name ?? '',
                'cancellation_received_at' => $flight->cancellation_received_at,
                'cancellation_reason' =>  $flight->cancellation_reason,

            ];
        });

        // dd($flightsData);

        return response()->json(['data' => $flightsData]);
    }

    public function index(Request $request)
    {
        // Save User Visit Activity Here
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $module = Module::where('name', 'View 1')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $handling = DB::table('airports')
            ->select('id', 'iata_code', 'icao_code')
            ->whereIn('id', $AuthEmployeeAirportIds)
            ->where('handling_airport', 1)
            ->orderBy('iata_code', 'asc')
            ->get();

        $airlines = DB::table('airline')
            ->whereIn('id', $AuthEmployeeAirlineIds)
            ->where('deleted_at', null)
            ->select('id', 'name', 'icao', 'iata')
            ->orderBy('name', 'asc') // Ascending order
            ->get();

        return view('pages.apps.Finance.billingreport', [
            'handling' => $handling,
            'airlines' => $airlines,
        ]);
    }

    public function getBillingReportData(Request $request)
    {
        // dd($request->all());
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');


        $flights = Flight::query()
            ->with([
                'flightNumber:id,flight_number',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft.aircraftType:id,icao',
                // 'aircraft',
                'flightDelays',
                'airline:id,name',
                'chat_ssr',
                'flight_comm_ckin',
                // 'hrm_emp',
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,pax_y_actual,pax_a_actual,pax_c_actual,pax_inf_actual,std,atd,sta,ata,tdn'
            ]);

        $flights->whereIn('departure_airport_id', $handlingAirportIds);



        if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
            return response()->json([
                'error' => true,
                'message' => 'Airline selection is mandatory. Please select an airline.'
            ], 400); // HTTP 400 Bad Request
        }
        // Apply filters conditionally
        if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
            return redirect()->back()->with('alert', 'Airline selection is mandatory. Please select an airline.');
        }

        if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
            $flights->where('airline_id', $request->airlines_ids);
        }

        if ($request->has('airport_iata_code') && !empty($request->airport_iata_code)) {
            $flights->whereHas('departureAirport', function ($query) use ($request) {
                $query->whereIn('iata_code', $request->airport_iata_code);
            });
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



        $flightsData = $flights->get()->map(function ($flight) {
            $convertToMinutes = function ($delay_time) {
                if (preg_match('/^\d{4}$/', $delay_time)) {
                    $hours = (int)substr($delay_time, 0, 2);
                    $minutes = (int)substr($delay_time, 2, 2);
                    return ($hours * 60) + $minutes;
                }
                return 0;
            };

            $flight_number = $flight->flight_info ?? '-';
            $flight_link = '<a class="text-danger" href="/flight-tracker-history/' . $flight->id . '" target="_blank">' . $flight_number . '</a>';
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });


            $totalDelayHours = $totalDelayMinutes / 60;

            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {
                // Otherwise, round to the nearest 0.25
                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }



            // Get STA and ATA times
            $sta = $flight->flightSequence?->pairedFlight?->sta
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->sta)
                : null;

            $ata = $flight->flightSequence?->pairedFlight?->ata
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->ata)
                : null;

            // Calculate late arrival minutes if both STA and ATA exist
            $lateArrivalMinutes = null;
            if ($sta && $ata && $ata->greaterThan($sta)) {
                $lateArrivalMinutes = $ata->diffInMinutes($sta);
            }

            // Format late arrival in "hours.minutes" format
            $lateArrivalHours = $lateArrivalMinutes !== null
                ? sprintf(
                    '%d.%02d',
                    intdiv($lateArrivalMinutes, 60),
                    $lateArrivalMinutes % 60
                )
                : null;

            // Sum all delay times (delay_date) and format as HH:mm
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) {
                // Parse each delay_date (e.g., '0012') into minutes
                if (preg_match('/^\d{4}$/', $delay->delay_date)) {
                    $hours = (int)substr($delay->delay_date, 0, 2);
                    $minutes = (int)substr($delay->delay_date, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0; // Skip invalid formats
            });

            // Convert total minutes to HH:mm format
            $totalDelayTime = $totalDelayMinutes > 0
                ? sprintf(
                    '%02d:%02d',
                    intdiv($totalDelayMinutes, 60), // Hours
                    $totalDelayMinutes % 60        // Minutes
                )
                : ''; // Show '' if total delay is 0 minutes

            return [
                'flight_datetime'        => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('Y-m-d') : '',
                'departure_airport_code' => $flight->departureAirport->iata_code ?? '',
                'flight_info'            => $flight_link,
                'ACR'                    => $flight->aircraft ? $flight->aircraft->icao_code : '',
                'aircraft_type'          => $flight->aircraft?->aircraftType ? $flight->aircraft->aircraftType->icao : '',
                'fo'                     => $flight->flightSequence?->pairedFlight?->flight_info ?? '', // Only include flight_info of pairedFlight
                'statime'                => $flight->flightSequence?->pairedFlight?->sta
                    ? (\Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->format('H:i')
                        : \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->format('d H:i'))
                    : '',

                'atatime'                => $flight->flightSequence?->pairedFlight?->ata
                    ? (\Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->format('H:i')
                        : \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->format('d H:i'))
                    : '',
                'late_arrival_minutes'   => $lateArrivalHours ?? '', // Late arrival formatted as "hours.minutes"
                'arrival_airport_code'   => $flight->arrivalAirport->iata_code ?? '',
                'std'                    => $flight->std
                    ? \Carbon\Carbon::parse($flight->std)->format('d H:i')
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
                'total_delay'           => $totalDelayHours ? number_format($totalDelayHours, 2) : '', // Format the total delay in hours
                'total_pax_In' => (
                    isset($flight->flightSequence?->pairedFlight?->pax_y_actual, $flight->flightSequence?->pairedFlight?->pax_a_actual, $flight->flightSequence?->pairedFlight?->pax_c_actual)
                    ? ((int) $flight->flightSequence?->pairedFlight?->pax_y_actual
                        + (int) $flight->flightSequence?->pairedFlight?->pax_a_actual
                        + (int) $flight->flightSequence?->pairedFlight?->pax_c_actual)
                    : ''
                ),
                'pax_inf_fo' => isset($flight->flightSequence?->pairedFlight?->pax_inf_actual)
                    ? (int) $flight->flightSequence?->pairedFlight?->pax_inf_actual
                    : '',
                'pax_tra' => '',
                'inf' => '',
                'total_pax_out' => (
                    isset($flight->pax_y_actual, $flight->pax_a_actual, $flight->pax_c_actual)
                    ? ((int) $flight->pax_y_actual
                        + (int) $flight->pax_a_actual
                        + (int) $flight->pax_c_actual)
                    : ''
                ),
                'pax_inf_actual' => isset($flight->pax_inf_actual)
                    ? (int) $flight->pax_inf_actual
                    : '',
                'umnr_out_value' => $flight->chat_ssr?->ssr_name === 'UMNR'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'umnr_value' => $flight->chat_ssr?->ssr_name === 'UMNR'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'Mass_out_value' => $flight->chat_ssr?->ssr_name === 'MAAS'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'Mass_value' => $flight->chat_ssr?->ssr_name === 'MAAS'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'VIP_out_value' => $flight->chat_ssr?->ssr_name === 'VIP'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'VIP_value' => $flight->chat_ssr?->ssr_name === 'VIP'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'No_Of_Ckin'             => $flight->flight_comm_ckin?->desk_no,
                'cancel_by_name'         => $flight->hrm_emp?->name ?? '',
                'cancellation_received_at' => $flight->cancellation_received_at,
                'cancellation_reason'    =>  $flight->cancellation_reason,

            ];
        });

        // dd($flightsData);

        return response()->json(['data' => $flightsData]);
    }


    public function exportBillingReport(Request $request)
    {
        // dd($request->all());
        $requestData = $request->all();

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        // Normalize "null" strings to actual null values
        foreach ($requestData as $key => $value) {
            if ($value === "null") {
                $requestData[$key] = null;
            }
        }
        $request->merge($requestData);

        // dd($request->all());
        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');

        // Initialize $flights with a default query
        $flights = Flight::query()
            ->with([
                'flightNumber:id,flight_number',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft.aircraftType:id,icao',
                'aircraft',
                'flightDelays',
                'airline:id,name',
                'chat_ssr',
                'flight_comm_ckin',
                'hrm_emp',
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,pax_y_actual,pax_a_actual,pax_c_actual,pax_inf_actual,std,atd,sta,ata,tdn'
            ]);

        $flights->whereIn('departure_airport_id', $handlingAirportIds);
        // Apply filters conditionally
        if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
            return response()->json([
                'error' => true,
                'message' => 'Airline selection is mandatory. Please select an airline.'
            ], 400); // HTTP 400 Bad Request
        }
        // Apply filters conditionally
        if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
            return redirect()->back()->with('alert', 'Airline selection is mandatory. Please select an airline.');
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

        if ($request->has('fromDate') && !empty($request->fromDate)) {
            $flights->where('flight_datetime', '>=', $request->fromDate);
        }

        if ($request->has('toDate') && !empty($request->toDate)) {
            $flights->where('flight_datetime', '<=', $request->toDate);
        }

        if ($request->has('year') && !empty($request->year)) {
            $flights->whereYear('flight_datetime', $request->year);
        }

        if ($request->has('month') && !empty($request->month)) {
            $flights->whereMonth('flight_datetime', $request->month);
        }

        if ($request->has('period') && !empty($request->period)) {
            $period = $request->period;

            // Handle Monthly
            if (str_contains($period, 'monthly')) {
                $flights->whereYear('flight_datetime', $request->year)
                    ->whereMonth('flight_datetime', $request->month);
            }

            // Handle Bi-Monthly 1-15
            if (str_contains($period, 'bi-monthly-1-15')) {
                $flights->whereBetween('flight_datetime', [
                    "{$request->year}-{$request->month}-01",
                    "{$request->year}-{$request->month}-15"
                ]);
            }

            // Handle Bi-Monthly 16-End of Month
            if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
                $endOfMonth = $matches[1];
                $flights->whereBetween('flight_datetime', [
                    "{$request->year}-{$request->month}-16",
                    "{$request->year}-{$request->month}-{$endOfMonth}"
                ]);
            }
        }
        // Now map over the results
        $data = $flights->get()->map(function ($flight) {
            $convertToMinutes = function ($delay_time) {
                if (preg_match('/^\d{4}$/', $delay_time)) {
                    $hours = (int)substr($delay_time, 0, 2);
                    $minutes = (int)substr($delay_time, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0; // Default to 0 if delay time is invalid
            };
            $flight_number = $flight->flight_info ?? '-';
            $flight_link = $flight_number;
            // Calculate the total delay by summing up all delays
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });

            // Convert total delay minutes to hours (rounded to 2 decimal places)
            $totalDelayHours = $totalDelayMinutes / 60;

            // If there is no delay, return an empty string
            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {
                // Otherwise, round to the nearest 0.25
                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }



            // Get STA and ATA times
            $sta = $flight->flightSequence?->pairedFlight?->sta
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->sta)
                : null;

            $ata = $flight->flightSequence?->pairedFlight?->ata
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->ata)
                : null;

            // Calculate late arrival minutes if both STA and ATA exist
            $lateArrivalMinutes = null;
            if ($sta && $ata && $ata->greaterThan($sta)) {
                $lateArrivalMinutes = $ata->diffInMinutes($sta);
            }

            // Format late arrival in "hours.minutes" format
            $lateArrivalHours = $lateArrivalMinutes !== null
                ? sprintf(
                    '%d.%02d',
                    intdiv($lateArrivalMinutes, 60),
                    $lateArrivalMinutes % 60
                )
                : null;

            // Sum all delay times (delay_date) and format as HH:mm
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) {
                // Parse each delay_date (e.g., '0012') into minutes
                if (preg_match('/^\d{4}$/', $delay->delay_date)) {
                    $hours = (int)substr($delay->delay_date, 0, 2);
                    $minutes = (int)substr($delay->delay_date, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0; // Skip invalid formats
            });

            // Convert total minutes to HH:mm format
            $totalDelayTime = $totalDelayMinutes > 0
                ? sprintf(
                    '%02d:%02d',
                    intdiv($totalDelayMinutes, 60), // Hours
                    $totalDelayMinutes % 60        // Minutes
                )
                : ''; // Show '' if total delay is 0 minutes

            return [
                'flight_datetime' => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('Y-m-d') : '',
                'departure_airport_code' => $flight->departureAirport->iata_code ?? '',
                'flight_info' =>  $flight_link,
                'ACR' => $flight->aircraft ? $flight->aircraft->icao_code : '',
                'aircraft_type' => $flight->aircraft?->aircraftType ? $flight->aircraft->aircraftType->icao : '',
                'fo' => $flight->flightSequence?->pairedFlight?->flight_info ?? '', // Only include flight_info of pairedFlight
                'statime'                => $flight->flightSequence?->pairedFlight?->sta
                    ? (\Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->format('H:i')
                        : \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->format('d H:i'))
                    : '',

                'atatime'                => $flight->flightSequence?->pairedFlight?->ata
                    ? (\Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->format('H:i')
                        : \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->format('d H:i'))
                    : '',
                'late_arrival_minutes' => $lateArrivalHours ?? '', // Late arrival formatted as "hours.minutes"
                'arrival_airport_code' => $flight->arrivalAirport->iata_code ?? '',
                'std'                    => $flight->std
                    ? (\Carbon\Carbon::parse($flight->std)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->std)->format('H:i')
                        : \Carbon\Carbon::parse($flight->std)->format('d H:i'))
                    : '',

                'atd'                    => $flight->atd
                    ? (\Carbon\Carbon::parse($flight->atd)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->atd)->format('H:i')
                        : \Carbon\Carbon::parse($flight->atd)->format('d H:i'))
                    : '',
                'delay_code'             => $flight->flightDelays->pluck('delay_code')->implode('/'),
                'delay_type'             => $flight->flightDelays->pluck('delay_type')->unique()->implode('/'),

                'delay_code_type'        => $flight->flightDelays->map(function ($delay) {
                    return $delay->delay_type . ' ' .  $delay->delay_code; // Concatenate delay_code and delay_type
                })->implode(' / '), // Join the concatenated strings with " / "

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
                // 'total_delay' => 'total_delay',
                'total_delay'           => $totalDelayHours ? number_format($totalDelayHours, 2) : '', // Format the total delay in hours

                'total_pax_In'          => (
                    (int) ($flight->flightSequence?->pairedFlight?->pax_y_actual ?? '')
                    + (int) ($flight->flightSequence?->pairedFlight?->pax_a_actual ?? '')
                    + (int) ($flight->flightSequence?->pairedFlight?->pax_c_actual ?? '')
                ),
                'pax_inf_fo'           =>  (int) ($flight->flightSequence?->pairedFlight?->pax_inf_actual ?? ''),
                'pax_tra'              => '',
                'inf'                  => '',
                'total_pax_out' => (
                    (int) ($flight->pax_y_actual ?? '')
                    + (int) ($flight->pax_a_actual ?? '')
                    + (int) ($flight->pax_c_actual ?? '')
                ),
                'pax_inf_actual' =>  (int) ($flight->pax_inf_actual ?? ''),

                'umnr_out_value' => $flight->chat_ssr?->ssr_name === 'UMNR'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'umnr_value' => $flight->chat_ssr?->ssr_name === 'UMNR'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'Mass_out_value' => $flight->chat_ssr?->ssr_name === 'MAAS'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'Mass_value' => $flight->chat_ssr?->ssr_name === 'MAAS'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'VIP_out_value' => $flight->chat_ssr?->ssr_name === 'VIP'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'VIP_value' => $flight->chat_ssr?->ssr_name === 'VIP'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'No_Of_Ckin' => $flight->flight_comm_ckin?->desk_no,
                'cancel_by_name' => $flight->hrm_emp?->name ?? '',
                'cancellation_received_at' => $flight->cancellation_received_at,
                'cancellation_reason' =>  $flight->cancellation_reason,
            ];
        });


        if ($data->isEmpty()) {
            return redirect()->back()->with('alert', 'No data available for export.');
        }
        // dd($data);
        // Export the data to Excel
        return Excel::download(new MonthlyDataExport2($data), 'billing_report_' . now()->format('Y_m_d_His') . '.xlsx');
    }



    public function exportToExcel(Request $request)
    {
        $requestData = $request->all();

        // Normalize "null" strings to actual null values
        foreach ($requestData as $key => $value) {
            if ($value === "null") {
                $requestData[$key] = null;
            }
        }

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        // dd([
        //     'original' => $request->all(),
        //     'normalized' => $requestData,
        // ]);
        // Use the normalized data
        $request->merge($requestData);


        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');

        // Initialize $flights with a default query
        $flights = Flight::query()
            ->with([
                'flightNumber:id,flight_number',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft.aircraftType:id,icao',
                'aircraft',
                'flightDelays',
                'airline:id,name',
                'chat_ssr',
                'flight_comm_ckin',
                'hrm_emp',
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,pax_y_actual,pax_a_actual,pax_c_actual,pax_inf_actual,std,atd,sta,ata,tdn'
            ]);

        $flights->whereIn('departure_airport_id', $handlingAirportIds);
        // Apply filters conditionally
        if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
            return redirect()->back()->with('alert', 'Airline selection is mandatory. Please select an airline.');
        }

        // if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
        // $flights->where('airline_id', $request->airlines_ids);
        // }
        if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
            $airlinesIds = is_array($request->airlines_ids) ? $request->airlines_ids : [$request->airlines_ids];
            $flights->whereIn('airline_id', $airlinesIds);
        }
        if ($request->has('airport_iata_code') && !empty($request->airport_iata_code && $request->airport_iata_code[0] !== null)) {
            $flights->whereHas('departureAirport', function ($query) use ($request) {
                $query->whereIn('iata_code', $request->airport_iata_code);
            });
        }

        if ($request->has('fromDate') && !empty($request->fromDate)) {
            $flights->where('flight_datetime', '>=', $request->fromDate);
        }

        if ($request->has('toDate') && !empty($request->toDate)) {
            $flights->where('flight_datetime', '<=', $request->toDate);
        }

        if ($request->has('year') && !empty($request->year)) {
            $flights->whereYear('flight_datetime', $request->year);
        }

        if ($request->has('month') && !empty($request->month)) {
            $flights->whereMonth('flight_datetime', $request->month);
        }

        if ($request->has('period') && !empty($request->period)) {
            $period = $request->period;


            if (str_contains($period, 'monthly')) {
                $flights->whereYear('flight_datetime', $request->year)
                    ->whereMonth('flight_datetime', $request->month);
            }


            if (str_contains($period, 'bi-monthly-1-15')) {
                $flights->whereBetween('flight_datetime', [
                    "{$request->year}-{$request->month}-01",
                    "{$request->year}-{$request->month}-15"
                ]);
            }

            // Handle Bi-Monthly 16-End of Month
            if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
                $endOfMonth = $matches[1];
                $flights->whereBetween('flight_datetime', [
                    "{$request->year}-{$request->month}-16",
                    "{$request->year}-{$request->month}-{$endOfMonth}"
                ]);
            }
        }
        // Now map over the results
        $data = $flights->get()->map(function ($flight) {
            $convertToMinutes = function ($delay_time) {
                if (preg_match('/^\d{4}$/', $delay_time)) {
                    $hours = (int)substr($delay_time, 0, 2);
                    $minutes = (int)substr($delay_time, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0; // Default to 0 if delay time is invalid
            };
            $flight_number = $flight->flight_info ?? '-';
            $flight_link =  $flight_number;
            // Calculate the total delay by summing up all delays
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });

            // Convert total delay minutes to hours (rounded to 2 decimal places)
            $totalDelayHours = $totalDelayMinutes / 60;

            // If there is no delay, return an empty string
            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {
                // Otherwise, round to the nearest 0.25
                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }



            // Get STA and ATA times
            $sta = $flight->flightSequence?->pairedFlight?->sta
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->sta)
                : null;

            $ata = $flight->flightSequence?->pairedFlight?->ata
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->ata)
                : null;

            // Calculate late arrival minutes if both STA and ATA exist
            $lateArrivalMinutes = null;
            if ($sta && $ata && $ata->greaterThan($sta)) {
                $lateArrivalMinutes = $ata->diffInMinutes($sta);
            }

            // Format late arrival in "hours.minutes" format
            $lateArrivalHours = $lateArrivalMinutes !== null
                ? sprintf(
                    '%d.%02d',
                    intdiv($lateArrivalMinutes, 60),
                    $lateArrivalMinutes % 60
                )
                : null;

            // Sum all delay times (delay_date) and format as HH:mm
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) {
                // Parse each delay_date (e.g., '0012') into minutes
                if (preg_match('/^\d{4}$/', $delay->delay_date)) {
                    $hours = (int)substr($delay->delay_date, 0, 2);
                    $minutes = (int)substr($delay->delay_date, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0; // Skip invalid formats
            });

            // Convert total minutes to HH:mm format
            $totalDelayTime = $totalDelayMinutes > 0
                ? sprintf(
                    '%02d:%02d',
                    intdiv($totalDelayMinutes, 60), // Hours
                    $totalDelayMinutes % 60        // Minutes
                )
                : ''; // Show '' if total delay is 0 minutes

            return [
                'flight_datetime' => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('Y-m-d') : '',
                'departure_airport_code' => $flight->departureAirport->iata_code ?? '',
                'flight_info' =>  $flight_link,
                'ACR' => $flight->aircraft ? $flight->aircraft->icao_code : '',
                'aircraft_type' => $flight->aircraft?->aircraftType ? $flight->aircraft->aircraftType->icao : '',
                'fo' => $flight->flightSequence?->pairedFlight?->flight_info ?? '', // Only include flight_info of pairedFlight
                'statime' => $flight->flightSequence?->pairedFlight?->sta ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->format('H:i') : '',
                'atatime' => $flight->flightSequence?->pairedFlight?->ata ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->format('H:i') : '',
                'late_arrival_minutes' => $lateArrivalHours ?? '', // Late arrival formatted as "hours.minutes"
                'arrival_airport_code' => $flight->arrivalAirport->iata_code ?? '',
                'std'                    => $flight->std
                    ? (\Carbon\Carbon::parse($flight->std)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->std)->format('H:i')
                        : \Carbon\Carbon::parse($flight->std)->format('d H:i'))
                    : '',

                'atd'                    => $flight->atd
                    ? (\Carbon\Carbon::parse($flight->atd)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->atd)->format('H:i')
                        : \Carbon\Carbon::parse($flight->atd)->format('d H:i'))
                    : '',
                // 'delays' => $flight->flightDelays->map(function ($delay) {
                //     return [
                //         'id' => $delay->id,
                //         'delay_code' => $delay->delay_code,
                //         'delay_time' => $delay->delay_date,
                //         'delay_type' => $delay->delay_type,
                //         'delay_flight_id' => $delay->flight_id,
                //     ];
                // }),
                'delay_code' => $flight->flightDelays->pluck('delay_code')->implode('/'),
                'delay_type' => $flight->flightDelays->pluck('delay_type')->unique()->implode('/'),

                'delay_code_type' => $flight->flightDelays->map(function ($delay) {
                    return $delay->delay_type . ' ' .  $delay->delay_code; // Concatenate delay_code and delay_type
                })->implode(' / '), // Join the concatenated strings with " / "


                'delay_time_combined' => $flight->flightDelays->pluck('delay_date')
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


                'total_delay_time' => $totalDelayTime, // Total delay time in HH:mm

                // 'total_delay' => 'total_delay',
                'total_delay' => $totalDelayHours ? number_format($totalDelayHours, 2) : '', // Format the total delay in hours

                'total_pax_In' => (
                    (int) ($flight->flightSequence?->pairedFlight?->pax_y_actual ?? '')
                    + (int) ($flight->flightSequence?->pairedFlight?->pax_a_actual ?? '')
                    + (int) ($flight->flightSequence?->pairedFlight?->pax_c_actual ?? '')
                ),
                'pax_inf_fo' =>  (int) ($flight->flightSequence?->pairedFlight?->pax_inf_actual ?? 0),
                'pax_tra' => '',
                'inf' => '',
                'total_pax_out' => (
                    (int) ($flight->pax_y_actual ?? '')
                    + (int) ($flight->pax_a_actual ?? '')
                    + (int) ($flight->pax_c_actual ?? '')
                ),
                'pax_inf_actual' =>  (int) ($flight->pax_inf_actual ?? ''),

                'umnr_out_value' => $flight->chat_ssr?->ssr_name === 'UMNR'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'umnr_value' => $flight->chat_ssr?->ssr_name === 'UMNR'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'Mass_out_value' => $flight->chat_ssr?->ssr_name === 'MAAS'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'Mass_value' => $flight->chat_ssr?->ssr_name === 'MAAS'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'VIP_out_value' => $flight->chat_ssr?->ssr_name === 'VIP'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'VIP_value' => $flight->chat_ssr?->ssr_name === 'VIP'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'No_Of_Ckin' => $flight->flight_comm_ckin?->desk_no,
                'No_Of_Ckin_Staff' => $flight->flight_comm_ckin?->staff_no,
                'cancel_by_name' => $flight->hrm_emp?->name ?? '',
                'cancellation_received_at' => $flight->cancellation_received_at,
                'cancellation_reason' =>  $flight->cancellation_reason,

            ];
        });



        if ($data->isEmpty()) {
            return redirect()->back()->with('alert', 'No data available for export.');
        }
        return Excel::download(new MonthlyDataExport($data), 'Billing_V2_data.xlsx');
    }

    public function exportToExcelAirline(Request $request)
    {
        $requestData = $request->all();

        // Normalize "null" strings to actual null values
        foreach ($requestData as $key => $value) {
            if ($value === "null") {
                $requestData[$key] = null;
            }
        }
        // dd([
        //     'original' => $request->all(),
        //     'normalized' => $requestData,
        // ]);
        // Use the normalized data
        $request->merge($requestData);

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');


        $flights = Flight::query()
            ->with([
                'flightNumber:id,flight_number',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft.aircraftType:id,icao',
                // 'aircraft',
                'flightDelays',
                'airline:id,name',
                'chat_ssr',
                'flight_comm_ckin',
                'hrm_emp',
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,pax_y_actual,pax_a_actual,pax_c_actual,pax_inf_actual,std,atd,sta,ata,tdn'
            ]);

        $flights->whereIn('departure_airport_id', $handlingAirportIds);
        // Apply filters conditionally
        if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
            return redirect()->back()->with('alert', 'Airline selection is mandatory. Please select an airline.');
        }

        // if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
        // $flights->where('airline_id', $request->airlines_ids);
        // }
        if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
            $airlinesIds = is_array($request->airlines_ids) ? $request->airlines_ids : [$request->airlines_ids];
            $flights->whereIn('airline_id', $airlinesIds);
        }

        if ($request->has('airport_iata_code') && !empty($request->airport_iata_code && $request->airport_iata_code[0] !== null)) {
            $flights->whereHas('departureAirport', function ($query) use ($request) {
                $query->whereIn('iata_code', $request->airport_iata_code);
            });
        }

        if ($request->has('fromDate') && !empty($request->fromDate)) {
            $flights->where('flight_datetime', '>=', $request->fromDate);
        }

        if ($request->has('toDate') && !empty($request->toDate)) {
            $flights->where('flight_datetime', '<=', $request->toDate);
        }

        if ($request->has('year') && !empty($request->year)) {
            $flights->whereYear('flight_datetime', $request->year);
        }

        if ($request->has('month') && !empty($request->month)) {
            $flights->whereMonth('flight_datetime', $request->month);
        }

        if ($request->has('period') && !empty($request->period)) {
            $period = $request->period;

            // Handle Monthly
            if (str_contains($period, 'monthly')) {
                $flights->whereYear('flight_datetime', $request->year)
                    ->whereMonth('flight_datetime', $request->month);
            }

            // Handle Bi-Monthly 1-15
            if (str_contains($period, 'bi-monthly-1-15')) {
                $flights->whereBetween('flight_datetime', [
                    "{$request->year}-{$request->month}-01",
                    "{$request->year}-{$request->month}-15"
                ]);
            }

            // Handle Bi-Monthly 16-End of Month
            if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
                $endOfMonth = $matches[1];
                $flights->whereBetween('flight_datetime', [
                    "{$request->year}-{$request->month}-16",
                    "{$request->year}-{$request->month}-{$endOfMonth}"
                ]);
            }
        }
        // Now map over the results
        $data = $flights->get()->map(function ($flight) {
            $convertToMinutes = function ($delay_time) {
                if (preg_match('/^\d{4}$/', $delay_time)) {
                    $hours = (int)substr($delay_time, 0, 2);
                    $minutes = (int)substr($delay_time, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0; // Default to 0 if delay time is invalid
            };
            $flight_number = $flight->flight_info ?? '-';
            $flight_link =  $flight_number;
            // Calculate the total delay by summing up all delays
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });

            // Convert total delay minutes to hours (rounded to 2 decimal places)
            $totalDelayHours = $totalDelayMinutes / 60;

            // If there is no delay, return an empty string
            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {
                // Otherwise, round to the nearest 0.25
                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }



            // Get STA and ATA times
            $sta = $flight->flightSequence?->pairedFlight?->sta
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->sta)
                : null;

            $ata = $flight->flightSequence?->pairedFlight?->ata
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->ata)
                : null;

            // Calculate late arrival minutes if both STA and ATA exist
            $lateArrivalMinutes = null;
            if ($sta && $ata && $ata->greaterThan($sta)) {
                $lateArrivalMinutes = $ata->diffInMinutes($sta);
            }

            // Format late arrival in "hours.minutes" format
            $lateArrivalHours = $lateArrivalMinutes !== null
                ? sprintf(
                    '%d.%02d',
                    intdiv($lateArrivalMinutes, 60),
                    $lateArrivalMinutes % 60
                )
                : null;

            // Sum all delay times (delay_date) and format as HH:mm
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) {
                // Parse each delay_date (e.g., '0012') into minutes
                if (preg_match('/^\d{4}$/', $delay->delay_date)) {
                    $hours = (int)substr($delay->delay_date, 0, 2);
                    $minutes = (int)substr($delay->delay_date, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0; // Skip invalid formats
            });

            $totalDelayTime = $totalDelayMinutes > 0
                ? sprintf(
                    '%02d:%02d',
                    intdiv($totalDelayMinutes, 60), // Hours
                    $totalDelayMinutes % 60        // Minutes
                )
                : ''; // Show '' if total delay is 0 minutes

            return [
                'flight_datetime' => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('Y-m-d') : '',
                'departure_airport_code' => $flight->departureAirport->iata_code ?? '',
                'flight_info' =>  $flight_link,
                'ACR' => $flight->aircraft ? $flight->aircraft->icao_code : '',
                'aircraft_type' => $flight->aircraft?->aircraftType ? $flight->aircraft->aircraftType->icao : '',
                'fo' => $flight->flightSequence?->pairedFlight?->flight_info ?? '', // Only include flight_info of pairedFlight
                'statime' => $flight->flightSequence?->pairedFlight?->sta ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->format('H:i') : '',
                'atatime' => $flight->flightSequence?->pairedFlight?->ata ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->format('H:i') : '',
                'late_arrival_minutes' => $lateArrivalHours ?? '', // Late arrival formatted as "hours.minutes"
                'arrival_airport_code' => $flight->arrivalAirport->iata_code ?? '',
                'std'                    => $flight->std
                    ? (\Carbon\Carbon::parse($flight->std)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->std)->format('H:i')
                        : \Carbon\Carbon::parse($flight->std)->format('d H:i'))
                    : '',

                'atd'                    => $flight->atd
                    ? (\Carbon\Carbon::parse($flight->atd)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->atd)->format('H:i')
                        : \Carbon\Carbon::parse($flight->atd)->format('d H:i'))
                    : '',
                'delay_code' => $flight->flightDelays->pluck('delay_code')->implode('/'),
                'delay_type' => $flight->flightDelays->pluck('delay_type')->unique()->implode('/'),

                'delay_code_type' => $flight->flightDelays->map(function ($delay) {
                    return $delay->delay_type . ' ' .  $delay->delay_code; // Concatenate delay_code and delay_type
                })->implode(' / '), // Join the concatenated strings with " / "


                'delay_time_combined' => $flight->flightDelays->pluck('delay_date')
                    ->map(function ($delay_time) {

                        if (preg_match('/^\d{4}$/', $delay_time)) {

                            return \Carbon\Carbon::createFromFormat('Hi', $delay_time)->format('H:i');
                        }

                        return $delay_time;
                    })
                    ->implode('/'),


                'total_delay_time' => $totalDelayTime, // Total delay time in HH:mm

                // 'total_delay' => 'total_delay',
                'total_delay' => $totalDelayHours ? number_format($totalDelayHours, 2) : '', // Format the total delay in hours

                'total_pax_In' => (
                    (int) ($flight->flightSequence?->pairedFlight?->pax_y_actual ?? '')
                    + (int) ($flight->flightSequence?->pairedFlight?->pax_a_actual ?? '')
                    + (int) ($flight->flightSequence?->pairedFlight?->pax_c_actual ?? '')
                ),
                'pax_inf_fo' =>  (int) ($flight->flightSequence?->pairedFlight?->pax_inf_actual ?? 0),
                'pax_tra' => '',
                'inf' => '',
                'total_pax_out' => (
                    (int) ($flight->pax_y_actual ?? '')
                    + (int) ($flight->pax_a_actual ?? '')
                    + (int) ($flight->pax_c_actual ?? '')
                ),
                'pax_inf_actual' =>  (int) ($flight->pax_inf_actual ?? ''),

                'umnr_out_value' => $flight->chat_ssr?->ssr_name === 'UMNR'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'umnr_value' => $flight->chat_ssr?->ssr_name === 'UMNR'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'Mass_out_value' => $flight->chat_ssr?->ssr_name === 'MAAS'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'Mass_value' => $flight->chat_ssr?->ssr_name === 'MAAS'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'VIP_out_value' => $flight->chat_ssr?->ssr_name === 'VIP'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'VIP_value' => $flight->chat_ssr?->ssr_name === 'VIP'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'No_Of_Ckin' => $flight->flight_comm_ckin?->desk_no,
                'No_Of_Ckin_Staff' => $flight->flight_comm_ckin?->staff_no,
                'cancel_by_name' => $flight->hrm_emp?->name ?? '',
                'cancellation_received_at' => $flight->cancellation_received_at,
                'cancellation_reason' =>  $flight->cancellation_reason,
                'airline_name' => $flight->airline->name,
            ];
        })->sortBy('airline_name');



        if ($data->isEmpty()) {
            return redirect()->back()->with('alert', 'No data available for export.');
        }
        return Excel::download(new AirlineDataExport($data), 'Billing_V2_data.xlsx');
    }






    public function exportToExcelAirline1(Request $request)
    {
        // $requestData = $request->all();

        // // Normalize "null" strings to actual null values
        // foreach ($requestData as $key => $value) {
        //     if ($value === "null") {
        //         $requestData[$key] = null;
        //     }
        // }
        // dd([
        //     'original' => $request->all(),
        //     'normalized' => $requestData,
        // ]);
        // // Use the normalized data
        // $request->merge($requestData);

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');


        $flights = Flight::query()
            ->with([
                'flightNumber:id,flight_number',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft.aircraftType:id,icao',
                // 'aircraft',
                'flightDelays',
                'airline:id,name',
                'chat_ssr',
                'flight_comm_ckin',
                'hrm_emp',
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,pax_y_actual,pax_a_actual,pax_c_actual,pax_inf_actual,std,atd,sta,ata,tdn'
            ]);

        $flights->whereIn('departure_airport_id', $handlingAirportIds);
        // Apply filters conditionally
        if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
            return redirect()->back()->with('alert', 'Airline selection is mandatory. Please select an airline.');
        }

        // if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
        // $flights->where('airline_id', $request->airlines_ids);
        // }
        if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
            $airlinesIds = is_array($request->airlines_ids) ? $request->airlines_ids : [$request->airlines_ids];
            $flights->whereIn('airline_id', $airlinesIds);
        }

        if ($request->has('airport_iata_code') && !empty($request->airport_iata_code && $request->airport_iata_code[0] !== null)) {
            $flights->whereHas('departureAirport', function ($query) use ($request) {
                $query->whereIn('iata_code', $request->airport_iata_code);
            });
        }

        if ($request->has('fromDate') && !empty($request->fromDate)) {
            $flights->where('flight_datetime', '>=', $request->fromDate);
        }

        if ($request->has('toDate') && !empty($request->toDate)) {
            $flights->where('flight_datetime', '<=', $request->toDate);
        }

        if ($request->has('year') && !empty($request->year)) {
            $flights->whereYear('flight_datetime', $request->year);
        }

        if ($request->has('month') && !empty($request->month)) {
            $flights->whereMonth('flight_datetime', $request->month);
        }

        if ($request->has('period') && !empty($request->period)) {
            $period = $request->period;

            // Handle Monthly
            if (str_contains($period, 'monthly')) {
                $flights->whereYear('flight_datetime', $request->year)
                    ->whereMonth('flight_datetime', $request->month);
            }

            // Handle Bi-Monthly 1-15
            if (str_contains($period, 'bi-monthly-1-15')) {
                $flights->whereBetween('flight_datetime', [
                    "{$request->year}-{$request->month}-01",
                    "{$request->year}-{$request->month}-15"
                ]);
            }

            // Handle Bi-Monthly 16-End of Month
            if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
                $endOfMonth = $matches[1];
                $flights->whereBetween('flight_datetime', [
                    "{$request->year}-{$request->month}-16",
                    "{$request->year}-{$request->month}-{$endOfMonth}"
                ]);
            }
        }
        // Now map over the results
        $data = $flights->get()->map(function ($flight) {
            $convertToMinutes = function ($delay_time) {
                if (preg_match('/^\d{4}$/', $delay_time)) {
                    $hours = (int)substr($delay_time, 0, 2);
                    $minutes = (int)substr($delay_time, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0; // Default to 0 if delay time is invalid
            };
            $flight_number = $flight->flight_info ?? '-';
            $flight_link = $flight_number;
            // Calculate the total delay by summing up all delays
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) use ($convertToMinutes) {
                return $convertToMinutes($delay->delay_date);
            });

            // Convert total delay minutes to hours (rounded to 2 decimal places)
            $totalDelayHours = $totalDelayMinutes / 60;

            // If there is no delay, return an empty string
            if ($totalDelayHours === 0) {
                $totalDelayHours = '';
            } else {
                // Otherwise, round to the nearest 0.25
                $totalDelayHours = round($totalDelayHours * 4) / 4;
            }



            // Get STA and ATA times
            $sta = $flight->flightSequence?->pairedFlight?->sta
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->sta)
                : null;

            $ata = $flight->flightSequence?->pairedFlight?->ata
                ? \Carbon\Carbon::parse($flight->flightSequence->pairedFlight->ata)
                : null;

            // Calculate late arrival minutes if both STA and ATA exist
            $lateArrivalMinutes = null;
            if ($sta && $ata && $ata->greaterThan($sta)) {
                $lateArrivalMinutes = $ata->diffInMinutes($sta);
            }

            // Format late arrival in "hours.minutes" format
            $lateArrivalHours = $lateArrivalMinutes !== null
                ? sprintf(
                    '%d.%02d',
                    intdiv($lateArrivalMinutes, 60),
                    $lateArrivalMinutes % 60
                )
                : null;

            // Sum all delay times (delay_date) and format as HH:mm
            $totalDelayMinutes = $flight->flightDelays->sum(function ($delay) {
                // Parse each delay_date (e.g., '0012') into minutes
                if (preg_match('/^\d{4}$/', $delay->delay_date)) {
                    $hours = (int)substr($delay->delay_date, 0, 2);
                    $minutes = (int)substr($delay->delay_date, 2, 2);
                    return ($hours * 60) + $minutes; // Convert to total minutes
                }
                return 0; // Skip invalid formats
            });

            // Convert total minutes to HH:mm format
            $totalDelayTime = $totalDelayMinutes > 0
                ? sprintf(
                    '%02d:%02d',
                    intdiv($totalDelayMinutes, 60), // Hours
                    $totalDelayMinutes % 60        // Minutes
                )
                : ''; // Show '' if total delay is 0 minutes

            return [
                'flight_datetime' => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('Y-m-d') : '',
                'departure_airport_code' => $flight->departureAirport->iata_code ?? '',
                'flight_info' =>  $flight_link,
                'ACR' => $flight->aircraft ? $flight->aircraft->icao_code : '',
                'aircraft_type' => $flight->aircraft?->aircraftType ? $flight->aircraft->aircraftType->icao : '',
                'fo' => $flight->flightSequence?->pairedFlight?->flight_info ?? '', // Only include flight_info of pairedFlight
                'statime' => $flight->flightSequence?->pairedFlight?->sta ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->sta)->format('H:i') : '',
                'atatime' => $flight->flightSequence?->pairedFlight?->ata ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->ata)->format('H:i') : '',
                'late_arrival_minutes' => $lateArrivalHours ?? '', // Late arrival formatted as "hours.minutes"
                'arrival_airport_code' => $flight->arrivalAirport->iata_code ?? '',
                'std'                    => $flight->std
                    ? (\Carbon\Carbon::parse($flight->std)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->std)->format('H:i')
                        : \Carbon\Carbon::parse($flight->std)->format('d H:i'))
                    : '',

                'atd'                    => $flight->atd
                    ? (\Carbon\Carbon::parse($flight->atd)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->atd)->format('H:i')
                        : \Carbon\Carbon::parse($flight->atd)->format('d H:i'))
                    : '',
                'delay_code' => $flight->flightDelays->pluck('delay_code')->implode('/'),
                'delay_type' => $flight->flightDelays->pluck('delay_type')->unique()->implode('/'),

                'delay_code_type' => $flight->flightDelays->map(function ($delay) {
                    return $delay->delay_type . ' ' .  $delay->delay_code; // Concatenate delay_code and delay_type
                })->implode(' / '), // Join the concatenated strings with " / "


                'delay_time_combined' => $flight->flightDelays->pluck('delay_date')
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


                'total_delay_time' => $totalDelayTime, // Total delay time in HH:mm

                // 'total_delay' => 'total_delay',
                'total_delay' => $totalDelayHours ? number_format($totalDelayHours, 2) : '', // Format the total delay in hours

                'total_pax_In' => (
                    (int) ($flight->flightSequence?->pairedFlight?->pax_y_actual ?? '')
                    + (int) ($flight->flightSequence?->pairedFlight?->pax_a_actual ?? '')
                    + (int) ($flight->flightSequence?->pairedFlight?->pax_c_actual ?? '')
                ),
                'pax_inf_fo' =>  (int) ($flight->flightSequence?->pairedFlight?->pax_inf_actual ?? 0),
                'pax_tra' => '',
                'inf' => '',
                'total_pax_out' => (
                    (int) ($flight->pax_y_actual ?? '')
                    + (int) ($flight->pax_a_actual ?? '')
                    + (int) ($flight->pax_c_actual ?? '')
                ),
                'pax_inf_actual' =>  (int) ($flight->pax_inf_actual ?? ''),
                'umnr_out_value' => $flight->chat_ssr?->ssr_name === 'UMNR'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'umnr_value' => $flight->chat_ssr?->ssr_name === 'UMNR'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'Mass_out_value' => $flight->chat_ssr?->ssr_name === 'MAAS'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'Mass_value' => $flight->chat_ssr?->ssr_name === 'MAAS'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'VIP_out_value' => $flight->chat_ssr?->ssr_name === 'VIP'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'VIP_value' => $flight->chat_ssr?->ssr_name === 'VIP'
                    ? $flight->chat_ssr->ssr_value
                    : null,
                'No_Of_Ckin' => $flight->flight_comm_ckin?->desk_no,
                'No_Of_Ckin_Staff' => $flight->flight_comm_ckin?->staff_no,
                'cancel_by_name' => $flight->hrm_emp?->name ?? '',
                'cancellation_received_at' => $flight->cancellation_received_at,
                'cancellation_reason' =>  $flight->cancellation_reason,
                'airline_name' => $flight->airline->name,
            ];
        })->sortBy('airline_name');

        // dd($data);

        if ($data->isEmpty()) {
            return redirect()->back()->with('alert', 'No data available for export.');
        }
        return Excel::download(new AirlineDataExport1($data), 'Billing_V1_data.xlsx');
    }

    // private function buildFlightQuery($filters)
    // {
    //     $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id');

    //     $flights = Flight::query()
    //         ->select([
    //             'flights.id',
    //             'flights.flight_datetime',
    //             'flights.flight_info',
    //             'flights.std',
    //             'flights.atd',
    //             'flights.airline_id',
    //             'flights.departure_airport_id',    // Needed for departureAirport
    //             'flights.arrival_airport_id',      // Needed for arrivalAirport
    //             'flights.aircraft_id',             // Needed for aircraft relationship
    //             'flights.pax_y_actual',            // Used in total_pax_out
    //             'flights.pax_a_actual',            // Used in total_pax_out
    //             'flights.pax_c_actual',            // Used in total_pax_out
    //             'flights.pax_inf_actual',          // Used in pax_inf_actual
    //             'flights.cancellation_received_at',
    //             'flights.cancellation_reason',
    //             'flights.updated_by_id'              // Needed for cancel_by_name
    //         ])
    //         ->with([
    //             'flightNumber:id,flight_number',
    //             'departureAirport:id,iata_code',
    //             'arrivalAirport:id,iata_code',
    //             'aircraft.aircraftType:id,icao',
    //             'flightDelays:id,flight_id,delay_code,delay_type,delay_date',
    //             'airline:id,name',
    //             'chat_ssr:id,flight_id,ssr_name,ssr_value',
    //             'flight_comm_ckin:id,flight_id,desk_no',
    //             'hrm_emp:id,name',
    //             'flightSequence:id,paired_id,flight_id',
    //             'flightSequence.pairedFlight:id,flight_info,pax_y_actual,pax_a_actual,pax_c_actual,pax_inf_actual,std,atd,sta,ata,tdn'
    //         ])
    //         ->join('airlines', 'flights.airline_id', '=', 'airlines.id') // Join airlines table

    //         ->whereIn('departure_airport_id', $handlingAirportIds)
    //         ->orderBy('airline_name'); // Order by the joined airline name

    //     if (!empty($filters['airlines_ids'])) {
    //         $airlinesIds = is_array($filters['airlines_ids']) ? $filters['airlines_ids'] : [$filters['airlines_ids']];
    //         $flights->whereIn('airline_id', $airlinesIds);
    //     }

    //     if (!empty($filters['airport_iata_code']) && $filters['airport_iata_code'][0] !== null) {
    //         $flights->whereHas('departureAirport', function ($query) use ($filters) {
    //             $query->whereIn('iata_code', $filters['airport_iata_code']);
    //         });
    //     }

    //     if (!empty($filters['fromDate'])) {
    //         $flights->where('flight_datetime', '>=', $filters['fromDate']);
    //     }

    //     if (!empty($filters['toDate'])) {
    //         $flights->where('flight_datetime', '<=', $filters['toDate']);
    //     }

    //     if (!empty($filters['year'])) {
    //         $flights->whereYear('flight_datetime', $filters['year']);
    //     }

    //     if (!empty($filters['month'])) {
    //         $flights->whereMonth('flight_datetime', $filters['month']);
    //     }

    //     if (!empty($filters['period'])) {
    //         $period = $filters['period'];

    //         if (str_contains($period, 'monthly')) {
    //             $flights->whereYear('flight_datetime', $filters['year'])
    //                 ->whereMonth('flight_datetime', $filters['month']);
    //         }

    //         if (str_contains($period, 'bi-monthly-1-15')) {
    //             $flights->whereBetween('flight_datetime', [
    //                 "{$filters['year']}-{$filters['month']}-01",
    //                 "{$filters['year']}-{$filters['month']}-15"
    //             ]);
    //         }

    //         if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
    //             $endOfMonth = $matches[1];
    //             $flights->whereBetween('flight_datetime', [
    //                 "{$filters['year']}-{$filters['month']}-16",
    //                 "{$filters['year']}-{$filters['month']}-{$endOfMonth}"
    //             ]);
    //         }
    //     }

    //     return $flights;
    // }
}
