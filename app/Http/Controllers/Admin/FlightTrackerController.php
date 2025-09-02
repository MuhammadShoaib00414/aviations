<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Flight;
use Illuminate\Support\Carbon;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\FlightSequences;
use App\Models\Admin\FlightNumber;
use App\Models\Admin\Messages;
use App\Http\Resources\FlightWatchModalResource;
use App\Models\Admin\FlightDelays;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FlightTrackerController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {
        // Save User Page Visit Activity

        $module = Module::where('name', 'Flight Tracker')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('id', 'name', 'iata', 'icao')->where('active', 'Y')->get();
        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'name', 'iata_code', 'icao_code')->where('status', 'Active')->where('handling_airport', 1)->get();

        return view('pages.apps.flight-tracker.index', compact('airlines', 'airports'));
    }

    public function flightMessages(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $h_airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id')->toArray();
        $startDate          = Carbon::parse($request->get('start_date'));
        $endDate            = Carbon::parse($request->get('end_date'));

        $airline_id             =   $request->get('airline_id');
        $airport_id             =   $request->get('airport');
        $flight_no              =   $request->get("flight_no");

        $flight_messages    = [];

        $flightQuery    = Flight::whereIn('airline_id', $AuthEmployeeAirlineIds)->where(function ($query) use ($AuthEmployeeAirportIds) {
            $query->whereIn('departure_airport_id', $AuthEmployeeAirportIds)
                ->orWhereIn('arrival_airport_id', $AuthEmployeeAirportIds);
        })->with('departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->where('status', '!=', 'Remove')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->where(function ($query) use ($h_airports) {
                $query->where(function ($q) use ($h_airports) {
                    $q->whereIn('departure_airport_id', $h_airports)
                        ->whereNotNull('std');
                })
                    ->orWhere(function ($q) use ($h_airports) {
                        $q->whereIn('arrival_airport_id', $h_airports)
                            ->whereNotNull('sta');
                    });
            });

        if ($flight_no) {
            $flightQuery->whereIn('master_id', $flight_no);
        }

        if ($airline_id) {
            $flightQuery->whereIn('airline_id', $airline_id);
        }

        if ($airport_id) {
            $flightQuery    = $flightQuery->where(function ($query) use ($airport_id) {
                $query->whereIn('departure_airport_id', $airport_id)
                    ->orWhereIn('arrival_airport_id', $airport_id);
            });
        }

        $flightSchedules =  $flightQuery->get();

        foreach ($flightSchedules as $schedule) {

            $flightDatetime = Carbon::parse($schedule->flight_datetime);
            $departureTime  = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);
            $flight_info    = $schedule->flight_info;

            $temp_airline   = substr($flight_info, 0, 2);

            /// change EZ code to U2, Because flight_info EZY2197 / U22197 belong to EasyJet
            /// although EZ is the code of Evergreen International Airlines and Sun Air of Scandinavia
            if ($temp_airline === 'EZ' || $temp_airline === 'EJ') {
                $temp_airline = 'U2';
            }

            if ($airline_id > 0) {
                $airline = Airline::where('iata', $temp_airline)->whereIn('id', $airline_id)->where('active', 'Y')->first();
            } else {
                $airline = Airline::where('iata', $temp_airline)->where('active', 'Y')->first();
            }

            if (empty($airline)) {
                continue;
            }

            $airline_picture        = $airline_name = '';
            if ($airline) {
                $airline_picture    = $airline->picture ?? '';
                $airline_name       = $airline->name ?? '';
            }

            $sta                    = formatTimestamps($schedule->sta);
            $eta                    = formatTimestamps($schedule->eta);
            $ata                    = formatTimestamps($schedule->ata);
            $pta                    = formatTimestamps($schedule->pta);
            $std                    = formatTimestamps($schedule->std);
            $etd                    = formatTimestamps($schedule->etd);
            $atd                    = formatTimestamps($schedule->atd);
            $ptd                    = formatTimestamps($schedule->ptd);

            // Flight Messages format
            $message_type_count = Messages::select('message_type', 'is_arrival', DB::raw('COUNT(*) as count'))
                ->groupBy('message_type', 'is_arrival')
                ->where('flight_id', $schedule->id)
                ->get();

            $departureAirport   = $schedule->departureAirport?->iata_code ?? '';
            $arrivalAirport     = $schedule->arrivalAirport->iata_code ?? '';

            $flight_messages[]  = [
                'flight_id'             => $schedule->flight_id,
                'logo'                  => $airline_picture,
                'fltflt_no'             => $flight_info,
                'adep'              => $departureAirport,
                'ades'                => $arrivalAirport,
                'departure_date'        => formatTimestamps($departureTime),
                'arrival_date'          => formatTimestamps($arrivalTime),
                "message_type_count"    => $message_type_count,
                'eta'                   => $eta,
                'sta'                   => $sta,
                'pta'                   => $pta,
                'ata'                   => $ata,
                'etd'                   => $etd,
                'std'                   => $std,
                'ptd'                   => $ptd,
                'atd'                   => $atd,
            ];
        }
        return response()->json($flight_messages);
    }

    public function flightTrackerData(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $h_airports             = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('id')->toArray();

        // $currentDate            = Carbon::now();
        // $startOfDay             = $currentDate->startOfDay();
        // $endOfDay               = $currentDate->copy()->endOfDay();
        // $startDate              = Carbon::parse($request->get('start_date', $startOfDay));
        // $endDate                = Carbon::parse($request->get('end_date', $endOfDay));

        $currentDate            =   Carbon::now();
        $startOfDay             =   $currentDate->startOfDay();
        $endOfDay               =   $currentDate->copy()->endOfDay();

        $startDate              =   Carbon::parse($startOfDay);
        $endDate                =   Carbon::parse($endOfDay);
        if (!empty($request->start_date) && !empty($request->end_date)) {
            $startDate              =   Carbon::parse($request->start_date)->startOfDay();
            $endDate                =   Carbon::parse($request->end_date)->endOfDay();
        }

        $airline_id             =   $request->get('airline_id');
        $airport_id             =   $request->get('airport');
        $flight_no              =   $request->get("flight_no");

        $filter                 =   [
            "startDate" =>  $startDate,
            "endDate"   =>  $endDate,
            "airline_id" =>  $airline_id,
            "airport_id" =>  $airport_id,
            "flight_no" =>  $flight_no,
        ];

        $data                   = [];
        $departure_flights_all  = [];
        $arrival_flights_all    = [];
        $flights_all            = [];

        $fsQuery        = FlightSequences::whereIn('airline_id', $AuthEmployeeAirlineIds)->where(function ($query) use ($AuthEmployeeAirportIds) {
            $query->whereIn('departure_airport_id', $AuthEmployeeAirportIds)
                ->orWhereIn('arrival_airport_id', $AuthEmployeeAirportIds);
        })->with('flight', 'departureAirport', 'arrivalAirport', 'airline', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->whereHas('flight', function ($query) {
                $query->where('status', '!=', 'Remove');
            })
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            });

        if ($flight_no) {
            $fsQuery->whereHas('flight', function ($query) use ($flight_no) {
                $query->whereIn('master_id', $flight_no);
            });
        }

        if ($airline_id) {
            $fsQuery->whereIn('airline_id', $airline_id);
        }

        if ($airport_id) {
            $fsQuery    = $fsQuery->where(function ($query) use ($airport_id) {
                $query->whereIn('departure_airport_id', $airport_id)
                    ->orWhereIn('arrival_airport_id', $airport_id);
            });
        }

        $flights        = $fsQuery
            // ->orderBy('airline_id', 'ASC')
            ->orderByRaw("
                CASE
                    WHEN arrival_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_arrival_time
                    WHEN departure_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_departure_time
                    ELSE NULL
                END
            ")
            ->get();

        //DEPARTURE BEGIN
        $departure_flights = $flights;

        $departure_flights = $departure_flights->filter(function ($schedule) use ($h_airports) {
            return in_array($schedule->departure_airport_id, $h_airports);
        });

        foreach ($departure_flights as $schedule) {
            $flightDatetime = Carbon::parse($schedule->flight->flight_datetime);
            $departureTime  = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);

            if (!$departureTime->between($startDate, $endDate)) {
                continue;
            }

            $result = $this->tableRecords($filter, $h_airports, $schedule);
            if (count($result) > 0) {
                $departure_flights_all[] = $result;
            }
        }
        //DEPARTURE END

        //ARRIVAL BEGIN
        $arrival_flights = $flights;

        $arrival_flights = $arrival_flights->filter(function ($schedule) use ($h_airports) {
            return in_array($schedule->arrival_airport_id, $h_airports);
        });

        foreach ($arrival_flights as $schedule) {
            $flightDatetime = Carbon::parse($schedule->flight->flight_datetime);
            $departureTime  = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);

            if (!$arrivalTime->between($startDate, $endDate)) {
                continue;
            }

            $result = $this->tableRecords($filter, $h_airports, $schedule);
            if (count($result) > 0) {
                $arrival_flights_all[] = $result;
            }
        }
        //ARRIVAL END

        //ALL BEGIN
        $all_flights = $flights;

        foreach ($all_flights as $schedule) {
            $flightDatetime = Carbon::parse($schedule->flight->flight_datetime);
            $departureTime  = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);

            if (!$departureTime->between($startDate, $endDate)) {
                continue;
            }

            if (!$arrivalTime->between($startDate, $endDate)) {
                continue;
            }

            $result = $this->tableRecords($filter, $h_airports, $schedule);
            if (count($result) > 0) {
                $flights_all[] = $result;
            }
        }
        //ALL END

        $jsonData['flightTables']   = ["DEPARTURE" => $departure_flights_all, "ARRIVAL" => $arrival_flights_all, "ALL" => $flights_all];
        $jsonData['success']        = true;

        return response()->json($jsonData);
    }

    private function tableRecords($filter, $h_airports, $schedule)
    {
        $startDate  =  $filter['startDate'] ?? "";
        $endDate  =  $filter['endDate'] ?? "";
        $airline_id  =  $filter['airline_id'] ?? "";
        $airport_id  =  $filter['airport_id'] ?? "";

        $departureTime  = Carbon::parse($schedule->scheduled_departure_time);
        $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);

        $departureAirport      = $schedule->departureAirport?->iata_code;
        $arrivalAirport         = $schedule->arrivalAirport->iata_code ?? '';
        $flight_info            = $schedule->flight_info;
        $aircraft_regisration   = $schedule->flight?->aircraft?->name ?? '';
        if (!empty($aircraft_regisration)) {
            $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? '(' . $schedule->flight->aircraftType?->icao . ')' : '';
        } else {
            $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? $schedule->flight->aircraftType?->icao : '';
        }

        $arrival_class          = $schedule->arrivalAirport->handling_airport ?? '';
        $departure_class        = $schedule->departureAirport->handling_airport ?? '';

        $temp_airline = substr($flight_info, 0, 2);

        if ($temp_airline == 'EZ' || $temp_airline == 'EJ')
            $temp_airline = 'U2';

        if ($airline_id > 0)
            $airline = Airline::where('iata', $temp_airline)->whereIn('id', $airline_id)->where('active', 'Y')->first();
        else
            $airline = Airline::where('iata', $temp_airline)->where('active', 'Y')->first();

        if (empty($airline))
            return [];

        $airline_picture = $airline_name = '';
        $record_airline_id = $airline->id;
        if ($airline) {
            $airline_picture = $airline->picture ?? '';
            $airline_name = $airline->name ?? '';
        }


        //Pax
        $pax_string = "";
        $pax_total = 0;

        //Booked Pax Begin
        $booked_pax_string  =   "";
        $booked_pax_f_total   =   0;
        if (!empty($schedule->flight?->capacity_f) && $schedule->flight?->capacity_f != '-') {
            $booked_pax_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $booked_pax_total += is_numeric($item['pax_a_booked'])
                        ? $item['pax_a_booked']
                        : 0;
                }
            }

            if (!empty($schedule->flight?->pax_a_booked) && $schedule->flight?->pax_a_booked != '-') {
                $booked_pax_total += is_numeric($schedule->flight?->pax_a_booked) ? $schedule->flight?->pax_a_booked : 0;
            }

            if ($booked_pax_total > 0) {
                $booked_pax_f_total += $booked_pax_total;
                $booked_pax_string .= 'F' . $booked_pax_total . ' ';
            }
        }

        if (!empty($schedule->flight?->capacity_j) && $schedule->flight?->capacity_j != '-') {
            $booked_pax_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $booked_pax_total += is_numeric($item['pax_c_booked'])
                        ? $item['pax_c_booked']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_c_booked) && $schedule->flight?->pax_c_booked != '-') {
                $booked_pax_total += is_numeric($schedule->flight?->pax_c_booked) ? $schedule->flight?->pax_c_booked : 0;
            }

            if ($booked_pax_total > 0) {
                $booked_pax_f_total += $booked_pax_total;
                $booked_pax_string .= 'J' . $booked_pax_total . ' ';
            }
        }

        if (!empty($schedule->flight?->capacity_c) && $schedule->flight?->capacity_c != '-') {
            $booked_pax_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $booked_pax_total += is_numeric($item['pax_c_booked'])
                        ? $item['pax_c_booked']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_c_booked) && $schedule->flight?->pax_c_booked != '-') {
                $booked_pax_total += is_numeric($schedule->flight?->pax_c_booked) ? $schedule->flight?->pax_c_booked : 0;
            }

            if ($booked_pax_total > 0) {
                $booked_pax_f_total += $booked_pax_total;
                $booked_pax_string .= 'C' . $booked_pax_total . ' ';
            }
        }

        if (!empty($schedule->flight?->capacity_s) && $schedule->flight?->capacity_s != '-') {
            $booked_pax_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $booked_pax_total += is_numeric($item['pax_w_booked'])
                        ? $item['pax_w_booked']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_w_booked) && $schedule->flight?->pax_w_booked != '-') {
                $booked_pax_total += is_numeric($schedule->flight?->pax_w_booked) ? $schedule->flight?->pax_w_booked : 0;
            }

            if ($booked_pax_total > 0) {
                $booked_pax_f_total += $booked_pax_total;
                $booked_pax_string .= 'S' . $booked_pax_total . ' ';
            }
        }

        if (!empty($schedule->flight?->capacity_w) && $schedule->flight?->capacity_w != '-') {
            $booked_pax_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $booked_pax_total += is_numeric($item['pax_w_booked'])
                        ? $item['pax_w_booked']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_w_booked) && $schedule->flight?->pax_w_booked != '-') {
                $booked_pax_total += is_numeric($schedule->flight?->pax_w_booked) ? $schedule->flight?->pax_w_booked : 0;
            }

            if ($booked_pax_total > 0) {
                $booked_pax_f_total += $booked_pax_total;
                $booked_pax_string .= 'W' . $booked_pax_total . ' ';
            }
        }

        if (!empty($this->capacity_m) && $this->capacity_m != '-') {
            $booked_pax_total = 0;
            if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                foreach ($this->sector_ldm as $item) {
                    $booked_pax_total += is_numeric($item['pax_y_booked'])
                        ? $item['pax_y_booked']
                        : 0;
                }
            }
            if (!empty($this->pax_y_booked) && $this->pax_y_booked != '-') {
                $booked_pax_total += is_numeric($this->pax_y_booked) ? $this->pax_y_booked : 0;
            }

            if ($booked_pax_total > 0) {
                $booked_pax_f_total += $booked_pax_total;
                $booked_pax_string .= 'M' . $booked_pax_total . ' ';
            }
        }

        if (!empty($schedule->flight?->capacity_y) && $schedule->flight?->capacity_y != '-') {
            $booked_pax_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $booked_pax_total += is_numeric($item['pax_y_booked'])
                        ? $item['pax_y_booked']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_y_booked) && $schedule->flight?->pax_y_booked != '-') {
                $booked_pax_total += is_numeric($schedule->flight?->pax_y_booked) ? $schedule->flight?->pax_y_booked : 0;
            }

            if ($booked_pax_total > 0) {
                $booked_pax_f_total += $booked_pax_total;
                $booked_pax_string .= 'Y' . $booked_pax_total . ' ';
            }
        }

        if (!empty($schedule->flight?->flag_mvt_ldm) && $schedule->flight?->flag_mvt_ldm != '-') {
            $booked_pax_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $booked_pax_total += is_numeric($item['pax_y_booked'])
                        ? $item['pax_y_booked']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_y_booked) && $schedule->flight?->pax_y_booked != '-') {
                $booked_pax_total += is_numeric($schedule->flight?->pax_y_booked) ? $schedule->flight?->pax_y_booked : 0;
            }

            if ($booked_pax_total > 0) {
                $booked_pax_f_total += $booked_pax_total;
                $booked_pax_string .= 'Y' . $booked_pax_total . ' ';
            }
        }

        if (!empty($schedule->flight?->pax_inf_booked) && $schedule->flight?->pax_inf_booked != '-') {
            $booked_pax_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $booked_pax_total += is_numeric($item['pax_inf_booked'])
                        ? $item['pax_inf_booked']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_inf_booked) && $schedule->flight?->pax_inf_booked != '-') {
                $booked_pax_total += is_numeric($schedule->flight?->pax_inf_booked)
                    ? $schedule->flight?->pax_inf_booked
                    : 0;;
            }
            if ($booked_pax_total > 0) {
                // $booked_pax_f_total += $booked_pax_total;
                $booked_pax_f_total .= '+' . $booked_pax_total . ' INF' . ' ';
            }
        }

        if (!empty($booked_pax_string)) {
            $pax_string = $pax_string = "<span class='lightBlueBtn'>ACT</span>&nbsp{$booked_pax_string}";
            $pax_total = $booked_pax_f_total;
        }
        //Booked Pax Begin

        //Actual Pax Begin
        $actual_pax_string  =   "";
        $actual_pax_f_total  =   0;

        if (!empty($schedule->flight?->capacity_f) && $schedule->flight?->capacity_f != '-') {
            $pax_actual_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $pax_actual_total += is_numeric($item['pax_a_actual'])
                        ? $item['pax_a_actual']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_a_actual) && $schedule->flight?->pax_a_actual != '-') {
                $pax_actual_total += is_numeric($schedule->flight?->pax_a_actual)
                    ? $schedule->flight?->pax_a_actual
                    : 0;
            }
            if ($pax_actual_total > 0) {
                $actual_pax_f_total += $pax_actual_total;
                $actual_pax_string .= 'F' . $pax_actual_total . ' ';
            }
        }

        if (!empty($schedule->flight?->capacity_j) && $schedule->flight?->capacity_j != '-') {
            $pax_actual_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $pax_actual_total += is_numeric($item['pax_c_actual'])
                        ? $item['pax_c_actual']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_c_actual) && $schedule->flight?->pax_c_actual != '-') {
                $pax_actual_total += is_numeric($schedule->flight?->pax_c_actual)
                    ? $schedule->flight?->pax_c_actual
                    : 0;
            }
            if ($pax_actual_total > 0) {
                $actual_pax_f_total += $pax_actual_total;
                $actual_pax_string .= 'J' . $pax_actual_total . ' ';
            }
        }

        if (!empty($schedule->flight?->capacity_c) && $schedule->flight?->capacity_c != '-') {
            $pax_actual_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $pax_actual_total += is_numeric($item['pax_c_actual'])
                        ? $item['pax_c_actual']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_c_actual) && $schedule->flight?->pax_c_actual != '-') {
                $pax_actual_total += is_numeric($schedule->flight?->pax_c_actual)
                    ? $schedule->flight?->pax_c_actual
                    : 0;
            }
            if ($pax_actual_total > 0) {
                $actual_pax_f_total += $pax_actual_total;
                $actual_pax_string .= 'C' . $pax_actual_total . ' ';
            }
        }

        if (!empty($schedule->flight?->capacity_s) && $schedule->flight?->capacity_s != '-') {
            $pax_actual_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $pax_actual_total += is_numeric($item['pax_w_actual'])
                        ? $item['pax_w_actual']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_w_actual) && $schedule->flight?->pax_w_actual != '-') {
                $pax_actual_total += is_numeric($schedule->flight?->pax_w_actual)
                    ? $schedule->flight?->pax_w_actual
                    : 0;
            }
            if ($pax_actual_total > 0) {
                $actual_pax_f_total += $pax_actual_total;
                $actual_pax_string .= 'S' . $pax_actual_total . ' ';
            }
        }

        if (!empty($schedule->flight?->capacity_w) && $schedule->flight?->capacity_w != '-') {
            $pax_actual_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $pax_actual_total += is_numeric($item['pax_w_actual'])
                        ? $item['pax_w_actual']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_w_actual) && $schedule->flight?->pax_w_actual != '-') {
                $pax_actual_total += is_numeric($schedule->flight?->pax_w_actual)
                    ? $schedule->flight?->pax_w_actual
                    : 0;
            }
            if ($pax_actual_total > 0) {
                $actual_pax_f_total += $pax_actual_total;
                $actual_pax_string .= 'W' . $pax_actual_total . ' ';
            }
        }

        if (!empty($schedule->flight?->capacity_m) && $schedule->flight?->capacity_m != '-') {
            $pax_actual_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $pax_actual_total += is_numeric($item['pax_y_actual'])
                        ? $item['pax_y_actual']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_y_actual) && $schedule->flight?->pax_y_actual != '-') {
                $pax_actual_total += is_numeric($schedule->flight?->pax_y_actual)
                    ? $schedule->flight?->pax_y_actual
                    : 0;
            }
            if ($pax_actual_total > 0) {
                $actual_pax_f_total += $pax_actual_total;
                $actual_pax_string .= 'M' . $pax_actual_total . ' ';
            }
        }

        if (!empty($schedule->flight?->capacity_y) && $schedule->flight?->capacity_y != '-') {
            $pax_actual_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $pax_actual_total += is_numeric($item['pax_y_actual'])
                        ? $item['pax_y_actual']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_y_actual) && $schedule->flight?->pax_y_actual != '-') {
                $pax_actual_total += is_numeric($schedule->flight?->pax_y_actual)
                    ? $schedule->flight?->pax_y_actual
                    : 0;
            }
            if ($pax_actual_total > 0) {
                $actual_pax_f_total += $pax_actual_total;
                $actual_pax_string .= 'Y' . $pax_actual_total . ' ';
            }
        }

        if (!empty($schedule->airline?->flag_mvt_ldm) && $schedule->airline?->flag_mvt_ldm != '-') {
            $pax_actual_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $pax_actual_total += is_numeric($item['pax_mvt_total'])
                        ? $item['pax_mvt_total']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_mvt_total) && $schedule->flight?->pax_mvt_total != '-') {
                $pax_actual_total += is_numeric($schedule->flight?->pax_mvt_total)
                    ? $schedule->flight?->pax_mvt_total
                    : 0;
            }
            if ($pax_actual_total > 0) {
                $actual_pax_f_total += $pax_actual_total;
                $actual_pax_string .= 'Y' . $pax_actual_total . ' ';
            }
        }

        if (!empty($schedule->flight?->pax_inf_actual) && $schedule->flight?->pax_inf_actual != '-') {
            $pax_actual_total = 0;
            if (isset($schedule->flight?->sector_ldm) && count($schedule->flight?->sector_ldm) > 0) {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $pax_actual_total += is_numeric($item['pax_inf_actual'])
                        ? $item['pax_inf_actual']
                        : 0;
                }
            }
            if (!empty($schedule->flight?->pax_inf_actual) && $schedule->flight?->pax_inf_actual != '-') {
                $pax_actual_total += is_numeric($schedule->flight?->pax_inf_actual)
                    ? $schedule->flight?->pax_inf_actual
                    : 0;
            }
            if ($pax_actual_total > 0) {
                // $actual_pax_f_total += $pax_actual_total;
                $actual_pax_f_total .= '+' . $pax_actual_total . ' INF' . ' ';
            }
        }

        if (!empty($actual_pax_string)) {
            $pax_string = "<span class='lightBlueBtn'>ACT</span>&nbsp;{$actual_pax_string}";
            $pax_total = $actual_pax_f_total;
        }
        //Actual Pax End

        //Pax
        //Delays
        $flight_delays = '';
        $delay_code_array = [];
        if (isset($schedule->flight?->flightDelays) && count($schedule->flight?->flightDelays) > 0) {
            if (count($schedule->flight?->flightDelays) > 1) {
                foreach ($schedule->flight?->flightDelays as $key => $delay) {
                    if ($key == 0) {
                        $flight_delays .= $delay->delay_type;
                    }
                    if (!in_array($delay->delay_code, $delay_code_array) && count($delay_code_array) < 4) {
                        $delay_code_array[] = $delay->delay_code;
                        $flight_delays .= '/' . $delay->delay_code;
                    }
                }
            } else {
                foreach ($schedule->flight?->flightDelays as $key => $delay) {
                    $flight_delays .= $delay->delay_type . $delay->delay_code;
                    $delay_date_arrays = explode("/", $delay->delay_date);
                    foreach ($delay_date_arrays as $key => $delay_date) {
                        if (!in_array($delay_date, $delay_code_array) && count($delay_code_array) < 2) {
                            $delay_code_array[] = $delay_date;
                            $flight_delays .= '/' . $delay_date;
                        }
                    }
                }
            }
        }
        $flight_delays = trim($flight_delays, '/');
        if (!empty($flight_delays)) {
            $flight_delays = "<span class='text-danger'>" . $flight_delays . "</span>";
        }

        $delayTime = '';
        $delay_color = "";

        $dep_title = "";
        $dep_time = "";
        $dep_color = "lightBlueBtn";

        $std = (isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != '--') ? formatTimestamps($schedule->flight?->std) : '';
        $atd = (isset($schedule->flight?->atd) and !empty($schedule->flight?->atd) and $schedule->flight?->atd != '--') ? formatTimestamps($schedule->flight?->atd) : '';
        $etd = (isset($schedule->flight?->etd) and !empty($schedule->flight?->etd) and $schedule->flight?->etd != '--') ? formatTimestamps($schedule->flight?->etd) : '';

        if ((isset($atd) and !empty($atd))) {
            $dep_title = "ATD";
            $dep_time   =   $atd['day_time'];
            if (isset($std) and !empty($std)) {
                $stdC = \Carbon\Carbon::createFromTimeString($std['time']);
                $atdC = \Carbon\Carbon::createFromTimeString($atd['time']);
                if ($atdC->greaterThan($stdC)) {
                    $delayTime = $stdC->diff($atdC)->format('%H:%I');
                    $delay_color = "text-danger";

                    $dep_color = "redBtn";
                } elseif ($atdC->lessThan($stdC)) {
                    $delay_color = "text-success";
                    $delayTime = $stdC->diff($atdC)->format('%H:%I');

                    $dep_color = "greenBtn";
                } else {
                    $dep_color = "greenBtn";
                }
            }
        } elseif (isset($etd) and !empty($etd)) {
            $dep_title  =   'ETD';
            $dep_time   =   $etd['day_time'];
            $dep_color  =   'yellowBtn';
        } elseif ((isset($std) and !empty($std))) {
            $dep_title = 'STD';
            $dep_time = $std['day_time'];
        }

        if (!empty($delayTime)) {
            $delayTime = "<span class='" . $delay_color . "'>" . $delayTime . "</span>";
        }
        if (!empty($dep_time)) {
            $dep_time = "<span class='" . $dep_color . "'>" . $dep_title . "</span>&nbsp;" . $dep_time;
        }


        $arr_title = "";
        $arr_time = "";
        $arr_color = "lightBlueBtn";

        $sta = (isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != '--') ? formatTimestamps($schedule->flight?->sta) : '';
        $ata = (isset($schedule->flight?->ata) and !empty($schedule->flight?->ata) and $schedule->flight?->ata != '--') ? formatTimestamps($schedule->flight?->ata) : '';
        $eta = (isset($schedule->flight?->eta) and !empty($schedule->flight?->eta) and $schedule->flight?->eta != '--') ? formatTimestamps($schedule->flight?->eta) : '';

        if ((isset($ata) && !empty($ata))) {
            $arr_title = "ATA";
            $arr_time = $ata['day_time'];

            if (isset($sta) && !empty($sta)) {
                $staC = \Carbon\Carbon::createFromTimeString($sta['time']);
                $ataC = \Carbon\Carbon::createFromTimeString($ata['time']);
                if ($ataC->greaterThan($staC)) {
                    $arr_color = 'redBtn';
                } elseif ($ataC->lessThan($staC)) {
                    $arr_color = 'greenBtn';
                } else {
                    $arr_color = 'greenBtn';
                }
            }
        } elseif (isset($eta) && !empty($eta)) {
            $arr_title = "ETA";
            $arr_time = $eta['day_time'];
            $arr_color  =   'yellowBtn';
        } elseif (isset($sta) && !empty($sta)) {
            $arr_title = "STA";
            $arr_time = $sta['day_time'];
        }
        if (!empty($arr_time)) {
            $arr_time = "<span class='" . $arr_color . "'>" . $arr_title . "</span>&nbsp;" . $arr_time;
        }
        //Delays


        $flt_info = "Unknown";
        if (isset($schedule->flight?->ata) && !empty($schedule->flight?->ata) && $schedule->flight?->ata != "--" && formatTimestamps($schedule->flight?->ata) !== "--") {
            $flt_info = "Landed " . formatTimestamps($schedule->flight?->ata)['time'];
        } else if (isset($schedule->flight?->eta) && !empty($schedule->flight?->eta) && $schedule->flight?->eta != "--" && formatTimestamps($schedule->flight?->eta) !== "--") {

            $eta_dt = Carbon::parse($schedule->flight?->eta);
            $etaPlusOneHour = $eta_dt->addHour();

            $currentTime = Carbon::now();

            if ($currentTime->greaterThan($etaPlusOneHour)) {
                $flt_info = "Unknown";
            } else {
                $flt_info = "Est. Arrival " . formatTimestamps($schedule->flight?->eta)['time'];
            }
        }


        $data = [
            'flight_id'         => $schedule->flight_id,
            'notes'             => '',
            'logo'              => $airline_picture,
            'id'                => $record_airline_id,
            'ac_registration'   => $aircraft_regisration . ' ' . $aircraft_type_icao,
            'fltflt_no'         => $flight_info,
            'adep'              => $departureAirport,
            'ades'              => $arrivalAirport,
            'departure_date'    => formatTimestamps($departureTime),
            'arrival_date'      => formatTimestamps($arrivalTime),
            'pos'               => ' ',
            'gate'              => $schedule->flight?->gate,
            'ckin'              => $schedule->flight?->ckin_num ? $schedule->flight?->ckin_num : ' ',
            'pax_string'        =>  $pax_string,
            'pax_total'         =>  $pax_total,
            'flight_delays'     =>  $flight_delays,
            'delayTime'         =>  $delayTime,
            'dep_time'          =>  $dep_time,
            'arr_time'          =>  $arr_time,
            'flt_info'          =>  $flt_info,
            'std'               => formatTimestamps($schedule->flight?->std),
            'ptd'               => formatTimestamps($schedule->flight?->ptd),
            'etd'               => formatTimestamps($schedule->flight?->etd),
            'atd'               => formatTimestamps($schedule->flight?->atd),
            'etot'              => formatTimestamps($schedule->flight?->etot),
            'sta'               => formatTimestamps($schedule->flight?->sta),
            'pta'               => formatTimestamps($schedule->flight?->pta),
            'eta'               => formatTimestamps($schedule->flight?->eta),
            'ata'               => formatTimestamps($schedule->flight?->ata),
            'abn'               => formatTimestamps($schedule->flight?->abn),
            'tdn'               => formatTimestamps($schedule->flight?->tdn),
        ];

        return $data;
    }

    public function flightTrackerHistory(Request $request, $id)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);



        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('id', 'name', 'iata', 'icao')->where('active', 'Y')->get();
        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'name', 'iata_code', 'icao_code')->where('status', 'Active')->where('handling_airport', 1)->get();


        $flight_id          = $id;
        $flightSchedules    = Flight::with(
            'sector_ldm',
            'airline:id,name,iata,icao,callsign,flag_mvt_ldm,picture',
            'departureAirport:id,country_id,name,city,icao_code,iata_code',
            'arrivalAirport:id,country_id,name,city,icao_code,iata_code',
            'aircraft:id,name,aircraft_type_id',
            'aircraft.aircraftType:id,icao,iata_name,config_a,config_c,config_w,config_y',
            'departureAirport.country:id,name',
            'arrivalAirport.country:id,name',
            'trcs'
        )
            //->whereNotNull('arrival_airport_id')
            ->where('id', $flight_id)
            ->first([
                'id',
                'id AS flight_id',
                'aircraft_id',
                'aircraft_type_id',
                'airline_id',
                'flight_datetime',
                'master_id',
                'departure_airport_id',
                'arrival_airport_id',
                'scheduled_departure_time',
                'scheduled_arrival_time',
                'flight_info',
                'flight_day',
                'std',
                'pta',
                'etd',
                'atd',
                'abn',
                'sta',
                'pta',
                'eta',
                'tdn',
                'ata',
                'etot',
                'ptd',
                'tsat',
                'tobt',
                'ctot',
                'eibt',
                'pax_a_actual',
                'pax_c_actual',
                'pax_w_actual',
                'pax_y_actual',
                'pax_mvt_total',
                'pax_mvt_inf',
                'pax_inf_actual',
                'pax_adults_actual',
                'pax_m_actual',
                'pax_f_actual',
                'pax_ch_actual',
                'cmp_total_wt',
                'cmp_1_wt',
                'cmp_2_wt',
                'cmp_3_wt',
                'cmp_4_wt',
                'cmp_5_wt',
                'baggage',
                'baggage_pcs',
                'cargo',
                'cargo_pcs',
                'mail',
                'mail_pcs',
                'fuel',
                'capacity_f',
                'capacity_w',
                'capacity_y',
                'capacity_c',
                'crew',
                'deadhead_crew',
                'cargo_in_cabin',
                'eic',
                'eic_pcs',
                'transit',
                'transit_pcs',
                'pax_a_booked',
                'pax_c_booked',
                'pax_w_booked',
                'pax_y_booked',
                'pax_inf_booked',
                'capacity_s',
                'capacity_m',
                'capacity_j'
            ]);

        $flight_details     = FlightWatchModalResource::make($flightSchedules)->toArray($request);
        $flight_messages    = Messages::with('mergeMessage')->where('flight_id', $flight_id)->orderBy('received_datetime', 'DESC')->get();
        $flight_messages    = collect($flight_messages->toArray());
        // $flight_delays      = FlightDelays::where('flight_id', '=', $flight_id)->get();

        $flight_delays_master      = FlightDelays::where('flight_id', '=', $flight_id)->get();


        $flight_delays = [];

        foreach ($flight_delays_master as $flight_delay) {
            if (isset($flight_delays[$flight_delay->delay_code])) {
                if ($flight_delays[$flight_delay->delay_code]->created_at < $flight_delay->created_at) {
                    $flight_delays[$flight_delay->delay_code] = $flight_delay;
                }
            } else {
                $flight_delays[$flight_delay->delay_code] = $flight_delay;
            }
        }

        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $tab = "all";
        if (in_array($flightSchedules->departure_airport_id, $h_airports)) {
            $tab = "departure";
        } elseif (in_array($flightSchedules->arrival_airport_id, $h_airports)) {
            $tab = "arrival";
        }
        return view('pages.apps.flight-tracker.detail', compact('airlines', 'airports', 'flight_details', 'flight_messages', 'flight_delays', 'tab'));

        // $flight_id  =   $id;
        // return view('pages.apps.flight-tracker.detail',compact('airlines','airports','flight_id'));
    }

    public function flightTrackerHistoryFlights(Request $request)
    {
        $h_airports             = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate  = Carbon::now();
        $endDate = $currentDate->endOfDay();
        $startDate = $endDate->copy()->subDays(30)->startOfDay();

        $master_id             =   $request->get('id');

        $data                   = [];

        $flights_all            = [];

        $filter                 =   [
            "startDate" =>  $startDate,
            "endDate"   =>  $endDate,
        ];

        $fsQuery        = FlightSequences::with('flight', 'departureAirport', 'arrivalAirport', 'airline', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->whereHas('flight', function ($query) use ($master_id) {
                $query->where('master_id', $master_id)->where('status', '!=', 'Remove');
            })
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            });

        $flights        = $fsQuery->orderby('flight_date', 'DESC')->get();

        //ALL BEGIN
        foreach ($flights as $schedule) {
            $flightDatetime = Carbon::parse($schedule->flight->flight_datetime);
            $departureTime  = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);

            if (!$departureTime->between($startDate, $endDate)) {
                continue;
            }

            if (!$arrivalTime->between($startDate, $endDate)) {
                continue;
            }

            $result = $this->tableRecords($filter, $h_airports, $schedule);
            if (count($result) > 0) {
                $flights_all[] = $result;
            }
        }
        //ALL END

        $jsonData['flights']    =   $flights_all;
        $jsonData['success']    =   true;

        return response()->json($jsonData);
    }

    public function flightTrackerHistoryFlightMessages(Request $request)
    {
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();

        $currentDate  = Carbon::now();
        $endDate = $currentDate->endOfDay();
        $startDate = $endDate->copy()->subDays(30)->startOfDay();

        $master_id             =   $request->get('id');

        $airline_id         = $request->get('airline');
        $airport_id         = $request->get('airport');
        $flight_messages    = [];

        $flightSchedules    = Flight::with('departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->where('master_id', $master_id)->where('status', '!=', 'Remove')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->where(function ($query) use ($h_airports) {
                $query->where(function ($q) use ($h_airports) {
                    $q->whereIn('departure_airport_id', $h_airports)
                        ->whereNotNull('std');
                })
                    ->orWhere(function ($q) use ($h_airports) {
                        $q->whereIn('arrival_airport_id', $h_airports)
                            ->whereNotNull('sta');
                    });
            })
            ->orderby('flight_datetime', 'DESC')
            ->get();

        foreach ($flightSchedules as $schedule) {

            $flightDatetime = Carbon::parse($schedule->flight_datetime);
            $departureTime  = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);
            $flight_info    = $schedule->flight_info;

            $temp_airline   = substr($flight_info, 0, 2);

            /// change EZ code to U2, Because flight_info EZY2197 / U22197 belong to EasyJet
            /// although EZ is the code of Evergreen International Airlines and Sun Air of Scandinavia
            if ($temp_airline === 'EZ' || $temp_airline === 'EJ') {
                $temp_airline = 'U2';
            }

            if ($airline_id > 0) {
                $airline = Airline::where('iata', $temp_airline)->whereIn('id', $airline_id)->where('active', 'Y')->first();
            } else {
                $airline = Airline::where('iata', $temp_airline)->where('active', 'Y')->first();
            }

            if (empty($airline)) {
                continue;
            }

            $airline_picture        = $airline_name = '';
            if ($airline) {
                $airline_picture    = $airline->picture ?? '';
                $airline_name       = $airline->name ?? '';
            }

            $sta                    = formatTimestamps($schedule->sta);
            $eta                    = formatTimestamps($schedule->eta);
            $ata                    = formatTimestamps($schedule->ata);
            $pta                    = formatTimestamps($schedule->pta);
            $std                    = formatTimestamps($schedule->std);
            $etd                    = formatTimestamps($schedule->etd);
            $atd                    = formatTimestamps($schedule->atd);
            $ptd                    = formatTimestamps($schedule->ptd);

            // Flight Messages format
            $message_type_count = Messages::select('message_type', 'is_arrival', DB::raw('COUNT(*) as count'))
                ->groupBy('message_type', 'is_arrival')
                ->where('flight_id', $schedule->id)
                ->get();

            $departureAirport   = $schedule->departureAirport?->iata_code ?? '';
            $arrivalAirport     = $schedule->arrivalAirport->iata_code ?? '';

            $flight_messages[]  = [
                'flight_id'             => $schedule->id,
                'logo'                  => $airline_picture,
                'fltflt_no'             => $flight_info,
                'adep'                  => $departureAirport,
                'ades'                  => $arrivalAirport,
                'departure_date'        => formatTimestamps($departureTime),
                'arrival_date'          => formatTimestamps($arrivalTime),
                "message_type_count"    => $message_type_count,
                'eta'                   => $eta,
                'sta'                   => $sta,
                'pta'                   => $pta,
                'ata'                   => $ata,
                'etd'                   => $etd,
                'std'                   => $std,
                'ptd'                   => $ptd,
                'atd'                   => $atd,
            ];
        }
        return response()->json($flight_messages);
    }

    public function flightNumbersByAirline(Request $request)
    {
        $flight_numbers     =   [];
        if (!empty($request->airline_ids)) {
            $flight_numbers     =   FlightNumber::with('departureAirport', 'arrivalAirport')->whereIn('airline_id', $request->airline_ids)->get();
            return response()->json($flight_numbers, 200, ['Content-Type' => 'application/json']);
        }
    }
}
