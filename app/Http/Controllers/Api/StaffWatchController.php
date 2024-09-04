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

class StaffWatchController extends Controller
{
    public function getTimelineData(Request $request) {

        return file_get_contents(asset('staff_watch.json'));

        $h_airports             = Airport::where('handling_airport',1)->pluck('id')->toArray();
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
        $flightSchedules        = FlightSequences::with('departureAirport', 'arrivalAirport','airline', 'aircraft', 'aircraft.aircraftType:id,icao')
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
                (string)$departureTime->year, $departureTime->month - 1, (string)$departureTime->day,
                (string)$departureTime->hour, $departureTime->minute, 0
            ];
            $end_datetime   = [
                (string)$arrivalTime->year, $arrivalTime->month - 1, (string)$arrivalTime->day,
                (string)$arrivalTime->hour, $arrivalTime->minute, 0
            ];

            $departureAirport       = $schedule->departureAirport?->iata_code;
            $arrivalAirport         = $schedule->arrivalAirport?->iata_code ?? '';
            $flight_info            = $schedule->flight_info;
            $aircraft_regisration   = $schedule->flight->aircraft?->name;
            $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? '(' . $schedule->flight->aircraftType?->icao . ')' : '&nbsp;';
            $departure_class        = '';
            $arrival_class          = '';
            $HAFirstLetter          = '';

            if ($schedule->departureAirport?->handling_airport === 1) {
                $departure_class    = 'handling_station';
                $HAFirstLetter      = $departureAirport;
            }
            if ($schedule->arrivalAirport?->handling_airport === 1) {
                $arrival_class      = 'handling_station';
                $HAFirstLetter      = $arrivalAirport;
            }

            $temp_airline = substr($flight_info, 0, 2);

            if ($temp_airline === 'EZ' ) { $temp_airline = 'U2'; }
            if($temp_airline === 'EJ'){ $temp_airline = 'EC'; }

            if (!empty($airline_id)) {
                $airline            = Airline::where('iata', $temp_airline)->whereIn('id', $airline_id)
                    ->where('active', 'Y')->first();
            } else {
                $airline            = Airline::where('iata', $temp_airline)->where('active', 'Y')->first();
            }

            if (empty($airline)) { continue; }

            $airline_picture        = $airline_name = '';
            if ($airline) {
                $airline_picture    = $airline->picture ?? '';
                $airline_name       = $airline->name ?? '';
            }

            if($schedule->flight?->created_by_email == 1) {
                $className = 'created_by_email'; //blue
            }elseif ($schedule->flight?->created_by_email == 13) {
                $className = 'edited_by_email'; // brown
            }elseif ($schedule->flight?->created_by_email == 2) {
                $className = 'manually_created'; // orange
            }elseif ($schedule->flight?->created_by_email == 0) {
                $className = 'available'; // black
            }elseif ($schedule->flight?->created_by_email == 3) {
                $className = 'edited'; // purple
            }elseif ($schedule->flight?->created_by_email == 4) {
                $className = 'on_time'; // both on green
            }elseif ($schedule->flight?->created_by_email == 5) {
                $className = 'delayed'; // both delayed red
            }elseif ($schedule->flight?->created_by_email == 6) {
                $className = 'et_delayed'; // both delayed light_brown
            }elseif ($schedule->flight?->created_by_email == 7) {
                $className = 'on_time-delayed'; // green - red
            }elseif ($schedule->flight?->created_by_email == 8) {
                $className = 'on_time-et_delayed'; // green - light_brown
            }elseif ($schedule->flight?->created_by_email == 9) {
                $className = 'delayed-on_time'; // red - green
            }elseif ($schedule->flight?->created_by_email == 10) {
                $className = 'et_delayed-on_time'; // light_brown - green
            }elseif ($schedule->flight?->created_by_email == 11) {
                $className = 'et_delayed-available'; // brown - black
            }elseif ($schedule->flight?->created_by_email == 12) {
                $className = 'available-et_delayed'; // black - brown
            }elseif ($schedule->flight?->created_by_email == 14) {
                $className = 'available-on_time'; // black - green
            }elseif ($schedule->flight?->created_by_email == 15) {
                $className = 'on_time-available'; // green - black
            }elseif ($schedule->flight?->created_by_email == 16) {
                $className = 'et_delayed-on_time';
            }elseif ($schedule->flight?->created_by_email == 17) {
                $className = 'on_time-et_delayed';
            }elseif ($schedule->flight?->created_by_email == 18) {
                $className = 'available-delayed';
            }elseif ($schedule->flight?->created_by_email == 19) {
                $className = 'delayed-available';
            }elseif ($schedule->flight?->created_by_email == 20) {
                $className = 'on_time-edited_by_email';
            }elseif ($schedule->flight?->created_by_email == 21) {
                $className = 'edited_by_email-on_time';
            }elseif ($schedule->flight?->created_by_email == 22) {
                $className = 'delayed-edited_by_email';
            }elseif ($schedule->flight?->created_by_email == 23) {
                $className = 'edited_by_email-delayed';
            }elseif ($schedule->flight?->created_by_email == 24) {
                $className = 'delayed-et_on_time';
            }elseif ($schedule->flight?->created_by_email == 25) {
                $className = 'et_on_time-delayed';
            }elseif ($schedule->flight?->created_by_email == 26) {
                $className = 'diversion';
            }elseif ($schedule->flight?->status == 'Cancelled') {
                $className = 'cancelled'; // light_brown - green
            }else {
                $className = 'created_by_email';
            }

