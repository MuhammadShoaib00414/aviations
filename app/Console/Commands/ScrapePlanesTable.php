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
    

    /**
     * Execute the console command.
     */
    // public function handle()
    // {
    //     set_time_limit(0);
  
    //     $aircraft = $this->argument('aircraft');
    //     // dd( $aircraft);   
    //     Log::info('Starting scrape planes table command with argument: ' . $aircraft);
    //     $userAgents = [
    //         'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
    //         'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
    //         'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15',
    //     ];

    //     $userAgent = $userAgents[array_rand($userAgents)];

    //     $options = (new ChromeOptions)->addArguments([
    //         '--headless',
    //         '--disable-gpu',
    //         '--window-size=1920,1080',
    //         "--user-agent={$userAgent}",
    //     ]);

    //     $capabilities = DesiredCapabilities::chrome()
    //         ->setCapability(ChromeOptions::CAPABILITY, $options);

    //     $driver = RemoteWebDriver::create('http://localhost:9515', $capabilities);

    //     $browser = new Browser($driver);

    //     // $browser->visit('https://globe.adsbexchange.com')
    //     //     ->pause(5000); // wait 10 seconds

    //     $targetLink = 'https://globe.adsbexchange.com';
    //     $browser->visit($targetLink);

    //     // Zoom out 5 times
    //     for ($i = 0; $i < 8; $i++) {
    //         $browser->waitFor('.ol-zoom-out', 5000)
    //             ->press('.ol-zoom-out');
    //     }

    //     $browser->waitFor('#tabs', 5000)
    //     ->press('#ui-id-3');
    //     // Click the "Aircraft" tab
    //     $browser->waitFor('#column_registration_cb', 5000)
    //         ->click('#column_registration_cb');

    //     $browser->waitFor('#tabs', 5000)
    //         ->press('#ui-id-2');

    //     // Wait for the table
    //     $browser->waitFor('#planesTable', 5000);

    //     // Enter value in the input and click "Filter"
    //     $browser->type('#filters_callsign_input',  $aircraft)  // replace ABC123 with your desired callsign
    //         ->press('#filters_callsign button[type="submit"]'); // target the submit button inside the form

    //     $data = $browser->script("
    //         return Array.from(document.querySelectorAll('#planesTable > tbody > tr')).map(row => {
    //             const cols = row.querySelectorAll('td');
    //             return {
    //                 hexaId: cols[0]?.innerText.trim(),
    //                 callsign: cols[2]?.innerText.trim(),
    //                 registration: cols[3]?.innerText.trim(),
    //                 type: cols[4]?.innerText.trim()
    //             };

    //         });
    //     ");
    //     $airline = Airline::where('icao',$aircraft )->first(); // Make sure 'airline' exists in $row
    //     $airline_id = $airline->id ?? 0;
      
    //     foreach ($data[0] as $row) {
    //         // Find the airline based on the ICAO code
    //         // Ensure the aircraft type exists in the master table
    //         $aircraft_type_master = MasterAircraftType::updateOrCreate(
    //             ['icao' => $row['type']]
    //         );

    //         // Create or update AircraftType
    //         $aircraftType = AircraftType::updateOrCreate(
    //             [
    //                 'icao' => $row['type'],
    //                 'airline_id' => $airline_id,
    //             ],
    //             [
    //                 'airline_id' => $airline_id,
    //                 'name' => $aircraft_type_master->name,
    //                 'aircraft_type_master_id' => $aircraft_type_master->id,
    //                 'iata_name' => $aircraft_type_master->iata,
    //             ]
    //         );

    //         // Clean registration (IATA format)
    //         $mvt_name = str_replace('-', '', $row['registration']);

    //         // Create or update Aircraft
    //         $aircraft = Aircraft::updateOrCreate(
    //             ['icao_code' => $row['registration']],
    //             [
    //                 'name' => $row['registration'],
    //                 'iata_code' => $mvt_name,
    //                 'airline_id' => $airline_id,
    //                 'aircraft_type_id' => $aircraftType->id,
    //             ]
    //         );
    //     }
    //     $browser->quit();
    //     return Command::SUCCESS;
    // }
}

