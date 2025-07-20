<?php

namespace App\Http\Controllers\HRM;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use Illuminate\Http\Request;

class PayRollHourController extends Controller
{
    public  function index()
    {

        $airports = Airport::where('handling_airport', 1)->orderBy('name', "ASC")->get();
        return view('pages.apps.hr-module.payroll.payroll-hours-report', compact('airports'));
    }
}
