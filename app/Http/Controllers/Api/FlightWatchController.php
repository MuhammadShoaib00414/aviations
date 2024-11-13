<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FlightWatchModalResource;
use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use App\Models\Admin\Flight;
use App\Models\Admin\IMAPMsgs;
use App\Models\Admin\Messages;
use App\Models\Catering;
use App\Models\FlightSectorLdm;
use App\Models\ZoneSeating;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Admin\FlightDelays;
use App\Models\TRC;
use App\Models\Admin\Airport;
use App\Models\Admin\FlightSequences;
use App\Models\Admin\FlightDayPairing;
use App\Models\Admin\FlightNumber;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use DateTime;
use App\Models\HRM\Roster;
use App\Models\HRM\RosterService;
use App\Models\HRM\RosterServiceClient;

use App\Models\User;

use Illuminate\Support\Facades\Log;

class FlightWatchController extends Controller
{
    public function getFlightMessagesByDate(Request $request)
    {
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $startDate          = Carbon::parse($request->get('start_date'));
        $endDate            = Carbon::parse($request->get('end_date'));
        $airline_id         = $request->get('airline');
        $airport_id         = $request->get('airport');
        $flight_messages    = [];

        $flightSchedules    = Flight::with('departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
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

    public function getTimelineData(Request $request)
    {
        $h_airports             = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate            = Carbon::now();
        $startOfDay             = $currentDate->startOfDay();
        $endOfDay               = $currentDate->copy()->endOfDay();
        $startDate              = Carbon::parse($request->get('start_date', $startOfDay));
        $endDate                = Carbon::parse($request->get('end_date', $endOfDay));
        $airline_id             = $request->get('airline');
        $airport_id             = $request->get('airport');
        $data                   = [];
        $departure_flights_all  = [];
        $arrival_flights_all    = [];
        $flights_all            = [];

        $flightSchedules        = FlightSequences::with('departureAirport', 'arrivalAirport', 'airline', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            });
        if ($airport_id) {
            $flightSchedules    = $flightSchedules->where(function ($query) use ($airport_id) {
                $query->whereIn('departure_airport_id', $airport_id)
                    ->orWhereIn('arrival_airport_id', $airport_id);
            });
        }

        $flightSchedules        = $flightSchedules
            ->orderBy('airline_id', 'ASC')
            ->orderBy('row', 'ASC')
            ->orderBy('column', 'ASC')
            ->get();

        foreach ($flightSchedules as $schedule) {

            $flightDatetime = Carbon::parse($schedule->flight->flight_datetime);
            $departureTime  = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);

            $start_datetime = [
                (string)$departureTime->year,
                $departureTime->month - 1,
                (string)$departureTime->day,
                (string)$departureTime->hour,
                $departureTime->minute,
                0
            ];
            $end_datetime   = [
                (string)$arrivalTime->year,
                $arrivalTime->month - 1,
                (string)$arrivalTime->day,
                (string)$arrivalTime->hour,
                $arrivalTime->minute,
                0
            ];

            $departureAirport       = $schedule->departureAirport?->iata_code;
            $arrivalAirport         = $schedule->arrivalAirport?->iata_code ?? '';
            $flight_info            = $schedule->flight_info;
            $aircraft_regisration   = $schedule->flight->aircraft?->name;
            $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? '(' . $schedule->flight->aircraftType?->icao . ')' : '&nbsp;';
            $departure_class        = '';
            $arrival_class          = '';
            $HAFirstLetter          = '';

            $depBlueBlink           =   "";
            $arrBlueBlink           =   "";
            if ($schedule->departureAirport?->handling_airport === 1) {
                $departure_class    = 'handling_station';
                $HAFirstLetter      = $departureAirport;
                if ($schedule->flight?->update_atd || $schedule->flight?->update_ata) {
                    $depBlueBlink  =   "&nbsp;<div class='custom-spinner' role='status'><span class='visually-hidden'>Loading...</span></div>";
                }
            }
            if ($schedule->arrivalAirport?->handling_airport === 1) {
                $arrival_class      = 'handling_station';
                $HAFirstLetter      = $arrivalAirport;
                if ($schedule->flight?->update_atd || $schedule->flight?->update_ata) {
                    $arrBlueBlink  =   "<div class='custom-spinner' role='status'><span class='visually-hidden'>Loading...</span></div>&nbsp;";
                }
            }

            $temp_airline = substr($flight_info, 0, 2);

            if ($temp_airline === 'EZ') {
                $temp_airline = 'U2';
            }
            if ($temp_airline === 'EJ') {
                $temp_airline = 'EC';
            }

            if (!empty($airline_id)) {
                $airline            = Airline::where('iata', $temp_airline)->whereIn('id', $airline_id)
                    ->where('active', 'Y')->first();
            } else {
                $airline            = Airline::where('iata', $temp_airline)->where('active', 'Y')->first();
            }

            if (empty($airline)) {
                continue;
            }

            $airline_picture        = $airline_name = '';
            if ($airline) {
                $airline_picture    = $airline->picture ?? '';
                $airline_name       = $airline->name ?? '';
            }

            if ($schedule->flight?->created_by_email == 1) {
                $className = 'created_by_email'; //blue
            } elseif ($schedule->flight?->created_by_email == 13) {
                $className = 'edited_by_email'; // brown
            } elseif ($schedule->flight?->created_by_email == 2) {
                $className = 'manually_created'; // orange
            } elseif ($schedule->flight?->created_by_email == 0) {
                $className = 'available'; // black
            } elseif ($schedule->flight?->created_by_email == 3) {
                $className = 'edited'; // purple
            } elseif ($schedule->flight?->created_by_email == 4) {
                $className = 'on_time'; // both on green
            } elseif ($schedule->flight?->created_by_email == 5) {
                $className = 'delayed'; // both delayed red
            } elseif ($schedule->flight?->created_by_email == 6) {
                $className = 'et_delayed'; // both delayed light_brown
            } elseif ($schedule->flight?->created_by_email == 7) {
                $className = 'on_time-delayed'; // green - red
            } elseif ($schedule->flight?->created_by_email == 8) {
                $className = 'on_time-et_delayed'; // green - light_brown
            } elseif ($schedule->flight?->created_by_email == 9) {
                $className = 'delayed-on_time'; // red - green
            } elseif ($schedule->flight?->created_by_email == 10) {
                $className = 'et_delayed-on_time'; // light_brown - green
            } elseif ($schedule->flight?->created_by_email == 11) {
                $className = 'et_delayed-available'; // brown - black
            } elseif ($schedule->flight?->created_by_email == 12) {
                $className = 'available-et_delayed'; // black - brown
            } elseif ($schedule->flight?->created_by_email == 14) {
                $className = 'available-on_time'; // black - green
            } elseif ($schedule->flight?->created_by_email == 15) {
                $className = 'on_time-available'; // green - black
            } elseif ($schedule->flight?->created_by_email == 16) {
                $className = 'et_delayed-on_time';
            } elseif ($schedule->flight?->created_by_email == 17) {
                $className = 'on_time-et_delayed';
            } elseif ($schedule->flight?->created_by_email == 18) {
                $className = 'available-delayed';
            } elseif ($schedule->flight?->created_by_email == 19) {
                $className = 'delayed-available';
            } elseif ($schedule->flight?->created_by_email == 20) {
                $className = 'on_time-edited_by_email';
            } elseif ($schedule->flight?->created_by_email == 21) {
                $className = 'edited_by_email-on_time';
            } elseif ($schedule->flight?->created_by_email == 22) {
                $className = 'delayed-edited_by_email';
            } elseif ($schedule->flight?->created_by_email == 23) {
                $className = 'edited_by_email-delayed';
            } elseif ($schedule->flight?->created_by_email == 24) {
                $className = 'delayed-et_on_time';
            } elseif ($schedule->flight?->created_by_email == 25) {
                $className = 'et_on_time-delayed';
            } elseif ($schedule->flight?->created_by_email == 26) {
                $className = 'diversion';
            } elseif ($schedule->flight?->status == 'Cancelled') {
                $className = 'cancelled'; // light_brown - green
            } else {
                $className = 'created_by_email';
            }

            if ($schedule->flight?->status == 'Cancelled' and $schedule->flight?->cancellation_reason == 'By Crawler') {
                $className = $className . ' cross-background ';
            }

            $sort_order             = $HAFirstLetter . $schedule->row;

            $delayTime              =   "";
            $tooltip_timings_dep    =   '';
            $delay_color            =   "";
            $tooltip_timings_arr    =   '';

            $tooltip_timings        =   "";
            if (in_array($schedule->flight?->departure_airport_id, $h_airports)) {
                if(isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != "--") {
                    $tooltip_timings .= 'STD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->std)['day_time'] . '</span> ';
                }

                if(isset($schedule->flight?->atd) and !empty($schedule->flight?->atd) and $schedule->flight?->atd != "--") {
                    $text_clr_class = "";
                    if (isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != "--") {
                        $stdC = \Carbon\Carbon::createFromTimeString(formatTimestamps($schedule->flight?->std)['time']);
                        $atdC = \Carbon\Carbon::createFromTimeString(formatTimestamps($schedule->flight?->atd)['time']);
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
                    $tooltip_timings .= '| <span class="'.$text_clr_class.'">ATD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->atd)['day_time'] . '</span></span>';
                }elseif(isset($schedule->flight?->etd) and !empty($schedule->flight?->etd) and $schedule->flight?->etd != "--") {
                    $text_clr_class = "text-warning";
                    $tooltip_timings .= '| <span class="'.$text_clr_class.'">ETD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->etd)['day_time'] . '</span></span>';
                }elseif(isset($schedule->flight?->ptd) and !empty($schedule->flight?->ptd) and $schedule->flight?->ptd != "--") {
                    $tooltip_timings .= '| PTD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->ptd)['day_time'] . '</span>';
                } elseif(isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                    $tooltip_timings .= '| STA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->sta)['day_time'] . '</span>';
                }
                // elseif(isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != "--") {
                //     $tooltip_timings .= '| STD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->std)['day_time'] . '</span>';
                // }

                //Delay Code Begin
                $flight_delays_master   = FlightDelays::where('flight_id', '=', $schedule->flight?->id)->get();
                $delays_html            = "";
                if($flight_delays_master->isNotEmpty()) {
                    $delay_code_array = [];
                    if (count($flight_delays_master) > 1) {
                        $flight_delays  =   "";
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
                            $delayTime = "<span> ".$delayTime."</span>";
                        } 
                        $delays_html    .= '<div class="text-danger">'.$flight_delays.$delayTime.'</div>';
                    } else {
                        if (!empty($delayTime)) {
                            $delayTime = "<span> ".$delayTime."</span>";
                        }
                        foreach ($flight_delays_master as $flight_delay) {
                            $delays_html    .= '<div class="text-danger">'.$flight_delay->delay_type.$flight_delay->delay_code.'/'.$flight_delay->delay_date.$delayTime.'</div>';
                        }
                    }

                }
                //Delay Code End
            } elseif (in_array($schedule->flight?->arrival_airport_id, $h_airports)) {
                if(isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                    $tooltip_timings .= 'STA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->sta)['day_time'] . '</span> ';
                }

                if(isset($schedule->flight?->ata) and !empty($schedule->flight?->ata) and $schedule->flight?->ata != "--") {
                    $text_clr_class = "";
                    if (isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                        $staC = \Carbon\Carbon::createFromTimeString(formatTimestamps($schedule->flight?->sta)['time']);
                        $ataC = \Carbon\Carbon::createFromTimeString(formatTimestamps($schedule->flight?->ata)['time']);
                        $delayTime = $staC->diff($ataC)->format('%H:%I');
                      
                        if ($ataC->greaterThan($staC)) {
                            $delay_color = 'text-danger';
                            $text_clr_class =   'text-danger';
                        } else {
                            if ($delayTime != '00:00') {
                                $delay_color = 'text-success';
                                $text_clr_class =   'text-success';
                            } else {
                                $delayTime = '';
                            }
                        }
                    }

                    $tooltip_timings .= '| <span class="'.$text_clr_class.'">ATA <span style="font-size: 10px">' . formatTimestamps($schedule->flight?->ata)['day_time'] . '</span></span>';

                }elseif(isset($schedule->flight?->eta) and !empty($schedule->flight?->eta) and $schedule->flight?->eta != "--") {
                    $text_clr_class = "text-warning";
                    if (isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                        $staC = \Carbon\Carbon::createFromTimeString(formatTimestamps($schedule->flight?->sta)['time']);
                        $etaC = \Carbon\Carbon::createFromTimeString(formatTimestamps($schedule->flight?->eta)['time']);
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

                    $tooltip_timings .= '| <span class="'.$text_clr_class.'">ETA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->eta)['day_time'] . '</span></span>';
                }elseif(isset($schedule->flight?->pta) and !empty($schedule->flight?->pta) and $schedule->flight?->pta != "--") {
                    $tooltip_timings .= '| PTA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->pta)['day_time'] . '</span>';
                } else {
                    $tooltip_timings = "";
                    if(isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != "--") {
                        $tooltip_timings .= 'STD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->std)['day_time'] . '</span> ';
                    }

                    if(isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                        $tooltip_timings .= '| STA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->sta)['day_time'] . '</span>';
                    }
                }
                // elseif(isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                //     $tooltip_timings .= '| STA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->sta)['day_time'] . '</span>';
                // }

                //Delay Code Begin
                $flight_delays_master   = FlightDelays::where('flight_id', '=', $schedule->flight?->id)->get();
                $delays_html            = "";
                if($flight_delays_master->isNotEmpty()) {
                    $delay_code_array = [];
                    if (count($flight_delays_master) > 1) {
                        $flight_delays  =   "";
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
                        $delays_html    .= '<div class="text-danger">'.$flight_delays.$delayTime.'</div>';
                    } else {
                        if (!empty($delayTime)) {
                            $delayTime = "<span> ".$delayTime."</span>";
                        }
                        foreach ($flight_delays_master as $flight_delay) {
                            $delays_html    .= '<div class="text-danger">'.$flight_delay->delay_type.$flight_delay->delay_code.$delayTime.'</div>';
                        }
                    }

                }
                //Delay Code End
            }

            $pax_tooltip    = '';
            $total_value    = 0;
            $total_bags     = 0;
            if (!empty($schedule->flight?->sector_ldm) && $schedule->flight?->sector_ldm != '-') {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $total_value += is_numeric($item->pax_a_actual) ? $item->pax_a_actual : 0;
                    $total_value += is_numeric($item->pax_c_actual) ? $item->pax_c_actual : 0;
                    $total_value += is_numeric($item->pax_w_actual) ? $item->pax_w_actual : 0;
                    $total_value += is_numeric($item->pax_y_actual) ? $item->pax_y_actual : 0;
                    $total_bags += is_numeric($item->baggage_pcs) ? $item->baggage_pcs : 0;
                }
            }
            $total_value += is_numeric($schedule->flight?->pax_a_actual) ? $schedule->flight?->pax_a_actual : 0;
            $total_value += is_numeric($schedule->flight?->pax_c_actual) ? $schedule->flight?->pax_c_actual : 0;
            $total_value += is_numeric($schedule->flight?->pax_w_actual) ? $schedule->flight?->pax_w_actual : 0;
            $total_value += is_numeric($schedule->flight?->pax_y_actual) ? $schedule->flight?->pax_y_actual : 0;
            $total_bags += is_numeric($schedule->flight?->baggage_pcs) ? $schedule->flight?->baggage_pcs : 0;

            $total_value_inf = 0;
            if (!empty($schedule->flight?->sector_ldm) && $schedule->flight?->sector_ldm != '-') {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $total_value_inf += is_numeric($item->pax_inf_actual) ? $item->pax_inf_actual : 0;
                }
            }
            $total_value_inf += is_numeric($schedule->flight?->pax_inf_actual) ? $schedule->flight?->pax_inf_actual : 0;

            if ($schedule->flight?->airline?->flag_mvt_ldm == 1) {
                $pax_tooltip = 'PAX: ' . $schedule->flight?->pax_mvt_total . ' + ' . $schedule->flight?->pax_inf_actual . 'INF';
            } else {
                if ($total_value == 0 and $total_value_inf == 0) {
                } else {
                    $pax_tooltip = 'PAX: ' . $total_value;
                    if ($total_value_inf) {
                        $pax_tooltip .= ' + ' . $total_value_inf . ' INF';
                    } else {
                        $pax_tooltip .= ' + 0 INF';
                    }
                }
            }

            $tooltip_html = '<div class="fs-8 pt-0"><img src="' . asset('storage/airline_img/' . $airline_picture) . '" class="w-60px mt-n1 mb-2" alt="" /><br>
                                <div class="w-150px ms-2">' . $flight_info . ' | ' . ($schedule->flight?->call_sign ?? '-') . '</div>
                                <div class="w-150px ms-2"> ' . $departureAirport . '<img src="' . asset('assets/media/1.png') . '" class="w-20px mx-3" alt="" /> ' . $arrivalAirport . '</div>
                                ' . ($aircraft_regisration ? $aircraft_regisration . " | " : "") . (str_replace(['(', ')'], ['', ''], $aircraft_type_icao)) . '
                                <br>' . $tooltip_timings . '<br>' . $delays_html . '
                                <div class="text-nowrap">' . $pax_tooltip . '<br>' . (!empty($total_bags) ? 'BAGS: ' . $total_bags . ' PCs' : '') . '</div>
                                <!--PCL : 1WCHS | 1VIP | 1UMNR-->
                              </div>';

            $data[] = [
                'start_date'    => $start_datetime,
                'end_date'      => $end_datetime,
                'group'         => "<a data-airline='{$airline_name}' data-num='{$sort_order}' target='_blank' href='".route('admin.airline-list.index', ['id' => $airline->id, 'mode' => 'edit'])."'><img class='fleetwatch-airline-logo' src='" . asset('storage/airline_img/' . $airline_picture) . "' alt='{$airline_name}'/></a>",
                'className'     => $className,
                'content'       => "<div id='flight-{$schedule->flight->id}' class='row fw-flight-item context-menu-one' onclick='openModal({$schedule->flight->id}) ' data-bs-toggle='tooltip' data-bs-html='true' title='" . $tooltip_html . "'>
                                    <div class='col-sm-12 flightStandard'>
                                        <span class='flight_number_box_left {$departure_class}'>$departureAirport$depBlueBlink</span>
                                        <span class='flight_number_box_center'><div class='flight_info_top'>{$flight_info}</div>
                                            <div class='flight_info_bottom'>{$aircraft_regisration}{$aircraft_type_icao}</div>
                                        </span>
                                        <span class='flight_number_box_right {$arrival_class}'>$arrBlueBlink$arrivalAirport</span>
                                    </div>
                                 </div>",
                'std'           => formatTimestamps($schedule->flight?->std),
                'ptd'           => formatTimestamps($schedule->flight?->ptd),
                'etd'           => formatTimestamps($schedule->flight?->etd),
                'atd'           => formatTimestamps($schedule->flight?->atd),
                'etot'          => formatTimestamps($schedule->flight?->etot),
                'sta'           => formatTimestamps($schedule->flight?->sta),
                'pta'           => formatTimestamps($schedule->flight?->pta),
                'eta'           => formatTimestamps($schedule->flight?->eta),
                'ata'           => formatTimestamps($schedule->flight?->ata),
                'abn'           => formatTimestamps($schedule->flight?->abn),
                'tdn'           => formatTimestamps($schedule->flight?->tdn)
            ];
        }

