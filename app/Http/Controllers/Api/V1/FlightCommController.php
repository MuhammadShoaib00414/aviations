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
            'airline:id,picture', 'departureAirport:id,iata_code', 'arrivalAirport:id,iata_code', 'aircraft',
            'aircraft.aircraftType:id,icao', 'flightDelays', 'messages'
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




}
