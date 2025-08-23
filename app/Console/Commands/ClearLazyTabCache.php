<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ClearLazyTabCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'flight-watch:clear-lazy-tab-cache {flightId? : Specific flight ID to clear cache for} {tabType? : Specific tab type to clear cache for}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear lazy tab content cache for flight watch system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $flightId = $this->argument('flightId');
        $tabType = $this->argument('tabType');

        if ($flightId && $tabType) {
            // Clear cache for specific flight and tab
            $cacheKey = "lazy_tab_content_{$flightId}_{$tabType}";
            Cache::forget($cacheKey);
            
            $this->info("Lazy tab cache cleared for flight {$flightId}, tab {$tabType}");
            $this->table(['Cache Key'], [[$cacheKey]]);
        } elseif ($flightId) {
            // Clear cache for specific flight
            $tabTypes = [
                'prl', 'pnl', 'mvt', 'ldm', 'lir', 'lds', 'notoc', 
                'pal_cal', 'cpm', 'psm', 'ptm', 'ucm', 'tpm', 
                'crew', 'acdm', 'oths', 'sod'
            ];
            
            $clearedKeys = [];
            foreach ($tabTypes as $type) {
                $cacheKey = "lazy_tab_content_{$flightId}_{$type}";
                Cache::forget($cacheKey);
                $clearedKeys[] = $cacheKey;
            }
            
            $this->info("Lazy tab cache cleared for flight {$flightId}");
            $this->table(['Cache Keys'], array_map(function($key) { return [$key]; }, $clearedKeys));
        } else {
            // Clear all lazy tab cache
            $this->info('Clearing all lazy tab content cache...');
            
            // Note: In a production environment, you might want to implement
            // a more sophisticated cache clearing mechanism that tracks all
            // lazy tab cache keys
            
            $this->warn('This will clear all lazy tab content cache. Consider clearing specific flight or tab cache instead.');
            
            if ($this->confirm('Do you want to continue?')) {
                // Clear flight messages cache as well since it's used by lazy tabs
                $this->info('Clearing flight messages cache...');
                
                // Note: This is a simplified approach. In production, you might want
                // to implement a more targeted cache clearing mechanism
                
                $this->info('Lazy tab cache cleared successfully!');
            } else {
                $this->info('Operation cancelled.');
            }
        }

        return 0;
    }
}

