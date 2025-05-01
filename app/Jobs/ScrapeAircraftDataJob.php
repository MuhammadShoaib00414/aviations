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

        Log::info('Starting aircraft scrape for: ' . $this->icao);

        $userAgents = [
            'Mozilla/5.0 ...',
            'Mozilla/5.0 ...',
            'Mozilla/5.0 ...',
        ];
        $userAgent = $userAgents[array_rand($userAgents)];
        
        // Generate a completely unique temporary directory using microtime and process ID
        $uniqueId = microtime(true) . '-' . getmypid() . '-' . uniqid() . '-' . rand(10000, 99999);
        $tempUserDataDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'chrome-data-' . $uniqueId;
        
        // Create the directory if it doesn't exist
        if (!file_exists($tempUserDataDir)) {
            mkdir($tempUserDataDir, 0755, true);
        }

        Log::info('Using temp directory: ' . $tempUserDataDir);

        try {
            // Force cleanup any existing Chrome processes that might be hanging
            if (PHP_OS === 'Linux') {
                // Kill any chrome processes that might be hanging
                exec('pkill -f chrome');
                exec('pkill -f chromium');
                exec('pkill -f chromedriver');
                // Wait a moment for processes to terminate
                sleep(2);
            }
            
            $options = (new ChromeOptions)->addArguments([
                '--headless',
                '--disable-gpu',
                '--window-size=1920,1080',
                "--user-agent={$userAgent}",
                "--user-data-dir={$tempUserDataDir}",
                '--no-sandbox',
                '--disable-dev-shm-usage',
                '--disable-extensions',
                '--disable-browser-side-navigation',
                '--disable-infobars',
                '--incognito',
                '--disable-web-security',
                '--disable-site-isolation-trials',
                '--disable-features=TranslateUI',
                '--ignore-certificate-errors',
                '--remote-debugging-port=0'
            ]);
            
            // Add experimental options to prevent hanging
            $options->setExperimentalOption('excludeSwitches', ['enable-automation', 'enable-logging']);
            $options->setExperimentalOption('prefs', [
                'profile.default_content_setting_values.notifications' => 2,
                'profile.managed_default_content_settings.images' => 2
            ]);
            
            $capabilities = DesiredCapabilities::chrome()->setCapability(ChromeOptions::CAPABILITY, $options);
            
            // Verify ChromeDriver endpoint - this should be running locally on the server
            $chromeDriverUrl = 'http://localhost:9515';
            Log::info('Connecting to ChromeDriver at: ' . $chromeDriverUrl);
            
            $driver = null;
            $browser = null;
            $maxRetries = 3;
            $retryCount = 0;
            $lastException = null;
            
            // Retry logic for creating the driver
            while ($retryCount < $maxRetries && $driver === null) {
                try {
                    if ($retryCount > 0) {
                        Log::info("Retry attempt {$retryCount} connecting to ChromeDriver");
                        // Generate a new temp directory on retry
                        $tempUserDataDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'chrome-data-' . microtime(true) . '-' . getmypid() . '-' . uniqid() . '-' . rand(10000, 99999) . '-retry' . $retryCount;
                        if (!file_exists($tempUserDataDir)) {
                            mkdir($tempUserDataDir, 0755, true);
                        }
                        Log::info('Using new temp directory: ' . $tempUserDataDir);
                        
                        // Update the user data dir option
                        $options = (new ChromeOptions)->addArguments([
                            '--headless',
                            '--disable-gpu',
                            '--window-size=1920,1080',
                            "--user-agent={$userAgent}",
                            "--user-data-dir={$tempUserDataDir}",
                            '--no-sandbox',
                            '--disable-dev-shm-usage',
                            '--disable-extensions',
                            '--disable-browser-side-navigation',
                            '--disable-infobars',
                            '--incognito',
                            '--disable-web-security',
                            '--disable-site-isolation-trials',
                            '--disable-features=TranslateUI',
                            '--ignore-certificate-errors',
                            '--remote-debugging-port=0'
                        ]);
                        $options->setExperimentalOption('excludeSwitches', ['enable-automation', 'enable-logging']);
                        $options->setExperimentalOption('prefs', [
                            'profile.default_content_setting_values.notifications' => 2,
                            'profile.managed_default_content_settings.images' => 2
                        ]);
                        $capabilities = DesiredCapabilities::chrome()->setCapability(ChromeOptions::CAPABILITY, $options);
                        
                        // Wait between retries
                        sleep(5);
                    }
                    
                    // Longer timeouts for RemoteWebDriver
                    $connectionTimeout = 180000; // 3 minutes
                    $requestTimeout = 180000;    // 3 minutes
                    
                    $driver = RemoteWebDriver::create($chromeDriverUrl, $capabilities, $connectionTimeout, $requestTimeout);
                    Log::info("Successfully created RemoteWebDriver instance");
                    
                    // If we reach here, driver creation was successful
                    break;
                    
                } catch (\Exception $e) {
                    $lastException = $e;
                    Log::warning("Error creating RemoteWebDriver (attempt {$retryCount}): " . $e->getMessage());
                    $retryCount++;
                    
                    // Clean up the temporary directory from failed attempt
                    if (file_exists($tempUserDataDir) && is_dir($tempUserDataDir)) {
                        $this->recursiveRemoveDir($tempUserDataDir);
                        Log::info('Cleaned up temp directory after failed attempt: ' . $tempUserDataDir);
                    }
                    
                    // Force kill Chrome processes again between retries
                    if (PHP_OS === 'Linux') {
                        exec('pkill -f chrome');
                        exec('pkill -f chromium');
                        exec('pkill -f chromedriver');
                        sleep(2);
                    }
                }
            }
            
            // If we couldn't create driver after all retries, throw the last exception
            if ($driver === null) {
                throw new \Exception("Failed to create RemoteWebDriver after {$maxRetries} attempts. Last error: " . 
                    ($lastException ? $lastException->getMessage() : "Unknown error"));
            }
            
            // Create browser with successful driver
            $browser = new Browser($driver);
            
            try {
                // Wrap the actual scraping in a try-finally to ensure cleanup
                Log::info("Visiting website...");
                $browser->visit('https://globe.adsbexchange.com');
                Log::info("Successfully visited website");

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
                
                Log::info("Successfully completed scraping for " . $this->icao);
            } finally {
                // Make sure browser and driver are always cleaned up
                try {
                    if ($browser) {
                        Log::info("Quitting browser...");
                        $browser->quit();
                        Log::info("Browser quit successfully");
                    } elseif ($driver) {
                        Log::info("Quitting driver directly...");
                        $driver->quit();
                        Log::info("Driver quit successfully");
                    }
                } catch (\Exception $e) {
                    Log::warning("Error cleaning up browser/driver: " . $e->getMessage());
                    
                    // Attempt force cleanup as a last resort
                    if (PHP_OS === 'Linux') {
                        exec('pkill -f chrome');
                        exec('pkill -f chromium');
                        exec('pkill -f chromedriver');
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error("Error scraping aircraft: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            
            // Force cleanup as a last resort for exception cases
            if (PHP_OS === 'Linux') {
                exec('pkill -f chrome');
                exec('pkill -f chromium');
                exec('pkill -f chromedriver');
            }
        } finally {
            // Clean up the temporary directory - move this outside any try/catch to ensure it always runs
            // if (file_exists($tempUserDataDir) && is_dir($tempUserDataDir)) {
            //     $this->recursiveRemoveDir($tempUserDataDir);
            //     Log::info('Cleaned up temp directory: ' . $tempUserDataDir);
            // }
        }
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