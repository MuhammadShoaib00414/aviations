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
    
            // Step 1: Truncate the flights table
            DB::table('flights')->truncate();
    
            // Step 2: Insert all flight records (assuming structure matches table columns)
            DB::table('flights')->insert($data['flight']);
        }
    }
    

}
