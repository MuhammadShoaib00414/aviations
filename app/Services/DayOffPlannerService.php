<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\HRM\Employee;
use App\Models\RosterSetting;
use App\Models\EmployeeOffDay;
use App\Models\HRM\StaffSequence;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\EmployeeAvailability;
use App\Models\company_dayoff_settings;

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

    public function run(string $date, int $airportId, array|int|null $departmentId = null, $departmentShifts): array
    {
        Log::info('DayOffPlannerService started', ['date' => $date, 'airport_id' => $airportId, 'department_id' => $departmentId]);
        $shiftDepartments = $this->getShiftDepartments($airportId);
        $targetDate = Carbon::parse($date);
        // Fetch employees in scope
        $employees = Employee::where('airport_id', $airportId)
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->whereNotIn('department_id', $shiftDepartments) // Exclude shift departments
            ->where('is_active', 1)
            ->get();

        $shiftEmployees = Employee::where('airport_id', $airportId)
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->where('is_active', 1)
            ->whereIn('department_id', $shiftDepartments)
            ->get();

        Log::info('Employees fetched for processing', ['employee_count' => $employees->count(), 'employee_ids' => $employees->pluck('id')->toArray()]);
        // Get staffing requirements for the target date
        $requiredStaff = $this->getRequiredStaff($airportId, null, $targetDate);
        $availableStaff = $this->getAvailableStaffCount($airportId, null, $targetDate);
        Log::info('Staffing analysis', ['date' => $targetDate->toDateString(), 'required_staff' => $requiredStaff, 'available_staff' => $availableStaff, 'total_employees' => $employees->count()]);

        foreach ($employees as $emp) {
            $this->ensureAvailabilityRow($emp->id, $airportId, $emp->department_id, $targetDate);
            $streak = $this->computeConsecutiveWorkStreak($emp->id, $targetDate->copy()->subDay());
            Log::debug('Work streak calculated', [
                'employee_id' => $emp->id,
                'streak' => $streak,
                'min_work_days' => $this->settings->min_work_days,
                'max_work_days' => $this->settings->max_work_days
            ]);
            // decide if off is required now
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
                $optionalOffAssigned = $this->assignOptionalDayOff($emp, $targetDate);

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
        if (empty($departmentShifts)) {
            return [];
        }

        // STEP 1: Build required staff map once
        $departmentTotalRequiredStaff = [];
        foreach ($departmentShifts as $deptShift) {
            $deptId = $deptShift['department_id'];
            $totalRequired = 0;
            foreach ($deptShift['shifts'] as $shift) {
                $totalRequired += $shift['required_staff'];
            }
            $departmentTotalRequiredStaff[$deptId] = $totalRequired;
        }

        // STEP 2: Build available staff per department once
        $departmentIds = array_keys($departmentTotalRequiredStaff);
        $availableStaffMap = $this->getAvailableStaffCountByDepartment($airportId, $targetDate, $departmentIds);

        // STEP 3: Get employees
        $shiftEmployees = Employee::with('offDays')->where('airport_id', $airportId)
            ->where('is_active', 1)
            ->whereIn('department_id', $departmentIds)
            ->get();

        // STEP 4: Process employees one by one
        foreach ($shiftEmployees as $emp) {
            $this->processShiftEmployee(
                $emp,
                $targetDate,
                $departmentTotalRequiredStaff,
                $availableStaffMap,
                $summary
            );
        }

        // Log::info('DayOffPlannerService completed', [
        //     'total_employees' => $employees->count(),
        //     // 'assigned_count' => count($summary['assigned']),
        //     'balanced_count' => count($summary['balanced']),
        //     'skipped_count' => count($summary['skipped']),
        //     'insufficient_work_days_count' => count($summary['insufficient_work_days']),
        //     'assigned_employees' => $summary['assigned'],
        //     'balanced_employees' => $summary['balanced'],
        //     'skipped_employees' => $summary['skipped'],
        //     'insufficient_work_days_employees' => $summary['insufficient_work_days']
        // ]);

        return $summary;
    }

    protected function processShiftEmployee($employee, Carbon $date, &$requiredStaffMap, &$availableStaffMap, &$summary)
    {
        $deptId = $employee->department_id;

        Log::debug('Processing shift employee', [
            'employee_id'   => $employee->id,
            'department_id' => $deptId
        ]);
        $this->ensureAvailabilityRow($employee->id, $employee->airport_id, $deptId, $date);
        $streak = $this->computeConsecutiveWorkStreak($employee->id, $date->copy()->subDay());

        if ($streak >= $this->settings->max_work_days) {
            $this->assignMandatoryOffForShiftEmployee($employee, $date);
            $summary['mandatory_off'][] = $employee->id;
            return;
        }

        // ✅ Rule: check department requirement vs available
        $required  = $requiredStaffMap[$deptId]  ?? 0;
        $available = $availableStaffMap[$deptId] ?? 0;

        if ($available > $required) {
            // dd($required,$available);
            // This block determines if the current shift employee should be assigned an optional (balancing) day off based on their priority.
            // 1. Calculate the employee's priority score for a day off.
            $priorityScore = $this->calculatePriorityScore($employee, $date);

            // 2. Get a list of all eligible employees for an optional day off, sorted by priority.
            $eligibleEmployees = $this->getEligibleShiftEmployeesByPriority($employee->airport_id, $employee->department_id, $date);

            // 3. Find the current employee's rank in the priority list.
            $employeeRank = $eligibleEmployees->search(function ($employeeId) use ($employee) {
                return $employeeId === $employee->id;
            });
            Log::info('avilable Employee', [
                'employees' => $available,
            ]);
            // 4. If the employee is within the top N (where N = available staff above requirement), assign them an optional day off.
            if ($employeeRank !== false && $employeeRank < $available) {
                $availableStaffMap[$deptId]--;

                Log::info('Assigning optional day off - high priority employee', [
                    'employee_id' => $employee->id,
                    'priority_rank' => $employeeRank,
                    'excess_staff' => $required,
                    'priority_score' => $priorityScore
                ]);
                return $this->persistSingleOffDay($employee, $date, 'balancing');
            } else {
                // No preferred off today → keep them working
                $summary['working'][] = $employee->id;
                $requiredStaffMap[$deptId]--;
                $availableStaffMap[$deptId]--;
            }
        } else {
            // Keep working
            $summary['working'][] = $employee->id;
            $requiredStaffMap[$deptId]--;  // reduce requirement slot
            $availableStaffMap[$deptId]--; // reduce available pool
        }
    }
    protected function getEligibleShiftEmployeesByPriority(int $airportId, ?int $departmentId, Carbon $date)
    {
        $employees = Employee::where('airport_id', $airportId)
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->where('is_active', 1)
            ->get();

        // Calculate priority score for each employee
        $employeesWithScores = $employees->map(function ($employee) use ($date) {
            $score = $this->calculatePriorityScore($employee, $date);

            return [
                'id' => $employee->id,
                'score' => $score,
            ];
        });

        // Sort all employees by score (descending)
        $eligibleEmployees = collect($employeesWithScores)
            ->filter(function ($employee) {
                return $employee['score'] > 0;
            })
            ->sortByDesc('score')
            ->pluck('id'); // Return only IDs for easier searching

        Log::debug('Eligible employees by priority', [
            'total_employees' => $employees->count(),
            'eligible_count' => $eligibleEmployees->count(),
            'top_5' => $eligibleEmployees->take(5)->map(function ($employeeId, $index) use ($employeesWithScores) {
                $employeeData = collect($employeesWithScores)->firstWhere('id', $employeeId);
                return [
                    'id' => $employeeId,
                    'score' => $employeeData['score'] ?? 0,
                    'rank' => $index + 1
                ];
            })->values()->toArray()
        ]);

        return $eligibleEmployees;
    }

    protected function hadOffRecently($employeeId, Carbon $date): bool
    {
        return EmployeeAvailability::where('employee_id', $employeeId)
            ->whereBetween('date', [$date->copy()->subDays(2), $date->copy()->subDay()])
            ->where('cycle_week' , 1)
            ->where('status', 'off')
            ->exists();
    }
    protected function hadOffOnThirdday($employeeId, Carbon $date): bool
    {
        return EmployeeAvailability::where('employee_id', $employeeId)
        ->whereBetween('date', [$date->copy()->subDays(3), $date->copy()->subDay()])
        ->where('cycle_week' , 1)
        ->where('status', 'off')
        ->exists();
    }

    protected function hadOffConsecutively($employeeId, Carbon $date): bool
    {
        return EmployeeAvailability::where('employee_id', $employeeId)
        ->whereBetween('date', [$date->copy()->subDays(3), $date->copy()->subDay()])
        ->where('cycle_week' , 2)
        ->where('status', 'off')
        ->exists();
    }
    // protected function assignShiftOptionalDayOff($employee, Carbon $date, $departmentShifts): bool
    // {
    //     // 1. Check minimum work days requirement
    //     $streak = $this->computeConsecutiveWorkStreak($employee->id, $date->copy()->subDay());
    //     if ($streak < $this->settings->min_work_days) {
    //         Log::debug('Cannot assign optional off - minimum work days not met', [
    //             'employee_id' => $employee->id,
    //             'streak' => $streak,
    //             'min_work_days' => $this->settings->min_work_days
    //         ]);
    //         return false;
    //     }

    //     // Calculate total required staff department-wise
    //     $requiredStaffMap = [];
    //     foreach ($departmentShifts as $deptShift) {
    //         $deptId = $deptShift['department_id'];
    //         $totalRequired = 0;
    //         foreach ($deptShift['shifts'] as $shift) {
    //             $totalRequired += $shift['required_staff'];
    //         }
    //         $requiredStaffMap[$deptId] = $totalRequired;
    //     }
    //     $departmentIds = array_keys($requiredStaffMap);

    //     $availableStaffMap = $this->getAvailableStaffCountByDepartment($employee->airport_id, $date, $departmentIds);
    //     foreach ($requiredStaffMap as $deptId => $required) {
    //         $available = $availableStaffMap[$deptId] ?? 0;

    //         Log::info("Dept {$deptId}: Required = {$required}, Available = {$available}");

    //         if ($available <= $required) {
    //             // ✅ All available staff will keep working (no extra offs needed)
    //             Log::info("Dept {$deptId}: Keep all {$available} staff working, none forced off.");
    //         } else {
    //             // ✅ Department has extra staff
    //             $extra = $available - $required;
    //             Log::info("Dept {$deptId}: {$extra} staff must be assigned day off.");

    //             // Here you can actually pick which employees to off
    //             $employees = Employee::where('airport_id', $airportId)
    //                 ->where('department_id', $deptId)
    //                 ->where('is_active', 1)
    //                 ->get();

    //             // Example: simple first-come-first-serve day off
    //             $toOff = $employees->take($extra); // pick extra staff
    //             foreach ($toOff as $emp) {
    //                 $this->assignMandatoryOffForShiftEmployee($emp, $date);
    //                 $summary['assigned'][] = $emp->id;
    //             }
    //         }
    //     }

    //     // 2. Calculate staff availability
    //     $requiredStaff = $this->getRequiredStaff($employee->airport_id, $employee->department_id, $date);

    //     $totalStaff = Employee::where('airport_id', $employee->airport_id)
    //         ->where('is_active', 1)
    //         ->count();

    //     $unavailableStaff = EmployeeAvailability::where('airport_id', $employee->airport_id)
    //         ->whereDate('date', $date->toDateString())
    //         ->whereIn('status', ['off', 'leave', 'holiday'])
    //         ->count();

    //     $availableStaff = $totalStaff - $unavailableStaff;
    //     $excessStaff = $availableStaff - $requiredStaff;
    //     $excessStaff = $excessStaff - 2;
    //     Log::debug('Staff calculation for optional off', [
    //         'employee_id' => $employee->id,
    //         'total_staff' => $totalStaff,
    //         'unavailable_staff' => $unavailableStaff,
    //         'available_staff' => $availableStaff,
    //         'required_staff' => $requiredStaff,
    //         'excess_staff' => $excessStaff
    //     ]);

    //     // 3. Check if we have enough excess staff
    //     if ($excessStaff <= 0) {
    //         Log::debug('No excess staff for optional off', ['employee_id' => $employee->id]);
    //         return false;
    //     }
    //     // 4. Calculate priority score for this employee
    //     $priorityScore = $this->calculatePriorityScore($employee, $date);
    //     Log::debug('Priority score calculated', [
    //         'employee_id' => $employee->id,
    //         'priority_score' => $priorityScore,
    //         'date' => $date->toDateString()
    //     ]);
    //     // 5. Get all employees sorted by priority for this date
    //     $eligibleEmployees = $this->getEligibleEmployeesByPriority($employee->airport_id, $employee->department_id, $date);
    //     // 6. Find this employee's rank in priority list
    //     $employeeRank = $eligibleEmployees->search(function ($employeeId) use ($employee) {
    //         return $employeeId === $employee->id;
    //     });
    //     Log::debug('Employee priority ranking', [
    //         'employee_id' => $employee->id,
    //         'employee_rank' => $employeeRank,
    //         'total_eligible' => $eligibleEmployees->count(),
    //         'excess_staff' => $excessStaff
    //     ]);
    //     // 7. Only assign if employee is in top N by priority (N = excess staff)
    //     if ($employeeRank !== false && $employeeRank < $excessStaff) {
    //         Log::info('Assigning optional day off - high priority employee', [
    //             'employee_id' => $employee->id,
    //             'priority_rank' => $employeeRank,
    //             'excess_staff' => $excessStaff,
    //             'priority_score' => $priorityScore
    //         ]);

    //         return $this->persistSingleOffDay($employee, $date, 'balancing');
    //     }

    //     Log::debug('Employee not in priority range for optional off', [
    //         'employee_id' => $employee->id,
    //         'priority_rank' => $employeeRank,
    //         'excess_staff' => $excessStaff
    //     ]);

    //     return false;
    // }
    protected function assignMandatoryOffForShiftEmployee($employee, Carbon $date): bool
    {
        Log::info('Assigning mandatory off day for shift employee', [
            'employee_id' => $employee->id,
            'date' => $date->toDateString(),
            'reason' => 'exceeded_max_work_days'
        ]);
        try {
            $employeeCycle = $this->ShiftEmployeeWeekCycle($employee->id);
            // Use cycle week 1 for shift employees (single day off)
            $cycleWeek = $employeeCycle;
            $this->upsertOffRow($employee, $date, 'must_off_shift', $cycleWeek, false);
            Log::info('Mandatory off day assigned successfully for shift employee', ['employee_id' => $employee->id, 'date' => $date->toDateString(), 'cycle_week' => $cycleWeek]);
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to assign mandatory off for shift employee: " . $e->getMessage(), ['employee_id' => $employee->id, 'date' => $date->toDateString(), 'exception' => $e->getTraceAsString()]);
            return false;
        }
    }

    public function ShiftEmployeeWeekCycle($employeeId)
    {
        $lastTwoOffs = EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->whereNotNull('cycle_week')
            ->orderBy('date', 'desc')
            ->take(2)
            ->get();

        $cycleWeek = 1;

        if ($lastTwoOffs->count() === 0) {
            $cycleWeek = 1;
        } elseif ($lastTwoOffs->count() === 1) {
            $lastCycle = $lastTwoOffs[0]->cycle_week;
            if ($lastCycle === 1) {
                $cycleWeek = 2;
            } else {
                $cycleWeek = 2;
            }
        } elseif ($lastTwoOffs->count() === 2) {
            $lastCycle = $lastTwoOffs[0]->cycle_week;
            $secondLastCycle = $lastTwoOffs[1]->cycle_week;
            if ($lastCycle === 2 && $secondLastCycle === 2) {
                $cycleWeek = 1;
            } elseif ($lastCycle === 1 && $secondLastCycle === 2) {
                $cycleWeek = 2;
            } elseif ($lastCycle === 2 && $secondLastCycle === 1) {
                $cycleWeek = 2;
            }
        }
        return $cycleWeek;
    }


    protected function assignOffForEmployee($employee, Carbon $startDate, int $offCount): bool
    {
        Log::info('Assigning mandatory off day for exceeded work limit', [
            'employee_id' => $employee->id,
            'date' => $startDate->toDateString(),
            'off_count' => $offCount
        ]);

        // SIRF CURRENT DATE PE OFF ASSIGN KARO
        // No consecutive, no split, no preferences

        $cycleWeek = $offCount; // week_cycle = 1 ya 2

        // Direct assign - staffing check bhi skip karo (MUST assign)
        $this->upsertOffRow($employee, $startDate, 'must_off', $cycleWeek, false);

        Log::info('Mandatory off day assigned successfully', [
            'employee_id' => $employee->id,
            'date' => $startDate->toDateString(),
            'week_cycle' => $cycleWeek
        ]);

        return true;
    }
    protected function shouldAssignDayOff(int $streak, int $employeeId, Carbon $targetDate): bool
    {
        Log::debug('Checking if day off should be assigned', [
            'employee_id' => $employeeId,
            'streak' => $streak,
            'min_work_days' => $this->settings->min_work_days,
            'max_work_days' => $this->settings->max_work_days
        ]);

        // FIRST: Must meet minimum work days requirement
        if ($streak < $this->settings->min_work_days) {
            Log::debug('Cannot assign off - minimum work days not met', [
                'employee_id' => $employeeId,
                'streak' => $streak,
                'min_work_days' => $this->settings->min_work_days
            ]);
            return false;
        }

        // SECOND: If streak exceeds max work days, must assign off (SAFETY REQUIREMENT)
        if ($streak >= $this->settings->max_work_days) {
            Log::debug('Must assign off - exceeded max work days', [
                'employee_id' => $employeeId,
                'streak' => $streak,
                'max_work_days' => $this->settings->max_work_days
            ]);
            return true;
        }

        // THIRD: For balancing, check if we have excess staff first
        $hasExcessStaff = $this->hasExcessStaff($employeeId, $targetDate);

        if ($streak >= $this->settings->min_work_days && $hasExcessStaff) {
            // Check if this employee has had recent off days
            $recentOffCount = $this->getRecentOffDayCount($employeeId, $targetDate);
            $totalWorkDays = $this->getTotalWorkDaysThisMonth($employeeId, $targetDate);

            Log::debug('Eligible for optional off - met minimum work days with excess staff', [
                'employee_id' => $employeeId,
                'streak' => $streak,
                'min_work_days' => $this->settings->min_work_days,
                'recent_off_count' => $recentOffCount,
                'total_work_days_this_month' => $totalWorkDays,
                'has_excess_staff' => $hasExcessStaff
            ]);

            // Only assign for balancing if we have excess staff AND employee has been working consistently
            if ($recentOffCount < 2 && $totalWorkDays > 10 && $hasExcessStaff) {
                Log::debug('Should assign off - working consistently with excess staff available', [
                    'employee_id' => $employeeId,
                    'recent_off_count' => $recentOffCount,
                    'total_work_days' => $totalWorkDays,
                    'has_excess_staff' => $hasExcessStaff
                ]);
                return true;
            }
        }

        Log::debug('No need to assign off yet', [
            'employee_id' => $employeeId,
            'streak' => $streak,
            'min_work_days' => $this->settings->min_work_days,
            'has_excess_staff' => $hasExcessStaff ?? false
        ]);
        return false;
    }
    protected function hasExcessStaff(int $employeeId, Carbon $date): bool
    {
        $employee = Employee::find($employeeId);
        if (!$employee) {
            return false;
        }
        $shiftDepartments = $this->getShiftDepartments($employee->airport_id);

        $requiredStaff = $this->getRequiredStaff($employee->airport_id, $employee->department_id, $date);
        $totalStaff = Employee::where('airport_id', $employee->airport_id)
            ->whereNotIn('department_id', $shiftDepartments)
            ->where('is_active', 1)
            ->count();

        $unavailableStaff = EmployeeAvailability::where('airport_id', $employee->airport_id)
            ->whereDate('date', $date->toDateString())
            ->whereIn('status', ['off', 'leave', 'holiday'])
            ->whereNotIn('department_id', $shiftDepartments)
            ->count();

        $availableStaff = $totalStaff - $unavailableStaff;
        $excessStaff = $availableStaff - $requiredStaff;

        // We need at least 2 excess staff to consider optional offs
        $hasExcess = $excessStaff >= 2;

        Log::debug('Excess staff check', [
            'employee_id' => $employeeId,
            'required_staff' => $requiredStaff,
            'available_staff' => $availableStaff,
            'excess_staff' => $excessStaff,
            'has_excess_staff' => $hasExcess
        ]);

        return $hasExcess;
    }
    protected function getRecentOffDayCount(int $employeeId, Carbon $date): int
    {
        $startDate = $date->copy()->subDays(7);

        return EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->whereDate('date', '>=', $startDate->toDateString())
            ->whereDate('date', '<', $date->toDateString())
            ->count();
    }
    protected function getTotalWorkDaysThisMonth(int $employeeId, Carbon $date): int
    {
        $monthStart = $date->copy()->startOfMonth();

        return EmployeeAvailability::where('employee_id', $employeeId)
            ->where(function ($query) {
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
        $shiftDepartments = $this->getShiftDepartments($airportId);

        $totalStaff = Employee::where('airport_id', $airportId)
            ->whereNotIn('department_id', $shiftDepartments)
            ->where('is_active', 1)
            ->count();
        $unavailableStaff = EmployeeAvailability::where('airport_id', $airportId)
            ->whereDate('date', $date->toDateString())
            ->whereIn('status', ['off', 'leave', 'holiday'])
            ->whereNotIn('department_id', $shiftDepartments)
            ->count();
        $availableStaff = $totalStaff - $unavailableStaff;
        Log::debug('Available staff calculation', [
            'total_staff' => $totalStaff,
            'unavailable_staff' => $unavailableStaff,
            'available_staff' => $availableStaff
        ]);

        return $availableStaff;
    }
    protected function getAvailableStaffCountByDepartment($airportId, Carbon $date, array $shiftDepartments): array
    {
        $availableStaffMap = [];
        foreach ($shiftDepartments as $deptId) {
            // Total active staff in this department
            $totalStaff = Employee::where('airport_id', $airportId)
                ->where('department_id', $deptId)
                ->where('is_active', 1)
                ->count();

            // Staff unavailable (off/leave/holiday) in this department
            $unavailableStaff = EmployeeAvailability::where('airport_id', $airportId)
                ->where('department_id', $deptId)
                ->whereDate('date', $date->toDateString())
                ->whereIn('status', ['off', 'leave', 'holiday'])
                ->count();

            $availableStaff = $totalStaff - $unavailableStaff;

            $availableStaffMap[$deptId] = $availableStaff;

            Log::debug('Available staff calculation (by dept)', [
                'department_id'    => $deptId,
                'total_staff'      => $totalStaff,
                'unavailable_staff' => $unavailableStaff,
                'available_staff'  => $availableStaff
            ]);
        }

        return $availableStaffMap;
    }
    protected function needsWeekendOff(int $employeeId, Carbon $date): bool
    {
        $monthStart = $date->copy()->startOfMonth();
        // Count weekend off days (Saturday or Sunday) regardless of reason
        $weekendOffCount = EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->whereDate('date', '>=', $monthStart->toDateString())
            ->whereDate('date', '<=', $date->toDateString())
            ->where(function ($query) {
                $query->whereRaw('DAYOFWEEK(date) = 1') // Sunday
                    ->orWhereRaw('DAYOFWEEK(date) = 7'); // Saturday
            })
            ->count();
        // If no weekend off this month, needs one
        $needsWeekend = $weekendOffCount === 0;
        Log::debug('Weekend off needs analysis', [
            'employee_id' => $employeeId,
            'month' => $monthStart->format('Y-m'),
            'weekend_off_count' => $weekendOffCount,
            'needs_weekend_off' => $needsWeekend
        ]);
        return $needsWeekend;
    }
    protected function persistSingleOffDay($employee, Carbon $date, $reason = 'balancing'): bool
    {
        try {
            // Get the last TWO off days to determine the proper cycle
            $lastTwoOffs = EmployeeAvailability::where('employee_id', $employee->id)
                ->where('status', 'off')
                ->whereNotNull('cycle_week')
                ->orderBy('date', 'desc')
                ->take(2)
                ->get();

            $cycleWeek = 1; // Default to cycle 1

            if ($lastTwoOffs->count() === 0) {
                // No off days yet - start with cycle 1
                $cycleWeek = 1;
            } elseif ($lastTwoOffs->count() === 1) {
                $lastCycle = $lastTwoOffs[0]->cycle_week;

                if ($lastCycle === 1) {
                    // Last was cycle 1 - now start cycle 2
                    $cycleWeek = 2;
                } else {
                    // Last was cycle 2 but only one record - this should be the second off day of cycle 2
                    $cycleWeek = 2;
                }
            } elseif ($lastTwoOffs->count() === 2) {
                $lastCycle = $lastTwoOffs[0]->cycle_week;
                $secondLastCycle = $lastTwoOffs[1]->cycle_week;

                if ($lastCycle === 2 && $secondLastCycle === 2) {
                    // Completed cycle 2 (two consecutive 2's) - now start cycle 1
                    $cycleWeek = 1;
                } elseif ($lastCycle === 1 && $secondLastCycle === 2) {
                    // Currently in cycle 1 - continue with cycle 1
                    $cycleWeek = 2;
                } elseif ($lastCycle === 2 && $secondLastCycle === 1) {
                    // This should not happen - cycle 2 after cycle 1? Continue with cycle 2
                    $cycleWeek = 2;
                }
            }

            Log::debug('Persisting off day with cycle assignment', [
                'employee_id' => $employee->id,
                'date' => $date->toDateString(),
                'reason' => $reason,
                'cycle_week' => $cycleWeek,
                'last_offs_count' => $lastTwoOffs->count(),
                'last_cycles' => $lastTwoOffs->pluck('cycle_week')->toArray()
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

    protected function isWeekend(Carbon $date): bool
    {
        // Get weekend days from settings, default to Saturday(6) and Sunday(0) if not set
        $weekendDays = $this->settings->weekend_days ?? [6, 0];
        $dayOfWeek = $date->dayOfWeek;

        $isWeekend = in_array($dayOfWeek, $weekendDays);

        Log::debug('Weekend check', [
            'date' => $date->toDateString(),
            'day_of_week' => $dayOfWeek,
            'weekend_days_setting' => $weekendDays,
            'is_weekend' => $isWeekend
        ]);

        return $isWeekend;
    }
    protected function getOffDayCountThisMonth(int $employeeId, Carbon $date): int
    {
        $monthStart = $date->copy()->startOfMonth();

        return EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->whereDate('date', '>=', $monthStart->toDateString())
            ->whereDate('date', '<=', $date->toDateString())
            ->count();
    }
    protected function getRequiredStaff(int $airportId, ?int $departmentId, Carbon $date): int
    {
        return StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date->toDateString())
            ->whereNotIn('row', [498])
            ->max('row') ?? 0;
    }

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

        EmployeeAvailability::create([
            'employee_id' => $employeeId,
            'airport_id' => $airportId,
            'department_id' => $departmentId,
            'date' => $date->toDateString(),
            'status' => 'na',
            'published' => false
        ]);
    }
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
                // reset
                Log::debug('No availability row found, breaking streak (streak_consider_leave=false)', [
                    'employee_id' => $employeeId,
                    'date' => $date->toDateString()
                ]);
                break;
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
                    if ($this->settings->streak_consider_leave) {
                        $streak++;
                        Log::debug('Leave/NA day found, counting as work', [
                            'employee_id' => $employeeId,
                            'date' => $date->toDateString(),
                            'status' => $row->status,
                            'current_streak' => $streak
                        ]);
                        return $streak;
                    }
                case 'na':
                    $streak++;
                    Log::debug('NA day found, incrementing streak', [
                        'employee_id' => $employeeId,
                        'date' => $date->toDateString(),
                        'current_streak' => $streak
                    ]);
                    break;
                default:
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

        Log::debug('Work streak calculation completed', [
            'employee_id' => $employeeId,
            'final_streak' => $streak
        ]);
        return $streak;
    }
    // protected function nextCycleCountForEmployee($employeeId)
    // {
    //     // Get last 2 weekcycles for this employee
    //     $lastCycles = EmployeeAvailability::where('employee_id', $employeeId)
    //         ->orderByDesc('id')
    //         ->whereIn('status', 'off')
    //         ->limit(2)
    //         ->pluck('cycle_week')
    //         ->toArray();

    //     if (empty($lastCycles)) {
    //         return 1; // No data → start with 1
    //     }

    //     // Only one record
    //     if (count($lastCycles) === 1) {
    //         return $lastCycles[0] == 1 ? 2 : 1;
    //     }

    //     // Two records → check patterns
    //     [$last, $secondLast] = $lastCycles; // note: order is [latest, previous]

    //     if ($last == 1 && $secondLast == 2) {
    //         return 2;
    //     }

    //     if ($last == 2 && $secondLast == 2) {
    //         return 1;
    //     }

    //     if ($last == 2 && $secondLast == 1) {
    //         return 2;
    //     }

    //     // Default fallback
    //     return 1;
    // }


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
    protected function assignOptionalDayOff($employee, Carbon $date): bool
    {
        Log::debug('Checking optional day off eligibility with priority system', [
            'employee_id' => $employee->id,
            'date' => $date->toDateString()
        ]);
        // 1. Check minimum work days requirement
        $streak = $this->computeConsecutiveWorkStreak($employee->id, $date->copy()->subDay());
        if ($streak < $this->settings->min_work_days) {
            Log::debug('Cannot assign optional off - minimum work days not met', [
                'employee_id' => $employee->id,
                'streak' => $streak,
                'min_work_days' => $this->settings->min_work_days
            ]);
            return false;
        }

        // 2. Calculate staff availability
        $requiredStaff = $this->getRequiredStaff($employee->airport_id, $employee->department_id, $date);
        $totalStaff = Employee::where('airport_id', $employee->airport_id)
            ->where('is_active', 1)
            ->count();

        $unavailableStaff = EmployeeAvailability::where('airport_id', $employee->airport_id)
            ->whereDate('date', $date->toDateString())
            ->whereIn('status', ['off', 'leave', 'holiday'])
            ->count();

        $availableStaff = $totalStaff - $unavailableStaff;
        $excessStaff = $availableStaff - $requiredStaff;
        $excessStaff = $excessStaff - 2;
        Log::debug('Staff calculation for optional off', [
            'employee_id' => $employee->id,
            'total_staff' => $totalStaff,
            'unavailable_staff' => $unavailableStaff,
            'available_staff' => $availableStaff,
            'required_staff' => $requiredStaff,
            'excess_staff' => $excessStaff
        ]);

        // 3. Check if we have enough excess staff
        if ($excessStaff <= 0) {
            Log::debug('No excess staff for optional off', ['employee_id' => $employee->id]);
            return false;
        }
        // 4. Calculate priority score for this employee
        $priorityScore = $this->calculatePriorityScore($employee, $date);
        Log::debug('Priority score calculated', [
            'employee_id' => $employee->id,
            'priority_score' => $priorityScore,
            'date' => $date->toDateString()
        ]);
        // 5. Get all employees sorted by priority for this date
        $eligibleEmployees = $this->getEligibleEmployeesByPriority($employee->airport_id, $employee->department_id, $date);
        // 6. Find this employee's rank in priority list
        $employeeRank = $eligibleEmployees->search(function ($employeeId) use ($employee) {
            return $employeeId === $employee->id;
        });
        Log::debug('Employee priority ranking', [
            'employee_id' => $employee->id,
            'employee_rank' => $employeeRank,
            'total_eligible' => $eligibleEmployees->count(),
            'excess_staff' => $excessStaff
        ]);
        // 7. Only assign if employee is in top N by priority (N = excess staff)
        if ($employeeRank !== false && $employeeRank < $excessStaff) {
            Log::info('Assigning optional day off - high priority employee', [
                'employee_id' => $employee->id,
                'priority_rank' => $employeeRank,
                'excess_staff' => $excessStaff,
                'priority_score' => $priorityScore
            ]);

            return $this->persistSingleOffDay($employee, $date, 'balancing');
        }

        Log::debug('Employee not in priority range for optional off', [
            'employee_id' => $employee->id,
            'priority_rank' => $employeeRank,
            'excess_staff' => $excessStaff
        ]);

        return false;
    }
    protected function calculatePriorityScore($employee, Carbon $date): int
    {
        $score = 0;
        $cyclePattern = $this->getLastTwoOffCycles($employee->id);
        $employeeId = $employee->id;
        // 1. Check if employee got off yesterday and needs consecutive off (HIGHEST PRIORITY +15)
        $gotOffYesterday = $this->gotOffYesterday($employee->id, $date);
        $needsConsecutiveOff = $this->needsConsecutiveOff($employee->id, $date);

        if ($gotOffYesterday && $needsConsecutiveOff) {
            $score += 20;
            Log::debug('HIGHEST PRIORITY - needs consecutive off after yesterday', [
                'employee_id' => $employee->id,
                'score_addition' => 40
            ]);
        }

        // 2. Check if employee has NO off days this month (HIGH PRIORITY +10)
        $offDaysThisMonth = $this->getOffDayCountThisMonth($employee->id, $date);
        if ($offDaysThisMonth === 0) {
            $score += 10;
            Log::debug('High priority - no off days this month', [
                'employee_id' => $employee->id,
                'score_addition' => 10
            ]);
        }

        // 3. Check if employee needs to complete cycle (MEDIUM PRIORITY +8)
        if ($this->needsToCompleteCycle($employee->id)) {
            $score += 8;
            Log::debug('Medium priority - needs to complete cycle', [
                'employee_id' => $employee->id,
                'score_addition' => 8
            ]);
        }
        // 3. Check if employee needs to complete cycle
        $needsCycleCompletion = $this->needsToCompleteCycle($employeeId);
        if ($needsCycleCompletion) {
            $lastTwoOffs = EmployeeAvailability::where('employee_id', $employeeId)
                ->where('status', 'off')
                ->whereNotNull('cycle_week')
                ->orderBy('date', 'desc')
                ->take(2)
                ->get();

            if ($lastTwoOffs->count() === 0) {
                // No off days yet - high priority to start
                $score += 8;
                Log::debug('High priority - needs to start cycle (first off)', [
                    'employee_id' => $employeeId,
                    'score_addition' => 8
                ]);
            } elseif ($lastTwoOffs->count() === 1 && $lastTwoOffs[0]->cycle_week === 2) {
                // Only one off day with cycle 2 - needs second off day (HIGH priority)
                $score += 10;
                Log::debug('HIGH priority - needs second off day for cycle 2', [
                    'employee_id' => $employeeId,
                    'last_cycle' => 2,
                    'score_addition' => 10
                ]);
            } elseif ($lastTwoOffs->count() === 2 && $lastTwoOffs[0]->cycle_week === 2 && $lastTwoOffs[1]->cycle_week === 2) {
                // Cycle 2 completed - needs cycle 1 (medium priority)
                $score += 2;
                Log::debug('Medium priority - cycle 2 completed, needs cycle 1', [
                    'employee_id' => $employeeId,
                    'last_cycles' => [2, 2],
                    'score_addition' => 6
                ]);
            } elseif ($lastTwoOffs->count() === 2 && $lastTwoOffs[0]->cycle_week === 2 && $lastTwoOffs[1]->cycle_week === 1) {
                // Cycle 2 completed - needs cycle 1 (medium priority)
                $score += 30;
                Log::debug('Medium priority - cycle 2 completed, needs cycle 1', [
                    'employee_id' => $employeeId,
                    'last_cycles' => [2, 2],
                    'score_addition' => 6
                ]);
            } else {
                // Other cases - medium priority
                $score += 5;
                Log::debug('Medium priority - needs cycle completion', [
                    'employee_id' => $employeeId,
                    'last_cycles' => $lastTwoOffs->pluck('cycle_week')->toArray(),
                    'score_addition' => 5
                ]);
            }
        }

        // 4. Check preferred day with priority-based scoring
        $preferredDayScore = $this->getPreferredDayScore($employee->id, $date);
        $score += $preferredDayScore;

        if ($preferredDayScore > 0) {
            Log::debug('Preferred day score added', [
                'employee_id' => $employee->id,
                'preferred_day_score' => $preferredDayScore
            ]);
        }

        // 5. Check if employee needs weekend off (MEDIUM PRIORITY +5)
        $isWeekend = $this->isWeekend($date);
        $weekendOffCount = $this->getWeekendOffCountThisMonth($employee->id, $date);
        if ($isWeekend && $weekendOffCount === 0) {
            $score += 5;
            Log::debug('Medium priority - needs weekend off', [
                'employee_id' => $employee->id,
                'score_addition' => 5
            ]);
        }

        // 6. HEAVY PENALTY for employees who already got their required off days
        $hasCompletedRequiredOffs = $this->hasCompletedRequiredOffs($employee->id, $date);
        if ($hasCompletedRequiredOffs) {
            $score -= 20; // Very heavy penalty
            Log::debug('HEAVY PENALTY - already completed required off days', [
                'employee_id' => $employee->id,
                'score_deduction' => 20
            ]);
        }

        // 7. Check total off days this month (deduct if too many)
        if ($offDaysThisMonth >= 4) {
            $score -= 8;
            Log::debug('Penalty - too many off days this month', [
                'employee_id' => $employee->id,
                'off_days_this_month' => $offDaysThisMonth,
                'score_deduction' => 8
            ]);
        }

        if ($this->hadOffRecently($employee->id, $date)) {
            $score -= 20; // lower priority
        }
        if ($this->hadOffOnThirdday($employee->id, $date)) {
            $score -= 10; // lower priority
        }
        if ($this->hadOffConsecutively($employee->id, $date)) {
            $score -= 20; // lower priority
        }
        
        
        // Ensure minimum score of 0
        $score = max(0, $score);

        Log::debug('Final priority score with consecutive off logic', [
            'employee_id' => $employee->id,
            'final_score' => $score,
            'got_off_yesterday' => $gotOffYesterday,
            'needs_consecutive_off' => $needsConsecutiveOff,
            'has_completed_required_offs' => $hasCompletedRequiredOffs
        ]);

        return $score;
    }
    // New helper methods
    protected function gotOffYesterday(int $employeeId, Carbon $date): bool
    {
        $yesterday = $date->copy()->subDay();

        return EmployeeAvailability::where('employee_id', $employeeId)
            ->whereDate('date', $yesterday->toDateString())
            ->where('status', 'off')
            ->exists();
    }
    protected function needsConsecutiveOff(int $employeeId, Carbon $date): bool
    {
        $lastOff = EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->whereNotNull('cycle_week')
            ->orderBy('date', 'desc')
            ->first();

        if (!$lastOff) {
            return false;
        }

        // If last cycle was 2, they need consecutive off days
        return $lastOff->cycle_week === 2;
    }
    protected function needsToCompleteCycle(int $employeeId): bool
    {
        $lastTwoOffs = EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->whereNotNull('cycle_week')
            ->orderBy('date', 'desc')
            ->take(2)
            ->get();

        if ($lastTwoOffs->count() === 0) {
            return true; // No off days yet, needs to start with cycle 1
        }

        $lastCycle = $lastTwoOffs[0]->cycle_week;

        // If we only have one off day record
        if ($lastTwoOffs->count() === 1) {
            if ($lastCycle === 1) {
                Log::debug('Employee needs cycle 2 after single cycle 1', [
                    'employee_id' => $employeeId,
                    'last_cycle' => 1
                ]);
                return false;
            }
            // If last cycle is 2 but only one record, they need the second off day
            if ($lastCycle === 2) {
                Log::debug('Employee needs second off day for cycle 2', [
                    'employee_id' => $employeeId,
                    'last_cycle' => 2
                ]);
                return true;
            }
        }

        // If we have two off day records
        if ($lastTwoOffs->count() === 2) {
            $secondLastCycle = $lastTwoOffs[1]->cycle_week;

            // If last two cycles are both 2, that means cycle 2 is completed
            if ($lastCycle === 2 && $secondLastCycle === 2) {
                Log::debug('Cycle 2 completed, now needs cycle 1', [
                    'employee_id' => $employeeId,
                    'last_cycles' => [2, 2]
                ]);
                return false;
            }

            // If last cycle is 1 and second last is 2, that means they're in cycle 1
            if ($lastCycle === 1 && $secondLastCycle === 2) {
                Log::debug('Currently in cycle 1, no immediate need', [
                    'employee_id' => $employeeId,
                    'last_cycles' => [1, 2]
                ]);
                return false;
            }

            // If last cycle is 2 and second last is 1, that means cycle 2 is incomplete
            if ($lastCycle === 2 && $secondLastCycle === 1) {
                Log::debug('Cycle 2 incomplete (only one off day so far)', [
                    'employee_id' => $employeeId,
                    'last_cycles' => [2, 1]
                ]);
                return true;
            }
        }

        Log::debug('No cycle completion needed', [
            'employee_id' => $employeeId,
            'last_offs_count' => $lastTwoOffs->count(),
            'last_cycles' => $lastTwoOffs->pluck('cycle_week')->toArray()
        ]);

        return false;
    }
    protected function hasCompletedRequiredOffs(int $employeeId, Carbon $date): bool
    {
        $monthStart = $date->copy()->startOfMonth();

        // Get all off days this month with their cycles
        $offDaysThisMonth = EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->whereNotNull('cycle_week')
            ->whereDate('date', '>=', $monthStart->toDateString())
            ->whereDate('date', '<=', $date->toDateString())
            ->get();

        $totalCyclePoints = 0;
        foreach ($offDaysThisMonth as $offDay) {
            $totalCyclePoints += $offDay->cycle_week;
        }

        // If employee has accumulated 3 or more cycle points this month, they've had enough
        // (1+2 cycle or multiple 1 cycles)
        $hasEnough = $totalCyclePoints >= 5;
        // dd($totalCyclePoints);
        Log::debug('Required offs completion check', [
            'employee_id' => $employeeId,
            'total_cycle_points' => $totalCyclePoints,
            'has_enough_offs' => $hasEnough,
            'off_days_count' => $offDaysThisMonth->count()
        ]);
        return $hasEnough;
    }
    protected function getPreferredDayScore(int $employeeId, Carbon $date): int
    {
        $preferences = $this->getEmployeePreferences($employeeId);
        $dayOfWeek = $date->format('l');
        foreach ($preferences as $pref) {
            // Handle both nested array and object structures
            $preferredDay = is_array($pref->day_of_week) ? $pref->day_of_week['day_of_week'] : $pref->day_of_week;
            if ($preferredDay === $dayOfWeek) {
                $priority = $pref->priority;
                switch ($priority) {
                    case 1: // Highest priority day
                        Log::debug('Highest priority preferred day match', [
                            'employee_id' => $employeeId,
                            'day' => $dayOfWeek,
                            'priority' => 1,
                            'score' => 6
                        ]);
                        return 8;
                    case 2: // Medium priority day
                        Log::debug('Medium priority preferred day match', [
                            'employee_id' => $employeeId,
                            'day' => $dayOfWeek,
                            'priority' => 2,
                            'score' => 4
                        ]);
                        return 6;
                    case 3: // Low priority day
                        Log::debug('Low priority preferred day match', [
                            'employee_id' => $employeeId,
                            'day' => $dayOfWeek,
                            'priority' => 3,
                            'score' => 2
                        ]);
                        return 4;
                    default: // Any other priority
                        Log::debug('Default priority preferred day match', [
                            'employee_id' => $employeeId,
                            'day' => $dayOfWeek,
                            'priority' => $priority,
                            'score' => 5
                        ]);
                        return 5;
                }
            }
        }
        Log::debug('No preferred day match', [
            'employee_id' => $employeeId,
            'day' => $dayOfWeek
        ]);
        return 0;
    }
    protected function getLastTwoOffCycles(int $employeeId): array
    {
        $lastTwoOffs = EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->whereNotNull('cycle_week')
            ->orderBy('date', 'desc')
            ->take(2)
            ->get();

        $lastCycle = null;
        $secondLastCycle = null;

        if ($lastTwoOffs->count() > 0) {
            $lastCycle = $lastTwoOffs[0]->cycle_week;
        }

        if ($lastTwoOffs->count() > 1) {
            $secondLastCycle = $lastTwoOffs[1]->cycle_week;
        }

        Log::debug('Last two off cycles retrieved', [
            'employee_id' => $employeeId,
            'last_cycle' => $lastCycle,
            'second_last_cycle' => $secondLastCycle,
            'total_offs_found' => $lastTwoOffs->count()
        ]);

        return [
            'last' => $lastCycle,
            'second_last' => $secondLastCycle
        ];
    }
    protected function getEligibleEmployeesByPriority(int $airportId, ?int $departmentId, Carbon $date)
    {
        $employees = Employee::where('airport_id', $airportId)
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->where('is_active', 1)
            ->get();
        // Calculate priority score for each employee
        $employeesWithScores = $employees->map(function ($employee) use ($date) {
            $score = $this->calculatePriorityScore($employee, $date);

            // Check minimum work days requirement
            $streak = $this->computeConsecutiveWorkStreak($employee->id, $date->copy()->subDay());
            $eligible = $streak >= $this->settings->min_work_days;

            return [
                'id' => $employee->id,
                'score' => $score,
                'eligible' => $eligible,
                'streak' => $streak
            ];
        });

        // Filter eligible employees and sort by score (descending)
        $eligibleEmployees = collect($employeesWithScores)
            ->filter(function ($employee) {
                return $employee['eligible'] && $employee['score'] > 0;
            })
            ->sortByDesc('score')
            ->pluck('id'); // Return only IDs for easier searching

        Log::debug('Eligible employees by priority', [
            'total_employees' => $employees->count(),
            'eligible_count' => $eligibleEmployees->count(),
            'top_5' => $eligibleEmployees->take(5)->map(function ($employeeId, $index) use ($employeesWithScores) {
                $employeeData = collect($employeesWithScores)->firstWhere('id', $employeeId);
                return [
                    'id' => $employeeId,
                    'score' => $employeeData['score'] ?? 0,
                    'rank' => $index + 1
                ];
            })->values()->toArray()
        ]);

        return $eligibleEmployees;
    }
    protected function getWeekendOffCountThisMonth(int $employeeId, Carbon $date): int
    {
        $monthStart = $date->copy()->startOfMonth();
        $monthEnd = $date->copy()->endOfMonth();

        return EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->whereDate('date', '>=', $monthStart->toDateString())
            ->whereDate('date', '<=', $monthEnd->toDateString())
            ->where(function ($query) {
                $query->whereRaw('DAYOFWEEK(date) = 1') // Sunday
                    ->orWhereRaw('DAYOFWEEK(date) = 7'); // Saturday
            })
            ->count();
    }
    protected function getEmployeePreferences(int $employeeId)
    {
        Log::debug('Fetching employee preferences', ['employee_id' => $employeeId]);

        $preference = EmployeeOffDay::where('employee_id', $employeeId)->first();
        if (!$preference || !$preference->off_days) {
            Log::debug('No preferences found for employee', ['employee_id' => $employeeId]);

            // Return weekend days as default preferences if no specific preferences set
            $weekendDays = $this->settings->weekend_days ?? [6, 0];
            $defaultPreferences = [];

            foreach ($weekendDays as $dayIndex) {
                $dayName = $this->dayIndexToName($dayIndex);
                if ($dayName) {
                    $defaultPreferences[] = (object)['day_of_week' => $dayName, 'priority' => 1];
                }
            }

            Log::debug('Using weekend days as default preferences', [
                'employee_id' => $employeeId,
                'default_preferences' => $defaultPreferences
            ]);

            return collect($defaultPreferences);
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
    protected function dayIndexToName(int $dayIndex): ?string
    {
        $days = [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday'
        ];

        return $days[$dayIndex] ?? null;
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

    protected function getShiftDepartments($airport_id): array
    {
        try {
            // Get roster settings from your settings model or configuration
            $rosterSettings = RosterSetting::where('airport_id', $airport_id)->first() ?? null;

            if (!$rosterSettings || !isset($rosterSettings['shift_department'])) {
                Log::warning('No shift departments configured in roster settings');
                return [];
            }

            $shiftDepartments = $rosterSettings['shift_department'];

            // Ensure it's an array and convert to integers
            if (is_string($shiftDepartments)) {
                $shiftDepartments = json_decode($shiftDepartments, true) ?? [];
            }

            if (!is_array($shiftDepartments)) {
                Log::warning('Invalid shift departments format', [
                    'shift_departments' => $shiftDepartments
                ]);
                return [];
            }

            $shiftDepartments = array_map('intval', $shiftDepartments);

            Log::debug('Shift departments retrieved', [
                'shift_departments' => $shiftDepartments
            ]);

            return $shiftDepartments;
        } catch (\Exception $e) {
            Log::error('Error retrieving shift departments: ' . $e->getMessage());
            return [];
        }
    }
}
