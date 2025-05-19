<?php

namespace App\Console\Commands;

use App\Jobs\SyncFlightDataJob;
use Illuminate\Console\Command;

class SyncFlightData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update-flight-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync flight data from remote';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Dispatch the job
        SyncFlightDataJob::dispatch()->onQueue('update-flight-data');
        $this->info('Flight sync job dispatched.');
    }

}
