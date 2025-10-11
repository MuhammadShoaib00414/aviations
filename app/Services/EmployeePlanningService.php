<?php

namespace App\Services;

use App\Models\Admin\Airline;
use App\Models\AirportTerminal;
use App\Models\EmployeeAvailability;
use App\Models\HRM\Leave;
use App\Models\HRM\StaffSequence;
use App\Models\StaffPlanningEvent;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmployeePlanningService
{


    public function GetSequences($employee_id, $date, $airport_id)
    {
        $sequences = StaffSequence::where('employee_id', $employee_id)
            ->where('airport_id', $airport_id)
            ->whereDate('date', $date)
            ->with('slaService', 'flight')
            ->where('is_active', 1)
            ->orderBy('sla_time_in')
            ->get();
        if ($sequences && $sequences->isNotEmpty()) {

            $events = StaffPlanningEvent::select(
                'staff_planning_events.id as event_id',
                'staff_planning_events.row',
                'staff_planning_events.airport_id',
                'staff_planning_events.date',
                'staff_planning_events.abbr',
                'staff_planning_events.type',
                'staff_planning_events.sla_time_in',
                'staff_planning_events.sla_time_out',
                DB::raw('(
                    SELECT employee_id 
                    FROM staff_sequences 
                    WHERE staff_sequences.row = staff_planning_events.row
                      AND staff_sequences.airport_id = staff_planning_events.airport_id
                      AND DATE(staff_sequences.date) = DATE(staff_planning_events.date)
                      AND staff_sequences.employee_id IS NOT NULL
                    LIMIT 1
                ) as employee_id')
            )
                ->where('staff_planning_events.airport_id', $airport_id);

            if ($sequences && $sequences->first() && !empty($sequences->first()->row)) {
                $events = $events->where('staff_planning_events.row', $sequences->first()->row);
            }
            $events = $events->whereBetween('staff_planning_events.date', [$date, $date])
                ->orderBy('staff_planning_events.sla_time_in')
                ->get();


            $sequences = $sequences->concat($events)->sortBy('sla_time_in')->values();
        }
        return $sequences;
    }

    private function generateRegularOffDays($monthYear, $employee_id)
    {
        $startDate = Carbon::createFromFormat('Y-m', $monthYear)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $monthYear)->endOfMonth();

        $regularOffDays = [];

        $currentDay = $startDate->copy();

        while ($currentDay <= $endDate) {
            $formattedDate = $currentDay->format('Y-m-d');

            $isDayOff = EmployeeAvailability::where('employee_id', $employee_id)->where('status', 'off')->whereDate('date', $formattedDate)->first();
            
            // Only add as off day if it's not a roster date
            if ($isDayOff) {
                $regularOffDays[] = [
                    'employee_id' => $employee_id,
                    'date' => $formattedDate,
                    'is_off' => 1,
                    'is_holiday' => $isDayOff->is_holiday,
                    'off_reason' => $isDayOff->off_reason,
                    'is_leave' => 0,
                    'is_not_available' => 0,
                    'is_partially_available' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
            $currentDay->addDay();
        }

        return $regularOffDays;
    }

    private function getAvailabilityAndLeave($employee_id, $month)
    {
        $result = [];

        $monthNo = $month->month;
        $yearNo = $month->year;

        // Get all dates in the month
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $monthNo, $yearNo);

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = sprintf('%04d-%02d-%02d', $yearNo, $monthNo, $day);
            $dayOfWeek = date('l', strtotime($date));

            $availability = [
                'date' => $date,
                'is_off' => 0,
                'is_leave' => 0,
                'leave_type' => null,
                'is_not_available' => 0,
                'is_partially_available' => 0,
                'partially_not_available' => null
            ];

            // Check for leaves
            $leave = Leave::where('employee_id', $employee_id)
                ->where('status', 'Approved')
                ->whereDate('start_date', '<=', $date)
                ->whereDate('end_date', '>=', $date)
                ->with(['HRMleaveType'])
                ->first();
            if ($leave) {
                $availability['is_leave'] = 1;
                $availability['leave_type'] = $leave?->HRMleaveType?->title ? ucwords($leave?->HRMleaveType?->title) : 'On Leave';
                $result[] = $availability;
                continue;
            }

            // Check for not available (time_index = 2)
            $notAvailable = DB::table('hrm_employee_not_availability')
                ->where('employee_id', $employee_id)
                ->where('time_index', 2)
                ->whereDate('from_date_time', '<=', $date)
                ->whereDate('to_date_time', '>=', $date)
                ->first();

            if ($notAvailable) {
                $availability['is_not_available'] = 1;
                $result[] = $availability;
                continue;
            }

            // Check for partial availability (time_index = 0)
            $partialAvailable = DB::table('hrm_employee_not_availability')
                ->where('employee_id', $employee_id)
                ->where('time_index', 0)
                ->where('days', $dayOfWeek)
                ->first();

            if ($partialAvailable) {
                $availability['is_partially_available'] = 1;
                $availability['partially_not_available'] = json_encode([
                    'from' => Carbon::parse($partialAvailable->from)->format('H:i'),
                    'to' => Carbon::parse($partialAvailable->to)->format('H:i'),
                ]);
                $result[] = $availability;
                continue;
            }

            $result[] = $availability;
        }

        return $result;
    }

    public function GetCalendarData($employee_id)
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth   = Carbon::now()->endOfMonth();

        $currentMonthYear = Carbon::now()->format('Y-m');
        $nextMonth = Carbon::now()->addMonth();
        $nextMonthYear = Carbon::now()->addMonth()->format('Y-m');

        $employeeOffDays = DB::table('employee_off_days')
            ->where('employee_id', $employee_id)
            ->value('off_days');

        $offDays = json_decode($employeeOffDays ?? '[]', true);

        $rosterDates = StaffSequence::where('employee_id', $employee_id)
            ->whereBetween('date', [
                Carbon::now()->startOfMonth()->format('Y-m-d'),
                Carbon::now()->addMonth()->endOfMonth()->format('Y-m-d')
            ])
            ->pluck('date')
            ->map(function ($date) {
                return Carbon::parse($date)->format('Y-m-d');
            })
            ->toArray();

        $currentMonthRegularOffDays = $this->generateRegularOffDays($currentMonthYear, $employee_id);
        $nextMonthRegularOffDays = $this->generateRegularOffDays($nextMonthYear, $employee_id);
        $employeeAvailability = $this->getAvailabilityAndLeave($employee_id, $startOfMonth);




        $employee_service_transactions = array_merge(
            $employeeAvailability,
            $currentMonthRegularOffDays
        );


        $employeeAvailabilityNext = $this->getAvailabilityAndLeave($employee_id, $nextMonth);



        $employee_service_transactions_next = array_merge(
            $employeeAvailabilityNext,
            $nextMonthRegularOffDays
        );




        // $firstLastPerDay = StaffSequence::where('employee_id', $employee_id)
        //     ->whereBetween('date', [$startOfMonth, $endOfMonth])
        //     ->where('is_active', 1)
        //     ->where('is_break', 0)
        //     ->where('is_travel', 0)
        //     ->selectRaw('
        //         DATE(sla_time_in) as day,
        //         TIME_FORMAT(MIN(sla_time_in), "%H:%i") as first_sla_time_in,
        //         TIME_FORMAT(MAX(sla_time_out), "%H:%i") as last_sla_time_out,
        //         SEC_TO_TIME(SUM(TIMESTAMPDIFF(SECOND, sla_time_in, sla_time_out))) as total_duty_time,
        //         SUM(TIMESTAMPDIFF(MINUTE, sla_time_in, sla_time_out)) as total_minutes
        //     ')
        //     ->groupBy(DB::raw('DATE(sla_time_in)'))
        //     ->get()
        //     ->map(function ($item) {
        //         // Format duty hours
        //         $totalMinutes = $item->total_minutes;
        //         $hours = floor($totalMinutes / 60);
        //         $minutes = $totalMinutes % 60;

        //         $item->duty_hours = ($hours ? $hours . 'h ' : '') . ($minutes ? $minutes . 'min' : '');
        //         return $item;
        //     });


        $FirstMonthStaffSequences = StaffSequence::where('employee_id', $employee_id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->where('is_active', 1)
            ->where('is_break', 0)
            ->get();

        $FirstMonthEventsQuery = StaffPlanningEvent::select(
            'staff_planning_events.id as event_id',
            'staff_planning_events.row',
            'staff_planning_events.airport_id',
            'staff_planning_events.date',
            'staff_planning_events.sla_time_in',
            'staff_planning_events.sla_time_out',
            DB::raw('(
        SELECT employee_id 
        FROM staff_sequences 
        WHERE staff_sequences.row = staff_planning_events.row
          AND staff_sequences.airport_id = staff_planning_events.airport_id
          AND DATE(staff_sequences.date) = DATE(staff_planning_events.date)
          AND staff_sequences.employee_id IS NOT NULL
        LIMIT 1
    ) as employee_id')
        )
            ->whereBetween('staff_planning_events.date', [$startOfMonth, $endOfMonth]);

        if ($FirstMonthStaffSequences->isNotEmpty() && $FirstMonthStaffSequences->first()->airport_id) {
            $FirstMonthEventsQuery->where('staff_planning_events.airport_id', $FirstMonthStaffSequences->first()->airport_id);
        }

        $FirstMonthEvents = $FirstMonthEventsQuery->orderBy('staff_planning_events.sla_time_in')->get();

        $FirstMonthMergedData = $FirstMonthStaffSequences->concat($FirstMonthEvents)->where('employee_id', $employee_id);

        $FirstMonthGroupedData = $FirstMonthMergedData->groupBy(function ($item) {
            return $item->sla_time_in ? date('Y-m-d', strtotime($item->sla_time_in)) : ($item->date ? date('Y-m-d', strtotime($item->date)) : null);
        });

        $FirstLastPerDay = $FirstMonthGroupedData->map(function ($dayItems, $day) {
            $validItems = $dayItems->filter(function ($item) {
                return !empty($item->sla_time_in) && !empty($item->sla_time_out);
            });

            if ($validItems->isEmpty()) {
                return null;
            }

            $firstTimeIn = $validItems->min('sla_time_in');
            $lastTimeOut = $validItems->max('sla_time_out');

            $totalSeconds = $validItems->sum(function ($item) {
                return strtotime($item->sla_time_out) - strtotime($item->sla_time_in);
            });

            $totalMinutes = floor($totalSeconds / 60);
            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;

            return [
                'day' => $day,
                'first_sla_time_in' => date('H:i', strtotime($firstTimeIn)),
                'last_sla_time_out' => date('H:i', strtotime($lastTimeOut)),
                'total_duty_time' => gmdate('H:i:s', $totalSeconds),
                'total_minutes' => $totalMinutes,
                'duty_hours' => ($hours ? $hours . 'h ' : '') . ($minutes ? $minutes . 'min' : '')
            ];
        })->filter()->values();



        $currentDate = Carbon::now();
        $startOfNextMonth = $currentDate->copy()->addMonthNoOverflow()->startOfMonth();
        $endOfNextMonth = $currentDate->copy()->addMonthNoOverflow()->endOfMonth();


        $SecondMonthStaffSequences = StaffSequence::where('employee_id', $employee_id)
            ->whereBetween('date', [$startOfNextMonth, $endOfNextMonth])
            ->where('is_active', 1)
            ->where('is_break', 0)
            ->get();

        $SecondMonthEventsQuery = StaffPlanningEvent::select(
            'staff_planning_events.id as event_id',
            'staff_planning_events.row',
            'staff_planning_events.airport_id',
            'staff_planning_events.date',
            'staff_planning_events.sla_time_in',
            'staff_planning_events.sla_time_out',
            DB::raw('(
        SELECT employee_id 
        FROM staff_sequences 
        WHERE staff_sequences.row = staff_planning_events.row
          AND staff_sequences.airport_id = staff_planning_events.airport_id
          AND DATE(staff_sequences.date) = DATE(staff_planning_events.date)
          AND staff_sequences.employee_id IS NOT NULL
        LIMIT 1
    ) as employee_id')
        )
            ->whereBetween('staff_planning_events.date', [$startOfNextMonth, $endOfNextMonth]);

        if ($SecondMonthStaffSequences->isNotEmpty() && $SecondMonthStaffSequences->first()->airport_id) {
            $SecondMonthEventsQuery->where('staff_planning_events.airport_id', $SecondMonthStaffSequences->first()->airport_id);
        }

        $SecondMonthEvents = $SecondMonthEventsQuery->orderBy('staff_planning_events.sla_time_in')->get();

        $SecondMonthMergedData = $SecondMonthStaffSequences->concat($SecondMonthEvents)->where('employee_id', $employee_id);

        $SecondMonthGroupedData = $SecondMonthMergedData->groupBy(function ($item) {
            return $item->sla_time_in ? date('Y-m-d', strtotime($item->sla_time_in)) : ($item->date ? date('Y-m-d', strtotime($item->date)) : null);
        });

        $firstLastPerDayNextMont = $SecondMonthGroupedData->map(function ($dayItems, $day) {
            $validItems = $dayItems->filter(function ($item) {
                return !empty($item->sla_time_in) && !empty($item->sla_time_out);
            });

            if ($validItems->isEmpty()) {
                return null;
            }

            $firstTimeIn = $validItems->min('sla_time_in');
            $lastTimeOut = $validItems->max('sla_time_out');

            $totalSeconds = $validItems->sum(function ($item) {
                return strtotime($item->sla_time_out) - strtotime($item->sla_time_in);
            });

            $totalMinutes = floor($totalSeconds / 60);
            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;

            return [
                'day' => $day,
                'first_sla_time_in' => date('H:i', strtotime($firstTimeIn)),
                'last_sla_time_out' => date('H:i', strtotime($lastTimeOut)),
                'total_duty_time' => gmdate('H:i:s', $totalSeconds),
                'total_minutes' => $totalMinutes,
                'duty_hours' => ($hours ? $hours . 'h ' : '') . ($minutes ? $minutes . 'min' : '')
            ];
        })->filter()->values();



        // $firstLastPerDayNextMont = StaffSequence::where('employee_id', $employee_id)
        //     ->whereBetween('date', [$startOfNextMonth, $endOfNextMonth])
        //     ->where('is_active', 1)
        //     ->where('is_break', 0)
        //     ->where('is_travel', 0)
        //     ->selectRaw('
        //          DATE(sla_time_in) as day,
        //          TIME_FORMAT(MIN(sla_time_in), "%H:%i") as first_sla_sla_time_in,
        //          TIME_FORMAT(MAX(sla_time_out), "%H:%i") as last_sla_sla_time_out,
        //          SEC_TO_TIME(SUM(TIMESTAMPDIFF(SECOND, sla_time_in, sla_time_out))) as total_duty_time,
        //         SUM(TIMESTAMPDIFF(MINUTE, sla_time_in, sla_time_out)) as total_minutes
        //        ')
        //     ->groupBy(DB::raw('DATE(sla_time_in)'))
        //     ->get()
        //     ->map(function ($item) {
        //         // Format duty hours
        //         $totalMinutes = $item->total_minutes;
        //         $hours = floor($totalMinutes / 60);
        //         $minutes = $totalMinutes % 60;

        //         $item->duty_hours = ($hours ? $hours . 'h ' : '') . ($minutes ? $minutes . 'min' : '');
        //         return $item;
        //     });


        $data = ['emmployee_service_trisections' => $employee_service_transactions, 'emmployee_service_trisections_next' => $employee_service_transactions_next, 'serviceMinutes' => $FirstLastPerDay, 'serviceMinutesNextMounth' => $firstLastPerDayNextMont];
        return $data;
    }

    public function findNextSla($collection, $current)
    {
        return $collection
            ->where('row', $current->row)
            ->where('date', $current->date)
            ->where('id', '!=', $current->id)
            ->filter(fn($s) => Carbon::parse($s->sla_time_in)->gte(Carbon::parse($current->sla_time_in)))
            ->sortBy('sla_time_in')
            ->first();
    }

    function findPreviousSLATerminal($collection, $current)
    {
        $data =
            $collection->where('row', $current->row)
            ->where('date', $current->date)
            ->where('id', '!=', $current->id)
            ->filter(fn($s) => Carbon::parse($s->sla_time_out)->lte(Carbon::parse($current->sla_time_out)))
            ->sortByDesc('sla_time_out')
            ->first();

        $airline = Airline::with(['airlineHandlingAirports.airlineAirportTerminals'])->where('id', $data?->airline_id)->first();

        $airlineHandlingAirport = $airline->airlineHandlingAirports->where('airport_id', $data->airport_id)->first();
        $assignedTerminals = $airlineHandlingAirport->airlineAirportTerminals;
        $firstTerminal = $assignedTerminals->last();
        $terminal_id = $firstTerminal->airport_terminal_id;
        $terminal = AirportTerminal::find($terminal_id);
        $terminal_name = $terminal ? $terminal->terminal_name : null;

        return $terminal_name;
    }
}
