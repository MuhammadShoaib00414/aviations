<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\FlightSchedule;
use Carbon\Carbon;
use App\Http\Resources\FlightCommModalResource;
use App\Models\Admin\Messages;
use App\Models\Admin\Flight;
use App\Models\Chat;
use App\Models\ChatRecipient;
use App\Models\User;
use App\Models\Arr;
use App\Models\Fhr;
use App\Models\Dsr;
use App\Models\Occ;
use App\Models\ChatSsr;
use App\Models\Pts;
use App\Models\TRC;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Aircraft;
use App\Models\Admin\FlightNumber;
use Auth;
use Yajra\DataTables\Facades\DataTables;

class FlightCommController extends Controller
{
    public function index(Request $request)
    {
        $currentDate    = Carbon::now();
        $today      =   $currentDate->format('l, d F Y');
        return view('pages.apps.flight-comms.flight-comms',compact('today'));
    }

    public function flightCommsDataNew(Request $request)
    {
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate = Carbon::parse($request->date);
        $startDate = $currentDate->startOfDay();
        $endDate = $currentDate->copy()->endOfDay();
        $flight_id = \Request::get('flight_id');

        $query = Flight::with([
            'airline:id,picture',
            'departureAirport',
            'arrivalAirport',
            'aircraft',
            'aircraft.aircraftType:id,icao',
            'flightDelays',
            'messages'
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

        $query->where(function ($query) use ($h_airports) {
            $query->whereIn('departure_airport_id', $h_airports)
                  ->orWhereIn('arrival_airport_id', $h_airports);
        });

        $flights = $query->orderByRaw("
            CASE
                WHEN arrival_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_arrival_time
                WHEN departure_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_departure_time
            END ASC
        ")->get();

        //DEPARTURE FLIGHTS
            $departure_flights = $flights->filter(function ($schedule) use ($h_airports) {
                    return in_array($schedule->departure_airport_id, $h_airports);
                });

            $departure_flights = $departure_flights->map(function ($item) use ($h_airports, $flight_id,$startDate, $endDate) {
                if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                    return null;
                }
                return [
                    'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
                ];
            })->filter()->values();
        //DEPARTURE FLIGHTS

        //ARRIVAL FLIGHTS
            $arrival_flights = $flights->filter(function ($schedule) use ($h_airports) {
                    return in_array($schedule->arrival_airport_id, $h_airports);
                });

            $arrival_flights = $arrival_flights->map(function ($item) use ($h_airports, $flight_id,$startDate, $endDate) {
                if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                    return null;
                }
                return [
                    'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
                ];
            })->filter()->values();
        //ARRIVAL FLIGHTS

        //ALL FLIGHTS
            $all_flights = $flights->map(function ($item) use ($h_airports, $flight_id,$startDate, $endDate) {
                if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                    return null;
                }
                return [
                    'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
                ];
            })->filter()->values();
        //ARRIVAL FLIGHTS

        //CANCELLED FLIGHTS
            $cancelled_flights = $flights->filter(function ($schedule)  {
                    return ($schedule->status == "Cancelled");
                });

            $cancelled_flights = $cancelled_flights->map(function ($item) use ($h_airports, $flight_id,$startDate, $endDate) {
                if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                    return null;
                }
                return [
                    'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
                ];
            })->filter()->values();
        //CANCELLED FLIGHTS

