<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ClearFlightPopupCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'flight-watch:clear-popup-cache {flight_id? : Specific flight ID to clear cache for}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear flight popup cache for better performance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $flightId = $this->argument('flight_id');
        
        if ($flightId) {
            // Clear cache for specific flight
            Cache::forget("flight_popup_{$flightId}");
            Cache::forget("flight_messages_{$flightId}");
            Cache::forget("flight_delays_{$flightId}");
            
            $this->info("Flight popup cache cleared for flight ID: {$flightId}");
        } else {
            // Clear all flight popup related cache
            $keys = Cache::get('flight_popup_cache_keys', []);
            $clearedCount = 0;
            
            foreach ($keys as $key) {
                Cache::forget($key);
                $clearedCount++;
            }
            
            // Clear specific cache patterns
            Cache::forget('flight_popup_cache_keys');
            Cache::forget('roster_services');
            
            $this->info("All flight popup cache cleared. {$clearedCount} keys removed.");
        }
        
        return Command::SUCCESS;
    }
}