        $jsonData['jsonData']       = $data;
        $jsonData['success']        = true;
        return response()->json($jsonData);

        //Filters for listing flights begin
            $flightSchedules = collect($flightSchedules);
            $flightSchedules = $flightSchedules->filter(function ($schedule) use ($h_airports) {
                return ($schedule->flight->status != "Removed");
            });

            $flightSchedules = $flightSchedules->sortBy(function ($schedule) use ($h_airports) {
                if (in_array($schedule->arrival_airport_id, $h_airports)) {
                    return $schedule->scheduled_arrival_time;
                } elseif (in_array($schedule->departure_airport_id, $h_airports)) {
                    return $schedule->scheduled_departure_time;
                }
                return null;
            });
        //Filters for listing flights end

        //Arrival Begin
            $arrival_flights = $flightSchedules;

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

                $departureAirport       = $schedule->departureAirport?->iata_code;
                $arrivalAirport         = $schedule->arrivalAirport->iata_code ?? '';
                $flight_info            = $schedule->flight_info;
                $aircraft_regisration   = $schedule->flight?->aircraft?->name ?? '';
                if (!empty($aircraft_regisration)) {
                    $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? '(' . $schedule->flight->aircraftType?->icao . ')' : '';
                } else {
                    $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? $schedule->flight->aircraftType?->icao : '';
                }


