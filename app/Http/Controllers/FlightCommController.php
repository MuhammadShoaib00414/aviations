<?php

namespace App\Http\Controllers;

use App\Http\Controllers\PDFController;
use App\Services\FlightDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Smalot\PdfParser\Parser;

use App\Models\Admin\AirlineSSRSetting;
use Carbon\Carbon;
use App\Models\Arr;
use App\Models\Dsr;
use App\Models\Fhr;
use App\Models\Occ;
use Illuminate\Support\Facades\Log;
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
use App\Models\HRM\StaffAirlineSla;
use Flasher\Laravel\Facade\Flasher;
use App\Models\Admin\FlightSchedule;
use App\Services\FlightChatNotifier;
use App\Models\Admin\AirlinePtsField;
use App\Models\Admin\FlightSequences;
use App\Models\Admin\AirlineSlaService;
use App\Models\HRM\RosterServiceClient;
use Yajra\DataTables\Facades\DataTables;
use App\Jobs\SendFavoriteFlightNotification;
use App\Http\Resources\FlightCommModalResource;
use App\Services\EmployeePermissionService;
use App\Models\Module;

class FlightCommController extends Controller
{

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {
        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {
        // Save User Page Visit Activity

        $module = Module::where('name', 'Flight Comms')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $currentDate = Carbon::now();
        $today = $currentDate->format('l, d F Y');
        return view('pages.apps.flight-comms.flight-comms', compact('today'));
    }

    public function toggleFavorite(Request $request, $flightId)
    {
        $userId = auth()->id();

        $favorite = FavoriteFlight::where('user_id', $userId)
            ->where('flight_id', $flightId)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $status = 'removed';
            $message = 'Favorite removed';
        } else {
            FavoriteFlight::updateOrCreate(
                ['user_id' => $userId, 'flight_id' => $flightId],
                []
            );
            $status = 'added';
            $message = 'Favorite added';
        }
        SendFavoriteFlightNotification::dispatch(auth()->user(), $flightId, $status);

        Flasher::addSuccess($message);

        return response()->json([
            'flasher' => Flasher::render(),
            'message' => $message,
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
                ->filter(fn($id) => is_numeric($id) && $id > 0); // Only positive valid IDs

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
        $now = Carbon::now();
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

            ->whereNotNull(['airline_id', 'arrival_airport_id', 'departure_airport_id'])
            ->where('status', '<>', 'Removed')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where(function ($q) use ($startDate, $endDate) {
                    // For departure flights - check departure time
                    $q->whereBetween('scheduled_departure_time', [$startDate, $endDate]);
                })->orWhere(function ($q) use ($startDate, $endDate) {
                    // For arrival flights - check arrival time
                    $q->whereBetween('scheduled_arrival_time', [$startDate, $endDate]);
                });
            });

        // ->where(function ($query) use ($now) {
        //    $query->whereTime('scheduled_departure_time', '>', $now->toTimeString())
        //    ->whereTime('scheduled_arrival_time', '>', $now->toTimeString());
        // });

        // Filter flights based on airport
        if ($airport_id == 2738) {
            // For airport 2738, show all handling airport flights
            $query->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            });
        } else if ($airport_id) {
            // For specific airport, only show departure or arrival flights
            $query->where(function ($q) use ($airport_id) {
                $q->where('departure_airport_id', $airport_id)
                    ->orWhere('arrival_airport_id', $airport_id);
            });
        } else {
            // Default case: show all handling airport flights
            $query->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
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
//
//    public function flightCommsDataNew(Request $request)
//    {
//        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
//        $currentDate = Carbon::parse($request->date);
//        $startDate = $currentDate->startOfDay();
//        $endDate = $currentDate->copy()->endOfDay();
//        $flight_id = \Request::get('flight_id');
//
//
//        $userId = auth()->id();
//        $employeeId = Employee::where('user_id', $userId)->value('id');
//
//        if ($employeeId) {
//            // Get flight IDs that exist in both roster_service_employee AND flights tables
//            $newFavoriteFlights = RosterServiceClient::where('employee_id', $employeeId)
//                ->whereExists(function ($query) {
//                    $query->select(DB::raw(1))
//                        ->from('flights')
//                        ->whereColumn('flights.id', 'roster_service_employee.flight_id');
//                })
//                ->whereNotExists(function ($query) use ($userId) {
//                    $query->select(DB::raw(1))
//                        ->from('favorite_flights')
//                        ->whereColumn('favorite_flights.flight_id', 'roster_service_employee.flight_id')
//                        ->where('favorite_flights.user_id', $userId);
//                })
//                ->distinct('flight_id')
//                ->pluck('flight_id');
//
//            if ($newFavoriteFlights->isNotEmpty()) {
//                $data = $newFavoriteFlights->map(function ($flightId) use ($userId) {
//                    return [
//                        'user_id' => $userId,
//                        'flight_id' => $flightId,
//                        'created_at' => now(),
//                        'updated_at' => now()
//                    ];
//                })->toArray();
//
//                // Insert in chunks to avoid issues
//                foreach (array_chunk($data, 100) as $chunk) {
//                    FavoriteFlight::insert($chunk);
//                }
//            }
//        }
//
//        $favFlightIds = FavoriteFlight::where('user_id', $userId)->pluck('flight_id')->toArray();
//
//        $favFlightIds = FavoriteFlight::where('user_id', $userId)->pluck('flight_id')->toArray();
//
//
//
//
//        $query = Flight::select('id', 'flight_info', 'airline_id', 'departure_airport_id',
//            'arrival_airport_id', 'scheduled_departure_time', 'scheduled_arrival_time', 'status',
//            'aircraft_id','aircraft_type_id', 'std', 'atd', 'sta', 'ata','eta','etd')
//            ->with([
//                'airline:id,picture,mobile_logo', 'departureAirport:id,iata_code', 'arrivalAirport:id,iata_code', 'aircraft:id,name,aircraft_type_id',
//                'aircraftType:id,icao', 'flightDelays:id,flight_id,delay_type,delay_code,delay_date'
//            ])
//            ->withCount([
//                'chats',
//                'chats as unseen_chats_count' => function ($query) {
//                    $query->join('chat_recipients', 'chats.id', '=', 'chat_recipients.chat_id')
//                        ->where('chat_recipients.recipient_id', auth()->user()->id ?? 0)
//                        ->where('chat_recipients.is_seen', 0);
//                }
//            ])
//            ->whereNotNull(['airline_id', 'arrival_airport_id', 'departure_airport_id'])
//            ->where('status', '<>', 'Removed')
//            ->where(function ($query) use ($startDate, $endDate) {
//                $query->where('scheduled_arrival_time', '>=', $startDate)
//                    ->where('scheduled_departure_time', '<=', $endDate);
//            })
//            ->where(function ($query) use ($h_airports) {
//                $query->whereIn('departure_airport_id', $h_airports)
//                    ->orWhereIn('arrival_airport_id', $h_airports);
//            });
//
//        $flights = $query->orderByRaw("
//        CASE
//            WHEN arrival_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_arrival_time
//            WHEN departure_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_departure_time
//        END ASC
//    ")->get();
//
//        //DEPARTURE FLIGHTS
//        $departure_flights = $flights->filter(function ($schedule) use ($h_airports) {
//            return in_array($schedule->departure_airport_id, $h_airports);
//        });
//
//        $departure_flights = $departure_flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
//            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
//                return null;
//            }
//            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag
//
//            return [
//                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render(),
//
//            ];
//        })->filter()->values();
//        //DEPARTURE FLIGHTS
//
//        //ARRIVAL FLIGHTS
//        $arrival_flights = $flights->filter(function ($schedule) use ($h_airports) {
//            return in_array($schedule->arrival_airport_id, $h_airports);
//        });
//
//        $arrival_flights = $arrival_flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
//            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
//                return null;
//            }
//            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag
//
//            return [
//                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
//            ];
//        })->filter()->values();
//        //ARRIVAL FLIGHTS
//
//        //ALL FLIGHTS
//        $all_flights = $flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
//            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
//                return null;
//            }
//            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag
//
//            return [
//                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render(),
//                'flight_id' =>  $item->id
//            ];
//        })->filter()->values();
//        //ARRIVAL FLIGHTS
//
//        // MY FAVORITE FLIGHTS
//        $my_flights = $flights->filter(function ($item) use ($favFlightIds) {
//            return in_array($item->id, $favFlightIds);
//        })->map(function ($item) use ($h_airports, $flight_id) {
//            $item->is_favorite = true; // All are favorites, so mark as true
//
//            return [
//                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
//            ];
//        })->values();
//
//        //CANCELLED FLIGHTS
//        $cancelled_flights = $flights->filter(function ($schedule) {
//            return ($schedule->status == "Cancelled");
//        });
//
//        $cancelled_flights = $cancelled_flights->map(function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
//            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
//                return null;
//            }
//            $item->is_favorite = in_array($item->id, $favFlightIds); // inject favorite flag
//
//            return [
//                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
//            ];
//        })->filter()->values();
//        //CANCELLED FLIGHTS
//
//        $newMessageAlert = ChatRecipient::where([
//            'recipient_id' => auth()->user()->id ?? 0,
//            'is_seen' => 0
//        ])
//            ->where('created_at', '>=', Carbon::now()->subSeconds(5))
//            ->count();
//        return response()->json([
//            'departure_flights' => $departure_flights,
//            'arrival_flights' => $arrival_flights,
//            'all_flights' => $all_flights,
//            'cancelled_flights' => $cancelled_flights,
//            'newMessageAlert' => $newMessageAlert,
//            'my_flights' => $my_flights,
//        ]);
//    }

    public function flightCommsDataNew(Request $request)
    {
        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


//        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $h_airports = $AuthEmployeeAirportIds;

        $currentDate = Carbon::parse($request->date);
        $startDate   = $currentDate->copy()->startOfDay();
        $endDate     = $currentDate->copy()->endOfDay();
        $flight_id   = $request->get('flight_id');
        $userId      = auth()->id();

        // ==== FAVORITES SYNC ====
        if ($employeeId = Employee::where('user_id', $userId)->value('id')) {
            $newFavoriteFlights = RosterServiceClient::where('employee_id', $employeeId)
                ->whereExists(fn($q) => $q->select(DB::raw(1))
                    ->from('flights')
                    ->whereColumn('flights.id', 'roster_service_employee.flight_id'))
                ->whereNotExists(fn($q) => $q->select(DB::raw(1))
                    ->from('favorite_flights')
                    ->whereColumn('favorite_flights.flight_id', 'roster_service_employee.flight_id')
                    ->where('favorite_flights.user_id', $userId))
                ->distinct('flight_id')
                ->pluck('flight_id');

            if ($newFavoriteFlights->isNotEmpty()) {
                $data = $newFavoriteFlights->map(fn($fid) => [
                    'user_id'    => $userId,
                    'flight_id'  => $fid,
                    'created_at' => now(),
                    'updated_at' => now()
                ])->toArray();

                foreach (array_chunk($data, 100) as $chunk) {
                    FavoriteFlight::insert($chunk);
                }
            }
        }

        $favFlightIds = FavoriteFlight::where('user_id', $userId)->pluck('flight_id')->toArray();

        // ==== BASE FLIGHT QUERY ====
        $flights = Flight::select(
            'id', 'flight_info', 'airline_id', 'departure_airport_id',
            'arrival_airport_id', 'scheduled_departure_time', 'scheduled_arrival_time',
            'status', 'aircraft_id','aircraft_type_id', 'std', 'atd', 'sta', 'ata', 'eta', 'etd'
        )
            ->with([
                'airline:id,picture,mobile_logo',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraft:id,name,aircraft_type_id',
                'aircraftType:id,icao',
                'flightDelays:id,flight_id,delay_type,delay_code,delay_date'
            ])
            ->withCount([
                'chats',
                'chats as unseen_chats_count' => function ($q) use ($userId) {
                    $q->join('chat_recipients', 'chats.id', '=', 'chat_recipients.chat_id')
                        ->where('chat_recipients.recipient_id', $userId)
                        ->where('chat_recipients.is_seen', 0);
                }
            ])
            ->whereNotNull(['airline_id', 'arrival_airport_id', 'departure_airport_id'])
            ->where('status', '<>', 'Removed')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            })
            ->where(function ($q) use ($h_airports) {
                $q->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->orderByRaw("
            CASE
                WHEN arrival_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_arrival_time
                WHEN departure_airport_id IN (" . implode(',', $h_airports) . ") THEN scheduled_departure_time
            END ASC
        ")
            ->get();

        // ==== HELPER FUNCTION ====
        $transformFlight = function ($item) use ($h_airports, $flight_id, $startDate, $endDate, $favFlightIds) {
            if ($this->isFlightOutsideDateRange($item, $h_airports, $startDate, $endDate)) {
                return null;
            }
            $item->is_favorite = in_array($item->id, $favFlightIds);
            return [
                'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render(),
                'flight_id'     => $item->id
            ];
        };

        // ==== CATEGORIZE FLIGHTS ====
        $departure_flights = $flights->filter(fn($f) => in_array($f->departure_airport_id, $h_airports))
            ->map($transformFlight)->filter()->values();

        $arrival_flights   = $flights->filter(fn($f) => in_array($f->arrival_airport_id, $h_airports))
            ->map($transformFlight)->filter()->values();

        $all_flights       = $flights->map($transformFlight)->filter()->values();

        $my_flights        = $flights->filter(fn($f) => in_array($f->id, $favFlightIds))
            ->map(function ($item) use ($h_airports, $flight_id) {
                $item->is_favorite = true;
                return [
                    'timeline_item' => view('pages.apps.flight-comms.timeline_item', compact('item', 'h_airports', 'flight_id'))->render()
                ];
            })->values();

        $cancelled_flights = $flights->filter(fn($f) => $f->status === "Cancelled")
            ->map($transformFlight)->filter()->values();

        // ==== NEW MESSAGE ALERT ====
        $newMessageAlert = ChatRecipient::where([
            'recipient_id' => $userId,
            'is_seen'      => 0
        ])->where('created_at', '>=', now()->subSeconds(5))->count();

        return response()->json([
            'departure_flights' => $departure_flights,
            'arrival_flights'   => $arrival_flights,
            'all_flights'       => $all_flights,
            'cancelled_flights' => $cancelled_flights,
            'my_flights'        => $my_flights,
            'newMessageAlert'   => $newMessageAlert,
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
        $flight_messages = Messages::with('mergeMessage')->where('flight_id', $flight_id)->orderBy('received_datetime', 'DESC')->get();

        $flight_messages = collect($flight_messages->toArray());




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

        //Get Flight Airport
        $flight_airport = $flightSchedules->departure_airport_id;
        $airport_name = Airport::where('id', $flightSchedules->departure_airport_id)->select('icao_code', 'iata_code')->first();
        $airportIataIcao = $airport_name->iata_code . "|" . $airport_name->icao_code;
        $flight_airline_id = $flightSchedules->airline_id;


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


        // Get SSR Airline Setting
        $ssrSetting = AirlineSSRSetting::where('airline_id', $flight_details['airline_id'])->first();
        $ssr = $ssrSetting ? json_decode($ssrSetting->ssr_value, true) : [];



        return view(
            'pages.apps.flight-comms.flight-comms-detail',
            compact(
                'flight_details',
                'flight_messages',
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
                'lastTrc',
                'flight_airport',
                'airportIataIcao',
                'flight_airline_id',
                'ssr',
            )
        );
    }

    public function trc_save(Request $request, FlightChatNotifier $notifier)
    {
        $data = $request->all();

        // ❌ Block processing if only flight_id is received
        if (count($data) === 1 && $request->has('flight_id')) {
            return response()->json([
                'success' => false,
            ]);
        }

        trc_save($request, $notifier);

        $aircraft_type_icao = optional(AircraftType::find($request->aircraft_type_id))->icao ?? '';

        $aircraft_icao = Aircraft::find($request->aircraft_id)?->icao_code ?? '';




        return response()->json([
            'aircraft_type_icao' => $aircraft_type_icao,
            'aircraft_icao' => $aircraft_icao,
        ]);
    }


    public function check_in_save(Request $request, FlightChatNotifier $notifier)
    {
        //        dd($request->all());
        $data = $request->all();

        // ❌ Block processing if only flight_id and ckin_web are received (no actual check-in data)
        if (count($data) === 2 && $request->has('flight_id') && $request->has('ckin_web')) {
            return response()->json([
                'success' => false,
            ]);
        }

        $flight_id = $request->flight_id;

        ckin_save($request, $notifier);

        $aircraft_type_icao = optional(AircraftType::find($request->aircraft_type_id))->icao ?? '';
        $aircraft_icao = Aircraft::find($request->aircraft_id)?->icao_code ?? '';

        $flight = Flight::where('id', $flight_id)->first();
        $flight_details = \App\Http\Resources\FlightWatchModalResource::make($flight)->toArray($request);


        $capacity_f = !empty($flight_details['flight']['capacity_f']) ? 'F' : '';
        $capacity_j = !empty($flight_details['flight']['capacity_j']) ? 'J' : '';
        $capacity_c = !empty($flight_details['flight']['capacity_c']) ? 'C' : '';
        $capacity_s = !empty($flight_details['flight']['capacity_s']) ? 'S' : '';
        $capacity_w = !empty($flight_details['flight']['capacity_w']) ? 'W' : '';
        $capacity_m = !empty($flight_details['flight']['capacity_m']) ? 'M' : '';
        $capacity_y = !empty($flight_details['flight']['capacity_y']) ? 'Y' : '';

        $dep_iata = $flight_details['departure_airport']['iata_code'];
        $arr_iata = $flight_details['arrival_airport']['iata_code'];


        $ckin_staff_names = [];
        $gate_staff_names = [];
        $gate_spvr_staff_names = [];
        $spvr_names = [];


        $ckin_staffs = $request->ckin_staff;
        if (!empty($ckin_staffs)) {
            $ckin_staffs = json_decode($ckin_staffs, true);
            foreach ($ckin_staffs as $key => $ckin_staff) {
                $ckin_staff_names[] = $ckin_staff['name'];
            }
        }

        $gate_staffs = $request->gate_staff;
        if (!empty($gate_staffs)) {
            $gate_staffs = json_decode($gate_staffs, true);
            foreach ($gate_staffs as $key => $gate_staff) {
                $gate_staff_names[] = $gate_staff['name'];
            }
        }

        $gate_spvrs = $request->gate_spvr;

        if (!empty($gate_spvrs)) {
            $gate_spvrs = json_decode($gate_spvrs, true);
            foreach ($gate_spvrs as $key => $gate_spvr) {
                $gate_spvr_staff_names[] = $gate_spvr['name'];
            }
        }


        $spvrs = $request->spvr;
        if (!empty($spvrs)) {
            $spvrs = json_decode($spvrs, true);
            foreach ($spvrs as $key => $spvr) {
                $spvr_names[] = $spvr['name'];
            }
        }

        $ckin_staff_names = implode(', ', $ckin_staff_names);
        $gate_staff_names = implode(', ', $gate_staff_names);
        $gate_spvr_staff_names = implode(', ', $gate_spvr_staff_names);
        $spvr_names = implode(', ', $spvr_names);





        return response()->json([
            'flight_id' => $flight_id,
            'aircraft_type_icao' => $aircraft_type_icao,
            'aircraft_icao' => $aircraft_icao,
            'capacity_f' => $capacity_f,
            'capacity_j' => $capacity_j,
            'capacity_c' => $capacity_c,
            'capacity_s' => $capacity_s,
            'capacity_w' => $capacity_w,
            'capacity_m' => $capacity_m,
            'capacity_y' => $capacity_y,
            'dep_iata' => $dep_iata,
            'arr_iata' => $arr_iata,
            'ckin_staff_names' => $ckin_staff_names,
            'gate_staff_names' => $gate_staff_names,
            'gate_spvr_staff_names' => $gate_spvr_staff_names,
            'spvr_names' => $spvr_names,

        ]);
    }

    public function get_chat(Request $request, FlightChatNotifier $notifier)
    {

        $flight_id = $request->flight_id;
        $chats = Chat::with('user', 'user.airport')->where('flight_id', $flight_id)
            ->orderBy('created_at')->get();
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

        return response()->json(['message' => 'Chat sent']);
    }

    public function attach_send(Request $request, FlightChatNotifier $notifier)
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

            // Create chat record
            $chat = new Chat;
            $chat->flight_id = $request->flight_id;
            $chat->sender_id = Auth::user()->id;
            $chat->attachment = $destinationPath . $file_name;
            $chat->file_name = $file->getClientOriginalName();
            $chat->type = $request->type;
            $chat->message = $request->message_attach;
            $chat->save();

            // Process PDF if the file is a PDF
            if ($file_extension === 'pdf') {
                // Define PDF destination path
                $pdfDestinationPath = public_path('pdf');

                // Ensure PDF directory exists
                if (!file_exists($pdfDestinationPath)) {
                    mkdir($pdfDestinationPath, 0777, true);
                }

                // Copy file to PDF directory for processing
                $pdfFileName = time() . '_' . $file->getClientOriginalName();
                $pdfFilePath = $pdfDestinationPath . '/' . $pdfFileName;
                copy(public_path($destinationPath . $file_name), $pdfFilePath);

                // Get the flight record
                $flight = Flight::find($request->flight_id);
                if (!$flight) {
                    // Delete the uploaded files
                    @unlink($pdfFilePath);
                    @unlink(public_path($destinationPath . $file_name));

                    // Delete the chat record
                    $chat->delete();

                    return response()->json([
                        'error' => true,
                        'message' => 'Flight not found',
                        'showToast' => true
                    ], 400);
                }

                // Get flight number from PDF
                $parser = new Parser();
                $pdf = $parser->parseFile($pdfFilePath);
                $pdfText = $pdf->getText();

                // Extract flight number from PDF (using the same logic as PDFController)
                $parsedData = app(FlightDataService::class)->parseFlightData($pdfText);

                // Validate flight date from PDF matches flight datetime
                if (!empty($parsedData['flight_date']) && !empty($flight->flight_datetime)) {
                    // Parse PDF date format (e.g., "02AUG25" to date)
                    $pdfDate = $parsedData['flight_date'];
                    try {
                        // Convert PDF date format like "02AUG25" to Carbon date
                        $pdfDateTime = \Carbon\Carbon::createFromFormat('dMy', $pdfDate);
                        $flightDateTime = \Carbon\Carbon::parse($flight->flight_datetime);

                        // Compare only the date part (ignore time)
                        if (!$pdfDateTime->isSameDay($flightDateTime)) {
                            // Delete the uploaded files
                            @unlink($pdfFilePath);
                            @unlink(public_path($destinationPath . $file_name));

                            // Delete the chat record
                            $chat->delete();

                            return response()->json([
                                'error' => true,
                                'message' => "PDF date does not match flight date",
                                'showToast' => true
                            ], 400);
                        }
                    } catch (\Exception $e) {
                        // If date parsing fails, log but continue (don't block the upload)
                        \Log::warning('Failed to parse flight date from PDF: ' . $pdfDate);
                    }
                }

                $flightNumber = str_replace(' ', '', $flight->flight_info);
                if (!empty($parsedData['flight']) && $flightNumber !== $parsedData['flight']) {
                    // Delete the uploaded files
                    @unlink($pdfFilePath);
                    @unlink(public_path($destinationPath . $file_name));

                    // Delete the chat record
                    $chat->delete();

                    return response()->json([
                        'error' => true,
                        'message' => "PDF does not match this flight",
                       'showToast' => true
                    ], 400);
                }

                if($parsedData['file_type'] == 'LOADSHEET' && $request->type != 'Lds'){
                    return response()->json([
                        'error' => true,
                        'message' => "Select the correct Flight type",
                        'showToast' => true
                    ], 400);
                }

                // Process the PDF if flight numbers match
                app(PDFController::class)->processPDF($pdfFilePath, $request->flight_id);
            }

            return response()->json([
                'type' => $type,
                'file_path' => asset($destinationPath . $file_name),
                'file_extension' => $file_extension,
                'message_attach' => $request->message_attach,
                'success' => true,
                'message' => $file_extension === 'pdf' ? 'PDF processed and attached successfully' : 'File attached successfully'
            ]);

            // $notifier->notify($chat);
        }
        return response()->json(['message' => 'Chat sent',]);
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
        $data = $request->all();

        // ❌ Block processing if only flight_id is received
        if (count($data) === 1 && $request->has('flight_id')) {
            return response()->json([
                'success' => false,
            ]);
        }

        ssr_save($request, $notifier);
        return response()->json(['status' => 'success']);
    }

    public function arr_save(Request $request, FlightChatNotifier $notifier)
    {
        arr_save($request, $notifier);
        return response()->json(['status' => 'success']);
    }

    public function dsr_save(Request $request, FlightChatNotifier $notifier)
    {
        $flight_info = FlightNumber::where('id', $request->flight_no)->value('flight_info');

        dsr_save($request, $notifier);
        return response()->json([
            'status' => 'success',
            'flight_info' => $flight_info,
        ]);
    }

    public function fhr_save(Request $request, FlightChatNotifier $notifier)
    {
        $data = $request->all();

        // ❌ Block processing if only flight_id is received
        if (count($data) === 1 && $request->has('flight_id')) {
            return response()->json([
                'success' => false,
            ]);
        }
        fhr_save($request, $notifier);
        return response()->json(['status' => 'success']);
    }

    public function occ_save(Request $request, FlightChatNotifier $notifier)
    {
        $flight_id = $request->flight_id;
        $flight_ids  = occ_save($request, $notifier);

        return response()->json([
            'status' => true,
            'flight_ids' => $flight_ids,
        ]);
    }

    public function pts_save(Request $request, FlightChatNotifier $notifier)
    {
        $data = $request->all();

        // ❌ Block processing if only flight_id is received
        if (count($data) === 1 && $request->has('flight_id')) {
            return response()->json([
                'success' => false,
            ]);
        }

        $flight_id = $request->flight_id;
        pts_save($request, $notifier);
        return response()->json($flight_id);
    }

    public function highlightChanges($original, $new)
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
        //        dd($request->all());
        $flight_id = $request->flight_id;
        $airport_id = $request->airport_id;
        $date = $request->date;
        $date = \Illuminate\Support\Carbon::parse($date)->format('Y-m-d');
        $startDate = Carbon::parse($date . ' 00:00:00');
        $endDate = Carbon::parse($date . ' 11:59:59');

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





        // if Roster Data exist
        $groupedFlightRosters = RosterService::with(['roster', 'service', 'rosterServiceEmployees'])->get();


        return view('pages.apps.flight-comms.sod', compact(
            'groupedFlightRosters',
            'flight_id',
            'flights',
            'startDate',
            'endDate'
        ));
    }

    public function get_pts_form(Request $request)
    {
        $flight_id = $request->flight_id;
        $flight = Flight::select('airline_id')->where('id', $flight_id)->first();
        $airline_pts_fields = AirlinePtsField::where('airline_id', $flight->airline_id)->pluck('field_name')->toArray();
        $lastpts = Pts::where('flight_id', $flight_id)->orderBy('id', 'desc')->first();

        return view('pages.apps.flight-comms.partials.pts_bottom', compact('airline_pts_fields', 'lastpts'));
    }

    public function addStaffModel(Request $request)
    {
        $validated = $request->validate([
            'flight_id'  => 'exists:flights,id',
            'airport_id' => 'required|exists:airports,id',
            'date'       => 'required',
        ]);

        $flight_id    = $validated['flight_id'];
        $airport_id   = $validated['airport_id'];
        $airline_id   = $request->airline_id;
        $airport_name = $request->airport_name;
        $date         = $request->date;
        $date         = \Illuminate\Support\Carbon::parse($date)->format('Y-m-d');
        $startDate    = Carbon::parse($date . ' 00:00:00');
        $endDate      = Carbon::parse($date . ' 11:59:59');

        $firstQuery = DB::table('flights')
            ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->join('services', 'airline_sla.service_id', '=', 'services.id')
            ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type', 'services.color')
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
            ->join('services', 'airline_sla.service_id', '=', 'services.id')
            ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type', 'services.color')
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
            ->join('services', 'airline_sla.service_id', '=', 'services.id')
            ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type', 'services.color')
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
            ->whereHas('staffAirlineServices', function ($query) use ($airline_id) {
                $query->where('airline_id', $airline_id)
                    ->whereNotNull('service_id');
            })

            ->whereHas('staffAirports', function ($query) use ($airline_id) {
                $query->where('airline_id', $airline_id);
            })
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get();
        // dd($employees);

        return view('pages.apps.flight-comms.partials.add_staff_model', compact('flights', 'employees', 'airport_name', 'flight_id', 'roster', 'startDate', 'endDate'));

        //        return view('partials.modals.add_staff_form_popup', compact('flights', 'employees', 'airport_name', 'flight_id', 'roster', 'startDate', 'endDate','flight_airport_id'));
    }

    public function flightCommStaffSave(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'airport_id' => 'required|integer',
                'date' => 'required|date',
                'airline_id' => 'required|integer',
                'flight_id' => 'required|integer',
            ]);

            $date = Carbon::createFromFormat('d-M-Y', $request->date)->format('Y-m-d');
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

            $responseServices = [];

            $grouped = collect($request->services)->groupBy('service_id');

            foreach ($grouped as $service_id => $entries) {
                $service = AirlineSlaService::find($service_id);
                $serviceAbbr = $service ? $service->abbr : 'Unknown';

                $employeeNames = [];

                foreach ($entries as $entry) {
                    $employee = Employee::find($entry['employee_id']);
                    if ($employee) {
                        $employeeNames[] = trim($employee->first_name . ' ' . $employee->last_name);
                    }
                }

                $responseServices[] = [
                    'service' => $serviceAbbr,
                    'employeeNames' => implode(', ', $employeeNames),
                ];
            }


            // Save User Activity Here
            if (!is_null($services)) {
                $Flight = !is_null($flight_id) ? Flight::find($flight_id, ['flight_info', 'airline_id', 'departure_airport_id', 'arrival_airport_id']) : null;
                $DepAirport = !is_null($Flight) && !is_null($Flight->departure_airport_id) ? Airport::find($Flight->departure_airport_id, ['iata_code']) : null;
                $ArrAirport = !is_null($Flight) && !is_null($Flight->arrival_airport_id) ? Airport::find($Flight->arrival_airport_id, ['iata_code']) : null;
                $depCode = optional($DepAirport)->iata_code ?? 'N/A';
                $arrCode = optional($ArrAirport)->iata_code ?? 'N/A';
                $sector = $depCode . '-' . $arrCode;


                $groupedServices = collect($services)
                    ->groupBy('service_id')
                    ->map(function ($group, $serviceId) {
                        $employeeNames = $group->map(function ($item) {
                            $employee = $item['employee_id'] ? Employee::find($item['employee_id'], ['name']) : null;
                            return $employee->name ?? 'N/A';
                        })
                            ->unique()
                            ->filter()
                            ->implode(', ');

                        $service = !is_null($serviceId) ? AirlineSlaService::find($serviceId) : null;
                        $serviceAbbr = $service ? $service->abbr : 'N/A';

                        return [
                            'key' => $serviceAbbr,
                            'value' => $employeeNames ?  $employeeNames : 'N/A'
                        ];
                    })
                    ->values()
                    ->toArray();


                $CreatedValue = array_merge([['key' => 'Sector', 'value' => $sector]], $groupedServices);

                $module = Module::where('name', 'Flight Comms STAFF')->first();


                SaveUserActivity(
                    [
                        'moduleId' => !is_null($module) ? $module->id : null,
                        'action' =>  'Created',
                        'createdValue' =>  $CreatedValue,
                        'name' => !is_null($Flight) && !is_null($Flight->flight_info) ? $Flight->flight_info : '',
                        'airlineId' => !is_null($Flight) && !is_null($Flight->airline_id) ? $Flight->airline_id : null,
                    ]
                );
            }






            return response()->json([
                'services' => $responseServices,
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the roster: ' . $e->getMessage(),
            ], 500);
        }
    }



    // Delete Chat Message

    public function deleteChatMessage($id)
    {
        $chat = Chat::findOrFail($id);

        if ($chat->sender_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $chat->deleted_at = now();
        $chat->save();

        return response()->json(['success' => true]);
    }
}
