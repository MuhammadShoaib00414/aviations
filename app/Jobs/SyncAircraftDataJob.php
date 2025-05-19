<?php
namespace App\Jobs;

use App\Models\Admin\Airline;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\MasterAircraftType;
use Illuminate\Support\Facades\Log;

class SyncAircraftDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $airline_id = 1; // Change if dynamic

    public function handle()
    {
        $response = Http::get('https://dh.avsysdev.com/api/sync-aircraft-data');
        // dd($response);  
        if ($response->successful()) {
            $data = $response->json();
    
            // Step 1: Sync Aircraft Types ,g,,g,g
            foreach ($data['aircraft_types'] as $type) {
                $aircraft_type_master = MasterAircraftType::updateOrCreate(
                    ['icao' => $type['icao']],
                    [
                        'name' => $type['name'] ?? '',
                        'iata' => $type['iata_name'] ?? null,
                    ]
                );
    
                $airline = Airline::where('icao', $type['icao'])->first();
                $airline_id = $airline->id ?? 0;
    
                AircraftType::updateOrCreate(
                    ['icao' => $type['icao'], 'airline_id' => $airline_id],
                    [
                        'airline_id' => $airline_id,
                        'name' => $type['name'] ?? '',
                        'aircraft_type_master_id' => $aircraft_type_master->id,
                        'iata_name' => $type['iata_name'] ?? null,
                    ]
                );
            }
    
            // Step 2: Sync Aircrafts
            foreach ($data['aircrafts'] as $row) {
                // Identify related AircraftType
                $aircraftType = AircraftType::where('icao', $row['type'])->first();
  
                $mvt_name = str_replace('-', '', $row['icao_code']);
    
                Aircraft::updateOrCreate(
                    ['icao_code' => $row['icao_code']],
                    [
                        'name' => $row['icao_code'],
                        'icao_code' =>  $row['icao_code'],
                        'iata_code' => $mvt_name,
                        'mvt_name' => $mvt_name,
                        'airline_id' => $aircraftType?->airline_id ?? 0, // Get airline from AircraftType
                        'aircraft_type_id' => $aircraftType?->id,
                        'hex_code' => $row['hexaId'] ?? null,
                    ]
                );
            }
    
        } else {
            Log::error('Failed to sync aircraft data. Response: ' . $response->body());
        }
    }
    

}