                $temp_airline = substr($flight_info, 0, 2);

                if ($temp_airline === 'EZ' || $temp_airline === 'EJ')
                    $temp_airline = 'U2';

                if ($airline_id > 0)
                    $airline = Airline::where('iata', $temp_airline)->whereIn('id', $airline_id)->where('active', 'Y')->first();
                else
                    $airline = Airline::where('iata', $temp_airline)->where('active', 'Y')->first();

                if (empty($airline))
                    continue;

                $airline_picture = $airline_name = '';
                if ($airline) {
                    $airline_picture    = $airline->picture ?? '';
                    $airline_name       = $airline->name ?? '';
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

                $arrival_flights_all[] = [
                    'flight_id'         => $schedule->id,
                    'notes'             => '',
                    'logo'              => $airline_picture,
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
                    // 'pax_f'             => $schedule->flight?->pax_f_actual,
                    // 'pax_c'             => $schedule->flight?->pax_c_actual,
                    // 'pax_w'             => $schedule->flight?->pax_w_actual,
                    // 'pax_y'             => $schedule->flight?->pax_y_actual,
                    // 'pax_inf'           => $schedule->flight?->pax_inf_actual,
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
            }
        //Arrival End

        //Departure Begin
            $departure_flights = $flightSchedules;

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

                $departureAirport       = $schedule->departureAirport?->iata_code;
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
                    continue;

                $airline_picture = $airline_name = '';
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

                $departure_flights_all[] = [
                    'flight_id'         => $schedule->id,
                    'notes'             => '',
                    'logo'              => $airline_picture,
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
                    // 'pax_f'             => $schedule->flight?->pax_f_actual,
                    // 'pax_c'             => $schedule->flight?->pax_c_actual,
                    // 'pax_w'             => $schedule->flight?->pax_w_actual,
                    // 'pax_y'             => $schedule->flight?->pax_y_actual,
                    // 'pax_inf'           => $schedule->flight?->pax_inf_actual,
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
            }
        //Departure End

        //All Flights Begin
            $all_flights = $flightSchedules;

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


                $departureAirport       = $schedule->departureAirport?->iata_code;
                $arrivalAirport         = $schedule->arrivalAirport->iata_code ?? '';
                $flight_info            = $schedule->flight_info;
                $aircraft_regisration   = $schedule->flight?->aircraft?->name ?? '';
                if (!empty($aircraft_regisration)) {
                    $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? '(' . $schedule->flight->aircraftType?->icao . ')' : '';
                } else {
                    $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? $schedule->flight->aircraftType?->icao : '';
                }


                $temp_airline = substr($flight_info, 0, 2);

                if ($temp_airline == 'EZ' || $temp_airline == 'EJ')
                    $temp_airline = 'U2';

                if ($airline_id > 0)
                    $airline = Airline::where('iata', $temp_airline)->whereIn('id', $airline_id)->where('active', 'Y')->first();
                else
                    $airline = Airline::where('iata', $temp_airline)->where('active', 'Y')->first();

                if (empty($airline))
                    continue;

                $airline_picture = $airline_name = '';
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

                $flights_all[] = [
                    'flight_id'         => $schedule->id,
                    'notes'             => '',
                    'logo'              => $airline_picture,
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
                    // 'pax_f'             => $schedule->flight?->pax_f_actual,
                    // 'pax_c'             => $schedule->flight?->pax_c_actual,
                    // 'pax_w'             => $schedule->flight?->pax_w_actual,
                    // 'pax_y'             => $schedule->flight?->pax_y_actual,
                    // 'pax_inf'           => $schedule->flight?->pax_inf_actual,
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
            }
        //All Flights End

        $jsonData['jsonData']       = $data;
        $jsonData['flightTables']   = ["DEPARTURE" => $departure_flights_all, "ARRIVAL" => $arrival_flights_all, "ALL" => $flights_all];
        $jsonData['flightsOPS']     = ["DEPARTURE" => "", "ARRIVAL" => "", "ALL" => ""];
        $jsonData['success']        = true;

        return response()->json($jsonData);
    }

