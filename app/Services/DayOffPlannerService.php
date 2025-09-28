<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\HRM\Employee;
use App\Models\HRM\StaffSequence;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\EmployeeAvailability;
use App\Models\company_dayoff_settings;
use App\Models\EmployeeOffDay;

class DayOffPlannerService
{
    protected $settings;

    public function __construct()
    {
        $this->settings = company_dayoff_settings::getSettings();
        Log::info('DayOffPlannerService initialized', ['settings' => $this->settings->toArray()]);
    }

    /**
     * Entry - assign day offs for given date + scope
     * @param string $date (Y-m-d)
     * @param int $airportId
     * @param int|null $departmentId
     * @return array summary
     */
    public function run(string $date, int $airportId, int $departmentId = null): array
    {
        Log::info('DayOffPlannerService started', [
            'date' => $date,
            'airport_id' => $airportId,
            'department_id' => $departmentId
        ]);

        $targetDate = Carbon::parse($date);
        $summary = ['assigned' => [], 'skipped' => []];

        // Fetch employees in scope
        $employees = Employee::where('airport_id', $airportId)
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->where('is_active', 1)
            ->get();

        Log::info('Employees fetched for processing', [
            'employee_count' => $employees->count(),
            'employee_ids' => $employees->pluck('id')->toArray()
        ]);

        foreach ($employees as $emp) {
            Log::debug('Processing employee', ['employee_id' => $emp->id, 'employee_name' => $emp->name]);

            // hydrate availability (create rows from planning/roster if not exist) - optional step
            $this->ensureAvailabilityRow($emp->id, $airportId, $emp->department_id, $targetDate);

            // analyze streak up to yesterday
            $streak = $this->computeConsecutiveWorkStreak($emp->id, $targetDate->copy()->subDay());

            Log::debug('Work streak calculated', [
                'employee_id' => $emp->id,
                'streak' => $streak,
                'max_work_days' => $this->settings->max_work_days
            ]);

            // decide if off is required now
            $mustOff = $streak >= $this->settings->max_work_days;

            // also consult off-cycle (1/2) rules
            $nextCycleCount = $this->nextCycleCountForEmployee($emp->id);

            Log::debug('Cycle analysis', [
                'employee_id' => $emp->id,
                'must_off' => $mustOff,
                'next_cycle_count' => $nextCycleCount,
                'off_cycle_enabled' => $this->settings->off_cycle_enabled
            ]);

            // final decision (simple):
            if ($mustOff) {
                Log::info('Employee requires day off assignment', ['employee_id' => $emp->id]);

                $assigned = $this->assignOffForEmployee($emp, $targetDate, $nextCycleCount);
                if ($assigned) {
                    $summary['assigned'][] = $emp->id;
                    Log::info('Day off assigned successfully', ['employee_id' => $emp->id]);
                } else {
                    $summary['skipped'][] = $emp->id;
                    Log::warning('Failed to assign day off', ['employee_id' => $emp->id]);
                }
            } else {
                // optionally do flexible early off or preference satisfaction when needed
                // For now we skip until mustOff or balancing triggers
                // Flexible balancing off
                // $currentStaffCount = $this->getAssignedStaffCount($airportId, $departmentId, $targetDate);
                // $requiredStaff = $this->getRequiredStaff($airportId, $departmentId, $targetDate);

                // if ($currentStaffCount > $requiredStaff) {
                //     // Enough staff → check if this employee matches preference or weekend
                //     $isWeekend = in_array(
                //         $targetDate->format('l'),
                //         json_decode($settings->weekend_days, true)
                //     );

                //     $prefDays = $this->getEmployeePreferredDays($emp);
                //     $isPreference = in_array($targetDate->format('l'), $prefDays);

                //     if ($isWeekend || $isPreference) {
                        // $assigned = $this->assignOffForEmployee($emp, $targetDate, 1);

                        // if ($assigned) {
                        //     $summary['assigned'][] = $emp->id;
                        //     Log::debug('Employee assigned day off', [
                        //         'employee_id' => $emp->id,
                        //         'current_streak' => $streak,
                        //         'required_streak' => $this->settings->max_work_days
                        //     ]);
                        //     continue;
                        // }
                //     }
                // }
// else{
    $summary['skipped'][] = $emp->id;
    Log::debug('Employee does not require day off yet', [
        'employee_id' => $emp->id,
        'current_streak' => $streak,
        'required_streak' => $this->settings->max_work_days
    ]);

// }
                // Default skip if not balanced off
                // $summary['skipped'][] = $emp->id;
           
            }
        }

        Log::info('DayOffPlannerService completed', [
            'total_employees' => $employees->count(),
            'assigned_count' => count($summary['assigned']),
            'skipped_count' => count($summary['skipped']),
            'assigned_employees' => $summary['assigned'],
            'skipped_employees' => $summary['skipped']
        ]);

        return $summary;
    }

