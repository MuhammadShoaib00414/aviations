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

// use Intervention\Image\ImageManager;
// use Intervention\Image\Drivers\Gd\Driver;
// use Intervention\Image\Encoders\JpegEncoder;
// use Intervention\Image\Encoders\PngEncoder;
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
        // $airlines = Airline::select('*')->orderBy('id','ASC')->get();
        // foreach ($airlines as $key => $airline) {
        //     if (!empty($airline->picture)) {
        //         // Get the full path to the image
        //         $fullPath = public_path('storage/airline_img/'.$airline->picture);

        //         if (file_exists($fullPath)) {
        //             $manager = new ImageManager(new Driver());
        //             // Create image instance
        //             $img = $manager->read($fullPath);

        //             $height = 28;
        //             $width = 80;

        //             // Resize image
        //             $resizedImage = $img->resize($width, $height);

        //             // Create thumbnails directory if it doesn't exist
        //             $thumbnailPath = public_path('storage/airline_img/thumbnails');
        //             if (!file_exists($thumbnailPath)) {
        //                 mkdir($thumbnailPath, 0755, true);
        //             }

        //             // Generate new filename
        //             $fileInfo = pathinfo($airline->picture);
        //             $newFileName = $fileInfo['filename']  . '.' . $fileInfo['extension'];

        //             // Get the full path for the new file
        //             $newFilePath = $thumbnailPath . '/' . $newFileName;

        //             // Choose encoder based on file extension
        //             $extension = strtolower($fileInfo['extension']);
        //             if ($extension == 'jpg' || $extension == 'jpeg') {
        //                 $encodedImage = $resizedImage->encode(new JpegEncoder(100)); // 100 is maximum quality
        //             } else if ($extension == 'png') {
        //                 $encodedImage = $resizedImage->encode(new PngEncoder(0)); // 0 compression level for maximum quality
        //             } else {
        //                 throw new \Exception('Unsupported image format');
        //             }

        //             // Save the encoded image
        //             file_put_contents($newFilePath, $encodedImage);
        //             $airline->update(['thumb'=>'thumbnails/'.$newFileName]);
        //         }
        //     }
        // }

        // // Path for database
        // // $thumbnailPathForDB = 'thumbnails/' . $newFileName;
        // die();


        addCssFile('datetimepicker/jquery.datetimepicker.css');
        addCssFile('assets/js/custom/timeline/timeline.css');
        addCssFile('assets/js/custom/timeline/timeline-theme.css');
        addCssFile('https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.css');
        addCssFile('assets/css/custom.mini.css');

        addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js');
        addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js');
        addJavascriptFile('datetimepicker/jquery.datetimepicker.full.min.js');

        addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.js');
        addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.ui.position.js');

        addJavascriptFile('https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js');
        //addJavascriptFile('https://cdn.datatables.net/buttons/2.3.5/js/dataTables.buttons.min.js');
        //addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/pdfmake.min.js');
        //addJavascriptFile('https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/vfs_fonts.js');
        //addJavascriptFile('https://cdn.datatables.net/buttons/2.3.5/js/buttons.html5.min.js');

        addJavascriptFile('https://www.gstatic.com/charts/loader.js');
        addJavascriptFile('assets/js/custom/timeline/timeline_variables.js');
        addJavascriptFile('assets/js/custom/timeline/timeline.js');
        addJavascriptFile('assets/js/custom/timeline/timeline_002.js');

        $dates = [];
        $threeDaysAgo = strtotime('-3 days');
        for ($i = 0; $i < 7; $i++) {
            $dates[] = date('d M y', strtotime("+$i days", $threeDaysAgo));
        }

        $all_airport            = Airport::select('id','iata_code','icao_code','name','handling_airport')->orderby('name')->get();
        $airports               = collect($all_airport)->filter(function ($airport) {
                                    return $airport->handling_airport == 1;
                                });
        $airlines               = Airline::query()->select('id', 'name', 'icao', 'iata')
                                ->where('active', '=', 'Y')
                                ->orderByRaw('ISNULL(name), name ASC')
                                ->get();
        $master_aircraftTypes   = $aircraftTypes = AircraftType::select('id', 'name', 'iata_name', 'icao','airline_id')->orderBy('name', 'asc')->get();
        $aircrafts              = Aircraft::select('id', 'name', 'mvt_name')->orderBy('name', 'asc')->get();

        return view('pages.flight-watch.index', compact(
            'dates', 'airlines', 'airports', 'aircrafts','master_aircraftTypes',
            'aircraftTypes','all_airport'
        ));
    }


}
