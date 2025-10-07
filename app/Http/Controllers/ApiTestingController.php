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
use Illuminate\Support\Facades\DB;

class ApiTestingController extends Controller
{
    public function autoSchedule(Request $request)
    {
        // ✅ Simulate form input data
        $fakeInput = [
                    'data' => <<<EOD
                3   AI2030  D    FRA 1 DEL 3  2115    1015+1 0 16JUL25 31AUG25 789 9:30
            EOD
        ];

        // ✅ Replace actual request input with fake one
        $request->merge($fakeInput);

        // 🔍 Now you can access it like normal form input
        $raw = $request->input('data');
        $lines = explode("\n", $raw);
        $addCount = 0;
        $updateCount = 0;
        
        // Cache for lookup results to avoid repeated database calls
        $airlineCache = [];
        $airportCache = [];
        $aircraftTypeCache = [];
        $flightNumberCache = [];
        
        // Collect all flight data first
        $flightDataToProcess = [];
        $flightInfosToCheck = [];
        
        foreach ($lines as $k => $line) {
            $line = trim($line);
            if (empty($line)) continue;
            
            $columns = $this->readLineCases($line);
            if (count($columns) === 0 || empty($columns["l_start_date"]) || empty($columns["l_end_date"])) {
                continue;
            }
            dd($columns);

            // Cache airline lookup
            $airlineKey = $columns["l_airline_code"];
            if (!isset($airlineCache[$airlineKey])) {
                $airlineCache[$airlineKey] = getAirlineId($columns["l_airline_code"]);
            }
            $airline_id = $airlineCache[$airlineKey];

            // Cache airport lookups
            $depKey = $columns["l_dep_code"];
            if (!isset($airportCache[$depKey])) {
                $airportCache[$depKey] = getAirportDetail($columns["l_dep_code"]);
            }
            $departure_airport = $airportCache[$depKey];

            $arrKey = $columns["l_arr_code"];
            if (!isset($airportCache[$arrKey])) {
                $airportCache[$arrKey] = getAirportDetail($columns["l_arr_code"]);
            }
            $arrival_airport = $airportCache[$arrKey];

            // Cache aircraft type lookup
            $aircraftKey = $columns["l_aircraft_type"] . '_' . $airline_id;
            if (!isset($aircraftTypeCache[$aircraftKey])) {
                $aircraftTypeCache[$aircraftKey] = getAircraftTypeId($columns["l_aircraft_type"], $airline_id, "autoSchedule");
            }
            $aircraft_type_id = $aircraftTypeCache[$aircraftKey];

            $flight_info = $columns["l_airline_code"] . " " . $columns["l_flight_num"];

            $departure_airport_id = $departure_airport ? $departure_airport->id : "";
            $arrival_airport_id = $arrival_airport ? $arrival_airport->id : "";

            // Cache flight number lookup
            $flightNumKey = $flight_info . '_' . $airline_id . '_' . $departure_airport_id . '_' . $arrival_airport_id;
            if (!isset($flightNumberCache[$flightNumKey])) {
                $flightNumberCache[$flightNumKey] = getFlightNumber($flight_info, $airline_id, $departure_airport_id, $arrival_airport_id);
            }
            $master_id = $flightNumberCache[$flightNumKey];

            $l_start_date = strtoupper($columns["l_start_date"]);
            $l_end_date = strtoupper($columns["l_end_date"]);

            $fromDate = $this->parseShortDate($l_start_date);
            $toDate = $this->parseShortDate($l_end_date);
            $period = CarbonPeriod::create($fromDate, $toDate);

            /*$isExclusion = str_starts_with($columns["l_operation_days"], 'X');
            $dayList = $isExclusion ? str_split(substr($columns["l_operation_days"], 1)) : str_split($columns["l_operation_days"])*/;
            $operationDays = strtoupper($columns["l_operation_days"]);

            if ($operationDays === 'D') {
                $isExclusion = false;
                $dayList = ['1', '2', '3', '4', '5', '6', '7']; // All days
            } else {
                $isExclusion = str_starts_with($operationDays, 'X');
                $dayList = $isExclusion ? str_split(substr($operationDays, 1)) : str_split($operationDays);
            }

            foreach ($period as $date) {
                $dayOfWeek = $date->dayOfWeekIso;

                if (
                    (!$isExclusion && in_array($dayOfWeek, $dayList)) ||
                    ($isExclusion && !in_array($dayOfWeek, $dayList))
                ) {
                    $flightDate = $date->format('Y-m-d');
                
                    $scheduled_departure_time = $this->dateTimeToUtc($columns["l_std_local"], $flightDate, $departure_airport);
                    $scheduled_arrival_time = $this->dateTimeToUtc($columns["l_sta_local"], $flightDate, $arrival_airport);
                    
                    $sdt = Carbon::parse($scheduled_departure_time);
                    $flightDate = $sdt->format("Y-m-d");
                    $flight_day = $sdt->day;

                    $flightDataToProcess[] = [
                        'flight_info' => $flight_info,
                        'flight_day' => $flight_day,
                        'flight_date' => $flightDate,
                        'master_id' => $master_id,
                        'airline_id' => $airline_id,
                        'aircraft_type_id' => $aircraft_type_id,
                        'departure_airport_id' => $departure_airport_id,
                        'arrival_airport_id' => $arrival_airport_id,
                        'scheduled_departure_time' => $scheduled_departure_time,
                        'scheduled_arrival_time' => $scheduled_arrival_time,
                        'terminal_origin' => $columns["l_dep_terminal"] ?? null,
                        'terminal_destination' => $columns["l_arr_terminal"] ?? null,
                        'columns' => $columns
                    ];

                    $flightInfosToCheck[] = [
                        'flight_info' => $flight_info,
                        'flight_day' => $flight_day,
                        'flight_date' => $flightDate,
                        'departure_airport_id' => $departure_airport_id,
                        'arrival_airport_id' => $arrival_airport_id,
                    ];
                }
            }
        }

        die();

        // Bulk check existing flights - simpler and more accurate approach
        $existingFlights = [];
        if (!empty($flightInfosToCheck)) {
            // Get unique flight info and dates for checking
            $uniqueChecks = [];
            foreach ($flightInfosToCheck as $flightCheck) {
                $uniqueChecks[] = [
                    'flight_info' => $flightCheck['flight_info'],
                    'flight_day' => $flightCheck['flight_day'],
                    'flight_date' => $flightCheck['flight_date'],
                    'departure_airport_id' => $flightCheck['departure_airport_id'],
                    'arrival_airport_id' => $flightCheck['arrival_airport_id'],
                ];
            }

            // Get all potentially matching flights
            $flightInfos = array_unique(array_column($uniqueChecks, 'flight_info'));
            $flightDays = array_unique(array_column($uniqueChecks, 'flight_day'));
            $flightDates = array_unique(array_column($uniqueChecks, 'flight_date'));

            $existingFlightRecords = Flight::select('id', 'flight_info', 'flight_day', 'flight_datetime', 'departure_airport_id', 'arrival_airport_id')
                ->whereIn('flight_info', $flightInfos)
                ->whereIn('flight_day', $flightDays)
                ->whereIn(DB::raw('DATE(flight_datetime)'), $flightDates)
                ->get();

            // Create lookup array with proper matching logic
            foreach ($existingFlightRecords as $flight) {
                foreach ($uniqueChecks as $check) {
                    $dateMatch = date('Y-m-d', strtotime($flight->flight_datetime)) === $check['flight_date'];
                    $infoMatch = $flight->flight_info === $check['flight_info'];
                    $dayMatch = $flight->flight_day == $check['flight_day'];
                    
                    // Check departure airport match (including null/0 cases)
                    $depMatch = false;
                    if ($check['departure_airport_id']) {
                        $depMatch = ($flight->departure_airport_id == $check['departure_airport_id']) || 
                                   ($flight->departure_airport_id == 0) || 
                                   (is_null($flight->departure_airport_id));
                    } else {
                        $depMatch = true; // If no departure airport specified, consider it a match
                    }
                    
                    // Check arrival airport match (including null/0 cases)
                    $arrMatch = false;
                    if ($check['arrival_airport_id']) {
                        $arrMatch = ($flight->arrival_airport_id == $check['arrival_airport_id']) || 
                                   ($flight->arrival_airport_id == 0) || 
                                   (is_null($flight->arrival_airport_id));
                    } else {
                        $arrMatch = true; // If no arrival airport specified, consider it a match
                    }

                    if ($infoMatch && $dayMatch && $dateMatch && $depMatch && $arrMatch) {
                        $key = $check['flight_info'] . '_' . $check['flight_day'] . '_' . $check['flight_date'] . '_' . $check['departure_airport_id'] . '_' . $check['arrival_airport_id'];
                        $existingFlights[$key] = $flight;
                        break; // Found match, no need to check further
                    }
                }
            }
        }

        // Prepare bulk insert/update data
        $flightsToInsert = [];
        $flightsToUpdate = [];
        $apiResponsesToInsert = [];
        $currentTime = Carbon::now()->toDateTimeString();
        $userId = auth()->user()?->id ?? 0;

        // Debug: Add logging to see what's being processed
        foreach ($flightDataToProcess as $flightData) {
            $existingKey = $flightData['flight_info'] . '_' . $flightData['flight_day'] . '_' . $flightData['flight_date'] . '_' . $flightData['departure_airport_id'] . '_' . $flightData['arrival_airport_id'];

            $flight_record = [
                "flight_info" => $flightData['flight_info'],
                "flight_day" => $flightData['flight_day'],
                "master_id" => $flightData['master_id'],
                "flight_datetime" => $flightData['flight_date'],
                "airline_id" => $flightData['airline_id'],
                "aircraft_type_id" => $flightData['aircraft_type_id'],
                "departure_airport_id" => $flightData['departure_airport_id'],
                "arrival_airport_id" => $flightData['arrival_airport_id'],
                "scheduled_departure_time" => $flightData['scheduled_departure_time'],
                "scheduled_arrival_time" => $flightData['scheduled_arrival_time'],
                "std" => $flightData['scheduled_departure_time'],
                "sta" => $flightData['scheduled_arrival_time'],
                "departure_date" => $flightData['scheduled_departure_time'],
                "arrival_date" => $flightData['scheduled_arrival_time'],
                "terminal_origin" => $flightData['terminal_origin'],
                "terminal_destination" => $flightData['terminal_destination'],
                "creation_source" => "autoSchedule",
            ];

            // Check if flight exists
            $existingFlight = isset($existingFlights[$existingKey]) ? $existingFlights[$existingKey] : null;
            
            if (!$existingFlight) {
                // New flight - INSERT
                $flight_record["status"] = "Active";
                $flight_record["create_type"] = "Upload";
                $flight_record["created_by_id"] = $userId;
                $flight_record['created_at'] = $currentTime;
                $flight_record['updated_at'] = $currentTime;

                $flightsToInsert[] = $flight_record;
                $addCount++;
            } else {
                // Existing flight - UPDATE
                $flight_record['updated_at'] = $currentTime;
                
                $flightsToUpdate[] = [
                    'id' => $existingFlight->id,
                    'data' => $flight_record
                ];
                $updateCount++;
            }
        }

        // Bulk insert new flights
        if (!empty($flightsToInsert)) {
            Flight::insert($flightsToInsert);
            
            // Get inserted flight IDs for API response logging
            $insertedFlights = Flight::whereIn('flight_info', array_column($flightsToInsert, 'flight_info'))
                ->where('creation_source', 'autoSchedule')
                ->where('created_at', $currentTime)
                ->get();

            foreach ($insertedFlights as $flight) {
                $matchingInsertData = null;
                foreach ($flightsToInsert as $insertData) {
                    if ($insertData['flight_info'] === $flight->flight_info && 
                        $insertData['flight_day'] == $flight->flight_day &&
                        $insertData['flight_datetime'] === $flight->flight_datetime) {
                        $matchingInsertData = $insertData;
                        break;
                    }
                }
                
                if ($matchingInsertData) {
                    $apiResponsesToInsert[] = [
                        'flight_id' => $flight->id,
                        'flight_info' => $flight->flight_info,
                        'api_response' => json_encode($matchingInsertData),
                        'call_function' => 'autoSchedule',
                        'type' => 'AS',
                        'created_at' => $currentTime,
                        'updated_at' => $currentTime,
                    ];
                }
            }
        }

        // Bulk update existing flights
        foreach ($flightsToUpdate as $updateData) {
            Flight::where('id', $updateData['id'])->update($updateData['data']);
            
            $apiResponsesToInsert[] = [
                'flight_id' => $updateData['id'],
                'flight_info' => $updateData['data']['flight_info'],
                'api_response' => json_encode($updateData['data']),
                'call_function' => 'autoSchedule',
                'type' => 'AS',
                'created_at' => $currentTime,
                'updated_at' => $currentTime,
            ];
        }

        // Bulk insert API responses
        if (!empty($apiResponsesToInsert)) {
            \App\Models\Admin\FlightDataApiResponse::insert($apiResponsesToInsert);
        }

        $msg = "Created flight " . $addCount . ", Updated flight " . $updateCount;
        $reply = 1;
        // foreach ($lines as $k => $line) {
        //     $line   =   trim($line);
        //     $columns    =  $this->readLineCases($line);
        //     if (count($columns) > 0) {
        //         if (!empty($columns["l_start_date"]) && !empty($columns["l_end_date"])) {
          
        //             $airline_id             =   getAirlineId($columns["l_airline_code"]);
        //             $departure_airport      =   getAirportDetail($columns["l_dep_code"]);
        //             $arrival_airport        =   getAirportDetail($columns["l_arr_code"]);
        //             $aircraft_type_id       =   getAircraftTypeId($columns["l_aircraft_type"],$airline_id,"autoSchedule");

        //             $flight_info = $columns["l_airline_code"]." ".$columns["l_flight_num"];


        //             $departure_airport_id   =   "";
        //             $arrival_airport_id     =   "";
        //             if (!empty($departure_airport)) {
        //                 $departure_airport_id   =   $departure_airport->id;
        //             }
        //             if (!empty($arrival_airport)) {
        //                 $arrival_airport_id   =   $arrival_airport->id;
        //             }

        //             $master_id  =   getFlightNumber($flight_info,$airline_id,$departure_airport_id,$arrival_airport_id);

        //             $l_start_date = strtoupper($columns["l_start_date"]);
        //             $l_end_date = strtoupper($columns["l_end_date"]);

        //             $fromDate = $this->parseShortDate($l_start_date);
        //             $toDate = $this->parseShortDate($l_end_date);
        //             $period = CarbonPeriod::create($fromDate, $toDate);
                    
        //             // Parse days based on format
        //             $isExclusion = str_starts_with($columns["l_operation_days"], 'X');
        //             $dayList = $isExclusion ? str_split(substr($columns["l_operation_days"], 1)) : str_split($columns["l_operation_days"]);

        //             // Loop through each date
        //             foreach ($period as $date) {
        //                 $dayOfWeek = $date->dayOfWeekIso; // 1=Mon ... 7=Sun

        //                 if (
        //                     (!$isExclusion && in_array($dayOfWeek, $dayList)) || // inclusion case
        //                     ($isExclusion && !in_array($dayOfWeek, $dayList))    // exclusion case
        //                 ) {
        //                     $flightDate = $date->format('Y-m-d');

        //                     $scheduled_departure_time   =   $this->dateTimeToUtc($columns["l_std_local"],$flightDate,$departure_airport);

        //                     $scheduled_arrival_time     =   $this->dateTimeToUtc($columns["l_sta_local"],$flightDate,$arrival_airport);
                            
        //                     $sdt = Carbon::parse($scheduled_departure_time);
        //                     $flightDate     =   $sdt->format("Y-m-d");
        //                     $flight_day     =   $sdt->day;

        //                     $flight_exist = Flight::where('flight_info', $flight_info)
        //                         ->where('flight_day', $flight_day)
        //                         ->whereDate('flight_datetime', $flightDate)
        //                         ->where(function ($query) use ($departure_airport_id) {
        //                             if ($departure_airport_id) {
        //                                 $query->where('departure_airport_id', $departure_airport_id)
        //                                     ->orWhere('departure_airport_id', 0)
        //                                     ->orWhereNull('departure_airport_id');
        //                             }
        //                         })
        //                         ->where(function ($query) use ($arrival_airport_id) {
        //                             if ($arrival_airport_id) {
        //                                 $query->where('arrival_airport_id', $arrival_airport_id)
        //                                     ->orWhere('arrival_airport_id', 0)
        //                                     ->orWhereNull('arrival_airport_id');
        //                             }
        //                         })
        //                         ->first();
        //                     if (empty($flight_exist)) {
        //                         /*$isValid = airlineHandlingAirport($airline_id,$departure_airport_id,$arrival_airport_id);
        //                         if (!$isValid) {
        //                             \Log::info("Not handling flight (autoSchedule): ".$flight_info);
        //                             return false;
        //                         }*/

        //                         $flight_data    =   [
        //                             "flight_info"               =>  $flight_info,
        //                             "flight_day"                =>  $flight_day,
        //                             "master_id"                 =>  $master_id,
        //                             "flight_datetime"           =>  $flightDate,
        //                             "airline_id"                =>  $airline_id,
        //                             "aircraft_type_id"          =>  $aircraft_type_id??null,
        //                             "departure_airport_id"      =>  $departure_airport_id,
        //                             "arrival_airport_id"        =>  $arrival_airport_id,
        //                             "scheduled_departure_time"  =>  $scheduled_departure_time,
        //                             "scheduled_arrival_time"    =>  $scheduled_arrival_time,
        //                             "std"                       =>  $scheduled_departure_time,
        //                             "sta"                       =>  $scheduled_arrival_time,
        //                             "departure_date"            =>  $scheduled_departure_time,
        //                             "arrival_date"              =>  $scheduled_arrival_time,
        //                             "terminal_origin"           =>  $columns["l_dep_terminal"]??null,
        //                             "terminal_destination"      =>  $columns["l_arr_terminal"]??null,
        //                             "status"                    =>  "Active",
        //                             "create_type"               =>  "Upload",
        //                             "created_by_id"             =>  auth()->user()?->id??0,
        //                             "creation_source"           =>  "autoSchedule",
        //                             'created_at'                => Carbon::now()->toDateTimeString(),
        //                         ];
        //                         $flight =Flight::create($flight_data);
        //                         if (!empty($flight)) {
        //                             \App\Models\Admin\FlightDataApiResponse::create([
        //                                 'flight_id' =>  $flight->id,
        //                                 'flight_info' => $flight->flight_info,
        //                                 'api_response'  =>  json_encode($flight_data),
        //                                 'call_function' =>  'autoSchedule',
        //                                 'type' => 'AS',
        //                             ]);
        //                         }
        //                     } else {
        //                         $flight_data    =   [
        //                             "flight_info"               =>  $flight_info,
        //                             "flight_day"                =>  $flight_day,
        //                             "master_id"                 =>  $master_id,
        //                             "flight_datetime"           =>  $flightDate,
        //                             "airline_id"                =>  $airline_id,
        //                             "aircraft_type_id"          =>  $aircraft_type_id??null,
        //                             "departure_airport_id"      =>  $departure_airport_id,
        //                             "arrival_airport_id"        =>  $arrival_airport_id,
        //                             "scheduled_departure_time"  =>  $scheduled_departure_time,
        //                             "scheduled_arrival_time"    =>  $scheduled_arrival_time,
        //                             "std"                       =>  $scheduled_departure_time,
        //                             "sta"                       =>  $scheduled_arrival_time,
        //                             "departure_date"            =>  $scheduled_departure_time,
        //                             "arrival_date"              =>  $scheduled_arrival_time,
        //                             "terminal_origin"           =>  $columns["l_dep_terminal"]??null,
        //                             "terminal_destination"      =>  $columns["l_arr_terminal"]??null,
        //                             "creation_source"           =>  "autoSchedule",
        //                             'updated_at'                => Carbon::now()->toDateTimeString(),
        //                         ];
        //                         $r = $flight_exist->update($flight_data);
        //                         if ($r) {
        //                             \App\Models\Admin\FlightDataApiResponse::create([
        //                                 'flight_id' =>  $flight_exist->id,
        //                                 'flight_info' => $flight_exist->flight_info,
        //                                 'api_response'  =>  json_encode($flight_data),
        //                                 'call_function' =>  'autoSchedule',
        //                                 'type' => 'AS',
        //                             ]);
        //                         }
        //                     }

        //                 } 
        //                 // else {
        //                 //     echo $date->format('Y-m-d').$date->format('l') . " ❌ Skipped<br>";
        //                 // }
        //             }

        //         }
        //     }
        // }
    }

