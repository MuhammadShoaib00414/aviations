<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Admin\IMAPMsgs;
use App\Models\Admin\Flight;
use App\Models\Admin\Airport;
use App\Models\Admin\Airline;
use App\Models\Admin\FlightNumber;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Cache;

class ApiTestingController extends Controller
{
    public function autoSchedule(Request $request)
    {
        // ✅ Simulate form input data
        $fakeInput = [
                    'data' => <<<EOD
                1   TU 745  57   FRA 2 TUN M  1230    1350   0 29JUN25 04JUL25 32N  2:20
                2   TU 745  126  FRA 2 TUN M  1230    1350   0 28JUN25 01JUL25 32A  2:20
                3   TU 745  4    FRA 2 TUN M  1330    1450   0 03JUL25 03JUL25 32N  2:20
                4   TU 649  5    FRA 2 TUN    2120    2240   0 27JUN25 27JUN25 32N  2:20
            EOD
        ];

        // ✅ Replace actual request input with fake one
        $request->merge($fakeInput);

        // 🔍 Now you can access it like normal form input
        $raw = $request->input('data');
        $lines = explode("\n", $raw);

        foreach ($lines as $k => $line) {
            $line   =   trim($line);
            $columns    =  $this->readLineCases($line);
            if (count($columns) > 0) {
                if (!empty($columns["l_start_date"]) && !empty($columns["l_end_date"])) {
          
                    $airline_id             =   getAirlineId($columns["l_airline_code"]);
                    $departure_airport      =   getAirportDetail($columns["l_dep_code"]);
                    $arrival_airport        =   getAirportDetail($columns["l_arr_code"]);
                    $aircraft_type_id       =   getAircraftTypeId($columns["l_aircraft_type"],$airline_id,"autoSchedule");

                    $flight_info = $columns["l_airline_code"]." ".$columns["l_flight_num"];


                    $departure_airport_id   =   "";
                    $arrival_airport_id     =   "";
                    if (!empty($departure_airport)) {
                        $departure_airport_id   =   $departure_airport->id;
                    }
                    if (!empty($arrival_airport)) {
                        $arrival_airport_id   =   $arrival_airport->id;
                    }

                    $master_id  =   getFlightNumber($flight_info,$airline_id,$departure_airport_id,$arrival_airport_id);

                    $l_start_date = strtoupper($columns["l_start_date"]);
                    $l_end_date = strtoupper($columns["l_end_date"]);

                    $fromDate = $this->parseShortDate($l_start_date);
                    $toDate = $this->parseShortDate($l_end_date);
                    $period = CarbonPeriod::create($fromDate, $toDate);
                    
                    // Parse days based on format
                    $isExclusion = str_starts_with($columns["l_operation_days"], 'X');
                    $dayList = $isExclusion ? str_split(substr($columns["l_operation_days"], 1)) : str_split($columns["l_operation_days"]);

                    // Loop through each date
                    foreach ($period as $date) {
                        $dayOfWeek = $date->dayOfWeekIso; // 1=Mon ... 7=Sun

                        if (
                            (!$isExclusion && in_array($dayOfWeek, $dayList)) || // inclusion case
                            ($isExclusion && !in_array($dayOfWeek, $dayList))    // exclusion case
                        ) {
                            $flightDate = $date->format('Y-m-d');

                            $scheduled_departure_time   =   $this->dateTimeToUtc($columns["l_std_local"],$flightDate,$departure_airport);

                            $scheduled_arrival_time     =   $this->dateTimeToUtc($columns["l_sta_local"],$flightDate,$arrival_airport);
                            
                            $sdt = Carbon::parse($scheduled_departure_time);
                            $flightDate     =   $sdt->format("Y-m-d");
                            $flight_day     =   $sdt->day;

                            $flight_exist = Flight::where('flight_info', $flight_info)
                                ->where('flight_day', $flight_day)
                                ->whereDate('flight_datetime', $flightDate)
                                ->where(function ($query) use ($departure_airport_id) {
                                    if ($departure_airport_id) {
                                        $query->where('departure_airport_id', $departure_airport_id)
                                            ->orWhere('departure_airport_id', 0)
                                            ->orWhereNull('departure_airport_id');
                                    }
                                })
                                ->where(function ($query) use ($arrival_airport_id) {
                                    if ($arrival_airport_id) {
                                        $query->where('arrival_airport_id', $arrival_airport_id)
                                            ->orWhere('arrival_airport_id', 0)
                                            ->orWhereNull('arrival_airport_id');
                                    }
                                })
                                ->first();
                            if (empty($flight_exist)) {
                                /*$isValid = airlineHandlingAirport($airline_id,$departure_airport_id,$arrival_airport_id);
                                if (!$isValid) {
                                    \Log::info("Not handling flight (autoSchedule): ".$flight_info);
                                    return false;
                                }*/

                                $flight_data    =   [
                                    "flight_info"               =>  $flight_info,
                                    "flight_day"                =>  $flight_day,
                                    "master_id"                 =>  $master_id,
                                    "flight_datetime"           =>  $flightDate,
                                    "airline_id"                =>  $airline_id,
                                    "aircraft_type_id"          =>  $aircraft_type_id??null,
                                    "departure_airport_id"      =>  $departure_airport_id,
                                    "arrival_airport_id"        =>  $arrival_airport_id,
                                    "scheduled_departure_time"  =>  $scheduled_departure_time,
                                    "scheduled_arrival_time"    =>  $scheduled_arrival_time,
                                    "std"                       =>  $scheduled_departure_time,
                                    "sta"                       =>  $scheduled_arrival_time,
                                    "departure_date"            =>  $scheduled_departure_time,
                                    "arrival_date"              =>  $scheduled_arrival_time,
                                    "terminal_origin"           =>  $columns["l_dep_terminal"]??null,
                                    "terminal_destination"      =>  $columns["l_arr_terminal"]??null,
                                    "status"                    =>  "Active",
                                    "create_type"               =>  "Upload",
                                    "created_by_id"             =>  auth()->user()?->id??0,
                                    "creation_source"           =>  "autoSchedule",
                                    'created_at'                => Carbon::now()->toDateTimeString(),
                                ];
                                $flight =Flight::create($flight_data);
                                if (!empty($flight)) {
                                    \App\Models\Admin\FlightDataApiResponse::create([
                                        'flight_id' =>  $flight->id,
                                        'flight_info' => $flight->flight_info,
                                        'api_response'  =>  json_encode($flight_data),
                                        'call_function' =>  'autoSchedule',
                                        'type' => 'AS',
                                    ]);
                                }
                            } else {
                                $flight_data    =   [
                                    "flight_info"               =>  $flight_info,
                                    "flight_day"                =>  $flight_day,
                                    "master_id"                 =>  $master_id,
                                    "flight_datetime"           =>  $flightDate,
                                    "airline_id"                =>  $airline_id,
                                    "aircraft_type_id"          =>  $aircraft_type_id??null,
                                    "departure_airport_id"      =>  $departure_airport_id,
                                    "arrival_airport_id"        =>  $arrival_airport_id,
                                    "scheduled_departure_time"  =>  $scheduled_departure_time,
                                    "scheduled_arrival_time"    =>  $scheduled_arrival_time,
                                    "std"                       =>  $scheduled_departure_time,
                                    "sta"                       =>  $scheduled_arrival_time,
                                    "departure_date"            =>  $scheduled_departure_time,
                                    "arrival_date"              =>  $scheduled_arrival_time,
                                    "terminal_origin"           =>  $columns["l_dep_terminal"]??null,
                                    "terminal_destination"      =>  $columns["l_arr_terminal"]??null,
                                    "creation_source"           =>  "autoSchedule",
                                    'updated_at'                => Carbon::now()->toDateTimeString(),
                                ];
                                $r = $flight_exist->update($flight_data);
                                if ($r) {
                                    \App\Models\Admin\FlightDataApiResponse::create([
                                        'flight_id' =>  $flight_exist->id,
                                        'flight_info' => $flight_exist->flight_info,
                                        'api_response'  =>  json_encode($flight_data),
                                        'call_function' =>  'autoSchedule',
                                        'type' => 'AS',
                                    ]);
                                }
                            }

                        } 
                        // else {
                        //     echo $date->format('Y-m-d').$date->format('l') . " ❌ Skipped<br>";
                        // }
                    }

                }
            }
        }
    }

