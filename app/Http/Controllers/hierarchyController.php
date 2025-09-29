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
        $libraryNodes = $this->convertToLibraryFormat($tree);
        // dd($libraryNodes);
        return view('pages.apps.organisation.organisation-hierarchy', compact('libraryNodes', 'departments'));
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

    private function convertToLibraryFormat($employees, $level = 0, $parentId = 'root')
    {
        $colors = ['#cdb4db', '#ffafcc', '#f8ad9d', '#c9cba3', '#00afb9', '#84a59d', '#0081a7'];
        $colorIndex = $level % count($colors);

        $result = $employees->map(function ($employee, $index) use ($colors, $colorIndex, $level, $parentId) {

            $nodeId = $parentId . '_' . $employee->id . '_' . $index;

            $node = [
                'id' => $nodeId,
                'data' => [
                    'imageURL' => $employee->profile_picture ?? 'https://i.pravatar.cc/300?img=' . rand(1, 70),
                    'name' => $employee->full_name ?? $employee->first_name . ' ' . $employee->last_name,
                    'position' => $employee->positionhierarchy->name ?? 'N/A',
                    'airport' => $employee->airport->iata_code ?? 'N/A',
                    'employeeId' => $employee->id
                ],
                'options' => [
                    'nodeBGColor' => $colors[$colorIndex],
                    'nodeBGColorHover' => $colors[$colorIndex],
                ],
                'children' => []
            ];

            if (isset($employee->subordinates) && $employee->subordinates->isNotEmpty()) {
                $childNodes = $this->convertToLibraryFormat($employee->subordinates, $level + 1, $nodeId);

                // Ensure children is always an array
                $node['children'] = is_array($childNodes) ? $childNodes : [];

                // Children ko vertical groups mein organize karo - RECURSIVELY
                if (!empty($node['children'])) {
                    $node['children'] = $this->organizeChildrenInVerticalGroupsRecursive($node['children'], $nodeId, $level + 1);
                }
            }

            return $node;
        });

        return $result->isNotEmpty() ? $result->toArray() : [];
    }

    private function organizeChildrenInVerticalGroupsRecursive($children, $parentId, $level = 0, $maxPerRow = 3)
    {
        $totalChildren = count($children);

        // Agar 3 se kam children hain, directly return karo (with recursive processing)
        if ($totalChildren <= $maxPerRow) {
            return array_map(function ($child) use ($level, $maxPerRow) {
                // Recursively process child's children bhi
                if (isset($child['children']) && !empty($child['children'])) {
                    $child['children'] = $this->organizeChildrenInVerticalGroupsRecursive($child['children'], $child['id'], $level + 1, $maxPerRow);
                }
                return $child;
            }, $children);
        }

        // Calculate kitne groups banenge
        $actualGroups = ceil($totalChildren / $maxPerRow);
        $childrenPerGroup = ceil($totalChildren / $actualGroups);

        $result = [];
        $chunks = array_chunk($children, $childrenPerGroup);

        foreach ($chunks as $chunkIndex => $chunk) {
            // Agar chunk mein sirf 1 node hai, directly add karo (with recursive processing)
            if (count($chunk) === 1) {
                $singleChild = $chunk[0];
                // Recursively process child's children
                if (isset($singleChild['children']) && !empty($singleChild['children'])) {
                    $singleChild['children'] = $this->organizeChildrenInVerticalGroupsRecursive($singleChild['children'], $singleChild['id'], $level + 1, $maxPerRow);
                }
                $result[] = $singleChild;
            } else {
                $groupNode = [
                    'id' => $parentId . '_vgroup_l' . $level . '_' . ($chunkIndex + 1),
                    'data' => [
                        'imageURL' => 'https://cdn-icons-png.flaticon.com/512/2099/2099058.png',
                        'name' => 'Team ' . ($chunkIndex + 1),
                        'isVerticalGroup' => true,
                        'groupNumber' => $chunkIndex + 1,
                        'totalGroups' => count($chunks),
                        'memberCount' => count($chunk),
                        'originalCount' => $totalChildren,
                        'level' => $level
                    ],
                    'options' => [
                        'nodeBGColor' => $this->getGroupColor($level),
                        'nodeBGColorHover' => $this->getGroupColor($level, true),
                    ],
                    'children' => array_map(function ($child) use ($level, $maxPerRow) {
                        // Recursively process each child in the group
                        if (isset($child['children']) && !empty($child['children'])) {
                            $child['children'] = $this->organizeChildrenInVerticalGroupsRecursive($child['children'], $child['id'], $level + 1, $maxPerRow);
                        }
                        return $child;
                    }, $chunk)
                ];

                $result[] = $groupNode;
            }
        }

        return $result;
    }

    private function getGroupColor($level, $hover = false)
    {
        $colors = [
            0 => ['normal' => '#28a745', 'hover' => '#218838'],
            1 => ['normal' => '#17a2b8', 'hover' => '#138496'],
            2 => ['normal' => '#6f42c1', 'hover' => '#5a3592'],
            3 => ['normal' => '#e83e8c', 'hover' => '#c2176b'],
            4 => ['normal' => '#fd7e14', 'hover' => '#e65c00'],
            5 => ['normal' => '#20c997', 'hover' => '#1aa179'],
            6 => ['normal' => '#6c757d', 'hover' => '#545b62']
        ];

        $colorSet = $colors[$level] ?? $colors[0];
        return $hover ? $colorSet['hover'] : $colorSet['normal'];
    }
}
