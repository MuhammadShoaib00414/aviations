<?php

namespace App\Http\Controllers\Occ;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightNumber;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PaxReportController extends Controller
{
    public function index()
    {

        $airlines = Airline::select('id', 'name', 'icao', 'iata')->get();
        $flightno = FlightNumber::select('id', 'flight_info')->get();
        $handling = Airport::select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->get();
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

        $flightsData = collect(); 
        $groupedData = collect(); 
        $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id');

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

            if ($request->has('fromDate') && !empty($request->fromDate)) {
                $flights->where('flight_datetime', '>=', $request->fromDate);
            }

            if ($request->has('toDate') && !empty($request->toDate)) {
                $toDate = Carbon::parse($request->toDate)->endOfDay();
                $flights->where('flight_datetime', '<=', $toDate);
            }

            $currentYear = Carbon::now()->year;

            // Normalize year and month input
            $years = is_array($request->year) ? $request->year : [$request->year ?? $currentYear];
            $months = is_array($request->month) ? $request->month : [$request->month]; // allow null

            if ($request->has('fromDate') && !empty($request->fromDate) && $request->has('toDate') && !empty($request->toDate)) {

                // Date Range Filter
                $flights->where('flight_datetime', '>=', $request->fromDate);
                $toDate = Carbon::parse($request->toDate)->endOfDay()->toDateTimeString();
                $flights->where('flight_datetime', '<=', $toDate);
            } else {

                // Filter by years
                if (!empty($years[0])) {
                    $flights->whereIn(DB::raw('YEAR(flight_datetime)'), $years);
                }

                // Filter by months
                if (!empty($months[0])) {
                    $flights->whereIn(DB::raw('MONTH(flight_datetime)'), $months);
                }

                // Period-specific filters
                if ($request->has('period') && !empty($request->period)) {
                    $period = $request->period;

                    // We'll take first year and month only for bi-monthly/monthly period filter
                    $year = $years[0] ?? $currentYear;
                    $month = $months[0] ?? null;

                    if ($month && $year) {

                        if (str_contains($period, 'monthly')) {
                            $flights->whereYear('flight_datetime', $year)
                                ->whereMonth('flight_datetime', $month);
                        }

                        if (str_contains($period, 'bi-monthly-1-15')) {
                            $startDate = "$year-$month-01 00:00:00";
                            $endDate = "$year-$month-15 23:59:59";
                            $flights->whereBetween('flight_datetime', [$startDate, $endDate]);
                        }

                        if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
                            $endOfMonth = $matches[1]; // e.g., 30 or 31
                            $startDate = "$year-$month-16 00:00:00";
                            $endDate = "$year-$month-$endOfMonth 23:59:59";
                            $flights->whereBetween('flight_datetime', [$startDate, $endDate]);
                        }
                    }
                }
            }


