<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Announcement;
use Illuminate\Console\Command;

class UpdateExpiredAnnouncements extends Command
{

    
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:expired-announcements';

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
        $expired = Announcement::where('status', 'active')
        ->whereDate('end_date', '<', Carbon::today())
        ->get();

    foreach ($expired as $announcement) {
        $announcement->status = 'inactive';
        $announcement->save();

        $this->info("Announcement ID {$announcement->id} marked as inactive.");
    }

    $this->info("Expired announcements processed successfully.");
    }
}
