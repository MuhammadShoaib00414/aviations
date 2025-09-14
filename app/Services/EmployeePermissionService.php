<?php

namespace App\Services;

use App\Models\EmployeeAuthorizedAirline;
use App\Models\EmployeeAuthorizedAirport;
use App\Models\HRM\Employee;
use App\Models\HRM\StaffAirlineSla;

class EmployeePermissionService
{

    public function GetEmployeeAirport($employeeId)
    {

        $employee = Employee::where('id', $employeeId)->first();
        if ($employee != null) {
            $airports = EmployeeAuthorizedAirport::where('employee_id', $employee->id)->get();
            if ($airports->isNotEmpty()) {
                $ids = $airports->pluck('airport_id')->toArray();
                return $ids;
            }
            return [];
        }
        return [];
    }

    public function GetEmployeeAirline($employeeId)
    {

        $employee = Employee::where('id', $employeeId)->first();
        if ($employee != null) {
            $airlines = EmployeeAuthorizedAirline::where('employee_id', $employee->id)->get();
            if ($airlines->isNotEmpty()) {
                $ids = $airlines->pluck('airline_id')->toArray();
                return $ids;
            }
            return [];
        }
        return [];
    }

    public function getAuthorizedSLA($employeeId, $airlineId, $airport)
    {

        $AuthorizedSLAs = StaffAirlineSla::where('staff_id', $employeeId)->where('airline_id', $airlineId)->where('airport_id', $airport)->where('deleted_at', null)->get();

        return $AuthorizedSLAs;
    }
}
