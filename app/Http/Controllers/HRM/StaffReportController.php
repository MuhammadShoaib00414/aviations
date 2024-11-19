<?php

namespace App\Http\Controllers\HRM;

use App\Http\Controllers\Controller;
use App\Models\Admin\AirlineSlaService;
use App\Models\Admin\Department;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightNumber;
use App\Models\Admin\LicenseApproval;
use App\Models\HRM\AttachLicense;
use App\Models\HRM\Company;
use App\Models\HRM\Condition;
use App\Models\HRM\Employee;
use App\Models\HRM\License;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;

use App\Models\HRM\Roster;
use App\Models\HRM\RosterService;
use App\Models\HRM\RosterServiceClient;
use App\Models\HRM\Service;
use App\Models\Admin\Sla;
use App\Models\HRM\StaffBreak;
use App\Models\HRM\User;
use App\Models\Position;
use Illuminate\Http\Request;
use Carbon\Carbon;


class StaffReportController extends Controller
{
    public function index(Request $request)
    {


        if ($request->ajax()) {

            $userIds = \App\Models\User::where('airport_id', $request->exp_airport_id)->pluck('id');
            $hrm_employees = Employee::with(['position', 'department', 'user.airport'])
                ->whereIn('user_id', $userIds)
                ->get();
            $license_approvals = LicenseApproval::all();

            return response()->json([
                'hrm_employees' => $hrm_employees,
                'license_approvals' => $license_approvals
            ]);

        }


        $hrm_employees = Employee::with(['position', 'department', 'user.airport'])->get();

        $license_approvals = LicenseApproval::all();

        // Show Airports
        $airports = Airport::where('handling_airport', 1)->get();

        // Show Airlines
        $airlines = Airline::all();

        // Show Sla Service
        $sla_services = AirlineSlaService::all();

        // Show Departments
        $departments = Department::all();



        // Show All Services
        $services = Service::all();

        $employeesWithLicensesToday = Employee::whereHas('attachLicenses', function ($query) {
            $query->whereDate('dex', '=', now('Asia/Karachi')->toDateString());
        })
            ->with(['attachLicenses' => function ($query) {
                $query->whereDate('dex', '=', now('Asia/Karachi')->toDateString());
            }, 'position', 'department', 'user.airport'])
            ->get();

        $employeesWithLicenses7Days = Employee::whereHas('attachLicenses', function ($query) {
            $query->whereBetween('dex', [now()->addDay()->toDateString(), now()->addDays(7)->toDateString()]);
        })
            ->with(['attachLicenses' => function ($query) {
                $query->whereBetween('dex', [now()->addDay()->toDateString(), now()->addDays(7)->toDateString()]);
            }, 'position', 'department', 'user.airport'])
            ->get();

        $employeesWithLicenses14Days = Employee::whereHas('attachLicenses', function ($query) {
            $query->whereBetween('dex', [now()->addDay()->toDateString(), now()->addDays(14)->toDateString()]);
        })
            ->with(['attachLicenses' => function ($query) {
                $query->whereBetween('dex', [now()->addDay()->toDateString(), now()->addDays(14)->toDateString()]);
            }, 'position', 'department', 'user.airport'])
            ->get();

        $employeesWithLicenses30Days = Employee::whereHas('attachLicenses', function ($query) {
            $query->whereBetween('dex', [now()->addDay()->toDateString(), now()->addDays(30)->toDateString()]);
        })
            ->with(['attachLicenses' => function ($query) {
                $query->whereBetween('dex', [now()->addDay()->toDateString(), now()->addDays(30)->toDateString()]);
            }, 'position', 'department', 'user.airport'])
            ->get();

        $employeesWithLicenses60Days = Employee::whereHas('attachLicenses', function ($query) {
            $query->whereBetween('dex', [now()->addDay()->toDateString(), now()->addDays(60)->toDateString()]);
        })
            ->with(['attachLicenses' => function ($query) {
                $query->whereBetween('dex', [now()->addDay()->toDateString(), now()->addDays(60)->toDateString()]);
            }, 'position', 'department', 'user.airport'])
            ->get();

        $employeesWithLicenses90Days = Employee::whereHas('attachLicenses', function ($query) {
            $query->whereBetween('dex', [now()->addDay()->toDateString(), now()->addDays(90)->toDateString()]);
        })
            ->with(['attachLicenses' => function ($query) {
                $query->whereBetween('dex', [now()->addDay()->toDateString(), now()->addDays(90)->toDateString()]);
            }, 'position', 'department', 'user.airport'])
            ->get();


        return view('pages.apps.hr-module.Staff-Report.Staff-Reports',
            compact('hrm_employees', 'license_approvals', 'airports',
                'airlines', 'sla_services', 'services','employeesWithLicensesToday',
                'employeesWithLicenses7Days', 'employeesWithLicenses14Days',
                'employeesWithLicenses30Days',
                'employeesWithLicenses60Days', 'employeesWithLicenses90Days','departments'));
    }

    public function updateLicenseDate(Request $request)
    {

        $formattedDate = \Carbon\Carbon::createFromFormat('Y-m-d', $request->date)->format('Y-m-d');

        $request->validate([
            'license_id' => 'required|integer',
            'employee_id' => 'required|integer',
            'field' => 'required|string|in:doi,dex',
            'date' => 'required|date_format:Y-m-d'
        ]);

        $license = AttachLicense::where('license_id', $request->license_id)
            ->where('employee_id', $request->employee_id)
            ->first();

        if (!$license) {
            $license = new AttachLicense();
            $license->license_id = $request->license_id;
            $license->employee_id = $request->employee_id;
            $license->status = 'Pending';
        }

        $license->{$request->field} = $formattedDate;
        if (is_null($license->status)) {
            $license->status = 'Pending';
        }
        $license->save();

        return response()->json(['success' => true]);
    }

    // Get Flight by airline
    public function getFlightsByAirline(Request $request)
    {
        $flight_numbers     =   [];
        if (!empty($request->airline_ids)) {
            $flight_numbers     =   FlightNumber::with('departureAirport','arrivalAirport')->whereIn('airline_id',$request->airline_ids)->get();
            return response()->json($flight_numbers);
        }
    }

    // Roster Hours Report
    public function getRosterHoursReport(Request $request)
    {

//        dd($request->all());
        // Retrieve the parameters from the request
        $airline_id = $request->airline_id;
        $airport_id = $request->airport_id;
        $sla_service_id = $request->sla_service_id;
        $department_id = $request->department_id;
        $flight_id = $request->flight_id;


        // if Request has airline_id, airport_id, and sla_service_id
        if ($airline_id && $airport_id && $sla_service_id) {

            $slaServiceId = [];

            // Get SLAs based on the request parameters
            $airlineSla = Sla::where('airport_id', $airport_id)
                ->whereIn('airline_id', $airline_id)
                ->whereIn('service_id', $sla_service_id)
                ->get();

            foreach ($airlineSla as $sla) {
                $slaService = AirlineSlaService::where('airline_sla_id', $sla->id)->first();
                if ($slaService) {
                    $slaServiceId[] = $slaService->id;
                }
            }

            // Filter roster services based on SLA services
            $rosterServices = RosterService::where('flight_id', '!=', -1)
                ->where('service_id', '!=', -1)
                ->whereIn('service_id', $slaServiceId)
                ->get();

            $data = [];

            foreach ($rosterServices as $rosterService) {
                $rosterServiceEmployee = RosterServiceClient::where('roster_service_id', $rosterService->id)
                    ->where('is_active', 1)
                    ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                        $query->whereBetween('date', [
                            Carbon::parse($request->from_date),
                            Carbon::parse($request->to_date),
                        ]);
                    })
                    ->when($request->month, function ($query) use ($request) {
                        $query->whereMonth('date', $request->month);
                    })
                    ->when($request->year, function ($query) use ($request) {
                        $query->whereYear('date', $request->year);
                    })
                    ->when($request->period, function ($query) use ($request) {
                        if ($request->period === '1-15') {
                            $query->whereDay('date', '<=', 15);
                        } elseif ($request->period === '16-30') {
                            $query->whereDay('date', '>=', 16);
                        }
                    })
                    ->first();


                if ($rosterServiceEmployee) {
                    $roster = Roster::where('id', $rosterServiceEmployee->roster_id)->first();

                    $flight = Flight::where('id', $rosterService->flight_id)->first();

                    $flight_number = $flight->flight_info ?? '-';

                    $airline = Airline::where('id', $flight->airline_id)->first();

                    $airline_logo_url = $airline ? asset('storage/airline_img/' . $airline->picture) : null;


                    // Sector details
                    $arrival_airport = Airport::where('id', $flight->arrival_airport_id)->first();
                    $departure_airport = Airport::where('id', $flight->departure_airport_id)->first();
                    $sector = $departure_airport ? $departure_airport->iata_code : '-' . ' - ' . ($arrival_airport ? $arrival_airport->iata_code : '-');

                    // Service Type
                    $service_id = $rosterService->service_id;
                    $slaService = AirlineSlaService::where('id', $service_id)->first();
                    if ($slaService) {
                        if ($slaService->turnaround_service == 1) {
                            $service_type = 'Turnaround';
                        } elseif ($slaService->departure_service == 1) {
                            $service_type = 'Departure';
                        } elseif ($slaService->arrival_service == 1) {
                            $service_type = 'Arrival';
                        } else {
                            $service_type = '-';
                        }
                    } else {
                        $service_type = '-';
                    }

                    // STD and ATD
                    $std = $flight && $flight->std ? date('d-m-y H:i', strtotime($flight->std)) : '-';
                    $atd = $flight && $flight->atd ? date('d-m-y H:i', strtotime($flight->atd)) : '-';

                    // Employee Information
                    $employee = Employee::where('id', $rosterServiceEmployee->employee_id)->first();
                    $staff_number = $employee->employee_id ?? '-';
                    $position =  Department::where('id', $employee->department_id)->first();
                    $position_name = $position->name ?? '-';

                    // Total Hours Calculation

                    $start = Carbon::parse($rosterServiceEmployee->time_in);
                    $end = Carbon::parse($rosterServiceEmployee->time_out);
                    $actual_start = Carbon::parse($rosterServiceEmployee->actual_time_in);
                    $actual_end = Carbon::parse($rosterServiceEmployee->actual_time_out);

                    $totalHours = $start->diff($end)->format('%h:%i');
                    $totalActualHours =$actual_start->diff($actual_end)->format('%h:%i');



                    $data[] = [
                        'airline_logo' => $airline_logo_url,
                        'flight_number' => $flight_number,
                        'sector' => $sector,
                        'service_type' => $service_type,
                        'std_type' => 'STD',
                        'std_date_time' => $std,
                        'atd_type' => 'ATD',
                        'atd_date_time' => $atd,
                        'staff_number' => $staff_number,
                        'first_name' => $employee->first_name ?? '-',
                        'last_name' => $employee->last_name ?? '-',
                        'position' => $position_name,
                        'base' => $roster->airport->iata_code ?? '-',
                        'service' => $slaService->abbr ?? '-',
                        'start_date_time' => $rosterServiceEmployee->time_in ?? '-',
                        'actual_start_date_time' => $rosterServiceEmployee->actual_time_in ?? '-',
                        'release_date_time' => $rosterServiceEmployee->time_out ?? '-',
                        'actual_release_date_time' => $rosterServiceEmployee->actual_time_out ?? '-',
                        'total_hours' => $totalHours,
                        'total_actual_hours' => $totalActualHours,
                    ];
                }
            }