            // Order by latest flights
            $flightsData = $flights->orderBy('flight_datetime', 'desc')->get();
        } else {
            // No filters — load previous 7 days, latest first
            $startDate = Carbon::now()->subDays(7)->startOfDay();
            $endDate = Carbon::now()->endOfDay();

            $flightsData = $flights
                ->whereBetween('flight_datetime', [$startDate, $endDate])
                ->orderBy('flight_datetime', 'desc')
                ->get();
        }

        // Grouped result
        $grouped = $flightsData->groupBy(function ($flight) {
            return Carbon::parse($flight->flight_datetime)->format('Y-m-d') . '_' . $flight->aircraft_id;
        })->sortKeysDesc();


        $groupedData = $grouped->map(function ($groupedFlights,) {
            $first = $groupedFlights->first();
            $departureDate = \Carbon\Carbon::parse($first->flight_datetime)->format('Y-m-d');
            $url = auth()->user()->canany(['Arrivals View','Departures View']) ? '/Pax-report-detail?date=' . $departureDate . '&aircraft_id=' . $first->aircraft_id : '#' ;
            $link = '<a href="' . $url . '" class="text-dark">' . $departureDate . '</a>';

            return [
                'departure_date_link' => $link,
                'departure_date' => $departureDate,
                'departure_aircraft_id' => $first->aircraft_id,

                'departure_capacity_c' => $groupedFlights->sum(fn($f) => intval($f->aircraft?->aircraftType?->config_c ?? 0)),
                'departure_capacity_y' => $groupedFlights->sum(fn($f) => intval($f->aircraft?->aircraftType?->config_y ?? 0)),
                'departure_capacity_total' => $groupedFlights->sum(
                    fn($f) =>
                    intval($f->aircraft?->aircraftType?->config_c ?? 0) + intval($f->aircraft?->aircraftType?->config_y ?? 0)
                ),
                'departure_pax_c' => $groupedFlights->sum(fn($f) => intval($f->pax_c_actual ?? 0)),
                'departure_pax_y' => $groupedFlights->sum(fn($f) => intval($f->pax_y_actual ?? 0)),
                'departure_pax_total' => $groupedFlights->sum(
                    fn($f) =>
                    intval($f->pax_c_actual ?? 0) + intval($f->pax_y_actual ?? 0)
                ),
                'departure_INF' => $groupedFlights->sum(fn($f) => intval($f->pax_inf_actual ?? 0)),

                'arrival_capacity_c' => $groupedFlights->sum(fn($f) => intval($f->flightSequence?->pairedFlight?->aircraftType?->config_c ?? 0)),
                'arrival_capacity_y' => $groupedFlights->sum(fn($f) => intval($f->flightSequence?->pairedFlight?->aircraftType?->config_y ?? 0)),
                'arrival_capacity_total' => $groupedFlights->sum(
                    fn($f) =>
                    intval($f->flightSequence?->pairedFlight?->aircraftType?->config_c ?? 0) + intval($f->flightSequence?->pairedFlight?->aircraftType?->config_y ?? 0)
                ),
                'arrival_pax_c' => $groupedFlights->sum(fn($f) => intval($f->flightSequence?->pairedFlight?->pax_c_actual ?? 0)),
                'arrival_pax_y' => $groupedFlights->sum(fn($f) => intval($f->flightSequence?->pairedFlight?->pax_y_actual ?? 0)),
                'arrival_pax_total' => $groupedFlights->sum(
                    fn($f) =>
                    intval($f->flightSequence?->pairedFlight?->pax_c_actual ?? 0) + intval($f->flightSequence?->pairedFlight?->pax_y_actual ?? 0)
                ),
                'arrival_INF' => $groupedFlights->sum(fn($f) => intval($f->flightSequence?->pairedFlight?->pax_inf_actual ?? 0)),
            ];
        })->values();





        return response()->json(['data' => $groupedData]);
    }

    public function PaxReportDetail(Request $request)
    {
        $date = $request->query('date');
        $aircraftId = $request->query('aircraft_id');

        $airlines = Airline::select('id', 'name', 'icao', 'iata')->get();
        $flightno = FlightNumber::select('id', 'flight_info')->get();
        $handling = Airport::select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->get();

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


        $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id');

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

        if ($request->has('fromDate') && !empty($request->fromDate)) {
            $query->where('flight_datetime', '>=', $request->fromDate);
        }

        if ($request->has('toDate') && !empty($request->toDate)) {
            $query->where('flight_datetime', '<=', \Carbon\Carbon::parse($request->toDate)->endOfDay());
        }

        return $query;
    }


    public function PaxReportDetailData(Request $request)
    {

        $date = $request->date;
        $aircraftId = $request->aircraft_id;
        $type = $request->Requesttype;


        if ($type == 'arrival') {
            $flights = Flight::query()
                ->whereHas('flightSequence.pairedFlight', function ($q) use ($date, $aircraftId) {
                    $q->whereDate('flight_datetime', $date)->where('aircraft_id', $aircraftId);
                })
                ->with([
                    'flightSequence:id,paired_id,flight_id',
                    'flightSequence.pairedFlight:id,id,aircraft_type_id,flight_info,std,atd,sta,ata,tdn,pax_c_actual,pax_y_actual,pax_inf_actual,flight_datetime',
                    'flightSequence.pairedFlight.aircraftType:id,config_c,config_y'
                ]);

            $flights = $this->applyFlightFilters($flights, $request);

            $data = $flights->get()->map(function ($flight) {
                $paired = $flight->flightSequence?->pairedFlight;
                $capacity_total = intval($paired?->aircraftType?->config_c) + intval($paired?->aircraftType?->config_y);
                $pax_total = intval($paired?->pax_c_actual) + intval($paired?->pax_y_actual);
                $percentage = ($capacity_total > 0) ? ($pax_total / $capacity_total) * 100 : 0;

                return [
                    'type' => 'Arrival',
                    'flight_number' => $paired->flight_info ?? '-',
                    'flight_time' => $paired?->flight_datetime ? Carbon::parse($paired->flight_datetime)->format('H:i') : '-',
                    'sector' => $paired->itinerary ?? '-',
                    'A/C' => $paired->aircraft->icao_code ?? '-',
                    'capacity_c' => $paired?->aircraftType?->config_c ?? 0,
                    'capacity_y' => $paired?->aircraftType?->config_y ?? 0,
                    'capacity_total' => $capacity_total,
                    'pax_c' => $paired?->pax_c_actual ?? 0,
                    'pax_y' => $paired?->pax_y_actual ?? 0,
                    'pax_total' => $pax_total,
                    'SF' =>  substr((string)intval($percentage), 0, 2) . "%" ?? 0,
                ];
            });

            return response()->json(['data' => $data]);
        } else {

            $flights = Flight::query()
                ->with(['aircraft.aircraftType:id,icao,config_c,config_y'])
                ->whereDate('flight_datetime', $date)
                ->where('aircraft_id', $aircraftId);

            $flights = $this->applyFlightFilters($flights, $request);

            $data = $flights->get()->map(function ($flight) {
                $configC = intval($flight->aircraft?->aircraftType?->config_c ?? 0);
                $configY = intval($flight->aircraft?->aircraftType?->config_y ?? 0);
                $paxC = intval($flight->pax_c_actual ?? 0);
                $paxY = intval($flight->pax_y_actual ?? 0);
                $pax_total = $paxC + $paxY;
                $capacity_total = $configC + $configY;
                $percentage = ($capacity_total > 0) ? ($pax_total / $capacity_total) * 100 : 0;


                return [
                    'type' => 'Departure',
                    'flight_number' => $flight->flight_info ?? '-',
                    'flight_time' => $flight->flight_datetime ? Carbon::parse($flight->flight_datetime)->format('H:i') : '-',
                    'sector' => $flight->itinerary ?? '-',
                    'A/C' => $flight->aircraft->icao_code ?? '-',
                    'capacity_c' => $configC,
                    'capacity_y' => $configY,
                    'capacity_total' => $capacity_total,
                    'pax_c' => $paxC,
                    'pax_y' => $paxY,
                    'pax_total' => $pax_total,
                    'SF' => substr((string)intval($percentage), 0, 2) . "%" ?? 0 . '%',
                ];
            });

            return response()->json(['data' => $data]);
        }
    }


    
}