    public function dateTimeToUtc($time,$date,$airport)
    {
        $hours   = substr($time, 0, 2);
        $minutes = substr($time, 2, 2);

        $localDateTime = Carbon::parse($date)->setTime($hours, $minutes);
        if ($airport && isset($airport->tz_database_time_zone)) {
            $localDateTime = convertTimezone($localDateTime,$airport->tz_database_time_zone,"UTC");
            $localDateTime = Carbon::parse($localDateTime);
        }

        return $localDateTime->format('Y-m-d H:i:s');
    }

    function parseShortDate($dateStr)
    {
        $carbon = Carbon::createFromFormat('dMY', $dateStr);
        $year = $carbon->year;
        if ($year < 100) {
            $year += 2000;
            $carbon->year($year);
        }

        return $carbon->format('Y-m-d');
    }

    public function readLineCases($line)
    {
        // $l_airline_code     =   "";
        // $l_flight_num       =   "";
        // $l_operation_days   =   "";
        // $l_dep_code         =   "";
        // $l_dep_terminal     =   "";
        // $l_arr_code         =   "";
        // $l_arr_terminal     =   "";
        // $l_std_local        =   "";
        // $l_sta_local        =   "";
        // $l_no_stops         =   "";
        // $l_start_date       =   "";
        // $l_end_date         =   "";
        // $l_aircraft_type    =   "";
        $result     =   [];

        $columns = preg_split('/\s+/', trim($line));
        if (count($columns) ==  15) {
            $result     =   [
                "l_airline_code"     =>   $columns[1],
                "l_flight_num"       =>   $columns[2],
                "l_operation_days"   =>   $columns[3],
                "l_dep_code"         =>   $columns[4],
                "l_dep_terminal"     =>   $columns[5],
                "l_arr_code"         =>   $columns[6],
                "l_arr_terminal"     =>   $columns[7],
                "l_std_local"        =>   $columns[8],
                "l_sta_local"        =>   $columns[9],
                "l_no_stops"         =>   $columns[10],
                "l_start_date"       =>   $columns[11],
                "l_end_date"         =>   $columns[12],
                "l_aircraft_type"    =>   $columns[13],
            ];
        }
        return $result;
    }

