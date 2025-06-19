<?php

namespace App\Console\Commands;

use App\Jobs\SyncAircraftFlightRadarDataJob;
use Illuminate\Console\Command;

class SyncAircraftFlightRadarData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aircraft-flightradar-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync aircraft data from FlightRadar24 API using IATA codes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Starting aircraft FlightRadar24 data sync for all matching records");
        
        // Dispatch the job
        SyncAircraftFlightRadarDataJob::dispatch()->onQueue('aircraft-flightradar-sync');
        
        $this->info('Aircraft FlightRadar24 sync job dispatched successfully.');
        
        return Command::SUCCESS;
    }
} 