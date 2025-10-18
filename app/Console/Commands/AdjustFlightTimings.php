<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AdjustFlightTimings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:adjust-flight-timings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom command for adjusting next date timings for flights.';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $flight = Flight::where(function($query) {
                    $query->whereNotNull('scheduled_arrival_time')
                        ->whereNotNull('scheduled_departure_time')
                        ->whereNotNull('sta')
                        ->whereNotNull('std')
                        ->whereRaw('scheduled_arrival_time < scheduled_departure_time');
                    })
                    ->first();

        if($flight) {
            $flight->scheduled_arrival_time = Carbon::parse($flight->scheduled_arrival_time)->addDay();
            if($flight->sta !== null && $flight->std !== null) {
                if(!empty($flight->etd)){
                    $sta = Carbon::parse($flight->sta);
                    $std = Carbon::parse($flight->std);
                    $etd = Carbon::parse($flight->etd);

                    if ($etd->greaterThan($sta)) {
                        $diffInSeconds = $etd->diffInSeconds($std);
                        $sta = $sta->addSeconds($diffInSeconds);
                        $flight->scheduled_arrival_time = $sta->format('Y-m-d H:i:s');
                    } else {
                        $sta = Carbon::parse($flight->sta);
                        $std = Carbon::parse($flight->std);
                        if($sta->lt($std)) {
                            $flight->sta = $sta->addDay();
                        }
                    }
                } else {
                    $sta = Carbon::parse($flight->sta);
                    $std = Carbon::parse($flight->std);
                    if($sta->lt($std)) {
                        $flight->sta = $sta->addDay();
                    }
                }
            }
            if($flight->pta !== null && $flight->ptd !== null) {
                $pta = Carbon::parse($flight->pta);
                $ptd = Carbon::parse($flight->ptd);
                if($pta->lt($ptd)) {
                    $flight->pta = $pta->addDay();
                }
            }

            if($flight->eta !== null && ($flight->etd !== null)) {
                $eta = Carbon::parse($flight->eta);
                $etd = Carbon::parse($flight->etd);
                if($eta->lt($etd)) {
                    $flight->eta = $eta->addDay();
                }
            }else if($flight->eta !== null && ($flight->std !== null)) {
                $eta = Carbon::parse($flight->eta);
                $std = Carbon::parse($flight->std);
                if($eta->lt($std)) {
                    $flight->eta = $eta->addDay();
                }
            }

            if($flight->ata !== null && $flight->atd !== null) {
                $ata = Carbon::parse($flight->ata);
                $atd = Carbon::parse($flight->atd);
                if($ata->lt($atd)) {
                    $new_ata = $ata->copy()->addDay();
                    if($new_ata->lt(Carbon::now())) {
                        $flight->ata = $new_ata;
                    }else{
                        $flight->ata = null;
                        $flight->scrapper_failed = 3;
                    }
                }
            }
            elseif($flight->ata !== null && $flight->atd == null) {
                $ata = Carbon::parse($flight->ata);
                $std = Carbon::parse($flight->std);
                if($flight->std !== null && $ata->lt($std)) {
                    $new_ata = $ata->copy()->addDay();
                    if($new_ata->lt(Carbon::now())) {
                        $flight->ata = $new_ata;
                    }else{
                        $flight->ata = null;
                        $flight->scrapper_failed = 3;
                    }
                }
            }
            if($flight->abn !== null && $flight->tdn !== null) {
                $abn = Carbon::parse($flight->abn);
                $tdn = Carbon::parse($flight->tdn);
                if($tdn->lt($abn)) {
                    $new_tdn = $tdn->copy()->addDay();
                    if($new_tdn->lt(Carbon::now())) {
                        $flight->tdn = $new_tdn;
                    }else{
                        $flight->tdn = null;
                        $flight->scrapper_failed = 3;
                    }
                } elseif($flight->std !== null &&  $tdn->lt($std)) {
                    $new_tdn = $tdn->copy()->addDay();
                    if($new_tdn->lt(Carbon::now())) {
                        $flight->tdn = $new_tdn;
                    }else{
                        $flight->tdn = null;
                        $flight->scrapper_failed = 3;
                    }
                }
            }
            elseif($flight->abn == null && $flight->tdn !== null) {
                $std = Carbon::parse($flight->std);
                $tdn = Carbon::parse($flight->tdn);
                if($flight->std !== null &&  $tdn->lt($std)) {
                    $new_tdn = $tdn->copy()->addDay();
                    if($new_tdn->lt(Carbon::now())) {
                        $flight->tdn = $new_tdn;
                    }else{
                        $flight->tdn = null;
                        $flight->scrapper_failed = 3;
                    }
                }
            }
            $flight->save();
            // Log::info('Timings adjusted for flight#'.$flight->id);
        } else {
            $flight = Flight::where(function($query) {
                        $query->whereNotNull('scheduled_arrival_time')
                            ->whereNotNull('scheduled_departure_time')
                            // ->whereNotNull('sta')
                            // ->whereNotNull('std')
                            ->whereRaw('scheduled_arrival_time < scheduled_departure_time');
                        })
                        ->first();
            // \Log::info(json_encode($flight));
            if (!empty($flight)) {
                $flight->scheduled_arrival_time = Carbon::parse($flight->scheduled_arrival_time)->addDay();
                $flight->save();
            }
        }

        return Command::SUCCESS;
    }

    /**
     * Validate the format of a date.
     *
     * @param  string  $format
     * @param  string  $date
     * @return bool
     */
    protected function validateDateFormat($format, $date)
    {
        $parsed = date_parse_from_format($format, $date);
        // Check for a correct format and if the date actually exists.
        return $parsed['error_count'] === 0 && $parsed['warning_count'] === 0 && checkdate($parsed['month'], $parsed['day'], $parsed['year']);
    }
}