    public function getFlights(Request $request)
    {
        $h_airports             = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate            = Carbon::now();
        $startOfDay             = $currentDate->startOfDay();
        $endOfDay               = $currentDate->copy()->endOfDay();
        $startDate              = Carbon::parse($request->get('start_date', $startOfDay));
        $endDate                = Carbon::parse($request->get('end_date', $endOfDay));
        $airline_id             = $request->get('airline');
        $airport_id             = $request->get('airport');
        $data                   = [];
        $departure_flights_all  = [];
        $arrival_flights_all    = [];
        $flights_all            = [];
        
        $flightSchedules        = FlightSequences::with('flight','departureAirport', 'arrivalAirport', 'airline', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            });

        if ($airport_id) {
            $flightSchedules    = $flightSchedules->where(function ($query) use ($airport_id) {
                $query->whereIn('departure_airport_id', $airport_id)
                    ->orWhereIn('arrival_airport_id', $airport_id);
            });
        }

        $flightSchedules        = $flightSchedules
            ->orderBy('airline_id', 'ASC')
            ->orderBy('row', 'ASC')
            ->orderBy('column', 'ASC')
            ->get();

        //Filters for listing flights begin
            $flightSchedules = collect($flightSchedules);
            $flightSchedules = $flightSchedules->filter(function ($schedule) use ($h_airports) {
                return ($schedule->flight->status != "Removed");
            });

