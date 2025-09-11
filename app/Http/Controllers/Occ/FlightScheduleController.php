<?php

namespace App\Http\Controllers\Occ;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightNumber;
use App\Models\Admin\Airport;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Aircraft;
// use App\Models\Admin\FlightSchedule;
use App\Models\ImportFlightSchedule;
use App\Models\ImportFlightScheduleDetail;
use App\Models\TempFlightSchedule;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\FlightScheduleImport;
use App\Services\EmployeePermissionService;
use File, Validator, DB, Auth;
// use PhpOffice\PhpSpreadsheet\Shared\Date;
use DateTimeZone;
use \PhpOffice\PhpSpreadsheet\Shared\Date as SharedDate;
use Carbon\Carbon;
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
                                <a href="' . route('occ.singleFlight', ['id' => $row->id]) . '" target="_blank"><img src="' . $image_path . '" alt="' . $airlineName . '" style="max-width: 80px; max-height: 35px;"/></a>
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
                        // $user = $row->CreatedBy->name??'-';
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

//    public function flightScheduleChangeStatus(Request $request)
//    {
//        $msg    =   "";
//        $reply  =   0;
//        $data   =   [];
//        DB::beginTransaction();
//        try {
//            $flight_datetime_array = [];
//            $import_flight_schedule_details = ImportFlightScheduleDetail::where('import_flight_schedule_id', $request->id)->get();
//            if (isset($import_flight_schedule_details) && count($import_flight_schedule_details) > 0) {
//                foreach ($import_flight_schedule_details as $key => $import_flight_schedule_detail) {
//
//                    $temp_flight_schedules = TempFlightSchedule::where('import_flight_schedule_detail_id', $import_flight_schedule_detail->id)->get();
//
//                    if (isset($temp_flight_schedules) && count($temp_flight_schedules) > 0) {
//                        foreach ($temp_flight_schedules as $key => $temp_flight_schedule) {
//
//                            $flightExist    =   Flight::where([
//                                'airline_id'        =>  $temp_flight_schedule->airline_id,
//                                'master_id'         =>  $temp_flight_schedule->flight_number_id,
//                            ])
//                                ->whereDate('scheduled_departure_time', '>=', $temp_flight_schedule->departure_date)
//                                ->whereDate('scheduled_arrival_time', '<=', $temp_flight_schedule->arrival_date)
//                                ->first();
//
//                            $scheduled_departure_time   =   $temp_flight_schedule->departure_date . ' ' . $temp_flight_schedule->departure_time;
//
//                            $scheduled_arrival_time     =   $temp_flight_schedule->arrival_date . ' ' . $temp_flight_schedule->arrival_time;
//
//                            $date = Carbon::parse($temp_flight_schedule->departure_date);
//                            $flight_day    =   $date->day;
//
//                            if (!empty($flightExist)) {
//                                $flightExist->update([
//                                    'temp_flight_schedule_id'   =>  $temp_flight_schedule->id,
//                                    'aircraft_type_id'          =>  $temp_flight_schedule->aircraft_type_id,
//                                    'aircraft_id'               =>  $temp_flight_schedule->aircraft_id,
//                                    'flight_day'                =>  $flight_day,
//                                    'flight_datetime'           =>  $temp_flight_schedule->flight_datetime,
//                                    'departure_date'            =>  $temp_flight_schedule->departure_date,
//                                    'arrival_date'              =>  $temp_flight_schedule->arrival_date,
//                                    'scheduled_departure_time'  =>  $scheduled_departure_time,
//                                    'scheduled_arrival_time'    =>  $scheduled_arrival_time,
//                                    'updated_by_id'             =>  auth()->user()->id,
//                                ]);
//                            } else {
//                                $fs_data = [
//                                    'temp_flight_schedule_id'   =>  $temp_flight_schedule->id,
//                                    'master_id'          =>  $temp_flight_schedule->flight_number_id,
//                                    'flight_info'               =>  !empty($temp_flight_schedule->flightNumber) ? $temp_flight_schedule->flightNumber->flight_info : '',
//                                    'aircraft_type_id'          =>  $temp_flight_schedule->aircraft_type_id,
//                                    'aircraft_id'               =>  $temp_flight_schedule->aircraft_id,
//                                    'airline_id'                =>  $temp_flight_schedule->airline_id,
//                                    'departure_airport_id'      =>  $temp_flight_schedule->origin_airport_id,
//                                    'arrival_airport_id'        =>  $temp_flight_schedule->destination_airport_id,
//                                    'flight_day'                =>  $flight_day,
//                                    'flight_datetime'           =>  $temp_flight_schedule->flight_datetime,
//                                    'departure_date'            =>  $temp_flight_schedule->departure_date,
//                                    'std'                       =>  $scheduled_departure_time,
//                                    'sta'                       =>  $scheduled_arrival_time,
//                                    'scrapper_failed'           =>  4,
//                                    'arrival_date'              =>  $temp_flight_schedule->arrival_date,
//                                    'scheduled_departure_time'  =>  $scheduled_departure_time,
//                                    'scheduled_arrival_time'    =>  $scheduled_arrival_time,
//                                    'status'                    =>  'active',
//                                    'create_type'               =>  'Upload',
//                                    'created_by_id'             =>  auth()->user()->id,
//                                ];
//                                Flight::create($fs_data);
//                            }
//                            $flight_date = Carbon::parse($temp_flight_schedule->flight_datetime)->format('Y-m-d');
//                            if (!in_array($flight_date, $flight_datetime_array)) {
//                                $flight_datetime_array[] = $flight_date;
//                            }
//                        }
//                    }
//                }
//                if (isset($flight_datetime_array) && count($flight_datetime_array) > 0) {
//                    foreach ($flight_datetime_array as $key => $flight_datetime) {
//                        flightSequenceByFlightNumber($flight_datetime);
//                    }
//                }
//                ImportFlightSchedule::where('id', $request->id)->update(['status' => 'Approved']);
//
//                $reply  =   1;
//                $msg    =   "Status change";
//            } else {
//                $msg    =   "No flight found.";
//            }
//        } catch (\Exception $e) {
//            DB::rollback();
//            return ajax_form_response($e->getMessage(), false, 'error_exception');
//        }
//
//        if ($reply == 1) {
//            DB::commit();
//            return ajax_form_response($data, true, $msg);
//        } else {
//            DB::rollback();
//            return ajax_form_response($msg, false, 'error_exception');
//        }
//    }

