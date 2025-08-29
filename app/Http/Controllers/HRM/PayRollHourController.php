<?php

namespace App\Http\Controllers\HRM;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayRollHourController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public  function index(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        // Save User Page Visit Activity

        $module = Module::where('name', 'Payroll Hours Report')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->orderBy('name', "ASC")->get();
        return view('pages.apps.hr-module.payroll.payroll-hours-report', compact('airports'));
    }
}
