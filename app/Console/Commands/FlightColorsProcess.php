<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use Carbon\Carbon;
use Illuminate\Console\Command;

class FlightColorsProcess extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:flight-colors-process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom command for processing flight colors.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $flights = Flight::whereNotNull('airline_id')
                    //->whereId(11331)
                    ->whereDate('scheduled_arrival_time', Carbon::now()->format('Y-m-d'))
                    ->orderBy('scheduled_arrival_time','ASC')
                    ->get();
        if($flights->isNotEmpty()) {
            foreach($flights as $flight) {

                $scheduled_departure_time   = $flight->scheduled_departure_time;
                $scheduled_arrival_time     = $flight->scheduled_arrival_time;
                $flight_delays              = $flight->flightDelays;
                $std                        = $flight->std;
                $ptd                        = $flight->ptd;
                $etd                        = $flight->etd;
                $atd                        = $flight->atd;
                $abn                        = $flight->abn;
                $etot                       = $flight->etot;
                $sta                        = $flight->sta;
                $pta                        = $flight->pta;
                $eta                        = $flight->eta;
                $tdn                        = $flight->tdn;
                $ata                        = $flight->ata;

                if(!empty($ata) and !empty($sta) and Carbon::parse($ata)->lt(Carbon::parse($sta))) {
                    $flight->created_by_email = 4; // on_time
                }else if(!empty($ata) and !empty($sta) and Carbon::parse($ata)->gt(Carbon::parse($sta))) {
                    $flight->created_by_email = 9; // delayed-on_time
                }else if(!empty($atd) and !empty($std) and Carbon::parse($atd)->lt(Carbon::parse($std))) {
                    $flight->created_by_email = 7; // on_time-delayed
                }else if(!empty($eta) and !empty($etd) and empty($ata) and empty($atd)) {
                    $flight->created_by_email = 6;// et_delayed
                }else if($this->is_arrival_delay($sta, $eta, $tdn, $ata) and $this->is_departure_delay($std, $etd, $abn, $atd)) {
                    $flight->created_by_email = 5; // delayed
                }else if($this->is_arrival_delay($sta, $eta, $tdn, $ata) === false and $this->is_departure_delay($std, $etd, $abn, $atd)) {
                    $flight->created_by_email = 7; // on_time-delayed
                }else if($this->is_arrival_delay($sta, $eta, $tdn, $ata) and $this->is_departure_delay($std, $etd, $abn, $atd) === false) {
                    $flight->created_by_email = 9; // delayed-on_time
                }else if(empty($this->is_arrival_delay($sta, $eta, $tdn, $ata)) and $this->is_departure_delay($std, $etd, $abn, $atd) and $flight->created_by_email == 0) {
                    $flight->created_by_email = 11; // et_delayed-available
                }else if($this->is_arrival_delay($sta, $eta, $tdn, $ata) and empty($this->is_departure_delay($std, $etd, $abn, $atd)) and $flight->created_by_email == 0) {
                    $flight->created_by_email = 12; // available-et_delayed
                }
                $flight->save();
            }
        }
    }

    private function is_arrival_delay($sta, $eta, $tdn, $ata) {
        $first_arrival = null;
        $second_arrival = null;

        if (!empty($ata)) {
            $first_arrival = $ata;
        } elseif (!empty($tdn)) {
            $first_arrival = $tdn;
        } elseif (!empty($eta)) {
            $first_arrival = $eta;
        } elseif (!empty($sta)) {
            $first_arrival = $sta;
        }

        if (!empty($ata) && $ata !== $first_arrival) {
            $second_arrival = $ata;
        } elseif (!empty($tdn) && $tdn !== $first_arrival) {
            $second_arrival = $tdn;
        } elseif (!empty($eta) && $eta !== $first_arrival) {
            $second_arrival = $eta;
        } elseif (!empty($sta) && $sta !== $first_arrival) {
            $second_arrival = $sta;
        }

        if ($first_arrival && $second_arrival) {
            if (Carbon::parse($first_arrival)->gt(Carbon::parse($second_arrival))) {
                return true;
            } else {
                return false;
            }
        }
        return null;
    }
    private function is_departure_delay($std, $etd, $abn, $atd) {
        $first_departure    = null;
        $second_departure   = null;

        if (!empty($atd)) {
            $first_departure = $atd;
        } elseif (!empty($abn)) {
            $first_departure = $abn;
        } elseif (!empty($etd)) {
            $first_departure = $etd;
        } elseif (!empty($std)) {
            $first_departure = $std;
        }

        if (!empty($atd) && $atd !== $first_departure) {
            $second_departure = $atd;
        } elseif (!empty($abn) && $abn !== $first_departure) {
            $second_departure = $abn;
        } elseif (!empty($etd) && $etd !== $first_departure) {
            $second_departure = $etd;
        } elseif (!empty($std) && $std !== $first_departure) {
            $second_departure = $std;
        }

        if ($first_departure && $second_departure) {
            if (Carbon::parse($first_departure)->gt(Carbon::parse($second_departure))) {
                return true;
            } else {
                return false;
            }
        }
        return null;
    }
}


/************************************************************
    * cancelled (Dark Red)
    * delayed (Light Red)
    * et_delayed (orange)
    * edited (purple)
    * manually_created (orange)
    * on_time (green)
    * et_on_time (orange)
    * et_on_time-et_delayed (orange)
    * on_time-delayed (green - red)
    * et_on_time-delayed (orange - red)
    * et_on_time-on_time (orange - green)
    * on_time-et_on_time (green - orange)
    * delayed-et_on_time (red - orange)
    * delayed-on_time (red - green)
    * et_delayed-et_on_time (dark orange - orange)
    * et_delayed-on_time (dark orange - green)
    * on_time-et_delayed (green - dark orange)
    * on_time-available (green)
    * et_on_time-available (orange - black)
    * available-on_time (black - green)
    * available-et_on_time (black - orange)
    * on_time-edited_by_email (green - dark brown)
    * et_on_time-edited_by_email (orange - dark brown)
    * edited_by_email-on_time (dark brown - green)
    * edited_by_email-et_on_time (dark brown - orange)
    * delayed-available (red - black)
    * et_delayed-available (orange - black)
    * available-delayed (dark - red)
    * available-et_delayed (dark - orange)
    * delayed-edited_by_email (red - dark brown)
    * edited_by_email
    * created_by_email
 ************************************************************/
