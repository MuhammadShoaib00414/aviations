<?php

namespace App\Http\Controllers\Occ;

use DateTime;
use Exception;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use InvalidArgumentException;

use Illuminate\Support\Carbon;
use App\Exports\DailyFhrExport;
use App\Exports\WeeklyFhrExport;
use App\Exports\MonthlyFhrExport;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Support\Facades\Auth;

use function Laravel\Prompts\select;
use Maatwebsite\Excel\Facades\Excel;

class MonthlyStaticsController extends Controller
{

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }



    public function index(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        // Save User Page Activity

        $module = Module::where('name', 'Monthly Statics')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $handling = DB::table('airports')
            ->whereIn('id', $AuthEmployeeAirportIds)
            ->select('id', 'iata_code', 'icao_code')
            ->where('handling_airport', 1)
            ->get();
        $airlines = DB::table('airline')
            ->where('deleted_at', null)
            ->whereIn('id', $AuthEmployeeAirlineIds)
            ->select('id', 'name', 'icao', 'iata')
            ->get();
        return view('pages.apps.occ.monthly-statics', [
            'handling' => $handling,
            'airlines' => $airlines,
        ]);
    }

    public function getMonthlyStaticsData(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');
        if (!$request->has('airlines_ids') || empty($request->airlines_ids)) {
            return response()->json([
                'error' => true,
                'message' => 'Airline selection is mandatory. Please select an airline.'
            ], 400);
        }
        $flights = Flight::query()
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
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,pax_y_actual,pax_a_actual,pax_c_actual,pax_inf_actual,std,atd,sta,ata,tdn'
            ]);

        $flights->whereIn('departure_airport_id', $handlingAirportIds);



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

        // Now map over the results
        $flightsData = $flights->get()->map(function ($flight) {
            $flight_number = $flight->flight_info ?? '-';
            $flight_link = '<a class="d-inline-block w-45px" href="/flight-tracker-history/' . $flight->id . '" target="_blank">' . $flight_number . '</a>';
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
                // 'late_arrival_minutes'   => $lateArrivalHours ?? '', // Late arrival formatted as "hours.minutes"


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
                // 'pax_tra' => '',
                // 'inf' => '',
                'total_pax_out' => (
                    isset($flight->pax_y_actual, $flight->pax_a_actual, $flight->pax_c_actual)
                    ? ((int) $flight->pax_y_actual
                        + (int) $flight->pax_a_actual
                        + (int) $flight->pax_c_actual)
                    : ''
                ),
                'pax_inf_actual'             => isset($flight->pax_inf_actual)
                    ? (int) $flight->pax_inf_actual
                    : '',
                'baggage_pcs'               => isset($flight->baggage_pcs)
                    ? (int) $flight->baggage_pcs
                    : '',
                'baggage'                   => isset($flight->baggage)
                    ? (int) $flight->baggage
                    : '',
                'baggage_pcs_in'            => $flight->flightSequence?->pairedFlight?->baggage_pcs ?? '',

                'baggage_in'                => isset($flight->flightSequence?->pairedFlight?->baggage)
                    ? (int) $flight->flightSequence?->pairedFlight?->baggage
                    : '',
                'cargo_pcs'                 => isset($flight->cargo_pcs)
                    ? (int) $flight->cargo_pcs
                    : '',
                'cargo'                     => isset($flight->cargo) ?
                    (int) $flight->cargo :
                    '',
                'cargo_pcs_in'              => isset($flight->flightSequence?->pairedFlight?->cargo_pcs)
                    ? (int) $flight->flightSequence?->pairedFlight?->cargo_pcs
                    : '',
                'cargo_in'                     => isset($flight->flightSequence?->pairedFlight?->cargo) ?
                    (int) $flight->flightSequence?->pairedFlight?->cargo :
                    '',
                'No_Of_Ckin'                => $flight->flight_comm_ckin?->desk_no,
            ];
        });

        return response()->json([
            'data' => $flightsData,
        ]);
    }
    public function getAvailablePeriods(Request $request, $id)
    {

        if (
            (!$request->filled('fromDate') || !$request->filled('toDate')) &&
            (!$request->filled('year') || !$request->filled('month'))
        ) {
            return response()->json([], 200);
        }

        $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id');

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
            ])->whereIn('departure_airport_id', $handlingAirportIds)
            ->where('airline_id', $id);

        // Apply filters if any
        if ($request->has('fromDate') && !empty($request->fromDate)) {
            $flights->where('flight_datetime', '>=', $request->fromDate);
        }
        if ($request->has('toDate') && !empty($request->toDate)) {
            $flights->where('flight_datetime', '<=', $request->toDate . ' 23:59:59');
        }
        if ($request->has('year') && !empty($request->year)) {
            $flights->whereIn(DB::raw('YEAR(flight_datetime)'), $request->year);
        }
        if ($request->has('month') && !empty($request->month)) {
            $flights->whereIn(DB::raw('MONTH(flight_datetime)'), $request->month);
        }
        $availablePeriods = [
            'days' => $flights->selectRaw('DAYOFWEEK(flight_datetime) as day')
                ->groupBy('day')
                ->orderBy('day')
                ->pluck('day')
                ->unique()
                ->values(),

            'weeks' => $flights->selectRaw('YEAR(flight_datetime) as year, WEEK(flight_datetime, 1) as week')
                ->groupBy('year', 'week')
                ->orderBy('year') // Sort by year first
                ->orderBy('week') // Then sort by week within each year
                ->get()
                ->map(fn($item) => "Week {$item->week}, {$item->year}")
                ->unique()
                ->values(),

            'months' => $flights->selectRaw('MONTHNAME(flight_datetime) as month, MONTH(flight_datetime) as month_number, YEAR(flight_datetime) as year')
                ->groupBy('month', 'month_number', 'year')
                ->orderBy('year')
                ->orderBy('month_number')
                ->get()
                ->map(fn($item) => [
                    'name' => "{$item->month} {$item->year}",
                    'month_number' => $item->month_number,
                    'year' => $item->year
                ])
                ->unique()
                ->values(),

            'quarters' => $flights->selectRaw('QUARTER(flight_datetime) as quarter, YEAR(flight_datetime) as year')
                ->groupBy('quarter', 'year')
                ->orderBy('year')
                ->orderBy('quarter')
                ->get()
                ->map(fn($item) => [
                    'name' => "Q{$item->quarter} ({$this->getQuarterMonths($item->quarter)}) {$item->year}",
                    'quarter' => $item->quarter,
                    'year' => $item->year
                ])
                ->unique()
                ->values(),

            'years' => $flights->selectRaw('YEAR(flight_datetime) as year')
                ->groupBy('year')
                ->orderBy('year')
                ->pluck('year')
                ->unique()
                ->values(),
        ];


        return response()->json($availablePeriods);
    }
    private function getQuarterMonths($quarter)
    {
        return match ($quarter) {
            1 => "Jan-Mar",
            2 => "Apr-Jun",
            3 => "Jul-Sep",
            4 => "Oct-Dec",
        };
    }
    public function getAirlineFHRData(Request $request, $id)
    {
        $filters = [
            'fromDate' => $request->fromDate,
            'toDate' => $request->toDate,
            'year' => $request->year,
            'month' => $request->month,
            'yearly' => $request->yearly,
            'monthly' => $request->monthly,
            'quarterly' => $request->quarterly,
            'weekly' => $request->weekly,
            'daily' => $request->daily,
            'singleyear' => $request->singleyear,
            'airlines_ids' => $request->airlines_ids,
            'airport_iata' => $request->airport_iata,
            'singlemonth' => $request->singlemonth,
        ];
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');

        $flights = Flight::query()
            ->where(function ($query) use ($AuthEmployeeAirportIds) {
                $query->whereIn('departure_airport_id', $AuthEmployeeAirportIds)
                    ->orWhereIn('arrival_airport_id', $AuthEmployeeAirportIds);
            })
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
            ])->whereIn('departure_airport_id', $handlingAirportIds)
            ->where('airline_id', $id);



        if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
            $airlinesIds = is_array($request->airlines_ids) ? $request->airlines_ids : [$request->airlines_ids];
            $flights->whereIn('airline_id', $airlinesIds);
        }

        if ($request->has('airport_iata') && !empty($request->airport_iata)) {
            $flights->whereHas('departureAirport', function ($query) use ($request) {
                $query->whereIn('iata_code', $request->airport_iata);
            });
        }

        if ($request->has('fromDate') && !empty($request->fromDate)) {
            $flights->where('flight_datetime', '>=', $request->fromDate);
        }

        if (empty(array_filter($filters))) {
            $yesterday = date('Y-m-d 00:00:00', strtotime('-1 day'));
            $today = date('Y-m-d 23:59:59', strtotime('-1 day'));

            $flights->whereBetween('flight_datetime', [$yesterday, $today]);
        }

        if ($request->has('toDate') && !empty($request->toDate)) {
            $toDate = Carbon::parse($request->toDate)->endOfDay();
            $flights->where('flight_datetime', '<=', $toDate);
        }
        if ($request->has('year') && !empty($request->year)) {
            $flights->whereIn(DB::raw('YEAR(flight_datetime)'), $request->year);
        }

        if ($request->has('singleyear') && !empty($request->singleyear)) {
            $flights->whereYear('flight_datetime', $request->singleyear);
        }

        if ($request->has('month') && !empty($request->month)) {
            $flights->whereIn(DB::raw('MONTH(flight_datetime)'), $request->month);
        }
        if ($request->has('singlemonth') && !empty($request->singlemonth)) {
            $flights->whereMonth('flight_datetime', $request->singlemonth);
        }

        if ($request->has('monthly') && !empty($request->monthly)) {
            $flights->whereMonth('flight_datetime', $request->monthly);
        }

        // if ($request->has('monthly') && $request->has('singleyear')) {
        //     $flights->whereMonth('flight_datetime', $request->monthly)
        //             ->whereYear('flight_datetime', $request->singleyear);
        // }

        if ($request->has('yearly') && !empty($request->yearly)) {
            $flights->whereYear('flight_datetime', $request->yearly);
        }

        if ($request->filled('quarterly') && $request->filled('singleyear')) {
            $quarters = [
                1 => [1, 2, 3],
                2 => [4, 5, 6],
                3 => [7, 8, 9],
                4 => [10, 11, 12],
            ];

            if (isset($quarters[$request->quarterly])) {
                $flights->whereIn(DB::raw('MONTH(flight_datetime)'), $quarters[$request->quarterly])
                    ->whereYear('flight_datetime', $request->singleyear);
            }
        }
        if ($request->has('weekly') && !empty($request->weekly)) {
            $year = $request->singleyear ?? date('Y', strtotime($request->fromDate));
            $weekNumber = $request->weekly;

            // Calculate the start and end dates of the week
            $startOfWeek = date('Y-m-d', strtotime("{$year}-01-01 + " . ($weekNumber - 1) . " weeks"));
            $endOfWeek = date('Y-m-d', strtotime($startOfWeek . " +6 days"));

            // Filter flights between the start and end dates of the week
            $flights->whereBetween('flight_datetime', [$startOfWeek, $endOfWeek]);
        }

        if ($request->has('weekly') && !empty($request->weekly)) {
            $year = $request->singleyear ?? date('Y', strtotime($request->fromDate));
            $weekNumber = $request->weekly;

            $startOfWeek = date('Y-m-d', strtotime("{$year}-01-01 + " . ($weekNumber - 1) . " weeks"));
            $endOfWeek = date('Y-m-d', strtotime($startOfWeek . " +6 days"));

            $flights->whereBetween('flight_datetime', [$startOfWeek, $endOfWeek]);
        }

        if ($request->has('daily') && !empty($request->daily)) {
            $flights->whereRaw('DAYOFWEEK(flight_datetime) = ?', [$request->daily]);
        }
        // $flights->whereRaw('DAY(flight_datetime) = ?', [$request->daily]);


        // Now map over the results
        $flightsData = $flights->get()->map(function ($flight) {
            $flight_number = $flight->flight_info ?? '-';
            $flight_link = '<a class="d-inline-block w-45px" href="/flight-tracker-history/' . $flight->id . '" target="_blank">' . $flight_number . '</a>';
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
                'id'                     => $flight->id,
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
                // 'late_arrival_minutes'   => $lateArrivalHours ?? '', // Late arrival formatted as "hours.minutes"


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
                // 'pax_tra' => '',
                // 'inf' => '',
                'total_pax_out' => (
                    isset($flight->pax_y_actual, $flight->pax_a_actual, $flight->pax_c_actual)
                    ? ((int) $flight->pax_y_actual
                        + (int) $flight->pax_a_actual
                        + (int) $flight->pax_c_actual)
                    : ''
                ),
                'pax_inf_actual'             => isset($flight->pax_inf_actual)
                    ? (int) $flight->pax_inf_actual
                    : '',
                'baggage_pcs'               => isset($flight->baggage_pcs)
                    ? (int) $flight->baggage_pcs
                    : '',
                'baggage'                   => isset($flight->baggage)
                    ? (int) $flight->baggage
                    : '',
                'baggage_pcs_in'            => $flight->flightSequence?->pairedFlight?->baggage_pcs ?? '',

                'baggage_in'                => isset($flight->flightSequence?->pairedFlight?->baggage)
                    ? (int) $flight->flightSequence?->pairedFlight?->baggage
                    : '',
                'cargo_pcs'                 => isset($flight->cargo_pcs)
                    ? (int) $flight->cargo_pcs
                    : '',
                'cargo'                     => isset($flight->cargo) ?
                    (int) $flight->cargo :
                    '',
                'cargo_pcs_in'              => isset($flight->flightSequence?->pairedFlight?->cargo_pcs)
                    ? (int) $flight->flightSequence?->pairedFlight?->cargo_pcs
                    : '',
                'cargo_in'                     => isset($flight->flightSequence?->pairedFlight?->cargo) ?
                    (int) $flight->flightSequence?->pairedFlight?->cargo :
                    '',
                'No_Of_Ckin'                => $flight->flight_comm_ckin?->desk_no,
                'fhr'                       => null
            ];
        });

        // dd($flightsData);
        return response()->json([
            'data' => $flightsData,
        ]);
    }

    public function getAirlineFHRDataExport(Request $request, $id)
    {
        // dd($id);
        // dd($request->all());
        $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id');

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
            ])->whereIn('departure_airport_id', $handlingAirportIds)
            ->where('airline_id', $id);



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
            $toDate = Carbon::parse($request->toDate)->endOfDay();
            $flights->where('flight_datetime', '<=', $toDate);
        }
        if ($request->has('year') && !empty($request->year)) {
            $flights->whereYear('flight_datetime', $request->year);
        }

        if ($request->has('month') && !empty($request->month)) {
            $flights->whereMonth('flight_datetime', $request->month);
        }

        // Now map over the results
        $data = $flights->get()->map(function ($flight) {
            $flight_number = $flight->flight_info ?? '-';
            $flight_link = '<a class="d-inline-block w-45px" href="/flight-tracker-history/' . $flight->id . '" target="_blank">' . $flight_number . '</a>';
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
                'id'                     => $flight->id,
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
                // 'late_arrival_minutes'   => $lateArrivalHours ?? '', // Late arrival formatted as "hours.minutes"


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
                // 'pax_tra' => '',
                // 'inf' => '',
                'total_pax_out' => (
                    isset($flight->pax_y_actual, $flight->pax_a_actual, $flight->pax_c_actual)
                    ? ((int) $flight->pax_y_actual
                        + (int) $flight->pax_a_actual
                        + (int) $flight->pax_c_actual)
                    : ''
                ),
                'pax_inf_actual'             => isset($flight->pax_inf_actual)
                    ? (int) $flight->pax_inf_actual
                    : '',
                'baggage_pcs'               => isset($flight->baggage_pcs)
                    ? (int) $flight->baggage_pcs
                    : '',
                'baggage'                   => isset($flight->baggage)
                    ? (int) $flight->baggage
                    : '',
                'baggage_pcs_in'            => $flight->flightSequence?->pairedFlight?->baggage_pcs ?? '',

                'baggage_in'                => isset($flight->flightSequence?->pairedFlight?->baggage)
                    ? (int) $flight->flightSequence?->pairedFlight?->baggage
                    : '',
                'cargo_pcs'                 => isset($flight->cargo_pcs)
                    ? (int) $flight->cargo_pcs
                    : '',
                'cargo'                     => isset($flight->cargo) ?
                    (int) $flight->cargo :
                    '',
                'cargo_pcs_in'              => isset($flight->flightSequence?->pairedFlight?->cargo_pcs)
                    ? (int) $flight->flightSequence?->pairedFlight?->cargo_pcs
                    : '',
                'cargo_in'                     => isset($flight->flightSequence?->pairedFlight?->cargo) ?
                    (int) $flight->flightSequence?->pairedFlight?->cargo :
                    '',
                'No_Of_Ckin'                => $flight->flight_comm_ckin?->desk_no,
                'fhr'                       => 'FHR'
            ];
        });

        if ($data->isEmpty()) {
            return redirect()->back()->with('alert', 'No data available for export.');
        }
        return Excel::download(new MonthlyFhrExport($data), 'Fhr_Month_V2_data.xlsx');
    }

    public function getAirlineFHRDataWeeklyExport(Request $request, $id)
    {
        // dd($request->all());
        $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id');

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
            ])->whereIn('departure_airport_id', $handlingAirportIds)
            ->where('airline_id', $id);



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
            $toDate = Carbon::parse($request->toDate)->endOfDay();
            $flights->where('flight_datetime', '<=', $toDate);
        }
        if ($request->has('year') && !empty($request->year)) {
            $flights->whereYear('flight_datetime', $request->year);
        }

        if ($request->has('month') && !empty($request->month)) {
            $flights->whereMonth('flight_datetime', $request->month);
        }


        // Now map over the results
        $data = $flights->get()->map(function ($flight) {
            $flight_number = $flight->flight_info ?? '-';
            $flight_link = '<a class="d-inline-block w-45px" href="/flight-tracker-history/' . $flight->id . '" target="_blank">' . $flight_number . '</a>';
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
                'id'                     => $flight->id,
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
                // 'late_arrival_minutes'   => $lateArrivalHours ?? '', // Late arrival formatted as "hours.minutes"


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
                // 'pax_tra' => '',
                // 'inf' => '',
                'total_pax_out' => (
                    isset($flight->pax_y_actual, $flight->pax_a_actual, $flight->pax_c_actual)
                    ? ((int) $flight->pax_y_actual
                        + (int) $flight->pax_a_actual
                        + (int) $flight->pax_c_actual)
                    : ''
                ),
                'pax_inf_actual'             => isset($flight->pax_inf_actual)
                    ? (int) $flight->pax_inf_actual
                    : '',
                'baggage_pcs'               => isset($flight->baggage_pcs)
                    ? (int) $flight->baggage_pcs
                    : '',
                'baggage'                   => isset($flight->baggage)
                    ? (int) $flight->baggage
                    : '',
                'baggage_pcs_in'            => $flight->flightSequence?->pairedFlight?->baggage_pcs ?? '',

                'baggage_in'                => isset($flight->flightSequence?->pairedFlight?->baggage)
                    ? (int) $flight->flightSequence?->pairedFlight?->baggage
                    : '',
                'cargo_pcs'                 => isset($flight->cargo_pcs)
                    ? (int) $flight->cargo_pcs
                    : '',
                'cargo'                     => isset($flight->cargo) ?
                    (int) $flight->cargo :
                    '',
                'cargo_pcs_in'              => isset($flight->flightSequence?->pairedFlight?->cargo_pcs)
                    ? (int) $flight->flightSequence?->pairedFlight?->cargo_pcs
                    : '',
                'cargo_in'                     => isset($flight->flightSequence?->pairedFlight?->cargo) ?
                    (int) $flight->flightSequence?->pairedFlight?->cargo :
                    '',
                'No_Of_Ckin'                => $flight->flight_comm_ckin?->desk_no,
            ];
        });

        // $threeMonthsAgo = Carbon::now()->subMonths(3);
        // $data = $data->filter(function ($item) use ($threeMonthsAgo) {
        //     return Carbon::parse($item['flight_datetime'])->gte($threeMonthsAgo); // gte = greater than or equal to
        // });
        if ($data->isEmpty()) {
            return redirect()->back()->with('alert', 'No data available for export.');
        }
        return Excel::download(new WeeklyFhrExport($data), 'Fhr_Weekly_V2_data.xlsx');
    }

    public function getAirlineFHRDataDailyExport(Request $request, $id)
    {
        try {
            // dd($request->all());
            $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id');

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
                ])->whereIn('departure_airport_id', $handlingAirportIds)
                ->where('airline_id', $id);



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
                $toDate = Carbon::parse($request->toDate)->endOfDay();
                $flights->where('flight_datetime', '<=', $toDate);
            }
            if ($request->has('year') && !empty($request->year)) {
                $flights->whereYear('flight_datetime', $request->year);
            }

            if ($request->has('month') && !empty($request->month)) {
                $flights->whereMonth('flight_datetime', $request->month);
            }


            // Now map over the results
            $data = $flights->get()->map(function ($flight) {
                $flight_number = $flight->flight_info ?? '-';
                $flight_link = '<a class="d-inline-block w-45px" href="/flight-tracker-history/' . $flight->id . '" target="_blank">' . $flight_number . '</a>';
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
                    'id'                     => $flight->id,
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
                    // 'late_arrival_minutes'   => $lateArrivalHours ?? '', // Late arrival formatted as "hours.minutes"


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
                    // 'pax_tra' => '',
                    // 'inf' => '',
                    'total_pax_out' => (
                        isset($flight->pax_y_actual, $flight->pax_a_actual, $flight->pax_c_actual)
                        ? ((int) $flight->pax_y_actual
                            + (int) $flight->pax_a_actual
                            + (int) $flight->pax_c_actual)
                        : ''
                    ),
                    'pax_inf_actual'             => isset($flight->pax_inf_actual)
                        ? (int) $flight->pax_inf_actual
                        : '',
                    'baggage_pcs'               => isset($flight->baggage_pcs)
                        ? (int) $flight->baggage_pcs
                        : '',
                    'baggage'                   => isset($flight->baggage)
                        ? (int) $flight->baggage
                        : '',
                    'baggage_pcs_in'            => $flight->flightSequence?->pairedFlight?->baggage_pcs ?? '',

                    'baggage_in'                => isset($flight->flightSequence?->pairedFlight?->baggage)
                        ? (int) $flight->flightSequence?->pairedFlight?->baggage
                        : '',
                    'cargo_pcs'                 => isset($flight->cargo_pcs)
                        ? (int) $flight->cargo_pcs
                        : '',
                    'cargo'                     => isset($flight->cargo) ?
                        (int) $flight->cargo :
                        '',
                    'cargo_pcs_in'              => isset($flight->flightSequence?->pairedFlight?->cargo_pcs)
                        ? (int) $flight->flightSequence?->pairedFlight?->cargo_pcs
                        : '',
                    'cargo_in'                     => isset($flight->flightSequence?->pairedFlight?->cargo) ?
                        (int) $flight->flightSequence?->pairedFlight?->cargo :
                        '',
                    'No_Of_Ckin'                => $flight->flight_comm_ckin?->desk_no,
                ];
            })->sortBy('flight_datetime');

            // $threeMonthsAgo = Carbon::now()->subMonths(3);
            // $data = $data->filter(function ($item) use ($threeMonthsAgo) {
            //     return Carbon::parse($item['flight_datetime'])->gte($threeMonthsAgo); // gte = greater than or equal to
            // });
            if ($data->isEmpty()) {
                return redirect()->back()->with('alert', 'No data available for export.');
            }
            return Excel::download(new DailyFhrExport($data), 'Fhr_Daily_V2_data.xlsx');
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->with('alert', 'The date range cannot exceed 31 days.');
        }
    }
}
