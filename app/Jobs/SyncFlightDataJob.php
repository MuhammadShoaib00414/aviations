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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SyncFlightDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public function handle()
    {
        $response = Http::get('https://avsysdev.com/api/sync-flight-data');

        if ($response->successful()) {
            $data = $response->json();
        
            if (isset($data['flight']) && is_array($data['flight'])) {
                DB::transaction(function () use ($data) {
                    foreach ($data['flight'] as $flight) {
                        // Only insert if this flight ID doesn't exist
                        DB::table('flights')->updateOrInsert(
                            ['id' => $flight['id']], // match condition
                            $flight // fields to insert or update
                        );
                    }
        
                    Log::info('Flight data sync complete');
                });
            } else {
                Log::warning('Flight data format invalid', ['response' => $data]);
            }
        } else {
            Log::error('Flight data API request failed', ['status' => $response->status()]);
        }
        
    }



}
