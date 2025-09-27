<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\HeadRequired;
use App\Models\HRM\Employee;
use App\Models\HRM\StaffSequence;
use Illuminate\Support\Facades\DB;
use App\Models\EmployeeAvailability;
use App\Models\company_dayoff_settings;

class DayOffPlannerService
{
    protected $settings;

    public function __construct()
    {
        $this->settings = company_dayoff_settings::getSettings();
    }

    /**
     * Entry - assign day offs for given date + scope
     * @param string $date (Y-m-d)
     * @param int $airportId
     * @param int|null $departmentId
     * @return array summary
     */

    protected function ensureAvailabilityBaseline(string $date, int $airportId): void
    {
        $employees = Employee::with(['approvedLeaves' => function ($query) use ($date) {
            $query->whereDate('start_date', '<=', $date)
                ->whereDate('end_date', '>=', $date);
        }])
            ->where('airport_id', $airportId)
            ->where('is_active', 1)
            // ->whereIn('id',[56,66])
            ->get();

        foreach ($employees as $employee) {
            $exists = EmployeeAvailability::where('employee_id', $employee->id)
                ->whereDate('date', $date)
                ->exists();

            if (!$exists) {
                $hasApprovedLeave = $employee->approvedLeaves->isNotEmpty();

                EmployeeAvailability::create([
                    'employee_id' => $employee->id,
                    'date'        => $date,
                    'status'      => $hasApprovedLeave ? 'leave' : 'na',
                    // 'cycle_week'  => 1,
                    'off_reason'  => $hasApprovedLeave ? 'Approved Leave' : null,
                    'published'   => 0,
                ]);
            }
        }
    }
    protected function applyDutyFromPlanning(string $date, int $airportId): void
    {
        $plannedEmployees = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->where('is_published', true)
            ->pluck('employee_id')
            ->unique();

        foreach ($plannedEmployees as $empId) {
            EmployeeAvailability::updateOrCreate(
                [
                    'employee_id' => $empId,
                    'date'        => $date,
                ],
                [
                    'status'     => 'duty',
                    'off_reason' => null,
                    'published'  => 1,
                ]
            );
        }
    }

    public function assigningEmployeeDayOff(string $date, int $airportId, int $departmentId = null): void
    {
        $data = $this->run($date, $airportId, $departmentId);
    
        $totalEmployees   = $data['employees']['total'];
        $requiredDayOffs  = $data['employees']['required_dayoffs']; // from run
        $headcount        = $data['headcount']['total'];           // how many must stay
        $employees        = collect($data['employees']['details']);
    
        // Step 1: Must-take-off employees
        $mustTake = $employees->filter(fn($emp) => $emp['must_take_off']);
    
        // Step 2: Recalculate remaining needed offs
        $maxPossibleDayOffs = $totalEmployees - $headcount;
        $remainingNeeded = max(0, $maxPossibleDayOffs - $mustTake->count());
    
        // Step 3: Find extras (those who can take day off)
        $extras = $employees->reject(fn($emp) => $emp['must_take_off'])
            ->filter(function ($emp) {
                // Eligible if worked at least min_work_days in a row
                return $emp['streak'] >= $emp['company_rules']['min_work_days'];
            });
    
        // Step 4: Assign from extras up to remainingNeeded
        $additionalOffs = $extras->take($remainingNeeded);
    
        // Final set of employees to mark as OFF
        $finalDayOffs = $mustTake->merge($additionalOffs);
    
        // --- Actual DB assignment ---
        foreach ($finalDayOffs as $emp) {
            EmployeeAvailability::updateOrCreate(
                [
                    'employee_id' => $emp['employee_id'],
                    'date'        => $date,
                ],
                [
                    'status'      => 'off',
                    'cycle_week'  => $emp['company_rules']['cyclePattern'][0] ?? null, // pick 1st cycle or adapt
                ]
            );
        }
    
        // // Optional: return summary for debugging
        // dd([
        //     'totalEmployees'     => $totalEmployees,
        //     'headcountRequired'  => $headcount,
        //     'maxPossibleDayOffs' => $maxPossibleDayOffs,
        //     'mustTakeEmployees'  => $mustTake->pluck('employee_id'),
        //     'extraCandidates'    => $extras->pluck('employee_id'),
        //     'assignedDayOffs'    => $finalDayOffs->pluck('employee_id'),
        // ]);
    }
    public function run(string $date, int $airportId, int $departmentId = null): array
    {
        $this->ensureAvailabilityBaseline($date, $airportId);
        $this->applyDutyFromPlanning($date, $airportId);

        // Step 1: employees by department
        $employeesByDept = Employee::where('airport_id', $airportId)
            ->select('department_id', DB::raw('COUNT(*) as total'))
            ->groupBy('department_id')
            ->pluck('total', 'department_id');

        $totalEmployeesCount = $employeesByDept->sum();

        // Step 2: headcount (total number of duty slots)
        $headcount = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', [498])
            ->max('row') ?? 0;

        // Step 3: required day-offs
        $requiredDayOffs = max(0, $totalEmployeesCount - $headcount);

        $data = [
            'settings' => $this->settings,
            'headcount' => [
                'total' => $headcount,
                'by_department' => [], // reserved for future
            ],
            'employees' => [
                'total' => $totalEmployeesCount,
                'by_department' => $employeesByDept,
                'required_dayoffs' => $requiredDayOffs,
            ],
        ];

        // Step 4: per-employee data (preferences + rules + streaks)
        $employeeDayOffData = $this->getEmployeeDayOffData($date, $airportId);
        $data['employees']['details'] = $employeeDayOffData;
        return $data;
    }
    protected function assignOffForEmployee(Employee $emp, Carbon $date): void
    {
        $chosenDate = $date->copy();
        $reason     = 'cycle';
        EmployeeAvailability::updateOrCreate(
            [
                'employee_id' => $emp->id,
                'date'        => $chosenDate->toDateString(),
            ],
            [
                'status'       => 'off',
                'off_reason'   => $reason,
                'note'         => "Auto-assigned off day ($reason)",
                'published'    => $this->settings->use_planning_before_publish ? false : true,
            ]
        );
    }


