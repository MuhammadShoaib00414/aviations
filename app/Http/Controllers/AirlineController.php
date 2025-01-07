<?php

namespace App\Http\Controllers;

use App\Models\Admin\ContactGeneral;
use App\Models\Admin\EmailNotificationGroup;
use App\Models\Admin\DelayCodeGroup;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Aircraft;
use App\Models\Admin\AirlineSlaService;
use App\Models\Admin\Country;
use App\Models\Admin\Delay;
use App\Models\Admin\Flighttype;
use App\Models\Admin\LibraryClosure;
use App\Models\Admin\Sla;
use App\Models\User;
use App\Models\Admin\Service;
use App\Models\Admin\General;
use App\Models\Admin\ClientAirportAirlineMapping;
use App\Models\AirlineAirportTerminal;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Employee;
use DB;
use Auth;
use Flasher\Laravel\Facade\Flasher;

class AirlineController extends Controller
{

    public function __construct()
    {
        // $this->middleware('auth');

        // Middleware to restrict access based on permissions
        // $this->middleware('permission:airline-create')->only(['create', 'store']);
        // $this->middleware('permission:airline-view')->only('index');
        // $this->middleware('permission:airline-edit')->only(['edit', 'update']);
        // $this->middleware('permission:airline-delete')->only('destroy');
    }

    public function index(Request $request)
    {

        // SELECT COUNT(*)
        // FROM flights
        // WHERE airline_id IN (49)
        //   AND (scheduled_arrival_time >= '2025-01-01 00:00:00' AND DATE(scheduled_departure_time) <= '2025-12-31 00:00:00')
        //   AND status = 'Active'
        //   AND airline_id IS NOT NULL
        //   AND flights.deleted_at IS NULL;
        if ($request->ajax()) {
            if ($request->get('tab') === 'reports') {
                $type = $request->get('type', 'All');
                $currentYear = date('Y');
                $years = range(2018, $currentYear);
                $groupByAirport = $request->get('group_by_airport') === 'true';
                $query = Airline::withCount('flights');

                $isFilterApplied = $request->has('airline') || $request->has('airport') ||
                    $request->has('date_from') || $request->has('date_to') ||
                    $request->has('month') || $request->has('year');

                if (!$isFilterApplied) {
                    $query = Airline::withCount('flights');
                    $airlines = $query->get();

                    $yearlyData = $airlines->map(function ($airline) use ($years) {
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        $data = [
                            'id' => $airline->id,
                            'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline_name . '</a>',
                            'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                        ];

                        $currentYears = date('Y');
                        $yearss = range(2018, $currentYears);

                        foreach ($yearss as $year) {
                            $yearKey = 'flights_' . $year;
                            // Update query to count flights based on year range for both arrival and departure
                            $count = \DB::table('flights')
                                ->whereYear('scheduled_arrival_time', $year)
                                ->whereYear('scheduled_departure_time', $year)
                                ->where('airline_id', $airline->id)
                                ->where('status', 'Active')
                                ->whereNotNull('airline_id')
                                ->whereNull('deleted_at')
                                ->count();


                            if ($count > 0) {
                                $data[$yearKey] = $count;
                            }
                        }
                        // Set the current year's flight count
                        if (isset($data['flights_' . date('Y')])) {
                            $data['flights_count'] = (int) $data['flights_' . date('Y')];
                        } else {
                            $data['flights_count'] = 0;
                        }
                        return $data;
                    })->filter(function ($item) {
                        return $item['flights_count'] > 0;
                    })->sortByDesc('flights_count')->values();

                    return response()->json([
                        'data' => $yearlyData,
                    ]);
                }



                if ($request->has('airline') && !empty($request->get('airline'))) {
                    $query->whereIn('id', $request->get('airline'));
                }

                if ($request->has('airport') && !empty($request->get('airport'))) {
                    $query->whereHas('flights', function ($q) use ($request) {
                        $q->whereIn('departure_airport_id', $request->get('airport'));
                    });
                }


                if (!$groupByAirport && $request->has('month') && !empty($request->get('month'))) {
                    $selectedMonths = $request->get('month');
                    $query->whereHas('flights', function ($q) use ($selectedMonths) {
                        $q->whereIn(\DB::raw('MONTH(departure_date)'), $selectedMonths);
                    });
                }

                if (!$groupByAirport && $request->get('period') === 'daily' && $request->has(['month', 'year'])) {
                    $selectedMonths = $request->get('month'); // Array of selected months
                    $selectedYears = $request->get('year');  // Array of selected years

                    $airlines = $query->get(); // Retrieve all airlines matching query


                    // return response()->json(['data' => $dailyData]);
                    $dailyData = $airlines->map(function ($airline) use ($selectedYears, $selectedMonths) {
                        $airlineData = [
                            'id' => $airline->id,
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . e($airline->name) . '</a>',
                            'icao' => e($airline->icao),
                            'iata' => e($airline->iata),
                            'flights_count' => 0,
                        ];

                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                if ($month < 1 || $month > 12)
                                    continue; // Validate month

                                $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                for ($day = 1; $day <= $daysInMonth; $day++) {
                                    $date = Carbon::create($year, $month, $day);
                                    $columnKey = $date->format('Y_m_d'); // e.g., "2024_12_01"

                                    $flightCount = $airline->flights()
                                        ->whereDate('departure_date', $date->toDateString())
                                        ->count();

                                    // Add the date-specific column to the airline data
                                    $airlineData[$columnKey] = $flightCount;
                                    $airlineData['flights_count'] += $flightCount;
                                }
                            }
                        }

                        return $airlineData;
                    });
                    // Return JSON response
                    return response()->json(['data' => $dailyData]);
                }

                if ($groupByAirport && $request->get('period') === 'daily' && $request->has('year') && $request->has('month')) {

                    $selectedMonths = $request->get('month');
                    $selectedYears = $request->get('year');
                    $airlines = $query->get();
                    $monthlyData = [];
                    $columns = [];

                    foreach ($airlines as $airline) {
                        // Initialize the row for this airline
                        $airlineRow = [
                            'id' => $airline->id,
                            'name' => '',
                            'airport_name' => '', // Empty
                            'airports' => '', // Empty
                            'flights_count' => '', // Empty
                        ];

                        // Add columns dynamically for each day in the selected months/years
                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                foreach (range(1, $daysInMonth) as $day) {
                                    $date = Carbon::create($year, $month, $day);
                                    $columnKey = $date->format('Y_m_d'); // e.g., 2024_01_01
                                    $airlineRow[$columnKey] = ''; // Set empty value for the first row
                                }
                            }
                        }

                        // Calculate total flights count for the airline across all selected months and years
                        $totalFlightsCount = 0;
                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                foreach (range(1, $daysInMonth) as $day) {
                                    $date = Carbon::create($year, $month, $day);
                                    $columnKey = $date->format('Y_m_d'); // e.g., 2024_01_01

                                    // Calculate flights count for the specific day
                                    $totalFlightsCount += $airline->flights()
                                        ->whereDate('departure_date', $date->toDateString())
                                        ->count();
                                }
                            }
                        }

                        // Only show the airline logo if there are flights
                        if ($totalFlightsCount > 0) {
                            $airlineRow['name'] = '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px image_airline" />';
                            $monthlyData[] = $airlineRow; // Add the airline row if there are flights
                        }

