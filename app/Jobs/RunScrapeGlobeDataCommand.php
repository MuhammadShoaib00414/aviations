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
		// Build URL using the provided ICAO hex
		$url = 'https://globe.adsbexchange.com/?icao=' . strtolower($this->hex);

		$this->browse(function (Browser $browser) use ($url) {
			$browser->visit($url)
				->pause(5000);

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

			// Debug: Check if position data exists
			if (empty($data['position'])) {
				Log::warning("No position data found for hex: {$this->hex}. This might indicate the aircraft is not currently tracked.");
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
				return;
			}

			// Insert flight position with Globe data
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
		});
	}
	protected function browse(\Closure $callback)
    {
        $options = (new ChromeOptions)->addArguments([
            '--disable-gpu',
            '--headless',
            '--no-sandbox',
            '--disable-dev-shm-usage'
        ]);

        $capabilities = DesiredCapabilities::chrome()->setCapability(ChromeOptions::CAPABILITY, $options);
        $driver = RemoteWebDriver::create('http://localhost:9515', $capabilities);

        $browser = new Browser($driver);

        try {
            $callback($browser);
        } finally {
            $browser->quit();
        }
    }
}



