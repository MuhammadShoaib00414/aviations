<?php

namespace App\Console\Commands;

use App\Jobs\SyncFlightPositionDataJob;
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
use Illuminate\Support\Facades\Http;
class syncFlightPosition extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update-flight-position';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';



    public function handle()
    {
        // Dispatch flight position job
        Log::info('Syncing flight position data');
        SyncFlightPositionDataJob::dispatch()->onQueue('update-flight-position');

        // Dispatch aircraft data job
        $response = Http::get('http://avsysdev.com/dispatch-aircraft-data-job');
        if ($response->successful()) {
            Log::info('Dispatch flight position job triggered successfully');
        }

        // Dispatch flight position job
        $response = Http::get('https://avsysdev.com/dispatch-flight-position-job');
        if ($response->successful()) {
            Log::info('Dispatch flight position job triggered successfully');
        }
    }
}


