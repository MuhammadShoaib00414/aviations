<?php

namespace App\Http\Controllers;

use Auth;
use Carbon\Carbon;
use App\Models\Arr;
use App\Models\Dsr;
use App\Models\Fhr;
use App\Models\Occ;
use App\Models\Pts;
use App\Models\TRC;
use App\Models\Chat;
use App\Models\CKIN;
use App\Models\User;
use App\Models\ChatSsr;
use App\Models\Catering;
use App\Models\Admin\Sla;
use App\Models\HRM\Roster;
use App\Models\ZoneSeating;
use App\Models\Admin\Flight;
use App\Models\HRM\Employee;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\ChatRecipient;
use App\Models\Admin\Aircraft;
use App\Models\Admin\Messages;
use App\Models\FavoriteFlight;
use App\Models\HRM\RosterService;
use App\Models\Admin\AircraftType;
use App\Models\Admin\FlightNumber;
use Illuminate\Support\Facades\DB;
use Flasher\Laravel\Facade\Flasher;
use App\Models\Admin\FlightSchedule;
use App\Models\Admin\AirlinePtsField;
use App\Models\Admin\FlightSequences;
use App\Models\Admin\AirlineSlaService;
use App\Models\HRM\RosterServiceClient;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Resources\FlightCommModalResource;
use App\Services\FlightChatNotifier;

class FlightCommController extends Controller
{
    public function index(Request $request)
    {
        $currentDate = Carbon::now();
        $today = $currentDate->format('l, d F Y');
        return view('pages.apps.flight-comms.flight-comms', compact('today'));
    }

