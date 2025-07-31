<?php

namespace App\Http\Controllers\HRM;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Service;
use App\Models\HRM\Employee;
use App\Models\HRM\StaffAirlineSla;
use Illuminate\Http\Request;

class SLAReportController extends Controller
{
    public function index()
    {

        $services = Service::orderBy('abbr', 'asc')->get();
        return view('pages.apps.hr-module.SLAReport.SLA-report', compact('services'));
    }

    public function data(Request $request)
    {

        $data = [];
        if (!is_null($request->service_id)) {

            $records = StaffAirlineSla::where('service_id', $request->service_id)
                ->whereNull('deleted_at')
                ->get()
                ->groupBy(['staff_id', 'airline_id']);

            $employeeIds = $records->keys();
            $employees = Employee::with('airport')->whereIn('id', $employeeIds)->get()->keyBy('id');
            $airlineIds = collect();
            $records->each(function ($staffGroup) use (&$airlineIds) {
                $airlineIds = $airlineIds->merge($staffGroup->keys());
            });
            $airlineIds = $airlineIds->unique();
            $airlines = Airline::whereIn('id', $airlineIds)->get()->keyBy('id');

            $allAirportIds = $records->collapse()->collapse()->pluck('airport_id')->unique();
            $airports = Airport::whereIn('id', $allAirportIds)->get()->keyBy('id');

            $data = $records->map(function ($airlineGroups, $staffId) use ($employees, $airlines, $airports) {
                return $airlineGroups->map(function ($records, $airlineId) use ($staffId, $employees, $airlines, $airports) {
                    $employee = $employees[$staffId] ?? null;
                    $airline = $airlines[$airlineId] ?? null;

                    $airportCodes = $records->pluck('airport_id')
                        ->unique()
                        ->map(function ($airportId) use ($airports) {
                            return $airports[$airportId]->iata_code ?? null;
                        })
                        ->filter()
                        ->values()
                        ->toArray();

                    $airlineName = $airline ? '
            <div class="airline-option" style="display: inline-flex; align-items: center; gap: 3px; width:fit-content;">
                <span class="airline-option-iata">' . $airline->iata . '</span>
                <span>|</span>
                <span class="airline-option-icao">' . $airline->icao . '</span>
                <span>|</span>
                <span>' . $airline->name . '</span>
            </div>' : '-';

                    $employeeName = $employee ?
                        '<a href="' . route('hr.profile.user', ['id' => encrypt($employee->id)]) . '" target="_blank">' . $employee->name . '</a>' : '-';

                    return [
                        'staff' => $employeeName,
                        'station' => $employee?->airport?->iata_code ?? '-',
                        'airline' => $airlineName,
                        'airport' => !empty($airportCodes) ? implode(' , ', $airportCodes) : '-',
                    ];
                });
            })->collapse();
        }

        return datatables()->of($data)
            ->addIndexColumn()
            ->rawColumns(['staff', 'airline'])
            ->make(true);
    }

    // public function data(Request $request)
    // {
    //     $groupedData = [];

       
    //     if (!is_null($request->service_id)) {
    //         $records = StaffAirlineSla::where('service_id', $request->service_id)
    //             ->whereNull('deleted_at')
    //             ->get()
    //             ->groupBy('staff_id');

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
    //         'groupedData' => $groupedData
    //     ])->render();

    //     return response()->json(['html' => $html]);
    // }
}
