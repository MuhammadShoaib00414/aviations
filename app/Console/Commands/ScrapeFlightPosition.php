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
use App\Models\Admin\Airport;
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

    public function handle()
    {
        // Check if this command should run on the current instance
        $allowedInstances = [
            //'https://asg.avsysdev.com',
            'https://global.avsysdev.com',
            'https://dhs.avsysdev.com',
            // 'https://avsystesting.com'
        ];

        $currentUrl = config('app.url');

        if (!in_array($currentUrl, $allowedInstances)) {
            $this->warn("This command is not allowed to run on this instance: {$currentUrl}");
            $this->warn("Allowed instances: " . implode(', ', $allowedInstances));
            return Command::FAILURE;
        }

        // SELECT `id` AS `flight_id`, `aircraft_id`, `flight_info`
        // FROM `flights`
        // WHERE DATE(`scheduled_departure_time`) = '2025-05-26'
        // AND DATE(`scheduled_arrival_time`) = '2025-05-26'
        // AND TIME(`scheduled_departure_time`) <= '20:43:29'
        // AND TIME(`scheduled_arrival_time`) >= '20:43:29'
        // AND `aircraft_id` IS NOT NULL
        // AND `aircraft_id` != '';
        set_time_limit(0);
        // $this->emptyScreenshotFolder();

        $aircraftArg = $this->argument('flight');
        // $date = now()->toDateString(); // gets current date in 'YYYY-MM-DD' format

        // First retrieve id and aircraft_id from flights table
        $now = Carbon::now();
        //Log::info("Current time: " . $now->toDateTimeString());
        $date = $now->toDateString(); // e.g., '2025-05-15'

        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();


        $airlineCodesByInstance = [
            'https://global.avsysdev.com' => ['ALL'],//['BA', 'AI'], // British Airways and Air India
            'https://dhs.avsysdev.com' => ['ALL'],//['X3','PC'],       // TUIfly
            //'https://asg.avsysdev.com'    => ['ALL'],        // All airlines
            // 'https://avsystesting.com'    => ['ALL'],
        ];

        $airlineCodes = $airlineCodesByInstance[$currentUrl] ?? [];

        if ($airlineCodes === 'ALL') {
            $airlineIds = Airline::pluck('id')->toArray();
        } elseif (!empty($airlineCodes)) {
            $airlineIds = Airline::whereIn('iata', $airlineCodes)->pluck('id')->toArray();
        } else {
            $airlineIds = []; // fallback
        }
        $currentflights = DB::table('flights')
            ->whereDate('scheduled_departure_time', $date)
            ->whereDate('scheduled_arrival_time', $date)
            ->whereTime('scheduled_departure_time', '<=', $now->toTimeString())
            ->whereTime('scheduled_arrival_time', '>=', $now->toTimeString())
            ->select('id as flight_id', 'flight_info', 'call_sign', 'scheduled_departure_time', 'scheduled_arrival_time')
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->when(!empty($airlineIds), function ($query) use ($airlineIds) {
                $query->whereIn('airline_id', $airlineIds);
            })
            ->where('flight_info', 'not like', 'EC%') // 👈 exclude flights starting with EC
            ->get()->toArray();


        $beforeflights = DB::table('flights')
            ->whereDate('scheduled_departure_time', Carbon::parse($date)->subDay()->toDateString()) // 1 day before
            ->whereDate('scheduled_arrival_time', $date)
            ->select('id as flight_id', 'flight_info', 'call_sign', 'scheduled_departure_time', 'scheduled_arrival_time')
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->when(!empty($airlineIds), function ($query) use ($airlineIds) {
                $query->whereIn('airline_id', $airlineIds);
            })
            ->where('flight_info', 'not like', 'EC%') // 👈 exclude flights starting with EC
            ->get()->toArray();


        $afterflights = DB::table('flights')
            ->whereDate('scheduled_departure_time', $date)
            ->whereDate('scheduled_arrival_time', Carbon::parse($date)->addDay()->toDateString()) // 1 day after

            ->select('id as flight_id', 'flight_info', 'call_sign', 'scheduled_departure_time', 'scheduled_arrival_time')

            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->when(!empty($airlineIds), function ($query) use ($airlineIds) {
                $query->whereIn('airline_id', $airlineIds);
            })
            ->where('flight_info', 'not like', 'EC%') // 👈 exclude flights starting with EC
            ->get()->toArray();

        $flights = array_merge($currentflights, $beforeflights, $afterflights);
        
        // dd(($afterflights));
        // dd(count($flights),count($currentflights), count($beforeflights), count($afterflights));


        // original code
        // $flights = DB::table('flights')
        //     ->whereDate('scheduled_departure_time', $date)
        //     ->whereDate('scheduled_arrival_time', $date)
        //     ->whereTime('scheduled_departure_time', '<=', $now->toTimeString())
        //     ->whereTime('scheduled_arrival_time', '>=', $now->toTimeString())

        //     ->select('id as flight_id', 'flight_info', 'call_sign', 'scheduled_departure_time', 'scheduled_arrival_time')

        //     ->where(function ($query) use ($h_airports) {
        //         $query->whereIn('departure_airport_id', $h_airports)
        //             ->orWhereIn('arrival_airport_id', $h_airports);
        //     })
        //     ->when(!empty($airlineIds), function ($query) use ($airlineIds) {
        //         $query->whereIn('airline_id', $airlineIds);
        //     })

        //     ->get()->toArray();


        //     dd(count($flights));


        //Log::info("Flights count: " . count($flights));
        foreach ($flights as $flight) {
            if (!$flight || empty($flight->flight_info)) {
                $this->warn("Skipping flight ID {$flight->flight_id} — ICAO code is missing.");
                continue;
            }
            $icaoCode = preg_replace('/\s+/', '', $flight->flight_info);
            // Calculate flight duration
            $departureTime = Carbon::parse($flight->scheduled_departure_time);
            $arrivalTime = Carbon::parse($flight->scheduled_arrival_time);
            $flightDuration = $departureTime->diffInHours($arrivalTime);

            $this->info("Flight ID: {$flight->flight_id}, Duration: {$flightDuration} hours, ICAO: {$icaoCode}");
            // dd($flightDuration);
            // Determine tracking strategy based on flight duration
            if ($flightDuration > 5) {
                // Long flight: Track for first hour, then resume 1 hour before arrival
                // $this->info("→ Long flight detected (>{$flightDuration}h), applying intermittent tracking strategy");
                $this->handleLongFlight($icaoCode, $flight, $departureTime, $arrivalTime);
            } else {
                // Short flight: Track continuously
                // $this->info("→ Short flight detected (≤{$flightDuration}h), applying continuous tracking strategy");
                $this->handleShortFlight($icaoCode, $flight);
            }
        }

        $this->info("Dispatched Flights scraping jobs successfully.");

        return Command::SUCCESS;
    }

    /**
     * Handle short flights (≤5 hours) - track continuously
     */
    protected function handleShortFlight($icaoCode, $flight)
    {
        $this->info("Dispatching continuous Flight Position scraping job for short flight ID: {$flight->flight_id}, ICAO code: {$icaoCode}");
        // //Log::info("Dispatching continuous Flight Position scraping job for short flight ID: {$flight->flight_id}, ICAO code: {$icaoCode}");

        dispatch(new ScrapFlightPositionJob($icaoCode, $flight->flight_id, $flight->call_sign))
            ->onQueue( 'flight-position-scraping');
    }

    /**
     * Handle long flights (>5 hours) - track for first hour, then resume 1 hour before arrival
     */
    protected function handleLongFlight($icaoCode, $flight, $departureTime, $arrivalTime)
    {
        $now = Carbon::now();

        // Calculate when to stop tracking (2 hours after departure)
        $stopTrackingTime = $departureTime->copy()->addHours(2);

        // Calculate when to resume tracking (2 hours before arrival)
        $resumeTrackingTime = $arrivalTime->copy()->subHours(2);

        $duration = $departureTime->diffInHours($arrivalTime);
        $this->info("Long flight detected - ID: {$flight->flight_id}, Duration: {$duration} hours");
        $this->info("Stop tracking at: {$stopTrackingTime->format('Y-m-d H:i:s')}");
        $this->info("Resume tracking at: {$resumeTrackingTime->format('Y-m-d H:i:s')}");
        $this->info("Current time: {$now->format('Y-m-d H:i:s')}");

        //Log::info("Long flight detected - ID: {$flight->flight_id}, Stop tracking at: {$stopTrackingTime->format('Y-m-d H:i:s')}, Resume at: {$resumeTrackingTime->format('Y-m-d H:i:s')}, Current time: {$now->format('Y-m-d H:i:s')}");

        // Check if we're in the stop tracking period (between 2h after departure and 2h before arrival)
        if ($now->between($stopTrackingTime, $resumeTrackingTime)) {
            $this->info("Flight ID: {$flight->flight_id} is in mid-flight period (outside 2h windows). Skipping tracking.");
            return;
        }

        // Dispatch tracking job (either initial tracking or resumed tracking)
        // $trackingPhase = $now->lt($stopTrackingTime) ? 'initial' : 'resumed';
        // $this->info("Dispatching {$trackingPhase} Flight Position scraping job for long flight ID: {$flight->flight_id}, ICAO code: {$icaoCode}");
        // //Log::info("Dispatching {$trackingPhase} Flight Position scraping job for long flight ID: {$flight->flight_id}, ICAO code: {$icaoCode}");
        // // dd($trackingPhase);
        dispatch(new ScrapFlightPositionJob($icaoCode, $flight->flight_id, $flight->call_sign))
            ->onQueue( 'flight-position-scraping');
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