<?php

namespace App\Http\Controllers\Occ;

use App\Http\Controllers\Controller;
use App\Models\FlightScheduleHistory;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightNumber;
use App\Models\Admin\Airport;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Aircraft;
use App\Models\Admin\FlightSequences;
// use App\Models\Admin\FlightSchedule;
use App\Models\ImportFlightSchedule;
use App\Models\ImportFlightScheduleDetail;
use App\Models\Admin\ImportFlightHistory;

use App\Models\TempFlightSchedule;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\FlightScheduleImport;
use App\Services\EmployeePermissionService;
use File, Validator, DB, Auth;
// use PhpOffice\PhpSpreadsheet\Shared\Date;
use DateTimeZone;
use \PhpOffice\PhpSpreadsheet\Shared\Date as SharedDate;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Yajra\DataTables\Facades\DataTables;

class FlightScheduleController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function flightSchedule(Request $request)
    {
        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        if ($request->ajax()) {
            $query = ImportFlightSchedule::query()->whereIn('airline_id', $AuthEmployeeAirlineIds);

            if ($request->has('status')) {
                $query->where('status', $request->get('status'));
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('picture', function ($row) {
                    $image_path = isset($row->Airline->picture) ? asset('storage/airline_img/' . $row->Airline->picture) : asset('storage/airline_img/no_logo.png');

                    $airlineName = isset($row->Airline->name) ? $row->Airline->name : '';
                    return '<div class="btn-group btn-group-sm my-2" role="group">
                                <a href="' . route('occ.sinlgeFlightDetails', ['id' => $row->id]) . '" target="_blank"><img src="' . $image_path . '" alt="' . $airlineName . '" style="max-width: 80px; max-height: 35px;"/></a>
                            </div>';
                })
                ->addColumn('iata', function ($row) {
                    return !empty($row->Airline) ? $row->Airline->iata : '-';
                })
                ->addColumn('icao', function ($row) {
                    return !empty($row->Airline) ? $row->Airline->icao : '-';
                })
                ->addColumn('flights_count', function ($row) {
                    return !empty($row->totalFlights()) ? $row->totalFlights() : '0';
                })
                ->addColumn('user', function ($row) {
                    $user   =   "-";
                    if (isset($row->UpdatedBy) && !empty($row->UpdatedBy)) {
                        $user = $row->UpdatedBy->name ?? '-';
                    } else {
                        $user = $row->CreatedBy->name??'-';
                    }
                    return $user;
                })
                ->addColumn('created_at', function ($row) {
                    $created_at   =   dateTimeFormat($row->created_at);
                    return $created_at;
                })
                ->addColumn('updated_at', function ($row) {
                    $updated_at   =   dateTimeFormat($row->updated_at);
                    return $updated_at;
                })
                // ->editColumn('contact4', function ($row) {
                //     return '--';
                // })
                // ->filterColumn('country', function ($query, $keyword) {
                //     $query->whereHas("country", function ($q) use ($keyword) {
                //         $q->where("name", $keyword);
                //     });
                //     })

                ->addColumn('actions', function ($row) {
                    if ($row->status == 'Approved') {
                        return '-';
                    } else {
                        return '<a href="javascript:void(0)" class="greenBtn activeSchedule" data-id="' . $row->id . '" style="border-radius: 5px; padding:3px 8px">Publish</a>';
                    }
                })
                ->rawColumns(['picture', 'iata', 'icao', 'flights_count', 'user', 'created_at', 'updated_at', 'actions'])
                ->make(true);
        }

        return view('pages.apps.flight-schedule.Flight-Schedule',compact('AuthEmployeeAirlineIds'));
    }


    public function flightScheduleChangeStatus(Request $request)
    {
        $msg    = "";
        $reply  = 0;
        $data   = [];
        $flight_datetime_array = [];
        $user_id = auth()->user()->id??null;

        DB::beginTransaction();
        try {
            $ifs = ImportFlightSchedule::where('id',$request->id)->first();
            if (!empty($ifs)) {
                $h_airports = Cache::remember('h_airports', 3600, function () {
                    return Airport::where('handling_airport', 1)->pluck('id')->toArray();
                });

                $flightsToInsert    =   [];
                $flightsToUpdate    =   [];
                $sequencesToInsert  =   [];
                $crawlerHistoryInsert       =   [];

                $importFlightHistory     =   [];

                $ifsDetails =  ImportFlightScheduleDetail::with('FlightNumber','Origin','Destination','aircraft','AircraftType')->where('import_flight_schedule_id',$request->id)->get();
                if (count($ifsDetails) > 0) {

                    foreach ($ifsDetails as $key => $ifsd) {

                        $periodDays = explode(',', $ifsd->schedule_days);
                        $periodSchedules = CarbonPeriod::create($ifsd->from_date, $ifsd->to_date);

                        $departure_airport_id = $ifsd->origin_airport_id ?? null;
                        $arrival_airport_id   = $ifsd->destination_airport_id ?? null;

                        $departureAirportTZ = $ifsd->Origin?->tz_database_time_zone;
                        $arrivalAirportTZ = $ifsd->Destination?->tz_database_time_zone;

                        foreach ($periodSchedules as $date) {
                            if (in_array($date->format('N'), $periodDays)) {
                                $flight_datetime = $date->format('Y-m-d');
                                $flight_day = $date->day;
                                $stdParse = Carbon::parse("$flight_datetime $ifsd->departure_time");
                                $staParse = Carbon::parse("$flight_datetime $ifsd->arrival_time");

                                if($ifs->time_zone == "local"){
                                    if (!empty($departureAirportTZ)) {
                                        $flightDateTime = convertTimezone($stdParse, $departureAirportTZ, "UTC");
                                        $stdParse = Carbon::parse("$flightDateTime");
                                        $flight_datetime = Carbon::parse($flightDateTime)->format("Y-m-d");
                                        $flight_day = (int) Carbon::parse($flightDateTime)->format('d');
                                    }

                                    if (!empty($arrivalAirportTZ)) {
                                        $flightDateTime = convertTimezone($staParse, $arrivalAirportTZ, "UTC");
                                        $staParse = Carbon::parse("$flightDateTime");
                                    }
                                }

                                if ($staParse->lessThan($stdParse)) {
                                    $staParse->addDay();
                                }

                                $scheduled_departure_time = $stdParse->format("Y-m-d H:i:s");
                                $scheduled_arrival_time   = $staParse->format("Y-m-d H:i:s");

                                $parseFlightDatetime = Carbon::parse($flight_datetime);
                                if (!$parseFlightDatetime->isAfter(Carbon::today())) {
                                    continue;
                                }

                                $flight_identifier = preg_replace('/\s+/', '', $ifsd?->FlightNumber?->flight_info).'/'.$flight_day;

                                $flightExist = Flight::with('aircraftType','aircraft','departureAirport','arrivalAirport')->where('flight_identifier', $flight_identifier)
                                    ->whereDate('scheduled_departure_time', Carbon::parse($flight_datetime)->toDateString())
                                    ->where(function ($q) use ($departure_airport_id) {
                                        $q->whereIn('departure_airport_id', [$departure_airport_id, 0])
                                          ->orWhereNull('departure_airport_id');
                                    })
                                    ->where(function ($q) use ($arrival_airport_id) {
                                        $q->whereIn('arrival_airport_id', [$arrival_airport_id, 0])
                                          ->orWhereNull('arrival_airport_id');
                                    })
                                    ->first();

                                if (!$flightExist) {
                                    $flightsToInsert[] = [
                                        'airline_id'               =>   $ifsd->airline_id,
                                        'master_id'                =>   $ifsd->flight_number_id,
                                        'flight_info'              =>   $ifsd?->FlightNumber?->flight_info,
                                        'flight_identifier'        =>   $flight_identifier,
                                        'flight_day'               =>   $flight_day,
                                        'aircraft_type_id'         =>   $ifsd->aircraft_type_id,
                                        'aircraft_id'              =>   $ifsd->aircraft_id,
                                        'flight_type_id'           =>   $ifsd->flight_type_id,
                                        'departure_airport_id'     =>   $departure_airport_id,
                                        'arrival_airport_id'       =>   $arrival_airport_id,
                                        'flight_datetime'          =>   $flight_datetime,
                                        'scheduled_departure_time' =>   $scheduled_departure_time,
                                        'scheduled_arrival_time'   =>   $scheduled_arrival_time,
                                        'departure_date'           =>   $stdParse->toDateString(),
                                        'arrival_date'             =>   $staParse->toDateString(),
                                        'std'                      =>   $scheduled_departure_time,
                                        'sta'                      =>   $scheduled_arrival_time,
                                        'created_by_id'            =>   $user_id,
                                        'create_type'              =>   'Upload',
                                        'creation_source'          =>   'Upload Schedule',
                                        // 'created_by_email'         => 2,
                                        'created_at'               => now(),
                                        'updated_at'               => now(),
                                    ];
                                } else {
                                    $aircraft_type_id   =   $flightExist->aircraft_type_id;
                                    if (!empty($ifsd->aircraft_type_id)) {
                                        $aircraft_type_id   =   $ifsd->aircraft_type_id;
                                    }

                                    $aircraft_id   =   $flightExist->aircraft_id;
                                    if (!empty($ifsd->aircraft_id)) {
                                        $aircraft_id   =   $ifsd->aircraft_id;
                                    }

                                    $flight_type_id     =   $flightExist->flight_type_id;
                                    if (!empty($ifsd->flight_type_id)) {
                                        $flight_type_id     =   $ifsd->flight_type_id;
                                    }

                                    $flightsToUpdate[] = [
                                        'id'                       => $flightExist->id,
                                        'airline_id'               => $ifsd->airline_id,
                                        'master_id'                => $ifsd->flight_number_id,
                                        'flight_info'              => $ifsd?->FlightNumber?->flight_info,
                                        'flight_identifier'         => $flight_identifier,
                                        'flight_day'               => $flight_day,
                                        'aircraft_type_id'         => $aircraft_type_id,
                                        'aircraft_id'              => $aircraft_id,
                                        'flight_type_id'            =>  $flight_type_id,
                                        'departure_airport_id'     => $departure_airport_id,
                                        'arrival_airport_id'       => $arrival_airport_id,
                                        'flight_datetime'          => $flight_datetime,
                                        'scheduled_departure_time' => $scheduled_departure_time,
                                        'scheduled_arrival_time'   => $scheduled_arrival_time,
                                        'departure_date'           => $stdParse->toDateString(),
                                        'arrival_date'             => $staParse->toDateString(),
                                        'std'                      => $scheduled_departure_time,
                                        'sta'                      => $scheduled_arrival_time,
                                        'status'                   => 'Active',
                                        'updated_by_id'            => $user_id,
                                        'create_type'              => 'Upload',
                                        'creation_source'          => 'Upload Schedule',
                                        // 'created_by_email'         => 3,
                                        'updated_at'               => now(),
                                    ];

                                    //Crawler History
                                        $history_data   =   [];
                                        $update_history =   [];

                                        if (!empty($departure_airport_id) && $flightExist->departure_airport_id != $departure_airport_id) {
                                            $history_data['old_departure_airport_id'] =   $flightExist->departure_airport_id;
                                            $history_data['departure_airport_id']     =   $departure_airport_id;

                                            $update_history['old_departure_airport'] =   $flightExist->departureAirport?->iata_code;
                                            $update_history['departure_airport']     =   $ifsd->Origin?->iata_code;
                                        }

                                        if (!empty($arrival_airport_id) && $flightExist->arrival_airport_id != $arrival_airport_id) {
                                            $history_data['old_arrival_airport_id'] =   $flightExist->arrival_airport_id;
                                            $history_data['arrival_airport_id']     =   $arrival_airport_id;

                                            $update_history['old_arrival_airport'] =   $flightExist->arrivalAirport?->iata_code;
                                            $update_history['arrival_airport']     =   $ifsd->Destination?->iata_code;
                                        }

                                        if ($flightExist->std != $scheduled_departure_time) {
                                            $history_data['old_std'] =   $flightExist->std;
                                            $history_data['std']     =   $scheduled_departure_time;

                                            $update_history['old_std'] =   $flightExist->std;
                                            $update_history['std']     =   $scheduled_departure_time;
                                        }

                                        if ($flightExist->sta != $scheduled_arrival_time) {
                                            $history_data['old_sta'] =   $flightExist->sta;
                                            $history_data['sta']     =   $scheduled_arrival_time;

                                            $update_history['old_sta']  =   $flightExist->sta;
                                            $update_history['sta']  =   $scheduled_arrival_time;
                                        }

                                        if ($flightExist->scheduled_departure_time != $scheduled_departure_time) {
                                            $history_data['old_scheduled_departure_time'] =   $flightExist->scheduled_departure_time;
                                            $history_data['scheduled_departure_time']     =   $scheduled_departure_time;
                                        }

                                        if ($flightExist->scheduled_arrival_time != $scheduled_arrival_time) {
                                            $history_data['old_scheduled_arrival_time'] =   $flightExist->scheduled_arrival_time;
                                            $history_data['scheduled_arrival_time']     =   $scheduled_arrival_time;
                                        }

                                        if (!empty($aircraft_type_id) && $flightExist->aircraft_type_id != $aircraft_type_id) {
                                            $history_data['old_aircraft_type_id'] =   $flightExist->aircraft_type_id;
                                            $history_data['aircraft_type_id']     =   $aircraft_type_id;

                                            $update_history['old_aircraft_type']  =   $flightExist->aircraftType?->iata_name;
                                            $update_history['aircraft_type']  =   $ifsd->AircraftType?->iata_name;
                                        }

                                        if (!empty($aircraft_id) && $flightExist->aircraft_id != $aircraft_id) {
                                            $history_data['old_aircraft_id'] =   $flightExist->aircraft_id;
                                            $history_data['aircraft_id']     =   $aircraft_id;

                                            $update_history['old_aircraft_reg']  =   $flightExist->aircraft?->name;
                                            $update_history['aircraft_reg']  =   $ifsd->aircraft?->name;
                                        }

                                        if ($flightExist->status != "Active") {
                                            $history_data['old_status'] =   $flightExist->status;
                                            $history_data['status']     =   "Active";

                                            $update_history['old_status']  =   $flightExist->status;
                                            $update_history['status']  =   "Active";
                                        }

                                        if (count($history_data) > 0) {
                                            $history_data['flight_id'] = $flightExist->id;
                                            $history_data['created_at'] = now();
                                            $history_data['updated_at'] = now();
                                            $history_data['function_name'] = "flightScheduleChangeStatus";
                                            $crawlerHistoryInsert[] =   $history_data;
                                        }
                                    //Crawler History



                                    $importFlightHistory[]    =   [
                                        'import_flight_schedule_id' => $ifs->id,
                                        'flight_id' =>  $flightExist->id,
                                        'history'    =>  !empty($update_history)?json_encode($update_history):null,
                                        'status'    =>  'update',
                                        'created_by'    => auth()->user()->id,
                                    ];
                                }

                            } else {
                                $flight_datetime = $date->format('Y-m-d');
                                $flight_day = $date->day;

                                $parseFlightDatetime = Carbon::parse($flight_datetime);
                                if (!$parseFlightDatetime->isAfter(Carbon::today())) {
                                    continue;
                                }

                                $flight_identifier = preg_replace('/\s+/', '', $ifsd?->FlightNumber?->flight_info).'/'.$flight_day;

                                $flightExist = Flight::where('flight_identifier', $flight_identifier)
                                    ->whereDate('scheduled_departure_time', Carbon::parse($flight_datetime)->toDateString())
                                    ->where(function ($q) use ($departure_airport_id) {
                                        $q->whereIn('departure_airport_id', [$departure_airport_id, 0])
                                          ->orWhereNull('departure_airport_id');
                                    })
                                    ->where(function ($q) use ($arrival_airport_id) {
                                        $q->whereIn('arrival_airport_id', [$arrival_airport_id, 0])
                                          ->orWhereNull('arrival_airport_id');
                                    })
                                    ->first();
                                if (!empty($flightExist)) {
                                    $importFlightHistory[]   =   [
                                        'import_flight_schedule_id' => $ifs->id,
                                        'flight_id' =>  $flightExist->id,
                                        'history'    =>  null,
                                        'status'    =>  'missing',
                                        'created_by'    => auth()->user()->id,
                                    ];
                                }
                            }
                        }
                    }
                    // return (count($flightsToInsert)+count($flightsToUpdate));
                }

                $createdCount = 0;
                $updatedCount = 0;

                // ✅ bulk insert flights
                if (!empty($flightsToInsert)) {
                    Flight::insert($flightsToInsert);
                    $createdCount = count($flightsToInsert);

                    // nayi flights ke IDs nikalni hongi sequences banane ke liye
                    $newFlights = Flight::whereIn('flight_info', array_column($flightsToInsert, 'flight_info'))
                        ->whereIn('flight_identifier', array_column($flightsToInsert, 'flight_identifier'))
                        ->whereIn('flight_day', array_column($flightsToInsert, 'flight_day'))
                        ->whereIn('create_type', array_column($flightsToInsert, 'create_type'))
                        ->get();

                    foreach ($newFlights as $flightCreate) {
                        $h_airport = in_array($flightCreate->departure_airport_id, $h_airports)
                            ? $flightCreate->departure_airport_id
                            : (in_array($flightCreate->arrival_airport_id, $h_airports) ? $flightCreate->arrival_airport_id : 0);

                        $flightSequence = FlightSequences::where('airline_id', $flightCreate->airline_id)
                            ->where('scheduled_arrival_time', '<', $flightCreate->scheduled_departure_time)
                            ->where(function ($q) use ($h_airport) {
                                $q->where('departure_airport_id', $h_airport)
                                  ->orWhere('arrival_airport_id', $h_airport);
                            })
                            ->orderByDesc('scheduled_arrival_time')
                            ->first();

                        $sequencesToInsert[] = [
                            'flight_id'                => $flightCreate->id,
                            'airline_id'               => $flightCreate->airline_id,
                            'flight_date'              => $flightCreate->flight_datetime,
                            'flight_day'               => $flightCreate->flight_day,
                            'flight_info'              => $flightCreate->flight_info,
                            'scheduled_departure_time' => $flightCreate->scheduled_departure_time,
                            'scheduled_arrival_time'   => $flightCreate->scheduled_arrival_time,
                            'arrival_airport_id'       => $flightCreate->arrival_airport_id,
                            'departure_airport_id'     => $flightCreate->departure_airport_id,
                            'aircraft_type_id'         => $flightCreate->aircraft_type_id,
                            'aircraft_id'              => $flightCreate->aircraft_id,
                            'row'                      => isset($flightSequence)? $flightSequence->row+1 : 0,
                            'column'                   => isset($flightSequence) ? $flightSequence->column + 1 : 0,
                            'created_at'               => now(),
                            'updated_at'               => now(),
                        ];

                        $importFlightHistory[]   =   [
                            'import_flight_schedule_id' => $ifs->id,
                            'flight_id' =>  $flightCreate->id,
                            'history'    =>  null,
                            'status'    =>  'create',
                            'created_by'    => auth()->user()->id,
                        ];

                    }
                }

                // ✅ bulk insert/update FlightSequences (duplicate na ho)
                if (!empty($sequencesToInsert)) {
                    FlightSequences::upsert(
                        $sequencesToInsert,
                        ['flight_id'], // ensure duplicate na bane same flight ke liye
                        [
                            'airline_id', 'flight_date', 'flight_day', 'flight_info',
                            'scheduled_departure_time', 'scheduled_arrival_time',
                            'arrival_airport_id', 'departure_airport_id',
                            'aircraft_type_id', 'aircraft_id', 'row', 'column', 'updated_at'
                        ]
                    );
                }

                // ✅ bulk update flights
                if (!empty($flightsToUpdate)) {
                    Flight::upsert(
                        $flightsToUpdate,
                        ['id'],
                        [
                            'aircraft_type_id', 'aircraft_id', 'departure_airport_id', 'arrival_airport_id',
                            'flight_datetime', 'scheduled_departure_time', 'scheduled_arrival_time',
                            'departure_date', 'arrival_date', 'std', 'sta','status','updated_by_id','created_by_email','updated_at'
                        ]
                    );
                    $updatedCount = count($flightsToUpdate);

                    // ✅ Separate arrays for update and insert
                    $sequencesToUpdate = [];
                    $sequencesToInsert = [];

                    foreach ($flightsToUpdate as $flightSeqToUpdate) {
                        $flightSeq = FlightSequences::where('flight_id', $flightSeqToUpdate['id'])->first();

                        if (!empty($flightSeq)) {
                            // ✅ Existing sequence - prepare for update
                            $sequencesToUpdate[] = [
                                'id'                       => $flightSeq->id,
                                'airline_id'               => $flightSeqToUpdate['airline_id'],
                                'flight_date'              => $flightSeqToUpdate['flight_datetime'],
                                'flight_day'               => $flightSeqToUpdate['flight_day'],
                                'flight_info'              => $flightSeqToUpdate['flight_info'],
                                'scheduled_departure_time' => $flightSeqToUpdate['scheduled_departure_time'],
                                'scheduled_arrival_time'   => $flightSeqToUpdate['scheduled_arrival_time'],
                                'arrival_airport_id'       => $flightSeqToUpdate['arrival_airport_id'],
                                'departure_airport_id'     => $flightSeqToUpdate['departure_airport_id'],
                                'aircraft_type_id'         => $flightSeqToUpdate['aircraft_type_id'],
                                'aircraft_id'              => $flightSeqToUpdate['aircraft_id'],
                                'row'                      => $flightSeq->row, // Existing row preserve
                                'column'                   => $flightSeq->column, // Existing column preserve
                                'updated_at'               => now(),
                            ];
                        } else {
                            // ✅ New sequence - prepare for insert
                            $h_airport = in_array($flightSeqToUpdate['departure_airport_id'], $h_airports)
                                ? $flightSeqToUpdate['departure_airport_id']
                                : (in_array($flightSeqToUpdate['arrival_airport_id'], $h_airports) ? $flightSeqToUpdate['arrival_airport_id'] : 0);

                            $flightSequence = FlightSequences::where('airline_id', $flightSeqToUpdate['airline_id'])
                                ->where('scheduled_arrival_time', '<', $flightSeqToUpdate['scheduled_departure_time'])
                                ->where(function ($q) use ($h_airport) {
                                    $q->where('departure_airport_id', $h_airport)
                                      ->orWhere('arrival_airport_id', $h_airport);
                                })
                                ->orderByDesc('scheduled_arrival_time')
                                ->first();

                            $sequencesToInsert[] = [
                                'flight_id'                => $flightSeqToUpdate['id'],
                                'airline_id'               => $flightSeqToUpdate['airline_id'],
                                'flight_date'              => $flightSeqToUpdate['flight_datetime'],
                                'flight_day'               => $flightSeqToUpdate['flight_day'],
                                'flight_info'              => $flightSeqToUpdate['flight_info'],
                                'scheduled_departure_time' => $flightSeqToUpdate['scheduled_departure_time'],
                                'scheduled_arrival_time'   => $flightSeqToUpdate['scheduled_arrival_time'],
                                'arrival_airport_id'       => $flightSeqToUpdate['arrival_airport_id'],
                                'departure_airport_id'     => $flightSeqToUpdate['departure_airport_id'],
                                'aircraft_type_id'         => $flightSeqToUpdate['aircraft_type_id'],
                                'aircraft_id'              => $flightSeqToUpdate['aircraft_id'],
                                'row'                      => isset($flightSequence)? $flightSequence->row + 1 : 0,
                                'column'                   => isset($flightSequence) ? $flightSequence->column + 1 : 0,
                                'created_at'               => now(),
                                'updated_at'               => now(),
                            ];
                        }
                    }

                    // ✅ Bulk insert new sequences
                    if (!empty($sequencesToInsert)) {
                        FlightSequences::insert($sequencesToInsert);
                    }

                    // ✅ Alternative: More efficient bulk update using upsert with IDs
                    if (!empty($sequencesToUpdate)) {
                        FlightSequences::upsert(
                            $sequencesToUpdate,
                            ['id'], // Use ID for existing records
                            [
                                'airline_id', 'flight_date', 'flight_day', 'flight_info',
                                'scheduled_departure_time', 'scheduled_arrival_time',
                                'arrival_airport_id', 'departure_airport_id',
                                'aircraft_type_id', 'aircraft_id', 'updated_at'
                                // Note: row and column excluded to preserve existing values
                            ]
                        );
                    }
                }

                if ($createdCount > 0 || $updatedCount > 0) {
                    foreach ($crawlerHistoryInsert as $row) {
                        \App\Models\Admin\CrawlerHistory::create($row);
                    }

                    if (!empty($importFlightHistory)) {
                        ImportFlightHistory::insert($importFlightHistory);
                    }

                    $ifs->update(['status' => 'Approved']);
                    DB::commit();
                    return ajax_form_response([], true, "Flight Created Total: {$createdCount}, Updated Total: {$updatedCount}");
                }

            }
        } catch (\Exception $e) {
            DB::rollBack();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply === 1) {
            DB::commit();
            return ajax_form_response($data, true, $msg);
        } else {
            DB::rollBack();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }


    public function uploadFlightSchedule()
    {
        $airlines   =   Airline::where('active', 'Y')->get();
        $data   =   [
            'airlines'  =>  $airlines,
        ];
        return view('pages.apps.flight-schedule.Upload-Schedule', $data);
    }

    public function submitUploadFlightSchedule(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'template_name' => ['required', 'string'],
            'time_zone'     => ['required'],
            'file_type'     => ['required'],
            'file'          => ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return redirect()->back()->with('error', $error[0])->withInput();
            }
        }

        ini_set('max_execution_time', '30000');

        try {
            $records = Excel::toArray(new FlightScheduleImport(), $request->file);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to read file: ' . $e->getMessage())->withInput();
        }

        $rows = $records[0] ?? [];

        if (empty($rows) || count($rows) == 0) {
            return redirect()->back()->with('error', 'File has no record')->withInput();
        }

        // Filter only rows with flt_no and normalize keys to lowercase if needed
        $rows = collect($rows)->filter(function ($r) {
            return !empty($r['flt_no'] ?? $r['FLT_NO'] ?? null);
        })->map(function ($r) {
            // Normalize keys (in case Excel headers are uppercase)
            $normalized = [];
            foreach ($r as $k => $v) {
                $normalized[strtolower($k)] = $v;
            }
            return $normalized;
        })->values();

        // helper caches
        $airlineCache = [];
        $airportCache = [];
        $svcTypeCache = [];
        $aircraftTypeCache = []; // key: airlineId .'|'. (icao|iata)
        $masterAircraftCache = []; // key: ac_type
        $flightNumberCache = []; // key: airlineId.'|'.$flight_info.'|'.$originId.'|'.$destId

        // Group rows by airline code extracted from flt_no (IATA or ICAO)
        $groups = $rows->groupBy(function ($row) {
            if (isset($row['airline'])) {
                $flt_no = trim($row['airline']).trim($row['flt_no']);
            } else {
                $flt_no = trim($row['flt_no']);
            }
            $clean_flt_no = str_replace(['-', ' '], '', $flt_no);
            $first_three = substr($clean_flt_no, 0, 3);
            $first_three = trim($first_three);
            if (preg_match('/\d/', $first_three) || strlen($first_three) == 2) {
                return substr($first_three, 0, 2);
            } else {
                return $first_three;
            }
        });


        $anySuccess = false;
        $errors = [];

        foreach ($groups as $n_airline_code => $flightRows) {
            DB::beginTransaction();
            try {
                // Get or create airline (including trashed check if you want)
                $airline = $this->getOrCreateAirline($n_airline_code, $airlineCache);

                if (empty($airline)) {
                    // if for some reason unable to create, skip this group and log
                    throw new \Exception("Unable to resolve or create airline: {$n_airline_code}");
                }

                $ifs_total_flights = 0;
                // Create import_flight_schedule for this airline
                $importFlightSchedule = ImportFlightSchedule::create([
                    'airline_id'    => $airline->id,
                    'template_name' => $request->template_name,
                    'time_zone'     => $request->time_zone,
                    'created_by_id' => auth()->user()->id,
                    'ip_address'    => $request->ip(),
                ]);

                $detailsBatch = [];
                $detailTimestampsNow = now();

                foreach ($flightRows as $row) {
                    // --- FLIGHT TYPE ---
                        $flight_type_id = null;
                        if (!empty($row['svc_type'])) {
                            $svc_type = trim($row['svc_type']);
                            $getFlightType = $this->getFlightType($svc_type, $svcTypeCache);
                            $flight_type_id = $getFlightType?->id;
                        }
                    // --- FLIGHT TYPE ---

                    // --- ORIGIN ---
                        if (empty($row['origin'])) {
                            throw new \Exception("Origin Airport is required for flight: {$row['flt_no']}");
                        }
                        $originCode = trim($row['origin']);
                        $originAirport = $this->getAirportByCode($originCode, $airportCache);
                        if (empty($originAirport)) {
                            throw new \Exception("Origin Airport not found: {$originCode}");
                        }
                    // --- ORIGIN ---

                    // --- DESTINATION ---
                        if (empty($row['destn'])) {
                            throw new \Exception("Destination Airport is required for flight: {$row['flt_no']}");
                        }
                        $destCode = trim($row['destn']);
                        $destinationAirport = $this->getAirportByCode($destCode, $airportCache);
                        if (empty($destinationAirport)) {
                            throw new \Exception("Destination Airport not found: {$destCode}");
                        }
                    // --- DESTINATION ---

                    // --- SKIP NOT HANDLING ---
                        $isValid = airlineHandlingAirport($airline->id, $originAirport->id, $destinationAirport->id);
                            if (!$isValid) {
                                continue;
                            }
                    // --- SKIP NOT HANDLING ---

                    // --- FLIGHT NUMBER / FLIGHT INFO ---
                        if (isset($row['airline'])) {
                            $flt_no = trim($row['airline']).trim($row['flt_no']);
                        } else {
                            $flt_no = trim($row['flt_no']);
                        }
                        
                        // remove the airline code prefix from flt_no (original logic)
                        $clean_flt_no = str_replace(['-', ' '], '', $flt_no);
                        $fn = $this->extractFlightNumberAfterPrefix($clean_flt_no, $n_airline_code);
                        // build flight_info exactly as before: "CODE fn"
                        $flight_info = $n_airline_code . ' ' . ltrim($fn);

                        $flightNumberKey = implode('|', [
                            $airline->id,
                            $flight_info,
                            $originAirport->id,
                            $destinationAirport->id,
                        ]);

                        if (!isset($flightNumberCache[$flightNumberKey])) {
                            $flightNumber = FlightNumber::where([
                                'flight_info' => $flight_info,
                                'airline_id' => $airline->id,
                                'departure_airport_id' => $originAirport->id,
                                'arrival_airport_id' => $destinationAirport->id,
                            ])->first();

                            if (empty($flightNumber)) {
                                $flightNumber = FlightNumber::create([
                                    'flight_number' => ltrim($fn),
                                    'flight_info'   => $flight_info,
                                    'airline_id'    => $airline->id,
                                    'departure_airport_id' => $originAirport->id,
                                    'arrival_airport_id'   => $destinationAirport->id,
                                ]);
                            }
                            $flightNumberCache[$flightNumberKey] = $flightNumber;
                        } else {
                            $flightNumber = $flightNumberCache[$flightNumberKey];
                        }
                    // --- FLIGHT NUMBER / FLIGHT INFO ---

                    // --- DATES ---
                        $from_date = trim($row['eff_date']);
                        $to_date = isset($row['end_date']) ? trim($row['end_date']) : '';
                        $from_date = dateFormatting($from_date);
                        if (!empty($to_date)) {
                            $to_date = dateFormatting($to_date);
                        } else {
                            $to_date = $from_date;
                        }
                    // --- DATES ---

                    // --- DAYS ---
                        $days = isset($row['days']) ? trim($row['days']) : '';
                        if (empty($days)) {
                            $dateTmp = Carbon::parse($from_date);
                            $fullDayName = $dateTmp->format('l');
                            $schedule_days = stringToDays($fullDayName);
                        } else {
                            $schedule_days = (string)$days;
                            $schedule_days = preg_replace('/[^0-9]/', '', $schedule_days);
                            $schedule_days = str_split($schedule_days);
                            $schedule_days = implode(",", $schedule_days);
                        }
                    // --- DAYS ---


                    // --- TIMES ---
                        $dep_time = trim($row['dep_time'] ?? '');
                        $arr_time = trim($row['arr_time'] ?? '');
                        if (preg_match('/^\d*\.?\d+$/', $dep_time)) {
                            $dep_time = SharedDate::excelToDateTimeObject($dep_time)->format('H:i');
                        }
                        if (preg_match('/^\d*\.?\d+$/', $arr_time)) {
                            $arr_time = SharedDate::excelToDateTimeObject($arr_time)->format('H:i');
                        }
                    // --- TIMES ---

                    // --- AIRCRAFT TYPE / REG ---
                        $aircraft_type_id = null;
                        $aircraft_id = null;
                        $ac_type = trim($row['ac_type'] ?? '');
                        $aircraft_reg = trim($row['ac_reg'] ?? '');

                        if (!empty($ac_type)) {
                            $aircraftTypeKey = $airline->id . '|' . $ac_type;
                            if (!isset($aircraftTypeCache[$aircraftTypeKey])) {
                                // try AircraftType for airline
                                $aircraftType = AircraftType::where('airline_id', $airline->id)
                                    ->where(function ($q) use ($ac_type) {
                                        $q->where('icao', $ac_type)
                                            ->orWhere('iata_name', $ac_type);
                                    })->first();

                                if ($aircraftType) {
                                    $aircraftTypeCache[$aircraftTypeKey] = $aircraftType;
                                } else {
                                    // try MasterAircraftType
                                    if (!isset($masterAircraftCache[$ac_type])) {
                                        $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($ac_type) {
                                            $q->where('icao', $ac_type)
                                                ->orWhere('iata', $ac_type);
                                        })->first();
                                        $masterAircraftCache[$ac_type] = $mat;
                                    } else {
                                        $mat = $masterAircraftCache[$ac_type];
                                    }

                                    if (!empty($mat)) {
                                        $aircraftType = AircraftType::create([
                                            'airline_id' => $airline->id,
                                            'aircraft_type_master_id' => $mat->id,
                                            'name' => $mat->name ?? null,
                                            'icao' => $mat->icao ?? null,
                                            'iata_name' => $mat->iata ?? null,
                                            'creation_source' => 'submitUploadFlightSchedule',
                                        ]);
                                        $aircraftTypeCache[$aircraftTypeKey] = $aircraftType;
                                    } else {
                                        // create master and then aircraft type
                                        $icao = null;
                                        $iata = null;
                                        if (strlen($ac_type) == 3) {
                                            $iata = $ac_type;
                                        } else {
                                            $icao = $ac_type;
                                        }
                                        $mat = \App\Models\Admin\MasterAircraftType::create([
                                            'icao' => $icao,
                                            'iata' => $iata,
                                        ]);
                                        $masterAircraftCache[$ac_type] = $mat;
                                        $aircraftType = AircraftType::create([
                                            'airline_id' => $airline->id,
                                            'aircraft_type_master_id' => $mat->id,
                                            'icao' => $mat->icao,
                                            'iata_name' => $mat->iata,
                                            'creation_source' => 'submitUploadFlightSchedule',
                                        ]);
                                        $aircraftTypeCache[$aircraftTypeKey] = $aircraftType;
                                    }
                                }
                            }

                            $aircraft_type_record = $aircraftTypeCache[$aircraftTypeKey] ?? null;
                            if (!empty($aircraft_type_record)) {
                                $aircraft_type_id = $aircraft_type_record->id;
                            }
                        }

                        if (!empty($aircraft_reg)) {
                            // registerAircraft assumed available in project
                            $aircraft = registerAircraft(str_replace('-', '', $aircraft_reg), $airline->id);
                            if ($aircraft && !empty($aircraft->id)) {
                                if (!empty($aircraft_type_id) && !is_null($aircraft_type_id)) {
                                    Aircraft::where('id', $aircraft->id)->update([
                                        'aircraft_type_id' => $aircraft_type_id
                                    ]);
                                }
                                $aircraft_id = $aircraft->id;
                            }
                        }
                    // --- AIRCRAFT TYPE / REG ---

                    // --- FLIGHT COUNTS BETWEEN DATE RANGE ---
                        $total_flights = $this->calculateFlightCount($from_date, $to_date, $schedule_days);
                        $ifs_total_flights += $total_flights;
                    // --- FLIGHT COUNTS BETWEEN DATE RANGE ---

                    // --- BUILD DETAIL ROW ---
                        $detailRow = [
                            'import_flight_schedule_id' => $importFlightSchedule->id,
                            'airline_id'                => $airline->id,
                            'flight_number_id'          => $flightNumber?->id ?? null,
                            'flight_info'               => $flightNumber?->flight_info,
                            'flight_type_id'            => $flight_type_id??null,
                            'from_date'                 => $from_date,
                            'to_date'                   => $to_date,
                            'schedule_days'             => $schedule_days,
                            'origin_airport_id'         => $originAirport->id,
                            'departure_time'            => $dep_time,
                            'destination_airport_id'    => $destinationAirport->id,
                            'arrival_time'              => $arr_time,
                            'aircraft_type_id'          => $aircraft_type_id ?? null,
                            'aircraft_id'               => $aircraft_id ?? null,
                            'cfg_c'                     => !empty($row['cfg_c']) ? trim($row['cfg_c']) : '',
                            'cfg_f'                     => !empty($row['cfg_f']) ? trim($row['cfg_f']) : '',
                            'cfg_w'                     => !empty($row['cfg_w']) ? trim($row['cfg_w']) : '',
                            'cfg_y'                     => !empty($row['cfg_y']) ? trim($row['cfg_y']) : '',
                            'notes'                     => !empty($row['notes']) ? trim($row['notes']) : '',
                            'total_flights'             =>  $total_flights,
                            'created_at'                => $detailTimestampsNow,
                            'updated_at'                => $detailTimestampsNow,
                        ];
                    // --- BUILD DETAIL ROW ---
                    $detailsBatch[] = $detailRow;
                } // end foreach flightRows

                // Insert batch (if any)
                if (!empty($detailsBatch)) {
                    // chunk inserts to avoid huge query if file very big
                    $chunks = array_chunk($detailsBatch, 500);
                    foreach ($chunks as $chunk) {
                        ImportFlightScheduleDetail::insert($chunk);
                    }
                }

                // Update import_flight_schedule from_date / to_date using details
                $dates = DB::table('import_flight_schedule_details')
                    ->select(DB::raw('MAX(from_date) as highestFromDate'), DB::raw('MIN(from_date) as lowestFromDate'))
                    ->where('import_flight_schedule_id', $importFlightSchedule->id)
                    ->first();

                ImportFlightSchedule::where('id', $importFlightSchedule->id)->update([
                    'from_date'     =>  $dates->lowestFromDate,
                    'to_date'       =>  $dates->highestFromDate,
                    'total_flights' =>  $ifs_total_flights,
                ]);

                DB::commit();
                $anySuccess = true;
            } catch (\Exception $e) {
                DB::rollback();
                // Log and continue with next airline group
                \Log::error('Flight schedule import error for airline ' . $n_airline_code . ' : ' . $e->getMessage(), [
                    'exception' => $e,
                ]);
                $errors[] = "Airline {$n_airline_code}: " . $e->getMessage();
                // continue to next group
            }
        } // end foreach groups

        // After processing all groups
        try {
            // Run pairing only after all inserts (as your original code did)
            pairingFlightNumbers();
        } catch (\Exception $e) {
            \Log::error('pairingFlightNumbers failed: ' . $e->getMessage(), ['exception' => $e]);
            $errors[] = 'pairingFlightNumbers: ' . $e->getMessage();
        }

        if ($anySuccess) {
            $msg = 'Upload completed';
            if (!empty($errors)) {
                $msg .= '. Some issues: ' . implode(' | ', array_slice($errors, 0, 5)); // show a few
            }
            return redirect()->route('occ.flightSchedule')->with('success', $msg);
        } else {
            $errMsg = !empty($errors) ? implode(' | ', $errors) : 'No data imported';
            // dd($errMsg);
            return redirect()->back()->with('error', $errMsg)->withInput();
        }
    }

    // Flight Schedule History
    public function flightScheduleHistory(Request $request, $id)
    {
        $import_flight_schedule = ImportFlightSchedule::where('id', $id)->select('id', 'airline_id')->first();

        if ($request->ajax()) {
            $histories = FlightScheduleHistory::where('import_flight_schedule_id', $id)
                 ->with('flight:id,flight_info,departure_airport_id,arrival_airport_id,std,sta')
                  ->where('status', 'create')
                ->get();

            return DataTables::of($histories)
                ->addColumn('flight', function ($row) {
                    return $row->flight ? $row->flight->flight_info : '-';
                })
                ->addColumn('departure', function ($row) {
                    return $row->flight ? $row->flight->departureAirport->iata_code : '-';
                })
                ->addColumn('arrival', function ($row) {
                    return $row->flight ? $row->flight->arrivalAirport->iata_code : '-';
                })
                ->addColumn('std', function ($row) {
                    if ($row->flight && $row->flight->std) {
                        return \Carbon\Carbon::parse($row->flight->std)->format('d-M-Y H:i');
                    }
                    return '-';
                })
                ->addColumn('sta', function ($row) {
                    if ($row->flight && $row->flight->sta) {
                        return \Carbon\Carbon::parse($row->flight->sta)->format('d-M-Y H:i');
                    }
                    return '-';
                })
                ->addColumn('history', function ($row) {
                    return '-';
                })
                ->addColumn('status', function ($row) {
                    $color = $row->status == 'update' ? 'warning' : ($row->status == 'create' ? 'success' : 'danger');
                    return '<span class="badge bg-' . $color . '">' . ucfirst($row->status) . '</span>';
                })
                ->rawColumns([ 'status'])
                ->make(true);
        }

        return view('pages.apps.flight-schedule.partials.flight-history', compact('id','import_flight_schedule'));

    }

    // Flight Scedule Update History

    public function flightScheduleUpdateHistory($id, Request $request)
    {
        $histories = FlightScheduleHistory::where('import_flight_schedule_id', $id)
            ->with('flight:id,flight_info,departure_airport_id,arrival_airport_id,std,sta')
            ->where('status', 'update')
            ->get();

        return DataTables::of($histories)
            ->addColumn('flight', function ($row) {
                return $row->flight ? $row->flight->flight_info : '-';
            })
            ->addColumn('departure', function ($row) {
                return $row->flight ? $row->flight->departureAirport->iata_code : '-';
            })
            ->addColumn('arrival', function ($row) {
                return $row->flight ? $row->flight->arrivalAirport->iata_code : '-';
            })
            ->addColumn('std', function ($row) {
                if ($row->flight && $row->flight->std) {
                    return \Carbon\Carbon::parse($row->flight->std)->format('d-M-Y H:i');
                }
                return '-';
            })
            ->addColumn('sta', function ($row) {
                if ($row->flight && $row->flight->sta) {
                    return \Carbon\Carbon::parse($row->flight->sta)->format('d-M-Y H:i');
                }
                return '-';
            })
            ->addColumn('history', function ($row) {
                return '-';
            })
            ->addColumn('status', function ($row) {
                $color = $row->status == 'update' ? 'warning' : ($row->status == 'create' ? 'success' : 'danger');
                return '<span class="badge bg-' . $color . '">' . ucfirst($row->status) . '</span>';
            })
            ->rawColumns([ 'status'])
            ->make(true);
    }

   // Removed Flight Schedule History
    public function flightScheduleRemovedHistory($id, Request $request)
    {
        $histories = FlightScheduleHistory::where('import_flight_schedule_id', $id)
            ->with('flight:id,flight_info,departure_airport_id,arrival_airport_id,std,sta')
            ->where('status', 'missing')
            ->where('deleted_at', null)
            ->get();

        return DataTables::of($histories)
            ->addColumn('sel', function ($row) {
                return '<input type="checkbox" class="scheduleSelect" value="' . $row->flight_id . '">';
            })
            ->addColumn('flight', function ($row) {
                return $row->flight ? $row->flight->flight_info : '-';
            })
            ->addColumn('departure', function ($row) {
                return $row->flight ? $row->flight->departureAirport->iata_code : '-';
            })
            ->addColumn('arrival', function ($row) {
                return $row->flight ? $row->flight->arrivalAirport->iata_code : '-';
            })
            ->addColumn('std', function ($row) {
                if ($row->flight && $row->flight->std) {
                    return \Carbon\Carbon::parse($row->flight->std)->format('d-M-Y H:i');
                }
                return '-';
            })
            ->addColumn('sta', function ($row) {
                if ($row->flight && $row->flight->sta) {
                    return \Carbon\Carbon::parse($row->flight->sta)->format('d-M-Y H:i');
                }
                return '-';
            })
            ->addColumn('history', function ($row) {
                return '-';
            })
            ->addColumn('status', function ($row) {
                $color = match ($row->status) {
                    'update' => 'warning',
                    'create' => 'success',
                    'missing' => 'danger',
                    default => 'secondary',
                };

                $label = $row->status === 'missing' ? 'To Be Removed' : ucfirst($row->status);

                return '<span class="badge bg-' . $color . '">' . $label . '</span>';
            })
            ->rawColumns([ 'sel' ,'status'])
            ->make(true);
    }

   // Delete Bulk Flight  Schedule

    public function deleteBulkSchedule(Request $request)
    {
        $ids = $request->ids;

        if (!empty($ids)) {
            Flight::whereIn('id', $ids)->update(['deleted_at' => now()]);
            FlightSequences::whereIn('flight_id', $ids)->delete();

            FlightScheduleHistory::whereIn('flight_id', $ids)->update(['deleted_at' => now()]);

            Flasher::addSuccess('Selected flight schedule deleted successfully.');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        }

        Flasher::addError('No flight schedule selected for deletion.');
        $response = [
            'flasher' => Flasher::render(),
            'success' => false,
        ];
        return response()->json($response);
    }

    private function calculateFlightCount($from_date, $to_date, $schedule_days) {
        if (empty($schedule_days)) {
            return 0;
        }

        // Split comma-separated days and trim spaces
        $periodDays = collect(explode(',', $schedule_days))
            ->map(fn($d) => trim($d))
            ->filter()
            ->toArray();

        $count = 0;
        $period = CarbonPeriod::create($from_date, $to_date);

        foreach ($period as $date) {
            // format('N'): 1=Monday ... 7=Sunday
            if (in_array($date->format('N'), $periodDays)) {
                $count++;
            }
        }

        return $count;
    }


    /**
     * Helper: get Flight Type and cache result.
     */
    private function getFlightType(string $code, array &$cache)
    {
        $code = trim($code);
        if (empty($code)) return null;
        if (isset($cache[$code])) return $cache[$code];

        $flightType = \App\Models\Admin\Flighttype::where('code', $code)->first();
        $cache[$code] = $flightType;
        return $flightType;
    }

    /**
     * Helper: get or create airline and cache result.
     */
    private function getOrCreateAirline(string $code, array &$cache)
    {
        $code = trim($code);
        if (empty($code)) {
            return null;
        }
        if (isset($cache[$code])) {
            return $cache[$code];
        }

        // try find including trashed (in case you want to reuse deleted airlines)
        $airline = Airline::withTrashed()->where('iata', $code)->orWhere('icao', $code)->first();

        if (empty($airline)) {
            // attempt to set iata or icao depending on length
            $iata = null; $icao = null;
            if (strlen($code) == 2) $iata = $code;
            else $icao = $code;

            $airline = Airline::create([
                'iata' => $iata,
                'icao' => $icao,
            ]);
        } else {
            // if the found airline is trashed, restore it
            if (method_exists($airline, 'trashed') && $airline->trashed()) {
                $airline->restore();
            }
        }

        $cache[$code] = $airline;
        return $airline;
    }

    /**
     * Helper: get airport by IATA or ICAO and cache result
     */
    private function getAirportByCode(string $code, array &$cache)
    {
        $code = trim($code);
        if (empty($code)) return null;
        if (isset($cache[$code])) return $cache[$code];

        $airport = Airport::select('id')->where('iata_code', $code)->orWhere('icao_code', $code)->first();
        $cache[$code] = $airport;
        return $airport;
    }

    /**
     * Helper: extract flight number (part after airline prefix)
     */
    private function extractFlightNumberAfterPrefix(string $cleanFltNo, string $prefix)
    {
        // remove prefix if present (case-insensitive)
        $prefix = preg_quote($prefix, '/');
        if (preg_match("/^{$prefix}/i", $cleanFltNo)) {
            return preg_replace("/^{$prefix}/i", '', $cleanFltNo);
        }
        // if prefix not at start, try other heuristics: split on first non-digit after prefix
        // fallback: return original
        return $cleanFltNo;
    }


    public function InsetIntoTempFlightSchedule($record)
    {
        $import_flight_schedule_id  =   $record['import_flight_schedule_id'];

        $from_date                  =   $record['from_date'];
        $to_date                    =   $record['to_date'];
        $days_array                 =   explode(',', $record['schedule_days']);

        $import_flight_schedule = ImportFlightSchedule::select('status')->where('id', $import_flight_schedule_id)->first();

        // if ($import_flight_schedule->status == "Approved") {
        //     Flight::where([
        //         'airline_id'        =>  $record['airline_id'],
        //         'flight_number_id'  =>  $record['flight_number_id'],
        //     ])
        //     ->whereDate('departure_date', '>=', $from_date)
        //     ->whereDate('arrival_date', '<=', $to_date)
        //     ->delete();
        // }

        $current_date = $from_date;
        $end_date = $to_date;
        $total_flights  =   0;
        while ($current_date <= $to_date) {

            $date = Carbon::parse($current_date);
            $fullDayName = $date->format('l');
            $flight_day    =   $date->day;
            $day_of_week  =   stringToDays($fullDayName);
            // $day_of_week = date('l', strtotime($current_date));

            if (in_array($day_of_week, $days_array)) {
                $total_flights += 1;
                $flight_datetime        =   $current_date . ' ' . $record['departure_time'];
                // Convert to UTC
                // $flight_datetime = Carbon::parse($flight_datetime)->utc()->format('Y-m-d H:i');
                $departure_date_time    =   $current_date . ' ' . $record['departure_time'];
                $arrival_date_time      =   $current_date . ' ' . $record['arrival_time'];

                $departure_date     =   $current_date;
                $departure_time     =   $record['departure_time'];

                $arrival_date       =   $current_date;
                $arrival_time       =   $record['arrival_time'];

                if ($arrival_date_time < $departure_date_time) {
                    $arrival_date   =   date('Y-m-d', strtotime($current_date . ' +1 day'));
                }

                $temp_flight_schedule_data = [
                    'import_flight_schedule_detail_id'  =>  $record['id'],
                    'flight_number_id'                  =>  $record['flight_number_id'],
                    'airline_id'                        =>  $record['airline_id'],
                    'aircraft_type_id'                  =>  $record['aircraft_type_id'] ?? null,
                    'aircraft_id'                       =>  $record['aircraft_id'] ?? null,
                    'flight_datetime'                   =>  $flight_datetime,
                    'origin_airport_id'                 =>  $record['origin_airport_id'],
                    'departure_date'                    =>  $departure_date,
                    'departure_time'                    =>  $departure_time,
                    'destination_airport_id'            =>  $record['destination_airport_id'],
                    'arrival_date'                      =>  $arrival_date,
                    'arrival_time'                      =>  $arrival_time,
                ];
                $temp_flight_schedule = TempFlightSchedule::create($temp_flight_schedule_data);

                if (!empty($temp_flight_schedule) && ($import_flight_schedule->status == "Approved")) {
                    $scheduled_departure_time   =   $temp_flight_schedule->departure_date . ' ' . $temp_flight_schedule->departure_time;

                    $scheduled_arrival_time     =   $temp_flight_schedule->arrival_date . ' ' . $temp_flight_schedule->arrival_time;

                    $alreadyExist   =   Flight::where([
                        'airline_id'        =>  $record['airline_id'],
                        'flight_number_id'  =>  $record['flight_number_id'],
                    ])
                        ->whereDate('departure_date', '>=', $departure_date)
                        ->whereDate('arrival_date', '<=', $arrival_date)
                        // ->onlyTrashed()
                        ->first();

                    if (!empty($alreadyExist)) {
                        // $alreadyExist->restore();
                        $alreadyExist->update([
                            'aircraft_type_id'          =>  $temp_flight_schedule->aircraft_type_id,
                            'aircraft_id'               =>  $temp_flight_schedule->aircraft_id,
                            'flight_datetime'                   =>  $temp_flight_schedule->flight_datetime,
                            'departure_airport_id'      =>  $temp_flight_schedule->origin_airport_id,
                            'arrival_airport_id'        =>  $temp_flight_schedule->destination_airport_id,
                            'flight_day'                        =>  $flight_day,
                            'departure_date'            =>  $temp_flight_schedule->departure_date,
                            'arrival_date'              =>  $temp_flight_schedule->arrival_date,
                            'scheduled_departure_time'          =>  $scheduled_departure_time,
                            'scheduled_arrival_time'            =>  $scheduled_arrival_time,
                        ]);
                    } else {
                        Flight::create([
                            'temp_flight_schedule_id'   =>  $temp_flight_schedule->id,
                            'airline_id'                =>  $temp_flight_schedule->airline_id,
                            'flight_number_id'          =>  $temp_flight_schedule->flight_number_id,
                            'flight_info'               =>  !empty($temp_flight_schedule->flightNumber) ? $temp_flight_schedule->flightNumber->flight_info : '',
                            'flight_day'                =>  $flight_day,
                            'aircraft_type_id'          =>  $temp_flight_schedule->aircraft_type_id,
                            'aircraft_id'               =>  $temp_flight_schedule->aircraft_id,
                            'departure_airport_id'      =>  $temp_flight_schedule->origin_airport_id,
                            'arrival_airport_id'        =>  $temp_flight_schedule->destination_airport_id,
                            'flight_datetime'           =>  $temp_flight_schedule->flight_datetime,
                            'departure_date'            =>  $temp_flight_schedule->departure_date,
                            'arrival_date'              =>  $temp_flight_schedule->arrival_date,
                            'scheduled_departure_time'  =>  $scheduled_departure_time,
                            'scheduled_arrival_time'    =>  $scheduled_arrival_time,
                            'status'                    =>  'active',
                            'create_type'               =>  'Upload',
                            'created_by_id'             =>  auth()->user()->id,
                        ]);
                    }
                }
            }

            $current_date = date('Y-m-d', strtotime($current_date . ' +1 day'));
        }

        ImportFlightScheduleDetail::where('id', $record['id'])->update(['total_flights' => $total_flights]);
    }

    public function singleFlight($id)
    {
        $import_flight_schedule     =   ImportFlightSchedule::where('id', $id)->first();
        $data   =   [
            'import_flight_schedule'    =>  $import_flight_schedule,
        ];
        return view('pages.apps.flight-schedule.singleFlight', $data);
    }

    public function sinlgeFlightDetails(Request $request, $id)
    {
        $import_flight_schedule     =   ImportFlightSchedule::where('id', $id)->first();
        // $import_flight_schedule_details = ImportFlightScheduleDetail::where('import_flight_schedule_id', $id)->get();

        if ($request->ajax()) {
            $query = ImportFlightScheduleDetail::with('Origin','Destination','aircraft','AircraftType')->where('import_flight_schedule_id', $id);

            return DataTables::of($query)
                ->addColumn('sel', function ($row) {
                    return '<input type="checkbox" class="select-checkbox" value="' . $row->id . '">';
                })
                ->addIndexColumn()
                ->addColumn('actions', function ($row) {
                    $actions    =   '<div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button class="blueBtn rounded-start w-125px editSchedule" data-id="'.$row->id.'">Edit Schedule</button>

                            <button class="deleteBtn w-125px">Delete Flight</button>
                            <button class="editBtn rounded-end w-125px">Delete Schedule</button>
                        </div>';

                    //                    $actions = '<div class="btn-group btn-group-sx" role="group" aria-label="Basic example">';
                    //                    if (auth()->user()->can('Single Flight Detail Edit')) {
                    //                        $actions .= ' <button class="blueBtn rounded-start w-125px editSchedule" data-id="' . $row->id . '">Edit Schedule</button>';
                    //                    }
                    //                    if (auth()->user()->can('Single Flight Detail Delete Delete')) {
                    //                        $actions .= '<button class="deleteBtn w-125px">Delete Flight</button>';
                    //                    }
                    //                    if (auth()->user()->can('Single Flight Detail Delete')) {
                    //                        $actions .= '<button class="editBtn rounded-end w-125px">Delete Schedule</button>';
                    //                    }
                    //                    $actions .= '</div>';


                    return $actions;
                })
                ->addColumn('flight_number', function ($row) {
                    /*$flight_number    =   "";
                    if (!empty($row->Flight)) {
                        $flight_number  =   $row->Flight->flight_info;
                    } else {
                        $flight_number  =   "-";
                    }*/
                    return $row->flight_info;
                })
                ->addColumn('from_date', function ($row) {
                    $from_date    =   $row->from_date;
                    return $from_date;
                })
                ->addColumn('to_date', function ($row) {
                    $to_date    =   $row->to_date;
                    return $to_date;
                })
                ->addColumn('monday', function ($row) {
                    $schedule_days_arry = explode(',', $row->schedule_days);

                    if (in_array(1, $schedule_days_arry)) {
                        return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox"
                       checked
                       disabled
                       style="border-radius: 3px !important;" />';
                    } else {
                        return ''; // ya return '-' agar dash dikhana hai
                    }
                })

                ->addColumn('tuesday', function ($row) {
                    $schedule_days_arry = explode(',', $row->schedule_days);
                    if (in_array(2, $schedule_days_arry)) {
                        return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox" checked disabled
                       style="border-radius: 3px !important;" />';
                    } else {
                        return '';
                    }
                })

                ->addColumn('wednesday', function ($row) {
                    $schedule_days_arry = explode(',', $row->schedule_days);
                    if (in_array(3, $schedule_days_arry)) {
                        return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox" checked disabled
                       style="border-radius: 3px !important;" />';
                    } else {
                        return '';
                    }
                })

                ->addColumn('thursday', function ($row) {
                    $schedule_days_arry = explode(',', $row->schedule_days);
                    if (in_array(4, $schedule_days_arry)) {
                        return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox" checked disabled
                       style="border-radius: 3px !important;" />';
                    } else {
                        return '';
                    }
                })

                ->addColumn('friday', function ($row) {
                    $schedule_days_arry = explode(',', $row->schedule_days);
                    if (in_array(5, $schedule_days_arry)) {
                        return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox" checked disabled
                       style="border-radius: 3px !important;" />';
                    } else {
                        return '';
                    }
                })

                ->addColumn('saturday', function ($row) {
                    $schedule_days_arry = explode(',', $row->schedule_days);
                    if (in_array(6, $schedule_days_arry)) {
                        return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox" checked disabled
                       style="border-radius: 3px !important;" />';
                    } else {
                        return '';
                    }
                })

                ->addColumn('sunday', function ($row) {
                    $schedule_days_arry = explode(',', $row->schedule_days);
                    if (in_array(7, $schedule_days_arry)) {
                        return '<input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                       type="checkbox" checked disabled
                       style="border-radius: 3px !important;" />';
                    } else {
                        return '';
                    }
                })



                ->addColumn('flight_count', function ($row) {
                    return $row->total_flights ?? 0;
                })
                ->addColumn('origin', function ($row) {
                    return $row->Origin ? $row->Origin->iata_code : '-';
                })
                ->addColumn('departure_time', function ($row) {
                    return $row->departure_time;
                })
                ->addColumn('destination', function ($row) {
                    return $row->Destination ? $row->Destination->iata_code : '-';
                })
                ->addColumn('arrival_time', function ($row) {
                    return $row->arrival_time;
                })
                ->addColumn('aircraft_type', function ($row) {
                    $aircraft_type     =   "-";
                    if (isset($row->AircraftType) && !empty($row->AircraftType)) {
                        $aircraft_type     =   $row->AircraftType->icao;
                        if (empty($aircraft_type)) {
                            $aircraft_type     =   $row->AircraftType->iata_name;
                        }
                    }
                    return $aircraft_type;
                })
                ->addColumn('aircraft', function ($row) {
                    $aircraft     =   "-";
                    if (isset($row->aircraft) && !empty($row->aircraft)) {
                        $aircraft     =   $row->aircraft->icao_code;
                    }
                    return $aircraft;
                })
                ->addColumn('last_updated_user', function($row) {
                    return $row->updated_by; // adjust relation/field
                })
                ->addColumn('last_updated_date', function($row) {
                    return $row->updated_at ? $row->updated_at->format('Y-m-d H:i') : '-';
                })
                ->rawColumns(['sel', 'flight_number', 'from_date', 'to_date', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday', 'flight_count', 'origin', 'departure_time', 'destination', 'arrival_time', 'aircraft_type', 'aircraft', 'actions'])
                ->make(true);
        }

        $data   =   [
            // 'week_days' =>  $week_days,
            'import_flight_schedule'    =>  $import_flight_schedule,
            // 'import_flight_schedule_details'    =>  $import_flight_schedule_details
        ];
        return view('pages.apps.flight-schedule.sinlgeFlightDetails', $data);
    }

    public function storeUploadFlightSchedule(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'template_name'    =>  ['required', 'string'],
            'airline_id'          =>  ['required', 'integer'],
            'from_date' => ['required'],
            'to_date'        =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $key  => $error) {
                return ajax_form_response($error[0], false, $key);
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $result     =   ImportFlightSchedule::create([
                "template_name"     =>  $request->template_name ?? '',
                "airline_id"     =>  $request->airline_id ?? '',
                "from_date"    =>  $request->from_date ?? '',
                'to_date'   =>  $request->to_date,
                'time_zone' =>  'utc',
                'status'    =>  'Pending',
                "created_by_id" =>  Auth::user()->id ?? "",
            ]);

            if (!empty($result)) {
                $data   =   $result;
                $reply  =   1;
                $msg    =   "Record created";
            } else {
                $msg    =   "Record not created!";
            }
        } catch (\Exception $e) {
            DB::rollback();
            info($e->getMessage());
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response($data, true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
    }

    public function createFlightSchedule(Request $request, $id)
    {
        $flight_numbers    =   FlightNumber::select('id', 'flight_number', 'flight_info', 'airline_id', 'departure_airport_id', 'arrival_airport_id')->where('airline_id', $request->airline_id)->get();

        $aircraft_types     =   AircraftType::all();
        $aircrafts          =   Aircraft::all();
        $data   =   [
            'id'    =>  $id,
            'flight_numbers'   =>  $flight_numbers,
            // 'airports'  =>  $airports,
            'aircraft_types' =>  $aircraft_types,
            'aircrafts' =>  $aircrafts,
        ];
        return view('pages.apps.flight-schedule.create_flight_schedule', $data);
    }

    public function saveFlightSchedule(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'from_date'         =>  ['string'],
            'to_date'           =>  ['required'],
            'schedule_days'     =>  ['required'],
            'departure_time'    =>  ['required'],
            'arrival_time'      =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return redirect()->back()->with('error', $error[0])->withInput();
            }
        }
        ini_set('max_execution_time', '30000');
        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $import_flight_schedule_id  =   $request->import_flight_schedule_id;
            $airline_id                 =   $request->airline_id;
            $flight_number_ids          =   $request->flight_number_id;
            $from_date                  =   $request->from_date;
            $to_date                    =   $request->to_date;
            $departure_time             =   $request->departure_time;
            $arrival_time               =   $request->arrival_time;
            $aircraft_type_id           =   $request->aircraft_type_id;
            $aircraft_id                =   $request->aircraft_id;
            $schedule_days              =   $request->schedule_days;

            $new_flight_number          =   $request->new_flight_number;
            $departure_airport          =   $request->departure_airport;
            $arrival_airport            =   $request->arrival_airport;

            $airline    =   Airline::where('id', $airline_id)->first();
            //New Code
            if (isset($flight_number_ids) && count($flight_number_ids) > 0) {
                foreach ($flight_number_ids as $key => $flight_number_id) {

                    $flight_number  =   FlightNumber::where('id', $flight_number_id)->first();

                    //If exist in temp_flight_schedules delete
                    // TempFlightSchedule::where([
                    //     'airline_id'        =>  $airline_id,
                    //     'flight_number_id'  =>  $flight_number_id,
                    // ])
                    // ->whereDate('departure_date', '>=', $from_date)
                    // ->whereDate('arrival_date', '<=', $to_date)
                    // ->delete();
                    //If exist in temp_flight_schedules delete


                    $import_flight_schedule_detail   =   [
                        'import_flight_schedule_id' =>  $import_flight_schedule_id,
                        'airline_id'                =>  $airline_id,
                        'flight_number_id'          =>  $flight_number_id,
                        'from_date'                 =>  $from_date,
                        'to_date'                   =>  $to_date,
                        'schedule_days'             =>  implode(",", $schedule_days),
                        'origin_airport_id'         =>  $flight_number->departure_airport_id,
                        'departure_time'            =>  $departure_time,
                        'destination_airport_id'    =>  $flight_number->arrival_airport_id,
                        'arrival_time'              =>  $arrival_time,
                        'aircraft_type_id'          =>  $aircraft_type_id ?? null,
                        'aircraft_id'               =>  $aircraft_id ?? null,
                    ];
                    $result_import_flight_schedule_detail = ImportFlightScheduleDetail::create($import_flight_schedule_detail);
                    if (!empty($result_import_flight_schedule_detail)) {
                        $this->InsetIntoTempFlightSchedule($result_import_flight_schedule_detail);
                    }
                    $reply = 1;
                }
            } elseif (!empty($new_flight_number)) { //Click on Add new flight
                $new_flight_number  =   trim($new_flight_number);
                $fn     =   preg_replace('/[^0-9]/', '', $new_flight_number);
                $fn     =   trim($fn);
                $flight_number  =   FlightNumber::where(['flight_number' => $fn, 'airline_id' => $airline_id])->first();
                if (empty($flight_number)) {
                    //departure_airport
                    $dep_airport_id     =   "";
                    if (!empty($departure_airport)) {
                        $origin         =   trim($departure_airport);
                        $origin         =   strtoupper($origin);
                        $origin_length  =   strlen($departure_airport);
                        if ($origin_length == 3) {
                            $airport     =   Airport::select('id')->where('iata_code', $origin)->first();
                        } else {
                            $airport     =   Airport::select('id')->where('icao_code', $origin)->first();
                        }

                        if (!empty($airport)) {
                            $dep_airport_id     =   $airport->id;
                        }
                    }
                    //departure_airport

                    //arrival_airport
                    $arr_airport_id     =   "";
                    if (!empty($arrival_airport)) {
                        $destn          =   trim($arrival_airport);
                        $destn          =   strtoupper($destn);
                        $destn_length   =   strlen($arrival_airport);
                        if ($destn_length == 3) {
                            $d_airport     =   Airport::select('id')->where('iata_code', $destn)->first();
                        } else {
                            $d_airport     =   Airport::select('id')->where('icao_code', $destn)->first();
                        }

                        if (!empty($d_airport)) {
                            $arr_airport_id     =   $d_airport->id;
                        }
                    }
                    //arrival_airport

                    $flight_info    =   $fn;
                    if (!empty($airline)) {
                        if (!empty($airline->iata)) {
                            $flight_info    =   $airline->iata . ' ' . $fn;
                        } elseif (!empty($airline->icao)) {
                            $flight_info    =   $airline->icao . ' ' . $fn;
                        }
                    }

                    $flight_number  =   FlightNumber::create([
                        'airline_id'                =>  $airline_id,
                        'flight_number'             =>  $fn,
                        'flight_info'               =>  $flight_info,
                        'departure_airport_id'      =>  $dep_airport_id,
                        'arrival_airport_id'        =>  $arr_airport_id
                    ]);
                }

                $import_flight_schedule_detail   =   [
                    'import_flight_schedule_id' =>  $import_flight_schedule_id,
                    'airline_id'                =>  $airline_id,
                    'flight_number_id'          =>  $flight_number->id,
                    'from_date'                 =>  $from_date,
                    'to_date'                   =>  $to_date,
                    'schedule_days'             =>  implode(",", $schedule_days),
                    'origin_airport_id'         =>  $flight_number->departure_airport_id,
                    'departure_time'            =>  $departure_time,
                    'destination_airport_id'    =>  $flight_number->arrival_airport_id,
                    'arrival_time'              =>  $arrival_time,
                    'aircraft_type_id'          =>  $aircraft_type_id ?? null,
                    'aircraft_id'               =>  $aircraft_id ?? null,
                ];
                $result_import_flight_schedule_detail = ImportFlightScheduleDetail::create($import_flight_schedule_detail);
                if (!empty($result_import_flight_schedule_detail)) {
                    $this->InsetIntoTempFlightSchedule($result_import_flight_schedule_detail);
                }

                $reply  =   1;
            } else {
                $msg    =   "Flight number is required.";
            }
            //New Code
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }

        if ($reply == 1) {
            DB::commit();
            return redirect()->route('occ.sinlgeFlightDetails', $request->import_flight_schedule_id)->with('success', 'Create');
        } else {
            DB::rollback();
            return redirect()->back()->with('error', $msg)->withInput();
        }
    }

    public function sinlgeFlightDetailEdit($id)
    {
        $import_flight_schedule_detail  =   ImportFlightScheduleDetail::where('id', $id)->first();

        $data   =   [
            'import_flight_schedule_detail' =>  $import_flight_schedule_detail,
        ];
        return view('pages.apps.flight-schedule.partials.edit_single_flight', $data);
    }

    public function sinlgeFlightDetailUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'import_flight_schedule_id'         =>  ['required'],
            'import_flight_schedule_detail_id'  =>  ['required'],
            'from_date'                         =>  ['required'],
            'to_date'                           =>  ['required'],
            'schedule_days'                     =>  ['required'],
            'departure_time'                    =>  ['required'],
            'arrival_time'                      =>  ['required'],
        ]);
        // dd($request->all());

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return redirect()->back()->with('error', $error[0])->withInput();
            }
        }

        ini_set('max_execution_time', '30000');
        $user_id = auth()->user()->id??null;
        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $import_flight_schedule_id          =   $request->import_flight_schedule_id;
            $import_flight_schedule_detail_id   =   $request->import_flight_schedule_detail_id;

            $from_date                  =   $request->from_date;
            $to_date                    =   $request->to_date;

            $schedule_days              =   $request->schedule_days;

            $schedule_days = array_filter($schedule_days, function ($day) {
                return $day !== 'select-all';
            });


            $departure_time             =   $request->departure_time;
            $arrival_time               =   $request->arrival_time;

            $aircraft_type_id           =   $request->aircraft_type_id;
            $aircraft_id                =   $request->aircraft_id;

            $total_flights = $this->calculateFlightCount($from_date, $to_date, implode(",", $schedule_days));
            $import_flight_schedule_detail   =   [
                'from_date'                 =>  $from_date,
                'to_date'                   =>  $to_date,
                'schedule_days'             =>  implode(",", $schedule_days),
                'departure_time'            =>  $departure_time,
                'arrival_time'              =>  $arrival_time,
                'total_flights'             =>  $total_flights
            ];

            $result  =   ImportFlightScheduleDetail::where('id', $import_flight_schedule_detail_id)->update($import_flight_schedule_detail);
            if ($result) {
                $reply = 1;
                $ifs =   ImportFlightSchedule::where('id', $import_flight_schedule_id)->first();
                if (!empty($ifs) && $ifs->status == 'Approved') {
                    $flightsToInsert    =   [];
                    $flightsToUpdate    =   [];
                    $sequencesToInsert  =   [];
                    $crawlerHistoryInsert       =   [];


                    $ifsd   =   ImportFlightScheduleDetail::with('FlightNumber','Origin','Destination')->where('id', $import_flight_schedule_detail_id)->first();

                    $departure_airport_id = $ifsd->origin_airport_id ?? null;
                    $arrival_airport_id   = $ifsd->destination_airport_id ?? null;

                    $departureAirportTZ = $ifsd->Origin?->tz_database_time_zone;
                    $arrivalAirportTZ = $ifsd->Destination?->tz_database_time_zone;

                    $periodSchedules = CarbonPeriod::create($ifsd->from_date, $ifsd->to_date);
                    foreach ($periodSchedules as $date) {
                        if (in_array($date->format('N'), $schedule_days)) {
                            $flight_datetime = $date->format('Y-m-d');
                            $flight_day = $date->day;
                            $stdParse = Carbon::parse("$flight_datetime $ifsd->departure_time");
                            $staParse = Carbon::parse("$flight_datetime $ifsd->arrival_time");

                            if($ifs->time_zone == "local"){
                                if (!empty($departureAirportTZ)) {
                                    $flightDateTime = convertTimezone($stdParse, $departureAirportTZ, "UTC");
                                    $stdParse = Carbon::parse("$flightDateTime");
                                    $flight_datetime = Carbon::parse($flightDateTime)->format("Y-m-d");
                                    $flight_day = (int) Carbon::parse($flightDateTime)->format('d');
                                }

                                if (!empty($arrivalAirportTZ)) {
                                    $flightDateTime = convertTimezone($staParse, $arrivalAirportTZ, "UTC");
                                    $staParse = Carbon::parse("$flightDateTime");
                                }
                            }

                            if ($staParse->lessThan($stdParse)) {
                                $staParse->addDay();
                            }

                            $scheduled_departure_time = $stdParse->format("Y-m-d H:i:s");
                            $scheduled_arrival_time   = $staParse->format("Y-m-d H:i:s");

                            $flightExist = Flight::where('flight_info', $ifsd?->FlightNumber?->flight_info)
                                ->where('flight_day', $flight_day)
                                ->whereDate('flight_datetime', $flight_datetime)
                                ->where(function ($q) use ($departure_airport_id) {
                                    $q->whereIn('departure_airport_id', [$departure_airport_id, 0])
                                      ->orWhereNull('departure_airport_id');
                                })
                                ->where(function ($q) use ($arrival_airport_id) {
                                    $q->whereIn('arrival_airport_id', [$arrival_airport_id, 0])
                                      ->orWhereNull('arrival_airport_id');
                                })
                                ->first();
                            if (!$flightExist) {
                                $flightsToInsert[] = [
                                    'airline_id'               =>   $ifsd->airline_id,
                                    'master_id'                =>   $ifsd->flight_number_id,
                                    'flight_info'              =>   $ifsd?->FlightNumber?->flight_info,
                                    'flight_day'               =>   $flight_day,
                                    'aircraft_type_id'         =>   $ifsd->aircraft_type_id,
                                    'aircraft_id'              =>   $ifsd->aircraft_id,
                                    'flight_type_id'           =>   $ifsd->flight_type_id,
                                    'departure_airport_id'     =>   $departure_airport_id,
                                    'arrival_airport_id'       =>   $arrival_airport_id,
                                    'flight_datetime'          =>   $flight_datetime,
                                    'scheduled_departure_time' =>   $scheduled_departure_time,
                                    'scheduled_arrival_time'   =>   $scheduled_arrival_time,
                                    'departure_date'           =>   $stdParse->toDateString(),
                                    'arrival_date'             =>   $staParse->toDateString(),
                                    'std'                      =>   $scheduled_departure_time,
                                    'sta'                      =>   $scheduled_arrival_time,
                                    'created_by_id'            =>   $user_id,
                                    'create_type'              =>   'Upload',
                                    'creation_source'          =>   'Upload Schedule',
                                    'created_by_email'         => 2,
                                    'created_at'               => now(),
                                    'updated_at'               => now(),
                                ];
                            } else {
                                $aircraft_type_id   =   $flightExist->aircraft_type_id;
                                if (!empty($ifsd->aircraft_type_id)) {
                                    $aircraft_type_id   =   $ifsd->aircraft_type_id;
                                }

                                $aircraft_id   =   $flightExist->aircraft_id;
                                if (!empty($ifsd->aircraft_id)) {
                                    $aircraft_id   =   $ifsd->aircraft_id;
                                }

                                $flight_type_id     =   $flightExist->flight_type_id;
                                if (!empty($ifsd->flight_type_id)) {
                                    $flight_type_id     =   $ifsd->flight_type_id;
                                }

                                $flightsToUpdate[] = [
                                    'id'                       => $flightExist->id,
                                    'airline_id'               => $ifsd->airline_id,
                                    'master_id'                => $ifsd->flight_number_id,
                                    'flight_info'              => $ifsd?->FlightNumber?->flight_info,
                                    'flight_day'               => $flight_day,
                                    'aircraft_type_id'         => $aircraft_type_id,
                                    'aircraft_id'              => $aircraft_id,
                                    'flight_type_id'            =>  $flight_type_id,
                                    'departure_airport_id'     => $departure_airport_id,
                                    'arrival_airport_id'       => $arrival_airport_id,
                                    'flight_datetime'          => $flight_datetime,
                                    'scheduled_departure_time' => $scheduled_departure_time,
                                    'scheduled_arrival_time'   => $scheduled_arrival_time,
                                    'departure_date'           => $stdParse->toDateString(),
                                    'arrival_date'             => $staParse->toDateString(),
                                    'std'                      => $scheduled_departure_time,
                                    'sta'                      => $scheduled_arrival_time,
                                    'status'                   => 'Active',
                                    'updated_by_id'            => $user_id,
                                    'create_type'              => 'Upload',
                                    'creation_source'          => 'Upload Schedule',
                                    'created_by_email'         => 3,
                                    'updated_at'               => now(),
                                ];

                                //Crawler History
                                    $history_data   =   [];

                                    if (!empty($departure_airport_id) && $flightExist->departure_airport_id != $departure_airport_id) {
                                        $history_data['old_departure_airport_id'] =   $flightExist->departure_airport_id;
                                        $history_data['departure_airport_id']     =   $departure_airport_id;
                                    }

                                    if (!empty($arrival_airport_id) && $flightExist->arrival_airport_id != $arrival_airport_id) {
                                        $history_data['old_arrival_airport_id'] =   $flightExist->arrival_airport_id;
                                        $history_data['arrival_airport_id']     =   $arrival_airport_id;
                                    }

                                    if ($flightExist->std != $scheduled_departure_time) {
                                        $history_data['old_std'] =   $flightExist->std;
                                        $history_data['std']     =   $scheduled_departure_time;
                                    }

                                    if ($flightExist->sta != $scheduled_arrival_time) {
                                        $history_data['old_sta'] =   $flightExist->sta;
                                        $history_data['sta']     =   $scheduled_arrival_time;
                                    }

                                    if ($flightExist->scheduled_departure_time != $scheduled_departure_time) {
                                        $history_data['old_scheduled_departure_time'] =   $flightExist->scheduled_departure_time;
                                        $history_data['scheduled_departure_time']     =   $scheduled_departure_time;
                                    }

                                    if ($flightExist->scheduled_arrival_time != $scheduled_arrival_time) {
                                        $history_data['old_scheduled_arrival_time'] =   $flightExist->scheduled_arrival_time;
                                        $history_data['scheduled_arrival_time']     =   $scheduled_arrival_time;
                                    }

                                    if (!empty($aircraft_type_id) && $flightExist->aircraft_type_id != $aircraft_type_id) {
                                        $history_data['old_aircraft_type_id'] =   $flightExist->aircraft_type_id;
                                        $history_data['aircraft_type_id']     =   $aircraft_type_id;
                                    }

                                    if (!empty($aircraft_id) && $flightExist->aircraft_id != $aircraft_id) {
                                        $history_data['old_aircraft_id'] =   $flightExist->aircraft_id;
                                        $history_data['aircraft_id']     =   $aircraft_id;
                                    }

                                    if ($flightExist->status != "Active") {
                                        $history_data['old_status'] =   $flightExist->status;
                                        $history_data['status']     =   "Active";
                                    }
                                    if (count($history_data) > 0) {
                                        $history_data['flight_id'] = $flightExist->id;
                                        $history_data['created_at'] = now();
                                        $history_data['updated_at'] = now();
                                        $history_data['function_name'] = "flightScheduleChangeStatus";
                                        $crawlerHistoryInsert[] =   $history_data;
                                    }
                                //Crawler History
                            }
                        } else {
                            $flight_datetime = $date->format('Y-m-d');
                            $flight_day = $date->day;
                            $stdParse = Carbon::parse("$flight_datetime $ifsd->departure_time");
                            $staParse = Carbon::parse("$flight_datetime $ifsd->arrival_time");

                            if($ifs->time_zone == "local"){
                                if (!empty($departureAirportTZ)) {
                                    $flightDateTime = convertTimezone($stdParse, $departureAirportTZ, "UTC");
                                    $stdParse = Carbon::parse("$flightDateTime");
                                    $flight_datetime = Carbon::parse($flightDateTime)->format("Y-m-d");
                                    $flight_day = (int) Carbon::parse($flightDateTime)->format('d');
                                }

                                if (!empty($arrivalAirportTZ)) {
                                    $flightDateTime = convertTimezone($staParse, $arrivalAirportTZ, "UTC");
                                    $staParse = Carbon::parse("$flightDateTime");
                                }
                            }

                            if ($staParse->lessThan($stdParse)) {
                                $staParse->addDay();
                            }

                            $scheduled_departure_time = $stdParse->format("Y-m-d H:i:s");
                            $scheduled_arrival_time   = $staParse->format("Y-m-d H:i:s");

                            $flightExist = Flight::where('flight_info', $ifsd?->FlightNumber?->flight_info)
                                ->where('flight_day', $flight_day)
                                ->whereDate('flight_datetime', $flight_datetime)
                                ->where(function ($q) use ($departure_airport_id) {
                                    $q->whereIn('departure_airport_id', [$departure_airport_id, 0])
                                      ->orWhereNull('departure_airport_id');
                                })
                                ->where(function ($q) use ($arrival_airport_id) {
                                    $q->whereIn('arrival_airport_id', [$arrival_airport_id, 0])
                                      ->orWhereNull('arrival_airport_id');
                                })
                                ->first();
                            if (!empty($flightExist)) {
                                $flightExist->update([
                                    'status'        =>  "Removed",
                                    "removal_reason"=>  "Removed while importing the flight schedule."
                                ]);
                            }
                        }
                    }

                    $createdCount = 0;
                    $updatedCount = 0;

                    // ✅ bulk insert flights
                    if (!empty($flightsToInsert)) {
                        Flight::insert($flightsToInsert);
                        $createdCount = count($flightsToInsert);

                        // nayi flights ke IDs nikalni hongi sequences banane ke liye
                        $newFlights = Flight::whereIn('flight_info', array_column($flightsToInsert, 'flight_info'))
                            ->whereIn('flight_datetime', array_column($flightsToInsert, 'flight_datetime'))
                            ->whereIn('flight_day', array_column($flightsToInsert, 'flight_day'))
                            ->whereIn('create_type', array_column($flightsToInsert, 'create_type'))
                            ->get();

                        foreach ($newFlights as $flightCreate) {
                            $h_airport = in_array($flightCreate->departure_airport_id, $h_airports)
                                ? $flightCreate->departure_airport_id
                                : (in_array($flightCreate->arrival_airport_id, $h_airports) ? $flightCreate->arrival_airport_id : 0);

                            $flightSequence = FlightSequences::where('airline_id', $flightCreate->airline_id)
                                ->where('scheduled_arrival_time', '<', $flightCreate->scheduled_departure_time)
                                ->where(function ($q) use ($h_airport) {
                                    $q->where('departure_airport_id', $h_airport)
                                      ->orWhere('arrival_airport_id', $h_airport);
                                })
                                ->orderByDesc('scheduled_arrival_time')
                                ->first();

                            $sequencesToInsert[] = [
                                'flight_id'                => $flightCreate->id,
                                'airline_id'               => $flightCreate->airline_id,
                                'flight_date'              => $flightCreate->flight_datetime,
                                'flight_day'               => $flightCreate->flight_day,
                                'flight_info'              => $flightCreate->flight_info,
                                'scheduled_departure_time' => $flightCreate->scheduled_departure_time,
                                'scheduled_arrival_time'   => $flightCreate->scheduled_arrival_time,
                                'arrival_airport_id'       => $flightCreate->arrival_airport_id,
                                'departure_airport_id'     => $flightCreate->departure_airport_id,
                                'aircraft_type_id'         => $flightCreate->aircraft_type_id,
                                'aircraft_id'              => $flightCreate->aircraft_id,
                                'row'                      => $flightSequence->row ?? 0,
                                'column'                   => isset($flightSequence) ? $flightSequence->column + 1 : 0,
                                'created_at'               => now(),
                                'updated_at'               => now(),
                            ];
                        }
                    }

                    // ✅ bulk insert/update FlightSequences (duplicate na ho)
                    if (!empty($sequencesToInsert)) {
                        FlightSequences::upsert(
                            $sequencesToInsert,
                            ['flight_id'], // ensure duplicate na bane same flight ke liye
                            [
                                'airline_id', 'flight_date', 'flight_day', 'flight_info',
                                'scheduled_departure_time', 'scheduled_arrival_time',
                                'arrival_airport_id', 'departure_airport_id',
                                'aircraft_type_id', 'aircraft_id', 'row', 'column', 'updated_at'
                            ]
                        );
                    }

                    // ✅ bulk update flights
                    if (!empty($flightsToUpdate)) {
                        Flight::upsert(
                            $flightsToUpdate,
                            ['id'],
                            [
                                'aircraft_type_id', 'aircraft_id', 'departure_airport_id', 'arrival_airport_id',
                                'flight_datetime', 'scheduled_departure_time', 'scheduled_arrival_time',
                                'departure_date', 'arrival_date', 'std', 'sta','status','updated_by_id','created_by_email','updated_at'
                            ]
                        );
                        $updatedCount = count($flightsToUpdate);

                        // ✅ Separate arrays for update and insert
                        $sequencesToUpdate = [];
                        $sequencesToInsert = [];

                        foreach ($flightsToUpdate as $flightSeqToUpdate) {
                            $flightSeq = FlightSequences::where('flight_id', $flightSeqToUpdate['id'])->first();

                            if (!empty($flightSeq)) {
                                // ✅ Existing sequence - prepare for update
                                $sequencesToUpdate[] = [
                                    'id'                       => $flightSeq->id,
                                    'airline_id'               => $flightSeqToUpdate['airline_id'],
                                    'flight_date'              => $flightSeqToUpdate['flight_datetime'],
                                    'flight_day'               => $flightSeqToUpdate['flight_day'],
                                    'flight_info'              => $flightSeqToUpdate['flight_info'],
                                    'scheduled_departure_time' => $flightSeqToUpdate['scheduled_departure_time'],
                                    'scheduled_arrival_time'   => $flightSeqToUpdate['scheduled_arrival_time'],
                                    'arrival_airport_id'       => $flightSeqToUpdate['arrival_airport_id'],
                                    'departure_airport_id'     => $flightSeqToUpdate['departure_airport_id'],
                                    'aircraft_type_id'         => $flightSeqToUpdate['aircraft_type_id'],
                                    'aircraft_id'              => $flightSeqToUpdate['aircraft_id'],
                                    'row'                      => $flightSeq->row, // Existing row preserve
                                    'column'                   => $flightSeq->column, // Existing column preserve
                                    'updated_at'               => now(),
                                ];
                            } else {
                                // ✅ New sequence - prepare for insert
                                $h_airport = in_array($flightSeqToUpdate['departure_airport_id'], $h_airports)
                                    ? $flightSeqToUpdate['departure_airport_id']
                                    : (in_array($flightSeqToUpdate['arrival_airport_id'], $h_airports) ? $flightSeqToUpdate['arrival_airport_id'] : 0);

                                $flightSequence = FlightSequences::where('airline_id', $flightSeqToUpdate['airline_id'])
                                    ->where('scheduled_arrival_time', '<', $flightSeqToUpdate['scheduled_departure_time'])
                                    ->where(function ($q) use ($h_airport) {
                                        $q->where('departure_airport_id', $h_airport)
                                          ->orWhere('arrival_airport_id', $h_airport);
                                    })
                                    ->orderByDesc('scheduled_arrival_time')
                                    ->first();

                                $sequencesToInsert[] = [
                                    'flight_id'                => $flightSeqToUpdate['id'],
                                    'airline_id'               => $flightSeqToUpdate['airline_id'],
                                    'flight_date'              => $flightSeqToUpdate['flight_datetime'],
                                    'flight_day'               => $flightSeqToUpdate['flight_day'],
                                    'flight_info'              => $flightSeqToUpdate['flight_info'],
                                    'scheduled_departure_time' => $flightSeqToUpdate['scheduled_departure_time'],
                                    'scheduled_arrival_time'   => $flightSeqToUpdate['scheduled_arrival_time'],
                                    'arrival_airport_id'       => $flightSeqToUpdate['arrival_airport_id'],
                                    'departure_airport_id'     => $flightSeqToUpdate['departure_airport_id'],
                                    'aircraft_type_id'         => $flightSeqToUpdate['aircraft_type_id'],
                                    'aircraft_id'              => $flightSeqToUpdate['aircraft_id'],
                                    'row'                      => $flightSequence->row ?? 0,
                                    'column'                   => isset($flightSequence) ? $flightSequence->column + 1 : 0,
                                    'created_at'               => now(),
                                    'updated_at'               => now(),
                                ];
                            }
                        }

                        // ✅ Bulk insert new sequences
                        if (!empty($sequencesToInsert)) {
                            FlightSequences::insert($sequencesToInsert);
                        }

                        // ✅ Alternative: More efficient bulk update using upsert with IDs
                        if (!empty($sequencesToUpdate)) {
                            FlightSequences::upsert(
                                $sequencesToUpdate,
                                ['id'], // Use ID for existing records
                                [
                                    'airline_id', 'flight_date', 'flight_day', 'flight_info',
                                    'scheduled_departure_time', 'scheduled_arrival_time',
                                    'arrival_airport_id', 'departure_airport_id',
                                    'aircraft_type_id', 'aircraft_id', 'updated_at'
                                    // Note: row and column excluded to preserve existing values
                                ]
                            );
                        }

                    }
                }

            }


        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }

        if ($reply == 1) {
            DB::commit();
            return redirect()->route('occ.sinlgeFlightDetails', $import_flight_schedule_id)->with('success', 'Flight update');
        } else {
            DB::rollback();
            return redirect()->back()->with('error', $msg)->withInput();
        }
    }

    // Delete Scheduled  Flight

    public function deleteSchedule($id)
    {

        try {
            $schedule = ImportFlightScheduleDetail::findOrFail($id);
            $schedule->deleted_at = now();
            $schedule->save();

            Flasher::addSuccess('Schedule deleted');

            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);

        } catch (\Exception $e) {
            Flasher::addError('Failed to delete Schedule');
            $response = [
                'flasher' => Flasher::render(),
                'success' => false,
            ];
            return response()->json($response);
        }
    }

    // Schdule Bulk  Delete

    public function bulkScheduleDelete(Request $request)
    {
        $ids = $request->input('ids', []);


        if (!empty($ids)) {
            try {
                ImportFlightScheduleDetail::whereIn('id', $ids)->update(['deleted_at' => now()]);

                Flasher::addSuccess('Selected schedules deleted');

                $response = [
                    'flasher' => Flasher::render(),
                    'success' => true,
                ];
                return response()->json($response);

            } catch (\Exception $e) {
                Flasher::addError('Failed to delete selected schedules');
                $response = [
                    'flasher' => Flasher::render(),
                    'success' => false,
                ];
                return response()->json($response);
            }
        }

        Flasher::addError('No schedules selected for deletion');
        $response = [
            'flasher' => Flasher::render(),
            'success' => false,
        ];
        return response()->json($response);
    }



    /*public function sinlgeFlightDetailUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'import_flight_schedule_id'         =>  ['required'],
            'import_flight_schedule_detail_id'  =>  ['required'],
            'from_date'                         =>  ['required'],
            'to_date'                           =>  ['required'],
            'schedule_days'                     =>  ['required'],
            'departure_time'                    =>  ['required'],
            'arrival_time'                      =>  ['required'],
        ]);
        dd($request->all());

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return redirect()->back()->with('error', $error[0])->withInput();
            }
        }

        ini_set('max_execution_time', '30000');
        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $import_flight_schedule_id          =   $request->import_flight_schedule_id;
            $import_flight_schedule_detail_id   =   $request->import_flight_schedule_detail_id;

            $from_date                  =   $request->from_date;
            $to_date                    =   $request->to_date;

            $schedule_days              =   $request->schedule_days;

            $departure_time             =   $request->departure_time;
            $arrival_time               =   $request->arrival_time;

            $aircraft_type_id           =   $request->aircraft_type_id;
            $aircraft_id                =   $request->aircraft_id;

            $import_flight_schedule_detail   =   [
                'from_date'                 =>  $from_date,
                'to_date'                   =>  $to_date,
                'schedule_days'             =>  implode(",", $schedule_days),
                'departure_time'            =>  $departure_time,
                'arrival_time'              =>  $arrival_time,
                // 'aircraft_type_id'          =>  $aircraft_type_id??null,
                // 'aircraft_id'               =>  $aircraft_id??null,
            ];

            $result  =   ImportFlightScheduleDetail::where('id', $import_flight_schedule_detail_id)->update($import_flight_schedule_detail);

            if ($result) {
                //If exist in temp_flight_schedules delete
                // TempFlightSchedule::where('import_flight_schedule_detail_id' , $import_flight_schedule_detail_id)
                // ->delete();
                //If exist in temp_flight_schedules delete
                $import_flight_schedule =   ImportFlightSchedule::where('id', $import_flight_schedule_id)->first();
                $ifsd   =   ImportFlightScheduleDetail::where('id', $import_flight_schedule_detail_id)->first();

                $current_date = $from_date;
                $total_flights  =   0;
                while ($current_date <= $to_date) {

                    $date = Carbon::parse($current_date);
                    $flight_day    =   $date->day;

                    $fullDayName = $date->format('l');
                    $day_of_week  =   stringToDays($fullDayName);

                    if (in_array($day_of_week, $schedule_days)) {
                        $total_flights += 1;
                        $flight_datetime        =   $current_date . ' ' . $departure_time;

                        $departure_date_time    =   $current_date . ' ' . $departure_time;
                        $arrival_date_time      =   $current_date . ' ' . $arrival_time;

                        $departure_date     =   $current_date;
                        $departure_time     =   $departure_time;

                        $arrival_date       =   $current_date;
                        $arrival_time       =   $arrival_time;

                        if ($arrival_date_time < $departure_date_time) {
                            $arrival_date   =   date('Y-m-d', strtotime($current_date . ' +1 day'));
                        }

                        $temp_flight_schedule = TempFlightSchedule::where('import_flight_schedule_detail_id', $import_flight_schedule_detail_id)
                            ->whereDate('departure_date', '>=', $departure_date)
                            ->whereDate('arrival_date', '<=', $arrival_date)
                            // ->onlyTrashed()
                            ->first();
                        if (!empty($temp_flight_schedule)) {
                            // $temp_flight_schedule->restore();
                            $temp_flight_schedule->update([
                                'aircraft_id'               =>  $aircraft_id,
                                'aircraft_type_id'          =>  $aircraft_type_id,
                                'flight_datetime'           =>  $flight_datetime,
                                'departure_date'            =>  $departure_date,
                                'departure_time'            =>  $departure_time,
                                'arrival_date'              =>  $arrival_date,
                                'arrival_time'              =>  $arrival_time,
                                'updated_by_id'             =>  auth()->user()->id,
                            ]);
                        } else {
                            $temp_flight_schedule = TempFlightSchedule::create([
                                'import_flight_schedule_detail_id'  =>  $ifsd->id,
                                'airline_id'                        =>  $ifsd->airline_id,
                                'flight_number_id'                  =>  $ifsd->flight_number_id,
                                'aircraft_id'               =>  $aircraft_id,
                                'aircraft_type_id'          =>  $aircraft_type_id,
                                'flight_datetime'           =>  $flight_datetime,
                                'origin_airport_id'         =>  $ifsd->origin_airport_id,
                                'destination_airport_id'    =>  $ifsd->destination_airport_id,
                                'departure_date'            =>  $departure_date,
                                'departure_time'            =>  $departure_time,
                                'arrival_date'              =>  $arrival_date,
                                'arrival_time'              =>  $arrival_time,
                                'updated_by_id'             =>  auth()->user()->id,
                            ]);
                        }

                        if (!empty($temp_flight_schedule) && ($import_flight_schedule->status == "Approved")) {
                            $temp_flight_schedule   =   TempFlightSchedule::where('id', $temp_flight_schedule->id)->first();

                            $alreadyExist   =   Flight::where([
                                'airline_id'        =>  $temp_flight_schedule->airline_id,
                                'flight_number_id'  =>  $temp_flight_schedule->flight_number_id,
                            ])
                                ->whereDate('departure_date', '>=', $departure_date)
                                ->whereDate('arrival_date', '<=', $arrival_date)
                                // ->onlyTrashed()
                                ->first();

                            if (!empty($alreadyExist)) {
                                // $alreadyExist->restore();
                                $alreadyExist->update([
                                    'aircraft_id'               =>  $temp_flight_schedule->aircraft_id,
                                    'aircraft_type_id'          =>  $temp_flight_schedule->aircraft_type_id,
                                    'flight_day'                =>  $flight_day,
                                    'flight_datetime'           =>  $temp_flight_schedule->flight_datetime,
                                    'departure_date'            =>  $temp_flight_schedule->departure_date,
                                    'arrival_date'              =>  $temp_flight_schedule->arrival_date,
                                    'scheduled_departure_time'  =>  $departure_date_time,
                                    'scheduled_arrival_time'    =>  $arrival_date_time,
                                ]);
                            } else {
                                Flight::create([
                                    'temp_flight_schedule_id'   =>  $temp_flight_schedule->id,
                                    'airline_id'                =>  $temp_flight_schedule->airline_id,
                                    'flight_number_id'          =>  $temp_flight_schedule->flight_number_id,
                                    'flight_info'               =>  !empty($temp_flight_schedule->flightNumber) ? $temp_flight_schedule->flightNumber->flight_info : '',
                                    'flight_day'                =>  $flight_day,
                                    'aircraft_type_id'          =>  $temp_flight_schedule->aircraft_type_id,
                                    'aircraft_id'               =>  $temp_flight_schedule->aircraft_id,
                                    'departure_airport_id'      =>  $temp_flight_schedule->origin_airport_id,
                                    'arrival_airport_id'        =>  $temp_flight_schedule->destination_airport_id,
                                    'flight_datetime'           =>  $temp_flight_schedule->flight_datetime,
                                    'departure_date'            =>  $temp_flight_schedule->departure_date,
                                    'arrival_date'              =>  $temp_flight_schedule->arrival_date,
                                    'scheduled_departure_time'  =>  $departure_date_time,
                                    'scheduled_arrival_time'    =>  $arrival_date_time,
                                    'status'                    =>  'active',
                                    'create_type'               =>  'Upload',
                                    'created_by_id'             =>  auth()->user()->id,
                                ]);
                            }
                        }
                    }

                    $current_date = date('Y-m-d', strtotime($current_date . ' +1 day'));
                    // $end_date = date('Y-m-d', strtotime($end_date . ' +1 day'));
                }
                $ifsd->update(['total_flights'  =>  $total_flights]);
                $reply = 1;
            } else {
                $msg    =   "Flight not update";
            }
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }

        if ($reply == 1) {
            DB::commit();
            return redirect()->route('occ.sinlgeFlightDetails', $import_flight_schedule_id)->with('success', 'Flight update');
        } else {
            DB::rollback();
            return redirect()->back()->with('error', $msg)->withInput();
        }
    }*/
}
