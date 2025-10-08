<?php

namespace App\Services;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\HRM\StaffSequence;
use App\Models\EmployeeAvailability;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

class EmployeeAvailabilityService
{
    // NOT AVAILABLE EMPLOYEE
    public function employeeNotAvailable($employee, $startDate, $endDate, $employeeId, $employee_name, $airport_name, $department_id, $is_unassigned, $airport_id, $department)
    {
        $jsonData = [];
        // $is_unassigned = true;
        $employee_weekly = $employee->max_hours ? ($employee->max_hours / 4) : 0;
        $employee_monthly = $employee->max_hours ? $employee->max_hours : 0;

        $group = "data-uname='{$employee_name}' data-item='employee' data-id='{$employee->id}'";

        foreach ($employee->notAvailable as $not_available) {
            if (!empty($not_available->from_date_time) && !empty($not_available->to_date_time)) {
                // Date-range based unavailability
                $period = CarbonPeriod::create($startDate, $endDate);
                foreach ($period as $date) {
                    if (
                        $date->format('Y-m-d') == $not_available->from_date_time ||
                        $date->format('Y-m-d') == $not_available->to_date_time
                    ) {
                        $na_start = $date->copy()->setTime(0, 0, 0);
                        $na_end = $date->copy()->setTime(23, 59, 59);

                        if ($na_end->lt(Carbon::parse($startDate)) || $na_start->gt(Carbon::parse($endDate))) {
                            continue;
                        }

                        $jsonData[] = $this->notAvailableDataFormatting(
                            $employee,
                            $na_start,
                            $na_end,
                            $group,
                            $employeeId,
                            $employee_name,
                            $employee_weekly,
                            $employee_monthly,
                            $airport_name,
                            $department_id,
                            $startDate,
                            $airport_id,
                            $department,
                        );
                        $is_unassigned = false;
                    }
                }
            } else {
                // Day-of-week based unavailability
                $currentDay = strtolower(Carbon::parse($startDate)->format('l'));
                if (strtolower($not_available->days) !== $currentDay) {
                    continue;
                }

                $na_start_time = Carbon::parse($not_available->from ?? '00:00:00');
                $na_end_time = Carbon::parse($not_available->to ?? '23:59:00');

                $na_start = Carbon::parse($startDate)->setTime(
                    $na_start_time->hour,
                    $na_start_time->minute,
                    $na_start_time->second
                );
                $na_end = Carbon::parse($endDate)->setTime(
                    $na_end_time->hour,
                    $na_end_time->minute,
                    $na_end_time->second
                );

                $jsonData[] = $this->notAvailableDataFormatting(
                    $employee,
                    $na_start,
                    $na_end,
                    $group,
                    $employeeId,
                    $employee_name,
                    $employee_weekly,
                    $employee_monthly,
                    $airport_name,
                    $department_id,
                    $startDate,
                    $airport_id,
                    $department,
                );
                $is_unassigned = false;
            }
        }

        return [$jsonData, $is_unassigned];
    }

    private function notAvailableDataFormatting($employee, $na_start, $na_end, $group, $employeeId, $employee_name, $employee_weekly, $employee_monthly,  $airport_name, $department_id, $startDate, $airport_id, $department)
    {
        $airport = $employee?->airport?->iata_code ?? "";
        return [
            'start_date' => [
                (string)$na_start->year,
                $na_start->month - 1,
                (string)$na_start->day,
                (string)$na_start->hour,
                $na_start->minute,
                0
            ],
            'end_date' => [
                (string)$na_end->year,
                $na_end->month - 1,
                (string)$na_end->day,
                (string)$na_end->hour,
                $na_end->minute,
                0
            ],
            "group" => "<span class='tooltip-wrapper' tabindex='0'><a {$group} class='color-green' target='_blank' href="
                . route('hr.profile.user', ["id" => Crypt::encrypt($employeeId), "source" => 'service_tab']) . "><span>{$employee_name}</span><a class='view-trigger' target='_blank' href='" . route('hr.profile.user', ["id" => Crypt::encrypt($employeeId), "source" => 'service_tab']) . "'>
                                <i class='fa fa-user'></i>
                                </a>
                                <button data-id='{$employee->id}' data-airport_id='{$airport_id}' data-date='{$startDate}' class='tooltip-trigger un-employee-modal'>i</button>
                                </a></span>",
            'className' => "not-available",
            'content' => "<div id='employee-{$employee->id}' data-employee_id='{$employee->id}' data-location='{$airport_name}' data-department_id='{$department_id}' 
                data-name='{$employee_name}' data-is_assigned='false' data-leave='NOT AVAILABLE' 
                data-from='{$na_start->toDateTimeString()}' data-to='{$na_end->toDateTimeString()}' 
                data-rmks='-' data-airline='' class='row fw-flight-item' data-employee='1' onclick='openModal(this)' >
                <div class='col-12 flightStandard'>
                    {$airport}-{$department}
                    <span class='staff_watch_box_center_100'>NOT AVAILABLE</span>
                </div>
            </div>"
        ];
    }

