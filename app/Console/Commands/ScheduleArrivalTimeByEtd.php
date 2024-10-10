<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use App\Models\Admin\MessagesLog;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ScheduleArrivalTimeByEtd extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:schedule-arrival-time-by-etd';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom command for scheduling arrival time by estimated time of departure.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $flights = Flight::where(function($query) {
                    $query->whereNotNull('etd')
                        ->whereNotNull('sta')
                        ->whereRaw('etd > sta');
                })
                ->whereDate('scheduled_arrival_time', Carbon::now()->toDateString())
                ->where('etd_sta', 0)
                ->get();

        foreach ($flights as $flight) {
            $etd = $flight->etd;

            if($etd && $flight && !empty($flight->sta) && !empty($flight->std)) {
                $sta_datetime = Carbon::parse($flight->sta);
                $std_datetime = Carbon::parse($flight->std);
                if(Carbon::parse($etd)->greaterThan($sta_datetime)) {
                    $sta_difference = Carbon::parse($std_datetime)->diffInMinutes($sta_datetime);
                    if($sta_difference > 0) {
                        MessagesLog::insert([
                            'flight_id'         => $flight->id,
                            'flight_info'       => $flight->flight_info,
                            'message_id'        => 0,
                            'atd'               => null,
                            'ata'               => null,
                            'flight_datetime'   => $flight->flight_datetime,
                            'comment'           => 'ETD is greater than STA ('.$sta_difference.' minutes).',
                            'created_at'        => now(),
                            'updated_at'        => now()
                        ]);
                        $update_file = Flight::find($flight->id);
                            $update_file->scheduled_arrival_time = Carbon::parse($etd)->addMinutes($sta_difference)->toDateTimeString();
                            $update_file->etd_sta = 1;
                        $update_file->saveQuietly();
                    }
                }
            }
        }
    }
}
