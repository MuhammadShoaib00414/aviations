<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Admin\Airport;
use App\Models\Admin\Messages;
use App\Models\ChatRecipient;
use App\Models\FavoriteFlight;
use App\Models\HRM\Employee;
use App\Models\HRM\RosterService;
use App\Models\HRM\RosterServiceClient;
use App\Models\Admin\AirlineSlaService;
use App\Models\Admin\Airline;
use Carbon\Carbon;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Helpers\RESTAPIHelper;
use Illuminate\Support\Facades\DB;
use Validator;




class FlightCommController extends Controller
{

    // Get Flights in Flight Comm
    /**
 * @OA\Post(
 *     path="/api/v1/flight-comm/all-flights",
 *     operationId="AllFlights",
 *     tags={"Flight Comm"},
 *     summary="All Flights",
 *     description="All Flights",
 *     security={{ "bearerAuth": {} }},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\MediaType(
 *             mediaType="application/x-www-form-urlencoded",
 *             @OA\Schema(
 *                 required={"date"},
 *                 @OA\Property(
 *                     property="date",
 *                     type="string",
 *                     format="date",
 *                     example="2025-05-15"
 *                 ),
 *
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Flights Get Successfully",
 *         @OA\JsonContent()
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Flights Get Successfully",
 *         @OA\JsonContent()
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Unprocessable Entity",
 *         @OA\JsonContent()
 *     ),
 *     @OA\Response(response=400, description="Bad request"),
 *     @OA\Response(response=404, description="Resource Not Found"),
 * )
 */