    // Ensure there is an employee_availability row for date - if not, create from planning/roster
    protected function ensureAvailabilityRow($employeeId, $airportId, $departmentId, Carbon $date)
    {
        Log::debug('Ensuring availability row exists', [
            'employee_id' => $employeeId,
            'date' => $date->toDateString()
        ]);

        $exists = EmployeeAvailability::where('employee_id', $employeeId)
            ->whereDate('date', $date->toDateString())
            ->exists();

        if ($exists) {
            Log::debug('Availability row already exists', ['employee_id' => $employeeId]);
            return;
        }

        Log::info('Creating new availability row', [
            'employee_id' => $employeeId,
            'date' => $date->toDateString()
        ]);

        // Here you should check staff_planning / roster_service_employee depending on settings->use_planning_before_publish
        // For the skeleton we will create a default 'na' row (not assigned)
        EmployeeAvailability::create([
            'employee_id' => $employeeId,
            'airport_id' => $airportId,
            'department_id' => $departmentId,
            'date' => $date->toDateString(),
            'status' => 'na',
            'published' => false
        ]);
    }

    /**
     * Compute consecutive working streak ending at $targetDate (inclusive)
     * uses settings->streak_consider_leave to decide treatment of leave/na
     */
    protected function computeConsecutiveWorkStreak(int $employeeId, Carbon $targetDate, int $lookback = 30): int
    {
        Log::debug('Computing work streak', [
            'employee_id' => $employeeId,
            'target_date' => $targetDate->toDateString(),
            'lookback_days' => $lookback
        ]);

        $streak = 0;
        $date = $targetDate->copy();

        for ($i = 0; $i < $lookback; $i++, $date->subDay()) {
            $row = EmployeeAvailability::where('employee_id', $employeeId)
                ->whereDate('date', $date->toDateString())
                ->first();

            if (!$row) {
                // treat as not assigned
                if ($this->settings->streak_consider_leave) {
                    // count as work
                    $streak++;
                    Log::debug('No availability row found, counting as work (streak_consider_leave=true)', [
                        'employee_id' => $employeeId,
                        'date' => $date->toDateString(),
                        'current_streak' => $streak
                    ]);
                    continue;
                } else {
                    // reset
                    Log::debug('No availability row found, breaking streak (streak_consider_leave=false)', [
                        'employee_id' => $employeeId,
                        'date' => $date->toDateString()
                    ]);
                    break;
                }
            }

            switch ($row->status) {
                case 'duty':
                    $streak++;
                    Log::debug('Duty day found, incrementing streak', [
                        'employee_id' => $employeeId,
                        'date' => $date->toDateString(),
                        'current_streak' => $streak
                    ]);
                    break;
                case 'off':
                case 'holiday':
                    // official break in streak
                    Log::debug('Off/Holiday day found, breaking streak', [
                        'employee_id' => $employeeId,
                        'date' => $date->toDateString(),
                        'status' => $row->status,
                        'final_streak' => $streak
                    ]);
                    return $streak;
                case 'leave':
                case 'na':
                    $streak++;
                    Log::debug('NA day found, incrementing streak', [
                        'employee_id' => $employeeId,
                        'date' => $date->toDateString(),
                        'current_streak' => $streak
                    ]);
                    break;
                default:
                    if ($this->settings->streak_consider_leave) {
                        $streak++;
                        Log::debug('Leave/NA day found, counting as work', [
                            'employee_id' => $employeeId,
                            'date' => $date->toDateString(),
                            'status' => $row->status,
                            'current_streak' => $streak
                        ]);
                        break;
                    } else {
                        // reset / break
                        Log::debug('Leave/NA day found, breaking streak', [
                            'employee_id' => $employeeId,
                            'date' => $date->toDateString(),
                            'status' => $row->status,
                            'final_streak' => $streak
                        ]);
                        return $streak;
                    }
            }
        }

        Log::debug('Work streak calculation completed', [
            'employee_id' => $employeeId,
            'final_streak' => $streak
        ]);
        return $streak;
    }

