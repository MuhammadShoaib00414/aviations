<?php

namespace App\Http\Controllers\Occ;

use DateTime;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use Illuminate\Support\Carbon;
use App\Models\Admin\FlightNumber;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Admin\FlightSequences;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Support\Facades\Auth;

class OpsReportController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {
        // Save User Page Activity

        $module = Module::where('name', 'Ops Report')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('id', 'name', 'icao', 'iata')->get();
        $flightno = FlightNumber::whereIn('airline_id', $AuthEmployeeAirlineIds)->where(function ($query) use ($AuthEmployeeAirportIds) {
            $query->whereIn('departure_airport_id', $AuthEmployeeAirportIds)
                ->orWhereIn('arrival_airport_id', $AuthEmployeeAirportIds);
        })->select('id', 'flight_info')->get();
        $handling = airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->get();
        $yesterday = Carbon::yesterday()->format('Y-m-d');
        $itineraries = Flight::whereNotNull('itinerary')->distinct()->pluck('itinerary');

        return view('pages.apps.occ.ops-report', [
            'itineraries' => $itineraries,
            'handling' => $handling,
            'flightno' => $flightno,
            'airlines' => $airlines,
            'yesterday' => $yesterday,
        ]);
    }
    public function OpsReportData(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        // dd($request->all());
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
                // 'aircraft',
                'flightDelays',
                'airline:id,name',
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,std,atd,sta,ata,tdn'
            ]);

        if ($request->has('type') && !empty($request->type)) {
            $depart = $request->type;
            if ($depart !== 'all') {
                $flights->whereIn($depart, $handlingAirportIds);
            }
        }
        if (empty(array_filter($filters))) {
            $yesterday = date('Y-m-d 00:00:00', strtotime('-1 day'));
            $today = date('Y-m-d 23:59:59', strtotime('-1 day'));

            $flights->whereBetween('flight_datetime', [$yesterday, $today]);
        }
        if ($request->has('airlines_ids') && !empty($request->airlines_ids)) {
            $flights->whereIn('airline_id', $request->airlines_ids);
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

        if ($request->has('fromDate') && !empty($request->fromDate)) {
            $flights->where('flight_datetime', '>=', $request->fromDate);
        }

        if ($request->has('toDate') && !empty($request->toDate)) {
            $toDate = Carbon::parse($request->toDate)->endOfDay();
            $flights->where('flight_datetime', '<=', $toDate);
        }
        if ($request->has('year') && !empty($request->year)) {
            $flights->whereIn(DB::raw('YEAR(flight_datetime)'), $request->year);
        }

        if ($request->has('month') && !empty($request->month)) {
            $flights->whereIn(DB::raw('MONTH(flight_datetime)'), $request->month);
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

            // Calculate the start and end dates of the week using ISO week dates
            $startOfWeek = (new DateTime())->setISODate($year, $weekNumber)->format('Y-m-d');
            $endOfWeek = (new DateTime($startOfWeek))->modify('+7 days')->format('Y-m-d');

            // Filter flights between the start and end dates of the week
            $flights->whereBetween('flight_datetime', [$startOfWeek, $endOfWeek]);
        }

        // if ($request->has('weekly') && !empty($request->weekly)) {
        //     $year = $request->singleyear ?? date('Y', strtotime($request->fromDate));
        //     $weekNumber = $request->weekly;

        //     $startOfWeek = date('Y-m-d', strtotime("{$year}-01-01 + " . ($weekNumber - 1) . " weeks"));
        //     $endOfWeek = date('Y-m-d', strtotime($startOfWeek . " +6 days"));

        //     $flights->whereBetween('flight_datetime', [$startOfWeek, $endOfWeek]);
        // }

        if ($request->has('daily') && !empty($request->daily)) {
            $flights->whereRaw('DAYOFWEEK(flight_datetime) = ?', [$request->daily]);
        }

        //  map results
        $flightsData = $flights->get()->map(function ($flight) {
            $flight_number = $flight->flight_info ?? '-';
            $flight_link = '<a class="d-inline-block w-45px" href="/flight-tracker-history/' . $flight->id . '" target="_blank">' . $flight_number . '</a>';
            return [
                'id'    => $flight->id,
                'date'  => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('Y-m-d') : 'N/A',
                'flight_number' => $flight->flightNumber ? $flight->flightNumber->flight_number : 'Unknown',
                'flight_info'   => $flight_link,
                'from'  => $flight->departureAirport->iata_code ?? '',
                'to'    => $flight->arrivalAirport->iata_code ?? '',
                'notes' => "",   // Replace with actual logic
                'capt'  => "",   // Replace with actual logic 
                'A/C' => $flight->aircraft ? $flight->aircraft->icao_code : '',
                'std' => $flight->std ? \Carbon\Carbon::parse($flight->std)->format('H:i') : '',
                // 'ptd' => $flight->std ? \Carbon\Carbon::parse($flight->std)->format('H:i') : '',
                'ptd' => $flight->ptd ? \Carbon\Carbon::parse($flight->ptd)->format('H:i') : '',
                'atd' => $flight->atd ? \Carbon\Carbon::parse($flight->atd)->format('H:i') : '',
                'abn' => $flight->abn ? \Carbon\Carbon::parse($flight->abn)->format('H:i') : '',
                'pkd' => (
                    (int) $flight->pax_y_actual
                    + (int) $flight->pax_inf_actual
                    + (int) $flight->pax_a_actual
                    + (int) $flight->pax_c_actual
                    + (int) $flight->pax_w_actual

                )
                    ?: '',
                // 'dlcode' => $flight->flightDelays
                //     ? $flight->flightDelays->delay_type . '-' . $flight->flightDelays->delay_code : 'N/A',
                // 'delay_time' => $flight->flightDelays?->delay_date
                //     ? substr($flight->flightDelays->delay_date, 0, 2) . ':' . substr($flight->flightDelays->delay_date, 2, 2) : 'N/A',
                'dlcode'     => $flight->flightDelays->isNotEmpty()
                    ? $flight->flightDelays->first()->delay_type . '-' . $flight->flightDelays->first()->delay_code
                    : '',

                'delay_time' => $flight->flightDelays->isNotEmpty() && $flight->flightDelays->first()->delay_date
                    ? substr($flight->flightDelays->first()->delay_date, 0, 2) . ':' . substr($flight->flightDelays->first()->delay_date, 2, 2)
                    : '',

                'pax_bkd' => (
                    (int) $flight->pax_y_booked
                    + (int) $flight->pax_inf_booked
                    + (int) $flight->pax_a_booked
                    + (int) $flight->pax_c_booked
                    + (int) $flight->pax_w_booked

                )
                    ?: '',
                'pax_act' => trim((($flight->pax_c_actual ?? '') . '/' . ($flight->pax_y_actual ?? '')),
                    '/N/A'
                ),
                'pax_inf' => $flight->pax_inf_actual ?? '',
                'baggage' => $flight->baggage ?? '',
                'mail' => $flight->mail ?? '',
                'cargo' => $flight->cargo ?? '',
                'sta' => $flight->sta ? \Carbon\Carbon::parse($flight->sta)->format('H:i') : '',
                'pta' => $flight->sta ? \Carbon\Carbon::parse($flight->sta)->format('H:i') : '',
                'ata' => $flight->ata ? \Carbon\Carbon::parse($flight->ata)->format('H:i') : '',
                'tdn' => $flight->tdn ? \Carbon\Carbon::parse($flight->tdn)->format('H:i') : '',
                // 'sta' => $flight->flightSequence?->pairedFlight?->sta ? \Carbon\Carbon::parse($flight->std)->format('H:i') : 'N/A',
                // 'pta' => $flight->flightSequence?->pairedFlight?->pta ? \Carbon\Carbon::parse($flight->pta)->format('H:i') : 'N/A',
                // 'ata' => $flight->flightSequence?->pairedFlight?->ata ? \Carbon\Carbon::parse($flight->ata)->format('H:i') : 'N/A',
                // 'tdn' => $flight->flightSequence?->pairedFlight?->tdn ? \Carbon\Carbon::parse($flight->tdn)->format('H:i') : 'N/A',
                // 'sta' => $flight->flightSequence?->pairedFlight?->sta ? \Carbon\Carbon::parse($flight->std)->format('H:i') : 'N/A',
                'dep' => $flight->flightSequence?->pairedFlight?->flight_info ?? '', // Paired flight STA

            ];
        });

        return response()->json(['data' => $flightsData]);
    }

    public function getAvailablePeriods(Request $request)
    {
        // dd($request->all());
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
                'flightSequence:id,paired_id,flight_id',
                'flightSequence.pairedFlight:id,flight_info,std,atd,sta,ata,tdn'
            ]);
        if ($request->has('type') && !empty($request->type)) {
            $depart = $request->type;
            if ($depart !== 'all') {
                $flights->whereIn($depart, $handlingAirportIds);
            }
        }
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
}