            $flightSchedules = $flightSchedules->sortBy(function ($schedule) use ($h_airports) {
                if (in_array($schedule->arrival_airport_id, $h_airports)) {
                    return $schedule->scheduled_arrival_time;
                } elseif (in_array($schedule->departure_airport_id, $h_airports)) {
                    return $schedule->scheduled_departure_time;
                }
                return null;
            });
        //Filters for listing flights end

        //Arrival Begin
            $arrival_flights = $flightSchedules;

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

                $departureAirport       = $schedule->departureAirport?->iata_code;
                $arrivalAirport         = $schedule->arrivalAirport->iata_code ?? '';
                $flight_info            = $schedule->flight_info;
                $aircraft_regisration   = $schedule->flight?->aircraft?->name ?? '';
                if (!empty($aircraft_regisration)) {
                    $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? '(' . $schedule->flight->aircraftType?->icao . ')' : '';
                } else {
                    $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? $schedule->flight->aircraftType?->icao : '';
                }


                $temp_airline = substr($flight_info, 0, 2);

                if ($temp_airline === 'EZ' || $temp_airline === 'EJ')
                    $temp_airline = 'U2';

                if ($airline_id > 0)
                    $airline = Airline::where('iata', $temp_airline)->whereIn('id', $airline_id)->where('active', 'Y')->first();
                else
                    $airline = Airline::where('iata', $temp_airline)->where('active', 'Y')->first();

                if (empty($airline))
                    continue;

