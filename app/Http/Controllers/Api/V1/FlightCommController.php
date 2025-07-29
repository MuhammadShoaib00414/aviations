<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\AirlinePtsField;
use App\Models\Admin\AirlineSSRSetting;
use App\Models\Admin\FlightNumber;
use App\Models\Arr;
use App\Models\HRM\Roster;
use App\Models\User;
use App\Services\FlightChatNotifier;
use Auth;
use App\Models\Chat;
use App\Models\Admin\Airport;

use App\Models\FavoriteFlight;
use App\Models\HRM\Employee;
use App\Models\HRM\RosterService;
use App\Models\HRM\RosterServiceClient;
use App\Models\Admin\AirlineSlaService;
use App\Models\Admin\Airline;
use Carbon\Carbon;
use App\Models\Admin\Flight;
use App\Models\Admin\AirlineFhrField;
use Illuminate\Http\Request;
use App\Helpers\RESTAPIHelper;
use Illuminate\Support\Facades\DB;
use App\Models\CKIN;
use App\Models\ZoneSeating;
use App\Models\Catering;
use App\Models\ChatRecipient;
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

    public function allFlights(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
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
            'aircraft_id','aircraft_type_id', 'std', 'atd', 'sta', 'ata','eta','etd')
            ->with([
                'airline:id,picture,mobile_logo', 'departureAirport:id,iata_code', 'arrivalAirport:id,iata_code', 'aircraft:id,name,aircraft_type_id',
                'aircraftType:id,icao', 'flightDelays:id,flight_id,delay_type,delay_code,delay_date'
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
                $etd = $item->etd ? Carbon::parse($item->etd) : null;
                $sta = $item->sta ? Carbon::parse($item->sta) : null;



                if ($std) {
                    $item->std_title = 'STD';
                    $item->std_day_time = $std->format('d-M H:i');
                    $item->std_time = $std->format('H:i');
                }

                if ($atd) {
                    $item->departure_title = 'ATD';
                    $item->departure_day_time = $atd->format('d-M H:i');
                    $item->departure_time = $atd->format('H:i');

                    if ($std) {
                        $diff = $atd->diff($std)->format('%H:%I');
                        $item->departure_delay = $diff;

                        if ($atd->greaterThan($std)) {
                            $item->departure_delay_title = 'DL';
                            $item->departure_delay_color = 'text-danger';
                            $item->departure_color = 'redBtn';
                        } elseif ($diff != '00:00') {
                            $item->departure_delay_title = 'ED';
                            $item->departure_delay_color = 'text-success';
                            $item->departure_color = 'greenBtn';
                        } else {
                            $item->departure_color = 'greenBtn';
                        }
                    }

                } elseif ($etd) {

                    $item->departure_title = 'ETD';
                    $item->departure_day_time = $etd->format('d-M H:i');
                    $item->departure_time = $etd->format('H:i');
                    $item->departure_color = 'yellowBtn';

                    if ($std) {
                        $diff = $etd->diff($std)->format('%H:%I');
                        $item->departure_delay = $diff;

                        if ($etd->greaterThan($std)) {
                            $item->departure_delay_title = 'DL';
                            $item->departure_delay_color = 'text-danger';
                        } elseif ($diff != '00:00') {
                            $item->departure_delay_title = 'ED';
                            $item->departure_delay_color = 'text-success';
                        }
                    }
                }


            } catch (\Exception $e) {
                $item->departure_delay = null;
                $item->departure_delay_title = null;
                $item->departure_delay_color = null;
                $item->departure_color = null;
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
                $eta = $item->eta ? Carbon::parse($item->eta) : null;

                // === RETURN STA if exists ===
                if ($sta) {
                    $item->sta_title = 'STA';
                    $item->sta_day_time = $sta->format('d-M H:i');
                    $item->sta_time = $sta->format('H:i');
                }

                // === Return ATA if exists ===
                if ($ata) {
                    $item->arrival_title = 'ATA';
                    $item->arrival_time = $ata->format('H:i');
                    $item->arrival_day_time = $ata->format('d-M H:i');

                    if ($sta) {
                        $diff = $ata->diff($sta)->format('%H:%I');
                        $item->arrival_delay = $diff;

                        if ($ata->greaterThan($sta)) {
                            $item->arrival_delay_title = 'LIB';
                            $item->arrival_delay_color = 'text-danger';
                            $item->arrival_color = 'redBtn';
                        } elseif ($diff != '00:00') {
                            $item->arrival_delay_title = 'EIB';
                            $item->arrival_delay_color = 'text-success';
                            $item->arrival_color = 'greenBtn';
                        } else {
                            $item->arrival_delay_title = '';
                            $item->arrival_delay_color = '';
                            $item->arrival_color = 'greenBtn';
                        }
                    }
                } elseif ($eta) {

                    $item->arrival_title = 'ETA';
                    $item->arrival_time = $eta->format('H:i');
                    $item->arrival_day_time = $eta->format('d-M H:i');

                    if ($sta) {
                        $diff = $eta->diff($sta)->format('%H:%I');
                        $item->arrival_delay = $diff;

                        if ($eta->greaterThan($sta)) {
                            $item->arrival_delay_title = 'LIB';
                            $item->arrival_delay_color = 'text-danger';
                        } elseif ($diff != '00:00') {
                            $item->arrival_delay_title = 'EIB';
                            $item->arrival_delay_color = 'text-success';
                        } else {
                            $item->arrival_delay_title = '';
                            $item->arrival_delay_color = '';
                        }
                    }

                    $item->arrival_color = 'yellowBtn';
                }

            } catch (\Exception $e) {
                // fallback on exception
                $item->arrival_delay = null;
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
                $etd = $item->etd ? Carbon::parse($item->etd) : null;

                $sta = $item->sta ? Carbon::parse($item->sta) : null;
                $ata = $item->ata ? Carbon::parse($item->ata) : null;
                $eta = $item->eta ? Carbon::parse($item->eta) : null;

                // STD Label
                if ($std) {
                    $item->std_title = 'STD';
                    $item->std_time = $std->format('H:i');
                    $item->std_day_time = $std->format('d-M H:i');
                }

                // ATD or ETD logic
                if ($atd) {
                    $item->departure_title = 'ATD';
                    $item->departure_time = $atd->format('H:i');
                    $item->departure_day_time = $atd->format('d-M H:i');
                    $diff = $std ? $atd->diff($std)->format('%H:%I') : '';
                    $item->departure_delay = $diff;

                    if ($std) {
                        if ($atd->greaterThan($std)) {
                            $item->departure_delay_title = 'DL';
                            $item->departure_delay_color = 'text-danger';
                            $item->departure_color = 'redBtn';
                        } elseif ($diff != '00:00') {
                            $item->departure_delay_title = 'ED';
                            $item->departure_delay_color = 'text-success';
                            $item->departure_color = 'greenBtn';
                        } else {
                            $item->departure_color = 'greenBtn';
                        }
                    }

                } elseif ($etd) {
                    $item->departure_title = 'ETD';
                    $item->departure_time = $etd->format('H:i');
                    $item->departure_day_time = $etd->format('d-M H:i');
                    $item->departure_color = 'yellowBtn';

                    if ($std) {
                        $diff = $etd->diff($std)->format('%H:%I');
                        $item->departure_delay = $diff;
                        if ($etd->greaterThan($std)) {
                            $item->departure_delay_title = 'DL';
                            $item->departure_delay_color = 'text-danger';
                        } elseif ($diff != '00:00') {
                            $item->departure_delay_title = 'ED';
                            $item->departure_delay_color = 'text-success';
                        }
                    }
                }

                // STA Label
                if ($sta) {
                    $item->sta_title = 'STA';
                    $item->sta_time = $sta->format('H:i');
                    $item->sta_day_time = $sta->format('d-M H:i');
                }

                // ATA or ETA logic
                if ($ata) {
                    $item->arrival_title = 'ATA';
                    $item->arrival_time = $ata->format('H:i');
                    $item->arrival_day_time = $ata->format('d-M H:i');
                    $diff = $sta ? $ata->diff($sta)->format('%H:%I') : '';
                    $item->arrival_delay = $diff;

                    if ($sta) {
                        if ($ata->greaterThan($sta)) {
                            $item->arrival_delay_title = 'LIB';
                            $item->arrival_delay_color = 'text-danger';
                            $item->arrival_color = 'redBtn';
                        } elseif ($diff != '00:00') {
                            $item->arrival_delay_title = 'EIB';
                            $item->arrival_delay_color = 'text-success';
                            $item->arrival_color = 'greenBtn';
                        } else {
                            $item->arrival_color = 'greenBtn';
                        }
                    }

                } elseif ($eta) {
                    $item->arrival_title = 'ETA';
                    $item->arrival_time = $eta->format('H:i');
                    $item->arrival_day_time = $eta->format('d-M H:i');
                    $item->arrival_color = 'yellowBtn';

                    if ($sta) {
                        $diff = $eta->diff($sta)->format('%H:%I');
                        $item->arrival_delay = $diff;
                        if ($eta->greaterThan($sta)) {
                            $item->arrival_delay_title = 'LIB';
                            $item->arrival_delay_color = 'text-danger';
                        } elseif ($diff != '00:00') {
                            $item->arrival_delay_title = 'EIB';
                            $item->arrival_delay_color = 'text-success';
                        }
                    }
                }

            } catch (\Exception $e) {
                $item->departure_delay = null;
                $item->arrival_delay = null;
                $item->departure_delay_title = null;
                $item->arrival_delay_title = null;
                $item->departure_color = null;
                $item->arrival_color = null;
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
                $etd = $item->etd ? Carbon::parse($item->etd) : null;

                $sta = $item->sta ? Carbon::parse($item->sta) : null;
                $ata = $item->ata ? Carbon::parse($item->ata) : null;
                $eta = $item->eta ? Carbon::parse($item->eta) : null;

                // STD Label
                if ($std) {
                    $item->std_title = 'STD';
                    $item->std_time = $std->format('H:i');
                    $item->std_day_time = $std->format('d-M H:i');
                }

                // ATD or ETD logic
                if ($atd) {
                    $item->departure_title = 'ATD';
                    $item->departure_time = $atd->format('H:i');
                    $item->departure_day_time = $atd->format('d-M H:i');
                    $diff = $std ? $atd->diff($std)->format('%H:%I') : '';
                    $item->departure_delay = $diff;

                    if ($std) {
                        if ($atd->greaterThan($std)) {
                            $item->departure_delay_title = 'DL';
                            $item->departure_delay_color = 'text-danger';
                            $item->departure_color = 'redBtn';
                        } elseif ($diff != '00:00') {
                            $item->departure_delay_title = 'ED';
                            $item->departure_delay_color = 'text-success';
                            $item->departure_color = 'greenBtn';
                        } else {
                            $item->departure_color = 'greenBtn';
                        }
                    }

                } elseif ($etd) {
                    $item->departure_title = 'ETD';
                    $item->departure_time = $etd->format('H:i');
                    $item->departure_day_time = $etd->format('d-M H:i');
                    $item->departure_color = 'yellowBtn';

                    if ($std) {
                        $diff = $etd->diff($std)->format('%H:%I');
                        $item->departure_delay = $diff;
                        if ($etd->greaterThan($std)) {
                            $item->departure_delay_title = 'DL';
                            $item->departure_delay_color = 'text-danger';
                        } elseif ($diff != '00:00') {
                            $item->departure_delay_title = 'ED';
                            $item->departure_delay_color = 'text-success';
                        }
                    }
                }

                // STA Label
                if ($sta) {
                    $item->sta_title = 'STA';
                    $item->sta_time = $sta->format('H:i');
                    $item->sta_day_time = $sta->format('d-M H:i');
                }

                // ATA or ETA logic
                if ($ata) {
                    $item->arrival_title = 'ATA';
                    $item->arrival_time = $ata->format('H:i');
                    $item->arrival_day_time = $ata->format('d-M H:i');
                    $diff = $sta ? $ata->diff($sta)->format('%H:%I') : '';
                    $item->arrival_delay = $diff;

                    if ($sta) {
                        if ($ata->greaterThan($sta)) {
                            $item->arrival_delay_title = 'LIB';
                            $item->arrival_delay_color = 'text-danger';
                            $item->arrival_color = 'redBtn';
                        } elseif ($diff != '00:00') {
                            $item->arrival_delay_title = 'EIB';
                            $item->arrival_delay_color = 'text-success';
                            $item->arrival_color = 'greenBtn';
                        } else {
                            $item->arrival_color = 'greenBtn';
                        }
                    }

                } elseif ($eta) {
                    $item->arrival_title = 'ETA';
                    $item->arrival_time = $eta->format('H:i');
                    $item->arrival_day_time = $eta->format('d-M H:i');
                    $item->arrival_color = 'yellowBtn';

                    if ($sta) {
                        $diff = $eta->diff($sta)->format('%H:%I');
                        $item->arrival_delay = $diff;
                        if ($eta->greaterThan($sta)) {
                            $item->arrival_delay_title = 'LIB';
                            $item->arrival_delay_color = 'text-danger';
                        } elseif ($diff != '00:00') {
                            $item->arrival_delay_title = 'EIB';
                            $item->arrival_delay_color = 'text-success';
                        }
                    }
                }

            } catch (\Exception $e) {
                $item->departure_delay = null;
                $item->arrival_delay = null;
                $item->departure_delay_title = null;
                $item->arrival_delay_title = null;
                $item->departure_color = null;
                $item->arrival_color = null;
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
                $etd = $item->etd ? Carbon::parse($item->etd) : null;

                $sta = $item->sta ? Carbon::parse($item->sta) : null;
                $ata = $item->ata ? Carbon::parse($item->ata) : null;
                $eta = $item->eta ? Carbon::parse($item->eta) : null;

                // STD Label
                if ($std) {
                    $item->std_title = 'STD';
                    $item->std_time = $std->format('H:i');
                    $item->std_day_time = $std->format('d-M H:i');
                }

                // ATD or ETD logic
                if ($atd) {
                    $item->departure_title = 'ATD';
                    $item->departure_time = $atd->format('H:i');
                    $item->departure_day_time = $atd->format('d-M H:i');
                    $diff = $std ? $atd->diff($std)->format('%H:%I') : '';
                    $item->departure_delay = $diff;

                    if ($std) {
                        if ($atd->greaterThan($std)) {
                            $item->departure_delay_title = 'DL';
                            $item->departure_delay_color = 'text-danger';
                            $item->departure_color = 'redBtn';
                        } elseif ($diff != '00:00') {
                            $item->departure_delay_title = 'ED';
                            $item->departure_delay_color = 'text-success';
                            $item->departure_color = 'greenBtn';
                        } else {
                            $item->departure_color = 'greenBtn';
                        }
                    }

                } elseif ($etd) {
                    $item->departure_title = 'ETD';
                    $item->departure_time = $etd->format('H:i');
                    $item->departure_day_time = $etd->format('d-M H:i');
                    $item->departure_color = 'yellowBtn';

                    if ($std) {
                        $diff = $etd->diff($std)->format('%H:%I');
                        $item->departure_delay = $diff;
                        if ($etd->greaterThan($std)) {
                            $item->departure_delay_title = 'DL';
                            $item->departure_delay_color = 'text-danger';
                        } elseif ($diff != '00:00') {
                            $item->departure_delay_title = 'ED';
                            $item->departure_delay_color = 'text-success';
                        }
                    }
                }

                // STA Label
                if ($sta) {
                    $item->sta_title = 'STA';
                    $item->sta_time = $sta->format('H:i');
                    $item->sta_day_time = $sta->format('d-M H:i');
                }

                // ATA or ETA logic
                if ($ata) {
                    $item->arrival_title = 'ATA';
                    $item->arrival_time = $ata->format('H:i');
                    $item->arrival_day_time = $ata->format('d-M H:i');
                    $diff = $sta ? $ata->diff($sta)->format('%H:%I') : '';
                    $item->arrival_delay = $diff;

                    if ($sta) {
                        if ($ata->greaterThan($sta)) {
                            $item->arrival_delay_title = 'LIB';
                            $item->arrival_delay_color = 'text-danger';
                            $item->arrival_color = 'redBtn';
                        } elseif ($diff != '00:00') {
                            $item->arrival_delay_title = 'EIB';
                            $item->arrival_delay_color = 'text-success';
                            $item->arrival_color = 'greenBtn';
                        } else {
                            $item->arrival_color = 'greenBtn';
                        }
                    }

                } elseif ($eta) {
                    $item->arrival_title = 'ETA';
                    $item->arrival_time = $eta->format('H:i');
                    $item->arrival_day_time = $eta->format('d-M H:i');
                    $item->arrival_color = 'yellowBtn';

                    if ($sta) {
                        $diff = $eta->diff($sta)->format('%H:%I');
                        $item->arrival_delay = $diff;
                        if ($eta->greaterThan($sta)) {
                            $item->arrival_delay_title = 'LIB';
                            $item->arrival_delay_color = 'text-danger';
                        } elseif ($diff != '00:00') {
                            $item->arrival_delay_title = 'EIB';
                            $item->arrival_delay_color = 'text-success';
                        }
                    }
                }

            } catch (\Exception $e) {
                $item->departure_delay = null;
                $item->arrival_delay = null;
                $item->departure_delay_title = null;
                $item->arrival_delay_title = null;
                $item->departure_color = null;
                $item->arrival_color = null;
            }


            return $item;
        })->values();

        $data = [
            'departure_flights' => $departure_flights,
            'arrival_flights' => $arrival_flights,
            'all_flights' => $all_flights,
            'cancelled_flights' => $cancelled_flights,
            'my_flights' => $my_flights,

        ];


        return RESTAPIHelper::response($data, true, 'Flights Get Successfully!');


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
            'ptsData',
            'messageData'


        ])->select(
            'id', 'flight_info', 'flight_datetime', 'aircraft_id', 'aircraft_type_id', 'airline_id', 'atd', 'sta', 'ata', 'std','eta','etd', 'departure_airport_id',
            'arrival_airport_id', 'capacity_f', 'capacity_c', 'capacity_j', 'capacity_s', 'capacity_w', 'capacity_y', 'capacity_m', 'gate',
            'pos', 'pax_a_actual', 'pax_c_actual', 'pax_w_actual', 'pax_y_actual', 'pax_inf_actual', 'pax_jmp_actual', 'pax_adults_actual', 'pax_m_actual',
            'pax_f_actual', 'pax_ch_actual', 'pax_inf_actual', 'call_sign', 'baggage', 'flight_special', 'flight_booking_status', 'flight_schedule_info', 'flight_docs_check',
            'flight_ramp', 'flight_other', 'cargo_pcs', 'cargo', 'baggage_pcs', 'baggage', 'mail_pcs', 'mail', 'eic_pcs', 'eic', 'transit_pcs', 'transit', 'pax_a_booked',
            'pax_c_booked', 'pax_w_booked', 'pax_y_booked', 'pax_inf_booked'

        )->where('id', $flight_id)->first();


        if (!$flight) {
            return RESTAPIHelper::response([], false, 'Flight not found');
        }

        // Get Pic Data
        $pic = Chat::with('user:id,name')->where('flight_id', $flight_id)
            ->select('flight_id', 'sender_id', 'attachment', 'created_at')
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

                $inbound_pairing_flight = \App\Models\Admin\FlightSequences::select('id', 'paired_id',
                    'airline_id', 'flight_info', 'scheduled_departure_time', 'scheduled_arrival_time')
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
                    ->select('id', 'paired_id', 'airline_id', 'flight_info', 'scheduled_departure_time', 'scheduled_arrival_time')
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
        $servicesData = [];

        $rosterservices = RosterService::where('flight_id', $flight_id)->first();

        if ($rosterservices) {
            // if Roster Data exist

            $groupedFlightRosters = RosterService::with([
                'roster', 'service', 'rosterServiceEmployees'
            ])->where('flight_id', $flight_id)->get()->groupBy('flight_id');

            foreach ($groupedFlightRosters as $flightId => $employeeRosters) {
                $fli = Flight::where('id', $flightId)->select('id', 'airline_id', 'departure_airport_id',
                    'arrival_airport_id', 'scheduled_departure_time', 'scheduled_arrival_time', 'sta', 'std')->first();
                if (!$flight) continue;

                $departure_airport = Airport::where('id', $fli->departure_airport_id)
                    ->select('iata_code')->first();
                $arrival_airport = Airport::find($fli->arrival_airport_id);



                foreach ($employeeRosters as $roster) {
                    $service = AirlineSlaService::where('id', $roster->service_id)->
                    select('arrival_service', 'dep_report_time', 'dep_release_time', 'abbr')->first();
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

        } else {

            $date = Carbon::parse($flight->flight_datetime)->format('Y-m-d');
            $startDate = Carbon::parse($date . ' 00:00:00');
            $endDate = Carbon::parse($date . ' 11:59:59');
            $airport_id = $flight->departure_airport_id;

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

            $slaServices = $firstQuery->unionAll($secondQuery)->unionAll($thirdQuery)->get();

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
                'message' => $msg->message,
                'source' => $msg->source,
                'received_datetime' => $msg->received_datetime,
                'updated_at' => $msg->updated_at,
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
                    'eta' => $flight->eta,
                    'etd' => $flight->etd,
                    'date' => $flight->flight_datetime,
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
                ] : null,

                'aircraft_type' => $flight->aircraftType ? [
                    'id' => $flight->aircraftType->id,
                    'icao' => $flight->aircraftType->icao,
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
                    'pax_inf_actual' => $flight->pax_inf_actual,
                    'pax_jmp_actual' => $flight->pax_jmp_actual,

                ],

                'inbound_flight' => $inbound_pairing_flight->flight_info ?? '',
                'outbound_flight' => $outbound_pairing_flight->flight_info ?? '',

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
                    'pax_inf_booked' => $flight->pax_inf_booked,
                ],
                'pax_type' => [
                    'pax_adults_actual' => $flight->pax_adults_actual,
                    'pax_m_actual' => $flight->pax_m_actual,
                    'pax_f_actual' => $flight->pax_f_actual,
                    'pax_ch_actual' => $flight->pax_ch_actual,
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
            'arr' => $flight->arr ? [
                'staff' => $flight->arr->staff,
                'remarks' => $flight->arr->remarks,
                'start_time' => $flight->arr->start_time,
                'end_time' => $flight->arr->end_time,
                'mhb' => $flight->arr->mhb_ahl,
                'ohd' => $flight->arr->ohd,
                'dpr' => $flight->arr->dpr,

            ] : null,

            'pts' => $flight->ptsData ? [
                'jetway steps' => $flight->ptsData->jetway_steps,
                'jetway on' => $flight->ptsData->jetway_on,
                'back steps used' => $flight->ptsData->back_steps_used,
                'first pax off' => $flight->ptsData->first_pax_off,
                'last pax off' => $flight->ptsData->last_pax_off,
                'cleaners on board' => $flight->ptsData->clearners_on_board,
                'cleaners off board' => $flight->ptsData->clearners_off_board,
                'fuelling start' => $flight->ptsData->fueling_start,
                'fuelling completed' => $flight->ptsData->fueling_completed,
                'gate open' => $flight->ptsData->gate_open,
                'crew at gate' => $flight->ptsData->crew_at_gate,
                'first pax on board' => $flight->ptsData->first_pax_on_board,
                'last pax on board' => $flight->ptsData->last_pax_on_board,
                'first bag loaded' => $flight->ptsData->first_bag_loaded,
                'last bag loaded' => $flight->ptsData->last_bag_loaded,
                'first bag offloaded' => $flight->ptsData->first_bag_offloaded,
                'last bag offloaded' => $flight->ptsData->last_bag_offloaded,
                'bag search started' => $flight->ptsData->bag_search_started,
                'bag search finished' => $flight->ptsData->bag_search_finished,
                'loadsheet on board' => $flight->ptsData->loadsheet_on_board,
                'all doors closed' => $flight->ptsData->all_doors_closed,
                'jetway steps off' => $flight->ptsData->jetway_steps_off,
                'tug connected' => $flight->ptsData->tug_connected,
                'final walk around' => $flight->ptsData->final_walk_around,
                'pilot headset' => $flight->ptsData->pilot_headset,
                'ready to go' => $flight->ptsData->ready_to_go,
                'pushback' => $flight->ptsData->pushback,
                'cabin bags at checkin' => $flight->ptsData->cabin_bags_at_checkin,
                'cabin bags at gate' => $flight->ptsData->cabin_bags_at_gate,
                'all doors and panels are closed' => $flight->ptsData->all_doors_and_panels_are_closed,
                'ckin open' => $flight->ptsData->ckin_open,
                'ckin closed' => $flight->ptsData->ckin_closed,
                'catering start'=> $flight->ptsData->catering_start,
                'catering end' => $flight->ptsData->catering_end,
                'accepted pax' => $flight->ptsData->accepted_pax,
                'boarding start time' => $flight->ptsData->boarding_start_time,
                'pre boarding started' => $flight->ptsData->pre_boarding_started,
                'first pax boarded gate' => $flight->ptsData->first_pax_boarding_at_gate,
                'last pax boarded gate' => $flight->ptsData->last_pax_boarding_at_gate,
                'gate bags collected by loading team' => $flight->ptsData->gate_bags_collected_by_loading_team,
                'first bag baggage belt' => $flight->ptsData->first_bag_baggage_belt,
                'last bag baggage belt' => $flight->ptsData->last_bag_baggage_belt,
                'mhb ahl' => $flight->ptsData->mhb_ahl,
                'mhb ohd' => $flight->ptsData->mhb_ohd,
                'mhb dhr' => $flight->ptsData->mhb_dhr,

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

   // End Get Flight Details

  // Get All Users

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/get-all-users",
     *     operationId="getAllUsers",
     *     tags={"Flight Comm"},
     *     summary="Get All Users",
     *     description="Get All Users",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="User Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="User Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="User Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(response=400, description="Bad request"),
     *     @OA\Response(response=404, description="Resource Not Found"),
     * )
     */

    public function getAllUsers(Request $request){

        $allUsers = \Illuminate\Support\Facades\Cache::remember('allUsers', 3600, function () {
            return \App\Models\User::with('airport:id,iata_code,icao_code')
                ->select('id', 'name', 'avatar', 'airport_id')
                ->get();
        });

        return RESTAPIHelper::response($allUsers, true, 'Users fetched successfully');

    }


    // End Get All Users

   // Mark Flight Favourite

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/mark-favourite",
     *     operationId="markFlightFavourite",
     *     tags={"Flight Comm"},
     *     summary="Mark Flight Favourite",
     *     description="Mark Flight Favourite",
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
     *                     example="58213"
     *                 ),
     *
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Flight mark Favourite Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Flight mark Favourite Successfully",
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

    public function markFavourite(Request $request){

        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $userId = auth()->id();
        $flightId = $request->flight_id;


        $favorite = FavoriteFlight::where('user_id', $userId)
            ->where('flight_id', $flightId)
            ->first();

        if ($favorite) {
            $favorite->delete();
            return RESTAPIHelper::response('Favorite removed successfully.', true, 'Favorite removed');
        } else {
            FavoriteFlight::updateOrCreate(
                ['user_id' => $userId, 'flight_id' => $flightId],
                []
            );
            return RESTAPIHelper::response('Favorite added successfully.', true, 'Favorite added');
        }


    }

   // End Mark Flight Favourite



    // Get Chat
    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/get-chat",
     *     operationId="getChat",
     *     tags={"Flight Comm"},
     *     summary="Get Chat",
     *     description="Get Chat",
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

    public function getChat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $flight_id = $request->flight_id;

        $chats = Chat::select('id', 'flight_id', 'sender_id', 'message', 'attachment', 'type', 'file_name', 'message_from', 'json_chat', 'created_at')
            ->where('flight_id', $flight_id)
            ->with('user:id,name,airport_id')->orderBy('created_at')
            ->get();

        $data = $chats->map(function ($chat) {


            return [
                'flight_id' => $chat->flight_id,
                'sender_id' => $chat->sender_id,
                'sender_name' => $chat->user->name ?? '',
                'station' => $chat->user->airport->iata_code ?? '',
                'message' => $chat->message,
                'attachment' => $chat->attachment,
                'file_name' => $chat->file_name,
                'type' => $chat->type,
                'message_from' => $chat->message_from,
                'chat' => json_decode($chat->json_chat, true),
                'created_at' => $chat->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return RESTAPIHelper::response($data, true, 'Chat fetched successfully');


    }


    // Send Message

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/send-message",
     *     operationId="sendMessage",
     *     tags={"Flight Comm"},
     *     summary="Send Message in Chat",
     *     description="Send Message in Chat",
     *     security={{ "bearerAuth": {} }},
     *
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"flight_id"},
     *                 @OA\Property(
     *                      property="flight_id",
     *                      type="number",
     *                      format="int",
     *                      example="2380"
     *                  ),
     *                  @OA\Property(
     *                    property="type",
     *                    type="string",
     *                    nullable=true,
     *                    description="Attachment type (select from dropdown or leave empty)",
     *                    enum={"Cargo","Ckin","Docs","Fpln","Fuel","Gate","Lds","Lir","Mics","Ramp"},
     *                    example=null
     *                   ),
     *                 @OA\Property(
     *                     property="file",
     *                     type="string",
     *                     format="binary",
     *                     description="File to upload"
     *                 ),
     *                 @OA\Property(
     *                     property="message",
     *                     type="string",
     *                     description="Send Message "
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *          response=200,
     *          description="Message Send Successfully",
     *          @OA\JsonContent()
     *      ),
     *          @OA\Response(
     *          response=201,
     *          description="Message Send Successfully",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Unprocessable Entity",
     *          @OA\JsonContent()
     *      ),
     *
     *      @OA\Response(response=400, description="Bad request"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */



    public function sendMessage(Request $request, FlightChatNotifier $notifier)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $chat = new Chat;
        $chat->flight_id = $request->flight_id;
        $chat->sender_id = Auth::id();

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $file_name = time() . '_' . $file->getClientOriginalName();
            $destinationPath = 'storage/attachment/';
            $file->move($destinationPath, $file_name);

            $chat->attachment = $destinationPath . $file_name;
            $chat->file_name = $file->getClientOriginalName();
        }

        if (!empty($request->message)) {
            $chat->message = trim($request->message);
        }

        if (!empty($request->type)) {
            $chat->type = $request->type;
        }

        $chat->save();

        // Notify all other users
//        $users = User::select('id')->where('id', '!=', Auth::id())->get();
        $currentUserId = Auth::id();

        $userIds = User::where('id', '!=', $currentUserId)
            ->pluck('id')
            ->toArray();

        $recipientData = array_map(function($userId) use ($chat) {
            return [
                'chat_id' => $chat->id,
                'recipient_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }, $userIds);

        if (!empty($recipientData)) {
            ChatRecipient::insert($recipientData);
        }
//        foreach ($users as $user) {
//            ChatRecipient::create([
//                'chat_id' => $chat->id,
//                'recipient_id' => $user->id,
//            ]);
//        }

        $notifier->notify($chat);

        $responseData = [
            'sender_name'  => Auth::user()->name,
            'message'    => $chat->message,
            'attachment' => $chat->attachment ?? null,
            'file_name'  => $chat->file_name ?? null,
            'type'       => $chat->type ?? null,
        ];

        return RESTAPIHelper::response($responseData, true, 'Message sent successfully!');
    }


    // End Attachment

    // Send TRC In Chat

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/send-trc",
     *     operationId="TrcSend",
     *     tags={"Flight Comm"},
     *     summary="Send TRC in Chat",
     *     description="Send TRC in Chat",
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
     *              @OA\Property(property="aircraft_type_id", type="integer", example= 35),
     *              @OA\Property(property="aircraft_id", type="integer", example= 236),
     *              @OA\Property(property="gate", type="string", example="b431"),
     *              @OA\Property(property="stand", type="integer", example=12),
     *              @OA\Property(property="baggage_belt", type="integer", example=122),
     *              @OA\Property(property="name", type="string", example="John Doe"),
     *              @OA\Property(property="mobile", type="string", example="03001234567"),
     *              @OA\Property(property="remarks", type="string", example="All procedures followed."),
     *              @OA\Property(property="before_arrival", type="string", format="time", example="08:15:00"),
     *              @OA\Property(property="before_departure", type="string", format="time", example="09:30:00"),
     *              @OA\Property(property="after_departure", type="string", format="time", example="10:45:00"),
     *              @OA\Property(property="crew", type="integer", example=6),
     *              @OA\Property(property="pantry", type="integer", example=2),
     *              @OA\Property(property="captain", type="string", example="43"),
     *              @OA\Property(property="dow", type="integer", example=12),
     *              @OA\Property(property="doi_trc", type="integer", example=30),
     *              @OA\Property(property="mtow", type="integer", example=60),
     *              @OA\Property(property="rtow", type="integer", example=58),
     *              @OA\Property(property="taxi", type="number", format="float", example=120),
     *              @OA\Property(property="block", type="number", format="float", example=152),
     *              @OA\Property(property="trip", type="number", format="float", example=120),
     *              @OA\Property(property="eet", type="string", example="11"),
     *              @OA\Property(property="tof_fuel", type="number", format="float", example=14),
     *              @OA\Property(property="uplifted", type="number", format="float", example=16),
     *              @OA\Property(property="altn", type="number", format="float", example=20)
     *
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Trc Send Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Trc Send Successfully",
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

    public function sendTrc(Request $request, FlightChatNotifier $notifier)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $trc = trc_save($request, $notifier);
        if ($trc) {
            $data = [
                'sender_id' => Auth::user()->id,
                'message_from' => 'TRC',
            ];
            return RESTAPIHelper::response($data, true, 'TRC sent successfully!');
        }

        return RESTAPIHelper::response([], false, 'Failed to send TRC data');


    }

    // End TRC In Chat


    // Send Ckin In Chat

    // Get Staff for Ckin

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/fetch-staff",
     *     operationId="fetchStaff",
     *     tags={"Flight Comm"},
     *     summary="Fetch Staffs for Check-In",
     *     description="Fetch Staffs for Check-In",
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
     *         description="Staff Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Staff Get Successfully",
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

    public function fetchStaff(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $flight_id = $request->flight_id;

        $flight = Flight::select('id', 'airline_id')
            ->where('id', $flight_id)
            ->first();

        if (!$flight) {
            return RESTAPIHelper::response([], false, 'Flight not found');
        }

        // Fetch staff based on flight's airline and airport
        $staffs = Employee::select('id', 'name')->get();
        return RESTAPIHelper::response($staffs, true, 'Staff fetched successfully!');
    }

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/send-ckin",
     *     operationId="CkinSend",
     *     tags={"Flight Comm"},
     *     summary="Send Check-In in Chat",
     *     description="Send Check-In in Chat",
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
     *              @OA\Property(property="aircraft_type_id", type="integer", example= 35),
     *              @OA\Property(property="aircraft_id", type="integer", example= 236),
     *              @OA\Property(property="gate", type="string", example="b431"),
     *              @OA\Property(property="stand", type="integer", example=12),
     *              @OA\Property(property="baggage_belt", type="integer", example=122),
     *              @OA\Property(
     *                       property="ckin_staff",
     *                       type="array",
     *                       @OA\Items(type="integer"),
     *                       example={26, 396}
     *               ),
     *              @OA\Property(
     *                        property="gate_staff",
     *                        type="array",
     *                        @OA\Items(type="integer"),
     *                        example={389, 396}
     *                ),
     *                @OA\Property(
     *                         property="gate_spvr",
     *                         type="array",
     *                         @OA\Items(type="integer"),
     *                         example={389, 396}
     *                 ),
     *               @OA\Property(
     *                          property="spvr",
     *                          type="array",
     *                          @OA\Items(type="integer"),
     *                          example={389, 396}
     *                  ),
     *
     *              @OA\Property(property="spvr_remarks", type="string", example="b431"),
     *              @OA\Property(property="flight_special", type="string", example="Wheelchair assistance required"),
     *              @OA\Property(property="flight_booking_status", type="string", example="Fully Booked - No Show x2"),
     *              @OA\Property(property="flight_schedule_info",type="string", example="Revised ETA: 20:45 due to weather"),
     *              @OA\Property(property="flight_docs_check", type="string", example="Checked by Ops Supervisor" ),
     *              @OA\Property(property="flight_ramp",type="string", example="Ramp Team alerted for wheelchair"),
     *              @OA\Property(property="flight_other", type="string", example="Passenger brought excess baggage" ),
     *              @OA\Property(property="cfg_capacity_f", type="integer", nullable=true, example=8, description="First class capacity"),
     *              @OA\Property(property="cfg_capacity_j", type="integer", nullable=true, example=12, description="Business class capacity"),
     *              @OA\Property(property="cfg_capacity_c", type="integer", nullable=true, example=10, description="Corporate/Compact Business capacity (fallback if J is null)"),
     *              @OA\Property(property="cfg_capacity_s", type="integer", nullable=true, example=20, description="Premium Economy or Special Economy class"),
     *              @OA\Property(property="cfg_capacity_w", type="integer", nullable=true, example=18, description="Fallback for S — sometimes W is used for Premium"),
     *              @OA\Property(property="cfg_capacity_y", type="integer", nullable=true, example=120, description="Economy class"),
     *              @OA\Property(property="cfg_capacity_m", type="integer", nullable=true, example=100, description="Alternate economy class field used for non-flag MVT airlines"),
     *              @OA\Property(property="baggage_gate_pcs", type="integer", example=12, description="Number of baggage pieces loaded at the gate"),
     *              @OA\Property(property="baggage_gate_wt", type="number", format="float", example=180.5, description="Total weight of baggage at the gate in KG"),
     *              @OA\Property(property="baggage_ckin_pcs", type="integer", example=110, description="Number of baggage pieces checked in"),
     *              @OA\Property(property="baggage_ckin_wt", type="number", format="float", example=1500.75, description="Total weight of checked-in baggage in KG"),
     *              @OA\Property(property="pax_a_booked", type="integer", nullable=true, example=6, description="Booked passengers in First class (A / F)"),
     *              @OA\Property(property="pax_c_booked", type="integer", nullable=true, example=12, description="Booked passengers in Business or Compact Business class (C / J)"),
     *              @OA\Property(property="pax_w_booked", type="integer", nullable=true, example=18, description="Booked passengers in Premium Economy (S or W depending on configuration)"),
     *              @OA\Property(property="pax_y_booked", type="integer", nullable=true, example=120, description="Booked passengers in Economy class (M or Y depending on airline setup)"),
     *              @OA\Property(property="pax_inf_booked", type="integer", nullable=true, example=3, description="Booked infants not occupying a seat"),
     *              @OA\Property(property="pax_a_actual", type="integer", example=8, description="Actual PAX in F class"),
     *              @OA\Property(property="pax_c_actual", type="integer", example=12, description="Actual PAX in C/J class"),
     *              @OA\Property(property="pax_w_actual", type="integer", example=16, description="Actual PAX in W/S class"),
     *              @OA\Property(property="pax_y_actual", type="integer", example=142, description="Actual PAX in Y/M class"),
     *              @OA\Property(property="pax_inf_actual", type="integer", example=3, description="Infant passengers"),
     *              @OA\Property(property="pax_jmp_actual", type="integer", example=2, description="Jump seat passengers"),
     *              @OA\Property(property="ckin_desk_no", type="string", example="A3, A4", description="Check-in desk numbers"),
     *              @OA\Property(property="ckin_desk_used", type="integer", example=2, description="Number of desks used"),
     *              @OA\Property(property="ckin_secured", type="boolean", example=true, description="All material secured at check-in"),
     *              @OA\Property(property="secured_gate", type="boolean", example=true, description="All material secured at gate"),
     *              @OA\Property(property="ckin_opened", type="string", format="date-time", example="09:30", description="Check-in opened (UTC)"),
     *              @OA\Property(property="ckin_closed", type="string", format="date-time", example="09:30", description="Check-in closed (UTC)"),
     *              @OA\Property(property="bdg_gate_opened", type="string", format="date-time", example="09:30", description="Gate opened (UTC)"),
     *              @OA\Property(property="bdg_gate_started", type="string", format="date-time", example="09:30", description="Boarding started (UTC)"),
     *              @OA\Property(property="bdg_gate_completed", type="string", format="date-time", example="09:30", description="Boarding completed (UTC)"),
     *              @OA\Property(property="bdg_gate_closed", type="string", format="date-time", example="09:30", description="Gate closed (UTC)"),
     *              @OA\Property(property="departure_arrival_iata", type="string", description="Departure and arrival airport IATA codes concatenated, e.g. 'LHR-JFK'", example="LHR-JFK"),
     *              @OA\Property(property="pax_adults_actual", type="integer", description="Number of adult passengers", example=120),
     *              @OA\Property(property="pax_m_actual", type="integer", description="Number of male passengers", example=60),
     *              @OA\Property(property="pax_f_actual", type="integer", description="Number of female passengers", example=60),
     *              @OA\Property(property="pax_ch_actual", type="integer", description="Number of child passengers", example=10),
     *              @OA\Property(property="pax_total", type="integer", description="Total passengers (adults+m+f+ch)", example=250, readOnly=true),
     *              @OA\Property(property="oa", type="integer", description="Number of passengers seated in zone OA", example=10),
     *              @OA\Property(property="ob", type="integer", description="Number of passengers seated in zone OB", example=15),
     *              @OA\Property(property="oc", type="integer", description="Number of passengers seated in zone OC", example=12),
     *              @OA\Property(property="od", type="integer", description="Number of passengers seated in zone OD", example=8),
     *              @OA\Property(property="oe", type="integer", description="Number of passengers seated in zone OE", example=5),
     *              @OA\Property(property="cargo_pcs", type="integer", description="Cargo pieces", example=35),
     *              @OA\Property(property="cargo", type="number", format="float", description="Cargo weight (kg)", example=1220),
     *              @OA\Property(property="baggage_pcs", type="integer", description="Baggage pieces", example=120),
     *              @OA\Property(property="baggage", type="number", format="float", description="Baggage weight (kg)", example=1420),
     *              @OA\Property(property="mail_pcs", type="integer", description="Mail pieces", example=25),
     *              @OA\Property(property="mail", type="number", format="float", description="Mail weight (kg)", example=300),
     *              @OA\Property(property="eic_pcs", type="integer", description="EIC (Electronic Item Cargo) pieces", example=5),
     *              @OA\Property(property="eic", type="number", format="float", description="EIC weight (kg)", example=155),
     *              @OA\Property(property="transit_pcs", type="integer", description="Transit cargo pieces", example=10),
     *              @OA\Property(property="transit", type="number", format="float", description="Transit cargo weight (kg)", example=200.0),
     *              @OA\Property(property="std_meal_f", type="integer", nullable=true, example=4),
     *              @OA\Property(property="std_meal_c", type="integer", nullable=true, example=6),
     *              @OA\Property(property="std_meal_w", type="integer", nullable=true, example=10),
     *              @OA\Property(property="std_meal_y", type="integer", nullable=true, example=80),
     *              @OA\Property(property="std_meal_inf", type="integer", nullable=true, example=2),
     *              @OA\Property(property="spcl_meal_f", type="integer", example=2, description="Special meals in First class"),
     *              @OA\Property(property="spcl_meal_c", type="integer", example=3, description="Special meals in Business/Club class"),
     *              @OA\Property(property="spcl_meal_w", type="integer", example=5, description="Special meals in Premium Economy/W class"),
     *              @OA\Property(property="spcl_meal_y", type="integer", example=10, description="Special meals in Economy class"),
     *              @OA\Property(property="spcl_meal_inf", type="integer", example=1, description="Special meals for infants")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Trc Send Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Trc Send Successfully",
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

    public function sendCkin(Request $request, FlightChatNotifier $notifier)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        ckin_save($request, $notifier);

        $data = [
            'sender_id' => Auth::user()->id,
            'message_from' => 'CHECK-IN',
        ];
        return RESTAPIHelper::response($data, true, 'CHECK-IN sent successfully!');


    }



    // SRR Start

    // Get SSR dropdown options Form Airline Setting

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/ssr-option-get",
     *     operationId="getSSROptions",
     *     tags={"Flight Comm"},
     *     summary="Fetch SSR options from Airline Settings",
     *     description="Fetch SSR options from Airline Settings",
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
     *         description="SSR Options Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="SSR Options Get Successfully",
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

    public function getSSROption(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $flight_id = $request->flight_id;

        $flight = Flight::select('id', 'airline_id')
            ->where('id', $flight_id)
            ->first();

        if (!$flight) {
            return RESTAPIHelper::response([], false, 'Flight not found');
        }


        $ssrSetting = AirlineSSRSetting::where('airline_id', $flight->airline_id)->first();
        $ssr = $ssrSetting ? json_decode($ssrSetting->ssr_value, true) : [];

        return RESTAPIHelper::response($ssr, true, 'SSR options fetched successfully!');
    }


    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/ssr-send",
     *     operationId="submitSSR",
     *     tags={"Flight Comm"},
     *     summary="SSR send in Chat",
     *     description="SSR send in Chat",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"flight_id", "ssr_fields"},
     *                 @OA\Property(
     *                     property="flight_id",
     *                     type="integer",
     *                     example=58213
     *                 ),
     *                 @OA\Property(
     *                     property="ssr_fields",
     *                     type="object",
     *                     additionalProperties={
     *                         "type": "string"
     *                     },
     *                     example={
     *                         "AVIH": "gh",
     *                         "BBSL": "sh"
     *                     },
     *                     description="Key-value pairs of SSR codes and their values"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="SSR Submitted Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Unprocessable Entity",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(response=400, description="Bad request"),
     *     @OA\Response(response=404, description="Flight Not Found"),
     * )
     */
    public function sendSSR(Request $request, FlightChatNotifier $notifier)
    {

        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $ssr = ssr_save($request, $notifier);
        if ($ssr) {
            $data = [
                'sender_id' => Auth::user()->id,
                'message_from' => 'SSR',
            ];
            return RESTAPIHelper::response($data, true, 'SSR sent successfully!');
        }

        return RESTAPIHelper::response([], false, 'Failed to send SSR data');
    }


    // Send Arr

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/arr-send",
     *     operationId="sendArr",
     *     tags={"Flight Comm"},
     *     summary="Send Arr Message",
     *     description="Send Arr Message",
     *     security={{ "bearerAuth": {} }},
     *
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *           mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *                 required={"flight_id"},
     *                 @OA\Property(
     *                      property="flight_id",
     *                      type="number",
     *                      format="int",
     *                      example="2380"
     *                  ),
     *                @OA\Property(property="lofo", type="string", example="Ali"),
     *                @OA\Property(property="lofo_remarks", type="string", example="Baggage sorted and offloaded."),
     *                @OA\Property(property="start_time", type="string", example="08:30"),
     *                @OA\Property(property="end_time", type="string", example="08:50"),
     *                @OA\Property(property="mhb_ahl", type="string", example="21"),
     *                @OA\Property(property="ohd", type="string", example="1"),
     *                @OA\Property(property="dpr", type="string", example="0")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *          response=200,
     *          description="Message Send Successfully",
     *          @OA\JsonContent()
     *      ),
     *          @OA\Response(
     *          response=201,
     *          description="Message Send Successfully",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Unprocessable Entity",
     *          @OA\JsonContent()
     *      ),
     *
     *      @OA\Response(response=400, description="Bad request"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */

    public function sendArr(Request $request, FlightChatNotifier $notifier)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }


        $arr = arr_save($request, $notifier);

        if ($arr) {

            $data = [
                'sender_id' => Auth::user()->id,
                'message_from' => 'ARR',

            ];
            return RESTAPIHelper::response($data, true, 'ARR sent successfully!');

        }

        return RESTAPIHelper::response([], false, 'Failed to send Arr data');

    }

    // End Send Arr


    // PTS Start

    // Fetch PTS Dropdown Option From Airline FHR Setting

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/fetch-pts-options",
     *     operationId="fetchPTSFields",
     *     tags={"Flight Comm"},
     *     summary="Fetch PTS option fields from FHR Settings in Airline",
     *     description="Fetch PTS option fields from FHR Settings in Airline",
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
     *                     example="58213"
     *                 ),
     *
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="SSR Options Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="SSR Options Get Successfully",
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

    public function fetchPTSOptions(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $flight_id = $request->flight_id;
        $flight = Flight::select('airline_id')->where('id', $flight_id)->first();
        $airline_pts_fields = AirlinePtsField::where('airline_id', $flight->airline_id)->pluck('field_name')->toArray();

        if($airline_pts_fields){
            $pts = $airline_pts_fields;
        }else{
            $pts = [
                'jetway/steps',
                'jetway_on' ,
                'back_steps_used' ,
                'first_pax_off' ,
                'last_pax_off' ,
                'cleaners_on_board' ,
                'cleaners_off' ,
                'fuelling_start' ,
                'fuelling_completed',
                'gate_open' ,
                'crew_at_gate' ,
                'first_pax_on_board',
                'last_pax_on_board' ,
                'first_bag_loaded' ,
                'last_bag_loaded' ,
                'first_bag_offloaded' ,
                'last_bag_offloaded' ,
                'bag_search_started' ,
                'bag_search_finished' ,
                'loadsheet_on_board' ,
                'all_doors_closed' ,
                'jetway_steps_off' ,
                'tug_connected' ,
                'final_walk_around' ,
                'pilot_headset' ,
                'ready_to_go' ,
                'pushback' ,
                'cabin_bags_at_checkin',
                'cabin_bags_at_gate' ,
                'all_doors_and_panels_are_closed' ,
                'ckin_open' ,
                'ckin_closed' ,
                'catering_start' ,
                'catering_end' ,
                'accepted_pax' ,
                'boarding_start_time' ,
                'pre_boarding_started' ,
                'first_pax_boarded_gate',
                'last_pax_boarded_gate' ,
                'gate_bags_collected_by_loading_team',
                'first_bag_baggage_belt' ,
                'last_bag_baggage_belt',
                'mhb_ahl',
                'mhb_ohd',
                'mhb_dhr',
            ];
        }

        return RESTAPIHelper::response($pts, true, 'PTS fields fetched successfully!');

    }

    // End PTS Dropdown Option From Airline FHR Setting


    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/pts-send",
     *     operationId="sendPTS",
     *     tags={"Flight Comm"},
     *     summary="Send PTS in Chat",
     *     description="Send PTS in Chat",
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
     *                     example="58213"
     *                 ),
     *                @OA\Property(property="jetway_steps", type="string", enum={"J", "S"}, example="J"),
     *                @OA\Property(property="jetway_on", type="string", example="18:42"),
     *                @OA\Property(property="back_steps_used", type="string", enum={"Yes", "No"}, example="Yes"),
     *                @OA\Property(property="first_pax_off", type="string", example="18:42"),
     *                @OA\Property(property="last_pax_off", type="string", example="18:42"),
     *                @OA\Property(property="clearners_on_board", type="string", example="18:42"),
     *                @OA\Property(property="clearners_off_board", type="string", example="18:42"),
     *                @OA\Property(property="fueling_start", type="string", example="18:42"),
     *                @OA\Property(property="fueling_completed", type="string", example="18:42"),
     *                @OA\Property(property="gate_open", type="string", example="18:42"),
     *                @OA\Property(property="crew_at_gate", type="string", example="12:00"),
     *                @OA\Property(property="first_pax_on_board", type="string", example="18:42"),
     *                @OA\Property(property="last_pax_on_board", type="string", example="18:42"),
     *                @OA\Property(property="first_bag_loaded", type="string", example="18:42"),
     *                @OA\Property(property="last_bag_loaded", type="string", example="18:42"),
     *                @OA\Property(property="first_bag_offloaded", type="string", example="18:42"),
     *                @OA\Property(property="last_bag_offloaded", type="string", example="18:42"),
     *                @OA\Property(property="bag_search_started", type="string", example="18:42"),
     *                @OA\Property(property="bag_search_finished", type="string", example="18:42"),
     *                @OA\Property(property="loadsheet_on_board", type="string", example="11:55"),
     *                @OA\Property(property="all_doors_closed", type="string", example="12:00"),
     *                @OA\Property(property="jetway_steps_off", type="string", example="18:42"),
     *                @OA\Property(property="tug_connected", type="string", example="12:00"),
     *                @OA\Property(property="final_walk_around", type="string", example="18:42"),
     *                @OA\Property(property="pilot_headset", type="string", example="12:00"),
     *                @OA\Property(property="ready_to_go", type="string", example="12:00"),
     *                @OA\Property(property="pushback", type="string", example="18:42"),
     *                @OA\Property(property="cabin_bags_at_checkin", type="string", example="18:42"),
     *                @OA\Property(property="cabin_bags_at_gate", type="string", example="12:00"),
     *                @OA\Property(property="all_doors_and_panels_are_closed", type="string", enum={"Yes", "No"}, example="Yes"),
     *                @OA\Property(property="ckin_open", type="string", example="12:00"),
     *                @OA\Property(property="ckin_closed", type="string", example="12:05"),
     *                @OA\Property(property="catering_start", type="string", example="12:00"),
     *                @OA\Property(property="catering_end", type="string", example="12:00"),
     *                @OA\Property(property="accepted_pax", type="string", example="12:00"),
     *                @OA\Property(property="boarding_start_time", type="string", example="12:00"),
     *                @OA\Property(property="pre_boarding_started", type="string", example="12:00"),
     *                @OA\Property(property="first_pax_boarding_at_gate", type="string", example="12:00"),
     *                @OA\Property(property="last_pax_boarding_at_gate", type="string", example="12:00"),
     *                @OA\Property(property="gate_bags_collects_by_loading_team", type="string", example="12:00"),
     *                @OA\Property(property="first_bag_baggage_belt", type="string", example="18:44"),
     *                @OA\Property(property="last_bag_baggage_belt", type="string", example="12:00"),
     *                @OA\Property(property="mhb_ahl", type="string", example="a"),
     *                @OA\Property(property="mhb_ohd", type="string", example="s"),
     *                @OA\Property(property="mhb_dhr", type="string", example="d"),
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="PTS send Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="PTS send Successfully",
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

    public function sendPTS(Request $request, FlightChatNotifier $notifier)
    {

        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $pts = pts_save($request, $notifier);

        if ($pts) {

            $data = [
                'sender_id' => Auth::user()->id,
                'message_from' => 'PTS',

            ];
            return RESTAPIHelper::response($data, true, 'PTS sent successfully!');

        }

        return RESTAPIHelper::response([], false, 'Failed to send PTS data');
    }

    // PTS End


    // DSR Start


    // Get All Flight Numbers for DSR

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/all-flight-numbers",
     *     operationId="AllFlightNumbers",
     *     tags={"Flight Comm"},
     *     summary="Get All Flight Numbers for DSR",
     *     description="Get All Flight Numbers for DSR",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Flight Number Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Flight Number Get Successfully",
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

    public function allFlightNumbers(Request $request)
    {
        $flightno = FlightNumber::select('id', 'flight_info')->get();
        $flight_numbers = $flightno->map(function ($flight) {
            return [
                'id' => $flight->id,
                'flight_info' => $flight->flight_info,
            ];
        });

        return RESTAPIHelper::response($flight_numbers, true, 'Flight Numbers get successfully!');

    }

    //End Get All Flight Numbers

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/dsr-send",
     *     operationId="sendDsr",
     *     tags={"Flight Comm"},
     *     summary="Send DSR in Chat",
     *     description="Send DSR in Chat",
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
     *                 @OA\Property(
     *                      property="flight_no",
     *                      type="integer",
     *                      description="Flight ID (from dropdown)",
     *                      example=6
     *                  ),
     *                  @OA\Property(
     *                      property="doi",
     *                      type="string",
     *                      format="date",
     *                      description="Date of issue",
     *                      example="2025-05-23"
     *                  ),
     *                  @OA\Property(
     *                      property="date",
     *                      type="string",
     *                      format="date",
     *                      description="Transaction date",
     *                      example="2025-05-23"
     *                  ),
     *                  @OA\Property(
     *                      property="pax_name",
     *                      type="string",
     *                      description="Passenger name",
     *                      example="John Doe"
     *                  ),
     *                  @OA\Property(
     *                      property="currency",
     *                      type="string",
     *                      enum={"EURO", "USD", "GBP"},
     *                      description="Currency type",
     *                      example="USD"
     *                  ),
     *                  @OA\Property(
     *                      property="amount",
     *                      type="number",
     *                      format="float",
     *                      description="Transaction amount",
     *                      example="200.50"
     *                  ),
     *                  @OA\Property(
     *                      property="pnr",
     *                      type="string",
     *                      description="Passenger Name Record",
     *                      example="AB12CD"
     *                  ),
     *
     *                  @OA\Property(
     *                      property="fop",
     *                      type="string",
     *                      enum={"Cash", "Credit Card", "Invoive"},
     *                      description="Form of payment",
     *                      example="Credit Card"
     *                  ),
     *                  @OA\Property(
     *                      property="service_type",
     *                      type="string",
     *                      enum={
     *                          "TKT/EMD - NEW",
     *                          "TKT/EMD - REISSUE",
     *                          "DATE CHANGE",
     *                          "XSBG",
     *                          "EXST"
     *                      },
     *                      description="Type of service provided",
     *                      example="TKT/EMD - REISSUE"
     *                  )
     *
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="DSR send Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="DSR send Successfully",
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

    public function sendDSR(Request $request, FlightChatNotifier $notifier)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $dsr = dsr_save($request, $notifier);

        if ($dsr) {

            $data = [
                'sender_id' => Auth::user()->id,
                'message_from' => 'DSR',

            ];
            return RESTAPIHelper::response($data, true, 'DSR sent successfully!');

        }

        return RESTAPIHelper::response([], false, 'Failed to send DSR data');
    }

    // Send DSR In Chat


    // Send FHR in Chat

    // Get Fhr feilds from FHR Setting

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/fetch-fhr-fields",
     *     operationId="fetchFHRFields",
     *     tags={"Flight Comm"},
     *     summary="Fetch FHR option fields from FHR Settings in Airline",
     *     description="Fetch FHR option fields from FHR Settings in Airline",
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
     *         description="SSR Options Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="SSR Options Get Successfully",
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

    public function fetchFHRFields(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            return RESTAPIHelper::response($errors[array_key_first($errors)][0], false, 'validation_error');
        }

        $flight = Flight::select('airline_id')->where('id', $request->flight_id)->first();

        if (!$flight) {
            return RESTAPIHelper::response([], false, 'Flight not found!');
        }

        $airline_fhr_fields = AirlineFhrField::where('airline_id', $flight->airline_id)->get();

        $data = $airline_fhr_fields->map(function ($field) {
            return [
                'id' => $field->id,
                'name' => $field->field_name,
            ];
        });

        return RESTAPIHelper::response($data, true, 'FHR fields fetched successfully!');
    }


    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/fhr-send",
     *     operationId="sendFhr",
     *     tags={"Flight Comm"},
     *     summary="Send FHR in Chat",
     *     description="Send FHR in Chat",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"flight_id", "records"},
     *                  @OA\Property(
     *                      property="flight_id",
     *                      type="number",
     *                      format="int",
     *                      example=2380
     *                  ),
     *                  @OA\Property(
     *                      property="records",
     *                      type="array",
     *                      @OA\Items(
     *                          type="object",
     *                          @OA\Property(property="name", type="string", example="MISSED ARTG-5 EXPLANATION"),
     *                          @OA\Property(property="value", type="string", example="dd")
     *                      ),
     *                      description="List of name-value explanation pairs"
     *                  )
     *              )
     *          )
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

    public function sendFhr(Request $request, FlightChatNotifier $notifier)
    {

        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $fhr = fhr_save($request, $notifier);

        if ($fhr) {

            $data = [
                'sender_id' => Auth::user()->id,
                'message_from' => 'FHR',

            ];
            return RESTAPIHelper::response($data, true, 'FHR sent successfully!');

        }

        return RESTAPIHelper::response([], false, 'Failed to send FHR data');
    }


    // End Send FHR in Chat


    // Staff Start

    // Get Staff Data

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/get-staff-data",
     *     operationId="fetchStaffData",
     *     tags={"Flight Comm"},
     *     summary="Fetch Staff Data",
     *     description="Fetch Staff Data",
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
     *         description="SSR Options Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="SSR Options Get Successfully",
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


    public function getStaffData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $flight = Flight::find($request->flight_id);
        if (!$flight) {
            return RESTAPIHelper::response('Flight not found', false, 'not_found');
        }

        $airport = Airport::where('id', $flight->departure_airport_id)->select('iata_code')->first();
        $airport_name = $airport->iata_code;
        $flight_airport_id = $flight->departure_airport_id;

        $datetime = $flight->flight_datetime;
        $date = \Illuminate\Support\Carbon::parse($datetime)->format('Y-m-d');

        $startDate = \Carbon\Carbon::parse($date . ' 00:00:00');
        $endDate = \Illuminate\Support\Carbon::parse($date . ' 23:59:59');

        $flight_id = $request->flight_id;
        $airport_id = $flight->departure_airport_id;
        $airline_id = $flight->airline_id;

        // Your existing flight queries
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


        $roster = Roster::where('rosters.airport_id', $airport_id)
            ->where('rosters.from', $date)
            ->where('rosters.to', $date)
            ->select('rosters.id')
            ->first();


        $employees = Employee::with(['leaves', 'notAvailable', 'staffAirlineServices'])
            ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
                $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', null);
            })
            ->whereHas('user', function ($query) use ($airport_id) {
                $query->where('airport_id', $airport_id);
            })
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get();

        // Process flight services data
        $flightServices = [];
        foreach ($flights as $key => $flight) {
            $times = [];

            if ($flight->turnaround_service == 1) {
                $turn_paired = app()->make('App\Services\FilghtSlaService')->getTurnPaired($flight->flight_info, $startDate, $endDate);
                if ($turn_paired) {
                    $times = calculate_flight_turnaround_time(
                        $flight->std,
                        $turn_paired->sta,
                        $turn_paired->turn_report_type,
                        $turn_paired->turn_release_type,
                        $flight->turn_report_type,
                        $flight->turn_release_type,
                        $flight->turn_release_time,
                        $flight->turn_report_time,
                        $turn_paired->turn_report_time,
                        $turn_paired->turn_release_time
                    );
                }
            } else {
                $times = calculate_flight_time(
                    $flights[0]->std,
                    $flights[0]->sta,
                    $flight->arr_report_type,
                    $flight->arr_release_type,
                    $flight->dep_report_type,
                    $flight->dep_release_type,
                    $flight->dep_release_time,
                    $flight->dep_report_time,
                    $flight->arr_report_time,
                    $flight->arr_release_time,
                    $flight->departure_service,
                    $flight->arrival_service
                );
            }


            $rosterServiceEmps = getRosterServices($roster->id ?? 0, $flight_id, 0, $flight->service_id);

            $excludedEmployeeIds = [];
            $assignedEmployees = [];

            foreach ($rosterServiceEmps as $rosterServiceEmp) {
                $excludedEmployeeIds[] = $rosterServiceEmp->employee_id;
                $assignedEmployees[] = [
                    'id' => $rosterServiceEmp->employee_id,
                    'name' => ($rosterServiceEmp->get_employee->first_name ?? '') . ' ' . ($rosterServiceEmp->get_employee->last_name ?? ''),
                    'department_id' => $rosterServiceEmp->department_id ?? 0
                ];
            }

            $excludedEmployeeIds = array_unique($excludedEmployeeIds);
            $availableEmployees = [];

            foreach ($employees as $employee) {
                if (!in_array($employee->id, $excludedEmployeeIds)) {
                    if ($employee->staffAirlineServices()->where('service_id', $flight->airline_sla_service_id)->where('airline_id', $flights[0]->airline_id)->exists()) {
                        $availableEmployees[] = [
                            'id' => $employee->id,
                            'name' => ($employee->first_name ?? '') . ' ' . ($employee->last_name ?? ''),
                            'department_id' => $employee->department_id ?? 0
                        ];
                    }
                }
            }

            $flightServices[] = [
                'service_id' => $flight->service_id,
                'abbr' => $flight->abbr,
                'staff_required' => ($flight->dep_staff_req ?? 0) + ($flight->arr_staff_req ?? 0) + ($flight->turn_staff_req ?? 0),
                'start_time' => isset($times['startTime']) ? dateTimeFormate($times['startTime'], 'H:i') : null,
                'end_time' => isset($times['endTime']) ? dateTimeFormate($times['endTime'], 'H:i') : null,
                'duration' => isset($times['startTime']) && isset($times['endTime']) ? timeDiff($times['startTime'], $times['endTime']) : null,
                'turnaround_service' => $flight->turnaround_service,
                'arrival_service' => $flight->arrival_service,
                'departure_service' => $flight->departure_service,
                'assigned_employees' => $assignedEmployees,
                'available_employees' => $availableEmployees
            ];
        }

        // Process roster services data
        $rosterServices = getRosterServices($roster->id ?? 0, $flight_id);
        $processedRosterServices = [];
        $serviceCount = [];

        foreach ($rosterServices as $rosterService) {
            $serviceKey = $rosterService->service->sla_service->abbr . '-' . $rosterService->service->service_id . '-' . $flights[0]->departure_service . '-' . $flights[0]->arrival_service . '-' . $flights[0]->turnaround_service;
            $serviceCount[$serviceKey] = ($serviceCount[$serviceKey] ?? 0) + 1;
            $isDuplicate = $serviceCount[$serviceKey] > 1;

            $processedRosterServices[] = [
                'id' => $rosterService->id,
                'employee_id' => $rosterService->employee_id,
                'employee_name' => ($rosterService->get_employee->first_name ?? '') . ' ' . ($rosterService->get_employee->last_name ?? ''),
                'service_abbr' => $rosterService->service->sla_service->abbr ?? '',
                'service_id' => $rosterService->service->service_id,
                'department_id' => $rosterService->department_id ?? 0,
                'is_duplicate' => $isDuplicate,
                'sla_times' => [
                    'start' => dateTimeFormate($rosterService->sla_time_in),
                    'end' => dateTimeFormate($rosterService->sla_time_out),
                    'duration' => timeDiff($rosterService->sla_time_in, $rosterService->sla_time_out)
                ],
                'planned_times' => [
                    'start' => dateTimeFormate($rosterService->time_in),
                    'end' => dateTimeFormate($rosterService->time_out)
                ],
                'actual_times' => [
                    'start' => dateTimeFormate($rosterService->actual_time_in),
                    'end' => dateTimeFormate($rosterService->actual_time_out)
                ],
                'service_flags' => [
                    'arrival_service' => $flights[0]->arrival_service,
                    'departure_service' => $flights[0]->departure_service,
                    'turnaround_service' => $flights[0]->turnaround_service
                ]
            ];
        }

        // Structure the complete API response
        $data = [
            'flight_info' => [
                'id' => $flight_id,
                'flight_number' => $flights[0]->flight_info ?? '',
                'itinerary' => $flights[0]->itinerary ?? '',
                'airline_id' => $flights[0]->airline_id ?? '',
                'scheduled_times' => [
                    'departure' => [
                        'std' => $flights[0]->departure_service == 1 ? dateTimeFormate($flights[0]->std, 'H:i') : null,
                        'etd' => $flights[0]->departure_service == 1 ? dateTimeFormate($flights[0]->etd, 'H:i') : null,
                        'atd' => $flights[0]->departure_service == 1 ? dateTimeFormate($flights[0]->atd, 'H:i') : null,
                    ],
                    'arrival' => [
                        'sta' => $flights[0]->arrival_service == 1 ? dateTimeFormate($flights[0]->sta, 'H:i') : null,
                        'eta' => $flights[0]->arrival_service == 1 ? dateTimeFormate($flights[0]->eta, 'H:i') : null,
                        'ata' => $flights[0]->arrival_service == 1 ? dateTimeFormate($flights[0]->ata, 'H:i') : null,
                    ]
                ],
                'service_flags' => [
                    'departure_service' => $flights[0]->departure_service ?? 0,
                    'arrival_service' => $flights[0]->arrival_service ?? 0,
                    'turnaround_service' => $flights[0]->turnaround_service ?? 0
                ]
            ],
            'airport_info' => [
                'name' => $airport_name,
                'id' => $flight_airport_id
            ],
            'roster' => [
                'id' => $roster->id ?? null,
                'date' => $date
            ],
            'flight_services' => $flightServices,
            'roster_services' => $processedRosterServices,
            'form_data' => [
                'airline_id' => $flights[0]->airline_id ?? '',
                'flight_scheduled_arrival_time' => $flights[0]->sta ?? '',
                'flight_scheduled_departure_time' => $flights[0]->std ?? '',
                'flight_id' => $flight_id
            ]
        ];

        return RESTAPIHelper::response($data, true, 'Staff data fetched successfully!');
    }

    // Send Staff Data in Chat

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/staff-send",
     *     operationId="submitStaff",
     *     tags={"Flight Comm"},
     *     summary="Staff send in Chat",
     *     description="Staff send in Chat",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"airport_id", "date", "airline_id", "flight_id", "services"},
     *
     *                 @OA\Property(
     *                     property="flight_id",
     *                     type="integer",
     *                     example=58213
     *                 ),
     *                 @OA\Property(
     *                     property="airport_id",
     *                     type="integer",
     *                     description="Airport ID where the flight operates",
     *                     example=337
     *                 ),
     *                 @OA\Property(
     *                     property="date",
     *                     type="string",
     *                     format="date",
     *                     description="Flight operation date",
     *                     example="2025-05-25"
     *                 ),
     *                 @OA\Property(
     *                     property="airline_id",
     *                     type="integer",
     *                     description="Airline ID",
     *                     example=49
     *                 ),
     *                 @OA\Property(
     *                     property="flight_scheduled_arrival_time",
     *                     type="string",
     *                     format="date-time",
     *                     description="Flight scheduled arrival time",
     *                     example="04:40"
     *                 ),
     *                 @OA\Property(
     *                     property="flight_scheduled_departure_time",
     *                     type="string",
     *                     format="date-time",
     *                     description="Flight scheduled departure time",
     *                     example="16:45"
     *                 ),

     *                 @OA\Property(
     *                     property="services",
     *                     type="array",
     *                     description="Array of employee service assignments",
     *                     @OA\Items(
     *                         type="object",
     *                         required={"service_id", "employee_id", "department_id"},
     *                         @OA\Property(
     *                             property="service_id",
     *                             type="integer",
     *                             description="Service ID",
     *                             example=433
     *                         ),
     *                         @OA\Property(
     *                             property="departure_service",
     *                             type="integer",
     *                             description="Departure service flag (0 or 1)",
     *                             example=1
     *                         ),
     *                         @OA\Property(
     *                             property="arrival_service",
     *                             type="integer",
     *                             description="Arrival service flag (0 or 1)",
     *                             example=0
     *                         ),
     *                         @OA\Property(
     *                             property="turnaround_service",
     *                             type="integer",
     *                             description="Turnaround service flag (0 or 1)",
     *                             example=0
     *                         ),
     *                         @OA\Property(
     *                             property="employee_id",
     *                             type="integer",
     *                             description="Employee ID to assign",
     *                             example=57
     *                         ),
     *                         @OA\Property(
     *                             property="department_id",
     *                             type="integer",
     *                             description="Department ID of the employee",
     *                             example=1
     *                         )
     *                     ),
     *                     example={
     *                         {
     *                             "service_id": 434,
     *                             "departure_service": 1,
     *                             "arrival_service": 0,
     *                             "turnaround_service": 0,
     *                             "employee_id": 391,
     *                             "department_id": 1
     *                         },
     *                         {
     *                             "service_id": 435,
     *                             "departure_service": 0,
     *                             "arrival_service": 1,
     *                             "turnaround_service": 0,
     *                             "employee_id": 413,
     *                             "department_id": 1
     *                         }
     *                     }
     *                 ),
     *                 @OA\Property(
     *                     property="serviceTimes",
     *                     type="array",
     *                     description="Array of service time schedules",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(
     *                             property="startTimeSla",
     *                             type="string",
     *                             format="date-time",
     *                             description="SLA start time",
     *                             example="2025-05-25 02:10"
     *                         ),
     *                         @OA\Property(
     *                             property="startTimeAct",
     *                             type="string",
     *                             format="date-time",
     *                             description="Actual start time",
     *                             example=""
     *                         ),
     *                         @OA\Property(
     *                             property="startTimePln",
     *                             type="string",
     *                             format="date-time",
     *                             description="Planned start time",
     *                             example="2025-05-25 02:10"
     *                         ),
     *                         @OA\Property(
     *                             property="releaseTimeSla",
     *                             type="string",
     *                             format="date-time",
     *                             description="SLA release time",
     *                             example="2025-05-25 03:40"
     *                         ),
     *                         @OA\Property(
     *                             property="releaseTimePln",
     *                             type="string",
     *                             format="date-time",
     *                             description="Planned release time",
     *                             example="2025-05-25 03:40"
     *                         ),
     *                         @OA\Property(
     *                             property="releaseTimeAct",
     *                             type="string",
     *                             format="date-time",
     *                             description="Actual release time",
     *                             example=""
     *                         )
     *                     ),
     *                     example={
     *                         {
     *                             "startTimeSla": "2025-05-25 02:10",
     *                             "startTimeAct": "2025-05-25 02:15",
     *                             "startTimePln": "2025-05-25 03:40",
     *                             "releaseTimeSla": "2025-05-25 03:40",
     *                             "releaseTimePln": "2025-05-25 03:40",
     *                             "releaseTimeAct": "2025-05-25 03:40"
     *                         },
     *                         {
     *                             "startTimeSla": "2025-05-25 02:10",
     *                             "startTimeAct": "2025-05-25 02:15",
     *                             "startTimePln": "2025-05-25 02:10",
     *                             "releaseTimeSla": "2025-05-25 03:40",
     *                             "releaseTimePln": "2025-05-25 03:40",
     *                             "releaseTimeAct": "2025-05-25 03:40"
     *                         }
     *                     }
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="SSR Submitted Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Unprocessable Entity",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(response=400, description="Bad request"),
     *     @OA\Response(response=404, description="Flight Not Found")
     * )
     */

     public function sendStaffData(Request $request){
//        return $request->all();

         $validator = Validator::make($request->all(), [
             'flight_id' => 'required|integer',
             'airport_id' => 'required|integer',
             'date' => 'required|date',
             'airline_id' => 'required|integer',
         ]);

         if ($validator->fails()) {
             $errors = $validator->errors()->toArray();
             foreach ($errors as $error) {
                 return RESTAPIHelper::response($error[0], false, 'validation_error');
             }
         }

         $date = $request->date;

         $airport_id = $request->airport_id;
         $airline_id = $request->airline_id;
         $flight_id = $request->flight_id;
         $services = $request->services;
         $serviceTimes = $request->serviceTimes;

         $roster = Roster::whereDate('from', $date)
             ->whereDate('to', $date)
             ->where('airport_id', $airport_id)
             ->first();
         if ($roster) {
             $airline_ids = json_decode($roster['airline_id'], true);
             if (!in_array($airline_id, $airline_ids)) {
                 $airline_ids[] = $airline_id;
             }
             $roster->update(['airline_id' => json_encode($airline_ids), 'status' => 1]);
         } else {
             $roster = Roster::create([
                 'airport_id' => $airport_id,
                 'airline_id' => json_encode([$airline_id]),
                 'from' => $date,
                 'to' => $date,
                 'airport_license' => 1,
                 'airline_license' => 1,
                 'status' => 1,
                 'type' => 1,
                 'created_at' => now(),
                 'updated_at' => now(),
             ]);
         }
         $rosterServiceIds = RosterService::where('roster_id', $roster->id)->where('flight_id', $flight_id)->pluck('id');
         RosterServiceClient::whereIn('roster_service_id', $rosterServiceIds)->update(['is_active' => 0]);
         if ($services) {
             foreach ($services as $key => $service) {
                 $employee_id = $service['employee_id'];
                 $department_id = $service['department_id'];
                 $service_id = $service['service_id'];
                 $departure_service = $service['departure_service'];
                 $arrival_service = $service['arrival_service'];
                 $turnaround_service = $service['turnaround_service'];
                 $startTimeSla = $serviceTimes[$key]['startTimeSla'];
                 $releaseTimeSla = $serviceTimes[$key]['releaseTimeSla'];
                 $startTimePln = $serviceTimes[$key]['startTimePln'];
                 $releaseTimePln = $serviceTimes[$key]['releaseTimePln'];
                 $startTimeAct = $serviceTimes[$key]['startTimeAct'];
                 $releaseTimeAct = $serviceTimes[$key]['releaseTimeAct'];

                 if ($employee_id) {

                     $rosterService = RosterService::updateOrCreate(
                         ['roster_id' => $roster->id, 'flight_id' => $flight_id, 'service_id' => $service_id],
                         [
                             'roster_id' => $roster->id,
                             'flight_id' => $flight_id,
                             'service_id' => $service_id,
                             'created_at' => now(),
                             'updated_at' => now(),
                         ]
                     );

                     $formattedDate = Carbon::parse($startTimeSla)->format('Y-m-d');

                     $sla_time_in = Carbon::parse($startTimeSla)->format('Y-m-d H:i');
                     $sla_time_out = Carbon::parse($releaseTimeSla)->format('Y-m-d H:i');
                     $start_time_act = null;
                     $release_time_act = null;
                     $start_time_pln = null;
                     $release_time_pln = null;
                     if ($startTimeAct) {
                         $start_time_act = Carbon::parse($startTimeAct)->format('Y-m-d H:i');
                     }
                     if ($releaseTimeAct) {
                         $release_time_act = Carbon::parse($releaseTimeAct)->format('Y-m-d H:i');
                     }
                     if ($startTimePln) {
                         $start_time_pln = Carbon::parse($startTimePln)->format('Y-m-d H:i');
                     }
                     if ($releaseTimePln) {
                         $release_time_pln = Carbon::parse($releaseTimePln)->format('Y-m-d H:i');
                     }
                     RosterServiceClient::create([
                         'roster_id' => $roster->id,
                         'roster_service_id' => $rosterService->id,
                         'employee_id' => $employee_id,
                         'airline_id' => $airline_id,
                         'flight_id' => $flight_id,
                         'airport_id' => $airport_id,
                         'department_id' => $department_id,
                         'roster_type_id' => 1,
                         'sla_id' => $service_id,
                         'is_active' => 1,
                         'date' => $formattedDate,
                         'time_in' => $start_time_pln ?? Null,
                         'time_out' => $release_time_pln ?? Null,
                         'actual_time_in' => $start_time_act ?? Null,
                         'actual_time_out' => $release_time_act ?? Null,
                         'dep_service' => $departure_service ?? 0,
                         'arr_service' => $arrival_service ?? 0,
                         'turn_around_service' => $turnaround_service,
                         'last_modified_by_id' => \Illuminate\Support\Facades\Auth::user()->id,
                         'user_ip' => request()->ip(),
                         'sla_time_in' => $sla_time_in,
                         'sla_time_out' => $sla_time_out,
                         'user_id' => Auth::user()->id,
                         'created_at' => now(),
                         'updated_at' => now(),
                     ]);
                 }
             }
         }


//         $chat  = $this->sendChat($request);


         return RESTAPIHelper::response('Staff data sent successfully!', true, 'staff_data_sent');
     }


