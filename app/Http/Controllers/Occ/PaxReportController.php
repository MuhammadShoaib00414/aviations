<?php

namespace App\Http\Controllers\Occ;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightNumber;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PaxReportController extends Controller
{

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {

        // Save User Page Activity

        $module = Module::where('name', 'Pax Report')->first();

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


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
        $handling = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->get();
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        $itineraries = Flight::whereNotNull('itinerary')->distinct()->pluck('itinerary');

        return view('pages.apps.occ.pax-report', [
            'itineraries' => $itineraries,
            'handling' => $handling,
            'flightno' => $flightno,
            'airlines' => $airlines,
            'currentYear' => $currentYear,
            'currentMonth' > $currentMonth
        ]);
    }

    public function PaxReportData(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $flightsData = collect();
        $groupedData = collect();
        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');

        $hasFilters = collect([
            $request->fromDate,
            $request->toDate,
            $request->year,
            $request->month,
            $request->period,
            $request->airlines_ids,
            $request->airport_iata_code,
            $request->type,
            $request->flight_number,
        ])->filter()->isNotEmpty();

        $flights = Flight::query()
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->where(function ($query) use ($AuthEmployeeAirportIds) {
                $query->whereIn('departure_airport_id', $AuthEmployeeAirportIds)
                    ->orWhereIn('arrival_airport_id', $AuthEmployeeAirportIds);
            })
            ->where('status', 'Active')
            ->whereNotNull('airline_id')
            ->with([
                'flightNumber:id,flight_number',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft.aircraftType:id,icao,config_c,config_y',
                'flightDelays',
                'airline:id,name',
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,id,aircraft_type_id,flight_info,std,atd,sta,ata,tdn,pax_c_actual,pax_y_actual,pax_inf_actual',
                'flightSequence.pairedFlight.aircraftType:id,config_c,config_y'
            ]);




        if ($hasFilters) {



            if ($request->has('type') && !empty($request->type)) {
                $depart = $request->type;
                if ($depart !== 'all') {
                    $flights->whereIn($depart, $handlingAirportIds);
                }
            }

            if (!empty($request->airlines_ids)) {
                $flights->whereIn('airline_id', $request->airlines_ids);
            }

            if (!empty($request->airport_iata_code)) {
                $flights->whereHas('departureAirport', function ($query) use ($request) {
                    $query->whereIn('iata_code', $request->airport_iata_code);
                });
            }

            if (!empty($request->flight_number)) {
                $normalizedFlightNumbers = collect($request->flight_number)
                    ->map(fn($val) => strtoupper(trim($val)))
                    ->toArray();

                $flights->whereIn(DB::raw("TRIM(UPPER(flight_info))"), $normalizedFlightNumbers);
            }

            if ($request->has('itern') && !empty($request->itern)) {
                $flights->whereIn('itinerary', $request->itern);
            }



            // $


            $currentYear = Carbon::now()->year;

            // Normalize year and month input
            $years = is_array($request->year) ? $request->year : [$request->year ?? $currentYear];
            $months = is_array($request->month) ? $request->month : [$request->month]; // allow null

            if ($request->has('fromDate') && !empty($request->fromDate) && $request->has('toDate') && !empty($request->toDate)) {
                $flights->whereBetween('scheduled_departure_time', [
                    Carbon::parse($request->fromDate)->startOfDay(),
                    Carbon::parse($request->toDate)->endOfDay()
                ]);
            } elseif ($request->has('fromDate') && !empty($request->fromDate)) {
                $flights->where('scheduled_departure_time', '>=', $request->fromDate);
            } elseif ($request->has('toDate') && !empty($request->toDate)) {
                $flights->where('scheduled_departure_time', '<=', Carbon::parse($request->toDate)->endOfDay());
            } else {

                // Filter by years
                if (!empty($years[0])) {
                    $flights->whereIn(DB::raw('YEAR(scheduled_departure_time)'), $years);
                }

                // Filter by months
                if (!empty($months[0])) {
                    $flights->whereIn(DB::raw('MONTH(scheduled_departure_time)'), $months);
                }

                // Period-specific filters
                if ($request->has('period') && !empty($request->period)) {
                    $period = $request->period;

                    // We'll take first year and month only for bi-monthly/monthly period filter
                    $year = $years[0] ?? $currentYear;
                    $month = $months[0] ?? null;

                    if ($month && $year) {

                        if (str_contains($period, 'monthly')) {
                            $flights->whereYear('scheduled_departure_time', $year)
                                ->whereMonth('scheduled_departure_time', $month);
                        }

                        if (str_contains($period, 'bi-monthly-1-15')) {
                            $startDate = "$year-$month-01 00:00:00";
                            $endDate = "$year-$month-15 23:59:59";
                            $flights->whereBetween('scheduled_departure_time', [$startDate, $endDate]);
                        }

                        if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
                            $endOfMonth = $matches[1]; // e.g., 30 or 31
                            $startDate = "$year-$month-16 00:00:00";
                            $endDate = "$year-$month-$endOfMonth 23:59:59";
                            $flights->whereBetween('scheduled_departure_time', [$startDate, $endDate]);
                        }
                    }
                }
            }


            // Order by latest flights
            $flightsData = $flights->orderBy('scheduled_departure_time', 'desc')->get();
        } else {
            // No filters — load previous 7 days, latest first
            $startDate = Carbon::now()->subDays(7)->startOfDay();
            $endDate = Carbon::now()->endOfDay();

            $flightsData = $flights
                ->whereBetween('scheduled_departure_time', [$startDate, $endDate])
                ->orderBy('scheduled_departure_time', 'desc')
                ->get();
        }