    public function dateTimeToUtc($time, $date, $airport)
    {
        $addDay = false;

        // Check if time contains +1 (e.g., "0110+1")
        if (strpos($time, '+1') !== false) {
            $addDay = true;
            $time = str_replace('+1', '', $time); // Remove +1 for parsing
        }

        $hours   = substr($time, 0, 2);
        $minutes = substr($time, 2, 2);

        $localDateTime = Carbon::parse($date)->setTime($hours, $minutes);

        // Add one day if needed
        if ($addDay) {
            $localDateTime->addDay();
        }

        // Convert to UTC if timezone exists
        if ($airport && isset($airport->tz_database_time_zone)) {
            $localDateTime = convertTimezone($localDateTime, $airport->tz_database_time_zone, "UTC");
            $localDateTime = Carbon::parse($localDateTime);
        }

        return $localDateTime->format('Y-m-d H:i:s');
    }
    /*public function dateTimeToUtc($time,$date,$airport)
    {
        $hours   = substr($time, 0, 2);
        $minutes = substr($time, 2, 2);

        $localDateTime = Carbon::parse($date)->setTime($hours, $minutes);
        if ($airport && isset($airport->tz_database_time_zone)) {
            $localDateTime = convertTimezone($localDateTime,$airport->tz_database_time_zone,"UTC");
            $localDateTime = Carbon::parse($localDateTime);
        }

        return $localDateTime->format('Y-m-d H:i:s');
    }*/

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
        $result     =   [];

