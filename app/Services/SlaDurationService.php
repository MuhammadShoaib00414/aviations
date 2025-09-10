<?php
namespace App\Services;

use App\Models\HRM\StaffSequence;
use Carbon\Carbon;

class SlaDurationService
{
    public function calculateTotalDurationWithNewSla($row, $newSlaTimeIn, $newSlaTimeOut, $date, $airport)
    {
        if ($row == 498) {
            return [
                'success' => true,
                'totalDuration' => 0, 
                'details' => [
                    'message' => 'Row Moved skipped from duty time check'
                ]
            ];
        }
    
        $slas = StaffSequence::where('date',$date)
        ->where('airport_id',$airport)
        ->where('row', $row)->get();

        if ($slas->isEmpty()) {
            return [
                'success' => false,
                'message' => 'No SLAs found for this row',
            ];
        }

        if ($slas->min('sla_time_in') == null || $slas->max('sla_time_out') == null) {
            return [
                'success' => true,
                'totalDuration' => 0,
                'details' => [
                    'message' => 'SLA times are incomplete, cannot calculate duration'
                ]
            ];
        }

        $earliest = Carbon::parse($slas->min('sla_time_in'));
        $latest = Carbon::parse($slas->max('sla_time_out'));

        $newSlaStart = Carbon::parse($newSlaTimeIn);
        $newSlaEnd = Carbon::parse($newSlaTimeOut);

        $finalStart = $newSlaStart->lt($earliest) ? $newSlaStart : $earliest;
        $finalEnd = $newSlaEnd->gt($latest) ? $newSlaEnd : $latest;

        $totalMinutes = $finalStart->diffInMinutes($finalEnd);
        $totalDuration = round($totalMinutes / 60, 2); // hours

        return [
            'success' => true,
            'totalDuration' => $totalDuration,
            'details' => [
                'Existing Start' => $earliest->format('H:i'),
                'Existing End' => $latest->format('H:i'),
                'New SLA Start' => $newSlaStart->format('H:i'),
                'New SLA End' => $newSlaEnd->format('H:i'),
                'Final Start' => $finalStart->format('H:i'),
                'Final End' => $finalEnd->format('H:i'),
                'Total Duration (hours)' => $totalDuration,
            ]
        ];
    }
}
