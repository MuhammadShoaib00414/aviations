<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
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
            ->withCount('messages')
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
            'airline:id,name',
            'departureAirport:id,iata_code',
            'arrivalAirport:id,iata_code',
            'aircraft:id,name,aircraft_type_id',
            'aircraft.aircraftType:id,icao',
            'trcsData:id,flight_id,name,mobile,remarks,crew,pantry,captain,dow,doi_trc,mtow,rtow,taxi,block,trip,eet,take_off,uplifted,altn,before_arrival,before_departure,after_departure',
            'ckin:id,flight_id,ckin_staff_names,gate_staff_names,gate_spvr_staff_names,spvr_names,desk_no,desk_used,ckin_opened,ckin_closed,gate_opened,gate_closed,bdg_started,bdg_completed,secured_at_ckin,secured_at_gate',
        ])->select(
            'id', 'flight_info', 'aircraft_id', 'aircraft_type_id', 'airline_id',
            'atd','sta','ata','std','departure_airport_id', 'arrival_airport_id', 'capacity_f',
            'capacity_c', 'capacity_j', 'capacity_s', 'capacity_y','capacity_m','gate','pos','pax_a_actual',
            'pax_c_actual','pax_w_actual','pax_y_actual','pax_inf_actual','call_sign','baggage'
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





        $data   =   [
            'flight'            =>  $flight,
            'inbound_flight'    =>  $inbound_pairing_flight,
            'outbound_flight'   => $outbound_pairing_flight,
        ];


        return RESTAPIHelper::response($data, true, 'Flight Details Get Successfully!');



    }

}