        $columns = preg_split('/\s+/', trim($line));
        if (count($columns) ==  15) {
            if ($columns[10] != 0) {
                return $result;
            }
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
        } elseif (count($columns) ==  14) {      
            
            if (strlen($columns[1]) == 2) {
                if ($columns[9] != 0) {
                    return $result;
                }
                if (strlen($columns[5]) != 1) {
                    $result     =   [
                        "l_airline_code"     =>   $columns[1],
                        "l_flight_num"       =>   $columns[2],
                        "l_operation_days"   =>   $columns[3],
                        "l_dep_code"         =>   $columns[4],
                        "l_dep_terminal"     =>   null,
                        "l_arr_code"         =>   $columns[5],
                        "l_arr_terminal"     =>   $columns[6],
                        
                        "l_std_local"        =>   $columns[7],
                        "l_sta_local"        =>   $columns[8],
                        "l_no_stops"         =>   $columns[9],
                        "l_start_date"       =>   $columns[10],
                        "l_end_date"         =>   $columns[11],
                        "l_aircraft_type"    =>   $columns[12],
                    ];
                } elseif (strlen($columns[7]) != 1) {
                    $result     =   [
                        "l_airline_code"     =>   $columns[1],
                        "l_flight_num"       =>   $columns[2],
                        "l_operation_days"   =>   $columns[3],
                        "l_dep_code"         =>   $columns[4],
                        "l_dep_terminal"     =>   $columns[5],
                        "l_arr_code"         =>   $columns[6],
                        "l_arr_terminal"     =>   null,
                        
                        "l_std_local"        =>   $columns[7],
                        "l_sta_local"        =>   $columns[8],
                        "l_no_stops"         =>   $columns[9],
                        "l_start_date"       =>   $columns[10],
                        "l_end_date"         =>   $columns[11],
                        "l_aircraft_type"    =>   $columns[12],
                    ];
                }
            } elseif(strlen($columns[1]) == 6){
                if ($columns[9] != 0) {
                    return $result;
                }
                $l_airline_code = substr($columns[1], 0, 2); // "AI"
                $l_flight_num = substr($columns[1], 2);   // "2029"
                $result     =   [
                    "l_airline_code"     =>   $l_airline_code,
                    "l_flight_num"       =>   $l_flight_num,
                    "l_operation_days"   =>   $columns[2],
                    "l_dep_code"         =>   $columns[3],
                    "l_dep_terminal"     =>   $columns[4],
                    "l_arr_code"         =>   $columns[5],
                    "l_arr_terminal"     =>   $columns[6],
                    "l_std_local"        =>   $columns[7],
                    "l_sta_local"        =>   $columns[8],
                    "l_no_stops"         =>   $columns[9],
                    "l_start_date"       =>   $columns[10],
                    "l_end_date"         =>   $columns[11],
                    "l_aircraft_type"    =>   $columns[12],
                ];
            }

        } elseif (count($columns) == 13) {
            if (strlen($columns[1]) == 2) {
                if ($columns[8] != 0) {
                    return $result;
                }
                $result     =   [
                    "l_airline_code"     =>   $columns[1],
                    "l_flight_num"       =>   $columns[2],
                    "l_operation_days"   =>   $columns[3],
                    "l_dep_code"         =>   $columns[4],
                    "l_dep_terminal"     =>   null,
                    "l_arr_code"         =>   $columns[5],
                    "l_arr_terminal"     =>   null,
                    
                    "l_std_local"        =>   $columns[6],
                    "l_sta_local"        =>   $columns[7],
                    "l_no_stops"         =>   $columns[8],
                    "l_start_date"       =>   $columns[9],
                    "l_end_date"         =>   $columns[10],
                    "l_aircraft_type"    =>   $columns[11],
                ];
            } elseif(strlen($columns[1]) != 2){
                if ($columns[8] != 0) {
                    return $result;
                }
                $l_airline_code = substr($columns[1], 0, 2); // "AI"
                $l_flight_num = substr($columns[1], 2);   // "2029"
                if (strlen($columns[4]) != 1) {
                    $result     =   [
                        "l_airline_code"     =>   $l_airline_code,
                        "l_flight_num"       =>   $l_flight_num,
                        "l_operation_days"   =>   $columns[2],
                        "l_dep_code"         =>   $columns[3],
                        "l_dep_terminal"     =>   null,
                        "l_arr_code"         =>   $columns[4],
                        "l_arr_terminal"     =>   $columns[5],
                        "l_std_local"        =>   $columns[6],
                        "l_sta_local"        =>   $columns[7],
                        "l_no_stops"         =>   $columns[8],
                        "l_start_date"       =>   $columns[9],
                        "l_end_date"         =>   $columns[10],
                        "l_aircraft_type"    =>   $columns[11],
                    ];
                } elseif (strlen($columns[6]) != 1) {
                    $result     =   [
                        "l_airline_code"     =>   $l_airline_code,
                        "l_flight_num"       =>   $l_flight_num,
                        "l_operation_days"   =>   $columns[2],
                        "l_dep_code"         =>   $columns[3],
                        "l_dep_terminal"     =>   $columns[4],
                        "l_arr_code"         =>   $columns[5],
                        "l_arr_terminal"     =>   null,
                        "l_std_local"        =>   $columns[6],
                        "l_sta_local"        =>   $columns[7],
                        "l_no_stops"         =>   $columns[8],
                        "l_start_date"       =>   $columns[9],
                        "l_end_date"         =>   $columns[10],
                        "l_aircraft_type"    =>   $columns[11],
                    ];
                }
            }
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
//         $message = "CRF
// EY128";
//         $raw_msg = $message;

//         $lines = explode("\n", $raw_msg);

//         if (isset($lines[1]) and !empty($lines[1])) {
//             insertCRFFlight($lines[1], $message, $raw_msg);
//         }
//         die();
        $new_message = \App\Models\Admin\IMAPMsgs::where('id',15719)->first();
        createFlightSchedule($new_message);
        die();

        $message_body = "MVT
BA921/22.GEUYJ.STR
AD1906 EA2037 LHR
DLRA/0009s";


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
        /*$flightNumbers = FlightNumber::whereNotNull('airline_id')->get();

        if ($flightNumbers->isNotEmpty()) {
            // All flight numbers' IDs
            $masterIds = $flightNumbers->pluck('id')->toArray();

            // Fetch all latest relevant flights grouped by master_id
            $flights = Flight::select('id', 'master_id', 'departure_airport_id', 'arrival_airport_id')
                ->whereIn('master_id', $masterIds)
                ->whereNotNull('aircraft_id')
                ->whereNotNull('airline_id')
                ->whereNotNull('departure_airport_id')
                ->whereNotNull('arrival_airport_id')
                ->orderByDesc('id')
                ->get()
                ->groupBy('master_id');
            foreach ($flightNumbers as $flightNumber) {
                $latestFlight = $flights[$flightNumber->id][0] ?? null;

                if ($latestFlight) {
                    $flightNumber->update([
                        'departure_airport_id' => $latestFlight->departure_airport_id,
                        'arrival_airport_id'   => $latestFlight->arrival_airport_id,
                    ]);
                }
            }
        }*/
        
        // $duplicateFlights = DB::table('flight_numbers')
        //         ->select(
        //             'flight_info',
        //             'departure_airport_id',
        //             'arrival_airport_id',
        //             'airline_id',
        //             DB::raw('GROUP_CONCAT(id) as duplicate_ids'),
        //             DB::raw('COUNT(*) as total')
        //         )
        //         ->groupBy(
        //             'flight_info',
        //             'departure_airport_id',
        //             'arrival_airport_id',
        //             'airline_id'
        //         )
        //         ->having('total', '>', 1)
        //         ->get();
        // dd($duplicateFlights);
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
        futureFlightSequenceByFlightNumber('2025-10-07','2026-04-05');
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
        //Delete no airline flights
        
        // $airlines = Airline::select('id','name')->where('id','!=',93)->withTrashed()->get();

        // foreach ($airlines as $key => $airline) {
          
            /*$flight_numbers = FlightNumber::whereNull('departure_airport_id')
                ->orWhere('departure_airport_id',0)
                ->orWhere('departure_airport_id','=','')
                ->orWhereNull('arrival_airport_id')
                ->orWhere('arrival_airport_id',0)
                ->orWhere('arrival_airport_id','=','')
                ->withTrashed()
                // ->limit(20)
                ->get();
            if (isset($flight_numbers) && count($flight_numbers) > 0) {
                foreach ($flight_numbers as $key => $flight_number) {
                    $flights = Flight::where('master_id',$flight_number->id)->orderBy('id','DESC')->get();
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
                    }
                    $flight_number->forceDelete();
                }
            } 
            die();*/

            // else {
                $flights = Flight::whereNull('departure_airport_id')
                ->orWhere('departure_airport_id',0)
                ->orWhere('departure_airport_id','=','')
                ->orWhereNull('arrival_airport_id')
                ->orWhere('arrival_airport_id',0)
                ->orWhere('arrival_airport_id','=','')
                // ->limit(20)
                ->withTrashed()
                ->get();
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
                }
            // }
        // }
        die();
        //Delete no airline flights


