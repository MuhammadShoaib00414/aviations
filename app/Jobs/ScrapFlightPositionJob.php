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

        $options = (new ChromeOptions)->addArguments([
            '--headless',
            '--disable-gpu',
            '--window-size=1920,1080',
            "--user-agent={$userAgent}",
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
            $browser->waitFor('#column_lat_cb', 5000)->click('#column_lat_cb');
            $browser->waitFor('#column_lon_cb', 5000)->click('#column_lon_cb');
            $browser->waitFor('#tabs', 5000)->press('#ui-id-2');
            $browser->waitFor('#planesTable', 5000);

            $browser->type('#filters_callsign_input', $this->call_sign)
                ->press('#filters_callsign button[type="submit"]');

            $data = $browser->script("
                return Array.from(document.querySelectorAll('#planesTable > tbody > tr')).map(row => {
                    const cols = row.querySelectorAll('td');
                    return {
                        lat: cols[7]?.innerText.trim(),
                        long: cols[8]?.innerText.trim()
                    };
                });
            ");

            $flight = Flight::where('call_sign', $this->call_sign)->first();
            $flight_id = $flight->id ?? 0;

            foreach ($data[0] as $row) {
                FlightPosition::updateOrCreate(
                    ['flight_id' => $flight_id],
                    [
                        'flight_id' => $flight_id,
                        'lat' => $row['lat'],
                        'long' => $row['long'], // Corrected this line
                        'last_updated_date' => now(),
                    ]
                );
            }

        } catch (\Exception $e) {
            Log::error("Error scraping aircraft: " . $e->getMessage());
        } finally {
            $browser->quit();
        }
    }
}