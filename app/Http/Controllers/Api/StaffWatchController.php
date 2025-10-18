<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Order;
use Carbon\CarbonPeriod;
use App\Models\Admin\Sla;
use App\Models\HRM\Leave;
use App\Models\HRM\Shift;
use App\Models\HRM\Roster;
use App\Models\HRM\Service;
use App\Models\Admin\Flight;
use App\Models\HRM\Employee;
use App\Models\StaffAirport;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\RosterSetting;
use Illuminate\Support\Carbon;
use App\Models\TerminalDistance;
use App\Models\HRM\StaffSequence;
use App\Services\FirebaseService;
use App\Models\RosterServiceEvent;
use App\Models\StaffPlanningEvent;
use App\Services\FilghtSlaService;
use App\Traits\FlightCalculations;
use Illuminate\Support\Facades\DB;


use App\Models\HRM\StaffAirlineSla;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Services\SlaDurationService;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\FlightSequences;
use Illuminate\Support\Facades\Crypt;
use App\Services\DayOffPlannerService;
use App\Models\HRM\RosterServiceClient;
use App\Models\HRM\StaffSequencesDraff;
use App\Services\EmployeePlanningService;
use App\Services\EmployeePermissionService;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use App\Services\EmployeeAvailabilityService;
use App\Models\Admin\ClientAirportAirlineMapping;
use App\Models\EmployeeAvailability;
use App\Services\EmployeeShiftRosterService;


class StaffWatchController extends Controller
{
    const STRATEGY_SHORTEST = 'shortest';
    const STRATEGY_MOST_ISOLATED = 'most_isolated';
    const STRATEGY_DEFAULT = self::STRATEGY_MOST_ISOLATED;
    use FlightCalculations;
    protected $firebaseService;
    protected $rosterSetting = null;
    protected $newlyCreatedRows = [];

    private FilghtSlaService $filghtSlaService;
    private EmployeeAvailabilityService $employeeAvailabilityService;
    private EmployeePermissionService $employeePermissionService;
    private EmployeePlanningService $employeePlanningService;
    private DayOffPlannerService $dayOffPlanner;
    private EmployeeShiftRosterService $employeeShiftRosterService;


    public function __construct(FirebaseService $firebaseService)
    {
        $this->filghtSlaService =  new FilghtSlaService();
        $this->employeeAvailabilityService =  new EmployeeAvailabilityService();
        $this->firebaseService = $firebaseService;
        $this->rosterSetting = RosterSetting::first();
        $this->employeePermissionService =  new EmployeePermissionService();
        $this->employeePlanningService = new EmployeePlanningService();
        $this->dayOffPlanner = new DayOffPlannerService;
        $this->employeeShiftRosterService = new EmployeeShiftRosterService();
    }


    public function getTimelineData(Request $request)
    {
        $startDate              = Carbon::parse($request->get('start_date'));
        $endDate                = Carbon::parse($request->get('end_date'));
        $timeline_range         = $request->get('timeline_range');
        $airline_ids             = $request->get('airline');
        $airport_id             = $request->get('airport');
        $group_id               = $request->get('group_id');
        $jsonData               = [];
        $flights                = [];
        $response               = [];

        $start_datetime         = [(string)$startDate->year, $startDate->month - 1, (string)$startDate->day, (string)$startDate->hour, $startDate->minute, 0];
        $end_datetime           = [(string)$endDate->year, $endDate->month - 1, (string)$endDate->day, (string)$endDate->hour, $endDate->minute, 0];
        $rosterSetting = RosterSetting::where('airport_id', $airport_id)->first();
        $hiddenPosition = (isset($rosterSetting) && isset($rosterSetting?->hidden_positions)) ? json_decode($rosterSetting?->hidden_positions) : [];


        $flightSchedules        = FlightSequences::with(
            'departureAirport',
            'arrivalAirport',
            'airline',
            'aircraft',
            'aircraft.aircraftType:id,icao',
            'flight'
        )
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            })->when(!empty($airline_ids), function ($query) use ($airline_ids) {
                return $query->whereIn('airline_id', $airline_ids);
            });
        if ($airport_id) {
            $flightSchedules    = $flightSchedules->where(function ($query) use ($airport_id) {
                $query->where('departure_airport_id', $airport_id)
                    ->orWhere('arrival_airport_id', $airport_id);
            });
        }

        $flightSchedules        = $flightSchedules
            ->orderBy('airline_id', 'ASC')
            ->orderBy('row', 'ASC')
            ->orderBy('column', 'ASC')
            ->get();

        foreach ($flightSchedules as $schedule) {
            if ($schedule->flight) {
                $flights[] = $schedule->flight->toArray();
            }
        }

        $airportId_id   = $airport_id;
        $airportId      = Airport::where('id', $airportId_id)->first();
        $rosters        = Roster::select('id', 'airport_id', 'status')->where('airport_id', $airportId->id)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween(DB::raw('DATE(`from`)'), [$startDate, $endDate])
                    ->orWhereBetween(DB::raw('DATE(`to`)'), [$startDate, $endDate]);
            })
            ->where('status', '1')
            ->get();

        $rosterIds = $rosters?->pluck('id')->toArray();
        $IncludeEmployeeId = RosterServiceClient::whereIn('roster_id', $rosterIds)->where('is_active', 1)->where('deleted_at', null)->pluck('employee_id')->toArray();
        $excludedNames = ['Ammar Ahmad', 'Ejaz Khan', 'Waqar Ahmad'];

        // $employees = Employee::with(['leaves', 'notAvailable', 'staffAirlineServices', 'staffAirports', 'offDays'])
        //     ->where('airport_id', $airportId_id)
        //     ->where('is_active', 1)
        //     ->whereNotIn('name', $excludedNames)
        //     ->get();

        $employees = Employee::with(['leaves', 'notAvailable', 'staffAirlineServices', 'staffAirports', 'dayOff'])
            ->when(!empty($IncludeEmployeeId), function ($query) use ($IncludeEmployeeId, $airportId_id) {
                return $query->whereIn('id', $IncludeEmployeeId)
                    ->orWhere('airport_id', $airportId_id);
            }, function ($query) use ($airportId_id) {
                return $query->where('airport_id', $airportId_id);
            })
            ->when((isset($group_id) && !empty($group_id)), function ($query) use ($group_id) {
                return $query->whereIn('department_id', $group_id);
            })
            ->when(isset($hiddenPosition) && !empty($hiddenPosition), function ($query) use ($hiddenPosition) {
                return $query->whereNotIn('designation_id', $hiddenPosition);
            })
            ->where('is_active', 1)
            ->whereNotIn('name', $excludedNames)
            ->get();
        $airport_name   = $airportId->iata_code ?? $airportId->icao_code ?? "-";
        $i = 0;
        $lastEmpId = null;

        foreach ($employees as $key => $employee) {
            $airport      = Airport::where('id', $employee->airport_id)->select('iata_code', 'icao_code')->first();
            $airportname = $airport->iata_code ?? $airport->icao_code ?? "-";
            $employee_name  = $airportname . " | " . $employee->first_name . ' ' . $employee->last_name;
            $department_id  = $employee->department_id ?? 0;
            $department = $employee->department->abbr ?? '';
            $is_unassigned  = true;
            $isShiftDuty = 0;
            $isOfficeDuty = false;
            $roster_service = null;
            $employeeId = Crypt::encrypt($employee->id);

            if ($employee->dayOff && $employee->dayOff->isNotEmpty()) {
                [$offDayData, $is_unassigned] = $this->employeeAvailabilityService->staffWatchEmployeeOffDay($employee, $startDate, $endDate, $employeeId, $employee_name, $airport_name, $department_id, $is_unassigned, $department);
                $jsonData = array_merge($jsonData, $offDayData);
            }

            // Process leaves
            if ($employee->leaves->count() > 0) {
                [$leaveData, $is_unassigned] = $this->employeeAvailabilityService->staffWatchEmployeeLeave($employee, $startDate, $endDate, $employeeId, $employee_name, $airport_name, $department_id, $is_unassigned, $department);
                $jsonData = array_merge($jsonData, $leaveData);
            }

            // Roster Services
            if ($rosters->count() > 0) {
                foreach ($rosters as $roster) {
                    $roster_services = RosterServiceClient::with('rosterService', 'rosterService.flight.aircraftType');
                    if ($group_id) {
                        $roster_services = $roster_services->where(function ($query) use ($group_id) {
                            $query->whereHas('rosterService.slaService', function ($subQuery) use ($group_id) {
                                $subQuery->where('group_id', $group_id);
                            })
                                ->orWhereHas('empService', function ($subQuery) use ($group_id) {
                                    $subQuery->where('group_id', $group_id);
                                });
                        });
                    }
                    $roster_services = $roster_services->where(function ($query) use ($employee, $roster) {
                        $query->where('employee_id', $employee->id)
                            ->where('is_active', 1)
                            ->where('roster_id', $roster->id);
                    })->when(!empty($airline_ids), function ($query) use ($airline_ids) {
                        return $query->whereIn('airline_id', $airline_ids);
                    })
                        ->get();
                    $rosterEvents = RosterServiceEvent::select(
                        'roster_service_events.id as event_id',
                        'roster_service_events.roster_id',
                        'roster_service_events.employee_id',
                        'roster_service_events.abbr',
                        'roster_service_events.type',
                        'roster_service_events.sla_time_in',
                        'roster_service_events.sla_time_out',
                        'roster_service_events.time_in',
                        'roster_service_events.time_out',
                        'roster_service_events.terminal_name',
                        DB::raw('(
                                SELECT employee_id
                                 FROM roster_service_employee
                                 WHERE roster_service_employee.roster_id = roster_service_events.roster_id
                                   AND roster_service_employee.employee_id IS NOT NULL
                                 LIMIT 1
                              ) as linked_employee_id')
                    )
                        ->where('roster_service_events.roster_id', $roster->id)
                        ->where('roster_service_events.employee_id', $employee->id)
                        ->get();
                    $roster_services = $roster_services->concat($rosterEvents)->sortBy('row')->values();

                    if ($roster_services) {

                        foreach ($roster_services as $roster_service) {
                            if ($roster_service->type) {
                                $roster_service_data = $roster_service;
                                $abbr = $roster_service_data->abbr;

                                $reporting_type = 1;

                                if ($roster_service_data->time_in && $roster_service_data->time_out) {
                                    $carbonDateIn        =  Carbon::parse($roster_service_data->time_in);
                                    $carbonDateOut       =  Carbon::parse($roster_service_data->time_out);
                                } else {
                                    $carbonDateIn        =  Carbon::parse($roster_service_data->sla_time_in);
                                    $carbonDateOut       =  Carbon::parse($roster_service_data->sla_time_out);
                                }
                                $flight_start        = Carbon::parse($carbonDateIn);
                                $flight_end          = Carbon::parse($carbonDateOut);
                                if ($timeline_range == 24) {
                                    $flight_start        = Carbon::parse($flight_start)->addMinutes(20);
                                    $flight_end          = Carbon::parse($flight_end)->subMinutes(20);
                                } else {
                                    $flight_start        = Carbon::parse($flight_start)->addSeconds(45);
                                    $flight_end          = Carbon::parse($flight_end)->subSeconds(45);
                                }
                                $display = $this->EventsSlaBars($abbr);
                                $jsonData[] = [
                                    'start_date' => [(string)$flight_start->year, $flight_start->month - 1, (string)$flight_start->day, (string)$flight_start->hour, $flight_start->minute, 0],
                                    'end_date' => [(string)$flight_end->year, $flight_end->month - 1, (string)$flight_end->day, (string)$flight_end->hour, $flight_end->minute, 0],
                                    "group" => "<a data-id='{$employee->id}' data-item='employee' data-uname='{$employee_name}' class='color-green' target='_blank' href=" . route('hr.profile.user', $employeeId) . ">{$employee_name}</a>",
                                    'className' => $abbr,
                                    'time_in'   => $roster_service_data->time_in ?? $roster_service_data->sla_time_in,
                                    'content' => "<div id='employee-{$employee->id}'
                                        data-departureTime='{$flight_start}'
                                        data-arrivalTime='{$flight_end}'
                                        data-department_id='{$department_id}'
                                        data-department_id='{$department_id}'
                                        data-reporting_type='{$reporting_type}'
                                        data-item='employee'
                                        data-name='{$employee_name}'
                                        data-roster_service_client_id='{$roster_service_data->id}'
                                        class='row fw-flight-item context-menu-three' onclick='openModal(this)'>{$display}</div>"
                                ];
                                $is_unassigned = false;
                                continue;
                            }

                            $terminals           = $roster_service;
                            $roster_service_data = $roster_service;
                            $roster_service      = $roster_service->rosterService;
                            $service             = $roster_service->slaService;
                            $roster_flight       = $roster_service->flight;

                            if ($roster_service_data->time_in && $roster_service_data->time_out) {
                                $carbonDateIn        =  Carbon::parse($roster_service_data->time_in);
                                $carbonDateOut       =  Carbon::parse($roster_service_data->time_out);
                            } else {
                                $carbonDateIn        =  Carbon::parse($roster_service_data->sla_time_in);
                                $carbonDateOut       =  Carbon::parse($roster_service_data->sla_time_out);
                            }
                            $flight_start        = Carbon::parse($carbonDateIn);
                            $flight_end          = Carbon::parse($carbonDateOut);
                            if ($timeline_range == 24) {

                                $flight_start        = Carbon::parse($flight_start)->addMinutes(20);
                                $flight_end          = Carbon::parse($flight_end)->subMinutes(20);
                            } else {
                                $flight_start        = Carbon::parse($flight_start)->addSeconds(45);
                                $flight_end          = Carbon::parse($flight_end)->subSeconds(45);
                            }
                            $displayArrivalTime  = Carbon::parse($roster_flight->scheduled_arrival_time ?? 0)->format('H:i');
                            $displayDepartureTime = Carbon::parse($roster_flight->scheduled_departure_time ?? 0)->format('H:i');
                            $minutesDifference   = $carbonDateIn->diffInMinutes($carbonDateOut);
                            $displayStdSta      = "";
                            $service_type       = '';
                            $displayStdSta      = "<b>{$carbonDateIn->format('H:i')} - {$carbonDateOut->format('H:i')}</b>";

                            if ($roster_service_data->roster_type_id == 2) {
                                $service_type   = 'O';
                                // $service        = $roster_service_data->empService;
                                $service        = $roster_service_data->servicesairlinestaffwatch;
                                $roster_flight  = $roster_service_data->empflight;
                                $condition      = $roster_service_data->empCondition->name ?? $roster_service_data->airlineSla?->services?->abbr;
                                $remark         = $roster_service_data->remark ?? '';
                                $time_in        =  Carbon::parse($roster_service_data->time_in)->format('H:i');
                                $time_out       =  Carbon::parse($roster_service_data->time_out)->format('H:i');

                                // $displayStdSta      = "<b>{$time_in}-{$time_out}</b>";
                                if ($condition) {
                                    $abbr = "<b>{$condition} {$remark}</b>";
                                    $flight_service_type = 0;
                                    $isOfficeDuty = true;
                                } else {
                                    $abbr = "Office Duty";
                                    $isShiftDuty = 1;
                                    $flight_service_type = 0;
                                    $isOfficeDuty = true;
                                }
                            }
                            if ($roster_service_data->dep_service > 0) {
                                // $displayStdSta = "<b>{$displayArrivalTime}" . ' - ' . "{$displayDepartureTime}</b>";
                                $service_type        = 'D';
                                $flight_service_type    = 2;
                            } elseif ($roster_service_data->arr_service > 0) {
                                $service_type    = 'A';
                                $flight_service_type    = 1;
                                // $displayStdSta = "<b>{$displayArrivalTime}" . ' - ' . "{$displayDepartureTime}</b>";
                            } elseif ($roster_service_data->turn_around_service > 0) {
                                $service_type    = 'T';
                                $flight_service_type    = 3;
                                // $displayStdSta = "<b>{$displayDepartureTime}" . ' - ' . "{$displayArrivalTime}</b>";
                            } else {
                                $flight_service_type    = null;
                            }
                            $terminal_name = '';
                            if ($terminals->airline_id && $roster_service_data->roster_type_id !== 2) {
                                $airline = Airline::where('id', $terminals->airline_id)
                                    ->with([
                                        'airlineHandlingAirports.airlineAirportTerminals',
                                    ])->first();


                                // Get the handling airport for this airline at this airport
                                $airlineHandlingAirport = $airline->airlineHandlingAirports
                                    ->where('airport_id', $airport_id)
                                    ->first();

                                if ($airlineHandlingAirport) {
                                    $assignedTerminals = $airlineHandlingAirport->airlineAirportTerminals;
                                    // You can use first(), or loop if multiple terminals matter
                                    $firstTerminal = $assignedTerminals->last();

                                    if ($firstTerminal) {
                                        $terminal_id = $firstTerminal->airport_terminal_id;
                                        $terminal = \App\Models\AirportTerminal::find($terminal_id);
                                        $terminal_name = $terminal ? $terminal->terminal_name : null;
                                    }
                                }
                            }
                            $flight_info = $roster_flight->flight_info ?? '';
                            $flight_id = $roster_flight->id ?? '';
                            $aircraft_type = $roster_flight->aircraftType->icao ?? '';
                            if ($roster_service_data->roster_type_id == 1) {
                                $abbr = $service->abbr ?? '';
                            }
                            $airline_id = $roster_flight->airline_id ?? 0;
                            $terminal_name = $terminal_name ?? '';

                            $is_break = $roster_service_data->is_break ?? 0;

                            if ($is_break) {
                                $abbr = 'Break';
                            }

                            $is_travel = $roster_service_data->is_travel ?? 0;

                            if ($is_travel) {
                                $abbr = 'Travel';
                                $terminal_name = $roster_service_data->terminal_name;
                            }

                            if ($employee->id !== $lastEmpId) {
                                $lastEmpId = $employee->id;
                            }

                            $is_initial_grace = $roster_service_data->is_initial_grace ?? 0;
                            $is_end_grace  = $roster_service_data->is_end_grace ?? 0;
                            if ($is_initial_grace || $is_end_grace) {
                                $abbr = 'RT';
                            }
                            $grace = null;
                            if ($is_initial_grace || $is_end_grace) {
                                $grace = ['is_initial_grace' => $is_initial_grace, 'is_end_grace' => $is_end_grace];
                            }

                            $display = $this->slaBars($flight_info, $abbr, $service_type, $displayStdSta, $aircraft_type, $minutesDifference, $terminal_name, $isOfficeDuty ?? '', $timeline_range ?? 0, $grace, $roster_service_data->is_training, $is_travel ?? 0, $department, $airportname);
                            if ($roster_service_data->roster_type_id == 2) {
                                $abbr = 'OFFICEDUTY';
                            }
                            $jsonData[] = [
                                'start_date' => [(string)$flight_start->year, $flight_start->month - 1, (string)$flight_start->day, (string)$flight_start->hour, $flight_start->minute, 0],
                                'end_date' => [(string)$flight_end->year, $flight_end->month - 1, (string)$flight_end->day, (string)$flight_end->hour, $flight_end->minute, 0],
                                "group" => "<a data-id='{$employee->id}' data-item='employee' data-uname='{$employee_name}' class='color-green' target='_blank' href=" . route('hr.profile.user', $employeeId) . ">{$employee_name}</a>",
                                'className' => !$roster_service_data->is_training ? $abbr : 'trainingSLA',
                                'time_in'   => $roster_service_data->time_in ?? $roster_service_data->sla_time_in,

                                // 'content' => "<div id='employee-{$employee->id}'
                                //  data-item='employee' data-airline_id='{$airline_id}'
                                //   data-department_id='{$department_id}'
                                //    data-name='{$employee_name}'
                                //    data-roster_service_client_id='{$roster_service_data->id}'
                                //     class='row fw-flight-item context-menu-three'
                                //     onclick='openModal(this)'>{$display}</div>"
                                'content' => "<div id='employee-{$employee->id}'
                                    data-departureTime='{$flight_start}'
                                    data-arrivalTime='{$flight_end}'
                                    data-flight_id='employee-{$flight_id}'
                                    data-is_break='{$is_break}'
                                    data-is_shift_duty='{$isShiftDuty}'
                                    data-is_travel='{$is_travel}'
                                    data-item='employee' data-airline_id='{$airline_id}'
                                    data-sla_id='{$roster_service_data?->servicesairline?->airlineSla?->services->id}'
                                     data-service_id='{$roster_service->service_id}'
                                     data-type='{$flight_service_type}'
                                      data-department_id='{$department_id}'
                                       data-name='{$employee_name}'
                                       data-roster_service_client_id='{$roster_service_data->id}'
                                       class='row fw-flight-item context-menu-three' onclick='openModal(this)'>{$display}</div>"
                            ];
                            $is_unassigned = false;
                        }
                    }
                }
            }

            if ($employee->notAvailable->count() > 0) {
                list($naData, $is_unassigned) = $this->employeeAvailabilityService->staffWatchEmployeeNotAvailable($employee, $startDate, $endDate, $employeeId, $employee_name, $airport_name, $department_id, $is_unassigned, $department);
                $jsonData = array_merge($jsonData, $naData);
            }

            // Add employee to the timeline
            if ($is_unassigned === true) {

                $end_datetimenew = Carbon::parse($request->get('end_date'));
                if ($end_datetimenew->hour < 12) {
                    $end_datetimenew =  $end_datetimenew->addHours(12);
                }
                $end_datetimenew           = [(string)$end_datetimenew->year, $end_datetimenew->month - 1, (string)$end_datetimenew->day, (string)$end_datetimenew->hour, $endDate->minute, 0];

                $jsonData[] = [
                    'start_date'    => $start_datetime,
                    'end_date'      => $end_datetimenew,
                    "group"         => "<a data-uname='{$employee_name}' data-item='employee' data-id='{$employee->id}' class='color-green' target='_blank' href=" . route('hr.profile.user', $employeeId) . ">{$employee_name}</a>",
                    'className'     => "unassigned",
                    'content'       => "<div id='employee-{$employee->id}' data-item='employee' data-department_id='{$department_id}' data-name='{$employee_name}' class='row fw-flight-item context-menu-two' onclick='openModal(this)'>
                                    <div class='col-12 flightStandard'>
                                        {$airportname} - {$department}
                                        <span class='staff_watch_box_center_100'>Unassigned</span>
                                    </div>
                                </div>"
                ];
            }
        }

        $sla_flights = $this->filghtSlaService->getSlaTimeLine($airportId_id, $startDate, $endDate, $group_id, $airline_ids);

        if ($group_id) {
            if ($rosterSetting?->department_type == 'by_sla') {
                $SLAs = Service::whereIn('department_id', $group_id)
                    ->pluck('id')
                    ->unique()
                    ->map(fn($id) => (string) $id) // 🔥 cast to string
                    ->toArray();
                $sla_flights = $sla_flights->whereIn('sla_id', $SLAs);
            } else if ($rosterSetting?->department_type == 'by_staff') {
                $employeesIds = $employees->pluck('id')->toArray();
                $employeeSLAs = StaffAirlineSla::where('airport_id', $airport_id)
                    ->whereIn('staff_id', $employeesIds)
                    ->get()
                    ->groupBy('airline_id')
                    ->map(function ($items) {
                        return $items->pluck('service_id')->unique()->values();
                    })
                    ->toArray();
                $sla_flights = $sla_flights->filter(function ($sla) use ($employeeSLAs) {

                    $airlineId = $sla->airline_id;
                    $serviceId = $sla->sla_id;

                    return isset($employeeSLAs[$airlineId]) && in_array($serviceId, $employeeSLAs[$airlineId]);
                });
            }
        }
        $processed_flights = [];
        if ($sla_flights) {
            foreach ($sla_flights as $sla_flight) {
                $display = 1;
                if ($sla_flight->turnaround_service == 1) {
                    $turn_paired = $this->filghtSlaService->getTurnPaired($sla_flight->flight_info, $startDate, $endDate);
                    if ($turn_paired) {
                        $scheduled_times = $this->calculateTurnaroundFlightTime($sla_flight->std, $turn_paired->sta, $turn_paired->turn_report_type, $turn_paired->turn_release_type, $sla_flight->turn_report_type, $sla_flight->turn_release_type, $sla_flight->turn_release_time, $sla_flight->turn_report_time, $turn_paired->turn_report_time, $turn_paired->turn_release_time);
                    } else {
                        $display = 0;
                    }
                } else {
                    $scheduled_times = $this->calculateFlightTime($sla_flight->std, $sla_flight->sta, $sla_flight->arr_report_type, $sla_flight->arr_release_type, $sla_flight->dep_report_type, $sla_flight->dep_release_type, $sla_flight->dep_release_time, $sla_flight->dep_report_time, $sla_flight->arr_report_time, $sla_flight->arr_release_time, $sla_flight->departure_service, $sla_flight->arrival_service);
                }
                if ($display) {
                    $departureTime      = Carbon::parse($scheduled_times['startTime'])->addSeconds(45);
                    $arrivalTime        = Carbon::parse($scheduled_times['endTime'])->subSeconds(45);
                    $showDepartureTime  = Carbon::parse($scheduled_times['startTime']);
                    $showArrivalTime    = Carbon::parse($scheduled_times['endTime']);
                    $arrival_count      = $sla_flight->arr_staff_req ?? 0;
                    $turnaround_count   = $sla_flight->turn_staff_req ?? 0;
                    $departure_count    = $sla_flight->dep_staff_req ?? 0;
                    $staff_count        = $sla_flight->staff_count ?? 0;
                    $loop_count         = $arrival_count + $departure_count + $turnaround_count;
                    if ($loop_count > $staff_count) {
                        $loop_count     = $loop_count - $staff_count;
                    }
                    $flight_id          = $sla_flight->flight_id;
                    $flight_info        = $sla_flight->flight_info;
                    $terminal_name          = $sla_flight->terminal_name ?? '';

                    if ($sla_flight->turnaround_service == 1) {
                        $displayArrivalTime   = Carbon::parse($arrivalTime)->format('H:i');
                        $displayDepartureTime = Carbon::parse($departureTime)->format('H:i');
                    } else {
                        $displayArrivalTime   = Carbon::parse($sla_flight->sta)->format('H:i');
                        $displayDepartureTime = Carbon::parse($sla_flight->std)->format('H:i');
                    }
                    $displayStdSta      = "<b>{$showDepartureTime->format('H:i')} - {$showArrivalTime->format('H:i')}</b>";
                    $minutesDifference        = $arrivalTime->diffInMinutes($departureTime);

                    if ($arrival_count > 0) {
                        $service_type         = 'A';
                        // $displayStdSta        = "<b> {$displayArrivalTime}</b>";
                        $flight_service_type  = 1;
                    } elseif ($departure_count > 0) {
                        // $displayStdSta        = "<b>{$displayDepartureTime}</b>";
                        $service_type         = 'D';
                        $flight_service_type  = 2;
                    } elseif ($turnaround_count > 0) {
                        $service_type         = 'T';
                        //   $displayStdSta        = "<b>{$displayDepartureTime}" . ' - ' . "{$displayArrivalTime}</b>";
                        $flight_service_type  = 3;
                    } else {
                        $flight_service_type = null;
                    }
                    if ($sla_flight->airline_id) {
                        $airline = Airline::where('id', $sla_flight->airline_id)
                            ->with([
                                'airlineHandlingAirports.airlineAirportTerminals',
                            ])->first();

                        // Get the handling airport for this airline at this airport
                        $airlineHandlingAirport = $airline->airlineHandlingAirports
                            ->where('airport_id', $airport_id)
                            ->first();

                        if ($airlineHandlingAirport) {
                            $assignedTerminals = $airlineHandlingAirport->airlineAirportTerminals;
                            // You can use first(), or loop if multiple terminals matter
                            $firstTerminal = $assignedTerminals->last();

                            if ($firstTerminal) {
                                $terminal_id = $firstTerminal->airport_terminal_id;
                                $terminal = \App\Models\AirportTerminal::find($terminal_id);
                                $terminal_name = $terminal ? $terminal->terminal_name : null;
                            }
                        }
                    }

                    $display = $this->slaBars($flight_info, $sla_flight->abbr, $service_type, $displayStdSta, $sla_flight->aircraft_type_name, $minutesDifference, $terminal_name, $condition_name = '', $timeline_range ?? 0);

                    $sla_flightType = $this->getSLATypeValue($sla_flight);

                    if ($sla_flightType == $sla_flight->type) {
                        for ($i = 1; $i <= $loop_count; $i++) {
                            $jsonData[] = [
                                'start_date'    => [(string)$departureTime->year, $departureTime->month - 1, (string)$departureTime->day, (string)$departureTime->hour, $departureTime->minute, 0],
                                'end_date'      => [(string)$arrivalTime->year, $arrivalTime->month - 1, (string)$arrivalTime->day, (string)$arrivalTime->hour, $arrivalTime->minute, 0],
                                "group"         => "<a data-pos='2' data-item='sla' data-sla='{$sla_flight->abbr}' target='_blank' class='color-red'>{$sla_flight->abbr}</a>",
                                'time_in'       => Carbon::parse($startDate)->endOfDay(),
                                'className'     => $sla_flight->abbr,
                                'content'       => "<div id='flight-{$flight_id}' data-flight_id='flight-{$flight_id}' data-item='sla' data-departureTime='{$departureTime}' data-arrivalTime='{$arrivalTime}' data-airline_id='{$sla_flight->airline_id}' data-service_id='{$sla_flight->service_id}' data-sla_id='{$sla_flight->sla_id}'  data-type='{$flight_service_type}' class='row fw-flight-item context-menu-one' onclick='openModal(this)' data-bs-toggle='tooltip'>{$display}</div>"
                                //'content'       => "<div id='flight-{$flight_id}' data-airline_id='{$sla_flight->airline_id}' data-type='{$flight_service_type}' class='row fw-flight-item context-menu-one' onclick='openModal(this)' data-bs-toggle='tooltip'>{$display}</div>"
                            ];
                        }
                    } else {
                        $defaultData = $this->filghtSlaService->getSelectedAirlineSlaServices($sla_flightType);
                        $stf_count = $this->filghtSlaService->getStaffCount($sla_flight->flight_id,$defaultData->id,$startDate,$endDate);
                        $dep_req = $defaultData->dep_staff_req ?? 0;
                        $arr_req = $defaultData->arr_staff_req ?? 0;
                        $turn_req = $defaultData->turn_staff_req ?? 0;
                        $loop_count         = $dep_req + $arr_req + $turn_req;
                        if ($loop_count > $stf_count) {
                            $loop_count     = $loop_count - $stf_count;
                        }

                        for ($i = 1; $i <= $loop_count; $i++) {
                            $jsonData[] = [
                                'start_date'    => [(string)$departureTime->year, $departureTime->month - 1, (string)$departureTime->day, (string)$departureTime->hour, $departureTime->minute, 0],
                                'end_date'      => [(string)$arrivalTime->year, $arrivalTime->month - 1, (string)$arrivalTime->day, (string)$arrivalTime->hour, $arrivalTime->minute, 0],
                                "group"         => "<a data-pos='2' data-item='sla' data-sla='{$sla_flight->abbr}' target='_blank' class='color-red'>{$sla_flight->abbr}</a>",
                                'time_in'       => Carbon::parse($startDate)->endOfDay(),
                                'className'     => $sla_flight->abbr,
                                'content'       => "<div id='flight-{$flight_id}' data-flight_id='flight-{$flight_id}' data-item='sla' data-departureTime='{$departureTime}' data-arrivalTime='{$arrivalTime}' data-airline_id='{$sla_flight->airline_id}' data-service_id='{$defaultData->id}' data-sla_id='{$sla_flight->sla_id}'  data-type='{$flight_service_type}' class='row fw-flight-item context-menu-one' onclick='openModal(this)' data-bs-toggle='tooltip'>{$display}</div>"
                                //'content'       => "<div id='flight-{$flight_id}' data-airline_id='{$sla_flight->airline_id}' data-type='{$flight_service_type}' class='row fw-flight-item context-menu-one' onclick='openModal(this)' data-bs-toggle='tooltip'>{$display}</div>"
                            ];
                        }
                    }
                }
            }
        }
        $sortedJsonData = [];
        $unassignedItems = [];

        foreach ($jsonData as $item) {
            if (isset($item['time_in']) && $item['time_in'] !== null) {
                if ($item['time_in'] instanceof \Illuminate\Support\Carbon) {
                    $item['time_in'] = $item['time_in']->toDateTimeString();
                }
                $sortedJsonData[] = $item;
            } else {
                $unassignedItems[] = $item;
            }
        }

        usort($sortedJsonData, function ($a, $b) {
            return strcmp($a['time_in'], $b['time_in']);
        });

        $jsonData = array_merge($sortedJsonData, $unassignedItems);
        $response['start_visible_period']       = $startDate;
        $response['end_visible_period']         = $endDate;
        $response['jsonData']                   = $jsonData;
        $response['flights']                    = $flights;
        $response['success']                    = true;

        return response()->json($response);
    }

    private function getSLATypeValue($sla_flight)
    {
        $aircraftTypeData = DB::table('airline_sla_service_configs as cfg')
            ->join('airline_sla_services as srv', 'cfg.airline_sla_service_id', '=', 'srv.id')
            ->where('srv.airline_sla_id', $sla_flight->airline_sla_id)
            ->where('srv.type', '!=', 'Default')
            ->where('srv.status','Active')
            ->select('cfg.airline_sla_service_id', 'cfg.aircraft_type_id')
            ->get()
            ->groupBy('airline_sla_service_id')
            ->map(function ($group) {
                return $group->pluck('aircraft_type_id')->toArray();
            });

        foreach ($aircraftTypeData as $serviceId => $aircraftTypeIds) {
            if (in_array($sla_flight->aircraft_type_id, $aircraftTypeIds)) {
                return $serviceId;
            }
        }

        // // Check Body Type SLA Here

        $bodyTypeData = DB::table('airline_sla_service_configs as cfg')
            ->join('airline_sla_services as srv', 'cfg.airline_sla_service_id', '=', 'srv.id')
            ->where('srv.airline_sla_id', $sla_flight->airline_sla_id)
            ->where('srv.type', 'Body Type')
            ->where('srv.status','Active')
            ->select('cfg.airline_sla_service_id', 'cfg.body_type')
            ->get()
            ->groupBy('airline_sla_service_id')
            ->map(function ($group) {
                return $group->pluck('body_type')->toArray();
            });

        $flightDuration = Carbon::parse($sla_flight->std)->diffInMinutes($sla_flight->sta);
        $flightBody = $flightDuration > 360 ? "Wide Body" : "Narrow Body";


        foreach ($bodyTypeData as $serviceId => $bodyTypes) {
            if (in_array($flightBody, $bodyTypes)) {
                return $serviceId;
            }
        }


        return "Default";
    }
    public function ExtraBars($abbr, $displayStdSta = 0, $department = null, $airport = null)
    {
        if ($abbr == "TRAVEL") {
            $display = "<span></span><span style='text-align: center;'>{$displayStdSta}</span><span></span>";
        } else if ($displayStdSta && $department) {
            $display = "<span>{$airport} - {$department}</span><span style='font-size: 8x; text-align: center;'><span>{$abbr}</span></span>{$displayStdSta}";
        } elseif ($displayStdSta) {
            $display = "<span></span><span style='font-size: 8x; text-align: center;'><span>{$abbr}</span></span>{$displayStdSta}<span></span>";
        } else {
            $display = "<span></span><span style='font-size: 8x; text-align: center;'><span>{$abbr}</span></span><span></span>";
        }

        $display = "<div style='font-size: 8px;' class='col-sm-12 flightStandard dep' style='padding: 0px 2px;'>{$display}</div>";

        return $display;
    }
    public function sequenceSlaBars($flight_info, $abbr, $service_type, $displayStdSta, $aircraft_type_name, $minutesDifference,  $terminal_name = '', $condition_name = '', $timeline_range = 0, $is_break = 0, $is_travel = 0, $is_info = 0, $total_time = 0, $total_gap = 0, $total_working_Hours = 0, $infoData = null, $staff_sequence = 0, $grace, $is_training = 0)
    {
        $display = "<span></span><span style='font-size: 8x; text-align: center;'>{$flight_info}<br><span>{$abbr}</span></span><span></span>";
        $is_initial_grace = $grace['is_initial_grace'] ?? 0;
        $is_end_grace = $grace['is_end_grace'] ?? 0;
        $isTraining = $is_training ? '-T' : '';

        if ($timeline_range == 24) {
            $display = "<span></span><span style='font-size: 8px; text-align: center;'>{$flight_info}<br><span>{$abbr}</span></span><span></span>";
            $displayName = $is_break ?? $is_travel ? 'Break' : $displayStdSta;
            if ($is_break || $is_travel) {
                $display = "<span></span><span style='text-align: center;'>{$displayName}</span><span></span>";
            } elseif ($grace = $is_initial_grace || $is_end_grace) {
                $display = "<span></span><span style='text-align: center;'>RT</span><span></span>";
            } elseif ($minutesDifference > 140 && $condition_name) {

                $displayClass = $condition_name ? 'd-block' : 'd-flex';
                $display = "<span class='{$displayClass}'>
                            <span class='d-flex'>
                                <span class='ms-1 IconCircle'>{$service_type}</span>
                                <span class='ms-1'>{$condition_name}</span>
                            </span>
                            <span class='ms-1 text-center'>{$abbr}</span>
                            </span>
                            <span class='text-center'>{$displayStdSta}</span>
                            <span class='text-center'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
            } elseif ($minutesDifference > 140) {
                $display = "<span style='font-size: 8px;'>
                            <div class='d-flex'>
                                <span class='ms-1 mt-1 IconCircle'>{$service_type}</span>
                                <span class='ms-1 mt-1 d-block text-center fw-bold'>{$terminal_name}</span>
                            </div>
                                <span class='ms-2'>{$abbr}</span>
                            </span>
                            <span style='font-size: 8px;'>
                                <span class='d-block text-center'>{$displayStdSta}</span>
                            </span>
                            <span style='font-size: 8px;' class='text-center me-1 mt-1'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
            }
            //  elseif($minutesDifference <= 60 ){
            //     $display = "<span></span><span style='font-size: 5px; text-align: center;'>{$flight_info}<br><span>{$abbr}</span></span><span></span>";
            // }
        } else {
            $display = "<span></span><span style='font-size: 8x; text-align: center;'>{$flight_info}<br><span>{$abbr}</span></span><span></span>";
            $displayName = $is_break ?? $is_travel ? 'Break' : $displayStdSta;
            if ($is_break || $is_travel) {
                $display = "<span></span><span style='text-align: center;'>{$displayName}</span><span></span>";
            } elseif ($grace = $is_initial_grace || $is_end_grace) {
                $display = "<span></span><span style='text-align: center;'>RT</span><span></span>";
            } elseif ($minutesDifference > 90 && $condition_name) {

                $displayClass = $condition_name ? 'd-block' : 'd-flex';
                $display = "<span class='{$displayClass}'>
                            <span class='d-flex'>
                                <span class='ms-1 IconCircle'><span>{$service_type}</span>
                                <span class='ms-1'>{$condition_name}</span>
                            </span>
                            <span class='ms-1 text-center'>{$abbr}</span>
                            </span>
                            <span class='text-center'>{$displayStdSta}</span>
                            <span class='text-center'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
            } elseif ($minutesDifference > 90) {
                $display = "<span style='font-size: 8px;'>
                            <div class='d-flex'>
                                <span class='ms-1 mt-1 pb-1 pt-1 IconCircle'>{$service_type}</span>
                                <span class='ms-1 mt-1 d-block text-center fw-bold'>{$terminal_name}</span>
                            </div>
                                <span class='ms-2'>{$abbr}{$isTraining}</span>
                            </span>
                            <span style='font-size: 8px;'>
                                <span class='d-block text-center'>{$displayStdSta}</span>
                            </span>
                            <span style='font-size: 8px;' class='text-center me-1 mt-1'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
            } elseif ($minutesDifference <= 90 && $minutesDifference > 50) {
                $display = "<span style='font-size: 8px;'>
                                <div class='d-flex'>
                                <span class='ms-1 pb-1 pt-1 mt-1 IconCircle'>{$service_type}</span>
                                <span class='ms-1 mt-1 d-block text-center fw-bold'>{$terminal_name}</span>
                            </div>
                                <span class='ms-2'>{$abbr}{$isTraining}</span>
                            </span>

                            <span style='font-size: 8px;' class='text-center me-1 mt-1'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
            } elseif ($minutesDifference <= 50 && $minutesDifference > 40) {
                $display = "<span style='font-size: 8px;'>
                            <div class='d-flex'>
                                <span class='ms-1 mt-1 IconCircle'>{$service_type}</span>

                            </div>
                                <span  class='ms-2'>{$abbr}{$isTraining}</span>
                            </span>

                            <span style='font-size: 8px;' class='text-center me-1 mt-1'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
            } elseif ($minutesDifference <= 40 && $minutesDifference > 30) {
                $display = "<span style='font-size: 8px;width: 100%;'>
                            <div class='d-flex justify-content-between'>
                                <span class='ms-1 mt-1 IconCircle'>{$service_type}</span>
                                <span class='ms-0.5 mt-1 ps-1 pe-1 d-block text-end fw-bold'>{$flight_info}</span>
                            </div>

                                 <div class='d-flex justify-content-between px-2'>
                                    <span >{$abbr}{$isTraining} </span>
                                    <span >{$aircraft_type_name}</span>
                                </div>
                            </span>";
            }
        }

        $display = "<div style='font-size: 8px;' class='col-sm-12 flightStandard dep' style='padding: 0px 2px;'>{$display}</div>";

        return $display;
    }
    public function EventsSlaBars($abbr)
    {
        $display = "<span></span><span style='text-align: center;'>{$abbr}</span><span></span>";
        $display = "<div style='font-size: 8px;' class='col-sm-12 flightStandard dep' style='padding: 0px 2px;'>{$display}</div>";

        return $display;
    }
    public function slaBars($flight_info, $abbr, $service_type, $displayStdSta, $aircraft_type_name, $minutesDifference,  $terminal_name = '', $condition_name = '', $timeline_range = 0, $grace = 0, $is_training = 0, $is_travel = 0, $department = '', $airport = '')
    {

        $is_initial_grace = $grace['is_initial_grace'] ?? 0;
        $is_end_grace = $grace['is_end_grace'] ?? 0;
        $isTraining = $is_training ? '-T' : '';

        if ($timeline_range == 24) {
            $display = "<span></span><span style='font-size: 8px; text-align: center;'>{$flight_info}<br><span>{$abbr}</span></span><span></span>";
            if ($grace = $is_initial_grace || $is_end_grace) {
                $display = "<span></span><span style='text-align: center;'>RT</span><span></span>";
            } elseif ($abbr == 'Break' || $abbr == 'BREAK') {
                $display = "<span></span><span style='text-align: center;'>{$abbr}</span><span></span>";
            } elseif ($minutesDifference > 140 && $condition_name) {

                $displayClass = $condition_name ? 'd-block' : 'd-flex';
                $display = "<span class='{$displayClass}'>
                            <span class='d-flex'>
                                <span class='ms-1 IconCircle'>{$service_type}</span>
                                <span class='ms-1'>{$airport} - {$department}</span>
                            </span>
                            <span class='ms-1 text-center'>{$abbr}</span>
                            </span>
                            <span class='text-center'>{$displayStdSta}</span>
                            <span class='text-center'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
            } elseif ($minutesDifference > 140) {
                $display = "<span style='font-size: 8px;'>
                            <div class='d-flex'>
                                <span class='ms-1 mt-1 IconCircle'>{$service_type}</span>
                                <span class='ms-1 mt-1 d-block text-center fw-bold'>{$terminal_name}</span>
                            </div>
                                <span class='ms-2'>{$abbr}{$isTraining}</span>
                            </span>
                            <span style='font-size: 8px;'>
                                <span class='d-block text-center'>{$displayStdSta}</span>
                            </span>
                            <span style='font-size: 8px;' class='text-center me-1 mt-1'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
            }
            //  elseif($minutesDifference <= 60 ){
            //     $display = "<span></span><span style='font-size: 5px; text-align: center;'>{$flight_info}<br><span>{$abbr}</span></span><span></span>";
            // }
        } else {
            $display = "<span></span><span style='font-size: 8x; text-align: center;'>{$flight_info}<br><span>{$abbr}</span></span><span></span>";
            if ($grace = $is_initial_grace || $is_end_grace) {
                $display = "<span></span><span style='text-align: center;'>RT</span><span></span>";
            } elseif ($abbr == 'Break' || $abbr == 'BREAK') {
                $display = "<span></span><span style='text-align: center;'>{$abbr}</span><span></span>";
            } elseif ($abbr == 'Travel' || $abbr == 'TRAVEL') {
                $display = "<span></span><span style='text-align: center;'>{$terminal_name}</span><span></span>";
            } elseif ($minutesDifference > 90 && $condition_name) {

                $displayClass = $condition_name ? 'd-block' : 'd-flex';
                $display = "<span class='{$displayClass}'>
                            <span class='d-flex'>
                                <span class='ms-1 IconCircle'>{$service_type}</span>
                                <span class='ms-1'>{$airport} - {$department}</span>
                            </span>
                            <span class='ms-1 text-center'>{$abbr}</span>
                            </span>
                            <span class='text-center'>{$displayStdSta}</span>
                            <span class='text-center'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
            } elseif ($minutesDifference > 90) {
                $display = "<span style='font-size: 8px;'>
                            <div class='d-flex'>
                                <span class='ms-1 mt-1 IconCircle'>{$service_type}</span>
                                <span class='ms-1 mt-1 d-block text-center fw-bold'>{$terminal_name}</span>
                            </div>
                                <span class='ms-2'>{$abbr}{$isTraining}</span>
                            </span>
                            <span style='font-size: 8px;'>
                                <span class='d-block text-center'>{$displayStdSta}</span>
                            </span>
                            <span style='font-size: 8px;' class='text-center me-1 mt-1'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
            } elseif ($minutesDifference <= 90 && $minutesDifference > 50) {
                $display = "<span style='font-size: 8px;'>
                                <div class='d-flex'>
                                <span class='ms-1 mt-1 IconCircle'>{$service_type}</span>
                                <span class='ms-1 mt-1 d-block text-center fw-bold'>{$terminal_name}</span>
                            </div>
                                <span class='ms-2'>{$abbr}{$isTraining}</span>
                            </span>

                            <span style='font-size: 8px;' class='text-center me-1 mt-1'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
            } elseif ($minutesDifference <= 50 && $minutesDifference > 40) {
                $display = "<span style='font-size: 8px;'>
                            <div class='d-flex'>
                                <span class='ms-1 mt-1 IconCircle'>{$service_type}</span>

                            </div>
                                <span  class='ms-2'>{$abbr}{$isTraining}</span>
                            </span>

                            <span style='font-size: 8px;' class='text-center me-1 mt-1'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
            } elseif ($minutesDifference <= 40 && $minutesDifference > 30) {
                $display = "<span style='font-size: 8px;width: 100%;'>
                            <div class='d-flex justify-content-between'>
                                <span class='ms-1 mt-1 IconCircle'>{$service_type}</span>
                                <span class='ms-0.5 mt-1 ps-1 pe-1 d-block text-end fw-bold'>{$flight_info}</span>
                            </div>

                                 <div class='d-flex justify-content-between px-2'>
                                    <span >{$abbr}{$isTraining} </span>
                                    <span >{$aircraft_type_name}</span>
                                </div>
                            </span>";
            }
        }
        // $serviceData = '';
        // if ($is_info && $staff_sequence) {
        //     $breakIn  = $infoData['break']['sla_time_in'] ?? null;
        //     $breakOut = $infoData['break']['sla_time_out'] ?? null;
        //     if ($breakIn && $breakOut) {
        //         $in  = Carbon::createFromFormat('Y-m-d H:i:s', $breakIn);
        //         $out = Carbon::createFromFormat('Y-m-d H:i:s', $breakOut);
        //         $breakMinutes = $in->diffInMinutes($out);
        //     } else {
        //         $breakMinutes = 0; // default if data is incomplete
        //     }
        //     $travelIn  = $infoData['travel']['sla_time_in'] ?? null;
        //     $travelOut = $infoData['travel']['sla_time_out'] ?? null;
        //     if ($travelIn && $travelOut) {
        //         $in  = Carbon::createFromFormat('Y-m-d H:i:s', $travelIn);
        //         $out = Carbon::createFromFormat('Y-m-d H:i:s', $travelOut);
        //         $travelMinutes = $in->diffInMinutes($out);
        //     } else {
        //         $travelMinutes = 0; // default if data is incomplete
        //     }
        //     $tooltipText  = "Total Hours: {$total_time}\n";
        //     $tooltipText .= "Total Gap: {$total_gap}\n";
        //     $tooltipText .= "Working Hours: {$total_working_Hours}\n";
        //     $tooltipText .= "Total Wastage: {$total_gap}\n";
        //     $tooltipText .= "Total Break: {$breakMinutes} min\n";
        //     $tooltipText .= "Terminal Walk: {$travelMinutes} min\n";
        // } elseif ($staff_sequence) {
        //     $timeIn  = Carbon::parse($infoData['time_in'])->format('H:i') ?? null;
        //     $timeOut = Carbon::parse($infoData['time_out'])->format('H:i') ?? null;
        //     if ($timeIn && $timeOut) {
        //         $in  = Carbon::createFromFormat('H:i', $timeIn);
        //         $out = Carbon::createFromFormat('H:i', $timeOut);
        //         $timeMinutes = $in->diffInMinutes($out);
        //     } else {
        //         $breakMinutes = 0; // default if data is incomplete
        //     }
        //     $serviceData = "Starting Time: {$timeIn}\n";
        //     $serviceData .= "Ending Time: {$timeOut}\n";
        //     $serviceData .= "Duration: {$timeMinutes} min\n";
        //     $serviceData .= "Terminal: {$terminal_name}\n";
        // }
        // if ($staff_sequence) {
        //     $tooltip = $is_info ? $tooltipText : ($is_break ?  $serviceData : ($is_travel ?  $serviceData : $serviceData));
        //     $display = "<div class='col-sm-12 flightStandard dep' style='padding: 0px 2px;'  title='{$tooltip}'>{$display}</div>";
        // } else {
        //     if ($service_type === 'D') {
        //         $service_type_full = 'Departure';
        //     } elseif ($service_type === 'A') {
        //         $service_type_full = 'Arrival';
        //     } elseif ($service_type === 'T') {
        //         $service_type_full = 'Turnaround';
        //     } else {
        //         $service_type_full = $service_type; // fallback
        //     }
        //     $cleanTime = trim(strip_tags($displayStdSta)); // example: "12:00 - 23:00"

        //     $timeParts = explode(' - ', $cleanTime);

        //     if (count($timeParts) === 2) {
        //         $time_in = $timeParts[0];
        //         $time_out = $timeParts[1];
        //     } else {
        //         $time_in = null;
        //         $time_out = null;
        //     }
        //     $tooltipText  = "Service Type: {$service_type_full}\n";
        //     $tooltipText .= "SLA: {$abbr}\n";
        //     if($time_in && $time_out){
        //     $tooltipText .= "Duration: {$time_in} - {$time_out}\n";
        //     // $tooltipText .= "Time in: {$time_in}\n";
        //     // $tooltipText .= "Time Out: {$time_out}\n";
        //     }
        //     $tooltipText .= "Flight No: {$flight_info}\n";
        //     if($aircraft_type_name){
        //     $tooltipText .= "Aircraft Type: {$aircraft_type_name}\n";
        //     }

        //     // $tooltipText .= "Terminal Walk: {$travelMinutes} min\n";
        //     $display = "<div class='col-sm-12 flightStandard dep' style='padding: 0px 2px;' title='{$tooltipText}'>{$display}</div>";
        // }
        $display = "<div style='font-size: 8px;' class='col-sm-12 flightStandard dep' style='padding: 0px 2px;'>{$display}</div>";

        return $display;
    }
    public function addNewFormPopup(Request $request)
    {
        $validated = $request->validate([
            'flight_id'  => 'exists:flights,id',
            'airport_id' => 'required|exists:airports,id',
            'date'       => 'required',
        ]);

        $flight_id    = $validated['flight_id'];
        $airport_id   = $validated['airport_id'];
        $airline_id   = $request->airline_id;
        $airport_name = $request->airport_name;
        $date         = $request->date;
        $date         = Carbon::parse($date)->format('Y-m-d');
        $startDate    = Carbon::parse($date . ' 00:00:00');
        $endDate      = Carbon::parse($date . ' 11:59:59');

        $firstQuery = DB::table('flights')
            ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->join('services', 'airline_sla.service_id', '=', 'services.id')
            ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id','flights.aircraft_type_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id','airline_sla_services.airline_sla_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type','airline_sla_services.type', 'services.color')
            ->where('flights.id', $flight_id)
            ->where('flights.departure_airport_id', $airport_id)
            ->where('airline_sla.airport_id', $airport_id)
            ->where('airline_sla_services.dep_staff_req', '>=', 1)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->where('airline_sla_services.type','Default')
            ->whereNull('flights.deleted_at');
        $secondQuery = DB::table('flights')
            ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->join('services', 'airline_sla.service_id', '=', 'services.id')
            ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id','flights.aircraft_type_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id','airline_sla_services.airline_sla_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type','airline_sla_services.type', 'services.color')
            ->where('flights.id', $flight_id)
            ->where('flights.arrival_airport_id', $airport_id)
            ->where('airline_sla.airport_id', $airport_id)
            ->where('airline_sla_services.arr_staff_req', '>=', 1)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->where('airline_sla_services.type','Default')
            ->whereNull('flights.deleted_at');
        $thirdQuery = DB::table('flights')
            ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->join('services', 'airline_sla.service_id', '=', 'services.id')
            ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id','flights.aircraft_type_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id','airline_sla_services.airline_sla_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type','airline_sla_services.type', 'services.color')
            ->where('flights.id', $flight_id)
            ->where('flights.departure_airport_id', $airport_id)
            ->where('airline_sla.airport_id', $airport_id)
            ->where('airline_sla_services.turn_staff_req', '>=', 1)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->where('airline_sla_services.type','Default')
            ->whereNull('flights.deleted_at');

        $flights = $firstQuery->unionAll($secondQuery)->unionAll($thirdQuery)->get();

        $flights->map(function ($flight) {
            $slaType = $this->getSLATypeValue($flight);
            if($slaType != $flight->type){
                $data = $this->filghtSlaService->getSelectedAirlineSlaServices($slaType);
                $flight->dep_staff_req = $data->dep_staff_req ?? 0;
                $flight->arr_staff_req = $data->arr_staff_req ?? 0;
                $flight->turn_staff_req = $data->turn_staff_req ?? 0;
                $flight->service_id = $data->id;
            }

            return $flight;
        });

        $roster = Roster::where('rosters.airport_id', $airport_id)
            ->whereDate('rosters.from', $date)
            ->whereDate('rosters.to', $date)
            ->select('rosters.id')
            ->first();
        // $employees = Employee::with(['leaves', 'notAvailable', 'staffAirlineServices'])
        //                         ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
        //                             $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', Null);
        //                         })
        //                         ->wherehas('user', function ($query) use ($airport_id) {
        //                             $query->where('airport_id', $airport_id);
        //                         })
        //                         ->where('is_active', 1)
        //                     ->orderBy('first_name')
        //                     ->get();
        $excludedNames = ['Ammar Ahmad', 'Ejaz Khan', 'Waqar Ahmad'];

        $employees = Employee::with(['leaves', 'notAvailable', 'staffAirlineServices', 'airport:id,iata_code,icao_code'])
            ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
                $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)
                    ->whereNotNull('service_id');
            })
            ->whereHas('staffAirports', function ($query) use ($airline_id, $airport_id) {
                $query->where('airline_id', $airline_id)->where('airport_id', $airport_id);
            })
            ->whereNotIn('name', $excludedNames)
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get();


        return view('partials.modals.add_staff_form_popup', compact('flights', 'employees', 'airport_name', 'flight_id', 'roster', 'startDate', 'endDate', 'airport_id'));
    }

    public function StaffPlanningFormPopup(Request $request)
    {
        $validated = $request->validate([
            'flight_id'  => 'exists:flights,id',
            'airport_id' => 'required|exists:airports,id',
            'date'       => 'required',
        ]);


        $flight_id    = $validated['flight_id'];
        $airport_id   = $validated['airport_id'];
        $airport = Airport::find($airport_id)->iata_code;

        $airline_id   = $request->airline_id;
        $airport_name = $airport;
        $date         = $request->date;
        $date         = Carbon::parse($date)->format('Y-m-d');
        $startDate    = Carbon::parse($date . ' 00:00:00');
        $endDate      = Carbon::parse($date . ' 11:59:59');

        $firstQuery = DB::table('flights')
            ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->join('services', 'airline_sla.service_id', '=', 'services.id')
            ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type', 'services.color')
            ->where('flights.id', $flight_id)
            ->where('flights.departure_airport_id', $airport_id)
            ->where('airline_sla.airport_id', $airport_id)
            ->where('airline_sla_services.dep_staff_req', '>=', 1)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->whereNull('flights.deleted_at');
        $secondQuery = DB::table('flights')
            ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->join('services', 'airline_sla.service_id', '=', 'services.id')
            ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type', 'services.color')
            ->where('flights.id', $flight_id)
            ->where('flights.arrival_airport_id', $airport_id)
            ->where('airline_sla.airport_id', $airport_id)
            ->where('airline_sla_services.arr_staff_req', '>=', 1)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->whereNull('flights.deleted_at');
        $thirdQuery = DB::table('flights')
            ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->join('services', 'airline_sla.service_id', '=', 'services.id')
            ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type', 'services.color')
            ->where('flights.id', $flight_id)
            ->where('flights.departure_airport_id', $airport_id)
            ->where('airline_sla.airport_id', $airport_id)
            ->where('airline_sla_services.turn_staff_req', '>=', 1)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->whereNull('flights.deleted_at');

        $flights = $firstQuery->unionAll($secondQuery)->unionAll($thirdQuery)->get();
        $roster = Roster::where('rosters.airport_id', $airport_id)
            ->where('rosters.from', $date)
            ->where('rosters.to', $date)
            ->select('rosters.id')
            ->first();

        $excludedNames = ['Ammar Ahmad', 'Ejaz Khan', 'Waqar Ahmad'];

        $employees = Employee::with(['leaves', 'notAvailable', 'staffAirlineServices', 'airport:id,iata_code,icao_code'])
            ->whereHas('staffAirlineServices', function ($query) use ($airline_id) {
                $query->where('airline_id', $airline_id)
                    ->whereNotNull('service_id');
            })
            ->whereHas('staffAirports', function ($query) use ($airline_id) {
                $query->where('airline_id', $airline_id);
            })
            ->whereNotIn('name', $excludedNames)
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get();


        return view('partials.modals.planning_staff_form_popup', compact('flights', 'employees', 'airport_name', 'flight_id', 'roster', 'startDate', 'endDate'));
    }

    public function addNewEmployeFormPopup(Request $request)
    {
        $validated = $request->validate([
            'employee_id'   => 'required',
            'employee_name' => 'required',
            'department_id' => 'required',
            'date'          => 'required',
            'airport_id'    => 'required|exists:airports,id',
        ]);

        $employee_id   = $validated['employee_id'];
        $department_id = $validated['department_id'];
        $employee_name = $validated['employee_name'];
        $airport_id    = $validated['airport_id'];
        $date          = $validated['date'];
        $airport_name  = $request->airport_name;
        $view_form     = $request->view_form ?? 0;

        $startDate  = Carbon::createFromFormat('d-M-Y', $date)->format('Y-m-d') . ' 00:00:00';
        $endDate    = Carbon::createFromFormat('d-M-Y', $date)->format('Y-m-d') . ' 23:59:59';

        $firstQuery = DB::table('airline_sla')
            ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->select('flights.departure_airport_id', 'flights.arrival_airport_id', 'flights.flight_info', 'flights.itinerary', 'flights.std', 'flights.sta', 'flights.id as flight_id')
            ->where('airport_id', $airport_id)
            ->where('flights.handling_flight_datetime', '>=', $startDate)
            ->where('flights.handling_flight_datetime', '<=', $endDate)
            ->where('flights.departure_airport_id', $airport_id)
            ->where('airline_sla_services.dep_staff_req', '>', 0)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->groupBy('flights.id');
        $secondQuery = DB::table('airline_sla')
            ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->select('flights.departure_airport_id', 'flights.arrival_airport_id', 'flights.flight_info', 'flights.itinerary', 'flights.std', 'flights.sta', 'flights.id as flight_id')
            ->where('airport_id', $airport_id)
            ->where('flights.handling_flight_datetime', '>=', $startDate)
            ->where('flights.handling_flight_datetime', '<=', $endDate)
            ->where('flights.arrival_airport_id', $airport_id)
            ->where('airline_sla_services.arr_staff_req', '>', 0)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->groupBy('flights.id');
        $thirdQuery = DB::table('airline_sla')
            ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->select('flights.departure_airport_id', 'flights.arrival_airport_id', 'flights.flight_info', 'flights.itinerary', 'flights.std', 'flights.sta', 'flights.id as flight_id')
            ->where('airport_id', $airport_id)
            ->where('flights.handling_flight_datetime', '>=', $startDate)
            ->where('flights.handling_flight_datetime', '<=', $endDate)
            ->where('flights.departure_airport_id', $airport_id)
            ->where('airline_sla_services.turn_staff_req', '>', 0)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->groupBy('flights.id');
        $flights = $firstQuery->unionAll($secondQuery)->unionAll($thirdQuery)->orderBy('flight_info')->get();
        $date         = Carbon::parse($date)->format('Y-m-d');
        $roster = Roster::where('rosters.airport_id', $airport_id)
            ->where('rosters.from', $date)
            ->where('rosters.to', $date)
            ->select('rosters.id')
            ->first();

        return view('partials.modals.add_staff_employe_form_popup', compact('flights', 'employee_id', 'employee_name', 'airport_name', 'roster', 'airport_id', 'department_id', 'view_form'));
    }

    public function addNewEmployeData(Request $request)
    {
        $validated = $request->validate([
            'employee_id'   => 'required',
            'department_id' => 'required',
            'date'          => 'required',
            'flight_id'     => 'required',
            'airport_id'    => 'required|exists:airports,id',
        ]);

        $roster_id     = $request->roster_id;
        $employee_id   = $validated['employee_id'];
        $department_id = $validated['department_id'];
        $airport_id    = $validated['airport_id'];
        $date          = $validated['date'];
        $flight_id     = $validated['flight_id'];

        $startDate  = Carbon::createFromFormat('d-M-Y', $date)->format('Y-m-d') . ' 00:00:00';
        $endDate    = Carbon::createFromFormat('d-M-Y', $date)->format('Y-m-d') . ' 23:59:59';
        $firstQuery = DB::table('airline_sla')
            ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->select('airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.abbr', 'airline_sla_services.name', 'airline_sla_services.dep_staff_req', 'airline_sla_services.arr_staff_req', 'flights.itinerary', 'flights.flight_info', 'flights.airline_id', 'flights.id as flight_id', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'airline_sla_services.id as service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
            ->where('airport_id', $airport_id)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->where('flights.handling_flight_datetime', '>=', $startDate)
            ->where('flights.handling_flight_datetime', '<=', $endDate)
            ->where('flights.departure_airport_id', $airport_id)
            ->where('flights.id', $flight_id)
            ->where('airline_sla_services.dep_staff_req', '>=', 1)
            ->whereNull('flights.deleted_at');

        $secondQuery = DB::table('airline_sla')
            ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->select('airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.abbr', 'airline_sla_services.name', 'airline_sla_services.dep_staff_req', 'airline_sla_services.arr_staff_req', 'flights.itinerary', 'flights.flight_info', 'flights.airline_id', 'flights.id as flight_id', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'airline_sla_services.id as service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
            ->where('airport_id', $airport_id)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->where('flights.handling_flight_datetime', '>=', $startDate)
            ->where('flights.handling_flight_datetime', '<=', $endDate)
            ->where('flights.arrival_airport_id', $airport_id)
            ->where('flights.id', $flight_id)
            ->where('airline_sla_services.arr_staff_req', '>=', 1)
            ->whereNull('flights.deleted_at');

        $thirdQuery = DB::table('airline_sla')
            ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->select('airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.abbr', 'airline_sla_services.name', 'airline_sla_services.dep_staff_req', 'airline_sla_services.arr_staff_req', 'flights.itinerary', 'flights.flight_info', 'flights.airline_id', 'flights.id as flight_id', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'airline_sla_services.id as service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
            ->where('airport_id', $airport_id)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->where('flights.handling_flight_datetime', '>=', $startDate)
            ->where('flights.handling_flight_datetime', '<=', $endDate)
            ->where('flights.departure_airport_id', $airport_id)
            ->where('flights.id', $flight_id)
            ->where('airline_sla_services.turn_staff_req', '>=', 1)
            ->whereNull('flights.deleted_at');
        $flights = $firstQuery->unionAll($secondQuery)->unionAll($thirdQuery)->orderBy('flight_info')->get();

        return view('partials.modals.add_staff_employe_data', compact('flights', 'employee_id', 'department_id', 'roster_id', 'startDate', 'endDate'));
    }

    public function viewFlightDetails(Request $request)
    {
        $validated = $request->validate([
            'airline_id' => 'required',
            'airport_id' => 'required|exists:airports,id',
        ]);

        $airline_id    = $validated['airline_id'];
        $airport_id   = $validated['airport_id'];
        $airport_name = $request->airport_name;
        $airport_name = preg_replace('/\s+/', ' ', $airport_name);

        // remove spaces around |
        $airport_name = preg_replace('/\s*\|\s*/', ' | ', $airport_name);

        // trim leading/trailing spaces
        $airport_name = trim($airport_name);

        $sla = Sla::join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->join('airline', 'airline_sla.airline_id', '=', 'airline.id')
            ->select('airline.name as airline_name', 'airline.picture as airline_picture', 'airline.iata as airline_iata', 'airline.icao as airline_icao', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time',  'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type','airline_sla_services.type')
            ->where('airline_sla.airport_id', $airport_id)
            ->where('airline_sla.airline_id', $airline_id)
            ->where('airline_sla_services.status', 'Active')
            ->where('airline_sla_services.type','Default')
            ->where(function ($query) {
                $query->where('airline_sla_services.turn_staff_req', '>', 0)
                    ->orWhere('airline_sla_services.dep_staff_req', '>', 0)
                    ->orWhere('airline_sla_services.arr_staff_req', '>', 0);
            });
        $sla = $sla->get();
        return view('partials.modals.satff_watch.view_flight_details', compact('sla', 'airport_name'));
    }

    public function viewFlightStaffDetails(Request $request)
    {
        $validated = $request->validate([
            'employee_id'   => 'required',
            'employee_name' => 'required',
            'department_id' => 'required',
            'date'          => 'required',
            'airport_id'    => 'required|exists:airports,id',
        ]);

        $employee_id   = $validated['employee_id'];
        $department_id = $validated['department_id'];
        $employee_name = $validated['employee_name'];
        $airport_id    = $validated['airport_id'];
        $date          = $validated['date'];
        $airport_name  = $request->airport_name;

        if (Carbon::hasFormat($date, 'd-M-Y')) {
            $startDate  = Carbon::createFromFormat('d-M-Y', $date)->format('Y-m-d') . ' 00:00:00';
            $endDate    = Carbon::createFromFormat('d-M-Y', $date)->format('Y-m-d') . ' 23:59:59';
        } else {
            $startDate  = $date . ' 00:00:00';
            $endDate    = $date . ' 23:59:59';
        }
        $date         = Carbon::parse($date)->format('Y-m-d');
        $roster = Roster::where('rosters.airport_id', $airport_id)
            ->whereDate('rosters.from', $date)
            ->whereDate('rosters.to', $date)
            ->select('rosters.id')
            ->first();

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $actualMinuts = RosterServiceClient::where('employee_id', $employee_id)
            ->whereBetween('time_in', [$startOfMonth, $endOfMonth])
            ->where('is_active', 1)
            ->select(DB::raw('SUM(TIMESTAMPDIFF(MINUTE, time_in, time_out)) AS total_difference_in_minutes'))
            ->value('total_difference_in_minutes');
        $employeeDetails = Employee::with('staffAirlineServices.airline')->where('id', $employee_id)->first();
        $groupedServices = $employeeDetails->staffAirlineServices->groupBy(function ($service) {
            return $service->airline ? $service->airline->id : null;
        });

        $rosterServices = RosterServiceClient::where('employee_id', $employee_id)->whereDate('date', $date)->where('is_active', 1)->get();
        $StartTime = $rosterServices->sortBy('time_in')->first()->time_in ?? null;
        $EndTime = $rosterServices->sortByDesc('time_out')->first()->time_out ?? null;
        $start = Carbon::parse($StartTime);
        $end = Carbon::parse($EndTime);
        $totalPeriodHours = $start->floatDiffInHours($end);
        $shiftHours = floor($totalPeriodHours);
        $shiftMinutes = round(($totalPeriodHours - $shiftHours) * 60);
        $shiftFormattedTime = ($shiftHours ? $shiftHours . ' hr ' : '') . ($shiftMinutes ? $shiftMinutes . ' min' : '');

        return view('partials.modals.satff_watch.view_flight_Staff_details', compact('groupedServices', 'actualMinuts', 'employeeDetails', 'employee_id', 'employee_name', 'airport_name', 'roster', 'airport_id', 'department_id', 'date', 'shiftFormattedTime'));
    }

    public function viewPlanningStaffDetails(Request $request)
    {

        $validated = $request->validate([
            'employee_id'   => 'required',
            'employee_name' => 'required',
            'department_id' => 'required',
            'date'          => 'required',
            'airport_id'    => 'required|exists:airports,id',
        ]);

        $employee_id   = $validated['employee_id'];
        $department_id = $validated['department_id'];
        $employee_name = $validated['employee_name'];
        $airport_id    = $validated['airport_id'];
        $date          = $validated['date'];
        $airport_name  = $request->airport_name;

        if (Carbon::hasFormat($date, 'd-M-Y')) {
            $startDate  = Carbon::createFromFormat('d-M-Y', $date)->format('Y-m-d') . ' 00:00:00';
            $endDate    = Carbon::createFromFormat('d-M-Y', $date)->format('Y-m-d') . ' 23:59:59';
        } else {
            $startDate  = $date . ' 00:00:00';
            $endDate    = $date . ' 23:59:59';
        }
        $date         = Carbon::parse($date)->format('Y-m-d');
        $roster = Roster::where('rosters.airport_id', $airport_id)
            ->whereDate('rosters.from', $date)
            ->whereDate('rosters.to', $date)
            ->select('rosters.id')
            ->first();

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $actualMinuts = StaffSequence::where('employee_id', $employee_id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->where('is_break', 0)
            ->where('is_travel', 0)
            ->where('is_active', 1)
            ->select(DB::raw('SUM(TIMESTAMPDIFF(MINUTE, sla_time_in, sla_time_out)) AS total_difference_in_minutes'))
            ->value('total_difference_in_minutes');
        $employeeDetails = Employee::with('staffAirlineServices.airline')->where('id', $employee_id)->first();
        $groupedServices = $employeeDetails->staffAirlineServices->groupBy(function ($service) {
            return $service->airline ? $service->airline->id : null;
        });

        $sequences = $this->employeePlanningService->GetSequences($employee_id, $date, $airport_id);
        $employeePlanningService =  $this->employeePlanningService;

        $StartTime = $sequences->sortBy('sla_time_in')->first()->sla_time_in ?? null;
        $EndTime = $sequences->sortByDesc('sla_time_out')->first()->sla_time_out ?? null;
        $totalPeriodHours = 0;
        $start = Carbon::parse($StartTime);
        $end = Carbon::parse($EndTime);
        $totalPeriodHours = $start->floatDiffInHours($end);

        $shiftHours = floor($totalPeriodHours);
        $shiftMinutes = round(($totalPeriodHours - $shiftHours) * 60);
        $shiftFormattedTime = ($shiftHours ? $shiftHours . ' hr ' : '') . ($shiftMinutes ? $shiftMinutes . ' min' : '');
        // dd($sequences);
        return view('partials.modals.staff_planning.view_staff_detail', compact('groupedServices', 'actualMinuts', 'employeeDetails', 'employee_id', 'employee_name', 'airport_name', 'roster', 'airport_id', 'department_id', 'date', 'sequences', 'employeePlanningService', 'shiftFormattedTime'));
    }

    public function getPlanningEmployeeShift(Request $request)
    {

        $validated = $request->validate([
            'employee_id' => 'required'
        ]);

        $employee_id  = $validated['employee_id'];

        $data = $this->employeePlanningService->GetCalendarData($employee_id);

        return $data;
    }

    public function getAirlineDetails(Request $request)
    {
        $validated = $request->validate([
            'airline_id' => 'required',
            'staff_id'   => 'required',
        ]);

        $airline_id  = $validated['airline_id'];
        $staff_id  = $request->staff_id;
        $airport_id  = $request->airport_id;

        $employee = Employee::where('user_id', $staff_id)->select('id')->first();

        $airline = Airline::where('id', $airline_id)->first();
        $sla = StaffAirlineSla::join('airline_sla', 'staff_airline_slas.service_id', '=', 'airline_sla.service_id')
            ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->where('staff_airline_slas.staff_id', $employee->id)
            ->where('staff_airline_slas.airline_id', $airline_id)
            ->where('staff_airline_slas.airport_id', $airport_id)
            ->select('airline_sla_services.abbr', 'staff_airline_slas.service_id')
            ->groupBy('staff_airline_slas.service_id', 'airline_sla_services.abbr')
            ->get();
        return view('partials.modals.satff_watch.view_airline_details', compact('sla', 'airline'));
    }
    // private function generateRegularOffDays($monthYear, $employee_id, $offDays)
    // {
    //     $startDate = Carbon::createFromFormat('Y-m', $monthYear)->startOfMonth();
    //     $endDate = Carbon::createFromFormat('Y-m', $monthYear)->endOfMonth();

    //     $regularOffDays = [];

    //     foreach ($offDays as $dayName) {
    //         $currentDay = $startDate->copy();

    //         while ($currentDay <= $endDate) {
    //             if ($currentDay->englishDayOfWeek === $dayName) {
    //                 $regularOffDays[] = [
    //                     'employee_id' => $employee_id,
    //                     'date' => $currentDay->format('Y-m-d'),
    //                     'is_off' => 1,
    //                     'is_leave' => 0,
    //                     'is_not_available' => 0,
    //                     'is_partially_available' => 0,
    //                     'created_at' => now(),
    //                     'updated_at' => now()
    //                 ];
    //             }
    //             $currentDay->addDay();
    //         }
    //     }

    //     return $regularOffDays;
    // }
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

    private function getEmployeeAvailability($employee_id, $month)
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
                'is_holiday' => 0,
                'off_reason' => null,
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
            Log::info($leave?->HRMleaveType?->title);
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

    public function getEmployeeShift(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required'
        ]);
        $employee_id  = $validated['employee_id'];
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth   = Carbon::now()->endOfMonth();

        $currentMonthYear = Carbon::now()->format('Y-m');
        $nextMonth = Carbon::now()->addMonth();
        $nextMonthYear = Carbon::now()->addMonth()->format('Y-m');

        $employeeOffDays = DB::table('employee_off_days')
            ->where('employee_id', $employee_id)
            ->value('off_days');

        $offDays = json_decode($employeeOffDays ?? '[]', true);

        $rosterDates = RosterServiceClient::where('employee_id', $employee_id)
            ->whereBetween('date', [
                Carbon::now()->startOfMonth()->format('Y-m-d'),
                Carbon::now()->addMonth()->endOfMonth()->format('Y-m-d')
            ])
            ->pluck('date')
            ->map(function ($date) {
                return Carbon::parse($date)->format('Y-m-d');
            })
            ->toArray();
        // Generate regular off days (excluding roster dates)
        $currentMonthRegularOffDays = $this->generateRegularOffDays($currentMonthYear, $employee_id);
        $nextMonthRegularOffDays = $this->generateRegularOffDays($nextMonthYear, $employee_id);
        // $currentMonthRegularOffDays = $this->generateRegularOffDays($currentMonthYear, $employee_id, $offDays);
        // $nextMonthRegularOffDays = $this->generateRegularOffDays($nextMonthYear, $employee_id, $offDays);

        // $employee_service_transactions = DB::table('employee_service_transections')
        //     ->where('employee_id', $employee_id)
        //     ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$currentMonthYear])
        //     ->where(function ($query) {
        //         $query->where('is_leave', '>', 0)
        //             ->orWhere('is_not_available', '>', 0)
        //             ->orWhere('is_partially_available', '>', 0);
        //     })
        //     ->get()
        //     ->toArray();

        // Sab data ko ek array me merge karo
        $employeeAvailability = $this->getEmployeeAvailability($employee_id, $startOfMonth);



        // dd($employee_service_transactions);

        // 5. Merge regular off days with special transactions
        $employee_service_transactions = array_merge(
            $employeeAvailability,
            $currentMonthRegularOffDays
        );

        // $employee_service_transactions_next = DB::table('employee_service_transections')
        //     ->where('employee_id', $employee_id)
        //     ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$nextMonthYear])
        //     ->where(function ($query) {
        //         $query->where('is_leave', '>', 0)
        //             ->orWhere('is_not_available', '>', 0)
        //             ->orWhere('is_partially_available', '>', 0);
        //     })
        //     ->get()
        //     ->toArray();

        $employeeAvailabilityNext = $this->getEmployeeAvailability($employee_id, $nextMonth);



        $employee_service_transactions_next = array_merge(
            $employeeAvailabilityNext,
            $nextMonthRegularOffDays
        );

        // $serviceMinutes = RosterServiceClient::where('employee_id', $employee_id)
        //     ->whereBetween('time_in', [$startOfMonth, $endOfMonth])
        //     ->select(
        //         DB::raw('DATE(time_in) as day, SUM(TIMESTAMPDIFF(MINUTE, time_in, time_out)) AS total_difference_in_minutes'),
        //         DB::raw('TIME_FORMAT(time_in, "%H:%i") as formatted_time_in'),
        //         DB::raw('TIME_FORMAT(time_out, "%H:%i") as formatted_time_out'),
        //     )
        //     ->groupBy(DB::raw('DATE(time_in),formatted_time_in, formatted_time_out'))
        //     ->where('is_active', 1)
        //     ->get();


        $firstMonthRosterService = RosterServiceClient::where('employee_id', $employee_id)
            ->whereBetween('time_in', [$startOfMonth, $endOfMonth])
            ->where('is_active', 1)
            ->where('is_break', 0)
            ->get();


        $firstMonthRosterEventQuery = RosterServiceEvent::select(
            'roster_service_events.id as event_id',
            'roster_service_events.roster_id',
            'roster_service_events.employee_id',
            'roster_service_events.abbr',
            'roster_service_events.type',
            'roster_service_events.sla_time_in',
            'roster_service_events.sla_time_out',
            'roster_service_events.time_in',
            'roster_service_events.time_out',
            'roster_service_events.terminal_name',
            DB::raw('(
                 SELECT employee_id
                 FROM roster_service_employee
                 WHERE roster_service_employee.roster_id = roster_service_events.roster_id
                 AND roster_service_employee.employee_id IS NOT NULL
                LIMIT 1
        ) as linked_employee_id')
        )->whereBetween('time_in', [$startOfMonth, $endOfMonth])
            ->where('roster_service_events.employee_id', $employee_id)
            ->orderBy('roster_service_events.time_in')
            ->get();

        $FirstMonthMergedData = $firstMonthRosterService->concat($firstMonthRosterEventQuery);

        $FirstMonthGroupedData = $FirstMonthMergedData->groupBy(function ($item) {
            return $item->time_in ? date('Y-m-d', strtotime($item->time_in)) : ($item->date ? date('Y-m-d', strtotime($item->date)) : null);
        });


        $FirstLastPerDay = $FirstMonthGroupedData->map(function ($dayItems, $day) {
            $validItems = $dayItems->filter(function ($item) {
                return !empty($item->time_in) && !empty($item->time_out);
            });

            if ($validItems->isEmpty()) {
                return null;
            }

            $firstTimeIn = $validItems->min('time_in');
            $lastTimeOut = $validItems->max('time_out');

            $totalSeconds = $validItems->sum(function ($item) {
                return strtotime($item->time_out) - strtotime($item->time_in);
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




        //     $firstLastPerDay = RosterServiceClient::where('employee_id', $employee_id)
        //         ->whereBetween('time_in', [$startOfMonth, $endOfMonth])
        //         ->where('is_active', 1)
        //         ->selectRaw('
        //     DATE(time_in) as day,
        //     TIME_FORMAT(MIN(time_in), "%H:%i") as first_sla_time_in,
        //     TIME_FORMAT(MAX(time_out), "%H:%i") as last_sla_time_out,
        //     SEC_TO_TIME(SUM(TIMESTAMPDIFF(SECOND, time_in, time_out))) as total_duty_time,
        //     SUM(TIMESTAMPDIFF(MINUTE, time_in, time_out)) as total_minutes
        // ')
        //         ->groupBy(DB::raw('DATE(time_in)'))
        //         ->get()
        //         ->map(function ($item) {
        //             // Format duty hours
        //             $totalMinutes = $item->total_minutes;
        //             $hours = floor($totalMinutes / 60);
        //             $minutes = $totalMinutes % 60;

        //             $item->duty_hours = ($hours ? $hours . 'h ' : '') . ($minutes ? $minutes . 'min' : '');
        //             return $item;
        //         });



        $currentDate = Carbon::now();
        $startOfNextMonth = $currentDate->copy()->addMonthNoOverflow()->startOfMonth();
        $endOfNextMonth = $currentDate->copy()->addMonthNoOverflow()->endOfMonth();

        // $serviceMinutesNextMounth = RosterServiceClient::where('employee_id', $employee_id)
        //     ->whereBetween('time_in', [$startOfNextMonth, $endOfNextMonth])
        //     ->select(DB::raw('DATE(time_in) as day, SUM(TIMESTAMPDIFF(MINUTE, time_in, time_out)) AS total_difference_in_minutes'))
        //     ->groupBy(DB::raw('DATE(time_in)'))
        //     ->where('is_active', 1)
        //     ->get();
        // $firstLastPerDayNextMont = RosterServiceClient::where('employee_id', $employee_id)
        //     ->whereBetween('time_in', [$startOfNextMonth, $endOfNextMonth])
        //     ->where('is_active', 1)
        //     ->selectRaw('
        //          DATE(time_in) as day,
        //          TIME_FORMAT(MIN(time_in), "%H:%i") as first_sla_time_in,
        //          TIME_FORMAT(MAX(time_out), "%H:%i") as last_sla_time_out,
        //          SEC_TO_TIME(SUM(TIMESTAMPDIFF(SECOND, time_in, time_out))) as total_duty_time,
        //         SUM(TIMESTAMPDIFF(MINUTE, time_in, time_out)) as total_minutes
        //        ')
        //     ->groupBy(DB::raw('DATE(time_in)'))
        //     ->get()
        //     ->map(function ($item) {
        //         // Format duty hours
        //         $totalMinutes = $item->total_minutes;
        //         $hours = floor($totalMinutes / 60);
        //         $minutes = $totalMinutes % 60;

        //         $item->duty_hours = ($hours ? $hours . 'h ' : '') . ($minutes ? $minutes . 'min' : '');
        //         return $item;
        //     });


        $SecondMonthRosterService = RosterServiceClient::where('employee_id', $employee_id)
            ->whereBetween('time_in', [$startOfNextMonth, $endOfNextMonth])
            ->where('is_active', 1)
            ->where('is_break', 0)
            ->get();


        $SecondMonthRosterEventQuery = RosterServiceEvent::select(
            'roster_service_events.id as event_id',
            'roster_service_events.roster_id',
            'roster_service_events.employee_id',
            'roster_service_events.abbr',
            'roster_service_events.type',
            'roster_service_events.sla_time_in',
            'roster_service_events.sla_time_out',
            'roster_service_events.time_in',
            'roster_service_events.time_out',
            'roster_service_events.terminal_name',
            DB::raw('(
                 SELECT employee_id
                 FROM roster_service_employee
                 WHERE roster_service_employee.roster_id = roster_service_events.roster_id
                 AND roster_service_employee.employee_id IS NOT NULL
                LIMIT 1
        ) as linked_employee_id')
        )->whereBetween('time_in', [$startOfNextMonth, $endOfNextMonth])
            ->where('roster_service_events.employee_id', $employee_id)
            ->orderBy('roster_service_events.time_in')
            ->get();

        $SecondMonthMergedData = $SecondMonthRosterService->concat($SecondMonthRosterEventQuery);

        $SecondMonthGroupedData = $SecondMonthMergedData->groupBy(function ($item) {
            return $item->time_in ? date('Y-m-d', strtotime($item->time_in)) : ($item->date ? date('Y-m-d', strtotime($item->date)) : null);
        });


        $SecondLastPerDay = $SecondMonthGroupedData->map(function ($dayItems, $day) {
            $validItems = $dayItems->filter(function ($item) {
                return !empty($item->time_in) && !empty($item->time_out);
            });

            if ($validItems->isEmpty()) {
                return null;
            }

            $firstTimeIn = $validItems->min('time_in');
            $lastTimeOut = $validItems->max('time_out');

            $totalSeconds = $validItems->sum(function ($item) {
                return strtotime($item->time_out) - strtotime($item->time_in);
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




        $data = ['emmployee_service_trisections' => $employee_service_transactions, 'emmployee_service_trisections_next' => $employee_service_transactions_next, 'serviceMinutes' => $FirstLastPerDay, 'serviceMinutesNextMounth' => $SecondLastPerDay];
        return $data;
    }

    public function getSequenceTimelineData(Request $request)
    {
        $startDate              = Carbon::parse($request->get('start_date'));
        $endDate                = Carbon::parse($request->get('end_date'));
        $startDateOnly          = Carbon::parse($request->get('start_date'))->toDateString();
        $endDateOnly            = Carbon::parse($request->get('end_date'))->toDateString();
        // dd($startDate,$endDate,$startDateOnly,$endDateOnly);
        $jsonData               = [];
        $airport_id             = $request->get('airport');
        $airline_id             = $request->get('airline');
        $rosterSetting = RosterSetting::where('airport_id', $airport_id)->first();
        $newStart = $startDate->copy()->startOfDay(); // sets time to 00:00:00
        $newEnd   = $endDate->copy()->endOfDay();
        $department             = $request->group_id;
        $hiddenPosition = (isset($rosterSetting) && isset($rosterSetting?->hidden_positions)) ? json_decode($rosterSetting?->hidden_positions) : [];
        $employeesQuery = Employee::where('airport_id', $airport_id)->when(isset($hiddenPosition) && !empty($hiddenPosition), function ($query) use ($hiddenPosition) {
            return $query->whereNotIn('designation_id', $hiddenPosition);
        });
        $department_type = $rosterSetting->department_type ?? null;
        $employeeSLAs = [];   // sets time to 23:59:59
        // dd($startDate,$newStart,$endDate,$newEnd);

        if (!is_null($department) && !empty($department) && $department_type == "by_staff") {
            $employeesQuery->whereIn('department_id', $department);
            $employeesIds = $employeesQuery->pluck('id')->toArray();
            $employeeSLAs = StaffAirlineSla::where('airport_id', $airport_id)
                ->whereIn('staff_id', $employeesIds)
                ->get()
                ->groupBy('airline_id')
                ->map(function ($items) {
                    return $items->pluck('service_id')->unique()->values();
                })
                ->toArray();
        } else if (!is_null($department) && !empty($department) && $department_type == "by_sla") {
            $employeeSLAs = Service::whereIn('department_id', $department)
                ->pluck('id')
                ->unique()
                ->map(fn($id) => (string) $id) // 🔥 cast to string
                ->toArray();
        }


        $start_datetime         = [(string)$newStart->year, $newStart->month - 1, (string)$newStart->day, (string)$newStart->hour, $newStart->minute, 0];
        $unassigned_end_datetime           = [(string)$newEnd->year, $newEnd->month - 1, (string)$newEnd->day, 23, $newEnd->minute, 0];

        if ((empty($employeeSLAs) || $employeeSLAs === [null]) && !empty($department)) {
            $sequences = StaffSequence::with(['employee'])->where('is_active', 1)
                ->where('airport_id', $airport_id)
                ->where('shift_type', 1)
                ->whereNotNull('employee_id')
                ->whereHas('employee', function ($q) use ($department) {
                    return $q->whereIn('department_id', $department);
                })
                ->whereNotNull('row')
                ->whereBetween('date', [$startDateOnly, $endDateOnly])
                ->orderBy('row')
                ->get();;
            $events  = collect();
        } else {
            $sequences = StaffSequence::with(['employee'])->where('is_active', 1)
                ->where('airport_id', $airport_id)
                ->when(!empty($airline_id), function ($query) use ($airline_id) {
                    return $query->whereIn('airline_id', $airline_id);
                })
                ->whereNotNull('row')
                ->whereBetween('date', [$startDateOnly, $endDateOnly])
                ->orderBy('row')
                ->get();


            if (!empty($employeeSLAs) && $department_type == "by_sla") {
                $sequences = $sequences->filter(function ($sla) use ($employeeSLAs, $department) {
                    if ($sla->shift_type == 1) {
                        return in_array($sla->employee?->department_id, $department);
                    } else {
                        return in_array($sla->slaService?->airlineSla?->service_id, $employeeSLAs);
                    }
                });
            } else if (!empty($employeeSLAs) && $department_type == "by_staff") {
                $sequences = $sequences->filter(function ($sla) use ($employeeSLAs, $department) {
                    if ($sla->shift_type == 1) {
                        return in_array($sla->employee?->department_id, $department);
                    } else {
                        $airlineId = $sla->airline_id;
                        $serviceId = $sla->slaService?->airlineSla?->service_id;

                        return isset($employeeSLAs[$airlineId]) && in_array($serviceId, $employeeSLAs[$airlineId]);
                    }
                });
            }

            $rows = $sequences->pluck('row')->toArray();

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
                ->where('staff_planning_events.airport_id', $airport_id)
                ->whereBetween('staff_planning_events.date', [$startDateOnly, $endDateOnly])
                ->whereIn('row', $rows)
                ->orderBy('staff_planning_events.row')
                ->get();
        }


        $roster_services = $sequences->concat($events)->sortBy('row')->values();

        $AllEmployeeBreaks = $roster_services->whereNotNull('employee_id')->where('is_break', 1)->select('employee_id', 'sla_time_in', 'sla_time_out')->toArray();
        $groupedByEmployee = array_reduce($AllEmployeeBreaks, function ($result, $item) {
            $employeeId = $item['employee_id'];

            if (!isset($result[$employeeId])) {
                $result[$employeeId] = [];
            }

            $result[$employeeId] = [
                'sla_time_in' => $item['sla_time_in'],
                'sla_time_out' => $item['sla_time_out']
            ];

            return $result;
        }, []);

        // dd($groupedByEmployee);
        $airportId      = Airport::where('id', $airport_id)->first();
        $airport_name   = $airportId->iata_code ?? $airportId->icao_code ?? "-";
        $colorMap = [];
        if ($roster_services) {
            $i = 0;
            $lastEmpId = null;
            $encryptedMap = [];
            foreach ($roster_services as $roster_service) {
                $tooltipIconDetail = '';
                $dataAttr = '';
                $iconClass = '';
                $isEvent = 0;
                $isGracePeriod = isset($roster_service->type) && $roster_service->type == 'reporting_period';
                $isReleasePeriod = isset($roster_service->type) && $roster_service->type == 'Release_period';
                if ($isGracePeriod || $isReleasePeriod) {
                    if ($roster_service->employee_id) {
                        $row_id = $roster_service->employee_id;
                        $employee         = Employee::where('id', $roster_service->employee_id)->first();
                        $airport      = Airport::where('id', $employee->airport_id)->select('iata_code', 'icao_code')->first();
                        $airportname = $airport->iata_code ?? $airport->icao_code ?? "-";
                        $employee_name  = $airportname . " | " . $employee->first_name . ' ' . $employee->last_name;
                        if (!isset($encryptedMap[$roster_service->employee_id])) {
                            $encryptedMap[$roster_service->employee_id] = Crypt::encrypt($roster_service->employee_id);
                        }
                        $encryptedEmployeeId = $encryptedMap[$roster_service->employee_id];
                        $employee_link = "<a  target='_blank' href='" . route('hr.profile.user', ["id" => $encryptedEmployeeId, "source" => 'service_tab']) . "'>
                                <i class='fa fa-user'></i>
                                </a>";
                        $line_type = 'item-employee';
                    } else {
                        $row_id = $roster_service->row;
                        $employee_name = 'Line ' . $roster_service->row;
                        $employee_link = '';
                        $line_type = 'item-line';
                    }

                    $carbonDateIn         = Carbon::parse($roster_service->sla_time_in);
                    $carbonDateOut        = Carbon::parse($roster_service->sla_time_out);
                    $flight_start         = Carbon::parse($carbonDateIn);
                    $flight_start         = Carbon::parse($flight_start)->addSeconds(45);
                    $flight_end           = Carbon::parse($carbonDateOut);
                    $flight_end           = Carbon::parse($flight_end)->subSeconds(45);
                    [$flight_start, $flight_end] = $this->calculateAdjustedFlightTimes($roster_services, $roster_service);

                    $abbr = 'RT';
                    $isEvent = 1;
                    $department_id  = 0;
                    $airline_id    = $roster_service?->airline_id ?? 0;
                    $flight_id = $roster_service->flight_id;
                    $context = 'context-menu-one';
                    $display  = $this->ExtraBars($abbr);
                    $isEmployee = 0;

                    $group = "<span class='tooltip-wrapper' tabindex='0'>"
                        . "<span data-id='{$row_id}' data-uname='{$employee_name}' class='color-green context-menu-two {$line_type}'>{$employee_name}</span>"
                        . "{$employee_link}"
                        . "<button data-id='{$row_id}' data-associate='{$line_type}' data-airport_id='{$roster_service->airport_id}' data-date='{$roster_service->date}' class='tooltip-trigger api-line-data-get'>i</button>"
                        . "</span>";

                    $jsonData[] = [
                        'start_date' => [(string)$flight_start->year, $flight_start->month - 1, (string)$flight_start->day, (string)$flight_start->hour, $flight_start->minute, 0],
                        'end_date'   => [(string)$flight_end->year, $flight_end->month - 1, (string)$flight_end->day, (string)$flight_end->hour, $flight_end->minute, 0],
                        "group"         => $group,
                        'className'  => $abbr,
                        // 'content'    => "<div id='{$roster_service->row}'  data-employee_id='{$roster_service->employee_id}'  data-name='{$employee_name}' data-employee='{$isEmployee}' data-staff_sequences='{$roster_service->id}' data-department_id='{$department_id}' data-is_break='{$roster_service->is_break}' data-is_training='{$roster_service->is_training}' data-is_terminal='{$roster_service->is_travel}' data-airline_id='{$airline_id}' data-flight_id='{$flight_id}' associate='{$line_type}' onclick='openModal(this)' class='row fw-flight-item {$context}'>{$display}</div>"
                        'content'    => "<div id='{$roster_service->row}'  data-employee_id='{$roster_service->employee_id}'  data-name='{$employee_name}' data-employee='{$isEmployee}' data-staff_sequences='{$roster_service->id}' data-department_id='{$department_id}' data-is_break='{$roster_service->is_break}' data-is_training='{$roster_service->is_training}' data-is_duplicate='{$roster_service->is_duplicate}' data-is_event='{$isEvent}' data-is_reporting='{$isEvent}'  data-is_terminal='{$roster_service->is_travel}' data-airline_id='{$airline_id}' data-flight_id='{$flight_id}' associate='{$line_type}' data-is_assigned='true' onclick='openModal(this)' class='row fw-flight-item {$context}'>{$display}</div>"
                    ];
                    continue;
                } else if ($roster_service->employee_id) {
                    if ($roster_service->employee_id !== $lastEmpId) {
                        $i++;
                        $numb = $i;
                        $lastEmpId = $roster_service->employee_id;
                    }
                    $employee         = Employee::where('id', $roster_service->employee_id)->first();
                    // $employee_name    = $employee->first_name . ' ' . $employee->last_name . ' ' . '(' . $roster_service->shift->shift_name . ')' . ' ' . $employee->work_type;
                    $airport      = Airport::where('id', $employee->airport_id)->select('iata_code', 'icao_code')->first();
                    $airportname = $airport->iata_code ?? $airport->icao_code ?? "-";
                    $employee_name  = $airportname . " | " . $employee->first_name . ' ' . $employee->last_name;
                    $employee_weekly = $employee->max_hours ? ($employee->max_hours / 4) : 0;
                    $employee_monthly = $employee->max_hours ? $employee->max_hours : 0;

                    $department_id  = $employee->department_id ?? 0;
                    $breakTimeIn = 0;
                    $breakTimeOut = 0;
                    $break_time = 0;
                    if (isset($groupedByEmployee[$roster_service->employee_id])) {
                        $breakTimeIn =  $groupedByEmployee[$roster_service->employee_id]['sla_time_in'] ? Carbon::parse($groupedByEmployee[$roster_service->employee_id]['sla_time_in']) : 0;
                        $breakTimeOut = $groupedByEmployee[$roster_service->employee_id]['sla_time_out'] ? Carbon::parse($groupedByEmployee[$roster_service->employee_id]['sla_time_out']) : 0;
                        $break_time = $breakTimeIn->diffInMinutes($breakTimeOut);
                    }
                } else {
                    $department_id  = 0;
                    $employee_name  = 'Line ' . $roster_service->row;
                }

                $service              = $roster_service->slaService;
                $roster_flight        = $roster_service->flight;
                $roster_terminal       = $roster_service->terminal_name;
                $carbonDateIn         = Carbon::parse($roster_service->sla_time_in);
                $carbonDateOut        = Carbon::parse($roster_service->sla_time_out);
                $flight_start         = Carbon::parse($carbonDateIn);
                $flight_start         = Carbon::parse($flight_start)->addSeconds(45);
                $flight_end           = Carbon::parse($carbonDateOut);
                $flight_end           = Carbon::parse($flight_end)->subSeconds(45);
                $displayArrivalTime   = Carbon::parse($roster_service->sla_time_in ?? 0)->format('H:i');
                $displayDepartureTime = Carbon::parse($roster_service->sla_time_out ?? 0)->format('H:i');
                $minutesDifference    = $carbonDateIn->diffInMinutes($carbonDateOut);
                $displayStdSta        = "";
                $service_type         = '';

                [$flight_start, $flight_end] = $this->calculateAdjustedFlightTimes($roster_services, $roster_service);

                if ($roster_service->dep_service > 0) {
                    $displayStdSta  = "<b>{$displayArrivalTime}" . ' - ' . "{$displayDepartureTime}</b>";
                    $service_type   = 'D';
                } elseif ($roster_service->arr_service > 0) {
                    $service_type   = 'A';
                    $displayStdSta  = "<b>{$displayArrivalTime}" . ' - ' . "{$displayDepartureTime}</b>";
                } elseif ($roster_service->turn_around_service > 0) {
                    $service_type   = 'T';
                    $displayStdSta  = "<b>{$displayArrivalTime}" . ' - ' . "{$displayDepartureTime}</b>";
                }
                $flight_info   = $roster_flight->flight_info ?? '';
                $aircraft_type = $roster_flight->aircraftType->icao ?? '';
                $is_initial_grace = $roster_service->is_initial_grace ?? 0;
                $is_end_grace  = $roster_service->is_end_grace ?? 0;
                if ($roster_service->is_break || $roster_service->is_travel) {
                    $abbr = $roster_service->is_break ?? $roster_service->is_travel ? 'BREAK' : 'TRAVEL';
                    // $color = $roster_service->is_break ?? $roster_service->is_travel ? '#b52950' : '#b56a29';
                    // $abbr          = 'WOUT';
                } else if ($is_initial_grace || $is_end_grace) {
                    $abbr = 'RT';
                } else {
                    $abbr = $service->abbr ?? '';
                    $color = $service->airlineSla->services->color ?? '';
                }
                $previousSla = $this->findNextSla($roster_services, $roster_service);

                $terminal_name = $roster_terminal ?? '';
                $is_break      = $roster_service->is_break ?? 0;
                $is_training = $roster_service->is_training ?? 0;
                $is_travel     = $roster_service->is_travel ?? 0;
                $shift_type    = $roster_service->shift_type ?? 0;

                $airline_id    = $roster_service?->airline_id ?? 0;

                $grace = null;
                if ($is_initial_grace || $is_end_grace) {
                    $grace = ['is_initial_grace' => $is_initial_grace, 'is_end_grace' => $is_end_grace];
                }
                $infoData = null;
                if ($shift_type) {
                    $abbr = $roster_service->shift_name;
                    $displayStdSta  = "<b>{$displayArrivalTime}" . ' - ' . "{$displayDepartureTime}</b>";
                }

                $infoData = [
                    'time_in' => $carbonDateIn,
                    'time_out' => $carbonDateOut,
                ];


                $employee_link = '';

                if ($is_break) {
                    $abbr = 'Break';
                }
                if ($is_travel) {
                    $terminalBefore = $roster_service->terminal_name ?? '';
                    // $terminalAfter = $previousSla->terminal_name ?? '';
                    $displayStdSta = $terminalBefore;
                }
                if (isset($flight_info) && $flight_info != '') {
                    $staff_sequence = true;
                    $display  = $this->sequenceSlaBars($flight_info, $abbr, $service_type, $displayStdSta, $aircraft_type, $minutesDifference, $terminal_name, $condition_name = '', $timeline_range ?? 0, $is_break ?? 0, $is_travel ?? 0, $is_info ?? 0, $total_time ?? 0, $total_gap ?? 0, $total_working_Hours ?? 0, $infoData, $staff_sequence, $grace, $is_training ?? 0);
                } elseif ($shift_type) {
                    $department = $employee?->department?->abbr ? $employee?->department?->abbr : null;
                    $employeeAirport = $employee?->airport?->iata_code ? $employee?->airport?->iata_code : null;
                    $display  = $this->ExtraBars($abbr, $displayStdSta, $department, $employeeAirport);
                    $abbr     = 'OFFICEDUTY';
                } elseif ($is_break || $is_travel) {
                    $display  = $this->ExtraBars($abbr, $displayStdSta);
                } else {
                    $abbr    = 'bg-none';
                    $display = '';
                }

                if ($roster_service->employee_id) {
                    if (!isset($encryptedMap[$roster_service->employee_id])) {
                        $encryptedMap[$roster_service->employee_id] = Crypt::encrypt($roster_service->employee_id);
                    }
                    $encryptedEmployeeId = $encryptedMap[$roster_service->employee_id];
                } else {
                    $encryptedEmployeeId = null;
                }

                if ($roster_service->employee_id != 0 && $roster_service->employee_id != '') {

                    $context = 'context-menu-three';
                    $isEmployee = 1;
                    $row_id = $roster_service->employee_id;
                    $emp_id = $roster_service->employee_id;
                    $line_type = 'item-employee';
                    $employee_link = "<a  target='_blank' href='" . route('hr.profile.user', ["id" => $encryptedEmployeeId, "source" => 'service_tab']) . "'>
                                <i class='fa fa-user'></i>
                                </a>";
                } else {
                    $isEmployee = 0;
                    $row_id = $roster_service->row;
                    $emp_id = null;
                    $line_type = 'item-line';
                    $context = 'context-menu-one';
                }
                // $abbr = strtolower($abbr);
                // $className = 'bg-' . $abbr;
                // $bgColor = $color;
                // $colorMap[$className] = $bgColor;

                // $flight_end = $flight_end->copy()->subMinutes(5);
                $total_time = $total_time ?? 0;
                $total_gap = $total_gap ?? 0;
                $total_working_Hours = $total_working_Hours ?? 0;
                $flight_id = $roster_service->flight_id;
                if ($roster_service->row == 498 && $roster_service->employee_id == null) {
                    $employee_name = $abbr;
                }
                // $group = `"<span class='tooltip-wrapper' tabindex='0'>
                //             <span data-id='{$row_id}' data-uname='{$employee_name}'  class='color-green context-menu-two {$line_type}' >{$employee_name} </span>
                //                 {$employee_link}
                //                 <button data-id='{$row_id}' data-associate='{$line_type}' data-airport_id='{$roster_service->airport_id}' data-date='{$roster_service->date}' class='tooltip-trigger api-line-data-get'>i</button>

                //             </span>
                //             "`;
                if ($roster_service->row ==  498 && $roster_service->employee_id == null) {
                    $group = "<span class='tooltip-wrapper' tabindex='0'>"
                        . "<span data-id='{$row_id}' data-uname='{$employee_name}' class='color-green context-menu-two {$line_type}'>{$employee_name}</span>"
                        . "{$employee_link}"
                        . "</span>";
                } else {
                    $group = "<span class='tooltip-wrapper' tabindex='0'>"
                        . "<span data-id='{$row_id}' data-uname='{$employee_name}' class='color-green context-menu-two {$line_type}'>{$employee_name}</span>"
                        . "{$employee_link}"
                        . "<button data-id='{$row_id}' data-associate='{$line_type}' data-airport_id='{$roster_service->airport_id}' data-date='{$roster_service->date}' class='tooltip-trigger api-line-data-get'>i</button>"
                        . "</span>";
                }

                $jsonData[] = [
                    'start_date' => [(string)$flight_start->year, $flight_start->month - 1, (string)$flight_start->day, (string)$flight_start->hour, $flight_start->minute, 0],
                    'end_date'   => [(string)$flight_end->year, $flight_end->month - 1, (string)$flight_end->day, (string)$flight_end->hour, $flight_end->minute, 0],
                    // "group"      => "<span data-id='{$row_id}' data-uname='{$employee_name}' class='color-green context-menu-two {$line_type}' >{$employee_name}</span>",
                    "group"         => $group,
                    // "group"         => "<span class='tooltip-wrapper' tabindex='0'>
                    // <span data-id='{$row_id}' data-uname='{$employee_name}' class='color-green context-menu-two {$line_type}' >{$employee_name}</span>
                    // ",

                    'className'  => !$roster_service->is_training ? $abbr : "trainingSLA",
                    'content'    => "<div id='{$roster_service->row}'   data-employee_id='{$roster_service->employee_id}'  data-name='{$employee_name}' data-employee='{$isEmployee}' data-staff_sequences='{$roster_service->id}' data-department_id='{$department_id}' data-is_break='{$roster_service->is_break}' data-is_event='{$isEvent}' data-is_training='{$roster_service->is_training}' data-is_duplicate='{$roster_service->is_duplicate}'  data-is_terminal='{$roster_service->is_travel}' data-airline_id='{$airline_id}' data-flight_id='{$flight_id}' associate='{$line_type}' data-shift_type='{$shift_type}' data-is_assigned='true' onclick='openModal(this)' class='row fw-flight-item {$context}'>{$display}</div>"
                ];
            }
        }


        // $employees      = Employee::with(['leaves', 'notAvailable'])
        //     ->wherehas('user', function ($query) use ($airport_id) {
        //         $query->where('airport_id', $airport_id);
        //     })
        //     ->where('is_active', 1)
        //     ->get();
        // $query = StaffSequence::with(['slaService.airlineSla'])
        //     ->where('airport_id', $airportId)
        //     ->whereBetween('date', [$startDateOnly, $endDateOnly])
        //     ->whereNotNull('sla_id')
        //     ->whereNotNull('row')
        //     ->whereNotIn('row', [300, 499, 495, 494, 493, 492, 491, 497, 496, 498, 490]);
        // // ->distinct('row');

        // $requiredRowCount = $query->distinct('row')->count('row');
        // $requiredRowCount = $requiredRowCount;

        // $rawRows = $query->get();
        // $groupedRows = $rawRows->groupBy('row');
        // $slaWithAirlines = $rawRows->map(function ($row) {
        //     return [
        //         'service_id' => optional(optional($row->slaService)->airlineSla)->service_id ?? null,
        //         'airline_id' => optional(optional($row->slaService)->airlineSla)->airline_id ?? null,
        //     ];
        // })
        //     ->filter(function ($item) {
        //         // Remove items that have no service_id or airline_id
        //         return !is_null($item['service_id']) && !is_null($item['airline_id']);
        //     })
        //     ->unique(function ($item) {
        //         return $item['service_id'] . '-' . $item['airline_id'];
        //     })
        //     ->values();
        $excludedNames = ['Ammar Ahmad', 'Ejaz Khan', 'Waqar Ahmad'];
        $assignedEmpIds = RosterServiceClient::where('date', $newStart)
            ->where('airport_id', $airportId)
            ->whereNotNull('employee_id')
            ->pluck('employee_id')
            ->unique()
            ->values()
            ->toArray();
        $employees = Employee::with(['approvedLeaves', 'notAvailable', 'staffAirports', 'offDays', 'staffAirlineServices'])
            ->where('airport_id', $airport_id)
            ->where('is_active', 1)
            ->whereNotIn('id', $assignedEmpIds)
            ->whereNotIn('name', $excludedNames)
            ->when(isset($hiddenPosition) && !empty($hiddenPosition), function ($query) use ($hiddenPosition) {
                return $query->whereNotIn('designation_id', $hiddenPosition);
            })
            // ->whereHas('staffAirlineServices')
            ->orderBy('name');
        if (!is_null($request->group_id) && !empty($request->group_id)) {
            $employees->whereIn('department_id', $request->group_id);
        }
        $employees = $employees->get();
        // $availableEmployees = $employees->filter(function ($employee) use ($airportId, $slaWithAirlines) {
        //     foreach ($slaWithAirlines as $service) {
        //         if (
        //             $employee->staffAirlineServices
        //             ->where('airport_id', $airportId)
        //             ->where('airline_id', $service['airline_id'])
        //             ->where('service_id', $service['service_id'])
        //             ->isNotEmpty()
        //         ) {
        //             return true; // found at least one matching service
        //         }
        //     }
        //     return false;
        // });
        $a = 0;
        // dd($availableEmployees,$employees,$slaWithAirlines);
        foreach ($employees  as $key => $employee) {
            $employee_name  = $employee->first_name . ' ' . $employee->last_name;
            $department_id  = $employee->department_id ?? 0;
            $department = $employee->department->abbr ?? '';
            $employeeAirport = $employee->airport->iata_code ?? '';
            $is_unassigned  = true;
            $employeeId = $employee->id;
            $roster_services = StaffSequence::where('is_active', 1)
                ->where('airport_id', $airport_id)
                ->where('employee_id', $employee->id)
                ->whereBetween('date', [$startDateOnly, $endDateOnly])
                ->orderBy('row')
                ->get();

            if ($employee->employeeOffDays) {
                [$offDayData, $is_unassigned] = $this->employeeAvailabilityService->employeeOffDay(
                    $employee,
                    $startDate,
                    $endDate,
                    $employeeId,
                    $employee_name,
                    $airport_name,
                    $department_id,
                    $is_unassigned,
                    $airport_id,
                    $department,
                );
                $jsonData = array_merge($jsonData, $offDayData);
            }
            // Process leaves
            if ($employee->approvedLeaves->count() > 0) {
                [$leaveData, $is_unassigned] = $this->employeeAvailabilityService->employeeLeave(
                    $employee,
                    $startDate,
                    $endDate,
                    $employeeId,
                    $employee_name,
                    $airport_name,
                    $department_id,
                    $is_unassigned,
                    $airport_id,
                    $department,
                );
                $jsonData = array_merge($jsonData, $leaveData);
            }



            if ($employee->notAvailable->count() > 0) {
                list($naData, $is_unassigned) = $this->employeeAvailabilityService->employeeNotAvailable(
                    $employee,
                    $startDate,
                    $endDate,
                    $employeeId,
                    $employee_name,
                    $airport_name,
                    $department_id,
                    $is_unassigned,
                    $airport_id,
                    $department,
                );

                $jsonData = array_merge($jsonData, $naData);
            }

            if ($is_unassigned === true) {
                if (isset($roster_services) && $roster_services->count() == 0) {
                    $conut = $a + 1;
                    $employee_weekly = $employee->max_hours ? ($employee->max_hours / 4) : 0;
                    $employee_monthly = $employee->max_hours ? $employee->max_hours : 0;
                    $jsonData[] = [
                        'start_date'    => $start_datetime,
                        'end_date'      => $unassigned_end_datetime,
                        "group"         => "<span class='tooltip-wrapper' tabindex='0'>
                            <span data-uname='{$employee_name}' data-id='{$employee->id}' class='color-green item-employee' >{$conut} {$employee_name}</span>

                                <a class='view-trigger' target='_blank' href='" . route('hr.profile.user', ["id" => Crypt::encrypt($employeeId), "source" => 'service_tab']) . "'>
                                <i class='fa fa-user'></i>
                                </a>
                                <button data-id='{$employee->id}' data-airport_id='{$airport_id}' data-date='{$newStart}'  class='tooltip-trigger un-employee-modal'>i</button>

                            </span>
                            ",
                        'className'     => "unassigned",
                        'content'       => "<div id='0'  data-employee_id='{$employee->id}'  data-name='{$employee_name}' data-employee='1' data-staff_sequences='0' data-add_line='1' data-department_id='{$department_id}' data-is_assigned='false' class='row fw-flight-item context-menu-three' onclick='openModal(this)'><div class='col-12 flightStandard'>{$employeeAirport} - {$department}<span class='staff_watch_box_center_100'>Unassigned</span></div></div>"
                    ];
                    $a++;
                }
            }
        }
        // $css = '';
        // foreach ($colorMap as $class => $color) {
        //     $css .= ".{$class} {background-color: {$color} !important; color: white !important; border: 1px solid {$color} !important;}\n";
        // }

        $response['start_visible_period']       = $startDate;
        $response['end_visible_period']         = $endDate;
        $response['jsonData']                   = $jsonData;
        $response['flights']                    = [];
        // $response['colorMap']                   = $colorMap ?? 'bg-#0a8566';
        // $response['styles']                     = $css;

        $response['success']                    = true;

        return response()->json($response);
    }

    private function addGracePeriodsToServices($services, $serviceChecks = [], $graceType, $defaultGraceDuration = 0, $skipRows = [498])
    {
        $result = collect();

        // Group by row
        $groupedByRow = $services->groupBy('row');

        foreach ($groupedByRow as $row => $rowServices) {
            // Add original services
            $result = $result->merge($rowServices);

            // Skip grace periods for specified rows
            if (in_array($row, $skipRows)) {
                continue;
            }

            // Get first and last service for the row
            $firstService = $rowServices->sortBy('sla_time_in')->first();
            $lastService = $rowServices->sortByDesc('sla_time_out')->first();

            // For duty-based grace (add to all rows)
            if ($graceType === 'start_of_duty' || $graceType === 'end_of_duty') {
                if ($graceType === 'start_of_duty' && $firstService) {
                    $initialGrace = $this->createGracePeriodObject($firstService, 'initial', $defaultGraceDuration);
                    $result->push($initialGrace);
                }

                if ($graceType === 'end_of_duty' && $lastService) {
                    $endGrace = $this->createGracePeriodObject($lastService, 'end', $defaultGraceDuration);
                    $result->push($endGrace);
                }
            }
            // For SLA-based grace (check services first)
            else if ($graceType === 'start_of_sla' || $graceType === 'end_of_sla') {
                // Check if first service matches any service checks
                if ($graceType === 'start_of_sla' && $firstService) {
                    $duration = $this->shouldAddGraceForService($firstService, $serviceChecks);

                    if ($duration !== false) {
                        $initialGrace = $this->createGracePeriodObject($firstService, 'initial', $duration);
                        $result->push($initialGrace);
                    }
                }

                // Check if last service matches any service checks
                if ($graceType === 'end_of_sla' && $lastService) {
                    $duration = $this->shouldAddGraceForService($lastService, $serviceChecks);
                    if ($duration !== false) {
                        $endGrace = $this->createGracePeriodObject($lastService, 'end', $duration);
                        $result->push($endGrace);
                    }
                }
            }
        }

        // Sort by row and time
        return $result->sortBy([
            ['row', 'asc'],
            ['sla_time_in', 'asc']
        ]);
    }
    private function shouldAddGraceForService($service, $serviceChecks)
    {
        // If no service checks provided, add grace for all services with default duration
        if (empty($serviceChecks)) {
            return true; // Return true but you'll need to handle duration separately
        }

        // Load the relationship if not already loaded
        if (!$service->relationLoaded('slaService')) {
            $service->load('slaService.airlineSla');
        }

        foreach ($serviceChecks as $check) {
            $serviceId = $check[0];
            $duration = $check[1];

            // Check if service has the matching service ID
            if (
                $service->slaService && $service->slaService->airlineSla &&
                $service->slaService->airlineSla->service_id == $serviceId
            ) {
                return $duration; // Return the duration from the array
            }
        }

        return false;
    }
    private function getGraceDurationForService($service, $serviceChecks, $defaultDuration)
    {
        // If no service checks provided, use default duration for all services
        if (empty($serviceChecks)) {
            return $defaultDuration;
        }

        // Load the relationship if not already loaded
        if (!$service->relationLoaded('slaService')) {
            $service->load('slaService.airlineSla');
        }

        foreach ($serviceChecks as $check) {
            $serviceId = $check[0];
            $duration = $check[1];

            // Check if service has the matching service ID
            if (
                $service->slaService && $service->slaService->airlineSla &&
                $service->slaService->airlineSla->service_id == $serviceId
            ) {
                return $duration; // Return the duration from the array
            }
        }

        return false; // No match found
    }

    /**
     * Create grace period object
     */
    private function createGracePeriodObject($service, $type, $duration)
    {
        $isInitial = $type === 'initial';

        if ($isInitial) {
            $startTime = Carbon::parse($service->sla_time_in)->subMinutes($duration);
            $endTime = Carbon::parse($service->sla_time_in)->subMinutes(1);
        } else {
            $startTime = Carbon::parse($service->sla_time_out)->addMinutes(1);
            $endTime = Carbon::parse($service->sla_time_out)->addMinutes($duration);
        }

        return (object)[
            'id' => 'grace_' . $service->row . '_' . $type . '_' . uniqid(),
            'row' => $service->row,
            // 'shift_id' => $service->shift_id,
            'airport_id' => $service->airport_id,
            'date' => $service->date,
            'airline_id' => $service->airline_id,
            'flight_no' => $service->flight_no,
            'flight_id' => $service->flight_id,
            'sla_time_in' => $startTime,
            'sla_time_out' => $endTime,
            'terminal_name' => $service->terminal_name,
            'is_grace_period' => true,
            'is_active' => true,
            'employee_id' => $service->employee_id ?? null,
            'is_break' => false,
            'is_travel' => false,
            // 'is_info' => false
        ];
    }

    //     private function addGracePeriodsToServices($services, $graceDuration = 30)
    // {
    //     $result = collect();

    //     // Group by row
    //     $groupedByRow = $services->groupBy('row');

    //     foreach ($groupedByRow as $row => $rowServices) {
    //         // Add original services
    //         $result = $result->merge($rowServices);

    //         // Get first and last service for the row
    //         $firstService = $rowServices->sortBy('sla_time_in')->first();
    //         $lastService = $rowServices->sortByDesc('sla_time_out')->first();

    //         // Add initial grace period
    //         if ($firstService) {
    //             $initialGrace = $this->createGracePeriodObject($firstService, 'initial', $graceDuration);
    //             $result->push($initialGrace);
    //         }

    //         // Add end grace period
    //         if ($lastService) {
    //             $endGrace = $this->createGracePeriodObject($lastService, 'end', $graceDuration);
    //             $result->push($endGrace);
    //         }
    //     }

    //     // Sort by row and time
    //     return $result->sortBy([
    //         ['row', 'asc'],
    //         ['sla_time_in', 'asc']
    //     ]);
    // }

    // /**
    //  * Create grace period object
    //  */
    // private function createGracePeriodObject($service, $type, $duration)
    // {
    //     $isInitial = $type === 'initial';

    //     if ($isInitial) {
    //         $startTime = Carbon::parse($service->sla_time_in)->subMinutes($duration);
    //         $endTime = Carbon::parse($service->sla_time_in)->subMinutes(1);
    //     } else {
    //         $startTime = Carbon::parse($service->sla_time_out)->addMinutes(1);
    //         $endTime = Carbon::parse($service->sla_time_out)->addMinutes($duration);
    //     }

    //     return (object)[
    //         'id' => 'grace_' . $service->row . '_' . $type . '_' . uniqid(),
    //         'row' => $service->row,
    //         'shift_id' => $service->shift_id,
    //         'airport_id' => $service->airport_id,
    //         'date' => $service->date,
    //         'airline_id' => $service->airline_id,
    //         'flight_no' => $service->flight_no,
    //         'flight_id' => $service->flight_id,
    //         'sla_time_in' => $startTime,
    //         'sla_time_out' => $endTime,
    //         'terminal_name' => $service->terminal_name,
    //         'is_grace_period' => true,
    //         // 'grace_type' => $type,
    //         // 'grace_duration' => $duration,
    //         // 'original_service_id' => $service->id,
    //         // 'description' => $isInitial ? "Initial Grace Period" : "End Grace Period",
    //         // Add other properties that might be needed for frontend
    //         'is_active' => true,
    //         'employee_id' => null,
    //         'is_break' => false,
    //         'is_travel' => false,
    //         'is_info' => false
    //     ];
    // }

    private function calculateAdjustedFlightTimes($roster_services, $roster_service)
    {
        $flight_start = Carbon::parse($roster_service->sla_time_in)->addSeconds(45);
        $flight_end   = Carbon::parse($roster_service->sla_time_out)->subSeconds(45);
        // Checking Next And Previous Slas
        $nextSla     = $this->findNextSla($roster_services, $roster_service);
        $previousSla = $this->findPreviousSla($roster_services, $roster_service);
        // 👉 Check overlap with NEXT SLA
        if ($nextSla) {
            $nextStart = Carbon::parse($nextSla->sla_time_in);
            $overlap   = $flight_end->diffInMinutes($nextStart, false); // returns negative if overlapping

            if ($overlap < 0 && abs($overlap) <= 5) {
                $adjust = abs($overlap) + 1;
                $flight_end = $flight_end->subMinutes($adjust)->subSeconds(60); // adjust end of current
            }
        }

        // // 👉 Check overlap with PREVIOUS SLA (only if different terminal)
        // if ($previousSla && $previousSla->terminal_name !== $roster_service->terminal_name) {
        //     $prevEnd = Carbon::parse($previousSla->sla_time_out)->subSeconds(45);
        //     $overlap = $flight_start->diffInMinutes($prevEnd, false); // returns negative if overlapping

        //     if ($overlap < 0 && abs($overlap) <= 5) {
        //         $adjust = abs($overlap) / 2;
        //         $flight_start = $flight_start->addMinutes($adjust)->addSeconds(60); // adjust start of current
        //         $prevEnd = $prevEnd->subMinutes($adjust); // (optional: use to draw previous adjusted)
        //     }
        // }
        // if ($roster_service->is_travel && $roster_service->is_travel == true) {
        //     // Now Getting there Time
        //     $beforeBreakSlaEndingnTime = Carbon::parse($previousSla->sla_time_out);
        //     $afterBreakSlaStartingTime = Carbon::parse($nextSla->sla_time_in);
        //     // Now Getting Time Difference Between Before Break Sla And After Break Sla
        //     $gap = $afterBreakSlaStartingTime->diffInMinutes($beforeBreakSlaEndingnTime);
        //     // Now Checking Both Sla Terminals Are Same
        //     // $sameTerminal = $nextSla->terminal_name === $previousSla->terminal_name;
        //     // Checking If Same Terminals Then Add Required 30 mins If Different then 40 minutes
        //     // $requiredGap = $sameTerminal ? 30 : 0;
        //     // Add Condition To Check If Gap is Less Then Required Gap
        //     // if ($gap <= $requiredGap) {
        //     // Now Subtracting Gap From Required Gap
        //     // $shortfall = $requiredGap - $gap;
        //     $shortfall = 6;

        //     // Now Dividing By 2 To Get Half Of Shortfall
        //     $adjustment = intdiv($shortfall, 2); // floor divide for minutes
        //     // Getting Current Sla Start Time And End Time
        //     $currentSlaEndingTime = Carbon::parse($roster_service->sla_time_out);
        //     $currentSlaStartingTime = Carbon::parse($roster_service->sla_time_in);
        //     // Now Adding Adjustment To Current Sla End Time And Start Time
        //     $flight_start = $currentSlaStartingTime->copy()->subMinutes($adjustment);
        //     $flight_end = $currentSlaEndingTime->copy()->subMinutes($adjustment);
        //     // }
        // }
        // if (!empty($nextSla->is_break) && $nextSla->is_break == true) {
        //     // Now Checking After Break Sla
        //     $afterBreakSla    = $this->findNextSla($roster_services, $nextSla);
        //     // Now Getting Start Time Of After Break Sla
        //     $afterBreakSlaStartingTime = Carbon::parse($afterBreakSla->sla_time_in);
        //     // Now Getting End Time Of Current Sla
        //     $currentSlaEndingTime = Carbon::parse($roster_service->sla_time_out);
        //     // Now Getting Time Difference Between After Break Sla And Current Sla
        //     $gap = $currentSlaEndingTime->diffInMinutes($afterBreakSlaStartingTime);
        //     // Now Checking Both Sla Terminals Are Same
        //     $sameTerminal = $roster_service->terminal_name === $afterBreakSla->terminal_name;
        //     // Checking If Same Terminals Then Add Required 30 mins If Different then 40 minutes
        //     $requiredGap = $sameTerminal ? 30 : 0;
        //     // Add Condition To Check If Gap is Less Then Required Gap
        //     if ($gap <= $requiredGap) {
        //         // Now Subtracting Gap From Required Gap
        //         $shortfall = $requiredGap - $gap;
        //         // Now Dividing By 2 To Get Half Of Shortfall
        //         $adjustment = intdiv($shortfall, 2); // floor divide for minutes
        //         // Now Adding Adjustment To Current Sla End Time
        //         $flight_start = Carbon::parse($roster_service->sla_time_in)->addSeconds(45);
        //         $flight_end = $currentSlaEndingTime->copy()->subMinutes($adjustment)->subSeconds(120);
        //     }
        // } elseif (!empty($previousSla->is_break) && $previousSla->is_break == true) {
        //     // Now Checking Before Break Sla
        //     $beforeBreakSla    = $this->findPreviousSla($roster_services, $previousSla);
        //     // Now Getting End Time Of Before Break Sla
        //     $beforeBreakSlaEndingnTime = Carbon::parse($beforeBreakSla->sla_time_out);
        //     // Now Getting Start Time Of Current Sla
        //     $currentSlaStartingTime = Carbon::parse($roster_service->sla_time_in);
        //     // Now Getting Time Difference Between Before Break Sla And Current Sla
        //     $gap = $currentSlaStartingTime->diffInMinutes($beforeBreakSlaEndingnTime);
        //     // Now Checking Both Sla Terminals Are Same
        //     $sameTerminal = $roster_service->terminal_name === $beforeBreakSla->terminal_name;
        //     // Checking If Same Terminals Then Add Required 30 mins If Different then 40 minutes
        //     $requiredGap = $sameTerminal ? 30 : 0;
        //     // Add Condition To Check If Gap is Less Then Required Gap
        //     if ($gap <= $requiredGap) {
        //         // Now Subtracting Gap From Required Gap
        //         $shortfall = $requiredGap - $gap;
        //         // Now Dividing By 2 To Get Half Of Shortfall
        //         $adjustment = intdiv($shortfall, 2); // floor divide for minutes
        //         // Now Adding Adjustment To Current Sla End Time
        //         $flight_start = $currentSlaStartingTime->copy()->addMinutes($adjustment)->addSeconds(120);
        //         $flight_end   = Carbon::parse($roster_service->sla_time_out)->subSeconds(45);
        //     }
        // } elseif ($roster_service->is_break && $roster_service->is_break == true) {
        //     // Now Getting there Time
        //     $beforeBreakSlaEndingnTime = Carbon::parse($previousSla->sla_time_out);
        //     $afterBreakSlaStartingTime = Carbon::parse($nextSla->sla_time_in);
        //     // Now Getting Time Difference Between Before Break Sla And After Break Sla
        //     $gap = $afterBreakSlaStartingTime->diffInMinutes($beforeBreakSlaEndingnTime);
        //     // Now Checking Both Sla Terminals Are Same
        //     $sameTerminal = $nextSla->terminal_name === $previousSla->terminal_name;
        //     // Checking If Same Terminals Then Add Required 30 mins If Different then 40 minutes
        //     $requiredGap = $sameTerminal ? 30 : 0;
        //     // Add Condition To Check If Gap is Less Then Required Gap
        //     if ($gap <= $requiredGap) {
        //         // Now Subtracting Gap From Required Gap
        //         $shortfall = $requiredGap - $gap;
        //         // Now Dividing By 2 To Get Half Of Shortfall
        //         $adjustment = intdiv($shortfall, 2); // floor divide for minutes
        //         // Getting Current Sla Start Time And End Time
        //         $currentSlaEndingTime = Carbon::parse($roster_service->sla_time_out);
        //         $currentSlaStartingTime = Carbon::parse($roster_service->sla_time_in);
        //         // Now Adding Adjustment To Current Sla End Time And Start Time
        //         $flight_start = $currentSlaStartingTime->copy()->addMinutes($adjustment);
        //         $flight_end = $currentSlaEndingTime->copy()->addMinutes($adjustment);
        //     }
        // }


        return [$flight_start, $flight_end];
    }

    public function getEmployeeRowData(Request $request)
    {

        $airportId   = $request->get('airport_id');
        $date        = $request->get('date');
        $row         = $request->get('row');
        $associate  = $request->get('associate');
        $employeeLastDuty = null;
        $latestRecord = null;
        $periodDutyHours = 00;
        // dd($airportId,$date,$row,$employeeId);
        try {
            $query = StaffSequence::where('airport_id', $airportId)
                ->whereDate('date', $date)
                ->whereNotNull('row');
            // ->whereNotIn('row', [498]);

            if ($associate === 'item-line') {
                $query->where('row', $row);
            } elseif ($associate === 'item-employee') {
                $query->where('employee_id', $row);

                $employeeLastDuty = RosterServiceClient::where('airport_id', $airportId)
                    ->where('employee_id', $row)
                    ->where('is_active', 1)
                    ->whereNull('deleted_at')
                    ->whereDate('date', '<', Carbon::parse($date))
                    ->orderBy('time_out', 'desc')
                    ->first();



                if ($employeeLastDuty) {
                    $rosterEvents = RosterServiceEvent::where('roster_id', $employeeLastDuty->roster_id)
                        ->where('employee_id', $row)
                        ->get();

                    $combined = $rosterEvents->push($employeeLastDuty);
                    $latestRecord = $combined->sortByDesc('time_out')->first();
                }
            } else {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Invalid associate type',
                    'data' => []
                ]);
            }


            $sequences = $query->orderBy('sla_time_in')->get();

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
                ->where('staff_planning_events.airport_id', $airportId);

            if ($sequences && $sequences->first() && !empty($sequences->first()->row)) {
                $events = $events->where('staff_planning_events.row', $sequences->first()->row);
            }

            $events = $events->whereBetween('staff_planning_events.date', [$date, $date])
                ->orderBy('staff_planning_events.sla_time_in')
                ->get();

            $sequences = $sequences->concat($events)->sortBy('sla_time_in')->values();

            if ($sequences->isEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'No sequences found',
                    'data' => []
                ]);
            }


            $totalGapMinutes = $this->getRowGap($sequences);
            $GapHours = floor($totalGapMinutes / 60);
            $GapRemainingMinutes = $totalGapMinutes % 60;
            $GapTime = ($GapHours ? $GapHours . ' hr ' : '') . ($GapRemainingMinutes ? $GapRemainingMinutes . ' min' : '');
            $totalWorkingHours = $this->calculateRowWorkingHoursFromCollection($sequences);
            $workingHours = $this->formatDecimalHoursToTime($totalWorkingHours);
            // dd($GapTime ,$workingHours);
            // Filter valid time sequences
            $validSequences = $sequences->filter(function ($seq) {
                return !empty($seq->sla_time_in) && !empty($seq->sla_time_out);
            });

            if ($validSequences->isEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'No valid SLA times found',
                    'data' => []
                ]);
            }

            // Get earliest start and latest end time
            $startTime = $validSequences->min('sla_time_in');
            $endTime   = $validSequences->max('sla_time_out');

            if ($latestRecord != null) {
                $periodDutyHours = $latestRecord->time_out != null ? Carbon::parse($latestRecord->time_out)->floatDiffInHours(Carbon::parse($startTime)) : 0;
            }


            $totalMinutes = Carbon::parse($startTime)->floatDiffInMinutes(Carbon::parse($endTime));
            $totalHours  = round($totalMinutes / 60, 2);
            $hours = $this->formatTime($totalHours);
            $periodDutyHours = $this->formatTime($periodDutyHours);

            $breakDuration = 00;
            $breakStart = null;
            $breakEnd = null;

            $breakSequence = $sequences->first(function ($seq) {
                return $seq->is_break == true;
            });

            if ($breakSequence) {
                $breakStart = Carbon::parse($breakSequence->sla_time_in);
                $breakEnd   = Carbon::parse($breakSequence->sla_time_out);
                $breakDuration = $breakStart->diffInMinutes($breakEnd);
            }

            list($workHours, $workMinutes) = explode(':', $workingHours);
            $breakMinutes = (int)$breakDuration;

            $totalMinutes = ($workHours * 60) + $workMinutes - $breakMinutes;

            $resultHours = floor($totalMinutes / 60);
            $resultMinutes = $totalMinutes % 60;

            $resultTime = ($resultHours ? $resultHours . ' hr ' : '') . ($resultMinutes ? $resultMinutes . ' min' : '');


            return response()->json([
                'status' => 'success',
                'message' => 'Row total hours calculated',
                'row' => $row,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'total_hours' => $hours,
                'total_gap'   => $GapTime,
                'working_hour'   => $resultTime,
                'break_start' => $breakStart ? $breakStart->format('H:i') : null,
                'break_end'   => $breakEnd ? $breakEnd->format('H:i') : null,
                'break_minutes' => $breakDuration !== null ? (string)$breakDuration : null,
                'sequences_count' => $sequences->count(),
                'periodDutyHours' => $periodDutyHours,
                'sequences' => $sequences
            ]);
        } catch (\Exception $e) {
            Log::error("❌ Error in getRowTotalHours", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Error calculating total hours: ' . $e->getMessage()
            ], 500);
        }
    }

    private function formatTime($time)
    {
        $hours = floor($time);
        $minutes = round(($time - $hours) * 60);
        return ($hours ? $hours . ' hr ' : '') . ($minutes ? $minutes . ' min' : '');
    }

    public function getUnassignedEmployeeRowData(Request $request)
    {
        $airportId   = $request->get('airport_id');
        $date        = $request->get('date');
        $id         = $request->get('id');
        $employeeLastDuty = null;
        $periodDutyHours = 00;



        try {


            $employeeLastDuty = RosterServiceClient::where('airport_id', $airportId)
                ->where('employee_id', $id)
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->whereDate('date', '<', Carbon::parse($date))
                ->orderBy('time_out', 'desc')
                ->first();

            $latestRecord = null;

            if ($employeeLastDuty) {
                $rosterEvents = RosterServiceEvent::where('roster_id', $employeeLastDuty->roster_id)
                    ->where('employee_id', $id)
                    ->get();

                $combined = $rosterEvents->push($employeeLastDuty);
                $latestRecord = $combined->sortByDesc('time_out')->first();
            }

            $now = Carbon::now();
            if ($latestRecord != null) {

                if (Carbon::parse($date)->format('Y-m-d') == $now->format('Y-m-d')) {
                    $periodDutyHours = $latestRecord->time_out != null ? Carbon::parse($latestRecord->time_out)->floatDiffInHours($now) : 0;
                } else {
                    $startTimeOfRequestDate = Carbon::parse($date)->startOfDay();
                    $periodDutyHours = $latestRecord->time_out != null ? Carbon::parse($latestRecord->time_out)->floatDiffInHours($startTimeOfRequestDate) : 0;
                }
            }
            $periodDutyHours = $this->formatTime($periodDutyHours);
            return response()->json([
                'status' => 'success',
                'message' => 'Employee Rest Period Hours calculated',
                'id' => $id,
                'current_time' => $now,
                'periodDutyHours' => $periodDutyHours,
            ]);
        } catch (\Exception $e) {
            Log::error("❌ Error in getRestPeriodHours", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Error calculating total hours: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getRowGap($rowSequences)
    {
        $rowSequences = $rowSequences->sortBy('sla_time_in')->values();
        $totalGapMinutes = 0;

        for ($i = 0; $i < $rowSequences->count() - 1; $i++) {
            $currentEnd = !empty($rowSequences[$i]->sla_time_out) && !is_null($rowSequences[$i]->sla_time_out)
                ? Carbon::parse($rowSequences[$i]->sla_time_out)
                : null;

            $nextStart = !empty($rowSequences[$i + 1]->sla_time_in) && !is_null($rowSequences[$i]->sla_time_in)
                ? Carbon::parse($rowSequences[$i + 1]->sla_time_in)
                : null;

            if (!$currentEnd || !$nextStart) {
                continue; // skip if missing times
            }

            $gap = $currentEnd->diffInMinutes($nextStart, false);

            // only count "positive" idle gaps bigger than 10 minutes
            if ($gap > 10) {
                $totalGapMinutes += $gap;
            }
        }

        return $totalGapMinutes;
    }

    private function calculateRowWorkingHoursFromCollection($rowSequences)
    {
        $intervals = [];

        foreach ($rowSequences as $seq) {
            if (is_null($seq->sla_time_in)  || is_null($seq->sla_time_out)) {
                continue;
            }
            $intervals[] = [Carbon::parse($seq->sla_time_in), Carbon::parse($seq->sla_time_out)];
        }

        usort($intervals, fn($a, $b) => $a[0]->lt($b[0]) ? -1 : 1);

        $merged = [];
        foreach ($intervals as $interval) {
            if (empty($merged)) {
                $merged[] = $interval;
                continue;
            }

            $lastIndex = array_key_last($merged);
            [$lastStart, $lastEnd] = $merged[$lastIndex];
            [$currentStart, $currentEnd] = $interval;

            if ($currentStart->lte($lastEnd->copy()->addMinutes(10))) {
                $newEnd = $currentEnd->gt($lastEnd) ? $currentEnd : $lastEnd;
                $merged[$lastIndex] = [$lastStart, $newEnd];
            } else {
                $merged[] = $interval;
            }
        }

        $totalMinutes = 0;
        foreach ($merged as [$start, $end]) {
            $totalMinutes += $start->diffInMinutes($end);
        }

        return round($totalMinutes / 60, 2);
    }


    private function findNextSla($collection, $current)
    {
        return $collection
            ->where('row', $current->row)
            ->where('date', $current->date)
            ->where('id', '!=', $current->id)
            ->filter(fn($s) => Carbon::parse($s->sla_time_in)->gte(Carbon::parse($current->sla_time_in)))
            ->sortBy('sla_time_in')
            ->first();
    }

    private function findPreviousSla($collection, $current)
    {
        return $collection
            ->where('row', $current->row)
            ->where('date', $current->date)
            ->where('id', '!=', $current->id)
            ->filter(fn($s) => Carbon::parse($s->sla_time_out)->lte(Carbon::parse($current->sla_time_out)))
            ->sortByDesc('sla_time_out')
            ->first();
    }

    public function createStaffSequenceTimelineData(Request $request)
    {
        $request->validate([
            'start_date' => 'required',
            'airport_id' => 'required|exists:airports,id',
        ]);

        $startDate              = Carbon::parse($request->get('start_date'));
        $endDate                = Carbon::parse($request->get('start_date') . ' 11:59:59');
        return $this->createStaffSequence($request->airport_id, $startDate, $endDate, null);
    }
    private function formatMinutesToTime($minutes)
    {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        return sprintf('%02d:%02d', $hours, $mins);
    }
    private function formatDecimalHoursToTime($decimal)
    {
        $hours = floor($decimal);
        $minutes = round(($decimal - $hours) * 60);

        return sprintf('%02d:%02d', $hours, $minutes);
    }
    public function createStaffSequence($airport_id, $startDate, $endDate, $group_id, $roster_type = null, $rosterSetting = null, $airline_id = [])
    {
        $jsonDataEmp    = [];
        $date        = Carbon::parse($startDate)->format('Y-m-d');
        $empdetails = [];
        $rosters        = Roster::select('id', 'airport_id', 'status')->where('airport_id', $airport_id)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween(DB::raw('DATE(`from`)'), [$startDate, $endDate])
                    ->orWhereBetween(DB::raw('DATE(`to`)'), [$startDate, $endDate]);
            })
            ->where('status', '1')
            ->get();

        $employees      = Employee::with(['leaves', 'notAvailable'])
            // ->wherehas('user', function ($query) use ($airport_id) {
            //     $query->where('airport_id', $airport_id);
            // })
            ->where('airport_id', $airport_id)
            ->where('is_active', 1)
            ->get();
        $Currentrow = 0;
        foreach ($employees as $key => $employee) {
            $roster_service = null;

            // Roster Services
            if ($rosters->count() > 0) {
                foreach ($rosters as $roster) {
                    $roster_services = RosterServiceClient::with('rosterService', 'rosterService.flight.aircraftType');
                    if ($group_id) {
                        $roster_services = $roster_services->where(function ($query) use ($group_id) {
                            $query->whereHas('rosterService.slaService', function ($subQuery) use ($group_id) {
                                $subQuery->where('group_id', $group_id);
                            })
                                ->orWhereHas('empService', function ($subQuery) use ($group_id) {
                                    $subQuery->where('group_id', $group_id);
                                });
                        });
                    }
                    $roster_services = $roster_services->where(function ($query) use ($employee, $roster) {
                        $query->where('employee_id', $employee->id)
                            ->where('is_active', 1)
                            ->where('roster_id', $roster->id);
                            // ->where('roster_type_id', '!=', 2);
                    })
                        ->get();
                    if ($roster_services) {
                        foreach ($roster_services as $roster_service) {
                            $roster_service_data = $roster_service;
                            $roster_service      = $roster_service->rosterService;
                            $service             = $roster_service->slaService;
                            $roster_flight       = $roster_service->flight;
                            $duty_name           = null;

                            if ($roster_service_data->roster_type_id == 2 && $roster_type == 'bring') {
                                $service         = $roster_service_data->empService;
                                $roster_flight   = $roster_service_data->empflight;
                                $duty_name       = "OFFICE DUTY";
                            }

                            $flight_info = $roster_flight->flight_info ?? '';
                            if ($roster_service_data->sla_id != null && $roster_service_data->roster_type_id == 1) {
                                if ($roster_type == 'fresh') {
                                    $emp         = null;
                                    $row         = null;
                                } else {
                                    $emp         = $roster_service_data->employee_id;
                                    $row         = 0;
                                }
                                $jsonDataEmp[] = [
                                    'date'                => $date,
                                    'employee_id'         => $emp,
                                    'row'                 => $row,
                                    'sla_time_in'         => $roster_service_data->time_in,
                                    'sla_time_out'        => $roster_service_data->time_out,
                                    'sla_id'              => $roster_service_data->sla_id,
                                    'airline_id'          => $roster_service_data->airline_id,
                                    'flight_no'           => $flight_info ?? null,
                                    'flight_id'           => $roster_service_data->flight_id,
                                    'airport_id'          => $airport_id,
                                    'shift_type'          => $roster_service_data->shift_type ?? null,
                                    'shift_name'          => $duty_name,
                                    'dep_service'         => $roster_service_data->dep_service ?? 0,
                                    'arr_service'         => $roster_service_data->arr_service ?? 0,
                                    'turn_around_service' => $roster_service_data->turn_around_service ?? 0,
                                    'is_active'           => 1,
                                    'created_at'          => now(),
                                    'updated_at'          => now(),
                                ];
                            }else if ($roster_service_data->shift_type != null && $roster_service_data->roster_type_id == 2 && $roster_type == 'bring') {
                                    $emp         = $roster_service_data->employee_id;
                                    $row         = 0;
                                $jsonDataEmp[] = [
                                    'date'                => $date,
                                    'employee_id'         => $emp,
                                    'row'                 => $row,
                                    'sla_time_in'         => $roster_service_data->time_in,
                                    'sla_time_out'        => $roster_service_data->time_out,
                                    'sla_id'              => $roster_service_data->sla_id ?? 0,
                                    'airline_id'          => $roster_service_data->airline_id ?? 0,
                                    'flight_no'           => $flight_info ?? null,
                                    'flight_id'           => $roster_service_data->flight_id ?? 0,
                                    'airport_id'          => $airport_id,
                                    'shift_type'          => $roster_service_data->shift_type ?? null,
                                    'shift_name'          => $duty_name,
                                    'dep_service'         => $roster_service_data->dep_service ?? 0,
                                    'arr_service'         => $roster_service_data->arr_service ?? 0,
                                    'turn_around_service' => $roster_service_data->turn_around_service ?? 0,
                                    'is_active'           => 1,
                                    'created_at'          => now(),
                                    'updated_at'          => now(),
                                ];
                            }
                        }
                    }
                }
            }
        }

        $jsonData    = [];
        // if($roster_type == 'fresh'){
        StaffSequence::where('date', $date)->where('airport_id', $airport_id)->delete();
        // }


        if ($jsonDataEmp) {
            // dd($empdetails);
            StaffSequence::insert($jsonDataEmp);
            $this->generateEmployeeServiceRows($airport_id, $date, $rosterSetting);
            $this->generateBreaksForRows($airport_id, $date, null, 1, $rosterSetting);

            $this->generateSingleLineServiceRows($airport_id, $date, $rosterSetting);

            //  $this->updateTotalHoursByRow($airport_id, $date);

        }
        $sla_flights = $this->filghtSlaService->getSlaTimeLine($airport_id, $startDate, $endDate, $group_id, $airline_id);
        if ($sla_flights) {
            foreach ($sla_flights as $sla_flight) {
                $display = 1;
                if ($sla_flight->turnaround_service == 1) {
                    $turn_paired = $this->filghtSlaService->getTurnPaired($sla_flight->flight_info, $startDate, $endDate);
                    if ($turn_paired) {
                        $scheduled_times = $this->calculateTurnaroundFlightTime($sla_flight->std, $turn_paired->sta, $turn_paired->turn_report_type, $turn_paired->turn_release_type, $sla_flight->turn_report_type, $sla_flight->turn_release_type, $sla_flight->turn_release_time, $sla_flight->turn_report_time, $turn_paired->turn_report_time, $turn_paired->turn_release_time);
                    } else {
                        $display = 0;
                    }
                } else {
                    $scheduled_times = $this->calculateFlightTime($sla_flight->std, $sla_flight->sta, $sla_flight->arr_report_type, $sla_flight->arr_release_type, $sla_flight->dep_report_type, $sla_flight->dep_release_type, $sla_flight->dep_release_time, $sla_flight->dep_report_time, $sla_flight->arr_report_time, $sla_flight->arr_release_time, $sla_flight->departure_service, $sla_flight->arrival_service);
                }
                if ($display) {
                    $departureTime      = Carbon::parse($scheduled_times['startTime']);
                    $arrivalTime        = Carbon::parse($scheduled_times['endTime']);
                    $arrival_count      = $sla_flight->arr_staff_req ?? 0;
                    $turnaround_count   = $sla_flight->turn_staff_req ?? 0;
                    $departure_count    = $sla_flight->dep_staff_req ?? 0;
                    $staff_count        = $sla_flight->staff_count ?? 0;
                    $loop_count         = $arrival_count + $departure_count + $turnaround_count;
                    if ($loop_count > $staff_count) {
                        $loop_count     = $loop_count - $staff_count;
                    }
                    $terminal_name = null;
                    $terminal_id = null;
                    $airline = Airline::where('id', $sla_flight->airline_id)
                        ->with([
                            'airlineHandlingAirports.airlineAirportTerminals', // 👈 This loads terminals
                        ])->first();


                    // Get the handling airport for this airline at this airport
                    $airlineHandlingAirport = $airline->airlineHandlingAirports
                        ->where('airport_id', $airport_id)
                        ->first();

                    if ($airlineHandlingAirport) {
                        $assignedTerminals = $airlineHandlingAirport->airlineAirportTerminals;
                        // You can use first(), or loop if multiple terminals matter
                        $firstTerminal = $assignedTerminals->last();

                        if ($firstTerminal) {
                            $terminal_id = $firstTerminal->airport_terminal_id;
                            $terminal = \App\Models\AirportTerminal::find($terminal_id);
                            $terminal_name = $terminal ? $terminal->terminal_name : null;
                        }
                    }
                    // dd($terminal_name,$terminal_id);
                    // $instance = Airline::query()->orderBy('name', 'asc');
                    // $h_airports = Airport::with('airportTerminals')->select('id', 'iata_code')->where('handling_airport', 1)->orderBy('iata_code', 'ASC')->get();
                    if ($sla_flight->service_id !== null) {

                        $sla_flightType = $this->getSLATypeValue($sla_flight);

                        if ($sla_flightType == $sla_flight->type) {
                            for ($i = 1; $i <= $loop_count; $i++) {
                                $jsonData[] = [
                                    'date'                => $date,
                                    'sla_time_in'         => Carbon::parse($departureTime)->format('Y-m-d H:i'),
                                    'sla_time_out'        => Carbon::parse($arrivalTime)->format('Y-m-d H:i'),
                                    'sla_id'              => $sla_flight->service_id,
                                    'airline_id'          => $sla_flight->airline_id,
                                    'flight_no'           => $sla_flight->flight_info,
                                    'flight_id'           => $sla_flight->flight_id,
                                    'airport_id'          => $airport_id,
                                    'terminal_name'       => $terminal_name,
                                    'loop_count'          => $i,
                                    'dep_service'         => $sla_flight->departure_service ?? 0,
                                    'arr_service'         => $sla_flight->arrival_service ?? 0,
                                    'turn_around_service' => $sla_flight->turnaround_service ?? 0,
                                    'is_active'           => 1,
                                    'created_at'          => now(),
                                    'updated_at'          => now(),
                                ];
                            }
                        } else {
                            $defaultData = $this->filghtSlaService->getSelectedAirlineSlaServices($sla_flightType);
                            $stf_count = $this->filghtSlaService->getStaffCount($sla_flight->flight_id,$defaultData->id,$startDate,$endDate);
                            $dep_req = $defaultData->dep_staff_req ?? 0;
                            $arr_req = $defaultData->arr_staff_req ?? 0;
                            $turn_req = $defaultData->turn_staff_req ?? 0;
                            $loop_count         = $dep_req + $arr_req + $turn_req;
                            if ($loop_count > $stf_count) {
                                $loop_count     = $loop_count - $stf_count;
                            }
                            for ($i = 1; $i <= $loop_count; $i++) {
                                $jsonData[] = [
                                    'date'                => $date,
                                    'sla_time_in'         => Carbon::parse($departureTime)->format('Y-m-d H:i'),
                                    'sla_time_out'        => Carbon::parse($arrivalTime)->format('Y-m-d H:i'),
                                    'sla_id'              => $defaultData->id,
                                    'airline_id'          => $sla_flight->airline_id,
                                    'flight_no'           => $sla_flight->flight_info,
                                    'flight_id'           => $sla_flight->flight_id,
                                    'airport_id'          => $airport_id,
                                    'terminal_name'       => $terminal_name,
                                    'loop_count'          => $i,
                                    'dep_service'         => $sla_flight->departure_service ?? 0,
                                    'arr_service'         => $sla_flight->arrival_service ?? 0,
                                    'turn_around_service' => $sla_flight->turnaround_service ?? 0,
                                    'is_active'           => 1,
                                    'created_at'          => now(),
                                    'updated_at'          => now(),
                                ];
                            }
                        }
                    }
                }
            }
        }
        if ($jsonData) {
            StaffSequence::insert($jsonData);
        }
    }
    public function generateSingleLineServiceRows($airport_id, $date, $rosterSetting)
    {
        // Decode services list from roster setting
        $singleLineServices = is_string($rosterSetting->single_line_services)
            ? json_decode($rosterSetting->single_line_services, true)
            : $rosterSetting->single_line_services;

        // Fetch SLAs that belong to single-line services
        $slas = StaffSequence::where('airport_id', $airport_id)
            ->whereDate('date', $date)
            ->whereNotNull('sla_id')
            ->whereNotNull('employee_id')
            ->whereNotIn('row', [498])
            ->with(['slaService.airlineSla'])
            ->orderBy('sla_time_in')
            ->get()
            ->filter(function ($sla) use ($singleLineServices) {
                return in_array($sla->slaService?->airlineSla?->service_id, $singleLineServices);
            });

        // Group by service_id
        $groupedByService = $slas->groupBy('employee_id');

        // Find the current max row so we don’t overwrite existing rows
        $maxRow = StaffSequence::where('airport_id', $airport_id)
            ->whereDate('date', $date)
            ->whereNotIn('row', [498])
            ->max('row') ?? 0;

        $rowCounter = $maxRow + 1;

        foreach ($groupedByService as $serviceId => $serviceSlas) {
            // Assign the same row to all SLAs of this service
            StaffSequence::whereIn('id', $serviceSlas->pluck('id'))
                ->update(['row' => $rowCounter]);
            $rowCounter++;
        }
    }

    public function generateEmployeeServiceRows($airport_id, $date)
    {
        // Fetch all staff sequences for the given airport/date
        $slas = StaffSequence::where('airport_id', $airport_id)
            ->whereDate('date', $date)
            ->whereNotNull('employee_id')
            ->whereNotNull('sla_id')
            ->whereNotIn('row', [498])
            ->with(['slaService.airlineSla'])
            ->orderBy('sla_time_in')
            ->get();

        // Group by employee_id
        $groupedByEmployee = $slas->groupBy('employee_id');

        $rowCounter = 1; // Start rows from 1

        foreach ($groupedByEmployee as $employeeId => $employeeSlas) {
            // Assign the same row to all SLAs of this employee
            StaffSequence::whereIn('id', $employeeSlas->pluck('id'))
                ->update(['row' => $rowCounter]);

            $rowCounter++;
        }
    }



    public function again($date, $airport_id, $rowCounter)
    {
        $services = StaffSequence::with('slaService.airlineSla')
            ->where('row', 0)
            ->where('date', $date)
            ->where('airport_id', $airport_id)
            ->orwhere('row', null)
            ->where('date', $date)
            ->where('airport_id', $airport_id)
            ->get();
        if (count($services) > 0) {
            $services = $services->sortBy(function ($service) {
                return [
                    Carbon::parse($service->sla_time_in),
                    $service->flight_id,
                    // $service->loop_count,
                    // $service->slaService->airlineSla->services->position ?? 50,
                ];
            });

            $rows = []; // Array to store row data
            $rowCounter = $rowCounter + 1; // Start row numbering at 1

            // Separate services with IDs 38, 57, and 37 for later assignment
            $specialServices = $services->filter(function ($service) {
                return in_array($service->slaService->airlineSla->service_id, [38, 57]);
            });
            $service37 = $services->filter(function ($service) {
                return $service->slaService->airlineSla->service_id == 37;
            });
            $otherServices = $services->reject(function ($service) {
                return in_array($service->slaService->airlineSla->service_id, [36, 56, 38, 57, 37]);
            });
            $otherServices2 = $services->filter(function ($service) {
                return in_array($service->slaService->airlineSla->service_id, [36, 56]);
            });




            // Assign general and specific services (other than 38, 57, and 37)
            foreach ($otherServices as $service) {
                $timeIn = Carbon::parse($service->sla_time_in);
                $timeOut = Carbon::parse($service->sla_time_out);
                $serviceId = $service->slaService->airlineSla->service_id;

                $assignedRow = null;

                // Handling for overlapping services (36, 56)
                if (in_array($serviceId, [56])) {
                    $assignedRow = null;

                    // Try to find a row that contains a service of ID 56 but not exceeding 5 services
                    foreach ($rows as $rowNumber => $row) {
                        if (!$this->containsSpecificServiceSwap($row, [34, 35]) &&  $this->containsSpecificServiceSwap($row, [56])) {
                            $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
                            $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

                            if (($rowTotalTime + $newServiceTime) <= 8) {
                                $assignedRow = $rowNumber;
                                break;
                            }
                        }
                    }

                    // If no row found, create a new one
                    if (is_null($assignedRow)) {
                        $assignedRow = $rowCounter++;
                        $rows[$assignedRow] = [];
                    }
                } elseif (in_array($serviceId, [36])) {
                    foreach ($rows as $rowNumber => $row) {
                        if ($this->containsSpecificServiceSwap($row, [36])) {
                            $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
                            $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;
                            if (($rowTotalTime + $newServiceTime) <= 8) {
                                $assignedRow = $rowNumber;
                                break;
                            }
                        }
                    }
                    if (is_null($assignedRow)) {
                        $assignedRow = $rowCounter++;
                        $rows[$assignedRow] = [];
                    }
                }
                // Handling for general services (other than 37, 36, 56)
                else {
                    foreach ($rows as $rowNumber => $row) {
                        if ($this->containsSpecificServiceSwap($row, [37])) {
                            continue;
                        }

                        $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
                        $lastService = end($row);
                        $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

                        if (!$this->isGapTooLargeSwap($lastEndTime, $timeIn) && !$this->isOverlapSwap($timeIn, $timeOut, $row) && $this->isSingleGapAllowedSwap($row, $timeIn)) {
                            $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

                            if (($rowTotalTime + $newServiceTime) <= 8) {
                                $assignedRow = $rowNumber;
                                break;
                            }
                        }
                    }
                    if (is_null($assignedRow)) {
                        $assignedRow = $rowCounter++;
                        $rows[$assignedRow] = [];
                    }
                }

                // Assign the service to the row
                $rows[$assignedRow][] = $service;

                // Update the database with the row assignment
                DB::table('staff_sequences')
                    ->where('id', $service->id)
                    ->update(['row' => $assignedRow]);
            }


            // // Assign general and specific services (other than 38, 57, and 37)
            // foreach ($otherServices2 as $service) {
            //     $timeIn = Carbon::parse($service->sla_time_in);
            //     $timeOut = Carbon::parse($service->sla_time_out);
            //     $serviceId = $service->slaService->airlineSla->service_id;

            //     $assignedRow = null;

            //     // Handling for overlapping services (36, 56)
            //     if (in_array($serviceId, [56])) {
            //         $assignedRow = null;

            //         // Try to find a row that contains a service of ID 56 but not exceeding 5 services
            //         foreach ($rows as $rowNumber => $row) {
            //             if (!$this->containsSpecificServiceSwap($row, [34, 35]) &&  $this->containsSpecificServiceSwap($row, [56])) {
            //                 $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
            //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

            //                 if (($rowTotalTime + $newServiceTime) <= 8) {
            //                     $assignedRow = $rowNumber;
            //                     break;
            //                 }
            //             }
            //         }

            //         // If no row found, create a new one
            //         if (is_null($assignedRow)) {
            //             $assignedRow = $rowCounter++;
            //             $rows[$assignedRow] = [];
            //         }
            //     } elseif (in_array($serviceId, [36])) {
            //         foreach ($rows as $rowNumber => $row) {
            //             if ($this->containsSpecificServiceSwap($row, [36])) {
            //                 $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
            //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

            //                 if (($rowTotalTime + $newServiceTime) <= 8) {
            //                     $assignedRow = $rowNumber;
            //                     break;
            //                 }
            //             }
            //         }
            //         if (is_null($assignedRow)) {
            //             $assignedRow = $rowCounter++;
            //             $rows[$assignedRow] = [];
            //         }
            //     }
            //     // Handling for general services (other than 37, 36, 56)
            //     else {
            //         foreach ($rows as $rowNumber => $row) {
            //             if ($this->containsSpecificServiceSwap($row, [37])) {
            //                 continue;
            //             }

            //             $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
            //             $lastService = end($row);
            //             $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

            //             if (!$this->isGapTooLargeSwap($lastEndTime, $timeIn) && !$this->isOverlapSwap($timeIn, $timeOut, $row) && $this->isSingleGapAllowedSwap($row, $timeIn)) {
            //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

            //                 if (($rowTotalTime + $newServiceTime) <= 8) {
            //                     $assignedRow = $rowNumber;
            //                     break;
            //                 }
            //             }
            //         }
            //         if (is_null($assignedRow)) {
            //             $assignedRow = $rowCounter++;
            //             $rows[$assignedRow] = [];
            //         }
            //     }

            //     // Assign the service to the row
            //     $rows[$assignedRow][] = $service;

            //     // Update the database with the row assignment
            //     DB::table('staff_sequences')
            //         ->where('id', $service->id)
            //         ->update(['row' => $assignedRow]);
            // }

            // // Assign service 37 at the end using the same logic as before
            // foreach ($service37 as $service) {
            //     $timeIn = Carbon::parse($service->sla_time_in);
            //     $timeOut = Carbon::parse($service->sla_time_out);
            //     $assignedRow = null;

            //     // Check for already assigned rows for 37 services
            //     foreach ($rows as $rowNumber => $row) {
            //         if ($this->containsSpecificServiceSwap($row, [37]) && !$this->isOverlapSwap($timeIn, $timeOut, $row)) {
            //             $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
            //             $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

            //             if (($rowTotalTime + $newServiceTime) <= 16) {
            //                 $assignedRow = $rowNumber;
            //                 break;
            //             }
            //         }
            //     }

            //     // If no row found, create a new one
            //     if (is_null($assignedRow)) {
            //         $assignedRow = $rowCounter++;
            //         $rows[$assignedRow] = [];
            //     }

            //     // Assign the service to the row
            //     $rows[$assignedRow][] = $service;

            //     // Update the database with the row assignment
            //     DB::table('staff_sequences')->where('id', $service->id)->update(['row' => $assignedRow]);
            // }

            // // Assign service 37 at the end using the same logic as before
            // foreach ($specialServices as $service) {
            //     $timeIn = Carbon::parse($service->sla_time_in);
            //     $timeOut = Carbon::parse($service->sla_time_out);
            //     $assignedRow = null;

            //     // Check for already assigned rows for 37 services
            //     foreach ($rows as $rowNumber => $row) {
            //         if ($this->containsSpecificServiceSwap($row, [38, 57]) && !$this->isOverlapSwap($timeIn, $timeOut, $row)) {
            //             $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
            //             $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

            //             if (($rowTotalTime + $newServiceTime) <= 12) {
            //                 $assignedRow = $rowNumber;
            //                 break;
            //             }
            //         }
            //     }

            //     // If no row found, create a new one
            //     if (is_null($assignedRow)) {
            //         $assignedRow = $rowCounter++;
            //         $rows[$assignedRow] = [];
            //     }

            //     // Assign the service to the row
            //     $rows[$assignedRow][] = $service;

            //     // Update the database with the row assignment
            //     DB::table('staff_sequences')->where('id', $service->id)->update(['row' => $assignedRow]);
            // }


            // $assignEmpSequences = StaffSequence::where('employee_id', '!=', null)
            //     ->where('date', $date)
            //     ->where('airport_id', $airport_id)
            //     ->select('row', 'employee_id')
            //     ->groupBy('row', 'employee_id')
            //     ->get();

            // $assignEmpSequences->map(function ($assignEmpSequence) use ($date, $airport_id) {
            //     StaffSequence::where('row', $assignEmpSequence->row)
            //         ->where('airport_id', $airport_id)
            //         ->where('date', $date)
            //         ->update(['employee_id' => $assignEmpSequence->employee_id, 'row' => 0]);

            //     $this->addEmptyRow($date, $airport_id, $assignEmpSequence->row);
            //     $this->rowdDeleteOrArange($assignEmpSequence->row, $date, $airport_id);
            // });
        }
        if (isset($rows)) {
            foreach ($rows as $rowNumber => $row) {
                $rowTotalTime = $this->calculateRowTotalTimeSwap($row);

                if ($rowTotalTime < 2) { // Row has less than 4 hours
                    DB::table('staff_sequences')
                        ->where('row', $rowNumber)
                        ->where('date', $date)
                        ->where('airport_id', $airport_id)
                        ->update(['row' => $rowCounter, 'left_out' => 1]); // Assign row as 0 (remove)
                }
            }
        }

        $this->again2($date, $airport_id, $rowCounter);
    }


    public function again2($date, $airport_id, $rowCounter)
    {
        $services = StaffSequence::with('slaService.airlineSla')
            ->where('row', null)
            ->where('date', $date)
            ->where('airport_id', $airport_id)
            ->get();
        if (count($services) > 0) {
            $services = $services->sortBy(function ($service) {
                return [
                    Carbon::parse($service->sla_time_in),
                    $service->flight_id,
                    // $service->loop_count,
                    // $service->slaService->airlineSla->services->position ?? 50,
                ];
            });

            $rows = []; // Array to store row data
            $rowCounter = $rowCounter + 1; // Start row numbering at 1

            // Separate services with IDs 38, 57, and 37 for later assignment
            $specialServices = $services->filter(function ($service) {
                return in_array($service->slaService->airlineSla->service_id, [38, 57]);
            });
            $service37 = $services->filter(function ($service) {
                return $service->slaService->airlineSla->service_id == 37;
            });
            $otherServices = $services->reject(function ($service) {
                return in_array($service->slaService->airlineSla->service_id, [36, 56, 38, 57, 37]);
            });
            $otherServices2 = $services->filter(function ($service) {
                return in_array($service->slaService->airlineSla->service_id, [36, 56]);
            });




            // // Assign general and specific services (other than 38, 57, and 37)
            // foreach ($otherServices as $service) {
            //     $timeIn = Carbon::parse($service->sla_time_in);
            //     $timeOut = Carbon::parse($service->sla_time_out);
            //     $serviceId = $service->slaService->airlineSla->service_id;

            //     $assignedRow = null;

            //     // Handling for overlapping services (36, 56)
            //     if (in_array($serviceId, [56])) {
            //         $assignedRow = null;

            //         // Try to find a row that contains a service of ID 56 but not exceeding 5 services
            //         foreach ($rows as $rowNumber => $row) {
            //             if (!$this->containsSpecificServiceSwap($row, [34, 35]) &&  $this->containsSpecificServiceSwap($row, [56])) {
            //                 $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
            //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

            //                 if (($rowTotalTime + $newServiceTime) <= 8) {
            //                     $assignedRow = $rowNumber;
            //                     break;
            //                 }
            //             }
            //         }

            //         // If no row found, create a new one
            //         if (is_null($assignedRow)) {
            //             $assignedRow = $rowCounter++;
            //             $rows[$assignedRow] = [];
            //         }
            //     } elseif (in_array($serviceId, [36])) {
            //         foreach ($rows as $rowNumber => $row) {
            //             if ($this->containsSpecificServiceSwap($row, [36])) {
            //                 $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
            //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;
            //                 if (($rowTotalTime + $newServiceTime) <= 8) {
            //                     $assignedRow = $rowNumber;
            //                     break;
            //                 }
            //             }
            //         }
            //         if (is_null($assignedRow)) {
            //             $assignedRow = $rowCounter++;
            //             $rows[$assignedRow] = [];
            //         }
            //     }
            //     // Handling for general services (other than 37, 36, 56)
            //     else {
            //         foreach ($rows as $rowNumber => $row) {
            //             if ($this->containsSpecificServiceSwap($row, [37])) {
            //                 continue;
            //             }

            //             $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
            //             $lastService = end($row);
            //             $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

            //             if (!$this->isGapTooLargeSwap($lastEndTime, $timeIn) && !$this->isOverlapSwap($timeIn, $timeOut, $row) && $this->isSingleGapAllowedSwap($row, $timeIn)) {
            //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

            //                 if (($rowTotalTime + $newServiceTime) <= 8) {
            //                     $assignedRow = $rowNumber;
            //                     break;
            //                 }
            //             }
            //         }
            //         if (is_null($assignedRow)) {
            //             $assignedRow = $rowCounter++;
            //             $rows[$assignedRow] = [];
            //         }
            //     }

            //     // Assign the service to the row
            //     $rows[$assignedRow][] = $service;

            //     // Update the database with the row assignment
            //     DB::table('staff_sequences')
            //         ->where('id', $service->id)
            //         ->update(['row' => $assignedRow]);
            // }


            // Assign general and specific services (other than 38, 57, and 37)
            foreach ($otherServices2 as $service) {
                $timeIn = Carbon::parse($service->sla_time_in);
                $timeOut = Carbon::parse($service->sla_time_out);
                $serviceId = $service->slaService->airlineSla->service_id;

                $assignedRow = null;

                // Handling for overlapping services (36, 56)
                if (in_array($serviceId, [56])) {
                    $assignedRow = null;

                    // Try to find a row that contains a service of ID 56 but not exceeding 5 services
                    foreach ($rows as $rowNumber => $row) {
                        if (!$this->containsSpecificServiceSwap($row, [34, 35]) &&  $this->containsSpecificServiceSwap($row, [56])) {
                            $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
                            $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

                            if (($rowTotalTime + $newServiceTime) <= 8) {
                                $assignedRow = $rowNumber;
                                break;
                            }
                        }
                    }

                    // If no row found, create a new one
                    if (is_null($assignedRow)) {
                        $assignedRow = $rowCounter++;
                        $rows[$assignedRow] = [];
                    }
                } elseif (in_array($serviceId, [36])) {
                    foreach ($rows as $rowNumber => $row) {
                        if ($this->containsSpecificServiceSwap($row, [36])) {
                            $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
                            $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

                            if (($rowTotalTime + $newServiceTime) <= 8) {
                                $assignedRow = $rowNumber;
                                break;
                            }
                        }
                    }
                    if (is_null($assignedRow)) {
                        $assignedRow = $rowCounter++;
                        $rows[$assignedRow] = [];
                    }
                }
                // Handling for general services (other than 37, 36, 56)
                else {
                    foreach ($rows as $rowNumber => $row) {
                        if ($this->containsSpecificServiceSwap($row, [37])) {
                            continue;
                        }

                        $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
                        $lastService = end($row);
                        $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

                        if (!$this->isGapTooLargeSwap($lastEndTime, $timeIn) && !$this->isOverlapSwap($timeIn, $timeOut, $row) && $this->isSingleGapAllowedSwap($row, $timeIn)) {
                            $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

                            if (($rowTotalTime + $newServiceTime) <= 8) {
                                $assignedRow = $rowNumber;
                                break;
                            }
                        }
                    }
                    if (is_null($assignedRow)) {
                        $assignedRow = $rowCounter++;
                        $rows[$assignedRow] = [];
                    }
                }

                // Assign the service to the row
                $rows[$assignedRow][] = $service;

                // Update the database with the row assignment
                DB::table('staff_sequences')
                    ->where('id', $service->id)
                    ->update(['row' => $assignedRow, 'others' => 1]);
            }

            // Assign service 37 at the end using the same logic as before
            foreach ($service37 as $service) {
                $timeIn = Carbon::parse($service->sla_time_in);
                $timeOut = Carbon::parse($service->sla_time_out);
                $assignedRow = null;

                // Check for already assigned rows for 37 services
                foreach ($rows as $rowNumber => $row) {
                    if ($this->containsSpecificServiceSwap($row, [37]) && !$this->isOverlapSwap($timeIn, $timeOut, $row)) {
                        $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
                        $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

                        if (($rowTotalTime + $newServiceTime) <= 16) {
                            $assignedRow = $rowNumber;
                            break;
                        }
                    }
                }

                // If no row found, create a new one
                if (is_null($assignedRow)) {
                    $assignedRow = $rowCounter++;
                    $rows[$assignedRow] = [];
                }

                // Assign the service to the row
                $rows[$assignedRow][] = $service;

                // Update the database with the row assignment
                DB::table('staff_sequences')->where('id', $service->id)->update(['row' => $assignedRow, 'others' => 1]);
            }

            // Assign service 37 at the end using the same logic as before
            foreach ($specialServices as $service) {
                $timeIn = Carbon::parse($service->sla_time_in);
                $timeOut = Carbon::parse($service->sla_time_out);
                $assignedRow = null;

                // Check for already assigned rows for 37 services
                foreach ($rows as $rowNumber => $row) {
                    if ($this->containsSpecificServiceSwap($row, [38, 57]) && !$this->isOverlapSwap($timeIn, $timeOut, $row)) {
                        $rowTotalTime = $this->calculateRowTotalTimeSwap($row);
                        $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

                        if (($rowTotalTime + $newServiceTime) <= 12) {
                            $assignedRow = $rowNumber;
                            break;
                        }
                    }
                }

                // If no row found, create a new one
                if (is_null($assignedRow)) {
                    $assignedRow = $rowCounter++;
                    $rows[$assignedRow] = [];
                }

                // Assign the service to the row
                $rows[$assignedRow][] = $service;

                // Update the database with the row assignment
                DB::table('staff_sequences')->where('id', $service->id)->update(['row' => $assignedRow, 'others' => 1]);
            }


            $assignEmpSequences = StaffSequence::where('employee_id', '!=', null)
                ->where('date', $date)
                ->where('airport_id', $airport_id)
                ->select('row', 'employee_id')
                ->groupBy('row', 'employee_id')
                ->get();

            $assignEmpSequences->map(function ($assignEmpSequence) use ($date, $airport_id) {
                StaffSequence::where('row', $assignEmpSequence->row)
                    ->where('airport_id', $airport_id)
                    ->where('date', $date)
                    ->update(['employee_id' => $assignEmpSequence->employee_id, 'row' => 0]);

                $this->addEmptyRow($date, $airport_id, $assignEmpSequence->row);
                $this->rowdDeleteOrArange($assignEmpSequence->row, $date, $airport_id);
            });
        }
        // if (isset($rows)) {
        //     foreach ($rows as $rowNumber => $row) {
        //         $rowTotalTime = $this->calculateRowTotalTimeSwap($row);

        //         if ($rowTotalTime < 2) { // Row has less than 4 hours
        //             DB::table('staff_sequences')
        //                 ->where('row', $rowNumber)
        //                 ->where('date', $date)
        //                 ->where('airport_id', $airport_id)
        //                 ->update(['row' => $rowCounter]); // Assign row as 0 (remove)
        //         }
        //     }
        // }
    }







    public  function calculateRowTotalTimeSwap($row)
    {
        $totalTime = 0;
        $lastEndTime = null;

        foreach ($row as $service) {


            $startTime = Carbon::parse($service->sla_time_in);
            $endTime = Carbon::parse($service->sla_time_out);

            // If there is a gap, add that gap time
            if ($lastEndTime && $startTime->gt($lastEndTime)) {
                $totalTime += $startTime->diffInMinutes($lastEndTime);
            }

            // Add service duration
            $totalTime += $startTime->diffInMinutes($endTime);
            $lastEndTime = $endTime;
        }

        return $totalTime / 60; // Convert to hours
    }

    // Function to check for time overlaps
    // public function isOverlapSwap($timeIn, $timeOut, $row)
    // {
    //     foreach ($row as $assignedService) {
    //         $existingIn = Carbon::parse($assignedService->sla_time_in);
    //         $existingOut = Carbon::parse($assignedService->sla_time_out);

    //         if ($timeIn->lt($existingOut) && $timeOut->gt($existingIn)) {
    //             return true;
    //         }
    //     }
    //     return false;
    // }

    // Function to check if a row contains services with specific service IDs
    public function containsSpecificServiceSwap($row, $serviceIds)
    {
        foreach ($row as $service) {
            if (in_array($service->slaService->airlineSla->service_id, $serviceIds)) {
                return true;
            }
        }
        return false;
    }

    // Function to check if a gap exceeds 1 hour
    public function isGapTooLargeSwap($lastEndTime, $currentStartTime)
    {
        return $lastEndTime && $currentStartTime->diffInMinutes($lastEndTime) > 120;
    }

    public function isSingleGapAllowedSwap($row, $currentStartTime)
    {
        $lastEndTime = null;
        $gapCount = 0;

        foreach ($row as $service) {
            $startTime = Carbon::parse($service->sla_time_in);
            $endTime = Carbon::parse($service->sla_time_out);

            if ($lastEndTime && $this->isGapTooLargeSwap($lastEndTime, $startTime)) {
                $gapCount++;
                if ($gapCount > 1) {
                    return false; // More than one gap found
                }
            }

            $lastEndTime = $endTime;
        }

        return true; // Only one gap allowed
    }

    // Function to check if a row contains 5 or more services, specifically for ID 56
    public function isMaxServicesReachedSwap($row, $serviceId)
    {
        if ($serviceId == 56) {
            return count($row) >= 10; // Allow no more than 5 services of ID 56 in a row
        }
        return false;
    }
















    public function changeRow(Request $request)
    {
        $request->validate([
            'staff_sequences_id' => 'required',
            'row'                => 'required',
            'date'               => 'required',
            'airport_id'         => 'required',
        ]);

        $startDate              = Carbon::parse($request->get('date'));
        $endDate                = Carbon::parse($request->get('date'));
        $airport_id             = $request->get('airport_id');
        $row                    = $request->get('row');
        $staff_sequences_id     = $request->get('staff_sequences_id');
        $employee_id     = $request->get('employee_id');
        $add_line     = $request->get('add_line');

        $lines = StaffSequence::where('is_active', 1)
            ->where('airport_id', $airport_id)
            ->where('row', '!=', null)
            ->select('row')
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('row')
            ->orderBy('row')
            ->get();
        $employees = Employee::where('is_active', 1)->where('airport_id', $airport_id)->get();
        return view('pages.staff-sequence.modals.change_line', compact('lines', 'row', 'staff_sequences_id', 'employees', 'employee_id', 'airport_id', 'add_line'));
    }

    public function addRow(Request $request)
    {
        $request->validate([
            'staff_sequences_id' => 'required',
            'row'                => 'required',
            'date'               => 'required',
            'airport_id'         => 'required',
        ]);

        $startDate              = Carbon::parse($request->get('date'));
        $endDate                = Carbon::parse($request->get('date'));
        $jsonData               = [];
        $airport_id             = $request->get('airport_id');
        $row                    = $request->get('row');
        $staff_sequences_id     = $request->get('staff_sequences_id');

        $lines = StaffSequence::where('is_active', 1)
            ->where('airport_id', $airport_id)
            ->where('row', '!=', null)
            ->whereNotIn('row', [300, 495, 494, 493, 491, 497, 496, 498, 490, 499, 492, 489, 487, 488, 486, 485, 484, 483, 482])
            ->select('row')
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('row')
            ->orderBy('row')
            ->get();
        return view('pages.staff-sequence.modals.add_row', compact('lines', 'row', 'staff_sequences_id', 'airport_id'));
    }

    public function addRowUpdate(Request $request)
    {
        $request->validate([
            'after_row'  => 'required',
            'airport_id' => 'required',
            'date'       => 'required',
        ]);

        DB::beginTransaction();
        try {
            $after_row  = $request->get('after_row');
            $airport_id = $request->get('airport_id');
            $date       = Carbon::parse($request->get('date'));

            $this->addNewRow($date, $airport_id, $after_row);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Updated ']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => false, 'message' => 'something went wrong. ']);
        }
    }

    private function addNewRow($date, $airport_id, $after_row)
    {
        $lines      = StaffSequence::where('row', '>', $after_row)
            ->where('airport_id', $airport_id)
            ->whereNotIn('row', [498])
            ->where('date', $date)
            ->get();

        $lines->map(function ($lines) use ($after_row) {
            if ($lines) {
                $lines->row = $lines->row + 1;
                $lines->save();
            }
        });
        $newRow =  $this->addEmptyRow($date, $airport_id, $after_row + 1);

        return $newRow;
    }

    private function rearrangeRow($after_row, $airport_id, $date)
    {
        $lines      = StaffSequence::where('row', '>', $after_row)
            ->where('airport_id', $airport_id)
            ->whereNotIn('row', [498])
            ->where('date', $date)
            ->get();

        $lines->map(function ($lines) use ($after_row) {
            if ($lines) {
                $lines->row = $lines->row - 1;
                $lines->save();
            }
        });
    }

    public function addTerminalGap(Request $request)
    {
        $request->validate([
            'staff_sequences_id' => 'required',
            'row'                => 'required',
            'date'               => 'required',
            'airport_id'         => 'required',
        ]);

        $date              = Carbon::parse($request->get('date'))->format('Y-m-d');
        $airport_id        = $request->get('airport_id');
        $row               = $request->get('row');
        $staff_sequence_id = $request->get('staff_sequences_id');

        $current = StaffSequence::find($staff_sequence_id);

        if (!$current) {
            return response()->json(['success' => false, 'message' => 'Staff sequence not found.'], 404);
        }

        // Fetch all sequences on the same day and row to help find next
        $allSequences = StaffSequence::where('is_active', 1)
            ->where('date', $date)
            ->where('airport_id', $airport_id)
            ->where('row', $row)
            ->get();
        // dd($allSequences,$current);
        // Get the next SLA (on same row & date)
        $next = $this->findNextSla($allSequences, $current);

        if (!$next) {
            return response()->json(['success' => false, 'message' => 'No next SLA found for terminal gap.']);
        }

        if ($current->terminal_name === $next->terminal_name) {
            return response()->json(['success' => false, 'message' => 'Both SLAs are in the same terminal, no gap needed.']);
        }

        $distance = TerminalDistance::where('airport_id', $airport_id)
            ->where('terminal_from', $current->terminal_name)
            ->where('terminal_to', $next->terminal_name)
            ->value('distance');

        // $gapStart = Carbon::parse($current->sla_time_out);
        $gapStart = Carbon::parse($current->sla_time_out);
        $gapEnd   = Carbon::parse($current->sla_time_out)->copy()->addMinutes($distance ?? 20);
        $gapMins  = $gapStart->diffInMinutes($gapEnd);

        // if ($gapMins < 20) {
        //     return response()->json(['success' => false, 'message' => 'Gap is less than 20 minutes, not valid for terminal gap.']);
        // }

        $terminalGap = StaffSequence::create([
            'row'           => $row,
            // 'shift_id'      => $current->shift_id,
            'airport_id'    => $airport_id,
            'airline_id'    => $next->airline_id ?? $current->airline_id,
            // 'airline_id'    => 0,
            'date'          => $date,
            'flight_no'     => $next->flight_no ?? $current->flight_no,
            // 'flight_no'     => 0,
            'flight_id'     => $next->flight_id ?? $current->flight_id,
            'is_break'      => false,
            'is_travel'     => true,
            'sla_time_in'   => $gapStart,
            'sla_time_out'  => $gapEnd,
            'terminal_name' => $current->terminal_name . '→' . $next->terminal_name,
            // 'terminal_name' => $next->terminal_name,
            'is_active'     => true,
            'loop_count'    => 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Terminal gap added.',
            'gap'     => $terminalGap,
        ]);
    }


    public function addbreak(Request $request)
    {
        $request->validate([
            'staff_sequences_id' => 'required',
            'row'                => 'required',
            'date'               => 'required',
            'airport_id'         => 'required',
        ]);

        $date              = Carbon::parse($request->get('date'))->format('Y-m-d');
        $airport_id        = $request->get('airport_id');
        $row               = $request->get('row');
        $staff_sequence_id = $request->get('staff_sequences_id');

        // Get current sequence
        $current = StaffSequence::where('is_active', 1)
            ->where('id', $staff_sequence_id)
            ->first();

        if (!$current) {
            return response()->json(['error' => 'Staff sequence not found'], 404);
        }

        // Fetch all sequences for that day/row to use with findNextSla
        $allSequences = StaffSequence::where('is_active', 1)
            ->where('date', $date)
            ->where('airport_id', $airport_id)
            ->where('row', $row)
            ->get();
        // Use your helper to find the next SLA
        $nextSla = $this->findNextSla($allSequences, $current);

        // Break timing: starts after current
        $breakStart = Carbon::parse($current->sla_time_out);
        $breakEnd   = $breakStart->copy()->addMinutes(30); // Or configurable

        // Use nextSla if available, otherwise fallback to current
        $source = $nextSla ?? $current;

        $breakSequence = StaffSequence::create([
            'row'           => $row,
            // 'shift_id'      => $source->shift_id,
            'airport_id'    => $airport_id,
            'airline_id'    => $source->airline_id,
            'date'          => $date,
            'flight_no'     => $source->flight_no,
            'flight_id'     => $source->flight_id,
            'is_break'      => true,
            'sla_time_in'   => $breakStart,
            'sla_time_out'  => $breakEnd,
            'terminal_name' => $source->terminal_name,
            'is_active'     => true,
            'loop_count'    => 1,
        ]);

        return response()->json([
            'message' => 'Break added.',
            'break' => $breakSequence,
        ]);
    }

    public function removeBreak(Request $request)
    {
        $request->validate([
            'staff_sequences_id' => 'required|integer',
        ]);

        $sequenceId = $request->get('staff_sequences_id');

        $sequence = StaffSequence::find($sequenceId);

        if (!$sequence || !$sequence->is_active) {
            return response()->json(['success' => false, 'message' => 'Sequence not found or already inactive.'], 404);
        }

        // Ensure it's either a break or terminal gap
        if (!$sequence->is_break && !$sequence->is_travel) {
            return response()->json(['success' => false, 'message' => 'This sequence is not a break or terminal gap.'], 400);
        }

        $sequence->is_active = 0;
        $sequence->save();

        return response()->json([
            'success' => true,
            'message' => ($sequence->is_travel ? 'Terminal gap' : 'Break') . ' removed.',
        ]);
    }


    public function swapRow(Request $request)
    {
        $request->validate([
            'staff_sequences_id' => 'required',
            'row'                => 'required',
            'date'               => 'required',
            'airport_id'         => 'required',
        ]);
        $startDate              = Carbon::parse($request->get('date'));
        $endDate                = Carbon::parse($request->get('date'));
        $airport_id             = $request->get('airport_id');
        $row                    = $request->get('row');
        $staff_sequences_id     = $request->get('staff_sequences_id');

        $lines = StaffSequence::where('is_active', 1)
            ->where('airport_id', $airport_id)
            ->where('row', '!=', null)
            ->whereNotIn('row', [300, 495, 494, 493, 491, 497, 496, 498, 490, 499, 492, 489, 487, 488, 486, 485, 484, 483, 482])
            ->select('row')
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('row')
            ->orderBy('row')
            ->get();
        return view('pages.staff-sequence.modals.swap_row', compact('lines', 'row', 'staff_sequences_id', 'airport_id'));
    }

    public function swapRowUpdate(Request $request)
    {
        $request->validate([
            'staff_sequences_id' => 'required',
            'row_number_from'    => 'required',
            'row_number_to'      => 'required',
            'airport_id'      => 'required',
            'date'      => 'required',
        ]);
        DB::beginTransaction();
        try {
            $id        = $request->get('staff_sequences_id');
            $row_from  = $request->get('row_number_from');
            $row_to    = $request->get('row_number_to');
            $airport_id = $request->get('airport_id');
            $date       = Carbon::parse($request->get('date'));

            $lines_from     = StaffSequence::where('row', $row_from)->where('airport_id', $airport_id)->where('date', $date)->get();
            $lines_to       = StaffSequence::where('row', $row_to)->where('airport_id', $airport_id)->where('date', $date)->get();

            $lines_from->map(function ($lines_from) use ($row_to) {
                if ($lines_from) {
                    $lines_from->row = $row_to;
                    $lines_from->save();
                }
            });

            $lines_to->map(function ($lines_to) use ($row_from) {
                if ($lines_to) {
                    $lines_to->row = $row_from;
                    $lines_to->save();
                }
            });
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Updated ']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => false, 'message' => 'something went wrong. ']);
        }
    }

    public function changeRowUpdate(Request $request)
    {
        $request->validate([
            'staff_sequences_id' => 'required',
            'row_number'         => 'required',
        ]);
        $id   = $request->get('staff_sequences_id');
        $row  = $request->get('row_number');
        $airport_id  = $request->get('airport_id');
        $employee_id  = $request->get('employee_id');
        $date  = Carbon::parse($request->get('date'));
        $rowData = explode('-', $row);
        if ($id == 0) {
            $getStaffSequences = StaffSequence::where('row', $rowData[1])
                ->where('airport_id', $airport_id)
                ->where('date', $date)
                ->where('sla_id', '!=', null)
                ->get();
            $left = 0;
            foreach ($getStaffSequences as $key => $getStaffSequence) {
                $airline_id = $getStaffSequence->airline_id;


                $employee = Employee::with('staffAirlineServices')
                    ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
                        $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', Null);
                    })
                    ->where('is_active', 1)
                    ->where('id', $employee_id)
                    ->first();

                if (isset($employee) && $employee->staffAirlineServices()->where('service_id', $getStaffSequence->slaService->airlineSla->service_id)->where('airline_id', $airline_id)->exists()) {
                    $getStaffSequences = StaffSequence::where('id', $getStaffSequence->id)
                        ->update(['employee_id' => $employee_id, 'row' => 0]);
                } else {
                    $left = 1;
                }
            }
            if ($left == 1) {
                return response()->json(['success' => true, 'message' => 'Some Services are not attached. ']);
            } else {
                return response()->json(['success' => true, 'message' => 'All Services are attached ']);
            }
        } else {
            if ($rowData[0] == 'emp') {

                $staffSequence = StaffSequence::where('id', $id)->first();
                $airline_id    = $staffSequence->airline_id;
                $employee = Employee::with('staffAirlineServices')
                    ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
                        $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', Null);
                    })
                    ->where('is_active', 1)
                    ->where('id', $rowData[1])
                    ->first();

                if (isset($employee) && $employee->staffAirlineServices()->where('service_id', $staffSequence->slaService->airlineSla->service_id)->where('airline_id', $airline_id)->exists()) {
                    StaffSequence::where('id', $id)->update(['employee_id' => $rowData[1], 'row' => 0]);
                } else {
                    return response()->json(['success' => false, 'message' => 'Not Allowed. ']);
                }
                //StaffSequence::where('id', $id)->update(['employee_id' => $rowData[1], 'row' => 0]);
            } else {
                StaffSequence::where('id', $id)->update(['row' => $rowData[1], 'employee_id' => 0]);
            }
        }
        return response()->json(['success' => true, 'message' => 'Updated ']);
    }

    public function staffSequenceDraff(Request $request)
    {
        $request->validate([
            'airport_id' => 'required',
            'date'       => 'required',
        ]);
        $airport_id = $request->get('airport_id');
        $date       = Carbon::parse($request->get('date'));
        $dayOfWeek  = $date->format('l');
        $dayOfWeek  = $date->dayName;

        $staffSequences = StaffSequence::where('airport_id', $airport_id)
            ->where('date', $date)
            ->where('row', '!=', null)
            ->get();

        $data = $staffSequences->map(function ($sequence) use ($dayOfWeek) {
            return [
                'row'                 => $sequence->row,
                'day'                 => $dayOfWeek,
                'flight_no'           => $sequence->flight_no,
                'loop_count'          => $sequence->loop_count,
                'sla_time_in'         => $sequence->sla_time_in,
                'sla_time_out'        => $sequence->sla_time_out,
                'sla_id'              => $sequence->sla_id,
                'airline_id'          => $sequence->airline_id,
                'airport_id'          => $sequence->airport_id,
                'dep_service'         => $sequence->dep_service,
                'arr_service'         => $sequence->arr_service,
                'turn_around_service' => $sequence->turn_around_service,
            ];
        })->toArray();
        StaffSequencesDraff::where('airport_id', $airport_id)->where('day', $dayOfWeek)->delete();
        StaffSequencesDraff::insert($data);
        return response()->json(['success' => true, 'message' => 'Updated']);
    }

    public function deleteRow(Request $request)
    {
        $request->validate([
            'row'        => 'required',
            'date'       => 'required',
            'airport_id' => 'required',
        ]);
        $date        = Carbon::parse($request->get('date'));
        $airport_id  = $request->get('airport_id');
        $row         = $request->get('row');

        $status = $this->rowdDeleteOrArange($row, $date, $airport_id);

        if ($status == true) {
            return response()->json(['success' => true, 'message' => 'Deleted']);
        } else {
            return response()->json(['success' => false, 'message' => 'Not Allowed To Delete. ']);
        }
    }

    public function rowdDeleteOrArange($row, $date, $airport_id)
    {
        $lines = StaffSequence::where('airport_id', $airport_id)
            ->where('row', $row)
            ->where('date', $date)
            ->get();
        if (count($lines) == 1) {
            foreach ($lines as $line) {
                if ($line->sla_id == null && $line->flight_id == null) {
                    StaffSequence::where('id', $line->id)->delete();

                    $lines      = StaffSequence::where('row', '>', $row)
                        ->where('airport_id', $airport_id)
                        ->where('date', $date)
                        ->get();

                    $lines->map(function ($lines) {
                        if ($lines) {
                            $lines->row = $lines->row - 1;
                            $lines->save();
                        }
                    });
                    return true;
                }
            }
        }
        return false;
    }

    public function addEmptyRow($date, $airport_id, $row)
    {
        $jsonData = [
            'date'                => $date,
            'row'                 => $row,
            'airport_id'          => $airport_id,
            'dep_service'         =>  0,
            'arr_service'         =>  0,
            'turn_around_service' => 0,
            'is_active'           => 1,
            'created_at'          => now(),
            'updated_at'          => now(),
        ];
        if ($jsonData) {
            return StaffSequence::create($jsonData);
        }
    }


    public function slaDetails(Request $request)
    {
        $request->validate([
            'employee_id' => 'required'
        ]);

        $employee_id      = $request->get('employee_id');
        $userDetail       = Employee::with('staffAirlineServices.airline', 'user.airport', 'staffAirlineServices')->where('id', $employee_id)->first();
        $staffAssignments = StaffAirport::where('employee_id', $employee_id)->get();
        $staffairlineIds  = $staffAssignments->unique('airline_id')->pluck('airline_id')->toArray();
        $airlines         = Airline::with(['airlineSlas'])->orderBy('name', 'asc')->get();
        $services         = Service::distinct('abbr')->orderBy('abbr')->get();

        return view('pages.staff-sequence.modals.sla_details', compact('userDetail', 'services', 'employee_id', 'staffairlineIds', 'airlines'));
    }

    public function employeeLineDrag(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'line_id'     => 'required',
            'date'        => 'required',
            'airport_id'  => 'required',
        ]);

        $startDate   = Carbon::parse($request->get('date'));
        $endDate     = Carbon::parse($request->get('date'));
        $airport_id  = $request->get('airport_id');
        $row         = $request->get('line_id');
        $employee_id = $request->get('employee_id');

        $lines = StaffSequence::where('is_active', 1)
            ->where('airport_id', $airport_id)
            ->where('row', $row)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        if ($lines->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No services found for this line.']);
        }

        $serviceIds = $lines->map(function ($line) {
            return $line->slaService->airlineSla->service_id ?? null;
        })->filter()->unique();

        $airline_id = $lines->first()->airline_id;

        $authorizedCount = Employee::where('id', $employee_id)
            ->where('is_active', 1)
            ->whereHas('staffAirlineServices', function ($query) use ($airport_id, $airline_id, $serviceIds) {
                $query->where('airport_id', $airport_id)
                    ->where('airline_id', $airline_id)
                    ->whereIn('service_id', $serviceIds);
            })
            ->withCount(['staffAirlineServices as matched_services' => function ($query) use ($airport_id, $airline_id, $serviceIds) {
                $query->where('airport_id', $airport_id)
                    ->where('airline_id', $airline_id)
                    ->whereIn('service_id', $serviceIds);
            }])
            ->first();

        if (!$authorizedCount || $authorizedCount->matched_services < $serviceIds->count()) {
            return response()->json(['success' => false, 'message' => 'Employee not authorized for services in this line.']);
        }

        foreach ($lines as $line) {
            $line->update(['employee_id' => $employee_id, 'row' => 0]);
        }

        return response()->json(['success' => true, 'message' => 'Services attached successfully.']);
    }
    // public function employeeLineDrag(Request $request)
    // {
    //     $request->validate([
    //         'employee_id'        => 'required',
    //         'line_id'            => 'required',
    //         'date'               => 'required',
    //         'airport_id'         => 'required',
    //     ]);
    //     $startDate              = Carbon::parse($request->get('date'));
    //     $endDate                = Carbon::parse($request->get('date'));
    //     $airport_id             = $request->get('airport_id');
    //     $row                    = $request->get('line_id');
    //     $employee_id            = $request->get('employee_id');

    //     $lines = StaffSequence::where('is_active', 1)
    //         ->where('airport_id', $airport_id)
    //         ->where('row', $row)
    //         ->whereBetween('date', [$startDate, $endDate])
    //         ->get();

    //     foreach ($lines as $key => $line) {
    //         $airline_id = $line->airline_id;
    //         $serviceMatch = Employee::where('id', $employee_id)
    //             ->where('is_active', 1)
    //             ->whereHas('staffAirlineServices', function ($query) use ($airport_id, $airline_id, $line) {
    //                 $query->where('airport_id', $airport_id)
    //                     ->where('airline_id', $airline_id)
    //                     ->where('service_id', $line->slaService->airlineSla->service_id);
    //             })
    //             ->exists();
    //         if ($serviceMatch) {
    //             StaffSequence::where('id', $line->id)
    //                 ->update(['employee_id' => $employee_id, 'row' => 0]);
    //         }
    //     }
    //     return response()->json(['success' => true, 'message' => 'Services attached. ']);
    // }

    public function staffRemoveSla(Request $request)
    {
        $employee_id        = $request->get('employee_id');
        $staff_sequences_id = $request->get('staff_sequences_id');

        $staffSequence = StaffSequence::with('slaService')->find($staff_sequences_id);

        if (!$staffSequence) {
            return response()->json([
                'success' => false,
                'message' => 'Staff Sequence not found.',
            ], 404);
        }

        $rowValue = 0;

        if ($staffSequence->shift_type == 1) {
            $staffSequence->delete();
        } else {
            $abbr = $staffSequence->slaService->abbr;


            $rowValue = 498;

            $staffSequence->update([
                'employee_id' => null,
                'row'         => $rowValue
            ]);
        }



        return response()->json([
            'success' => true,
            'message' => 'Service removed successfully.',
            'updated_row' => $rowValue
        ]);
    }
    // public function sequenceServiceDrag(Request $request)
    // {
    //     $request->validate([
    //         'employee_id'        => 'required',
    //         'staff_sequences'    => 'required|exists:staff_sequences,id',
    //     ]);
    //     $employee_id         = $request->get('employee_id');
    //     $staff_sequences_id  = $request->get('staff_sequences');
    //     $staffSequence       = StaffSequence::where('id', $staff_sequences_id)->first();
    //     $airline_id          = $staffSequence->airline_id;
    //     $airport_id          = $staffSequence->airport_id;
    //     $date                = $request->date;

    //     $serviceMatch = Employee::where('id', $employee_id)
    //         ->where('is_active', 1)
    //         ->whereHas('staffAirlineServices', function ($query) use ($airport_id, $airline_id, $staffSequence) {
    //             $query->where('airport_id', $airport_id)
    //                 ->where('airline_id', $airline_id)
    //                 ->where('service_id', $staffSequence->slaService->airlineSla->service_id);
    //         })
    //         ->exists();
    //     if ($serviceMatch) {
    //         // Convert date from "25-Aug-2025" to "2025-08-25" format
    //         $formattedDate = \Carbon\Carbon::createFromFormat('d-M-Y', $date)->toDateString();
    //         $this->updateTotalHoursByRow((string)$airport_id, $formattedDate);

    //         $staffSequence->update(['employee_id' => $employee_id, 'row' => 0]);
    //         return response()->json(['success' => true, 'message' => 'Services attached. ']);
    //     } else {
    //         return response()->json(['success' => false, 'message' => 'Services Not attached']);
    //     }
    // }
    public function sequenceServiceDrag(Request $request)
    {
        if ($request->staff_sequences == 0) {
            return response()->json([
                'success' => false,
                'message' => 'Please Drag Staff To Line',
            ]);
        }

        $request->validate([
            'employee_id'     => 'required',
            'staff_sequences' => 'required|exists:staff_sequences,id',
            'row'             => 'nullable|integer',
        ]);

        $employee_id        = $request->get('employee_id');
        $staff_sequences_id = $request->get('staff_sequences');
        $row                = $request->get('row');
        $staffSequence      = StaffSequence::find($staff_sequences_id);

        $airline_id         = $staffSequence->airline_id;
        $airport_id         = $staffSequence->airport_id;
        $date               = $request->date;

        $serviceMatch = Employee::where('id', $employee_id)
            ->where('is_active', 1)
            ->whereHas('staffAirlineServices', function ($query) use ($airport_id, $airline_id, $staffSequence) {
                $query->where('airport_id', $airport_id)
                    ->where('airline_id', $airline_id)
                    ->where('service_id', $staffSequence->slaService->airlineSla->service_id);
            })
            ->exists();
        $rowAssigneIn = StaffSequence::where('employee_id', $employee_id)
            ->where('date', \Carbon\Carbon::createFromFormat('d-M-Y', $date)->toDateString())
            ->where('airport_id', (string)$airport_id)
            ->value('row');

        if ($staffSequence->is_training == 0 && $serviceMatch) {
            return $this->assignSLA($staffSequence, $employee_id, $rowAssigneIn, $airport_id, $date);
        } elseif ($staffSequence->is_training == 1) {
            return $this->assignSLA($staffSequence, $employee_id, $rowAssigneIn, $airport_id, $date);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Services Not attached',
            ]);
        }
    }

    private function assignSLA($staffSequence, $employee_id, $rowAssigneIn, $airport_id, $date)
    {
        $staffSequence->update([
            'employee_id' => $employee_id,
            'row'         => $rowAssigneIn ?? $staffSequence->row,
        ]);
        $rosterSetting = RosterSetting::where('airport_id', $airport_id)->first();
        $formattedDate = \Carbon\Carbon::createFromFormat('d-M-Y', $date)->toDateString();
        $this->GraceperiodeSlaBar($airport_id, $formattedDate, $rosterSetting);
        // $this->updateTotalHoursByRow((string) $airport_id, $formattedDate);


        return response()->json([
            'success' => true,
            'message' => 'Services attached and row updated.',
        ]);
    }

    public function sequenceServiceDragLine(Request $request, SlaDurationService $slaDurationService)
    {
        $request->validate([
            'employee_id'        => 'required',
            'staff_sequences'    => 'required|exists:staff_sequences,id',
        ]);

        $employee_id         = $request->get('employee_id');
        $staff_sequences_id  = $request->get('staff_sequences');
        $data = StaffSequence::where('id', $staff_sequences_id)->first(['date', 'airport_id', 'sla_time_in', 'sla_time_out']);
        $rosterSetting = RosterSetting::where('airport_id', $data->airport_id)->first();
        $maxDutyMintues = $rosterSetting?->maximum_duty_hours ? $rosterSetting?->maximum_duty_hours : 600;
        $maxDutyHours = $maxDutyMintues / 60;

        $row = $employee_id;

        $result = $slaDurationService->calculateTotalDurationWithNewSla(
            $row,
            $data->sla_time_in,
            $data->sla_time_out,
            $data->date,
            $data->airport_id,
        );

        if (!$result['success']) {
            return response()->json(['success' => false, 'message' => $result['message']]);
        }

        $totalDuration = $result['totalDuration'];
        $force = $request->input('force', false);

        if ($totalDuration > $maxDutyHours && !$force) {
            return response()->json([
                'success' => false,
                'warning' => true,
                'message' => "Warning: Total duration exceeds " . round($maxDutyHours, 2) . " hours ($totalDuration hrs). Would You Like To Move?",
                'details' => $result['details'],
            ]);
        }
        if ($data) {
            $date = $data->date;
            $airportId = $data->airport_id;
            $rosterSetting = RosterSetting::where('airport_id', $airportId)->first();

            StaffSequence::where('id', $staff_sequences_id)->update(['row' => $employee_id]);

            $this->GraceperiodeSlaBar($airportId, $date, $rosterSetting);
            // $this->informationSlaBar($airportId, $date);
        }

        return response()->json([
            'success' => true,
            'message' => 'Services attached successfully.',
            'total_duration' => $totalDuration
        ]);
    }

    public function sequenceServiceMultiAssign(Request $request)
    {

        $request->validate([
            'employee_id'        => 'required',
            'sequences_ids' => 'required',
        ]);
        $employee_id         = $request->get('employee_id');
        $sequences_ids  = $request->get('sequences_ids');
        $success = 0;
        $failer = 0;
        foreach ($sequences_ids as $sequences_id) {
            $staffSequence       = StaffSequence::where('id', $sequences_id)->first();
            $airline_id          = $staffSequence->airline_id;
            $airport_id          = $staffSequence->airport_id;

            $serviceMatch = Employee::where('id', $employee_id)
                ->where('is_active', 1)
                ->whereHas('staffAirlineServices', function ($query) use ($airport_id, $airline_id, $staffSequence) {
                    $query->where('airport_id', $airport_id)
                        ->where('airline_id', $airline_id)
                        ->where('service_id', $staffSequence->slaService->airlineSla->service_id);
                })
                ->exists();
            if ($serviceMatch) {
                $success = 1;
                $staffSequence->update(['employee_id' => $employee_id, 'row' => 0]);
            } else {
                $failer = 1;
            }
        }
        if ($success == 1 && $failer == 0) {
            return response()->json(['success' => true, 'message' => 'Services attached. ']);
        } elseif ($success == 1 && $failer == 1) {
            return response()->json(['success' => true, 'message' => 'Some services attached and some are not. ']);
        } elseif ($success == 0 && $failer == 1) {
            return response()->json(['success' => false, 'message' => 'Services Not attached']);
        }
    }

    public function sequenceServiceMultiAssignLine(Request $request)
    {

        $request->validate([
            'line_id'       => 'required',
            'sequences_ids' => 'required',
        ]);
        $line_id        = $request->get('line_id');
        $sequences_ids  = $request->get('sequences_ids');
        $success = 0;
        $failer = 0;
        foreach ($sequences_ids as $sequences_id) {
            $staffSequence = StaffSequence::where('id', $sequences_id)->first();

            if ($staffSequence) {
                $success = 1;
                $staffSequence->update(['row' => $line_id]);
            } else {
                $failer = 1;
            }
        }
        if ($success == 1 && $failer == 0) {
            return response()->json(['success' => true, 'message' => 'Services attached. ']);
        } elseif ($success == 1 && $failer == 1) {
            return response()->json(['success' => true, 'message' => 'Some services attached and some are not. ']);
        } elseif ($success == 0 && $failer == 1) {
            return response()->json(['success' => false, 'message' => 'Services Not attached']);
        }
    }

    // public function assignShiftToStaffSequence($airportId, $date)
    // {
    //     $shifts = Shift::where('status', 1)->get(); // active shifts

    //     $unassignedSequences = StaffSequence::with(['slaService.airlineSla.services', 'flight'])
    //         ->whereNull('employee_id')
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotNull('sla_id')
    //         ->orderBy('sla_time_in')
    //         ->get();

    //     // Group sequences by flight
    //     $groupedByFlight = $unassignedSequences->groupBy('flight_id');

    //     foreach ($groupedByFlight as $flightId => $sequences) {
    //         if (!$flightId) continue;

    //         // Get min sla_time_in and max sla_time_out for this flight
    //         $startTime = $sequences->min('sla_time_in');
    //         $endTime   = $sequences->max('sla_time_out');
    //         $startTimeOnly = Carbon::parse($startTime)->format('H:i:s');
    //         $endTimeOnly   = Carbon::parse($endTime)->format('H:i:s');

    //         // $matchedShift = $shifts->first(function ($shift) use ($startTimeOnly, $endTimeOnly) {
    //         //     return $startTimeOnly >= $shift->start_time && $endTimeOnly <= $shift->end_time;
    //         // });
    //         $matchedShift = $shifts->filter(function ($shift) use ($startTimeOnly, $endTimeOnly) {
    //             return !(
    //                 $endTimeOnly < $shift->start_time || $startTimeOnly > $shift->end_time
    //             );
    //         })->sortBy(function ($shift) use ($startTimeOnly) {
    //             return abs(strtotime($shift->start_time) - strtotime($startTimeOnly));
    //         })->first();
    //         if ($matchedShift) {
    //             foreach ($sequences as $sequence) {
    //                 // dd($matchedShift, $sequence);
    //                 $sequence->shift_id = $matchedShift->id;
    //                 $sequence->save();
    //             }
    //         }
    //     }

    //     return response()->json(['message' => 'Shifts assigned successfully.']);
    // }

    // public function getFlightSlaTimeWindow($airportId, $date, $flight_id)
    // {
    //     // Get all sequences for this airport/date with flight info
    //     $sequences = StaffSequence::with('flight')
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->where('flight_id', $flight_id)
    //         ->whereNotNull('flight_id')
    //         ->whereNotNull('sla_time_in')
    //         ->whereNotNull('sla_time_out')
    //         ->get();
    //     // Group by flight
    //     $groupedByFlight = $sequences->groupBy('flight_id');

    //     $flightWindows = [];

    //     foreach ($groupedByFlight as $flightId => $slas) {
    //         // Parse and find earliest sla_time_in and latest sla_time_out
    //         $firstIn = null;
    //         $lastOut = null;

    //         foreach ($slas as $sla) {
    //             $in = strtotime("1970-01-01 " . date('H:i:s', strtotime($sla->sla_time_in)) . " UTC");
    //             $out = strtotime("1970-01-01 " . date('H:i:s', strtotime($sla->sla_time_out)) . " UTC");

    //             if ($firstIn === null || $in < $firstIn) {
    //                 $firstIn = $in;
    //             }

    //             if ($lastOut === null || $out > $lastOut) {
    //                 $lastOut = $out;
    //             }
    //         }

    //         // Convert back to H:i:s format
    //         $flightWindows[$flightId] = [
    //             'flight_id' => $flightId,
    //             'start_time' => date('H:i:s', $firstIn),
    //             'end_time' => date('H:i:s', $lastOut),
    //             'total_duration_minutes' => round(($lastOut - $firstIn) / 60, 2),
    //         ];
    //     }
    //     return $flightWindows;
    //     // return response()->json([
    //     //     'message' => 'Flight SLA time windows calculated',
    //     //     'windows' => $flightWindows,
    //     // ]);
    // }

    public function staffSequenceAutoGenerate(Request $request)
    {

        $request->validate([
            'date' => 'required',
            'airport_id' => 'required|exists:airports,id',
        ]);


        // dd($request->all());
        // $rawDepartments = $request->input('group_id');
        // $department = [];

        // foreach ($rawDepartments as $value) {
        //     if (str_contains($value, ',')) {
        //         $department = array_merge($department, explode(',', $value));
        //     } else {
        //         $department[] = $value;
        //     }
        // }
        // $department = array_unique(array_map('intval', $department));

        $airportId              = $request->get('airport_id');
        $rosterSetting = RosterSetting::where('airport_id', $airportId)->first();
        $date                   = Carbon::parse($request->get('date'))->toDateString();
        $department             = $request->group_id;
        $department_id             = $department;
        $airline_id             = $request->airline_id;
        $flightGroup            = $rosterSetting->flight_group ?? 0;
        $roster_type            = $request->roster_type;

        $employeesQuery = Employee::where('airport_id', $airportId);

        $department_type = $rosterSetting->department_type ?? null;
        $terminal_setting = $rosterSetting->terminal_setting ?? null;
        $employeeSLAs    = null;
        if (!is_null($department) && !empty($department) && $department_type == "by_staff") {
            $employeesQuery->whereIn('department_id', $department);
            $employeesIds = $employeesQuery->pluck('id')->toArray();
            $employeeSLAs = StaffAirlineSla::where('airport_id', $airportId)
                ->whereIn('staff_id', $employeesIds)
                ->get()
                ->groupBy('airline_id')
                ->map(function ($items) {
                    return $items->pluck('service_id')->unique()->values();
                })
                ->toArray();
        } else if (!is_null($department) && !empty($department) && $department_type == "by_sla") {
            $employeeSLAs = Service::whereIn('department_id', $department)
                ->pluck('id')
                ->unique()
                ->map(fn($id) => (string) $id) // 🔥 cast to string
                ->toArray();
        }

        $startDate = Carbon::parse($request->date);
        $endDate = Carbon::parse($request->endDate);
        $datesArray = $startDate->daysUntil($endDate)->toArray();
        $singleLineSlas = $rosterSetting->single_line_services ?? 0;
        $assigned_services = $rosterSetting->assigned_services ?? 0;




        foreach ($datesArray as $item) {
            $date                   = $item->toDateString();
            $startDate              = $item;
            $endDate                = $item->copy()->setTime(11, 59, 59);


            $this->createStaffSequence($request->airport_id, $startDate, $endDate, null, $roster_type, $rosterSetting, $airline_id);

            $this->staffSequenceAutoAssign($airportId, $date, $employeeSLAs, $flightGroup, $airline_id, $rosterSetting, $department_id);

            $this->repackSlasFromTRC($airportId, $date, $singleLineSlas, $rosterSetting, $employeeSLAs, $department_id, $airline_id);
            $this->allowedOverlappSla($airportId, $date, [$assigned_services], $rosterSetting);
            $this->leftdataFitToSecurityServices($airportId, $date, $department, $rosterSetting);

            // $this->rearrangeRowsBySlaTimeIn($airportId, $date, $employeeSLAs);
            $this->rearrangeRowsSequentially($airportId, $date, $employeeSLAs, $roster_type);
            if ($terminal_setting) {
                $this->generateTravelTimeForRows($airportId, $date, $department, $rosterSetting);
            }
            $this->generateBreaksForRows($airportId, $date, $department, null, $rosterSetting);


            $this->GraceperiodeSlaBar($airportId, $date, $rosterSetting);
            // $this->EndGraceperiodeSlaBar($airportId, $date);


            $excludedDepartment = $rosterSetting?->shift_department ? json_decode($rosterSetting->shift_department, true) : [];
            $excludedDepartment = $excludedDepartment;
            $departmentShifts = $rosterSetting?->department_shifts ? json_decode($rosterSetting?->department_shifts, true) : [];
            $hiddenPosition = (isset($rosterSetting) && isset($rosterSetting?->hidden_positions)) ? json_decode($rosterSetting?->hidden_positions) : [];
            $exemptPosition = (isset($rosterSetting) && isset($rosterSetting?->exempt_positions)) ? json_decode($rosterSetting?->exempt_positions) : [];
            $shiftEmployeeIds = (isset($rosterSetting) && isset($rosterSetting?->shift_employee)) ? json_decode($rosterSetting?->shift_employee) : [];

            // $shiftEmployee = $this->ShiftEmployee($airportId, $date, $excludedDepartment, $department);
            $result = $this->dayOffPlanner->run(
                $startDate,
                $airportId,
                $department_id,
                $departmentShifts
            );
            if($roster_type == 'fresh'){
            $shiftEmployee = $this->employeeShiftRosterService->makeRoster($airportId, $date, $excludedDepartment, $department, $departmentShifts, $hiddenPosition, $exemptPosition);
            $shiftEmployeeRoster = $this->employeeShiftRosterService->makeRosterForSelectedEmployees($airportId, $date, $department, $hiddenPosition, $exemptPosition, $shiftEmployeeIds);
            }
        }
    }

    public function rearrangeRowsSequentially($airportId, $date, $department = null, $roster_type)
    {
        try {
            // Log::info("🔧 Starting rearrangeRowsSequentially", [
            //     'airport_id' => $airportId,
            //     'date' => $date,
            //     'department' => $department
            // ]);

            // Get all rows except overflow row (498) and sort by current row number
            $rows = StaffSequence::where('airport_id', $airportId)
                ->whereDate('date', $date)
                ->whereNotNull('row')
                ->whereNull('employee_id')
                ->where('row', '!=', 498)
                ->when($department, function ($query) use ($department) {
                    $query->whereHas('slaService.airlineSla', function ($q) use ($department) {
                        $q->whereIn('service_id', $department);
                    });
                })
                ->orderBy('row')
                ->orderBy('sla_time_in')
                ->get()
                ->groupBy('row');


            // Log::info("📊 Current row distribution", [
            //     'total_rows' => $rows->count(),
            //     'row_numbers' => $rows->keys()->sort()->values()->toArray(),
            //     'total_slas' => $rows->sum->count()
            // ]);

            if ($rows->isEmpty()) {
                // Log::info("ℹ️ No rows found to rearrange");
                return response()->json([
                    'success' => true,
                    'message' => 'No rows found to rearrange'
                ]);
            }
            if ($roster_type == 'bring') {
                $maxRow = StaffSequence::where('airport_id', $airportId)
                    ->whereDate('date', $date)
                    ->whereNotIn('row', [498])
                    ->max('row') ?? 0;
                $currentRowNumber = $maxRow + 1;
            } else {
                $currentRowNumber = 1;
            }
            $reassignmentLog = [];
            $rowsToUpdate = [];

            // Process rows in order of their current row number
            foreach ($rows->keys()->sort() as $oldRowNumber) {
                $slasInRow = $rows[$oldRowNumber];

                if ($oldRowNumber != $currentRowNumber) {
                    // Log::info("🔄 Renumbering row", [
                    //     'from_row' => $oldRowNumber,
                    //     'to_row' => $currentRowNumber,
                    //     'sla_count' => $slasInRow->count(),
                    //     'sla_ids' => $slasInRow->pluck('id')->toArray()
                    // ]);

                    $reassignmentLog[] = [
                        'from' => $oldRowNumber,
                        'to' => $currentRowNumber,
                        'sla_count' => $slasInRow->count()
                    ];
                }

                // Collect all SLAs that need to be updated
                foreach ($slasInRow as $sla) {
                    $rowsToUpdate[] = [
                        'id' => $sla->id,
                        'old_row' => $sla->row,
                        'new_row' => $currentRowNumber
                    ];
                }

                $currentRowNumber++;
            }

            // Perform bulk update
            $updatedCount = 0;
            foreach ($rowsToUpdate as $update) {
                if ($update['old_row'] != $update['new_row']) {
                    StaffSequence::where('id', $update['id'])
                        ->update(['row' => $update['new_row']]);
                    $updatedCount++;
                }
            }

            // Log::info("✅ Row rearrangement completed", [
            //     'total_rows_after' => $currentRowNumber - 1,
            //     'slas_updated' => $updatedCount,
            //     'reassignments' => $reassignmentLog
            // ]);

            return response()->json([
                'success' => true,
                'message' => 'Rows rearranged sequentially',
                'total_rows' => $currentRowNumber - 1,
                'slas_updated' => $updatedCount,
                'reassignments' => $reassignmentLog
            ]);
        } catch (\Exception $e) {
            Log::error("❌ Error in rearrangeRowsSequentially", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error rearranging rows: ' . $e->getMessage()
            ], 500);
        }
    }
    public function assignShiftToStaffSequence($airportId, $date, $department, $airline_id)
    {
        $shifts = Shift::where('status', 1)->get();

        $tempShift = $shifts->firstWhere('shift_name', 'Temp_shift');

        if (!$tempShift) {
            $newShift = Shift::create([
                'shift_name' => 'Temp_shift',
                'start_time' => '00:00',
                'end_time' => '23:59',
                'shift_type' => 'Operation Roster',
                'user_name' => 'Temp_shift',
                'status' => 1,
            ]);

            // Append the new shift to the collection
            $shifts->push($newShift);
            $tempShift = $newShift;
        }

        $unassignedSequences = StaffSequence::with(['slaService.airlineSla.services', 'flight'])
            ->whereNull('employee_id')
            ->when($department, function ($query) use ($department) {
                $query->whereHas('slaService.airlineSla', function ($q) use ($department) {
                    $q->whereIn('service_id', $department);
                });
            })
            ->where('row', 'null')
            ->where('airport_id', $airportId)
            ->when($airline_id, function ($query) use ($airline_id) {
                $query->whereIn('airline_id', $airline_id);
            })
            ->whereDate('date', $date)
            ->whereNotNull('sla_id')
            ->orderBy('sla_time_in')
            ->get();
        $AllowEarlyMinutes = 0; // 2 hours early
        $graceMinutes = 0;

        $assignedSequenceIds = [];
        $assignedFlightIds = []; // Track flights already assigned

        foreach ($shifts as $shift) {
            // Parse shift times as pure time values
            $shiftStartStr = date('H:i:s', strtotime($shift->start_time));
            $shiftEndStr = date('H:i:s', strtotime($shift->end_time));

            $shiftStart = strtotime("1970-01-01 $shiftStartStr UTC");
            $shiftEnd = strtotime("1970-01-01 $shiftEndStr UTC");

            // Handle overnight shifts
            $isOvernightShift = $shiftEnd <= $shiftStart;
            if ($isOvernightShift) {
                $shiftEnd += 24 * 3600;
            }

            // Define scheduling window: early access + grace
            $windowStart = $shiftStart - $AllowEarlyMinutes * 60;
            $windowEnd = $shiftEnd + $graceMinutes * 60;

            // Group unassigned sequences by flight
            $sequencesByFlight = $unassignedSequences
                ->filter(fn($seq) => !in_array($seq->id, $assignedSequenceIds) && !in_array($seq->flight_id, $assignedFlightIds))
                ->groupBy('flight_id');

            // Try to assign flights to this shift
            foreach ($sequencesByFlight as $flightId => $sequences) {
                $anySlaMatches = false;

                // First pass: check if any SLA matches this shift window
                foreach ($sequences as $sequence) {
                    // Parse SLA times
                    $slaInTimeStr = date('H:i:s', strtotime($sequence->sla_time_in));
                    $slaOutTimeStr = date('H:i:s', strtotime($sequence->sla_time_out));

                    $slaIn = strtotime("1970-01-01 $slaInTimeStr UTC");
                    $slaOut = strtotime("1970-01-01 $slaOutTimeStr UTC");

                    // Adjust for overnight wrap
                    if ($isOvernightShift && $slaIn < strtotime("1970-01-01 00:00:00 UTC")) {
                        $slaIn += 24 * 3600;
                        $slaOut += 24 * 3600;
                    }

                    // Match condition: does any SLA fit inside this shift window?
                    if ($slaIn >= $windowStart && $slaOut <= $windowEnd) {
                        $anySlaMatches = true;
                        break;
                    }
                }
                // Second pass: assign all SLAs of matching flight to this shift
                if ($anySlaMatches) {
                    foreach ($sequences as $sequence) {
                        // $sequence->shift_id = $shift->id;
                        $sequence->save();
                        $assignedSequenceIds[] = $sequence->id;
                    }
                    $assignedFlightIds[] = $flightId;
                }
            }
        }

        // Any remaining unassigned sequences go to shift_id = 11
        $remainingUnassigned = $unassignedSequences->filter(fn($s) => !in_array($s->id, $assignedSequenceIds));
        foreach ($remainingUnassigned as $sequence) {
            // $sequence->shift_id = $tempShift->id;
            // $sequence->row = 501;
            $sequence->save();
        }
        return response()->json([
            'message' => 'SLAs grouped by flight and assigned to fixed shifts',
            'total_assigned' => count($assignedSequenceIds),
            'total_unassigned' => $remainingUnassigned->count(),
        ]);
    }
    public function getShiftCoverageForFlight($flightStartStr, $flightEndStr, $shiftStartStr, $shiftEndStr)
    {
        // Parse all times as pure timestamps
        $flightIn = strtotime("1970-01-01 $flightStartStr UTC");
        $flightOut = strtotime("1970-01-01 $flightEndStr UTC");

        $shiftStart = strtotime("1970-01-01 $shiftStartStr UTC");
        $shiftEnd = strtotime("1970-01-01 $shiftEndStr UTC");

        // Handle overnight shifts
        if ($shiftEnd <= $shiftStart) {
            $shiftEnd += 24 * 3600;
        }

        // Handle flight wrapping around midnight (if needed)
        if ($flightIn > $flightOut) {
            $flightOut += 24 * 3600;
        }

        // Adjust flight time if it starts before or ends after shift
        $overlapStart = max($flightIn, $shiftStart);
        $overlapEnd = min($flightOut, $shiftEnd);

        $overlapSeconds = max(0, $overlapEnd - $overlapStart);
        $flightDuration = $flightOut - $flightIn;

        if ($flightDuration <= 0) return [
            'coverage_percent' => 0,
            'overlap_seconds' => 0,
        ];

        $coveragePercent = round(($overlapSeconds / $flightDuration) * 100, 2);

        return compact('coveragePercent', 'overlapSeconds');
    }
    public function assignShiftToStaffSequenceGapPriority($airportId, $date, $department, $airline_id)
    {
        // Step 1: Get all active shifts
        $shifts = Shift::where('status', 1)
            ->whereNot('shift_name', 'Temp_shift')
            ->get();

        // Step 2: Group all sequences by flight and calculate their full window
        $sequencesByFlight = StaffSequence::with(['slaService.airlineSla.services', 'flight'])
            ->whereNull('employee_id')
            ->when($department, function ($query) use ($department) {
                $query->whereHas('slaService.airlineSla', function ($q) use ($department) {
                    $q->whereIn('service_id', $department);
                });
            })
            ->where('airport_id', $airportId)
            ->when($airline_id, function ($query) use ($airline_id) {
                $query->whereIn('airline_id', $airline_id);
            })
            ->whereDate('date', $date)
            ->whereNotNull('sla_id')
            ->orderBy('sla_time_in')
            ->get()
            ->groupBy('flight_id');
        $assignedFlightIds = [];
        $assignedSequences = [];

        foreach ($sequencesByFlight as $flightId => $sequences) {
            if (!$flightId || in_array($flightId, $assignedFlightIds)) continue;

            // Step 3: Get full flight time window
            $sorted = $sequences->sortBy('sla_time_in')->values();
            $firstIn = strtotime("1970-01-01 " . date('H:i:s', strtotime($sorted->first()->sla_time_in)) . " UTC");
            $lastOut = strtotime("1970-01-01 " . date('H:i:s', strtotime($sorted->last()->sla_time_out)) . " UTC");

            if ($lastOut < $firstIn) {
                $lastOut += 24 * 3600; // handle overnight flights
            }

            $bestShift = null;
            $bestCoverage = 0;

            foreach ($shifts as $shift) {
                $shiftStartStr = date('H:i:s', strtotime($shift->start_time));
                $shiftEndStr = date('H:i:s', strtotime($shift->end_time));

                $shiftStart = strtotime("1970-01-01 $shiftStartStr UTC");
                $shiftEnd = strtotime("1970-01-01 $shiftEndStr UTC");

                if ($shiftEnd <= $shiftStart) {
                    $shiftEnd += 24 * 3600; // handle overnight shifts
                }

                // Step 4: Calculate how much this flight overlaps with current shift
                $coverage = $this->getShiftCoverageForFlight(
                    date('H:i:s', $firstIn),
                    date('H:i:s', $lastOut),
                    $shiftStartStr,
                    date('H:i:s', $shiftEnd)
                );
                // Step 5: Track best match
                if ($coverage['coveragePercent'] > $bestCoverage) {
                    $bestCoverage = $coverage['coveragePercent'];
                    $bestShift = $shift;
                }
            }

            // Step 6: Assign to best shift if found
            if ($bestShift && $bestCoverage > 0) {
                foreach ($sorted as $sequence) {
                    // dd($bestShift, $bestCoverage,$sequence);
                    // $sequence->shift_id = $bestShift->id;
                    // $sequence->row = 400;

                    $sequence->save();
                    $assignedSequences[] = $sequence->id;
                }

                $assignedFlightIds[] = $flightId;
            } else {

                $tempShift = Shift::where('status', 1)
                    ->where('shift_name', 'Temp_shift')
                    ->first();
                // No matching shift → assign to shift_id = TempShift
                foreach ($sorted as $sequence) {
                    // $sequence->shift_id = $tempShift->id;
                    // $sequence->row = 501;
                    $sequence->save();
                }

                $assignedFlightIds[] = $flightId;
            }
        }

        return response()->json([
            'message' => 'Flights assigned to best matching shift',
            'total_flights_assigned' => count($assignedFlightIds),
            'total_sequences_assigned' => count($assignedSequences),
        ]);
    }

    public function assignRowsToStaffSequencesByShift($airportId, $date)
    {
        // Get all staff sequences grouped by shift_id
        $sequences = StaffSequence::with('flight')
            ->whereNull('employee_id')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotNull('shift_id')
            ->orderBy('shift_id')
            ->get()
            ->groupBy('shift_id');

        $currentRow = 1;

        foreach ($sequences as $shiftId => $shiftSequences) {
            // Sort all sequences in this shift by sla_time_in (earliest first)
            $shiftSequences = $shiftSequences->sortBy('sla_time_in');

            // Group by flight within this shift
            $groupedByFlight = $shiftSequences->groupBy('flight_id');

            // To track which flights are already processed
            $processedFlights = [];

            // List of tracks (rows), each contains end times of assigned SLAs
            $tracks = [];

            // Loop through each flight group
            foreach ($groupedByFlight as $flightId => $flightSequences) {
                if (in_array($flightId, $processedFlights)) continue;
                $processedFlights[] = $flightId;

                // Sort flight's SLAs by start time
                $sorted = $flightSequences->sortBy('sla_time_in');

                // Get earliest start and latest end time for the whole flight
                $flightStart = strtotime("1970-01-01 " . date('H:i:s', strtotime($sorted->first()->sla_time_in)));
                $flightEnd = strtotime("1970-01-01 " . date('H:i:s', strtotime($sorted->last()->sla_time_out)));

                $assignedTrack = null;

                // Try to find an available track (no overlap)
                foreach ($tracks as $trackIndex => $trackEndTimes) {
                    if (end($trackEndTimes) <= $flightStart) {
                        $assignedTrack = $trackIndex;
                        break;
                    }
                }

                // If no track available, create a new one
                if ($assignedTrack === null) {
                    $assignedTrack = count($tracks);
                    $tracks[] = [];
                }

                // Save row number for all SLAs in this flight
                foreach ($sorted as $sequence) {
                    $sequence->row = $currentRow + $assignedTrack;
                    $sequence->save();
                }

                // Update track with this flight's end time
                $tracks[$assignedTrack][] = $flightEnd;
            }

            // Move current row counter forward based on max row used in this shift
            $maxRowUsedInShift = count($tracks);
            $currentRow += $maxRowUsedInShift;
        }

        return response()->json([
            'message' => 'Rows assigned based on shift → flight → overlap',
            'total_rows_used' => $currentRow - 1,
        ]);
    }
    public function repackSlasFromTRC1($airportId, $date, $department)
    {
        $originalRow = 400;
        // $newRowStart = 1;
        $maxGapMinutes = 120; // 2 hours max between SLAs
        $maxRowDuration = 600; // 10 hours total duration
        $allowedOverlap = 5; // 5 minutes max allowed overlap

        $excludedServices = [36, 56, 38, 57, 53, 75];
        $priorityServices = [34, 35, 39];

        // if (!empty($department)) {
        //     $excludedServices = array_diff($excludedServices, array_diff($department, [75]));
        //     $priorityServices = array_unique(array_merge($priorityServices, $department));
        // }

        // if (!in_array(75, $excludedServices)) {
        //     $excludedServices[] = 75;
        // }
        $ignoredRows = [498];

        $lastRow = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', $ignoredRows)
            ->max('row');
        $newRowStart = $lastRow + 1;
        $slas = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->where('row', 499)
            ->whereNotNull('sla_id')
            // ->whereHas('shift', function ($query) {
            //     $query->where('shift_name', '!=', 'Temp_shift');
            // })
            ->with(['slaService.airlineSla', 'shift'])
            ->orderBy('sla_time_in')
            ->get();

        foreach ($slas as $seq) {
            $serviceId = optional($seq->slaService->airlineSla)->service_id;

            // if ($serviceId == 75 && in_array($serviceId, $excludedServices)) {
            //     $seq->row = 492;
            //     $seq->save();
            // } else
            if (in_array($serviceId, $excludedServices)) {
                $seq->row = 498;
                $seq->save();
            }
        }

        $remainingSlas = $slas->filter(function ($s) use ($excludedServices) {
            $serviceId = optional($s->slaService->airlineSla)->service_id;
            return !in_array($serviceId, $excludedServices);
        })->groupBy('shift_id');

        foreach ($remainingSlas as $shiftId => $slas) {
            $rows = [];

            foreach ($slas as $sla) {
                $inserted = false;

                foreach ($rows as &$row) {
                    $conflict = false;

                    foreach ($row as $existingSla) {
                        $startA = Carbon::parse($sla->sla_time_in);
                        $endA = Carbon::parse($sla->sla_time_out);
                        $startB = Carbon::parse($existingSla->sla_time_in);
                        $endB = Carbon::parse($existingSla->sla_time_out);

                        $overlap = $endA->lt($startB) || $startA->gt($endB)
                            ? 0
                            : min($endA->diffInMinutes($startB, false), $endB->diffInMinutes($startA, false)) * -1;

                        if ($overlap > $allowedOverlap) {
                            $conflict = true;
                            break;
                        }
                    }

                    if (!$conflict) {
                        $sortedRow = collect($row)->sortBy('sla_time_in')->values();
                        $lastSla = $sortedRow->last();

                        $gap = Carbon::parse($sla->sla_time_in)->diffInMinutes($lastSla->sla_time_out);

                        $earliest = Carbon::parse($sortedRow->first()->sla_time_in);
                        $latest = Carbon::parse($sortedRow->last()->sla_time_out);

                        // Simulate new total duration if current SLA is added
                        $newStart = min($earliest, Carbon::parse($sla->sla_time_in));
                        $newEnd = max($latest, Carbon::parse($sla->sla_time_out));
                        $newDuration = $newStart->diffInMinutes($newEnd);

                        $lastTerminal = $lastSla->terminal_name;
                        $currentTerminal = $sla->terminal_name;

                        $terminalGapOkay = true;
                        $terminalConsistent = true;

                        $rowTerminals = collect($row)->pluck('terminal_name')->unique()->values();

                        if ($rowTerminals->count() === 1) {
                            // Same terminal so far
                            if ($rowTerminals[0] !== $currentTerminal) {
                                // Terminal switch – check gap with previous SLA
                                $terminalGap = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($lastSla->sla_time_out));
                                if ($terminalGap < 25) {
                                    $terminalGapOkay = false;
                                }
                            }
                        } elseif ($rowTerminals->count() > 1) {
                            // Already a switch occurred – ensure SLA matches new terminal
                            if ($currentTerminal !== $rowTerminals->last()) {
                                $terminalConsistent = false;
                            }
                        }

                        if ($gap <= $maxGapMinutes && $newDuration <= $maxRowDuration && $terminalGapOkay && $terminalConsistent) {
                            $row[] = $sla;
                            $inserted = true;
                            break;
                        }
                    }
                }

                if (!$inserted) {
                    $rows[] = [$sla];
                }
            }

            $toReprocess = [];

            foreach ($rows as &$rowSlas) {
                $sorted = collect($rowSlas)->sortBy('sla_time_in')->values();

                if ($sorted->count() >= 2) {
                    $last = Carbon::parse($sorted->last()->sla_time_in);
                    $secondLast = Carbon::parse($sorted->get($sorted->count() - 2)->sla_time_out);
                    $gap = $last->diffInMinutes($secondLast);

                    if ($gap > 60) {
                        // Remove last SLA and mark for reprocessing
                        $toReprocess[] = $sorted->last();
                        $rowSlas = $sorted->slice(0, -1)->all();
                    }
                }
            }

            // Assign rows
            foreach ($rows as $rowSlas) {
                $rowNum = $newRowStart++;

                foreach ($rowSlas as $s) {
                    $s->row = $rowNum;
                    $s->save();
                }
            }

            // Reprocess removed SLAs
            foreach ($toReprocess as $s) {
                $s->row = 498;
                $s->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'SLAs repacked into rows with 2-hour max gap, 10-hour max row time, and up to 5 min overlap allowed.',
        ]);
    }
    // public function repackSlasFromTRC($airportId, $date, $singleLineSlas, $rosterSetting, $department, $department_id, $airline_id)
    // {
    //     $maxGapMinutes = $rosterSetting->allowed_gap ?? 0;
    //     $maxRowDuration = $rosterSetting->maximum_duty_hours ?? 0; // 10 hours
    //     $allowedOverlap = $rosterSetting->allowed_overlapping_minutes ?? 0;
    //     // $maxGapMinutes = 120; // 2 hours max between SLAs
    //     // $maxRowDuration = 600; // 10 hours total duration
    //     // $allowedOverlap = 5; // 5 minutes max allowed overlap
    //     // $excludedServices = json_decode($this->rosterSetting->exclude_services, true) ?? [];

    //     $department_type = $rosterSetting->department_type ?? null;
    //     $department = is_array($department) ? $department : (is_null($department) ? [] : [$department]);

    //     $excludedServices = [];

    //     $priorityServices = [34, 35, 39];

    //     $ignoredRows = [498];

    //     $singleLineSlas = $singleLineSlas ? json_decode($singleLineSlas) : [];
    //     $lastRow = StaffSequence::where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotIn('row', $ignoredRows)
    //         ->max('row');
    //     $newRowStart = $lastRow + 1;
    //     foreach ($singleLineSlas as $singleLine) {
    //         // $singleLine[];

    //         if ((empty($department) || $department === [null]) && !empty($department_id)) {
    //             $slas = collect();
    //         } else {
    //             $slas = StaffSequence::where('airport_id', $airportId)
    //                 ->whereNull('employee_id')
    //                 ->where('row', 498)
    //                 ->when($airline_id, function ($query) use ($airline_id) {
    //                     $query->whereIn('airline_id', $airline_id);
    //                 })
    //                 ->whereDate('date', $date)
    //                 ->where('row', null)
    //                 ->whereNotNull('sla_id')
    //                 ->with(['slaService.airlineSla'])
    //                 ->orderBy('sla_time_in')
    //                 ->get();

    //             $slas = $slas->filter(function ($sla) use ($singleLine) {
    //                 return $sla->slaService?->airlineSla?->service_id == $singleLine;
    //             });

    //             if (!empty($department) && $department_type == "by_sla") {
    //                 $slas = $slas->filter(function ($sla) use ($department) {
    //                     return in_array($sla->slaService?->airlineSla?->service_id, $department);
    //                 });
    //             }
    //             if (!empty($department) && $department_type == "by_staff") {
    //                 $slas = $slas->filter(function ($sla) use ($department) {
    //                     $airlineId = $sla->airline_id;
    //                     $serviceId = $sla->slaService?->airlineSla?->service_id;
    //                     // If this airline exists in $department AND the service_id is allowed
    //                     return isset($department[$airlineId]) && in_array($serviceId, $department[$airlineId]);
    //                 });
    //             }
    //         }
    //         // $slas = StaffSequence::where('airport_id', $airportId)
    //         //     ->whereDate('date', $date)
    //         //     ->where('row', 498)
    //         //     ->whereNotNull('sla_id')
    //         //     ->with(['slaService.airlineSla'])
    //         //     ->orderBy('sla_time_in')
    //         //     ->get();
    //         // $slas = $slas->filter(function ($sla) use ($singleLine) {
    //         //     return $sla->slaService?->airlineSla?->service_id == $singleLine;
    //         // });

    //         foreach ($slas as $seq) {
    //             $serviceId = optional($seq->slaService->airlineSla)->service_id;

    //             if (in_array($serviceId, $excludedServices)) {
    //                 $seq->row = 498;
    //                 $seq->save();
    //             }
    //         }

    //         $remainingSlas = $slas->filter(function ($s) use ($excludedServices) {
    //             $serviceId = optional($s->slaService->airlineSla)->service_id;
    //             return !in_array($serviceId, $excludedServices);
    //         });

    //         $rows = [];

    //         foreach ($remainingSlas as $sla) {
    //             $inserted = false;

    //             foreach ($rows as &$row) {
    //                 $conflict = false;

    //                 foreach ($row as $existingSla) {
    //                     $startA = Carbon::parse($sla->sla_time_in);
    //                     $endA = Carbon::parse($sla->sla_time_out);
    //                     $startB = Carbon::parse($existingSla->sla_time_in);
    //                     $endB = Carbon::parse($existingSla->sla_time_out);

    //                     $overlap = $endA->lt($startB) || $startA->gt($endB)
    //                         ? 0
    //                         : min($endA->diffInMinutes($startB, false), $endB->diffInMinutes($startA, false)) * -1;

    //                     if ($overlap > $allowedOverlap) {
    //                         $conflict = true;
    //                         break;
    //                     }
    //                 }

    //                 if (!$conflict) {
    //                     $sortedRow = collect($row)->sortBy('sla_time_in')->values();
    //                     $lastSla = $sortedRow->last();

    //                     $gap = Carbon::parse($sla->sla_time_in)->diffInMinutes($lastSla->sla_time_out);

    //                     $earliest = Carbon::parse($sortedRow->first()->sla_time_in);
    //                     $latest = Carbon::parse($sortedRow->last()->sla_time_out);

    //                     // Simulate new total duration if current SLA is added
    //                     $newStart = min($earliest, Carbon::parse($sla->sla_time_in));
    //                     $newEnd = max($latest, Carbon::parse($sla->sla_time_out));
    //                     $newDuration = $newStart->diffInMinutes($newEnd);

    //                     $lastTerminal = $lastSla->terminal_name;
    //                     $currentTerminal = $sla->terminal_name;

    //                     $terminalGapOkay = true;
    //                     $terminalConsistent = true;

    //                     $rowTerminals = collect($row)->pluck('terminal_name')->unique()->values();

    //                     if ($rowTerminals->count() === 1) {
    //                         // Same terminal so far
    //                         if ($rowTerminals[0] !== $currentTerminal) {
    //                             // Terminal switch – check gap with previous SLA
    //                             $terminalGap = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($lastSla->sla_time_out));
    //                             if ($terminalGap < 25) {
    //                                 $terminalGapOkay = false;
    //                             }
    //                         }
    //                     } elseif ($rowTerminals->count() > 1) {
    //                         // Already a switch occurred – ensure SLA matches new terminal
    //                         if ($currentTerminal !== $rowTerminals->last()) {
    //                             $terminalConsistent = false;
    //                         }
    //                     }

    //                     if ($gap <= $maxGapMinutes && $newDuration <= $maxRowDuration && $terminalGapOkay && $terminalConsistent) {
    //                         $row[] = $sla;
    //                         $inserted = true;
    //                         break;
    //                     }
    //                 }
    //             }

    //             if (!$inserted) {
    //                 $rows[] = [$sla];
    //             }
    //         }

    //         $toReprocess = [];

    //         foreach ($rows as &$rowSlas) {
    //             $sorted = collect($rowSlas)->sortBy('sla_time_in')->values();

    //             if ($sorted->count() >= 2) {
    //                 $last = Carbon::parse($sorted->last()->sla_time_in);
    //                 $secondLast = Carbon::parse($sorted->get($sorted->count() - 2)->sla_time_out);
    //                 $gap = $last->diffInMinutes($secondLast);

    //                 if ($gap > 120) {
    //                     // Remove last SLA and mark for reprocessing
    //                     $toReprocess[] = $sorted->last();
    //                     $rowSlas = $sorted->slice(0, -1)->all();
    //                 }
    //             }
    //         }

    //         // Assign rows
    //         foreach ($rows as $rowSlas) {
    //             $rowNum = $newRowStart++;

    //             foreach ($rowSlas as $s) {
    //                 $s->row = $rowNum;
    //                 $s->save();
    //             }
    //         }

    //         // Reprocess removed SLAs
    //         foreach ($toReprocess as $s) {
    //             $s->row = 498;
    //             $s->save();
    //         }
    //     }
    //     return response()->json([
    //         'success' => true,
    //         'message' => 'SLAs repacked into rows with 2-hour max gap, 10-hour max row time, and up to 5 min overlap allowed.',
    //     ]);
    // }

    public function repackSlasFromTRC($airportId, $date, $singleLineSlas, $rosterSetting)
    {
        $maxGapMinutes = $rosterSetting->allowed_gap ?? 0;
        $maxRowDuration = $rosterSetting->maximum_duty_hours ?? 0; // 10 hours
        $allowedOverlap = $rosterSetting->allowed_overlapping_minutes ?? 0;
        // $maxGapMinutes = 120; // 2 hours max between SLAs
        // $maxRowDuration = 600; // 10 hours total duration
        // $allowedOverlap = 5; // 5 minutes max allowed overlap

        // $excludedServices = json_decode($this->rosterSetting->exclude_services, true) ?? [];
        $excludedServices = [];

        $priorityServices = [34, 35, 39];

        $ignoredRows = [498];

        $singleLineSlas = $singleLineSlas ? json_decode($singleLineSlas) : [];
        $lastRow = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', $ignoredRows)
            ->max('row');
        $newRowStart = $lastRow + 1;
        foreach ($singleLineSlas as $singleLine) {
            // $singleLine[];


            $slas = StaffSequence::where('airport_id', $airportId)
                ->whereDate('date', $date)
                ->where('row', 498)
                ->whereNotNull('sla_id')
                ->with(['slaService.airlineSla'])
                ->orderBy('sla_time_in')
                ->get();
            $slas = $slas->filter(function ($sla) use ($singleLine) {
                return $sla->slaService?->airlineSla?->service_id == $singleLine;
            });

            foreach ($slas as $seq) {
                $serviceId = optional($seq->slaService->airlineSla)->service_id;

                if (in_array($serviceId, $excludedServices)) {
                    $seq->row = 498;
                    $seq->save();
                }
            }

            $remainingSlas = $slas->filter(function ($s) use ($excludedServices) {
                $serviceId = optional($s->slaService->airlineSla)->service_id;
                return !in_array($serviceId, $excludedServices);
            });

            $rows = [];

            foreach ($remainingSlas as $sla) {
                $inserted = false;

                foreach ($rows as &$row) {
                    $conflict = false;

                    foreach ($row as $existingSla) {
                        $startA = Carbon::parse($sla->sla_time_in);
                        $endA = Carbon::parse($sla->sla_time_out);
                        $startB = Carbon::parse($existingSla->sla_time_in);
                        $endB = Carbon::parse($existingSla->sla_time_out);

                        $overlap = $endA->lt($startB) || $startA->gt($endB)
                            ? 0
                            : min($endA->diffInMinutes($startB, false), $endB->diffInMinutes($startA, false)) * -1;

                        if ($overlap > $allowedOverlap) {
                            $conflict = true;
                            break;
                        }
                    }

                    if (!$conflict) {
                        $sortedRow = collect($row)->sortBy('sla_time_in')->values();
                        $lastSla = $sortedRow->last();

                        $gap = Carbon::parse($sla->sla_time_in)->diffInMinutes($lastSla->sla_time_out);

                        $earliest = Carbon::parse($sortedRow->first()->sla_time_in);
                        $latest = Carbon::parse($sortedRow->last()->sla_time_out);

                        // Simulate new total duration if current SLA is added
                        $newStart = min($earliest, Carbon::parse($sla->sla_time_in));
                        $newEnd = max($latest, Carbon::parse($sla->sla_time_out));
                        $newDuration = $newStart->diffInMinutes($newEnd);

                        $lastTerminal = $lastSla->terminal_name;
                        $currentTerminal = $sla->terminal_name;

                        $terminalGapOkay = true;
                        $terminalConsistent = true;

                        $rowTerminals = collect($row)->pluck('terminal_name')->unique()->values();

                        if ($rowTerminals->count() === 1) {
                            // Same terminal so far
                            if ($rowTerminals[0] !== $currentTerminal) {
                                // Terminal switch – check gap with previous SLA
                                $terminalGap = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($lastSla->sla_time_out));
                                if ($terminalGap < 25) {
                                    $terminalGapOkay = false;
                                }
                            }
                        } elseif ($rowTerminals->count() > 1) {
                            // Already a switch occurred – ensure SLA matches new terminal
                            if ($currentTerminal !== $rowTerminals->last()) {
                                $terminalConsistent = false;
                            }
                        }

                        if ($gap <= $maxGapMinutes && $newDuration <= $maxRowDuration && $terminalGapOkay && $terminalConsistent) {
                            $row[] = $sla;
                            $inserted = true;
                            break;
                        }
                    }
                }

                if (!$inserted) {
                    $rows[] = [$sla];
                }
            }

            $toReprocess = [];

            foreach ($rows as &$rowSlas) {
                $sorted = collect($rowSlas)->sortBy('sla_time_in')->values();

                if ($sorted->count() >= 2) {
                    $last = Carbon::parse($sorted->last()->sla_time_in);
                    $secondLast = Carbon::parse($sorted->get($sorted->count() - 2)->sla_time_out);
                    $gap = $last->diffInMinutes($secondLast);

                    if ($gap > 120) {
                        // Remove last SLA and mark for reprocessing
                        $toReprocess[] = $sorted->last();
                        $rowSlas = $sorted->slice(0, -1)->all();
                    }
                }
            }

            // Assign rows
            foreach ($rows as $rowSlas) {
                $rowNum = $newRowStart++;

                foreach ($rowSlas as $s) {
                    $s->row = $rowNum;
                    $s->save();
                }
            }

            // Reprocess removed SLAs
            foreach ($toReprocess as $s) {
                $s->row = 498;
                $s->save();
            }
        }
        return response()->json([
            'success' => true,
            'message' => 'SLAs repacked into rows with 2-hour max gap, 10-hour max row time, and up to 5 min overlap allowed.',
        ]);
    }
    public function groupByFlights($airportId, $date, $department)
    {
        $excludedServices = [36, 56, 38, 57, 37, 53, 75]; // SLA IDs to skip
        $priorityServices = [34, 35, 39];

        if (!empty($department)) {
            // Remove department services from excluded list, EXCEPT 75
            $excludedServices = array_diff($excludedServices, array_diff($department, [75]));

            // Merge department services into priority list
            $priorityServices = array_unique(array_merge($priorityServices, $department));
        }

        // Ensure 75 is always in excludedServices
        if (!in_array(75, $excludedServices)) {
            $excludedServices[] = 75;
        }
        // Step 2: Get all unassigned sequences (with SLA) ordered by time
        $sequences = StaffSequence::with('slaService.airlineSla', 'flight')
            ->whereNull('employee_id')
            ->whereNotNull('sla_id')
            ->when($department, function ($query) use ($department) {
                $query->whereHas('slaService.airlineSla', function ($q) use ($department) {
                    $q->whereIn('service_id', $department);
                });
            })
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->orderBy('sla_time_in', 'asc') // Ensure sequences are ordered by time
            ->get();

        foreach ($sequences as $seq) {
            $serviceId = optional($seq->slaService->airlineSla)->service_id;
            if ($serviceId == 75 && in_array($serviceId, $excludedServices)) {
                $seq->row = 492;
                $seq->save();
            } elseif (in_array($serviceId, $excludedServices)) {
                $seq->row = 499;
                $seq->save();
            }
        }

        // Step 4: Initialize row tracker
        $globalRowCounter = 1;
        $rows = [];

        foreach ($sequences->groupBy('shift_id') as $shiftId => $sequencesByShift) {
            $rows[$shiftId] = [];

            // Group by flight + loop_count
            $groupedBlocks = $sequencesByShift->groupBy(function ($seq) {
                return $seq->flight_id . '-' . $seq->loop_count;
            });

            foreach ($groupedBlocks as $groupKey => $groupSequences) {
                // Filter out excluded services
                $filteredGroup = $groupSequences->filter(function ($seq) use ($excludedServices) {
                    $serviceId = optional($seq->slaService->airlineSla)->service_id;
                    return !in_array($serviceId, $excludedServices);
                });

                // If no services are left after filtering, send all to row 499
                if ($filteredGroup->isEmpty()) {
                    foreach ($groupSequences as $fs) {
                        $fs->row = 499;
                        $fs->save();
                    }
                    continue;
                }

                $finalGroup = $filteredGroup;
                $assigned = false;

                foreach ($rows[$shiftId] as $rowIndex => $existingRow) {
                    $hasOverlap = false;
                    $timeGapValid = true;

                    // Sort existing row by time to check consecutive sequences
                    usort($existingRow, function ($a, $b) {
                        return $a->sla_time_in <=> $b->sla_time_in;
                    });

                    // Check if the new sequences can fit in this row
                    foreach ($finalGroup as $fs) {
                        // Check for overlaps with existing sequences
                        foreach ($existingRow as $existing) {
                            if (max($fs->sla_time_in, $existing->sla_time_in) < min($fs->sla_time_out, $existing->sla_time_out)) {
                                $hasOverlap = true;
                                break 2;
                            }


                            // ⛔️ Add this: terminal mismatch + small gap check
                            $fsIn = Carbon::parse($fs->sla_time_in);
                            $existingOut = Carbon::parse($existing->sla_time_out);
                            $gap = $existingOut->diffInMinutes($fsIn);
                            // $distance = TerminalDistance::where('airport_id', $airportId)
                            //     ->where('terminal_from', $existing->terminal_name)
                            //     ->where('terminal_to', $fs->terminal_name)
                            //     ->value('distance');
                            $fsOut = Carbon::parse($fs->sla_time_out);
                            $existingIn = Carbon::parse($existing->sla_time_in);

                            // ⛔️ Check gap between sequences: no more than 2 hours
                            $gapBefore = $fsIn->diffInMinutes($existingOut, false);
                            $gapAfter = $existingIn->diffInMinutes($fsOut, false);

                            if (($gapBefore > 0 && $gapBefore > 120) || ($gapAfter > 0 && $gapAfter > 120)) {
                                $timeGapValid = false;
                                break 2;
                            }
                            // if (
                            //     $fs->terminal_name !== $existing->terminal_name
                            //     // &&
                            //     // $gap > 0 && $gap < 30
                            // ) {
                            //     // Too little time to switch terminals
                            //     // log::info([$fs->flight_no, $fs->terminal_name,$existing->terminal_name ,$existing->flight_no,$gap]);
                            //     $timeGapValid = false;
                            //     break 2;
                            // }
                        }

                        $lastSequence = end($existingRow);
                        if ($lastSequence) {
                            $gapHours = Carbon::parse($fs->sla_time_in)->diffInHours(Carbon::parse($lastSequence->sla_time_out), false);
                            if ($gapHours > 2) {
                                $timeGapValid = false;
                                break;
                            }
                        }
                    }

                    if (!$hasOverlap && $timeGapValid) {
                        $rowNum = $existingRow[0]->row;
                        foreach ($finalGroup as $fs) {
                            $fs->row = $rowNum;
                            $fs->save();
                            $rows[$shiftId][$rowIndex][] = $fs;
                        }
                        $assigned = true;
                        break;
                    }
                }

                if (!$assigned) {
                    $rowNum = $globalRowCounter++;
                    foreach ($finalGroup as $fs) {
                        $fs->row = $rowNum;
                        $fs->save();
                    }
                    $rows[$shiftId][] = $finalGroup->values()->all();
                }
            }
        }
    }
    const MIN_DURATION_TO_STAND_ALONE = 20; // minutes

    // public function repackSlasFromRow400($airportId, $date, $department, $airline_id)
    // {

    //     $newRowStart = 1;
    //     $maxGapMinutes = $this->rosterSetting->allowed_gap ?? 0;
    //     $maxRowDuration = $this->rosterSetting->maximum_duty_hours ?? 0; // 10 hours
    //     $allowedOverlap = $this->rosterSetting->allowed_overlapping_minutes ?? 0;
    //     $excludedServices = json_decode($this->rosterSetting->exclude_services, true) ?? [];

    //     $priorityServices = [34, 35, 39];

    //     $slas = StaffSequence::where('airport_id', $airportId)
    //         ->whereNull('employee_id')
    //         ->when($airline_id, function ($query) use ($airline_id) {
    //             $query->whereIn('airline_id', $airline_id);
    //         })

    //         ->whereDate('date', $date)
    //         ->where('row', null)
    //         ->whereNotNull('sla_id')
    //         ->with(['slaService.airlineSla', 'shift'])
    //         ->orderBy('sla_time_in')
    //         ->get();

    //     $slas = $slas->filter(function ($sla) use ($excludedServices) {
    //         return !in_array($sla->slaService?->airlineSla?->service_id, $excludedServices);
    //     });

    //     Log::info("📋 Starting SLA repack", [
    //         'total_slas' => $slas->count(),
    //         'airport_id' => $airportId,
    //         'date'       => $date,
    //         'min_duration_rule' => self::MIN_DURATION_TO_STAND_ALONE . ' minutes'
    //     ]);

    //     $rows = [];
    //     foreach ($slas as $sla) {
    //         $inserted = false;

    //         $slaDuration = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out));
    //         $flightNumber = $sla->flight_no;

    //         // Rule: Short-duration SLAs (<20min) should stay with their flight
    //         if ($slaDuration < self::MIN_DURATION_TO_STAND_ALONE && !empty($flightNumber)) {
    //             Log::info("🔍 Short duration SLA detected", [
    //                 'sla_id' => $sla->id,
    //                 'flight' => $flightNumber,
    //                 'duration' => $slaDuration,
    //                 'service' => $sla->slaService?->airlineSla?->service_id
    //             ]);

    //             // First pass: try to place with same flight in existing rows with strict gap check
    //             foreach ($rows as $rowIndex => &$row) {
    //                 $hasSameFlight = collect($row)->contains(function ($existingSla) use ($flightNumber) {
    //                     return $existingSla->flight_no === $flightNumber;
    //                 });

    //                 if ($hasSameFlight) {
    //                     $conflict = $this->checkSlaConflict($sla, $row, $allowedOverlap);

    //                     // Additional check: ensure gap is ≤ 2 minutes for short SLAs
    //                     $gapOkay = $this->checkShortSlaGap($sla, $row, 2); // 2 minutes max gap

    //                     if (!$conflict && $gapOkay) {
    //                         $row[] = $sla;
    //                         $inserted = true;
    //                         Log::info("✅ Short SLA assigned to same flight row", [
    //                             'sla_id' => $sla->id,
    //                             'flight' => $flightNumber,
    //                             'row' => $rowIndex + $newRowStart,
    //                         ]);
    //                         break;
    //                     } else {
    //                         Log::info("⚠️ Short SLA rejected - gap too large or conflict", [
    //                             'sla_id' => $sla->id,
    //                             'flight' => $flightNumber,
    //                             'conflict' => $conflict,
    //                             'gap_okay' => $gapOkay
    //                         ]);
    //                     }
    //                 }
    //             }

    //             // Second pass: if not placed with same flight, try adjacent time slots with strict gap
    //             if (!$inserted) {
    //                 foreach ($rows as $rowIndex => &$row) {
    //                     $hasAdjacentFlight = collect($row)->contains(function ($existingSla) use ($flightNumber, $sla) {
    //                         if ($existingSla->flight_no === $flightNumber) {
    //                             $existingTime = Carbon::parse($existingSla->sla_time_out);
    //                             $slaTime = Carbon::parse($sla->sla_time_in);
    //                             return abs($existingTime->diffInMinutes($slaTime)) <= 2; // Strict 2-minute gap
    //                         }
    //                         return false;
    //                     });

    //                     if ($hasAdjacentFlight) {
    //                         $conflict = $this->checkSlaConflict($sla, $row, $allowedOverlap);
    //                         $gapOkay = $this->checkShortSlaGap($sla, $row, 2); // 2 minutes max gap

    //                         if (!$conflict && $gapOkay) {
    //                             $row[] = $sla;
    //                             $inserted = true;
    //                             Log::info("✅ Short SLA assigned to adjacent flight row", [
    //                                 'sla_id' => $sla->id,
    //                                 'flight' => $flightNumber,
    //                                 'row' => $rowIndex + $newRowStart,
    //                             ]);
    //                             break;
    //                         }
    //                     }
    //                 }
    //             }

    //             if ($inserted) {
    //                 continue;
    //             }
    //         }

    //         // Normal processing for all SLAs (including short ones that couldn't be placed with their flight)
    //         Log::info("➡️ Processing SLA", [
    //             'sla_id'    => $sla->id,
    //             'service_id' => $sla->slaService?->airlineSla?->service_id,
    //             'time_in'   => $sla->sla_time_in,
    //             'time_out'  => $sla->sla_time_out,
    //             'terminal'  => $sla->terminal_name,
    //             'duration'  => $slaDuration,
    //             'flight'    => $flightNumber
    //         ]);

    //         foreach ($rows as $rowIndex => &$row) {
    //             $conflict = false;

    //             foreach ($row as $existingSla) {
    //                 $startA = Carbon::parse($sla->sla_time_in);
    //                 $endA = Carbon::parse($sla->sla_time_out);
    //                 $startB = Carbon::parse($existingSla->sla_time_in);
    //                 $endB = Carbon::parse($existingSla->sla_time_out);

    //                 $overlap = $endA->lt($startB) || $startA->gt($endB)
    //                     ? 0
    //                     : min($endA->diffInMinutes($startB, false), $endB->diffInMinutes($startA, false)) * -1;

    //                 if ($overlap > $allowedOverlap) {
    //                     Log::info("⛔ Overlap conflict", [
    //                         'sla_id'        => $sla->id,
    //                         'existing_sla'  => $existingSla->id,
    //                         'overlap'       => $overlap,
    //                         'allowed'       => $allowedOverlap,
    //                     ]);
    //                     $conflict = true;
    //                     break;
    //                 }
    //             }

    //             if (!$conflict) {
    //                 $sortedRow = collect($row)->sortBy('sla_time_in')->values();
    //                 $lastSla = $sortedRow->last();

    //                 $gap = Carbon::parse($sla->sla_time_in)->diffInMinutes($lastSla->sla_time_out);
    //                 $earliest = Carbon::parse($sortedRow->first()->sla_time_in);
    //                 $latest = Carbon::parse($sortedRow->last()->sla_time_out);

    //                 $newStart = min($earliest, Carbon::parse($sla->sla_time_in));
    //                 $newEnd = max($latest, Carbon::parse($sla->sla_time_out));
    //                 $newDuration = $newStart->diffInMinutes($newEnd);

    //                 $rowTerminals = collect($row)->pluck('terminal_name')->unique()->values();
    //                 $terminalGapOkay = true;
    //                 $terminalConsistent = true;

    //                 if ($rowTerminals->count() === 1) {
    //                     if ($rowTerminals[0] !== $sla->terminal_name) {
    //                         $terminalGap = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($lastSla->sla_time_out));
    //                         if ($terminalGap < 25) {
    //                             $terminalGapOkay = false;
    //                             Log::info("⚠️ Terminal switch gap too small", [
    //                                 'sla_id'       => $sla->id,
    //                                 'gap'          => $terminalGap,
    //                                 'required_min' => 25,
    //                             ]);
    //                         }
    //                     }
    //                 } elseif ($rowTerminals->count() > 1) {
    //                     if ($sla->terminal_name !== $rowTerminals->last()) {
    //                         $terminalConsistent = false;
    //                         Log::info("⚠️ Terminal consistency failed", [
    //                             'sla_id'    => $sla->id,
    //                             'terminals' => $rowTerminals,
    //                         ]);
    //                     }
    //                 }

    //                 if ($gap <= $maxGapMinutes && $newDuration <= $maxRowDuration && $terminalGapOkay && $terminalConsistent) {
    //                     $row[] = $sla;
    //                     $inserted = true;
    //                     Log::info("✅ SLA assigned to row", [
    //                         'sla_id' => $sla->id,
    //                         'row'    => $rowIndex + $newRowStart,
    //                     ]);
    //                     break;
    //                 }
    //             }
    //         }

    //         if (!$inserted) {
    //             $nextRow = $this->nextAvailableRow($airportId, $date, $department, $airline_id);
    //             $sla->row = $newRowStart;   // assign the current row number
    //             $sla->save();

    //             $rows[] = [$sla];

    //             Log::info("📌 SLA started and saved to new row", [
    //                 'sla_id' => $sla->id,
    //                 'row'    => $newRowStart,
    //             ]);

    //             $newRowStart++; // move to next row for future new rows
    //         }
    //     }

    //     $toReprocess = [];
    //     foreach ($rows as &$rowSlas) {
    //         $sorted = collect($rowSlas)->sortBy('sla_time_in')->values();
    //         if ($sorted->count() >= 2) {
    //             $last = Carbon::parse($sorted->last()->sla_time_in);
    //             $secondLast = Carbon::parse($sorted->get($sorted->count() - 2)->sla_time_out);
    //             $gap = $last->diffInMinutes($secondLast);

    //             if ($gap > 60) {
    //                 $removed = $sorted->last();
    //                 $toReprocess[] = $removed;
    //                 $rowSlas = $sorted->slice(0, -1)->all();

    //                 Log::info("🔄 SLA removed for reprocessing due to >60 min gap", [
    //                     'sla_id' => $removed->id,
    //                     'gap'    => $gap,
    //                 ]);
    //             }
    //         }
    //     }

    //     foreach ($rows as $rowSlas) {
    //         $rowNum = $newRowStart++;
    //         foreach ($rowSlas as $s) {
    //             $s->row = $rowNum;
    //             $s->save();
    //             Log::info("💾 SLA saved to row", [
    //                 'sla_id' => $s->id,
    //                 'row'    => $rowNum,
    //             ]);
    //         }
    //     }

    //     foreach ($toReprocess as $s) {
    //         $slaDuration = Carbon::parse($s->sla_time_in)->diffInMinutes(Carbon::parse($s->sla_time_out));

    //         if ($slaDuration < self::MIN_DURATION_TO_STAND_ALONE) {
    //             // Try one more time to place it with strict gap requirements
    //             $placed = $this->tryPlaceShortSlaStrict($s, $rows, $flightNumber, 2);

    //             if (!$placed) {
    //                 Log::info("⚠️ Short SLA sent to overflow despite duration rule", [
    //                     'sla_id' => $s->id,
    //                     'duration' => $slaDuration,
    //                     'flight' => $s->flight_no
    //                 ]);
    //                 $s->row = 498;
    //                 $s->save();
    //             }
    //         } else {
    //             $s->row = 498;
    //             $s->save();
    //         }

    //         Log::info("🚨 SLA reprocessed to row 498", ['sla_id' => $s->id]);
    //     }

    //     $slas = StaffSequence::where('airport_id', $airportId)
    //         ->whereNull('employee_id')
    //         ->when($airline_id, function ($query) use ($airline_id) {
    //             $query->whereIn('airline_id', $airline_id);
    //         })
    //         ->whereDate('date', $date)
    //         ->where('row', null)
    //         ->whereNotNull('sla_id')
    //         ->with(['slaService.airlineSla', 'shift'])
    //         ->orderBy('sla_time_in')
    //         ->get();

    //     $slas = $slas->filter(function ($sla) {
    //         return in_array($sla->slaService?->airlineSla?->service_id, [36, 56, 38, 57, 37, 53, 75]);
    //     });

    //     foreach ($slas as $seq) {
    //         $serviceId = optional($seq->slaService->airlineSla)->service_id;
    //         if (in_array($serviceId, $excludedServices)) {
    //             $seq->row = 498;
    //             $seq->save();
    //         }
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'SLAs repacked into rows with short-duration flight association rule applied.',
    //         'short_duration_rule' => self::MIN_DURATION_TO_STAND_ALONE . ' minutes'
    //     ]);
    // }
    private function tryPlaceShortSlaStrict($sla, &$rows, $flightNumber, $maxGapMinutes)
    {
        $allowedOverlap = $this->rosterSetting->allowed_overlapping_minutes ?? 0;

        foreach ($rows as &$row) {
            $hasSameFlight = collect($row)->contains(function ($existingSla) use ($flightNumber) {
                return $existingSla->flight_no === $flightNumber;
            });

            if ($hasSameFlight) {
                $conflict = $this->checkSlaConflict($sla, $row, $allowedOverlap);
                $gapOkay = $this->checkShortSlaGap($sla, $row, $maxGapMinutes);

                if (!$conflict && $gapOkay) {
                    $row[] = $sla;
                    return true;
                }
            }
        }

        return false;
    }
    public function sequencebytimeroster($airportId, $date, $department, $airline_id)
    {

        $newRowStart = 1;
        $maxGapMinutes = $this->rosterSetting->allowed_gap ?? 0;
        $maxRowDuration = $this->rosterSetting->maximum_duty_hours ?? 0; // 10 hours
        $allowedOverlap = $this->rosterSetting->allowed_overlapping_minutes ?? 0;
        $excludedServices = json_decode($this->rosterSetting->exclude_services, true) ?? [];

        $priorityServices = [34, 35, 39];

        $slas = StaffSequence::where('airport_id', $airportId)
            ->whereNull('employee_id')
            ->when($airline_id, function ($query) use ($airline_id) {
                $query->whereIn('airline_id', $airline_id);
            })

            ->whereDate('date', $date)
            ->where('row', null)
            ->whereNotNull('sla_id')
            ->with(['slaService.airlineSla'])
            ->orderBy('sla_time_in')
            ->get();

        $slas = $slas->filter(function ($sla) use ($excludedServices) {
            return !in_array($sla->slaService?->airlineSla?->service_id, $excludedServices);
        });

        Log::info("📋 Starting SLA repack", [
            'total_slas' => $slas->count(),
            'airport_id' => $airportId,
            'date'       => $date,
            'min_duration_rule' => self::MIN_DURATION_TO_STAND_ALONE . ' minutes'
        ]);

        $rows = [];
        foreach ($slas as $sla) {
            $inserted = false;

            $slaDuration = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out));
            $flightNumber = $sla->flight_no;

            // Rule: Short-duration SLAs (<20min) should stay with their flight
            if ($slaDuration < self::MIN_DURATION_TO_STAND_ALONE && !empty($flightNumber)) {
                Log::info("🔍 Short duration SLA detected", [
                    'sla_id' => $sla->id,
                    'flight' => $flightNumber,
                    'duration' => $slaDuration,
                    'service' => $sla->slaService?->airlineSla?->service_id
                ]);

                // First pass: try to place with same flight in existing rows
                foreach ($rows as $rowIndex => &$row) {
                    $hasSameFlight = collect($row)->contains(function ($existingSla) use ($flightNumber) {
                        return $existingSla->flight_no === $flightNumber;
                    });

                    if ($hasSameFlight) {
                        $conflict = $this->checkSlaConflict($sla, $row, $allowedOverlap);

                        if (!$conflict) {
                            $row[] = $sla;
                            $inserted = true;
                            Log::info("✅ Short SLA assigned to same flight row", [
                                'sla_id' => $sla->id,
                                'flight' => $flightNumber,
                                'row' => $rowIndex + $newRowStart,
                            ]);
                            break;
                        }
                    }
                }

                // Second pass: if not placed with same flight, try adjacent time slots
                if (!$inserted) {
                    foreach ($rows as $rowIndex => &$row) {
                        $hasAdjacentFlight = collect($row)->contains(function ($existingSla) use ($flightNumber, $sla) {
                            if ($existingSla->flight_no === $flightNumber) {
                                $existingTime = Carbon::parse($existingSla->sla_time_out);
                                $slaTime = Carbon::parse($sla->sla_time_in);
                                return abs($existingTime->diffInMinutes($slaTime)) <= 30; // Within 30 minutes
                            }
                            return false;
                        });

                        if ($hasAdjacentFlight) {
                            $conflict = $this->checkSlaConflict($sla, $row, $allowedOverlap);

                            if (!$conflict) {
                                $row[] = $sla;
                                $inserted = true;
                                Log::info("✅ Short SLA assigned to adjacent flight row", [
                                    'sla_id' => $sla->id,
                                    'flight' => $flightNumber,
                                    'row' => $rowIndex + $newRowStart,
                                ]);
                                break;
                            }
                        }
                    }
                }

                if ($inserted) {
                    continue;
                }
            }

            // Normal processing for all SLAs (including short ones that couldn't be placed with their flight)
            Log::info("➡️ Processing SLA", [
                'sla_id'    => $sla->id,
                'service_id' => $sla->slaService?->airlineSla?->service_id,
                'time_in'   => $sla->sla_time_in,
                'time_out'  => $sla->sla_time_out,
                'terminal'  => $sla->terminal_name,
                'duration'  => $slaDuration,
                'flight'    => $flightNumber
            ]);

            foreach ($rows as $rowIndex => &$row) {
                $conflict = false;

                foreach ($row as $existingSla) {
                    $startA = Carbon::parse($sla->sla_time_in)->addSeconds(45);
                    $endA = Carbon::parse($sla->sla_time_out)->subSeconds(45);
                    $startB = Carbon::parse($existingSla->sla_time_in)->addSeconds(45);
                    $endB = Carbon::parse($existingSla->sla_time_out)->subSeconds(45);

                    $overlap = $endA->lt($startB) || $startA->gt($endB)
                        ? 0
                        : min($endA->diffInMinutes($startB, false), $endB->diffInMinutes($startA, false)) * -1;

                    if ($overlap > $allowedOverlap) {
                        Log::info("⛔ Overlap conflict", [
                            'sla_id'        => $sla->id,
                            'existing_sla'  => $existingSla->id,
                            'overlap'       => $overlap,
                            'allowed'       => $allowedOverlap,
                        ]);
                        $conflict = true;
                        break;
                    }
                }

                if (!$conflict) {
                    $sortedRow = collect($row)->sortBy('sla_time_in')->values();
                    $lastSla = $sortedRow->last();

                    $gap = Carbon::parse($sla->sla_time_in)->diffInMinutes($lastSla->sla_time_out);
                    $earliest = Carbon::parse($sortedRow->first()->sla_time_in);
                    $latest = Carbon::parse($sortedRow->last()->sla_time_out);

                    $newStart = min($earliest, Carbon::parse($sla->sla_time_in));
                    $newEnd = max($latest, Carbon::parse($sla->sla_time_out));
                    $newDuration = $newStart->diffInMinutes($newEnd);

                    $rowTerminals = collect($row)->pluck('terminal_name')->unique()->values();
                    $terminalGapOkay = true;
                    $terminalConsistent = true;

                    if ($rowTerminals->count() === 1) {
                        if ($rowTerminals[0] !== $sla->terminal_name) {
                            $terminalGap = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($lastSla->sla_time_out));
                            if ($terminalGap < 25) {
                                $terminalGapOkay = false;
                                Log::info("⚠️ Terminal switch gap too small", [
                                    'sla_id'       => $sla->id,
                                    'gap'          => $terminalGap,
                                    'required_min' => 25,
                                ]);
                            }
                        }
                    } elseif ($rowTerminals->count() > 1) {
                        if ($sla->terminal_name !== $rowTerminals->last()) {
                            $terminalConsistent = false;
                            Log::info("⚠️ Terminal consistency failed", [
                                'sla_id'    => $sla->id,
                                'terminals' => $rowTerminals,
                            ]);
                        }
                    }

                    if ($gap <= $maxGapMinutes && $newDuration <= $maxRowDuration && $terminalGapOkay && $terminalConsistent) {
                        $row[] = $sla;
                        $inserted = true;
                        Log::info("✅ SLA assigned to row", [
                            'sla_id' => $sla->id,
                            'row'    => $rowIndex + $newRowStart,
                        ]);
                        break;
                    }
                }
            }

            if (!$inserted) {
                $nextRow = $this->nextAvailableRow($airportId, $date, $department, $airline_id);
                $sla->row = $newRowStart;   // assign the current row number
                $sla->save();

                $rows[] = [$sla];

                Log::info("📌 SLA started and saved to new row", [
                    'sla_id' => $sla->id,
                    'row'    => $newRowStart,
                ]);

                $newRowStart++; // move to next row for future new rows
            }
        }

        $toReprocess = [];
        foreach ($rows as &$rowSlas) {
            $sorted = collect($rowSlas)->sortBy('sla_time_in')->values();
            if ($sorted->count() >= 2) {
                $last = Carbon::parse($sorted->last()->sla_time_in);
                $secondLast = Carbon::parse($sorted->get($sorted->count() - 2)->sla_time_out);
                $gap = $last->diffInMinutes($secondLast);

                if ($gap > 60) {
                    $removed = $sorted->last();
                    $toReprocess[] = $removed;
                    $rowSlas = $sorted->slice(0, -1)->all();

                    Log::info("🔄 SLA removed for reprocessing due to >60 min gap", [
                        'sla_id' => $removed->id,
                        'gap'    => $gap,
                    ]);
                }
            }
        }

        foreach ($rows as $rowSlas) {
            $rowNum = $newRowStart++;
            foreach ($rowSlas as $s) {
                $s->row = $rowNum;
                $s->save();
                Log::info("💾 SLA saved to row", [
                    'sla_id' => $s->id,
                    'row'    => $rowNum,
                ]);
            }
        }

        foreach ($toReprocess as $s) {
            $slaDuration = Carbon::parse($s->sla_time_in)->diffInMinutes(Carbon::parse($s->sla_time_out));

            if ($slaDuration < self::MIN_DURATION_TO_STAND_ALONE) {
                Log::info("⚠️ Short SLA sent to overflow despite duration rule", [
                    'sla_id' => $s->id,
                    'duration' => $slaDuration,
                    'flight' => $s->flight_no
                ]);
            }

            $s->row = 498;
            $s->save();
            Log::info("🚨 SLA reprocessed to row 498", ['sla_id' => $s->id]);
        }

        $slas = StaffSequence::where('airport_id', $airportId)
            ->whereNull('employee_id')
            ->when($airline_id, function ($query) use ($airline_id) {
                $query->whereIn('airline_id', $airline_id);
            })
            ->whereDate('date', $date)
            ->where('row', null)
            ->whereNotNull('sla_id')
            ->with(['slaService.airlineSla'])
            ->orderBy('sla_time_in')
            ->get();

        $slas = $slas->filter(function ($sla) {
            return in_array($sla->slaService?->airlineSla?->service_id, [36, 56, 38, 57, 37, 53, 75]);
        });

        foreach ($slas as $seq) {
            $serviceId = optional($seq->slaService->airlineSla)->service_id;
            if (in_array($serviceId, $excludedServices)) {
                $seq->row = 498;
                $seq->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'SLAs repacked into rows with short-duration flight association rule applied.',
            'short_duration_rule' => self::MIN_DURATION_TO_STAND_ALONE . ' minutes'
        ]);
    }

    private function checkShortSlaGap($sla, $rowSLAs, $maxGapMinutes = 2)
    {
        $slaStart = Carbon::parse($sla->sla_time_in);
        $slaEnd = Carbon::parse($sla->sla_time_out);

        foreach ($rowSLAs as $existingSla) {
            $existingStart = Carbon::parse($existingSla->sla_time_in);
            $existingEnd = Carbon::parse($existingSla->sla_time_out);

            // Check gap before existing SLA
            $gapBefore = $slaEnd->diffInMinutes($existingStart, false);
            if ($gapBefore > 0 && $gapBefore <= $maxGapMinutes) {
                return true;
            }

            // Check gap after existing SLA
            $gapAfter = $existingEnd->diffInMinutes($slaStart, false);
            if ($gapAfter > 0 && $gapAfter <= $maxGapMinutes) {
                return true;
            }

            // Check if it fits exactly between two SLAs
            foreach ($rowSLAs as $otherSla) {
                if ($existingSla->id !== $otherSla->id) {
                    $otherEnd = Carbon::parse($otherSla->sla_time_out);
                    $otherStart = Carbon::parse($otherSla->sla_time_in);

                    if ($existingEnd->lt($otherStart)) {
                        $gapBetween = $existingEnd->diffInMinutes($otherStart);
                        if (
                            $gapBetween >= 0 && $slaStart->diffInMinutes($existingEnd) <= $maxGapMinutes
                            && $otherStart->diffInMinutes($slaEnd) <= $maxGapMinutes
                        ) {
                            return true;
                        }
                    }
                }
            }
        }

        Log::info("⚠️ Short SLA gap too large", [
            'sla_id' => $sla->id,
            'max_allowed_gap' => $maxGapMinutes
        ]);

        return false;
    }
    // public function repackSlasFromRow400($airportId, $date, $department, $airline_id)
    // {
    //     $newRowStart = 1;
    //     $maxGapMinutes = $this->rosterSetting->allowed_gap ?? 0;
    //     $maxRowDuration = $this->rosterSetting->maximum_duty_hours ?? 0; // 10 hours
    //     $allowedOverlap = $this->rosterSetting->allowed_overlapping_minutes ?? 0;
    //     $excludedServices = json_decode($this->rosterSetting->exclude_services, true) ?? [];

    //     // $excludedServices = [36, 56, 38, 57, 37, 53, 75];
    //     $priorityServices = [34, 35, 39];

    //     $slas = StaffSequence::where('airport_id', $airportId)
    //         ->whereNull('employee_id')
    //         ->when($airline_id, function ($query) use ($airline_id) {
    //             $query->whereIn('airline_id', $airline_id);
    //         })
    //         ->whereDate('date', $date)
    //         ->where('row', null)
    //         ->whereNotNull('sla_id')
    //         ->with(['slaService.airlineSla', 'shift'])
    //         ->orderBy('sla_time_in')
    //         ->get();

    //     $slas = $slas->filter(function ($sla) use ($excludedServices) {
    //         return !in_array($sla->slaService?->airlineSla?->service_id, $excludedServices);
    //     });

    //     // Log::info("📋 Starting SLA repack", [
    //     //     'total_slas' => $slas->count(),
    //     //     'airport_id' => $airportId,
    //     //     'date'       => $date,
    //     // ]);

    //     $rows = [];
    //     foreach ($slas as $sla) {
    //         $inserted = false;

    //         // Log::info("➡️ Processing SLA", [
    //         //     'sla_id'    => $sla->id,
    //         //     'service_id' => $sla->slaService?->airlineSla?->service_id,
    //         //     'time_in'   => $sla->sla_time_in,
    //         //     'time_out'  => $sla->sla_time_out,
    //         //     'terminal'  => $sla->terminal_name,
    //         // ]);

    //         foreach ($rows as $rowIndex => &$row) {
    //             $conflict = false;

    //             foreach ($row as $existingSla) {
    //                 $startA = Carbon::parse($sla->sla_time_in);
    //                 $endA = Carbon::parse($sla->sla_time_out);
    //                 $startB = Carbon::parse($existingSla->sla_time_in);
    //                 $endB = Carbon::parse($existingSla->sla_time_out);

    //                 $overlap = $endA->lt($startB) || $startA->gt($endB)
    //                     ? 0
    //                     : min($endA->diffInMinutes($startB, false), $endB->diffInMinutes($startA, false)) * -1;

    //                 if ($overlap > $allowedOverlap) {
    //                     // Log::info("⛔ Overlap conflict", [
    //                     //     'sla_id'        => $sla->id,
    //                     //     'existing_sla'  => $existingSla->id,
    //                     //     'overlap'       => $overlap,
    //                     //     'allowed'       => $allowedOverlap,
    //                     // ]);
    //                     $conflict = true;
    //                     break;
    //                 }
    //             }

    //             if (!$conflict) {
    //                 $sortedRow = collect($row)->sortBy('sla_time_in')->values();
    //                 $lastSla = $sortedRow->last();

    //                 $gap = Carbon::parse($sla->sla_time_in)->diffInMinutes($lastSla->sla_time_out);
    //                 $earliest = Carbon::parse($sortedRow->first()->sla_time_in);
    //                 $latest = Carbon::parse($sortedRow->last()->sla_time_out);

    //                 $newStart = min($earliest, Carbon::parse($sla->sla_time_in));
    //                 $newEnd = max($latest, Carbon::parse($sla->sla_time_out));
    //                 $newDuration = $newStart->diffInMinutes($newEnd);

    //                 $rowTerminals = collect($row)->pluck('terminal_name')->unique()->values();
    //                 $terminalGapOkay = true;
    //                 $terminalConsistent = true;

    //                 if ($rowTerminals->count() === 1) {
    //                     if ($rowTerminals[0] !== $sla->terminal_name) {
    //                         $terminalGap = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($lastSla->sla_time_out));
    //                         if ($terminalGap < 25) {
    //                             $terminalGapOkay = false;
    //                             // Log::info("⚠️ Terminal switch gap too small", [
    //                             //     'sla_id'       => $sla->id,
    //                             //     'gap'          => $terminalGap,
    //                             //     'required_min' => 25,
    //                             // ]);
    //                         }
    //                     }
    //                 } elseif ($rowTerminals->count() > 1) {
    //                     if ($sla->terminal_name !== $rowTerminals->last()) {
    //                         $terminalConsistent = false;
    //                         // Log::info("⚠️ Terminal consistency failed", [
    //                         //     'sla_id'    => $sla->id,
    //                         //     'terminals' => $rowTerminals,
    //                         // ]);
    //                     }
    //                 }

    //                 if ($gap <= $maxGapMinutes && $newDuration <= $maxRowDuration && $terminalGapOkay && $terminalConsistent) {
    //                     $row[] = $sla;
    //                     $inserted = true;
    //                     // Log::info("✅ SLA assigned to row", [
    //                     //     'sla_id' => $sla->id,
    //                     //     'row'    => $rowIndex + $newRowStart,
    //                     // ]);
    //                     break;
    //                 }
    //             }
    //         }

    //         if (!$inserted) {
    //             $nextRow = $this->nextAvailableRow($airportId, $date, $department, $airline_id);
    //             $sla->row = $newRowStart;   // assign the current row number
    //             $sla->save();

    //             $rows[] = [$sla];

    //             // Log::info("📌 SLA started and saved to new row", [
    //             //     'sla_id' => $sla->id,
    //             //     'row'    => $newRowStart,
    //             // ]);

    //             $newRowStart++; // move to next row for future new rows
    //         }
    //     }

    //     $toReprocess = [];
    //     foreach ($rows as &$rowSlas) {
    //         $sorted = collect($rowSlas)->sortBy('sla_time_in')->values();
    //         if ($sorted->count() >= 2) {
    //             $last = Carbon::parse($sorted->last()->sla_time_in);
    //             $secondLast = Carbon::parse($sorted->get($sorted->count() - 2)->sla_time_out);
    //             $gap = $last->diffInMinutes($secondLast);

    //             if ($gap > 60) {
    //                 $removed = $sorted->last();
    //                 $toReprocess[] = $removed;
    //                 $rowSlas = $sorted->slice(0, -1)->all();

    //                 Log::info("🔄 SLA removed for reprocessing due to >60 min gap", [
    //                     'sla_id' => $removed->id,
    //                     'gap'    => $gap,
    //                 ]);
    //             }
    //         }
    //     }

    //     foreach ($rows as $rowSlas) {
    //         $rowNum = $newRowStart++;
    //         foreach ($rowSlas as $s) {
    //             $s->row = $rowNum;
    //             $s->save();
    //             Log::info("💾 SLA saved to row", [
    //                 'sla_id' => $s->id,
    //                 'row'    => $rowNum,
    //             ]);
    //         }
    //     }

    //     foreach ($toReprocess as $s) {
    //         $s->row = 498;
    //         $s->save();
    //         Log::info("🚨 SLA reprocessed to row 498", ['sla_id' => $s->id]);
    //     }

    //     $slas = StaffSequence::where('airport_id', $airportId)
    //         ->whereNull('employee_id')
    //         ->when($airline_id, function ($query) use ($airline_id) {
    //             $query->whereIn('airline_id', $airline_id);
    //         })
    //         ->whereDate('date', $date)
    //         ->where('row', null)
    //         ->whereNotNull('sla_id')
    //         ->with(['slaService.airlineSla', 'shift'])
    //         ->orderBy('sla_time_in')
    //         ->get();

    //     $slas = $slas->filter(function ($sla) {
    //         return in_array($sla->slaService?->airlineSla?->service_id, [36, 56, 38, 57, 37, 53, 75]);
    //     });

    //     foreach ($slas as $seq) {
    //         $serviceId = optional($seq->slaService->airlineSla)->service_id;
    //         if (in_array($serviceId, $excludedServices)) {
    //             $seq->row = 498;
    //             $seq->save();
    //         }
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'SLAs repacked into rows with logging of skipped/reprocessed items.',
    //     ]);
    // }
    public function repackSlasFromRow400($airportId, $date, $department, $airline_id, $rosterSetting, $department_id)
    {
        // Log::info('Starting repackSlasFromRow400', [
        //     'airport_id' => $airportId,
        //     'date' => $date,
        //     'department' => $department,
        //     'airline_id' => $airline_id
        // ]);

        $newRowStart = 1;
        $maxGapMinutes = $rosterSetting->allowed_gap ?? 0;
        $maxRowDuration = $rosterSetting->maximum_duty_hours ?? 0;
        $allowedOverlap = $rosterSetting->allowed_overlapping_minutes ?? 0;
        $excludedServices = json_decode($rosterSetting->exclude_services, true) ?? [];
        $priorityServices = [34, 35, 39];
        $department_type = $rosterSetting->department_type ?? null;
        $terminal_setting = $rosterSetting->terminal_setting ?? null;

        // Ensure $department is always an array if not null, otherwise empty array
        $department = is_array($department) ? $department : (is_null($department) ? [] : [$department]);

        // If department is null/empty but department_id is not null, do not show any data (return empty collection)
        if ((empty($department) || $department === [null]) && !empty($department_id)) {
            $slas = collect();
        } else {
            $slas = StaffSequence::where('airport_id', $airportId)
                ->whereNull('employee_id')
                ->when($airline_id, function ($query) use ($airline_id) {
                    $query->whereIn('airline_id', $airline_id);
                })
                ->whereDate('date', $date)
                ->where('row', null)
                ->whereNotNull('sla_id')
                ->with(['slaService.airlineSla'])
                ->orderBy('sla_time_in')
                ->get();

            $slas = $slas->filter(function ($sla) use ($excludedServices) {
                return !in_array($sla->slaService?->airlineSla?->service_id, $excludedServices);
            });

            if (!empty($department) && $department_type == "by_sla") {
                $slas = $slas->filter(function ($sla) use ($department) {
                    return in_array($sla->slaService?->airlineSla?->service_id, $department);
                });
            }
            if (!empty($department) && $department_type == "by_staff") {
                $slas = $slas->filter(function ($sla) use ($department) {
                    $airlineId = $sla->airline_id;
                    $serviceId = $sla->slaService?->airlineSla?->service_id;
                    // If this airline exists in $department AND the service_id is allowed
                    return isset($department[$airlineId]) && in_array($serviceId, $department[$airlineId]);
                });
            }
        }

        // Group SLAs by flight number for priority processing
        $slasByFlight = $slas->groupBy('flight_no')->sortByDesc(function ($flightSlas) {
            return $flightSlas->count(); // Process flights with more SLAs first
        });

        $rows = [];
        // First pass: Process SLAs flight by flight
        foreach ($slasByFlight as $flightNumber => $flightSlas) {
            if (empty($flightNumber)) {
                continue;
            }

            // Log::info("✈️ Processing flight", [
            //     'flight' => $flightNumber,
            //     'sla_count' => $flightSlas->count(),
            //     'sla_ids' => $flightSlas->pluck('id')->toArray()
            // ]);

            foreach ($flightSlas as $sla) {

                $inserted = false;

                // Try to place in existing rows that already have this flight
                foreach ($rows as $rowIndex => &$row) {
                    $hasSameFlight = collect($row)->contains(function ($existingSla) use ($flightNumber) {
                        return $existingSla->flight_no === $flightNumber;
                    });

                    if ($hasSameFlight) {
                        $conflict = $this->checkSlaConflict($sla, $row, $allowedOverlap);

                        if (!$conflict) {
                            $sortedRow = collect($row)->sortBy('sla_time_in')->values();
                            $lastSla = $sortedRow->last();

                            // // Add detailed logging for gap calculation
                            // Log::info("🔍 Gap calculation details", [
                            //     'sla_id' => $sla->id,
                            //     'row_index' => $rowIndex,
                            //     'row_sla_ids' => $sortedRow->pluck('id')->toArray(),
                            //     'last_sla_id' => $lastSla->id,
                            //     'last_sla_end_time' => $lastSla->sla_time_out,
                            //     'new_sla_start_time' => $sla->sla_time_in
                            // ]);

                            $gap = Carbon::parse($sla->sla_time_in)->diffInMinutes($lastSla->sla_time_out);

                            // Log::info("📏 Gap calculation result", [
                            //     'sla_id' => $sla->id,
                            //     'row_index' => $rowIndex,
                            //     'gap_minutes' => $gap,
                            //     'max_allowed_gap' => $maxGapMinutes,
                            //     'gap_ok' => $gap <= $maxGapMinutes
                            // ]);

                            $earliest = Carbon::parse($sortedRow->first()->sla_time_in);
                            $latest = Carbon::parse($sortedRow->last()->sla_time_out);

                            $newStart = min($earliest, Carbon::parse($sla->sla_time_in));
                            $newEnd = max($latest, Carbon::parse($sla->sla_time_out));
                            $newDuration = $newStart->diffInMinutes($newEnd);

                            // // Add detailed logging for duration calculation
                            // Log::info("⏱️ Duration calculation details", [
                            //     'sla_id' => $sla->id,
                            //     'row_index' => $rowIndex,
                            //     'current_earliest' => $earliest->format('H:i'),
                            //     'current_latest' => $latest->format('H:i'),
                            //     'new_sla_start' => Carbon::parse($sla->sla_time_in)->format('H:i'),
                            //     'new_sla_end' => Carbon::parse($sla->sla_time_out)->format('H:i'),
                            //     'proposed_earliest' => $newStart->format('H:i'),
                            //     'proposed_latest' => $newEnd->format('H:i'),
                            //     'new_duration_minutes' => $newDuration,
                            //     'max_allowed_duration' => $maxRowDuration,
                            //     'duration_ok' => $newDuration <= $maxRowDuration
                            // ]);

                            $rowTerminals = collect($row)->pluck('terminal_name')->unique()->values();
                            $terminalGapOkay = true;
                            $terminalConsistent = true;

                            if ($rowTerminals->count() === 1) {
                                if ($rowTerminals[0] !== $sla->terminal_name) {
                                    $terminalGap = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($lastSla->sla_time_out));
                                    $distance = TerminalDistance::where('airport_id', $airportId)
                                        ->where('terminal_from', $lastSla->terminal_name)
                                        ->where('terminal_to', $sla->terminal_name)
                                        ->value('distance');
                                    if ($terminalGap < $distance) {
                                        $terminalGapOkay = false;
                                        // Log::info("⚠️ Terminal gap too small", [
                                        //     'sla_id' => $sla->id,
                                        //     'row_index' => $rowIndex,
                                        //     'terminal_gap_minutes' => $terminalGap,
                                        //     'required_min_gap' => 50
                                        // ]);
                                    }
                                }
                            } elseif ($rowTerminals->count() > 1) {
                                if ($sla->terminal_name !== $rowTerminals->last()) {
                                    $terminalConsistent = false;
                                    // Log::info("⚠️ Terminal inconsistency", [
                                    //     'sla_id' => $sla->id,
                                    //     'row_index' => $rowIndex,
                                    //     'row_terminals' => $rowTerminals->toArray(),
                                    //     'sla_terminal' => $sla->terminal_name
                                    // ]);
                                }
                            }

                            // Log all constraint results
                            // Log::info("📊 Constraint check results", [
                            //     'sla_id' => $sla->id,
                            //     'row_index' => $rowIndex,
                            //     'gap_ok' => $gap <= $maxGapMinutes,
                            //     'duration_ok' => $newDuration <= $maxRowDuration,
                            //     'terminal_gap_ok' => $terminalGapOkay,
                            //     'terminal_consistent' => $terminalConsistent,
                            //     'all_constraints_ok' => ($gap <= $maxGapMinutes && $newDuration <= $maxRowDuration && $terminalGapOkay && $terminalConsistent)
                            // ]);

                            if ($gap <= $maxGapMinutes && $newDuration <= $maxRowDuration && $terminalGapOkay && $terminalConsistent) {
                                $row[] = $sla;
                                $inserted = true;
                                // Log::info("✅ SLA inserted in row", [
                                //     'sla_id' => $sla->id,
                                //     'row_index' => $rowIndex,
                                //     'reason' => 'all constraints satisfied'
                                // ]);
                                break;
                            } else {
                                // Log::info("❌ SLA insertion failed - constraints not met", [
                                //     'sla_id' => $sla->id,
                                //     'row_index' => $rowIndex,
                                //     'failed_constraints' => [
                                //         'gap' => $gap > $maxGapMinutes ? "Gap too large: {$gap} > {$maxGapMinutes}" : null,
                                //         'duration' => $newDuration > $maxRowDuration ? "Duration too long: {$newDuration} > {$maxRowDuration}" : null,
                                //         'terminal_gap' => !$terminalGapOkay ? "Terminal gap too small" : null,
                                //         'terminal_consistency' => !$terminalConsistent ? "Terminal inconsistency" : null
                                //     ]
                                // ]);
                            }
                        }
                    }
                }

                if (!$inserted) {

                    // Try to place in any row (not necessarily same flight)
                    foreach ($rows as $rowIndex => &$row) {
                        $conflict = $this->checkSlaConflict($sla, $row, $allowedOverlap);

                        if (!$conflict) {
                            $sortedRow = collect($row)->sortBy('sla_time_in')->values();
                            $lastSla = $sortedRow->last();

                            // Add detailed logging for gap calculation
                            // Log::info("🔍 Gap calculation details", [
                            //     'sla_id' => $sla->id,
                            //     'row_index' => $rowIndex,
                            //     'row_sla_ids' => $sortedRow->pluck('id')->toArray(),
                            //     'last_sla_id' => $lastSla->id,
                            //     'last_sla_end_time' => $lastSla->sla_time_out,
                            //     'new_sla_start_time' => $sla->sla_time_in
                            // ]);

                            $gap = Carbon::parse($sla->sla_time_in)->diffInMinutes($lastSla->sla_time_out);

                            // Log::info("📏 Gap calculation result", [
                            //     'sla_id' => $sla->id,
                            //     'row_index' => $rowIndex,
                            //     'gap_minutes' => $gap,
                            //     'max_allowed_gap' => $maxGapMinutes,
                            //     'gap_ok' => $gap <= $maxGapMinutes
                            // ]);

                            $earliest = Carbon::parse($sortedRow->first()->sla_time_in);
                            $latest = Carbon::parse($sortedRow->last()->sla_time_out);

                            $newStart = min($earliest, Carbon::parse($sla->sla_time_in));
                            $newEnd = max($latest, Carbon::parse($sla->sla_time_out));
                            $newDuration = $newStart->diffInMinutes($newEnd);

                            // Add detailed logging for duration calculation
                            // Log::info("⏱️ Duration calculation details", [
                            //     'sla_id' => $sla->id,
                            //     'row_index' => $rowIndex,
                            //     'current_earliest' => $earliest->format('H:i'),
                            //     'current_latest' => $latest->format('H:i'),
                            //     'new_sla_start' => Carbon::parse($sla->sla_time_in)->format('H:i'),
                            //     'new_sla_end' => Carbon::parse($sla->sla_time_out)->format('H:i'),
                            //     'proposed_earliest' => $newStart->format('H:i'),
                            //     'proposed_latest' => $newEnd->format('H:i'),
                            //     'new_duration_minutes' => $newDuration,
                            //     'max_allowed_duration' => $maxRowDuration,
                            //     'duration_ok' => $newDuration <= $maxRowDuration
                            // ]);

                            $rowTerminals = collect($row)->pluck('terminal_name')->unique()->values();
                            $terminalGapOkay = true;
                            $terminalConsistent = true;

                            if ($rowTerminals->count() === 1) {
                                if ($rowTerminals[0] !== $sla->terminal_name) {
                                    $distance = TerminalDistance::where('airport_id', $airportId)
                                        ->where('terminal_from', $lastSla->terminal_name)
                                        ->where('terminal_to', $sla->terminal_name)
                                        ->value('distance');
                                    $terminalGap = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($lastSla->sla_time_out));
                                    if ($terminalGap < $distance) {
                                        $terminalGapOkay = false;
                                        // Log::info("⚠️ Terminal gap too small", [
                                        //     'sla_id' => $sla->id,
                                        //     'row_index' => $rowIndex,
                                        //     'terminal_gap_minutes' => $terminalGap,
                                        //     'required_min_gap' => 50
                                        // ]);
                                    }
                                }
                            } elseif ($rowTerminals->count() > 1) {
                                if ($sla->terminal_name !== $rowTerminals->last()) {
                                    $terminalConsistent = false;
                                    // Log::info("⚠️ Terminal inconsistency", [
                                    //     'sla_id' => $sla->id,
                                    //     'row_index' => $rowIndex,
                                    //     'row_terminals' => $rowTerminals->toArray(),
                                    //     'sla_terminal' => $sla->terminal_name
                                    // ]);
                                }
                            }

                            // // Log all constraint results
                            // Log::info("📊 Constraint check results", [
                            //     'sla_id' => $sla->id,
                            //     'row_index' => $rowIndex,
                            //     'gap_ok' => $gap <= $maxGapMinutes,
                            //     'duration_ok' => $newDuration <= $maxRowDuration,
                            //     'terminal_gap_ok' => $terminalGapOkay,
                            //     'terminal_consistent' => $terminalConsistent,
                            //     'all_constraints_ok' => ($gap <= $maxGapMinutes && $newDuration <= $maxRowDuration && $terminalGapOkay && $terminalConsistent)
                            // ]);

                            if ($gap <= $maxGapMinutes && $newDuration <= $maxRowDuration && $terminalGapOkay && $terminalConsistent) {
                                $row[] = $sla;
                                $inserted = true;
                                // Log::info("✅ SLA inserted in row", [
                                //     'sla_id' => $sla->id,
                                //     'row_index' => $rowIndex,
                                //     'reason' => 'all constraints satisfied'
                                // ]);
                                break;
                            } else {
                                // Log::info("❌ SLA insertion failed - constraints not met", [
                                //     'sla_id' => $sla->id,
                                //     'row_index' => $rowIndex,
                                //     'failed_constraints' => [
                                //         'gap' => $gap > $maxGapMinutes ? "Gap too large: {$gap} > {$maxGapMinutes}" : null,
                                //         'duration' => $newDuration > $maxRowDuration ? "Duration too long: {$newDuration} > {$maxRowDuration}" : null,
                                //         'terminal_gap' => !$terminalGapOkay ? "Terminal gap too small" : null,
                                //         'terminal_consistency' => !$terminalConsistent ? "Terminal inconsistency" : null
                                //     ]
                                // ]);
                            }
                        }
                    }
                }

                if (!$inserted) {

                    $sla->row = $newRowStart;
                    $success = $sla->save();

                    if ($success) {
                        $rows[] = [$sla];
                        $newRowStart++;
                    } else {
                        // Log::error("❌ FAILED to save SLA", [
                        //     'sla_id' => $sla->id,
                        //     'errors' => $sla->getErrors()
                        // ]);
                    }
                }
            }
        }

        // Second pass: Process remaining SLAs (those without flight numbers)
        $remainingSlas = $slas->filter(function ($sla) {
            return empty($sla->flight_no);
        });

        foreach ($remainingSlas as $sla) {
            $inserted = false;

            foreach ($rows as $rowIndex => &$row) {
                $conflict = $this->checkSlaConflict($sla, $row, $allowedOverlap);

                if (!$conflict) {
                    $sortedRow = collect($row)->sortBy('sla_time_in')->values();
                    $lastSla = $sortedRow->last();

                    $gap = Carbon::parse($sla->sla_time_in)->diffInMinutes($lastSla->sla_time_out);
                    $earliest = Carbon::parse($sortedRow->first()->sla_time_in);
                    $latest = Carbon::parse($sortedRow->last()->sla_time_out);

                    $newStart = min($earliest, Carbon::parse($sla->sla_time_in));
                    $newEnd = max($latest, Carbon::parse($sla->sla_time_out));
                    $newDuration = $newStart->diffInMinutes($newEnd);

                    $rowTerminals = collect($row)->pluck('terminal_name')->unique()->values();
                    $terminalGapOkay = true;
                    $terminalConsistent = true;

                    if ($rowTerminals->count() === 1) {
                        if ($rowTerminals[0] !== $sla->terminal_name) {
                            $terminalGap = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($lastSla->sla_time_out));
                            $distance = TerminalDistance::where('airport_id', $airportId)
                                ->where('terminal_from', $lastSla->terminal_name)
                                ->where('terminal_to', $sla->terminal_name)
                                ->value('distance');
                            if ($terminalGap < $distance) {
                                $terminalGapOkay = false;
                            }
                        }
                    } elseif ($rowTerminals->count() > 1) {
                        if ($sla->terminal_name !== $rowTerminals->last()) {
                            $terminalConsistent = false;
                        }
                    }

                    if ($gap <= $maxGapMinutes && $newDuration <= $maxRowDuration && $terminalGapOkay && $terminalConsistent) {
                        $row[] = $sla;
                        $inserted = true;
                        break;
                    }
                }
            }

            if (!$inserted) {
                $sla->row = $newRowStart;
                $sla->save();
                $rows[] = [$sla];
                $newRowStart++;
            }
        }

        // Rest of your existing code for reprocessing and handling excluded services
        // $toReprocess = [];
        // foreach ($rows as &$rowSlas) {
        //     $sorted = collect($rowSlas)->sortBy('sla_time_in')->values();
        //     if ($sorted->count() >= 2) {
        //         $last = Carbon::parse($sorted->last()->sla_time_in);
        //         $secondLast = Carbon::parse($sorted->get($sorted->count() - 2)->sla_time_out);
        //         $gap = $last->diffInMinutes($secondLast);

        //         if ($gap > 60) {
        //             $removed = $sorted->last();
        //             $toReprocess[] = $removed;
        //             $rowSlas = $sorted->slice(0, -1)->all();
        //         }
        //     }
        // }

        foreach ($rows as $rowSlas) {
            $rowNum = $newRowStart++;
            foreach ($rowSlas as $s) {
                $s->row = $rowNum;
                $s->save();
            }
        }

        // foreach ($toReprocess as $s) {
        //     $s->row = 498;
        //     $s->save();
        // }
        if ((empty($department) || $department === [null]) && !empty($department_id)) {
            $slas = collect();
        } else {
            $allSlas = StaffSequence::where('airport_id', $airportId)
                ->whereNull('employee_id')
                ->when($airline_id, function ($query) use ($airline_id) {
                    $query->whereIn('airline_id', $airline_id);
                })
                ->whereDate('date', $date)
                ->where('row', null)
                ->whereNotNull('sla_id')
                ->with(['slaService.airlineSla'])
                ->orderBy('sla_time_in')
                ->get();

            $excludedSlas = $allSlas->filter(function ($sla) use ($department, $excludedServices, $department_type) {
                $airlineId = $sla->airline_id;
                $serviceId = $sla->slaService?->airlineSla?->service_id;

                if ($department && $department_type === "by_staff") {
                    // Exclude only if service exists in both department[airline_id] and excludedServices
                    return isset($department[$airlineId])
                        && in_array($serviceId, $department[$airlineId])
                        && in_array($serviceId, $excludedServices);
                }

                if ($department && $department_type === "by_sla") {
                    // Old flat department array behavior
                    return in_array($serviceId, $department) && in_array($serviceId, $excludedServices);
                }

                // No department filtering → just excluded services
                return in_array($serviceId, $excludedServices);
            });

            foreach ($excludedSlas as $seq) {
                $seq->row = 498;
                $seq->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'SLAs repacked into rows with flight-wise prioritization.',
        ]);
    }
    private function checkSlaConflict($sla, $rowSLAs, $allowedOverlap)
    {
        $conflict = false;
        $startA = Carbon::parse($sla->sla_time_in);
        $endA = Carbon::parse($sla->sla_time_out);

        foreach ($rowSLAs as $existingSla) {
            $startB = Carbon::parse($existingSla->sla_time_in);
            $endB = Carbon::parse($existingSla->sla_time_out);

            // Calculate overlap in minutes
            $overlap = 0;

            // Case 1: SLA A overlaps with SLA B at the beginning
            if ($startA->lt($endB) && $endA->gt($startB) && $startA->lt($startB)) {
                $overlap = $endA->diffInMinutes($startB);
            }
            // Case 2: SLA A overlaps with SLA B at the end
            elseif ($startA->lt($endB) && $endA->gt($startB) && $endA->gt($endB)) {
                $overlap = $endB->diffInMinutes($startA);
            }
            // Case 3: SLA A is completely within SLA B
            elseif ($startA->gte($startB) && $endA->lte($endB)) {
                $overlap = $endA->diffInMinutes($startA);
            }
            // Case 4: SLA B is completely within SLA A
            elseif ($startB->gte($startA) && $endB->lte($endA)) {
                $overlap = $endB->diffInMinutes($startB);
            }
            // Case 5: SLA A and SLA B partially overlap
            elseif ($startA->lt($endB) && $endA->gt($startB)) {
                $overlap = min($endA->diffInMinutes($startB), $endB->diffInMinutes($startA));
            }

            // Log the overlap analysis
            // Log::info("Overlap analysis", [
            //     'sla_id' => $sla->id,
            //     'existing_sla_id' => $existingSla->id,
            //     'overlap_minutes' => $overlap,
            //     'allowed_overlap' => $allowedOverlap,
            //     'sla_a_times' => [$startA->format('H:i'), $endA->format('H:i')],
            //     'sla_b_times' => [$startB->format('H:i'), $endB->format('H:i')],
            //     'is_conflict' => $overlap > $allowedOverlap
            // ]);

            if ($overlap > $allowedOverlap) {
                $conflict = true;
                break;
            }
        }

        return $conflict;
    }
    // In your checkSlaConflict method, add logging:
    // private function checkSlaConflict($sla, $rowSLAs, $allowedOverlap)
    // {
    //     $conflict = false;

    //     foreach ($rowSLAs as $existingSla) {
    //         $startA = Carbon::parse($sla->sla_time_in);
    //         $endA = Carbon::parse($sla->sla_time_out);
    //         $startB = Carbon::parse($existingSla->sla_time_in);
    //         $endB = Carbon::parse($existingSla->sla_time_out);

    //         $overlap = $endA->lt($startB) || $startA->gt($endB)
    //             ? 0
    //             : min($endA->diffInMinutes($startB, false), $endB->diffInMinutes($startA, false)) * -1;

    //         // ADD THIS LOGGING:
    //         if ($overlap > 0 && $overlap <= $allowedOverlap + 2) { // Log near-threshold overlaps
    //             Log::info("Overlap analysis", [
    //                 'sla_id' => $sla->id,
    //                 'existing_sla_id' => $existingSla->id,
    //                 'overlap_minutes' => $overlap,
    //                 'allowed_overlap' => $allowedOverlap,
    //                 'sla_a_times' => [$sla->sla_time_in, $sla->sla_time_out],
    //                 'sla_b_times' => [$existingSla->sla_time_in, $existingSla->sla_time_out],
    //                 'is_conflict' => $overlap > $allowedOverlap
    //             ]);
    //         }

    //         if ($overlap > $allowedOverlap) {
    //             $conflict = true;
    //             break;
    //         }
    //     }

    //     return $conflict;
    // }
    public function checkStaffRoster(Request $request)
    {
        $request->validate([
            'airport_id' => 'required|integer',
            'date'       => 'required|date',
        ]);
        $formattedDate = Carbon::createFromFormat('d-M-Y', $request->date)->format('Y-m-d');
        $formattedEndDate = Carbon::createFromFormat('d-M-Y', $request->endDate)->format('Y-m-d');

        $exists = RosterServiceClient::where('airport_id', $request->airport_id)
            ->whereBetween('date', [$formattedDate, $formattedEndDate])
            ->when($request->airline_id, function ($q) use ($request) {
                $q->where('airline_id', $request->airline_id);
            })
            ->whereNotNull('employee_id')
            ->exists();
        // dd($request->all(),$formattedDate);
        return response()->json([
            'exists' => $exists,
        ]);
    }

    public function addDuplicateSLA(Request $request)
    {

        $request->validate([
            'staff_sequence_id' => 'required|integer|exists:staff_sequences,id',
            'airport_id' => 'nullable|integer',
            'after_row' => 'nullable|integer',
            'isNew' => 'nullable|integer',
            'is_training' => 'nullable|integer',
        ]);

        $date = Carbon::parse($request->get('date'));
        $airport_id = $request->airport_id;
        $after_row = $request->after_row;
        $rosterSetting = RosterSetting::where('airport_id', $airport_id)->first();

        try {
            $staff_sequence = StaffSequence::where('id', $request->staff_sequence_id)
                ->first();

            $duplicate = $staff_sequence->replicate();
            // dd($staff_sequence->replicate());

            if ($request->filled('isNew')) {
                if ($after_row != 498) {
                    $newData = $duplicate->toArray();
                    $data = $this->addNewRow($date, $airport_id, $after_row);
                    $newData['row'] = $data['row'];
                    $newData['employee_id'] = null;
                    $newData['is_duplicate'] = true;
                    StaffSequence::where('id', $data->id)->where('row', $data->row)->update($newData);
                    $duplicate->row = $data['row'];
                } else {
                    $duplicate->employee_id = null;
                    $duplicate->row = 498;
                    $duplicate->save();
                }
            }

            if ($request->filled('is_training')) {
                $duplicate->is_training = $request->filled('is_training') ? true : false;
                $duplicate->save();
            }


            if ($request->filled('isNew')) {
                $this->GraceperiodeSlaBar($airport_id, $date, $rosterSetting);
            }



            $message = $request->filled('is_training') ? 'Training SLA added' : 'New SLA added';

            return response()->json(['status' => true, 'message' => $message, 'data' => $duplicate]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => 'error', 'data' => $th]);
        }
    }

    public function removeSLA(Request $request)
    {
        $request->validate([
            'staff_sequence_id' => 'required|integer|exists:staff_sequences,id',
        ]);

        try {
            $staff_sequences_id = $request->get('staff_sequence_id');
            $date = Carbon::parse($request->get('date'));
            $airport_id = $request->airport_id;

            $staffSequence = StaffSequence::find($staff_sequences_id);
            $after_row = $staffSequence->row;
            $staffSequencesCount = StaffSequence::where('airport_id', $airport_id)->whereDate('date', $date)->where('row', $after_row)->count();

            $staffSequence->delete();

            if ($staffSequencesCount == 1) {
                $this->rearrangeRow($after_row, $airport_id, $date);
            }


            return response()->json(['status' => true, 'message' => 'SLA removed']);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => 'error', 'data' => $th]);
        }
    }

    public function nextAvailableRow($airportId, $date, $department, $airline_id)
    {
        $rowCount = StaffSequence::where('airport_id', $airportId)
            ->whereNull('employee_id')
            ->when($airline_id, function ($query) use ($airline_id) {
                $query->whereIn('airline_id', $airline_id);
            })
            ->whereDate('date', $date)
            ->whereNotNull('row')
            ->where('row', '!=', 498)
            ->count();

        $rowCount += 1; // Add 1 to the count
        return $rowCount;
    }
    public function staffSequenceAutoAssign($airportId, $date, $department, $flightGroup, $airline_id, $rosterSetting, $department_id)
    {
        if ($flightGroup) {
            $this->repackSlasFromRow400($airportId, $date, $department, $airline_id, $rosterSetting, $department_id);
        } else {
            $this->sequencebytimeroster($airportId, $date, $department, $airline_id);
        }

        $this->optimizeFlightGroupingWithGaps($airportId, $date, $department, $rosterSetting);
        $this->checkOverlappingSequences($airportId, $date, $department, $airline_id, $rosterSetting);

        $newRows = $this->getNewlyCreatedRows();

        $this->updateShortRowsTo498($airportId, $date, $rosterSetting);

        $this->makingBreakTime($airportId, $date, $department, null, $rosterSetting);
        $this->reassignSpecificRowsToNewSequences1($airportId, $date, $department, $rosterSetting);
        // if ($flightGroup) {
        $this->fitLeftData($airportId, $date, $department, $rosterSetting);
        $this->assignLofoInRowGapsWithinShift($airportId, $date, $department, $rosterSetting);
        // }

        $this->rearrangeRowsBySlaTimeIn($airportId, $date, $department);

        return response()->json([
            'message' => 'Staff sequences assigned to rows without overlaps ()',
        ]);
    }

    // public function reassignSpecificRowsToNewSequences($airportId, $date)
    // {
    //     $fromRows = [300, 495, 494, 493, 491, 497, 496, 498, 490];
    //     $maxDailyDuration = 480; // 8 hours in minutes

    //     // Step 1: Get all SLAs from specified rows, ordered by time
    //     $slas = StaffSequence::where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereIn('row', $fromRows)
    //         ->orderBy('sla_time_in')
    //         ->get();

    //     // Step 2: Start from a new row number
    //     $newRow = StaffSequence::max('row') + 1;

    //     $currentRowDuration = 0;

    //     foreach ($slas as $sla) {
    //         $slaStart = Carbon::parse($sla->sla_time_in);
    //         $slaEnd   = Carbon::parse($sla->sla_time_out);
    //         $duration = $slaEnd->diffInMinutes($slaStart);

    //         // If adding this SLA exceeds 8 hours, move to next row
    //         if ($currentRowDuration + $duration > $maxDailyDuration) {
    //             $newRow++;
    //             $currentRowDuration = 0;
    //         }

    //         // Assign SLA to current row
    //         $sla->row = $newRow;
    //         $sla->save();

    //         // Update current row's duration
    //         $currentRowDuration += $duration;
    //     }
    // }

    public function reassignSpecificRowsToNewSequences($airportId, $date, $department)
    {
        $fromRows = [498];
        $excludedServices = json_decode($this->rosterSetting->exclude_services, true) ?? [];

        // if ($department && is_array($department)) {

        //     if (in_array(75, $department)) {
        //         $fromRows = [492];
        //     }
        //     if (in_array(37, $department)) {
        //         $fromRows = array_unique(array_merge($fromRows, [499]));
        //     }
        //     if (in_array(75, $department) && in_array(37, $department)) {
        //         $fromRows = [492, 499];
        //     }
        // }
        $unassignedSequences = StaffSequence::with(['slaService.airlineSla.services']) // Assuming 'terminal' relation gives terminal_name
            ->whereNull('employee_id')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereIn('row', $fromRows)
            ->whereNotNull('sla_id')
            ->orderBy('sla_time_in')
            ->get();

        $ignoredRows = [498];

        $lastRow = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', $ignoredRows)
            ->max('row');
        $newRow = $lastRow + 1;
        $startingRow = $newRow;
        $currentRow = $startingRow;
        $allowedOverlap = $this->rosterSetting->allowed_overlapping_minutes ?? 0;      // in minutes
        $maxAllowedGap = $this->rosterSetting->allowed_gap ?? 0;     // in minutes
        $minTotalRowDuration = $this->rosterSetting->minimum_duty_hours ?? 0;
        $maxTotalRowDuration = $this->rosterSetting->maximum_duty_hours ?? 0; // in minutes (9 hours)
        $minTerminalSwitchGap = 15; // in minutes

        $rowAssignments = []; // temporarily store SLAs per row before finalizing
        $rowTerminals = [];   // store terminal history for each row



        foreach ($unassignedSequences as $sequence) {
            $sequenceStart = Carbon::parse($sequence->sla_time_in);
            $sequenceEnd = Carbon::parse($sequence->sla_time_out);
            $currentTerminal = optional($sequence)->terminal_name ?? null;

            $assigned = false;
            // Check if this is a 75 department LoFo
            // $isLoFo75 = optional($sequence->slaService->airlineSla)->service_id == 75;
            $isLoFo75 =  in_array(optional($sequence->slaService->airlineSla)->service_id, $excludedServices);

            $assigned = false;

            if ($isLoFo75) {
                continue; // Skip the normal SLA logic for LoFo
            }
            // Try to fit into existing row
            for ($row = $startingRow; $row <= $currentRow; $row++) {
                $slasInRow = $rowAssignments[$row] ?? [];

                if (empty($slasInRow)) {
                    // Empty row — assign first SLA
                    $rowAssignments[$row][] = $sequence;
                    $rowTerminals[$row] = [
                        'terminal_history' => [$currentTerminal],
                        'switch_count' => 0,
                        'last_terminal' => $currentTerminal,
                    ];
                    $assigned = true;
                    break;
                } else {
                    $firstStart = Carbon::parse($slasInRow[0]->sla_time_in);
                    $lastEnd = Carbon::parse(end($slasInRow)->sla_time_out);
                    $lastTerminal = $rowTerminals[$row]['last_terminal'];
                    $terminalSwitchCount = $rowTerminals[$row]['switch_count'];

                    $gap = $lastEnd->diffInMinutes($sequenceStart, false); // negative = overlap
                    $newTotalDuration = $sequenceEnd->diffInMinutes($firstStart);

                    // Terminal switching logic
                    $isSwitchingTerminal = $lastTerminal !== $currentTerminal;

                    // Terminal switch not allowed more than once
                    if ($isSwitchingTerminal && $terminalSwitchCount >= 1) {
                        continue;
                    }

                    // Terminal switch requires 15-min gap
                    if ($isSwitchingTerminal && $gap < $minTerminalSwitchGap) {
                        continue;
                    }

                    // Overlap/gap/time checks
                    if (
                        $gap < -$allowedOverlap ||
                        $gap > $maxAllowedGap ||
                        $newTotalDuration > $maxTotalRowDuration
                    ) {
                        continue;
                    }

                    // Valid assignment
                    $rowAssignments[$row][] = $sequence;
                    $rowTerminals[$row]['last_terminal'] = $currentTerminal;

                    if ($isSwitchingTerminal) {
                        $rowTerminals[$row]['switch_count']++;
                        $rowTerminals[$row]['terminal_history'][] = $currentTerminal;
                    }

                    $assigned = true;
                    break;
                }
            }

            // If not assigned to any existing row, create a new one
            if (!$assigned) {
                $currentRow++;
                $rowAssignments[$currentRow][] = $sequence;
                $rowTerminals[$currentRow] = [
                    'terminal_history' => [$currentTerminal],
                    'switch_count' => 0,
                    'last_terminal' => $currentTerminal,
                ];
            }
        }

        // Finalize rows (only those with duration ≥ 3 hours and ≤ 9 hours)
        $finalAssignedCount = 0;
        foreach ($rowAssignments as $row => $sequences) {
            $firstStart = Carbon::parse($sequences[0]->sla_time_in);
            $lastEnd   = Carbon::parse(end($sequences)->sla_time_out);
            $totalDuration = $lastEnd->diffInMinutes($firstStart);

            if ($totalDuration >= $minTotalRowDuration && $totalDuration <= $maxTotalRowDuration) {
                foreach ($sequences as $sequence) {
                    $sequence->row = $row;
                    $sequence->shift_id = $sequences[0]->shift_id;
                    $sequence->save();
                    $finalAssignedCount++;
                }
            }
        }
        // $this->ldclData($airportId, $date, $department);
        return response()->json([
            'message' => "SLAs assigned with full rules",
            'assigned_count' => $finalAssignedCount,
            'rows_used' => count(array_filter($rowAssignments, function ($slas) use ($minTotalRowDuration, $maxTotalRowDuration) {
                $first = Carbon::parse($slas[0]->sla_time_in);
                $last  = Carbon::parse(end($slas)->sla_time_out);
                $duration = $last->diffInMinutes($first);
                return $duration >= $minTotalRowDuration && $duration <= $maxTotalRowDuration;
            })),
        ]);
    }
    public function reassignSpecificRowsToNewSequences1($airportId, $date, $department, $rosterSetting)
    {
        $fromRows = [498];
        $excludedServices = $rosterSetting?->exclude_services ? json_decode($rosterSetting?->exclude_services, true) : [];

        $unassignedSequences = StaffSequence::with(['slaService.airlineSla.services'])
            ->whereNull('employee_id')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereIn('row', $fromRows)
            ->whereNotNull('sla_id')
            ->orderBy('sla_time_in')
            ->get();

        $ignoredRows = [498];

        $lastRow = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', $ignoredRows)
            ->max('row');
        $newRow = $lastRow + 1;
        $startingRow = $newRow;
        $currentRow = $startingRow;
        $allowedOverlap = $rosterSetting->allowed_overlapping_minutes ?? 0;
        $maxAllowedGap = $rosterSetting->allowed_gap ?? 0;
        $minTotalRowDuration = $rosterSetting->minimum_duty_hours ?? 0;
        $maxTotalRowDuration = $rosterSetting->maximum_duty_hours ?? 0;
        $minTerminalSwitchGap = 15;

        $rowAssignments = [];
        $rowTerminals = [];
        $flightGroups = [];

        // Group SLAs by flight number first
        foreach ($unassignedSequences as $sequence) {
            $flightNumber = $sequence->flight_no;
            if (!empty($flightNumber)) {
                $flightGroups[$flightNumber][] = $sequence;
            } else {
                // SLAs without flight numbers go into a separate group
                $flightGroups['NO_FLIGHT'][] = $sequence;
            }
        }

        // Sort flight groups by earliest SLA time
        foreach ($flightGroups as $flightNumber => $sequences) {
            usort($flightGroups[$flightNumber], function ($a, $b) {
                return Carbon::parse($a->sla_time_in) <=> Carbon::parse($b->sla_time_in);
            });
        }

        // Process flight groups in order of earliest starting time
        $allFlights = array_keys($flightGroups);
        usort($allFlights, function ($a, $b) use ($flightGroups) {
            $aFirst = Carbon::parse($flightGroups[$a][0]->sla_time_in);
            $bFirst = Carbon::parse($flightGroups[$b][0]->sla_time_in);
            return $aFirst <=> $bFirst;
        });

        foreach ($allFlights as $flightNumber) {
            $sequences = $flightGroups[$flightNumber];

            foreach ($sequences as $sequence) {
                $sequenceStart = Carbon::parse($sequence->sla_time_in);
                $sequenceEnd = Carbon::parse($sequence->sla_time_out);
                $currentTerminal = optional($sequence)->terminal_name ?? null;
                $isLoFo75 = in_array(optional($sequence->slaService->airlineSla)->service_id, $excludedServices);

                if ($isLoFo75) {
                    continue;
                }

                $assigned = false;

                // FIRST PRIORITY: Try to assign to existing row with same flight
                for ($row = $startingRow; $row <= $currentRow; $row++) {
                    if (!isset($rowAssignments[$row]) || empty($rowAssignments[$row])) {
                        continue;
                    }

                    $slasInRow = $rowAssignments[$row];
                    $hasSameFlight = collect($slasInRow)->contains(function ($sla) use ($flightNumber) {
                        return $sla->flight_no === $flightNumber;
                    });

                    if ($hasSameFlight) {
                        $lastSla = end($slasInRow);
                        $lastEnd = Carbon::parse($lastSla->sla_time_out);
                        $lastTerminal = $rowTerminals[$row]['last_terminal'];
                        $terminalSwitchCount = $rowTerminals[$row]['switch_count'];

                        $gap = $lastEnd->diffInMinutes($sequenceStart, false);
                        $firstStart = Carbon::parse($slasInRow[0]->sla_time_in);
                        $newTotalDuration = $sequenceEnd->diffInMinutes($firstStart);

                        $isSwitchingTerminal = $lastTerminal !== $currentTerminal;

                        // Apply rules for same-flight assignment
                        if ($isSwitchingTerminal && $terminalSwitchCount >= 1) {
                            continue;
                        }

                        if ($isSwitchingTerminal && $gap < $minTerminalSwitchGap) {
                            continue;
                        }

                        if ($gap < -$allowedOverlap || $gap > $maxAllowedGap || $newTotalDuration > $maxTotalRowDuration) {
                            continue;
                        }

                        // Valid assignment to same flight row
                        $rowAssignments[$row][] = $sequence;
                        $rowTerminals[$row]['last_terminal'] = $currentTerminal;

                        if ($isSwitchingTerminal) {
                            $rowTerminals[$row]['switch_count']++;
                            $rowTerminals[$row]['terminal_history'][] = $currentTerminal;
                        }

                        $assigned = true;
                        // Log::info("✅ Same flight assignment", [
                        //     'flight' => $flightNumber,
                        //     'sla_id' => $sequence->id,
                        //     'row' => $row,
                        //     'gap' => $gap
                        // ]);
                        break;
                    }
                }

                // SECOND PRIORITY: Try to assign to any compatible row (time-wise)
                if (!$assigned) {
                    for ($row = $startingRow; $row <= $currentRow; $row++) {
                        $slasInRow = $rowAssignments[$row] ?? [];

                        if (empty($slasInRow)) {
                            // Empty row
                            $rowAssignments[$row][] = $sequence;
                            $rowTerminals[$row] = [
                                'terminal_history' => [$currentTerminal],
                                'switch_count' => 0,
                                'last_terminal' => $currentTerminal,
                            ];
                            $assigned = true;
                            // Log::info("✅ New row assignment", [
                            //     'flight' => $flightNumber,
                            //     'sla_id' => $sequence->id,
                            //     'row' => $row
                            // ]);
                            break;
                        } else {
                            $firstStart = Carbon::parse($slasInRow[0]->sla_time_in);
                            $lastEnd = Carbon::parse(end($slasInRow)->sla_time_out);
                            $lastTerminal = $rowTerminals[$row]['last_terminal'];
                            $terminalSwitchCount = $rowTerminals[$row]['switch_count'];

                            $gap = $lastEnd->diffInMinutes($sequenceStart, false);
                            $newTotalDuration = $sequenceEnd->diffInMinutes($firstStart);

                            $isSwitchingTerminal = $lastTerminal !== $currentTerminal;

                            if ($isSwitchingTerminal && $terminalSwitchCount >= 1) {
                                continue;
                            }

                            if ($isSwitchingTerminal && $gap < $minTerminalSwitchGap) {
                                continue;
                            }

                            if ($gap < -$allowedOverlap || $gap > $maxAllowedGap || $newTotalDuration > $maxTotalRowDuration) {
                                continue;
                            }

                            // Valid assignment to compatible row
                            $rowAssignments[$row][] = $sequence;
                            $rowTerminals[$row]['last_terminal'] = $currentTerminal;

                            if ($isSwitchingTerminal) {
                                $rowTerminals[$row]['switch_count']++;
                                $rowTerminals[$row]['terminal_history'][] = $currentTerminal;
                            }

                            $assigned = true;
                            // Log::info("✅ Compatible row assignment", [
                            //     'flight' => $flightNumber,
                            //     'sla_id' => $sequence->id,
                            //     'row' => $row,
                            //     'gap' => $gap
                            // ]);
                            break;
                        }
                    }
                }

                // THIRD PRIORITY: Create new row if no compatible row found
                if (!$assigned) {
                    $currentRow++;
                    $rowAssignments[$currentRow][] = $sequence;
                    $rowTerminals[$currentRow] = [
                        'terminal_history' => [$currentTerminal],
                        'switch_count' => 0,
                        'last_terminal' => $currentTerminal,
                    ];
                    // Log::info("✅ Created new row", [
                    //     'flight' => $flightNumber,
                    //     'sla_id' => $sequence->id,
                    //     'row' => $currentRow
                    // ]);
                }
            }
        }

        // Finalize rows (only those with duration ≥ 3 hours and ≤ 9 hours)
        $finalAssignedCount = 0;
        foreach ($rowAssignments as $row => $sequences) {
            $firstStart = Carbon::parse($sequences[0]->sla_time_in);
            $lastEnd   = Carbon::parse(end($sequences)->sla_time_out);
            $totalDuration = $lastEnd->diffInMinutes($firstStart);

            if ($totalDuration >= $minTotalRowDuration && $totalDuration <= $maxTotalRowDuration) {
                foreach ($sequences as $sequence) {
                    $sequence->row = $row;
                    // $sequence->shift_id = $sequences[0]->shift_id;
                    $sequence->save();
                    $finalAssignedCount++;
                }
                // Log::info("💾 Finalized row", [
                //     'row' => $row,
                //     'duration' => $totalDuration,
                //     'flight_count' => collect($sequences)->pluck('flight_no')->unique()->count(),
                //     'sla_count' => count($sequences)
                // ]);
            } else {
                // Log::info("⏩ Skipped row (duration out of bounds)", [
                //     'row' => $row,
                //     'duration' => $totalDuration,
                //     'min_required' => $minTotalRowDuration,
                //     'max_allowed' => $maxTotalRowDuration
                // ]);
            }
        }

        return response()->json([
            'message' => "SLAs assigned with flight-wise priority",
            'assigned_count' => $finalAssignedCount,
            'total_flight_groups' => count($flightGroups),
            'rows_created' => $currentRow - $startingRow + 1,
            'rows_used' => count(array_filter($rowAssignments, function ($slas) use ($minTotalRowDuration, $maxTotalRowDuration) {
                $first = Carbon::parse($slas[0]->sla_time_in);
                $last  = Carbon::parse(end($slas)->sla_time_out);
                $duration = $last->diffInMinutes($first);
                return $duration >= $minTotalRowDuration && $duration <= $maxTotalRowDuration;
            })),
        ]);
    }
    // public function ldclData($airportId, $date, $department)
    // {

    //     $fromRows = [498];
    //     // Override rows based on department
    //     // if ($department && is_array($department)) {

    //     //     if (in_array(75, $department)) {
    //     //         $fromRows = [492];
    //     //     }
    //     //     if (in_array(37, $department)) {
    //     //         $fromRows = array_unique(array_merge($fromRows, [499]));
    //     //     }
    //     //     if (in_array(75, $department) && in_array(37, $department)) {
    //     //         $fromRows = [492, 499];
    //     //     }
    //     // }


    //     $unassignedLoFos = collect();

    //     if (is_array($department) && in_array(56, $department)) {
    //         $unassignedLoFos = StaffSequence::with(['slaService.airlineSla.services'])
    //             ->whereNull('employee_id')
    //             ->where('airport_id', $airportId)
    //             ->when($department, function ($query) use ($department) {
    //                 $query->whereHas('slaService.airlineSla', function ($q) use ($department) {
    //                     $q->whereIn('service_id', $department);
    //                 });
    //             })
    //             ->whereDate('date', $date)
    //             ->where('row', 498)
    //             ->whereNotNull('sla_id')
    //             ->orderBy('sla_time_in')
    //             ->get();
    //     }

    //     $ignoredRows = [498];

    //     $lastRow = StaffSequence::where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotIn('row', $ignoredRows)
    //         ->max('row');
    //     $newRow = $lastRow + 1;
    //     $startingRow = $newRow;
    //     $currentRow = $startingRow;
    //     $allowedOverlap = 5;       // in minutes
    //     $maxAllowedGap = 120;      // in minutes
    //     $minTotalRowDuration = 180; // in minutes (3 hours)
    //     $maxTotalRowDuration = 540; // in minutes (9 hours)
    //     $minTerminalSwitchGap = 15; // in minutes

    //     $rowAssignments = []; // temporarily store SLAs per row before finalizing
    //     $rowTerminals = [];   // store terminal history for each row

    //     if ($unassignedLoFos->isNotEmpty()) {
    //         $lofoRow = $currentRow + 3;

    //         foreach ($unassignedLoFos as $lofo) {
    //             $lofoStart = Carbon::parse($lofo->sla_time_in);
    //             $lofoEnd   = Carbon::parse($lofo->sla_time_out);
    //             $lofoTerminal = $lofo->terminal_name;

    //             $assigned = false;

    //             for ($row = $startingRow; $row <= $currentRow; $row++) {
    //                 $lofosInRow = $rowAssignments[$row] ?? [];

    //                 if (empty($lofosInRow)) {
    //                     $rowAssignments[$row][] = $lofo;
    //                     $rowTerminals[$row] = [
    //                         'terminal_history' => [$lofoTerminal],
    //                         'switch_count' => 0,
    //                         'last_terminal' => $lofoTerminal,
    //                     ];
    //                     $assigned = true;
    //                     break;
    //                 } else {
    //                     $firstStart = Carbon::parse($lofosInRow[0]->sla_time_in);
    //                     $lastEnd    = Carbon::parse(end($lofosInRow)->sla_time_out);
    //                     $lastTerminal = $rowTerminals[$row]['last_terminal'];
    //                     $gap = $lastEnd->diffInMinutes($lofoStart, false);
    //                     $totalDuty = $lofoEnd->diffInMinutes($firstStart);

    //                     if ($lastTerminal !== $lofoTerminal || $gap > 120 || $totalDuty > 540) {
    //                         continue;
    //                     }

    //                     $rowAssignments[$row][] = $lofo;
    //                     $rowTerminals[$row]['last_terminal'] = $lofoTerminal;
    //                     $assigned = true;
    //                     break;
    //                 }
    //             }

    //             if (!$assigned) {
    //                 $currentRow++;
    //                 $rowAssignments[$currentRow][] = $lofo;
    //                 $rowTerminals[$currentRow] = [
    //                     'terminal_history' => [$lofoTerminal],
    //                     'switch_count' => 0,
    //                     'last_terminal' => $lofoTerminal,
    //                 ];
    //             }
    //         }
    //     }
    //     // Finalize rows (only those with duration ≥ 3 hours and ≤ 9 hours)
    //     $finalAssignedCount = 0;
    //     foreach ($rowAssignments as $row => $sequences) {
    //         $firstStart = Carbon::parse($sequences[0]->sla_time_in);
    //         $lastEnd   = Carbon::parse(end($sequences)->sla_time_out);
    //         $totalDuration = $lastEnd->diffInMinutes($firstStart);

    //         if ($totalDuration >= $minTotalRowDuration && $totalDuration <= $maxTotalRowDuration) {
    //             foreach ($sequences as $sequence) {
    //                 $sequence->row = $row;
    //                 $sequence->save();
    //                 $finalAssignedCount++;
    //             }
    //         }
    //     }
    // }
    public function allowedOverlappSla($airportId, $date, $department, $rosterSetting)
    {

        $fromRows = [498];
        // Override rows based on department
        // if ($department && is_array($department)) {

        //     if (in_array(75, $department)) {
        //         $fromRows = [492];
        //     }
        //     if (in_array(37, $department)) {
        //         $fromRows = array_unique(array_merge($fromRows, [499]));
        //     }
        //     if (in_array(75, $department) && in_array(37, $department)) {
        //         $fromRows = [492, 499];
        //     }
        // }
        // dd($department);
        $unassignedLoFos = collect();

        $unassignedLoFos = StaffSequence::with(['slaService.airlineSla.services'])
            ->whereNull('employee_id')
            ->where('airport_id', $airportId)
            ->when($department, function ($query) use ($department) {
                $query->whereHas('slaService.airlineSla', function ($q) use ($department) {
                    $q->whereIn('service_id', $department);
                });
            })
            ->whereDate('date', $date)
            ->where('row', 498)
            ->whereNotNull('sla_id')
            ->orderBy('sla_time_in')
            ->get();
        $ignoredRows = [498];

        $lastRow = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', $ignoredRows)
            ->max('row');
        $newRow = $lastRow + 1;
        $startingRow = $newRow;
        $currentRow = $startingRow;

        $maxAllowedGap = $rosterSetting->allowed_gap ?? 0;
        $maxTotalRowDuration = $rosterSetting->maximum_duty_hours ?? 0; // 10 hours
        $minTotalRowDuration = $rosterSetting->minimum_duty_hours ?? 0;

        $allowedOverlap = 5;       // in minutes
        // $maxAllowedGap = 120;      // in minutes
        // $minTotalRowDuration = 180; // in minutes (3 hours)
        // $maxTotalRowDuration = 540; // in minutes (9 hours)
        $minTerminalSwitchGap = 15; // in minutes

        $rowAssignments = []; // temporarily store SLAs per row before finalizing
        $rowTerminals = [];   // store terminal history for each row

        if ($unassignedLoFos->isNotEmpty()) {
            $lofoRow = $currentRow + 3;

            foreach ($unassignedLoFos as $lofo) {
                $lofoStart = Carbon::parse($lofo->sla_time_in);
                $lofoEnd   = Carbon::parse($lofo->sla_time_out);
                $lofoTerminal = $lofo->terminal_name;

                $assigned = false;

                for ($row = $startingRow; $row <= $currentRow; $row++) {
                    $lofosInRow = $rowAssignments[$row] ?? [];

                    if (empty($lofosInRow)) {
                        $rowAssignments[$row][] = $lofo;
                        $rowTerminals[$row] = [
                            'terminal_history' => [$lofoTerminal],
                            'switch_count' => 0,
                            'last_terminal' => $lofoTerminal,
                        ];
                        $assigned = true;
                        break;
                    } else {
                        $firstStart = Carbon::parse($lofosInRow[0]->sla_time_in);
                        $lastEnd    = Carbon::parse(end($lofosInRow)->sla_time_out);
                        $lastTerminal = $rowTerminals[$row]['last_terminal'];
                        $gap = $lastEnd->diffInMinutes($lofoStart, false);
                        $totalDuty = $lofoEnd->diffInMinutes($firstStart);

                        if ($lastTerminal !== $lofoTerminal || $gap > $maxAllowedGap || $totalDuty > $maxTotalRowDuration) {
                            continue;
                        }

                        $rowAssignments[$row][] = $lofo;
                        $rowTerminals[$row]['last_terminal'] = $lofoTerminal;
                        $assigned = true;
                        break;
                    }
                }

                if (!$assigned) {
                    $currentRow++;
                    $rowAssignments[$currentRow][] = $lofo;
                    $rowTerminals[$currentRow] = [
                        'terminal_history' => [$lofoTerminal],
                        'switch_count' => 0,
                        'last_terminal' => $lofoTerminal,
                    ];
                }
            }
        }
        // Finalize rows (only those with duration ≥ 3 hours and ≤ 9 hours)
        $finalAssignedCount = 0;
        foreach ($rowAssignments as $row => $sequences) {
            $firstStart = Carbon::parse($sequences[0]->sla_time_in);
            $lastEnd   = Carbon::parse(end($sequences)->sla_time_out);
            $totalDuration = $lastEnd->diffInMinutes($firstStart);

            if ($totalDuration >= $minTotalRowDuration && $totalDuration <= $maxTotalRowDuration) {
                foreach ($sequences as $sequence) {
                    $sequence->row = $row;
                    $sequence->save();
                    $finalAssignedCount++;
                }
            }
        }
    }
    public function fitLeftData($airportId, $date, $department, $rosterSetting)
    {
        $maxOverlap = $rosterSetting?->allowed_overlapping_minutes ?? 0; // minutes
        $maxRowDuration = $rosterSetting?->maximum_duty_hours ?? 0; // minutes
        $maxGapToFit = $rosterSetting?->allowed_gap ? $rosterSetting?->allowed_gap / 2 : 0;; // minutes
        $rows = [498];
        $excludedServices = $rosterSetting?->exclude_services ? json_decode($rosterSetting->exclude_services, true) : [];

        // Log::info("🔧 Starting fitLeftData", [
        //     'airport_id' => $airportId,
        //     'date' => $date,
        //     'maxOverlap' => $maxOverlap,
        //     'maxRowDuration' => $maxRowDuration,
        //     'maxGapToFit' => $maxGapToFit,
        //     'excludedServices' => $excludedServices
        // ]);

        $leftData = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotNull('row')
            ->whereIn('row', $rows)
            ->orderBy('sla_time_in')
            ->get();

        // Log::info("📊 Left data (from row 498)", [
        //     'count' => $leftData->count(),
        //     'sla_ids' => $leftData->pluck('id')->toArray()
        // ]);

        $leftData = $leftData->filter(function ($leftData) use ($excludedServices) {
            $isExcluded = in_array($leftData->slaService?->airlineSla?->service_id, $excludedServices);
            if ($isExcluded) {
                // Log::info("❌ Excluded from left data", [
                //     'sla_id' => $leftData->id,
                //     'service_id' => $leftData->slaService?->airlineSla?->service_id
                // ]);
            }
            return !$isExcluded;
        });

        // Log::info("✅ Left data after exclusion filter", [
        //     'count' => $leftData->count(),
        //     'sla_ids' => $leftData->pluck('id')->toArray()
        // ]);

        $existingData = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotNull('row')
            ->whereNotIn('row', $rows)
            ->orderBy('sla_time_in')
            ->get()
            ->groupBy('row');

        // Log::info("📋 Existing data (non-498 rows)", [
        //     'row_count' => $existingData->count(),
        //     'rows' => array_keys($existingData->toArray()),
        //     'total_slas' => $existingData->flatten(1)->count()
        // ]);

        // Precalculate total row durations
        $rowDurations = [];
        foreach ($existingData as $row => $slas) {
            $sorted = $slas->sortBy('sla_time_in')->values();

            if ($sorted->count() === 0) {
                $rowDurations[$row] = 0;
                continue;
            }

            $firstStart = Carbon::parse($sorted->first()->sla_time_in);
            $lastEnd    = Carbon::parse($sorted->last()->sla_time_out);

            $rowDurations[$row] = $firstStart->diffInMinutes($lastEnd);

            // Log::info("⏱️ Row duration calculation", [
            //     'row' => $row,
            //     'duration_minutes' => $rowDurations[$row],
            //     'first_sla_time' => $firstStart->format('H:i'),
            //     'last_sla_time' => $lastEnd->format('H:i'),
            //     'sla_count' => $sorted->count()
            // ]);

            // Detect terminal switches in this row
            for ($i = 0; $i < $sorted->count() - 1; $i++) {
                $currentTerminal = $sorted[$i]->terminal_name;
                $nextTerminal = $sorted[$i + 1]->terminal_name;

                if ($currentTerminal !== null && $nextTerminal !== null && $currentTerminal !== $nextTerminal) {
                    // Log::info("🔄 Terminal switch detected", [
                    //     'row' => $row,
                    //     'sla_id_1' => $sorted[$i]->id,
                    //     'terminal_1' => $currentTerminal,
                    //     'sla_id_2' => $sorted[$i + 1]->id,
                    //     'terminal_2' => $nextTerminal
                    // ]);
                }
            }
        }

        // Log::info("📈 Row durations", $rowDurations);

        $reassignedCount = 0;
        $skippedCount = 0;

        foreach ($leftData as $left) {
            $serviceId = optional($left->slaService->airlineSla)->service_id;

            // Log::info("🔍 Processing left SLA", [
            //     'sla_id' => $left->id,
            //     'flight' => $left->flight_no,
            //     'service_id' => $serviceId,
            //     'time_in' => $left->sla_time_in,
            //     'time_out' => $left->sla_time_out,
            //     'terminal' => $left->terminal_name,
            //     'current_row' => $left->row
            // ]);

            if (!$left->sla_time_in || !$left->sla_time_out) {
                // Log::info("⏭️ Skipping SLA - missing time data", ['sla_id' => $left->id]);
                $skippedCount++;
                continue;
            }

            $leftStart = Carbon::parse($left->sla_time_in);
            $leftEnd   = Carbon::parse($left->sla_time_out);
            $leftDuration = $leftStart->diffInMinutes($leftEnd);

            // Log::info("📏 SLA details", [
            //     'sla_id' => $left->id,
            //     'duration_minutes' => $leftDuration,
            //     'start_time' => $leftStart->format('H:i'),
            //     'end_time' => $leftEnd->format('H:i')
            // ]);

            $assigned = false;

            foreach ($existingData as $row => $rowSLAs) {
                $rowSLAs = $rowSLAs->sortBy('sla_time_in')->values();
                $totalDuration = ($rowDurations[$row] ?? 0) + $leftDuration;

                // Log::info("📊 Checking row", [
                //     'sla_id' => $left->id,
                //     'row' => $row,
                //     'current_row_duration' => $rowDurations[$row] ?? 0,
                //     'proposed_total_duration' => $totalDuration,
                //     'max_allowed_duration' => $maxRowDuration
                // ]);

                if ($totalDuration > $maxRowDuration) {
                    // Log::info("⏹️ Skipping row - duration exceeded", [
                    //     'sla_id' => $left->id,
                    //     'row' => $row,
                    //     'total_duration' => $totalDuration,
                    //     'max_duration' => $maxRowDuration
                    // ]);
                    continue;
                }

                $canFit = false;
                $fitReason = '';

                // Check before first SLA (initial placement)
                $firstSLA = $rowSLAs->first();
                if ($firstSLA) {
                    $firstStart = Carbon::parse($firstSLA->sla_time_in);
                    $gapBefore = $firstStart->diffInMinutes($leftEnd);

                    // Log::info("🔍 Checking before first SLA", [
                    //     'sla_id' => $left->id,
                    //     'row' => $row,
                    //     'gap_before_minutes' => $gapBefore,
                    //     'first_sla_time' => $firstStart->format('H:i'),
                    //     'left_sla_end' => $leftEnd->format('H:i')
                    // ]);

                    if (
                        $leftEnd <= $firstStart &&
                        $gapBefore >= 15 && $gapBefore <= $maxGapToFit &&
                        !$rowSLAs->contains(function ($s) use ($left) {
                            return $s->sla_time_in == $left->sla_time_in;
                        })
                    ) {
                        $canFit = true;
                        $fitReason = 'before_first_sla';
                        // Log::info("✅ Can fit before first SLA", [
                        //     'sla_id' => $left->id,
                        //     'row' => $row,
                        //     'gap_before' => $gapBefore
                        // ]);
                    }
                }

                // Check after last SLA (end placement)
                $lastSLA = $rowSLAs->last();
                if (!$canFit && $lastSLA) {
                    $lastEnd = Carbon::parse($lastSLA->sla_time_out);
                    $gapAfter = $leftStart->diffInMinutes($lastEnd);

                    // Log::info("🔍 Checking after last SLA", [
                    //     'sla_id' => $left->id,
                    //     'row' => $row,
                    //     'gap_after_minutes' => $gapAfter,
                    //     'last_sla_time' => $lastEnd->format('H:i'),
                    //     'left_sla_start' => $leftStart->format('H:i'),
                    //     'terminal_match' => $left->terminal_name === $lastSLA->terminal_name
                    // ]);

                    if (
                        $leftStart >= $lastEnd &&
                        $gapAfter >= 0 && $gapAfter <= $maxGapToFit &&
                        $left->terminal_name === $lastSLA->terminal_name &&
                        !$rowSLAs->contains(function ($s) use ($left) {
                            return $s->sla_time_in == $left->sla_time_in;
                        })
                    ) {
                        $canFit = true;
                        $fitReason = 'after_last_sla';
                        // Log::info("✅ Can fit after last SLA", [
                        //     'sla_id' => $left->id,
                        //     'row' => $row,
                        //     'gap_after' => $gapAfter
                        // ]);
                    }
                }

                // Check between existing SLAs
                if (!$canFit && $rowSLAs->count() >= 2) {
                    for ($i = 0; $i < $rowSLAs->count() - 1; $i++) {
                        $currentEnd = Carbon::parse($rowSLAs[$i]->sla_time_out);
                        $nextStart = Carbon::parse($rowSLAs[$i + 1]->sla_time_in);

                        $gap = $nextStart->diffInMinutes($currentEnd);

                        // Log::info("🔍 Checking between SLAs", [
                        //     'sla_id' => $left->id,
                        //     'row' => $row,
                        //     'gap_between_minutes' => $gap,
                        //     'current_sla_end' => $currentEnd->format('H:i'),
                        //     'next_sla_start' => $nextStart->format('H:i'),
                        //     'left_duration' => $leftDuration
                        // ]);

                        if ($leftStart >= $currentEnd && $leftEnd <= $nextStart && $gap >= $leftDuration) {
                            $overlapWithPrev = max(0, min($leftEnd, $currentEnd)->diffInMinutes(max($leftStart, Carbon::parse($rowSLAs[$i]->sla_time_in))));
                            $overlapWithNext = max(0, min($leftEnd, Carbon::parse($rowSLAs[$i + 1]->sla_time_out))->diffInMinutes(max($leftStart, $nextStart)));
                            $prevTerminal = $rowSLAs[$i]->terminal_name;
                            $nextTerminal = $rowSLAs[$i + 1]->terminal_name;

                            // Log::info("📐 Overlap analysis", [
                            //     'sla_id' => $left->id,
                            //     'row' => $row,
                            //     'overlap_with_prev' => $overlapWithPrev,
                            //     'overlap_with_next' => $overlapWithNext,
                            //     'max_allowed_overlap' => $maxOverlap,
                            //     'prev_terminal' => $prevTerminal,
                            //     'next_terminal' => $nextTerminal,
                            //     'left_terminal' => $left->terminal_name
                            // ]);

                            if (
                                $left->terminal_name === $prevTerminal ||
                                $left->terminal_name === $nextTerminal
                            ) {
                                if ($overlapWithPrev <= $maxOverlap && $overlapWithNext <= $maxOverlap) {
                                    $canFit = true;
                                    $fitReason = 'between_slas';
                                    // Log::info("✅ Can fit between SLAs", [
                                    //     'sla_id' => $left->id,
                                    //     'row' => $row,
                                    //     'position' => $i
                                    // ]);
                                    break;
                                }
                            }
                        }
                    }
                }

                if ($canFit) {
                    // Match the shift from the existing SLAs in that row
                    $referenceShift = $rowSLAs->first();
                    if ($referenceShift && $referenceShift->shift_id) {
                        $left->shift_id = $referenceShift->shift_id;
                        // Log::info("🔄 Matching shift", [
                        //     'sla_id' => $left->id,
                        //     'new_shift_id' => $referenceShift->shift_id
                        // ]);
                    }

                    $left->row = $row;
                    $success = $left->save();

                    if ($success) {
                        // Log::info("✅ Successfully reassigned", [
                        //     'sla_id' => $left->id,
                        //     'old_row' => 498,
                        //     'new_row' => $row,
                        //     'fit_reason' => $fitReason
                        // ]);

                        $existingData[$row]->push($left);
                        $rowDurations[$row] += $leftDuration;
                        $reassignedCount++;
                        $assigned = true;
                        break;
                    } else {
                        // Log::error("❌ Failed to save reassignment", ['sla_id' => $left->id]);
                    }
                }
            }

            if (!$assigned) {
                // Log::info("⏭️ Could not find suitable row", ['sla_id' => $left->id]);
                $skippedCount++;
            }
        }

        // Log::info("🎯 fitLeftData completed", [
        //     'total_processed' => $leftData->count(),
        //     'reassigned' => $reassignedCount,
        //     'skipped' => $skippedCount
        // ]);

        return response()->json([
            'message' => 'Smart reassignment complete with 8h and overlap/gap rules',
            'reassigned_count' => $reassignedCount,
            'skipped_count' => $skippedCount
        ]);
    }

    /**
     * Find an available row that doesn't cause time conflicts
     */
    // protected function findAvailableRow($sequence, $availableRows, $assignedData)
    // {
    //     foreach ($availableRows as $row) {
    //         $hasConflict = false;

    //         // Check against already assigned data
    //         foreach ($assignedData as $assigned) {
    //             if ($assigned->row == $row) {
    //                 // Check if time overlaps by more than 5 minutes
    //                 $start1 = strtotime($sequence->start_time);
    //                 $end1 = strtotime($sequence->end_time);
    //                 $start2 = strtotime($assigned->start_time);
    //                 $end2 = strtotime($assigned->end_time);

    //                 // Calculate overlap in minutes
    //                 $overlap = min($end1, $end2) - max($start1, $start2);
    //                 $overlapMinutes = $overlap / 60;

    //                 if ($overlapMinutes > 5) {
    //                     $hasConflict = true;
    //                     break;
    //                 }
    //             }
    //         }

    //         if (!$hasConflict) {
    //             return $row;
    //         }
    //     }

    //     return null; // No available row found without conflict
    // }

    public function rowForEachSla($airportId, $date, $department)
    {
        // Get all records in row 498 with their service relationships
        $records = StaffSequence::with('slaService.airlineSla')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->where('row', 498)
            // ->where('is_info', false)
            ->get();

        // Define service to row mappings
        $serviceMappings = [
            77 => 495,
            76 => 494,
            78 => 493,
            75 => 492,
            81 => 491,
            34 => 497,  // Keeping your previous mappings
            35 => 496,  // Keeping your previous mappings
            82 => 490,
            37 => 499,
            36 => 489,
            38 => 488,
            58 => 487,
            53 => 486,
            71 => 485,
            39 => 484,
            33 => 483,
            77 => 482,
        ];

        // Adjust mapping dynamically based on department
        if ($department && is_array($department)) {
            if (in_array(75, $department)) {
                $serviceMappings[75] = 492;
            }
            if (in_array(37, $department)) {
                $serviceMappings[37] = 499;
            }
        }
        // Group IDs by their target rows
        $updates = [];
        foreach ($serviceMappings as $serviceId => $targetRow) {
            $updates[$targetRow] = [];
        }

        foreach ($records as $record) {
            // Safely get the service ID
            $serviceId = null;
            if ($record->slaService && $record->slaService->airlineSla) {
                $serviceId = $record->slaService->airlineSla->service_id;
            }

            // If we got a service ID and it's in our mappings
            if ($serviceId && isset($serviceMappings[$serviceId])) {
                $targetRow = $serviceMappings[$serviceId];
                $updates[$targetRow][] = $record->id;
            }
        }

        // Process updates in batches
        foreach ($updates as $targetRow => $ids) {
            if (!empty($ids)) {
                StaffSequence::whereIn('id', $ids)
                    ->update(['row' => $targetRow]);
            }
        }
    }
    public function rowForlofo($airportId, $date)
    {
        // Get all records in row 498 with their service relationships
        $records = StaffSequence::with('slaService.airlineSla')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->where('row', 499)
            // ->where('is_info', false)
            ->get();

        // Define service to row mappings
        $serviceMappings = [
            56 => 498,
            75 => 492,
        ];

        // Group IDs by their target rows
        $updates = [];
        foreach ($serviceMappings as $serviceId => $targetRow) {
            $updates[$targetRow] = [];
        }

        // Collect IDs for each target row
        foreach ($records as $record) {
            $serviceId = optional($record->slaService->airlineSla)->service_id;

            if (isset($serviceMappings[$serviceId])) {
                $targetRow = $serviceMappings[$serviceId];
                $updates[$targetRow][] = $record->id;
            }
        }

        // Process updates in batches
        foreach ($updates as $targetRow => $ids) {
            if (!empty($ids)) {
                StaffSequence::whereIn('id', $ids)
                    ->update(['row' => $targetRow]);
            }
        }
    }
    public function checkAndRemoveExcessSlaGaps($airportId, $date)
    {
        $allowedOverlapMinutes = 5;
        $maxGapMinutes = 30;
        $maxAllowedGapMinutes = 120;

        try {
            $shiftedSlas = StaffSequence::whereNull('employee_id')
                ->whereNotNull('sla_id')
                ->where('airport_id', $airportId)
                ->whereDate('date', $date)
                ->whereNotIn('row', [300, 490, 491, 492, 493, 494, 495, 496, 497, 498, 499])
                ->get()
                ->groupBy('shift_id')
                ->map(function ($shiftGroup) {
                    return $shiftGroup->groupBy('row');
                });

            $allExistingRows = StaffSequence::where('airport_id', $airportId)
                ->whereDate('date', $date)
                ->pluck('row')
                ->unique()
                ->toArray();

            foreach ($shiftedSlas as $shiftId => $rows) {
                foreach ($rows as $row => $slas) {
                    $slas = $slas->sortBy('sla_time_in')->values();

                    // Skip if not enough SLAs to compare
                    if ($slas->count() < 2) {
                        // \Log::debug("Skipping row {$row} in shift {$shiftId} - not enough SLAs to compare");
                        continue;
                    }

                    try {
                        $lastSla = $slas->last();
                        $secondLastSla = $slas->get($slas->count() - 2);

                        if (!$lastSla || !$secondLastSla) {
                            // \Log::warning("Couldn't get required SLAs in row {$row}, shift {$shiftId}");
                            continue;
                        }

                        $gap = Carbon::parse($lastSla->sla_time_in)->diffInMinutes(
                            Carbon::parse($secondLastSla->sla_time_out)
                        );

                        if ($gap > $maxGapMinutes) {
                            // \Log::info("Found large gap of {$gap} minutes in row {$row}, shift {$shiftId}");
                            $newRow = $this->findAvailableRowForSequencetwo(
                                $lastSla,
                                $row,
                                $rows,
                                $allowedOverlapMinutes,
                                $rows,
                                $allExistingRows
                            );

                            if ($newRow != $row) {
                                // \Log::info("Reassigning SLA ID {$lastSla->id} from row {$row} to row {$newRow}");

                                $lastSla->row = $newRow;
                                $lastSla->completed_row = false;
                                $lastSla->save();

                                if (!in_array($newRow, $allExistingRows)) {
                                    $allExistingRows[] = $newRow;
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        // \Log::error("Error processing row {$row} in shift {$shiftId}: " . $e->getMessage());
                        continue;
                    }
                }
            }

            return response()->json([
                'status' => 'complete',
                'message' => 'Services have been assigned to rows.',
                'new_rows_created' => $this->newlyCreatedRows ?? []
            ]);
        } catch (\Exception $e) {
            // \Log::error("Error in checkAndRemoveExcessSlaGaps: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Error processing SLA gaps: ' . $e->getMessage()
            ], 500);
        }
    }
    public function checkOverlappingSequences($airportId, $date, $department, $airline_id, $rosterSetting)
    {
        $allowedOverlapMinutes = $rosterSetting->allowed_overlapping_minutes ?? 0;

        // Get ALL existing row numbers across all shifts first
        $allExistingRows = StaffSequence::where('airport_id', $airportId)
            ->when($airline_id, function ($query) use ($airline_id) {
                $query->whereIn('airline_id', $airline_id);
            })
            ->whereDate('date', $date)
            ->whereNotIn('row', [498])
            ->pluck('row')
            ->unique()
            ->sort()
            ->values()
            ->toArray();

        // Preload all sequences grouped by shift
        $allSequences = StaffSequence::with('slaService.airlineSla', 'flight.airline')
            ->whereNull('employee_id')
            ->whereNotNull('sla_id')
            ->where('airport_id', $airportId)
            ->when($airline_id, function ($query) use ($airline_id) {
                $query->whereIn('airline_id', $airline_id);
            })
            ->whereDate('date', $date)
            ->whereNotIn('row', [498])
            ->orderBy('row')
            ->orderBy('sla_time_in')
            ->get();

        // Group sequences by shift first, then by row within each shift
        $sequencesByRow = $allSequences->groupBy('row')->map(function ($items) {
            return collect($items);
        });

        $overlapStats = [
            'total_overlaps' => 0,
            'allowed_overlaps' => 0,
            'resolved_overlaps' => 0,
            'rows_affected' => [],
            'service_pairs' => [],
            'moved_sequences' => [],
            'new_rows_created' => []
        ];

        // Process each shift separately
        foreach ($sequencesByRow as $rowNumber => $sequencesInRow) {
            // Get existing rows
            $existingRows = array_keys($sequencesByRow->toArray());
            sort($existingRows);

            $sortedSequences = $sequencesInRow->sortBy('sla_time_in')->values();

            for ($i = 0; $i < $sortedSequences->count(); $i++) {
                $current = $sortedSequences[$i];
                $currentStart = Carbon::parse($current->sla_time_in);
                $currentEnd = Carbon::parse($current->sla_time_out);

                for ($j = $i + 1; $j < $sortedSequences->count(); $j++) {
                    $next = $sortedSequences[$j];
                    $nextStart = Carbon::parse($next->sla_time_in);
                    $nextEnd = Carbon::parse($next->sla_time_out);

                    $overlapMinutes = $this->calculateOverlapDuration(
                        $currentStart,
                        $currentEnd,
                        $nextStart,
                        $nextEnd
                    );

                    if ($overlapMinutes > 0) {
                        $overlapStats['total_overlaps']++;

                        if ($overlapMinutes <= $allowedOverlapMinutes) {
                            $overlapStats['allowed_overlaps']++;
                            continue;
                        }

                        // Determine which sequence to move
                        $sequenceToMove = $this->determineSequenceToMove($current, $next);
                        $originalRow = $sequenceToMove->row;

                        // Attempt to find an available row
                        $newRow = $this->findAvailableRowForSequence(
                            $sequenceToMove,
                            $rowNumber,
                            $sequencesByRow,
                            $allowedOverlapMinutes,
                            $existingRows,
                            $allExistingRows // Pass all existing rows globally
                        );

                        if ($newRow !== null) {
                            $sequenceToMove->row = $newRow;
                            $action = "Moved to row {$newRow}";

                            // Update tracking arrays
                            if (!in_array($newRow, $existingRows)) {
                                $existingRows[] = $newRow;
                                sort($existingRows);
                            }
                            if (!in_array($newRow, $allExistingRows)) {
                                $allExistingRows[] = $newRow;
                                sort($allExistingRows);
                                $overlapStats['new_rows_created'][] = $newRow;
                            }
                        } else {
                            $sequenceToMove->row = 300;
                            $action = "Moved to row 300 (no available rows)";
                        }
                        $sequenceToMove->save();

                        // Update stats
                        $overlapStats['resolved_overlaps']++;
                        $overlapStats['moved_sequences'][] = [
                            'sequence_id' => $sequenceToMove->id,
                            'overlap_minutes' => $overlapMinutes,
                            'original_row' => $originalRow,
                            'new_row' => $sequenceToMove->row,
                            'action' => $action
                        ];

                        // Update service pairs
                        $servicePair = optional($current->slaService->airlineSla)->service_id . '-' .
                            optional($next->slaService->airlineSla)->service_id;
                        $overlapStats['service_pairs'][$servicePair] =
                            ($overlapStats['service_pairs'][$servicePair] ?? 0) + 1;

                        // Track affected rows
                        $overlapStats['rows_affected'][$rowNumber] =
                            ($overlapStats['rows_affected'][$rowNumber] ?? 0) + 1;

                        // Update local data structures
                        $sequencesByRow[$originalRow] = $sequencesByRow[$originalRow]->reject(function ($seq) use ($sequenceToMove) {
                            return $seq->id === $sequenceToMove->id;
                        });

                        if (!isset($sequencesByRow[$sequenceToMove->row])) {
                            $sequencesByRow[$sequenceToMove->row] = collect();
                        }
                        $sequencesByRow[$sequenceToMove->row]->push($sequenceToMove);

                        // Re-sort current row after removal
                        $sortedSequences = $sortedSequences->reject(function ($seq) use ($sequenceToMove) {
                            return $seq->id === $sequenceToMove->id;
                        })->sortBy('sla_time_in')->values();
                        $i--; // Re-check current position
                        break;
                    } else {
                        break; // No overlap
                    }
                }
            }
        }

        return response()->json([
            'status' => $overlapStats['resolved_overlaps'] ? 'overlaps_resolved' : 'no_overlaps',
            'message' => $overlapStats['resolved_overlaps']
                ? "Resolved {$overlapStats['resolved_overlaps']} overlaps exceeding {$allowedOverlapMinutes} minutes."
                : ($overlapStats['allowed_overlaps']
                    ? "Found {$overlapStats['allowed_overlaps']} overlaps within allowed threshold."
                    : 'No overlapping sequences found.'),
            'statistics' => $overlapStats
        ]);
    }
    public function optimizeFlightGroupingWithGaps($airportId, $date, $department, $rosterSetting)
    {
        $allowedOverlapMinutes = $rosterSetting->allowed_overlapping_minutes ?? 0;
        $maxAllowedGapMinutes = $rosterSetting->allowed_gap ?? 120;
        $department_type = $rosterSetting->department_type ?? null;

        // Get all sequences for the date
        $allSequences = StaffSequence::with('slaService.airlineSla', 'flight.airline')
            ->whereNull('employee_id')
            ->when($department, function ($query) use ($department, $department_type) {
                $query->whereHas('slaService.airlineSla', function ($q) use ($department, $department_type) {
                    if ($department_type === "by_staff") {
                        foreach ($department as $airlineId => $services) {
                            $q->orWhere(function ($sub) use ($airlineId, $services) {
                                $sub->where('airline_id', $airlineId)
                                    ->whereIn('service_id', $services);
                            });
                        }
                    } elseif ($department_type === "by_sla") {
                        $q->whereIn('service_id', $department);
                    }
                });
            })
            ->whereNotNull('sla_id')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', [498])
            ->orderBy('row')
            ->orderBy('sla_time_in')
            ->get();

        // Get all existing row numbers
        $allExistingRows = $allSequences->pluck('row')->unique()->sort()->values()->toArray();

        // Group by row only
        $sequencesByRow = $allSequences->groupBy('row')->map(function ($rowSequences) {
            return $rowSequences->sortBy('sla_time_in')->values();
        });

        $optimizationStats = [
            'rows_processed' => 0,
            'flights_reorganized' => 0,
            'sequences_moved' => 0,
            'new_rows_created' => 0,
            'details' => []
        ];

        // Process each row
        foreach ($sequencesByRow as $rowNumber => $sequencesInRow) {
            $optimizationStats['rows_processed']++;

            // Group sequences by flight
            $flightGroups = $sequencesInRow->groupBy('flight_id')->map(function ($flightSequences) {
                return [
                    'start' => Carbon::parse($flightSequences->first()->sla_time_in),
                    'end' => Carbon::parse($flightSequences->last()->sla_time_out),
                    'sequences' => $flightSequences->sortBy('sla_time_in')->values()
                ];
            })->sortBy('start')->values();

            // Skip if only one flight in row
            if ($flightGroups->count() <= 1) {
                continue;
            }

            // Check gaps between consecutive flights in this row
            for ($i = 0; $i < $flightGroups->count() - 1; $i++) {
                $currentFlight = $flightGroups[$i];
                $nextFlight = $flightGroups[$i + 1];

                $gap = $nextFlight['start']->diffInMinutes($currentFlight['end']);

                if ($gap > $maxAllowedGapMinutes) {
                    // Try to find better placement for the next flight
                    $targetRow = $this->findBestRowForFlightGroup(
                        $nextFlight,
                        $rowNumber,
                        $sequencesByRow,
                        $allowedOverlapMinutes,
                        $maxAllowedGapMinutes,
                        $allExistingRows
                    );

                    if ($targetRow != $rowNumber) {
                        // Move all sequences of this flight group
                        foreach ($nextFlight['sequences'] as $sequence) {
                            $sequence->row = $targetRow;
                            $sequence->save();
                            $optimizationStats['sequences_moved']++;
                        }

                        $optimizationStats['flights_reorganized']++;
                        $optimizationStats['details'][] = [
                            'flight_id' => $nextFlight['sequences']->first()->flight_id,
                            'from_row' => $rowNumber,
                            'to_row' => $targetRow,
                            'gap_found' => $gap,
                            'sequences_moved' => $nextFlight['sequences']->count(),
                            'reason' => "Gap of {$gap} minutes between flights in row {$rowNumber}"
                        ];

                        if (!in_array($targetRow, $allExistingRows)) {
                            $allExistingRows[] = $targetRow;
                            sort($allExistingRows);
                            $optimizationStats['new_rows_created']++;
                        }

                        // Update our local data structures
                        $sequencesByRow[$rowNumber] = $sequencesByRow[$rowNumber]->reject(function ($seq) use ($nextFlight) {
                            return $nextFlight['sequences']->contains('id', $seq->id);
                        });

                        if (!isset($sequencesByRow[$targetRow])) {
                            $sequencesByRow[$targetRow] = collect();
                        }
                        $sequencesByRow[$targetRow] = $sequencesByRow[$targetRow]->concat($nextFlight['sequences'])
                            ->sortBy('sla_time_in')
                            ->values();
                    }
                }
            }
        }

        return response()->json([
            'status' => 'optimization_complete',
            'message' => "Reorganized flights with gaps > {$maxAllowedGapMinutes} minutes. Moved {$optimizationStats['sequences_moved']} sequences.",
            'statistics' => $optimizationStats
        ]);
    }
    private function findBestRowForFlightGroup($flightGroup, $currentRow, $rowsInShift, $allowedOverlapMinutes, $maxAllowedGapMinutes, &$allExistingRows)
    {
        $bestRow = $currentRow; // Default to current row if no better found
        $bestGapScore = PHP_INT_MAX;
        $groupStart = $flightGroup['start'];
        $groupEnd = $flightGroup['end'];

        foreach ($rowsInShift as $rowNumber => $sequencesInRow) {
            if ($rowNumber == $currentRow || $rowNumber == 300 || $rowNumber == 499) {
                continue;
            }

            $canPlace = true;
            $totalGap = 0;

            // Check all sequences in target row
            foreach ($sequencesInRow as $sequence) {
                $seqStart = Carbon::parse($sequence->sla_time_in);
                $seqEnd = Carbon::parse($sequence->sla_time_out);

                // Check for overlaps
                $overlap = $this->calculateOverlapDuration($groupStart, $groupEnd, $seqStart, $seqEnd);
                if ($overlap > $allowedOverlapMinutes) {
                    $canPlace = false;
                    break;
                }

                // Calculate gaps
                if ($seqEnd <= $groupStart) {
                    $gap = $groupStart->diffInMinutes($seqEnd);
                    if ($gap > $maxAllowedGapMinutes) {
                        $canPlace = false;
                        break;
                    }
                    $totalGap += $gap;
                } elseif ($seqStart >= $groupEnd) {
                    $gap = $seqStart->diffInMinutes($groupEnd);
                    if ($gap > $maxAllowedGapMinutes) {
                        $canPlace = false;
                        break;
                    }
                    $totalGap += $gap;
                }
            }

            if ($canPlace && $totalGap < $bestGapScore) {
                $bestRow = $rowNumber;
                $bestGapScore = $totalGap;
            }
        }

        // If no better row found in existing rows, create new one
        if ($bestRow == $currentRow) {
            $newRow = $this->findNextAvailableRowNumber($allExistingRows);
            $allExistingRows[] = $newRow;
            sort($allExistingRows);
            return $newRow;
        }

        return $bestRow;
    }

    private function findAvailableRowForSequenceTwo($sequence, $currentRow, $rowsInShift, $allowedOverlapMinutes, $existingRowsInShift, &$allExistingRows)
    {
        $sequenceStart = Carbon::parse($sequence->sla_time_in);
        $sequenceEnd = Carbon::parse($sequence->sla_time_out);
        $maxAllowedGapMinutes = 120; // 2 hours

        // \Log::debug("🔍 Checking available row for sequence ID {$sequence->id}, time: {$sequenceStart} - {$sequenceEnd}");

        foreach ($rowsInShift as $rowNumber => $sequencesInRow) {
            if ($rowNumber == $currentRow || $rowNumber == 300 || $rowNumber == 499) {
                // \Log::debug("⏩ Skipping invalid/current row {$rowNumber}");
                continue;
            }

            // \Log::debug("➡️ Evaluating row {$rowNumber} with " . count($sequencesInRow) . " sequences");

            $sortedSequences = $sequencesInRow->sortBy('sla_time_in')->values();

            // Check for overlaps
            $hasOverlap = false;
            foreach ($sortedSequences as $seq) {
                $overlap = $this->calculateOverlapDuration(
                    $sequenceStart,
                    $sequenceEnd,
                    Carbon::parse($seq->sla_time_in),
                    Carbon::parse($seq->sla_time_out)
                );

                if ($overlap > $allowedOverlapMinutes) {
                    // \Log::debug("❌ Overlap of {$overlap} mins with sequence ID {$seq->id} in row {$rowNumber}");
                    $hasOverlap = true;
                    break;
                }
            }

            if ($hasOverlap) {
                continue;
            }

            // Gap check
            $hasGapIssue = false;

            $previous = $sortedSequences->filter(function ($seq) use ($sequenceStart) {
                return Carbon::parse($seq->sla_time_out) <= $sequenceStart;
            })->last();

            $next = $sortedSequences->filter(function ($seq) use ($sequenceEnd) {
                return Carbon::parse($seq->sla_time_in) >= $sequenceEnd;
            })->first();

            if ($previous) {
                $prevEnd = Carbon::parse($previous->sla_time_out);
                $gap = $sequenceStart->diffInMinutes($prevEnd);

                // ✅ Terminal gap check (previous)
                $differentTerminal = $sequence->terminal != $previous->terminal;
                if ($differentTerminal && $gap < 20) {
                    $hasGapIssue = true;
                    continue; // Skip this row
                }

                if ($gap > $maxAllowedGapMinutes) {
                    $hasGapIssue = true;
                    continue;
                }
            }

            if (!$hasGapIssue && $next) {
                $nextStart = Carbon::parse($next->sla_time_in);
                $gap = $nextStart->diffInMinutes($sequenceEnd);

                // ✅ Terminal gap check (next)
                $differentTerminal = $sequence->terminal != $next->terminal;
                if ($differentTerminal && $gap < 20) {
                    $hasGapIssue = true;
                    continue;
                }

                if ($gap > $maxAllowedGapMinutes) {
                    $hasGapIssue = true;
                    continue;
                }
            }
            if (!$hasGapIssue) {
                // \Log::debug("✅ Found suitable row {$rowNumber} for sequence ID {$sequence->id}");
                return $rowNumber;
            }
        }

        // Create new row
        $newRow = $this->findNextAvailableRowNumber($allExistingRows);
        $allExistingRows[] = $newRow;
        $this->newlyCreatedRows[] = $newRow;

        sort($allExistingRows);
        // \Log::debug("🆕 No suitable row found, creating new row {$newRow} for sequence ID {$sequence->id}");

        return $newRow;
    }
    private function findAvailableRowForSequence($sequence, $currentRow, $rowsInShift, $allowedOverlapMinutes, $existingRowsInShift, &$allExistingRows)
    {
        $sequenceStart = Carbon::parse($sequence->sla_time_in);
        $sequenceEnd = Carbon::parse($sequence->sla_time_out);
        $maxAllowedGapMinutes = 120; // 2 hours

        // \Log::debug("🔍 Checking available row for sequence ID {$sequence->id}, time: {$sequenceStart} - {$sequenceEnd}");

        foreach ($rowsInShift as $rowNumber => $sequencesInRow) {
            if ($rowNumber == $currentRow || $rowNumber == 300 || $rowNumber == 499) {
                // \Log::debug("⏩ Skipping invalid/current row {$rowNumber}");
                continue;
            }

            // \Log::debug("➡️ Evaluating row {$rowNumber} with " . count($sequencesInRow) . " sequences");

            $sortedSequences = $sequencesInRow->sortBy('sla_time_in')->values();

            // $hasDifferentTerminal = false;
            // foreach ($sortedSequences as $seq) {
            //     if ($sequence->terminal_name !== $seq->terminal_name) {
            //         $hasDifferentTerminal = true;
            //         break;
            //     }
            // }
            // if ($hasDifferentTerminal) {
            //     // \Log::debug("🚫 Row has sequences from different terminal, skipping row");
            //     continue;
            // }

            // Check for overlaps
            $hasOverlap = false;
            foreach ($sortedSequences as $seq) {
                $overlap = $this->calculateOverlapDuration(
                    $sequenceStart,
                    $sequenceEnd,
                    Carbon::parse($seq->sla_time_in),
                    Carbon::parse($seq->sla_time_out)
                );

                if ($overlap > $allowedOverlapMinutes) {
                    // \Log::debug("❌ Overlap of {$overlap} mins with sequence ID {$seq->id} in row {$rowNumber}");
                    $hasOverlap = true;
                    break;
                }
            }

            if ($hasOverlap) {
                continue;
            }

            // Gap check
            $hasGapIssue = false;

            $previous = $sortedSequences->filter(function ($seq) use ($sequenceStart) {
                return Carbon::parse($seq->sla_time_out) <= $sequenceStart;
            })->last();

            $next = $sortedSequences->filter(function ($seq) use ($sequenceEnd) {
                return Carbon::parse($seq->sla_time_in) >= $sequenceEnd;
            })->first();

            if ($previous) {
                $prevEnd = Carbon::parse($previous->sla_time_out);
                $gap = $sequenceStart->diffInMinutes($prevEnd);
                // \Log::debug("⏳ Gap with previous sequence ID {$previous->id}: {$gap} mins");
                if ($gap > $maxAllowedGapMinutes) {
                    // \Log::debug("❌ Gap too large with previous sequence in row {$rowNumber}");
                    $hasGapIssue = true;
                }
            }

            if (!$hasGapIssue && $next) {
                $nextStart = Carbon::parse($next->sla_time_in);
                $gap = $nextStart->diffInMinutes($sequenceEnd);
                // \Log::debug("⏳ Gap with next sequence ID {$next->id}: {$gap} mins");
                if ($gap > $maxAllowedGapMinutes) {
                    // \Log::debug("❌ Gap too large with next sequence in row {$rowNumber}");
                    $hasGapIssue = true;
                }
            }

            if (!$hasGapIssue) {
                // \Log::debug("✅ Found suitable row {$rowNumber} for sequence ID {$sequence->id}");
                return $rowNumber;
            }
        }

        // Create new row
        // $newRow = $this->findNextAvailableRowNumber($allExistingRows);
        $newRow = 498;
        $allExistingRows[] = $newRow;
        $this->newlyCreatedRows[] = $newRow;

        sort($allExistingRows);
        // \Log::debug("🆕 No suitable row found, creating new row {$newRow} for sequence ID {$sequence->id}");

        return $newRow;
    }
    public function getNewlyCreatedRows()
    {
        $newRows = array_unique($this->newlyCreatedRows);
        sort($newRows);
        $this->newlyCreatedRows = []; // Clear after retrieval
        return $newRows;
    }
    private function findNextAvailableRowNumber($allExistingRows)
    {
        if (empty($allExistingRows)) {
            return 1000; // Starting row number
        }

        // Find gaps in existing row numbers
        for ($i = 0; $i < count($allExistingRows) - 1; $i++) {
            if ($allExistingRows[$i + 1] - $allExistingRows[$i] > 1) {
                return $allExistingRows[$i] + 1;
            }
        }

        // If no gaps, return next number after highest
        return max($allExistingRows) + 1;
    }

    private function determineSequenceToMove($seq1, $seq2)
    {
        // Priority 1: SLA service type (you can customize these rules)
        $priorityServices = [34, 35]; // Higher priority services stay
        $seq1Service = optional($seq1->slaService->airlineSla)->service_id;
        $seq2Service = optional($seq2->slaService->airlineSla)->service_id;

        if (in_array($seq1Service, $priorityServices) && !in_array($seq2Service, $priorityServices)) {
            return $seq2;
        }
        if (in_array($seq2Service, $priorityServices) && !in_array($seq1Service, $priorityServices)) {
            return $seq1;
        }

        // Priority 2: Longer duration stays (shorter gets moved)
        $duration1 = Carbon::parse($seq1->sla_time_out)->diffInMinutes(Carbon::parse($seq1->sla_time_in));
        $duration2 = Carbon::parse($seq2->sla_time_out)->diffInMinutes(Carbon::parse($seq2->sla_time_in));

        return ($duration1 > $duration2) ? $seq2 : $seq1;
    }
    public function reorganizeNewRows($airportId, $date, $newRows)
    {
        $allowedGapMinutes = 120;

        // Get all sequences from the new rows
        $newRowSequences = StaffSequence::with('slaService.airlineSla', 'flight')
            ->whereNull('employee_id')
            ->whereNotNull('sla_id')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereIn('row', $newRows)
            ->orderBy('sla_time_in')
            ->get();

        // Group new sequences by shift
        $newSequencesGrouped = $newRowSequences->groupBy('shift_id');

        // Get all existing sequences excluding 499 and 300
        $existingSequences = StaffSequence::whereNull('employee_id')
            ->whereNotNull('sla_id')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', array_merge($newRows, [300, 499]))
            ->orderBy('row')
            ->orderBy('sla_time_in')
            ->get()
            ->groupBy('shift_id')
            ->map(function ($rows) {
                return $rows->groupBy('row');
            });

        foreach ($newSequencesGrouped as $shiftId => $sequences) {
            foreach ($sequences as $seq) {
                $bestRow = null;
                $minGap = null;

                if (!isset($existingSequences[$shiftId])) continue;

                foreach ($existingSequences[$shiftId] as $row => $rowSequences) {
                    $rowSequences = $rowSequences->sortBy('sla_time_in')->values();

                    for ($i = 0; $i <= $rowSequences->count(); $i++) {
                        $prevEnd = $i === 0 ? null : strtotime($rowSequences[$i - 1]->sla_time_out);
                        $nextStart = $i === $rowSequences->count() ? null : strtotime($rowSequences[$i]->sla_time_in);
                        $start = strtotime($seq->sla_time_in);
                        $end = strtotime($seq->sla_time_out);

                        $gapBefore = $prevEnd ? ($start - $prevEnd) : 0;
                        $gapAfter = $nextStart ? ($nextStart - $end) : 0;

                        if ((is_null($prevEnd) || $gapBefore >= 0) && (is_null($nextStart) || $gapAfter >= 0)) {
                            $totalGap = ($gapBefore < 0 ? PHP_INT_MAX : $gapBefore) + ($gapAfter < 0 ? PHP_INT_MAX : $gapAfter);

                            if ($gapBefore <= $allowedGapMinutes * 60 && $gapAfter <= $allowedGapMinutes * 60) {
                                if (is_null($minGap) || $totalGap < $minGap) {
                                    $minGap = $totalGap;
                                    $bestRow = $row;
                                }
                            }
                        }
                    }
                }

                if ($bestRow !== null) {
                    $seq->row = $bestRow;
                    $seq->save();
                }
            }
        }

        return response()->json([
            'status' => 'done',
            'message' => 'Sequences reassigned where possible based on minimum allowed gaps.',
        ]);
    }
    public function rearrangeRowsBySlaTimeIn($airportId, $date, $department)
    {
        // Step 1: Fetch all relevant sequences with current row info
        $sequences = StaffSequence::with('slaService.airlineSla')
            ->whereNull('employee_id')
            ->whereNotIn('row', [498])
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->get();

        // Step 2: Group by existing row
        $groupedByRow = $sequences->groupBy('row');

        // Step 3: Sort rows by earliest SLA start time within each group
        $sortedGroups = $groupedByRow->sortBy(function ($group) {
            return $group->min('sla_time_in'); // earliest SLA start in the row
        });

        $newRowNumber = 1;
        $log = [];

        // Step 4: Reassign new row numbers
        foreach ($sortedGroups as $oldRow => $group) {
            foreach ($group as $seq) {
                $seq->row = $newRowNumber;
                $seq->save();

                $log[] = [
                    'id'      => $seq->id,
                    'old_row' => $oldRow,
                    'new_row' => $newRowNumber
                ];
            }
            $newRowNumber++;
        }
        // log::info($log);
        return response()->json([
            'status' => 'rows_rearranged',
            'message' => 'Grouped SLA rows rearranged based on earliest SLA start time.',
            'changes' => $log
        ]);
    }

    private function calculateOverlapDuration($start1, $end1, $start2, $end2)
    {
        $overlapStart = max($start1, $start2);
        $overlapEnd = min($end1, $end2);
        return $overlapStart < $overlapEnd ? $overlapEnd->diffInMinutes($overlapStart) : 0;
    }

    /**
     * Check if a sequence overlaps with any sequence in the row
     */
    private function overlapsWithAny($sequence, $rowSequences): bool
    {
        foreach ($rowSequences as $existing) {
            if (
                max($sequence->sla_time_in, $existing->sla_time_in) <
                min($sequence->sla_time_out, $existing->sla_time_out)
            ) {
                return true; // overlap exists
            }
        }
        return false;
    }

    public function updateTotalHoursByRow($airportId, $date)
    {
        try {
            Log::info("🔄 Starting updateTotalHoursByRow", [
                'airport_id' => $airportId,
                'date' => $date
            ]);

            $sequences = StaffSequence::where('airport_id', $airportId)
                ->whereDate('date', $date)
                ->whereNotNull('row')
                ->whereNotIn('row', [498]) // Exclude special rows
                ->orderBy('row')
                ->orderBy('sla_time_in')
                ->get();
            // dd($sequences,$airportId,$date);
            if ($sequences->isEmpty()) {
                Log::info("ℹ️ No sequences found to update");
                return response()->json([
                    'status' => 'success',
                    'message' => 'No sequences found to update.'
                ]);
            }

            // Group by row only (no shift grouping)
            $rows = $sequences->groupBy('row');

            Log::info("📊 Processing rows", [
                'total_rows' => $rows->count(),
                'row_numbers' => $rows->keys()->sort()->values()->toArray(),
                'total_sequences' => $sequences->count()
            ]);

            $updatedRows = 0;
            $updatedSequences = 0;

            foreach ($rows as $rowNum => $rowSequences) {
                // Skip invalid row numbers (additional check)
                if (!$rowNum || in_array($rowNum, [498])) {
                    Log::debug("⏩ Skipping row", ['row' => $rowNum]);
                    continue;
                }

                // Filter out sequences without valid times
                $validSequences = $rowSequences->filter(function ($seq) {
                    return !empty($seq->sla_time_in) && !empty($seq->sla_time_out);
                });

                if ($validSequences->isEmpty()) {
                    Log::warning("⚠️ No valid time sequences in row", ['row' => $rowNum]);
                    continue;
                }

                // Get earliest start and latest end time in this row
                $startTime = $validSequences->min('sla_time_in');
                $endTime   = $validSequences->max('sla_time_out');

                if (!$startTime || !$endTime) {
                    Log::warning("⚠️ Invalid time range in row", ['row' => $rowNum]);
                    continue;
                }

                // Calculate total hours as float
                $totalMinutes = Carbon::parse($startTime)->floatDiffInMinutes(Carbon::parse($endTime));
                $totalHours = round($totalMinutes / 60, 2);

                // Update all sequences in this row with same total_hours
                foreach ($rowSequences as $seq) {
                    $seq->total_hours = $totalHours;
                    $seq->save();
                    $updatedSequences++;
                }

                $updatedRows++;
                Log::debug("✅ Updated row", [
                    'row' => $rowNum,
                    'total_hours' => $totalHours,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'sequences_count' => $rowSequences->count()
                ]);
            }

            Log::info("✅ updateTotalHoursByRow completed", [
                'rows_updated' => $updatedRows,
                'sequences_updated' => $updatedSequences
            ]);

            // // Call other calculation functions
            // $this->calculateRowGapMinutes($airportId, $date);
            // $this->calculateRowWorkingHours($airportId, $date);

            return response()->json([
                'status' => 'success',
                'message' => 'Total hours updated for all rows based on SLA time ranges.',
                'rows_updated' => $updatedRows,
                'sequences_updated' => $updatedSequences
            ]);
        } catch (\Exception $e) {
            Log::error("❌ Error in updateTotalHoursByRow", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Error updating total hours: ' . $e->getMessage()
            ], 500);
        }
    }
    // public function updateTotalHoursByRow($airportId, $date)
    // {
    //     $sequences = StaffSequence::where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         // ->whereNotNull('sla_id')
    //         ->whereHas('shift', function ($query) {
    //             $query->where('shift_name', '!=', 'Temp_shift');
    //         })
    //         ->get();

    //     $grouped = $sequences->groupBy('shift_id')->map(function ($group) {
    //         return $group->groupBy('row');
    //     });

    //     foreach ($grouped as $shiftId => $rows) {
    //         foreach ($rows as $rowNum => $rowSequences) {
    //             // Skip invalid row numbers
    //             if (!$rowNum || in_array($rowNum, [300, 499])) continue;

    //             // Get earliest start and latest end time in this row
    //             $startTime = $rowSequences->min('sla_time_in');
    //             $endTime   = $rowSequences->max('sla_time_out');

    //             // Calculate total hours as float
    //             $totalMinutes = Carbon::parse($startTime)->floatDiffInMinutes(Carbon::parse($endTime));
    //             $totalHours = round($totalMinutes / 60, 2);

    //             // Update all sequences in this row with same total_hours
    //             foreach ($rowSequences as $seq) {
    //                 $seq->total_hours = $totalHours;
    //                 $seq->save();
    //             }

    //             // \Log::info("Updated Row #$rowNum of Shift #$shiftId: {$totalHours} hrs from $startTime to $endTime");
    //         }
    //     }
    //     $this->calculateRowGapMinutes($airportId, $date);
    //     $this->calculateRowWorkingHours($airportId, $date);

    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Total hours updated for all rows based on SLA time ranges.'
    //     ]);
    // }
    public function calculateRowGapMinutes($airportId, $date)
    {
        $sequences = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotNull('row')
            ->whereNotIn('row', [498])
            ->orderBy('row')

            ->orderBy('sla_time_in')
            ->get();

        $grouped = $sequences->groupBy('row');

        foreach ($grouped as $row => $rowSequences) {
            $rowSequences = $rowSequences->sortBy('sla_time_in')->values();

            $totalGapMinutes = 0;

            for ($i = 0; $i < $rowSequences->count() - 1; $i++) {
                $currentEnd   = Carbon::parse($rowSequences[$i]->sla_time_out);
                $nextStart    = Carbon::parse($rowSequences[$i + 1]->sla_time_in);

                $gap = $currentEnd->diffInMinutes($nextStart, false);

                if ($gap > 10) {
                    $totalGapMinutes += $gap;
                }
            }

            foreach ($rowSequences as $seq) {
                $seq->total_gap_minutes = $totalGapMinutes;
                $seq->save();
            }
        }

        return response()->json([
            'status' => 'gap_calculated',
            'message' => 'Total gap per row has been calculated and stored.'
        ]);
    }
    // public function calculateRowGapMinutes($airportId, $date)
    // {
    //     $sequences = StaffSequence::where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotNull('row')
    //         ->whereHas('shift', function ($query) {
    //             $query->where('shift_name', '!=', 'Temp_shift');
    //         })
    //         ->orderBy('row')
    //         ->orderBy('sla_time_in')
    //         ->get();

    //     $grouped = $sequences->groupBy('row');

    //     foreach ($grouped as $row => $rowSequences) {
    //         $rowSequences = $rowSequences->sortBy('sla_time_in')->values();

    //         $totalGapMinutes = 0;

    //         for ($i = 0; $i < $rowSequences->count() - 1; $i++) {
    //             $currentEnd   = Carbon::parse($rowSequences[$i]->sla_time_out);
    //             $nextStart    = Carbon::parse($rowSequences[$i + 1]->sla_time_in);

    //             $gap = $currentEnd->diffInMinutes($nextStart, false);

    //             if ($gap > 10) {
    //                 $totalGapMinutes += $gap;
    //             }
    //         }

    //         // Save gap to first sequence of that row (or all of them, as needed)
    //         foreach ($rowSequences as $seq) {
    //             $seq->total_gap_minutes = $totalGapMinutes;
    //             $seq->save();
    //         }

    //         // \Log::info("Row {$row} has total gap: {$totalGapMinutes} minutes");
    //     }

    //     return response()->json([
    //         'status' => 'gap_calculated',
    //         'message' => 'Total gap per row has been calculated and stored.'
    //     ]);
    // }
    public function calculateRowWorkingHours($airportId, $date)
    {
        $sequences = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotNull('row')
            ->whereNotIn('row', [498])
            ->orderBy('row')
            ->orderBy('sla_time_in')
            ->get();

        $grouped = $sequences->groupBy('row');

        foreach ($grouped as $row => $rowSequences) {
            $intervals = [];

            foreach ($rowSequences as $seq) {
                $start = Carbon::parse($seq->sla_time_in);
                $end = Carbon::parse($seq->sla_time_out);

                $intervals[] = [$start, $end];
                // \Log::debug("Row {$row} | SLA {$seq->id} | {$start->format('H:i')} - {$end->format('H:i')}");
            }

            // Sort intervals by start time
            usort($intervals, fn($a, $b) => $a[0]->lt($b[0]) ? -1 : 1);

            // Merge overlapping or small-gap intervals (≤10 mins)
            $merged = [];
            foreach ($intervals as $interval) {
                if (empty($merged)) {
                    $merged[] = $interval;
                    continue;
                }

                $lastIndex = array_key_last($merged);
                [$lastStart, $lastEnd] = $merged[$lastIndex];
                [$currentStart, $currentEnd] = $interval;

                // If current start is before or within 10 minutes of last end
                if ($currentStart->lte($lastEnd->copy()->addMinutes(10))) {
                    // Merge
                    $newEnd = $currentEnd->gt($lastEnd) ? $currentEnd : $lastEnd;
                    $merged[$lastIndex] = [$lastStart, $newEnd];

                    // \Log::debug("Row {$row} | Merged: {$lastEnd->format('H:i')} → {$currentStart->format('H:i')} (≤10 min gap or overlap)");
                } else {
                    $merged[] = $interval;
                }
            }

            // Calculate total merged time
            $totalMinutes = 0;
            foreach ($merged as [$start, $end]) {
                $duration = $start->diffInMinutes($end);
                $totalMinutes += $duration;
                // \Log::debug("Row {$row} | Merged interval: {$start->format('H:i')} - {$end->format('H:i')} = {$duration} mins");
            }

            $decimalHours = round($totalMinutes / 60, 2);

            // Save to all original sequences in the row
            foreach ($rowSequences as $seq) {
                $seq->working_hours = $decimalHours;
                $seq->save();
            }

            // \Log::info("Row {$row} | Final merged working time with ≤10 min gaps: {$decimalHours} hrs ({$totalMinutes} mins)");
        }

        return response()->json([
            'status' => 'working_time_calculated',
            'message' => 'Overlapping and short-gap SLA time ranges merged; working hours saved.'
        ]);
    }


    // public function detectShortGapsWithTerminalSwitch($airportId, $date)
    // {
    //     $rows = StaffSequence::where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotNull('row')
    //         ->where('shift_id', '!=', 11)
    //         ->where('is_break', '!=', true)
    //         ->where('is_travel', '!=', true)
    //         ->where('row', '!=', 499)
    //         ->orderBy('shift_id')
    //         ->orderBy('row')
    //         ->orderBy('sla_time_in')
    //         ->get()
    //         ->groupBy(['shift_id', 'row']);

    //     $violations = [];
    //     $allExistingRows = [];

    //     foreach ($rows as $shiftId => $shiftRows) {
    //         // prepare full shift structure
    //         $rowsInShift = [];
    //         foreach ($shiftRows as $row => $rowSlas) {
    //             $rowsInShift[$row] = $rowSlas;
    //             $allExistingRows[] = $row;
    //         }

    //         foreach ($shiftRows as $row => $slas) {
    //             $slas = $slas->sortBy('sla_time_in')->values();

    //             for ($i = 0; $i < $slas->count() - 1; $i++) {
    //                 $current = $slas[$i];
    //                 $next = $slas[$i + 1];

    //                 $currentEnd = Carbon::parse($current->sla_time_out);
    //                 $nextStart = Carbon::parse($next->sla_time_in);
    //                 $gap = $currentEnd->diffInMinutes($nextStart);

    //                 if (
    //                     $current->terminal_name !== $next->terminal_name &&
    //                     $gap > 0 && $gap < 15
    //                 ) {
    //                     // 🟥 Record violation
    //                     $violations[] = [
    //                         'row'          => $row,
    //                         'shift_id'     => $shiftId,
    //                         'current_sla'  => $current->id,
    //                         'next_sla'     => $next->id,
    //                         'gap_minutes'  => $gap,
    //                         'from_terminal' => $current->terminal_name,
    //                         'to_terminal'  => $next->terminal_name,
    //                     ];

    //                     \Log::warning("❗️Row {$row} in Shift {$shiftId} has <15 min gap between terminals: SLA {$current->id} → {$next->id}, Gap: {$gap} mins.");
    //                     // 🔄 Try to reassign "next" SLA to better row
    //                     $newRow = $this->findAvailableRowForSequence(
    //                         $next,
    //                         $row,
    //                         $rowsInShift,
    //                         5,               // allowable overlap
    //                         $rowsInShift,    // reuse full structure
    //                         $allExistingRows
    //                     );

    //                     if ($newRow !== $row) {
    //                         $oldRow = $next->row;
    //                         $next->row = $newRow;
    //                         $next->save();

    //                         \Log::info("✅ Reassigned SLA {$next->id} from Row {$oldRow} → Row {$newRow} due to terminal gap issue.");

    //                         // Update row structures
    //                         $rowsInShift[$newRow] = $rowsInShift[$newRow] ?? collect();
    //                         $rowsInShift[$newRow]->push($next);

    //                         // Remove from original row
    //                         $rowsInShift[$row] = $rowsInShift[$row]->reject(fn($s) => $s->id === $next->id)->values();
    //                         $slas = $rowsInShift[$row]->sortBy('sla_time_in')->values();
    //                         $i = -1; // Reset loop to ensure fresh traversal
    //                         break;
    //                     }
    //                 }
    //             }
    //         }
    //     }

    //     return response()->json([
    //         'status'     => 'Checked and reassigned SLAs with terminal switch violations.',
    //         'violations' => $violations,
    //         'count'      => count($violations),
    //     ]);
    // }


    // public function assignLofoInGaps($airportId, $date)
    // {
    //     $allowedOverlap = 5; // minutes
    //     $requiredBreak = 30; // minutes

    //     // Step 1: Get all unassigned LOFO services (service_id = 56)
    //     $lofoServices = StaffSequence::with('slaService.airlineSla')
    //         ->whereNull('employee_id')
    //         ->whereNotNull('sla_id')
    //         ->where('shift_id', '!=', 11)
    //         ->whereHas('slaService.airlineSla', fn($q) => $q->where('service_id', 56))
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->orderBy('sla_time_in')
    //         ->get();

    //     // Step 2: Get all assigned sequences grouped by row
    //     $rows = StaffSequence::whereNotNull('row')
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->where('shift_id', '!=', 11)
    //         ->orderBy('row')
    //         ->orderBy('sla_time_in')
    //         ->get()
    //         ->groupBy('row');

    //     foreach ($rows as $rowNumber => $rowSequences) {
    //         $sorted = $rowSequences->sortBy('sla_time_in')->values();

    //         for ($i = 0; $i < $sorted->count() - 1; $i++) {
    //             $current = $sorted[$i];
    //             $next = $sorted[$i + 1];

    //             $currentEnd = Carbon::parse($current->sla_time_out);
    //             $nextStart = Carbon::parse($next->sla_time_in);
    //             $gapMinutes = $currentEnd->diffInMinutes($nextStart);

    //             // Skip if there's no gap or too small for anything
    //             if ($gapMinutes < 1) continue;

    //             // Step 3: Try to deduct a break if gap is large enough
    //             $breakDeducted = false;
    //             $availableGap = $gapMinutes;

    //             if ($gapMinutes >= $requiredBreak) {
    //                 $availableGap = $gapMinutes - $requiredBreak;
    //                 $breakDeducted = true;
    //             }

    //             // Step 4: Try to assign LOFO in this gap
    //             $assignedLofo = false;

    //             foreach ($lofoServices as $index => $lofo) {
    //                 $lofoStart = Carbon::parse($lofo->sla_time_in);
    //                 $lofoEnd = Carbon::parse($lofo->sla_time_out);
    //                 $lofoDuration = $lofoStart->diffInMinutes($lofoEnd);

    //                 $maxAvailableTime = $availableGap + 2 * $allowedOverlap;

    //                 // Only assign if LOFO duration fits in available space
    //                 if ($lofoDuration > $maxAvailableTime) continue;

    //                 // Check if LOFO overlaps with gap (with 5 min buffer)
    //                 if (
    //                     $lofoStart->isBefore($currentEnd->copy()->subMinutes($allowedOverlap)) ||
    //                     $lofoEnd->isAfter($nextStart->copy()->addMinutes($allowedOverlap))
    //                 ) {
    //                     continue;
    //                 }

    //                 // LOFO fits — assign it to this row
    //                 $lofo->row = $rowNumber;
    //                 $lofo->save();

    //                 $lofoServices->forget($index);
    //                 $assignedLofo = true;

    //                 // \Log::info("LOFO ID {$lofo->id} placed in Row $rowNumber between IDs {$current->id} and {$next->id}");
    //                 break;
    //             }

    //             // Step 5: If break was deducted and LOFO didn't fit, mark the break
    //             if ($breakDeducted && !$assignedLofo) {
    //                 $current->break_deducted = true;
    //                 $current->save();
    //                 // \Log::info("Break deducted in Row $rowNumber after ID {$current->id}");
    //             }

    //             // Step 6: If both break and LOFO fit, mark both
    //             if ($breakDeducted && $assignedLofo) {
    //                 $current->break_deducted = true;
    //                 $current->save();
    //                 // \Log::info("Break + LOFO assigned in Row $rowNumber");
    //             }
    //         }
    //     }

    //     return response()->json([
    //         'message' => 'Breaks and LOFO services assigned where possible.',
    //         'assigned_lofo_count' => count($lofoServices->whereNotNull('row'))
    //     ]);
    // }
    public function generateBreaksForRows($airportId, $date, $department, $emp = null, $rosterSetting = null)
    {
        $breakTime = $rosterSetting->break_time ?? 0;
        $rows = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)->whereNotNull('row');
        if ($emp) {
            $rows = $rows->whereNotNull('employee_id');
        } else {
            $rows = $rows->whereNull('employee_id');
        }
        $rows = $rows->whereNotIn('row', [498])
            ->orderBy('row')->orderBy('sla_time_in')
            ->get()
            ->groupBy(['row']);
        foreach ($rows as $row => $slas) {
            // Skip entire row if any SLA has is_break = true
            if ($slas->contains(fn($s) => $s->is_break)) {
                continue;
            }
            $slas = $slas->sortBy('sla_time_in')->values();
            if ($slas->count() < 2) continue;

            $intervals = $slas->map(fn($s) => [
                Carbon::parse($s->sla_time_in),
                Carbon::parse($s->sla_time_out)
            ])->sortBy(fn($i) => $i[0])->values();

            $merged = [];
            foreach ($intervals as $interval) {
                if (empty($merged)) {
                    $merged[] = $interval;
                } else {
                    $last = &$merged[count($merged) - 1];
                    if ($interval[0]->lte($last[1])) {
                        $last[1] = $interval[1]->gt($last[1]) ? $interval[1] : $last[1];
                    } else {
                        $merged[] = $interval;
                    }
                }
            }
            $rowStartTime = $intervals->first()[0];
            $rowEndTime   = $intervals->last()[1];

            $totalRowSpan = $rowStartTime->diffInMinutes($rowEndTime);

            if ($totalRowSpan < 360) {
                continue; // Skip if total row time span is less than 6 hours
            }

            $rowStart = $merged[0][0];
            for ($i = 0; $i < count($merged) - 1; $i++) {
                $currentEnd = $merged[$i][1];
                $nextStart = $merged[$i + 1][0];
                $gap = $currentEnd->diffInMinutes($nextStart);
                $workTillNow = $currentEnd->diffInMinutes($rowStart);
                $breakStart = $currentEnd;
                $breakEnd = $nextStart;
                // ->copy()->addMinute(); // adds 1 minute
                if ($workTillNow <= 360 && $gap >= $breakTime - 5) {
                    $breakStart = $nextStart->copy()->subMinutes($breakTime);
                    $nextSla = $slas->firstWhere('sla_time_in', $nextStart->toDateTimeString());
                    StaffSequence::create([
                        'row'           => $row,
                        'airport_id'    => $airportId,
                        'employee_id'   => isset($emp) ? $nextSla->employee_id : null,
                        'airline_id'    => 0,
                        'date'          => $date,
                        'flight_no'     => 0,
                        // 'flight_id'     => 0,
                        'is_break'      => true,
                        'sla_time_in'   => $breakStart,
                        'sla_time_out'  => $breakEnd,
                        // 'terminal_name' => $nextSla?->terminal_name,
                        'is_active'     => true,
                        'loop_count'    => 1,
                    ]);
                    // \Log::info("🟢 Break inserted in row {$row} between {$currentEnd->format('H:i')} → {$breakEnd->format('H:i')}");
                    break; // Insert only one break per row
                }
            }
        }
        return response()->json(['status' => 'Breaks inserted using merged interval logic.']);
    }
    public function generateTravelTimeForRows($airportId, $date, $department)
    {
        $department_type = $rosterSetting->department_type ?? null;
        $rows = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->when($department, function ($query) use ($department, $department_type) {
                $query->whereHas('slaService.airlineSla', function ($q) use ($department, $department_type) {
                    if ($department_type === "by_staff") {
                        foreach ($department as $airlineId => $services) {
                            $q->orWhere(function ($sub) use ($airlineId, $services) {
                                $sub->where('airline_id', $airlineId)
                                    ->whereIn('service_id', $services);
                            });
                        }
                    } elseif ($department_type === "by_sla") {
                        $q->whereIn('service_id', $department);
                    }
                });
            })
            ->whereNotNull('row')
            ->whereNotIn('row', [498])
            ->where('is_travel', '!=', true)
            ->orderBy('row')
            ->orderBy('sla_time_in')
            ->get()
            ->groupBy('row');

        foreach ($rows as $row => $slas) {
            $slas = $slas->sortBy('sla_time_in')->values();

            for ($i = 0; $i < $slas->count() - 1; $i++) {
                $current = $slas[$i];
                $next = $slas[$i + 1];

                if ($current->terminal_name !== $next->terminal_name) {
                    $gap = Carbon::parse($next->sla_time_in)->diffInMinutes(Carbon::parse($current->sla_time_out));
                    $distance = TerminalDistance::where('airport_id', $airportId)
                        ->where('terminal_from', $current->terminal_name)
                        ->where('terminal_to', $next->terminal_name)
                        ->value('distance');

                    $minimumGap = $distance - 5;

                    $travelStart = Carbon::parse($current->sla_time_out);
                    $travelEnd = Carbon::parse($current->sla_time_out)->copy()->addMinutes($distance ?? 20);
                    StaffSequence::create([
                        'row'           => $row,
                        'airport_id'    => $airportId,
                        'airline_id'    => 0,
                        'date'          => $date,
                        'flight_no'     => 0,
                        'flight_id'     => 0,
                        'is_travel'     => true,
                        'sla_time_in'   => $travelStart,
                        'sla_time_out'  => $travelEnd,
                        'terminal_name' => $current->terminal_name . '→' . $next->terminal_name,
                        'is_active'     => true,
                        'loop_count'    => 1,
                    ]);
                }
            }
        }

        return response()->json(['status' => 'Travel times inserted successfully.']);
    }
    // public function generateTravelTimeForRows($airportId, $date, $department)
    // {
    //     $department_type = $rosterSetting->department_type ?? null;
    //     $rows = StaffSequence::where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->when($department, function ($query) use ($department, $department_type) {
    //             $query->whereHas('slaService.airlineSla', function ($q) use ($department, $department_type) {
    //                 if ($department_type === "by_staff") {
    //                     foreach ($department as $airlineId => $services) {
    //                         $q->orWhere(function ($sub) use ($airlineId, $services) {
    //                             $sub->where('airline_id', $airlineId)
    //                                 ->whereIn('service_id', $services);
    //                         });
    //                     }
    //                 } elseif ($department_type === "by_sla") {
    //                     $q->whereIn('service_id', $department);
    //                 }
    //             });
    //         })
    //         ->whereNotNull('row')
    //         ->whereNotIn('row', [498])
    //         ->whereHas('shift', function ($query) {
    //             $query->where('shift_name', '!=', 'Temp_shift');
    //         })
    //         ->where('is_travel', '!=', true)
    //         // ->where('is_break', '!=', true)
    //         ->orderBy('shift_id')
    //         ->orderBy('row')
    //         ->orderBy('sla_time_in')
    //         ->get()
    //         ->groupBy(['shift_id', 'row']);

    //     foreach ($rows as $shiftId => $shiftRows) {
    //         foreach ($shiftRows as $row => $slas) {
    //             $slas = $slas->sortBy('sla_time_in')->values();

    //             for ($i = 0; $i < $slas->count() - 1; $i++) {
    //                 $current = $slas[$i];
    //                 $next = $slas[$i + 1];

    //                 // Compare terminals
    //                 if ($current->terminal_name !== $next->terminal_name) {
    //                     $gap = Carbon::parse($next->sla_time_in)->diffInMinutes(Carbon::parse($current->sla_time_out));
    //                     $distance = TerminalDistance::where('airport_id', $airportId)
    //                         ->where('terminal_from', $current->terminal_name)
    //                         ->where('terminal_to', $next->terminal_name)
    //                         ->value('distance');

    //                     $minimumGap = $distance - 5;

    //                     // if ($gap >= $minimumGap && $gap <= 120) {
    //                     // \Log::info("🔁 Terminal switch in Row {$row}, Shift {$shiftId}: SLA {$current->id} (Terminal: {$current->terminal_name}) ➡ SLA {$next->id} (Terminal: {$next->terminal_name}) — Gap: {$gap} mins");
    //                     $travelStart = Carbon::parse($current->sla_time_out);
    //                     $travelEnd = Carbon::parse($current->sla_time_out)->copy()->addMinutes($distance ?? 20);
    //                     StaffSequence::create([
    //                         'row'           => $row,
    //                         'shift_id'      => $shiftId,
    //                         'airport_id'    => $airportId,
    //                         'airline_id'    => $current->airline_id,
    //                         'date'          => $date,
    //                         'flight_no'     => $current->flight_no,
    //                         'flight_id'     => $current->flight_id,
    //                         'is_travel'     => true,
    //                         'sla_time_in'   => $travelStart,
    //                         'sla_time_out'  => $travelEnd,
    //                         'terminal_name' => $current->terminal_name,
    //                         'is_active'     => true,
    //                         'loop_count'    => 1,
    //                     ]);
    //                     // \Log::info([$travelStart,$travelEnd]);
    //                     // dd($next,$current);
    //                     // }
    //                 }
    //             }
    //         }
    //     }


    //     return response()->json(['status' => 'Travel times inserted successfully.']);
    // }
    public function markCompletedRowsBasedOnGap($airport, $date, $department)
    {
        $rows = StaffSequence::where('airport_id', $airport)
            ->whereDate('date', $date)
            ->whereNotNull('row')
            ->whereNotIn('row', [300, 490, 491, 492, 493, 494, 495, 496, 497, 498, 499])
            ->when($department, function ($query) use ($department) {
                $query->whereHas('slaService.airlineSla', function ($q) use ($department) {
                    $q->whereIn('service_id', $department);
                });
            })
            ->orderBy('shift_id')
            ->orderBy('row')
            ->orderBy('sla_time_in')
            ->get()
            ->groupBy(['shift_id', 'row']);

        foreach ($rows as $shiftId => $shiftRows) {
            foreach ($shiftRows as $rowNumber => $slas) {
                $slas = $slas->sortBy('sla_time_in')->values();
                if ($slas->count() < 2) continue;

                $rowStart = Carbon::parse($slas->first()->sla_time_in);
                $rowEnd   = Carbon::parse($slas->last()->sla_time_out);
                $totalRowDuration = $rowStart->diffInMinutes($rowEnd);

                // ✅ Require row to be at least 7 hours long
                if ($totalRowDuration < 480) continue;

                $rowCompleted = false;

                for ($i = 0; $i < $slas->count() - 1; $i++) {
                    $currentSla = $slas[$i];
                    $nextSla    = $slas[$i + 1];

                    $currentOut = Carbon::parse($currentSla->sla_time_out);
                    $nextIn     = Carbon::parse($nextSla->sla_time_in);
                    $gap        = $currentOut->diffInMinutes($nextIn);
                    $timeSinceStart = $currentOut->diffInMinutes($rowStart);

                    if ($timeSinceStart <= 360) {
                        $sameTerminal = $currentSla->terminal_name === $nextSla->terminal_name;
                        $distance = TerminalDistance::where('airport_id', $airport)
                            ->where('terminal_from', $currentSla->terminal_name)
                            ->where('terminal_to', $nextSla->terminal_name)
                            ->value('distance');

                        $requiredGap = $sameTerminal ? 25 : $distance;

                        if ($gap >= $requiredGap) {
                            $rowCompleted = true;
                            break;
                        }
                    }
                }

                if ($rowCompleted) {
                    foreach ($slas as $sla) {
                        $sla->completed_row = true;
                        $sla->save();
                    }
                }
            }
        }

        return response()->json(['status' => 'Completed rows marked']);
    }
    public function leftdataFitToSecurityServices($airportId, $date, $department, $rosterSetting)
    {
        $maxOverlap = $rosterSetting->allowed_overlapping_minutes ?? 0; // minutes
        $maxRowDuration = $rosterSetting->maximum_duty_hours ?? 0; // minutes
        $maxGapToFit = $rosterSetting?->allowed_gap  ? $rosterSetting->allowed_gap / 2 : 0;; // minutes
        $rows = [498];
        $excludedServices = $rosterSetting?->exclude_services ? json_decode($rosterSetting->exclude_services, true) : [];

        // Log::info("🔧 Starting fitLeftData", [
        //     'airport_id' => $airportId,
        //     'date' => $date,
        //     'maxOverlap' => $maxOverlap,
        //     'maxRowDuration' => $maxRowDuration,
        //     'maxGapToFit' => $maxGapToFit,
        //     'excludedServices' => $excludedServices
        // ]);

        $leftData = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotNull('row')
            ->whereIn('row', $rows)
            ->orderBy('sla_time_in')
            ->get();

        // Log::info("📊 Left data (from row 498)", [
        //     'count' => $leftData->count(),
        //     'sla_ids' => $leftData->pluck('id')->toArray()
        // ]);

        $leftData = $leftData->filter(function ($leftData) use ($excludedServices) {
            $isExcluded = in_array($leftData->slaService?->airlineSla?->service_id, $excludedServices);
            if ($isExcluded) {
                // Log::info("❌ Excluded from left data", [
                //     'sla_id' => $leftData->id,
                //     'service_id' => $leftData->slaService?->airlineSla?->service_id
                // ]);
            }
            return !$isExcluded;
        });
        // Log::info("✅ Left data after exclusion filter", [
        //     'count' => $leftData->count(),
        //     'sla_ids' => $leftData->pluck('id')->toArray()
        // ]);

        $existingData = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotNull('row')
            ->whereNotIn('row', $rows)
            ->orderBy('sla_time_in')
            ->get()
            ->groupBy('row');

        // Log::info("📋 Existing data (non-498 rows)", [
        //     'row_count' => $existingData->count(),
        //     'rows' => array_keys($existingData->toArray()),
        //     'total_slas' => $existingData->flatten(1)->count()
        // ]);

        // Precalculate total row durations
        $rowDurations = [];
        foreach ($existingData as $row => $slas) {

            $sorted = $slas->sortBy('sla_time_in')->values();

            if ($sorted->count() === 0) {
                $rowDurations[$row] = 0;
                continue;
            }

            $firstStart = Carbon::parse($sorted->first()->sla_time_in);
            $lastEnd    = Carbon::parse($sorted->last()->sla_time_out);

            $rowDurations[$row] = $firstStart->diffInMinutes($lastEnd);

            // Log::info("⏱️ Row duration calculation", [
            //     'row' => $row,
            //     'duration_minutes' => $rowDurations[$row],
            //     'first_sla_time' => $firstStart->format('H:i'),
            //     'last_sla_time' => $lastEnd->format('H:i'),
            //     'sla_count' => $sorted->count()
            // ]);

            // Detect terminal switches in this row
            for ($i = 0; $i < $sorted->count() - 1; $i++) {
                $currentTerminal = $sorted[$i]->terminal_name;
                $nextTerminal = $sorted[$i + 1]->terminal_name;

                if ($currentTerminal !== null && $nextTerminal !== null && $currentTerminal !== $nextTerminal) {
                    // Log::info("🔄 Terminal switch detected", [
                    //     'row' => $row,
                    //     'sla_id_1' => $sorted[$i]->id,
                    //     'terminal_1' => $currentTerminal,
                    //     'sla_id_2' => $sorted[$i + 1]->id,
                    //     'terminal_2' => $nextTerminal
                    // ]);
                }
            }
        }

        // Log::info("📈 Row durations", $rowDurations);

        $reassignedCount = 0;
        $skippedCount = 0;

        foreach ($leftData as $left) {
            $serviceId = optional($left->slaService->airlineSla)->service_id;

            // Log::info("🔍 Processing left SLA", [
            //     'sla_id' => $left->id,
            //     'flight' => $left->flight_no,
            //     'service_id' => $serviceId,
            //     'time_in' => $left->sla_time_in,
            //     'time_out' => $left->sla_time_out,
            //     'terminal' => $left->terminal_name,
            //     'current_row' => $left->row
            // ]);

            if (!$left->sla_time_in || !$left->sla_time_out) {
                // Log::info("⏭️ Skipping SLA - missing time data", ['sla_id' => $left->id]);
                $skippedCount++;
                continue;
            }

            $leftStart = Carbon::parse($left->sla_time_in);
            $leftEnd   = Carbon::parse($left->sla_time_out);
            $leftDuration = $leftStart->diffInMinutes($leftEnd);

            // Log::info("📏 SLA details", [
            //     'sla_id' => $left->id,
            //     'duration_minutes' => $leftDuration,
            //     'start_time' => $leftStart->format('H:i'),
            //     'end_time' => $leftEnd->format('H:i')
            // ]);

            $assigned = false;

            foreach ($existingData as $row => $rowSLAs) {
                $rowSLAs = $rowSLAs->sortBy('sla_time_in')->values();
                $totalDuration = ($rowDurations[$row] ?? 0) + $leftDuration;

                // Dump all the IDs in the $rowSLAs collection

                // Log::info("📊 Checking row", [
                //     'sla_id' => $left->id,
                //     'row' => $row,
                //     'current_row_duration' => $rowDurations[$row] ?? 0,
                //     'proposed_total_duration' => $totalDuration,
                //     'max_allowed_duration' => $maxRowDuration
                // ]);

                if ($totalDuration > $maxRowDuration) {
                    // Log::info("⏹️ Skipping row - duration exceeded", [
                    //     'sla_id' => $left->id,
                    //     'row' => $row,
                    //     'total_duration' => $totalDuration,
                    //     'max_duration' => $maxRowDuration
                    // ]);
                    continue;
                }

                $canFit = false;
                $fitReason = '';

                // Check before first SLA (initial placement)
                $firstSLA = $rowSLAs->first();
                if ($firstSLA) {
                    $firstStart = Carbon::parse($firstSLA->sla_time_in);
                    $gapBefore = $firstStart->diffInMinutes($leftEnd);

                    // Log::info("🔍 Checking before first SLA lofo", [
                    //     'sla_id' => $left->id,
                    //     'row' => $row,
                    //     'gap_before_minutes' => $gapBefore,
                    //     'first_sla_time' => $firstStart->format('H:i'),
                    //     'left_sla_end' => $leftEnd->format('H:i')
                    // ]);

                    if (
                        $leftEnd <= $firstStart &&
                        $gapBefore >= 15 && $gapBefore <= $maxGapToFit &&
                        !$rowSLAs->contains(function ($s) use ($left) {
                            return $s->sla_time_in == $left->sla_time_in;
                        })
                    ) {
                        $canFit = true;
                        $fitReason = 'before_first_sla';
                        // Log::info("✅ Can fit before first SLA", [
                        //     'sla_id' => $left->id,
                        //     'row' => $row,
                        //     'gap_before' => $gapBefore
                        // ]);
                    }
                }

                // Check after last SLA (end placement)
                $lastSLA = $rowSLAs->last();
                if (!$canFit && $lastSLA) {
                    $lastEnd = Carbon::parse($lastSLA->sla_time_out);
                    $gapAfter = $leftStart->diffInMinutes($lastEnd);

                    // Log::info("🔍 Checking after last SLA", [
                    //     'sla_id' => $left->id,
                    //     'row' => $row,
                    //     'gap_after_minutes' => $gapAfter,
                    //     'last_sla_time' => $lastEnd->format('H:i'),
                    //     'left_sla_start' => $leftStart->format('H:i'),
                    //     'terminal_match' => $left->terminal_name === $lastSLA->terminal_name
                    // ]);

                    if (
                        $leftStart >= $lastEnd &&
                        $gapAfter >= 0 && $gapAfter <= $maxGapToFit &&
                        $left->terminal_name === $lastSLA->terminal_name &&
                        !$rowSLAs->contains(function ($s) use ($left) {
                            return $s->sla_time_in == $left->sla_time_in;
                        })
                    ) {
                        $canFit = true;
                        $fitReason = 'after_last_sla';
                        // Log::info("✅ Can fit after last SLA", [
                        //     'sla_id' => $left->id,
                        //     'row' => $row,
                        //     'gap_after' => $gapAfter
                        // ]);
                    }
                }

                // Check between existing SLAs
                if (!$canFit && $rowSLAs->count() >= 2) {
                    for ($i = 0; $i < $rowSLAs->count() - 1; $i++) {
                        $currentEnd = Carbon::parse($rowSLAs[$i]->sla_time_out);
                        $nextStart = Carbon::parse($rowSLAs[$i + 1]->sla_time_in);

                        $gap = $nextStart->diffInMinutes($currentEnd);

                        // Log::info("🔍 Checking between SLAs", [
                        //     'sla_id' => $left->id,
                        //     'row' => $row,
                        //     'gap_between_minutes' => $gap,
                        //     'current_sla_end' => $currentEnd->format('H:i'),
                        //     'next_sla_start' => $nextStart->format('H:i'),
                        //     'left_duration' => $leftDuration
                        // ]);

                        if ($leftStart >= $currentEnd && $leftEnd <= $nextStart && $gap >= $leftDuration) {
                            $overlapWithPrev = max(0, min($leftEnd, $currentEnd)->diffInMinutes(max($leftStart, Carbon::parse($rowSLAs[$i]->sla_time_in))));
                            $overlapWithNext = max(0, min($leftEnd, Carbon::parse($rowSLAs[$i + 1]->sla_time_out))->diffInMinutes(max($leftStart, $nextStart)));
                            $prevTerminal = $rowSLAs[$i]->terminal_name;
                            $nextTerminal = $rowSLAs[$i + 1]->terminal_name;

                            // Log::info("📐 Overlap analysis", [
                            //     'sla_id' => $left->id,
                            //     'row' => $row,
                            //     'overlap_with_prev' => $overlapWithPrev,
                            //     'overlap_with_next' => $overlapWithNext,
                            //     'max_allowed_overlap' => $maxOverlap,
                            //     'prev_terminal' => $prevTerminal,
                            //     'next_terminal' => $nextTerminal,
                            //     'left_terminal' => $left->terminal_name
                            // ]);

                            if (
                                $left->terminal_name === $prevTerminal ||
                                $left->terminal_name === $nextTerminal
                            ) {
                                if ($overlapWithPrev <= $maxOverlap && $overlapWithNext <= $maxOverlap) {
                                    $canFit = true;
                                    $fitReason = 'between_slas';
                                    // Log::info("✅ Can fit between SLAs", [
                                    //     'sla_id' => $left->id,
                                    //     'row' => $row,
                                    //     'position' => $i
                                    // ]);
                                    break;
                                }
                            }
                        }
                    }
                }

                if ($canFit) {
                    // Match the shift from the existing SLAs in that row
                    $referenceShift = $rowSLAs->first();
                    if ($referenceShift && $referenceShift->shift_id) {
                        // $left->shift_id = $referenceShift->shift_id;
                        // Log::info("🔄 Matching shift", [
                        //     'sla_id' => $left->id,
                        //     'new_shift_id' => $referenceShift->shift_id
                        // ]);
                    }

                    $left->row = $row;
                    $success = $left->save();

                    if ($success) {
                        // Log::info("✅ Successfully reassigned", [
                        //     'sla_id' => $left->id,
                        //     'old_row' => 498,
                        //     'new_row' => $row,
                        //     'fit_reason' => $fitReason
                        // ]);

                        $existingData[$row]->push($left);
                        $rowDurations[$row] += $leftDuration;
                        $reassignedCount++;
                        $assigned = true;
                        break;
                    } else {
                        // Log::error("❌ Failed to save reassignment", ['sla_id' => $left->id]);
                    }
                }
            }

            if (!$assigned) {
                // Log::info("⏭️ Could not find suitable row", ['sla_id' => $left->id]);
                $skippedCount++;
            }
        }

        // Log::info("🎯 fitLeftData completed", [
        //     'total_processed' => $leftData->count(),
        //     'reassigned' => $reassignedCount,
        //     'skipped' => $skippedCount
        // ]);

        return response()->json([
            'message' => 'Smart reassignment complete with 8h and overlap/gap rules',
            'reassigned_count' => $reassignedCount,
            'skipped_count' => $skippedCount
        ]);
    }

    public function assignLofoInRowGapsWithinShift($airportId, $date, $department, $rosterSetting)
    {
        $department_type = $rosterSetting->department_type ?? null;

        $lofoServiceId = $rosterSetting->assigned_services ?? null;
        $maxDutyHours = 8.5;
        if ($department && in_array(75, $department)) {
            $lofoServiceId = 75;
        }
        $lofos = StaffSequence::with('slaService.airlineSla')
            ->whereNull('employee_id')
            ->whereNotNull('sla_id')
            ->where('row', 498)
            ->when($department, function ($query) use ($department, $department_type) {
                $query->whereHas('slaService.airlineSla', function ($q) use ($department, $department_type) {
                    if ($department_type === "by_staff") {
                        foreach ($department as $airlineId => $services) {
                            $q->orWhere(function ($sub) use ($airlineId, $services) {
                                $sub->where('airline_id', $airlineId)
                                    ->whereIn('service_id', $services);
                            });
                        }
                    } elseif ($department_type === "by_sla") {
                        $q->whereIn('service_id', $department);
                    }
                });
            })
            ->whereHas('slaService.airlineSla', fn($q) => $q->where('service_id', $lofoServiceId))
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->orderBy('sla_time_in')
            ->get();

        if ($lofos->isEmpty()) {
            return response()->json(['message' => 'No LoFo services to assign.']);
        }

        $rows = StaffSequence::with('slaService.airlineSla')
            ->where('completed_row', false)
            ->whereNull('employee_id')
            ->when($department, function ($query) use ($department, $department_type) {
                $query->whereHas('slaService.airlineSla', function ($q) use ($department, $department_type) {
                    if ($department_type === "by_staff") {
                        foreach ($department as $airlineId => $services) {
                            $q->orWhere(function ($sub) use ($airlineId, $services) {
                                $sub->where('airline_id', $airlineId)
                                    ->whereIn('service_id', $services);
                            });
                        }
                    } elseif ($department_type === "by_sla") {
                        $q->whereIn('service_id', $department);
                    }
                });
            })
            ->whereNotNull('row')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', [498])
            ->orderBy('row')
            ->orderBy('sla_time_in')
            ->get()
            ->groupBy('row');
        // ->map(fn($s) => $s->groupBy('row'));

        // foreach ($rows as $shiftId => $shiftRows) {
        //     $shift = Shift::find($shiftId);
        //     if (!$shift) continue;

        //     $shiftStart = Carbon::parse("$date {$shift->start_time}");
        //     $shiftEnd   = Carbon::parse("$date {$shift->end_time}");

        foreach ($rows as $row => $slas) {
            $slas = $slas->sortBy('sla_time_in')->values();
            $assignedLoFos = collect(); // Track LoFos assigned in this row
            // Log::info("===== Row: $row =====");


            foreach ($slas as $i => $currentSla) {
                // 1. Before the first SLA
                if ($i === 0) {
                    $slaTimeIn  = Carbon::parse($currentSla->sla_time_in)->format('H:i');
                    $slaTimeOut = Carbon::parse($currentSla->sla_time_out)->format('H:i');
                    $flight     = $currentSla->flight_no ?? 'N/A';
                    $service    = $currentSla->service_code ?? 'N/A';
                    $terminal   = $currentSla->terminal_name ?? 'N/A';

                    // Log::info("🔹 Checking before first SLA — Row: {$row} | Flight: {$flight} | Time In: {$slaTimeIn} | Terminal: {$terminal}");

                    $gapEnd = Carbon::parse($currentSla->sla_time_in);

                    // Only include SLAs in combined (exclude already assigned LoFos)
                    $combined = $slas->filter(fn($s) => $s->slaService?->airlineSla?->service_id != $lofoServiceId)->values();

                    $looping = true;
                    while ($looping) {
                        $assignedInLoop = false;

                        foreach ($lofos as $index => $lofo) {
                            $lofoIn  = Carbon::parse($lofo->sla_time_in);
                            $lofoOut = Carbon::parse($lofo->sla_time_out);
                            $gap     = $lofoOut->diffInMinutes($gapEnd, false);

                            // Log::info("🔍 Trying LoFo ID {$lofo->id} | In: {$lofoIn->format('H:i')} | Out: {$lofoOut->format('H:i')} | Terminal: {$lofo->terminal_name} | Gap: {$gap} mins");

                            if (
                                $gap <= 60 && $gap >= -5 &&
                                $lofo->terminal_name === $currentSla->terminal_name &&
                                !$this->isOverlapSwaps($lofoIn, $lofoOut, $combined, 5, $lofo->terminal_name)
                            ) {
                                $lofo->row = $row;
                                // $lofo->shift_id = $shiftId;
                                $lofo->save();

                                // Log::info("✅ Assigned LoFo ID {$lofo->id} to Row {$row} before first SLA | Gap: {$gap} mins");

                                $lofos->forget($index);
                                $assignedInLoop = true;
                                break; // break inner foreach, re-evaluate
                            } else {
                                // Log::info("❌ Cannot assign LoFo ID {$lofo->id} | Conditions not met.");
                            }
                        }

                        if (!$assignedInLoop) {
                            $looping = false;
                        }
                    }
                }


                // 2. Between current SLA and next
                if (isset($slas[$i + 1])) {
                    $currentEnd = Carbon::parse($currentSla->sla_time_out);
                    $nextStart  = Carbon::parse($slas[$i + 1]->sla_time_in);

                    $prevTerminal = $currentSla->terminal_name;
                    $nextTerminal = $slas[$i + 1]->terminal_name;

                    foreach ($lofos as $index => $lofo) {
                        $lofoIn  = Carbon::parse($lofo->sla_time_in);
                        $lofoOut = Carbon::parse($lofo->sla_time_out);
                        $lofoDuration = $lofoIn->diffInMinutes($lofoOut);

                        if ($currentEnd->diffInMinutes($lofoIn) > 60) continue;
                        if ($nextStart->diffInMinutes($lofoOut) > 60) continue;

                        // Only continue if terminal matches either side
                        if (!(
                            $lofo->terminal_name === $prevTerminal &&
                            $lofo->terminal_name === $nextTerminal
                        )) continue;

                        // ❗ Check for eligible gaps in the entire row
                        $rowSLAs = $slas->filter(fn($s) => $s->row === $row)->sortBy('sla_time_in')->values();

                        $gaps = [];
                        for ($g = 0; $g < $rowSLAs->count() - 1; $g++) {
                            $endCurrent = Carbon::parse($rowSLAs[$g]->sla_time_out);
                            $startNext = Carbon::parse($rowSLAs[$g + 1]->sla_time_in);
                            $gapDuration = $endCurrent->diffInMinutes($startNext);

                            $gaps[] = [
                                'start' => $endCurrent,
                                'end' => $startNext,
                                'duration' => $gapDuration,
                            ];
                        }

                        // Check if we meet either of the two conditions
                        $gapCount30 = collect($gaps)->filter(fn($gap) => $gap['duration'] >= 30)->count();
                        $hasSingleLargeGap = collect($gaps)->first(fn($gap) => $gap['duration'] >= ($lofoDuration + 30));

                        if ($gapCount30 >= 2 || $hasSingleLargeGap) {
                            // ✅ All checks passed, assign
                            if (
                                $lofoIn->greaterThanOrEqualTo($currentEnd) &&
                                !$this->isOverlapSwaps($lofoIn, $lofoOut, $slas->concat($assignedLoFos), 5, $lofo->terminal_name)
                            ) {
                                $lofo->row = $row;
                                // $lofo->shift_id = $shiftId;
                                $lofo->save();

                                $assignedLoFos->push($lofo);
                                $lofos->forget($index);
                            }
                        }
                    }
                }
                // // // 3. After the last SLA
                if ($i === $slas->count() - 1) {
                    $lastEnd = Carbon::parse($currentSla->sla_time_out);
                    // Log::info("🔚 Last SLA in Row #{$row} ends at: {$lastEnd->format('H:i')}");

                    foreach ($lofos as $index => $lofo) {
                        $lofoIn  = Carbon::parse($lofo->sla_time_in);
                        $lofoOut = Carbon::parse($lofo->sla_time_out);
                        $lofoDuration = $lofoIn->diffInMinutes($lofoOut);
                        $gapFromLastSla = $lastEnd->diffInMinutes($lofoIn, false); // now can be negative

                        // Log::info("🔍 Evaluating LoFo ID {$lofo->id} | In: {$lofoIn->format('H:i')} | Out: {$lofoOut->format('H:i')} | Duration: {$lofoDuration} mins | Terminal: {$lofo->terminal_name}");

                        // Terminal mismatch
                        if ($lofo->terminal_name !== $currentSla->terminal_name) {
                            // Log::info("⚠️ Terminal mismatch: SLA [{$currentSla->terminal_name}] vs LoFo [{$lofo->terminal_name}]");
                            continue;
                            // // Skip if duration too short
                            // if ($lofoDuration < 40) {
                            //     // Log::info("❌ Skipping LoFo ID {$lofo->id} due to short service duration ({$lofoDuration} mins)");
                            //     continue;
                            // }

                            // $distance = TerminalDistance::where('airport_id', $airportId)
                            //     ->where('terminal_from', $currentSla->terminal_name)
                            //     ->where('terminal_to', $lofo->terminal_name)
                            //     ->value('distance');
                            // // Skip if too close with different terminal
                            // if ($gapFromLastSla < $distance) {
                            //     // Log::info("❌ Skipping LoFo ID {$lofo->id} due to insufficient gap ({$gapFromLastSla} mins) between terminal switch");
                            //     continue;
                            // }
                        }

                        if ($gapFromLastSla > 60) {
                            // Log::info("❌ Skipping LoFo ID {$lofo->id} due to large gap from last SLA: {$gapFromLastSla} mins");
                            continue;
                        }

                        $firstSlaStart = Carbon::parse($slas->first()->sla_time_in);
                        $totalDutyHours = $firstSlaStart->diffInMinutes($lofoOut) / 60;

                        $combined = $slas;

                        if (
                            $lofoIn->greaterThanOrEqualTo($lastEnd) &&
                            !$this->isOverlapSwaps($lofoIn, $lofoOut, $combined, 5, $lofo->terminal_name) &&
                            $totalDutyHours <= $maxDutyHours
                        ) {
                            $lofo->row = $row;
                            // $lofo->shift_id = $shiftId;
                            $lofo->save();

                            $assignedLoFos->push($lofo);
                            $lofos->forget($index);

                            // Log::info("✅ LoFo ID {$lofo->id} assigned AFTER last SLA in row #{$row} | In: {$lofoIn->format('H:i')} | Total Duty: {$totalDutyHours} hrs");
                        } else {
                            // Log::info("❌ Not assigning LoFo ID {$lofo->id} — Conditions failed:");
                            if (!$lofoIn->greaterThanOrEqualTo($lastEnd)) {
                                // Log::info("↪️ Start time is before end of last SLA");
                            }
                            if ($this->isOverlapSwaps($lofoIn, $lofoOut, $combined, 5, $lofo->terminal_name)) {
                                // Log::info("↪️ Overlaps with existing SLAs or LoFos");
                            }
                            if ($totalDutyHours > $maxDutyHours) {
                                // Log::info("↪️ Total duty hours would exceed limit ({$totalDutyHours} > {$maxDutyHours})");
                            }
                        }
                    }
                }
            }
        }
        // }

        return response()->json(['message' => 'LoFo services assigned into available shift gaps.']);
    }

    public function moveLofosToOneRow($airportId, $date, $department)
    {
        $lofoServiceId = 56;
        if ($department && in_array(75, $department)) {
            $lofoServiceId = 75;
        }
        // Step 1: Get all unassigned LoFo services in row 499
        $lofos = StaffSequence::with('slaService.airlineSla')
            ->whereNull('employee_id')
            ->whereNotNull('sla_id')
            ->where('row', '=', 499)
            ->whereHas('slaService.airlineSla', fn($q) => $q->where('service_id', $lofoServiceId))
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->orderBy('sla_time_in')
            ->get();

        if ($lofos->isEmpty()) return;

        // Step 2: Determine a new row (excluding 499 and 300)
        $maxRow = StaffSequence::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', [499, 300, 501])
            ->max('row');

        $newRow = $maxRow ? $maxRow + 1 : 1;

        // Step 3: Assign all to the new row
        foreach ($lofos as $lofo) {
            $lofo->row = $newRow;
            $lofo->save();
        }

        \Log::info("✅ Assigned {$lofos->count()} LoFos to row {$newRow}.");
        return true;
    }

    public function isOverlapSwaps($timeIn, $timeOut, $row, $allowedOverlap = 5, $lofoTerminal = null)
    {
        foreach ($row as $assignedService) {
            $existingIn = Carbon::parse($assignedService->sla_time_in);
            $existingOut = Carbon::parse($assignedService->sla_time_out);
            $existingTerminal = $assignedService->terminal_name ?? null;

            // ❌ Block overlap if terminals are different
            if ($lofoTerminal == $existingTerminal) {
                if (
                    $timeIn->lt($existingOut->copy()->subMinutes($allowedOverlap)) &&
                    $timeOut->gt($existingIn->copy()->addMinutes($allowedOverlap))
                ) {
                    // Log::info("❌ Blocked overlap between different terminals: {$lofoTerminal} ≠ {$existingTerminal} — Conflict between {$timeIn} - {$timeOut} and {$existingIn} - {$existingOut}");
                    return true;
                } else {
                    // Log::info("✅ No overlap detected between different terminals: {$lofoTerminal} and {$existingTerminal}");
                }
            } else {
                // Log::info("✅ Allowed overlap: Same terminal ({$lofoTerminal})");
            }
        }

        return false;
    }


    public function isOverlapSwap($timeIn, $timeOut, $row, $allowedOverlap = 5)
    {
        foreach ($row as $assignedService) {
            $existingIn = Carbon::parse($assignedService->sla_time_in);
            $existingOut = Carbon::parse($assignedService->sla_time_out);

            // Allow 5 minutes of overlap by adjusting the comparison
            if (
                $timeIn->lt($existingOut->copy()->subMinutes($allowedOverlap)) &&
                $timeOut->gt($existingIn->copy()->addMinutes($allowedOverlap))
            ) {
                return true; // Overlap exceeds allowed limit
            }
        }
        return false;
    }
    public function makingBreakTime($airportId, $date, $department, $strategy = null, $rosterSetting)
    {
        // If no strategy provided, use default
        $selectedStrategy = $rosterSetting?->break_type ?? self::STRATEGY_DEFAULT;
        $maxContinuousWork = $rosterSetting->max_continuous_work ?? 360; // 6 hours max

        // 1. Input Validation
        if (!$airportId || !$date) {
            Log::error("Invalid input parameters", ['airportId' => $airportId, 'date' => $date]);
            return response()->json([
                'success' => false,
                'message' => 'Airport ID and Date are required.'
            ], 400);
        }

        try {
            // Log::info("makingBreakTime: Started", ['airportId' => $airportId, 'date' => $date, 'department' => $department]);

            // 2. Fetch Data
            $allSLAs = $this->fetchRelevantSLAs($airportId, $date, $department, $rosterSetting);
            Log::info("makingBreakTime: Fetched " . $allSLAs->count() . " SLAs.");

            if ($allSLAs->isEmpty()) {
                // Log::info("makingBreakTime: No SLAs to process.");
                return $this->buildSuccessResponse([], []);
            }

            // 3. Group by Row and Process
            $rows = $allSLAs->groupBy('row');
            $reassigned = [];
            $unfixableRows = [];

            foreach ($rows as $rowNumber => $slasInRow) {
                // Skip rows that are already marked complete or don't meet minimum duty time
                if ($this->shouldSkipRow($slasInRow, $rowNumber, $maxContinuousWork)) {
                    continue;
                }

                Log::debug("makingBreakTime: Processing row $rowNumber", ['sla_count' => $slasInRow->count()]);

                // 4. Check if the row already has a valid break
                if ($this->rowHasValidBreak($slasInRow, $airportId, $rosterSetting)) {
                    Log::debug("makingBreakTime: Row $rowNumber already has a valid break.");
                    continue;
                }

                Log::info("makingBreakTime: Row $rowNumber has NO valid break. Attempting reassignment.");

                // 5. Try to fix the break by finding a candidate SLA to reassign
                $reassignmentResult = $this->attemptReassignmentForRow(
                    $slasInRow,
                    $rowNumber,
                    $airportId,
                    $date,
                    $rows,
                    $selectedStrategy,
                    $rosterSetting // Pass the selected strategy
                );
                if ($reassignmentResult['success']) {
                    $reassigned[] = $reassignmentResult['data'];
                    Log::info("makingBreakTime: Successfully reassigned SLA {$reassignmentResult['data']['sla_id']} from row $rowNumber to row {$reassignmentResult['data']['to_row']}.");
                } else {
                    $unfixableRows[] = $this->buildUnfixableRowData($rowNumber, $slasInRow);
                    // Log::warning("makingBreakTime: Could not find a valid reassignment for row $rowNumber.");
                }
            }

            // 6. Build and return final response
            // Log::info("makingBreakTime: Completed.", ['reassigned' => count($reassigned), 'unfixable' => count($unfixableRows)]);
            return $this->buildSuccessResponse($reassigned, $unfixableRows);
        } catch (\Exception $e) {
            Log::error("makingBreakTime: An unexpected error occurred.", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An internal error occurred while processing break times.'
            ], 500);
        }
    }
    /**
     * Scores how "isolated" an SLA is within its row (higher score = more isolated).
     */
    private function getIsolationScore($sla, $allSlasInRow): int
    {
        $score = 0;
        // Log::debug("Calculating isolation score for SLA: " . $sla->flight_no . " (" . $sla->sla_time_in . " - " . $sla->sla_time_out . ")");

        // Check if this is part of a multi-segment sequence
        $relatedSegments = $allSlasInRow->filter(function ($otherSla) use ($sla) {
            return $otherSla->id !== $sla->id &&
                $otherSla->flight_no === $sla->flight_no;
        });

        // Log::debug("Related segments found: " . $relatedSegments->count());

        // If no other segments for this flight, it's isolated
        if ($relatedSegments->isEmpty()) {
            $score += 5;
            // Log::debug("+5 points: No related segments");
        }

        // ... rest of your isolation scoring code ...

        // Log::debug("Final isolation score: " . $score);
        return $score;
    }

    /**
     * Selects the best candidate based on the chosen strategy.
     */
    private function selectBestCandidate($candidates, $strategy)
    {
        // Log::debug("selectBestCandidate: Using strategy - " . $strategy);
        // Log::debug("selectBestCandidate: Candidates count - " . count($candidates));

        switch ($strategy) {
            case self::STRATEGY_MOST_ISOLATED:
                Log::debug("Using MOST_ISOLATED strategy");
                usort($candidates, function ($a, $b) {
                    if ($b['isolation_score'] !== $a['isolation_score']) {
                        return $b['isolation_score'] <=> $a['isolation_score'];
                    }
                    return $a['duration'] <=> $b['duration'];
                });
                break;

            case self::STRATEGY_SHORTEST:
                // Log::debug("Using SHORTEST strategy");
                usort($candidates, fn($a, $b) => $a['duration'] <=> $b['duration']);
                break;

            default:
                // Log::debug("Using DEFAULT strategy");
                usort($candidates, fn($a, $b) => $a['duration'] <=> $b['duration']);
                break;
        }

        // Log::debug("Selected candidate: ", $candidates[0] ?? []);
        return $candidates[0];
    }
    /**
     * Fetches the relevant SLAs from the database.
     */
    private function fetchRelevantSLAs($airportId, $date, $department, $rosterSetting)
    {
        $department_type = $rosterSetting->department_type ?? null;

        return StaffSequence::with('slaService.airlineSla')
            ->whereNull('employee_id')
            ->where('completed_row', false)
            ->when($department, function ($query) use ($department, $department_type) {
                $query->whereHas('slaService.airlineSla', function ($q) use ($department, $department_type) {
                    if ($department_type === "by_staff") {
                        foreach ($department as $airlineId => $services) {
                            $q->orWhere(function ($sub) use ($airlineId, $services) {
                                $sub->where('airline_id', $airlineId)
                                    ->whereIn('service_id', $services);
                            });
                        }
                    } elseif ($department_type === "by_sla") {
                        $q->whereIn('service_id', $department);
                    }
                });
            })
            ->whereNotNull('row')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', [498])
            ->orderBy('row')
            ->orderBy('sla_time_in')
            ->get();
    }

    /**
     * Determines if a row should be skipped (e.g., too short duty time).
     */
    private function shouldSkipRow($slasInRow, $rowNumber, $maxContinuousWork): bool
    {
        $totalDutyMinutes = $slasInRow->sum(function ($sla) {
            return Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out));
        });

        if ($totalDutyMinutes < $maxContinuousWork) {
            // Log::debug("makingBreakTime: Skipping row $rowNumber. Total duty time ($totalDutyMinutes mins) is less than 6 hours.");
            return true;
        }
        return false;
    }

    /**
     * Checks if a sequence of SLAs already contains a valid break.
     */
    private function rowHasValidBreak($slas, $airportId, $rosterSetting): bool
    {
        $maxContinuousWork = $rosterSetting->max_continuous_work ?? 360;
        $slas = $slas->sortBy('sla_time_in')->unique(function ($s) {
            return $s->sla_time_in . '-' . $s->sla_time_out . '-' . $s->terminal_name;
        })->values();

        $continuousWork = 0;

        foreach ($slas as $index => $sla) {
            $duration = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out));
            $continuousWork += $duration;

            // If we have worked more than 6 hours without a break, this row is invalid.
            if ($continuousWork > $maxContinuousWork) {
                return false;
            }
            // Check if the gap to the next SLA is a valid break
            // if ($continuousWork >= 180 && $index < count($slas) - 1){
            if ($index < count($slas) - 1) {
                $nextSla = $slas[$index + 1];
                $gap = $this->calculateGap($sla, $nextSla);
                $requiredGap = $this->getRequiredGap($sla->terminal_name, $nextSla->terminal_name, $airportId, $rosterSetting);

                if ($gap >= $requiredGap) {
                    // We found a gap long enough to be a break. Reset continuous work.
                    return true;
                }
            }
        }
        // If we get here, no valid break was found.
        return false;
    }
    private function calculateRequiredBreaks($totalDutyMinutes, $maxContinuousWork): int
    {
        // If total duty is less than max continuous work, no break needed
        if ($totalDutyMinutes < $maxContinuousWork) {
            return 0;
        }

        // Simple calculation: every maxContinuousWork period requires one break
        $requiredBreaks = floor($totalDutyMinutes / $maxContinuousWork);

        return (int) $requiredBreaks;
    }
    /**
     * Attempts to reassign an SLA from a row to create a valid break.
     */
    private function attemptReassignmentForRow($originalSlas, $originalRowNumber, $airportId, $date, &$allRows, $strategy = null, $rosterSetting)
    {
        $strategy = $rosterSetting?->break_type ?? self::STRATEGY_DEFAULT;
        $maxContinuousWork = $rosterSetting->max_continuous_work ?? 360; // 6 hours max

        $viableCandidates = [];
        $sortedSlas = $originalSlas->sortBy('sla_time_in')->values();

        Log::debug("Looking for viable candidates in row $originalRowNumber");

        $sortedSlas = $originalSlas->sortBy('sla_time_in')->values();

        if ($sortedSlas->isEmpty()) {
            return 0; // no SLAs
        }
        $firstStart = Carbon::parse($sortedSlas->first()->sla_time_in);
        $lastEnd = Carbon::parse($sortedSlas->last()->sla_time_out);
        $totalRowTime = $firstStart->diffInMinutes($lastEnd);

        $calculateDynamicMinWorkTime = $this->calculateDynamicMinWorkTime($totalRowTime, $maxContinuousWork);
        $continuousWork = 0;
        $candidateSlas = collect();
        foreach ($sortedSlas as $index => $sla) {
            $duration = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out));
            $continuousWork += $duration;

            if ($continuousWork >= $calculateDynamicMinWorkTime) {
                // Start considering SLAs from here onward for removal
                $candidateSlas->push($sla);
            }
        }
        // foreach ($candidateSlas as $candidateSla) {
        //     $testSLAs = $originalSlas->reject(fn($s) => $s->id === $candidateSla->id)->values();

        //     // Check if removing this SLA creates a valid break
        //     if ($this->rowHasValidBreak($testSLAs, $airportId, $rosterSetting)) {
        //         $candidateDuration = Carbon::parse($candidateSla->sla_time_in)
        //             ->diffInMinutes(Carbon::parse($candidateSla->sla_time_out));

        //         $isolationScore = $this->getIsolationScore($candidateSla, $sortedSlas);

        //         // NEW: Check how much break gap this creates
        //         $gapImpact = $this->calculateGapImpact($candidateSla, $originalSlas);

        //         $viableCandidates[] = [
        //             'sla' => $candidateSla,
        //             'duration' => $candidateDuration,
        //             'isolation_score' => $isolationScore,
        //             'gap_impact' => $gapImpact
        //         ];
        //     }
        // }
        foreach ($originalSlas as $candidateSla) {
            $testSLAs = $originalSlas->reject(fn($s) => $s->id === $candidateSla->id)->values();

            if ($this->rowHasValidBreak($testSLAs, $airportId, $rosterSetting)) {
                $candidateDuration = Carbon::parse($candidateSla->sla_time_in)
                    ->diffInMinutes(Carbon::parse($candidateSla->sla_time_out));

                $isolationScore = $this->getIsolationScore($candidateSla, $sortedSlas);

                $viableCandidates[] = [
                    'sla' => $candidateSla,
                    'duration' => $candidateDuration,
                    'isolation_score' => $isolationScore,
                    'flight_no' => $candidateSla->flight_no // Add this for debugging
                ];

                Log::debug("Viable candidate found: " . $candidateSla->flight_no .
                    " | Duration: " . $candidateDuration .
                    " | Isolation: " . $isolationScore);
            }
        }

        Log::debug("Total viable candidates: " . count($viableCandidates));

        if (empty($viableCandidates)) {
            return ['success' => false];
        }

        // FIXED: Use the $strategy parameter instead of hardcoded default
        $bestCandidate = $this->selectBestCandidate($viableCandidates, $strategy);
        // dd($bestCandidate);
        // Create variables for the keys to pass by reference
        $existingRowNumbers = $allRows->keys()->toArray();

        // Find a new row for the best candidate
        $newRow = $this->findAvailableRowForSequence(
            $bestCandidate['sla'],
            $originalRowNumber,
            $allRows,
            5,
            $existingRowNumbers,
            $existingRowNumbers
        );

        // Perform the reassignment
        $slaToReassign = $bestCandidate['sla'];
        $slaToReassign->row = $newRow;
        $slaToReassign->save();

        // Update the internal collection
        $allRows[$newRow] = $allRows[$newRow] ?? collect();
        $allRows[$newRow]->push($slaToReassign);

        $reassignmentData = [
            'from_row' => $originalRowNumber,
            'to_row' => $newRow,
            'sla_id' => $slaToReassign->id,
            'time_in' => $slaToReassign->sla_time_in,
            'time_out' => $slaToReassign->sla_time_out,
            'duration' => $bestCandidate['duration'],
            'terminal' => $slaToReassign->terminal_name
        ];

        return ['success' => true, 'data' => $reassignmentData];
    }

    /**
     * Calculate minimum work before break - simple formula
     */
    private function calculateDynamicMinWorkTime($totalDutyMinutes, $maxContinuousWork): int
    {
        // If total duty is less than max continuous work, no break needed
        if ($totalDutyMinutes <= $maxContinuousWork) {
            return $totalDutyMinutes; // No break required
        }
        // Simple formula: total time - maximum continuous work = time before break
        $timeBeforeBreak = $totalDutyMinutes - $maxContinuousWork;
        // Ensure minimum 2 hours and don't exceed max continuous work
        $timeBeforeBreak = max(120, min($maxContinuousWork, $timeBeforeBreak));
        // Log::debug("Simple min work calculation", [
        //     'total_duty' => $totalDutyMinutes,
        //     'max_continuous' => $maxContinuousWork,
        //     'time_before_break' => $timeBeforeBreak
        // ]);

        return (int) $timeBeforeBreak;
    }

    private function calculateGapImpact($slaToRemove, $slasInRow): int
    {
        $sorted = $slasInRow->sortBy('sla_time_in')->values();
        $index = $sorted->search(fn($s) => $s->id === $slaToRemove->id);

        if ($index === false) return 0;

        $prev = $index > 0 ? $sorted[$index - 1] : null;
        $next = $index < $sorted->count() - 1 ? $sorted[$index + 1] : null;

        if (!$prev || !$next) return 0;

        $newGap = Carbon::parse($prev->sla_time_out)->diffInMinutes(Carbon::parse($next->sla_time_in));
        return $newGap;
    }


    /**
     * Calculates the time gap between two SLAs.
     */
    private function calculateGap($currentSla, $nextSla): int
    {
        $gap = Carbon::parse($currentSla->sla_time_out)->diffInMinutes(Carbon::parse($nextSla->sla_time_in));
        return max($gap, 0); // Ensure gap is never negative
    }

    /**
     * Fetches the required gap (break + travel time) between two terminals.
     */
    private function getRequiredGap($currentTerminal, $nextTerminal, $airportId, $rosterSetting): int
    {
        $break_time = $rosterSetting->break_time ?? 0;
        $breakTimeRequired = $break_time - 5;
        if ($currentTerminal === $nextTerminal) {
            return $breakTimeRequired; // Minimum break time
        }

        $distance = TerminalDistance::where('airport_id', $airportId)
            ->where('terminal_from', $currentTerminal)
            ->where('terminal_to', $nextTerminal)
            ->value('distance');

        return $distance + $breakTimeRequired; // Travel time + break time
    }

    /**
     * Builds the data structure for an unfixable row.
     */
    private function buildUnfixableRowData($rowNumber, $slas)
    {
        return [
            'row' => $rowNumber,
            'total_minutes' => $slas->sum(function ($sla) {
                return Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out));
            }),
            'slas' => $slas->map(function ($sla) {
                return [
                    'id' => $sla->id,
                    'time_in' => $sla->sla_time_in,
                    'time_out' => $sla->sla_time_out,
                    'duration' => Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out)),
                    'terminal' => $sla->terminal_name
                ];
            })->sortBy('duration')->values()->toArray()
        ];
    }

    /**
     * Builds the final JSON response.
     */
    private function buildSuccessResponse($reassigned, $unfixableRows)
    {
        $totalReassigned = count($reassigned);
        $message = $totalReassigned > 0 ? 'Successfully reassigned SLAs to create breaks.' : 'No SLAs needed reassignment.';

        return response()->json([
            'success' => true,
            'reassigned_slas' => $reassigned,
            'unfixable_rows' => $unfixableRows,
            'total_reassigned' => $totalReassigned,
            'total_unfixable' => count($unfixableRows),
            'message' => $message
        ]);
    }
    // public function makingBreakTime($airportId, $date, $department)
    // {
    //     // Log::info("Starting makingBreakTime for Airport ID: $airportId on Date: $date");

    //     $allSLAs = StaffSequence::with('slaService.airlineSla')
    //         ->where('completed_row', false)
    //         ->when($department, function ($query) use ($department) {
    //             $query->whereHas('slaService.airlineSla', function ($q) use ($department) {
    //                 $q->whereIn('service_id', $department);
    //             });
    //         })
    //         ->whereNotNull('row')
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotIn('row', [498])
    //         ->orderBy('row')
    //         ->orderBy('sla_time_in')
    //         ->get();

    //     // Log::info("Total SLAs fetched: " . $allSLAs->count());

    //     $rows = $allSLAs->groupBy('row');

    //     $reassigned = [];
    //     $unfixableRows = [];

    //     foreach ($rows as $row => $slas) {
    //         $slas = $slas->sortBy('sla_time_in')->unique(function ($s) {
    //             return $s->sla_time_in . '-' . $s->sla_time_out . '-' . $s->terminal_name;
    //         })->values();

    //         $totalMinutes = $slas->sum(
    //             fn($sla) =>
    //             Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out))
    //         );

    //         // Log::info("Row $row has total duty time of $totalMinutes minutes.");

    //         if ($totalMinutes < 360) {
    //             // Log::info("Row $row skipped due to total duty < 6 hours.");
    //             continue;
    //         }

    //         $hasValidBreak = false;
    //         $continuousWork = 0;

    //         foreach ($slas as $i => $sla) {
    //             $duration = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out));
    //             $continuousWork += $duration;

    //             if ($i < count($slas) - 1) {
    //                 $nextSla = $slas[$i + 1];
    //                 $gap = Carbon::parse($slas[$i + 1]->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out));
    //                 if ($gap < 0) $gap = 0;
    //                 $currentTerminal = $sla->terminal_name;
    //                 $nextTerminal = $nextSla->terminal_name;

    //                 $distance = TerminalDistance::where('airport_id', $airportId)
    //                     ->where('terminal_from', $currentTerminal)
    //                     ->where('terminal_to', $nextTerminal)
    //                     ->value('distance');

    //                 $minimumGap = $distance + 25;

    //                 $requiredGap = ($currentTerminal === $nextTerminal) ? 25 : $minimumGap;

    //                 // Log::info("SLA {$sla->id} to SLA {$nextSla->id} gap: $gap mins (Required: $requiredGap)");
    //                 // Log::info("Sorted SLAs for row {$row}", $slas->map(fn($s) => [
    //                 //     'id' => $s->id,
    //                 //     'in' => $s->sla_time_in,
    //                 //     'out' => $s->sla_time_out,
    //                 // ])->toArray());

    //                 if ($gap < $requiredGap) {
    //                     $continuousWork += $gap;
    //                     continue;
    //                 }

    //                 if (
    //                     $continuousWork <= 360 ||
    //                     ($continuousWork >= 360 && ($continuousWork - $duration) <= 360)
    //                 ) {
    //                     $hasValidBreak = true;
    //                     // Log::info("Row $row has valid break after SLA {$sla->id}");
    //                     break;
    //                 }
    //             }
    //         }

    //         if (!$hasValidBreak) {
    //             // Log::info("Row $row has NO valid break. Trying reassignment...");

    //             $bestCandidate = null;

    //             foreach ($slas as $candidate) {
    //                 $testSLAs = $slas->reject(fn($s) => $s->id === $candidate->id)->values();

    //                 // Build and merge intervals (only once here)
    //                 $intervals = $testSLAs->map(function ($s) {
    //                     return [
    //                         Carbon::parse($s->sla_time_in),
    //                         Carbon::parse($s->sla_time_out),
    //                     ];
    //                 })->toArray();

    //                 usort($intervals, fn($a, $b) => $a[0]->lt($b[0]) ? -1 : 1);

    //                 $merged = [];
    //                 foreach ($intervals as $interval) {
    //                     if (empty($merged)) {
    //                         $merged[] = $interval;
    //                     } else {
    //                         $last = &$merged[count($merged) - 1];
    //                         if ($interval[0]->lte($last[1])) {
    //                             $last[1] = max($last[1], $interval[1]);
    //                         } else {
    //                             $merged[] = $interval;
    //                         }
    //                     }
    //                 }

    //                 $newContinuousWork = collect($merged)->sum(fn($pair) => $pair[0]->diffInMinutes($pair[1]));
    //                 $createsBreak = false;

    //                 for ($i = 0; $i < count($testSLAs) - 1; $i++) {
    //                     $sla = $testSLAs[$i];
    //                     $nextSla = $testSLAs[$i + 1];

    //                     $gap = Carbon::parse($sla->sla_time_out)->diffInMinutes(Carbon::parse($nextSla->sla_time_in));
    //                     $currentTerminal = $sla->terminal_name;
    //                     $nextTerminal = $nextSla->terminal_name;

    //                     $distance = TerminalDistance::where('airport_id', $airportId)
    //                         ->where('terminal_from', $currentTerminal)
    //                         ->where('terminal_to', $nextTerminal)
    //                         ->value('distance');

    //                     $minimumGap = $distance + 25;
    //                     $requiredGap = ($currentTerminal === $nextTerminal) ? 25 : $minimumGap;

    //                     // Log::info("Test SLA {$sla->id} to {$nextSla->id} gap: $gap (Required: $requiredGap)");

    //                     if ($gap >= $requiredGap) {
    //                         if ($newContinuousWork >= 360) {
    //                             $createsBreak = true;
    //                             break;
    //                         }
    //                     }
    //                 }

    //                 if ($createsBreak) {
    //                     $candidateDuration = Carbon::parse($candidate->sla_time_in)->diffInMinutes(Carbon::parse($candidate->sla_time_out));
    //                     if (!$bestCandidate || $candidateDuration < $bestCandidate['duration']) {
    //                         $bestCandidate = [
    //                             'sla' => $candidate,
    //                             'duration' => $candidateDuration,
    //                             'creates_break' => true
    //                         ];
    //                     }
    //                 }
    //             }

    //             if ($bestCandidate && $bestCandidate['creates_break']) {
    //                 $sla = $bestCandidate['sla'];

    //                 $Allrows = StaffSequence::whereNotNull('row')
    //                     ->where('airport_id', $airportId)
    //                     ->whereDate('date', $date)
    //                     ->orderBy('row')
    //                     ->orderBy('sla_time_in')
    //                     ->get()
    //                     ->groupBy('row');

    //                 // Get all existing rows
    //                 $existingRows = $Allrows->keys()->toArray();

    //                 // Global set of all row numbers used
    //                 $allExistingRows = $existingRows;

    //                 $newRow = $this->findAvailableRowForSequence(
    //                     $sla,
    //                     $row,
    //                     $rows, // Pass all rows instead of shift-specific rows
    //                     5, // 5 minutes of allowable overlap
    //                     $existingRows,
    //                     $allExistingRows
    //                 );

    //                 // Update the SLA with the new row assignment
    //                 $sla->row = $newRow;
    //                 $sla->save();

    //                 // Log::info("Reassigned SLA {$sla->id} from row $row to row $newRow. Duration: {$bestCandidate['duration']}");

    //                 // Update internal structure so future iterations see this new assignment
    //                 $rows[$newRow] = $rows[$newRow] ?? collect();
    //                 $rows[$newRow]->push($sla);

    //                 $reassigned[] = [
    //                     'from_row' => $row,
    //                     'to_row' => $newRow,
    //                     'sla_id' => $sla->id,
    //                     'time_in' => $sla->sla_time_in,
    //                     'time_out' => $sla->sla_time_out,
    //                     'duration' => $bestCandidate['duration'],
    //                     'terminal' => $sla->terminal_name
    //                 ];
    //             } else {
    //                 // Log::warning("Unable to fix break for row $row.");

    //                 $unfixableRows[] = [
    //                     'row' => $row,
    //                     'total_minutes' => $totalMinutes,
    //                     'slas' => $slas->map(function ($sla) {
    //                         return [
    //                             'id' => $sla->id,
    //                             'time_in' => $sla->sla_time_in,
    //                             'time_out' => $sla->sla_time_out,
    //                             'duration' => Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out)),
    //                             'terminal' => $sla->terminal_name
    //                         ];
    //                     })->sortBy('duration')->values()->toArray()
    //                 ];
    //             }
    //         }
    //     }

    //     // Log::info("Completed break assignment. Total reassigned: " . count($reassigned) . ", Unfixable: " . count($unfixableRows));

    //     return response()->json([
    //         'success' => true,
    //         'reassigned_slas' => $reassigned,
    //         'unfixable_rows' => $unfixableRows,
    //         'total_reassigned' => count($reassigned),
    //         'total_unfixable' => count($unfixableRows),
    //         'message' => count($reassigned) ? 'Successfully reassigned SLAs to create breaks' : 'No SLAs needed reassignment'
    //     ]);
    // }
    public function makingBreakTime1($airportId, $date, $department)
    {
        // Log::info("Starting makingBreakTime for Airport ID: $airportId on Date: $date");

        $allSLAs = StaffSequence::with('slaService.airlineSla')
            ->where('completed_row', false)
            ->when($department, function ($query) use ($department) {
                $query->whereHas('slaService.airlineSla', function ($q) use ($department) {
                    $q->whereIn('service_id', $department);
                });
            })
            ->whereNotNull('row')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            // ->whereHas('shift', function ($query) {
            //     $query->where('shift_name', '!=', 'Temp_shift');
            // })
            ->whereNotIn('row', [498])
            ->orderBy('row')
            ->orderBy('sla_time_in')
            ->get();

        // Log::info("Total SLAs fetched: " . $allSLAs->count());

        $rows = $allSLAs->groupBy('row');

        $reassigned = [];
        $unfixableRows = [];

        // foreach ($rows as $shiftId => $shiftRows) {
        //     $shift = Shift::find($shiftId);
        //     if (!$shift) {
        //         // Log::warning("Shift ID $shiftId not found.");
        //         continue;
        //     }

        // Log::info("Processing Shift ID: $shiftId");

        foreach ($rows as $row => $slas) {
            $slas = $slas->sortBy('sla_time_in')->unique(function ($s) {
                return $s->sla_time_in . '-' . $s->sla_time_out . '-' . $s->terminal_name;
            })->values();
            $totalMinutes = $slas->sum(
                fn($sla) =>
                Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out))
            );

            // Log::info("Row $row has total duty time of $totalMinutes minutes.");

            if ($totalMinutes < 360) {
                // Log::info("Row $row skipped due to total duty < 6 hours.");
                continue;
            }

            $hasValidBreak = false;
            $continuousWork = 0;

            foreach ($slas as $i => $sla) {
                $duration = Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out));
                $continuousWork += $duration;

                if ($i < count($slas) - 1) {
                    $nextSla = $slas[$i + 1];
                    $gap = Carbon::parse($slas[$i + 1]->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out));
                    if ($gap < 0) $gap = 0;
                    $currentTerminal = $sla->terminal_name;
                    $nextTerminal = $nextSla->terminal_name;

                    $distance = TerminalDistance::where('airport_id', $airportId)
                        ->where('terminal_from', $currentTerminal)
                        ->where('terminal_to', $nextTerminal)
                        ->value('distance');

                    $minimumGap = $distance + 25;

                    $requiredGap = ($currentTerminal === $nextTerminal) ? 25 : $minimumGap;

                    // Log::info("SLA {$sla->id} to SLA {$nextSla->id} gap: $gap mins (Required: $requiredGap)");
                    // Log::info("Sorted SLAs for row {$row}", $slas->map(fn($s) => [
                    //     'id' => $s->id,
                    //     'in' => $s->sla_time_in,
                    //     'out' => $s->sla_time_out,
                    // ])->toArray());
                    if ($gap < $requiredGap) {
                        $continuousWork += $gap;
                        continue;
                    }

                    if (
                        $continuousWork <= 360 ||
                        ($continuousWork >= 360 && ($continuousWork - $duration) <= 360)
                    ) {
                        $hasValidBreak = true;
                        // Log::info("Row $row has valid break after SLA {$sla->id}");
                        break;
                    }
                }
            }

            if (!$hasValidBreak) {
                // Log::info("Row $row has NO valid break. Trying reassignment...");

                $bestCandidate = null;

                foreach ($slas as $candidate) {
                    $testSLAs = $slas->reject(fn($s) => $s->id === $candidate->id)->values();

                    // Build and merge intervals (only once here)
                    $intervals = $testSLAs->map(function ($s) {
                        return [
                            Carbon::parse($s->sla_time_in),
                            Carbon::parse($s->sla_time_out),
                        ];
                    })->toArray();

                    usort($intervals, fn($a, $b) => $a[0]->lt($b[0]) ? -1 : 1);

                    $merged = [];
                    foreach ($intervals as $interval) {
                        if (empty($merged)) {
                            $merged[] = $interval;
                        } else {
                            $last = &$merged[count($merged) - 1];
                            if ($interval[0]->lte($last[1])) {
                                $last[1] = max($last[1], $interval[1]);
                            } else {
                                $merged[] = $interval;
                            }
                        }
                    }

                    $newContinuousWork = collect($merged)->sum(fn($pair) => $pair[0]->diffInMinutes($pair[1]));
                    $createsBreak = false;

                    for ($i = 0; $i < count($testSLAs) - 1; $i++) {
                        $sla = $testSLAs[$i];
                        $nextSla = $testSLAs[$i + 1];

                        $gap = Carbon::parse($sla->sla_time_out)->diffInMinutes(Carbon::parse($nextSla->sla_time_in));
                        $currentTerminal = $sla->terminal_name;
                        $nextTerminal = $nextSla->terminal_name;


                        $distance = TerminalDistance::where('airport_id', $airportId)
                            ->where('terminal_from', $currentTerminal)
                            ->where('terminal_to', $nextTerminal)
                            ->value('distance');

                        $minimumGap = $distance + 25;
                        $requiredGap = ($currentTerminal === $nextTerminal) ? 25 : $minimumGap;

                        // Log::info("Test SLA {$sla->id} to {$nextSla->id} gap: $gap (Required: $requiredGap)");

                        if ($gap >= $requiredGap) {
                            if ($newContinuousWork >= 360) {
                                $createsBreak = true;
                                break;
                            }
                        }
                    }

                    if ($createsBreak) {
                        $candidateDuration = Carbon::parse($candidate->sla_time_in)->diffInMinutes(Carbon::parse($candidate->sla_time_out));
                        if (!$bestCandidate || $candidateDuration < $bestCandidate['duration']) {
                            $bestCandidate = [
                                'sla' => $candidate,
                                'duration' => $candidateDuration,
                                'creates_break' => true
                            ];
                        }
                    }
                }

                if ($bestCandidate && $bestCandidate['creates_break']) {
                    $sla = $bestCandidate['sla'];

                    $Allrows = StaffSequence::whereNotNull('row')
                        ->where('airport_id', $airportId)
                        ->whereDate('date', $date)
                        ->orderBy('row')
                        ->orderBy('sla_time_in')
                        ->get()
                        ->groupBy('row');
                    // Prepare current shift's rows and their SLAs
                    // $rowsInShift = $slas->map(fn($group) => $group->sortBy('sla_time_in')->values());

                    // Flatten to get all rows used in this shift
                    $existingRowsInShift = $Allrows->keys()->toArray();

                    // Global set of all row numbers used (you can optionally make this a class property to persist across shifts)
                    $allExistingRows = $existingRowsInShift;

                    $newRow = $this->findAvailableRowForSequence(
                        $sla,
                        $row,
                        $Allrows,
                        5, // 5 minutes of allowable overlap
                        $existingRowsInShift,
                        $allExistingRows
                    );

                    // Update the SLA with the new row assignment
                    $sla->row = $newRow;
                    $sla->save();

                    // Log::info("Reassigned SLA {$sla->id} from row $row to row $newRow. Duration: {$bestCandidate['duration']}");

                    // Update internal structure so future iterations see this new assignment
                    $shiftRows[$newRow] = $shiftRows[$newRow] ?? collect();
                    $shiftRows[$newRow]->push($sla);

                    $reassigned[] = [
                        'from_row' => $row,
                        'to_row' => $newRow,
                        'sla_id' => $sla->id,
                        'time_in' => $sla->sla_time_in,
                        'time_out' => $sla->sla_time_out,
                        'duration' => $bestCandidate['duration'],
                        'terminal' => $sla->terminal_name
                    ];
                } else {
                    // Log::warning("Unable to fix break for row $row.");

                    $unfixableRows[] = [
                        'row' => $row,
                        // 'shift_id' => $shiftId,
                        'total_minutes' => $totalMinutes,
                        'slas' => $slas->map(function ($sla) {
                            return [
                                'id' => $sla->id,
                                'time_in' => $sla->sla_time_in,
                                'time_out' => $sla->sla_time_out,
                                'duration' => Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out)),
                                'terminal' => $sla->terminal_name
                            ];
                        })->sortBy('duration')->values()->toArray()
                    ];
                }
            }
        }
        // }

        // Log::info("Completed break assignment. Total reassigned: " . count($reassigned) . ", Unfixable: " . count($unfixableRows));

        return response()->json([
            'success' => true,
            'reassigned_slas' => $reassigned,
            'unfixable_rows' => $unfixableRows,
            'total_reassigned' => count($reassigned),
            'total_unfixable' => count($unfixableRows),
            'message' => count($reassigned) ? 'Successfully reassigned SLAs to create breaks' : 'No SLAs needed reassignment'
        ]);
    }

    // public function ShiftEmployee($airportId, $date, $excludedDepartment, $group_id)
    // {
    //     $excludedNames = ['Ammar Ahmad', 'Ejaz Khan', 'Waqar Ahmad'];

    //     $rawRows = StaffSequence::with(['slaService.airlineSla'])
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotNull('sla_id')
    //         ->whereNotNull('row')
    //         ->whereNotIn('row', [498])
    //         ->get();

    //     $assignedEmpIds = [];

    //     if ($rawRows->contains(function ($row) {
    //         return !is_null($row->employee_id);
    //     })) {
    //         $assignedEmpIds = RosterServiceClient::where('date', $date)
    //             ->where('airport_id', $airportId)
    //             ->whereNotNull('employee_id')
    //             ->pluck('employee_id')
    //             ->unique()
    //             ->values()
    //             ->toArray();
    //     }
    //     $dateObj = Carbon::parse($date);

    //     $shiftEmployee = Employee::with(['staffAirlineServices', 'approvedLeaves', 'notAvailable', 'offDays'])
    //         ->where('airport_id', $airportId)
    //         ->where('is_active', 1)
    //         ->whereIn('department_id', $excludedDepartment)
    //         ->when($group_id, function ($query) use ($group_id) {
    //             return $query->whereIn('department_id', $group_id);
    //         })
    //         ->whereNotIn('name', $excludedNames)
    //         ->whereNotIn('id', $assignedEmpIds)
    //         ->get()->filter(function ($employee) use ($dateObj) {
    //             return !(
    //                 // Leave check
    //                 $employee->approvedLeaves->filter(function ($leave) use ($dateObj) {
    //                     $startDate = \Carbon\Carbon::parse($leave->start_date);
    //                     $endDate = \Carbon\Carbon::parse($leave->end_date);
    //                     return $dateObj->between($startDate, $endDate);
    //                 })->isNotEmpty()
    //                 // Day off
    //                 || in_array($dateObj->format('l'), $employee->offDays->off_days ?? [])
    //             );
    //         });

    //     $shifts = Shift::where('status', 'active')->get();
    //     if ($shifts->isEmpty()) return;
    //     $shiftCount = $shifts->count();
    //     $row = StaffSequence::where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotIn('row', [498])
    //         ->max('row');
    //     $data = [];
    //     foreach ($shiftEmployee as $index => $employee) {
    //         $shift = $employee->shift ?? null;
    //         if (!$shift) {
    //             $shift = $shifts[$index % $shiftCount];
    //         }

    //         $startTime = Carbon::parse($shift->start_time);
    //         $endTime = Carbon::parse($shift->end_time);

    //         // If end time is less than or equal to start time, it means the shift crosses midnight
    //         if ($endTime->lessThanOrEqualTo($startTime)) {
    //             // First part: from start_time to 23:59:59 on $date
    //             $row++;
    //             $exists = StaffSequence::where('employee_id', $employee->id)
    //                 ->where('airport_id', $airportId)
    //                 ->whereDate('date', $date)
    //                 ->where('shift_type', true)
    //                 ->exists();

    //             if (!$exists) {
    //                 $data[] = [
    //                     'employee_id' => $employee->id,
    //                     'shift_name'  => $shift->shift_name,
    //                     'sla_time_in' => Carbon::parse($date . ' ' . $shift->start_time)->format('Y-m-d H:i:s'),
    //                     'sla_time_out' => Carbon::parse($date . ' 23:59:59')->format('Y-m-d H:i:s'),
    //                     'airport_id'  => $airportId,
    //                     'date'        => $date,
    //                     'shift_type'  => true,
    //                     'row'         => $row,
    //                     'is_active'   => 1,
    //                     'created_at'  => now(),
    //                     'updated_at'  => now(),
    //                 ];
    //             }

    //             // Second part: from 00:00:00 to end_time on next day
    //             $nextDate = Carbon::parse($date)->addDay()->toDateString();
    //             $row++;
    //             $existsNext = StaffSequence::where('employee_id', $employee->id)
    //                 ->where('airport_id', $airportId)
    //                 ->whereDate('date', $nextDate)
    //                 ->where('shift_type', true)
    //                 ->exists();

    //             if (!$existsNext) {
    //                 $data[] = [
    //                     'employee_id' => $employee->id,
    //                     'shift_name'  => $shift->shift_name,
    //                     'sla_time_in' => Carbon::parse($nextDate . ' 00:00:00')->format('Y-m-d H:i:s'),
    //                     'sla_time_out' => Carbon::parse($nextDate . ' ' . $shift->end_time)->format('Y-m-d H:i:s'),
    //                     'airport_id'  => $airportId,
    //                     'date'        => $nextDate,
    //                     'shift_type'  => true,
    //                     'row'         => $row,
    //                     'is_active'   => 1,
    //                     'created_at'  => now(),
    //                     'updated_at'  => now(),
    //                 ];
    //             }
    //         } else {
    //             $row++;
    //             $exists = StaffSequence::where('employee_id', $employee->id)
    //                 ->where('airport_id', $airportId)
    //                 ->whereDate('date', $date)
    //                 ->where('shift_type', true)
    //                 ->exists();

    //             if ($exists) {
    //                 continue;
    //             }

    //             $data[] = [
    //                 'employee_id' => $employee->id,
    //                 'shift_name'  => $shift->shift_name,
    //                 'sla_time_in' => Carbon::parse($date . ' ' . $shift->start_time)->format('Y-m-d H:i:s'),
    //                 'sla_time_out' => Carbon::parse($date . ' ' . $shift->end_time)->format('Y-m-d H:i:s'),
    //                 'airport_id'  => $airportId,
    //                 'date'        => $date,
    //                 'shift_type'  => true,
    //                 'row'         => $row,
    //                 'is_active'   => 1,
    //                 'created_at'  => now(),
    //                 'updated_at'  => now(),
    //             ];
    //         }
    //     }
    //     if (!empty($data)) {
    //         StaffSequence::insert($data);
    //     }
    // }

    // public function assigningToEmployee(Request $request)
    // {
    //     $request->validate([
    //         'date' => 'required',
    //         'airport_id' => 'required|exists:airports,id',
    //     ]);

    //     $group_id = $request->group_id;
    //     $airportId = $request->get('airport_id');
    //     $date = Carbon::parse($request->get('date'))->toDateString();
    //     $rosterSetting = RosterSetting::where('airport_id', $airportId)->first();

    //     $rawRows = StaffSequence::with(['slaService.airlineSla'])
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotNull('sla_id')
    //         ->whereNotNull('row')
    //         ->whereNotIn('row', [498])
    //         ->get();

    //     $assignedEmpIds = [];

    //     if ($rawRows->contains(function ($row) {
    //         return !is_null($row->employee_id);
    //     })) {
    //         $assignedEmpIds = RosterServiceClient::where('date', $date)
    //             ->where('airport_id', $airportId)
    //             ->whereNotNull('employee_id')
    //             ->pluck('employee_id')
    //             ->unique()
    //             ->values()
    //             ->toArray();
    //     }
    //     $groupedRows = $rawRows->whereNull('employee_id')->groupBy('row');


    //     $excludedServices = json_decode($rosterSetting->shift_department, true) ?? [];
    //     $excludedDepartment = $excludedServices;
    //     // $shiftEmployee = $this->ShiftEmployee($airportId, $date, $excludedDepartment, $group_id);


    //     $excludedNames = ['Ammar Ahmad', 'Ejaz Khan', 'Waqar Ahmad'];
    //     $dateObj = Carbon::parse($date);

    //     $employeeTypes = [
    //         'Full Time (F)' => Employee::with(['staffAirlineServices', 'approvedLeaves', 'notAvailable', 'offDays'])
    //             ->where('airport_id', $airportId)
    //             ->where('work_type', 'full_time')
    //             ->where('is_active', 1)
    //             ->whereNotIn('department_id', $excludedDepartment)
    //             ->when($request->group_id, function ($query) use ($request) {
    //                 return $query->whereIn('department_id', $request->group_id);
    //             })
    //             ->whereNotIn('name', $excludedNames)
    //             ->whereNotIn('id', $assignedEmpIds)
    //             ->get()->filter(function ($employee) use ($dateObj) {
    //                 return !(
    //                     // Leave check
    //                     $employee->approvedLeaves->filter(function ($leave) use ($dateObj) {
    //                         $startDate = \Carbon\Carbon::parse($leave->start_date);
    //                         $endDate = \Carbon\Carbon::parse($leave->end_date);
    //                         return $dateObj->between($startDate, $endDate);
    //                     })->isNotEmpty()
    //                     // Not available check
    //                     || $employee->notAvailable->where('date', $dateObj->toDateString())->isNotEmpty()
    //                     // Day off check (assuming offDays stores an array like ["Monday", "Tuesday"])
    //                     || in_array($dateObj->format('l'), $employee->offDays->off_days ?? [])
    //                 );
    //             }),

    //         'Part Time (P)' => Employee::with(['staffAirlineServices', 'approvedLeaves', 'notAvailable', 'offDays'])
    //             ->where('airport_id', $airportId)
    //             ->where('work_type', 'part_time')
    //             ->where('is_active', 1)
    //             ->whereNotIn('department_id', $excludedDepartment)
    //             ->when($request->group_id, function ($query) use ($request) {
    //                 return $query->whereIn('department_id', $request->group_id);
    //             })
    //             ->whereNotIn('name', $excludedNames)
    //             ->whereNotIn('id', $assignedEmpIds)
    //             ->get()->filter(function ($employee) use ($dateObj) {
    //                 return !(
    //                     // Leave check
    //                     $employee->approvedLeaves->filter(function ($leave) use ($dateObj) {
    //                         $startDate = \Carbon\Carbon::parse($leave->start_date);
    //                         $endDate = \Carbon\Carbon::parse($leave->end_date);
    //                         return $dateObj->between($startDate, $endDate);
    //                     })->isNotEmpty()
    //                     // Not available check
    //                     || $employee->notAvailable->where('date', $dateObj->toDateString())->isNotEmpty()
    //                     // Day off check (assuming offDays stores an array like ["Monday", "Tuesday"])
    //                     || in_array($dateObj->format('l'), $employee->offDays->off_days ?? [])
    //                 );
    //             }),

    //         'Mini Jobber (M)' => Employee::with(['staffAirlineServices', 'approvedLeaves', 'notAvailable', 'offDays'])
    //             ->where('airport_id', $airportId)
    //             ->where('work_type', 'mini_jobber')
    //             ->where('is_active', 1)
    //             ->whereNotIn('department_id', $excludedDepartment)
    //             ->when($request->group_id, function ($query) use ($request) {
    //                 return $query->whereIn('department_id', $request->group_id);
    //             })
    //             ->whereNotIn('name', $excludedNames)
    //             ->whereNotIn('id', $assignedEmpIds)
    //             ->get()->filter(function ($employee) use ($dateObj) {
    //                 return !(
    //                     // Leave check
    //                     $employee->approvedLeaves->filter(function ($leave) use ($dateObj) {
    //                         $startDate = \Carbon\Carbon::parse($leave->start_date);
    //                         $endDate = \Carbon\Carbon::parse($leave->end_date);
    //                         return $dateObj->between($startDate, $endDate);
    //                     })->isNotEmpty()
    //                     // Not available check
    //                     || $employee->notAvailable->where('date', $dateObj->toDateString())->isNotEmpty()
    //                     // Day off check (assuming offDays stores an array like ["Monday", "Tuesday"])
    //                     || in_array($dateObj->format('l'), $employee->offDays->off_days ?? [])
    //                 );
    //             }),

    //         'Student (S)' => Employee::with(['staffAirlineServices', 'approvedLeaves', 'notAvailable', 'offDays'])
    //             ->where('airport_id', $airportId)
    //             ->where('work_type', 'student')
    //             ->where('is_active', 1)
    //             ->whereNotIn('department_id', $excludedDepartment)
    //             ->when($request->group_id, function ($query) use ($request) {
    //                 return $query->whereIn('department_id', $request->group_id);
    //             })
    //             ->whereNotIn('name', $excludedNames)
    //             ->whereNotIn('id', $assignedEmpIds)
    //             ->get()->filter(function ($employee) use ($dateObj) {
    //                 return !(
    //                     // Leave check
    //                     $employee->approvedLeaves->filter(function ($leave) use ($dateObj) {
    //                         $startDate = \Carbon\Carbon::parse($leave->start_date);
    //                         $endDate = \Carbon\Carbon::parse($leave->end_date);
    //                         return $dateObj->between($startDate, $endDate);
    //                     })->isNotEmpty()
    //                     // Not available check
    //                     || $employee->notAvailable->where('date', $dateObj->toDateString())->isNotEmpty()
    //                     // Day off check (assuming offDays stores an array like ["Monday", "Tuesday"])
    //                     || in_array($dateObj->format('l'), $employee->offDays->off_days ?? [])
    //                 );
    //             }),
    //     ];
    //     $assignments = [];
    //     $unassignedRows = [];
    //     $rowMessage = [];
    //     foreach ($groupedRows as $row => $rowGroup) {
    //         $totalHours = $rowGroup->first()->total_hours;
    //         $assigned = false;

    //         $requiredServices = $rowGroup->map(function ($sequence) {
    //             return [
    //                 'airline_id' => $sequence->slaService->airlineSla->airline_id,
    //                 'airline_name' => $sequence->slaService->airlineSla->airline->iata ?? null,
    //                 'service_id' => $sequence->slaService->airlineSla->service_id,
    //                 'service_name' => $sequence->slaService->airlineSla->services->abbr ?? null
    //             ];
    //         })->unique();

    //         $typesToTry = $totalHours > 6
    //             ? ['Full Time (F)', 'Part Time (P)', 'Mini Jobber (M)', 'Student (S)']
    //             : ['Full Time (F)', 'Part Time (P)', 'Mini Jobber (M)', 'Student (S)'];
    //         foreach ($typesToTry as $type) {
    //             $eligibleEmployees = $employeeTypes[$type];

    //             $availableEmployees = $eligibleEmployees->filter(function ($employee) use ($date) {
    //                 foreach ($employee->notAvailable as $na) {
    //                     if (!empty($na->from_date_time) && !empty($na->to_date_time)) {
    //                         if (
    //                             Carbon::parse($date)->between(
    //                                 Carbon::parse($na->from_date_time),
    //                                 Carbon::parse($na->to_date_time)
    //                             )
    //                         ) {
    //                             return false;
    //                         }
    //                     }
    //                     if (!empty($na->days) && !empty($na->from) && !empty($na->to)) {
    //                         $currentDay = strtolower(Carbon::parse($date)->format('l'));
    //                         if (strtolower($na->days) === $currentDay) {
    //                             return false;
    //                         }
    //                     }
    //                 }
    //                 return true;
    //             });
    //             $availableEmployees = $availableEmployees->filter(function ($employee) {
    //                 return is_null($employee->shift_id);
    //             });

    //             // $data = $eligibleEmployees->filter(function ($employee) {
    //             //     return !is_null($employee->shift_id);
    //             // })
    //             // ->map(function ($employee) use ($date, $airportId) {
    //             //     $shift = $employee->shift;

    //             //     $row = StaffSequence::where('airport_id', $airportId)
    //             //         ->whereDate('date', $date)
    //             //         ->whereNotIn('row', [498])
    //             //         ->max('row');
    //             //     $row = $row ? $row + 1 : 1;

    //             //     // Check if already exists
    //             //     $exists = StaffSequence::where('employee_id', $employee->id)
    //             //         ->where('airport_id', $airportId)
    //             //         ->whereDate('date', $date)
    //             //         ->where('shift_type', true)
    //             //         ->exists();

    //             //     if ($exists) {
    //             //         return null; // skip, don’t insert duplicate
    //             //     }

    //             //     return [
    //             //         'employee_id' => $employee->id,
    //             //         'shift_name'  => $shift->shift_name,
    //             //         'sla_time_in' => Carbon::parse($date . ' ' . $shift->start_time)->format('Y-m-d H:i:s'),
    //             //         'sla_time_out'=> Carbon::parse($date . ' ' . $shift->end_time)->format('Y-m-d H:i:s'),
    //             //         'airport_id'  => $airportId,
    //             //         'date'        => $date,
    //             //         'shift_type'  => true,
    //             //         'row'         => $row,
    //             //         'is_active'   => 1,
    //             //         'created_at'  => now(),
    //             //         'updated_at'  => now(),
    //             //     ];
    //             // })
    //             // ->filter()
    //             // ->toArray();

    //             // if (!empty($data)) {
    //             //     StaffSequence::insert($data);
    //             // }

    //             $filtered = $availableEmployees->filter(function ($employee) use ($requiredServices, $airportId) {
    //                 foreach ($requiredServices as $service) {
    //                     $match = $employee->staffAirlineServices
    //                         ->where('airport_id', $airportId)
    //                         ->where('airline_id', $service['airline_id'])
    //                         ->where('service_id', $service['service_id'])
    //                         ->isNotEmpty();
    //                     if (!$match) {
    //                         return false;
    //                     }
    //                 }
    //                 return true;
    //             });

    //             // Sort by the number of services the employee has — least first
    //             $sorted = $filtered->sortBy(function ($employee) use ($airportId) {
    //                 return $employee->staffAirlineServices
    //                     ->where('airport_id', $airportId)
    //                     ->count(); // fewer = better
    //             });

    //             foreach ($sorted as $index => $employee) {
    //                 StaffSequence::where('row', $row)
    //                     ->where('airport_id', $airportId)
    //                     ->whereDate('date', $date)
    //                     ->update(['employee_id' => $employee->id]);

    //                 $assignments[] = [
    //                     'row' => $row,
    //                     'total_hours' => $totalHours,
    //                     'employee_id' => $employee->id,
    //                     'employee_name' => $employee->name,
    //                     'work_type' => $type
    //                 ];

    //                 // Remove from pool
    //                 $employeeTypes[$type]->forget($index);
    //                 $assigned = true;
    //                 break 2; // Exit both loops
    //             }
    //         }
    //         // if (!$assigned) {
    //         //     $unassignedRows[] = [
    //         //         'row' => $row,
    //         //         'total_hours' => $totalHours,
    //         //         'reason' => 'No available employees with required service permissions'
    //         //     ];
    //         // }
    //         if (!$assigned) {
    //             // Find best matching employee
    //             $bestMatch = null;
    //             $bestMatchCount = 0;
    //             $missingServices = [];
    //             // dd($requiredServices);

    //             foreach ($employeeTypes as $type => $employees) {
    //                 foreach ($employees as $employee) {
    //                     // Count how many required services this employee can do
    //                     $matchCount = 0;
    //                     $employeeMissing = [];

    //                     foreach ($requiredServices as $service) {
    //                         $hasService = $employee->staffAirlineServices
    //                             ->where('airport_id', $airportId)
    //                             ->where('airline_id', $service['airline_id'])
    //                             ->where('service_id', $service['service_id'])
    //                             ->isNotEmpty();

    //                         if ($hasService) {
    //                             $matchCount++;
    //                         } else {
    //                             $employeeMissing[] = $service; // Missing service detail
    //                         }
    //                     }

    //                     // If this employee matches more than previous best, update best
    //                     if ($matchCount > $bestMatchCount) {
    //                         $bestMatchCount = $matchCount;
    //                         $bestMatch = $employee;
    //                         $missingServices = $employeeMissing;
    //                     }
    //                 }
    //             }

    //             $unassignedRows[] = [
    //                 'row' => $row,
    //                 'total_hours' => $totalHours,
    //                 'reason' => 'No available employees with all required services',
    //                 'best_possible_employee' => $bestMatch ? $bestMatch->name : 'Not Found',
    //                 'matched_services_count' => $bestMatchCount,
    //                 'missing_services' => collect($missingServices)->map(function ($service) {
    //                     return "{$service['airline_name']} - {$service['service_name']}";
    //                 })->values()->all()
    //             ];
    //         }
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'assignments' => $assignments,
    //         'unassigned_rows' => $unassignedRows,
    //     ]);
    // }

    public function assigningToEmployee(Request $request)
    {
        $request->validate([
            'date' => 'required',
            'airport_id' => 'required|exists:airports,id',
        ]);

        $group_id = $request->group_id;
        $airportId = $request->get('airport_id');

        $rosterSetting = RosterSetting::where('airport_id', $airportId)->first();
        $hiddenPosition = (isset($rosterSetting) && isset($rosterSetting?->hidden_positions)) ? json_decode($rosterSetting?->hidden_positions) : [];
        $exemptPosition = (isset($rosterSetting) && isset($rosterSetting?->exempt_positions)) ? json_decode($rosterSetting?->exempt_positions) : [];
        $shiftEmployeeIds = (isset($rosterSetting) && isset($rosterSetting?->shift_employee)) ? json_decode($rosterSetting?->shift_employee) : [];
        $startDate = Carbon::parse($request->date);
        $endDate = Carbon::parse($request->endDate);
        $datesArray = $startDate->daysUntil($endDate)->toArray();
        $assignments = [];
        $unassignedRows = [];


        foreach ($datesArray as $item) {
            $date = $item->toDateString();

            $assignments[$item->format('Y-m-d')] = [];
            $unassignedRows[$item->format('Y-m-d')] = [];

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
            $groupedRows = $rawRows->whereNull('employee_id')->groupBy('row');


            $excludedServices = json_decode($rosterSetting->shift_department, true) ?? [];
            $excludedDepartment = $excludedServices;
            // $shiftEmployee = $this->ShiftEmployee($airportId, $date, $excludedDepartment, $group_id);


            $excludedNames = ['Ammar Ahmad', 'Ejaz Khan', 'Waqar Ahmad'];
            $dateObj = Carbon::parse($date);

            $employeeTypes = [
                'Full Time (F)' => Employee::with(['staffAirlineServices', 'approvedLeaves', 'notAvailable', 'dayOff'])
                    ->where('airport_id', $airportId)
                    ->where('work_type', 'full_time')
                    ->where('is_active', 1)
                    ->whereNotIn('id', $shiftEmployeeIds)
                    ->whereNotIn('department_id', $excludedDepartment)
                    ->when($request->group_id, function ($query) use ($request) {
                        return $query->whereIn('department_id', $request->group_id);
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
                            // Not available check
                            || $employee->notAvailable->where('date', $dateObj->toDateString())->isNotEmpty()
                            // Day off check (assuming offDays stores an array like ["Monday", "Tuesday"])
                            || $employee->dayOff->where('status', 'off')->where('date', $dateObj->toDateString())->isNotEmpty()
                        );
                    }),

                'Part Time (P)' => Employee::with(['staffAirlineServices', 'approvedLeaves', 'notAvailable', 'dayOff'])
                    ->where('airport_id', $airportId)
                    ->where('work_type', 'part_time')
                    ->where('is_active', 1)
                    ->whereNotIn('id', $shiftEmployeeIds)
                    ->whereNotIn('department_id', $excludedDepartment)
                    ->when($request->group_id, function ($query) use ($request) {
                        return $query->whereIn('department_id', $request->group_id);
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
                            // Not available check
                            || $employee->notAvailable->where('date', $dateObj->toDateString())->isNotEmpty()
                            // Day off check (assuming offDays stores an array like ["Monday", "Tuesday"])
                            || $employee->dayOff->where('status', 'off')->where('date', $dateObj->toDateString())->isNotEmpty()
                        );
                    }),

                'Mini Jobber (M)' => Employee::with(['staffAirlineServices', 'approvedLeaves', 'notAvailable', 'dayOff'])
                    ->where('airport_id', $airportId)
                    ->where('work_type', 'mini_jobber')
                    ->where('is_active', 1)
                    ->whereNotIn('id', $shiftEmployeeIds)
                    ->whereNotIn('department_id', $excludedDepartment)
                    ->when($request->group_id, function ($query) use ($request) {
                        return $query->whereIn('department_id', $request->group_id);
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
                            // Not available check
                            || $employee->notAvailable->where('date', $dateObj->toDateString())->isNotEmpty()
                            // Day off check (assuming offDays stores an array like ["Monday", "Tuesday"])
                            || $employee->dayOff->where('status', 'off')->where('date', $dateObj->toDateString())->isNotEmpty()
                        );
                    }),

                'Student (S)' => Employee::with(['staffAirlineServices', 'approvedLeaves', 'notAvailable', 'dayOff'])
                    ->where('airport_id', $airportId)
                    ->where('work_type', 'student')
                    ->where('is_active', 1)
                    ->whereNotIn('id', $shiftEmployeeIds)
                    ->whereNotIn('department_id', $excludedDepartment)
                    ->when($request->group_id, function ($query) use ($request) {
                        return $query->whereIn('department_id', $request->group_id);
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
                            // Not available check
                            || $employee->notAvailable->where('date', $dateObj->toDateString())->isNotEmpty()
                            // Day off check (assuming offDays stores an array like ["Monday", "Tuesday"])
                            || $employee->dayOff->where('status', 'off')->where('date', $dateObj->toDateString())->isNotEmpty()
                        );
                    }),
            ];

            if (isset($rosterSetting) && isset($rosterSetting?->airline_type) && $rosterSetting?->airline_type == 'with_staff') {
                $allEmployees = collect($employeeTypes)
                    ->flatMap(fn($employees) => $employees) // saare employees ek array me
                    ->values(); // index reset



                $employeeServiceMap = [];

                foreach ($allEmployees as $employee) {
                    $allServices = $employee['staffAirlineServices']
                        ->where('airport_id', $airportId)
                        ->map(function ($s) use ($employee) {
                            return [
                                'airline_id'     => $s->airline_id,
                                'service_id'     => $s->service_id,
                                'priority_level' => $s->priority_level,
                                'name'           => $employee['name'],
                                'employee_id'    => $employee['id'],
                            ];
                        });

                    $priorityServices = $allServices->filter(fn($s) => $s['priority_level'] != null);
                    $nonPriorityServices = $allServices->filter(fn($s) => $s['priority_level'] == null);
                    $employeeServiceMap[$employee['id']] = [
                        'priority_services' => $priorityServices->groupBy(fn($s) => $s['airline_id'] . '_' . $s['service_id']),
                        'non_priority_services' => $nonPriorityServices->groupBy(fn($s) => $s['airline_id'] . '_' . $s['service_id']),
                        'employee_data' => $employee
                    ];
                }


                $rowRequirements = [];

                // Pehle har row ki requirements collect karo
                foreach ($groupedRows as $row => $rowGroup) {
                    $totalHours = $rowGroup->first()->total_hours;

                    $requiredServices = $rowGroup->map(function ($sequence) {
                        return [
                            'airline_id' => $sequence->slaService->airlineSla->airline_id,
                            'airline_name' => $sequence->slaService->airlineSla->airline->iata ?? null,
                            'service_id' => $sequence->slaService->airlineSla->service_id,
                            'service_name' => $sequence->slaService->airlineSla->services->abbr ?? null
                        ];
                    })->unique();

                    $rowRequirements[$row] = [
                        'total_hours' => $totalHours,
                        'required_services' => $requiredServices->toArray(),
                        'row_group' => $rowGroup
                    ];
                }

                $employeeBestRow = [];

                foreach ($employeeServiceMap as $employeeId => $employeeServices) {
                    $employee = $employeeServices['employee_data'];

                    // Availability check
                    $isAvailable = true;
                    foreach ($employee->notAvailable as $na) {
                        if (!empty($na->from_date_time) && !empty($na->to_date_time)) {
                            if (Carbon::parse($date)->between(Carbon::parse($na->from_date_time), Carbon::parse($na->to_date_time))) {
                                $isAvailable = false;
                                break;
                            }
                        }
                        if (!empty($na->days) && !empty($na->from) && !empty($na->to)) {
                            $currentDay = strtolower(Carbon::parse($date)->format('l'));
                            if (strtolower($na->days) === $currentDay) {
                                $isAvailable = false;
                                break;
                            }
                        }
                    }

                    if (!$isAvailable || !is_null($employee->shift_id)) {
                        continue;
                    }

                    $bestRow = null;
                    $bestScore = -1;
                    $bestScoreDetails = null;

                    // Har row check karo aur sirf best wala store karo
                    foreach ($rowRequirements as $row => $requirement) {
                        $score = $this->calculateRowScoreForEmployee($requirement['required_services'], $employeeServices);

                        if ($score['total_score'] > $bestScore) {
                            $bestScore = $score['total_score'];
                            $bestRow = $row;
                            $bestScoreDetails = $score;
                        }
                    }

                    if ($bestRow && $bestScore > 0) {
                        $employeeBestRow[$employeeId] = [
                            'employee' => $employee,
                            'best_row' => $bestRow,
                            'best_score' => $bestScore,
                            'score_details' => $bestScoreDetails,
                            'total_hours' => $rowRequirements[$bestRow]['total_hours']
                        ];
                    }
                }

                // Step 3: Har Row ke liye Best Employee Select Karo
                // Step 3: Employees ko score ke hisab se sort karo aur assign karo
                $rowAssignments = [];
                $assignedEmployees = [];
                $assignedRows = [];

                // Employees ko best score ke hisab se sort karo (descending order)
                uasort($employeeBestRow, function ($a, $b) {
                    return $b['best_score'] <=> $a['best_score'];
                });

                foreach ($employeeBestRow as $employeeId => $employeeData) {
                    $bestRow = $employeeData['best_row'];
                    $employee = $employeeData['employee'];

                    // Agar yeh row already assigned hai, skip karo
                    if (in_array($bestRow, $assignedRows)) {
                        continue;
                    }

                    // Agar employee already assigned hai, skip karo
                    if (in_array($employeeId, $assignedEmployees)) {
                        continue;
                    }

                    $isAlreadyAssigned = StaffSequence::where('employee_id', $employeeId)
                        ->where('airport_id', $airportId)
                        ->whereDate('date', $date)
                        ->exists();

                    if ($isAlreadyAssigned) {
                        continue;
                    }

                    // Assign the employee to their best row
                    StaffSequence::where('row', $bestRow)
                        ->where('airport_id', $airportId)
                        ->whereDate('date', $date)
                        ->update(['employee_id' => $employee->id]);

                    $rowAssignments[$bestRow] = [
                        'employee_id' => $employee->id,
                        'employee_name' => $employee->name,
                        'total_hours' => $employeeData['total_hours'],
                        'score' => $employeeData['best_score'],
                        'score_details' => $employeeData['score_details'],
                        'required_services' => $rowRequirements[$bestRow]['required_services'],
                        'assignment_reason' => 'Best match for employee'
                    ];

                    $assignedEmployees[] = $employeeId;
                    $assignedRows[] = $bestRow;

                    // Employee ko pool se remove karo
                    foreach ($employeeTypes as $type => $employees) {
                        $employeeTypes[$type] = $employees->filter(function ($emp) use ($employee) {
                            return $emp->id !== $employee->id;
                        });
                    }
                }

                foreach ($rowRequirements as $row => $requirement) {
                    if (in_array($row, $assignedRows)) {
                        continue;
                    }

                    $bestEmployeeForRow = null;
                    $bestScoreForRow = -1;
                    $bestScoreDetails = null;
                    $bestPossibleEmployee = null;
                    $assigned = false;

                    foreach ($employeeBestRow as $employeeId => $employeeData) {
                        if (in_array($employeeId, $assignedEmployees)) {
                            continue;
                        }

                        $isAlreadyAssigned = StaffSequence::where('employee_id', $employeeId)
                            ->where('airport_id', $airportId)
                            ->whereDate('date', $date)
                            ->exists();

                        if ($isAlreadyAssigned) {
                            continue;
                        }

                        $score = $this->calculateRowScoreForEmployee(
                            $requirement['required_services'],
                            $employeeServiceMap[$employeeId]
                        );

                        if ($score['total_score'] > $bestScoreForRow) {
                            $bestScoreForRow = $score['total_score'];
                            $bestEmployeeForRow = $employeeData['employee'];
                            $bestScoreDetails = $score;
                            $assigned = true;
                            $bestPossibleEmployee = [ // ✅ Best possible employee ka data store karo
                                'employee' => $employeeData['employee'],
                                'score_details' => $score
                            ];
                        }
                    }

                    if ($bestEmployeeForRow && $bestScoreForRow > 0) {
                        StaffSequence::where('row', $row)
                            ->where('airport_id', $airportId)
                            ->whereDate('date', $date)
                            ->update(['employee_id' => $bestEmployeeForRow->id]);

                        $rowAssignments[$row] = [
                            'employee_id' => $bestEmployeeForRow->id,
                            'employee_name' => $bestEmployeeForRow->name,
                            'total_hours' => $requirement['total_hours'],
                            'score' => $bestScoreForRow,
                            'score_details' => $bestScoreDetails,
                            'required_services' => $requirement['required_services'],
                            'assignment_reason' => 'Best available for row'
                        ];

                        $assignedEmployees[] = $bestEmployeeForRow->id;

                        foreach ($employeeTypes as $type => $employees) {
                            $employeeTypes[$type] = $employees->filter(function ($emp) use ($bestEmployeeForRow) {
                                return $emp->id !== $bestEmployeeForRow->id;
                            });
                        }
                    } else {

                        if ($assigned) {

                            $bestMatch = null;
                            $bestMatchCount = 0;
                            $missingServices = [];
                            // dd($requiredServices);

                            foreach ($employeeTypes as $type => $employees) {
                                foreach ($employees as $employee) {
                                    // Count how many required services this employee can do
                                    $matchCount = 0;
                                    $employeeMissing = [];

                                    foreach ($requirement['required_services'] as $service) {
                                        $hasService = $employee->staffAirlineServices
                                            ->where('airport_id', $airportId)
                                            ->where('airline_id', $service['airline_id'])
                                            ->where('service_id', $service['service_id'])
                                            ->isNotEmpty();

                                        if ($hasService) {
                                            $matchCount++;
                                        } else {
                                            $employeeMissing[] = $service; // Missing service detail
                                        }
                                    }

                                    // If this employee matches more than previous best, update best
                                    if ($matchCount > $bestMatchCount) {
                                        $bestMatchCount = $matchCount;
                                        $bestMatch = $employee;
                                        $missingServices = $employeeMissing;
                                    }
                                }
                            }

                            $unassignedRows[$item->format('Y-m-d')][] = [
                                'row' => $row,
                                'total_hours' => $totalHours,
                                'reason' => 'No available employees with all required services',
                                'best_possible_employee' => $bestMatch ? $bestMatch->name : 'Not Found',
                                'matched_services_count' => $bestMatchCount,
                                'missing_services' => collect($missingServices)->map(function ($service) {
                                    return "{$service['airline_name']} - {$service['service_name']}";
                                })->values()->all()
                            ];
                        }
                    }
                }

                // Assignments ko final array mein add karo
                // Step 5: Final assignments array banaye
                foreach ($rowAssignments as $row => $assignment) {
                    $assignments[$item->format('Y-m-d')][] = [
                        'row' => $row,
                        'total_hours' => $assignment['total_hours'],
                        'employee_id' => $assignment['employee_id'],
                        'employee_name' => $assignment['employee_name'],
                        'work_type' => $assignment['employee']->type ?? 'Unknown',
                        'priority_score' => $assignment['score'],
                        'score_details' => $assignment['score_details'],
                        'required_services' => $assignment['required_services'],
                        'assignment_reason' => $assignment['assignment_reason'],
                        'has_all_services' => $assignment['score_details']['has_all_services'] ?? false
                    ];
                }
            } else {

                foreach ($groupedRows as $row => $rowGroup) {
                    $totalHours = $rowGroup->first()->total_hours;
                    $assigned = false;

                    $requiredServices = $rowGroup->map(function ($sequence) {
                        return [
                            'airline_id' => $sequence->slaService->airlineSla->airline_id,
                            'airline_name' => $sequence->slaService->airlineSla->airline->iata ?? null,
                            'service_id' => $sequence->slaService->airlineSla->service_id,
                            'service_name' => $sequence->slaService->airlineSla->services->abbr ?? null
                        ];
                    })->unique();

                    $typesToTry = $totalHours > 6
                        ? ['Full Time (F)', 'Part Time (P)', 'Mini Jobber (M)', 'Student (S)']
                        : ['Full Time (F)', 'Part Time (P)', 'Mini Jobber (M)', 'Student (S)'];
                    foreach ($typesToTry as $type) {
                        $eligibleEmployees = $employeeTypes[$type];

                        $availableEmployees = $eligibleEmployees->filter(function ($employee) use ($date) {
                            foreach ($employee->notAvailable as $na) {
                                if (!empty($na->from_date_time) && !empty($na->to_date_time)) {
                                    if (
                                        Carbon::parse($date)->between(
                                            Carbon::parse($na->from_date_time),
                                            Carbon::parse($na->to_date_time)
                                        )
                                    ) {
                                        return false;
                                    }
                                }
                                if (!empty($na->days) && !empty($na->from) && !empty($na->to)) {
                                    $currentDay = strtolower(Carbon::parse($date)->format('l'));
                                    if (strtolower($na->days) === $currentDay) {
                                        return false;
                                    }
                                }
                            }
                            return true;
                        });
                        $availableEmployees = $availableEmployees->filter(function ($employee) {
                            return is_null($employee->shift_id);
                        });



                        $filtered = $availableEmployees->filter(function ($employee) use ($requiredServices, $airportId) {
                            foreach ($requiredServices as $service) {
                                $match = $employee->staffAirlineServices
                                    ->where('airport_id', $airportId)
                                    ->where('airline_id', $service['airline_id'])
                                    ->where('service_id', $service['service_id'])
                                    ->isNotEmpty();
                                if (!$match) {
                                    return false;
                                }
                            }
                            return true;
                        });

                        // Sort by the number of services the employee has — least first
                        $sorted = $filtered->sortBy(function ($employee) use ($airportId) {
                            return $employee->staffAirlineServices
                                ->where('airport_id', $airportId)
                                ->count(); // fewer = better
                        });

                        foreach ($sorted as $index => $employee) {
                            $isAlreadyAssigned = StaffSequence::where('employee_id', $employee->id)
                                ->where('airport_id', $airportId)
                                ->whereDate('date', $date)
                                ->exists();

                            if ($isAlreadyAssigned) {
                                continue;
                            }

                            StaffSequence::where('row', $row)
                                ->where('airport_id', $airportId)
                                ->whereDate('date', $date)
                                ->update(['employee_id' => $employee->id]);

                            $assignments[$item->format('Y-m-d')][] = [
                                'row' => $row,
                                'total_hours' => $totalHours,
                                'employee_id' => $employee->id,
                                'employee_name' => $employee->name,
                                'work_type' => $type
                            ];

                            // Remove from pool
                            $employeeTypes[$type]->forget($index);
                            $assigned = true;
                            break 1; // Exit both loops
                        }
                    }
                    // if (!$assigned) {
                    //     $unassignedRows[] = [
                    //         'row' => $row,
                    //         'total_hours' => $totalHours,
                    //         'reason' => 'No available employees with required service permissions'
                    //     ];
                    // }
                    if (!$assigned) {
                        // Find best matching employee
                        $bestMatch = null;
                        $bestMatchCount = 0;
                        $missingServices = [];
                        // dd($requiredServices);

                        foreach ($employeeTypes as $type => $employees) {
                            foreach ($employees as $employee) {
                                // Count how many required services this employee can do
                                $matchCount = 0;
                                $employeeMissing = [];

                                foreach ($requiredServices as $service) {
                                    $hasService = $employee->staffAirlineServices
                                        ->where('airport_id', $airportId)
                                        ->where('airline_id', $service['airline_id'])
                                        ->where('service_id', $service['service_id'])
                                        ->isNotEmpty();

                                    if ($hasService) {
                                        $matchCount++;
                                    } else {
                                        $employeeMissing[] = $service; // Missing service detail
                                    }
                                }

                                // If this employee matches more than previous best, update best
                                if ($matchCount > $bestMatchCount) {
                                    $bestMatchCount = $matchCount;
                                    $bestMatch = $employee;
                                    $missingServices = $employeeMissing;
                                }
                            }
                        }

                        $unassignedRows[$item->format('Y-m-d')][] = [
                            'row' => $row,
                            'total_hours' => $totalHours,
                            'reason' => 'No available employees with all required services',
                            'best_possible_employee' => $bestMatch ? $bestMatch->name : 'Not Found',
                            'matched_services_count' => $bestMatchCount,
                            'missing_services' => collect($missingServices)->map(function ($service) {
                                return "{$service['airline_name']} - {$service['service_name']}";
                            })->values()->all()
                        ];
                    }
                }
            }
        }


        $filteredAssignments = array_filter($assignments, function ($dateAssignments) {
            return !empty($dateAssignments);
        });

        $filteredUnassignedRows = array_filter($unassignedRows, function ($dateUnassigned) {
            return !empty($dateUnassigned);
        });

        return response()->json([
            'success' => true,
            'assignments' => $filteredAssignments,
            'unassigned_rows' => $filteredUnassignedRows,
        ]);
    }

    private function calculateRowScoreForEmployee($requiredServices, $employeeServices)
    {
        $totalScore = 0;
        $matchedServices = [];
        $missingServices = [];

        foreach ($requiredServices as $service) {
            $serviceKey = $service['airline_id'] . '_' . $service['service_id'];
            $isMatched = false;

            // Pehle priority services check karo
            if (isset($employeeServices['priority_services'][$serviceKey])) {
                $serviceData = $employeeServices['priority_services'][$serviceKey]->first();

                $priorityScore = match ($serviceData['priority_level']) {
                    1 => 100, // Highest priority - zyada weight
                    2 => 75,  // Medium priority
                    3 => 50,  // Low priority
                    default => 25 // Other priorities
                };

                $matchedServices[] = [
                    'service' => $service['service_name'],
                    'airline' => $service['airline_name'],
                    'priority_level' => $serviceData['priority_level'],
                    'priority_score' => $priorityScore,
                    'type' => 'priority'
                ];

                $totalScore += $priorityScore;
                $isMatched = true;
            }
            // Phir non-priority services check karo
            elseif (isset($employeeServices['non_priority_services'][$serviceKey])) {
                $serviceData = $employeeServices['non_priority_services'][$serviceKey]->first();

                $matchedServices[] = [
                    'service' => $service['service_name'],
                    'airline' => $service['airline_name'],
                    'priority_level' => 0,
                    'priority_score' => 10, // Basic score for authorized but non-priority
                    'type' => 'non_priority'
                ];

                $totalScore += 10;
                $isMatched = true;
            }

            if (!$isMatched) {
                $missingServices[] = [
                    'service' => $service['service_name'],
                    'airline' => $service['airline_name']
                ];
                $totalScore = 0; // Penalty for missing service
            }
        }

        if (!empty($missingServices)) {
            return [
                'total_score' => 0,
                'matched_services' => $matchedServices,
                'missing_services' => $missingServices,
                'has_all_services' => false,
                'required_services_count' => count($requiredServices),
                'matched_count' => count($matchedServices),
                'missing_count' => count($missingServices),
                'match_percentage' => (count($matchedServices) / count($requiredServices)) * 100,
                'rejected_reason' => 'Missing required services: ' . collect($missingServices)
                    ->map(fn($s) => "{$s['airline']}-{$s['service']}")
                    ->implode(', ')
            ];
        }
        // Bonus for complete match
        if (empty($missingServices)) {
            $totalScore += 50; // Complete match bonus
        }

        // Additional bonus based on number of matched services
        $matchPercentage = count($matchedServices) / count($requiredServices);
        $totalScore += $matchPercentage * 30;

        return [
            'total_score' => $totalScore,
            'matched_services' => $matchedServices,
            'missing_services' => $missingServices,
            'has_all_services' => empty($missingServices),
            'matched_count' => count($matchedServices),
            'missing_count' => count($missingServices),
            'match_percentage' => $matchPercentage * 100
        ];
    }




    public function GetEmpDetails(Request $request)
    {
        $request->validate([
            'date' => 'required',
            'airport_id' => 'required|exists:airports,id',
        ]);

        $airportId = $request->get('airport_id');
        $date = Carbon::parse($request->get('date'))->toDateString();
        $rosterSetting = RosterSetting::where('airport_id', $airportId)->first();
        $hiddenPosition = (isset($rosterSetting) && isset($rosterSetting?->hidden_positions)) ? json_decode($rosterSetting?->hidden_positions) : [];


        // Required Rows Count
        $query = StaffSequence::with(['slaService.airlineSla'])
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotNull('sla_id')
            ->whereNotNull('row')
            ->whereNotIn('row', [300, 499, 495, 494, 493, 492, 491, 497, 496, 498, 490, 484, 485, 486, 487, 488, 489, 483, 482]);
        // ->distinct('row');

        $requiredRowCount = $query->distinct('row')->count('row');
        $requiredRowCount = $requiredRowCount;

        $rawRows = $query->get();
        $groupedRows = $rawRows->groupBy('row');
        $slaWithAirlines = $rawRows->map(function ($row) {
            return [
                'service_id' => optional(optional($row->slaService)->airlineSla)->service_id ?? null,
                'airline_id' => optional(optional($row->slaService)->airlineSla)->airline_id ?? null,
            ];
        })
            ->filter(function ($item) {
                // Remove items that have no service_id or airline_id
                return !is_null($item['service_id']) && !is_null($item['airline_id']);
            })
            ->unique(function ($item) {
                return $item['service_id'] . '-' . $item['airline_id'];
            })
            ->values();

        // dd($slaWithAirlinesPerRow);
        // $requiredRowCount = StaffSequence::with(['slaService.airlineSla'])
        //     ->where('airport_id', $airportId)
        //     ->whereDate('date', $date)
        //     ->whereNotNull('sla_id')
        //     ->whereNotNull('row')
        //     ->whereNotIn('row', [300, 499, 495, 494, 493, 492, 491, 497, 496, 498, 490])
        //     ->distinct('row')
        //     ->count('row');

        $RosterDate = Carbon::parse($date)->copy()->startOfDay();
        $excludedNames = ['Ammar Ahmad', 'Ejaz Khan', 'Waqar Ahmad'];
        $assignedEmpIds = RosterServiceClient::where('date', $RosterDate->format('d-M-Y'))
            ->where('airport_id', $airportId)
            ->whereNotNull('employee_id')
            ->pluck('employee_id')
            ->unique()
            ->values()
            ->toArray();
        // All active employees for this airport
        $employees = Employee::with(['leaves', 'notAvailable', 'offDays'])
            ->where('airport_id', $airportId)
            ->where('is_active', 1)
            ->whereNotIn('id', $assignedEmpIds)
            ->whereNotIn('name', $excludedNames)
            ->when(isset($hiddenPosition) && !empty($hiddenPosition), function ($query) use ($hiddenPosition) {
                return $query->whereNotIn('designation_id', $hiddenPosition);
            })
            ->orderBy('name')
            ->get();

        // $employees = Employee::with(['leaves', 'notAvailable', 'offDays', 'staffAirports'])
        //     ->where('is_active', 1)
        //     ->whereNotIn('name', $excludedNames)
        //     ->where(function ($q) use ($airportId) {
        //         $q->where('airport_id', $airportId)
        //             ->orWhereHas('staffAirports', function ($q2) use ($airportId) {
        //                 $q2->where('airport_id', $airportId);
        //             });
        //     })
        //     ->orderBy('name')
        //     ->get();
        // Assigned employees for this date


        // Available employees (not assigned)
        // $availableEmployees = $employees->whereNotIn('id', $assignedEmpIds);
        if ($slaWithAirlines->isNotEmpty()) {
            $availableEmployees = $employees->filter(function ($employee) use ($airportId, $slaWithAirlines) {
                foreach ($slaWithAirlines as $service) {
                    if (
                        $employee->staffAirlineServices
                        ->where('airport_id', $airportId)
                        // ->where('airline_id', $service['airline_id'])
                        ->where('service_id', $service['service_id'])
                        ->isNotEmpty()
                    ) {
                        return true; // found at least one matching service
                    }
                }
                return false;
            });
        } else {
            $availableEmployees = $employees;
        }

        // LEAVE Count
        // Count leave employees for this date
        $leaveCount = $employees->filter(function ($emp) use ($date) {
            return $emp->leaves->contains(function ($leave) use ($date) {
                return $date >= $leave->start_date && $date <= $leave->end_date;
            });
        })->count();

        //Not Available Count
        $notAvailableCount = $employees->filter(function ($emp) use ($date) {
            foreach ($emp->notAvailable as $not_available) {
                // 1️⃣ Date-range based unavailability
                if (!empty($not_available->from_date_time) && !empty($not_available->to_date_time)) {
                    if (
                        $date >= Carbon::parse($not_available->from_date_time)->toDateString() &&
                        $date <= Carbon::parse($not_available->to_date_time)->toDateString()
                    ) {
                        return true;
                    }
                }
                // 2️⃣ Day-of-week based unavailability
                else {
                    $currentDay = strtolower(Carbon::parse($date)->format('l'));
                    if (strtolower($not_available->days) === $currentDay) {
                        return true;
                    }
                }
            }
            return false;
        })->count();

        // DAYS OFF Count
        $dayName = Carbon::parse($date)->format('l');
        $dayOffCount = $employees->filter(function ($emp) use ($dayName) {
            if ($emp->offDays && !empty($emp->offDays->off_days)) {
                $offDays = is_array($emp->offDays->off_days)
                    ? $emp->offDays->off_days
                    : json_decode($emp->offDays->off_days, true);

                return in_array($dayName, $offDays ?? []);
            }
            return false;
        })->count();
        $totalUnavailable = $dayOffCount + $notAvailableCount + $leaveCount;
        return response()->json([
            'head_count_required' => $requiredRowCount,
            'total_available' => $availableEmployees->count() - $totalUnavailable,
            'leave_count' => $leaveCount,
            'not_available_count' => $notAvailableCount,
            'day_off_count' => $dayOffCount,
            'total_employee' => $availableEmployees->count(),
        ]);
    }
    // public function assigningToEmployee(Request $request)
    // {
    //     $request->validate([
    //         'date' => 'required',
    //         'airport_id' => 'required|exists:airports,id',
    //     ]);
    //     $rawDepartments = $request->input('group_id');
    //     $department = [];

    //     foreach ($rawDepartments as $value) {
    //         if (str_contains($value, ',')) {
    //             $department = array_merge($department, explode(',', $value));
    //         } else {
    //             $department[] = $value;
    //         }
    //     }
    //     $department = array_unique(array_map('intval', $department));
    //     $airportId = $request->get('airport_id');
    //     $date = Carbon::parse($request->get('date'))->toDateString();
    //     // dd($request->all());
    //     // Get one SLA per row with the pre-calculated total_hours
    //     $rows = StaffSequence::with(['slaService.airlineSla.services'])
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotNull('row')
    //         ->whereNotIn('row', [300, 499, 495, 494, 493, 492, 491, 497, 496, 498, 490]) // Exclude special rows
    //         ->select('row', 'total_hours')
    //         ->groupBy('row', 'total_hours') // Group by both to get unique rows
    //         ->get()
    //         ->keyBy('row');


    //     $excludedNames = ['Ammar Ahmad', 'Ejaz Khan', 'Waqar Ahmad'];

    //     $employeeTypes = [
    //         'Full Time (F)' => Employee::where('work_type', 'Full Time (F)')
    //             ->where('is_active', 1)
    //             ->where('airport_id', $airportId)
    //             ->whereNotIn('name', $excludedNames)
    //             ->get(),

    //         'Part Time (P)' => Employee::where('work_type', 'Part Time (P)')
    //             ->where('is_active', 1)
    //             ->where('airport_id', $airportId)
    //             ->whereNotIn('name', $excludedNames)
    //             ->get(),

    //         'Mini Jobber (M)' => Employee::where('work_type', 'Mini Jobber (M)')
    //             ->where('is_active', 1)
    //             ->where('airport_id', $airportId)
    //             ->whereNotIn('name', $excludedNames)
    //             ->get(),

    //         'Student (S)' => Employee::where('work_type', 'Student (S)')
    //             ->where('is_active', 1)
    //             ->where('airport_id', $airportId)
    //             ->whereNotIn('name', $excludedNames)
    //             ->get(),
    //     ];

    //     foreach ($rows as $sla) {
    //         $airlineId = $sla->slaService->airlineSla->airline_id;
    //         $serviceId = $sla->slaService->airlineSla->service_id;
    //         $requiredCombinations[] = [
    //             'airline_id' => $airlineId,
    //             'service_id' => $serviceId,
    //         ];
    //     }

    //     $requiredCombinations = collect($requiredCombinations)->unique();

    //     $assignments = [];
    //     $unassignedRows = [];

    //     foreach ($rows as $row => $rowData) {
    //         $totalHours = $rowData->total_hours;
    //         $assigned = false;

    //         // Determine employee type priority based on hours
    //         $typesToTry = $totalHours > 6
    //             ? ['Full Time (F)', 'Mini Jobber (M)', 'Student (S)']
    //             : ['Part Time (P)', 'Student (S)', 'Mini Jobber (M)'];

    //         foreach ($typesToTry as $type) {
    //             if ($employeeTypes[$type]->isNotEmpty()) {
    //                 $employee = $employeeTypes[$type]->shift();
    //                 $employee = whereHas('staffAirlineServices', function ($query) use ($airport_id, $airline_id, $line) {
    //                 $query->where('airport_id', $airport_id)
    //                     ->where('airline_id', $airline_id)
    //                     ->where('service_id', $line->slaService->airlineSla->service_id);
    //             });

    //                 // Update the row with assigned employee
    //                 StaffSequence::where('row', $row)
    //                     ->where('airport_id', $airportId)
    //                     ->whereDate('date', $date)
    //                     ->update(['employee_id' => $employee->id]);

    //                 $assignments[] = [
    //                     'row' => $row,
    //                     'total_hours' => $totalHours,
    //                     'employee_id' => $employee->id,
    //                     'employee_name' => $employee->name,
    //                     'work_type' => $type
    //                 ];
    //                 $assigned = true;
    //                 break;
    //             }
    //         }

    //         if (!$assigned) {
    //             $unassignedRows[] = [
    //                 'row' => $row,
    //                 'total_hours' => $totalHours,
    //                 'reason' => 'No available employees of required types'
    //             ];
    //         }
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'assignments' => $assignments,
    //         'unassigned_rows' => $unassignedRows,
    //         'stats' => [
    //             'total_rows' => $rows->count(),
    //             'assigned' => count($assignments),
    //             'unassigned' => count($unassignedRows)
    //         ]
    //     ]);
    // }
    function updateShortRowsTo498($airportId, $date, $rosterSetting)
    {
        $minimumHours = $rosterSetting->minimum_duty_hours ?? 0;

        $rows = StaffSequence::with(['slaService.airlineSla'])
            ->whereNotNull('row')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNotIn('row', [498])
            // ->where('is_info', false)
            ->orderBy('row')
            ->orderBy('sla_time_in')
            ->get()
            ->groupBy('row');

        foreach ($rows as $row => $groupedRows) {
            $firstSlaTimeIn = Carbon::parse($groupedRows->first()->sla_time_in);
            $lastSlaTimeOut = Carbon::parse($groupedRows->last()->sla_time_out);

            $durationMinutes = $firstSlaTimeIn->diffInMinutes($lastSlaTimeOut);

            if ($durationMinutes < $minimumHours) {
                foreach ($groupedRows as $sequence) {
                    if ($sequence->is_travel || $sequence->is_break) {
                        $sequence->delete(); // delete travel/break
                    } else {
                        $sequence->update(['row' => 498]); // move rest to 498
                    }
                }
            }
        }
    }

    public function GraceperiodeSlaBar($airportId, $date, $rosterSetting)
    {
        StaffPlanningEvent::where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->delete();
        $reportType        = $rosterSetting->reporting_type ?? null;
        $reportSla         = $rosterSetting->reporting_slas ?? null;
        $releaseType       = $rosterSetting->release_type ?? null;
        $releaseSlas       = $rosterSetting->release_slas ?? null;
        $release_minutes   = $rosterSetting->release_minutes ?? null;
        $reporting_minutes = $rosterSetting->reporting_minutes ?? null;
        //Reporting Time Code
        if ($reportType == "by_sla") {
            $originalData = $reportSla;
            $data = json_decode($originalData, true);
            $serviceChecks = [];
            foreach ($data as $key => $value) {
                $serviceChecks[] = [$key, $value];
            }
            $this->GraceReportingTimeSlaBar($airportId, $date, $serviceChecks, 'start_of_sla');
        } else if ($reportType == "all_slas") {
            $originalData = $rosterSetting->reporting_minutes;
            $this->GraceReportingTimeSlaBar($airportId, $date, [], 'start_of_duty', $reporting_minutes);
        }
        //Release Time Code
        if ($releaseType == "by_sla") {
            $originalData = $releaseSlas;
            $data = json_decode($originalData, true);
            $serviceChecks = [];
            foreach ($data as $key => $value) {
                $serviceChecks[] = [$key, $value];
            }
            $this->GraceReleaseTimeSlaBar($airportId, $date, $serviceChecks, 'end_of_sla');
        } else if ($releaseType == "all_slas") {
            $originalData = $rosterSetting->reporting_minutes;
            $this->GraceReleaseTimeSlaBar($airportId, $date, [], 'end_of_duty', $release_minutes);
        }
        // dd($reportType);

        // $this->GraceReportingTimeSlaBar($airportId, $date, $serviceChecks);
        // $this->GraceReleaseTimeSlaBar($airportId, $date);
    }

    public function GraceReportingTimeSlaBar($airportId, $date, $serviceChecks, $graceType = 'start_of_sla', $graceDuration = 0)
    {
        $rows = StaffSequence::with(['slaService.airlineSla'])
            ->whereNotNull('row')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNot('shift_type', 1)
            ->whereNotIn('row', [498])
            ->orderBy('row')
            ->orderBy('sla_time_in')
            ->get()
            ->groupBy('row');

        foreach ($rows as $row => $eachrow) {
            // Get the first SLA of the row
            $firstSla = $eachrow->sortBy('sla_time_in')->first();

            if (!$firstSla) {
                continue;
            }

            // For start_of_duty, add grace period to every row without service check
            if ($graceType === 'start_of_duty') {
                $this->createGracePeriod($firstSla, $row, $graceDuration, $airportId, $date);
                continue;
            }

            // For start_of_sla, check services before creating grace period
            if ($graceType === 'start_of_sla') {
                // Check if the first SLA matches any of our service checks
                $shouldCreateGraceBar = false;
                foreach ($serviceChecks as $serviceCheck) {
                    $serviceId = $serviceCheck[0];
                    $duration = $serviceCheck[1];

                    // Check if first SLA has the service ID we're looking for
                    if ($firstSla->slaService && $firstSla->slaService->airlineSla->service_id == $serviceId) {
                        $shouldCreateGraceBar = true;
                        break;
                    }
                }

                if ($shouldCreateGraceBar) {
                    $this->createGracePeriod($firstSla, $row, $duration, $airportId, $date);
                }
            }
        }

        return true;
    }

    /**
     * Helper function to create grace period entry
     */
    private function createGracePeriod($sla, $row, $duration, $airportId, $date)
    {
        $graceEndTime = Carbon::parse($sla->sla_time_in);
        $graceStartTime = $graceEndTime->copy()->subMinutes($duration);
        // // Check if grace period already exists
        // $existingGrace = StaffSequence::where([
        //     'row'        => $row,
        //     'airport_id' => $airportId,
        //     'date'       => $date,
        //     'is_initial_grace' => true,
        // ])->first();

        StaffPlanningEvent::updateOrCreate(
            [
                'row'        => $row,
                'airport_id' => $airportId,
                'date'       => $date,
                'type'       => 'reporting_period',
            ],
            [
                'sla_time_in'       => $graceStartTime,
                'sla_time_out'      => $graceEndTime,
                'abbr'              => 'RT',
            ]
        );
    }

    public function GraceReleaseTimeSlaBar($airportId, $date, $serviceChecks, $graceType = 'end_of_sla', $graceDuration = 0)
    {
        $rows = StaffSequence::with(['slaService.airlineSla'])
            ->whereNotNull('row')
            ->where('airport_id', $airportId)
            ->whereDate('date', $date)
            ->whereNot('shift_type', 1)
            ->whereNotIn('row', [498])
            ->orderBy('row')
            ->orderBy('sla_time_out')
            ->get()
            ->groupBy('row');

        foreach ($rows as $row => $eachrow) {
            // Get the last SLA of the row
            $lastSla = $eachrow->sortByDesc('sla_time_out')->first();

            if (!$lastSla) {
                continue;
            }

            // For end_of_duty, add grace period to every row without service check
            if ($graceType === 'end_of_duty') {
                $this->createEndGracePeriod($lastSla, $row, $graceDuration, $airportId, $date);
                continue;
            }

            // For end_of_sla, check services before creating grace period
            if ($graceType === 'end_of_sla') {
                // Check if the last SLA matches any of our service checks
                $shouldCreateGraceBar = false;
                foreach ($serviceChecks as $serviceCheck) {
                    $serviceId = $serviceCheck[0];
                    $duration = $serviceCheck[1];

                    // Check if last SLA has the service ID we're looking for
                    if ($lastSla->slaService && $lastSla->slaService->airlineSla->service_id == $serviceId) {
                        $shouldCreateGraceBar = true;
                        break;
                    }
                }

                if ($shouldCreateGraceBar) {
                    $this->createEndGracePeriod($lastSla, $row, $duration, $airportId, $date);
                }
            }
        }

        return true;
    }

    /**
     * Helper function to create end grace period entry
     */
    private function createEndGracePeriod($sla, $row, $duration, $airportId, $date)
    {
        $graceStartTime = Carbon::parse($sla->sla_time_out);
        $graceEndTime = $graceStartTime->copy()->addMinutes($duration);
        // $existingGrace = StaffSequence::where([
        //     'row'        => $row,
        //     'airport_id' => $airportId,
        //     'date'       => $date,
        // ])->first();

        // Create or update the end grace period bar
        StaffPlanningEvent::updateOrCreate(
            [
                'row'        => $row,
                'airport_id' => $airportId,
                'date'       => $date,
                'type'       => 'Release_period',
            ],
            [
                'sla_time_in'       => $graceStartTime,
                'sla_time_out'      => $graceEndTime,
                'abbr'              => 'RT',
            ]
        );
    }
    // function updateShortRowsTo498($airportId, $date)
    // {
    //     $rows = StaffSequence::with(['slaService.airlineSla', 'shift'])
    //         ->whereNotNull('row')
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotIn('row', [300, 499, 498]) // 🔄 Avoid already excluded rows
    //         ->where('is_info', false)
    //         ->whereHas('shift', function ($query) {
    //             $query->where('shift_name', '!=', 'Temp_shift');
    //         })
    //         ->orderBy('row')
    //         ->orderBy('sla_time_in')
    //         ->get()
    //         ->groupBy('row');

    //     foreach ($rows as $row => $groupedRows) {
    //         $firstSlaTimeIn = Carbon::parse($groupedRows->first()->sla_time_in);
    //         $lastSlaTimeOut = Carbon::parse($groupedRows->last()->sla_time_out);

    //         $durationMinutes = $firstSlaTimeIn->diffInMinutes($lastSlaTimeOut);

    //         if ($durationMinutes < 180) {
    //             // Update all rows with this row number to 498
    //             StaffSequence::where('row', $row)
    //                 ->where('airport_id', $airportId)
    //                 ->whereDate('date', $date)
    //                 ->update(['row' => 498]);
    //         }
    //     }
    // }
    public function informationSlaBar($airportId, $date)
    {
        // $rows = StaffSequence::with(['slaService.airlineSla', 'shift'])
        //     ->whereNotNull('row')
        //     ->where('airport_id', $airportId)
        //     ->whereDate('date', $date)
        //     ->whereNotIn('row', [498])
        //     ->where('is_info', false)
        //     ->orderBy('row')
        //     ->orderBy('sla_time_in')
        //     ->get()
        //     ->groupBy('row');

        // foreach ($rows as $row => $eachrow) {
        //     $slarowdata = $eachrow->last();

        //     // Find or create separate info row
        //     $existingInfo = StaffSequence::where([
        //         'row'        => $row,
        //         'shift_id'   => $slarowdata->shift_id,
        //         'airport_id' => $airportId,
        //         'date'       => $date,
        //         'is_info'    => true,
        //     ])->first();

        //     $start_time = Carbon::parse($slarowdata->sla_time_out);
        //     $end_time   = $start_time->copy()->addMinutes(20);

        //     StaffSequence::updateOrCreate(
        //         [
        //             'row'        => $row,
        //             'shift_id'   => $slarowdata->shift_id,
        //             'airport_id' => $airportId,
        //             'date'       => $date,
        //             'is_info'    => true,
        //         ],
        //         [
        //             'airline_id'        => $slarowdata->airline_id,
        //             'flight_no'         => $slarowdata->flight_no,
        //             'flight_id'         => $slarowdata->flight_id,
        //             'sla_time_in'       => $start_time,
        //             'sla_time_out'      => $end_time,
        //             'total_hours'       => $slarowdata->total_hours,
        //             'working_hours'     => $slarowdata->working_hours,
        //             'total_gap_minutes' => $slarowdata->total_gap_minutes,
        //             'terminal_name'     => $slarowdata->terminal_name,
        //             'is_info'           => true,
        //             'is_active'         => true,
        //             'loop_count'        => 1,
        //         ]
        //     );
        // }
    }
    // public function informationSlaBar($airportId, $date)
    // {
    //     $rows = StaffSequence::with(['slaService.airlineSla', 'shift'])
    //         ->whereNotNull('row')
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotIn('row', [300, 499])
    //         ->whereHas('shift', function ($query) {
    //             $query->where('shift_name', '!=', 'Temp_shift');
    //         })
    //         ->orderBy('row')
    //         ->orderBy('sla_time_in')
    //         ->get()
    //         ->groupBy('row');

    //     foreach ($rows as $row => $eachrow) {
    //         $slarowdata = $eachrow->last();

    //         $start_time = Carbon::parse($slarowdata->sla_time_out);
    //         $end_time   = $start_time->copy()->addMinutes(20);

    //         // 🔄 Update if record exists, otherwise create new
    //         StaffSequence::updateOrCreate(
    //             [
    //                 'row'        => $row,
    //                 'shift_id'   => $slarowdata->shift_id,
    //                 'airport_id' => $airportId,
    //                 'date'       => $date,
    //                 'is_info'    => true, // Include this if you want uniqueness by info blocks only
    //             ],
    //             [
    //                 'airline_id'        => $slarowdata->airline_id,
    //                 'flight_no'         => $slarowdata->flight_no,
    //                 'flight_id'         => $slarowdata->flight_id,
    //                 'sla_time_in'       => $start_time,
    //                 'sla_time_out'      => $end_time,
    //                 'total_hours'       => $slarowdata->total_hours,
    //                 'working_hours'     => $slarowdata->working_hours,
    //                 'total_gap_minutes' => $slarowdata->total_gap_minutes,
    //                 'terminal_name'     => $slarowdata->terminal_name,
    //                 'is_info'           => true,
    //                 'is_active'         => true,
    //                 'loop_count'        => 1,
    //             ]
    //         );
    //     }
    // }

    // public function makingBreakTime($airportId, $date)
    // {
    //     $rows = StaffSequence::with('slaService.airlineSla', 'shift')
    //         ->whereNotNull('row')
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->where('shift_id', '!=', 11)
    //         ->whereNotIn('row', [300, 499])
    //         ->orderBy('row')
    //         ->orderBy('sla_time_in')
    //         ->get()
    //         ->groupBy('shift_id')
    //         ->map(fn($byShift) => $byShift->groupBy('row'));

    //     Log::info("Starting break time analysis for airport {$airportId} on {$date}");

    //     $rowsWithoutBreaks = [];
    //     $rowsWithBreaks = [];

    //     foreach ($rows as $shiftId => $shiftRows) {
    //         $shift = Shift::find($shiftId);
    //         if (!$shift) {
    //             Log::info("Shift {$shiftId} not found, skipping");
    //             continue;
    //         }

    //         Log::info("Processing shift {$shiftId} (Start: {$shift->start_time}, End: {$shift->end_time})");

    //         foreach ($shiftRows as $row => $slas) {
    //             $slas = $slas->sortBy('sla_time_in')->values();
    //             $totalDutyMinutes = $slas->sum(function($sla) {
    //                 return Carbon::parse($sla->sla_time_in)->diffInMinutes(Carbon::parse($sla->sla_time_out));
    //             });

    //             Log::info("Analyzing row {$row} with {$slas->count()} SLAs (Total duty: {$totalDutyMinutes} minutes)");

    //             if ($totalDutyMinutes < 360) {
    //                 Log::info("Skipping row {$row} - total duty time {$totalDutyMinutes} minutes is less than 6 hours");
    //                 continue;
    //             }

    //             $hasBreak = false;
    //             $continuousWorkSinceLastBreak = 0;
    //             $cumulativeWorkMinutes = 0;
    //             $shiftStart = Carbon::parse("{$date} {$shift->start_time}");

    //             for ($i = 0; $i < $slas->count(); $i++) {
    //                 $sla = $slas[$i];
    //                 $slaStart = Carbon::parse($sla->sla_time_in);
    //                 $slaEnd = Carbon::parse($sla->sla_time_out);
    //                 $slaDuration = $slaStart->diffInMinutes($slaEnd);

    //                 // Add SLA duration to continuous work
    //                 $continuousWorkSinceLastBreak += $slaDuration;
    //                 $cumulativeWorkMinutes += $slaDuration;

    //                 // Check gap with next SLA (if exists)
    //                 if ($i < $slas->count() - 1) {
    //                     $nextSlaStart = Carbon::parse($slas[$i+1]->sla_time_in);
    //                     $gap = $slaEnd->diffInMinutes($nextSlaStart);

    //                     // Consider gaps <30 mins as working time
    //                     if ($gap < 30) {
    //                         $continuousWorkSinceLastBreak += $gap;
    //                         $cumulativeWorkMinutes += $gap;
    //                         Log::info("Adding gap of {$gap} minutes to continuous work time (Total continuous: {$continuousWorkSinceLastBreak} mins)");
    //                         continue;
    //                     }

    //                     Log::info(sprintf(
    //                         "Row %d: Gap between SLA %d (%s to %s) and SLA %d (%s to %s) = %d minutes (Continuous work: %d mins)",
    //                         $row,
    //                         $sla->id,
    //                         $sla->sla_time_in,
    //                         $sla->sla_time_out,
    //                         $slas[$i+1]->id,
    //                         $slas[$i+1]->sla_time_in,
    //                         $slas[$i+1]->sla_time_out,
    //                         $gap,
    //                         $continuousWorkSinceLastBreak
    //                     ));

    //                     // Strict break eligibility check
    //                     if ($gap >= 30) {
    //                         // Case 1: Within first 6h cumulative
    //                         if ($cumulativeWorkMinutes <= 360) {
    //                             $hasBreak = true;
    //                             Log::info("Eligible: Break within first 6 hours");
    //                             $continuousWorkSinceLastBreak = 0;
    //                         }
    //                         // Case 2: Exactly after 6h continuous (including short gaps)
    //                         elseif ($continuousWorkSinceLastBreak >= 360 &&
    //                                $continuousWorkSinceLastBreak - $slaDuration <= 360) {
    //                             $hasBreak = true;
    //                             Log::info("Eligible: Break exactly after 6h continuous work");
    //                             $continuousWorkSinceLastBreak = 0;
    //                         }
    //                     }
    //                 }
    //             }

    //             if (!$hasBreak) {
    //                 $rowsWithoutBreaks[] = [
    //                     'row' => $row,
    //                     'shift_id' => $shiftId,
    //                     'total_duty_minutes' => $totalDutyMinutes,
    //                     'slas' => $slas->map(function($sla) {
    //                         return [
    //                             'id' => $sla->id,
    //                             'time_in' => $sla->sla_time_in,
    //                             'time_out' => $sla->sla_time_out,
    //                             'terminal_name' => $sla->terminal_name,
    //                             'airline_code' => $sla->slaService->airlineSla->airline_code ?? null
    //                         ];
    //                     })
    //                 ];
    //                 Log::warning("No eligible break found in row {$row}");
    //             } else {
    //                 $rowsWithBreaks[] = $row;
    //                 Log::info("Row {$row} meets break requirements");
    //             }
    //         }
    //     }

    //     return response()->json([
    //         'message' => 'Analysis completed',
    //         'rows_without_breaks' => $rowsWithoutBreaks,
    //         'rows_with_breaks' => $rowsWithBreaks,
    //         'total_without_breaks' => count($rowsWithoutBreaks),
    //         'total_with_breaks' => count($rowsWithBreaks)
    //     ]);
    // }

    // public function staffSequenceAutoAssign(Request $request)
    // {
    //     $request->validate([
    //         'airport_id' => 'required',
    //         'date'       => 'required|date'
    //     ]);

    //     $airportId = $request->get('airport_id');
    //     $date = Carbon::parse($request->get('date'))->toDateString();
    //     $excludedServices = [36, 56, 38, 57, 37]; // unwanted services
    //     $priorityServices = [34, 35, 39]; // services to prioritize

    //     // Step 1: Get all unassigned staff sequences
    //     $unassignedSequences = StaffSequence::with('slaService.airlineSla.services')
    //         ->whereNull('employee_id')
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotNull('sla_id')
    //         ->orderBy('sla_time_in')
    //         ->get();

    //     // Step 2: Get all employees of this airport
    //     $employees = Employee::with(['leaves', 'notAvailable', 'staffAirlineServices', 'staffSequence' => function ($q) use ($date) {
    //         $q->whereDate('date', $date);
    //     }])
    //         ->whereHas('staffAirports', function ($query) use ($airportId) {
    //             $query->where('airport_id', $airportId);
    //         })
    //         ->where('is_active', 1)
    //         ->get();

    //     $assignedTracker = []; // To prevent double assignment per flight+service
    //     $rowCounter = 1;

    //     // Group by flight
    //     $groupedSequences = $unassignedSequences->groupBy('flight_id');

    //     foreach ($groupedSequences as $flightId => $sequences) {
    //         // Prioritize sequences with service_id 34 or 35
    //         $sequences = $sequences->sortBy(function ($seq) use ($priorityServices) {
    //             $serviceId = optional($seq->slaService->airlineSla)->service_id;
    //             return in_array($serviceId, $priorityServices) ? 0 : 1;
    //         });

    //         foreach ($sequences as $sequence) {
    //             $airlineId = $sequence->airline_id;
    //             $serviceId = optional($sequence->slaService->airlineSla)->service_id;
    //             $sequenceStart = Carbon::parse($sequence->sla_time_in);
    //             $sequenceEnd = Carbon::parse($sequence->sla_time_out);

    //             $serviceName = optional($sequence->slaService->airlineSla->services)->id;
    //             if (!$serviceId || in_array(strtoupper($serviceName), $excludedServices)) {
    //                 $sequence->row = 500;
    //                 $sequence->save();
    //                 continue;
    //             }

    //             $trackerKey = $flightId . '_' . $serviceId;
    //             $assigned = false;

    //             foreach ($employees as $employee) {
    //                 // Prevent duplicate assignment for same flight+service
    //                 if (in_array($employee->id, $assignedTracker[$trackerKey] ?? [])) continue;

    //                 // Check time conflict
    //                 // $hasTimeConflict = $employee->staffSequence->contains(function ($existing) use ($sequenceStart, $sequenceEnd) {
    //                 //     $existingStart = Carbon::parse($existing->sla_time_in);
    //                 //     $existingEnd = Carbon::parse($existing->sla_time_out);
    //                 //     return $sequenceStart->lt($existingEnd) && $existingStart->lt($sequenceEnd);
    //                 // });

    //                 // if ($hasTimeConflict) continue;

    //                 // // Check idle time gap
    //                 // $lastAssigned = $employee->staffSequence->sortByDesc('sla_time_out')->first();
    //                 // if ($lastAssigned) {
    //                 //     $lastEndTime = Carbon::parse($lastAssigned->sla_time_out);
    //                 //     if ($this->isGapTooLargeSwap($lastEndTime, $sequenceStart)) {
    //                 //         continue;
    //                 //     }
    //                 // }

    //                 // Check 8-hour limit
    //                 $tempRow = $employee->staffSequence->push($sequence); // just clone the collection instead
    //                 $totalHours = $this->calculateRowTotalTimeSwap($tempRow);
    //                 if ($totalHours > 15) {
    //                     continue;
    //                 }
    //                 // $totalMinutes = $employee->staffSequence->reduce(function ($carry, $item) {
    //                 //     $start = Carbon::parse($item->sla_time_in);
    //                 //     $end = Carbon::parse($item->sla_time_out);
    //                 //     return $carry + $end->diffInMinutes($start);
    //                 // }, 0);
    //                 // $sequenceDuration = $sequenceEnd->diffInMinutes($sequenceStart);
    //                 // if (($totalMinutes + $sequenceDuration) > 480) {
    //                 //     continue;
    //                 // }

    //                 // Assign
    //                 $sequence->employee_id = $employee->id;
    //                 $sequence->row = $rowCounter++;
    //                 $sequence->save();

    //                 $assignedTracker[$trackerKey][] = $employee->id;
    //                 $employee->staffSequence->push($sequence);
    //                 $assigned = true;
    //                 break;
    //             }

    //             if (!$assigned) {
    //                 $sequence->row = 500;
    //                 $sequence->save();
    //             }
    //         }
    //     }

    //     return response()->json([
    //         'message' => 'Staff sequences assigned with priority and grouped by flight.',
    //     ]);
    // }



    // public function staffSequenceAutoAssign(Request $request)
    // {
    //     $request->validate([
    //         'airport_id' => 'required',
    //         'date'       => 'required|date'
    //     ]);

    //     $airportId = $request->get('airport_id');
    //     $date = Carbon::parse($request->get('date'))->toDateString();
    //     $excludedServices = [36, 56, 38, 57, 37]; // unwanted services

    //     // Step 1: Get all unassigned staff sequences
    //     $unassignedSequences = StaffSequence::with('slaService.airlineSla.services')
    //         ->whereNull('employee_id')
    //         ->where('airport_id', $airportId)
    //         ->whereDate('date', $date)
    //         ->whereNotNull('sla_id')
    //         ->orderBy('sla_time_in')
    //         ->get();

    //     // Step 2: Get all employees of this airport
    //     $employees = Employee::with(['leaves', 'notAvailable', 'staffAirlineServices', 'staffSequence' => function ($q) use ($date) {
    //         $q->whereDate('date', $date);
    //     }])
    //         ->whereHas('staffAirports', function ($query) use ($airportId) {
    //             $query->where('airport_id', $airportId);
    //         })
    //         ->where('is_active', 1)
    //         ->get();

    //     $assignedTracker = []; // To ensure one assignment per flight + service
    //     $rowCounter = 1;

    //     foreach ($unassignedSequences as $sequence) {
    //         $flightId  = $sequence->flight_id;
    //         $airlineId = $sequence->airline_id;
    //         $serviceId = optional($sequence->slaService->airlineSla)->service_id;
    //         $sequenceStart = Carbon::parse($sequence->sla_time_in);
    //         $sequenceEnd = Carbon::parse($sequence->sla_time_out);

    //         // Excluding unwanted services
    //         $serviceName = optional($sequence->slaService->airlineSla->services)->id;

    //         if (!$serviceId || in_array(strtoupper($serviceName), $excludedServices)) {
    //             $sequence->row = 500;
    //             $sequence->save();
    //             continue;
    //         }

    //         $trackerKey = $flightId . '_' . $serviceId;
    //         $assigned = false; // Track if anyone is assigned

    //         foreach ($employees as $employee) {
    //             // Prevent multiple assignments for same flight & service
    //             if (in_array($employee->id, $assignedTracker[$trackerKey] ?? [])) continue;

    //             // Check if employee has the required airline service
    //             // $hasService = $employee->staffAirlineServices
    //             //     ->where('airline_id', $airlineId)
    //             //     ->where('service_id', $serviceId)
    //             //     ->isNotEmpty();

    //             // if (!$hasService) continue;

    //             // Check time conflicts with already assigned sequences
    //             $hasTimeConflict = $employee->staffSequence->contains(function ($existing) use ($sequenceStart, $sequenceEnd) {
    //                 $existingStart = Carbon::parse($existing->sla_time_in);
    //                 $existingEnd = Carbon::parse($existing->sla_time_out);

    //                 return $sequenceStart->lt($existingEnd) && $existingStart->lt($sequenceEnd);
    //             });

    //             if ($hasTimeConflict) continue;


    //             // Get latest end time of this employee's existing sequences
    //             $lastAssigned = $employee->staffSequence->sortByDesc('sla_time_out')->first();

    //             if ($lastAssigned) {
    //                 $lastEndTime = Carbon::parse($lastAssigned->sla_time_out);

    //                 if ($this->isGapTooLargeSwap($lastEndTime, $sequenceStart)) {
    //                     continue; // Too much idle gap, skip this employee
    //                 }
    //             }

    //             // Check if assigning this sequence exceeds 8 hours of duty
    //             $totalMinutes = $employee->staffSequence->reduce(function ($carry, $item) {
    //                 $start = Carbon::parse($item->sla_time_in);
    //                 $end = Carbon::parse($item->sla_time_out);
    //                 return $carry + $end->diffInMinutes($start);
    //             }, 0);

    //             $sequenceDuration = $sequenceEnd->diffInMinutes($sequenceStart);

    //             if (($totalMinutes + $sequenceDuration) > 480) {
    //                 continue;
    //             }

    //             // assign the employee
    //             $sequence->employee_id = $employee->id;
    //             $sequence->row = $rowCounter++;
    //             $sequence->save();

    //             // Add this assignment to tracker
    //             $assignedTracker[$trackerKey][] = $employee->id;

    //             // Add it to their loaded staffSequence so future checks include this one
    //             $employee->staffSequence->push($sequence);
    //             $assigned = true;

    //             break; // Go to next unassigned sequence
    //         }
    //         // If no employee was assigned, mark row as 499
    //         if (!$assigned) {
    //             $sequence->row = 500;
    //             $sequence->save();
    //         }
    //     }

    //     return response()->json([
    //         'message' => 'Staff sequences assigned',
    //     ]);
    // }

    // public function staffSequenceAutoAssign(Request $request)
    // {
    //     $request->validate([
    //         'airport_id' => 'required',
    //         'date' => 'required'
    //     ]);

    //     $airport_id  = $request->get('airport_id');
    //     $date  = Carbon::parse($request->get('date'));


    //     // $getStaffSequencesLinesAll = StaffSequence::where('employee_id', null)
    //     //     ->where('airport_id', $airport_id)
    //     //     ->where('date', $date)
    //     //     ->where('sla_id', '!=', null)
    //     //     ->select('row')
    //     //     ->groupBy('row')
    //     //     ->get();

    //     // foreach ($getStaffSequencesLinesAll as $rowData) {

    //     //     $getStaffSequencesLines = StaffSequence::where('employee_id', null)
    //     //         ->where('airport_id', $airport_id)
    //     //         ->where('date', $date)
    //     //         ->where('row', $rowData->row)
    //     //         ->where('sla_id', '!=', null)
    //     //         ->get();

    //     //     if ($getStaffSequencesLines->isEmpty()) {
    //     //         continue;
    //     //     }

    //     //     // Get airline_id from first entry
    //     //     $airline_id = $getStaffSequencesLines->first()->airline_id;

    //     //     // Get a single employee for the whole row
    //     //     $employee = Employee::with('staffAirlineServices')
    //     //         ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
    //     //             $query->where('airline_id', $airline_id)
    //     //                 ->where('airport_id', $airport_id)
    //     //                 ->where('service_id', '!=', null);
    //     //         })
    //     //         ->where('is_active', 1)
    //     //         ->whereDoesntHave('staffSequence') // Ensure they are not already assigned
    //     //         ->first();

    //     //     if ($employee) {
    //     //         foreach ($getStaffSequencesLines as $sequence) {
    //     //             // Ensure the employee's service matches
    //     //             if ($employee->staffAirlineServices()
    //     //                 ->where('service_id', $sequence->slaService->airlineSla->service_id)
    //     //                 ->where('airline_id', $airline_id)->exists()
    //     //             ) {
    //     //                 StaffSequence::where('id', $sequence->id)
    //     //                     ->update(['employee_id' => $employee->id, 'row' => 0]);
    //     //             }
    //     //         }
    //     //     }
    //     // }







    //     // Step 1: Get all unassigned rows
    //     $getStaffSequencesLinesAll = StaffSequence::whereNull('employee_id')
    //         ->where('airport_id', $airport_id)
    //         ->where('date', $date)
    //         ->whereNotNull('sla_id')
    //         ->select('row')
    //         ->groupBy('row')
    //         ->orderBy('row')
    //         ->get();


    //     if ($getStaffSequencesLinesAll->isEmpty()) {
    //         Log::warning('No unassigned staff sequences found.');
    //         return;
    //     }

    //     // Step 2: Fetch all active employees who have a valid service
    //     $availableEmployees = Employee::with('staffAirlineServices')
    //         ->whereHas('staffAirlineServices', function ($query) use ($airport_id) {
    //             $query->where('airport_id', $airport_id)->whereNotNull('service_id');
    //         })
    //         ->where('is_active', 1)
    //         ->whereDoesntHave('staffSequence', function ($query) use ($airport_id, $date) {
    //             $query->where('airport_id', $airport_id)->whereDate('date', $date);
    //         })
    //         ->get();

    //     if ($availableEmployees->isEmpty()) {
    //         Log::error('No available employees found.');
    //         return;
    //     }

    //     // Step 3: Fetch already assigned employees
    //     $assignedEmployees = StaffSequence::whereNotNull('employee_id')
    //         ->where('airport_id', $airport_id)
    //         ->where('date', $date)
    //         ->pluck('employee_id')
    //         ->unique()
    //         ->toArray();


    //     // Step 4: Assign employees to rows
    //     foreach ($getStaffSequencesLinesAll as $rowData) {
    //         $getStaffSequencesLines = StaffSequence::whereNull('employee_id')
    //             ->where('airport_id', $airport_id)
    //             ->where('date', $date)
    //             ->where('row', $rowData->row)
    //             ->whereNotNull('sla_id')
    //             //->orderBy('flight_no')
    //             ->get();

    //         if ($getStaffSequencesLines->isEmpty()) {
    //             continue;
    //         }

    //         $airline_id = $getStaffSequencesLines->first()->airline_id;

    //         // Find a potential employee who is NOT assigned to any row
    //         // $assignedEmployee = null;

    //         // foreach ($availableEmployees as $employee) {
    //         //     if (in_array($employee->id, $assignedEmployees)) {
    //         //         continue; // Skip employees already assigned to a row
    //         //     }

    //         //     $canHandleAllServices = true;

    //         //     foreach ($getStaffSequencesLines as $sequence) {
    //         //         if (!$employee->staffAirlineServices()
    //         //             ->where('airline_id', $airline_id)
    //         //             ->where('service_id', $sequence->slaService->airlineSla->service_id)
    //         //             ->exists()) {
    //         //             $canHandleAllServices = false;
    //         //             break;
    //         //         }
    //         //     }

    //         //     if ($canHandleAllServices) {
    //         //         $assignedEmployee = $employee;
    //         //         break;
    //         //     }
    //         // }


    //         $assignedEmployee = null;

    //         foreach ($availableEmployees as $employee) {
    //             if (in_array($employee->id, $assignedEmployees)) {
    //                 continue; // Skip employees already assigned
    //             }

    //             $canHandleAllServices = true;
    //             $canHandleAtLeastOneService = false;

    //             foreach ($getStaffSequencesLines as $sequence) {
    //                 $serviceMatch = $employee->staffAirlineServices()
    //                     ->where('airline_id', $airline_id)
    //                     ->where('service_id', $sequence->slaService->airlineSla->service_id)
    //                     ->exists();

    //                 if ($serviceMatch) {
    //                     $canHandleAtLeastOneService = true; // Employee can handle at least one required service
    //                 } else {
    //                     $canHandleAllServices = false; // Employee cannot handle all required services
    //                 }
    //             }

    //             if ($canHandleAllServices) {
    //                 $assignedEmployee = $employee;
    //                 break; // Assign the best match and exit loop
    //             }
    //         }
    //         // If no employee matches **all** services, assign one who matches at least **one**
    //         if (!$assignedEmployee) {
    //             foreach ($availableEmployees as $employee) {
    //                 if (in_array($employee->id, $assignedEmployees)) {
    //                     continue;
    //                 }

    //                 foreach ($getStaffSequencesLines as $sequence) {
    //                     if ($employee->staffAirlineServices()
    //                         ->where('airline_id', $airline_id)
    //                         ->where('service_id', $sequence->slaService->airlineSla->service_id)
    //                         ->exists()
    //                     ) {
    //                         $assignedEmployee = $employee;
    //                         break 2; // Assign and exit both loops
    //                     }
    //                 }
    //             }
    //         }

    //         if ($assignedEmployee) {
    //             foreach ($getStaffSequencesLines as $sequence) {
    //                 StaffSequence::where('id', $sequence->id)
    //                     ->update(['employee_id' => $assignedEmployee->id, 'row' => 0]);
    //             }

    //             Log::info("Assigned employee ID {$assignedEmployee->id} to row {$rowData->row}");
    //             $assignedEmployees[] = $assignedEmployee->id; // Mark them as assigned
    //         }
    //     }





    //     // Step 5: Recheck unassigned services and assign available employees
    //     $unassignedServices = StaffSequence::whereNull('employee_id')
    //         ->where('airport_id', $airport_id)
    //         ->where('date', $date)
    //         ->whereNotNull('sla_id')
    //         ->orderBy('flight_no')
    //         ->get();



    //     // Get employees who are active, belong to the airport, and are not assigned yet
    //     $availableEmployees = Employee::with('staffAirlineServices')
    //         ->whereHas('staffAirlineServices', function ($query) use ($airport_id) {
    //             $query->where('airport_id', $airport_id)->whereNotNull('service_id');
    //         })
    //         ->where('is_active', 1)
    //         ->whereDoesntHave('staffSequence', function ($query) use ($airport_id, $date) {
    //             $query->where('airport_id', $airport_id)->whereDate('date', $date);
    //         })
    //         ->get();

    //     foreach ($unassignedServices as $service) {
    //         $airline_id = $service->airline_id;
    //         $service_id = $service->slaService->airlineSla->service_id;


    //         $assignedEmployee = null;

    //         foreach ($availableEmployees as $employee) {
    //             if (in_array($employee->id, $assignedEmployees)) {
    //                 continue; // Skip already assigned employees
    //             }

    //             // Check if employee belongs to the required service
    //             $serviceMatch = $employee->staffAirlineServices()
    //                 ->where('airline_id', $airline_id)
    //                 ->where('service_id', $service_id)
    //                 ->exists();

    //             if ($serviceMatch) {
    //                 $assignedEmployee = $employee;
    //                 break; // Assign and exit loop
    //             }
    //         }

    //         // Assign only if a matching employee is found
    //         if ($assignedEmployee) {
    //             StaffSequence::where('id', $service->id)
    //                 ->update(['employee_id' => $assignedEmployee->id, 'row' => 0]);

    //             Log::info("Assigned employee ID {$assignedEmployee->id} to service ID {$service_id}");
    //             //   $assignedEmployees[] = $assignedEmployee->id; // Mark as assigned
    //         } else {
    //             Log::info("No available employee found for service ID {$service_id} at airport ID {$airport_id}");
    //         }
    //     }











    //     // //Step 5: Recheck unassigned services and assign available employees
    //     // $unassignedServices = StaffSequence::whereNull('employee_id')
    //     //     ->where('airport_id', $airport_id)
    //     //     ->where('date', $date)
    //     //     ->whereNotNull('sla_id')
    //     //     ->orderBy('row')
    //     //     ->get();

    //     // foreach ($unassignedServices as $service) {
    //     //     $airline_id = $service->airline_id;
    //     //     $service_id = $service->slaService->airlineSla->service_id;

    //     //     $availableEmployees = Employee::with('staffAirlineServices')
    //     //         ->whereHas('staffAirlineServices', function ($query) use ($airport_id) {
    //     //             $query->where('airport_id', $airport_id)->whereNotNull('service_id');
    //     //         })
    //     //         ->where('is_active', 1)
    //     //         ->whereDoesntHave('staffSequence', function ($query) use ($airport_id, $date) {
    //     //             $query->where('airport_id', $airport_id)->whereDate('date', $date);
    //     //         })
    //     //         ->get();

    //     //     $availableEmployee = $availableEmployees->first(function ($emp) use ($airline_id, $service_id, $assignedEmployees) {
    //     //         return !in_array($emp->id, $assignedEmployees) &&
    //     //             $emp->user->staffAirlineServices()
    //     //             ->where('airline_id', $airline_id)
    //     //             ->where('service_id', $service_id)
    //     //             ->exists();
    //     //     });

    //     //     if ($availableEmployee) {
    //     //         StaffSequence::where('id', $service->id)
    //     //             ->update(['employee_id' => $availableEmployee->id, 'row' => 0]);

    //     //         Log::info("Assigned employee ID {$availableEmployee->id} to unassigned service {$service_id}");
    //     //         $assignedEmployees[] = $availableEmployee->id; // Mark them as assigned
    //     //     }
    //     // }

    //     // Step 5: Recheck unassigned services and assign available employees
    //     // $unassignedServices = StaffSequence::whereNull('employee_id')
    //     //     ->where('airport_id', $airport_id)
    //     //     ->where('date', $date)
    //     //     ->whereNotNull('sla_id')
    //     //     ->orderBy('row')
    //     //     ->get();

    //     // foreach ($unassignedServices as $service) {

    //     //     $get_new_emp = Employee::with('staffAirlineServices')
    //     //         ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
    //     //             $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', Null);
    //     //         })
    //     //         ->where('is_active', 1)
    //     //         ->whereDoesntHave('staffSequence')
    //     //         ->get();
    //     //     $airline_id = $service->airline_id;
    //     //     $service_id = $service->slaService->airlineSla->service_id;

    //     //     $availableEmployee = $get_new_emp->first(function ($emp) use ($airline_id, $service_id, $assignedEmployees) {
    //     //         return !in_array($emp->id, $assignedEmployees) &&
    //     //             $emp->user->staffAirlineServices()
    //     //                 ->where('airline_id', $airline_id)
    //     //                 ->where('service_id', $service_id)
    //     //                 ->exists();
    //     //     });

    //     //     if ($availableEmployee) {
    //     //         $employesnnn[] = ['employee_id'=> $availableEmployee->id, 'id'=> $service->id];

    //     //     }
    //     // }

    //     // foreach ($employesnnn as $item) {
    //     //     StaffSequence::where('id', $item['id'])->update(['employee_id' => $item['employee_id'] ,'row' => 0]);
    //     // }
    //     Log::info("Employee assignment process completed.");




    //     // // Step 5: Recheck unassigned services and assign available employees
    //     // $unassignedServices = StaffSequence::whereNull('employee_id')
    //     //     ->where('airport_id', $airport_id)
    //     //     ->where('date', $date)
    //     //     ->whereNotNull('sla_id')
    //     //     ->orderBy('row')
    //     //     ->get();

    //     // $assignedRows = []; // Track employees assigned per row
    //     // $employesnnn = [];

    //     // foreach ($unassignedServices as $service) {


    //     //     $airline_id = $service->airline_id;
    //     //     $service_id = $service->slaService->airlineSla->service_id;
    //     //     $row = $service->row;


    //     //     $get_new_emp = Employee::with('staffAirlineServices')
    //     //         ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
    //     //             $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->whereNotNull('service_id');
    //     //         })
    //     //         ->where('is_active', 1)
    //     //         ->whereDoesntHave('staffSequence')
    //     //         ->get();
    //     //     $availableEmployee = $get_new_emp->first(function ($emp) use ($airline_id, $service_id, $assignedEmployees, $assignedRows, $row) {
    //     //         return !in_array($emp->id, $assignedEmployees) &&
    //     //             (!isset($assignedRows[$row]) || !in_array($emp->id, $assignedRows[$row])) &&
    //     //             $emp->user->staffAirlineServices()
    //     //             ->where('airline_id', $airline_id)
    //     //             ->where('service_id', $service_id)
    //     //             ->exists();
    //     //     });

    //     //     if ($availableEmployee) {
    //     //         $employesnnn[] = ['employee_id' => $availableEmployee->id, 'id' => $service->id];
    //     //         $assignedRows[$row][] = $availableEmployee->id; // Track the assignment
    //     //     }
    //     // }

    //     // Assign employees to services
    //     // foreach ($employesnnn as $item) {
    //     //     StaffSequence::where('id', $item['id'])->update(['employee_id' => $item['employee_id'], 'row' => 0]);
    //     // }

    //     Log::info("Employee assignment process completed.");


    //     // Log::info("Employee assignment process completed with flight-based consistency.");
















    //     // // Step 1: Get all unassigned rows
    //     // $getStaffSequencesLinesAll = StaffSequence::whereNull('employee_id')
    //     //     ->where('airport_id', $airport_id)
    //     //     ->where('date', $date)
    //     //     ->whereNotNull('sla_id')
    //     //     ->select('row')
    //     //     ->groupBy('row')
    //     //     ->get();

    //     // if ($getStaffSequencesLinesAll->isEmpty()) {
    //     //     Log::warning('No unassigned staff sequences found.');
    //     //     return;
    //     // }

    //     // // Step 2: Fetch all active employees with valid services
    //     // $availableEmployees = Employee::with('staffAirlineServices')
    //     //     ->whereHas('staffAirlineServices', function ($query) use ($airport_id) {
    //     //         $query->where('airport_id', $airport_id)->whereNotNull('service_id');
    //     //     })
    //     //     ->where('is_active', 1)
    //     //     ->get();

    //     // if ($availableEmployees->isEmpty()) {
    //     //     Log::error('No available employees found.');
    //     //     return;
    //     // }

    //     // Log::info('Total available employees: ' . count($availableEmployees));

    //     // // Step 3: Assign employees to rows
    //     // foreach ($getStaffSequencesLinesAll as $rowData) {
    //     //     $getStaffSequencesLines = StaffSequence::whereNull('employee_id')
    //     //         ->where('airport_id', $airport_id)
    //     //         ->where('date', $date)
    //     //         ->where('row', $rowData->row)
    //     //         ->whereNotNull('sla_id')
    //     //         ->get();

    //     //     if ($getStaffSequencesLines->isEmpty()) {
    //     //         continue;
    //     //     }

    //     //     $airline_id = $getStaffSequencesLines->first()->airline_id;

    //     //     // Find a potential employee who can handle this row
    //     //     $assignedEmployee = null;

    //     //     foreach ($availableEmployees as $employee) {
    //     //         $canHandleAllServices = true;

    //     //         foreach ($getStaffSequencesLines as $sequence) {
    //     //             if (!$employee->staffAirlineServices()
    //     //                 ->where('airline_id', $airline_id)
    //     //                 ->where('service_id', $sequence->slaService->airlineSla->service_id)
    //     //                 ->exists()) {
    //     //                 $canHandleAllServices = false;
    //     //                 break;
    //     //             }
    //     //         }

    //     //         if ($canHandleAllServices) {
    //     //             $assignedEmployee = $employee;
    //     //             break;
    //     //         }
    //     //     }

    //     //     if ($assignedEmployee) {
    //     //         foreach ($getStaffSequencesLines as $sequence) {
    //     //             StaffSequence::where('id', $sequence->id)
    //     //                 ->update(['employee_id' => $assignedEmployee->id, 'row' => 0]);
    //     //         }

    //     //         Log::info("Assigned employee ID {$assignedEmployee->id} to row {$rowData->row}");
    //     //     }
    //     // }

    //     // // Step 4: Recheck unassigned services and assign available employees
    //     // $unassignedServices = StaffSequence::whereNull('employee_id')
    //     //     ->where('airport_id', $airport_id)
    //     //     ->where('date', $date)
    //     //     ->whereNotNull('sla_id')
    //     //     ->get();

    //     // foreach ($unassignedServices as $service) {
    //     //     $airline_id = $service->airline_id;
    //     //     $service_id = $service->slaService->airlineSla->service_id;

    //     //     $availableEmployee = $availableEmployees->first(function ($emp) use ($airline_id, $service_id) {
    //     //         return $emp->user->staffAirlineServices()
    //     //             ->where('airline_id', $airline_id)
    //     //             ->where('service_id', $service_id)
    //     //             ->exists();
    //     //     });

    //     //     if ($availableEmployee) {
    //     //         StaffSequence::where('id', $service->id)
    //     //             ->update(['employee_id' => $availableEmployee->id, 'row' => 0]);

    //     //         Log::info("Assigned employee ID {$availableEmployee->id} to unassigned service {$service_id}");
    //     //     }
    //     // }

    //     // Log::info("Employee assignment process completed.");




    //     //     $getStaffSequencesLinesAll = StaffSequence::where('employee_id', null)
    //     //                                     ->where('airport_id', $airport_id)
    //     //                                     ->where('date', $date)
    //     //                                     ->where('sla_id', '!=', null)
    //     //                                     ->select('row')
    //     //                                     ->groupBy('row')
    //     //                                     ->get();
    //     //     foreach ($getStaffSequencesLinesAll as $getStaffSequencesLinesAlls) {


    //     //     $getStaffSequencesLines = StaffSequence::where('employee_id', null)
    //     //                                     ->where('airport_id', $airport_id)
    //     //                                     ->where('date', $date)
    //     //                                     ->where('row', $getStaffSequencesLinesAlls->row)
    //     //                                     ->where('sla_id', '!=', null)
    //     //                                     ->get();

    //     //     $last_emp_id='';
    //     //     foreach ($getStaffSequencesLines as $key => $getStaffSequencesLine) {
    //     //         $airline_id = $getStaffSequencesLine->airline_id;
    //     //         if($key==0){
    //     //             $employee = Employee::with('staffAirlineServices')
    //     //                                 ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
    //     //                                     $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', Null);
    //     //                                 })
    //     //                                 ->where('is_active', 1)
    //     //                                 ->whereDoesntHave('staffSequence')
    //     //                                 ->first();


    //     //             if (isset($employee) && $employee->staffAirlineServices()->where('service_id', $getStaffSequencesLine->slaService->airlineSla->service_id)->where('airline_id', $airline_id)->exists()) {
    //     //                 $getStaffSequences = StaffSequence::where('id', $getStaffSequencesLine->id)
    //     //                                                         ->update(['employee_id' => $employee->id,'row'=>0]);
    //     //                 $last_emp_id= $employee->id;
    //     //             }


    //     //         }else{

    //     //                 $check_last_emp = Employee::with('staffAirlineServices')
    //     //                                 ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
    //     //                                     $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', Null);
    //     //                                 })
    //     //                     ->where('is_active', 1)
    //     //                     ->where('id', $last_emp_id)
    //     //                     ->first();
    //     //                 if (isset($check_last_emp) && $check_last_emp->user->staffAirlineServices()->where('service_id', $getStaffSequencesLine->slaService->airlineSla->service_id)->where('airline_id', $airline_id)->exists()) {

    //     //                         $getStaffSequences = StaffSequence::where('id', $getStaffSequencesLine->id)
    //     //                                                         ->update(['employee_id' => $last_emp_id,'row'=>0]);
    //     //                 }else {
    //     //                     $get_new_emp = Employee::with('staffAirlineServices')
    //     //                                 ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
    //     //                                     $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', Null);
    //     //                                 })
    //     //                     ->where('is_active', 1)
    //     //                   //  ->whereDoesntHave('staffSequence')
    //     //                     ->first();
    //     //                     if (isset($get_new_emp) && $get_new_emp->user->staffAirlineServices()->where('service_id', $getStaffSequencesLine->slaService->airlineSla->service_id)->where('airline_id', $airline_id)->exists()) {

    //     //                         $getStaffSequences = StaffSequence::where('id', $getStaffSequencesLine->id)
    //     //                                                             ->update(['employee_id' => $get_new_emp->id,'row'=>0]);

    //     //                     }
    //     //                 }

    //     //         }



    //     //     }
    //     // }
    //     return;
    //     foreach ($getStaffSequencesLines as $key => $getStaffSequencesLine) {
    //         $getStaffSequences = StaffSequence::where('employee_id', null)->where('airport_id', $airport_id)
    //             ->where('date', $date)
    //             ->where('row', $getStaffSequencesLine->row)
    //             ->where('sla_id', '!=', null)
    //             ->get();


    //         foreach ($getStaffSequences as  $getStaffSequence) {

    //             $airline_id = $getStaffSequence->airline_id;
    //             //  $employee_id= $getStaffSequence->employee_id;

    //             $employee = Employee::with('staffAirlineServices')
    //                 ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
    //                     $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', Null);
    //                 })
    //                 ->where('is_active', 1)
    //                 //->where('id', $employee_id)
    //                 ->first();

    //             if (isset($employee) && $employee->staffAirlineServices()->where('service_id', $getStaffSequence->slaService->airlineSla->service_id)->where('airline_id', $airline_id)->exists()) {
    //                 $checkEmp = StaffSequence::where('employee_id', '!=', null)->where('row', $getStaffSequencesLine->row)->where('airport_id', $airport_id)->where('date', $date)->where('sla_id', '!=', null)->first();
    //                 //$checkEmp = StaffSequence::where('id', $getStaffSequence->id)->first();
    //                 if (isset($checkEmp) && $checkEmp->row == $getStaffSequence->row) {
    //                     StaffSequence::where('id', $getStaffSequence->id)->update(['employee_id' => $employee->id, 'row' => 0]);
    //                 }
    //             } else {
    //                 // $getStaffSequences = StaffSequence::where('id', $getStaffSequence->id)
    //                 //     ->update(['employee_id' => null]);
    //             }
    //         }
    //     }
    //     return 'ok';

    //     // $getStaffSequences = StaffSequence::where('employee_id', null)
    //     //                                     ->where('airport_id', $airport_id)
    //     //                                     ->where('date', $date)
    //     //                                     ->where('row', $getStaffSequencesLine->row)
    //     //                                     ->where('sla_id', '!=', null)
    //     //                                     ->get();

    //     // foreach ($getStaffSequences as  $getStaffSequence) {
    //     //     $airline_id = $getStaffSequence->airline_id;
    //     //     $employee_id= $employees[$key]->id;

    //     //     $employee = Employee::with('staffAirlineServices')
    //     //     ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
    //     //         $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', Null);
    //     //     })
    //     //         ->where('is_active', 1)
    //     //         ->where('id', $employee_id)
    //     //         ->first();

    //     //     if (isset($employee) && $employee->staffAirlineServices()->where('service_id', $getStaffSequence->slaService->airlineSla->service_id)->where('airline_id', $airline_id)->exists()) {
    //     //         $getStaffSequences = StaffSequence::where('id', $getStaffSequence->id)
    //     //             ->update(['employee_id' => $employee_id, 'row' => 0]);
    //     //     } else {
    //     //         $left = 1;
    //     //     }
    //     // }
    //     //  }

    //     return $getStaffSequencesLines;

    //     $employees      = Employee::with(['leaves', 'notAvailable'])
    //         ->wherehas('user', function ($query) use ($airport_id) {
    //             $query->where('airport_id', $airport_id);
    //         })
    //         ->where('is_active', 1)
    //         ->get();

    //     $left = 0;
    //     foreach ($getStaffSequences as $key => $getStaffSequence) {
    //         $airline_id = $getStaffSequence->airline_id;


    //         $employee = Employee::with('staffAirlineServices')
    //             ->whereHas('staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
    //                 $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', Null);
    //             })
    //             ->where('is_active', 1)
    //             ->where('id', $employee_id)
    //             ->first();

    //         if (isset($employee) && $employee->staffAirlineServices()->where('service_id', $getStaffSequence->slaService->airlineSla->service_id)->where('airline_id', $airline_id)->exists()) {
    //             $getStaffSequences = StaffSequence::where('id', $getStaffSequence->id)
    //                 ->update(['employee_id' => $employee_id, 'row' => 0]);
    //         } else {
    //             $left = 1;
    //         }
    //     }
    // }


    // public function createStaffSequence($airport_id, $startDate, $endDate, $group_id)
    // {

    //     $jsonData    = [];
    //     $date        = Carbon::parse($startDate)->format('Y-m-d');
    //     StaffSequence::where('date', $date)->where('airport_id', $airport_id)->delete();
    //     $sla_flights = $this->filghtSlaService->getSlaTimeLine($airport_id, $startDate, $endDate, $group_id);
    //     if ($sla_flights) {
    //         foreach ($sla_flights as $sla_flight) {
    //             $display = 1;
    //             if ($sla_flight->turnaround_service == 1) {
    //                 $turn_paired = $this->filghtSlaService->getTurnPaired($sla_flight->flight_info, $startDate, $endDate);
    //                 if ($turn_paired) {
    //                     $scheduled_times = $this->calculateTurnaroundFlightTime($sla_flight->std, $turn_paired->sta, $turn_paired->turn_report_type, $turn_paired->turn_release_type, $sla_flight->turn_report_type, $sla_flight->turn_release_type, $sla_flight->turn_release_time, $sla_flight->turn_report_time, $turn_paired->turn_report_time, $turn_paired->turn_release_time);
    //                 } else {
    //                     $display = 0;
    //                 }
    //             } else {
    //                 $scheduled_times = $this->calculateFlightTime($sla_flight->std, $sla_flight->sta, $sla_flight->arr_report_type, $sla_flight->arr_release_type, $sla_flight->dep_report_type, $sla_flight->dep_release_type, $sla_flight->dep_release_time, $sla_flight->dep_report_time, $sla_flight->arr_report_time, $sla_flight->arr_release_time, $sla_flight->departure_service, $sla_flight->arrival_service);
    //             }
    //             if ($display) {
    //                 $departureTime      = Carbon::parse($scheduled_times['startTime'])->addSeconds(45);
    //                 $arrivalTime        = Carbon::parse($scheduled_times['endTime'])->subSeconds(45);
    //                 $arrival_count      = $sla_flight->arr_staff_req ?? 0;
    //                 $turnaround_count   = $sla_flight->turn_staff_req ?? 0;
    //                 $departure_count    = $sla_flight->dep_staff_req ?? 0;
    //                 $staff_count        = $sla_flight->staff_count ?? 0;
    //                 $loop_count         = $arrival_count + $departure_count + $turnaround_count;
    //                 if ($loop_count > $staff_count) {
    //                     $loop_count     = $loop_count - $staff_count;
    //                 }

    //                 for ($i = 1; $i <= $loop_count; $i++) {
    //                     $jsonData[] = [
    //                         'date'                => $date,
    //                         'sla_time_in'         => Carbon::parse($departureTime)->format('Y-m-d H:i'),
    //                         'sla_time_out'        => Carbon::parse($arrivalTime)->format('Y-m-d H:i'),
    //                         'sla_id'              => $sla_flight->service_id,
    //                         'airline_id'          => $sla_flight->airline_id,
    //                         'flight_no'           => $sla_flight->flight_info,
    //                         'flight_id'           => $sla_flight->flight_id,
    //                         'airport_id'          => $airport_id,
    //                         'loop_count'          => $i,
    //                         'dep_service'         => $sla_flight->departure_service ?? 0,
    //                         'arr_service'         => $sla_flight->arrival_service ?? 0,
    //                         'turn_around_service' => $sla_flight->turnaround_service ?? 0,
    //                         'is_active'           => 1,
    //                         'created_at'          => now(),
    //                         'updated_at'          => now(),
    //                     ];
    //                 }
    //             }
    //         }
    //     }
    //     if ($jsonData) {
    //         StaffSequence::insert($jsonData);
    //     }

    //     $servicesDraffs = StaffSequence::with('slaService.airlineSla')
    //     ->where('row', null)
    //     ->where('date', $date)
    //         ->where('airport_id', $airport_id)
    //         ->get();

    //     $servicesDraffs->map(function ($servicesDraff) {
    //         $updateFromDraff = StaffSequencesDraff::where('airport_id', $servicesDraff->airport_id)
    //             ->where('flight_no', $servicesDraff->flight_no)
    //             ->where('sla_id', $servicesDraff->sla_id)
    //             ->where('airline_id', $servicesDraff->airline_id)
    //             ->where('dep_service', $servicesDraff->dep_service)
    //             ->where('arr_service', $servicesDraff->arr_service)
    //             ->where('turn_around_service', $servicesDraff->turn_around_service)
    //             ->where('loop_count', $servicesDraff->loop_count)
    //             ->first();

    //         if ($updateFromDraff) {
    //             $servicesDraff->row = $updateFromDraff->row;
    //             $servicesDraff->save();
    //         }
    //     });



    //     // Fetch services ordered by flight and time
    //     $services = StaffSequence::with('slaService.airlineSla')
    //     ->where('row', null)
    //     ->where('date', $date)
    //         ->where('airport_id', $airport_id)
    //         ->get();
    //     if (count($services) > 0) {
    //         $services = $services->sortBy(function ($service) {
    //             return [
    //                 Carbon::parse($service->sla_time_in),
    //                 $service->loop_count,
    //                 $service->slaService->airlineSla->services->position ?? 50,
    //                 $service->flight_id,
    //             ];
    //         });

    //         $rows = []; // Array to store row data
    //         $rowCounter = 1; // Start row numbering at 1

    //         // Separate services with IDs 38, 57, and 37 for later assignment
    //         $specialServices = $services->filter(function ($service) {
    //             return in_array($service->slaService->airlineSla->service_id, [38, 57]);
    //         });
    //         $service37 = $services->filter(function ($service) {
    //             return $service->slaService->airlineSla->service_id == 37;
    //         });
    //         $otherServices = $services->reject(function ($service) {
    //             return in_array($service->slaService->airlineSla->service_id, [36, 56, 38, 57, 37]);
    //         });
    //         $otherServices2 = $services->filter(function ($service) {
    //             return in_array($service->slaService->airlineSla->service_id, [36, 56]);
    //         });

    //         // Function to calculate the total time for a row, including gaps
    //         function calculateRowTotalTime($row)
    //         {
    //             $totalTime = 0;
    //             $lastEndTime = null;

    //             foreach ($row as $service) {
    //                 $startTime = Carbon::parse($service->sla_time_in);
    //                 $endTime = Carbon::parse($service->sla_time_out);

    //                 if ($lastEndTime && $startTime->gt($lastEndTime)) {
    //                     $totalTime += $startTime->diffInMinutes($lastEndTime);
    //                 }

    //                 $totalTime += $startTime->diffInMinutes($endTime);
    //                 $lastEndTime = $endTime;
    //             }

    //             return $totalTime / 60; // Convert to hours
    //         }

    //         // Function to check for time overlaps
    //         function isOverlap($timeIn, $timeOut, $row)
    //         {
    //             foreach ($row as $assignedService) {
    //                 $existingIn = Carbon::parse($assignedService->sla_time_in);
    //                 $existingOut = Carbon::parse($assignedService->sla_time_out);

    //                 if ($timeIn->lt($existingOut) && $timeOut->gt($existingIn)) {
    //                     return true;
    //                 }
    //             }
    //             return false;
    //         }

    //         // Function to check if a row contains services with specific service IDs
    //         function containsSpecificService($row, $serviceIds)
    //         {
    //             foreach ($row as $service) {
    //                 if (in_array($service->slaService->airlineSla->service_id, $serviceIds)) {
    //                     return true;
    //                 }
    //             }
    //             return false;
    //         }

    //         // Function to check if a gap exceeds 1 hour
    //         function isGapTooLarge($lastEndTime, $currentStartTime)
    //         {
    //             return $lastEndTime && $currentStartTime->diffInMinutes($lastEndTime) > 60;
    //         }

    //         // Function to check if a row contains 5 or more services, specifically for ID 56
    //         function isMaxServicesReached($row, $serviceId)
    //         {
    //             if ($serviceId == 56) {
    //                 return count($row) >= 10; // Allow no more than 5 services of ID 56 in a row
    //             }
    //             return false;
    //         }




    //         // Assign general and specific services (other than 38, 57, and 37)
    //         foreach ($otherServices as $service) {
    //             // if($service->loop_count>1){
    //             $timeIn = Carbon::parse($service->sla_time_in);
    //             $timeOut = Carbon::parse($service->sla_time_out);
    //             $serviceId = $service->slaService->airlineSla->service_id;

    //             $assignedRow = null;

    //             // Handling for overlapping services (36, 56)
    //             if (in_array($serviceId, [56])) {
    //                 $assignedRow = null;

    //                 // Try to find a row that contains a service of ID 56 but not exceeding 5 services
    //                 foreach ($rows as $rowNumber => $row) {
    //                     if (!containsSpecificService($row, [34, 35]) &&  containsSpecificService($row, [56])) {
    //                         //if (!containsSpecificService($row, [34, 35]) &&  containsSpecificService($row, [56]) && !isMaxServicesReached($row, $serviceId)) {
    //                         $rowTotalTime = calculateRowTotalTime($row);
    //                         $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //                         if (($rowTotalTime + $newServiceTime) <= 10) {
    //                             $assignedRow = $rowNumber;
    //                             break;
    //                         }
    //                     }
    //                 }

    //                 // If no row found, create a new one
    //                 if (is_null($assignedRow)) {
    //                     $assignedRow = $rowCounter++;
    //                     $rows[$assignedRow] = [];
    //                 }
    //             } elseif (in_array($serviceId, [36])) {
    //                 foreach ($rows as $rowNumber => $row) {
    //                     if (containsSpecificService($row, [36])) {
    //                         $rowTotalTime = calculateRowTotalTime($row);
    //                         $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;
    //                         if (($rowTotalTime + $newServiceTime) <= 10) {
    //                             $assignedRow = $rowNumber;
    //                             break;
    //                         }
    //                     }
    //                 }
    //                 if (is_null($assignedRow)) {
    //                     $assignedRow = $rowCounter++;
    //                     $rows[$assignedRow] = [];
    //                 }
    //             }
    //             // Handling for general services (other than 37, 36, 56)
    //             else {
    //                 foreach ($rows as $rowNumber => $row) {
    //                     if (containsSpecificService($row, [37])) {
    //                         continue;
    //                     }

    //                     $rowTotalTime = calculateRowTotalTime($row);
    //                     $lastService = end($row);
    //                     $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

    //                     if (!isGapTooLarge($lastEndTime, $timeIn) && !isOverlap($timeIn, $timeOut, $row)) {
    //                         $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //                         if (($rowTotalTime + $newServiceTime) <= 10) {
    //                             $assignedRow = $rowNumber;
    //                             break;
    //                         }
    //                     }
    //                 }
    //                 if (is_null($assignedRow)) {
    //                     $assignedRow = $rowCounter++;
    //                     $rows[$assignedRow] = [];
    //                 }
    //             }

    //             // Assign the service to the row
    //             $rows[$assignedRow][] = $service;

    //             // Update the database with the row assignment
    //             DB::table('staff_sequences')
    //             ->where('id', $service->id)
    //                 ->update(['row' => $assignedRow]);
    //             // }
    //         }


    //         // Assign general and specific services (other than 38, 57, and 37)
    //         foreach ($otherServices2 as $service) {
    //             $timeIn = Carbon::parse($service->sla_time_in);
    //             $timeOut = Carbon::parse($service->sla_time_out);
    //             $serviceId = $service->slaService->airlineSla->service_id;

    //             $assignedRow = null;

    //             // Handling for overlapping services (36, 56)
    //             if (in_array($serviceId, [56])) {
    //                 $assignedRow = null;

    //                 // Try to find a row that contains a service of ID 56 but not exceeding 5 services
    //                 foreach ($rows as $rowNumber => $row) {
    //                     if (!containsSpecificService($row, [34, 35]) &&  containsSpecificService($row, [56])) {
    //                         //if (!containsSpecificService($row, [34, 35]) &&  containsSpecificService($row, [56]) && !isMaxServicesReached($row, $serviceId)) {
    //                         $rowTotalTime = calculateRowTotalTime($row);
    //                         $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //                         if (($rowTotalTime + $newServiceTime) <= 10) {
    //                             $assignedRow = $rowNumber;
    //                             break;
    //                         }
    //                     }
    //                 }

    //                 // If no row found, create a new one
    //                 if (is_null($assignedRow)) {
    //                     $assignedRow = $rowCounter++;
    //                     $rows[$assignedRow] = [];
    //                 }
    //             } elseif (in_array($serviceId, [36])) {
    //                 foreach ($rows as $rowNumber => $row) {
    //                     if (containsSpecificService($row, [36])) {
    //                         $rowTotalTime = calculateRowTotalTime($row);
    //                         $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //                         if (($rowTotalTime + $newServiceTime) <= 8) {
    //                             $assignedRow = $rowNumber;
    //                             break;
    //                         }
    //                     }
    //                 }
    //                 if (is_null($assignedRow)) {
    //                     $assignedRow = $rowCounter++;
    //                     $rows[$assignedRow] = [];
    //                 }
    //             }
    //             // Handling for general services (other than 37, 36, 56)
    //             else {
    //                 foreach ($rows as $rowNumber => $row) {
    //                     if (containsSpecificService($row, [37])) {
    //                         continue;
    //                     }

    //                     $rowTotalTime = calculateRowTotalTime($row);
    //                     $lastService = end($row);
    //                     $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

    //                     if (!isGapTooLarge($lastEndTime, $timeIn) && !isOverlap($timeIn, $timeOut, $row)) {
    //                         $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //                         if (($rowTotalTime + $newServiceTime) <= 8) {
    //                             $assignedRow = $rowNumber;
    //                             break;
    //                         }
    //                     }
    //                 }
    //                 if (is_null($assignedRow)) {
    //                     $assignedRow = $rowCounter++;
    //                     $rows[$assignedRow] = [];
    //                 }
    //             }

    //             // Assign the service to the row
    //             $rows[$assignedRow][] = $service;

    //             // Update the database with the row assignment
    //             DB::table('staff_sequences')
    //             ->where('id', $service->id)
    //                 ->update(['row' => $assignedRow]);
    //         }

    //         // Assign service 37 at the end using the same logic as before
    //         foreach ($service37 as $service) {
    //             $timeIn = Carbon::parse($service->sla_time_in);
    //             $timeOut = Carbon::parse($service->sla_time_out);
    //             $assignedRow = null;

    //             // Check for already assigned rows for 37 services
    //             foreach ($rows as $rowNumber => $row) {
    //                 if (containsSpecificService($row, [37]) && !isOverlap($timeIn, $timeOut, $row)) {
    //                     $rowTotalTime = calculateRowTotalTime($row);
    //                     $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //                     if (($rowTotalTime + $newServiceTime) <= 16) {
    //                         $assignedRow = $rowNumber;
    //                         break;
    //                     }
    //                 }
    //             }

    //             // If no row found, create a new one
    //             if (is_null($assignedRow)) {
    //                 $assignedRow = $rowCounter++;
    //                 $rows[$assignedRow] = [];
    //             }

    //             // Assign the service to the row
    //             $rows[$assignedRow][] = $service;

    //             // Update the database with the row assignment
    //             DB::table('staff_sequences')
    //             ->where('id', $service->id)
    //                 ->update(['row' => $assignedRow]);
    //         }

    //         //  / Assign service 37 at the end using the same logic as before
    //         foreach ($specialServices as $service) {
    //             $timeIn = Carbon::parse($service->sla_time_in);
    //             $timeOut = Carbon::parse($service->sla_time_out);
    //             $assignedRow = null;

    //             // Check for already assigned rows for 37 services
    //             foreach ($rows as $rowNumber => $row) {
    //                 if (containsSpecificService($row, [38, 57]) && !isOverlap($timeIn, $timeOut, $row)) {
    //                     $rowTotalTime = calculateRowTotalTime($row);
    //                     $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //                     if (($rowTotalTime + $newServiceTime) <= 12) {
    //                         $assignedRow = $rowNumber;
    //                         break;
    //                     }
    //                 }
    //             }

    //             // If no row found, create a new one
    //             if (is_null($assignedRow)) {
    //                 $assignedRow = $rowCounter++;
    //                 $rows[$assignedRow] = [];
    //             }

    //             // Assign the service to the row
    //             $rows[$assignedRow][] = $service;

    //             // Update the database with the row assignment
    //             DB::table('staff_sequences')
    //             ->where('id', $service->id)
    //                 ->update(['row' => $assignedRow]);
    //         }





    //         // Fetch services ordered by flight and time
    //         // $filghtServices = StaffSequence::where('date', $date)
    //         //         ->where('airport_id', $airport_id)
    //         //         ->select('flight_id', 'loop_count')
    //         //         ->groupBy('flight_id', 'loop_count')
    //         //         ->get();
    //         //         // Assuming $filghtServices is already populated
    //         //         foreach ($filghtServices as $filghtService) {
    //         //             // Fetch services flights for the current flight
    //         //             $servicesFlights = StaffSequence::with('slaService.airlineSla')->where('date', $date)
    //         //             ->where('airport_id', $airport_id)
    //         //             ->where('flight_id', $filghtService->flight_id)  // Assuming flight_id is always 36972
    //         //             ->where('loop_count', $filghtService->loop_count)
    //         //             ->orderBy('loop_count')
    //         //             ->get();

    //         //             $servicesFlights = $servicesFlights->filter(function ($service) {
    //         //                 return in_array($service->slaService->airlineSla->service_id, [34, 35, 39]);
    //         //             });
    //         //             // Check if there are any services for the current flight
    //         //             if (isset($servicesFlights[0]) && $servicesFlights->isNotEmpty()) {
    //         //                 // Get the row from the first service flight
    //         //                 $row = $servicesFlights[0]->row;

    //         //                 // Update the row for all services of the same flight
    //         //                 $servicesFlights->each(function ($servicesFlight) use ($row) {
    //         //                     $servicesFlight->row = $row;
    //         //                     $servicesFlight->save();
    //         //                 });
    //         //             }
    //         //         }




    //         // $flightServices = StaffSequence::where('date', $date)
    //         // ->where('airport_id', $airport_id)
    //         // ->select('flight_id', 'loop_count')
    //         // ->groupBy('flight_id', 'loop_count')
    //         // ->get();

    //         // // Assuming $flightServices is already populated
    //         // foreach ($flightServices as $flightService) {
    //         //     // Fetch services flights for the current flight, ordered by sla_time_in
    //         //     $servicesFlights = StaffSequence::with('slaService.airlineSla')
    //         //     ->where('date', $date)
    //         //     ->where('airport_id', $airport_id)
    //         //     ->where('flight_id', $flightService->flight_id)
    //         //     ->where('loop_count', $flightService->loop_count)
    //         //     ->orderBy('sla_time_in')  // Order by sla_time_in to process services in the correct order
    //         //     ->get();

    //         //     $servicesFlights = $servicesFlights->filter(function ($service) {
    //         //         return in_array($service->slaService->airlineSla->service_id, [34, 35, 39]);
    //         //     });

    //         //     // Check if there are any services for the current flight
    //         //     if ($servicesFlights->isNotEmpty()) {
    //         //         // Loop through each service flight and assign rows
    //         //         foreach ($servicesFlights as $serviceFlight) {
    //         //             $timeIn = Carbon::parse($serviceFlight->sla_time_in);
    //         //             $timeOut = Carbon::parse($serviceFlight->sla_time_out);
    //         //             $assignedRow = null;

    //         //             // Loop through existing rows and check for overlap
    //         //             foreach ($rows as $rowNumber => $rowServices) {
    //         //                 if (!isOverlap($timeIn, $timeOut, $rowServices)) {
    //         //                     // Assign to this row if no overlap is found
    //         //                     $assignedRow = $rowNumber;
    //         //                     break;
    //         //                 }
    //         //             }

    //         //             // If no row found or overlap occurs, create a new row
    //         //             if (is_null($assignedRow)) {
    //         //                 $assignedRow = $rowCounter++;
    //         //                 $rows[$assignedRow] = [];
    //         //             }

    //         //             // Assign the service to the row
    //         //             $serviceFlight->row = $assignedRow;
    //         //             $serviceFlight->save();

    //         //             // Add the service to the assigned row
    //         //             $rows[$assignedRow][] = $serviceFlight;
    //         //         }
    //         //     }
    //         // }


    //     }

    //     echo "Services have been assigned to rows.";


    //     // // Fetch services ordered by flight and time
    //     // $services = StaffSequence::with('slaService.airlineSla')
    //     //     ->where('row', null)
    //     //     ->where('date', $date)
    //     //     ->get();
    //     // $services = $services->sortBy(function ($service) {
    //     //     return [
    //     //         Carbon::parse($service->sla_time_in),         // Sort by sla_time_in
    //     //         $service->loop_count,                          // Sort by flight_id
    //     //         $service->slaService->airlineSla->services->position ?? 50,  // Sort by service_id
    //     //         $service->flight_id,                          // Sort by flight_id
    //     //     ];
    //     // });

    //     // $rows = []; // Array to store row data
    //     // $rowCounter = 1; // Start row numbering at 1

    //     // // Separate services with IDs 38, 57, and 37 for later assignment
    //     // $specialServices = $services->filter(function ($service) {
    //     //     return in_array($service->slaService->airlineSla->service_id, [38, 57]);
    //     // });
    //     // $service37 = $services->filter(function ($service) {
    //     //     return $service->slaService->airlineSla->service_id == 37;
    //     // });
    //     // $otherServices2 = $services->reject(function ($service) {
    //     //     return in_array($service->slaService->airlineSla->service_id, [34, 35, 39, 38, 57, 37]);
    //     // });
    //     // $otherServices = $services->filter(function ($service) {
    //     //     return in_array($service->slaService->airlineSla->service_id, [34, 35, 39]);
    //     // });

    //     // // Function to calculate the total time for a row, including gaps
    //     // function calculateRowTotalTime($row)
    //     // {
    //     //     $totalTime = 0;
    //     //     $lastEndTime = null;

    //     //     foreach ($row as $service) {
    //     //         $startTime = Carbon::parse($service->sla_time_in);
    //     //         $endTime = Carbon::parse($service->sla_time_out);

    //     //         if ($lastEndTime && $startTime->gt($lastEndTime)) {
    //     //             $totalTime += $startTime->diffInMinutes($lastEndTime);
    //     //         }

    //     //         $totalTime += $startTime->diffInMinutes($endTime);
    //     //         $lastEndTime = $endTime;
    //     //     }

    //     //     return $totalTime / 60; // Convert to hours
    //     // }

    //     // // Function to check for time overlaps
    //     // function isOverlap($timeIn, $timeOut, $row)
    //     // {
    //     //     foreach ($row as $assignedService) {
    //     //         $existingIn = Carbon::parse($assignedService->sla_time_in);
    //     //         $existingOut = Carbon::parse($assignedService->sla_time_out);

    //     //         if ($timeIn->lt($existingOut) && $timeOut->gt($existingIn)) {
    //     //             return true;
    //     //         }
    //     //     }
    //     //     return false;
    //     // }

    //     // // Function to check if a row contains services with specific service IDs
    //     // function containsSpecificService($row, $serviceIds)
    //     // {
    //     //     foreach ($row as $service) {
    //     //         if (in_array($service->slaService->airlineSla->service_id, $serviceIds)) {
    //     //             return true;
    //     //         }
    //     //     }
    //     //     return false;
    //     // }

    //     // // Function to check if a gap exceeds 1 hour
    //     // function isGapTooLarge($lastEndTime, $currentStartTime)
    //     // {
    //     //     return $lastEndTime && $currentStartTime->diffInMinutes($lastEndTime) > 60;
    //     // }

    //     // function isGapTooLargeForOther($lastEndTime, $currentStartTime)
    //     // {
    //     //     return $lastEndTime && $currentStartTime->diffInMinutes($lastEndTime) > 120;
    //     // }

    //     // // Function to check if a row contains 5 or more services, specifically for ID 56
    //     // function isMaxServicesReached($row, $serviceId)
    //     // {
    //     //     if ($serviceId == 56) {
    //     //         return count($row) >= 10; // Allow no more than 5 services of ID 56 in a row
    //     //     }
    //     //     return false;
    //     // }

    //     // // Assign general and specific services (other than 38, 57, and 37)
    //     // foreach ($otherServices as $service) {
    //     //     $timeIn = Carbon::parse($service->sla_time_in);
    //     //     $timeOut = Carbon::parse($service->sla_time_out);
    //     //     $serviceId = $service->slaService->airlineSla->service_id;

    //     //     $assignedRow = null;

    //     //     foreach ($rows as $rowNumber => $row) {

    //     //         $rowTotalTime = calculateRowTotalTime($row);
    //     //         $lastService = end($row);
    //     //         $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

    //     //         if (!isGapTooLarge($lastEndTime, $timeIn) && !isOverlap($timeIn, $timeOut, $row)) {
    //     //             $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //     //             if (($rowTotalTime + $newServiceTime) <= 8) {
    //     //                 $assignedRow = $rowNumber;
    //     //                 break;
    //     //             }
    //     //         }
    //     //     }
    //     //     if (is_null($assignedRow)) {
    //     //         $assignedRow = $rowCounter++;
    //     //         $rows[$assignedRow] = [];
    //     //     }
    //     //     // Assign the service to the row
    //     //     $rows[$assignedRow][] = $service;

    //     //     // Update the database with the row assignment
    //     //     DB::table('staff_sequences')
    //     //         ->where('id', $service->id)
    //     //         ->update(['row' => $assignedRow]);
    //     // }

    //     // foreach ($otherServices2 as $service) {
    //     //     $timeIn = Carbon::parse($service->sla_time_in);
    //     //     $timeOut = Carbon::parse($service->sla_time_out);
    //     //     $serviceId = $service->slaService->airlineSla->service_id;
    //     //     $assignedRow = null;

    //     //     // Handling for overlapping services (36, 56)
    //     //     if (in_array($serviceId, [56])) {
    //     //         $assignedRow = null;

    //     //         // Try to find a row that contains a service of ID 56 but not exceeding 5 services
    //     //         foreach ($rows as $rowNumber => $row) {
    //     //             if (!containsSpecificService($row, [34, 35]) &&  containsSpecificService($row, [56])) {
    //     //                 //if (!containsSpecificService($row, [34, 35]) &&  containsSpecificService($row, [56]) && !isMaxServicesReached($row, $serviceId)) {
    //     //                 $rowTotalTime = calculateRowTotalTime($row);
    //     //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //     //                 if (($rowTotalTime + $newServiceTime) <= 10) {
    //     //                     $assignedRow = $rowNumber;
    //     //                     break;
    //     //                 }
    //     //             }
    //     //         }

    //     //         // If no row found, create a new one
    //     //         if (is_null($assignedRow)) {
    //     //             $assignedRow = $rowCounter++;
    //     //             $rows[$assignedRow] = [];
    //     //         }
    //     //     } elseif (in_array($serviceId, [36])) {
    //     //         foreach ($rows as $rowNumber => $row) {
    //     //             if (containsSpecificService($row, [36])) {
    //     //                 $rowTotalTime = calculateRowTotalTime($row);
    //     //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //     //                 if (($rowTotalTime + $newServiceTime) <= 8) {
    //     //                     $assignedRow = $rowNumber;
    //     //                     break;
    //     //                 }
    //     //             }
    //     //         }
    //     //         if (is_null($assignedRow)) {
    //     //             $assignedRow = $rowCounter++;
    //     //             $rows[$assignedRow] = [];
    //     //         }
    //     //     }
    //     //     // Handling for general services (other than 37, 36, 56)
    //     //     else {
    //     //         foreach ($rows as $rowNumber => $row) {
    //     //             if (containsSpecificService($row, [37])) {
    //     //                 continue;
    //     //             }

    //     //             $rowTotalTime = calculateRowTotalTime($row);
    //     //             $lastService = end($row);
    //     //             $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

    //     //             if (!isGapTooLargeForOther($lastEndTime, $timeIn) && !isOverlap($timeIn, $timeOut, $row)) {
    //     //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //     //                 if (($rowTotalTime + $newServiceTime) <= 8) {
    //     //                     $assignedRow = $rowNumber;
    //     //                     break;
    //     //                 }
    //     //             }
    //     //         }
    //     //         if (is_null($assignedRow)) {
    //     //             $assignedRow = $rowCounter++;
    //     //             $rows[$assignedRow] = [];
    //     //         }
    //     //     }

    //     //     // Assign the service to the row
    //     //     $rows[$assignedRow][] = $service;

    //     //     // Update the database with the row assignment
    //     //     DB::table('staff_sequences')
    //     //         ->where('id', $service->id)
    //     //         ->update(['row' => $assignedRow]);
    //     // }

    //     // // Assign service 37 at the end using the same logic as before
    //     // foreach ($service37 as $service) {
    //     //     $timeIn = Carbon::parse($service->sla_time_in);
    //     //     $timeOut = Carbon::parse($service->sla_time_out);
    //     //     $assignedRow = null;

    //     //     // Check for already assigned rows for 37 services
    //     //     foreach ($rows as $rowNumber => $row) {
    //     //         if (containsSpecificService($row, [37]) && !isOverlap($timeIn, $timeOut, $row)) {
    //     //             $rowTotalTime = calculateRowTotalTime($row);
    //     //             $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //     //             if (($rowTotalTime + $newServiceTime) <= 16) {
    //     //                 $assignedRow = $rowNumber;
    //     //                 break;
    //     //             }
    //     //         }
    //     //     }

    //     //     // If no row found, create a new one
    //     //     if (is_null($assignedRow)) {
    //     //         $assignedRow = $rowCounter++;
    //     //         $rows[$assignedRow] = [];
    //     //     }

    //     //     // Assign the service to the row
    //     //     $rows[$assignedRow][] = $service;

    //     //     // Update the database with the row assignment
    //     //     DB::table('staff_sequences')
    //     //         ->where('id', $service->id)
    //     //         ->update(['row' => $assignedRow]);
    //     // }

    //     // // Assign special services (38, 57) to the last rows
    //     // // foreach ($specialServices as $service) {
    //     // //     $assignedRow = $rowCounter++;
    //     // //     $rows[$assignedRow] = [$service];

    //     // //     DB::table('staff_sequences')
    //     // //         ->where('id', $service->id)
    //     // //         ->update(['row' => $assignedRow]);
    //     // // }



    //     // //  / Assign service 37 at the end using the same logic as before
    //     // foreach ($specialServices as $service) {
    //     //     $timeIn = Carbon::parse($service->sla_time_in);
    //     //     $timeOut = Carbon::parse($service->sla_time_out);
    //     //     $assignedRow = null;

    //     //     // Check for already assigned rows for 37 services
    //     //     foreach ($rows as $rowNumber => $row) {
    //     //         if (containsSpecificService($row, [38, 57]) && !isOverlap($timeIn, $timeOut, $row)) {
    //     //             $rowTotalTime = calculateRowTotalTime($row);
    //     //             $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

    //     //             if (($rowTotalTime + $newServiceTime) <= 12) {
    //     //                 $assignedRow = $rowNumber;
    //     //                 break;
    //     //             }
    //     //         }
    //     //     }

    //     //     // If no row found, create a new one
    //     //     if (is_null($assignedRow)) {
    //     //         $assignedRow = $rowCounter++;
    //     //         $rows[$assignedRow] = [];
    //     //     }

    //     //     // Assign the service to the row
    //     //     $rows[$assignedRow][] = $service;

    //     //     // Update the database with the row assignment
    //     //     DB::table('staff_sequences')
    //     //         ->where('id', $service->id)
    //     //         ->update(['row' => $assignedRow]);
    //     // }


    //     // echo "Services have been assigned to rows.";
    //     // //echo "Services have been assigned to rows, with special services assigned to the last rows, and ID 37 assigned to the end with all its specific logic.";

    // }

    public function manageEmployeeDayOff(Request $request)
    {
        try {
            $request->validate([
                'employee_id' => 'required|integer|exists:hrm_employees,id',
                'date' => 'required|date',
                'airport_id' => 'required|integer|exists:airports,id',
                'action' => 'required|in:assign,remove'
            ]);

            $employeeId = $request->employee_id;
            $date = Carbon::createFromFormat('d-M-Y', $request->date)->format('Y-m-d');


            $airportId = $request->airport_id;
            $action = $request->action;
            // Get employee details
            $employee = Employee::find($employeeId);
            if (!$employee) {
                return response()->json(['message' => 'Employee not found'], 404);
            }

            if ($action === 'assign') {
                // Assign day off - update or create
                $availability = EmployeeAvailability::updateOrCreate(
                    [
                        'employee_id' => $employeeId,
                        'date' => $date
                    ],
                    [
                        'airport_id' => $airportId,
                        'department_id' => $employee->department_id,
                        'status' => 'off',
                        'off_reason' => 'manual',
                        'published' => false,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );

                Log::info('Manual day off assigned', [
                    'employee_id' => $employeeId,
                    'date' => $date,
                    'airport_id' => $airportId
                ]);

                return response()->json([
                    'message' => 'Day off assigned successfully',
                    'data' => $availability
                ]);
            } else {
                // Remove day off - set status to 'na' (not assigned) or delete
                $availability = EmployeeAvailability::where('employee_id', $employeeId)
                    ->where('date', $date)
                    ->first();

                if ($availability) {
                    // For system-assigned off days, just change status to 'na'
                    $availability->update([
                        'status' => 'na',
                        'off_reason' => null,
                        'cycle_week' => null,
                        'updated_at' => now()
                    ]);

                    Log::info('System day off changed to NA', [
                        'employee_id' => $employeeId,
                        'date' => $date
                    ]);

                    return response()->json([
                        'message' => 'Day off status changed to available',
                        'data' => $availability
                    ]);
                } else {
                    // Create NA record if doesn't exist
                    EmployeeAvailability::create([
                        'employee_id' => $employeeId,
                        'airport_id' => $airportId,
                        'department_id' => $employee->department_id,
                        'date' => $date,
                        'status' => 'na',
                        'published' => false
                    ]);

                    return response()->json([
                        'message' => 'Employee set as available',
                        'data' => null
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Day off management error: ' . $e->getMessage(), [
                'employee_id' => $request->employee_id,
                'date' => $request->date,
                'action' => $request->action
            ]);

            return response()->json([
                'message' => 'Failed to process day off request: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showChangeShiftModal(Request $request)
    {
        $staffSequenceId = $request->staff_sequences_id;
        $employeeId = $request->employee_id;
        $airportId = $request->airport_id;
        $date = $request->date;

        $staffSequence = StaffSequence::find($staffSequenceId);
        $employee = Employee::find($employeeId);

        // Fetch all active shifts
        $shifts = Shift::where('status', 'active')->get();

        return view('pages.staff-sequence.modals.change-shift', compact('staffSequence', 'employee', 'shifts', 'date', 'airportId'));
    }
    public function updateShift(Request $request)
    {
        $request->validate([
            'staff_sequence_id' => 'required|exists:staff_sequences,id',
            'shift_id' => 'required|exists:shifts,id',
            'date' => 'required|date',
            'airport_id' => 'required|integer',
        ]);

        $staffSequence = StaffSequence::findOrFail($request->staff_sequence_id);
        $shift = Shift::findOrFail($request->shift_id);

        // Recalculate SLA times based on the selected shift
        $startTime = Carbon::parse($request->date . ' ' . $shift->start_time);
        $endTime = Carbon::parse($request->date . ' ' . $shift->end_time);

        // Handle overnight shift (crosses midnight)
        if ($endTime->lessThanOrEqualTo($startTime)) {
            $endTime = Carbon::parse($request->date)->addDay()->setTimeFromTimeString($shift->end_time);
        }

        $staffSequence->update([
            'shift_name' => $shift->shift_name,
            'sla_time_in' => $startTime,
            'sla_time_out' => $endTime,
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Shift updated successfully.',
            'updated_shift' => [
                'shift_name' => $shift->shift_name,
                'start_time' => $startTime->format('H:i'),
                'end_time' => $endTime->format('H:i'),
            ]
        ]);
    }

    public function showChangeShiftModalStaffWatch(Request $request)
    {
        $roster_service_client_id = $request->roster_service_client_id;
        $employeeId = $request->employee_id;
        $airportId = $request->airport_id;
        $date = $request->date;

        $rosterService = RosterServiceClient::find($roster_service_client_id);
        $employee = Employee::find($employeeId);

        // Fetch all active shifts
        $shifts = Shift::where('status', 'active')->get();

        return view('pages.staff-watch.modals.change-shift', compact('rosterService', 'employee', 'shifts', 'date', 'airportId'));
    }

    public function updateShiftStaffWatch(Request $request)
    {

        $request->validate([
            'roster_service_client_id' => 'required|exists:roster_service_employee,id',
            'shift_id' => 'required|exists:shifts,id',
            'date' => 'required|date',
            'airport_id' => 'required|integer',
        ]);

        $rosterService = RosterServiceClient::findOrFail($request->roster_service_client_id);
        $shift = Shift::findOrFail($request->shift_id);

        // Recalculate SLA times based on the selected shift
        $startTime = Carbon::parse($request->date . ' ' . $shift->start_time);
        $endTime = Carbon::parse($request->date . ' ' . $shift->end_time);

        // Handle overnight shift (crosses midnight)
        if ($endTime->lessThanOrEqualTo($startTime)) {
            $endTime = Carbon::parse($request->date)->addDay()->setTimeFromTimeString($shift->end_time);
        }

        $rosterService->update([
            'time_in' => $startTime,
            'time_out' => $endTime,
            'sla_time_in' => $startTime,
            'sla_time_out' => $endTime,
            'actual_time_in' => null,
            'actual_time_out' => null,
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Shift updated.',
            'updated_shift' => [
                'shift_name' => $shift->shift_name,
                'start_time' => $startTime->format('H:i'),
                'end_time' => $endTime->format('H:i'),
            ]
        ]);
    }


    public function send(Request $request)
    {
        $user = User::find($request->user_id); // or auth()->user()
        $device_token = $user->fcm_token;
        // $device_token= 'eNvl_-NE_CxIpn7W6QGR6_:APA91bHiu5VOR2xESIHCJumQ-89P9kIJLKxZsg9EWrtEXad_yd5YQ-IA9TX4fm4uPdIe0_IfEUsZrDBqniBUeAtLFN4MLijunVVbRzCyJjMJU40fHVBPMCE';
        $response = $this->firebaseService->sendNotification('Hello Users', 'This is a test notification for all users.', $device_token);
        return response()->json($response);
    }
}
