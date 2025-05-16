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
use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverExpectedCondition;
use Facebook\WebDriver\WebDriverWait;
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

        Log::info('Starting aircraft scrape for: ' . $this->icao);

        $userAgents = [
            'Mozilla/5.0 ...',
            'Mozilla/5.0 ...',
            'Mozilla/5.0 ...',
        ];
        $userAgent = $userAgents[array_rand($userAgents)];

        // Create a unique directory path using system's temporary directory
        $tempUserDataDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'chrome-user-data-' . uniqid() . rand(1000, 9999);

        // Create the directory if it doesn't exist
        if (!file_exists($tempUserDataDir)) {
            mkdir($tempUserDataDir, 0755, true);
        }

        Log::info('Using temp directory: ' . $tempUserDataDir);

        $options = (new ChromeOptions)->addArguments([
            // '--headless',
            '--headless=new',
            '--disable-gpu',
            '--window-size=1920,1080',
            "--user-agent={$userAgent}",
            "--user-data-dir={$tempUserDataDir}",
            '--no-sandbox',
            '--disable-dev-shm-usage',
        ]);

        $capabilities = DesiredCapabilities::chrome();
        $capabilities->setCapability('goog:chromeOptions', $options->toArray());
        $capabilities->setCapability('w3c', true); // Add this line

        $capabilities = DesiredCapabilities::chrome()->setCapability(ChromeOptions::CAPABILITY, $options);

        // Verify ChromeDriver endpoint
        $chromeDriverUrl = 'http://localhost:9515';
        // $chromeDriverUrl = 'http://localhost:9515/wd/hub';
        Log::info('Connecting to ChromeDriver at: ' . $chromeDriverUrl);

        $driver = RemoteWebDriver::create($chromeDriverUrl, $capabilities);
        $browser = new Browser($driver);
        $rand = rand(1000, 9999);

        // Take initial screenshot
        $this->takeScreenshot($driver, 'initial', $this->icao);

        try {
            $browser->visit('https://globe.adsbexchange.com');
            $this->takeScreenshot($driver, 'page-loaded', $this->icao);

            $browser->pause(5000);
            for ($i = 0; $i < 8; $i++) {
                $browser->waitFor('.ol-zoom-out', 5000)->press('.ol-zoom-out');
                if ($i == 0 || $i == 7) {
                    $this->takeScreenshot($driver, 'zoom-out-' . ($i + 1), $this->icao);
                }
            }
            $browser->waitFor('#tabs', 5000)->press('#ui-id-3');
            $this->takeScreenshot($driver, 'tab-ui-id-3', $this->icao);

            $browser->waitFor('#column_registration_cb', 5000)->click('#column_registration_cb');
            $this->takeScreenshot($driver, 'registration-cb-clicked', $this->icao);

            $browser->waitFor('#tabs', 5000)->press('#ui-id-2');
            $this->takeScreenshot($driver, 'tab-ui-id-2', $this->icao);

            $browser->waitFor('#planesTable', 5000);
            $this->takeScreenshot($driver, 'planes-table-loaded', $this->icao);

            $browser->type('#filters_callsign_input', $this->icao)
                ->press('#filters_callsign button[type="submit"]');
            $this->takeScreenshot($driver, 'search-submitted', $this->icao);

            // Wait for search results
            sleep(2);
            $this->takeScreenshot($driver, 'search-results', $this->icao);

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
            $this->takeScreenshot($driver, 'completed', $this->icao);
        } catch (\Exception $e) {
            $this->takeScreenshot($driver, 'error', $this->icao);
            Log::error("Error scraping aircraft: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
        } finally {
            $browser->quit();

            // Clean up the temporary directory
            // if (file_exists($tempUserDataDir) && is_dir($tempUserDataDir)) {
            //     $this->recursiveRemoveDir($tempUserDataDir);
            //     Log::info('Cleaned up temp directory: ' . $tempUserDataDir);
            // }
        }
    }

    /**
     * Take a screenshot at a specific step in the process
     * 
     * @param RemoteWebDriver $driver
     * @param string $step
     * @param string $icao
     * @return void
     */
    protected function takeScreenshot($driver, $step, $icao)
    {
        $timestamp = date('His');
        $rand = rand(100, 999);
        $publicScreenshotPath = public_path("screenshot/{$icao}-{$step}-{$timestamp}-{$rand}.png");

        if (!file_exists(dirname($publicScreenshotPath))) {
            mkdir(dirname($publicScreenshotPath), 0755, true);
        }

        $driver->takeScreenshot($publicScreenshotPath);
        Log::info("Screenshot saved for step '{$step}': " . $publicScreenshotPath);
    }

    /**
     * Recursively remove a directory and its contents
     * 
     * @param string $dir Directory to remove
     * @return bool
     */
    protected function recursiveRemoveDir($dir)
    {
        if (is_dir($dir)) {
            $objects = scandir($dir);
            foreach ($objects as $object) {
                if ($object != "." && $object != "..") {
                    if (is_dir($dir . DIRECTORY_SEPARATOR . $object)) {
                        $this->recursiveRemoveDir($dir . DIRECTORY_SEPARATOR . $object);
                    } else {
                        unlink($dir . DIRECTORY_SEPARATOR . $object);
                    }
                }
            }
            rmdir($dir);
            return true;
        }
        return false;
    }
}