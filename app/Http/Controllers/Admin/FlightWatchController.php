<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use Illuminate\Http\Request;
use App\Models\Admin\Flight;
use App\Models\FlightSequence;
use GuzzleHttp\Client as GuzzleHttpClient;
use Carbon\Carbon;
use Symfony\Component\DomCrawler\Crawler;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Aircraft;

class FlightWatchController extends Controller
{



    // public function getFlightData()
    // {

    //     $date = "2024-03-07";
    //     $flight = "ay1402";
    //     // 2024-03-07/ay1402
    //     $client = new GuzzleHttpClient();
    //     $client_response = $client->get("https://www.flightradar24.com/data/flights/{$flight}");
    //     $htmlContent = $client_response->getBody()->getContents();

    //     $crawler = new Crawler($htmlContent);
    //     $table = $crawler->filter('#tbl-datatable');
    // //    dd($table);
    //     $data = [];
    //     dd($table->count());
    //     if ($table->count() > 0) {
    //         $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
    //             if ($tr->filter('td')->count() > 0) {
    //                 $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
    //                     return trim($td->text());
    //                 });

    //                 if ($rowData[2] != "" &&  $rowData[2] != " " && $rowData[2] != null && $rowData[2] != "\u{A0}") {
    //                     dd($table);
    //                     $data[] = [
    //                         'date' => $rowData[2] ?? '-',
    //                         'from' => $rowData[3] ?? '-',
    //                         'to' => $rowData[4] ?? '-',
    //                         'aircraft' => $rowData[5] ?? '-',
    //                         'aircraft_reg' => $rowData[5] ?? '-',
    //                         'std' => $rowData[7] ?? '-',
    //                         'atd' => $rowData[8] ?? '-',
    //                         'sta' => $rowData[9] ?? '-',
    //                         'ata' => $rowData[11] ?? '-',
    //                     ];
    //                 }
    //             }
    //         });
    //         $data = collect($data);

