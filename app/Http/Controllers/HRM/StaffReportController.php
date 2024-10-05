<?php

namespace App\Http\Controllers\HRM;

use App\Http\Controllers\Controller;
use App\Models\Admin\AirlineSlaService;
use App\Models\Admin\Flight;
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
use Illuminate\Http\Request;
use Carbon\Carbon;


class StaffReportController extends Controller
{
    public function index()
    {
        $hrm_employees = Employee::with(['position', 'department', 'user.airport'])->get();

        $license_approvals = LicenseApproval::all();

        // Show Airports
        $airports = Airport::where('handling_airport', 1)->get();

        // Show Airlines
        $airlines = Airline::all();

        // Show Sla Service
        $sla_services = AirlineSlaService::all();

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
                'employeesWithLicenses60Days', 'employeesWithLicenses90Days'));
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

    // Roster Hours Report
    public function getRosterHoursReport(Request $request)
    {

        // Fetch data from RosterServiceClient, Roster, and related tables
        $rosters = RosterServiceClient::with(['roster.airport', 'rosterService', 'employee'])
            ->whereHas('roster', function ($query) use ($request) {
                if ($request->airline_id) {
                    // Check if the airline_id JSON field contains the requested airline_id
                    $query->whereJsonContains('airline_id', $request->airline_id);
                }
                if ($request->airport_id) {
                    $query->where('airport_id', $request->airport_id);
                }
            })


//            ->whereHas('rosterService', function ($query) use ($request) {
//                if ($request->sla_service_id) {
//                    $query->where('service_id', $request->sla_service_id);
//                }
//            })
            ->get();



        // Prepare the data to send as a response
        $data = $rosters->map(function ($roster) {

            $airline_id = json_decode($roster->roster->airline_id);

            // Airline Logo
            $airline = Airline::where('id', $airline_id)->first();
            $airline_logo_url = asset('storage/airline_img/' . $airline->picture);

            // Flight Number
            $flight = Flight::where('id', $roster->rosterService->flight_id)->first();
            $flight_number = $flight->flight_info;

            // Show Sector
            $arrival_airport = Airport::where('id', $flight->arrival_airport_id)->first();
            $departure_airport = Airport::where('id', $flight->departure_airport_id)->first();

            // Sector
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

            // std or atd show
            $std = $flight->std ? date('d-m-y H:i', strtotime($flight->std)) : '-';
            $atd = $flight->atd ? date('d-m-y H:i', strtotime($flight->atd)) : '-';

            // staff number
            $employee = Employee::where('id', $roster->employee_id)->first();
            $staff_number = $employee->employee_id;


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
                'position' => $roster->employee->position->name ?? '-',
                'base' => $roster->roster->airport->iata_code ?? '-',
                'service' => $slaService->abbr ?? '-',
                'start_date_time' => $roster->time_in ?? '-',
                'actual_start_date_time' => $roster->actual_time_in ?? '-',
                'release_date_time' => $roster->time_out ?? '-',
                'actual_release_date_time' => $roster->actual_time_out ?? '-',
            ];
        });

        return response()->json(['data' => $data]);
    }

    // Export Roster Report

    public function getExportRosterReport()
    {
        $allServices = Service::all();

//        $rosterServices = RosterService::with(['slaService', 'rosterServiceEmployees.employee', 'flight'])
//            ->where('flight_id', '!=', -1)
//            ->where('service_id', '!=', -1)
//            ->get();

        $rosterServices = RosterService::with(['flight',  'rosterServiceClients.employee'])
           ->whereHas('rosterServiceClients', function ($query) {
               $query->where('is_active', 1);
           })
           ->where('flight_id', '!=', -1) // Exclude entries with flight_id = -1
           ->where('service_id', '!=', -1) // Exclude entries with service_id = -1

           ->get();

        $data = $rosterServices->map(function ($rosterService) use ($allServices) {
            // Get Flight Details
            $flight = $rosterService->flight;
            $arrivalAirport = Airport::find($flight->arrival_airport_id);
            $departureAirport = Airport::find($flight->departure_airport_id);

            $sector = $departureAirport->iata_code . ' - ' . $arrivalAirport->iata_code;
            $std = date('d M y H:i', strtotime($flight->std));
            $sta = date('d M y H:i', strtotime($flight->sta));

            // Create the base data for each flight
            $result = [
                'flight_number' => $flight->flight_info . ' (' . $sector . ')',
                'std' => $std,
                'sta' => $sta,
            ];

            // Add service data dynamically
            foreach ($allServices as $service) {
                $serviceData = [
                    'staff' => '',
                    'time_in' => '',
                    'time_out' => ''
                ];

                $roster = Roster::where('id', $rosterService->roster_id)->first();
                $airlineId = json_decode($roster->airline_id);
                $airportId = $roster->airport_id;

                // Fetch SLA records that match the airline and airport
                $slaRecords = Sla::where('airline_id', $airlineId)
                    ->where('airport_id', $airportId)
                    ->where('service_id', $service->id)
                    ->get();

                if ($slaRecords->isNotEmpty()) {
                    $slaService = $rosterService->slaService;
                    $requiredStaff = 0;

                    if ($slaService->departure_service == 1) {
                        $requiredStaff = $slaService->dep_staff_req;
                    } elseif ($slaService->arrival_service == 1) {
                        $requiredStaff = $slaService->arr_staff_req;
                    }

                    $rosterserclient = RosterServiceClient::where('roster_id', $rosterService->roster_id)->first();
                    if (!empty($rosterserclient)) {
                        $serviceData['time_in'] = date('H:i', strtotime($rosterserclient->time_in));
                        $serviceData['time_out'] = date('H:i', strtotime($rosterserclient->time_out));
                    }

                    $employeeList = $rosterService->rosterServiceEmployees->map(function ($employee, $index) {
                        $emp = Employee::where('id', $employee->employee_id)->first();
                        return ($index + 1) . '.  ' . $emp->first_name . ' ' . $emp->last_name;
                    })->toArray();

                    // Fill in "Unassigned" for the remaining slots if necessary
                    $assignedCount = count($employeeList);
                    if ($assignedCount < $requiredStaff) {
                        for ($i = $assignedCount + 1; $i <= $requiredStaff; $i++) {
                            $employeeList[] = $i . '. <span class="text-danger">Un-Assigned</span>';
                        }
                    } elseif ($assignedCount > $requiredStaff) {
                        // If assigned count is more than required staff, mark the extra employees
                        for ($i = $requiredStaff; $i < $assignedCount; $i++) {
                            $employeeList[$i] = '<span class="text-nowrap bg-danger bg-opacity-75">' . $employeeList[$i] . '</span>';
                        }
                    }

                    $serviceData['staff'] = implode('<br>', $employeeList);
                }

                // Add service data to the result using dynamic keys
                $result[$service->abbr . '_staff'] = $serviceData['staff'];
                $result[$service->abbr . '_time_in'] = $serviceData['time_in'];
                $result[$service->abbr . '_time_out'] = $serviceData['time_out'];
            }

            return $result;
        });

        return response()->json($data);
    }




