<?php

namespace App\Http\Controllers\HRM;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use App\Models\Admin\Department;
use App\Models\HRM\Employee;
use App\Models\HRM\Leave;
use App\Models\HRM\LeaveType;
use App\Models\Module;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class RosterReportController extends Controller
{
    public function index(Request $request)
    {
        // Save User Page Visit Activity

        $module = Module::where('name', 'Roster Report')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $departments = Department::where('deleted_at', null)->select('id', 'name')->orderBy('name', 'asc')->get();
        $handling = Airport::select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->orderBy('iata_code', 'asc')->get();

        return view('pages.apps.hr-module.RosterReport.index', compact('departments', 'handling'));
    }

    public function RosterReport(Request $request)
    {
        $filterOption = $request->filterOption;
        $fromDate = $request->fromDate;
        $toDate = $request->toDate;
        $months = $request->months ?? [];
        $years = $request->year;
        $period = $request->period;
        $SelectedMonth = $request->SelectedMonth;
        $SelectedYear = $request->SelectedYear;

        $leaveTypes = LeaveType::where("deleted_at", null)->get();

        $monthList = [];
        $periodData = [];
        $leaveData = [];

        if ($SelectedMonth && $SelectedYear) {
            $clickedMonth = (int)$SelectedMonth;
            $clickedYear = (int)$SelectedYear;

            // FromToDate filter active?

            if ($filterOption === 'FromToDate' && $fromDate && $toDate) {
                $globalFrom = Carbon::parse($fromDate);
                $globalTo = Carbon::parse($toDate);


                $monthStart = Carbon::createFromDate($clickedYear, $clickedMonth, 1)->startOfDay();
                $monthEnd = $monthStart->copy()->endOfMonth()->endOfDay();

                // Adjust start and end dates inside global range

                $start = $monthStart->greaterThan($globalFrom) ? $monthStart : $globalFrom;
                $end = $monthEnd->lessThan($globalTo) ? $monthEnd : $globalTo;
            } else {
                // YearMonth Filter case: full month range

                $start = Carbon::createFromDate($clickedYear, $clickedMonth, 1)->startOfMonth();
                $end = $start->copy()->endOfMonth();
            }

            $monthList[] = [
                'month' => $clickedMonth,
                'year' => $clickedYear,
                'sort_key' => $start->format('Y-m-d')
            ];



            $leaveData = $this->RosterReportData($start, $end, $request);
            $periodData = $this->generatePeriodData($start, $end, $period);

            $table = view('pages.apps.hr-module.RosterReport.partial.table', [
                'data' => [
                    'periodData' => $periodData,
                    'periodType' => $period,
                    'leavesData' => $leaveData,
                    'leaveTypes' => $leaveTypes,
                    'status' => $request->status,
                ]
            ])->render();


            return response()->json([
                'table' => $table,
            ]);
        }


        // --- CASE 1: FromToDate Filter ---

        if ($filterOption === 'FromToDate' && $fromDate && $toDate) {
            $start = Carbon::parse($fromDate)->startOfMonth();
            $end = Carbon::parse($toDate)->endOfMonth();
            // Get all months between start and end

            while ($start <= $end) {
                $monthList[] = ['month' => $start->month, 'year' => $start->year];
                $start->addMonth();
            }


            if ($period === 'monthly') {
                $firstMonth = $monthList[0] ?? null;

                if ($firstMonth) {
                    $month = $firstMonth['month'];
                    $year = $firstMonth['year'];

                    $firstDay = Carbon::createFromDate($year, $month, 1);
                    $lastDay = $firstDay->copy()->endOfMonth();

                    // Adjust for custom from/to dates
                    if ($month == Carbon::parse($fromDate)->month && $year == Carbon::parse($fromDate)->year) {
                        $firstDay = Carbon::parse($fromDate);
                    }

                    if ($month == Carbon::parse($toDate)->month && $year == Carbon::parse($toDate)->year) {
                        $lastDay = Carbon::parse($toDate);
                    }
                    $leaveData = $this->RosterReportData($firstDay, $lastDay, $request);
                    $periodData = $this->generatePeriodData($firstDay, $lastDay, $period);
                }
            }
        }

        // --- CASE 2: YearMonth Filter ---
        if ($filterOption === 'YearMonth' && !empty($months) && !empty($years)) {

            foreach ($years as $year) {
                foreach ($months as $month) {
                    $monthList[] = [
                        'month' => (int)$month,
                        'year' => (int)$year,
                        'sort_key' => Carbon::createFromDate($year, $month, 1)->format('Y-m-d')
                    ];
                }
            }

            // Sort monthList by date
            usort($monthList, function ($a, $b) {
                return strtotime($a['sort_key']) - strtotime($b['sort_key']);
            });

            if ($period === 'monthly') {
                $firstMonth = $monthList[0] ?? null;
                if ($firstMonth) {
                    $date = Carbon::create($firstMonth['year'], $firstMonth['month'], 1);
                    $start = $date->copy();
                    $end = $date->copy()->endOfMonth();


                    $leaveData = $this->RosterReportData($start, $end, $request);
                    $periodData = $this->generatePeriodData($start, $end, $period);
                }
            }
        }


        // --- Load Blade Partials ---

        if ($period === 'monthly') {
            $button = $button = view('pages.apps.hr-module.RosterReport.partial.button', compact('monthList'))->render();
        }



        $table = view('pages.apps.hr-module.RosterReport.partial.table', [
            'data' => [
                'periodData' => $periodData,
                'periodType' => $period,
                'leavesData' => $leaveData,
                'leaveTypes' => $leaveTypes,
                'status' => $request->status,
            ]
        ])->render();



        return response()->json([
            'monthButtonsHtml' => $button,
            'table' => $table,
            'firstMonth' => $monthList[0] ?? null
        ]);
    }

    // private function RosterReportData($startDate, $endDate, $request)
    // {
    //     $allLeaveTypes = LeaveType::whereNull("deleted_at")->get(['id', 'title', 'days', 'color']);

    //     $leavesQuery = Leave::with([
    //         'employee:id,name,airport_id,department_id,designation_id',
    //         'employee.department:id,name',
    //         'employee.position:id,name',
    //         'employee.airport:id,iata_code',
    //         'employee.offDays',
    //         'HRMleaveType:id,title,days,color',
    //     ])
    //         ->whereHas('employee')
    //         ->whereHas('HRMleaveType');

    //     if ($request->filled('status')) {
    //         $status = Str::lower($request->status);

    //         if ($status === "approved") {
    //             $leavesQuery->whereRaw('LOWER(status) = ?', ['approved']);
    //         } else if ($status === "approved-pending") {
    //             $leavesQuery->where(function ($query) {
    //                 $query->whereRaw('LOWER(status) = ?', ['approved'])
    //                     ->orWhereRaw('LOWER(status) = ?', ['pending']);
    //             });
    //         }
    //     }

    //     if ($request->filled('department')) {
    //         $leavesQuery->whereHas('employee', function ($q) use ($request) {
    //             $q->whereIn('department_id', (array)$request->department);
    //         });
    //     }

    //     if ($request->filled('station')) {
    //         $leavesQuery->whereHas('employee.airport', function ($q) use ($request) {
    //             $q->whereIn('iata_code', (array)$request->station);
    //         });
    //     }

    //     $groupedLeaves = $leavesQuery->get()->groupBy('employee_id');

    //     $reportData = $groupedLeaves->map(function ($employeeLeaves) use ($startDate, $endDate, $request, $allLeaveTypes) {
    //         $employee = $employeeLeaves->first()->employee;

    //         $sortedLeaves = $employeeLeaves->sortBy('date');

    //         $dateWiseLeaves = [];
    //         $leaveDates = [];
    //         $weeklyDetails = [];
    //         $leaveTypeStats = [];
    //         $leaveStatuses = [];
    //         $totalBalance = 0;
    //         $totalPendingLeaves = 0;

    //         // Initialize leave type stats
    //         foreach ($allLeaveTypes as $type) {
    //             $leaveTypeStats[$type->id] = [
    //                 'title' => $type->title,
    //                 'color' => $type->color,
    //                 'allocated_days' => $type->days,
    //                 'used_days' => 0,
    //                 'remaining_days' => $type->days,
    //                 'processed_dates' => []
    //             ];
    //             $totalBalance += $type->days;
    //         }

    //         $start = Carbon::parse($startDate);
    //         $end = Carbon::parse($endDate);

    //         // Initialize date structure based on period
    //         if ($request->period === 'monthly') {
    //             for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
    //                 $dateWiseLeaves[$date->format('Y-m-d')] = null;
    //             }
    //         }


    //         // Track all processed dates to prevent duplicates
    //         $allProcessedDates = [];

    //         foreach ($sortedLeaves as $leave) {
    //             $leaveStatuses[$leave->id] = [
    //                 'leave_id' => $leave->id,
    //                 'status' => $leave->status,
    //                 'start_date' => $leave->start_date,
    //                 'end_date' => $leave->end_date,
    //                 'type' => $leave->HRMleaveType->title,
    //                 'applied_date' => $leave->date
    //             ];

    //             $leaveTypeId = $leave->HRMleaveType->id;
    //             $leaveStart = Carbon::parse($leave->start_date);
    //             $leaveEnd = Carbon::parse($leave->end_date);

    //             if ($request->period === 'monthly') {
    //                 for ($date = $leaveStart->copy(); $date->lte($leaveEnd); $date->addDay()) {
    //                     $dateStr = $date->format('Y-m-d');

    //                     // Only process if date is in range and not already processed
    //                     if ($date->between($start, $end) && !in_array($dateStr, $allProcessedDates)) {
    //                         $allProcessedDates[] = $dateStr;
    //                         $dateWiseLeaves[$dateStr] = $leaveTypeId;

    //                         // Update leave type stats if not already counted
    //                         if (!isset($leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr])) {
    //                             $leaveTypeStats[$leaveTypeId]['used_days']++;
    //                             $leaveTypeStats[$leaveTypeId]['remaining_days']--;
    //                             $leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr] = true;

    //                             if (strtolower($leave->status) == "pending") {
    //                                 $totalPendingLeaves++;
    //                             }
    //                         }
    //                     }
    //                 }
    //             }
    //         }

    //         // Calculate totals
    //         $totalUsedDays = count($allProcessedDates);
    //         $totalRemainingDays = $totalBalance - $totalUsedDays;

    //         // Prepare final output
    //         return [
    //             'employee_id' => $employee->id,
    //             'employee_name' => $employee->name,
    //             'department' => $employee->department->name ?? 'N/A',
    //             'position' => $employee->position->name ?? 'N/A',
    //             'station' => $employee->airport->iata_code ?? 'N/A',
    //             'totalPendingLeaves' => $totalPendingLeaves,
    //             'leaveStatus' => $leaveStatuses,
    //             'date_wise_leaves' => $dateWiseLeaves,
    //             'leave_dates' => array_unique($allProcessedDates),
    //             'weekly_details' => $weeklyDetails,
    //             'leave_type_stats' => $leaveTypeStats,
    //             'total_used_days' => $totalUsedDays,
    //             'total_remaining_days' => $totalRemainingDays
    //         ];
    //     });

    //     return [
    //         'report_data' => $reportData->values(),
    //         'leave_types' => $allLeaveTypes->pluck('title', 'id'),
    //         'meta' => [
    //             'start_date' => $startDate,
    //             'end_date' => $endDate,
    //             'period_type' => $request->period,
    //             'filters' => $request->only(['department', 'station'])
    //         ]
    //     ];
    // }

    private function RosterReportData($startDate, $endDate, $request)
    {
        $allLeaveTypes = LeaveType::whereNull("deleted_at")->get(['id', 'title', 'days', 'color']);

        // Get ALL employees with required relationships
        $employeesQuery = Employee::with([
            'department:id,name',
            'position:id,name',
            'airport:id,iata_code',
            'offDays',
            'rosterServices' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate])
                    ->where('is_active', 1)
                    ->where('deleted_at', null)
                    ->orderBy('time_in');
            },
            'leaves' => function ($q) use ($startDate, $endDate, $request) {
                $q->where(function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('start_date', [$startDate, $endDate])
                        ->orWhereBetween('end_date', [$startDate, $endDate])
                        ->orWhere(function ($q) use ($startDate, $endDate) {
                            $q->where('start_date', '<=', $startDate)
                                ->where('end_date', '>=', $endDate);
                        });
                })
                    ->whereHas('HRMleaveType')
                    ->with('HRMleaveType:id,title,color');
                if ($request->filled('status')) {
                    $status = Str::lower($request->status);

                    if ($status === "approved") {
                        $q->whereRaw('LOWER(status) = ?', ['approved']);
                    } else if ($status === "approved-pending") {
                        $q->whereRaw('LOWER(status) = ?', ['approved'])
                            ->orWhereRaw('LOWER(status) = ?', ['pending']);
                    }
                }
            }
        ]);

        // Apply filters
        if ($request->filled('department')) {
            $employeesQuery->whereIn('department_id', (array)$request->department);
        }

        if ($request->filled('station')) {
            $employeesQuery->whereHas('airport', function ($q) use ($request) {
                $q->whereIn('iata_code', (array)$request->station);
            });
        }

        $employees = $employeesQuery->get();

        $reportData = $employees->map(function ($employee) use ($startDate, $endDate, $request, $allLeaveTypes) {
            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);

            // dd($employee);
            $weeklyOffDays = $employee?->offDays?->off_days != null ? $employee?->offDays?->off_days : [];

            $weeklyOffDays = array_map('strtolower', $weeklyOffDays);
            $leaves = $employee->leaves ?? collect();
            $duties = $employee->rosterServices ?? collect();

            $dateWiseData = [];
            $leaveTypeStats = [];
            $totalPendingLeaves = 0;
            $totalApprovedLeaves = 0;
            $totalDaysOff = 0;
            $totalBalance = 0;
            $totalDutyHours = 0;

            // Initialize leave type stats
            foreach ($allLeaveTypes as $type) {
                $leaveTypeStats[$type->id] = [
                    'title' => $type->title,
                    'color' => $type->color,
                    'allocated_days' => $type->days,
                    'used_days' => 0,
                    'approved_days' => 0,
                    'pending_days' => 0,
                    'remaining_days' => $type->days,
                    'processed_dates' => []
                ];
                $totalBalance += $type->days;
            }

            // Initialize date structure
            for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                $dateStr = $date->format('Y-m-d');
                $dayOfWeek = strtolower($date->format('l'));

                $dateWiseData[$dateStr] = [
                    'leave_type' => null,
                    'leave_id' => null,
                    'leave_status' => null,
                    'is_day_off' => in_array($dayOfWeek, $weeklyOffDays),
                    'duties' => [],
                    'first_duty_start' => null,
                    'last_duty_end' => null,
                    'has_duty' => false
                ];
            }

            for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                $dateStr = $date->format('Y-m-d');
                $dayOfWeek = strtolower($date->format('l'));
                $isDayOff = in_array($dayOfWeek, $weeklyOffDays);

                if ($isDayOff) {
                    $totalDaysOff++;
                }

                $dateWiseData[$dateStr] = [
                    'leave_type' => null,
                    'leave_id' => null,
                    'leave_status' => null,
                    'is_day_off' => $isDayOff,
                    'duties' => [],
                    'first_duty_start' => null,
                    'last_duty_end' => null,
                    'has_duty' => false,
                    'daily_duty_hours' => 0
                ];
            }

            // Process duties
            foreach ($duties as $duty) {
                $dateStr = Carbon::parse($duty->date)->format('Y-m-d');

                if (isset($dateWiseData[$dateStr])) {
                    $startTime = Carbon::parse($duty->time_in);
                    $endTime = Carbon::parse($duty->time_out);
                    $hours = $endTime->diffInMinutes($startTime) / 60;

                    $dateWiseData[$dateStr]['duties'][] = [
                        'start_time' => $duty->time_in,
                        'end_time' => $duty->time_out,
                        'hours' => $hours
                    ];

                    if (
                        empty($dateWiseData[$dateStr]['first_duty_start']) ||
                        $duty->time_in < $dateWiseData[$dateStr]['first_duty_start']
                    ) {
                        $dateWiseData[$dateStr]['first_duty_start'] = $duty->time_in;
                    }

                    if (
                        empty($dateWiseData[$dateStr]['last_duty_end']) ||
                        $duty->time_out > $dateWiseData[$dateStr]['last_duty_end']
                    ) {
                        $dateWiseData[$dateStr]['last_duty_end'] = $duty->time_out;
                    }

                    $dateWiseData[$dateStr]['has_duty'] = true;
                    $dateWiseData[$dateStr]['daily_duty_hours'] += $hours;
                    $totalDutyHours += $hours;
                }
            }


            // Process leaves
            foreach ($leaves as $leave) {
                $leaveStart = Carbon::parse($leave->start_date);
                $leaveEnd = Carbon::parse($leave->end_date);
                $leaveTypeId = $leave->HRMleaveType->id;

                for ($date = $leaveStart->copy(); $date->lte($leaveEnd); $date->addDay()) {
                    $dateStr = $date->format('Y-m-d');

                    if ($date->between($start, $end) && isset($dateWiseData[$dateStr])) {
                        // Only mark as leave if not already marked
                        if ($dateWiseData[$dateStr]['leave_type'] === null) {
                            $dateWiseData[$dateStr]['leave_type'] = $leaveTypeId;
                            $dateWiseData[$dateStr]['leave_id'] = $leave->id;
                            $dateWiseData[$dateStr]['leave_status'] = $leave->status;

                            // Update leave type stats
                            if (!isset($leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr])) {
                                $leaveTypeStats[$leaveTypeId]['used_days']++;
                                $leaveTypeStats[$leaveTypeId]['remaining_days']--;
                                $leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr] = true;

                                if (strtolower($leave->status) == "pending") {
                                    $leaveTypeStats[$leaveTypeId]['pending_days']++;
                                    $totalPendingLeaves++;
                                } else if (strtolower($leave->status) == "approved") {
                                    $leaveTypeStats[$leaveTypeId]['approved_days']++;
                                    $totalApprovedLeaves++;
                                }
                            }
                        }
                    }
                }
            }

            // Calculate totals
            $totalUsedDays = array_reduce($leaveTypeStats, function ($carry, $item) {
                return $carry + $item['used_days'];
            }, 0);

            $totalRemainingDays = $totalBalance - $totalUsedDays;

            $dutyHours = floor($totalDutyHours);
            $dutyMinutes = round(($totalDutyHours - $dutyHours) * 60);
            $formattedDutyTime = ($dutyHours ? $dutyHours . ' h ' : '') . ($dutyMinutes ? $dutyMinutes . ' min' : '');

            return [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'department' => $employee->department->name ?? 'N/A',
                'position' => $employee->position->name ?? 'N/A',
                'station' => $employee->airport->iata_code ?? 'N/A',
                'total_days_off' => $totalDaysOff,
                'total_pending_leaves' => $totalPendingLeaves,
                'total_approved_leaves' => $totalApprovedLeaves,
                'date_wise_data' => $dateWiseData,
                'leave_type_stats' => $leaveTypeStats,
                'total_used_days' => $totalUsedDays,
                'total_remaining_days' => $totalRemainingDays,
                'total_duty_hours' => $totalDutyHours,
                'formatted_duty_time' => $formattedDutyTime
            ];
        });

        return [
            'report_data' => $reportData->values(),
            'leave_types' => $allLeaveTypes->pluck('title', 'id'),
            'meta' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'period_type' => $request->period,
                'filters' => $request->only(['department', 'station'])
            ]
        ];
    }

    private function generatePeriodData($startDate, $endDate, $period, $selectedYears = [], $selectedMonths = [])
    {
        $data = [];

        $startDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate)->endOfDay();



        if ($period === 'monthly') {
            for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
                $data[] = [
                    'day' => $date->day,
                    'date' => $date->toDateString(),
                    'day_name' => $date->format('D'),
                ];
            }
        }
        return $data;
    }
}
