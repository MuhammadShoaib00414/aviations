<?php

namespace App\Http\Controllers\HRM;

use App\Exports\MonthlyRosterDataExport;
use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use App\Models\Admin\Department;
use App\Models\HRM\Employee;
use App\Models\HRM\Leave;
use App\Models\HRM\LeaveType;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class RosterReportController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {
        // Save User Page Visit Activity

        $module = Module::where('name', 'Roster Report')->first();

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $departments = Department::where('deleted_at', null)->select('id', 'name')->orderBy('name', 'asc')->get();
        $handling = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->orderBy('iata_code', 'asc')->get();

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


    private function RosterReportData($startDate, $endDate, $request)
    {
        $allLeaveTypes = LeaveType::whereNull("deleted_at")->get(['id', 'title', 'days', 'color']);

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        // Get ALL employees with required relationships
        // $employeesQuery = Employee::whereIn('airport_id', $AuthEmployeeAirportIds)->with([
        //     'department:id,name',
        //     'position:id,name',
        //     'airport:id,iata_code',
        //     'offDays',
        //     'rosterServices' => function ($q) use ($startDate, $endDate, $AuthEmployeeAirlineIds, $AuthEmployeeAirportIds) {
        //         $q->from(function ($query) use ($startDate, $endDate, $AuthEmployeeAirlineIds, $AuthEmployeeAirportIds) {
        //             // RosterServiceEmployee records
        //             $query->select(
        //                 'roster_service_employee.id',
        //                 'roster_service_employee.time_in',
        //                 'roster_service_employee.time_out',
        //                 'roster_service_employee.employee_id', // This line was missing or incorrectly placed
        //                 'roster_service_employee.roster_id',
        //                 'roster_service_employee.date',
        //                 'roster_service_employee.is_active',
        //                 'roster_service_employee.is_break',
        //                 'roster_service_employee.airline_id',
        //                 'roster_service_employee.airport_id',
        //                 'roster_service_employee.deleted_at',
        //                 DB::raw('NULL as event_id'),
        //                 DB::raw('NULL as event_time_in'),
        //                 DB::raw('NULL as event_time_out')
        //             )
        //                 ->from('roster_service_employee')
        //                 ->whereBetween('date', [$startDate, $endDate])
        //                 ->where('is_active', 1)
        //                 ->where('is_break', 0)
        //                 ->whereIn('airline_id', $AuthEmployeeAirlineIds)
        //                 ->whereIn('airport_id', $AuthEmployeeAirportIds)
        //                 ->whereNull('deleted_at')
        //                 ->unionAll(
        //                     // RosterServiceEvent records
        //                     DB::table('roster_service_events')
        //                         ->select(
        //                             DB::raw('NULL as id'),
        //                             DB::raw('NULL as time_in'),
        //                             DB::raw('NULL as time_out'),
        //                             'roster_service_events.employee_id', // This line is correct
        //                             DB::raw('NULL as roster_id'),
        //                             DB::raw('NULL as date'),
        //                             DB::raw('NULL as is_active'),
        //                             DB::raw('NULL as is_break'),
        //                             DB::raw('NULL as airline_id'),
        //                             DB::raw('NULL as airport_id'),
        //                             DB::raw('NULL as deleted_at'),
        //                             'roster_service_events.id as event_id',
        //                             'roster_service_events.time_in as event_time_in',
        //                             'roster_service_events.time_out as event_time_out'
        //                         )
        //                         ->whereBetween('roster_service_events.time_in', [$startDate, $endDate])
        //                         ->whereIn('roster_service_events.employee_id', function ($subQuery) use ($AuthEmployeeAirlineIds, $AuthEmployeeAirportIds) {
        //                             $subQuery->select('employee_id')
        //                                 ->from('roster_service_employee')
        //                                 ->whereIn('airline_id', $AuthEmployeeAirlineIds)
        //                                 ->whereIn('airport_id', $AuthEmployeeAirportIds);
        //                         })
        //                 );
        //         }, 'merged_rosters')
        //             ->orderBy('time_in', 'asc');
        //     },
        //     'leaves' => function ($q) use ($startDate, $endDate, $request) {
        //         $q->where(function ($query) use ($startDate, $endDate) {
        //             $query->whereBetween('start_date', [$startDate, $endDate])
        //                 ->orWhereBetween('end_date', [$startDate, $endDate])
        //                 ->orWhere(function ($q) use ($startDate, $endDate) {
        //                     $q->where('start_date', '<=', $startDate)
        //                         ->where('end_date', '>=', $endDate);
        //                 });
        //         })
        //             ->whereHas('HRMleaveType')
        //             ->with('HRMleaveType:id,title,color');
        //         if ($request->filled('status')) {
        //             $status = Str::lower($request->status);

        //             if ($status === "approved") {
        //                 $q->whereRaw('LOWER(status) = ?', ['approved']);
        //             } else if ($status === "approved-pending") {
        //                 $q->whereRaw('LOWER(status) = ?', ['approved'])
        //                     ->orWhereRaw('LOWER(status) = ?', ['pending']);
        //             }
        //         }
        //     }
        // ]);

        $employeesQuery = Employee::whereIn('airport_id', $AuthEmployeeAirportIds)->with([
            'department:id,name',
            'position:id,name',
            'airport:id,iata_code',
            'offDays',
            'rosterServices' => function ($q) use ($startDate, $endDate, $AuthEmployeeAirlineIds, $AuthEmployeeAirportIds) {
                $q->from(function ($query) use ($startDate, $endDate, $AuthEmployeeAirlineIds, $AuthEmployeeAirportIds) {
                    // RosterServiceEmployee records
                    $query->select(
                        'roster_service_employee.id',
                        'roster_service_employee.time_in',
                        'roster_service_employee.time_out',
                        'roster_service_employee.employee_id',
                        'roster_service_employee.roster_id',
                        'roster_service_employee.date',
                        'roster_service_employee.is_active',
                        'roster_service_employee.is_break',
                        'roster_service_employee.airline_id',
                        'roster_service_employee.airport_id',
                        'roster_service_employee.deleted_at',
                        DB::raw('NULL as event_id'),
                        DB::raw('NULL as event_time_in'),
                        DB::raw('NULL as event_time_out')
                    )
                        ->from('roster_service_employee')
                        ->whereBetween('date', [$startDate, $endDate])
                        ->where('is_active', 1)
                        ->where('is_break', 0)
                        ->whereIn('airline_id', $AuthEmployeeAirlineIds)
                        ->whereIn('airport_id', $AuthEmployeeAirportIds)
                        ->whereNull('deleted_at')
                        ->unionAll(
                            // RosterServiceEvent records
                            DB::table('roster_service_events')
                                ->select(
                                    DB::raw('NULL as id'),
                                    DB::raw('NULL as time_in'),
                                    DB::raw('NULL as time_out'),
                                    'roster_service_events.employee_id', // This is the crucial column for the relation
                                    DB::raw('NULL as roster_id'),
                                    DB::raw('NULL as date'),
                                    DB::raw('NULL as is_active'),
                                    DB::raw('NULL as is_break'),
                                    DB::raw('NULL as airline_id'),
                                    DB::raw('NULL as airport_id'),
                                    DB::raw('NULL as deleted_at'),
                                    'roster_service_events.id as event_id',
                                    'roster_service_events.time_in as event_time_in',
                                    'roster_service_events.time_out as event_time_out'
                                )
                                ->whereBetween('roster_service_events.time_in', [$startDate, $endDate])
                                ->whereIn('roster_service_events.employee_id', function ($subQuery) use ($AuthEmployeeAirlineIds, $AuthEmployeeAirportIds) {
                                    $subQuery->select('employee_id')
                                        ->from('roster_service_employee')
                                        ->whereIn('airline_id', $AuthEmployeeAirlineIds)
                                        ->whereIn('airport_id', $AuthEmployeeAirportIds);
                                })
                        );
                }, 'merged_rosters')
                    ->orderBy('time_in', 'asc');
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
                    Log::info($employee->name);
                    Log::info($hours);
                    Log::info('Time In:' . $duty->time_in);
                    Log::info('Time Out:' . $duty->time_out);
                    Log::info('Duty:' . $duty);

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

    public function RosterReportExport(Request $request)
    {
        $filterOption = $request->filterOption;
        $fromDate = $request->fromDate;
        $toDate = $request->toDate;
        $months = $request->months ?? [];
        $years = $request->year;
        $period = $request->period;
        $SelectedMonth = $request->SelectedMonth;
        $SelectedYear = $request->SelectedYear;

        ini_set('memory_limit', '2048M');
        set_time_limit(600);

        $leaveTypes = LeaveType::where("deleted_at", null)->get(['id', 'title', 'color'])->keyBy('id');

        $exportData = $this->prepareExportData($request, $leaveTypes);

        try {
            while (ob_get_level() > 0) ob_end_clean();
            return Excel::download(
                new MonthlyRosterDataExport($exportData),
                'roster-report-' . now()->format('Y-m-d') . '.xlsx',
                \Maatwebsite\Excel\Excel::XLSX,
                [
                    'Cache-Control' => 'no-store, no-cache',
                    'Pragma' => 'no-cache'
                ]
            );
        } catch (\Exception $e) {
            // Log error
            \Log::error('Export Error: ' . $e->getMessage());

            return back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    protected function prepareExportData($request, $leaveTypes)
    {
        $monthRanges = $this->getMonthRanges($request);
        $exportData = [
            'leaveTypes' => $leaveTypes,
            'request' => $request->all(),
            'monthData' => []
        ];
        foreach ($monthRanges as $range) {
            $monthData = [
                'month' => $range['month'],
                'year' => $range['year'],
                'start' => $range['start']->format('Y-m-d'),
                'end' => $range['end']->format('Y-m-d'),
                'periodData' => [],
                'reportData' => []
            ];

            // Generate period data (days in month)
            $current = $range['start']->copy();
            while ($current <= $range['end']) {
                $monthData['periodData'][] = [
                    'day' => $current->day,
                    'date' => $current->format('Y-m-d'),
                    'day_name' => $current->format('D')
                ];
                $current->addDay();
            }

            // Get employee data for this month
            $monthData['reportData'] = $this->getEmployeeDataForMonth(
                $range['start'],
                $range['end'],
                $request,
                $leaveTypes
            );

            $exportData['monthData'][] = $monthData;
        }

        return $exportData;
    }

    /**
     * Generate month ranges based on request filters
     */
    protected function getMonthRanges(Request $request): array
    {
        $monthRanges = [];
        if ($request->filterOption === 'FromToDate') {
            // Handle date range filter
            $start = Carbon::parse($request->fromDate)->startOfMonth();
            $end = Carbon::parse($request->toDate)->endOfMonth();

            while ($start <= $end) {
                $monthRanges[] = [
                    'month' => $start->month,
                    'year' => $start->year,
                    'start' => $start->copy()->startOfMonth(),
                    'end' => $start->copy()->endOfMonth()
                ];
                $start->addMonth();
            }
        } else {
            // Handle year/month selection filter
            $years = explode(',', $request->year[0]);
            $months = explode(',', $request->months[0]);

            foreach ($years as $year) {
                foreach ($months as $month) {
                    $month = (int)$month;
                    if ($month >= 1 && $month <= 12) {
                        $monthRanges[] = [
                            'month' => $month,
                            'year' => (int)$year,
                            'start' => Carbon::create($year, $month, 1)->startOfMonth(),
                            'end' => Carbon::create($year, $month, 1)->endOfMonth()
                        ];
                    }
                }
            }

            // Sort chronologically
            usort($monthRanges, function ($a, $b) {
                return $a['start'] <=> $b['start'];
            });
        }

        // Adjust date ranges if FromToDate is active with month selection


        if ($request->filterOption === 'FromToDate') {
            $globalStart = Carbon::parse($request->fromDate);
            $globalEnd = Carbon::parse($request->toDate);

            $startMonth = $globalStart->month;
            $startYear = $globalStart->year;
            $endMonth = $globalEnd->month;
            $endYear = $globalEnd->year;

            $monthRanges = [];

            // First month: from selected start date to end of that month
            $firstMonthEnd = $globalStart->copy()->endOfMonth();
            $monthRanges[] = [
                'month' => $startMonth,
                'year' => $startYear,
                'start' => $globalStart->copy(),
                'end' => $firstMonthEnd->copy()->lt($globalEnd) ? $firstMonthEnd : $globalEnd->copy()
            ];

            // If start and end are in different months, add second month
            if ($startMonth != $endMonth || $startYear != $endYear) {
                $secondMonthStart = $firstMonthEnd->copy()->addDay()->startOfDay();
                $secondMonthEnd = $globalEnd->copy();

                $monthRanges[] = [
                    'month' => $endMonth,
                    'year' => $endYear,
                    'start' => $secondMonthStart,
                    'end' => $secondMonthEnd
                ];
            }
        }

        // Filter to only include the selected month



        return array_values($monthRanges);
    }

    protected function getEmployeeDataForMonth($startDate, $endDate, $request, $leaveTypes)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        $query = Employee::query()
            ->whereIn('airport_id', $AuthEmployeeAirportIds)
            ->with([
                'department:id,name',
                'position:id,name',
                'airport:id,iata_code',
                'offDays',
                'rosterServices' => fn($q) => $q
                    ->whereBetween('date', [$startDate, $endDate])
                    ->whereIn('airline_id', $AuthEmployeeAirlineIds)
                    ->whereIn('airport_id', $AuthEmployeeAirportIds)
                    ->where('is_active', 1)
                    ->whereNull('deleted_at')
                    ->orderBy('time_in'),
                'leaves' => fn($q) => $this->applyLeaveConditions($q, $startDate, $endDate, $request)
            ]);

        $this->applyFilters($query, $request);

        return $query->get()->map(function ($employee) use ($startDate, $endDate, $leaveTypes) {
            return $this->processEmployeeData($employee, $startDate, $endDate, $leaveTypes);
        });
    }



    protected function processEmployeeData($employee, $startDate, $endDate)
    {
        $weeklyOffDays = $employee->offDays?->off_days
            ? array_map('strtolower', $employee->offDays->off_days)
            : [];

        $result = [
            'employee_id' => $employee->id,
            'employee_name' => $employee->name,
            'department' => $employee->department->name ?? 'N/A',
            'position' => $employee->position->name ?? 'N/A',
            'station' => $employee->airport->iata_code ?? 'N/A',
            'date_wise_data' => [],
            'totals' => [
                'days_off' => 0,
                'pending_leaves' => 0,
                'approved_leaves' => 0,
                'duty_hours' => 0,
                'formatted_duty_time' => '',
            ]
        ];

        // Initialize date structure
        $current = $startDate->copy();
        while ($current <= $endDate) {
            $dateStr = $current->format('Y-m-d');
            $isDayOff = in_array(strtolower($current->format('l')), $weeklyOffDays);

            $result['date_wise_data'][$dateStr] = [
                'is_day_off' => $isDayOff,
                'has_duty' => false,
                'duties' => [],
                'leave' => null
            ];

            if ($isDayOff) $result['totals']['days_off']++;
            $current->addDay();
        }

        // Process duties
        $employee->rosterServices->each(function ($duty) use (&$result) {
            $dateStr = Carbon::parse($duty->date)->format('Y-m-d');
            if (!isset($result['date_wise_data'][$dateStr])) return;

            $hours = Carbon::parse($duty->time_out)->diffInMinutes($duty->time_in) / 60;
            $result['totals']['duty_hours'] += $hours;

            $result['date_wise_data'][$dateStr]['duties'] = [
                'start' => Carbon::parse($duty->time_in)->format('H:i'),
                'end' => Carbon::parse($duty->time_out)->format('H:i')
            ];
            $result['date_wise_data'][$dateStr]['has_duty'] = true;
        });

        // Process leaves
        $employee->leaves->each(function ($leave) use (&$result, $startDate, $endDate) {
            $current = Carbon::parse($leave->start_date)->copy();
            while ($current <= $leave->end_date) {
                $dateStr = $current->format('Y-m-d');
                if ($current->between($startDate, $endDate) && isset($result['date_wise_data'][$dateStr])) {
                    $result['date_wise_data'][$dateStr]['leave'] = [
                        'type' => $leave->HRMleaveType->id,
                        'status' => $leave->status
                    ];

                    if (strtolower($leave->status) === 'pending') {
                        $result['totals']['pending_leaves']++;
                    } else {
                        $result['totals']['approved_leaves']++;
                    }
                }
                $current->addDay();
            }
        });

        $dutyHours = floor($result['totals']['duty_hours']);
        $dutyMinutes = round(($result['totals']['duty_hours'] - $dutyHours) * 60);
        $formattedDutyTime = ($dutyHours ? $dutyHours . ' h ' : '') . ($dutyMinutes ? $dutyMinutes . ' min' : '');
        $result['totals']['formatted_duty_time'] = $formattedDutyTime;

        return $result;
    }

    protected function applyFilters($query, $request)
    {
        if ($request->filled('departments')) {
            $query->whereIn('department_id', (array)$request->departments);
        }

        if ($request->filled('airports')) {
            $query->whereHas('airport', fn($q) =>
            $q->whereIn('iata_code', (array)$request->airports));
        }
    }

    protected function applyLeaveConditions($query, $startDate, $endDate, $request)
    {
        $query->where(function ($q) use ($startDate, $endDate) {
            $q->whereBetween('start_date', [$startDate, $endDate])
                ->orWhereBetween('end_date', [$startDate, $endDate])
                ->orWhere(fn($q) => $q->where('start_date', '<=', $startDate)
                    ->where('end_date', '>=', $endDate));
        })
            ->whereHas('HRMleaveType')
            ->with('HRMleaveType:id,title,color');

        if ($request->filled('status')) {
            $status = strtolower($request->status);
            if ($status === "approved") {
                $query->where('status', 'approved');
            } elseif ($status === "approved-pending") {
                $query->whereIn('status', ['approved', 'pending']);
            }
        }
    }
}