//     Staff Allocation Report
    public function getStaffAllocationReport()
    {
        // Fetch all services to use for headers
        $allServices = Service::all();

        // Fetch all roster services with relationships and group by flight_id
//        $rosterServices = RosterService::with(['slaService', 'rosterServiceEmployees.employee', 'flight'])
//            ->where('flight_id', '!=', -1) // Exclude entries with flight_id = -1
//            ->where('service_id', '!=', -1) // Exclude entries with service_id = -1
//            ->get()
//            ->groupBy('flight_id');

        $rosterServices = RosterService::with(['slaService', 'rosterServiceEmployees.employee', 'flight', 'rosterServiceClients' => function ($query) {
            $query->where('is_active', 1);
        }])
            ->where('flight_id', '!=', -1) // Exclude entries with flight_id = -1
            ->where('service_id', '!=', -1) // Exclude entries with service_id = -1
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

            // Iterate through all services and collect employee information for each flight
            foreach ($allServices as $service) {
                $employees = [];

                foreach ($groupedRosterServices as $rosterService) {
//                        dd($service->id);
//                      dd($rosterService->service_id);

                        $roster = Roster::where('id', $rosterService->roster_id)->first();
//                        if (!$roster) {
//                            continue; // Skip if roster is not found
//                        }
//
//                        $airlineId = json_decode($roster->airline_id);
                        $airportId = $roster->airport_id;

                        // Fetch SLA records that match the airline and airport
                        $slaRecords = Sla::where('airline_id', $flight->airline_id)
                            ->where('airport_id', $airportId)
                            ->where('service_id', $service->id)
                            ->get();



                        if ($slaRecords->isNotEmpty()) {
                            $slaService = $rosterService->slaService;

                            $requiredStaff = 0;

                            // Determine the required staff count based on departure or arrival
                            if ($slaService->departure_service == 1) {
                                $requiredStaff = $slaService->dep_staff_req;
                            } elseif ($slaService->arrival_service == 1) {
                                $requiredStaff = $slaService->arr_staff_req;
                            }


                            // Collect the assigned employees
//                            $employeeList = $rosterService->rosterServiceEmployees->map(function ($employee, $index) {
//                                $emp = Employee::where('id', $employee->employee_id)->first();
//                                return ($index + 1) . '.  ' . $emp->first_name . ' ' . $emp->last_name;
//                            })->toArray();

                            $employeeList = $rosterService->rosterServiceEmployees
                                ->filter(function ($employee) {
                                    return $employee->is_active == 1; // Filter only active employees
                                })
                                ->map(function ($employee) {
                                    $emp = Employee::find($employee->employee_id);
                                    if ($emp) {
                                        return $emp->first_name . ' ' . $emp->last_name;
                                    }
                                    return null; // Return null if the employee record is not found
                                })
                                ->filter() // Remove null values
                                ->values() // Re-index collection to maintain proper numbering
                                ->map(function ($employee, $index) {
                                    return ($index + 1) . '. ' . $employee; // Add proper numbering after re-indexing
                                })
                                ->toArray();

                            // Fill in "Unassigned" for the remaining slots if necessary
                            $assignedCount = count($employeeList);

                            if ($assignedCount < $requiredStaff) {
                                for ($i = $assignedCount + 1; $i <= $requiredStaff; $i++) {
                                    $employeeList[] = $i . '. <span class="text-danger">Un-Assigned</span>';
                                }
                            } elseif ($assignedCount > $requiredStaff) {
                                // If assigned count is more than required staff, mark the extra employees
                                for ($i = $requiredStaff; $i < $assignedCount; $i++) {
                                    $employeeList[$i] = '<span class="text-nowrap bg-danger bg-opacity-75">' . $employeeList[$i] . '</span>';
                                }
                            }

                            // Merge employees list for the service
                            $employees = array_merge($employees, $employeeList);
                        }

                }

                $result[$service->abbr] = !empty($employees) ? implode('<br>', $employees) : '';
            }

            return $result;
        })->filter()->values(); // Filter out null values

        return response()->json($data);
    }