            return response()->json(['data' => $data]);

        }
        elseif ($department_id) {

            // Filter by department
            $hrm_employees = Employee::where('department_id', $department_id)->get();

            $data = [];

            foreach ($hrm_employees as $employee) {
                $rosterServiceEmployee = RosterServiceClient::where('employee_id', $employee->id)
                    ->where('is_active', 1)
                    ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                        $query->whereBetween('date', [
                            Carbon::parse($request->from_date),
                            Carbon::parse($request->to_date),
                        ]);
                    })
                    ->when($request->month, function ($query) use ($request) {
                        $query->whereMonth('date', $request->month);
                    })
                    ->when($request->year, function ($query) use ($request) {
                        $query->whereYear('date', $request->year);
                    })
                    ->when($request->period, function ($query) use ($request) {
                        if ($request->period === '1-15') {
                            $query->whereDay('date', '<=', 15);
                        } elseif ($request->period === '16-30') {
                            $query->whereDay('date', '>=', 16);
                        }
                    })
                    ->first();

                if ($rosterServiceEmployee) {
                    $roster = Roster::where('id', $rosterServiceEmployee->roster_id)->first();
                    $flight = Flight::where('id', $rosterServiceEmployee->rosterService->flight_id)->first();
                    $flight_number = $flight->flight_info ?? '-';
                    $airline = Airline::where('id', $flight->airline_id)->first();
                    $airline_logo_url = $airline ? asset('storage/airline_img/' . $airline->picture) : null;

                    // Sector details
                    $arrival_airport = Airport::where('id', $flight->arrival_airport_id)->first();
                    $departure_airport = Airport::where('id', $flight->departure_airport_id)->first();
                    $sector = ($departure_airport ? $departure_airport->iata_code : '-') . ' - ' . ($arrival_airport ? $arrival_airport->iata_code : '-');

                    // Service Type
                    $service_id = $rosterServiceEmployee->rosterService->service_id;
                    $slaService = AirlineSlaService::where('id', $service_id)->first();
                    $service_type = $slaService ? ($slaService->turnaround_service ? 'Turnaround' : ($slaService->departure_service ? 'Departure' : ($slaService->arrival_service ? 'Arrival' : '-'))) : '-';

                    // STD and ATD
                    $std = $flight && $flight->std ? date('d-m-y H:i', strtotime($flight->std)) : '-';
                    $atd = $flight && $flight->atd ? date('d-m-y H:i', strtotime($flight->atd)) : '-';

                    // Employee Information
                    $staff_number = $employee->employee_id ?? '-';
                    $position = Department::where('id', $employee->department_id)->first();
                    $position_name = $position->name ?? '-';

                    // Total Hours Calculation
                    $start = Carbon::parse($rosterServiceEmployee->time_in);
                    $end = Carbon::parse($rosterServiceEmployee->time_out);
                    $actual_start = Carbon::parse($rosterServiceEmployee->actual_time_in);
                    $actual_end = Carbon::parse($rosterServiceEmployee->actual_time_out);

                    $totalHours = $start->diff($end)->format('%h:%i');
                    $totalActualHours =$actual_start->diff($actual_end)->format('%h:%i');

                    $data[] = [
                        'airline_logo' => $airline_logo_url,
                        'flight_number' => $flight_number,
                        'sector' => $sector,
                        'service_type' => $service_type,
                        'std_type' => 'STD',
                        'std_date_time' => $std,
                        'atd_type' => 'ATD',
                        'atd_date_time' => $atd,
                        'staff_number' => $staff_number,
                        'first_name' => $employee->first_name ?? '-',
                        'last_name' => $employee->last_name ?? '-',
                        'position' => $position_name,
                        'base' => $roster->airport->iata_code ?? '-',
                        'service' => $slaService->abbr ?? '-',
                        'start_date_time' => $rosterServiceEmployee->time_in ?? '-',
                        'actual_start_date_time' => $rosterServiceEmployee->actual_time_in ?? '-',
                        'release_date_time' => $rosterServiceEmployee->time_out ?? '-',
                        'actual_release_date_time' => $rosterServiceEmployee->actual_time_out ?? '-',
                        'total_hours' => $totalHours,
                        'total_actual_hours' => $totalActualHours,
                    ];
                }
            }

            return response()->json(['data' => $data]);
        }
        elseif($flight_id){
            $flightIds = Flight::whereIn('master_id', $flight_id)
                ->pluck('id'); // Ensure you're using whereIn since $flight_id is an array

            $rosters = RosterServiceClient::with(['roster.airport', 'rosterService', 'employee'])
                ->whereHas('roster', function ($query) use ($request) {
                    $query->where('type', 1);  // Assuming type '1' is the correct filter for roster
                })
                ->whereHas('rosterService', function ($query) use ($flightIds) {
                    $query->whereIn('flight_id', $flightIds);  // Filter by the list of flight IDs
                })
                ->get();


            // Prepare the data to send as a response
            $data = $rosters->map(function ($roster) {
                $flight = Flight::where('id', $roster->rosterService->flight_id)->first();

                // Airline Logo
                $airline = Airline::where('id', $flight->airline_id)->first();
                $airline_logo_url = $airline ? asset('storage/airline_img/' . $airline->picture) : null;

                // Flight Number and Sector Information
                $flight = Flight::where('id', $roster->rosterService->flight_id)->first();
                if ($flight) {
                    $flight_number = $flight->flight_info;

                    // Sector details
                    $arrival_airport = Airport::where('id', $flight->arrival_airport_id)->first();
                    $departure_airport = Airport::where('id', $flight->departure_airport_id)->first();
                    $sector = $departure_airport->iata_code . ' - ' . $arrival_airport->iata_code;

                    // Service Type
                    $service_id = $roster->rosterService->service_id;
                    $slaService = AirlineSlaService::where('id', $service_id)->first();
                    if ($slaService->turnaround_service == 1) {
                        $service_type = 'Turnaround';
                    } elseif ($slaService->departure_service == 1) {
                        $service_type = 'Departure';
                    } elseif ($slaService->arrival_service == 1) {
                        $service_type = 'Arrival';
                    }

                    // STD and ATD
                    $std = $flight->std ? date('d-m-y H:i', strtotime($flight->std)) : '-';
                    $atd = $flight->atd ? date('d-m-y H:i', strtotime($flight->atd)) : '-';
                } else {
                    $flight_number = '-';
                    $sector = '-';
                    $service_type = '-';
                    $std = '-';
                    $atd = '-';
                }

                // Employee Information
                $employee = Employee::where('id', $roster->employee_id)->first();
                $staff_number = $employee->employee_id ?? '-';
                $position =  Department::where('id', $employee->department_id)->first();
                $position_name = $position->name ?? '-';

                // Total Hours Calculation

                $start = Carbon::parse($roster->time_in);
                $end = Carbon::parse($roster->time_out);
                $actual_start = Carbon::parse($roster->actual_time_in);
                $actual_end = Carbon::parse($roster->actual_time_out);

                $totalHours = $start->diff($end)->format('%h:%i');
                $totalActualHours =$actual_start->diff($actual_end)->format('%h:%i');

                return [
                    'airline_logo' => $airline_logo_url,
                    'flight_number' => $flight_number ?? '-',
                    'sector' => $sector ?? '-',
                    'service_type' => $service_type ?? '-',
                    'std_type' => 'STD',
                    'std_date_time' => $std,
                    'atd_type' => 'ATD',
                    'atd_date_time' => $atd,
                    'staff_number' => $staff_number ?? '-',
                    'first_name' => $employee->first_name ?? '-',
                    'last_name' => $employee->last_name ?? '-',
                    'position' => $position_name,
                    'base' => $roster->roster->airport->iata_code ?? '-',
                    'service' => $slaService->abbr ?? '-',
                    'start_date_time' => $roster->time_in ?? '-',
                    'actual_start_date_time' => $roster->actual_time_in ?? '-',
                    'release_date_time' => $roster->time_out ?? '-',
                    'actual_release_date_time' => $roster->actual_time_out ?? '-',
                    'total_hours' => $totalHours,
                    'total_actual_hours' => $totalActualHours,

                ];
            });

            return response()->json(['data' => $data]);


        }
        elseif($airline_id) {
            // if request has airline & date only

            $flightIds = Flight::whereIn('airline_id', $request->airline_id)->pluck('id');

            $rosterService = RosterService::with(['rosterServiceClients'])
                ->whereIn('flight_id', $flightIds)
                ->whereHas('rosterServiceClients', function ($query) use ($request) {
                    $query->where('is_active', 1)

                        ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                            $query->whereBetween('date', [
                                Carbon::parse($request->from_date),
                                Carbon::parse($request->to_date),
                            ]);
                        }, function ($query) use ($request) {

                            $query->when($request->month, function ($query) use ($request) {
                                $query->whereMonth('date', $request->month);
                            });
                            $query->when($request->year, function ($query) use ($request) {
                                $query->whereYear('date', $request->year);
                            });
                            $query->when($request->period, function ($query) use ($request) {
                                if ($request->period === '1-15') {
                                    $query->whereDay('date', '<=', 15);
                                } elseif ($request->period === '16-30') {
                                    $query->whereDay('date', '>=', 16);
                                }
                            });
                        });
                })
                ->get();

            $data = [];

            $rosterService->each(function ($rosterSer) use (&$data) {

                // Fetch flight and airline details outside of loop
                $flight = Flight::find($rosterSer->flight_id);
                $flight_number = $flight->flight_info ?? '-';
                $airline = Airline::find($flight->airline_id);
                $airline_logo_url = $airline ? asset('storage/airline_img/' . $airline->picture) : null;

                // Sector details
                $arrival_airport = Airport::find($flight->arrival_airport_id);
                $departure_airport = Airport::find($flight->departure_airport_id);
                $sector = ($departure_airport ? $departure_airport->iata_code : '-') . ' - ' . ($arrival_airport ? $arrival_airport->iata_code : '-');

                // Service Type
                $service_id = $rosterSer->service_id;
                $slaService = AirlineSlaService::find($service_id);
                if ($slaService) {
                    if ($slaService->turnaround_service == 1) {
                        $service_type = 'Turnaround';
                    } elseif ($slaService->departure_service == 1) {
                        $service_type = 'Departure';
                    } elseif ($slaService->arrival_service == 1) {
                        $service_type = 'Arrival';
                    } else {
                        $service_type = '-';
                    }
                } else {
                    $service_type = '-';
                }

                // STD and ATD
                $std = $flight && $flight->std ? date('d-m-y H:i', strtotime($flight->std)) : '-';
                $atd = $flight && $flight->atd ? date('d-m-y H:i', strtotime($flight->atd)) : '-';

                // Iterate through roster employees
                foreach ($rosterSer->rosterServiceClients as $rosterEmployee) {

                    $roster = Roster::find($rosterEmployee->roster_id);
                    $employee = Employee::find($rosterEmployee->employee_id);

                    if (!$employee) continue;

                    $staff_number = $employee->employee_id ?? '-';
                    $position = Department::find($employee->department_id);
                    $position_name = $position->name ?? '-';

                    // Total Hours Calculation
                    $start = Carbon::parse($rosterEmployee->time_in);
                    $end = Carbon::parse($rosterEmployee->time_out);
                    $actual_start = Carbon::parse($rosterEmployee->actual_time_in);
                    $actual_end = Carbon::parse($rosterEmployee->actual_time_out);

                    $totalHours = $start->diff($end)->format('%h:%i');
                    $totalActualHours =$actual_start->diff($actual_end)->format('%h:%i');

                    // Append data
                    $data[] = [
                        'airline_logo' => $airline_logo_url,
                        'flight_number' => $flight_number,
                        'sector' => $sector,
                        'service_type' => $service_type,
                        'std_type' => 'STD',
                        'std_date_time' => $std,
                        'atd_type' => 'ATD',
                        'atd_date_time' => $atd,
                        'staff_number' => $staff_number,
                        'first_name' => $employee->first_name ?? '-',
                        'last_name' => $employee->last_name ?? '-',
                        'position' => $position_name,
                        'base' => $roster->airport->iata_code ?? '-',
                        'service' => $slaService->abbr ?? '-',
                        'start_date_time' => $rosterEmployee->time_in ?? '-',
                        'actual_start_date_time' => $rosterEmployee->actual_time_in ?? '-',
                        'release_date_time' => $rosterEmployee->time_out ?? '-',
                        'actual_release_date_time' => $rosterEmployee->actual_time_out ?? '-',
                        'total_hours' => $totalHours,
                        'total_actual_hours' => $totalActualHours,
                    ];
                }

            });

            return response()->json(['data' => $data]);
        }
        else{
            $rosters = RosterServiceClient::with(['roster.airport', 'rosterService', 'employee'])
                ->whereHas('roster', function ($query) use ($request) {
                    $query->where('type', 1);

                })
                ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                    $query->whereBetween('date', [
                        Carbon::parse($request->from_date),
                        Carbon::parse($request->to_date),
                    ]);
                })
                ->when($request->month, function ($query) use ($request) {
                    $query->whereMonth('date', $request->month);
                })
                ->when($request->year, function ($query) use ($request) {
                    $query->whereYear('date', $request->year);
                })
                ->when($request->period, function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();



            // Prepare the data to send as a response
            $data = $rosters->map(function ($roster) {
                $flight = Flight::where('id', $roster->rosterService->flight_id)->first();

                // Airline Logo
                $airline = Airline::where('id',$flight->airline_id)->first();
                $airline_logo_url = $airline ? asset('storage/airline_img/' . $airline->picture) : null;

                // Flight Number and Sector Information
                $flight = Flight::where('id', $roster->rosterService->flight_id)->first();
                if ($flight) {
                    $flight_number = $flight->flight_info;

                    // Sector details
                    $arrival_airport = Airport::where('id', $flight->arrival_airport_id)->first();
                    $departure_airport = Airport::where('id', $flight->departure_airport_id)->first();
                    $sector = $departure_airport->iata_code . ' - ' . $arrival_airport->iata_code;

                    // Service Type
                    $service_id = $roster->rosterService->service_id;
                    $slaService = AirlineSlaService::where('id', $service_id)->first();
                    if ($slaService->turnaround_service == 1) {
                        $service_type = 'Turnaround';
                    } elseif ($slaService->departure_service == 1) {
                        $service_type = 'Departure';
                    } elseif ($slaService->arrival_service == 1) {
                        $service_type = 'Arrival';
                    }

                    // STD and ATD
                    $std = $flight->std ? date('d-m-y H:i', strtotime($flight->std)) : '-';
                    $atd = $flight->atd ? date('d-m-y H:i', strtotime($flight->atd)) : '-';
                } else {
                    $flight_number = '-';
                    $sector = '-';
                    $service_type = '-';
                    $std = '-';
                    $atd = '-';
                }

                // Employee Information
                $employee = Employee::where('id', $roster->employee_id)->first();
                $staff_number = $employee->employee_id ?? '-';
                if($employee) {
                    $position = Position::where('id', $employee->designation_id)->first();
                    $position_name = $position->name;
                } else {
                    $position_name = '-';
                }


                // Total Hours Calculation
                $start = Carbon::parse($roster->time_in);
                $end = Carbon::parse($roster->time_out);
                $actual_start = Carbon::parse($roster->actual_time_in);
                $actual_end = Carbon::parse($roster->actual_time_out);

                $totalHours = $start->diff($end)->format('%h:%i');
                $totalActualHours =$actual_start->diff($actual_end)->format('%h:%i');


                return [
                    'airline_logo' => $airline_logo_url,
                    'flight_number' => $flight_number ?? '-',
                    'sector' => $sector ?? '-',
                    'service_type' => $service_type ?? '-',
                    'std_type' => 'STD',
                    'std_date_time' => $std,
                    'atd_type' => 'ATD',
                    'atd_date_time' => $atd,
                    'staff_number' => $staff_number ?? '-',
                    'first_name' => $employee->first_name ?? '-',
                    'last_name' => $employee->last_name ?? '-',
                    'position' => $position_name,
                    'base' => $roster->roster->airport->iata_code ?? '-',
                    'service' => $slaService->abbr ?? '-',
                    'start_date_time' => $roster->time_in ?? '-',
                    'actual_start_date_time' => $roster->actual_time_in ?? '-',
                    'release_date_time' => $roster->time_out ?? '-',
                    'actual_release_date_time' => $roster->actual_time_out ?? '-',
                    'total_hours' => $totalHours,
                    'total_actual_hours' => $totalActualHours,
                ];
            });

            return response()->json(['data' => $data]);
        }


    }


    // Export Roster Report

    public function getExportRosterReport()
    {
        $allServices = Service::all();

        $rosterServices = RosterService::with([
            'slaService',
            'rosterServiceEmployees.employee',
            'flight',
            'rosterServiceClients' => function ($query) {
                $query->where('is_active', 1);
            }
        ])
            ->where('flight_id', '!=', -1)
            ->where('service_id', '!=', -1)
            ->whereHas('rosterServiceClients', function ($query) {
                $query->where('is_active', 1);
            })
            ->get()
            ->groupBy('flight_id');

        $data = $rosterServices->map(function ($groupedRosterServices) use ($allServices) {
            $firstRosterService = $groupedRosterServices->first();
            $flight = $firstRosterService->flight;

            $flight_info = $flight->flight_info;
            $arrivalAirport = Airport::find($flight->arrival_airport_id);
            $departureAirport = Airport::find($flight->departure_airport_id);
            $sector = $departureAirport->iata_code . ' - ' . $arrivalAirport->iata_code;
            $std = date('d M y H:i', strtotime($flight->std));
            $sta = date('d M y H:i', strtotime($flight->sta));

            // Prepare the base data array for each flight
            $result = [
                'flight_number' => $flight_info . ' (' . $sector . ')',
                'std' => $std,
                'sta' => $sta,
            ];

            // Initialize columns for each service with empty values
            foreach ($allServices as $service) {
                $result[$service->abbr . '_staff'] = '';
                $result[$service->abbr . '_time_in'] = '';
                $result[$service->abbr . '_time_out'] = '';
            }

            foreach ($groupedRosterServices as $rosterService) {
                $slaService = $rosterService->slaService;
                $requiredStaff = 0;

                if ($slaService) {
                    // Determine the required staff count based on departure or arrival
                    $requiredStaff = $slaService->departure_service == 1 ? $slaService->dep_staff_req : $slaService->arr_staff_req;

                    // Retrieve assigned employees

                    $employeeList = $rosterService->rosterServiceEmployees
                        ->filter(function ($employee) {
                            return $employee->is_active == 1;
                        })
                        ->values() // Reset indices to 0-based
                        ->map(function ($employee, $index) {
                            $emp = Employee::find($employee->employee_id);
                            return $emp ? ($index + 1) . '. ' . $emp->first_name . ' ' . $emp->last_name : null;
                        })
                        ->filter()
                        ->toArray();

                    // Count currently assigned employees
                    $assignedCount = count($employeeList);


                    if ($assignedCount < $requiredStaff) {
                        for ($i = $assignedCount + 1; $i <= $requiredStaff; $i++) {
                            $employeeList[] = $i . '. <span class="text-danger">Un-Assigned</span>';
                        }
                    } elseif ($assignedCount > $requiredStaff) {
                        // If assigned count is more than required staff, mark the extra employees
                        for ($i = $requiredStaff; $i < $assignedCount; $i++) {
                            if (isset($employeeList[$i])) {
                                $employeeList[$i] = '<span class="text-nowrap bg-danger bg-opacity-75">' . $employeeList[$i] . '</span>';
                            }
                        }
                    }

                    // Get service and roster client times
                    $sla = Sla::find($slaService->airline_sla_id);
                    $service = Service::find($sla ? $sla->service_id : null);
                    $rosterClient = RosterServiceClient::where('roster_id', $rosterService->roster_id)->first();

                    if ($service && $rosterClient) {
                        $result[$service->abbr . '_staff'] = implode('<br>', $employeeList);
                        $result[$service->abbr . '_time_in'] = date('H:i', strtotime($rosterClient->time_in));
                        $result[$service->abbr . '_time_out'] = date('H:i', strtotime($rosterClient->time_out));
                    }
                }
            }

            return $result;
        })->filter()->values();

        return response()->json($data);
    }