        // dd($flightsData->count());
        // Grouped result
        $grouped = $flightsData->groupBy(function ($flight) {
            return Carbon::parse($flight->scheduled_departure_time)->format('Y-m-d');
        })->sortKeysDesc();

        // dd($grouped);


        // $groupedData = $grouped->map(function ($groupedFlights,) use ($handlingAirportIds) {
        //     $first = $groupedFlights->first();

        //     $departureDate = \Carbon\Carbon::parse($first->flight_datetime)->format('Y-m-d');
        //     $url = auth()->user()->canany(['Arrivals View', 'Departures View']) ? '/Pax-report-detail?date=' . $departureDate . '&aircraft_id=' . $first->aircraft_id : '#';
        //     $link = '<a href="' . $url . '" class="text-dark">' . $departureDate . '</a>';

        //     // Departure SF
        //     $DepCapacityTotal = $groupedFlights->sum(
        //         fn($f) =>
        //         intval($f->aircraft?->aircraftType?->config_c ?? 0) + intval($f->aircraft?->aircraftType?->config_y ?? 0)
        //     );

        //     $DepPaxTotal = $groupedFlights->sum(
        //         fn($f) =>
        //         intval($f->pax_c_actual ?? 0) + intval($f->pax_y_actual ?? 0)
        //     );
        //     $DepPercentage = ($DepCapacityTotal > 0) ? ($DepPaxTotal / $DepCapacityTotal) * 100 : 0;

        //     // Arrival SF

        //     $ArrCapacityTotal = $groupedFlights->sum(
        //         fn($f) =>
        //         intval($f->flightSequence?->pairedFlight?->aircraftType?->config_c ?? 0) + intval($f->flightSequence?->pairedFlight?->aircraftType?->config_y ?? 0)
        //     );

        //     $ArrPaxTotal = $groupedFlights->sum(
        //         fn($f) =>
        //         intval($f->flightSequence?->pairedFlight?->pax_c_actual ?? 0) + intval($f->flightSequence?->pairedFlight?->pax_y_actual ?? 0)
        //     );

        //     $ArrPercentage = ($ArrCapacityTotal > 0) ? ($ArrPaxTotal / $ArrCapacityTotal) * 100 : 0;

        //     // Count Departure Flights (where departure is a handling airport)

        //     $departureFlights = $groupedFlights->filter(function ($flight) use ($handlingAirportIds) {
        //         return $handlingAirportIds->contains($flight->departure_airport_id);
        //     });

        //     $departureFlightCount = $departureFlights->count();

        //     // Count Arrival Flights (where arrival is a handling airport)

        //     $arrivalFlights = $groupedFlights->filter(function ($flight) use ($handlingAirportIds) {
        //         return $handlingAirportIds->contains($flight->arrival_airport_id);
        //     });
        //     $arrivalFlightCount = $arrivalFlights->count();


        //     return [
        //         'departure_date_link' => $link,
        //         'departure_date' => $departureDate,
        //         'departure_aircraft_id' => $first->aircraft_id,
        //         'departure_flights_count' =>  $departureFlightCount,

