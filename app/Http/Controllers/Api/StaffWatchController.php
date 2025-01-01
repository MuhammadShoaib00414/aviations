<?php

namespace App\Http\Controllers\Api;

use App\Traits\FlightCalculations;
use App\Http\Controllers\Controller;
use App\Models\HRM\Employee;
use App\Models\HRM\Roster;
use App\Models\HRM\StaffAirlineSla;
use App\Models\HRM\RosterServiceClient;
use App\Models\HRM\StaffSequence;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\User;
use App\Models\Admin\FlightSequences;
use Illuminate\Support\Facades\Crypt;
use App\Services\FilghtSlaService;
use App\Models\Admin\Sla;
use App\Models\Admin\Airline;
use Illuminate\Support\Facades\Auth;

class StaffWatchController extends Controller
{
    use FlightCalculations;

    private FilghtSlaService $filghtSlaService;
    public function __construct()
    {
        $this->filghtSlaService =  new FilghtSlaService();
    }

    public function getTimelineData(Request $request) {

        $startDate              = Carbon::parse($request->get('start_date'));
        $endDate                = Carbon::parse($request->get('end_date'));
        $airline_id             = $request->get('airline');
        $airport_id             = $request->get('airport');
        $group_id               = $request->get('group_id');
        $jsonData               = [];
        $flights                = [];
        $response               = [];

        $start_datetime         = [(string)$startDate->year, $startDate->month - 1, (string)$startDate->day, (string)$startDate->hour, $startDate->minute, 0];
        $end_datetime           = [(string)$endDate->year, $endDate->month - 1, (string)$endDate->day, (string)$endDate->hour, $endDate->minute, 0];

        $flightSchedules        = FlightSequences::with(
                                    'departureAirport', 'arrivalAirport','airline', 'aircraft',
                                    'aircraft.aircraftType:id,icao','flight'
                                )
                                ->where(function ($query) use ($startDate, $endDate) {
                                    $query->where('scheduled_arrival_time', '>=', $startDate)
                                        ->where('scheduled_departure_time', '<=', $endDate);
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
            if($schedule->flight){
                $flights[] = $schedule->flight->toArray();
            }
        }

        $airportId_id   = $airport_id;
        $airportId      = Airport::where('id', $airportId_id)->first();
        $rosters        = Roster::select('id','airport_id','status')->where('airport_id', $airportId->id)
                        ->where(function ($query) use ($startDate, $endDate) {
                            $query->whereBetween(DB::raw('DATE(`from`)'), [$startDate, $endDate])
                                ->orWhereBetween(DB::raw('DATE(`to`)'), [$startDate, $endDate]);
                        })
                        ->where('status', '1')
                        ->get();

        $employees      = Employee::with(['leaves','notAvailable'])
                        ->wherehas('user', function($query) use ($airportId_id) {
                            $query->where('airport_id', $airportId_id);
                        })
                        ->where('is_active', 1)
                        ->get();

        $airport_name   = $airportId->iata_code ?? $airportId->icao_code ?? "-";
        $a=0;
        $i=0;
        $lastEmpId = null;
        foreach ($employees as $key => $employee) {
            $employee_name  = $airport_name ." | ". $employee->first_name . ' ' . $employee->last_name;
            $department_id  = $employee->department_id??0;
            $is_unassigned  = true;
            $roster_service = null;
            $employeeId = Crypt::encrypt($employee->id);
            // Process leaves
            if($employee->leaves->count() > 0) {
                foreach ($employee->leaves as $leave) {
                    $leaveStart     = Carbon::parse($leave->start_date);
                    $leaveEnd       = Carbon::parse($leave->end_date);
                    $jsonData[]     = [
                        'start_date'    => [$leaveStart->year, $leaveStart->month - 1, $leaveStart->day, 0, 0, 0],
                        'end_date'      => [$leaveEnd->year, $leaveEnd->month - 1, $leaveEnd->day, 23, 59, 0],
                        "group"         => "<a data-uname='{$employee_name}' data-id='{$employee->id}' class='color-green' target='_blank' href=".route('hr.staff.edit', $employeeId).">{$employee_name}</a>",
                        'className'     => "day_off",
                        'content'       => "<div class='row fw-flight-item' data-location='{$airport_name}' data-staff='{$employee_name}' data-leave='DAY OFF' data-from='{$leave->start_date} 00:00:00' data-to='{$leave->end_date} 23:59:00' data-rmks='{$leave->leave_reason}' data-airline=''>
                                        <div class='col-12 flightStandard'>
                                            <span class='staff_watch_box_center_100'>DAY OFF</span>
                                        </div>
                                    </div>"
                    ];
                }
                $is_unassigned = false;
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
                    })
                    ->get();

                    if ($roster_services) {
                        foreach ($roster_services as $roster_service) {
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
                            $flight_start        = Carbon::parse($flight_start)->addSeconds(45);
                            $flight_end          = Carbon::parse($carbonDateOut);
                            $flight_end          = Carbon::parse($flight_end)->subSeconds(45);
                            $displayArrivalTime  = Carbon::parse($roster_flight->scheduled_arrival_time ?? 0)->format('H:i');
                            $displayDepartureTime = Carbon::parse($roster_flight->scheduled_departure_time ?? 0)->format('H:i');
                            $minutesDifference   = $carbonDateIn->diffInMinutes($carbonDateOut);
                            $displayStdSta      = "";
                            $service_type       = '';
                            if($roster_service_data->roster_type_id==2){
                                $service_type   = 'F';
                                $service        = $roster_service_data->empService;
                                $roster_flight  = $roster_service_data->empflight;
                                $condition      = $roster_service_data->empCondition->name??'';
                                $remark         = $roster_service_data->remark??'';

                                $displayStdSta = "<b>{$condition}<br>{$remark}</b>";
                            }
                            if ($roster_service_data->dep_service > 0) {
                                $displayStdSta = "<b>{$displayDepartureTime}</b>";
                                $service_type        = 'D';
                            } elseif ($roster_service_data->arr_service > 0) {
                                $service_type    = 'A';
                                $displayStdSta = "<b> {$displayArrivalTime}</b>";
                            } elseif ($roster_service_data->turn_around_service > 0) {
                                $service_type    = 'T';
                                $displayStdSta = "<b>{$displayDepartureTime}" . '-' . "{$displayArrivalTime}</b>";
                            }


                            $flight_info = $roster_flight->flight_info ?? '';
                            $aircraft_type = $roster_flight->aircraftType->icao ?? '';
                            $abbr = $service->abbr ?? '';
                            $airline_id = $roster_flight->airline_id ?? 0;
                            if ($employee->id !== $lastEmpId) {
                                $i++;
                                $numb = $i;
                                $lastEmpId = $employee->id;
                            }
                            $display = $this->slaBars($flight_info, $abbr, $service_type, $displayStdSta, $aircraft_type, $minutesDifference);
                            $jsonData[] = [
                                'start_date' => [(string)$flight_start->year, $flight_start->month - 1, (string)$flight_start->day, (string)$flight_start->hour, $flight_start->minute, 0],
                                'end_date' => [(string)$flight_end->year, $flight_end->month - 1, (string)$flight_end->day, (string)$flight_end->hour, $flight_end->minute, 0],
                                "group" => "<a data-id='{$employee->id}' data-uname='{$employee_name}' class='color-green' target='_blank' href=" . route('hr.staff.edit', $employeeId) . ">{$numb} {$employee_name}</a>",
                                'className' => $abbr,
                                'content' => "<div id='employee-{$employee->id}' data-airline_id='{$airline_id}' data-department_id='{$department_id}' data-name='{$employee_name}' data-roster_service_client_id='{$roster_service_data->id}' class='row fw-flight-item context-menu-three' onclick='openModal(this)'>{$display}</div>"
                            ];
                            $is_unassigned = false;
                        }
                    }
                }
            }

            // Process Not Available
            if($employee->notAvailable->count() > 0) {
                if (isset($roster_services) && $roster_services->count() > 0) {
                    $group="data-id='{$employee->id}' data-uname='{$employee_name}'";
                    //$i=$i-1;
                }else{
                    $numb = $a=$a+1;
                    $group="data-uname='{$employee_name}' data-id='{$employee->id}'";
                    
                }
                foreach ($employee->notAvailable as $not_avilable) {
                    $na_start_time = Carbon::parse($not_avilable->from);
                    $na_end_time = Carbon::parse($not_avilable->to);
                    $na_start = Carbon::parse($startDate)->setTime($na_start_time->hour, $na_start_time->minute, $na_start_time->second);
                    $na_end = Carbon::parse($endDate)->setTime($na_end_time->hour, $na_end_time->minute, $na_end_time->second);

                    $jsonData[] = [
                        'start_date' => [(string)$na_start->year, $na_start->month - 1, (string)$na_start->day, (string)$na_start->hour, $na_start->minute, 0],
                        'end_date' => [(string)$na_end->year, $na_end->month - 1, (string)$na_end->day, (string)$na_end->hour, $na_end->minute, 0],
                        "group" => "<a {$group} class='color-green' target='_blank' href=".route('hr.staff.edit', $employeeId).">{$numb} {$employee_name}</a>",
                        'className' => "leave",
                        'content' => "<div id='employee-{$employee->id}' data-location='{$airport_name}' data-department_id='{$department_id}' data-name='{$employee_name}' data-leave='NOT AVAILABLE' data-from='{$na_start->toDateTimeString()}' data-to='{$na_end->toDateTimeString()}' data-rmks='-' data-airline='' class='row fw-flight-item' onclick='openModal(this)'>
                                        <div class='col-12 flightStandard'>
                                            <span class='staff_watch_box_center_100'>NOT AVAILABLE</span>
                                        </div>
                                    </div>"
                    ];
                }
                $is_unassigned = false;
                
            }

            