                $airline_picture = $airline_name = '';
                if ($airline) {
                    $airline_picture    = $airline->picture ?? '';
                    $airline_name       = $airline->name ?? '';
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

                $arrival_flights_all[] = [
                    'flight_id'         => $schedule->id,
                    'notes'             => '',
                    'logo'              => $airline_picture,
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
                    // 'pax_f'             => $schedule->flight?->pax_f_actual,
                    // 'pax_c'             => $schedule->flight?->pax_c_actual,
                    // 'pax_w'             => $schedule->flight?->pax_w_actual,
                    // 'pax_y'             => $schedule->flight?->pax_y_actual,
                    // 'pax_inf'           => $schedule->flight?->pax_inf_actual,
                    'update_atd'        =>  $schedule->flight?->update_atd,
                    'update_ata'        =>  $schedule->flight?->update_ata,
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
            }
        //Arrival End

        //Departure Begin
            $departure_flights = $flightSchedules;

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

                $departureAirport       = $schedule->departureAirport?->iata_code;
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
                    continue;

                $airline_picture = $airline_name = '';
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

                $departure_flights_all[] = [
                    'flight_id'         => $schedule->id,
                    'notes'             => '',
                    'logo'              => $airline_picture,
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
                    // 'pax_f'             => $schedule->flight?->pax_f_actual,
                    // 'pax_c'             => $schedule->flight?->pax_c_actual,
                    // 'pax_w'             => $schedule->flight?->pax_w_actual,
                    // 'pax_y'             => $schedule->flight?->pax_y_actual,
                    // 'pax_inf'           => $schedule->flight?->pax_inf_actual,
                    'update_atd'        =>  $schedule->flight?->update_atd,
                    'update_ata'        =>  $schedule->flight?->update_ata,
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
            }
        //Departure End

        //All Flights Begin
            $all_flights = $flightSchedules;

            foreach ($all_flights as $schedule) {

                $flightDatetime = Carbon::parse($schedule->flight->flight_datetime);
                $departureTime  = Carbon::parse($schedule->scheduled_departure_time);
                $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);

                // if (!$departureTime->between($startDate, $endDate)) {
                //     continue;
                // }

                // if (!$arrivalTime->between($startDate, $endDate)) {
                //     continue;
                // }


                $departureAirport       = $schedule->departureAirport?->iata_code;
                $arrivalAirport         = $schedule->arrivalAirport->iata_code ?? '';
                $flight_info            = $schedule->flight_info;
                $aircraft_regisration   = $schedule->flight?->aircraft?->name ?? '';
                if (!empty($aircraft_regisration)) {
                    $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? '(' . $schedule->flight->aircraftType?->icao . ')' : '';
                } else {
                    $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? $schedule->flight->aircraftType?->icao : '';
                }


                $temp_airline = substr($flight_info, 0, 2);

                if ($temp_airline == 'EZ' || $temp_airline == 'EJ')
                    $temp_airline = 'U2';

                if ($airline_id > 0)
                    $airline = Airline::where('iata', $temp_airline)->whereIn('id', $airline_id)->where('active', 'Y')->first();
                else
                    $airline = Airline::where('iata', $temp_airline)->where('active', 'Y')->first();

                if (empty($airline))
                    continue;

                $airline_picture = $airline_name = '';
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

                $flights_all[] = [
                    'flight_id'         => $schedule->id,
                    'notes'             => '',
                    'logo'              => $airline_picture,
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
                    // 'pax_f'             => $schedule->flight?->pax_f_actual,
                    // 'pax_c'             => $schedule->flight?->pax_c_actual,
                    // 'pax_w'             => $schedule->flight?->pax_w_actual,
                    // 'pax_y'             => $schedule->flight?->pax_y_actual,
                    // 'pax_inf'           => $schedule->flight?->pax_inf_actual,
                    'update_atd'        =>  $schedule->flight?->update_atd,
                    'update_ata'        =>  $schedule->flight?->update_ata,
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
            }
        //All Flights End

        $jsonData['flightTables']   = ["DEPARTURE" => $departure_flights_all, "ARRIVAL" => $arrival_flights_all, "ALL" => $flights_all];
        $jsonData['success']        = true;

        return response()->json($jsonData);
    }

    public function getFlightMessages(Request $request)
    {

        # pax_inf_actual
        # pax_adults_actual
        # pax_m_actual
        # pax_f_actual
        # pax_ch_actual
        # cmp_total_wt
        # cmp_1_wt
        # cmp_2_wt
        # cmp_3_wt
        # cmp_4_wt
        # cmp_5_wt

        # baggage
        # baggage_pcs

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
        return view('partials.modals.flight_details_popup_data', compact('flight_details', 'flight_messages', 'flight_delays', 'tab'));
    }

    
    public function addNewFormPopup(Request $request)
    {
        $flight     =   Flight::select('airline_id')->where('id', $request->flight_id)->first();

        $airline_id =   !empty($flight) ? $flight->airline_id : '';

        $airlines               = Airline::query()->select('id', 'name', 'icao', 'iata')
            ->where('active', '=', 'Y')
            ->orderBy('name', 'asc')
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
        return view('partials.modals.add_flight_form_popup', compact('airlines', 'airports', 'aircrafts', 'aircraftTypes', 'airline_id', 'flight_numbers'));
    }

    public function addFlightFromPopup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'airline_id_main'        =>  ['required'],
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
            $airline = Airline::where('id', $request->airline_id_main)->first();

            $flight_number_id   =   $request->flight_number_id_main ?? '';
            $flight_number   =   $request->flight_number_main ?? '';
            $arrival_airport_id   =   $request->arrival_airport_id_main ?? '';
            $departure_airport_id   =   $request->departure_airport_id_main ?? '';



