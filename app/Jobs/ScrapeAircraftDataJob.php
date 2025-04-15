<?php

namespace App\Jobs;

use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use App\Models\Admin\Aircraft;
use App\Models\Admin\MasterAircraftType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Laravel\Dusk\Browser;
use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Illuminate\Support\Facades\Log;


class ScrapeAircraftDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $icao;

    public function __construct($icao)
    {
        $this->icao = $icao;
    }

    public function handle()
    {
        set_time_limit(0);

        Log::info('Starting aircraft scrape for12333333333333333333333: ' . $this->icao);
        Log::info('step1');

        // $userAgents = [
        //     'Mozilla/5.0 ...',
        //     'Mozilla/5.0 ...',
        //     'Mozilla/5.0 ...',
        // ];
        // $userAgent = $userAgents[array_rand($userAgents)];
        $tempUserDataDir = storage_path('app/chrome-profile-' . uniqid());
        Log::info('step2');
        mkdir($tempUserDataDir, 0777, true);
        Log::info('step3');
        $options = (new ChromeOptions)->addArguments([
            //'--headless',
            '--disable-gpu',
            '--window-size=1920,1080',
            '--no-sandbox',
            '--disable-dev-shm-usage',
            // '--user-agent={$userAgent}'
            //"--user-data-dir={$tempUserDataDir}", // ← temporary unique path
        ]);
        Log::info('step4');
        $capabilities = DesiredCapabilities::chrome()->setCapability(ChromeOptions::CAPABILITY, $options);
        Log::info('step5');
        $driver = RemoteWebDriver::create('http://localhost:9515', $capabilities);
        Log::info('step6');
        $browser = new Browser($driver);


        Log::info('step7');






        // $uniqueProfilePath = storage_path('app/chrome-profile-' . uniqid());

        // $options = new ChromeOptions();
        // $options->addArguments([
        //     '--headless=new', // or remove this if debugging
        //     '--disable-gpu',
        //     '--no-sandbox',
        //     '--disable-dev-shm-usage',
        //     "--user-data-dir=$uniqueProfilePath"
        // ]);

        // $capabilities = DesiredCapabilities::chrome();
        // $capabilities->setCapability(ChromeOptions::CAPABILITY, $options);

        // // Make sure chromedriver is running on localhost
        // $driver = RemoteWebDriver::create('http://localhost:9515', $capabilities);

        // // Your scraping logic here...

        // $driver->quit();

        // // Clean up the profile folder after use
        // exec("rm -rf " . escapeshellarg($uniqueProfilePath));











      //  try {
            $browser->visit('https://globe.adsbexchange.com');

            for ($i = 0; $i < 8; $i++) {
                $browser->waitFor('.ol-zoom-out', 5000)->press('.ol-zoom-out');
            }

            $browser->waitFor('#tabs', 5000)->press('#ui-id-3');
            $browser->waitFor('#column_registration_cb', 5000)->click('#column_registration_cb');
            $browser->waitFor('#tabs', 5000)->press('#ui-id-2');
            $browser->waitFor('#planesTable', 5000);

            $browser->type('#filters_callsign_input', $this->icao)
                ->press('#filters_callsign button[type="submit"]');

            $data = $browser->script("
                return Array.from(document.querySelectorAll('#planesTable > tbody > tr')).map(row => {
                    const cols = row.querySelectorAll('td');
                    return {
                        hexaId: cols[0]?.innerText.trim(),
                        callsign: cols[2]?.innerText.trim(),
                        registration: cols[3]?.innerText.trim(),
                        type: cols[4]?.innerText.trim()
                    };
                });
            ");

            $airline = Airline::where('icao', $this->icao)->first();
            $airline_id = $airline->id ?? 0;

            foreach ($data[0] as $row) {
                $aircraft_type_master = MasterAircraftType::updateOrCreate(
                    ['icao' => $row['type']]
                );

                $aircraftType = AircraftType::updateOrCreate(
                    ['icao' => $row['type'], 'airline_id' => $airline_id],
                    [
                        'airline_id' => $airline_id,
                        'name' => $aircraft_type_master->name,
                        'aircraft_type_master_id' => $aircraft_type_master->id,
                        'iata_name' => $aircraft_type_master->iata,
                    ]
                );

                $mvt_name = str_replace('-', '', $row['registration']);

                Aircraft::updateOrCreate(
                    ['icao_code' => $row['registration']],
                    [
                        'name' => $row['registration'],
                        'iata_code' => $mvt_name,
                        'mvt_name' => $mvt_name,
                        'airline_id' => $airline_id,
                        'aircraft_type_id' => $aircraftType->id,
                        'hex_code' => $row['hexaId'],
                    ]
                );
            }
        Log::info('step8');
        // } catch (\Exception $e) {
        //     Log::error("Error scraping aircraft: " . $e->getMessage());
        // }
        //  finally {
        //     $browser->quit();
        //     if (is_dir($tempUserDataDir)) {
        //         exec("rm -rf " . escapeshellarg($tempUserDataDir));
        //     }
        // }
    }
}