        $h_airports = Airport::where('handling_airport', 1)
            ->orderBy('iata_code', 'ASC')
            ->pluck('id')
            ->toArray();

            $parseDate = Carbon::now();
            $startDate = $parseDate->copy()->startOfDay()->subDay(3);
            $endDate = $parseDate->copy()->endOfDay()->addDays(3);

            $flights = Flight::whereNotNull('departure_airport_id')
                ->where('departure_airport_id', '!=', '')
                ->where('departure_airport_id', '!=', 0)
                ->whereNotIn('departure_airport_id', $h_airports)
                ->whereNotNull('arrival_airport_id')
                ->where('arrival_airport_id', '!=', '')
                ->where('arrival_airport_id', '!=', 0)
                ->whereNotIn('arrival_airport_id', $h_airports)
                ->whereBetween('flight_datetime', [$startDate, $endDate])
                ->get();

            if ($flights->isNotEmpty()) {
                $flightIds = $flights->pluck('id')->toArray();

                \App\Models\Admin\CrawlerHistory::whereIn('flight_id', $flightIds)->delete();
                \App\Models\Admin\FlightDataApiResponse::whereIn('flight_id', $flightIds)->delete();
                \App\Models\Admin\FlightSequences::whereIn('flight_id', $flightIds)->delete();

                $messages = \App\Models\Admin\Messages::whereIn('flight_id', $flightIds)->get();

                if ($messages->isNotEmpty()) {
                    $imapMsgIds = $messages->pluck('message_id')->unique()->toArray();
                    \App\Models\Admin\IMAPMsgs::whereIn('id', $imapMsgIds)->delete();
                    \App\Models\Admin\Messages::whereIn('id', $messages->pluck('id'))->delete();
                }

                Flight::whereIn('id', $flightIds)->forceDelete();
            }