                        // Initialize the airline total row (if there are flights)
                        $airlineTotalRow = [
                            'id' => '',
                            'name' => '', // Empty
                            'airport_name' => '<strong>Total</strong>',
                            'airports' => '', // Empty
                            'flights_count' => 0, // Total flights for this airline
                        ];

                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                foreach (range(1, $daysInMonth) as $day) {
                                    $date = Carbon::create($year, $month, $day);
                                    $columnKey = $date->format('Y_m_d'); // e.g., 2024_01_01

                                    $airlineTotalRow[$columnKey] = 0; // Initialize totals for each month
                                }
                            }
                        }

                        // Add rows for each airport under the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                            ->pluck('airport_id');
                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $airportIds)->get();
                        }

                        foreach ($airports as $airport) {
                            $airportRow = [
                                'id' => $airport->id,
                                'name' => '',
                                'airport_name' => $airport->name,
                                'airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                'flights_count' => 0,
                            ];

                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                    foreach (range(1, $daysInMonth) as $day) {
                                        $date = Carbon::create($year, $month, $day);
                                        $columnKey = $date->format('Y_m_d'); // e.g., 2024_01_01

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
                                            ->whereDate('departure_date', $date->toDateString())
                                            ->count();

                                        if ($count > 0) {
                                            $airportRow[$columnKey] = $count;
                                            $airportRow['flights_count'] += $count;
                                            $airlineTotalRow[$columnKey] += $count;
                                        }
                                    }
                                }
                            }

                            if ($airportRow['flights_count'] > 0) {
                                $airlineTotalRow['flights_count'] += $airportRow['flights_count']; // Add airport's total to airline's total
                                $airportRow['flights_count'] = '<strong>' . $airportRow['flights_count'] . '</strong>';
                                $monthlyData[] = $airportRow;
                            }
                        }

                        // Add the airline total row if its flight count is greater than 0
                        if ($airlineTotalRow['flights_count'] > 0) {
                            $airlineTotalRow['name'] = '<strong>' . $airlineTotalRow['name'] . '</strong>';
                            $airlineTotalRow['airport_name'] = '<strong>' . $airlineTotalRow['airport_name'] . '</strong>';
                            $airlineTotalRow['flights_count'] = '<strong>' . $airlineTotalRow['flights_count'] . '</strong>';
                            $monthlyData[] = $airlineTotalRow; // Add the airline total row if there are flights
                        }
                    }

                    return response()->json([
                        'data' => $monthlyData,
                        'all_columns' => $columns
                    ]);
                }

                if (!$groupByAirport && $request->get('period') === 'weekdays' && $request->has('month') && $request->has('year')) {
                    $selectedMonths = $request->get('month');
                    $selectedYears = $request->get('year');

                    $airlines = $query->get();

                    $weekdaysData = $airlines->map(function ($airline) use ($selectedYears, $selectedMonths) {
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        $data = [
                            'id' => $airline->id,
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline_name . '</a>',
                            'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => 0, // Initialize total flight count
                        ];

                        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        foreach ($weekdays as $weekday) {
                            $data[$weekday] = 0; // Initialize flight count for each weekday
                        }

                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                foreach (range(1, $daysInMonth) as $day) {
                                    $date = Carbon::create($year, $month, $day);
                                    $dayOfWeek = $date->format('l'); // Get weekday name (e.g., Monday)

                                    $count = $airline->flights()
                                        ->whereDate('departure_date', $date->toDateString())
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

                    $weeklyData = $airlines->map(function ($airline) use ($selectedMonths, $selectedYears, &$columns): ?array {
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        // Initialize the data array with the airline details
                        $data = [
                            'id' => $airline->id,
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline_name . '</a>',
                            'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => 0,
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
                                    // Calculate the start of the week
                                    $startOfWeek = $firstDayOfMonth->copy()->addDays(($week - 1) * 7);
                                    $endOfWeek = $startOfWeek->copy()->addDays(6);

                                    // Ensure the week stays within the month
                                    $startOfWeek = max($startOfWeek, Carbon::create($year, $month, 1));
                                    $endOfWeek = min($endOfWeek, Carbon::create($year, $month, $daysInMonth));

                                    // Generate the week key (e.g., "week_11_1_2024")
                                    $weekKey = "week_{$month}_{$week}_{$year}";
                                    $columns[] = $weekKey; // Add the week key to the columns array

                                    // Generate the title for the week (e.g., "WK 45 (03 Nov - 09 Nov 2024)")
                                    $title = "WK {$week} ({$startOfWeek->format('d M')} - {$endOfWeek->format('d M Y')})";
                                    $data[$weekKey] = $title;

                                    // Get the number of flights for the airline in this week
                                    $weeklyCount = $airline->flights()
                                        ->whereBetween('departure_date', [$startOfWeek, $endOfWeek])
                                        ->count();

                                    // Add the weekly flight count to the data array
                                    $data[$weekKey] = $weeklyCount;
                                    $data['flights_count'] += $weeklyCount; // Add to the total flight count for the airline
                                }
                            }
                        }

                        return $data['flights_count'] > 0 ? $data : null; // Only include airlines with flights
                    })->filter()->values();

                    // Return the data response with weekly data and columns
                    return response()->json([
                        'data' => $weeklyData,
                        'all_columns' => array_unique($columns),
                    ]);


                }
                // if ($groupByAirport && $request->get('period') === 'monthly' && $request->has('month') && $request->has('year')) {
                //     $selectedMonths = $request->get('month');
                //     $selectedYears = $request->get('year');
                //     $airlines = $query->get();
                //     $monthlyData = [];

                //     foreach ($airlines as $airline) {
                //         $airlineRow = [
                //             'id' => $airline->id,
                //             'name' => '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />',
                //             'airport_name' => '', // Empty
                //             'airports' => '', // Empty
                //             'flights_count' => '', // Empty for the first row
                //         ];
                //         foreach ($selectedYears as $year) {
                //             foreach ($selectedMonths as $month) {
                //                 $monthKey = 'flights_' . $month . '_' . $year;
                //                 $airlineRow[$monthKey] = ''; // Empty cells for the first row
                //             }
                //         }

                //         $monthlyData[] = $airlineRow; // Add the airline header row

                //         $airlineTotalRow = [
                //             'id' => '',
                //             'name' => '', // Empty
                //             'airport_name' => '<strong>Total</strong>',
                //             'airports' => '', // Empty
                //             'flights_count' => 0, // Total flights for this airline
                //         ];

                //         foreach ($selectedYears as $year) {
                //             foreach ($selectedMonths as $month) {
                //                 $monthKey = 'flights_' . $month . '_' . $year;
                //                 $airlineTotalRow[$monthKey] = 0; // Initialize totals for each month
                //             }
                //         }

                //         if ($request->has('airport') && !empty($request->get('airport'))) {
                //             $query->whereHas('flights', function ($q) use ($request) {
                //                 $q->whereIn('departure_airport_id', $request->get('airport'));
                //             });
                //         }
                //         // Add rows for each airport under the airline
                //         $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                //             ->pluck('airport_id');
                //         if ($request->has('airport') && !empty($request->get('airport'))) {
                //             $airports = Airport::whereIn('id', $request->get('airport'))->get();
                //         } else {
                //             $airports = Airport::whereIn('id', $airportIds)->get();
                //         }
                //         // if ($request->has('type') && !empty($request->get('type'))&& $request->has('airport') && !empty($request->get('airport'))) {
                //         //     $selectedMonths = $request->get('month');
                //         //     $selectedYears = $request->get('year');



                //         //     // $airportId = Airport::whereIn('id', $request->get('airport'))->where('handling_airport',1)->pluck('id');
                //         //     // $departureFlights = \DB::table('flights')
                //         //     // ->where(function ($query) use ($airportId) {
                //         //     //     $query->where('departure_airport_id', $airportId)
                //         //     //         ->orWhere('arrival_airport_id', $airportId);
                //         //     // })
                //         //     // ->whereIn('airline_id', $airline->id)
                //         //     // ->whereBetween(\DB::raw('DATE(flight_datetime)'), [$selectedMonths, $selectedYears])

                //         //     // ->count();


                //         // }else{
                //         //     $airports = Airport::whereIn('id', $airportIds)->get();
                //         // }

                //         foreach ($airports as $airport) {
                //             $airportRow = [
                //                 'id' => $airport->id,
                //                 'name' => '',
                //                 'airport_name' => $airport->name,
                //                 'airports' => '<span class="bgLightYellow text-center">' . $airport->iata_code . '</span>',
                //                 'flights_count' => 0,
                //             ];
                //             foreach ($selectedYears as $year) {
                //                 foreach ($selectedMonths as $month) {
                //                     $monthKey = 'flights_' . $month . '_' . $year;
                //                     // $count = $airline->flights()
                //                     //     ->where(function ($query) use ($airport) {
                //                     //         $query->where('departure_airport_id', $airport->id)
                //                     //             ->orWhere('arrival_airport_id', $airport->id);
                //                     //     })
                //                     $count = $airline->flights()
                //                         ->where(function ($query) use ($airport, $request) {
                //                             if ($request->get('type') === 'Departure') {
                //                                 $query->where('departure_airport_id', $airport->id);
                //                             } elseif ($request->get('type') === 'Arrival') {
                //                                 $query->where('arrival_airport_id', $airport->id);
                //                             } else {
                //                                 $query->where(function ($q) use ($airport) {
                //                                     $q->where('departure_airport_id', $airport->id)
                //                                         ->orWhere('arrival_airport_id', $airport->id);
                //                                 });
                //                             }
                //                         })
                //                         ->whereYear('departure_date', $year)
                //                         ->whereMonth('departure_date', $month)
                //                         ->count();
                //                     $airportRow[$monthKey] = $count;
                //                     $airportRow['flights_count'] += $count; // Add to the airport's total
                //                     $airlineTotalRow[$monthKey] += $count; // Add to the airline's monthly total
                //                 }
                //             }
                //             $airlineTotalRow['flights_count'] += $airportRow['flights_count']; // Add airport's total to airline's total
                //             $monthlyData[] = $airportRow;
                //         }
                //         $airlineTotalRow['name'] = '<strong>' . $airlineTotalRow['name'] . '</strong>';
                //         $airlineTotalRow['airport_name'] = '<strong>' . $airlineTotalRow['airport_name'] . '</strong>';
                //         $airlineTotalRow['flights_count'] = '<strong>' . $airlineTotalRow['flights_count'] . '</strong>';
                //         $monthlyData[] = $airlineTotalRow; // Add the airline total row
                //     }
                //     return response()->json([
                //         'data' => $monthlyData,
                //     ]);
                // }

                if ($groupByAirport && $request->get('period') === 'monthly' && $request->has('month') && $request->has('year')) {
                   
                    $selectedYears = $request->get('year');
                    $selectedMonths = $request->get('month', []);

                    $airlines = $query->get();
                    $monthlyData = [];
                    $grandTotal = array_fill_keys($selectedYears, 0); // Initialize grand total for each year

                    $airportGrandTotals = []; // Initialize an array to store total flights per airport per year

                    foreach ($airlines as $airline) {
                        $totalFlightCount = array_fill_keys($selectedYears, 0); // Initialize total flights per year for the airline

                        // Fetch airports related to the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                            ->pluck('airport_id');

                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $airportIds)->get();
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
                                'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                'airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                'flights_count' => 0,
                            ];

                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $monthKey = 'flights_' . $month . '_' . $year;
                                    $count = \DB::table('flights')
                                   
                                    ->where('airline_id', $airline->id)
                                    ->whereYear('scheduled_arrival_time', [$year])
                                    ->whereIn(DB::raw('MONTH(scheduled_arrival_time)'), [ $month]) // Filter for January, March, May
                                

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
                                        $airportRow[$monthKey] = $count;
                                        $airportRow['flights_count'] += $count;
                                        $totalFlightCount[$year] += $count;  // Add to airline total for the year
                                        $grandTotal[$year] += $count;  // Add to grand total for the year

                                        // Update the airport's grand total for the year
                                        if (!isset($airportGrandTotals[$airport->id])) {
                                            $airportGrandTotals[$airport->id] = array_fill_keys($selectedYears, 0);
                                        }
                                        $airportGrandTotals[$airport->id][$year] += $count;  // Add to airport's grand total for the year
                                    } else {
                                        $airportRow[$monthKey] = 0; // Ensure column exists even if count is 0
                                    }
                                }
                            }

                            if ($airportRow['flights_count'] > 0) {
                                $monthlyData[] = $airportRow;
                                $isFirstAirport = false; // Subsequent rows won't have the logo
                            }
                        }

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

                            // Initialize total for each year to 0
                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $monthKey = 'flights_' . $month . '_' . $year;
                                     $airlineTotalRow[$monthKey] = 0;
                                     $monthKey = 'flights_' . $month . '_' . $year;
                                 }
                             }
                            foreach ($airports as $airport) {
                                foreach ($selectedYears as $year) {
                                    foreach ($selectedMonths as $month) {
                                        $monthKey = 'flights_' . $month . '_' . $year;

                                        $count = \DB::table('flights')
                                      
                                        ->where('airline_id', $airline->id)
                                        ->whereYear('scheduled_arrival_time', [$year])
                                        ->whereIn(DB::raw('MONTH(scheduled_arrival_time)'), [ $month]) // Filter for January, March, May
                                    
    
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
                                            // Add to the total count for the year
                                            $airlineTotalRow[$monthKey] += $count;
                                        }
                                    }
                                }
                            }

                            // Format the totals with strong tags
                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $monthKey = 'flights_' . $month . '_' . $year;
                                $airlineTotalRow[$monthKey] = '<strong>' . $airlineTotalRow[$monthKey] . '</strong>';
                            }
                        }

                            $monthlyData[] = $airlineTotalRow; // Add the total row for the airline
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
                               $monthKey = 'flights_' . $month . '_' . $year;
                               $grandTotalRow[$monthKey] = '<strong>' . $grandTotal[$year] . '</strong>';
                             }
                        }

                    $monthlyData[] = $grandTotalRow; // Add the grand total row to the data


                    return response()->json([
                        'data' => $monthlyData,
                    ]);
                }

                if ($groupByAirport && $request->get('period') === 'yearly' && $request->has('year')) {
                    $selectedYears = $request->get('year');
                    $selectedMonths = $request->get('month', []);

                    $airlines = $query->get();
                    $monthlyData = [];
                    $grandTotal = array_fill_keys($selectedYears, 0); // Initialize grand total for each year

                    $airportGrandTotals = []; // Initialize an array to store total flights per airport per year

                    foreach ($airlines as $airline) {
                        $totalFlightCount = array_fill_keys($selectedYears, 0); // Initialize total flights per year for the airline

                        // Fetch airports related to the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                            ->pluck('airport_id');

                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $airportIds)->get();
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
                                'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                'airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                'flights_count' => 0,
                            ];

                            foreach ($selectedYears as $year) {
                                $monthKey = 'flights_' . $year;
                                $count = \DB::table('flights')
                                    ->where('airline_id', $airline->id)
                                    ->where(function ($query) use ($selectedMonths, $year) {
                                        $query->where(function ($q) use ($selectedMonths, $year) {
                                            $q->whereIn(\DB::raw('MONTH(scheduled_arrival_time)'), $selectedMonths)
                                                ->whereIn(\DB::raw('YEAR(scheduled_arrival_time)'), [$year]);
                                        })->orwhere(function ($q) use ($selectedMonths, $year) {
                                            $q->whereIn(\DB::raw('MONTH(scheduled_departure_time)'), $selectedMonths)
                                                ->whereIn(\DB::raw('YEAR(scheduled_departure_time)'), [$year]);
                                        });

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
                                    $airportRow[$monthKey] = $count;
                                    $airportRow['flights_count'] += $count;
                                    $totalFlightCount[$year] += $count;  // Add to airline total for the year
                                    $grandTotal[$year] += $count;  // Add to grand total for the year

                                    // Update the airport's grand total for the year
                                    if (!isset($airportGrandTotals[$airport->id])) {
                                        $airportGrandTotals[$airport->id] = array_fill_keys($selectedYears, 0);
                                    }
                                    $airportGrandTotals[$airport->id][$year] += $count;  // Add to airport's grand total for the year
                                } else {
                                    $airportRow[$monthKey] = 0; // Ensure column exists even if count is 0
                                }
                            }

                            if ($airportRow['flights_count'] > 0) {
                                $monthlyData[] = $airportRow;
                                $isFirstAirport = false; // Subsequent rows won't have the logo
                            }
                        }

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

                            // Initialize total for each year to 0
                            foreach ($selectedYears as $year) {
                                $monthKey = 'flights_' . $year;
                                $airlineTotalRow[$monthKey] = 0;
                            }
                            foreach ($airports as $airport) {
                                foreach ($selectedYears as $year) {
                                    $monthKey = 'flights_' . $year;

                                    $monthKey = 'flights_' . $year;
                                    $count = \DB::table('flights')

                                        ->where('airline_id', $airline->id)
                                        ->where(function ($query) use ($selectedMonths, $year) {
                                            $query->where(function ($q) use ($selectedMonths, $year) {
                                                $q->whereIn(\DB::raw('MONTH(scheduled_arrival_time)'), $selectedMonths)
                                                    ->whereIn(\DB::raw('YEAR(scheduled_arrival_time)'), [$year]);
                                            })->orwhere(function ($q) use ($selectedMonths, $year) {
                                                $q->whereIn(\DB::raw('MONTH(scheduled_departure_time)'), $selectedMonths)
                                                    ->whereIn(\DB::raw('YEAR(scheduled_departure_time)'), [$year]);
                                            });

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
                                        // Add to the total count for the year
                                        $airlineTotalRow[$monthKey] += $count;
                                    }
                                }
                            }

                            // Format the totals with strong tags
                            foreach ($selectedYears as $year) {
                                $monthKey = 'flights_' . $year;
                                $airlineTotalRow[$monthKey] = '<strong>' . $airlineTotalRow[$monthKey] . '</strong>';
                            }

                            $monthlyData[] = $airlineTotalRow; // Add the total row for the airline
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

                    // Add the total for each year in the grand total row
                    foreach ($selectedYears as $year) {
                        $monthKey = 'flights_' . $year;
                        $grandTotalRow[$monthKey] = '<strong>' . $grandTotal[$year] . '</strong>';
                    }

                    $monthlyData[] = $grandTotalRow; // Add the grand total row to the data


                    return response()->json([
                        'data' => $monthlyData,
                    ]);
                }

                if ($groupByAirport && $request->get('period') === 'quarterly' && $request->has('year')) {
                    $selectedMonths = $request->get('month');
                    $selectedYears = $request->get('year');
                    $airlines = $query->get();
                    $monthlyData = [];

                    foreach ($airlines as $airline) {
                        // First row: only airline logo
                        $airlineRow = [
                            'id' => $airline->id,
                            'name' => '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />',
                            'airport_name' => '', // Empty
                            'airports' => '', // Empty
                            'flights_count' => '', // Empty for the first row
                        ];

                        // Add empty columns for each selected month/year
                        foreach ($selectedYears as $year) {
                            for ($quarter = 1; $quarter <= 4; $quarter++) {
                                $startMonth = ($quarter - 1) * 3 + 1;
                                $endMonth = $startMonth + 2;
                                $quarterKey = 'flights_Q' . $quarter . '_' . $year;
                                $airlineRow[$quarterKey] = ''; // Empty cells for the first row
                            }
                        }

                        $monthlyData[] = $airlineRow; // Add the airline header row
                        // Calculate totals for the airline and prepare the last row
                        $airlineTotalRow = [
                            'id' => '',
                            'name' => '', // Empty
                            'airport_name' => '<strong>Total</strong>',
                            'airports' => '', // Empty
                            'flights_count' => 0, // Total flights for this airline
                        ];

                        foreach ($selectedYears as $year) {
                            for ($quarter = 1; $quarter <= 4; $quarter++) {
                                $startMonth = ($quarter - 1) * 3 + 1;
                                $endMonth = $startMonth + 2;
                                $quarterKey = 'flights_Q' . $quarter . '_' . $year;
                                $airlineTotalRow[$quarterKey] = 0; // Initialize totals for each month
                            }
                        }
                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $query->whereHas('flights', function ($q) use ($request) {
                                $q->whereIn('departure_airport_id', $request->get('airport'));
                            });
                        }

                        // Add rows for each airport under the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                            ->pluck('airport_id');
                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $airportIds)->get();

                        }

                        foreach ($airports as $airport) {
                            $airportRow = [
                                'id' => $airport->id,
                                'name' => '',
                                'airport_name' => $airport->name,
                                'airports' => '<span class="bgLightYellow text-center">' . $airport->iata_code . '</span>',
                                'flights_count' => 0,
                            ];

                            foreach ($selectedYears as $year) {
                                $yearlyTotal = 0;
                                for ($quarter = 1; $quarter <= 4; $quarter++) {
                                    $startMonth = ($quarter - 1) * 3 + 1;
                                    $endMonth = $startMonth + 2;

                                    $quarterKey = 'flights_Q' . $quarter . '_' . $year;

                                    // Count flights for this airport
                                    $count = $airline->flights()
                                        ->where(function ($query) use ($airport) {
                                            $query->where('departure_airport_id', $airport->id)
                                                ->orWhere('arrival_airport_id', $airport->id);
                                        })
                                        ->whereYear('departure_date', $year)
                                        ->whereMonth('departure_date', '>=', $startMonth)
                                        ->whereMonth('departure_date', '<=', $endMonth)

                                        ->count();

                                    $airportRow[$quarterKey] = $count;
                                    $airportRow['flights_count'] += $count; // Add to the airport's total
                                    $airlineTotalRow[$quarterKey] += $count; // Add to the airline's monthly total
                                }
                            }

                            $airlineTotalRow['flights_count'] += $airportRow['flights_count']; // Add airport's total to airline's total
                            $monthlyData[] = $airportRow;
                        }


                        $airlineTotalRow['name'] = '<strong>' . $airlineTotalRow['name'] . '</strong>';
                        $airlineTotalRow['airport_name'] = '<strong>' . $airlineTotalRow['airport_name'] . '</strong>';
                        $airlineTotalRow['flights_count'] = '<strong>' . $airlineTotalRow['flights_count'] . '</strong>';

                        $monthlyData[] = $airlineTotalRow; // Add the airline total row

                    }

                    return response()->json([
                        'data' => $monthlyData,
                    ]);
                }
                if ($groupByAirport && $request->get('period') === 'weekdays' && $request->has('year')) {
                    $selectedYears = $request->get('year');
                    $selectedMonths = $request->get('month', []); // Optional: Use empty array if no month is provided
                    $airlines = $query->get();
                    $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    $monthlyData = [];

                    foreach ($airlines as $airline) {
                        // Airline Header Row
                        $airlineRow = [
                            'id' => $airline->id,
                            'name' => '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />',
                            'airport_name' => '', // Empty
                            'airports' => '', // Empty
                            'flights_count' => '', // Empty
                        ];

                        foreach ($weekdays as $weekday) {
                            $airlineRow[$weekday] = ''; // Empty weekday columns
                        }
                        $monthlyData[] = $airlineRow; // Add airline header

                        // Initialize airline total row
                        $airlineTotalRow = [
                            'id' => '',
                            'name' => '', // Empty
                            'airport_name' => '<strong>Total</strong>',
                            'airports' => '', // Empty
                            'flights_count' => 0,
                        ];

                        foreach ($weekdays as $weekday) {
                            $airlineTotalRow[$weekday] = 0; // Initialize totals for weekdays
                        }

                        // Fetch airports for the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)->pluck('airport_id');
                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $airportIds)->get();
                        }

                        // Process each airport under the airline
                        foreach ($airports as $airport) {
                            $airportRow = [
                                'id' => $airport->id,
                                'name' => '', // Empty
                                'airport_name' => $airport->name,
                                'airports' => '<span class="bgLightYellow text-center">' . $airport->iata_code . '</span>',
                                'flights_count' => 0,
                            ];

                            foreach ($weekdays as $weekday) {
                                $airportRow[$weekday] = 0; // Initialize weekday counts
                            }

                            // Calculate flight counts for each weekday
                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                    foreach (range(1, $daysInMonth) as $day) {
                                        $date = Carbon::create($year, $month, $day);
                                        $dayOfWeek = $date->format('l'); // Get weekday name (e.g., Monday)

                                        // $count = $airline->flights()
                                        //     ->where(function ($query) use ($airport) {
                                        //         $query->where('departure_airport_id', $airport->id)
                                        //             ->orWhere('arrival_airport_id', $airport->id);
                                        //     })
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
                                            ->whereDate('departure_date', $date->toDateString())
                                            ->count();

                                        $airportRow[$dayOfWeek] += $count;
                                        $airportRow['flights_count'] += $count; // Total for this airport
                                        $airlineTotalRow[$dayOfWeek] += $count; // Total for this airline
                                    }
                                }
                            }

                            $airlineTotalRow['flights_count'] += $airportRow['flights_count']; // Add airport's total to airline total
                            $monthlyData[] = $airportRow; // Add airport row under the airline
                        }

                        // Format and add airline total row
                        $airlineTotalRow['name'] = '<strong>' . $airlineTotalRow['name'] . '</strong>';
                        $airlineTotalRow['airport_name'] = '<strong>' . $airlineTotalRow['airport_name'] . '</strong>';
                        $airlineTotalRow['flights_count'] = '<strong>' . $airlineTotalRow['flights_count'] . '</strong>';
                        foreach ($weekdays as $weekday) {
                            $airlineTotalRow[$weekday] = '<strong>' . $airlineTotalRow[$weekday] . '</strong>';
                        }
                        $monthlyData[] = $airlineTotalRow; // Add total row
                    }

                    return response()->json([
                        'data' => $monthlyData,
                    ]);
                }

                if ($groupByAirport && $request->get('period') === 'weekly' && $request->has('year') && $request->has('month')) {

                    $selectedMonths = $request->get('month');
                    $selectedYears = $request->get('year');
                    $airlines = $query->get();
                    $monthlyData = [];
                    $columns = [];

                    foreach ($airlines as $airline) {

                        $airlineRow = [
                            'id' => $airline->id,
                            'name' => '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />',
                            'airport_name' => '', // Empty
                            'airports' => '', // Empty
                            'flights_count' => '', // Empty
                        ];

                        // Add columns dynamically for each week
                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                $firstDayOfMonth = Carbon::create($year, $month, 1);
                                $weeksInMonth = ceil(($daysInMonth + $firstDayOfMonth->dayOfWeek) / 7);

                                for ($week = 1; $week <= $weeksInMonth; $week++) {
                                    $key = "week_{$month}_{$week}_{$year}";
                                    if (!in_array($key, $columns)) {
                                        $columns[] = $key; // Add column if not already in the list
                                    }
                                    $airlineRow[$key] = ''; // Set empty value for the first row
                                }
                            }
                        }

                        $monthlyData[] = $airlineRow; // Add the airline header row


                        $airlineTotalRow = [
                            'id' => '',
                            'name' => '', // Empty
                            'airport_name' => '<strong>Total</strong>',
                            'airports' => '', // Empty
                            'flights_count' => 0, // Total flights for this airline
                        ];

                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                $firstDayOfMonth = Carbon::create($year, $month, 1);
                                $weeksInMonth = ceil(($daysInMonth + $firstDayOfMonth->dayOfWeek) / 7);

                                for ($week = 1; $week <= $weeksInMonth; $week++) {
                                    $key = "week_{$month}_{$week}_{$year}";
                                    if (!in_array($key, $columns)) {
                                        $columns[] = $key;
                                    }
                                    $airlineTotalRow[$key] = 0; // Initialize totals for each month
                                }
                            }
                        }

                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $query->whereHas('flights', function ($q) use ($request) {
                                $q->whereIn('departure_airport_id', $request->get('airport'));
                            });
                        }

                        // Add rows for each airport under the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                            ->pluck('airport_id');
                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $airportIds)->get();
                        }

                        foreach ($airports as $airport) {
                            $airportRow = [
                                'id' => $airport->id,
                                'name' => '',
                                'airport_name' => $airport->name,
                                'airports' => '<span class="bgLightYellow text-center">' . $airport->iata_code . '</span>',
                                'flights_count' => 0,
                            ];

                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                    $firstDayOfMonth = Carbon::create($year, $month, 1);
                                    $weeksInMonth = ceil(($daysInMonth + $firstDayOfMonth->dayOfWeek) / 7);

                                    for ($week = 1; $week <= $weeksInMonth; $week++) {
                                        $startOfWeek = $firstDayOfMonth->copy()->addWeeks($week - 1)->startOfWeek();
                                        $endOfWeek = $startOfWeek->copy()->endOfWeek();

                                        $startOfWeek = max($startOfWeek, Carbon::create($year, $month, 1));
                                        $endOfWeek = min($endOfWeek, Carbon::create($year, $month, $daysInMonth));

                                        $key = "week_{$month}_{$week}_{$year}";
                                        if (!in_array($key, $columns)) {
                                            $columns[] = $key;
                                        }

                                        // Count flights for the airport in the given week
                                        // $count = $airline->flights()
                                        //     ->where(function ($query) use ($airport) {
                                        //         $query->where('departure_airport_id', $airport->id)
                                        //             ->orWhere('arrival_airport_id', $airport->id);
                                        //     })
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
                                            ->whereBetween('departure_date', [$startOfWeek, $endOfWeek])
                                            ->count();

                                        $airportRow[$key] = $count;
                                        $airportRow['flights_count'] += $count; // Add to the airport's total
                                        $airlineTotalRow[$key] += $count; // Add to the airline's total
                                    }
                                }
                            }

                            $airlineTotalRow['flights_count'] += $airportRow['flights_count']; // Add airport's total to airline's total
                            $monthlyData[] = $airportRow;
                        }

                        $airlineTotalRow['name'] = '<strong>' . $airlineTotalRow['name'] . '</strong>';
                        $airlineTotalRow['airport_name'] = '<strong>' . $airlineTotalRow['airport_name'] . '</strong>';
                        $airlineTotalRow['flights_count'] = '<strong>' . $airlineTotalRow['flights_count'] . '</strong>';

                        $monthlyData[] = $airlineTotalRow; // Add the airline total row
                    }

                    return response()->json([
                        'data' => $monthlyData,
                        'all_columns' => $columns
                    ]);
                }

                if ($request->get('period') === 'quarterly' && $request->has('year')) {
                    $selectedYears = $request->get('year');

                    $airlines = $query->get();
                    $quarterlyData = $airlines->map(function ($airline) use ($selectedYears) {
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        $data = [
                            'id' => $airline->id,
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline_name . '</a>',
                            'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',

                            'flights_count' => 0,
                        ];

                        foreach ($selectedYears as $year) {
                            $yearlyTotal = 0;
                            for ($quarter = 1; $quarter <= 4; $quarter++) {
                                $startMonth = ($quarter - 1) * 3 + 1;
                                $endMonth = $startMonth + 2;

                                $quarterKey = 'flights_Q' . $quarter . '_' . $year;


                                $count = $airline->flights()
                                    ->whereYear('departure_date', $year)
                                    ->whereMonth('departure_date', '>=', $startMonth)
                                    ->whereMonth('departure_date', '<=', $endMonth)
                                    ->count();

                                $data[$quarterKey] = $count;
                                $yearlyTotal += $count;
                            }

                            $data['flights_count'] = $yearlyTotal;
                        }

                        return $data;
                    });

                    return response()->json([
                        'data' => $quarterlyData,
                    ]);
                }

                if ($groupByAirport == false && $request->get('period') === 'yearly' && $request->has('year')) {

                    $selectedYears = $request->get('year');
                
                    $airlines = $query->get();
                    $yearlyData = $airlines->map(function ($airline) use ($selectedYears) {
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;
                
                        $flights_count = 0;
                        $yearlyCounts = [];
                
                        foreach ((array) $selectedYears as $year) {
                            $yearKey = 'flights_' . $year;
                            
                            // Monthly counts for the year
                            $monthlyCounts = [];
                            for ($month = 1; $month <= 12; $month++) {
                                $monthlyCount = \DB::table('flights')
                                    ->whereYear('scheduled_departure_time', $year)
                                    ->whereYear('scheduled_arrival_time', $year)
                                    ->whereMonth('scheduled_arrival_time', $month)
                                    ->where('airline_id', $airline->id)
                                    ->where('status', 'Active')
                                    ->whereNotNull('airline_id')
                                    ->whereNull('deleted_at')
                                    ->count();
                                $monthlyCounts['flights_' . $year . '_' . $month] = $monthlyCount;
                            }
                
                            $count = array_sum($monthlyCounts); // Sum up monthly counts to get the yearly count
                            $yearlyCounts[$yearKey] = $count;
                            $flights_count += $count;
                
                            // Include monthly counts in the data
                            $yearlyCounts = array_merge($yearlyCounts, $monthlyCounts);
                        }
                
                        if ($flights_count == 0) {
                            return null;
                        }
                
                        $data = array_merge([
                            'id' => $airline->id,
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline_name . '</a>',
                            'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => $flights_count,
                        ], $yearlyCounts);
                
                        return $data;
                    })->filter(function ($item) {
                        return $item && $item['flights_count'] > 0;
                    })->sortByDesc('flights_count')->values();
                
                    return response()->json([
                        'data' => $yearlyData,
                    ]);
                }
                
                if ($request->get('period') === 'monthly' && $request->has('month') && $request->has('year')) {
                    $selectedMonths = $request->get('month');
                    $selectedYears = $request->get('year');

                    $airlines = $query->get();
                    $monthlyData = $airlines->map(function ($airline) use ($selectedMonths, $selectedYears) {
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;
                        $data = [
                            'id' => $airline->id,
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline_name . '</a>',
                            'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => 0,
                        ];

                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $monthKey = 'flights_' . $month . '_' . $year;

                                $count = \DB::table('flights')
                                    ->where('airline_id', $airline->id)
                                    ->whereDate('scheduled_arrival_time', $year . '-' . $month . '-01')
                                    ->whereDate('scheduled_departure_time', $year . '-' . $month . '-01')
                                    ->where('status', 'Active')
                                    ->whereNotNull('airline_id')
                                    ->whereNull('deleted_at')
                                    ->count();

                                $data[$monthKey] = $count;
                                $data['flights_count'] += $count; // Add monthly count to Total Flights
                            }
                        }

                        return $data;
                    })->filter(function ($data) {
                        return $data['flights_count'] > 0; // Filter out airlines with zero flights
                    });

                    return response()->json([
                        'data' => $monthlyData->values(), // Ensure the filtered collection is re-indexed
                    ]);
                }
                // from and two date show
                if (!$groupByAirport && $request->has('date_from') && $request->has('date_to') && $request->get('period') === 'yearly') {
                    // Independent From and To filter logic
                    $dateFrom = Carbon::parse($request->get('date_from'))->startOfDay(); // Start of day
                    $dateTo = Carbon::parse($request->get('date_to'))->endOfDay(); // End of day

                    $airlines = $query->get();

                    $dateFilteredData = $airlines->map(function ($airline) use ($dateFrom, $dateTo) {
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        $data = [
                            'id' => $airline->id,
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline_name . '</a>',
                            'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => 0,
                        ];

                        foreach (range($dateFrom->year, $dateTo->year) as $year) {
                            $yearKey = 'flights_' . $year;

                            // Query to match the SQL conditions
                            $count = $airline->flights()
                                ->where('status', 'Active')
                                ->whereNotNull('airline_id')
                                ->whereNull('deleted_at')
                                ->where('airline_id', $airline->id)
                                ->whereBetween('scheduled_arrival_time', [$dateFrom, $dateTo])
                                ->whereBetween('scheduled_departure_time', [$dateFrom, $dateTo])
                                ->count();

                            $data[$yearKey] = $count;
                            $data['flights_count'] += $count;
                        }

                        if ($data['flights_count'] > 0) {
                            $data['flights_count'] = (int) $data['flights_' . date('Y')];
                            return $data;
                        }

                    })->filter()->sortByDesc('flights_count')->values();


                    return response()->json([
                        'data' => $dateFilteredData,
                    ]);
                }


                if ($groupByAirport && $request->has('date_from') && $request->has('date_to') && $request->get('period') === 'yearly') {

                    $dateFroms = ($request->get('date_from'));
                    $dateTos = ($request->get('date_to'));

                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));
                    $selectedYears = range($dateFrom->year, $dateTo->year);

                    $airlines = $query->get();
                    $monthlyData = [];
                    $grandTotal = array_fill_keys($selectedYears, 0);
                    $airportGrandTotals = [];
                    foreach ($airlines as $airline) {
                        $totalFlightCount = array_fill_keys($selectedYears, 0); // Initialize total flights per year for the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                            ->pluck('airport_id');

                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $airportIds)->get();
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
                                'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                                'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                                'airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                'flights_count' => 0,
                            ];

                            foreach ($selectedYears as $year) {
                                $monthKey = 'flights_' . $year;
                                $count = \DB::table('flights')
                                    ->whereIn('airline_id', [$airline->id])
                                    // ->whereYear('scheduled_arrival_time', $year)
                                    // ->whereYear('scheduled_departure_time', $year)
                                    ->whereDate('scheduled_arrival_time', '>=', $dateFroms)
                                    ->whereDate('scheduled_departure_time', '<=', $dateTos)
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
                                    $airportRow[$monthKey] = $count;
                                    $airportRow['flights_count'] += $count;
                                    $totalFlightCount[$year] += $count;  // Add to airline total for the year
                                    $grandTotal[$year] += $count;  // Add to grand total for the year

                                    // Update the airport's grand total for the year
                                    if (!isset($airportGrandTotals[$airport->id])) {
                                        $airportGrandTotals[$airport->id] = array_fill_keys($selectedYears, 0);
                                    }
                                    $airportGrandTotals[$airport->id][$year] += $count;  // Add to airport's grand total for the year
                                } else {
                                    $airportRow[$monthKey] = 0; // Ensure column exists even if count is 0
                                }
                            }

                            if ($airportRow['flights_count'] > 0) {
                                $monthlyData[] = $airportRow;
                                $isFirstAirport = false; // Subsequent rows won't have the logo
                            }
                        }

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

                            // Initialize total for each year to 0
                            foreach ($selectedYears as $year) {
                                $monthKey = 'flights_' . $year;
                                $airlineTotalRow[$monthKey] = 0;
                            }
                            foreach ($airports as $airport) {
                                foreach ($selectedYears as $year) {
                                    $monthKey = 'flights_' . $year;

                                    $count = \DB::table('flights')
                                        ->whereIn('airline_id', [$airline->id])
                                        // ->whereYear('scheduled_arrival_time', $year)
                                        // ->whereYear('scheduled_departure_time', $year)
                                        ->where('scheduled_arrival_time', '>=', $dateFrom)
                                        ->whereDate('scheduled_departure_time', '<=', $dateTo)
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
                                        // Add to the total count for the year
                                        $airlineTotalRow[$monthKey] += $count;
                                    }
                                }
                            }

                            // Format the totals with strong tags
                            foreach ($selectedYears as $year) {
                                $monthKey = 'flights_' . $year;
                                $airlineTotalRow[$monthKey] = '<strong>' . $airlineTotalRow[$monthKey] . '</strong>';
                            }

                            $monthlyData[] = $airlineTotalRow; // Add the total row for the airline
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

                    // Add the total for each year in the grand total row
                    foreach ($selectedYears as $year) {
                        $monthKey = 'flights_' . $year;
                        $grandTotalRow[$monthKey] = '<strong>' . $grandTotal[$year] . '</strong>';
                    }

                    $monthlyData[] = $grandTotalRow; // Add the grand total row to the data

                    return response()->json([
                        'data' => $monthlyData,
                    ]);

                }




                if (!$groupByAirport && $request->has('date_from') && $request->has('date_to') && $request->get('period') === 'quarterly') {

                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));

                    // Generate an array of years between dateFrom and dateTo
                    $selectedYears = range($dateFrom->year, $dateTo->year);
                    // dd($selectedYears);
                    $airlines = $query->get();
                    $quarterlyData = $airlines->map(function ($airline) use ($selectedYears) {
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        $data = [
                            'id' => $airline->id,
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline_name . '</a>',
                            'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => 0,
                        ];

                        foreach ($selectedYears as $year) {
                            $yearlyTotal = 0;
                            for ($quarter = 1; $quarter <= 4; $quarter++) {
                                $startMonth = ($quarter - 1) * 3 + 1;
                                $endMonth = $startMonth + 2;

                                $quarterKey = 'flights_Q' . $quarter . '_' . $year;
                                $count = $airline->flights()
                                    ->whereYear('departure_date', $year)
                                    ->whereMonth('departure_date', '>=', $startMonth)
                                    ->whereMonth('departure_date', '<=', $endMonth)
                                    ->count();

                                $data[$quarterKey] = $count;
                                $yearlyTotal += $count;
                            }

                            $data['flights_count'] = $yearlyTotal;
                        }

                        return $data;
                    });

                    return response()->json([
                        'data' => $quarterlyData,
                    ]);
                }

                if ($groupByAirport && $request->has('date_from') && $request->has('date_to') && $request->get('period') === 'quarterly') {

                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));

                    $selectedYears = range($dateFrom->year, $dateTo->year);

                    $selectedMonths = $request->get('month');
                    // $selectedYears = $request->get('year');
                    $airlines = $query->get();
                    $monthlyData = [];

                    foreach ($airlines as $airline) {
                        // First row: only airline logo
                        $airlineRow = [
                            'id' => $airline->id,
                            'name' => '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />',
                            'airport_name' => '', // Empty
                            'airports' => '', // Empty
                            'flights_count' => '', // Empty for the first row
                        ];

                        // Add empty columns for each selected month/year
                        foreach ($selectedYears as $year) {
                            for ($quarter = 1; $quarter <= 4; $quarter++) {
                                $startMonth = ($quarter - 1) * 3 + 1;
                                $endMonth = $startMonth + 2;
                                $quarterKey = 'flights_Q' . $quarter . '_' . $year;
                                $airlineRow[$quarterKey] = ''; // Empty cells for the first row
                            }
                        }

                        $monthlyData[] = $airlineRow; // Add the airline header row
                        // Calculate totals for the airline and prepare the last row
                        $airlineTotalRow = [
                            'id' => '',
                            'name' => '', // Empty
                            'airport_name' => '<strong>Total</strong>',
                            'airports' => '', // Empty
                            'flights_count' => 0, // Total flights for this airline
                        ];

                        foreach ($selectedYears as $year) {
                            for ($quarter = 1; $quarter <= 4; $quarter++) {
                                $startMonth = ($quarter - 1) * 3 + 1;
                                $endMonth = $startMonth + 2;
                                $quarterKey = 'flights_Q' . $quarter . '_' . $year;
                                $airlineTotalRow[$quarterKey] = 0; // Initialize totals for each month
                            }
                        }
                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $query->whereHas('flights', function ($q) use ($request) {
                                $q->whereIn('departure_airport_id', $request->get('airport'));
                            });
                        }

                        // Add rows for each airport under the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                            ->pluck('airport_id');
                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $airportIds)->get();

                        }

                        foreach ($airports as $airport) {
                            $airportRow = [
                                'id' => $airport->id,
                                'name' => '',
                                'airport_name' => $airport->name,
                                'airports' => '<span class="bgLightYellow text-center">' . $airport->iata_code . '</span>',
                                'flights_count' => 0,
                            ];

                            foreach ($selectedYears as $year) {
                                $yearlyTotal = 0;
                                for ($quarter = 1; $quarter <= 4; $quarter++) {
                                    $startMonth = ($quarter - 1) * 3 + 1;
                                    $endMonth = $startMonth + 2;

                                    $quarterKey = 'flights_Q' . $quarter . '_' . $year;

                                    // Count flights for this airport
                                    $count = $airline->flights()
                                        ->where(function ($query) use ($airport) {
                                            $query->where('departure_airport_id', $airport->id)
                                                ->orWhere('arrival_airport_id', $airport->id);
                                        })
                                        ->whereYear('departure_date', $year)
                                        ->whereMonth('departure_date', '>=', $startMonth)
                                        ->whereMonth('departure_date', '<=', $endMonth)

                                        ->count();

                                    $airportRow[$quarterKey] = $count;
                                    $airportRow['flights_count'] += $count; // Add to the airport's total
                                    $airlineTotalRow[$quarterKey] += $count; // Add to the airline's monthly total
                                }
                            }

                            $airlineTotalRow['flights_count'] += $airportRow['flights_count']; // Add airport's total to airline's total
                            $monthlyData[] = $airportRow;
                        }


                        $airlineTotalRow['name'] = '<strong>' . $airlineTotalRow['name'] . '</strong>';
                        $airlineTotalRow['airport_name'] = '<strong>' . $airlineTotalRow['airport_name'] . '</strong>';
                        $airlineTotalRow['flights_count'] = '<strong>' . $airlineTotalRow['flights_count'] . '</strong>';

                        $monthlyData[] = $airlineTotalRow; // Add the airline total row

                    }

                    return response()->json([
                        'data' => $monthlyData,
                    ]);
                }

                // from and to monthly data show
                if (!$groupByAirport && $request->has('date_from') && $request->has('date_to') && $request->get('period') === 'monthly') {

                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));

                    $selectedMonths = range($dateFrom->month, $dateTo->month);

                    $selectedYears = range($dateFrom->year, $dateTo->year);

                    $airlines = $query->get();
                    $monthlyData = $airlines->map(function ($airline) use ($selectedMonths, $selectedYears) {

                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        $data = [
                            'id' => $airline->id,
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline_name . '</a>',
                            'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => 0,
                        ];

                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $monthKey = 'flights_' . $month . '_' . $year;

                                $count = \DB::table('flights')
                                    ->where('airline_id', $airline->id)
                                    
                                    ->whereYear('scheduled_arrival_time', $year . '-' . $month . '-01')
                                    ->whereYear('scheduled_departure_time', $year . '-' . $month . '-01')
                                    ->where('status', 'Active')
                                    ->whereNotNull('airline_id')
                                    ->whereNull('deleted_at')
                                    ->count();

                                $data[$monthKey] = $count;
                                $data['flights_count'] += $count; // Add monthly count to Total Flights
                            }
                        }

                        return $data;
                    })->filter(function ($data) {
                        return $data['flights_count'] > 0; // Only include airlines with a flights_count greater than 0
                    });

                    return response()->json([
                        'data' => $monthlyData->values(), // Ensure the filtered collection is re-indexed
                    ]);
                }

             
                if ($groupByAirport && $request->get('period') === 'monthly' && $request->has('date_from') && $request->has('date_to')) {
                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));
                
                    $selectedMonths = [];
                    $currentDate = $dateFrom->copy();
                    while ($currentDate <= $dateTo) {
                        $selectedMonths[] = $currentDate->month;
                        $currentDate->addMonth();
                    }
                
                    $selectedYears = range($dateFrom->year, $dateTo->year);
                
                    $airlines = $query->get();
                    $monthlyData = [];
                    $grandTotal = array_fill_keys($selectedYears, array_fill_keys($selectedMonths, 0)); // Initialize grand total for each year and month
                
                    foreach ($airlines as $airline) {
                        $totalFlightCount = array_fill_keys($selectedYears, array_fill_keys($selectedMonths, 0)); // Initialize total flights per year and month for the airline
                
                        // Fetch airports related to the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)->pluck('airport_id');
                
                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $airportIds)->get();
                        }
                
                        $isFirstAirport = true;
                        foreach ($airports as $airport) {
                            $airportRow = [
                                'id' => $airport->id,
                                'name' => $isFirstAirport ? '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />' : '',
                                'airport_name' => $airport->name,
                                'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline->iata . '</a>',
                                'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline->icao . '</a>',
                                'airports' => '<span class="bold text-center"><strong>' . $airport->iata_code . '</strong></span>',
                                'flights_count' => 0,
                            ];
                
                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $monthKey = 'flights_' . $month . '_' . $year;
                
                                    $count = \DB::table('flights')
                                        ->where('airline_id', $airline->id)
                                        ->whereYear('scheduled_arrival_time', $year)
                                        ->whereMonth('scheduled_arrival_time', $month)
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
                
                                    $airportRow[$monthKey] = $count;
                                    $airportRow['flights_count'] += $count;
                                    $totalFlightCount[$year][$month] += $count;
                                    $grandTotal[$year][$month] += $count;
                                }
                            }
                
                            if ($airportRow['flights_count'] > 0) {
                                $monthlyData[] = $airportRow;
                                $isFirstAirport = false;
                            }
                        }
                
                        if (array_sum(array_map('array_sum', $totalFlightCount)) > 0) {
                            $airlineTotalRow = [
                                'id' => '',
                                'name' => '',
                                'airport_name' => '',
                                'airports' => '<strong>Total</strong>',
                                'iata' => '',
                                'icao' => '',
                                'flights_count' => '<strong>' . array_sum(array_map('array_sum', $totalFlightCount)) . '</strong>',
                            ];
                
                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $monthKey = 'flights_' . $month . '_' . $year;
                                    $airlineTotalRow[$monthKey] = '<strong>' . $totalFlightCount[$year][$month] . '</strong>';
                                }
                            }
                
                            $monthlyData[] = $airlineTotalRow;
                        }
                    }
                
                    $grandTotalRow = [
                        'id' => '',
                        'name' => '',
                        'airport_name' => '',
                        'airports' => '<strong>Grand Total</strong>',
                        'iata' => '',
                        'icao' => '',
                        'flights_count' => '<strong>' . array_sum(array_map('array_sum', $grandTotal)) . '</strong>',
                    ];
                
                    foreach ($selectedYears as $year) {
                        foreach ($selectedMonths as $month) {
                            $monthKey = 'flights_' . $month . '_' . $year;
                            $grandTotalRow[$monthKey] = '<strong>' . $grandTotal[$year][$month] . '</strong>';
                        }
                    }
                
                    $monthlyData[] = $grandTotalRow;
                
                    return response()->json([
                        'data' => $monthlyData,
                    ]);
                }
                

                if (!$groupByAirport && $request->get('period') === 'weekly' && $request->has('date_from') && $request->has('date_to')) {


                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));

                    $selectedMonths = range($dateFrom->month, $dateTo->month);

                    $selectedYears = range($dateFrom->year, $dateTo->year);
                    // dd($selectedMonths,$selectedYears);
                    $airlines = Airline::withCount('flights')->get();

                    $columns = [];

                    $weeklyData = $airlines->map(function ($airline) use ($selectedMonths, $selectedYears, &$columns): array {

                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        $data = [
                            'id' => $airline->id,
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline_name . '</a>',
                            'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => 0,
                        ];

                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                $firstDayOfMonth = Carbon::create($year, $month, 1);
                                $weeksInMonth = ceil(($daysInMonth + $firstDayOfMonth->dayOfWeek) / 7);

                                for ($week = 1; $week <= $weeksInMonth; $week++) {
                                    $startOfWeek = $firstDayOfMonth->copy()->addWeeks($week - 1)->startOfWeek();
                                    $endOfWeek = $startOfWeek->copy()->endOfWeek();

                                    $startOfWeek = max($startOfWeek, Carbon::create($year, $month, 1));
                                    $endOfWeek = min($endOfWeek, Carbon::create($year, $month, $daysInMonth));

                                    $key = "week_{$month}_{$week}_{$year}";
                                    $columns[] = $key;

                                    $weeklyCount = $airline->flights()
                                        ->whereBetween('departure_date', [$startOfWeek, $endOfWeek])
                                        ->count();

                                    $data[$key] = $weeklyCount;
                                    $data['flights_count'] += $weeklyCount;
                                }
                            }
                        }

                        return $data;
                    });


                    return response()->json([
                        'data' => $weeklyData,
                        'all_columns' => $columns
                    ]);
                }

                if ($groupByAirport && $request->get('period') === 'weekly' && $request->has('date_from') && $request->has('date_to')) {

                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));

                    $selectedMonths = range($dateFrom->month, $dateTo->month);

                    $selectedYears = range($dateFrom->year, $dateTo->year);
                    $airlines = $query->get();
                    $monthlyData = [];
                    $columns = [];

                    foreach ($airlines as $airline) {

                        $airlineRow = [
                            'id' => $airline->id,
                            'name' => '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />',
                            'airport_name' => '', // Empty
                            'airports' => '', // Empty
                            'flights_count' => '', // Empty
                        ];

                        // Add columns dynamically for each week
                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                $firstDayOfMonth = Carbon::create($year, $month, 1);
                                $weeksInMonth = ceil(($daysInMonth + $firstDayOfMonth->dayOfWeek) / 7);

                                for ($week = 1; $week <= $weeksInMonth; $week++) {
                                    $key = "week_{$month}_{$week}_{$year}";
                                    if (!in_array($key, $columns)) {
                                        $columns[] = $key; // Add column if not already in the list
                                    }
                                    $airlineRow[$key] = ''; // Set empty value for the first row
                                }
                            }
                        }

                        $monthlyData[] = $airlineRow; // Add the airline header row


                        $airlineTotalRow = [
                            'id' => '',
                            'name' => '', // Empty
                            'airport_name' => '<strong>Total</strong>',
                            'airports' => '', // Empty
                            'flights_count' => 0, // Total flights for this airline
                        ];

                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                $firstDayOfMonth = Carbon::create($year, $month, 1);
                                $weeksInMonth = ceil(($daysInMonth + $firstDayOfMonth->dayOfWeek) / 7);

                                for ($week = 1; $week <= $weeksInMonth; $week++) {
                                    $key = "week_{$month}_{$week}_{$year}";
                                    if (!in_array($key, $columns)) {
                                        $columns[] = $key;
                                    }
                                    $airlineTotalRow[$key] = 0; // Initialize totals for each month
                                }
                            }
                        }

                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $query->whereHas('flights', function ($q) use ($request) {
                                $q->whereIn('departure_airport_id', $request->get('airport'));
                            });
                        }

                        // Add rows for each airport under the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                            ->pluck('airport_id');
                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $airportIds)->get();
                        }

                        foreach ($airports as $airport) {
                            $airportRow = [
                                'id' => $airport->id,
                                'name' => '',
                                'airport_name' => $airport->name,
                                'airports' => '<span class="bgLightYellow text-center">' . $airport->iata_code . '</span>',
                                'flights_count' => 0,
                            ];

                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                    $firstDayOfMonth = Carbon::create($year, $month, 1);
                                    $weeksInMonth = ceil(($daysInMonth + $firstDayOfMonth->dayOfWeek) / 7);

                                    for ($week = 1; $week <= $weeksInMonth; $week++) {
                                        $startOfWeek = $firstDayOfMonth->copy()->addWeeks($week - 1)->startOfWeek();
                                        $endOfWeek = $startOfWeek->copy()->endOfWeek();

                                        $startOfWeek = max($startOfWeek, Carbon::create($year, $month, 1));
                                        $endOfWeek = min($endOfWeek, Carbon::create($year, $month, $daysInMonth));

                                        $key = "week_{$month}_{$week}_{$year}";
                                        if (!in_array($key, $columns)) {
                                            $columns[] = $key;
                                        }

                                        // Count flights for the airport in the given week
                                        // $count = $airline->flights()
                                        //     ->where(function ($query) use ($airport) {
                                        //         $query->where('departure_airport_id', $airport->id)
                                        //             ->orWhere('arrival_airport_id', $airport->id);
                                        //     })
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
                                            ->whereBetween('departure_date', [$startOfWeek, $endOfWeek])
                                            ->count();

                                        $airportRow[$key] = $count;
                                        $airportRow['flights_count'] += $count; // Add to the airport's total
                                        $airlineTotalRow[$key] += $count; // Add to the airline's total
                                    }
                                }
                            }

                            $airlineTotalRow['flights_count'] += $airportRow['flights_count']; // Add airport's total to airline's total
                            $monthlyData[] = $airportRow;
                        }

                        $airlineTotalRow['name'] = '<strong>' . $airlineTotalRow['name'] . '</strong>';
                        $airlineTotalRow['airport_name'] = '<strong>' . $airlineTotalRow['airport_name'] . '</strong>';
                        $airlineTotalRow['flights_count'] = '<strong>' . $airlineTotalRow['flights_count'] . '</strong>';

                        $monthlyData[] = $airlineTotalRow; // Add the airline total row
                    }

                    return response()->json([
                        'data' => $monthlyData,
                        'all_columns' => $columns
                    ]);
                }


                if (!$groupByAirport && $request->get('period') === 'weekdays' && $request->has('date_from') && $request->has('date_to')) {
                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));

                    $selectedMonths = range($dateFrom->month, $dateTo->month);

                    $selectedYears = range($dateFrom->year, $dateTo->year);
                    //
                    $airlines = $query->get();

                    $weekdaysData = $airlines->map(function ($airline) use ($selectedYears, $selectedMonths) {
                        $airline_name = $airline->name;
                        $icao = $airline->icao;
                        $iata = $airline->iata;

                        $data = [
                            'id' => $airline->id,
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline_name . '</a>',
                            'icao' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $icao . '</a>',
                            'iata' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $iata . '</a>',
                            'flights_count' => 0, // Initialize total flight count
                        ];

                        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        foreach ($weekdays as $weekday) {
                            $data[$weekday] = 0; // Initialize flight count for each weekday
                        }

                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                foreach (range(1, $daysInMonth) as $day) {
                                    $date = Carbon::create($year, $month, $day);
                                    $dayOfWeek = $date->format('l'); // Get weekday name (e.g., Monday)

                                    $count = $airline->flights()
                                        ->whereDate('departure_date', $date->toDateString())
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
                if ($groupByAirport && $request->get('period') === 'weekdays' && $request->has('date_from') && $request->has('date_to')) {
                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));

                    $selectedMonths = range($dateFrom->month, $dateTo->month);

                    $selectedYears = range($dateFrom->year, $dateTo->year);
                    $airlines = $query->get();
                    $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    $monthlyData = [];

                    foreach ($airlines as $airline) {
                        // Airline Header Row
                        $airlineRow = [
                            'id' => $airline->id,
                            'name' => '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />',
                            'airport_name' => '', // Empty
                            'airports' => '', // Empty
                            'flights_count' => '', // Empty
                        ];

                        foreach ($weekdays as $weekday) {
                            $airlineRow[$weekday] = ''; // Empty weekday columns
                        }
                        $monthlyData[] = $airlineRow; // Add airline header

                        // Initialize airline total row
                        $airlineTotalRow = [
                            'id' => '',
                            'name' => '', // Empty
                            'airport_name' => '<strong>Total</strong>',
                            'airports' => '', // Empty
                            'flights_count' => 0,
                        ];

                        foreach ($weekdays as $weekday) {
                            $airlineTotalRow[$weekday] = 0; // Initialize totals for weekdays
                        }

                        // Fetch airports for the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)->pluck('airport_id');
                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $airportIds)->get();
                        }

                        // Process each airport under the airline
                        foreach ($airports as $airport) {
                            $airportRow = [
                                'id' => $airport->id,
                                'name' => '', // Empty
                                'airport_name' => $airport->name,
                                'airports' => '<span class="bgLightYellow text-center">' . $airport->iata_code . '</span>',
                                'flights_count' => 0,
                            ];

                            foreach ($weekdays as $weekday) {
                                $airportRow[$weekday] = 0; // Initialize weekday counts
                            }

                            // Calculate flight counts for each weekday
                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                    foreach (range(1, $daysInMonth) as $day) {
                                        $date = Carbon::create($year, $month, $day);
                                        $dayOfWeek = $date->format('l'); // Get weekday name (e.g., Monday)

                                        // $count = $airline->flights()
                                        //     ->where(function ($query) use ($airport) {
                                        //         $query->where('departure_airport_id', $airport->id)
                                        //             ->orWhere('arrival_airport_id', $airport->id);
                                        //     })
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
                                            ->whereDate('departure_date', $date->toDateString())
                                            ->count();

                                        $airportRow[$dayOfWeek] += $count;
                                        $airportRow['flights_count'] += $count; // Total for this airport
                                        $airlineTotalRow[$dayOfWeek] += $count; // Total for this airline
                                    }
                                }
                            }

                            $airlineTotalRow['flights_count'] += $airportRow['flights_count']; // Add airport's total to airline total
                            $monthlyData[] = $airportRow; // Add airport row under the airline
                        }

                        // Format and add airline total row
                        $airlineTotalRow['name'] = '<strong>' . $airlineTotalRow['name'] . '</strong>';
                        $airlineTotalRow['airport_name'] = '<strong>' . $airlineTotalRow['airport_name'] . '</strong>';
                        $airlineTotalRow['flights_count'] = '<strong>' . $airlineTotalRow['flights_count'] . '</strong>';
                        foreach ($weekdays as $weekday) {
                            $airlineTotalRow[$weekday] = '<strong>' . $airlineTotalRow[$weekday] . '</strong>';
                        }
                        $monthlyData[] = $airlineTotalRow; // Add total row
                    }

                    return response()->json([
                        'data' => $monthlyData,
                    ]);
                }


                if (!$groupByAirport && $request->get('period') === 'daily' && $request->has('date_from') && $request->has('date_to')) {
                    // $selectedMonths = $request->get('month'); // Array of selected months
                    // $selectedYears = $request->get('year');  // Array of selected years

                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));

                    $selectedMonths = range($dateFrom->month, $dateTo->month);

                    $selectedYears = range($dateFrom->year, $dateTo->year);

                    $airlines = $query->get(); // Retrieve all airlines matching query

                    $dailyData = $airlines->map(function ($airline) use ($selectedYears, $selectedMonths) {
                        $airlineData = [
                            'id' => $airline->id,
                            'name' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . e($airline->name) . '</a>',
                            'icao' => e($airline->icao),
                            'iata' => e($airline->iata),
                            'flights_count' => 0,
                        ];

                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                foreach (range(1, $daysInMonth) as $day) {
                                    $date = Carbon::create($year, $month, $day);
                                    $columnKey = $date->format('Y_m_d'); // e.g., 2024_01_01

                                    $flightCount = $airline->flights()
                                        ->whereDate('departure_date', $date->toDateString())
                                        ->count();

                                    $airlineData[$columnKey] = $flightCount; // Assign count to the date column
                                    $airlineData['flights_count'] += $flightCount; // Increment total flights
                                }
                            }
                        }

                        return $airlineData; // Return data for this airline
                    });

                    return response()->json([
                        'data' => $dailyData, // Send daily data to the front-end
                    ]);
                }

                if ($groupByAirport && $request->get('period') === 'daily' && $request->has('date_from') && $request->has('date_to')) {
                    $dateFrom = Carbon::parse($request->get('date_from'));
                    $dateTo = Carbon::parse($request->get('date_to'));

                    $selectedMonths = range($dateFrom->month, $dateTo->month);
                    $selectedYears = range($dateFrom->year, $dateTo->year);
                    // $selectedMonths = $request->get('month');
                    // $selectedYears = $request->get('year');
                    $airlines = $query->get();
                    $monthlyData = [];
                    $columns = [];

                    foreach ($airlines as $airline) {

                        $airlineRow = [
                            'id' => $airline->id,
                            'name' => '<img src="/storage/airline_img/' . $airline->picture . '" class="mh-35px mw-80px" />',
                            'airport_name' => '', // Empty
                            'airports' => '', // Empty
                            'flights_count' => '', // Empty
                        ];

                        // Add columns dynamically for each week
                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                foreach (range(1, $daysInMonth) as $day) {
                                    $date = Carbon::create($year, $month, $day);
                                    $columnKey = $date->format('Y_m_d'); // e.g., 2024_01_01
                                    $airlineRow[$daysInMonth] = ''; // Set empty value for the first row
                                }
                            }
                        }

                        $monthlyData[] = $airlineRow; // Add the airline header row


                        $airlineTotalRow = [
                            'id' => '',
                            'name' => '', // Empty
                            'airport_name' => '<strong>Total</strong>',
                            'airports' => '', // Empty
                            'flights_count' => 0, // Total flights for this airline
                        ];

                        foreach ($selectedYears as $year) {
                            foreach ($selectedMonths as $month) {
                                $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                foreach (range(1, $daysInMonth) as $day) {
                                    $date = Carbon::create($year, $month, $day);
                                    $columnKey = $date->format('Y_m_d'); // e.g., 2024_01_01

                                    $airlineTotalRow[$columnKey] = 0; // Initialize totals for each month
                                }
                            }
                        }

                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $query->whereHas('flights', function ($q) use ($request) {
                                $q->whereIn('departure_airport_id', $request->get('airport'));
                            });
                        }

                        // Add rows for each airport under the airline
                        $airportIds = ClientAirportAirlineMapping::where('airline_id', $airline->id)
                            ->pluck('airport_id');
                        if ($request->has('airport') && !empty($request->get('airport'))) {
                            $airports = Airport::whereIn('id', $request->get('airport'))->get();
                        } else {
                            $airports = Airport::whereIn('id', $airportIds)->get();
                        }

                        foreach ($airports as $airport) {
                            $airportRow = [
                                'id' => $airport->id,
                                'name' => '',
                                'airport_name' => $airport->name,
                                'airports' => '<span class="bgLightYellow text-center">' . $airport->iata_code . '</span>',
                                'flights_count' => 0,
                            ];

                            foreach ($selectedYears as $year) {
                                foreach ($selectedMonths as $month) {
                                    $daysInMonth = Carbon::create($year, $month)->daysInMonth;

                                    foreach (range(1, $daysInMonth) as $day) {
                                        $date = Carbon::create($year, $month, $day);
                                        $columnKey = $date->format('Y_m_d'); // e.g., 2024_01_01

                                        // Count flights for the airport in the given week
                                        // $count = $airline->flights()
                                        //     ->where(function ($query) use ($airport) {
                                        //         $query->where('departure_airport_id', $airport->id)
                                        //               ->orWhere('arrival_airport_id', $airport->id);
                                        //     })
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
                                            ->whereDate('departure_date', $date->toDateString())
                                            ->count();

                                        $airportRow[$columnKey] = $count;
                                        $airportRow['flights_count'] += $count; // Add to the airport's total
                                        $airlineTotalRow[$columnKey] += $count; // Add to the airline's total
                                    }
                                }
                            }

                            $airlineTotalRow['flights_count'] += $airportRow['flights_count']; // Add airport's total to airline's total
                            $monthlyData[] = $airportRow;
                        }

                        $airlineTotalRow['name'] = '<strong>' . $airlineTotalRow['name'] . '</strong>';
                        $airlineTotalRow['airport_name'] = '<strong>' . $airlineTotalRow['airport_name'] . '</strong>';
                        $airlineTotalRow['flights_count'] = '<strong>' . $airlineTotalRow['flights_count'] . '</strong>';

                        $monthlyData[] = $airlineTotalRow; // Add the airline total row
                    }

                    return response()->json([
                        'data' => $monthlyData,
                        'all_columns' => $columns
                    ]);
                }


            }



            $query = Airline::with('country')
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
                    return '<td data-sort="' . $row->name . '">
                    <div class="btn-group btn-group-sm" role="group">
                        <a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'edit']) . '">
                            <img src="' . $image_path . '" alt="' . $row->name . '" style="max-width: 80px; max-height: 35px;"/>
                        </a>
                    </div>
                </td>';
                })

                ->editColumn('icao', function ($row) {
                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->icao ?: '--') . '</a>';
                })
                ->editColumn('iata', function ($row) {

                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->iata ?: '--') . '</a>';
                })
                ->editColumn('iata_form', function ($row) {
                    return $row->iata_form ?? '--';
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
                // ->addColumn('actions', function ($row) {

                //     $actions = '
                //     <div class="btn-group btn-group-sm" role="group">
                //     <a tabindex="0" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'edit']) . '" class="editBtn rounded-start text-white" style=" padding:1px 5px">Edit</a>
                //     <a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'view']) . '" class="greenBtn" style=" padding:1px 4px">View</a>
                //     <a target="_blank" href="javascript:void(0);" data-id="' . $row->id . '" class="deleteBtn rounded-end" id="AirlineDelete" style=" padding:1px 4px;color:white;">Delete</a>
                //       </div>';
                //     return $actions;
                // })
                ->addColumn('actions', function ($row) {
                    $actions = '<div class="btn-group btn-group-sm" role="group">';

                    // Check if the user has permission to edit
                    if (auth()->user()->can('Airline Operator Edit')) {
                        $actions .= '<a target="_blank" tabindex="0" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'edit']) . '" class="editBtn w-45px h-25px rounded-start text-white" style=" padding:1px 5px;line-height:2">Edit</a>';
                    }

                    if (auth()->user()->can('Airline Operator View')) {
                        $actions .= '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id, 'mode' => 'view']) . '" class="greenBtn w-45px h-25px" style=" padding:1px 4px;line-height:2">View</a>';
                    }


                    // Check if the user has permission to delete
                    if (auth()->user()->can('Airline Operator Delete')) {
                        $actions .= '<a target="_blank" href="javascript:void(0);" data-id="' . $row->id . '" class="deleteBtn w-45px h-25px rounded-end" id="AirlineDelete" style=" padding:1px 4px;line-height:2;color:white;">Delete</a>';
                    }

                    $actions .= '</div>';

                    return $actions;
                })

                ->rawColumns(['picture', 'name', 'actions', 'icao', 'iata'])
                ->make(true);
        }

        $airlines = Airline::orderBy('name', 'ASC')->get();
        $currentYear = date('Y');
        $years = range(2018, $currentYear);
        $airports = Airport::where('handling_airport', 1)->get();
        return view('pages.apps.airlines.index', compact('airlines', 'years', 'airports'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'icao' => 'required|string|max:4',
            'iata' => 'required|string|max:3',
        ]);

        Airline::create([
            'icao' => $request->icao,
            'iata' => $request->iata,
        ]);

        return redirect()->route('admin.airlines.index')->with('success', 'Airline successfully created.');
    }


    public function destroy($id)
    {
        $airline = Airline::where('id', $id)->first();
        if (!$airline) {
            return redirect()->back()->with('error', 'Airline not found!');
        }
        $airline->delete();
        return redirect()->back()->with('success', 'Airline successfully deleted.');
    }

    public function airline_handling_airports(Request $request)
    {
        if ($request->ajax()) {
            $instance = Airline::query()->orderBy('name', 'asc');

            // if ($request->has('filter_status')) {
            //     $instance->whereActive($request->get('filter_status'));
            // } else {
            //     $instance->whereActive('Y');
            // }

            $h_airports = Airport::with('airportTerminals')->select('id', 'iata_code')->where('handling_airport', 1)->orderBy('iata_code', 'ASC')->get();

            return DataTables::of($instance)
                ->addIndexColumn()

                ->addColumn('name', function ($row) {
                    $icao = !empty($row->icao) ? $row->icao : ' ';
                    $iata = !empty($row->iata) ? $row->iata : ' ';

                    $icao = '<div style="width:30px!important">' . $icao . '</div>|&nbsp;';
                    $iata = '<div style="width:20px!important">' . $iata . '</div>|&nbsp;';

                    $name = !empty($row->name) ? $row->name : '--';

                    $name = $icao . $iata . $name;

                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '" style="display: flex; align-items: center;">' . $name . '</a>';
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
                    $msg = "Airline handling airport added successfully.";
                } else {
                    $reply = 1;
                    $msg = "Airline handling airport remove successfully.";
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
                        $msg = "Terminal added successfully.";
                    }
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
                        $msg = "Terminal remove successfully.";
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


    public function list(Request $request, $id)
    {

        // dd('sa');
        if (\Auth::user()->can('Airline Create')) {

            $users = User::select('id', 'name')->get();
            $generalInfo = ContactGeneral::where('airline_id', $id)->get();
            $airlineId = Airline::where('id', $id)->first(['id', 'name']);
            $airlines = Airline::select('id', 'name', 'alias', 'iata', 'icao', 'callsign', 'country_id', 'picture', 'active')->get();
            $airline = Airline::where('id', $id)->first();
            $airline_code = Airline::select('iata', 'icao', 'callsign', 'iata_form')->where('id', $airline->id)->first();
            $airline_name = Airline::select('name')->where('id', $airline->id)->first();
            $countries = Country::select('id', 'name')->get();
            $airports = Airport::select('id', 'name', 'iata_code', 'icao_code', 'latitude', 'longitude')->get();
            $handling_airports = Airport::select('id', 'name', 'iata_code', 'icao_code', 'latitude', 'longitude')->where('handling_airport', 1)->get();

            $airport1 = Airport::select('id', 'name', 'iata_code', 'icao_code')
                ->where('handling_airport', 1)
                ->get();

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
            //    dd($staffServiceedit_ids,$staffServiceedit->pluck('id')->toArray());                                                           
            $countryid = Airline::where('id', $airline->id)->value('country_id');
            $unique_airport_ids = $airports;
            $iata_code = Airport::select('iata_code')->get();
            $services = Service::all();
            $airlineId = $airlineId->id;
            $flighttypes = Flighttype::all();
            $slaData = Sla::where('airline_id', $airlineId)->get();


            foreach ($slaData as $sla) {
                $airport = Airport::find($sla->airport_id);
                $sla->airport_iata_code = $airport ? $airport->iata_code : null;
            }

            $delayCodeGroups = DelayCodeGroup::all();
            $emailNotificationGroups = EmailNotificationGroup::all();
            $contact_airline = ContactGeneral::where('airline_id', $id)->get();
            $aircraft_types = \App\Models\Admin\AircraftType::where('airline_id', $id)->get();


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
            // dd(($employees));
            $staffapproservices = Service::select('name', 'id', 'abbr')->get();
            // $airportData = DB::table('airports')->pluck('icao_code', 'id');
            $airportData = DB::table('airports')->pluck('iata_code', 'id')->toArray();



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
                    'airportData' => $airportData,
                    'employees_airports' => $employees_airports,
                    'servicesGroupedByUser' => $servicesGroupedByUser,
                    'employees_staff' => $employees_staff,
                    'airline_id' => $id
                ]
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
        $delayCodeGroups = DelayCodeGroup::all();
        $emailNotificationGroups = EmailNotificationGroup::all();
        $contact_airline = ContactGeneral::where('airline_id', $id)->get();
        $aircraft_types = \App\Models\Admin\AircraftType::where('airline_id', $id)->get();

        $staffAirlineSlaIds = DB::table('staff_airline_slas')
            ->where('airline_id', $id)
            ->groupBy('staff_id')
            ->pluck('staff_id')
            ->toArray();

        $employees = Employee::with('user')
            ->whereIn('id', $staffAirlineSlaIds)
            ->distinct()
            ->get();
        // $employees_airports = DB::table('client_airport_airline_mapping as caam')
        // ->join('airports as a', 'caam.airport_id', '=', 'a.id')
        // ->join('users as u', 'u.airport_id', '=', 'a.id')
        // ->join('hrm_employees as e', 'e.user_id', '=', 'u.id')
        // ->leftJoin('staff_airline_slas as sas', function ($join) use ($airlineId) {
        //     $join->on('e.id', '=', 'sas.staff_id')
        //         ->where('sas.airline_id', '=', $airlineId);
        // })
        // ->select('e.id as employee_id', 'a.iata_code as airport_iata', DB::raw('CONCAT(e.first_name, " ", e.last_name) as employee_name'))
        // ->where('caam.airline_id', $airlineId)
        // ->whereNull('sas.staff_id')
        // ->get();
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
                'employees_airports' => $employees_airports
            ]
        );
    }

    public function disable_airline(Airline $airline)
    {
        $airline->active = "N";
        $airline->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Airline Disabled Successfully!',
        ]);
    }


    public function airline_info(Request $request)
    {

        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            $instance = Airline::query()
                ->with('airline')
                ->orderBy('picture', 'desc');

            if ($request->has('filter_status')) {
                $instance->whereActive($request->get('filter_status'));
            } else {
                $instance->whereActive('Y');
            }

            return DataTables::of($instance)
                ->addIndexColumn()

                ->addColumn('picture', function ($row) {
                    $image_path = ($row->picture) ? asset('storage/airline_img/' . $row->picture) : asset('storage/airline_img/no_logo.png');
                    return '<div class="btn-group btn-group-sm" role="group">
                        <a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '" ><img src="' . $image_path . '" alt="' . $row->name . '" style="    max-width: 80px;
                        max-height: 35px;"/></a>
                    </div>';
                })
                ->editColumn('name', function ($row) {
                    return '<a target="_blank"  href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->name ?: '--') . '</a>';
                })
                ->editColumn('icao', function ($row) {
                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->icao ?: '--') . '</a>';
                })
                ->editColumn('iata', function ($row) {
                    return '<a target="_blank"   href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->iata ?: '--') . '</a>';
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


    //    public function airline_service(Request $request)
    //    {
    //        addJavascriptFile('assets/js/custom/lodash.min.js');
    //        addJavascriptFile('assets/js/custom/crud.js');
    //
    //        if ($request->ajax()) {
    //            // Fetch airlines and services
    //            $instance = Airline::query()->orderBy('name', 'asc');
    //
    //            // Filter active airlines
    //            if ($request->has('filter_status')) {
    //                $instance->whereActive($request->get('filter_status'));
    //            } else {
    //                $instance->whereActive('Y');
    //            }
    //
    //            // Fetch services and airports
    //            $services = Service::all();
    //            $airports = Airport::where('handling_airport', 1)->get();
    //
    //            return DataTables::of($instance)
    //                ->addIndexColumn()
    //                ->addColumn('picture', function ($row) {
    //                    $image_path = ($row->picture) ? asset('storage/airline_img/' . $row->picture) : asset('storage/airline_img/no_logo.png');
    //                    return '<div class="btn-group btn-group-sm my-2" role="group">
    //                            <a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">
    //                                <img src="' . $image_path . '" alt="' . $row->name . '" style="max-width: 80px; max-height: 35px;"/>
    //                            </a>
    //                        </div>';
    //                })
    //                ->editColumn('name', function ($row) {
    //                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->name ?: '--') . '</a>';
    //                })
    //                ->editColumn('icao', function ($row) {
    //                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->icao ?: '--') . '</a>';
    //                })
    //                ->editColumn('iata', function ($row) {
    //                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->iata ?: '--') . '</a>';
    //                })
    //                ->addColumn('airport', function($row) use ($airports) {
    //                    // List the airports where this airline operates
    //                    return $airports->map(function($airport) use ($row) {
    //                        return $airport->icao_code . '|' . $airport->iata_code;
    //                    })->implode('<br>');
    //                })
    //                ->addColumn('sla', function ($row) use ($services) {
    //                    $slaData = [];
    //
    //                    // Assuming $row has a relationship named 'airlineSlas'
    //                    $airlineSlas = $row->airlineSlas;
    //
    //
    //                    // Loop through the $services array
    //                    foreach ($services as $service) {
    //                        // Check if the current service is assigned to the current row's airlineSlas
    //                        $serviceAssigned = $airlineSlas->contains('service_id', $service->id);
    //
    //                        // Determine whether the checkbox should be checked or not
    //                        $isChecked = $serviceAssigned ? 'checked' : '';
    //
    //                        // Build an array with HTML checkboxes, styled with inline CSS
    //                        // $checkboxStyle = 'width: 18px; height: 18px; border: 2px solid #3498db; border-radius: 4px; display: inline-block; position: relative;';
    //                        $checkedStyle = $serviceAssigned ? 'background-color: #3498db; border: 2px solid #3498db;' : '';
    //                        $disabledStyle = 'opacity: 0.6; cursor: not-allowed;';
    //
    //                        $slaData[] = '<div class="checkbox-container"><input class="disableInput" type="checkbox" ' . $isChecked . ' style="' . $checkedStyle . '" aria-disabled="true" disabled></div>';
    //                    }
    //
    //                    // Return the array of checkboxes for the 'sla' column
    //                    return $slaData;
    //                })
    //
    //                ->filterColumn('country', function ($query, $keyword) {
    //                    $query->whereHas("country", function ($q) use ($keyword) {
    //                        $q->where("name", $keyword);
    //                    });
    //                })
    //                ->rawColumns(['picture', 'name', 'icao', 'iata', 'airport', 'sla'])
    //                ->make(true);
    //        }
    //    }


    //    public function airline_service(Request $request)
    //    {
    //        addJavascriptFile('assets/js/custom/lodash.min.js');
    //        addJavascriptFile('assets/js/custom/crud.js');
    //
    //        if ($request->ajax()) {
    //            // Fetch airlines and services
    //            $instance = Airline::query()->orderBy('name', 'asc');
    //
    //            // Filter active airlines
    //            if ($request->has('filter_status')) {
    //                $instance->whereActive($request->get('filter_status'));
    //            } else {
    //                $instance->whereActive('Y');
    //            }
    //
    //            // Fetch services and airports
    //            $services = Service::all();
    //            $airports = Airport::where('handling_airport', 1)->get();
    //
    //            return DataTables::of($instance)
    //                ->addIndexColumn()
    //                ->addColumn('picture', function ($row) {
    //                    $image_path = ($row->picture) ? asset('storage/airline_img/' . $row->picture) : asset('storage/airline_img/no_logo.png');
    //                    return '<div class="btn-group btn-group-sm my-2" role="group">
    //                    <a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">
    //                        <img src="' . $image_path . '" alt="' . $row->name . '" style="max-width: 80px; max-height: 35px;"/>
    //                    </a>
    //                </div>';
    //                })
    //                ->editColumn('name', function ($row) {
    //                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->name ?: '--') . '</a>';
    //                })
    //                ->editColumn('icao', function ($row) {
    //                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->icao ?: '--') . '</a>';
    //                })
    //                ->editColumn('iata', function ($row) {
    //                    return '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->iata ?: '--') . '</a>';
    //                })
    //                ->addColumn('airport', function ($row) use ($airports) {
    //                    // List the airports where this airline operates
    //                    return $airports->map(function ($airport) use ($row) {
    //                        return $airport->icao_code . '|' . $airport->iata_code;
    //                    })->implode('<br>');
    //                })
    //
    //
    //                ->addColumn('sla', function ($row) use ($services, $airports) {
    //                    $slaData = [];
    //
    //                    // Assuming $row has a relationship named 'airlineSlas'
    //                    $airlineSlas = $row->airlineSlas;
    //
    //                    // Loop through each airport
    //                    foreach ($airports as $airport) {
    //
    //                        $slaData[] = "<div style='margin-bottom: 10px;'>
    //
    //                        <div style='display: flex; gap: 10px;'>";
    //
    //
    //                        foreach ($services as $service) {
    //                            // Check if the service is assigned to this airline at the current airport
    //                            $serviceAssigned = $airlineSlas->contains(function ($sla) use ($service, $airport, $row) {
    //                                return $sla->service_id == $service->id &&
    //                                    $sla->airport_id == $airport->id &&
    //                                    $sla->airline_id == $row->id;
    //                            });
    //
    //
    //                            // Determine whether the checkbox should be checked or not
    //                            $isChecked = $serviceAssigned ? 'checked' : '';
    //                            $checkedStyle = $serviceAssigned ? 'background-color: #3498db; border: 2px solid #3498db;' : '';
    //
    //                            // Build an array with HTML checkboxes, styled with inline CSS for alignment
    ////                            $slaData[] = '<div class="checkbox-container" style="display: flex; align-items: center;">
    ////                            <input type="checkbox" ' . $isChecked . ' style="' . $checkedStyle . '" disabled>
    ////                            <span style="margin-left: 8px;">' . $service->abbr . '</span>
    ////                          </div>';
    //
    ////
    //                            $slaData[] = '<div class="checkbox-container"><input class="disableInput" type="checkbox" ' . $isChecked . ' style="' . $checkedStyle . '" aria-disabled="true" disabled></div>';
    //                        }
    //
    //                        // Close the div for flexbox alignment
    //                        $slaData[] = '</div></div>'; // Close airport div
    //                    }
    //
    //                    // Return the SLA data as a string
    //                    return implode('', $slaData);
    //                })
    //
    //
    //                ->filterColumn('country', function ($query, $keyword) {
    //                    $query->whereHas("country", function ($q) use ($keyword) {
    //                        $q->where("name", $keyword);
    //                    });
    //                })
    //                ->rawColumns(['picture', 'name', 'icao', 'iata', 'airport', 'sla'])
    //                ->make(true);
    //        }
    //    }

    public function airline_service(Request $request)
    {
        $airlines = Airline::with(['airlineSlas'])->orderBy('name', 'asc')->get();
        $services = Service::all();
        $airports = Airport::where('handling_airport', 1)->get();

        $data = [];
        foreach ($airlines as $airline) {
            $airportCount = 0;
            $validAirportRows = [];

            foreach ($airports as $airport) {
                $row = [
                    'DT_RowIndex' => $airportCount + 1, // Added for DataTable index
                    'id' => null, // Default to null; set if necessary for first valid row
                    'name' => null,
                    'iata' => null,
                    'icao' => null,
                    'airport' => '<p class="w-30px">' . $airport->iata_code . '</p> | ' . $airport->icao_code,
                    'picture' => null,
                    'rowspan' => 0 // Default; will update for grouped rows
                ];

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

                $airportCount++;
            }

            if (count($validAirportRows) > 0) {
                $validAirportRows[0]['id'] = $airline->id;
                $validAirportRows[0]['name'] = $airline->name;
                $validAirportRows[0]['iata'] = $airline->iata;
                $validAirportRows[0]['icao'] = $airline->icao;
                $validAirportRows[0]['picture'] = asset('storage/airline_img/' . ($airline->picture ?? 'no_logo.png'));
                $validAirportRows[0]['rowspan'] = count($validAirportRows);

                $data = array_merge($data, $validAirportRows);
            }
        }

        return response()->json($data);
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

        return response()->json(['message' => 'Service deleted successfully']);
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

            return response()->json(['message' => 'Services created successfully']);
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

        return response()->json(['message' => 'Contact data saved successfully']);
    }


    // public function authorizeAccess(Request $request)
    // {
    //     try {
    //         $employeeIds = $request->input('employee_ids');
    //         $airlineId = $request->input('airline_id');
    //         $user = Employee::where('id', $employeeIds[0])->first();

    //         foreach ($employeeIds as $employeeId) {
    //             $user = Employee::where('id', $employeeId)->first();
    //             if (!DB::table('staff_airline_slas')->where([
    //                 'staff_id' => $user->user_id,
    //                 'airline_id' => $airlineId,
    //             ])->exists()) {
    //                 DB::table('staff_airline_slas')->insert([
    //                     'staff_id' => $user->user_id,
    //                     'airline_id' => $airlineId,
    //                     'created_at' => now(),
    //                     'updated_at' => now(),
    //                 ]);
    //             }

    //         }

    //         $newData = Employee::whereIn('id', $employeeIds)
    //             ->with(['user.airport'])
    //             ->get();

    //         Flasher::addSuccess('Employees successfully authorized.');
    //         // , 'data' => $newData
    //         // Return the response with new data
    //         return response()->json(['success' => true, 'data' => $newData]);
    //     } catch (\Exception $e) {
    //         \Log::error('Error authorizing access: ' . $e->getMessage());
    //         return response()->json(['message' => 'An error occurred while authorizing access.'], 500);
    //     }
    // }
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
                // Match each employee with the corresponding airport_id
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

            $newData = Employee::whereIn('id', $employeeIds)
                ->with(['user.airport'])
                ->get();

            Flasher::addSuccess('Employees successfully authorized.');

            return response()->json(['success' => true, 'data' => $newData]);
        } catch (\Exception $e) {
            \Log::error('Error authorizing access: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred while authorizing access.'], 500);
        }
    }



}
