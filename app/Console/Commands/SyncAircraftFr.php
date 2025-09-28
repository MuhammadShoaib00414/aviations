<?php

namespace App\Console\Commands;

use App\Jobs\SyncAircraftDataJob;
use Illuminate\Console\Command;

class SyncAircraftFr extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync-aircraft-fr';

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
      	syncAircraft();
      	// \Log::info("SyncAircraftFr working");
    }

}