            die();

        /*$d_flights = Flight::query()
            ->select([
                DB::raw('MIN(id) as id'), // Faster than ANY_VALUE in MySQL with index
                'flight_info',
                'departure_airport_id',
                'arrival_airport_id',
                DB::raw('MIN(airline_id) as airline_id'), // If same in group, MIN works
                DB::raw('DATE(flight_datetime) as flight_date'),
                DB::raw('COUNT(*) as duplicate_count'),
            ])
            ->groupBy([
                'flight_info',
                'departure_airport_id',
                'arrival_airport_id',
                DB::raw('DATE(flight_datetime)'),
            ])
            ->having('duplicate_count', '>', 1)
            ->orderBy('flight_date')
            ->orderBy('id')
            ->get();
        if ($d_flights->isNotEmpty()) {
            foreach ($d_flights as $d_flight) {
                $e_d_flight = Flight::whereDate('flight_datetime', $d_flight->flight_date)
                    ->where('flight_info', $d_flight->flight_info)
                    // ->where(function ($query) {
                    //     $query->whereNull('departure_airport_id')
                    //         ->orWhereNull('arrival_airport_id');
                    // })
                    ->orderBy('id','DESC')
                    ->first();

                if (!empty($e_d_flight)) {
                    \App\Models\Admin\CrawlerHistory::where('flight_id',$e_d_flight->id)->delete();
                    \App\Models\Admin\FlightDataApiResponse::where('flight_id',$e_d_flight->id)->delete();
                    \App\Models\Admin\FlightSequences::where('flight_id',$e_d_flight->id)->delete();
                    $messages = \App\Models\Admin\Messages::where('flight_id',$e_d_flight->id)->get();
                    if (isset($messages) && count($messages) > 0) {
                        foreach ($messages as $key => $message) {
                            \App\Models\Admin\IMAPMsgs::where('id',$message->message_id)->delete();
                            $message->delete();
                       }
                    }
                    $e_d_flight->forceDelete();
                }
            }
        }
        die();*/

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



        $airlines = Airline::with('airlineHandlingAirports')->where('id',49)->select('id','name')->get();
        // dd($airlines);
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

    public function deleteDuplicateFlight($id)
    {
        $duplicate = Flight::where('id', $id)->first();
        if (!empty($duplicate) > 0) {
                \App\Models\Admin\CrawlerHistory::where('flight_id',$duplicate->id)->delete();
                \App\Models\Admin\FlightDataApiResponse::where('flight_id',$duplicate->id)->delete();
                \App\Models\Admin\FlightSequences::where('flight_id',$duplicate->id)->delete();
                $messages = \App\Models\Admin\Messages::where('flight_id',$duplicate->id)->get();
                if (isset($messages) && count($messages) > 0) {
                    foreach ($messages as $key => $message) {
                        \App\Models\Admin\IMAPMsgs::where('id',$message->message_id)->delete();
                        $message->delete();
                   }
                }
                $duplicate->forceDelete();
        }
    }

}
