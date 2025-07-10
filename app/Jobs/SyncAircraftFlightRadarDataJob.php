<?php

namespace App\Jobs;

use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\MasterAircraftType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Exception;

class SyncAircraftFlightRadarDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info("Starting FlightRadar24 aircraft data sync for all matching records");

            // Get aircraft records that have iata_code but no hex_code
            $aircraftRecords = Aircraft::whereNotNull('iata_code')
                // ->where('iata_code', '=', 'SEKHP')
              
                ->get();

          
            Log::info("Found {$aircraftRecords->count()} aircraft records to process");

            foreach ($aircraftRecords as $aircraft) {
                $this->processAircraft($aircraft);
                
                // Add a small delay to avoid overwhelming the API
                sleep(1);
            }

            Log::info("Completed FlightRadar24 aircraft data sync");

        } catch (Exception $e) {
            Log::error("Error in SyncAircraftFlightRadarDataJob: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            throw $e;
        }
    }

    /**
     * Process individual aircraft record
     */
    protected function processAircraft(Aircraft $aircraft): void
    {
        try {
            Log::info("Processing aircraft: {$aircraft->iata_code} with IATA code: {$aircraft->iata_code}");

            $apiData = $this->callFlightRadarApi($aircraft->iata_code);
            
            
            if (!$apiData) {
                Log::warning("No data received from API for aircraft: {$aircraft->iata_code}");
                return;
            }

            // Update aircraft with hex_code
            if (!empty($apiData['hex'])) {
                $aircraft->update(['hex_code' => $apiData['hex']]);
                Log::info("Updated hex_code for aircraft {$aircraft->iata_code}: {$apiData['hex']}");
            }

            // Handle equip (aircraft type) data
            if (!empty($apiData['equip'])) {
                $this->handleEquipData($aircraft, $apiData['equip']);
            }

        } catch (Exception $e) {
            Log::error("Error processing aircraft {$aircraft->name}: " . $e->getMessage());
        }
    }

    /**
     * Call FlightRadar24 API
     */
    protected function callFlightRadarApi(string $iataCode): ?array
    {
        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'x-rapidapi-host' => 'flightradar24-com.p.rapidapi.com',
                    'x-rapidapi-key' => 'd55f1e3125msh941df03a21296c3p155fd1jsn93fb7c1fdf12'
                ])
                ->get('https://flightradar24-com.p.rapidapi.com/v2/flights/search', [
                    'query' => $iataCode
                ]);

            if ($response->successful()) {
                $data = $response->json();
              
                // Extract first result if available
                if (!empty($data['results'][0]['detail'])) {
                    $aircraftData = ($data['results'][0]['detail']) ?? null;
                    
                    if ($aircraftData) {
                        return [
                            'hex' => $aircraftData['hex'] ?? null,
                            'equip' => $aircraftData['equip'] ?? null
                        ];
                    }
                }
                
                Log::warning("No aircraft data found in API response for IATA code: {$iataCode}");
                return null;
                
            } else {
                Log::error("API request failed for IATA code {$iataCode}. Status: {$response->status()}");
                return null;
            }

        } catch (Exception $e) {
            Log::error("Exception calling FlightRadar24 API for IATA code {$iataCode}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Handle aircraft type (equip) data
     */
    protected function handleEquipData(Aircraft $aircraft, string $equipCode): void
    {
        try {
            Log::info("Handling equip code: {$equipCode} for aircraft: {$aircraft->name}");

            // Create/update master aircraft type (same logic as existing job)
            $aircraft_type_master = MasterAircraftType::updateOrCreate(
                ['icao' => $equipCode]
            );

            // Create/update aircraft type (same logic as existing job)
            $aircraftType = AircraftType::updateOrCreate(
                ['icao' => $equipCode, 'airline_id' => $aircraft->airline_id],
                [
                    'airline_id' => $aircraft->airline_id,
                    'name' => $aircraft_type_master->name,
                    'aircraft_type_master_id' => $aircraft_type_master->id,
                    'iata_name' => $aircraft_type_master->iata,
                ]
            );

            // Update aircraft with the aircraft type id
            $aircraft->update(['aircraft_type_id' => $aircraftType->id]);
            
            Log::info("Updated aircraft type for {$equipCode}, aircraft type_id: {$aircraftType->id}");

        } catch (Exception $e) {
            Log::error("Error handling equip data for {$equipCode}: " . $e->getMessage());
        }
    }

    /**
     * The job failed to process.
     */
    public function failed(Exception $exception): void
    {
        Log::error("SyncAircraftFlightRadarDataJob failed: " . $exception->getMessage());
    }
} 