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

        $departments = Department::with('headPosition')->orderBy('name', 'asc')->where('deleted_at', null)->get();
        return view('pages.apps.organisation.organisation-hierarchy', compact('departments'));
    }

    public function getOrgChartData(Request $request)
    {
      
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $dep_id = $request->department_id;

        $positions = Position::all()->sortBy('name')->keyBy('id');
        $departments = Department::with('headPosition')->orderBy('name', 'asc')->where('deleted_at', null)->get()->keyBy('id');

        if ($dep_id == 'all' || is_null($dep_id)) {
            $employeesByPosition = Employee::with('departmenthierarchy', 'positionhierarchy', 'airport')
                ->whereIn('airport_id', $AuthEmployeeAirportIds)
                ->get()
                ->groupBy('designation_id');
        } else {
            $employeesByPosition = Employee::with('departmenthierarchy', 'positionhierarchy', 'airport')
                ->whereIn('airport_id', $AuthEmployeeAirportIds)
                ->where('department_id', $dep_id)
                ->whereNull('deleted_at')
                ->get()
                ->groupBy('designation_id');
        }

        if ($dep_id && $dep_id != 'all') {
            $department = $departments->get($dep_id);
            $headPosition = $department?->headPosition;
            $rootPositionIds = $headPosition ? collect([$headPosition->id]) :
                $positions->where('department_id', $dep_id)->where('parent_id', 0)->pluck('id');
        } else {
            $rootPositionIds = $positions->filter(function ($position) {
                return $position->parent_id == 0;
            })->pluck('id');
        }

        $rootEmployees = collect();
        foreach ($rootPositionIds as $positionId) {
            if (isset($employeesByPosition[$positionId])) {
                $rootEmployees = $rootEmployees->merge($employeesByPosition[$positionId]);
            }
        }

        $tree = $this->buildTree($rootEmployees, $employeesByPosition, $positions);

     
        $flatData = $this->convertToFlatList($tree);

        return response()->json($flatData);
    }

    private function buildTree($employees, $employeesByPosition, $positions)
    {
        $employees = $employees->sortBy(function ($employee) {
            return $employee->airport->iata_code;
        });

        return $employees->map(function ($employee) use ($employeesByPosition, $positions) {
            $childPositionIds = $positions->filter(function ($position) use ($employee) {
                return $position->parent_id == $employee->designation_id;
            })->pluck('id');

            $subordinates = collect();
            foreach ($childPositionIds as $positionId) {
                if (isset($employeesByPosition[$positionId])) {
                    $filteredSubordinates = $employeesByPosition[$positionId]->filter(function ($subordinate) use ($employee) {
                        if ($subordinate?->positionhierarchy?->cross_reporting && $subordinate?->positionhierarchy?->cross_reporting == 1) {
                            return true;
                        } else {
                            return $subordinate->airport_id == $employee->airport_id;
                        }
                    });

                    $subordinates = $subordinates->merge($filteredSubordinates);
                }
            }

            $employee->subordinates = $this->buildTree($subordinates, $employeesByPosition, $positions);

            return $employee;
        });
    }

    private function convertToFlatList($employees, &$flatList = [], $parentId = null, &$mergedBosses = [])
    {


        foreach ($employees as $employee) {
            $employeeId = (int)$employee->id;

            if (array_key_exists($employeeId, $mergedBosses)) {

                if (!in_array($parentId, $mergedBosses[$employeeId])) {
                    $mergedBosses[$employeeId][] = $parentId;
                }

                continue;
            }


            $mergedBosses[$employeeId] = [$parentId];

            $node = [
                'id' => $employeeId,
                'encrypt_id' => encrypt($employeeId),
                'parentId' => $parentId,

                'name' => $employee->full_name ?? $employee->first_name . ' ' . $employee->last_name,
                'position' => $employee->positionhierarchy->name ?? 'N/A',
                'image' => $employee->user?->avatar 
                    ? asset('uploads/avatar/' . $employee->user->avatar)
                    : asset('uploads/avatar/' . ($employee->gender === 'Female' ? 'female.jpg' : 'male.jpg')),
                'employeeId' => $employeeId,
                'airport' => $employee->airport->iata_code ?? 'N/A',
                'color' => $employee->positionhierarchy?->color ?? '#ffffff',
                '_all_parents' => [$parentId],
            ];

            $flatList[] = $node;

            if (isset($employee->subordinates) && $employee->subordinates->isNotEmpty()) {
                $this->convertToFlatList($employee->subordinates, $flatList, $employeeId, $mergedBosses);
            }
        }

        $modifiedFlatList = $this->finalizeMergedNodes($flatList, $mergedBosses);

        return $modifiedFlatList;
    }

    private function finalizeMergedNodes(array $flatList, array $mergedBosses): array
    {
        $finalFlatList = [];
        $processedParents = [];

        foreach ($flatList as $node) {
            $finalFlatList[$node['id']] = $node;
        }

        foreach ($mergedBosses as $employeeId => $parentIds) {

            if (count($parentIds) < 2) {
                continue;
            }

            $sortedParentIds = $parentIds;
            sort($sortedParentIds);
            $mergedParentKey = 'M' . implode('_', $sortedParentIds);

            if (!array_key_exists($mergedParentKey, $processedParents)) {

                $mergedNames = [];
                $mergedPositions = [];
                $primaryParentId = null;

                foreach ($parentIds as $pId) {
                    if (isset($finalFlatList[$pId])) {
                        $parentData = $finalFlatList[$pId];
                        $mergedNames[] = $parentData['name'];
                        $mergedPositions[] = $parentData['position'];

                        if ($primaryParentId === null) {
                            $primaryParentId = $parentData['parentId'];
                        }
                    }
                }

                $mergedNode = [
                    'id' => $mergedParentKey,
                    'parentId' => $primaryParentId,
                    'name' => implode(' & ', $mergedNames),
                    'position' => implode(' / ', array_unique($mergedPositions)),
                    'image' =>  asset("assets/media/avatars/blank.png"),
                    'employeeId' => $mergedParentKey,
                    'airport' => $parentData['airport'],
                    'isMerged' => true,
                ];

                $processedParents[$mergedParentKey] = $mergedNode;
            }

            if (isset($finalFlatList[$employeeId])) {
                $finalFlatList[$employeeId]['parentId'] = $mergedParentKey;
            }
        }

        return array_merge(array_values($finalFlatList), array_values($processedParents));
    }
}