    public function imapMessageParse()
    {
        // $flight = Flight::where('id',3826)->first();
        // if (!empty($flight)) {
        //     \App\Models\Admin\FlightSequences::where('flight_id',$flight->id)->delete();
        //     $messages = \App\Models\Admin\Messages::where('flight_id',$flight->id)->get();
        //     if (isset($messages) && count($messages) > 0) {
        //         foreach ($messages as $key => $message) {
        //             IMAPMsgs::where('id',$message->message_id)->delete();
        //             $message->delete();
        //         }
        //     }
        //     $flight->forceDelete();
        // }
        // die();

        // $new_message = \App\Models\Admin\IMAPMsgs::where('id',2560)->first();
        // createFlightSchedule($new_message);
        // die();

        $message_body = "MVT
EI0698/22.EINSC.DUS
EA1826
PX180";
        $message_id = 1;
        $message_source = "Test";
        if($message_body) {
            $message_type       = IMAPMsgs::getMsgType($message_body);
            if(empty($message_type)) {
                $message_type       = Str::before($message_body, "\n");
            }
            $exist = IMAPMsgs::where(['message' => $message_body])->first();
            if (empty($exist)) {
                $new_message = IMAPMsgs::create([
                    'message_type'      => trim($message_type),
                    'message_no'        => $message_id,
                    'message'           => utf8_encode($message_body),
                    'source'            => $message_source,
                    'subject'           => $message_subject??"Subject",
                    'attachment'        => "",
                    'received_datetime' => $message_received??"2025-04-29",
                    'created_at'        => Carbon::now()->toDateTimeString(),
                    'updated_at'        => Carbon::now()->toDateTimeString(),
                    'is_manual'         => 1
                ]);
                /*
                 * ==========================================
                 * Creating Flight Schedule for new Message
                 * ==========================================
                 * */
                createFlightSchedule($new_message);
            }else{
                dd($exist);
                dd("Message# {$message_id} skipped with type {$message_type} since it's a duplicate record.");
            }
        }
    }

    public function flightAware($flightId)
    {

        // updateFlightData12AM();
        // die();
        updateFlightByFlightAwareJob($flightId);
    }

    public function flightRadar($flightId)
    {
        // flightDiverted($flightId);
        $callFrom   =   'UpdateMissingData';
        updateFlight($flightId,$callFrom);
    }

    public function flightSequences($date)
    {
        flightSequenceByFlightNumber($date);
    }

