<?php

namespace App\Traits;

use Illuminate\Support\Carbon;

trait FlightCalculations
{
    protected function calculateFlightTime($scheduled_departure_time, $scheduled_arrival_time, $arr_report_type, $arr_release_type, $dep_report_type, $dep_release_type, $dep_release_time, $dep_report_time, $arr_report_time, $arr_release_time, $departure_service, $arrival_service, $turnaround_service=0)
    {
        $time=null;
        if ($departure_service == 1) {
            $time = $scheduled_departure_time;
        }
        if ($arrival_service == 1) {
            $time = $scheduled_arrival_time;
        }
        
        
        if ($dep_report_type == 'Before Departure') {
            $scheduled_departure_time = Carbon::parse($time)->subMinutes($dep_report_time);
        } elseif ($dep_report_type == 'After Departure') {
            $scheduled_departure_time = Carbon::parse($time)->addMinutes($dep_report_time);
        }

        if ($dep_release_type == 'Before Departure') {
            $scheduled_arrival_time   = Carbon::parse($time)->subMinutes($dep_release_time);
        } elseif ($dep_release_type == 'After Departure') {
            $scheduled_arrival_time   = Carbon::parse($time)->addMinutes($dep_release_time);
        }

        if ($arr_report_type == 'Before Arrival') {
            $scheduled_departure_time = Carbon::parse($time)->subMinutes($arr_report_time);
        } elseif ($arr_report_type == 'After Arrival') {
            $scheduled_departure_time = Carbon::parse($time)->addMinutes($arr_report_time);
        }

        if ($arr_release_type == 'Before Arrival') {
            $scheduled_arrival_time   = Carbon::parse($time)->subMinutes($arr_release_time);
        } elseif ($arr_release_type == 'After Arrival') {
            $scheduled_arrival_time   = Carbon::parse($time)->addMinutes($arr_release_time);
        }
        return ['startTime' => $scheduled_departure_time, 'endTime' => $scheduled_arrival_time];
    }
    
    protected function calculateTurnaroundFlightTime($scheduled_departure_time, $scheduled_arrival_time, $arr_report_type, $arr_release_type, $dep_report_type, $dep_release_type, $dep_release_time, $dep_report_time, $arr_report_time, $arr_release_time)
    {
        $time = $scheduled_departure_time;
        
        if ($dep_report_type == 'Before Departure') {
            $scheduled_departure_time_end = Carbon::parse($time)->subMinutes($dep_report_time);
        } elseif ($dep_report_type == 'After Departure') {
            $scheduled_departure_time_end = Carbon::parse($time)->addMinutes($dep_report_time);
        }

        if ($dep_release_type == 'Before Departure') {
            $scheduled_arrival_time_end   = Carbon::parse($time)->subMinutes($dep_release_time);
        } elseif ($dep_release_type == 'After Departure') {
            $scheduled_arrival_time_end   = Carbon::parse($time)->addMinutes($dep_release_time);
        }

        if ($arr_report_type == 'Before Arrival') {
            $scheduled_departure_time_end = Carbon::parse($time)->subMinutes($arr_report_time);
        } elseif ($arr_report_type == 'After Arrival') {
            $scheduled_departure_time_end = Carbon::parse($time)->addMinutes($arr_report_time);
        }

        if ($arr_release_type == 'Before Arrival') {
            $scheduled_arrival_time_end   = Carbon::parse($time)->subMinutes($arr_release_time);
        } elseif ($arr_release_type == 'After Arrival') {
            $scheduled_arrival_time_end   = Carbon::parse($time)->addMinutes($arr_release_time);
        }
   //     $data=['2ndstartTime' => $scheduled_departure_time_end, '2ndendTime' => $scheduled_arrival_time_end];

        $time = $scheduled_arrival_time;

        if ($dep_report_type == 'Before Departure') {
            $scheduled_departure_time = Carbon::parse($time)->subMinutes($dep_report_time);
        } elseif ($dep_report_type == 'After Departure') {
            $scheduled_departure_time = Carbon::parse($time)->addMinutes($dep_report_time);
        }

        if ($dep_release_type == 'Before Departure') {
            $scheduled_arrival_time   = Carbon::parse($time)->subMinutes($dep_release_time);
        } elseif ($dep_release_type == 'After Departure') {
            $scheduled_arrival_time   = Carbon::parse($time)->addMinutes($dep_release_time);
        }

        if ($arr_report_type == 'Before Arrival') {
            $scheduled_departure_time = Carbon::parse($time)->subMinutes($arr_report_time);
        } elseif ($arr_report_type == 'After Arrival') {
            $scheduled_departure_time = Carbon::parse($time)->addMinutes($arr_report_time);
        }

        if ($arr_release_type == 'Before Arrival') {
            $scheduled_arrival_time   = Carbon::parse($time)->subMinutes($arr_release_time);
        } elseif ($arr_release_type == 'After Arrival') {
            $scheduled_arrival_time   = Carbon::parse($time)->addMinutes($arr_release_time);
        }
        return ['startTime' => $scheduled_departure_time, 'endTime' => $scheduled_arrival_time_end];
         
    }
}
