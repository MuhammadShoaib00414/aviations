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

class ScrapFlightPositionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $call_sign;

    public function __construct($call_sign)
    {
        $this->call_sign = $call_sign;
    }

    public function handle()
    {

        // dd($this->call_sign);
        set_time_limit(0);

        Log::info('Starting flight scrape for: ' . $this->call_sign);

        $userAgents = [
            'Mozilla/5.0 ...',
            'Mozilla/5.0 ...',
            'Mozilla/5.0 ...',
        ];
        $userAgent = $userAgents[array_rand($userAgents)];

        $tempUserDataDir = '/tmp/chrome-user-data-' . uniqid();
        $options = (new ChromeOptions)->addArguments([
             '--headless',
            '--disable-gpu',
            '--window-size=1920,1080',
            "--user-agent={$userAgent}",
            "--user-data-dir={$tempUserDataDir}", // ← temporary unique path
        ]);

        $capabilities = DesiredCapabilities::chrome()->setCapability(ChromeOptions::CAPABILITY, $options);
        $driver = RemoteWebDriver::create('http://localhost:9515', $capabilities);
        $browser = new Browser($driver);

        try {
            $browser->visit('https://globe.adsbexchange.com');

            for ($i = 0; $i < 8; $i++) {
                $browser->waitFor('.ol-zoom-out', 5000)->press('.ol-zoom-out');
            }

            $browser->waitFor('#tabs', 5000)->press('#ui-id-3');
            $browser->waitFor('#column_registration_cb', 5000)->click('#column_registration_cb');
            $browser->waitFor('#column_squawk_cb', 5000)->click('#column_squawk_cb');
            $browser->waitFor('#column_vert_rate_cb', 5000)->click('#column_vert_rate_cb');
            $browser->waitFor('#column_track_cb', 5000)->click('#column_track_cb');
            $browser->waitFor('#column_msgs_cb', 5000)->click('#column_msgs_cb');

            $browser->waitFor('#column_seen_cb', 5000)->click('#column_seen_cb');
            $browser->waitFor('#column_rssi_cb', 5000)->click('#column_rssi_cb');

            $browser->waitFor('#column_lat_cb', 5000)->click('#column_lat_cb');
            $browser->waitFor('#column_lon_cb', 5000)->click('#column_lon_cb');

            $browser->waitFor('#column_data_source_cb', 5000)->click('#column_data_source_cb');
            $browser->waitFor('#column_military_cb', 5000)->click('#column_military_cb');



            $browser->waitFor('#tabs', 5000)->press('#ui-id-2');
            $browser->waitFor('#planesTable', 5000);

            $browser->type('#filters_callsign_input', $this->call_sign)
                ->press('#filters_callsign button[type="submit"]');

            $data = $browser->script("
                return Array.from(document.querySelectorAll('#planesTable > tbody > tr')).map(row => {
                    const cols = row.querySelectorAll('td');
                    return {
                        hex_id: cols[0]?.innerText.trim(),
                        callsign: cols[2]?.innerText.trim(),
                        registration: cols[3]?.innerText.trim(),
                        type: cols[4]?.innerText.trim(),
                        squawk: cols[5]?.innerText.trim(),
                        altitude: cols[6]?.innerText.trim(),
                        speed: cols[7]?.innerText.trim(),
                        vertical_rate: cols[8]?.innerText.trim(),
                        distance: cols[9]?.innerText.trim(),
                        track: cols[10]?.innerText.trim(),
                        messages: cols[11]?.innerText.trim(),
                        seen: cols[12]?.innerText.trim(),
                        rssi: cols[13]?.innerText.trim(),
                        lat: cols[14]?.innerText.trim(),
                        long: cols[15]?.innerText.trim(),
                        source: cols[16]?.innerText.trim(),
                        mil: cols[17]?.innerText.trim(),
                        wind_direction: cols[18]?.innerText.trim(),
                        wind_speed: cols[19]?.innerText.trim(),
                    };
                });
            ");

            $flight = Flight::where('call_sign', $this->call_sign)->first();
            $flight_id = $flight->id ?? 0;

            foreach ($data[0] as $row) {
                FlightPosition::create([
                    'flight_id' => $flight_id,
                    'hex_id' => $row['hex_id'],
                    'callsign' => $row['callsign'],
                    'registration' => $row['registration'],
                    'type' => $row['type'],
                    'squawk' => $row['squawk'],
                    'altitude' => (int) $row['altitude'],
                    'speed' => (int) $row['speed'],
                    'vertical_rate' => (int) $row['vertical_rate'],
                    'distance' => (float) $row['distance'],
                    'track' => (int) $row['track'],
                    'messages' => (int) $row['messages'],
                    'seen' => $row['seen'],
                    'rssi' => (float) $row['rssi'],
                    'lat' => (float) $row['lat'],
                    'long' => (float) $row['long'],
                    'source' => $row['source'],
                    'mil' => strtolower($row['mil']) === 'yes',
                    'wind_direction' => (int) $row['wind_direction'],
                    'wind_speed' => (int) $row['wind_speed'],
                    'last_updated_date' => now(),
                ]);
            }


        } catch (\Exception $e) {
            Log::error("Error scraping aircraft: " . $e->getMessage());
        } finally {
            // $browser->quit();
        }
    }
}