    // LEAVE EMPLOYEE
    public function employeeLeave($employee, $startDate, $endDate, $employeeId, $employee_name, $airport_name, $department_id, $is_unassigned, $airport_id, $department)
    {
        $jsonData = [];
        // $is_unassigned = true;
        $employee_weekly = $employee->max_hours ? ($employee->max_hours / 4) : 0;
        $employee_monthly = $employee->max_hours ? $employee->max_hours : 0;
        $airport = $employee?->airport?->iata_code ?? "";
        $group = "data-uname='{$employee_name}' data-item='employee' data-id='{$employee->id}'";


        foreach ($employee->approvedLeaves as $leave) {
            $leaveTypeTitle = isset($leave->HRMleaveType) && isset($leave->HRMleaveType->title) ? $leave->HRMleaveType->title : "Leave";
            $leaveStart = Carbon::parse($leave->start_date);
            $leaveEnd   = Carbon::parse($leave->end_date);

            // Ensure the leave window fits within our requested range
            $leaveStart = $leaveStart->greaterThan($startDate) ? $leaveStart : $startDate;
            $leaveEnd   = ($leaveEnd->lessThan($endDate) ? $leaveEnd : $endDate)->setTime(23, 59, 0);

            if ($leaveStart <= $leaveEnd) {
                $jsonData[] = [
                    'start_date' => [
                        $leaveStart->year,
                        $leaveStart->month - 1,
                        $leaveStart->day,
                        0,
                        0,
                        0
                    ],
                    'end_date' => [
                        $leaveEnd->year,
                        $leaveEnd->month - 1,
                        $leaveEnd->day,
                        23,
                        59,
                        0
                    ],
                    "group" => "<span class='tooltip-wrapper' tabindex='0'><a {$group} class='color-green' target='_blank' href="
                        . route('hr.profile.user', ["id" => Crypt::encrypt($employeeId), "source" => 'service_tab']) . "><span>{$employee_name}</span><a class='view-trigger' target='_blank' href='" . route('hr.profile.user', ["id" => Crypt::encrypt($employeeId), "source" => 'service_tab']) . "'>
                                <i class='fa fa-user'></i>
                                </a>
                                <button data-id='{$employee->id}' data-airport_id='{$airport_id}' data-date='{$startDate}' class='tooltip-trigger un-employee-modal'>i</button>
                                </a></span>",
                    'className' => "leave",
                    'content' => "<div class='row fw-flight-item' 
                                        data-location='{$airport_name}' 
                                        data-employee_id='{$employee->id}'
                                        data-staff='{$employee_name}' 
                                        data-name='{$employee_name}'
                                        data-department_id='{$department_id}'
                                        data-is_assigned='false'
                                        data-leave='DAY OFF' 
                                        data-from='{$leave->start_date} 00:00:00' 
                                        data-to='{$leave->end_date} 23:59:00' 
                                        data-rmks='{$leave->leave_reason}' 
                                        data-airline='' 
                                        data-employee='1'
                                        onclick='openModal(this)'>
                                        <div class='col-12 flightStandard'>
                                            {$airport}-{$department}
                                            <span class='staff_watch_box_center_100'>{$leaveTypeTitle}</span>
                                        </div>
                                    </div>"
                ];
                $is_unassigned = false;
            }
        }
        return [$jsonData, $is_unassigned];
    }