            if (!empty($flight_number_id)) {
                $flight_number      =   FlightNumber::where('id', $flight_number_id)->first();
            } elseif (!empty($flight_number) && !empty($arrival_airport_id) && !empty($departure_airport_id)) {
                $parts = preg_split("/[\s-]+/", $flight_number, 2);
                if (count($parts) > 1) {
                    $fn     =   trim($parts[1]);
                } else {
                    $fn     =   $flight_number;
                }

                $flight_info    =   $fn;
                if (!empty($airline)) {
                    if (!empty($airline->iata)) {
                        $flight_info    =   $airline->iata . ' ' . $fn;
                    } elseif (!empty($airline->icao)) {
                        $flight_info    =   $airline->icao . ' ' . $fn;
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
            }

            if (!empty($flight_number)) {
                $date = Carbon::parse($request->flight_datetime_main);
                $flight_day    =   $date->day;
                $flight_datetime = $date->format("Y-m-d");

                $flight = Flight::create([
                    'airline_id'                =>  $airline->id,
                    'master_id'                 =>  $flight_number->id,
                    'flight_info'               =>  $flight_number->flight_info,
                    'flight_day'                =>  $flight_day,
                    'aircraft_type_id'          =>  $request->aircraft_type_id_main ?? NULL,
                    'aircraft_id'               =>  $request->aircraft_id_main ?? NULL,
                    'departure_airport_id'      =>  $flight_number->departure_airport_id,
                    'arrival_airport_id'        =>  $flight_number->arrival_airport_id,
                    'flight_datetime'           =>  $flight_datetime,
                    'scheduled_departure_time'  =>  $request->std_main,
                    'scheduled_arrival_time'    =>  $request->sta_main,
                    'departure_date'            =>  $request->std_main,
                    'arrival_date'              =>  $request->sta_main,
                    'std'                       =>  $request->std_main,
                    'sta'                       =>  $request->sta_main,
                    'create_type'               =>  'Manual',
                    'created_by_email'          =>  2,
                ]);
                if (!empty($flight)) {
                    // FlightSequences::create([
                    //     'flight_id'                     =>  $flight->id,
                    //     'airline_id'                    =>  $flight->airline_id,
                    //     'flight_date'                   =>  $flight_datetime,
                    //     'flight_day'                    =>  $flight->flight_day,
                    //     'flight_info'                   =>  $flight->flight_info,
                    //     'scheduled_departure_time'      =>  $flight->scheduled_departure_time,
                    //     'scheduled_arrival_time'        =>  $flight->scheduled_arrival_time,
                    //     'arrival_airport_id'            =>  $flight->arrival_airport_id,
                    //     'departure_airport_id'          =>  $flight->departure_airport_id,
                    //     'aircraft_type_id'              =>  $flight->aircraft_type_id,
                    //     'aircraft_id'                   =>  $flight->aircraft_id
                    // ]);
                    flightSequenceByFlightNumber($flight_datetime);

                    $reply = 1;
                    $msg = "Flight created successfully.";
                }
            } else {
                $msg = "Flight number not created.";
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

        $flight     =   $flight_q->where('master_id', $master_id)
            ->whereDate('flight_datetime', $flight_datetime)
            ->first();

        if (!empty($flight)) {
            return $flight->flight_info . " is already exist on date: " . $flight_datetime;
        } else {
            return 0;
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
                        $msg = "Flight update successfully.";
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
            if (isset($flight_cancel) && !empty($flight_cancel)) {
                $result = Flight::where('id', $merge_flight_id)->update([
                    'status'                    =>  'Removed',
                ]);
                FlightSequences::where('flight_id', $merge_flight_id)->delete();
                flightSequenceStore($datetime_main);
            }
            $reply = 1;
            $msg = "Merge flight successfully.";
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

            $h_airports             = Airport::where('handling_airport', 1)->pluck('id')->toArray();

            if (in_array($departure_airport_id, $h_airports)) {
                $outbound_flights    =   Flight::with('flightNumber')
                    ->where('id', $flight->id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();
                $outbound_pairing_flight = $flight->id;

                $paired_flight = FlightSequences::select('id', 'flight_id', 'paired_id')
                    ->where('flight_id', $flight->id)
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
                $inbound_flights   =   Flight::with('flightNumber')
                    ->where('arrival_airport_id', $departure_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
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
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();

                $inbound_pairing_flight = $flight->id;

                $paired_flight = FlightSequences::select('id', 'flight_id', 'paired_id')
                    ->where('paired_id', $flight->id)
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

                $outbound_flights   =   Flight::with('flightNumber')
                    ->where('departure_airport_id', $arrival_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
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
            $msg = "Pair flight successfully.";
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
            $msg = "Un-Pair flight successfully.";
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
        
        $airlines               = Airline::query()->select('id', 'name', 'icao', 'iata')
            ->where('active', '=', 'Y')
            ->orderBy('name', 'asc')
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
                    if (IMAPMsgs::where(['message' => $message_body])->whereDate('received_datetime', $my_time->format('Y-m-d'))->count() == 0) {
                        $new_message    = IMAPMsgs::create([
                            'message_type'      => trim($message_type),
                            'message_no'        => $message_id,
                            'message'           => $message_body,
                            'source'            => $message_source,
                            'subject'           => $message_subject,
                            'attachment'        => "",
                            'received_datetime' => $message_received,
                            'created_at'        => Carbon::now('UTC')->toDateTimeString(),
                        ]);
                        /*
                         * ==========================================
                         * Creating Flight Schedule for new Message
                         * ==========================================
                         * */
                        createFlightSchedule($new_message);
                    }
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
                ->whereDate('flight_datetime', $flightDate)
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
        $airline = new Airline;
        $airline->name = $request->input('airline_name');
        $airline->save();
        return response()->json(['message' => 'Airline added successfully'], 200);
        // return response()->json('message', 'Airline added successfully');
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
                    $msg = "Aircraft added successfully.";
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
            return response()->json(['message' => 'Aircraft Type Added successfully'], 200);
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
            return response()->json(['message' => 'Aircraft Regn  Added successfully'], 200);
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
            // session()->flash('success', 'Roster created successfully.');
            // return response()->json(['success' => true]);
            // } catch (\Exception $e) {
            //     \DB::rollBack();
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'An error occurred while creating the roster: ' . $e->getMessage(),
            //     ], 500);
            // }
        }


        return response()->json(['success' => 'Data saved successfully.']);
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
            flightSequenceStore($request->flight_datetime);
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
            $msg        =   "Notes update successfully";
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
                flightSequenceStore($flight->flight_datetime);
            }
            $reply      =   1;
            $msg        =   "Flight cancel successfully";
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
                    flightSequenceStore($flight_datetime);
                }
            }

            $reply      =   1;
            $msg        =   "Flights cancel successfully";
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

            $h_airports             = Airport::where('handling_airport', 1)->pluck('id')->toArray();

            if (in_array($departure_airport_id, $h_airports)) {
                $outbound_flights    =   Flight::with('departureAirport', 'arrivalAirport')
                    ->where('id', $flight->id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();
                $outbound_pairing_flight = $flight->id;

                $paired_flight = FlightSequences::select('id', 'flight_id', 'paired_id')
                    ->where('flight_id', $flight->id)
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
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();

                $inbound_pairing_flight = $flight->id;

                $paired_flight = FlightSequences::select('id', 'flight_id', 'paired_id')
                    ->where('paired_id', $flight->id)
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
                        FlightSequences::where('flight_id', $ib_flight->id)->delete();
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
                        FlightSequences::where('flight_id', $ob_flight->id)->delete();
                    }
                }
                flightSequenceStore($request->flight_datetime);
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
                        FlightSequences::where('flight_id', $ib_flight->id)->delete();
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
                        FlightSequences::where('flight_id', $ob_flight->id)->delete();
                    }
                }
                flightSequenceStore($request->flight_datetime);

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
                    flightSequenceStore($request->flight_datetime);
                }*/
            }
            $reply      =   1;
            $msg        =   "Flight cancel successfully";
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