//     Staff Allocation Report

//    public function getStaffAllocationReport()
//    {
//        // Fetch all services to use for headers
//        $allServices = Service::all();
//
//        $rosterServices = RosterService::with([
//            'slaService',
//            'rosterServiceEmployees.employee',
//            'flight',
//            'rosterServiceClients' => function ($query) {
//                $query->where('is_active', 1);
//            }
//        ])
//            ->where('flight_id', '!=', -1)
//            ->where('service_id', '!=', -1)
//            ->whereHas('rosterServiceClients', function ($query) {
//                $query->where('is_active', 1);
//            })
//            ->get()
//            ->groupBy('flight_id');
//
//        $data = $rosterServices->map(function ($groupedRosterServices) use ($allServices) {
//            // Get the first roster service for flight details
//            $firstRosterService = $groupedRosterServices->first();
//            $flight = $firstRosterService->flight;
//
//            if (!$flight) {
//                return null; // Skip if flight data is missing
//            }
//
//            $flight_info = $flight->flight_info;
//            $arrivalAirport = Airport::find($flight->arrival_airport_id);
//            $departureAirport = Airport::find($flight->departure_airport_id);
//            $sector = $departureAirport->iata_code . ' - ' . $arrivalAirport->iata_code;
//            $std = date('d M y H:i', strtotime($flight->std));
//            $sta = date('d M y H:i', strtotime($flight->sta));
//
//            // Prepare the data array for each flight
//            $result = [
//                'flight_number' => $flight_info . ' (' . $sector . ')',
//                'std' => $std,
//                'sta' => $sta,
//            ];
//
//            // Initialize each service column with an empty string
//            foreach ($allServices as $service) {
//                $result[$service->abbr] = '';
//            }
//
//            // Populate each service column with employee names
//            foreach ($groupedRosterServices as $rosterService) {
//                $slaService = $rosterService->slaService;
//                $rosterServiceClients = $rosterService->rosterServiceClients;
//
//                $requiredStaff = 0;
//
//                if ($slaService) {
//                    // Determine the required staff count based on departure or arrival
//                    if ($slaService->departure_service == 1) {
//                        $requiredStaff = $slaService->dep_staff_req ?? 0;
//                    } elseif ($slaService->arrival_service == 1) {
//                        $requiredStaff = $slaService->arr_staff_req ?? 0;
//                    }
//
//
//
//                    // Get active employees assigned to this roster service and format them with numbering
//                    $employeeList = $rosterService->rosterServiceEmployees
//                        ->filter(function ($employee) {
//                            return $employee->is_active == 1;
//                        })
//                        ->map(function ($employee, $index) {
//                            $emp = Employee::find($employee->employee_id);
//                            return $emp ? ($index + 1) . '. ' . $emp->first_name . ' ' . $emp->last_name : null;
//                        })
//                        ->filter()
//                        ->toArray();
//
//
//                    // Count currently assigned employees
//                    $assignedCount = count($employeeList);
//
//
//                    // Fill in "Unassigned" for the remaining slots if the assigned count is less than required
//                    if ($assignedCount < $requiredStaff) {
//                        for ($i = $assignedCount + 1; $i <= $requiredStaff; $i++) {
//                            $employeeList[] = $i . '. <span class="text-danger">Un-Assigned</span>';
//                        }
//                    } elseif ($assignedCount > $requiredStaff) {
//                        // If assigned count is more than required staff, mark the extra employees
////                        for ($i = $requiredStaff; $i < $assignedCount; $i++) {
////                            $employeeList[$i] = '<span class="text-nowrap bg-danger bg-opacity-75">' . $employeeList[$i] . '</span>';
////                        }
//                        for ($i = $requiredStaff; $i < $assignedCount; $i++) {
//                            if (isset($employeeList[$i])) { // Ensure the index exists
//                                $employeeList[$i] = '<span class="text-nowrap bg-danger bg-opacity-75">' . $employeeList[$i] . '</span>';
//                            }
//                        }
//
//                    }
//
////                    $employeeList = $rosterService->rosterServiceEmployees
////                        ->filter(function ($employee) {
////                            return $employee->is_active == 1;
////                        })
////                        ->map(function ($employee, $index) {
////                            $emp = Employee::find($employee->employee_id);
////                            return $emp ? ($index + 1) . '. ' . $emp->first_name . ' ' . $emp->last_name : null;
////                        })
////                        ->filter()
////                        ->values()
////                        ->toArray();
////
////                    // Count currently assigned employees
////                    $assignedCount = count($employeeList);
////
////                    // Fill in "Unassigned" for the remaining slots if the assigned count is less than required
////                    if ($assignedCount < $requiredStaff) {
////                        for ($i = $assignedCount + 1; $i <= $requiredStaff; $i++) {
////                            $employeeList[] = $i . '. <span class="text-danger">Un-Assigned</span>';
////                        }
////                    } elseif ($assignedCount > $requiredStaff) {
////                        // If assigned count is more than required staff, mark the extra employees
////                        for ($i = $requiredStaff; $i < $assignedCount; $i++) {
////                            if (isset($employeeList[$i])) { // Ensure the index exists
////                                $employeeList[$i] = '<span class="text-nowrap bg-danger bg-opacity-75">' . $employeeList[$i] . '</span>';
////                            }
////                        }
////                    }
//
//
//                    // Find the SLA and corresponding service for this roster service
//                    $sla = Sla::find($slaService->airline_sla_id);
//                    $service = Service::find($sla ? $sla->service_id : null);
//
//                    // Append the numbered employee names to the corresponding service abbreviation
//                    if ($service) {
//                        $result[$service->abbr] = implode('<br>', $employeeList);
//
//                    }
//                }
//            }
//
//
//            return $result;
//        })->filter()->values();
//
//        return response()->json($data);
//    }

    public function getStaffAllocationReport()
    {
        // Fetch all services to use for headers
        $allServices = Service::all();

        $rosterServices = RosterService::with([
            'slaService',
            'rosterServiceEmployees.employee',
            'flight',
            'rosterServiceClients' => function ($query) {
                $query->where('is_active', 1);
            }
        ])
            ->where('flight_id', '!=', -1)
            ->where('service_id', '!=', -1)
            ->whereHas('rosterServiceClients', function ($query) {
                $query->where('is_active', 1);
            })
            ->get()
            ->groupBy('flight_id');

        $data = $rosterServices->map(function ($groupedRosterServices) use ($allServices) {
            // Get the first roster service for flight details
            $firstRosterService = $groupedRosterServices->first();
            $flight = $firstRosterService->flight;

            if (!$flight) {
                return null; // Skip if flight data is missing
            }

            $flight_info = $flight->flight_info;
            $arrivalAirport = Airport::find($flight->arrival_airport_id);
            $departureAirport = Airport::find($flight->departure_airport_id);
            $sector = $departureAirport->iata_code . ' - ' . $arrivalAirport->iata_code;
            $std = date('d M y H:i', strtotime($flight->std));
            $sta = date('d M y H:i', strtotime($flight->sta));

            // Prepare the data array for each flight
            $result = [
                'flight_number' => $flight_info . ' (' . $sector . ')',
                'std' => $std,
                'sta' => $sta,
            ];

            // Initialize each service column with an empty string
            foreach ($allServices as $service) {
                $result[$service->abbr] = '';
            }

            // Populate each service column with employee names
            foreach ($groupedRosterServices as $rosterService) {
                $slaService = $rosterService->slaService;
                $rosterServiceClients = $rosterService->rosterServiceClients;

                $requiredStaff = 0;

                if ($slaService) {
                    // Determine the required staff count based on departure or arrival
                    if ($slaService->departure_service == 1) {
                        $requiredStaff = $slaService->dep_staff_req ?? 0;
                    } elseif ($slaService->arrival_service == 1) {
                        $requiredStaff = $slaService->arr_staff_req ?? 0;
                    }

                    // Reset employee numbering for this service
                    $employeeList = $rosterService->rosterServiceEmployees
                        ->filter(function ($employee) {
                            return $employee->is_active == 1;
                        })
                        ->values() // Reset indices to 0-based
                        ->map(function ($employee, $index) {
                            $emp = Employee::find($employee->employee_id);
                            return $emp ? ($index + 1) . '. ' . $emp->first_name . ' ' . $emp->last_name : null;
                        })
                        ->filter()
                        ->toArray();

                    // Count currently assigned employees
                    $assignedCount = count($employeeList);

                    if ($assignedCount < $requiredStaff) {
                        for ($i = $assignedCount + 1; $i <= $requiredStaff; $i++) {
                            $employeeList[] = $i . '. <span class="text-danger">Un-Assigned</span>';
                        }
                    } elseif ($assignedCount > $requiredStaff) {

                        for ($i = $requiredStaff; $i < $assignedCount; $i++) {
                            if (isset($employeeList[$i])) { // Ensure the index exists
                                $employeeList[$i] = '<span class="text-nowrap bg-danger bg-opacity-75">' . $employeeList[$i] . '</span>';
                            }
                        }
                    }

                    $sla = Sla::find($slaService->airline_sla_id);
                    $service = Service::find($sla ? $sla->service_id : null);


                    if ($service) {
                        $result[$service->abbr] = implode('<br>', $employeeList);
                    }
                }
            }

            return $result;
        })->filter()->values();

        return response()->json($data);
    }




    // by Staff Report

    public function getbyStaffReport(Request $request)
    {


        $department_id = $request->department_id;

        if($department_id){

            $rosterServiceClients = RosterServiceClient::with(['employee', 'rosterService'])
                ->whereIn('employee_id', function ($query) use ($department_id) {
                    $query->select('id')->from('hrm_employees')->where('department_id', $department_id);
                })
                ->where('is_active', 1)
                // Apply date range filter if both from_date and to_date are provided
                ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                    $query->whereBetween('date', [
                        Carbon::parse($request->from_date),
                        Carbon::parse($request->to_date),
                    ]);
                })
                // Apply year filter, if provided
                ->when($request->year, function ($query) use ($request) {
                    $query->whereYear('date', $request->year);
                })
                // Apply month filter, if provided
                ->when($request->month, function ($query) use ($request) {
                    $query->whereMonth('date', $request->month);
                })
                // Apply period filter, if provided (1-15 or 16-30)
                ->when($request->period, function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();

        }else {
            $rosterServiceClients = RosterServiceClient::with(['employee', 'rosterService'])
                ->where('is_active', 1)
                ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                    $query->whereBetween('date', [
                        Carbon::parse($request->from_date),
                        Carbon::parse($request->to_date),
                    ]);
                })
                ->when($request->year, function ($query) use ($request) {
                    $query->whereYear('date', $request->year);
                })

                // Apply month filter, if provided
                ->when($request->month, function ($query) use ($request) {
                    $query->whereMonth('date', $request->month);
                })

                // Apply period filter if provided (within the month)
                ->when($request->period, function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();

        }
        // Get unique employee IDs from the roster service clients
        $uniqueEmployeeIds = $rosterServiceClients->pluck('employee_id')->unique();

        // Fetch employee details for the unique IDs
        $uniqueEmployees = Employee::whereIn('id', $uniqueEmployeeIds)->get();

        $data = $uniqueEmployees->map(function ($employee, $index) use ($rosterServiceClients) {
            // Get Designation
            $department = Department::where('id', $employee->department_id)->first();
            $departmentName = $department->name ?? '-';


            //Get Company
            $company = Company::where('id', $employee->company_id)->first();
            $companyName = $company->name ?? '-';


            // Calculate hours for each Roster type (with overlap, without overlap)
            $plannedServices = [];
            $actualServices = [];

            $plannedOfficeService = [];
            $actualOfficeService = [];

            // Initialize variables for Office Hours
            $withoutOfficeOverlap = 0;
            $withoutOfficeActualOverlap = 0;

            // Initialize variables for Roster Hours
            $withoutOverlap = 0;
            $withoutActualOverlap = 0;

            // Office Hours Calculation
            $officeRosters = $rosterServiceClients->filter(function ($rosterServiceClient) use ($employee) {
                return $rosterServiceClient->employee_id == $employee->id && $rosterServiceClient->roster->type == 2;
            });

            foreach ($officeRosters as $rosterEmployee) {
                $startTime = Carbon::parse($rosterEmployee->time_in);
                $endTime = Carbon::parse($rosterEmployee->time_out);
                $actualTime = Carbon::parse($rosterEmployee->actual_time_in);
                $actualEndTime = Carbon::parse($rosterEmployee->actual_time_out);

                // Calculate time without overlap for planned hours
                $withoutOfficeOverlap += $endTime->diffInMinutes($startTime);

                // Calculate time without overlap for actual hours
                $withoutOfficeActualOverlap += $actualEndTime->diffInMinutes($actualTime);

                // Collect start and end times for planned hours
                $plannedOfficeService[] = [
                    'start_datetime' => $startTime,
                    'end_datetime' => $endTime,
                ];

                // Collect start and end times for actual hours
                $actualOfficeService[] = [
                    'start_datetime' => $actualTime,
                    'end_datetime' => $actualEndTime,
                ];
            }

            // Calculate Office overlap time for planned hours
            $totalOfficePlannedOverlap = $this->calculateOverlapTime($plannedOfficeService);
            $totalOfficeActualOverlap = $this->calculateOverlapTime($actualOfficeService);

            // Format times into hours and minutes for Office Hours
            $plannedOfficeWithoutOverlap = sprintf('%02d:%02d', floor($withoutOfficeOverlap / 60), $withoutOfficeOverlap % 60);
            $plannedOfficeWithOverlap = sprintf('%02d:%02d', floor($totalOfficePlannedOverlap / 60), $totalOfficePlannedOverlap % 60);
            $actualOfficeWithoutOverlap = sprintf('%02d:%02d', floor($withoutOfficeActualOverlap / 60), $withoutOfficeActualOverlap % 60);
            $actualOfficeWithOverlap = sprintf('%02d:%02d', floor($totalOfficeActualOverlap / 60), $totalOfficeActualOverlap % 60);

            // Roster Hours Calculation
            $employeeRosters = $rosterServiceClients->filter(function ($rosterServiceClient) use ($employee) {
                return $rosterServiceClient->employee_id == $employee->id && $rosterServiceClient->roster->type == 1;
            });


            foreach ($employeeRosters as $rosterEmployee) {
                $startTime = Carbon::parse($rosterEmployee->time_in);
                $endTime = Carbon::parse($rosterEmployee->time_out);
                $actualTime = Carbon::parse($rosterEmployee->actual_time_in);
                $actualEndTime = Carbon::parse($rosterEmployee->actual_time_out);

                // Calculate time without overlap for planned hours
                $withoutOverlap += $endTime->diffInMinutes($startTime);

                // Calculate time without overlap for actual hours
                $withoutActualOverlap += $actualEndTime->diffInMinutes($actualTime);

                // Collect start and end times for planned hours
                $plannedServices[] = [
                    'start_datetime' => $startTime,
                    'end_datetime' => $endTime,
                ];

                // Collect start and end times for actual hours
                $actualServices[] = [
                    'start_datetime' => $actualTime,
                    'end_datetime' => $actualEndTime,
                ];
            }


            // Calculate overlap time for planned and actual roster hours
            $totalPlannedOverlap = $this->calculateOverlapTime($plannedServices);
            $totalActualOverlap = $this->calculateOverlapTime($actualServices);

            // Format times into hours and minutes for Roster Hours
            $plannedWithoutOverlap = sprintf('%02d:%02d', floor($withoutOverlap / 60), $withoutOverlap % 60);
            $plannedWithOverlap = sprintf('%02d:%02d', floor($totalPlannedOverlap / 60), $totalPlannedOverlap % 60);
            $actualWithoutOverlap = sprintf('%02d:%02d', floor($withoutActualOverlap / 60), $withoutActualOverlap % 60);
            $actualWithOverlap = sprintf('%02d:%02d', floor($totalActualOverlap / 60), $totalActualOverlap % 60);


            // Calculate Break Time
            $rosterEmp = RosterServiceClient::where('employee_id', $employee->id)->where('is_active', 1)->get();
            $totalBreakHours = 0;
            $totalBreakMinutes = 0;
            foreach ($rosterEmp as $rosterEmployee) {
                $breaks = StaffBreak::where('roster_service_employee_id', $rosterEmployee->id)->get();
                foreach ($breaks as $break) {
                    $breakStart = Carbon::parse($break->from);
                    $breakEnd = Carbon::parse($break->to);
                    $totalBreakHours += $breakEnd->diffInHours($breakStart);
                    $totalBreakMinutes += $breakEnd->diffInMinutes($breakStart);
                }
            }

            $totalBreakHours = floor($totalBreakMinutes / 60);
            $totalBreakMinutes = $totalBreakMinutes % 60;
            $totalBreakTime = sprintf('%02d:%02d', $totalBreakHours, $totalBreakMinutes);

            // Total hours calculation
            $totalHours = $this->calculateTotalHours([
                $plannedWithOverlap,
                $plannedOfficeWithOverlap,
            ]);

            $totalOficeHours = $this->calculateTotalHours([
                $actualOfficeWithOverlap,
                $actualWithOverlap,
            ]);

            // Prepare the final data for each employee
            return [
                'no' => $index + 1,
                'staff_no' => $employee->employee_id ?? '-',
                'first_name' => $employee->first_name ?? '-',
                'last_name' => $employee->last_name ?? '-',
                'position' => $departmentName,
                'cost_center' => $employee->cost_center ?? '-',
                'company' => $companyName,
                'base' => $employee->user->airport->iata_code ?? '-',
                'pf' => $employee->pf ?? '-',
                'planned_hours_with_overlap' => $plannedOfficeWithOverlap,
                'planned_hours_without_overlap' => $plannedOfficeWithoutOverlap,
                'actual_hours_with_overlap' => $actualOfficeWithOverlap,
                'actual_hours_without_overlap' => $actualOfficeWithoutOverlap,
                'roster_hours_planned_with_overlap' => $plannedWithOverlap,
                'roster_hours_planned_without_overlap' => $plannedWithoutOverlap,
                'roster_hours_actual_with_overlap' => $actualWithOverlap,
                'roster_hours_actual_without_overlap' => $actualWithoutOverlap,
                'office_breaks' => $totalBreakTime,
                'total_hours' => $totalHours,
                'total_office_hours' => $totalOficeHours,
            ];
        });

        // Return the data as a JSON response
        return response()->json([
            'data' => $data
        ]);
    }

    private function calculateOverlapTime($services)
    {
        // Sort services by start time
        usort($services, function ($a, $b) {
            return $a['start_datetime']->lt($b['start_datetime']) ? -1 : 1;
        });

        // Calculate overlap time
        $totalTimeSpentMinutes = 0;
        $lastEndTime = Carbon::createFromTimestamp(0);

        foreach ($services as $service) {
            $start = $service['start_datetime'];
            $end = $service['end_datetime'];

            if ($lastEndTime !== null && $start->lt($lastEndTime)) {
                $start = $lastEndTime;
            }

            if ($start->lt($end)) {
                $totalTimeSpentMinutes += $start->diffInMinutes($end);
            }

            $lastEndTime = $end->gt($lastEndTime) ? $end : $lastEndTime;
        }

        return $totalTimeSpentMinutes;
    }

    private function calculateTotalHours($times)
    {
        // Convert each time to minutes and sum them
        $totalMinutes = array_reduce($times, function ($carry, $time) {
            list($hours, $minutes) = explode(':', $time);
            return $carry + ($hours * 60) + $minutes;
        }, 0);

        // Convert total minutes back to hours and minutes format
        return sprintf('%02d:%02d', floor($totalMinutes / 60), $totalMinutes % 60);
    }



    // Office Duty Report
    public function getOfficeDutyReport(Request $request)
    {
//        dd($request->all());

        $department_id = $request->department_id;
        $officeRosterType = '2';


       if($department_id){
           $hrm_employees = Employee::where('department_id', $department_id)->get();

           $rosterServiceClients = RosterServiceClient::with(['employee', 'rosterService'])
               ->whereIn('employee_id', function ($query) use ($department_id) {
                   $query->select('id')->from('hrm_employees')->where('department_id', $department_id);
               })
               ->whereHas('roster', function ($query) use ($officeRosterType) {
                   $query->where('type', '=', $officeRosterType);
                   $query->where('status', '=', '1');
               })
               ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                   $query->whereBetween('date', [
                       Carbon::parse($request->from_date),
                       Carbon::parse($request->to_date),
                   ]);
               })
               ->when($request->year, function ($query) use ($request) {
                   $query->whereYear('date', $request->year);
               })

               // Apply month filter, if provided
               ->when($request->month, function ($query) use ($request) {
                   $query->whereMonth('date', $request->month);
               })

               // Apply period filter if provided (within the month)
               ->when($request->period, function ($query) use ($request) {
                   if ($request->period === '1-15') {
                       $query->whereDay('date', '<=', 15);
                   } elseif ($request->period === '16-30') {
                       $query->whereDay('date', '>=', 16);
                   }
               })
               ->get();
       }else {

           $rosterServiceClients = RosterServiceClient::with(['employee', 'rosterService'])
               ->whereHas('roster', function ($query) use ($officeRosterType) {
                   $query->where('type', '=', $officeRosterType);
                   $query->where('status', '=', '1');
               })
               ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                   $query->whereBetween('date', [
                       Carbon::parse($request->from_date),
                       Carbon::parse($request->to_date),
                   ]);
               })
               ->when($request->year, function ($query) use ($request) {
                   $query->whereYear('date', $request->year);
               })

               // Apply month filter, if provided
               ->when($request->month, function ($query) use ($request) {
                   $query->whereMonth('date', $request->month);
               })

               // Apply period filter if provided (within the month)
               ->when($request->period, function ($query) use ($request) {
                   if ($request->period === '1-15') {
                       $query->whereDay('date', '<=', 15);
                   } elseif ($request->period === '16-30') {
                       $query->whereDay('date', '>=', 16);
                   }
               })
               ->get();
       }

        $data = $rosterServiceClients->map(function ($rosterServiceClient, $index) {

            $employee = Employee::where('id', $rosterServiceClient->employee_id)->first();


            // Roster
            $roster = Roster::where('id', $rosterServiceClient->roster_id)->first();


            //Get Department
            $department = Department::where('id', $employee->department_id)->first();
            $departmentName = $department->name ?? '-';

            //Get Company
            $company = Company::where('id', $employee->company_id)->first();
            $companyName = $company->name ?? '-';

            //Get Airport Base

            $airport = Airport::where('id', $roster->airport_id)->first();
            $base = $airport->iata_code ?? '-';

            // Show Duty
            $condition = Condition::where('id', $rosterServiceClient->condition_id)->first();
            $conditionName = $condition->name ?? '-';

            // Show Planned From & To
            $plannedFrom = Carbon::parse($rosterServiceClient->time_in)->format('d-m-y H:i');
            $plannedTo = Carbon::parse($rosterServiceClient->time_out)->format('d-m-y H:i');

            // Calculate Planned Duration
            $plannedDuration = Carbon::parse($rosterServiceClient->time_in)->diffInHours(Carbon::parse($rosterServiceClient->time_out));

            // Actual From & To
            $actualFrom = $rosterServiceClient->actual_time_in ? Carbon::parse($rosterServiceClient->actual_time_in)->format('d-m-y H:i') : '-';
            $actualTo = $rosterServiceClient->actual_time_out ? Carbon::parse($rosterServiceClient->actual_time_out)->format('d-m-y H:i') : '-';

            // Calculate Actual Duration
            $actualDuration = $rosterServiceClient->actual_time_in ? Carbon::parse($rosterServiceClient->actual_time_in)->diffInHours(Carbon::parse($rosterServiceClient->actual_time_out)) : '-';


            return [
                'no' => $index + 1,
                'staff_no' => $employee->employee_id ?? '-',
                'first_name' => $employee->first_name ?? '-',
                'last_name' => $employee->last_name ?? '-',
                'position' => $departmentName,
                'cost_center' => $employee->cost_center ?? '-',
                'company' => $companyName,
                'base' => $base,
                'duty' => $conditionName,
                'planned_from' => $plannedFrom,
                'planned_to' => $plannedTo,
                'planned_duration' => $plannedDuration,
                'actual_from' => $actualFrom,
                'actual_to' => $actualTo,
                'actual_duration' => $actualDuration,
                'remarks' => $rosterServiceClient->remark ?? '-',
                'created_at' => $rosterServiceClient->created_at->format('d-m-y H:i'),
            ];
        });

        // Return the data as a JSON response
        return response()->json([
            'data' => $data
        ]);
    }

    // Airline Report

    public function getAirlineReport(Request $request)
    {

        $flight_id =  $request->flight_id;
        $airline_id = $request->airline_id;

        if($flight_id){
            // When Flight ID is provided
            $flightIds = Flight::whereIn('master_id', $flight_id)
                ->pluck('id');

            $rosterService = RosterService::with(['rosterServiceClients' => function ($query) {
                $query->where('is_active', 1);
            }])
                ->whereIn('flight_id', $flightIds) // Use `whereIn` to match multiple flight IDs
                ->get();

        }elseif($airline_id){
                // When Airline ID is provided
            $flightIds = Flight::whereIn('airline_id', $request->airline_id)->pluck('id');

            $rosterService = RosterService::with(['rosterServiceClients' => function ($query) {
                $query->where('is_active', 1);
            }])
                ->whereIn('flight_id', $flightIds)
                ->get();
        }
        else{

//            $rosterService = RosterService::with(['rosterServiceClients' => function ($query) {
//                $query->where('is_active', 1);
//            }])
//                ->where('flight_id', '!=', -1)
//                ->where('service_id', '!=', -1)
//                ->get();
//
//            $uniqueFlightIDs = $rosterService->pluck('flight_id')->unique();
//            dd($uniqueFlightIDs);

            $rosters = Roster::with(['rosterServices.rosterServiceClients' => function ($query) {
                $query->where('is_active', 1);
            }])
                ->where('airline_id', '!=', -1)
                ->whereHas('rosterServices.rosterServiceClients', function ($query) {
                    $query->where('is_active', 1);
                })
                ->get();



            $airlineData = [];

            foreach ($rosters as $roster) {


                $decodedIDs = json_decode($roster->airline_id, true);

                if (is_array($decodedIDs)) {
                    foreach ($decodedIDs as $airlineID) {
                        $plannedHours = 0;
                        $actualHours = 0;

                        // Get the roster service clients for the current roster
                        $rosterServiceClients = RosterServiceClient::where('roster_id', $roster->id)
                            ->where('is_active', 1)
                            ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                                $query->whereBetween('date', [
                                    Carbon::parse($request->from_date),
                                    Carbon::parse($request->to_date),
                                ]);
                            })
                            ->when($request->month, function ($query) use ($request) {
                                $query->whereMonth('date', $request->month);
                            })
                            ->when($request->year, function ($query) use ($request) {
                                $query->whereYear('date', $request->year);
                            })
                            ->when($request->period, function ($query) use ($request) {
                                if ($request->period === '1-15') {
                                    $query->whereDay('date', '<=', 15);
                                } elseif ($request->period === '16-30') {
                                    $query->whereDay('date', '>=', 16);
                                }
                            })
                            ->get();



                        foreach ($rosterServiceClients as $rosterServiceClient) {
                            // Calculate planned hours
                            $timeIn = $rosterServiceClient->time_in;
                            $timeOut = $rosterServiceClient->time_out;
                            if ($timeIn && $timeOut) {
                                $plannedHours += round((strtotime($timeOut) - strtotime($timeIn)) / 3600, 2);
                            }

                            // Calculate actual hours
                            $actualTimeIn = $rosterServiceClient->actual_time_in;
                            $actualTimeOut = $rosterServiceClient->actual_time_out;
                            if ($actualTimeIn && $actualTimeOut) {
                                $actualHours += round((strtotime($actualTimeOut) - strtotime($actualTimeIn)) / 3600, 2);
                            }
                        }

                        $plannedHours = $plannedHours > 0 ? $plannedHours : 0;
                        $actualHours = $actualHours > 0 ? $actualHours : 0;

//                        $plannedHours = $plannedHours > 0 ? $plannedHours : '-';
//                        $actualHours = $actualHours > 0 ? $actualHours : '-';

                        // Store data for each airline
                        if (!isset($airlineData[$airlineID])) {
                            $airlineData[$airlineID] = [
                                'planned_hours' => $plannedHours,
                                'actual_hours' => $actualHours
                            ];
                        } else {
                            // Sum the planned and actual hours if the airline ID already exists
                            $airlineData[$airlineID]['planned_hours'] += $plannedHours;
                            $airlineData[$airlineID]['actual_hours'] += $actualHours;
                        }

                    }
                }
            }
            // Get unique airline IDs
            $uniqueAirlineIDs = array_keys($airlineData);

            $airlines = Airline::whereIn('id', $uniqueAirlineIDs)->get();
            // Prepare data for DataTables
            $data = $airlines->map(function ($airline, $index) use ($airlineData) {
                return [
                    'no' => $index + 1,
                    'logo' => asset('storage/airline_img/' . $airline->picture),
                    'airline' => $airline->name,
                    'planned_hours' => $airlineData[$airline->id]['planned_hours'],
                    'actual_hours' => $airlineData[$airline->id]['actual_hours'],
                ];
            });

            return response()->json([
                'data' => $data
            ]);

        }

        // Calculate Data wnen Flight ID  or Airline ID is provided

        // Initialize array to hold data by unique airlines
        $airlineData = [];

        $rosterService->map(function ($rosterService) use (&$airlineData, $request) {
            $flight = $rosterService->flight;

            $airline = Airline::where('id', $flight->airline_id)->first();

            if (!$airline) {
                return;
            }

            $airlineId = $airline->id;
            $logo = asset('storage/airline_img/' . $airline->picture);
            $airline_name = $airline->name;

            $plannedHours = 0;
            $actualHours = 0;

            // Get the roster service clients for the current roster
            $rosterServiceClients = RosterServiceClient::where('roster_service_id', $rosterService->id)
                ->where('is_active', 1)
                ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                    $query->whereBetween('date', [
                        Carbon::parse($request->from_date),
                        Carbon::parse($request->to_date),
                    ]);
                })
                ->when($request->month, function ($query) use ($request) {
                    $query->whereMonth('date', $request->month);
                })
                ->when($request->year, function ($query) use ($request) {
                    $query->whereYear('date', $request->year);
                })
                ->when($request->period, function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();


            foreach ($rosterServiceClients as $rosterServiceClient) {
                // Calculate planned hours
                $timeIn = $rosterServiceClient->time_in;
                $timeOut = $rosterServiceClient->time_out;
                if ($timeIn && $timeOut) {
                    $plannedHours += round((strtotime($timeOut) - strtotime($timeIn)) / 3600, 2);
                }

                // Calculate actual hours
                $actualTimeIn = $rosterServiceClient->actual_time_in;
                $actualTimeOut = $rosterServiceClient->actual_time_out;
                if ($actualTimeIn && $actualTimeOut) {
                    $actualHours += round((strtotime($actualTimeOut) - strtotime($actualTimeIn)) / 3600, 2);
                }
            }

            // If the airline has already been processed, accumulate its hours
            if (isset($airlineData[$airlineId])) {
                $airlineData[$airlineId]['planned_hours'] += $plannedHours;
                $airlineData[$airlineId]['actual_hours'] += $actualHours;
            } else {
                // If airline is not yet in the data, add it
                $airlineData[$airlineId] = [
                    'logo' => $logo,
                    'airline' => $airline_name,
                    'planned_hours' => $plannedHours,
                    'actual_hours' => $actualHours,
                ];
            }
        });

        $index = 1;
        // Final array with calculated hours
        $data = array_map(function($item) use (&$index) {
            return [
                 'no' =>  $index++,
                'logo' => $item['logo'],
                'airline' => $item['airline'],
                'planned_hours' => $item['planned_hours'] > 0 ? $item['planned_hours'] : '-',
                'actual_hours' => $item['actual_hours'] > 0 ? $item['actual_hours'] : '-',
            ];
        }, $airlineData);

        return response()->json([
            'data' => array_values($data) // Convert associative array to indexed array for JSON response
        ]);
    }


    // Get Flight Report
    public function getFlightReport(Request $request)
    {
        $index = 1;

        $flight_id =  $request->flight_id;

        if($flight_id){
            $flightIds = Flight::whereIn('master_id', $flight_id)
                ->pluck('id');

            $flights = RosterService::with(['flight', 'rosterServiceClients' => function ($query) {
                $query->where('is_active', 1);
            }])
                ->whereIn('flight_id', $flightIds) // Use `whereIn` to match multiple flight IDs
                ->whereHas('rosterServiceClients', function ($query) use ($request) {
                    $query->where('is_active', 1)

                        // Apply date range filter if from_date and to_date are provided
                        ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                            $query->whereBetween('date', [
                                Carbon::parse($request->from_date),
                                Carbon::parse($request->to_date),
                            ]);
                        })

                        // Apply month filter if provided
                        ->when($request->month, function ($query) use ($request) {
                            $query->whereMonth('date', $request->month);
                        })

                        // Apply year filter if provided
                        ->when($request->year, function ($query) use ($request) {
                            $query->whereYear('date', $request->year);
                        })

                        // Apply period filter if provided
                        ->when($request->period, function ($query) use ($request) {
                            if ($request->period === '1-15') {
                                $query->whereDay('date', '<=', 15);
                            } elseif ($request->period === '16-30') {
                                $query->whereDay('date', '>=', 16);
                            }
                        });
                })
                ->get();


        }else{
            $flights = RosterService::with(['flight', 'rosterServiceClients' => function ($query) {
                // Only select active clients related to the roster service
                $query->where('is_active', 1);
            }])
                ->where('flight_id', '!=', -1)
                ->whereHas('rosterServiceClients', function ($query) use ($request) {
                    $query->where('is_active', 1)

                        // Apply date range filter if both from_date and to_date are provided
                        ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                            $query->whereBetween('date', [
                                Carbon::parse($request->from_date),
                                Carbon::parse($request->to_date),
                            ]);
                        })

                        // Apply month filter if provided
                        ->when($request->month, function ($query) use ($request) {
                            $query->whereMonth('date', $request->month);
                        })

                        // Apply year filter if provided
                        ->when($request->year, function ($query) use ($request) {
                            $query->whereYear('date', $request->year);
                        })

                        // Apply period filter if provided
                        ->when($request->period, function ($query) use ($request) {
                            if ($request->period === '1-15') {
                                $query->whereDay('date', '<=', 15);
                            } elseif ($request->period === '16-30') {
                                $query->whereDay('date', '>=', 16);
                            }
                        });

                    // Group the results by year, month, and period
                    $query->selectRaw('YEAR(date) as year, MONTH(date) as month,
                      CASE
                        WHEN DAY(date) <= 15 THEN "1-15"
                        ELSE "16-30"
                      END as period')
                        ->groupBy('year', 'month', 'period');
                })
                ->get();

        }

        $uniqueFlightIds = $flights->pluck('flight_id')->unique();

        // Prepare the data for each unique flight
        $data = $uniqueFlightIds->map(function ($flightId) use ($flights, &$index) {
            $flight = Flight::find($flightId);
            if (!$flight) {
                return [
                    'no' => '-',  // Increment the index with each iteration
                    'flight' => '-',
                    'planned_hours' => '-',
                    'actual_hours' => '-',
                ];
            }

            $arrivalAirport = Airport::find($flight->arrival_airport_id);
            $departureAirport = Airport::find($flight->departure_airport_id);

            $flight_info = $flight->flight_info;
            $sector = ($departureAirport ? $departureAirport->iata_code : '-') . ' - ' . ($arrivalAirport ? $arrivalAirport->iata_code : '-');

            // Initialize planned and actual hours
            $plannedHours = 0;
            $actualHours = 0;

            // Sum the hours for this flight
            foreach ($flights->where('flight_id', $flightId) as $fli) {
                $rosterServiceClients = $fli->rosterServiceClients;
                foreach ($rosterServiceClients as $rosterServiceClient) {

                    $timeIn = $rosterServiceClient->time_in;
                    $timeOut = $rosterServiceClient->time_out;
                    if ($timeIn && $timeOut) {
                        $plannedHours += round((strtotime($timeOut) - strtotime($timeIn)) / 3600, 2);
                    }

                    // Accumulate actual hours (difference between actual_time_in and actual_time_out)
                    $actualTimeIn = $rosterServiceClient->actual_time_in;
                    $actualTimeOut = $rosterServiceClient->actual_time_out;
                    if ($actualTimeIn && $actualTimeOut) {
                        $actualHours += round((strtotime($actualTimeOut) - strtotime($actualTimeIn)) / 3600, 2);
                    }
                }
            }

            // If no hours were calculated, show '-'
            $plannedHours = $plannedHours > 0 ? $plannedHours : '-';
            $actualHours = $actualHours > 0 ? $actualHours : '-';

            return [
                'no' => $index++,
                'flight' => $flight_info . ' (' . $sector . ')',
                'planned_hours' => $plannedHours,
                'actual_hours' => $actualHours,
            ];
        });  // Convert the collection to a simple array

        return response()->json(['data' => $data->values()]);



    }


    // Get Flight Report by Date
    public function getFlightByDate(Request $request)
    {
//        dd($request->all());
         $flight_id =  $request->flight_id;

        $index = 1;

        if($flight_id){

            $flightIds = Flight::whereIn('master_id', $flight_id)
            ->pluck('id');

            $flights = RosterService::with(['flight', 'rosterServiceClients' => function ($query) {
                $query->where('is_active', 1);
            }])
                ->whereIn('flight_id', $flightIds) // Use `whereIn` to match multiple flight IDs
                ->whereHas('rosterServiceClients', function ($query) use ($request) {
                    $query->where('is_active', 1)

                        // Apply date range filter if from_date and to_date are provided
                        ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                            $query->whereBetween('date', [
                                Carbon::parse($request->from_date),
                                Carbon::parse($request->to_date),
                            ]);
                        })

                        // Apply month filter if provided
                        ->when($request->month, function ($query) use ($request) {
                            $query->whereMonth('date', $request->month);
                        })

                        // Apply year filter if provided
                        ->when($request->year, function ($query) use ($request) {
                            $query->whereYear('date', $request->year);
                        })

                        // Apply period filter if provided
                        ->when($request->period, function ($query) use ($request) {
                            if ($request->period === '1-15') {
                                $query->whereDay('date', '<=', 15);
                            } elseif ($request->period === '16-30') {
                                $query->whereDay('date', '>=', 16);
                            }
                        });
                })
                ->get();

        }else {

            $flights = RosterService::with(['flight', 'rosterServiceClients' => function ($query) {
                $query->where('is_active', 1);
            }])
                ->where('flight_id', '!=', -1)
                ->whereHas('rosterServiceClients', function ($query) use ($request) {
                    $query->where('is_active', 1)

                        // Apply date range filter if from_date and to_date are provided
                        ->when($request->from_date && $request->to_date, function ($query) use ($request) {
                            $query->whereBetween('date', [
                                Carbon::parse($request->from_date),
                                Carbon::parse($request->to_date),
                            ]);
                        })

                        // Apply month filter if provided
                        ->when($request->month, function ($query) use ($request) {
                            $query->whereMonth('date', $request->month);
                        })

                        // Apply year filter if provided
                        ->when($request->year, function ($query) use ($request) {
                            $query->whereYear('date', $request->year);
                        })

                        // Apply period filter if provided
                        ->when($request->period, function ($query) use ($request) {
                            if ($request->period === '1-15') {
                                $query->whereDay('date', '<=', 15);
                            } elseif ($request->period === '16-30') {
                                $query->whereDay('date', '>=', 16);
                            }
                        });

                    // Grouping the results by year, month, and period
                    $query->selectRaw('YEAR(date) as year, MONTH(date) as month,
                      CASE
                        WHEN DAY(date) <= 15 THEN "1-15"
                        ELSE "16-30"
                      END as period')
                        ->groupBy('year', 'month', 'period');
                })
                ->get();

        }

        $uniqueFlightIds = $flights->pluck('flight_id')->unique();

        // Prepare the data for each unique flight
        $data = $uniqueFlightIds->map(function ($flightId) use ($flights, & $index) {
            $flight = Flight::find($flightId);
            if (!$flight) {
                return [
                    'no' => '-', // Increment the index with each iteration
                    'flight_number' => '-',
                    'svc_type' => '-',
                    'sta' => '-',
                    'std' => '-',
                    'ata' => '-',
                    'atd' => '-',
                    'planned_hours' => '-',
                    'actual_hours' => '-',
                ];
            }

            $arrivalAirport = Airport::find($flight->arrival_airport_id);
            $departureAirport = Airport::find($flight->departure_airport_id);

            $flight_info = $flight->flight_info;
            $sector = ($departureAirport ? $departureAirport->iata_code : '-') . ' - ' . ($arrivalAirport ? $arrivalAirport->iata_code : '-');

            $rosterServiceFlight = RosterService::where('flight_id', $flightId)->first();

            $slaService = AirlineSlaService::where('id', $rosterServiceFlight->service_id)->first();
            if ($slaService->turnaround_service == 1) {
                $service_type = 'Turnaround';
            } elseif ($slaService->departure_service == 1) {
                $service_type = 'Departure';
            } elseif ($slaService->arrival_service == 1) {
                $service_type = 'Arrival';
            }

            // Flight Date
            $sta = $flight->sta ? date('d-m-y H:i', strtotime($flight->sta)) : '-';
            $std = $flight->std ? date('d-m-y H:i', strtotime($flight->std)) : '-';
            $ata = $flight->ata ? date('d-m-y H:i', strtotime($flight->ata)) : '-';
            $atd = $flight->atd ? date('d-m-y H:i', strtotime($flight->atd)) : '-';

            // Initialize planned and actual hours
            $plannedHours = 0;
            $actualHours = 0;

            // Sum the hours for this flight
            foreach ($flights->where('flight_id', $flightId) as $fli) {
                $rosterServiceClients = $fli->rosterServiceClients;
                foreach ($rosterServiceClients as $rosterServiceClient) {

                    $timeIn = $rosterServiceClient->time_in;
                    $timeOut = $rosterServiceClient->time_out;
                    if ($timeIn && $timeOut) {
                        $plannedHours += round((strtotime($timeOut) - strtotime($timeIn)) / 3600, 2);
                    }

                    // Accumulate actual hours (difference between actual_time_in and actual_time_out)
                    $actualTimeIn = $rosterServiceClient->actual_time_in;
                    $actualTimeOut = $rosterServiceClient->actual_time_out;
                    if ($actualTimeIn && $actualTimeOut) {
                        $actualHours += round((strtotime($actualTimeOut) - strtotime($actualTimeIn)) / 3600, 2);
                    }
                }
            }

            // If no hours were calculated, show '-'
            $plannedHours = $plannedHours > 0 ? $plannedHours : '-';
            $actualHours = $actualHours > 0 ? $actualHours : '-';

            return [
                'no' => $index++,
                'flight_number' => $flight_info . ' (' . $sector . ')',
                'svc_type' => $service_type,
                'sta' => $sta,
                'std' => $std,
                'ata' => $ata,
                'atd' => $atd,
                'planned_hours' => $plannedHours,
                'actual_hours' => $actualHours,
            ];
        });  // Convert the collection to a simple array

        return response()->json(['data' => $data->values()]);

    }


    public function staff_turnover_index(Request $request)
    {

        $handling_airlines = Airport::where('handling_airport', 1)->get();


        $staff_turnover = Employee::with(['user.airport', 'designation']);


        if ($request->has('airport') && !empty($request->airport)) {
            $staff_turnover->whereHas('user.airport', function($query) use ($request) {
                $query->where('iata_code', $request->airport);
            });
        }


        if ($request->has('from') && $request->has('to') && !empty($request->from) && !empty($request->to)) {
            $fromDate = Carbon::parse($request->from)->startOfDay();
            $toDate = Carbon::parse($request->to)->endOfDay();
            $staff_turnover->whereBetween('company_doj', [$fromDate, $toDate]);
        }

        $staff_turnover = $staff_turnover->get();

        $grouped_data = $staff_turnover->groupBy(function ($item) {
            return Carbon::parse($item->company_doj)->format('Y-m');
        });

        $sorted_grouped_data = $grouped_data->sortKeysDesc();

        $totals = [];
        foreach ($sorted_grouped_data as $monthYear => $employees) {
            $total_joined = $employees->count();
            $total_left = $employees->whereNotNull('company_dot')->count();
            $totals[$monthYear] = $total_joined - $total_left;
        }

        return view('pages.apps.hr-module.staff-turnover.index', compact('sorted_grouped_data', 'totals', 'handling_airlines'));
    }

}