        //         'departure_capacity_total' => $groupedFlights->sum(
        //             fn($f) =>
        //             intval($f->aircraft?->aircraftType?->config_c ?? 0) + intval($f->aircraft?->aircraftType?->config_y ?? 0)
        //         ),
        //         'departure_pax_total' => $groupedFlights->sum(
        //             fn($f) =>
        //             intval($f->pax_c_actual ?? 0) + intval($f->pax_y_actual ?? 0)
        //         ),
        //         'departure_INF' => $groupedFlights->sum(fn($f) => intval($f->pax_inf_actual ?? 0)),
        //         'departure_SF' => substr((string)intval($DepPercentage), 0, 2) . "%" ?? 0 . '%',
        //         'arrival_flights_count' =>  $arrivalFlightCount,
        //         'arrival_capacity_total' => $groupedFlights->sum(
        //             fn($f) =>
        //             intval($f->flightSequence?->pairedFlight?->aircraftType?->config_c ?? 0) + intval($f->flightSequence?->pairedFlight?->aircraftType?->config_y ?? 0)
        //         ),
        //         'arrival_pax_total' => $groupedFlights->sum(
        //             fn($f) =>
        //             intval($f->flightSequence?->pairedFlight?->pax_c_actual ?? 0) + intval($f->flightSequence?->pairedFlight?->pax_y_actual ?? 0)
        //         ),
        //         'arrival_INF' => $groupedFlights->sum(fn($f) => intval($f->flightSequence?->pairedFlight?->pax_inf_actual ?? 0)),
        //         'arrival_SF' => substr((string)intval($ArrPercentage), 0, 2) . "%" ?? 0 . '%',
        //     ];
        // })->values();

        $groupedData = $grouped->map(function ($groupedFlights) use ($handlingAirportIds) {
            $first = $groupedFlights->first();

            $departureDate = \Carbon\Carbon::parse($first->flight_datetime)->format('Y-m-d');
            $url = auth()->user()->can('PAX Report Detail View') ? '/Pax-report-detail?date=' . $departureDate  : '#';
            $link = '<a href="' . $url . '" class="text-dark">' . $departureDate . '</a>';

            // Count Departure Flights (where departure is a handling airport)
            $departureFlights = $groupedFlights->filter(function ($flight) use ($handlingAirportIds) {
                return $handlingAirportIds->contains($flight->departure_airport_id);
            });
            $departureFlightCount = $departureFlights->count();

            // Count Arrival Flights (where arrival is a handling airport)
            $arrivalFlights = $groupedFlights->filter(function ($flight) use ($handlingAirportIds) {
                return $handlingAirportIds->contains($flight->arrival_airport_id);
            });
            $arrivalFlightCount = $arrivalFlights->count();

            // Departure SF Calculation
            $DepCapacityTotal = $departureFlights->sum(
                fn($f) => intval(preg_replace('/[^0-9]/', '', $f->capacity_f ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_c ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_j ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_w ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_s ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_y ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_m ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_r ?? 0))
            );
            $DepPaxTotal = $departureFlights->sum(
                fn($f) => intval($f->pax_a_actual ?? 0) + intval($f->pax_c_actual ?? 0) + intval($f->pax_w_actual ?? 0) + intval($f->pax_y_actual ?? 0)
            );
            $DepPercentage = ($DepCapacityTotal > 0) ? ($DepPaxTotal / $DepCapacityTotal) * 100 : 0;

            // Arrival SF Calculation
            $ArrCapacityTotal = $arrivalFlights->sum(
                fn($f) => intval(preg_replace('/[^0-9]/', '', $f->capacity_f ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_c ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_j ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_w ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_s ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_y ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_m ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_r ?? 0))
            );
            $ArrPaxTotal = $arrivalFlights->sum(
                fn($f) => intval($f->pax_a_actual ?? 0)
                    + intval($f->pax_c_actual ?? 0)
                    + intval($f->pax_w_actual ?? 0)
                    + intval($f->pax_y_actual ?? 0)
            );
            $ArrPercentage = ($ArrCapacityTotal > 0) ? ($ArrPaxTotal / $ArrCapacityTotal) * 100 : 0;

            return [
                'departure_date_link' => $link,
                'departure_date' => $departureDate,
                'departure_aircraft_id' => $first->aircraft_id,

                // Flight Counts
                'departure_flights_count' => $departureFlightCount,
                'arrival_flights_count' => $arrivalFlightCount,

                // Departure Data
                'departure_capacity_total' => $DepCapacityTotal,
                'departure_pax_total' => $DepPaxTotal,
                'departure_INF' => $departureFlights->sum(fn($f) => intval($f->pax_inf_actual ?? 0)),
                'departure_SF' => substr((string)intval($DepPercentage), 0, 2) . "%" ?? '0%',

                // Arrival Data
                'arrival_capacity_total' => $ArrCapacityTotal,
                'arrival_pax_total' => $ArrPaxTotal,
                'arrival_INF' => $arrivalFlights->sum(fn($f) => intval($f->pax_inf_actual ?? 0)),
                'arrival_SF' => substr((string)intval($ArrPercentage), 0, 2) . "%" ?? '0%',
            ];
        })->values();




