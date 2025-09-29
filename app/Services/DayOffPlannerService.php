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
        $summary = ['assigned' => [], 'skipped' => [], 'balanced' => []];

        // Fetch employees in scope
        $employees = Employee::where('airport_id', $airportId)
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->where('is_active', 1)
            ->get();

        Log::info('Employees fetched for processing', [
            'employee_count' => $employees->count(),
            'employee_ids' => $employees->pluck('id')->toArray()
        ]);

        // Get staffing requirements for the target date
        $requiredStaff = $this->getRequiredStaff($airportId, $departmentId, $targetDate);
        $availableStaff = $this->getAvailableStaffCount($airportId, $departmentId, $targetDate);

        Log::info('Staffing analysis', [
            'date' => $targetDate->toDateString(),
            'required_staff' => $requiredStaff,
            'available_staff' => $availableStaff,
            'total_employees' => $employees->count()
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
            // $mustOff = $streak >= $this->settings->max_work_days;
            $mustOff = $this->shouldAssignDayOff($streak, $emp->id, $targetDate);

            // also consult off-cycle (1/2) rules
            $nextCycleCount = $this->nextCycleCountForEmployee($emp->id);

            Log::debug('Cycle analysis', [
                'employee_id' => $emp->id,
                'must_off' => $mustOff,
                'next_cycle_count' => $nextCycleCount,
                'off_cycle_enabled' => $this->settings->off_cycle_enabled
            ]);

            // final decision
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
                // BALANCING LOGIC: Check if we can give optional day off
                $optionalOffAssigned = $this->assignOptionalDayOff($emp, $targetDate, $availableStaff, $requiredStaff);

                if ($optionalOffAssigned) {
                    $summary['balanced'][] = $emp->id;
                    Log::info('Balanced day off assigned', ['employee_id' => $emp->id]);
                } else {
                    $summary['skipped'][] = $emp->id;
                    Log::debug('Employee does not require day off yet', [
                        'employee_id' => $emp->id,
                        'current_streak' => $streak,
                        'required_streak' => $this->settings->max_work_days
                    ]);
                }
            }
        }

        Log::info('DayOffPlannerService completed', [
            'total_employees' => $employees->count(),
            'assigned_count' => count($summary['assigned']),
            'balanced_count' => count($summary['balanced']),
            'skipped_count' => count($summary['skipped']),
            'assigned_employees' => $summary['assigned'],
            'balanced_employees' => $summary['balanced'],
            'skipped_employees' => $summary['skipped']
        ]);

        return $summary;
    }
    protected function shouldAssignDayOff(int $streak, int $employeeId, Carbon $targetDate): bool
    {
        Log::debug('Checking if day off should be assigned', [
            'employee_id' => $employeeId,
            'streak' => $streak,
            'min_work_days' => $this->settings->min_work_days,
            'max_work_days' => $this->settings->max_work_days
        ]);
    
        // If streak exceeds max work days, must assign off
        if ($streak >= $this->settings->max_work_days) {
            Log::debug('Must assign off - exceeded max work days', [
                'employee_id' => $employeeId,
                'streak' => $streak,
                'max_work_days' => $this->settings->max_work_days
            ]);
            return true;
        }
    
        // If streak meets minimum work days, check if we should assign off (for balancing)
        if ($streak >= $this->settings->min_work_days) {
            // Check if this employee has had recent off days
            $recentOffCount = $this->getRecentOffDayCount($employeeId, $targetDate);
            $totalWorkDays = $this->getTotalWorkDaysThisMonth($employeeId, $targetDate);
            
            Log::debug('Eligible for optional off - met minimum work days', [
                'employee_id' => $employeeId,
                'streak' => $streak,
                'min_work_days' => $this->settings->min_work_days,
                'recent_off_count' => $recentOffCount,
                'total_work_days_this_month' => $totalWorkDays
            ]);
    
            // Consider assigning off if employee has been working a lot recently
            // This helps distribute off days more evenly
            if ($recentOffCount < 2 && $totalWorkDays > 10) {
                Log::debug('Should assign off - working consistently with few recent off days', [
                    'employee_id' => $employeeId,
                    'recent_off_count' => $recentOffCount,
                    'total_work_days' => $totalWorkDays
                ]);
                return true;
            }
        }
    
        Log::debug('No need to assign off yet', [
            'employee_id' => $employeeId,
            'streak' => $streak,
            'min_work_days' => $this->settings->min_work_days
        ]);
        return false;
    }
    
    /**
     * Get number of off days in recent period (last 7 days)
     */
    protected function getRecentOffDayCount(int $employeeId, Carbon $date): int
    {
        $startDate = $date->copy()->subDays(7);
        
        return EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->whereDate('date', '>=', $startDate->toDateString())
            ->whereDate('date', '<', $date->toDateString())
            ->count();
    }
    
    /**
     * Get total work days this month (duty + na days)
     */
    protected function getTotalWorkDaysThisMonth(int $employeeId, Carbon $date): int
    {
        $monthStart = $date->copy()->startOfMonth();
        
        return EmployeeAvailability::where('employee_id', $employeeId)
            ->where(function($query) {
                $query->where('status', 'duty')
                      ->orWhere('status', 'na');
            })
            ->whereDate('date', '>=', $monthStart->toDateString())
            ->whereDate('date', '<', $date->toDateString())
            ->count();
    }
    protected function getAvailableStaffCount(int $airportId, ?int $departmentId, Carbon $date): int
    {
        // Count employees who are NOT scheduled off/leave/holiday
        $totalStaff = Employee::where('airport_id', $airportId)
            // ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->where('is_active', 1)
            ->count();

        $unavailableStaff = EmployeeAvailability::where('airport_id', $airportId)
            // ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->whereDate('date', $date->toDateString())
            ->whereIn('status', ['off', 'leave', 'holiday'])
            ->count();

        $availableStaff = $totalStaff - $unavailableStaff;

        Log::debug('Available staff calculation', [
            'total_staff' => $totalStaff,
            'unavailable_staff' => $unavailableStaff,
            'available_staff' => $availableStaff
        ]);

        return $availableStaff;
    }

    /**
     * Decide next cycle count (1 or 2) for employee based on last cycle record.
     */


    /**
     * Assign optional day off for balancing - preferences, weekends, fairness
     */
    protected function assignOptionalDayOff($employee, Carbon $date, $currentStaffCount, $requiredStaff): bool
    {
        Log::debug('Checking optional day off eligibility', [
            'employee_id' => $employee->id,
            'date' => $date->toDateString()
        ]);
    
        // 1. Calculate available staff (total - those already off/leave/holiday)
        $availableStaff = $this->getAvailableStaffCount($employee->airport_id, $employee->department_id, $date);
        
        // 2. Check if we have excess staff beyond requirements + buffer
        $reserveBuffer = 2; // Reduced from 3 to 2 since we have plenty of staff
        $excessStaff = $availableStaff - ($requiredStaff + $reserveBuffer);
    
        Log::debug('Excess staff calculation', [
            'employee_id' => $employee->id,
            'available_staff' => $availableStaff,
            'required_staff' => $requiredStaff,
            'reserve_buffer' => $reserveBuffer,
            'excess_staff' => $excessStaff
        ]);
    
        if ($excessStaff <= 0) {
            Log::debug('Insufficient excess staff for optional day off', [
                'employee_id' => $employee->id,
                'excess_staff' => $excessStaff
            ]);
            return false;
        }
    
        // 3. Check if this is a preferred day for the employee
        $isPreferredDay = $this->isPreferredDay($employee->id, $date);
        
        // 4. Check if this is a weekend and employee needs weekend off
        $isWeekend = $this->isWeekend($date);
        $needsWeekendOff = $this->needsWeekendOff($employee->id, $date);
        
        // 5. Check if employee has low off-day count (fairness)
        $offDayCount = $this->getOffDayCountThisMonth($employee->id, $date);
        $deservesOff = $offDayCount < 4; // Less than 4 off days this month
        
        // 6. Check recent work pattern
        $recentWorkLoad = $this->getRecentWorkLoad($employee->id, $date);
    
        // 7. Check if employee has met minimum work days
        $streak = $this->computeConsecutiveWorkStreak($employee->id, $date->copy()->subDay());
        $metMinimumWorkDays = $streak >= $this->settings->min_work_days;
    
        Log::debug('Optional day off analysis', [
            'employee_id' => $employee->id,
            'is_preferred_day' => $isPreferredDay,
            'is_weekend' => $isWeekend,
            'needs_weekend_off' => $needsWeekendOff,
            'off_day_count_this_month' => $offDayCount,
            'deserves_off' => $deservesOff,
            'recent_work_load' => $recentWorkLoad,
            'met_minimum_work_days' => $metMinimumWorkDays,
            'excess_staff' => $excessStaff
        ]);
    
        // Decision matrix for optional day off - LOWERED THRESHOLD
        $priorityScore = 0;
        
        if ($isPreferredDay) {
            $priorityScore += 3;
            Log::debug('High priority - preferred day', ['employee_id' => $employee->id]);
        }
        
        if ($isWeekend && $needsWeekendOff) {
            $priorityScore += 4; // Highest priority for weekend needs
            Log::debug('High priority - needs weekend off', ['employee_id' => $employee->id]);
        } elseif ($isWeekend) {
            $priorityScore += 2;
            Log::debug('Medium priority - weekend day', ['employee_id' => $employee->id]);
        }
        
        if ($deservesOff) {
            $priorityScore += 2;
            Log::debug('Medium priority - deserves off day', ['employee_id' => $employee->id]);
        }
        
        if ($recentWorkLoad > 0.7) { // Lowered threshold from 0.8 to 0.7
            $priorityScore += 2;
            Log::debug('Medium priority - high recent workload', ['employee_id' => $employee->id]);
        }
        
        if ($metMinimumWorkDays) {
            $priorityScore += 2; // Bonus for meeting minimum work days
            Log::debug('Medium priority - met minimum work days', ['employee_id' => $employee->id]);
        }
    
        Log::debug('Priority score calculated', [
            'employee_id' => $employee->id,
            'priority_score' => $priorityScore
        ]);
    
        // LOWERED THRESHOLD from 3 to 2 since we have plenty of excess staff
        if ($priorityScore >= 2 && $this->isDateAssignable($employee, $date)) {
            Log::info('Assigning optional day off based on balancing logic', [
                'employee_id' => $employee->id,
                'priority_score' => $priorityScore,
                'date' => $date->toDateString()
            ]);
            
            return $this->persistSingleOffDay($employee, $date, 'balancing');
        }
    
        Log::debug('Optional day off not assigned - insufficient priority or not assignable', [
            'employee_id' => $employee->id,
            'priority_score' => $priorityScore
        ]);
        
        return false;
    }
    
    /**
     * Persist single off day (simplified version for balancing)
     */
    protected function persistSingleOffDay($employee, Carbon $date, $reason = 'balancing'): bool
    {
        try {
            // For balanced assignments, we need to maintain the cycle pattern
            // Get the current cycle week but only assign 1 day (balanced offs are always single days)
            $cycleWeek = $this->nextCycleCountForEmployee($employee->id);
            
            Log::debug('Persisting balanced off day with cycle tracking', [
                'employee_id' => $employee->id,
                'date' => $date->toDateString(),
                'reason' => $reason,
                'cycle_week' => $cycleWeek
            ]);
            
            $this->upsertOffRow($employee, $date, $reason, $cycleWeek, false);
            
            Log::info('Single off day persisted successfully', [
                'employee_id' => $employee->id,
                'date' => $date->toDateString(),
                'reason' => $reason,
                'cycle_week' => $cycleWeek
            ]);
            return true;
        } catch (\Exception $e) {
            Log::error("persistSingleOffDay error: " . $e->getMessage(), [
                'employee_id' => $employee->id,
                'date' => $date->toDateString(),
                'exception' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
    /**
     * Assign optional day off for balancing - preferences, weekends, fairness
     */
    // protected function assignOptionalDayOff($employee, Carbon $date, $currentStaffCount, $requiredStaff): bool
    // {
    //     Log::debug('Checking optional day off eligibility', [
    //         'employee_id' => $employee->id,
    //         'date' => $date->toDateString()
    //     ]);

    //     // 1. Check if we have excess staff
    //     $excessStaff = $currentStaffCount - $requiredStaff;
    //     $reserveBuffer = 3; // Keep 3 employees as reserve

    //     if ($excessStaff <= $reserveBuffer) {
    //         Log::debug('Insufficient excess staff for optional day off', [
    //             'employee_id' => $employee->id,
    //             'excess_staff' => $excessStaff,
    //             'reserve_buffer' => $reserveBuffer
    //         ]);
    //         return false;
    //     }

    //     // 2. Check if this is a preferred day for the employee
    //     $isPreferredDay = $this->isPreferredDay($employee->id, $date);

    //     // 3. Check if this is a weekend and employee needs weekend off
    //     $isWeekend = $this->isWeekend($date);
    //     $needsWeekendOff = $this->needsWeekendOff($employee->id, $date);

    //     // 4. Check if employee has low off-day count (fairness)
    //     $offDayCount = $this->getOffDayCountThisMonth($employee->id, $date);
    //     $deservesOff = $offDayCount < 4; // Less than 4 off days this month

    //     // 5. Check recent work pattern
    //     $recentWorkLoad = $this->getRecentWorkLoad($employee->id, $date);

    //     Log::debug('Optional day off analysis', [
    //         'employee_id' => $employee->id,
    //         'is_preferred_day' => $isPreferredDay,
    //         'is_weekend' => $isWeekend,
    //         'needs_weekend_off' => $needsWeekendOff,
    //         'off_day_count_this_month' => $offDayCount,
    //         'deserves_off' => $deservesOff,
    //         'recent_work_load' => $recentWorkLoad,
    //         'excess_staff' => $excessStaff
    //     ]);

    //     // Decision matrix for optional day off
    //     $priorityScore = 0;

    //     if ($isPreferredDay) {
    //         $priorityScore += 3;
    //         Log::debug('High priority - preferred day', ['employee_id' => $employee->id]);
    //     }

    //     if ($isWeekend && $needsWeekendOff) {
    //         $priorityScore += 4; // Highest priority for weekend needs
    //         Log::debug('High priority - needs weekend off', ['employee_id' => $employee->id]);
    //     } elseif ($isWeekend) {
    //         $priorityScore += 2;
    //         Log::debug('Medium priority - weekend day', ['employee_id' => $employee->id]);
    //     }

    //     if ($deservesOff) {
    //         $priorityScore += 2;
    //         Log::debug('Medium priority - deserves off day', ['employee_id' => $employee->id]);
    //     }

    //     if ($recentWorkLoad > 0.8) { // High work load recently
    //         $priorityScore += 2;
    //         Log::debug('Medium priority - high recent workload', ['employee_id' => $employee->id]);
    //     }

    //     Log::debug('Priority score calculated', [
    //         'employee_id' => $employee->id,
    //         'priority_score' => $priorityScore
    //     ]);

    //     // Assign day off if meets threshold and date is assignable
    //     if ($priorityScore >= 3 && $this->isDateAssignable($employee, $date)) {
    //         Log::info('Assigning optional day off based on balancing logic', [
    //             'employee_id' => $employee->id,
    //             'priority_score' => $priorityScore,
    //             'date' => $date->toDateString()
    //         ]);

    //         return $this->persistSingleOffDay($employee, $date, 'balancing');
    //     }

    //     Log::debug('Optional day off not assigned - insufficient priority or not assignable', [
    //         'employee_id' => $employee->id,
    //         'priority_score' => $priorityScore
    //     ]);

    //     return false;
    // }

    /**
     * Check if date is employee's preferred day
     */
    protected function isPreferredDay(int $employeeId, Carbon $date): bool
    {
        $preferences = $this->getEmployeePreferences($employeeId);
        $dayOfWeek = $date->format('l');

        foreach ($preferences as $pref) {
            if ($pref->day_of_week === $dayOfWeek) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if date is weekend based on settings
     */
    protected function isWeekend(Carbon $date): bool
    {
        $weekendDays = $this->settings->weekend_days ?? [6, 0]; // Default Saturday(6) and Sunday(0)
        $dayOfWeek = $date->dayOfWeek;

        return in_array($dayOfWeek, $weekendDays);
    }

    /**
     * Check if employee needs weekend off (hasn't had one recently)
     */
    protected function needsWeekendOff(int $employeeId, Carbon $date): bool
    {
        $monthStart = $date->copy()->startOfMonth();
        $weekendOffCount = EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->where('off_reason', 'weekend')
            ->whereDate('date', '>=', $monthStart->toDateString())
            ->whereDate('date', '<=', $date->toDateString())
            ->count();

        // If no weekend off this month, needs one
        return $weekendOffCount === 0;
    }

    /**
     * Get number of off days this month
     */
    protected function getOffDayCountThisMonth(int $employeeId, Carbon $date): int
    {
        $monthStart = $date->copy()->startOfMonth();

        return EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->whereDate('date', '>=', $monthStart->toDateString())
            ->whereDate('date', '<=', $date->toDateString())
            ->count();
    }

    /**
     * Calculate recent work load (percentage of work days in last 2 weeks)
     */
    protected function getRecentWorkLoad(int $employeeId, Carbon $date): float
    {
        $startDate = $date->copy()->subDays(14);
        $totalDays = 14;

        $workDays = EmployeeAvailability::where('employee_id', $employeeId)
            ->whereDate('date', '>=', $startDate->toDateString())
            ->whereDate('date', '<', $date->toDateString())
            ->where(function ($query) {
                $query->where('status', 'duty')
                    ->orWhere('status', 'na');
            })
            ->count();

        return $workDays / $totalDays;
    }

    /**
     * Get required staff count for date
     */
    protected function getRequiredStaff(int $airportId, ?int $departmentId, Carbon $date): int
    {
        return StaffSequence::where('airport_id', $airportId)
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->whereDate('date', $date->toDateString())
            ->whereNotIn('row', [498])
            ->max('row') ?? 0;
    }

    /**
     * Get currently assigned staff count for date
     */
    protected function getAssignedStaffCount(int $airportId, ?int $departmentId, Carbon $date): int
    {
        return EmployeeAvailability::where('airport_id', $airportId)
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->whereDate('date', $date->toDateString())
            ->where('status', ['duty', 'na'])
            ->count();
    }

    /**
     * Persist single off day (simplified version for balancing)
     */
    // protected function persistSingleOffDay($employee, Carbon $date, $reason = 'balancing'): bool
    // {
    //     try {
    //         // For balancing assignments, we don't use cycle_week as it's not part of the cycle pattern
    //         $this->upsertOffRow($employee, $date, $reason, null, false);
    //         Log::info('Single off day persisted successfully', [
    //             'employee_id' => $employee->id,
    //             'date' => $date->toDateString(),
    //             'reason' => $reason
    //         ]);
    //         return true;
    //     } catch (\Exception $e) {
    //         Log::error("persistSingleOffDay error: " . $e->getMessage(), [
    //             'employee_id' => $employee->id,
    //             'date' => $date->toDateString(),
    //             'exception' => $e->getTraceAsString()
    //         ]);
    //         return false;
    //     }
    // }
    // public function run(string $date, int $airportId, int $departmentId = null): array
    // {
    //     Log::info('DayOffPlannerService started', [
    //         'date' => $date,
    //         'airport_id' => $airportId,
    //         'department_id' => $departmentId
    //     ]);

    //     $targetDate = Carbon::parse($date);
    //     $summary = ['assigned' => [], 'skipped' => []];

    //     // Fetch employees in scope
    //     $employees = Employee::where('airport_id', $airportId)
    //         ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
    //         ->where('is_active', 1)
    //         ->get();

    //     Log::info('Employees fetched for processing', [
    //         'employee_count' => $employees->count(),
    //         'employee_ids' => $employees->pluck('id')->toArray()
    //     ]);

    //     foreach ($employees as $emp) {
    //         Log::debug('Processing employee', ['employee_id' => $emp->id, 'employee_name' => $emp->name]);

    //         // hydrate availability (create rows from planning/roster if not exist) - optional step
    //         $this->ensureAvailabilityRow($emp->id, $airportId, $emp->department_id, $targetDate);

    //         // analyze streak up to yesterday
    //         $streak = $this->computeConsecutiveWorkStreak($emp->id, $targetDate->copy()->subDay());

    //         Log::debug('Work streak calculated', [
    //             'employee_id' => $emp->id,
    //             'streak' => $streak,
    //             'max_work_days' => $this->settings->max_work_days
    //         ]);

    //         // decide if off is required now
    //         $mustOff = $streak >= $this->settings->max_work_days;

    //         // also consult off-cycle (1/2) rules
    //         $nextCycleCount = $this->nextCycleCountForEmployee($emp->id);

    //         Log::debug('Cycle analysis', [
    //             'employee_id' => $emp->id,
    //             'must_off' => $mustOff,
    //             'next_cycle_count' => $nextCycleCount,
    //             'off_cycle_enabled' => $this->settings->off_cycle_enabled
    //         ]);

    //         // final decision (simple):
    //         if ($mustOff) {
    //             Log::info('Employee requires day off assignment', ['employee_id' => $emp->id]);

    //             $assigned = $this->assignOffForEmployee($emp, $targetDate, $nextCycleCount);
    //             if ($assigned) {
    //                 $summary['assigned'][] = $emp->id;
    //                 Log::info('Day off assigned successfully', ['employee_id' => $emp->id]);
    //             } else {
    //                 $summary['skipped'][] = $emp->id;
    //                 Log::warning('Failed to assign day off', ['employee_id' => $emp->id]);
    //             }
    //         } else {
    //             // optionally do flexible early off or preference satisfaction when needed
    //             // For now we skip until mustOff or balancing triggers
    //             // Flexible balancing off
    //             // $currentStaffCount = $this->getAssignedStaffCount($airportId, $departmentId, $targetDate);
    //             // $requiredStaff = $this->getRequiredStaff($airportId, $departmentId, $targetDate);

    //             // if ($currentStaffCount > $requiredStaff) {
    //             //     // Enough staff → check if this employee matches preference or weekend
    //             //     $isWeekend = in_array(
    //             //         $targetDate->format('l'),
    //             //         json_decode($settings->weekend_days, true)
    //             //     );

    //             //     $prefDays = $this->getEmployeePreferredDays($emp);
    //             //     $isPreference = in_array($targetDate->format('l'), $prefDays);

    //             //     if ($isWeekend || $isPreference) {
    //             // $assigned = $this->assignOffForEmployee($emp, $targetDate, 1);

    //             // if ($assigned) {
    //             //     $summary['assigned'][] = $emp->id;
    //             //     Log::debug('Employee assigned day off', [
    //             //         'employee_id' => $emp->id,
    //             //         'current_streak' => $streak,
    //             //         'required_streak' => $this->settings->max_work_days
    //             //     ]);
    //             //     continue;
    //             // }
    //             //     }
    //             // }
    //             // else{
    //             $summary['skipped'][] = $emp->id;
    //             Log::debug('Employee does not require day off yet', [
    //                 'employee_id' => $emp->id,
    //                 'current_streak' => $streak,
    //                 'required_streak' => $this->settings->max_work_days
    //             ]);

    //             // }
    //             // Default skip if not balanced off
    //             // $summary['skipped'][] = $emp->id;

    //         }
    //     }

    //     Log::info('DayOffPlannerService completed', [
    //         'total_employees' => $employees->count(),
    //         'assigned_count' => count($summary['assigned']),
    //         'skipped_count' => count($summary['skipped']),
    //         'assigned_employees' => $summary['assigned'],
    //         'skipped_employees' => $summary['skipped']
    //     ]);

    //     return $summary;
    // }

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

        // find last off row with cycle_week
        $last = EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->whereNotNull('cycle_week')
            ->orderBy('date', 'desc')
            ->first();

        if (!$last) {
            // start point - use the first value from pattern
            $startCycle = (int)$pattern[0];
            Log::debug('No previous off days found, using cycle start value', [
                'employee_id' => $employeeId,
                'off_cycle_start' => $this->settings->off_cycle_start,
                'pattern_start' => $startCycle
            ]);
            return $startCycle;
        }

        // Get the current cycle week from last record
        $currentCycle = $last->cycle_week;

        // Find the next cycle in the pattern
        $currentIndex = array_search((string)$currentCycle, $pattern);

        if ($currentIndex === false) {
            // Current cycle not found in pattern, start over
            $nextCycle = (int)$pattern[0];
            Log::warning('Current cycle not found in pattern, resetting to start', [
                'employee_id' => $employeeId,
                'current_cycle' => $currentCycle,
                'pattern' => $pattern,
                'next_cycle' => $nextCycle
            ]);
        } else {
            // Move to next cycle in pattern, wrap around if at end
            $nextIndex = ($currentIndex + 1) % count($pattern);
            $nextCycle = (int)$pattern[$nextIndex];

            Log::debug('Cycle count determined from pattern', [
                'employee_id' => $employeeId,
                'last_cycle_week' => $currentCycle,
                'pattern' => $pattern,
                'current_index' => $currentIndex,
                'next_index' => $nextIndex,
                'next_cycle_week' => $nextCycle
            ]);
        }

        return $nextCycle;
    }
    // protected function nextCycleCountForEmployee(int $employeeId): int
    // {
    //     Log::debug('Determining next cycle count', ['employee_id' => $employeeId]);

    //     if (! $this->settings->off_cycle_enabled) {
    //         // default to max_off_days
    //         Log::debug('Off cycle disabled, using max_off_days', [
    //             'employee_id' => $employeeId,
    //             'max_off_days' => $this->settings->max_off_days
    //         ]);
    //         return (int)$this->settings->max_off_days;
    //     }

    //     $pattern = $this->settings->off_cycle_pattern ?? ["1", "2"];

    //     // find last off row and its cycle_week
    //     $last = EmployeeAvailability::where('employee_id', $employeeId)
    //         ->where('status', 'off')
    //         ->orderBy('date', 'desc')
    //         ->first();

    //     if (!$last) {
    //         // start point
    //         Log::debug('No previous off days found, using cycle start value', [
    //             'employee_id' => $employeeId,
    //             'off_cycle_start' => $this->settings->off_cycle_start
    //         ]);
    //         return (int)$this->settings->off_cycle_start;
    //     }

    //     // if last had 1 -> next is 2, and vice versa by reading pattern
    //     $nextCycle = ($last->cycle_week == 1) ? 2 : 1;

    //     Log::debug('Cycle count determined from previous record', [
    //         'employee_id' => $employeeId,
    //         'last_cycle_week' => $last->cycle_week,
    //         'next_cycle_week' => $nextCycle
    //     ]);

    //     return $nextCycle;
    // }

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
            // Get the cycle week for this assignment
            $cycleWeek = $this->nextCycleCountForEmployee($employee->id);

            Log::debug('Using cycle week for off assignment', [
                'employee_id' => $employee->id,
                'cycle_week' => $cycleWeek,
                'date_count' => count($dates)
            ]);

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
                        $this->upsertOffRow($employee, $sun, 'weekend', $cycleWeek, true);
                    } else {
                        Log::debug('Sunday is not assignable for weekend off', [
                            'employee_id' => $employee->id,
                            'sunday_date' => $sun->toDateString()
                        ]);
                    }
                }

                $this->upsertOffRow($employee, $d, 'cycle', $cycleWeek, false);
            }

            DB::commit();
            Log::info('Off days persisted successfully', [
                'employee_id' => $employee->id,
                'dates' => array_map(fn($d) => $d->toDateString(), $dates),
                'cycle_week' => $cycleWeek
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
            'date' => $date->toDateString(),
            'cycle_week' => $cycleWeek
        ]);
    }
}
