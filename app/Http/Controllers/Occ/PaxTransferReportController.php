<?php

namespace App\Http\Controllers\Occ;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaxTransferReportController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }


    public function index(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        // Save User Page Activity

        $module = Module::where('name', 'Pax Transfer Report')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->orderBy('name', "ASC")->get();
        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('id', 'name', 'icao', 'iata')->orderBy('name', "ASC")->get();
        return view('pages.apps.occ.pax-transfer-report', compact('airports', 'airlines'));
    }
}
