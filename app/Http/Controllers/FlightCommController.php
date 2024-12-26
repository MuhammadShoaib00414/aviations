<?php

namespace App\Http\Controllers;

use App\Models\CKIN;
use App\Models\HRM\Employee;
use App\Models\ZoneSeating;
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
        $currentDate = Carbon::now();
        $today = $currentDate->format('l, d F Y');
        return view('pages.apps.flight-comms.flight-comms', compact('today'));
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

        $departure_flights = $departure_flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate) {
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

        $arrival_flights = $arrival_flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
        })->filter()->values();
        //ARRIVAL FLIGHTS

        //ALL FLIGHTS
        $all_flights = $flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
        })->filter()->values();
        //ARRIVAL FLIGHTS

        //CANCELLED FLIGHTS
        $cancelled_flights = $flights->filter(function ($schedule) {
            return ($schedule->status == "Cancelled");
        });

        $cancelled_flights = $cancelled_flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
        })->filter()->values();
        //CANCELLED FLIGHTS

        return response()->json([
            'departure_flights' => $departure_flights,
            'arrival_flights' => $arrival_flights,
            'all_flights' => $all_flights,
            'cancelled_flights' => $cancelled_flights,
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
        $chatIds = Chat::where('flight_id', $request->flight_id)->where('sender_id', '<>', auth()->user()->id)->pluck('id');
        if (!empty($chatIds)) {
            ChatRecipient::whereIn('chat_id', $chatIds)
                ->where('recipient_id', auth()->user()->id)
                ->where('is_seen', 0)
                ->update([
                    'is_seen' => 1,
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

    public function departure(Request $request)
    {
        $startDate = Carbon::today();
        $today = $startDate->toFormattedDateString();
        $data = array();
        $endDate = $startDate->copy()->addHours(23)->addMinutes(59)->addSeconds(59);
        // $endDate = $startDate->copy()->addHours(23)->addMinutes(59)->addSeconds(59);

        // $flightSchedules    = FlightSchedule::with('airline:id,picture','flight', 'departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
        //                     // ->whereBetween('created_at', [$startDate, $endDate])
        //                     ->orderBy('flight_id','DESC')->take(10)->get();

        $flightSchedules = Flight::
        with('departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('ata', NULL)
            ->get();

        foreach ($flightSchedules as $item) {

            $data[] = [
                'flight_id' => $item->id,
                'flight_info' => $item->flight_info ?? '',
                'aircraft_aircraft_gate' => "|" . $item->aircraft->name . "|" . "({$item->aircraft->aircraftType?->icao})",
                'airline_picture' => $item->airline->picture ?? '',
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
        $total_count = count($flightSchedules);

        return view('pages.apps.flight-comms.flightcomm_flight_filter', compact('flightSchedules', 'today', 'data', 'total_count'));
    }

    public function arrival(Request $request)
    {
        $startDate = Carbon::today();
        $today = $startDate->toFormattedDateString();
        $data = array();
        $endDate = $startDate->copy()->addHours(23)->addMinutes(59)->addSeconds(59);

        // $endDate = $startDate->copy()->addHours(23)->addMinutes(59)->addSeconds(59);

        // $flightSchedules    = FlightSchedule::with('airline:id,picture','flight', 'departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
        //                     // ->whereBetween('created_at', [$startDate, $endDate])
        //                     ->orderBy('flight_id','DESC')->take(10)->get();


        //flights which is arrival
        $flightSchedules = Flight::
        with('departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('arrival_airport_id')
            ->whereNotNull('ata')
            ->get();

        foreach ($flightSchedules as $item) {

            $data[] = [
                'flight_id' => $item->flight_id,
                'flight_info' => $item->flight_info ?? '',
                'aircraft_aircraft_gate' => "|" . $item->aircraft->name . "|" . "({$item->aircraft->aircraftType?->icao})",
                'airline_picture' => $item->airline->picture ?? '',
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
        $total_count = count($flightSchedules);
        $data;

        return view('pages.apps.flight-comms.flightcomm_flight_filter', compact('flightSchedules', 'today', 'data', 'total_count'));
    }

    public function get_flight(Request $request)
    {
        $flight_id = $request->flight_id;

        $flightSchedules = Flight::with(
            'airline:id,name,iata,icao,callsign',
            'departureAirport:id,country_id,name,city,icao_code,iata_code',
            'arrivalAirport',
            'aircraft:id,name,aircraft_type_id',
            'aircraft.aircraftType:id,icao,iata_name',
            'departureAirport.country:id,name',
            'arrivalAirport.country:id,name',
            'arr', 'trcs')
            ->where('id', $flight_id)
            ->first();


        $flight_details = FlightCommModalResource::make($flightSchedules)->toArray($request);
        $flight_messages = Messages::where('flight_id', $flight_id)->orderBy('received_datetime', 'DESC')->get();

        $flight_messages = collect($flight_messages->toArray());

        $chat_flight = Chat::with('user')->where('flight_id', $flight_id)->orderBy('created_at')->get();

        $aircraftTypes = AircraftType::select('id', 'name', 'iata_name', 'icao', 'airline_id')
            ->orderBy('name', 'asc')
            ->where('airline_id', $flight_details['airline_id'])
            ->get();

        $aircrafts = Aircraft::select('id', 'name', 'mvt_name')
            ->orderBy('name', 'asc')
            ->where('airline_id', $flight_details['airline_id'])
            ->get();
        $flight_numbers = FlightNumber::where('airline_id', $flight_details['airline_id'])->get();

        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();

        // Show Last save TRC Data
        $lastTrc = TRC::where('flight_id', $flight_id)->orderBy('id','desc')->first();

        // Show Last save Ckin Data
        $lastCkin = CKIN::where('flight_id', $flight_id)->orderBy('id', 'desc')->first();









        $handling_airport= "";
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

                $inbound_pairing_flight = \App\Models\Admin\FlightSequences::where('arrival_airport_id', $departure_airport_id)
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

        $staffs = Employee::with('user')->whereHas('user', function ($query) use($handling_airport) {
            $query->where('airport_id', $handling_airport);
        })->get();

        return view('pages.apps.flight-comms.flight-comms-detail',
            compact('flight_details', 'flight_messages', 'chat_flight',
                'aircraftTypes', 'aircrafts', 'flight_numbers', 'h_airports', 'inbound_pairing_flight',
                'outbound_pairing_flight','lastCkin','staffs','lastTrc'));
    }

    public function check_in_save(Request $request)
    {
        // return $request->all();

        $ckin_staff_ids     =   []; 
        $ckin_staff_names   =   []; 
        $ckin_staffs = $request->ckin_staff;
        if (!empty($ckin_staffs)) {
            $ckin_staffs = json_decode($ckin_staffs, true);
            foreach ($ckin_staffs as $key => $ckin_staff) {
                $ckin_staff_ids[]  =   $ckin_staff['id'];
                $ckin_staff_names[]  =   $ckin_staff['name'];
            }
        }

        $gate_staff_ids     =   []; 
        $gate_staff_names   =   []; 
        $gate_staffs = $request->gate_staff;
        if (!empty($gate_staffs)) {
            $gate_staffs = json_decode($gate_staffs, true);
            foreach ($gate_staffs as $key => $gate_staff) {
                $gate_staff_ids[]  =   $gate_staff['id'];
                $gate_staff_names[]  =   $gate_staff['name'];
            }
        }

        $spvr_ids     =   []; 
        $spvr_names   =   []; 
        $spvrs = $request->spvr;
        if (!empty($spvrs)) {
            $spvrs = json_decode($spvrs, true);
            foreach ($spvrs as $key => $spvr) {
                $spvr_ids[]  =   $spvr['id'];
                $spvr_names[]  =   $spvr['name'];
            }
        }

        $flight_id = $request->flight_id;

        $ckin_exist = CKIN::where('flight_id', $flight_id)->first();
        $zone_exist = ZoneSeating::where('flight_id', $flight_id)->first();

        $attributes = [
            'secured_at_ckin' => ($request->ckin_secured == 'on') ? 'yes':$ckin_exist->secured_at_ckin??null,
            'secured_at_gate' => ($request->secured_gate == 'on') ? 'yes':$ckin_exist->secured_at_gate??null,
            'desk_no' => $request->ckin_desk_no,
            'desk_used' => $request->ckin_desk_used,
            'ckin_opened' => $request->ckin_opened,
            'ckin_closed' => $request->ckin_closed,
            'gate_opened' => $request->bdg_gate_opened,
            'gate_closed' => $request->bdg_gate_closed,
            'bdg_started' => $request->bdg_gate_started,
            'bdg_completed' => $request->bdg_gate_completed,
            'ckin_staff'    => count($ckin_staff_ids) > 0?json_encode($ckin_staff_ids):null,
            'ckin_staff_names'    => count($ckin_staff_names) > 0?json_encode($ckin_staff_names):null,
            'gate_staff'    => count($gate_staff_ids) > 0?json_encode($gate_staff_ids):null,
            'gate_staff_names'    => count($gate_staff_names) > 0?json_encode($gate_staff_names):null,
            'spvr'          => count($spvr_ids) > 0?json_encode($spvr_ids):null,
            'spvr_names'          => count($spvr_names) > 0?json_encode($spvr_names):null,
            'spvr_remark' => $request->spvr_remarks,
        ];
        $ckin = CKIN::firstOrNew(['flight_id' => $flight_id]);
        foreach ($attributes as $key => $value) {
            if (!is_null($value)) {
                $ckin->$key = $value;
            }
        }
        $ckin->save();


        $flight = Flight::where('id', $flight_id)->first();
        $flight_details     = \App\Http\Resources\FlightWatchModalResource::make($flight)->toArray($request);


        //First Group Begin
            $group_first = "";

            $capacity_a = "";
            $capacity_c = "";
            $capacity_w = "";
            $capacity_y = "";
            $capacity_j = "";
            $capacity_s = "";
            $capacity_m = "";
            if (!is_null($request->cfg_capacity_a) && $request->cfg_capacity_a != '-') {
                $capacity_a = $request->cfg_capacity_a;
                $first = 'F';
                $capacity_a = $first . $capacity_a;
            }

            if (!is_null($request->cfg_capacity_j) && $request->cfg_capacity_j != '-') {
                $capacity_j = $request->cfg_capacity_j;
                $first = 'J';
                $capacity_j = $first . $capacity_j;
            }

            if (!is_null($request->cfg_capacity_s) && $request->cfg_capacity_s != '-') {
                $capacity_s = $request->cfg_capacity_s;
                $first = 'S';
                $capacity_s = $first . $capacity_s;
            }

            if (!is_null($request->cfg_capacity_c) && $request->cfg_capacity_c != '-') {
                $capacity_c = $request->cfg_capacity_c;
                $first = 'C';
                $capacity_c = $first . $capacity_c;
            }

            if (!is_null($request->cfg_capacity_w) && $request->cfg_capacity_w != '-') {
                $capacity_w = $request->cfg_capacity_w;
                $first = 'W';
                $capacity_w = $first . $capacity_w;
            }

            if (!is_null($request->cfg_capacity_y) && $request->cfg_capacity_y != '-') {
                $capacity_y = $request->cfg_capacity_y;
                $first = 'Y';
                $capacity_y = $first . $capacity_y;
            }

            if (!is_null($request->cfg_capacity_m) && $request->cfg_capacity_m != '-') {
                $capacity_m = $request->cfg_capacity_m;
                $first = 'M';
                $capacity_m = $first . $capacity_m;
            }

            if (!empty($capacity_a)) {
                $flight->capacity_f = $capacity_a;
            }

            if (!empty($capacity_c)) {
                $flight->capacity_c = $capacity_c;
            }

            if (!empty($capacity_w)) {
                $flight->capacity_w = $capacity_w;
            }

            if (!empty($capacity_y)) {
                $flight->capacity_y = $capacity_y;
            }

            if (!empty($capacity_j)) {
                $flight->capacity_j = $capacity_j;
            }

            if (!empty($capacity_s)) {
                $flight->capacity_s = $capacity_s;
            }

            if (!empty($capacity_m)) {
                $flight->capacity_m = $capacity_m;
            }

            if (!empty($capacity_a) || !empty($capacity_c) || !empty($capacity_w) || !empty($capacity_y) || !empty($capacity_j) || !empty($capacity_s) || !empty($capacity_m)) {

                $capacity_f     =   !empty($capacity_a)?$request->cfg_capacity_a:$flight_details['flight']['capacity_f'];
                $capacity_j     =   !empty($capacity_j)?$request->cfg_capacity_j:$flight_details['flight']['capacity_j']; 
                $capacity_c     =   !empty($capacity_c)?$request->cfg_capacity_c:$flight_details['flight']['capacity_c']; 
                $capacity_s     =   !empty($capacity_c)?$request->cfg_capacity_s:$flight_details['flight']['capacity_s']; 
                $capacity_w     =   !empty($capacity_w)?$request->cfg_capacity_w:$flight_details['flight']['capacity_w']; 
                $capacity_m     =   !empty($capacity_m)?$request->cfg_capacity_m:$flight_details['flight']['capacity_m']; 
                $capacity_y     =   !empty($capacity_y)?$request->cfg_capacity_y:$flight_details['flight']['capacity_y']; 

                $aircraftTypeIcao   =   "";
                $aircraftTypeIata   =   "";
                if ($flight_details['flight']['aircraft_type_id'] != null and $flight_details['flight']['aircraft_type_id'] != 0){
                    $aircraftTypeIcao = $flight_details['aircraftType']['icao'];
                    $aircraftTypeIata = $flight_details['aircraftType']['iata'];
                } else{
                    $aircraftTypeIcao = $flight_details['aircraft']['aircraftType']['icao'];
                    $aircraftTypeIata = $flight_details['aircraft']['aircraftType']['iata'];
                }

                $airlineIata = $flight_details['airline']['iata'];
                if ($flight_details['flight']['aircraft_type_id'] != null and $flight_details['flight']['aircraft_type_id'] != 0){
                    $airlineIata .= '-'.$flight_details['aircraftType']['iata'];
                } else {
                    $airlineIata .= '-'.$flight_details['aircraft']['aircraftType']['iata'];
                }
                
                $group_first .= '<table class="table chat-table">
                        <thead>
                        <tr>
                            <th colspan="1">A/C</th>
                            <th></th>
                            <th colspan="3" class="text-end">'.$flight_details['aircraft']['name'].'</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <th>TYPE</th>
                            <th colspan="1">'.$aircraftTypeIcao.'</th>
                            <th colspan="2">'.$aircraftTypeIata.'</th>
                            <th colspan="1">'.$airlineIata.'</th>
                        </tr>
                        <tr>
                            <td></td>';
                            if ($flight_details['flight']['capacity_f'] != null){
                                $group_first .= '<td>F</td>';
                            } else{
                                $group_first .= '<td></td>';
                            }

                            if ($flight_details['flight']['capacity_j'] != null){
                                $group_first .= '<td>J</td>';
                            } elseif($flight_details['flight']['capacity_c'] != null){
                                $group_first .= '<td>C</td>';
                            }else{
                                $group_first .= '<td></td>';
                            }

                            if ($flight_details['flight']['capacity_s'] != null){
                                $group_first .= '<td>S</td>';
                            } elseif($flight_details['flight']['capacity_w'] != null){
                                $group_first .= '<td>W</td>';
                            } else{
                                $group_first .= '<td></td>';
                            }

                            if ($flight_details['flight']['capacity_m'] != null){
                                $group_first .='<td>M</td>';
                            } elseif($flight_details['flight']['capacity_y'] != null){
                                $group_first .= '<td>Y</td>';
                            }elseif($flight_details['airline']['flag_mvt_ldm'] == 1){
                                $group_first .= '<td>Y</td>';
                            }else{
                                $group_first .= '<td></td>';
                            }

                        $group_first .= '</tr>
                        <tr>
                            <td>CFG</td>
                            <td>'.$capacity_f.'</td>';

                            if (!empty($capacity_j)) {
                                $group_first .= '<td>'.$capacity_j.'</td>';
                            } elseif (!empty($capacity_c)) {
                                $group_first .= '<td>'.$capacity_c.'</td>';
                            } else {
                                $group_first .= '<td></td>';
                            }

                            if (!empty($capacity_s)) {
                                $group_first .= '<td>'.$capacity_s.'</td>';
                            } elseif (!empty($capacity_w)) {
                                $group_first .= '<td>'.$capacity_w.'</td>';
                            } else {
                                $group_first .= '<td></td>';
                            }

                            if (!empty($capacity_m)) {
                                $group_first .= '<td>'.$capacity_m.'</td>';
                            } elseif (!empty($capacity_y)) {
                                $group_first .= '<td>'.$capacity_y.'</td>';
                            } else {
                                $group_first .= '<td></td>';
                            }

                        $group_first .= '</tr>
                        </tbody></table>';
                $group_first = preg_replace('/\s+/', ' ', $group_first);
                $group_first = trim($group_first);
            }
        //First Group End

        //Second group begin
            $second_group   =   ""; 
            if (!is_null($request->gate)) {
                $flight->gate = $request->gate;
            }

            if (!is_null($request->stand_ci)) {
                $flight->pos = $request->stand_ci;
            }

            if (!is_null($request->baggage_belt_ci)) {
                $flight->baggage = $request->baggage_belt_ci;
            }

            $gate               =   isset($request->gate)?$request->gate:'';
            $stand_ci           =   isset($request->stand_ci)?$request->stand_ci:'';
            $baggage_belt_ci    =   isset($request->baggage_belt_ci)?$request->baggage_belt_ci:'';
            if (!empty($gate) || !empty($stand_ci) || !empty($baggage_belt_ci)) {
                $gate   =   !empty($gate)?$gate:$flight->gate;
                $stand_ci   =   !empty($stand_ci)?$stand_ci:$flight->pos;
                $baggage_belt_ci   =   !empty($baggage_belt_ci)?$baggage_belt_ci:$flight->baggage;
                $second_group   .=  '<table class="table chat-table">
                        <thead>
                            <tr>
                                <th>Gate</th>
                                <th>Stand</th>
                                <th>Baggage Belt</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                          <td>'.$gate.'</td>
                          <td>'.$stand_ci.'</td>
                          <td>'.$baggage_belt_ci.'</td>
                        </tr>
                        </tbody>
                    </table>';

                $second_group = preg_replace('/\s+/', ' ', $second_group);
                $second_group = trim($second_group);
            }
        //Second group end

        //Third group begin
            $group_3 = "";
            $ckin_secured       =   isset($request->ckin_secured)?$request->ckin_secured:'';
            $secured_gate       =   isset($request->secured_gate)?$request->secured_gate:'';
            $ckin_desk_no       =   isset($request->ckin_desk_no)?$request->ckin_desk_no:'';
            $ckin_desk_used     =   isset($request->ckin_desk_used)?$request->ckin_desk_used:'';
            $ckin_opened        =   isset($request->ckin_opened) ?$request->ckin_opened : '';
            $ckin_closed        =   isset($request->ckin_closed) ?$request->ckin_closed : '';
            $bdg_gate_opened    =   isset($request->bdg_gate_opened)?$request->bdg_gate_opened : '';
            $bdg_gate_started   =   isset($request->bdg_gate_started)?$request->bdg_gate_started : '';
            $bdg_gate_completed =   isset($request->bdg_gate_completed)?$request->bdg_gate_completed : '';
            $bdg_gate_closed    =   isset($request->bdg_gate_closed)?$request->bdg_gate_closed : '';

            if (
                !empty($ckin_secured)|| 
                !empty($secured_gate) || 
                !empty($ckin_desk_no) || 
                !empty($ckin_desk_used) || 
                !empty($ckin_opened) || 
                !empty($ckin_closed) || 
                !empty($bdg_gate_opened) || 
                !empty($bdg_gate_started) || 
                !empty($bdg_gate_completed) || 
                !empty($bdg_gate_closed)) 
            {
                $ckin_secured      =   !empty($ckin_secured) && ($ckin_secured == 'on')?'yes':$ckin_exist->secured_at_ckin??null;
                $secured_gate      =   !empty($secured_gate) && ($secured_gate == 'on')?'yes':$ckin_exist->secured_at_gate??null;
                $ckin_desk_no      =   !empty($ckin_desk_no)?$ckin_desk_no:$ckin_exist->desk_no??null;
                $ckin_desk_used      =   !empty($ckin_desk_used)?$ckin_desk_used:$ckin_exist->desk_used??null;
                $ckin_opened      =   !empty($ckin_opened)?$ckin_opened:$ckin_exist->ckin_opened??null;
                $ckin_closed      =   !empty($ckin_closed)?$ckin_closed:$ckin_exist->ckin_closed??null;
                $bdg_gate_opened      =   !empty($bdg_gate_opened)?$bdg_gate_opened:$ckin_exist->gate_opened??null;
                $bdg_gate_started      =   !empty($bdg_gate_started)?$bdg_gate_started:$ckin_exist->bdg_started??null;
                $bdg_gate_completed      =   !empty($bdg_gate_completed)?$bdg_gate_completed:$ckin_exist->bdg_completed??null;
                $bdg_gate_closed      =   !empty($bdg_gate_closed)?$bdg_gate_closed:$ckin_exist->gate_closed??null;
                
                $group_3   .=  '<table class="table chat-table">
                        <tbody>
                            <tr>
                                <td><strong>ALL MATERIAL SECURED AT CKIN:</strong> '.$ckin_secured.'</td>
                                <td><strong>CKIN DESKS NO:</strong> '.$ckin_desk_no.'</td>
                                <td><strong>CKIN OPENED:</strong> '.$ckin_opened.'</td>
                                <td><strong>CKIN CLOSED:</strong> '.$ckin_closed.'</td>
                                <td><strong>BDG GATE OPENED:</strong> '.$bdg_gate_opened.'</td>
                            </tr>
                            <tr>
                                <td><strong>ALL MATERIAL SECURED AT GATE:</strong> '.$secured_gate.'</td>
                                <td><strong>NO OF CKIN DESKS USED:</strong> '.$ckin_desk_used.'</td>
                                <td><strong>BDG STARTED:</strong> '.$bdg_gate_started.'</td>
                                <td><strong>BDG COMPLETED:</strong> '.$bdg_gate_completed.'</td>
                                <td><strong>BDG GATE CLOSED:</strong> '.$bdg_gate_closed.'</td>
                            </tr>
                        </tbody>
                    </table>';

                $group_3 = preg_replace('/\s+/', ' ', $group_3);
                $group_3 = trim($group_3);
            }
        //Third group end

        //Group 4 begin
            $group_4 = "";
            if (count($ckin_staff_names) > 0 || count($gate_staff_names) || count($spvr_names) || !empty($request->spvr_remarks)) {
                
                $ckin_staff_names   =   count($ckin_staff_names) > 0? $ckin_staff_names:$ckin_exist->ckin_staff_names??'';
                $ckin_staff_names_str = "";
                if (!empty($ckin_staff_names)) {
                    if (gettype($ckin_staff_names) === 'string') {
                        $ckin_staff_names = json_decode($ckin_staff_names);
                    }
                    foreach ($ckin_staff_names as $key => $ckin_staff_name) {
                        $ckin_staff_names_str .= $ckin_staff_name.', ';
                    }
                }

                $gate_staff_names   =   count($gate_staff_names) > 0? $gate_staff_names:$ckin_exist->gate_staff_names??'';
                $gate_staff_names_str = "";
                if (!empty($gate_staff_names)) {
                    if (gettype($gate_staff_names) === 'string') {
                        $gate_staff_names = json_decode($gate_staff_names);
                    }
                    foreach ($gate_staff_names as $key => $gate_staff_name) {
                        $gate_staff_names_str .= $gate_staff_name.', ';
                    }
                }

                $spvr_names   =   count($spvr_names) > 0? $spvr_names:$ckin_exist->spvr_names??'';
                $spvr_names_str = "";
                if (!empty($spvr_names)) {
                    if (gettype($spvr_names) === 'string') {
                        $spvr_names = json_decode($spvr_names);
                    }
                    foreach ($spvr_names as $key => $spvr_name) {
                        $spvr_names_str .= $spvr_name.', ';
                    }
                }

                $spvr_remarks   =   !empty($spvr_remarks)?$spvr_remarks:$ckin_exist->spvr_remark??'';

                $group_4    .=  '<table class="table chat-table"><tbody>';
                    
                if(!empty($ckin_staff_names_str)){
                    $group_4 .= '<tr>
                            <th>CKIN Staff:</th>
                            <td>'.$ckin_staff_names_str.'</td>
                        </tr>';
                }

                if(!empty($gate_staff_names_str)){
                    $group_4 .= '<tr>
                            <th>Gate Staff:</th>
                            <td>'.$gate_staff_names_str.'</td>
                        </tr>';
                }

                if(!empty($spvr_names_str)){
                    $group_4 .= '<tr>
                            <th>SPVR Staff:</th>
                            <td>'.$spvr_names_str.'</td>
                        </tr>';
                }

                if(!empty($spvr_remarks)){
                    $group_4 .= '<tr>
                            <th>SPVR Remarks:</th>
                            <td>'.$spvr_remarks.'</td>
                        </tr>';
                }

                $group_4    .= '</tbody></table>';

                $group_4 = preg_replace('/\s+/', ' ', $group_4);
                $group_4 = trim($group_4);
            }
        //Group 4 end

        //Group 5 begin
            $group_5    =   "";

            $pax_a_booked = $request->pax_a_booked ?? null;
            $pax_c_booked = $request->pax_c_booked ?? null;
            $pax_w_booked = $request->pax_w_booked ?? null;
            $pax_y_booked = $request->pax_y_booked ?? null;
            $pax_inf_booked = $request->pax_inf_booked ?? null;

            if (!is_null($pax_a_booked) && $pax_a_booked != '-') {
                $flight->pax_a_booked = $request->pax_a_booked;
            }
            if (!is_null($pax_c_booked) && $pax_c_booked != '-') {
                $flight->pax_c_booked = $request->pax_c_booked;
            }
            if (!is_null($pax_w_booked) && $pax_w_booked != '-') {
                $flight->pax_w_booked = $request->pax_w_booked;
            }
            if (!is_null($pax_y_booked) && $pax_y_booked != '-') {
                $flight->pax_y_booked = $request->pax_y_booked;
            }
            if (!is_null($pax_inf_booked) && $pax_inf_booked != '-') {
                $flight->pax_inf_booked = $request->pax_inf_booked;
            }

            if (!is_null($pax_a_booked) || !is_null($pax_c_booked) || !is_null($pax_w_booked) || !is_null($pax_y_booked) || !is_null($pax_inf_booked)) {
                $pax_a_booked   =   !empty($pax_a_booked)?$pax_a_booked:$flight->pax_a_booked??'';
                $pax_c_booked   =   !empty($pax_c_booked)?$pax_c_booked:$flight->pax_c_booked??'';
                $pax_w_booked   =   !empty($pax_w_booked)?$pax_w_booked:$flight->pax_w_booked??'';
                $pax_y_booked   =   !empty($pax_y_booked)?$pax_y_booked:$flight->pax_y_booked??'';
                $pax_inf_booked   =   !empty($pax_inf_booked)?$pax_inf_booked:$flight->pax_inf_booked??'';

                $group_5    .=  '<table class="table chat-table">
                    <thead>
                        <tr>
                            <th colspan="7">Booked Pax</th>
                        </tr>
                    </thead><tbody><tr>';
                    
                    $group_5 .= '<th></th>';

                    if ($flight_details['flight']['capacity_f'] != null){
                        $group_5 .= '<th>F</th>';
                    } else {
                        $group_5 .= '<th></th>';
                    }

                    if ($flight_details['flight']['capacity_j'] != null){
                        $group_5 .= '<th>J</th>';
                    } elseif($flight_details['flight']['capacity_c'] != null){
                        $group_5 .= '<th>C</th>';
                    } else {
                        $group_5 .= '<th></th>';
                    }

                    if ($flight_details['flight']['capacity_s'] != null){
                        $group_5 .= '<th>S</th>';
                    } elseif($flight_details['flight']['capacity_w'] != null){
                        $group_5 .= '<th>W</th>';
                    } else {
                        $group_5 .= '<th></th>';
                    }

                    if($flight_details['flight']['capacity_m'] != null){
                        $group_5 .= '<th>M</th>';
                    } elseif($flight_details['flight']['capacity_y'] != null){
                        $group_5 .= '<th>Y</th>';
                    } elseif($flight_details['airline']['flag_mvt_ldm'] == 1){
                        $group_5 .= '<th>Y</th>';
                    } else {
                        $group_5 .= '<th></th>';
                    }
                    
                    $group_5 .= '<th>Total</th>';
                    $group_5 .= '<th>INF</th></tr>';


                    $group_5 .= '<tr>';

                        $group_5 .= '<td>'.$flight_details['departure_airport']['iata_code'] .'-'. $flight_details['arrival_airport']['iata_code'].'</td>';
                        $group_5 .= '<td>'.$pax_a_booked.'</td>';
                        $group_5 .= '<td>'.$pax_c_booked.'</td>';
                        $group_5 .= '<td>'.$pax_w_booked.'</td>';
                        $group_5 .= '<td>'.$pax_y_booked.'</td>';
                        $group_5 .= '<td>'.($pax_a_booked+$pax_c_booked+$pax_w_booked+$pax_y_booked).'</td>';
                        $group_5 .= '<td>'.$pax_inf_booked.'</td>';
                
                    $group_5 .= '</tr>';
                
                $group_5    .= '</tbody></table>';

                $group_5 = preg_replace('/\s+/', ' ', $group_5);
                $group_5 = trim($group_5);
            }
        //Group 5 end    

        //Group 6 begin
            $group_6    =   "";

            $pax_a_actual = $request->pax_a_actual ?? null;
            $pax_c_actual = $request->pax_c_actual ?? null;
            $pax_w_actual = $request->pax_w_actual ?? null;
            $pax_y_actual = $request->pax_y_actual ?? null;
            $pax_inf_actual = $request->pax_inf_actual ?? null;
            $pax_jmp_actual = $request->pax_jmp_actual??null;

            if (!is_null($pax_a_actual) && $pax_a_actual != '-') {
                $flight->pax_a_actual = $request->pax_a_actual;
            }
            if (!is_null($pax_c_actual) && $pax_c_actual != '-') {
                $flight->pax_c_actual = $request->pax_c_actual;
            }
            if (!is_null($pax_w_actual) && $pax_w_actual != '-') {
                $flight->pax_w_actual = $request->pax_w_actual;
            }
            if (!is_null($pax_y_actual) && $pax_y_actual != '-') {
                $flight->pax_y_actual = $request->pax_y_actual;
            }
            if (!is_null($pax_inf_actual) && $pax_inf_actual != '-') {
                $flight->pax_inf_actual = $request->pax_inf_actual;
            }
            if (!is_null($pax_jmp_actual) && $pax_jmp_actual != '-') {
                $flight->pax_jmp_actual = $request->pax_jmp_actual;
            }

            if (!is_null($pax_a_actual) || !is_null($pax_c_actual) || !is_null($pax_w_actual) || !is_null($pax_y_actual) || !is_null($pax_inf_actual) || !is_null($pax_jmp_actual)) {
                $pax_a_actual   =   !empty($pax_a_actual)?$pax_a_actual:$flight->pax_a_actual??'';
                $pax_c_actual   =   !empty($pax_c_actual)?$pax_c_actual:$flight->pax_c_actual??'';
                $pax_w_actual   =   !empty($pax_w_actual)?$pax_w_actual:$flight->pax_w_actual??'';
                $pax_y_actual   =   !empty($pax_y_actual)?$pax_y_actual:$flight->pax_y_actual??'';
                $pax_inf_actual   =   !empty($pax_inf_actual)?$pax_inf_actual:$flight->pax_inf_actual??'';
                $pax_jmp_actual   =   !empty($pax_jmp_actual)?$pax_jmp_actual:$flight->pax_jmp_actual??'';

                $group_6    .=  '<table class="table chat-table">
                    <thead>
                        <tr>
                            <th colspan="8">Actual Pax</th>
                        </tr>
                    </thead><tbody><tr>';
                    
                    $group_6 .= '<th></th>';

                    if ($flight_details['flight']['capacity_f'] != null){
                        $group_6 .= '<th>F</th>';
                    } else {
                        $group_6 .= '<th></th>';
                    }

                    if ($flight_details['flight']['capacity_j'] != null){
                        $group_6 .= '<th>J</th>';
                    } elseif($flight_details['flight']['capacity_c'] != null){
                        $group_6 .= '<th>C</th>';
                    } else {
                        $group_6 .= '<th></th>';
                    }

                    if ($flight_details['flight']['capacity_s'] != null){
                        $group_6 .= '<th>S</th>';
                    } elseif($flight_details['flight']['capacity_w'] != null){
                        $group_6 .= '<th>W</th>';
                    } else {
                        $group_6 .= '<th></th>';
                    }

                    if($flight_details['flight']['capacity_m'] != null){
                        $group_6 .= '<th>M</th>';
                    } elseif($flight_details['flight']['capacity_y'] != null){
                        $group_6 .= '<th>Y</th>';
                    } elseif($flight_details['airline']['flag_mvt_ldm'] == 1){
                        $group_6 .= '<th>Y</th>';
                    } else {
                        $group_6 .= '<th></th>';
                    }
                    
                    $group_6 .= '<th>Total</th>';
                    $group_6 .= '<th>INF</th>';
                    $group_6 .= '<th>JMP</th></tr>';


                    $group_6 .= '<tr>';

                        $group_6 .= '<td>'.$flight_details['departure_airport']['iata_code'] .'-'. $flight_details['arrival_airport']['iata_code'].'</td>';
                        $group_6 .= '<td>'.$pax_a_actual.'</td>';
                        $group_6 .= '<td>'.$pax_c_actual.'</td>';
                        $group_6 .= '<td>'.$pax_w_actual.'</td>';
                        $group_6 .= '<td>'.$pax_y_actual.'</td>';
                        $group_6 .= '<td>'.($pax_a_actual+$pax_c_actual+$pax_w_actual+$pax_y_actual).'</td>';
                        $group_6 .= '<td>'.$pax_inf_actual.'</td>';
                        $group_6 .= '<td>'.$pax_jmp_actual.'</td>';
                
                    $group_6 .= '</tr>';
                
                $group_6    .= '</tbody></table>';

                $group_6 = preg_replace('/\s+/', ' ', $group_6);
                $group_6 = trim($group_6);
            }
           
        //Group 6 end 

        //Group 7 begin
            $group_7 = "";

            $flight_special          =   isset($request->flight_special)?$request->flight_special:"";
            $flight_booking_status   =   isset($request->flight_booking_status)?$request->flight_booking_status:"";
            $flight_schedule_info    =   isset($request->flight_schedule_info)?$request->flight_schedule_info:"";
            $flight_docs_check       =   isset($request->flight_docs_check)?$request->flight_docs_check:"";
            $flight_ramp             =   isset($request->flight_ramp)?$request->flight_ramp:"";
            $flight_other            =   isset($request->flight_other)?$request->flight_other:"";
            
            if (!empty($flight_special)) {
                $flight->flight_special = $flight_special;
            }

            if (!empty($flight_booking_status)) {
                $flight->flight_booking_status = $flight_booking_status;
            }
            
            if (!empty($flight_schedule_info)) {
                $flight->flight_schedule_info = $flight_schedule_info;
            }

            if (!empty($flight_docs_check)) {
                $flight->flight_docs_check = $flight_docs_check;
            }

            if (!empty($flight_ramp)) {
                $flight->flight_ramp = $flight_ramp;
            }

            if (!empty($flight_other)) {
                $flight->flight_other = $flight_other;
            }
            

            if (!empty($flight_special) || !empty($flight_schedule_info) || !empty($flight_booking_status) ||
            !empty($flight_docs_check) || !empty($flight_ramp) || !empty($flight_other)) {

                $flight_special           =  isset($request->flight_special)?$request->flight_special:$flight->flight_special;
                $flight_booking_status    =  isset($request->flight_booking_status)?$request->flight_booking_status:$flight->flight_booking_status;
                $flight_schedule_info     =  isset($request->flight_schedule_info)?$request->flight_schedule_info:$flight->flight_schedule_info;
                $flight_docs_check        =  isset($request->flight_docs_check)?$request->flight_docs_check:$flight->flight_docs_check;
                $flight_ramp              =  isset($request->flight_ramp)?$request->flight_ramp:$flight->flight_ramp;
                $flight_other             =   isset($request->flight_other)?$request->flight_other:$flight->flight_other;
                
                $group_7    .=  '<table class="table chat-table"><tbody>';
                    
                if(!empty($flight_special)){
                    $group_7 .= '<tr>
                            <th>SPECIALS:</th>
                            <td>'.$flight_special.'</td>
                        </tr>';
                }

                if(!empty($flight_booking_status)){
                    $group_7 .= '<tr>
                            <th>BOOKING STATUS:</th>
                            <td>'.$flight_booking_status.'</td>
                        </tr>';
                }

                if(!empty($flight_schedule_info)){
                    $group_7 .= '<tr>
                            <th>SCHEDULE INFO:</th>
                            <td>'.$flight_schedule_info.'</td>
                        </tr>';
                }

                if(!empty($flight_docs_check)){
                    $group_7 .= '<tr>
                            <th>DOCS CHECK:</th>
                            <td>'.$flight_docs_check.'</td>
                        </tr>';
                }

                if(!empty($flight_ramp)){
                    $group_7 .= '<tr>
                            <th>RAMP (SPECIAL):</th>
                            <td>'.$flight_ramp.'</td>
                        </tr>';
                }

                if(!empty($flight_other)){
                    $group_7 .= '<tr>
                            <th>OTHERS:</th>
                            <td>'.$flight_other.'</td>
                        </tr>';
                }

                $group_7    .= '</tbody></table>';

                $group_7 = preg_replace('/\s+/', ' ', $group_7);
                $group_7 = trim($group_7);

            }
        //Group 7 end

        //Group 8 begin
            $group_8    =   "";
            $pax_adults_actual      =   $request->pax_adults_actual ?? null;
            $pax_m_actual           =   $request->pax_m_actual ?? null;
            $pax_f_actual           =   $request->pax_f_actual??null;
            $pax_ch_actual          =   $request->pax_ch_actual??null;
            $pax_inf_actual_pax     =   $request->pax_inf_actual_pax??null;

            if (!is_null($pax_adults_actual) && $pax_adults_actual != '-') {
                $flight->pax_adults_actual = $pax_adults_actual;
            }
            if (!is_null($pax_m_actual) && $pax_m_actual != '-') {
                $flight->pax_m_actual = $pax_m_actual;
            }
            if (!is_null($pax_f_actual) && $pax_f_actual != '-') {
                $flight->pax_f_actual = $pax_f_actual;
            }
            if (!is_null($pax_ch_actual) && $pax_ch_actual != '-') {
                $flight->pax_ch_actual = $pax_ch_actual;
            }
            if (!is_null($pax_inf_actual_pax) && $pax_inf_actual_pax != '-') {
                $flight->pax_inf_actual = $pax_inf_actual_pax;
            }

            if (!is_null($pax_adults_actual) || !is_null($pax_m_actual) || !is_null($pax_f_actual) ||
            !is_null($pax_ch_actual) || !is_null($pax_inf_actual_pax)) {

                $pax_adults_actual     =  isset($request->pax_adults_actual)?$request->pax_adults_actual:$flight->pax_adults_actual;
                $pax_m_actual          =  isset($request->pax_m_actual)?$request->pax_m_actual:$flight->pax_m_actual;
                $pax_f_actual          =  isset($request->pax_f_actual)?$request->pax_f_actual:$flight->pax_f_actual;
                $pax_ch_actual         =  isset($request->pax_ch_actual)?$request->pax_ch_actual:$flight->pax_ch_actual;
                $pax_inf_actual_pax    =  isset($request->pax_inf_actual_pax)?$request->pax_inf_actual_pax:$flight->pax_inf_actual;

                $group_8    .=  '<table class="table chat-table">
                    <thead>
                        <tr>
                            <th colspan="8">Pax Type</th>
                        </tr>
                    </thead><tbody>';
                    
                    $group_8 .= '<tr>';

                        $group_8 .= '<th></th>';
                        $group_8 .= '<th>A</th>';
                        $group_8 .= '<th>M</th>';
                        $group_8 .= '<th>F</th>';
                        $group_8 .= '<th>C</th>';
                        $group_8 .= '<th>Total</th>';
                        $group_8 .= '<th>INF</th>';
                        $group_8 .= '<th>JMP</th>';

                    $group_8 .= '</tr>';


                    $group_8 .= '<tr>';

                        $group_8 .= '<td>'.$flight_details['departure_airport']['iata_code'] .'-'. $flight_details['arrival_airport']['iata_code'].'</td>';
                        $group_8 .= '<td>'.$pax_adults_actual.'</td>';
                        $group_8 .= '<td>'.$pax_m_actual.'</td>';
                        $group_8 .= '<td>'.$pax_f_actual.'</td>';
                        $group_8 .= '<td>'.$pax_ch_actual.'</td>';
                        $group_8 .= '<td>'.($pax_adults_actual+$pax_m_actual+$pax_f_actual+$pax_ch_actual).'</td>';
                        $group_8 .= '<td>'.$pax_inf_actual_pax.'</td>';
                        $group_8 .= '<td></td>';
                
                    $group_8 .= '</tr>';
                
                $group_8    .= '</tbody></table>';

                $group_8 = preg_replace('/\s+/', ' ', $group_8);
                $group_8 = trim($group_8);
            }
        //Group 8 end

        //Group 9 begin
            // Save Zone Seating Data
            $seatAreas = [
                'oa' => $request->oa ?$request->oa:$zone_exist->oa??null,
                'ob' => $request->ob ?$request->ob:$zone_exist->ob??null,
                'oc' => $request->oc ?$request->oc:$zone_exist->oc??null,
                'od' => $request->od ?$request->od:$zone_exist->od??null,
                'oe' => $request->oe ?$request->oe:$zone_exist->oe??null,
            ];
            $zoneSeatingData = [
                'flight_id' => $flight_id,
            ];
            foreach ($seatAreas as $key => $value) {
                if (!is_null($value) && $value != '-') {
                    $zoneSeatingData[$key] = $value;
                }
            }

            ZoneSeating::updateOrCreate(
                ['flight_id' => $flight_id], // Search by flight_id
                $zoneSeatingData             // Data to save or update
            );

            $group_9    =   "";

            $oa   =   $request->oa??null;
            $ob   =   $request->ob??null;
            $oc   =   $request->oc??null;
            $od   =   $request->od??null;
            $oe   =   $request->oe??null;

            if (!empty($oa) || !empty($ob) || !empty($oc) || !empty($od) || !empty($oe)) {
                $oa     =  isset($request->oa)?$request->oa:$zone_exist->oa;
                $ob     =  isset($request->ob)?$request->ob:$zone_exist->ob;
                $oc     =  isset($request->oc)?$request->oc:$zone_exist->oc;
                $od     =  isset($request->od)?$request->od:$zone_exist->od;
                $oe     =  isset($request->oe)?$request->oe:$zone_exist->oe;

                $group_9    .=  '<table class="table chat-table">
                    <thead>
                        <tr>
                            <th colspan="7">Zone Seating</th>
                        </tr>
                    </thead><tbody>';
                    
                    $group_9 .= '<tr>';

                        $group_9 .= '<th></th>';
                        $group_9 .= '<th>OA</th>';
                        $group_9 .= '<th>OB</th>';
                        $group_9 .= '<th>OC</th>';
                        $group_9 .= '<th>OD</th>';
                        $group_9 .= '<th>OE</th>';
                        $group_9 .= '<th>Total</th>';

                    $group_9 .= '</tr>';


                    $group_9 .= '<tr>';

                        $group_9 .= '<td>'.$flight_details['departure_airport']['iata_code'] .'-'. $flight_details['arrival_airport']['iata_code'].'</td>';
                        $group_9 .= '<td>'.$oa.'</td>';
                        $group_9 .= '<td>'.$ob.'</td>';
                        $group_9 .= '<td>'.$oc.'</td>';
                        $group_9 .= '<td>'.$od.'</td>';
                        $group_9 .= '<td>'.$oe.'</td>';
                        $group_9 .= '<td>'.($oa+$ob+$oc+$od+$oe).'</td>';
                
                    $group_9 .= '</tr>';
                
                $group_9    .= '</tbody></table>';

                $group_9 = preg_replace('/\s+/', ' ', $group_9);
                $group_9 = trim($group_9);
            }
        //Group 9 end

        //Group 10 begin
            $group_10 = "";

            $group_8 = "";
            $cargo          =   isset($request->cargo)?$request->cargo:"";
            $cargo_pcs      =   isset($request->cargo_pcs)?$request->cargo_pcs:"";
            $baggage        =   isset($request->baggage)?$request->baggage:"";
            $baggage_pcs    =   isset($request->baggage_pcs)?$request->baggage_pcs:"";
            $mail           =   isset($request->mail)?$request->mail:"";
            $mail_pcs       =   isset($request->mail_pcs)?$request->mail_pcs:"";
            $eic            =   isset($request->eic)?$request->eic:"";
            $eic_pcs        =   isset($request->eic_pcs) ? $request->eic_pcs : "";
            $transit        =   isset($request->transit)?$request->transit:"";
            $transit_pcs    =   isset($request->transit_pcs)?$request->transit_pcs:"";

            if (!empty($cargo) || !empty($cargo_pcs) || !empty($baggage) ||
            !empty($baggage_pcs) || !empty($mail) || !empty($mail_pcs) || !empty($eic)
            || !empty($eic_pcs) || !empty($transit) || !empty($transit_pcs)) {

                $cargo_pcs       =  isset($request->cargo_pcs)?$request->cargo_pcs:$flight->cargo_pcs??null;
                $flight->cargo_pcs  =   $cargo_pcs;
                
                $cargo           =  isset($request->cargo)?$request->cargo:$flight->cargo??null;
                $flight->cargo  =   $cargo;  

                $baggage_pcs     =  isset($request->baggage_pcs)?$request->baggage_pcs:$flight->baggage_pcs??null;
                $flight->baggage_pcs  =   $baggage_pcs;

                $baggage         =  isset($request->baggage)?$request->baggage:$flight->baggage??null;
                $flight->baggage  =   $baggage;
                
                $mail_pcs        =  isset($request->mail_pcs)?$request->mail_pcs:$flight->mail_pcs??null;
                $flight->mail_pcs  =   $mail_pcs;
                
                $mail            =  isset($request->mail)?$request->mail:$flight->mail??null;
                $flight->mail  =   $mail;
                
                $eic_pcs         =  isset($request->eic_pcs)?$request->eic_pcs:$flight->eic_pcs??null;
                $flight->eic_pcs  =   $eic_pcs;
                
                $eic             =  isset($request->eic)?$request->eic:$flight->eic??null;
                $flight->eic  =   $eic;

                $transit_pcs     =  isset($request->transit_pcs)?$request->transit_pcs:$flight->transit_pcs??null;
                $flight->transit_pcs  =   $transit_pcs;
                
                $transit         =  isset($request->transit)?$request->transit:$flight->transit??null;
                $flight->transit  =   $transit;

                $group_10    .=  '<table class="table chat-table">
                    <thead>
                        <tr>
                            <th>Payload</th>
                            <th colspan="2" class="text-center">CARGO</th>
                            <th colspan="2" class="text-center">BAG</th>
                            <th colspan="2" class="text-center">MAIL</th>
                            <th colspan="2" class="text-center">EIC</th>
                            <th colspan="2" class="text-center">TRANSIT</th>
                            <th>TOTAL</th>
                        </tr>
                    </thead><tbody>';
                    
                    $group_10 .= '<tr>';

                        $group_10 .= '<th></th>';
                        $group_10 .= '<th>PCS</th>';
                        $group_10 .= '<th>WT</th>';
                        $group_10 .= '<th>PCS</th>';
                        $group_10 .= '<th>WT</th>';
                        $group_10 .= '<th>PCS</th>';
                        $group_10 .= '<th>WT</th>';
                        $group_10 .= '<th>PCS</th>';
                        $group_10 .= '<th>WT</th>';
                        $group_10 .= '<th>PCS</th>';
                        $group_10 .= '<th>WT</th>';
                        $group_10 .= '<th>Total</th>';

                    $group_10 .= '</tr>';


                    $group_10 .= '<tr>';

                        $group_10 .= '<td>'.$flight_details['departure_airport']['iata_code'] .'-'. $flight_details['arrival_airport']['iata_code'].'</td>';
                        $group_10 .= '<td>'.$cargo_pcs.'</td>';
                        $group_10 .= '<td>'.$cargo.'</td>';
                        $group_10 .= '<td>'.$baggage_pcs.'</td>';
                        $group_10 .= '<td>'.$baggage.'</td>';
                        $group_10 .= '<td>'.$mail_pcs.'</td>';
                        $group_10 .= '<td>'.$mail.'</td>';
                        $group_10 .= '<td>'.$eic_pcs.'</td>';
                        $group_10 .= '<td>'.$eic.'</td>';
                        $group_10 .= '<td>'.$transit_pcs.'</td>';
                        $group_10 .= '<td>'.$transit.'</td>';
                        $group_10 .= '<td>'.($cargo_pcs+$cargo+$baggage_pcs+$baggage+$mail_pcs+$mail+$eic_pcs+$eic+$transit_pcs+$transit).'</td>';
                
                    $group_10 .= '</tr>';
                
                $group_10    .= '</tbody></table>';

                $group_10 = preg_replace('/\s+/', ' ', $group_10);
                $group_10 = trim($group_10);

            }
        //Group 10 end
        $flight->save();

        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "<div class='border border-secondary p-1 rounded mt-2'>
                    $group_first
                    $second_group
                    $group_3
                    $group_4
                    $group_5
                    $group_6
                    $group_7
                    $group_8
                    $group_9
                    $group_10
            </div>"
        ];

        $chat = Chat::create($data);
        if (!empty($chat)) {
            $users = User::select('id')->get();
            foreach ($users as $key => $user) {
                // $is_seen    =   0;
                if (Auth::user()->id != $user->id) {
                    ChatRecipient::create([
                        'chat_id' => $chat->id,
                        'recipient_id' => $user->id,
                    ]);
                }
            }
        }
        return response()->json(['flight_id' => $flight_id]);
    }

    public function get_chat(Request $request)
    {

        $flight_id = $request->flight_id;
        $chats = Chat::with('user', 'user.airport')->where('flight_id', $flight_id)->orderBy('created_at')->get();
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

        return view('pages.apps.flight-comms.chat-body', compact('chats'));

    }

    public function chat_send(Request $request)
    {
        $chat_message = trim($request->chat_message) ?? "";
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
                            'chat_id' => $chat->id,
                            'recipient_id' => $user->id,
                        ]);
                    }
                }
            }
        }
        return response()->json(['message' => 'Chat sent successfully']);
    }

    public function attach_send(Request $request)
    {

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $type = $request->type;

            $file_name = time() . '_' . $file->getClientOriginalName();
            $file_extension = $file->getClientOriginalExtension();
            $file_path = $file->getRealPath();

            $file_size = $file->getSize();

            $destinationPath = 'storage/attachment/';
            $file->move($destinationPath, $file_name);

            $chat = new Chat;
            $chat->flight_id = $request->flight_id;
            $chat->sender_id = Auth::user()->id;
            $chat->attachment = $destinationPath . $file_name;
            $chat->file_name = $file->getClientOriginalName();
            $chat->type = $request->type;
            $chat->message = $request->message_attach;
            $chat->save();
        }
        return response()->json(['message' => 'Chat sent successfully',]);

    }

    public function get_attach(Request $request)
    {
        $flight_id = $request->flight_id;
        $chat_flight = Chat::with('user')->where('flight_id', $flight_id)->orderBy('created_at')->get();
        return view('pages.apps.flight-comms.pic', compact('chat_flight'));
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


            <div class='border border-secondary p-1 rounded mt-2'>
                $my_ssr_name
                $my_umnr
                $my_vip
                $my_maas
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

            <div class='border border-secondary p-1 rounded mt-2'>
                $my_lofo
                $my_lofo_remarks
                $my_start_time
                $my_end_time
                $my_mhb_ahl
                $my_ohd
                $my_dpr
            </div>"
        ];


        Chat::create($data);

        return response()->json($flight_id);
    }

    public function dsr_save(Request $request)
    {

        $flight_id = $request->flight_id;

        $dsr_exits = Dsr::where('flight_id', $flight_id)->first();

        if ($dsr_exits) {
            if (!is_null($request->doi)) {
                $dsr_exits->doi = $request->doi;
            }
            if (!is_null($request->date)) {
                $dsr_exits->date = $request->date;
            }
            if (!is_null($request->pax_name)) {
                $dsr_exits->pax_name = $request->pax_name;
            }
            if (!is_null($request->currency)) {
                $dsr_exits->currency = $request->currency;
            }
            if (!is_null($request->amount)) {
                $dsr_exits->amount = $request->amount;
            }
            if (!is_null($request->pnr)) {
                $dsr_exits->pnr = $request->pnr;
            }
            if (!is_null($request->fop)) {
                $dsr_exits->fop = $request->fop;
            }
            if (!is_null($request->service_type)) {
                $dsr_exits->service_type = $request->service_type;
            }
            $dsr_exits->save();
        } else {
            $dsr = new Dsr;
            if (!is_null($request->doi)) {
                $dsr->doi = $request->doi;
            }
            if (!is_null($request->date)) {
                $dsr->date = $request->date;
            }
            if (!is_null($request->pax_name)) {
                $dsr->pax_name = $request->pax_name;
            }
            if (!is_null($request->currency)) {
                $dsr->currency = $request->currency;
            }
            if (!is_null($request->amount)) {
                $dsr->amount = $request->amount;
            }
            if (!is_null($request->pnr)) {
                $dsr->pnr = $request->pnr;
            }
            if (!is_null($request->fop)) {
                $dsr->fop = $request->fop;
            }
            if (!is_null($request->service_type)) {
                $dsr->service_type = $request->service_type;
            }
            $dsr->flight_id = $request->flight_id;

            $dsr->save();
        }

        $doi = isset($request->doi) ? ' ' . $request->doi : ' ';
        $date = isset($request->date) ? ' ' . $request->date : ' ';
        $pax_name = isset($request->pax_name) ? ' ' . $request->pax_name : ' ';
        $currency = isset($request->currency) ? ' ' . $request->currency : ' ';
        $amount = isset($request->amount) ? ' ' . $request->amount : ' ';
        $pnr = isset($request->pnr) ? ' ' . $request->pnr : ' ';
        $fop = isset($request->fop) ? ' ' . $request->fop : ' ';
        $service_type = isset($request->service_type) ? ' ' . $request->service_type : ' ';



        $my_doi = isset($request->doi) ? " <div class='row'>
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

        $my_date = isset($request->date) ? " <div class='row'>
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

        $my_pax_name = isset($request->pax_name) ? " <div class='row'>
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

        $my_currency = isset($request->currency) ? " <div class='row'>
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

        $my_amount = isset($request->amount) ? " <div class='row'>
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

        $my_pnr = isset($request->pnr) ? " <div class='row'>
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

        $my_fop = isset($request->fop) ? " <div class='row'>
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

        $my_service_type = isset($request->service_type) ? " <div class='row'>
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

            <div class='border border-secondary p-1 rounded mt-2'>
                $my_doi
                $my_date
                $my_pax_name
                $my_currency
                $my_amount
                $my_pnr
                $my_fop
                $my_service_type
            </div>"
        ];


        Chat::create($data);

        return response()->json($flight_id);
    }

    public function fhr_save(Request $request)
    {

        $flight_id = $request->flight_id;

        $fhr_exist = Fhr::where('flight_id', $flight_id)->first();
        if ($fhr_exist) {
            if (!is_null($request->invol_denied_boarding)) {
                $fhr_exist->date = $request->invol_denied_boarding;
            }
            if (!is_null($request->other)) {
                $fhr_exist->other = $request->other;
            }
            if (!is_null($request->ramp)) {
                $fhr_exist->ramp = $request->ramp;
            }
            if (!is_null($request->checkin_issue)) {
                $fhr_exist->checkin_issue = $request->checkin_issue;
            }
            if (!is_null($request->safety)) {
                $fhr_exist->safety = $request->safety;
            }
            if (!is_null($request->delay_explanation)) {
                $fhr_exist->delay_explanation = $request->delay_explanation;
            }
            if (!is_null($request->missed_artsg)) {
                $fhr_exist->missed_artsg = $request->missed_artsg;
            }

            $fhr_exist->save();
        } else {
            $fhr = new Fhr;
            if (!is_null($request->invol_denied_boarding)) {
                $fhr->date = $request->invol_denied_boarding;
            }
            if (!is_null($request->other)) {
                $fhr->other = $request->other;
            }
            if (!is_null($request->ramp)) {
                $fhr->ramp = $request->ramp;
            }
            if (!is_null($request->checkin_issue)) {
                $fhr->checkin_issue = $request->checkin_issue;
            }
            if (!is_null($request->safety)) {
                $fhr->safety = $request->safety;
            }
            if (!is_null($request->delay_explanation)) {
                $fhr->delay_explanation = $request->delay_explanation;
            }
            if (!is_null($request->missed_artsg)) {
                $fhr->missed_artsg = $request->missed_artsg;
            }
            $fhr->flight_id = $request->flight_id;

            $fhr->save();
        }

        $invol_denied_boarding = isset($request->invol_denied_boarding) ? ' ' . $request->invol_denied_boarding : ' ';
        $other = isset($request->other) ? ' ' . $request->other : ' ';
        $ramp = isset($request->ramp) ? ' ' . $request->ramp : ' ';
        $checkin_issue = isset($request->checkin_issue) ? ' ' . $request->checkin_issue : ' ';
        $safety = isset($request->safety) ? ' ' . $request->safety : ' ';
        $delay_explanation = isset($request->delay_explanation) ? ' ' . $request->delay_explanation : ' ';
        $missed_artsg = isset($request->missed_artsg) ? ' ' . $request->missed_artsg : ' ';



        $my_invol_denied_boarding = isset($request->invol_denied_boarding) ? " <div class='row'>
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

        $my_other = isset($request->other) ? " <div class='row'>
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

        $myramp = isset($request->ramp) ? " <div class='row'>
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

        $my_checkin_issue = isset($request->checkin_issue) ? " <div class='row'>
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

        $my_safety = isset($request->safety) ? " <div class='row'>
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

        $my_delay_explanation = isset($request->delay_explanation) ? " <div class='row'>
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

        $my_missed_artsg = isset($request->missed_artsg) ? " <div class='row'>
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

            <div class='border border-secondary p-1 rounded mt-2'>
                    $my_invol_denied_boarding
                    $my_other
                    $myramp
                    $my_checkin_issue
                    $my_safety
                    $my_delay_explanation
                    $my_missed_artsg
            </div>"
        ];


        Chat::create($data);

        return response()->json($flight_id);
    }

    public function occ_save(Request $request)
    {

        $flight_id = $request->flight_id;

        $occ_exist = Occ::where('flight_id', $flight_id)->first();
        if ($occ_exist) {
            if (!is_null($request->date)) {
                $occ_exist->date = $request->date;
            }
            if (!is_null($request->airport)) {
                $occ_exist->airport = $request->airport;
            }
            if (!is_null($request->airline)) {
                $occ_exist->airline = $request->airline;
            }
            if (!is_null($request->type_departure_arrival)) {
                $occ_exist->type_departure_arrival = $request->type_departure_arrival;
            }
            if (!is_null($request->broadcast_message)) {
                $occ_exist->broadcast_message = $request->broadcast_message;
            }
            $occ_exist->save();
        } else {

            $occ = new Occ;
            if (!is_null($request->date)) {
                $occ->date = $request->date;
            }
            if (!is_null($request->airport)) {
                $occ->airport = $request->airport;
            }
            if (!is_null($request->airline)) {
                $occ->airline = $request->airline;
            }
            if (!is_null($request->type_departure_arrival)) {
                $occ->type_departure_arrival = $request->type_departure_arrival;
            }
            if (!is_null($request->broadcast_message)) {
                $occ->broadcast_message = $request->broadcast_message;
            }
            $occ->flight_id = $request->flight_id;

            $occ->save();
        }

        $date = isset($request->date) ? ' ' . $request->date : ' ';
        $airline = isset($request->airline) ? ' ' . $request->airline : ' ';
        $airport = isset($request->airport) ? ' ' . $request->airport : ' ';
        $type_depature_arrival = isset($request->type_depature_arrival) ? ' ' . $request->type_depature_arrival : ' ';
        $broadcast_message = isset($request->broadcast_message) ? ' ' . $request->broadcast_message : ' ';

        $my_airline = isset($request->airline) ? " <div class='row'>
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

        $my_airport = isset($request->airport) ? " <div class='row'>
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

        $mybroadcast_message = isset($request->broadcast_message) ? " <div class='row'>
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

        $mytype_depature_arrival = isset($request->type_depature_arrival) ? " <div class='row'>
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

                <div class='border border-secondary p-1 rounded mt-2'>
                    $my_airline
                   $my_airport
                   $mybroadcast_message
                   $mytype_depature_arrival
               </div>"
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
        $flight_id = $request->flight_id;

        $trc_exist = TRC::where('flight_id', $flight_id)->first();

        $flight = Flight::where('id', $flight_id)->first();
        $flightSeq = \App\Models\Admin\FlightSequences::where('flight_id', $flight_id)->first();
        $flight_update_array = [];
        $flight_seq_update_array = [];

        if (!is_null($request->aircraft_type_id)) {
            $flight_update_array['aircraft_type_id']   =  $request->aircraft_type_id;
            $flight_seq_update_array['aircraft_type_id']   =  $request->aircraft_type_id;
        }

        if (!is_null($request->aircraft_id)) {
            $flight_update_array['aircraft_id']   =  $request->aircraft_id;
            $flight_seq_update_array['aircraft_id']   =  $request->aircraft_id;
        }

        if (!is_null($request->baggage_belt)) {
            $flight_update_array['baggage'] =   $request->baggage_belt;
        }

        if (!is_null($request->gate_trc)) {
            $flight_update_array['gate']   =  $request->gate_trc;
        }

        if (!is_null($request->stand)) {
            $flight_update_array['pos']   =  $request->stand;
        }

        if (count($flight_update_array) > 0) {
            $flight->update($flight_update_array);
        }

        if (count($flight_seq_update_array) > 0) {
            $flightSeq->update($flight_seq_update_array);
        }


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
        }
        else {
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

        $group_1            =   "";
        $aircraft_type_id   =   isset($request->aircraft_type_id)?$request->aircraft_type_id:'';
        $aircraft_id        =   isset($request->aircraft_id)?$request->aircraft_id:'';
        $gate_trc           =   isset($request->gate_trc)?$request->gate_trc:'';
        $stand              =   isset($request->stand)?$request->stand:'';
        $baggage_belt_trc   =   isset($request->baggage_belt_trc)?$request->baggage_belt_trc:'';
        if (!empty($aircraft_type_id) || !empty($aircraft_id) || !empty($gate_trc) || !empty($stand) || !empty($baggage_belt_trc) ) {

            $aircraft_type_id   =   isset($request->aircraft_type_id)?$request->aircraft_type_id:$flight->aircraft_type_id;
            $aircraft_id        =   isset($request->aircraft_id)?$request->aircraft_id:$flight->aircraft_id;
            $gate_trc           =   isset($request->gate_trc)?$request->gate_trc:$flight->gate;
            $stand              =   isset($request->stand)?$request->stand:$flight->pos;
            $baggage_belt_trc   =   isset($request->baggage_belt_trc)?$request->baggage_belt_trc:$flight->baggage;

            $group_1    =   "<div class='row'>";
            if (!empty($aircraft_type_id)) {
                $aircraftType = AircraftType::select('icao')->where('id',$aircraft_type_id)->first();
                if (!empty($aircraftType)) {
                    $group_1    .=  "<div class='col-md-4'>Aircraft Type: </div><div class='col-md-8'>".$aircraftType->icao."</div>";
                }
            }

            if (!empty($aircraft_id)) {
                $aircraft = Aircraft::select('icao_code')->where('id',$aircraft_id)->first();
                if (!empty($aircraft)) {
                    $group_1    .=  "<div class='col-md-4'>Aircraft Reg: </div><div class='col-md-8'>".$aircraft->icao_code."</div>";
                }
            }

            if (!empty($gate_trc)) {
                $group_1    .=  "<div class='col-md-4'>Gate: </div><div class='col-md-8'>".$gate_trc."</div>";
            }

            if (!empty($stand)) {
                $group_1    .=  "<div class='col-md-4'>Stand: </div><div class='col-md-8'>".$stand."</div>";
            }

            if (!empty($baggage_belt_trc)) {
                $group_1    .=  "<div class='col-md-4'>Baggage Belt: </div><div class='col-md-8'>".$baggage_belt_trc."</div>";
            }

            $group_1    .=   "</div>";
        }


        $group_2 = "";
        $name = isset($request->name) ? $request->name:'';
        $mobile = isset($request->mobile) ?$request->mobile : '';
        $remarks = isset($request->remarks) ?$request->remarks : '';
        if (!empty($name) || !empty($mobile) || !empty($remarks)) {
            $name = isset($request->name) ? $request->name:$trc_exist->name;
            $mobile = isset($request->mobile) ?$request->mobile : $trc_exist->mobile;
            $remarks = isset($request->remarks) ?$request->remarks : $trc_exist->remarks;

            $group_2    =   "<div class='row'>";

            if (!empty($name)) {
                $group_2    .=  "<div class='col-md-4'>Name: </div><div class='col-md-8'>".$name."</div>";
            }

            if (!empty($mobile)) {
                $group_2    .=  "<div class='col-md-4'>Mobile: </div><div class='col-md-8'>".$mobile."</div>";
            }

            if (!empty($remarks)) {
                $group_2    .=  "<div class='col-md-4'>Remarks: </div><div class='col-md-8'>".$remarks."</div>";
            }

            $group_2    .=   "</div>";
        }

        $group_3 = "";
        $crew   =   $request->crew?$request->crew:"";
        $pantry   =   $request->crew?$request->pantry:"";
        $dow   =   $request->crew?$request->dow:"";
        $doi_trc   =   $request->crew?$request->doi_trc:"";
        $mtow   =   $request->mtow?$request->mtow:"";
        $rtow   =   $request->rtow?$request->rtow:"";
        $eet   =   $request->eet?$request->eet:"";
        $block =    $request->block?$request->block:"";
        $taxi =    $request->taxi?$request->taxi:"";
        $tof_fuel =    $request->tof_fuel?$request->tof_fuel:"";
        $trip =    $request->trip?$request->trip:"";
        $captain =    $request->captain?$request->captain:"";

        if (!empty($crew) || !empty($pantry) || !empty($dow) || !empty($doi_trc) || !empty($mtow) || !empty($rtow) || !empty($eet) || !empty($block) || !empty($taxi) || !empty($tof_fuel) || !empty($trip) || !empty($captain)) {

            $crew   =   $request->crew?$request->crew:$trc_exist->crew;
            $pantry   =   $request->crew?$request->pantry:$trc_exist->pantry;
            $dow   =   $request->crew?$request->dow:$trc_exist->dow;
            $doi_trc   =   $request->crew?$request->doi_trc:$trc_exist->doi_trc;
            $mtow   =   $request->mtow?$request->mtow:$trc_exist->mtow;
            $rtow   =   $request->rtow?$request->rtow:$trc_exist->rtow;
            $eet   =   $request->eet?$request->eet:$trc_exist->eet;
            $block =    $request->block?$request->block:$trc_exist->block;
            $taxi =    $request->taxi?$request->taxi:$trc_exist->text;
            $tof_fuel =    $request->tof_fuel?$request->tof_fuel:$trc_exist->tof_fuel;
            $trip =    $request->trip?$request->trip:$trc_exist->trip;
            $captain =    $request->captain?$request->captain:$trc_exist->captain;

            $group_3    =   "<div class='row'>";

            if (!empty($crew)) {
                $group_3    .=  "<div class='col-md-4'>Crew: </div><div class='col-md-8'>".$crew."</div>";
            }

            if (!empty($pantry)) {
                $group_3    .=  "<div class='col-md-4'>Pantry: </div><div class='col-md-8'>".$pantry."</div>";
            }

            if (!empty($dow)) {
                $group_3    .=  "<div class='col-md-4'>Dow: </div><div class='col-md-8'>".$dow."</div>";
            }

            if (!empty($doi_trc)) {
                $group_3    .=  "<div class='col-md-4'>Doi: </div><div class='col-md-8'>".$doi_trc."</div>";
            }

            if (!empty($mtow)) {
                $group_3    .=  "<div class='col-md-4'>Mtow: </div><div class='col-md-8'>".$mtow."</div>";
            }

            if (!empty($rtow)) {
                $group_3    .=  "<div class='col-md-4'>Rtow: </div><div class='col-md-8'>".$rtow."</div>";
            }

            if (!empty($eet)) {
                $group_3    .=  "<div class='col-md-4'>E.E.T: </div><div class='col-md-8'>".$eet."</div>";
            }

            if (!empty($block)) {
                $group_3    .=  "<div class='col-md-4'>Block: </div><div class='col-md-8'>".$block."</div>";
            }

            if (!empty($taxi)) {
                $group_3    .=  "<div class='col-md-4'>Taxi: </div><div class='col-md-8'>".$taxi."</div>";
            }

            if (!empty($tof_fuel)) {
                $group_3    .=  "<div class='col-md-4'>TOF: </div><div class='col-md-8'>".$tof_fuel."</div>";
            }

            if (!empty($trip)) {
                $group_3    .=  "<div class='col-md-4'>TRIP: </div><div class='col-md-8'>".$trip."</div>";
            }

            if (!empty($captain)) {
                $group_3    .=  "<div class='col-md-4'>Captain: </div><div class='col-md-8'>".$captain."</div>";
            }

            $group_3    .=   "</div>";
        }


        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "<div class='border border-secondary p-1 rounded mt-2'>
                $group_1
                $group_2
                $group_3

             </div>"
        ];

        $chat = Chat::create($data);
        if (!empty($chat)) {
            $users = User::select('id')->get();
            foreach ($users as $key => $user) {
                // $is_seen    =   0;
                if (Auth::user()->id != $user->id) {
                    ChatRecipient::create([
                        'chat_id' => $chat->id,
                        'recipient_id' => $user->id,
                    ]);
                }
            }
        }
        return response()->json($flight_id);
    }

    public function get_flight_departure(Request $request)
    {


        $flight_id = $request->flight_id;

        $flightSchedules = FlightSchedule::with(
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
            ->where('flight_id', $flight_id)
            ->first([
                'id', 'flight_id', 'aircraft_id', 'airline_id', 'flight_datetime', 'departure_airport_id',
                'arrival_airport_id'
            ]);


        $flight_details = FlightCommModalResource::make($flightSchedules)->toArray($request);
        $flight_messages = Messages::where('flight_id', $flight_id)->orderBy('received_datetime', 'DESC')->get();

        $flight_messages = collect($flight_messages->toArray());

        $chat_flight = Chat::with('user')->where('flight_id', $flight_id)->orderBy('created_at')->get();

        return view('pages.apps.flight-comms.flight-comms-detail', compact('flight_details', 'flight_messages', 'chat_flight'));
    }

    public function all(Request $request)
    {
        $startDate = Carbon::today();
        $today = $startDate->toFormattedDateString();
        $data = array();
        $endDate = $startDate->copy()->addHours(23)->addMinutes(59)->addSeconds(59);

        $flightSchedules = Flight::with('airline:id,picture', 'departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('id', 'DESC')->get();
        foreach ($flightSchedules as $item) {

            $data[] = [
                'flight_id' => $item->id,
                'flight_info' => $item->flight_info ?? '',
                'aircraft_aircraft_gate' => "|" . $item->aircraft->name . "|" . "({$item->aircraft->aircraftType?->icao})",
                'airline_picture' => $item->airline->picture ?? '',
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
        $total_count = count($flightSchedules);
        $data;

        return view('pages.apps.flight-comms.flightcomm_flight_filter', compact('flightSchedules', 'today', 'data', 'total_count'));
    }


}