        return response()->json(['data' => $groupedData]);
    }

    public function PaxReportDetail(Request $request)
    {
        $date = $request->query('date');
        $aircraftId = $request->query('aircraft_id');

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);



        // Save User Page Activity

        $module = Module::where('name', 'PAX Report Detail')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path() . '/' . $date,
        ]);

        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('id', 'name', 'icao', 'iata')->get();
        $flightno = FlightNumber::whereIn('airline_id', $AuthEmployeeAirlineIds)->where(function ($query) use ($AuthEmployeeAirportIds) {
            $query->whereIn('departure_airport_id', $AuthEmployeeAirportIds)
                ->orWhereIn('arrival_airport_id', $AuthEmployeeAirportIds);
        })->select('id', 'flight_info')->get();
        $handling = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->get();

        $itineraries = Flight::whereNotNull('itinerary')->distinct()->pluck('itinerary');


        return view(
            'pages.apps.occ.pax-report-detail',
            [
                'date' => $date,
                'aircraftId' => $aircraftId,
                'itineraries' => $itineraries,
                'handling' => $handling,
                'flightno' => $flightno,
                'airlines' => $airlines,
            ]
        );
    }

    private function applyFlightFilters($query, $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');

        if ($request->has('type') && !empty($request->type) && $request->type !== 'all') {

            $query->whereIn($request->type, $handlingAirportIds);
        }

        if (!empty($request->airlines_ids)) {
            $query->whereIn('airline_id', $request->airlines_ids);
        }

        if (!empty($request->airport_iata_code)) {
            $query->whereHas('departureAirport', function ($q) use ($request) {
                $q->whereIn('iata_code', $request->airport_iata_code);
            });
        }

        if (!empty($request->flight_number)) {
            $normalizedFlightNumbers = collect($request->flight_number)
                ->map(fn($val) => strtoupper(trim($val)))
                ->toArray();

            $query->whereIn(DB::raw("TRIM(UPPER(flight_info))"), $normalizedFlightNumbers);
        }


        if ($request->has('itern') && !empty($request->itern)) {
            $query->whereIn('itinerary', $request->itern);
        }

        return $query;
    }


    // public function PaxReportDetailData(Request $request)
    // {

    //     $date = $request->date;


    //     $flights = Flight::query()
    //         ->where('status', 'Active')
    //         ->whereNotNull('airline_id')
    //         ->whereDate('scheduled_departure_time', $date)
    //         ->with([
    //             'flightNumber:id,flight_number',
    //             'departureAirport:id,iata_code',
    //             'arrivalAirport:id,iata_code',
    //             'aircraft.aircraftType:id,icao,config_c,config_y',
    //             'flightDelays',
    //             'airline:id,name',
    //             'flightSequence:id,paired_id,flight_id',
    //             'flightSequence.pairedFlight:id,id,aircraft_type_id,flight_info,std,atd,sta,ata,tdn,pax_c_actual,pax_y_actual,pax_inf_actual',
    //             'flightSequence.pairedFlight.aircraftType:id,config_c,config_y'
    //         ]);


    //     $flights = $this->applyFlightFilters($flights, $request);

    //     $data = $flights->get()->map(function ($flight) {
    //         $paired = $flight->flightSequence?->pairedFlight;
    //         $capacity_total = intval($paired?->aircraftType?->config_c) + intval($paired?->aircraftType?->config_y);
    //         $pax_total = intval($paired?->pax_c_actual) + intval($paired?->pax_y_actual);
    //         $percentage = ($capacity_total > 0) ? ($pax_total / $capacity_total) * 100 : 0;

    //         return [
    //             'capacity_total' => $capacity_total,
    //             'pax_total' => $pax_total,
    //             'SF' =>  substr((string)intval($percentage), 0, 2) . "%" ?? 0,
    //         ];
    //     });

    //     return response()->json(['data' => $data]);
    // }

    public function PaxReportDetailData(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        $date = $request->date;
        $handlingAirportIds = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id');

        $flights = Flight::query()
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->where(function ($query) use ($AuthEmployeeAirportIds) {
                $query->whereIn('departure_airport_id', $AuthEmployeeAirportIds)
                    ->orWhereIn('arrival_airport_id', $AuthEmployeeAirportIds);
            })
            ->where('status', 'Active')
            ->whereNotNull('airline_id')
            ->whereDate('scheduled_departure_time', $date)
            ->with([
                'flightNumber:id,flight_number',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft.aircraftType:id,icao,config_c,config_y',
                'flightDelays',
                'airline:id,name',
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,id,aircraft_type_id,flight_info,std,atd,sta,ata,tdn,pax_c_actual,pax_y_actual,pax_inf_actual',
                'flightSequence.pairedFlight.aircraftType:id,config_c,config_y'
            ]);

        $flights = $this->applyFlightFilters($flights, $request);

        $groupedByAirline = $flights->get()->groupBy('airline_id');

        $data = $groupedByAirline->map(function ($airlineFlights, $airlineId) use ($handlingAirportIds) {
            $firstFlight = $airlineFlights->first();
            $airlineName = $firstFlight->airline->name ?? 'Unknown Airline';

            // Count Departure Flights (where departure is a handling airport)
            $departureFlights = $airlineFlights->filter(function ($flight) use ($handlingAirportIds) {
                return $handlingAirportIds->contains($flight->departure_airport_id);
            });
            $departureFlightCount = $departureFlights->count();

            // Count Arrival Flights (where arrival is a handling airport)
            $arrivalFlights = $airlineFlights->filter(function ($flight) use ($handlingAirportIds) {
                return $handlingAirportIds->contains($flight->arrival_airport_id);
            });
            $arrivalFlightCount = $arrivalFlights->count();

            // Departure SF Calculation
            $depCapacityTotal = $departureFlights->sum(
                fn($f) => intval(preg_replace('/[^0-9]/', '', $f->capacity_f ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_c ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_j ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_w ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_s ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_y ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_m ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_r ?? 0))
            );
            $depPaxTotal = $departureFlights->sum(
                fn($f) => intval($f->pax_a_actual ?? 0) + intval($f->pax_c_actual ?? 0) + intval($f->pax_w_actual ?? 0) + intval($f->pax_y_actual ?? 0)
            );
            $depPercentage = ($depCapacityTotal > 0) ? ($depPaxTotal / $depCapacityTotal) * 100 : 0;

            // Arrival SF Calculation
            $arrCapacityTotal = $arrivalFlights->sum(
                fn($f) => intval(preg_replace('/[^0-9]/', '', $f->capacity_f ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_c ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_j ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_w ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_s ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_y ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_m ?? 0))
                    + intval(preg_replace('/[^0-9]/', '', $f->capacity_r ?? 0))
            );
            $arrPaxTotal = $arrivalFlights->sum(
                fn($f) => intval($f->pax_a_actual ?? 0) +
                    intval($f->pax_c_actual ?? 0) +
                    intval($f->pax_w_actual ?? 0) +
                    intval($f->pax_y_actual ?? 0)
            );
            $arrPercentage = ($arrCapacityTotal > 0) ? ($arrPaxTotal / $arrCapacityTotal) * 100 : 0;

            return [
                'airline_id' => $airlineId,
                'airline_name' => $airlineName,
                'departure_flights_count' => $departureFlightCount,
                'departure_capacity_total' => $depCapacityTotal,
                'departure_pax_total' => $depPaxTotal,
                'departure_SF' => substr((string)intval($depPercentage), 0, 2) . "%" ?? "0%",
                'arrival_flights_count' => $arrivalFlightCount,
                'arrival_capacity_total' => $arrCapacityTotal,
                'arrival_pax_total' => $arrPaxTotal,
                'arrival_SF' => substr((string)intval($arrPercentage), 0, 2) . "%" ?? "0%",
            ];
        })->values();

        return response()->json(['data' => $data]);
    }
}
