<?php

namespace App\Http\Controllers;

use App\Services\EmployeePermissionService;
use DB;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Aircraft;
use Illuminate\Support\Carbon;
use App\Models\Admin\AircraftType;
use App\Models\Admin\FlightNumber;
use App\Models\Module;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Cache;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class FlightController extends Controller
{

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {
        $this->employeePermissionService =  new EmployeePermissionService();
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        // Cache static data that doesn't change often
//        $airlines = Cache::remember('airlines', 3600, function () {
//            return Airline::select('id', 'name', 'iata', 'icao')->whereIn('id',$AuthEmployeeAirlineIds)->get();
//        });
        $airlines = Cache::remember('airlines_' . implode('_', $AuthEmployeeAirlineIds), 3600, function () use ($AuthEmployeeAirlineIds) {
            return Airline::select('id', 'name', 'iata', 'icao')
                ->whereIn('id', $AuthEmployeeAirlineIds)
                ->get();
        });

//        $airports = Cache::remember('handling_airports', 3600, function () {
//            return Airport::select('id', 'name', 'iata_code', 'icao_code')
//                ->whereIn('id', $AuthEmployeeAirportIds)
//                ->orderBy('iata_code','asc')
//                ->get();
//        });

        $airports = Cache::remember('handling_airports_' . implode('_', $AuthEmployeeAirportIds), 3600, function () use ($AuthEmployeeAirportIds) {
            return Airport::select('id', 'name', 'iata_code', 'icao_code')
                ->whereIn('id', $AuthEmployeeAirportIds)
                ->orderBy('iata_code', 'asc')
                ->get();
        });

        if (!$request->ajax()) {
            // Save User Page Visit Activity

            $module = Module::where('name', 'Flight')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path(),
            ]);
        }


        if ($request->ajax()) {

            if ($request->flightsFor == 'Live') {
                // Save User Page Visit Activity

                $module = Module::where('name', 'Live')->first();

                SaveUserVisitActivity([
                    'moduleId' =>  $module->id,
                    'action' =>  'View',
                    'ipAddress' => $request->ip(),
                    'path' => $request->path() . '/Live',
                ]);
            } else if ($request->flightsFor == 'AutoCreated') {
                // Save User Page Visit Activity

                $module = Module::where('name', 'Auto Created')->first();

                SaveUserVisitActivity([
                    'moduleId' =>  $module->id,
                    'action' =>  'View',
                    'ipAddress' => $request->ip(),
                    'path' => $request->path() . '/Auto-Created',
                ]);
            } else if ($request->flightsFor == 'ManualCreated') {
                // Save User Page Visit Activity

                $module = Module::where('name', 'Manually Created')->first();

                SaveUserVisitActivity([
                    'moduleId' =>  $module->id,
                    'action' =>  'View',
                    'ipAddress' => $request->ip(),
                    'path' => $request->path() . '/Manually-Created',
                ]);
            } else if ($request->flightsFor == 'Cancel') {
                // Save User Page Visit Activity

                $module = Module::where('name', 'Cancelled')->first();

                SaveUserVisitActivity([
                    'moduleId' =>  $module->id,
                    'action' =>  'View',
                    'ipAddress' => $request->ip(),
                    'path' => $request->path() . '/Cancelled',
                ]);
            } else if ($request->flightsFor == 'Remove') {
                // Save User Page Visit Activity

                $module = Module::where('name', 'Removed')->first();

                SaveUserVisitActivity([
                    'moduleId' =>  $module->id,
                    'action' =>  'View',
                    'ipAddress' => $request->ip(),
                    'path' => $request->path() . '/Removed',
                ]);
            }

//            $hAirportIds = $airports->pluck('id')->toArray();
            $hAirportIds = $airports->pluck('id')->toArray();


            $query = Flight::with([
                'flightNumber:id,call_sign',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraftType:id,icao,iata_name',
                'aircraft:id,name',
                'updatedBy:id,name',
                'createdBy:id,name',
                'messages' => fn($q) => $q->select('flight_id', 'message_type', 'is_arrival')
                    ->groupBy('flight_id', 'message_type', 'is_arrival')
            ]);
            $this->applyFilters($query, $request, $hAirportIds);

            // Date filtering
            $this->applyDateFilters($query, $request);

            $query
                ->orderBy('scheduled_departure_time')
                ->select([
                    'id',
                    'airline_id',
                    'flight_info',
                    'master_id',
                    'status',
                    'std',
                    'etd',
                    'atd',
                    'abn',
                    'sta',
                    'eta',
                    'tdn',
                    'ata',
                    'note_1',
                    'note_2',
                    'updated_at',
                    'created_at',
                    'departure_airport_id',
                    'arrival_airport_id',
                    'aircraft_type_id',
                    'aircraft_id',
                    'flight_datetime',
                    'scheduled_departure_time',
                    'call_sign',
                    'created_by_email',
                    'updated_by_id'
                ])->whereIn('airline_id', $AuthEmployeeAirlineIds)
                ->where(function ($q) use ($hAirportIds) {
                    $q->whereIn('departure_airport_id', $hAirportIds)
                        ->orWhereIn('arrival_airport_id', $hAirportIds);
                });

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('sel', function ($row) {
                    return '<input type="checkbox" flight-for="' . request('flightsFor') . '"
                       class="' . request('flightsFor') . '-select-checkbox select-checkbox"
                       value="' . $row->id . '">';
                })
                ->addColumn('flight', function ($row) {
                    return $row->flight_info ?? '-';
                    return '<a href="' . url('/flight-tracker-history/' . $row->id) . '" target="_blank">' . e($flight_number) . '</a>';
                })
                ->filterColumn('flight', function ($query, $keyword) {
                    $query->where('flight_info', 'like', "%{$keyword}%");
                })
                ->addColumn('call_sign', fn($row) => $row->call_sign ? $row->call_sign : (!empty($row->flightNumber) ? $row->flightNumber->call_sign : '-'))

                // Show iata_code for Departure Airport
                ->addColumn('departure_airport', function ($row) {
                    return optional($row->departureAirport)->iata_code ?? '-';
                })
                ->filterColumn('departure_airport', function ($query, $keyword) {
                    $query->whereHas('departureAirport', function ($q) use ($keyword) {
                        $q->where('iata_code', 'like', "%{$keyword}%");
                    });
                })

                // Show iata_code for Arrival Airport
                ->addColumn('arrival_airport', function ($row) {
                    return optional($row->arrivalAirport)->iata_code ?? '-';
                })
                ->filterColumn('arrival_airport', function ($query, $keyword) {
                    $query->whereHas('arrivalAirport', function ($q) use ($keyword) {
                        $q->where('iata_code', 'like', "%{$keyword}%");
                    });
                })

                ->addColumn('aircraft_type', fn($row) => optional($row->aircraftType)->icao ?? optional($row->aircraftType)->iata_name ?? '-')
                ->filterColumn('aircraft_type', function ($query, $keyword) {
                    $query->whereHas('aircraftType', function ($q) use ($keyword) {
                        $q->where('icao', 'like', "%{$keyword}%")->orWhere('iata_name', 'like', "%{$keyword}%");
                    });
                })

                ->addColumn('aircraft', fn($row) => optional($row->aircraft)->name ?? '-')
                ->filterColumn('aircraft', function ($query, $keyword) {
                    $query->whereHas('aircraft', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })

                ->addColumn('svc_type', fn($row) => '-')

                ->addColumn('std', fn($row) => isset($row->std) ? Carbon::parse($row->std)->format('Y-m-d H:i') : '-')
                ->filterColumn('std', function ($query, $keyword) {
                    $query->whereRaw("DATE_FORMAT(std, '%Y-%m-%d %H:%i') LIKE ?", ["%{$keyword}%"]);
                })

                ->addColumn('etd', fn($row) => isset($row->etd) ? Carbon::parse($row->etd)->format('Y-m-d H:i') : '-')
                ->filterColumn('etd', function ($query, $keyword) {
                    $query->whereRaw("DATE_FORMAT(etd, '%Y-%m-%d %H:%i') LIKE ?", ["%{$keyword}%"]);
                })

                ->addColumn('atd', fn($row) => isset($row->atd) ? Carbon::parse($row->atd)->format('Y-m-d H:i') : '-')
                ->filterColumn('atd', function ($query, $keyword) {
                    $query->whereRaw("DATE_FORMAT(atd, '%Y-%m-%d %H:%i') LIKE ?", ["%{$keyword}%"]);
                })

                ->addColumn('abn', fn($row) => isset($row->abn) ? Carbon::parse($row->abn)->format('Y-m-d H:i') : '-')
                ->filterColumn('abn', function ($query, $keyword) {
                    $query->whereRaw("DATE_FORMAT(abn, '%Y-%m-%d %H:%i') LIKE ?", ["%{$keyword}%"]);
                })

                ->addColumn('sta', fn($row) => isset($row->sta) ? Carbon::parse($row->sta)->format('Y-m-d H:i') : '-')
                ->filterColumn('sta', function ($query, $keyword) {
                    $query->whereRaw("DATE_FORMAT(sta, '%Y-%m-%d %H:%i') LIKE ?", ["%{$keyword}%"]);
                })

                ->addColumn('eta', fn($row) => isset($row->eta) ? Carbon::parse($row->eta)->format('Y-m-d H:i') : '-')
                ->filterColumn('eta', function ($query, $keyword) {
                    $query->whereRaw("DATE_FORMAT(eta, '%Y-%m-%d %H:%i') LIKE ?", ["%{$keyword}%"]);
                })

                ->addColumn('tdn', fn($row) => isset($row->tdn) ? Carbon::parse($row->tdn)->format('Y-m-d H:i') : '-')
                ->filterColumn('tdn', function ($query, $keyword) {
                    $query->whereRaw("DATE_FORMAT(tdn, '%Y-%m-%d %H:%i') LIKE ?", ["%{$keyword}%"]);
                })

                ->addColumn('ata', fn($row) => isset($row->ata) ? Carbon::parse($row->ata)->format('Y-m-d H:i') : '-')
                ->filterColumn('ata', function ($query, $keyword) {
                    $query->whereRaw("DATE_FORMAT(ata, '%Y-%m-%d %H:%i') LIKE ?", ["%{$keyword}%"]);
                })

                ->addColumn('messages', function ($row) {
                    return $this->formatMessages($row->messages);
                })

                ->addColumn('notes', function ($row) {
                    return collect([$row->note_1, $row->note_2])
                        ->filter()
                        ->implode('<br>');
                })

                ->addColumn('last_updated_user', fn($row) => optional($row->updatedBy)->name ?? '-')
                ->addColumn('last_updated_at', fn($row) => $row->updated_at ?? '-')

                ->addColumn('schedule', fn($row) => '-')

                ->addColumn('created_by_user', fn($row) => optional($row->createdBy)->name ?? '-')
                ->addColumn('created_at', fn($row) => $row->created_at ?? '-')

                ->addColumn('actions', function ($row) {
                    return $this->getActionButtons($row);
                })
                ->addColumn('staff_assigned', fn($row) => '-')
                ->rawColumns(['sel', 'flight', 'messages', 'actions'])
                ->make(true);
        }

        /*$hAirportIds = $airports->pluck('id')->toArray();

            // Base query with eager loading
            $query = Flight::with([
                'flightNumber',
                'departureAirport:id,iata_code',
                'arrivalAirport:id,iata_code',
                'aircraftType:id,icao,iata_name',
                'aircraft:id,name',
                'updatedBy:id,name',
                'createdBy:id,name',
                'messages' => fn($q) => $q->select('flight_id', 'message_type', 'is_arrival')
                    ->groupBy('flight_id', 'message_type', 'is_arrival')
            ]);

            // Filter conditions
            $this->applyFilters($query, $request, $hAirportIds);

            // Date filtering
            $this->applyDateFilters($query, $request);

            // Optimized ordering
            $query
                ->orderBy('scheduled_departure_time')
                ->select([
                    'id',
                    'airline_id',
                    'flight_info',
                    'status',
                    'std',
                    'etd',
                    'atd',
                    'abn',
                    'sta',
                    'eta',
                    'tdn',
                    'ata',
                    'note_1',
                    'note_2',
                    'updated_at',
                    'created_at',
                    'departure_airport_id',
                    'arrival_airport_id',
                    'aircraft_type_id',
                    'aircraft_id',
                    'flight_datetime',
                    'scheduled_departure_time',
                    'call_sign',
                    'created_by_email',
                    'updated_by_id'
                ]);



            return DataTables::of($query)
                ->addColumn('sel', function ($row) {
                    return '<input type="checkbox" flight-for="' . request('flightsFor') . '"
                       class="' . request('flightsFor') . '-select-checkbox select-checkbox"
                       value="' . $row->id . '">';
                })
                ->addIndexColumn()
                ->addColumn('actions', function ($row) {
                    return $this->getActionButtons($row);
                })
                ->addColumn('messages', function ($row) {
                    return $this->formatMessages($row->messages);
                })
                ->addColumn('std', fn($row) => isset($row->std) ? Carbon::parse($row->std)->format('Y-m-d H:i') : '-')
                ->addColumn('call_sign', fn($row) => $row->call_sign ?: (!empty($row->flightNumber) ? $row->flightNumber->call_sign : '-'))
                ->addColumn('etd', fn($row) => isset($row->etd) ? Carbon::parse($row->etd)->format('Y-m-d H:i') : '-')
                ->addColumn('atd', fn($row) => isset($row->atd) ? Carbon::parse($row->atd)->format('Y-m-d H:i') : '-')
                ->addColumn('abn', fn($row) => isset($row->abn) ? Carbon::parse($row->abn)->format('Y-m-d H:i') : '-')
                // ->addColumn('dep_otp', fn($row) => isset($row->std) && isset($row->atd) ? Carbon::parse($row->std)->diffInMinutes(Carbon::parse($row->atd)) . " min" : '-')
                ->addColumn('sta', fn($row) => isset($row->sta) ? Carbon::parse($row->sta)->format('Y-m-d H:i') : '-')
                ->addColumn('eta', fn($row) => isset($row->eta) ? Carbon::parse($row->eta)->format('Y-m-d H:i') : '-')
                ->addColumn('tdn', fn($row) => isset($row->tdn) ? Carbon::parse($row->tdn)->format('Y-m-d H:i') : '-')
                ->addColumn('ata', fn($row) => isset($row->ata) ? Carbon::parse($row->ata)->format('Y-m-d H:i') : '-')
                // ->addColumn('arr_otp', fn($row) => isset($row->sta) && isset($row->ata) ? Carbon::parse($row->sta)->diffInMinutes(Carbon::parse($row->ata)) . " min" : '-')
                ->addColumn('flight', function ($row) {
                    $flight_number = $row->flight_info ?? '-';
                    return '<a href="' . url('/flight-tracker-history/' . $row->id) . '" target="_blank">' . e($flight_number) . '</a>';
                })
                ->addColumn('svc_type', fn($row) => '-')
                ->addColumn('departure', fn($row) => optional($row->departureAirport)->iata_code ?? '-')
                ->addColumn('arrival', fn($row) => optional($row->arrivalAirport)->iata_code ?? '-')
                ->addColumn('aircraft_type', fn($row) => optional($row->aircraftType)->icao ?? optional($row->aircraftType)->iata_name ?? '-')
                ->addColumn('aircraft', fn($row) => optional($row->aircraft)->name ?? '-')
                ->addColumn('staff_assigned', fn($row) => '-')
                ->addColumn('notes', function ($row) {
                    return collect([$row->note_1, $row->note_2])
                        ->filter()
                        ->implode('<br>');
                })
                ->addColumn('last_updated_user', fn($row) => optional($row->updatedBy)->name ?? '-')
                ->addColumn('last_updated_at', fn($row) => $row->updated_at ?? '-')
                ->addColumn('schedule', fn($row) => '-')
                ->addColumn('created_by_user', fn($row) => optional($row->createdBy)->name ?? '-')
                ->addColumn('created_at', fn($row) => $row->created_at ?? '-')
                ->rawColumns(['sel', 'messages', 'flight', 'actions'])
                ->make(true);*/

        return view('pages.apps.flights.index', compact('airlines', 'airports'));
    }

    // Helper methods
    private function applyFilters($query, $request, $hAirportIds)
    {
        // dd($request->all());
        $query->when($request->filled('airline_id'), function ($q) use ($request) {
            $q->whereIn('airline_id', (array)$request->airline_id);
        })
            ->when($request->filled('type') && $request->type !== 'all', function ($q) use ($request, $hAirportIds) {
                $q->whereIn($request->type, $hAirportIds);
            })

            ->when($request->filled('airport_id'), function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->whereIn('departure_airport_id', (array)$request->airport_id)
                        ->orWhereIn('arrival_airport_id', (array)$request->airport_id);
                });
            })

            // ->when($request->has('otp') && $request->otp, function ($q) use ($request) {
            //     $type = $request->type;


            //     // Common conditions for all cases except 'others'
            //     if ($request->otp !== 'others') {
            //         if ($type === 'departure_airport_id') {
            //             $q->whereNotNull('std')->whereNotNull('atd');
            //         } elseif ($type === 'arrival_airport_id') {
            //             $q->whereNotNull('sta')->whereNotNull('ata');
            //         }
            //     }

            //     switch ($request->otp) {
            //         case 'on_time':
            //             if ($type === 'departure_airport_id') {
            //                 $q->whereRaw('TIMESTAMPDIFF(MINUTE, std, atd) = 0');
            //             } elseif ($type === 'arrival_airport_id') {
            //                 $q->whereRaw('TIMESTAMPDIFF(MINUTE, sta, ata) = 0');
            //             }
            //             break;

            //         case 'within_15':
            //             if ($type === 'departure_airport_id') {
            //                 $q->whereRaw('ABS(TIMESTAMPDIFF(MINUTE, std, atd)) BETWEEN 1 AND 15');
            //             } elseif ($type === 'arrival_airport_id') {
            //                 $q->whereRaw('ABS(TIMESTAMPDIFF(MINUTE, sta, ata)) BETWEEN 1 AND 15');
            //             }
            //             break;

            //         case 'within_30':
            //             if ($type === 'departure_airport_id') {
            //                 $q->whereRaw('ABS(TIMESTAMPDIFF(MINUTE, std, atd)) BETWEEN 16 AND 30');
            //             } elseif ($type === 'arrival_airport_id') {
            //                 $q->whereRaw('ABS(TIMESTAMPDIFF(MINUTE, sta, ata)) BETWEEN 16 AND 30');
            //             }
            //             break;

            //         case 'within_60':
            //             if ($type === 'departure_airport_id') {
            //                 $q->whereRaw('ABS(TIMESTAMPDIFF(MINUTE, std, atd)) BETWEEN 31 AND 60');
            //             } elseif ($type === 'arrival_airport_id') {
            //                 $q->whereRaw('ABS(TIMESTAMPDIFF(MINUTE, sta, ata)) BETWEEN 31 AND 60');
            //             }
            //             break;

            //         case 'above_60':
            //             if ($type === 'departure_airport_id') {
            //                 $q->whereRaw('ABS(TIMESTAMPDIFF(MINUTE, std, atd)) > 60');
            //             } elseif ($type === 'arrival_airport_id') {
            //                 $q->whereRaw('ABS(TIMESTAMPDIFF(MINUTE, sta, ata)) > 60');
            //             }
            //             break;

            //         case 'others':
            //             if ($type === 'departure_airport_id') {
            //                 $q->where(function ($subQ) {
            //                     $subQ->whereNull('atd')
            //                         ->orWhereNull('std')
            //                         ->orWhereRaw('TIMESTAMPDIFF(MINUTE, std, atd) IS NULL');
            //                 });
            //             } elseif ($type === 'arrival_airport_id') {
            //                 $q->where(function ($subQ) {
            //                     $subQ->whereNull('ata')
            //                         ->orWhereNull('sta')
            //                         ->orWhereRaw('TIMESTAMPDIFF(MINUTE, sta, ata) IS NULL');
            //                 });
            //             }
            //             break;
            //     }
            // })

            ->whereNotNull('airline_id');
        if ($request->flightsFor == 'Live') {
            $query->where('status', 'Active');
        } elseif ($request->flightsFor == 'AutoCreated') {
            $query->where('created_by_email', 1);
        } elseif ($request->flightsFor == 'Cancel') {
            $query->where('status', 'Cancelled');
        } elseif ($request->flightsFor == 'Remove') {
            $query->where('status', 'Removed');
        } elseif ($request->flightsFor == 'ManualCreated') {
            $query->where('created_by_email', 2);
        }
    }

    private function applyDateFilters($query, $request)
    {
        $startDate = $request->filled('from_date')
            ? Carbon::parse($request->from_date)->startOfDay()
            : now()->startOfDay();

        $endDate = $request->filled('to_date')
            ? Carbon::parse($request->to_date)->endOfDay()
            : now()->endOfDay();

         $type = $request->type;
            if ($type === 'departure_airport_id') {
                $query->whereBetween('scheduled_departure_time', [$startDate, $endDate]);
            } elseif ($type === 'arrival_airport_id') {
                $query->whereBetween('scheduled_arrival_time', [$startDate, $endDate]);
            } else {
                $query->where(function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('scheduled_departure_time', [$startDate, $endDate])
                    ->orWhereBetween('scheduled_arrival_time', [$startDate, $endDate]);
                });
            }