    public function futureFlightSequences()
    {
        futureFlightSequenceByFlightNumber();
    }

    public function syncAircraftTypes()
    {
        $aircraftTypes =  \App\Models\Admin\AircraftType::all();
        foreach ($aircraftTypes as $key => $aircraftType) {
            $mat = \App\Models\Admin\MasterAircraftType::where(['icao'=>$aircraftType->icao,'iata' =>$aircraftType->iata_name])->first();
            if (!empty($mat)) {
                $aircraftType->update(['aircraft_type_master_id' => $mat->id]);
            } else {
                $mat = \App\Models\Admin\MasterAircraftType::create([
                    'name'=>$aircraftType->name,
                    'icao'=>$aircraftType->icao,
                    'iata' =>$aircraftType->iata_name
                ]);
                if (!empty($mat)) {
                    $aircraftType->update(['aircraft_type_master_id' => $mat->id]);
                }
            }
        }
    }

    public function readExcel(Request $request)
    {

        $path = public_path('BA Delay Codes.xlsx'); // adjust the path
        $data = Excel::toArray([], $path);
        if (isset($data[0]) && count($data['0']) > 0) {
            foreach ($data[0] as $key => $row) {
                if ($key > 1) {
                    $airline_code = $row[3];
                    $numeric_code = $row[4];
                    $alpha_code = $row[5];
                    $description = $row[7];
                    $airline = \App\Models\Admin\Airline::where('iata',$airline_code)->first();
                    if (!empty($airline)) {
                        $dc_exist = \App\Models\Admin\DelayCode::where([
                            'airline'   =>  $airline->id,
                            'numeric_code'  =>  $numeric_code,
                            'alpha_code'    =>  $alpha_code
                        ])
                        ->first();
                        if (empty($dc_exist)) {
                            \App\Models\Admin\DelayCode::create([
                                'airline'   =>  $airline->id,
                                'numeric_code'  =>  $numeric_code,
                                'alpha_code'    =>  $alpha_code,
                                'description'   =>  $description,
                            ]);
                        }
                    }
                 }
            }
        }

    }