    // DAY OFF EMPLOYEE
    public function employeeOffDay(
        $employee,
        $startDate,
        $endDate,
        $employeeId,
        $employee_name,
        $airport_name,
        $department_id,
        $is_unassigned,
        $airport_id,
        $department
    ) {
        $jsonData = [];

        $period = CarbonPeriod::create($startDate, $endDate);
        $airport = $employee?->airport?->iata_code ?? "";

        foreach ($period as $date) {
            $availability = EmployeeAvailability::where('employee_id', $employee->id)
                ->whereDate('date', $date->toDateString())
                ->where('status', 'off')
                ->first();

            if ($availability) {
                $na_start = $date->copy()->setTime(0, 0, 0);
                $na_end   = $date->copy()->setTime(23, 59, 59);

                $group = "data-uname='{$employee_name}' data-item='employee' data-id='{$employee->id}'";

                $jsonData[] = [
                    'start_date' => [
                        (string) $na_start->year,
                        $na_start->month - 1,
                        (string) $na_start->day,
                        (string) $na_start->hour,
                        $na_start->minute,
                        0
                    ],
                    'end_date' => [
                        (string) $na_end->year,
                        $na_end->month - 1,
                        (string) $na_end->day,
                        (string) $na_end->hour,
                        $na_end->minute,
                        0
                    ],
                    "group" => " <span class='tooltip-wrapper' tabindex='0'>
                        <a {$group} class='color-green' target='_blank'
                            href='" . route('hr.profile.user', [
                        "id" => Crypt::encrypt($employeeId),
                        "source" => 'service_tab'
                    ]) . "'>
                            <span>{$employee_name}</span>
                            <a class='view-trigger' target='_blank'
                                href='" . route('hr.profile.user', [
                        "id" => Crypt::encrypt($employeeId),
                        "source" => 'service_tab'
                    ]) . "'>
                                <i class='fa fa-user'></i>
                            </a>
                            <button data-id='{$employee->id}' data-airport_id='{$airport_id}'
                                    data-date='{$date->toDateString()}'
                                    class='tooltip-trigger un-employee-modal'>i</button>
                        </a></span>",
                    'className' => "day_off",
                    'content' => "<div id='employee-{$employee->id}' data-employee_id='{$employee->id}'
                                    data-item='employee' data-location='{$airport_name}'
                                    data-department_id='{$department_id}'
                                    data-is_assigned='false'
                                    data-name='{$employee_name}'
                                    data-leave='OFF DAY'
                                    data-from='{$na_start->toDateTimeString()}'
                                    data-to='{$na_end->toDateTimeString()}'
                                    data-rmks='-' data-airline=''
                                    class='row fw-flight-item context-menu-three' data-employee='1' onclick='openModal(this)'>
                                    <div class='col-12 flightStandard'>
                                        {$airport}-{$department}
                                        <span class='staff_watch_box_center_100'>OFF DAY</span>
                                    </div>
                                </div>"
                ];

                $is_unassigned = false;
            }
        }

        return [$jsonData, $is_unassigned];
    }

    // NOT AVAILABLE EMPLOYEE
    public function staffWatchEmployeeNotAvailable($employee, $startDate, $endDate, $employeeId, $employee_name, $airport_name, $department_id, $is_unassigned,$department)
    {
        $jsonData = [];
        // $is_unassigned = true;

        $group = "data-uname='{$employee_name}' data-item='employee' data-id='{$employee->id}'";

        foreach ($employee->notAvailable as $not_available) {
            if (!empty($not_available->from_date_time) && !empty($not_available->to_date_time)) {
                // Date-range based unavailability
                $period = CarbonPeriod::create($startDate, $endDate);
                foreach ($period as $date) {
                    if (
                        $date->format('Y-m-d') == $not_available->from_date_time ||
                        $date->format('Y-m-d') == $not_available->to_date_time
                    ) {
                        $na_start = $date->copy()->setTime(0, 0, 0);
                        $na_end = $date->copy()->setTime(23, 59, 59);

                        if ($na_end->lt(Carbon::parse($startDate)) || $na_start->gt(Carbon::parse($endDate))) {
                            continue;
                        }

                        $jsonData[] = $this->staffWatchNotAvailableDataFormatting(
                            $employee,
                            $na_start,
                            $na_end,
                            $group,
                            $employeeId,
                            $employee_name,
                            $airport_name,
                            $department_id,
                            $department
                        );
                        $is_unassigned = false;
                    }
                }
            } else {
                // Day-of-week based unavailability
                $currentDay = strtolower(Carbon::parse($startDate)->format('l'));
                if (strtolower($not_available->days) !== $currentDay) {
                    continue;
                }

                $na_start_time = Carbon::parse($not_available->from ?? '00:00:00');
                $na_end_time = Carbon::parse($not_available->to ?? '23:59:00');

                $na_start = Carbon::parse($startDate)->setTime(
                    $na_start_time->hour,
                    $na_start_time->minute,
                    $na_start_time->second
                );
                $na_end = Carbon::parse($endDate)->setTime(
                    $na_end_time->hour,
                    $na_end_time->minute,
                    $na_end_time->second
                );

                $jsonData[] = $this->staffWatchNotAvailableDataFormatting(
                    $employee,
                    $na_start,
                    $na_end,
                    $group,
                    $employeeId,
                    $employee_name,
                    $airport_name,
                    $department_id,
                    $department
                );
                $is_unassigned = false;
            }
        }

        return [$jsonData, $is_unassigned];
    }

    private function staffWatchNotAvailableDataFormatting($employee, $na_start, $na_end, $group, $employeeId, $employee_name, $airport_name, $department_id,$department)
    {
        $airport = $employee?->airport?->iata_code ?? "";
        return [
            'start_date' => [
                (string)$na_start->year,
                $na_start->month - 1,
                (string)$na_start->day,
                (string)$na_start->hour,
                $na_start->minute,
                0
            ],
            'end_date' => [
                (string)$na_end->year,
                $na_end->month - 1,
                (string)$na_end->day,
                (string)$na_end->hour,
                $na_end->minute,
                0
            ],
            "group" => "<a {$group} class='color-green' target='_blank' href=" . route('hr.profile.user', $employeeId) . ">{$employee_name}</a>",
            'className' => "not-available",
            'content' => "<div id='employee-{$employee->id}' data-employee_id='{$employee->id}' data-location='{$airport_name}' data-department_id='{$department_id}' 
                data-name='{$employee_name}' data-leave='NOT AVAILABLE' 
                data-from='{$na_start->toDateTimeString()}' data-to='{$na_end->toDateTimeString()}' 
                data-rmks='-' data-airline='' class='row fw-flight-item' data-employee='1' onclick='openModal(this)' >
                <div class='col-12 flightStandard'>
                    {$airport}-{$department}
                    <span class='staff_watch_box_center_100'>NOT AVAILABLE</span>
                </div>
            </div>"
        ];
    }

    // LEAVE EMPLOYEE
    public function staffWatchEmployeeLeave($employee, $startDate, $endDate, $employeeId, $employee_name, $airport_name, $department_id, $is_unassigned,$department)
    {
        $jsonData = [];
        $airport = $employee?->airport?->iata_code ?? "";

        // $is_unassigned = true;

        foreach ($employee->approvedLeaves as $leave) {
            $leaveTypeTitle = isset($leave->HRMleaveType) && isset($leave->HRMleaveType->title) ? $leave->HRMleaveType->title : "Leave";
            $leaveStart = Carbon::parse($leave->start_date);
            $leaveEnd   = Carbon::parse($leave->end_date);

            // Ensure the leave window fits within our requested range
            $leaveStart = $leaveStart->greaterThan($startDate) ? $leaveStart : $startDate;
            $leaveEnd   = ($leaveEnd->lessThan($endDate) ? $leaveEnd : $endDate)->setTime(23, 59, 0);

            if ($leaveStart <= $leaveEnd) {
                $jsonData[] = [
                    'start_date' => [
                        $leaveStart->year,
                        $leaveStart->month - 1,
                        $leaveStart->day,
                        0,
                        0,
                        0
                    ],
                    'end_date' => [
                        $leaveEnd->year,
                        $leaveEnd->month - 1,
                        $leaveEnd->day,
                        23,
                        59,
                        0
                    ],
                    "group" => "<a data-uname='{$employee_name}' data-item='employee' data-id='{$employee->id}' class='color-green' target='_blank' href="
                        . route('hr.profile.user', $employeeId) . ">{$employee_name}</a>",
                    'className' => "leave",
                    'content' => "<div class='row fw-flight-item' 
                                        id='employee-{$employee->id}'
                                        data-location='{$airport_name}' 
                                        data-employee_id='{$employee->id}'
                                        data-staff='{$employee_name}' 
                                        data-name='{$employee_name}'
                                        data-department_id='{$department_id}'
                                        data-leave='DAY OFF' 
                                        data-from='{$leave->start_date} 00:00:00' 
                                        data-to='{$leave->end_date} 23:59:00' 
                                        data-rmks='{$leave->leave_reason}' 
                                        data-employee='1'
                                        onclick='openModal(this)'
                                        data-airline=''>
                                        <div class='col-12 flightStandard'>
                                            {$airport}-{$department}
                                            <span class='staff_watch_box_center_100'>{$leaveTypeTitle}</span>
                                        </div>
                                    </div>"
                ];
            }
            $is_unassigned = false;
        }
        return [$jsonData, $is_unassigned];
    }

    // DAY OFF EMPLOYEE
    public function staffWatchEmployeeOffDay($employee, $startDate, $endDate, $employeeId, $employee_name, $airport_name, $department_id, $is_unassigned,$department)
    {
        $jsonData = [];
        $airport = $employee?->airport?->iata_code ?? "";

        // $is_unassigned = true;

        $period = CarbonPeriod::create($startDate, $endDate);
        foreach ($period as $date) {
            $group = "data-uname='{$employee_name}' data-item='employee' data-id='{$employee->id}'";

            $isDayOff  = EmployeeAvailability::where('employee_id', $employee->id)
                ->whereDate('date', $date->toDateString())
                ->where('status', 'off')
                ->first();
            Log::info($employee_name);     
            Log::info($isDayOff);


            if ($isDayOff) {
                $na_start = $date->copy()->setTime(0, 0, 0);
                $na_end = $date->copy()->setTime(23, 59, 59);

                $jsonData[] = [
                    'start_date' => [
                        (string)$na_start->year,
                        $na_start->month - 1,
                        (string)$na_start->day,
                        (string)$na_start->hour,
                        $na_start->minute,
                        0
                    ],
                    'end_date' => [
                        (string)$na_end->year,
                        $na_end->month - 1,
                        (string)$na_end->day,
                        (string)$na_end->hour,
                        $na_end->minute,
                        0
                    ],
                    "group" => "<a {$group} class='color-green' target='_blank' href="
                        . route('hr.profile.user', $employeeId) . ">{$employee_name}</a>",
                    'className' => "day_off",
                    'content' => "<div id='employee-{$employee->id}' data-item='employee' 
                                    data-location='{$airport_name}' data-department_id='{$department_id}' 
                                    data-name='{$employee_name}' data-leave='OFF DAY' 
                                    data-from='{$na_start->toDateTimeString()}' data-to='{$na_end->toDateTimeString()}' 
                                    data-rmks='-' data-airline='' class='row fw-flight-item' onclick='openModal(this)'>
                                    <div class='col-12 flightStandard'>
                                        {$airport}-{$department}
                                        <span class='staff_watch_box_center_100'>OFF DAY</span>
                                    </div>
                                </div>"
                ];
                $is_unassigned = false;
            }
        }

        return [$jsonData, $is_unassigned];
    }
}