    /**
     * Decide next cycle count (1 or 2) for employee based on last cycle record.
     */
    protected function nextCycleCountForEmployee(int $employeeId): int
    {
        Log::debug('Determining next cycle count', ['employee_id' => $employeeId]);

        if (! $this->settings->off_cycle_enabled) {
            // default to max_off_days
            Log::debug('Off cycle disabled, using max_off_days', [
                'employee_id' => $employeeId,
                'max_off_days' => $this->settings->max_off_days
            ]);
            return (int)$this->settings->max_off_days;
        }

        $pattern = $this->settings->off_cycle_pattern ?? ["1", "2"];

        // find last off row and its cycle_week
        $last = EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->orderBy('date', 'desc')
            ->first();

        if (!$last) {
            // start point
            Log::debug('No previous off days found, using cycle start value', [
                'employee_id' => $employeeId,
                'off_cycle_start' => $this->settings->off_cycle_start
            ]);
            return (int)$this->settings->off_cycle_start;
        }

        // if last had 1 -> next is 2, and vice versa by reading pattern
        $nextCycle = ($last->cycle_week == 1) ? 2 : 1;

        Log::debug('Cycle count determined from previous record', [
            'employee_id' => $employeeId,
            'last_cycle_week' => $last->cycle_week,
            'next_cycle_week' => $nextCycle
        ]);

        return $nextCycle;
    }

    /**
     * Try to assign offs for employee on/after $startDate
     * respects preference if available, merges to weekend if needed, and checks head requirement
     */
    protected function assignOffForEmployee($employee, Carbon $startDate, int $offCount): bool
    {
        Log::info('Attempting to assign off days', [
            'employee_id' => $employee->id,
            'start_date' => $startDate->toDateString(),
            'off_count' => $offCount
        ]);

        // 1) Try to place preferred day inside [startDate..startDate + window]
        $preferences = $this->getEmployeePreferences($employee->id);
        $windowDays = 7; // search window
        $candidateDates = [];
        for ($d = 0; $d < $windowDays; $d++) {
            $candidateDates[] = $startDate->copy()->addDays($d);
        }

        Log::debug('Candidate dates generated', [
            'employee_id' => $employee->id,
            'candidate_dates' => array_map(fn($d) => $d->toDateString(), $candidateDates),
            'preference_count' => $preferences->count()
        ]);

        // Try preferences first
        if ($this->settings->preferred_off_allowed && count($preferences)) {
            Log::debug('Checking preferred days', ['employee_id' => $employee->id]);

            foreach ($preferences as $pref) {
                foreach ($candidateDates as $cd) {
                    if ($cd->format('l') === $pref->day_of_week) {
                        Log::debug('Preferred day match found', [
                            'employee_id' => $employee->id,
                            'preferred_day' => $pref->day_of_week,
                            'candidate_date' => $cd->toDateString()
                        ]);

                        // check availability and head requirement
                        if ($this->isDateAssignable($employee, $cd)) {
                            Log::info('Preferred date is assignable', [
                                'employee_id' => $employee->id,
                                'date' => $cd->toDateString()
                            ]);
                            return $this->persistOffs($employee, $cd, $offCount);
                        } else {
                            Log::debug('Preferred date is not assignable', [
                                'employee_id' => $employee->id,
                                'date' => $cd->toDateString()
                            ]);
                        }
                    }
                }
            }
        }

        // fallback: place starting on startDate (consecutive or split)
        Log::debug('No preferred dates available, using fallback strategy', [
            'employee_id' => $employee->id,
            'off_mode' => $this->settings->off_mode
        ]);

        if ($this->settings->off_mode === 'consecutive') {
            // try startDate and next day(s)
            $dates = [];
            for ($i = 0; $i < $offCount; $i++) {
                $dates[] = $startDate->copy()->addDays($i);
            }

            Log::debug('Trying consecutive off days', [
                'employee_id' => $employee->id,
                'dates' => array_map(fn($d) => $d->toDateString(), $dates)
            ]);

            if ($this->areDatesAssignable($employee, $dates)) {
                Log::info('Consecutive dates are assignable', ['employee_id' => $employee->id]);
                return $this->persistOffsOnDates($employee, $dates);
            } else {
                Log::debug('Consecutive dates are not assignable', ['employee_id' => $employee->id]);
            }
        } elseif ($this->settings->off_mode === 'split') {
            // simple split attempt: give startDate and startDate + 2 (example)
            $d1 = $startDate->copy();
            $d2 = $startDate->copy()->addDays(2);
            $dates = [$d1, $d2];
            $dates = array_slice($dates, 0, $offCount);

            Log::debug('Trying split off days', [
                'employee_id' => $employee->id,
                'dates' => array_map(fn($d) => $d->toDateString(), $dates)
            ]);

            if ($this->areDatesAssignable($employee, $dates)) {
                Log::info('Split dates are assignable', ['employee_id' => $employee->id]);
                return $this->persistOffsOnDates($employee, $dates);
            } else {
                Log::debug('Split dates are not assignable', ['employee_id' => $employee->id]);
            }
        } else { // auto
            // try to find days with light load - not implemented here (placeholder)
            $dates = [$startDate];
            if ($offCount == 2) $dates[] = $startDate->copy()->addDays(1);

            Log::debug('Trying auto off days', [
                'employee_id' => $employee->id,
                'dates' => array_map(fn($d) => $d->toDateString(), $dates)
            ]);

            if ($this->areDatesAssignable($employee, $dates)) {
                Log::info('Auto dates are assignable', ['employee_id' => $employee->id]);
                return $this->persistOffsOnDates($employee, $dates);
            } else {
                Log::debug('Auto dates are not assignable', ['employee_id' => $employee->id]);
            }
        }

        // If we reach here, couldn't assign
        Log::warning('Could not assign off days for employee', [
            'employee_id' => $employee->id,
            'off_count' => $offCount
        ]);

        return false;
    }

