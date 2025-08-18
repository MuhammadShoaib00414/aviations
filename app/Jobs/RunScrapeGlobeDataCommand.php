<?php

namespace App\Jobs;

use Laravel\Dusk\Browser;
use Illuminate\Bus\Queueable;
use App\Models\FlightPosition;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Laravel\Dusk\Chrome\ChromeProcess;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Illuminate\Support\Facades\DB;

class RunScrapeGlobeDataCommand implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	private string $hex;
	private int $flightId;

	public function __construct(string $hex, int $flightId)
	{
		$this->hex = $hex;
		$this->flightId = $flightId;
	}

	public function handle(): void
	{ 
		// Clean up previous screenshots for this hex before starting
		$this->cleanupPreviousScreenshots();
		
		// Build URL using the provided ICAO hex
		$url = 'https://globe.adsbexchange.com/?icao=' . strtolower($this->hex);

		Log::info("Scraping Globe data for hex: {$this->hex}");
		$this->browse(function (Browser $browser) use ($url) {
			$browser->visit($url)
				->pause(5000);

			// Take screenshot after page load to verify it loaded correctly
			$this->takeScreenshot($browser->driver, 'page_loaded', $this->hex);
			
			// Wait for page elements to fully load
			sleep(2);

			$data = [
				'groundspeed'     => $browser->text('#selected_speed1'),
				'baro_altitude'   => $browser->text('#selected_altitude1'),
				'wgs84_altitude'  => $browser->text('#selected_altitude_geom1'),
				'vert_rate'       => $browser->text('#selected_vert_rate'),
				'track'           => $browser->text('#selected_track1'),
				'position'        => $browser->text('#selected_position'),
				'distance'        => $browser->text('#selected_sitedist2'),
				'scraped_at'      => now()->toDateTimeString(),
			];

			Log::info('Globe data scraped successfully:', $data);

			// Take screenshot after data extraction to show what was found
			$this->takeScreenshot($browser->driver, 'data_extracted', $this->hex);
			
			// Wait before processing data
			sleep(2);

			// Debug: Check if position data exists
			if (empty($data['position'])) {
				Log::warning("No position data found for hex: {$this->hex}. This might indicate the aircraft is not currently tracked.");
				// Take screenshot when no position data is found
				$this->takeScreenshot($browser->driver, 'no_position_data', $this->hex);
			}

			// Get flight and aircraft data
			$flight = DB::table('flights')->where('id', $this->flightId)->first();
			
			if (!$flight) {
				Log::error("Flight not found with ID: {$this->flightId}");
				return;
			}

			$aircraft = DB::table('aircraft')->where('id', $flight->aircraft_id)->first();
			$aircraft_type = DB::table('aircraft_types')->where('id', $flight->aircraft_type_id)->first();

			// Check if aircraft and aircraft_type exist
			if (!$aircraft) {
				Log::error("Aircraft not found with ID: {$flight->aircraft_id} for flight ID: {$this->flightId}");
				return;
			}

			if (!$aircraft_type) {
				Log::error("Aircraft type not found with ID: {$flight->aircraft_type_id} for flight ID: {$this->flightId}");
				return;
			}

			// Build flight info with null-safe access
			$flight_info = ($flight->flight_info ?? '') . ' ' . 
						  ($flight->call_sign ?? '') . ' ' . 
						  ($aircraft_type->icao ?? '') . ' (' . 
						  ($aircraft->icao_code ?? '') . ')';

			// Parse position data with error handling
			$lat = null;
			$lon = null;
			
			if (!empty($data['position'])) {
				// Handle format: "42.380°, -8.587°" or "40.863°, -0.113°"
				// Remove degree symbols and any other non-numeric characters except decimal points and minus signs
				$cleanPosition = preg_replace('/[^0-9.,-]/', '', $data['position']);
				$latlong = explode(',', $cleanPosition);
				
				if (count($latlong) >= 2) {
					$lat = trim($latlong[0]);
					$lon = trim($latlong[1]);
					
					// Ensure we only have valid numeric values
					$lat = filter_var($lat, FILTER_VALIDATE_FLOAT);
					$lon = filter_var($lon, FILTER_VALIDATE_FLOAT);
				}
			}

			// Validate coordinates
			if ($lat === false || $lon === false || $lat === null || $lon === null) {
				Log::error("Invalid position data for flight ID: {$this->flightId}. Position: " . ($data['position'] ?? 'null') . " | Parsed lat: " . ($lat ?? 'null') . ", lon: " . ($lon ?? 'null'));
				// Take screenshot when position validation fails
				$this->takeScreenshot($browser->driver, 'position_validation_failed', $this->hex);
				return;
			}

			// Wait before database operations
			sleep(2);

			// Insert flight position with Globe data
			try {
				DB::table('flight_positions')->insert([
					'flight_id' => $flight->id, 
					'label' => $flight_info, 
					'fr24_id' => null,
					'type' => 'live',
					'match' => 'begins',
					'lat' => $lat,  
					'lon' => $lon,
					'schd_from' => null,
					'schd_to' => null,
					'ac_type' => $aircraft_type->icao ?? null,
					'route' => null,
					'logo' => null,
					'reg' => $aircraft->icao_code ?? null, 
					'callsign' => $flight->call_sign ?? null,
					'flight' => isset($flight->call_sign) ? substr($flight->call_sign, 0, 3) : null, 
					'operator' => $flight->operator ?? null,
					'operator_id' => 5,
					'globe_groundspeed' => $data['groundspeed'],
					'globe_baro_altitude' => $data['baro_altitude'],
					'globe_wgs84_altitude' => $data['wgs84_altitude'],
					'globe_vert_rate' => $data['vert_rate'],
					'globe_track' => $data['track'],
					'globe_position' => $data['position'],
					'globe_distance' => $data['distance'],
					'globe_scraped_at' => now(),
					'last_updated_date' => now(),
					'created_at' => now(),
					'updated_at' => now(),
				]);

				Log::info("Flight position inserted successfully for flight ID: {$this->flightId}");
				
				// Wait before taking final screenshot
				sleep(2);
				
				// Take final screenshot to show successful completion
				$this->takeScreenshot($browser->driver, 'job_completed', $this->hex);
			} catch (\Exception $e) {
				Log::error("Database error for flight ID: {$this->flightId}. Error: " . $e->getMessage());
				// Take screenshot when database error occurs
				$this->takeScreenshot($browser->driver, 'database_error', $this->hex);
				throw $e; // Re-throw to mark job as failed
			}
		});
	}
	protected function browse(\Closure $callback)
    {
        // $options = (new ChromeOptions)->addArguments([
        //     '--disable-gpu',
        //     '--headless',
        //     '--no-sandbox',
        //     '--disable-dev-shm-usage'
        // ]);

		set_time_limit(0);

        Log::info('Starting globe scrape for: ' . $this->hex);

        $userAgents = [
            'Mozilla/5.0 ...',
            'Mozilla/5.0 ...',
            'Mozilla/5.0 ...',
        ];
        $userAgent = $userAgents[array_rand($userAgents)];

        // Create a unique directory path using system's temporary directory
        $tempUserDataDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'chrome-user-data-' . uniqid() . '-' . rand(1000, 9999);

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
            '--disable-extensions',
            '--disable-plugins',
            '--disable-images',
            '--disable-javascript',
            '--disable-background-timer-throttling',
            '--disable-backgrounding-occluded-windows',
            '--disable-renderer-backgrounding',
        ]);

        $capabilities = DesiredCapabilities::chrome();
        $capabilities->setCapability(ChromeOptions::CAPABILITY, $options);
        $capabilities->setCapability('w3c', true);

        $driver = RemoteWebDriver::create('http://localhost:9515', $capabilities);

        $browser = new Browser($driver);

        try {
            $callback($browser);
        } finally {
            try {
                $browser->quit();
            } catch (\Exception $e) {
                Log::warning('Error closing browser: ' . $e->getMessage());
            }
            
            // Clean up the temporary directory
            $this->cleanupTempDirectory($tempUserDataDir);
        }
    }

    /**
     * Clean up temporary Chrome user data directory
     */
    private function cleanupTempDirectory($directory)
    {
        try {
            if (file_exists($directory)) {
                $this->deleteDirectoryRecursively($directory);
                Log::info('Cleaned up temp directory: ' . $directory);
            }
        } catch (\Exception $e) {
            Log::warning('Error cleaning up temp directory: ' . $e->getMessage());
        }
    }

    /**
     * Recursively delete a directory and its contents
     */
    private function deleteDirectoryRecursively($directory)
    {
        if (!is_dir($directory)) {
            return;
        }

        $files = array_diff(scandir($directory), ['.', '..']);
        
        foreach ($files as $file) {
            $path = $directory . DIRECTORY_SEPARATOR . $file;
            
            if (is_dir($path)) {
                $this->deleteDirectoryRecursively($path);
            } else {
                unlink($path);
            }
        }
        
        rmdir($directory);
    }

	protected function takeScreenshot($driver, $step, $icao)
    {
        $timestamp = date('His');
        $rand = rand(100, 999);
        
        // Create hex-specific subdirectory for better organization
        $hexDir = public_path("flight-position-screenshot/{$icao}");
        if (!file_exists($hexDir)) {
            mkdir($hexDir, 0755, true);
        }
        
        $publicScreenshotPath = "{$hexDir}/{$step}-{$timestamp}-{$rand}.png";

        $driver->takeScreenshot($publicScreenshotPath);
        Log::info("Screenshot saved for step '{$step}': " . $publicScreenshotPath);
    }

	protected function cleanupPreviousScreenshots()
	{
		$totalCleaned = 0;
		
		// Clean up hex-specific subdirectory
		$screenshotDir = public_path("flight-position-screenshot/{$this->hex}");
		if (is_dir($screenshotDir)) {
			$files = array_diff(scandir($screenshotDir), array('.', '..'));
			$totalCleaned += count($files);
			foreach ($files as $file) {
				(is_dir("$screenshotDir/$file")) ? $this->deleteDirectory("$screenshotDir/$file") : unlink("$screenshotDir/$file");
			}
			rmdir($screenshotDir);
		}
		
		// Also clean up old screenshots with previous naming convention (hex-step-timestamp-random.png)
		$mainDir = public_path("flight-position-screenshot");
		if (is_dir($mainDir)) {
			$files = array_diff(scandir($mainDir), array('.', '..'));
			foreach ($files as $file) {
				if (strpos($file, $this->hex . '-') === 0) {
					unlink($mainDir . '/' . $file);
					$totalCleaned++;
				}
			}
		}
		
		if ($totalCleaned > 0) {
			Log::info("Cleaned up {$totalCleaned} previous screenshots for hex: {$this->hex}");
		} else {
			Log::info("No previous screenshots found to clean up for hex: {$this->hex}");
		}
	}

	protected function deleteDirectory($dir)
	{
		if (!is_dir($dir)) {
			return false;
		}
		$files = array_diff(scandir($dir), array('.', '..'));
		foreach ($files as $file) {
			(is_dir("$dir/$file")) ? $this->deleteDirectory("$dir/$file") : unlink("$dir/$file");
		}
		return rmdir($dir);
	}
}