//    public function getStaffAllocationReport()
//    {
//
//        // Fetch all services to use for headers
//        $allServices = Service::all();
//
//        // Fetch all roster services with active clients and associated relationships
//        $rosterServices = RosterService::with(['flight', 'rosterServiceClients.employee'])
//            ->whereHas('rosterServiceClients', function ($query) {
//                $query->where('is_active', 1);
//            })
//            ->where('flight_id', '!=', -1) // Exclude entries with flight_id = -1
//            ->where('service_id', '!=', -1) // Exclude entries with service_id = -1
//            ->get();
//
//        $uniqueFlights = $rosterServices->pluck('flight_id')->unique();
//
//        $data = $uniqueFlights->map(function ($flightId) use ($rosterServices, $allServices) {
//            // Get Flight Info or Sector or std or sta
//            $flight = Flight::find($flightId);
//            if (!$flight) {
//                return null; // Skip if flight is not found
//            }
//
//            $flightInfo = $flight->flight_info;
//            $arrivalAirport = Airport::find($flight->arrival_airport_id);
//            $departureAirport = Airport::find($flight->departure_airport_id);
//
//            $sector = $departureAirport->iata_code . ' - ' . $arrivalAirport->iata_code;
//            $std = date('d M y H:i', strtotime($flight->std));
//            $sta = date('d M y H:i', strtotime($flight->sta));
//
//            // Initialize employee data for services
//            $serviceEmployees = [];
//
//            foreach ($allServices as $service) {
//                // Get all roster services for this flight and service
//                $serviceRosters = $rosterServices->where('flight_id', $flight->id);
//
//
//
//
//                $roster = Roster::find($serviceRosters->first()->roster_id);
//                if (!$roster) {
//                    continue; // Skip if roster is not found
//                }
//                $airlineId = json_decode($roster->airline_id);
//
//                $airportId = $roster->airport_id;
//                dd($service);
//
//
//                // Get SLA records for the service
//                $slaRecords = Sla::where('airline_id', $airlineId)
//                    ->where('airport_id', $airportId) // Assuming `arrival_airport_id` as airport id, adjust as needed
//                    ->where('service_id', $service->id)
//                    ->get();
//                dd($slaRecords);
//
//                if ($slaRecords->isEmpty()) {
//                    continue; // Skip if no SLA records found
//                }
//
//                $slaService = $slaRecords->first();
//
//                // Determine the required staff count based on departure or arrival
//                $requiredStaff = 0;
//                if ($slaService->departure_service == 1) {
//                    $requiredStaff = $slaService->dep_staff_req;
//                } elseif ($slaService->arrival_service == 1) {
//                    $requiredStaff = $slaService->arr_staff_req;
//                }
//
//                // Collect the assigned employees
//                $uniqueEmployees = collect();
//
//                foreach ($serviceRosters as $rosterService) {
//                    foreach ($rosterService->rosterServiceClients as $client) {
//                        if ($client->is_active && !$uniqueEmployees->contains($client->employee_id)) {
//                            $uniqueEmployees->push($client->employee_id);
//                        }
//                    }
//                }
//
//                // Map employees to their names and ensure the correct number of staff are assigned
//                $employeeList = $uniqueEmployees->map(function ($employeeId) {
//                    $employee = Employee::find($employeeId);
//                    return $employee ? $employee->first_name . ' ' . $employee->last_name : null;
//                })->filter()->values(); // Filter out nulls and reset indices
//
//                // Fill in "Unassigned" for the remaining slots if necessary
//                $assignedCount = count($employeeList);
//
//                if ($assignedCount < $requiredStaff) {
//                    for ($i = $assignedCount + 1; $i <= $requiredStaff; $i++) {
//                        $employeeList[] = $i . '. <span class="text-danger">Un-Assigned</span>';
//                    }
//                } elseif ($assignedCount > $requiredStaff) {
//                    // If assigned count is more than required staff, mark the extra employees
//                    for ($i = $requiredStaff; $i < $assignedCount; $i++) {
//                        $employeeList[$i] = '<span class="text-nowrap bg-danger bg-opacity-75">' . $employeeList[$i] . '</span>';
//                    }
//                }
//
//                // Merge employees list for the service
//                $serviceEmployees[$service->abbr] = $employeeList;
//            }
//
//            return [
//                'flight_number' => $flightInfo,
//                'sector' => $sector,
//                'std' => $std,
//                'sta' => $sta,
//                'service_employees' => $serviceEmployees,
//            ];
//        })->filter()->values(); // Filter out null values
//
//
//        return $data;
//    }








    // by Staff Report

    public function getbyStaffReport(Request $request)
    {
        $rosterServiceClients = RosterServiceClient::with(['employee', 'rosterService'])
            ->where('is_active', 1)->get();

        // Get unique employee IDs from the roster service clients
        $uniqueEmployeeIds = $rosterServiceClients->pluck('employee_id')->unique();

        // Fetch employee details for the unique IDs
        $uniqueEmployees = Employee::whereIn('id', $uniqueEmployeeIds)->get();

        $data = $uniqueEmployees->map(function ($employee, $index) use ($rosterServiceClients) {
            // Get Designation
            $designation = $employee->position->name ?? '-';


            //Get Company
            $company = Company::where('id', $employee->company_id)->first();
            $companyName = $company->name ?? '-';



            // Calculate hours for each Roster type (with overlap, without overlap)
            $plannedServices = [];
            $actualServices = [];

            $plannedOfficeService =[];
            $actualOfficeService =[];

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
            $rosterEmp= RosterServiceClient::where('employee_id', $employee->id)->where('is_active', 1)->get();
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
                $plannedWithoutOverlap,
                $actualWithOverlap,
                $actualWithoutOverlap,
                $totalBreakTime,
            ]);

            // Prepare the final data for each employee
            return [
                'no' => $index + 1,
                'staff_no' => $employee->employee_id ?? '-',
                'first_name' => $employee->first_name ?? '-',
                'last_name' => $employee->last_name ?? '-',
                'position' => $designation,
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
                'office_breaks'  => $totalBreakTime,
                'total_hours' => $totalHours,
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
    public function getOfficeDutyReport()
    {
        $officeRosterType = '2';
        $rosterServiceClients = RosterServiceClient::with(['employee', 'rosterService'])
            ->whereHas('roster', function ($query) use ($officeRosterType) {
                $query->where('type', '=', $officeRosterType);
                $query->where('status', '=', '1');
            })->get();


        // Get unique employee IDs from the roster service clients
        $uniqueEmployeeIds = $rosterServiceClients->pluck('employee_id')->unique();


        // Fetch employee details for the unique IDs
        $uniqueEmployees = Employee::whereIn('id', $uniqueEmployeeIds)->get();

        $data = $uniqueEmployees->map(function ($employee, $index) use ($rosterServiceClients) {

            $rosterServiceClient = $rosterServiceClients->firstWhere('employee_id', $employee->id);

            // Roster
            $roster = Roster::where('id', $rosterServiceClient->roster_id)->first();

            //Get Designation
            $designation = $employee->position->name ?? '-';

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
            $actualFrom =  $rosterServiceClient->actual_time_in ? Carbon::parse($rosterServiceClient->actual_time_in)->format('d-m-y H:i') : '-';
            $actualTo = $rosterServiceClient->actual_time_out ? Carbon::parse($rosterServiceClient->actual_time_out)->format('d-m-y H:i') : '-';

            // Calculate Actual Duration
            $actualDuration = $rosterServiceClient->actual_time_in ? Carbon::parse($rosterServiceClient->actual_time_in)->diffInHours(Carbon::parse($rosterServiceClient->actual_time_out)) : '-';



            return [
                'no' => $index + 1,
                'staff_no' => $employee->employee_id ?? '-',
                'first_name' => $employee->first_name ?? '-',
                'last_name' => $employee->last_name ?? '-',
                'position' => $designation,
                'cost_center' => $employee->cost_center ?? '-',
                'company' => $companyName,
                'base' =>$base,
                'duty'=>$conditionName,
                'planned_from' =>$plannedFrom,
                'planned_to' =>$plannedTo,
                'planned_duration' => $plannedDuration,
                'actual_from' =>   $actualFrom,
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
                    $rosterServiceClients = RosterServiceClient::where('roster_id', $roster->id)->get();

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


                    $plannedHours = $plannedHours > 0 ? $plannedHours : '-';
                    $actualHours = $actualHours > 0 ? $actualHours : '-';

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

        // Fetch airlines based on the unique airline IDs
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

    // Get Flight Report

    public function getFlightReport(Request $request)
    {
        $index = 1;

//        $flights = RosterService::with(['flight', 'rosterServiceClients'])
//            ->where('flight_id', '!=', -1)
//            ->get();
//            ->unique('flight_id')
//            ->values();
        $flights = RosterService::with(['flight', 'rosterServiceClients' => function ($query) {
            $query->where('is_active', 1);
        }])
            ->where('flight_id', '!=', -1)
            ->whereHas('rosterServiceClients', function ($query) {
                $query->where('is_active', 1);
            })
            ->get();


        $data = $flights->map(function ($item) use (&$index) {
            $flight = $item->flight;
            if (!$flight) {
                return [
                    'no' => '-', // Increment the index with each iteration
                    'flight' => '-',
                    'planned_hours' => '-',
                    'actual_hours' => '-',
                ];
            }

            $arrivalAirport = Airport::find($flight->arrival_airport_id);
            $departureAirport = Airport::find($flight->departure_airport_id);

            $flight_info = $flight->flight_info;
            $sector = ($departureAirport ? $departureAirport->iata_code : '-') . ' - ' . ($arrivalAirport ? $arrivalAirport->iata_code : '-');

            // Initialize planned and actual hours as numbers
            $plannedHours = 0;
            $actualHours = 0;

            $rosterServiceClients = RosterServiceClient::where('roster_service_id', $item->id)->where('is_active', 1)->get();

            foreach ($rosterServiceClients as $rosterServiceClient) {
                // Accumulate planned hours (difference between time_in and time_out)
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

            // Set to '-' if no hours were calculated
            $plannedHours = $plannedHours > 0 ? $plannedHours : '-';
            $actualHours = $actualHours > 0 ? $actualHours : '-';

            return [
                'no' => $index++, // Increment the index with each iteration
                'flight' => $flight_info . ' (' . $sector . ')',
                'planned_hours' => $plannedHours,
                'actual_hours' => $actualHours,
            ];
        });

        return response()->json(['data' => $data]);
    }


    // Get Flight Report by Date
    public function getFlightByDate(Request $request)
    {
        $index = 1;
        $flights = RosterService::with(['flight', 'rosterServiceClients' => function ($query) {
            $query->where('is_active', 1);
        }])
            ->where('flight_id', '!=', -1)
            ->whereHas('rosterServiceClients', function ($query) {
                $query->where('is_active', 1);
            })
            ->get();





        $data = $flights->map(function ($item) use (&$index) {
            $flight = $item->flight;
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

            // Flight Info and Sector
            $arrivalAirport = Airport::find($flight->arrival_airport_id);
            $departureAirport = Airport::find($flight->departure_airport_id);

            $flight_info = $flight->flight_info;
            $sector = ($departureAirport ? $departureAirport->iata_code : '-') . ' - ' . ($arrivalAirport ? $arrivalAirport->iata_code : '-');


            // Service Type

            $slaService = AirlineSlaService::where('id', $item->service_id)->first();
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



            // Initialize planned and actual hours as numbers
            $plannedHours = 0;
            $actualHours = 0;

            $rosterServiceClients = RosterServiceClient::where('roster_service_id', $item->id)->where('is_active', 1)->get();

            foreach ($rosterServiceClients as $rosterServiceClient) {
                // Accumulate planned hours (difference between time_in and time_out)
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

            // Set to '-' if no hours were calculated
            $plannedHours = $plannedHours > 0 ? $plannedHours : '-';
            $actualHours = $actualHours > 0 ? $actualHours : '-';

            return [
                'no' => $index++, // Increment the index with each iteration
                'flight_number' => $flight_info . ' (' . $sector . ')',
                'svc_type' => $service_type,
                'sta' => $sta,
                'std' => $std,
                'ata' => $ata,
                'atd' => $atd,
                'planned_hours' => $plannedHours,
                'actual_hours' => $actualHours,
            ];
        });

        return response()->json(['data' => $data]);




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