            if ($schedule->flight?->status == 'Cancelled' and $schedule->flight?->cancellation_reason == 'By Crawler') {
                $className = $className.' cross-background ';
            }

            $sort_order             = $HAFirstLetter.$schedule->row;
            $flight_delays_master   = FlightDelays::where('flight_id', '=', $schedule->flight?->id)->get();
            $delays_html            = "";
            if($flight_delays_master->isNotEmpty()) {
                foreach ($flight_delays_master as $flight_delay) {
                    $delays_html    .= '<div class="text-danger">'.$flight_delay->delay_type.$flight_delay->delay_code.'/'.$flight_delay->delay_date.'</div>';
                }
            }

            $tooltip_timings_dep = '';
            if(isset($schedule->flight?->atd) and !empty($schedule->flight?->atd) and $schedule->flight?->atd != "--") {
                $tooltip_timings_dep = 'ATD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->atd)['time'] . '</span>';
            }elseif(isset($schedule->flight?->etd) and !empty($schedule->flight?->etd) and $schedule->flight?->etd != "--") {
                $tooltip_timings_dep = 'ETD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->etd)['time'] . '</span>';
            }elseif(isset($schedule->flight?->ptd) and !empty($schedule->flight?->ptd) and $schedule->flight?->ptd != "--") {
                $tooltip_timings_dep = 'PTD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->ptd)['time'] . '</span>';
            }elseif(isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != "--") {
                $tooltip_timings_dep = 'STD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->std)['time'] . '</span>';
            }