    protected function getEmployeeDayOffData(string $date, int $airportId): array
    {
        $employees = Employee::where('airport_id', $airportId)
            ->with(['employeeOffDays'])
            // ->whereIn('id',[56,66])
            ->get();

        $results = [];

        foreach ($employees as $emp) {
            $offRecord = $emp->employeeOffDays->first();
            $preferences = $offRecord?->off_days ?? [];
            usort($preferences, fn($a, $b) => $a['priority'] <=> $b['priority']);
            $streak = $this->computeConsecutiveWorkStreak($emp->id, Carbon::parse($date)->subDay());

            $cyclePattern = $this->settings->off_cycle_pattern; // e.g. ["1","2"]
            $mustTakeOff = $streak >= $this->settings->max_work_days;
                if ($mustTakeOff) {
                    // Fetch last offs before today
                    $lastOffs = EmployeeAvailability::where('employee_id', $emp->id)
                        ->where('status', 'off')
                        ->whereDate('date', '<', $date)
                        ->orderBy('date', 'desc')
                        ->take(2)
                        ->get();
        
                    $lastCycle = null;
                    $daysOfLastCycle = 0;
        
                    if ($lastOffs->count() > 0) {
                        foreach ($lastOffs as $off) {
                            if ($lastCycle === null) {
                                $lastCycle = $off->cycle_week;
                                $daysOfLastCycle = 1;
                            } elseif ($off->cycle_week == $lastCycle) {
                                $daysOfLastCycle++;
                            } else {
                                break;
                            }
                        }
                    }
        
                    $nextCycle = $lastCycle === null
                        ? $cyclePattern[array_rand($cyclePattern)]
                        : ($lastCycle == $cyclePattern[0] ? $cyclePattern[1] : $cyclePattern[1]); // assign 2 after 1

                    $offsToAssign = 1; // default 1
                    if ($lastCycle === $nextCycle) {
                        $offsToAssign = count(array_filter($cyclePattern, fn($c) => $c == $nextCycle)) - $daysOfLastCycle;
                        $offsToAssign = max($offsToAssign, 1); // at least 1 day
                    }
                    $dayOffDates = [];
                    // If cycle is 2 and mode is 'consecutive', give today and tomorrow off
                    if (
                        $nextCycle == 2
                        && isset($this->settings->off_mode)
                        && $this->settings->off_mode === 'consecutive'
                    ) {
                        for ($i = 0; $i < 2; $i++) {
                            $offDate = Carbon::parse($date)->addDays($i);
                            $dayOffDates[] = $offDate->toDateString();

                            EmployeeAvailability::updateOrCreate(
                                ['employee_id' => $emp->id, 'date' => $offDate],
                                ['status' => 'off', 'cycle_week' => $nextCycle]
                            );
                        }
                    } else {
                        for ($i = 0; $i < $offsToAssign; $i++) {
                            $offDate = Carbon::parse($date)->addDays($i);
                            $dayOffDates[] = $offDate->toDateString();

                            EmployeeAvailability::updateOrCreate(
                                ['employee_id' => $emp->id, 'date' => $offDate],
                                ['status' => 'off', 'cycle_week' => $nextCycle]
                            );
                        }
                    }

                    // Optional: record reason
                    // $this->assignOffForEmployee($emp, $dayOffDates);
                }
            $results[] = [
                'employee_id'   => $emp->id,
                'department_id' => $emp->department_id,
                'preferences'   => $preferences,
                'streak'        => $streak,
                'must_take_off' => $mustTakeOff,
                // 'cycle_week'    => $nextCycle,
                'company_rules' => [
                    'min_work_days' => $this->settings->min_work_days,
                    'max_work_days' => $this->settings->max_work_days,
                    'min_off_days' => $this->settings->min_off_days,
                    'max_off_days' => $this->settings->max_off_days,
                    'cyclePattern' => $cyclePattern,
                ],
            ];
        }
        return $results;
    }

