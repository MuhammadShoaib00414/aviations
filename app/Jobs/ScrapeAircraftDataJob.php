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
use Laravel\Dusk\Chrome\ChromeProcess;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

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

        $options = (new ChromeProcess)->toProcess();
        $options->start();
        Log::info('Starting aircraft scrape for: ' . $this->icao);
        Log::info('step1');

        $userAgents = [
            'Mozilla/5.0 ...',
            'Mozilla/5.0 ...',
            'Mozilla/5.0 ...',
        ];
        Log::info('step2');
        $userAgent = $userAgents[array_rand($userAgents)];
         $tempUserDataDir = storage_path('app/chrome-user-data-' . uniqid());
        //$tempUserDataDir = storage_path('app/chrome-user-data-213213');
        mkdir($tempUserDataDir, 0777, true);

        // $tempUserDataDir = storage_path('app/chrome-user-data-213213');
        // Log::info('Trying to create: ' . $tempUserDataDir);

        // if (!is_dir($tempUserDataDir)) {
        //     if (!mkdir($tempUserDataDir, 0777, true) && !is_dir($tempUserDataDir)) {
        //         Log::error('mkdir() failed: Directory could not be created: ' . $tempUserDataDir);
        //         return;
        //     }
        // }

        //         $options = (new ChromeOptions)->addArguments([
        //             // '--headless',
        //             // '--disable-gpu',
        //              '--window-size=1920,1080',
        //              "--user-agent={$userAgent}",
        //             '--disable-gpu',
        //             // '--headless',
        //             '--no-sandbox',
        //             '--disable-dev-shm-usage',
        //             '--verbose',
        // //            '--user-data-dir=/tmp/chrome-user-data-' . uniqid()
        //         ]);

        $options = new ChromeOptions();
        $options->addArguments([
            //'--headless',
            '--no-sandbox',
            '--window-size=1920,1080',
            '--disable-dev-shm-usage',
            //'--user-data-dir=/tmp/chrome-profile-' . uniqid(), // ✅ Unique per session
        ]);
        Log::info('step3');






        // Log::info('Trying to create: ' . $tempUserDataDir);
        // $result = mkdir($tempUserDataDir, 0700, true);
        // Log::info('mkdir() result: ' . ($result ? 'success' : 'failed'));
        $capabilities = DesiredCapabilities::chrome()->setCapability(ChromeOptions::CAPABILITY, $options);
        Log::info('step4');
        //$driver = RemoteWebDriver::create('http://asg.avsysdev.com:9515', $capabilities);
        $driver = RemoteWebDriver::create('http://localhost:9515', $capabilities);
       //  RemoteWebDriver::create('http://localhost:9515', $capabilities);

       // $capabilities = DesiredCapabilities::chrome()->setCapability(ChromeOptions::CAPABILITY, $options);
        // $driver = retry(5, function () use ($capabilities) {
        //     return RemoteWebDriver::create('http://localhost:9515', $capabilities);
        // }, 50);


        Log::info('step5');
        $browser = new Browser($driver);
        Log::info('step6');
        try {
            Log::info('step7');
            $browser->visit('https://globe.adsbexchange.com');
            Log::info('step8');

            for ($i = 0; $i < 8; $i++) {
                $browser->waitFor('.ol-zoom-out', 5000)->press('.ol-zoom-out');
            }
            Log::info('step9');
            $browser->waitFor('#tabs', 5000)->press('#ui-id-3');
            $browser->waitFor('#column_registration_cb', 5000)->click('#column_registration_cb');
            $browser->waitFor('#tabs', 5000)->press('#ui-id-2');
            $browser->waitFor('#planesTable', 5000);
            Log::info('step10');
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
        } catch (\Exception $e) {
            Log::error("Error scraping aircraft: " . $e->getMessage());
        } finally {
            if (isset($browser)) {
                try {
                    $browser->quit();
                } catch (\Exception $e) {
                    Log::warning("Failed to quit browser: " . $e->getMessage());
                }
            }

            if (!empty($tempUserDataDir) && File::exists($tempUserDataDir)) {
                File::deleteDirectory($tempUserDataDir);
            }

            Log::info('Browser automation completed.');
        }
    }
}