//    public function flightScheduleChangeStatus(Request $request)
//    {
//        $msg    = "";
//        $reply  = 0;
//        $data   = [];
//
//
//        DB::beginTransaction();
//        try {
//
//            $importDetails = ImportFlightScheduleDetail::with([
//                'tempFlightSchedules.flightNumber'
//            ])->where('import_flight_schedule_id', $request->id)->get();
//
//
//
//            if ($importDetails->isNotEmpty()) {
//                foreach ($importDetails as $detail) {
//
//                    foreach ($detail->tempFlightSchedules as $temp) {
//                        $scheduled_departure_time = "{$temp->departure_date} {$temp->departure_time}";
//                        $scheduled_arrival_time   = "{$temp->arrival_date} {$temp->arrival_time}";
//                        $flight_day               = Carbon::parse($temp->departure_date)->day;
//
//
//
//                        $flightExist = Flight::where('airline_id', $temp->airline_id)
//                            ->where('master_id', $temp->flight_number_id)
//                            ->whereDate('scheduled_departure_time', '>=', $temp->departure_date)
//                            ->whereDate('scheduled_arrival_time', '<=', $temp->arrival_date)
//                            ->first();
//
//                        if ($flightExist) {
//                            $flightExist->update([
//                                'temp_flight_schedule_id'   => $temp->id,
//                                'aircraft_type_id'          => $temp->aircraft_type_id,
//                                'aircraft_id'               => $temp->aircraft_id,
//                                'flight_day'                => $flight_day,
//                                'flight_datetime'           => $temp->flight_datetime,
//                                'departure_date'            => $temp->departure_date,
//                                'arrival_date'              => $temp->arrival_date,
//                                'scheduled_departure_time'  => $scheduled_departure_time,
//                                'scheduled_arrival_time'    => $scheduled_arrival_time,
//                                'updated_by_id'             => auth()->id(),
//                            ]);
//                        } else {
//                            Flight::create([
//                                'temp_flight_schedule_id'   => $temp->id,
//                                'master_id'                 => $temp->flight_number_id,
//                                'flight_info'               => optional($temp->flightNumber)->flight_info ?? '',
//                                'aircraft_type_id'          => $temp->aircraft_type_id,
//                                'aircraft_id'               => $temp->aircraft_id,
//                                'airline_id'                => $temp->airline_id,
//                                'departure_airport_id'      => $temp->origin_airport_id,
//                                'arrival_airport_id'        => $temp->destination_airport_id,
//                                'flight_day'                => $flight_day,
//                                'flight_datetime'           => $temp->flight_datetime,
//                                'departure_date'            => $temp->departure_date,
//                                'arrival_date'              => $temp->arrival_date,
//                                'std'                       => $scheduled_departure_time,
//                                'sta'                       => $scheduled_arrival_time,
//                                'scrapper_failed'           => 4,
//                                'scheduled_departure_time'  => $scheduled_departure_time,
//                                'scheduled_arrival_time'    => $scheduled_arrival_time,
//                                'status'                    => 'active',
//                                'create_type'               => 'Upload',
//                                'created_by_id'             => auth()->id(),
//                            ]);
//                        }
//
//
//                    }
//                }
//
//
//                ImportFlightSchedule::where('id', $request->id)->update(['status' => 'Approved']);
//
//                $reply = 1;
//                $msg   = "Status change";
//            } else {
//                $msg = "No flight found.";
//            }
//        } catch (\Exception $e) {
//            DB::rollBack();
//            return ajax_form_response($e->getMessage(), false, 'error_exception');
//        }
//
//        if ($reply === 1) {
//            DB::commit();
//            return ajax_form_response($data, true, $msg);
//        } else {
//            DB::rollBack();
//            return ajax_form_response($msg, false, 'error_exception');
//        }
//    }

    public function flightScheduleChangeStatus(Request $request)
    {
        $msg    = "";
        $reply  = 0;
        $data   = [];

        // Flight dates array safe
        $flight_datetime_array = [];

        DB::beginTransaction();
        try {
            // Eager load temp schedules and flight numbers
            $importDetails = ImportFlightScheduleDetail::with([
                'tempFlightSchedules.flightNumber'
            ])->where('import_flight_schedule_id', $request->id)->get();

            if ($importDetails->isNotEmpty()) {

                foreach ($importDetails as $detail) {
                    foreach ($detail->tempFlightSchedules as $temp) {

                        $scheduled_departure_time = "{$temp->departure_date} {$temp->departure_time}";
                        $scheduled_arrival_time   = "{$temp->arrival_date} {$temp->arrival_time}";
                        $flight_day               = Carbon::parse($temp->departure_date)->day;

                        // Check existing flight
                        $flightExist = Flight::where('airline_id', $temp->airline_id)
                            ->where('master_id', $temp->flight_number_id)
                            ->whereDate('scheduled_departure_time', '>=', $temp->departure_date)
                            ->whereDate('scheduled_arrival_time', '<=', $temp->arrival_date)
                            ->first();

                        if ($flightExist) {
                            $flightExist->update([
                                'temp_flight_schedule_id'   => $temp->id,
                                'aircraft_type_id'          => $temp->aircraft_type_id,
                                'aircraft_id'               => $temp->aircraft_id,
                                'flight_day'                => $flight_day,
                                'flight_datetime'           => $temp->flight_datetime,
                                'departure_date'            => $temp->departure_date,
                                'arrival_date'              => $temp->arrival_date,
                                'scheduled_departure_time'  => $scheduled_departure_time,
                                'scheduled_arrival_time'    => $scheduled_arrival_time,
                                'updated_by_id'             => auth()->id(),
                            ]);
                        } else {
                            Flight::create([
                                'temp_flight_schedule_id'   => $temp->id,
                                'master_id'                 => $temp->flight_number_id,
                                'flight_info'               => optional($temp->flightNumber)->flight_info ?? '',
                                'aircraft_type_id'          => $temp->aircraft_type_id,
                                'aircraft_id'               => $temp->aircraft_id,
                                'airline_id'                => $temp->airline_id,
                                'departure_airport_id'      => $temp->origin_airport_id,
                                'arrival_airport_id'        => $temp->destination_airport_id,
                                'flight_day'                => $flight_day,
                                'flight_datetime'           => $temp->flight_datetime,
                                'departure_date'            => $temp->departure_date,
                                'arrival_date'              => $temp->arrival_date,
                                'std'                       => $scheduled_departure_time,
                                'sta'                       => $scheduled_arrival_time,
                                'scrapper_failed'           => 4,
                                'scheduled_departure_time'  => $scheduled_departure_time,
                                'scheduled_arrival_time'    => $scheduled_arrival_time,
                                'status'                    => 'active',
                                'create_type'               => 'Upload',
                                'created_by_id'             => auth()->id(),
                            ]);
                        }

                        // ✅ Safe flight date collection
                        $flight_date = Carbon::parse($temp->flight_datetime)->format('Y-m-d');
                        $flight_datetime_array[$flight_date] = true;


                    }
                }

                // Run sequence for unique dates
                foreach (array_keys($flight_datetime_array) as $flight_date) {
                    flightSequenceByFlightNumber($flight_date);
                }

                ImportFlightSchedule::where('id', $request->id)->update(['status' => 'Approved']);

                $reply = 1;
                $msg   = "Status change";
            } else {
                $msg = "No flight found.";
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
            // 'airline_id'        =>  ['required', 'integer'],
            'template_name'     =>  ['required', 'string'],
            'time_zone'         =>  ['required'],
            // 'from_date'         =>  ['required'],
            // 'to_date'           =>  ['required'],
            'file_type'         =>  ['required'],
            'file'              =>  ['required'],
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
            $records    =   Excel::toArray(new FlightScheduleImport(), $request->file);
            $rows       =   $records[0];
            if (isset($rows)) {
                $airline_code           =   "";
                $import_flight_schedule =   "";

                foreach ($rows as $key => $row) {
                    if (!empty($row['flt_no'])) {
                        $flt_no     =   trim($row['flt_no']);

                        //Airline
                        $airline_iata   =   "";
                        $airline_icao   =   "";

                        $clean_flt_no   =   str_replace(array('-', ' '), '', $flt_no);
                        $first_three_characters = substr($clean_flt_no, 0, 3);
                        $first_three_characters     =   trim($first_three_characters);

                        $n_airline_code   =   "";
                        if (preg_match('/\d/', $first_three_characters) || strlen($first_three_characters) == 2) {
                            $airline_iata   =   substr($first_three_characters, 0, 2);
                            $n_airline_code =   $airline_iata;
                        } else {
                            $airline_icao   =   $first_three_characters;
                            $n_airline_code =   $airline_icao;
                        }

                        $flt_no     =   ltrim($flt_no, $n_airline_code);
                        if ($airline_code   !=   $n_airline_code) {

                            $airline = Airline::where('iata', $n_airline_code)->orWhere('icao',$n_airline_code)->first();
                            if (empty($airline)) {
                                $airline = Airline::create([
                                    'iata' => $airline_iata,
                                    'icao' => $airline_icao
                                ]);
                            }

                            if (empty($airline)) {
                                DB::rollback();
                                return redirect()->back()->with('error', "Airline is required")->withInput();
                            }
                            $airline_code     =   $n_airline_code;

                            if (!empty($import_flight_schedule)) {
                                $dates = DB::table('import_flight_schedule_details')
                                    ->select(DB::raw('MAX(from_date) as highestFromDate'), DB::raw('MIN(from_date) as lowestFromDate'))
                                    ->where('import_flight_schedule_id', $import_flight_schedule->id)
                                    ->first();

                                ImportFlightSchedule::where('id', $import_flight_schedule->id)->update([
                                    'from_date' =>  $dates->lowestFromDate,
                                    'to_date'   =>  $dates->highestFromDate,
                                ]);
                            }

                            $import_flight_schedule   =   ImportFlightSchedule::create([
                                'airline_id'    =>  $airline->id,
                                'template_name' =>  $request->template_name,
                                'time_zone'     =>  $request->time_zone,
                                'created_by_id' =>  auth()->user()->id,
                                'ip_address'    =>  $request->ip(),
                            ]);
                        }
                        //Airline

                        //Origin
                            $origin_airport     =   "";
                            if (!empty($row['origin'])) {
                                $origin         =   trim($row['origin']);
                                $origin_airport     =   Airport::select('id')->where('iata_code', $origin)->orWhere('icao_code', $origin)->first();
                            } else {
                                DB::rollback();
                                return redirect()->back()->with('error', "Origin Airport is required.")->withInput();
                            }
                        //Origin

                        //Destination
                            $destination_airport    =   "";
                            if (!empty($row['destn'])) {
                                $destn         =   trim($row['destn']);
                                $destination_airport     =   Airport::select('id')->where('iata_code', $destn)->orWhere('icao_code', $destn)->first();
                            } else {
                                DB::rollback();
                                return redirect()->back()->with('error', "Destination Airport is required.")->withInput();
                            }
                        //Destination

                        //Check flight number
                            $parts = preg_split("/[\s-]+/", $flt_no, 2);
                            if (count($parts) > 1) {
                                $fn     =   trim($parts[1]);
                            } else {
                                $fn     =   $flt_no;
                            }

                            $flight_info    =   $fn;
                            $flight_info    =   $n_airline_code . ' ' . $fn;

                            $flight_number  =   FlightNumber::where([
                                'flight_info'               =>  $flight_info,
                                'airline_id'                =>  $airline->id,
                                'departure_airport_id'      =>  $origin_airport->id,
                                'arrival_airport_id'        =>  $destination_airport->id,
                            ])->first();

                            if (empty($flight_number)) {
                                $flight_number     =   FlightNumber::create([
                                    'flight_number'         =>  $fn,
                                    'flight_info'           =>  $flight_info,
                                    'airline_id'            =>  $airline->id,
                                    'departure_airport_id'  =>  $origin_airport->id,
                                    'arrival_airport_id'    =>  $destination_airport->id,
                                ]);
                            }
                        //Check flight number

                        if (!empty($import_flight_schedule)) {
                            //For Dates
                                $from_date  =   trim($row['eff_date']);
                                $to_date    =   isset($row['end_date']) ? trim($row['end_date']) : '';

                                $from_date  =   dateFormatting($from_date);
                                if (!empty($to_date)) {
                                    $to_date    =   dateFormatting($to_date);
                                } else {
                                    $to_date    =   $from_date;
                                }
                            //For Dates

                            //For Days
                                $days           =   isset($row['days']) ? trim($row['days']) : '';
                                $schedule_days  =   "";
                                if (empty($days)) {
                                    $date = Carbon::parse($from_date);
                                    $fullDayName = $date->format('l');
                                    $schedule_days  =   stringToDays($fullDayName);
                                } else {
                                    $schedule_days  =   (string) $days;
                                    $schedule_days  =   preg_replace('/[^0-9]/', '', $schedule_days);
                                    $schedule_days  =   str_split($schedule_days);
                                    $schedule_days  =   implode(",", $schedule_days);
                                }
                            //For Days

                            //Times
                                $dep_time   =   trim($row['dep_time']);
                                $arr_time   =   trim($row['arr_time']);

                                if (preg_match('/^\d*\.?\d+$/', $dep_time)) {
                                    $dep_time   =   SharedDate::excelToDateTimeObject($dep_time)->format('H:i');
                                }
                                if (preg_match('/^\d*\.?\d+$/', $arr_time)) {
                                    $arr_time   =   SharedDate::excelToDateTimeObject($arr_time)->format('H:i');
                                }
                            //Times

                            //For aircraft
                                $aircraft_type_id   =   null;
                                $aircraft_id        =   null;
                                $ac_type    =   trim($row['ac_type']);
                                $aircraft_reg     =   trim($row['ac_reg']);

                                if (!empty($ac_type)) {
                                    $aircraft_type = AircraftType::where('airline_id', $airline->id)
                                        ->where(function ($q) use ($ac_type) {
                                            $q->where('icao', $ac_type)
                                                ->orWhere('iata_name', $ac_type);
                                        })
                                        ->first();
                                    if ($aircraft_type) {
                                        $aircraft_id    =   $aircraft_type->id;
                                    } else {
                                        $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($ac_type) {
                                                $q->where('icao', $ac_type)
                                                    ->orWhere('iata', $ac_type);
                                            })->first();
                                        if (!empty($mat)) {
                                            $aircraft_type = AircraftType::create([
                                                'airline_id' => $airline->id,
                                                'aircraft_type_master_id' => $mat->id,
                                                'name' => $mat->name,
                                                'icao' => $mat->icao,
                                                'iata_name' => $mat->iata,
                                                'creation_source' => 'submitUploadFlightSchedule',
                                            ]);
                                            if (!empty($aircraft_type)) {
                                                $aircraft_id    =   $aircraft_type->id;
                                            }
                                        } else {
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

                                            if (!empty($mat)) {
                                                $aircraft_type = AircraftType::create([
                                                    'airline_id' => $airline->id,
                                                    'aircraft_type_master_id' => $mat->id,
                                                    'icao' => $mat->icao,
                                                    'iata' => $mat->iata,
                                                    'creation_source' => 'submitUploadFlightSchedule',
                                                ]);
                                                if (!empty($aircraft_type)) {
                                                    $aircraft_id    =   $aircraft_type->id;
                                                }
                                            }
                                        }
                                    }
                                }

                                if (!empty($aircraft_reg)) {
                                    $aircraft = registerAircraft(str_replace('-', '', $aircraft_reg), $airline->id);
                                    if ($aircraft && !empty($aircraft->id)) {
                                        if (!empty($aircraft_type_id) && !is_null($aircraft_type_id)) {
                                            Aircraft::where('id',$aircraft->id)->update([
                                                'aircraft_type_id'  =>  $aircraft_type_id
                                            ]);
                                        }

                                        $aircraft_id = $aircraft->id;
                                    }
                                }
                            //For aircraft

                            $import_flight_schedule_detail   =   [
                                'import_flight_schedule_id' =>  $import_flight_schedule->id,
                                'airline_id'                =>  $airline->id,
                                'flight_number_id'          =>  $flight_number?->id,
                                'from_date'                 =>  $from_date,
                                'to_date'                   =>  $to_date,
                                'schedule_days'             =>  $schedule_days,
                                'origin_airport_id'         =>  $origin_airport->id,
                                'departure_time'            =>  $dep_time,
                                'destination_airport_id'    =>  $destination_airport->id,
                                'arrival_time'              =>  $arr_time,
                                'aircraft_type_id'          =>  $aircraft_type_id ?? null,
                                'aircraft_id'               =>  $aircraft_id ?? null,
                                'cfg_c'                     =>  !empty($row['cfg_c']) ? trim($row['cfg_c']) : '',
                                'cfg_f'                     =>  !empty($row['cfg_f']) ? trim($row['cfg_f']) : '',
                                'cfg_w'                     =>  !empty($row['cfg_w']) ? trim($row['cfg_w']) : '',
                                'cfg_y'                     =>  !empty($row['cfg_y']) ? trim($row['cfg_y']) : '',
                                'notes'                     =>  !empty($row['notes']) ? trim($row['notes']) : '',
                            ];
                            $result_import_flight_schedule_detail = ImportFlightScheduleDetail::create($import_flight_schedule_detail);
                            if (!empty($result_import_flight_schedule_detail)) {
                                $this->InsetIntoTempFlightSchedule($result_import_flight_schedule_detail);
                            }
                        }
                    }
                }

                if (!empty($import_flight_schedule)) {
                    $dates = DB::table('import_flight_schedule_details')
                        ->select(DB::raw('MAX(from_date) as highestFromDate'), DB::raw('MIN(from_date) as lowestFromDate'))
                        ->where('import_flight_schedule_id', $import_flight_schedule->id)
                        ->first();

                    ImportFlightSchedule::where('id', $import_flight_schedule->id)->update([
                        'from_date' =>  $dates->lowestFromDate,
                        'to_date'   =>  $dates->highestFromDate,
                    ]);
                }
                $reply = 1;
                pairingFlightNumbers();
            } else {
                $msg    =   "File has no record";
            }
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }

        if ($reply == 1) {
            DB::commit();
            return redirect()->route('occ.flightSchedule')->with('success', 'Upload');
        } else {
            DB::rollback();
            return redirect()->back()->with('error', $msg)->withInput();
        }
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
        $import_flight_schedule_details = ImportFlightScheduleDetail::withCount('TempFlightSchedules')->where('import_flight_schedule_id', $id)->get();

        if ($request->ajax()) {
            $query = ImportFlightScheduleDetail::withCount('TempFlightSchedules')->where('import_flight_schedule_id', $id);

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
                    $flight_number    =   "";
                    if (!empty($row->Flight)) {
                        $flight_number  =   $row->Flight->flight_info;
                    } else {
                        $flight_number  =   "-";
                    }
                    return $flight_number;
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
                    $monday    =   "";
                    $schedule_days_arry  =   explode(',', $row->schedule_days);
                    $checked = "";
                    if (in_array(1, $schedule_days_arry)) {
                        $checked = "checked";
                    }
                    $monday = '<input type="checkbox" class="select-checkbox" name="1" ' . $checked . '>';
                    return $monday;
                })

                ->addColumn('tuesday', function ($row) {
                    $tuesday    =   "";
                    $schedule_days_arry  =   explode(',', $row->schedule_days);
                    $checked = "";
                    if (in_array(2, $schedule_days_arry)) {
                        $checked = "checked";
                    }
                    $tuesday = '<input type="checkbox" class="select-checkbox" name="2" ' . $checked . '>';
                    return $tuesday;
                })

                ->addColumn('wednesday', function ($row) {
                    $wednesday    =   "";
                    $schedule_days_arry  =   explode(',', $row->schedule_days);
                    $checked = "";
                    if (in_array(3, $schedule_days_arry)) {
                        $checked = "checked";
                    }
                    $wednesday = '<input type="checkbox" class="select-checkbox" name="3" ' . $checked . '>';
                    return $wednesday;
                })
                ->addColumn('thursday', function ($row) {
                    $thursday    =   "";
                    $schedule_days_arry  =   explode(',', $row->schedule_days);
                    $checked = "";
                    if (in_array(4, $schedule_days_arry)) {
                        $checked = "checked";
                    }
                    $thursday = '<input type="checkbox" class="select-checkbox" name="4" ' . $checked . '>';
                    return $thursday;
                })
                ->addColumn('friday', function ($row) {
                    $friday    =   "";
                    $schedule_days_arry  =   explode(',', $row->schedule_days);
                    $checked = "";
                    if (in_array(5, $schedule_days_arry)) {
                        $checked = "checked";
                    }
                    $friday = '<input type="checkbox" class="select-checkbox" name="5" ' . $checked . '>';
                    return $friday;
                })
                ->addColumn('saturday', function ($row) {
                    $saturday    =   "";
                    $schedule_days_arry  =   explode(',', $row->schedule_days);
                    $checked = "";
                    if (in_array(6, $schedule_days_arry)) {
                        $checked = "checked";
                    }
                    $saturday = '<input type="checkbox" class="select-checkbox" name="6" ' . $checked . '>';
                    return $saturday;
                })
                ->addColumn('sunday', function ($row) {
                    $sunday    =   "";
                    $schedule_days_arry  =   explode(',', $row->schedule_days);
                    $checked = "";
                    if (in_array(7, $schedule_days_arry)) {
                        $checked = "checked";
                    }
                    $sunday = '<input type="checkbox" class="select-checkbox" name="7" ' . $checked . '>';
                    return $sunday;
                })
                ->addColumn('flight_count', function ($row) {
                    return $row->temp_flight_schedules_count ?? 0;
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
                    if (isset($row->aircraftType) && !empty($row->aircraftType)) {
                        $aircraft_type     =   $row->aircraftType->iata_name;
                    }
                    return $aircraft_type;
                })
                ->addColumn('aircraft', function ($row) {
                    $aircraft     =   "-";
                    if (isset($row->aircraft) && !empty($row->aircraft)) {
                        $aircraft     =   $row->aircraft->name;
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
            'import_flight_schedule_details'    =>  $import_flight_schedule_details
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
    }
}