            $h_airports             = Airport::where('handling_airport', 1)->pluck('id')->toArray();

            if (in_array($departure_airport_id, $h_airports)) {
                $outbound_flights    =   Flight::with('departureAirport', 'arrivalAirport')
                    ->where('id', $flight->id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->where('scheduled_arrival_time', '>=', $startDate)
                            ->where('scheduled_departure_time', '<=', $endDate);
                    })
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();
                $outbound_pairing_flight = $flight->id;

                $paired_flight = FlightSequences::select('id', 'flight_id', 'paired_id')
                    ->where('flight_id', $flight->id)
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
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time')
                    ->get();

                $inbound_pairing_flight = $flight->id;

                $paired_flight = FlightSequences::select('id', 'flight_id', 'paired_id')
                    ->where('paired_id', $flight->id)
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
                if (!empty($inbound_flight_id)) {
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
                flightSequenceStore($request->flight_datetime);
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
                flightSequenceStore($request->flight_datetime);
            }
            $reply      =   1;
            $msg        =   "Flight removed successfully";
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

                flightSequenceStore($flight->flight_datetime);
            }
            $reply      =   1;
            $msg        =   "Flight removed successfully";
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

    public function remove_multiple_flights(Request $request)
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
                        'removal_reason'            =>  $request->removal_reason,
                        'status'                    =>  'Removed',
                        'updated_by_id'             =>  $request->updated_by_id ?? 0,
                    ]);
                    if ($result) {
                        FlightSequences::where('flight_id', $flight->id)->delete();
                    }
                }
            }

            if (isset($flight_datetime_array) && count($flight_datetime_array) > 0) {
                foreach ($flight_datetime_array as $key => $flight_datetime) {
                    flightSequenceStore($flight_datetime);
                }
            }

            $reply      =   1;
            $msg        =   "Flights removed successfully";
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
                    flightSequenceStore($flight_datetime);
                }
            }

            $reply      =   1;
            $msg        =   "Flights restore successfully";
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
            flightSequenceStore($request->flight_datetime);
            $reply      =   1;
            $msg        =   "Flight restore successfully";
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
                $msg = "Flight number added successfully.";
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
        // return response()->json(['message' => 'Flight No Added successfully'], 200);
    }

    public function getAirlineFlights(Request $request)
    {
        $flight_numbers = FlightNumber::where('airline_id', $request->airline_id)->get();
        $response = "<option selected disabled value=''>Select Flight No</option>";
        if (isset($flight_numbers) && count($flight_numbers) > 0) {
            foreach ($flight_numbers as $key => $flight_number) {
                $airport_detail = $flight_number->departureAirport?->iata_code ?? null;
                $airport_detail .= ' - ' . $flight_number->arrivalAirport?->iata_code ?? null;

                $response .= "<option value='" . $flight_number->id . "'>" . $flight_number->flight_info . ' ' . $airport_detail  . "</option>";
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


            $flight = Flight::create([
                'airline_id'                =>  $request->airline_id,
                'flight_number_id'          =>  $request->flight_number,
                'flight_info'               =>  $flight_number->flight_info,
                'flight_day'                =>  $flight_day,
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

            flightSequenceStore($flight_datetime);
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

            return ajax_form_response('DIV created successfully', true, 'DIV created successfully');
        }
        return ajax_form_response('Unable to create the DIV flight', false, 'Unable to create the DIV flight');
    }
}
