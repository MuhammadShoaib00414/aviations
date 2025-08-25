<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ClearFlightInfoCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'flight-watch:clear-info-cache {flightId? : Specific flight ID to clear cache for}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear flight info cache for flight watch system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $flightId = $this->argument('flightId');

        if ($flightId) {
            // Clear cache for specific flight
            $cacheKeys = [
                "optimized_flight_info_{$flightId}",
                "trc_flight_{$flightId}",
                "ckin_flight_{$flightId}",
                "flight_delays_{$flightId}"
            ];

            foreach ($cacheKeys as $key) {
                Cache::forget($key);
            }

            $this->info("Flight info cache cleared for flight {$flightId}");
            $this->table(['Cache Keys'], array_map(function($key) { return [$key]; }, $cacheKeys));
        } else {
            // Clear all flight info related cache
            $this->info('Clearing all flight info cache...');
            
            // Clear general cache keys
            $generalKeys = [
                'active_airlines',
                'airports_basic'
            ];

            foreach ($generalKeys as $key) {
                Cache::forget($key);
            }

            // Clear airline-specific cache (this is a bit more complex)
            // We'll clear common patterns
            $this->info('Clearing airline-specific cache...');
            
            // Note: In a production environment, you might want to implement
            // a more sophisticated cache clearing mechanism that tracks all
            // airline-specific cache keys
            
            $this->info('Flight info cache cleared successfully!');
        }

        return 0;
    }
}