    //     }
    //     $pattern = '/\((.*?)\)/';
    //     $data = $data->map(function ($item) use ($pattern) {
    //         $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
    //         preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
    //         preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];
    //         $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
    //         preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];
    //         $item['ata'] = preg_replace('/\s*Landed\s*/i', '', $item['ata']);
    //         return $item;
    //     });
    //     return response()->json($data->where('date', $date)->first());
    // }
    public function getFlightData($date,$flight)
    {

        $client = new GuzzleHttpClient();
        $client_response = $client->get("https://www.flightradar24.com/data/flights/{$flight}");
        $htmlContent = $client_response->getBody()->getContents();
        $crawler = new Crawler($htmlContent);

        $table = $crawler->filter('#tbl-datatable');
        $data = [];
        dd($table->count());
        if ($table->count() == 0) {

            $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                if ($tr->filter('td')->count() > 0) {
                    $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                        return trim($td->text());
                    });

                    if ($rowData[2] != "" &&  $rowData[2] != " " && $rowData[2] != null && $rowData[2] != "\u{A0}") {
                        $data[] = [
                            'date' => $rowData[2] ?? '-',
                            'from' => $rowData[3] ?? '-',
                            'to' => $rowData[4] ?? '-',
                            'aircraft' => $rowData[5] ?? '-',
                            'aircraft_reg' => $rowData[5] ?? '-',
                            'std' => $rowData[7] ?? '-',
                            'atd' => $rowData[8] ?? '-',
                            'sta' => $rowData[9] ?? '-',
                            'ata' => $rowData[11] ?? '-',
                        ];
                    }
                }
            });
            $data = collect($data);
        }
        $pattern = '/\((.*?)\)/';
        $data = $data->map(function ($item) use ($pattern) {
            $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
            preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
            preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];
            $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
            preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];
            $item['ata'] = preg_replace('/\s*Landed\s*/i', '', $item['ata']);
            return $item;
        });
        return response()->json($data->where('date', $date)->first(), 200, [], JSON_PRETTY_PRINT);

    }
      public function flight_suquence(){

        $flights    =   Flight::select(
            'id',
            'airline_id',
            'flight_day',
            'flight_info',
            'scheduled_departure_time',
            'scheduled_arrival_time',
            'departure_airport_id',
            'arrival_airport_id',
        )
        ->where([
            'airline_id' => '22',
            'flight_day' => '02',
        ])
        ->orderBy('flight_info', 'ASC')
        ->orderBy('scheduled_arrival_time', 'ASC')
        ->get();

        $n      =   count($flights);
        $row    =   1;

        $records    =   [];

        for ($i = 0; $i < $n - 1; $i++) {

            if (array_key_exists($flights[$i]->id,$records))
            {
                continue;
            } else {
                $records[$flights[$i]->id] = $flights[$i];
            }

            for ($j = $i+1; $j < $n; $j++) {
                if (
                    $flights[$i]->arrival_airport_id == $flights[$j]->departure_airport_id
                    && $flights[$j]->scheduled_departure_time > $flights[$i]->scheduled_arrival_time
                    && $flights[$i]->departure_airport_id == $flights[$j]->arrival_airport_id
                )
                {
                    $records[$flights[$j]->id]  =   $flights[$j];
                    $records[$flights[$j]->id]->paired_id = $flights[$i]->id; // Set paired_id for the other flight
                    break;
                }
            }
        }

        $jsonData =  json_encode($records);

        $data = json_decode($jsonData, true);
            foreach ($data as $flight) {
                $flight_sequence = new FlightSequence;
                $flight_sequence->paired_id=$flight['paired_id'] ?? null;
                $flight_sequence->flight_id=$flight['id'];
                $flight_sequence->airline_id=$flight['airline_id'];
                $flight_sequence->flight_day=$flight['flight_day'];
                $flight_sequence->flight_info=$flight['flight_info'];
                $flight_sequence->scheduled_departure_time=$flight['scheduled_departure_time'];
                $flight_sequence->scheduled_arrival_time=$flight['scheduled_arrival_time'];
                $flight_sequence->arrival_airport_id=$flight['arrival_airport_id'];
                $flight_sequence->departure_airport_id=$flight['departure_airport_id'];
                $flight_sequence->save();
            }
    }

    public function index()
    {
        addCssFile('assets/plugins/global/plugins.bundle.css');
        addCssFile('assets/js/custom/timeline/timeline.css');
        addCssFile('assets/js/custom/timeline/timeline-theme.css');
        addCssFile('assets/css/custom.mini.css');

        addJavascriptFile('assets/plugins/global/plugins.bundle.js');
        addJavascriptFile('https://www.gstatic.com/charts/loader.js');
        addJavascriptFile('assets/js/custom/timeline/timeline_variables.js');
        addJavascriptFile('assets/js/custom/timeline/timeline.js');
        addJavascriptFile('assets/js/custom/timeline/timeline_002.js');

        $dates = [];
        $threeDaysAgo = strtotime('-3 days');
        for ($i = 0; $i < 7; $i++) {
            $dates[] = date('d M y', strtotime("+$i days", $threeDaysAgo));
        }
        $airlines = Airline::query()->select('id', 'name', 'icao',  'iata')
                    ->where('active', '=', 'Y')
                    ->orderBy('name', 'asc')
                    ->get();

        $airports = Airport::query()
                    ->select('airports.id', 'airports.name','airports.icao_code', 'airports.iata_code')
                    ->where('handling_airport', '=', '1')
                    ->get();

        $flights = Flight::with('departureAirport','arrivalAirport')
                    ->orderBy('flight_info', 'asc')
                    ->get();
        
        $all_airport = Airport::select('id','iata_code','icao_code','name')->orderby('name')->get();

        $airlines           = Airline::query()->select('id', 'name', 'icao', 'iata')
        ->where('active', '=', 'Y')
        ->orderBy('name', 'asc')
        ->get();

        $aircraftTypes      = AircraftType::select('id', 'name', 'iata_name', 'icao','airline_id')
        ->orderBy('name', 'asc')
        ->get();
        

        $master_aircraftTypes      = AircraftType::select('id', 'name', 'iata_name', 'icao')
        ->orderBy('name', 'asc')
        ->get();

        $aircrafts          = Aircraft::select('id', 'name', 'mvt_name')
        ->orderBy('name', 'asc')
        ->get();

        return view('pages.flight-watch.index', compact('dates', 'airlines', 'airports','flights','aircrafts','master_aircraftTypes','aircraftTypes','all_airport'));
    }
}
