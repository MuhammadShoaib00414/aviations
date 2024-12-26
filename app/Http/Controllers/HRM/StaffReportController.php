<?php

namespace App\Http\Controllers\HRM;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;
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
use Illuminate\Support\Facades\DB;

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


        return view(
            'pages.apps.hr-module.Staff-Report.Staff-Reports',
            compact(
                'hrm_employees',
                'license_approvals',
                'airports',
                'airlines',
                'sla_services',
                'services',
                'employeesWithLicensesToday',
                'employeesWithLicenses7Days',
                'employeesWithLicenses14Days',
                'employeesWithLicenses30Days',
                'employeesWithLicenses60Days',
                'employeesWithLicenses90Days',
                'departments'
            )
        );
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
        $flight_numbers = [];
        if (!empty($request->airline_ids)) {
            $flight_numbers = FlightNumber::with('departureAirport', 'arrivalAirport')->whereIn('airline_id', $request->airline_ids)->get();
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

            $rosterServiceClients = RosterServiceClient::whereIn('sla_id', $slaServiceId)
                ->where('is_active', 1)->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($airline_id) {
            // if request has airline & date only
            $rosterServiceClients = RosterServiceClient::whereIn('airline_id', $airline_id)
                ->where('is_active', 1)
                ->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($airport_id) {
            // Fetch data through airport_id
            $rosterServiceClients = RosterServiceClient::where('airport_id', $airport_id)
                ->where('is_active', 1)
                ->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($department_id) {
            //When Department is provided
            $rosterServiceClients = RosterServiceClient::with(['employee'])
                ->where('department_id', $department_id)
                ->where('is_active', 1)->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($flight_id) {
            // When flight_id is in Request
            $flightIds = Flight::whereIn('master_id', $flight_id)
                ->pluck('id');


            $rosterServiceClients = RosterServiceClient::whereIn('flight_id', $flightIds)
                ->where('is_active', 1)->where('roster_type_id', 1)

                // Apply date range filter if from_date and to_date are provided
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } else {
            $rosterServiceClients = RosterServiceClient::where('is_active', 1)
                ->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        }

        $data = $rosterServiceClients->map(function ($rosterServiceClient) {
            // Fetch flight and airline
            $flight = Flight::find($rosterServiceClient->flight_id);
            $flight_number = $flight->flight_info ?? '-';

            $airline = Airline::find($rosterServiceClient->airline_id);
            $airline_logo_url = $airline ? asset('storage/airline_img/' . $airline->picture) : null;

            // Sector details
            $arrival_airport = Airport::where('id', $flight->arrival_airport_id)->first();
            $departure_airport = Airport::where('id', $flight->departure_airport_id)->first();
            $sector = $departure_airport->iata_code . ' - ' . $arrival_airport->iata_code;

            // Fetech Service Type
            $slaService = AirlineSlaService::where('id', $rosterServiceClient->sla_id)->first();
            if ($slaService) {
                if ($slaService->turnaround_service == 1) {
                    $service_type = 'Turnaround';
                } elseif ($slaService->departure_service == 1) {
                    $service_type = 'Departure';
                } elseif ($slaService->arrival_service == 1) {
                    $service_type = 'Arrival';
                }
            } else {
                $service_type = '-';
            }

            // STD and ATD
            $std = $flight && $flight->std ? date('d-m-y H:i', strtotime($flight->std)) : '-';
            $atd = $flight && $flight->atd ? date('d-m-y H:i', strtotime($flight->atd)) : '-';

            // Fetch Employee Data
            $employee = Employee::find($rosterServiceClient->employee_id);
            $staff_number = $employee->employee_id ?? '-';
            $first_name = $employee->first_name ?? '-';
            $last_name = $employee->last_name ?? '-';

            // Fetch Department
            $position = Department::find($employee->department_id);
            $position_name = $position->name ?? '-';

            // Fetch Base
            $airport = Airport::find($rosterServiceClient->airport_id);
            if ($airport) {
                $base = $airport->iata_code ?? '-';
            } else {
                $base = '-';
            }

            $service = $slaService->abbr ?? '-';

            // Total Hours Calculation
            $start = Carbon::parse($rosterServiceClient->time_in);
            $end = Carbon::parse($rosterServiceClient->time_out);
            $actual_start = Carbon::parse($rosterServiceClient->actual_time_in);
            $actual_end = Carbon::parse($rosterServiceClient->actual_time_out);

            $totalHours = $start->diff($end)->format('%h:%i');
            $totalActualHours = $actual_start->diff($actual_end)->format('%h:%i');

            return [
                'airline_id' => $airline->id,
                'airline_logo' => $airline_logo_url,
                'flight_number' => $flight_number,
                'sector' => $sector,
                'service_type' => $service_type,
                'std_type' => 'STD',
                'std_date_time' => $std,
                'atd_type' => 'ATD',
                'atd_date_time' => $atd,
                'staff_number' => $staff_number,
                'first_name' => '<a href="' . route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) . '">' . $first_name . '</a>',
                'last_name' => '<a href="' . route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) . '">' . $last_name . '</a>',
                'position' => $position_name,
                'base' => $base,
                'service' => $service,
                'start_date_time' => $rosterServiceClient->time_in ?? '-',
                'actual_start_date_time' => $rosterServiceClient->actual_time_in ?? '-',
                'release_date_time' => $rosterServiceClient->time_out ?? '-',
                'actual_release_date_time' => $rosterServiceClient->actual_time_out ?? '-',
                'total_hours' => $totalHours,
                'total_actual_hours' => $totalActualHours,
            ];
        });

        return response()->json(['data' => $data]);
    }


    // Export Roster Report

    public function getExportRosterReport(Request $request)
    {
        $airline_id = $request->airline_id;
        $airport_id = $request->airport_id;
        $flight_id = $request->flight_id;

        $allServices = Service::all();

        if ($airline_id && $flight_id) {
            $flightIds = Flight::whereIn('master_id', $flight_id)
                ->pluck('id');

            $rosterServiceClients = RosterServiceClient::whereIn('flight_id', $flightIds)
                ->where('is_active', 1)
                ->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($airline_id) {
            $rosterServiceClients = RosterServiceClient::whereIn('airline_id', $airline_id)
                ->where('is_active', 1)
                ->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($airport_id) {
            $rosterServiceClients = RosterServiceClient::where('airport_id', $airport_id)
                ->where('is_active', 1)
                ->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } else {
            $rosterServiceClients = RosterServiceClient::where('is_active', 1)
                ->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        }

        // Get unique flight IDs
        $uniqueFlightIds = $rosterServiceClients->pluck('flight_id')->unique();

        // Map data for each unique flight
        $data = $uniqueFlightIds->map(function ($flightId) use ($allServices, $rosterServiceClients) {
            $flight = Flight::find($flightId);

            if (!$flight) {
                return null; // Skip if flight data is missing
            }

            // Prepare flight details
            $flightInfo = $flight->flight_info;
            $arrivalAirport = Airport::find($flight->arrival_airport_id);
            $departureAirport = Airport::find($flight->departure_airport_id);
            $sector = ($departureAirport ? $departureAirport->iata_code : '-') . ' - ' . ($arrivalAirport ? $arrivalAirport->iata_code : '-');
            $std = date('d M y H:i', strtotime($flight->std));
            $sta = date('d M y H:i', strtotime($flight->sta));

            // Prepare the data array for the flight
            $result = [
                'flight_number' => $flightInfo . ' (' . $sector . ')',
                'std' => $std,
                'sta' => $sta,
            ];

            // Initialize service columns with empty strings
            foreach ($allServices as $service) {
                $result[$service->abbr . '_staff'] = '';
                $result[$service->abbr . '_time_in'] = '';
                $result[$service->abbr . '_time_out'] = '';
            }

            // Filter RosterServiceClients for the current flight
            $rosterClientsForFlight = $rosterServiceClients->where('flight_id', $flightId);

            foreach ($rosterClientsForFlight as $rostServiceClient) {
                $slaService = AirlineSlaService::find($rostServiceClient->sla_id);
                $requiredStaff = 0;
                if (!$slaService) {
                    continue;
                }

                // Determine required staff count
                if ($slaService->departure_service == 1) {
                    $requiredStaff = $slaService->dep_staff_req ?? 0;
                } elseif ($slaService->arrival_service == 1) {
                    $requiredStaff = $slaService->arr_staff_req ?? 0;
                }

                $employees = RosterServiceClient::where('sla_id', $rostServiceClient->sla_id)
                    ->where('flight_id', $rostServiceClient->flight_id)
                    ->where('is_active', 1)
                    ->get();

                $employeeList = [];
                $timeInList = [];
                $timeOutList = [];

                foreach ($employees as $index => $employeeRecord) {
                    $employee = Employee::find($employeeRecord->employee_id);
                    if ($employee) {
                        $employeeList[] = ($index + 1) . '. ' . $employee->first_name . ' ' . $employee->last_name;
                        $timeInList[] = $employeeRecord->time_in ? date('H:i', strtotime($employeeRecord->time_in)) : '-';
                        $timeOutList[] = $employeeRecord->time_out ? date('H:i', strtotime($employeeRecord->time_out)) : '-';
                    }
                }



                // Adjust the list to match the required staff count
                $assignedCount = count($employeeList);

                if ($assignedCount < $requiredStaff) {
                    for ($i = $assignedCount + 1; $i <= $requiredStaff; $i++) {
                        $employeeList[] = $i . '. <span class="text-danger">Un-Assigned</span>';
                        $timeInList[] = '<span class="text-danger">-</span>';
                        $timeOutList[] = '<span class="text-danger">-</span>';
                    }
                } elseif ($assignedCount > $requiredStaff) {
                    foreach (array_slice($employeeList, $requiredStaff) as $i => $extra) {
                        $employeeList[$requiredStaff + $i] = '<span class="label bg-color-red fs-9 ms-0 mt-1" style="margin-left: -0.12rem !important;">' . $extra . '</span>';
                        $timeInList[$requiredStaff + $i] = '<span class="label bg-color-red fs-9 ms-0 mt-1" style="margin-left: -0.12rem !important;">' . $timeInList[$requiredStaff + $i] . '</span>';
                        $timeOutList[$requiredStaff + $i] = '<span class="label bg-color-red fs-9 ms-0 mt-1" style="margin-left: -0.12rem !important;">' . $timeOutList[$requiredStaff + $i] . '</span>';
                    }
                }


                // Fetch SLA and service details
                $sla = Sla::find($slaService->airline_sla_id);
                $service = $sla ? Service::find($sla->service_id) : null;

                if ($service) {
                    $result[$service->abbr . '_staff'] = implode('<br>', $employeeList);
                    $result[$service->abbr . '_time_in'] = implode('<br>', $timeInList);
                    $result[$service->abbr . '_time_out'] = implode('<br>', $timeOutList);
                }
            }

            return $result;
        })->filter()->values();

        return response()->json($data);
    }


    //     Staff Allocation Report


    public function getStaffAllocationReport(Request $request)
    {
        $airline_id = $request->airline_id;
        $airport_id = $request->airport_id;
        $flight_id = $request->flight_id;

        // Fetch all services to use for headers
        $allServices = Service::all();

        if ($airline_id && $flight_id) {
            $flightIds = Flight::whereIn('master_id', $flight_id)
                ->pluck('id');

            $rosterServiceClients = RosterServiceClient::whereIn('flight_id', $flightIds)
                ->where('is_active', 1)
                ->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($airline_id) {
            // Fetch active RosterServiceClients for the given airline and filter by request parameters
            $rosterServiceClients = RosterServiceClient::whereIn('airline_id', $airline_id)
                ->where('is_active', 1)
                ->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($airport_id) {
            $rosterServiceClients = RosterServiceClient::where('airport_id', $airport_id)
                ->where('is_active', 1)
                ->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } else {
            $rosterServiceClients = RosterServiceClient::where('is_active', 1)
                ->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        }

        // Get unique flight IDs
        $uniqueFlightIds = $rosterServiceClients->pluck('flight_id')->unique();

        // Map data for each unique flight
        $data = $uniqueFlightIds->map(function ($flightId) use ($allServices, $rosterServiceClients) {
            $flight = Flight::find($flightId);

            if (!$flight) {
                return null; // Skip if flight data is missing
            }

            // Prepare flight details
            $flightInfo = $flight->flight_info;
            $arrivalAirport = Airport::find($flight->arrival_airport_id);
            $departureAirport = Airport::find($flight->departure_airport_id);
            $sector = ($departureAirport ? $departureAirport->iata_code : '-') . ' - ' . ($arrivalAirport ? $arrivalAirport->iata_code : '-');
            $std = date('d M y H:i', strtotime($flight->std));
            $sta = date('d M y H:i', strtotime($flight->sta));

            // Prepare the data array for the flight
            $result = [
                'flight_number' => $flightInfo . ' (' . $sector . ')',
                'std' => $std,
                'sta' => $sta,
            ];

            // Initialize service columns with empty strings
            foreach ($allServices as $service) {
                $result[$service->abbr] = '';
            }

            // Filter RosterServiceClients for the current flight
            $rosterClientsForFlight = $rosterServiceClients->where('flight_id', $flightId);

            foreach ($rosterClientsForFlight as $rostServiceClient) {
                $slaService = AirlineSlaService::find($rostServiceClient->sla_id);
                $requiredStaff = 0;
                if (!$slaService) {
                    continue;
                }

                // Determine required staff count
                if ($slaService->departure_service == 1) {
                    $requiredStaff = $slaService->dep_staff_req ?? 0;
                } elseif ($slaService->arrival_service == 1) {
                    $requiredStaff = $slaService->arr_staff_req ?? 0;
                }


                // Fetch employees directly
                $employeeList = $rosterServiceClients
                    ->where('sla_id', $rostServiceClient->sla_id)
                    ->where('flight_id', $rostServiceClient->flight_id)
                    ->pluck('employee_id')
                    ->map(function ($employeeId, $index) {
                        $employee = Employee::find($employeeId);
                        return $employee ? ($index + 1) . '. ' . $employee->first_name . ' ' . $employee->last_name : null;
                    })
                    ->toArray();

                // Adjust the list to match the required staff count
                $assignedCount = count($employeeList);

                if ($assignedCount < $requiredStaff) {
                    for ($i = $assignedCount + 1; $i <= $requiredStaff; $i++) {
                        $employeeList[] = $i . '. <span class="text-danger">Un-Assigned</span>';
                    }
                } elseif ($assignedCount > $requiredStaff) {
                    foreach (array_slice($employeeList, $requiredStaff) as $i => $extra) {
                        $employeeList[$requiredStaff + $i] = '<span class="label bg-color-red fs-9 ms-0 mt-1" style="margin-left: -0.12rem !important;">' . $extra . '</span>';
                    }
                }

                // Fetch SLA and service details
                $sla = Sla::find($slaService->airline_sla_id);
                $service = $sla ? Service::find($sla->service_id) : null;

                if ($service) {
                    $result[$service->abbr] = implode('<br>', $employeeList);
                }
            }

            return $result;
        })->filter()->values();

        return response()->json($data);
    }


    // by Staff Report

    public function getbyStaffReport(Request $request)
    {
        $airline_id = $request->airline_id;
        $airport_id = $request->airport_id;
        $department_id = $request->department_id;
        $service_id = $request->sla_service_id;

        if ($airline_id && $airport_id && $service_id) {

            $slaServiceId = [];
            $airlineSla = Sla::where('airport_id', $airport_id)
                ->whereIn('airline_id', $airline_id)
                ->whereIn('service_id', $service_id)
                ->get();
            foreach ($airlineSla as $sla) {
                $slaService = AirlineSlaService::where('airline_sla_id', $sla->id)->first();
                if ($slaService) {
                    $slaServiceId[] = $slaService->id;
                }
            }


            $rosterServiceClients = RosterServiceClient::whereIn('sla_id', $slaServiceId)
                ->where('is_active', 1)->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($airline_id) {

            // When Airline is provided
            $rosterServiceClients = RosterServiceClient::with(['employee'])
                ->whereIn('airline_id', $airline_id)
                ->where('is_active', 1)->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($airport_id) {

            // When Airport is provided
            $rosterServiceClients = RosterServiceClient::with(['employee'])
                ->where('airport_id', $airport_id)
                ->where('is_active', 1)->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($department_id) {

            //When Department is provided
            $rosterServiceClients = RosterServiceClient::with(['employee'])
                ->where('department_id', $department_id)
                ->where('is_active', 1)->where('roster_type_id', 1)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } else {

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

            //Get Employee First and Last name
            $first_name = $employee->first_name ?? '-';
            $last_name = $employee->last_name ?? '-';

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
                'first_name' => '<a href="' . route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) . '">' . $first_name . '</a>',
                'last_name' => '<a href="' . route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) . '">' . $last_name . '</a>',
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
        $airport_id = $request->airport_id;
        $service_id = $request->sla_service_id;
        $department_id = $request->department_id;
        $officeRosterType = '2';

        if ($airport_id) {
            $rosterServiceClients = RosterServiceClient::where('airport_id', $airport_id)
                ->where('is_active', 1)->where('roster_type_id', 2)
                // Apply date range filter if from_date and to_date are provided
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($service_id) {
            $serviceId = Service::whereIn('id', $service_id)->select('id')->get();

            $rosterServiceClients = RosterServiceClient::whereIn('sla_id', $serviceId)
                ->where('is_active', 1)->where('roster_type_id', 2)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($department_id) {

            $rosterServiceClients = RosterServiceClient::where('department_id', $department_id)->where('is_active', 1)->where('roster_type_id', 2)
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } else {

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
            //Get Employee First and Last name
            $first_name = $employee->first_name ?? '-';
            $last_name = $employee->last_name ?? '-';

            //Get Department
            $department = Department::where('id', $employee->department_id)->first();
            $departmentName = $department->name ?? '-';

            //Get Company
            $company = Company::where('id', $employee->company_id)->first();
            $companyName = $company->name ?? '-';

            //Get Airport Base

            $airport = Airport::where('id', $rosterServiceClient->airport_id)->first();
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
                'first_name' => '<a href="' . route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) . '">' . $first_name . '</a>',
                'last_name' => '<a href="' . route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) . '">' . $last_name . '</a>',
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

        $flight_id = $request->flight_id;
        $airline_id = $request->airline_id;

        if ($airline_id) {
            // When Airline ID is provided
            $airlines = RosterServiceClient::whereIn('airline_id', $airline_id)
                ->where('is_active', 1)
                ->where('roster_type_id', 1)
                // Apply date range filter if from_date and to_date are provided
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } else {

            $airlines = RosterServiceClient::where('is_active', 1)
                ->whereNotNull('airline_id')
                ->where('roster_type_id', 1)
                // Apply date range filter if from_date and to_date are provided
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        }


        $uniqueAirlineIds = $airlines->pluck('airline_id')->unique();


        $data = $uniqueAirlineIds->map(function ($airlineId, $index) use ($airlines, $request) {
            $airline = Airline::find($airlineId);


            if (!$airline) {
                return [
                    'no' => '-',
                    'logo' => '-',
                    'airline' => '-',
                    'planned_hours' => '-',
                    'actual_hours' => '-',
                ];
            }

            $logo = asset('storage/airline_img/' . $airline->picture);
            $airline_name = $airline->name;

            $plannedHours = 0;
            $actualHours = 0;

            // Calculate planned and actual hours
            $filteredAirlines = $airlines->where('airline_id', $airlineId);

            foreach ($filteredAirlines as $rosterServiceClient) {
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

            $plannedHours = $plannedHours > 0 ? $plannedHours : '-';
            $actualHours = $actualHours > 0 ? $actualHours : '-';

            return [
                'no' => $index + 1,
                'logo' => $logo,
                'airline' => '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . $airline_name . '</a>',
                'planned_hours' => $plannedHours,
                'actual_hours' => $actualHours,
                'airline_id' => $airline->id,
            ];
        });

        return response()->json([
            'data' => $data->values()
        ]);
    }


    // Get Flight Report
    public function getFlightReport(Request $request)
    {
        $index = 1;

        $flight_id = $request->flight_id;
        $airline_id = $request->airline_id;

        if ($flight_id) {
            $flightIds = Flight::whereIn('master_id', $flight_id)
                ->pluck('id');


            $flights = RosterServiceClient::whereIn('flight_id', $flightIds)
                ->where('is_active', 1)

                // Apply date range filter if from_date and to_date are provided
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($airline_id) {
            // When Airline ID is in Request Only
            $flights = RosterServiceClient::whereIn('airline_id', $airline_id)
                ->where('is_active', 1)
                ->where('roster_type_id', 1)

                // Apply date range filter if from_date and to_date are provided
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })

                // Apply period filter (1-15 or 16-30) in conjunction with month and year
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } else {

            $flights = RosterServiceClient::where('is_active', 1)
                ->whereNotNull('flight_id')
                // Apply date range filter if from_date and to_date are provided
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })

                // Apply period filter (1-15 or 16-30) in conjunction with month and year
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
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

            $filteredFlights = $flights->where('flight_id', $flightId);

            foreach ($filteredFlights as $fli) {
                // Calculate planned hours
                $timeIn = $fli->time_in;
                $timeOut = $fli->time_out;
                if ($timeIn && $timeOut) {
                    $plannedHours += round((strtotime($timeOut) - strtotime($timeIn)) / 3600, 2);
                }

                // Calculate actual hours
                $actualTimeIn = $fli->actual_time_in;
                $actualTimeOut = $fli->actual_time_out;
                if ($actualTimeIn && $actualTimeOut) {
                    $actualHours += round((strtotime($actualTimeOut) - strtotime($actualTimeIn)) / 3600, 2);
                }
            }

            // Handle cases where hours are not available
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
        $flight_id = $request->flight_id;
        $airline_id = $request->airline_id;

        $index = 1;

        if ($flight_id) {

            $flightIds = Flight::whereIn('master_id', $flight_id)
                ->pluck('id');
            $flights = RosterServiceClient::whereIn('flight_id', $flightIds)
                ->where('is_active', 1)

                // Apply date range filter if from_date and to_date are provided
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } elseif ($airline_id) {
            // When Airline ID is in Request Only
            $flights = RosterServiceClient::whereIn('airline_id', $airline_id)
                ->where('is_active', 1)
                ->where('roster_type_id', 1)

                // Apply date range filter if from_date and to_date are provided
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })

                // Apply period filter (1-15 or 16-30) in conjunction with month and year
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        } else {

            $flights = RosterServiceClient::where('is_active', 1)
                ->whereNotNull('flight_id')
                // Apply date range filter if from_date and to_date are provided
                ->when($request->filled('from_date') && $request->filled('to_date'), function ($query) use ($request) {
                    $fromDate = Carbon::parse($request->from_date)->startOfDay();
                    $toDate = Carbon::parse($request->to_date)->endOfDay();
                    $query->whereBetween('date', [$fromDate, $toDate]);
                })

                // Apply month and year filters if both are provided
                ->when($request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    $query->whereMonth('date', $request->month)
                        ->whereYear('date', $request->year);
                })

                // Apply period filter (1-15 or 16-30) in conjunction with month and year
                ->when($request->filled('period') && $request->filled('month') && $request->filled('year'), function ($query) use ($request) {
                    if ($request->period === '1-15') {
                        $query->whereDay('date', '<=', 15);
                    } elseif ($request->period === '16-30') {
                        $query->whereDay('date', '>=', 16);
                    }
                })
                ->get();
        }

        $uniqueFlightIds = $flights->pluck('flight_id')->unique();


        // Prepare the data for each unique flight
        $data = $uniqueFlightIds->map(function ($flightId) use ($flights, &$index) {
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

            // Fetech Service Type
            $rosterServiceClient = RosterServiceClient::where('flight_id', $flightId)->first();
            $slaService = AirlineSlaService::where('id', $rosterServiceClient->sla_id)->first();
            if ($slaService) {
                if ($slaService->turnaround_service == 1) {
                    $service_type = 'Turnaround';
                } elseif ($slaService->departure_service == 1) {
                    $service_type = 'Departure';
                } elseif ($slaService->arrival_service == 1) {
                    $service_type = 'Arrival';
                }
            } else {
                $service_type = '-';
            }

            $filteredFlights = $flights->where('flight_id', $flightId);
            // Flight Date
            $sta = $flight->sta ? date('d-m-y H:i', strtotime($flight->sta)) : '-';
            $std = $flight->std ? date('d-m-y H:i', strtotime($flight->std)) : '-';
            $ata = $flight->ata ? date('d-m-y H:i', strtotime($flight->ata)) : '-';
            $atd = $flight->atd ? date('d-m-y H:i', strtotime($flight->atd)) : '-';

            // Initialize planned and actual hours
            $plannedHours = 0;
            $actualHours = 0;

            // Sum the hours for this flight
            foreach ($filteredFlights as $fli) {
                // Calculate planned hours
                $timeIn = $fli->time_in;
                $timeOut = $fli->time_out;
                if ($timeIn && $timeOut) {
                    $plannedHours += round((strtotime($timeOut) - strtotime($timeIn)) / 3600, 2);
                }

                // Calculate actual hours
                $actualTimeIn = $fli->actual_time_in;
                $actualTimeOut = $fli->actual_time_out;
                if ($actualTimeIn && $actualTimeOut) {
                    $actualHours += round((strtotime($actualTimeOut) - strtotime($actualTimeIn)) / 3600, 2);
                }
            }

            // Handle cases where hours are not available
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


    // public function staff_turnover_index(Request $request)
    // {

    //     $handling_airlines = Airport::where('handling_airport', 1)->get();


    //     $staff_turnover = Employee::with(['user.airport', 'designation']);


    //     if ($request->has('airport') && !empty($request->airport)) {
    //         $staff_turnover->whereHas('user.airport', function ($query) use ($request) {
    //             $query->where('iata_code', $request->airport);
    //         });
    //     }


    //     if ($request->has('from') && $request->has('to') && !empty($request->from) && !empty($request->to)) {
    //         $fromDate = Carbon::parse($request->from)->startOfDay();
    //         $toDate = Carbon::parse($request->to)->endOfDay();
    //         $staff_turnover->whereBetween('company_doj', [$fromDate, $toDate]);
    //     }

    //     $staff_turnover = $staff_turnover->get();

    //     $grouped_data = $staff_turnover->groupBy(function ($item) {
    //         return Carbon::parse($item->company_doj)->format('Y-m');
    //     });

    //     $sorted_grouped_data = $grouped_data->sortKeysDesc();

    //     $totals = [];
    //     foreach ($sorted_grouped_data as $monthYear => $employees) {
    //         $total_joined = $employees->count();
    //         $total_left = $employees->whereNotNull('company_dot')->count();
    //         $totals[$monthYear] = $total_joined - $total_left;
    //     }

    //     $airlines = Airline::orderBy('name', 'ASC')->get();
    //     $currentYear = date('Y');
    //     $airports = Airport::where('handling_airport', 1)->get();

    //     $years = range(2018, $currentYear);


    //     return view('pages.apps.hr-module.staff-turnover.index', compact('sorted_grouped_data', 'totals', 'handling_airlines' , 'airlines' , 'years' , 'airports'));
    // }
    // Updated Controller Method
    // Updated Controller Method
    // Updated Controller Method
    public function staff_turnover_index(Request $request)
    {

        $handling_airlines = Airport::where('handling_airport', 1)->get();
        $staff_turnover = Employee::with(['user.airport', 'designation']);
        // Set default values
        $currentYear = date('Y');
        $currentMonth = date('n');
        $defaultMonths = [$currentMonth]; 
        $defaultYears = [$currentYear]; 
        $defaultPeriod = 'monthly'; 
        // Default filter for current month and year if no filters selected
        // if (!$request->has('airport') && !$request->has('filterType')) {
        //     $currentMonth = date('m');
        //     $currentYear = date('Y');

        //     $staff_turnover->whereYear('company_doj', $currentYear)
        //         ->whereMonth('company_doj', $currentMonth);
        // }
        // Filter by airport if selected
        if ($request->has('airport') && !empty($request->airport)) {
            $staff_turnover->whereHas('user.airport', function ($query) use ($request) {
                $query->whereIn('id', $request->airport);
            });
        }

        // Handle date range or month/year filtering based on filterType
        if ($request->filterType === 'date' && $request->filled(['date_from', 'date_to'])) {
            $fromDate = Carbon::parse($request->date_from)->startOfDay();
            $toDate = Carbon::parse($request->date_to)->endOfDay();
            $staff_turnover->whereBetween('company_doj', [$fromDate, $toDate]);
        } elseif ($request->filterType === 'monthYear') {
            // dd($request->has('total_only'));
            if ($request->filled('year')) {
                $staff_turnover->where(function ($query) use ($request) {
                    $query->whereIn(DB::raw('YEAR(company_doj)'), (array)$request->year);
                });
            }
            // Add this condition before other period checks
            if ($request->filled(['month', 'year'])) {
                $staff_turnover->where(function ($query) use ($request) {
                    foreach ((array)$request->year as $year) {
                        foreach ((array)$request->month as $month) {
                            $query->orWhere(function ($subQuery) use ($year, $month) {
                                $subQuery->whereYear('company_doj', $year)
                                    ->whereMonth('company_doj', $month);
                            });
                        }
                    }
                });
            }

            if ($request->period === 'quarterly' && $request->filled('year')) {
                $staff_turnover->where(function ($query) use ($request) {
                    foreach ((array)$request->year as $year) {
                        $query->orWhere(function ($subQuery) use ($year) {
                            $subQuery->whereYear('company_doj', $year)
                                ->where(function ($quarterQuery) {
                                    $quarter = request('quarter');

                                    if ($quarter === 'Q1') {
                                        $quarterQuery->whereBetween(DB::raw('MONTH(company_doj)'), [1, 3]);
                                    } elseif ($quarter === 'Q2') {
                                        $quarterQuery->whereBetween(DB::raw('MONTH(company_doj)'), [4, 6]);
                                    } elseif ($quarter === 'Q3') {
                                        $quarterQuery->whereBetween(DB::raw('MONTH(company_doj)'), [7, 9]);
                                    } elseif ($quarter === 'Q4') {
                                        $quarterQuery->whereBetween(DB::raw('MONTH(company_doj)'), [10, 12]);
                                    }
                                });
                        });
                    }
                });
            }

            if ($request->period === 'monthly' && $request->filled(['month', 'year'])) {
                $staff_turnover->where(function ($query) use ($request) {
                    foreach ((array)$request->year as $year) {
                        foreach ((array)$request->month as $month) {
                            $query->orWhere(function ($subQuery) use ($year, $month) {
                                $subQuery->whereYear('company_doj', $year)
                                    ->whereMonth('company_doj', $month);
                            });
                        }
                    }
                });
            }
        }

        if ($request->has('total_only') && $request->total_only) {
            $staff_turnover = $staff_turnover->get();

            // Group data based on selected period
            if ($request->period === 'quarterly') {
                $grouped_data = $staff_turnover->groupBy(function ($item) {
                    $month = (int) date('n', strtotime($item->company_doj));
                    $quarter = (int) ceil($month / 3);
                    $year = (int) date('Y', strtotime($item->company_doj));
                    return "$year-Q$quarter";
                });
            } elseif ($request->period === 'yearly') {
                $grouped_data = $staff_turnover->groupBy(function ($item) {
                    return date('Y', strtotime($item->company_doj));
                });
            } else {
                $grouped_data = $staff_turnover->groupBy(function ($item) {
                    return date('Y-m', strtotime($item->company_doj));
                });
            }

            $sorted_grouped_data = $grouped_data->sortKeysDesc();

            $table_data = $sorted_grouped_data->map(function ($employees, $dateKey) {
                return [
                    'joined' => $employees->count(),
                    'left' => $employees->whereNotNull('date_of_termination')->count(),
                    'total' => $employees->count() - $employees->whereNotNull('date_of_termination')->count()
                ];
            });

            if ($request->ajax()) {
                return view('pages.apps.hr-module.staff-turnover._table', compact('table_data'))->render();
            }
        }


        $staff_turnover = $staff_turnover->get();

        // Group data based on selected period
        if ($request->period === 'quarterly') {
            $grouped_data = $staff_turnover->groupBy(function ($item) {
                $month = (int) date('n', strtotime($item->company_doj)); // Extract month
                $quarter = (int) ceil($month / 3);
                $year = (int) date('Y', strtotime($item->company_doj)); // Extract year
                return "$year-Q$quarter"; // Treat key as string
            });
        } elseif ($request->period === 'yearly') {
            $grouped_data = $staff_turnover->groupBy(function ($item) {
                return (string) date('Y', strtotime($item->company_doj)); // Extract year as string
            });
        } elseif ($request->period === 'monthly') {
            $grouped_data = $staff_turnover->groupBy(function ($item) {
                return date('Y-m', strtotime($item->company_doj)); // Extract year-month
            });
        } else {
            $grouped_data = $staff_turnover->groupBy(function ($item) {
                return date('Y-m', strtotime($item->company_doj)); // Extract year-month
            });
        }

        // Avoid any parsing for grouped keys
        $sorted_grouped_data = $grouped_data->mapWithKeys(function ($group, $key) {
            return [$key => $group]; // Use key as-is, explicitly treated as string
        })->sortKeysDesc();

        // Calculate totals
        $totals = [];
        foreach ($sorted_grouped_data as $dateKey => $employees) {
            $total_joined = $employees->count();
            $total_left = $employees->whereNotNull('date_of_termination')->count();
            $totals[$dateKey] = $total_joined - $total_left;
        }

        // Additional data for filters
        $airlines = Airline::orderBy('name', 'ASC')->get();
        $currentYear = date('Y');
        $airports = Airport::where('handling_airport', 1)->get();
        $years = range(2018, $currentYear + 2);

        if ($request->ajax()) {
            return view('pages.apps.hr-module.staff-turnover._table', compact(
                'sorted_grouped_data',
                'totals'
            ))->render();
        }

        return view('pages.apps.hr-module.staff-turnover.index', compact(
            'sorted_grouped_data',
            'totals',
            'handling_airlines',
            'airlines',
            'years',
            'airports',
            'defaultMonths',
            'defaultYears',  
            'defaultPeriod' 
        ));
    }
}
