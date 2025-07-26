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
            'https://asg.avsysdev.com',
            'https://global.avsysdev.com',
            'https://dhs.avsysdev.com'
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

        $flightArg = $this->argument('flight');
        
        // If specific flight argument is provided, process only that flight
        if ($flightArg) {
            $this->processSingleFlight($flightArg);
            return Command::SUCCESS;
        }

        // $date = now()->toDateString(); // gets current date in 'YYYY-MM-DD' format

        // First retrieve id and aircraft_id from flights table
        $now = Carbon::now();
        $date = $now->toDateString(); // e.g., '2025-05-15'
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();


        $airlineCodesByInstance = [
            'https://global.avsysdev.com' => ['ALL'],//['BA', 'AI'], // British Airways and Air India
            'https://dhs.avsysdev.com'    => ['ALL'],//['X3','PC'],       // TUIfly
            'https://asg.avsysdev.com'    => ['ALL'],        // All airlines
        ];

        $airlineCodes = $airlineCodesByInstance[$currentUrl] ?? [];

        if ($airlineCodes === 'ALL') {
            $airlineIds = Airline::pluck('id')->toArray();
        } elseif (!empty($airlineCodes)) {
            $airlineIds = Airline::whereIn('iata', $airlineCodes)->pluck('id')->toArray();
        } else {
            $airlineIds = []; // fallback
        }
        $flights = DB::table('flights')
            ->whereDate('scheduled_departure_time', $date)
            ->whereDate('scheduled_arrival_time', $date)
            ->whereTime('scheduled_departure_time', '<=', $now->toTimeString())
            ->whereTime('scheduled_arrival_time', '>=', $now->toTimeString())
            // ->where('airline_id', '=', 49)
            ->select('id as flight_id', 'flight_info', 'call_sign')
            // ->limit(1)
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->when(!empty($airlineIds), function ($query) use ($airlineIds) {
                $query->whereIn('airline_id', $airlineIds);
            })

            ->get()->toArray();

        Log::info("Flights count: " . count($flights));
        foreach ($flights as $flight) {

            if (!$flight || empty($flight->flight_info)) {
                $this->warn("Skipping flight ID {$flight->flight_id} — ICAO code is missing.");
                continue;
            }

            $icaoCode = preg_replace('/\s+/', '', $flight->flight_info);

            $this->info("Dispatching Flight Position scraping job for flight ID: {$flight->flight_id}, ICAO code: {$icaoCode}");

            Log::info("Dispatching Flight Position scraping job for flight ID: {$flight->flight_id}, ICAO code: {$icaoCode}");

            dispatch(new ScrapFlightPositionJob($icaoCode, $flight->flight_id, $flight->call_sign))
                ->onQueue(queue: 'flight-position-scraping');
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

    /**
     * Process a single flight by ID
     */
    protected function processSingleFlight($flightId)
    {
        $this->info("Processing single flight with ID: {$flightId}");

        $flight = DB::table('flights')
            ->where('id', $flightId)
            ->select('id as flight_id', 'flight_info', 'call_sign')
            ->first();

        if (!$flight) {
            $this->error("Flight with ID {$flightId} not found.");
            return;
        }

        if (empty($flight->flight_info)) {
            $this->warn("Skipping flight ID {$flight->flight_id} — ICAO code is missing.");
            return;
        }

        $icaoCode = preg_replace('/\s+/', '', $flight->flight_info);

        $this->info("Dispatching Flight Position scraping job for flight ID: {$flight->flight_id}, ICAO code: {$icaoCode}");

        Log::info("Dispatching Flight Position scraping job for single flight ID: {$flight->flight_id}, ICAO code: {$icaoCode}");

        dispatch(new ScrapFlightPositionJob($icaoCode, $flight->flight_id, $flight->call_sign))
            ->onQueue('flight-position-scraping');

        $this->info("Flight scraping job dispatched successfully.");
    }
}