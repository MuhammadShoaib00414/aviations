<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Department;
use App\Models\HRM\Employee;
use App\Models\Module;
use App\Models\User;
use App\Models\UserActivity;
use App\Models\UserVisitActivity;
use App\Services\EmployeePermissionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LogsController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index()
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $modules = Module::where('parent_id', 0)->orderBy('subname')->get();
        $airports = Airport::where('handling_airport', 1)->orderBy('iata_code', 'asc')->get();
        $departments = Department::orderBy('name', 'asc')->get();
        $submodules = Module::orderBy('subname')->get();
        $users = User::orderBy('name')->whereIn('airport_id', $AuthEmployeeAirportIds)->get();
        // dd($departments->pluck('name')->toArray(),$airports->pluck('iata_code')->toArray());

        return view('pages.apps.log.index', compact('modules', 'users', 'submodules', 'airports', 'departments'));
    }

    public function LogData(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $query = UserActivity::latest()->with(['module', 'module.parent', 'module.parent.parent', 'module.parent.parent.parent', 'user'])->whereHas('user', function ($query) use ($AuthEmployeeAirportIds) {
            $query->whereIn('airport_id', $AuthEmployeeAirportIds);
        });

        // if ($request->has('module_id')) {
        //     $query->whereIn('module_id', $request->module_id);
        // }

        // if ($request->has('module_id') || $request->has('submodule_id')) {
        //     $query->where(function ($q) use ($request) {
        //         $allFilterIds = collect();

        //         if ($request->has('module_id')) {
        //             $mainModuleIds = (array)$request->module_id;

        //             $getAllChildren = function ($parentIds) use (&$getAllChildren) {
        //                 $children = Module::whereIn('parent_id', $parentIds)->pluck('id');
        //                 if ($children->isNotEmpty()) {
        //                     return $children->merge($getAllChildren($children));
        //                 }
        //                 return $children;
        //             };

        //             $allChildrenIds = $getAllChildren($mainModuleIds);
        //             $allFilterIds = $allFilterIds->merge($mainModuleIds)->merge($allChildrenIds);
        //         }

        //         if ($request->has('submodule_id')) {
        //             $subModuleIds = (array)$request->submodule_id;
        //             $allFilterIds = $allFilterIds->merge($subModuleIds);
        //         }

        //         $q->whereIn('module_id', $allFilterIds->unique()->toArray());
        //     });
        // }

        // if ($request->has('module_id') || $request->has('submodule_id')) {
        //     $query->where(function ($q) use ($request) {
        //         $filterIds = collect();

        //         // 1. Handle Main Module Filter
        //         if ($request->has('module_id')) {
        //             $mainIds = (array)$request->module_id;

        //             // Get all descendants recursively
        //             $getHierarchyIds = function ($parentIds) use (&$getHierarchyIds) {
        //                 $children = Module::whereIn('parent_id', $parentIds)->pluck('id');
        //                 return $children->merge(
        //                     $children->isNotEmpty() ? $getHierarchyIds($children) : collect()
        //                 );
        //             };

        //             $hierarchyIds = $getHierarchyIds($mainIds);
        //             $filterIds = $filterIds->merge($mainIds)->merge($hierarchyIds);
        //         }

        //         // 2. Handle Submodule Filter (EXACT matches only)
        //         if ($request->has('submodule_id')) {
        //             $submoduleIds = (array)$request->submodule_id;

        //             // Get only valid submodules (must have parent_id)
        //             $validSubmodules = Module::whereIn('id', $submoduleIds)
        //                 ->whereNotNull('parent_id')
        //                 ->pluck('id');

        //             $filterIds = $filterIds->merge($validSubmodules);
        //         }

        //         // Apply the final filter
        //         dd($filterIds);
        //         if ($filterIds->isNotEmpty()) {
        //             $q->whereIn('module_id', $filterIds->unique()->toArray());
        //         }
        //     });
        // }

        if ($request->has('module_id') || $request->has('submodule_id')) {
            $query->where(function ($q) use ($request) {
                $filterIds = collect();

                // Submodule Filter Logic
                if ($request->has('submodule_id')) {
                    $submoduleIds = (array)$request->submodule_id;

                    // Step 1: Get the requested submodules
                    $validSubmodules = Module::whereIn('id', $submoduleIds)
                        ->whereNotNull('parent_id')
                        ->get();

                    // Step 2: Extract the main module IDs from these submodules
                    $mainModuleIds = $validSubmodules->pluck('parent.id')->filter();

                    // Step 3: Get all descendants of these main modules
                    $getHierarchyIds = function ($parentIds) use (&$getHierarchyIds) {
                        $children = Module::whereIn('parent_id', $parentIds)->pluck('id');
                        return $children->merge(
                            $children->isNotEmpty() ? $getHierarchyIds($children) : collect()
                        );
                    };

                    $hierarchyIds = $getHierarchyIds($mainModuleIds);

                    // Step 4: Add the submodules, their main modules, and all descendants to the filter
                    $filterIds = $filterIds->merge($submoduleIds)
                        ->merge($mainModuleIds)
                        ->merge($hierarchyIds);
                }

                // Main Module Filter Logic
                if ($request->has('module_id')) {
                    $mainIds = (array)$request->module_id;

                    // Get all descendants recursively
                    $getHierarchyIds = function ($parentIds) use (&$getHierarchyIds) {
                        $children = Module::whereIn('parent_id', $parentIds)->pluck('id');
                        return $children->merge(
                            $children->isNotEmpty() ? $getHierarchyIds($children) : collect()
                        );
                    };

                    $hierarchyIds = $getHierarchyIds($mainIds);
                    $filterIds = $filterIds->merge($mainIds)->merge($hierarchyIds);
                }

                // Apply the final filter
                if ($filterIds->isNotEmpty()) {
                    $q->whereIn('module_id', $filterIds->unique()->toArray());
                }
            });
        }


        if ($request->has('user_id')) {
            $query->whereIn('user_id', $request->user_id);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('fromDate') && $request->filled('toDate')) {
            $query->whereDate('time', '>=', $request->fromDate)
                ->whereDate('time', '<=', $request->toDate);
        }


        $Logs = $query->get();

        $data = $Logs->map(function ($log) {
            $subModule = null;
            $mainModule = null;

            if ($log->module) {
                $current = $log->module;
                while ($current) {
                    if (!$current->parent) {
                        $mainModule = $current;
                        break;
                    }

                    if (!$current->parent->parent) {
                        $subModule = $current;
                        $mainModule = $current->parent;
                        break;
                    }

                    $current = $current->parent;
                }
            }


            $createdValue = json_decode($log->created_value, true);
            $updatedValue = json_decode($log->updated_value, true);
            $createdValueFormattedData = "";
            $updatedValueFormattedData = "";

            if (is_array($createdValue)) {
                foreach ($createdValue as $item) {
                    if (isset($item['key']) && isset($item['value'])) {
                        $key = str_replace('_', ' ', $item['key']);
                        $value = $item['value'];

                        if (is_bool($value)) {
                            $value = $value ? 'True' : 'False';
                        }

                        if ($value !== "" && $value !== null) {
                            if (preg_match('/^#([a-f0-9]{3}){1,2}$/i', $value)) {
                                $createdValueFormattedData .= strtoupper($key) . ": <div style='display: inline-block; width: 20px; height: 10px; background-color: " . $value . ";'></div><br>";
                            } else {
                                $createdValueFormattedData .= strtoupper($key) . ": " . $value . "<br>";
                            }
                        }
                    }
                }
            }

            if (is_array($updatedValue)) {
                foreach ($updatedValue as $item) {
                    if (isset($item['key']) && isset($item['value'])) {
                        $key = str_replace('_', ' ', $item['key']);
                        $value = $item['value'];


                        if (is_bool($value)) {
                            $value = $value ? 'True' : 'False';
                        }


                        if ($value !== "" && $value !== null) {
                            if (preg_match('/^#([a-f0-9]{3}){1,2}$/i', $value)) {

                                $updatedValueFormattedData .= strtoupper($key) . ": <div style='display: inline-block; width: 20px; height: 10px; background-color: " . $value . ";'></div><br>";
                            } else {

                                $updatedValueFormattedData .= strtoupper($key) . ": " . $value . "<br>";
                            }
                        }
                    }
                }
            }

            $action = '';

            if ($log->action == 'Created') {
                $action = '<span class="text-success">Created</span>';
            } else if ($log->action == 'Updated') {
                $action = '<span class="text-info">Updated</span>';
            } else if ($log->action == 'Deleted') {
                $action = '<span class="text-danger">Deleted</span>';
            }

            $user = User::find($log->user_id);

            $name = $log->name ? ucwords($log->name) : '-';
            $staffName = $log->staff_id ? ucwords(Employee::find($log->staff_id)?->name) : '';
            $airlineName = $log->airline_id ? ucwords(Airline::find($log->airline_id)?->name) : '';
            $moduleName =  $log->module_id ? ucwords(Module::find($log->module_id)?->name) : '';


            $detail = $name;
            if ($staffName && $staffName != '-') {
                $detail .= ', ' . $staffName;
            }
            if ($airlineName && $airlineName != '-') {
                $detail .= ', ' . $airlineName;
            }
            if ($moduleName && $moduleName != '-') {
                $detail .= ', ' . $moduleName;
            }

            return [
                'module' => $mainModule->subname ?? '-',
                'subModule' => $subModule->subname ?? '-',
                'detail' => '<div style="width: 200px; white-space: normal; word-wrap: break-word;">' . $detail . '</div>',

                'previous_value' => $updatedValueFormattedData
                    ? '<div style="width: 300px; white-space: normal; word-wrap: break-word;">' . $createdValueFormattedData . '</div>'
                    : '-',

                'new_value' => !empty($updatedValueFormattedData)
                    ? '<div style="width: 300px; white-space: normal; word-wrap: break-word;">' . $updatedValueFormattedData . '</div>'
                    : (!empty($createdValueFormattedData)
                        ? '<div style="width: 300px; white-space: normal; word-wrap: break-word;">' . $createdValueFormattedData . '</div>'
                        : '-'),


                'action' => $action,
                'user' => $user ?  ucwords($user->name) : "-",
                'time' => $log->time  ? Carbon::parse($log->time)->format('Y-m-d H:i') : '-',
            ];
        });

        return datatables()->of($data)
            ->addIndexColumn()
            ->rawColumns(['action', 'detail', 'previous_value', 'new_value'])
            ->make(true);
    }

    public function PageLogData(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $query = UserVisitActivity::latest()->with(['module', 'module.parent', 'module.parent.parent', 'module.parent.parent.parent'])->whereHas('user', function ($query) use ($AuthEmployeeAirportIds) {
            $query->whereIn('airport_id', $AuthEmployeeAirportIds);
        });

        if ($request->has('module_id')) {
            $query->where(function ($q) use ($request) {
                $filterIds = collect();

                // 1. Handle Main Module Filter
                if ($request->has('module_id')) {
                    $mainIds = (array)$request->module_id;

                    // Get all descendants recursively
                    $getHierarchyIds = function ($parentIds) use (&$getHierarchyIds) {
                        $children = Module::whereIn('parent_id', $parentIds)->pluck('id');
                        return $children->merge(
                            $children->isNotEmpty() ? $getHierarchyIds($children) : collect()
                        );
                    };

                    $hierarchyIds = $getHierarchyIds($mainIds);
                    $filterIds = $filterIds->merge($mainIds)->merge($hierarchyIds);
                }

                // // 2. Handle Submodule Filter (EXACT matches only)
                // if ($request->has('submodule_id')) {
                //     $submoduleIds = (array)$request->submodule_id;

                //     // Get only valid submodules (must have parent_id)
                //     $validSubmodules = Module::whereIn('id', $submoduleIds)
                //         ->whereNotNull('parent_id')
                //         ->pluck('id');

                //     $filterIds = $filterIds->merge($validSubmodules);
                // }

                // Apply the final filter
                if ($filterIds->isNotEmpty()) {
                    $q->whereIn('module_id', $filterIds->unique()->toArray());
                }
            });
        }


        if ($request->has('user_id')) {
            $query->whereIn('user_id', $request->user_id);
        }

        if ($request->has('department_id')) {
            $query->whereHas('user.employee', function ($q) use ($request) {
                return $q->whereIn('department_id', $request->department_id);
            });
        }

        if ($request->has('station_id')) {
            $query->whereHas('user.employee', function ($q) use ($request) {
                return $q->whereIn('airport_id', $request->station_id);
            });
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('fromDate') && $request->filled('toDate')) {
            $query->whereDate('date', '>=', $request->fromDate)
                ->whereDate('date', '<=', $request->toDate);
        }


        $Logs = $query->get();

        $data = $Logs->map(function ($log) {
            $mainModule = null;

            if ($log->module) {
                $current = $log->module;
                while ($current) {
                    if (!$current->parent) {
                        $mainModule = $current;
                        break;
                    }

                    if (!$current->parent->parent) {
                        $mainModule = $current->parent;
                        break;
                    }

                    $current = $current->parent;
                }
            }




            $action = '<span class="text-success">' . $log->action . '</span>';

            $user = User::find($log->user_id);


            $employee = $user != null ? Employee::where('user_id', $user->id)->with('airport')->first() : null;


            return [
                'name' => $employee && $employee->name ? ucwords($employee->name) : '-',
                'base' => $employee?->airport?->iata_code ?? '-',
                'module' => $mainModule->subname ? ucwords($mainModule->subname) : '-',
                'path' => $log->path ? '/' . $log->path : '-',
                'action' => $action,
                'user_role' => $user && $user->type ? ucwords($user->type) :  '-',
                'time' => $log->date  ? Carbon::parse($log->date)->format('Y-m-d H:i') : '-',
            ];
        });

        return datatables()->of($data)
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }
}
