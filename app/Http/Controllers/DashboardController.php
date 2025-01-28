<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\Admin\ReadAndSign;
use App\Models\HRM\AttachLicense;
use App\Models\HRM\Attendance;
use App\Models\HRM\Employee;
use App\Models\HRM\Leave;
use App\Models\HRM\LeaveType;
use App\Models\PublicHoliday;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        addVendors(['amcharts', 'amcharts-maps', 'amcharts-stock']);

        $employee = Employee::where('user_id', \Auth::user()->id)->first();


        $publicHolidays = PublicHoliday::where('user_id', \Auth::user()->id)->get();
        $licenceAproval = AttachLicense::with('license')->where('employee_id', $employee->id)->get();

        $leaves = Leave::with('leaveType')->where('employee_id', $employee->id)->get();

        $leavetypes = LeaveType::get();
        $employees = Employee::where('user_id', '=', \Auth::user()->id)->first();
        $employee = Employee::find($employee->id);
        $userDetail = Employee::with('user', 'airports')->find($employee->id);


        $attendances = Attendance::where('employee_id', $employee->id)->get();

        $read_and_sign = ReadAndSign::with('library')->where('employee_id', $employee->id)->get();
        $read_and_sign_count = ReadAndSign::with('library')->where('employee_id', $employee->id)->where('signed_at', '=', null)->count();

        // OTP Section
        $handlingAirportIds = Airport::where('handling_airport', 1)->pluck('id')->toArray();
//        dd($handlingAirportIds);

        return view('pages.dashboards.index', compact(
            'publicHolidays',
            'licenceAproval',
            'leaves',
            'leavetypes',
            'employees',
            'employee'
            ,
            'userDetail',
            'attendances',
            'read_and_sign',
            'read_and_sign_count'
        ));

    }


    public function fetchRecords(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

         $employee = Employee::where('user_id', \Auth::user()->id)->first();



        $publicHolidays = PublicHoliday::where('user_id', \Auth::user()->id)->get();
        $licenceAproval = AttachLicense::with('license')->where('employee_id', $employee->id)->get();

        $leaves = Leave::with('leaveType')->where('employee_id', $employee->id)->get();

        $leavetypes = LeaveType::get();
        $employees = Employee::where('user_id', '=', \Auth::user()->id)->first();
        $employee = Employee::find($employee->id);
        $userDetail = Employee::with('user', 'airports')->find($employee->id);


        $attendances = Attendance::where('employee_id', $employee->id)->get();

        $read_and_sign = ReadAndSign::with('library')->whereBetween('created_at', [$startDate, $endDate])->where('employee_id', $employee->id)->get();

        $read_and_sign_count = ReadAndSign::with('library')->where('employee_id', $employee->id)->where('signed_at', '=', null)->count();


        return view('pages.dashboards.fetch-read-and-sign-records', compact(
            'publicHolidays',
            'licenceAproval',
            'leaves',
            'leavetypes',
            'employees',
            'employee'
            ,
            'userDetail',
            'attendances',
            'read_and_sign',
            'read_and_sign_count'
        ))->render();
    }

}