    protected function getEmployeePreferences(int $employeeId)
    {
        Log::debug('Fetching employee preferences', ['employee_id' => $employeeId]);

        $preference = EmployeeOffDay::where('employee_id', $employeeId)->first();
        if (!$preference || !$preference->off_days) {
            Log::debug('No preferences found for employee', ['employee_id' => $employeeId]);
            return collect([]);
        }

        Log::debug('Employee preferences found', [
            'employee_id' => $employeeId,
            'preferences' => $preference->off_days
        ]);

        // Convert array of days to collection with day_of_week and priority
        return collect($preference->off_days)->map(function ($day, $index) {
            return (object)['day_of_week' => $day, 'priority' => $index + 1];
        });
    }

    protected function isDateAssignable($employee, Carbon $date): bool
    {
        Log::debug('Checking if date is assignable', [
            'employee_id' => $employee->id,
            'date' => $date->toDateString()
        ]);
    
        // 1. Check if employee already has duty or is already off
        $existingRecord = EmployeeAvailability::where('employee_id', $employee->id)
            ->whereDate('date', $date->toDateString())
            ->first();
    
        // If employee already has off/leave/holiday, we can't assign another off
        if ($existingRecord && in_array($existingRecord->status, ['off', 'leave', 'holiday'])) {
            Log::debug('Date not assignable - employee already has off/leave/holiday', [
                'employee_id' => $employee->id,
                'date' => $date->toDateString(),
                'status' => $existingRecord->status
            ]);
            return false;
        }
    
        // 2. Get required staff count
        $requiredStaff = StaffSequence::where('airport_id', $employee->airport_id)
            ->whereDate('date', $date->toDateString())
            ->whereNotIn('row', [498])
            ->max('row') ?? 0;
    
        Log::debug('Staff requirements check', [
            'employee_id' => $employee->id,
            'required_staff' => $requiredStaff
        ]);
    
        // If no staff requirement, always assignable
        if ($requiredStaff <= 0) {
            Log::debug('Date assignable - no staff requirement', [
                'employee_id' => $employee->id,
                'date' => $date->toDateString()
            ]);
            return true;
        }
    
        // 3. Count total active employees in the department
        $totalDepartmentStaff = Employee::where('airport_id', $employee->airport_id)
            // ->where('department_id', $employee->department_id)
            ->where('is_active', 1)
            ->count();
    
        // 4. Count employees already scheduled off/leave/holiday for this date
        $unavailableStaff = EmployeeAvailability::where('airport_id', $employee->airport_id)
            ->where('department_id', $employee->department_id)
            ->whereDate('date', $date->toDateString())
            ->whereIn('status', ['off', 'leave', 'holiday'])
            ->count();
    
        // 5. Calculate available staff (total - unavailable)
        $availableStaff = $totalDepartmentStaff - $unavailableStaff;
    
        Log::debug('Staff availability analysis', [
            'employee_id' => $employee->id,
            'total_department_staff' => $totalDepartmentStaff,
            'unavailable_staff' => $unavailableStaff,
            'available_staff' => $availableStaff,
            'required_staff' => $requiredStaff
        ]);
    
        // Check if we have enough staff coverage (we need at least requiredStaff available)
        if ($availableStaff > $requiredStaff) {
            Log::debug('Date assignable - sufficient staff coverage', [
                'employee_id' => $employee->id,
                'available_staff' => $availableStaff,
                'required_staff' => $requiredStaff
            ]);
            return true;
        }
    
        Log::debug('Date not assignable - insufficient staff coverage', [
            'employee_id' => $employee->id,
            'available_staff' => $availableStaff,
            'required_staff' => $requiredStaff
        ]);
        return false;
    }