    protected function computeConsecutiveWorkStreak(int $employeeId, Carbon $targetDate, int $lookback = 30): int
    {
        $streak = 0;
        $date = $targetDate->copy();

        for ($i = 0; $i < $lookback; $i++, $date->subDay()) {
            $row = EmployeeAvailability::where('employee_id', $employeeId)
                ->whereDate('date', $date->toDateString())
                ->first();

            if (!$row) break;

            if ($row->status === 'duty') {
                $streak++;
            } elseif ($row->status === 'na') {
                $streak++;
            } elseif (in_array($row->status, ['off', 'holiday'])) {
                break;
            } else {
                // Optionally count leaves as streak
                if ($this->settings->streak_consider_leave) {
                    $streak++;
                } else {
                    break;
                }
            }
        }

        return $streak;
    }























    // Ensure there is an employee_availability row for date - if not, create from planning/roster
    protected function ensureAvailabilityRow($employeeId, $airportId, $departmentId, Carbon $date)
    {
        $exists = EmployeeAvailability::where('employee_id', $employeeId)
            ->whereDate('date', $date->toDateString())
            ->exists();
        if ($exists) return;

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
    // protected function computeConsecutiveWorkStreak(int $employeeId, Carbon $targetDate, int $lookback = 30): int
    // {

    //     $streak = 0;
    //     $date = $targetDate->copy();
    //     for ($i = 0; $i < $lookback; $i++, $date->subDay()) {
    //         $row = EmployeeAvailability::where('employee_id', $employeeId)
    //             ->whereDate('date', $date->toDateString())
    //             ->first();
    //         if (!$row) {
    //             // treat as not assigned
    //             if ($this->settings->streak_consider_leave) {
    //                 // count as work
    //                 $streak++;
    //                 continue;
    //             } else {
    //                 // reset
    //                 break;
    //             }
    //         }

    //         switch ($row->status) {
    //             case 'duty':
    //                 $streak++;
    //                 break;
    //             case 'off':
    //             case 'holiday':
    //                 // official break in streak
    //                 return $streak;
    //             case 'leave':
    //             case 'na':
    //             default:
    //                 if ($this->settings->streak_consider_leave) {
    //                     $streak++;
    //                     break;
    //                 } else {
    //                     // reset / break
    //                     return $streak;
    //                 }
    //         }
    //     }
    //     return $streak;
    // }

    /**
     * Decide next cycle count (1 or 2) for employee based on last cycle record.
     */
    protected function nextCycleCountForEmployee(int $employeeId): int
    {
        if (! $this->settings->off_cycle_enabled) {
            // default to max_off_days
            return (int)$this->settings->max_off_days;
        }
        // $pattern = $this->settings->off_cycle_pattern ? json_decode($this->settings->off_cycle_pattern, true) : ["1","2"];
        // find last off row and its cycle_week
        $last = EmployeeAvailability::where('employee_id', $employeeId)
            ->where('status', 'off')
            ->orderBy('date', 'desc')
            ->first();

        if (!$last) {
            // start point
            return (int)$this->settings->off_cycle_start;
        }
        // if last had 1 -> next is 2, and vice versa by reading pattern
        // simplest toggle:
        return ($last->cycle_week == 1) ? 2 : 1;
    }

    /**
     * Try to assign offs for employee on/after $startDate
     * respects preference if available, merges to weekend if needed, and checks head requirement
     */
    // protected function assignOffForEmployee($employee, Carbon $startDate, int $offCount): bool
    // {
    //     // 1) Try to place preferred day inside [startDate..startDate + window]
    //     $preferences = $this->getEmployeePreferences($employee->id);
    //     $windowDays = 7; // search window
    //     $candidateDates = [];
    //     for ($d = 0; $d < $windowDays; $d++) {
    //         $candidateDates[] = $startDate->copy()->addDays($d);
    //     }

    //     // Try preferences first
    //     if ($this->settings->preferred_off_allowed && count($preferences)) {
    //         foreach ($preferences as $pref) {
    //             foreach ($candidateDates as $cd) {
    //                 if ($cd->format('l') === $pref['day']) {
    //                     // check availability and head requirement
    //                     if ($this->isDateAssignable($employee, $cd)) {
    //                         return $this->persistOffs($employee, $cd, $offCount);
    //                     }
    //                 }
    //             }
    //         }
    //     }

    //     // fallback: place starting on startDate (consecutive or split)
    //     if ($this->settings->off_mode === 'consecutive') {
    //         // try startDate and next day(s)
    //         $dates = [];
    //         for ($i = 0; $i < $offCount; $i++) {
    //             $dates[] = $startDate->copy()->addDays($i);
    //         }
    //         if ($this->areDatesAssignable($employee, $dates)) {
    //             return $this->persistOffsOnDates($employee, $dates);
    //         }
    //     } elseif ($this->settings->off_mode === 'split') {
    //         // simple split attempt: give startDate and startDate + 2 (example)
    //         $d1 = $startDate->copy();
    //         $d2 = $startDate->copy()->addDays(2);
    //         $dates = [$d1, $d2];
    //         $dates = array_slice($dates, 0, $offCount);
    //         if ($this->areDatesAssignable($employee, $dates)) {
    //             return $this->persistOffsOnDates($employee, $dates);
    //         }
    //     } else { // auto
    //         // try to find days with light load - not implemented here (placeholder)
    //         $dates = [$startDate];
    //         if ($offCount == 2) $dates[] = $startDate->copy()->addDays(1);
    //         if ($this->areDatesAssignable($employee, $dates)) {
    //             return $this->persistOffsOnDates($employee, $dates);
    //         }
    //     }

    //     // If we reach here, couldn't assign
    //     return false;
    // }

    protected function getEmployeePreferences(int $employeeId)
    {
        $record = EmployeeOffDay::where('employee_id', $employeeId)->first();

        if (! $record || empty($record->off_days)) {
            return collect(); // return empty collection for consistency
        }

        $offDays = $record->off_days; // already casted to array

        // If your off_days are saved like: [['day' => 'Thursday', 'priority' => 1], ...]
        // then we can sort by priority:
        usort($offDays, fn($a, $b) => $a['priority'] <=> $b['priority']);

        return collect($offDays);
    }


    protected function isDateAssignable($employee, Carbon $date): bool
    {
        // 1. check availability row status (should not be 'duty' or 'holiday' etc.)
        $row = EmployeeAvailability::where('employee_id', $employee->id)
            ->whereDate('date', $date->toDateString())
            ->first();
        if ($row && $row->status === 'duty') return false;

        // 2. check head requirement for employee's department/shift/day
        $head = StaffSequence::where('airport_id', $employee->airport_i)
            ->whereDate('date', $date)
            ->whereNotIn('row', [498])
            ->max('row') ?? 0;
        // $head = staffPlanning::where('airport_id', $employee->airport_id)
        //         ->where('department_id', $employee->department_id)
        //         ->whereDate('date', $date->toDateString())
        //         ->first();
        if ($head) {
            // count currently scheduled working staff for that department/date
            $workingCount = EmployeeAvailability::where('airport_id', $employee->airport_id)
                ->where('department_id', $employee->department_id)
                ->whereDate('date', $date->toDateString())
                ->where('status', 'duty')
                ->count();
            if (($workingCount - 1) < $head->required_staff) {
                return false; // can't remove this employee
            }
        }
        return true;
    }

    protected function areDatesAssignable($employee, array $dates): bool
    {
        foreach ($dates as $d) {
            if (! $this->isDateAssignable($employee, $d)) return false;
        }
        return true;
    }

    protected function persistOffs($employee, Carbon $startDate, int $offCount): bool
    {
        $dates = [];
        for ($i = 0; $i < $offCount; $i++) $dates[] = $startDate->copy()->addDays($i);
        return $this->persistOffsOnDates($employee, $dates);
    }

    protected function persistOffsOnDates($employee, array $dates): bool
    {
        DB::beginTransaction();
        try {
            foreach ($dates as $d) {
                // merge-to-weekend handling
                if ($this->settings->merge_to_weekend && $d->format('l') === 'Saturday') {
                    // also ensure Sunday is assigned as off (if possible)
                    $sun = $d->copy()->addDay();
                    if ($this->isDateAssignable($employee, $sun)) {
                        $this->upsertOffRow($employee, $sun, 'weekend', null, true);
                    }
                }

                $this->upsertOffRow($employee, $d, 'cycle', null, false);
            }
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // log exception
            \Log::error("persistOffsOnDates error: " . $e->getMessage());
            return false;
        }
    }

    protected function upsertOffRow($employee, Carbon $date, $reason = 'cycle', $cycleWeek = null, $preferredMatch = false)
    {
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
    }
}
