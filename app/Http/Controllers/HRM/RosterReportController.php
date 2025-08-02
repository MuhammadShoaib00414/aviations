<?php

namespace App\Http\Controllers\HRM;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use App\Models\Admin\Department;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RosterReportController extends Controller
{
    public function index()
    {
        $departments = Department::where('deleted_at', null)->select('id', 'name')->orderBy('name', 'asc')->get();
        $handling = Airport::select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->orderBy('iata_code', 'asc')->get();

        return view('pages.apps.hr-module.RosterReport.index', compact('departments', 'handling'));
    }

    private function LeaveReportData($startDate, $endDate, $request)
    {
        $allLeaveTypes = LeaveType::whereNull("deleted_at")->get(['id', 'title', 'days', 'color']);

        $leavesQuery = Leave::with([
            'employee:id,name,airport_id,department_id,designation_id',
            'employee.department:id,name',
            'employee.position:id,name',
            'employee.airport:id,iata_code',
            'HRMleaveType:id,title,days,color'
        ])
            ->whereHas('employee')
            ->whereHas('HRMleaveType');

        if ($request->filled('status')) {
            $status = Str::lower($request->status);

            if ($status === "approved") {
                $leavesQuery->whereRaw('LOWER(status) = ?', ['approved']);
            } else if ($status === "approved-pending") {
                $leavesQuery->where(function ($query) {
                    $query->whereRaw('LOWER(status) = ?', ['approved'])
                        ->orWhereRaw('LOWER(status) = ?', ['pending']);
                });
            }
        }

        if ($request->filled('department')) {
            $leavesQuery->whereHas('employee', function ($q) use ($request) {
                $q->whereIn('department_id', (array)$request->department);
            });
        }

        if ($request->filled('station')) {
            $leavesQuery->whereHas('employee.airport', function ($q) use ($request) {
                $q->whereIn('iata_code', (array)$request->station);
            });
        }

        $groupedLeaves = $leavesQuery->get()->groupBy('employee_id');

        $reportData = $groupedLeaves->map(function ($employeeLeaves) use ($startDate, $endDate, $request, $allLeaveTypes) {
            $employee = $employeeLeaves->first()->employee;

            $sortedLeaves = $employeeLeaves->sortBy('date');

            $dateWiseLeaves = [];
            $leaveDates = [];
            $weeklyDetails = [];
            $leaveTypeStats = [];
            $leaveStatuses = [];
            $totalBalance = 0;
            $totalPendingLeaves = 0;

            // Initialize leave type stats
            foreach ($allLeaveTypes as $type) {
                $leaveTypeStats[$type->id] = [
                    'title' => $type->title,
                    'color' => $type->color,
                    'allocated_days' => $type->days,
                    'used_days' => 0,
                    'remaining_days' => $type->days,
                    'processed_dates' => []
                ];
                $totalBalance += $type->days;
            }

            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);

            // Initialize date structure based on period
            if ($request->period === 'monthly') {
                for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                    $dateWiseLeaves[$date->format('Y-m-d')] = null;
                }
            } elseif ($request->period === 'weekly') {
                $dateWiseLeaves = [];

                if ($request->filterOption === 'FromToDate') {
                    $currentWeek = $start->copy()->startOfWeek();
                    while ($currentWeek->lte($end)) {
                        $weekEnd = $currentWeek->copy()->endOfWeek();
                        $weekKey = $currentWeek->format('Y-m-d') . '|' . $weekEnd->format('Y-m-d');
                        $dateWiseLeaves[$weekKey] = [];
                        $currentWeek->addWeek();
                    }
                } elseif ($request->filterOption === 'YearMonth' && !empty($request->year) && !empty($request->months)) {
                    foreach ($request->year as $year) {
                        foreach ($request->months as $month) {
                            $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
                            $monthEnd = $monthStart->copy()->endOfMonth();

                            $currentWeek = $monthStart->copy()->startOfWeek();
                            while ($currentWeek->lte($monthEnd)) {
                                $weekEnd = $currentWeek->copy()->endOfWeek();
                                $weekKey = $currentWeek->format('Y-m-d') . '|' . $weekEnd->format('Y-m-d');

                                if (!isset($dateWiseLeaves[$weekKey])) {
                                    $dateWiseLeaves[$weekKey] = [];
                                }
                                $currentWeek->addWeek();
                            }
                        }
                    }
                    uksort($dateWiseLeaves, function ($a, $b) {
                        $aStart = explode('|', $a)[0];
                        $bStart = explode('|', $b)[0];
                        return strcmp($aStart, $bStart);
                    });
                }
            } elseif ($request->period === 'yearly') {
                $dateWiseLeaves = [];

                if ($request->filterOption === 'FromToDate') {
                    $currentMonth = $start->copy()->startOfMonth();
                    while ($currentMonth->lte($end)) {
                        $monthEnd = $currentMonth->copy()->endOfMonth();
                        $monthKey = $currentMonth->format('n-Y');
                        $dateWiseLeaves[$monthKey] = null;
                        $currentMonth->addMonth();
                    }
                } elseif ($request->filterOption === 'YearMonth' && !empty($request->year) && !empty($request->months)) {
                    foreach ($request->year as $year) {
                        foreach ($request->months as $month) {
                            $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
                            $monthEnd = $monthStart->copy()->endOfMonth();
                            $monthKey = $monthStart->format('n-Y');
                            $dateWiseLeaves[$monthKey] = null;
                        }
                    }
                    uksort($dateWiseLeaves, function ($a, $b) {
                        list($aMonth, $aYear) = explode('-', $a);
                        list($bMonth, $bYear) = explode('-', $b);
                        return $aYear == $bYear ? $aMonth <=> $bMonth : $aYear <=> $bYear;
                    });
                }
            }

            // Track all processed dates to prevent duplicates
            $allProcessedDates = [];

            foreach ($sortedLeaves as $leave) {
                $leaveStatuses[$leave->id] = [
                    'leave_id' => $leave->id,
                    'status' => $leave->status,
                    'start_date' => $leave->start_date,
                    'end_date' => $leave->end_date,
                    'type' => $leave->HRMleaveType->title,
                    'applied_date' => $leave->date
                ];

                $leaveTypeId = $leave->HRMleaveType->id;
                $leaveStart = Carbon::parse($leave->start_date);
                $leaveEnd = Carbon::parse($leave->end_date);

                if ($request->period === 'monthly') {
                    for ($date = $leaveStart->copy(); $date->lte($leaveEnd); $date->addDay()) {
                        $dateStr = $date->format('Y-m-d');

                        // Only process if date is in range and not already processed
                        if ($date->between($start, $end) && !in_array($dateStr, $allProcessedDates)) {
                            $allProcessedDates[] = $dateStr;
                            $dateWiseLeaves[$dateStr] = $leaveTypeId;

                            // Update leave type stats if not already counted
                            if (!isset($leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr])) {
                                $leaveTypeStats[$leaveTypeId]['used_days']++;
                                $leaveTypeStats[$leaveTypeId]['remaining_days']--;
                                $leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr] = true;

                                if (strtolower($leave->status) == "pending") {
                                    $totalPendingLeaves++;
                                }
                            }
                        }
                    }
                } else if ($request->period === 'weekly') {
                    foreach ($dateWiseLeaves as $weekKey => &$weekData) {
                        list($weekStart, $weekEnd) = explode('|', $weekKey);
                        $weekStart = Carbon::parse($weekStart);
                        $weekEnd = Carbon::parse($weekEnd);

                        if ($leaveStart->lte($weekEnd) && $leaveEnd->gte($weekStart)) {
                            $overlapStart = max($leaveStart, $weekStart);
                            $overlapEnd = min($leaveEnd, $weekEnd);

                            $leaveDatesInWeek = [];
                            $currentDay = $overlapStart->copy();

                            while ($currentDay->lte($overlapEnd)) {
                                $dateStr = $currentDay->format('Y-m-d');

                                if ($currentDay->between($start, $end) && !in_array($dateStr, $allProcessedDates)) {
                                    $leaveDatesInWeek[] = $dateStr;
                                    $allProcessedDates[] = $dateStr;

                                    if (!in_array($leaveTypeId, $weekData)) {
                                        $weekData[] = $leaveTypeId;
                                    }

                                    // Update leave type stats
                                    if (!isset($leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr])) {
                                        $leaveTypeStats[$leaveTypeId]['used_days']++;
                                        $leaveTypeStats[$leaveTypeId]['remaining_days']--;
                                        $leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr] = true;

                                        if (strtolower($leave->status) == "pending") {
                                            $totalPendingLeaves++;
                                        }
                                    }
                                }
                                $currentDay->addDay();
                            }

                            // Store weekly details for each leave type
                            if (!empty($leaveDatesInWeek)) {
                                if (!isset($weeklyDetails[$weekKey][$leaveTypeId])) {
                                    $weeklyDetails[$weekKey][$leaveTypeId] = [
                                        'days_count' => 0,
                                        'dates' => []
                                    ];
                                }

                                $weeklyDetails[$weekKey][$leaveTypeId]['days_count'] += count($leaveDatesInWeek);
                                $weeklyDetails[$weekKey][$leaveTypeId]['dates'] = array_merge(
                                    $weeklyDetails[$weekKey][$leaveTypeId]['dates'],
                                    $leaveDatesInWeek
                                );
                            }
                        }
                    }
                } elseif ($request->period === 'yearly') {
                    foreach ($dateWiseLeaves as $monthKey => &$monthData) {
                        list($monthNumber, $year) = explode('-', $monthKey);
                        $monthStartDate = Carbon::create($year, $monthNumber, 1)->startOfMonth();
                        $monthEndDate = $monthStartDate->copy()->endOfMonth();

                        if ($leaveStart->lte($monthEndDate) && $leaveEnd->gte($monthStartDate)) {
                            $overlapStart = max($leaveStart, $monthStartDate);
                            $overlapEnd = min($leaveEnd, $monthEndDate);

                            $currentDay = $overlapStart->copy();
                            while ($currentDay->lte($overlapEnd)) {
                                $dateStr = $currentDay->format('Y-m-d');

                                // Only process if date is in range and not already processed
                                if ($currentDay->between($start, $end) && !in_array($dateStr, $allProcessedDates)) {
                                    $allProcessedDates[] = $dateStr;

                                    if ($monthData === null) {
                                        $monthData = [
                                            'total_days' => 0,
                                            'leave_types' => [],
                                            'unique_dates' => []
                                        ];
                                    }

                                    $monthData['total_days']++;
                                    $monthData['unique_dates'][] = $dateStr;

                                    if (!isset($monthData['leave_types'][$leaveTypeId])) {
                                        $monthData['leave_types'][$leaveTypeId] = [
                                            'days' => 0,
                                            'dates' => []
                                        ];
                                    }

                                    $monthData['leave_types'][$leaveTypeId]['days']++;
                                    $monthData['leave_types'][$leaveTypeId]['dates'][] = $dateStr;

                                    // Update leave type stats if not already counted
                                    if (!isset($leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr])) {
                                        $leaveTypeStats[$leaveTypeId]['used_days']++;
                                        $leaveTypeStats[$leaveTypeId]['remaining_days']--;
                                        $leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr] = true;

                                        if (strtolower($leave->status) == "pending") {
                                            $totalPendingLeaves++;
                                        }
                                    }
                                }
                                $currentDay->addDay();
                            }
                        }
                    }
                }
            }

            // Calculate totals
            $totalUsedDays = count($allProcessedDates);
            $totalRemainingDays = $totalBalance - $totalUsedDays;

            // Prepare final output
            return [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'department' => $employee->department->name ?? 'N/A',
                'position' => $employee->position->name ?? 'N/A',
                'station' => $employee->airport->iata_code ?? 'N/A',
                'totalPendingLeaves' => $totalPendingLeaves,
                'leaveStatus' => $leaveStatuses,
                'date_wise_leaves' => $dateWiseLeaves,
                'leave_dates' => array_unique($allProcessedDates),
                'weekly_details' => $weeklyDetails,
                'leave_type_stats' => $leaveTypeStats,
                'total_used_days' => $totalUsedDays,
                'total_remaining_days' => $totalRemainingDays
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
        } elseif ($period === 'weekly') {
            $current = $startDate->copy()->startOfWeek(Carbon::MONDAY);
            $loopUntil = $endDate->copy()->endOfWeek(Carbon::SUNDAY);
            $useFilter = !empty($selectedYears) && !empty($selectedMonths);

            while ($current <= $loopUntil) {
                $weekStart = $current->copy();
                $weekEnd = $current->copy()->endOfWeek(Carbon::SUNDAY);

                if ($weekEnd >= $startDate && $weekStart <= $endDate) {
                    $labelMonth = $this->determineWeekMonth($weekStart, $weekEnd, $startDate, $endDate, $useFilter, $selectedYears, $selectedMonths);

                    if ($labelMonth) {
                        if (!isset($data[$labelMonth])) {
                            $data[$labelMonth] = [];
                        }

                        $daysInRange = $this->getDaysInRange($weekStart, $weekEnd, $startDate, $endDate);
                        if (count($daysInRange) > 0) {
                            $data[$labelMonth][] = [
                                'week' => $weekStart->isoWeek(),
                                'week_start' => $weekStart->format('Y-m-d'),
                                'week_end' => $weekEnd->format('Y-m-d'),
                                'days_in_range' => $daysInRange
                            ];
                        }
                    }
                }
                $current->addWeek();
            }

            // Add empty months if filter is used
            if ($useFilter) {
                $this->addEmptyMonths($data, $selectedYears, $selectedMonths);
            }
        } elseif ($period === 'yearly') {

            $useFilter = !empty($selectedYears) && !empty($selectedMonths);

            if ($useFilter) {
                // YearMonth filter case - use only selected years and months
                foreach ($selectedYears as $year) {
                    foreach ($selectedMonths as $month) {
                        $monthDate = Carbon::create($year, $month, 1);
                        $monthKey = $monthDate->format('M Y'); // "Jan 2025" format
                        $monthEnd = $monthDate->copy()->endOfMonth();

                        // Adjust start/end if they fall within our global range
                        $monthStart = $monthDate->greaterThan($startDate) ? $monthDate : $startDate;
                        $monthEnd = $monthEnd->lessThan($endDate) ? $monthEnd : $endDate;

                        if ($monthStart <= $monthEnd) {
                            $data[$monthKey] = [
                                'label' => $monthKey,
                                'start_date' => $monthStart->format('Y-m-d'),
                                'end_date' => $monthEnd->format('Y-m-d'),
                                'year' => $year,
                                'month' => $month
                            ];
                        }
                    }
                }
            } else {
                // FromToDate filter case - include all months in range
                $current = $startDate->copy()->startOfMonth();
                while ($current <= $endDate) {
                    $monthKey = $current->format('M Y'); // "Jan 2025" format
                    $monthEnd = $current->copy()->endOfMonth();

                    // Adjust start/end if they fall within our global range
                    $monthStart = $current->greaterThan($startDate) ? $current : $startDate;
                    $monthEnd = $monthEnd->lessThan($endDate) ? $monthEnd : $endDate;

                    if ($monthStart <= $monthEnd) {
                        $data[$monthKey] = [
                            'label' => $monthKey,
                            'start_date' => $monthStart->format('Y-m-d'),
                            'end_date' => $monthEnd->format('Y-m-d'),
                            'year' => $current->year,
                            'month' => $current->month
                        ];
                    }
                    $current->addMonth();
                }
            }

            // Sort the data chronologically
            uasort($data, function ($a, $b) {
                $dateA = Carbon::create($a['year'], $a['month'], 1);
                $dateB = Carbon::create($b['year'], $b['month'], 1);
                return $dateA <=> $dateB;
            });
        }

        return $data;
    }

    private function determineWeekMonth($weekStart, $weekEnd, $startDate, $endDate, $useFilter, $selectedYears, $selectedMonths)
    {
        // Find the first day of this week that falls in selected range
        $day = $weekStart->copy();
        while ($day <= $weekEnd) {
            if ($day >= $startDate && $day <= $endDate) {
                if (
                    !$useFilter ||
                    (in_array($day->format('Y'), $selectedYears) &&
                        in_array($day->format('m'), $selectedMonths))
                ) {
                    return $day->format('F Y');
                }
            }
            $day->addDay();
        }
        return null;
    }

    private function getDaysInRange($weekStart, $weekEnd, $startDate, $endDate)
    {
        $days = [];
        $day = $weekStart->copy();
        while ($day <= $weekEnd) {
            if ($day >= $startDate && $day <= $endDate) {
                $days[] = $day->format('Y-m-d');
            }
            $day->addDay();
        }
        return $days;
    }

    private function addEmptyMonths(&$data, $selectedYears, $selectedMonths)
    {
        foreach ($selectedYears as $year) {
            foreach ($selectedMonths as $month) {
                $label = Carbon::createFromDate($year, $month, 1)->format('F Y');
                if (!isset($data[$label])) {
                    $data[$label] = [];
                }
            }
        }
    }
}
