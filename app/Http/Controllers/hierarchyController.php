<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\HRM\Employee;
use Illuminate\Http\Request;
use App\Models\Admin\Department;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Support\Facades\Auth;

class hierarchyController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }


    public function hierarchy(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        if ($request) {
            $dep_id = $request->department_id;
        }


        // Get all positions with their parent relationships
        $positions = Position::all()
            ->sortBy('name')
            ->keyBy('id');
        $departments = Department::with('headPosition')->orderBy('name', 'asc')->where('deleted_at', null)->get()->keyBy('id');

        if ($dep_id == 'all') {

            // Save User Page Visit Activity
            $module = Module::where('name', 'Organisation')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'organization-hierarchy/all',
            ]);


            $employeesByPosition = Employee::with(
                'departmenthierarchy',
                'positionhierarchy'
            )
                ->whereIn('airport_id', $AuthEmployeeAirportIds)
                ->get()
                ->groupBy('designation_id');
        } elseif ($dep_id) {
            $employeesByPosition = Employee::with(
                'departmenthierarchy',
                'positionhierarchy'
            )
                ->whereIn('airport_id', $AuthEmployeeAirportIds)
                ->where('department_id', $dep_id)
                ->whereNull('deleted_at')
                ->get()
                ->groupBy('designation_id');

            // Save User Page Visit Activity
            $module = Module::where('name', 'Organisation')->first();
            $department = $departments->get($dep_id);

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'organization-hierarchy/' . ($department->name ?? 'all'),
            ]);
        } else {
            $employeesByPosition = Employee::with(
                'departmenthierarchy',
                'positionhierarchy',
            )
                ->whereIn('airport_id', $AuthEmployeeAirportIds)
                ->get()
                ->groupBy('designation_id');

            // Save User Page Visit Activity
            $module = Module::where('name', 'Organisation')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'organization-hierarchy/all',
            ]);
        }


        if ($dep_id && $dep_id != 'all') {

            $department = $departments->get($dep_id);
            $headPosition = $department?->headPosition;

            $rootPositionIds = $headPosition ? collect([$headPosition->id]) :
                $positions->where('department_id', $dep_id)
                ->where('parent_id', 0)
                ->pluck('id');
        } else {
            $rootPositionIds = $positions->filter(function ($position) {
                return $position->parent_id == 0;
            })->pluck('id');
        }

        // $rootPositionIds = $positions->filter(function ($position) {
        //     return $position->parent_id == 0;
        // })->pluck('id');
        // dd($rootPositionIds); // Inspect the root position IDs

        // Get root employees (employees in root positions)
        $rootEmployees = collect();
        foreach ($rootPositionIds as $positionId) {
            if (isset($employeesByPosition[$positionId])) {
                $rootEmployees = $rootEmployees->merge($employeesByPosition[$positionId]);
            }
        }

        // D:\Programs\laragon\www\ams\resources\views\pages\apps\organisation
        // Build the hierarchy tree
        $tree = $this->buildTree($rootEmployees, $employeesByPosition, $positions);
        // dd($tree);
        return view('pages.apps.organisation.organisation-hierarchy', compact('tree', 'departments'));
    }

    private function buildTree($employees, $employeesByPosition, $positions)
    {
        $employees = $employees->sortBy(function ($employee) {
            return $employee->airport->iata_code;
        });

        return $employees->map(function ($employee) use ($employeesByPosition, $positions) {
            // Find child positions that report to this employee's position
            $childPositionIds = $positions->filter(function ($position) use ($employee) {
                return $position->parent_id == $employee->designation_id;
            })->pluck('id');

            // Get employees in child positions
            $subordinates = collect();
            foreach ($childPositionIds as $positionId) {
                if (isset($employeesByPosition[$positionId])) {
                    // Filter subordinates by the same airport as the parent employee
                    $filteredSubordinates = $employeesByPosition[$positionId]->filter(function ($subordinate) use ($employee) {
                        return $subordinate->airport_id == $employee->airport_id;
                    });

                    $subordinates = $subordinates->merge($filteredSubordinates);
                }
            }

            // Recursively build subtree
            $employee->subordinates = $this->buildTree($subordinates, $employeesByPosition, $positions);

            return $employee;
        });
    }
}
