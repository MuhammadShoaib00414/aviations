<?php

namespace App\Console\Commands;

use Laravel\Dusk\Browser;
use Illuminate\Support\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Jobs\RunScrapeGlobeDataCommand;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use App\Models\Admin\Airport;
use App\Models\Admin\Airline;


class ScrapeGlobeData extends Command
{
    protected $signature = 'scrape-globe-data';
    protected $description = 'Scrape aircraft data from Globe ADSBExchange';

    public function handle()
    {
        $allowedInstances = [
            // 'https://asg.avsysdev.com',
            // 'https://global.avsysdev.com',
            // 'https://dhs.avsysdev.com',
            'https://staging.avsysdev.com'
        ];

        $currentUrl = config('app.url');
        
        if (!in_array($currentUrl, $allowedInstances)) {
            $this->warn("This command is not allowed to run on this instance: {$currentUrl}");
            $this->warn("Allowed instances: " . implode(', ', $allowedInstances));
            return Command::FAILURE;
        }

   
        set_time_limit(0);
      
        // $date = now()->toDateString(); // gets current date in 'YYYY-MM-DD' format

        // First retrieve id and aircraft_id from flights table
        $now = Carbon::now();
        $date = $now->toDateString(); // e.g., '2025-05-15'
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();


        $airlineCodesByInstance = [
            // 'https://global.avsysdev.com' => ['ALL'],//['BA', 'AI'], // British Airways and Air India
            // 'https://dhs.avsysdev.com'    => ['ALL'],//['X3','PC'],       // TUIfly
            // 'https://asg.avsysdev.com'    => ['ALL'],        // All airlines
            'https://staging.avsysdev.com' => ['ALL'],        // All airlines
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
            ->select('id as flight_id', 'hex', 'flight_info', 'call_sign')
            // ->limit(2)
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->when(!empty($airlineIds), function ($query) use ($airlineIds) {
                $query->whereIn('airline_id', $airlineIds);
            })
            ->limit(2)
            ->get()->toArray();
        
        //Log::info("Flights count: " . count($flights));
        foreach ($flights as $flight) {

            if (!$flight || empty($flight->hex)) {
                $this->warn("Skipping flight ID {$flight->flight_id} — ICAO code is missing.");
                continue;
            }
            $icaoCode = preg_replace('/\s+/', '', $flight->hex);

            // Dispatch job with flight hex to scrape specific aircraft
            dispatch(new RunScrapeGlobeDataCommand($icaoCode, $flight->flight_id))
                ->onQueue( 'globe-flight-position-scraping');
            //Log::info("Dispatched job for flight ID {$flight->flight_id} with ICAO code {$icaoCode}");
        }

        $this->info("Dispatched Flights scraping jobs successfully.");

        return Command::SUCCESS;

      
    }

}
