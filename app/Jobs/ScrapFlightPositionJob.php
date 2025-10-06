<?php

namespace App\Jobs;

use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use App\Models\Admin\Aircraft;
use App\Models\Admin\Flight;
use App\Models\Admin\MasterAircraftType;
use App\Models\FlightPosition;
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
use Illuminate\Support\Facades\Storage;

class ScrapFlightPositionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $name;
    protected $flightId;
    protected $callSign;

    public function __construct($name, $flightId = null, $callSign = null)
    {
        $this->name = $name;
        $this->flightId = $flightId;
        $this->callSign = $callSign;
    }

    /**
     * Take a screenshot and save it to storage
     */


    public function handle()
    {
        // dd($this->name);
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://flightradar24-com.p.rapidapi.com/v2/flights/search?query={$this->name}",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "x-rapidapi-host: flightradar24-com.p.rapidapi.com",
                // paid key
                "x-rapidapi-key: 550a1cda1fmsh2b9e04f44b24353p104a7cjsn52fc97fc0488"
                // free key
                // "x-rapidapi-key: d55f1e3125msh941df03a21296c3p155fd1jsn93fb7c1fdf12"
            ],
        ]);
       
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        if ($err) {
            // Log::error("Flight scraping error for {$this->name}: $err");
            return;
        }
        $data = json_decode($response, true);

        Log::info("Flight scraping response for flight_info {$this->name}: " . json_encode($data)); 
    
        if (!isset($data['results']) || !is_array($data['results'])) {
            // Log::warning("Unexpected API response for {$this->name}: " . $response);
            return;
        }
        // Filter 'live' and 'schedule' type results
        $liveFlights = array_filter($data['results'], function ($flight) {
            return $flight['type'] === 'live';
        });

        $dataFound = false;
        foreach ($liveFlights as $flight) {
            $detail = $flight['detail'] ?? null;
         if (isset($detail) && ($detail['flight'] == $this->name)) {

            FlightPosition::create([
                'flight_id' => $this->flightId,
                'label' => $flight['label'] ?? null,
                'fr24_id' => $flight['id'] ?? null,
                'type' => $flight['type'] ?? 'live',
                'match' => $flight['match'] ?? null,
                'lat' => $detail['lat'] ?? null,
                'lon' => $detail['lon'] ?? null,
                'schd_from' => $detail['schd_from'] ?? null,
                'schd_to' => $detail['schd_to'] ?? null,
                'ac_type' => $detail['ac_type'] ?? null,
                'route' => $detail['route'] ?? null,
                'logo' => $detail['logo'] ?? null,
                'reg' => $detail['reg'] ?? null,
                'callsign' => $detail['callsign'] ?? null,
                'flight' => $detail['flight'] ?? null,
                'operator' => $detail['operator'] ?? null,
                'operator_id' => $detail['operator_id'] ?? null,
                'last_updated_date' => now(),
            ]);
            // Log::info("Flight position data found and saved using flight_info: {$this->name}");
            $dataFound = true;
        }
            
        }

        // If no data found with flight_info and callsign is available, try with callsign
        if (!$dataFound && !empty($this->callSign)) {
            // Log::info("No data found for flight_info: {$this->name}, trying with callsign: {$this->callSign}");
            $this->tryWithCallsign();
        }
        // dd($this->name);
        // set_time_limit(0);

        // // Log::info('Starting aircraft scrape for: ' . $this->name);

        // $userAgents = [
        //     'Mozilla/5.0 ...',
        //     'Mozilla/5.0 ...',
        //     'Mozilla/5.0 ...',
        // ];
        // $userAgent = $userAgents[array_rand($userAgents)];

        // // Create a unique directory path using system's temporary directory
        // $tempUserDataDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'chrome-user-data-' . uniqid() . rand(1000, 9999);

        // // Create the directory if it doesn't exist
        // if (!file_exists($tempUserDataDir)) {
        //     mkdir($tempUserDataDir, 0755, true);
        // }

        // Log::info('Using temp directory: ' . $tempUserDataDir);

        // $options = (new ChromeOptions)->addArguments([
        //     '--headless',
        //     '--headless=new',
        //     '--disable-gpu',
        //     '--window-size=1920,1080',
        //     "--user-agent={$userAgent}",
        //     "--user-data-dir={$tempUserDataDir}",
        //     '--no-sandbox',
        //     '--disable-dev-shm-usage',
        // ]);

        // $capabilities = DesiredCapabilities::chrome();
        // $capabilities->setCapability('goog:chromeOptions', $options->toArray());
        // $capabilities->setCapability('w3c', true); // Add this line

        // $capabilities = DesiredCapabilities::chrome()->setCapability(ChromeOptions::CAPABILITY, $options);

        // // Verify ChromeDriver endpoint
        // $chromeDriverUrl = 'http://localhost:9515';
        // // $chromeDriverUrl = 'http://localhost:9515/wd/hub';
        // Log::info('Connecting to ChromeDriver at: ' . $chromeDriverUrl);

        // $driver = RemoteWebDriver::create($chromeDriverUrl, $capabilities);
        // $browser = new Browser($driver);
        // $rand = rand(1000, 9999);

        // // Take initial screenshot
        // $this->takeScreenshot($driver, 'initial', $this->name);


        // try {
        //     $browser->visit('https://globe.adsbexchange.com');
        //     $this->takeScreenshot($driver, 'page-loaded', $this->name);

        //     for ($i = 0; $i < 10; $i++) {
        //         $browser->waitFor('.ol-zoom-out', 5000)->press('.ol-zoom-out');
        //     }
        //     $this->takeScreenshot($driver, 'zoomed-out', $this->name);

        //     $browser->waitFor('#tabs', 5000)->press('#ui-id-3');
        //     $this->takeScreenshot($driver, 'column-tab', $this->name);

        //     $browser->waitFor('#column_registration_cb', 5000)->click('#column_registration_cb');
        //     $browser->waitFor('#column_squawk_cb', 5000)->click('#column_squawk_cb');
        //     $browser->waitFor('#column_vert_rate_cb', 5000)->click('#column_vert_rate_cb');
        //     $browser->waitFor('#column_track_cb', 5000)->click('#column_track_cb');
        //     $browser->waitFor('#column_msgs_cb', 5000)->click('#column_msgs_cb');

        //     $browser->waitFor('#column_seen_cb', 5000)->click('#column_seen_cb');
        //     $browser->waitFor('#column_rssi_cb', 5000)->click('#column_rssi_cb');

        //     $browser->waitFor('#column_lat_cb', 5000)->click('#column_lat_cb');
        //     $browser->waitFor('#column_lon_cb', 5000)->click('#column_lon_cb');

        //     $browser->waitFor('#column_data_source_cb', 5000)->click('#column_data_source_cb');
        //     $browser->waitFor('#column_military_cb', 5000)->click('#column_military_cb');
        //     $this->takeScreenshot($driver, 'columns-configured', $this->name);

        //     $browser->waitFor('#tabs', 5000)->press('#ui-id-2');
        //     $browser->waitFor('#planesTable', 5000);
        //     $this->takeScreenshot($driver, 'planes-table', $this->name);

        //     $browser->type('#filters_registration_input', $this->name)
        //         ->press('#filters_registration button[type="submit"]');
        //     $this->takeScreenshot($driver, 'filter-applied', $this->name);
        //     $browser->waitFor('#expand_sidebar_button', 5000)->press('#expand_sidebar_button');
        //     $this->takeScreenshot($driver, 'expand_sidebar_button', $this->name);
        //     $data = $browser->script("
        //         return Array.from(document.querySelectorAll('#planesTable > tbody > tr')).map(row => {
        //             const cols = row.querySelectorAll('td');
        //             return {
        //                 hex_id: cols[0]?.innerText.trim(),
        //                 callsign: cols[2]?.innerText.trim(),
        //                 registration: cols[3]?.innerText.trim(),
        //                 type: cols[4]?.innerText.trim(),
        //                 squawk: cols[5]?.innerText.trim(),
        //                 altitude: cols[6]?.innerText.trim(),
        //                 speed: cols[7]?.innerText.trim(),
        //                 vertical_rate: cols[8]?.innerText.trim(),
        //                 distance: cols[9]?.innerText.trim(),
        //                 track: cols[10]?.innerText.trim(),
        //                 messages: cols[11]?.innerText.trim(),
        //                 seen: cols[12]?.innerText.trim(),
        //                 rssi: cols[13]?.innerText.trim(),
        //                 lat: cols[14]?.innerText.trim(),
        //                 long: cols[15]?.innerText.trim(),
        //                 source: cols[16]?.innerText.trim(),
        //                 mil: cols[17]?.innerText.trim(),
        //                 wind_direction: cols[18]?.innerText.trim(),
        //                 wind_speed: cols[19]?.innerText.trim(),
        //             };
        //         });
        //     ");
        //     $this->takeScreenshot($driver, 'data-captured', $this->name);

        //     foreach ($data[0] as $row) {
        //         FlightPosition::updateOrCreate(
        //             [
        //                 'flight_id' => $this->flightId,
        //                 'hex_id' => $row['hex_id'],
        //             ],
        //             [
        //                 'callsign' => $row['callsign'],
        //                 // 'hex_id' => $row['hex_id'],
        //                 'registration' => $row['registration'],
        //                 'type' => $row['type'],
        //                 'squawk' => $row['squawk'],
        //                 'altitude' => (int) $row['altitude'],
        //                 'speed' => (int) $row['speed'],
        //                 'vertical_rate' => (int) $row['vertical_rate'],
        //                 'distance' => (float) $row['distance'],
        //                 'track' => (int) $row['track'],
        //                 'messages' => (int) $row['messages'],
        //                 'seen' => $row['seen'],
        //                 'rssi' => (float) $row['rssi'],
        //                 'lat' => (float) $row['lat'],
        //                 'long' => (float) $row['long'],
        //                 'source' => $row['source'],
        //                 'mil' => strtolower($row['mil']) === 'yes',
        //                 'wind_direction' => (int) $row['wind_direction'],
        //                 'wind_speed' => (int) $row['wind_speed'],
        //                 'last_updated_date' => now(),
        //             ]
        //         );
        //     }
        //     $this->takeScreenshot($driver, 'process-complete', $this->name);

        // } catch (\Exception $e) {
        //     $this->takeScreenshot($driver, 'error-occurred', $this->name);
        //     Log::error("Error scraping aircraft: " . $e->getMessage());
        // } finally {
        //     $browser->quit();

        //     // Clean up the temporary directory
        //     if (file_exists($tempUserDataDir) && is_dir($tempUserDataDir)) {
        //         $this->recursiveRemoveDir($tempUserDataDir);
        //         Log::info('Cleaned up temp directory: ' . $tempUserDataDir);
        //     }
        // }
    }

    /**
     * Try to fetch flight data using callsign as fallback
     */
    protected function tryWithCallsign()
    {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://flightradar24-com.p.rapidapi.com/v2/flights/search?query={$this->callSign}",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "x-rapidapi-host: flightradar24-com.p.rapidapi.com",
                // paid key
                "x-rapidapi-key: 550a1cda1fmsh2b9e04f44b24353p104a7cjsn52fc97fc0488"
                // free key
                // "x-rapidapi-key: d55f1e3125msh941df03a21296c3p155fd1jsn93fb7c1fdf12"
            ],
        ]);
       
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        
        if ($err) {
            // Log::error("Flight scraping error for callsign {$this->callSign}: $err");
            return;
        }
        
        $data = json_decode($response, true);
        Log::info("Flight scraping response for callsign {$this->callSign}: " . json_encode($data)); 
    
        if (!isset($data['results']) || !is_array($data['results'])) {
            // Log::warning("Unexpected API response for callsign {$this->callSign}: " . $response);
            return;
        }
        
        // Filter only 'live' type result
        $liveFlights = array_filter($data['results'], function ($flight) {
            return $flight['type'] === 'live';
        });

        foreach ($liveFlights as $flight) {
            $detail = $flight['detail'] ?? null;
            if (isset($detail) && ($detail['flight'] == $this->callSign)) {
                FlightPosition::create([
                    'flight_id' => $this->flightId,
                    'label' => $flight['label'] ?? null,
                    'fr24_id' => $flight['id'] ?? null,
                    'type' => $flight['type'] ?? 'live',
                    'match' => $flight['match'] ?? null,
                    'lat' => $detail['lat'] ?? null,
                    'lon' => $detail['lon'] ?? null,
                    'schd_from' => $detail['schd_from'] ?? null,
                    'schd_to' => $detail['schd_to'] ?? null,
                    'ac_type' => $detail['ac_type'] ?? null,
                    'route' => $detail['route'] ?? null,
                    'logo' => $detail['logo'] ?? null,
                    'reg' => $detail['reg'] ?? null,
                    'callsign' => $detail['callsign'] ?? null,
                    'flight' => $detail['flight'] ?? null,
                    'operator' => $detail['operator'] ?? null,
                    'operator_id' => $detail['operator_id'] ?? null,
                    'last_updated_date' => now(),
                ]);
                // Log::info("Flight position data found and saved using callsign: {$this->callSign}");
            }
        }
    }

    //     protected function takeScreenshot($driver, $step, $icao)
//     {
//         $timestamp = date('His');
//         $rand = rand(100, 999);
//         $publicScreenshotPath = public_path("flight-position-screenshot/{$icao}-{$step}-{$timestamp}-{$rand}.png");

    //         if (!file_exists(dirname($publicScreenshotPath))) {
//             mkdir(dirname($publicScreenshotPath), 0755, true);
//         }

    //         $driver->takeScreenshot($publicScreenshotPath);
//         Log::info("Screenshot saved for step '{$step}': " . $publicScreenshotPath);
//     }

    //     protected function recursiveRemoveDir($dir)
//     {
//         if (is_dir($dir)) {
//             $objects = scandir($dir);
//             foreach ($objects as $object) {
//                 if ($object != "." && $object != "..") {
//                     if (is_dir($dir . DIRECTORY_SEPARATOR . $object)) {
//                         $this->recursiveRemoveDir($dir . DIRECTORY_SEPARATOR . $object);
//                     } else {
//                         unlink($dir . DIRECTORY_SEPARATOR . $object);
//                     }
//                 }
//             }
//             rmdir($dir);
//             return true;
//         }
//         return false;
//     }
}