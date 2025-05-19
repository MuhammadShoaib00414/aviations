<?php

namespace App\Console\Commands;

use App\Jobs\SyncAircraftDataJob;
use Illuminate\Console\Command;

class SyncAircraftData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update-aircraft-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       
        // Dispatch the job
        SyncAircraftDataJob::dispatch()->onQueue('update-aircraft-data');
        $this->info('Aircraft sync job dispatched.');
    }

}
