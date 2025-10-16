<?php

namespace App\Http\Controllers;

use App\Models\Admin\AircraftType;
use App\Models\ImportFlightScheduleDetail;
use DB;
use Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Employee;
use App\Models\Admin\Sla;
use App\Models\Admin\Delay;
use App\Models\Admin\Engine;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Country;
use App\Models\AirlineSetting;
use App\Models\AirlineCabin;
use App\Models\Admin\General;
use App\Models\Admin\Service;
use App\Models\Admin\Aircraft;
use App\Models\AirlineContact;
use App\Models\Admin\Flighttype;
use App\Models\Admin\Flight;
use App\Models\Admin\AircraftClass;
use App\Models\Admin\OtherOperator;
use App\Models\ClientConfiguration;
use Flasher\Laravel\Facade\Flasher;
use App\Models\Admin\ContactGeneral;
use App\Models\Admin\DelayCodeGroup;
use App\Models\Admin\LibraryClosure;
use App\Models\AirlineAirportTerminal;
use App\Models\Admin\AirlineSlaService;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin\MasterAircraftType;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\EmailNotificationGroup;
use App\Models\Admin\ClientAirportAirlineMapping;
use App\Models\AirportTerminal;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class AirlineController extends Controller
{

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {
        // $this->middleware('auth');

        $this->employeePermissionService =  new EmployeePermissionService();

        // Middleware to restrict access based on permissions
        // $this->middleware('permission:airline-create')->only(['create', 'store']);
        // $this->middleware('permission:airline-view')->only('index');
        // $this->middleware('permission:airline-edit')->only(['edit', 'update']);
        // $this->middleware('permission:airline-delete')->only('destroy');
    }

    private function getQuarterDates(int $year, string $quarter): array
    {
        $quarterMonths = [
            'Q1' => [1, 3],
            'Q2' => [4, 6],
            'Q3' => [7, 9],
            'Q4' => [10, 12]
        ];

        $months = $quarterMonths[$quarter];

        return [
            'fromDate' => Carbon::createFromDate($year, $months[0], 1)->format('Y-m-d'),
            'toDate' => Carbon::createFromDate($year, $months[1], 1)->endOfMonth()->format('Y-m-d')
        ];
    }

    public function index(Request $request)
    {
        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        if ($request->ajax()) {
            $h_airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id')->toArray();
            if ($request->get('tab') === 'reports') {
                $type = $request->get('type', 'All');
                $currentYear = date('Y');
                $years = range(2018, $currentYear);
                $groupByAirport = $request->get('group_by_airport') === 'true';
                $query = Airline::whereIn('id', $AuthEmployeeAirlineIds)->withCount('flights');


                if ($request->has('airline') && !empty($request->get('airline'))) {
                    $query->whereIn('id', $request->get('airline'));
                }

                if ($request->has('airport') && !empty($request->get('airport'))) {
                    $query->whereHas('flights', function ($q) use ($request) {
                        $q->whereIn('departure_airport_id', $request->get('airport'));
                    });
                }

                $period             =   $request->period;
                $filterCriteria     =   $request->filterCriteria;
                $dateFrom           =   $request->date_from ?? '';
                $dateTo             =   $request->date_to ?? '';
                $months             =   $request->month ?? '';
                $years              =   $request->year ?? '';

                $headers    =   [];

                switch ($period) {
                    case 'monthly':
                        $airlines = $query->get();

                        $date_ranges    =   [];
                        if ($filterCriteria == 'fromTo') {
                            $startDate = Carbon::parse($dateFrom);
                            $endDate = Carbon::parse($dateTo);

                            while ($startDate <= $endDate) {
                                $currentStartDate = $startDate->copy();
                                if ($currentStartDate->isSameMonth($dateFrom)) {
                                    $currentStartDate = $startDate;
                                } else {
                                    $currentStartDate = $startDate->copy()->startOfMonth();
                                }

                                // Calculate end date for the current iteration
                                $currentEndDate = $startDate->copy()->endOfMonth();
                                if ($currentEndDate->greaterThan($endDate)) {
                                    $currentEndDate = $endDate; // Use the exact $toDate for the last month
                                }

                                $date_ranges[]  =   [
                                    'fromDate'  =>  Carbon::parse($currentStartDate)->startOfDay(), //$currentStartDate->format('Y-m-d'),
                                    'toDate'    =>  Carbon::parse($currentEndDate)->endOfDay(),
                                    // 'toDate'    =>  $currentEndDate->format('Y-m-d'),
                                ];

                                $startDate->addMonth()->startOfMonth();
                            }
                        } else {
                            $selectedMonths = $request->get('month');
                            $selectedYears = $request->get('year');
                            foreach ($selectedYears as  $selectedYear) {
                                foreach ($selectedMonths as  $selectedMonth) {
                                    $fromDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->startOfMonth()->format('Y-m-d');
                                    $toDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->endOfMonth()->format('Y-m-d');

                                    $date_ranges[]  =   [
                                        'fromDate'  =>  Carbon::parse($fromDate)->startOfDay(),
                                        'toDate'    =>  Carbon::parse($toDate)->endOfDay(),
                                    ];
                                }
                            }
                        }

                        if ($groupByAirport) {
                            $data   =   [];
                            $headers[]  =   'Airports';
                            $headers[]  =   'Total';
                            $headers[]  =   'Total Flights';
                            //For grand totals
                            $grand_total_array = [
                                'id' => '',
                                'name' => '',
                                'airport_name' => '',
                                'iata' => '',
                                'icao' => '',
                                'Airports' => '',
                                'Total'  =>  '<strong>Grand Total</strong>',
                                'Total Flights' => 0,
                            ];

                            foreach ($date_ranges as $date_range) {
                                $fromDateCarbon = Carbon::parse($date_range['fromDate']);

                                $monthKey = $fromDateCarbon->format('M') . ', ' . $fromDateCarbon->format('Y');
                                $grand_total_array[$monthKey]     =   0;
                            }
                            //For grand totals

                            foreach ($airlines as $airline) {

                                $isFirstAirport = true;
                                $airline_name = $airline->name;
                                $icao = $airline->icao;
                                $iata = $airline->iata;

                                $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                                    ->pluck('airport_id');

                                if ($request->has('airport') && !empty($request->get('airport'))) {
                                    $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $request->get('airport'))->get();
                                } else {
                                    $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $airportIds)->get();
                                }


                                if (isset($airports) && count($airports) > 0) {
                                    //For totals
                                    $total_array = [
                                        'id' => '',
                                        'name' => '',
                                        'airport_name' => '',
                                        'iata' => '',
                                        'icao' => '',
                                        'Airports' => '',
                                        'Total'  =>  '<strong>Total</strong>',
                                        'Total Flights' => 0,
                                    ];

                                    foreach ($date_ranges as $date_range) {
                                        $fromDateCarbon = Carbon::parse($date_range['fromDate']);

                                        $monthKey = $fromDateCarbon->format('M') . ', ' . $fromDateCarbon->format('Y');
                                        $total_array[$monthKey]     =   0;
                                    }
                                    //For totals

                                    foreach ($airports as $airport) {
                                        $airportRow = [
                                            'id' => $airport->id,
                                            'name' => $isFirstAirport ? '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />' : '',
                                            'airport_name' => $airport->name,
                                            'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                            'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                            'Airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                            'Total'  =>  '',
                                            'Total Flights' => 0,
                                        ];

                                        foreach ($date_ranges as $date_range) {
                                            $fromDateCarbon = Carbon::parse($date_range['fromDate']);

                                            $monthKey = $fromDateCarbon->format('M') . ', ' . $fromDateCarbon->format('Y');
                                            $count = \DB::table('flights')
                                                ->where('airline_id', $airline->id)
                                                ->where(function ($query) use ($date_range) {
                                                    $query->where('scheduled_arrival_time', '>=', $date_range['fromDate'])
                                                        ->where('scheduled_departure_time', '<=', $date_range['toDate']);
                                                })
                                                ->where('status', 'Active')
                                                ->whereNotNull('airline_id')
                                                ->whereNull('deleted_at')
                                                ->where(function ($query) use ($airport, $request) {
                                                    if ($request->get('type') === 'Departure') {
                                                        $query->where('departure_airport_id', $airport->id);
                                                    } elseif ($request->get('type') === 'Arrival') {
                                                        $query->where('arrival_airport_id', $airport->id);
                                                    } else {
                                                        $query->where(function ($q) use ($airport) {
                                                            $q->where('departure_airport_id', $airport->id)
                                                                ->orWhere('arrival_airport_id', $airport->id);
                                                        });
                                                    }
                                                })
                                                ->count();

                                            if ($count > 0) {
                                                if (!in_array($monthKey, $headers)) {
                                                    $headers[]  =   $monthKey;
                                                }
                                                $airportRow[$monthKey] = $count;
                                                $airportRow['Total Flights'] += $count;
                                                $total_array['Total Flights']   +=  $count;
                                                $total_array[$monthKey]         +=  $count;
                                            }
                                        }


                                        if ($airportRow['Total Flights'] > 0) {

                                            $data[] = $airportRow;

                                            $isFirstAirport = false; // Subsequent rows won't have the logo
                                        }
                                    }

                                    if ($total_array['Total Flights'] > 0) {
                                        $data[] =   $total_array;

                                        //Sum in grand total
                                        $grand_total_array['Total Flights'] +=  $total_array['Total Flights'];
                                        foreach ($date_ranges as $date_range) {
                                            $fromDateCarbon = Carbon::parse($date_range['fromDate']);

                                            $monthKey = $fromDateCarbon->format('M') . ', ' . $fromDateCarbon->format('Y');
                                            $grand_total_array[$monthKey]     +=   $total_array[$monthKey];
                                        }
                                        //Sum in grand total
                                    }
                                }
                            }

                            if ($grand_total_array['Total Flights'] > 0) {
                                $data[] =   $grand_total_array;
                            }

                            $data   =   [
                                'records'   =>  $data,
                                'headers'   =>  $headers,
                                'groupByAirport'    =>  $groupByAirport,
                            ];

                            $tableHtml = view('pages.apps.airlines.table.reports', $data)->render();
                            return response()->json(['html' => $tableHtml]);
                        } else {
                            $totals = ['flights_count' => 0];

                            foreach ($date_ranges as $date_range) {
                                $fromDateCarbon = Carbon::parse($date_range['fromDate']);
                                $monthKey = $fromDateCarbon->format('M') . ', ' . $fromDateCarbon->format('Y');
                                $totals[$monthKey] = 0;
                            }


                            $monthlyData = $airlines->map(function ($airline) use ($date_ranges, $h_airports, $request, &$totals, &$headers) {
                                $airline_name = $airline->name;
                                $icao = $airline->icao;
                                $iata = $airline->iata;
                                $data = [
                                    'id' => $airline->id,
                                    'name' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '" title="' . $airline_name . '">
                                                <img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" style="padding: 5px;" width="97px" />
                                             </a>',
                                    'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                    'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                    'flights_count' => 0,
                                ];

                                foreach ($date_ranges as $date_range) {
                                    $fromDateCarbon = Carbon::parse($date_range['fromDate']);
                                    $monthKey = $fromDateCarbon->format('M') . ', ' . $fromDateCarbon->format('Y');

                                    $count = \DB::table('flights')
                                        ->where('airline_id', $airline->id)
                                        ->where(function ($query) use ($date_range) {
                                            $query->where('scheduled_arrival_time', '>=', $date_range['fromDate'])
                                                ->where('scheduled_departure_time', '<=', $date_range['toDate']);
                                        })
                                        ->where('status', 'Active')
                                        ->whereNull('deleted_at')
                                        ->where(function ($query) use ($h_airports, $request) {
                                            if ($request->get('type') === 'Departure') {
                                                $query->whereIn('departure_airport_id', $h_airports);
                                            } elseif ($request->get('type') === 'Arrival') {
                                                $query->whereIn('arrival_airport_id', $h_airports);
                                            } else {
                                                $query->where(function ($q) use ($h_airports) {
                                                    $q->whereIn('arrival_airport_id', $h_airports)
                                                        ->orWhereIn('departure_airport_id', $h_airports);
                                                });
                                            }
                                        })
                                        ->count();

                                    // Only add the month key if the count is greater than 0
                                    if ($count > 0) {
                                        if (!in_array($monthKey, $headers)) {
                                            $headers[]  =   $monthKey;
                                        }
                                        $data[$monthKey] = $count;
                                        $data['flights_count'] += $count;
                                        $totals[$monthKey] += $count;
                                    }
                                }

                                $totals['flights_count'] += $data['flights_count'];

                                return $data;
                            })->filter(function ($item) {
                                return $item['flights_count'] > 0;
                            })->sortByDesc('flights_count')->values();

                            $formattedTotals = array_map(function ($value) {
                                if ($value > 0) {
                                    // code...
                                    return is_numeric($value) ? '<strong>' . $value . '</strong>' : $value;
                                }
                            }, $totals);

                            if (count($monthlyData) > 0) {
                                $monthlyData->push(array_merge(
                                    ['id' => '', 'name' => '',  'iata' => '', 'icao' => '<strong>Total</strong>'],
                                    $formattedTotals
                                ));
                            }

                            $headers = collect($headers)
                                ->map(function ($header) {
                                    // Parse the month-year string into a Carbon date
                                    return Carbon::createFromFormat('M, Y', $header);
                                })
                                ->sort()
                                ->map(function ($date) {
                                    // Return the formatted string after sorting
                                    return $date->format('M, Y');
                                })
                                ->toArray();

                            $data   =   [
                                'records'   =>  $monthlyData->values(),
                                'headers'   =>  $headers,
                                'groupByAirport'    =>  $groupByAirport,
                            ];

                            $tableHtml = view('pages.apps.airlines.table.reports', $data)->render();
                            return response()->json(['html' => $tableHtml]);
                        }
                        break;

                    case 'quarterly':
                        $airlines = $query->get();

                        $quarterMap = [
                            1 => 'Q1',
                            2 => 'Q1',
                            3 => 'Q1',
                            4 => 'Q2',
                            5 => 'Q2',
                            6 => 'Q2',
                            7 => 'Q3',
                            8 => 'Q3',
                            9 => 'Q3',
                            10 => 'Q4',
                            11 => 'Q4',
                            12 => 'Q4'
                        ];

                        $quarters = collect();
                        // $quarters    =   [];
                        if ($filterCriteria == 'fromTo') {
                            $fromDate = Carbon::parse($dateFrom);
                            $toDate = Carbon::parse($dateTo);

                            $currentDate = $fromDate->copy();

                            // Loop through each month in the date range
                            while ($currentDate <= $toDate) {
                                $month = (int)$currentDate->format('m');
                                $year = (int)$currentDate->format('Y');

                                $quarterLabel = $quarterMap[$month];

                                // Calculate the quarter's date range
                                $quarterDates = $this->getQuarterDates($year, $quarterLabel);

                                // Adjust fromDate and toDate based on the input date range
                                $adjustedFromDate = max($fromDate, Carbon::parse($quarterDates['fromDate']));
                                $adjustedToDate = min($toDate, Carbon::parse($quarterDates['toDate']));

                                $quarters->push([
                                    'label'     =>  sprintf('%s, %s', $quarterLabel, $year),
                                    // 'fromDate'  =>  $adjustedFromDate->format('Y-m-d'),
                                    // 'toDate'    =>  $adjustedToDate->format('Y-m-d')
                                    'fromDate'  =>  Carbon::parse($adjustedFromDate)->startOfDay(),
                                    'toDate'    =>  Carbon::parse($adjustedToDate)->endOfDay(),
                                ]);

                                $currentDate->addMonth()->startOfMonth();
                            }

                            $quarters = $quarters->unique(function ($item) {
                                return $item['label'];
                            })->values();
                        } else {
                            $months = $request->get('month');
                            $years = $request->get('year');

                            foreach ($years as $year) {
                                foreach ($months as $month) {
                                    $date = Carbon::createFromDate($year, $month, 1);

                                    $quarterLabel   =   $quarterMap[$month];
                                    $startOfMonth   =   $date->copy()->startOfMonth()->format('Y-m-d');
                                    $endOfMonth     =   $date->copy()->endOfMonth()->format('Y-m-d');
                                    $quarters->push([
                                        'label' => sprintf('%s, %s', $quarterLabel, $date->year),
                                        'fromDate'  =>  Carbon::parse($startOfMonth)->startOfDay(),
                                        'toDate'    =>  Carbon::parse($endOfMonth)->endOfDay(),
                                    ]);
                                }
                            }
                        }

                        if ($groupByAirport) {
                            $data   =   [];
                            $headers[]  =   'Airports';
                            $headers[]  =   'Total';
                            $headers[]  =   'Total Flights';
                            //For grand totals
                            $grand_total_array = [
                                'id' => '',
                                'name' => '',
                                'airport_name' => '',
                                'iata' => '',
                                'icao' => '',
                                'Airports' => '',
                                'Total'  =>  '<strong>Grand Total</strong>',
                                'Total Flights' => 0,
                            ];

                            foreach ($quarters as $date_range) {
                                $grand_total_array[$date_range['label']]     =   0;
                            }
                            //For grand totals

                            foreach ($airlines as $airline) {
                                $isFirstAirport = true;
                                $airline_name = $airline->name;
                                $icao = $airline->icao;
                                $iata = $airline->iata;

                                $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                                    ->pluck('airport_id');

                                if ($request->has('airport') && !empty($request->get('airport'))) {
                                    $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $request->get('airport'))->get();
                                } else {
                                    $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $airportIds)->get();
                                }


                                if (isset($airports) && count($airports) > 0) {
                                    //For totals
                                    $total_array = [
                                        'id' => '',
                                        'name' => '',
                                        'airport_name' => '',
                                        'iata' => '',
                                        'icao' => '',
                                        'Airports' => '',
                                        'Total'  =>  '<strong>Total</strong>',
                                        'Total Flights' => 0,
                                    ];

                                    foreach ($quarters as $date_range) {
                                        $total_array[$date_range['label']]     =   0;
                                    }
                                    //For totals

                                    foreach ($airports as $airport) {
                                        $airportRow = [
                                            'id' => $airport->id,
                                            'name' => $isFirstAirport ? '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />' : '',
                                            'airport_name' => $airport->name,
                                            'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                            'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                            'Airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                            'Total'  =>  '',
                                            'Total Flights' => 0,
                                        ];

                                        foreach ($quarters as $date_range) {

                                            $count = \DB::table('flights')
                                                ->where('airline_id', $airline->id)
                                                ->where(function ($query) use ($date_range) {
                                                    $query->where('scheduled_arrival_time', '>=', $date_range['fromDate'])
                                                        ->where('scheduled_departure_time', '<=', $date_range['toDate']);
                                                })
                                                ->where('status', 'Active')
                                                ->whereNotNull('airline_id')
                                                ->whereNull('deleted_at')
                                                ->where(function ($query) use ($airport, $request) {
                                                    if ($request->get('type') === 'Departure') {
                                                        $query->where('departure_airport_id', $airport->id);
                                                    } elseif ($request->get('type') === 'Arrival') {
                                                        $query->where('arrival_airport_id', $airport->id);
                                                    } else {
                                                        $query->where(function ($q) use ($airport) {
                                                            $q->where('departure_airport_id', $airport->id)
                                                                ->orWhere('arrival_airport_id', $airport->id);
                                                        });
                                                    }
                                                })
                                                ->count();

                                            if ($count > 0) {
                                                if (!in_array($date_range['label'], $headers)) {
                                                    $headers[]  =   $date_range['label'];
                                                }

                                                $airportRow[$date_range['label']] = $count;
                                                $airportRow['Total Flights'] += $count;

                                                $total_array['Total Flights']   +=  $count;
                                                $total_array[$date_range['label']]         +=  $count;
                                            }
                                            // else {
                                            //     $airportRow[$date_range['label']] = 0;
                                            // }
                                        }


                                        if ($airportRow['Total Flights'] > 0) {
                                            $data[] = $airportRow;
                                            $isFirstAirport = false; // Subsequent rows won't have the logo
                                        }
                                    }

                                    if ($total_array['Total Flights'] > 0) {
                                        $data[] =   $total_array;

                                        //Sum in grand total
                                        $grand_total_array['Total Flights'] +=  $total_array['Total Flights'];
                                        foreach ($quarters as $date_range) {
                                            $grand_total_array[$date_range['label']]     +=   $total_array[$date_range['label']];
                                        }
                                        //Sum in grand total
                                    }
                                }
                            }

                            if ($grand_total_array['Total Flights'] > 0) {
                                $data[] =   $grand_total_array;
                            }

                            $data   =   [
                                'records'   =>  $data,
                                'headers'   =>  $headers,
                                'groupByAirport'    =>  $groupByAirport,
                            ];

                            $tableHtml = view('pages.apps.airlines.table.reports', $data)->render();
                            return response()->json(['html' => $tableHtml]);
                        } else {
                            $totals = ['flights_count' => 0];

                            foreach ($quarters as $date_range) {
                                $totals[$date_range['label']] = 0;
                            }

                            $monthlyData = $airlines->map(function ($airline) use ($quarters, $h_airports, $request, &$totals, &$headers) {

                                $airline_name = $airline->name;
                                $icao = $airline->icao;
                                $iata = $airline->iata;
                                $data = [
                                    'id' => $airline->id,
                                    'name' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '" title="' . $airline_name . '">
                                                <img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-97px" style="padding: 5px;"width="97px" />
                                             </a>',
                                    'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                    'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                    'flights_count' => 0,
                                ];

                                foreach ($quarters as $date_range) {
                                    $data[$date_range['label']] = 0;
                                }

                                foreach ($quarters as $date_range) {
                                    $count = \DB::table('flights')
                                        ->where('airline_id', $airline->id)
                                        ->where(function ($query) use ($date_range) {
                                            $query->where('scheduled_arrival_time', '>=', $date_range['fromDate'])
                                                ->where('scheduled_departure_time', '<=', $date_range['toDate']);
                                        })
                                        ->where('status', 'Active')
                                        ->whereNull('deleted_at')
                                        ->where(function ($query) use ($h_airports, $request) {
                                            if ($request->get('type') === 'Departure') {
                                                $query->whereIn('departure_airport_id', $h_airports);
                                            } elseif ($request->get('type') === 'Arrival') {
                                                $query->whereIn('arrival_airport_id', $h_airports);
                                            } else {
                                                $query->where(function ($q) use ($h_airports) {
                                                    $q->whereIn('arrival_airport_id', $h_airports)
                                                        ->orWhereIn('departure_airport_id', $h_airports);
                                                });
                                            }
                                        })
                                        ->count();

                                    if ($count > 0) {
                                        if (!in_array($date_range['label'], $headers)) {
                                            $headers[]  =   $date_range['label'];
                                        }

                                        $data[$date_range['label']] += $count;
                                        $data['flights_count'] += $count;

                                        $totals[$date_range['label']] += $count;
                                    }
                                }

                                $totals['flights_count'] += $data['flights_count'];

                                return $data;
                            })->filter(function ($item) {
                                return $item['flights_count'] > 0;
                            })->sortByDesc('flights_count')->values();

                            // Format totals for bold display
                            $formattedTotals = array_map(function ($value) {
                                return is_numeric($value) ? '<strong>' . $value . '</strong>' : $value;
                            }, $totals);

                            // Add the totals row
                            if (count($monthlyData) > 0)
                                $monthlyData->push(array_merge(
                                    ['id' => '', 'name' => '', 'iata' => '', 'icao' => 'Total'],
                                    $formattedTotals
                                ));

                            $headers = collect($headers)
                                ->map(function ($header) {
                                    // Extract quarter (Q1, Q2, Q3, Q4) and year from the string
                                    preg_match('/(Q[1-4]),\s*(\d{4})/', $header, $matches);

                                    $quarter = $matches[1]; // Q1, Q2, Q3, Q4
                                    $year = (int) $matches[2]; // 2024, 2025

                                    // Convert quarter to a number for sorting purposes (Q1 = 1, Q2 = 2, etc.)
                                    $quarterNumber = (int) substr($quarter, 1);

                                    // Return a sortable value as an array [year, quarterNumber]
                                    return ['year' => $year, 'quarter' => $quarterNumber, 'header' => $header];
                                })
                                ->sortBy(function ($item) {
                                    // Sort by year first, then quarter number
                                    return [$item['year'], $item['quarter']];
                                })
                                ->map(function ($item) {
                                    // After sorting, return the original header
                                    return $item['header'];
                                })
                                ->toArray();
                            $data   =   [
                                'records'   =>  $monthlyData->values(),
                                'headers'   =>  $headers,
                                'groupByAirport'    =>  $groupByAirport,
                            ];

                            $tableHtml = view('pages.apps.airlines.table.reports', $data)->render();
                            return response()->json(['html' => $tableHtml]);
                        }

                        break;

                    case 'weekly':
                        $airlines = $query->get();
                        $date_ranges    =   [];

                        if ($filterCriteria == 'fromTo') {


                            $fromDate = Carbon::parse($dateFrom);
                            $toDate = Carbon::parse($dateTo);
                            $current = $fromDate->copy()->startOfWeek(Carbon::SUNDAY);
                            while ($current->lessThanOrEqualTo($dateTo)) {
                                $startDate = $current->copy();
                                $endDate = $current->copy()->endOfWeek(Carbon::SATURDAY);

                                // Adjust start and end dates to be within the given range
                                $adjustedStartDate = max($startDate, $fromDate);
                                $adjustedEndDate = min($endDate, $toDate);

                                if ($adjustedStartDate->lessThanOrEqualTo($adjustedEndDate)) {
                                    $date_ranges[] = [
                                        'year' => $adjustedStartDate->year,
                                        'label' => sprintf(
                                            'WK %02d / %s - %s',
                                            $startDate->weekOfYear,
                                            $startDate->format("dM'y"),
                                            $endDate->format("dM'y")
                                        ),
                                        'fromDate' => $adjustedStartDate->startOfDay(),
                                        'toDate' => $adjustedEndDate->endOfDay(),
                                    ];
                                }
                                $current->addWeek();
                            }
                        } else {
                            $months = $request->get('month');
                            $years = $request->get('year');
                            foreach ($years as $year) {
                                foreach ($months as $month) {
                                    // Get the first and last day of the month
                                    $startOfMonth = Carbon::create($year, $month, 1);
                                    $endOfMonth = $startOfMonth->copy()->endOfMonth();
                                    $current = $startOfMonth->copy()->startOfWeek(Carbon::SUNDAY);
                                    while ($current->lessThanOrEqualTo($endOfMonth)) {
                                        $startDate = $current->copy();
                                        $endDate = $current->copy()->endOfWeek(Carbon::SATURDAY);

                                        // Adjust start and end dates to be within the month's range
                                        $adjustedStartDate = max($startDate, $startOfMonth);
                                        $adjustedEndDate = min($endDate, $endOfMonth);

                                        if ($adjustedStartDate->lessThanOrEqualTo($adjustedEndDate)) {
                                            $date_ranges[] = [
                                                'year' => $adjustedStartDate->year,
                                                'label' => sprintf(
                                                    'WK %02d / %s - %s',
                                                    $startDate->weekOfYear,
                                                    $startDate->format("dM'y"),
                                                    $endDate->format("dM'y")
                                                ),
                                                'fromDate' => $adjustedStartDate->startOfDay(),
                                                'toDate' => $adjustedEndDate->endOfDay(),
                                            ];
                                        }
                                        // Move to the next week
                                        $current->addWeek();
                                    }
                                }
                            }
                        }

                        if ($groupByAirport) {
                            $data   =   [];
                            $headers[]  =   'Airports';
                            $headers[]  =   'Total';
                            $headers[]  =   'Total Flights';
                            //For grand totals
                            $grand_total_array = [
                                'id' => '',
                                'name' => '',
                                'airport_name' => '',
                                'iata' => '',
                                'icao' => '',
                                'Airports' => '',
                                'Total'  =>  '<strong>Grand Total</strong>',
                                'Total Flights' => 0,
                            ];

                            foreach ($date_ranges as $date_range) {
                                $grand_total_array[$date_range['label']]     =   0;
                            }
                            //For grand totals

                            foreach ($airlines as $airline) {

                                $isFirstAirport = true;
                                $airline_name = $airline->name;
                                $icao = $airline->icao;
                                $iata = $airline->iata;

                                $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                                    ->pluck('airport_id');

                                if ($request->has('airport') && !empty($request->get('airport'))) {
                                    $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $request->get('airport'))->get();
                                } else {
                                    $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $airportIds)->get();
                                }


                                if (isset($airports) && count($airports) > 0) {
                                    //For totals
                                    $total_array = [
                                        'id' => '',
                                        'name' => '',
                                        'airport_name' => '',
                                        'iata' => '',
                                        'icao' => '',
                                        'Airports' => '',
                                        'Total'  =>  '<strong>Total</strong>',
                                        'Total Flights' => 0,
                                    ];

                                    foreach ($date_ranges as $date_range) {
                                        $total_array[$date_range['label']]     =   0;
                                    }
                                    //For totals

                                    foreach ($airports as $airport) {
                                        $airportRow = [
                                            'id' => $airport->id,
                                            'name' => $isFirstAirport ? '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />' : '',
                                            'airport_name' => $airport->name,
                                            'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                            'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                            'Airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                            'Total' => '',
                                            'Total Flights' => 0,
                                        ];

                                        foreach ($date_ranges as $date_range) {
                                            $count = \DB::table('flights')
                                                ->where('airline_id', $airline->id)
                                                ->where(function ($query) use ($date_range) {
                                                    $query->where('scheduled_arrival_time', '>=', $date_range['fromDate'])
                                                        ->where('scheduled_departure_time', '<=', $date_range['toDate']);
                                                })
                                                ->where('status', 'Active')
                                                ->whereNotNull('airline_id')
                                                ->whereNull('deleted_at')
                                                ->where(function ($query) use ($airport, $request) {
                                                    if ($request->get('type') === 'Departure') {
                                                        $query->where('departure_airport_id', $airport->id);
                                                    } elseif ($request->get('type') === 'Arrival') {
                                                        $query->where('arrival_airport_id', $airport->id);
                                                    } else {
                                                        $query->where(function ($q) use ($airport) {
                                                            $q->where('departure_airport_id', $airport->id)
                                                                ->orWhere('arrival_airport_id', $airport->id);
                                                        });
                                                    }
                                                })
                                                ->count();

                                            if ($count > 0) {
                                                if (!in_array($date_range['label'], $headers)) {
                                                    $headers[]  =   $date_range['label'];
                                                }
                                                $airportRow[$date_range['label']] = $count;
                                                $airportRow['Total Flights'] += $count;
                                                $total_array['Total Flights']   +=  $count;
                                                $total_array[$date_range['label']]         +=  $count;
                                            }
                                        }


                                        if ($airportRow['Total Flights'] > 0) {

                                            $data[] = $airportRow;

                                            $isFirstAirport = false; // Subsequent rows won't have the logo
                                        }
                                    }

                                    if ($total_array['Total Flights'] > 0) {
                                        $data[] =   $total_array;

                                        //Sum in grand total
                                        $grand_total_array['Total Flights'] +=  $total_array['Total Flights'];
                                        foreach ($date_ranges as $date_range) {
                                            $grand_total_array[$date_range['label']]     +=   $total_array[$date_range['label']];
                                        }
                                        //Sum in grand total
                                    }
                                }
                            }

                            if ($grand_total_array['Total Flights'] > 0) {
                                $data[] =   $grand_total_array;
                            }

                            $data   =   [
                                'records'   =>  $data,
                                'headers'   =>  $headers,
                                'groupByAirport'    =>  $groupByAirport,
                            ];

                            $tableHtml = view('pages.apps.airlines.table.reports', $data)->render();
                            return response()->json(['html' => $tableHtml]);
                        } else {
                            $totals = ['flights_count' => 0];

                            foreach ($date_ranges as $date_range) {
                                $totals[$date_range['label']] = 0;
                            }
                            $monthlyData = $airlines->map(function ($airline) use ($date_ranges, $h_airports, $request, &$totals, &$headers) {
                                $airline_name = $airline->name;
                                $icao = $airline->icao;
                                $iata = $airline->iata;
                                $data = [
                                    'id' => $airline->id,
                                    'name' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '" title="' . $airline_name . '">
                                                <img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-97px" style="padding: 5px;" width="97px" />
                                             </a>',
                                    'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                    'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                    'flights_count' => 0,
                                ];

                                foreach ($date_ranges as $date_range) {
                                    $fromDateCarbon = Carbon::parse($date_range['fromDate']);
                                    $monthKey = $fromDateCarbon->format('M') . ', ' . $fromDateCarbon->format('Y');

                                    $count = \DB::table('flights')
                                        ->where('airline_id', $airline->id)
                                        ->where(function ($query) use ($date_range) {
                                            $query->where('scheduled_arrival_time', '>=', $date_range['fromDate'])
                                                ->where('scheduled_departure_time', '<=', $date_range['toDate']);
                                        })
                                        ->where('status', 'Active')
                                        ->whereNull('deleted_at')
                                        ->where(function ($query) use ($h_airports, $request) {
                                            if ($request->get('type') === 'Departure') {
                                                $query->whereIn('departure_airport_id', $h_airports);
                                            } elseif ($request->get('type') === 'Arrival') {
                                                $query->whereIn('arrival_airport_id', $h_airports);
                                            } else {
                                                $query->where(function ($q) use ($h_airports) {
                                                    $q->whereIn('arrival_airport_id', $h_airports)
                                                        ->orWhereIn('departure_airport_id', $h_airports);
                                                });
                                            }
                                        })
                                        ->count();

                                    // Only add the month key if the count is greater than 0
                                    if ($count > 0) {
                                        if (!in_array($date_range['label'], $headers)) {
                                            $headers[]  =   $date_range['label'];
                                        }
                                        $data[$date_range['label']] = $count;
                                        $data['flights_count'] += $count;
                                        $totals[$date_range['label']] += $count;
                                    }
                                }

                                $totals['flights_count'] += $data['flights_count'];

                                return $data;
                            })->filter(function ($item) {
                                return $item['flights_count'] > 0;
                            })->sortByDesc('flights_count')->values();

                            $formattedTotals = array_map(function ($value) {
                                if ($value > 0) {
                                    return is_numeric($value) ? '<strong>' . $value . '</strong>' : $value;
                                }
                            }, $totals);

                            if (count($monthlyData) > 0) {
                                $totalsArray    =   [
                                    'id' => '',
                                    'name' => '',
                                    'iata' => '',
                                    'icao' => '<strong>Total</strong>'
                                ];
                                foreach ($formattedTotals as $key => $formattedTotal) {
                                    $totalsArray[$key]  =  $formattedTotal;
                                }
                                $monthlyData->push($totalsArray);
                            }

                            $data   =   [
                                'records'   =>  $monthlyData->values(),
                                'headers'   =>  $headers,
                                'groupByAirport'    =>  $groupByAirport,
                            ];

                            $tableHtml = view('pages.apps.airlines.table.reports', $data)->render();
                            return response()->json(['html' => $tableHtml]);
                        }

                        break;

                    case 'yearly':
                        $airlines = $query->get();

                        $date_ranges    =   [];
                        if ($filterCriteria == 'fromTo') {
                            $startDate = Carbon::parse($dateFrom);
                            $endDate = Carbon::parse($dateTo);

                            $currentDate = $startDate->copy();

                            while ($currentDate->year <= $endDate->year) {
                                $yearStart = $currentDate->copy()->startOfYear();
                                $yearEnd = $currentDate->copy()->endOfYear();

                                if ($currentDate->year === $startDate->year) {
                                    $yearStart = $startDate->copy();
                                }

                                if ($currentDate->year === $endDate->year) {
                                    $yearEnd = $endDate->copy();
                                }

                                $date_ranges[] = [
                                    'label' => $currentDate->year,
                                    // 'fromDate' => $yearStart->format('Y-m-d'),
                                    // 'toDate' => $yearEnd->format('Y-m-d')
                                    'fromDate'  =>  Carbon::parse($yearStart)->startOfDay(),
                                    'toDate'    =>  Carbon::parse($yearEnd)->endOfDay(),
                                ];

                                $currentDate->addYear();
                            }
                        } else {
                            $selectedMonths = $request->get('month');
                            $selectedYears = $request->get('year');
                            foreach ($selectedYears as  $selectedYear) {
                                foreach ($selectedMonths as  $selectedMonth) {
                                    $fromDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->startOfMonth()->format('Y-m-d');
                                    $toDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->endOfMonth()->format('Y-m-d');

                                    $date_ranges[]  =   [
                                        'label'     =>  $selectedYear,
                                        'fromDate'  =>  Carbon::parse($fromDate)->startOfDay(),
                                        'toDate'    =>  Carbon::parse($toDate)->endOfDay(),
                                    ];
                                }
                            }
                        }
                        if ($groupByAirport) {
                            $data   =   [];
                            $headers[]  =   'Airports';
                            $headers[]  =   'Total';
                            $headers[]  =   'Total Flights';
                            //For grand totals
                            $grand_total_array = [
                                'id' => '',
                                'name' => '',
                                'airport_name' => '',
                                'iata' => '',
                                'icao' => '',
                                'Airports' => '',
                                'Total'  =>  '<strong>Grand Total</strong>',
                                'Total Flights' => 0,
                            ];

                            foreach ($date_ranges as $date_range) {
                                $grand_total_array[$date_range['label']]     =   0;
                            }
                            //For grand totals

                            foreach ($airlines as $airline) {

                                $isFirstAirport = true;
                                $airline_name = $airline->name;
                                $icao = $airline->icao;
                                $iata = $airline->iata;

                                $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                                    ->pluck('airport_id');

                                if ($request->has('airport') && !empty($request->get('airport'))) {
                                    $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $request->get('airport'))->get();
                                } else {
                                    $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $airportIds)->get();
                                }


                                if (isset($airports) && count($airports) > 0) {
                                    //For totals
                                    $total_array = [
                                        'id' => '',
                                        'name' => '',
                                        'airport_name' => '',
                                        'iata' => '',
                                        'icao' => '',
                                        'Airports' => '',
                                        'Total'  =>  '<strong>Total</strong>',
                                        'Total Flights' => 0,
                                    ];

                                    foreach ($date_ranges as $date_range) {
                                        $total_array[$date_range['label']]     =   0;
                                    }
                                    //For totals

                                    foreach ($airports as $airport) {
                                        $airportRow = [
                                            'id' => $airport->id,
                                            'name' => $isFirstAirport ? '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />' : '',
                                            'airport_name' => $airport->name,
                                            'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                            'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                            'Airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                            'Total'  =>  '',
                                            'Total Flights' => 0,
                                        ];

                                        foreach ($date_ranges as $date_range) {
                                            $count = \DB::table('flights')
                                                ->where('airline_id', $airline->id)
                                                ->where(function ($query) use ($date_range) {
                                                    $query->where('scheduled_arrival_time', '>=', $date_range['fromDate'])
                                                        ->where('scheduled_departure_time', '<=', $date_range['toDate']);
                                                })
                                                ->where('status', 'Active')
                                                ->whereNotNull('airline_id')
                                                ->whereNull('deleted_at')
                                                ->where(function ($query) use ($airport, $request) {
                                                    if ($request->get('type') === 'Departure') {
                                                        $query->where('departure_airport_id', $airport->id);
                                                    } elseif ($request->get('type') === 'Arrival') {
                                                        $query->where('arrival_airport_id', $airport->id);
                                                    } else {
                                                        $query->where(function ($q) use ($airport) {
                                                            $q->where('departure_airport_id', $airport->id)
                                                                ->orWhere('arrival_airport_id', $airport->id);
                                                        });
                                                    }
                                                })
                                                ->count();

                                            if ($count > 0) {
                                                if (!in_array($date_range['label'], $headers)) {
                                                    $headers[]  =   $date_range['label'];
                                                }
                                                $airportRow[$date_range['label']] = $count;
                                                $airportRow['Total Flights'] += $count;
                                                $total_array['Total Flights']   +=  $count;
                                                $total_array[$date_range['label']]         +=  $count;
                                            }
                                        }


                                        if ($airportRow['Total Flights'] > 0) {

                                            $data[] = $airportRow;

                                            $isFirstAirport = false; // Subsequent rows won't have the logo
                                        }
                                    }

                                    if ($total_array['Total Flights'] > 0) {
                                        $data[] =   $total_array;

                                        //Sum in grand total
                                        $grand_total_array['Total Flights'] +=  $total_array['Total Flights'];
                                        $col_headers    =   [];
                                        foreach ($date_ranges as $date_range) {
                                            if (!in_array($date_range['label'], $col_headers)) {
                                                $col_headers[]  =   $date_range['label'];
                                                $grand_total_array[$date_range['label']]     +=   $total_array[$date_range['label']];
                                            }
                                        }
                                        //Sum in grand total
                                    }
                                }
                            }

                            if ($grand_total_array['Total Flights'] > 0) {
                                $data[] =   $grand_total_array;
                            }

                            $data   =   [
                                'records'   =>  $data,
                                'headers'   =>  $headers,
                                'groupByAirport'    =>  $groupByAirport,
                            ];

                            $tableHtml = view('pages.apps.airlines.table.reports', $data)->render();
                            return response()->json(['html' => $tableHtml]);
                        } else {
                            $totals = ['flights_count' => 0];

                            foreach ($date_ranges as $date_range) {
                                $totals[$date_range['label']] = 0;
                            }
                            $monthlyData = $airlines->map(function ($airline) use ($date_ranges, $h_airports, $request, &$totals, &$headers) {
                                $airline_name = $airline->name;
                                $icao = $airline->icao;
                                $iata = $airline->iata;
                                $data = [
                                    'id' => $airline->id,
                                    'name' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '" title="' . $airline_name . '">
                                                <img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-97px" style="padding: 5px;" width="97px" />
                                             </a>',
                                    'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                    'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                    'flights_count' => 0,
                                ];

                                foreach ($date_ranges as $date_range) {
                                    $fromDateCarbon = Carbon::parse($date_range['fromDate']);
                                    $monthKey = $fromDateCarbon->format('M') . ', ' . $fromDateCarbon->format('Y');

                                    $count = \DB::table('flights')
                                        ->where('airline_id', $airline->id)
                                        ->where(function ($query) use ($date_range) {
                                            $query->where('scheduled_arrival_time', '>=', $date_range['fromDate'])
                                                ->where('scheduled_departure_time', '<=', $date_range['toDate']);
                                        })
                                        ->where('status', 'Active')
                                        ->whereNull('deleted_at')
                                        ->where(function ($query) use ($h_airports, $request) {
                                            if ($request->get('type') === 'Departure') {
                                                $query->whereIn('departure_airport_id', $h_airports);
                                            } elseif ($request->get('type') === 'Arrival') {
                                                $query->whereIn('arrival_airport_id', $h_airports);
                                            } else {
                                                $query->where(function ($q) use ($h_airports) {
                                                    $q->whereIn('arrival_airport_id', $h_airports)
                                                        ->orWhereIn('departure_airport_id', $h_airports);
                                                });
                                            }
                                        })
                                        ->count();

                                    // Only add the month key if the count is greater than 0
                                    if ($count > 0) {
                                        if (!in_array($date_range['label'], $headers)) {
                                            $headers[]  =   $date_range['label'];
                                        }
                                        $data[$date_range['label']] = $count;
                                        $data['flights_count'] += $count;
                                        $totals[$date_range['label']] += $count;
                                    }
                                }

                                $totals['flights_count'] += $data['flights_count'];

                                return $data;
                            })->filter(function ($item) {
                                return $item['flights_count'] > 0;
                            })->sortByDesc('flights_count')->values();

                            $formattedTotals = array_map(function ($value) {
                                if ($value > 0) {
                                    return is_numeric($value) ? '<strong>' . $value . '</strong>' : $value;
                                }
                            }, $totals);

                            if (count($monthlyData) > 0) {
                                $totalsArray    =   [
                                    'id' => '',
                                    'name' => '',
                                    'iata' => '',
                                    'icao' => '<strong>Total</strong>'
                                ];
                                foreach ($formattedTotals as $key => $formattedTotal) {
                                    $totalsArray[$key]  =  $formattedTotal;
                                }
                                $monthlyData->push($totalsArray);
                            }

                            $data   =   [
                                'records'   =>  $monthlyData->values(),
                                'headers'   =>  $headers,
                                'groupByAirport'    =>  $groupByAirport,
                            ];

                            $tableHtml = view('pages.apps.airlines.table.reports', $data)->render();
                            return response()->json(['html' => $tableHtml]);
                        }

                        break;

                    case 'daily':
                        $airlines = $query->get();

                        $date_ranges    =   [];
                        if ($filterCriteria == 'fromTo') {
                            $startDate = Carbon::parse($dateFrom);
                            $endDate = Carbon::parse($dateTo);

                            $currentDate = $startDate->copy(); // Start from the $dateFrom

                            while ($currentDate->lte($endDate)) {
                                $label = $currentDate->format('Y-m-d');
                                $fromDate = $currentDate->startOfDay()->format('Y-m-d H:i:s');
                                $toDate = $currentDate->endOfDay()->format('Y-m-d H:i:s');
                                $date_ranges[] = [
                                    'label' => $label,
                                    // 'fromDate' => $fromDate,
                                    // 'toDate' => $toDate,
                                    'fromDate'  =>  Carbon::parse($fromDate)->startOfDay(),
                                    'toDate'    =>  Carbon::parse($toDate)->endOfDay(),
                                ];

                                $currentDate->addDay();
                            }

                            if ($currentDate->format('Y-m-d') == $endDate->format('Y-m-d')) {
                                $label = $endDate->format('Y-m-d');
                                $fromDate = $endDate->startOfDay()->format('Y-m-d H:i:s');
                                $toDate = $endDate->endOfDay()->format('Y-m-d H:i:s');

                                $date_ranges[] = [
                                    'label' => $label,
                                    // 'fromDate' => $fromDate,
                                    // 'toDate' => $toDate,
                                    'fromDate'  =>  Carbon::parse($fromDate)->startOfDay(),
                                    'toDate'    =>  Carbon::parse($toDate)->endOfDay(),
                                ];
                            }
                        } else {
                            $selectedMonths = $request->get('month');
                            $selectedYears = $request->get('year');

                            foreach ($selectedYears as $selectedYear) {
                                foreach ($selectedMonths as $selectedMonth) {
                                    // Get the first and last date of the selected month
                                    $startOfMonth = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->startOfDay();
                                    $endOfMonth = $startOfMonth->copy()->endOfMonth()->endOfDay(); // end of the month, 23:59:59

                                    // Loop through each day in the month
                                    for ($currentDate = $startOfMonth; $currentDate->lte($endOfMonth); $currentDate->addDay()) {
                                        $date_ranges[] = [
                                            'label' => $currentDate->format('Y-m-d'),  // Only date, no time
                                            'fromDate'  =>  Carbon::parse($currentDate)->startOfDay(),
                                            'toDate'    =>  Carbon::parse($currentDate)->endOfDay(),
                                            // 'fromDate' => $currentDate->startOfDay()->format('Y-m-d H:i:s'), // fromDate is start of the day
                                            // 'toDate' => $currentDate->endOfDay()->format('Y-m-d H:i:s'),   // toDate is end of the day (23:59:59)
                                        ];
                                    }
                                }
                            }
                        }

                        if ($groupByAirport) {
                            $data   =   [];
                            $headers[]  =   'Airports';
                            $headers[]  =   'Total';
                            $headers[]  =   'Total Flights';
                            //For grand totals
                            $grand_total_array = [
                                'id' => '',
                                'name' => '',
                                'airport_name' => '',
                                'iata' => '',
                                'icao' => '',
                                'Airports' => '',
                                'Total'  =>  '<strong>Grand Total</strong>',
                                'Total Flights' => 0,
                            ];

                            foreach ($date_ranges as $date_range) {
                                $grand_total_array[$date_range['label']]     =   0;
                            }
                            //For grand totals

                            foreach ($airlines as $airline) {

                                $isFirstAirport = true;
                                $airline_name = $airline->name;
                                $icao = $airline->icao;
                                $iata = $airline->iata;

                                $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                                    ->pluck('airport_id');

                                if ($request->has('airport') && !empty($request->get('airport'))) {
                                    $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $request->get('airport'))->get();
                                } else {
                                    $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $airportIds)->get();
                                }


                                if (isset($airports) && count($airports) > 0) {
                                    //For totals
                                    $total_array = [
                                        'id' => '',
                                        'name' => '',
                                        'airport_name' => '',
                                        'iata' => '',
                                        'icao' => '',
                                        'Airports' => '',
                                        'Total'  =>  '<strong>Total</strong>',
                                        'Total Flights' => 0,
                                    ];

                                    foreach ($date_ranges as $date_range) {
                                        $total_array[$date_range['label']]     =   0;
                                    }
                                    //For totals

                                    foreach ($airports as $airport) {
                                        $airportRow = [
                                            'id' => $airport->id,
                                            'name' => $isFirstAirport ? '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />' : '',
                                            'airport_name' => $airport->name,
                                            'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                            'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                            'Airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                            'Total'  =>  '',
                                            'Total Flights' => 0,
                                        ];

                                        foreach ($date_ranges as $date_range) {
                                            $count = \DB::table('flights')
                                                ->where('airline_id', $airline->id)
                                                ->where(function ($query) use ($date_range) {
                                                    $query->where('scheduled_arrival_time', '>=', $date_range['fromDate'])
                                                        ->where('scheduled_departure_time', '<=', $date_range['toDate']);
                                                })
                                                ->where('status', 'Active')
                                                ->whereNotNull('airline_id')
                                                ->whereNull('deleted_at')
                                                ->where(function ($query) use ($airport, $request) {
                                                    if ($request->get('type') === 'Departure') {
                                                        $query->where('departure_airport_id', $airport->id);
                                                    } elseif ($request->get('type') === 'Arrival') {
                                                        $query->where('arrival_airport_id', $airport->id);
                                                    } else {
                                                        $query->where(function ($q) use ($airport) {
                                                            $q->where('departure_airport_id', $airport->id)
                                                                ->orWhere('arrival_airport_id', $airport->id);
                                                        });
                                                    }
                                                })
                                                ->count();

                                            if ($count > 0) {
                                                if (!in_array($date_range['label'], $headers)) {
                                                    $headers[]  =   $date_range['label'];
                                                }
                                                $airportRow[$date_range['label']] = $count;
                                                $airportRow['Total Flights'] += $count;
                                                $total_array['Total Flights']   +=  $count;
                                                $total_array[$date_range['label']]         +=  $count;
                                            }
                                        }


                                        if ($airportRow['Total Flights'] > 0) {

                                            $data[] = $airportRow;

                                            $isFirstAirport = false; // Subsequent rows won't have the logo
                                        }
                                    }

                                    if ($total_array['Total Flights'] > 0) {
                                        $data[] =   $total_array;

                                        //Sum in grand total
                                        $grand_total_array['Total Flights'] +=  $total_array['Total Flights'];
                                        foreach ($date_ranges as $date_range) {
                                            $grand_total_array[$date_range['label']]     +=   $total_array[$date_range['label']];
                                        }
                                        //Sum in grand total
                                    }
                                }
                            }

                            if ($grand_total_array['Total Flights'] > 0) {
                                $data[] =   $grand_total_array;
                            }

                            $data   =   [
                                'records'   =>  $data,
                                'headers'   =>  $headers,
                                'groupByAirport'    =>  $groupByAirport,
                            ];

                            $tableHtml = view('pages.apps.airlines.table.reports', $data)->render();
                            return response()->json(['html' => $tableHtml]);
                        } else {
                            $totals = ['flights_count' => 0];

                            foreach ($date_ranges as $date_range) {
                                $totals[$date_range['label']] = 0;
                            }
                            $monthlyData = $airlines->map(function ($airline) use ($date_ranges, $h_airports, $request, &$totals, &$headers) {
                                $airline_name = $airline->name;
                                $icao = $airline->icao;
                                $iata = $airline->iata;
                                $data = [
                                    'id' => $airline->id,
                                    'name' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '" title="' . $airline_name . '">
                                                <img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-97px" style="padding: 5px;" width="97px" />
                                             </a>',
                                    'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                    'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                    'flights_count' => 0,
                                ];

                                foreach ($date_ranges as $date_range) {
                                    $count = \DB::table('flights')
                                        ->where('airline_id', $airline->id)
                                        ->where(function ($query) use ($date_range) {
                                            $query->where('scheduled_arrival_time', '>=', $date_range['fromDate'])
                                                ->where('scheduled_departure_time', '<=', $date_range['toDate']);
                                        })
                                        ->where('status', 'Active')
                                        ->whereNull('deleted_at')
                                        ->where(function ($query) use ($h_airports, $request) {
                                            if ($request->get('type') === 'Departure') {
                                                $query->whereIn('departure_airport_id', $h_airports);
                                            } elseif ($request->get('type') === 'Arrival') {
                                                $query->whereIn('arrival_airport_id', $h_airports);
                                            } else {
                                                $query->where(function ($q) use ($h_airports) {
                                                    $q->whereIn('arrival_airport_id', $h_airports)
                                                        ->orWhereIn('departure_airport_id', $h_airports);
                                                });
                                            }
                                        })
                                        ->count();

                                    // Only add the month key if the count is greater than 0
                                    if ($count > 0) {
                                        if (!in_array($date_range['label'], $headers)) {
                                            $headers[]  =   $date_range['label'];
                                        }
                                        $data[$date_range['label']] = $count;
                                        $data['flights_count'] += $count;
                                        $totals[$date_range['label']] += $count;
                                    }
                                }

                                $totals['flights_count'] += $data['flights_count'];

                                return $data;
                            })->filter(function ($item) {
                                return $item['flights_count'] > 0;
                            })->sortByDesc('flights_count')->values();

                            $formattedTotals = array_map(function ($value) {
                                if ($value > 0) {
                                    return is_numeric($value) ? '<strong>' . $value . '</strong>' : $value;
                                }
                            }, $totals);

                            if (count($monthlyData) > 0) {
                                $totalsArray    =   [
                                    'id' => '',
                                    'name' => '',
                                    'iata' => '',
                                    'icao' => '<strong>Total</strong>'
                                ];
                                foreach ($formattedTotals as $key => $formattedTotal) {
                                    $totalsArray[$key]  =  $formattedTotal;
                                }
                                $monthlyData->push($totalsArray);
                            }

                            $data   =   [
                                'records'   =>  $monthlyData->values(),
                                'headers'   =>  $headers,
                                'groupByAirport'    =>  $groupByAirport,
                            ];

                            $tableHtml = view('pages.apps.airlines.table.reports', $data)->render();
                            return response()->json(['html' => $tableHtml]);
                        }

                        break;

                    case 'weekdays':
                        $airlines = $query->get();

                        $date_ranges    =   [];
                        if ($filterCriteria == 'fromTo') {
                            $startDate = Carbon::parse($dateFrom);
                            $endDate = Carbon::parse($dateTo);
                            $currentDate = $startDate->copy(); // Start from the given start date

                            while ($currentDate->lte($endDate)) {
                                $dayName = $currentDate->format('l'); // 'l' outputs the day name

                                $label = $dayName;

                                $fromDate = $currentDate->startOfDay()->format('Y-m-d H:i:s');
                                $toDate = $currentDate->endOfDay()->format('Y-m-d H:i:s');

                                $date_ranges[] = [
                                    'label' => $label,
                                    'fromDate' => $fromDate,
                                    'toDate' => $toDate,
                                ];

                                $currentDate->addDay();
                            }

                            if ($currentDate->format('Y-m-d') == $endDate->format('Y-m-d')) {
                                $dayName = $currentDate->format('l'); // 'l' outputs the day name

                                $label = $dayName;
                                $fromDate = $endDate->startOfDay()->format('Y-m-d H:i:s');
                                $toDate = $endDate->endOfDay()->format('Y-m-d H:i:s');

                                $date_ranges[] = [
                                    'label' => $label,
                                    'fromDate' => $fromDate,
                                    'toDate' => $toDate,
                                ];
                            }
                        } else {
                            $selectedMonths = $request->get('month');
                            $selectedYears = $request->get('year');

                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    // Create start and end dates for the given month and year
                                    $startDate = Carbon::create($year, $month, 1)->startOfMonth();
                                    $endDate = Carbon::create($year, $month, 1)->endOfMonth();

                                    $currentDate = $startDate->copy();

                                    while ($currentDate->lte($endDate)) {
                                        // Format the day name (e.g., "Monday", "Tuesday")
                                        $dayName = $currentDate->format('l'); // 'l' outputs the full name of the weekday

                                        // If it's the first day, show the name directly
                                        if ($currentDate->isSameDay($startDate)) {
                                            $label = $dayName;
                                        } else {
                                            // For subsequent days, show the day name
                                            $label = $dayName;
                                        }

                                        // Set the fromDate and toDate for each day
                                        $fromDate = $currentDate->startOfDay()->format('Y-m-d H:i:s');
                                        $toDate = $currentDate->endOfDay()->format('Y-m-d H:i:s');

                                        // Add the date range to the array
                                        $date_ranges[] = [
                                            'label' => $label,
                                            'fromDate' => $fromDate,
                                            'toDate' => $toDate,
                                        ];

                                        // Move to the next day
                                        $currentDate->addDay();
                                    }
                                }
                            }
                        }

                        if ($groupByAirport) {
                            $data   =   [];
                            $headers[]  =   'Airports';
                            $headers[]  =   'Total';
                            $headers[]  =   'Total Flights';
                            //For grand totals
                            $grand_total_array = [
                                'id' => '',
                                'name' => '',
                                'airport_name' => '',
                                'iata' => '',
                                'icao' => '',
                                'Airports' => '',
                                'Total'  =>  '<strong>Grand Total</strong>',
                                'Total Flights' => 0,
                            ];

                            foreach ($date_ranges as $date_range) {
                                $grand_total_array[$date_range['label']]     =   0;
                            }
                            //For grand totals

                            foreach ($airlines as $airline) {

                                $isFirstAirport = true;
                                $airline_name = $airline->name;
                                $icao = $airline->icao;
                                $iata = $airline->iata;

                                $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                                    ->pluck('airport_id');

                                if ($request->has('airport') && !empty($request->get('airport'))) {
                                    $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $request->get('airport'))->get();
                                } else {
                                    $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $airportIds)->get();
                                }

                                if (isset($airports) && count($airports) > 0) {
                                    //For totals
                                    $total_array = [
                                        'id' => '',
                                        'name' => '',
                                        'airport_name' => '',
                                        'iata' => '',
                                        'icao' => '',
                                        'Airports' => '',
                                        'Total'  =>  '<strong>Total</strong>',
                                        'Total Flights' => 0,
                                    ];

                                    foreach ($date_ranges as $date_range) {
                                        $total_array[$date_range['label']]     =   0;
                                    }
                                    //For totals

                                    foreach ($airports as $airport) {
                                        $airportRow = [
                                            'id' => $airport->id,
                                            'name' => $isFirstAirport ? '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />' : '',
                                            'airport_name' => $airport->name,
                                            'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                            'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                            'Airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                            'Total'  =>  '',
                                            'Total Flights' => 0,
                                        ];
                                        foreach ($date_ranges as $date_range) {
                                            $airportRow[$date_range['label']]     =   0;
                                        }
                                        foreach ($date_ranges as $date_range) {
                                            $count = \DB::table('flights')
                                                ->where('airline_id', $airline->id)
                                                ->where(function ($query) use ($date_range) {
                                                    $query->where('scheduled_arrival_time', '>=', $date_range['fromDate'])
                                                        ->where('scheduled_departure_time', '<=', $date_range['toDate']);
                                                })
                                                ->where('status', 'Active')
                                                ->whereNotNull('airline_id')
                                                ->whereNull('deleted_at')
                                                ->where(function ($query) use ($airport, $request) {
                                                    if ($request->get('type') === 'Departure') {
                                                        $query->where('departure_airport_id', $airport->id);
                                                    } elseif ($request->get('type') === 'Arrival') {
                                                        $query->where('arrival_airport_id', $airport->id);
                                                    } else {
                                                        $query->where(function ($q) use ($airport) {
                                                            $q->where('departure_airport_id', $airport->id)
                                                                ->orWhere('arrival_airport_id', $airport->id);
                                                        });
                                                    }
                                                })
                                                ->count();

                                            if ($count > 0) {
                                                if (!in_array($date_range['label'], $headers)) {
                                                    $headers[]  =   $date_range['label'];
                                                }
                                                $airportRow[$date_range['label']] += $count;
                                                $airportRow['Total Flights'] += $count;
                                                $total_array['Total Flights']   +=  $count;
                                                $total_array[$date_range['label']]         +=  $count;
                                            }
                                        }


                                        if ($airportRow['Total Flights'] > 0) {

                                            $data[] = $airportRow;

                                            $isFirstAirport = false; // Subsequent rows won't have the logo
                                        }
                                    }

                                    if ($total_array['Total Flights'] > 0) {
                                        $data[] =   $total_array;

                                        //Sum in grand total
                                        $grand_total_array['Total Flights'] +=  $total_array['Total Flights'];
                                        foreach ($date_ranges as $date_range) {
                                            $grand_total_array[$date_range['label']]     +=   $total_array[$date_range['label']];
                                        }
                                        //Sum in grand total
                                    }
                                }
                            }

                            if ($grand_total_array['Total Flights'] > 0) {
                                $data[] =   $grand_total_array;
                            }

                            $data   =   [
                                'records'   =>  $data,
                                'headers'   =>  $headers,
                                'groupByAirport'    =>  $groupByAirport,
                            ];

                            $tableHtml = view('pages.apps.airlines.table.reports', $data)->render();
                            return response()->json(['html' => $tableHtml]);
                        } else {
                            $totals = ['flights_count' => 0];

                            foreach ($date_ranges as $date_range) {
                                $totals[$date_range['label']] = 0;
                            }
                            $monthlyData = $airlines->map(function ($airline) use ($date_ranges, $h_airports, $request, &$totals, &$headers) {
                                $airline_name = $airline->name;
                                $icao = $airline->icao;
                                $iata = $airline->iata;
                                $data = [
                                    'id' => $airline->id,
                                    'name' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '" title="' . $airline_name . '">
                                                <img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-97px" style="padding: 5px;" width="97px" />
                                             </a>',
                                    'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                    'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                    'flights_count' => 0,
                                ];
                                foreach ($date_ranges as $date_range) {
                                    $data[$date_range['label']] = 0;
                                }

                                foreach ($date_ranges as $date_range) {

                                    $count = \DB::table('flights')
                                        ->where('airline_id', $airline->id)
                                        ->where(function ($query) use ($date_range) {
                                            $query->where('scheduled_arrival_time', '>=', $date_range['fromDate'])
                                                ->where('scheduled_departure_time', '<=', $date_range['toDate']);
                                        })
                                        ->where('status', 'Active')
                                        ->whereNull('deleted_at')
                                        ->where(function ($query) use ($h_airports, $request) {
                                            if ($request->get('type') === 'Departure') {
                                                $query->whereIn('departure_airport_id', $h_airports);
                                            } elseif ($request->get('type') === 'Arrival') {
                                                $query->whereIn('arrival_airport_id', $h_airports);
                                            } else {
                                                $query->where(function ($q) use ($h_airports) {
                                                    $q->whereIn('arrival_airport_id', $h_airports)
                                                        ->orWhereIn('departure_airport_id', $h_airports);
                                                });
                                            }
                                        })
                                        ->count();

                                    // Only add the month key if the count is greater than 0
                                    if ($count > 0) {
                                        if (!in_array($date_range['label'], $headers)) {
                                            $headers[]  =   $date_range['label'];
                                        }
                                        $data[$date_range['label']] += $count;
                                        $data['flights_count'] += $count;
                                        $totals[$date_range['label']] += $count;
                                    }
                                }

                                $totals['flights_count'] += $data['flights_count'];

                                return $data;
                            })->filter(function ($item) {
                                return $item['flights_count'] > 0;
                            })->sortByDesc('flights_count')->values();

                            $formattedTotals = array_map(function ($value) {
                                if ($value > 0) {
                                    return is_numeric($value) ? '<strong>' . $value . '</strong>' : $value;
                                }
                            }, $totals);

                            if (count($monthlyData) > 0) {
                                $totalsArray    =   [
                                    'id' => '',
                                    'name' => '',
                                    'iata' => '',
                                    'icao' => '<strong>Total</strong>'
                                ];
                                foreach ($formattedTotals as $key => $formattedTotal) {
                                    $totalsArray[$key]  =  $formattedTotal;
                                }
                                $monthlyData->push($totalsArray);
                            }

                            $data   =   [
                                'records'   =>  $monthlyData->values(),
                                'headers'   =>  $headers,
                                'groupByAirport'    =>  $groupByAirport,
                            ];

                            $tableHtml = view('pages.apps.airlines.table.reports', $data)->render();
                            return response()->json(['html' => $tableHtml]);
                        }

                        break;
                }


                if (!$groupByAirport && $request->get('period') === 'weekdays' && $request->has('month') && $request->has('year')) {
                    $selectedMonths = $request->get('month');
                    $selectedYears = $request->get('year');

                    $airlines = $query->get();

                    $weekdaysData = $airlines->map(function ($airline) use ($selectedYears, $selectedMonths, $request, $AuthEmployeeAirportIds) {
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        $data = [
                            'id' => $airline->id,
                            'name' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '" title="' . $airline_name . '">
                            <img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-97px" style="padding: 5px;"width="97px" />
                          </a>',
                            'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => 0, // Initialize total flight count
                        ];

                        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        foreach ($weekdays as $weekday) {
                            $data[$weekday] = 0; // Initialize flight count for each weekday
                        }
                        $h_airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id')->toArray();
                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                foreach (range(1, $daysInMonth) as $day) {
                                    $date = Carbon::create($year, $month, $day);
                                    $dayOfWeek = $date->format('l'); // Get weekday name (e.g., Monday)

                                    // Count flights for this day
                                    $count = \DB::table('flights')
                                        ->whereDate('scheduled_arrival_time', $date->toDateString())
                                        ->whereYear('scheduled_arrival_time', $year)
                                        // ->whereYear('scheduled_arrival_time', $year)
                                        ->where('airline_id', $airline->id)
                                        ->where('status', 'Active')
                                        ->whereNotNull('airline_id')
                                        ->whereNull('deleted_at')
                                        // ->where(function ($query) use ($h_airports) {
                                        //     $query->whereIn('arrival_airport_id', $h_airports)
                                        //         ->orWhereIn('departure_airport_id', $h_airports);
                                        // })
                                        ->where(function ($query) use ($h_airports, $request) {
                                            if ($request->get('type') === 'Departure') {
                                                $query->whereIn('departure_airport_id', $h_airports);
                                            } elseif ($request->get('type') === 'Arrival') {
                                                $query->whereIn('arrival_airport_id', $h_airports);
                                            } else {
                                                $query->where(function ($q) use ($h_airports) {
                                                    $q->whereIn('departure_airport_id', $h_airports)
                                                        ->orwhereIn('arrival_airport_id', $h_airports);
                                                });
                                            }
                                        })
                                        // ->whereDate('scheduled_arrival_time', $date->toDateString())
                                        ->count();

                                    $data[$dayOfWeek] += $count; // Add count to the respective weekday
                                    $data['flights_count'] += $count; // Update total flights
                                }
                            }
                        }

                        return $data;
                    });

                    return response()->json([
                        'data' => $weekdaysData,
                    ]);
                }

                if (!$groupByAirport && $request->get('period') === 'weekly' && $request->has('year') && $request->has('month')) {
                    $selectedMonths = $request->get('month');
                    $selectedYears = $request->get('year');
                    $airlines = $query->get();
                    $columns = [];

                    $weeklyData = $airlines->map(function ($airline) use ($selectedMonths, $selectedYears, &$columns, $request, $h_airports, $AuthEmployeeAirportIds): ?array {
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;
                        $h_airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id')->toArray();

                        // Initialize the data array with the airline details
                        $data = [
                            'id' => $airline->id,
                            'name' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '" title="' . $airline_name . '"><img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-97px" style="padding: 5px;"width="97px" /></a>',
                            'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => 0,  // This will store the total count
                        ];

                        // Loop over the selected years and months to generate weekly data
                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                // Get the number of days in the month
                                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                $firstDayOfMonth = Carbon::create($year, $month, 1);
                                $weeksInMonth = ceil(($daysInMonth + $firstDayOfMonth->dayOfWeek) / 7);

                                // Loop over the weeks in the month
                                for ($week = 1; $week <= $weeksInMonth; $week++) {
                                    // Calculate the start and end of the week
                                    $startOfWeek = $firstDayOfMonth->copy()->addDays(($week - 1) * 7);
                                    $endOfWeek = $startOfWeek->copy()->addDays(7);

                                    // Ensure the week stays within the month
                                    $startOfWeek = max($startOfWeek, Carbon::create($year, $month, 1));
                                    $endOfWeek = min($endOfWeek, Carbon::create($year, $month, $daysInMonth));

                                    // Generate the week key (e.g., "week_11_1_2024")
                                    $weekKey = "week_{$month}_{$week}_{$year}";
                                    $columns[] = $weekKey; // Add the week key to the columns array

                                    // Get the number of flights for the airline in this week
                                    $weeklyCount = \DB::table('flights')

                                        // ->whereBetween('scheduled_arrival_time', [$startOfWeek, $endOfWeek])
                                        ->whereBetween('scheduled_arrival_time', [$startOfWeek, $endOfWeek])
                                        ->where('airline_id', $airline->id)
                                        ->where('status', 'Active')
                                        ->whereNotNull('airline_id')
                                        ->whereNull('deleted_at')
                                        // ->where(function ($query) use ($h_airports) {
                                        //     $query->whereIn('arrival_airport_id', $h_airports)
                                        //           ->orWhereIn('departure_airport_id', $h_airports);
                                        // })

                                        ->where(function ($query) use ($h_airports, $request) {
                                            if ($request->get('type') === 'Departure') {
                                                $query->whereIn('departure_airport_id', $h_airports);
                                            } elseif ($request->get('type') === 'Arrival') {
                                                $query->whereIn('arrival_airport_id', $h_airports);
                                            } else {
                                                $query->where(function ($q) use ($h_airports) {
                                                    $q->whereIn('arrival_airport_id', $h_airports)
                                                        ->orWhereIn('departure_airport_id', $h_airports);
                                                });
                                            }
                                        })
                                        ->count();


                                    $data[$weekKey] = $weeklyCount;
                                    $data['flights_count'] += $weeklyCount; // Add to the total flight count for the airline
                                }
                            }
                        }

                        // Make the total flight count bold
                        $firstFlightsCount = $data['flights_count'];


                        return $firstFlightsCount > 0 ? $data : null;
                    })->filter()->sortByDesc('flights_count')->values();

                    return response()->json([
                        'data' => $weeklyData,
                        'all_columns' => array_unique($columns),
                    ]);
                }


                if ($groupByAirport && $request->get('period') === 'weekdays' && $request->has('year')) {
                    $selectedYears = $request->get('year');
                    $selectedMonths = $request->get('month', []);
                    $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

                    $airlines = $query->get();
                    $monthlyData = [];

                    $grandTotal = array_fill_keys($weekdays, 0); // Initialize grand total for each weekday

                    foreach ($airlines as $airline) {
                        $isFirstAirport = true; // Flag to track the first airport row
                        $airlineTotalRow = array_fill_keys($weekdays, 0); // Initialize totals for weekdays
                        $airlineTotalRow['flights_count'] = 0; // Initialize total flights count

                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)->pluck('airport_id');
                        $airports = $request->has('airport') && !empty($request->get('airport'))
                            ? Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $request->get('airport'))->get()
                            : Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $airportIds)->get();

                        foreach ($airports as $airport) {
                            $airportRow = array_fill_keys($weekdays, 0); // Initialize totals for weekdays
                            $airportRow['flights_count'] = 0; // Initialize total flights count
                            $airportRow['airline'] = $airline->name;
                            $airportRow['iata'] = '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline->iata . '</a>';
                            $airportRow['icao'] = '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline->icao . '</a>';
                            $airportRow['airports'] = '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>';
                            $airportRow['name'] = $isFirstAirport ? '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />' : '';
                            $h_airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id')->toArray();

                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                    foreach (range(1, $daysInMonth) as $day) {
                                        $date = Carbon::create($year, $month, $day);
                                        $dayOfWeek = $date->format('l'); // Get weekday name
                                        $count = \DB::table('flights')
                                            ->where('airline_id', $airline->id)
                                            ->where(function ($query) use ($airport, $request) {
                                                if ($request->get('type') === 'Departure') {
                                                    $query->where('departure_airport_id', $airport->id);
                                                } elseif ($request->get('type') === 'Arrival') {
                                                    $query->where('arrival_airport_id', $airport->id);
                                                } else {
                                                    $query->where(function ($q) use ($airport) {
                                                        $q->where('departure_airport_id', $airport->id)
                                                            ->orWhere('arrival_airport_id', $airport->id);
                                                    });
                                                }
                                            })
                                            ->where('status', 'Active')
                                            ->whereNotNull('airline_id')
                                            ->whereNull('deleted_at')
                                            ->whereDate('scheduled_arrival_time', $date->toDateString())
                                            ->count();


                                        $airportRow[$dayOfWeek] += $count;
                                        $airportRow['flights_count'] += $count;
                                        $airlineTotalRow[$dayOfWeek] += $count;
                                        $airlineTotalRow['flights_count'] += $count;
                                        $grandTotal[$dayOfWeek] += $count;
                                    }
                                }
                            }

                            if ($airportRow['flights_count'] > 0) {
                                $monthlyData[] = $airportRow;
                                $isFirstAirport = false; // Update flag after first airport
                            }
                        }
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;
                        if ($airlineTotalRow['flights_count'] > 0) {
                            $monthlyData[] = array_merge(
                                [
                                    'airline' => '<strong>Total for ' . $airline->name . '</strong>',
                                    'name' => '',
                                    'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                    'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                    'airports' => '<strong>Total</strong>',

                                ],
                                $airlineTotalRow
                            );
                        }
                    }

                    // Grand Total Row
                    $grandTotalRow = array_merge(
                        [
                            'airline' => '',
                            'name' => '',
                            'iata' => '',
                            'icao' => '',
                            'airports' => '<strong>Grand Total</strong>',
                        ],
                        $grandTotal
                    );
                    $grandTotalRow['flights_count'] = '<strong>' . array_sum($grandTotal) . '</strong>';

                    $monthlyData[] = $grandTotalRow;

                    return response()->json([
                        'data' => $monthlyData,
                    ]);
                }

                if ($groupByAirport && $request->get('period') === 'weekly' && $request->has('year') && $request->has('month')) {
                    $selectedYears = $request->get('year');
                    $selectedMonths = $request->get('month', []);

                    $airlines = $query->get();
                    $monthlyData = [];
                    $grandTotal = array_fill_keys($selectedYears, 0); // Initialize grand total for each year
                    $monthlyData = [];
                    $columns = [];

                    $airportGrandTotals = []; // Initialize an array to store total flights per airport per year

                    foreach ($airlines as $airline) {
                        $totalFlightCount = array_fill_keys($selectedYears, 0); // Initialize total flights per year for the airline

                        // Fetch airports related to the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                            ->pluck('airport_id');

                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $airportIds)->get();
                        }

                        $isFirstAirport = true; // Flag to track the first airport row
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        foreach ($airports as $airport) {
                            $airportRow = [
                                'id' => $airport->id,
                                'name' => $isFirstAirport ? '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />' : '',
                                'airport_name' => $airport->name,
                                'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                'airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                'flights_count' => 0,
                            ];

                            // Loop through each selected year and month
                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                    $firstDayOfMonth = Carbon::create($year, $month, 1);
                                    $weeksInMonth = ceil(($daysInMonth + $firstDayOfMonth->dayOfWeek) / 7);

                                    // Loop through each week of the month
                                    for ($week = 1; $week <= $weeksInMonth; $week++) {
                                        $key = "week_{$month}_{$week}_{$year}";
                                        if (!in_array($key, $columns)) {
                                            $columns[] = $key;
                                        }

                                        $startOfWeek = $firstDayOfMonth->copy()->addWeeks($week - 1)->startOfWeek();
                                        $endOfWeek = $startOfWeek->copy()->endOfWeek();

                                        $startOfWeek = max($startOfWeek, Carbon::create($year, $month, 1));
                                        $endOfWeek = min($endOfWeek, Carbon::create($year, $month, $daysInMonth));

                                        // Count flights within the week
                                        $count = $airline->flights()
                                            ->where(function ($query) use ($airport, $request) {
                                                if ($request->get('type') === 'Departure') {
                                                    $query->where('departure_airport_id', $airport->id);
                                                } elseif ($request->get('type') === 'Arrival') {
                                                    $query->where('arrival_airport_id', $airport->id);
                                                } else {
                                                    $query->where(function ($q) use ($airport) {
                                                        $q->where('departure_airport_id', $airport->id)
                                                            ->orWhere('arrival_airport_id', $airport->id);
                                                    });
                                                }
                                            })
                                            ->whereBetween('scheduled_arrival_time', [$startOfWeek, $endOfWeek])
                                            ->where('status', 'Active')
                                            ->whereNotNull('airline_id')
                                            ->whereNull('deleted_at')
                                            ->count();

                                        $airportRow[$key] = $count;
                                        $airportRow['flights_count'] += $count; // Add to the airport's total
                                        $totalFlightCount[$year] += $count;  // Add to airline total for the year
                                        $grandTotal[$year] += $count;  // Add to grand total for the year

                                        // Update the airport's grand total for the year
                                        if (!isset($airportGrandTotals[$airport->id])) {
                                            $airportGrandTotals[$airport->id] = array_fill_keys($selectedYears, 0);
                                        }
                                        $airportGrandTotals[$airport->id][$year] += $count;  // Add to airport's grand total for the year
                                    }
                                }
                            }

                            // Add airport row if there were flights
                            if ($airportRow['flights_count'] > 0) {
                                $monthlyData[] = $airportRow;
                                $isFirstAirport = false; // Subsequent rows won't have the logo
                            }
                        }
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;
                        // Add total row for the airline
                        if (array_sum($totalFlightCount) > 0) {
                            $airlineTotalRow = [
                                'id' => '',
                                'name' => '',
                                'airport_name' => '',
                                'airports' => '<strong>Total</strong>',
                                'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                'flights_count' => '<strong>' . array_sum($totalFlightCount) . '</strong>',
                            ];

                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                    $firstDayOfMonth = Carbon::create($year, $month, 1);
                                    $weeksInMonth = ceil(($daysInMonth + $firstDayOfMonth->dayOfWeek) / 7);

                                    // Add columns for each week of the month
                                    for ($week = 1; $week <= $weeksInMonth; $week++) {
                                        $key = "week_{$month}_{$week}_{$year}";

                                        if (!in_array($key, $columns)) {
                                            $columns[] = $key;
                                        }
                                        $airlineTotalRow[$key] = ''; // Set empty value for the first row
                                    }
                                }
                            }

                            $monthlyData[] = $airlineTotalRow; // Add the airline header row
                        }
                    }

                    // Add the grand total row for each year
                    $grandTotalRow = [
                        'id' => '',
                        'name' => '',
                        'airport_name' => '',
                        'airports' => '<strong>Grand Total</strong>',
                        'iata' => '',
                        'icao' => '',
                        'flights_count' => '<strong>' . array_sum($grandTotal) . '</strong>', // Overall grand total
                    ];

                    foreach ($selectedYears as $year) {
                        foreach ($selectedMonths as $month) {
                            $grandTotalRow['flights_' . $month . '_' . $year] = '<strong>' . $grandTotal[$year] . '</strong>';
                        }
                    }

                    $monthlyData[] = $grandTotalRow; // Add the grand total row to the data

                    return response()->json([
                        'data' => $monthlyData,
                        'all_columns' => $columns
                    ]);
                }



                if (!$groupByAirport && $request->get('period') === 'weekly' && $request->has('date_from') && $request->has('date_to')) {

                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));

                    // $selectedMonths = range($dateFrom->month, $dateTo->month);
                    // $selectedYears = range($dateFrom->year, $dateTo->year);

                    $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->withCount('flights')->get();
                    $airlines = $query->get();
                    $columns = [];

                    $weeklyData = $airlines->map(function ($airline) use (&$columns, $request, $h_airports, $dateFrom, $dateTo): array {

                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        $data = [
                            'id' => $airline->id,
                            'name' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '" title="' . $airline_name . '">
                              <img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-97px" style="padding: 5px;"width="97px" />
                            </a>',
                            'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => 0,
                        ];

                        $startOfWeek = $dateFrom->copy()->startOfWeek(Carbon::SUNDAY);
                        $weekNumber = 1;

                        while ($startOfWeek <= $dateTo) {
                            // Calculate the week's end (Saturday)
                            $endOfWeek = $startOfWeek->copy()->endOfWeek(Carbon::SATURDAY);

                            // Ensure the week's end doesn't exceed $dateTo
                            $adjustedEndOfWeek = $endOfWeek > $dateTo ? $dateTo : $endOfWeek;

                            // Adjust actual start and end dates for the first and last week
                            $actualStart = $startOfWeek < $dateFrom ? $dateFrom : $startOfWeek;
                            $actualEnd = $endOfWeek > $dateTo ? $dateTo : $endOfWeek;

                            $key = "week_{$startOfWeek->format('M')}_{$weekNumber}_{$startOfWeek->format('y')}";
                            $columns[] = $key;

                            $weeklyCount = \DB::table('flights')
                                ->where(function ($query) use ($actualStart, $actualEnd) {
                                    $query->where('scheduled_arrival_time', '>=', $actualStart)
                                        ->where('scheduled_departure_time', '<=', $actualEnd);
                                })
                                // ->whereBetween('scheduled_arrival_time', [$startOfWeek, $endOfWeek])
                                ->where('airline_id', $airline->id)
                                ->where('status', 'Active')
                                ->whereNotNull('airline_id')
                                ->whereNull('deleted_at')
                                ->where(function ($query) use ($h_airports, $request) {
                                    if ($request->get('type') === 'Departure') {
                                        $query->whereIn('departure_airport_id', $h_airports);
                                    } elseif ($request->get('type') === 'Arrival') {
                                        $query->whereIn('arrival_airport_id', $h_airports);
                                    } else {
                                        $query->where(function ($q) use ($h_airports) {
                                            $q->whereIn('arrival_airport_id', $h_airports)
                                                ->orWhereIn('departure_airport_id', $h_airports);
                                        });
                                    }
                                })
                                ->count();

                            $data[$key] = $weeklyCount;
                            $data['flights_count'] += $weeklyCount;

                            // Move to the next Sunday
                            $startOfWeek->addWeek(); // Increment by 7 days
                            $weekNumber++;
                        }

                        /*foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                $firstDayOfMonth = Carbon::create($year, $month, 1);
                                $weeksInMonth = ceil(($daysInMonth + $firstDayOfMonth->dayOfWeek) / 7);

                                for ($week = 1; $week <= $weeksInMonth; $week++) {
                                    $startOfWeek = $firstDayOfMonth->copy()->addWeeks($week - 1)->startOfWeek();
                                    $endOfWeek = $startOfWeek->copy()->endOfWeek();

                                    // Adjust start and end of week based on date_from and date_to
                                    $startOfWeek = max($startOfWeek, $dateFrom); // Ensure start date is not before date_from
                                    $endOfWeek = min($endOfWeek, $dateTo); // Ensure end date is not after date_to


                                    $key = "week_{$month}_{$week}_{$year}";
                                    $columns[] = $key;
                                    $weeklyCount = \DB::table('flights')

                                        ->whereBetween('scheduled_arrival_time', [$startOfWeek, $endOfWeek])
                                        ->where('airline_id', $airline->id)
                                        ->where('status', 'Active')
                                        ->whereNotNull('airline_id')
                                        ->whereNull('deleted_at')
                                        ->where(function ($query) use ($h_airports, $request) {
                                            if ($request->get('type') === 'Departure') {
                                                $query->whereIn('departure_airport_id', $h_airports);
                                            } elseif ($request->get('type') === 'Arrival') {
                                                $query->whereIn('arrival_airport_id', $h_airports);
                                            } else {
                                                $query->where(function ($q) use ($h_airports) {
                                                    $q->whereIn('arrival_airport_id', $h_airports)
                                                        ->orWhereIn('departure_airport_id', $h_airports);
                                                });
                                            }
                                        })
                                        ->count();

                                    $data[$key] = $weeklyCount;
                                    $data['flights_count'] += $weeklyCount;
                                }
                            }
                        }*/

                        return $data;
                    });

                    $weeklyData = $weeklyData->filter(function ($item) {
                        return $item['flights_count'] > 0;
                    })->sortByDesc('flights_count')->values();

                    return response()->json([
                        'data' => $weeklyData,
                        'all_columns' => $columns
                    ]);
                }

                if ($groupByAirport && $request->get('period') === 'weekly' && $request->has('date_from') && $request->has('date_to')) {
                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));

                    $airlines = $query->get();
                    $weeklyData = [];
                    $columns = [];
                    $grandTotal = [];

                    $startOfWeek = $dateFrom->copy()->startOfWeek(Carbon::SUNDAY);
                    $weekNumber = 1;

                    while ($startOfWeek <= $dateTo) {
                        // Calculate the week's end (Saturday)
                        $endOfWeek = $startOfWeek->copy()->endOfWeek(Carbon::SATURDAY);

                        // Ensure the week's end doesn't exceed $dateTo
                        $adjustedEndOfWeek = $endOfWeek > $dateTo ? $dateTo : $endOfWeek;

                        // Adjust actual start and end dates for the first and last week
                        $actualStart = $startOfWeek < $dateFrom ? $dateFrom : $startOfWeek;
                        $actualEnd = $endOfWeek > $dateTo ? $dateTo : $endOfWeek;

                        $key = "week_{$startOfWeek->format('M')}_{$weekNumber}_{$startOfWeek->format('y')}";
                        $columns[] = $key;
                        $grandTotal[$key] = 0;

                        // Move to the next Sunday
                        $startOfWeek->addWeek(); // Increment by 7 days
                        $weekNumber++;
                    }

                    foreach ($airlines as $airline) {
                        $totalFlightCount = [];
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)->pluck('airport_id');

                        $airports = $request->has('airport') && !empty($request->get('airport')) ?
                            Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $request->get('airport'))->get() :
                            Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $airportIds)->get();

                        $isFirstAirport = true;

                        foreach ($airports as $airport) {
                            $airportRow = [
                                'id' => $airport->id,
                                'name' => $isFirstAirport ? '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />' : '',
                                'airport_name' => $isFirstAirport ? $airport->name : '',
                                'iata' => $isFirstAirport ? '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline->iata . '</a>' : '',
                                'icao' => $isFirstAirport ? '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline->icao . '</a>' : '',
                                'airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                'flights_count' => 0,
                            ];

                            $startOfWeek = $dateFrom->copy()->startOfWeek(Carbon::SUNDAY);
                            $weekNumber = 1;
                            while ($startOfWeek <= $dateTo) {
                                // Calculate the week's end (Saturday)
                                $endOfWeek = $startOfWeek->copy()->endOfWeek(Carbon::SATURDAY);

                                // Ensure the week's end doesn't exceed $dateTo
                                $adjustedEndOfWeek = $endOfWeek > $dateTo ? $dateTo : $endOfWeek;

                                // Adjust actual start and end dates for the first and last week
                                $actualStart = $startOfWeek < $dateFrom ? $dateFrom : $startOfWeek;
                                $actualEnd = $endOfWeek > $dateTo ? $dateTo : $endOfWeek;

                                $key = "week_{$startOfWeek->format('M')}_{$weekNumber}_{$startOfWeek->format('y')}";

                                $count = $airline->flights()
                                    ->where(function ($query) use ($airport, $request) {
                                        if ($request->get('type') === 'Departure') {
                                            $query->where('departure_airport_id', $airport->id);
                                        } elseif ($request->get('type') === 'Arrival') {
                                            $query->where('arrival_airport_id', $airport->id);
                                        } else {
                                            $query->where(function ($q) use ($airport) {
                                                $q->where('departure_airport_id', $airport->id)
                                                    ->orWhere('arrival_airport_id', $airport->id);
                                            });
                                        }
                                    })
                                    ->where(function ($query) use ($actualStart, $actualEnd) {
                                        $query->where('scheduled_arrival_time', '>=', $actualStart)
                                            ->where('scheduled_departure_time', '<=', $actualEnd);
                                    })
                                    // ->whereBetween('scheduled_arrival_time', [$startOfWeek, $endOfWeek])
                                    ->where('status', 'Active')
                                    ->whereNotNull('airline_id')
                                    ->whereNull('deleted_at')
                                    ->count();

                                $airportRow[$key] = $count;
                                $airportRow['flights_count'] += $count;
                                $totalFlightCount[$key] = ($totalFlightCount[$key] ?? 0) + $count;
                                $grandTotal[$key] += $count;

                                // Move to the next Sunday
                                $startOfWeek->addWeek(); // Increment by 7 days
                                $weekNumber++;
                            }


                            if ($airportRow['flights_count'] > 0) {
                                $weeklyData[] = $airportRow;
                                $isFirstAirport = false;
                            }
                        }

                        $icao = $airline->icao;
                        $iata = $airline->iata;
                        if (array_sum($totalFlightCount) > 0) {
                            $airlineTotalRow = [
                                'id' => '',
                                'name' => '',
                                'airport_name' => '',
                                'airports' => '<strong>Total</strong>',
                                'iata' => '',
                                'icao' => '',
                                'flights_count' => '<strong>' . array_sum($totalFlightCount) . '</strong>',
                            ];

                            foreach ($columns as $key) {
                                $airlineTotalRow[$key] = '<strong>' . ($totalFlightCount[$key] ?? 0) . '</strong>';
                            }

                            $weeklyData[] = $airlineTotalRow;
                        }
                    }

                    $grandTotalRow = [
                        'id' => '',
                        'name' => '',
                        'airport_name' => '',
                        'airports' => '<strong>Grand Total</strong>',
                        'iata' => '',
                        'icao' => '',
                        'flights_count' => '<strong>' . array_sum($grandTotal) . '</strong>',
                    ];

                    foreach ($columns as $key) {
                        $grandTotalRow[$key] = '<strong>' . ($grandTotal[$key] ?? 0) . '</strong>';
                    }

                    $weeklyData[] = $grandTotalRow;

                    return response()->json([
                        'data' => $weeklyData,
                        'all_columns' => $columns,
                    ]);
                }


                if (!$groupByAirport && $request->get('period') === 'weekdays' && $request->has('date_from') && $request->has('date_to')) {
                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));

                    // Ensure the date range covers the complete range from date_from to date_to
                    $dateRange = $dateFrom->toDateString() . ' to ' . $dateTo->toDateString();

                    $airlines = $query->get();

                    $weekdays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];;

                    // Initialize grand total array
                    $grandTotal = [
                        'name' => '',
                        'icao' => '<strong>Grand Total</strong>',
                        'iata' => '',
                        'flights_count' => 0,
                        'date_range' => $dateRange,
                    ];
                    foreach ($weekdays as $weekday) {
                        $grandTotal[$weekday] = 0; // Initialize grand total for each weekday
                    }

                    $weekdaysData = $airlines->map(function ($airline) use ($dateFrom, $dateTo, $h_airports, $request, $dateRange, $weekdays, &$grandTotal) {
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        $data = [
                            'id' => $airline->id,
                            'name' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '" title="' . $airline_name . '">
                                        <img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-97px" style="padding: 5px;" width="97px" />
                                     </a>',
                            'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => 0,
                            'date_range' => $dateRange,
                        ];

                        foreach ($weekdays as $weekday) {
                            $data[$weekday] = 0; // Initialize flight count for each weekday
                        }

                        $flights = \DB::table('flights')
                            ->where(function ($query) use ($dateFrom, $dateTo) {
                                $query->where('scheduled_arrival_time', '>=', $dateFrom->startOfDay())
                                    ->where('scheduled_arrival_time', '<', $dateTo->endOfDay());
                            })
                            ->where('airline_id', $airline->id)
                            ->where('status', 'Active')
                            ->whereNotNull('airline_id')
                            ->whereNull('deleted_at')
                            ->where(function ($query) use ($h_airports, $request) {
                                if ($request->get('type') === 'Departure') {
                                    $query->whereIn('departure_airport_id', $h_airports);
                                } elseif ($request->get('type') === 'Arrival') {
                                    $query->whereIn('arrival_airport_id', $h_airports);
                                } else {
                                    $query->where(function ($q) use ($h_airports) {
                                        $q->whereIn('arrival_airport_id', $h_airports)
                                            ->orWhereIn('departure_airport_id', $h_airports);
                                    });
                                }
                            })
                            ->get();

                        foreach ($flights as $flight) {
                            $flightDate = Carbon::parse($flight->scheduled_departure_time);
                            $dayOfWeek = $flightDate->format('l'); // Get weekday name

                            $data[$dayOfWeek] += 1; // Increment the count for the respective weekday
                            $grandTotal[$dayOfWeek] += 1; // Increment grand total for the weekday
                            $data['flights_count'] += 1; // Increment the total flight count
                            $grandTotal['flights_count'] += 1; // Increment grand total flight count
                        }

                        return $data;
                    })
                        ->filter(function ($data) {
                            return $data['flights_count'] > 0;
                        })
                        ->sortByDesc('flights_count')
                        ->values();

                    // Add the grand total row at the bottom
                    $weekdaysData->push($grandTotal);

                    return response()->json([
                        'date_range' => $dateRange, // Include the date range in the response
                        'data' => $weekdaysData,
                    ]);
                }
                if ($groupByAirport && $request->get('period') === 'weekdays' && $request->has('date_from') && $request->has('date_to')) {
                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));
                    $selectedMonths = range($dateFrom->month, $dateTo->month);
                    $selectedYears = range($dateFrom->year, $dateTo->year);
                    $airlines = $query->get();


                    $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

                    $airlines = $query->get();
                    $monthlyData = [];

                    $grandTotal = array_fill_keys($weekdays, 0); // Initialize grand total for each weekday

                    foreach ($airlines as $airline) {
                        $isFirstAirport = true; // Flag to track the first airport row
                        $airlineTotalRow = array_fill_keys($weekdays, 0); // Initialize totals for weekdays
                        $airlineTotalRow['flights_count'] = 0; // Initialize total flights count

                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)->pluck('airport_id');
                        $airports = $request->has('airport') && !empty($request->get('airport'))
                            ? Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $request->get('airport'))->get()
                            : Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $airportIds)->get();

                        foreach ($airports as $airport) {
                            $airportRow = array_fill_keys($weekdays, 0); // Initialize totals for weekdays
                            $airportRow['flights_count'] = 0; // Initialize total flights count
                            $airportRow['airline'] = $airline->name;
                            $airportRow['iata'] = '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline->iata . '</a>';
                            $airportRow['icao'] = '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline->icao . '</a>';
                            $airportRow['airports'] = '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>';
                            $airportRow['name'] = $isFirstAirport ? '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />' : '';
                            $h_airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id')->toArray();

                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                    foreach (range(1, $daysInMonth) as $day) {
                                        $date = Carbon::create($year, $month, $day);
                                        $dayOfWeek = $date->format('l'); // Get weekday name

                                        // $count = \DB::table('flights')
                                        // ->whereDate('scheduled_arrival_time', $date->toDateString())
                                        //         // ->whereYear('scheduled_arrival_time', $year)
                                        // // ->whereYear('scheduled_arrival_time', $year)
                                        // ->where('airline_id', $airline->id)
                                        // ->where('status', 'Active')
                                        // ->whereNotNull('airline_id')
                                        // ->whereNull('deleted_at')
                                        // ->where(function ($query) use ($h_airports) {
                                        //     $query->whereIn('arrival_airport_id', $h_airports)
                                        //           ->orWhereIn('departure_airport_id', $h_airports);
                                        // })
                                        // // ->whereDate('scheduled_arrival_time', $date->toDateString())
                                        // ->count();
                                        $count = \DB::table('flights')
                                            ->where('airline_id', $airline->id)
                                            ->where(function ($query) use ($airport, $request) {
                                                if ($request->get('type') === 'Departure') {
                                                    $query->where('departure_airport_id', $airport->id);
                                                } elseif ($request->get('type') === 'Arrival') {
                                                    $query->where('arrival_airport_id', $airport->id);
                                                } else {
                                                    $query->where(function ($q) use ($airport) {
                                                        $q->where('departure_airport_id', $airport->id)
                                                            ->orWhere('arrival_airport_id', $airport->id);
                                                    });
                                                }
                                            })
                                            ->where('status', 'Active')
                                            ->whereNotNull('airline_id')
                                            ->whereNull('deleted_at')
                                            //  ->whereBetween('scheduled_arrival_time', [$dateFrom->toDateString(), $dateTo->toDateString()])
                                            ->whereDate('scheduled_arrival_time', $date->toDateString())
                                            ->count();


                                        $airportRow[$dayOfWeek] += $count;
                                        $airportRow['flights_count'] += $count;
                                        $airlineTotalRow[$dayOfWeek] += $count;
                                        $airlineTotalRow['flights_count'] += $count;
                                        $grandTotal[$dayOfWeek] += $count;
                                    }
                                }
                            }

                            if ($airportRow['flights_count'] > 0) {
                                $monthlyData[] = $airportRow;
                                $isFirstAirport = false; // Update flag after first airport
                            }
                        }
                        $icao = $airline->icao;
                        $iata = $airline->iata;
                        if ($airlineTotalRow['flights_count'] > 0) {
                            $monthlyData[] = array_merge(
                                [
                                    'airline' => '<strong>Total for ' . $airline->name . '</strong>',
                                    'name' => '',
                                    'iata' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                    'icao' => '<a target="_blank" href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                    'airports' => '<strong>Total</strong>',
                                ],
                                $airlineTotalRow
                            );
                        }
                    }

                    // Grand Total Row
                    $grandTotalRow = array_merge(
                        [
                            'airline' => '',
                            'name' => '',
                            'iata' => '',
                            'icao' => '',
                            'airports' => '<strong>Grand Total</strong>',
                        ],
                        $grandTotal
                    );
                    $grandTotalRow['flights_count'] = '<strong>' . array_sum($grandTotal) . '</strong>';

                    $monthlyData[] = $grandTotalRow;
                    return response()->json([
                        'data' => $monthlyData,
                    ]);
                }
            }



            $query = Airline::whereIn('id', $AuthEmployeeAirlineIds)->with('country')
                ->orderBy('name', 'ASC');

            if ($request->has('filter_status')) {
                $query->whereActive($request->get('filter_status'));
            } else {
                $query->whereActive('Y');
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('picture', function ($row) {
                    $image_path = ($row->picture) ? asset('storage/airline_img/' . $row->picture) : asset('storage/airline_img/no_logo.png');
                    $editUrl = '#';
                    if (auth()->check() && method_exists(auth()->user(), 'can') && auth()->user()->can('Airline Operator Edit')) {
                        $editUrl = route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'edit']);
                    }
                    return '<td data-sort="' . $row->name . '">
                    <div class="btn-group btn-group-sm" role="group">
                        <a target="_blank" href="' . $editUrl . '">
                            <img src="' . $image_path . '" alt="' . $row->name . '" style="max-width: 80px; max-height: 28px;" data-bs-toggle="tooltip" data-bs-placement="right"
                                        data-bs-custom-class="custom-tooltip" data-bs-title="' . $row->name . '"/>
                        </a>
                    </div>
                </td>';
                })

                ->editColumn('icao', function ($row) {
                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'edit']) . '">' . ($row->icao ?: '--') . '</a>';
                })
                ->editColumn('iata', function ($row) {

                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'edit']) . '">' . ($row->iata ?: '--') . '</a>';
                })
                ->editColumn('iata_form', function ($row) {
                    return $row->iata_form ?? '--';
                })
                ->editColumn('country', function ($row) {
                    return $row->country->name ?? '--';
                })
                ->editColumn('contact1', function ($row) {
                    return ContactGeneral::where('airline_id', $row->id)->first()->phone_no ?? '--';
                })
                ->editColumn('contact2', function ($row) {
                    return ContactGeneral::where('airline_id', $row->id)->skip(1)->first()->phone_no ?? '--';
                })
                ->editColumn('contact3', function ($row) {
                    return ContactGeneral::where('airline_id', $row->id)->skip(2)->first()->phone_no ?? '--';
                })
                ->editColumn('contact4', function ($row) {
                    return ContactGeneral::where('airline_id', $row->id)->skip(3)->first()->phone_no ?? '--';
                })
                ->filterColumn('country', function ($query, $keyword) {
                    $query->whereHas("country", function ($q) use ($keyword) {
                        $q->where("name", $keyword);
                    });
                })
                ->addColumn('actions', function ($row) {
                    $canEdit   = auth()->user()->can('Airline Operator Edit');
                    $canView   = auth()->user()->can('Airline Operator View');
                    $canDelete = auth()->user()->can('Airline Operator Delete');

                    $actions = '<div class="btn-group btn-group-sm" role="group">';
                    if ($canEdit) {
                        $editClass = (!$canView && !$canDelete) ? 'rounded' : 'rounded-start';
                        $actions .= '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'edit']) . '" class="editBtn w-45px ' . $editClass . ' text-white" style="padding:3px 5px;line-height:2">Edit</a>';
                    }
                    if ($canView) {
                        if (!$canDelete && $canEdit) {
                            $viewClass = 'rounded-end';
                        } elseif (!$canDelete && !$canEdit) {
                            $viewClass = 'rounded';
                        } else {
                            $viewClass = '';
                        }

                        $actions .= '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'view']) . '" class="blueBtn text-light w-45px ' . $viewClass . '" style="padding:3px 4px;line-height:2">View</a>';
                    }
                    if ($canDelete) {
                        $deleteClass = (!$canView && !$canEdit) ? 'rounded' : 'rounded-end';
                        $actions .= '<a href="javascript:void(0);" data-id="' . $row->id . '" class="deleteBtn w-45px ' . $deleteClass . '" id="AirlineDelete" style="padding:3px 6px;line-height:2;color:white;">Delete</a>';
                    }

                    $actions .= '</div>';

                    return $actions;
                })

                ->rawColumns(['picture', 'name', 'actions', 'icao', 'iata'])
                ->make(true);
        }

        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->orderBy('name', 'ASC')->get();
        $currentYear = date('Y');
        $years = range(2018, $currentYear);
        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->get();


        return view('pages.apps.airlines.index', compact('airlines', 'years', 'airports', 'AuthEmployeeAirportIds'));
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'icao' => [
                'required',
                'string',
                'size:3',
                'regex:/^[A-Z]+$/',
                'uppercase',
            ],
            'iata' => [
                'nullable',
                'string',
                'max:2',
                'uppercase',
                function ($attribute, $value, $fail) {
                    if ($value && !preg_match('/^[A-Z0-9]+$/', $value)) {
                        $fail('IATA  must be alphanumeric and uppercase.');
                    }
                    if ($value && ctype_digit($value)) {
                        $fail('IATA  cannot be entirely numeric.');
                    }
                },
            ],
        ], [
            'icao.required' => 'ICAO  is mandatory.',
            'icao.size' => 'ICAO  must be exactly 3 letters.',
            'icao.regex' => 'ICAO  must contain only uppercase letters (A-Z).',
            'icao.uppercase' => ' code must be in uppercase.',
            'iata.max' => 'IATA  cannot exceed 2 characters.',
            'iata.uppercase' => 'IATA  must be in uppercase.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                Flasher::addError($error);
            }
            return redirect()->back()->withInput();
        }

        $airline = Airline::where('iata', $request->iata)
            ->orWhere('icao', $request->icao)
            ->first();

        if (!empty($airline)) {
            return redirect()->route('admin.airlines.index')->with('error', 'Airline already exists.');
        }

        try {
            // ✅ External API request
            $response = Http::timeout(60) // optional timeout in seconds
                ->acceptJson()
                ->post('https://master.avsysdev.com/api/v1/pull-airline-master-data', [
                    'iata' => $request->iata,
                    'icao' => $request->icao,
                ]);

            // ✅ Check HTTP status
            if ($response->successful()) {
                $data = $response->json();
                //                                dd($data);

                $airlineData        = $data['data']['airline'];
                $aircraftTypesData  = $airlineData['aircraft_types'] ?? [];
                $aircraftData       = $airlineData['aircraft'] ?? [];
                $airlineSettingData = $airlineData['setting'] ?? null;
                $cabinData          = $airlineSettingData['cabins'] ?? [];



                // Save Image

                //                if (!empty($airlineData['picture'])) {
                //                    try {
                //
                //                        $imageUrl = $airlineData['picture']; // Master API se image URL
                //                        $imageContents = file_get_contents($imageUrl);
                //                        dd($imageContents);
                //
                //
                //                        if ($imageContents !== false) {
                //
                //                            // ✅ Ensure directory exists
                //                            $directory = public_path('storage/airline_img');
                //                            if (!file_exists($directory)) {
                //                                mkdir($directory, 0777, true);
                //                            }
                //
                //                            // ✅ Create unique filename to avoid conflicts
                //                            $filename = uniqid('airline_') . '.' . pathinfo($imageUrl, PATHINFO_EXTENSION);
                //                            $savePath = $directory . '/' . $filename;
                //
                //                            // ✅ Save the image file
                //                            file_put_contents($savePath, $imageContents);
                //
                //                            // ✅ Save relative path to DB
                //                            $airlineData['picture'] = 'storage/airline_img/' . $filename;
                //                        }
                //                    } catch (\Exception $e) {
                //                        \Log::error('Image download failed: ' . $e->getMessage());
                //                    }
                //                }

                //                if (!empty($airlineData['picture'])) {
                //                    try {
                //
                //                        $imageUrl = $airlineData['picture']; // Master API se URL
                //
                //                        if ($imageUrl) {
                //                            try {
                //                                // 1️⃣ Download image with timeout
                //                                $response = Http::timeout(30)->get($imageUrl);
                //
                //
                //                                // 2️⃣ Check if request was successful
                //                                if ($response->successful()) {
                //                                    dd('ll');
                //
                //                                    $directory = public_path('storage/airline_img');
                //                                    if (!file_exists($directory)) {
                //                                        mkdir($directory, 0777, true);
                //                                    }
                //
                //                                    // 3️⃣ Generate unique filename
                //                                    $extension = pathinfo(parse_url($imageUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
                //                                    if (!$extension) $extension = 'jpg'; // fallback
                //
                //                                    $filename = uniqid('airline_') . '.' . $extension;
                //                                    $savePath = $directory . '/' . $filename;
                //
                //                                    // 4️⃣ Save image to disk
                //                                    file_put_contents($savePath, $response->body());
                //
                //                                    // 5️⃣ Update path for DB
                //                                    $airlineData['picture'] = 'storage/airline_img/' . $filename;
                //                                } else {
                //                                    \Log::error('Failed to download image. Status: ' . $response->status() . ' URL: ' . $imageUrl);
                //                                }
                //
                //                            } catch (\Exception $e) {
                //                                \Log::error('Error downloading image: ' . $e->getMessage());
                //                            }
                //                        }
                //
                //
                ////                        if ($response->successful()) {
                ////                            $directory = public_path('storage/airline_img');
                ////                            if (!file_exists($directory)) {
                ////                                mkdir($directory, 0777, true);
                ////                            }
                ////
                ////                            $filename = uniqid('airline_') . '.' . pathinfo($imageUrl, PATHINFO_EXTENSION);
                ////                            $savePath = $directory . '/' . $filename;
                ////
                ////                            file_put_contents($savePath, $response->body());
                ////
                ////                            $airlineData['picture'] = 'storage/airline_img/' . $filename;
                ////                        } else {
                ////                            \Log::error('Failed to download image, status: ' . $response->status());
                ////                        }
                //
                //                    } catch (\Exception $e) {
                //                        \Log::error('Image download failed: ' . $e->getMessage());
                //                    }
                //                }

                unset($airlineData['id'], $airlineData['created_at'], $airlineData['updated_at']);



                // Add created_at as current timestamp
                $airlineData['created_at'] = Carbon::now();

                $airline = Airline::create($airlineData);
                if (!empty($airline)) {
                    if (!empty($aircraftTypesData) && count($aircraftTypesData) > 0) {
                        $aircratTypeToInsert    =   [];
                        foreach ($aircraftTypesData as $key => $aircraftType) {

                            unset($aircraftType['airline_id'], $aircraftType['created_at'], $aircraftType['updated_at']);

                            $aircraftType['airline_id'] =   $airline->id;
                            $aircraftType['created_at'] =   Carbon::now();

                            $aircratTypeToInsert[]  =   $aircraftType;
                        }
                        if (!empty($aircratTypeToInsert)) {
                            AircraftType::insert($aircratTypeToInsert);
                        }
                    }


                    // Insert Aircraft Data
                    if (!empty($aircraftData) && count($aircraftData) > 0) {
                        $aircraftToInsert    =   [];
                        foreach ($aircraftData as $key => $aircraft) {

                            unset($aircraft['id'], $aircraft['airline_id'],  $aircraft['created_at'], $aircraft['updated_at']);

                            $aircraft['airline_id'] =   $airline->id;
                            $aircraft['created_at'] =   Carbon::now();

                            $aircraftToInsert[]  =   $aircraft;
                        }
                        if (!empty($aircraftToInsert)) {
                            Aircraft::insert($aircraftToInsert);
                        }
                    }

                    // Insert Airline Settings

                    if (!empty($airlineSettingData)) {

                        unset(
                            $airlineSettingData['id'],
                            $airlineSettingData['created_at'],
                            $airlineSettingData['updated_at'],
                            $airlineSettingData['cabins']
                        );

                        $airlineSettingData['airline_id'] = $airline->id;
                        $airlineSettingData['created_at'] = Carbon::now();

                        $setting = AirlineSetting::create($airlineSettingData);

                        if (!empty($cabinData)) {
                            $cabinsToInsert = [];
                            foreach ($cabinData as $cabin) {
                                unset($cabin['id'], $cabin['created_at'], $cabin['updated_at'], $cabin['airline_setting_id']);
                                $cabin['airline_setting_id'] = $setting->id;
                                $cabin['created_at'] = Carbon::now();
                                $cabinsToInsert[] = $cabin;
                            }
                            AirlineCabin::insert($cabinsToInsert);
                        }
                    }
                }

                return redirect()->route('admin.airlines.index')->with('success', 'Airline data pulled successfully.');
            } elseif ($response->clientError()) {

                return redirect()->route('admin.airlines.index')->with('error', 'Client error occurred while pulling airline data.');
            } elseif ($response->serverError()) {
                return redirect()->route('admin.airlines.index')->with('error', 'Server error occurred on external API.');
            } else {
                // Any other unexpected status
                return redirect()->route('admin.airlines.index')->with('error', 'Unexpected response from the API.');
            }
        } catch (RequestException $e) {

            return redirect()->route('admin.airlines.index')->with('error', 'Unexpected response from the API.');
        }


        // if ($response->failed()) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'Unable to fetch data from master domain'
        //     ], 500);
        // }

        // $data = $response->json();



        /*$airline = Airline::withTrashed()
            ->where('icao', $request->icao)
            ->where('iata', $request->iata)
            ->first();
        if ($airline) {
            $airline->restore();
        } else {
            Airline::create([
                'icao' => $request->icao,
                'iata' => $request->iata,
            ]);
            // Save User Activity Here
            $CreatedValue = [
                ['key' => 'ICAO Code', 'value' => $request->icao],
                ['key' => 'IATA Code', 'value' =>  $request->iata],
            ];

            $module = Module::where('name', 'Airline')->first();

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  $request->icao . ' - ' . $request->iata,
                ]
            );
        }*/
    }


    public function destroy($id)
    {
        $airline = Airline::where('id', $id)->first();
        if (!$airline) {
            return redirect()->back()->with('error', 'Airline not found');
        }
        // Save User Activity Here

        $module = Module::where('name', 'Airline')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  $airline->icao . ' - ' . $airline->iata,
                'airlineId' => $airline->id,
            ]
        );

        $airline->delete();


        return redirect()->back()->with('success', 'Airline deleted.');
    }

    public function airline_handling_airports(Request $request)
    {
        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        if ($request->ajax()) {
            $instance = Airline::query()->whereIn('id', $AuthEmployeeAirlineIds)->orderBy('name', 'asc');

            // Save User Page Visit Activity

            $module = Module::where('name', 'Hanling Airlines')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'Edit',
                'ipAddress' => $request->ip(),
                'path' => 'admin/airports/handling-airlines',
            ]);

            // if ($request->has('filter_status')) {
            //     $instance->whereActive($request->get('filter_status'));
            // } else {
            //     $instance->whereActive('Y');
            // }

            $h_airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->with('airportTerminals')->select('id', 'iata_code')->where('handling_airport', 1)->orderBy('iata_code', 'ASC')->get();

            return DataTables::of($instance)
                ->addIndexColumn()

                ->addColumn('name', function ($row) {
                    $image_path = ($row->picture) ? asset('storage/airline_img/' . $row->picture) : asset('storage/airline_img/no_logo.png');
                    return '<td data-sort="' . $row->name . '">
                    <div class="btn-group btn-group-sm" role="group">
                        <a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'edit']) . '">
                            <img src="' . $image_path . '" alt="' . $row->name . '" style="max-width: 80px; max-height: 28px;" data-bs-toggle="tooltip" data-bs-placement="right"
                                        data-bs-custom-class="custom-tooltip" data-bs-title="' . $row->name . '"/>
                        </a>
                    </div>
                </td>';
                })
                ->addColumn('h_airports', function ($row) use ($h_airports) {
                    $handling_airports = [];


                    foreach ($h_airports as $h_airport) {
                        $chkboxes = "";
                        if (isset($h_airport->airportTerminals) && count($h_airport->airportTerminals) > 0) {
                            $airline = $row;
                            $airportTerminals = $h_airport->airportTerminals;
                            $handling_airports[] = view('pages.apps.airlines.partials.airline.airport_terminals_checkboxes', compact('h_airport', 'airportTerminals', 'airline'))->render();
                        } else {
                            $hAirports = $row->airlineHandlingAirports;

                            $airportAssigned = $hAirports->contains('airport_id', $h_airport->id);

                            $isChecked = $airportAssigned ? 'checked' : '';

                            $chkboxes .= '<div style="margin-bottom: 0px;">';

                            $chkboxes .= '<input type="checkbox" ' . $isChecked . ' class="formCheckInput" airline="' . $row->id . '" value="' . $h_airport->id . '" style="width:1.25rem;height: 1.25rem;margin-right: 0.5rem;margin-left: 4px;">';

                            $chkboxes .= '</div>';

                            $handling_airports[] = $chkboxes;
                        }
                    }

                    return $handling_airports;
                })

                // ->filterColumn('country', function ($query, $keyword) {
                //     $query->whereHas("country", function ($q) use ($keyword) {
                //         $q->where("name", $keyword);
                //     });
                // })
                ->rawColumns(['name', 'h_airports'])
                ->make(true);
        }
    }

    public function airline_handling_airports_submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'airline_id' => ['required', 'integer'],
            'airport_id' => ['required', 'integer'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg = "";
        $reply = 0;
        $data = [];
        DB::beginTransaction();
        try {
            if ($request->terminal == 0) {
                $caam = ClientAirportAirlineMapping::where(['airport_id' => $request->airport_id, 'airline_id' => $request->airline_id])->first();
                if (empty($caam)) {
                    ClientAirportAirlineMapping::create([
                        'airport_id' => $request->airport_id,
                        'airline_id' => $request->airline_id,
                        'client_id' => 1,
                        'created_by' => Auth::user()->id ?? 0
                    ]);
                    $reply = 1;
                    $msg = "Airline handling airport added.";
                } else {
                    $reply = 1;
                    $msg = "Airline handling airport remove.";
                    $caam->delete();
                }
            } else {
                $caam = ClientAirportAirlineMapping::where(['airport_id' => $request->airport_id, 'airline_id' => $request->airline_id])->first();
                if ($request->is_checked == 1) {
                    if (empty($caam)) {
                        $caam = ClientAirportAirlineMapping::create([
                            'airport_id' => $request->airport_id,
                            'airline_id' => $request->airline_id,
                            'client_id' => 1,
                            'created_by' => Auth::user()->id ?? 0
                        ]);
                    }

                    if (!empty($caam)) {
                        AirlineAirportTerminal::create([
                            'client_airport_airline_mapping_id' => $caam->id,
                            'airport_terminal_id' => $request->terminal,
                        ]);
                        $reply = 1;
                        $msg = "Terminal added.";
                    }

                    // Save User Activity Here
                    $CreatedAirport = Airport::where('id', $request->airport_id)->first();
                    $CreatedTerminal = AirportTerminal::where('id', $request->terminal)->first();
                    $CreatedAirline = Airline::where('id', $request->airline_id)->first();

                    $createdValue = [
                        ['key' => 'Airline', 'value' => $CreatedAirline != null ? ($CreatedAirline->name != null ? ucwords($CreatedAirline->name) : strtoupper($CreatedAirline->icao) . ' (' . strtoupper($CreatedAirline->iata) . ')')  : 'N/A'],
                        ['key' => 'Airport', 'value' => isset($CreatedAirport->name) && $CreatedAirport->name != null ? $CreatedAirport->name : 'N/A'],
                        ['key' => 'Terminal', 'value' => isset($CreatedTerminal->terminal_name) && $CreatedTerminal->terminal_name != null ? $CreatedTerminal->terminal_name : 'N/A'],
                        ['key' => 'Message', 'value' =>  'This Terminal has been added to the Airline for the Specified airport'],

                    ];

                    $module = Module::where('name', 'Hanling Airlines')->first();

                    SaveUserActivity(
                        [
                            'moduleId' =>  $module->id,
                            'action' =>  'Created',
                            'createdValue' =>  $createdValue,
                            'name' => '',
                            'airlineId' => $request->airline_id,
                        ]
                    );
                } else {
                    if (!empty($caam)) {
                        AirlineAirportTerminal::where([
                            'client_airport_airline_mapping_id' => $caam->id,
                            'airport_terminal_id' => $request->terminal
                        ])->delete();

                        $c = AirlineAirportTerminal::where('client_airport_airline_mapping_id', $caam->id)->count();
                        if ($c == 0) {
                            $caam->delete();
                        }

                        $reply = 1;
                        $msg = "Terminal remove.";
                        // Save User Activity Here
                        $DeletedAirport = Airport::where('id', $request->airport_id)->first();
                        $DeletedTerminal = AirportTerminal::where('id', $request->terminal)->first();
                        $DeletedAirline = Airline::where('id', $request->airline_id)->first();

                        $DeletedValue = [
                            ['key' => 'Airline', 'value' => $DeletedAirline != null ? ($DeletedAirline->name != null ? ucwords($DeletedAirline->name) : strtoupper($DeletedAirline->icao) . ' (' . strtoupper($DeletedAirline->iata) . ')')  : 'N/A'],
                            ['key' => 'Airport', 'value' => isset($DeletedAirport->name) && $DeletedAirport->name != null ? $DeletedAirport->name : 'N/A'],
                            ['key' => 'Terminal', 'value' => isset($DeletedTerminal->terminal_name) && $DeletedTerminal->terminal_name != null ? $DeletedTerminal->terminal_name : 'N/A'],
                            ['key' => 'Message', 'value' =>  'This terminal has been removed from the Airline at the specified Airport'],

                        ];

                        $module = Module::where('name', 'Hanling Airlines')->first();

                        SaveUserActivity(
                            [
                                'moduleId' =>  $module->id,
                                'action' =>  'Deleted',
                                'createdValue' =>  $DeletedValue,
                                'name' => '',
                                'airlineId' => $request->airline_id,
                            ]
                        );
                    }
                }
            }
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response($data, true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function show(Request $request)
    {
        $airline = Airline::find('id');

        return view('pages.apps.airlines.partials.list', compact('airline'));
    }
    public function AirlineView(Request $request)
    {
        $airlines = Airline::all();
        return view('pages.apps.airlines.partials.airline.airline_view', compact('airlines'));
    }
    public function AirlineFilter($letter = null)
    {
        // Treat 'all' as null
        $letter = ($letter === 'all') ? null : $letter;

        // Fetch airlines
        $airlines = $letter
            ? Airline::where('name', 'LIKE', $letter . '%')->orderBy('name')->get() // filtered & ordered
            : Airline::orderBy('name')->get(); // all airlines in alphabetical order

        $data = [
            'airlines' => $airlines,
            'letter'   => $letter, // null for 'All'
        ];

        if (request()->ajax()) {
            return view('pages.apps.airlines.partials.airline.airline_list', $data);
        }

        return view('pages.apps.airlines.index', $data);
    }
    public function AircraftDetail($id)
    {
        $aircraft = Aircraft::with([
            'airline:id,name,iata,icao,picture',
            'airline.setting.cabins:id,cabin_type,symbol',
            'aircraft_type:id,name,iata_name,icao,sub_fleet_id',
            'aircraft_type.sub_fleet:id,name',
            'engine:id,name'
        ])->findOrFail($id);


        $h_airports   = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate  = now();
        $startDate    = $currentDate->copy()->startOfDay();
        $endDate      = $currentDate->copy()->endOfDay();

        $flights = Flight::select(
            'id',
            'flight_info',
            'airline_id',
            'departure_airport_id',
            'arrival_airport_id',
            'scheduled_departure_time',
            'scheduled_arrival_time',
            'departure_date',
            'status',
            'aircraft_id',
            'aircraft_type_id',
            'std',
            'atd',
            'sta',
            'ata',
            'eta',
            'etd'
        )
            ->with([
                'airline:id,picture,mobile_logo',
                'departureAirport:id,iata_code,icao_code,city',
                'arrivalAirport:id,iata_code,icao_code,city'
            ])
            ->where('aircraft_id', $id)
            ->whereNotNull(['arrival_airport_id', 'departure_airport_id'])
            ->whereNotIn('status', ['Cancelled', 'Removed'])
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->orderBy('scheduled_departure_time', 'asc')
            ->get();

        // 🔥 Apply the same STD/ATD/ETD/STA/ATA/ETA mapping logic from AirlineDetail
        $flights = $flights->map(function ($item) {
            try {
                $std = $item->std ? Carbon::parse($item->std) : null;
                $atd = $item->atd ? Carbon::parse($item->atd) : null;
                $etd = $item->etd ? Carbon::parse($item->etd) : null;

                $sta = $item->sta ? Carbon::parse($item->sta) : null;
                $ata = $item->ata ? Carbon::parse($item->ata) : null;
                $eta = $item->eta ? Carbon::parse($item->eta) : null;

                // Departure handling
                if ($std) {
                    $item->std_title = 'STD';
                    $item->std_time = $std->format('H:i');
                    $item->std_day_time = $std->format('d-M H:i');
                }

                if ($atd) {
                    $item->departure_title = 'ATD';
                    $item->departure_time = $atd->format('H:i');
                    $item->departure_day_time = $atd->format('d-M H:i');
                    $diff = $std ? $atd->diff($std)->format('%H:%I') : '';

                    $item->departure_delay = $diff;
                    if ($std) {
                        if ($atd->greaterThan($std)) {
                            $item->departure_delay_title = 'DL';
                            $item->departure_delay_color = 'text-danger';
                            $item->departure_color = 'redBtn';
                        } elseif ($diff != '00:00') {
                            $item->departure_delay_title = 'ED';
                            $item->departure_delay_color = 'text-success';
                            $item->departure_color = 'greenBtn';
                        } else {
                            $item->departure_color = 'greenBtn';
                        }
                    }
                } elseif ($etd) {
                    $item->departure_title = 'ETD';
                    $item->departure_time = $etd->format('H:i');
                    $item->departure_day_time = $etd->format('d-M H:i');
                    $item->departure_color = 'yellowBtn';

                    if ($std) {
                        $diff = $etd->diff($std)->format('%H:%I');
                        $item->departure_delay = $diff;
                        if ($etd->greaterThan($std)) {
                            $item->departure_delay_title = 'DL';
                            $item->departure_delay_color = 'text-danger';
                        } elseif ($diff != '00:00') {
                            $item->departure_delay_title = 'ED';
                            $item->departure_delay_color = 'text-success';
                        }
                    }
                }

                // Arrival handling
                if ($sta) {
                    $item->sta_title = 'STA';
                    $item->sta_time = $sta->format('H:i');
                    $item->sta_day_time = $sta->format('d-M H:i');
                }

                if ($ata) {
                    $item->arrival_title = 'ATA';
                    $item->arrival_time = $ata->format('H:i');
                    $item->arrival_day_time = $ata->format('d-M H:i');
                    $diff = $sta ? $ata->diff($sta)->format('%H:%I') : '';

                    $item->arrival_delay = $diff;
                    if ($sta) {
                        if ($ata->greaterThan($sta)) {
                            $item->arrival_delay_title = 'LIB';
                            $item->arrival_delay_color = 'text-danger';
                            $item->arrival_color = 'redBtn';
                        } elseif ($diff != '00:00') {
                            $item->arrival_delay_title = 'EIB';
                            $item->arrival_delay_color = 'text-success';
                            $item->arrival_color = 'greenBtn';
                        } else {
                            $item->arrival_color = 'greenBtn';
                        }
                    }
                } elseif ($eta) {
                    $item->arrival_title = 'ETA';
                    $item->arrival_time = $eta->format('H:i');
                    $item->arrival_day_time = $eta->format('d-M H:i');
                    $item->arrival_color = 'yellowBtn';

                    if ($sta) {
                        $diff = $eta->diff($sta)->format('%H:%I');
                        $item->arrival_delay = $diff;
                        if ($eta->greaterThan($sta)) {
                            $item->arrival_delay_title = 'LIB';
                            $item->arrival_delay_color = 'text-danger';
                        } elseif ($diff != '00:00') {
                            $item->arrival_delay_title = 'EIB';
                            $item->arrival_delay_color = 'text-success';
                        }
                    }
                }
            } catch (\Exception $e) {
                $item->departure_delay = null;
                $item->arrival_delay = null;
                $item->departure_delay_title = null;
                $item->arrival_delay_title = null;
                $item->departure_color = null;
                $item->arrival_color = null;
            }

            return $item;
        });
        $limitedFlights = $flights->filter(
            fn($f) =>
            $f->scheduled_departure_time >= $startDate &&
                $f->scheduled_departure_time <= $endDate
        );

        $upcomingFlights = $flights->filter(
            fn($f) =>
            $f->scheduled_departure_time > $startDate
        );

        $pastFlights = $flights->filter(
            fn($f) =>
            $f->scheduled_arrival_time < $startDate
        );

        return view('pages.apps.airlines.partials.airline.airlines_aircraft_detail', compact(
            'aircraft',
            'limitedFlights',
            'upcomingFlights',
            'pastFlights'
        ));
    }

    public function AirlineDetail(Request $request, $id)
    {
        $airline = Airline::findOrFail($id);
        $airline_id = $airline->id;

        $airports = Airport::where('handling_airport', 1)
            ->whereIn('id', function ($q) use ($airline_id) {
                $q->select('airport_id')
                    ->from('airline_sla')
                    ->where('airline_id', $airline_id);
            })
            ->select('id', 'iata_code as code', 'name')
            ->get();;

        // Fetch first airport SLA for default tab
        $firstAirport = $airports->first();
        $sla = collect();

        if ($firstAirport) {
            $sla = Sla::join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
                ->join('airline', 'airline_sla.airline_id', '=', 'airline.id')
                ->select(
                    'airline.name as airline_name',
                    'airline.picture as airline_picture',
                    'airline.iata as airline_iata',
                    'airline.icao as airline_icao',
                    'airline_sla_services.turn_report_type',
                    'airline_sla_services.turn_release_type',
                    'airline_sla_services.turn_release_time',
                    'airline_sla_services.turn_report_time',
                    'airline_sla_services.turn_staff_req',
                    'airline_sla_services.arr_staff_req',
                    'airline_sla_services.dep_staff_req',
                    'airline_sla_services.abbr',
                    'airline_sla_services.id AS service_id',
                    'airline_sla_services.departure_service',
                    'airline_sla_services.arrival_service',
                    'airline_sla_services.turnaround_service',
                    'airline_sla_services.dep_release_time',
                    'airline_sla_services.dep_report_time',
                    'airline_sla_services.arr_report_time',
                    'airline_sla_services.arr_release_time',
                    'airline_sla_services.arr_report_type',
                    'airline_sla_services.arr_release_type',
                    'airline_sla_services.dep_report_type',
                    'airline_sla_services.dep_release_type'
                )
                ->where('airline_sla.airport_id', $firstAirport->id)
                ->where('airline_sla.airline_id', $airline_id)
                ->where('airline_sla_services.status', 'Active')
                ->where(function ($query) {
                    $query->where('airline_sla_services.turn_staff_req', '>', 0)
                        ->orWhere('airline_sla_services.dep_staff_req', '>', 0)
                        ->orWhere('airline_sla_services.arr_staff_req', '>', 0);
                })
                ->get();
        }
        $default_map = ClientConfiguration::first();
        $country_name = $default_map?->country_name;

        // Remove anything in parentheses, e.g. "Germany (Deutschland)" → "Germany"
        $country_name = preg_replace('/\s*\(.*?\)\s*/', '', $country_name ?? '');


        // Get all aircraft types for this airline with aircraft count
        $aircraft_types = AircraftType::with([
            'airline:id,name,iata,icao',
            'sub_fleet:id,name',
        ])
            ->select('aircraft_types.*')
            ->where('aircraft_types.parent', 0)
            ->where('aircraft_types.airline_id', $id)
            ->addSelect([
                'count' => function ($q) use ($id) {
                    $q->selectRaw('COUNT(*)')
                        ->from('aircraft')
                        ->where('airline_id', $id)
                        ->whereNull('deleted_at')
                        ->whereIn('aircraft_type_id', function ($sub) {
                            $sub->select('id')
                                ->from('aircraft_types as at2')
                                ->whereColumn('at2.parent', 'aircraft_types.id')
                                ->orWhereColumn('at2.id', 'aircraft_types.id');
                        });
                }
            ])
            ->orderBy('name', 'asc')
            ->get();
        $limitedAircrafts = $aircraft_types->take(8);
        // Get all aircraft type IDs (main + children) for this airline
        $aircraft_type_ids = AircraftType::where('airline_id', $id)
            ->pluck('id');

        // Fetch all aircraft registrations belonging to these types
        $aircraft_regs = Aircraft::with([
            'airline:id,name,iata,icao',
            'aircraft_type.sub_fleet',
            'engine:id,name'
        ])
            ->select(
                'id',
                'name',
                'airline_id',
                'aircraft_type_id',
                'engine_id',
                'mvt_name',
                'hex_code',
                'delivery_date',
                'line_number',
                'first_flight',
                'msn',
                'config_a',
                'config_c',
                'config_w',
                'config_y',
                'flexi_config',
                'airframe_status',
                'body_type',
                'email_recipients',
                'stop_emails'
            )
            ->whereIn('aircraft_type_id', $aircraft_type_ids)
            ->whereNull('type')
            ->orderBy('id', 'desc')
            ->get();

// dd($aircraft_types);
        // Handle date (default today, or request date)
        $h_airports   = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate  = $request->date ? Carbon::parse($request->date) : now();
        $startDate    = $currentDate->copy()->startOfDay();
        $endDate      = $currentDate->copy()->endOfDay();

        // Get airline flights using advanced tracker logic
        $flightsQuery = Flight::select(
            'id',
            'flight_info',
            'airline_id',
            'departure_airport_id',
            'arrival_airport_id',
            'scheduled_departure_time',
            'scheduled_arrival_time',
            'departure_date',
            'status',
            'aircraft_id',
            'aircraft_type_id',
            'std',
            'atd',
            'sta',
            'ata',
            'eta',
            'etd'
        )
            ->with([
                'airline:id,picture,mobile_logo',
                'departureAirport:id,iata_code,icao_code,city',
                'arrivalAirport:id,iata_code,icao_code,city',
                'aircraft:id,name,aircraft_type_id',
                'aircraftType:id,icao',
                'flightDelays:id,flight_id,delay_type,delay_code,delay_date'
            ])
            ->where('airline_id', $id)
            ->whereNotNull(['airline_id', 'arrival_airport_id', 'departure_airport_id'])
            ->whereNotIn('status', ['Cancelled', 'Removed'])
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            })
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            });

        $flights = $flightsQuery
            ->orderByRaw("
            CASE
                WHEN arrival_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_arrival_time
                WHEN departure_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_departure_time
            END ASC
        ")
            ->get();
        $flights = $flights->map(function ($item) use ($h_airports, $startDate, $endDate) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }

            try {
                $std = $item->std ? Carbon::parse($item->std) : null;
                $atd = $item->atd ? Carbon::parse($item->atd) : null;
                $etd = $item->etd ? Carbon::parse($item->etd) : null;

                $sta = $item->sta ? Carbon::parse($item->sta) : null;
                $ata = $item->ata ? Carbon::parse($item->ata) : null;
                $eta = $item->eta ? Carbon::parse($item->eta) : null;

                // Departure calculation
                if ($std) {
                    $item->std_title = 'STD';
                    $item->std_time = $std->format('H:i');
                    $item->std_day_time = $std->format('d-M H:i');
                }

                if ($atd) {
                    $item->departure_title = 'ATD';
                    $item->departure_time = $atd->format('H:i');
                    $item->departure_day_time = $atd->format('d-M H:i');
                    $diff = $std ? $atd->diff($std)->format('%H:%I') : '';

                    $item->departure_delay = $diff;
                    if ($std) {
                        if ($atd->greaterThan($std)) {
                            $item->departure_delay_title = 'DL';
                            $item->departure_delay_color = 'text-danger';
                            $item->departure_color = 'redBtn';
                        } elseif ($diff != '00:00') {
                            $item->departure_delay_title = 'ED';
                            $item->departure_delay_color = 'text-success';
                            $item->departure_color = 'greenBtn';
                        } else {
                            $item->departure_color = 'greenBtn';
                        }
                    }
                } elseif ($etd) {
                    $item->departure_title = 'ETD';
                    $item->departure_time = $etd->format('H:i');
                    $item->departure_day_time = $etd->format('d-M H:i');
                    $item->departure_color = 'yellowBtn';

                    if ($std) {
                        $diff = $etd->diff($std)->format('%H:%I');
                        $item->departure_delay = $diff;
                        if ($etd->greaterThan($std)) {
                            $item->departure_delay_title = 'DL';
                            $item->departure_delay_color = 'text-danger';
                        } elseif ($diff != '00:00') {
                            $item->departure_delay_title = 'ED';
                            $item->departure_delay_color = 'text-success';
                        }
                    }
                }

                // Arrival calculation
                if ($sta) {
                    $item->sta_title = 'STA';
                    $item->sta_time = $sta->format('H:i');
                    $item->sta_day_time = $sta->format('d-M H:i');
                }

                if ($ata) {
                    $item->arrival_title = 'ATA';
                    $item->arrival_time = $ata->format('H:i');
                    $item->arrival_day_time = $ata->format('d-M H:i');
                    $diff = $sta ? $ata->diff($sta)->format('%H:%I') : '';

                    $item->arrival_delay = $diff;
                    if ($sta) {
                        if ($ata->greaterThan($sta)) {
                            $item->arrival_delay_title = 'LIB';
                            $item->arrival_delay_color = 'text-danger';
                            $item->arrival_color = 'redBtn';
                        } elseif ($diff != '00:00') {
                            $item->arrival_delay_title = 'EIB';
                            $item->arrival_delay_color = 'text-success';
                            $item->arrival_color = 'greenBtn';
                        } else {
                            $item->arrival_color = 'greenBtn';
                        }
                    }
                } elseif ($eta) {
                    $item->arrival_title = 'ETA';
                    $item->arrival_time = $eta->format('H:i');
                    $item->arrival_day_time = $eta->format('d-M H:i');
                    $item->arrival_color = 'yellowBtn';

                    if ($sta) {
                        $diff = $eta->diff($sta)->format('%H:%I');
                        $item->arrival_delay = $diff;
                        if ($eta->greaterThan($sta)) {
                            $item->arrival_delay_title = 'LIB';
                            $item->arrival_delay_color = 'text-danger';
                        } elseif ($diff != '00:00') {
                            $item->arrival_delay_title = 'EIB';
                            $item->arrival_delay_color = 'text-success';
                        }
                    }
                }
            } catch (\Exception $e) {
                // Fallback
                $item->departure_delay = null;
                $item->arrival_delay = null;
                $item->departure_delay_title = null;
                $item->arrival_delay_title = null;
                $item->departure_color = null;
                $item->arrival_color = null;
            }

            return $item;
        })->filter()->values();
        $limitedFlights = $flights->take(10);
        // Keep your existing flights query (with date filter)
        // $flights = Flight::with(['departureAirport', 'arrivalAirport'])
        //     ->whereDate('scheduled_departure_time', '>=', now()->toDateString())
        //     ->get();

        $allFlights = Flight::with(['departureAirport', 'arrivalAirport'])
            ->where('airline_id', $airline->id) // 🔑 Only flights for this airline
            ->whereNotIn('status', ['Cancelled', 'Removed'])
            ->get();

        $handlingAirportsWithDestinations = $allFlights
            ->flatMap(function ($flight) use ($h_airports) {
                $pairs = [];

                // Departure airport is handling → destination is arrival
                if ($flight->departureAirport && in_array($flight->departure_airport_id, $h_airports)) {
                    $pairs[] = [
                        'from' => $flight->departureAirport->iata_code,
                        'to'   => optional($flight->arrivalAirport)->iata_code,
                    ];
                }

                // Arrival airport is handling → destination is departure
                if ($flight->arrivalAirport && in_array($flight->arrival_airport_id, $h_airports)) {
                    $pairs[] = [
                        'from' => $flight->arrivalAirport->iata_code,
                        'to'   => optional($flight->departureAirport)->iata_code,
                    ];
                }

                return $pairs;
            })
            ->filter(fn($p) => $p['to'] && $p['from'] !== $p['to']) // remove null + self loops (HAM->HAM)
            ->groupBy('from')
            ->map(function ($group, $from) {
                $destinations = collect($group)
                    ->pluck('to')
                    ->unique()
                    ->sort() // ✅ alphabetic order
                    ->values()
                    ->toArray();

                return [
                    'airport' => $from,
                    'pairs'   => $destinations,
                ];
            })
            ->sortBy('airport') // ✅ also sort airports alphabetically if needed
            ->values();
        // Get all handling airports with coordinates
        $handlingAirports = Airport::where('handling_airport', 1)
            ->select('id', 'name', 'iata_code', 'icao_code', 'city', 'latitude', 'longitude')
            ->get();

        // Get all destination airport codes from handling pairs
        $destinationIATAs = $handlingAirportsWithDestinations
            ->flatMap(fn($item) => $item['pairs'])
            ->unique()
            ->values()
            ->toArray();

        // Fetch destination airports (non-handling)
        $destinationAirports = Airport::whereIn('iata_code', $destinationIATAs)
            ->select('id', 'name', 'iata_code', 'icao_code', 'city', 'latitude', 'longitude')
            ->get();

        // Merge both sets for full map coverage
        $allMapAirports = $handlingAirports->merge($destinationAirports)->unique('iata_code')->values();

        return view(
            'pages.apps.airlines.partials.airline.airline_detail',
            compact('airline', 'aircraft_types', 'flights', 'country_name', 'limitedFlights', 'aircraft_regs', 'limitedAircrafts', 'handlingAirportsWithDestinations', 'allMapAirports', 'airports', 'sla')
        );
    }
    public function fetchSLAByAirport(Request $request)
    {
        $validated = $request->validate([
            'airline_id' => 'required',
            'airport_id' => 'required|exists:airports,id',
        ]);

        $airline_id    = $validated['airline_id'];
        $airport_id   = $validated['airport_id'];
        $airport_name = $request->airport_name;
        $airport_name = preg_replace('/\s+/', ' ', $airport_name);

        // remove spaces around |
        $airport_name = preg_replace('/\s*\|\s*/', ' | ', $airport_name);

        // trim leading/trailing spaces
        $airport_name = trim($airport_name);

        $sla = Sla::join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->join('airline', 'airline_sla.airline_id', '=', 'airline.id')
            ->select('airline.name as airline_name', 'airline.picture as airline_picture', 'airline.iata as airline_iata', 'airline.icao as airline_icao', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time',  'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
            ->where('airline_sla.airport_id', $airport_id)
            ->where('airline_sla.airline_id', $airline_id)
            ->where('airline_sla_services.status', 'Active')
            ->where(function ($query) {
                $query->where('airline_sla_services.turn_staff_req', '>', 0)
                    ->orWhere('airline_sla_services.dep_staff_req', '>', 0)
                    ->orWhere('airline_sla_services.arr_staff_req', '>', 0);
            });
        $sla = $sla->get();

        // Return rendered partial
        $html = view('pages.apps.airlines.partials.airline.sla-block', compact('sla', 'airport_name'))->render();

        return response()->json(['html' => $html]);

        // return response()->json(['html' => $html]);
    }


    public function isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)
    {
        if (in_array($item->departure_airport_id, $h_airports)) {
            $scheduledDepartureTime = Carbon::parse($item->scheduled_departure_time);
            if (!$scheduledDepartureTime->between($startDate, $endDate)) {
                return true;
            }
        }

        if (in_array($item->arrival_airport_id, $h_airports)) {
            $scheduledArrivalTime = Carbon::parse($item->scheduled_arrival_time);
            if (!$scheduledArrivalTime->between($startDate, $endDate)) {
                return true;
            }
        }

        return false;
    }


    public function list(Request $request, $id)
    {
        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        if (\Auth::user()->can('Airline Operator')) {
            $users = User::select('id', 'name')->get();
            $other_operators = OtherOperator::all();
            $engines = Engine::all();
            $generalInfo = ContactGeneral::where('airline_id', $id)->get();
            $airlineId = Airline::whereIn('id', $AuthEmployeeAirlineIds)->where('id', $id)->first(['id', 'name']);
            $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('id', 'name', 'alias', 'iata', 'icao', 'callsign', 'country_id', 'picture', 'active', 'founded', 'frequent_flyer', 'fleet_size', 'destinations', 'key_people', 'headquarters', 'employees', 'commenced', 'hubs', 'parent_company', 'website', 'slogan', 'operating_bases')->get();
            $airline = Airline::whereIn('id', $AuthEmployeeAirlineIds)->where('id', $id)->first();
            $airline_code = Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('iata', 'icao', 'callsign', 'iata_form')->where('id', $airline->id)->first();
            $airline_name = Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('name')->where('id', $airline->id)->first();
            $countries = Country::select('id', 'name')->get();
            $airports = Airport::select('id', 'name', 'iata_code', 'icao_code', 'latitude', 'longitude')->get();
            $handling_airports = Airport::select('id', 'name', 'iata_code', 'icao_code', 'latitude', 'longitude')->where('handling_airport', 1)->get();

            $airport1 = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'name', 'iata_code', 'icao_code')
                ->where('handling_airport', 1)
                ->get();
            $logo = ClientConfiguration::first();

            $airlineAirportMappingIds = ClientAirportAirlineMapping::where('airline_id', $id)->pluck('airport_id')->toArray();

            $airlineAirports = Airport::select('id', 'name', 'iata_code', 'icao_code')->whereIn('id', $airlineAirportMappingIds)->get();
            $customOrder = ['CKIN', 'CKIN-T', 'Gate', 'GATE-T', 'Admn', 'ADMN-T', 'SPVR', 'SPVR-T', 'TRC', 'TRC-T', 'LOFO', 'LOFO-T'];
            $query = AirlineSlaService::query();

            $query->with('airlineSlaServiceConfigs');

            $query->whereHas('airlineSla', function ($subquery) use ($airlineId, $airlineAirportMappingIds) {
                $subquery->where('airline_id', $airlineId->id);
                if ($airlineAirportMappingIds && $airlineAirportMappingIds != 'all_airports') {
                    $subquery->whereIn('airport_id', $airlineAirportMappingIds);
                }
            });


            // Create a CASE statement for ordering
            $orderByCase = [];
            foreach ($customOrder as $index => $abbr) {
                $orderByCase[] = "WHEN abbr = '{$abbr}' THEN {$index}";
            }

            $orderByQuery = implode(' ', $orderByCase);

            $staffServiceedit = $query->where('status', 'Active')
                ->orderByRaw("CASE {$orderByQuery} ELSE 99 END") // Use ELSE for items not in the array
                ->get();

            $airport_ids = DB::table('airline_sla')->where('airline_id', $airline->id)->distinct()->pluck('airport_id')->toArray();

            $staffServiceedit_ids = DB::table('airline_sla')
                ->whereIn('airport_id', $airport_ids)
                ->where('airline_id', $airline->id)
                ->pluck('service_id')
                ->toArray();

            $customOrder = ['CKIN', 'GATE', 'ADMN', 'LOFO', 'QHOST', 'ASVC', 'SPVR', 'TRC'];
            $orderByCase = [];
            foreach ($customOrder as $index => $abbr) {
                $orderByCase[] = "WHEN abbr = '{$abbr}' THEN {$index}";
            }
            $orderByQuery = implode(' ', $orderByCase);

            $staffServiceedit = DB::table('services')
                ->whereIn('id', $staffServiceedit_ids)
                ->orderByRaw("CASE {$orderByQuery} ELSE 99 END")
                ->get();

            $servicesGroupedByUser = DB::table('staff_airline_slas')
                ->where('airline_id', $airlineId->id ?? 0) // Use null coalescing for safety
                ->pluck('service_id')
                ->toArray();

            // dd($servicesGroupedByUser);

            $staffServiceedit_ids = DB::table('airline_sla')->whereIn('id', $staffServiceedit->pluck('id')->toArray())->pluck('service_id')->toArray();


            $countryid = Airline::whereIn('id', $AuthEmployeeAirlineIds)->where('id', $airline->id)->value('country_id');
            $unique_airport_ids = $airports;
            $iata_code = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('iata_code')->get();
            $services = Service::all();
            $airlineId = $airlineId->id;
            $flighttypes = Flighttype::all();
            $slaData = Sla::where('airline_id', $airlineId)->whereIn('airport_id', $AuthEmployeeAirportIds)->get();


            foreach ($slaData as $sla) {
                $airport = Airport::find($sla->airport_id);
                $sla->airport_iata_code = $airport ? $airport->iata_code : null;
            }

            $delayCodeGroups = DelayCodeGroup::all();
            $emailNotificationGroups = EmailNotificationGroup::all();
            $contact_airline = AirlineContact::where('airline_id', $id)->get();
            $aircraft_types = \App\Models\Admin\AircraftType::where('airline_id', $id)
                ->whereNotNull('name') // Exclude records where name is NULL
                ->get();

            $staffAirlineSlaIds = DB::table('staff_airport')
                ->where('airline_id', $id)
                ->groupBy('employee_id')
                ->pluck('employee_id')
                ->toArray();

            $employees = Employee::with('user')
                // ->whereIn('id', $staffAirlineSlaIds)
                ->distinct()
                ->get();

            $employees_staff = Employee::with('user')
                ->whereIn('id', $staffAirlineSlaIds)
                ->distinct()
                ->get();



            $staffAirlineSla = DB::table('staff_airport')
                ->where('airline_id', $id)
                ->groupBy('employee_id')
                ->pluck('employee_id')
                ->toArray();

            $employees_ids = Employee::whereIn('id', $staffAirlineSla)->pluck('user_id')->toArray();



            $employees_ids = Employee::whereIn('id', $staffAirlineSla)->pluck('user_id')->toArray();

            $employees_airports = DB::table('client_airport_airline_mapping as caam')
                ->join('airports as a', 'caam.airport_id', '=', 'a.id')
                ->join('users as u', 'u.airport_id', '=', 'a.id')
                ->join('hrm_employees as e', 'e.user_id', '=', 'u.id')
                ->select('e.id as employee_id', 'a.id as airport_id', 'a.iata_code as airport_iata', DB::raw('CONCAT(e.first_name, " ", e.last_name) as employee_name'))
                ->where('caam.airline_id', $airlineId)
                ->whereNotIn('u.id', $employees_ids)
                ->get();
            $staffapproservices = Service::select('name', 'id', 'abbr')->get();

            $master_aircraft_types = MasterAircraftType::select('id', 'name', 'iata', 'icao')->get();

            $mapping_airline_airports = ClientAirportAirlineMapping::with([
                'airport:id,icao_code,iata_code'
            ])
                ->where('airline_id', $id)
                ->whereIn('airport_id', $AuthEmployeeAirportIds)
                ->get();

            $airline_Aircrafts = AircraftType::where('airline_id', $id)->get();



            // Get Save Serives in Sla

            //            $save_service = Sla::where('airline_id', $id)
            //                ->pluck('service_id')
            //                ->toArray();

            return view(
                'pages.apps.airlines.partials.list',
                [
                    'mode' => $request->mode,
                    'users' => $users,
                    'flighttypes' => $flighttypes,
                    'generalInfo' => $generalInfo,
                    'slaData' => $slaData,
                    'id' => $id,
                    'airlineId' => $airlineId,
                    'unique_airport_ids' => $unique_airport_ids,
                    'services' => $services,
                    'iata_code' => $iata_code,
                    'airlines' => $airlines,
                    'airline' => $airline,
                    'airports' => $airports,
                    'handling_airports' => $handling_airports,
                    'airport1' => $airport1,
                    'airline_name' => $airline_name,
                    'emailNotificationGroups' => $emailNotificationGroups,
                    'delayCodeGroups' => $delayCodeGroups,
                    'airline_code' => $airline_code,
                    'countryid' => $countryid,
                    'countries' => $countries,
                    'contact_airline' => $contact_airline,
                    'airlineAirports' => $airlineAirports,
                    'aircraft_types' => $aircraft_types,
                    'employees' => $employees,
                    'staffapproservices' => $staffapproservices,
                    'staffServiceedit' => $staffServiceedit,
                    'logo' => $logo,
                    'employees_airports' => $employees_airports,
                    'servicesGroupedByUser' => $servicesGroupedByUser,
                    'employees_staff' => $employees_staff,
                    'airline_id' => $id,
                    'other_operators' => $other_operators,
                    'engines' => $engines,
                    'master_aircraft_types' => $master_aircraft_types,
                    'mapping_airline_airports' => $mapping_airline_airports,
                    'airline_Aircrafts' => $airline_Aircrafts,
                    'AuthEmployeeAirportIds' => $AuthEmployeeAirportIds,
                    //                    'save_service' => $save_service,
                ]
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
        $delayCodeGroups = DelayCodeGroup::all();
        $emailNotificationGroups = EmailNotificationGroup::all();
        $contact_airline = ContactGeneral::where('airline_id', $id)->get();
        $aircraft_types = \App\Models\Admin\AircraftType::where('airline_id', $id)
            ->whereNotNull('name') // Exclude records where name is NULL
            ->get();
        $staffAirlineSlaIds = DB::table('staff_airline_slas')
            ->where('airline_id', $id)
            ->groupBy('staff_id')
            ->pluck('staff_id')
            ->toArray();

        $employees = Employee::with('user')
            ->whereIn('id', $staffAirlineSlaIds)
            ->distinct()
            ->get();

        $employees_airports = DB::table('hrm_employees as e')
            ->join('users as u', 'e.user_id', '=', 'u.id')
            ->join('airports as a', 'u.airport_id', '=', 'a.id')
            ->select(
                'e.id as employee_id',
                'a.iata_code as airport_iata',
                DB::raw('CONCAT(e.first_name, " ", e.last_name) as employee_name')
            )
            ->whereNotExists(function ($query) use ($airlineId) {
                $query->select(DB::raw(1))
                    ->from('staff_airline_slas as sas')
                    ->whereRaw('sas.staff_id = e.id')
                    ->where('sas.airline_id', $airlineId);
            })
            ->get();





        $staffapproservices = Service::select('name', 'id', 'abbr')->get();
        // $airportData = DB::table('airports')->pluck('icao_code', 'id');
        $airportData = DB::table('airports')->pluck('iata_code', 'id')->toArray();
        return view(
            'pages.apps.airlines.partials.list',
            [
                'mode' => $request->mode,
                'users' => $users,
                'locations' => $locations,
                'folders' => $folders,
                'flighttypes' => $flighttypes,
                'generalInfo' => $generalInfo,
                'logo' => $logo,
                'slaData' => $slaData,
                'id' => $id,
                'airlineId' => $airlineId,
                'unique_airport_ids' => $unique_airport_ids,
                'services' => $services,
                'iata_code' => $iata_code,
                'airlines' => $airlines,
                'airline' => $airline,
                'airports' => $airports,
                'handling_airports' => $handling_airports,
                'airport1' => $airport1,
                'airline_name' => $airline_name,
                'emailNotificationGroups' => $emailNotificationGroups,
                'delayCodeGroups' => $delayCodeGroups,
                'airline_code' => $airline_code,
                'countryid' => $countryid,
                'countries' => $countries,
                'contact_airline' => $contact_airline,
                'airlineAirports' => $airlineAirports,
                'aircraft_types' => $aircraft_types,
                'employees' => $employees,
                'staffapproservices' => $staffapproservices,
                // 'staffAirlineSlas' => $staffAirlineSlas,
                'airportData' => $airportData,
                'employees_airports' => $employees_airports,
            ]
        );
    }

    public function disable_airline(Airline $airline)
    {
        $airline->active = "N";
        $airline->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Airline Disabled',
        ]);
    }


    public function airline_info(Request $request)
    {

        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        if ($request->ajax()) {
            $instance = Airline::query()
                ->whereIn('id', $AuthEmployeeAirlineIds)
                ->with('airline')
                ->orderBy('name', 'ASC');
            if ($request->has('filter_status')) {
                $instance->whereActive($request->get('filter_status'));
            } else {
                $instance->whereActive('Y');
            }

            return DataTables::of($instance)
                ->addIndexColumn()

                ->addColumn('picture', function ($row) {
                    $image_path = ($row->picture) ? asset('storage/airline_img/' . $row->picture) : asset('storage/airline_img/no_logo.png');
                    return '<div class="btn-group btn-group-sm" role="group" data-sort="' . $row->name . '">
        <a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'edit']) . '">
            <img src="' . $image_path . '" alt="' . $row->name . '" style="max-width: 80px; max-height: 28px;"
                data-bs-toggle="tooltip" data-bs-placement="right"
                data-bs-custom-class="custom-tooltip" data-bs-title="' . $row->name . '"/>
        </a>
    </div>';
                })
                // ->editColumn('name', function ($row) {
                //     return '<a target="_blank"  href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->name ?: '--') . '</a>';
                // })
                ->editColumn('icao', function ($row) {
                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'edit']) . '">' . ($row->icao ?: '--') . '</a>';
                })
                ->editColumn('iata', function ($row) {
                    return '<a target="_blank"   href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'edit']) . '">' . ($row->iata ?: '--') . '</a>';
                })



                ->filterColumn('country', function ($query, $keyword) {
                    $query->whereHas("country", function ($q) use ($keyword) {
                        $q->where("name", $keyword);
                    });
                })
                ->rawColumns(['picture', 'name', 'icao', 'iata'])
                ->make();
        }
    }


    public function airline_service(Request $request)
    {
        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->with(['airlineSlas'])->orderBy('name', 'asc')->get();
        $selectedServices = ['CKIN', 'GATE', 'ADMN', 'CSD', 'QHOST', 'LOFO', 'TKTG', 'TRC', 'SPVR', 'AUX', 'OCC',  'SECS', 'ASVC', 'SECG', 'ACCS'];

        $orderByCase = "CASE ";
        foreach ($selectedServices as $index => $abbr) {
            $orderByCase .= "WHEN abbr = '$abbr' THEN $index ";
        }
        $orderByCase .= "ELSE 999 END"; // other services go to the end

        $services = Service::orderByRaw($orderByCase)->whereNull('deleted_at')
            ->get();

        // $services = Service::whereIn('abbr', $selectedServices)
        //     ->orderByRaw($orderByCase)
        //     ->get();
        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->orderBy('iata_code', 'asc')->get();
        // dd($services);
        $direction = 'airline';
        if ($request->has('sort_column') && $request->sort_column === 'airport') {
            $direction = $request->sort_direction ?? 'asc';
            $airports = $airports->sortBy('iata_code', SORT_REGULAR, $direction === 'desc');
            // dd($request->all());
        }
        // dd($airlines);
        $records = [];
        $rowIndex = 0;
        $airportCount = 0;
        if ($direction == 'airline') {
            foreach ($airlines as $airline) {
                $validAirportRows = [];
                $first = true;
                foreach ($airports as $airport) {
                    if ($first) {
                        $airportCount++;
                    }
                    $row = [
                        'DT_RowIndex' => '',
                        'id'   => $airline->id,
                        'name' => $airline->name,
                        'iata' => $airline->iata,
                        'icao' => $airline->icao,
                        'airport' => '<div class="d-flex"><p class="w-30px">' . $airport->iata_code . '</p> | <p class="ms-1">' . $airport->icao_code . '</p></div>',
                        'picture' => null,
                        'rowspan' => 0
                    ];
                    $first = false;
                    $hasAssignedService = false;

                    // Add checkboxes for each service and check if any service is assigned
                    foreach ($services as $service) {
                        $assigned = $airline->airlineSlas()
                            ->where('service_id', $service->id)
                            ->where('airport_id', $airport->id)
                            ->exists();
                        $row['service_' . $service->id] = $assigned ? true : false;

                        if ($assigned) {
                            $hasAssignedService = true;
                        }
                    }

                    // Only add the row if at least one service is assigned
                    if ($hasAssignedService) {
                        $validAirportRows[] = $row;
                    }
                }

                if (count($validAirportRows) > 0) {
                    $rowIndex++;
                    $validAirportRows[0]['DT_RowIndex'] = $rowIndex;
                    $validAirportRows[0]['id'] = $airline->id;
                    // $validAirportRows[0]['name'] = $airline->name;
                    $validAirportRows[0]['iata'] = $airline->iata;
                    $validAirportRows[0]['icao'] = $airline->icao;
                    $validAirportRows[0]['picture'] = asset('storage/airline_img/' . ($airline->picture ?? 'no_logo.png'));
                    $validAirportRows[0]['rowspan'] = count($validAirportRows);

                    $records = array_merge($records, $validAirportRows);
                }
            }
        } else {
            foreach ($airlines as $airline) {
                $validAirportRows = [];
                $first = true;
                foreach ($airports as $airport) {
                    if ($first) {
                        $airportCount++;
                    }
                    $row = [
                        'DT_RowIndex' => '',
                        'id' => $airline->id,
                        'name' => $airline->name,
                        'iata' => $airline->iata,
                        'icao' => $airline->icao,
                        'airport' => '<div class="d-flex"><p class="w-30px">' . $airport->iata_code . '</p> | <p class="ms-1">' . $airport->icao_code . '</p></div>',
                        'picture' => asset('storage/airline_img/' . ($airline->picture ?? 'no_logo.png')),
                        'rowspan' => 0
                    ];
                    $first = false;
                    $hasAssignedService = false;

                    // Add checkboxes for each service and check if any service is assigned
                    foreach ($services as $service) {
                        $assigned = $airline->airlineSlas()
                            ->where('service_id', $service->id)
                            ->where('airport_id', $airport->id)
                            ->exists();
                        $row['service_' . $service->id] = $assigned ? true : false;

                        if ($assigned) {
                            $hasAssignedService = true;
                        }
                    }

                    // Only add the row if at least one service is assigned
                    if ($hasAssignedService) {
                        $validAirportRows[] = $row;
                    }
                }

                // if (count($validAirportRows) > 0) {
                //     $rowIndex++;
                //     $validAirportRows[0]['DT_RowIndex'] = $rowIndex;
                //     $validAirportRows[0]['id'] = $airline->id;
                //     // $validAirportRows[0]['name'] = $airline->name;
                //     $validAirportRows[0]['iata'] = $airline->iata;
                //     $validAirportRows[0]['icao'] = $airline->icao;
                //     $validAirportRows[0]['picture'] = asset('storage/airline_img/' . ($airline->picture ?? 'no_logo.png'));
                //     $validAirportRows[0]['rowspan'] = count($validAirportRows);

                //     $records = array_merge($records, $validAirportRows);
                // }
                if (count($validAirportRows) > 0) {
                    foreach ($validAirportRows as $index => &$row) {
                        $row['DT_RowIndex'] = $rowIndex + $index + 1; // Assign index dynamically
                    }
                    unset($row); // Unset reference to avoid unexpected behavior

                    $records = array_merge($records, $validAirportRows);
                    $rowIndex += count($validAirportRows); // Update rowIndex for next airline
                }
            }
        }


        $tableHtml = view('pages.apps.airlines.table.airline_service', compact('services', 'records'))->render();
        return response()->json(['html' => $tableHtml]);
        // return response()->json($data);
    }

    public function airlineAircraftDelete(Request $request, $id)
    {

        try {
            $aircraft = Aircraft::findOrFail($id);

            $aircraftClasses = AircraftClass::where('aircraft_id', $id)->get();
            if ($aircraftClasses) {
                foreach ($aircraftClasses as $aircraftClass) {
                    $aircraftClass->delete();
                }
            }

            $aircraft->delete();
            Flasher::addSuccess('Aircraft Regstration deleted');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        } catch (\Exception $e) {
            Flasher::addError('Aircraft Regstration not found');
            $response = [
                'flasher' => Flasher::render(),
                'success' => false,
            ];
            return response()->json($response);
        }
    }



    public function muc(Request $request, $airport_id = null)
    {

        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        $latestId = Sla::latest()->first()->airport_id;

        if ($airport_id !== null) {
            $instance = Service::query()
                ->where('id', $airport_id)
                ->orderBy('id', 'desc');
        } else {
            $instance = Service::query()
                ->where('id', $latestId)
                ->orderBy('id', 'desc');
        }

        if ($request->ajax()) {
            return DataTables::of($instance)
                ->addIndexColumn()

                ->editColumn('name', function ($row) {
                    return $row->name ?: '--';
                })
                ->editColumn('decode', function ($row) {
                    return $row->abbr ?: '--';
                })
                ->editColumn('include_all_stations', function ($row) {
                    return $row->include_all_stations ?: '--';
                })
                ->editColumn('turn_staff_req', function ($row) {
                    return $row->turn_staff_req ?: '--';
                })
                ->editColumn('turn_staff_min', function ($row) {
                    return $row->turn_staff_min ?: '--';
                })
                ->editColumn('turn_report_time', function ($row) {

                    return date('d-M-Y', strtotime($row->turn_report_time));
                })
                ->editColumn('turn_release_time', function ($row) {
                    return date('d-M-Y', strtotime($row->turn_release_time));
                })
                ->editColumn('tur_duration', function ($row) {
                    $startDate = Carbon::parse($row->turn_report_time);
                    $endDate = Carbon::parse($row->turn_release_time);
                    $duration = $startDate->diffInDays($endDate);
                    return $duration;
                })
                ->editColumn('dep_staff_req', function ($row) {
                    return $row->dep_staff_req ?: '--';
                })
                ->editColumn('dep_staff_min', function ($row) {
                    return $row->dep_staff_req ?: '--';
                })
                ->editColumn('dep_report_time', function ($row) {

                    return date('d-M-Y', strtotime($row->dep_report_time));
                })
                ->editColumn('dep_release_time', function ($row) {
                    return date('d-M-Y', strtotime($row->dep_release_time));
                })
                ->editColumn('dep_duration', function ($row) {
                    $startDate = Carbon::parse($row->dep_report_time);
                    $endDate = Carbon::parse($row->dep_release_time);
                    $duration = $startDate->diffInDays($endDate);
                    return $duration;
                })
                ->editColumn('effective_from', function ($row) {
                    return $row->effective_from ?: '--';
                })
                ->editColumn('effective_to', function ($row) {
                    return $row->effective_to ?: '--';
                })
                ->addColumn('actions', function ($row) {
                    return '<td>
                    <div class="btn-group btn-group-sx" role="group"
                        aria-label="Basic example" style="padding: 0px;">
                        <button type="button" class="editBtn" data-service-id="' . $row->id . '"
                            style="width: 148%;">Edit</button>
                        <button type="button" class="deleteBtn " data-service-id="' . $row->id . '">Delete</button>
                    </div>
                </td>';
                })


                ->rawColumns(['id', 'actions', 'turn_report_time', 'turn_release_time', 'dep_report_time', 'dep_release_time', 'tur_duration', 'dep_duration'])
                ->make();
        }
    }



    public function edit($id)
    {
        $service = Service::find($id);
        return response()->json($service);
    }

    public function delete($id)
    {

        $service = Service::find($id);
        if (!$service) {
            return response()->json(['message' => 'service not found'], 404);
        }

        $service->delete();

        return response()->json(['message' => 'Service deleted']);
    }

    public function sla_services_airport(Request $request)
    {
        try {
            $effectiveFrom = $request->input('effective_date');
            $effectiveTo = $request->input('discontinue_date');

            $airportIds = $request->input('airport_id');
            $serviceIds = $request->input('service_id');

            foreach ($airportIds as $airportId) {
                foreach ($serviceIds as $serviceId) {
                    Sla::create([
                        'airport_id' => $airportId,
                        'service_id' => $serviceId,
                        'airline_id' => $request->input('airline_id'),
                        'effective_from' => $effectiveFrom,
                        'effective_to' => $effectiveTo,
                    ]);
                }
            }

            return response()->json(['message' => 'Services created']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error creating record: ' . $e->getMessage()], 500);
        }
    }




    public function deleycode(Request $request)
    {

        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        if ($request->ajax()) {
            $instance = Delay::query()
                ->orderBy('id', 'ASC');


            return DataTables::of($instance)
                ->addIndexColumn()
                ->editColumn('delay_id', function ($row) {
                    return $row->id ?: '--';
                })

                ->rawColumns(['id'])
                ->make();
        }
    }

    public function airline_service_setting(Request $request)
    {
        $airline = Airline::findOrFail($request->id);
        ($airline->{$request->column} == 1) ? $airline->{$request->column} = 0 : $airline->{$request->column} = 1;
        $airline->save();

        return response()->json(['message' => 'Update successful']);
    }

    public function aircraft(Request $request, $id)
    {

        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            $instance = Aircraft::query()
                ->where('airline_id', $id)
                ->with('airline')
                ->orderBy('id', 'asc');


            return DataTables::of($instance)
                ->addIndexColumn()

                ->editColumn('name', function ($row) {
                    return $row->name ?: '--';
                })
                ->editColumn('icao', function ($row) {
                    return $row->icao_code ?: '--';
                })
                ->editColumn('iata', function ($row) {
                    return $row->iata_code ?: '--';
                })
                ->editColumn('sub_fleet', function ($row) {
                    return '--';
                })
                ->editColumn('num_aircraft', function ($row) {
                    return '--';
                })
                ->editColumn('airline_name', function ($row) {
                    return $row->airline->name ?: '--';
                })
                ->editColumn('airline_iata', function ($row) {
                    return $row->airline->iata ?: '--';
                })
                ->editColumn('airline_icao', function ($row) {
                    return $row->airline->icao ?: '--';
                })

                ->editColumn('fleet_type', function ($row) {
                    return '--';
                })

                ->editColumn('config_f', function ($row) {
                    return '--';
                })

                ->editColumn('config_c', function ($row) {
                    return $row->config_c ?: '--';
                })

                ->editColumn('config_w', function ($row) {
                    return $row->config_w ?: '--';
                })

                ->editColumn('config_y', function ($row) {
                    return $row->config_y ?: '--';
                })
                ->editColumn('flexi_config', function ($row) {
                    return $row->flexi_config ?: '--';
                })

                ->editColumn('min_fcm', function ($row) {
                    return $row->min_fcm ?: '--';
                })

                ->editColumn('poi_fcm', function ($row) {
                    return '--';
                })
                ->editColumn('min_ccm', function ($row) {
                    return $row->min_ccm ?: '--';
                })

                ->editColumn('poi_ccm', function ($row) {
                    return '--';
                })
                ->addColumn('actions', function ($row) {
                    return '<td>
                <div class="btn-group btn-group-sx" role="group"
                    aria-label="Basic example" style="padding: 0px;">
                    <button type="button" class="editBtn"
                        style="width: 148%;">Edit</button>


                    <button type="button" class="deleteBtn">Delete</button>
                </div>
            </td>';
                })

                ->rawColumns(['id', 'actions'])
                ->make();
        }
    }
    public function generalupdate(Request $request)
    {
        // echo "here";die;
        $contactData = $request->input('contactData');
        $airline_id = $request->input('airline_id');

        foreach ($contactData as $contact) {

            if (isset($contact['id'])) {
                ContactGeneral::updateOrCreate(['id' => $contact['id']], [
                    'phone_no' => $contact['phone_no'],
                    'email' => $contact['email'],
                    'sita' => $contact['sita'],
                    'airline_id' => $airline_id,
                ]);
            } else {
                ContactGeneral::create([
                    'phone_no' => $contact['phone_no'],
                    'email' => $contact['email'],
                    'sita' => $contact['sita'],
                    'airline_id' => $airline_id,
                ]);
            }
        }

        return response()->json(['message' => 'Contact data saved']);
    }



    public function unAuthorizeEmployees(Request $request)
    {
        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $staffAirlineSla = DB::table('staff_airport')
            ->where('airline_id', $request->airline_id)
            ->groupBy('employee_id')
            ->pluck('employee_id')
            ->toArray();

        $employees = Employee::where('deleted_at', null)->whereIn('airport_id', $AuthEmployeeAirportIds)->select('id', 'first_name', 'last_name', 'user_id')
            ->with('user.airport')
            ->whereNotIn('id', $staffAirlineSla)
            ->get()
            ->sortBy([
                ['user.airport.name', 'asc'],
                ['first_name', 'asc']
            ])
            ->values();

        return response()->json(['employees' => $employees]);
    }

    public function authorizeAccess(Request $request)
    {
        $validated = $request->validate([
            'employee_ids' => 'required|array',
            'airport_ids' => 'required|array',
            'airline_id' => 'required|integer',
        ]);
        $employeeIds = $validated['employee_ids'];
        $airportIds = $validated['airport_ids'];
        $airlineId = $validated['airline_id'];
        try {
            foreach ($employeeIds as $index => $employeeId) {
                $airportId = $airportIds[$index] ?? null;
                if (!$airportId) {
                    continue; // Skip if there's no corresponding airport_id
                }
                $user = Employee::where('id', $employeeId)->first();
                if (
                    $user && !DB::table('staff_airport')->where([
                        'employee_id' => $employeeId,
                        'airline_id' => $airlineId,
                        'airport_id' => $airportId,
                    ])->exists()
                ) {
                    DB::table('staff_airport')->insert([
                        'employee_id' => $employeeId,
                        'airline_id' => $airlineId,
                        'airport_id' => $airportId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            Flasher::addSuccess('Employees authorized.');

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Error authorizing access: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred while authorizing access.'], 500);
        }
    }

    public function approvedStaffList(Request $request, $airline_id)
    {
        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        if ($request->ajax()) {
            $isEdit = $request->isEdit;

            $employees = Employee::where('deleted_at', null)->with([
                'user',
                'staffAirports' => function ($query) use ($airline_id, $isEdit, $AuthEmployeeAirportIds) {
                    $query->whereIn('airport_id', $AuthEmployeeAirportIds)->with([
                        'airport:id,iata_code,icao_code',
                        'staffAirlineSlas' => function ($q) use ($airline_id) {
                            $q->where('airline_id', $airline_id);
                        }
                    ])
                        ->where('airline_id', $airline_id)
                        ->when($isEdit == 0, function ($query) use ($airline_id) {
                            // Only apply this whereHas if isEdit = 0
                            $query->whereHas('staffAirlineSlas', function ($q) use ($airline_id) {
                                $q->whereColumn('staff_airline_slas.airport_id', 'staff_airport.airport_id')
                                    ->where('staff_airline_slas.airline_id', $airline_id);
                            });
                        });
                }
            ])
                ->get();

            $checkedServices = DB::table('staff_airline_slas')
                ->where('airline_id', $airline_id ?? 0)
                ->where('deleted_at', null)
                ->get()
                ->groupBy(function ($item) {
                    return $item->staff_id . '_' . $item->airport_id . '_' . $item->service_id;
                });

            $customOrder = ['CKIN', 'GATE', 'ADMN', 'LOFO', 'QHOST', 'ASVC', 'SPVR', 'TRC'];
            $orderByCase = [];
            foreach ($customOrder as $index => $abbr) {
                $orderByCase[] = "WHEN abbr = '{$abbr}' THEN {$index}";
            }
            $orderByQuery = implode(' ', $orderByCase);

            $services = Service::select('id', 'abbr')
                ->whereHas('servicesSlas', function ($query) use ($airline_id) {
                    $query->where('airline_id', $airline_id);
                })
                ->whereNull('deleted_at')
                ->orderByRaw("CASE {$orderByQuery} ELSE 99 END")
                ->get();

            $tableHtml = view('pages.apps.airlines.table.approved_staff_listing', compact('employees', 'services', 'airline_id', 'isEdit', 'checkedServices'))->render();
            return response()->json(['html' => $tableHtml]);
        }
    }
    public function saveContacts(Request $request)
    {

        $request->validate([
            'id.*' => 'nullable|exists:airline_contacts,id',
            'name_department.*' => 'required|string',
            'phone_no.*' => 'nullable|string',
            'email.*' => 'nullable|email',
            'airport.*' => 'required|string',
            'sita.*' => 'nullable|string',
            'airline_id' => 'required|exists:airline,id',
        ]);

        // Save User Activity Here

        $airline = Airline::find($request->airline_id);
        $oldAirlineContactName = AirlineContact::where('airline_id', $airline->id)->pluck('name_department')->toArray();
        $oldAirlineContactDepartment = AirlineContact::where('airline_id', $airline->id)->pluck('department')->toArray();
        $oldAirlineContactPhone = AirlineContact::where('airline_id', $airline->id)->pluck('phone_no')->toArray();
        $oldAirlineContactEmail = AirlineContact::where('airline_id', $airline->id)->pluck('email')->toArray();
        $oldAirlineContactAirportIds = AirlineContact::where('airline_id', $airline->id)->pluck('airport_id')->toArray();
        $oldAirlineContactSita = AirlineContact::where('airline_id', $airline->id)->pluck('sita')->toArray();
        $oldAirlineContactAirport = Airport::whereIn('id', $oldAirlineContactAirportIds)->pluck('iata_code')->toArray();

        $oldValues = [
            'Airline' => $airline != null ? ($airline->name != null ? ucwords($airline->name) : strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')')  : 'N/A',
            'Name' => !empty($oldAirlineContactName) && isset($oldAirlineContactName) ? implode(' | ', $oldAirlineContactName) : 'N/A',
            'Department' => !empty($oldAirlineContactDepartment) && isset($oldAirlineContactDepartment) ? implode(' | ', $oldAirlineContactDepartment) : 'N/A',
            'Number' => !empty($oldAirlineContactPhone) && isset($oldAirlineContactPhone) ? implode(' | ', $oldAirlineContactPhone) : 'N/A',
            'Email' => !empty($oldAirlineContactEmail) && isset($oldAirlineContactEmail) ? implode(' | ', $oldAirlineContactEmail) : 'N/A',
            'Airport' => !empty($oldAirlineContactAirport) && isset($oldAirlineContactAirport) ? implode(' | ', $oldAirlineContactAirport) : 'N/A',
            'STA' => !empty($oldAirlineContactSita) && isset($oldAirlineContactSita) ? implode(' | ', $oldAirlineContactSita) : 'N/A',
        ];

        $newAirlineContactAirport = Airport::whereIn('id', $request->airport)->pluck('iata_code')->toArray();



        $newValues = [
            'Airline' => $airline != null ? ($airline->name != null ? ucwords($airline->name) : strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')')  : 'N/A',
            'Name' => !empty($request->name_department) && isset($request->name_department) ? implode(' | ', $request->name_department) : 'N/A',
            'Department' => !empty($request->department) && isset($request->department) ? implode(' | ', $request->department) : 'N/A',
            'Number' => !empty($request->phone_no) && isset($request->phone_no) ? implode(' | ', $request->phone_no) : 'N/A',
            'Email' => !empty($request->email) && isset($request->email) ? implode(' | ', $request->email) : 'N/A',
            'Airport' => !empty($newAirlineContactAirport) && isset($newAirlineContactAirport) ? implode(' | ', $newAirlineContactAirport) : 'N/A',
            'STA' => !empty($request->sita) && isset($request->sita) ? implode(' | ', $request->sita) : 'N/A',
        ];


        $changedValues = [];
        foreach ($newValues as $key => $newValue) {
            if ($oldValues[$key] != $newValue) {
                $changedValues[] = [
                    'key' => $key,
                    'old_value' => $oldValues[$key],
                    'new_value' => $newValue
                ];
            }
        }


        if (!empty($changedValues)) {
            $module = Module::where('name', 'Airline Detail Contact')->first();


            $previousValues = [];
            $updatedValues = [];

            foreach ($changedValues as $change) {
                $previousValues[] = [
                    'key' => $change['key'],
                    'value' => $change['old_value']
                ];

                $updatedValues[] = [
                    'key' => $change['key'],
                    'value' => $change['new_value']
                ];
            }

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'createdValue' =>  $previousValues,
                    'updatedValue' =>   $updatedValues,
                    'name' => !empty($request->name_department) && isset($request->name_department) ? implode(' | ', $request->name_department) : 'N/A',
                    'airlineId' => $airline->id,
                ]
            );
        }


        foreach ($request->name_department as $index => $name) {
            AirlineContact::updateOrCreate(
                ['id' => $request->id[$index] ?? null],
                [
                    'name_department' => $name,
                    'department' => $request->department[$index] ?? null,
                    'phone_no' => $request->phone_no[$index] ?? null,
                    'email' => $request->email[$index] ?? null,
                    'airport_id' => $request->airport[$index],
                    'sita' => $request->sita[$index] ?? null,
                    'airline_id' => $request->airline_id,
                ]
            );
        }



        Flasher::addSuccess('Contacts saved');
        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(), // Render the flasher script
        ]);

        Flasher::addError('Error saving contacts.');
        return response()->json([
            'success' => false,
            'errors' => $e->errors(),
            'flasher' => Flasher::render(),
        ], 422);
    }


    public function deleteContact(Request $request)
    {
        $contact = AirlineContact::find($request->contact_id);

        if ($contact) {

            // Save User Activity Here
            $module = Module::where('name', 'Airline Detail Contact')->first();

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Deleted',
                    'name' =>  $contact->name_department ? $contact->name_department : 'N/A',
                    'airlineId' => $contact->airline_id,
                ]
            );

            $contact->delete();
            // return response()->json(['success' => true]);
            Flasher::addSuccess('Contact deleted');
            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(), // Render the flasher script
            ]);
        }

        Flasher::addError('Contact not found.');
        return response()->json([
            'success' => false,
            'errors' => $e->errors(),
            'flasher' => Flasher::render(),
        ], 422);
        // return response()->json(['success' => false, 'message' => 'Contact not found']);
    }


    public function deleteImage($id)
    {
        // Find the airline by ID
        $airline = Airline::find($id);

        if (!$airline) {
            return response()->json([
                'success' => false,
                'message' => 'Airline not found.',
            ], 404);
        }

        // Check if the airline has an image
        if ($airline->picture) {
            // Delete the image from storage
            Storage::disk('public')->delete('airline_img/' . $airline->picture);

            // Remove the image reference from the database
            $airline->picture = null;
            $airline->save();

            Flasher::addSuccess('Document deleted');

            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
                'message' => 'Image deleted.',
            ]);
        }


        return response()->json([
            'success' => false,
            'message' => 'No image found to delete.',
        ]);
    }

    public function pullAirlineMasterData(Request $request)
    {

        $iata = $request->input('iata'); // e.g. BA
        $icao = $request->input('icao'); // e.g. BAW


        $airline = Airline::with(['aircraftTypes', 'aircraft', 'setting.cabins'])
            ->where('iata', $iata)
            ->orWhere('icao', $icao)
            ->first();


        if (!$airline) {
            return response()->json([
                'status' => false,
                'message' => 'Airline not found',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'airline' => $airline,
            ]
        ]);
    }

    // Airline Schedule

    public function airlineSchedule(Request $request)
    {
        //        dd("here");

        $query = ImportFlightScheduleDetail::with('Origin', 'Destination', 'aircraft', 'AircraftType')
            ->where('airline_id', $request->airline_id)
            ->where('deleted_at', null)
            ->orderBy('id', 'desc');

        return DataTables::of($query)
            ->addColumn('sel', function ($row) {
                return '<input type="checkbox" class="select-checkbox" value="' . $row->id . '">';
            })
            ->addIndexColumn()
            ->addColumn('actions', function ($row) {
                $actions    =   '<div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button class="blueBtn rounded-start w-125px editSchedule" data-id="' . $row->id . '">Edit Schedule</button>

                            <button class="deleteBtn w-125px">Delete Flight</button>
                             <button class="editBtn delScheduleBtn rounded-end w-125px" data-id="' . $row->id . '">
                                Delete Schedule
                            </button>
                        </div>';

                //                    $actions = '<div class="btn-group btn-group-sx" role="group" aria-label="Basic example">';
                //                    if (auth()->user()->can('Single Flight Detail Edit')) {
                //                        $actions .= ' <button class="blueBtn rounded-start w-125px editSchedule" data-id="' . $row->id . '">Edit Schedule</button>';
                //                    }
                //                    if (auth()->user()->can('Single Flight Detail Delete Delete')) {
                //                        $actions .= '<button class="deleteBtn w-125px">Delete Flight</button>';
                //                    }
                //                    if (auth()->user()->can('Single Flight Detail Delete')) {
                //                        $actions .= '<button class="editBtn rounded-end w-125px">Delete Schedule</button>';
                //                    }
                //                    $actions .= '</div>';


                return $actions;
            })
            ->addColumn('flight_number', function ($row) {
                return $row->flight_info;
            })
            ->addColumn('from_date', function ($row) {
                $from_date    =   $row->from_date;
                return $from_date;
            })
            ->addColumn('to_date', function ($row) {
                $to_date    =   $row->to_date;
                return $to_date;
            })
            ->addColumn('monday', function ($row) {
                $schedule_days_arry = explode(',', $row->schedule_days);

                if (in_array(1, $schedule_days_arry)) {
                    return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox"
                       checked
                       disabled
                       style="border-radius: 3px !important;" />';
                } else {
                    return ''; // ya return '-' agar dash dikhana hai
                }
            })

            ->addColumn('tuesday', function ($row) {
                $schedule_days_arry = explode(',', $row->schedule_days);
                if (in_array(2, $schedule_days_arry)) {
                    return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox" checked disabled
                       style="border-radius: 3px !important;" />';
                } else {
                    return '';
                }
            })

            ->addColumn('wednesday', function ($row) {
                $schedule_days_arry = explode(',', $row->schedule_days);
                if (in_array(3, $schedule_days_arry)) {
                    return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox" checked disabled
                       style="border-radius: 3px !important;" />';
                } else {
                    return '';
                }
            })

            ->addColumn('thursday', function ($row) {
                $schedule_days_arry = explode(',', $row->schedule_days);
                if (in_array(4, $schedule_days_arry)) {
                    return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox" checked disabled
                       style="border-radius: 3px !important;" />';
                } else {
                    return '';
                }
            })

            ->addColumn('friday', function ($row) {
                $schedule_days_arry = explode(',', $row->schedule_days);
                if (in_array(5, $schedule_days_arry)) {
                    return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox" checked disabled
                       style="border-radius: 3px !important;" />';
                } else {
                    return '';
                }
            })

            ->addColumn('saturday', function ($row) {
                $schedule_days_arry = explode(',', $row->schedule_days);
                if (in_array(6, $schedule_days_arry)) {
                    return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox" checked disabled
                       style="border-radius: 3px !important;" />';
                } else {
                    return '';
                }
            })

            ->addColumn('sunday', function ($row) {
                $schedule_days_arry = explode(',', $row->schedule_days);
                if (in_array(7, $schedule_days_arry)) {
                    return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox" checked disabled
                       style="border-radius: 3px !important;" />';
                } else {
                    return '';
                }
            })



            ->addColumn('flight_count', function ($row) {
                return $row->total_flights ?? 0;
            })
            ->addColumn('origin', function ($row) {
                return $row->Origin ? $row->Origin->iata_code : '-';
            })
            ->addColumn('departure_time', function ($row) {
                return $row->departure_time;
            })
            ->addColumn('destination', function ($row) {
                return $row->Destination ? $row->Destination->iata_code : '-';
            })
            ->addColumn('arrival_time', function ($row) {
                return $row->arrival_time;
            })
            ->addColumn('aircraft_type', function ($row) {
                $aircraft_type     =   "-";
                if (isset($row->AircraftType) && !empty($row->AircraftType)) {
                    $aircraft_type     =   $row->AircraftType->icao;
                    if (empty($aircraft_type)) {
                        $aircraft_type     =   $row->AircraftType->iata_name;
                    }
                }
                return $aircraft_type;
            })
            ->addColumn('aircraft', function ($row) {
                $aircraft     =   "-";
                if (isset($row->aircraft) && !empty($row->aircraft)) {
                    $aircraft     =   $row->aircraft->icao_code;
                }
                return $aircraft;
            })
            ->addColumn('last_updated_user', function ($row) {
                return $row->updated_by; // adjust relation/field
            })
            ->addColumn('last_updated_date', function ($row) {
                return $row->updated_at ? $row->updated_at->format('Y-m-d H:i') : '-';
            })
            ->rawColumns(['sel', 'flight_number', 'from_date', 'to_date', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday', 'flight_count', 'origin', 'departure_time', 'destination', 'arrival_time', 'aircraft_type', 'aircraft', 'actions'])
            ->make(true);
    }
}
