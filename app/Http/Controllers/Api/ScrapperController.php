<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightNumber;
use App\Models\Admin\MasterAircraftType;
use App\Models\Admin\AircraftType;
use App\Models\Admin\CrawlerHistory;
use App\Models\Admin\IMAPMsgs;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use GuzzleHttp\Promise;
use Symfony\Component\DomCrawler\Crawler;
use Flasher\Laravel\Facade\Flasher;
use App\Models\Admin\FlightSequences;
use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\Cache;


class ScrapperController extends Controller
{
    public function prScrapper(Request $request)
    {
        $airlines = Airline::select('id','name','iata','icao')->get();
        $airports = Airport::select('id','name','iata_code','icao_code')->get();
        $handling_airports = Airport::select('id', 'name', 'iata_code', 'icao_code')
                ->where('handling_airport', 1)
                ->get();

        return view('pages.apps.pr_scrapper.index',compact('airlines','airports','handling_airports'));
    }

    function generateRandomString($length = 13) {
        return str_pad(rand(1, 9), 1, '0', STR_PAD_LEFT) . substr(str_shuffle(str_repeat('0123456789', $length - 1)), 0, $length - 1);
    }


    function convertTimezone($dateTime, $fromTimezone, $toTimezone, $format = 'Y-m-d H:i:s')
    {
        try {
            // Create DateTime object with the source timezone
            $date = new DateTime($dateTime, new DateTimeZone($fromTimezone));

            // Convert to destination timezone
            $date->setTimezone(new DateTimeZone($toTimezone));

            // Return formatted date-time
            return $date->format($format);
        } catch (Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    public function prScrapperWeekly(Request $request)
    {
        set_time_limit(300);
        $from_date  =   $request->from_date;
        $to_date    =   $request->to_date;

        $from_date = Carbon::parse($request->from_date); // Start date
        $to_date = Carbon::parse($request->to_date);     // End date

        $sundays = [];
        $sundays[] = $from_date->format('m/d/Y'); // Always include the start date

        // Find the first Sunday after the start date
        $next_sunday = $from_date->copy()->next(Carbon::SUNDAY);

        while ($next_sunday->lte($to_date)) {
            $sundays[] = $next_sunday->format('m/d/Y');
            $next_sunday->addWeek();
        }


        $airline = "";
        $airline_id =   $request->airline_id;
        $getAirline     =   Airline::select('id','iata')->where('id',$airline_id)->first();
        if (!empty($getAirline)) {
            $airline    =   $getAirline->iata;
        }

        $arrival                =   "";
        $arrival_timezone       =   0;
        $arrival_airport_id     =   0;
        if ($request->arrival == "LON") {
            $arrival    =   $request->arrival;
        } else {
            $arrival_airport_id     =   $request->arrival;
            $getArrivalAirport = Airport::select('id','iata_code','timezone')->where('id',$arrival_airport_id)->first();
            if (!empty($getArrivalAirport)) {
                $arrival    =   $getArrivalAirport->iata_code;
                $arrival_timezone = $getArrivalAirport->timezone;
            }
        }

        $departure              =   "";
        $departure_timezone     =   0;
        $departure_airport_id   =   0;
        if ($request->departure == "LON") {
            $departure    =   $request->departure;
        } else {
            $departure_airport_id     =   $request->departure;
            $getDepAirport = Airport::select('id','iata_code','timezone')->where('id',$departure_airport_id)->first();
            if (!empty($getDepAirport)) {
                $departure    =   $getDepAirport->iata_code;
                $departure_timezone = $getDepAirport->timezone;
            }
        }

        $params     =   [
            'airline_id'    =>  $airline_id,
            'departure_airport_id' => $departure_airport_id,
            'arrival_airport_id' => $arrival_airport_id,
            'arrival_timezone'    =>  $arrival_timezone,
            'departure_timezone'    =>  $departure_timezone,
            'departure' =>  $departure,
            'arrival'   =>  $arrival,
            'lcy_id'    =>  499,
            'lcy_timezone'  => 0.00,
            'lhr_id'    =>  503,
            'lhr_timezone'  =>  0.00,
        ];

        $flights =  [];
        $scraperRecords = [];
        $scrapedDates = [];

        $c = 0;
        for ($i=0; $i < count($sundays); $i++) {
            $client = new Client(['cookies' => true]);
            $d = Carbon::parse($sundays[$i]);
            $p_date = $d->format('m/d/Y');
            $params['date'] =   $d->format('Y-m-d');

            $postData = [
                "departure" => $departure,
                "arrival" => $arrival,
                "date" => $p_date,
                "sortby" => "departure",
                "airline" => $airline,
                "time" => "ANY",
                "stops" => "nonstop",
                "via" => "",
                "specific_date" => "N",
                "codeshare" => "N",
                "interline" => "N",
                "source_type" => "Desktop",
                "source_url" => "https://www.passrider.com:443/reservations/advanced-search/",
                "is_premium" => false,
                "user_email" => "",
                "form_id" => "flight-search",
                "ak_bib" => $this->generateRandomString(),
                "ak_bfs" => $this->generateRandomString(),
                "ak_bkpc" => 7,
                "ak_bkp" => "101,133;111;82,64;103,129;98;101,37;91,4724;",
                "ak_bmc" => "77;219,4519;10598,-219;92,591;84,2788;110,362;101,9932;90,5077;95,618;101,338;94,371;92,947;",
                "ak_bmcc" => 12,
                "ak_bmk" => 0,
                "ak_bck"=> 0,
                "ak_bmmc" => 12,
                "ak_btmc" => 0,
                "ak_bsc" => 6,
                "ak_bte" => "",
                "ak_btec" => 0,
                "ak_bmm" => "2576,1456;931,1419;642,82;81,81;471,20;1090,9;2420,6;21,2;113,2;96,19;2329,238;2882,279;",
                "ak_bib" => $this->generateRandomString(),
                "ak_bfs" => $this->generateRandomString(),
                "ak_bkpc" => 7,
                "ak_bkp" => "101,133;111;82,64;103,129;98;101,37;91,4724;",
                "ak_bmc" => "77;219,4519;10598,-219;92,591;84,2788;110,362;101,9932;90,5077;95,618;101,338;94,371;92,947;68,13516;",
                "ak_bmcc" => 13,
                "ak_bmk" => 0,
                "ak_bck" => 0,
                "ak_bmmc"=> 19,
                "ak_btmc" => 0,
                "ak_bsc" => 10,
                "ak_bte" => "",
                "ak_btec" => 0,
                "ak_bmm" => "2576,1456;931,1419;642,82;81,81;471,20;1090,9;2420,6;21,2;113,2;96,19;2329,238;2882,279;1842,385;262,47;31,1977;192,2976;230,953;271,365;114,2454;"
            ];
            $headers = [
                'Content-Type' => 'application/x-www-form-urlencoded'
            ];
            try {
                $client_response = $client->post("https://www.passrider.com/wp-content/plugins/passrider-flight-schedule/results.php", [
                    'headers' => $headers,
                    'form_params' => $postData
                ]);

                $htmlContent = $client_response->getBody()->getContents();
                $crawler = new Crawler($htmlContent);

                $c++;

                $headers = $crawler->filter('#pfs-flight-results tr:first-child th')
                ->each(function ($node, $index) use (&$scrapedDates) { // Pass $scrapedDates by reference
                    return $index >= 5 ? trim($node->text()) : null;
                });

                $filteredHeaders = array_filter($headers, fn($value) => !is_null($value));

                $rows = $crawler->filter('#pfs-flight-results tr')->each(function ($node) use ($filteredHeaders) {
                    $columns = $node->filter('td');
                    if ($columns->count() < count($filteredHeaders)) {
                        return null;
                    }
                    $records = $columns->each(function ($tdNode) {
                        if ($tdNode->attr('class') && str_contains($tdNode->attr('class'), 'flight-day')) {
                            return 1; // Return 1 if it has the class 'flight-day'
                        }
                        return trim($tdNode->text()); // Otherwise, return trimmed text
                    });
                    return $records;
                });

                $rows = array_filter($rows);

                foreach ($rows as $key => $row) {
                    foreach ($filteredHeaders as $key => $header) {
                        $h_date = Carbon::createFromFormat('D M d', $header)->format('Y-m-d');
                        if (isset($row[$key]) && $row[$key] == 1) {
                            $parts = explode("/", $row[4]);
                            $flight_info = trim($parts[0], '*')??"";
                            $aircraft_type = $parts[1]??"";

                            $scraperRecords[]  =   [
                                'date'  =>  $h_date,
                                'flight_info'   =>  $flight_info,
                                'departure' => trim($row[0]),
                                'arrival' => trim($row[1]),
                                'aircraft_type' => trim($aircraft_type),
                            ];
                        }
                    }
                }

            } catch (\Exception $e) {
                \Log::error("Error occurred in pr scrapper: " . $e->getMessage());
                continue;
            }
        }

        /*$scraperRecords = collect($scraperRecords)->unique(function ($flight) {
            return $flight['date'].$flight['flight_info'];
        })->values()->all();*/
        $scraperRecords = collect($scraperRecords)
            ->reverse()  // Reverse to prioritize the last occurrence
            ->unique(function ($flight) {
                return $flight['date'] . $flight['flight_info'];
            })
            ->reverse()  // Reverse back to maintain the original order
            ->values()   // Re-index the collection
            ->all();

        foreach ($scraperRecords as $key => $record) {
            $flight_info    =   $record['flight_info'];
            $aircraft_type  =   $record['aircraft_type'];
            $ac_type        =   $aircraft_type;
            $date           =   $record['date'];

            //Departure
                $departure          =   $record['departure'];
                $departureParts     =   explode(' ',$departure);
                $departure_airport  =   trim($departureParts[0])??"";
                $departure_time     =   trim($departureParts[1])??"";
            //Departure

            //Arrival
                $arrival            =   $record['arrival'];
                $next_day = "";
                if (str_contains($arrival, 'Next Day')) {
                    $next_day = "Next Day";
                    $arrival = str_replace("Next Day", "", $arrival);
                    $arrival = trim($arrival);
                }
                $arrivalParts       =   explode(' ',$arrival);
                $arrival_airport    =   trim($arrivalParts[0])??"";
                $arrival_time       =   trim($arrivalParts[1])??"";
            //Arrival

            //Aircraft Type
                $aircraft_type_id   =   0;
                if (!empty($aircraft_type)) {
                    $master_aircraft_type = MasterAircraftType::select('id','name','iata','icao')->where('iata',trim($aircraft_type))->first();
                    if (!empty($master_aircraft_type)) {
                        $aircraft_type = AircraftType::where(['iata_name' => $master_aircraft_type->iata,'airline_id' => $params['airline_id']])->first();
                        if (!empty($aircraft_type)) {
                            $aircraft_type_id   =   $aircraft_type->id;
                        } else {
                            $aircraft_type = AircraftType::create([
                                'name'  =>  $master_aircraft_type->name,
                                'airline_id'    =>  $params['airline_id'],
                                'aircraft_type_master_id' =>    $master_aircraft_type->id,
                                'iata_name' =>  $master_aircraft_type->iata,
                                'icao' =>   $master_aircraft_type->icao,
                            ]);
                            if (!empty($aircraft_type)) {
                                $aircraft_type_id   =   $aircraft_type->id;
                            }
                        }
                    } else {
                        $master_aircraft_type = MasterAircraftType::create([
                            'iata'  =>  trim($aircraft_type)
                        ]);
                        if (!empty($master_aircraft_type)) {
                           $aircraft_type = AircraftType::where(['iata_name' => $master_aircraft_type->iata,'airline_id' => $params['airline_id']])->first();
                            if (!empty($aircraft_type)) {
                                $aircraft_type_id   =   $aircraft_type->id;
                            } else {
                                $aircraft_type = AircraftType::create([
                                    'airline_id'    =>  $params['airline_id'],
                                    'aircraft_type_master_id' =>    $master_aircraft_type->id,
                                    'iata_name' =>  $master_aircraft_type->iata,
                                ]);
                                if (!empty($aircraft_type)) {
                                    $aircraft_type_id   =   $aircraft_type->id;
                                }
                            }
                        }
                    }
                }
            //Aircraft Type

            $departure_airport_id   =   0;
            if ($params['departure'] == "LON") {
                if ($departure_airport == "LCY") {
                    $departure_airport_id = $params['lcy_id'];
                } elseif ($departure_airport == "LHR") {
                    $departure_airport_id = $params['lhr_id'];
                }
            } else {
                $departure_airport_id   =   $params['departure_airport_id'];
            }

            $arrival_airport_id   =   0;
            if ($params['arrival'] == "LON") {
                if ($arrival_airport == "LCY") {
                    $arrival_airport_id = $params['lcy_id'];
                } elseif ($arrival_airport == "LHR") {
                    $arrival_airport_id = $params['lhr_id'];
                }
            } else {
                $arrival_airport_id     =   $params['arrival_airport_id'];
            }

            //Flight Number
                $master_id  =   0;
                $flight_number = FlightNumber::where('flight_info', $flight_info)
                    ->where(['airline_id' => $params['airline_id'],'departure_airport_id'=>$departure_airport_id,'arrival_airport_id'=>$arrival_airport_id])
                    ->first();
                if (!empty($flight_number)) {
                    $master_id =    $flight_number->id;
                } else {
                    $master_id =  FlightNumber::insertGetId([
                        'flight_info' => $flight_info,
                        'airline_id' => $params['airline_id'],
                        'flight_sector_id' => 0,
                        'departure_airport_id' => $departure_airport_id,
                        'arrival_airport_id' => $arrival_airport_id,
                        'created_at' => Carbon::now()->toDateTimeString(),
                        'updated_at' => Carbon::now()->toDateTimeString(),
                    ]);
                }
            //Flight Number


            $flight_exist = Flight::where([
                'flight_info'   =>  $flight_info,
                'departure_airport_id'  =>  $departure_airport_id,
                'arrival_airport_id'    =>  $arrival_airport_id,
                'airline_id'            =>  $params['airline_id'],
                'flight_datetime'       =>  $date.' 00:00:00',
            ])->exists();
            if (!$flight_exist) {
                $scheduled_departure_time = Carbon::parse($date . ' ' . trim($departure_time));
                $scheduled_arrival_time = Carbon::parse($date . ' ' . trim($arrival_time));

                // Adjust departure time based on timezone offset
                    if ($params['departure'] != "LON") {
                        if ($params['departure_timezone'] > 0) {
                            $time_1 = $params['departure_timezone'];
                            $hours_1 = (int) $time_1;
                            $minutes_1 = ($time_1 - $hours_1) * 60;

                            $scheduled_departure_time->subHours($hours_1)->subMinutes($minutes_1);
                        } elseif ($params['departure_timezone'] < 0) {
                            $time_1 = abs($params['departure_timezone']);
                            $hours_1 = (int) $time_1;
                            $minutes_1 = ($time_1 - $hours_1) * 60;

                            $scheduled_departure_time->addHours($hours_1)->addMinutes($minutes_1);
                        }
                    }
                    $scheduled_departure_time = $scheduled_departure_time->toDateTimeString();
                // Adjust departure time based on timezone offset

                // Adjust arrival time based on timezone offset
                    if ($params['arrival'] != "LON") {
                        if ($params['arrival_timezone'] > 0) {
                            $time = $params['arrival_timezone'];
                            $hours = (int) $time; // Extracts 5 hours
                            $minutes = ($time - $hours) * 60; // Converts 0.50 to minutes

                            $scheduled_arrival_time->subHours($hours)->subMinutes($minutes);
                        } elseif ($params['arrival_timezone'] < 0) {
                            $time = abs($params['arrival_timezone']);
                            $hours = (int) $time;
                            $minutes = ($time - $hours) * 60;

                            $scheduled_arrival_time->addHours($hours)->addMinutes($minutes);
                        }
                    }
                // Adjust arrival time based on timezone offset

                if (!empty($next_day)) {
                    $scheduled_arrival_time->addDay();
                }
                $scheduled_arrival_time = $scheduled_arrival_time->toDateTimeString();

                $flights[]  =   [
                    'master_id'             =>  $master_id,
                    'flight_info'           =>  $flight_info,
                    'departure_airport_id'  =>  $departure_airport_id,
                    'arrival_airport_id'    =>  $arrival_airport_id,
                    'airline_id'            =>  $params['airline_id'],
                    'aircraft_type_id'      =>  $aircraft_type_id,
                    'scheduled_departure_time'  =>  $scheduled_departure_time,
                    'scheduled_arrival_time'  =>  $scheduled_arrival_time,
                    'flight_day'            =>  Carbon::parse($date)->day,
                    'flight_datetime'       =>  $date.' 00:00:00',
                    'std'   =>  $scheduled_departure_time,
                    'sta'   =>  $scheduled_arrival_time,
                    'departure_airport' =>  $departure_airport,
                    'arrival_airport' =>  $arrival_airport,
                    'ac_type' =>  $ac_type,
                ];
            }
        }

        echo $c;

        dd($flights);
    }

    public function prScrapperSubmit(Request $request)
    {
        set_time_limit(300);
        $from_date  =   $request->from_date;
        $to_date    =   $request->to_date;

        $from_date = Carbon::parse($request->from_date); // Start date
        $to_date = Carbon::parse($request->to_date);     // End date

        $sundays = [];
        $sundays[] = $from_date->format('m/d/Y'); // Always include the start date

        // Find the first Sunday after the start date
        $next_sunday = $from_date->copy()->next(Carbon::SUNDAY);

        while ($next_sunday->lte($to_date)) {
            $sundays[] = $next_sunday->format('m/d/Y');
            $next_sunday->addWeek();
        }


        $airline = "";
        $airline_id =   $request->airline_id;
        $getAirline     =   Airline::select('id','iata')->where('id',$airline_id)->first();
        if (!empty($getAirline)) {
            $airline    =   $getAirline->iata;
        }

        $arrival                =   "";
        $arrival_timezone       =   0;
        $arrival_airport_id     =   0;
        $arrival_tz_database_time_zone = "";
        if ($request->arrival == "LON") {
            $arrival    =   $request->arrival;
            $arrival_tz_database_time_zone = "Europe/London";
        } else {
            $arrival_airport_id     =   $request->arrival;
            $getArrivalAirport = Airport::select('id','iata_code','timezone','tz_database_time_zone')->where('id',$arrival_airport_id)->first();
            if (!empty($getArrivalAirport)) {
                $arrival    =   $getArrivalAirport->iata_code;
                $arrival_timezone = $getArrivalAirport->timezone;
                $arrival_tz_database_time_zone = $getArrivalAirport->tz_database_time_zone;
            }
        }

        $departure              =   "";
        $departure_timezone     =   0;
        $departure_airport_id   =   0;
        $departure_tz_database_time_zone = "";
        if ($request->departure == "LON") {
            $departure    =   $request->departure;
            $departure_tz_database_time_zone = "Europe/London";
        } else {
            $departure_airport_id     =   $request->departure;
            $getDepAirport = Airport::select('id','iata_code','timezone','tz_database_time_zone')->where('id',$departure_airport_id)->first();
            if (!empty($getDepAirport)) {
                $departure    =   $getDepAirport->iata_code;
                $departure_timezone = $getDepAirport->timezone;
                $departure_tz_database_time_zone = $getDepAirport->tz_database_time_zone;
            }
        }

        $params     =   [
            'airline_id'    =>  $airline_id,
            'departure_airport_id' => $departure_airport_id,
            'arrival_airport_id' => $arrival_airport_id,
            'arrival_timezone'    =>  $arrival_timezone,
            'arrival_tz_database_time_zone' => $arrival_tz_database_time_zone,
            'departure_timezone'    =>  $departure_timezone,
            'departure_tz_database_time_zone'   =>  $departure_tz_database_time_zone,
            'departure' =>  $departure,
            'arrival'   =>  $arrival,
            'lcy_id'    =>  499,
            'lcy_timezone'  => 0.00,
            'lhr_id'    =>  503,
            'lhr_timezone'  =>  0.00,
        ];

        $flights =  [];
        $scraperRecords = [];
        $scrapedDates = [];

        $c = 0;
        for ($i=0; $i < count($sundays); $i++) {
            $client = new Client(['cookies' => true]);
            $d = Carbon::parse($sundays[$i]);
            $p_date = $d->format('m/d/Y');
            $params['date'] =   $d->format('Y-m-d');

            $postData = [
                "departure" => $departure,
                "arrival" => $arrival,
                "date" => $p_date,
                "sortby" => "departure",
                "airline" => $airline,
                "time" => "ANY",
                "stops" => "nonstop",
                "via" => "",
                "specific_date" => "N",
                "codeshare" => "N",
                "interline" => "N",
                "source_type" => "Desktop",
                "source_url" => "https://www.passrider.com:443/reservations/advanced-search/",
                "is_premium" => false,
                "user_email" => "",
                "form_id" => "flight-search",
                "ak_bib" => $this->generateRandomString(),
                "ak_bfs" => $this->generateRandomString(),
                "ak_bkpc" => 7,
                "ak_bkp" => "101,133;111;82,64;103,129;98;101,37;91,4724;",
                "ak_bmc" => "77;219,4519;10598,-219;92,591;84,2788;110,362;101,9932;90,5077;95,618;101,338;94,371;92,947;",
                "ak_bmcc" => 12,
                "ak_bmk" => 0,
                "ak_bck"=> 0,
                "ak_bmmc" => 12,
                "ak_btmc" => 0,
                "ak_bsc" => 6,
                "ak_bte" => "",
                "ak_btec" => 0,
                "ak_bmm" => "2576,1456;931,1419;642,82;81,81;471,20;1090,9;2420,6;21,2;113,2;96,19;2329,238;2882,279;",
                "ak_bib" => $this->generateRandomString(),
                "ak_bfs" => $this->generateRandomString(),
                "ak_bkpc" => 7,
                "ak_bkp" => "101,133;111;82,64;103,129;98;101,37;91,4724;",
                "ak_bmc" => "77;219,4519;10598,-219;92,591;84,2788;110,362;101,9932;90,5077;95,618;101,338;94,371;92,947;68,13516;",
                "ak_bmcc" => 13,
                "ak_bmk" => 0,
                "ak_bck" => 0,
                "ak_bmmc"=> 19,
                "ak_btmc" => 0,
                "ak_bsc" => 10,
                "ak_bte" => "",
                "ak_btec" => 0,
                "ak_bmm" => "2576,1456;931,1419;642,82;81,81;471,20;1090,9;2420,6;21,2;113,2;96,19;2329,238;2882,279;1842,385;262,47;31,1977;192,2976;230,953;271,365;114,2454;"
            ];
            $headers = [
                'Content-Type' => 'application/x-www-form-urlencoded'
            ];
            try {
                $client_response = $client->post("https://www.passrider.com/wp-content/plugins/passrider-flight-schedule/results.php", [
                    'headers' => $headers,
                    'form_params' => $postData
                ]);

                $htmlContent = $client_response->getBody()->getContents();
                $crawler = new Crawler($htmlContent);

                $c++;

                $headers = $crawler->filter('#pfs-flight-results tr:first-child th')
                ->each(function ($node, $index) use (&$scrapedDates) { // Pass $scrapedDates by reference
                    return $index >= 5 ? trim($node->text()) : null;
                });

                $filteredHeaders = array_filter($headers, fn($value) => !is_null($value));

                $rows = $crawler->filter('#pfs-flight-results tr')->each(function ($node) use ($filteredHeaders) {
                    $columns = $node->filter('td');
                    if ($columns->count() < count($filteredHeaders)) {
                        return null;
                    }
                    $records = $columns->each(function ($tdNode) {
                        if ($tdNode->attr('class') && str_contains($tdNode->attr('class'), 'flight-day')) {
                            return 1; // Return 1 if it has the class 'flight-day'
                        }
                        return trim($tdNode->text()); // Otherwise, return trimmed text
                    });
                    return $records;
                });

                $rows = array_filter($rows);

                foreach ($rows as $key => $row) {
                    foreach ($filteredHeaders as $key => $header) {
                        $h_date = Carbon::createFromFormat('D M d', $header)->format('Y-m-d');
                        if (isset($row[$key]) && $row[$key] == 1) {
                            $parts = explode("/", $row[4]);
                            $flight_info = trim($parts[0], '*')??"";
                            if (!empty($flight_info)) {
                                $flight_info = preg_replace('/^(.{2})/', '$1 ', $flight_info);
                            }

                            $aircraft_type = $parts[1]??"";

                            $scraperRecords[]  =   [
                                'date'  =>  $h_date,
                                'flight_info'   =>  $flight_info,
                                'departure' => trim($row[0]),
                                'arrival' => trim($row[1]),
                                'aircraft_type' => trim($aircraft_type),
                            ];
                        }
                    }
                }

            } catch (\Exception $e) {
                \Log::error("Error occurred in pr scrapper: " . $e->getMessage());
                continue;
            }
        }

        $scraperRecords = collect($scraperRecords)
            ->reverse()  // Reverse to prioritize the last occurrence
            ->unique(function ($flight) {
                return $flight['date'] . $flight['flight_info'];
            })
            ->reverse()  // Reverse back to maintain the original order
            ->values()   // Re-index the collection
            ->all();

        foreach ($scraperRecords as $key => $record) {
            $flight_info    =   $record['flight_info'];
            $aircraft_type  =   $record['aircraft_type'];
            $ac_type        =   $aircraft_type;
            $date           =   $record['date'];

            //Departure
                $departure          =   $record['departure'];
                $departureParts     =   explode(' ',$departure);
                $departure_airport  =   trim($departureParts[0])??"";
                $departure_time     =   trim($departureParts[1])??"";
            //Departure

            //Arrival
                $arrival            =   $record['arrival'];
                $next_day = "";
                if (str_contains($arrival, 'Next Day')) {
                    $next_day = "Next Day";
                    $arrival = str_replace("Next Day", "", $arrival);
                    $arrival = trim($arrival);
                }
                $arrivalParts       =   explode(' ',$arrival);
                $arrival_airport    =   trim($arrivalParts[0])??"";
                $arrival_time       =   trim($arrivalParts[1])??"";
            //Arrival

            //Aircraft Type
                $aircraft_type_id   =   0;
                if (!empty($aircraft_type)) {
                    $master_aircraft_type = MasterAircraftType::select('id','name','iata','icao')->where('iata',trim($aircraft_type))->first();
                    if (!empty($master_aircraft_type)) {
                        $aircraft_type = AircraftType::where(['iata_name' => $master_aircraft_type->iata,'airline_id' => $params['airline_id']])->first();
                        if (!empty($aircraft_type)) {
                            $aircraft_type_id   =   $aircraft_type->id;
                        } else {
                            $aircraft_type = AircraftType::create([
                                'name'  =>  $master_aircraft_type->name,
                                'airline_id'    =>  $params['airline_id'],
                                'aircraft_type_master_id' =>    $master_aircraft_type->id,
                                'iata_name' =>  $master_aircraft_type->iata,
                                'icao' =>   $master_aircraft_type->icao,
                            ]);
                            if (!empty($aircraft_type)) {
                                $aircraft_type_id   =   $aircraft_type->id;
                            }
                        }
                    } else {
                        $master_aircraft_type = MasterAircraftType::create([
                            'iata'  =>  trim($aircraft_type)
                        ]);
                        if (!empty($master_aircraft_type)) {
                           $aircraft_type = AircraftType::where(['iata_name' => $master_aircraft_type->iata,'airline_id' => $params['airline_id']])->first();
                            if (!empty($aircraft_type)) {
                                $aircraft_type_id   =   $aircraft_type->id;
                            } else {
                                $aircraft_type = AircraftType::create([
                                    'airline_id'    =>  $params['airline_id'],
                                    'aircraft_type_master_id' =>    $master_aircraft_type->id,
                                    'iata_name' =>  $master_aircraft_type->iata,
                                ]);
                                if (!empty($aircraft_type)) {
                                    $aircraft_type_id   =   $aircraft_type->id;
                                }
                            }
                        }
                    }
                }
            //Aircraft Type

            $departure_airport_id   =   0;
            if ($params['departure'] == "LON") {
                if ($departure_airport == "LCY") {
                    $departure_airport_id = $params['lcy_id'];
                } elseif ($departure_airport == "LHR") {
                    $departure_airport_id = $params['lhr_id'];
                }
            } else {
                $departure_airport_id   =   $params['departure_airport_id'];
            }

            $arrival_airport_id   =   0;
            if ($params['arrival'] == "LON") {
                if ($arrival_airport == "LCY") {
                    $arrival_airport_id = $params['lcy_id'];
                } elseif ($arrival_airport == "LHR") {
                    $arrival_airport_id = $params['lhr_id'];
                }
            } else {
                $arrival_airport_id     =   $params['arrival_airport_id'];
            }

            //Flight Number
                $master_id  =   0;
                $flight_number = FlightNumber::where('flight_info', $flight_info)
                    ->where(['airline_id' => $params['airline_id'],'departure_airport_id'=>$departure_airport_id,'arrival_airport_id'=>$arrival_airport_id])
                    ->first();
                if (!empty($flight_number)) {
                    $master_id =    $flight_number->id;
                } else {
                    $master_id =  FlightNumber::insertGetId([
                        'flight_info' => $flight_info,
                        'airline_id' => $params['airline_id'],
                        'flight_sector_id' => 0,
                        'departure_airport_id' => $departure_airport_id,
                        'arrival_airport_id' => $arrival_airport_id,
                        'created_at' => Carbon::now()->toDateTimeString(),
                        'updated_at' => Carbon::now()->toDateTimeString(),
                    ]);
                }
            //Flight Number


            // $flight_exist = Flight::where([
            //     'flight_info'   =>  $flight_info,
            //     'departure_airport_id'  =>  $departure_airport_id,
            //     'arrival_airport_id'    =>  $arrival_airport_id,
            //     'airline_id'            =>  $params['airline_id'],
            //     'flight_datetime'       =>  $date.' 00:00:00',
            // ])->exists();
            // if (!$flight_exist) {

                $scheduled_departure_time = Carbon::parse($date . ' ' . trim($departure_time));
                $scheduled_arrival_time = Carbon::parse($date . ' ' . trim($arrival_time));

                $c_scheduled_departure_time = Carbon::parse($scheduled_departure_time);
                $c_scheduled_arrival_time = Carbon::parse($scheduled_arrival_time);

                // Adjust departure time based on timezone offset
                    // if ($params['departure'] != "LON") {
                        $toTimezone = 'UTC';       // Destination timezone
                        $convertedTime = $this->convertTimezone($c_scheduled_departure_time, $departure_tz_database_time_zone, $toTimezone);
                        $c_scheduled_departure_time = Carbon::parse($convertedTime);
                    // }
                    $c_scheduled_departure_time = $c_scheduled_departure_time->toDateTimeString();
                    /*if ($params['departure'] != "LON") {
                        $toTimezone = 'UTC';       // Destination timezone
                        $convertedTime = $this->convertTimezone($scheduled_departure_time, $departure_tz_database_time_zone, $toTimezone);
                        $scheduled_departure_time = Carbon::parse($convertedTime);
                    }*/
                    $scheduled_departure_time = $scheduled_departure_time->toDateTimeString();
                // Adjust departure time based on timezone offset

                // Adjust arrival time based on timezone offset
                    // if ($params['arrival'] != "LON") {
                        $toTimezone = 'UTC';       // Destination timezone
                        $convertedTime = $this->convertTimezone($c_scheduled_arrival_time, $arrival_tz_database_time_zone, $toTimezone);
                        $c_scheduled_arrival_time = Carbon::parse($convertedTime);
                    // }
                // Adjust arrival time based on timezone offset

                if (!empty($next_day)) {
                    $scheduled_arrival_time->addDay();
                    $c_scheduled_arrival_time->addDay();
                }
                $scheduled_arrival_time = $scheduled_arrival_time->toDateTimeString();
                $c_scheduled_arrival_time = $c_scheduled_arrival_time->toDateTimeString();

                $flights[]  =   [
                    'master_id'             =>  $master_id,
                    'flight_info'           =>  $flight_info,
                    'departure_airport_id'  =>  $departure_airport_id,
                    'arrival_airport_id'    =>  $arrival_airport_id,
                    'airline_id'            =>  $params['airline_id'],
                    'aircraft_type_id'      =>  $aircraft_type_id,
                    'scheduled_departure_time'  =>  $c_scheduled_departure_time,
                    'scheduled_arrival_time'  =>  $c_scheduled_arrival_time,
                    'pr_scheduled_departure_time'   =>  $scheduled_departure_time,
                    'pr_scheduled_arrival_time' =>  $scheduled_arrival_time,
                    'flight_day'            =>  Carbon::parse($c_scheduled_departure_time)->day,
                    'flight_datetime'       =>  Carbon::parse($c_scheduled_departure_time)->format('Y-m-d').' 00:00:00',
                    'std'   =>  $c_scheduled_departure_time,
                    'sta'   =>  $c_scheduled_arrival_time,
                    'departure_airport' =>  $departure_airport,
                    'arrival_airport' =>  $arrival_airport,
                    'ac_type' =>  $ac_type,
                ];

            // }
        }

        return response()->json(['flights' => $flights,'scrapper_hits' => $c]);
    }

    /*public function prScrapperSubmit(Request $request)
    {
        $from_date  =   $request->from_date;
        $to_date    =   $request->to_date;

        $airline = "";
        $airline_id =   $request->airline_id;
        $getAirline     =   Airline::select('id','iata')->where('id',$airline_id)->first();
        if (!empty($getAirline)) {
            $airline    =   $getAirline->iata;
        }


        $arrival                =   "";
        $arrival_timezone       =   0;
        $arrival_airport_id     =   0;
        if ($request->arrival == "LON") {
            $arrival    =   $request->arrival;
        } else {
            $arrival_airport_id     =   $request->arrival;
            $getArrivalAirport = Airport::select('id','iata_code','timezone')->where('id',$arrival_airport_id)->first();
            if (!empty($getArrivalAirport)) {
                $arrival    =   $getArrivalAirport->iata_code;
                $arrival_timezone = $getArrivalAirport->timezone;
            }
        }

        $departure              =   "";
        $departure_timezone     =   0;
        $departure_airport_id   =   0;
        if ($request->departure == "LON") {
            $departure    =   $request->departure;
        } else {
            $departure_airport_id     =   $request->departure;
            $getDepAirport = Airport::select('id','iata_code','timezone')->where('id',$departure_airport_id)->first();
            if (!empty($getDepAirport)) {
                $departure    =   $getDepAirport->iata_code;
                $departure_timezone = $getDepAirport->timezone;
            }
        }


        $params     =   [
            'airline_id'    =>  $airline_id,
            'departure_airport_id' => $departure_airport_id,
            'arrival_airport_id' => $arrival_airport_id,
            'arrival_timezone'    =>  $arrival_timezone,
            'departure_timezone'    =>  $departure_timezone,
            'departure' =>  $departure,
            'arrival'   =>  $arrival,
            'lcy_id'    =>  499,
            'lcy_timezone'  => 0.00,
            'lhr_id'    =>  503,
            'lhr_timezone'  =>  0.00,
        ];

        $from_date = Carbon::createFromFormat('Y-m-d', $from_date)->format('m/d/Y');
        $to_date = Carbon::createFromFormat('Y-m-d', $to_date)->format('m/d/Y');

        $period = CarbonPeriod::create(
            Carbon::createFromFormat('m/d/Y', $from_date),
            Carbon::createFromFormat('m/d/Y', $to_date)
        );
        $flights =  [];
        $client = new Client();
        foreach ($period as $date) {
            $p_date = $date->format('m/d/Y');
            $params['date'] =   $date->format('Y-m-d');
            $postData = [
                "departure" => $departure,
                "arrival" => $arrival,
                "date" => $p_date,
                "sortby" => "departure",
                "airline" => $airline,
                "time" => "ANY",
                "stops" => "nonstop",
                "via" => "",
                "specific_date" => "Y",
                "codeshare" => "N",
                "interline" => "N",
                "source_type" => "Desktop",
                "source_url" => "https://www.passrider.com:443/reservations/advanced-search/",
                "is_premium" => false,
                "user_email" => "",
                "form_id" => "flight-search",
                "ak_bib" => 1742153592689,
                "ak_bfs" => 1742153628730,
                "ak_bkpc" => 7,
                "ak_bkp" => "101,133;111;82,64;103,129;98;101,37;91,4724;",
                "ak_bmc" => "77;219,4519;10598,-219;92,591;84,2788;110,362;101,9932;90,5077;95,618;101,338;94,371;92,947;",
                "ak_bmcc" => 12,
                "ak_bmk" => 0,
                "ak_bck"=> 0,
                "ak_bmmc" => 12,
                "ak_btmc" => 0,
                "ak_bsc" => 6,
                "ak_bte" => "",
                "ak_btec" => 0,
                "ak_bmm" => "2576,1456;931,1419;642,82;81,81;471,20;1090,9;2420,6;21,2;113,2;96,19;2329,238;2882,279;",
                "ak_bib" => 1742153592689,
                "ak_bfs" => 1742153642313,
                "ak_bkpc" => 7,
                "ak_bkp" => "101,133;111;82,64;103,129;98;101,37;91,4724;",
                "ak_bmc" => "77;219,4519;10598,-219;92,591;84,2788;110,362;101,9932;90,5077;95,618;101,338;94,371;92,947;68,13516;",
                "ak_bmcc" => 13,
                "ak_bmk" => 0,
                "ak_bck" => 0,
                "ak_bmmc"=> 19,
                "ak_btmc" => 0,
                "ak_bsc" => 10,
                "ak_bte" => "",
                "ak_btec" => 0,
                "ak_bmm" => "2576,1456;931,1419;642,82;81,81;471,20;1090,9;2420,6;21,2;113,2;96,19;2329,238;2882,279;1842,385;262,47;31,1977;192,2976;230,953;271,365;114,2454;"
            ];
            $headers = [
                'Content-Type' => 'application/x-www-form-urlencoded'
            ];
            try {
                $client_response = $client->post("https://www.passrider.com/wp-content/plugins/passrider-flight-schedule/results.php", [
                    'headers' => $headers,
                    'form_params' => $postData
                ]);

                $htmlContent = $client_response->getBody()->getContents();
                $crawler = new Crawler($htmlContent);

                $newFlights = $crawler->filter('#pfs-flight-results tr')->each(function ($node) use($params) {
                    $columns = $node->filter('td');
                    if ($columns->count() < 5) {
                        return null;
                    }
                    $airline    =   trim($columns->eq(4)->text());
                    $parts = explode("/", $airline);

                    $flight_info = trim($parts[0], '*')??"";
                    if (!empty($flight_info)) {
                        $flight_info = preg_replace('/^(.{2})/', '$1 ', $flight_info);
                    }
                    $aircraft_type = $parts[1]??"";
                    $ac_type = $aircraft_type;

                    $departure  =   trim($columns->eq(0)->text());
                    $departureParts = explode(' ',$departure);
                    $departure_airport  =   trim($departureParts[0])??"";
                    $departure_time     =   $departureParts[1]??"";

                    $arrival  =   trim($columns->eq(1)->text());
                    $next_day = "";
                    if (str_contains($arrival, 'Next Day')) {
                        $next_day = "Next Day";
                        $arrival = str_replace("Next Day", "", $arrival);
                        $arrival = trim($arrival);
                    }

                    $arrivalParts = explode(' ',$arrival);
                    $arrival_airport  =   trim($arrivalParts[0])??"";
                    $arrival_time     =   $arrivalParts[1]??"";

                    //Aircraft Type
                        $aircraft_type_id   =   0;
                        if (!empty($aircraft_type)) {
                            $master_aircraft_type = MasterAircraftType::select('id','name','iata','icao')->where('iata',trim($aircraft_type))->first();
                            if (!empty($master_aircraft_type)) {
                                $aircraft_type = AircraftType::where(['iata_name' => $master_aircraft_type->iata,'airline_id' => $params['airline_id']])->first();
                                if (!empty($aircraft_type)) {
                                    $aircraft_type_id   =   $aircraft_type->id;
                                } else {
                                    $aircraft_type = AircraftType::create([
                                        'name'  =>  $master_aircraft_type->name,
                                        'airline_id'    =>  $params['airline_id'],
                                        'aircraft_type_master_id' =>    $master_aircraft_type->id,
                                        'iata_name' =>  $master_aircraft_type->iata,
                                        'icao' =>   $master_aircraft_type->icao,
                                    ]);
                                    if (!empty($aircraft_type)) {
                                        $aircraft_type_id   =   $aircraft_type->id;
                                    }
                                }
                            } else {
                                $master_aircraft_type = MasterAircraftType::create([
                                    'iata'  =>  trim($aircraft_type)
                                ]);
                                if (!empty($master_aircraft_type)) {
                                   $aircraft_type = AircraftType::where(['iata_name' => $master_aircraft_type->iata,'airline_id' => $params['airline_id']])->first();
                                    if (!empty($aircraft_type)) {
                                        $aircraft_type_id   =   $aircraft_type->id;
                                    } else {
                                        $aircraft_type = AircraftType::create([
                                            'airline_id'    =>  $params['airline_id'],
                                            'aircraft_type_master_id' =>    $master_aircraft_type->id,
                                            'iata_name' =>  $master_aircraft_type->iata,
                                        ]);
                                        if (!empty($aircraft_type)) {
                                            $aircraft_type_id   =   $aircraft_type->id;
                                        }
                                    }
                                }
                            }
                        }
                    //Aircraft Type

                    $departure_airport_id   =   0;
                    if ($params['departure'] == "LON") {
                        if ($departure_airport == "LCY") {
                            $departure_airport_id = $params['lcy_id'];
                        } elseif ($departure_airport == "LHR") {
                            $departure_airport_id = $params['lhr_id'];
                        }
                    } else {
                        $departure_airport_id   =   $params['departure_airport_id'];
                    }

                    $arrival_airport_id   =   0;
                    if ($params['arrival'] == "LON") {
                        if ($arrival_airport == "LCY") {
                            $arrival_airport_id = $params['lcy_id'];
                        } elseif ($arrival_airport == "LHR") {
                            $arrival_airport_id = $params['lhr_id'];
                        }
                    } else {
                        $arrival_airport_id     =   $params['arrival_airport_id'];
                    }

                    //Flight Number
                        $master_id  =   0;
                        $flight_number = FlightNumber::where('flight_info', $flight_info)
                            ->where(['airline_id' => $params['airline_id'],'departure_airport_id'=>$departure_airport_id,'arrival_airport_id'=>$arrival_airport_id])
                            ->first();
                        if (!empty($flight_number)) {
                            $master_id =    $flight_number->id;
                        } else {
                            $master_id =  FlightNumber::insertGetId([
                                'flight_info' => $flight_info,
                                'airline_id' => $params['airline_id'],
                                'flight_sector_id' => 0,
                                'departure_airport_id' => $departure_airport_id,
                                'arrival_airport_id' => $arrival_airport_id,
                                'created_at' => Carbon::now()->toDateTimeString(),
                                'updated_at' => Carbon::now()->toDateTimeString(),
                            ]);
                        }
                    //Flight Number

                    $flight_exist = Flight::where([
                        'flight_info'   =>  $flight_info,
                        'departure_airport_id'  =>  $departure_airport_id,
                        'arrival_airport_id'    =>  $arrival_airport_id,
                        'airline_id'            =>  $params['airline_id'],
                        'flight_datetime'       =>  $params['date'].' 00:00:00',
                    ])->exists();
                    if (!$flight_exist) {
                        $scheduled_departure_time = Carbon::parse($params['date'] . ' ' . trim($departure_time));
                        $scheduled_arrival_time = Carbon::parse($params['date'] . ' ' . trim($arrival_time));

                        // Adjust departure time based on timezone offset
                            if ($params['departure'] != "LON") {
                                if ($params['departure_timezone'] > 0) {
                                    $time_1 = $params['departure_timezone'];
                                    $hours_1 = (int) $time_1;
                                    $minutes_1 = ($time_1 - $hours_1) * 60;

                                    $scheduled_departure_time->subHours($hours_1)->subMinutes($minutes_1);
                                } elseif ($params['departure_timezone'] < 0) {
                                    $time_1 = abs($params['departure_timezone']);
                                    $hours_1 = (int) $time_1;
                                    $minutes_1 = ($time_1 - $hours_1) * 60;

                                    $scheduled_departure_time->addHours($hours_1)->addMinutes($minutes_1);
                                }
                            }
                            $scheduled_departure_time = $scheduled_departure_time->toDateTimeString();
                        // Adjust departure time based on timezone offset

                        // Adjust arrival time based on timezone offset
                            if ($params['arrival'] != "LON") {
                                if ($params['arrival_timezone'] > 0) {
                                    $time = $params['arrival_timezone'];
                                    $hours = (int) $time; // Extracts 5 hours
                                    $minutes = ($time - $hours) * 60; // Converts 0.50 to minutes

                                    $scheduled_arrival_time->subHours($hours)->subMinutes($minutes);
                                } elseif ($params['arrival_timezone'] < 0) {
                                    $time = abs($params['arrival_timezone']);
                                    $hours = (int) $time;
                                    $minutes = ($time - $hours) * 60;

                                    $scheduled_arrival_time->addHours($hours)->addMinutes($minutes);
                                }
                            }
                        // Adjust arrival time based on timezone offset

                        if (!empty($next_day)) {
                            $scheduled_arrival_time->addDay();
                        }
                        $scheduled_arrival_time = $scheduled_arrival_time->toDateTimeString();

                        $flight = [
                            'master_id'             =>  $master_id,
                            'flight_info'           =>  $flight_info,
                            'departure_airport_id'  =>  $departure_airport_id,
                            'arrival_airport_id'    =>  $arrival_airport_id,
                            'airline_id'            =>  $params['airline_id'],
                            'aircraft_type_id'      =>  $aircraft_type_id,
                            'scheduled_departure_time'  =>  $scheduled_departure_time,
                            'scheduled_arrival_time'  =>  $scheduled_arrival_time,
                            'flight_day'            =>  Carbon::parse($params['date'])->day,
                            'flight_datetime'       =>  $params['date'].' 00:00:00',
                            'std'   =>  $scheduled_departure_time,
                            'sta'   =>  $scheduled_arrival_time,
                            'departure_airport' =>  $departure_airport,
                            'arrival_airport' =>  $arrival_airport,
                            'ac_type' =>  $ac_type,
                        ];

                        return $flight;
                    }
                });
                $newFlights = array_filter($newFlights);
                $flights = array_merge($flights, array_filter($newFlights));
            } catch (\Exception $e) {
                echo "Error: " . $e->getMessage();
            }

        }

        if (count($flights) > 0) {
            // $flight = [
            //     'master_id'             =>  $master_id,
            //     'flight_info'           =>  $flight_info,
            //     'departure_airport_id'  =>  $departure_airport_id,
            //     'arrival_airport_id'    =>  $arrival_airport_id,
            //     'airline_id'            =>  $params['airline_id'],
            //     'aircraft_type_id'      =>  $aircraft_type_id,
            //     'scheduled_departure_time'  =>  $scheduled_departure_time,
            //     'scheduled_arrival_time'  =>  $scheduled_arrival_time,
            //     'flight_day'            =>  Carbon::parse($params['date'])->day,
            //     'flight_datetime'       =>  $params['date'].' 00:00:00',
            //     'std'   =>  $scheduled_departure_time,
            //     'sta'   =>  $scheduled_arrival_time,
            // ];
            // $result = Flight::insertOrIgnore($flights);
            // Flasher::addSuccess('Total Flights '.$result);
            return response()->json($flights);
        } else {
            // Flasher::addError('No record found.');
            return response()->json(['error' => 'No record found.'], 200);
        }

        return $flights;
    }*/

    public function prScrapperSave(Request $request)
    {
        $h_airports = Cache::remember('h_airports', 3600, function () {
            return Airport::where('handling_airport', 1)->pluck('id')->toArray();
        });

        $flights = $request->flights; // Get all request data
        $chk_airline = $request->chk_airline;

        if (is_string($flights)) {
            $flights = json_decode($flights, true);
        }
        $insertCount = 0;
        $updateCount = 0;

        $flightsToInsert = [];
        $flightsToUpdate = [];
        $sequencesToInsert = [];

        foreach ($flights as $flight) {
            $flight_info = $flight['flight_info'];
            if (!empty($chk_airline) && (isset($flight['checked']) && $flight['checked'] == true) ) {
                $e_flight_info = explode(" ", $flight_info);
                $flight_info = $chk_airline.' '.$e_flight_info[1];
            }
            
            $departure_airport_id = $flight['departure_airport_id'];
            $arrival_airport_id = $flight['arrival_airport_id'];
            $flight_exist = Flight::where(function ($query) use ($flight, $flight_info) {
                    $query->where('flight_info', $flight['flight_info'])
                          ->orWhere('flight_info', $flight_info);
                })
                ->where('airline_id', $flight['airline_id'])
                // ->where('departure_airport_id', $flight['departure_airport_id'])
                // ->where('arrival_airport_id', $flight['arrival_airport_id'])
                ->whereDate('scheduled_departure_time', Carbon::parse($flight['flight_datetime'])->toDateString())
                ->where(function ($q) use ($departure_airport_id) {
                    $q->whereIn('departure_airport_id', [$departure_airport_id, 0])
                      ->orWhereNull('departure_airport_id');
                })
                ->where(function ($q) use ($arrival_airport_id) {
                    $q->whereIn('arrival_airport_id', [$arrival_airport_id, 0])
                      ->orWhereNull('arrival_airport_id');
                })
                ->first();

            $flight_identifier = preg_replace('/\s+/', '', $flight_info).'/'.$flight['flight_day'];

            if (empty($flight_exist)) {
                $flight_record = [
                    'master_id'             =>  $flight['master_id'],
                    'flight_info'           =>  $flight_info,
                    'flight_identifier'     =>  $flight_identifier,
                    'departure_airport_id'  =>  $flight['departure_airport_id'],
                    'arrival_airport_id'    =>  $flight['arrival_airport_id'],
                    'airline_id'            =>  $flight['airline_id'],
                    'aircraft_type_id'      =>  $flight['aircraft_type_id'],
                    'scheduled_departure_time'  =>  $flight['scheduled_departure_time'],
                    'scheduled_arrival_time'  =>  $flight['scheduled_arrival_time'],
                    'flight_day'            =>  $flight['flight_day'],
                    'flight_datetime'       =>  $flight['flight_datetime'],
                    'std'   =>  $flight['scheduled_departure_time'],
                    'sta'   =>  $flight['scheduled_arrival_time'],

                    'pr_std' => $flight['pr_scheduled_departure_time'],
                    'pr_sta' => $flight['pr_scheduled_arrival_time'],
                    'creation_source' => 'FLT SCH - Schedule',
                    'created_at'    =>  now(),
                    'updated_at'    =>  now(),
                ];
                $flightsToInsert[]  =   $flight_record;
                /*$id = Flight::insertGetId($flight_record);
                if ($id) {
                    $flight_record['id']    =   $id;
                    \App\Models\Admin\FlightDataApiResponse::create([
                        'flight_id' =>  $id,
                        'flight_info' => $flight_record['flight_info'],
                        'api_response'  =>  json_encode($flight_record),
                        'call_function' =>  'prScrapperSave',
                        'type' => 'RP',
                    ]);
                    $insertCount++;
                }*/
                // $bulkInsertData[] = $flight_record;
            } else {
                $flight_record = [
                    'id'                        =>  $flight_exist->id,
                    'master_id'                 =>  $flight['master_id'],
                    'flight_info'               =>  $flight_info,
                    'flight_identifier'         =>  $flight_identifier,
                    'departure_airport_id'      =>  $flight['departure_airport_id'],
                    'arrival_airport_id'        =>  $flight['arrival_airport_id'],
                    'airline_id'                =>  $flight['airline_id'],
                    'aircraft_type_id'          =>  $flight['aircraft_type_id'],
                    'scheduled_departure_time'  =>  $flight['scheduled_departure_time'],
                    'scheduled_arrival_time'    =>  $flight['scheduled_arrival_time'],
                    'flight_day'                =>  $flight['flight_day'],
                    'flight_datetime'           =>  $flight['flight_datetime'],
                    'std'                       =>  $flight['scheduled_departure_time'],
                    'sta'                       =>  $flight['scheduled_arrival_time'],

                    'pr_std'                    =>  $flight['pr_scheduled_departure_time'],
                    'pr_sta'                    =>  $flight['pr_scheduled_arrival_time'],

                    'updated_at'                =>  now(),
                ];
                $flightsToUpdate[] = $flight_record;
                /*$result = $flight_exist->update($flight_record);
                if ($result) {
                    \App\Models\Admin\FlightDataApiResponse::create([
                        'flight_id' =>  $flight_exist->id,
                        'flight_info' => $flight_record['flight_info'],
                        'api_response'  =>  json_encode($flight_record),
                        'call_function' =>  'prScrapperSave',
                        'type' => 'RP',
                    ]);
                    $updateCount++;
                }*/
            }
        }
        
        // ✅ bulk insert flights
        if (!empty($flightsToInsert)) {
            Flight::insert($flightsToInsert);
            $insertCount = count($flightsToInsert);

            // nayi flights ke IDs nikalni hongi sequences banane ke liye
            $newFlights = Flight::whereIn('flight_info', array_column($flightsToInsert, 'flight_info'))
                    ->whereIn('flight_datetime', array_column($flightsToInsert, 'flight_datetime'))
                    ->whereIn('flight_identifier', array_column($flightsToInsert, 'flight_identifier'))
                    ->whereIn('flight_day', array_column($flightsToInsert, 'flight_day'))
                    ->whereIn('creation_source', array_column($flightsToInsert, 'creation_source'))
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
                    'row'                      => isset($flightSequence) ? $flightSequence->row + 1: 0,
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
                    'aircraft_type_id', 'departure_airport_id', 'arrival_airport_id',
                    'flight_datetime','flight_day','flight_identifier', 'scheduled_departure_time', 'scheduled_arrival_time','std', 'sta','updated_at'
                ]
            );
            $updateCount = count($flightsToUpdate);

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
                        'row'                      => isset($flightSequence) ? $flightSequence->row + 1: 0,
                        'column'                   => isset($flightSequence) ? $flightSequence->column + 1 : 0,
                        'created_at'               => now(),
                        'updated_at'               => now(),
                    ];
                }
            }

            // ✅ Bulk update existing sequences
            if (!empty($sequencesToUpdate)) {
                foreach ($sequencesToUpdate as $seqUpdate) {
                    FlightSequences::where('id', $seqUpdate['id'])->update([
                        'airline_id'               => $seqUpdate['airline_id'],
                        'flight_date'              => $seqUpdate['flight_date'],
                        'flight_day'               => $seqUpdate['flight_day'],
                        'flight_info'              => $seqUpdate['flight_info'],
                        'scheduled_departure_time' => $seqUpdate['scheduled_departure_time'],
                        'scheduled_arrival_time'   => $seqUpdate['scheduled_arrival_time'],
                        'arrival_airport_id'       => $seqUpdate['arrival_airport_id'],
                        'departure_airport_id'     => $seqUpdate['departure_airport_id'],
                        'aircraft_type_id'         => $seqUpdate['aircraft_type_id'],
                        'updated_at'               => $seqUpdate['updated_at'],
                    ]);
                }
            }

            // ✅ Bulk insert new sequences
            if (!empty($sequencesToInsert)) {
                FlightSequences::insert($sequencesToInsert);
            }

        }
        // $startDate = Carbon::now()->format('Y-m-d');
        // $endDate = Carbon::now()->addDays(8)->format('Y-m-d');
        // dispatch(new \App\Jobs\UpdateFutureFlightJob($startDate, $endDate))->onQueue('update-future-flights');
                    
        Flasher::addSuccess('Total Create Flights '.$insertCount.'. Total Update Flights '.$updateCount);
        return response()->json('Total Create Flights '.$insertCount.'. Total Update Flights '.$updateCount);
    }

	public function getFlight(Request $request)
	{
        $flight = Flight::where('scrapper_failed', 0)
            ->whereNotNull('airline_id')
            ->where(function ($query) {
                $query->whereIn('departure_airport_id', ['', 0, null])
                      ->orWhereIn('arrival_airport_id', ['', 0, null])
                      ->orWhereNull('std')
                      ->orWhereNull('abn')
                      ->orWhereNull('sta')
                      ->orWhereNull('tdn');
            })
            ->whereBetween('scheduled_arrival_time', [
                Carbon::yesterday()->startOfDay()->toDateTimeString(),  // Yesterday 00:00:00
                // Carbon::now()->endOfDay()->toDateTimeString()           // Today 23:59:59
                Carbon::tomorrow()->endOfDay()->toDateTimeString()
            ])
            // ->where('scheduled_arrival_time', '>=', Carbon::now()->subDay()->toDateTimeString())
            ->whereDoesntHave('sector_ldm')
            ->orderBy('scheduled_departure_time', 'ASC')
            ->first();

        return response()->json($flight);
	}

    public function getFlight3Hours(Request $request)
    {
        $currentDateTime = Carbon::now();

        // Calculate the time 3 hours from now
        $threeHoursFromNow = $currentDateTime->copy()->addHours(3);

        // Query flights within the next 3 hours
        $flight = Flight::whereBetween('scheduled_departure_time', [$currentDateTime, $threeHoursFromNow])
            ->where('sdt_three_hours',0)
            ->first();

        return response()->json($flight);
    }

    public function getFlight1Hour(Request $request)
    {
        $currentDateTime = Carbon::now();

        $thirtyMinutesNow = $currentDateTime->copy()->addMinutes(30);

        $flight = Flight::whereBetween('scheduled_departure_time', [$currentDateTime, $thirtyMinutesNow])
            ->where('sdt_one_hour',0)
            ->first();

        return response()->json($flight);

    }

    public function getFlight7DaysCreation(Request $request)
    {
        $h_airports = Airport::where('handling_airport', 1)
            ->orderBy('iata_code', 'ASC')
            ->pluck('id')
            ->toArray();

        $startDate = Carbon::today()->subDays(6);
        $endDate = Carbon::today()->subDay();

        $flight = Flight::select(
            'id',
            'airline_id',
            'master_id',
            'flight_day',
            'flight_datetime',
            'flight_info',
            'scheduled_departure_time',
            'scheduled_arrival_time',
            'departure_airport_id',
            'arrival_airport_id',
            'aircraft_id',
            'aircraft_type_id',
            'created_at'
        )
            ->whereNotNull('airline_id')
            ->whereBetween('flight_datetime', [$startDate, $endDate])

            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->where('c_next_week', 0)
            ->where('status', 'Active')
            ->orderBy('scheduled_departure_time', 'ASC')
            ->first();
        if (!empty($flight)) {
            $givenDate = Carbon::parse($flight->flight_datetime); // Example given date
            $nextDate = $givenDate->copy()->addWeek(); // Get the same day in the next week

            $exist_flight = Flight::where('flight_datetime', $nextDate->toDateTimeString())
                ->where('flight_info', $flight->flight_info)
                ->where('master_id', $flight->master_id)
                ->exists();
            if (!$exist_flight) {
                return response()->json($flight);
            } else {
                $flight->update(['c_next_week' => 3]);
            }
        }
    }

    public function flightCreation7Days(Request $request)
    {
        $result     =   $request->all();
        if (isset($result) && count($result) > 0) {
            $call_function  =   $result['call_function'];
            $flight   =   Flight::where('id',$result['flight_id'])->first();

            if (isset($result['result_failed'])) {
                $flight->update(['c_next_week' => 2]);
                return;
            }

            Log::info("flightCreation7Days record: ".json_encode($result));

            $flight_info = strtolower(str_replace([' ', '-'], '', $flight->flight_info));

            $my_time = Carbon::now('UTC');
            $time = $my_time->toDateTimeString();
            $message_datetime = $time;
            $message_id = '000';
            $message_subject = 'scrapper entry';
            $message_source = 'scrapper';
            $message_received = $time;
            $message_body = "CRF\n" . $flight_info;

            $message_type = IMAPMsgs::getMsgType($message_body);
            if (empty($message_type)) {
                $message_type = Str::before($message_body, "\n");
            }
            if (IMAPMsgs::where(['message' => $message_body])->whereDate('received_datetime', $my_time->format('Y-m-d'))->count() == 0) {
                $new_message = IMAPMsgs::create([
                    'message_type' => trim($message_type),
                    'message_no' => $message_id,
                    'message' => $message_body,
                    'source' => $message_source,
                    'subject' => $message_subject,
                    'attachment' => "",
                    'received_datetime' => $message_received,
                    'created_at' => Carbon::now('UTC')->toDateTimeString(),
                ]);
                createFlightSchedule($new_message);
            }

            $givenDate = Carbon::parse($flight->flight_datetime); // Example given date
            $nextDate = $givenDate->copy()->addWeek(); // Get the same day in the next week

            Log::info("New flight create flightCreation7Days : " . $flight->flight_datetime . "==" . $nextDate->toDateTimeString() . '==' . $flight->flight_info);
            $flight->update(['c_next_week' => 1]);
        }
    }

	public function updateFlight(Request $request)
	{
		$result 	=	$request->all();
		if (isset($result) && count($result) > 0) {

            $call_function  =   $result['call_function'];
            $flag           =   $result['flag'];
            $status         =   $result['status'];

			Log::info("Update flight ".json_encode($result));
			$flight_q 	=	Flight::where('id',$result['flight_id'])->first();

			if (isset($result['result_failed'])) {
				$flight_q->update([$flag => $status]);
				return;
			}

			$flight_id 	=	$result['flight_id'];
			$update_data    = [];
	        $history_data   = [];
            $departure_airport_id   =   0;
            $arrival_airport_id     =   0;
            $da_timezone   =   "";
            $aa_timezone   =   "";

            $departure_airport  = Airport::where('iata_code',$result['from'])
                ->orWhere('icao_code',$result['from'])
                ->first();
            if (!empty($departure_airport)) {
                $departure_airport_id   =   $departure_airport->id;
                $da_timezone            =   $departure_airport->timezone;
            }
            $arrival_airport = Airport::where('iata_code',$result['to'])
                                ->orWhere('icao_code',$result['to'])
                                ->first();
            if (!empty($arrival_airport)) {
                $arrival_airport_id   =   $arrival_airport->id;
                $aa_timezone          =   $arrival_airport->timezone;
            }

            if(!empty($flight_q->departure_airport_id) && $flight_q->departure_airport_id ===  $arrival_airport_id) {
                if ($call_function == "UpdateMissingData") {
                    $flight_q->update(['scrapper_failed' => 3]);
                } elseif ($call_function == "UpdateFlightSTDThreeHoursData") {
                    $flight_q->update(['sdt_three_hours' => 3]);
                } elseif ($call_function == "UpdateFlightSTDOneHourData") {
                    $flight_q->update(['sdt_one_hour' => 3]);
                }
                return;
            }

            if(!empty($flight_q->arrival_airport_id) && $flight_q->arrival_airport_id ===  $departure_airport_id) {
                if ($call_function == "UpdateMissingData") {
                    $flight_q->update(['scrapper_failed' => 3]);
                } elseif ($call_function == "UpdateFlightSTDThreeHoursData") {
                    $flight_q->update(['sdt_three_hours' => 3]);
                } elseif ($call_function == "UpdateFlightSTDOneHourData") {
                    $flight_q->update(['sdt_one_hour' => 3]);
                }
                return;
            }

            if(!empty($result['aircraft_reg']) and $result['aircraft_reg'] == $result['aircraft']) {
                $result['aircraft_reg'] = "";
            }

            if (!empty($departure_airport_id) && empty($flight_q->departure_airport_id)) {
                $update_data['departure_airport_id'] = $departure_airport_id;
                $history_data['departure_airport_id'] = $departure_airport_id;
                $history_data['old_departure_airport_id'] = $flight_q->departure_airport_id;
            }

            if (!empty($arrival_airport_id) && empty($flight_q->arrival_airport_id)) {
                $update_data['arrival_airport_id'] = $arrival_airport_id;
                $history_data['arrival_airport_id'] = $departure_airport_id;
                $history_data['old_arrival_airport_id'] = $flight_q->arrival_airport_id;
            }

            //if (!empty($departure_airport_id) || !empty($arrival_airport_id)) {
                __get_flight_number($flight_q);
            //}

            $std    =   $result['std'];
            $abn    =   $result['abn'];
            $sta    =   $result['sta'];
            $tdn    =   $result['tdn'];

            if (!empty($tdn) && Str::contains($tdn, ['Diverted to'])) {
                $tdn = '';
            }

            if(!empty($tdn) && $tdn === "cancelled") {
                $tdn                                = "";
                $update_data['status']              = 'Cancelled';
                $update_data['cancellation_reason'] = 'By Crawler';

                $history_data['status'] = 'Cancelled';
                $history_data['cancellation_reason'] = 'By Crawler';
                $history_data['old_status'] = $flight_q->status;
                $history_data['old_cancellation_reason'] = $flight_q->cancellation_reason;
            }

            if ($call_function == "UpdateMissingData") {
                if (!empty($std) && $std != "—" && ($flight_q->std === "" || $flight_q->std === null)) {
                    $update_data['std'] = $result['date']." ".$std;
                    if($flight_q->created_by_email === 0){
                        $update_data['created_by_email'] = 13;
                    }else if($flight_q->created_by_email === 1){
                        $update_data['created_by_email'] = 13;
                    }
                    $history_data['std'] = $result['date']." ".$std;
                    $history_data['old_std'] = $flight_q->std;
                }
            } else {
                if (!empty($std)) {
                    $update_data['std'] = $result['date'] . " " . $std;

                    $history_data['std'] = $result['date'] . " " . $std;
                    $history_data['old_std'] = $flight_q->std;
                }
            }

            if (!empty($abn) && $abn != "—" && ($flight_q->abn === "" || $flight_q->abn === null)) {
                $abn = $result['date']." ".$abn;
                $update_data['abn'] = $abn;
                $update_data['scheduled_departure_time'] = $abn;

                $history_data['abn'] = $abn;
                $history_data['old_abn'] = $flight_q->abn;
                $history_data['scheduled_departure_time'] = $abn;
                $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
            }

            if ($call_function == "UpdateMissingData") {
                if (!empty($sta) && $sta != "—" && ($flight_q->sta === "" || $flight_q->sta === null)) {
                    $update_data['sta'] = $result['date']." ".$sta;

                    $history_data['sta'] = $result['date']." ".$sta;
                    $history_data['old_sta'] = $flight_q->sta;
                }
            } else {
                if (!empty($sta) && $sta != "—") {
                    $update_data['sta'] = $result['date'] . " " . $sta;

                    $history_data['sta'] = $result['date'] . " " . $sta;
                    $history_data['old_sta'] = $flight_q->sta;
                }
            }

            if (!empty($tdn) && $tdn != "—" && ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                $tdn = $result['date']." ".$tdn;
                $update_data['tdn'] = $tdn;
                $update_data['scheduled_arrival_time'] = $tdn;

                $history_data['tdn'] = $tdn;
                $history_data['old_tdn'] = $flight_q->tdn;
                $history_data['scheduled_arrival_time'] = $tdn;
                $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
            }

            $aircraft = "";

            if(empty($flight_q->aircraft_id) && !empty($result['aircraft_reg'])) {
                $aircraft = registerAircraft(str_replace('-','',$result['aircraft_reg']), $flight_q->airline_id);
                if($aircraft && !empty($aircraft->id) ) {
                    $update_data['aircraft_id'] = $aircraft->id;

                    $history_data['aircraft_id'] = $aircraft->id;
                    $history_data['old_aircraft_id'] = $flight_q->airline_id;
                    $history_data['is_processed'] = 0;
                }
            }

            if (isset($result['hex'])) {
                $update_data['hex'] = $result['hex'];
                $history_data['hex'] = $result['hex'];
                $history_data['old_hex'] = $flight_q->hex;
                if (!empty($aircraft)) {
                    $aircraft->update(['hex_code' => $result['hex']]);
                }
            }

            if(!empty($result['aircraft'])) {
                $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
                                ->where(function($q) use ($result){
                                    $q->where('icao', $result['aircraft'])
                                    ->orWhere('iata_name', $result['aircraft']);
                                })
                                ->first();
                if($aircraft_type) {
                    $update_data['aircraft_type_id'] = $aircraft_type->id;

                    $history_data['aircraft_type_id'] = $aircraft_type->id;
                    $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                }else {
                    $aircraft_type = AircraftType::create([
                        'airline_id'    => $flight_q->airline_id,
                        'icao'          => $result['aircraft'],
                    ]);
                    $update_data['aircraft_type_id'] = $aircraft_type->id;

                    $history_data['aircraft_type_id'] = $aircraft_type->id;
                    $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                }

                if (!empty($aircraft_type) && !empty($aircraft) && (empty($aircraft->aircraft_type_id) || is_null($aircraft->aircraft_type_id))) {
                    $aircraft->update(['aircraft_type_id' => $aircraft_type->id]);
                }
            }

            $update_data[$flag] =   $status;

            //Call Sign Details
            $fn_update = [];
                if (isset($result['call_sign'])) {
                    $fn_update['call_sign'] =   $result['call_sign'];
                    $update_data['call_sign'] = $result['call_sign'];
                    $history_data['call_sign'] = $result['call_sign'];
                    $history_data['old_call_sign'] = $flight_q->call_sign;
                }
                if (isset($result['gate'])) {
                    $update_data['gate'] = $result['gate'];
                    $history_data['gate'] = $result['gate'];
                    $history_data['old_gate'] = $flight_q->gate;
                }
                if (isset($result['gate_dep'])) {
                    $update_data['gate_dep'] = $result['gate_dep'];
                    $history_data['gate_dep'] = $result['gate_dep'];
                    $history_data['old_gate_dep'] = $flight_q->gate_dep;
                }

            if (count($fn_update) > 0) {
                FlightNumber::where('id',$flight_q->master_id)->update($fn_update);
            }
            //Call Sign Details

            $flight_q->update($update_data);

            if($history_data) {
                $history_data['flight_id'] = $flight_id;
                $history_data['created_at'] = now();
                $history_data['updated_at'] = now();
                $history_data['function_name'] = $call_function;
                CrawlerHistory::create($history_data);
            }

        }
	}
}