//    public function sendChat($request)
//    {
//        if (!empty($request->services)) {
//            $group = '';
//            $staff_data = [];
//
//            $group .= '<table class="table chat-table">
//            <thead>
//                <tr>
//                    <th>Service Name</th>
//                    <th>Employee Name</th>
//                </tr>
//            </thead>
//            <tbody>';
//
//            $grouped = collect($request->services)->groupBy('service_id');
//
//            foreach ($grouped as $service_id => $serviceGroup) {
//                $service = AirlineSlaService::find($service_id);
//                $serviceName = $service ? $service->abbr : 'Unknown';
//
//                $isFirstRow = true;
//                $employees = [];
//
//                foreach ($serviceGroup as $entry) {
//                    $employee = Employee::find($entry['employee_id']);
//                    $employeeName = $employee ? $employee->first_name . ' ' . $employee->last_name : 'Unknown';
//                    $employees[] = $employeeName;
//
//                    $group .= '<tr>';
//                    $group .= $isFirstRow ? '<td>' . $serviceName . '</td>' : '<td></td>';
//                    $group .= '<td>' . $employeeName . '</td>';
//                    $group .= '</tr>';
//
//                    $isFirstRow = false;
//                }
//
//                $staff_data[] = [
//                    'Service Name' => $serviceName,
//                    'Employee Name' =>$employees,
//                ];
//            }
//
//            $group .= '</tbody></table>';
//
//            $group = trim(preg_replace('/\s+/', ' ', $group));
//
//            $data = [
//                'flight_id' => $request->flight_id,
//                'sender_id' => \Illuminate\Support\Facades\Auth::user()->id,
//                'other' => "<div class='rounded'>{$group}</div>",
//                'message_from' => 'STAFF',
//                'json_chat'  => json_encode($staff_data),
//            ];
//
//            $chat = Chat::create($data);
//
//            if (!empty($chat)) {
//                $users = User::where('id', '!=', Auth::user()->id)->pluck('id');
//
//                $recipients = $users->map(function ($user_id) use ($chat) {
//                    return [
//                        'chat_id' => $chat->id,
//                        'recipient_id' => $user_id,
//                        'created_at' => now(),
//                        'updated_at' => now(),
//                    ];
//                });
//
//                ChatRecipient::insert($recipients->toArray());
//            }
//
//            return $chat;
//        }
//
//        return null;
//    }

    // End Staff

    public function aircraftType(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $flight_id = $request->flight_id;

        $flight = Flight::select('id', 'airline_id')->where('id', $flight_id)->first();

        if (!$flight) {
            return RESTAPIHelper::response('Flight not found.', false, 'not_found');
        }

        $aircraftTypes = AircraftType::select('id', 'name', 'iata_name', 'icao', 'airline_id')
            ->orderBy('name', 'asc')
            ->where('airline_id', $flight->airline_id)
            ->get();

        $data = $aircraftTypes->map(function ($type) {
            return [
                'id' => $type->id,
                'name' => $type->name,
                'iata_name' => $type->iata_name,
                'icao' => $type->icao,
            ];
        });

        return RESTAPIHelper::response($data, true, 'Aircraft types fetched successfully');
    }



    // Get Aircraft Registration

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/get-aircraft-reg",
     *     operationId="getAircraftRegistration",
     *     tags={"Flight Comm"},
     *     summary="Get Aircraft Registration",
     *     description="Get Aircraft Registration",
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
     *         description="Aircraft Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Aircraft Get Successfully",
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

    public function aircraftRegistration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $flight_id = $request->flight_id;

        $flight = Flight::select('id', 'airline_id')->where('id', $flight_id)->first();

        if (!$flight) {
            return RESTAPIHelper::response('Flight not found.', false, 'not_found');
        }

        $aircrafts = Aircraft::select('id', 'name', 'mvt_name')
            ->orderBy('name', 'asc')
            ->where('airline_id', $flight->airline_id)
            ->get();

        $data = $aircrafts->map(function ($aircraft) {
            return [
                'id' => $aircraft->id,
                'name' => $aircraft->name,
                'mvt_name' => $aircraft->mvt_name,
            ];
        });

        return RESTAPIHelper::response($data, true, 'Aircraft fetched successfully');


    }



    // Get Flight Numbers For TRC and Ckin

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/get-flight-no",
     *     operationId="getFlightNumbers",
     *     tags={"Flight Comm"},
     *     summary="Get Flight Number",
     *     description="Get Flight Number",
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
     *         description="Flight Number Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Flight Number Get Successfully",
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
    public function flightNumber(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $flight_id = $request->flight_id;

        $flight = Flight::select('id', 'airline_id', 'flight_info')->where('id', $flight_id)->first();

        if (!$flight) {
            return RESTAPIHelper::response('Flight not found.', false, 'not_found');
        }


        $flight_numbers = FlightNumber::where('airline_id', $flight->airline_id)->get();


        $data = $flight_numbers->map(function ($flight_number) use ($flight) {
            $departure_airport = $flight_number->departureAirport ? $flight_number->departureAirport->iata_code : '';
            $arrival_airport = $flight_number->arrivalAirport ? $flight_number->arrivalAirport->iata_code : '';

            return [
                'flight_id' => $flight_number->id,
                'flight_info' => $flight_number->flight_info . ' (' . $departure_airport . '-' . $arrival_airport . ')',
            ];
        });

        return RESTAPIHelper::response($data, true, 'Flight numbers fetched successfully');
    }

    //End Flight Numbers For TRC and Ckin


    // Occ Start

    // Get Airlines

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/get-airlines",
     *     operationId="airline",
     *     tags={"Flight Comm"},
     *     summary="Get Airlines for Occ",
     *     description="Get Airlines for Occ",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Airline Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Airline Get Successfully",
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

    public function airlines(Request $request)
    {
        $airlines = Airline::select('id', 'name', 'iata', 'icao')->get();


        $data = $airlines->map(function ($airline) {
            return [
                'id' => $airline->id,
                'iata' => $airline->iata,
                'icao' => $airline->icao,
                'name' => $airline->name,
            ];
        });

        return RESTAPIHelper::response($data, true, 'Airlines get successfully!');
    }

    // End Airline

    // Get Flight number thorugh Airline

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/get-airline-flight-number",
     *     operationId="getAirlineFlightNumber",
     *     tags={"Flight Comm"},
     *     summary="Get Flight Number through Airline ID in OCC",
     *     description="Get Flight Number through Airline ID in OCC",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *                 required={"airline_id"},
     *                 @OA\Property(
     *                     property="airline_id",
     *                     type="number",
     *                     format="int",
     *                     example="49"
     *                 ),
     *
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Flight Numbers get successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Flight Numbers get successfully",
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

    public function getFlightNoThroughAirlin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'airline_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $flightNumbers = FlightNumber::where('airline_id', $request->airline_id)->select('id', 'flight_info')->get();

        $data = $flightNumbers->map(function ($flt_no) {
            return [
                'id' => $flt_no->id,
                'flight_info' => $flt_no->flight_info,
            ];
        });

        return RESTAPIHelper::response($data, true, 'Flight Numbers get successfully!');
    }

    //End Get Flight number thorugh Airline


    // Get Aiports

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/get-airports",
     *     operationId="airport",
     *     tags={"Flight Comm"},
     *     summary="Get Airports for Occ",
     *     description="Get Airports for Occ",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Airports get successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Airports get successfully",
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
    public function airports(Request $request)
    {
        $airports = Airport::select('id', 'handling_airport', 'iata_code', 'icao_code')
            ->where('handling_airport', 1)->get();


        $data = $airports->map(function ($airports) {
            return [
                'id' => $airports->id,
                'iata' => $airports->iata_code,
                'icao' => $airports->icao_code,
            ];
        });

        return RESTAPIHelper::response($data, true, 'Airports get successfully!');
    }

    // End Airports

    // Save Occ

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/occ-send",
     *     operationId="sendOcc",
     *     tags={"Flight Comm"},
     *     summary="Send Occ Message",
     *     description="Send Occ Message",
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
     *                 @OA\Property(
     *                      property="from",
     *                      type="string",
     *                      format="date",
     *                      description="Start date of the broadcast range",
     *                      example="24-May-2025"
     *                  ),
     *                  @OA\Property(
     *                      property="to",
     *                      type="string",
     *                      format="date",
     *                      description="End date of the broadcast range",
     *                      example="31-May-2025"
     *                  ),
     *                  @OA\Property(
     *                      property="airline",
     *                      type="integer",
     *                      description="Selected airline ID",
     *                      example=49
     *                  ),
     *                  @OA\Property(
     *                      property="airport",
     *                      type="array",
     *                      @OA\Items(type="integer"),
     *                      example={337, 339}
     *                  ),
     *
     *                  @OA\Property(
     *                      property="flight_no",
     *                      type="array",
     *                      @OA\Items(type="integer"),
     *                      example={22, 23}
     *                  ),
     *
     *                  @OA\Property(
     *                      property="type",
     *                      type="string",
     *                      enum={"departure", "arrival", "all"},
     *                      description="Filter type: DEPARTURE, ARRIVAL, or ALL",
     *                      example="all"
     *                  ),
     *                  @OA\Property(
     *                      property="broadcast_message",
     *                      type="string",
     *                      description="Message to be broadcasted",
     *                      example="Due to weather conditions, all departures are delayed by 30 minutes."
     *                  )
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

    public function sendOCC(Request $request, FlightChatNotifier $notifier)
    {
        $occ = occ_save($request, $notifier);

        if ($occ) {

            $data = [
                'sender_id' => Auth::user()->id,
                'message_from' => 'OCC',
            ];
            return RESTAPIHelper::response($data, true, 'OCC sent successfully!');

        }

        return RESTAPIHelper::response([], false, 'Failed to send OCC data');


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





    // Get All Airlines

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/upload-logo",
     *     operationId="uploadLogo",
     *     tags={"Flight Comm"},
     *     summary="Upload Logo",
     *     description="Upload Logo for Airline",
     *     security={{ "bearerAuth": {} }},

     *     @OA\Response(
     *          response=200,
     *          description="Upload Successfully",
     *          @OA\JsonContent()
     *      ),
     *          @OA\Response(
     *          response=201,
     *          description="Upload Successfully",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Unprocessable Entity",
     *          @OA\JsonContent()
     *      ),
     *
     *      @OA\Response(response=400, description="Bad request"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */



    // Upload Logo for Airline

    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/upload-logo",
     *     operationId="uploadLogo",
     *     tags={"Flight Comm"},
     *     summary="Upload Logo",
     *     description="Upload Logo for Airline",
     *     security={{ "bearerAuth": {} }},
     *
     *     @OA\RequestBody(
     *
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(

     *                 @OA\Property(
     *                      property="airline_id",
     *                      type="number",
     *                      format="int",
     *                      example="2"
     *                  ),
     *                 @OA\Property(
     *                     property="file",
     *                     type="string",
     *                     format="binary",
     *                     description="File to upload"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *          response=200,
     *          description="Upload Successfully",
     *          @OA\JsonContent()
     *      ),
     *          @OA\Response(
     *          response=201,
     *          description="Upload Successfully",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Unprocessable Entity",
     *          @OA\JsonContent()
     *      ),
     *
     *      @OA\Response(response=400, description="Bad request"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */

    public function uploadLogo(Request $request)
    {

        $airline = Airline::where('id', $request->airline_id)->first();
        if (!$airline) {
            return RESTAPIHelper::response('Airline not found.', false, 'not_found');
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $destinationPath = public_path('storage/airline_img/');
            $file->move($destinationPath, $fileName);

            // Update logo path
            $airline->mobile_logo =  $fileName;
            $airline->save();
        }

        $data = [
            'id' => $airline->id,
            'name' => $airline->name,
            'logo' => $airline->mobile_logo ? asset('storage/airline_img/' . $airline->mobile_logo ) : null,
        ];


        return RESTAPIHelper::response($data, true, 'Image Uploaded successfully!');

    }


    // Get PTS Flights
    /**
     * @OA\Post(
     *     path="/api/v1/flight-comm/pts-all-flights",
     *     operationId="PTS All Flights",
     *     tags={"Flight Comm"},
     *     summary="Get All Flights For PTS",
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

    public function allPTSFlights(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate = Carbon::parse($request->date);
        $startDate = $currentDate->startOfDay();
        $endDate = $currentDate->copy()->endOfDay();




        $query = Flight::select('id', 'flight_info', 'airline_id', 'departure_airport_id',
            'arrival_airport_id', 'scheduled_departure_time', 'scheduled_arrival_time', 'status')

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




        //ALL FLIGHTS
        $all_flights = $flights->map(function ($item) use ($h_airports, $startDate, $endDate,) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            $departureAirport = Airport::where('id',$item->departure_airport_id)->select('id','iata_code')->first();
            $arrivalAirport = Airport::where('id',$item->arrival_airport_id)->select('id','iata_code')->first();

            return [
                'id' => $item->id,
                'flight_info' => $item->flight_info,
                'departure_airport' => $departureAirport?->iata_code,
                'arrival_airport' => $arrivalAirport?->iata_code,
            ];

//            return $item;
        })->filter()->values();




        $data = [
            'all_flights' => $all_flights,

        ];


        return RESTAPIHelper::response($data, true, 'Flights Get Successfully!');


    }


}