    public function deleteRawFlights()
    {
        set_time_limit(300);
        // syncAircraft();
        /*
        die();
        $acts = \App\Models\Admin\AircraftType::whereNull('icao')->get();
        foreach ($acts as $key => $act) {
            $mat = \App\Models\Admin\MasterAircraftType::where('id',$act->aircraft_type_master_id)->first();
            if (!empty($mat)) {
                $act->update([
                    'iata_name' =>  $mat->iata,
                    'icao'      =>  $mat->icao,
                ]);
            }
        }
        die("Done");*/
        // $h_airports = Cache::remember('h_airports', 3600, function() {
        //     return Airport::where('handling_airport', 1)->pluck('id')->toArray();
        // });

        // $flights = Flight::select("*")->withTrashed()->get();
        // if (isset($flights) && count($flights) > 0) {
        //     foreach ($flights as $key => $flight) {
        //         \App\Models\Admin\CrawlerHistory::where('flight_id',$flight->id)->delete();
        //         \App\Models\Admin\FlightDataApiResponse::where('flight_id',$flight->id)->delete();
        //         \App\Models\Admin\FlightSequences::where('flight_id',$flight->id)->delete();
        //         $messages = \App\Models\Admin\Messages::where('flight_id',$flight->id)->get();
        //         if (isset($messages) && count($messages) > 0) {
        //             foreach ($messages as $key => $message) {
        //                 \App\Models\Admin\IMAPMsgs::where('id',$message->message_id)->delete();
        //                 $message->delete();
        //            }
        //         }
        //         $flight->forceDelete();
        //     }
        // }
        // // flightCreateByFlightInfo();
        // die();

        $airlines = Airline::with('airlineHandlingAirports')->select('id','name')->get();
        foreach ($airlines as $key => $airline) {
            $h_airports = [];
            if (isset($airline->airlineHandlingAirports) && count($airline->airlineHandlingAirports) > 0) {
                foreach ($airline->airlineHandlingAirports as $key => $airlineHandlingAirport) {
                    $exist = \App\Models\AirlineAirportTerminal::where('client_airport_airline_mapping_id',$airlineHandlingAirport->id)->exists();
                    if ($exist) {
                        $h_airports[] = $airlineHandlingAirport->airport_id;
                    } else {
                        $airlineHandlingAirport->delete();
                    }
                }
            }


            $flight_numbers = FlightNumber::whereNotNull('departure_airport_id')
                ->withTrashed()
                ->where('airline_id',$airline->id)
                ->where(function ($query) use ($h_airports) {
                    $query->whereNotIn('departure_airport_id', $h_airports)
                        ->whereNotIn('arrival_airport_id', $h_airports);
                })
                ->get();
            if (isset($flight_numbers) && count($flight_numbers) > 0) {
                foreach ($flight_numbers as $key => $flight_number) {
                    $flights = Flight::where('master_id',$flight_number->id)->orderBy('id','DESC')->get();
                    if (isset($flights) && count($flights) > 0) {
                        dd($flights);
                        foreach ($flights as $key => $flight) {
                            \App\Models\Admin\CrawlerHistory::where('flight_id',$flight->id)->delete();
                            \App\Models\Admin\FlightDataApiResponse::where('flight_id',$flight->id)->delete();
                            \App\Models\Admin\FlightSequences::where('flight_id',$flight->id)->delete();
                            $messages = \App\Models\Admin\Messages::where('flight_id',$flight->id)->get();
                            if (isset($messages) && count($messages) > 0) {
                                foreach ($messages as $key => $message) {
                                    \App\Models\Admin\IMAPMsgs::where('id',$message->message_id)->delete();
                                    $message->delete();
                               }
                            }
                            $flight->forceDelete();
                        }
                    }
                    $flight_number->forceDelete();
                }
            }
        }
        die();


        

        /*$flights =  Flight::where(function ($query)  {
                        $query->whereIn('departure_airport_id', ['', 0, null])
                            ->orWhereIn('arrival_airport_id',['', 0, null]);
                    })
                    ->get();
        if (isset($flights) && count($flights) > 0) {
            foreach ($flights as $key => $flight) {
                // \App\Models\Admin\CrawlerHistory::where('flight_id',$flight->id)->delete();
                // \App\Models\Admin\FlightDataApiResponse::where('flight_id',$flight->id)->delete();
                \App\Models\Admin\FlightSequences::where('flight_id',$flight->id)->delete();

                $flight->delete();
            }
        } else {
            dd("Else");
        }*/

        /*$airline_ids = Airline::pluck('id')->toArray();
        $flights =  Flight::where(function ($query) use ($airline_ids) {
                $query->whereNotIn('airline_id', $airline_ids);
            })->get();
        if (isset($flights) && count($flights) > 0) {
            foreach ($flights as $key => $flight) {
                \App\Models\Admin\CrawlerHistory::where('flight_id',$flight->id)->delete();
                \App\Models\Admin\FlightDataApiResponse::where('flight_id',$flight->id)->delete();
                \App\Models\Admin\FlightSequences::where('flight_id',$flight->id)->delete();
                $messages = \App\Models\Admin\Messages::where('flight_id',$flight->id)->get();
                if (isset($messages) && count($messages) > 0) {
                    foreach ($messages as $key => $message) {
                        \App\Models\Admin\IMAPMsgs::where('id',$message->message_id)->delete();
                        $message->delete();
                   }
                }
                $flight->forceDelete();
            }
        }*/


        /*$flights =  Flight::whereIn('id', [124,149,183,230,245,267,309,373,359,394,399,410,412,415,420,424,428,438,442,512,1125,669,1092,678,1132,1151,1457,1466,1521,1522,1526,1080,1041,612,737,1175,1480,1495,1535,1311,1324,1481,1520,1116,1534,1192])->get();
        if (isset($flights) && count($flights) > 0) {
            foreach ($flights as $key => $flight) {
                \App\Models\Admin\CrawlerHistory::where('flight_id',$flight->id)->delete();
                \App\Models\Admin\FlightDataApiResponse::where('flight_id',$flight->id)->delete();
                \App\Models\Admin\FlightSequences::where('flight_id',$flight->id)->delete();
                $messages = \App\Models\Admin\Messages::where('flight_id',$flight->id)->get();
                if (isset($messages) && count($messages) > 0) {
                    foreach ($messages as $key => $message) {
                        \App\Models\Admin\IMAPMsgs::where('id',$message->message_id)->delete();
                        $message->delete();
                   }
                }
                $flight->forceDelete();
            }
        }*/


    }

}
