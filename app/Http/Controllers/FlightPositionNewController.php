<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use App\Models\Admin\Country;
use App\Models\Admin\Aircraft;
use App\Models\FlightPosition;
use App\Jobs\SyncFlightDataJob;
use App\Jobs\SyncAircraftDataJob;
use App\Models\Admin\AircraftType;
use Illuminate\Support\Facades\DB;
use App\Models\ClientConfiguration;
use Illuminate\Support\Facades\Http;
use App\Models\Admin\FlightSequences;
use Illuminate\Support\Facades\Cache;
use App\Jobs\SyncFlightPositionDataJob;


class FlightPositionNewController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function index(Request $request)
    {
        $flight_id = $request->get('flight_id');

        $dateParam = $request->date;
        $today = Carbon::today()->toDateString();

        if (empty($dateParam) || Carbon::parse($dateParam)->toDateString() === $today) {
            $now = Carbon::now();
        } else {
            $now = Carbon::parse($dateParam);
        }

        $date = $now->toDateString(); // e.g., '2025-05-15'

        // Cache handling airports for 24 hours since this rarely changes
        $h_airports = Cache::remember('h_airports_static', 86400, function () {
            return Airport::where('handling_airport', 1)->pluck('id')->toArray();
        });

        $default_map = ClientConfiguration::first();
        $country_name = $default_map->country_name;

        // Optimize flights query - only select needed columns
        $flights_id = DB::table('flights')
            ->whereDate('scheduled_departure_time', $date)
            ->whereDate('scheduled_arrival_time', $date)
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->pluck('id')
            ->toArray();

        // $timelineData = $this->getTimelineData(request(), $flights_id);
        // $loginLocations = json_decode($timelineData->getContent(), true)['jsonData'];

        $currentDate = Carbon::now();
        $today = $currentDate->format('l, d F Y');

        // Only select columns needed for the view - id, iata_code
        $airports = Airport::where('handling_airport', 1)
            ->select('id', 'iata_code')
            ->get();

        // Cache allAirports - only show airports that are actually used in flights
        $allAirports = Cache::remember('online_airports_from_flights', 3600, function () {
            // Get unique airport IDs from flights table (both departure and arrival)
            $usedAirportIds = DB::table('flights')
                ->select('departure_airport_id as airport_id')
                ->whereNotNull('departure_airport_id')
                ->union(
                    DB::table('flights')
                        ->select('arrival_airport_id as airport_id')
                        ->whereNotNull('arrival_airport_id')
                )
                ->distinct()
                ->pluck('airport_id')
                ->filter()
                ->toArray();

            // Get airports that are used in flights and have valid coordinates
            return Airport::whereIn('id', $usedAirportIds)
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->whereNotNull('iata_code')
                ->select([
                    'id',
                    'name',
                    'iata_code',
                    'icao_code',
                    'latitude',
                    'longitude',
                    'city',
                    'country_id',
                    'handling_airport',
                ])
                ->with('country:id,name')
                ->get()
                ->map(function ($airport) {
                    return [
                        'id' => $airport->id,
                        'name' => $airport->name,
                        'iata_code' => $airport->iata_code,
                        'icao_code' => $airport->icao_code,
                        'city' => $airport->city,
                        'country' => $airport->country->name ?? '',
                        'latitude' => (float) $airport->latitude,
                        'longitude' => (float) $airport->longitude,
                        'handling_airport' => $airport->handling_airport,
                    ];
                });
        });

        $latlong = $this->getCountryCoordinates();
        $code = ClientConfiguration::first()->value('country_code');

        return view('pages.apps.airport-map-view.index-new', compact('latlong', 'today', 'airports', 'country_name', 'allAirports', 'code'));
    }

    /**
     * Get map data for AJAX requests
     */
    // public function getMapData(Request $request)
    // {
    //     $dateParam = $request->date;
    //     $airportId = $request->airport_id;
    //     $today = Carbon::today()->toDateString();

    //     if (empty($dateParam) || Carbon::parse($dateParam)->toDateString() === $today) {
    //         $now = Carbon::now();
    //     } else {
    //         $now = Carbon::parse($dateParam);
    //     }

    //     $date = $now->toDateString();

    //     // Cache handling airports for 24 hours since this rarely changes
    //     $h_airports = Cache::remember('h_airports_static', 86400, function () {
    //         return Airport::where('handling_airport', 1)->pluck('id')->toArray();
    //     });

    //     // Build flights query with optional airport filtering
    //     $query = DB::table('flights')
    //         ->whereDate('scheduled_departure_time', $date)
    //         ->whereDate('scheduled_arrival_time', $date);


    //     // If airport_id is provided and not 'all', filter by specific airport
    //     if (!empty($airportId) && $airportId !== 'all') {

    //         $query->where(function ($q) use ($airportId) {
    //             $q->where('departure_airport_id', $airportId)
    //               ->orWhere('arrival_airport_id', $airportId);
    //         });
    //     } else {

    //         // Default behavior: filter by handling airports
    //         $query->where(function ($q) use ($h_airports) {
    //             $q->whereIn('departure_airport_id', $h_airports)
    //               ->orWhereIn('arrival_airport_id', $h_airports);
    //         });
    //     }

    //     $flights_id = $query->pluck('id')->toArray();

    //     // dd($flights_id);

    //     $timelineData = $this->getTimelineData($request, $flights_id);
    //     $loginLocations = json_decode($timelineData->getContent(), true)['jsonData'];

    //     return response()->json([
    //         'success' => true,
    //         'data' => $loginLocations
    //     ]);
    // }
    public function CurrentgetMapData(Request $request)
    {
        $dateParam = $request->date;
        $airportId = $request->airport_id;
        $today = Carbon::today()->toDateString();

        if (empty($dateParam) || Carbon::parse($dateParam)->toDateString() === $today) {
            $now = Carbon::now();
        } else {
            $now = Carbon::parse($dateParam);
        }

        $date = $now->toDateString();

        // Define ranges
        $departureStart = Carbon::parse($date)->subDay()->startOfDay(); // 1 day before
        $departureEnd = Carbon::parse($date)->endOfDay();             // end of current date
        $arrivalStart = Carbon::parse($date)->startOfDay();           // start of current date
        $arrivalEnd = Carbon::parse($date)->addDay()->endOfDay();   // 1 day after

        // Cache handling airports for 24 hours
        $h_airports = Cache::remember('h_airports_static', 86400, function () {
            return Airport::where('handling_airport', 1)->pluck('id')->toArray();
        });

        // Build flights query with optional airport filtering
        $query = DB::table('flights')
            ->whereBetween('scheduled_departure_time', [$departureStart, $departureEnd])
            ->whereBetween('scheduled_arrival_time', [$arrivalStart, $arrivalEnd]);

        // If airport_id is provided and not 'all', filter by specific airport
        if (!empty($airportId) && $airportId !== 'all') {
            $query->where(function ($q) use ($airportId) {
                $q->where('departure_airport_id', $airportId)
                    ->orWhere('arrival_airport_id', $airportId);
            });
        } else {
            // Default: filter by handling airports
            $query->where(function ($q) use ($h_airports) {
                $q->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            });
        }

        $flights_id = $query->pluck('id')->toArray();

        $timelineData = $this->getTimelineData($request, $flights_id);
        $loginLocations = json_decode($timelineData->getContent(), true)['jsonData'];

        // Apply additional filtering for live map data
        $todayDate = Carbon::now();
        $formattedToday = $todayDate->toDateString();

        $filteredData = array_filter($loginLocations, function ($point) use ($formattedToday, $todayDate) {
            // Parse flight times
            $flightDepartureTime = Carbon::parse($point['flight_departure_time']);
            $flightArrivalTime = Carbon::parse($point['flight_arrival_time']);

            // Get formatted date from flight departure time
            $formattedDate = $flightDepartureTime->toDateString();

            // Apply filtering conditions:
            // 1. formattedDate === today
            // 2. point.flight_departure_time <= todayDate
            // 3. point.flight_arrival_time >= todayDate
            return $formattedDate === $formattedToday &&
                $flightDepartureTime->lte($todayDate) &&
                $flightArrivalTime->gte($todayDate);
        });

        // Re-index the array to maintain proper JSON structure
        $filteredData = array_values($filteredData);

        return response()->json([
            'success' => true,
            'data' => $filteredData
        ]);
    }
    public function getMapData(Request $request)
    {
        $dateParam = $request->date;
        $airportId = $request->airport_id;
        $today = Carbon::today()->toDateString();

        if (empty($dateParam) || Carbon::parse($dateParam)->toDateString() === $today) {
            $now = Carbon::now();
        } else {
            $now = Carbon::parse($dateParam);
        }

        $date = $now->toDateString();

        // Define ranges
        $departureStart = Carbon::parse($date)->subDay()->startOfDay(); // 1 day before
        $departureEnd = Carbon::parse($date)->endOfDay();             // end of current date
        $arrivalStart = Carbon::parse($date)->startOfDay();           // start of current date
        $arrivalEnd = Carbon::parse($date)->addDay()->endOfDay();   // 1 day after

        // Cache handling airports for 24 hours
        $h_airports = Cache::remember('h_airports_static', 86400, function () {
            return Airport::where('handling_airport', 1)->pluck('id')->toArray();
        });

        // Build flights query with optional airport filtering
        $query = DB::table('flights')
            ->whereBetween('scheduled_departure_time', [$departureStart, $departureEnd])
            ->whereBetween('scheduled_arrival_time', [$arrivalStart, $arrivalEnd]);

        // If airport_id is provided and not 'all', filter by specific airport
        if (!empty($airportId) && $airportId !== 'all') {
            $query->where(function ($q) use ($airportId) {
                $q->where('departure_airport_id', $airportId)
                    ->orWhere('arrival_airport_id', $airportId);
            });
        } else {
            // Default: filter by handling airports
            $query->where(function ($q) use ($h_airports) {
                $q->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            });
        }

        $flights_id = $query->pluck('id')->toArray();

        $timelineData = $this->getTimelineData($request, $flights_id);
        $loginLocations = json_decode($timelineData->getContent(), true)['jsonData'];

        return response()->json([
            'success' => true,
            'data' => $loginLocations
        ]);
    }

    public function getTimelineData(Request $request, $flights_id)
    {

        $h_airports = Cache::remember('h_airports', 3600, function () {
            return Airport::where('handling_airport', 1)->pluck('id')->toArray();
        });

        // $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate = Carbon::now();
        $startOfDay = $currentDate->startOfDay();
        $endOfDay = $currentDate->endOfDay();
        $startDate = Carbon::parse($request->get('start_date', $startOfDay));
        $endDate = Carbon::parse($request->get('end_date', $endOfDay));
        $airline_id = $request->get('airline');
        $airport_id = $request->get('airport_id');

        // Filter flights by selected airport if airport_id is provided - OPTIMIZED BULK QUERY
        if ($airport_id && $airport_id != 'all') {
            $filtered_flights = DB::table('flights')
                ->whereIn('id', $flights_id)
                ->where(function ($query) use ($airport_id) {
                    $query->where('departure_airport_id', $airport_id)
                        ->orWhere('arrival_airport_id', $airport_id);
                })
                ->pluck('id')
                ->toArray();
            $flights_id = $filtered_flights;
        }


        $date = Carbon::parse($request->date)->toDateString();
        $flightSchedules = FlightSequences::with([
            'flight' => function ($query) {
                $query->select('id', 'scheduled_departure_time', 'scheduled_arrival_time', 'departure_airport_id', 'arrival_airport_id', 'aircraft_id', 'airline_id', 'call_sign', 'status', 'cancellation_reason', 'created_by_email', 'update_atd', 'update_ata', 'std', 'ptd', 'etd', 'atd', 'etot', 'sta', 'pta', 'eta', 'ata', 'abn', 'tdn', 'pax_a_actual', 'pax_c_actual', 'pax_w_actual', 'pax_y_actual', 'pax_inf_actual', 'baggage_pcs', 'pax_mvt_total');
            },
            'flight.flightdelays',
            'flight.airline:id,flag_mvt_ldm',
            'departureAirport:id,icao_code,iata_code,handling_airport,latitude,longitude',
            'arrivalAirport:id,icao_code,iata_code,handling_airport,latitude,longitude',
            'airline:id,name,iata,icao,picture,mobile_logo',
            'aircraft:id,name,iata_code,icao_code,airline_id',
            'aircraft.aircraftType:id,icao',
            'flightPosition:id,flight_id,lat,lon,fr24_id,label,ac_type,route,reg,callsign,flight,operator,schd_from,schd_to,last_updated_date'
        ])
            ->whereIn('flight_id', $flights_id)

            ->whereHas('flight')
            ->whereHas('airline')
            ->whereHas('flightPosition')
            ->orderBy('airline_id')
            ->orderBy('row')
            ->orderBy('column')
            ->get();

        // Get all waypoints for flights to draw complete roadmap - OPTIMIZED BULK QUERY
        $flightTrajectories = [];

        if (!empty($flights_id)) {
           // Single bulk query for all flight positions
            // $allPositions = DB::table('flight_positions')
            //     ->whereIn('flight_id', $flights_id)
            //     ->whereDate('last_updated_date', $date)
            //     ->whereNotNull('lat')
            //     ->whereNotNull('lon')
            //     ->orderBy('flight_id')
            //     ->orderBy('created_at')
            //     ->get(['flight_id', 'lat', 'lon', 'last_updated_date', 'schd_to', 'flight']);

            $allPositions = DB::table('flight_positions')
            ->join('flights', 'flight_positions.flight_id', '=', 'flights.id')
            ->whereIn('flight_positions.flight_id', $flights_id)
            ->whereColumn('flight_positions.last_updated_date', '>=', 'flights.scheduled_departure_time')
            ->whereColumn('flight_positions.last_updated_date', '<=', 'flights.scheduled_arrival_time')
            ->whereNotNull('flight_positions.lat')
            ->whereNotNull('flight_positions.lon')
            ->orderBy('flight_positions.flight_id')
            ->orderBy('flight_positions.created_at')
            ->get([
                'flight_positions.flight_id',
                'flight_positions.lat',
                'flight_positions.lon',
                'flight_positions.last_updated_date',
                'flight_positions.schd_to',
                'flight_positions.flight',
                'flights.scheduled_departure_time',
                'flights.scheduled_arrival_time',
            ]);
        
            // Group positions by flight_id
            $positionsByFlight = $allPositions->groupBy('flight_id');

            // Get all unique destination airports in one query
            $destinationAirports = [];
            $uniqueSchdTo = $allPositions->pluck('schd_to')->filter()->unique()->values();
            if ($uniqueSchdTo->isNotEmpty()) {
                $destinationAirports = DB::table('airports')
                    ->whereIn('iata_code', $uniqueSchdTo)
                    ->whereNotNull('latitude')
                    ->whereNotNull('longitude')
                    ->get(['iata_code', 'latitude', 'longitude'])
                    ->keyBy('iata_code');
            }

            foreach ($positionsByFlight as $flightId => $positions) {
                if ($positions->count() >= 1) {
                    // Store all waypoints for roadmap drawing
                    $waypoints = [];
                    foreach ($positions as $position) {
                        $waypoints[] = [
                            'lat' => (float) $position->lat,
                            'lon' => (float) $position->lon,
                            'flight' => $position->flight,
                            'last_updated_date' => Carbon::parse($position->last_updated_date)->format('H:i')
                        ];
                    }

                    // Calculate aircraft rotation for the last waypoint
                    $aircraftRotation = 0;
                    if (count($waypoints) >= 2) {
                        $secondLast = $waypoints[count($waypoints) - 2];
                        $last = $waypoints[count($waypoints) - 1];
                        $aircraftRotation = $this->calculateBearing(
                            $secondLast['lat'],
                            $secondLast['lon'],
                            $last['lat'],
                            $last['lon']
                        );
                    }

                    $schd_to = $positions->first()->schd_to;

                    // If aircraftRotation is 0, use schd_to airport to calculate bearing
                    if ($aircraftRotation == 0 && !empty($schd_to) && isset($destinationAirports[$schd_to])) {
                        $destinationAirport = $destinationAirports[$schd_to];
                        $currentPosition = $waypoints[count($waypoints) - 1];
                        $aircraftRotation = $this->calculateBearing(
                            $currentPosition['lat'],
                            $currentPosition['lon'],
                            (float) $destinationAirport->latitude,
                            (float) $destinationAirport->longitude
                        );
                    }

                    $flightTrajectories[$flightId] = [
                        'waypoints' => $waypoints,
                        'aircraft_position' => $waypoints[count($waypoints) - 1], // Last waypoint for aircraft
                        'aircraft_rotation' => $aircraftRotation,
                        'first' => $waypoints[0],
                        'latest' => $waypoints[count($waypoints) - 1]
                    ];
                }
            }
        }
        // dd($flightTrajectories);
        // Get airport coordinates for rotation calculation - OPTIMIZED
        $airportCoordinates = Cache::remember('airport_coordinates_optimized', 7200, function () {
            return Airport::whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->whereNotNull('iata_code')
                ->pluck('longitude', 'iata_code')
                ->map(function ($longitude) {
                    return (float) $longitude;
                })
                ->toArray();
        });

        // Get latest flight position dates in bulk to avoid N+1 queries
        $latestFlightPositionDates = [];
        if (!empty($flights_id)) {
            $latestDates = DB::table('flight_positions')
                ->select('flight_id', DB::raw('MAX(last_updated_date) as latest_date'))
                ->whereIn('flight_id', $flights_id)
                ->groupBy('flight_id')
                ->get()
                ->keyBy('flight_id');

            foreach ($latestDates as $flightId => $dateData) {
                $latestFlightPositionDates[$flightId] = $dateData->latest_date ? Carbon::parse($dateData->latest_date) : null;
            }
        }

        // Cache airline MVT LDM flags to avoid repeated queries
        $airlineMvtFlags = Cache::remember('airline_mvt_flags', 3600, function () {
            return DB::table('airline')->pluck('flag_mvt_ldm', 'id')->toArray();
        });

        // Pre-generate airline route URLs and asset URLs to avoid repeated calls
        $airlineRoutes = [];
        $airlineAssetUrls = [];
        $uniqueAirlines = $flightSchedules->pluck('airline')->unique('id')->filter();
        foreach ($uniqueAirlines as $airline) {
            $airlineRoutes[$airline->id] = route('admin.airline-list.index', ['id' => $airline->id, 'mode' => 'edit']);
            $airlineAssetUrls[$airline->id] = asset('storage/airline_img/' . $airline->picture);
        }

        // Pre-define constants and mappings
        $classMap = [
            1 => 'created_by_email',          // blue
            13 => 'edited_by_email',           // brown
            2 => 'manually_created',          // orange
            0 => 'available',                 // black
            3 => 'edited',                    // purple
            4 => 'on_time',                   // green
            5 => 'delayed',                   // red
            6 => 'et_delayed',                // light_brown
            7 => 'on_time-delayed',           // green-red
            8 => 'on_time-et_delayed',        // green-light_brown
            9 => 'delayed-on_time',           // red-green
            10 => 'et_delayed-on_time',        // light_brown-green
            11 => 'et_delayed-available',      // brown-black
            12 => 'available-et_delayed',      // black-brown
            14 => 'available-on_time',         // black-green
            15 => 'on_time-available',         // green-black
            16 => 'et_delayed-on_time',
            17 => 'on_time-et_delayed',
            18 => 'available-delayed',
            19 => 'delayed-available',
            20 => 'on_time-edited_by_email',
            21 => 'edited_by_email-on_time',
            22 => 'delayed-edited_by_email',
            23 => 'edited_by_email-delayed',
            24 => 'delayed-et_on_time',
            25 => 'et_on_time-delayed',
            26 => 'diversion',
        ];

        $statusClassMap = [
            'Cancelled' => 'cancelled',
        ];

        $data = [];

        foreach ($flightSchedules as $schedule) {

            $flight_departure_time = $schedule->flight->scheduled_departure_time;
            $flight_arrival_time = $schedule->flight->scheduled_arrival_time;

            $airline = $schedule->airline;
            $flight = $schedule->flight;
            // Early null checks
            if (!$airline || !$flight)
                continue;

            $airline_picture = $airline->picture ?? '';
            $airline_lata = $airline->iata ?? '';
            $airline_name = $airline->name ?? '';
            $mobile_logo = $airline->mobile_logo ?? '';

            // Parse times once
            $departureTime = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime = Carbon::parse($schedule->scheduled_arrival_time);

            // Build datetime arrays
            $start_datetime = [
                (string) $departureTime->year,
                $departureTime->month - 1,
                (string) $departureTime->day,
                (string) $departureTime->hour,
                $departureTime->minute,
                0
            ];
            $end_datetime = [
                (string) $arrivalTime->year,
                $arrivalTime->month - 1,
                (string) $arrivalTime->day,
                (string) $arrivalTime->hour,
                $arrivalTime->minute,
                0
            ];

            // Extract basic info
            $departureAirport = $schedule->departureAirport?->iata_code ?? '';
            $arrivalAirport = $schedule->arrivalAirport?->iata_code ?? '';
            $flight_info = $schedule->flight_info;
            $aircraft_regisration = $flight->aircraft?->name ?? '';
            $aircraft_type_icao = $flight->aircraftType?->icao ? '(' . $flight->aircraftType->icao . ')' : '&nbsp;';

            // Determine handling airport info
            $isDepartureHandling = $schedule->departureAirport?->handling_airport === 1;
            $isArrivalHandling = $schedule->arrivalAirport?->handling_airport === 1;

            $departure_class = $isDepartureHandling ? 'handling_station' : '';
            $arrival_class = $isArrivalHandling ? 'handling_station' : '';
            $HAFirstLetter = $isDepartureHandling ? $departureAirport : ($isArrivalHandling ? $arrivalAirport : '');

            // Blue blink indicators
            $depBlueBlink = $flight->update_atd ? "&nbsp;<div class='custom-spinner' role='status'><span class='visually-hidden'>Loading...</span></div>" : "";
            $arrBlueBlink = $flight->update_ata ? "<div class='custom-spinner' role='status'><span class='visually-hidden'>Loading...</span></div>&nbsp;" : "";

            // Determine class name
            $createdByEmail = $flight->created_by_email;
            $status = $flight->status;
            $cancellationReason = $flight->cancellation_reason;

            $className = $classMap[$createdByEmail] ?? 'created_by_email';
            if (isset($statusClassMap[$status])) {
                $className = $statusClassMap[$status];
            }

            $tooltip_cross_class = "";
            if ($status === 'Cancelled' && $cancellationReason === 'By Crawler') {
                $className .= ' cross-background';
                $tooltip_cross_class = "cross-background";
            }

            $sort_order = $HAFirstLetter . $schedule->row;

            // Use bulk-loaded last_updated_date to avoid N+1 queries
            $last_updated_date = $latestFlightPositionDates[$flight->id] ?? null;

            // Process timing information and delays
            $timingData = $this->processFlightTimings($flight, $h_airports, $last_updated_date);
            $delayTime = $timingData['delayTime'];
            $delay_color = $timingData['delay_color'];
            $tooltip_timings = $timingData['tooltip_timings'];

            // Process delay codes
            $delays_html = $this->processDelayData($flight->flightdelays, $delayTime, $delay_color);
            // dd( $delays_html);
            // Process passenger data with cached airline flags
            $paxData = $this->processPaxData($flight, $airlineMvtFlags);
            $pax_tooltip = $paxData['pax_tooltip'];
            $total_bags = $paxData['total_bags'];

            // Build tooltip HTML
            $tooltip_html = $this->buildTooltipHtml([
                'tooltip_cross_class' => $tooltip_cross_class,
                'airline_picture' => $airline_picture,
                'airline_asset_url' => $airlineAssetUrls[$airline->id] ?? asset('storage/airline_img/' . $airline_picture),
                'flight_info' => $flight_info,
                'call_sign' => $flight->call_sign ?? '-',
                'departureAirport' => $departureAirport,
                'arrivalAirport' => $arrivalAirport,
                'aircraft_regisration' => $aircraft_regisration,
                'aircraft_type_icao' => $aircraft_type_icao,
                'tooltip_timings' => $tooltip_timings,
                'delays_html' => $delays_html,
                'pax_tooltip' => $pax_tooltip,
                'total_bags' => $total_bags
            ]);

            $tooltip_html_2 = $this->buildTooltipHtml2([
                'tooltip_cross_class' => $tooltip_cross_class,
                'airline_picture' => $airline_picture,
                'flight_info' => $flight_info,
                'call_sign' => $flight->call_sign ?? '-',
                'departureAirport' => $departureAirport,
                'arrivalAirport' => $arrivalAirport,
                'aircraft_regisration' => $aircraft_regisration,
                'aircraft_type_icao' => $aircraft_type_icao,
                'tooltip_timings' => $tooltip_timings,
                'delays_html' => $delays_html,
                'pax_tooltip' => $pax_tooltip,
                'total_bags' => $total_bags,
                'airline_lata' => $airline_lata,
                'mobile_logo' => $mobile_logo,
                'last_updated_date' => $last_updated_date
            ]);


            // Determine content based on flight duration
            $differenceInMinutes = $departureTime->diffInMinutes($arrivalTime);
            $content = $this->buildFlightContent([
                'flight_id' => $flight->id,
                'tooltip_html' => $tooltip_html,
                // 'tooltip_html_2' => $tooltip_html_2,
                'differenceInMinutes' => $differenceInMinutes,
                'flight_info' => $flight_info,
                'departureAirport' => $departureAirport,
                'arrivalAirport' => $arrivalAirport,
                'departure_class' => $departure_class,
                'arrival_class' => $arrival_class,
                'depBlueBlink' => $depBlueBlink,
                'arrBlueBlink' => $arrBlueBlink,
                'aircraft_regisration' => $aircraft_regisration,
                'aircraft_type_icao' => $aircraft_type_icao
            ]);
            // dd($tooltip_html_2);
            $data[] = [
                'tooltip_html_2' => $tooltip_html_2,
                'flight_position' => $schedule->flightPosition,
                'flight_trajectory' => $flightTrajectories[$flight->id] ?? null,
                'airport_coordinates' => $airportCoordinates,
                'start_date' => $start_datetime,
                'end_date' => $end_datetime,
                'group' => "<a data-airline='{$airline_name}' data-num='{$sort_order}' target='_blank' href='" . ($airlineRoutes[$airline->id] ?? '#') . "'><img class='flight-watch-airline-logo' src='" . ($airlineAssetUrls[$airline->id] ?? asset('storage/airline_img/' . $airline_picture)) . "' alt='{$airline_name}'/></a>",
                'className' => $className,
                'content' => $content,
                'flight_departure_time' => $flight_departure_time,
                'flight_arrival_time' => $flight_arrival_time,
                'std' => formatTimestamps($flight->std),
                'ptd' => formatTimestamps($flight->ptd),
                'etd' => formatTimestamps($flight->etd),
                'atd' => formatTimestamps($flight->atd),
                'etot' => formatTimestamps($flight->etot),
                'sta' => formatTimestamps($flight->sta),
                'pta' => formatTimestamps($flight->pta),
                'eta' => formatTimestamps($flight->eta),
                'ata' => formatTimestamps($flight->ata),
                'abn' => formatTimestamps($flight->abn),
                'tdn' => formatTimestamps($flight->tdn)
            ];
        }

        return response()->json([
            'jsonData' => $data,
            'success' => true
        ]);
    }
    public function getCountryCoordinates()
    {
        // Cache country coordinates for 24 hours since they rarely change
        return Cache::remember('country_coordinates', 86400, function () {
            $code = ClientConfiguration::first()->value('country_code') ?? 'DE';
            if ($code == "GD") {
                $zoom = 6;
            } else {
                $zoom = 5;
            }

            // Special case for ASG instance
            $currentUrl = config('app.url');
            if ($currentUrl === 'https://asg.avsysdev.com') {
                return [
                    'lat' => 18.000760924692003,
                    'lng' => -72.35256138572521,
                    'zoom' => 5
                ];
            }

            $response = Http::get("https://restcountries.com/v3.1/alpha/{$code}");
            if ($response->successful() && isset($response[0]['latlng'])) {
                $latlng = $response[0]['latlng'];
                return [
                    'lat' => $latlng[0],
                    'lng' => $latlng[1],
                    'zoom' => $zoom
                ];
            }

            return [
                'lat' => 51.1657,
                'lng' => 10.4515,
                'zoom' => 5
            ];
        });
    }


    private function processDelayData($flight_delays_master, $delayTime, $delay_color)
    {
        $delays_html = "";

        if ($flight_delays_master->isNotEmpty()) {
            $delay_code_array = [];
            if (count($flight_delays_master) > 1) {
                $flight_delays = "";
                foreach ($flight_delays_master as $key => $flight_delay) {
                    if ($key == 0) {
                        $flight_delays .= $flight_delay->delay_type;
                    }
                    if (!in_array($flight_delay->delay_code, $delay_code_array) && count($delay_code_array) < 3) {
                        $delay_code_array[] = $flight_delay->delay_code;
                        $flight_delays .= '/' . $flight_delay->delay_code;
                    }
                }
                if (!empty($delayTime)) {
                    $delayTime = '<span class="' . $delay_color . '"> ' . $delayTime . "</span>";
                }
                // $delays_html .= '<div class="text-danger">' . $flight_delays . $delayTime . '</div>';
                $delays_html .= '<div class="text-danger">' . $delayTime . '</div>';
            } else {
                if (!empty($delayTime)) {
                    $delayTime = "<span> " . $delayTime . "</span>";
                }
                foreach ($flight_delays_master as $flight_delay) {
                    // $delays_html .= '<div class="text-danger">' . $flight_delay->delay_type . $flight_delay->delay_code . '/' . $flight_delay->delay_date . $delayTime . '</div>';
                    $delays_html .= '<div class="text-danger">' . $delayTime . '</div>';

                }
            }
        }

        return $delays_html;
    }

    private function processPaxData($flight, $airlineMvtFlags = [])
    {
        $total_value = 0;
        $total_bags = 0;
        $total_value_inf = 0;

        // Process sector LDM data
        if (!empty($flight->sector_ldm) && $flight->sector_ldm != '-') {
            foreach ($flight->sector_ldm as $item) {
                $total_value += is_numeric($item->pax_a_actual) ? $item->pax_a_actual : 0;
                $total_value += is_numeric($item->pax_c_actual) ? $item->pax_c_actual : 0;
                $total_value += is_numeric($item->pax_w_actual) ? $item->pax_w_actual : 0;
                $total_value += is_numeric($item->pax_y_actual) ? $item->pax_y_actual : 0;
                $total_value_inf += is_numeric($item->pax_inf_actual) ? $item->pax_inf_actual : 0;
                $total_bags += is_numeric($item->baggage_pcs) ? $item->baggage_pcs : 0;
            }
        }

        // Add flight direct data
        $total_value += is_numeric($flight->pax_a_actual) ? $flight->pax_a_actual : 0;
        $total_value += is_numeric($flight->pax_c_actual) ? $flight->pax_c_actual : 0;
        $total_value += is_numeric($flight->pax_w_actual) ? $flight->pax_w_actual : 0;
        $total_value += is_numeric($flight->pax_y_actual) ? $flight->pax_y_actual : 0;
        $total_value_inf += is_numeric($flight->pax_inf_actual) ? $flight->pax_inf_actual : 0;
        $total_bags += is_numeric($flight->baggage_pcs) ? $flight->baggage_pcs : 0;

        // Build PAX tooltip using cached airline flags
        $pax_tooltip = '';
        $airlineFlagMvtLdm = $airlineMvtFlags[$flight->airline_id] ?? ($flight->airline?->flag_mvt_ldm ?? 0);

        if ($airlineFlagMvtLdm == 1) {
            $pax_tooltip = 'PAX: ' . $flight->pax_mvt_total . ' + ' . $flight->pax_inf_actual . ' INF';
        } else {
            if ($total_value > 0 || $total_value_inf > 0) {
                $pax_tooltip = 'PAX: ' . $total_value;
                $pax_tooltip .= ' + ' . ($total_value_inf ?? 0) . ' INF';
            }
        }

        $pax_tooltip = '<div class="pax-tooltip" style="font-size: 10px;">' . $pax_tooltip . '</div>';
        return [
            'pax_tooltip' => $pax_tooltip,
            'total_bags' => $total_bags
        ];
    }
    private function buildTooltipHtml($data)
    {

        $aircraft_info = '';
        if ($data['aircraft_regisration']) {
            $aircraft_info .= $data['aircraft_regisration'] . " | ";
        }
        $aircraft_info .= str_replace(['(', ')'], ['', ''], $data['aircraft_type_icao']);

        $bags_info = !empty($data['total_bags']) ? 'BAGS: ' . $data['total_bags'] . ' PCs' : '';

        $aircraft_info_data = '<div class="fs-8 py-0 ' . $data['tooltip_cross_class'] . '">
                    <img src="' . ($data['airline_asset_url'] ?? asset('/storage/airline_img/' . $data['airline_picture'])) . '" class="w-60px mt-n1 mb-2" alt="" /><br>
                    <div class="fs-9 w-150px ms-2">' . $data['flight_info'] . ' | ' . $data['call_sign'] . '</div>
                    <div class="fs-9 w-150px ms-2"> ' . $data['departureAirport'] . '<img src="' . asset('assets/media/1.png') . '" class="w-20px mx-3" alt="" /> ' . $data['arrivalAirport'] . '</div>
                    <div class="fs-9 w-150px ms-2"> ' . $aircraft_info . '
                    <br>' . $data['tooltip_timings'] . '<br>' . $data['delays_html'] . '</div>
                    <div class="fs-9 text-nowrap">' . $data['pax_tooltip'] . '</div>
                    <div class="fs-9 text-nowrap">' . $bags_info . '</div>
                    <!--PCL : 1WCHS | 1VIP | 1UMNR-->
                  </div>';

        return $aircraft_info_data;
    }
    private function buildTooltipHtml2($data)
    {

        $aircraft_info = '';
        if (!empty($data['aircraft_regisration'])) {
            $aircraft_info .= $data['aircraft_regisration'] . " | ";
        }
        $aircraft_info .= str_replace(['(', ')'], ['', ''], $data['aircraft_type_icao']);
        $bags_info = !empty($data['total_bags']) ? 'BAGS: ' . $data['total_bags'] . ' PCs' : '';

        // Extract ETA time value for prominent display
        $eta_display = '';
        if (strpos($data['tooltip_timings'], 'ETA') !== false) {
            // Extract the ETA time value without HTML tags
            preg_match('/ETA\s*<span[^>]*>([^<]+)<\/span>/', $data['tooltip_timings'], $matches);
            if (!empty($matches[1])) {
                $eta_time = trim($matches[1]);
                $eta_display = ' <span class="eta-badge text-red" style="font-size: 8px;">EA ' . $eta_time . '</span>';
            }
        }
        $imageHtml = '';
        if (!empty($data['mobile_logo'])) {
            $imageHtml = "<img src=\"storage/airline_img/{$data['mobile_logo']}\" class=\"w-15px h-15px mt-n1 mx-1\" alt=\"\" style=\"flex-shrink: 0;\" />";
        }

        // Main flight info HTML
        $flightInfoHtml = '<div class="fs-8 pt-1 ps-1 last_updated_date_class' . $data['tooltip_cross_class'] . '">
                    <div class="flight-info-section d-flex align-items-center">
                    ' . $imageHtml . '
                    <div style="font-size: 8px; font-weight: 300; line-height: 1.1;">
                    <div class="mb-0 text-start">' . $data['flight_info'] . '</div>
                            <div class="mb-0 text-start">' . $data['departureAirport'] . '-' . $data['arrivalAirport'] . '</div>
                            <div class="mb-0 text-start">' . $eta_display . '</div>
                            <div class="mb-0 text-end fs-10"><i>Updated: ' . $data['last_updated_date']->format('H:i') . '</i></div>
                        </div>
                    </div>
                </div>';

        // dd($flightInfoHtml);
        // Add baggage info as separate element if available
        // if (!empty($bags_info)) {
        //     $flightInfoHtml .= ' ' . $bags_info;
        // }

        return $flightInfoHtml;
    }


    private function buildFlightContent($data)
    {
        if ($data['differenceInMinutes'] <= 60) {
            return "<div id='flight-{$data['flight_id']}' class='row fw-flight-item context-menu-one' onclick='openModal({$data['flight_id']}) ' data-bs-toggle='tooltip' data-bs-html='true' title='" . $data['tooltip_html'] . "'>
                        <div class='col-sm-12 flightStandard'>
                            <span style='width:100%;text-align:center'>
                                <div class=''>{$data['flight_info']}</div>
                            </span>
                        </div>
                     </div>";
        } else {
            return "<div id='flight-{$data['flight_id']}' class='row fw-flight-item context-menu-one' role='button' tabindex='0' onclick='openModal({$data['flight_id']})' data-bs-toggle='tooltip' data-bs-html='true' title=\"" . e($data['tooltip_html']) . "\"><span class='flight_number_box_left {$data['departure_class']}'>{$data['departureAirport']}{$data['depBlueBlink']}</span><span class='flight_number_box_center'><div class='flight_info_top'>{$data['flight_info']}</div><div class='flight_info_bottom'>{$data['aircraft_regisration']}{$data['aircraft_type_icao']}</div></span><span class='flight_number_box_right {$data['arrival_class']}'>{$data['arrBlueBlink']}{$data['arrivalAirport']}</span></div>";
        }
    }
    private function processFlightTimings($flight, $h_airports, $last_updated_date)
    {
        $delayTime = "";
        $delay_color = "";
        $tooltip_timings = "";

        // Cache formatted timestamps to avoid repeated calls
        $formattedTimestamps = [];
        $timestampFields = ['std', 'atd', 'etd', 'ptd', 'sta', 'ata', 'eta', 'pta'];
        foreach ($timestampFields as $field) {
            if ($flight->$field && $flight->$field != "--") {
                $formattedTimestamps[$field] = formatTimestamps($flight->$field);
            }
        }

        if (in_array($flight->departure_airport_id, $h_airports)) {
            // Departure airport handling
            if (isset($formattedTimestamps['std'])) {
                $tooltip_timings .= 'STD <span class="fixed-style" style="color: black; font-size: 10px">' . $formattedTimestamps['std']['day_time'] . '</span> ';
            }

            if (isset($formattedTimestamps['atd'])) {
                $text_clr_class = "";
                if (isset($formattedTimestamps['std'])) {
                    $stdC = Carbon::createFromTimeString($formattedTimestamps['std']['time']);
                    $atdC = Carbon::createFromTimeString($formattedTimestamps['atd']['time']);
                    if ($atdC->greaterThan($stdC)) {
                        $delayTime = $stdC->diff($atdC)->format('%H:%I');
                        $delay_color = "text-danger";
                        $text_clr_class = "text-danger";
                    } elseif ($atdC->lessThan($stdC)) {
                        $delay_color = "text-success";
                        $text_clr_class = "text-success";
                        $delayTime = $stdC->diff($atdC)->format('%H:%I');
                    }
                }
                $tooltip_timings .= '| <span class="' . $text_clr_class . '">ATD <span class="fixd_style" style="color: black; font-size: 10px">' . $formattedTimestamps['atd']['day_time'] . '</span></span>';
            } elseif (isset($formattedTimestamps['etd'])) {
                $tooltip_timings .= '| <span class="text-warning">ETD <span class="fixd_style" style="color: black; font-size: 10px">' . $formattedTimestamps['etd']['day_time'] . '</span></span>';
            } elseif (isset($formattedTimestamps['ptd'])) {
                $tooltip_timings .= '| PTD <span class="fixd_style" style="color: black; font-size: 10px">' . $formattedTimestamps['ptd']['day_time'] . '</span>';
            } elseif (isset($formattedTimestamps['sta'])) {
                $tooltip_timings .= '| STA <span class="fixd_style" style="color: black; font-size: 10px">' . $formattedTimestamps['sta']['day_time'] . '</span>';
            }
        } elseif (in_array($flight->arrival_airport_id, $h_airports)) {
            // Arrival airport handling
            if (isset($formattedTimestamps['sta'])) {
                $tooltip_timings .= 'STA <span class="fixd_style" style="color: black; font-size: 10px">' . $formattedTimestamps['sta']['day_time'] . '</span> ';
            }

            if ($flight->ata && $flight->ata != "--") {
                $text_clr_class = "";
                if ($flight->sta && $flight->sta != "--") {
                    $staC = Carbon::createFromTimeString(formatTimestamps($flight->sta)['time']);
                    $ataC = Carbon::createFromTimeString(formatTimestamps($flight->ata)['time']);
                    $delayTime = $staC->diff($ataC)->format('%H:%I');

                    if ($ataC->greaterThan($staC)) {
                        $delay_color = 'text-danger';
                        $text_clr_class = 'text-danger';
                    } else {
                        if ($delayTime != '00:00') {
                            $delay_color = 'text-success';
                            $text_clr_class = 'text-success';
                        } else {
                            $delayTime = '';
                        }
                    }
                }
                $tooltip_timings .= '| <span class="' . $text_clr_class . '">ATA <span style="font-size: 10px">' . formatTimestamps($flight->ata)['day_time'] . '</span></span>';
            } elseif ($flight->eta && $flight->eta != "--") {
                if ($flight->sta && $flight->sta != "--") {
                    $staC = Carbon::createFromTimeString(formatTimestamps($flight->sta)['time']);
                    $etaC = Carbon::createFromTimeString(formatTimestamps($flight->eta)['time']);
                    $delayTime = $staC->diff($etaC)->format('%H:%I');

                    if ($etaC->greaterThan($staC)) {
                        $delay_color = 'text-danger';
                    } else {
                        if ($delayTime != '00:00') {
                            $delay_color = 'text-success';
                        } else {
                            $delayTime = '';
                        }
                    }
                }
                $tooltip_timings .= '| <span class="text-warning">ETA <span class="fixd_style" style="color: black; font-size: 10px">' . formatTimestamps($flight->eta)['day_time'] . '</span></span>';
            } elseif ($flight->pta && $flight->pta != "--") {
                $tooltip_timings .= '| PTA <span class="fixd_style" style="color: black; font-size: 10px">' . formatTimestamps($flight->pta)['day_time'] . '</span>';
            } else {
                $tooltip_timings = "";
                if ($flight->std && $flight->std != "--") {
                    $tooltip_timings .= 'STD <span class="fixd_style" style="color: black; font-size: 10px">' . formatTimestamps($flight->std)['day_time'] . '</span> ';
                }
                if ($flight->sta && $flight->sta != "--") {
                    $tooltip_timings .= '| STA <span class="fixd_style" style="color: black; font-size: 10px">' . formatTimestamps($flight->sta)['day_time'] . '</span>';
                }
            }
        }

        // Append last update time to tooltip if available
        if ($last_updated_date && $last_updated_date != "--") {
            // $tooltip_timings .= '<span style="position: absolute; bottom: -4px; right: 5px; font-size: 9px; color: grey; padding: 3px 6px; border-radius: 4px; z-index: 999;margin-top:5px">Last Updated: ' . $last_updated_date->format('H:i') . '</span>';
        }

        return [
            'delayTime' => $delayTime,
            'delay_color' => $delay_color,
            'tooltip_timings' => $tooltip_timings
        ];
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

    public function syncFromRemote()
    {
        $aircrafts = Aircraft::all();
        $types = AircraftType::all();
        return response()->json([
            'aircrafts_count' => count($aircrafts),
            'aircrafts_types_count' => count($types),
            'aircrafts' => $aircrafts,
            'aircraft_types' => $types
        ]);
    }

    public function syncFlightPosition()
    {
        // Join flight_positions with flights table to get flight information
        $flightsPositions = DB::table('flight_positions')
            ->leftJoin('flights', 'flight_positions.flight_id', '=', 'flights.id')
            ->select(
                'flight_positions.*',
                'flights.flight_info',
                'flights.flight_number_id',
                'flights.scheduled_arrival_time',
                'flights.scheduled_departure_time'
            )
            ->get();

        return response()->json([
            'flightspositions' => $flightsPositions
        ]);
    }


    public function syncFlightPositionData()
    {
        set_time_limit(0);

        $now = Carbon::now();
        $date = $now->toDateString(); // e.g., '2025-05-27'
        // ->whereDate('flight_datetime', $date)
        $flights = DB::table('flights')->orderBy('id', 'asc')->get();

        return response()->json([
            'flight_count' => count($flights),
            'flight' => $flights,
        ]);
    }

    public function dispatchFlightData()
    {
        SyncFlightDataJob::dispatch()->onQueue('update-flight-data');

        return response()->json(['message' => 'Flight sync job dispatched']);
    }

    public function dispatchSyncAircraftDataJob()
    {
        SyncAircraftDataJob::dispatch()->onQueue('update-aircraft-data');

        return response()->json(['message' => 'Aircraft sync job dispatched.']);
    }

    public function dispatchSyncFlightPositionJob()
    {
        SyncFlightPositionDataJob::dispatch()->onQueue('update-flight-position');
        return response()->json(['message' => 'Flight Position sync job dispatched.']);
    }

    /**
     * Calculate bearing between two geographical points
     */
    private function calculateBearing($lat1, $lon1, $lat2, $lon2)
    {
        $lat1 = deg2rad($lat1);
        $lat2 = deg2rad($lat2);
        $deltaLon = deg2rad($lon2 - $lon1);

        $y = sin($deltaLon) * cos($lat2);
        $x = cos($lat1) * sin($lat2) - sin($lat1) * cos($lat2) * cos($deltaLon);

        $bearing = atan2($y, $x);
        $bearing = rad2deg($bearing);

        return ($bearing + 360) % 360; // Normalize to 0-360 degrees
    }
}
