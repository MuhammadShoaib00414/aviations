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
class ScrapePlanesTable extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aircraft:scrape-planes-table {aircraft?}';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

   

    public function handle()
    {
        set_time_limit(0);
    
        $aircraftArg = $this->argument('aircraft');
    
        $aircrafts = $aircraftArg
            ? collect([$aircraftArg])
            : Airline::pluck('icao')->filter(); // Removes empty/null ICAOs
    
        foreach ($aircrafts as $icao) {
            dispatch(new \App\Jobs\ScrapeAircraftDataJob($icao))
                ->onQueue('aircraft-scraping');
        }
    
        $this->info("Dispatched aircraft scraping jobs successfully.");
        return Command::SUCCESS;
    }
    

}

