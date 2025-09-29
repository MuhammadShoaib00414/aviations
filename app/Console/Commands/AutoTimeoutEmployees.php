<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Admin\StaffAttendance;
use Illuminate\Support\Carbon;



class AutoTimeoutEmployees extends Command
{
    protected $signature = 'timeout:employees';
    protected $description = 'Auto time-out employees who have been clocked in for more than 10 hours';

    public function handle()
    {
        $now = Carbon::now();
        $totalhours = $now->subHours(10);


        $employee_ids = StaffAttendance::whereNull('time_out')
            ->where('status', 'time_in')
            ->distinct('employee_id') // Ensures unique employee IDs
            ->pluck('employee_id');

        if ($employee_ids->isEmpty()) {
            // $this->info('No employees to time out.');
            return;
        }

        foreach ($employee_ids as $employee_id) {
            $attendances = StaffAttendance::where('employee_id', $employee_id)
                ->where('status', 'time_in')
                ->get();

            foreach ($attendances as $attendance) {
                if ($attendance->time_out === null || Carbon::parse($attendance->time_out)->lt($totalhours)) {
                    $attendance->time_out = Carbon::now()->format('H:i');
                    $attendance->status = 'time_out';
                    $attendance->save();
                    // $this->info(count($attendances) . ' employees timed out.');
                }
            }
        }

    }
}
