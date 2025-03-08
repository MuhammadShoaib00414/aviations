<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\HRM\Employee;
use Illuminate\Http\Request;

class hierarchyController extends Controller
{
    public function hierarchy()
    {
        // Get all positions with their parent relationships
        $positions = Position::all()->keyBy('id');
        // dd($positions);

        // Get all employees grouped by their designation_id (position_id)
        $employeesByPosition = Employee::with(
            'departmenthierarchy',
             'positionhierarchy')
            ->get()
            ->groupBy('designation_id');
            // dd($employeesByPosition);
    
        // Find root positions (positions with no parent)
        $rootPositionIds = $positions->filter(function ($position) {
            return $position->parent_id == 0;
        })->pluck('id');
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
        return view('pages.apps.organisation.organisation-hierarchy', compact('tree'));
    }
    
    private function buildTree($employees, $employeesByPosition, $positions)
    {
        return $employees->map(function ($employee) use ($employeesByPosition, $positions) {
            // Find child positions that report to this employee's position
            $childPositionIds = $positions->filter(function ($position) use ($employee) {
                return $position->parent_id == $employee->designation_id;
            })->pluck('id');
    
            // Get employees in child positions
            $subordinates = collect();
            foreach ($childPositionIds as $positionId) {
                if (isset($employeesByPosition[$positionId])) {
                    $subordinates = $subordinates->merge($employeesByPosition[$positionId]);
                }
            }
    
            // Recursively build subtree
            $employee->subordinates = $this->buildTree($subordinates, $employeesByPosition, $positions);
            
            return $employee;
        });
    }
}
