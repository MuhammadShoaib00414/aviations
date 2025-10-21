<?php

namespace App\Http\Controllers\Api;

use App\Models\CKIN;
use App\Models\EmployeeAuthorizedAirport;
use App\Models\EmployeeAuthorizedAirline;
use DateTime;
use App\Models\TRC;
use App\Models\User;
use App\Models\Catering;
use App\Models\HRM\Roster;
use App\Models\ZoneSeating;
use Illuminate\Support\Str;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Aircraft;
use App\Models\Admin\IMAPMsgs;
use App\Models\Admin\Messages;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;
use App\Models\FlightSectorLdm;
use App\Models\HRM\RosterService;
use Illuminate\Http\JsonResponse;
use App\Models\Admin\AircraftType;
use App\Models\Admin\FlightDelays;
use App\Models\Admin\FlightNumber;
use App\Models\Admin\SequenceFlag;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\OtherOperator;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessFlightSequences;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\FlightSequences;
use App\Models\Admin\FlightDayPairing;
use Illuminate\Support\Facades\Cache;
use App\Models\HRM\RosterServiceClient;
use App\Models\Admin\AutoScheduleLog;
use App\Models\Employee;

use Illuminate\Support\Facades\Validator;
use App\Http\Resources\FlightWatchModalResource;

class FlightWatchController extends Controller
{

    public function ajaxSequenceFlag(Request $request)
    {
        $sequence_flag = 0;
        $sf = SequenceFlag::select('sequence_flag')->first();
        if (!empty($sf)) {
            $sequence_flag = $sf->sequence_flag;
        }
        return $sequence_flag;
    }

