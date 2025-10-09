<?php

namespace App\Services;

use App\Models\HRM\Employee;
use App\Models\HRM\RosterServiceClient;
use App\Models\HRM\Shift;
use App\Models\HRM\StaffSequence;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class EmployeeShiftRosterService
{


    public function makeRoster($airportId, $date, $excludedDepartment, $group_id, $departmentShifts, $hiddenPosition, $exemptPosition)
    {
        if (empty($departmentShifts)) {
            return;
        }

        $departmentRequirements = [];
        foreach ($departmentShifts as $deptShift) {
            $deptId = $deptShift['department_id'];
            foreach ($deptShift['shifts'] as $shift) {
                $departmentRequirements[$deptId][$shift['shift_id']] = $shift['required_staff'];
            }
        }

        $excludedNames = ['Ammar Ahmad', 'Ejaz Khan', 'Waqar Ahmad'];

        $rawRows = StaffSequence::with(['slaService.airlineSla'])
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotNull('sla_id')
            ->whereNotNull('row')
            ->whereNotIn('row', [498])
            ->get();

        $assignedEmpIds = [];

        if ($rawRows->contains(function ($row) {
            return !is_null($row->employee_id);
        })) {
            $assignedEmpIds = RosterServiceClient::where('date', $date)
                ->where('airport_id', $airportId)
                ->whereNotNull('employee_id')
                ->pluck('employee_id')
                ->unique()
                ->values()
                ->toArray();
        }

        $dateObj = Carbon::parse($date);

        $shiftEmployee = Employee::with(['staffAirlineServices', 'approvedLeaves', 'notAvailable', 'dayOff', 'shift'])
            ->where('airport_id', $airportId)
            ->where('is_active', 1)
            ->whereIn('department_id', $excludedDepartment)
            ->when($group_id, function ($query) use ($group_id) {
                return $query->whereIn('department_id', $group_id);
            })
            ->whereNotIn('name', $excludedNames)
            ->whereNotIn('id', $assignedEmpIds)
            ->when(isset($hiddenPosition) && !empty($hiddenPosition), function ($query) use ($hiddenPosition) {
                return $query->whereNotIn('designation_id', $hiddenPosition);
            })
            ->when(isset($exemptPosition) && !empty($exemptPosition), function ($query) use ($exemptPosition) {
                return $query->whereNotIn('designation_id', $exemptPosition);
            })
            ->get()->filter(function ($employee) use ($dateObj) {
                return !(
                    // Leave check
                    $employee->approvedLeaves->filter(function ($leave) use ($dateObj) {
                        $startDate = \Carbon\Carbon::parse($leave->start_date);
                        $endDate = \Carbon\Carbon::parse($leave->end_date);
                        return $dateObj->between($startDate, $endDate);
                    })->isNotEmpty()
                    // Day off
                    || $employee->dayOff->where('status', 'off')->where('date', $dateObj->toDateString())->isNotEmpty()
                );
            });

        // Debug: Check kitne employees mil rahe hain

        $employeesWithShift = [];
        $employeesWithoutShift = [];

        foreach ($shiftEmployee as $employee) {
            // Only process employees from departments that have requirements
            if (!isset($departmentRequirements[$employee->department_id])) {
                continue; // Skip employees from departments not in requirements
            }

            if ($employee->shift) {
                $employeesWithShift[$employee->department_id][] = $employee;
            } else {
                $employeesWithoutShift[$employee->department_id][] = $employee;
            }
        }

        // Debug: Categorized employees

        $data = [];
        $row = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', [498])
            ->max('row') ?? 0;

        $totalAssigned = 0; // Track total assigned staff

        // Step 1: Assign employees with existing shifts
        foreach ($employeesWithShift as $deptId => $employees) {
            if (!isset($departmentRequirements[$deptId])) continue;

            foreach ($employees as $employee) {

                $isAvailable = true;

                foreach ($employee->notAvailable as $na) {
                    if (!empty($na->from_date_time) && !empty($na->to_date_time)) {
                        if (
                            Carbon::parse($date)->between(
                                Carbon::parse($na->from_date_time),
                                Carbon::parse($na->to_date_time)
                            )
                        ) {
                            $isAvailable = false;
                        }
                    }
                    if (!empty($na->days) && !empty($na->from) && !empty($na->to)) {
                        $currentDay = strtolower(Carbon::parse($date)->format('l'));
                        if (strtolower($na->days) === $currentDay) {
                            $isAvailable = true;
                        }
                    }
                }

                if (!$isAvailable) {
                    continue;
                }

                $shift = $employee->shift;
                $shiftId = $shift->id;

                // Check if this shift is required for this department
                if (isset($departmentRequirements[$deptId][$shiftId]) && $departmentRequirements[$deptId][$shiftId] > 0) {
                    $departmentRequirements[$deptId][$shiftId]--;
                    $row++;
                    $record = $this->makeRecord($employee, $shift, $date, $airportId, $row);

                    if (isset($record[0])) { // Midnight shift
                        $data[] = $record[0];
                        $data[] = $record[1];
                        $row++; // Extra row for second part of midnight shift
                        $totalAssigned += 1; // 1 employee, 2 records
                    } else {
                        $data[] = $record;
                        $totalAssigned += 1; // 1 employee, 1 record
                    }
                }
            }
        }


        // Step 2: Assign remaining employees to fulfill requirements (SIRF REQUIRED STAFF TAK)
        foreach ($departmentRequirements as $deptId => $shifts) {
            if (!isset($employeesWithoutShift[$deptId]) || empty($employeesWithoutShift[$deptId])) continue;

            $availableEmployees = $employeesWithoutShift[$deptId];
            $employeeIndex = 0;

            // Calculate total required staff for this department
            $deptTotalRequired = array_sum($shifts);

            foreach ($shifts as $shiftId => $requiredStaff) {
                if ($requiredStaff <= 0) continue;

                $shift = Shift::find($shiftId);
                if (!$shift) continue;


                for ($i = 0; $i < $requiredStaff && $employeeIndex < count($availableEmployees); $i++) {
                    $employee = $availableEmployees[$employeeIndex];

                    $isAvailable = true;
                    foreach ($employee->notAvailable as $na) {
                        if (!empty($na->from_date_time) && !empty($na->to_date_time)) {
                            if (
                                Carbon::parse($date)->between(
                                    Carbon::parse($na->from_date_time),
                                    Carbon::parse($na->to_date_time)
                                )
                            ) {
                                $isAvailable = false;
                            }
                        }
                        if (!empty($na->days) && !empty($na->from) && !empty($na->to)) {
                            $currentDay = strtolower(Carbon::parse($date)->format('l'));
                            if (strtolower($na->days) === $currentDay) {
                                $isAvailable = true;
                            }
                        }
                    }

                    if (!$isAvailable) {
                        break;
                    }

                    $row++;
                    $record = $this->makeRecord($employee, $shift, $date, $airportId, $row);

                    if (isset($record[0])) { // Midnight shift
                        $data[] = $record[0];
                        $data[] = $record[1];
                        $row++; // Extra row for second part of midnight shift
                        $totalAssigned += 1; // 1 employee, 2 records
                    } else {
                        $data[] = $record;
                        $totalAssigned += 1; // 1 employee, 1 record
                    }

                    $employeeIndex++;

                    // Check if department total requirement reached
                    if ($employeeIndex >= $deptTotalRequired) {
                        break 2; // Break both loops
                    }
                }
            }

            // Agar department requirement fulfill ho gayi hai, toh next department par jao
            if ($employeeIndex >= $deptTotalRequired) {
                continue;
            }
        }



        if (!empty($data)) {
            StaffSequence::insert($data);
        }
    }

    private function makeRecord($employee, $shift, $date, $airportId, $row)
    {
        $startTime = Carbon::parse($shift->start_time);
        $endTime = Carbon::parse($shift->end_time);

        if ($endTime->lessThanOrEqualTo($startTime)) {
            // Midnight crossing shift - two records
            return [
                [
                    'employee_id' => $employee->id,
                    'shift_name'  => $shift->shift_name,
                    'sla_time_in' => Carbon::parse($date . ' ' . $shift->start_time)->format('Y-m-d H:i:s'),
                    'sla_time_out' => Carbon::parse($date . ' 23:59:59')->format('Y-m-d H:i:s'),
                    'airport_id'  => $airportId,
                    'date'        => $date,
                    'shift_type'  => true,
                    'row'         => $row,
                    'is_active'   => 1,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ],
                [
                    'employee_id' => $employee->id,
                    'shift_name'  => $shift->shift_name,
                    'sla_time_in' => Carbon::parse($date)->addDay()->format('Y-m-d 00:00:00'),
                    'sla_time_out' => Carbon::parse($date)->addDay()->format('Y-m-d ' . $shift->end_time),
                    'airport_id'  => $airportId,
                    'date'        => Carbon::parse($date)->addDay()->format('Y-m-d'),
                    'shift_type'  => true,
                    'row'         => $row + 1,
                    'is_active'   => 1,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]
            ];
        } else {
            // Normal shift - single record
            return [
                'employee_id' => $employee->id,
                'shift_name'  => $shift->shift_name,
                'sla_time_in' => Carbon::parse($date . ' ' . $shift->start_time)->format('Y-m-d H:i:s'),
                'sla_time_out' => Carbon::parse($date . ' ' . $shift->end_time)->format('Y-m-d H:i:s'),
                'airport_id'  => $airportId,
                'date'        => $date,
                'shift_type'  => true,
                'row'         => $row,
                'is_active'   => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }
    }

    public function makeRosterForSelectedEmployees($airportId, $date, $group_id, $hiddenPosition, $exemptPosition, $employeeIds)
    {

        if (empty($employeeIds)) {
            return;
        }

        $excludedNames = ['Ammar Ahmad', 'Ejaz Khan', 'Waqar Ahmad'];

        $rawRows = StaffSequence::with(['slaService.airlineSla'])
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotNull('sla_id')
            ->whereNotNull('row')
            ->whereNotIn('row', [498])
            ->get();

        $assignedEmpIds = [];

        if ($rawRows->contains(function ($row) {
            return !is_null($row->employee_id);
        })) {
            $assignedEmpIds = RosterServiceClient::where('date', $date)
                ->where('airport_id', $airportId)
                ->whereNotNull('employee_id')
                ->pluck('employee_id')
                ->unique()
                ->values()
                ->toArray();
        }

        $dateObj = Carbon::parse($date);

        $shiftEmployee = Employee::with(['staffAirlineServices', 'approvedLeaves', 'notAvailable', 'dayOff', 'shift'])
            ->where('airport_id', $airportId)
            ->where('is_active', 1)
            ->when($group_id, function ($query) use ($group_id) {
                return $query->whereIn('department_id', $group_id);
            })
            ->whereNotIn('name', $excludedNames)
            ->whereNotIn('id', $assignedEmpIds)
            ->when(isset($hiddenPosition) && !empty($hiddenPosition), function ($query) use ($hiddenPosition) {
                return $query->whereNotIn('designation_id', $hiddenPosition);
            })
            ->when(isset($exemptPosition) && !empty($exemptPosition), function ($query) use ($exemptPosition) {
                return $query->whereNotIn('designation_id', $exemptPosition);
            })
            ->whereIn('id', $employeeIds)
            ->get()->filter(function ($employee) use ($dateObj) {
                return !(
                    // Leave check
                    $employee->approvedLeaves->filter(function ($leave) use ($dateObj) {
                        $startDate = \Carbon\Carbon::parse($leave->start_date);
                        $endDate = \Carbon\Carbon::parse($leave->end_date);
                        return $dateObj->between($startDate, $endDate);
                    })->isNotEmpty()
                    // Day off
                    || $employee->dayOff->where('status', 'off')->where('date', $dateObj->toDateString())->isNotEmpty()
                );
            });


        $employeesWithShift = [];
        $employeesWithoutShift = [];

        foreach ($shiftEmployee as $employee) {
            if (isset($departmentRequirements[$employee->id])) {
                continue;
            }

            if ($employee->shift) {
                $employeesWithShift[$employee->id] = $employee;
            } else {
                $employeesWithoutShift[$employee->id] = $employee;
            }
        }


        $row = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', [498])
            ->max('row') ?? 0;

        foreach ($employeesWithShift as $empId => $employee) {
            $isAlreadyAssigned = StaffSequence::where('employee_id', $empId)
                ->where('airport_id', $airportId)
                ->whereDate('date', $date)
                ->exists();

            if ($isAlreadyAssigned) {
                continue;
            }

            $isAvailable = true;

            foreach ($employee->notAvailable as $na) {
                if (!empty($na->from_date_time) && !empty($na->to_date_time)) {
                    if (
                        Carbon::parse($date)->between(
                            Carbon::parse($na->from_date_time),
                            Carbon::parse($na->to_date_time)
                        )
                    ) {
                        $isAvailable = false;
                    }
                }
                if (!empty($na->days) && !empty($na->from) && !empty($na->to)) {
                    $currentDay = strtolower(Carbon::parse($date)->format('l'));
                    if (strtolower($na->days) === $currentDay) {
                        $isAvailable = true;
                    }
                }
            }

            if (!$isAvailable) {
                continue;
            }


            $shift = $employee->shift;
            $row++;
            $record = $this->makeRecord($employee, $shift, $date, $airportId, $row);

            if (isset($record[0])) { // Midnight shift
                $data[] = $record[0];
                $data[] = $record[1];
                $row++; // Extra row for second part of midnight shift

            } else {
                $data[] = $record;
            }
        }

        $shifts = Shift::where('status', 'active')->get();
        if ($shifts->isEmpty()) return;
        $shiftCount = $shifts->count();

        foreach ($employeesWithoutShift as $empId => $employee) {
            $isAlreadyAssigned = StaffSequence::where('employee_id', $empId)
                ->where('airport_id', $airportId)
                ->whereDate('date', $date)
                ->exists();

            if ($isAlreadyAssigned) {
                continue;
            }
            $isAvailable = true;
            foreach ($employee->notAvailable as $na) {
                if (!empty($na->from_date_time) && !empty($na->to_date_time)) {
                    if (
                        Carbon::parse($date)->between(
                            Carbon::parse($na->from_date_time),
                            Carbon::parse($na->to_date_time)
                        )
                    ) {
                        $isAvailable = false;
                    }
                }
                if (!empty($na->days) && !empty($na->from) && !empty($na->to)) {
                    $currentDay = strtolower(Carbon::parse($date)->format('l'));
                    if (strtolower($na->days) === $currentDay) {
                        $isAvailable = true;
                    }
                }
            }

            if (!$isAvailable) {
                continue;
            }

            static $index = 0;
            $assignedShift = $shifts[$index % $shiftCount];
            $row++;
            $record = $this->makeRecord($employee, $assignedShift, $date, $airportId, $row);

            if (isset($record[0])) {
                $data[] = $record[0];
                $data[] = $record[1];
                $row++;
            } else {
                $data[] = $record;
            }
            $index++;
        }


        if (!empty($data)) {
            StaffSequence::insert($data);
        }
    }
}
