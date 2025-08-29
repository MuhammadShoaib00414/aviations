<?php

namespace App\Http\Controllers\HRM;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Department;
use App\Models\Admin\Service;
use App\Models\HRM\Employee;
use App\Models\HRM\StaffAirlineSla;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SLAReportController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {

        // Save User Page Visit Activity
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $module = Module::where('name', 'SLA Report')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);


        $services = Service::orderBy('abbr', 'asc')->get();
        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->where('deleted_at', null)->select('id', 'name', 'icao', 'iata')->get();
        $departments = Department::where('deleted_at', null)->select('id', 'name')->orderBy('name', 'asc')->get();
        $handling = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->orderBy('iata_code', 'asc')->get();

        return view('pages.apps.hr-module.SLAReport.SLA-report', compact('services', 'departments', 'handling', 'airlines'));
    }

    // public function data(Request $request)
    // {

    //     $data = [];
    //     if (!is_null($request->service_id)) {

    //         $records = StaffAirlineSla::where('service_id', $request->service_id)
    //             ->whereNull('deleted_at')
    //             ->get()
    //             ->groupBy(['staff_id', 'airline_id']);

    //         $employeeIds = $records->keys();
    //         $employees = Employee::with('airport')->whereIn('id', $employeeIds)->get()->keyBy('id');
    //         $airlineIds = collect();
    //         $records->each(function ($staffGroup) use (&$airlineIds) {
    //             $airlineIds = $airlineIds->merge($staffGroup->keys());
    //         });
    //         $airlineIds = $airlineIds->unique();
    //         $airlines = Airline::whereIn('id', $airlineIds)->get()->keyBy('id');

    //         $allAirportIds = $records->collapse()->collapse()->pluck('airport_id')->unique();
    //         $airports = Airport::whereIn('id', $allAirportIds)->get()->keyBy('id');

    //         $data = $records->map(function ($airlineGroups, $staffId) use ($employees, $airlines, $airports) {
    //             return $airlineGroups->map(function ($records, $airlineId) use ($staffId, $employees, $airlines, $airports) {
    //                 $employee = $employees[$staffId] ?? null;
    //                 $airline = $airlines[$airlineId] ?? null;

    //                 $airportCodes = $records->pluck('airport_id')
    //                     ->unique()
    //                     ->map(function ($airportId) use ($airports) {
    //                         return $airports[$airportId]->iata_code ?? null;
    //                     })
    //                     ->filter()
    //                     ->values()
    //                     ->toArray();

    //                 $airlineName = $airline ? '
    //         <div class="airline-option" style="display: inline-flex; align-items: center; gap: 3px; width:fit-content;">
    //             <span class="airline-option-iata">' . $airline->iata . '</span>
    //             <span>|</span>
    //             <span class="airline-option-icao">' . $airline->icao . '</span>
    //             <span>|</span>
    //             <span>' . $airline->name . '</span>
    //         </div>' : '-';

    //                 $employeeName = $employee ?
    //                     '<a href="' . route('hr.profile.user', ['id' => encrypt($employee->id)]) . '" target="_blank">' . $employee->name . '</a>' : '-';

    //                 return [
    //                     'staff' => $employeeName,
    //                     'station' => $employee?->airport?->iata_code ?? '-',
    //                     'airline' => $airlineName,
    //                     'airport' => !empty($airportCodes) ? implode(' , ', $airportCodes) : '-',
    //                 ];
    //             });
    //         })->collapse();
    //     }

    //     return datatables()->of($data)
    //         ->addIndexColumn()
    //         ->rawColumns(['staff', 'airline'])
    //         ->make(true);
    // }

    // public function data(Request $request)
    // {
    //     $groupedData = [];


    //     if (!is_null($request->service_id)) {
    //         $records = StaffAirlineSla::whereIn('service_id', $request->service_id)
    //             ->whereNull('deleted_at')
    //             ->get()
    //             ->groupBy('staff_id');

    //         $services = Service::whereIn('id', $request->service_id)->orderBy('abbr', 'asc')->get();

    //         $employeeIds = $records->keys();
    //         $employees = Employee::with('airport')->whereIn('id', $employeeIds)->get()->keyBy('id');

    //         $airlineIds = $records->collapse()->pluck('airline_id')->unique();
    //         $airlines = Airline::whereIn('id', $airlineIds)->get()->keyBy('id');

    //         $airportIds = $records->collapse()->pluck('airport_id')->unique();
    //         $airports = Airport::whereIn('id', $airportIds)->get()->keyBy('id');

    //         foreach ($records as $staffId => $staffRecords) {
    //             $employee = $employees[$staffId] ?? null;
    //             $station = $employee?->airport?->iata_code ?? '-';

    //             $airlineGroups = $staffRecords->groupBy('airline_id');
    //             $airlineData = [];

    //             foreach ($airlineGroups as $airlineId => $airlineRecords) {
    //                 $airline = $airlines[$airlineId] ?? null;

    //                 $airportCodes = $airlineRecords->pluck('airport_id')
    //                     ->unique()
    //                     ->map(function ($airportId) use ($airports) {
    //                         return $airports[$airportId]->iata_code ?? null;
    //                     })
    //                     ->filter()
    //                     ->values()
    //                     ->toArray();

    //                 $airlineData[] = [
    //                     'iata' => $airline->iata ?? '-',
    //                     'icao' => $airline->icao ?? '-',
    //                     'name' => $airline->name ?? '-',
    //                     'airports' => !empty($airportCodes) ? implode(', ', $airportCodes) : '-'
    //                 ];
    //             }

    //             $groupedData[] = [
    //                 'staff_id' => $staffId,
    //                 'staff_name' => $employee ? $employee->name : '-',
    //                 'station' => $station,
    //                 'profile_link' => $employee ? route('hr.profile.user', ['id' => encrypt($employee->id)]) : '#',
    //                 'airlines' => $airlineData,
    //                 'airline_count' => count($airlineData)
    //             ];
    //         }
    //     }

    //     $html =  view('pages.apps.hr-module.SLAReport.partial.table', [
    //         'groupedData' => $groupedData,
    //         'services' => $services,
    //     ])->render();

    //     return response()->json(['html' => $html]);
    // }

    // public function data(Request $request)
    // {
    //     $groupedData = [];


    //     if (!is_null($request->service_id)) {
    //         $records = StaffAirlineSla::whereIn('service_id', $request->service_id)
    //             ->whereNull('deleted_at')
    //             ->get()
    //             ->groupBy('staff_id');

    //         $services = Service::whereIn('id', $request->service_id)->orderBy('abbr', 'asc')->get();

    //         $employeeIds = $records->keys();
    //         $employees = Employee::with('airport')->whereIn('id', $employeeIds)->get()->keyBy('id');

    //         $airlineIds = $records->collapse()->pluck('airline_id')->unique();
    //         $airlines = Airline::whereIn('id', $airlineIds)->get()->keyBy('id');

    //         $airportIds = $records->collapse()->pluck('airport_id')->unique();
    //         $airports = Airport::whereIn('id', $airportIds)->get()->keyBy('id');

    //         foreach ($records as $staffId => $staffRecords) {
    //             $employee = $employees[$staffId] ?? null;
    //             $station = $employee?->airport?->iata_code ?? '-';
    //             $department = $employee?->department?->name ?? '-';
    //             $position = $employee->designation?->name ?? '-';

    //             $airportGroups = $staffRecords->groupBy('airport_id');
    //             $data = [];
    //             foreach ($airportGroups as $id => $airportItems) {
    //                 foreach ($airportItems as $item) {
    //                     $airline = $airlines[$item->airline_id] ?? null;
    //                     $airport = $airports[$id] ?? null;

    //                     $data[] = [
    //                         'airline_iata' => $airline->iata ?? '-',
    //                         'airline_icao' => $airline->icao ?? '-',
    //                         'airline_name' => $airline->name ?? '-',
    //                         'airport' => $airport->iata_code ?? '-',
    //                         'service_id' => $item->service_id ?? null,
    //                     ];
    //                 }
    //             }


    //             $groupedData[] = [
    //                 'staff_id' => $staffId,
    //                 'staff_name' => $employee ? $employee->name : '-',
    //                 'department' => $department,
    //                 'position' => $position,
    //                 'station' => $station,
    //                 'profile_link' => $employee ? route('hr.profile.user', ['id' => encrypt($employee->id)]) : '#',
    //                 'records' => $data,
    //                 // 'airlines' => $airlineData,
    //                 // 'airline_count' => count($airlineData)
    //             ];
    //         }
    //     }

    //     $html =  view('pages.apps.hr-module.SLAReport.partial.table', [
    //         'groupedData' => $groupedData,
    //         'services' => $services,
    //     ])->render();

    //     return response()->json(['html' => $html]);
    // }

    public function data(Request $request)
    {
        $groupedData = [];
        $services = [];
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        if (!is_null($request->service_id)) {
            $query = StaffAirlineSla::whereIn('service_id', $request->service_id)
                ->whereNull('deleted_at')
                ->whereIn('airline_id', $AuthEmployeeAirlineIds)
                ->whereIn('airport_id', $AuthEmployeeAirportIds)
                ->whereHas('employee', function ($query) use ($AuthEmployeeAirportIds) {
                    $query->whereIn('airport_id', $AuthEmployeeAirportIds);
                })->with([
                    'employee:id,airport_id,department_id',
                    'employee.department:id,name',
                    'employee.airport:id,iata_code',
                ]);



            if (!is_null($request->airline_id)) {
                $query->whereIn('airline_id', $request->airline_id);
            }

            if (!is_null($request->airport_id)) {
                $query->whereIn('airport_id', $request->airport_id);
            }

            if (!is_null($request->department_id)) {
                $query->whereHas('employee', function ($q) use ($request) {
                    $q->whereIn('department_id', $request->department_id);
                });
            }

            if (!is_null($request->station)) {
                $query->whereHas('employee', function ($q) use ($request) {
                    $q->whereIn('airport_id', $request->station);
                });
            }

            $records = $query->get()
                ->groupBy('staff_id');

            $services = Service::whereIn('id', $request->service_id)->orderBy('abbr', 'asc')->get();

            $employeeIds = $records->keys();
            $employees = Employee::with('airport')->whereIn('id', $employeeIds)->get()->keyBy('id');

            $airlineIds = $records->collapse()->pluck('airline_id')->unique();
            $airlines = Airline::whereIn('id', $airlineIds)->get()->keyBy('id');

            $airportIds = $records->collapse()->pluck('airport_id')->unique();
            $airports = Airport::whereIn('id', $airportIds)->get()->keyBy('id');

            foreach ($records as $staffId => $staffRecords) {
                $employee = $employees[$staffId] ?? null;
                $station = $employee?->airport?->iata_code ?? '-';
                $department = $employee?->department?->name ?? '-';
                $position = $employee->position?->name ?? '-';

                // Group by airline first, then by airport
                $airlineGroups = $staffRecords->groupBy('airline_id');
                $airportData = [];

                foreach ($airlineGroups as $airlineId => $airlineItems) {
                    $airline = $airlines[$airlineId] ?? null;

                    // Now group by airport for this airline
                    $airportGroups = $airlineItems->groupBy('airport_id');

                    foreach ($airportGroups as $airportId => $airportItems) {
                        $airport = $airports[$airportId] ?? null;

                        // Collect all services for this airline-airport combination
                        $serviceData = [];
                        foreach ($services as $service) {
                            $serviceData[$service->id] = $airportItems->contains('service_id', $service->id) ? '✓' : '';
                        }

                        $airportData[] = [
                            'airline_iata' => $airline->iata ?? '-',
                            'airline_icao' => $airline->icao ?? '-',
                            'airline_name' => $airline->name ?? '-',
                            'airport_code' => $airport->iata_code ?? '-',
                            'services' => $serviceData
                        ];
                    }
                }

                $groupedData[] = [
                    'staff_id' => $staffId,
                    'staff_name' => $employee ? $employee->name : '-',
                    'department' => $department,
                    'position' => $position,
                    'station' => $station,
                    'profile_link' => $employee ? route('hr.profile.user', ['id' => encrypt($employee->id)]) : '#',
                    'airport_records' => $airportData,
                    'services' => $services // Pass services separately for the view
                ];
            }
        }

        $html = view('pages.apps.hr-module.SLAReport.partial.table', [
            'groupedData' => $groupedData,
            'services' => $services,
        ])->render();

        return response()->json(['html' => $html]);
    }
}