            // Add employee to the timeline
            if ($is_unassigned === true) {
                $conut=$a + 1;
                $jsonData[] = [
                    'start_date'    => $start_datetime,
                    'end_date'      => $end_datetime,
                    "group"         => "<a data-uname='{$employee_name}' data-id='{$employee->id}' class='color-green' target='_blank' href=".route('hr.staff.edit', $employeeId).">{$conut} {$employee_name}</a>",
                    'className'     => "unassigned",
                    'content'       => "<div id='employee-{$employee->id}' data-department_id='{$department_id}' data-name='{$employee_name}' class='row fw-flight-item context-menu-two' onclick='openModal(this)'>
                                    <div class='col-12 flightStandard'>
                                        <span class='staff_watch_box_center_100'>Unassigned</span>
                                    </div>
                                </div>"
                ];
                $a++;
            }
        }
        

        $sla_flights = $this->filghtSlaService->getSlaTimeLine($airportId_id, $startDate, $endDate, $group_id);

        if($sla_flights) {
            foreach ($sla_flights as $sla_flight) {
                $display = 1;
                if($sla_flight->turnaround_service==1){
                    $turn_paired = $this->filghtSlaService->getTurnPaired($sla_flight->flight_info, $startDate, $endDate);
                    if($turn_paired){
                        $scheduled_times =$this->calculateTurnaroundFlightTime($sla_flight->std, $turn_paired->sta, $turn_paired->turn_report_type, $turn_paired->turn_release_type, $sla_flight->turn_report_type, $sla_flight->turn_release_type, $sla_flight->turn_release_time, $sla_flight->turn_report_time, $turn_paired->turn_report_time , $turn_paired->turn_release_time);
                    }else{
                        $display=0;
                    }
                }else{
                    $scheduled_times =$this->calculateFlightTime($sla_flight->std, $sla_flight->sta, $sla_flight->arr_report_type, $sla_flight->arr_release_type, $sla_flight->dep_report_type, $sla_flight->dep_release_type, $sla_flight->dep_release_time, $sla_flight->dep_report_time, $sla_flight->arr_report_time , $sla_flight->arr_release_time, $sla_flight->departure_service , $sla_flight->arrival_service);
                }
                if($display){
                    $departureTime      = Carbon::parse($scheduled_times['startTime'])->addSeconds(45);
                    $arrivalTime        = Carbon::parse($scheduled_times['endTime'])->subSeconds(45);
                    $arrival_count      = $sla_flight->arr_staff_req ?? 0;
                    $turnaround_count   = $sla_flight->turn_staff_req ?? 0;
                    $departure_count    = $sla_flight->dep_staff_req ?? 0;
                    $staff_count        = $sla_flight->staff_count ?? 0;
                    $loop_count         = $arrival_count + $departure_count + $turnaround_count;
                    if($loop_count > $staff_count){
                        $loop_count     = $loop_count- $staff_count;
                    }
                    $flight_id          = $sla_flight->flight_id;
                    $flight_info        = $sla_flight->flight_info;

                    if ($sla_flight->turnaround_service == 1) {
                        $displayArrivalTime   = Carbon::parse($arrivalTime)->format('H:i');
                        $displayDepartureTime = Carbon::parse($departureTime)->format('H:i');
                    } else {
                        $displayArrivalTime   = Carbon::parse($sla_flight->sta)->format('H:i');
                        $displayDepartureTime = Carbon::parse($sla_flight->std)->format('H:i');
                    }
                    
                    $minutesDifference        = $arrivalTime->diffInMinutes($departureTime);
                    
                    if ($arrival_count > 0) {
                        $service_type         = 'A';
                        $displayStdSta        = "<b> {$displayArrivalTime}</b>";
                        $flight_service_type  = 1;
                    } elseif ($departure_count > 0) {
                        $displayStdSta        = "<b>{$displayDepartureTime}</b>";
                        $service_type         = 'D';
                        $flight_service_type  = 2;
                    } elseif ($turnaround_count > 0) {
                        $service_type         = 'T';
                        $displayStdSta        = "<b>{$displayDepartureTime}".' - '."{$displayArrivalTime}</b>";
                        $flight_service_type  = 3;
                    }
                    $display=$this->slaBars($flight_info, $sla_flight->abbr, $service_type, $displayStdSta, $sla_flight->aircraft_type_name, $minutesDifference);
                    for($i = 1; $i <= $loop_count; $i++) {
                        $jsonData[] = [
                            'start_date'    => [(string)$departureTime->year, $departureTime->month - 1, (string)$departureTime->day, (string)$departureTime->hour, $departureTime->minute, 0],
                            'end_date'      => [(string)$arrivalTime->year, $arrivalTime->month - 1, (string)$arrivalTime->day, (string)$arrivalTime->hour, $arrivalTime->minute, 0],
                            "group"         => "<a data-pos='2' data-sla='{$sla_flight->abbr}' target='_blank' class='color-red'>{$sla_flight->abbr}</a>",
                            'className'     => $sla_flight->abbr,
                            'content'       => "<div id='flight-{$flight_id}' data-airline_id='{$sla_flight->airline_id}' data-type='{$flight_service_type}' class='row fw-flight-item context-menu-one' onclick='openModal(this)' data-bs-toggle='tooltip'>{$display}</div>"
                        ];
                    }
                }
            }
        }

        $response['start_visible_period']       = $startDate;
        $response['end_visible_period']         = $endDate;
        $response['jsonData']                   = $jsonData;
        $response['flights']                    = $flights;
        $response['success']                    = true;

        return response()->json($response);
    }

    public function slaBars($flight_info, $abbr, $service_type, $displayStdSta, $aircraft_type_name, $minutesDifference)
    {
        $display = "<span></span><span style='text-align: center;'>{$flight_info}<br><span>{$abbr}</span></span><span></span>";
        if ($minutesDifference > 60) {
            $display = "<span class='d-flex'>
                            <span class='ms-1 IconCircle'>{$service_type}</span>
                            <span class='ms-1'>{$abbr}</span>
                        </span>
                        
                        <span class='text-center'>{$displayStdSta}</span>
                        <span class='text-center'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
        }elseif ($minutesDifference <= 60 && $minutesDifference > 45 ) {
            $display = "<span >
                            <span class='ms-1 IconCircle'>{$service_type}</span>
                            <span class='ms-1'>{$abbr}</span>
                        </span>
                        
                        <span class='text-center'>{$displayStdSta}</span>
                        <span class='text-center'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
        } elseif ($minutesDifference <= 45 && $minutesDifference > 30) {
            $display = "<span>
                            <span class='ms-1 IconCircle'>{$service_type}</span>
                            <span class='ms-1'>{$abbr}</span>
                        </span>
                        <span class='text-center'>{$flight_info}<br><span>{$aircraft_type_name}</span></span>";
        }
        $display="<div class='col-sm-12 flightStandard dep' style='padding: 0px 2px;'>{$display}</div>";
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
        $startDate    = Carbon::parse($date. ' 00:00:00');
        $endDate      = Carbon::parse($date. ' 11:59:59');

        $firstQuery = DB::table('flights')
                        ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
                        ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
                        ->select('airline_sla.service_id as airline_sla_service_id','flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id','airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req','airline_sla_services.dep_staff_req','flights.itinerary','flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time','flights.flight_info','flights.airline_id','airline_sla_services.abbr','airline_sla_services.id AS service_id','airline_sla_services.departure_service','airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service','airline_sla_services.dep_release_time','airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
                        ->where('flights.id', $flight_id)
                        ->where('flights.departure_airport_id', $airport_id)
                        ->where('airline_sla.airport_id', $airport_id)
                        ->where('airline_sla_services.dep_staff_req', '>=', 1)
                        ->where('airline_sla_services.status', 'Active')
                        ->where('flights.status','!=', 'Removed')
                        ->whereNull('flights.deleted_at');
        $secondQuery = DB::table('flights')
                ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
                ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
                ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
                ->where('flights.id', $flight_id)
                ->where('flights.arrival_airport_id', $airport_id)
                ->where('airline_sla.airport_id', $airport_id)
                ->where('airline_sla_services.arr_staff_req', '>=', 1)
                ->where('airline_sla_services.status', 'Active')
                ->where('flights.status','!=', 'Removed')
                ->whereNull('flights.deleted_at');
        $thirdQuery = DB::table('flights')
                ->join('airline_sla', 'flights.airline_id', '=', 'airline_sla.airline_id')
                ->join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
                ->select('airline_sla.service_id as airline_sla_service_id', 'flights.id as flight_id', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'flights.itinerary', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'flights.flight_info', 'flights.airline_id', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
                ->where('flights.id', $flight_id)
                ->where('flights.departure_airport_id', $airport_id)
                ->where('airline_sla.airport_id', $airport_id)
                ->where('airline_sla_services.turn_staff_req', '>=', 1)
                ->where('airline_sla_services.status', 'Active')
                ->where('flights.status','!=', 'Removed')
                ->whereNull('flights.deleted_at');
        
        $flights = $firstQuery->unionAll($secondQuery)->unionAll($thirdQuery)->get();
    
        $roster = Roster::where('rosters.airport_id', $airport_id)
                            ->where('rosters.from', $date)
                            ->where('rosters.to', $date)
                            ->select('rosters.id')
                            ->first();

        $employees = Employee::with('user.staffAirlineServices')
                                ->whereHas('user.staffAirlineServices', function ($query) use ($airline_id, $airport_id) {
                                    $query->where('airline_id', $airline_id)->where('airport_id', $airport_id)->where('service_id', '!=', Null);
                                })
                            ->orderBy('first_name')
                            ->get();

        return view('partials.modals.add_staff_form_popup', compact('flights', 'employees', 'airport_name', 'flight_id', 'roster', 'startDate', 'endDate'));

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
        $view_form     = $request->view_form??0;

        $startDate  = Carbon::createFromFormat('d-M-Y', $date)->format('Y-m-d'). ' 00:00:00';
        $endDate    = Carbon::createFromFormat('d-M-Y', $date)->format('Y-m-d'). ' 23:59:59';

        $firstQuery = DB::table('airline_sla')
                        ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
                        ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
                        ->select('flights.departure_airport_id', 'flights.arrival_airport_id', 'flights.flight_info', 'flights.itinerary', 'flights.std', 'flights.sta','flights.id as flight_id')
                        ->where('airport_id', $airport_id)
                        ->where('flights.flight_datetime', '>=', $startDate)
                        ->where('flights.flight_datetime', '<=', $endDate)
                        ->where('flights.departure_airport_id', $airport_id)
                        ->where('airline_sla_services.dep_staff_req', '>', 0)
                        ->where('airline_sla_services.status', 'Active')
                        ->where('flights.status','!=', 'Removed')
                        ->groupBy('flights.id');
        $secondQuery = DB::table('airline_sla')
                        ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
                        ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
                        ->select('flights.departure_airport_id', 'flights.arrival_airport_id','flights.flight_info', 'flights.itinerary', 'flights.std', 'flights.sta','flights.id as flight_id')
                        ->where('airport_id', $airport_id)
                        ->where('flights.flight_datetime', '>=', $startDate)
                        ->where('flights.flight_datetime', '<=', $endDate)
                        ->where('flights.arrival_airport_id', $airport_id)
                        ->where('airline_sla_services.arr_staff_req', '>', 0)
                        ->where('airline_sla_services.status', 'Active')
                        ->where('flights.status','!=', 'Removed')
                        ->groupBy('flights.id');
        $thirdQuery = DB::table('airline_sla')
                        ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
                        ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
                        ->select('flights.departure_airport_id', 'flights.arrival_airport_id','flights.flight_info', 'flights.itinerary', 'flights.std', 'flights.sta','flights.id as flight_id')
                        ->where('airport_id', $airport_id)
                        ->where('flights.flight_datetime', '>=', $startDate)
                        ->where('flights.flight_datetime', '<=', $endDate)
                        ->where('flights.departure_airport_id', $airport_id)
                        ->where('airline_sla_services.turn_staff_req', '>', 0)
                        ->where('airline_sla_services.status', 'Active')
                        ->where('flights.status','!=', 'Removed')
                        ->groupBy('flights.id');
        $flights = $firstQuery->unionAll($secondQuery)->unionAll($thirdQuery)->orderBy('flight_info')->get();
        $date         = Carbon::parse($date)->format('Y-m-d');
        $roster = Roster::where('rosters.airport_id', $airport_id)
                        ->where('rosters.from', $date)
                        ->where('rosters.to', $date)
                        ->select('rosters.id')
                        ->first();

        return view('partials.modals.add_staff_employe_form_popup', compact('flights', 'employee_id','employee_name', 'airport_name', 'roster', 'airport_id', 'department_id', 'view_form'));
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
        ->where('flights.flight_datetime', '>=', $startDate)
        ->where('flights.flight_datetime', '<=', $endDate)
        ->where('flights.departure_airport_id', $airport_id)
        ->where('flights.id', $flight_id)
        ->where('airline_sla_services.dep_staff_req', '>=', 1)
        ->whereNull('flights.deleted_at');

        $secondQuery = DB::table('airline_sla')
            ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->select('airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.abbr', 'airline_sla_services.name','airline_sla_services.dep_staff_req', 'airline_sla_services.arr_staff_req', 'flights.itinerary', 'flights.flight_info', 'flights.airline_id', 'flights.id as flight_id', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'airline_sla_services.id as service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
            ->where('airport_id', $airport_id)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->where('flights.flight_datetime', '>=', $startDate)
            ->where('flights.flight_datetime', '<=', $endDate)
            ->where('flights.arrival_airport_id', $airport_id)
            ->where('flights.id', $flight_id)
            ->where('airline_sla_services.arr_staff_req', '>=', 1)
            ->whereNull('flights.deleted_at');

        $thirdQuery = DB::table('airline_sla')
            ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->select('airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time', 'flights.master_id', 'airline_sla_services.turn_staff_req', 'airline_sla_services.abbr', 'airline_sla_services.name','airline_sla_services.dep_staff_req', 'airline_sla_services.arr_staff_req', 'flights.itinerary', 'flights.flight_info', 'flights.airline_id', 'flights.id as flight_id', 'flights.scheduled_arrival_time', 'flights.sta', 'flights.eta', 'flights.ata', 'flights.std', 'flights.etd', 'flights.atd', 'flights.scheduled_departure_time', 'airline_sla_services.id as service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
            ->where('airport_id', $airport_id)
            ->where('airline_sla_services.status', 'Active')
            ->where('flights.status', '!=', 'Removed')
            ->where('flights.flight_datetime', '>=', $startDate)
            ->where('flights.flight_datetime', '<=', $endDate)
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

        $sla = Sla::join('airline_sla_services', 'airline_sla.id', '=', 'airline_sla_services.airline_sla_id')
            ->join('airline', 'airline_sla.airline_id', '=', 'airline.id')
            ->select('airline.name as airline_name', 'airline.picture as airline_picture', 'airline.iata as airline_iata', 'airline.icao as airline_icao', 'airline_sla_services.turn_report_type', 'airline_sla_services.turn_release_type', 'airline_sla_services.turn_release_time', 'airline_sla_services.turn_report_time',  'airline_sla_services.turn_staff_req', 'airline_sla_services.arr_staff_req', 'airline_sla_services.dep_staff_req', 'airline_sla_services.abbr', 'airline_sla_services.id AS service_id', 'airline_sla_services.departure_service', 'airline_sla_services.arrival_service', 'airline_sla_services.turnaround_service', 'airline_sla_services.dep_release_time', 'airline_sla_services.dep_report_time', 'airline_sla_services.arr_report_time', 'airline_sla_services.arr_release_time', 'airline_sla_services.arr_report_type', 'airline_sla_services.arr_release_type', 'airline_sla_services.dep_report_type', 'airline_sla_services.dep_release_type')
            ->where('airline_sla.airport_id', $airport_id)
            ->where('airline_sla.airline_id', $airline_id)
            ->where('airline_sla_services.status', 'Active')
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
        }else{
            $startDate  = $date . ' 00:00:00';
            $endDate    = $date . ' 23:59:59';
        }
        $date         = Carbon::parse($date)->format('Y-m-d');
        $roster = Roster::where('rosters.airport_id', $airport_id)
            ->where('rosters.from', $date)
            ->where('rosters.to', $date)
            ->select('rosters.id')
            ->first();

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $actualMinuts = RosterServiceClient::where('employee_id', $employee_id)
                                            ->whereBetween('actual_time_in', [$startOfMonth, $endOfMonth])
                                            ->where('is_active', 1)
                                            ->select(DB::raw('SUM(TIMESTAMPDIFF(MINUTE, actual_time_in, actual_time_out)) AS total_difference_in_minutes'))
                                            ->value('total_difference_in_minutes');
        $employeeDetails = Employee::with('user.staffAirlineServices.airline')->where('id', $employee_id)->first();
        $groupedServices = $employeeDetails->user->staffAirlineServices->groupBy(function ($service) {
            return $service->airline ? $service->airline->id : null;
        });
        return view('partials.modals.satff_watch.view_flight_Staff_details', compact('groupedServices','actualMinuts','employeeDetails', 'employee_id', 'employee_name', 'airport_name', 'roster', 'airport_id', 'department_id', 'date')); 
    }

    public function getAirlineDetails(Request $request)
    {
        $validated = $request->validate([
            'airline_id' => 'required',
            'staff_id'   => 'required',
        ]);

        $airline_id  = $validated['airline_id'];
        $staff_id  = $request->staff_id;

        $airline= Airline::where('id', $airline_id)->first();
        $sla= StaffAirlineSla::join('airline_sla', 'staff_airline_slas.service_id', '=', 'airline_sla.service_id')
                                ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
                                ->where('staff_airline_slas.staff_id', $staff_id)
                                ->where('staff_airline_slas.airline_id', $airline_id)
                                ->select('airline_sla_services.abbr', 'staff_airline_slas.service_id')
                                ->groupBy('staff_airline_slas.service_id', 'airline_sla_services.abbr')
                                ->get();
        return view('partials.modals.satff_watch.view_airline_details', compact('sla', 'airline'));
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
        $employee_service_transactions = DB::table('employee_service_transections')
                    ->where('employee_id', $employee_id)
                    ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$currentMonthYear])
                    ->where(function ($query) {
                        $query->where('is_off', '>', 0)
                        ->orWhere('is_leave', '>', 0)
                        ->orWhere('is_not_available', '>', 0)
                        ->orWhere('is_partially_available', '>', 0);
                    })
                    ->get();

        $nextMonthYear = Carbon::now()->addMonth()->format('Y-m');

        $employee_service_transactions_next = DB::table('employee_service_transections')
                                    ->where('employee_id', $employee_id)
                                        ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$nextMonthYear])
                                        ->where(function ($query) {
                                            $query->where('is_off', '>', 0)
                                            ->orWhere('is_leave', '>', 0)
                                            ->orWhere('is_not_available', '>', 0)
                                            ->orWhere('is_partially_available', '>', 0);
                                        })
                                        ->get();

        $serviceMinutes = RosterServiceClient::where('employee_id', $employee_id)
            ->whereBetween('time_in', [$startOfMonth, $endOfMonth])
            ->select(DB::raw('DATE(time_in) as day, SUM(TIMESTAMPDIFF(MINUTE, time_in, time_out)) AS total_difference_in_minutes'))
            ->groupBy(DB::raw('DATE(time_in)'))
            ->where('is_active', 1)
            ->get();

        $currentDate = Carbon::now();
        $startOfNextMonth = $currentDate->copy()->addMonthNoOverflow()->startOfMonth();
        $endOfNextMonth = $currentDate->copy()->addMonthNoOverflow()->endOfMonth();
        $serviceMinutesNextMounth = RosterServiceClient::where('employee_id', $employee_id)
            ->whereBetween('time_in', [$startOfNextMonth, $endOfNextMonth])
            ->select(DB::raw('DATE(time_in) as day, SUM(TIMESTAMPDIFF(MINUTE, time_in, time_out)) AS total_difference_in_minutes'))
            ->groupBy(DB::raw('DATE(time_in)'))
            ->where('is_active', 1)
            ->get();


        $data=['emmployee_service_trisections' => $employee_service_transactions, 'emmployee_service_trisections_next'=> $employee_service_transactions_next, 'serviceMinutes'=>$serviceMinutes, 'serviceMinutesNextMounth' => $serviceMinutesNextMounth];
        return $data;
    }




    public function getSequenceTimelineData(Request $request) {

        $startDate              = Carbon::parse($request->get('start_date'));
        $endDate                = Carbon::parse($request->get('end_date'));
        $jsonData               = [];
        $airport_id             = $request->get('airport');

        $roster_services = StaffSequence::where('is_active', 1)
                                        ->where('airport_id', $airport_id)
                                        ->where('row','!=', null)
                                        ->whereBetween('date', [$startDate, $endDate])
                                        ->orderBy('row')
                                        ->get();

        if ($roster_services) {
            foreach ($roster_services as $roster_service) {
                $employee_name        = 'line '.$roster_service->row;
                $service              = $roster_service->slaService;
                $roster_flight        = $roster_service->flight;
                $carbonDateIn         = Carbon::parse($roster_service->sla_time_in);
                $carbonDateOut        = Carbon::parse($roster_service->sla_time_out);
                $flight_start         = Carbon::parse($carbonDateIn);
                $flight_start         = Carbon::parse($flight_start)->addSeconds(45);
                $flight_end           = Carbon::parse($carbonDateOut);
                $flight_end           = Carbon::parse($flight_end)->subSeconds(45);
                $displayArrivalTime   = Carbon::parse($roster_flight->scheduled_arrival_time ?? 0)->format('H:i');
                $displayDepartureTime = Carbon::parse($roster_flight->scheduled_departure_time ?? 0)->format('H:i');
                $minutesDifference    = $carbonDateIn->diffInMinutes($carbonDateOut);
                $displayStdSta        = "";
                $service_type         = '';
                if ($roster_service->dep_service > 0) {
                    $displayStdSta  = "<b>{$displayDepartureTime}</b>";
                    $service_type   = 'D';
                } elseif ($roster_service->arr_service > 0) {
                    $service_type   = 'A';
                    $displayStdSta  = "<b> {$displayArrivalTime}</b>";
                } elseif ($roster_service->turn_around_service > 0) {
                    $service_type   = 'T';
                    $displayStdSta  = "<b>{$displayDepartureTime}" . '-' . "{$displayArrivalTime}</b>";
                }
                $flight_info   = $roster_flight->flight_info ?? '';
                $aircraft_type = $roster_flight->aircraftType->icao ?? '';
                $abbr          = $service->abbr ?? '';
                $abbr2          = $service->abbr.'-'.$service->airlineSla->service_id;
                $display       = $this->slaBars($flight_info, $abbr, $service_type, $displayStdSta, $aircraft_type, $minutesDifference);
                $jsonData[] = [
                    'start_date' => [(string)$flight_start->year, $flight_start->month - 1, (string)$flight_start->day, (string)$flight_start->hour, $flight_start->minute, 0],
                    'end_date'   => [(string)$flight_end->year, $flight_end->month - 1, (string)$flight_end->day, (string)$flight_end->hour, $flight_end->minute, 0],
                    "group"      => "<a data-id='{$roster_service->row}' data-uname='{$employee_name}' class='color-green' >{$employee_name}</a>",
                    'className'  => $abbr,
                    'content'    => "<div id='employee-{$roster_service->row}'  data-name='{$employee_name}' data-roster_service_client_id='{$roster_service->id}' class='row fw-flight-item'>{$display}</div>"
                ];
            }
        }
            
        $response['start_visible_period']       = $startDate;
        $response['end_visible_period']         = $endDate;
        $response['jsonData']                   = $jsonData;
        $response['flights']                    = [];
        $response['success']                    = true;

        return response()->json($response);
    }

    public function createStaffSequenceTimelineData(Request $request) {

        $request->validate([
            'start_date' => 'required',
           // 'end_date' => 'required',
            'airport_id' => 'required|exists:airports,id',
        ]);

        $startDate              = Carbon::parse($request->get('start_date'));
        $endDate                = Carbon::parse($request->get('start_date').' 11:59:59');
        return $this->createStaffSequence($request->airport_id, $startDate, $endDate, null);
    }
    
    public function createStaffSequence($airport_id, $startDate, $endDate, $group_id) {

        $jsonData    = [];
        $date        = Carbon::parse($startDate)->format('Y-m-d');
        StaffSequence::where('date', $date)->delete();
        $sla_flights = $this->filghtSlaService->getSlaTimeLine($airport_id, $startDate, $endDate, $group_id);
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
                    $arrival_count      = $sla_flight->arr_staff_req ?? 0;
                    $turnaround_count   = $sla_flight->turn_staff_req ?? 0;
                    $departure_count    = $sla_flight->dep_staff_req ?? 0;
                    $staff_count        = $sla_flight->staff_count ?? 0;
                    $loop_count         = $arrival_count + $departure_count + $turnaround_count;
                    if ($loop_count > $staff_count) {
                        $loop_count     = $loop_count - $staff_count;
                    }

                    for ($i = 1; $i <= $loop_count; $i++) {
                        $jsonData[] = [
                            'date'                => $date,
                            'sla_time_in'         => Carbon::parse($departureTime)->format('Y-m-d H:i'),
                            'sla_time_out'        => Carbon::parse($arrivalTime)->format('Y-m-d H:i'),
                            'sla_id'              => $sla_flight->service_id,
                            'airline_id'          => $sla_flight->airline_id,
                            'flight_id'           => $sla_flight->flight_id,
                            'airport_id'          => $airport_id,
                            'dep_service'         => $sla_flight->departure_service??0,
                            'arr_service'         => $sla_flight->arrival_service??0,
                            'turn_around_service' => $sla_flight->turnaround_service??0,
                            'is_active'           => 1,
                            //'row'                 => $sla_flight->abbr,
                            'created_at'          => now(),
                            'updated_at'          => now(),
                        ];
                    }
                }
            }
        }
        if($jsonData){
            StaffSequence::insert($jsonData);
        }

        //        $staffSequence=StaffSequence::where('row',Null)->where('date', $date)->orderBy('flight_id')->orderBy('sla_time_in')->get();


        // // // Fetch services ordered by flight and time
        // $services = StaffSequence::with('airlineSla')->where('row', Null)->where('date', $date)
        //     ->orderBy('sla_time_in')
        //     ->get();

        //  $rows = []; // Array to store row data
        //  $rowCounter = 1; // Start row numbering at 1

        // foreach ($services as $service) {
        //     $timeIn = Carbon::parse($service->sla_time_in);
        //     $timeOut = Carbon::parse($service->sla_time_out);

        //     $assignedRow = null;

        //     // Check existing rows for availability
        //     foreach ($rows as $rowNumber => $row) {
        //         $isOverlap = false;

        //         // Check for overlapping times in the current row
        //         foreach ($row as $assignedService) {
        //             $existingIn = Carbon::parse($assignedService->sla_time_in);
        //             $existingOut = Carbon::parse($assignedService->sla_time_out);

        //             if ($timeIn->lt($existingOut) && $timeOut->gt($existingIn)) {
        //                 $isOverlap = true;
        //                 break;
        //             }
        //         }

        //         // If no overlap, assign this row
        //         if (!$isOverlap) {
        //             $assignedRow = $rowNumber;
        //             break;
        //         }
        //     }

        //     // If no row was found, create a new row
        //     if (is_null($assignedRow)) {
        //         $assignedRow = $rowCounter++;
        //         $rows[$assignedRow] = [];
        //     }

        //     // Assign the service to the row
        //     $rows[$assignedRow][] = $service;

        //     // Update the database with the row assignment
        //     DB::table('staff_sequences')
        //         ->where('id', $service->id)
        //         ->update(['row' => $assignedRow]);
        // }

        // echo "Services have been assigned to rows, avoiding overlaps.";
























        // // Fetch services ordered by flight and time
        // $services = StaffSequence::with('airlineSla')->where('row', Null)->where('date', $date)
        // ->orderBy('sla_time_in')
        // ->get();

        // $rows = []; // Array to store row data
        // $rowCounter = 1; // Start row numbering at 1


        // // Function to calculate the total time for a row, including any gaps
        // function calculateRowTotalTime($row)
        // {
        //     $totalTime = 0;
        //     $lastEndTime = null;

        //     foreach ($row as $service) {
        //         $startTime = Carbon::parse($service->sla_time_in);
        //         $endTime = Carbon::parse($service->sla_time_out);

        //         // Add gap time between services if there was a previous service
        //         if ($lastEndTime && $startTime->gt($lastEndTime)) {
        //             $totalTime += $startTime->diffInMinutes($lastEndTime);
        //         }

        //         // Add service duration
        //         $totalTime += $startTime->diffInMinutes($endTime);
        //         $lastEndTime = $endTime;
        //     }

        //     return $totalTime / 60; // Convert total time to hours
        // }

        // // Inside your loop for assigning services
        // foreach ($services as $service) {
        //     $timeIn = Carbon::parse($service->sla_time_in);
        //     $timeOut = Carbon::parse($service->sla_time_out);

        //     $assignedRow = null;

        //     // Check existing rows for availability based on time and 8-hour max limit
        //     foreach ($rows as $rowNumber => $row) {
        //         $rowTotalTime = calculateRowTotalTime($row);
        //         $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

        //         // If adding this service would exceed the 8-hour limit, move to the next row
        //         if (($rowTotalTime + $newServiceTime) <= 8) {
        //             $isOverlap = false;

        //             foreach ($row as $assignedService) {
        //                 $existingIn = Carbon::parse($assignedService->sla_time_in);
        //                 $existingOut = Carbon::parse($assignedService->sla_time_out);

        //                 if ($timeIn->lt($existingOut) && $timeOut->gt($existingIn)) {
        //                     $isOverlap = true;
        //                     break;
        //                 }
        //             }

        //             if (!$isOverlap) {
        //                 $assignedRow = $rowNumber;
        //                 break;
        //             }
        //         }
        //     }

        //     // If no suitable row is found or time exceeds 8 hours, create a new row
        //     if (is_null($assignedRow)) {
        //         $assignedRow = $rowCounter++;
        //         $rows[$assignedRow] = [];
        //     }

        //     $rows[$assignedRow][] = $service;

        //     // Update the database with the row assignment
        //     DB::table('staff_sequences')
        //         ->where('id', $service->id)
        //         ->update(['row' => $assignedRow]);
        // }

        // echo "Services have been assigned to rows, avoiding overlaps and exceeding 8 hours per row.";

        // Fetch services ordered by flight and time
        // $services = StaffSequence::with('slaService.airlineSla')
        //     // ->whereHas('slaService.airlineSla', function ($query)  {
        //     //     $query->where('service_id','!=',38);
        //     // })
        //     ->where('row', null)
        //     ->where('date', $date)
        //     ->orderBy('sla_time_in')
        //     ->get();


        // use Carbon\Carbon;

        // // Fetch services ordered by flight and time
        // $services = StaffSequence::with('slaService.airlineSla')
        //     ->where('row', null)
        //     ->where('date', $date)
        //     ->orderBy('sla_time_in')
        //     ->get();

        // $rows = []; // Array to store row data
        // $rowCounter = 1; // Start row numbering at 1

        // // Function to calculate the total time for a row, including gaps
        // function calculateRowTotalTime($row)
        // {
        //     $totalTime = 0;
        //     $lastEndTime = null;

        //     foreach ($row as $service) {
        //         $startTime = Carbon::parse($service->sla_time_in);
        //         $endTime = Carbon::parse($service->sla_time_out);

        //         // Add gap time between services if there was a previous service
        //         if ($lastEndTime && $startTime->gt($lastEndTime)) {
        //             $totalTime += $startTime->diffInMinutes($lastEndTime);
        //         }

        //         // Add service duration
        //         $totalTime += $startTime->diffInMinutes($endTime);
        //         $lastEndTime = $endTime;
        //     }

        //     return $totalTime / 60; // Convert total time to hours
        // }

        // // Function to check for time overlaps
        // function isOverlap($timeIn, $timeOut, $row)
        // {
        //     foreach ($row as $assignedService) {
        //         $existingIn = Carbon::parse($assignedService->sla_time_in);
        //         $existingOut = Carbon::parse($assignedService->sla_time_out);

        //         // Check if the times overlap
        //         if ($timeIn->lt($existingOut) && $timeOut->gt($existingIn)) {
        //             return true;
        //         }
        //     }
        //     return false;
        // }

        // // Function to check if a row contains services with a specific service_id
        // function containsSpecificService($row, $serviceId)
        // {
        //     foreach ($row as $service) {
        //         if ($service->slaService->airlineSla->service_id == $serviceId) {
        //             return true;
        //         }
        //     }
        //     return false;
        // }

        // foreach ($services as $service) {
        //     $timeIn = Carbon::parse($service->sla_time_in);
        //     $timeOut = Carbon::parse($service->sla_time_out);
        //     $serviceId = $service->slaService->airlineSla->service_id;

        //     $assignedRow = null;

        //     // Handle service_id == 37
        //     if ($serviceId == 37) {
        //         // Check for rows containing only services with service_id == 37
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, 37) && !isOverlap($timeIn, $timeOut, $row)) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
        //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

        //                 if (($rowTotalTime + $newServiceTime) <= 8) {
        //                     $assignedRow = $rowNumber;
        //                     break;
        //                 }
        //             }
        //         }

        //         // If no suitable row found, create a new row
        //         if (is_null($assignedRow)) {
        //             $assignedRow = $rowCounter++;
        //             $rows[$assignedRow] = [];
        //         }
        //     }
        //     // Handle service_id == 38 or 57
        //     elseif (in_array($serviceId, [38, 57])) {
        //         // Check for rows containing only services with service_id == 38 or 57
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, $serviceId) && !isOverlap($timeIn, $timeOut, $row)) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
        //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

        //                 if (($rowTotalTime + $newServiceTime) <= 8) {
        //                     $assignedRow = $rowNumber;
        //                     break;
        //                 }
        //             }
        //         }

        //         // If no suitable row found, create a new row
        //         if (is_null($assignedRow)) {
        //             $assignedRow = $rowCounter++;
        //             $rows[$assignedRow] = [];
        //         }
        //     }
        //     // Handle other services
        //     else {
        //         foreach ($rows as $rowNumber => $row) {
        //             // Skip rows containing services with restricted service_ids
        //             if (containsSpecificService($row, 37) || containsSpecificService($row, 38) || containsSpecificService($row, 57)) {
        //                 continue;
        //             }

        //             $rowTotalTime = calculateRowTotalTime($row);
        //             $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

        //             // If it fits within the row's time limit and does not overlap, assign to this row
        //             if (($rowTotalTime + $newServiceTime) <= 8 && !isOverlap($timeIn, $timeOut, $row)) {
        //                 $assignedRow = $rowNumber;
        //                 break;
        //             }
        //         }

        //         // If no suitable row is found, create a new row
        //         if (is_null($assignedRow)) {
        //             $assignedRow = $rowCounter++;
        //             $rows[$assignedRow] = [];
        //         }
        //     }

        //     // Add the service to the row
        //     $rows[$assignedRow][] = $service;

        //     // Update the database with the row assignment
        //     DB::table('staff_sequences')
        //         ->where('id', $service->id)
        //         ->update(['row' => $assignedRow]);
        // }

        // echo "Services have been assigned to rows, avoiding overlaps, filling gaps, and respecting time limits.";








        // Fetch services ordered by flight and time
        // $services = StaffSequence::with('slaService.airlineSla')
        //     ->where('row', null)
        //     ->where('date', $date)
        //     ->orderBy('sla_time_in')
        //     ->get();

        // $rows = []; // Array to store row data
        // $rowCounter = 1; // Start row numbering at 1

        // // Function to calculate the total time for a row, including gaps
        // function calculateRowTotalTime($row)
        // {
        //     $totalTime = 0;
        //     $lastEndTime = null;

        //     foreach ($row as $service) {
        //         $startTime = Carbon::parse($service->sla_time_in);
        //         $endTime = Carbon::parse($service->sla_time_out);

        //         // Add gap time between services if there was a previous service
        //         if ($lastEndTime && $startTime->gt($lastEndTime)) {
        //             $totalTime += $startTime->diffInMinutes($lastEndTime);
        //         }

        //         // Add service duration
        //         $totalTime += $startTime->diffInMinutes($endTime);
        //         $lastEndTime = $endTime;
        //     }

        //     return $totalTime / 60; // Convert total time to hours
        // }

        // // Function to check for time overlaps
        // function isOverlap($timeIn, $timeOut, $row)
        // {
        //     foreach ($row as $assignedService) {
        //         $existingIn = Carbon::parse($assignedService->sla_time_in);
        //         $existingOut = Carbon::parse($assignedService->sla_time_out);

        //         // Check if the times overlap
        //         if ($timeIn->lt($existingOut) && $timeOut->gt($existingIn)) {
        //             return true;
        //         }
        //     }
        //     return false;
        // }

        // // Function to check if a row contains services with a specific service_id
        // function containsSpecificService($row, $serviceId)
        // {
        //     foreach ($row as $service) {
        //         if ($service->slaService->airlineSla->service_id == $serviceId) {
        //             return true;
        //         }
        //     }
        //     return false;
        // }

        // foreach ($services as $service) {
        //     $timeIn = Carbon::parse($service->sla_time_in);
        //     $timeOut = Carbon::parse($service->sla_time_out);
        //     $serviceId = $service->slaService->airlineSla->service_id;

        //     $assignedRow = null;

        //     // Handle service_id == 37
        //     if ($serviceId == 37) {
        //         // Check for rows containing only services with service_id == 37
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, 37) && !isOverlap($timeIn, $timeOut, $row)) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
        //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

        //                 if (($rowTotalTime + $newServiceTime) <= 8) {
        //                     $assignedRow = $rowNumber;
        //                     break;
        //                 }
        //             }
        //         }

        //         // If no suitable row found, create a new row
        //         if (is_null($assignedRow)) {
        //             $assignedRow = $rowCounter++;
        //             $rows[$assignedRow] = [];
        //         }
        //     }
        //     // Handle service_id == 38 or 57
        //     elseif (in_array($serviceId, [38, 57])) {
        //         // Check for rows containing only services with service_id == 38 or 57
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, $serviceId) && !isOverlap($timeIn, $timeOut, $row)) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
        //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

        //                 if (($rowTotalTime + $newServiceTime) <= 8) {
        //                     $assignedRow = $rowNumber;
        //                     break;
        //                 }
        //             }
        //         }

        //         // If no suitable row found, create a new row
        //         if (is_null($assignedRow)) {
        //             $assignedRow = $rowCounter++;
        //             $rows[$assignedRow] = [];
        //         }
        //     }
        //     // Handle service_id == 36 or 56
        //     elseif (in_array($serviceId, [36,56])) {
        //         // Check for rows containing services with service_id == 36 or 56
        //         foreach ($rows as $rowNumber => $row) {
        //             if ((containsSpecificService($row, 36) || containsSpecificService($row, 56))) {
        //                 $rowTotalTime = calculateRowTotalTime($row);

        //                 // Add service even if overlapping
        //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;
        //                 if (($rowTotalTime + $newServiceTime) <= 8) {
        //                     $assignedRow = $rowNumber;
        //                     break;
        //                 }
        //             }
        //         }

        //         // If no suitable row found, create a new row
        //         if (is_null($assignedRow)) {
        //             $assignedRow = $rowCounter++;
        //             $rows[$assignedRow] = [];
        //         }
        //     }
        //     // Handle other services
        //     else {
        //         foreach ($rows as $rowNumber => $row) {
        //             // Skip rows containing restricted service_ids
        //             if (containsSpecificService($row, 37) || containsSpecificService($row, 38) || containsSpecificService($row, 57)) {
        //                 continue;
        //             }

        //             $rowTotalTime = calculateRowTotalTime($row);
        //             $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

        //             // If it fits within the row's time limit and does not overlap, assign to this row
        //             if (($rowTotalTime + $newServiceTime) <= 8 && !isOverlap($timeIn, $timeOut, $row)) {
        //                 $assignedRow = $rowNumber;
        //                 break;
        //             }
        //         }

        //         // If no suitable row is found, create a new row
        //         if (is_null($assignedRow)) {
        //             $assignedRow = $rowCounter++;
        //             $rows[$assignedRow] = [];
        //         }
        //     }

        //     // Add the service to the row
        //     $rows[$assignedRow][] = $service;

        //     // Update the database with the row assignment
        //     DB::table('staff_sequences')
        //         ->where('id', $service->id)
        //         ->update(['row' => $assignedRow]);
        // }

        // echo "Services have been assigned to rows, respecting overlaps, time limits, and service-specific constraints.";










        // // Fetch services ordered by flight and time
        // $services = StaffSequence::with('slaService.airlineSla')
        //     ->where('row', null)
        //     ->where('date', $date)
        //     ->orderBy('sla_time_in')
        //     ->get();

        // $rows = []; // Array to store row data
        // $rowCounter = 1; // Start row numbering at 1

        // // Function to calculate the total time for a row, including gaps
        // function calculateRowTotalTime($row)
        // {
        //     $totalTime = 0;
        //     $lastEndTime = null;

        //     foreach ($row as $service) {
        //         $startTime = Carbon::parse($service->sla_time_in);
        //         $endTime = Carbon::parse($service->sla_time_out);

        //         // Add gap time between services if there was a previous service
        //         if ($lastEndTime && $startTime->gt($lastEndTime)) {
        //             $totalTime += $startTime->diffInMinutes($lastEndTime);
        //         }

        //         // Add service duration
        //         $totalTime += $startTime->diffInMinutes($endTime);
        //         $lastEndTime = $endTime;
        //     }

        //     return $totalTime / 60; // Convert total time to hours
        // }

        // // Function to check for time overlaps
        // function isOverlap($timeIn, $timeOut, $row)
        // {
        //     foreach ($row as $assignedService) {
        //         $existingIn = Carbon::parse($assignedService->sla_time_in);
        //         $existingOut = Carbon::parse($assignedService->sla_time_out);

        //         // Check if the times overlap
        //         if ($timeIn->lt($existingOut) && $timeOut->gt($existingIn)) {
        //             return true;
        //         }
        //     }
        //     return false;
        // }

        // // Function to check if a row contains services with a specific service_id
        // function containsSpecificService($row, $serviceIds)
        // {
        //     foreach ($row as $service) {
        //         if (in_array($service->slaService->airlineSla->service_id, $serviceIds)) {
        //             return true;
        //         }
        //     }
        //     return false;
        // }

        // // Function to check if a gap exceeds 1 hour
        // function isGapTooLarge($lastEndTime, $currentStartTime)
        // {
        //     if ($lastEndTime && $currentStartTime->diffInMinutes($lastEndTime) > 60) {
        //         return true;
        //     }
        //     return false;
        // }

        // foreach ($services as $service) {
        //     $timeIn = Carbon::parse($service->sla_time_in);
        //     $timeOut = Carbon::parse($service->sla_time_out);
        //     $serviceId = $service->slaService->airlineSla->service_id;

        //     $assignedRow = null;

        //     // Handle specific service IDs (37, 38, 57)
        //     if (in_array($serviceId, [37, 38, 57])) {
        //         // Assign to a separate row if no suitable row exists
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, [$serviceId]) && !isOverlap($timeIn, $timeOut, $row)) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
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
        //     // Handle overlapping services (e.g., 36 and 56)
        //     elseif (in_array($serviceId, [36, 56])) {
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, [36, 56])) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
        //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

        //                 // Allow overlapping but respect the 8-hour limit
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
        //     // Handle general services
        //     else {
        //         foreach ($rows as $rowNumber => $row) {
        //             // Skip rows containing restricted service IDs
        //             if (containsSpecificService($row, [37, 38, 57])) {
        //                 continue;
        //             }

        //             $rowTotalTime = calculateRowTotalTime($row);
        //             $lastService = end($row);
        //             $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

        //             // Check gap time and overlap
        //             if (!isGapTooLarge($lastEndTime, $timeIn) && !isOverlap($timeIn, $timeOut, $row)) {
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

        //     // Add the service to the row
        //     $rows[$assignedRow][] = $service;

        //     // Update the database with the row assignment
        //     DB::table('staff_sequences')
        //         ->where('id', $service->id)
        //         ->update(['row' => $assignedRow]);
        // }

        // echo "Services have been assigned to rows, respecting overlaps, time limits, and constraints for service-specific conditions and gap times.";




        // // Fetch services ordered by flight and time
        // $services = StaffSequence::with('slaService.airlineSla')
        //     ->where('row', null)
        //     ->where('date', $date)
        //     ->orderBy('sla_time_in')
        //     ->get();

        // $rows = []; // Array to store row data
        // $rowCounter = 1; // Start row numbering at 1

        // // Function to calculate the total time for a row, including gaps
        // function calculateRowTotalTime($row)
        // {
        //     $totalTime = 0;
        //     $lastEndTime = null;

        //     foreach ($row as $service) {
        //         $startTime = Carbon::parse($service->sla_time_in);
        //         $endTime = Carbon::parse($service->sla_time_out);

        //         if ($lastEndTime && $startTime->gt($lastEndTime)) {
        //             $totalTime += $startTime->diffInMinutes($lastEndTime);
        //         }

        //         $totalTime += $startTime->diffInMinutes($endTime);
        //         $lastEndTime = $endTime;
        //     }

        //     return $totalTime / 60; // Convert to hours
        // }

        // // Function to check for time overlaps
        // function isOverlap($timeIn, $timeOut, $row)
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

        // // Function to check if a row contains services with specific service IDs
        // function containsSpecificService($row, $serviceIds)
        // {
        //     foreach ($row as $service) {
        //         if (in_array($service->slaService->airlineSla->service_id, $serviceIds)) {
        //             return true;
        //         }
        //     }
        //     return false;
        // }

        // // Function to check if a gap exceeds 1 hour
        // function isGapTooLarge($lastEndTime, $currentStartTime)
        // {
        //     return $lastEndTime && $currentStartTime->diffInMinutes($lastEndTime) > 60;
        // }

        // // Assign services to rows
        // foreach ($services as $service) {
        //     $timeIn = Carbon::parse($service->sla_time_in);
        //     $timeOut = Carbon::parse($service->sla_time_out);
        //     $serviceId = $service->slaService->airlineSla->service_id;

        //     $assignedRow = null;

        //     // Specific handling for service IDs (37, 38, 57)
        //     if (in_array($serviceId, [37, 38, 57])) {
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, [$serviceId]) && !isOverlap($timeIn, $timeOut, $row)) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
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
        //     // Handling for overlapping services (36, 56)
        //     elseif (in_array($serviceId, [36, 56])) {
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, [36, 56])) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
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
        //     // Handling for general services
        //     else {
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, [37, 38, 57])) {
        //                 continue;
        //             }

        //             $rowTotalTime = calculateRowTotalTime($row);
        //             $lastService = end($row);
        //             $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

        //             if (!isGapTooLarge($lastEndTime, $timeIn) && !isOverlap($timeIn, $timeOut, $row)) {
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

        // echo "Services have been assigned to rows, respecting overlaps, time limits, and constraints.";




        // // Fetch services ordered by flight and time
        // $services = StaffSequence::with('slaService.airlineSla')
        //     ->where('row', null)
        //     ->where('date', $date)
        //     ->orderBy('sla_time_in')
        //     ->get();

        // $rows = []; // Array to store row data
        // $rowCounter = 1; // Start row numbering at 1

        // // Separate services with IDs 38 and 57 for later assignment
        // $specialServices = $services->filter(function ($service) {
        //     return in_array($service->slaService->airlineSla->service_id, [38, 57]);
        // });
        // $otherServices = $services->reject(function ($service) {
        //     return in_array($service->slaService->airlineSla->service_id, [38, 57]);
        // });

        // // Function to calculate the total time for a row, including gaps
        // function calculateRowTotalTime($row)
        // {
        //     $totalTime = 0;
        //     $lastEndTime = null;

        //     foreach ($row as $service) {
        //         $startTime = Carbon::parse($service->sla_time_in);
        //         $endTime = Carbon::parse($service->sla_time_out);

        //         if ($lastEndTime && $startTime->gt($lastEndTime)) {
        //             $totalTime += $startTime->diffInMinutes($lastEndTime);
        //         }

        //         $totalTime += $startTime->diffInMinutes($endTime);
        //         $lastEndTime = $endTime;
        //     }

        //     return $totalTime / 60; // Convert to hours
        // }

        // // Function to check for time overlaps
        // function isOverlap($timeIn, $timeOut, $row)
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

        // // Function to check if a row contains services with specific service IDs
        // function containsSpecificService($row, $serviceIds)
        // {
        //     foreach ($row as $service) {
        //         if (in_array($service->slaService->airlineSla->service_id, $serviceIds)) {
        //             return true;
        //         }
        //     }
        //     return false;
        // }

        // // Function to check if a gap exceeds 1 hour
        // function isGapTooLarge($lastEndTime, $currentStartTime)
        // {
        //     return $lastEndTime && $currentStartTime->diffInMinutes($lastEndTime) > 60;
        // }

        // // Assign general and specific services
        // foreach ($otherServices as $service) {
        //     $timeIn = Carbon::parse($service->sla_time_in);
        //     $timeOut = Carbon::parse($service->sla_time_out);
        //     $serviceId = $service->slaService->airlineSla->service_id;

        //     $assignedRow = null;

        //     // Specific handling for service IDs (37)
        //     if ($serviceId == 37) {
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, [37]) && !isOverlap($timeIn, $timeOut, $row)) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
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
        //     // Handling for overlapping services (36, 56)
        //     elseif (in_array($serviceId, [ 56])) {
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, [ 56])) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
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
        //     } elseif (in_array($serviceId, [36])) {
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, [36])) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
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
        //     // Handling for general services
        //     else {
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, [37])) {
        //                 continue;
        //             }

        //             $rowTotalTime = calculateRowTotalTime($row);
        //             $lastService = end($row);
        //             $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

        //             if (!isGapTooLarge($lastEndTime, $timeIn) && !isOverlap($timeIn, $timeOut, $row)) {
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

        // // Assign special services (38, 57) to the last rows
        // foreach ($specialServices as $service) {
        //     $assignedRow = $rowCounter++;
        //     $rows[$assignedRow] = [$service];

        //     DB::table('staff_sequences')
        //         ->where('id', $service->id)
        //         ->update(['row' => $assignedRow]);
        // }

        // echo "Services have been assigned to rows, with special services assigned to the last rows.";

        // // Fetch services ordered by flight and time
        // $services = StaffSequence::with('slaService.airlineSla')
        //     ->where('row', null)
        //     ->where('date', $date)
        //     ->orderBy('sla_time_in')
        //     ->orderBy('flight_id')
        //     ->get();

        // $rows = []; // Array to store row data
        // $rowCounter = 1; // Start row numbering at 1

        // // Separate services with IDs 38 and 57 for later assignment
        // $specialServices = $services->filter(function ($service) {
        //     return in_array($service->slaService->airlineSla->service_id, [38, 57]);
        // });
        // $otherServices = $services->reject(function ($service) {
        //     return in_array($service->slaService->airlineSla->service_id, [38, 57]);
        // });

        // // Function to calculate the total time for a row, including gaps
        // function calculateRowTotalTime($row)
        // {
        //     $totalTime = 0;
        //     $lastEndTime = null;

        //     foreach ($row as $service) {
        //         $startTime = Carbon::parse($service->sla_time_in);
        //         $endTime = Carbon::parse($service->sla_time_out);

        //         if ($lastEndTime && $startTime->gt($lastEndTime)) {
        //             $totalTime += $startTime->diffInMinutes($lastEndTime);
        //         }

        //         $totalTime += $startTime->diffInMinutes($endTime);
        //         $lastEndTime = $endTime;
        //     }

        //     return $totalTime / 60; // Convert to hours
        // }

        // // Function to check for time overlaps
        // function isOverlap($timeIn, $timeOut, $row)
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

        // // Function to check if a row contains services with specific service IDs
        // function containsSpecificService($row, $serviceIds)
        // {
        //     foreach ($row as $service) {
        //         if (in_array($service->slaService->airlineSla->service_id, $serviceIds)) {
        //             return true;
        //         }
        //     }
        //     return false;
        // }

        // // Function to check if a gap exceeds 1 hour
        // function isGapTooLarge($lastEndTime, $currentStartTime)
        // {
        //     return $lastEndTime && $currentStartTime->diffInMinutes($lastEndTime) > 60;
        // }

        // // Function to check if a row contains 5 or more services, specifically for ID 56
        // function isMaxServicesReached($row, $serviceId)
        // {
        //     if ($serviceId == 56) {
        //         return count($row) >= 4; // Allow no more than 5 services of ID 56 in a row
        //     }
        //     return false;
        // }

        // // Assign general and specific services
        // foreach ($otherServices as $service) {
        //     $timeIn = Carbon::parse($service->sla_time_in);
        //     $timeOut = Carbon::parse($service->sla_time_out);
        //     $serviceId = $service->slaService->airlineSla->service_id;

        //     $assignedRow = null;

        //     // Specific handling for service IDs (37)
        //     if ($serviceId == 37) {
        //         foreach ($rows as $rowNumber => $row) {
        //             if (containsSpecificService($row, [37]) && !isOverlap($timeIn, $timeOut, $row)) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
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
        //     // Handling for overlapping services (36, 56)
        //     elseif (in_array($serviceId, [56])) {
        //         $assignedRow = null;

        //         // Try to find a row that contains a service of ID 56 but not exceeding 5 services
        //         foreach ($rows as $rowNumber => $row) {
        //             if (!containsSpecificService($row, [37]) && isOverlap($timeIn, $timeOut, $row) && !isMaxServicesReached($row, $serviceId)) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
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
        //             if (containsSpecificService($row, [36])) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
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
        //             if (containsSpecificService($row, [37])) {
        //                 continue;
        //             }

        //             $rowTotalTime = calculateRowTotalTime($row);
        //             $lastService = end($row);
        //             $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

        //             if (!isGapTooLarge($lastEndTime, $timeIn) && !isOverlap($timeIn, $timeOut, $row)) {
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

        // // Assign special services (38, 57) to the last rows
        // foreach ($specialServices as $service) {
        //     $assignedRow = $rowCounter++;
        //     $rows[$assignedRow] = [$service];

        //     DB::table('staff_sequences')
        //         ->where('id', $service->id)
        //         ->update(['row' => $assignedRow]);
        // }

        // echo "Services have been assigned to rows, with special services assigned to the last rows, and ID 56 services limited to 5 per row.";



///properrrrrrrrrrrrrrrrrrrrrrrr

            // Fetch services ordered by flight and time
            $services = StaffSequence::with('slaService.airlineSla')
                ->where('row', null)
                ->where('date', $date)
                ->get();
                $services = $services->sortBy(function ($service) {
                    return [
                        Carbon::parse($service->sla_time_in),
                        $service->loop_count,                          // Sort by flight_id         // Sort by sla_time_in
                        $service->slaService->airlineSla->services->position??50,  // Sort by service_id
                        $service->flight_id,                          // Sort by flight_id
                    ];
                });

            $rows = []; // Array to store row data
            $rowCounter = 1; // Start row numbering at 1

            // Separate services with IDs 38, 57, and 37 for later assignment
            $specialServices = $services->filter(function ($service) {
                return in_array($service->slaService->airlineSla->service_id, [38, 57]);
            });
            $service37 = $services->filter(function ($service) {
                return $service->slaService->airlineSla->service_id == 37;
            });
            $otherServices = $services->reject(function ($service) {
                return in_array($service->slaService->airlineSla->service_id, [36,56,38, 57, 37]);
            });
            $otherServices2 = $services->filter(function ($service) {
                return in_array($service->slaService->airlineSla->service_id, [36,56]);
            });

            // Function to calculate the total time for a row, including gaps
            function calculateRowTotalTime($row)
            {
                $totalTime = 0;
                $lastEndTime = null;

                foreach ($row as $service) {
                    $startTime = Carbon::parse($service->sla_time_in);
                    $endTime = Carbon::parse($service->sla_time_out);

                    if ($lastEndTime && $startTime->gt($lastEndTime)) {
                        $totalTime += $startTime->diffInMinutes($lastEndTime);
                    }

                    $totalTime += $startTime->diffInMinutes($endTime);
                    $lastEndTime = $endTime;
                }

                return $totalTime / 60; // Convert to hours
            }

            // Function to check for time overlaps
            function isOverlap($timeIn, $timeOut, $row)
            {
                foreach ($row as $assignedService) {
                    $existingIn = Carbon::parse($assignedService->sla_time_in);
                    $existingOut = Carbon::parse($assignedService->sla_time_out);

                    if ($timeIn->lt($existingOut) && $timeOut->gt($existingIn)) {
                        return true;
                    }
                }
                return false;
            }

            // Function to check if a row contains services with specific service IDs
            function containsSpecificService($row, $serviceIds)
            {
                foreach ($row as $service) {
                    if (in_array($service->slaService->airlineSla->service_id, $serviceIds)) {
                        return true;
                    }
                }
                return false;
            }

            // Function to check if a gap exceeds 1 hour
            function isGapTooLarge($lastEndTime, $currentStartTime)
            {
                return $lastEndTime && $currentStartTime->diffInMinutes($lastEndTime) > 60;
            }

            // Function to check if a row contains 5 or more services, specifically for ID 56
            function isMaxServicesReached($row, $serviceId)
            {
                if ($serviceId == 56) {
                    return count($row) >= 10; // Allow no more than 5 services of ID 56 in a row
                }
                return false;
            }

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
                        if (!containsSpecificService($row, [34, 35]) &&  containsSpecificService($row, [56])) {
                        //if (!containsSpecificService($row, [34, 35]) &&  containsSpecificService($row, [56]) && !isMaxServicesReached($row, $serviceId)) {
                            $rowTotalTime = calculateRowTotalTime($row);
                            $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

                            if (($rowTotalTime + $newServiceTime) <= 10) {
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
                        if (containsSpecificService($row, [36])) {
                            $rowTotalTime = calculateRowTotalTime($row);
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
                        if (containsSpecificService($row, [37])) {
                            continue;
                        }

                        $rowTotalTime = calculateRowTotalTime($row);
                        $lastService = end($row);
                        $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

                        if (!isGapTooLarge($lastEndTime, $timeIn) && !isOverlap($timeIn, $timeOut, $row)) {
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
                    if (!containsSpecificService($row, [34, 35]) &&  containsSpecificService($row, [56])) {
                        //if (!containsSpecificService($row, [34, 35]) &&  containsSpecificService($row, [56]) && !isMaxServicesReached($row, $serviceId)) {
                        $rowTotalTime = calculateRowTotalTime($row);
                        $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

                        if (($rowTotalTime + $newServiceTime) <= 10) {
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
                    if (containsSpecificService($row, [36])) {
                        $rowTotalTime = calculateRowTotalTime($row);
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
                    if (containsSpecificService($row, [37])) {
                        continue;
                    }

                    $rowTotalTime = calculateRowTotalTime($row);
                    $lastService = end($row);
                    $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

                    if (!isGapTooLarge($lastEndTime, $timeIn) && !isOverlap($timeIn, $timeOut, $row)) {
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

            // Assign service 37 at the end using the same logic as before
            foreach ($service37 as $service) {
                $timeIn = Carbon::parse($service->sla_time_in);
                $timeOut = Carbon::parse($service->sla_time_out);
                $assignedRow = null;

                // Check for already assigned rows for 37 services
                foreach ($rows as $rowNumber => $row) {
                    if (containsSpecificService($row, [37]) && !isOverlap($timeIn, $timeOut, $row)) {
                        $rowTotalTime = calculateRowTotalTime($row);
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
                DB::table('staff_sequences')
                ->where('id', $service->id)
                    ->update(['row' => $assignedRow]);
            }

          //  / Assign service 37 at the end using the same logic as before
            foreach ($specialServices as $service) {
                $timeIn = Carbon::parse($service->sla_time_in);
                $timeOut = Carbon::parse($service->sla_time_out);
                $assignedRow = null;

                // Check for already assigned rows for 37 services
                foreach ($rows as $rowNumber => $row) {
                    if (containsSpecificService($row, [38, 57]) && !isOverlap($timeIn, $timeOut, $row)) {
                        $rowTotalTime = calculateRowTotalTime($row);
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
                DB::table('staff_sequences')
                ->where('id', $service->id)
                    ->update(['row' => $assignedRow]);
            }


            echo "Services have been assigned to rows.";
            //echo "Services have been assigned to rows, with special services assigned to the last rows, and ID 37 assigned to the end with all its specific logic.";






        // // Fetch services ordered by flight and time
        // $services = StaffSequence::with('slaService.airlineSla')
        //     ->where('row', null)
        //     ->where('date', $date)
        //     ->get();
        // $services = $services->sortBy(function ($service) {
        //     return [
        //         Carbon::parse($service->sla_time_in),         // Sort by sla_time_in
        //         $service->loop_count,                          // Sort by flight_id
        //         $service->slaService->airlineSla->services->position ?? 50,  // Sort by service_id
        //         $service->flight_id,                          // Sort by flight_id
        //     ];
        // });

        // $rows = []; // Array to store row data
        // $rowCounter = 1; // Start row numbering at 1

        // // Separate services with IDs 38, 57, and 37 for later assignment
        // $specialServices = $services->filter(function ($service) {
        //     return in_array($service->slaService->airlineSla->service_id, [38, 57]);
        // });
        // $service37 = $services->filter(function ($service) {
        //     return $service->slaService->airlineSla->service_id == 37;
        // });
        // $otherServices2 = $services->reject(function ($service) {
        //     return in_array($service->slaService->airlineSla->service_id, [34, 35, 39, 38, 57, 37]);
        // });
        // $otherServices = $services->filter(function ($service) {
        //     return in_array($service->slaService->airlineSla->service_id, [34, 35, 39]);
        // });

        // // Function to calculate the total time for a row, including gaps
        // function calculateRowTotalTime($row)
        // {
        //     $totalTime = 0;
        //     $lastEndTime = null;

        //     foreach ($row as $service) {
        //         $startTime = Carbon::parse($service->sla_time_in);
        //         $endTime = Carbon::parse($service->sla_time_out);

        //         if ($lastEndTime && $startTime->gt($lastEndTime)) {
        //             $totalTime += $startTime->diffInMinutes($lastEndTime);
        //         }

        //         $totalTime += $startTime->diffInMinutes($endTime);
        //         $lastEndTime = $endTime;
        //     }

        //     return $totalTime / 60; // Convert to hours
        // }

        // // Function to check for time overlaps
        // function isOverlap($timeIn, $timeOut, $row)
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

        // // Function to check if a row contains services with specific service IDs
        // function containsSpecificService($row, $serviceIds)
        // {
        //     foreach ($row as $service) {
        //         if (in_array($service->slaService->airlineSla->service_id, $serviceIds)) {
        //             return true;
        //         }
        //     }
        //     return false;
        // }

        // // Function to check if a gap exceeds 1 hour
        // function isGapTooLarge($lastEndTime, $currentStartTime)
        // {
        //     return $lastEndTime && $currentStartTime->diffInMinutes($lastEndTime) > 60;
        // }

        // function isGapTooLargeForOther($lastEndTime, $currentStartTime)
        // {
        //     return $lastEndTime && $currentStartTime->diffInMinutes($lastEndTime) > 120;
        // }

        // // Function to check if a row contains 5 or more services, specifically for ID 56
        // function isMaxServicesReached($row, $serviceId)
        // {
        //     if ($serviceId == 56) {
        //         return count($row) >= 10; // Allow no more than 5 services of ID 56 in a row
        //     }
        //     return false;
        // }

        // // Assign general and specific services (other than 38, 57, and 37)
        // foreach ($otherServices as $service) {
        //     $timeIn = Carbon::parse($service->sla_time_in);
        //     $timeOut = Carbon::parse($service->sla_time_out);
        //     $serviceId = $service->slaService->airlineSla->service_id;

        //     $assignedRow = null;

        //     foreach ($rows as $rowNumber => $row) {

        //         $rowTotalTime = calculateRowTotalTime($row);
        //         $lastService = end($row);
        //         $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

        //         if (!isGapTooLarge($lastEndTime, $timeIn) && !isOverlap($timeIn, $timeOut, $row)) {
        //             $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

        //             if (($rowTotalTime + $newServiceTime) <= 8) {
        //                 $assignedRow = $rowNumber;
        //                 break;
        //             }
        //         }
        //     }
        //     if (is_null($assignedRow)) {
        //         $assignedRow = $rowCounter++;
        //         $rows[$assignedRow] = [];
        //     }
        //     // Assign the service to the row
        //     $rows[$assignedRow][] = $service;

        //     // Update the database with the row assignment
        //     DB::table('staff_sequences')
        //         ->where('id', $service->id)
        //         ->update(['row' => $assignedRow]);
        // }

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
        //             if (!containsSpecificService($row, [34, 35]) &&  containsSpecificService($row, [56])) {
        //                 //if (!containsSpecificService($row, [34, 35]) &&  containsSpecificService($row, [56]) && !isMaxServicesReached($row, $serviceId)) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
        //                 $newServiceTime = $timeIn->diffInMinutes($timeOut) / 60;

        //                 if (($rowTotalTime + $newServiceTime) <= 10) {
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
        //             if (containsSpecificService($row, [36])) {
        //                 $rowTotalTime = calculateRowTotalTime($row);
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
        //             if (containsSpecificService($row, [37])) {
        //                 continue;
        //             }

        //             $rowTotalTime = calculateRowTotalTime($row);
        //             $lastService = end($row);
        //             $lastEndTime = $lastService ? Carbon::parse($lastService->sla_time_out) : null;

        //             if (!isGapTooLargeForOther($lastEndTime, $timeIn) && !isOverlap($timeIn, $timeOut, $row)) {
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
        //         if (containsSpecificService($row, [37]) && !isOverlap($timeIn, $timeOut, $row)) {
        //             $rowTotalTime = calculateRowTotalTime($row);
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
        //     DB::table('staff_sequences')
        //         ->where('id', $service->id)
        //         ->update(['row' => $assignedRow]);
        // }

        // // Assign special services (38, 57) to the last rows
        // // foreach ($specialServices as $service) {
        // //     $assignedRow = $rowCounter++;
        // //     $rows[$assignedRow] = [$service];

        // //     DB::table('staff_sequences')
        // //         ->where('id', $service->id)
        // //         ->update(['row' => $assignedRow]);
        // // }



        // //  / Assign service 37 at the end using the same logic as before
        // foreach ($specialServices as $service) {
        //     $timeIn = Carbon::parse($service->sla_time_in);
        //     $timeOut = Carbon::parse($service->sla_time_out);
        //     $assignedRow = null;

        //     // Check for already assigned rows for 37 services
        //     foreach ($rows as $rowNumber => $row) {
        //         if (containsSpecificService($row, [38, 57]) && !isOverlap($timeIn, $timeOut, $row)) {
        //             $rowTotalTime = calculateRowTotalTime($row);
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
        //     DB::table('staff_sequences')
        //         ->where('id', $service->id)
        //         ->update(['row' => $assignedRow]);
        // }


        // echo "Services have been assigned to rows.";
        // //echo "Services have been assigned to rows, with special services assigned to the last rows, and ID 37 assigned to the end with all its specific logic.";



 }   
}