    public function toggleFavorite(Request $request, $flightId)
    {
        $user = auth()->user();

        // $flight = Flight::findOrFail($flightId);
        $exists = FavoriteFlight::where('user_id', $user->id)
            ->where('flight_id', $flightId)
            ->exists();
        if ($exists) {
            FavoriteFlight::where('user_id', $user->id)
                ->where('flight_id', $flightId)
                ->delete();
            $status = 'removed';
            Flasher::addSuccess('Favorite removed successfully.');
        } else {
            FavoriteFlight::create([
                'user_id' => $user->id,
                'flight_id' => $flightId,
            ]);
            $status = 'added';
            Flasher::addSuccess('Favorite added successfully.');
        }

        return response()->json([
            'flasher' => Flasher::render(),
            'message' => "Favorite {$status} successfully.",
            'status' => $status
        ]);
    }
    public function flightCommsDataNewFlightPosotion(Request $request)
    {
        
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate = Carbon::parse($request->date);
        $startDate = $currentDate->startOfDay();
        $endDate = $currentDate->copy()->endOfDay();
        $flight_id = \Request::get('flight_id');
        $airport_id = $request->airport_id; // Get the selected airport ID
        $userId = auth()->id();
        $employee = Employee::where('user_id', $userId)
        ->select('id', 'user_id') 
        ->first();
        if ($employee) {
            // Get only the roster_service_ids
            $rosterServiceIds = RosterServiceClient::where('employee_id', $employee->id)
                ->pluck('roster_service_id');

            // Get only flight_ids from roster services
            $flightIds = RosterService::whereIn('id', $rosterServiceIds)
                ->pluck('flight_id')
                ->filter(fn ($id) => is_numeric($id) && $id > 0); // Only positive valid IDs

            // Get existing favorites to avoid duplicate insert
            $existingFavorites = FavoriteFlight::where('user_id', $userId)
                ->whereIn('flight_id', $flightIds)
                ->pluck('flight_id')
                ->toArray();

            // Insert only non-existing ones
            $newFavorites = $flightIds->diff($existingFavorites);

            foreach ($newFavorites as $flightId) {
                FavoriteFlight::create([
                    'user_id' => $userId,
                    'flight_id' => $flightId,
                ]);
            }
        }

        $favFlightIds = FavoriteFlight::where('user_id', $userId)->pluck('flight_id')->toArray();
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

        // Filter by handling airports
        $query->where(function ($query) use ($h_airports) {
            $query->whereIn('departure_airport_id', $h_airports)
                ->orWhereIn('arrival_airport_id', $h_airports);
        });

        // Additional filter for specific airport if provided
        if ($airport_id) {
            $query->where(function ($query) use ($airport_id) {
                $query->where('departure_airport_id', $airport_id)
                    ->orWhere('arrival_airport_id', $airport_id);
            });
        }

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

        $departure_flights = $departure_flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag

            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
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
            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag

            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
        })->filter()->values();
        //ARRIVAL FLIGHTS

        //ALL FLIGHTS
        $all_flights = $flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag

            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
        })->filter()->values();
        //ARRIVAL FLIGHTS

        // MY FAVORITE FLIGHTS
        $my_flights = $flights->filter(function ($item) use ($favFlightIds) {
            return in_array($item->id, $favFlightIds);
        })->map(function ($item) use ($h_airports, $flight_id) {
            $item->is_favorite = true; // All are favorites, so mark as true

            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
        })->values();

        //CANCELLED FLIGHTS
        $cancelled_flights = $flights->filter(function ($schedule) {
            return ($schedule->status == "Cancelled");
        });

        $cancelled_flights = $cancelled_flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag

            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
        })->filter()->values();
        //CANCELLED FLIGHTS

        $newMessageAlert = ChatRecipient::where([
            'recipient_id' => auth()->user()->id ?? 0,
            'is_seen' => 0
        ])
            ->where('created_at', '>=', Carbon::now()->subSeconds(5))
            ->count();


        return response()->json([
            'departure_flights' => $departure_flights,
            'arrival_flights' => $arrival_flights,
            'all_flights' => $all_flights,
            'cancelled_flights' => $cancelled_flights,
            'newMessageAlert' => $newMessageAlert,
            'my_flights' => $my_flights,
        ]);
    }

    public function flightCommsDataNew(Request $request)
    {
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate = Carbon::parse($request->date);
        $startDate = $currentDate->startOfDay();
        $endDate = $currentDate->copy()->endOfDay();
        $flight_id = \Request::get('flight_id');

        // $userId = auth()->user()->id;
        // $employee = Employee::where('user_id', $userId)->first();  
        // $rosterEmployees = RosterServiceClient::where('employee_id', $employee->id)->get();

        // foreach ($rosterEmployees as $rosterEmployee) {
        //     $rosterService = RosterService::find($rosterEmployee->roster_service_id);

        //     if ($rosterService && $rosterService->flight_id) {
        //         $flightId = $rosterService->flight_id;

        //         $exists = FavoriteFlight::where('user_id', $userId)
        //             ->where('flight_id', $flightId)
        //             ->exists();

        //         if (!$exists) {
        //             FavoriteFlight::create([
        //                 'user_id' => $userId,
        //                 'flight_id' => $flightId,
        //             ]);
        //         }
        //     }
        // }
        // $userId = auth()->id();
        // $employee = Employee::where('user_id', $userId)
        // ->select('id', 'user_id') 
        // ->first();
        // if ($employee) {
        //     // Get only the roster_service_ids
        //     $flightIds = RosterServiceClient::where('employee_id', $employee->id)
        //         ->pluck('flight_id');

        //     // Get existing favorites to avoid duplicate insert
        //     $existingFavorites = FavoriteFlight::where('user_id', $userId)
        //         ->whereIn('flight_id', $flightIds)
        //         ->pluck('flight_id')
        //         ->toArray();

        //     // Insert only non-existing ones
        //     $newFavorites = $flightIds->diff($existingFavorites);

        //     foreach ($newFavorites as $flightId) {
        //         FavoriteFlight::create([
        //             'user_id' => $userId,
        //             'flight_id' => $flightId,
        //         ]);
        //     }
        // }
        $userId = auth()->id();
        $favFlightIds = FavoriteFlight::where('user_id', $userId)->pluck('flight_id')->toArray();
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

        $departure_flights = $departure_flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag

            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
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
            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag

            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
        })->filter()->values();
        //ARRIVAL FLIGHTS

        //ALL FLIGHTS
        $all_flights = $flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag

            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
        })->filter()->values();
        //ARRIVAL FLIGHTS

        // MY FAVORITE FLIGHTS
        $my_flights = $flights->filter(function ($item) use ($favFlightIds) {
            return in_array($item->id, $favFlightIds);
        })->map(function ($item) use ($h_airports, $flight_id) {
            $item->is_favorite = true; // All are favorites, so mark as true

            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
        })->values();

        //CANCELLED FLIGHTS
        $cancelled_flights = $flights->filter(function ($schedule) {
            return ($schedule->status == "Cancelled");
        });

        $cancelled_flights = $cancelled_flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag

            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
            ];
        })->filter()->values();
        //CANCELLED FLIGHTS

        $newMessageAlert = ChatRecipient::where([
            'recipient_id' => auth()->user()->id ?? 0,
            'is_seen' => 0
        ])
            ->where('created_at', '>=', Carbon::now()->subSeconds(5))
            ->count();
            $employeeId = Employee::where('user_id', $userId)->value('id');
        
            if ($employeeId) {
                $newFavoriteFlights = RosterServiceClient::where('employee_id', $employeeId)
                    ->whereNotExists(function ($query) use ($userId) {
                        $query->select(DB::raw(1))
                              ->from('favorite_flights')
                              ->whereColumn('favorite_flights.flight_id', 'roster_service_employee.flight_id')
                              ->where('favorite_flights.user_id', $userId);
                    })->distinct('flight_id')  // Add this line
    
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
                    FavoriteFlight::insert($data);
                }
            }

        return response()->json([
            'departure_flights' => $departure_flights,
            'arrival_flights' => $arrival_flights,
            'all_flights' => $all_flights,
            'cancelled_flights' => $cancelled_flights,
            'newMessageAlert' => $newMessageAlert,
            'my_flights' => $my_flights,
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

        $flightSchedules = Flight::with('departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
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
        $flightSchedules = Flight::with('departureAirport', 'arrivalAirport', 'aircraft', 'aircraft.aircraftType:id,icao')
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
            'arr',
            'trcs'
        )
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

        $flightNbr = FlightNumber::get();
        $airlines = Airline::all();
        $airports = Airport::where('handling_airport', 1)->get();

        //Show Last TRC Data
        $lastTrc = TRC::where('flight_id', $flight_id)->orderBy('id', 'desc')->first();

        // Show Last save Ckin Data
        $lastCkin = CKIN::where('flight_id', $flight_id)->orderBy('id', 'desc')->first();

        //Show Last SSR Data
        $lastSsr = ChatSsr::where('flight_id', $flight_id)->orderBy('id', 'desc')->first();

        //Show Last ARR Data
        $lastArr = ARR::where('flight_id', $flight_id)->orderBy('id', 'desc')->first();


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

        $staffs = Employee::with('user')->whereHas('user', function ($query) use ($handling_airport) {
            $query->where('airport_id', $handling_airport);
        })->get();

        return view(
            'pages.apps.flight-comms.flight-comms-detail',
            compact(
                'flight_details',
                'flight_messages',
                'chat_flight',
                'aircraftTypes',
                'aircrafts',
                'flight_numbers',
                'h_airports',
                'inbound_pairing_flight',
                'outbound_pairing_flight',
                'lastCkin',
                'staffs',
                'lastSsr',
                'lastArr',
                'flightNbr',
                'airlines',
                'airports',
                'lastTrc'
            )
        );
    }

    public function check_in_save(Request $request, FlightChatNotifier $notifier)
    {
        //                return $request->all();

        $ckin_staff_ids = [];
        $ckin_staff_names = [];
        $ckin_staffs = $request->ckin_staff;
        if (!empty($ckin_staffs)) {
            $ckin_staffs = json_decode($ckin_staffs, true);
            foreach ($ckin_staffs as $key => $ckin_staff) {
                $ckin_staff_ids[] = $ckin_staff['id'];
                $ckin_staff_names[] = $ckin_staff['name'];
            }
        }

        $gate_staff_ids = [];
        $gate_staff_names = [];
        $gate_staffs = $request->gate_staff;
        if (!empty($gate_staffs)) {
            $gate_staffs = json_decode($gate_staffs, true);
            foreach ($gate_staffs as $key => $gate_staff) {
                $gate_staff_ids[] = $gate_staff['id'];
                $gate_staff_names[] = $gate_staff['name'];
            }
        }

        $gate_spvr_ids = [];
        $gate_spvr_staff_names = [];
        $gate_spvrs = $request->gate_spvr;

        if (!empty($gate_spvrs)) {
            $gate_spvrs = json_decode($gate_spvrs, true);
            foreach ($gate_spvrs as $key => $gate_spvr) {
                $gate_spvr_ids[] = $gate_spvr['id'];
                $gate_spvr_staff_names[] = $gate_spvr['name'];
            }
        }


        $spvr_ids = [];
        $spvr_names = [];
        $spvrs = $request->spvr;
        if (!empty($spvrs)) {
            $spvrs = json_decode($spvrs, true);
            foreach ($spvrs as $key => $spvr) {
                $spvr_ids[] = $spvr['id'];
                $spvr_names[] = $spvr['name'];
            }
        }

        $flight_id = $request->flight_id;

        $ckin_exist = CKIN::where('flight_id', $flight_id)->first();
        $zone_exist = ZoneSeating::where('flight_id', $flight_id)->first();
        $catering_exist = Catering::where('flight_id', $flight_id)->first();

        $attributes = [
            'baggage_ckin_pcs' => $request->baggage_ckin_pcs,
            'baggage_ckin_wt' => $request->baggage_ckin_wt,
            'baggage_gate_pcs' => $request->baggage_gate_pcs,
            'baggage_gate_wt' => $request->baggage_gate_wt,
            'secured_at_ckin' => ($request->ckin_secured == 'on') ? 'yes' : $ckin_exist->secured_at_ckin ?? null,
            'secured_at_gate' => ($request->secured_gate == 'on') ? 'yes' : $ckin_exist->secured_at_gate ?? null,
            'desk_no' => $request->ckin_desk_no,
            'desk_used' => $request->ckin_desk_used,
            'ckin_opened' => $request->ckin_opened,
            'ckin_closed' => $request->ckin_closed,
            'gate_opened' => $request->bdg_gate_opened,
            'gate_closed' => $request->bdg_gate_closed,
            'bdg_started' => $request->bdg_gate_started,
            'bdg_completed' => $request->bdg_gate_completed,
            'ckin_staff' => count($ckin_staff_ids) > 0 ? json_encode($ckin_staff_ids) : null,
            'ckin_staff_names' => count($ckin_staff_names) > 0 ? json_encode($ckin_staff_names) : null,
            'gate_staff' => count($gate_staff_ids) > 0 ? json_encode($gate_staff_ids) : null,
            'gate_staff_names' => count($gate_staff_names) > 0 ? json_encode($gate_staff_names) : null,
            'gate_spvr_staff' => count($gate_spvr_ids) > 0 ? json_encode($gate_spvr_ids) : null,
            'gate_spvr_staff_names' => count($gate_spvr_staff_names) > 0 ? json_encode($gate_spvr_staff_names) : null,
            'spvr' => count($spvr_ids) > 0 ? json_encode($spvr_ids) : null,
            'spvr_names' => count($spvr_names) > 0 ? json_encode($spvr_names) : null,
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
        $flight_details = \App\Http\Resources\FlightWatchModalResource::make($flight)->toArray($request);


        //First Group Begin

        $aircraft = Aircraft::where('id', $flight->aircraft_id)->first();
        if (!empty($aircraft)) {
            $aircraft->config_a = (!is_null($request->config_a) && $request->config_a != '-') ? $request->config_a : $aircraft->config_a;
            $aircraft->config_c = (!is_null($request->config_c) && $request->config_c != '-') ? $request->config_c : $aircraft->config_c;
            $aircraft->config_w = (!is_null($request->config_w) && $request->config_w != '-') ? $request->config_w : $aircraft->config_w;
            $aircraft->config_y = (!is_null($request->config_y) && $request->config_y != '-') ? $request->config_y : $aircraft->config_y;
            $aircraft->save();
        }

        $group_first = "";

        $capacity_a = "";
        $capacity_c = "";
        $capacity_w = "";
        $capacity_y = "";
        $capacity_j = "";
        $capacity_s = "";
        $capacity_m = "";

        $config_a  = $request->config_a ?? null;
        $config_c  = $request->config_c ?? null;
        $config_w  = $request->config_w ?? null;
        $config_y  = $request->config_y ?? null;


        $aircraft = Aircraft::where('id', $flight->aircraft_id)->first();
        if (!empty($aircraft)) {
            if (!empty($config_a)) {
                $aircraft->config_a = $config_a;
            }
            if (!empty($config_c)) {
                $aircraft->config_c = $config_c;
            }
            if (!empty($config_w)) {
                $aircraft->config_w = $config_w;
            }
            if (!empty($config_y)) {
                $aircraft->config_y = $config_y;
            }
            $aircraft->save();
        }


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

        if (
            !empty($capacity_a) || !empty($capacity_c) || !empty($capacity_w) || !empty($capacity_y) || !empty($capacity_j) || !empty($capacity_s) || !empty($capacity_m)
        ) {

            $capacity_f = !empty($capacity_a) ? $request->cfg_capacity_a : $flight_details['flight']['capacity_f'];
            $capacity_j = !empty($capacity_j) ? $request->cfg_capacity_j : $flight_details['flight']['capacity_j'];
            $capacity_c = !empty($capacity_c) ? $request->cfg_capacity_c : $flight_details['flight']['capacity_c'];
            $capacity_s = !empty($capacity_c) ? $request->cfg_capacity_s : $flight_details['flight']['capacity_s'];
            $capacity_w = !empty($capacity_w) ? $request->cfg_capacity_w : $flight_details['flight']['capacity_w'];
            $capacity_m = !empty($capacity_m) ? $request->cfg_capacity_m : $flight_details['flight']['capacity_m'];
            $capacity_y = !empty($capacity_y) ? $request->cfg_capacity_y : $flight_details['flight']['capacity_y'];




            $aircraftTypeIcao = "";
            $aircraftTypeIata = "";
            if ($flight_details['flight']['aircraft_type_id'] != null and $flight_details['flight']['aircraft_type_id'] != 0) {
                $aircraftTypeIcao = $flight_details['aircraftType']['icao'];
                $aircraftTypeIata = $flight_details['aircraftType']['iata'];
            } else {
                $aircraftTypeIcao = $flight_details['aircraft']['aircraftType']['icao'];
                $aircraftTypeIata = $flight_details['aircraft']['aircraftType']['iata'];
            }

            $airlineIata = $flight_details['airline']['iata'];
            if ($flight_details['flight']['aircraft_type_id'] != null and $flight_details['flight']['aircraft_type_id'] != 0) {
                $airlineIata .= '-' . $flight_details['aircraftType']['iata'];
            } else {
                $airlineIata .= '-' . $flight_details['aircraft']['aircraftType']['iata'];
            }

            $group_first .= '<table class="table chat-table w-25 ">
                        <thead>
                            <tr>
                                <th colspan="1">A/C</th>
                                <th></th>
                                <th colspan="3" class="text-end">' . $flight_details['aircraft']['name'] . '</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>TYPE</td>
                            <td colspan="1">' . $aircraftTypeIcao . '</td>
                            <td colspan="2">' . $aircraftTypeIata . '</td>
                            <td colspan="1" class="text-nowrap">' . $airlineIata . '</td>
                        </tr>
                        <tr>
                            <td></td>';
            if ($flight_details['flight']['capacity_f'] != null) {
                $group_first .= '<td>F</td>';
            } else {
                $group_first .= '<td class="d-none"></td>';
            }

            if ($flight_details['flight']['capacity_j'] != null) {
                $group_first .= '<td>J</td>';
            } elseif ($flight_details['flight']['capacity_c'] != null) {
                $group_first .= '<td>C</td>';
            } else {
                $group_first .= '<td class="d-none"></td>';
            }

            if ($flight_details['flight']['capacity_s'] != null) {
                $group_first .= '<td>S</td>';
            } elseif ($flight_details['flight']['capacity_w'] != null) {
                $group_first .= '<td>W</td>';
            } else {
                $group_first .= '<td class="d-none"></td>';
            }

            if ($flight_details['flight']['capacity_m'] != null) {
                $group_first .= '<td>M</td>';
            } elseif ($flight_details['flight']['capacity_y'] != null) {
                $group_first .= '<td>Y</td>';
            } elseif ($flight_details['airline']['flag_mvt_ldm'] == 1) {
                $group_first .= '<td>Y</td>';
            } else {
                $group_first .= '<td class="d-none"></td>';
            }

            $group_first .= '</tr>
            <tr>
            <td>CFG</td>';

            if (!empty($capacity_f)) {
                $group_first .= '<td>' . $capacity_f . '</td>';
            } else {
                $group_first .= '<td class="d-none"></td>';
            }
            if (!empty($capacity_j)) {
                $group_first .= '<td>' . $capacity_j . '</td>';
            } elseif (!empty($capacity_c)) {
                $group_first .= '<td>' . $capacity_c . '</td>';
            } else {
                $group_first .= '<td class="d-none"></td>';
            }

            if (!empty($capacity_s)) {
                $group_first .= '<td>' . $capacity_s . '</td>';
            } elseif (!empty($capacity_w)) {
                $group_first .= '<td>' . $capacity_w . '</td>';
            } else {
                $group_first .= '<td class="d-none"></td>';
            }

            if (!empty($capacity_m)) {
                $group_first .= '<td>' . $capacity_m . '</td>';
            } elseif (!empty($capacity_y)) {
                $group_first .= '<td>' . $capacity_y . '</td>';
            } else {
                $group_first .= '<td class="d-none"></td>';
            }

            $group_first .= '</tr>
                        </tbody></table>';
            $group_first = preg_replace('/\s+/', ' ', $group_first);
            $group_first = trim($group_first);
        }
        //First Group End

        //Second group begin
        $second_group = "";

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
            $pax_a_booked = !empty($pax_a_booked) ? $pax_a_booked : $flight->pax_a_booked ?? '';
            $pax_c_booked = !empty($pax_c_booked) ? $pax_c_booked : $flight->pax_c_booked ?? '';
            $pax_w_booked = !empty($pax_w_booked) ? $pax_w_booked : $flight->pax_w_booked ?? '';
            $pax_y_booked = !empty($pax_y_booked) ? $pax_y_booked : $flight->pax_y_booked ?? '';
            $pax_inf_booked = !empty($pax_inf_booked) ? $pax_inf_booked : $flight->pax_inf_booked ?? '';

            $second_group .= '<table class="table chat-table inline-table me-4" style="width:47%">
                    <thead>
                        <tr>
                            <th colspan="7">Booked Pax</th>
                        </tr>
                    </thead><tbody><tr>';

            $second_group .= '<th></th>';

            if ($flight_details['flight']['capacity_f'] != null) {
                $second_group .= '<td>F</td>';
            } else {
                $second_group .= '<td class="d-none"></td>';
            }

            if ($flight_details['flight']['capacity_j'] != null) {
                $second_group .= '<td>J</td>';
            } elseif ($flight_details['flight']['capacity_c'] != null) {
                $second_group .= '<td>C</td>';
            } else {
                $second_group .= '<td class="d-none"></td>';
            }

            if ($flight_details['flight']['capacity_s'] != null) {
                $second_group .= '<td>S</td>';
            } elseif ($flight_details['flight']['capacity_w'] != null) {
                $second_group .= '<td>W</td>';
            } else {
                $second_group .= '<td class="d-none"></td>';
            }

            if ($flight_details['flight']['capacity_m'] != null) {
                $second_group .= '<td>M</td>';
            } elseif ($flight_details['flight']['capacity_y'] != null) {
                $second_group .= '<td>Y</td>';
            } elseif ($flight_details['airline']['flag_mvt_ldm'] == 1) {
                $second_group .= '<td>Y</td>';
            } else {
                $second_group .= '<td class="d-none"></td>';
            }

            $second_group .= '<td>Total</td>';
            $second_group .= '<td>INF</td></tr>';


            $second_group .= '<tr>';

            $second_group .= '<td class="text-nowrap">' . $flight_details['departure_airport']['iata_code'] . '-' . $flight_details['arrival_airport']['iata_code'] . '</td>';
            if ($flight_details['flight']['capacity_f'] != null) {
                $second_group .= '<td>' . $pax_a_booked . '</td>';
            } else {
                $second_group .= '<td class="d-none"></td>';
            }
            if ($flight_details['flight']['capacity_j'] != null) {
                $second_group .= '<td>' . $pax_c_booked . '</td>';
            } elseif ($flight_details['flight']['capacity_c'] != null) {
                $second_group .= '<td>' . $pax_c_booked . '</td>';
            } else {
                $second_group .= '<td class="d-none"></td>';
            }
            if ($flight_details['flight']['capacity_s'] != null) {
                $second_group .= '<td>' . $pax_w_booked . '</td>';
            } elseif ($flight_details['flight']['capacity_w'] != null) {
                $second_group .= '<td>' . $pax_w_booked . '</td>';
            } else {
                $second_group .= '<td class="d-none"></td>';
            }
            if ($flight_details['flight']['capacity_m'] != null) {
                $second_group .= '<td>' . $pax_y_booked . '</td>';
            } elseif ($flight_details['flight']['capacity_y'] != null) {
                $second_group .= '<td>' . $pax_y_booked . '</td>';
            } elseif ($flight_details['airline']['flag_mvt_ldm'] == 1) {
                $second_group .= '<td>' . $pax_y_booked . '</td>';
            } else {
                $second_group .= '<td class="d-none"></td>';
            }
            // $second_group .= '<td>' . $pax_a_booked . '</td>';
            // $second_group .= '<td>' . $pax_c_booked . '</td>';
            // $second_group .= '<td>' . $pax_w_booked . '</td>';
            // $second_group .= '<td>' . $pax_y_booked . '</td>';
            $second_group .= '<td>' .
                ((floatval($pax_a_booked ?? 0)) +
                    (floatval($pax_c_booked ?? 0)) +
                    (floatval($pax_w_booked ?? 0)) +
                    (floatval($pax_y_booked ?? 0))) .
                '</td>';
            $second_group .= '<td>' . $pax_inf_booked . '</td>';

            $second_group .= '</tr>';

            $second_group .= '</tbody></table>';

            $second_group = preg_replace('/\s+/', ' ', $second_group);
            $second_group = trim($second_group);
        }


        //Second group end

        //Third group begin
        $group_3 = "";
        $pax_a_actual = $request->pax_a_actual ?? null;
        $pax_c_actual = $request->pax_c_actual ?? null;
        $pax_w_actual = $request->pax_w_actual ?? null;
        $pax_y_actual = $request->pax_y_actual ?? null;
        $pax_inf_actual = $request->pax_inf_actual ?? null;
        $pax_jmp_actual = $request->pax_jmp_actual ?? null;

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
            $pax_a_actual = !empty($pax_a_actual) ? $pax_a_actual : $flight->pax_a_actual ?? '';
            $pax_c_actual = !empty($pax_c_actual) ? $pax_c_actual : $flight->pax_c_actual ?? '';
            $pax_w_actual = !empty($pax_w_actual) ? $pax_w_actual : $flight->pax_w_actual ?? '';
            $pax_y_actual = !empty($pax_y_actual) ? $pax_y_actual : $flight->pax_y_actual ?? '';
            $pax_inf_actual = !empty($pax_inf_actual) ? $pax_inf_actual : $flight->pax_inf_actual ?? '';
            $pax_jmp_actual = !empty($pax_jmp_actual) ? $pax_jmp_actual : $flight->pax_jmp_actual ?? '';

            $group_3 .= '<table class="table chat-table inline-table" style="width:47%">
                    <thead>
                        <tr>
                            <th colspan="8">Actual Pax</th>
                        </tr>
                    </thead><tbody><tr>';

            $group_3 .= '<th></th>';

            if ($flight_details['flight']['capacity_f'] != null) {
                $group_3 .= '<td>F</td>';
            } else {
                $group_3 .= '<td></td>';
            }

            if ($flight_details['flight']['capacity_j'] != null) {
                $group_3 .= '<td>J</td>';
            } elseif ($flight_details['flight']['capacity_c'] != null) {
                $group_3 .= '<td>C</td>';
            } else {
                $group_3 .= '<td></td>';
            }

            if ($flight_details['flight']['capacity_s'] != null) {
                $group_3 .= '<td>S</td>';
            } elseif ($flight_details['flight']['capacity_w'] != null) {
                $group_3 .= '<td>W</td>';
            } else {
                $group_3 .= '<td></td>';
            }

            if ($flight_details['flight']['capacity_m'] != null) {
                $group_3 .= '<td>M</td>';
            } elseif ($flight_details['flight']['capacity_y'] != null) {
                $group_3 .= '<td>Y</td>';
            } elseif ($flight_details['airline']['flag_mvt_ldm'] == 1) {
                $group_3 .= '<td>Y</td>';
            } else {
                $group_3 .= '<td></td>';
            }

            $group_3 .= '<td>Total</td>';
            $group_3 .= '<td>INF</td>';
            $group_3 .= '<td>JMP</td></tr>';


            $group_3 .= '<tr>';

            $group_3 .= '<td class="text-nowrap">' . $flight_details['departure_airport']['iata_code'] . '-' . $flight_details['arrival_airport']['iata_code'] . '</td>';
            $group_3 .= '<td>' . $pax_a_actual . '</td>';
            $group_3 .= '<td>' . $pax_c_actual . '</td>';
            $group_3 .= '<td>' . $pax_w_actual . '</td>';
            $group_3 .= '<td>' . $pax_y_actual . '</td>';
            $group_3 .= '<td>' .
                ((floatval($pax_a_actual ?? 0)) +
                    (floatval($pax_c_actual ?? 0)) +
                    (floatval($pax_w_actual ?? 0)) +
                    (floatval($pax_y_actual ?? 0))) .
                '</td>';
            $group_3 .= '<td>' . $pax_inf_actual . '</td>';
            $group_3 .= '<td>' . $pax_jmp_actual . '</td>';

            $group_3 .= '</tr>';

            $group_3 .= '</tbody></table>';

            $group_3 = preg_replace('/\s+/', ' ', $group_3);
            $group_3 = trim($group_3);
        }


        //Third group end

        //Group 4 begin
        $spvr_remarks = $request->spvr_remarks ?? null;

        $group_4 = "";
        if (count($ckin_staff_names) > 0 || count($gate_staff_names)  || count($gate_spvr_staff_names)  || count($spvr_names) || !empty($spvr_remarks)) {

            $ckin_staff_names = count($ckin_staff_names) > 0 ? $ckin_staff_names : $ckin_exist->ckin_staff_names ?? '';
            $ckin_staff_names_str = "";
            if (!empty($ckin_staff_names)) {
                if (gettype($ckin_staff_names) === 'string') {
                    $ckin_staff_names = json_decode($ckin_staff_names);
                }
                foreach ($ckin_staff_names as $key => $ckin_staff_name) {
                    $ckin_staff_names_str .= $ckin_staff_name . ', ';
                }
            }

            $gate_staff_names = count($gate_staff_names) > 0 ? $gate_staff_names : $ckin_exist->gate_staff_names ?? '';
            $gate_staff_names_str = "";
            if (!empty($gate_staff_names)) {
                if (gettype($gate_staff_names) === 'string') {
                    $gate_staff_names = json_decode($gate_staff_names);
                }
                foreach ($gate_staff_names as $key => $gate_staff_name) {
                    $gate_staff_names_str .= $gate_staff_name . ', ';
                }
            }

            $gate_spvr_staff_names = count($gate_spvr_staff_names) > 0 ? $gate_spvr_staff_names : $ckin_exist->gate_spvr_staff_names ?? '';
            $gate_spvr_staff_names_str = "";
            if (!empty($gate_spvr_staff_names)) {
                if (gettype($gate_spvr_staff_names) === 'string') {
                    $gate_spvr_staff_names = json_decode($gate_spvr_staff_names);
                }
                foreach ($gate_spvr_staff_names as $key => $gate_spvr_staff_name) {
                    $gate_spvr_staff_names_str .= $gate_spvr_staff_name . ', ';
                }
            }

            $spvr_names = count($spvr_names) > 0 ? $spvr_names : $ckin_exist->spvr_names ?? '';
            $spvr_names_str = "";
            if (!empty($spvr_names)) {
                if (gettype($spvr_names) === 'string') {
                    $spvr_names = json_decode($spvr_names);
                }
                foreach ($spvr_names as $key => $spvr_name) {
                    $spvr_names_str .= $spvr_name . ', ';
                }
            }

            $spvr_remarks =  !empty($spvr_remarks) ? $spvr_remarks : $ckin_exist->spvr_remark ?? '';

            $group_4 .= '<table class="table chat-table"><tbody>';

            if (!empty($ckin_staff_names_str)) {
                $group_4 .= '<tr>
                            <td>CKIN:</td>
                            <td>' . $ckin_staff_names_str . '</td>
                        </tr>';
            }

            if (!empty($gate_staff_names_str)) {
                $group_4 .= '<tr>
                            <td>GATE:</td>
                            <td>' . $gate_staff_names_str . '</td>
                        </tr>';
            }

            if (!empty($gate_spvr_staff_names_str)) {
                $group_4 .= '<tr>
                            <td>GATE SPVR:</td>
                            <td>' . $gate_spvr_staff_names_str . '</td>
                        </tr>';
            }

            if (!empty($spvr_names_str)) {
                $group_4 .= '<tr>
                            <td>SPVR:</td>
                            <td>' . $spvr_names_str . '</td>
                        </tr>';
            }

            if (!empty($spvr_remarks)) {
                $group_4 .= '<tr>
                            <td>SPVR Remarks:</td>
                            <td>' . $spvr_remarks . '</td>
                        </tr>';
            }

            $group_4 .= '</tbody></table>';

            $group_4 = preg_replace('/\s+/', ' ', $group_4);
            $group_4 = trim($group_4);
        }
        //Group 4 end

        //Group 5 begin
        $group_5 = "";
        $ckin_secured = isset($request->ckin_secured) ? $request->ckin_secured : '';
        $secured_gate = isset($request->secured_gate) ? $request->secured_gate : '';
        $ckin_desk_no = isset($request->ckin_desk_no) ? $request->ckin_desk_no : '';
        $ckin_desk_used = isset($request->ckin_desk_used) ? $request->ckin_desk_used : '';
        $ckin_opened = isset($request->ckin_opened) ? $request->ckin_opened : '';
        $ckin_closed = isset($request->ckin_closed) ? $request->ckin_closed : '';
        $bdg_gate_opened = isset($request->bdg_gate_opened) ? $request->bdg_gate_opened : '';
        $bdg_gate_started = isset($request->bdg_gate_started) ? $request->bdg_gate_started : '';
        $bdg_gate_completed = isset($request->bdg_gate_completed) ? $request->bdg_gate_completed : '';
        $bdg_gate_closed = isset($request->bdg_gate_closed) ? $request->bdg_gate_closed : '';

        if (
            !empty($ckin_secured) ||
            !empty($secured_gate) ||
            !empty($ckin_desk_no) ||
            !empty($ckin_desk_used) ||
            !empty($ckin_opened) ||
            !empty($ckin_closed) ||
            !empty($bdg_gate_opened) ||
            !empty($bdg_gate_started) ||
            !empty($bdg_gate_completed) ||
            !empty($bdg_gate_closed)
        ) {
            $ckin_secured = !empty($ckin_secured) && ($ckin_secured == 'on') ? 'yes' : $ckin_exist->secured_at_ckin ?? null;
            $secured_gate = !empty($secured_gate) && ($secured_gate == 'on') ? 'yes' : $ckin_exist->secured_at_gate ?? null;
            $ckin_desk_no = !empty($ckin_desk_no) ? $ckin_desk_no : $ckin_exist->desk_no ?? null;
            $ckin_desk_used = !empty($ckin_desk_used) ? $ckin_desk_used : $ckin_exist->desk_used ?? null;
            $ckin_opened = !empty($ckin_opened) ? $ckin_opened : $ckin_exist->ckin_opened ?? null;
            $ckin_closed = !empty($ckin_closed) ? $ckin_closed : $ckin_exist->ckin_closed ?? null;
            $bdg_gate_opened = !empty($bdg_gate_opened) ? $bdg_gate_opened : $ckin_exist->gate_opened ?? null;
            $bdg_gate_started = !empty($bdg_gate_started) ? $bdg_gate_started : $ckin_exist->bdg_started ?? null;
            $bdg_gate_completed = !empty($bdg_gate_completed) ? $bdg_gate_completed : $ckin_exist->bdg_completed ?? null;
            $bdg_gate_closed = !empty($bdg_gate_closed) ? $bdg_gate_closed : $ckin_exist->gate_closed ?? null;

            $group_5 .= '<table class="table chat-table">
                        <tbody>
                            <tr>
                                <td class="fs-9 w-200px">ALL MATERIAL SECURED AT CKIN:</td><td class="fs-9">' . $ckin_secured . '</td>
                                 </tr>
                            <tr>
                                <td class="fs-9 w-200px">CKIN DESKS NO:</td><td class="fs-9">' . $ckin_desk_no . '</td>

                                 </tr>
                            <tr>
                                <td class="fs-9 w-200px">CKIN OPENED:</td><td class="fs-9">' . $ckin_opened . '</td>
                                 </tr>
                            <tr>
                                <td class="fs-9 w-200px">CKIN CLOSED:</td><td class="fs-9">' . $ckin_closed . '</td>
                                 </tr>
                            <tr>
                                <td class="fs-9 w-200px">BDG GATE OPENED:</td><td class="fs-9">' . $bdg_gate_opened . '</td>
                            </tr>
                            <tr>
                                <td class="fs-9 w-200px">ALL MATERIAL SECURED AT GATE:</td><td class="fs-9">' . $secured_gate . '</td>
                                 </tr>
                            <tr>
                                <td class="fs-9 w-200px">NO OF CKIN DESKS USED:</td><td class="fs-9">' . $ckin_desk_used . '</td>
                                 </tr>
                            <tr>
                                <td class="fs-9 w-200px">BDG STARTED:</td><td class="fs-9">' . $bdg_gate_started . '</td>
                                 </tr>
                            <tr>
                                <td class="fs-9 w-200px">BDG COMPLETED:</td><td class="fs-9">' . $bdg_gate_completed . '</td>
                                 </tr>
                            <tr>
                                <td class="fs-9 w-200px">BDG GATE CLOSED:</td><td class="fs-9">' . $bdg_gate_closed . '</td>
                            </tr>
                        </tbody>
                    </table>';

            $group_5 = preg_replace('/\s+/', ' ', $group_5);
            $group_5 = trim($group_5);
        }




        //Group 5 end

        //Group 6 begin
        $group_6 = "";
        if (!is_null($request->gate)) {
            $flight->gate = $request->gate;
        }

        if (!is_null($request->stand_ci)) {
            $flight->pos = $request->stand_ci;
        }

        if (!is_null($request->baggage_belt_ci)) {
            $flight->baggage = $request->baggage_belt_ci;
        }

        $gate = isset($request->gate) ? $request->gate : '';
        $stand_ci = isset($request->stand_ci) ? $request->stand_ci : '';
        $baggage_belt_ci = isset($request->baggage_belt_ci) ? $request->baggage_belt_ci : '';
        if (!empty($gate) || !empty($stand_ci) || !empty($baggage_belt_ci)) {
            $gate = !empty($gate) ? $gate : $flight->gate;
            $stand_ci = !empty($stand_ci) ? $stand_ci : $flight->pos;
            $baggage_belt_ci = !empty($baggage_belt_ci) ? $baggage_belt_ci : $flight->baggage;
            $group_6 .= '<table class="table chat-table w-25 inline-table me-3 mb-3">
                        <thead>
                            <tr>
                                <th>GATE</th>
                                <th>STAND</th>
                                <th class="text-nowrap">BAGGAGE BELT</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                          <td>' . $gate . '</td>
                          <td>' . $stand_ci . '</td>
                          <td>' . $baggage_belt_ci . '</td>
                        </tr>
                        </tbody>
                    </table>';

            $group_6 = preg_replace('/\s+/', ' ', $group_6);
            $group_6 = trim($group_6);
        }


        //Group 6 end

        //Group 7 begin
        $group_7 = "";

        $flight_special = isset($request->flight_special) ? $request->flight_special : "";
        $flight_booking_status = isset($request->flight_booking_status) ? $request->flight_booking_status : "";
        $flight_schedule_info = isset($request->flight_schedule_info) ? $request->flight_schedule_info : "";
        $flight_docs_check = isset($request->flight_docs_check) ? $request->flight_docs_check : "";
        $flight_ramp = isset($request->flight_ramp) ? $request->flight_ramp : "";
        $flight_other = isset($request->flight_other) ? $request->flight_other : "";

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


        if (
            !empty($flight_special) || !empty($flight_schedule_info) || !empty($flight_booking_status) ||
            !empty($flight_docs_check) || !empty($flight_ramp) || !empty($flight_other)
        ) {

            $flight_special = isset($request->flight_special) ? $request->flight_special : $flight->flight_special;
            $flight_booking_status = isset($request->flight_booking_status) ? $request->flight_booking_status : $flight->flight_booking_status;
            $flight_schedule_info = isset($request->flight_schedule_info) ? $request->flight_schedule_info : $flight->flight_schedule_info;
            $flight_docs_check = isset($request->flight_docs_check) ? $request->flight_docs_check : $flight->flight_docs_check;
            $flight_ramp = isset($request->flight_ramp) ? $request->flight_ramp : $flight->flight_ramp;
            $flight_other = isset($request->flight_other) ? $request->flight_other : $flight->flight_other;

            $group_7 .= '<table class="table chat-table">
                    <thead>
                        <tr>
                            <th>Flight Briefing</th>
                        </tr>
                    </thead>
                <tbody>';

            if (!empty($flight_special)) {
                $group_7 .= '
                    <tr>
                        <td>SPECIALS:</td>
                    </tr>
                    <tr>
                        <td><div class="border">' . $flight_special . '</div></td>
                    </tr>';
            }

            if (!empty($flight_booking_status)) {
                $group_7 .= '
                    <tr>
                        <td>BOOKING STATUS:</td>
                    </tr>
                    <trc>
                        <td><div class="border">' . $flight_booking_status . '</div></td>
                    </tr>';
            }

            if (!empty($flight_schedule_info)) {
                $group_7 .= '
                    <tr>
                        <td>SCHEDULE INFO:</td>
                    </tr>
                    <tr>
                        <td><div class="border">' . $flight_schedule_info . '</div></td>
                    </tr>';
            }

            if (!empty($flight_docs_check)) {
                $group_7 .= '
                    <tr>
                        <td>DOCS CHECK:</td>
                    </tr>
                    <tr>
                        <td><div class="border">' . $flight_docs_check . '</div></td>
                    </tr>';
            }

            if (!empty($flight_ramp)) {
                $group_7 .= '
                    <tr>
                        <td>RAMP (SPECIAL):</td>
                    </tr>
                    <tr>
                        <td><div class="border">' . $flight_ramp . '</div></td>
                    </tr>';
            }

            if (!empty($flight_other)) {
                $group_7 .= '
                    <tr>
                        <td>OTHERS:</td>
                    </tr>
                    <tr>
                        <td><div class="border">' . $flight_other . '</div></td>
                    </tr>';
            }

            $group_7 .= '</tbody></table>';

            $group_7 = preg_replace('/\s+/', ' ', $group_7);
            $group_7 = trim($group_7);
        }
        //Group 7 end


        //Group 8 begin
        $group_8 = "";
        $pax_adults_actual = $request->pax_adults_actual ?? null;
        $pax_m_actual = $request->pax_m_actual ?? null;
        $pax_f_actual = $request->pax_f_actual ?? null;
        $pax_ch_actual = $request->pax_ch_actual ?? null;
        $pax_inf_actual_pax = $request->pax_inf_actual_pax ?? null;
        $pax_type_jmp = $request->pax_type_jmp ?? null;

        if (!is_null($pax_adults_actual) && $pax_adults_actual !== '-') {
            $flight->pax_adults_actual = $pax_adults_actual;
        }
        if (!is_null($pax_m_actual) && $pax_m_actual !== '-') {
            $flight->pax_m_actual = $pax_m_actual;
        }
        if (!is_null($pax_f_actual) && $pax_f_actual !== '-') {
            $flight->pax_f_actual = $pax_f_actual;
        }
        if (!is_null($pax_ch_actual) && $pax_ch_actual !== '-') {
            $flight->pax_ch_actual = $pax_ch_actual;
        }
        if (!is_null($pax_inf_actual_pax) && $pax_inf_actual_pax !== '-') {
            $flight->pax_inf_actual = $pax_inf_actual_pax;
        }
        if (!is_null($pax_type_jmp) && $pax_type_jmp !== '-') {
            $flight->pax_jmp_actual = $pax_type_jmp;
        }


        if (
            !empty($pax_adults_actual) || !empty($pax_m_actual) || !empty($pax_f_actual) ||
            !empty($pax_ch_actual) || !empty($pax_inf_actual_pax) || !empty($pax_type_jmp)
        ) {

            $pax_adults_actual = $pax_adults_actual ?? $flight->pax_adults_actual;
            $pax_m_actual = $pax_m_actual ?? $flight->pax_m_actual;
            $pax_f_actual = $pax_f_actual ?? $flight->pax_f_actual;
            $pax_ch_actual = $pax_ch_actual ?? $flight->pax_ch_actual;
            $pax_inf_actual_pax = $pax_inf_actual_pax ?? $flight->pax_inf_actual;
            $pax_type_jmp = $pax_type_jmp ?? $flight->pax_jmp_actual;


            $group_8 .= '<table class="table chat-table me-3 inline-table mb-3" style="width:48%">
                    <thead>
                        <tr>
                            <th colspan="8">Pax Type</th>
                        </tr>
                    </thead><tbody>';

            $group_8 .= '<tr>';

            $group_8 .= '<td></td>';
            $group_8 .= '<td>A</td>';
            $group_8 .= '<td>M</td>';
            $group_8 .= '<td>F</td>';
            $group_8 .= '<td>C</td>';
            $group_8 .= '<td>Total</td>';
            $group_8 .= '<td>INF</td>';
            $group_8 .= '<td>JMP</td>';

            $group_8 .= '</tr>';


            $group_8 .= '<tr>';

            $group_8 .= '<td class="text-nowrap">' . $flight_details['departure_airport']['iata_code'] . '-' . $flight_details['arrival_airport']['iata_code'] . '</td>';
            $group_8 .= '<td>' . $pax_adults_actual . '</td>';
            $group_8 .= '<td>' . $pax_m_actual . '</td>';
            $group_8 .= '<td>' . $pax_f_actual . '</td>';
            $group_8 .= '<td>' . $pax_ch_actual . '</td>';
            $group_8 .= '<td>' .
                ((floatval($pax_adults_actual ?? 0)) +
                    (floatval($pax_m_actual ?? 0)) +
                    (floatval($pax_f_actual ?? 0)) +
                    (floatval($pax_ch_actual ?? 0))) .
                '</td>';
            $group_8 .= '<td>' . $pax_inf_actual_pax . '</td>';
            $group_8 .= '<td>' . $pax_type_jmp . '</td>';

            $group_8 .= '</tr>';

            $group_8 .= '</tbody></table>';

            $group_8 = preg_replace('/\s+/', ' ', $group_8);
            $group_8 = trim($group_8);
        }
        //Group 8 end

        //Group 9 begin
        // Save Zone Seating Data
        $seatAreas = [
            'oa' => $request->oa ? $request->oa : $zone_exist->oa ?? null,
            'ob' => $request->ob ? $request->ob : $zone_exist->ob ?? null,
            'oc' => $request->oc ? $request->oc : $zone_exist->oc ?? null,
            'od' => $request->od ? $request->od : $zone_exist->od ?? null,
            'oe' => $request->oe ? $request->oe : $zone_exist->oe ?? null,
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

        $group_9 = "";

        $oa = $request->oa ?? null;
        $ob = $request->ob ?? null;
        $oc = $request->oc ?? null;
        $od = $request->od ?? null;
        $oe = $request->oe ?? null;

        if (!empty($oa) || !empty($ob) || !empty($oc) || !empty($od) || !empty($oe)) {
            $oa = isset($request->oa) ? $request->oa : $zone_exist->oa;
            $ob = isset($request->ob) ? $request->ob : $zone_exist->ob;
            $oc = isset($request->oc) ? $request->oc : $zone_exist->oc;
            $od = isset($request->od) ? $request->od : $zone_exist->od;
            $oe = isset($request->oe) ? $request->oe : $zone_exist->oe;

            $group_9 .= '<table class="table chat-table inline-table me-3 mb-3" style="width:48%">
                    <thead>
                        <tr>
                            <th colspan="7">Zone Seating</th>
                        </tr>
                    </thead><tbody>';

            $group_9 .= '<tr>';

            $group_9 .= '<td class="ps-0"></td>';
            $group_9 .= '<td class="ps-0">OA</td>';
            $group_9 .= '<td class="ps-0">OB</td>';
            $group_9 .= '<td class="ps-0">OC</td>';
            $group_9 .= '<td class="ps-0">OD</td>';
            $group_9 .= '<td class="ps-0">OE</td>';
            $group_9 .= '<td class="ps-0">Total</td>';

            $group_9 .= '</tr>';


            $group_9 .= '<tr>';

            $group_9 .= '<td class="ps-0 text-nowrap">' . $flight_details['departure_airport']['iata_code'] . '-' . $flight_details['arrival_airport']['iata_code'] . '</td>';
            $group_9 .= '<td class="ps-0">' . $oa . '</td>';
            $group_9 .= '<td class="ps-0">' . $ob . '</td>';
            $group_9 .= '<td class="ps-0">' . $oc . '</td>';
            $group_9 .= '<td class="ps-0">' . $od . '</td>';
            $group_9 .= '<td class="ps-0">' . $oe . '</td>';
            $group_9 .= '<td class="ps-0">' .
                ((floatval($oa ?? 0)) +
                    (floatval($ob ?? 0)) +
                    (floatval($oc ?? 0)) +
                    (floatval($od ?? 0)) +
                    (floatval($oe ?? 0))) .
                '</td>';

            $group_9 .= '</tr>';

            $group_9 .= '</tbody></table>';

            $group_9 = preg_replace('/\s+/', ' ', $group_9);
            $group_9 = trim($group_9);
        }
        //Group 9 end

        //Group 10 begin
        $group_10 = "";


        $cargo = isset($request->cargo) ? $request->cargo : "";
        $cargo_pcs = isset($request->cargo_pcs) ? $request->cargo_pcs : "";
        $baggage = isset($request->baggage) ? $request->baggage : "";
        $baggage_pcs = isset($request->baggage_pcs) ? $request->baggage_pcs : "";
        $mail = isset($request->mail) ? $request->mail : "";
        $mail_pcs = isset($request->mail_pcs) ? $request->mail_pcs : "";
        $eic = isset($request->eic) ? $request->eic : "";
        $eic_pcs = isset($request->eic_pcs) ? $request->eic_pcs : "";
        $transit = isset($request->transit) ? $request->transit : "";
        $transit_pcs = isset($request->transit_pcs) ? $request->transit_pcs : "";

        if (
            !empty($cargo) || !empty($cargo_pcs) || !empty($baggage) ||
            !empty($baggage_pcs) || !empty($mail) || !empty($mail_pcs) || !empty($eic)
            || !empty($eic_pcs) || !empty($transit) || !empty($transit_pcs)
        ) {

            $cargo_pcs = isset($request->cargo_pcs) ? $request->cargo_pcs : $flight->cargo_pcs ?? null;
            $flight->cargo_pcs = $cargo_pcs;

            $cargo = isset($request->cargo) ? $request->cargo : $flight->cargo ?? null;
            $flight->cargo = $cargo;

            $baggage_pcs = isset($request->baggage_pcs) ? $request->baggage_pcs : $flight->baggage_pcs ?? null;
            $flight->baggage_pcs = $baggage_pcs;

            $baggage = isset($request->baggage) ? $request->baggage : $flight->baggage ?? null;
            $flight->baggage = $baggage;

            $mail_pcs = isset($request->mail_pcs) ? $request->mail_pcs : $flight->mail_pcs ?? null;
            $flight->mail_pcs = $mail_pcs;

            $mail = isset($request->mail) ? $request->mail : $flight->mail ?? null;
            $flight->mail = $mail;

            $eic_pcs = isset($request->eic_pcs) ? $request->eic_pcs : $flight->eic_pcs ?? null;
            $flight->eic_pcs = $eic_pcs;

            $eic = isset($request->eic) ? $request->eic : $flight->eic ?? null;
            $flight->eic = $eic;

            $transit_pcs = isset($request->transit_pcs) ? $request->transit_pcs : $flight->transit_pcs ?? null;
            $flight->transit_pcs = $transit_pcs;

            $transit = isset($request->transit) ? $request->transit : $flight->transit ?? null;
            $flight->transit = $transit;

            $group_10 .= '<table class="table chat-table mb-0">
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

            $group_10 .= '<td></td>';
            $group_10 .= '<td>PCS</td>';
            $group_10 .= '<td>WT</td>';
            $group_10 .= '<td>PCS</td>';
            $group_10 .= '<td>WT</td>';
            $group_10 .= '<td>PCS</td>';
            $group_10 .= '<td>WT</td>';
            $group_10 .= '<td>PCS</td>';
            $group_10 .= '<td>WT</td>';
            $group_10 .= '<td>PCS</td>';
            $group_10 .= '<td>WT</td>';
            $group_10 .= '<td>Total</td>';

            $group_10 .= '</tr>';


            $group_10 .= '<tr>';

            $group_10 .= '<td class="text-nowrap">' . $flight_details['departure_airport']['iata_code'] . '-' . $flight_details['arrival_airport']['iata_code'] . '</td>';
            $group_10 .= '<td>' . $cargo_pcs . '</td>';
            $group_10 .= '<td>' . $cargo . '</td>';
            $group_10 .= '<td>' . $baggage_pcs . '</td>';
            $group_10 .= '<td>' . $baggage . '</td>';
            $group_10 .= '<td>' . $mail_pcs . '</td>';
            $group_10 .= '<td>' . $mail . '</td>';
            $group_10 .= '<td>' . $eic_pcs . '</td>';
            $group_10 .= '<td>' . $eic . '</td>';
            $group_10 .= '<td>' . $transit_pcs . '</td>';
            $group_10 .= '<td>' . $transit . '</td>';

            $total = (
                floatval(str_replace(',', '', $cargo_pcs ?? 0)) +
                floatval(str_replace(',', '', $cargo ?? 0)) +
                floatval(str_replace(',', '', $baggage_pcs ?? 0)) +
                floatval(str_replace(',', '', $baggage ?? 0)) +
                floatval(str_replace(',', '', $mail_pcs ?? 0)) +
                floatval(str_replace(',', '', $mail ?? 0)) +
                floatval(str_replace(',', '', $eic_pcs ?? 0)) +
                floatval(str_replace(',', '', $eic ?? 0)) +
                floatval(str_replace(',', '', $transit_pcs ?? 0)) +
                floatval(str_replace(',', '', $transit ?? 0))
            );


            $formatted_total = number_format($total);


            $group_10 .= '<td>' . $formatted_total . '</td>';


            $group_10 .= '</tr>';

            $group_10 .= '</tbody></table>';

            $group_10 = preg_replace('/\s+/', ' ', $group_10);
            $group_10 = trim($group_10);
        }
        //Group 10 end

        // Group 11 Start
        $group_11 = "";
        $baggage_ckin_pcs = isset($request->baggage_ckin_pcs) ? $request->baggage_ckin_pcs : "";
        $baggage_ckin_wt = isset($request->baggage_ckin_wt) ? $request->baggage_ckin_wt : "";
        $baggage_gate_pcs = isset($request->baggage_gate_pcs) ? $request->baggage_gate_pcs : "";
        $baggage_gate_wt = isset($request->baggage_gate_wt) ? $request->baggage_gate_wt : "";

        if (
            !empty($baggage_ckin_pcs) || !empty($baggage_ckin_wt)
            || !empty($baggage_gate_pcs) || !empty($baggage_gate_wt)
        ) {
            $baggage_ckin_pcs = !empty($baggage_ckin_pcs) ? $this->highlightChanges($ckin_exist->baggage_ckin_pcs ?? '', $baggage_ckin_pcs) : ($ckin_exist->baggage_ckin_pcs ?? null);
            $baggage_ckin_wt = !empty($baggage_ckin_wt) ? $this->highlightChanges($ckin_exist->baggage_ckin_wt ?? '', $baggage_ckin_wt) : ($ckin_exist->baggage_ckin_wt ?? null);
            $baggage_gate_pcs = !empty($baggage_gate_pcs) ? $this->highlightChanges($ckin_exist->baggage_gate_pcs ?? '', $baggage_gate_pcs) : ($ckin_exist->baggage_gate_pcs ?? null);
            $baggage_gate_wt = !empty($baggage_gate_wt) ? $this->highlightChanges($ckin_exist->baggage_gate_wt ?? '', $baggage_gate_wt) : ($ckin_exist->baggage_gate_wt ?? null);

            $group_11 .= '<table class="table chat-table inline-table w-25 me-3 mb-3">
                    <thead>
                        <tr>
                            <th colspan="2" class="text-center text-nowrap">BAGGAGE AT CKIN</th>
                            <th colspan="2" class="text-center text-nowrap">BAGGAGE AT GATE</th>
                        </tr>
                    </thead><tbody>';
            $group_11 .= '<tr>';

            $group_11 .= '<td>PCS</td>';
            $group_11 .= '<td>WT</td>';
            $group_11 .= '<td>PCS</td>';
            $group_11 .= '<td>WT</td>';


            $group_11 .= '<tr>';

            $group_11 .= '<td>' . $baggage_ckin_pcs . '</td>';
            $group_11 .= '<td>' . $baggage_ckin_wt . '</td>';
            $group_11 .= '<td>' . $baggage_gate_pcs . '</td>';
            $group_11 .= '<td>' . $baggage_gate_wt . '</td>';

            $group_11 .= '</tr>';

            $group_11 .= '</tbody></table>';

            $group_11 = preg_replace('/\s+/', ' ', $group_11);
            $group_11 = trim($group_11);
        }

        // Group 11 end

        $cateringMeals = [
            'std_meal_c' => $request->std_meal_c ? $request->std_meal_c : $catering_exist->std_meal_c ?? null,
            'std_meal_f' => $request->std_meal_f ? $request->std_meal_f : $catering_exist->std_meal_f ?? null,
            'std_meal_w' => $request->std_meal_w ? $request->std_meal_w : $catering_exist->std_meal_w ?? null,
            'std_meal_y' => $request->std_meal_y ? $request->std_meal_y : $catering_exist->std_meal_y ?? null,
            'std_meal_inf' => $request->std_meal_inf ? $request->std_meal_inf : $catering_exist->std_meal_inf ?? null,
            'spcl_meal_c' => $request->spcl_meal_c ? $request->spcl_meal_c : $catering_exist->spcl_meal_c ?? null,
            'spcl_meal_f' => $request->spcl_meal_f ? $request->spcl_meal_f : $catering_exist->spcl_meal_f ?? null,
            'spcl_meal_w' => $request->spcl_meal_w ? $request->spcl_meal_w : $catering_exist->spcl_meal_w ?? null,
            'spcl_meal_y' => $request->spcl_meal_y ? $request->spcl_meal_y : $catering_exist->spcl_meal_y ?? null,
            'spcl_meal_inf' => $request->spcl_meal_inf ? $request->spcl_meal_inf : $catering_exist->spcl_meal_inf ?? null,
        ];


        $cateringData = [
            'flight_id' => $flight_id,
        ];

        foreach ($cateringMeals as $key => $value) {
            if (!is_null($value) && $value != '-') {
                $cateringData[$key] = $value;
            }
        }

        Catering::updateOrCreate(
            ['flight_id' => $flight_id], // Search by flight_id
            $cateringData               // Data to save or update
        );

        // Group 12 Start

        $group_12 = "";

        $std_meal_c = $request->std_meal_c ?? null;
        $std_meal_f = $request->std_meal_f ?? null;
        $std_meal_w = $request->std_meal_w ?? null;
        $std_meal_y = $request->std_meal_y ?? null;
        $std_meal_inf = $request->std_meal_inf ?? null;

        $spcl_meal_c = $request->spcl_meal_c ?? null;
        $spcl_meal_f = $request->spcl_meal_f ?? null;
        $spcl_meal_w = $request->spcl_meal_w ?? null;
        $spcl_meal_y = $request->spcl_meal_y ?? null;
        $spcl_meal_inf = $request->spcl_meal_inf ?? null;


        if (
            !is_null($std_meal_c) || !is_null($std_meal_f) || !is_null($std_meal_w) || !is_null($std_meal_y) || !is_null($std_meal_inf)
            || !is_null($spcl_meal_c) || !is_null($spcl_meal_f) || !is_null($spcl_meal_w) || !is_null($spcl_meal_y) || !is_null($spcl_meal_inf)
        ) {

            $std_meal_c = !empty($std_meal_c) ? $std_meal_c : $catering_exist->std_meal_c ?? '';
            $std_meal_f = !empty($std_meal_f) ? $std_meal_f : $catering_exist->std_meal_f ?? '';
            $std_meal_w = !empty($std_meal_w) ? $std_meal_w : $catering_exist->std_meal_w ?? '';
            $std_meal_y = !empty($std_meal_y) ? $std_meal_y : $catering_exist->std_meal_y ?? '';
            $std_meal_inf = !empty($std_meal_inf) ? $std_meal_inf : $catering_exist->std_meal_inf ?? '';

            $spcl_meal_c = !empty($spcl_meal_c) ? $spcl_meal_c : $catering_exist->spcl_meal_c ?? '';
            $spcl_meal_f = !empty($spcl_meal_f) ? $spcl_meal_f : $catering_exist->spcl_meal_f ?? '';
            $spcl_meal_w = !empty($spcl_meal_w) ? $spcl_meal_w : $catering_exist->spcl_meal_w ?? '';
            $spcl_meal_y = !empty($spcl_meal_y) ? $spcl_meal_y : $catering_exist->spcl_meal_y ?? '';
            $spcl_meal_inf = !empty($spcl_meal_inf) ? $spcl_meal_inf : $catering_exist->spcl_meal_inf ?? '';


            $group_12 .= '<table class="table chat-table">
                    <thead>
                        <tr>
                            <th colspan="7">CATERING</th>
                        </tr>
                    </thead><tbody><tr>';

            $group_12 .= '<th></th>';

            if ($flight_details['flight']['capacity_f'] != null) {
                $group_12 .= '<td>F</td>';
            } else {
                $group_12 .= '<td></td>';
            }

            if ($flight_details['flight']['capacity_j'] != null) {
                $group_12 .= '<td>J</td>';
            } elseif ($flight_details['flight']['capacity_c'] != null) {
                $group_12 .= '<td>C</td>';
            } else {
                $group_12 .= '<td></td>';
            }

            if ($flight_details['flight']['capacity_s'] != null) {
                $group_12 .= '<td>S</td>';
            } elseif ($flight_details['flight']['capacity_w'] != null) {
                $group_12 .= '<td>W</td>';
            } else {
                $group_12 .= '<td></td>';
            }

            if ($flight_details['flight']['capacity_m'] != null) {
                $group_12 .= '<td>M</td>';
            } elseif ($flight_details['flight']['capacity_y'] != null) {
                $group_12 .= '<td>Y</td>';
            } elseif ($flight_details['airline']['flag_mvt_ldm'] == 1) {
                $group_12 .= '<td>Y</td>';
            } else {
                $group_12 .= '<td></td>';
            }

            $group_12 .= '<td>Total</td>';
            $group_12 .= '<td>INF</td></tr>';


            $group_12 .= '<tr>';

            $stdmeal = "STD MEAL";

            $group_12 .= '<td>' . $stdmeal . '</td>';
            $group_12 .= '<td>' . $std_meal_f  . '</td>';
            $group_12 .= '<td>' . $std_meal_c . '</td>';
            $group_12 .= '<td>' . $std_meal_w . '</td>';
            $group_12 .= '<td>' . $std_meal_y . '</td>';
            $total_meals = (floatval($std_meal_c ?? 0)) +
                (floatval($std_meal_f ?? 0)) +
                (floatval($std_meal_w ?? 0)) +
                (floatval($std_meal_y ?? 0));

            $group_12 .= '<td>' . ($total_meals > 0 ? $total_meals : '') . '</td>';
            $group_12 .= '<td>' . $spcl_meal_inf . '</td>';

            $group_12 .= '</tr>';

            $group_12 .= '<tr>';

            $spclmeal = "SPCL MEAL";

            $group_12 .= '<td>' . $spclmeal . '</td>';
            $group_12 .= '<td>' . $spcl_meal_f . '</td>';
            $group_12 .= '<td>' . $spcl_meal_c . '</td>';
            $group_12 .= '<td>' . $spcl_meal_w . '</td>';
            $group_12 .= '<td>' . $spcl_meal_y . '</td>';
            $total_meals = (floatval($spcl_meal_c ?? 0)) +
                (floatval($spcl_meal_f ?? 0)) +
                (floatval($spcl_meal_w ?? 0)) +
                (floatval($spcl_meal_y ?? 0));

            $group_12 .= '<td>' . ($total_meals > 0 ? $total_meals : '') . '</td>';
            $group_12 .= '<td>' . $spcl_meal_inf . '</td>';

            $group_12 .= '</tr>';

            $group_12 .= '</tbody></table>';

            $group_12 = preg_replace('/\s+/', ' ', $group_12);
            $group_12 = trim($group_12);
        }
        //Group 12 end


        $flight->save();
        if (!empty($group_first) || !empty($second_group) || !empty($group_3) || !empty($group_4) || !empty($group_5) || !empty($group_6) || !empty($group_7) || !empty($group_8) || !empty($group_9) || !empty($group_10) || !empty($group_11) || !empty($group_12)) {
            $data = [
                'flight_id' => $request->flight_id,
                'sender_id' => Auth::user()->id,
                'other' => "<div class='rounded'>$group_first$second_group$group_3$group_4$group_5$group_7$group_11$group_6$group_8$group_9$group_10$group_12</div>",
                'message_from' => 'CHECK IN'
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
        }

        $notifier->notify($chat);

        return response()->json(['flight_id' => $flight_id]);
    }

    public function get_chat(Request $request, FlightChatNotifier $notifier)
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

    public function chat_send(Request $request, FlightChatNotifier $notifier)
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
        $notifier->notify($chat);

        return response()->json(['message' => 'Chat sent successfully']);
    }

    public function attach_send(Request $request,FlightChatNotifier $notifier)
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

            $notifier->notify($chat);
        }
        return response()->json(['message' => 'Chat sent successfully',]);
    }

    public function get_attach(Request $request)
    {
        $flight_id = $request->flight_id;
        // $attachments = Chat::where('flight_id', $flight_id)->orderBy('created_at')->pluck('attachment');
        $chat_flight = Chat::with('user')->where('flight_id', $flight_id)->orderBy('created_at')->get();
        return view('pages.apps.flight-comms.pic', compact('chat_flight'));
    }

    public function ssr_save(Request $request, FlightChatNotifier $notifier)
    {
        $flight_id = $request->flight_id;
        $ssrFields = $request->ssr_fields;
        if (isset($ssrFields) && count($ssrFields) > 0) {
            ChatSsr::where('flight_id', $flight_id)->delete();
            $group = '';

            $group .= '
            <table class="table chat-table">
                <thead>
                    <tr>
                        <th>SSR Name</th>
                        <th>SSR Value</th>
                    </tr>
                </thead>
                <tbody>';

            foreach ($ssrFields as $key => $ssr) {
                $data = [
                    'flight_id' => $flight_id,
                    'ssr_name' => $key,
                    'ssr_value' => $ssr,
                ];

                if (!empty($ssr)) {
                    $group .= '<tr>
                        <td>' . $key . '</td>
                        <td>' . $ssr . '</td>
                    </tr>';
                    ChatSsr::create($data);
                }
            }


            $group .= '</tbody>
            </table>';

            $group = preg_replace('/\s+/', ' ', $group);
            $group = trim($group);

            $data = [
                'flight_id' => $flight_id,
                'sender_id' => Auth::id(),
                'other' => "<div class='rounded'>$group</div>",
                'message_from' => 'SSR',
            ];

            $chat = Chat::create($data);

            if ($chat) {
                $recipients = User::where('id', '!=', Auth::id())->pluck('id');
                foreach ($recipients as $recipient_id) {
                    ChatRecipient::create([
                        'chat_id' => $chat->id,
                        'recipient_id' => $recipient_id,
                    ]);
                }
            }
        }

        $notifier->notify($chat);

        return response()->json(['status' => 'success']);
    }

    public function arr_save(Request $request,FlightChatNotifier $notifier)
    {

        $flight_id = $request->flight_id;

        $arr_exist = Arr::where('flight_id', $flight_id)->first();

        $group = "";

        $lofo = isset($request->lofo) ? ' ' . $request->lofo : ' ';
        $lofo_remarks = isset($request->lofo_remarks) ? ' ' . $request->lofo_remarks : ' ';
        $start_time = isset($request->start_time) ? ' ' . $request->start_time : ' ';
        $end_time = isset($request->end_time) ? ' ' . $request->end_time : ' ';
        $mhb_ahl = isset($request->mhb_ahl) ? ' ' . $request->mhb_ahl : ' ';
        $ohd = isset($request->ohd) ? ' ' . $request->ohd : ' ';
        $dpr = isset($request->dpr) ? ' ' . $request->dpr : ' ';

        if (
            !empty($lofo) || !empty($lofo_remarks) || !empty($start_time) || !empty($end_time)
            || !empty($mhb_ahl) || !empty($ohd) || !empty($ohd)
        ) {
            $lofo = !empty($lofo) ? $lofo : $arr_exist->lofo;
            $lofo_remarks = !empty($lofo_remarks) ? $lofo_remarks : $arr_exist->lofo_remarks;
            $start_time = !empty($start_time) ? $start_time : $arr_exist->start_time;
            $end_time = !empty($end_time) ? $end_time : $arr_exist->end_time;
            $mhb_ahl = !empty($mhb_ahl) ? $mhb_ahl : $arr_exist->mhb_ahl;
            $ohd = !empty($ohd) ? $ohd : $arr_exist->ohd;
            $dpr = !empty($dpr) ? $dpr : $arr_exist->dpr;

            $group .= '<table class="table chat-table">
                        <thead>
                            <tr>
                                <th>Lofo Staff</th>
                                <th>Lofo Remarks</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>MHB AHL</th>
                                <th>OHD</th>
                                <th>DPR</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                          <td>' . $lofo . '</td>
                          <td>' . $lofo_remarks . '</td>
                          <td>' . $start_time . '</td>
                          <td>' . $end_time . '</td>
                          <td>' . $mhb_ahl . '</td>
                          <td>' . $ohd . '</td>
                          <td>' . $dpr . '</td>
                        </tr>
                        </tbody>
                    </table>';

            $group = preg_replace('/\s+/', ' ', $group);
            $group = trim($group);
        }

        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "<div class='rounded'>$group</div>",
            'message_from' => 'ARR',
        ];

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
        $notifier->notify($chat);

        return response()->json(['status' => 'success']);
    }

    public function dsr_save(Request $request,FlightChatNotifier $notifier)
    {
        $flight_id = $request->flight_id;

        $dsr_exits = Dsr::where('flight_id', $flight_id)->first();

        $group = "";

        $flight_no = isset($request->flight_no) ? ' ' . $request->flight_no : ' ';
        $doi = isset($request->doi) ? ' ' . $request->doi : ' ';
        $date = isset($request->date) ? ' ' . $request->date : ' ';
        $pax_name = isset($request->pax_name) ? ' ' . $request->pax_name : ' ';
        $currency = isset($request->currency) ? ' ' . $request->currency : ' ';
        $amount = isset($request->amount) ? ' ' . $request->amount : ' ';
        $pnr = isset($request->pnr) ? ' ' . $request->pnr : ' ';
        $fop = isset($request->fop) ? ' ' . $request->fop : ' ';
        $service_type = isset($request->service_type) ? ' ' . $request->service_type : ' ';

        if (
            !empty($flight_no) || !empty($doi) || !empty($date) || !empty($pax_name)
            || !empty($currency) || !empty($amount) || !empty($pnr) || !empty($fop) || !empty($service_type)
        ) {

            $flight_info = FlightNumber::where('id', $request->flight_no)->value('flight_info');

            //            $flight_no          =   !empty($flight_no)?$flight_no:$dsr_exits->flt_no;
            //            $doi                =   !empty($doi)?$doi:$dsr_exits->doi;
            //            $date               =   !empty($date)?$date:$dsr_exits->date;
            //            $pax_name           =   !empty($pax_name)?$pax_name:$dsr_exits->pax_name;
            //            $currency           =   !empty($currency)?$currency:$dsr_exits->currency;
            //            $amount             =   !empty($amount)?$amount:$dsr_exits->amount;
            //            $pnr                =   !empty($pnr)?$pnr:$dsr_exits->pnr;
            //            $fop                =   !empty($fop)?$fop:$dsr_exits->fop;
            //            $service_type       =   !empty($service_type)?$service_type:$dsr_exits->service_type;

            $group .= '<table class="table chat-table">
                        <thead>
                            <tr>
                                <th>Flight No</th>
                                <th>DOI</th>
                                <th>Date</th>
                                <th>Pax Name</th>
                                <th>Currency</th>
                                <th>Amount</th>
                                <th>PNR</th>
                                <th>FOP</th>
                                <th>Service Type</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                          <td>' . $flight_info . '</td>
                          <td>' . $doi . '</td>
                          <td>' . $date . '</td>
                          <td>' . $pax_name . '</td>
                          <td>' . $currency . '</td>
                          <td>' . $amount . '</td>
                          <td>' . $pnr . '</td>
                          <td>' . $fop . '</td>
                          <td>' . $service_type . '</td>
                        </tr>
                        </tbody>
                    </table>';

            $group = preg_replace('/\s+/', ' ', $group);
            $group = trim($group);
        }


        if ($dsr_exits) {
            if (!is_null($request->flight_no)) {
                $dsr_exits->flt_no = $request->flight_no;
            }

            if (!is_null($request->doi)) {
                $dsr_exits->doi = date('Y-m-d', strtotime($request->doi));
            }
            if (!is_null($request->date)) {
                $dsr_exits->date = date('Y-m-d', strtotime($request->date));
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
            if (!is_null($request->flight_no)) {
                $dsr->flt_no = $request->flight_no;
            }
            if (!is_null($request->doi)) {
                $dsr->doi = date('Y-m-d', strtotime($request->doi));
            }
            if (!is_null($request->date)) {
                $dsr->date = date('Y-m-d', strtotime($request->date));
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

        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "<div class='rounded'>$group</div>",
            'message_from' => 'DSR'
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
        $notifier->notify($chat);

        return response()->json(['status' => 'success']);
    }

    public function fhr_save(Request $request,FlightChatNotifier $notifier)
    {

        $group = "";
        if (isset($request->records) && count($request->records) > 0) {


            $group .= '<table class="table chat-table">
                           <tbody>';
            foreach ($request->records as $key => $record) {
                $normalizedName = str_replace('_', ' ', $record['name']);
                $record['name'] = $normalizedName;
                $group .= '
                    <tr>
                        <td>' . $normalizedName . ':</td>
                    </tr>
                    <tr>
                        <td><div class="border">' . $record['value'] . '</div></td>
                    </tr>';
            }
            $group .= '</tbody>
                        </table>';
        } else {
            return;
        }

        $group = preg_replace('/\s+/', ' ', $group);
        $group = trim($group);

        $flight_id = $request->flight_id;
        $records = $request->records;

        foreach ($records as $record) {
            $normalizedName = str_replace('_', ' ', $record['name']);
            $record['name'] = $normalizedName;

            $exist = Fhr::where(['flight_id' => $flight_id, 'name' => $record['name']])->first();
            if (!empty($exist)) {
                $exist->update([
                    'name' => $normalizedName,
                    'value' => $record['value'],
                ]);
            } else {
                Fhr::create([
                    'flight_id' => $flight_id,
                    'name' => $normalizedName,
                    'value' => $record['value'],
                ]);
            }
        }

        $data = [
            'flight_id' => $request->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "<div class='rounded'>$group</div>",
            'message_from' => 'FHR'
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
        $notifier->notify($chat);

        return response()->json(['status' => 'success']);
    }

    public function occ_save(Request $request,FlightChatNotifier $notifier)
    {

        $fromDate = Carbon::createFromFormat('d-M-Y', $request->from)->format('Y-m-d');
        $toDate = Carbon::createFromFormat('d-M-Y', $request->to)->format('Y-m-d');


        $flight_id = $request->flight_id;

        $occ = new Occ;

        if (!is_null($request->from)) {
            $occ->from = $fromDate;
        }
        if (!is_null($request->to)) {
            $occ->to = $toDate;
        }
        if (!is_null($request->airport)) {
            $occ->airport = json_encode($request->airport);
        }
        if (!is_null($request->flight_no)) {
            $occ->flight_no = json_encode($request->flight_no);
        }
        if (!is_null($request->airline)) {
            $occ->airline = $request->airline;
        }
        if (!is_null($request->type)) {
            $occ->type_departure_arrival = $request->type;
        }
        if (!is_null($request->broadcast_message)) {
            $occ->broadcast_message = $request->broadcast_message;
        }
        $occ->flight_id = $request->flight_id;

        $occ->save();

        $group = "";


        $from = isset($request->from) ? $request->from : '';
        $to = isset($request->to) ? $request->to : '';
        $airline = isset($request->to) ? $request->airline : '';
        $flight_no = $request->flight_no ?? [];
        $airport = $request->airport ?? [];
        $type = $request->type ?? '';
        $broadcast_message = isset($request->broadcast_message) ? $request->broadcast_message : '';

        if (!empty($broadcast_message)) {


            $group .= '<table class="table chat-table">

                        <tbody>
                        <tr>
                          <th>' . $broadcast_message . '</th>
                        </tr>
                        </tbody>
                    </table>';

            $group = preg_replace('/\s+/', ' ', $group);
            $group = trim($group);
        }

        $flight_id = $request->flight_id;

        $data = [
            'flight_id' => $flight_id, // User's specific flight ID
            'sender_id' => Auth::user()->id,
            'other' => "<div class='rounded'>$group</div>",
            'message_from' => 'Broadcast Message'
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

        $flights = Flight::query();

        if (!empty($from) && !empty($to)) {
            $flights->whereBetween('flight_datetime', [$fromDate, $toDate]);
        }

        if (!empty($airline)) {
            $flights->where('airline_id', $airline);
        }

        if (!empty($flight_no)) { // Corrected this condition
            $flights->whereIn('master_id', $flight_no);
        }

        if (!empty($type) || !empty($airport)) {
            if ($type === "arrival") {
                $flights->whereIn('arrival_airport_id', $airport);
            } elseif ($type === "departure") {
                $flights->whereIn('departure_airport_id', $airport);
            } else {
                $flights->where(function ($query) use ($airport) {
                    $query->whereIn('departure_airport_id', $airport)
                        ->orWhereIn('arrival_airport_id', $airport);
                });
            }
        }

        $flight_ids = $flights->pluck('id')->toArray();


        //        $data = [];

        foreach ($flight_ids as $flightid) {
            $data = [
                'flight_id' => $flightid,
                'sender_id' => Auth::user()->id,
                'other' => "<div class='p-1 rounded'>$group</div>",
                'message_from' => 'Broadcast Message'
            ];
            Chat::create($data);
        }

        //        if (!empty($flight_ids)) {
        //            Chat::insert($data);
        //        }

        $notifier->notify($chat);

        return response()->json($flight_id);
    }

    public function pts_save(Request $request,FlightChatNotifier $notifier)
    {

        $flight_id = $request->flight_id;

        $Pts_exist = Pts::where('flight_id', $flight_id)->first();
        // $all_doors_and_panels_closed = $request->all_doors_and_panels_are_closed ? 1 : '';

        // Group 1
        $group_1 = "";
        $utc_or_local = isset($request->utc_or_local) ? $request->utc_or_local : '';

        $jetway_steps = !empty($request->jetway_steps) ? $request->jetway_steps : '';
        $jetway_on = !empty($request->jetway_on) ? $request->jetway_on : '';
        $back_steps_used = !empty($request->back_steps_used) ? $request->back_steps_used : '';
        $first_pax_off = !empty($request->first_pax_off) ? $request->first_pax_off : '';
        $last_pax_off = !empty($request->last_pax_off) ? $request->last_pax_off : '';
        $clearners_on_board = !empty($request->clearners_on_board) ? $request->clearners_on_board : '';
        $clearners_off_board = !empty($request->clearners_off_board) ? $request->clearners_off_board : '';
        $fueling_start = !empty($request->fueling_start) ? $request->fueling_start : '';
        $fueling_completed = !empty($request->fueling_completed) ? $request->fueling_completed : '';
        $gate_open = !empty($request->gate_open) ? $request->gate_open : '';
        $crew_at_gate = !empty($request->crew_at_gate) ? $request->crew_at_gate : '';
        $first_pax_on_board = !empty($request->first_pax_on_board) ? $request->first_pax_on_board : '';
        $last_pax_on_board = !empty($request->last_pax_on_board) ? $request->last_pax_on_board : '';
        $first_bag_loaded = !empty($request->first_bag_loaded) ? $request->first_bag_loaded : '';
        $last_bag_loaded = !empty($request->last_bag_loaded) ? $request->last_bag_loaded : '';
        $bag_search_started = !empty($request->bag_search_started) ? $request->bag_search_started : '';
        $bag_search_finished = !empty($request->bag_search_finished) ? $request->bag_search_finished : '';
        $loadsheet_on_board = !empty($request->loadsheet_on_board) ? $request->loadsheet_on_board : '';
        $all_doors_closed = !empty($request->all_doors_closed) ? $request->all_doors_closed : '';
        $jetway_steps_off = !empty($request->jetway_steps_off) ? $request->jetway_steps_off : '';
        $tug_connected = !empty($request->tug_connected) ? $request->tug_connected : '';
        $final_walk_around = !empty($request->final_walk_around) ? $request->final_walk_around : '';
        $pilot_headset = !empty($request->pilot_headset) ? $request->pilot_headset : '';
        $ready_to_go = !empty($request->ready_to_go) ? $request->ready_to_go : '';
        $pushback = !empty($request->pushback) ? $request->pushback : '';
        $cabin_bags_at_checkin = !empty($request->cabin_bags_at_checkin) ? $request->cabin_bags_at_checkin : '';
        $cabin_bags_at_gate = !empty($request->cabin_bags_at_gate) ? $request->cabin_bags_at_gate : '';

        $all_doors_and_panels_are_closed = !empty($request->all_doors_and_panels_are_closed) && ($request->all_doors_and_panels_are_closed == "Yes") ? $request->all_doors_and_panels_are_closed : '';

        $ckin_open = !empty($request->ckin_open) ? $request->ckin_open : '';
        $ckin_closed = !empty($request->ckin_closed) ? $request->ckin_closed : '';
        $accepted_pax = !empty($request->accepted_pax) ? $request->accepted_pax : '';
        $boarding_start_time = !empty($request->boarding_start_time) ? $request->boarding_start_time : '';
        $pre_boarding_started = !empty($request->pre_boarding_started) ? $request->pre_boarding_started : '';
        $first_pax_boarding_at_gate = !empty($request->first_pax_boarding_at_gate) ? $request->first_pax_boarding_at_gate : '';
        $last_pax_boarding_at_gate = !empty($request->last_pax_boarding_at_gate) ? $request->last_pax_boarding_at_gate : '';
        $gate_bags_collects_by_loading_team = !empty($request->gate_bags_collects_by_loading_team) ? $request->gate_bags_collects_by_loading_team : '';

        $catering_start = !empty($request->catering_start) ? $request->catering_start : '';
        $catering_end = !empty($request->catering_end) ? $request->catering_end : '';
        $first_bag_offloaded = !empty($request->first_bag_offloaded) ? $request->first_bag_offloaded : '';
        $last_bag_offloaded = !empty($request->last_bag_offloaded) ? $request->last_bag_offloaded : '';
        $first_bag_baggage_belt = !empty($request->first_bag_baggage_belt) ? $request->first_bag_baggage_belt : '';
        $last_bag_baggage_belt = !empty($request->last_bag_baggage_belt) ? $request->last_bag_baggage_belt : '';

        $mhb_ahl = !empty($request->mhb_ahl) ? $request->mhb_ahl : '';
        $mhb_ohd = !empty($request->mhb_ohd) ? $request->mhb_ohd : '';
        $mhb_dhr = !empty($request->mhb_dhr) ? $request->mhb_dhr : '';


        $group_1 .= '<table class="table chat-table"><tbody>';

        if (!empty($jetway_steps)) {
            $jetway_steps = !empty($jetway_steps) ? $this->highlightChanges($Pts_exist->jetway_steps ?? '', $jetway_steps) : ($Pts_exist->jetway_steps ?? null);

            $group_1 .= '<tr>';
            $group_1 .= '<td>JETWAY / STEPS</td>';
            $group_1 .= '<th>' . $jetway_steps . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($jetway_on)) {
            $jetway_on = !empty($jetway_on) ? $this->highlightChanges($Pts_exist->jetway_on ?? '', $jetway_on) : $Pts_exist->jetway_on ?? null;

            $group_1 .= '<tr>';
            $group_1 .= '<td>JETWAY ON</td>';
            $group_1 .= '<th>' . $jetway_on . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($back_steps_used)) {
            $back_steps_used = !empty($back_steps_used) ? $this->highlightChanges($Pts_exist->back_steps_used ?? '', $back_steps_used) : $Pts_exist->back_steps_used ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>BACK STEPS USED</td>';
            $group_1 .= '<th>' . $back_steps_used . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($first_pax_off)) {
            $first_pax_off = !empty($first_pax_off) ? $this->highlightChanges($Pts_exist->first_pax_off ?? '', $first_pax_off) : $Pts_exist->first_pax_off ?? null;

            $group_1 .= '<tr>';
            $group_1 .= '<td>FIRST PAX OFF</td>';
            $group_1 .= '<th>' . $first_pax_off . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($last_pax_off)) {
            $last_pax_off = !empty($last_pax_off) ? $this->highlightChanges($Pts_exist->last_pax_off ?? '', $last_pax_off) : $Pts_exist->last_pax_off ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>LAST PAX OFF</td>';
            $group_1 .= '<th>' . $last_pax_off . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($clearners_off_board)) {
            $clearners_on_board = !empty($clearners_on_board) ? $this->highlightChanges($Pts_exist->clearners_on_board ?? '', $clearners_on_board) : $Pts_exist->clearners_on_board ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CLEANERS ON BOARD</td>';
            $group_1 .= '<th>' . $clearners_on_board . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($clearners_off_board)) {
            $clearners_off_board = !empty($clearners_off_board) ? $this->highlightChanges($Pts_exist->clearners_off_board ?? '', $clearners_off_board) : $Pts_exist->clearners_off_board ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CLEANERS OFF</td>';
            $group_1 .= '<th>' . $clearners_off_board . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($fueling_start)) {
            $fueling_start = !empty($fueling_start) ? $this->highlightChanges($Pts_exist->fueling_start ?? '', $fueling_start) : $Pts_exist->fueling_start ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>FUELLING START</td>';
            $group_1 .= '<th>' . $fueling_start . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($fueling_completed)) {
            $fueling_completed = !empty($fueling_completed) ? $this->highlightChanges($Pts_exist->fueling_completed ?? '', $fueling_completed) : $Pts_exist->fueling_completed ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>FUELLING COMPLETED</td>';
            $group_1 .= '<th>' . $fueling_completed . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($gate_open)) {
            $gate_open = !empty($gate_open) ? $this->highlightChanges($Pts_exist->gate_open ?? '', $gate_open) : $Pts_exist->gate_open ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>GATE OPEN</td>';
            $group_1 .= '<th>' . $gate_open . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($crew_at_gate)) {
            $crew_at_gate = !empty($crew_at_gate) ? $this->highlightChanges($Pts_exist->crew_at_gate ?? '', $crew_at_gate) : $Pts_exist->crew_at_gate ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CREW AT GATE</td>';
            $group_1 .= '<th>' . $crew_at_gate . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($first_pax_on_board)) {
            $first_pax_on_board = !empty($first_pax_on_board) ? $this->highlightChanges($Pts_exist->first_pax_on_board ?? '', $first_pax_on_board) : $Pts_exist->first_pax_on_board ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>1ST PAX ON BOARD</td>';
            $group_1 .= '<th>' . $first_pax_on_board . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($last_pax_on_board)) {
            $last_pax_on_board = !empty($last_pax_on_board) ? $this->highlightChanges($Pts_exist->last_pax_on_board ?? '', $last_pax_on_board) : $Pts_exist->last_pax_on_board ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>LAST PAX ON BOARD</td>';
            $group_1 .= '<th>' . $last_pax_on_board . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($first_bag_loaded)) {
            $first_bag_loaded = !empty($first_bag_loaded) ? $this->highlightChanges($Pts_exist->first_bag_loaded ?? '', $first_bag_loaded) : $Pts_exist->first_bag_loaded ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>1ST BAG LOADED</td>';
            $group_1 .= '<th>' . $first_bag_loaded . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($last_bag_loaded)) {
            $last_bag_loaded = $this->highlightChanges(
                $Pts_exist->last_bag_loaded ?? '',
                $last_bag_loaded
            ) ?: ($Pts_exist->last_bag_loaded ?? null);

            $group_1 .= '<tr>';
            $group_1 .= '<td>LAST BAG LOADED</td>';
            $group_1 .= '<th>' . $last_bag_loaded . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($first_bag_offloaded)) {
            $first_bag_offloaded = $this->highlightChanges(
                $Pts_exist->first_bag_offloaded ?? '',
                $first_bag_offloaded
            ) ?: ($Pts_exist->first_bag_offloaded ?? null);

            $group_1 .= '<tr>';
            $group_1 .= '<td>1ST BAG OFFLOADED</td>';
            $group_1 .= '<th>' . $first_bag_offloaded . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($last_bag_offloaded)) {
            $last_bag_offloaded = $this->highlightChanges(
                $Pts_exist->last_bag_offloaded ?? '',
                $last_bag_offloaded
            ) ?: ($Pts_exist->last_bag_offloaded ?? null);

            $group_1 .= '<tr>';
            $group_1 .= '<td>LAST BAG OFFLOADED</td>';
            $group_1 .= '<th>' . $last_bag_offloaded . '</th>';
            $group_1 .= '</tr>';
        }


        if (!empty($bag_search_started)) {
            $bag_search_started = !empty($bag_search_started) ? $this->highlightChanges($Pts_exist->bag_search_started ?? '', $bag_search_started) : $Pts_exist->bag_search_started ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>BAG SEARCH STARTED</td>';
            $group_1 .= '<th>' . $bag_search_started . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($bag_search_finished)) {
            $bag_search_finished = !empty($bag_search_finished) ? $this->highlightChanges($Pts_exist->bag_search_finished ?? '', $bag_search_finished) : $Pts_exist->bag_search_finished ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>BAG SEARCH FINISHED</td>';
            $group_1 .= '<th>' . $bag_search_finished . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($loadsheet_on_board)) {
            $loadsheet_on_board = !empty($loadsheet_on_board) ? $this->highlightChanges($Pts_exist->loadsheet_on_board ?? '', $loadsheet_on_board) : $Pts_exist->loadsheet_on_board ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>LOADSHEET ON BOARD</td>';
            $group_1 .= '<th>' . $loadsheet_on_board . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($all_doors_closed)) {
            $all_doors_closed = !empty($all_doors_closed) ? $this->highlightChanges($Pts_exist->all_doors_closed ?? '', $all_doors_closed) : $Pts_exist->all_doors_closed ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>ALL DOORS CLOSED</td>';
            $group_1 .= '<th>' . $all_doors_closed . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($jetway_steps_off)) {
            $jetway_steps_off = !empty($jetway_steps_off) ? $this->highlightChanges($Pts_exist->jetway_steps_off ?? '', $jetway_steps_off) : $Pts_exist->jetway_steps_off ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>JETWAY/STEPS OFF</td>';
            $group_1 .= '<th>' . $jetway_steps_off . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($tug_connected)) {
            $tug_connected = !empty($tug_connected) ? $this->highlightChanges($Pts_exist->tug_connected ?? '', $tug_connected) : $Pts_exist->tug_connected ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>TUG CONNECTED</td>';
            $group_1 .= '<th>' . $tug_connected . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($final_walk_around)) {
            $final_walk_around = !empty($final_walk_around) ? $this->highlightChanges($Pts_exist->final_walk_around ?? '', $final_walk_around) : $Pts_exist->final_walk_around ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>FINAL WALK AROUND</td>';
            $group_1 .= '<th>' . $final_walk_around . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($pilot_headset)) {
            $pilot_headset = !empty($pilot_headset) ? $this->highlightChanges($Pts_exist->pilot_headset ?? '', $pilot_headset) : $Pts_exist->pilot_headset ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>PILOT HEADSET</td>';
            $group_1 .= '<th>' . $pilot_headset . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($ready_to_go)) {
            $ready_to_go = !empty($ready_to_go) ? $this->highlightChanges($Pts_exist->ready_to_go ?? '', $ready_to_go) : $Pts_exist->ready_to_go ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>READY TO GO</td>';
            $group_1 .= '<th>' . $ready_to_go . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($pushback)) {
            $pushback = !empty($pushback) ? $this->highlightChanges($Pts_exist->pushback ?? '', $pushback) : $Pts_exist->pushback ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>PUSHBACK</td>';
            $group_1 .= '<th>' . $pushback . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($cabin_bags_at_checkin)) {
            $cabin_bags_at_checkin = !empty($cabin_bags_at_checkin) ? $this->highlightChanges($Pts_exist->cabin_bags_at_checkin ?? '', $cabin_bags_at_checkin) : $Pts_exist->cabin_bags_at_checkin ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CABIN BAGS AT CHECK-IN</td>';
            $group_1 .= '<th>' . $cabin_bags_at_checkin . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($cabin_bags_at_gate)) {
            $cabin_bags_at_gate = !empty($cabin_bags_at_gate) ? $this->highlightChanges($Pts_exist->cabin_bags_at_gate ?? '', $cabin_bags_at_gate) : $Pts_exist->cabin_bags_at_gate ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CABIN BAGS AT GATE</td>';
            $group_1 .= '<th>' . $cabin_bags_at_gate . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($all_doors_and_panels_are_closed)) {

            $all_doors_and_panels_are_closed = "Yes";

            if (
                !empty($Pts_exist->all_doors_and_panels_are_closed)
                && $all_doors_and_panels_are_closed != "Yes"
            ) {
                $all_doors_and_panels_are_closed = "Yes";
            }

            // Add row to group
            $group_1 .= '<tr>';
            $group_1 .= '<td>ALL DOORS AND PANEL ARE CLOSED</td>';
            $group_1 .= '<th>' . $all_doors_and_panels_are_closed . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($ckin_open)) {
            $ckin_open = !empty($ckin_open) ? $this->highlightChanges($Pts_exist->ckin_open ?? '', $ckin_open) : $Pts_exist->ckin_open ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CKIN OPENED</td>';
            $group_1 .= '<th>' . $ckin_open . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($ckin_closed)) {
            $ckin_closed = !empty($ckin_closed) ? $this->highlightChanges($Pts_exist->ckin_closed ?? '', $ckin_closed) : $Pts_exist->ckin_closed ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CKIN CLOSED</td>';
            $group_1 .= '<th>' . $ckin_closed . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($catering_start)) {
            $catering_start = !empty($catering_start) ? $this->highlightChanges($Pts_exist->catering_start ?? '', $catering_start) : $Pts_exist->catering_start ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CATERING LOADING STARTED</td>';
            $group_1 .= '<th>' . $catering_start . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($catering_end)) {
            $catering_end = !empty($catering_end) ? $this->highlightChanges($Pts_exist->catering_end ?? '', $catering_end) : $Pts_exist->catering_end ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>CATERING LOADING COMPLETED</td>';
            $group_1 .= '<th>' . $catering_end . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($accepted_pax)) {
            $accepted_pax = !empty($accepted_pax) ? $this->highlightChanges($Pts_exist->accepted_pax ?? '', $accepted_pax) : $Pts_exist->accepted_pax ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>ACCEPTED PAX</td>';
            $group_1 .= '<th>' . $accepted_pax . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($boarding_start_time)) {
            $boarding_start_time = !empty($boarding_start_time) ? $this->highlightChanges($Pts_exist->boarding_start_time ?? '', $boarding_start_time) : $Pts_exist->boarding_start_time ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>BOARDING START TIME</td>';
            $group_1 .= '<th>' . $boarding_start_time . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($pre_boarding_started)) {
            $pre_boarding_started = !empty($pre_boarding_started) ? $this->highlightChanges($Pts_exist->pre_boarding_started ?? '', $pre_boarding_started) : $Pts_exist->pre_boarding_started ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>PRE-BOARDING STARTED</td>';
            $group_1 .= '<th>' . $pre_boarding_started . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($first_pax_boarding_at_gate)) {
            $first_pax_boarding_at_gate = !empty($first_pax_boarding_at_gate) ? $this->highlightChanges($Pts_exist->first_pax_boarding_at_gate ?? '', $first_pax_boarding_at_gate) : $Pts_exist->first_pax_boarding_at_gate ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>1ST PAX BOARDED AT GATE</td>';
            $group_1 .= '<th>' . $first_pax_boarding_at_gate . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($last_pax_boarding_at_gate)) {
            $last_pax_boarding_at_gate = !empty($last_pax_boarding_at_gate) ? $this->highlightChanges($Pts_exist->last_pax_boarding_at_gate ?? '', $last_pax_boarding_at_gate) : $Pts_exist->last_pax_boarding_at_gate ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>LAST PAX BOARDED AT GATE</td>';
            $group_1 .= '<th>' . $last_pax_boarding_at_gate . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($gate_bags_collects_by_loading_team)) {
            $gate_bags_collects_by_loading_team = $this->highlightChanges(
                $Pts_exist->gate_bags_collects_by_loading_team ?? '',
                $gate_bags_collects_by_loading_team
            );

            $group_1 .= '<tr>';
            $group_1 .= '<td>GATE BAGS COLLECT BY LOADING TEAM</td>';
            $group_1 .= '<th>' . $gate_bags_collects_by_loading_team . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($first_bag_baggage_belt)) {
            $first_bag_baggage_belt = !empty($first_bag_baggage_belt) ? $this->highlightChanges($Pts_exist->first_bag_baggage_belt ?? '', $first_bag_baggage_belt) : $Pts_exist->first_bag_baggage_belt ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>1ST BAG ON BAGGAGE BELT</td>';
            $group_1 .= '<th>' . $first_bag_baggage_belt . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($last_bag_baggage_belt)) {
            $last_bag_baggage_belt = !empty($last_bag_baggage_belt) ? $this->highlightChanges($Pts_exist->last_bag_baggage_belt ?? '', $last_bag_baggage_belt) : $Pts_exist->last_bag_baggage_belt ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>LAST BAG ON BAGGAGE BELT</td>';
            $group_1 .= '<th>' . $last_bag_baggage_belt . '</th>';
            $group_1 .= '</tr>';
        }


        if (!empty($mhb_ahl)) {
            $mhb_ahl = !empty($mhb_ahl) ? $this->highlightChanges($Pts_exist->mhb_ahl ?? '', $mhb_ahl) : $Pts_exist->mhb_ahl ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>MHB AHL</td>';
            $group_1 .= '<th>' . $mhb_ahl . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($mhb_ohd)) {
            $mhb_ohd = !empty($mhb_ohd) ? $this->highlightChanges($Pts_exist->mhb_ohd ?? '', $mhb_ohd) : $Pts_exist->mhb_ohd ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>MHB OHD</td>';
            $group_1 .= '<th>' . $mhb_ohd . '</th>';
            $group_1 .= '</tr>';
        }

        if (!empty($mhb_dhr)) {
            $mhb_dhr = !empty($mhb_dhr) ? $this->highlightChanges($Pts_exist->mhb_dhr ?? '', $mhb_dhr) : $Pts_exist->mhb_dhr ?? null;
            $group_1 .= '<tr>';
            $group_1 .= '<td>MHB DPR</td>';
            $group_1 .= '<th>' . $mhb_dhr . '</th>';
            $group_1 .= '</tr>';
        }


        $group_1 .= '</tbody></table>';

        $group_1 = preg_replace('/\s+/', ' ', $group_1);
        $group_1 = trim($group_1);


        if ($Pts_exist) {
            if (!is_null($request->utc_or_local)) {
                $Pts_exist->utc_or_local = $request->utc_or_local;
            }
            if (!is_null($request->first_bag_baggage_belt)) {
                $Pts_exist->first_bag_baggage_belt = $request->first_bag_baggage_belt;
            }

            if (!is_null($request->last_bag_baggage_belt)) {
                $Pts_exist->last_bag_baggage_belt = $request->last_bag_baggage_belt;
            }
            if (!is_null($request->first_bag_offloaded)) {
                $Pts_exist->first_bag_offloaded = $request->first_bag_offloaded;
            }
            if (!is_null($request->last_bag_offloaded)) {
                $Pts_exist->last_bag_offloaded = $request->last_bag_offloaded;
            }


            if (!is_null($request->catering_start)) {
                $Pts_exist->catering_start = $request->catering_start;
            }
            if (!is_null($request->catering_end)) {
                $Pts_exist->catering_end = $request->catering_end;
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
            if (!empty($request->all_doors_and_panels_are_closed) && $request->all_doors_and_panels_are_closed == "Yes") {
                $Pts_exist->all_doors_and_panels_are_closed = 1;
            } else {
                $Pts_exist->all_doors_and_panels_are_closed = null;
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
            if (!is_null($request->first_bag_baggage_belt)) {
                $Pts->first_bag_baggage_belt = $request->first_bag_baggage_belt;
            }

            if (!is_null($request->last_bag_baggage_belt)) {
                $Pts->last_bag_baggage_belt = $request->last_bag_baggage_belt;
            }
            if (!is_null($request->first_bag_offloaded)) {
                $Pts->first_bag_offloaded = $request->first_bag_offloaded;
            }
            if (!is_null($request->last_bag_offloaded)) {
                $Pts->last_bag_offloaded = $request->last_bag_offloaded;
            }


            if (!is_null($request->catering_start)) {
                $Pts->catering_start = $request->catering_start;
            }
            if (!is_null($request->catering_end)) {
                $Pts->catering_end = $request->catering_end;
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
            if (!empty($request->all_doors_and_panels_are_closed) && $request->all_doors_and_panels_are_closed == "Yes") {
                $Pts->all_doors_and_panels_are_closed = 1;
            } else {
                $Pts->all_doors_and_panels_are_closed = null;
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

        if (!empty($group_1)) {

            $data = [
                'flight_id' => $request->flight_id,
                'sender_id' => Auth::user()->id,
                'other' => "<div class='rounded'>$group_1</div>",
                'message_from' => 'PTS'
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
        }

        $notifier->notify($chat);

        return response()->json($flight_id);
    }

    private function highlightChanges($original, $new)
    {
        $highlighted = '';
        if (empty($original)) {
            return $new;
        }
        $length = max(strlen($original), strlen($new));

        for ($i = 0; $i < $length; $i++) {
            $originalChar = $original[$i] ?? '';
            $newChar = $new[$i] ?? '';

            if ($originalChar === $newChar) {
                $highlighted .= $originalChar;
            } else {
                $highlighted .= '<span style="color: blue;">' . e($newChar) . '</span>';
            }
        }

        return $highlighted;
    }

    public function trc_save(Request $request, FlightChatNotifier $notifier)
    {
        //        return $request->all();
        $flight_id = $request->flight_id;

        $trc_exist = TRC::where('flight_id', $flight_id)->first();

        $flight = Flight::where('id', $flight_id)->first();
        $flightSeq = \App\Models\Admin\FlightSequences::where('flight_id', $flight_id)->first();
        $flight_update_array = [];
        $flight_seq_update_array = [];

        $group_1 = "";
        $aircraft_type_id = isset($request->aircraft_type_id) ? $request->aircraft_type_id : '';
        $aircraft_id = isset($request->aircraft_id) ? $request->aircraft_id : '';
        $gate_trc = isset($request->gate_trc) ? $request->gate_trc : '';
        $stand = isset($request->stand) ? $request->stand : '';
        $baggage_belt_trc = isset($request->baggage_belt_trc) ? $request->baggage_belt_trc : '';

        if (!empty($aircraft_type_id) || !empty($aircraft_id) || !empty($gate_trc) || !empty($stand) || !empty($baggage_belt_trc)) {

            $aircraft_type_id = !empty($request->aircraft_type_id) ? $request->aircraft_type_id : $flight->aircraft_type_id ?? null;
            $aircraft_id = !empty($request->aircraft_id) ? $request->aircraft_id : $flight->aircraft_id ?? null;
            $gate_trc = !empty($gate_trc) ? $this->highlightChanges($flight->gate ?? '', $gate_trc) : $flight->gate ?? null;
            $stand = !empty($stand) ? $this->highlightChanges($flight->pos ?? '', $stand) : $flight->pos ?? null;
            $baggage_belt_trc = !empty($baggage_belt_trc) ? $this->highlightChanges($flight->baggage ?? '', $baggage_belt_trc) : $flight->baggage ?? null;

            $group_1 .= '<table class="table chat-table">
                <thead>
                    <tr>
                        <td>AIRCRAFT TYPE</td>
                        <td>AIRCRAFT REGN</td>
                        <td>GATE</td>
                        <td>STAND</td>
                        <td>BAGGAGE BELT</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>';
            $aircraftType = AircraftType::select('icao')->where('id', $aircraft_type_id)->first();
            if (!empty($aircraftType)) {
                if (!empty($request->aircraft_type_id)) {
                    $group_1 .= '<td><span style="color: blue;">' . $aircraftType->icao . '</span></td>';
                } else {
                    $group_1 .= '<td>' . $aircraftType->icao . '</td>';
                }
            } else {
                $group_1 .= '<td></td>';
            }

            $aircraft = Aircraft::select('icao_code')->where('id', $aircraft_id)->first();
            if (!empty($aircraft)) {
                if (!empty($request->aircraft_id)) {
                    $group_1 .= '<td><span style="color: blue;">' . $aircraft->icao_code . '</span></td>';
                } else {
                    $group_1 .= '<td>' . $aircraft->icao_code . '</td>';
                }
            } else {
                $group_1 .= '<td></td>';
            }

            $group_1 .= '<td>' . $gate_trc . '</td>';
            $group_1 .= '<td>' . $stand . '</td>';
            $group_1 .= '<td>' . $baggage_belt_trc . '</td>';
            $group_1 .= '</tr>
                        </tbody></table>';

            $group_1 = preg_replace('/\s+/', ' ', $group_1);
            $group_1 = trim($group_1);
        }


        $group_2 = "";
        $name = isset($request->name) ? $request->name : '';
        $mobile = isset($request->mobile) ? $request->mobile : '';
        $remarks = isset($request->remarks) ? $request->remarks : '';
        if (!empty($name) || !empty($mobile) || !empty($remarks)) {
            $name = !empty($name) ? $this->highlightChanges($trc_exist->name ?? '', $name) : $trc_exist->name ?? null;
            $mobile = !empty($mobile) ? $this->highlightChanges($trc_exist->mobile ?? '', $mobile) : $trc_exist->mobile ?? null;
            $remarks = !empty($remarks) ? $this->highlightChanges($trc_exist->remarks ?? '', $remarks) : $trc_exist->remarks ?? null;

            $group_2 .= '<table class="table chat-table"><tbody>';

            $group_2 .= '<tr>';
            $group_2 .= '<td>Name</td>';
            $group_2 .= '<td>' . $name . '</td>';
            $group_2 .= '<td>Mobile</td>';
            $group_2 .= '<td>' . $mobile . '</td>';
            $group_2 .= '</tr>';

            $group_2 .= '<tr>';
            $group_2 .= '<td>Remarks</td>';
            $group_2 .= '<td colspan="3">' . $remarks . '</td>';
            $group_2 .= '</tr>';

            $group_2 .= '</tbody></table>';

            $group_2 = preg_replace('/\s+/', ' ', $group_2);
            $group_2 = trim($group_2);
        }

        // A/C Data
        $group_3 = "";
        $crew = $request->crew ? $request->crew : "";
        $pantry = $request->pantry ? $request->pantry : "";
        $captain = $request->captain ? $request->captain : "";
        $dow = $request->dow ? $request->dow : "";
        $doi_trc = $request->doi_trc ? $request->doi_trc : "";
        $mtow = $request->mtow ? $request->mtow : "";
        $rtow = $request->rtow ? $request->rtow : "";





        if (
            !empty($crew) || !empty($pantry) || !empty($dow) || !empty($doi_trc) ||
            !empty($mtow) || !empty($rtow) ||  !empty($captain)
        ) {

            $crew = !empty($crew) ? $this->highlightChanges($trc_exist->crew ?? '', $crew) : $trc_exist->crew ?? '';
            $pantry = !empty($pantry) ? $this->highlightChanges($trc_exist->pantry ?? '', $pantry) : $trc_exist->pantry ?? '';
            $dow = !empty($dow) ? $this->highlightChanges($trc_exist->dow ?? '', $dow) : $trc_exist->dow ?? '';
            $doi_trc = !empty($doi_trc) ? $this->highlightChanges($trc_exist->doi_trc ?? '', $doi_trc) : $trc_exist->doi_trc ?? '';
            $mtow = !empty($mtow) ? $this->highlightChanges($trc_exist->mtow ?? '', $mtow) : $trc_exist->mtow ?? '';
            $rtow = !empty($rtow) ? $this->highlightChanges($trc_exist->rtow ?? '', $rtow) : $trc_exist->rtow ?? '';
            $captain = !empty($captain) ? $this->highlightChanges($trc_exist->captain ?? '', $captain) : $trc_exist->captain ?? '';

            $group_3 .= '<table class="table chat-table">
                <thead>
                    <tr>
                        <th colspan="8">A/C Data</th>
                    </tr>
                </thead>
                ';

            $group_3 .= '<tr>';
            $group_3 .= '<td>CREW</td>';
            $group_3 .= '<td>' . $crew . '</td>';
            $group_3 .= '<td>PANTRY</td>';
            $group_3 .= '<td>' . $pantry . '</td>';
            $group_3 .= '<td>CAPTAIN</td>';
            $group_3 .= '<td colspan="5">' . $captain . '</td>';
            $group_3 .= '</tr>';

            $group_3 .= '<tr>';
            $group_3 .= '<td>DOW</td>';
            $group_3 .= '<td>' . $dow . '</td>';
            $group_3 .= '<td>DOI</td>';
            $group_3 .= '<td>' . $doi_trc . '</td>';
            $group_3 .= '<td>MTOW</td>';
            $group_3 .= '<td>' . $mtow . '</td>';
            $group_3 .= '<td>RTOW</td>';
            $group_3 .= '<td>' . $rtow . '</td>';
            $group_3 .= '</tr>';

            $group_3 .= '</table>';

            $group_3 = preg_replace('/\s+/', ' ', $group_3);
            $group_3 = trim($group_3);
        }


        // Fuel Data

        $group_5 = "";
        $eet = $request->eet ? $request->eet : "";
        $altn = $request->altn ? $request->altn : "";
        $block = $request->block ? $request->block : "";
        $taxi = $request->taxi ? $request->taxi : "";
        $tof_fuel = $request->tof_fuel ? $request->tof_fuel : "";
        $trip = $request->trip ? $request->trip : "";
        $uplifted = $request->uplifted ? $request->uplifted : "";

        if (
            !empty($eet) || !empty($block) || !empty($taxi) || !empty($tof_fuel)
            || !empty($trip) || !empty($uplifted) || !empty($altn)
        ) {

            $eet = !empty($eet) ? $this->highlightChanges($trc_exist->eet ?? '', $eet) : $trc_exist->eet ?? '';
            $altn = !empty($altn) ? $this->highlightChanges($trc_exist->altn ?? '', $altn) : $trc_exist->altn ?? '';
            $block = !empty($block) ? $this->highlightChanges($trc_exist->block ?? '', $block) : $trc_exist->block ?? '';
            $taxi = !empty($taxi) ? $this->highlightChanges($trc_exist->taxi ?? '', $taxi) : $trc_exist->taxi ?? '';
            $tof_fuel = !empty($tof_fuel) ? $this->highlightChanges($trc_exist->take_off ?? '', $tof_fuel) : $trc_exist->take_off ?? '';
            $trip = !empty($trip) ? $this->highlightChanges($trc_exist->trip ?? '', $trip) : $trc_exist->trip ?? '';
            $uplifted = !empty($uplifted) ? $this->highlightChanges($trc_exist->uplifted ?? '', $uplifted) : $trc_exist->uplifted ?? '';

            $group_5 .= '<table class="table chat-table">
                <thead>
                    <tr>
                        <th colspan="8">Fuel Data</th>
                    </tr>
                </thead>
                ';

            $group_5 .= '<tr>';
            $group_5 .= '<td>TAXI</td>';
            $group_5 .= '<td>' . $taxi . '</td>';
            $group_5 .= '<td>BLOCK FUEL</td>';
            $group_5 .= '<td>' . $block . '</td>';
            $group_5 .= '<td>TRIP</td>';
            $group_5 .= '<td>' . $trip . '</td>';
            $group_5 .= '<td>E.E.T.</td>';
            $group_5 .= '<td>' . $eet . '</td>';
            $group_5 .= '</tr>';


            $group_5 .= '<tr>';
            $group_5 .= '<td>TOF</td>';
            $group_5 .= '<td>' . $tof_fuel . '</td>';
            $group_5 .= '<td>UPLIFTED</td>';
            $group_5 .= '<td>' . $uplifted . '</td>';
            $group_5 .= '<td>ALTN</td>';
            $group_5 .= '<td>' . $altn . '</td>';
            $group_5 .= '</tr>';

            $group_5 .= '</table>';

            $group_5 = preg_replace('/\s+/', ' ', $group_5);
            $group_5 = trim($group_5);
        }



        $group_4 = "";
        $before_arrival = !empty($request->before_arrival) ? $request->before_arrival : '';
        $before_departure = !empty($request->before_departure) ? $request->before_departure : '';
        $after_departure = !empty($request->after_departure) ? $request->after_departure : '';


        if (!empty($before_arrival)) {
            $before_arrival = !empty($before_arrival) ? $this->highlightChanges($trc_exist->before_arrival ?? '', $before_arrival) : ($trc_exist->before_arrival ?? null);

            $group_4 .= '<table class="table chat-table">
                 <thead>
                    <tr>
                        <th colspan="8">F.O.D.</th>
                    </tr>
                </thead>
                <tbody>';

            $group_4 .= '<tr>';
            $group_4 .= '<td>Before Arrival</td>';
            $group_4 .= '<th>' . $before_arrival . '</th>';
            $group_4 .= '</tr>';
        }

        if (!empty($before_departure)) {
            $before_departure = !empty($before_departure) ? $this->highlightChanges($trc_exist->before_departure ?? '', $before_departure) : ($trc_exist->before_departure ?? null);

            $group_4 .= '<tr>';
            $group_4 .= '<td>Before Departure</td>';
            $group_4 .= '<th>' . $before_departure . '</th>';
            $group_4 .= '</tr>';
        }

        if (!empty($after_departure)) {
            $after_departure = !empty($after_departure) ? $this->highlightChanges($trc_exist->after_departure ?? '', $after_departure) : ($trc_exist->after_departure ?? null);

            $group_4 .= '<tr>';
            $group_4 .= '<td>After Departure</td>';
            $group_4 .= '<th>' . $after_departure . '</th>';
            $group_4 .= '</tr>';
        }

        $group_4 .= '</tbody></table>';

        $group_4 = preg_replace('/\s+/', ' ', $group_4);
        $group_4 = trim($group_4);


        if (!is_null($request->aircraft_type_id)) {
            $flight_update_array['aircraft_type_id'] = $request->aircraft_type_id;
            $flight_seq_update_array['aircraft_type_id'] = $request->aircraft_type_id;
        }

        if (!is_null($request->aircraft_id)) {
            $flight_update_array['aircraft_id'] = $request->aircraft_id;
            $flight_seq_update_array['aircraft_id'] = $request->aircraft_id;
        }

        if (!is_null($request->baggage_belt_trc)) {
            $flight_update_array['baggage'] = $request->baggage_belt_trc;
        }

        if (!is_null($request->gate_trc)) {
            $flight_update_array['gate'] = $request->gate_trc;
        }

        if (!is_null($request->stand)) {
            $flight_update_array['pos'] = $request->stand;
        }

        if (count($flight_update_array) > 0) {
            $flight->update($flight_update_array);
        }

        if (count($flight_seq_update_array) > 0) {
            $flightSeq->update($flight_seq_update_array);
        }


        if ($trc_exist) {
            if (!is_null($request->before_arrival)) {
                $trc_exist->before_arrival = $request->before_arrival;
            }
            if (!is_null($request->before_departure)) {
                $trc_exist->before_departure = $request->before_departure;
            }
            if (!is_null($request->after_departure)) {
                $trc_exist->after_departure = $request->after_departure;
            }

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
                $trc_exist->take_off = $request->tof_fuel;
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
            if (!is_null($request->before_arrival)) {
                $trc->before_arrival = $request->before_arrival;
            }
            if (!is_null($request->before_departure)) {
                $trc->before_departure = $request->before_departure;
            }
            if (!is_null($request->after_departure)) {
                $trc->after_departure = $request->after_departure;
            }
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
                $trc->take_off = $request->tof_fuel;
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
            if (!is_null($request->altn)) {
                $trc->altn = $request->altn;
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

        if (!empty($group_1) || !empty($group_2) || !empty($group_3) || !empty($group_5) || !empty($group_4)) {
            $data = [
                'flight_id' => $request->flight_id,
                'sender_id' => Auth::user()->id,
                'other' => "<div class='rounded'>$group_1$group_2$group_3$group_5$group_4</div>",
                'message_from' => 'TRC'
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
            $notifier->notify($chat);

        }
        return response()->json(['status' => 'success']);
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
            'flight.arr'
        )
            // ->whereNotNull('arrival_airport_id')
            // ->whereNotNull('departure_airport_id')
            ->where('flight_id', $flight_id)
            ->first([
                'id',
                'flight_id',
                'aircraft_id',
                'airline_id',
                'flight_datetime',
                'departure_airport_id',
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

    // Get Flight Number through Airline

    public function getFlightNumbers(Request $request)
    {
        // Fetch flight numbers associated with the airline
        $flightNumbers = FlightNumber::where('airline_id', $request->airline_id)->select('id', 'flight_info')->get();
        return response()->json($flightNumbers);
    }

    // Get Upper TRC
    public function get_upperTrc_form(Request $request)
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
            'arr',
            'trcs'
        )
            ->where('id', $flight_id)
            ->first();


        $flight_details = FlightCommModalResource::make($flightSchedules)->toArray($request);
        $lastTrc = TRC::where('flight_id', $flight_id)->orderBy('id', 'desc')->first();
        return view(
            'pages.apps.flight-comms.partials.upperTrc',
            compact('lastTrc', 'flight_details')
        );
    }

    public function get_upperCKIN_form(Request $request)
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
            'arr',
            'trcs'
        )
            ->where('id', $flight_id)
            ->first();


        $flight_details = FlightCommModalResource::make($flightSchedules)->toArray($request);

        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();

        $handling_airport = "";

        $sequence_flight = \App\Models\Admin\FlightSequences::where('flight_id', $flight_id)->first();
        if (!empty($sequence_flight)) {
            $airline_id = $sequence_flight->airline_id;
            $departure_airport_id = $sequence_flight->departure_airport_id;
            $arrival_airport_id = $sequence_flight->arrival_airport_id;

            if (in_array($departure_airport_id, $h_airports)) {
                $handling_airport = $departure_airport_id;
            } elseif (in_array($arrival_airport_id, $h_airports)) {
                $handling_airport = $arrival_airport_id;
            }
        }

        $lastCkin = CKIN::where('flight_id', $flight_id)->orderBy('id', 'desc')->first();

        $staffs = Employee::with('user')->whereHas('user', function ($query) use ($handling_airport) {
            $query->where('airport_id', $handling_airport);
        })->get();

        return view(
            'pages.apps.flight-comms.partials.upperCKIN',
            compact('lastCkin', 'flight_details', 'staffs')
        );
    }

    public function get_upperARR_form(Request $request)
    {
        $flight_id = $request->flight_id;
        $lastArr = ARR::where('flight_id', $flight_id)->orderBy('id', 'desc')->first();

        return view(
            'pages.apps.flight-comms.partials.upperARR',
            compact('lastArr')
        );
    }

    public function get_fhr_form(Request $request)
    {
        $flight_id = $request->flight_id;
        $flight = Flight::select('airline_id')->where('id', $flight_id)->first();
        $lastfhr = Fhr::where('flight_id', $flight_id)->pluck('value', 'name');

        $airline_fhr_fields = \App\Models\Admin\AirlineFhrField::where('airline_id', $flight->airline_id)->get();

        return view('pages.apps.flight-comms.partials.fhr_bottom', compact('airline_fhr_fields', 'lastfhr'));
    }


    //  Get SOD Form
    public function get_sod_form(Request $request)
    {
        $flight_id = $request->flight_id;
        $groupedFlightRosters = RosterService::with(['roster', 'service', 'rosterServiceEmployees'])->get();
        return view('pages.apps.flight-comms.sod', compact('groupedFlightRosters', 'flight_id'));
    }

    public function get_pts_form(Request $request)
    {
        $flight_id = $request->flight_id;
        $flight = Flight::select('airline_id')->where('id', $flight_id)->first();
        $airline_pts_fields = AirlinePtsField::where('airline_id', $flight->airline_id)->pluck('field_name')->toArray();
        $lastpts = Pts::where('flight_id', $flight_id)->orderBy('id', 'desc')->first();

        return view('pages.apps.flight-comms.partials.pts_bottom', compact('airline_pts_fields', 'lastpts'));
    }

    public function addNewStaffData(Request $request)
    {
        $flight_id = $request->flight_id;
        $flight = Flight::where('id', $flight_id)->first();

        $airline_id = $flight->airline_id;

        $rosterservices = RosterService::where('flight_id', $flight_id)->get();

        if ($rosterservices->isNotEmpty()) {

            $rosterServiceClients = RosterServiceClient::where('flight_id', $flight_id)
                ->where('airline_id', $airline_id)
                ->get();

            $roster = Roster::where('id', $rosterservices[0]->roster_id)->first();
            $airport_id = $roster ? $roster->airport_id : 0;
        } else {

            $airport_id = 0;
            $rosterServiceClients = collect();
        }


        $emp = Employee::with('user.staffAirlineServices')
            ->whereHas('user.staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
                $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', Null);
            })
            ->orderBy('first_name')
            ->get();

        $employees = $emp->isNotEmpty() ? $emp : collect();


        return view('pages.apps.flight-comms.partials.staff_bottom', compact(
            'rosterservices',
            'flight',
            'rosterServiceClients',
            'employees'
        ));
    }

    public function staff_remove(Request $request)
    {
        $rosterServiceEmp = RosterServiceClient::findOrFail($request->id);


        $employee = Employee::find($rosterServiceEmp->employee_id);
        $service = AirlineSlaService::find($rosterServiceEmp->sla_id);

        // Record the removal action in the chat
        $group = '<table class="table chat-table">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Removed Employee</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>

                        <td>' . $service->abbr . '</td>
                        <td>' . $employee->first_name . ' ' . $employee->last_name . '</td>
                    </tr>
                </tbody>
            </table>';

        // Prepare data for the chat
        $data = [
            'flight_id' => $rosterServiceEmp->flight_id,
            'sender_id' => Auth::user()->id,
            'other' => "<div class='rounded'>$group</div>",
            'message_from' => 'STAFF',
        ];

        // Save the chat record
        $chat = Chat::create($data);

        if (!empty($chat)) {
            // Fetch all users except the sender
            $users = User::where('id', '!=', Auth::user()->id)->pluck('id');

            // Create chat recipients for each user
            $recipients = $users->map(function ($user_id) use ($chat) {
                return [
                    'chat_id' => $chat->id,
                    'recipient_id' => $user_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            });

            // Insert all recipients in a single query
            ChatRecipient::insert($recipients->toArray());
        }

        // Delete the roster service employee record
        $rosterServiceEmp->delete();

        return response()->json(['status' => 'success']);
    }

    public function staff_save(Request $request)
    {

        $roster_services = $request->services;
        $serviceTimes = $request->serviceTimes;
        $serviceEmployees = $request->serviceEmployees;

        foreach ($roster_services as $service) {
            if ($service['ischecked'] != 1) {
                continue; // Skip unselected services
            }

            $roster_id = $service['roster_id'];
            $service_id = $service['service_id'];
            $airline_id = $service['airline_id'];
            $flight_id = $service['flight_id'];

            foreach ($serviceTimes as $serviceTime) {
                $start_time_act = $serviceTime['startTimeAct'] ? Carbon::parse($serviceTime['startTimeAct'])->format('Y-m-d H:i') : null;
                $release_time_act = $serviceTime['releaseTimeAct'] ? Carbon::parse($serviceTime['releaseTimeAct'])->format('Y-m-d H:i') : null;

                $ros = RosterServiceClient::where('employee_id', $serviceTime['employee_id'])
                    ->where('sla_id', $service_id)->where('flight_id', $flight_id)
                    ->first();

                if (!empty($ros)) {
                    $ros->update([
                        'actual_time_in' => $start_time_act,
                        'actual_time_out' => $release_time_act,
                        'updated_at' => now(),
                    ]);
                }
            }

            // Check if employees are assigned to this service
            if (!isset($serviceEmployees[$service_id])) {
                continue;
            }
            // Iterate over all employees assigned to this service
            foreach ($serviceEmployees[$service_id] as $employee_id) {
                // Find the matching service time for the current employee
                $serviceTime = collect($serviceTimes)->firstWhere('employee_id', $employee_id);

                if (!$serviceTime) {
                    continue; // Skip if no matching service time is found
                }

                // Extract SLA, planned, and actual times
                $startTimeSla = $serviceTime['startTimeSla'];
                $releaseTimeSla = $serviceTime['releaseTimeSla'];
                $startTimePln = $serviceTime['startTimePln'];
                $releaseTimePln = $serviceTime['releaseTimePln'];
                $startTimeAct = $serviceTime['startTimeAct'];
                $releaseTimeAct = $serviceTime['releaseTimeAct'];

                // Get the roster
                $roster = Roster::where('id', $roster_id)->first();
                if (!$roster) {
                    continue; // Skip if roster not found
                }

                // Update or create the roster service
                $rosterService = RosterService::updateOrCreate(
                    [
                        'roster_id' => $roster_id,
                        'flight_id' => $flight_id,
                        'service_id' => $service_id,
                    ],
                    [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

                // Convert times to the desired format
                $formattedDate = Carbon::parse($startTimeSla)->format('Y-m-d');
                $sla_time_in = Carbon::parse($startTimeSla)->format('Y-m-d H:i');
                $sla_time_out = Carbon::parse($releaseTimeSla)->format('Y-m-d H:i');
                $start_time_act = $startTimeAct ? Carbon::parse($startTimeAct)->format('Y-m-d H:i') : null;
                $release_time_act = $releaseTimeAct ? Carbon::parse($releaseTimeAct)->format('Y-m-d H:i') : null;
                $start_time_pln = $startTimePln ? Carbon::parse($startTimePln)->format('Y-m-d H:i') : null;
                $release_time_pln = $releaseTimePln ? Carbon::parse($releaseTimePln)->format('Y-m-d H:i') : null;

                // Get department ID from Employee
                $employee = Employee::where('id', $employee_id)->select('department_id')->first();
                if (!$employee) {
                    continue; // Skip if employee not found
                }

                // Get dep, arr, and turnaround services
                $rosterDate = RosterServiceClient::where('roster_id', $roster_id)
                    ->select('dep_service', 'arr_service', 'turn_around_service')
                    ->first();

                if (!$rosterDate) {
                    continue; // Skip if roster date not found
                }

                // Create a new roster service client
                RosterServiceClient::create([
                    'roster_id' => $roster->id,
                    'roster_service_id' => $rosterService->id,
                    'employee_id' => $employee_id,
                    'department_id' => $employee->department_id,
                    'airline_id' => $airline_id,
                    'flight_id' => $flight_id,
                    'airport_id' => $roster->airport_id,
                    'roster_type_id' => 1,
                    'sla_id' => $service_id,
                    'is_active' => 1,
                    'date' => $formattedDate,
                    'time_in' => $start_time_pln,
                    'time_out' => $release_time_pln,
                    'actual_time_in' => $start_time_act,
                    'actual_time_out' => $release_time_act,
                    'dep_service' => $rosterDate->dep_service,
                    'arr_service' => $rosterDate->arr_service,
                    'turn_around_service' => $rosterDate->turn_around_service,
                    'sla_time_in' => $sla_time_in,
                    'sla_time_out' => $sla_time_out,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'user_id' => Auth::user()->id,
                    'last_modified_by_id' => Auth::user()->id,
                    'user_ip' => $request->ip(),
                ]);
            }
        }




        if (!empty($serviceEmployees)) {
            $group = '';
            $group .= '<table class="table chat-table">
             <thead>
                <tr>
                    <th>Service Name</th>
                    <th>Employee Names</th>
                </tr>
            </thead>
            <tbody>';

            foreach ($serviceEmployees as $service_id => $employee_ids) {
                // Fetch the service name from your service table (assuming you have a Service model)
                $service = AirlineSlaService::find($service_id);


                if ($service) {
                    // Fetch the employee names from the Employee model
                    $employeeNames = Employee::whereIn('id', $employee_ids)
                        ->selectRaw('CONCAT(first_name, " ", last_name) as full_name')
                        ->pluck('full_name')
                        ->implode(', ');

                    // Append the service and employee names to the table
                    $group .= '<tr>
                      <td>' . $service->abbr . '</td>
                      <td>' . $employeeNames . '</td>
                   </tr>';
                }
            }

            $group .= '</tbody></table>';

            // Clean up the HTML string
            $group = trim(preg_replace('/\s+/', ' ', $group));

            // Prepare data for the chat
            $data = [
                'flight_id' => $request->flight_id,
                'sender_id' => Auth::user()->id,
                'other' => "<div class='rounded'>$group</div>",
                'message_from' => 'STAFF',
            ];

            // Save the chat record
            $chat = Chat::create($data);

            if (!empty($chat)) {
                // Fetch all users except the sender
                $users = User::where('id', '!=', Auth::user()->id)->pluck('id');

                // Create chat recipients for each user
                $recipients = $users->map(function ($user_id) use ($chat) {
                    return [
                        'chat_id' => $chat->id,
                        'recipient_id' => $user_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                });

                // Insert all recipients in a single query
                ChatRecipient::insert($recipients->toArray());
            }
        }

        return response()->json(['status' => 'success']);
    }
}
