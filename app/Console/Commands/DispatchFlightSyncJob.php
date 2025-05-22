<?php

namespace App\Console\Commands;

use App\Jobs\SyncFlightDataJob;
use App\Jobs\SyncFlightPositionDataJob;
use Illuminate\Console\Command;

class DispatchFlightSyncJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dispatch-flight-sync-job';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.ke
     */
    public function handle()
    {
        SyncFlightDataJob::dispatch()->onQueue('update-flight-data');
        $this->info('Flight sync job dispatched!');

        // SyncFlightPositionDataJob::dispatch()->onQueue('update-flight-position');
     
        // $this->info('Flight Position sync job dispatched');
    }
}