    protected function areDatesAssignable($employee, array $dates): bool
    {
        Log::debug('Checking multiple dates assignability', [
            'employee_id' => $employee->id,
            'dates' => array_map(fn($d) => $d->toDateString(), $dates)
        ]);

        foreach ($dates as $d) {
            if (! $this->isDateAssignable($employee, $d)) {
                Log::debug('Date in sequence is not assignable', [
                    'employee_id' => $employee->id,
                    'date' => $d->toDateString()
                ]);
                return false;
            }
        }

        Log::debug('All dates in sequence are assignable', ['employee_id' => $employee->id]);
        return true;
    }

    protected function persistOffs($employee, Carbon $startDate, int $offCount): bool
    {
        $dates = [];
        for ($i = 0; $i < $offCount; $i++) {
            $dates[] = $startDate->copy()->addDays($i);
        }

        Log::debug('Persisting off days sequence', [
            'employee_id' => $employee->id,
            'start_date' => $startDate->toDateString(),
            'off_count' => $offCount,
            'dates' => array_map(fn($d) => $d->toDateString(), $dates)
        ]);

        return $this->persistOffsOnDates($employee, $dates);
    }

    protected function persistOffsOnDates($employee, array $dates): bool
    {
        Log::info('Persisting off days transaction started', [
            'employee_id' => $employee->id,
            'dates' => array_map(fn($d) => $d->toDateString(), $dates)
        ]);

        DB::beginTransaction();
        try {
            foreach ($dates as $d) {
                // merge-to-weekend handling
                if ($this->settings->merge_to_weekend && $d->format('l') === 'Saturday') {
                    Log::debug('Merge to weekend enabled for Saturday', [
                        'employee_id' => $employee->id,
                        'saturday_date' => $d->toDateString()
                    ]);

                    // also ensure Sunday is assigned as off (if possible)
                    $sun = $d->copy()->addDay();
                    if ($this->isDateAssignable($employee, $sun)) {
                        Log::info('Adding Sunday as weekend off', [
                            'employee_id' => $employee->id,
                            'sunday_date' => $sun->toDateString()
                        ]);
                        $this->upsertOffRow($employee, $sun, 'weekend', null, true);
                    } else {
                        Log::debug('Sunday is not assignable for weekend off', [
                            'employee_id' => $employee->id,
                            'sunday_date' => $sun->toDateString()
                        ]);
                    }
                }

                $this->upsertOffRow($employee, $d, 'cycle', null, false);
            }

            DB::commit();
            Log::info('Off days persisted successfully', [
                'employee_id' => $employee->id,
                'dates' => array_map(fn($d) => $d->toDateString(), $dates)
            ]);

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // log exception
            Log::error("persistOffsOnDates error: " . $e->getMessage(), [
                'employee_id' => $employee->id,
                'dates' => array_map(fn($d) => $d->toDateString(), $dates),
                'exception' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    protected function upsertOffRow($employee, Carbon $date, $reason = 'cycle', $cycleWeek = null, $preferredMatch = false)
    {
        Log::debug('Upserting off row', [
            'employee_id' => $employee->id,
            'date' => $date->toDateString(),
            'reason' => $reason,
            'cycle_week' => $cycleWeek,
            'preferred_match' => $preferredMatch
        ]);

        EmployeeAvailability::updateOrCreate(
            ['employee_id' => $employee->id, 'date' => $date->toDateString()],
            [
                'airport_id' => $employee->airport_id,
                'department_id' => $employee->department_id,
                'status' => 'off',
                'off_reason' => $reason,
                'cycle_week' => $cycleWeek,
                'preferred_match' => $preferredMatch,
                'published' => $this->settings->default_status === 'finalized' ? true : false,
            ]
        );

        Log::info('Off row upserted successfully', [
            'employee_id' => $employee->id,
            'date' => $date->toDateString()
        ]);
    }
}