    public function getFlightMessagesByDate(Request $request)
    {
        $employeeID = Employee::where('user_id', $request->user_id)->select('user_id', 'id')->first()->id;

        $AuthEmployeeAirportIds  = EmployeeAuthorizedAirport::where('employee_id', $employeeID)->pluck('airport_id')->toArray();
        $AuthEmployeeAirlineIds  = EmployeeAuthorizedAirline::where('employee_id', $employeeID)
            ->pluck('airline_id')
            ->toArray();

//        $h_airports = Cache::remember('h_airports', 3600, function() {
//            return Airport::where('handling_airport', 1)->pluck('id')->toArray();
//        });

         $h_airports = $AuthEmployeeAirportIds;
        $currentDate = Carbon::now();
        $dateRange = [
            'start' => Carbon::parse($request->get('start_date', $currentDate->copy()->startOfDay())),
            'end' => Carbon::parse($request->get('end_date', $currentDate->copy()->endOfDay()))
        ];

        $filters = [
            'airline_id' => $request->get('airline'),
            'airport_id' => $request->get('airport')
        ];

        $flight_messages    = [];

        $flightSchedules = FlightSequences::with([
                'flight:id,flight_datetime,status,sta,eta,ata,pta,std,etd,atd,ptd',
                'flight.flightdelays',
                'departureAirport:id,icao_code,iata_code',
                'arrivalAirport:id,icao_code,iata_code',
                'airline:id,name,iata,icao,picture',
                'aircraft:id,name,iata_code,icao_code,airline_id',
                'aircraft.aircraftType:id,icao'
            ])
            ->whereHas('flight', fn($query) => $query->where('status', '!=', 'Removed'))
            ->whereHas('airline')
            ->whereIn('airline_id',$AuthEmployeeAirlineIds)
            ->where(function ($q) use ($h_airports) {
                $q->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->where(function($query) use ($dateRange) {
                $query->whereBetween('scheduled_arrival_time', [$dateRange['start'], $dateRange['end']])
                      ->orWhereBetween('scheduled_departure_time', [$dateRange['start'], $dateRange['end']]);
            })
            ->when($filters['airport_id'], function ($query) use ($filters) {
                $query->where(function ($subQuery) use ($filters) {
                    $subQuery->whereIn('departure_airport_id', $filters['airport_id'])
                             ->orWhereIn('arrival_airport_id', $filters['airport_id']);
                });
            })
            ->when($filters['airline_id'], fn($query) => $query->where('airline_id', $filters['airline_id']))
            ->when($h_airports, function ($query) use ($h_airports) {
                $airportIds = implode(',', $h_airports);
                $query->orderByRaw("
                    CASE
                        WHEN arrival_airport_id IN ({$airportIds}) THEN scheduled_arrival_time
                        WHEN departure_airport_id IN ({$airportIds}) THEN scheduled_departure_time
                    END ASC
                ");
            })
            ->get();

        foreach ($flightSchedules as $schedule) {

            $flightDatetime = Carbon::parse($schedule->flight->flight_datetime);
            $departureTime  = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);
            $flight_info    = $schedule->flight_info;

            $airline    =   $schedule->airline;

            $airline_picture = $airline_name = '';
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
                ->where('flight_id', $schedule->flight_id)
                ->get();

            $departureAirport   = $schedule->departureAirport?->iata_code ?? '';
            $arrivalAirport     = $schedule->arrivalAirport->iata_code ?? '';

            $flight_messages[]  = [
                'flight_id'             => $schedule->flight,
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

    public function getTimelineData(Request $request)
    {
        $employeeID = Employee::where('user_id', $request->user_id)->select('user_id', 'id')->first()->id;

        $AuthEmployeeAirportIds  = EmployeeAuthorizedAirport::where('employee_id', $employeeID)->pluck('airport_id')->toArray();
        $AuthEmployeeAirlineIds  = EmployeeAuthorizedAirline::where('employee_id', $employeeID)
            ->pluck('airline_id')
            ->toArray();

        // $h_airports = Cache::remember('h_airports', 3600, function() {
        // return Airport::where('handling_airport', 1)->pluck('id')->toArray();
        // });

         $h_airports = $AuthEmployeeAirportIds;

        // $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate = Carbon::now();
        $startOfDay = $currentDate->startOfDay();
        $endOfDay = $currentDate->endOfDay();
        $startDate = Carbon::parse($request->get('start_date', $startOfDay));
        $endDate = Carbon::parse($request->get('end_date', $endOfDay));
        $airline_id = $request->get('airline');
        $airport_id = $request->get('airport');

        $flightSchedules = FlightSequences::with([
                'flight',
                'flight.flightdelays',
                'departureAirport:id,icao_code,iata_code,handling_airport',
                'arrivalAirport:id,icao_code,iata_code,handling_airport',
                'airline:id,name,iata,icao,picture',
                'aircraft:id,name,iata_code,icao_code,airline_id',
                'aircraft.aircraftType:id,icao,iata_name'
            ])
            ->whereHas('flight', function ($q) {
                $q->where('status', '!=', 'Removed');
            })
            ->whereHas('airline')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('scheduled_arrival_time', [$startDate, $endDate])
                      ->orWhereBetween('scheduled_departure_time', [$startDate, $endDate]);
            })
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->when($airport_id, function ($query) use ($airport_id) {
                $query->where(function ($subQuery) use ($airport_id) {
                    $subQuery->whereIn('departure_airport_id', $airport_id)
                             ->orWhereIn('arrival_airport_id', $airport_id);
                });
            })
            ->whereColumn('scheduled_arrival_time', '>', 'scheduled_departure_time')
            ->orderBy('airline_id')
            ->orderBy('row')
            ->orderBy('column')
            ->get();

        // Pre-define constants and mappings
        $classMap = [
            1  => 'created_by_email',          // blue
            13 => 'edited_by_email',           // brown
            2  => 'manually_created',          // orange
            0  => 'available',                 // black
            3  => 'edited',                    // purple
            4  => 'on_time',                   // green
            5  => 'delayed',                   // red
            6  => 'et_delayed',                // light_brown
            7  => 'on_time-delayed',           // green-red
            8  => 'on_time-et_delayed',        // green-light_brown
            9  => 'delayed-on_time',           // red-green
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
            $airline = $schedule->airline;
            $flight = $schedule->flight;

            // Early null checks
            if (!$airline || !$flight) continue;

            $airline_picture = $airline->picture ?? '';
            $airline_name = $airline->name ?? '';

            // Parse times once
            $departureTime = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime = Carbon::parse($schedule->scheduled_arrival_time);

            // Build datetime arrays
            $start_datetime = [
                (string)$departureTime->year,
                $departureTime->month - 1,
                (string)$departureTime->day,
                (string)$departureTime->hour,
                $departureTime->minute,
                0
            ];
            $end_datetime = [
                (string)$arrivalTime->year,
                $arrivalTime->month - 1,
                (string)$arrivalTime->day,
                (string)$arrivalTime->hour,
                $arrivalTime->minute,
                0
            ];

            // Extract basic info
            $departureAirport = $schedule->departureAirport?->iata_code ?? '';
            $arrivalAirport = $schedule->arrivalAirport?->iata_code ?? '';
            $flight_info = $schedule->flight_info;
            $aircraft_regisration = $flight->aircraft?->name ?? '';
            // $aircraft_type_icao = $flight->aircraftType?->icao ? '(' . $flight->aircraftType->icao . ')' : '&nbsp;';
            $icao_or_iata = $flight->aircraftType?->icao ?? $flight->aircraftType?->iata_name;
            $aircraft_type_icao = $icao_or_iata ? "($icao_or_iata)" : '&nbsp;';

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
            // && $cancellationReason === 'By Crawler'
            if ($status === 'Cancelled') {
                $className .= ' cross-background';
                $tooltip_cross_class = "cross-background";
            }

            $sort_order = $HAFirstLetter . $schedule->row;

            // Process timing information and delays
            $timingData = $this->processFlightTimings($flight, $h_airports);
            $delayTime = $timingData['delayTime'];
            $delay_color = $timingData['delay_color'];
            $tooltip_timings = $timingData['tooltip_timings'];

            // Process delay codes
            $delays_html = $this->processDelayData($flight->flightdelays, $delayTime, $delay_color);

            // Process passenger data
            $paxData = $this->processPaxData($flight);
            $pax_tooltip = $paxData['pax_tooltip'];
            $total_bags = $paxData['total_bags'];

            // Build tooltip HTML
            $tooltip_html = $this->buildTooltipHtml([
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
                'total_bags' => $total_bags
            ]);

            // Determine content based on flight duration
            $differenceInMinutes = $departureTime->diffInMinutes($arrivalTime);
            $content = $this->buildFlightContent([
                'flight_id' => $flight->id,
                'tooltip_html' => $tooltip_html,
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

            if (config("settings.FW_STATION")) {
                if ($isDepartureHandling) {
                    $group = "<a data-airline='{$airline_name}' data-num='{$sort_order}' target='_blank' href='" . route('admin.airline-list.index', ['id' => $airline->id, 'mode' => 'edit']) . "'>
                            <span class='groupIataCode'>{$schedule->departureAirport->iata_code}</span>
                            <span class='groupCodeSeparator'>|</span>
                            <span class='groupIcaoCode'>{$schedule->departureAirport->icao_code}</span>
                        </a>";
                } else {
                    $group = "<a data-airline='{$airline_name}' data-num='{$sort_order}' target='_blank' href='" . route('admin.airline-list.index', ['id' => $airline->id, 'mode' => 'edit']) . "'>
                            <span class='groupIataCode'>{$schedule->arrivalAirport->iata_code}</span>
                            <span class='groupCodeSeparator'>|</span>
                            <span class='groupIcaoCode'>{$schedule->arrivalAirport->icao_code}</span>
                        </a>";
                }
            } else {
                $group = "<a data-airline='{$airline_name}' data-num='{$sort_order}' target='_blank' href='".route('admin.airline-list.index', ['id' => $airline->id, 'mode' => 'edit'])."'><img class='flight-watch-airline-logo' src='" . asset('storage/airline_img/' . $airline_picture) . "' alt='{$airline_name}'/></a>";
            }

            $data[] = [
                'start_date'    => $start_datetime,
                'end_date'      => $end_datetime,
                'group'         => $group,
                'className'     => $className,
                'content'       => $content,
                'std'           => formatTimestamps($flight->std),
                'ptd'           => formatTimestamps($flight->ptd),
                'etd'           => formatTimestamps($flight->etd),
                'atd'           => formatTimestamps($flight->atd),
                'etot'          => formatTimestamps($flight->etot),
                'sta'           => formatTimestamps($flight->sta),
                'pta'           => formatTimestamps($flight->pta),
                'eta'           => formatTimestamps($flight->eta),
                'ata'           => formatTimestamps($flight->ata),
                'abn'           => formatTimestamps($flight->abn),
                'tdn'           => formatTimestamps($flight->tdn)
            ];
        }

        return response()->json([
            'jsonData' => $data,
            'success' => true
        ]);
    }

    private function processFlightTimings($flight, $h_airports)
    {
        $delayTime = "";
        $delay_color = "";
        $tooltip_timings = "";

        if (in_array($flight->departure_airport_id, $h_airports)) {
            // Departure airport handling
            if ($flight->std && $flight->std != "--") {
                $tooltip_timings .= 'STD <span style="color: black; font-size: 10px">' . formatTimestamps($flight->std)['day_time'] . '</span> ';
            }

            if ($flight->atd && $flight->atd != "--") {
                $text_clr_class = "";
                if ($flight->std && $flight->std != "--") {
                    $stdC = Carbon::createFromTimeString(formatTimestamps($flight->std)['time']);
                    $atdC = Carbon::createFromTimeString(formatTimestamps($flight->atd)['time']);
                    if ($atdC->greaterThan($stdC)) {
                        $delayTime = $stdC->diff($atdC)->format('%H:%I');
                        $delay_color = "text-danger";
                        $text_clr_class = "text-danger";
                    } elseif($atdC->lessThan($stdC)){
                        $delay_color = "text-success";
                        $text_clr_class = "text-success";
                        $delayTime = $stdC->diff($atdC)->format('%H:%I');
                    }
                }
                $tooltip_timings .= '| <span class="'.$text_clr_class.'">ATD <span style="color: black; font-size: 10px">' . formatTimestamps($flight->atd)['day_time'] . '</span></span>';
            } elseif ($flight->etd && $flight->etd != "--") {
                $tooltip_timings .= '| <span class="text-warning">ETD <span style="color: black; font-size: 10px">' . formatTimestamps($flight->etd)['day_time'] . '</span></span>';
            } elseif ($flight->ptd && $flight->ptd != "--") {
                $tooltip_timings .= '| PTD <span style="color: black; font-size: 10px">' . formatTimestamps($flight->ptd)['day_time'] . '</span>';
            } elseif ($flight->sta && $flight->sta != "--") {
                $tooltip_timings .= '| STA <span style="color: black; font-size: 10px">' . formatTimestamps($flight->sta)['day_time'] . '</span>';
            }
        } elseif (in_array($flight->arrival_airport_id, $h_airports)) {
            // Arrival airport handling
            if ($flight->sta && $flight->sta != "--") {
                $tooltip_timings .= 'STA <span style="color: black; font-size: 10px">' . formatTimestamps($flight->sta)['day_time'] . '</span> ';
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
                $tooltip_timings .= '| <span class="'.$text_clr_class.'">ATA <span style="font-size: 10px">' . formatTimestamps($flight->ata)['day_time'] . '</span></span>';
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
                $tooltip_timings .= '| <span class="text-warning">ETA <span style="color: black; font-size: 10px">' . formatTimestamps($flight->eta)['day_time'] . '</span></span>';
            } elseif ($flight->pta && $flight->pta != "--") {
                $tooltip_timings .= '| PTA <span style="color: black; font-size: 10px">' . formatTimestamps($flight->pta)['day_time'] . '</span>';
            } else {
                $tooltip_timings = "";
                if ($flight->std && $flight->std != "--") {
                    $tooltip_timings .= 'STD <span style="color: black; font-size: 10px">' . formatTimestamps($flight->std)['day_time'] . '</span> ';
                }
                if ($flight->sta && $flight->sta != "--") {
                    $tooltip_timings .= '| STA <span style="color: black; font-size: 10px">' . formatTimestamps($flight->sta)['day_time'] . '</span>';
                }
            }
        }

        return [
            'delayTime' => $delayTime,
            'delay_color' => $delay_color,
            'tooltip_timings' => $tooltip_timings
        ];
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
                        $flight_delays .= '/'.$flight_delay->delay_code;
                    }
                }
                if (!empty($delayTime)) {
                    $delayTime = '<span class="'.$delay_color.'"> '.$delayTime."</span>";
                }
                $delays_html .= '<div class="text-danger">'.$flight_delays.$delayTime.'</div>';
            } else {
                if (!empty($delayTime)) {
                    $delayTime = "<span> ".$delayTime."</span>";
                }
                foreach ($flight_delays_master as $flight_delay) {
                    $delays_html .= '<div class="text-danger">'.$flight_delay->delay_type.$flight_delay->delay_code.'/'.$flight_delay->delay_date.$delayTime.'</div>';
                }
            }
        }

        return $delays_html;
    }

    private function processPaxData($flight)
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

        // Build PAX tooltip
        $pax_tooltip = '';
        if ($flight->airline?->flag_mvt_ldm == 1) {
            $pax_tooltip = 'PAX: ' . $flight->pax_mvt_total . ' + ' . $flight->pax_inf_actual . 'INF';
        } else {
            if ($total_value > 0 || $total_value_inf > 0) {
                $pax_tooltip = 'PAX: ' . $total_value;
                $pax_tooltip .= $total_value_inf ? ' + ' . $total_value_inf . ' INF' : ' + 0 INF';
            }
        }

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

        return '<div class="fs-8 pt-0 '.$data['tooltip_cross_class'].'">
                    <img src="' . asset('storage/airline_img/' . $data['airline_picture']) . '" class="w-60px mt-n1 mb-2" alt="" /><br>
                    <div class="w-150px ms-2">' . $data['flight_info'] . ' | ' . $data['call_sign'] . '</div>
                    <div class="w-150px ms-2"> ' . $data['departureAirport'] . '<img src="' . asset('assets/media/1.png') . '" class="w-20px mx-3" alt="" /> ' . $data['arrivalAirport'] . '</div>
                    ' . $aircraft_info . '
                    <br>' . $data['tooltip_timings'] . '<br>' . $data['delays_html'] . '
                    <div class="text-nowrap">' . $data['pax_tooltip'] . '<br>' . $bags_info . '</div>
                    <!--PCL : 1WCHS | 1VIP | 1UMNR-->
                  </div>';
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

    private function getAirline($flight_info, $airline_id)
    {
        $temp_airline = substr($flight_info, 0, 2);
        $temp_airline = $temp_airline === 'EZ' ? 'U2' : ($temp_airline === 'EJ' ? 'EC' : $temp_airline);

        $query = Airline::where('iata', $temp_airline)->where('active', 'Y');
        if (!empty($airline_id)) {
            $query->whereIn('id', $airline_id);
        }
        return $query->first();
    }

    public function getFlights(Request $request)
    {
        $employeeID = Employee::where('user_id', $request->user_id)->select('user_id', 'id')->first()->id;

        $AuthEmployeeAirportIds  = EmployeeAuthorizedAirport::where('employee_id', $employeeID)->pluck('airport_id')->toArray();
        $AuthEmployeeAirlineIds  = EmployeeAuthorizedAirline::where('employee_id', $employeeID)
            ->pluck('airline_id')
            ->toArray();

//        $h_airports = Cache::remember('h_airports', 3600, function() {
//            return Airport::where('handling_airport', 1)->pluck('id')->toArray();
//        });
         $h_airports = $AuthEmployeeAirportIds;
        $currentDate = Carbon::now();
        $startOfDay = $currentDate->startOfDay();
        $endOfDay = $currentDate->copy()->endOfDay();
        $startDate = Carbon::parse($request->get('start_date', $startOfDay));
        $endDate = Carbon::parse($request->get('end_date', $endOfDay));
        $airline_id = $request->get('airline');
        $airport_id = $request->get('airport');

        $departure_flights_all = [];
        $arrival_flights_all = [];
        $flights_all = [];

        $flightSchedules = FlightSequences::with([
            'flight',
            'flight.flightdelays',
            'departureAirport:id,icao_code,iata_code',
            'arrivalAirport:id,icao_code,iata_code',
            'airline:id,name,iata,icao,picture',
            'aircraft:id,name,iata_code,icao_code,airline_id',
            'aircraft.aircraftType:id,icao,iata_name'
        ])
        ->whereHas('flight', function($query) {
            $query->where('status', '!=', 'Removed');
        })
        ->whereHas('airline')
        ->whereIn('airline_id',  $AuthEmployeeAirlineIds)
        ->where(function ($q) use ($h_airports) {
                $q->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
        })
        ->where(function ($query) use ($startDate, $endDate) {
            $query->whereBetween('scheduled_arrival_time', [$startDate, $endDate])
                  ->orWhereBetween('scheduled_departure_time', [$startDate, $endDate]);
        })
        ->when($airport_id, function ($query) use ($airport_id) {
            $query->where(function ($subQuery) use ($airport_id) {
                $subQuery->whereIn('departure_airport_id', $airport_id)
                         ->orWhereIn('arrival_airport_id', $airport_id);
            });
        })
        ->when($h_airports, function ($query) use ($h_airports) {
            $query->orderByRaw("
                CASE
                    WHEN arrival_airport_id IN (" . implode(',', $h_airports) . ")
                    THEN scheduled_arrival_time
                    WHEN departure_airport_id IN (" . implode(',', $h_airports) . ")
                    THEN scheduled_departure_time
                END ASC
            ");
        })
        ->get();

        foreach ($flightSchedules as $schedule) {
            $flightDatetime = Carbon::parse($schedule->flight->flight_datetime);
            $departureTime = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime = Carbon::parse($schedule->scheduled_arrival_time);

            $start_datetime = [
                (string)$flightDatetime->year,
                $flightDatetime->month - 1,
                (string)$flightDatetime->day,
                (string)$departureTime->hour,
                $departureTime->minute,
                $departureTime->second
            ];
            $end_datetime = [
                (string)$flightDatetime->year,
                $flightDatetime->month - 1,
                (string)$flightDatetime->day,
                (string)$arrivalTime->hour,
                $arrivalTime->minute,
                $arrivalTime->second
            ];

            $departureAirport = $schedule->departureAirport?->iata_code;
            $arrivalAirport = $schedule->arrivalAirport->iata_code ?? '';
            $flight_info = $schedule->flight_info;
            $aircraft_regisration = $schedule->flight?->aircraft?->name ?? '';

            if (!empty($aircraft_regisration)) {
                $icao_or_iata = $schedule->flight->aircraftType?->icao ?? $schedule->flight->aircraftType?->iata_name;
                $aircraft_type_icao = $icao_or_iata ? "($icao_or_iata)" : '';

                // $aircraft_type_icao = $schedule->flight->aircraftType?->icao ? '(' . $schedule->flight->aircraftType?->icao . ')' : '';
            } else {
                $icao_or_iata = $schedule->flight->aircraftType?->icao ?? $schedule->flight->aircraftType?->iata_name;
                $aircraft_type_icao = $icao_or_iata ? $icao_or_iata : '';

                // $aircraft_type_icao = $schedule->flight->aircraftType?->icao ? $schedule->flight->aircraftType?->icao : '';
            }

            $airline = $schedule->airline;
            $airline_picture = $airline_name = '';
            if ($airline) {
                $airline_picture = $airline->picture ?? '';
                $airline_name = $airline->name ?? '';
            }

            // Optimized PAX calculation
            [$pax_string, $pax_total] = $this->calculatePaxData($schedule);

            // Optimized delay calculation
            $flight_delays = $this->calculateFlightDelays($schedule);

            // Optimized time calculations
            [$dep_time, $delayTime, $delay_color] = $this->calculateDepartureTime($schedule);
            $arr_time = $this->calculateArrivalTime($schedule);

            $flt_info = $this->calculateFlightInfo($schedule);


            $gate = "";
            if (in_array($schedule->departure_airport_id, $h_airports)) {
                $gate = $schedule->flight?->gate;
            } elseif (in_array($schedule->arrival_airport_id, $h_airports)) {
                $gate = $schedule->flight?->gate_dep;
            }

            $data = [
                'flight_id' => $schedule->id,
                'notes' => ($schedule->flight?->status == "Cancelled") ? "Cancelled" : "",
                'logo' => $airline_picture,
                'ac_registration' => '<div class="w-100px d-flex justify-content-between"><div>'.$aircraft_regisration . '</div><div> ' . $aircraft_type_icao .'</div></div>',
                'fltflt_no' => '<a href="/flight-tracker-history/' . $schedule->flight_id . '" target="_blank">' . $flight_info . '</a>',
                'adep' => $departureAirport,
                'ades' => $arrivalAirport,
                'departure_date' => formatTimestamps($departureTime),
                'arrival_date' => formatTimestamps($arrivalTime),
                'pos' => ' ',
                'gate' => $gate,
                // 'gate' => $schedule->flight?->gate,
                'ckin' => $schedule->flight?->ckin_num ? $schedule->flight?->ckin_num : ' ',
                'pax_string' => $pax_string,
                'pax_total' => $pax_total,
                'flight_delays' => $flight_delays,
                'delayTime' => $delayTime,
                'update_atd' => $schedule->flight?->update_atd,
                'update_ata' => $schedule->flight?->update_ata,
                'dep_time' => $dep_time,
                'arr_time' => $arr_time,
                'flt_info' => $flt_info,
                'std' => formatTimestamps($schedule->flight?->std),
                'ptd' => formatTimestamps($schedule->flight?->ptd),
                'etd' => formatTimestamps($schedule->flight?->etd),
                'atd' => formatTimestamps($schedule->flight?->atd),
                'etot' => formatTimestamps($schedule->flight?->etot),
                'sta' => formatTimestamps($schedule->flight?->sta),
                'pta' => formatTimestamps($schedule->flight?->pta),
                'eta' => formatTimestamps($schedule->flight?->eta),
                'ata' => formatTimestamps($schedule->flight?->ata),
                'abn' => formatTimestamps($schedule->flight?->abn),
                'tdn' => formatTimestamps($schedule->flight?->tdn),
            ];

            if (in_array($schedule->arrival_airport_id, $h_airports) && $arrivalTime->between($startDate, $endDate)) {
                $arrival_flights_all[] = $data;
            }

            if (in_array($schedule->departure_airport_id, $h_airports) && $departureTime->between($startDate, $endDate)) {
                $departure_flights_all[] = $data;
            }

            $flights_all[] = $data;
        }

        return response()->json([
            'flightTables' => [
                "DEPARTURE" => $departure_flights_all,
                "ARRIVAL" => $arrival_flights_all,
                "ALL" => $flights_all
            ],
            'success' => true,
        ]);
    }

private function calculatePaxData($schedule)
{
    $pax_string = "";
    $pax_total = 0;

    // Define capacity types and their corresponding fields
    $capacityTypes = [
        'capacity_f' => ['booked' => 'pax_a_booked', 'actual' => 'pax_a_actual', 'code' => 'F'],
        'capacity_j' => ['booked' => 'pax_c_booked', 'actual' => 'pax_c_actual', 'code' => 'J'],
        'capacity_c' => ['booked' => 'pax_c_booked', 'actual' => 'pax_c_actual', 'code' => 'C'],
        'capacity_s' => ['booked' => 'pax_w_booked', 'actual' => 'pax_w_actual', 'code' => 'S'],
        'capacity_w' => ['booked' => 'pax_w_booked', 'actual' => 'pax_w_actual', 'code' => 'W'],
        'capacity_m' => ['booked' => 'pax_y_booked', 'actual' => 'pax_y_actual', 'code' => 'M'],
        'capacity_y' => ['booked' => 'pax_y_booked', 'actual' => 'pax_y_actual', 'code' => 'Y'],
    ];

    // Calculate booked passengers
    $booked_pax_string = "";
    $booked_pax_f_total = 0;

    foreach ($capacityTypes as $capacityField => $fields) {
        if ($capacityField === 'capacity_m') {
            // Handle special case for capacity_m using $this instead of $schedule->flight
            if (!empty($this->capacity_m) && $this->capacity_m != '-') {
                $booked_pax_total = $this->calculatePaxForCapacity($this, $fields['booked']);
                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= $fields['code'] . $booked_pax_total . ' ';
                }
            }
        } else {
            if (!empty($schedule->flight?->{$capacityField}) && $schedule->flight?->{$capacityField} != '-') {
                $booked_pax_total = $this->calculatePaxForCapacity($schedule->flight, $fields['booked']);
                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= $fields['code'] . $booked_pax_total . ' ';
                }
            }
        }
    }

    // Handle flag_mvt_ldm for booked
    if (!empty($schedule->flight?->flag_mvt_ldm) && $schedule->flight?->flag_mvt_ldm != '-') {
        $booked_pax_total = $this->calculatePaxForCapacity($schedule->flight, 'pax_y_booked');
        if ($booked_pax_total > 0) {
            $booked_pax_f_total += $booked_pax_total;
            $booked_pax_string .= 'Y' . $booked_pax_total . ' ';
        }
    }

    // Handle infant passengers for booked
    if (!empty($schedule->flight?->pax_inf_booked) && $schedule->flight?->pax_inf_booked != '-') {
        $booked_pax_total = $this->calculatePaxForCapacity($schedule->flight, 'pax_inf_booked');
        if ($booked_pax_total > 0) {
            $booked_pax_f_total .= '+' . $booked_pax_total . ' INF ';
        }
    }

    if (!empty($booked_pax_string)) {
        $pax_string = "<span class='lightBlueBtn'>ACT</span>&nbsp{$booked_pax_string}";
        $pax_total = $booked_pax_f_total;
    }

    // Calculate actual passengers
    $actual_pax_string = "";
    $actual_pax_f_total = 0;

    foreach ($capacityTypes as $capacityField => $fields) {
        if (!empty($schedule->flight?->{$capacityField}) && $schedule->flight?->{$capacityField} != '-') {
            $pax_actual_total = $this->calculatePaxForCapacity($schedule->flight, $fields['actual']);
            if ($pax_actual_total > 0) {
                $actual_pax_f_total += $pax_actual_total;
                $actual_pax_string .= $fields['code'] . $pax_actual_total . ' ';
            }
        }
    }

    // Handle flag_mvt_ldm for actual
    if (!empty($schedule->airline?->flag_mvt_ldm) && $schedule->airline?->flag_mvt_ldm != '-') {
        $pax_actual_total = $this->calculatePaxForCapacity($schedule->flight, 'pax_mvt_total');
        if ($pax_actual_total > 0) {
            $actual_pax_f_total += $pax_actual_total;
            $actual_pax_string .= 'Y' . $pax_actual_total . ' ';
        }
    }

    // Handle infant passengers for actual
    if (!empty($schedule->flight?->pax_inf_actual) && $schedule->flight?->pax_inf_actual != '-') {
        $pax_actual_total = $this->calculatePaxForCapacity($schedule->flight, 'pax_inf_actual');
        if ($pax_actual_total > 0) {
            $actual_pax_f_total .= '+' . $pax_actual_total . ' INF ';
        }
    }

    if (!empty($actual_pax_string)) {
        $pax_string = "<span class='lightBlueBtn'>ACT</span>&nbsp;{$actual_pax_string}";
        $pax_total = $actual_pax_f_total;
    }

    return [$pax_string, $pax_total];
}

private function calculatePaxForCapacity($flightOrThis, $paxField)
{
    $pax_total = 0;

    // Add from sector_ldm if exists
    if (isset($flightOrThis->sector_ldm) && count($flightOrThis->sector_ldm) > 0) {
        foreach ($flightOrThis->sector_ldm as $item) {
            $pax_total += is_numeric($item[$paxField]) ? $item[$paxField] : 0;
        }
    }

    // Add from direct field
    if (!empty($flightOrThis->{$paxField}) && $flightOrThis->{$paxField} != '-') {
        $pax_total += is_numeric($flightOrThis->{$paxField}) ? $flightOrThis->{$paxField} : 0;
    }

    return $pax_total;
}

private function calculateFlightDelays($schedule)
{
    $flight_delays = '';
    $delay_code_array = [];

    if (isset($schedule->flight?->flightdelays) && count($schedule->flight?->flightdelays) > 0) {
        if (count($schedule->flight?->flightdelays) > 1) {
            foreach ($schedule->flight?->flightdelays as $key => $delay) {
                if ($key == 0) {
                    $flight_delays .= $delay->delay_type;
                }
                if (!in_array($delay->delay_code, $delay_code_array) && count($delay_code_array) < 4) {
                    $delay_code_array[] = $delay->delay_code;
                    $flight_delays .= '/' . $delay->delay_code;
                }
            }
        } else {
            foreach ($schedule->flight?->flightdelays as $key => $delay) {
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

    return $flight_delays;
}

private function calculateDepartureTime($schedule)
{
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
        $dep_time = $atd['day_time'];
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
        $dep_title = 'ETD';
        $dep_time = $etd['day_time'];
        $dep_color = 'yellowBtn';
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

    return [$dep_time, $delayTime, $delay_color];
}

private function calculateArrivalTime($schedule)
{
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
        $arr_color = 'yellowBtn';
    } elseif (isset($sta) && !empty($sta)) {
        $arr_title = "STA";
        $arr_time = $sta['day_time'];
    }

    if (!empty($arr_time)) {
        $arr_time = "<span class='" . $arr_color . "'>" . $arr_title . "</span>&nbsp;" . $arr_time;
    }

    return $arr_time;
}

private function calculateFlightInfo($schedule)
{
    $flt_info = "Unknown";

    if (isset($schedule->flight?->ata) && !empty($schedule->flight?->ata) && $schedule->flight?->ata != "--" && formatTimestamps($schedule->flight?->ata) !== "--") {
        $flt_info = "Landed " . formatTimestamps($schedule->flight?->ata)['time'];
    } elseif ($schedule->flight?->status == "Cancelled") {
        $flt_info = "Cancelled";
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

    return $flt_info;
}

    public function getFlightMessages(Request $request)
    {

       $id                 = $request->flightId;
        $flightSchedules    = Flight::with(
            'airline:id,name,iata,icao,callsign',
            'departureAirport:id,country_id,name,city,icao_code,iata_code',
            'arrivalAirport:id,country_id,name,city,icao_code,iata_code',
            'aircraft:id,name,aircraft_type_id',
            'aircraft.aircraftType:id,icao,iata_name',
            'departureAirport.country:id,name',
            'arrivalAirport.country:id,name'
        )
            //->whereNotNull('arrival_airport_id')
            ->where('id', $id)
            ->first([
                'id',
                'id AS flight_id',
                'aircraft_id',
                'airline_id',
                'flight_datetime',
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
                'cargo_in_cabin'
            ]);
        return response()->json([
            'data' => new FlightWatchModalResource($flightSchedules),
            "success" => true
        ]);
    }

    public function getFlightPopup(Request $request)
    {
        $flight_id          = $request->get('flightId');
        $current_flight_id          = $request->get('flightId');
        $flightSchedules    = Flight::with(
            'sector_ldm',
            'airline:id,name,iata,icao,callsign,flag_mvt_ldm,picture',
            'departureAirport:id,country_id,name,city,icao_code,iata_code,timezone',
            'arrivalAirport:id,country_id,name,city,icao_code,iata_code,timezone',
            'aircraft:id,name,config_a,config_c,config_w,config_y,aircraft_type_id',
            'aircraft.aircraftType:id,icao,iata_name,config_a,config_c,config_w,config_y',
            'trcs'
        )
            //->whereNotNull('arrival_airport_id')
            ->where('id', $flight_id)
            ->first([
                'id',
                'id AS flight_id',
                'call_sign',
                'note_1',
                'note_2',
                'aircraft_id',
                'aircraft_type_id',
                'airline_id',
                'flight_datetime',
                'departure_airport_id',
                'arrival_airport_id',
                'scheduled_departure_time',
                'std_offset',
                'scheduled_arrival_time',
                'sta_offset',
                'flight_info',
                'flight_day',
                'std',
                'pta',
                'etd',
                'atd',
                'update_atd',
                'abn',
                'sta',
                'pta',
                'eta',
                'tdn',
                'ata',
                'update_ata',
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
                'capacity_r',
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
                'capacity_j',
                'route'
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
        $groupedFlightRosters = RosterService::with(['roster', 'service', 'rosterServiceEmployees'])->get();

        // For Sod Data

        $airport_id = $flight_details['departure_airport_id'];
        $datetime   = $flight_details['flight_datetime'];

        $date         = \Illuminate\Support\Carbon::parse($datetime)->format('Y-m-d');
        $startDate    = \Carbon\Carbon::parse($date. ' 00:00:00');
        $endDate      = Carbon::parse($date. ' 11:59:59');


        $firstQuery = DB::table('flights')
            ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->select('airline_sla.service_id as airline_sla_service_id','flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id','airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req','airline_sla_services.dep_staff_req','flights.itinerary','flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time','flights.flight_info','flights.airline_id','airline_sla_services.abbr','airline_sla_services.id AS service_id','airline_sla_services.departure_service','airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service','airline_sla_services.dep_release_time','airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
            ->where('flights.id', $flight_id)
            ->where('flights.departure_airport_id', $airport_id)
            ->where('airline_sla.airport_id', $airport_id)
            ->where('airline_sla_services.dep_staff_req', '>=', 1)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status','!=', 'Removed')
            ->whereNull('flights.deleted_at');
        $secondQuery = DB::table('flights')
            ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
            ->where('flights.id', $flight_id)
            ->where('flights.arrival_airport_id', $airport_id)
            ->where('airline_sla.airport_id', $airport_id)
            ->where('airline_sla_services.arr_staff_req', '>=', 1)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status','!=', 'Removed')
            ->whereNull('flights.deleted_at');
        $thirdQuery = DB::table('flights')
            ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
            ->where('flights.id', $flight_id)
            ->where('flights.departure_airport_id', $airport_id)
            ->where('airline_sla.airport_id', $airport_id)
            ->where('airline_sla_services.turn_staff_req', '>=', 1)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status','!=', 'Removed')
            ->whereNull('flights.deleted_at');

        $flights = $firstQuery->unionAll($secondQuery)->unionAll($thirdQuery)->get();

        return view('partials.modals.flight_details_popup_data', compact('flight_details', 'flight_messages', 'flight_delays', 'tab','groupedFlightRosters','current_flight_id',
            'flights', 'startDate', 'endDate'));
    }

    /**
     * Optimized version of getFlightPopup with caching and reduced queries
     */
    public function getOptimizedFlightPopup(Request $request)
    {
        $flight_id = $request->get('flightId');

        // Generate cache key for this specific flight popup
        $cacheKey = "flight_popup_{$flight_id}";

        return Cache::remember($cacheKey, 120, function () use ($flight_id, $request) {
            $view = $this->fetchOptimizedFlightPopupData($flight_id, $request);
            // Render the view to HTML string to avoid serialization issues
            return $view->render();
        });
    }

    /**
     * Fetch optimized flight popup data with reduced queries
     */
    private function fetchOptimizedFlightPopupData($flight_id, $request)
    {
        // Define current_flight_id for the view
        $current_flight_id = $flight_id;

        // Cache handling airports for 1 hour
        $h_airports = Cache::remember('h_airports', 3600, function() {
            return Airport::where('handling_airport', 1)->pluck('id')->toArray();
        });

        // Optimized flight query with selective relationships
        $flightSchedules = Flight::with([
            'airline:id,name,iata,icao,callsign,flag_mvt_ldm,picture',
            'departureAirport:id,country_id,name,city,icao_code,iata_code,timezone',
            'arrivalAirport:id,country_id,name,city,icao_code,iata_code,timezone',
            'aircraft:id,name,config_a,config_c,config_w,config_y,aircraft_type_id',
            'aircraft.aircraftType:id,icao,iata_name,config_a,config_c,config_w,config_y'
        ])
        ->where('id', $flight_id)
        ->select([
            'id', 'call_sign', 'note_1', 'note_2', 'aircraft_id', 'aircraft_type_id',
            'airline_id', 'flight_datetime', 'departure_airport_id', 'arrival_airport_id',
            'scheduled_departure_time', 'std_offset', 'scheduled_arrival_time', 'sta_offset',
            'flight_info', 'flight_day', 'std', 'pta', 'etd', 'atd', 'update_atd', 'abn',
            'sta', 'eta', 'tdn', 'ata', 'update_ata', 'etot', 'ptd', 'tsat', 'tobt',
            'ctot', 'eibt', 'pax_a_actual', 'pax_c_actual', 'pax_w_actual', 'pax_y_actual',
            'pax_mvt_total', 'pax_mvt_inf', 'pax_inf_actual', 'pax_adults_actual',
            'pax_m_actual', 'pax_f_actual', 'pax_ch_actual', 'cmp_total_wt', 'cmp_1_wt',
            'cmp_2_wt', 'cmp_3_wt', 'cmp_4_wt', 'cmp_5_wt', 'baggage', 'baggage_pcs',
            'cargo', 'cargo_pcs', 'mail', 'mail_pcs', 'fuel', 'capacity_f', 'capacity_w',
            'capacity_y', 'capacity_c', 'capacity_r', 'crew', 'deadhead_crew', 'cargo_in_cabin',
            'eic', 'eic_pcs', 'transit', 'transit_pcs', 'pax_a_booked', 'pax_c_booked',
            'pax_w_booked', 'pax_y_booked', 'pax_inf_booked', 'capacity_s', 'capacity_m',
            'capacity_j', 'route'
        ])
        ->first();

        if (!$flightSchedules) {
            return response()->json(['error' => 'Flight not found'], 404);
        }

        $flight_details = FlightWatchModalResource::make($flightSchedules)->toArray($request);

        // Optimized messages query - limit to recent messages and cache
        $messagesCacheKey = "flight_messages_{$flight_id}";
        $flight_messages = Cache::remember($messagesCacheKey, 60, function () use ($flight_id) {
            return Messages::with('mergeMessage')
                ->where('flight_id', $flight_id)
                ->orderBy('received_datetime', 'DESC')
                ->limit(50) // Limit to recent messages
                ->get()
                ->toArray();
        });

        // Convert array back to Collection for Blade template compatibility
        $flight_messages = collect($flight_messages);

        // Optimized delays query with caching
        $delaysCacheKey = "flight_delays_{$flight_id}";
        $flight_delays = Cache::remember($delaysCacheKey, 60, function () use ($flight_id) {
            $delays = FlightDelays::where('flight_id', $flight_id)->get();
            $processed = [];

            foreach ($delays as $delay) {
                if (!isset($processed[$delay->delay_code]) ||
                    $processed[$delay->delay_code]->created_at < $delay->created_at) {
                    $processed[$delay->delay_code] = $delay;
                }
            }

            return $processed;
        });

        // Determine tab based on handling airports
        $handling_airport = null;
        $tab = "all";
        if (in_array($flightSchedules->departure_airport_id, $h_airports)) {
            $tab = "departure";
            $handling_airport = $flightSchedules->departure_airport_id;
        } elseif (in_array($flightSchedules->arrival_airport_id, $h_airports)) {
            $tab = "arrival";
            $handling_airport = $flightSchedules->arrival_airport_id;
        }

        // Cache roster services for 1 hour
        $groupedFlightRosters = Cache::remember('roster_services', 3600, function () {
            return RosterService::with(['roster', 'service', 'rosterServiceEmployees'])->get();
        });

        // Optimized airline SLA queries with caching
        $airport_id = $flight_details['departure_airport_id'];
        $datetime = $flight_details['flight_datetime'];
        $date = Carbon::parse($datetime)->format('Y-m-d');
        $startDate = Carbon::parse($date . ' 00:00:00');
        $endDate = Carbon::parse($date . ' 11:59:59');

        $slaCacheKey = "flight_sla_{$flight_id}_{$airport_id}";
        $flights = Cache::remember($slaCacheKey, 300, function () use ($flight_id, $airport_id) {
            // Optimized single query instead of three UNION queries
            return DB::table('flights')
                ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
                ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
                ->select([
                    'airline_sla.service_id as airline_sla_service_id',
                    'flights.id as flight_id',
                    'airline_sla_services.turn_report_type',
                    'airline_sla_services.turn_release_type',
                    'airline_sla_services.turn_release_time',
                    'airline_sla_services.turn_report_time',
                    'flights.master_id',
                    'airline_sla_services.turn_staff_req',
                    'airline_sla_services.arr_staff_req',
                    'airline_sla_services.dep_staff_req',
                    'flights.itinerary',
                    'flights.scheduled_arrival_time',
                    'flights.sta',
                    'flights.eta',
                    'flights.ata',
                    'flights.std',
                    'flights.etd',
                    'flights.atd',
                    'flights.scheduled_departure_time',
                    'flights.flight_info',
                    'flights.airline_id',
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
                ])
                ->where('flights.id', $flight_id)
                ->where('airline_sla.airport_id', $airport_id)
                ->where('airline_sla_services.status', 'Active')
                ->where('flights.status', '!=', 'Removed')
                ->whereNull('flights.deleted_at')
                ->where(function ($query) {
                    $query->where('airline_sla_services.dep_staff_req', '>=', 1)
                          ->orWhere('airline_sla_services.arr_staff_req', '>=', 1)
                          ->orWhere('airline_sla_services.turn_staff_req', '>=', 1);
                })
                ->get();
        });

        return view('partials.modals.flight_details_popup_data', compact(
            'flight_details', 'flight_messages', 'flight_delays', 'tab',
            'groupedFlightRosters', 'current_flight_id', 'flights', 'startDate', 'endDate','handling_airport'
        ));
    }

    /**
     * Clear flight popup cache for a specific flight
     */
    public function clearFlightPopupCache($flight_id)
    {
        if ($flight_id) {
            Cache::forget("flight_popup_{$flight_id}");
            Cache::forget("flight_messages_{$flight_id}");
            Cache::forget("flight_delays_{$flight_id}");
            Cache::forget("flight_sla_{$flight_id}_*");
        } else {
            // Clear all flight popup related cache
            $keys = Cache::get('flight_popup_cache_keys', []);
            foreach ($keys as $key) {
                Cache::forget($key);
            }
            Cache::forget('flight_popup_cache_keys');
        }

    }
    /*public function clearFlightPopupCache(Request $request): JsonResponse
    {
        $flight_id = $request->get('flightId');

        if ($flight_id) {
            Cache::forget("flight_popup_{$flight_id}");
            Cache::forget("flight_messages_{$flight_id}");
            Cache::forget("flight_delays_{$flight_id}");
            Cache::forget("flight_sla_{$flight_id}_*");
        } else {
            // Clear all flight popup related cache
            $keys = Cache::get('flight_popup_cache_keys', []);
            foreach ($keys as $key) {
                Cache::forget($key);
            }
            Cache::forget('flight_popup_cache_keys');
        }

        return response()->json(['success' => true, 'message' => 'Flight popup cache cleared']);
    }*/


    public function addNewFormPopup(Request $request)
    {
        $flight     =   Flight::select('airline_id')->where('id', $request->flight_id)->first();

        $airline_id =   !empty($flight) ? $flight->airline_id : '';

        // $airlines               = Airline::query()->select('id', 'name', 'icao', 'iata')
        //     ->where('active', '=', 'Y')
        //     ->orderBy('name', 'asc')
        //     ->get();

        // $flight_numbersQ         =  FlightNumber::with('departureAirport')->with('arrivalAirport');
        // if ($airline_id != "") {
        //     $flight_numbersQ->where('airline_id', $airline_id);
        // }
        // $flight_numbers         =   $flight_numbersQ->get();

        // $airports = Airport::select('id', 'iata_code', 'icao_code')->orderBy('name', 'ASC')->get();

        // $aircraftTypesQ          = AircraftType::select('id', 'name', 'iata_name', 'icao', 'airline_id');
        // if ($airline_id != "") {
        //     $aircraftTypesQ->where('airline_id', $airline_id);
        // }
        // $aircraftTypes          = $aircraftTypesQ->orderBy('name', 'asc')->get();

        // $aircraftsQ = Aircraft::select('id', 'name', 'mvt_name');
        // if ($airline_id != "") {
        //     $aircraftsQ->where('airline_id', $airline_id);
        // }
        // $aircrafts  = $aircraftsQ->orderBy('name', 'asc')
        //     ->get();
        return view('partials.modals.add_flight_form_popup', compact('airline_id'));
    }

    public function addNewFlightSelectors(Request $request)
    {
        $flight     =   Flight::select('airline_id')->where('id', $request->flight_id)->first();

        $airline_id =   !empty($flight) ? $flight->airline_id : '';

        $airlines               = Airline::query()->select('id', 'name', 'icao', 'iata')
            ->where('active', '=', 'Y')
            ->orderBy('name', 'asc')
            ->get();

        // $flight_numbersQ         =  FlightNumber::with('departureAirport')->with('arrivalAirport');
        // if ($airline_id != "") {
        //     $flight_numbersQ->where('airline_id', $airline_id);
        // }
        // $flight_numbers         =   $flight_numbersQ->get();

        $airports = Airport::select('id', 'iata_code', 'icao_code')->orderBy('name', 'ASC')->get();

        // $aircraftTypesQ          = AircraftType::select('id', 'name', 'iata_name', 'icao', 'airline_id');
        // if ($airline_id != "") {
        //     $aircraftTypesQ->where('airline_id', $airline_id);
        // }
        // $aircraftTypes          = $aircraftTypesQ->orderBy('name', 'asc')->get();

        // $aircraftsQ = Aircraft::select('id', 'name', 'mvt_name');
        // if ($airline_id != "") {
        //     $aircraftsQ->where('airline_id', $airline_id);
        // }
        // $aircrafts  = $aircraftsQ->orderBy('name', 'asc')
        //     ->get();
        $flight_types = \App\Models\Admin\Flighttype::all();
        $data   =   [
            "airline_id"        =>  $airline_id,
            "airlines"          =>  $airlines,
            "airports"          =>  $airports,
            "flight_types"      =>  $flight_types,
            // "aircraft_types"    =>  $aircraftTypes,
            // "flight_numbers"    =>  $flight_numbers,
        ];
        return response()->json($data);

    }

    public function addFlightFromPopup(Request $request)
    {
        // return $request->all();
        // Validation
        $validator = Validator::make($request->all(), [
            'airline_id_main' => ['required'],
        ]);

        if ($validator->fails()) {
            return ajax_form_response($validator->errors()->first(), false, 'error_exception');
        }

        DB::beginTransaction();
        try {
            // Cached handling airports
            $h_airports = Cache::remember('h_airports', 3600, function () {
                return Airport::where('handling_airport', 1)->pluck('id')->toArray();
            });

            $airline = Airline::find($request->airline_id_main);
            if (!$airline) {
                return ajax_form_response('Invalid airline.', false, 'error_exception');
            }
            $timeZone = $request->timezone_mc;

            // --- Get / Create Flight Number ---
            $flight_number = null;
            $flight_number_id = $request->flight_number_id_main ?? null;

            $new_flight_number = $request->flight_number_main ?? null;
            $arrival_airport_id = $request->arrival_airport_id_main ?? null;
            $departure_airport_id = $request->departure_airport_id_main ?? null;

            if ($flight_number_id) {
                $flight_number = FlightNumber::find($flight_number_id);
            } elseif ($new_flight_number && $arrival_airport_id && $departure_airport_id) {

                if ($airline->iata) {
                    $new_flight_number = \Str::replaceFirst($airline->iata, '', $new_flight_number);
                }
                if ($airline->icao) {
                    $new_flight_number = \Str::replaceFirst($airline->icao, '', $new_flight_number);
                }

                $fn = preg_split("/[\s-]+/", $new_flight_number, 2)[1] ?? $new_flight_number;
                $flight_info = $airline->iata ? $airline->iata . ' ' . $fn : ($airline->icao ? $airline->icao . ' ' . $fn : $fn);

                $flight_number = FlightNumber::firstOrCreate(
                    [
                        'flight_info'          => $flight_info,
                        'airline_id'           => $airline->id,
                        'departure_airport_id' => $departure_airport_id,
                        'arrival_airport_id'   => $arrival_airport_id,
                    ],
                    ['flight_number' => $fn]
                );
            }

            if (!$flight_number) {
                return ajax_form_response("Flight number not created.", false, 'error_exception');
            }

            $departureAirportTZ    =   $flight_number?->departureAirport?->tz_database_time_zone;
            $arrivalAirportTZ      =   $flight_number?->arrivalAirport?->tz_database_time_zone;

            // --- Create Flights for Dates ---
            $departure_airport_id = $flight_number->departure_airport_id ?? null;
            $arrival_airport_id = $flight_number->arrival_airport_id ?? null;

            $std = $request->std_main;
            $sta = $request->sta_main;
            $aircraft_type_id = $request->aircraft_type_id_main;
            $aircraft_id = $request->aircraft_id_main;
            $mc_flight_id = $request->mc_flight_id;
            $svc_type_main =    $request->svc_type_main;
            $createdCount = 0;
            $updatedCount = 0;

            foreach ((array)$request->flight_datetime_main  as $k => $flight_date) {
                $date = Carbon::parse($flight_date);
                $flight_day = $date->day;
                $flight_datetime = $date->toDateString();

                $std_time = $std[$k];
                $sta_time = $sta[$k];
                $aircraftTypeId = $aircraft_type_id[$k] ?? null;
                $aircraftId     = $aircraft_id[$k] ?? null;
                $flight_type_id = $svc_type_main[$k];

                $stdParse = Carbon::parse("$flight_datetime $std_time");
                $staParse = Carbon::parse("$flight_datetime $sta_time");

                if($timeZone == "local"){
                    if (!empty($departureAirportTZ)) {
                        $flightDateTime = convertTimezone($stdParse, $departureAirportTZ, "UTC");
                        $stdParse = Carbon::parse("$flightDateTime");
                        $flight_datetime = Carbon::parse($flightDateTime)->format("Y-m-d");
                        $flight_day = (int) Carbon::parse($flightDateTime)->format('d');
                    }

                    if (!empty($arrivalAirportTZ)) {
                        $flightDateTime = convertTimezone($staParse, $arrivalAirportTZ, "UTC");
                        $staParse = Carbon::parse("$flightDateTime");
                    }
                }

                if ($staParse->lessThan($stdParse)) {
                    $staParse->addDay();
                }

                $scheduled_departure_time = $stdParse->format("Y-m-d H:i:s");
                $scheduled_arrival_time   = $staParse->format("Y-m-d H:i:s");

                $flight_identifier = preg_replace('/\s+/', '', $flight_number->flight_info).'/'.$flight_day;

                if ($mc_flight_id[$k] > 0) {
                    $flight_id = $mc_flight_id[$k];
                    $flight = Flight::where('id',$flight_id)->first();
                    if (!empty($flight)) {
                        $flight->update([
                            'airline_id'               => $airline->id,
                            'master_id'                => $flight_number->id,
                            'flight_type_id'            => $flight_type_id??null,
                            'flight_info'              => $flight_number->flight_info,
                            'flight_day'               => $flight_day,
                            'flight_identifier'         => $flight_identifier,
                            'aircraft_type_id'         => $aircraftTypeId,
                            'aircraft_id'              => $aircraftId,
                            'departure_airport_id'     => $departure_airport_id,
                            'arrival_airport_id'       => $arrival_airport_id,
                            'flight_datetime'          => $flight_datetime,
                            'scheduled_departure_time' => $scheduled_departure_time,
                            'scheduled_arrival_time'   => $scheduled_arrival_time,
                            'departure_date'           => $stdParse->toDateString(),
                            'arrival_date'             => $staParse->toDateString(),
                            'std'                      => $scheduled_departure_time,
                            'sta'                      => $scheduled_arrival_time,
                            'created_by_email'         => 3,
                            'created_at'               => now(),
                            'updated_at'               => now(),
                        ]);

                        $flightSequenceData = [
                            'airline_id'               => $airline->id,
                            'flight_date'              => $flight_datetime,
                            'flight_day'               => $flight_day,
                            'flight_info'              => $flight_number->flight_info,
                            'scheduled_departure_time' => $scheduled_departure_time,
                            'scheduled_arrival_time'   => $scheduled_arrival_time,
                            'arrival_airport_id'       => $arrival_airport_id,
                            'departure_airport_id'     => $departure_airport_id,
                            'aircraft_type_id'         => $aircraftTypeId,
                            'aircraft_id'              => $aircraftId,
                        ];

                        FlightSequences::where('flight_id',$flight_id)->update($flightSequenceData);
                        $updatedCount++;
                    }
                } else {
                    // Prevent duplicate flights
                    $flightExist = Flight::where('flight_identifier', $flight_identifier)
                        ->whereDate('scheduled_departure_time', Carbon::parse($flight_datetime)->toDateString())
                        ->where(function ($q) use ($departure_airport_id) {
                            $q->whereIn('departure_airport_id', [$departure_airport_id, 0])
                              ->orWhereNull('departure_airport_id');
                        })
                        ->where(function ($q) use ($arrival_airport_id) {
                            $q->whereIn('arrival_airport_id', [$arrival_airport_id, 0])
                              ->orWhereNull('arrival_airport_id');
                        })
                        ->first();

                    if ($flightExist) {
                        continue;
                    }

                    // --- Create Flight ---
                    $flight = Flight::create([
                        'airline_id'               => $airline->id,
                        'master_id'                => $flight_number->id,
                        'flight_info'              => $flight_number->flight_info,
                        'flight_day'               => $flight_day,
                        'flight_identifier'         => $flight_identifier,
                        'aircraft_type_id'         => $aircraftTypeId,
                        'aircraft_id'              => $aircraftId,
                        'flight_type_id'           => $flight_type_id??null,
                        'departure_airport_id'     => $departure_airport_id,
                        'arrival_airport_id'       => $arrival_airport_id,
                        'flight_datetime'          => $flight_datetime,
                        'scheduled_departure_time' => $scheduled_departure_time,
                        'scheduled_arrival_time'   => $scheduled_arrival_time,
                        'departure_date'           => $stdParse->toDateString(),
                        'arrival_date'             => $staParse->toDateString(),
                        'std'                      => $scheduled_departure_time,
                        'sta'                      => $scheduled_arrival_time,
                        'create_type'              => 'Manual',
                        'creation_source'          => 'Manually Create',
                        'created_by_email'         => 2,
                    ]);

                    if ($flight) {
                        // Find handling airport
                        $h_airport = in_array($flight->departure_airport_id, $h_airports)
                            ? $flight->departure_airport_id
                            : (in_array($flight->arrival_airport_id, $h_airports) ? $flight->arrival_airport_id : 0);

                        // Find previous sequence for positioning
                        $flightSequence = FlightSequences::where('airline_id', $flight->airline_id)
                            ->where('scheduled_arrival_time', '<', $flight->scheduled_departure_time)
                            ->where(function ($q) use ($h_airport) {
                                $q->where('departure_airport_id', $h_airport)
                                  ->orWhere('arrival_airport_id', $h_airport);
                            })
                            ->orderByDesc('scheduled_arrival_time')
                            ->first();

                        FlightSequences::create([
                            'flight_id'                => $flight->id,
                            'airline_id'               => $flight->airline_id,
                            'flight_date'              => $flight->flight_datetime,
                            'flight_day'               => $flight->flight_day,
                            'flight_info'              => $flight->flight_info,
                            'scheduled_departure_time' => $flight->scheduled_departure_time,
                            'scheduled_arrival_time'   => $flight->scheduled_arrival_time,
                            'arrival_airport_id'       => $flight->arrival_airport_id,
                            'departure_airport_id'     => $flight->departure_airport_id,
                            'aircraft_type_id'         => $flight->aircraft_type_id,
                            'aircraft_id'              => $flight->aircraft_id,
                            'row'                      => $flightSequence->row ?($flightSequence->row+1): 1,
                            'column'                   => isset($flightSequence) ? $flightSequence->column + 1 : 1,
                        ]);

                        $createdCount++;
                    }
                }

            }

            if ($createdCount > 0 || $updatedCount > 0) {
                DB::commit();
                return ajax_form_response([], true, "Flight Created Total: {$createdCount}, Updated Total: {$updatedCount}");
            }

            DB::rollBack();
            return ajax_form_response("No new flights created.", false, 'error_exception');

        } catch (\Exception $e) {
            DB::rollBack();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }
    }

    public function manualScheduleSubmit(Request $request)
    {
        // return $request->all();
        DB::beginTransaction();
        try {
            $h_airports = Cache::remember('h_airports', 3600, function () {
                return Airport::where('handling_airport', 1)->pluck('id')->toArray();
            });

            $airline_id = $request->airline_id_ms;
            $airline = Airline::find($airline_id);
            if (!$airline) {
                return ajax_form_response('Invalid airline.', false, 'error_exception');
            }

            $flight_number = null;
            $flight_number_id = $request->flight_number_id_ms;

            $timeZone = $request->timezone_ms;

            $new_flight_number = $request->flight_number_ms ?? null;
            $arrival_airport_id = $request->arrival_airport_id_ms ?? null;
            $departure_airport_id = $request->departure_airport_id_ms ?? null;

            if ($flight_number_id) {
                $flight_number = FlightNumber::find($flight_number_id);
            } elseif ($new_flight_number && $arrival_airport_id && $departure_airport_id) {

                if ($airline->iata) {
                    $new_flight_number = \Str::replaceFirst($airline->iata, '', $new_flight_number);
                }
                if ($airline->icao) {
                    $new_flight_number = \Str::replaceFirst($airline->icao, '', $new_flight_number);
                }

                $fn = preg_split("/[\s-]+/", $new_flight_number, 2)[1] ?? $new_flight_number;
                $flight_info = $airline->iata ? $airline->iata . ' ' . $fn : ($airline->icao ? $airline->icao . ' ' . $fn : $fn);

                $flight_number = FlightNumber::firstOrCreate(
                    [
                        'flight_info'          => $flight_info,
                        'airline_id'           => $airline->id,
                        'departure_airport_id' => $departure_airport_id,
                        'arrival_airport_id'   => $arrival_airport_id,
                    ],
                    ['flight_number' => $fn]
                );
            }

            if (!$flight_number) {
                return ajax_form_response("Flight number not created.", false, 'error_exception');
            }

            $departure_airport_id = $flight_number->departure_airport_id ?? null;
            $arrival_airport_id   = $flight_number->arrival_airport_id ?? null;

            $departureAirportTZ    =   $flight_number?->departureAirport?->tz_database_time_zone;
            $arrivalAirportTZ      =   $flight_number?->arrivalAirport?->tz_database_time_zone;


            $from             = $request->from_ms;
            $to               = $request->to_ms;
            $period           = $request->period;
            $std              = $request->std_ms;
            $sta              = $request->sta_ms;
            $aircraft_type_id = $request->aircraft_type_id_ms;
            $aircraft_id      = $request->aircraft_id_ms;
            $svc_type         = $request->svc_type_ms;

            $flightsToInsert = [];
            $flightsToUpdate = [];
            $sequencesToInsert = [];

            $currentMonth = Carbon::now('UTC')->month;
            $currentYear  = Carbon::now('UTC')->year;

            if (count($from) > 0) {
                for ($i = 0; $i < count($from); $i++) {
                    $periodDays     = $period[$i];
                    $std_time       = $std[$i];
                    $sta_time       = $sta[$i];
                    $aircraftTypeId = $aircraft_type_id[$i] ?? null;
                    $aircraftId     = $aircraft_id[$i] ?? null;
                    $flight_type_id       =   $svc_type[$i]??null;

                    $fromDate   = Carbon::createFromFormat('d-M-Y', $from[$i]);
                    $toDate     = Carbon::createFromFormat('d-M-Y', $to[$i]);
                    $periodSchedules = CarbonPeriod::create($fromDate, $toDate);

                    foreach ($periodSchedules as $date) {
                        if (in_array($date->format('N'), $periodDays)) {
                            $flight_datetime = $date->format('Y-m-d');
                            $flight_day = $date->day;

                            $stdParse = Carbon::parse("$flight_datetime $std_time");
                            $staParse = Carbon::parse("$flight_datetime $sta_time");

                            if($timeZone == "local"){
                                if (!empty($departureAirportTZ)) {
                                    $flightDateTime = convertTimezone($stdParse, $departureAirportTZ, "UTC");
                                    $stdParse = Carbon::parse("$flightDateTime");
                                    $flight_datetime = Carbon::parse($flightDateTime)->format("Y-m-d");
                                    $flight_day = (int) Carbon::parse($flightDateTime)->format('d');
                                }

                                if (!empty($arrivalAirportTZ)) {
                                    $flightDateTime = convertTimezone($staParse, $arrivalAirportTZ, "UTC");
                                    $staParse = Carbon::parse("$flightDateTime");
                                }
                            }

                            if ($staParse->lessThan($stdParse)) {
                                $staParse->addDay();
                            }

                            $scheduled_departure_time = $stdParse->format("Y-m-d H:i:s");
                            $scheduled_arrival_time   = $staParse->format("Y-m-d H:i:s");

                            $std_offset     =   null;
                            $sta_offset     =   null;
                            if (!empty($departureAirportTZ)) {
                                $std_offset = getTimezoneOffsetAt($departureAirportTZ, $scheduled_departure_time);
                            }

                            if (!empty($arrivalAirportTZ)) {
                                $sta_offset = getTimezoneOffsetAt($arrivalAirportTZ, $scheduled_arrival_time);
                            }
                            // return $flight_number->flight_info.'=='.$flight_day.'=='.$flight_datetime;

                            $flight_identifier = preg_replace('/\s+/', '', $flight_number->flight_info).'/'.$flight_day;

                            $flightExist = Flight::where('flight_identifier', $flight_identifier)
                                ->whereDate('scheduled_departure_time',Carbon::parse($flight_datetime)->toDateString())
                                ->where(function ($q) use ($departure_airport_id) {
                                    $q->whereIn('departure_airport_id', [$departure_airport_id, 0])
                                      ->orWhereNull('departure_airport_id');
                                })
                                ->where(function ($q) use ($arrival_airport_id) {
                                    $q->whereIn('arrival_airport_id', [$arrival_airport_id, 0])
                                      ->orWhereNull('arrival_airport_id');
                                })
                                ->first();

                            if (empty($flightExist)) {
                                $flightsToInsert[] = [
                                    'airline_id'               => $airline->id,
                                    'master_id'                => $flight_number->id,
                                    'flight_info'              => $flight_number->flight_info,
                                    'flight_day'               => $flight_day,
                                    'flight_identifier'         =>  $flight_identifier,
                                    'aircraft_type_id'         => $aircraftTypeId,
                                    'aircraft_id'              => $aircraftId,
                                    'flight_type_id'            =>  $flight_type_id,
                                    'departure_airport_id'     => $departure_airport_id,
                                    'arrival_airport_id'       => $arrival_airport_id,
                                    'flight_datetime'          => $flight_datetime,
                                    'scheduled_departure_time' => $scheduled_departure_time,
                                    'scheduled_arrival_time'   => $scheduled_arrival_time,
                                    'departure_date'           => $stdParse->toDateString(),
                                    'arrival_date'             => $staParse->toDateString(),
                                    'std'                      => $scheduled_departure_time,
                                    'sta'                      => $scheduled_arrival_time,
                                    'std_offset'               => $std_offset??null,
                                    'sta_offset'               => $sta_offset??null,
                                    'create_type'              => 'Manual',
                                    'creation_source'          => 'Manual Schedule',
                                    'created_by_email'         => 2,
                                    'created_at'               => now(),
                                    'updated_at'               => now(),
                                ];
                            } else {
                                $flightsToUpdate[] = [
                                    'id'                       => $flightExist->id,
                                    'airline_id'               => $airline->id,
                                    'master_id'                => $flight_number->id,
                                    'flight_info'              => $flight_number->flight_info,
                                    'flight_day'               => $flight_day,
                                    'flight_identifier'         =>  $flight_identifier,
                                    'aircraft_type_id'         => $aircraftTypeId,
                                    'aircraft_id'              => $aircraftId,
                                    'flight_type_id'            =>  $flight_type_id,
                                    'departure_airport_id'     => $departure_airport_id,
                                    'arrival_airport_id'       => $arrival_airport_id,
                                    'flight_datetime'          => $flight_datetime,
                                    'scheduled_departure_time' => $scheduled_departure_time,
                                    'scheduled_arrival_time'   => $scheduled_arrival_time,
                                    'departure_date'           => $stdParse->toDateString(),
                                    'arrival_date'             => $staParse->toDateString(),
                                    'std'                      => $scheduled_departure_time,
                                    'sta'                      => $scheduled_arrival_time,
                                    'std_offset'               => $std_offset??null,
                                    'sta_offset'               => $sta_offset??null,
                                    'create_type'              => 'Manual',
                                    'creation_source'          => 'Manual Schedule',
                                    'created_by_email'         => 3,
                                    'updated_at'               => now(),
                                ];

                            }
                        }
                    }
                }
            }

            // return $flightsToUpdate;

            $createdCount = 0;
            $updatedCount = 0;

            // ✅ bulk insert flights
            if (!empty($flightsToInsert)) {
                Flight::insert($flightsToInsert);
                $createdCount = count($flightsToInsert);

                // nayi flights ke IDs nikalni hongi sequences banane ke liye
                $newFlights = Flight::whereIn('flight_info', array_column($flightsToInsert, 'flight_info'))
                        ->whereIn('flight_datetime', array_column($flightsToInsert, 'flight_datetime'))
                        ->whereIn('flight_day', array_column($flightsToInsert, 'flight_day'))
                        ->whereIn('create_type', array_column($flightsToInsert, 'create_type'))
                        ->get();

                foreach ($newFlights as $flightCreate) {
                    $h_airport = in_array($flightCreate->departure_airport_id, $h_airports)
                        ? $flightCreate->departure_airport_id
                        : (in_array($flightCreate->arrival_airport_id, $h_airports) ? $flightCreate->arrival_airport_id : 0);

                    $flightSequence = FlightSequences::where('airline_id', $flightCreate->airline_id)
                        ->where('scheduled_arrival_time', '<', $flightCreate->scheduled_departure_time)
                        ->where(function ($q) use ($h_airport) {
                            $q->where('departure_airport_id', $h_airport)
                              ->orWhere('arrival_airport_id', $h_airport);
                        })
                        ->orderByDesc('scheduled_arrival_time')
                        ->first();

                    $sequencesToInsert[] = [
                        'flight_id'                => $flightCreate->id,
                        'airline_id'               => $flightCreate->airline_id,
                        'flight_date'              => $flightCreate->flight_datetime,
                        'flight_day'               => $flightCreate->flight_day,
                        'flight_info'              => $flightCreate->flight_info,
                        'scheduled_departure_time' => $flightCreate->scheduled_departure_time,
                        'scheduled_arrival_time'   => $flightCreate->scheduled_arrival_time,
                        'arrival_airport_id'       => $flightCreate->arrival_airport_id,
                        'departure_airport_id'     => $flightCreate->departure_airport_id,
                        'aircraft_type_id'         => $flightCreate->aircraft_type_id,
                        'aircraft_id'              => $flightCreate->aircraft_id,
                        'row'                      => $flightSequence->row ?? 0,
                        'column'                   => isset($flightSequence) ? $flightSequence->column + 1 : 0,
                        'created_at'               => now(),
                        'updated_at'               => now(),
                    ];
                }
            }

            // ✅ bulk insert/update FlightSequences (duplicate na ho)
            if (!empty($sequencesToInsert)) {
                FlightSequences::upsert(
                    $sequencesToInsert,
                    ['flight_id'], // ensure duplicate na bane same flight ke liye
                    [
                        'airline_id', 'flight_date', 'flight_day', 'flight_info',
                        'scheduled_departure_time', 'scheduled_arrival_time',
                        'arrival_airport_id', 'departure_airport_id',
                        'aircraft_type_id', 'aircraft_id', 'row', 'column', 'updated_at'
                    ]
                );
            }

            // ✅ bulk update flights
            if (!empty($flightsToUpdate)) {
                Flight::upsert(
                    $flightsToUpdate,
                    ['id'],
                    [
                        'aircraft_type_id', 'aircraft_id', 'departure_airport_id', 'arrival_airport_id',
                        'flight_datetime','flight_day','flight_identifier', 'scheduled_departure_time', 'scheduled_arrival_time',
                        'departure_date', 'arrival_date', 'std', 'sta','std_offset','sta_offset','created_by_email','updated_at'
                    ]
                );
                $updatedCount = count($flightsToUpdate);

                // ✅ Separate arrays for update and insert
                $sequencesToUpdate = [];
                $sequencesToInsert = [];

                foreach ($flightsToUpdate as $flightSeqToUpdate) {
                    $flightSeq = FlightSequences::where('flight_id', $flightSeqToUpdate['id'])->first();

                    if (!empty($flightSeq)) {
                        // ✅ Existing sequence - prepare for update
                        $sequencesToUpdate[] = [
                            'id'                       => $flightSeq->id,
                            'airline_id'               => $flightSeqToUpdate['airline_id'],
                            'flight_date'              => $flightSeqToUpdate['flight_datetime'],
                            'flight_day'               => $flightSeqToUpdate['flight_day'],
                            'flight_info'              => $flightSeqToUpdate['flight_info'],
                            'scheduled_departure_time' => $flightSeqToUpdate['scheduled_departure_time'],
                            'scheduled_arrival_time'   => $flightSeqToUpdate['scheduled_arrival_time'],
                            'arrival_airport_id'       => $flightSeqToUpdate['arrival_airport_id'],
                            'departure_airport_id'     => $flightSeqToUpdate['departure_airport_id'],
                            'aircraft_type_id'         => $flightSeqToUpdate['aircraft_type_id'],
                            'aircraft_id'              => $flightSeqToUpdate['aircraft_id'],
                            'row'                      => $flightSeq->row, // Existing row preserve
                            'column'                   => $flightSeq->column, // Existing column preserve
                            'updated_at'               => now(),
                        ];
                    } else {
                        // ✅ New sequence - prepare for insert
                        $h_airport = in_array($flightSeqToUpdate['departure_airport_id'], $h_airports)
                            ? $flightSeqToUpdate['departure_airport_id']
                            : (in_array($flightSeqToUpdate['arrival_airport_id'], $h_airports) ? $flightSeqToUpdate['arrival_airport_id'] : 0);

                        $flightSequence = FlightSequences::where('airline_id', $flightSeqToUpdate['airline_id'])
                            ->where('scheduled_arrival_time', '<', $flightSeqToUpdate['scheduled_departure_time'])
                            ->where(function ($q) use ($h_airport) {
                                $q->where('departure_airport_id', $h_airport)
                                  ->orWhere('arrival_airport_id', $h_airport);
                            })
                            ->orderByDesc('scheduled_arrival_time')
                            ->first();

                        $sequencesToInsert[] = [
                            'flight_id'                => $flightSeqToUpdate['id'],
                            'airline_id'               => $flightSeqToUpdate['airline_id'],
                            'flight_date'              => $flightSeqToUpdate['flight_datetime'],
                            'flight_day'               => $flightSeqToUpdate['flight_day'],
                            'flight_info'              => $flightSeqToUpdate['flight_info'],
                            'scheduled_departure_time' => $flightSeqToUpdate['scheduled_departure_time'],
                            'scheduled_arrival_time'   => $flightSeqToUpdate['scheduled_arrival_time'],
                            'arrival_airport_id'       => $flightSeqToUpdate['arrival_airport_id'],
                            'departure_airport_id'     => $flightSeqToUpdate['departure_airport_id'],
                            'aircraft_type_id'         => $flightSeqToUpdate['aircraft_type_id'],
                            'aircraft_id'              => $flightSeqToUpdate['aircraft_id'],
                            'row'                      => $flightSequence->row ?? 0,
                            'column'                   => isset($flightSequence) ? $flightSequence->column + 1 : 0,
                            'created_at'               => now(),
                            'updated_at'               => now(),
                        ];
                    }
                }

                // ✅ Bulk update existing sequences
                if (!empty($sequencesToUpdate)) {
                    foreach ($sequencesToUpdate as $seqUpdate) {
                        FlightSequences::where('id', $seqUpdate['id'])->update([
                            'airline_id'               => $seqUpdate['airline_id'],
                            'flight_date'              => $seqUpdate['flight_date'],
                            'flight_day'               => $seqUpdate['flight_day'],
                            'flight_info'              => $seqUpdate['flight_info'],
                            'scheduled_departure_time' => $seqUpdate['scheduled_departure_time'],
                            'scheduled_arrival_time'   => $seqUpdate['scheduled_arrival_time'],
                            'arrival_airport_id'       => $seqUpdate['arrival_airport_id'],
                            'departure_airport_id'     => $seqUpdate['departure_airport_id'],
                            'aircraft_type_id'         => $seqUpdate['aircraft_type_id'],
                            'aircraft_id'              => $seqUpdate['aircraft_id'],
                            'updated_at'               => $seqUpdate['updated_at'],
                        ]);
                    }
                }

                // ✅ Bulk insert new sequences
                if (!empty($sequencesToInsert)) {
                    FlightSequences::insert($sequencesToInsert);
                }

                // ✅ Alternative: More efficient bulk update using upsert with IDs
                /*if (!empty($sequencesToUpdate)) {
                    FlightSequences::upsert(
                        $sequencesToUpdate,
                        ['id'], // Use ID for existing records
                        [
                            'airline_id', 'flight_date', 'flight_day', 'flight_info',
                            'scheduled_departure_time', 'scheduled_arrival_time',
                            'arrival_airport_id', 'departure_airport_id',
                            'aircraft_type_id', 'aircraft_id', 'updated_at'
                            // Note: row and column excluded to preserve existing values
                        ]
                    );
                }*/

            }



            if ($createdCount > 0 || $updatedCount > 0) {
                DB::commit();
                return ajax_form_response([], true, "Flight Created Total: {$createdCount}, Updated Total: {$updatedCount}");
            }

            DB::rollBack();
            return ajax_form_response("No new flights created.", false, 'error_exception');

        } catch (\Exception $e) {
            DB::rollBack();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }
    }



    /*public function manualScheduleSubmit(Request $request)
    {
        DB::beginTransaction();
        try {
            $h_airports = Cache::remember('h_airports', 3600, function () {
                return Airport::where('handling_airport', 1)->pluck('id')->toArray();
            });

            $airline_id             =   $request->airline_id_ms;
            $airline = Airline::find($airline_id);
            if (!$airline) {
                return ajax_form_response('Invalid airline.', false, 'error_exception');
            }

            $flight_number = null;
            $flight_number_id       =   $request->flight_number_id_ms;

            $new_flight_number = $request->flight_number_main ?? null;
            $arrival_airport_id = $request->arrival_airport_id_ms ?? null;
            $departure_airport_id = $request->departure_airport_id_ms ?? null;

            if ($flight_number_id) {
                $flight_number = FlightNumber::find($flight_number_id);
            } elseif ($new_flight_number && $arrival_airport_id && $departure_airport_id) {
                $fn = preg_split("/[\s-]+/", $new_flight_number, 2)[1] ?? $new_flight_number;

                $flight_info = $fn;
                if ($airline->iata) {
                    $flight_info = $airline->iata . ' ' . $fn;
                } elseif ($airline->icao) {
                    $flight_info = $airline->icao . ' ' . $fn;
                }

                $flight_number = FlightNumber::firstOrCreate(
                    [
                        'flight_info'          => $flight_info,
                        'airline_id'           => $airline->id,
                        'departure_airport_id' => $departure_airport_id,
                        'arrival_airport_id'   => $arrival_airport_id,
                    ],
                    [
                        'flight_number' => $fn,
                    ]
                );
            }

            if (!$flight_number) {
                return ajax_form_response("Flight number not created.", false, 'error_exception');
            }
            $departure_airport_id = $flight_number->departure_airport_id ?? null;
            $arrival_airport_id = $flight_number->arrival_airport_id ?? null;

            $from               =   $request->from_ms;
            $to                 =   $request->to_ms;
            $period             =   $request->period;
            $std                =   $request->std_ms;
            $sta                =   $request->sta_ms;
            $aircraft_type_id   =   $request->aircraft_type_id_ms;
            $aircraft_id        =   $request->aircraft_id_ms;
            $svc_type           =   $request->svc_type_main;

            $createdCount = 0;
            $updatedCount = 0;
            if (count($from) > 0) {
                for ($i=0; $i < count($from); $i++) {

                    $periodDays     =   $period[$i];
                    $std_time       =   $std[$i];
                    $sta_time       =   $sta[$i];
                    $aircraftTypeId =   $aircraft_type_id[$i]??null;
                    $aircraftId     =   $aircraft_id[$i]??null;
                    $svcType        =   $svc_type[$i]??null;

                    $fromDate   = Carbon::createFromFormat('d-M-Y', $from[$i]);
                    $toDate     = Carbon::createFromFormat('d-M-Y', $to[$i]);
                    $periodDays = $period[$i];

                    $periodSchedules = CarbonPeriod::create($fromDate, $toDate);


                    foreach ($periodSchedules as $date) {
                        if (in_array($date->format('N'), $periodDays)) {
                            $flight_datetime = $date->format('Y-m-d');
                            $flight_day = $date->day;

                            $stdParse = Carbon::parse("$flight_datetime $std_time");
                            $staParse = Carbon::parse("$flight_datetime $sta_time");

                            if ($staParse->lessThan($stdParse)) {
                                $staParse->addDay();
                            }

                            $scheduled_departure_time = $stdParse->format("Y-m-d H:i:s");
                            $scheduled_arrival_time   = $staParse->format("Y-m-d H:i:s");

                            $flightExist = Flight::where('flight_info', $flight_number->flight_info)
                                ->where('flight_day', $flight_day)
                                ->whereDate('flight_datetime', $flight_datetime)
                                ->when($departure_airport_id, function ($q) use ($departure_airport_id) {
                                    $q->whereIn('departure_airport_id', [$departure_airport_id, 0])
                                      ->orWhereNull('departure_airport_id');
                                })
                                ->when($arrival_airport_id, function ($q) use ($arrival_airport_id) {
                                    $q->whereIn('arrival_airport_id', [$arrival_airport_id, 0])
                                      ->orWhereNull('arrival_airport_id');
                                })
                                ->first();

                            $flightCreate = "";

                            if (!$flightExist) {
                                $flightCreate = Flight::create([
                                    'airline_id'               => $airline->id,
                                    'master_id'                => $flight_number->id,
                                    'flight_info'              => $flight_number->flight_info,
                                    'flight_day'               => $flight_day,
                                    'aircraft_type_id'         => $aircraftTypeId,
                                    'aircraft_id'              => $aircraftId,
                                    'departure_airport_id'     => $departure_airport_id,
                                    'arrival_airport_id'       => $arrival_airport_id,
                                    'flight_datetime'          => $flight_datetime,
                                    'scheduled_departure_time' => $scheduled_departure_time,
                                    'scheduled_arrival_time'   => $scheduled_arrival_time,
                                    'departure_date'           => $stdParse->toDateString(),
                                    'arrival_date'             => $staParse->toDateString(),
                                    'std'                      => $scheduled_departure_time,
                                    'sta'                      => $scheduled_arrival_time,
                                    'create_type'              => 'Manual Schedule',
                                    'created_by_email'         => 2,
                                ]);
                            } else {
                                $flightExist->update([
                                    'aircraft_type_id'         => $aircraftTypeId,
                                    'aircraft_id'              => $aircraftId,
                                    'departure_airport_id'     => $departure_airport_id,
                                    'arrival_airport_id'       => $arrival_airport_id,
                                    'flight_datetime'          => $flight_datetime,
                                    'scheduled_departure_time' => $scheduled_departure_time,
                                    'scheduled_arrival_time'   => $scheduled_arrival_time,
                                    'departure_date'           => $stdParse->toDateString(),
                                    'arrival_date'             => $staParse->toDateString(),
                                    'std'                      => $scheduled_departure_time,
                                    'sta'                      => $scheduled_arrival_time,
                                ]);
                            }

                            if (!empty($flightCreate)) {
                                $h_airport = in_array($flightCreate->departure_airport_id, $h_airports)
                                    ? $flightCreate->departure_airport_id
                                    : (in_array($flightCreate->arrival_airport_id, $h_airports) ? $flightCreate->arrival_airport_id : 0);

                                $flightSequence = FlightSequences::where('airline_id', $flightCreate->airline_id)
                                    ->where('scheduled_arrival_time', '<', $flightCreate->scheduled_departure_time)
                                    ->where(function ($q) use ($h_airport) {
                                        $q->where('departure_airport_id', $h_airport)
                                          ->orWhere('arrival_airport_id', $h_airport);
                                    })
                                    ->orderByDesc('scheduled_arrival_time')
                                    ->first();

                                FlightSequences::create([
                                    'flight_id'                => $flightCreate->id,
                                    'airline_id'               => $flightCreate->airline_id,
                                    'flight_date'              => $flightCreate->flight_datetime,
                                    'flight_day'               => $flightCreate->flight_day,
                                    'flight_info'              => $flightCreate->flight_info,
                                    'scheduled_departure_time' => $flightCreate->scheduled_departure_time,
                                    'scheduled_arrival_time'   => $flightCreate->scheduled_arrival_time,
                                    'arrival_airport_id'       => $flightCreate->arrival_airport_id,
                                    'departure_airport_id'     => $flightCreate->departure_airport_id,
                                    'aircraft_type_id'         => $flightCreate->aircraft_type_id,
                                    'aircraft_id'              => $flightCreate->aircraft_id,
                                    'row'                      => $flightSequence->row ?? 0,
                                    'column'                   => isset($flightSequence) ? $flightSequence->column + 1 : 0,
                                ]);

                                $createdCount++;
                            }


                        }
                    } //end foreach loop


                }//end for loop
            }

            if ($createdCount > 0 || $updatedCount > 0) {
                DB::commit();
                return ajax_form_response([], true, "Flight Created Total: {$createdCount}, Updated Total: {$updatedCount}");
            }

            DB::rollBack();
            return ajax_form_response("No new flights created.", false, 'error_exception');
        } catch (\Exception $e) {
            DB::rollBack();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }
    }*/


    public function flightExist(Request $request)
    {
        $flight_id = $request->flight_id ?? '';
        $date = Carbon::parse($request->flight_datetime);
        $flight_datetime = $date->format("Y-m-d");
        $master_id  =   $request->flight_number_id;

        $flight_q   =   Flight::query();

        if (!empty($flight_id)) {
            $flight_q->where('id', '!=', $flight_id);
        }

        $flight = $flight_q->where('master_id', $master_id)
            ->whereDate('flight_datetime', Carbon::parse($flight_datetime)->toDateString())
            ->select(
                'id',
                'flight_datetime',
                'master_id',
                'flight_info',
                'flight_type_id',
                DB::raw("DATE_FORMAT(scheduled_departure_time, '%H:%i') as scheduled_departure_time"),
                DB::raw("DATE_FORMAT(scheduled_arrival_time, '%H:%i') as scheduled_arrival_time"),
                'aircraft_id',
                'aircraft_type_id'
            )
            ->first();

        if (!empty($flight)) {
            return $flight;
            // return $flight->flight_info . " is already exist on date: " . $flight_datetime;
        } else {
            return "";
        }
    }

    public function editFlightPopupForm(Request $request)
    {
        $flight     =   Flight::where('id', $request->flight_id)->first();
        if (!empty($flight)) {
            $airline_id =   !empty($flight) ? $flight->airline_id : '';

            $airlines               = Airline::query()->select('id', 'name', 'icao', 'iata')
                ->where('id', $airline_id)
                // ->orderBy('name', 'asc')
                ->get();

            $flight_numbersQ         =  FlightNumber::with('departureAirport')->with('arrivalAirport');
            if ($airline_id != "") {
                $flight_numbersQ->where('airline_id', $airline_id);
            }
            $flight_numbers         =   $flight_numbersQ->get();

            $airports = Airport::select('id', 'iata_code', 'icao_code')->orderBy('name', 'ASC')->get();

            $aircraftTypesQ          = AircraftType::select('id', 'name', 'iata_name', 'icao', 'airline_id');
            if ($airline_id != "") {
                $aircraftTypesQ->where('airline_id', $airline_id);
            }
            $aircraftTypes          = $aircraftTypesQ->orderBy('name', 'asc')->get();

            $aircraftsQ = Aircraft::select('id', 'name', 'mvt_name');
            if ($airline_id != "") {
                $aircraftsQ->where('airline_id', $airline_id);
            }
            $aircrafts  = $aircraftsQ->orderBy('name', 'asc')
                ->get();
            return view('partials.modals.edit_flight_form_popup', compact('airlines', 'airports', 'aircrafts', 'aircraftTypes', 'flight', 'flight_numbers'));
        } else {
            return 0;
        }
    }

    public function updateFlightPopupForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'airline_id'        =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $flight = Flight::where('id', $request->flight_id)->first();
            if (!empty($flight)) {
                $airline = Airline::where('id', $request->airline_id)->first();

                $flight_number_id   =   $request->flight_number_id ?? '';
                $flight_number   =   $request->flight_number_main ?? '';
                $arrival_airport_id   =   $request->arrival_airport_id_main ?? '';
                $departure_airport_id   =   $request->departure_airport_id_main ?? '';



                if (!empty($flight_number_id)) {
                    $flight_number      =   FlightNumber::where('id', $flight_number_id)->first();
                }
                /*elseif(!empty($flight_number) && !empty($arrival_airport_id) && !empty($departure_airport_id))
                {
                    $parts = preg_split("/[\s-]+/", $flight_number, 2);
                    if (count($parts) > 1) {
                        $fn     =   trim($parts[1]);
                    } else {
                        $fn     =   $flight_number;
                    }

                    $flight_info    =   $fn;
                    if (!empty($airline)) {
                        if (!empty($airline->iata)) {
                            $flight_info    =   $airline->iata.' '.$fn;
                        } elseif (!empty($airline->icao)) {
                            $flight_info    =   $airline->icao.' '.$fn;
                        }
                    }

                    $flight_number  =   FlightNumber::where([
                            'flight_info'               =>  $flight_info,
                            'airline_id'                =>  $airline->id,
                            'departure_airport_id'      =>  $departure_airport_id,
                            'arrival_airport_id'        =>  $arrival_airport_id,
                        ])->first();

                    if (empty($flight_number)) {
                        $flight_number     =   FlightNumber::create([
                            'flight_number'         =>  $fn,
                            'flight_info'           =>  $flight_info,
                            'airline_id'            =>  $airline->id,
                            'departure_airport_id'  =>  $departure_airport_id,
                            'arrival_airport_id'    =>  $arrival_airport_id,
                        ]);
                    }
                }*/

                if (!empty($flight_number)) {
                    $date = Carbon::parse($request->datetime_main);
                    $flight_day    =   $date->day;
                    $flight_datetime = $date->format("Y-m-d");

                    $result = $flight->update([
                        'airline_id'                =>  $airline->id,
                        'master_id'                 =>  $flight_number->id,
                        'flight_info'               =>  $flight_number->flight_info,
                        'flight_day'                =>  $flight_day,
                        'aircraft_type_id'          =>  $request->aircraft_type_id ?? NULL,
                        'aircraft_id'               =>  $request->aircraft_id ?? NULL,
                        'departure_airport_id'      =>  $flight_number->departure_airport_id,
                        'arrival_airport_id'        =>  $flight_number->arrival_airport_id,
                        'flight_datetime'           =>  $flight_datetime,
                        'scheduled_departure_time'  =>  $request->std,
                        'scheduled_arrival_time'    =>  $request->sta,
                        'departure_date'            =>  $request->std,
                        'arrival_date'              =>  $request->sta,
                        'std'                       =>  $request->std,
                        'etd'                       =>  $request->etd,
                        'atd'                       =>  $request->atd,
                        'ctot'                       =>  $request->ctot,
                        'etot'                       =>  $request->etot,
                        'abn'                       =>  $request->abn,
                        'sta'                       =>  $request->sta,
                        'eta'                      =>  $request->eta,
                        'tdn'                       =>  $request->tdn,
                        'eibt'                       =>  $request->eibt,
                        'ata'                       =>  $request->ata,
                    ]);
                    if (!empty($result)) {
                        flightSequenceByFlightNumber($flight_datetime);

                        $reply = 1;
                        $msg = "Flight update.";
                    }
                } else {
                    $msg = "Flight number not created.";
                }
            } else {
                $msg = "Flight not found.";
            }
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function airlineFilterChange(Request $request)
    {
        $airline_id = $request->airline_id ?? 0;

        $flight_numbers         =   FlightNumber::with('departureAirport')->with('arrivalAirport')
            ->where('airline_id', $airline_id)
            ->get();


        $aircraftTypes          =   AircraftType::select('id', 'name', 'iata_name', 'icao', 'airline_id')
            ->where('airline_id', $airline_id)
            ->orderBy('name', 'asc')
            ->get();


        $aircrafts              =   Aircraft::select('id', 'name', 'mvt_name')
            ->where('airline_id', $airline_id)
            ->orderBy('name', 'asc')
            ->get();


        $flight_number_options = "<option  value=''>Select</option>";
        if (isset($flight_numbers) && count($flight_numbers) > 0) {
            foreach ($flight_numbers as $key => $flight_number) {
                $airport_detail = $flight_number->departureAirport?->iata_code ?? null;
                $airport_detail .= ' - ' . $flight_number->arrivalAirport?->iata_code ?? null;
                $flight_info = substr($flight_number->flight_info, 2);
                $flight_number_options .= "<option value='" . $flight_number->id . "'>" . $flight_info . ' ' . $airport_detail  . "</option>";
            }
        }

        $aircraft_type_options  =   "<option  value=''>Select</option>";
        if (isset($aircraftTypes) && count($aircraftTypes) > 0) {
            foreach ($aircraftTypes as $key => $aircraftType) {
                $aircraft_type_options .= "<option value='" . $aircraftType->id . "'>" . $aircraftType->icao . "</option>";
            }
        }

        $aircraft_reg_options  =   "<option  value=''>Select</option>";
        if (isset($aircrafts) && count($aircrafts) > 0) {
            foreach ($aircrafts as $key => $aircraft) {
                $aircraft_reg_options .= "<option value='" . $aircraft->id . "'>" . $aircraft->name . "</option>";
            }
        }

        $data   =   [
            'flight_number_options'    =>  $flight_number_options,
            'aircraft_type_options'    =>  $aircraft_type_options,
            'aircraft_reg_options'    =>  $aircraft_reg_options,
        ];
        return $data;
    }

    public function mergeFlightPopupForm(Request $request)
    {
        $flight     =   Flight::where('id', $request->flight_id)->first();
        if (!empty($flight)) {
            $airline_id =   !empty($flight) ? $flight->airline_id : '';

            $airline               = Airline::query()->select('id', 'name', 'icao', 'iata')
                ->where('id', $airline_id)
                ->first();

            $selected_flight_numbersQ   =  FlightNumber::with('departureAirport')->with('arrivalAirport');
            $selected_flight_numbersQ->where('id', $flight->master_id);
            if ($airline_id != "") {
                $selected_flight_numbersQ->where('airline_id', $airline_id);
            }
            $selected_flight_number     =   $selected_flight_numbersQ->first();


            $startDate              =   Carbon::parse($flight->flight_datetime)->startOfDay();
            $endDate                =   Carbon::parse($flight->flight_datetime)->endOfDay();
            $merging_flightsQ     =   Flight::with('flightNumber');
            $merging_flightsQ->where('id', '<>', $flight->id)
                ->where('status','Active')
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->where('scheduled_arrival_time', '>=', $startDate)
                        ->where('scheduled_departure_time', '<=', $endDate);
                });
            if ($airline_id != "") {
                $merging_flightsQ->where('airline_id', $airline_id);
            }
            $merging_flights     =   $merging_flightsQ->whereNotNull('airline_id')->orderBy('scheduled_departure_time')->get();

            // $flight_messages    = Messages::where('flight_id', $flight->id)->orderBy('received_datetime', 'DESC')->get();
            // $flight_messages    = collect($flight_messages->toArray());

            return view('partials.modals.merge_flight_form_popup', compact('airline', 'flight', 'selected_flight_number', 'merging_flights'));
        } else {
            return 0;
        }
    }

    public function mergeFlightMessages(Request $request)
    {
        $response = "";
        /*$messages = Messages::whereIn('id',$request->selected_msgs)->get();
        if (isset($messages) && count($messages) > 0) {
            foreach ($messages as $key => $msg) {
                $response .='<div class="col-md-6 mb-8">
                    <div class="form-group">
                        <label class="w-175px fw-semibold table-heading-conf mb-0" for="msg">'.$msg->message_type.' Message<span class="text-danger" >*</span></label>
                        <textarea class="form-control input rounded" rows="10" placeholder="BA1234" required="required" name="" id="msg">'.$msg->message.'</textarea>
                    </div>
                    <div class="form-group">
                        <label class="w-175px fw-semibold table-heading-conf mb-0" for="received_datetime_main">Received Date<span class="text-danger" >*</span></label>

                        <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 cancellation_received_at" value="'.$msg->received_datetime.'" name="received_datetime_main" id="received_datetime_main" type="text" />

                        <div class="text-danger" id="error_received_datetime_main"></div>
                    </div>
                </div>';
            }
            // $response .='<div class="col-md-12"><div class="checkbox-group" style="position: relative;top: 10px!important;">';

            // foreach ($messages as $key => $msg) {
            //     $response .= '<input type="checkbox" id="checkbox1"><label for="checkbox1">'.$msg->message_type.'</label>';
            // }
            // $response .= '</div></div>';
        }*/
        $flight_messages    = Messages::where('flight_id', $request->merge_flight_id)->orderBy('received_datetime', 'DESC')->get();
        $flight_messages    = collect($flight_messages->toArray());
        return view('partials.modals.merge_flight_messages_tabs', compact('flight_messages'));
    }

    public function mergeFlightCheckedMessages(Request $request)
    {
        $response = "";
        $messages = Messages::whereIn('id', $request->selected_msgs)->get();
        if (isset($messages) && count($messages) > 0) {
            foreach ($messages as $key => $msg) {
                $response .= '<div class="col-md-6 mb-8">
                    <div class="form-group">
                        <label class="w-175px fw-semibold table-heading-conf mb-0" for="msg_' . $msg->id . '">' . $msg->message_type . ' Message<span class="text-danger" >*</span></label>
                        <textarea class="form-control input rounded" rows="10" placeholder="BA1234" required="required" name="messages[' . $msg->id . ']" id="msg_' . $msg->id . '">' . $msg->message . '</textarea>
                    </div>
                    <div class="form-group">
                        <label class="w-175px fw-semibold table-heading-conf mb-0" for="rdt_' . $msg->id . '">Received Date<span class="text-danger" >*</span></label>

                        <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 cancellation_received_at" value="' . $msg->received_datetime . '" name="received_datetimes[' . $msg->id . ']" id="rdt_' . $msg->id . '" type="text" />

                        <div class="text-danger" id="error_received_datetime_main"></div>
                    </div>
                </div>';
            }
        }
        return $response;
    }

    public function mergeFlightSubmit(Request $request)
    {
        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $airline_id    =   $request->airline_id;
            $datetime_main    =   $request->datetime_main;
            $flight_id    =   $request->flight_id;
            $merge_flight_id    =   $request->merge_flight_id;
            $messages   =   $request->messages;
            $received_datetimes   =   $request->received_datetimes;
            $flight_cancel = $request->flight_cancel ?? "";
            if (isset($messages) && count($messages) > 0) {
                foreach ($messages as $m_key => $message) {

                    $message_body       = trim($message);
                    $message_id         = '000';
                    $message_subject    = 'copy message entry';
                    $message_source     = trim($request->get('user_email'));
                    $message_received   = $received_datetimes[$m_key];
                    if ($message_body) {
                        $message_type = IMAPMsgs::getMsgType($message_body);
                        if (empty($message_type)) {
                            $message_type = Str::before($message_body, "\n");
                        }
                        $exist = Messages::where('flight_id', $request->flight_id)->where('received_datetime', '>', $received_datetimes[$m_key])->first();

                        $copy_msg = Messages::select('id', 'message_id')->where('id', $m_key)->first();

                        $new_message    = IMAPMsgs::create([
                            'message_type'      => trim($message_type),
                            'message_no'        => $message_id,
                            'message'           => $message_body,
                            'source'            => $message_source,
                            'subject'           => $message_subject,
                            'attachment'        => "",
                            'received_datetime' => $message_received,
                            'created_at'        => Carbon::now('UTC')->toDateTimeString(),
                            'merge_message_id'  =>  $copy_msg->message_id,
                        ]);

                        if (empty($exist)) {
                            createFlightSchedule($new_message);
                            $new_msg = Messages::where('message_id', $new_message->id)->first();
                            if (!empty($new_msg)) {
                                $new_msg->update([
                                    'merge_message_id' => $copy_msg->id,
                                ]);
                            }
                        } else {
                            $attribute_message  = [
                                'flight_id'         => $flight_id,
                                'message_type'      => $new_message->message_type,
                                'message_id'        => $new_message->id,
                                'message'           => $new_message->message,
                                'is_arrival'        => 0,
                                'subject'           => $new_message->subject ?? '',
                                'source'            => $new_message->source ?? '',
                                'received_datetime' => $new_message->received_datetime,
                                'merge_message_id'  => $copy_msg->id,
                                'created_at'        => Carbon::now()->toDateTimeString(),
                                'updated_at'        => Carbon::now()->toDateTimeString()
                            ];
                            Messages::create($attribute_message);
                        }
                    }
                }
            }
            if (isset($flight_cancel) && !empty($flight_cancel)) {
                $result = Flight::where('id', $merge_flight_id)->update([
                    'status'                    =>  'Removed',
                ]);
                FlightSequences::where('flight_id', $merge_flight_id)->delete();
                flightSequenceByFlightNumber($datetime_main);
            }
            $reply = 1;
            $msg = "Merge flight.";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function pairedFlightPopup(Request $request)
    {
        $user_id = $request->user_id;
        $flight     =   Flight::where('id', $request->flight_id)->first();
        if (!empty($flight)) {
            $airline_id =   !empty($flight) ? $flight->airline_id : 0;

            $airline               = Airline::query()->select('id', 'name', 'icao', 'iata')
                ->where('id', $airline_id)
                ->first();

            $departure_airport_id   =   $flight->departure_airport_id;
            $arrival_airport_id     =   $flight->arrival_airport_id;
            $inbound_flights        =   [];
            $inbound_pairing_flight =   "";
            $outbound_flights       =   [];
            $outbound_pairing_flight =   "";
            $startDate              =   Carbon::parse($flight->flight_datetime)->startOfDay();
            $endDate                =   Carbon::parse($flight->flight_datetime)->endOfDay();

            // $h_airports             = Airport::where('handling_airport', 1)->pluck('id')->toArray();
            $h_airports = Cache::remember('h_airports', 3600, function() {
                return Airport::where('handling_airport', 1)->pluck('id')->toArray();
            });
            if (in_array($departure_airport_id, $h_airports)) {
                $outbound_flights    =   Flight::with('flightNumber')
                    ->where('id', $flight->id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->where("status","<>","Removed")
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();
                $outbound_pairing_flight = $flight->id;

                $paired_flight = FlightSequences::with('flight:id,status')->select('id', 'flight_id', 'paired_id')
                    ->where('flight_id', $flight->id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->whereHas('flight', fn($query) => $query->where('status','<>','Removed'))
                    ->first();
                if (!empty($paired_flight)) {
                    $inbound_pairing_flight    =   $paired_flight->paired_id;
                }

                $endDateTime = Carbon::create($flight->scheduled_departure_time);
                $startDateTime = $endDateTime->copy()->subHours(24);
                $inbound_flights   =   Flight::with('flightNumber')
                    ->where('arrival_airport_id', $departure_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
                    ->where("status","<>","Removed")
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();
            } elseif (in_array($arrival_airport_id, $h_airports)) {

                $inbound_flights    =   Flight::with('flightNumber')
                    ->where('id', $flight->id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->where("status","<>","Removed")
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();

                $inbound_pairing_flight = $flight->id;

                $paired_flight = FlightSequences::with('flight:id,status')->select('id', 'flight_id', 'paired_id')
                    ->where('paired_id', $flight->id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->whereHas('flight', fn($query) => $query->where('status','<>','Removed'))
                    ->first();
                if (!empty($paired_flight)) {
                    $outbound_pairing_flight    =   $paired_flight->flight_id;
                }

                $startDateTime = Carbon::create($flight->scheduled_arrival_time);
                $endDateTime = $startDateTime->copy()->addHours(24);
                // return $startDateTime.'=='.$endDateTime;
                // $startDate              =   Carbon::parse($flight->scheduled_arrival_time)->startOfDay();
                // $endDate                =   Carbon::parse($flight->flight_datetime)->endOfDay();

                $outbound_flights   =   Flight::with('flightNumber')
                    ->where('departure_airport_id', $arrival_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
                    ->where("status","<>","Removed")
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();
            }

            return view('partials.modals.paired_flight_form_popup', compact('airline', 'flight', 'inbound_flights', 'outbound_flights', 'outbound_pairing_flight', 'inbound_pairing_flight', 'user_id'));
        } else {
            return 0;
        }
    }

    public function pairedFlightSubmit(Request $request)
    {
        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $inbound_flight     =   Flight::where('id', $request->inbound_flight_id)->first();
            FlightDayPairing::create([
                'flight_id'         =>  $request->inbound_flight_id,
                'pairing_flight_id' =>  $request->outbound_flight_id,
                'pairing_date'      =>  $inbound_flight->scheduled_departure_time,
                'created_by_id'     =>  $request->created_by_id,
                'type'              =>  'Pair'
            ]);

            flightSequenceByFlightNumber($request->datetime_main);
            $reply = 1;
            $msg = "Pair flight.";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function unPairedFlightSubmit(Request $request)
    {
        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $inbound_flight     =   Flight::where('id', $request->inbound_flight_id)->first();
            FlightDayPairing::create([
                'flight_id'         =>  $request->inbound_flight_id,
                'pairing_flight_id' =>  $request->outbound_flight_id,
                'pairing_date'      =>  $inbound_flight->scheduled_departure_time,
                'created_by_id'     =>  $request->created_by_id,
                'type'              =>  'Unpair'
            ]);

            flightSequenceByFlightNumber($request->datetime_main);
            $reply = 1;
            $msg = "Un-Pair flight.";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function getFlightInfo(Request $request)
    {
        $id                 = $request->get('flightId');
        $flightSchedules    = Flight::with(
            'catering',
            'zone_seating',
            'chat_ssr',
            'sector_ldm',
            'airline:id,name,iata,icao,callsign,flag_mvt_ldm',
            'departureAirport:id,country_id,name,city,icao_code,iata_code,handling_airport',
            'arrivalAirport:id,country_id,name,city,icao_code,iata_code,handling_airport',
            'aircraft:id,name,aircraft_type_id,config_a,config_c,config_w,config_y',
            'aircraft.aircraftType:id,icao,iata_name,airline_id',
            'departureAirport.country:id,name',
            'arrivalAirport.country:id,name',
            'aircraftType:id,icao,iata_name,airline_id'
        )
            ->where('id', $id)
            ->first([
                'id',
                'id AS flight_id',
                'aircraft_id',
                'aircraft_type_id',
                'airline_id',
                'flight_datetime',
                'departure_airport_id',
                'flight_number_id',
                'master_id',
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
                'pax_jmp_actual',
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
                'eic_pcs',
                'transit_pcs',
                'transit',
                'eic',
                'fuel',
                'capacity_f',
                'capacity_w',
                'capacity_y',
                'capacity_c',
                'capacity_r',
                'crew',
                'deadhead_crew',
                'cargo_in_cabin',
                'call_sign',
                'gate',
                'gate_dep',
                'pos',
                'etot',
                'ptd',
                'ctot',
                'tobt',
                'eibt',
                'tsat',
                'flight_special',
                'flight_booking_status',
                'flight_schedule_info',
                'flight_docs_check',
                'flight_ramp',
                'flight_other',
                'ckin_desk_used',
                'ckin_desk_no',
                'pax_a_booked',
                'pax_c_booked',
                'pax_w_booked',
                'pax_y_booked',
                'pax_inf_booked',
                'note_1',
                'note_2',
                'capacity_s',
                'capacity_m',
                'capacity_j'
            ]);


        $flight_details         = FlightWatchModalResource::make($flightSchedules)->toArray($request);

        $airlines               = Airline::query()->select('id', 'name', 'icao', 'iata')
                                ->where('active', '=', 'Y')
                                ->orderByRaw('ISNULL(name), name ASC')
                                ->get();

        $aircraftTypes          = AircraftType::select('id', 'name', 'iata_name', 'icao', 'airline_id')
            ->orderBy('name', 'asc')
            ->where('airline_id', $flight_details['airline_id'])
            ->get();

        $master_aircraftTypes   = AircraftType::select('id', 'name', 'iata_name', 'icao')
            ->orderBy('name', 'asc')
            ->whereNot('airline_id', $flight_details['airline_id'])
            ->get();

        $aircrafts              = Aircraft::select('id', 'name', 'mvt_name')
            ->orderBy('name', 'asc')
            ->where('airline_id', $flight_details['airline_id'])
            ->get();

        $trc                    = TRC::where('flight_id', $flight_details['id'])->first();
        $ckin                   = CKIN::where('flight_id', $flight_details['id'])->orderBy('id', 'desc')->first();
        $flight_numbers         = FlightNumber::with('departureAirport', 'arrivalAirport')->where('airline_id', $flight_details['airline_id'])->get();
        $flight_delays_master   = FlightDelays::where('flight_id', '=', $id)->get();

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
        $airport = Airport::select('id', 'iata_code', 'icao_code')->get();

        //-------------------Roster work---------------------------
        // $flight = Flight::where('id', $flightSchedules['arrival_airport_id'])
        //     ->orWhere('id', $flightSchedules['departure_airport_id'])
        //     ->first();

        // if ($flight) {
        //     $airportId = $flight->id;
        //     $rosterData = Roster::where('airport_id', $airportId)
        //         ->where('status', 1)
        //         ->first();

        //     $arrival_airport = 0;
        //     $departure_airport = 0;
        //     if ($rosterData) {
        //         if ($rosterData->airport_id == $flightSchedules['arrival_airport_id']) {
        //             $departure_airport = 1;
        //         } elseif ($flightSchedules['arrival_airport_id']) {
        //             $arrival_airport = 1;
        //         }
        //     }

        //     if ($rosterData) {
        //         $airline_ids = json_decode($rosterData->airline_id, true);
        //         $fromDate = \Carbon\Carbon::parse($rosterData->from)->format('Y-m-d');
        //         // $toDate = $fromDate;
        //         // $fromDate = $rosterData->from;
        //         // $toDate = $rosterData->to;
        //         $departureFlights = DB::table('flights')
        //             ->where(function ($query) use ($airportId) {
        //                 $query->where('departure_airport_id', $airportId)
        //                     ->orWhere('arrival_airport_id', $airportId);
        //             })
        //             ->whereIn('airline_id', $airline_ids)
        //             // ->whereBetween(DB::raw('DATE(flight_datetime)'), [$fromDate, $toDate])
        //             ->where(DB::raw('DATE(flight_datetime)'), '=', $fromDate)
        //             ->get();
        //     } else {

        //         $airline_ids = [$flightSchedules->airline_id];
        //         $fromDate = \Carbon\Carbon::parse($flightSchedules->flight_datetime)->format('Y-m-d');
        //         $toDate = $fromDate;

        //         $departure_airport_id = $flightSchedules->departure_airport_id;
        //         $arrival_airport_id = $flightSchedules->arrival_airport_id;

        //         $departureFlights = DB::table('flights')
        //             ->where(column: function ($query) use ($departure_airport_id,) {
        //                 $query->where('departure_airport_id',  $departure_airport_id)
        //                     ->orWhere('arrival_airport_id',  $departure_airport_id);
        //             })
        //             ->whereIn('airline_id', $airline_ids)
        //             ->where(DB::raw('DATE(flight_datetime)'), '=', $fromDate)
        //             ->get();
        //     }

        // } else {
        //     $departureFlights = [];
        // }


        // $departureAirlineSlaData = DB::table('airline_sla')
        //     ->leftJoin('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
        //     ->whereIn('airline_sla.airline_id', $airline_ids)
        //     ->where('airline_sla.airport_id', $airportId)
        //     ->where(function ($query) {
        //         $query->where('airline_sla_services.departure_service', 1)
        //             ->orWhere('airline_sla_services.arrival_service', 1)
        //             ->orWhere('airline_sla_services.turnaround_service', 1);
        //     })
        //     ->select('airline_sla.*', 'airline_sla_services.*', 'airline_sla_services.name as service_name', 'airline_sla_services.abbr as service_abbr')
        //     ->get();

        // $arrival_data = Airport::where('id', $flightSchedules['arrival_airport_id'])
        //     ->Where('handling_airport', 1)
        //     ->first();

        // $departure_data = Airport::where('id', $flightSchedules['departure_airport_id'])
        //     ->Where('handling_airport', 1)
        //     ->first();

        // $departureCombinedData = $departureFlights->map(function ($flight) use ($departureAirlineSlaData, $arrival_data, $departure_data) {

        //     $services = $departureAirlineSlaData->where('airline_id', $flight->airline_id);
        //     if ($arrival_data && !$departure_data) {
        //         $flight->services = $services->where('arrival_service', 1)->values();
        //     }
        //     if ($departure_data && !$arrival_data) {
        //         $flight->services = $services->where('departure_service', 1)->values();
        //     }
        //     return $flight;
        // });

        // $employees = User::get();
        // $employeeDetails = \DB::table('hrm_employees')
        //     ->whereIn('user_id', $employees->pluck('id'))
        //     ->get()
        //     ->keyBy('id');

        // $include_roster_staff = $request->include_roster_staff;
        // $airportName = Airport::find($airportId);

        // $flightID = $request->FlightID;

        // $fromDate = $rosterData->from??"";
        // $toDate = $rosterData->to??"";
//        dd($flight_details);
        return view(
            'partials.widgets.custom.flight_information_data',
            compact(
                'flight_details',
                'airlines',
                'aircraftTypes',
                'aircrafts',
                'flight_numbers',
                // 'master_aircraftTypes',
                'flight_delays',
                'trc',
                'airport',
                // 'flightID',
                // 'departureCombinedData',
                // 'employees',
                // 'airportName',
                // 'airportId',
                // 'airline_ids',
                // 'fromDate',
                // 'toDate',
                // 'employeeDetails',
                // 'include_roster_staff',
                // 'arrival_airport',
                // 'departure_airport'
            )
        );
    }

    public function loadFIStaff(Request $request){
        $flightId   =   $request->flightId;

        $flightSchedules = Flight::where('id', $flightId)->first();

        $flight_details         = FlightWatchModalResource::make($flightSchedules)->toArray($request);

        $flight = Flight::where('id', $flightSchedules['arrival_airport_id'])
            ->orWhere('id', $flightSchedules['departure_airport_id'])
            ->first();

        if ($flight) {
            $airportId = $flight->id;
            $rosterData = Roster::where('airport_id', $airportId)
                ->where('status', 1)
                ->first();

            $arrival_airport = 0;
            $departure_airport = 0;
            if ($rosterData) {
                if ($rosterData->airport_id == $flightSchedules['arrival_airport_id']) {
                    $departure_airport = 1;
                } elseif ($flightSchedules['arrival_airport_id']) {
                    $arrival_airport = 1;
                }
            }

            if ($rosterData) {
                $airline_ids = json_decode($rosterData->airline_id, true);
                $fromDate = \Carbon\Carbon::parse($rosterData->from)->format('Y-m-d');
                // $toDate = $fromDate;
                // $fromDate = $rosterData->from;
                // $toDate = $rosterData->to;
                $departureFlights = DB::table('flights')
                    ->where(function ($query) use ($airportId) {
                        $query->where('departure_airport_id', $airportId)
                            ->orWhere('arrival_airport_id', $airportId);
                    })
                    ->whereIn('airline_id', $airline_ids)
                    // ->whereBetween(DB::raw('DATE(flight_datetime)'), [$fromDate, $toDate])
                    ->where(DB::raw('DATE(flight_datetime)'), '=', $fromDate)
                    ->get();
            } else {

                $airline_ids = [$flightSchedules->airline_id];
                $fromDate = \Carbon\Carbon::parse($flightSchedules->flight_datetime)->format('Y-m-d');
                $toDate = $fromDate;

                $departure_airport_id = $flightSchedules->departure_airport_id;
                $arrival_airport_id = $flightSchedules->arrival_airport_id;

                $departureFlights = DB::table('flights')
                    ->where(column: function ($query) use ($departure_airport_id,) {
                        $query->where('departure_airport_id',  $departure_airport_id)
                            ->orWhere('arrival_airport_id',  $departure_airport_id);
                    })
                    ->whereIn('airline_id', $airline_ids)
                    ->where(DB::raw('DATE(flight_datetime)'), '=', $fromDate)
                    ->get();
            }

        } else {
            $departureFlights = [];
        }


        $departureAirlineSlaData = DB::table('airline_sla')
            ->leftJoin('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->whereIn('airline_sla.airline_id', $airline_ids)
            ->where('airline_sla.airport_id', $airportId)
            ->where(function ($query) {
                $query->where('airline_sla_services.departure_service', 1)
                    ->orWhere('airline_sla_services.arrival_service', 1)
                    ->orWhere('airline_sla_services.turnaround_service', 1);
            })
            ->select('airline_sla.*', 'airline_sla_services.*', 'airline_sla_services.name as service_name', 'airline_sla_services.abbr as service_abbr')
            ->get();

        $arrival_data = Airport::where('id', $flightSchedules['arrival_airport_id'])
            ->Where('handling_airport', 1)
            ->first();

        $departure_data = Airport::where('id', $flightSchedules['departure_airport_id'])
            ->Where('handling_airport', 1)
            ->first();

        $departureCombinedData = $departureFlights->map(function ($flight) use ($departureAirlineSlaData, $arrival_data, $departure_data) {

            $services = $departureAirlineSlaData->where('airline_id', $flight->airline_id);
            if ($arrival_data && !$departure_data) {
                $flight->services = $services->where('arrival_service', 1)->values();
            }
            if ($departure_data && !$arrival_data) {
                $flight->services = $services->where('departure_service', 1)->values();
            }
            return $flight;
        });

        $employees = User::get();
        $employeeDetails = \DB::table('hrm_employees')
            ->whereIn('user_id', $employees->pluck('id'))
            ->get()
            ->keyBy('id');

        $include_roster_staff = $request->include_roster_staff;
        $airportName = Airport::find($airportId);

        $flightID = $request->flightId;

        $fromDate = $rosterData->from??"";
        $toDate = $rosterData->to??"";
        return view(
            'partials.modals.flight_information_modals.fi_staff_detail',
            compact(
                'flight_details',
                // 'airlines',
                // 'aircraftTypes',
                // 'aircrafts',
                // 'flight_numbers',
                // // 'master_aircraftTypes',
                // 'flight_delays',
                // 'trc',
                // 'airport',

                'flightID',
                'departureCombinedData',
                'employees',
                'airportName',
                'airportId',
                'airline_ids',
                'fromDate',
                'toDate',
                'employeeDetails',
                'include_roster_staff',
                'arrival_airport',
                'departure_airport'
            )
        );
    }

    /**
     * Optimized flight info endpoint with caching and reduced queries
     */
    public function getOptimizedFlightInfo(Request $request)
    {
        $flightId = $request->get('flightId');

        if (!$flightId) {
            return response()->json(['error' => 'Flight ID is required'], 400);
        }

        // Cache key for this specific flight's info
        $cacheKey = "optimized_flight_info_{$flightId}";

        return Cache::remember($cacheKey, 300, function () use ($flightId, $request) {
            return $this->fetchOptimizedFlightInfoData($flightId, $request);
        });
    }

    /**
     * Fetch optimized flight info data with minimal queries
     */
    private function fetchOptimizedFlightInfoData($flightId, $request)
    {
        $employeeID = Employee::where('user_id', $request->userId)->select('user_id', 'id')->first()->id;
        $AuthEmployeeAirportIds  = EmployeeAuthorizedAirport::where('employee_id', $employeeID)->pluck('airport_id')->toArray();
        $AuthEmployeeAirlineIds  = EmployeeAuthorizedAirline::where('employee_id', $employeeID)
            ->pluck('airline_id')
            ->toArray();

        // Get flight with minimal relationships
        $flightSchedules = Flight::with([
            'airline:id,name,iata,icao,callsign,flag_mvt_ldm',
            'departureAirport:id,country_id,name,city,icao_code,iata_code,handling_airport',
            'arrivalAirport:id,country_id,name,city,icao_code,iata_code,handling_airport',
            'aircraft:id,name,aircraft_type_id,config_a,config_c,config_w,config_y',
            'aircraft.aircraftType:id,icao,iata_name,airline_id',
            'departureAirport.country:id,name',
            'arrivalAirport.country:id,name',
            'aircraftType:id,icao,iata_name,airline_id'
        ])
        ->where('id', $flightId)
        ->select([
            'id', 'aircraft_id', 'aircraft_type_id', 'airline_id', 'flight_datetime',
            'departure_airport_id', 'flight_number_id', 'master_id', 'arrival_airport_id',
            'scheduled_departure_time', 'scheduled_arrival_time', 'flight_info', 'flight_day',
            'std', 'pta', 'etd', 'atd', 'abn', 'sta', 'eta', 'tdn', 'ata', 'pax_a_actual',
            'pax_c_actual', 'pax_w_actual', 'pax_y_actual', 'pax_mvt_total', 'pax_mvt_inf',
            'pax_inf_actual', 'pax_adults_actual', 'pax_m_actual', 'pax_f_actual',
            'pax_jmp_actual', 'pax_ch_actual', 'cmp_total_wt', 'cmp_1_wt', 'cmp_2_wt',
            'cmp_3_wt', 'cmp_4_wt', 'cmp_5_wt', 'baggage', 'baggage_pcs', 'cargo',
            'cargo_pcs', 'mail', 'mail_pcs', 'eic_pcs', 'transit_pcs', 'transit', 'eic',
            'fuel', 'capacity_f', 'capacity_w', 'capacity_y', 'capacity_c', 'capacity_r',
            'crew', 'deadhead_crew', 'cargo_in_cabin', 'call_sign', 'gate', 'gate_dep',
            'pos', 'etot', 'ptd', 'ctot', 'tobt', 'eibt', 'tsat', 'flight_special',
            'flight_booking_status', 'flight_schedule_info', 'flight_docs_check',
            'flight_ramp', 'flight_other', 'ckin_desk_used', 'ckin_desk_no',
            'pax_a_booked', 'pax_c_booked', 'pax_w_booked', 'pax_y_booked',
            'pax_inf_booked', 'note_1', 'note_2', 'capacity_s', 'capacity_m', 'capacity_j'
        ])
        ->first();


        if (!$flightSchedules) {
            return response()->json(['error' => 'Flight not found'], 404);
        }

        $flight_details = FlightWatchModalResource::make($flightSchedules)->toArray($request);

        // Cache airlines data for 1 hour
         $airlines = Airline::select('id', 'name', 'icao', 'iata')
            ->where('active', '=', 'Y')
            ->whereIn('id', $AuthEmployeeAirlineIds)
            ->orderByRaw('ISNULL(name), name ASC')
            ->get();


//        $airlines = Cache::remember('active_airlines', 3600, function () {
//            return Airline::query()
//                ->select('id', 'name', 'icao', 'iata')
//                ->where('active', '=', 'Y')
//                ->orderByRaw('ISNULL(name), name ASC')
//                ->get();
//        });

        // Cache aircraft types for this airline
        $aircraftTypesCacheKey = "aircraft_types_airline_{$flight_details['airline_id']}";
        $aircraftTypes = Cache::remember($aircraftTypesCacheKey, 1800, function () use ($flight_details) {
            return AircraftType::select('id', 'name', 'iata_name', 'icao', 'airline_id')
                ->orderBy('name', 'asc')
                ->where('airline_id', $flight_details['airline_id'])
                ->get();
        });

        // Cache aircrafts for this airline
        $aircraftsCacheKey = "aircrafts_airline_{$flight_details['airline_id']}";
        $aircrafts = Cache::remember($aircraftsCacheKey, 1800, function () use ($flight_details) {
            return Aircraft::select('id', 'name', 'mvt_name')
                ->orderBy('name', 'asc')
                ->where('airline_id', $flight_details['airline_id'])
                ->get();
        });

        // Cache TRC data for this flight
        $trcCacheKey = "trc_flight_{$flightId}";
        $trc = Cache::remember($trcCacheKey, 300, function () use ($flightId) {
            return TRC::where('flight_id', $flightId)->first();
        });

        // Cache CKIN data for this flight
        $ckinCacheKey = "ckin_flight_{$flightId}";
        $ckin = Cache::remember($ckinCacheKey, 300, function () use ($flightId) {
            return CKIN::where('flight_id', $flightId)->orderBy('id', 'desc')->first();
        });

        // Cache flight numbers for this airline
        $flightNumbersCacheKey = "flight_numbers_airline_{$flight_details['airline_id']}";
        $flight_numbers = Cache::remember($flightNumbersCacheKey, 1800, function () use ($flight_details,$AuthEmployeeAirportIds) {
            return FlightNumber::with(['departureAirport:id,iata_code', 'arrivalAirport:id,iata_code'])
                ->where('airline_id', $flight_details['airline_id'])
                ->where(function ($q) use ($AuthEmployeeAirportIds) {
                    $q->whereIn('departure_airport_id', $AuthEmployeeAirportIds)
                        ->orWhereIn('arrival_airport_id', $AuthEmployeeAirportIds);
                })
                ->get();
        });


        // Cache flight delays for this flight
        $flightDelaysCacheKey = "flight_delays_{$flightId}";
        $flight_delays_master = Cache::remember($flightDelaysCacheKey, 300, function () use ($flightId) {
            return FlightDelays::where('flight_id', $flightId)->get();
        });

        // Process flight delays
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

        // Cache airports data
        $airport = Cache::remember('airports_basic', 3600, function () use ($AuthEmployeeAirportIds) {
            return Airport::whereIn('id', $AuthEmployeeAirportIds)
                ->select('id', 'iata_code', 'icao_code')
                ->get();
        });
//        $airport = Cache::remember('airports_basic', 3600, function () {
//            return Airport::select('id', 'iata_code', 'icao_code')->get();
//        });
        $user_id = $request->userId;
        // Render the view to HTML string
        $view = view(
            'partials.widgets.custom.flight_information_data',
            compact(
                'flight_details',
                'airlines',
                'aircraftTypes',
                'aircrafts',
                'flight_numbers',
                'flight_delays',
                'trc',
                'airport',
                'user_id'
            )
        );

        return $view->render();
    }

    /**
     * Clear flight info cache for a specific flight
     */
    public function clearFlightInfoCache(Request $request): JsonResponse
    {
        $flightId = $request->get('flightId');

        if (!$flightId) {
            return response()->json(['error' => 'Flight ID is required'], 400);
        }

        $cacheKeys = [
            "optimized_flight_info_{$flightId}",
            "trc_flight_{$flightId}",
            "ckin_flight_{$flightId}",
            "flight_delays_{$flightId}"
        ];

        foreach ($cacheKeys as $key) {
            Cache::forget($key);
        }

        return response()->json([
            'success' => true,
            'message' => "Flight info cache cleared for flight {$flightId}",
            'cleared_keys' => $cacheKeys
        ]);
    }

    public function flightDetail(Request $request)
    {
        $id                 = $request->get('flight_id');
        $flightSchedules    = Flight::with(
            'catering',
            'zone_seating',
            'chat_ssr',
            'sector_ldm',
            'airline:id,name,iata,icao,callsign,flag_mvt_ldm',
            'departureAirport:id,country_id,name,city,icao_code,iata_code',
            'arrivalAirport:id,country_id,name,city,icao_code,iata_code',
            'aircraft:id,name,aircraft_type_id,config_a,config_c,config_w,config_y',
            'aircraft.aircraftType:id,icao,iata_name,airline_id',
            'departureAirport.country:id,name',
            'arrivalAirport.country:id,name',
            'aircraftType:id,icao,iata_name,airline_id'
        )
            ->where('id', $id)
            ->first([
                'id',
                'id AS flight_id',
                'aircraft_id',
                'aircraft_type_id',
                'airline_id',
                'flight_datetime',
                'departure_airport_id',
                'flight_number_id',
                'master_id',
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
                'eic_pcs',
                'transit_pcs',
                'transit',
                'eic',
                'fuel',
                'capacity_f',
                'capacity_w',
                'capacity_y',
                'capacity_c',
                'crew',
                'deadhead_crew',
                'cargo_in_cabin',
                'call_sign',
                'gate',
                'pos',
                'etot',
                'ptd',
                'ctot',
                'tobt',
                'eibt',
                'tsat',
                'flight_special',
                'flight_booking_status',
                'flight_schedule_info',
                'flight_docs_check',
                'flight_ramp',
                'flight_other',
                'ckin_desk_used',
                'ckin_desk_no',
                'pax_a_booked',
                'pax_c_booked',
                'pax_w_booked',
                'pax_y_booked',
                'pax_inf_booked',
                'note_1',
                'note_2',
                'capacity_s',
                'capacity_m',
                'capacity_j'
            ]);

        $flight_details         = FlightWatchModalResource::make($flightSchedules)->toArray($request);
        return $flight_details;
    }

    public function flightMessageDetail(Request $request)
    {
        $message = Messages::where('id', $request->message_id)->first();
        if (!empty($message)) {
            $flight     = Flight::where('id', $request->flight_id)->first();
        }
        $data = [
            'message'   =>  $message,
            'flight'    =>  $flight ?? []
        ];
        return $data;
    }

    public function getMvt(Request $request)
    {
        $id = $request->get('flightId');
        $mvt_messages = Messages::where('flight_id', $id)->where(function ($query) {
            $query->where('message_type', 'MVT')->orWhere('message_type', 'MVA');
        })
            ->select([
                'id',
                'flight_id',
                'message_type',
                'message_id',
                'message',
                'is_arrival',
                'source',
                'subject',
                'received_datetime',
                'created_at'
            ])->orderBy('received_datetime', 'DESC')->get();
        return response()->json([
            'data' => $mvt_messages,
            "success" => true
        ]);
    }

    public function getTabMessage(Request $request)
    {
        $id = $request->get('flightId');
        $type = $request->get('type');
        $tab_messages = Messages::where('flight_id', $id)->where(function ($query) use ($type) {
            $query->where('message_type', $type)->orWhere('message_type', $type);
        })
            ->select([
                'id',
                'flight_id',
                'message_type',
                'message_id',
                'message',
                'is_arrival',
                'source',
                'subject',
                'received_datetime',
                'created_at'
            ])->orderBy('received_datetime', 'DESC')->get();
        return response()->json([
            'data' => $tab_messages,
            "success" => true
        ]);
    }

    public function manual_entry(Request $request)
    {
        $message        = trim($request->get('message'));
        $array_messages = explode("\n", $message);

        $array_messages = array_filter($array_messages);

        $my_time            = Carbon::now('UTC');
        $time               = $my_time->toDateTimeString();
        $message_datetime   = $time;
        $message_id         = '000';
        $message_subject    = 'manual entry';
        $message_source     = trim($request->get('user_email'));
        $message_received   = $time;
        if (isset($array_messages) && count($array_messages) > 0) {
            foreach ($array_messages as $key => $message_body) {
                if (!empty($message_body)) {
                    $message_body   =   "CRF\n".$message_body;

                    $message_type = IMAPMsgs::getMsgType($message_body);
                    if (empty($message_type)) {
                        $message_type = Str::before($message_body, "\n");
                    }
                    // if (IMAPMsgs::where(['message' => $message_body])->whereDate('received_datetime', $my_time->format('Y-m-d'))->count() == 0) {
                        $data = [
                            'message_type'      => trim($message_type),
                            'message_no'        => $message_id,
                            'message'           => $message_body,
                            'source'            => $message_source,
                            'subject'           => $message_subject,
                            'attachment'        => "",
                            'received_datetime' => $message_received,
                            'created_at'        => Carbon::now('UTC')->toDateTimeString(),
                        ];
                        $new_message    = IMAPMsgs::create($data);
                        /*
                         * ==========================================
                         * Creating Flight Schedule for new Message
                         * ==========================================
                         * */
                        createFlightSchedule($new_message);
                    // } else {
                    //     return response()->json("Message already exist");
                    //     // return response()->message("Message already exist");
                    // }
                }
            }
                        return response()->json('success');
        }
    }



    public function copy_manual_entry(Request $request)
    {
        $message_body       = trim($request->get('message'));
        $message_id         = '000';
        $message_subject    = 'copy message';
        $message_source     = trim($request->get('user_email'));
        $message_received   = $request->received_datetime;
        if ($message_body) {
            $message_type = IMAPMsgs::getMsgType($message_body);
            if (empty($message_type)) {
                $message_type = Str::before($message_body, "\n");
            }

            $message_type = trim($message_type);
            $parsedMessage = (new \App\libraries\MVTMessageParser($message_body))->parse();
            $aFlight                            = explode("/", $parsedMessage['flight_info']);
            $flightInfo                         = $aFlight[0];
            $flightDay                          = (int) str_pad($aFlight[1], 2, "0", STR_PAD_LEFT);
            $flightDate                         = $parsedMessage['flight_date'];
            $airline_iata                       = substr($flightInfo, 0, 2);
            $airline_icao                       = substr($flightInfo, 0, 3) ?? null;
            $airline                            = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
            $airline_id                         = $airline ? $airline->id : null;
            $airline_iata                       = $airline ? $airline->iata : null;
            $db_airline_icao                       = $airline ? $airline->icao : null;
            $charCount                          = 2;
            if ($airline_icao === $db_airline_icao) {
                $charCount = 3;
            }

            $flight_info_new                    = trim($airline_iata . ' ' . ltrim(substr($flightInfo, $charCount), 0));

            $destination_airport_code           = $parsedMessage['destination'] ?? "";
            $final_destination_airport_code     = $parsedMessage['final_destination'] ?? "";
            $destination_airport_id             = null;
            $final_destination_airport_id       = null;

            if ($destination_airport_code) {
                $destination_airport_id = Airport::where('iata_code', $destination_airport_code)
                    ->orWhere('icao_code', $destination_airport_code)
                    ->orWhere('local_code', $destination_airport_code)
                    ->value('id');
            }

            if ($final_destination_airport_code) {
                $final_destination_airport_id = Airport::where('iata_code', $final_destination_airport_code)
                    ->orWhere('icao_code', $final_destination_airport_code)
                    ->orWhere('local_code', $final_destination_airport_code)
                    ->value('id');
            }

            if ($destination_airport_id ===  $final_destination_airport_id) {
                $destination_airport_id = null;
            }

            return $flight_exist   = Flight::where('flight_info', $flight_info_new)
                ->where('flight_day', $flightDay)
                ->whereDate('flight_datetime', Carbon::parse($flightDate)->toDateString())
                ->where(function ($query) use ($destination_airport_id) {
                    if ($destination_airport_id) {
                        $query->where('departure_airport_id', $destination_airport_id)
                            ->orWhere('departure_airport_id', 0)
                            ->orWhereNull('departure_airport_id');
                    }
                })
                ->where(function ($query) use ($final_destination_airport_id) {
                    if ($final_destination_airport_id) {
                        $query->where('arrival_airport_id', $final_destination_airport_id)
                            ->orWhere('arrival_airport_id', 0)
                            ->orWhereNull('arrival_airport_id');
                    }
                })
                ->first();
            if (IMAPMsgs::where(['message' => $message_body])->count() == 0) {
                $new_message    = IMAPMsgs::create([
                    'message_type'      => $message_type,
                    'message_no'        => $message_id,
                    'message'           => $message_body,
                    'source'            => $message_source,
                    'subject'           => $message_subject,
                    'attachment'        => "",
                    'received_datetime' => $message_received,
                    'created_at'        => Carbon::now('UTC')->toDateTimeString(),
                ]);
                return preg_match('/^(\w+\/\d+\.\w+\.\w+)$/', $message_type, $message_body);
                /*
                 * ==========================================
                 * Creating Flight Schedule for new Message
                 * ==========================================
                 * */
                // createFlightSchedule($new_message);
                return response()->json('success');
            } else {
                return "Else";
            }
        }
    }

    public function add_airline(Request $request)
    {
        $operator= new OtherOperator();
        $operator->name = $request->input('airline_name');
        $operator->save();
        return response()->json(['message' => 'Operator added'], 200);
        // return response()->json('message', 'Airline added');
    }

    public function fi_add_aircraft_type_form(Request $request)
    {
        $airline_id     =   $request->airline_id;

        $master_aircraftTypes   = AircraftType::select('id', 'name', 'iata_name', 'icao')
            ->orderBy('name', 'asc')
            ->whereNot('airline_id', $airline_id)
            ->get();

        return view('partials.modals.flight_information_modals.aircraft_type_form',compact("airline_id","master_aircraftTypes"));
    }

    public function add_aircraft_type(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'airline_id'        =>  ['required'],
            'aircraft_type'       =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $airline_id     =   $request->airline_id;
            $aircraft_type    =   $request->aircraft_type;

            $aircraft_type_first    =   AircraftType::where('id', $request->aircraft_type)->first();
            if (!empty($aircraft_type_first)) {
                $alreadyExist = AircraftType::where([
                    'name'  =>  $aircraft_type_first->name,
                    'airline_id'    =>  $request->airline_id,
                ])->first();
                if (empty($alreadyExist)) {
                    $aircraft_type = new AircraftType;
                    $aircraft_type->name = $aircraft_type_first->name;
                    $aircraft_type->iata_name = $aircraft_type_first->iata_name;
                    $aircraft_type->icao = $aircraft_type_first->icao;
                    $aircraft_type->wide_board = $aircraft_type_first->wide_board;
                    $aircraft_type->flexi_config = $aircraft_type_first->flexi_config;
                    $aircraft_type->config_a = $aircraft_type_first->config_a;
                    $aircraft_type->config_c = $aircraft_type_first->config_c;
                    $aircraft_type->config_w = $aircraft_type_first->config_w;
                    $aircraft_type->config_y = $aircraft_type_first->config_y;
                    $aircraft_type->airline_id = $airline_id;
                    $aircraft_type->save();

                    $reply = 1;
                    $msg = "Aircraft added.";
                } else {
                    $msg    =   "Aircraft type already exist.";
                }
            } else {
                $msg = "Aircraft type not found.";
            }
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response($msg, true, '');
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
        /*$is_exist = AircraftType::where('id',$request->aircraft_type)->first();
        if(isset($is_exist)){
            $aircraft_type = new AircraftType;
            $aircraft_type->name = $is_exist->name;
            $aircraft_type->iata_name = $is_exist->iata_name;
            $aircraft_type->icao = $is_exist->icao;
            $aircraft_type->wide_board = $is_exist->wide_board;
            $aircraft_type->flexi_config = $is_exist->flexi_config;
            $aircraft_type->config_a = $is_exist->config_a;
            $aircraft_type->config_c = $is_exist->config_c;
            $aircraft_type->config_w = $is_exist->config_w;
            $aircraft_type->config_y = $is_exist->config_y;
            $aircraft_type->airline_id = $request->airline_id;
            $aircraft_type->save();
            return response()->json(['message' => 'Aircraft Type Added'], 200);
        }*/
    }

    public function add_aircraft_reg(Request $request)
    {

        $is_exist = Aircraft::where('name', $request->name)->where('airline_id', $request->airline_id)->first();
        if (isset($is_exist)) {
            return response()->json(['message' => 'Aircraft Regn  Already Added'], 404);
        } else {

            $aircraft = new Aircraft;
            $aircraft->name = $request->name;
            $aircraft->airline_id = $request->airline_id;
            $aircraft->aircraft_type_id = $request->aircraft_type_id;
            $aircraft->save();
            return response()->json(['message' => 'Aircraft Regn  Added'], 200);
        }
    }

    public function update_flight_staff_list(Request $request)
    {
        $flightSchedules = Flight::where('id', $request->flightId)->first();

        $flight = Flight::where('departure_airport_id', $flightSchedules->departure_airport_id)
            ->orWhere('arrival_airport_id', $flightSchedules->arrival_airport_id)
            ->first();


         $checkRoster = Roster::where(function($query) use ($flight) {
                $query->where('airport_id', $flight->departure_airport_id)
                      ->orWhere('airport_id', $flight->arrival_airport_id);
            })
            ->where('airline_id', '!=', -1)
            ->where('type', 1)
            ->first();

            $checkRosterdata = RosterService::where('flight_id', $flightSchedules->id)
            ->where('flight_id', '!=', -1)
            ->first();
        $employeeData = json_decode($request->input('employee_data'), true);
        // Now you can also work with start and release times
        $start_sla_date = $request->input('start_sla_date');
        $start_planned_time = $request->input('start_planned_time');
        $start_actual_time = $request->input('start_actual_time');

        // Similarly, process release times
        $release_sla_date = $request->input('release_sla_date');
        $release_planned_time = $request->input('release_planned_time');
        $release_actual_time = $request->input('release_actual_time');

        // $validatedData = $request->validate([
        //     'service_users' => 'required|array', // Assuming you're sending service user data as an array
        //     'service_users.*' => 'exists:employees,id', // Ensure each user exists in the employees table
        //     'departure_date' => 'required|date',
        //     'start_time_sla' => 'nullable|date_format:H:i',
        //     'start_time_pln' => 'nullable|date_format:H:i',
        //     'start_time_act' => 'nullable|date_format:H:i',
        // ]);


        if ($checkRoster && $checkRosterdata) {
            foreach ($employeeData as $key => $data) {
                // $employeeIds = json_encode($data['employee_id']);
                // dd($employeeIds);
                // dd($start_actual_time[1]);
                // $start_actual_time[$key] = $start_actual_time[1];
                // Format start SLA date
                $startSlaDate = $start_sla_date[$key] ? Carbon::parse($start_sla_date[$key])->format('j-M-y H:i') : null;

                // Format planned and actual times
                $startPlannedTime = $start_planned_time[$key] ? Carbon::parse($start_planned_time[$key])->format('j-M-y H:i') : null;
                $startActualTime = $start_actual_time[$key] ? Carbon::parse($start_actual_time[$key])->format('j-M-y H:i') : null;
                // Format release dates and times if necessary
                $releaseSlaDate = $release_sla_date[$key] ? Carbon::parse($release_sla_date[$key])->format('j-M-y H:i') : null;
                $releasePlannedTime = $release_planned_time[$key] ? Carbon::parse($release_planned_time[$key])->format('j-M-y H:i') : null;
                $releaseActualTime = $release_actual_time[$key] ? Carbon::parse($release_actual_time[$key])->format('j-M-y H:i') : null;
                $date = Carbon::parse(Carbon::now())->format('j-M-y');
                $service = RosterService::where('service_id', $data['service_id'])->first();

                if (!$service) {
                    // Log if service_id not found
                    Log::info('Service not found for service_id: ' . $data['service_id']);
                    continue; // Skip to the next iteration if service not found
                }

                $updateRoster = RosterServiceClient::where('roster_service_id', $service->id)->where('employee_id', $data['employee_id'])->first();

            //     $existingRosters = RosterServiceClient::where('employee_id', $data['employee_id'])
            //     ->where('roster_service_id', $service->id)
            //     ->get(); // Use get() to retrieve all matching records

            // if ($existingRosters->isNotEmpty()) {
            //     foreach ($existingRosters as $roster) {
            //         // Update is_active to 0 for each matching roster
            //         RosterServiceClient::where('roster_id', $roster->roster_id)->update(['is_active' => 0]);
            //     }
            // }

            foreach ($data['employee_id'] as $employee_id) {
                RosterServiceClient::updateOrCreate(
                    [
                        'roster_service_id' => $service->id,
                        'employee_id' => $employee_id,
                        'roster_id' => $checkRoster->id,
                    ],
                    [
                        'roster_id' => $checkRoster->id,
                        'roster_service_id' => $service->id,
                        'employee_id' => $employee_id,
                        'date' => $date,

                        'time_in' => $startSlaDate,
                        'time_out' => $releaseSlaDate,
                        'sla_time_in' => $startPlannedTime,
                        'sla_time_out' => $releasePlannedTime,
                        'actual_time_in' => $startActualTime,
                        'actual_time_out' => $releaseActualTime,

                        'dep_service' => $service->dep_service,
                        'arr_service' => $service->arr_service,
                        'turn_around_service' => 0,
                        'last_modified_by_id' => $updateRoster->last_modified_by_id ?? 0,
                        'user_ip' => request()->ip(),
                        'user_id' => $updateRoster->user_id ?? 0,
                        'is_active' => 1,
                        'updated_at' => now(),
                    ]
                );
            }



                // RosterServiceClient::updateOrCreate(
                //     [
                //         'roster_service_id' => $service->id,
                //         'employee_id' => $data['employee_id'],
                //         'roster_id' => $checkRoster->id,
                //     ],
                //     [
                //         'roster_id' => $checkRoster->id,
                //         'roster_service_id' => $service->id,
                //         'employee_id' => $data['employee_id'],
                //         'date' => $date,

                //         'time_in' => $startSlaDate,
                //         'time_out' => $releaseSlaDate,
                //         'sla_time_in' => $startPlannedTime,
                //         'sla_time_out' => $releasePlannedTime,
                //         'actual_time_in' => $startActualTime,
                //         'actual_time_out' => $releaseActualTime,

                //         'dep_service' => $service->dep_service,
                //         'arr_service' => $service->arr_service,
                //         'turn_around_service' => 0,
                //         'last_modified_by_id' => $updateRoster->last_modified_by_id ?? 0, //\Auth::user()->id,
                //         'user_ip' => request()->ip(),
                //         'user_id' => $updateRoster->user_id ?? 0, //\Auth::user()->id,
                //         'is_active' => 1, //\Auth::user()->id,
                //         // 'created_at' => now(),
                //         'updated_at' => now(),
                //     ]
                // );
            }
        } else {
            // \DB::beginTransaction();
            // try {

            // Create the roster
            $airlineIdsArray = explode(",", $request->airlineId);
            $flightSchedules = Flight::where('id', $request->flightId)->first();

            $flight = Flight::where('departure_airport_id', $flightSchedules->departure_airport_id)
                ->orWhere('arrival_airport_id', $flightSchedules->arrival_airport_id)
                ->first();


            $currentDate = $flightSchedules->flight_datetime; //Carbon::parse($flightSchedules->flight_datetime)->format('j-M-y');

            // Check if a roster already exists in the date range and deactivate clients in existing rosters
            $fromDate =  Carbon::parse($currentDate)->format('Y-m-d');//$currentDate;
            $toDate =  Carbon::parse($currentDate)->format('Y-m-d');//$currentDate;

            $existingRosters = Roster::where(DB::raw('DATE(`from`)'), '<=', $toDate)
                ->where(DB::raw('DATE(`to`)'), '>=', $fromDate)
                ->get();

            if ($existingRosters->isNotEmpty()) {
                foreach ($existingRosters as $roster) {
                    RosterServiceClient::where('roster_id', $roster->id)->update(['is_active' => 0]);
                }
            }

            $airports = DB::table('airports')->where('handling_airport', 1)->where('id', $flightSchedules->departure_airport_id)
                ->orWhere('id', $flightSchedules->arrival_airport_id)
                ->first();

            $roster = Roster::create([
                'airport_id' => $airports->id,
                'airline_id' => json_encode($airlineIdsArray),
                'from' => $fromDate,
                'to' => $toDate,
                'max_hours' => $request->max_hours ?? 0,
                'min_hours' => $request->min_hours ?? 0,
                'min_res_time' => $request->min_res_time ?? 0,
                'airport_license' => $request->airport_license ?? 0,
                'airline_license' => $request->airline_license ?? 0,
                'type' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $employeeData = json_decode($request->input('employee_data'), true);
            $serviceIds = array_column($employeeData, 'service_id');

            $rosterService = RosterService::create([
                'roster_id' => $roster->id,
                'flight_id' => $request->flightId,
                'service_id' => $serviceIds[0],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($employeeData as $key => $data) {
                if (empty($data['employee_id'])) {
                    unset($employeeData[$key]);
                    continue; // Skip to the next iteration
                }
                // Format start SLA date

                $startSlaDate = $start_sla_date[$key] ? Carbon::parse($start_sla_date[$key])->format('j-M-y H:i') : null;

                // Format planned and actual times
                $startPlannedTime = $start_planned_time[$key] ? Carbon::parse($start_planned_time[$key])->format('j-M-y H:i') : null;
                $startActualTime = $start_actual_time[$key] ? Carbon::parse($start_actual_time[$key])->format('j-M-y H:i') : null;
                // Format release dates and times if necessary
                $releaseSlaDate = $release_sla_date[$key] ? Carbon::parse($release_sla_date[$key])->format('j-M-y H:i') : null;
                $releasePlannedTime = $release_planned_time[$key] ? Carbon::parse($release_planned_time[$key])->format('j-M-y H:i') : null;
                $releaseActualTime = $release_actual_time[$key] ? Carbon::parse($release_actual_time[$key])->format('j-M-y H:i') : null;

                $date = Carbon::parse(Carbon::now())->format('j-M-y');

                $service = \DB::table('airline_sla_services')->where('id', (int) $serviceIds[0])->first();
                // dd($serviceIds[0]);
                if (!$service) {
                    // Log if service_id not found
                    Log::info('Service not found for service_id: ' . $serviceIds[0]);
                    continue; // Skip to the next iteration if service not found
                }

                $updateRoster = RosterServiceClient::where('roster_service_id', $rosterService->id)->where('employee_id', $data['employee_id'])->first();

                try {
                    RosterServiceClient::create([
                        'roster_id' => $roster->id,
                        'roster_service_id' => $rosterService->id,
                        'employee_id' => (int) $data['employee_id'],
                        'date' => $date,

                        'time_in' => $startSlaDate,
                        'time_out' => $releaseSlaDate,
                        'sla_time_in' => $startPlannedTime,
                        'sla_time_out' => $releasePlannedTime,
                        'actual_time_in' => $startActualTime,
                        'actual_time_out' => $releaseActualTime,

                        'dep_service' => $service->departure_service,
                        'arr_service' => $service->arrival_service,
                        'turn_around_service' => 0,
                        'last_modified_by_id' => $updateRoster?->last_modified_by_id ?? 0,
                        'user_ip' => request()->ip(),
                        'user_id' => $updateRoster?->user_id ?? 0,
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } catch (\Exception $e) {
                    dd("Error inserting data: " . $e->getMessage());
                }
            }
            // Track processed combinations of flight_id and service_id

            // \DB::commit();
            return response()->json(['message' => 'Flight Info Updated'], 200);
            // session()->flash('success', 'Roster created.');
            // return response()->json(['success' => true]);
            // } catch (\Exception $e) {
            //     \DB::rollBack();
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'An error occurred while creating the roster: ' . $e->getMessage(),
            //     ], 500);
            // }
        }


        return response()->json(['success' => 'Data saved.']);
    }



    public function update_flight(Request $request)
    {
        // return $request->all();
        $flight_date_time = Carbon::parse($request->flight_datetime)->endOfDay();
        $flight_date_time->addDays(1);

        $std = isset($request->std) ? Carbon::parse($request->std) : null;
        $sta = isset($request->sta) ? Carbon::parse($request->sta) : null;
        $atd = isset($request->atd) ? Carbon::parse($request->atd) : null;
        $ata = isset($request->ata) ? Carbon::parse($request->ata) : null;
        $ptd = isset($request->ptd) ? Carbon::parse($request->ptd) : null;
        $etd = isset($request->etd) ? Carbon::parse($request->etd) : null;
        $tsat = isset($request->tsat) ? Carbon::parse($request->tsat) : null;
        $tobt = isset($request->tobt) ? Carbon::parse($request->tobt) : null;
        $etot = isset($request->etot) ? Carbon::parse($request->etot) : null;
        $ctot = isset($request->ctot) ? Carbon::parse($request->ctot) : null;
        $abn = isset($request->abn) ? Carbon::parse($request->abn) : null;
        $pta = isset($request->pta) ? Carbon::parse($request->pta) : null;
        $eta = isset($request->eta) ? Carbon::parse($request->eta) : null;
        $tdn = isset($request->tdn) ? Carbon::parse($request->tdn) : null;
        $eibt = isset($request->eibt) ? Carbon::parse($request->eibt) : null;
        if (
            ($std !== null && $sta !== null && $std > $sta) ||
            ($atd !== null && $ata !== null && $atd > $ata) ||
            ($ata !== null && $ata > $flight_date_time) ||
            ($atd !== null && $atd > $flight_date_time) ||
            ($sta !== null && $sta > $flight_date_time) ||
            ($std !== null && $std > $flight_date_time) ||
            ($ptd !== null && $ptd > $flight_date_time) ||
            ($etd !== null && $etd > $flight_date_time) ||
            ($tsat !== null && $tsat > $flight_date_time) ||
            ($tobt !== null && $tobt > $flight_date_time) ||
            ($etot !== null && $etot > $flight_date_time) ||
            ($ctot !== null && $ctot > $flight_date_time) ||
            ($abn !== null && $abn > $flight_date_time) ||
            ($pta !== null && $pta > $flight_date_time) ||
            ($eta !== null && $eta > $flight_date_time) ||
            ($tdn !== null && $tdn > $flight_date_time) ||
            ($eibt !== null && $eibt > $flight_date_time)
        ) {
            return response()->json(['message' => 'Wrong Date Select'], 500);
        } else {
            if (isset($request->delay_data)) {
                \App\Models\Admin\FlightDelays::where('flight_id', $request->flight_id)->delete();
                $delayData = $request->delay_data;

                foreach ($delayData as $delay) {

                    if (isset($delay['delay_code']) && isset($delay['delay_time'])) {

                        $delayModel = new FlightDelays;
                        $delayModel->flight_id = $request->flight_id;
                        $delayModel->delay_type = 'DL';
                        $delayModel->delay_code = $delay['delay_code'];
                        $delayModel->delay_date = $delay['delay_time'];
                        $delayModel->save();
                    }
                }
            }
            /*
            if(isset($request->delay_data_create)){
                $delayData = $request->delay_data_create;
                foreach ($delayData as $delay) {

                    if(isset($delay['delay_code']) && isset($delay['delay_time']) ){

                        $delayModel = new FlightDelays;
                        $delayModel->flight_id = $request->flight_id;
                        $delayModel->delay_type = 'DL';
                        $delayModel->delay_code = $delay['delay_code'];
                        $delayModel->delay_date = $delay['delay_time'];
                        $delayModel->save();
                    }
                }
            }

            $delayId = $request->input('delay_id');
            $delayDate = $request->input('delay_date');
            $delay = FlightDelays::find($delayId);
            if ($delay) {
                $delay->delay_date = $delayDate;
                $delay->save();
            }*/

            $mappings = [
                'abn',
                'sta',
                'std',
                'etd',
                'ptd',
                'atd',
                'etot',
                'pta',
                'eta',
                'tdn',
                'eibt',
                'ata',
                'tobt',
                'tsat',
                'ctot'
            ];


            foreach ($mappings as $param) {
                if ($request->$param !== '--') {
                    ${$param} = $request->$param;
                }
            }

            $aircraft_id = $request->aircraft_regn_id;
            $flight_number = FlightNumber::where('id', $request->flight_number)->first();

            $flight = Flight::where('id', $request->flight_id)->first();
            if (isset($flight)) {

                if ($flight->created_by_email == 0) {
                    $flight->created_by_email = 3;
                }
                $flight->note_1     =   $request->note_1??null;
                $flight->note_2     =   $request->note_2??null;
                $flight->airline_id = $request->airline_id ?? null;
                $flight->master_id = $flight_number->id ?? null;
                $flight->flight_number_id = $flight_number->id ?? null;
                $flight->flight_info = $flight_number->flight_info ?? null;
                $flight->sta = $sta ?? null;
                $flight->abn = $abn ?? null;
                $flight->std = $std ?? null;
                $flight->etd = $etd ?? null;
                $flight->ptd = $ptd ?? null;
                $flight->atd = $atd ?? null;
                $flight->etot = $etot ?? null;
                $flight->pta = $pta ?? null;
                $flight->eta = $eta ?? null;
                $flight->tdn = $tdn ?? null;
                $flight->eibt = $eibt ?? null;
                $flight->ctot = $ctot ?? null;
                $flight->ata = $ata ?? null;
                $flight->tobt = $tobt ?? null;
                $flight->tsat = $tsat ?? null;
                $flight->call_sign = $request->call_sign ?? null;
                $flight->gate = $request->gate ?? null;
                $flight->pos = $request->pos ?? null;
                $flight->aircraft_id = $request->aircraft_regn_id ?? null;
                $flight->aircraft_type_id = $request->aircraft_type_id ?? null;
                $flight->pax_a_booked = $request->pax_a_booked ?? null;
                $flight->pax_c_booked = $request->pax_c_booked ?? null;
                $flight->pax_w_booked = $request->pax_w_booked ?? null;
                $flight->pax_y_booked = $request->pax_y_booked ?? null;
                $flight->pax_inf_booked = $request->pax_inf_booked ?? null;
                $flight->pax_a_actual = $request->pax_a_actual ?? null;
                $flight->pax_c_actual = $request->pax_c_actual ?? null;
                $flight->pax_w_actual = $request->pax_w_actual ?? null;
                $flight->pax_y_actual = $request->pax_y_actual ?? null;
                $flight->pax_inf_actual = $request->pax_inf_actual ?? null;

                $flight->pax_adults_actual = $request->pax_adults_actual ?? null;
                $flight->pax_m_actual = $request->pax_m_actual ?? null;
                $flight->pax_f_actual = $request->pax_f_actual ?? null;
                $flight->pax_ch_actual = $request->pax_ch_actual ?? null;
                $flight->crew = $request->crew ?? null;

                if ($request->filled('cfg_capacity_a') &&  $request->cfg_capacity_a != '-') {
                    $capacity_a = $request->cfg_capacity_a;
                    $first = 'F';
                    $flight->capacity_f = $first . $capacity_a;
                }

                if ($request->filled('cfg_capacity_c') &&  $request->cfg_capacity_c != '-') {
                    $capacity_c = $request->cfg_capacity_c;
                    $first = 'C';
                    $flight->capacity_c = $first . $capacity_c;
                }

                if ($request->filled('cfg_capacity_w') &&  $request->cfg_capacity_w != '-') {
                    $capacity_w = $request->cfg_capacity_w;
                    $first = 'W';
                    $flight->capacity_w = $first . $capacity_w;
                }


                if ($request->filled('cfg_capacity_s') &&  $request->cfg_capacity_s != '-') {
                    $capacity_s = $request->cfg_capacity_s;
                    $first = 'S';
                    $flight->capacity_s = $first . $capacity_s;
                }

                if ($request->filled('cfg_capacity_m') &&  $request->cfg_capacity_m != '-') {
                    $capacity_m = $request->cfg_capacity_m;
                    $first = 'M';
                    $flight->capacity_m = $first . $capacity_m;
                }

                if ($request->filled('cfg_capacity_j') &&  $request->cfg_capacity_j != '-') {
                    $capacity_j = $request->cfg_capacity_j;
                    $first = 'J';
                    $flight->capacity_j = $first . $capacity_j;
                }

                if ($request->filled('cfg_capacity_y') &&  $request->cfg_capacity_y != '-') {
                    $capacity_y = $request->cfg_capacity_y;
                    $first = 'Y';
                    $flight->capacity_y = $first . $capacity_y;
                }

                $flight->baggage_pcs = $request->baggage_pcs ?? null;
                $flight->baggage = $request->baggage ?? null;
                $flight->cargo_pcs = $request->cargo_pcs ?? null;
                $flight->cargo = $request->cargo ?? null;
                $flight->mail_pcs = $request->mail_pcs ?? null;
                $flight->mail = $request->mail ?? null;
                $flight->eic_pcs = $request->eic_pcs ?? null;
                $flight->eic = $request->eic ?? null;
                $flight->transit_pcs = $request->transit_pcs ?? null;
                $flight->transit = $request->transit ?? null;

                $flight->save();
            }


            $aircraft_id = $request->aircraft_id;
            $aircraft = Aircraft::where('id', $aircraft_id)->first();
            if (isset($aircraft)) {
                $aircraft->config_a = $request->aircraft_config_a;
                $aircraft->config_c = $request->aircraft_config_c;
                $aircraft->config_w = $request->aircraft_config_w;
                $aircraft->config_y = $request->aircraft_config_y;
                $aircraft->save();
            }

            $data = [
                'pantry' => $request->pantry,
                'dow' => $request->dow,
                'doi_trc' => $request->doi_trc,
                'mtow' => $request->mtow,
                'rtow' => $request->rtow,
                'block' => $request->block,
                'eet' => $request->eet,
                'trip' => $request->trip,
                'tof_fuel' => $request->tof_fuel,
                'taxi' => $request->taxi,
            ];
            TRC::updateOrCreate(['flight_id' => $request->flight_id], $data);

            $data_1 = [
                'oa' => $request->oa,
                'ob' => $request->ob,
                'oc' => $request->oc,
                'od' => $request->od,
                'oe' => $request->oe,
            ];

            ZoneSeating::updateOrCreate(['flight_id' => $request->flight_id], $data_1);

            $data_2 = [
                'std_meal_f' => $request->std_meal_f,
                'std_meal_c' => $request->std_meal_c,
                'std_meal_w' => $request->std_meal_w,
                'std_meal_y' => $request->std_meal_y,
                'std_meal_inf' => $request->std_meal_inf,
                'spcl_meal_f' => $request->spcl_meal_f,
                'spcl_meal_c' => $request->spcl_meal_c,
                'spcl_meal_w' => $request->spcl_meal_w,
                'spcl_meal_y' => $request->spcl_meal_y,
                'spcl_meal_inf' => $request->spcl_meal_inf,
            ];

            Catering::updateOrCreate(['flight_id' => $request->flight_id], $data_2);


            $flight_sector  = FlightSectorLdm::where('flight_id', $request->flight_id)->first();

            if (isset($flight_sector)) {
                $flight_sector->pax_a_booked = $request->pax_a_booked_sector ?? null;
                $flight_sector->pax_c_booked = $request->pax_c_booked_sector ?? null;
                $flight_sector->pax_w_booked = $request->pax_w_booked_sector ?? null;
                $flight_sector->pax_y_booked = $request->pax_y_booked_sector ?? null;
                $flight_sector->pax_inf_booked = $request->pax_inf_booked_sector ?? null;

                $flight_sector->pax_a_actual = $request->pax_a_actual_sector ?? null;
                $flight_sector->pax_y_actual = $request->pax_c_actual_sector ?? null;
                $flight_sector->pax_w_actual = $request->pax_w_actual_sector ?? null;
                $flight_sector->pax_y_actual = $request->pax_y_actual_sector ?? null;
                $flight_sector->pax_inf_actual = $request->pax_inf_actual_sector ?? null;

                $flight_sector->pax_adults_actual = $request->pax_adults_actual_sector ?? null;
                $flight_sector->pax_m_actual = $request->pax_m_actual_sector ?? null;
                $flight_sector->pax_f_actual = $request->pax_f_actual_sector ?? null;
                $flight_sector->pax_ch_actual = $request->pax_ch_actual_sector ?? null;

                $flight_sector->oa = $request->oa_sector ?? null;
                $flight_sector->ob = $request->ob_sector ?? null;
                $flight_sector->oc = $request->oc_sector ?? null;
                $flight_sector->od = $request->od_sector ?? null;
                $flight_sector->oe = $request->oe_sector ?? null;

                $flight_sector->catering_f = $request->catering_f_sector ?? null;
                $flight_sector->catering_c = $request->catering_c_sector ?? null;
                $flight_sector->catering_w = $request->catering_w_sector ?? null;
                $flight_sector->catering_y = $request->catering_y_sector ?? null;
                $flight_sector->catering_inf = $request->catering_inf_sector ?? null;

                $flight_sector->baggage_pcs = $request->baggage_pcs_sector ?? null;
                $flight_sector->baggage     = $request->baggage_sector ?? null;
                $flight_sector->cargo_pcs   = $request->cargo_pcs_sector ?? null;
                $flight_sector->cargo       = $request->cargo_sector ?? null;
                $flight_sector->mail_pcs    = $request->mail_pcs_sector ?? null;
                $flight_sector->mail        = $request->mail_sector ?? null;
                $flight_sector->eic_pcs     = $request->eic_pcs_sector ?? null;
                $flight_sector->eic         = $request->eic_sector ?? null;
                $flight_sector->transit_pcs = $request->transit_pcs_sector ?? null;
                $flight_sector->transit     = $request->transit_sector ?? null;

                $flight_sector->save();
            }
            flightSequenceByFlightNumber($request->flight_datetime);
            return response()->json(['message' => 'Flight Info Updated'], 200);
        }
    }

    public function update_flight_note(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id'         =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            Flight::where('id', $request->flight_id)->update([
                'note_1'    =>  $request->note_1,
                'note_2'    =>  $request->note_2,
            ]);
            $reply      =   1;
            $msg        =   "Notes update";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function cancel_flight(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id'         =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $flight = Flight::select('flight_datetime')->where('id', $request->flight_id)->first();
            if (!empty($flight)) {
                $result = Flight::where('id', $request->flight_id)->update([
                    'cancellation_reason'       =>  $request->cancellation_reason,
                    'cancellation_received_at'  =>  $request->cancellation_received_at,
                    'sod_completed'             =>  $request->sod_completed,
                    'status'                    =>  'Cancelled',
                    'updated_by_id'             =>  $request->updated_by_id ?? 0,
                ]);
                FlightSequences::where('flight_id', $request->flight_id)->delete();
                flightSequenceByFlightNumber($flight->flight_datetime);
            }
            $reply      =   1;
            Flasher::addSuccess('Flight cancel');
//            $msg        =   "Flight cancel";
        } catch (\Exception $e) {
            DB::rollback();
            Flasher::addError('An Error Occur');
//            return ajax_form_response($e->getMessage(), false, 'error_exception');
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => false,
            ]);
        }

        if ($reply == 1) {
            DB::commit();
//            return ajax_form_response([], true, $msg);
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => true,
            ]);
        } else {
            DB::rollback();
            Flasher::addError('Please try later');
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => false,
            ]);
//            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function cancel_multiple_flights(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_ids'         =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $flight_ids = explode(',', $request->flight_ids);
        if (count($flight_ids) <  1) {
            return ajax_form_response("Please checked the checkbox first", false, 'error_exception');
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $flight_datetime_array = [];
            foreach ($flight_ids as $key => $flight_id) {
                $flight = Flight::where('id', $flight_id)->first();
                if (!empty($flight)) {
                    $flight_date = Carbon::parse($flight->flight_datetime)->format('Y-m-d');
                    if (!in_array($flight_date, $flight_datetime_array)) {
                        $flight_datetime_array[] = $flight_date;
                    }

                    $result = $flight->update([
                        'cancellation_reason'       =>  $request->cancellation_reason,
                        'cancellation_received_at'  =>  $request->cancellation_received_at,
                        'sod_completed'             =>  $request->sod_completed,
                        'status'                    =>  'Cancelled',
                        'updated_by_id'             =>  $request->updated_by_id ?? 0,
                    ]);
                    if ($result) {
                        FlightSequences::where('flight_id', $flight->id)->delete();
                    }
                }
            }

            if (isset($flight_datetime_array) && count($flight_datetime_array) > 0) {
                foreach ($flight_datetime_array as $key => $flight_datetime) {
                    flightSequenceByFlightNumber($flight_datetime);
                }
            }

            $reply      =   1;
            Flasher::addSuccess('Flights cancel');
//            $msg        =   "Flights cancel";
        } catch (\Exception $e) {
            DB::rollback();
            Flasher::addError('Flight number not found');
            return response()->json([
                'flasher' =>Flasher::render(),
                'error' => true,
            ]);
//            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => true,
            ]);
//            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            Flasher::addError('Flight number not found');
            return response()->json([
                'flasher' =>Flasher::render(),
                'error' => true,
            ]);
//            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function cancelFlightPopupForm(Request $request)
    {
        $user_id = $request->user_id;
        $flight     =   Flight::where('id', $request->flight_id)->first();
        if (!empty($flight)) {
            $airline_id =   !empty($flight) ? $flight->airline_id : 0;

            $airline               = Airline::query()->select('id', 'name', 'icao', 'iata')
                ->where('id', $airline_id)
                ->first();

            $departure_airport_id   =   $flight->departure_airport_id;
            $arrival_airport_id     =   $flight->arrival_airport_id;
            $inbound_flights        =   [];
            $inbound_pairing_flight =   "";
            $outbound_flights       =   [];
            $outbound_pairing_flight =   "";
            $startDate              =   Carbon::parse($flight->flight_datetime)->startOfDay();
            $endDate                =   Carbon::parse($flight->flight_datetime)->endOfDay();

            $h_airports = Cache::remember('h_airports', 3600, function() {
                return Airport::where('handling_airport', 1)->pluck('id')->toArray();
            });
            // $h_airports             = Airport::where('handling_airport', 1)->pluck('id')->toArray();

            if (in_array($departure_airport_id, $h_airports)) {
                $outbound_flights    =   Flight::with('departureAirport', 'arrivalAirport')
                    ->where('id', $flight->id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->whereNotIn('status', ['Cancelled', 'Removed'])
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();
                $outbound_pairing_flight = $flight->id;

                $paired_flight = FlightSequences::with('flight:id,status')->select('id', 'flight_id', 'paired_id')
                    ->where('flight_id', $flight->id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->whereHas('flight', fn($query) => $query->whereNotIn('status', ['Cancelled', 'Removed']))
                    ->first();
                if (!empty($paired_flight)) {
                    $inbound_pairing_flight    =   $paired_flight->paired_id;
                }

                $endDateTime = Carbon::create($flight->scheduled_departure_time);
                $startDateTime = $endDateTime->copy()->subHours(24);
                // return $startDateTime.'=='.$endDateTime;
                $inbound_flights   =   Flight::with('departureAirport', 'arrivalAirport')
                    ->where('arrival_airport_id', $departure_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
                    ->whereNotIn('status', ['Cancelled', 'Removed'])
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();
            } elseif (in_array($arrival_airport_id, $h_airports)) {

                $inbound_flights    =   Flight::with('departureAirport', 'arrivalAirport')
                    ->where('id', $flight->id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->whereNotIn('status', ['Cancelled', 'Removed'])
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();

                $inbound_pairing_flight = $flight->id;

                $paired_flight = FlightSequences::with('flight:id,status')->select('id', 'flight_id', 'paired_id')
                    ->where('paired_id', $flight->id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->whereHas('flight', fn($query) => $query->whereNotIn('status', ['Cancelled', 'Removed']))
                    ->first();
                if (!empty($paired_flight)) {
                    $outbound_pairing_flight    =   $paired_flight->flight_id;
                }

                $startDateTime = Carbon::create($flight->scheduled_arrival_time);
                $endDateTime = $startDateTime->copy()->addHours(24);
                // return $startDateTime.'=='.$endDateTime;
                // $startDate              =   Carbon::parse($flight->scheduled_arrival_time)->startOfDay();
                // $endDate                =   Carbon::parse($flight->flight_datetime)->endOfDay();

                $outbound_flights   =   Flight::with('departureAirport', 'arrivalAirport')
                    ->where('departure_airport_id', $arrival_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
                    ->whereNotIn('status', ['Cancelled', 'Removed'])
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();
            }

            return view('partials.modals.cancel_flight_form', compact('airline', 'flight', 'inbound_flights', 'outbound_flights', 'outbound_pairing_flight', 'inbound_pairing_flight', 'user_id'));
        } else {
            return 0;
        }
    }

    public function cancelFlightPopupFormSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id'         =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $cancellation_received_at = Carbon::parse($request->cancellation_received_at)->format('Y-m-d H:i:s');
            if ($request->cancel_both) {
                $inbound_flight_id = $request->inbound_flight_id;
                if (!empty($inbound_flight_id)) {
                    $ib_flight = Flight::select('id', 'flight_datetime')->where('id', $inbound_flight_id)->first();
                    if (!empty($ib_flight)) {
                        $result = Flight::where('id', $ib_flight->id)->update([
                            'cancellation_reason'       =>  $request->cancellation_reason,
                            'cancellation_received_at'  =>  $cancellation_received_at,
                            'sod_completed'             =>  $request->sod_completed,
                            'status'                    =>  'Cancelled',
                            'updated_by_id'             =>  $request->updated_by_id ?? 0,
                        ]);
                        // FlightSequences::where('flight_id', $ib_flight->id)->delete();
                    }
                }

                $outbound_flight_id = $request->outbound_flight_id;
                if (!empty($outbound_flight_id)) {
                    $ob_flight = Flight::select('id', 'flight_datetime')->where('id', $outbound_flight_id)->first();
                    if (!empty($ob_flight)) {
                        $result = Flight::where('id', $ob_flight->id)->update([
                            'cancellation_reason'       =>  $request->cancellation_reason,
                            'cancellation_received_at'  =>  $cancellation_received_at,
                            'sod_completed'             =>  $request->sod_completed,
                            'status'                    =>  'Cancelled',
                            'updated_by_id'             =>  $request->updated_by_id ?? 0,
                        ]);
                        // FlightSequences::where('flight_id', $ob_flight->id)->delete();
                    }
                }
                flightSequenceByFlightNumber($request->flight_datetime);
            } else {
                $inbound_flight_id = $request->inbound_flight_id;
                if (!empty($inbound_flight_id) && $request->ib_flight_checked) {
                    $ib_flight = Flight::select('id', 'flight_datetime')->where('id', $inbound_flight_id)->first();
                    if (!empty($ib_flight)) {
                        $result = Flight::where('id', $ib_flight->id)->update([
                            'cancellation_reason'       =>  $request->cancellation_reason,
                            'cancellation_received_at'  =>  $cancellation_received_at,
                            'sod_completed'             =>  $request->sod_completed,
                            'status'                    =>  'Cancelled',
                            'updated_by_id'             =>  $request->updated_by_id ?? 0,
                        ]);
                        // FlightSequences::where('flight_id', $ib_flight->id)->delete();
                    }
                }

                $outbound_flight_id = $request->outbound_flight_id;
                if (!empty($outbound_flight_id) && $request->ob_flight_checked) {
                    $ob_flight = Flight::select('id', 'flight_datetime')->where('id', $outbound_flight_id)->first();
                    if (!empty($ob_flight)) {
                        $result = Flight::where('id', $ob_flight->id)->update([
                            'cancellation_reason'       =>  $request->cancellation_reason,
                            'cancellation_received_at'  =>  $cancellation_received_at,
                            'sod_completed'             =>  $request->sod_completed,
                            'status'                    =>  'Cancelled',
                            'updated_by_id'             =>  $request->updated_by_id ?? 0,
                        ]);
                        // FlightSequences::where('flight_id', $ob_flight->id)->delete();
                    }
                }
                flightSequenceByFlightNumber($request->flight_datetime);

                /*$flight = Flight::select('id','flight_datetime')->where('id',$request->flight_id)->first();
                if (!empty($flight)) {
                    $result = Flight::where('id',$flight->id)->update([
                        'cancellation_reason'       =>  $request->cancellation_reason,
                        'cancellation_received_at'  =>  $cancellation_received_at,
                        'sod_completed'             =>  $request->sod_completed,
                        'status'                    =>  'Cancelled',
                        'updated_by_id'             =>  $request->updated_by_id??0,
                    ]);
                    FlightSequences::where('flight_id',$flight->id)->delete();
                    flightSequenceByFlightNumber($request->flight_datetime);
                }*/
            }
            $reply      =   1;
            $msg        =   "Flight cancel";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function removeFlightPopupForm(Request $request)
    {
        $user_id = $request->user_id;
        $flight     =   Flight::where('id', $request->flight_id)->first();
        if (!empty($flight)) {
            $airline_id =   !empty($flight) ? $flight->airline_id : 0;

            $airline               = Airline::query()->select('id', 'name', 'icao', 'iata')
                ->where('id', $airline_id)
                ->first();

            $departure_airport_id   =   $flight->departure_airport_id;
            $arrival_airport_id     =   $flight->arrival_airport_id;
            $inbound_flights        =   [];
            $inbound_pairing_flight =   "";
            $outbound_flights       =   [];
            $outbound_pairing_flight =   "";
            $startDate              =   Carbon::parse($flight->flight_datetime)->startOfDay();
            $endDate                =   Carbon::parse($flight->flight_datetime)->endOfDay();

            $h_airports = Cache::remember('h_airports', 3600, function() {
                return Airport::where('handling_airport', 1)->pluck('id')->toArray();
            });

            if (in_array($departure_airport_id, $h_airports)) {
                $outbound_flights    =   Flight::with('departureAirport', 'arrivalAirport')
                    ->where('id', $flight->id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->where("status","<>","Removed")
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();
                $outbound_pairing_flight = $flight->id;

                $paired_flight = FlightSequences::with('flight:id,status')->select('id', 'flight_id', 'paired_id')
                    ->where('flight_id', $flight->id)
                    ->whereHas('flight', fn($query) => $query->where('status','<>','Removed'))
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->first();
                if (!empty($paired_flight)) {
                    $inbound_pairing_flight    =   $paired_flight->paired_id;
                }

                $endDateTime = Carbon::create($flight->scheduled_departure_time);
                $startDateTime = $endDateTime->copy()->subHours(24);
                // return $startDateTime.'=='.$endDateTime;
                $inbound_flights   =   Flight::with('departureAirport', 'arrivalAirport')
                    ->where('arrival_airport_id', $departure_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
                    ->where('status','<>','Removed')
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();
            } elseif (in_array($arrival_airport_id, $h_airports)) {

                $inbound_flights    =   Flight::with('departureAirport', 'arrivalAirport')
                    ->where('id', $flight->id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->where("status","<>","Removed")
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();

                $inbound_pairing_flight = $flight->id;

                $paired_flight = FlightSequences::with('flight:id,status')->select('id', 'flight_id', 'paired_id')
                    ->where('paired_id', $flight->id)
                    ->whereHas('flight', fn($query) => $query->where('status','<>','Removed'))
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->first();
                if (!empty($paired_flight)) {
                    $outbound_pairing_flight    =   $paired_flight->flight_id;
                }

                $startDateTime = Carbon::create($flight->scheduled_arrival_time);
                $endDateTime = $startDateTime->copy()->addHours(24);
                // return $startDateTime.'=='.$endDateTime;
                // $startDate              =   Carbon::parse($flight->scheduled_arrival_time)->startOfDay();
                // $endDate                =   Carbon::parse($flight->flight_datetime)->endOfDay();

                $outbound_flights   =   Flight::with('departureAirport', 'arrivalAirport')
                    ->where('departure_airport_id', $arrival_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
                    ->where("status","<>","Removed")
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();
            }

            return view('partials.modals.remove_flight_form', compact('airline', 'flight', 'inbound_flights', 'outbound_flights', 'outbound_pairing_flight', 'inbound_pairing_flight', 'user_id'));
        } else {
            return 0;
        }
    }

    public function removeFlightPopupFormSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id'         =>  ['required'],
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            if ($request->remove_both) {
                $inbound_flight_id = $request->inbound_flight_id;
                if (!empty($inbound_flight_id)) {
                    $ib_flight = Flight::select('id', 'flight_datetime')->where('id', $inbound_flight_id)->first();
                    if (!empty($ib_flight)) {
                        $result = Flight::where('id', $ib_flight->id)->update([
                            'removal_reason'             =>  $request->removal_reason,
                            'status'                    =>  'Removed',
                            'updated_by_id'             =>  $request->updated_by_id ?? 0,
                        ]);
                        FlightSequences::where('flight_id', $ib_flight->id)->delete();
                    }
                }

                $outbound_flight_id = $request->outbound_flight_id;
                if (!empty($outbound_flight_id)) {
                    $ob_flight = Flight::select('id', 'flight_datetime')->where('id', $outbound_flight_id)->first();
                    if (!empty($ob_flight)) {
                        $result = Flight::where('id', $ob_flight->id)->update([
                            'removal_reason'             =>  $request->removal_reason,
                            'status'                    =>  'Removed',
                            'updated_by_id'             =>  $request->updated_by_id ?? 0,
                        ]);
                        FlightSequences::where('flight_id', $ob_flight->id)->delete();
                    }
                }
                flightSequenceByFlightNumber($request->flight_datetime);
            } else {
                $inbound_flight_id = $request->inbound_flight_id;
                if (!empty($inbound_flight_id) && $request->ib_flight_checked) {
                    $ib_flight = Flight::select('id', 'flight_datetime')->where('id', $inbound_flight_id)->first();
                    if (!empty($ib_flight)) {
                        $result = Flight::where('id', $ib_flight->id)->update([
                            'removal_reason'             =>  $request->removal_reason,
                            'status'                    =>  'Removed',
                            'updated_by_id'             =>  $request->updated_by_id ?? 0,
                        ]);
                        FlightSequences::where('flight_id', $ib_flight->id)->delete();
                    }
                }

                $outbound_flight_id = $request->outbound_flight_id;
                if (!empty($outbound_flight_id) && $request->ob_flight_checked) {
                    $ob_flight = Flight::select('id', 'flight_datetime')->where('id', $outbound_flight_id)->first();
                    if (!empty($ob_flight)) {
                        $result = Flight::where('id', $ob_flight->id)->update([
                            'removal_reason'             =>  $request->removal_reason,
                            'status'                    =>  'Removed',
                            'updated_by_id'             =>  $request->updated_by_id ?? 0,
                        ]);
                        FlightSequences::where('flight_id', $ob_flight->id)->delete();
                    }
                }
                flightSequenceByFlightNumber($request->flight_datetime);
            }
            $reply      =   1;
            $msg        =   "Flight removed";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function remove_flight(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'flight_id'         =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $flight = Flight::select('flight_datetime')->where('id', $request->flight_id)->first();
            if (!empty($flight)) {
                $result = Flight::where('id', $request->flight_id)->update([
                    'removal_reason'            =>  $request->removal_reason,
                    'status'                    =>  'Removed',
                    'updated_by_id'             =>  $request->updated_by_id ?? 0,
                ]);

                FlightSequences::where('flight_id', $request->flight_id)->delete();

                flightSequenceByFlightNumber($flight->flight_datetime);
            }
            $reply      =   1;
//            $msg        =   "Flight removed";
            Flasher::addSuccess('Flight removed');
        } catch (\Exception $e) {
            DB::rollback();
            Flasher::addError('An Error occur');
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => false,
            ]);
//            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => true,
            ]);
//            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            Flasher::addError('An Error occur');
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => false,
            ]);
//            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    // public function remove_multiple_flights(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'flight_ids'         =>  ['required'],
    //     ]);

    //     if ($validator->fails()) {
    //         $errors = $validator->errors()->toArray();
    //         foreach ($errors as $error) {
    //             return ajax_form_response($error[0], false, 'error_exception');
    //         }
    //     }

    //     $flight_ids = explode(',', $request->flight_ids);
    //     if (count($flight_ids) <  1) {
    //         return ajax_form_response("Please checked the checkbox first", false, 'error_exception');
    //     }

    //     $msg    =   "";
    //     $reply  =   0;
    //     $data   =   [];
    //     DB::beginTransaction();
    //     try {
    //         $flight_datetime_array = [];
    //         foreach ($flight_ids as $key => $flight_id) {
    //             $flight = Flight::where('id', $flight_id)->first();
    //             if (!empty($flight)) {
    //                 $flight_date = Carbon::parse($flight->flight_datetime)->format('Y-m-d');
    //                 if (!in_array($flight_date, $flight_datetime_array)) {
    //                     $flight_datetime_array[] = $flight_date;
    //                 }

    //                 $result = $flight->update([
    //                     'removal_reason'            =>  $request->removal_reason,
    //                     'status'                    =>  'Removed',
    //                     'updated_by_id'             =>  $request->updated_by_id ?? 0,
    //                 ]);
    //                 if ($result) {
    //                     FlightSequences::where('flight_id', $flight->id)->delete();
    //                 }
    //             }
    //         }

    //         if (isset($flight_datetime_array) && count($flight_datetime_array) > 0) {
    //             foreach ($flight_datetime_array as $key => $flight_datetime) {
    //                 flightSequenceByFlightNumber($flight_datetime);
    //             }
    //         }

    //         $reply      =   1;
    //         $msg        =   "Flights removed";
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return ajax_form_response($e->getMessage(), false, 'error_exception');
    //     }

    //     if ($reply == 1) {
    //         DB::commit();
    //         return ajax_form_response([], true, $msg);
    //     } else {
    //         DB::rollback();
    //         return ajax_form_response($msg, false, 'error_exception');
    //     }
    // }
    public function remove_multiple_flights(Request $request)
{
    // Validate input
    $validator = Validator::make($request->all(), [
        'flight_ids' => ['required', 'array'],
    ]);

    if ($validator->fails()) {
        return ajax_form_response($validator->errors()->first(), false, 'error_exception');
    }

    $flight_ids = $request->flight_ids; // No need to explode

    if (count($flight_ids) < 1) {
        return ajax_form_response("Please check the checkbox first", false, 'error_exception');
    }

    DB::beginTransaction();
    try {
        // Get affected flight dates in one optimized query
        $flights = Flight::whereIn('id', $flight_ids)->get(['id', 'flight_datetime']);
        $flight_dates = $flights->pluck('flight_datetime')->map(fn($date) => Carbon::parse($date)->format('Y-m-d'))->unique()->toArray();

        // Batch update flights
        Flight::whereIn('id', $flight_ids)->update([
            'removal_reason' => $request->removal_reason,
            'status' => 'Removed',
            'updated_by_id' => $request->updated_by_id ?? 0,
            'updated_at' => now(),
        ]);

        // Fast deletion of flight sequences
        DB::statement('DELETE FROM flight_sequences WHERE flight_id IN (' . implode(',', $flight_ids) . ')');

        // Dispatch background job for processing sequences
        dispatch(new ProcessFlightSequences($flight_dates));

        DB::commit();

        Flasher::addSuccess('Flights removed');
        return response()->json(['flasher' => Flasher::render()]);
    } catch (\Exception $e) {
        DB::rollback();
        return ajax_form_response($e->getMessage(), false, 'error_exception');
    }
}

    // public function remove_multiple_flights(Request $request)
    // {
    //     // Validate the request
    //     $validator = Validator::make($request->all(), [
    //         'flight_ids' => ['required'],
    //     ]);

    //     if ($validator->fails()) {
    //         $errors = $validator->errors()->toArray();
    //         return ajax_form_response($errors['flight_ids'][0], false, 'error_exception');
    //     }

    //     // Extract flight IDs
    //     $flight_ids = explode(',', $request->flight_ids);
    //     if (count($flight_ids) < 1) {
    //         return ajax_form_response("Please check the checkbox first", false, 'error_exception');
    //     }

    //     // Start transaction
    //     DB::beginTransaction();
    //     try {
    //         // Fetch all flights in a single query and pluck flight_datetime directly
    //         $flight_dates = Flight::whereIn('id', $flight_ids)
    //             ->pluck('flight_datetime')
    //             ->map(function ($date) {
    //                 return Carbon::parse($date)->format('Y-m-d');
    //             })
    //             ->unique()
    //             ->toArray();

    //         // Batch update flights
    //         Flight::whereIn('id', $flight_ids)->update([
    //             'removal_reason' => $request->removal_reason,
    //             'status' => 'Removed',
    //             'updated_by_id' => $request->updated_by_id ?? 0,
    //         ]);

    //         // Delete flight sequences in bulk
    //         FlightSequences::whereIn('flight_id', $flight_ids)->delete();

    //         // Regenerate flight sequences for affected dates (parallel processing if possible)
    //         foreach ($flight_dates as $date) {
    //             flightSequenceByFlightNumber($date);
    //         }

    //         // Commit transaction
    //         DB::commit();

    //         // Flash success message
    //         Flasher::addSuccess('Flights removed');

    //         return response()->json([
    //             'flasher' => Flasher::render(),
    //         ]);
    //     } catch (\Exception $e) {
    //         // Rollback transaction on error
    //         DB::rollback();
    //         return ajax_form_response($e->getMessage(), false, 'error_exception');
    //     }
    // }

    public function restore_multiple_flights(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_ids'         =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $flight_ids = is_array($request->input('flight_ids'))
        ? $request->input('flight_ids')
        : explode(",", $request->input('flight_ids'));
        if (count($flight_ids) <  1) {
            return ajax_form_response("Please checked the checkbox first", false, 'error_exception');
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $flight_datetime_array = [];
            foreach ($flight_ids as $key => $flight_id) {
                $flight = Flight::where('id', $flight_id)->first();
                if (!empty($flight)) {
                    $flight_date = Carbon::parse($flight->flight_datetime)->format('Y-m-d');
                    if (!in_array($flight_date, $flight_datetime_array)) {
                        $flight_datetime_array[] = $flight_date;
                    }

                    $result = $flight->update([
                        'status'                    =>  'Active',
                        'updated_by_id'             =>  $request->updated_by_id ?? 0,
                    ]);
                    if ($result) {
                        FlightSequences::where('flight_id', $flight->id)->delete();
                    }
                }
            }

            if (isset($flight_datetime_array) && count($flight_datetime_array) > 0) {
                foreach ($flight_datetime_array as $key => $flight_datetime) {
                    flightSequenceByFlightNumber($flight_datetime);
                }
            }

            $reply      =   1;
            $msg        =   "Flights restore";

        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            Flasher::addSuccess('Flights restored');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
                'message' => $msg
            ]);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function restore_flight(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id'         =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $result = Flight::where('id', $request->flight_id)->update([
                'status'            =>  'Active',
                'updated_by_id'     =>  $request->updated_by_id ?? 0,
            ]);
            if ($result) {
                FlightSequences::where('flight_id', $request->flight_id)->delete();
            }
            flightSequenceByFlightNumber($request->flight_datetime);
            $reply      =   1;
            Flasher::addSuccess('Flight restore');
//            $msg        =   "Flight restore";
        } catch (\Exception $e) {
            DB::rollback();
            Flasher::addError('An error occur');
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => false,
            ]);
//            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => true,
            ]);
//            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            Flasher::addError('An error occur');
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => false,
            ]);
//            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function fi_add_flight_no_form(Request $request)
    {
        $airline_id = $request->airline_id;
        $airport = Airport::all();
        return view('partials.modals.flight_information_modals.add_flight_no_form',compact("airline_id","airport"));
    }

    public function add_flight_no(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'airline_id'        =>  ['required'],
            'flight_info'       =>  ['required'],
            'departure_airport_id'              =>  ['required'],
            'arrival_airport_id'                =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
                // return redirect()->back()->with('error',$error[0])->withInput();
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $flight_info    =   $request->flight_info;
            $airline_id     =   $request->airline_id;
            $departure_airport_id           =   $request->departure_airport_id;
            $arrival_airport_id             =   $request->arrival_airport_id;

            $airline    =   Airline::where('id', $airline_id)->first();

            $new_flight_number  =   trim($flight_info);

            $parts = preg_split("/[\s-]+/", $new_flight_number, 2); // Split by whitespace or dash, limit to 2 parts
            if (count($parts) > 1) {
                $fn     =   trim($parts[1]);
            } else {
                $fn     =   $new_flight_number;
            }

            $flight_number  =   FlightNumber::where([
                'flight_number' => $fn,
                'airline_id' => $airline_id,
                'departure_airport_id'      =>  $departure_airport_id,
                'arrival_airport_id'        =>  $arrival_airport_id
            ])->first();
            if (empty($flight_number)) {
                $flight_info    =   $fn;
                if (!empty($airline)) {
                    if (!empty($airline->iata)) {
                        $flight_info    =   $airline->iata . ' ' . $fn;
                    } elseif (!empty($airline->icao)) {
                        $flight_info    =   $airline->icao . ' ' . $fn;
                    }
                }


                $flight_number  =   FlightNumber::create([
                    'airline_id'                =>  $airline_id,
                    'flight_number'             =>  $fn,
                    'flight_info'               =>  $flight_info,
                    'departure_airport_id'      =>  $departure_airport_id,
                    'arrival_airport_id'        =>  $arrival_airport_id
                ]);
                $reply = 1;
                $msg = "Flight number added.";
            } else {
                $msg = "Flight number Already exist";
            }
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response([], true,$msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
        // return $request->all();
        // $flight = new Flight;
        // $flight->flight_info = $request->flight_info;
        // $flight->departure_airport_id= $request->from;
        // $flight->arrival_airport_id = $request->to;
        // $flight->save();
        // return response()->json(['message' => 'Flight No Added'], 200);
    }

    public function getAirlineFlights(Request $request)
    {
        $flight_numbers = FlightNumber::where('airline_id', $request->airline_id)->get();
        $response = "<option selected disabled value=''>Select Flight No</option>";
        if (isset($flight_numbers) && count($flight_numbers) > 0) {
            foreach ($flight_numbers as $key => $flight_number) {
                $airport_detail = $flight_number->departureAirport?->iata_code ?? null;
                $airport_detail .= '-' . $flight_number->arrivalAirport?->iata_code ?? null;

                // $airport_detail = trim($airport_detail,'-');

                $flight_info = substr($flight_number->flight_info, 2);
                $response .= "<option value='" . $flight_number->id . "'>" . $flight_info . ' ' . $airport_detail  . "</option>";
            }
        }
        return $response;
    }

    public function getAirlineAircraftType(Request $request)
    {
        $aircraft_types = AircraftType::select('id', 'iata_name', 'icao')->where('airline_id', $request->airline_id)->get();
        $response = "<option selected disabled value=''>Select A/C Type</option>";
        if (isset($aircraft_types) && count($aircraft_types) > 0) {
            foreach ($aircraft_types as $key => $aircraft_type) {
                $response .= "<option value='" . $aircraft_type->id . "'>" . $aircraft_type->iata_name . "</option>";
            }
        }
        return $response;
    }

    public function getAirlineAircraft(Request $request)
    {
        $aircrafts = Aircraft::select('id', 'name')->where('airline_id', $request->airline_id)->get();
        $response = "<option selected disabled value=''>Select A/C Regn</option>";
        if (isset($aircrafts) && count($aircrafts) > 0) {
            foreach ($aircrafts as $key => $aircraft) {
                $response .= "<option value='" . $aircraft->id . "'>" . $aircraft->name . "</option>";
            }
        }
        return $response;
    }

    public function addFlight(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'airline_id'        =>  ['required', 'integer'],
            'flight_datetime'   =>  ['required'],
            'flight_number'     =>  ['required'],
            'sta'               =>  ['required'],
            'std'               =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        ini_set('max_execution_time', '30000');
        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {


            $flight_number = FlightNumber::where('id', $request->flight_number)->first();
            $date = Carbon::parse($request->flight_datetime);
            $flight_day    =   $date->day;

            $flight_datetime = $date->format("Y-m-d");

            if ($request->filled('cfg_capacity_a')) {
                $capacity_a = $request->cfg_capacity_a;
                $first = 'F';
                $capacity_f = $first . $capacity_a;
            }


            if ($request->filled('cfg_capacity_c')) {
                $capacity_c = $request->cfg_capacity_c;
                $first = 'C';
                $capacity_c = $first . $capacity_c;
            }

            if ($request->filled('cfg_capacity_w')) {
                $capacity_w = $request->cfg_capacity_w;
                $first = 'W';
                $capacity_w = $first . $capacity_w;
            }

            if ($request->filled('cfg_capacity_y')) {
                $capacity_y = $request->cfg_capacity_y;
                $first = 'Y';
                $capacity_y = $first . $capacity_y;
            }
            $flight_identifier = preg_replace('/\s+/', '', $flight_number->flight_info).'/'.$flight_day;

            $flight = Flight::create([
                'airline_id'                =>  $request->airline_id,
                'flight_number_id'          =>  $request->flight_number,
                'flight_info'               =>  $flight_number->flight_info,
                'flight_day'                =>  $flight_day,
                'flight_identifier'         =>  $flight_identifier,
                'aircraft_type_id'          =>  $request->aircraft_type_id,
                'aircraft_id'               =>  $request->aircraft_regn_id ?? null,
                'departure_airport_id'      =>  $flight_number->departure_airport_id,
                'arrival_airport_id'        =>  $flight_number->arrival_airport_id,
                'flight_datetime'           =>  $flight_datetime,
                'departure_date'            =>  $request->std,
                'arrival_date'              =>  $request->sta,
                'scheduled_departure_time'  =>  $request->std,
                'std'                       =>  $request->std,
                'scheduled_arrival_time'    =>  $request->sta,
                'sta'                       =>  $request->sta,
                'ptd'                       =>  $request->ptd,
                'etd'                       =>  $request->etd,
                'tsat'                       =>  $request->tsat,
                'tobt'                       =>  $request->tobt,
                'atd'                       =>  $request->atd,
                'etot'                       =>  $request->etot,
                'ctot'                       =>  $request->ctot,
                'abn'                       =>  $request->abn,
                'pta'                       =>  $request->pta,
                'eta'                       =>  $request->eta,
                'tdn'                       =>  $request->tdn,
                'eibt'                       =>  $request->eibt,
                'ata'                       =>  $request->ata,
                'capacity_f'                =>  $capacity_f ?? null,
                'capacity_c'                =>  $capacity_c ?? null,
                'capacity_w'                =>  $capacity_w ?? null,
                'capacity_y'                =>  $capacity_y ?? null,
                'pax_a_booked'              =>  $request->pax_a_booked,
                'pax_c_booked'              =>  $request->pax_c_booked,
                'pax_w_booked'              =>  $request->pax_w_booked,
                'pax_y_booked'              =>  $request->pax_y_booked,
                'pax_inf_booked'            =>  $request->pax_inf_booked,
                'pax_a_actual'              =>  $request->pax_a_actual,
                'pax_c_actual'              =>  $request->pax_c_actual,
                'pax_w_actual'              =>  $request->pax_w_actual,
                'pax_y_actual'              =>  $request->pax_y_actual,
                'pax_inf_actual'            =>  $request->pax_inf_actual,
                'pax_adults_actual'         =>  $request->pax_adults_actual,
                'pax_m_actual'              =>  $request->pax_m_actual,
                'pax_f_actual'              =>  $request->pax_f_actual,
                'pax_ch_actual'             =>  $request->pax_ch_actual,
                'cargo_pcs'                 =>  $request->cargo_pcs,
                'cargo'                     =>  $request->cargo,
                'baggage_pcs'               =>  $request->baggage_pcs,
                'baggage'                   =>  $request->baggage,
                'mail_pcs'                  =>  $request->mail_pcs,
                'mail'                      =>  $request->mail,
                'eic_pcs'                   =>  $request->eic_pcs,
                'eic'                       =>  $request->eic,
                'transit_pcs'               =>  $request->transit_pcs,
                'transit'                   =>  $request->transit,
                'crew'                      =>  $request->crew,
                'status'                    =>  'active',
                'create_type'               =>  'Manual',
                'created_by_email'          =>  2,
                // 'created_by_id'             =>  auth()->user()->id,
            ]);

            $flightId = $flight->id;

            TRC::create([
                'flight_id'                =>  $flightId,
                'pantry'                   =>  $request->pantry,
                'dow'                      =>  $request->dow,
                'doi_trc'                  =>  $request->doi_trc,
                'mtow'                     =>  $request->mtow,
                'rtow'                     =>  $request->rtow,
                'eet'                      =>  $request->eet,
                'trip'                     =>  $request->trip,
                'tof_fuel'                =>  $request->tof_fuel,
                'taxi'                    =>  $request->taxi,
            ]);


            ZoneSeating::create([
                'flight_id'                =>  $flightId,
                'oa'                       =>  $request->oa,
                'ob'                       =>  $request->ob,
                'oc'                       =>  $request->oc,
                'od'                       =>  $request->od,
                'oe'                       =>  $request->oe,
            ]);

            Catering::create([
                'flight_id'                =>  $flightId,
                'catering_f'               =>  $request->catering_f,
                'catering_c'               =>  $request->catering_c,
                'catering_w'               =>  $request->catering_w,
                'catering_y'               =>  $request->catering_y,
                'catering_inf'             =>  $request->catering_inf,
            ]);

            flightSequenceByFlightNumber($flight_datetime);
            $reply = 1;
            $msg = "success";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response($msg, true, '');
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function update_diversion(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'div_airport'        =>  ['required'],
            'flight_id'          =>  ['required', 'numeric'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $final_destination_airport_id = 0;

        if ($request->has('div_airport') && $request->get('div_airport')) {
            $final_destination_airport_id = Airport::where('iata_code', $request->get('div_airport'))
                ->orWhere('icao_code', $request->get('div_airport'))
                ->orWhere('local_code', $request->get('div_airport'))
                ->value('id');
        }

        $flight = Flight::find($request->get('flight_id'));

        if ($flight and $final_destination_airport_id) {
            $original_flight_id = $flight->id;
            $duplicate = $flight->replicate([
                'ldm',
                'pnl',
                'edited_by_email',
                'std',
                'ptd',
                'etd',
                'atd',
                'abn',
                'etot',
                'sta',
                'pta',
                'eta',
                'tdn',
                'ata',
                'capacity_f',
                'capacity_c',
                'capacity_j',
                'capacity_w',
                'capacity_s',
                'capacity_y',
                'capacity_m',
                'pax_a_booked',
                'pax_c_booked',
                'pax_w_booked',
                'pax_y_booked',
                'pax_inf_booked',
                'pax_a_actual',
                'pax_c_actual',
                'pax_w_actual',
                'pax_y_actual',
                'pax_jmp_actual',
                'pax_inf_actual',
                'pax_adults_actual',
                'pax_m_actual',
                'pax_f_actual',
                'pax_ch_actual',
                'pax_mvt_total',
                'pax_mvt_inf',
                'baggage',
                'baggage_pcs',
                'cargo',
                'cargo_pcs',
                'eic',
                'mail',
                'mail_pcs',
                'fuel',
                'crew',
                'deadhead_crew',
                'cargo_in_cabin',
                'cmp_total_wt',
                'cmp_1_wt',
                'cmp_2_wt',
                'cmp_3_wt',
                'cmp_4_wt',
                'cmp_5_wt',
                'taxi',
                'trip',
                'eet',
                'remark',
                'gate',
                'gate_dep',
                'hex',
                'pos',
                'ckin_desk_no',
                'ckin_secured',
                'ckin_desk_used',
                'secured_gate',
                'ckin_opened',
                'ckin_closed',
                'bdg_gate_opened',
                'bdg_gate_started',
                'bdg_gate_completed',
                'ckin_staff',
                'gate_staff',
                'spvr',
                'spvr_remarks',
                'flight_other',
                'flight_ramp',
                'flight_docs_check',
                'flight_schedule_info',
                'flight_booking_status',
                'flight_special',
                'create_type',
                'transit',
                'ctot',
                'tobt',
                'eibt',
                'tsat',
                'eic_pcs',
                'transit_pcs',
                'scrapper_failed',
                'sdt_three_hours',
                'note_1',
                'note_2',
                'cancellation_reason',
                'cancellation_received_at',
                'sod_completed',
                'removal_reason'
            ]);
            $duplicate->created_at = Carbon::now()->toDateTimeString();
            $duplicate->created_by_email = 26;
            $duplicate->departure_airport_id = $final_destination_airport_id;

            if ($request->get('ptd_airport')) {
                $duplicate->ptd = $request->get('ptd_airport');
            }
            if ($request->get('etd_airport')) {
                $duplicate->etd = $request->get('etd_airport');
            }
            if ($request->get('atd_airport')) {
                $duplicate->atd = $request->get('atd_airport');
            }
            if ($request->get('tdn_airport')) {
                $duplicate->tdn = $request->get('tdn_airport');
            }
            if ($request->get('pta_airport')) {
                $duplicate->pta = $request->get('pta_airport');
            }
            if ($request->get('eta_airport')) {
                $duplicate->eta = $request->get('eta_airport');
            }
            if ($request->get('ata_airport')) {
                $duplicate->ata = $request->get('ata_airport');
            }
            if ($request->get('abn_airport')) {
                $duplicate->abn = $request->get('abn_airport');
            }

            $duplicate->save();

            $master_id = __get_flight_number($duplicate);
            $duplicate->master_id = $master_id;
            $duplicate->save();

            $original_flight = Flight::find($original_flight_id);
            $original_flight->original_arrival_id = $original_flight->arrival_airport_id;
            $original_flight->arrival_airport_id = $final_destination_airport_id;
            $original_flight->created_by_email = 26;
            $original_flight->save();

            flightSequenceByFlightNumber($duplicate->flight_datetime);

            return ajax_form_response('DIV created', true, 'DIV created');
        }
        return ajax_form_response('Unable to create the DIV flight', false, 'Unable to create the DIV flight');
    }

    public function flightAwareJob(Request $request)
    {
        $this->clearFlightPopupCache($request->id);
        dispatch(new \App\Jobs\ProcessFlightAwareJob($request->id))->onQueue('call-flight-aware-api');
    }

    public function flightRadarJob(Request $request)
    {
        $this->clearFlightPopupCache($request->id);
        dispatch(new \App\Jobs\ProcessFlightRadarJob($request->id))->onQueue('call-flight-rad-api');
    }



    public function flightDataApiResponses(Request $request)
    {
        $records = \App\Models\Admin\FlightDataApiResponse::where('flight_id',$request->flightId)->orderBy('id','DESC')->get();
        return view('partials.modals.flight_api_data_responses',['records' => $records]);
    }

    //Auto Schedule begin
    public function autoSchedule(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'auto_schedule' => ['required'],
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
            $timezone_as    =   $request->timezone_as;
            $auto_schedule = $request->auto_schedule;
            $lines = explode("\n", $auto_schedule);

            if (empty($lines) || count($lines) === 0) {
                $msg = "Flights not found.";
                DB::rollback();
                return ajax_form_response($msg, false, "error_exception");
            }

            $addCount = 0;
            $updateCount = 0;

            // Cache for lookup results to avoid repeated database calls
            $airlineCache = [];
            $airportCache = [];
            $aircraftTypeCache = [];
            $flightNumberCache = [];

            // Collect all flight data first
            $flightDataToProcess = [];
            $flightInfosToCheck = [];

            foreach ($lines as $k => $line) {
                $line = trim($line);
                if (empty($line)) continue;

                $columns = $this->readLineCases($line);
                if (count($columns) === 0 || empty($columns["l_start_date"]) || empty($columns["l_end_date"])) {
                    continue;
                }
                // Cache airline lookup
                $airlineKey = $columns["l_airline_code"];
                $deletedAirline = Airline::onlyTrashed()
                    ->where(function ($query) use ($airlineKey) {
                        $query->where('iata', $airlineKey)
                              ->orWhere('icao', $airlineKey);
                    })
                    ->first();
                if ($deletedAirline) {
                    continue;
                }

                if (!isset($airlineCache[$airlineKey])) {
                    $airlineCache[$airlineKey] = getAirlineId($columns["l_airline_code"]);
                }
                $airline_id = $airlineCache[$airlineKey];

                // Cache airport lookups
                $depKey = $columns["l_dep_code"];
                if (!isset($airportCache[$depKey])) {
                    $airportCache[$depKey] = getAirportDetail($columns["l_dep_code"]);
                }
                $departure_airport = $airportCache[$depKey];

                $arrKey = $columns["l_arr_code"];
                if (!isset($airportCache[$arrKey])) {
                    $airportCache[$arrKey] = getAirportDetail($columns["l_arr_code"]);
                }
                $arrival_airport = $airportCache[$arrKey];

                // Cache aircraft type lookup
                $aircraftKey = $columns["l_aircraft_type"] . '_' . $airline_id;
                if (!isset($aircraftTypeCache[$aircraftKey])) {
                    $aircraftTypeCache[$aircraftKey] = getAircraftTypeId($columns["l_aircraft_type"], $airline_id, "autoSchedule");
                }
                $aircraft_type_id = $aircraftTypeCache[$aircraftKey];

                $flight_info = $columns["l_airline_code"] . " " . $columns["l_flight_num"];

                $departure_airport_id = $departure_airport ? $departure_airport->id : "";
                $arrival_airport_id = $arrival_airport ? $arrival_airport->id : "";

                // Cache flight number lookup
                $flightNumKey = $flight_info . '_' . $airline_id . '_' . $departure_airport_id . '_' . $arrival_airport_id;
                if (!isset($flightNumberCache[$flightNumKey])) {
                    $flightNumberCache[$flightNumKey] = getFlightNumber($flight_info, $airline_id, $departure_airport_id, $arrival_airport_id);
                }
                $master_id = $flightNumberCache[$flightNumKey];

                $l_start_date = strtoupper($columns["l_start_date"]);
                $l_end_date = strtoupper($columns["l_end_date"]);

                $fromDate = $this->parseShortDate($l_start_date);
                $toDate = $this->parseShortDate($l_end_date);
                $period = CarbonPeriod::create($fromDate, $toDate);

                $operationDays = strtoupper($columns["l_operation_days"]);

                if ($operationDays === 'D') {
                    $isExclusion = false;
                    $dayList = ['1', '2', '3', '4', '5', '6', '7']; // All days
                } else {
                    $isExclusion = str_starts_with($operationDays, 'X');
                    $dayList = $isExclusion ? str_split(substr($operationDays, 1)) : str_split($operationDays);
                }
                /*$isExclusion = str_starts_with($columns["l_operation_days"], 'X');
                $dayList = $isExclusion ? str_split(substr($columns["l_operation_days"], 1)) : str_split($columns["l_operation_days"]);*/
                foreach ($period as $date) {
                    $dayOfWeek = $date->dayOfWeekIso;

                    if (
                        (!$isExclusion && in_array($dayOfWeek, $dayList)) ||
                        ($isExclusion && !in_array($dayOfWeek, $dayList))
                    ) {
                        $flightDate = $date->format('Y-m-d');

                        $scheduled_departure_time = $this->dateTimeToUtc($timezone_as,$columns["l_std_local"], $flightDate, $departure_airport);
                        $scheduled_arrival_time = $this->dateTimeToUtc($timezone_as,$columns["l_sta_local"], $flightDate, $arrival_airport);

                        $sdt = Carbon::parse($scheduled_departure_time);
                        $flightDate = $sdt->format("Y-m-d");
                        $flight_day = $sdt->day;

                        $flightDataToProcess[] = [
                            'flight_info' => $flight_info,
                            'flight_day' => $flight_day,
                            'flight_date' => $flightDate,
                            'master_id' => $master_id,
                            'airline_id' => $airline_id,
                            'aircraft_type_id' => $aircraft_type_id,
                            'departure_airport_id' => $departure_airport_id,
                            'arrival_airport_id' => $arrival_airport_id,
                            'scheduled_departure_time' => $scheduled_departure_time,
                            'scheduled_arrival_time' => $scheduled_arrival_time,
                            'terminal_origin' => $columns["l_dep_terminal"] ?? null,
                            'terminal_destination' => $columns["l_arr_terminal"] ?? null,
                            'columns' => $columns
                        ];

                        $flightInfosToCheck[] = [
                            'flight_info' => $flight_info,
                            'flight_day' => $flight_day,
                            'flight_date' => $flightDate,
                            'departure_airport_id' => $departure_airport_id,
                            'arrival_airport_id' => $arrival_airport_id,
                        ];
                    }
                }
            }

            // Bulk check existing flights - simpler and more accurate approach
            $existingFlights = [];
            if (!empty($flightInfosToCheck)) {
                // Get unique flight info and dates for checking
                $uniqueChecks = [];
                foreach ($flightInfosToCheck as $flightCheck) {
                    $uniqueChecks[] = [
                        'flight_info' => $flightCheck['flight_info'],
                        'flight_day' => $flightCheck['flight_day'],
                        'flight_date' => $flightCheck['flight_date'],
                        'departure_airport_id' => $flightCheck['departure_airport_id'],
                        'arrival_airport_id' => $flightCheck['arrival_airport_id'],
                    ];
                }

                // Get all potentially matching flights
                $flightInfos = array_unique(array_column($uniqueChecks, 'flight_info'));
                $flightDays = array_unique(array_column($uniqueChecks, 'flight_day'));
                $flightDates = array_unique(array_column($uniqueChecks, 'flight_date'));

                $existingFlightRecords = Flight::select('id', 'flight_info', 'flight_day', 'flight_datetime', 'departure_airport_id', 'arrival_airport_id')
                    ->whereIn('flight_info', $flightInfos)
                    ->whereIn('flight_day', $flightDays)
                    ->whereIn(DB::raw('DATE(flight_datetime)'), $flightDates)
                    ->get();

                // Create lookup array with proper matching logic
                foreach ($existingFlightRecords as $flight) {
                    foreach ($uniqueChecks as $check) {
                        $dateMatch = date('Y-m-d', strtotime($flight->flight_datetime)) === $check['flight_date'];
                        $infoMatch = $flight->flight_info === $check['flight_info'];
                        $dayMatch = $flight->flight_day == $check['flight_day'];

                        // Check departure airport match (including null/0 cases)
                        $depMatch = false;
                        if ($check['departure_airport_id']) {
                            $depMatch = ($flight->departure_airport_id == $check['departure_airport_id']) ||
                                       ($flight->departure_airport_id == 0) ||
                                       (is_null($flight->departure_airport_id));
                        } else {
                            $depMatch = true; // If no departure airport specified, consider it a match
                        }

                        // Check arrival airport match (including null/0 cases)
                        $arrMatch = false;
                        if ($check['arrival_airport_id']) {
                            $arrMatch = ($flight->arrival_airport_id == $check['arrival_airport_id']) ||
                                       ($flight->arrival_airport_id == 0) ||
                                       (is_null($flight->arrival_airport_id));
                        } else {
                            $arrMatch = true; // If no arrival airport specified, consider it a match
                        }

                        if ($infoMatch && $dayMatch && $dateMatch && $depMatch && $arrMatch) {
                            $key = $check['flight_info'] . '_' . $check['flight_day'] . '_' . $check['flight_date'] . '_' . $check['departure_airport_id'] . '_' . $check['arrival_airport_id'];
                            $existingFlights[$key] = $flight;
                            break; // Found match, no need to check further
                        }
                    }
                }
            }

            // Prepare bulk insert/update data
            $flightsToInsert = [];
            $flightsToUpdate = [];
            $apiResponsesToInsert = [];
            $currentTime = Carbon::now()->toDateTimeString();
            $userId = auth()->user()?->id ?? 0;

            // Debug: Add logging to see what's being processed
            foreach ($flightDataToProcess as $flightData) {
                $existingKey = $flightData['flight_info'] . '_' . $flightData['flight_day'] . '_' . $flightData['flight_date'] . '_' . $flightData['departure_airport_id'] . '_' . $flightData['arrival_airport_id'];

                $flight_record = [
                    "flight_info" => $flightData['flight_info'],
                    "flight_day" => $flightData['flight_day'],
                    "master_id" => $flightData['master_id'],
                    "flight_datetime" => $flightData['flight_date'],
                    "airline_id" => $flightData['airline_id'],
                    "aircraft_type_id" => $flightData['aircraft_type_id'],
                    "departure_airport_id" => $flightData['departure_airport_id'],
                    "arrival_airport_id" => $flightData['arrival_airport_id'],
                    "scheduled_departure_time" => $flightData['scheduled_departure_time'],
                    "scheduled_arrival_time" => $flightData['scheduled_arrival_time'],
                    "std" => $flightData['scheduled_departure_time'],
                    "sta" => $flightData['scheduled_arrival_time'],
                    "departure_date" => $flightData['scheduled_departure_time'],
                    "arrival_date" => $flightData['scheduled_arrival_time'],
                    "terminal_origin" => $flightData['terminal_origin'],
                    "terminal_destination" => $flightData['terminal_destination'],
                    "creation_source" => "autoSchedule",
                ];

                // Check if flight exists
                $existingFlight = isset($existingFlights[$existingKey]) ? $existingFlights[$existingKey] : null;

                if (!$existingFlight) {
                    // New flight - INSERT
                    $flight_record["status"] = "Active";
                    $flight_record["create_type"] = "Upload";
                    $flight_record["created_by_id"] = $userId;
                    $flight_record['created_at'] = $currentTime;
                    $flight_record['updated_at'] = $currentTime;

                    $flightsToInsert[] = $flight_record;
                    $addCount++;
                } else {
                    // Existing flight - UPDATE
                    $flight_record['updated_at'] = $currentTime;

                    $flightsToUpdate[] = [
                        'id' => $existingFlight->id,
                        'data' => $flight_record
                    ];
                    $updateCount++;
                }
            }

            $project_create_id = [];
            // Bulk insert new flights
            if (!empty($flightsToInsert)) {
                Flight::insert($flightsToInsert);

                // Get inserted flight IDs for API response logging
                $insertedFlights = Flight::whereIn('flight_info', array_column($flightsToInsert, 'flight_info'))
                    ->where('creation_source', 'autoSchedule')
                    ->where('created_at', $currentTime)
                    ->get();

                foreach ($insertedFlights as $flight) {
                    $project_create_id[]    =   $flight->id;
                    $matchingInsertData = null;
                    foreach ($flightsToInsert as $insertData) {
                        if ($insertData['flight_info'] === $flight->flight_info &&
                            $insertData['flight_day'] == $flight->flight_day &&
                            Carbon::parse($insertData['flight_datetime'])->toDateString() == Carbon::parse($flight->flight_datetime)->toDateString()) {
                            $matchingInsertData = $insertData;
                            break;
                        }
                    }
                    if ($matchingInsertData) {

                        $apiResponsesToInsert[] = [
                            'flight_id' => $flight->id,
                            'flight_info' => $flight->flight_info,
                            'api_response' => json_encode($matchingInsertData),
                            'call_function' => 'autoSchedule',
                            'type' => 'AS',
                            'created_at' => $currentTime,
                            'updated_at' => $currentTime,
                        ];
                    }
                }
            }
            $project_update_id = [];
            // Bulk update existing flights
            foreach ($flightsToUpdate as $updateData) {
                Flight::where('id', $updateData['id'])->update($updateData['data']);
                $project_update_id[]    =   $updateData['id'];
                $apiResponsesToInsert[] = [
                    'flight_id' => $updateData['id'],
                    'flight_info' => $updateData['data']['flight_info'],
                    'api_response' => json_encode($updateData['data']),
                    'call_function' => 'autoSchedule',
                    'type' => 'AS',
                    'created_at' => $currentTime,
                    'updated_at' => $currentTime,
                ];
            }

            // Bulk insert API responses
            if (!empty($apiResponsesToInsert)) {
                \App\Models\Admin\FlightDataApiResponse::insert($apiResponsesToInsert);
            }


            $msg = "Created flight " . $addCount . ", Updated flight " . $updateCount;
            AutoScheduleLog::create([
                'created_by'    =>  Auth::user()->id??null,
                'schedule'      =>  $auto_schedule??'',
                'project_create_id' =>  json_encode($project_create_id),
                'project_update_id' =>  json_encode($project_update_id),
                'response'      =>  $msg,
            ]);
            $reply = 1;

        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            // $startDate = Carbon::now()->addDays(2)->format('Y-m-d');
            // $endDate = Carbon::now()->addDays(90)->format('Y-m-d');
            // dispatch(new \App\Jobs\UpdateFutureFlightJob($startDate,$endDate))->onQueue('update-future-flights');
            return ajax_form_response("", true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, "error_exception");
        }
    }

    public function dateTimeToUtc($timezone_as,$time, $date, $airport)
    {
        $addDay = false;

        // Check if time contains +1 (e.g., "0110+1")
        if (strpos($time, '+1') !== false) {
            $addDay = true;
            $time = str_replace('+1', '', $time); // Remove +1 for parsing
        }

        $hours   = substr($time, 0, 2);
        $minutes = substr($time, 2, 2);

        $localDateTime = Carbon::parse($date)->setTime($hours, $minutes);

        // Add one day if needed
        if ($addDay) {
            $localDateTime->addDay();
        }

        // Convert to UTC if timezone exists
        if ($airport && isset($airport->tz_database_time_zone) && $timezone_as == 'local') {
            $localDateTime = convertTimezone($localDateTime, $airport->tz_database_time_zone, "UTC");
            $localDateTime = Carbon::parse($localDateTime);
        }

        return $localDateTime->format('Y-m-d H:i:s');
    }
    /*public function dateTimeToUtc($time,$date,$airport)
    {
        $hours   = substr($time, 0, 2);
        $minutes = substr($time, 2, 2);

        $localDateTime = Carbon::parse($date)->setTime($hours, $minutes);
        if ($airport && isset($airport->tz_database_time_zone)) {
            $localDateTime = convertTimezone($localDateTime,$airport->tz_database_time_zone,"UTC");
            $localDateTime = Carbon::parse($localDateTime);
        }

        return $localDateTime->format('Y-m-d H:i:s');
    }*/

    function parseShortDate($dateStr)
    {
        $carbon = Carbon::createFromFormat('dMY', $dateStr);
        $year = $carbon->year;
        if ($year < 100) {
            $year += 2000;
            $carbon->year($year);
        }

        return $carbon->format('Y-m-d');
    }

    public function readLineCases($line)
    {
        $result     =   [];

        $columns = preg_split('/\s+/', trim($line));
        if (count($columns) ==  15) {
            if ($columns[10] != 0) {
                return $result;
            }
            $result     =   [
                "l_airline_code"     =>   $columns[1],
                "l_flight_num"       =>   $columns[2],
                "l_operation_days"   =>   $columns[3],
                "l_dep_code"         =>   $columns[4],
                "l_dep_terminal"     =>   $columns[5],
                "l_arr_code"         =>   $columns[6],
                "l_arr_terminal"     =>   $columns[7],
                "l_std_local"        =>   $columns[8],
                "l_sta_local"        =>   $columns[9],
                "l_no_stops"         =>   $columns[10],
                "l_start_date"       =>   $columns[11],
                "l_end_date"         =>   $columns[12],
                "l_aircraft_type"    =>   $columns[13],
            ];
        } elseif (count($columns) ==  14) {

            if (strlen($columns[1]) == 2) {
                if ($columns[9] != 0) {
                    return $result;
                }
                if (strlen($columns[5]) != 1) {
                    $result     =   [
                        "l_airline_code"     =>   $columns[1],
                        "l_flight_num"       =>   $columns[2],
                        "l_operation_days"   =>   $columns[3],
                        "l_dep_code"         =>   $columns[4],
                        "l_dep_terminal"     =>   null,
                        "l_arr_code"         =>   $columns[5],
                        "l_arr_terminal"     =>   $columns[6],

                        "l_std_local"        =>   $columns[7],
                        "l_sta_local"        =>   $columns[8],
                        "l_no_stops"         =>   $columns[9],
                        "l_start_date"       =>   $columns[10],
                        "l_end_date"         =>   $columns[11],
                        "l_aircraft_type"    =>   $columns[12],
                    ];
                } elseif (strlen($columns[7]) != 1) {
                    $result     =   [
                        "l_airline_code"     =>   $columns[1],
                        "l_flight_num"       =>   $columns[2],
                        "l_operation_days"   =>   $columns[3],
                        "l_dep_code"         =>   $columns[4],
                        "l_dep_terminal"     =>   $columns[5],
                        "l_arr_code"         =>   $columns[6],
                        "l_arr_terminal"     =>   null,

                        "l_std_local"        =>   $columns[7],
                        "l_sta_local"        =>   $columns[8],
                        "l_no_stops"         =>   $columns[9],
                        "l_start_date"       =>   $columns[10],
                        "l_end_date"         =>   $columns[11],
                        "l_aircraft_type"    =>   $columns[12],
                    ];
                }
            } elseif(strlen($columns[1]) == 6){
                if ($columns[9] != 0) {
                    return $result;
                }
                $l_airline_code = substr($columns[1], 0, 2); // "AI"
                $l_flight_num = substr($columns[1], 2);   // "2029"
                $result     =   [
                    "l_airline_code"     =>   $l_airline_code,
                    "l_flight_num"       =>   $l_flight_num,
                    "l_operation_days"   =>   $columns[2],
                    "l_dep_code"         =>   $columns[3],
                    "l_dep_terminal"     =>   $columns[4],
                    "l_arr_code"         =>   $columns[5],
                    "l_arr_terminal"     =>   $columns[6],
                    "l_std_local"        =>   $columns[7],
                    "l_sta_local"        =>   $columns[8],
                    "l_no_stops"         =>   $columns[9],
                    "l_start_date"       =>   $columns[10],
                    "l_end_date"         =>   $columns[11],
                    "l_aircraft_type"    =>   $columns[12],
                ];
            }

        } elseif (count($columns) == 13) {
            if (strlen($columns[1]) == 2) {
                if ($columns[8] != 0) {
                    return $result;
                }
                $result     =   [
                    "l_airline_code"     =>   $columns[1],
                    "l_flight_num"       =>   $columns[2],
                    "l_operation_days"   =>   $columns[3],
                    "l_dep_code"         =>   $columns[4],
                    "l_dep_terminal"     =>   null,
                    "l_arr_code"         =>   $columns[5],
                    "l_arr_terminal"     =>   null,

                    "l_std_local"        =>   $columns[6],
                    "l_sta_local"        =>   $columns[7],
                    "l_no_stops"         =>   $columns[8],
                    "l_start_date"       =>   $columns[9],
                    "l_end_date"         =>   $columns[10],
                    "l_aircraft_type"    =>   $columns[11],
                ];
            } elseif(strlen($columns[1]) != 2){
                if ($columns[8] != 0) {
                    return $result;
                }
                $l_airline_code = substr($columns[1], 0, 2); // "AI"
                $l_flight_num = substr($columns[1], 2);   // "2029"
                if (strlen($columns[4]) != 1) {
                    $result     =   [
                        "l_airline_code"     =>   $l_airline_code,
                        "l_flight_num"       =>   $l_flight_num,
                        "l_operation_days"   =>   $columns[2],
                        "l_dep_code"         =>   $columns[3],
                        "l_dep_terminal"     =>   null,
                        "l_arr_code"         =>   $columns[4],
                        "l_arr_terminal"     =>   $columns[5],
                        "l_std_local"        =>   $columns[6],
                        "l_sta_local"        =>   $columns[7],
                        "l_no_stops"         =>   $columns[8],
                        "l_start_date"       =>   $columns[9],
                        "l_end_date"         =>   $columns[10],
                        "l_aircraft_type"    =>   $columns[11],
                    ];
                } elseif (strlen($columns[6]) != 1) {
                    $result     =   [
                        "l_airline_code"     =>   $l_airline_code,
                        "l_flight_num"       =>   $l_flight_num,
                        "l_operation_days"   =>   $columns[2],
                        "l_dep_code"         =>   $columns[3],
                        "l_dep_terminal"     =>   $columns[4],
                        "l_arr_code"         =>   $columns[5],
                        "l_arr_terminal"     =>   null,
                        "l_std_local"        =>   $columns[6],
                        "l_sta_local"        =>   $columns[7],
                        "l_no_stops"         =>   $columns[8],
                        "l_start_date"       =>   $columns[9],
                        "l_end_date"         =>   $columns[10],
                        "l_aircraft_type"    =>   $columns[11],
                    ];
                }
            }
        }
        return $result;
    }

    /**
     * Optimized method for fetching flight data with better performance
     */
    public function getOptimizedFlights(Request $request): JsonResponse
    {
        // Cache key based on request parameters
        $cacheKey = $this->generateCacheKey($request);

        return Cache::remember($cacheKey, 300, function () use ($request) {
            return $this->fetchOptimizedFlightData($request);
        });
    }

    private function generateCacheKey(Request $request): string
    {
        $params = [
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'airline' => $request->get('airline'),
            'airport' => $request->get('airport')
        ];

        return 'optimized_flights_' . md5(serialize($params));
    }

    private function fetchOptimizedFlightData(Request $request): JsonResponse
    {
        // Cache handling airports for 1 hour
        $hAirports = Cache::remember('h_airports', 3600, function() {
            return Airport::where('handling_airport', 1)->pluck('id')->toArray();
        });

        $currentDate = Carbon::now();
        $startDate = Carbon::parse($request->get('start_date', $currentDate->startOfDay()));
        $endDate = Carbon::parse($request->get('end_date', $currentDate->endOfDay()));
        $airlineId = $request->get('airline');
        $airportId = $request->get('airport');

        // Optimized query with minimal data selection
        $query = FlightSequences::select([
            'id', 'flight_id', 'airline_id', 'departure_airport_id',
            'arrival_airport_id', 'scheduled_departure_time',
            'scheduled_arrival_time', 'flight_info'
        ])
        ->with([
            'flight:id,status,std,etd,atd,sta,eta,ata,gate,gate_dep,flight_datetime,ckin_num,update_atd,update_ata,etot,pta,abn,tdn',
            'airline:id,name,picture',
            'departureAirport:id,iata_code',
            'arrivalAirport:id,iata_code'
        ])
        ->whereHas('flight', fn($query) => $query->where('status', '!=', 'Removed'))
        ->whereHas('airline')
        ->where(function($query) use ($startDate, $endDate) {
            $query->whereBetween('scheduled_arrival_time', [$startDate, $endDate])
                  ->orWhereBetween('scheduled_departure_time', [$startDate, $endDate]);
        });

        // Apply filters
        if ($airportId) {
            $query->where(function ($subQuery) use ($airportId) {
                $subQuery->whereIn('departure_airport_id', $airportId)
                         ->orWhereIn('arrival_airport_id', $airportId);
            });
        }

        if ($airlineId) {
            $query->where('airline_id', $airlineId);
        }

        // Optimized ordering for handling airports
        if (!empty($hAirports)) {
            $query->orderByRaw("
                CASE
                    WHEN arrival_airport_id IN (" . implode(',', $hAirports) . ")
                    THEN scheduled_arrival_time
                    WHEN departure_airport_id IN (" . implode(',', $hAirports) . ")
                    THEN scheduled_departure_time
                END ASC
            ");
        }

        $flightSchedules = $query->get();

        // Process data efficiently
        $departureFlights = [];
        $arrivalFlights = [];
        $allFlights = [];

        foreach ($flightSchedules as $schedule) {
            $flightData = $this->processFlightSchedule($schedule, $hAirports, $startDate, $endDate);

            if ($flightData) {
                $allFlights[] = $flightData;

                if (in_array($schedule->arrival_airport_id, $hAirports) &&
                    Carbon::parse($schedule->scheduled_arrival_time)->between($startDate, $endDate)) {
                    $arrivalFlights[] = $flightData;
                }

                if (in_array($schedule->departure_airport_id, $hAirports) &&
                    Carbon::parse($schedule->scheduled_departure_time)->between($startDate, $endDate)) {
                    $departureFlights[] = $flightData;
                }
            }
        }

        return response()->json([
            'flightTables' => [
                'DEPARTURE' => $departureFlights,
                'ARRIVAL' => $arrivalFlights,
                'ALL' => $allFlights
            ],
            'success' => true,
            'cached' => true,
            'timestamp' => now()->toISOString()
        ]);
    }

    private function processFlightSchedule($schedule, $hAirports, $startDate, $endDate): ?array
    {
        if (!$schedule->flight || !$schedule->airline) {
            return null;
        }

        $departureTime = Carbon::parse($schedule->scheduled_departure_time);
        $arrivalTime = Carbon::parse($schedule->scheduled_arrival_time);

        // Optimized time calculations
        $depTime = $this->calculateOptimizedDepartureTime($schedule);
        $arrTime = $this->calculateOptimizedArrivalTime($schedule);
        $delayInfo = $this->calculateOptimizedDelay($schedule);

        // Gate calculation
        $gate = '';
        if (in_array($schedule->departure_airport_id, $hAirports)) {
            $gate = $schedule->flight->gate ?? '';
        } elseif (in_array($schedule->arrival_airport_id, $hAirports)) {
            $gate = $schedule->flight->gate_dep ?? '';
        }

        return [
            'flight_id' => $schedule->id,
            'notes' => ($schedule->flight->status == "Cancelled") ? "Cancelled" : "",
            'logo' => $schedule->airline->picture ?? '',
            'ac_registration' => '<div class="w-100px d-flex justify-content-between"><div></div><div></div></div>',
            'fltflt_no' => '<a href="/flight-tracker-history/' . $schedule->flight_id . '" target="_blank">' . $schedule->flight_info . '</a>',
            'adep' => $schedule->departureAirport?->iata_code ?? '',
            'ades' => $schedule->arrivalAirport?->iata_code ?? '',
            'departure_date' => $this->formatTimestamp($departureTime),
            'arrival_date' => $this->formatTimestamp($arrivalTime),
            'pos' => ' ',
            'gate' => $gate,
            'ckin' => $schedule->flight->ckin_num ?: ' ',
            'pax_string' => '', // Simplified for performance
            'pax_total' => 0,   // Simplified for performance
            'flight_delays' => $delayInfo['delays'],
            'delayTime' => $delayInfo['delayTime'],
            'update_atd' => $schedule->flight->update_atd,
            'update_ata' => $schedule->flight->update_ata,
            'dep_time' => $depTime,
            'arr_time' => $arrTime,
            'flt_info' => $this->calculateOptimizedFlightInfo($schedule),
            'std' => $this->formatTimestamp($schedule->flight->std),
            'ptd' => $this->formatTimestamp($schedule->flight->ptd),
            'etd' => $this->formatTimestamp($schedule->flight->etd),
            'atd' => $this->formatTimestamp($schedule->flight->atd),
            'etot' => $this->formatTimestamp($schedule->flight->etot),
            'sta' => $this->formatTimestamp($schedule->flight->sta),
            'pta' => $this->formatTimestamp($schedule->flight->pta),
            'eta' => $this->formatTimestamp($schedule->flight->eta),
            'ata' => $this->formatTimestamp($schedule->flight->ata),
            'abn' => $this->formatTimestamp($schedule->flight->abn),
            'tdn' => $this->formatTimestamp($schedule->flight->tdn),
        ];
    }

    private function calculateOptimizedDepartureTime($schedule): string
    {
        $flight = $schedule->flight;

        if ($flight->atd) {
            return '<span style="color: #000000;">' . $this->formatTime($flight->atd) . '</span>';
        } elseif ($flight->etd) {
            return '<span style="color: #ff0000;">' . $this->formatTime($flight->etd) . '</span>';
        } elseif ($flight->std) {
            return '<span style="color: #000000;">' . $this->formatTime($flight->std) . '</span>';
        }

        return '<span style="color: #000000;">' . $this->formatTime($schedule->scheduled_departure_time) . '</span>';
    }

    private function calculateOptimizedArrivalTime($schedule): string
    {
        $flight = $schedule->flight;

        if ($flight->ata) {
            return '<span style="color: #000000;">' . $this->formatTime($flight->ata) . '</span>';
        } elseif ($flight->eta) {
            return '<span style="color: #ff0000;">' . $this->formatTime($flight->eta) . '</span>';
        } elseif ($flight->sta) {
            return '<span style="color: #000000;">' . $this->formatTime($flight->sta) . '</span>';
        }

        return '<span style="color: #000000;">' . $this->formatTime($schedule->scheduled_arrival_time) . '</span>';
    }

    private function calculateOptimizedDelay($schedule): array
    {
        $flight = $schedule->flight;
        $delays = [];
        $delayTime = '';

        // Calculate departure delay
        if ($flight->etd && $flight->std) {
            $std = Carbon::parse($flight->std);
            $etd = Carbon::parse($flight->etd);
            $depDelay = $std->diffInMinutes($etd, false);

            if ($depDelay > 0) {
                $delays[] = "D+{$depDelay}";
                $delayTime = "+{$depDelay}";
            } elseif ($depDelay < 0) {
                $delays[] = "D{$depDelay}";
                $delayTime = "{$depDelay}";
            }
        }

        // Calculate arrival delay
        if ($flight->eta && $flight->sta) {
            $sta = Carbon::parse($flight->sta);
            $eta = Carbon::parse($flight->eta);
            $arrDelay = $sta->diffInMinutes($eta, false);

            if ($arrDelay > 0) {
                $delays[] = "A+{$arrDelay}";
            } elseif ($arrDelay < 0) {
                $delays[] = "A{$arrDelay}";
            }
        }

        return [
            'delays' => implode(' ', $delays),
            'delayTime' => $delayTime
        ];
    }

    private function calculateOptimizedFlightInfo($schedule): string
    {
        $flight = $schedule->flight;
        $info = [];

        if ($flight->status) {
            $info[] = $flight->status;
        }

        if ($flight->atd && $flight->std) {
            $std = Carbon::parse($flight->std);
            $atd = Carbon::parse($flight->atd);
            $delay = $std->diffInMinutes($atd, false);

            if ($delay > 0) {
                $info[] = "D+{$delay}";
            } elseif ($delay < 0) {
                $info[] = "D{$delay}";
            }
        }

        return implode(' ', $info);
    }

    private function formatTimestamp($timestamp): string
    {
        if (!$timestamp) return '';
        return Carbon::parse($timestamp)->format('H:i');
    }

    private function formatTime($timestamp): string
    {
        if (!$timestamp) return '';
        return Carbon::parse($timestamp)->format('H:i');
    }

    /**
     * Clear flight watch cache
     */
    public function clearCache(): JsonResponse
    {
        Cache::forget('h_airports');

        // Clear all optimized flight cache keys
        $keys = Cache::get('optimized_flight_cache_keys', []);
        foreach ($keys as $key) {
            Cache::forget($key);
        }
        Cache::forget('optimized_flight_cache_keys');

        return response()->json([
            'success' => true,
            'message' => 'Flight watch cache cleared successfully'
        ]);
    }

    /**
     * Get flight watch performance statistics
     */
    public function getPerformanceStats(): JsonResponse
    {
        $stats = [
            'cache_hits' => Cache::get('flight_watch_cache_hits', 0),
            'cache_misses' => Cache::get('flight_watch_cache_misses', 0),
            'total_requests' => Cache::get('flight_watch_total_requests', 0),
            'average_response_time' => Cache::get('flight_watch_avg_response_time', 0),
            'last_cache_clear' => Cache::get('flight_watch_last_cache_clear'),
            'cache_size' => $this->getCacheSize(),
        ];

        $hitRate = $stats['total_requests'] > 0 ?
            round(($stats['cache_hits'] / $stats['total_requests']) * 100, 2) : 0;

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'cache_hit_rate' => $hitRate . '%'
        ]);
    }

    /**
     * Get endpoint performance statistics
     */
    public function getEndpointStats(): JsonResponse
    {
        $endpointStats = Cache::get('flight_watch_endpoint_stats', []);

        return response()->json([
            'success' => true,
            'endpoints' => $endpointStats
        ]);
    }

    private function getCacheSize(): int
    {
        // Count cache keys related to flight watch
        $keys = Cache::get('optimized_flight_cache_keys', []);
        return count($keys);
    }

    /**
     * Lazy load tab content for flight details popup
     */
    public function getLazyTabContent(Request $request)
    {
        $flightId = $request->get('flightId');
        $tabType = $request->get('tabType');

        $date = $request->date;
        $airport_id = $request->get('airport_id')??null;
        if (!$flightId || !$tabType) {
            return response()->json(['error' => 'Flight ID and tab type are required'], 400);
        }

        // Cache key for this specific tab content
        $cacheKey = "lazy_tab_content_{$flightId}_{$tabType}";

        return Cache::remember($cacheKey, 300, function () use ($flightId, $tabType,$date,$airport_id) {
            return $this->fetchLazyTabContent($flightId, $tabType, $date ,$airport_id);
        });
    }

    /**
     * Fetch lazy tab content based on tab type
     */
    private function fetchLazyTabContent($flightId, $tabType,$date,$airport_id)
    {
        // Get flight messages for this specific flight
        $flightMessagesCacheKey = "flight_messages_{$flightId}";
        $flight_messages = Cache::remember($flightMessagesCacheKey, 300, function () use ($flightId) {
            return Messages::where('flight_id', $flightId)
                ->orderBy('created_at', 'desc')
                ->get();
        });

        // Convert to collection if it's an array
        if (is_array($flight_messages)) {
            $flight_messages = collect($flight_messages);
        }

        $flights = [];
        $groupedFlightRosters = [];
        $startDate = null;
        $endDate = null;
        if ($tabType == 'sod') {


            $flight_id = $flightId;
            $date = \Illuminate\Support\Carbon::parse($date)->format('Y-m-d');
            $startDate = Carbon::parse($date . ' 00:00:00');
            $endDate = Carbon::parse($date . ' 11:59:59');

            $firstQuery = DB::table('flights')
                ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
                ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
                ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
                ->where('flights.id', $flight_id)
                ->where('flights.departure_airport_id', $airport_id)
                ->where('airline_sla.airport_id', $airport_id)
                ->where('airline_sla_services.dep_staff_req', '>=', 1)
                ->where('airline_sla_services.status', 'Active')
                ->where('flights.status', '!=', 'Removed')
                ->whereNull('flights.deleted_at');
            $secondQuery = DB::table('flights')
                ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
                ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
                ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
                ->where('flights.id', $flight_id)
                ->where('flights.arrival_airport_id', $airport_id)
                ->where('airline_sla.airport_id', $airport_id)
                ->where('airline_sla_services.arr_staff_req', '>=', 1)
                ->where('airline_sla_services.status', 'Active')
                ->where('flights.status', '!=', 'Removed')
                ->whereNull('flights.deleted_at');
            $thirdQuery = DB::table('flights')
                ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
                ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
                ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
                ->where('flights.id', $flight_id)
                ->where('flights.departure_airport_id', $airport_id)
                ->where('airline_sla.airport_id', $airport_id)
                ->where('airline_sla_services.turn_staff_req', '>=', 1)
                ->where('airline_sla_services.status', 'Active')
                ->where('flights.status', '!=', 'Removed')
                ->whereNull('flights.deleted_at');

            $flights = $firstQuery->unionAll($secondQuery)->unionAll($thirdQuery)->get();

            // if Roster Data exist
            $groupedFlightRosters = RosterService::with(['roster', 'service', 'rosterServiceEmployees'])->get();
        }

        // Filter messages based on tab type
        $filteredMessages = $this->filterMessagesByTabType($flight_messages, $tabType);
        $flight_id = $flightId;
        // Render the specific tab content
        $view = view(
            'partials.modals.lazy_tab_content',
            compact('filteredMessages', 'tabType','flights','groupedFlightRosters','flight_id','startDate','endDate')
        );

        return $view->render();
    }

    /**
     * Filter messages based on tab type
     */
    private function filterMessagesByTabType($flight_messages, $tabType)
    {
        $messageTypeMap = [
            'prl' => 'PRL',
            'pnl' => 'PNL',
            'mvt' => ['MVT', 'MVA', 'DIV'],
            'ldm' => 'LDM',
            'lir' => 'LIR',
            'lds' => 'LDS',
            'notoc' => 'NOTOC',
            'pal_cal' => ['PAL', 'CAL'],
            'cpm' => 'CPM',
            'psm' => 'PSM',
            'ptm' => 'PTM',
            'ucm' => 'UCM',
            'tpm' => 'TPM',
            'crew' => 'CREW',
            'acdm' => 'ACDM',
            'oths' => 'OTHS',
            'sod' => 'SOD'
        ];

        $messageTypes = $messageTypeMap[$tabType] ?? [];

        if (empty($messageTypes)) {
            return collect();
        }

        if (is_array($messageTypes)) {
            return $flight_messages->whereIn('message_type', $messageTypes);
        } else {
            return $flight_messages->where('message_type', $messageTypes);
        }
    }

    //Auto schedule end
}