        return response()->json([
            'departure_flights' =>  $departure_flights,
            'arrival_flights'   =>  $arrival_flights,
            'all_flights'       =>  $all_flights,
            'cancelled_flights' =>  $cancelled_flights,
        ]);
    }

    public function flightCommsData(Request $request)
    {
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $tab = $request->tab;
        $currentDate = Carbon::parse($request->date);
        $startDate = $currentDate->startOfDay();
        $endDate = $currentDate->copy()->endOfDay();
        $flight_id = \Request::get('flight_id');

        $query = Flight::with([
            'airline:id,picture',
            'departureAirport',
            'arrivalAirport',
            'aircraft',
            'aircraft.aircraftType:id,icao',
            'flightDelays',
            'messages'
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
        ->where('status', '<>', 'Removed');

        $query = $this->applyTabFilter($query, $tab, $h_airports, $startDate, $endDate);

        $flights = $query->orderByRaw("
            CASE
                WHEN arrival_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_arrival_time
                WHEN departure_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_departure_time
            END ASC
        ")->get();

        $flightsData = $flights->map(function ($item) use ($h_airports, $startDate, $endDate, $flight_id) {
            return $this->filterAndFormatFlightData($item, $h_airports, $startDate, $endDate, $flight_id);
        })->filter()->values();

        return response()->json(['data' => $flightsData]);
    }

    private function applyTabFilter($query, $tab, $h_airports, $startDate, $endDate)
    {
        switch ($tab) {
            case "arrival_flights":
                $query->whereIn('arrival_airport_id', $h_airports)
                      // ->whereNotNull('sta')
                      ->whereBetween('scheduled_arrival_time', [$startDate, $endDate]);
                break;
            case "cancelled_flights":
                $query->where('status', 'Cancelled')
                      ->where(function ($query) use ($h_airports) {
                          $query->whereIn('departure_airport_id', $h_airports)
                                ->whereNotNull('std')
                                ->orWhereIn('arrival_airport_id', $h_airports)
                                ->whereNotNull('sta');
                      })
                      ->whereBetween('scheduled_arrival_time', [$startDate, $endDate])
                      ->whereBetween('scheduled_departure_time', [$startDate, $endDate]);
                break;
            case "all_flights":
                $query->where(function ($query) use ($h_airports) {
                    $query->whereIn('departure_airport_id', $h_airports)
                          // ->whereNotNull('std')
                          ->orWhereIn('arrival_airport_id', $h_airports);
                          // ->whereNotNull('sta');
                })
                ->whereBetween('scheduled_arrival_time', [$startDate, $endDate])
                ->whereBetween('scheduled_departure_time', [$startDate, $endDate]);
                break;
            default:
                $query->whereIn('departure_airport_id', $h_airports)
                      // ->whereNotNull('std')
                      ->whereBetween('scheduled_departure_time', [$startDate, $endDate]);
                break;
        }
        return $query;
    }

    private function filterAndFormatFlightData($item, $h_airports, $startDate, $endDate, $flight_id)
    {
        if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
            return null;
        }

        return [
            'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
        ];
    }

    private function isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)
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

    public function mark_chat_seen(Request $request)
    {
        $chatIds = Chat::where('flight_id',$request->flight_id)->where('sender_id','<>',auth()->user()->id)->pluck('id');
        if (!empty($chatIds)) {
            ChatRecipient::whereIn('chat_id',$chatIds)
                ->where('recipient_id',auth()->user()->id)
                ->where('is_seen',0)
                ->update([
                    'is_seen'   =>  1,
                ]);
        }
    }


    /*public function index(Request $request ){
        $h_airports = Airport::where('handling_airport',1)->pluck('id')->toArray();

        if (!empty($request->date)) {
            $currentDate    =   Carbon::parse($request->date);
        } else {
            $currentDate    = Carbon::now();
        }

        $startDate             = $currentDate->startOfDay();
        $endDate               = $currentDate->copy()->endOfDay();

        $today      =   $currentDate->format('l, d F Y');

        $data       =   array();

        $query = Flight::with('airline:id,picture', 'departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->withCount('messages')
            ->withCount(['chats' => function ($query)  {
                $query->join('chat_recipients', 'chats.id', '=', 'chat_recipients.chat_id')
                      ->where('chat_recipients.recipient_id', auth()->user()->id ?? 0)
                      ->where('chat_recipients.is_seen', 0);
            }])
            ->whereNotNull('airline_id')
            ->whereNotNull('arrival_airport_id')
            ->whereNotNull('departure_airport_id')
            ->where('status','<>','Removed');

        // $query->where(function ($query) use ($h_airports) {
        //     $query->where(function($q) use ($h_airports) {
        //         $q->whereIn('departure_airport_id', $h_airports)
        //           ->whereNotNull('std');
        //     })
        //     ->orWhere(function($q) use ($h_airports) {
        //         $q->whereIn('arrival_airport_id', $h_airports)
        //           ->whereNotNull('sta');
        //     });
        // });

        // $query->where(function ($query) use ($startDate, $endDate) {
        //     $query->where('scheduled_arrival_time', '>=', $startDate)
        //         ->where('scheduled_departure_time', '<=', $endDate);
        // });

        $query->where(function ($query) use ($h_airports) {
            $query->whereIn('departure_airport_id', $h_airports)
                  ->whereNotNull('std');
        })
        ->where(function ($query) use ($startDate, $endDate) {
            $query->where('scheduled_departure_time', '>=', $startDate)
                ->where('scheduled_departure_time', '<=', $endDate);
        });

        $flightSchedules = $query->orderByRaw("
                CASE
                    WHEN arrival_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_arrival_time
                    WHEN departure_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_departure_time
                END ASC
            ")->get();


        foreach($flightSchedules as $item){
            if (!in_array($item->arrival_airport_id,$h_airports) && (!empty($tab) && $tab == "arrival_flights")) {
                    continue;
                }

                $scheduledDepartureTime = Carbon::parse($item->scheduled_departure_time);
                if (in_array($item->departure_airport_id,$h_airports) && (!$scheduledDepartureTime->between($startDate, $endDate))) {
                    continue;
                }

            $aircraft_aircraft_gate = "";

            if(!empty($item->aircraftType?->icao)) {
                $aircraft_aircraft_gate .= "| "."{$item->aircraftType?->icao}";
            }

            if(!empty($item->aircraft?->name)) {
                $aircraft_aircraft_gate .= ' | '.$item->aircraft?->name;
            }

            $flight_delays = "";
            if (isset($item->flightDelays) && count($item->flightDelays) > 0) {
                if (count($item->flightDelays) > 1) {
                    foreach ($item->flightDelays as $key => $delay) {
                        if ($key == 0) {
                            $flight_delays .= $delay->delay_type;
                        }
                        $flight_delays .= '/'.$delay->delay_code;
                    }
                } else {
                    foreach ($item->flightDelays as $key => $delay) {
                        $flight_delays .= $delay->delay_type.$delay->delay_code.'/'.$delay->delay_date.' | ';
                    }
                }
            }

            $flight_delays = trim($flight_delays,' | ');
            $data[]=[
                'flight_id'=>  $item->id,
                'flight_info'=>  $item->flight_info ?? '',
                'aircraft_aircraft_gate' =>  $aircraft_aircraft_gate,
                'airline_picture' =>  $item->airline->picture ?? '',
                'departure_code' => $item->departureAirport->iata_code ?? '',
                'arrival_code' => $item->arrivalAirport->iata_code ?? '',
                'departure_airport_id' => $item->departure_airport_id,
                'arrival_airport_id'  =>  $item->arrival_airport_id,
                'flight_delays' =>  $flight_delays,
                'chats_count'    =>  $item->chats_count,
                'messages_count'    =>  $item->messages_count,
                'status'    =>  $item->status,
                'atd' => formatTimestamps($item->atd),
                'std' => formatTimestamps($item->std),
                'etd' => formatTimestamps($item->etd),
                'ptd' => formatTimestamps($item->ptd),
                'ata' => formatTimestamps($item->ata),
                'sta' => formatTimestamps($item->sta),
                'pta' => formatTimestamps($item->pta),
                'eta' => formatTimestamps($item->eta),
            ];
        }
        $total_count =  count($flightSchedules);

        return view('pages.apps.flight-comms.flight-comms',compact('flightSchedules','today','data','total_count','h_airports'));
    }*/

    /*public function index(Request $request ){
        $h_airports = Airport::where('handling_airport',1)->pluck('id')->toArray();

        $currentDate           = Carbon::now();
        $startDate             = $currentDate->startOfDay();
        $endDate               = $currentDate->copy()->endOfDay();

        $today      =   $currentDate->format('l, d F Y');

        $data       =   array();
        $currentDateTime = Carbon::now();

        $flightSchedules = Flight::with('airline:id,picture', 'departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao', 'flightDelays')
            ->withCount('messages')
            ->withCount(['chats' => function ($query) {
                $query->join('chat_recipients', 'chats.id', '=', 'chat_recipients.chat_id')
                      ->where('chat_recipients.recipient_id', auth()->user()->id ?? 0)
                      ->where('chat_recipients.is_seen', 0);
            }])
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                      ->where('scheduled_departure_time', '<=', $endDate);
            })
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                      ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->whereNotNull('airline_id')
            ->orderByRaw("
                CASE
                    WHEN scheduled_arrival_time < ? THEN 1
                    ELSE 0
                END,
                CASE
                    WHEN scheduled_departure_time >= ? THEN 0
                    ELSE 1
                END,
                scheduled_departure_time ASC
            ", [$currentDateTime, $currentDateTime])
            ->get();

        foreach($flightSchedules as $item){
            if (!in_array($item->arrival_airport_id,$h_airports)) {
                continue;
            }
            $aircraft_aircraft_gate = "";
            // $capacityString             = "";

            // $capacityString             = ($item->capacity_c ? $item->capacity_c . ' ' : '')
            //                         . ($item->capacity_j ? $item->capacity_j . ' ' : '')
            //                         . ($item->capacity_w ? $item->capacity_w . ' ' : '')
            //                         . ($item->capacity_s ? $item->capacity_s . ' ' : '')
            //                         . ($item->capacity_y ? $item->capacity_y . ' ' : '')
            //                         . ($item->capacity_m ? $item->capacity_m . ' ' : '')
            //                         . ($item->capacity_f ? $item->capacity_f . ' ' : '');

            if(!empty($item->aircraftType?->icao)) {
                $aircraft_aircraft_gate .= "| "."{$item->aircraftType?->icao}";
            }

            if(!empty($item->aircraft?->name)) {
                $aircraft_aircraft_gate .= ' | '.$item->aircraft?->name;
            }
            // if(!empty($capacityString)) {
            //     $aircraft_aircraft_gate .= " | {$capacityString}";
            // }

            $flight_delays = "";
            if (isset($item->flightDelays) && count($item->flightDelays) > 0) {
                if (count($item->flightDelays) > 1) {
                    foreach ($item->flightDelays as $key => $delay) {
                        if ($key == 0) {
                            $flight_delays .= $delay->delay_type;
                        }
                        $flight_delays .= '/'.$delay->delay_code;
                    }
                } else {
                    foreach ($item->flightDelays as $key => $delay) {
                        $flight_delays .= $delay->delay_type.$delay->delay_code.'/'.$delay->delay_date.' | ';
                    }
                }
            }

            $flight_delays = trim($flight_delays,' | ');
            $data[]=[
                'flight_id'=>  $item->id,
                'flight_info'=>  $item->flight_info ?? '',
                'aircraft_aircraft_gate' =>  $aircraft_aircraft_gate,
                'airline_picture' =>  $item->airline->picture ?? '',
                'departure_code' => $item->departureAirport->iata_code ?? '',
                'arrival_code' => $item->arrivalAirport->iata_code ?? '',
                'departure_airport_id' => $item->departure_airport_id,
                'arrival_airport_id'  =>  $item->arrival_airport_id,
                'flight_delays' =>  $flight_delays,
                'chats_count'    =>  $item->chats_count,
                'messages_count'    =>  $item->messages_count,
                'atd' => formatTimestamps($item->atd),
                'std' => formatTimestamps($item->std),
                'etd' => formatTimestamps($item->etd),
                'ptd' => formatTimestamps($item->ptd),
                'ata' => formatTimestamps($item->ata),
                'sta' => formatTimestamps($item->sta),
                'pta' => formatTimestamps($item->pta),
                'eta' => formatTimestamps($item->eta),
            ];
        }
        $total_count =  count($flightSchedules);

        return view('pages.apps.flight-comms.flight-comms',compact('flightSchedules','today','data','total_count','h_airports'));
    }*/

    /*public function flightCommsFilter(Request $request)
    {
        $h_airports = Airport::where('handling_airport',1)->pluck('id')->toArray();
        $currentDate            =   Carbon::parse($request->date);
        $startDate              =   $currentDate->startOfDay();
        $endDate                =   $currentDate->copy()->endOfDay();
        $today                  =   $currentDate->format('l, d F Y');
        $data                   =   array();
        $tab                    =   $request->tab??'';
        $flight_id              =   $request->flight_id??'';

        $query = Flight::with('airline:id,picture', 'departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->withCount('messages')
            ->withCount(['chats' => function ($query)  {
                $query->join('chat_recipients', 'chats.id', '=', 'chat_recipients.chat_id')
                      ->where('chat_recipients.recipient_id', auth()->user()->id ?? 0)
                      ->where('chat_recipients.is_seen', 0);
            }])
            ->whereNotNull('airline_id')
            ->whereNotNull('arrival_airport_id')
            ->whereNotNull('departure_airport_id')
            ->where('status','<>','Removed');

        if (request()->has('search')) {
            $searchValue = request('search');
            $query->where(function($q) use ($searchValue) {
                $q->where('flight_info', 'like', "%" . $searchValue . "%")
                    ->orWhere('std', 'like', "%" . $searchValue . "%")
                    ->orWhere('etd', 'like', "%" . $searchValue . "%")
                    ->orWhere('atd', 'like', "%" . $searchValue . "%")
                    ->orWhere('abn', 'like', "%" . $searchValue . "%")
                    ->orWhere('sta', 'like', "%" . $searchValue . "%")
                    ->orWhere('eta', 'like', "%" . $searchValue . "%")
                    ->orWhereHas('departureAirport', function($q) use ($searchValue) {
                        $q->where('iata_code', 'LIKE', "%$searchValue%");
                    })
                    ->orWhereHas('arrivalAirport', function($q) use ($searchValue) {
                        $q->where('iata_code', 'LIKE', "%$searchValue%");
                    })
                    ->orWhereHas('aircraftType', function($q) use ($searchValue) {
                        $q->where('iata_name', 'LIKE', "%$searchValue%");
                    })
                    ->orWhereHas('aircraft', function($q) use ($searchValue) {
                        $q->where('name', 'LIKE', "%$searchValue%");
                    });
            });
        }

        if (!empty($tab) && $tab == "arrival_flights") {
            $query->where(function ($query) use ($h_airports) {
                $query->whereIn('arrival_airport_id', $h_airports)
                      ->whereNotNull('sta');
            });
            $query->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            });
            $flightSchedules = $query->orderBy('scheduled_arrival_time','ASC')->get();
        } elseif (!empty($tab) && $tab == "departure_flights") {
            $query->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                      ->whereNotNull('std');
            })
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_departure_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            });
            $flightSchedules = $query->orderBy('scheduled_departure_time','ASC')->get();
        } elseif (!empty($tab) && $tab == "cancelled_flight") {
            $query->where('status','Cancelled');

            $query->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            });

            $query->where(function ($query) use ($h_airports) {
                $query->where(function($q) use ($h_airports) {
                    $q->whereIn('departure_airport_id', $h_airports)
                      ->whereNotNull('std');
                })
                ->orWhere(function($q) use ($h_airports) {
                    $q->whereIn('arrival_airport_id', $h_airports)
                      ->whereNotNull('sta');
                });
            });
            $flightSchedules = $query->orderBy('scheduled_departure_time','ASC')->get();
        } else {
            $query->where(function ($query) use ($h_airports) {
                $query->where(function($q) use ($h_airports) {
                    $q->whereIn('departure_airport_id', $h_airports)
                      ->whereNotNull('std');
                })
                ->orWhere(function($q) use ($h_airports) {
                    $q->whereIn('arrival_airport_id', $h_airports)
                      ->whereNotNull('sta');
                });
            });

            $query->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            });

            $flightSchedules = $query->orderByRaw("
                CASE
                    WHEN arrival_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_arrival_time
                    WHEN departure_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_departure_time
                END ASC
            ")->get();
            // ;orderBy('scheduled_arrival_time','ASC')->orderBy('scheduled_departure_time','ASC')->get();
        }


        foreach($flightSchedules as $item){
                if (!in_array($item->arrival_airport_id,$h_airports) && (!empty($tab) && $tab == "arrival_flights")) {
                    continue;
                }

                $scheduledDepartureTime = Carbon::parse($item->scheduled_departure_time);
                if (in_array($item->departure_airport_id,$h_airports) && (!$scheduledDepartureTime->between($startDate, $endDate))) {
                    continue;
                }

                $aircraft_aircraft_gate = "";

                if(!empty($item->aircraftType?->icao)) {
                    $aircraft_aircraft_gate .= "| "."{$item->aircraftType?->icao}";
                }

                if(!empty($item->aircraft?->name)) {
                    $aircraft_aircraft_gate .= ' | '.$item->aircraft?->name;
                }

                $flight_delays = "";
                if (isset($item->flightDelays) && count($item->flightDelays) > 0) {
                    if (count($item->flightDelays) > 1) {
                        foreach ($item->flightDelays as $key => $delay) {
                            if ($key == 0) {
                                $flight_delays .= $delay->delay_type;
                            }
                            $flight_delays .= '/'.$delay->delay_code;
                        }
                    } else {
                        foreach ($item->flightDelays as $key => $delay) {
                            $flight_delays .= $delay->delay_type.$delay->delay_code.'/'.$delay->delay_date.' | ';
                        }
                    }
                }

                $flight_delays = trim($flight_delays,' | ');
                $data[]=[
                    'flight_id'=>  $item->id,
                    'flight_info'=>  $item->flight_info ?? '',
                    'aircraft_aircraft_gate' =>  $aircraft_aircraft_gate,
                    'airline_picture' =>  $item->airline->picture ?? '',
                    'departure_code' => $item->departureAirport->iata_code ?? '',
                    'arrival_code' => $item->arrivalAirport->iata_code ?? '',
                    'departure_airport_id' => $item->departure_airport_id,
                    'arrival_airport_id'  =>  $item->arrival_airport_id,
                    'flight_delays' =>  $flight_delays,
                    'chats_count'    =>  $item->chats_count,
                    'messages_count'    =>  $item->messages_count,
                    'status'    =>  $item->status,
                    'atd' => formatTimestamps($item->atd),
                    'std' => formatTimestamps($item->std),
                    'etd' => formatTimestamps($item->etd),
                    'ptd' => formatTimestamps($item->ptd),
                    'ata' => formatTimestamps($item->ata),
                    'sta' => formatTimestamps($item->sta),
                    'pta' => formatTimestamps($item->pta),
                    'eta' => formatTimestamps($item->eta),
                ];
            }

        $total_count =  count($data);

        return view('pages.apps.flight-comms.flightcomm_flight_filter',compact('flightSchedules','today','data','total_count','flight_id','h_airports'));
    }*/

    public function departure(Request $request ){
        $startDate = Carbon::today();
        $today =  $startDate->toFormattedDateString();
        $data=array();
        $endDate = $startDate->copy()->addHours(23)->addMinutes(59)->addSeconds(59);
        // $endDate = $startDate->copy()->addHours(23)->addMinutes(59)->addSeconds(59);

        // $flightSchedules    = FlightSchedule::with('airline:id,picture','flight', 'departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
        //                     // ->whereBetween('created_at', [$startDate, $endDate])
        //                     ->orderBy('flight_id','DESC')->take(10)->get();

        $flightSchedules   = Flight::
        with('departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('ata',NULL)
            ->get();

                foreach($flightSchedules as $item){

                    $data[]=[
                        'flight_id'=>  $item->id,
                        'flight_info'=>  $item->flight_info ?? '',
                        'aircraft_aircraft_gate' =>  "|" .$item->aircraft->name . "|" . "({$item->aircraft->aircraftType?->icao})",
                        'airline_picture' =>  $item->airline->picture ?? '',
                        'departure_code' => $item->departureAirport->iata_code ?? '',
                        'arrival_code' => $item->arrivalAirport->iata_code ?? '',
                        'atd' => formatTimestamps($item->atd),
                        'std' => formatTimestamps($item->std),
                        'etd' => formatTimestamps($item->etd),
                        'ptd' => formatTimestamps($item->ptd),
                        'ata' => formatTimestamps($item->ata),
                        'sta' => formatTimestamps($item->sta),
                        'pta' => formatTimestamps($item->pta),
                        'eta' => formatTimestamps($item->eta),
                    ];
                }
                $total_count =  count($flightSchedules);

        return view('pages.apps.flight-comms.flightcomm_flight_filter',compact('flightSchedules','today','data','total_count'));
    }

    public function arrival(Request $request ){
        $startDate = Carbon::today();
        $today =  $startDate->toFormattedDateString();
        $data=array();
        $endDate = $startDate->copy()->addHours(23)->addMinutes(59)->addSeconds(59);

        // $endDate = $startDate->copy()->addHours(23)->addMinutes(59)->addSeconds(59);

        // $flightSchedules    = FlightSchedule::with('airline:id,picture','flight', 'departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
        //                     // ->whereBetween('created_at', [$startDate, $endDate])
        //                     ->orderBy('flight_id','DESC')->take(10)->get();


        //flights which is arrival
        $flightSchedules   = Flight::
        with('departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('arrival_airport_id')
            ->whereNotNull('ata')
            ->get();

                foreach($flightSchedules as $item){

                    $data[]=[
                        'flight_id'=>  $item->flight_id,
                        'flight_info'=>  $item->flight_info ?? '',
                        'aircraft_aircraft_gate' =>  "|" .$item->aircraft->name . "|" . "({$item->aircraft->aircraftType?->icao})",
                        'airline_picture' =>  $item->airline->picture ?? '',
                        'departure_code' => $item->departureAirport->iata_code ?? '',
                        'arrival_code' => $item->arrivalAirport->iata_code ?? '',
                        'atd' => formatTimestamps($item->atd),
                        'std' => formatTimestamps($item->std),
                        'etd' => formatTimestamps($item->etd),
                        'ptd' => formatTimestamps($item->ptd),
                        'ata' => formatTimestamps($item->ata),
                        'sta' => formatTimestamps($item->sta),
                        'pta' => formatTimestamps($item->pta),
                        'eta' => formatTimestamps($item->eta),
                    ];
                }
                $total_count =  count($flightSchedules);
                $data;

        return view('pages.apps.flight-comms.flightcomm_flight_filter',compact('flightSchedules','today','data','total_count'));
    }

    public function get_flight(Request $request)
    {
        $flight_id = $request->flight_id;

        $flightSchedules        = Flight::with(
                                'airline:id,name,iata,icao,callsign',
                                'departureAirport:id,country_id,name,city,icao_code,iata_code',
                                'arrivalAirport',
                                'aircraft:id,name,aircraft_type_id',
                                'aircraft.aircraftType:id,icao,iata_name',
                                'departureAirport.country:id,name',
                                'arrivalAirport.country:id,name',
                                'arr','trcs')
                                ->where('id',$flight_id)
                                ->first();


        $flight_details = FlightCommModalResource::make($flightSchedules)->toArray($request);
        $flight_messages = Messages::where('flight_id', $flight_id)->orderBy('received_datetime', 'DESC')->get();

        $flight_messages = collect($flight_messages->toArray());

        $chat_flight = Chat::with('user')->where('flight_id',$flight_id)->orderBy('created_at')->get();

        $aircraftTypes      = AircraftType::select('id', 'name', 'iata_name', 'icao','airline_id')
                            ->orderBy('name', 'asc')
                            ->where('airline_id',$flight_details['airline_id'])
                            ->get();

        $aircrafts          = Aircraft::select('id', 'name', 'mvt_name')
                            ->orderBy('name', 'asc')
                            ->where('airline_id',$flight_details['airline_id'])
                            ->get();
        $flight_numbers = FlightNumber::where('airline_id',$flight_details['airline_id'])->get();

        $h_airports = Airport::where('handling_airport',1)->pluck('id')->toArray();


        $inbound_pairing_flight =   "";
        $outbound_pairing_flight=   "";
        $sequence_flight = \App\Models\Admin\FlightSequences::where('flight_id',$flight_id)->first();
        if (!empty($sequence_flight)) {
            $airline_id             =   $sequence_flight->airline_id;
            $departure_airport_id   =   $sequence_flight->departure_airport_id;
            $arrival_airport_id     =   $sequence_flight->arrival_airport_id;

            if (in_array($departure_airport_id, $h_airports)) {
                $endDateTime = Carbon::create($sequence_flight->scheduled_departure_time);
                $startDateTime = $endDateTime->copy()->subHours(24);

                $inbound_pairing_flight     =   \App\Models\Admin\FlightSequences::where('arrival_airport_id',$departure_airport_id)
                                        ->where('airline_id',$airline_id)
                                        ->where(function ($query) use ($startDateTime, $endDateTime) {
                                            $query->where('scheduled_arrival_time', '>=', $startDateTime)
                                                ->where('scheduled_departure_time', '<=', $endDateTime);
                                        })
                                        ->where(function($query) use($sequence_flight) {
                                            $query->where('paired_id', $sequence_flight->flight_id)
                                                  ->orWhere('flight_id', $sequence_flight->paired_id);
                                        })
                                       ->whereNotNull('airline_id')
                                       ->orderBy('scheduled_arrival_time','DESC')
                                       ->first();

            } elseif (in_array($arrival_airport_id,$h_airports)) {
                $startDateTime = Carbon::create($sequence_flight->scheduled_arrival_time);
                $endDateTime = $startDateTime->copy()->addHours(24);

                $outbound_pairing_flight  =   \App\Models\Admin\FlightSequences::where('arrival_airport_id',$departure_airport_id)
                                        ->where('airline_id',$airline_id)
                                        ->where(function ($query) use ($startDateTime, $endDateTime) {
                                            $query->where('scheduled_arrival_time', '>=', $startDateTime)
                                                ->where('scheduled_departure_time', '<=', $endDateTime);
                                        })
                                        ->where(function($query) use($sequence_flight) {
                                            $query->where('paired_id', $sequence_flight->flight_id)
                                                  ->orWhere('flight_id', $sequence_flight->paired_id);
                                        })
                                       ->whereNotNull('airline_id')
                                       ->orderBy('scheduled_departure_time','DESC')
                                       ->first();
            }
        }

        return view('pages.apps.flight-comms.flight-comms-detail',compact('flight_details','flight_messages','chat_flight','aircraftTypes','aircrafts','flight_numbers','h_airports','inbound_pairing_flight','outbound_pairing_flight'));
    }

    public function check_in_save(Request $request)
    {

        $flight_id = $request->flight_id;

        $checkin_exists = Flight::where('id', $flight_id)->first();

        $capacity_a         =   "";
        $capacity_c         =   "";
        $capacity_w         =   "";
        $capacity_y         =   "";
        $capacity_j         =   "";
        $capacity_s         =   "";
        $capacity_m         =   "";

        if (!is_null($request->cfg_capacity_a) &&  $request->cfg_capacity_a != '-') {
            $capacity_a = $request->cfg_capacity_a;
            $first='F';
            $capacity_a= $first.$capacity_a;
        }

        if (!is_null($request->cfg_capacity_j) &&  $request->cfg_capacity_j != '-') {
            $capacity_j = $request->cfg_capacity_j;
            $first='J';
            $capacity_j= $first.$capacity_j;
        }

        if (!is_null($request->cfg_capacity_s) &&  $request->cfg_capacity_s != '-') {
            $capacity_s = $request->cfg_capacity_s;
            $first='S';
            $capacity_s= $first.$capacity_s;
        }

        if (!is_null($request->cfg_capacity_c) &&  $request->cfg_capacity_c != '-') {
            $capacity_c = $request->cfg_capacity_c;
            $first='C';
            $capacity_c= $first.$capacity_c;
        }

        if (!is_null($request->cfg_capacity_w) &&  $request->cfg_capacity_w != '-') {
            $capacity_w = $request->cfg_capacity_w;
            $first='W';
            $capacity_w= $first.$capacity_w;
        }

        if (!is_null($request->cfg_capacity_y) &&  $request->cfg_capacity_y != '-') {
            $capacity_y = $request->cfg_capacity_y;
            $first='Y';
            $capacity_y= $first.$capacity_y;
        }

        if (!is_null($request->cfg_capacity_m) &&  $request->cfg_capacity_m != '-') {
            $capacity_m = $request->cfg_capacity_m;
            $first='M';
            $capacity_m= $first.$capacity_m;
        }

        //Booked Pax Begin
        $pax_a_booked   =   $request->pax_a_booked??null;
        $pax_c_booked   =   $request->pax_c_booked??null;
        $pax_w_booked   =   $request->pax_w_booked??null;
        $pax_y_booked   =   $request->pax_y_booked??null;
        $pax_inf_booked   =   $request->pax_inf_booked??null;
        //Booked Pax End

        if ($checkin_exists) {
            if (!is_null($request->gate)) {
                $checkin_exists->gate = $request->gate;
            }
            if (!is_null($request->stand_ci)) {
                $checkin_exists->stand = $request->stand_ci;
            }
            if (!is_null($request->baggage_belt_ci)) {
                $checkin_exists->baggage_belt = $request->baggage_belt_ci;
            }

            if (!empty($capacity_a)) {
                $checkin_exists->capacity_f = $capacity_a;
            }
            if (!empty($capacity_c)) {
                $checkin_exists->capacity_c = $capacity_c;
            }
            if (!empty($capacity_w)) {
                $checkin_exists->capacity_w = $capacity_w;
            }
            if (!empty($capacity_y)) {
                $checkin_exists->capacity_y = $capacity_y;
            }
            if (!empty($capacity_j)) {
                $checkin_exists->capacity_j = $capacity_j;
            }
            if (!empty($capacity_s)) {
                $checkin_exists->capacity_s = $capacity_s;
            }
            if (!empty($capacity_m)) {
                $checkin_exists->capacity_m = $capacity_m;
            }

            if (!is_null($request->pos)) {
                $checkin_exists->pos = $request->pos;
            }
            if (!is_null($request->ckin_desk_no)) {
                $checkin_exists->ckin_desk_no = $request->ckin_desk_no;
            }
            if (!is_null($request->ckin_secured)) {
                $checkin_exists->ckin_secured = $request->ckin_secured;
            }
            if (!is_null($request->ckin_desk_used)) {
                $checkin_exists->ckin_desk_used = $request->ckin_desk_used;
            }
            if (!is_null($request->secured_gate)) {
                $checkin_exists->secured_gate = $request->secured_gate;
            }
            if (!is_null($request->ckin_opened)) {
                $checkin_exists->ckin_opened = $request->ckin_opened;
            } if (!is_null($request->ckin_closed)) {
                $checkin_exists->ckin_closed = $request->ckin_closed;
            }
            if (!is_null($request->bdg_gate_opened)) {
                $checkin_exists->bdg_gate_opened = $request->bdg_gate_opened;
            }
            if (!is_null($request->bdg_gate_started)) {
                $checkin_exists->bdg_gate_started = $request->bdg_gate_started;

            }
            if (!is_null($request->bdg_gate_completed)) {
                $checkin_exists->bdg_gate_completed = $request->bdg_gate_completed;
            }
            if (!is_null($request->bdg_gate_closed)) {
                $checkin_exists->bdg_gate_closed = $request->bdg_gate_closed;
            }
            if (!is_null($request->ckin_staff)) {
                $checkin_exists->ckin_staff = $request->ckin_staff;
            }
            if (!is_null($request->gate_staff)) {
                $checkin_exists->gate_staff = $request->gate_staff;

            }if (!is_null($request->spvr)) {
                $checkin_exists->spvr = $request->spvr;
            }
            if (!is_null($request->spvr_remarks)) {
                $checkin_exists->spvr_remarks = $request->spvr_remarks;
            }
            if (!is_null($request->flight_other)) {
                $checkin_exists->flight_other = $request->flight_other;
            }
            if (!is_null($request->flight_ramp)) {
                $checkin_exists->flight_ramp = $request->flight_ramp;

            } if (!is_null($request->flight_docs_check))
            {
                $checkin_exists->flight_docs_check = $request->flight_docs_check;
            }
            if (!is_null($request->flight_schedule_info)) {
                $checkin_exists->flight_schedule_info = $request->flight_schedule_info;
            }
            if (!is_null($request->flight_booking_status)) {
                $checkin_exists->flight_booking_status = $request->flight_booking_status;
            }
            if (!is_null($request->flight_special)) {
                $checkin_exists->flight_special = $request->flight_special;
            }
            if (!is_null($pax_a_booked) && $pax_a_booked != '-') {
                $checkin_exists->pax_a_booked = $request->pax_a_booked;
            }
            if (!is_null($pax_c_booked) && $pax_c_booked != '-') {
                $checkin_exists->pax_c_booked = $request->pax_c_booked;
            }
            if (!is_null($pax_w_booked) && $pax_w_booked != '-') {
                $checkin_exists->pax_w_booked = $request->pax_w_booked;
            }
            if (!is_null($pax_y_booked) && $pax_y_booked != '-') {
                $checkin_exists->pax_y_booked = $request->pax_y_booked;
            }
            if (!is_null($pax_inf_booked) && $pax_inf_booked != '-') {
                $checkin_exists->pax_inf_booked = $request->pax_inf_booked;
            }
            $checkin_exists->save();
        } else {
            $checkin = new Flight;
            if (!is_null($request->gate)) {
                $checkin->gate = $request->gate;
            }
            if (!is_null($request->stand_ci)) {
                $checkin->stand = $request->stand_ci;
            }
            if (!is_null($request->baggage_belt_ci)) {
                $checkin->baggage_belt_ci = $request->baggage_belt_ci;
            }

            if (!empty($capacity_a)) {
                $checkin->capacity_f = $capacity_a;
            }
            if (!empty($capacity_c)) {
                $checkin->capacity_c = $capacity_c;
            }
            if (!empty($capacity_w)) {
                $checkin->capacity_w = $capacity_w;
            }
            if (!empty($capacity_y)) {
                $checkin->capacity_y = $capacity_y;
            }
            if (!empty($capacity_j)) {
                $checkin->capacity_j = $capacity_j;
            }
            if (!empty($capacity_s)) {
                $checkin->capacity_s = $capacity_s;
            }
            if (!empty($capacity_m)) {
                $checkin->capacity_m = $capacity_m;
            }

            if (!is_null($request->pos)) {
                $checkin->pos = $request->pos;
            }
            if (!is_null($request->ckin_desk_no)) {
                $checkin->ckin_desk_no = $request->ckin_desk_no;
            }
            if (!is_null($request->ckin_secured)) {
                $checkin->ckin_secured = $request->ckin_secured;
            }
            if (!is_null($request->ckin_desk_used)) {
                $checkin->ckin_desk_used = $request->ckin_desk_used;
            }
            if (!is_null($request->secured_gate)) {
                $checkin->secured_gate = $request->secured_gate;
            }
            if (!is_null($request->ckin_opened)) {
                $checkin->ckin_opened = $request->ckin_opened;
            } if (!is_null($request->ckin_closed)) {
                $checkin->ckin_closed = $request->ckin_closed;
            }
            if (!is_null($request->bdg_gate_opened)) {
                $checkin->bdg_gate_opened = $request->bdg_gate_opened;
            }
            if (!is_null($request->bdg_gate_started)) {
                $checkin->bdg_gate_started = $request->bdg_gate_started;

            }
            if (!is_null($request->bdg_gate_completed)) {
                $checkin->bdg_gate_completed = $request->bdg_gate_completed;
            }
            if (!is_null($request->bdg_gate_closed)) {
                $checkin->bdg_gate_closed = $request->bdg_gate_closed;
            }
            if (!is_null($request->ckin_staff)) {
                $checkin->ckin_staff = $request->ckin_staff;
            }
            if (!is_null($request->gate_staff)) {
                $checkin->gate_staff = $request->gate_staff;

            }if (!is_null($request->spvr)) {
                $checkin->spvr = $request->spvr;
            } if (!is_null($request->spvr_remarks)) {
                $checkin->spvr_remarks = $request->spvr_remarks;
            }
            if (!is_null($request->flight_other)) {
                $checkin->flight_other = $request->flight_other;
            }
            if (!is_null($request->flight_ramp)) {
                $checkin->flight_ramp = $request->flight_ramp;

            } if (!is_null($request->flight_docs_check))
            {
                $checkin->flight_docs_check = $request->flight_docs_check;
            }
            if (!is_null($request->flight_schedule_info)) {
                $checkin->flight_schedule_info = $request->flight_schedule_info;
            }
            if (!is_null($request->flight_booking_status)) {
                $checkin->flight_booking_status = $request->flight_booking_status;
            }
            if (!is_null($request->flight_special)) {
                $checkin->flight_special = $request->flight_special;
            }

            if (!is_null($pax_a_booked) && $pax_a_booked != '-') {
                $checkin->pax_a_booked = $request->pax_a_booked;
            }
            if (!is_null($pax_c_booked) && $pax_c_booked != '-') {
                $checkin->pax_c_booked = $request->pax_c_booked;
            }
            if (!is_null($pax_w_booked) && $pax_w_booked != '-') {
                $checkin->pax_w_booked = $request->pax_w_booked;
            }
            if (!is_null($pax_y_booked) && $pax_y_booked != '-') {
                $checkin->pax_y_booked = $request->pax_y_booked;
            }
            if (!is_null($pax_inf_booked) && $pax_inf_booked != '-') {
                $checkin->pax_inf_booked = $request->pax_inf_booked;
            }

            $checkin->id = $request->flight_id;

            $checkin->save();
        }

        $gate = isset($request->gate) ? ' ' . $request->gate : ' ';
        $stand_ci = isset($request->stand_ci) ? ' ' . $request->stand_ci : ' ';
        $baggage_belt_ci = isset($request->baggage_belt_ci) ? ' ' . $request->baggage_belt_ci : ' ';
        $pos = isset($request->pos) ? ' ' . $request->pos : ' ';
        $ckin_desk_no = isset($request->ckin_desk_no) ? ' ' . $request->ckin_desk_no : ' ';
        $ckin_secured = isset($request->ckin_secured) ? ' ' . $request->ckin_secured : ' ';
        $ckin_desk_used = isset($request->ckin_desk_used) ? ' ' . $request->ckin_desk_used : ' ';
        $secured_gate = isset($request->secured_gate) ? ' ' . $request->secured_gate : ' ';


        $ckin_opened = isset($request->ckin_opened) ? ' ' . $request->ckin_opened : ' ';
        $ckin_closed = isset($request->ckin_closed) ? ' ' . $request->ckin_closed : ' ';
        $bdg_gate_opened = isset($request->bdg_gate_opened) ? ' ' . $request->bdg_gate_opened : ' ';
        $bdg_gate_started = isset($request->bdg_gate_started) ? ' ' . $request->bdg_gate_started : ' ';
        $bdg_gate_completed = isset($request->bdg_gate_completed) ? ' ' . $request->bdg_gate_completed : ' ';
        $bdg_gate_closed = isset($request->bdg_gate_closed) ? ' ' . $request->bdg_gate_closed : ' ';
        $ckin_staff = isset($request->ckin_staff) ? ' ' . $request->ckin_staff : ' ';
        $gate_staff = isset($request->gate_staff) ? ' ' . $request->gate_staff : ' ';
        $spvr_remarks = isset($request->spvr_remarks) ? ' ' . $request->spvr_remarks : ' ';
        $spvr = isset($request->spvr) ? ' ' . $request->spvr : ' ';

        $flight_other = isset($request->flight_other) ? ' ' . $request->flight_other : ' ';
        $flight_ramp = isset($request->flight_ramp) ? ' ' . $request->flight_ramp : ' ';
        $flight_docs_check = isset($request->flight_docs_check) ? ' ' . $request->flight_docs_check : ' ';
        $flight_schedule_info = isset($request->flight_schedule_info) ? ' ' . $request->flight_schedule_info : ' ';
        $flight_booking_status = isset($request->flight_booking_status) ? ' ' . $request->flight_booking_status : ' ';
        $flight_special = isset($request->flight_special) ? ' ' . $request->flight_special : ' ';



        $name = Auth::user()->name;
        $current_date = Carbon::now();

        $user_name = "<div class='name text-end'> $name </div>";

        $my_gate = isset($request->gate) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        GATE
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $gate
                    </div>
                </div>
            </div>
        " : '';

        $my_stand_ci = isset($request->stand_ci) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        Stand
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $stand_ci
                    </div>
                </div>
            </div>
        " : '';

        $my_baggage_belt_ci = isset($request->baggage_belt_ci) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        Baggage Belt
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $baggage_belt_ci
                    </div>
                </div>
            </div>
        " : '';

        $my_capacity_a = !empty($capacity_a) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        CFG F
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $capacity_a
                    </div>
                </div>
            </div>
        " : '';

        $my_capacity_j = !empty($capacity_j) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        CFG J
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $capacity_j
                    </div>
                </div>
            </div>
        " : '';

        $my_capacity_s = !empty($capacity_s) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        CFG S
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $capacity_s
                    </div>
                </div>
            </div>
        " : '';

        $my_capacity_c = !empty($capacity_c) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        CFG C
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $capacity_c
                    </div>
                </div>
            </div>
        " : '';

        $my_capacity_w = !empty($capacity_w) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        CFG W
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $capacity_w
                    </div>
                </div>
            </div>
        " : '';

        $my_capacity_y = !empty($capacity_y) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        CFG Y
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $capacity_y
                    </div>
                </div>
            </div>
        " : '';

        $my_capacity_m = !empty($capacity_m) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        CFG M
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $capacity_m
                    </div>
                </div>
            </div>
        " : '';

        $my_pos = isset($request->pos) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        POS
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $pos
                    </div>
                </div>
            </div>
        " : '';

        $my_ckin_desk_no = isset($request->ckin_desk_no) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        CKIN DESK NO
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $ckin_desk_no
                    </div>
                </div>
            </div>
        " : '';

        $my_ckin_secured = isset($request->ckin_secured) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        CKIN SECURED
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $ckin_secured
                    </div>
                </div>
            </div>
        " : '';

        $my_ckin_desk_used = isset($request->ckin_desk_used) ? "
        <div class='row'>
            <div class='col-4'>
                <div class='lowerTabLabel fs-8'>
                    CKIN DESK USED
                </div>
            </div>
            <div class='col-8'>
                <div class='lowerTabValue fs-8'>
                    $ckin_desk_used
                </div>
            </div>
        </div>
        " : '';

        $my_secured_gate = isset($request->secured_gate) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        SECURED GATE
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $secured_gate
                    </div>
                </div>
            </div>
        " : '';

        $my_ckin_opened = isset($request->ckin_opened) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        CKIN OPENED
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $ckin_opened
                    </div>
                </div>
            </div>
        " : '';

        $my_ckin_closed = isset($request->ckin_closed) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        CKIN CLOSED
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $ckin_closed
                    </div>
                </div>
        </div>" : '';

        $my_bdg_gate_opened = isset($request->bdg_gate_opened) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        BOARDING GATE OPENED
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $bdg_gate_opened
                    </div>
                </div>
            </div>
        " : '';

        $my_bdg_gate_started = isset($request->bdg_gate_started) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        BOARDING GATE STARTED
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $bdg_gate_started
                    </div>
                </div>
            </div>
        " : '';

        $my_bdg_gate_completed = isset($request->bdg_gate_completed) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        BOARDING GATE COMPLETED
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $bdg_gate_completed
                    </div>
                </div>
            </div>
        " : '';

        $my_bdg_gate_closed = isset($request->bdg_gate_closed) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        BOARDING GATE CLOSED
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $bdg_gate_closed
                    </div>
                </div>
            </div>
        " : '';

        $my_ckin_staff = isset($request->ckin_staff) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        CHECKIN STAFF
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $ckin_staff
                    </div>
                </div>
            </div>
        " : '';

        $my_gate_staff = isset($request->gate_staff) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        GATE STAFF
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $gate_staff
                    </div>
                </div>
            </div>
        " : '';

        $my_spvr = isset($request->spvr) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        SPVR
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $spvr
                    </div>
                </div>
            </div>
        " : '';

        $my_spvr_remarks = isset($request->spvr_remarks) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        SPVR REMARKS
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $spvr_remarks
                    </div>
                </div>
            </div>
        " : '';

        $my_pax_a_booked = (!empty($pax_a_booked) && ($pax_a_booked != '-')) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        BOOKED PAX A
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $pax_a_booked
                    </div>
                </div>
            </div>
        " : '';

        $my_pax_c_booked = (!empty($pax_c_booked) && ($pax_c_booked != '-')) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        BOOKED PAX C
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $pax_c_booked
                    </div>
                </div>
            </div>
        " : '';

        $my_pax_w_booked = (!empty($pax_w_booked) && ($pax_w_booked != '-')) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        BOOKED PAX W
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $pax_w_booked
                    </div>
                </div>
            </div>
        " : '';

        $my_pax_y_booked = (!empty($pax_y_booked) && ($pax_y_booked != '-')) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        BOOKED PAX Y
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $pax_y_booked
                    </div>
                </div>
            </div>
        " : '';

        $my_pax_inf_booked = (!empty($pax_inf_booked) && ($pax_inf_booked != '-')) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        BOOKED PAX INF
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $pax_inf_booked
                    </div>
                </div>
            </div>
        " : '';

        $my_flight_other = isset($request->flight_other) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        OTHER
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $flight_other
                    </div>
                </div>
            </div>
        " : '';

        $my_flight_ramp = isset($request->flight_ramp) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        RAMP
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $flight_ramp
                    </div>
                </div>
            </div>
        " : '';

        $my_flight_docs_check = isset($request->flight_docs_check) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        DOCK
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $flight_docs_check
                    </div>
                </div>
            </div>
        " : '';

        $my_flight_schedule_info = isset($request->flight_schedule_info) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        SCHEDULE INFO
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $flight_schedule_info
                    </div>
                </div>
            </div>
        " : '';

        $my_flight_booking_status = isset($request->flight_booking_status) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        FLIGHT BOOKING STATUS
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $flight_booking_status
                    </div>
                </div>
            </div>
        " : '';

        $my_flight_special = isset($request->flight_special) ? "
            <div class='row'>
                <div class='col-4'>
                    <div class='lowerTabLabel fs-8'>
                        FLIGHT SPECIAL
                    </div>
                </div>
                <div class='col-8'>
                    <div class='lowerTabValue fs-8'>
                        $flight_special
                    </div>
                </div>
            </div>
        " : '';

        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "
            <div class='text text-dark '>
                $user_name
                <div class='border border-secondary p-1 rounded mt-2'>
               $my_gate
               $my_stand_ci
               $my_baggage_belt_ci
               $my_capacity_a
               $my_capacity_j
               $my_capacity_s
               $my_capacity_c
               $my_capacity_w
               $my_capacity_y
               $my_capacity_m
               $my_pos
               $my_ckin_desk_no
               $my_ckin_secured
               $my_secured_gate
               $my_ckin_opened
               $my_ckin_closed
               $my_ckin_desk_used
               $my_bdg_gate_opened
               $my_bdg_gate_started
               $my_bdg_gate_completed
               $my_bdg_gate_closed
               $my_ckin_staff
               $my_gate_staff
               $my_spvr
               $my_spvr_remarks
               $my_pax_a_booked
               $my_pax_c_booked
               $my_pax_w_booked
               $my_pax_y_booked
               $my_pax_inf_booked
               $my_flight_other
               $my_flight_ramp
               $my_flight_docs_check
               $my_flight_schedule_info
               $my_flight_booking_status
               $my_flight_special
               </div>
                <div class='time text-end'>$current_date</div>
            </div>
        </div>"
        ];


        $chat = Chat::create($data);
        if (!empty($chat)) {
            $users = User::select('id')->get();
            foreach ($users as $key => $user) {
                // $is_seen    =   0;
                if (Auth::user()->id != $user->id) {
                    ChatRecipient::create([
                        'chat_id'       =>  $chat->id,
                        'recipient_id'  =>  $user->id,
                    ]);
                }
            }
        }
        return response()->json(['flight_id' => $flight_id]);
    }

    public function get_chat(Request $request){

        $flight_id = $request->flight_id;
        $chats = Chat::with('user','user.airport')->where('flight_id',$flight_id)->orderBy('created_at')->get();
        // $data=[];
        // foreach($chat_flight as $item){

        //     $data[]=[
        //         'type' => $item['type'],
        //         'user_name' => $item['user']['name'],
        //         'message' => $item['message'],
        //         'sender_id' => $item['sender_id'],
        //         'attachment' => $item['attachment'],
        //         'file_name' => $item['file_name'],
        //         'other' =>  $item['other'],
        //         'created_at' => formatTimestamps($item['created_at'])
        //     ];
        // }

        return view('pages.apps.flight-comms.chat-body',compact('chats'));

    }

    public function chat_send(Request $request){
        $chat_message = trim($request->chat_message)??"";
        if (!empty($chat_message)) {
            $chat = new Chat;
            $chat->message = $request->chat_message;
            $chat->flight_id = $request->flight_id;
            $chat->sender_id = Auth::user()->id;
            $chat->save();
            if (!empty($chat)) {
                $users = User::select('id')->get();
                foreach ($users as $key => $user) {
                    // $is_seen    =   0;
                    if (Auth::user()->id != $user->id) {
                        ChatRecipient::create([
                            'chat_id'       =>  $chat->id,
                            'recipient_id'  =>  $user->id,
                        ]);
                    }
                }
            }
        }
        return response()->json(['message' => 'Chat sent successfully']);
    }

    public function attach_send(Request $request){

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $type = $request->type;

            $file_name = time() . '_' .$file->getClientOriginalName();
            $file_extension = $file->getClientOriginalExtension();
            $file_path = $file->getRealPath();

            $file_size = $file->getSize();

            $destinationPath = 'storage/attachment/';
            $file->move($destinationPath,$file_name);

            $chat = new Chat;
            $chat->flight_id = $request->flight_id;
            $chat->sender_id = Auth::user()->id;
            $chat->attachment = $destinationPath.$file_name;
            $chat->file_name = $file->getClientOriginalName();
            $chat->type = $request->type;
            $chat->message = $request->message_attach;
            $chat->save();
        }
        return response()->json(['message' => 'Chat sent successfully',]);

    }

    public function get_attach(Request $request){
        $flight_id = $request->flight_id;
        $chat_flight = Chat::with('user')->where('flight_id',$flight_id)->orderBy('created_at')->get();
        return view('pages.apps.flight-comms.pic',compact('chat_flight'));
    }

    public function ssr_save(Request $request)
    {

        $flight_id = $request->flight_id;

        $ssr_exist = ChatSsr::where('flight_id', $flight_id)->first();

        if ($ssr_exist) {
            if (!is_null($request->ssr_name)) {
                $ssr_exist->ssr_name = $request->ssr_name;
            }
            if (!is_null($request->umnr)) {
                $ssr_exist->umnr = $request->umnr;
            }
            if (!is_null($request->vip)) {
                $ssr_exist->vip = $request->vip;
            }
            if (!is_null($request->maas)) {
                $ssr_exist->maas = $request->maas;
            }
            $ssr_exist->save();
        } else {
            $ssr = new ChatSsr;
            if (!is_null($request->ssr_name)) {
                $ssr->ssr_name = $request->ssr_name;
            }
            if (!is_null($request->umnr)) {
                $ssr->umnr = $request->umnr;
            }
            if (!is_null($request->vip)) {
                $ssr->vip = $request->vip;
            }
            if (!is_null($request->maas)) {
                $ssr->maas = $request->maas;
            }

            $ssr->flight_id = $request->flight_id;

            $ssr->save();
        }


        $ssr_name = isset($request->ssr_name) ? ' ' . $request->ssr_name : ' ';
        $umnr = isset($request->umnr) ? ' ' . $request->umnr : ' ';
        $vip = isset($request->vip) ? ' ' . $request->vip : ' ';
        $maas = isset($request->maas) ? ' ' . $request->maas : ' ';

        $name = Auth::user()->name;
        $current_date = Carbon::now();

        $user_name = "<div class='name text-end'> $name </div>";

        $my_ssr_name = isset($request->ssr_name) ? " <div class='row'>
                        <div class='col-4 '>
                            <div class='lowerTabLabel fs-8 '>
                            NAME
                            </div>
                        </div>
                        <div class='col-8 '>
                            <div class='lowerTabValue fs-8'>
                            $ssr_name
                            </div>
                        </div>
                    </div>" : '';

        $my_umnr = isset($request->umnr) ? " <div class='row'>
                                        <div class='col-4 '>
                                            <div class='lowerTabLabel fs-8 '>
                                                UMNR
                                            </div>
                                        </div>
                                        <div class='col-8 '>
                                            <div class='lowerTabValue fs-8'>
                                            $umnr
                                            </div>
                                        </div>
                                    </div>" : '';

        $my_vip = isset($request->vip) ? " <div class='row'>
                                <div class='col-4 '>
                                    <div class='lowerTabLabel fs-8 '>
                                      VIP
                                    </div>
                                </div>
                                <div class='col-8 '>
                                    <div class='lowerTabValue fs-8'>
                                    $vip
                                    </div>
                                </div>
                            </div>" : '';

        $my_maas = isset($request->maas) ? " <div class='row'>
                        <div class='col-4 '>
                            <div class='lowerTabLabel fs-8 '>
                           MAAS
                            </div>
                        </div>
                        <div class='col-8 '>
                            <div class='lowerTabValue fs-8'>
                            $maas
                            </div>
                        </div>
                    </div>" : '';
        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "
            <div class='text text-dark '>
                $user_name
                <div class='border border-secondary p-1 rounded mt-2'>
                $my_ssr_name
                $my_umnr
                $my_vip
                $my_maas
                </div>
                <div class='time text-end'>$current_date</div>
            </div>
        </div>"
        ];


        Chat::create($data);

        return response()->json($flight_id);
    }

    public function arr_save(Request $request)
    {

        $flight_id = $request->flight_id;

        $arr_exist = Arr::where('flight_id', $flight_id)->first();

        if ($arr_exist) {

            if (!is_null($request->lofo)) {
                $arr_exist->lofo = $request->lofo;
            }
            if (!is_null($request->lofo_remarks)) {
                $arr_exist->lofo_remarks = $request->lofo_remarks;
            }
            if (!is_null($request->start_time)) {
                $arr_exist->start_time = $request->start_time;
            }
            if (!is_null($request->end_time)) {
                $arr_exist->end_time = $request->end_time;
            }
            if (!is_null($request->mhb_ahl)) {
                $arr_exist->mhb_ahl = $request->mhb_ahl;
            }
            if (!is_null($request->ohd)) {
                $arr_exist->ohd = $request->ohd;
            }
            if (!is_null($request->dpr)) {
                $arr_exist->dpr = $request->dpr;
            }

            $arr_exist->save();
        } else {
            $arr = new Arr;
            if (!is_null($request->lofo)) {
                $arr->lofo = $request->lofo;
            }
            if (!is_null($request->lofo_remarks)) {
                $arr->lofo_remarks = $request->lofo_remarks;
            }
            if (!is_null($request->start_time)) {
                $arr->start_time = $request->start_time;
            }
            if (!is_null($request->end_time)) {
                $arr->end_time = $request->end_time;
            }
            if (!is_null($request->mhb_ahl)) {
                $arr->mhb_ahl = $request->mhb_ahl;
            }
            if (!is_null($request->ohd)) {
                $arr->ohd = $request->ohd;
            }
            if (!is_null($request->dpr)) {
                $arr->dpr = $request->dpr;
            }
            $arr->flight_id = $request->flight_id;

            $arr->save();
        }

        $lofo = isset($request->lofo) ? ' ' . $request->lofo : ' ';
        $lofo_remarks = isset($request->lofo_remarks) ? ' ' . $request->lofo_remarks : ' ';
        $start_time = isset($request->start_time) ? ' ' . $request->start_time : ' ';
        $end_time = isset($request->end_time) ? ' ' . $request->end_time : ' ';
        $mhb_ahl = isset($request->mhb_ahl) ? ' ' . $request->mhb_ahl : ' ';
        $ohd = isset($request->ohd) ? ' ' . $request->ohd : ' ';
        $dpr = isset($request->dpr) ? ' ' . $request->dpr : ' ';

        $name = Auth::user()->name;
        $current_date = Carbon::now();

        $user_name = "<div class='name text-end'> $name </div>";

        $my_lofo = isset($request->lofo) ? " <div class='row'>
                        <div class='col-4 '>
                            <div class='lowerTabLabel fs-8 '>
                            Lofo
                            </div>
                        </div>
                        <div class='col-8 '>
                            <div class='lowerTabValue fs-8'>
                            $lofo
                            </div>
                        </div>
                    </div>" : '';

        $my_lofo_remarks = isset($request->lofo_remarks) ? " <div class='row'>
                                        <div class='col-4 '>
                                            <div class='lowerTabLabel fs-8 '>
                                                Lofo Remarks
                                            </div>
                                        </div>
                                        <div class='col-8 '>
                                            <div class='lowerTabValue fs-8'>
                                            $lofo_remarks
                                            </div>
                                        </div>
                                    </div>" : '';

        $my_start_time = isset($request->start_time) ? " <div class='row'>
                                <div class='col-4 '>
                                    <div class='lowerTabLabel fs-8 '>
                                      Start Time
                                    </div>
                                </div>
                                <div class='col-8 '>
                                    <div class='lowerTabValue fs-8'>
                                    $start_time
                                    </div>
                                </div>
                            </div>" : '';

        $my_end_time = isset($request->end_time) ? " <div class='row'>
                        <div class='col-4 '>
                            <div class='lowerTabLabel fs-8 '>
                           End Time
                            </div>
                        </div>
                        <div class='col-8 '>
                            <div class='lowerTabValue fs-8'>
                            $end_time
                            </div>
                        </div>
                    </div>" : '';

        $my_mhb_ahl = isset($request->mhb_ahl) ? " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        Mhb Ahl
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $mhb_ahl
                        </div>
                    </div>
                </div>" : '';

        $my_ohd = isset($request->ohd) ? " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        OHD
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $ohd
                        </div>
                    </div>
                </div>" : '';

        $my_dpr = isset($request->dpr) ? " <div class='row'>
                <div class='col-4 '>
                    <div class='lowerTabLabel fs-8 '>
                     DPR
                    </div>
                </div>
                <div class='col-8 '>
                    <div class='lowerTabValue fs-8'>
                    $dpr
                    </div>
                </div>
            </div>" : '';

        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "
            <div class='text text-dark '>
                $user_name
                <div class='border border-secondary p-1 rounded mt-2'>
                $my_lofo
                $my_lofo_remarks
                $my_start_time
                $my_end_time
                $my_mhb_ahl
                $my_ohd
                $my_dpr
                </div>
                <div class='time text-end'>$current_date</div>
            </div>
        </div>"
        ];


        Chat::create($data);

        return response()->json($flight_id);
    }

    public function dsr_save(Request $request){

        $flight_id =  $request->flight_id;

        $dsr_exits = Dsr::where('flight_id', $flight_id)->first();

        if($dsr_exits){
            if (!is_null($request->doi)) {
            $dsr_exits->doi=$request->doi;
            }
            if (!is_null($request->date)) {
                $dsr_exits->date=$request->date;
            }
            if (!is_null($request->pax_name)) {
            $dsr_exits->pax_name=$request->pax_name;
            }
            if (!is_null($request->currency)) {
            $dsr_exits->currency=$request->currency;
            }
            if (!is_null($request->amount)) {
            $dsr_exits->amount=$request->amount;
            }
            if (!is_null($request->pnr)) {
            $dsr_exits->pnr=$request->pnr;
                }
            if (!is_null($request->fop)) {
            $dsr_exits->fop=$request->fop;
             }
             if (!is_null($request->service_type)) {
            $dsr_exits->service_type=$request->service_type;
            }
            $dsr_exits->save();
        }
        else{
            $dsr = new Dsr;
            if (!is_null($request->doi)) {
                $dsr->doi=$request->doi;
                }
                if (!is_null($request->date)) {
                    $dsr->date=$request->date;
                }
                if (!is_null($request->pax_name)) {
                $dsr->pax_name=$request->pax_name;
                }
                if (!is_null($request->currency)) {
                $dsr->currency=$request->currency;
                }
                if (!is_null($request->amount)) {
                $dsr->amount=$request->amount;
                }
                if (!is_null($request->pnr)) {
                $dsr->pnr=$request->pnr;
                }
                if (!is_null($request->fop)) {
                $dsr->fop=$request->fop;
                    }
                    if (!is_null($request->service_type)) {
                    $dsr->service_type=$request->service_type;
                }
            $dsr->flight_id = $request->flight_id;

            $dsr->save();
        }

            $doi                  =  isset($request->doi) ?  ' '.$request->doi  : ' ';
            $date               =  isset($request->date) ?  ' '.$request->date  : ' ';
            $pax_name               =  isset($request->pax_name) ?  ' '.$request->pax_name  : ' ';
            $currency =  isset($request->currency) ?  ' '.$request->currency  : ' ';
            $amount     =  isset($request->amount) ?  ' '.$request->amount  : ' ';
            $pnr                  =  isset($request->pnr) ?  ' '.$request->pnr  : ' ';
            $fop               =  isset($request->fop) ?  ' '.$request->fop  : ' ';
            $service_type               =  isset($request->service_type) ?  ' '.$request->service_type  : ' ';

            $name =  Auth::user()->name;
            $current_date = Carbon::now();

            $user_name = "<div class='name text-end'> $name </div>";

                        $my_doi = isset($request->doi) ?  " <div class='row'>
                        <div class='col-4 '>
                            <div class='lowerTabLabel fs-8 '>
                            DOI
                            </div>
                        </div>
                        <div class='col-8 '>
                            <div class='lowerTabValue fs-8'>
                            $doi
                            </div>
                        </div>
                    </div>" : '';

                        $my_date = isset($request->date) ?  " <div class='row'>
                                        <div class='col-4 '>
                                            <div class='lowerTabLabel fs-8 '>
                                                DATE
                                            </div>
                                        </div>
                                        <div class='col-8 '>
                                            <div class='lowerTabValue fs-8'>
                                            $date
                                            </div>
                                        </div>
                                    </div>" : '';

                        $my_pax_name = isset($request->pax_name) ?  " <div class='row'>
                                <div class='col-4 '>
                                    <div class='lowerTabLabel fs-8 '>
                                      PAX NAME
                                    </div>
                                </div>
                                <div class='col-8 '>
                                    <div class='lowerTabValue fs-8'>
                                    $pax_name
                                    </div>
                                </div>
                            </div>" : '';

                        $my_currency = isset($request->currency) ?  " <div class='row'>
                        <div class='col-4 '>
                            <div class='lowerTabLabel fs-8 '>
                           CURRENCY
                            </div>
                        </div>
                        <div class='col-8 '>
                            <div class='lowerTabValue fs-8'>
                            $currency
                            </div>
                        </div>
                    </div>" : '';

                    $my_amount = isset($request->amount) ?  " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        AMOUNT
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $amount
                        </div>
                    </div>
                </div>" : '';

                $my_pnr = isset($request->pnr) ?  " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        PNR
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $pnr
                        </div>
                    </div>
                </div>" : '';

                $my_fop = isset($request->fop) ?  " <div class='row'>
                <div class='col-4 '>
                    <div class='lowerTabLabel fs-8 '>
                     FOP
                    </div>
                </div>
                <div class='col-8 '>
                    <div class='lowerTabValue fs-8'>
                    $fop
                    </div>
                </div>
            </div>" : '';

            $my_service_type = isset($request->service_type) ?  " <div class='row'>
                <div class='col-4 '>
                    <div class='lowerTabLabel fs-8 '>
                    SERVICE TYPE
                    </div>
                </div>
                <div class='col-8 '>
                    <div class='lowerTabValue fs-8'>
                    $service_type
                    </div>
                </div>
            </div>" : '';


            $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "
            <div class='text text-dark '>
                $user_name
                <div class='border border-secondary p-1 rounded mt-2'>
                $my_doi
                $my_date
                $my_pax_name
                $my_currency
                $my_amount
                $my_pnr
                $my_fop
                $my_service_type
                </div>
                <div class='time text-end'>$current_date</div>
            </div>
        </div>"
            ];


            Chat::create($data);

        return response()->json($flight_id);
    }

    public function fhr_save(Request $request){

        $flight_id = $request->flight_id;

        $fhr_exist = Fhr::where('flight_id',$flight_id)->first();
        if($fhr_exist){
            if (!is_null($request->invol_denied_boarding)) {
            $fhr_exist->date=$request->invol_denied_boarding;
            }
            if (!is_null($request->other)) {
                $fhr_exist->other=$request->other;
            }
            if (!is_null($request->ramp)) {
            $fhr_exist->ramp=$request->ramp;
            }
            if (!is_null($request->checkin_issue)) {
            $fhr_exist->checkin_issue=$request->checkin_issue;
            }
            if (!is_null($request->safety)) {
            $fhr_exist->safety=$request->safety;
            }
            if (!is_null($request->delay_explanation)) {
            $fhr_exist->delay_explanation=$request->delay_explanation;
                }
            if (!is_null($request->missed_artsg)) {
            $fhr_exist->missed_artsg=$request->missed_artsg;
             }

            $fhr_exist->save();
        }
        else{
            $fhr = new Fhr;
            if (!is_null($request->invol_denied_boarding)) {
                $fhr->date=$request->invol_denied_boarding;
                }
                if (!is_null($request->other)) {
                $fhr->other=$request->other;
                }
                if (!is_null($request->ramp)) {
                $fhr->ramp=$request->ramp;
                }
                if (!is_null($request->checkin_issue)) {
                $fhr->checkin_issue=$request->checkin_issue;
                }
                if (!is_null($request->safety)) {
                $fhr->safety=$request->safety;
                }
                if (!is_null($request->delay_explanation)) {
                $fhr->delay_explanation=$request->delay_explanation;
                    }
                if (!is_null($request->missed_artsg)) {
                $fhr->missed_artsg=$request->missed_artsg;
                 }
            $fhr->flight_id = $request->flight_id;

            $fhr->save();
        }

            $invol_denied_boarding                  =  isset($request->invol_denied_boarding) ?  ' '.$request->invol_denied_boarding  : ' ';
            $other               =  isset($request->other) ?  ' '.$request->other  : ' ';
            $ramp               =  isset($request->ramp) ?  ' '.$request->ramp  : ' ';
            $checkin_issue =  isset($request->checkin_issue) ?  ' '.$request->checkin_issue  : ' ';
            $safety     =  isset($request->safety) ?  ' '.$request->safety  : ' ';
            $delay_explanation                  =  isset($request->delay_explanation) ?  ' '.$request->delay_explanation  : ' ';
            $missed_artsg               =  isset($request->missed_artsg) ?  ' '.$request->missed_artsg  : ' ';

            $name =  Auth::user()->name;
            $current_date = Carbon::now();

            $user_name = "<div class='name text-end'> $name </div>";

                        $my_invol_denied_boarding = isset($request->invol_denied_boarding) ?  " <div class='row'>
                        <div class='col-4 '>
                            <div class='lowerTabLabel fs-8 '>
                            INVOL DENIED BOARDING
                            </div>
                        </div>
                        <div class='col-8 '>
                            <div class='lowerTabValue fs-8'>
                            $invol_denied_boarding
                            </div>
                        </div>
                    </div>" : '';

                        $my_other = isset($request->other) ?  " <div class='row'>
                                        <div class='col-4 '>
                                            <div class='lowerTabLabel fs-8 '>
                                                OTHER
                                            </div>
                                        </div>
                                        <div class='col-8 '>
                                            <div class='lowerTabValue fs-8'>
                                                $other
                                            </div>
                                        </div>
                                    </div>" : '';

                        $myramp = isset($request->ramp) ?  " <div class='row'>
                                <div class='col-4 '>
                                    <div class='lowerTabLabel fs-8 '>
                                      RAMP
                                    </div>
                                </div>
                                <div class='col-8 '>
                                    <div class='lowerTabValue fs-8'>
                                    $ramp
                                    </div>
                                </div>
                            </div>" : '';

                        $my_checkin_issue = isset($request->checkin_issue) ?  " <div class='row'>
                        <div class='col-4 '>
                            <div class='lowerTabLabel fs-8 '>
                           CHECKIN-ISSUE
                            </div>
                        </div>
                        <div class='col-8 '>
                            <div class='lowerTabValue fs-8'>
                            $checkin_issue
                            </div>
                        </div>
                    </div>" : '';

                    $my_safety = isset($request->safety) ?  " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        SAFETY
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $safety
                        </div>
                    </div>
                </div>" : '';

                $my_delay_explanation = isset($request->delay_explanation) ?  " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                      DELAY EXPLANATION
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $delay_explanation
                        </div>
                    </div>
                </div>" : '';

                $my_missed_artsg = isset($request->missed_artsg) ?  " <div class='row'>
                <div class='col-4 '>
                    <div class='lowerTabLabel fs-8 '>
                    MISSED ARTSG
                    </div>
                </div>
                <div class='col-8 '>
                    <div class='lowerTabValue fs-8'>
                    $missed_artsg
                    </div>
                </div>
            </div>" : '';



            $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "
            <div class='text text-dark '>
                $user_name
                <div class='border border-secondary p-1 rounded mt-2'>
                    $my_invol_denied_boarding
                    $my_other
                    $myramp
                    $my_checkin_issue
                    $my_safety
                    $my_delay_explanation
                    $my_missed_artsg
                </div>
                <div class='time text-end'>$current_date</div>
            </div>
        </div>"
            ];


            Chat::create($data);

        return response()->json($flight_id);
    }

    public function occ_save(Request $request){

        $flight_id = $request->flight_id;

        $occ_exist = Occ::where('flight_id',$flight_id)->first();
        if($occ_exist){
            if (!is_null($request->date)) {
            $occ_exist->date=$request->date;
            }
            if (!is_null($request->airport)) {
                $occ_exist->airport=$request->airport;
            }
            if (!is_null($request->airline)) {
            $occ_exist->airline=$request->airline;
            }
            if (!is_null($request->type_departure_arrival)) {
            $occ_exist->type_departure_arrival=$request->type_departure_arrival;
            }
            if (!is_null($request->broadcast_message)) {
            $occ_exist->broadcast_message=$request->broadcast_message;
            }
            $occ_exist->save();
        }else{

            $occ = new Occ;
            if(!is_null($request->date)){
                $occ->date = $request->date;
            }
            if(!is_null($request->airport)){
                $occ->airport = $request->airport;
            }
            if(!is_null($request->airline)){
                $occ->airline = $request->airline;
            }
            if(!is_null($request->type_departure_arrival)){
                $occ->type_departure_arrival = $request->type_departure_arrival;
            }
            if(!is_null($request->broadcast_message)){
                $occ->broadcast_message = $request->broadcast_message;
            }
            $occ->flight_id = $request->flight_id;

            $occ->save();
        }

            $date                  =  isset($request->date) ?  ' '.$request->date  : ' ';
            $airline               =  isset($request->airline) ?  ' '.$request->airline  : ' ';
            $airport               =  isset($request->airport) ?  ' '.$request->airport  : ' ';
            $type_depature_arrival =  isset($request->type_depature_arrival) ?  ' '.$request->type_depature_arrival  : ' ';
            $broadcast_message     =  isset($request->broadcast_message) ?  ' '.$request->broadcast_message  : ' ';
            $name =  Auth::user()->name;
            $current_date = Carbon::now();

            $user_name = "<div class='name text-end'> $name </div>";

                        $my_airline = isset($request->airline) ?  " <div class='row'>
                        <div class='col-4 '>
                            <div class='lowerTabLabel fs-8 '>
                                AIRPORT
                            </div>
                        </div>
                        <div class='col-8 '>
                            <div class='lowerTabValue fs-8'>
                                $airline
                            </div>
                        </div>
                    </div>" : '';

                        $my_airport = isset($request->airport) ?  " <div class='row'>
                                        <div class='col-4 '>
                                            <div class='lowerTabLabel fs-8 '>
                                                AIRPORT
                                            </div>
                                        </div>
                                        <div class='col-8 '>
                                            <div class='lowerTabValue fs-8'>
                                                $airport
                                            </div>
                                        </div>
                                    </div>" : '';

                        $mybroadcast_message = isset($request->broadcast_message) ?  " <div class='row'>
                                <div class='col-4 '>
                                    <div class='lowerTabLabel fs-8 '>
                                        BROADCAST MESSAGE
                                    </div>
                                </div>
                                <div class='col-8 '>
                                    <div class='lowerTabValue fs-8'>
                                    $broadcast_message
                                    </div>
                                </div>
                            </div>" : '';

                            $mytype_depature_arrival = isset($request->type_depature_arrival) ?  " <div class='row'>
                            <div class='col-4 '>
                                <div class='lowerTabLabel fs-8 '>
                                    Type
                                </div>
                            </div>
                            <div class='col-8 '>
                                <div class='lowerTabValue fs-8'>
                                $type_depature_arrival
                                </div>
                            </div>
                            </div>" : '';
            $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "
            <div class='text text-dark '>
                $user_name
                <div class='border border-secondary p-1 rounded mt-2'>
                    $my_airline
                   $my_airport
                   $mybroadcast_message
                   $mytype_depature_arrival
                </div>
                <div class='time text-end'>$current_date</div></div></div>"
            ];


            Chat::create($data);

        return response()->json($flight_id);
    }

    public function pts_save(Request $request)
    {

        $flight_id = $request->flight_id;

        $Pts_exist = Pts::where('flight_id', $flight_id)->first();

        if ($Pts_exist) {
            if (!is_null($request->utc_or_local)) {
                $Pts_exist->utc_or_local = $request->utc_or_local;
            }
            if (!is_null($request->jetway_steps)) {
                $Pts_exist->jetway_steps = $request->jetway_steps;
            }
            if (!is_null($request->jetway_on)) {
                $Pts_exist->jetway_on = $request->jetway_on;
            }
            if (!is_null($request->back_steps_used)) {
                $Pts_exist->back_steps_used = $request->back_steps_used;
            }
            if (!is_null($request->first_pax_off)) {
                $Pts_exist->first_pax_off = $request->first_pax_off;
            }
            if (!is_null($request->last_pax_off)) {
                $Pts_exist->last_pax_off = $request->last_pax_off;
            }
            if (!is_null($request->clearners_on_board)) {
                $Pts_exist->clearners_on_board = $request->clearners_on_board;
            }
            if (!is_null($request->clearners_off_board)) {
                $Pts_exist->clearners_off_board = $request->clearners_off_board;
            }
            if (!is_null($request->fueling_start)) {
                $Pts_exist->fueling_start = $request->fueling_start;
            }

            if (!is_null($request->fueling_completed)) {
                $Pts_exist->fueling_completed = $request->fueling_completed;
            }
            if (!is_null($request->gate_open)) {
                $Pts_exist->gate_open = $request->gate_open;
            }
            if (!is_null($request->crew_at_gate)) {
                $Pts_exist->crew_at_gate = $request->crew_at_gate;
            }
            if (!is_null($request->boarding_start_time)) {
                $Pts_exist->boarding_start_time = $request->boarding_start_time;
            }
            if (!is_null($request->pre_boarding_started)) {
                $Pts_exist->pre_boarding_started = $request->pre_boarding_started;
            }
            if (!is_null($request->first_pax_boarding_at_gate)) {
                $Pts_exist->first_pax_boarding_at_gate = $request->first_pax_boarding_at_gate;
            }
            if (!is_null($request->last_pax_boarding_at_gate)) {
                $Pts_exist->last_pax_boarding_at_gate = $request->last_pax_boarding_at_gate;
            }
            if (!is_null($request->first_pax_on_board)) {
                $Pts_exist->first_pax_on_board = $request->first_pax_on_board;
            }
            if (!is_null($request->last_pax_on_board)) {
                $Pts_exist->last_pax_on_board = $request->last_pax_on_board;
            }
            if (!is_null($request->accepted_pax)) {
                $Pts_exist->accepted_pax = $request->accepted_pax;
            }

            if (!is_null($request->first_bag_loaded)) {
                $Pts_exist->first_bag_loaded = $request->first_bag_loaded;
            }
            if (!is_null($request->last_bag_loaded)) {
                $Pts_exist->last_bag_loaded = $request->last_bag_loaded;
            }
            if (!is_null($request->gate_bags_collects_by_loading_team)) {
                $Pts_exist->gate_bags_collects_by_loading_team = $request->gate_bags_collects_by_loading_team;
            }
            if (!is_null($request->bag_search_started)) {
                $Pts_exist->bag_search_started = $request->bag_search_started;
            }
            if (!is_null($request->bag_search_finished)) {
                $Pts_exist->bag_search_finished = $request->bag_search_finished;
            }
            if (!is_null($request->loadsheet_on_board)) {
                $Pts_exist->loadsheet_on_board = $request->loadsheet_on_board;
            }
            if (!is_null($request->noctoc)) {
                $Pts_exist->noctoc = $request->noctoc;
            }
            if (!is_null($request->all_doors_closed)) {
                $Pts_exist->all_doors_closed = $request->all_doors_closed;
            }
            if (!is_null($request->jetway_steps_off)) {
                $Pts_exist->jetway_steps_off = $request->jetway_steps_off;
            }
            if (!is_null($request->tug_connected)) {
                $Pts_exist->tug_connected = $request->tug_connected;
            }
            if (!is_null($request->final_walk_around)) {
                $Pts_exist->final_walk_around = $request->final_walk_around;
            }
            if (!is_null($request->pilot_headset)) {
                $Pts_exist->pilot_headset = $request->pilot_headset;
            }
            if (!is_null($request->ready_to_go)) {
                $Pts_exist->ready_to_go = $request->ready_to_go;
            }
            if (!is_null($request->pushback)) {
                $Pts_exist->pushback = $request->pushback;
            }
            if (!is_null($request->cabin_bags_at_checkin)) {
                $Pts_exist->cabin_bags_at_checkin = $request->cabin_bags_at_checkin;
            }
            if (!is_null($request->cabin_bags_at_gate)) {
                $Pts_exist->cabin_bags_at_gate = $request->cabin_bags_at_gate;
            }
            if (!is_null($request->all_doors_and_panels_are_closed)) {
                $Pts_exist->all_doors_and_panels_are_closed = $request->all_doors_and_panels_are_closed;
            }
            if (!is_null($request->ckin_open)) {
                $Pts_exist->ckin_open = $request->ckin_open;
            }
            if (!is_null($request->ckin_closed)) {
                $Pts_exist->ckin_closed = $request->ckin_closed;
            }
            if (!is_null($request->mhb_ahl)) {
                $Pts_exist->mhb_ahl = $request->mhb_ahl;
            }
            if (!is_null($request->mhb_ohd)) {
                $Pts_exist->mhb_ohd = $request->mhb_ohd;
            }
            if (!is_null($request->mhb_dhr)) {
                $Pts_exist->mhb_dhr = $request->mhb_dhr;
            }
            $Pts_exist->save();
        } else {
            $Pts = new Pts();
            if (!is_null($request->utc_or_local)) {
                $Pts->utc_or_local = $request->utc_or_local;
            }
            if (!is_null($request->jetway_steps)) {
                $Pts->jetway_steps = $request->jetway_steps;
            }
            if (!is_null($request->jetway_on)) {
                $Pts->jetway_on = $request->jetway_on;
            }
            if (!is_null($request->back_steps_used)) {
                $Pts->back_steps_used = $request->back_steps_used;
            }
            if (!is_null($request->first_pax_off)) {
                $Pts->first_pax_off = $request->first_pax_off;
            }
            if (!is_null($request->last_pax_off)) {
                $Pts->last_pax_off = $request->last_pax_off;
            }
            if (!is_null($request->clearners_on_board)) {
                $Pts->clearners_on_board = $request->clearners_on_board;
            }
            if (!is_null($request->clearners_off_board)) {
                $Pts->clearners_off_board = $request->clearners_off_board;
            }
            if (!is_null($request->fueling_start)) {
                $Pts->fueling_start = $request->fueling_start;
            }

            if (!is_null($request->fueling_completed)) {
                $Pts->fueling_completed = $request->fueling_completed;
            }
            if (!is_null($request->gate_open)) {
                $Pts->gate_open = $request->gate_open;
            }
            if (!is_null($request->crew_at_gate)) {
                $Pts->crew_at_gate = $request->crew_at_gate;
            }
            if (!is_null($request->boarding_start_time)) {
                $Pts->boarding_start_time = $request->boarding_start_time;
            }
            if (!is_null($request->pre_boarding_started)) {
                $Pts->pre_boarding_started = $request->pre_boarding_started;
            }
            if (!is_null($request->first_pax_boarding_at_gate)) {
                $Pts->first_pax_boarding_at_gate = $request->first_pax_boarding_at_gate;
            }
            if (!is_null($request->last_pax_boarding_at_gate)) {
                $Pts->last_pax_boarding_at_gate = $request->last_pax_boarding_at_gate;
            }
            if (!is_null($request->first_pax_on_board)) {
                $Pts->first_pax_on_board = $request->first_pax_on_board;
            }
            if (!is_null($request->last_pax_on_board)) {
                $Pts->last_pax_on_board = $request->last_pax_on_board;
            }
            if (!is_null($request->accepted_pax)) {
                $Pts->accepted_pax = $request->accepted_pax;
            }

            if (!is_null($request->first_bag_loaded)) {
                $Pts->first_bag_loaded = $request->first_bag_loaded;
            }
            if (!is_null($request->last_bag_loaded)) {
                $Pts->last_bag_loaded = $request->last_bag_loaded;
            }
            if (!is_null($request->gate_bags_collects_by_loading_team)) {
                $Pts->gate_bags_collects_by_loading_team = $request->gate_bags_collects_by_loading_team;
            }
            if (!is_null($request->bag_search_started)) {
                $Pts->bag_search_started = $request->bag_search_started;
            }
            if (!is_null($request->bag_search_finished)) {
                $Pts->bag_search_finished = $request->bag_search_finished;
            }
            if (!is_null($request->loadsheet_on_board)) {
                $Pts->loadsheet_on_board = $request->loadsheet_on_board;
            }
            if (!is_null($request->noctoc)) {
                $Pts->noctoc = $request->noctoc;
            }
            if (!is_null($request->all_doors_closed)) {
                $Pts->all_doors_closed = $request->all_doors_closed;
            }
            if (!is_null($request->jetway_steps_off)) {
                $Pts->jetway_steps_off = $request->jetway_steps_off;
            }
            if (!is_null($request->tug_connected)) {
                $Pts->tug_connected = $request->tug_connected;
            }
            if (!is_null($request->final_walk_around)) {
                $Pts->final_walk_around = $request->final_walk_around;
            }
            if (!is_null($request->pilot_headset)) {
                $Pts->pilot_headset = $request->pilot_headset;
            }
            if (!is_null($request->ready_to_go)) {
                $Pts->ready_to_go = $request->ready_to_go;
            }
            if (!is_null($request->pushback)) {
                $Pts->pushback = $request->pushback;
            }
            if (!is_null($request->cabin_bags_at_checkin)) {
                $Pts->cabin_bags_at_checkin = $request->cabin_bags_at_checkin;
            }
            if (!is_null($request->cabin_bags_at_gate)) {
                $Pts->cabin_bags_at_gate = $request->cabin_bags_at_gate;
            }
            if (!is_null($request->all_doors_and_panels_are_closed)) {
                $Pts->all_doors_and_panels_are_closed = $request->all_doors_and_panels_are_closed;
            }
            if (!is_null($request->ckin_open)) {
                $Pts->ckin_open = $request->ckin_open;
            }
            if (!is_null($request->ckin_closed)) {
                $Pts->ckin_closed = $request->ckin_closed;
            }
            if (!is_null($request->mhb_ahl)) {
                $Pts->mhb_ahl = $request->mhb_ahl;
            }
            if (!is_null($request->mhb_ohd)) {
                $Pts->mhb_ohd = $request->mhb_ohd;
            }
            if (!is_null($request->mhb_dhr)) {
                $Pts->mhb_dhr = $request->mhb_dhr;
            }
            $Pts->flight_id = $request->flight_id;

            $Pts->save();
        }

        $utc_or_local = isset($request->utc_or_local) ? ' ' . $request->utc_or_local : ' ';
        $jetway_steps = isset($request->jetway_steps) ? ' ' . $request->jetway_steps : ' ';
        $jetway_on = isset($request->jetway_on) ? ' ' . $request->jetway_on : ' ';
        $back_steps_used = isset($request->back_steps_used) ? ' ' . $request->back_steps_used : ' ';
        $first_pax_off = isset($request->first_pax_off) ? ' ' . $request->first_pax_off : ' ';
        $last_pax_off = isset($request->last_pax_off) ? ' ' . $request->last_pax_off : ' ';
        $clearners_on_board = isset($request->clearners_on_board) ? ' ' . $request->clearners_on_board : ' ';
        $clearners_off_board = isset($request->clearners_off_board) ? ' ' . $request->clearners_off_board : ' ';
        $fueling_start = isset($request->fueling_start) ? ' ' . $request->fueling_start : ' ';
        $fueling_completed = isset($request->fueling_completed) ? ' ' . $request->fueling_completed : ' ';
        $gate_open = isset($request->gate_open) ? ' ' . $request->gate_open : ' ';
        $crew_at_gate = isset($request->crew_at_gate) ? ' ' . $request->crew_at_gate : ' ';
        $boarding_start_time = isset($request->boarding_start_time) ? ' ' . $request->boarding_start_time : ' ';
        $pre_boarding_started = isset($request->pre_boarding_started) ? ' ' . $request->pre_boarding_started : ' ';
        $first_pax_boarding_at_gate = isset($request->first_pax_boarding_at_gate) ? ' ' . $request->first_pax_boarding_at_gate : ' ';
        $last_pax_boarding_at_gate = isset($request->last_pax_boarding_at_gate) ? ' ' . $request->last_pax_boarding_at_gate : ' ';
        $first_pax_on_board = isset($request->first_pax_on_board) ? ' ' . $request->first_pax_on_board : ' ';
        $last_pax_on_board = isset($request->last_pax_on_board) ? ' ' . $request->last_pax_on_board : ' ';
        $accepted_pax = isset($request->accepted_pax) ? ' ' . $request->accepted_pax : ' ';
        $first_bag_loaded = isset($request->first_bag_loaded) ? ' ' . $request->first_bag_loaded : ' ';
        $last_bag_loaded = isset($request->last_bag_loaded) ? ' ' . $request->last_bag_loaded : ' ';
        $gate_bags_collects_by_loading_team = isset($request->gate_bags_collects_by_loading_team) ? ' ' . $request->gate_bags_collects_by_loading_team : ' ';
        $bag_search_started = isset($request->bag_search_started) ? ' ' . $request->bag_search_started : ' ';
        $bag_search_finished = isset($request->bag_search_finished) ? ' ' . $request->bag_search_finished : ' ';
        $loadsheet_on_board = isset($request->loadsheet_on_board) ? ' ' . $request->loadsheet_on_board : ' ';
        $all_doors_closed = isset($request->all_doors_closed) ? ' ' . $request->all_doors_closed : ' ';
        $jetway_steps_off = isset($request->jetway_steps_off) ? ' ' . $request->jetway_steps_off : ' ';
        $tug_connected = isset($request->tug_connected) ? ' ' . $request->tug_connected : ' ';
        $final_walk_around = isset($request->final_walk_around) ? ' ' . $request->final_walk_around : ' ';
        $pilot_headset = isset($request->pilot_headset) ? ' ' . $request->pilot_headset : ' ';
        $ready_to_go = isset($request->ready_to_go) ? ' ' . $request->ready_to_go : ' ';
        $pushback = isset($request->pushback) ? ' ' . $request->pushback : ' ';
        $cabin_bags_at_checkin = isset($request->cabin_bags_at_checkin) ? ' ' . $request->cabin_bags_at_checkin : ' ';
        $cabin_bags_at_gate = isset($request->cabin_bags_at_gate) ? ' ' . $request->cabin_bags_at_gate : ' ';
        $all_doors_and_panels_are_closed = isset($request->all_doors_and_panels_are_closed) ? ' ' . $request->all_doors_and_panels_are_closed : ' ';
        $ckin_open = isset($request->ckin_open) ? ' ' . $request->ckin_open : ' ';
        $ckin_closed = isset($request->ckin_closed) ? ' ' . $request->ckin_closed : ' ';
        $mhb_ahl = isset($request->mhb_ahl) ? ' ' . $request->mhb_ahl : ' ';
        $mhb_ohd = isset($request->mhb_ohd) ? ' ' . $request->mhb_ohd : ' ';
        $mhb_dhr = isset($request->mhb_dhr) ? ' ' . $request->mhb_dhr : ' ';


        $name = Auth::user()->name;
        $current_date = Carbon::now();

        $user_name = "<div class='name text-end'> $name </div>";

        $my_utc_or_local = isset($request->utc_or_local) ? " <div class='row'>
                        <div class='col-4 '>
                            <div class='lowerTabLabel fs-8 '>
                            TIME
                            </div>
                        </div>
                        <div class='col-8 '>
                            <div class='lowerTabValue fs-8'>
                            $utc_or_local
                            </div>
                        </div>
                    </div>" : '';

        $my_jetway_steps = isset($request->jetway_steps) ? " <div class='row'>
                                        <div class='col-4 '>
                                            <div class='lowerTabLabel fs-8 '>
                                            JETWAY STEPS
                                            </div>
                                        </div>
                                        <div class='col-8 '>
                                            <div class='lowerTabValue fs-8'>
                                            $jetway_steps
                                            </div>
                                        </div>
                                    </div>" : '';

        $my_jetway_on = isset($request->jetway_on) ? " <div class='row'>
                                <div class='col-4 '>
                                    <div class='lowerTabLabel fs-8 '>
                                    JETWAY ON
                                    </div>
                                </div>
                                <div class='col-8 '>
                                    <div class='lowerTabValue fs-8'>
                                    $jetway_on
                                    </div>
                                </div>
                            </div>" : '';

        $my_back_steps_used = isset($request->back_steps_used) ? " <div class='row'>
                        <div class='col-4 '>
                            <div class='lowerTabLabel fs-8 '>
                            BACK STEP USED
                            </div>
                        </div>
                        <div class='col-8 '>
                            <div class='lowerTabValue fs-8'>
                            $back_steps_used
                            </div>
                        </div>
                    </div>" : '';

        $my_first_pax_off = isset($request->first_pax_off) ? " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        FIRST PAX OFF
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $first_pax_off
                        </div>
                    </div>
                </div>" : '';

        $my_last_pax_off = isset($request->last_pax_off) ? " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        LAST PAX OFF
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $last_pax_off
                        </div>
                    </div>
                </div>" : '';

        $my_clearners_on_board = isset($request->clearners_on_board) ? " <div class='row'>
                <div class='col-4 '>
                    <div class='lowerTabLabel fs-8 '>
                     CLEANERS ON BOARD
                    </div>
                </div>
                <div class='col-8 '>
                    <div class='lowerTabValue fs-8'>
                    $clearners_on_board
                    </div>
                </div>
            </div>" : '';

        $my_clearners_off_board = isset($request->clearners_off_board) ? " <div class='row'>
                <div class='col-4 '>
                    <div class='lowerTabLabel fs-8 '>
                    CLEANERS OFF BOARD
                    </div>
                </div>
                <div class='col-8 '>
                    <div class='lowerTabValue fs-8'>
                    $clearners_off_board
                    </div>
                </div>
            </div>" : '';
        $my_fueling_start = isset($request->fueling_start) ? " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                FUELING START
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $fueling_start
                </div>
            </div>
        </div>" : '';

        $my_fueling_completed = isset($request->fueling_completed) ? " <div class='row'>
                            <div class='col-4 '>
                                <div class='lowerTabLabel fs-8 '>
                     FUELING COMPLETED
                                </div>
                            </div>
                            <div class='col-8 '>
                                <div class='lowerTabValue fs-8'>
                                $fueling_completed
                                </div>
                            </div>
                        </div>" : '';

        $my_gate_open = isset($request->gate_open) ? " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        GATE OPEN
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $gate_open
                        </div>
                    </div>
                </div>" : '';

        $my_crew_at_gate = isset($request->crew_at_gate) ? " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                CREW AT GATE
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $crew_at_gate
                </div>
            </div>
        </div>" : '';

        $my_boarding_start_time = isset($request->boarding_start_time) ? " <div class='row'>
        <div class='col-4 '>
            <div class='lowerTabLabel fs-8 '>
            BOARDING START TIME
            </div>
        </div>
        <div class='col-8 '>
            <div class='lowerTabValue fs-8'>
            $boarding_start_time
            </div>
        </div>
    </div>" : '';

        $my_pre_boarding_started = isset($request->pre_boarding_started) ? " <div class='row'>
        <div class='col-4 '>
            <div class='lowerTabLabel fs-8 '>
            PRE BOARDING STARTED
            </div>
        </div>
        <div class='col-8 '>
            <div class='lowerTabValue fs-8'>
            $pre_boarding_started
            </div>
        </div>
    </div>" : '';

        $my_first_pax_boarding_at_gate = isset($request->first_pax_boarding_at_gate) ? " <div class='row'>
    <div class='col-4 '>
        <div class='lowerTabLabel fs-8 '>
        FIRST PAX BOARDING AT GATE
        </div>
    </div>
    <div class='col-8 '>
        <div class='lowerTabValue fs-8'>
        $first_pax_boarding_at_gate
        </div>
    </div>
</div>" : '';

        $my_last_pax_boarding_at_gate = isset($request->last_pax_boarding_at_gate) ? " <div class='row'>
    <div class='col-4 '>
        <div class='lowerTabLabel fs-8 '>
        LAST PAX BOARDING AT GATE
        </div>
    </div>
    <div class='col-8 '>
        <div class='lowerTabValue fs-8'>
        $last_pax_boarding_at_gate
        </div>
    </div>
</div>" : '';
        $my_first_pax_on_board = isset($request->first_pax_on_board) ? " <div class='row'>
<div class='col-4 '>
    <div class='lowerTabLabel fs-8 '>
    FIRST PAX ON BOARD
    </div>
</div>
<div class='col-8 '>
    <div class='lowerTabValue fs-8'>
    $first_pax_on_board
    </div>
</div>
</div>" : '';

        $my_last_pax_on_board = isset($request->last_pax_on_board) ? " <div class='row'>
                <div class='col-4 '>
                    <div class='lowerTabLabel fs-8 '>
                    LAST PAX ON BOARD
                    </div>
                </div>
                <div class='col-8 '>
                    <div class='lowerTabValue fs-8'>
                    $last_pax_on_board
                    </div>
                </div>
            </div>" : '';

        $my_accepted_pax = isset($request->accepted_pax) ? " <div class='row'>
        <div class='col-4 '>
            <div class='lowerTabLabel fs-8 '>
            ACCEPTED PAX
            </div>
        </div>
        <div class='col-8 '>
            <div class='lowerTabValue fs-8'>
            $accepted_pax
            </div>
        </div>
    </div>" : '';

        $my_first_bag_loaded = isset($request->first_bag_loaded) ? " <div class='row'>
<div class='col-4 '>
    <div class='lowerTabLabel fs-8 '>
    FIRST BAG LOADED
    </div>
</div>
<div class='col-8 '>
    <div class='lowerTabValue fs-8'>
    $first_bag_loaded
    </div>
</div>
</div>" : '';

        $my_last_bag_loaded = isset($request->last_bag_loaded) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
LAST BAG LOADED
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$last_bag_loaded
</div>
</div>
</div>" : '';

        $my_gate_bags_collects_by_loading_team = isset($request->gate_bags_collects_by_loading_team) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
GATE BAG COLLECTS BY LOADING TEAM
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$gate_bags_collects_by_loading_team
</div>
</div>
</div>" : '';

        $my_bag_search_started = isset($request->bag_search_started) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
BAG SEARCH STARTED
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$bag_search_started
</div>
</div>
</div>" : '';

        $my_bag_search_finished = isset($request->bag_search_finished) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
BAG SEARCH FINISH
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$bag_search_finished
</div>
</div>
</div>" : '';
        $my_loadsheet_on_board = isset($request->loadsheet_on_board) ? " <div class='row'>
<div class='col-4 '>
    <div class='lowerTabLabel fs-8 '>
    LOADSHEET ON BOARD
    </div>
</div>
<div class='col-8 '>
    <div class='lowerTabValue fs-8'>
    $loadsheet_on_board
    </div>
</div>
</div>" : '';

        $my_all_doors_closed = isset($request->all_doors_closed) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
ALL DOORS CLOSED
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$all_doors_closed
</div>
</div>
</div>" : '';

        $my_jetway_steps_off = isset($request->jetway_steps_off) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
JETWAY STEPS OFF
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$jetway_steps_off
</div>
</div>
</div>" : '';
        $my_tug_connected = isset($request->tug_connected) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
TUG CONNECTED
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$tug_connected
</div>
</div>
</div>" : '';

        $my_final_walk_around = isset($request->final_walk_around) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
FINAL WALK AROUND
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$final_walk_around
</div>
</div>
</div>" : '';

        $my_pilot_headset = isset($request->pilot_headset) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
PILOT HEADSET
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$pilot_headset
</div>
</div>
</div>" : '';
        $my_ready_to_go = isset($request->ready_to_go) ? " <div class='row'>
<div class='col-4 '>
    <div class='lowerTabLabel fs-8 '>
    READY TO GO
    </div>
</div>
<div class='col-8 '>
    <div class='lowerTabValue fs-8'>
    $ready_to_go
    </div>
</div>
</div>" : '';

        $my_pushback = isset($request->pushback) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
PUSHBACK
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$pushback
</div>
</div>
</div>" : '';

        $my_cabin_bags_at_checkin = isset($request->cabin_bags_at_checkin) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
CABIN BAGS AT CHECKIN
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$cabin_bags_at_checkin
</div>
</div>
</div>" : '';

        $my_cabin_bags_at_gate = isset($request->cabin_bags_at_gate) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
CABIN BAGS AT GATE
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$cabin_bags_at_gate
</div>
</div>
</div>" : '';

        $my_all_doors_and_panels_are_closed = isset($request->all_doors_and_panels_are_closed) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
ALL DOORS AND PANELS ARE CLOSED
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$all_doors_and_panels_are_closed
</div>
</div>
</div>" : '';
        $my_ckin_open = isset($request->ckin_open) ? " <div class='row'>
<div class='col-4 '>
    <div class='lowerTabLabel fs-8 '>
    CKIN OPEN
    </div>
</div>
<div class='col-8 '>
    <div class='lowerTabValue fs-8'>
    $ckin_open
    </div>
</div>
</div>" : '';

        $my_ckin_closed = isset($request->ckin_closed) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
CKIN CLOSED
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$ckin_closed
</div>
</div>
</div>" : '';

        $my_mhb_ahl = isset($request->mhb_ahl) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
MHB AHL
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$mhb_ahl
</div>
</div>
</div>" : '';
        $my_mhb_ohd = isset($request->mhb_ohd) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
MHB OHD
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$mhb_ohd
</div>
</div>
</div>" : '';
        $my_mhb_dhr = isset($request->mhb_dhr) ? " <div class='row'>
<div class='col-4 '>
<div class='lowerTabLabel fs-8 '>
MHB DHR
</div>
</div>
<div class='col-8 '>
<div class='lowerTabValue fs-8'>
$mhb_dhr
</div>
</div>
</div>" : '';

        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "
            <div class='text text-dark '>
                $user_name
                <div class='border border-secondary p-1 rounded mt-2'>
                $my_utc_or_local
                $my_jetway_steps
                $my_jetway_on
                $my_back_steps_used
                $my_first_pax_off
                $my_last_pax_off
                $my_clearners_on_board
                $my_clearners_off_board
                $my_fueling_start
                $my_fueling_completed
                $my_gate_open
                $my_crew_at_gate
                $my_boarding_start_time
                $my_pre_boarding_started
                $my_first_pax_boarding_at_gate
                $my_last_pax_boarding_at_gate
                $my_first_pax_on_board
                $my_last_pax_on_board
                $my_accepted_pax
                $my_first_bag_loaded
                $my_last_bag_loaded
                $my_gate_bags_collects_by_loading_team
                $my_bag_search_started
                $my_bag_search_finished
                $my_loadsheet_on_board
                $my_all_doors_closed
                $my_tug_connected
                $my_final_walk_around
                $my_pilot_headset
                $my_ready_to_go
                $my_pushback
                $my_cabin_bags_at_checkin
                $my_cabin_bags_at_gate
                $my_all_doors_and_panels_are_closed
                $my_ckin_open
                $my_ckin_closed
                $my_mhb_ahl
                $my_mhb_ohd
                $my_mhb_dhr
                </div>
                <div class='time text-end'>$current_date</div>
            </div>
        </div>"
        ];


        Chat::create($data);

        return response()->json($flight_id);
    }

    public function trc_save(Request $request)
    {
        $flight_id =  $request->flight_id;

        $trc_exist = TRC::where('flight_id', $flight_id)->first();

        if ($trc_exist) {
            if (!is_null($request->name)) {
                $trc_exist->name = $request->name;
            }
            if (!is_null($request->mobile)) {
                $trc_exist->mobile = $request->mobile;
            }
            if (!is_null($request->remarks)) {
                $trc_exist->remarks = $request->remarks;
            }
            if (!is_null($request->gate_trc)) {
                $trc_exist->gate_trc = $request->gate_trc;
            }
            if (!is_null($request->stand)) {
                $trc_exist->stand = $request->stand;
            }
            if (!is_null($request->baggage_belt)) {
                $trc_exist->baggage_belt = $request->baggage_belt;
            }
            if (!is_null($request->pos_trc)) {
                $trc_exist->pos_trc = $request->pos_trc;
            }
            if (!is_null($request->crew)) {
                $trc_exist->crew = $request->crew;
            }
            if (!is_null($request->pantry)) {
                $trc_exist->pantry = $request->pantry;
            }
            if (!is_null($request->uplifted)) {
                $trc_exist->uplifted = $request->uplifted;
            }
            if (!is_null($request->captain)) {
                $trc_exist->captain = $request->captain;
            }
            if (!is_null($request->dow)) {
                $trc_exist->dow = $request->dow;
            }
            if (!is_null($request->doi_trc)) {
                $trc_exist->doi_trc = $request->doi_trc;
            }
            if (!is_null($request->mtow)) {
                $trc_exist->mtow = $request->mtow;
            }

            if (!is_null($request->rtow)) {
                $trc_exist->rtow = $request->rtow;
            }
            if (!is_null($request->taxi)) {
                $trc_exist->taxi = $request->taxi;
            }
            if (!is_null($request->tof_fuel)) {
                $trc_exist->tof_fuel = $request->tof_fuel;
            }

            if (!is_null($request->block)) {
                $trc_exist->block = $request->block;
            }
            if (!is_null($request->altn)) {
                $trc_exist->altn = $request->altn;
            }
            if (!is_null($request->take_off)) {
                $trc_exist->take_off = $request->take_off;
            }
            if (!is_null($request->trip)) {
                $trc_exist->trip = $request->trip;
            }
            if (!is_null($request->eet)) {
                $trc_exist->eet = $request->eet;
            }
            if (!is_null($request->dest)) {
                $trc_exist->dest = $request->dest;
            }
            if (!is_null($request->pos_2)) {
                $trc_exist->pos_2 = $request->pos_2;
            }
            if (!is_null($request->lr)) {
                $trc_exist->lr = $request->lr;
            }

            if (!is_null($request->content)) {
                $trc_exist->content = $request->content;
            }
            if (!is_null($request->uld_id)) {
                $trc_exist->uld_id = $request->uld_id;
            }
            if (!is_null($request->owner)) {
                $trc_exist->owner = $request->owner;
            }
            if (!is_null($request->pcs)) {
                $trc_exist->pcs = $request->pcs;
            }
            if (!is_null($request->wt)) {
                $trc_exist->wt = $request->wt;
            }
            if (!is_null($request->vr)) {
                $trc_exist->vr = $request->vr;
            }
            if (!is_null($request->noctoc)) {
                $trc_exist->noctoc = $request->noctoc;
            }
            if (!is_null($request->details)) {
                $trc_exist->details = $request->details;
            }

            $trc_exist->save();
        } else {
            $trc = new TRC();
            if (!is_null($request->name)) {
                $trc->name = $request->name;
            }
            if (!is_null($request->mobile)) {
                $trc->mobile = $request->mobile;
            }
            if (!is_null($request->remarks)) {
                $trc->remarks = $request->remarks;
            }
            if (!is_null($request->gate_trc)) {
                $trc->gate_trc = $request->gate_trc;
            }
            if (!is_null($request->stand)) {
                $trc->stand = $request->stand;
            }
            if (!is_null($request->baggage_belt)) {
                $trc->baggage_belt = $request->baggage_belt;
            }
            if (!is_null($request->pos_trc)) {
                $trc->pos_trc = $request->pos_trc;
            }
            if (!is_null($request->crew)) {
                $trc->crew = $request->crew;
            }
            if (!is_null($request->pantry)) {
                $trc->pantry = $request->pantry;
            }
            if (!is_null($request->uplifted)) {
                $trc->uplifted = $request->uplifted;
            }
            if (!is_null($request->captain)) {
                $trc->captain = $request->captain;
            }
            if (!is_null($request->dow)) {
                $trc->dow = $request->dow;
            }
            if (!is_null($request->doi_trc)) {
                $trc->doi_trc = $request->doi_trc;
            }
            if (!is_null($request->mtow)) {
                $trc->mtow = $request->mtow;
            }

            if (!is_null($request->rtow)) {
                $trc->rtow = $request->rtow;
            }
            if (!is_null($request->taxi)) {
                $trc->taxi = $request->taxi;
            }
            if (!is_null($request->tof_fuel)) {
                $trc->tof_fuel = $request->tof_fuel;
            }
            if (!is_null($request->block)) {
                $trc->block = $request->block;
            }
            if (!is_null($request->altn)) {
                $trc->altn = $request->altn;
            }
            if (!is_null($request->take_off)) {
                $trc->take_off = $request->take_off;
            }
            if (!is_null($request->trip)) {
                $trc->trip = $request->trip;
            }
            if (!is_null($request->eet)) {
                $trc->eet = $request->eet;
            }
            if (!is_null($request->dest)) {
                $trc->dest = $request->dest;
            }
            if (!is_null($request->pos_2)) {
                $trc->pos_2 = $request->pos_2;
            }
            if (!is_null($request->lr)) {
                $trc->lr = $request->lr;
            }

            if (!is_null($request->content)) {
                $trc->content = $request->content;
            }
            if (!is_null($request->uld_id)) {
                $trc->uld_id = $request->uld_id;
            }
            if (!is_null($request->owner)) {
                $trc->owner = $request->owner;
            }
            if (!is_null($request->pcs)) {
                $trc->pcs = $request->pcs;
            }
            if (!is_null($request->wt)) {
                $trc->wt = $request->wt;
            }
            if (!is_null($request->vr)) {
                $trc->vr = $request->vr;
            }
            if (!is_null($request->noctoc)) {
                $trc->noctoc = $request->noctoc;
            }
            if (!is_null($request->details)) {
                $trc->details = $request->details;
            }

            $trc->flight_id = $request->flight_id;

            $trc->save();
        }

        $trcname                  =  isset($request->name) ?  ' ' . $request->name  : ' ';
        $mobile               =  isset($request->mobile) ?  ' ' . $request->mobile  : ' ';
        $remarks               =  isset($request->remarks) ?  ' ' . $request->remarks  : ' ';
        
        $gate_trc                  =  isset($request->gate_trc) ?  ' ' . $request->gate_trc  : ' ';
        $stand                  =  isset($request->stand) ?  ' ' . $request->stand  : ' ';
        $baggage_belt                  =  isset($request->baggage_belt) ?  ' ' . $request->baggage_belt  : ' ';
        $pos_trc                  =  isset($request->pos_trc) ?  ' ' . $request->pos_trc  : ' ';
        $crew               =  isset($request->crew) ?  ' ' . $request->crew  : ' ';
        $pantry =  isset($request->pantry) ?  ' ' . $request->pantry  : ' ';
        $uplifted     =  isset($request->uplifted) ?  ' ' . $request->uplifted  : ' ';
        $captain                  =  isset($request->captain) ?  ' ' . $request->captain  : ' ';
        $dow               =  isset($request->dow) ?  ' ' . $request->dow  : ' ';
        $doi_trc               =  isset($request->doi_trc) ?  ' ' . $request->doi_trc  : ' ';
        $mtow                  =  isset($request->mtow) ?  ' ' . $request->mtow  : ' ';
        $rtow               =  isset($request->rtow) ?  ' ' . $request->rtow  : ' ';
        $taxi               =  isset($request->taxi) ?  ' ' . $request->taxi  : ' ';
        $tof_fuel               =  isset($request->tof_fuel) ?  ' ' . $request->tof_fuel  : ' ';
        $block =  isset($request->block) ?  ' ' . $request->block  : ' ';
        $altn     =  isset($request->altn) ?  ' ' . $request->altn  : ' ';
        $take_off                  =  isset($request->take_off) ?  ' ' . $request->take_off  : ' ';
        $trip               =  isset($request->trip) ?  ' ' . $request->trip  : ' ';
        $eet               =  isset($request->eet) ?  ' ' . $request->eet  : ' ';
        $dest               =  isset($request->dest) ?  ' ' . $request->dest  : ' ';
        $pos_2               =  isset($request->pos_2) ?  ' ' . $request->pos_2  : ' ';
        $lr                  =  isset($request->lr) ?  ' ' . $request->lr  : ' ';
        $content               =  isset($request->content) ?  ' ' . $request->content  : ' ';
        $uld_id               =  isset($request->uld_id) ?  ' ' . $request->uld_id  : ' ';
        $owner =  isset($request->owner) ?  ' ' . $request->owner  : ' ';
        $pcs     =  isset($request->pcs) ?  ' ' . $request->pcs  : ' ';
        $wt                  =  isset($request->wt) ?  ' ' . $request->wt  : ' ';
        $vr               =  isset($request->vr) ?  ' ' . $request->vr  : ' ';
        $noctoc               =  isset($request->noctoc) ?  ' ' . $request->noctoc  : ' ';
        $details               =  isset($request->details) ?  ' ' . $request->details  : ' ';


        $name =  Auth::user()->name;
        $current_date = Carbon::now();

        $user_name = "<div class='name text-end'> $name </div>";

        $my_trcname = isset($request->name) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                NAME
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $trcname
                </div>
            </div>
        </div>" : '';

        $my_mobile = isset($request->mobile) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                MOBILE NO
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $mobile
                </div>
            </div>
        </div>" : '';

        $my_remarks = isset($request->remarks) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                REMARKS
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $remarks
                </div>
            </div>
        </div>" : '';

        $my_gate_trc = isset($request->gate_trc) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                Gate TRC
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $gate_trc
                </div>
            </div>
        </div>" : '';

        $my_stand_trc = isset($request->stand) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                Stand
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $stand
                </div>
            </div>
        </div>" : '';

        $my_baggage_belt_trc = isset($request->baggage_belt) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                Baggage Belt
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $baggage_belt
                </div>
            </div>
        </div>" : '';

        $my_pos_trc = isset($request->pos_trc) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                POS TRC
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $pos_trc
                </div>
            </div>
        </div>" : '';

        

        $my_crew = isset($request->crew) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                CREW
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $crew
                </div>
            </div>
        </div>" : '';

        $my_pantry = isset($request->pantry) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                PANTRY
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $pantry
                </div>
            </div>
        </div>" : '';

        $my_uplifted = isset($request->uplifted) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                UPLIFITED
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $uplifted
                </div>
            </div>
        </div>" : '';

                    $my_captain = isset($request->captain) ?  " <div class='row'>
                                <div class='col-4 '>
                                    <div class='lowerTabLabel fs-8 '>
                                    CAPTAIN
                                    </div>
                                </div>
                                <div class='col-8 '>
                                    <div class='lowerTabValue fs-8'>
                                    $captain
                                    </div>
                                </div>
                            </div>" : '';

                    $my_dow = isset($request->dow) ?  " <div class='row'>
                            <div class='col-4 '>
                                <div class='lowerTabLabel fs-8 '>
                                 DOW
                                </div>
                            </div>
                            <div class='col-8 '>
                                <div class='lowerTabValue fs-8'>
                                $dow
                                </div>
                            </div>
                        </div>" : '';

                    $my_doi_trc = isset($request->doi_trc) ?  " <div class='row'>
                            <div class='col-4 '>
                                <div class='lowerTabLabel fs-8 '>
                                DOI TRC
                                </div>
                            </div>
                            <div class='col-8 '>
                                <div class='lowerTabValue fs-8'>
                                $doi_trc
                                </div>
                            </div>
                        </div>" : '';
                    $my_mtow = isset($request->mtow) ?  " <div class='row'>
                        <div class='col-4 '>
                            <div class='lowerTabLabel fs-8 '>
                            MTOW
                            </div>
                        </div>
                        <div class='col-8 '>
                            <div class='lowerTabValue fs-8'>
                            $mtow
                            </div>
                        </div>
                    </div>" : '';

                    $my_rtow = isset($request->rtow) ?  " <div class='row'>
                                        <div class='col-4 '>
                                            <div class='lowerTabLabel fs-8 '>
                                 RTOW
                                            </div>
                                        </div>
                                        <div class='col-8 '>
                                            <div class='lowerTabValue fs-8'>
                                            $rtow
                                            </div>
                                        </div>
                        </div>" : '';

        $my_taxi = isset($request->taxi) ?  " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        TAXI
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $taxi
                        </div>
                    </div>
                </div>" : '';

        $my_tof_fuel = isset($request->tof_fuel) ?  " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        TOF
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $tof_fuel
                        </div>
                    </div>
                </div>" : '';

        $my_block = isset($request->block) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                BLOCK
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $block
                </div>
            </div>
        </div>" : '';

                    $my_altn = isset($request->altn) ?  " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        ALTN
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $altn
                        </div>
                    </div>
                </div>" : '';

                    $my_take_off = isset($request->take_off) ?  " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        TAKE OFF
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $take_off
                        </div>
                    </div>
                </div>" : '';

                    $my_trip = isset($request->trip) ?  " <div class='row'>
                <div class='col-4 '>
                    <div class='lowerTabLabel fs-8 '>
                    TRIP
                    </div>
                </div>
                <div class='col-8 '>
                    <div class='lowerTabValue fs-8'>
                    $trip
                    </div>
                </div>
            </div>" : '';

                    $my_eet = isset($request->eet) ?  " <div class='row'>
                <div class='col-4 '>
                    <div class='lowerTabLabel fs-8 '>
                    EET
                    </div>
                </div>
                <div class='col-8 '>
                    <div class='lowerTabValue fs-8'>
                    $eet
                    </div>
                </div>
            </div>" : '';
                    $my_dest = isset($request->dest) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                DEST
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $dest
                </div>
            </div>
            </div>" : '';

                    $my_pos_2 = isset($request->pos_2) ?  " <div class='row'>
                            <div class='col-4 '>
                                <div class='lowerTabLabel fs-8 '>
                                POS
                                </div>
                            </div>
                            <div class='col-8 '>
                                <div class='lowerTabValue fs-8'>
                                $pos_2
                                </div>
                            </div>
                        </div>" : '';

                    $my_lr = isset($request->lr) ?  " <div class='row'>
                    <div class='col-4 '>
                        <div class='lowerTabLabel fs-8 '>
                        LR
                        </div>
                    </div>
                    <div class='col-8 '>
                        <div class='lowerTabValue fs-8'>
                        $lr
                        </div>
                    </div>
                </div>" : '';

                    $my_content = isset($request->content) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                CONTENT
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $content
                </div>
            </div>
            </div>" : '';

                    $my_uld_id = isset($request->uld_id) ?  " <div class='row'>
            <div class='col-4 '>
            <div class='lowerTabLabel fs-8 '>
            ULD
            </div>
            </div>
            <div class='col-8 '>
            <div class='lowerTabValue fs-8'>
            $uld_id
            </div>
            </div>
            </div>" : '';

                    $my_owner = isset($request->owner) ?  " <div class='row'>
            <div class='col-4 '>
            <div class='lowerTabLabel fs-8 '>
            OWNER
            </div>
            </div>
            <div class='col-8 '>
            <div class='lowerTabValue fs-8'>
            $owner
            </div>
            </div>
            </div>" : '';

                    $my_pcs = isset($request->pcs) ?  " <div class='row'>
            <div class='col-4 '>
            <div class='lowerTabLabel fs-8 '>
            PCS
            </div>
            </div>
            <div class='col-8 '>
            <div class='lowerTabValue fs-8'>
            $pcs
            </div>
            </div>
            </div>" : '';

                    $my_wt = isset($request->wt) ?  " <div class='row'>
            <div class='col-4 '>
            <div class='lowerTabLabel fs-8 '>
            WT
            </div>
            </div>
            <div class='col-8 '>
            <div class='lowerTabValue fs-8'>
            $wt
            </div>
            </div>
            </div>" : '';
                    $my_vr = isset($request->vr) ?  " <div class='row'>
            <div class='col-4 '>
                <div class='lowerTabLabel fs-8 '>
                VR
                </div>
            </div>
            <div class='col-8 '>
                <div class='lowerTabValue fs-8'>
                $vr
                </div>
            </div>
            </div>" : '';

                    $my_noctoc = isset($request->noctoc) ?  " <div class='row'>
            <div class='col-4 '>
            <div class='lowerTabLabel fs-8 '>
            NOCTOC
            </div>
            </div>
            <div class='col-8 '>
            <div class='lowerTabValue fs-8'>
            $noctoc
            </div>
            </div>
            </div>" : '';

                    $my_details = isset($request->details) ?  " <div class='row'>
            <div class='col-4 '>
            <div class='lowerTabLabel fs-8 '>
            DETAILS
            </div>
            </div>
            <div class='col-8 '>
            <div class='lowerTabValue fs-8'>
            $details
            </div>
            </div>
            </div>" : '';

        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "
            <div class='text text-dark '>
                $user_name
                <div class='border border-secondary p-1 rounded mt-2'>
                $my_trcname
                $my_mobile
                $my_remarks
                $my_gate_trc
                $my_stand_trc
                $my_baggage_belt_trc
                $my_pos_trc
                $my_crew
                $my_pantry
                $my_uplifted
                $my_captain
                $my_dow
                $my_doi_trc
                $my_mtow
                $my_rtow
                $my_taxi
                $my_tof_fuel
                $my_block
                $my_altn
                $my_take_off
                $my_trip
                $my_eet
                $my_dest
                $my_pos_2
                $my_lr
                $my_content
                $my_uld_id
                $my_owner
                $my_pcs
                $my_wt
                $my_vr
                $my_noctoc
                $my_details
                </div>
                <div class='time text-end'>$current_date</div>
            </div>
        </div>"
        ];


        $chat = Chat::create($data);
        if (!empty($chat)) {
            $users = User::select('id')->get();
            foreach ($users as $key => $user) {
                // $is_seen    =   0;
                if (Auth::user()->id != $user->id) {
                    ChatRecipient::create([
                        'chat_id'       =>  $chat->id,
                        'recipient_id'  =>  $user->id,
                    ]);
                }
            }
        }
        return response()->json($flight_id);
    }

    public function get_flight_departure(Request $request)
    {


        $flight_id = $request->flight_id;

        $flightSchedules        = FlightSchedule::with(
                        'flight:id,flight_info,flight_day,std,pta,etd,atd,abn,sta,pta,eta,tdn,ata,pax_a_actual,pax_c_actual,pax_w_actual,pax_y_actual,pax_mvt_total,pax_mvt_inf,pax_inf_actual,pax_adults_actual,pax_m_actual,pax_f_actual,pax_ch_actual,cmp_total_wt,cmp_1_wt,cmp_2_wt,cmp_3_wt,cmp_4_wt,cmp_5_wt,baggage,baggage_pcs,cargo,cargo_pcs,mail,mail_pcs,fuel,capacity_f,capacity_w,capacity_y,capacity_c,crew,deadhead_crew,cargo_in_cabin,gate,pos,ckin_desk_no,ckin_secured,ckin_desk_used,secured_gate,ckin_opened,ckin_closed,bdg_gate_opened,bdg_gate_started,bdg_gate_completed,ckin_staff,gate_staff,spvr,spvr_remarks,flight_other,flight_ramp,flight_docs_check,flight_schedule_info,flight_booking_status,flight_special',
                                'airline:id,name,iata,icao,callsign',
                                'departureAirport:id,country_id,name,city,icao_code,iata_code',
                                'arrivalAirport',
                                'aircraft:id,name,aircraft_type_id',
                                'aircraft.aircraftType:id,icao,iata_name',
                                'departureAirport.country:id,name',
                                'arrivalAirport.country:id,name',
                                'flight.arr')
                                // ->whereNotNull('arrival_airport_id')
                                // ->whereNotNull('departure_airport_id')
                                ->where('flight_id',$flight_id)
                                ->first([
                                    'id', 'flight_id', 'aircraft_id', 'airline_id', 'flight_datetime', 'departure_airport_id',
                                    'arrival_airport_id'
                                ]);


        $flight_details = FlightCommModalResource::make($flightSchedules)->toArray($request);
        $flight_messages = Messages::where('flight_id', $flight_id)->orderBy('received_datetime', 'DESC')->get();

        $flight_messages = collect($flight_messages->toArray());

        $chat_flight = Chat::with('user')->where('flight_id',$flight_id)->orderBy('created_at')->get();

        return view('pages.apps.flight-comms.flight-comms-detail',compact('flight_details','flight_messages','chat_flight'));
    }

    public function all(Request $request ){
        $startDate = Carbon::today();
        $today =  $startDate->toFormattedDateString();
        $data=array();
        $endDate = $startDate->copy()->addHours(23)->addMinutes(59)->addSeconds(59);

        $flightSchedules    = Flight::with('airline:id,picture', 'departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
                            ->whereBetween('created_at', [$startDate, $endDate])
                            ->orderBy('id','DESC')->get();
                foreach($flightSchedules as $item){

                    $data[]=[
                        'flight_id'=>  $item->id,
                        'flight_info'=>  $item->flight_info ?? '',
                        'aircraft_aircraft_gate' =>  "|" .$item->aircraft->name . "|" . "({$item->aircraft->aircraftType?->icao})",
                        'airline_picture' =>  $item->airline->picture ?? '',
                        'departure_code' => $item->departureAirport->iata_code ?? '',
                        'arrival_code' => $item->arrivalAirport->iata_code ?? '',
                        'atd' => formatTimestamps($item->atd),
                        'std' => formatTimestamps($item->std),
                        'etd' => formatTimestamps($item->etd),
                        'ptd' => formatTimestamps($item->ptd),
                        'ata' => formatTimestamps($item->ata),
                        'sta' => formatTimestamps($item->sta),
                        'pta' => formatTimestamps($item->pta),
                        'eta' => formatTimestamps($item->eta),
                    ];
                }
                $total_count =  count($flightSchedules);
                $data;

        return view('pages.apps.flight-comms.flightcomm_flight_filter',compact('flightSchedules','today','data','total_count'));
    }


}
