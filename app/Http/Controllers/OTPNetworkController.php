<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Aircraft;
use App\Models\Admin\FlightStaff;
use App\Models\Admin\AircraftType;
use App\Models\Admin\FlightDelays;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\FlightSequences;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Support\Facades\Auth;

class OTPNetworkController extends Controller
{

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }


    // OTP Network
    public function otpNetworkReport(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('id', 'iata', 'icao', 'name')->orderby('name', 'asc')->get();
        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->select('id', 'icao_code', 'iata_code')->get();
        $itineraries = Flight::whereNotNull('itinerary')->distinct()->pluck('itinerary');
        $flights = Flight::select('id', 'flight_datetime', 'flight_info', 'itinerary')
            ->where('status', 'Active')
            ->whereNotNull('airline_id')
            ->whereNull('deleted_at')
            ->whereExists(function ($subQuery) {
                $subQuery->selectRaw(1)
                    ->from('airline_otp_settings')
                    ->whereColumn('airline_otp_settings.airline_id', 'flights.airline_id')
                    ->where(function ($inner) {
                        $inner->whereColumn('airline_otp_settings.airport_id', 'flights.departure_airport_id')
                            ->orWhereColumn('airline_otp_settings.airport_id', 'flights.arrival_airport_id');
                    })
                    ->where(function ($inner) {
                        $inner->where('airline_otp_settings.otp_data', true)
                            ->orWhere(function ($q) {
                                $q->where('airline_otp_settings.call_sign_operator', true)
                                    ->whereRaw("flights.call_sign LIKE CONCAT(airline_otp_settings.call_sign, '%')");
                            });
                    });
            })
            ->get();

        // Save User Page Activity

        $module = Module::where('name', 'Networks')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        return view(
            'pages.apps.occ.punctuality.otp-network',
            compact('airlines', 'airports', 'itineraries', 'flights')
        );
    }

    // Filter Otp Network Data
    public function filterOTPNetworkData(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        // Save User Page Activity

        $module = Module::where('name', 'Networks Dashboard')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'otp-network-report/dashboard',
        ]);



        $airlines = $request->input('airline', []);
        $airports = $request->input('airport', []);
        $type = $request->get('type');

        $startDate = null;
        $endDate = null;

        $handlingAirports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)
            ->get(['id', 'iata_code'])
            ->keyBy('id');

        $handlingAirportIds = $handlingAirports->keys()->toArray();
        $airportData = $handlingAirports->mapWithKeys(fn($airport) => [
            $airport->id => [
                'airport_iata' => $airport->iata_code,
                'on_time' => 0,
                'within_15_mins' => 0,
                'within_30_mins' => 0,
                'within_60_mins' => 0,
                'above_60_mins' => 0,
                'total_flights' => 0,
                'other' => 0,
            ]
        ])->toArray();


        $query = Flight::where('status', 'Active')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereNotNull('airline_id')
            ->whereNull('deleted_at')
            ->whereNull('deleted_at')
            ->whereExists(function ($subQuery) {
                $subQuery->selectRaw(1)
                    ->from('airline_otp_settings')
                    ->whereColumn('airline_otp_settings.airline_id', 'flights.airline_id')
                    ->where(function ($inner) {
                        $inner->whereColumn('airline_otp_settings.airport_id', 'flights.departure_airport_id')
                            ->orWhereColumn('airline_otp_settings.airport_id', 'flights.arrival_airport_id');
                    })
                    ->where(function ($inner) {
                        $inner->where('airline_otp_settings.otp_data', true)
                            ->orWhere(function ($q) {
                                $q->where('airline_otp_settings.call_sign_operator', true)
                                    ->whereRaw("flights.call_sign LIKE CONCAT(airline_otp_settings.call_sign, '%')");
                            });
                    });
            });

        if (!empty($airlines) && !in_array('select-all', $airlines)) {
            $query->whereIn('airline_id', $airlines);
        }

        if (!empty($airports) && !in_array('select-all', $airports)) {
            $query->where(
                fn($q) => $q
                    ->whereIn('departure_airport_id', $airports)
                    ->orWhereIn('arrival_airport_id', $airports)
            );
        }

        if ($request->filled('itinerary')) {
            $query->whereIn('itinerary', $request->get('itinerary'));
        }

        if ($type === 'Departure') {
            $query->whereIn('departure_airport_id', $handlingAirportIds);
        } elseif ($type === 'Arrival') {
            $query->whereIn('arrival_airport_id', $handlingAirportIds);
        } else {
            $query->where(function ($q) use ($handlingAirportIds) {
                $q->whereIn('departure_airport_id', $handlingAirportIds)
                    ->orWhereIn('arrival_airport_id', $handlingAirportIds);
            });
        }


        if ($request->filled('period')) {
            $period = $request->get('period');
            $dateFrom = null;
            $dateTo = null;

            if (preg_match('/bi-monthly-(\d+)-(\d+)-(\d+)-(\d+)/', $period, $matches)) {
                // Extracting values from request
                $startDay = intval($matches[1]); // 1
                $endDay = intval($matches[2]);   // 15
                $year = intval($matches[3]);     // 2025
                $month = intval($matches[4]);    // 1 (January)

                // Creating date range
                $dateFrom = Carbon::create($year, $month, $startDay)->startOfDay();
                $dateTo = Carbon::create($year, $month, $endDay)->endOfDay();
            }

            if ($dateFrom && $dateTo) {
                $query->whereBetween('flight_datetime', [$dateFrom, $dateTo]);
            }
        }


        if ($request->filled('year') && $request->filled('month')) {
            // Year & Month Selected: Get first and last day of the month
            $year = $request->input('year');
            $month = $request->input('month');

            $startDate = Carbon::createFromDate($year, $month, 1)->startOfDay();
            $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->endOfDay();
        } elseif ($request->filled('year')) {

            $year = $request->input('year');

            $startDate = Carbon::createFromDate($year, 1, 1)->startOfDay();
            $endDate = Carbon::createFromDate($year, 12, 31)->endOfDay();
        } elseif ($request->filled('date_from') && $request->filled('date_to')) {
            // Date Range Selected
            $startDate = Carbon::parse($request->input('date_from'))->startOfDay();
            $endDate = Carbon::parse($request->input('date_to'))->endOfDay();
        }

        if ($startDate && $endDate) {
            $query->whereBetween('flight_datetime', [$startDate, $endDate]);
        }

        $flightData = $query->get(['id', 'departure_airport_id', 'arrival_airport_id', 'airline_id', 'atd', 'std', 'ata', 'sta']);

        foreach ($flightData as $flight) {

            $departureAirportId = $flight->departure_airport_id;
            $arrivalAirportId = $flight->arrival_airport_id;

            if ($type === 'Departure' || $type === 'All') {
                if (in_array($departureAirportId, $handlingAirportIds)) {
                    $actualTime = $flight->atd ? Carbon::parse($flight->atd) : null;
                    $scheduledTime = $flight->std ? Carbon::parse($flight->std) : null;
                    if (!$actualTime || !$scheduledTime) {
                        $airportData[$departureAirportId]['other']++;
                        continue;
                    }
                    $this->calculateTimeCategories(
                        $actualTime,
                        $scheduledTime,
                        $airportData[$departureAirportId]['on_time'],
                        $airportData[$departureAirportId]['within_15_mins'],
                        $airportData[$departureAirportId]['within_30_mins'],
                        $airportData[$departureAirportId]['within_60_mins'],
                        $airportData[$departureAirportId]['above_60_mins']
                    );
                    $airportData[$departureAirportId]['total_flights']++;
                }
            }

            if ($type === 'Arrival' || $type === 'All') {
                if (in_array($arrivalAirportId, $handlingAirportIds)) {
                    $actualTime = $flight->ata ? Carbon::parse($flight->ata) : null;
                    $scheduledTime = $flight->sta ? Carbon::parse($flight->sta) : null;
                    if (!$actualTime || !$scheduledTime) {
                        $airportData[$arrivalAirportId]['other']++;
                        continue;
                    }
                    $this->calculateTimeCategories(
                        $actualTime,
                        $scheduledTime,
                        $airportData[$arrivalAirportId]['on_time'],
                        $airportData[$arrivalAirportId]['within_15_mins'],
                        $airportData[$arrivalAirportId]['within_30_mins'],
                        $airportData[$arrivalAirportId]['within_60_mins'],
                        $airportData[$arrivalAirportId]['above_60_mins']
                    );
                    $airportData[$arrivalAirportId]['total_flights']++;
                }
            }
        }


        // Calculate the Punctuality Table data
        $formattedData = [];
        $totalFlights = max(array_sum(array_column($airportData, 'total_flights')), 1); // Total flights across all airports

        $other =  array_sum(array_column($airportData, 'other'));

        $formattedData = [
            [
                'time_category' => 'On-Time',
                'count' => array_sum(array_column($airportData, 'on_time')),
                'percentage' => round((array_sum(array_column($airportData, 'on_time')) / $totalFlights) * 100, 2),
            ],
            [
                'time_category' => 'Within 15 mins',
                'count' => array_sum(array_column($airportData, 'within_15_mins')),
                'percentage' => round((array_sum(array_column($airportData, 'within_15_mins')) / $totalFlights) * 100, 2),
            ],
            [
                'time_category' => 'Within 30 mins',
                'count' => array_sum(array_column($airportData, 'within_30_mins')),
                'percentage' => round((array_sum(array_column($airportData, 'within_30_mins')) / $totalFlights) * 100, 2),
            ],
            [
                'time_category' => 'Within 60 mins',
                'count' => array_sum(array_column($airportData, 'within_60_mins')),
                'percentage' => round((array_sum(array_column($airportData, 'within_60_mins')) / $totalFlights) * 100, 2),
            ],
            [
                'time_category' => 'Above 60 mins',
                'count' => array_sum(array_column($airportData, 'above_60_mins')),
                'percentage' => round((array_sum(array_column($airportData, 'above_60_mins')) / $totalFlights) * 100, 2),
            ],

        ];



        // Create chart data
        $labels = array_column($formattedData, 'time_category');
        $series = array_column($formattedData, 'percentage');
        $counts = array_column($formattedData, 'count');




        // Get Delay Data
        $flightIds = $flightData->pluck('id')->toArray();;

        $delays = FlightDelays::whereIn('flight_id', $flightIds)
            ->select('delay_type', 'delay_code', 'delay_date')
            ->get();

        $grouped = [];
        $totalSeconds = 0; // Initialize total seconds for percentage calculation

        foreach ($delays as $delay) {
            $code = $delay->delay_type . ' ' . $delay->delay_code;

            // Check if the delay_date is a valid time format (you may want to handle empty or invalid cases)
            $delayTime = strtotime($delay->delay_date); // Convert delay_date to a timestamp

            // Convert the time to seconds
            $seconds = ($delayTime !== false) ? $delayTime : 0;

            if (!isset($grouped[$code])) {
                $grouped[$code] = [
                    'code' => $code,
                    'reason' => '-', // Add your reason logic if needed
                    'count' => 0,
                    'duration' => 0,
                ];
            }

            // Increment count and add the duration in seconds
            $grouped[$code]['count'] += 1;
            $grouped[$code]['duration'] += $seconds;

            // Add to total seconds for percentage calculation
            $totalSeconds += $seconds;
        }

        $delaySummary = collect($grouped)
            ->sortByDesc('duration')
            ->take(7)
            ->map(function ($item) use ($totalSeconds) {
                return [
                    'code' => $item['code'],
                    'reason' => $item['reason'],
                    'count' => $item['count'],
                    'duration' => gmdate('H:i', $item['duration']),
                    'percentage' => $totalSeconds > 0 ? round(($item['duration'] / $totalSeconds) * 100, 1) . '%' : '0%',
                ];
            })->values();


        // Delay Graph Data

        $topFiveDelays = $delaySummary->take(5);
        $remainingDelays = $delaySummary->skip(5);

        // Calculate "Others" totals
        $othersCount = $remainingDelays->sum('count');
        $othersDurationSeconds = $remainingDelays->sum(function ($item) {
            $timeParts = explode(':', $item['duration']);
            return ($timeParts[0] * 3600) + ($timeParts[1] * 60);
        });
        $othersPercentageTotal = $remainingDelays->sum(function ($item) {
            return floatval(str_replace('%', '', $item['percentage']));
        });

        $finalDelaySummary = $topFiveDelays->toArray();

        if ($remainingDelays->count() > 0) {
            $finalDelaySummary[] = [
                'code' => 'Others',
                'reason' => 'Combined',
                'count' => $othersCount,
                'duration' => gmdate('H:i', $othersDurationSeconds),
                'percentage' => round($othersPercentageTotal, 1) . '%'
            ];
        }



        $tableView = view(
            'pages.apps.occ.punctuality.partials.punctuality-table',
            compact('formattedData', 'other')
        )->render();

        $delayTableView = view(
            'pages.apps.occ.punctuality.partials.delay-table',
            compact('delaySummary')
        )->render();

        return response()->json([
            'table' => $tableView,
            'delayTable' => $delayTableView,
            'delaySummary' => $finalDelaySummary,
            'graphData' => [
                'labels' => $labels,
                'series' => $series,
                'counts' => $counts,
            ],

        ]);
    }





    // OTP By Station

    public function otpByStationReport(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('id', 'iata', 'icao', 'name')->orderby('name', 'asc')->get();
        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->select('id', 'icao_code', 'iata_code')->get();
        $itineraries = Flight::whereNotNull('itinerary')->distinct()->pluck('itinerary');
        $flights = Flight::select('id', 'flight_datetime', 'flight_info', 'itinerary')->get();

        // Save User Page Activity

        $module = Module::where('name', 'By Station')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        return view(
            'pages.apps.occ.punctuality.by-station',
            compact('airlines', 'airports', 'itineraries', 'flights')
        );
    }

    public function filterOTPStationData(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        $airlines = $request->input('airline', []);
        $airports = $request->input('airport', []);
        $type = $request->get('type');

        $startDate = null;
        $endDate = null;


        $handlingAirports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)
            ->get(['id', 'iata_code'])
            ->keyBy('id');

        $handlingAirportIds = $handlingAirports->keys()->toArray();
        $airportData = $handlingAirports->mapWithKeys(fn($airport) => [
            $airport->id => [
                'airport_iata' => $airport->iata_code,
                'on_time' => 0,
                'within_15_mins' => 0,
                'within_30_mins' => 0,
                'within_60_mins' => 0,
                'above_60_mins' => 0,
                'total_flights' => 0,
                'other' => 0,

            ]
        ])->toArray();

        $query = Flight::where('status', 'Active')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereNotNull('airline_id')
            ->whereNull('deleted_at')
            ->whereExists(function ($subQuery) {
                $subQuery->selectRaw(1)
                    ->from('airline_otp_settings')
                    ->whereColumn('airline_otp_settings.airline_id', 'flights.airline_id')
                    ->where(function ($inner) {
                        $inner->whereColumn('airline_otp_settings.airport_id', 'flights.departure_airport_id')
                            ->orWhereColumn('airline_otp_settings.airport_id', 'flights.arrival_airport_id');
                    })
                    ->where(function ($inner) {
                        $inner->where('airline_otp_settings.otp_data', true)
                            ->orWhere(function ($q) {
                                $q->where('airline_otp_settings.call_sign_operator', true)
                                    ->whereRaw("flights.call_sign LIKE CONCAT(airline_otp_settings.call_sign, '%')");
                            });
                    });
            });

        // $query = Flight::where('status', 'Active')
        //     ->whereNotNull('airline_id')
        //     ->whereNull('deleted_at');

        if (!empty($airlines) && !in_array('select-all', $airlines)) {
            $query->whereIn('airline_id', $airlines);
        }

        if (!empty($airports) && !in_array('select-all', $airports)) {
            $query->where(
                fn($q) => $q
                    ->whereIn('departure_airport_id', $airports)
                    ->orWhereIn('arrival_airport_id', $airports)
            );
        }

        if ($request->filled('itinerary')) {
            $query->whereIn('itinerary', $request->get('itinerary'));
        }

        if ($type === 'Departure') {
            $query->whereIn('departure_airport_id', $handlingAirportIds);
        } elseif ($type === 'Arrival') {
            $query->whereIn('arrival_airport_id', $handlingAirportIds);
        } else {
            $query->where(function ($q) use ($handlingAirportIds) {
                $q->whereIn('departure_airport_id', $handlingAirportIds)
                    ->orWhereIn('arrival_airport_id', $handlingAirportIds);
            });
        }


        if ($request->filled('period')) {
            $period = $request->get('period');
            $dateFrom = null;
            $dateTo = null;

            if (preg_match('/bi-monthly-(\d+)-(\d+)-(\d+)-(\d+)/', $period, $matches)) {
                // Extracting values from request
                $startDay = intval($matches[1]); // 1
                $endDay = intval($matches[2]);   // 15
                $year = intval($matches[3]);     // 2025
                $month = intval($matches[4]);    // 1 (January)

                // Creating date range
                $dateFrom = Carbon::create($year, $month, $startDay)->startOfDay();
                $dateTo = Carbon::create($year, $month, $endDay)->endOfDay();
            }

            if ($dateFrom && $dateTo) {
                $query->whereBetween('flight_datetime', [$dateFrom, $dateTo]);
            }
        }


        if ($request->filled('year') && $request->filled('month')) {
            // Year & Month Selected: Get first and last day of the month
            $year = $request->input('year');
            $month = $request->input('month');

            $startDate = Carbon::createFromDate($year, $month, 1)->startOfDay();
            $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->endOfDay();
        } elseif ($request->filled('year')) {

            $year = $request->input('year');

            $startDate = Carbon::createFromDate($year, 1, 1)->startOfDay();
            $endDate = Carbon::createFromDate($year, 12, 31)->endOfDay();
        } elseif ($request->filled('date_from') && $request->filled('date_to')) {
            // Date Range Selected
            $startDate = Carbon::parse($request->input('date_from'))->startOfDay();
            $endDate = Carbon::parse($request->input('date_to'))->endOfDay();
        }

        if ($startDate && $endDate) {
            $query->whereBetween('flight_datetime', [$startDate, $endDate]);
        }

        $flightData = $query->get(['departure_airport_id', 'arrival_airport_id', 'airline_id', 'atd', 'std', 'ata', 'sta']);



        foreach ($flightData as $flight) {

            $departureAirportId = $flight->departure_airport_id;
            $arrivalAirportId = $flight->arrival_airport_id;

            if ($type === 'Departure' || $type === 'All') {
                if (in_array($departureAirportId, $handlingAirportIds)) {
                    $actualTime = $flight->atd ? Carbon::parse($flight->atd) : null;
                    $scheduledTime = $flight->std ? Carbon::parse($flight->std) : null;
                    // if (!$actualTime || !$scheduledTime) {
                    //     $airportData[$departureAirportId]['other']++;
                    //     $airportData[$departureAirportId]['total_flights']++;
                    //     continue;
                    // }
                    $this->calculateTimeCategories(
                        $actualTime,
                        $scheduledTime,
                        $airportData[$departureAirportId]['on_time'],
                        $airportData[$departureAirportId]['within_15_mins'],
                        $airportData[$departureAirportId]['within_30_mins'],
                        $airportData[$departureAirportId]['within_60_mins'],
                        $airportData[$departureAirportId]['above_60_mins']
                    );
                    $airportData[$departureAirportId]['total_flights']++;
                }
            }

            if ($type === 'Arrival' || $type === 'All') {
                if (in_array($arrivalAirportId, $handlingAirportIds)) {
                    $actualTime = $flight->ata ? Carbon::parse($flight->ata) : null;
                    $scheduledTime = $flight->sta ? Carbon::parse($flight->sta) : null;
                    // if (!$actualTime || !$scheduledTime) {
                    //     $airportData[$arrivalAirportId]['other']++;
                    //     $airportData[$arrivalAirportId]['total_flights']++;
                    //     continue;
                    // }
                    $this->calculateTimeCategories(
                        $actualTime,
                        $scheduledTime,
                        $airportData[$arrivalAirportId]['on_time'],
                        $airportData[$arrivalAirportId]['within_15_mins'],
                        $airportData[$arrivalAirportId]['within_30_mins'],
                        $airportData[$arrivalAirportId]['within_60_mins'],
                        $airportData[$arrivalAirportId]['above_60_mins']
                    );
                    $airportData[$arrivalAirportId]['total_flights']++;
                }
            }
        }


        $airportLabels = array_column($airportData, 'airport_iata');
        $onTimeData = array_column($airportData, 'on_time');
        $within15MinData = array_column($airportData, 'within_15_mins');
        $within30MinData = array_column($airportData, 'within_30_mins');
        $within60MinData = array_column($airportData, 'within_60_mins');
        $above60MinData = array_column($airportData, 'above_60_mins');
        // $other = array_column($airportData, 'other');
        $totalFlightsData = array_column($airportData, 'total_flights');




        // Prepare chart data
        $chartData = [
            'airportLabels' => $airportLabels,
            'on_time' => $onTimeData,
            'within_15_mins' => $within15MinData,
            'within_30_mins' => $within30MinData,
            'above_60_mins' => $above60MinData,
            'within_60_mins' => $within60MinData,
            // 'other' => $other,
            'total_flights' => $totalFlightsData,
        ];




        // Render Blade view for the table
        $tableView = view('pages.apps.occ.punctuality.partials.otp_table', compact(
            'airportLabels',
            'onTimeData',
            'within15MinData',
            'within30MinData',
            'within60MinData',
            'above60MinData',
            'totalFlightsData'
            // 'other'
        ))->render();

        return response()->json([
            'table' => $tableView, // Table HTML
            'chart' => $chartData, // Chart JSON Data
        ]);
    }





    /**
     * Calculate time categories for a flight.
     */

    private function calculateTimeCategories($actualTime, $scheduledTime, &$onTimeCount, &$within15MinsCount, &$within30MinsCount, &$within60MinsCount, &$above60MinsCount)
    {
        if (!$actualTime || !$scheduledTime) {
            return;
        }

        //        $differenceInMinutes = $actualTime->diffInMinutes($scheduledTime, false);

        $differenceInMinutes = $actualTime->diffInMinutes($scheduledTime, true);


        //        dd($differenceInMinutes);

        if ($differenceInMinutes === 0 || $differenceInMinutes < 0) {
            //        if ($actualTime->lessThanOrEqualTo($scheduledTime)) {
            $onTimeCount++;
        } elseif ($differenceInMinutes > 0 && $differenceInMinutes <= 15) {
            $within15MinsCount++;
        } elseif ($differenceInMinutes > 15 && $differenceInMinutes <= 30) {
            $within30MinsCount++;
        } elseif ($differenceInMinutes > 30 && $differenceInMinutes <= 60) {
            $within60MinsCount++;
        } elseif ($differenceInMinutes > 60) {
            $above60MinsCount++;
        }
    }


    //    private function calculateTimeCategories($actualTime, $scheduledTime, &$onTimeCount, &$within15MinsCount, &$within30MinsCount, &$within60MinsCount, &$above60MinsCount)
    //    {
    //        $differenceInMinutes = $actualTime->diffInMinutes($scheduledTime, false);
    //
    //        if ($differenceInMinutes === 0 || $differenceInMinutes < 0) {
    //            $onTimeCount++;
    //        } elseif ($differenceInMinutes > 0 && $differenceInMinutes <= 15) {
    //            $within15MinsCount++;
    //        } elseif ($differenceInMinutes > 15 && $differenceInMinutes <= 30) {
    //            $within30MinsCount++;
    //        } elseif ($differenceInMinutes > 30 && $differenceInMinutes <= 60) {
    //            $within60MinsCount++;
    //        } elseif ($differenceInMinutes > 60) {
    //            $above60MinsCount++;
    //        }
    //    }




    public function getOtpReportData(Request $request)
    {
        $type = $request->get('type');

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        // Save User Page Activity

        $module = Module::where('name', 'Networks Delayed Flights')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'otp-network-report/delayed-flights',
        ]);

        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');

        $flights = Flight::query()
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->with([
                'flightNumber:id,flight_number',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft.aircraftType:id,icao',
                'flightDelays',
                'airline:id,name,picture',
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,pax_y_actual,pax_a_actual,pax_c_actual,pax_inf_actual,std,atd,sta,ata,tdn'
            ])
            ->where('status', 'Active')
            ->whereNotNull('airline_id')
            ->whereNull('deleted_at')
            ->whereExists(function ($subQuery) {
                $subQuery->selectRaw(1)
                    ->from('airline_otp_settings')
                    ->whereColumn('airline_otp_settings.airline_id', 'flights.airline_id')
                    ->where(function ($inner) {
                        $inner->whereColumn('airline_otp_settings.airport_id', 'flights.departure_airport_id')
                            ->orWhereColumn('airline_otp_settings.airport_id', 'flights.arrival_airport_id');
                    })
                    ->where(function ($inner) {
                        $inner->where('airline_otp_settings.otp_data', true)
                            ->orWhere(function ($q) {
                                $q->where('airline_otp_settings.call_sign_operator', true)
                                    ->whereRaw("flights.call_sign LIKE CONCAT(airline_otp_settings.call_sign, '%')");
                            });
                    });
            });
        // $flights = Flight::query()
        //     ->with([
        //         'flightNumber:id,flight_number',
        //         'departureAirport:id,iata_code',
        //         'arrivalAirport:id,iata_code',
        //         'aircraft.aircraftType:id,icao',
        //         // 'aircraft',
        //         'flightDelays',
        //         'airline:id,name,picture',
        //         'chat_ssr',
        //         'flight_comm_ckin',
        //         // 'hrm_emp',
        //         'flightSequence:id,paired_id,flight_id',
        //         'flightSequence.pairedFlight:id,flight_info,pax_y_actual,pax_a_actual,pax_c_actual,pax_inf_actual,std,atd,sta,ata,tdn'
        //     ]);

        // $flights->whereIn('departure_airport_id', $handlingAirportIds);



        if ($request->has('airlines_ids') && !empty($request->airlines_ids) && !in_array('select-all', $request->airlines_ids)) {
            $flights->whereIn('airline_id', $request->airlines_ids);
        }

        if ($request->has('airport_iata_code') && !empty($request->airport_iata_code) && !in_array('select-all', $request->airport_iata_code)) {
            $flights->whereHas('departureAirport', function ($query) use ($request) {
                $query->whereIn('iata_code', $request->airport_iata_code);
            });
        }
        if ($type === 'Departure') {
            $flights->whereIn('departure_airport_id', $handlingAirportIds);
        } elseif ($type === 'Arrival') {
            $flights->whereIn('arrival_airport_id', $handlingAirportIds);
        } else {
            // dd($type);
            $flights->where(function ($q) use ($handlingAirportIds) {
                $q->whereIn('departure_airport_id', $handlingAirportIds)
                    ->orWhereIn('arrival_airport_id', $handlingAirportIds);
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
                'note'                     => '',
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
                'pta'                => $flight->flightSequence?->pairedFlight?->pta
                    ? (\Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->pta)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->pta)->format('H:i')
                        : \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->pta)->format('d H:i'))
                    : '',
                'eta'                => $flight->flightSequence?->pairedFlight?->eta
                    ? (\Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->eta)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->eta)->format('H:i')
                        : \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->eta)->format('d H:i'))
                    : '',
                'tdn'                => $flight->flightSequence?->pairedFlight?->tdn
                    ? (\Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->tdn)->isSameDay(\Carbon\Carbon::parse($flight->flight_datetime))
                        ? \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->tdn)->format('H:i')
                        : \Carbon\Carbon::parse($flight->flightSequence?->pairedFlight?->tdn)->format('d H:i'))
                    : '',
                'late_arrival_minutes'   => $lateArrivalHours ?? '', // Late arrival formatted as "hours.minutes"
                'arrival_airport_code'   => $flight->arrivalAirport->iata_code ?? '',
                'std'                    => $flight->std
                    ? \Carbon\Carbon::parse($flight->std)->format('d H:i')
                    : '',

                'atd'                    => $flight->atd
                    ? \Carbon\Carbon::parse($flight->atd)->format('d H:i')
                    : '',
                'ptd'                    => $flight->ptd
                    ? \Carbon\Carbon::parse($flight->ptd)->format('d H:i')
                    : '',
                'etd'                    => $flight->etd
                    ? \Carbon\Carbon::parse($flight->etd)->format('d H:i')
                    : '',
                'abn'                    => $flight->abn
                    ? \Carbon\Carbon::parse($flight->abn)->format('d H:i')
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
                'picture'           => $flight->airline ? '<img src="/storage/airline_img/' . $flight->airline?->picture . '" class="mh-35px mw-80px" />' : '',

            ];
        });

        return response()->json(['data' => $flightsData]);
    }

    public function otpByAirline(Request $request)
    {
        // dd($request->all());
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $startDate = Carbon::parse($request->date_from)->startOfDay();
        $endDate = Carbon::parse($request->date_to)->endOfDay();
        $type = $request->get('type');

        $handlingAirports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)
            ->get(['id', 'iata_code'])
            ->keyBy('id');

        $handlingAirportIds = $handlingAirports->keys()->toArray();

        $flightData = Flight::where('status', 'Active')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereNotNull('airline_id')
            ->whereNull('deleted_at')
            ->where(function ($query) use ($handlingAirportIds) {
                $query->whereIn('departure_airport_id', $handlingAirportIds)
                    ->orWhereIn('arrival_airport_id', $handlingAirportIds);
            })
            ->whereExists(function ($subQuery) {
                $subQuery->selectRaw(1)
                    ->from('airline_otp_settings')
                    ->whereColumn('airline_otp_settings.airline_id', 'flights.airline_id')
                    ->where(function ($inner) {
                        $inner->whereColumn('airline_otp_settings.airport_id', 'flights.departure_airport_id')
                            ->orWhereColumn('airline_otp_settings.airport_id', 'flights.arrival_airport_id');
                    })
                    ->where(function ($inner) {
                        $inner->where('airline_otp_settings.otp_data', true)
                            ->orWhere(function ($q) {
                                $q->where('airline_otp_settings.call_sign_operator', true)
                                    ->whereRaw("flights.call_sign LIKE CONCAT(airline_otp_settings.call_sign, '%')");
                            });
                    });
            });
        if (!empty($airlines) && !in_array('select-all', $airlines)) {
            $flightData->whereIn('airline_id', $airlines);
        }

        if (!empty($airports) && !in_array('select-all', $airports)) {
            $flightData->where(
                fn($q) => $q
                    ->whereIn('departure_airport_id', $airports)
                    ->orWhereIn('arrival_airport_id', $airports)
            );
        }

        if ($request->filled('itinerary')) {
            $flightData->whereIn('itinerary', $request->get('itinerary'));
        }

        if ($type === 'Departure') {
            $flightData->whereIn('departure_airport_id', $handlingAirportIds);
        } elseif ($type === 'Arrival') {
            $flightData->whereIn('arrival_airport_id', $handlingAirportIds);
        } else {
            $flightData->where(function ($q) use ($handlingAirportIds) {
                $q->whereIn('departure_airport_id', $handlingAirportIds)
                    ->orWhereIn('arrival_airport_id', $handlingAirportIds);
            });
        }


        if ($request->filled('period')) {
            $period = $request->get('period');
            $dateFrom = null;
            $dateTo = null;

            if (preg_match('/bi-monthly-(\d+)-(\d+)-(\d+)-(\d+)/', $period, $matches)) {
                // Extracting values from request
                $startDay = intval($matches[1]); // 1
                $endDay = intval($matches[2]);   // 15
                $year = intval($matches[3]);     // 2025
                $month = intval($matches[4]);    // 1 (January)

                // Creating date range
                $dateFrom = Carbon::create($year, $month, $startDay)->startOfDay();
                $dateTo = Carbon::create($year, $month, $endDay)->endOfDay();
            }

            if ($dateFrom && $dateTo) {
                $flightData->whereBetween('flight_datetime', [$dateFrom, $dateTo]);
            }
        }


        if ($request->filled('year') && $request->filled('month')) {
            // Year & Month Selected: Get first and last day of the month
            $year = $request->input('year');
            $month = $request->input('month');

            $startDate = Carbon::createFromDate($year, $month, 1)->startOfDay();
            $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->endOfDay();
        } elseif ($request->filled('year')) {

            $year = $request->input('year');

            $startDate = Carbon::createFromDate($year, 1, 1)->startOfDay();
            $endDate = Carbon::createFromDate($year, 12, 31)->endOfDay();
        } elseif ($request->filled('date_from') && $request->filled('date_to')) {
            // Date Range Selected
            $startDate = Carbon::parse($request->input('date_from'))->startOfDay();
            $endDate = Carbon::parse($request->input('date_to'))->endOfDay();
        }

        if ($startDate && $endDate) {
            $flightData->whereBetween('flight_datetime', [$startDate, $endDate]);
        }

        $flightData = $flightData->get(['departure_airport_id', 'arrival_airport_id', 'airline_id', 'atd', 'std', 'ata', 'sta']);



        //        //OTP By Airline - Arrival
        $arrivalAirlineData = [];

        foreach ($flightData as $flight) {
            $airlineId = $flight->airline_id;
            $arrivalAirportId = $flight->arrival_airport_id;

            if (!isset($arrivalAirlineData[$airlineId])) {
                $arrivalAirlineData[$airlineId] = [
                    'total_flights' => 0,
                    'on_time' => 0,
                    'within_15_min' => 0,
                    'within_30_min' => 0,
                    'within_60_min' => 0,
                    'above_60_min' => 0,
                    'consolidated_15_min' => 0
                ];
            }

            if (in_array($arrivalAirportId, $handlingAirportIds)) {
                $actualTime = $flight->ata ? Carbon::parse($flight->ata) : null;
                $scheduledTime = $flight->sta ? Carbon::parse($flight->sta) : null;

                 if (!$actualTime || !$scheduledTime) {
//                     $arrivalAirlineData[$airlineId]['total_flights']++;
//                     $arrivalAirlineData[$airlineId]['consolidated_15_min'] = $arrivalAirlineData[$airlineId]['within_15_min'] + $arrivalAirlineData[$airlineId]['on_time'];
                     continue;
                 }

                if ($actualTime && $scheduledTime) {

                    $this->calculateAirlineTimeCategories(
                        $actualTime,
                        $scheduledTime,
                        $arrivalAirlineData[$airlineId]['on_time'],
                        $arrivalAirlineData[$airlineId]['within_15_min'],
                        $arrivalAirlineData[$airlineId]['within_30_min'],
                        $arrivalAirlineData[$airlineId]['within_60_min'],
                        $arrivalAirlineData[$airlineId]['above_60_min']
                    );

                    $arrivalAirlineData[$airlineId]['total_flights']++;
                    $arrivalAirlineData[$airlineId]['consolidated_15_min'] = $arrivalAirlineData[$airlineId]['within_15_min'] + $arrivalAirlineData[$airlineId]['on_time'];
                }

//                $arrivalAirlineData[$airlineId]['total_flights']++;
//                $arrivalAirlineData[$airlineId]['consolidated_15_min'] = $arrivalAirlineData[$airlineId]['within_15_min'] + $arrivalAirlineData[$airlineId]['on_time'];
            }
        }


        // OTP By Airline - Departure
        $departureAirlineData = [];

        foreach ($flightData as $flight) {
            $airlineId = $flight->airline_id;
            $departureAirportId = $flight->departure_airport_id; // Fixed typo

            if (!isset($departureAirlineData[$airlineId])) {
                $departureAirlineData[$airlineId] = [
                    'total_flights' => 0,
                    'on_time' => 0,
                    'within_15_min' => 0,
                    'within_30_min' => 0,
                    'within_60_min' => 0,
                    'above_60_min' => 0,

                ];
            }

            if (in_array($departureAirportId, $handlingAirportIds)) {
                $actualTime = $flight->atd ? Carbon::parse($flight->atd) : null;
                $scheduledTime = $flight->std ? Carbon::parse($flight->std) : null;

                // if (!$actualTime || !$scheduledTime) {
                //     $departureAirlineData[$airlineId]['other']++;
                //     $departureAirlineData[$airlineId]['total_flights']++;
                //     continue;
                // }


                if ($actualTime && $scheduledTime) {

                    $this->calculateAirlineTimeCategories(
                        $actualTime,
                        $scheduledTime,
                        $departureAirlineData[$airlineId]['on_time'],
                        $departureAirlineData[$airlineId]['within_15_min'],
                        $departureAirlineData[$airlineId]['within_30_min'],
                        $departureAirlineData[$airlineId]['within_60_min'],
                        $departureAirlineData[$airlineId]['above_60_min']
                    );
                    $departureAirlineData[$airlineId]['total_flights']++;
                    $departureAirlineData[$airlineId]['consolidated_15_min'] = $departureAirlineData[$airlineId]['within_15_min'] + $departureAirlineData[$airlineId]['on_time'];
                }
            }
        }





        // Filter out airlines with zero flights

        $arrivalAirlineData = collect($arrivalAirlineData)
            ->filter(function ($data) {
                return $data['total_flights'] > 0;
            })
            ->map(function ($data, $airlineId) {
                $airline = Airline::where('id', $airlineId)->select('name')->first();
                $data['airline_name'] = $airline ? $airline->name : '-';
                return $data;
            })
            ->sortByDesc('total_flights')
            ->toArray();


        $departureAirlineData = collect($departureAirlineData)
            ->filter(function ($data) {
                return $data['total_flights'] > 0;
            })
            ->map(function ($data, $airlineId) {
                $airline =  Airline::where('id', $airlineId)->select('name')->first();
                $data['airline_name'] = $airline ? $airline->name : '-';
                return $data;
            })
            ->sortByDesc('total_flights')
            ->toArray();
        return view('pages.apps.occ.punctuality.partials.otp-by-airline', compact(
            'arrivalAirlineData',
            'departureAirlineData',
            'startDate',
            'endDate'
        ));
    }
    private function calculateAirlineTimeCategories($actualTime, $scheduledTime, &$onTimeCount, &$within15MinsCount, &$within30MinsCount, &$within60MinsCount, &$above60MinsCount)
    {
        if (!$actualTime || !$scheduledTime) {
            return;
        }

        //        $differenceInMinutes = $actualTime->diffInMinutes($scheduledTime, false);

        $differenceInMinutes = $actualTime->diffInMinutes($scheduledTime, true);

        //        dd($differenceInMinutes);

        if ($differenceInMinutes === 0 || $differenceInMinutes < 0) {
            //        if ($actualTime->lessThanOrEqualTo($scheduledTime)) {
            $onTimeCount++;
        } elseif ($differenceInMinutes > 0 && $differenceInMinutes <= 15) {
            $within15MinsCount++;
        } elseif ($differenceInMinutes > 15 && $differenceInMinutes <= 30) {
            $within30MinsCount++;
        } elseif ($differenceInMinutes > 30 && $differenceInMinutes <= 60) {
            $within60MinsCount++;
        } elseif ($differenceInMinutes > 60) {
            $above60MinsCount++;
        }
    }
}
