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
        // Empty screenshot directory first
        $this->emptyScreenshotFolder();
        
        $aircraftArg = $this->argument('flight');
        $date = now()->toDateString(); // gets current date in 'YYYY-MM-DD' format

        $aircrafts = DB::table('flights')
            ->where('scheduled_departure_time', 'like', "%$date%")
            ->where('scheduled_arrival_time', 'like', "%$date%")
            // ->limit(4)
            ->get();

        // $aircrafts = DB::table('flights')->where('scheduled_departure_time', '<=', now())
        //     ->where('scheduled_arrival_time', '>=', now())
        //     // ->limit(2)
        //     ->whereNotNull('call_sign')
        //     ->get();

        foreach ($aircrafts as $aircraft) {
            $rawCallSign = $aircraft->call_sign ?: $aircraft->flight_info;
        
            
            $callSignParts = preg_split('/\s+/', trim($rawCallSign));
            $airlineCode = $callSignParts[0];
       
            $this->info("Dispatching Flight Position scraping job for call sign: {$airlineCode}");
        
            dispatch(new ScrapFlightPositionJob($airlineCode))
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
            $this->info("Created screenshot directory: {$screenshotDir}");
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
        
        $this->info("Cleared {$count} existing screenshots from: {$screenshotDir}");
    }
}