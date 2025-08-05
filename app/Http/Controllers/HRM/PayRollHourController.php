<?php

namespace App\Http\Controllers\HRM;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use App\Models\Module;
use Illuminate\Http\Request;

class PayRollHourController extends Controller
{
    public  function index(Request $request)
    {
        // Save User Page Visit Activity

        $module = Module::where('name', 'Payroll Hours Report')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $airports = Airport::where('handling_airport', 1)->orderBy('name', "ASC")->get();
        return view('pages.apps.hr-module.payroll.payroll-hours-report', compact('airports'));
    }
}
