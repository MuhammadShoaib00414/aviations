<?php

namespace App\Http\Controllers;

use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightDelays;
use App\Models\Admin\FlightSequences;
use App\Models\Admin\FlightStaff;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OTPNetworkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     // Fetch dynamic data
    //     $airlines = Airline::all(); // Assuming Airline is a model

    //     $airports = Airport::where('handling_airport', 1)->get(); // Assuming Airport is a model
    //     $flights = Flight::all(); // Assuming Flight is a model
    //     $types = ['Departure', 'Arrival', 'All'];
    //     $years = $flights->map(function ($flight) {
    //         return date('Y', strtotime($flight->flight_datetime));
    //     })->unique();
    //     $months = [
    //         '01' => 'Jan',
    //         '02' => 'Feb',
    //         '03' => 'Mar',
    //         '04' => 'Apr',
    //         '05' => 'May',
    //         '06' => 'Jun',
    //         '07' => 'Jul',
    //         '08' => 'Aug',
    //         '09' => 'Sep',
    //         '10' => 'Oct',
    //         '11' => 'Nov',
    //         '12' => 'Dec'
    //     ];
    //     $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id')->toArray();

    //     $delayFlights = Flight::query()
    //         ->whereYear('scheduled_arrival_time', Carbon::now()->year)
    //         ->where('status', 'Active')
    //         ->whereNotNull('airline_id')
    //         ->whereNull('deleted_at')
    //         ->where(function ($query) use ($handlingAirportIds) {
    //             $query->whereIn('departure_airport_id', $handlingAirportIds)
    //                 ->orWhereIn('arrival_airport_id', $handlingAirportIds);
    //         })
    //         ->get();


    //     return view('pages.apps.occ.punctuality.punctuality-network', compact('airlines', 'airports', 'flights', 'types', 'years', 'months', 'delayFlights'));
    // }
    public function index()
    {
        // Fetch required data efficiently
        $airlines = Airline::select('id', 'iata', 'icao', 'name')->get(); // Select only necessary columns
        $airports = Airport::where('handling_airport', 1)->select('id', 'icao_code', 'iata_code')->get(); // Select only necessary columns
        $flights = Flight::select('id', 'flight_datetime', 'flight_info', 'itinerary')
            // ->whereYear('scheduled_arrival_time', Carbon::now()->year)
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

        $delayFlights = Flight::with('airline')->whereYear('scheduled_arrival_time', Carbon::now()->year)->get();

        return view('pages.apps.occ.punctuality.punctuality-network', compact('airlines', 'airports', 'flights', 'types', 'years', 'months', 'delayFlights'));
    }



    public function getOPTData(Request $request)
    {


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
        if ($request->filled('sector')) {
            $query->whereIn('itinerary', $request->get('sector'));
        }
        // dd($request->get('flight_number'));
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
            $departureAirport = Airport::where('id', $flight->departure_airport_id)->first();
            $arrivalAirport = Airport::where('id', $flight->departure_arrival_id)->first();
            return [
                'no' => $key + 1,
                'airline' => [
                    'name' => $flight->airline->name ?? '',
                    'logo_url' => $flight->airline->picture ?? null,
                ],
                'date' => $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-y') : '---',
                'flight_number' => $flight->flight_info ?? '',
                'note' => $flight->note ?? '',
                'from' => $departureAirport->iata_code ?? '',
                'to' => $arrivalAirport->iata_codeZ ?? '',
                'ac' => $aircraft->name ?? '',
                'ac_type' => $aircraft_type->icao ?? '',
                'std' => $flight->std ? \Carbon\Carbon::parse($flight->std)->format('d-M-y H:i') : '---',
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


        // $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        // $query = Flight::query()
        //     ->whereYear('scheduled_arrival_time', Carbon::now()->year)
        //     ->where('status', 'Active')
        //     ->whereNotNull('airline_id')
        //     ->whereNull('deleted_at')
        //     ->where(function ($query) use ($handlingAirportIds) {
        //         $query->whereIn('departure_airport_id', $handlingAirportIds)
        //             ->orWhereIn('arrival_airport_id', $handlingAirportIds);
        //     });

        // // Apply filters if provided
        // if ($request->has('airline_id') && $request->airline_id) {
        //     $query->where('airline_id', $request->airline_id);
        // }
        // if ($request->has('airport_id') && $request->airport_id) {
        //     // $query->where('airport_id', $request->airport_id);
        //     $query->whereIn('departure_airport_id', $request->airport_id);
        //     $query->whereIn('departure_airport_id', $request->airport_id);
        // }
        // if ($request->has('from_date') && $request->from_date) {
        //     $query->whereDate('flight_datetime', '>=', $request->from_date);
        // }
        // if ($request->has('to_date') && $request->to_date) {
        //     $query->whereDate('flight_datetime', '<=', $request->to_date);
        // }

        // if ($request->get('type') === 'Departure') {
        //     $query->whereIn('departure_airport_id', $handlingAirportIds);
        // } elseif ($request->get('type') === 'Arrival') {
        //     $query->whereIn('arrival_airport_id', $handlingAirportIds);
        // } else {
        //     $query->where(function ($q) use ($handlingAirportIds) {
        //         $q->orWhereIn('departure_airport_id', $handlingAirportIds)
        //             ->orWhereIn('arrival_airport_id', $handlingAirportIds);

        //     });
        // }
        // $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id')->toArray();

        // // if ($request->filled('type')) {

        // //     $query->where(function ($subQuery) use ($request, $handlingAirportIds) {
        // //         if (in_array('Departure', $request->type)) {
        // //             $subQuery->whereIn('departure_airport_id', $handlingAirportIds);
        // //             // $subQuery->whereIn('departure_airport_id', Flight::distinct('departure_airport_id')->pluck('departure_airport_id')->toArray());
        // //         }
        // //         if (in_array('Arrival', $request->type)) {
        // //             $subQuery->whereIn('arrival_airport_id', $handlingAirportIds);
        // //             // $subQuery->WhereIn('arrival_airport_id', Flight::distinct('arrival_airport_id')->pluck('arrival_airport_id')->toArray());
        // //         }
        // //     });
        // // }

        // if ($request->get('type') === 'Departure') {
        //     $query->whereIn('departure_airport_id', $handlingAirportIds);
        // } elseif ($request->get('type') === 'Arrival') {
        //     $query->whereIn('arrival_airport_id', $handlingAirportIds);
        // } else {
        //     $query->where(function ($q) use ($handlingAirportIds) {
        //         $q->orWhereIn('departure_airport_id', $handlingAirportIds)
        //             ->orWhereIn('arrival_airport_id', $handlingAirportIds);

        //     });
        // }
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

        // Apply filters if provided
        // if ($request->has('airline_id') && $request->airline_id) {
        //     $query->where('airline_id', $request->airline_id);
        // }
        // if ($request->has('airport_id') && $request->airport_id) {
        //     $query->whereIn('departure_airport_id', $request->airport_id);
        //     $query->whereIn('departure_airport_id', $request->airport_id);
        // }
        // if ($request->has('from_date') && $request->from_date) {
        //     $query->whereDate('flight_datetime', '>=', $request->from_date);
        // }
        // if ($request->has('to_date') && $request->to_date) {
        //     $query->whereDate('flight_datetime', '<=', $request->to_date);
        // }

        // if ($request->filled('type')) {
        //     $query->where(function ($subQuery) use ($request) {
        //         if (in_array('Departure', $request->type)) {
        //             $subQuery->whereIn('departure_airport_id', Flight::distinct('departure_airport_id')->pluck('departure_airport_id')->toArray());
        //         }
        //         if (in_array('Arrival', $request->type)) {
        //             $subQuery->WhereIn('arrival_airport_id', Flight::distinct('arrival_airport_id')->pluck('arrival_airport_id')->toArray());
        //         }
        //     });
        // }

        // Default filter for the current month and year
        // $query->whereMonth('scheduled_arrival_time', $currentMonth)
        //     ->whereYear('scheduled_departure_time', $currentYear);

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

        // foreach ($delayData as $key => $data) {

        //     $flights_all[] = [
        //         'flight_id' => $i++,  // Unique flight id
        //         'code' => $i++,  // Incremental code
        //         'flight_delays' => "<span class='text-danger'>DL/{$data['flight_delays']}</span>",
        //         'flight_no' => $data['flight_no'],
        //         'delayTime' => "<span class='text-danger'>{$data['delayTime']}</span>",
        //         'delayTime_count' => $data['delayTime_count'],
        //         'percentage' => round($data['percentage'], 2),
        //     ];
        // }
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



    // public function getDelayCode(Request $request)
    // {
    //     $currentMonth = Carbon::now()->month;
    //     $currentYear = Carbon::now()->year;


    //     $query = Flight::query();

    //     // Apply filters if provided
    //     if ($request->has('airline_id') && $request->airline_id) {
    //         $query->where('airline_id', $request->airline_id);
    //     }
    //     if ($request->has('airport_id') && $request->airport_id) {
    //         $query->where('airport_id', $request->airport_id);
    //     }
    //     if ($request->has('from_date') && $request->from_date) {
    //         $query->whereDate('flight_datetime', '>=', $request->from_date);
    //     }
    //     if ($request->has('to_date') && $request->to_date) {
    //         $query->whereDate('flight_datetime', '<=', $request->to_date);
    //     }

    //     if ($request->filled('type')) {
    //         $query->where(function ($subQuery) use ($request) {
    //             if (in_array('Departure', $request->type)) {
    //                 $subQuery->whereIn('departure_airport_id', Flight::distinct('departure_airport_id')->pluck('departure_airport_id')->toArray());
    //             }
    //             if (in_array('Arrival', $request->type)) {
    //                 $subQuery->WhereIn('arrival_airport_id', Flight::distinct('arrival_airport_id')->pluck('arrival_airport_id')->toArray());
    //             }
    //         });
    //     }

    //     // Default filter for the current month and year
    //     $query->whereMonth('scheduled_arrival_time', $currentMonth)
    //         ->whereYear('scheduled_departure_time', $currentYear);

    //     $handlingAirports = Airport::where('handling_airport', 1)->pluck('id')->toArray();

    //     $h_airports = $handlingAirports;
    //     $flightSchedules = FlightSequences::with('flight.flightDelays', 'departureAirport', 'arrivalAirport', 'airline', 'aircraft', 'aircraft.aircraftType:id,icao')
    //         ->where(function ($query) use ($currentMonth, $currentYear) {
    //             $query->whereMonth('scheduled_arrival_time', $currentMonth)
    //                 ->whereYear('scheduled_departure_time', $currentYear);
    //         });

    //     if ($airport_id = $request->get('airport')) {
    //         $flightSchedules->where(function ($query) use ($airport_id) {
    //             $query->whereIn('departure_airport_id', $airport_id)
    //                 ->orWhereIn('arrival_airport_id', $airport_id);
    //         });
    //     }

    //     $flightSchedules = $flightSchedules
    //         ->orderBy('airline_id', 'ASC')
    //         ->orderBy('row', 'ASC')
    //         ->orderBy('column', 'ASC')
    //         ->get();

    //     $flightSchedules = collect($flightSchedules)->filter(function ($schedule) {
    //         return $schedule?->flight?->status != "Removed";
    //     });

    //     $flights_all = [];
    //     $totalFlights = count($flightSchedules); // Total flights for percentage calculation
    //     $i = 1;
    //     foreach ($flightSchedules as $schedule) {
    //         $delayTime = '';
    //         $flight_delays = '';
    //         $delay_code_array = [];
    //         $flight_delays_count = 0; // Initialize the count variable
    //         $delayTime_count = 0; // Initialize the delay time count variable

    //         // Flight delays
    //         if (!empty($schedule->flight->flightDelays)) {
    //             foreach ($schedule->flight->flightDelays as $key => $delay) {

    //                 if ($key == 0) {
    //                     $flight_delays .= $delay->delay_type;
    //                 }
    //                 if (!in_array($delay->delay_code, $delay_code_array) && count($delay_code_array) < 4) {
    //                     $delay_code_array[] = $delay->delay_code;
    //                     $flight_delays .= '/' . $delay->delay_code;
    //                 }
    //             }
    //             // Count the number of delays
    //             $flight_delays_count = count($schedule->flight->flightDelays); // Ensure this is set
    //         }

    //         $flight_delays = trim($flight_delays, '/');
    //         $flight_delays = !empty($flight_delays) ? "<span class='text-danger'>" . $flight_delays . "</span>" : '';

    //         // Delay time
    //         if (isset($schedule->flight->std) && isset($schedule->flight->atd)) {
    //             $stdC = \Carbon\Carbon::createFromTimeString($schedule->flight->std);
    //             $atdC = \Carbon\Carbon::createFromTimeString($schedule->flight->atd);
    //             if ($atdC->greaterThan($stdC)) {
    //                 $delayTime = $stdC->diff($atdC)->format('%H:%I');
    //                 $delayTime_count = $stdC->diffInMinutes($atdC); // Store the delay time in minutes
    //             }
    //         }
    //         $delayTime = !empty($delayTime) ? "<span class='text-danger'>" . $delayTime . "</span>" : '';

    //         // Calculate percentage
    //         $percentage = $totalFlights > 0 ? ($flight_delays_count / $totalFlights) * 100 : 0;


    //         // Add data to output
    //         if (!empty($flight_delays)) {
    //             $flights_all[] = [
    //                 'flight_id' => $i++,
    //                 'flight_delays' => $flight_delays,
    //                 'flight_no' => $flight_delays_count,  // Add the flight delay count
    //                 'delayTime' => $delayTime,
    //                 'delayTime_count' => $delayTime_count, // Add the delay time count
    //                 'percentage' => round($percentage, 2),  // Add the calculated percentage
    //             ];
    //         }
    //     }
    //     // dd($flights_all);

    //     // Return response with DataTable structure
    //     return response()->json([
    //         'draw' => $request->get('draw', 1),
    //         'recordsTotal' => count($flights_all),
    //         'recordsFiltered' => count($flights_all),
    //         'data' => $flights_all
    //     ]);
    // }


    /**
     * Calculate time categories for a flight.
     */
    private function calculateTimeCategories($actualTime, $scheduledTime, &$onTimeCount, &$within15MinsCount, &$within30MinsCount, &$within60MinsCount, &$above60MinsCount)
    {
        $differenceInMinutes = $actualTime->diffInMinutes($scheduledTime, false);

        if ($differenceInMinutes === 0 || $differenceInMinutes < 0) {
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




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