//        $query->whereBetween('scheduled_departure_time', [$startDate, $endDate]);
    }

    private function formatMessages($messages)
    {
        if ($messages->isEmpty()) return '-';

        return $messages->map(function ($message) {
            $classes = [
                'MVT' => $message->is_arrival ? 'bg-color-blue' : 'bg-color-green',
                'PSM' => 'bg-color-yellow',
                'PTM' => 'bg-color-pink',
                'TPM' => 'bg-color-grayDark',
                'LDM' => 'bg-color-red'
            ];

            return sprintf(
                '<span class="py-1 label %s">%s <span class="badge badge-primary rounded-pill">%s</span></span>',
                $classes[$message->message_type] ?? 'bg-color-purple',
                $message->message_type . ($message->message_type === 'MVT' ? ($message->is_arrival ? ' A' : ' D') : ''),
                $message->count
            );
        })->implode(' ');
    }

    private function getActionButtons($row)
    {
        if (request()->has('flightsFor') && request('flightsFor') == 'Cancel') {
            return '<div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                        <button type="button" class="blueBtn h-25px w-60px rounded-start restoreFlight"
                            data-id="' . $row->id . '"
                            data-date="' . $row->flight_datetime . '"
                            restore-from="' . request('flightsFor') . '"
                            flight-info="' . $row->flight_info . '">Restore</button>
                        <button type="button" class="editBtn h-25px w-60px rounded-end removeFlight"
                            data-id="' . $row->id . '"
                            data-date="' . $row->flight_datetime . '"
                            remove-from="' . request('flightsFor') . '"
                            flight-info="' . $row->flight_info . '">Remove</button>
                    </div>';
        } elseif (request()->has('flightsFor') && request('flightsFor') == 'Remove') {
            return '<div class="btn-group btn-group-sx p-0" role="group">
                        <button type="button" class="blueBtn h-25px w-60px rounded-start restoreFlight"
                            data-id="' . $row->id . '"
                            data-date="' . $row->flight_datetime . '"
                            restore-from="' . request('flightsFor') . '"
                            flight-info="' . $row->flight_info . '">Restore</button>
                        <button type="button" class="deleteBtn h-25px w-60px rounded-end cancelFlight"
                            data-id="' . $row->id . '"
                            data-date="' . $row->flight_datetime . '"
                            cancel-from="' . request('flightsFor') . '"
                            flight-info="' . $row->flight_info . '">Cancel</button>
                    </div>';
        } else {
            $actions = '<div class="btn-group btn-group-sx p-0" role="group">';

            if ($row->status == "Removed" || $row->status == "Cancelled") {
                $actions .= '<button type="button" class="blueBtn h-25px w-60px rounded-start restoreFlight"
                                data-id="' . $row->id . '"
                                data-date="' . $row->flight_datetime . '"
                                restore-from="' . request('flightsFor') . '"
                                flight-info="' . $row->flight_info . '">Restore</button>';
            } else {

                $actions .= '<button type="button" class="py-1 greenBtn h-25px w-60px rounded-start editFlight"
                                data-id="' . $row->id . '"
                                edit-from="' . request('flightsFor') . '"
                                flight-info="' . $row->flight_info . '">Edit</button>';
            }

            if ($row->status != "Cancelled") {
                $actions .= '<button type="button" class="py-1 deleteBtn cancelFlight h-25px w-60px"
                                data-id="' . $row->id . '"
                                data-date="' . $row->flight_datetime . '"
                                cancel-from="' . request('flightsFor') . '"
                                flight-info="' . $row->flight_info . '">Cancel</button>';
            }

            if ($row->status != "Removed") {
                $actions .= '<button type="button" class="editBtn h-25px w-60px rounded-end removeFlight"
                                data-id="' . $row->id . '"
                                data-date="' . $row->flight_datetime . '"
                                remove-from="' . request('flightsFor') . '"
                                flight-info="' . $row->flight_info . '">Remove</button>';
            }

            $actions .= '</div>';
            return $actions;
        }
    }
    // public function index(Request $request)
    // {

    //     // dd($request->all());
    //     $airlines = Airline::select('id','name','iata','icao')->get();
    //     $airports = Airport::select('id','name','iata_code','icao_code')->where('handling_airport', 1)->get();

    //     if ($request->ajax()) {
    //         $h_airports = Airport::where('handling_airport',1)->pluck('id')->toArray();
    //         $query = Flight::query()->with(
    //             'flightNumber'
    //         );

    //         if ($request->has('airline_id') && !empty($request->airline_id)) {
    //             // $airlineIds = is_array($request->airline_id) ? $request->airline_id : explode(',', $request->airline_id);
    //             $query->whereIn('airline_id',$request->airline_id);
    //         }
    //         if ($request->has('type') && !empty($request->type)) {
    //             $depart = $request->type;
    //             if ($depart !== 'all') {
    //                 $query->whereIn($depart, $h_airports);
    //             }
    //         }
    //         if ($request->has('flight') && !empty($request->flight)) {
    //             $query->where('flight_info','LIKE','%'.$request->flight.'%');
    //         }
    //         if ($request->has('airport_id') && !empty($request->airport_id)) {
    //             $airportIds = $request->airport_id; // This is an array

    //             $query->where(function ($query) use ($airportIds) {
    //                 $query->whereIn('departure_airport_id', $airportIds)
    //                       ->orWhereIn('arrival_airport_id', $airportIds);
    //             });
    //         }

    //         $currentDate            =   Carbon::now();
    //         $startOfDay             =   $currentDate->startOfDay();
    //         $endOfDay               =   $currentDate->copy()->endOfDay();

    //         $startDate              =   Carbon::parse($startOfDay);
    //         $endDate                =   Carbon::parse($endOfDay);
    //         if (!empty($request->from_date) && !empty($request->to_date)) {
    //             $startDate              =   Carbon::parse($request->from_date)->startOfDay();
    //             $endDate                =   Carbon::parse($request->to_date)->endOfDay();
    //         }

    //         $query->where(function ($query) use ($startDate, $endDate) {
    //                 $query->where('scheduled_arrival_time', '>=', $startDate)
    //                     ->where('scheduled_departure_time', '<=', $endDate);
    //             })
    //             ->where(function ($query) use ($h_airports) {
    //                 $query->whereIn('departure_airport_id', $h_airports)
    //                       ->orWhereIn('arrival_airport_id', $h_airports);
    //             });


    //         if ($request->flightsFor == 'Live') {
    //             $query->where('status','Active');
    //         } elseif ($request->flightsFor == 'AutoCreated') {
    //             $query->where('created_by_email',1);
    //         } elseif ($request->flightsFor == 'Cancel') {
    //             $query->where('status','Cancelled');
    //         } elseif ($request->flightsFor == 'Remove') {
    //             $query->where('status','Removed');
    //         } elseif ($request->flightsFor == 'ManualCreated') {
    //             $query->where('created_by_email',2);
    //         }

    //         $query->whereNotNull('airline_id')->orderBy('scheduled_departure_time');
    //         return DataTables::of($query)
    //             ->filter(function ($query) {
    //                 if (request()->has('search')) {
    //                     $searchValue = request('search');
    //                     $query->where(function($q) use ($searchValue) {
    //                         $q->where('flight_info', 'like', "%" . $searchValue . "%")
    //                             ->orWhere('std', 'like', "%" . $searchValue . "%")
    //                             // ->orWhere('ptd', 'like', "%" . $searchValue . "%")
    //                             ->orWhere('etd', 'like', "%" . $searchValue . "%")
    //                             ->orWhere('atd', 'like', "%" . $searchValue . "%")
    //                             ->orWhere('abn', 'like', "%" . $searchValue . "%")
    //                             ->orWhere('sta', 'like', "%" . $searchValue . "%")
    //                             // ->orWhere('pta', 'like', "%" . $searchValue . "%")
    //                             ->orWhere('eta', 'like', "%" . $searchValue . "%")
    //                             ->orWhereHas('departureAirport', function($q) use ($searchValue) {
    //                                 $q->where('iata_code', 'LIKE', "%$searchValue%");
    //                             })
    //                             ->orWhereHas('arrivalAirport', function($q) use ($searchValue) {
    //                                 $q->where('iata_code', 'LIKE', "%$searchValue%");
    //                             })
    //                             ->orWhereHas('aircraftType', function($q) use ($searchValue) {
    //                                 $q->where('iata_name', 'LIKE', "%$searchValue%");
    //                             })
    //                             ->orWhereHas('aircraft', function($q) use ($searchValue) {
    //                                 $q->where('name', 'LIKE', "%$searchValue%");
    //                             });
    //                     });
    //                 }
    //             }, true)

    //             ->addColumn('sel', function ($row) {
    //                 return '<input type="checkbox" flight-for="'.request('flightsFor').'" class="'.request('flightsFor').'-select-checkbox select-checkbox" value="' . $row->id . '">';
    //             })
    //             ->addIndexColumn()
    //             ->addColumn('actions', function ($row) {
    //                 if (request()->has('flightsFor') && request('flightsFor') == 'Cancel') {
    //                     $actions = '<div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
    //                                 <button type="button" class="blueBtn h-25px w-60px rounded-start restoreFlight" data-id="'.$row->id.'" data-date="'.$row->flight_datetime.'" restore-from="'.request('flightsFor').'" flight-info="'.$row->flight_info.'">Restore</button>
    //                                 <button type="button" class="editBtn h-25px w-60px rounded-end removeFlight" data-id="'.$row->id.'" data-date="'.$row->flight_datetime.'" remove-from="'.request('flightsFor').'" flight-info="'.$row->flight_info.'">Remove</button>
    //                             </div>';
    //                 } elseif(request()->has('flightsFor') && request('flightsFor') == 'Remove') {
    //                     $actions =      '<div class="btn-group btn-group-sx p-0" role="group" >';

    //                     $actions .=     '<button type="button" class="blueBtn h-25px w-60px rounded-start restoreFlight" data-id="'.$row->id.'" data-date="'.$row->flight_datetime.'" restore-from="'.request('flightsFor').'" flight-info="'.$row->flight_info.'">Restore</button>';

    //                     $actions .=     '<button type="button" class="deleteBtn h-25px w-60px rounded-end cancelFlight" data-id="'.$row->id.'" data-date="'.$row->flight_datetime.'" cancel-from="'.request('flightsFor').'" flight-info="'.$row->flight_info.'">Cancel</button>';

    //                     $actions .=     '</div>';
    //                 }
    //                 else {
    //                     $actions    =   '<div class="btn-group btn-group-sx p-0" role="group">';

    //                     if ($row->status == "Removed" || $row->status == "Cancelled") {
    //                         $actions .=     '<button type="button" class="blueBtn h-25px w-60px rounded-start restoreFlight  data-id="'.$row->id.'" data-date="'.$row->flight_datetime.'" restore-from="'.request('flightsFor').'" flight-info="'.$row->flight_info.'">Restore</button>';
    //                     } else {

    //                         $actions    .=  '<button type="button" class="py-1 greenBtn h-25px w-60px rounded-start editFlight  data-id="'.$row->id.'" edit-from="'.request('flightsFor').'" flight-info="'.$row->flight_info.'">Edit</button>';
    //                     }

    //                     if ($row->status != "Cancelled") {
    //                         $actions    .=  '<button type="button" class="py-1 deleteBtn cancelFlight h-25px w-60px"  data-id="'.$row->id.'" data-date="'.$row->flight_datetime.'" cancel-from="'.request('flightsFor').'" flight-info="'.$row->flight_info.'">Cancel</button>';
    //                     }

    //                     if ($row->status != "Removed") {
    //                         $actions .= '<button type="button" class=" editBtn h-25px w-60px rounded-end removeFlight" data-id="' . $row->id . '" data-date="' . $row->flight_datetime . '" remove-from="' . request('flightsFor') . '" flight-info="' . $row->flight_info . '">Remove</button>';
    //                     }
    //                     $actions    .=    '</div>';
    //                 }
    //                 return $actions;
    //             })
    //             ->addColumn('messages',function($row){
    //                 $msgs = '-';
    //                 $messages = $row->messages()->select('message_type', 'is_arrival', DB::raw('COUNT(*) as count'))->groupBy('message_type', 'is_arrival')->get();
    //                 if (isset($messages) && count($messages) > 0) {
    //                     $msgs = '';
    //                     foreach ($messages as $message) {
    //                         if($message->message_type == 'MVT' && $message->is_arrival == 0) {
    //                             $msgs .= "<span class='py-2 label bg-color-green'>MVT D <span class='badge badge-primary rounded-pill'>".$message->count."</span></span>";
    //                         } else if($message->message_type == 'MVT' && $message->is_arrival == 1) {
    //                             $msgs .= "<span class='py-2 label bg-color-blue'>MVT A <span class='badge badge-primary rounded-pill'>".$message->count."</span></span>";
    //                         } else if($message->message_type == 'PSM') {
    //                             $msgs .= "<span class='py-2 label bg-color-yellow'>".$message->message_type ." <span class='badge badge-primary rounded-pill'>" . $message->count . "</span></span>";
    //                         } else if($message->message_type == 'PTM') {
    //                             $msgs .= "<span class='py-2 label bg-color-pink'>".$message->message_type ." <span class='badge badge-primary rounded-pill'>" . $message->count . "</span></span>";
    //                         } else if($message->message_type == 'TPM') {
    //                             $msgs .= "<span class='py-2 label bg-color-grayDark'>".$message->message_type ." <span class='badge badge-primary rounded-pill'>" . $message->count . "</span></span>";
    //                         } else if($message->message_type == 'LDM') {
    //                             $msgs .= "<span class='py-2 label bg-color-red'>".$message->message_type ." <span class='badge badge-primary rounded-pill'>" . $message->count . "</span></span>";
    //                         } else if($message->message_type == 'LDM') {
    //                             $msgs .= "<span class='py-2 label bg-color-purple'>".$message->message_type ." <span class='badge badge-primary rounded-pill'>" . $message->count . "</span></span>";
    //                         }
    //                     }
    //                 }
    //                 return $msgs;
    //             })
    //             ->addColumn('std', function ($row) {
    //                 if(isset($row->std)) {
    //                     return Carbon::parse($row->std)->format('Y-m-d H:i');
    //                 } else {
    //                     return '-';
    //                 }
    //             })
    //             ->addColumn('call_sign', function ($row) {
    //                 $call_sign = "-";
    //                 if ($row->call_sign) {
    //                     $call_sign = $row->call_sign;
    //                 } elseif (!empty($row->flightNumber)) {
    //                     $call_sign = $row->flightNumber->call_sign;
    //                 }
    //                 return $call_sign;
    //             })
    //             ->addColumn('etd', function ($row) {
    //                 if(isset($row->etd)) {
    //                     return Carbon::parse($row->etd)->format('Y-m-d H:i');
    //                 } else {
    //                     return '-';
    //                 }
    //             })
    //             ->addColumn('atd', function ($row) {
    //                 if(isset($row->atd)) {
    //                     return Carbon::parse($row->atd)->format('Y-m-d H:i');
    //                 } else {
    //                     return '-';
    //                 }
    //             })
    //             ->addColumn('abn', function ($row) {
    //                 if(isset($row->abn)) {
    //                     return Carbon::parse($row->abn)->format('Y-m-d H:i');
    //                 } else {
    //                     return '-';
    //                 }
    //             })
    //             ->addColumn('sta', function ($row) {
    //                 if(isset($row->sta)) {
    //                     return Carbon::parse($row->sta)->format('Y-m-d H:i');
    //                 } else {
    //                     return '-';
    //                 }
    //             })
    //             // ->addColumn('pta', function ($row) {
    //             //     return $row->pta??'-';
    //             // })
    //             ->addColumn('eta', function ($row) {
    //                 if(isset($row->eta)) {
    //                     return Carbon::parse($row->eta)->format('Y-m-d H:i');
    //                 } else {
    //                     return '-';
    //                 }
    //             })
    //             ->addColumn('tdn', function ($row) {
    //                 if(isset($row->tdn)) {
    //                     return Carbon::parse($row->tdn)->format('Y-m-d H:i');
    //                 } else {
    //                     return '-';
    //                 }
    //             })
    //             ->addColumn('ata', function ($row) {
    //                 if(isset($row->ata)) {
    //                     return Carbon::parse($row->ata)->format('Y-m-d H:i');
    //                 } else {
    //                     return '-';
    //                 }
    //             })
    //             ->addColumn('flight', function ($row) {
    //                 return $row->flight_info;
    //             })
    //             ->addColumn('svc_type', function ($row) {
    //                 return '-';
    //             })
    //             ->addColumn('departure', function ($row) {
    //                 $departure     =   "-";
    //                 if (!empty($row->departureAirport)) {
    //                     $departure     =   $row->departureAirport->iata_code;
    //                 }
    //                 return $departure;
    //             })
    //             ->addColumn('arrival', function ($row) {
    //                 $arrival     =   "-";
    //                 if (!empty($row->arrivalAirport)) {
    //                     $arrival     =   $row->arrivalAirport->iata_code;
    //                 }
    //                 return $arrival;
    //             })
    //             ->addColumn('aircraft_type', function ($row) {
    //                 $aircraft_type     =   "-";
    //                 if (isset($row->aircraftType) && !empty($row->aircraftType)) {
    //                     $aircraft_type     =  !empty($row->aircraftType->icao)?$row->aircraftType->icao:$row->aircraftType->iata_name;
    //                 }
    //                 return $aircraft_type;
    //             })
    //             ->addColumn('aircraft', function ($row) {
    //                 $aircraft     =   "-";
    //                 if (isset($row->aircraft) && !empty($row->aircraft)) {
    //                     $aircraft     =   $row->aircraft->name;
    //                 }
    //                 return $aircraft;
    //             })
    //             ->addColumn('staff_assigned', function ($row) {
    //                 $aircraft     =   "-";
    //                 return $aircraft;
    //             })
    //             ->addColumn('notes', function ($row) {
    //                 $notes     =   "";
    //                 if (!empty($row->note_1)) {
    //                     $notes .= $row->note_1;
    //                 }
    //                 if (!empty($row->note_2)) {
    //                     $notes .= '<br>'.$row->note_2;
    //                 }
    //                 return $notes;
    //             })

    //             ->addColumn('last_updated_user', function ($row) {
    //                 $last_updated_user     =   "-";
    //                 if (isset($row->updatedBy) && !empty($row->updatedBy)) {
    //                     $last_updated_user     =   $row->updatedBy->name;
    //                 }
    //                 return $last_updated_user;
    //             })

    //             ->addColumn('last_updated_at', function ($row) {
    //                 $last_updated_at     =   "-";
    //                 if (!empty($row->updated_at)) {
    //                     $last_updated_at     =   $row->updated_at;
    //                 }
    //                 return $last_updated_at;
    //             })

    //             ->addColumn('schedule', function ($row) {
    //                 $schedule     =   "-";
    //                 return $schedule;
    //             })

    //             ->addColumn('created_by_user', function ($row) {
    //                 $created_by_user     =   "-";
    //                 if (isset($row->createdBy) && !empty($row->createdBy)) {
    //                     $created_by_user     =   $row->createdBy->name;
    //                 }
    //                 return $created_by_user;
    //             })

    //             ->addColumn('created_at', function ($row) {
    //                 $created_at     =   "-";
    //                 if (!empty($row->created_at)) {
    //                     $created_at     =   $row->created_at;
    //                 }
    //                 return $created_at;
    //             })

    //             ->rawColumns(['sel','messages','call_sign','actions','std','etd','atd','abn','sta','eta','tdn','ata','flight','svc_type','departure','arrival','aircraft_type','aircraft','staff_assigned','notes','last_updated_user','last_updated_at','schedule','created_by_user','created_at'])
    //             ->make(true);
    //     }
    //     return view('pages.apps.flights.index',compact('airlines','airports'));
    // }

    public function editFlight(Request $request)
    {
        $flight = Flight::where('id', $request->flight_id)->first();
        if (!empty($flight)) {
            $flight_numbers     =   FlightNumber::where('airline_id', $flight->airline_id)->get();

            $aircraft_types      =  AircraftType::select('id', 'name', 'iata_name', 'icao')
                ->orderBy('name', 'asc')
                ->where('airline_id', $flight->airline_id)
                ->get();

            $aircrafts          =   Aircraft::select('id', 'name', 'mvt_name')
                ->orderBy('name', 'asc')
                ->where('airline_id', $flight->airline_id)
                ->get();

            $data   =   [
                'flight_numbers'    =>  $flight_numbers,
                'aircraft_types'    =>  $aircraft_types,
                'aircrafts'         =>  $aircrafts,
                'flight'            =>  $flight,
            ];

            return view('pages.apps.flights.partials.edit_flight', $data);
        } else {
        }
    }

    public function updateFlight(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id'        =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $flight_info    =   null;
            $master_id      =   $request->master_id;
            $departure_airport_id   =   0;
            $arrival_airport_id   =   0;
            $flt = Flight::where('id', $request->flight_id)->first();

            $flightNumber = FlightNumber::where('id', $request->master_id)->first();
            if (!empty($flightNumber)) {
                $flight_info    =   $flightNumber->flight_info;
                $departure_airport_id = $flightNumber->departure_airport_id;
                $arrival_airport_id = $flightNumber->arrival_airport_id;
            }

            if ($request->manualFlightNo) {
                $new_flight_number  =   $request->new_flight_number ?? "";
                $departure_airport  =   $request->departure_airport ?? "";
                $arrival_airport    =   $request->arrival_airport ?? "";

                $departure_airport_id   =   0;
                $arrival_airport_id   =   0;

                if (!empty($new_flight_number)) {

                    //Origin
                    if (!empty($departure_airport)) {
                        $origin         =   trim($departure_airport);
                        $origin_length  =   strlen($origin);
                        if ($origin_length == 3) {
                            $origin_airport     =   Airport::select('id')->where('iata_code', $origin)->first();
                        } else {
                            $origin_airport     =   Airport::select('id')->where('icao_code', $origin)->first();
                        }

                        if (!empty($origin_airport)) {
                            $departure_airport_id = $origin_airport->id;
                        }
                    }
                    //Origin

                    //Destination
                    if (!empty($arrival_airport)) {
                        $destn         =   trim($arrival_airport);
                        $destn_length  =   strlen($destn);
                        if ($destn_length == 3) {
                            $destination_airport     =   Airport::select('id')->where('iata_code', $destn)->first();
                        } else {
                            $destination_airport     =   Airport::select('id')->where('icao_code', $destn)->first();
                        }

                        if (!empty($destination_airport)) {
                            $arrival_airport_id = $destination_airport->id;
                        }
                    }
                    //Destination

                    $new_flight_number  =   trim($new_flight_number);
                    $parts = preg_split("/[\s-]+/", $new_flight_number, 2);
                    if (count($parts) > 1) {
                        $fn     =   trim($parts[1]);
                    } else {
                        $fn     =   $new_flight_number;
                    }


                    $flight_number  =   FlightNumber::where([
                        'flight_number' => $fn,
                        'airline_id' => $flt->airline_id,
                        'departure_airport_id'      =>  $departure_airport_id,
                        'arrival_airport_id'        =>  $arrival_airport_id
                    ])->first();

                    if (empty($flight_number)) {
                        $airline    =   Airline::where('id', $flt->airline_id)->first();

                        $flight_info    =   $fn;
                        if (!empty($airline)) {
                            if (!empty($airline->iata)) {
                                $flight_info    =   $airline->iata . ' ' . $fn;
                            } elseif (!empty($airline->icao)) {
                                $flight_info    =   $airline->icao . ' ' . $fn;
                            }
                        }


                        $flight_number  =   FlightNumber::create([
                            'airline_id'                =>  $flt->airline_id,
                            'flight_number'             =>  $fn,
                            'flight_info'               =>  $flight_info,
                            'departure_airport_id'      =>  $departure_airport_id,
                            'arrival_airport_id'        =>  $arrival_airport_id
                        ]);
                    }

                    if (!empty($flight_number)) {
                        $flight_info = $flight_number->flight_info;
                        $master_id = $flight_number->id;
                    }
                }
            }


            $update_data = [
                "aircraft_id"       =>  $request->aircraft_id ?? 0,
                "aircraft_type_id"  =>  $request->aircraft_type_id ?? 0,
                "flight_info"       =>  $flight_info,
                "master_id"         =>  $master_id,
                "updated_by_id"     =>  auth()->id(),
                'updated_at'        =>  now(),
                "departure_airport_id" => $departure_airport_id,
                "arrival_airport_id" => $arrival_airport_id,
                "ata"               =>  $request->ata ?? null,
                "abn"               =>  $request->abn ?? null,
                "atd"               =>  $request->atd ?? null,
                "eta"               =>  $request->eta ?? null,
                "etd"               =>  $request->etd ?? null,
                "sta"               =>  $request->sta ?? null,
                "std"               =>  $request->std ?? null,
                "tdn"               =>  $request->tdn ?? null,
            ];

            if (!empty($request->sta) && ($flt->tdn === "" || $flt->tdn === null) && ($flt->ata === "" || $flt->ata === null)) {
                $update_data['scheduled_arrival_time']  =   $request->sta;
            }

            Flight::where('id', $request->flight_id)->update($update_data);
            flightSequenceStore($flt->flight_datetime);

            $reply = 1;
            $msgs = "Flight update";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();

            // return ajax_form_response($msg, true, '');
            Flasher::addSuccess("Flight update");

            return response()->json([
                'status' => true,
                'message' => $msg,
                'flasher' => Flasher::render(),
            ]);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }
}