    public function allFlights(Request $request) {
        $validator = Validator::make($request->all(),[
            'date' => 'required|date',
        ]);

        if($validator->fails()){
            $errors = $validator->errors()->toArray();
            foreach($errors as $error){
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate = Carbon::parse($request->date);
        $startDate = $currentDate->startOfDay();
        $endDate = $currentDate->copy()->endOfDay();


        $flight_id = null;
        $userId = auth()->id();

        // Add to favorite flights (unchanged logic)
        $employeeId = Employee::where('user_id', $userId)->value('id');

        if ($employeeId) {
            $newFavoriteFlights = RosterServiceClient::where('employee_id', $employeeId)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('flights')
                        ->whereColumn('flights.id', 'roster_service_employee.flight_id');
                })
                ->whereNotExists(function ($query) use ($userId) {
                    $query->select(DB::raw(1))
                        ->from('favorite_flights')
                        ->whereColumn('favorite_flights.flight_id', 'roster_service_employee.flight_id')
                        ->where('favorite_flights.user_id', $userId);
                })
                ->distinct('flight_id')
                ->pluck('flight_id');

            if ($newFavoriteFlights->isNotEmpty()) {
                $data = $newFavoriteFlights->map(function ($flightId) use ($userId) {
                    return [
                        'user_id' => $userId,
                        'flight_id' => $flightId,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                })->toArray();

                foreach (array_chunk($data, 100) as $chunk) {
                    FavoriteFlight::insert($chunk);
                }
            }
        }

        $favFlightIds = FavoriteFlight::where('user_id', $userId)->pluck('flight_id')->toArray();

        $query = Flight::select('id', 'flight_info', 'airline_id', 'departure_airport_id',
            'arrival_airport_id', 'scheduled_departure_time', 'scheduled_arrival_time', 'status',
            'aircraft_id','std','atd','sta','ata')
            ->with([
                'airline:id,picture', 'departureAirport:id,iata_code', 'arrivalAirport:id,iata_code', 'aircraft:id,name,aircraft_type_id',
                'aircraft.aircraftType:id,icao', 'flightDelays:id,flight_id,delay_type,delay_code,delay_date'
            ])
            ->withCount([
                'chats',
                'chats as unseen_chats_count' => function ($query) {
                    $query->join('chat_recipients', 'chats.id', '=', 'chat_recipients.chat_id')
                        ->where('chat_recipients.recipient_id', auth()->user()->id ?? 0)
                        ->where('chat_recipients.is_seen', 0);
                }
            ])
            ->whereNotNull(['airline_id', 'arrival_airport_id', 'departure_airport_id'])
            ->where('status', '<>', 'Removed')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            })
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            });

        $flights = $query->orderByRaw("
        CASE
            WHEN arrival_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_arrival_time
            WHEN departure_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_departure_time
        END ASC
    ")->get();


//

        //DEPARTURE FLIGHTS
        $departure_flights = $flights->filter(function ($schedule) use ($h_airports) {
            return in_array($schedule->departure_airport_id, $h_airports);
        });

        $departure_flights = $departure_flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag

            try {
                $std = $item->std ? Carbon::parse($item->std) : null;
                $atd = $item->atd ? Carbon::parse($item->atd) : null;
                $sta = $item->sta ? Carbon::parse($item->sta) : null;
                $ata = $item->ata ? Carbon::parse($item->ata) : null;

                if ($std && $atd) {
                    $depDiff = $atd->diffInMinutes($std, false);
                    $item->departure_delay_minutes = $depDiff;
                    $item->departure_delay_color = $depDiff < 0 ? 'red' : 'green';
                }

                if ($sta && $ata) {
                    $arrDiff = $ata->diffInMinutes($sta, false);
                    $item->arrival_delay_minutes = $arrDiff;
                    $item->arrival_delay_color = $arrDiff < 0 ? 'red' : 'green';
                }
            } catch (\Exception $e) {
                $item->departure_delay_minutes = null;
                $item->arrival_delay_minutes = null;
                $item->departure_delay_color = null;
                $item->arrival_delay_color = null;
            }



            return $item;
        })->filter()->values();
        //DEPARTURE FLIGHTS


        //ARRIVAL FLIGHTS
        $arrival_flights = $flights->filter(function ($schedule) use ($h_airports) {
            return in_array($schedule->arrival_airport_id, $h_airports);
        });

        $arrival_flights = $arrival_flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            $item->is_favorite = in_array($item->id, $favFlightIds);

            try {
                $std = $item->std ? Carbon::parse($item->std) : null;
                $atd = $item->atd ? Carbon::parse($item->atd) : null;
                $sta = $item->sta ? Carbon::parse($item->sta) : null;
                $ata = $item->ata ? Carbon::parse($item->ata) : null;

                if ($std && $atd) {
                    $depDiff = $atd->diffInMinutes($std, false);
                    $item->departure_delay_minutes = $depDiff;
                    $item->departure_delay_color = $depDiff < 0 ? 'red' : 'green';
                }

                if ($sta && $ata) {
                    $arrDiff = $ata->diffInMinutes($sta, false);
                    $item->arrival_delay_minutes = $arrDiff;
                    $item->arrival_delay_color = $arrDiff < 0 ? 'red' : 'green';
                }
            } catch (\Exception $e) {
                $item->departure_delay_minutes = null;
                $item->arrival_delay_minutes = null;
                $item->departure_delay_color = null;
                $item->arrival_delay_color = null;
            }

            return $item;
        })->filter()->values();
        //ARRIVAL FLIGHTS

        //ALL FLIGHTS
        $all_flights = $flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag

            try {
                $std = $item->std ? Carbon::parse($item->std) : null;
                $atd = $item->atd ? Carbon::parse($item->atd) : null;
                $sta = $item->sta ? Carbon::parse($item->sta) : null;
                $ata = $item->ata ? Carbon::parse($item->ata) : null;

                if ($std && $atd) {
                    $depDiff = $atd->diffInMinutes($std, false);
                    $item->departure_delay_minutes = $depDiff;
                    $item->departure_delay_color = $depDiff < 0 ? 'red' : 'green';
                }

                if ($sta && $ata) {
                    $arrDiff = $ata->diffInMinutes($sta, false);
                    $item->arrival_delay_minutes = $arrDiff;
                    $item->arrival_delay_color = $arrDiff < 0 ? 'red' : 'green';
                }
            } catch (\Exception $e) {
                $item->departure_delay_minutes = null;
                $item->arrival_delay_minutes = null;
                $item->departure_delay_color = null;
                $item->arrival_delay_color = null;
            }

            return $item;
        })->filter()->values();

        $cancelled_flights = $flights->filter(function ($item) use ($startDate, $endDate, $h_airports) {
            return $item->status === 'Cancelled' &&
                !$this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate);
        })->map(function ($item) use ($favFlightIds) {
            $item->is_favorite = in_array($item->id, $favFlightIds);

            try {
                $std = $item->std ? Carbon::parse($item->std) : null;
                $atd = $item->atd ? Carbon::parse($item->atd) : null;
                $sta = $item->sta ? Carbon::parse($item->sta) : null;
                $ata = $item->ata ? Carbon::parse($item->ata) : null;

                if ($std && $atd) {
                    $depDiff = $atd->diffInMinutes($std, false);
                    $item->departure_delay_minutes = $depDiff;
                    $item->departure_delay_color = $depDiff < 0 ? 'red' : 'green';
                }

                if ($sta && $ata) {
                    $arrDiff = $ata->diffInMinutes($sta, false);
                    $item->arrival_delay_minutes = $arrDiff;
                    $item->arrival_delay_color = $arrDiff < 0 ? 'red' : 'green';
                }
            } catch (\Exception $e) {
                $item->departure_delay_minutes = null;
                $item->arrival_delay_minutes = null;
                $item->departure_delay_color = null;
                $item->arrival_delay_color = null;
            }

            return $item;
        })->values();

        $my_flights = $flights->filter(function ($item) use ($favFlightIds) {
            return in_array($item->id, $favFlightIds);
        })->map(function ($item) {
            $item->is_favorite = true;
            try {
                $std = $item->std ? Carbon::parse($item->std) : null;
                $atd = $item->atd ? Carbon::parse($item->atd) : null;
                $sta = $item->sta ? Carbon::parse($item->sta) : null;
                $ata = $item->ata ? Carbon::parse($item->ata) : null;

                if ($std && $atd) {
                    $depDiff = $atd->diffInMinutes($std, false);
                    $item->departure_delay_minutes = $depDiff;
                    $item->departure_delay_color = $depDiff < 0 ? 'red' : 'green';
                }

                if ($sta && $ata) {
                    $arrDiff = $ata->diffInMinutes($sta, false);
                    $item->arrival_delay_minutes = $arrDiff;
                    $item->arrival_delay_color = $arrDiff < 0 ? 'red' : 'green';
                }
            } catch (\Exception $e) {
                $item->departure_delay_minutes = null;
                $item->arrival_delay_minutes = null;
                $item->departure_delay_color = null;
                $item->arrival_delay_color = null;
            }


            return $item;
        })->values();

        $data =[
            'departure_flights' => $departure_flights,
            'arrival_flights' => $arrival_flights,
            'all_flights' => $all_flights,
            'cancelled_flights' => $cancelled_flights,
            'my_flights' => $my_flights,

        ];


        return RESTAPIHelper::response($data , true, 'Flights Get Successfully!');


    }


   // Get Flight Details
    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/get-flight-details",
     *     operationId="flightsDetails",
     *     tags={"Flight Comm"},
     *     summary="Flight Details",
     *     description="Flight Details",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *                 required={"flight_id"},
     *                 @OA\Property(
     *                     property="flight_id",
     *                     type="number",
     *                     format="int",
     *                     example="2380"
     *                 ),
     *
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Flight Details Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Flight Details Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Unprocessable Entity",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(response=400, description="Bad request"),
     *     @OA\Response(response=404, description="Resource Not Found"),
     * )
     */


    public function flightDetails(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|integer',
        ]);

        $flight_id = $request->input('flight_id');

        $flight = Flight::with([
            'departureAirport:id,iata_code,icao_code',
            'arrivalAirport:id,iata_code,icao_code',
            'aircraft:id,name,aircraft_type_id',
            'aircraft.aircraftType:id,icao',
            'trcsData:id,flight_id,name,mobile,remarks,crew,pantry,captain,dow,doi_trc,mtow,rtow,taxi,block,trip,eet,take_off,uplifted,altn,before_arrival,before_departure,after_departure',
            'ckin:id,flight_id,ckin_staff_names,gate_staff_names,gate_spvr_staff_names,spvr_names,spvr_remark,desk_no,desk_used,ckin_opened,ckin_closed,gate_opened,gate_closed,bdg_started,bdg_completed,secured_at_ckin,secured_at_gate,baggage_gate_pcs,baggage_gate_wt,baggage_ckin_pcs,baggage_ckin_wt',
            'zone_seating:id,flight_id,oa,ob,oc,od,oe',
            'catering:id,flight_id,std_meal_f,spcl_meal_f,std_meal_c,spcl_meal_c,std_meal_w,spcl_meal_w,std_meal_y,spcl_meal_y,std_meal_inf,spcl_meal_inf',
            'arrData:id,flight_id,lofo,lofo_remarks,start_time,end_time,mhb_ahl,ohd,dpr',
            'messageData'


        ])->select(
            'id', 'flight_info','flight_datetime', 'aircraft_id', 'aircraft_type_id', 'airline_id','atd','sta','ata','std','departure_airport_id',
            'arrival_airport_id', 'capacity_f','capacity_c', 'capacity_j', 'capacity_s','capacity_w', 'capacity_y','capacity_m','gate',
            'pos','pax_a_actual','pax_c_actual','pax_w_actual','pax_y_actual','pax_inf_actual','pax_jmp_actual','pax_adults_actual','pax_m_actual',
            'pax_f_actual','pax_ch_actual','pax_inf_actual','call_sign','baggage','flight_special','flight_booking_status','flight_schedule_info','flight_docs_check',
            'flight_ramp','flight_other','cargo_pcs','cargo','baggage_pcs','baggage','mail_pcs','mail','eic_pcs','eic','transit_pcs','transit','pax_a_booked',
            'pax_c_booked','pax_w_booked','pax_y_booked','pax_inf_booked'

        )->where('id', $flight_id)->first();



        if (!$flight) {
            return RESTAPIHelper::response([], false, 'Flight not found');
        }

        // Get Pic Data
         $pic = Chat::with('user:id,name')->where('flight_id', $flight_id)
                 ->select('flight_id','sender_id','attachment','created_at')
                 ->whereNotNull('attachment')
                 ->orderBy('created_at')->get();

        // Get Inbound and Outbound Pairing Flights

        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();

        $handling_airport = "";
        $inbound_pairing_flight = "";
        $outbound_pairing_flight = "";
        $sequence_flight = \App\Models\Admin\FlightSequences::where('flight_id', $flight_id)->first();
        if (!empty($sequence_flight)) {
            $airline_id = $sequence_flight->airline_id;
            $departure_airport_id = $sequence_flight->departure_airport_id;
            $arrival_airport_id = $sequence_flight->arrival_airport_id;

            if (in_array($departure_airport_id, $h_airports)) {
                $handling_airport = $departure_airport_id;
                $endDateTime = Carbon::create($sequence_flight->scheduled_departure_time);
                $startDateTime = $endDateTime->copy()->subHours(24);

                $inbound_pairing_flight = \App\Models\Admin\FlightSequences::select('id','paired_id',
                    'airline_id','flight_info','scheduled_departure_time','scheduled_arrival_time')
                    ->where('arrival_airport_id', $departure_airport_id)
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
                    ->where(function ($query) use ($sequence_flight) {
                        $query->where('paired_id', $sequence_flight->flight_id)
                            ->orWhere('flight_id', $sequence_flight->paired_id);
                    })
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_arrival_time', 'DESC')
                    ->first();
            } elseif (in_array($arrival_airport_id, $h_airports)) {
                $startDateTime = Carbon::create($sequence_flight->scheduled_arrival_time);
                $endDateTime = $startDateTime->copy()->addHours(24);
                $handling_airport = $arrival_airport_id;

                $outbound_pairing_flight = \App\Models\Admin\FlightSequences::where('arrival_airport_id', $departure_airport_id)
                    ->select('id','paired_id','airline_id','flight_info','scheduled_departure_time','scheduled_arrival_time')
                    ->where('airline_id', $airline_id)
                    ->where(function ($query) use ($startDateTime, $endDateTime) {
                        $query->where('scheduled_arrival_time', '>=', $startDateTime)
                            ->where('scheduled_departure_time', '<=', $endDateTime);
                    })
                    ->where(function ($query) use ($sequence_flight) {
                        $query->where('paired_id', $sequence_flight->flight_id)
                            ->orWhere('flight_id', $sequence_flight->paired_id);
                    })
                    ->whereNotNull('airline_id')
                    ->orderBy('scheduled_departure_time', 'DESC')
                    ->first();
            }
        }

        // End Inbound and Outbound Pairing Flights

        if ($flight && $flight->ckin) {
            $flight->ckin->ckin_staff_names = json_decode($flight->ckin->ckin_staff_names ?? '[]');
            $flight->ckin->gate_staff_names = json_decode($flight->ckin->gate_staff_names ?? '[]');
            $flight->ckin->gate_spvr_staff_names = json_decode($flight->ckin->gate_spvr_staff_names ?? '[]');
            $flight->ckin->spvr_names = json_decode($flight->ckin->spvr_names ?? '[]');
        }

        // Get Data for SOD

           $rosterservices = RosterService::where('flight_id', $flight_id)->first();

            if($rosterservices){
                // if Roster Data exist

                $groupedFlightRosters = RosterService::with([
                    'roster', 'service', 'rosterServiceEmployees'
                ])->where('flight_id', $flight_id)->get()->groupBy('flight_id');

                foreach ($groupedFlightRosters as $flightId => $employeeRosters) {
                    $fli = Flight::where('id', $flightId)->select('id', 'airline_id', 'departure_airport_id',
                        'arrival_airport_id', 'scheduled_departure_time', 'scheduled_arrival_time','sta','std')->first();
                    if (!$flight) continue;

                    $departure_airport = Airport::where('id', $fli->departure_airport_id)
                        ->select('iata_code')->first();
                    $arrival_airport = Airport::find($fli->arrival_airport_id);


                    $servicesData = [];

                    foreach ($employeeRosters as $roster) {
                        $service = AirlineSlaService::where('id',$roster->service_id)->
                        select('arrival_service','dep_report_time','dep_release_time','abbr')->first();
                        $arrivalTime = $service->arrival_service == 1
                            ? Carbon::parse($fli->sta)
                            : Carbon::parse($fli->std);

                        $startTime = $arrivalTime->copy()->subMinutes(intval($service->dep_report_time));
                        $endTime = $service->dep_release_time > 0
                            ? $arrivalTime->copy()->addMinutes(intval($service->dep_release_time))
                            : $arrivalTime;

                        $duration = $startTime->diff($endTime)->format('%H:%I');
                        $employees = RosterServiceClient::where('roster_service_id', $roster->id)
                            ->select('employee_id', 'time_in', 'time_out', 'actual_time_in', 'actual_time_out', 'sla_time_in', 'sla_time_out')
                            ->get();

                        $employeeData = [];
                        foreach ($employees as $emp) {
                            $employee = Employee::where('id', $emp->employee_id)
                                ->select('id', 'first_name', 'last_name')->first();

                            $plannedDuration = Carbon::parse($emp->time_out)->diff(Carbon::parse($emp->time_in))->format('%H:%I');
                            $actualDuration = Carbon::parse($emp->actual_time_out)->diff(Carbon::parse($emp->actual_time_in))->format('%H:%I');

                            $employeeData[] = [
                                'employee_id' => $employee->id,
                                'name' => $employee->first_name . ' ' . $employee->last_name,
                                'airport' => $departure_airport->iata_code ?? 'N/A',
                                'planned_time_in' => optional(Carbon::parse($emp->time_in))->format('j-M-y H:i'),
                                'planned_time_out' => optional(Carbon::parse($emp->time_out))->format('j-M-y H:i'),
                                'actual_time_in' => optional(Carbon::parse($emp->actual_time_in))->format('j-M-y H:i'),
                                'actual_time_out' => optional(Carbon::parse($emp->actual_time_out))->format('j-M-y H:i'),
                                'planned_duration' => $plannedDuration,
                                'actual_duration' => $actualDuration,
                            ];
                        }

                        $servicesData[] = [
                            'service_abbr' => $service->abbr ?? 'N/A',
                            'type' => $service->arrival_service == 1 ? 'ARRIVAL' : 'DEPARTURE',
                            'required_staff' => count($employees),
                            'sla_time_in' => optional(Carbon::parse($employees->first()?->sla_time_in))->format('j-M-y H:i'),
                            'sla_time_out' => optional(Carbon::parse($employees->first()?->sla_time_out))->format('j-M-y H:i'),
                            'duration' => $duration,
                            'employees' => $employeeData
                        ];
                    }


                }
                
            }
            else{

                $date = Carbon::parse($flight->flight_datetime)->format('Y-m-d');
                $startDate    = Carbon::parse($date. ' 00:00:00');
                $endDate      = Carbon::parse($date. ' 11:59:59');
                $airport_id   = $flight->departure_airport_id;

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

                     $slaServices  = $firstQuery->unionAll($secondQuery)->unionAll($thirdQuery)->get();

                     foreach ($slaServices as $sla) {
                        if ($sla->turnaround_service == 1) {
                            $turnPaired = app()->make('App\Services\FilghtSlaService')->getTurnPaired(
                                $flight->flight_info, $startDate, $endDate
                            );

                            if ($turnPaired) {
                                $times = calculate_flight_turnaround_time(
                                    $flight->std, $turnPaired->sta,
                                    $turnPaired->turn_report_type, $turnPaired->turn_release_type,
                                    $flight->turn_report_type, $flight->turn_release_type,
                                    $flight->turn_release_time, $flight->turn_report_time,
                                    $turnPaired->turn_report_time, $turnPaired->turn_release_time
                                );
                            } else {
                                continue;
                            }
                        } else {
                            $times = calculate_flight_time(
                                $flight->std, $flight->sta,
                                $sla->arr_report_type, $sla->arr_release_type,
                                $sla->dep_report_type, $sla->dep_release_type,
                                $sla->dep_release_time, $sla->dep_report_time,
                                $sla->arr_report_time, $sla->arr_release_time,
                                $sla->departure_service, $sla->arrival_service
                            );
                        }

                        $startTime = Carbon::parse($times['startTime']);
                        $endTime = Carbon::parse($times['endTime']);

                        $duration = $startTime->diff($endTime)->format('%H:%I');

                         $servicesData[] = [
                            'flight_id' => $flight->id,
                            'abbr' => $sla->abbr,
                            'sla_type' => $sla->turnaround_service == 1 ? 'turnaround' : 'arrival/departure',
                            'start_time' => $startTime->format('Y-m-d H:i'),
                            'end_time' => $endTime->format('Y-m-d H:i'),
                            'duration' => $duration,
                        ];

                    }
                }

        $mapMessage = function ($msg) {
            return [
                'message'            => $msg->message,
                'source'             => $msg->source,
                'received_datetime'  => $msg->received_datetime,
                'updated_at'         => $msg->updated_at,
            ];
        };


        $flight_data = [
            'flight_info' => [

                // Bisic Info
                'basic_details' => [
                    'id' => $flight->id,
                    'flight_info' => $flight->flight_info,
                    'std' => $flight->std,
                    'atd' => $flight->atd,
                    'sta' => $flight->sta,
                    'ata' => $flight->ata,
                    'date'=> $flight->flight_datetime,
                    'call_sign' => $flight->call_sign,
                    'gate' => $flight->gate,
                    'pos' => $flight->pos,
                    'beggage_belt' => $flight->baggage,
                ],

                // Departure Airport
                'departure_airport' => $flight->departureAirport ? [
                    'id' => $flight->departureAirport->id,
                    'iata_code' => $flight->departureAirport->iata_code,
                ] : null,

                // Arrival Airport
                'arrival_airport' => $flight->arrivalAirport ? [
                    'id' => $flight->arrivalAirport->id,
                    'iata_code' => $flight->arrivalAirport->iata_code,
                ] : null,

                'aircraft' => $flight->aircraft ? [
                    'id' => $flight->aircraft->id,
                    'name' => $flight->aircraft->name,
                    'aircraft_type' => $flight->aircraft->aircraftType ? [
                        'id' => $flight->aircraft->aircraftType->id,
                        'icao' => $flight->aircraft->aircraftType->icao,
                    ] : null
                ] : null,

                'capacity' => [
                    'F' => $flight->capacity_f,
                    'J' => $flight->capacity_j,
                    'C' => $flight->capacity_c,
                    'S' => $flight->capacity_s,
                    'W' => $flight->capacity_w,
                    'Y' => $flight->capacity_y,
                    'M' => $flight->capacity_m,
                ],

                'actual_pax' => [
                    'pax_a_actual' => $flight->pax_a_actual,
                    'pax_c_actual' => $flight->pax_c_actual,
                    'pax_w_actual' => $flight->pax_w_actual,
                    'pax_y_actual' => $flight->pax_y_actual,
                    'pax_inf_actual'=>$flight->pax_inf_actual,
                    'pax_jmp_actual' => $flight->pax_jmp_actual,

                ],

                'inbound_flight'    =>  $inbound_pairing_flight->flight_info ?? '',
                'outbound_flight'   => $outbound_pairing_flight->flight_info ?? '',

            ],

             // Trc Data
            'trc' => $flight->trcsData ? [
                'trc' => $flight->trcsData->name,
                'mobile' => $flight->trcsData->mobile,
                'remarks' => $flight->trcsData->remarks,
                'before_arrival' => $flight->trcsData->before_arrival,
                'before_departure' => $flight->trcsData->before_departure,
                'after_departure' => $flight->trcsData->after_departure,
                'crew' => $flight->trcsData->crew,
                'pantry' => $flight->trcsData->pantry,
                'captain' => $flight->trcsData->captain,
                'dow' => $flight->trcsData->dow,
                'doi' => $flight->trcsData->doi_trc,
                'mtow' => $flight->trcsData->mtow,
                'rtow' => $flight->trcsData->rtow,
                'taxi' => $flight->trcsData->taxi,
                'block' => $flight->trcsData->block,
                'trip' => $flight->trcsData->trip,
                'eet' => $flight->trcsData->eet,
                'take_off' => $flight->trcsData->take_off,
                'uplifted' => $flight->trcsData->uplifted,
                'altn' => $flight->trcsData->altn,


            ] : null,

            //ckin Data
            'ckin' => $flight->ckin ? [
                'ckin_staff_names' => $flight->ckin->ckin_staff_names,
                'gate_staff_names' => $flight->ckin->gate_staff_names,
                'gate_spvr_staff_names' => $flight->ckin->gate_spvr_staff_names,
                'spvr_names' => $flight->ckin->spvr_names,
                'spvr_remark' => $flight->ckin->spvr_remark,
                'desk_no' => $flight->ckin->desk_no,
                'desk_used' => $flight->ckin->desk_used,
                'ckin_opened' => $flight->ckin->ckin_opened,
                'ckin_closed' => $flight->ckin->ckin_closed,
                'gate_opened' => $flight->ckin->gate_opened,
                'gate_closed' => $flight->ckin->gate_closed,
                'bdg_started' => $flight->ckin->bdg_started,
                'bdg_completed' => $flight->ckin->bdg_completed,
                'secured_at_ckin' => $flight->ckin->secured_at_ckin,
                'secured_at_gate' => $flight->ckin->secured_at_gate,
                'special' => $flight->flight_special,
                'booking_status' => $flight->flight_booking_status,
                'schedule_info' => $flight->flight_schedule_info,
                'docs_check' => $flight->flight_docs_check,
                'ramp' => $flight->flight_ramp,
                'other' => $flight->flight_other,
                'booked_pax' => [
                    'pax_a_booked' => $flight->pax_a_booked,
                    'pax_c_booked' => $flight->pax_c_booked,
                    'pax_w_booked' => $flight->pax_w_booked,
                    'pax_y_booked' => $flight->pax_y_booked,
                    'pax_inf_booked'=> $flight->pax_inf_booked,
                ],
                'pax_type' => [
                    'pax_adults_actual' => $flight->pax_adults_actual,
                    'pax_m_actual'   => $flight->pax_m_actual,
                    'pax_f_actual'   => $flight->pax_f_actual,
                    'pax_ch_actual'  => $flight->pax_ch_actual,
                    'pax_inf_actual' => $flight->pax_inf_actual,
                ],
                'seat_area' => $flight->zone_seating ?? null,
                'baggage_gate_pcs' => $flight->ckin->baggage_gate_pcs,
                'baggage_gate_wt' => $flight->ckin->baggage_gate_wt,
                'baggage_ckin_pcs' => $flight->ckin->baggage_ckin_pcs,
                'baggage_ckin_wt' => $flight->ckin->baggage_ckin_wt,
                'cargo' => [
                    'pcs' => $flight->cargo_pcs ?? 0,
                    'wt' => $flight->cargo ?? 0,
                ],
                'baggage' => [
                    'pcs' => $flight->baggage_pcs ?? 0,
                    'wt' => $flight->baggage ?? 0,
                ],
                'mail' => [
                    'pcs' => $flight->mail_pcs ?? 0,
                    'wt' => $flight->mail ?? 0,
                ],
                'eic' => [
                    'pcs' => $flight->eic_pcs ?? 0,
                    'wt' => $flight->eic ?? 0,
                ],
                'transit' => [
                    'pcs' => $flight->transit_pcs ?? 0,
                    'wt' => $flight->transit ?? 0,
                ],
                'catering' => $flight->catering ?? null,


            ] : null,

            // arr data
            'arr' =>   $flight->arr ? [
                'staff' => $flight->arr->staff,
                'remarks' => $flight->arr->remarks,
                'start_time' => $flight->arr->start_time,
                'end_time' => $flight->arr->end_time,
                'mhb' => $flight->arr->mhb_ahl,
                'ohd' => $flight->arr->ohd,
                'dpr' => $flight->arr->dpr,

            ] : null,

            'pic' => $pic,
            'messages' => [
                'mvt_departure' => $flight->messageData
                    ->whereIn('message_type', ['MVT', 'MVA'])
                    ->where('is_arrival', 0)
                    ->map($mapMessage)
                    ->values(),
                'mvt_arrival' => $flight->messageData
                    ->whereIn('message_type', ['MVT', 'MVA'])
                    ->where('is_arrival', 1)
                    ->map($mapMessage)
                    ->values(),
                'ldm_messages' => $flight->messageData
                    ->where('message_type', 'LDM')
                    ->map($mapMessage)
                    ->values(),
                'lir_messages' => $flight->messageData
                    ->where('message_type', 'LIR')
                    ->map($mapMessage)
                    ->values(),
                'lds_messages' => $flight->messageData
                    ->where('message_type', 'LDS')
                    ->map($mapMessage)
                    ->values(),
                'cpm_messages' => $flight->messageData
                    ->where('message_type', 'CPM')
                    ->map($mapMessage)
                    ->values(),
                'psm_messages' => $flight->messageData
                    ->where('message_type', 'PSM')
                    ->map($mapMessage)
                    ->values(),
                'ptm_messages' => $flight->messageData
                    ->where('message_type', 'PTM')
                    ->map($mapMessage)
                    ->values(),
            ],

            'sod' => $servicesData,

        ];


        return RESTAPIHelper::response($flight_data, true, 'Flight Details Get Successfully!');



    }

    public function isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)
    {
        if (in_array($item->departure_airport_id, $h_airports)) {
            $scheduledDepartureTime = Carbon::parse($item->scheduled_departure_time);
            if (!$scheduledDepartureTime->between($startDate, $endDate)) {
                return true;
            }
        }

        if (in_array($item->arrival_airport_id, $h_airports)) {
            $scheduledArrivalTime = Carbon::parse($item->scheduled_arrival_time);
            if (!$scheduledArrivalTime->between($startDate, $endDate)) {
                return true;
            }
        }

        return false;
    }

}


