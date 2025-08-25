<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ClearFlightWatchCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'flight-watch:clear-cache {--all : Clear all cache}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear flight watch cache for better performance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Clearing flight watch cache...');

        if ($this->option('all')) {
            // Clear all cache
            Cache::flush();
            $this->info('All cache cleared successfully!');
        } else {
            // Clear only flight watch related cache
            $this->clearFlightWatchCache();
            $this->info('Flight watch cache cleared successfully!');
        }

        return Command::SUCCESS;
    }

    /**
     * Clear flight watch specific cache
     */
    private function clearFlightWatchCache(): void
    {
        // Clear handling airports cache
        Cache::forget('h_airports');
        
        // Clear optimized flights cache (pattern matching)
        $keys = Cache::get('cache_keys', []);
        foreach ($keys as $key) {
            if (str_starts_with($key, 'optimized_flights_')) {
                Cache::forget($key);
            }
        }
        
        // Clear other flight-related cache
        Cache::forget('airlines');
        Cache::forget('handling_airports');
        
        $this->info('Flight watch cache keys cleared.');
    }
}

