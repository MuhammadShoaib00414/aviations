<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use App\Models\Admin\Messages;
use Carbon\Carbon;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Helpers\RESTAPIHelper;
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
 *                 @OA\Property(
 *                     property="type",
 *                     type="string",
 *                     enum={"all", "arrival", "departure", "cancelled"},
 *                     description="Filter flights by type",
 *                     example="all"
 *                 )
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


    public function allFlights(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'date' => 'required|date',
            'type' => 'sometimes|string|in:all,arrival,departure,cancelled',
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

        $type = $request->input('type', 'all'); // Default to 'all' if not specified

        $query = Flight::with([
            'airline:id,picture', 'departureAirport:id,iata_code', 'arrivalAirport:id,iata_code', 'aircraft:id,name,aircraft_type_id',
            'aircraft.aircraftType:id,icao', 'flightDelays:id,flight_id,delay_type,delay_code,delay_date'
        ])
            ->select([
                'id','flight_info',  'airline_id', 'departure_airport_id', 'arrival_airport_id','flight_datetime',
                'scheduled_departure_time', 'scheduled_arrival_time', 'status','aircraft_type_id',
                  'aircraft_id','std','atd','sta','ata'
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
            });



        // Apply airport handling constraints for all except cancelled flights
        $query->where(function ($query) use ($h_airports) {
            $query->whereIn('departure_airport_id', $h_airports)
                ->orWhereIn('arrival_airport_id', $h_airports);
        });

        // Get base flight collection
        $flights = $query->orderByRaw("
        CASE
            WHEN arrival_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_arrival_time
            WHEN departure_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_departure_time
        END ASC
    ")->get();

        // Filter based on requested type
        $result = [];

        switch ($type) {
            case 'departure':
                $result = $flights->filter(function ($schedule) use ($h_airports) {
                    return in_array($schedule->departure_airport_id, $h_airports);
                })->values();
                break;

            case 'arrival':
                $result = $flights->filter(function ($schedule) use ($h_airports) {
                    return in_array($schedule->arrival_airport_id, $h_airports);
                })->values();
                break;

            case 'cancelled':
                $result = $flights->filter(function ($schedule) {
                    return ($schedule->status == "Cancelled");
                })->values();
                break;

            case 'all':
            default:
                $result = $flights;
                break;
        }

        return RESTAPIHelper::response(['flights' => $result], true, 'Flights Get Successfully!');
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
            'departureAirport:id,iata_code',
            'arrivalAirport:id,iata_code',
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



        if ($flight && $flight->ckin) {
            $flight->ckin->ckin_staff_names = json_decode($flight->ckin->ckin_staff_names ?? '[]');
            $flight->ckin->gate_staff_names = json_decode($flight->ckin->gate_staff_names ?? '[]');
            $flight->ckin->gate_spvr_staff_names = json_decode($flight->ckin->gate_spvr_staff_names ?? '[]');
            $flight->ckin->spvr_names = json_decode($flight->ckin->spvr_names ?? '[]');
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

        ];


        return RESTAPIHelper::response($flight_data, true, 'Flight Details Get Successfully!');



    }

}
