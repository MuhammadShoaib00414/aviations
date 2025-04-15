<?php

namespace App\Console\Commands;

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



        set_time_limit(0);

        $aircraftArg = $this->argument('flight');

        $aircrafts = DB::table('flights')->where('scheduled_departure_time', '<=', now())
            ->where('scheduled_arrival_time', '>=', now())
            // ->limit(2)
            ->whereNotNull('call_sign')
            ->get();


        foreach ($aircrafts as $call_sign) {

            dispatch(new \App\Jobs\ScrapFlightPositionJob($call_sign->call_sign))
                ->onQueue('flight-position-scraping');
        }

        $this->info("Dispatched Flights scraping jobs successfully.");
        return Command::SUCCESS;
    }


}