            $tooltip_timings_arr = '';
            if(isset($schedule->flight?->ata) and !empty($schedule->flight?->ata) and $schedule->flight?->ata != "--") {
                $tooltip_timings_arr = 'ATA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->ata)['time'] . '</span>';
            }elseif(isset($schedule->flight?->eta) and !empty($schedule->flight?->eta) and $schedule->flight?->eta != "--") {
                $tooltip_timings_arr = 'ETA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->eta)['time'] . '</span>';
            }elseif(isset($schedule->flight?->pta) and !empty($schedule->flight?->pta) and $schedule->flight?->pta != "--") {
                $tooltip_timings_arr = 'PTA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->pta)['time'] . '</span>';
            }elseif(isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                $tooltip_timings_arr = 'STA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->sta)['time'] . '</span>';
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

            if($schedule->flight?->airline?->flag_mvt_ldm == 1) {
                $pax_tooltip = 'PAX: ' . $schedule->flight?->pax_mvt_total . ' + ' . $schedule->flight?->pax_inf_actual . 'INF';
            }else {
                if($total_value == 0 AND $total_value_inf == 0) {
                }else{
                    $pax_tooltip = 'PAX: ' . $total_value;
                    if($total_value_inf) {
                        $pax_tooltip .= ' + ' . $total_value_inf . ' INF';
                    }else{
                        $pax_tooltip .= ' + 0 INF';
                    }
                }
            }

            $tooltip_html = '<div class="fs-8 pt-0"><img src="'.asset('storage/airline_img/' . $airline_picture).'" class="w-60px mt-n1 mb-2" alt="" /><br>
                                <div class="w-150px ms-2">'.$flight_info.' | '.($schedule->flight?->call_sign ?? '-').'</div>
                                <div class="w-150px ms-2"> '.$departureAirport.'<img src="'.asset('assets/media/1.png').'" class="w-20px mx-3" alt="" /> '.$arrivalAirport.'</div>
                                '.($aircraft_regisration ?? "--").' | '.(str_replace(['(',')'],['',''],$aircraft_type_icao)).'
                                <br>
                                <span class="ps-3">'.$tooltip_timings_dep.'</span> | '.$tooltip_timings_arr.'<br>'.$delays_html.'
                                <div class="text-nowrap">'.$pax_tooltip.'<br>'.(!empty($total_bags) ? 'BAGS: '.$total_bags.' PCs' : '').'</div>
                                <!--PCL : 1WCHS | 1VIP | 1UMNR-->
                              </div>';
            $data[] = [
                'start_date'    => $start_datetime,
                'end_date'      => $end_datetime,
                'group'         => "<a data-airline='{$airline_name}' data-num='{$sort_order}' target='_blank' href='#'><img class='fleetwatch-airline-logo' src='" . asset('storage/airline_img/' . $airline_picture) . "' alt='{$airline_name}'/></a>",
                'className'     => $className,
                'content'       => "<div id='flight-{$schedule->flight->id}' class='row fw-flight-item context-menu-one' onclick='openModal({$schedule->flight->id}) ' data-bs-toggle='tooltip' data-bs-html='true' title='".$tooltip_html."'>
                                    <div class='col-sm-12 flightStandard'>
                                        <span class='flight_number_box_left {$departure_class}'>$departureAirport</span>
                                        <span class='flight_number_box_center'>$flight_info<br/><span class='flight_number_box_center_row_2'>{$aircraft_regisration}{$aircraft_type_icao}</span></span>
                                        <span class='flight_number_box_right {$arrival_class}'>$arrivalAirport</span>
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

        //Filters for listing flights begin
        $flightSchedules = collect($flightSchedules);
        $flightSchedules = $flightSchedules->filter(function ($schedule) use ($h_airports) {
            return ($schedule->flight->status != "Removed");
        });

        // $flightSchedules = $flightSchedules->filter(function ($schedule) use ($h_airports) {
        //         if (in_array($schedule->arrival_airport_id, $h_airports)) {
        //             return !empty($schedule->flight->sta) ;
        //         } elseif (in_array($schedule->departure_airport_id, $h_airports)) {
        //             return !empty($schedule->flight->std) ;
        //         }
        //     });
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
                (string)$flightDatetime->year, $flightDatetime->month - 1, (string)$flightDatetime->day,
                (string)$departureTime->hour, $departureTime->minute, $departureTime->second
            ];
            $end_datetime = [
                (string)$flightDatetime->year, $flightDatetime->month - 1, (string)$flightDatetime->day,
                (string)$arrivalTime->hour, $arrivalTime->minute, $arrivalTime->second
            ];

            $departureAirport       = $schedule->departureAirport?->iata_code;
            $arrivalAirport         = $schedule->arrivalAirport->iata_code ?? '';
            $flight_info            = $schedule->flight_info;
            $aircraft_regisration   = $schedule->flight?->aircraft?->name?? '';
            if (!empty($aircraft_regisration)) {
                $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? '(' . $schedule->flight->aircraftType?->icao . ')' : '';
            } else {
                $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ?$schedule->flight->aircraftType?->icao: '';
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

                if (!empty($schedule->flight?->pax_a_booked) && $schedule->flight?->pax_a_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_a_booked) ? $schedule->flight?->pax_a_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'F'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_c_booked) && $schedule->flight?->pax_c_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_c_booked) ? $schedule->flight?->pax_c_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'J'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_c_booked) && $schedule->flight?->pax_c_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_c_booked) ? $schedule->flight?->pax_c_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'C'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_w_booked) && $schedule->flight?->pax_w_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_w_booked) ? $schedule->flight?->pax_w_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'S'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_w_booked) && $schedule->flight?->pax_w_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_w_booked) ? $schedule->flight?->pax_w_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'W'.$booked_pax_total.' ';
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
                if (!empty($this->pax_y_booked) && $this->pax_y_booked != '-' ) {
                    $booked_pax_total += is_numeric($this->pax_y_booked) ? $this->pax_y_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'M'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_y_booked) && $schedule->flight?->pax_y_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_y_booked) ? $schedule->flight?->pax_y_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'Y'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_y_booked) && $schedule->flight?->pax_y_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_y_booked) ? $schedule->flight?->pax_y_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'Y'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_inf_booked) && $schedule->flight?->pax_inf_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_inf_booked)
                        ? $schedule->flight?->pax_inf_booked
                        : 0;;
                }
                if ($booked_pax_total > 0) {
                    // $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_f_total .= '+'.$booked_pax_total.' INF'.' ';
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
                if (!empty($schedule->flight?->pax_a_actual) && $schedule->flight?->pax_a_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_a_actual)
                        ? $schedule->flight?->pax_a_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'F'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_c_actual) && $schedule->flight?->pax_c_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_c_actual)
                        ? $schedule->flight?->pax_c_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'J'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_c_actual) && $schedule->flight?->pax_c_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_c_actual)
                        ? $schedule->flight?->pax_c_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'C'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_w_actual) && $schedule->flight?->pax_w_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_w_actual)
                        ? $schedule->flight?->pax_w_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'S'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_w_actual) && $schedule->flight?->pax_w_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_w_actual)
                        ? $schedule->flight?->pax_w_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'W'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_y_actual) && $schedule->flight?->pax_y_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_y_actual)
                        ? $schedule->flight?->pax_y_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'M'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_y_actual) && $schedule->flight?->pax_y_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_y_actual)
                        ? $schedule->flight?->pax_y_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'Y'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_mvt_total) && $schedule->flight?->pax_mvt_total != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_mvt_total)
                        ? $schedule->flight?->pax_mvt_total
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'Y'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_inf_actual) && $schedule->flight?->pax_inf_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_inf_actual)
                        ? $schedule->flight?->pax_inf_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    // $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_f_total .= '+'.$pax_actual_total.' INF'.' ';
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
                                $flight_delays .= '/'.$delay_date;
                            }
                        }
                    }
                }
            }
            $flight_delays = trim($flight_delays, '/');
            if (!empty($flight_delays)) {
                $flight_delays = "<span class='text-danger'>".$flight_delays."</span>";
            }

            $delayTime = '';
            $delay_color = "";

            $dep_title = "";
            $dep_time = "";
            $dep_color = "lightBlueBtn";

            $std = (isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != '--') ? formatTimestamps($schedule->flight?->std) : '';
            $atd = (isset($schedule->flight?->atd) and !empty($schedule->flight?->atd) and $schedule->flight?->atd != '--') ? formatTimestamps($schedule->flight?->atd) : '';
            $etd = (isset($schedule->flight?->etd) and !empty($schedule->flight?->etd) and $schedule->flight?->etd != '--') ? formatTimestamps($schedule->flight?->etd) : '';

            if((isset($atd) and !empty($atd))){
                $dep_title = "ATD";
                $dep_time   =   $atd['day_time'];
                if (isset($std) and !empty($std)) {
                    $stdC = \Carbon\Carbon::createFromTimeString($std['time']);
                    $atdC = \Carbon\Carbon::createFromTimeString($atd['time']);
                    if ($atdC->greaterThan($stdC)) {
                        $delayTime = $stdC->diff($atdC)->format('%H:%I');
                        $delay_color = "text-danger";

                        $dep_color = "redBtn";
                    } elseif($atdC->lessThan($stdC)){
                        $delay_color = "text-success";
                        $delayTime = $stdC->diff($atdC)->format('%H:%I');

                        $dep_color = "greenBtn";
                    } else {
                        $dep_color = "greenBtn";
                    }
                }
            } elseif (isset($etd) and !empty($etd) ){
                $dep_title  =   'ETD';
                $dep_time   =   $etd['day_time'];
                $dep_color  =   'yellowBtn';
            } elseif ((isset($std) and !empty($std))) {
                $dep_title = 'STD';
                $dep_time = $std['day_time'];
            }

            if (!empty($delayTime)) {
                $delayTime = "<span class='".$delay_color."'>".$delayTime."</span>";
            }
            if (!empty($dep_time)) {
                $dep_time = "<span class='".$dep_color."'>".$dep_title."</span>&nbsp;".$dep_time;
            }


            $arr_title = "";
            $arr_time = "";
            $arr_color = "lightBlueBtn";

            $sta = (isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != '--') ? formatTimestamps($schedule->flight?->sta) : '';
            $ata = (isset($schedule->flight?->ata) and !empty($schedule->flight?->ata) and $schedule->flight?->ata != '--') ? formatTimestamps($schedule->flight?->ata) : '';
            $eta = (isset($schedule->flight?->eta) and !empty($schedule->flight?->eta) and $schedule->flight?->eta != '--') ? formatTimestamps($schedule->flight?->eta) : '';

            if ((isset($ata) && !empty($ata)) ) {
                $arr_title = "ATA";
                $arr_time = $ata['day_time'];

                if (isset($sta) && !empty($sta)) {
                    $staC = \Carbon\Carbon::createFromTimeString($sta['time']);
                    $ataC = \Carbon\Carbon::createFromTimeString($ata['time']);
                    if ($ataC->greaterThan($staC)) {
                        $arr_color = 'redBtn';
                    } elseif($ataC->lessThan($staC)){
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
                $arr_time = "<span class='".$arr_color."'>".$arr_title."</span>&nbsp;".$arr_time;
            }
            //Delays


            $flt_info = "Unknown";
            if (isset($schedule->flight?->ata) && !empty($schedule->flight?->ata) && $schedule->flight?->ata != "--" && formatTimestamps($schedule->flight?->ata) !== "--") {
                $flt_info = "Landed ".formatTimestamps($schedule->flight?->ata)['time'];
            } else if (isset($schedule->flight?->eta) && !empty($schedule->flight?->eta) && $schedule->flight?->eta != "--" && formatTimestamps($schedule->flight?->eta) !== "--") {

                $eta_dt = Carbon::parse($schedule->flight?->eta);
                $etaPlusOneHour = $eta_dt->addHour();

                $currentTime = Carbon::now();

                if ($currentTime->greaterThan($etaPlusOneHour)) {
                    $flt_info = "Unknown";
                } else {
                    $flt_info = "Est. Arrival ".formatTimestamps($schedule->flight?->eta)['time'];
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
                (string)$flightDatetime->year, $flightDatetime->month - 1, (string)$flightDatetime->day,
                (string)$departureTime->hour, $departureTime->minute, $departureTime->second
            ];
            $end_datetime = [
                (string)$flightDatetime->year, $flightDatetime->month - 1, (string)$flightDatetime->day,
                (string)$arrivalTime->hour, $arrivalTime->minute, $arrivalTime->second
            ];

            $departureAirport       = $schedule->departureAirport?->iata_code;
            $arrivalAirport         = $schedule->arrivalAirport->iata_code ?? '';
            $flight_info            = $schedule->flight_info;
            $aircraft_regisration   = $schedule->flight?->aircraft?->name?? '';
            if (!empty($aircraft_regisration)) {
                $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? '(' . $schedule->flight->aircraftType?->icao . ')' : '';
            } else {
                $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ?$schedule->flight->aircraftType?->icao: '';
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

                if (!empty($schedule->flight?->pax_a_booked) && $schedule->flight?->pax_a_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_a_booked) ? $schedule->flight?->pax_a_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'F'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_c_booked) && $schedule->flight?->pax_c_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_c_booked) ? $schedule->flight?->pax_c_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'J'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_c_booked) && $schedule->flight?->pax_c_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_c_booked) ? $schedule->flight?->pax_c_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'C'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_w_booked) && $schedule->flight?->pax_w_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_w_booked) ? $schedule->flight?->pax_w_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'S'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_w_booked) && $schedule->flight?->pax_w_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_w_booked) ? $schedule->flight?->pax_w_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'W'.$booked_pax_total.' ';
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
                if (!empty($this->pax_y_booked) && $this->pax_y_booked != '-' ) {
                    $booked_pax_total += is_numeric($this->pax_y_booked) ? $this->pax_y_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'M'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_y_booked) && $schedule->flight?->pax_y_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_y_booked) ? $schedule->flight?->pax_y_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'Y'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_y_booked) && $schedule->flight?->pax_y_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_y_booked) ? $schedule->flight?->pax_y_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'Y'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_inf_booked) && $schedule->flight?->pax_inf_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_inf_booked)
                        ? $schedule->flight?->pax_inf_booked
                        : 0;;
                }
                if ($booked_pax_total > 0) {
                    // $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_f_total .= '+'.$booked_pax_total.' INF'.' ';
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
                if (!empty($schedule->flight?->pax_a_actual) && $schedule->flight?->pax_a_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_a_actual)
                        ? $schedule->flight?->pax_a_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'F'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_c_actual) && $schedule->flight?->pax_c_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_c_actual)
                        ? $schedule->flight?->pax_c_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'J'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_c_actual) && $schedule->flight?->pax_c_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_c_actual)
                        ? $schedule->flight?->pax_c_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'C'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_w_actual) && $schedule->flight?->pax_w_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_w_actual)
                        ? $schedule->flight?->pax_w_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'S'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_w_actual) && $schedule->flight?->pax_w_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_w_actual)
                        ? $schedule->flight?->pax_w_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'W'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_y_actual) && $schedule->flight?->pax_y_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_y_actual)
                        ? $schedule->flight?->pax_y_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'M'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_y_actual) && $schedule->flight?->pax_y_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_y_actual)
                        ? $schedule->flight?->pax_y_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'Y'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_mvt_total) && $schedule->flight?->pax_mvt_total != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_mvt_total)
                        ? $schedule->flight?->pax_mvt_total
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'Y'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_inf_actual) && $schedule->flight?->pax_inf_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_inf_actual)
                        ? $schedule->flight?->pax_inf_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    // $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_f_total .= '+'.$pax_actual_total.' INF'.' ';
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
                                $flight_delays .= '/'.$delay_date;
                            }
                        }
                    }
                }
            }
            $flight_delays = trim($flight_delays, '/');
            if (!empty($flight_delays)) {
                $flight_delays = "<span class='text-danger'>".$flight_delays."</span>";
            }

            $delayTime = '';
            $delay_color = "";

            $dep_title = "";
            $dep_time = "";
            $dep_color = "lightBlueBtn";

            $std = (isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != '--') ? formatTimestamps($schedule->flight?->std) : '';
            $atd = (isset($schedule->flight?->atd) and !empty($schedule->flight?->atd) and $schedule->flight?->atd != '--') ? formatTimestamps($schedule->flight?->atd) : '';
            $etd = (isset($schedule->flight?->etd) and !empty($schedule->flight?->etd) and $schedule->flight?->etd != '--') ? formatTimestamps($schedule->flight?->etd) : '';

            if((isset($atd) and !empty($atd))){
                $dep_title = "ATD";
                $dep_time   =   $atd['day_time'];
                if (isset($std) and !empty($std)) {
                    $stdC = \Carbon\Carbon::createFromTimeString($std['time']);
                    $atdC = \Carbon\Carbon::createFromTimeString($atd['time']);
                    if ($atdC->greaterThan($stdC)) {
                        $delayTime = $stdC->diff($atdC)->format('%H:%I');
                        $delay_color = "text-danger";

                        $dep_color = "redBtn";
                    } elseif($atdC->lessThan($stdC)){
                        $delay_color = "text-success";
                        $delayTime = $stdC->diff($atdC)->format('%H:%I');

                        $dep_color = "greenBtn";
                    } else {
                        $dep_color = "greenBtn";
                    }
                }
            } elseif (isset($etd) and !empty($etd) ){
                $dep_title  =   'ETD';
                $dep_time   =   $etd['day_time'];
                $dep_color  =   'yellowBtn';
            } elseif ((isset($std) and !empty($std))) {
                $dep_title = 'STD';
                $dep_time = $std['day_time'];
            }

            if (!empty($delayTime)) {
                $delayTime = "<span class='".$delay_color."'>".$delayTime."</span>";
            }
            if (!empty($dep_time)) {
                $dep_time = "<span class='".$dep_color."'>".$dep_title."</span>&nbsp;".$dep_time;
            }


            $arr_title = "";
            $arr_time = "";
            $arr_color = "lightBlueBtn";

            $sta = (isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != '--') ? formatTimestamps($schedule->flight?->sta) : '';
            $ata = (isset($schedule->flight?->ata) and !empty($schedule->flight?->ata) and $schedule->flight?->ata != '--') ? formatTimestamps($schedule->flight?->ata) : '';
            $eta = (isset($schedule->flight?->eta) and !empty($schedule->flight?->eta) and $schedule->flight?->eta != '--') ? formatTimestamps($schedule->flight?->eta) : '';

            if ((isset($ata) && !empty($ata)) ) {
                $arr_title = "ATA";
                $arr_time = $ata['day_time'];

                if (isset($sta) && !empty($sta)) {
                    $staC = \Carbon\Carbon::createFromTimeString($sta['time']);
                    $ataC = \Carbon\Carbon::createFromTimeString($ata['time']);
                    if ($ataC->greaterThan($staC)) {
                        $arr_color = 'redBtn';
                    } elseif($ataC->lessThan($staC)){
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
                $arr_time = "<span class='".$arr_color."'>".$arr_title."</span>&nbsp;".$arr_time;
            }
            //Delays


            $flt_info = "Unknown";
            if (isset($schedule->flight?->ata) && !empty($schedule->flight?->ata) && $schedule->flight?->ata != "--" && formatTimestamps($schedule->flight?->ata) !== "--") {
                $flt_info = "Landed ".formatTimestamps($schedule->flight?->ata)['time'];
            } else if (isset($schedule->flight?->eta) && !empty($schedule->flight?->eta) && $schedule->flight?->eta != "--" && formatTimestamps($schedule->flight?->eta) !== "--") {

                $eta_dt = Carbon::parse($schedule->flight?->eta);
                $etaPlusOneHour = $eta_dt->addHour();

                $currentTime = Carbon::now();

                if ($currentTime->greaterThan($etaPlusOneHour)) {
                    $flt_info = "Unknown";
                } else {
                    $flt_info = "Est. Arrival ".formatTimestamps($schedule->flight?->eta)['time'];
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
            $aircraft_regisration   = $schedule->flight?->aircraft?->name?? '';
            if (!empty($aircraft_regisration)) {
                $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? '(' . $schedule->flight->aircraftType?->icao . ')' : '';
            } else {
                $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ?$schedule->flight->aircraftType?->icao: '';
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

                if (!empty($schedule->flight?->pax_a_booked) && $schedule->flight?->pax_a_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_a_booked) ? $schedule->flight?->pax_a_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'F'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_c_booked) && $schedule->flight?->pax_c_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_c_booked) ? $schedule->flight?->pax_c_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'J'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_c_booked) && $schedule->flight?->pax_c_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_c_booked) ? $schedule->flight?->pax_c_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'C'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_w_booked) && $schedule->flight?->pax_w_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_w_booked) ? $schedule->flight?->pax_w_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'S'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_w_booked) && $schedule->flight?->pax_w_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_w_booked) ? $schedule->flight?->pax_w_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'W'.$booked_pax_total.' ';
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
                if (!empty($this->pax_y_booked) && $this->pax_y_booked != '-' ) {
                    $booked_pax_total += is_numeric($this->pax_y_booked) ? $this->pax_y_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'M'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_y_booked) && $schedule->flight?->pax_y_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_y_booked) ? $schedule->flight?->pax_y_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'Y'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_y_booked) && $schedule->flight?->pax_y_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_y_booked) ? $schedule->flight?->pax_y_booked : 0;
                }

                if ($booked_pax_total > 0) {
                    $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_string .= 'Y'.$booked_pax_total.' ';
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
                if (!empty($schedule->flight?->pax_inf_booked) && $schedule->flight?->pax_inf_booked != '-' ) {
                    $booked_pax_total += is_numeric($schedule->flight?->pax_inf_booked)
                        ? $schedule->flight?->pax_inf_booked
                        : 0;;
                }
                if ($booked_pax_total > 0) {
                    // $booked_pax_f_total += $booked_pax_total;
                    $booked_pax_f_total .= '+'.$booked_pax_total.' INF'.' ';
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
                if (!empty($schedule->flight?->pax_a_actual) && $schedule->flight?->pax_a_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_a_actual)
                        ? $schedule->flight?->pax_a_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'F'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_c_actual) && $schedule->flight?->pax_c_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_c_actual)
                        ? $schedule->flight?->pax_c_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'J'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_c_actual) && $schedule->flight?->pax_c_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_c_actual)
                        ? $schedule->flight?->pax_c_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'C'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_w_actual) && $schedule->flight?->pax_w_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_w_actual)
                        ? $schedule->flight?->pax_w_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'S'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_w_actual) && $schedule->flight?->pax_w_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_w_actual)
                        ? $schedule->flight?->pax_w_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'W'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_y_actual) && $schedule->flight?->pax_y_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_y_actual)
                        ? $schedule->flight?->pax_y_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'M'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_y_actual) && $schedule->flight?->pax_y_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_y_actual)
                        ? $schedule->flight?->pax_y_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'Y'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_mvt_total) && $schedule->flight?->pax_mvt_total != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_mvt_total)
                        ? $schedule->flight?->pax_mvt_total
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_string .= 'Y'.$pax_actual_total.' ';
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
                if (!empty($schedule->flight?->pax_inf_actual) && $schedule->flight?->pax_inf_actual != '-' ) {
                    $pax_actual_total += is_numeric($schedule->flight?->pax_inf_actual)
                        ? $schedule->flight?->pax_inf_actual
                        : 0;
                }
                if ($pax_actual_total > 0) {
                    // $actual_pax_f_total += $pax_actual_total;
                    $actual_pax_f_total .= '+'.$pax_actual_total.' INF'.' ';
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
                                $flight_delays .= '/'.$delay_date;
                            }
                        }
                    }
                }
            }
            $flight_delays = trim($flight_delays, '/');
            if (!empty($flight_delays)) {
                $flight_delays = "<span class='text-danger'>".$flight_delays."</span>";
            }

            $delayTime = '';
            $delay_color = "";

            $dep_title = "";
            $dep_time = "";
            $dep_color = "lightBlueBtn";

            $std = (isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != '--') ? formatTimestamps($schedule->flight?->std) : '';
            $atd = (isset($schedule->flight?->atd) and !empty($schedule->flight?->atd) and $schedule->flight?->atd != '--') ? formatTimestamps($schedule->flight?->atd) : '';
            $etd = (isset($schedule->flight?->etd) and !empty($schedule->flight?->etd) and $schedule->flight?->etd != '--') ? formatTimestamps($schedule->flight?->etd) : '';

            if((isset($atd) and !empty($atd))){
                $dep_title = "ATD";
                $dep_time   =   $atd['day_time'];
                if (isset($std) and !empty($std)) {
                    $stdC = \Carbon\Carbon::createFromTimeString($std['time']);
                    $atdC = \Carbon\Carbon::createFromTimeString($atd['time']);
                    if ($atdC->greaterThan($stdC)) {
                        $delayTime = $stdC->diff($atdC)->format('%H:%I');
                        $delay_color = "text-danger";

                        $dep_color = "redBtn";
                    } elseif($atdC->lessThan($stdC)){
                        $delay_color = "text-success";
                        $delayTime = $stdC->diff($atdC)->format('%H:%I');

                        $dep_color = "greenBtn";
                    } else {
                        $dep_color = "greenBtn";
                    }
                }
            } elseif (isset($etd) and !empty($etd) ){
                $dep_title  =   'ETD';
                $dep_time   =   $etd['day_time'];
                $dep_color  =   'yellowBtn';
            } elseif ((isset($std) and !empty($std))) {
                $dep_title = 'STD';
                $dep_time = $std['day_time'];
            }

            if (!empty($delayTime)) {
                $delayTime = "<span class='".$delay_color."'>".$delayTime."</span>";
            }
            if (!empty($dep_time)) {
                $dep_time = "<span class='".$dep_color."'>".$dep_title."</span>&nbsp;".$dep_time;
            }


            $arr_title = "";
            $arr_time = "";
            $arr_color = "lightBlueBtn";

            $sta = (isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != '--') ? formatTimestamps($schedule->flight?->sta) : '';
            $ata = (isset($schedule->flight?->ata) and !empty($schedule->flight?->ata) and $schedule->flight?->ata != '--') ? formatTimestamps($schedule->flight?->ata) : '';
            $eta = (isset($schedule->flight?->eta) and !empty($schedule->flight?->eta) and $schedule->flight?->eta != '--') ? formatTimestamps($schedule->flight?->eta) : '';

            if ((isset($ata) && !empty($ata)) ) {
                $arr_title = "ATA";
                $arr_time = $ata['day_time'];

                if (isset($sta) && !empty($sta)) {
                    $staC = \Carbon\Carbon::createFromTimeString($sta['time']);
                    $ataC = \Carbon\Carbon::createFromTimeString($ata['time']);
                    if ($ataC->greaterThan($staC)) {
                        $arr_color = 'redBtn';
                    } elseif($ataC->lessThan($staC)){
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
                $arr_time = "<span class='".$arr_color."'>".$arr_title."</span>&nbsp;".$arr_time;
            }
            //Delays


            $flt_info = "Unknown";
            if (isset($schedule->flight?->ata) && !empty($schedule->flight?->ata) && $schedule->flight?->ata != "--" && formatTimestamps($schedule->flight?->ata) !== "--") {
                $flt_info = "Landed ".formatTimestamps($schedule->flight?->ata)['time'];
            } else if (isset($schedule->flight?->eta) && !empty($schedule->flight?->eta) && $schedule->flight?->eta != "--" && formatTimestamps($schedule->flight?->eta) !== "--") {

                $eta_dt = Carbon::parse($schedule->flight?->eta);
                $etaPlusOneHour = $eta_dt->addHour();

                $currentTime = Carbon::now();

                if ($currentTime->greaterThan($etaPlusOneHour)) {
                    $flt_info = "Unknown";
                } else {
                    $flt_info = "Est. Arrival ".formatTimestamps($schedule->flight?->eta)['time'];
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
}
