<?php

namespace App\Console\Commands;

use App\Jobs\ScrapFlightPositionJob;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use App\Models\Admin\Aircraft;
use App\Models\Admin\MasterAircraftType;
use Illuminate\Console\Command;
use Laravel\Dusk\Browser;
use Laravel\Dusk\Chrome\SupportsChrome;
use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Laravel\Dusk\Chrome\ChromeProcess;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Illuminate\Support\Facades\Log;
use App\Jobs\ScrapeAircraftDataJob;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ScrapeFlightPosition extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'flight:scrape-flight-position {flight?}';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';



    // public function handle()
    // {
    //     set_time_limit(0);
    //     // Empty screenshot directory first
    //     $this->emptyScreenshotFolder();

    //     $aircraftArg = $this->argument('flight');
    //     $date = '2025-05-02'; //now()->toDateString(); // gets current date in 'YYYY-MM-DD' format


    //     $aircrafts = DB::table('flights')
    //         ->join('aircraft', 'flights.aircraft_id', '=', 'aircraft.id')
    //         ->whereDate('flights.scheduled_departure_time', $date)
    //         ->whereDate('flights.scheduled_arrival_time', $date)
    //         ->where('flights.aircraft_id', '!=', 0)
    //         ->whereNotNull('flights.aircraft_id')
    //         ->whereNotNull('aircraft.hex_code')
    //         ->select('flights.id', 'aircraft.hex_code')
    //         ->distinct()
    //         ->get();

    //     // dd(count($aircrafts));
    // SELECT *
    // FROM flights
    // WHERE scheduled_departure_time LIKE '%2025-05-02%'
    //   AND scheduled_arrival_time LIKE '%2025-05-02%'
    //  AND aircraft_id != 0 AND aircraft_id IS NOT NULL;

    //     // $aircrafts = DB::table('flights')->where('scheduled_departure_time', '<=', now())
    //     //     ->where('scheduled_arrival_time', '>=', now())
    //     //     // ->limit(2)
    //     //     ->whereNotNull('call_sign')
    //     //     ->get();

    //     foreach ($aircrafts as $aircraft) {

    //         // If call_sign is null/empty, use flight_info instead
    //         // $rawCallSign = $aircraft->call_sign ?: $aircraft->flight_info;
    //         $flightId = $aircraft->id;
    //         $hexCode = $aircraft->hex_code;

    //         // // Remove spaces from the call sign (e.g., "A3 824" becomes "A3824")
    //         // $airlineCode = str_replace(' ', '', $rawCallSign);

    //         $this->info("Dispatching Flight Position scraping job for call sign: {$aircraft->hex_code}");
    //         // dd($airlineCode);
    //         dispatch(new ScrapFlightPositionJob($hexCode, $flightId))
    //             ->onQueue('flight-position-scraping');
    //     }

    //     $this->info("Dispatched Flights scraping jobs successfully.");
    //     return Command::SUCCESS;
    // }
    
        // select id as flight_id, aircraft_id from flights where date(scheduled_departure_time) = '2025-05-17'
        // and date(scheduled_arrival_time) = '2025-05-17' and time(scheduled_departure_time) < '13:31:53' 
        // and time(scheduled_arrival_time) < '13:31:53' and aircraft_id is not null and aircraft_id != '13:31:53';

//         SELECT 
//     f.id AS flight_id, 
//     f.aircraft_id,
//     a.*
// FROM 
//     flights f
// LEFT JOIN 
//     aircraft a ON f.aircraft_id = a.id
// WHERE 
//     DATE(f.scheduled_departure_time) = '2025-05-17'
//     AND DATE(f.scheduled_arrival_time) = '2025-05-17'
//     AND TIME(f.scheduled_departure_time) < '13:31:53'
//     AND TIME(f.scheduled_arrival_time) < '13:31:53'
//     AND f.aircraft_id IS NOT NULL
//     AND f.aircraft_id != '13:31:53';
    public function handle()
    {
        set_time_limit(0);
        $this->emptyScreenshotFolder();

        $aircraftArg = $this->argument('flight');
        // $date = now()->toDateString(); // gets current date in 'YYYY-MM-DD' format

        // First retrieve id and aircraft_id from flights table
        $now = Carbon::now();
        $date = $now->toDateString(); // e.g., '2025-05-15'

        $flights = DB::table('flights')
            ->whereDate('scheduled_departure_time', $date)
            ->whereDate('scheduled_arrival_time', $date)
            // ->whereTime('scheduled_departure_time', '<', $now->toTimeString())
            // ->whereTime('scheduled_arrival_time', '<', $now->toTimeString())
            ->whereNotNull('aircraft_id')
            ->where('aircraft_id', '!=', 0)
            ->select('id as flight_id', 'aircraft_id')
            // ->limit(3)
            ->get();

        Log::info("Flights count: " . count($flights));
        // dd(count($flights));
        foreach ($flights as $flight) {
            // Look up aircraft_id in the aircraft table to get name
            $aircraft = DB::table('aircraft')
                ->where('id', $flight->aircraft_id)
                ->select('name')
                ->first();

            if (!$aircraft || empty($aircraft->name)) {
                $this->warn("Skipping flight ID {$flight->flight_id} — ICAO code is missing.");
                continue;
            }

            $icaoCode = $aircraft->name;

            $this->info("Dispatching Flight Position scraping job for flight ID: {$flight->flight_id}, ICAO code: {$icaoCode}");

            Log::info("Dispatching Flight Position scraping job for flight ID: {$flight->flight_id}, ICAO code: {$icaoCode}");

            dispatch(new ScrapFlightPositionJob($icaoCode, $flight->flight_id))
                ->onQueue('flight-position-scraping');
        }

        $this->info("Dispatched Flights scraping jobs successfully.");

        return Command::SUCCESS;
    }


    protected function emptyScreenshotFolder()
    {
        $screenshotDir = public_path("flight-position-screenshot");

        // Create the directory if it doesn't exist
        if (!file_exists($screenshotDir)) {
            mkdir($screenshotDir, 0755, true);
            // $this->info("Created screenshot directory: {$screenshotDir}");
            return;
        }

        // Delete existing screenshots
        $files = glob("{$screenshotDir}/*");
        $count = 0;

        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
                $count++;
            }
        }

        //$this->info("Cleared {$count} existing screenshots from: {$screenshotDir}");
    }
}