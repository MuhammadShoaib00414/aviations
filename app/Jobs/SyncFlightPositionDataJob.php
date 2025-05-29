<?php
namespace App\Jobs;

use App\Models\Admin\Airline;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\Aircraft;
use App\Models\AircraftType;
use App\Models\MasterAircraftType;
use Illuminate\Support\Facades\Log;

class SyncFlightPositionDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $airline_id = 1; // Change if dynamic

    public function handle()
    {
        $response = Http::get('https://dh.avsysdev.com/api/sync-flight-position');
        Log::info('Syncing flight position data');
        if ($response->successful()) {
            $data = $response->json();
    // dd($data);
            // Step 1: Sync Aircraft Types
            foreach ($data['flightspositions'] as $item) {
                \App\Models\FlightPosition::updateOrCreate(
                    [
                        'flight_id' => $item['flight_id'] ?? null,
                    ],
                    [
                        'lat' => $item['lat'] ?? null,
                        'long' => $item['long'] ?? null,
                        'last_updated_date' => $item['last_updated_date'] ?? null,
                        'hex_id' => $item['hex_id'] ?? null,
                        'callsign' => $item['callsign'] ?? null,
                        'registration' => $item['registration'] ?? null,
                        'type' => $item['type'] ?? null,
                        'squawk' => $item['squawk'] ?? null,
                        'altitude' => $item['altitude'] ?? null,
                        'speed' => $item['speed'] ?? null,
                        'vertical_rate' => $item['vertical_rate'] ?? null,
                        'distance' => $item['distance'] ?? null,
                        'track' => $item['track'] ?? null,
                        'messages' => $item['messages'] ?? null,
                        'seen' => $item['seen'] ?? null,
                        'rssi' => $item['rssi'] ?? null,
                        'source' => $item['source'] ?? null,
                        'mil' => $item['mil'] ?? null,
                        'wind_direction' => $item['wind_direction'] ?? null,
                        'wind_speed' => $item['wind_speed'] ?? null,
                        
                    ]
                );
            }
            
        } else {
            Log::error('Failed to sync aircraft data. Response: ' . $response->body());
        }
    }
    

}
