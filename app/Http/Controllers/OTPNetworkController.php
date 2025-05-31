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

class OTPNetworkController extends Controller
{
    public function index()
    {

        $airlines = Airline::select('id', 'iata', 'icao', 'name')->orderby('name', 'asc')->get();
        $airports = Airport::where('handling_airport', 1)->select('id', 'icao_code', 'iata_code')->get();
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
                        $inner->where('airline_otp_settings.call_sign_operator', true)
                            ->orWhere(function ($q) {
                                $q->where('airline_otp_settings.call_sign_operator', true)
                                    ->whereRaw("flights.call_sign LIKE CONCAT(airline_otp_settings.call_sign, '%')");
                            });
                    });
            })
            ->get();
        // dd($flights);
        // Precompute unique years and months directly in the query
        $years = Flight::whereNotNull('flight_datetime')
            ->selectRaw('YEAR(flight_datetime) as year')
            ->distinct()
            ->pluck('year')
            ->sort(); // Fetch years directly

        // Predefine months in the controller to avoid processing in the view
        $months = [
            '01' => 'Jan',
            '02' => 'Feb',
            '03' => 'Mar',
            '04' => 'Apr',
            '05' => 'May',
            '06' => 'Jun',
            '07' => 'Jul',
            '08' => 'Aug',
            '09' => 'Sep',
            '10' => 'Oct',
            '11' => 'Nov',
            '12' => 'Dec'
        ];
        $types = ['Departure', 'Arrival', 'All'];
        // Use efficient query to fetch delay flights, reducing unnecessary checks
        $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $handling = airport::select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->get();
        $itineraries = Flight::whereNotNull('itinerary')->distinct()->pluck('itinerary');

        $delayFlights = Flight::with('airline')->whereYear('scheduled_arrival_time', Carbon::now()->year)->get();

        return view('pages.apps.occ.punctuality.punctuality-network', compact('airlines', 'airports', 'flights', 'types', 'years', 'months', 'delayFlights', 'handling', 'itineraries'));
    }



    public function getOPTData(Request $request)
    {

        // dd($request->all());
        $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id');

        $query = Flight::with([
            'airline',
            'flightDelays',
            'aircraft.aircraftType',
            'departureAirport:id,iata_code',
            'arrivalAirport:id,iata_code',
        ])
            ->where('status', 'Active')
            ->whereNotNull('airline_id')
            ->whereNull('deleted_at');

        $isFilterApplied = $request->hasAny(['airline_id', 'airport_id', 'year', 'itinerary', 'flight_number']);

        if (!$isFilterApplied) {
            $query->whereYear('scheduled_arrival_time', Carbon::now()->year)
                ->where(function ($subQuery) use ($handlingAirportIds) {
                    $subQuery->whereIn('departure_airport_id', $handlingAirportIds)
                        ->orWhereIn('arrival_airport_id', $handlingAirportIds);
                });
        }

        if ($request->filled('airline_id')) {
            $query->whereYear('scheduled_arrival_time', Carbon::now()->year)
                ->whereIn('airline_id', $request->get('airline_id'))
                ->where(function ($subQuery) use ($handlingAirportIds) {
                    $subQuery->whereIn('departure_airport_id', $handlingAirportIds)
                        ->orWhereIn('arrival_airport_id', $handlingAirportIds);
                });
        }

        // if ($request->filled('airport_id')) {
        //     $query->where(function ($subQuery) use ($request) {
        //         $subQuery->whereIn('departure_airport_id', $request->get('airport_id'))
        //             ->orWhereIn('arrival_airport_id', $request->get('airport_id'));
        //     });
        // }

        if ($request->has('airport_iata_code') && !empty($request->airport_iata_code)) {
            $query->whereHas('departureAirport', function ($query) use ($request) {
                $query->whereIn('iata_code', $request->airport_iata_code);
            });
        }

        if ($request->has('itern') && !empty($request->itern)) {
            // dd($request->all());
            $query->whereIn('itinerary', $request->itern);
        }
        // if ($request->filled('itinerary')) {
        //     dd($request->all());
        //     $query->whereIn('itinerary', $request->get('itinerary'));
        // }
        // if ($request->filled('sector')) {
        //     $query->whereIn('itinerary', $request->get('sector'));
        // }
        // // dd($request->get('flight_number'));
        // if ($request->filled('flight_number')) {
        //     $query->whereIn('flight_info', $request->get('flight_number'));
        // }

        // if ($request->filled(['from_date', 'to_date'])) {
        //     $dateFrom = Carbon::parse($request->get('from_date'))->startOfDay();
        //     $dateTo = Carbon::parse($request->get('to_date'))->endOfDay();

        //     $query->where(function ($query) use ($dateFrom, $dateTo) {
        //         $query->where('scheduled_arrival_time', '>=', $dateFrom)
        //             ->where('scheduled_arrival_time', '<=', $dateTo);
        //     });
        // }

        // dd($request->all());

        if ($request->has('from_date') && !empty($request->from_date)) {
            $query->where('flight_datetime', '>=', $request->from_date);
        }

        if ($request->has('to_date') && !empty($request->to_date)) {
            $to_date = Carbon::parse($request->to_date)->endOfDay();
            $query->where('flight_datetime', '<=', $to_date);
        }

        if ($request->filled('period')) {

            $period = $request->get('period');
            $dateFrom = null;
            $dateTo = null;

            if (preg_match('/bi-monthly-(\d+)-(\d+)-(\d+)-(\d+)/', $period, $matches)) {

                $startDay = intval($matches[1]);
                $endDay = intval($matches[2]);
                $year = intval($matches[3]);
                $month = intval($matches[4]);

                $dateFrom = Carbon::create($year, $month, $startDay)->startOfDay();
                $dateTo = Carbon::create($year, $month, $endDay)->endOfDay();
            } elseif (preg_match('/monthly-(\d+)-(\d+)/', $period, $matches)) {
                $year = intval($matches[1]);
                $month = intval($matches[2]);

                $dateFrom = Carbon::create($year, $month, 1)->startOfDay();
                $dateTo = Carbon::create($year, $month, 1)->endOfMonth()->endOfDay();
            }

            if ($dateFrom && $dateTo) {
                $query->where(function ($query) use ($dateFrom, $dateTo) {
                    $query->where('scheduled_arrival_time', '>=', $dateFrom)
                        ->where('scheduled_arrival_time', '<=', $dateTo);
                });
            }
        }




        if ($request->get('type') === 'Departure') {
            $query->whereIn('departure_airport_id', $handlingAirportIds);
        } elseif ($request->get('type') === 'Arrival') {
            $query->whereIn('arrival_airport_id', $handlingAirportIds);
        } else {
            $query->where(function ($q) use ($handlingAirportIds) {
                $q->whereIn('departure_airport_id', $handlingAirportIds)
                    ->orWhereIn('arrival_airport_id', $handlingAirportIds);
            });
        }


        // Fetch the filtered data
        $delayFlights = $query->get();
        // dd(count($delayFlights));
        // Map data for response
        $data = $delayFlights->map(function ($flight, $key) {
            $flight_number = $flight->flight_info ?? '-';
            $flight_link = '<a class="d-inline-block w-45px" href="/flight-tracker-history/' . $flight->id . '" target="_blank">' . $flight_number . '</a>';
            $itineraryParts = explode('-', $flight->itinerary ?? '');
            $aircraft = $flight->aircraft;
            $aircraft_type = $aircraft ? $aircraft->aircraftType : null;
            $delays = [
                'dl1' => '',
                'time1' => '',
                'dl2' => '',
                'time2' => '',
                'dl3' => '',
                'time3' => '',
            ];
            foreach ($flight->flightDelays as $index => $delay) {
                if ($index < 3) {
                    $delays["dl" . ($index + 1)] = $delay->delay_code ?? '';
                    $delays["time" . ($index + 1)] = $delay->delay_date ?? '';
                }
            }
            // $departureAirport = Airport::where('id', $flight->departure_airport_id)->first();
            // $arrivalAirport = Airport::where('id', $flight->arrivalAirport_id)->first();
            return [
                'no' => $key + 1,
                'airline' => [
                    'name' => $flight->airline->name ?? '',
                    'logo_url' => $flight->airline->picture ?? null,
                ],
                'date' => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-y') : '---',
                'flight_number' => $flight_link,
                'note' => $flight->itinerary ?? '',
                'from'  => $flight->departureAirport->iata_code ?? '',
                'to'    => $flight->arrivalAirport->iata_code ?? '',
                'ac' => $aircraft->name ?? '',
                'ac_type' => $aircraft_type->icao ?? '',
                'std' => $flight->std ? \Carbon\Carbon::parse($flight->std)->format('d-M-y H:i') : '---',
                'atd' => $flight->atd ? \Carbon\Carbon::parse($flight->atd)->format('d-M-y H:i') : '---',
                'ptd' => $flight->ptd ? \Carbon\Carbon::parse($flight->ptd)->format('H:i') : '---',
                'etd' => $flight->etd ? \Carbon\Carbon::parse($flight->etd)->format('H:i') : '---',
                'abn' => $flight->abn ? \Carbon\Carbon::parse($flight->abn)->format('H:i') : '---',
                'dl1' => $delays['dl1'],
                'time1' => $delays['time1'],
                'dl2' => $delays['dl2'],
                'time2' => $delays['time2'],
                'dl3' => $delays['dl3'],
                'time3' => $delays['time3'],
                'sta' => $flight->sta ? \Carbon\Carbon::parse($flight->sta)->format('d-M-y H:i') : '---',
                'pta' => $flight->pta ? \Carbon\Carbon::parse($flight->pta)->format('H:i') : '---',
                'eta' => $flight->eta ? \Carbon\Carbon::parse($flight->eta)->format('H:i') : '---',
                'ata' => $flight->ata ? \Carbon\Carbon::parse($flight->ata)->format('H:i') : '---',
                'tdn' => $flight->tdn ? \Carbon\Carbon::parse($flight->tdn)->format('H:i') : '---',
            ];
        });

        return response()->json(['data' => $data]);
    }


    public function GetOptPunctualityData(Request $request)
    {
        // dd('s');
        // dd($request->all());


        $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id')->toArray();

        $query = Flight::with(['airline', 'flightDelays', 'aircraft.aircraftType'])
            ->where('status', 'Active')
            ->whereNotNull('airline_id')
            ->whereNull('deleted_at');

        $isFilterApplied = $request->hasAny(['airline_id', 'airport', 'year', 'itinerary', 'flight_number']);

        if (!$isFilterApplied) {
            $query->whereYear('scheduled_arrival_time', Carbon::now()->year)
                ->where(function ($subQuery) use ($handlingAirportIds) {
                    $subQuery->whereIn('departure_airport_id', $handlingAirportIds)
                        ->orWhereIn('arrival_airport_id', $handlingAirportIds);
                });
        }

        if ($request->filled('airline_id')) {
            $query->whereYear('scheduled_arrival_time', Carbon::now()->year)
                ->whereIn('airline_id', $request->get('airline_id'))
                ->where(function ($subQuery) use ($handlingAirportIds) {
                    $subQuery->whereIn('departure_airport_id', $handlingAirportIds)
                        ->orWhereIn('arrival_airport_id', $handlingAirportIds);
                });
        }

        if ($request->filled('airport')) {
            $query->where(function ($subQuery) use ($request) {
                $subQuery->whereIn('departure_airport_id', $request->get('airport'))
                    ->orWhereIn('arrival_airport_id', $request->get('airport'));
            });
        }

        if ($request->filled('itinerary')) {
            $query->whereIn('itinerary', $request->get('itinerary'));
        }

        if ($request->filled('flight_number')) {
            $query->whereIn('flight_info', $request->get('flight_number'));
        }

        if ($request->filled(['from_date', 'to_date'])) {


            $dateFrom = Carbon::parse($request->get('from_date'))->startOfDay();
            $dateTo = Carbon::parse($request->get('to_date'))->endOfDay();


            $query->where(function ($query) use ($dateFrom, $dateTo) {
                $query->where('scheduled_arrival_time', '>=', $dateFrom)
                    ->where('scheduled_arrival_time', '<=', $dateTo);
            });
            // $query->whereBetween('scheduled_arrival_time', [$request->get('from_date'), $request->get('to_date')]);
        }

        if ($request->get('type') === 'Departure') {
            $query->whereIn('departure_airport_id', $handlingAirportIds);
        } elseif ($request->get('type') === 'Arrival') {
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

                $startDay = intval($matches[1]);
                $endDay = intval($matches[2]);
                $year = intval($matches[3]);
                $month = intval($matches[4]);

                $dateFrom = Carbon::create($year, $month, $startDay)->startOfDay();
                $dateTo = Carbon::create($year, $month, $endDay)->endOfDay();
            } elseif (preg_match('/monthly-(\d+)-(\d+)/', $period, $matches)) {
                $year = intval($matches[1]);
                $month = intval($matches[2]);

                $dateFrom = Carbon::create($year, $month, 1)->startOfDay();
                $dateTo = Carbon::create($year, $month, 1)->endOfMonth()->endOfDay();
            }

            if ($dateFrom && $dateTo) {
                $query->where(function ($query) use ($dateFrom, $dateTo) {
                    $query->where('scheduled_arrival_time', '>=', $dateFrom)
                        ->where('scheduled_arrival_time', '<=', $dateTo);
                });
            }
        }


        $flights = $query->get();
        $totalFlights = $flights->count();
        // dd($totalFlights);
        $onTimeCount = 0;
        $within15MinsCount = 0;
        $within30MinsCount = 0;
        $within60MinsCount = 0;
        $above60MinsCount = 0;

        $type = $request->has('type') ? $request->type : 'All';

        foreach ($flights as $flight) {
            // Determine which time fields to use based on the type
            if ($type === 'Departure' || $type === 'all') {
                $this->calculateTimeCategories(
                    Carbon::parse($flight->atd),
                    Carbon::parse($flight->std),
                    $onTimeCount,
                    $within15MinsCount,
                    $within30MinsCount,
                    $within60MinsCount,
                    $above60MinsCount
                );
            }

            if ($type === 'Arrival' || $type === 'All') {
                $this->calculateTimeCategories(
                    Carbon::parse($flight->ata),
                    Carbon::parse($flight->sta),
                    $onTimeCount,
                    $within15MinsCount,
                    $within30MinsCount,
                    $within60MinsCount,
                    $above60MinsCount
                );
            }
        }


        $data = [
            [
                'time_category' => 'On-Time',
                'count' => $onTimeCount,
                'percentage' => $totalFlights > 0 ? round(($onTimeCount / $totalFlights) * 100, 2) : 0,
                'color_class' => 'bg-success',
            ],
            [
                'time_category' => 'Within 15 mins',
                'count' => $within15MinsCount,
                'percentage' => $totalFlights > 0 ? round((($onTimeCount + $within15MinsCount) / $totalFlights) * 100, 2) : 0,
                'color_class' => 'bg-success bg-opacity-50',
            ],
            [
                'time_category' => 'Within 30 mins',
                'count' => $within30MinsCount,
                'percentage' => $totalFlights > 0 ? round((($onTimeCount + $within15MinsCount + $within30MinsCount) / $totalFlights) * 100, 2) : 0,
                'color_class' => 'bg-danger bg-opacity-25',
            ],
            [
                'time_category' => 'Within 60 mins',
                'count' => $within60MinsCount,
                'percentage' => $totalFlights > 0 ? round((($onTimeCount + $within15MinsCount + $within30MinsCount + $within60MinsCount) / $totalFlights) * 100, 2) : 0,
                'color_class' => 'bg-danger bg-opacity-50',
            ],
            [
                'time_category' => 'Above 60 mins',
                'count' => $above60MinsCount,
                'percentage' => $totalFlights > 0 ? round((($onTimeCount + $within15MinsCount + $within30MinsCount + $within60MinsCount + $above60MinsCount) / $totalFlights) * 100, 2) : 0,
                'color_class' => 'bg-danger',
            ],
            [
                'time_category' => 'Total',
                'count' => $totalFlights,
                'percentage' => 100,
                'color_class' => '',
            ],
        ];

        return response()->json(['data' => $data]);
    }

    public function getDelayCode(Request $request)
    {
        // dd( $request->airline_id);
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $query = Flight::query();


        $handlingAirports = Airport::where('handling_airport', 1)->pluck('id')->toArray();

        $flightSchedules = FlightSequences::with('flight.flightDelays', 'departureAirport', 'arrivalAirport', 'airline', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->where(function ($query) use ($currentMonth, $currentYear, $handlingAirports) {
                $query->whereMonth('scheduled_arrival_time', $currentMonth)
                    ->whereYear('scheduled_departure_time', $currentYear);
            });



        if ($request->filled('airline_id')) {
            $flightSchedules->whereIn('airline_id', $request->get('airline_id'));
        }



        if ($request->filled('airport')) {
            $flightSchedules->where(function ($subQuery) use ($request) {
                $subQuery->whereIn('departure_airport_id', $request->get('airport'))
                    ->orWhereIn('arrival_airport_id', $request->get('airport'));
            });
        }

        if ($request->filled('itinerary')) {
            $flightSchedules->whereIn('itinerary', $request->get('itinerary'));
        }

        if ($request->filled('flight_number')) {
            $flightSchedules->whereIn('flight_info', $request->get('flight_number'));
        }

        if ($request->filled(['from_date', 'to_date'])) {


            $dateFrom = Carbon::parse($request->get('from_date'))->startOfDay();
            $dateTo = Carbon::parse($request->get('to_date'))->endOfDay();


            $flightSchedules->where(function ($query) use ($dateFrom, $dateTo) {
                $query->where('scheduled_arrival_time', '>=', $dateFrom)
                    ->where('scheduled_arrival_time', '<=', $dateTo);
            });
            // $query->whereBetween('scheduled_arrival_time', [$request->get('from_date'), $request->get('to_date')]);
        }

        if ($request->get('type') === 'Departure') {
            $flightSchedules->whereIn('departure_airport_id', $handlingAirports);
        } elseif ($request->get('type') === 'Arrival') {
            $flightSchedules->whereIn('arrival_airport_id', $handlingAirports);
        } else {
            $flightSchedules->where(function ($q) use ($handlingAirports) {
                $q->whereIn('departure_airport_id', $handlingAirports)
                    ->orWhereIn('arrival_airport_id', $handlingAirports);
            });
        }

        if ($request->filled('period')) {

            $period = $request->get('period');
            $dateFrom = null;
            $dateTo = null;

            if (preg_match('/bi-monthly-(\d+)-(\d+)-(\d+)-(\d+)/', $period, $matches)) {

                $startDay = intval($matches[1]);
                $endDay = intval($matches[2]);
                $year = intval($matches[3]);
                $month = intval($matches[4]);

                $dateFrom = Carbon::create($year, $month, $startDay)->startOfDay();
                $dateTo = Carbon::create($year, $month, $endDay)->endOfDay();
            } elseif (preg_match('/monthly-(\d+)-(\d+)/', $period, $matches)) {
                $year = intval($matches[1]);
                $month = intval($matches[2]);

                $dateFrom = Carbon::create($year, $month, 1)->startOfDay();
                $dateTo = Carbon::create($year, $month, 1)->endOfMonth()->endOfDay();
            }

            if ($dateFrom && $dateTo) {
                $flightSchedules->where(function ($query) use ($dateFrom, $dateTo) {
                    $query->where('scheduled_arrival_time', '>=', $dateFrom)
                        ->where('scheduled_arrival_time', '<=', $dateTo);
                });
            }
        }



        // dd( $flightSchedules->count());
        $flightSchedules = $flightSchedules
            ->orderBy('airline_id', 'ASC')
            ->orderBy('row', 'ASC')
            ->orderBy('column', 'ASC')
            ->get();

        // return  $flightSchedules;

        // dd(count($flightSchedules));
        $flightSchedules = collect($flightSchedules)->filter(function ($schedule) {
            return $schedule?->flight?->status != "Removed";
        });

        $flights_all = [];
        $totalFlights = count($flightSchedules); // Total flights for percentage calculation
        $i = 1;
        $delayData = [];

        foreach ($flightSchedules as $schedule) {
            $flight_delays = '';
            $delay_code_array = [];
            $delayTime_count = 0; // Initialize the delay time count variable

            // Flight delays
            if (!empty($schedule->flight->flightDelays)) {
                foreach ($schedule->flight->flightDelays as $key => $delay) {
                    if (!in_array($delay->delay_code, $delay_code_array)) {
                        $delay_code_array[] = $delay->delay_code;
                        $flight_delays .= $delay->delay_code . '/';
                    }
                }
            }

            // Remove trailing slash
            $flight_delays = trim($flight_delays, '/');

            // Delay time
            $delayTime = '';
            if (isset($schedule->flight->std) && isset($schedule->flight->atd)) {
                $stdC = \Carbon\Carbon::createFromTimeString($schedule->flight->std);
                $atdC = \Carbon\Carbon::createFromTimeString($schedule->flight->atd);
                if ($atdC->greaterThan($stdC)) {
                    $delayTime = $stdC->diff($atdC)->format('%H:%I');
                    $delayTime_count = $stdC->diffInMinutes($atdC); // Store the delay time in minutes
                }
            }

            // Sum the delay times for the same delay code
            if ($flight_delays && !isset($delayData[$flight_delays])) {
                $delayData[$flight_delays] = [
                    'flight_delays' => $flight_delays,
                    'delayTime_count' => $delayTime_count,
                    'delayTime' => $delayTime,
                    'flight_no' => 1,
                    'percentage' => ($totalFlights > 0) ? (1 / $totalFlights) * 100 : 0,
                ];
            } else if ($flight_delays) {
                $delayData[$flight_delays]['delayTime_count'] += $delayTime_count;
                $delayData[$flight_delays]['flight_no']++;
            }
        }

        // Sort the delay data by delayTime_count in descending order and take the top 5
        usort($delayData, function ($a, $b) {
            return $b['delayTime_count'] - $a['delayTime_count']; // Sorting in descending order
        });



        $racountDelayData = array_filter($delayData, function ($data) {
            return strpos($data['flight_delays'], 'RA') !== false;
        });
        $racount = count($racountDelayData);

        $gacountDelayData = array_filter($delayData, function ($data) {
            return strpos($data['flight_delays'], 'GA') !== false;
        });
        $gacount = count($gacountDelayData);
        $totalDelayCount = count($delayData);
        $othercount = $totalDelayCount - ($racount + $gacount);

        $racountpercentage = $totalDelayCount > 0 ? round(($racount / $totalDelayCount) * 100, 2) : 0;
        $gacountpercentage = $totalDelayCount > 0 ? round(($gacount / $totalDelayCount) * 100, 2) : 0;
        $othercountpercentage = $totalDelayCount > 0 ? round(($othercount / $totalDelayCount) * 100, 2) : 0;

        // Limit the data to the top 5 records
        $topDelayData = array_slice($delayData, 0, 5);

        $totalDelayCount = array_sum(array_column($topDelayData, 'delayTime_count'));
        $flights_all = [];
        $i = 1;  // Initialize flight_id or code counter if needed

        foreach ($topDelayData as $key => $data) {
            // Calculate the percentage for each record
            $percentage = ($totalDelayCount > 0) ? ($data['delayTime_count'] / $totalDelayCount) * 100 : 0;

            $flights_all[] = [
                'flight_id' => $i++,  // Unique flight id
                'code' => $i++,  // Incremental code
                'flight_delays' => "<span class='text-danger'>DL/{$data['flight_delays']}</span>",
                'flight_no' => $data['flight_no'],
                'delayTime' => "<span class='text-danger'>{$data['delayTime']}</span>",
                'delayTime_count' => $data['delayTime_count'],
                'percentage' => round($percentage, 2),  // Round percentage to 2 decimal places
            ];
        }






        // Return response with DataTable structure
        return response()->json([
            'draw' => $request->get('draw', 1),
            'recordsTotal' => count($flights_all),
            'recordsFiltered' => count($flights_all),
            'data' => $flights_all,
            'racountpercentage' => $racountpercentage,
            'gacountpercentage' => $gacountpercentage,
            'othercountpercentage' => $othercountpercentage
        ]);
    }

    // OTP Network
    public function otpNetworkReport(Request $request)
    {
        $airlines = Airline::select('id', 'iata', 'icao', 'name')->orderby('name', 'asc')->get();
        $airports = Airport::where('handling_airport', 1)->select('id', 'icao_code', 'iata_code')->get();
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
                        $inner->where('airline_otp_settings.call_sign_operator', true)
                            ->orWhere(function ($q) {
                                $q->where('airline_otp_settings.call_sign_operator', true)
                                    ->whereRaw("flights.call_sign LIKE CONCAT(airline_otp_settings.call_sign, '%')");
                            });
                    });
            })
            ->get();
        return view(
            'pages.apps.occ.punctuality.otp-network',
            compact('airlines', 'airports', 'itineraries', 'flights')
        );
    }

    // Filter Otp Network Data
    public function filterOTPNetworkData(Request $request)
    {

        $airlines = $request->input('airline', []);
        $airports = $request->input('airport', []);
        $type = $request->get('type');

        $startDate = null;
        $endDate = null;

        $handlingAirports = Airport::where('handling_airport', 1)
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
            ]
        ])->toArray();


        $query = Flight::where('status', 'Active')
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
                        $inner->where('airline_otp_settings.call_sign_operator', true)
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


        // Calculate the Punctuality Table data
        $formattedData = [];
        $totalFlights = max(array_sum(array_column($airportData, 'total_flights')), 1); // Total flights across all airports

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
            // [
            //     'time_category' => 'Other',
            //     'count' => array_sum(array_column($airportData, 'other')),
            //     'percentage' => round((array_sum(array_column($airportData, 'other')) / $totalFlights) * 100, 2),
            // ],
        ];

        // Create chart data
        $labels = array_column($formattedData, 'time_category');
        $series = array_column($formattedData, 'percentage');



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
        $raPercentage = 0;
        $gaPercentage = 0;
        $othersPercentage = 0;

        foreach ($delaySummary as $item) {

            if (strpos($item['code'], 'BA RA') !== false) {
                $raPercentage += floatval(str_replace('%', '', $item['percentage']));
            } elseif (strpos($item['code'], 'BA GA') !== false) {
                $gaPercentage += floatval(str_replace('%', '', $item['percentage']));
            } else {
                $othersPercentage += floatval(str_replace('%', '', $item['percentage']));
            }
        }



        $tableView = view(
            'pages.apps.occ.punctuality.partials.punctuality-table',
            compact('formattedData')
        )->render();

        $delayTableView = view(
            'pages.apps.occ.punctuality.partials.delay-table',
            compact('delaySummary')
        )->render();

        return response()->json([
            'table' => $tableView,
            'delayTable' => $delayTableView,
            'graphData' => [
                'labels' => $labels,
                'series' => $series
            ],
            'racountpercentage' => round($raPercentage, 1),
            'gacountpercentage' => round($gaPercentage, 1),
            'othercountpercentage' => round($othersPercentage, 1),
        ]);
    }





    // OTP By Station

    public function otpByStationReport(Request $request)
    {
        $airlines = Airline::select('id', 'iata', 'icao', 'name')->orderby('name', 'asc')->get();
        $airports = Airport::where('handling_airport', 1)->select('id', 'icao_code', 'iata_code')->get();
        $itineraries = Flight::whereNotNull('itinerary')->distinct()->pluck('itinerary');
        $flights = Flight::select('id', 'flight_datetime', 'flight_info', 'itinerary')->get();

        return view('pages.apps.occ.punctuality.by-station',
            compact('airlines', 'airports', 'itineraries', 'flights')
        );
    }

    public function filterOTPStationData(Request $request)
    {

        $airlines = $request->input('airline', []);
        $airports = $request->input('airport', []);
        $type = $request->get('type');

        $startDate = null;
        $endDate = null;


        $handlingAirports = Airport::where('handling_airport', 1)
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
                        $inner->where('airline_otp_settings.call_sign_operator', true)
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



    public function GetOptDelayCodeData()
    {

        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // Fetch delay codes and group them by delay_date
        // $delayCodes = FlightDelays::select('delay_code', 'delay_type', 'delay_date', 'created_at')->get();

        $delayCodes = FlightDelays::select('delay_type', 'delay_code', 'delay_date', 'created_at')
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->whereNull('deleted_at')
            ->get();

        $totalCount = $delayCodes->count();
        $delayData = [];

        foreach ($delayCodes->groupBy('delay_date') as $date => $group) {
            $count = $group->count();
            $percentage = $totalCount > 0 ? round(($count / $totalCount) * 100, 1) : 0;

            $delayData[] = [
                'code' => $group->first()->delay_type . '-' . $group->first()->delay_code,
                'reason' => $date,
                'count' => $count,
                'percentage' => "{$percentage}%",
            ];
        }

        return response()->json(['data' => $delayData]);
    }

    public function GetOptDelayCodeDatsa(Request $request)
    {
        $query = FlightDelays::query();

        // Default filter: current month
        if (!$request->filled('from_date') && !$request->filled('to_date') && !$request->filled('year') && !$request->filled('month')) {
            $currentYear = now()->year;
            $currentMonth = now()->month;

            $query->whereYear('delay_date', $currentYear)
                ->whereMonth('created_at', $currentMonth);
        }

        // Apply filters
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
        }

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        $delayCodes = $query->get();

        // Prepare response data
        $totalCount = $delayCodes->count();
        $data = $delayCodes->groupBy('delay_code')->map(function ($group) use ($totalCount) {
            $count = $group->count();
            return [
                'code' => $group->first()->delay_code,
                'reason' => $group->first()->delay_type,
                'count' => $count,
                'percentage' => $totalCount > 0 ? round(($count / $totalCount) * 100, 2) . '%' : '0%',
            ];
        })->values();

        return response()->json(['data' => $data]);
    }

    public function getOtpReportData(Request $request)
    {
        $type = $request->get('type');

        $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id');

        $flights = Flight::query()
            ->with([
                'flightNumber:id,flight_number',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft.aircraftType:id,icao',
                'flightDelays',
                'airline:id,name,picture',
                'chat_ssr',
                'flight_comm_ckin',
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
                        $inner->where('airline_otp_settings.call_sign_operator', true)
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
        $startDate = Carbon::parse($request->date_from)->startOfDay();
        $endDate = Carbon::parse($request->date_to)->endOfDay();
        $type = $request->get('type');

        $handlingAirports = Airport::where('handling_airport', 1)
            ->get(['id', 'iata_code'])
            ->keyBy('id');

        $handlingAirportIds = $handlingAirports->keys()->toArray();

        $flightData = Flight::where('status', 'Active')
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
                        $inner->where('airline_otp_settings.call_sign_operator', true)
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
                    'consolidated_15_min'=>0
                ];
            }

            if (in_array($arrivalAirportId, $handlingAirportIds)) {
                $actualTime = $flight->ata ? Carbon::parse($flight->ata) : null;
                $scheduledTime = $flight->sta ? Carbon::parse($flight->sta) : null;

                // if (!$actualTime || !$scheduledTime) {
                //     $arrivalAirlineData[$airlineId]['other']++;
                //     $arrivalAirlineData[$airlineId]['total_flights']++;
                //     continue;
                // }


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
                $arrivalAirlineData[$airlineId]['consolidated_15_min'] = $arrivalAirlineData[$airlineId]['within_15_min']+$arrivalAirlineData[$airlineId]['on_time'];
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
                    $departureAirlineData[$airlineId]['consolidated_15_min'] = $departureAirlineData[$airlineId]['within_15_min']+$departureAirlineData[$airlineId]['on_time'];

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
