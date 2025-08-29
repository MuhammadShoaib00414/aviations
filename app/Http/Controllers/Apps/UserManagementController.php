<?php

namespace App\Http\Controllers\Apps;

use App\DataTables\UsersDataTable;
use App\Http\Controllers\Controller;
use App\Models\HRM\Employee;
// use App\Models\Role;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password; // Add this at the top if not included
use Illuminate\Support\Facades\Mail;     // For sending email
use App\Mail\ResetPasswordEmail;
use App\Models\Admin\Airline;
use App\Models\Admin\Department;
use App\Models\BlockedIP;
use App\Models\Module;
use App\Models\UserActivity;
use App\Models\UserDevice;
use App\Models\UserVisitActivity;
use App\Services\EmployeePermissionService;
use Carbon\Carbon;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role as ModelsRole;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Stevebauman\Location\Facades\Location;

class UserManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(UsersDataTable $dataTable)
    {
        return $dataTable->render('pages.apps.user-management.users.list');
    }

    // public function userAdminList()
    // {
    //     $departments = Department::all();
    //     $roles = ModelsRole::all();
    //     $employees = Employee::with('staffcompany')
    //         ->with(['branch', 'department', 'designation', 'user'])
    //         ->get();

    //     $filteredRoles = $roles->filter(function ($role) {
    //         return !preg_match('/ [A-Za-z]+ [A-Za-z]+$/', $role->name);
    //     });

    //     return view('pages.apps.user-management.users.list', compact('employees', 'filteredRoles' , 'departments'));
    // }
    // public function userAdminList(Request $request)
    // {
    //     $departments = Cache::remember('departments', 60, function () {
    //         return Department::all();
    //     });

    //     $roles = Cache::remember('roles', 60, function () {
    //         return Role::all();
    //     });

    //     $filteredRoles = $roles->filter(function ($role) {
    //         return !preg_match('/ [A-Za-z]+ [A-Za-z]+$/', $role->name) && $role->name !== 'Super Admin';
    //     });

    //     // Query employees with filters
    //     $employees = Employee::with(['staffcompany:id,name', 'branch:id,name', 'department:id,name', 'designation:id,name', 'user:id,email,type,avatar,airport_id'])
    //         ->when($request->employee_first_name, function ($query, $firstName) {
    //             return $query->where('first_name', 'LIKE', "%$firstName%");
    //         })
    //         ->when($request->employee_last_name, function ($query, $lastName) {
    //             return $query->where('last_name', 'LIKE', "%$lastName%");
    //         })
    //         ->when($request->department, function ($query, $department) {
    //             return $query->where('department_id', $department);
    //         })
    //         ->when($request->employee_role, function ($query, $roleId) use ($roles) {
    //             $role = $roles->firstWhere('id', $roleId);
    //             if ($role) {
    //                 return $query->whereHas('user', function ($userQuery) use ($role) {
    //                     $userQuery->where('type', $role->name);
    //                 });
    //             }
    //         })
    //         ->select([
    //             'hrm_employees.id',
    //             'hrm_employees.first_name',
    //             'hrm_employees.last_name',
    //             'hrm_employees.gender',
    //             'hrm_employees.department_id',
    //             'hrm_employees.branch_id',
    //             'hrm_employees.designation_id',
    //             'hrm_employees.company_id',
    //             'hrm_employees.user_id' ,
    //             'hrm_employees.is_active',

    //         ])
    //         ->get();

    //     foreach ($employees as $employee) {
    //         // Default image logic based on avatar or gender
    //         if (isset($employee->user) && !empty($employee->user->avatar)) {
    //             $employee->profileImage = asset('uploads/avatar/' . $employee->user->avatar);
    //         } else {
    //             if ($employee->gender === 'Male') {
    //                 $employee->profileImage = asset('uploads/avatar/male.jpg');
    //             } elseif ($employee->gender === 'Female') {
    //                 $employee->profileImage = asset('uploads/avatar/female.jpg');
    //             } else {
    //                 $employee->profileImage = asset('uploads/avatar/male.jpg'); // Default image
    //             }
    //         }
    //     }


    //     return view('pages.apps.user-management.users.list', compact('employees', 'filteredRoles', 'departments'));
    // }

    public function userAdminList(Request $request)
    {
        //        $departments = Cache::remember('departments', 60, function () {
        //            return Department::all();
        //        });
        //
        //        $roles = Cache::remember('roles', 60, function () {
        //            return Role::select('id', 'name')->get();
        //        });
        //
        //        $filteredRoles = $roles->filter(function ($role) {
        //            return !preg_match('/ [A-Za-z]+ [A-Za-z]+$/', $role->name) && $role->name !== 'Super Admin';
        //        });
        //
        //        // Query employees with filters
        //        $employees = Employee::select('id', 'first_name', 'last_name', 'email', 'airport_id', 'department_id','designation_id', 'gender', 'user_id','is_active')
        //            ->with(['department:id,name', 'position:id,name', 'user:id,type,avatar,airport_id'])
        //            ->when($request->employee_first_name, function ($query, $firstName) {
        //                return $query->where('first_name', 'LIKE', "%$firstName%");
        //            })
        //            ->when($request->employee_last_name, function ($query, $lastName) {
        //                return $query->where('last_name', 'LIKE', "%$lastName%");
        //            })
        //            ->when($request->department, function ($query, $department) {
        //                return $query->where('department_id', $department);
        //            })
        //            ->when($request->employee_role, function ($query, $roleId) use ($roles) {
        //                $role = $roles->firstWhere('id', $roleId);
        //                if ($role) {
        //                    return $query->whereHas('user', function ($userQuery) use ($role) {
        //                        $userQuery->where('type', $role->name);
        //                    });
        //                }
        //            })
        //
        //            ->get();
        //        foreach ($employees as $employee) {
        //            // Default image logic based on avatar or gender
        //            if (isset($employee->user) && !empty($employee->user->avatar)) {
        //                $employee->profileImage = asset('uploads/avatar/' . $employee->user->avatar);
        //            } else {
        //                if ($employee->gender === 'Male') {
        //                    $employee->profileImage = asset('uploads/avatar/male.jpg');
        //                } elseif ($employee->gender === 'Female') {
        //                    $employee->profileImage = asset('uploads/avatar/female.jpg');
        //                } else {
        //                    $employee->profileImage = asset('uploads/avatar/male.jpg'); // Default image
        //                }
        //            }
        //
        ////            dd($employee);
        //        }

        //        dd($employees);

        // Save User Page Activity
        $module = Module::where('name', 'User Admin')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $departments = Department::where('deleted_at', null)->orderBy('name', 'asc')->get();
        $filteredRoles = Role::select('id', 'name')->orderBy('name', 'asc')->whereNotNull('role_level');

        $user = Auth::user();
        $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();
        if (!$isSystemAdmin) {
            $filteredRoles->where('name', '!=', 'System Admin');
        }

        $filteredRoles = $filteredRoles->get();

        // Pre-filter roles once before passing to view


        // Build efficient query with eager loading

        // $query = Employee::where('deleted_at', null)->select('id', 'first_name', 'last_name', 'email', 'airport_id', 'department_id', 'designation_id', 'gender', 'user_id', 'is_active')
        //     ->with([
        //         'department:id,name',
        //         'position:id,name',
        //         'user:id,type,avatar,airport_id'
        //     ]);

        // // Apply filters conditionally
        // if ($request->filled('employee_first_name')) {
        //     $query->where('first_name', 'LIKE', '%' . $request->employee_first_name . '%');
        // }

        // if ($request->filled('employee_last_name')) {
        //     $query->where('last_name', 'LIKE', '%' . $request->employee_last_name . '%');
        // }

        // if ($request->filled('department')) {
        //     $query->where('department_id', $request->department);
        // }

        // if ($request->filled('employee_role')) {
        //     $roleId = $request->employee_role;
        //     $role = $roles->firstWhere('id', $roleId);
        //     if ($role) {
        //         $query->whereHas('user', function ($userQuery) use ($role) {
        //             $userQuery->where('type', $role->name);
        //         });
        //     }
        // }



        return view('pages.apps.user-management.users.list', compact('filteredRoles', 'departments'));
    }

    public function userAdminData(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $query = Employee::where('deleted_at', null)->select('id', 'first_name', 'last_name', 'email', 'airport_id', 'department_id', 'designation_id', 'gender', 'user_id', 'is_active')
           ->whereIn('airport_id',$AuthEmployeeAirportIds)
            ->with([
                'department:id,name',
                'position:id,name',
                'user:id,type,avatar,airport_id',
                'airport:id,iata_code',

            ]);

        if ($request->filled('employee_first_name')) {
            $query->where('first_name', 'LIKE', '%' . $request->employee_first_name . '%');
        }

        if ($request->filled('employee_last_name')) {
            $query->where('last_name', 'LIKE', '%' . $request->employee_last_name . '%');
        }

        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        if ($request->filled('employee_role')) {

            $role = Role::find($request->employee_role);

            $query->whereHas('user', function ($q) use ($role) {
                $q->where('type', $role->name);
            });
        }

        $employees = $query->get();

        // Define image paths once
        $maleDefaultImage = asset('uploads/avatar/male.jpg');
        $femaleDefaultImage = asset('uploads/avatar/female.jpg');
        $avatarPath = 'uploads/avatar/';

        // Process employee profile images
        // foreach ($employees as $employee) {
        //     if (isset($employee->user) && !empty($employee->user->avatar)) {
        //         $employee->profileImage = asset($avatarPath . $employee->user->avatar);
        //     } else {
        //         $employee->profileImage = ($employee->gender === 'Female')
        //             ? $femaleDefaultImage
        //             : $maleDefaultImage;
        //     }
        // }

        $data = $employees->map(function ($employee) use ($maleDefaultImage, $femaleDefaultImage, $avatarPath) {

            if (isset($employee->user) && !empty($employee->user->avatar)) {
                $employee->profileImage = asset($avatarPath . $employee->user->avatar);
            } else {
                $employee->profileImage = ($employee->gender != null && $employee->gender === 'Female')
                    ? $femaleDefaultImage
                    : $maleDefaultImage;
            }

            $status = '';
            if ($employee->is_active == 1) {
                $status = '<span class="badge badge-light-success">Activated</span>';
            } else {
                $status = '<span class="badge badge-light-danger">Deactivated</span>';
            }


            return [
                'profile' => '<span class="theme-avtar">
                                <img id="blah" width="35" height="h-35px" class="rounded-circle" src="' . $employee->profileImage . '"
                                    loading="lazy" />
                            </span>',
                'first_name' => '<a href="' . route('hr.profile.user', ['id' => Crypt::encrypt($employee->id)]) . '"
                                target="_blank">' . $employee->first_name . '</a>',
                'last_name' =>  '<a href="' . route('hr.profile.user', ['id' => Crypt::encrypt($employee->id)]) . '"
                                target="_blank">' . $employee->last_name . '</a>',
                'email' =>  $employee->email,
                'base' => $employee->airport?->iata_code ?? '',
                'user_role' => $employee->user->type ?? '',
                'department' => $employee->department ? $employee->department->name : '-',
                'position' => $employee->position ? $employee->position->name : '-',
                'status' => $status,
                'action' => '<div class="d-flex justify-content-center align-items-center">
                                <select name="user_actions" class="input rounded w-150px h-25px user-actions-select"
                                    id="user_actions_' . $employee->id . '" data-id="' . $employee->id . '"
                                    data-user-id="' . $employee?->user?->id . '">
                                    <option value="">Select an action</option>
                                    <option value="Delete staff">Delete staff</option>
//                                    <option value="Bypass Proxy">Bypass Proxy</option>
                                    <option value="Permanent delete staff">Permanent delete staff</option>
                                    <option value="Activate staff">Activate staff</option>
                                    <option value="Reset password">Reset password</option>
                                    <option value="Forget device">Forget device</option>
                                    <option value="Delete session">Delete session</option>
                                    <option value="Block IP">Block IP</option>
                                    <option value="View Logs">View Logs</option>
                                    <option value="View Demographics">View Demographics</option>
                                </select>

                                <a target="_blank" href="' . route("permissions.assign", ['id' => $employee->id, 'user_id' => $employee->user->id ?? 0]) . '"
                                    class="submitButton submitButton-green py-2 h-25px w-150px">
                                    Assign Permission
                                </a>
                            </div>',
            ];
        });

        return datatables()->of($data)
            ->rawColumns(['profile', 'first_name', 'last_name', 'status', 'action'])
            ->make(true);
    }

    public function assignPermission($id, $user_id, Request $request)
    {

        $employeeId = $id;
        $employee = Employee::select(['id', 'report_id', 'name', 'first_name', 'last_name', 'user_id', 'airport_id', 'department_id', 'gender', 'designation_id', 'email'])
            ->with([
                'user:id,type,avatar',
                'department:id,name',
                'position:id,name',
                'airport:id,iata_code',
            ])
            ->findOrFail($employeeId);

        // Save User Page Activity
        $module = Module::where('name', 'User Admin')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'Edit',
            'ipAddress' => $request->ip(),
            'path' => 'assign-permissions/' . ($employee != null ? $employee->name : ''),
        ]);

        $reportToPositionId = $employee->report_id;
        $employeesReportingTo = Employee::where('designation_id', $reportToPositionId)->where('airport_id', $employee->airport_id)->select(
            'id',
            'user_id',
            'name',
            'designation_id',
            'email',
            'airport_id'
        )->first();

        $filteredRoles = Role::select('id', 'name')->orderBy('name', 'asc')->whereNotNull('role_level');

        $user = Auth::user();
        $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();
        if (!$isSystemAdmin) {
            $filteredRoles->where('name', '!=', 'System Admin');
        }

        $filteredRoles = $filteredRoles->get();


        return view('pages.apps.user-management.users.permission', compact('employeesReportingTo', 'filteredRoles', 'employeeId', 'employee'));
    }

    public function assignPermissionData(Request $request)
    {

        $employeeId = $request->employee_id;
        $employee = Employee::select(['id', 'first_name', 'last_name', 'user_id', 'airport_id', 'department_id', 'designation_id',])
            ->with([
                'user:id,type',
                'department:id,name',
                'position:id,name',
                'airport:id,iata_code',
            ])
            ->findOrFail($employeeId);
        $user = $employee->user;

        $RoleByType = Role::where('name', $employee->user->type)->first();

        $roleId = $RoleByType->id;
        $baseRole = Role::find($roleId);

        $customRoleName = $baseRole->name . ' ' . $employee->first_name . ' ' . $employee->last_name;
        $customRole = Role::where('name', $customRoleName)->first();

        $role_has_permissions = [];
        if ($customRole) {
            $role_has_permissions = DB::table('role_has_permissions')
                ->where('role_id', $customRole->id)
                ->pluck('permission_id')
                ->toArray();
        } else {
            $role_has_permissions = DB::table('role_has_permissions')
                ->where('role_id', $baseRole->id)
                ->pluck('permission_id')
                ->toArray();
        }

        $modules = Module::with('childModules')->where('parent_id', 0)->get();
        $permissionsByModule = [];

        foreach ($modules as $module) {
            if (!$module->permission) {
                continue;
            }
            $moduleRow = [
                "name"          => $module->subname,
                "permission_id" => $module->permission ? $module->permission->id : "",
                "row_span"      => 0,
            ];

            $childrenLinks = [];
            foreach ($module->childModules as $child) {
                $subLinks = [];
                $childRowSpan = 0;
                $subLinks1 = [];
                if ($child->childModules->isNotEmpty()) {
                    foreach ($child->childModules as $child1) {
                        $subLinks1 = [];
                        $child1RowSpan = 0;

                        if ($child1->childModules->isNotEmpty()) {
                            foreach ($child1->childModules as $child2) {
                                $permissions = [];
                                foreach ($child2->permissions as $permission) {
                                    if (!$permission) {
                                        continue;
                                    }
                                    if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
                                        $permissions[] = [
                                            'permission_id' => $permission->id,
                                            'name'          => $matches[1],
                                        ];
                                    }
                                }
                                if (!$child2->permission) {
                                    continue;
                                }
                                $subLinks1[] = [
                                    "name"          => $child2->subname,
                                    "permission_id" => $child2->permission ? $child2->permission->id : "",
                                    "children"      => $permissions,
                                    "row_span"      => 1,
                                ];
                                $child1RowSpan += 1;
                            }
                        } else {
                            $permissions = [];
                            foreach ($child1->permissions as $permission) {
                                if (!$permission) {
                                    continue;
                                }
                                if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
                                    $permissions[] = [
                                        'permission_id' => $permission->id,
                                        'name'          => $matches[1],
                                    ];
                                }
                            }

                            $subLinks1[] = [
                                "name"          => "",
                                "permission_id" => "",
                                "children"      => $permissions,
                                "row_span"      => 1,
                            ];
                            $child1RowSpan += 1;
                        }
                        if (!$child1->permission) {
                            continue;
                        }
                        $subLinks[] = [
                            "name"          => $child1->subname,
                            "permission_id" => $child1->permission ? $child1->permission->id : "",
                            "children"      => $subLinks1,
                            "row_span"      => $child1RowSpan,
                        ];
                        $childRowSpan += $child1RowSpan;
                    }
                } else {
                    $permissions = [];
                    foreach ($child->permissions as $permission) {
                        if (!$permission) {
                            continue;
                        }
                        if (preg_match('/\b(Create|View|Delete|Edit)\b$/', $permission->name, $matches)) {
                            $permissions[] = [
                                'permission_id' => $permission->id,
                                'name'          => $matches[1],
                            ];
                        }
                    }

                    $subLinks1[] = [
                        "name"          => "",
                        "permission_id" => "",
                        "children"      => $permissions,
                        "row_span"      => 1,
                    ];

                    $subLinks[] = [
                        "name"          => "",
                        "permission_id" => "",
                        "children"      => $subLinks1,
                        "row_span"      => 1,
                    ];

                    $childRowSpan = 1;
                }
                if (!$child->permission) {
                    continue;
                }
                $childrenLinks[] = [
                    "name"          => $child->subname,
                    "permission_id" => $child->permission ? $child->permission->id : "",
                    "children"      => $subLinks,
                    "row_span"      => $childRowSpan,
                ];
                $moduleRow['row_span'] += $childRowSpan;
            }

            $moduleRow['children'] = $childrenLinks;
            $permissionsByModule[] = $moduleRow;
        }

        return response()->json([
            'success' => true,
            'permissionsByModule' => $permissionsByModule,
            'role_has_permissions' => $role_has_permissions,
        ]);
    }



    public function getRolePermissions(Request $request)
    {
        $roleId = $request->role_id;
        $employeeId = $request->employee_id;

        $employee = Employee::with('user')->find($employeeId);
        $user = $employee->user;

        $baseRole = Role::find($roleId);

        $customRoleName = $baseRole->name . ' ' . $employee->first_name . ' ' . $employee->last_name;
        $customRole = Role::where('name', $customRoleName)->first();

        $role_has_permissions = [];
        if ($customRole) {
            $role_has_permissions = DB::table('role_has_permissions')
                ->where('role_id', $customRole->id)
                ->pluck('permission_id')
                ->toArray();
        } else {
            $role_has_permissions = DB::table('role_has_permissions')
                ->where('role_id', $baseRole->id)
                ->pluck('permission_id')
                ->toArray();
        }

        $modules = Module::with('childModules')->where('parent_id', 0)->get();
        $permissionsByModule = [];

        foreach ($modules as $module) {
            if (!$module->permission) {
                continue;
            }
            $moduleRow = [
                "name"          => $module->subname,
                "permission_id" => $module->permission ? $module->permission->id : "",
                "row_span"      => 0,
            ];

            $childrenLinks = [];
            foreach ($module->childModules as $child) {
                $subLinks = [];
                $childRowSpan = 0;
                $subLinks1 = [];
                if ($child->childModules->isNotEmpty()) {
                    foreach ($child->childModules as $child1) {
                        $subLinks1 = [];
                        $child1RowSpan = 0;

                        if ($child1->childModules->isNotEmpty()) {
                            foreach ($child1->childModules as $child2) {
                                $permissions = [];
                                foreach ($child2->permissions as $permission) {
                                    if (!$permission) {
                                        continue;
                                    }
                                    if (preg_match('/\b(Create|View|Delete|Edit|Export)\b$/', $permission->name, $matches)) {
                                        $permissions[] = [
                                            'permission_id' => $permission->id,
                                            'name'          => $matches[1],
                                        ];
                                    }
                                }
                                if (!$child2->permission) {
                                    continue;
                                }
                                $subLinks1[] = [
                                    "name"          => $child2->subname,
                                    "permission_id" => $child2->permission ? $child2->permission->id : "",
                                    "children"      => $permissions,
                                    "row_span"      => 1,
                                ];
                                $child1RowSpan += 1;
                            }
                        } else {
                            $permissions = [];
                            foreach ($child1->permissions as $permission) {
                                if (!$permission) {
                                    continue;
                                }
                                if (preg_match('/\b(Create|View|Delete|Edit|Export)\b$/', $permission->name, $matches)) {
                                    $permissions[] = [
                                        'permission_id' => $permission->id,
                                        'name'          => $matches[1],
                                    ];
                                }
                            }

                            $subLinks1[] = [
                                "name"          => "",
                                "permission_id" => "",
                                "children"      => $permissions,
                                "row_span"      => 1,
                            ];
                            $child1RowSpan += 1;
                        }
                        if (!$child1->permission) {
                            continue;
                        }
                        $subLinks[] = [
                            "name"          => $child1->subname,
                            "permission_id" => $child1->permission ? $child1->permission->id : "",
                            "children"      => $subLinks1,
                            "row_span"      => $child1RowSpan,
                        ];
                        $childRowSpan += $child1RowSpan;
                    }
                } else {
                    $permissions = [];
                    foreach ($child->permissions as $permission) {
                        if (!$permission) {
                            continue;
                        }
                        if (preg_match('/\b(Create|View|Delete|Edit|Export)\b$/', $permission->name, $matches)) {
                            $permissions[] = [
                                'permission_id' => $permission->id,
                                'name'          => $matches[1],
                            ];
                        }
                    }

                    $subLinks1[] = [
                        "name"          => "",
                        "permission_id" => "",
                        "children"      => $permissions,
                        "row_span"      => 1,
                    ];

                    $subLinks[] = [
                        "name"          => "",
                        "permission_id" => "",
                        "children"      => $subLinks1,
                        "row_span"      => 1,
                    ];

                    $childRowSpan = 1;
                }
                if (!$child->permission) {
                    continue;
                }
                $childrenLinks[] = [
                    "name"          => $child->subname,
                    "permission_id" => $child->permission ? $child->permission->id : "",
                    "children"      => $subLinks,
                    "row_span"      => $childRowSpan,
                ];
                $moduleRow['row_span'] += $childRowSpan;
            }

            $moduleRow['children'] = $childrenLinks;
            $permissionsByModule[] = $moduleRow;
        }



        return response()->json([
            'success' => true,
            'permissionsByModule' => $permissionsByModule,
            'role_has_permissions' => $role_has_permissions,
        ]);
    }

    public function updateUserType(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $roleId = $request->input('privilege');
        $permissions = $request->input('permissions', []);

        // Ensure permissions are valid
        $permissions = array_filter($permissions, function ($permission) {
            return is_numeric($permission) && Permission::find($permission);
        });
        $permissions = $permissions ?: []; // Default to empty array

        // Validate role
        if (!$roleId) {
            Flasher::addError('No valid role selected.');
            return response()->json(['success' => false, 'flash' => true]);
        }

        $role = Role::find($roleId);
        if (!$role) {
            Flasher::addError('Invalid role selected.');
            return response()->json(['success' => false, 'flash' => true]);
        }

        // Check if permissions have changed
        $currentPermissions = $role->permissions->pluck('id')->toArray();
        $permissionsChanged = !empty(array_diff($permissions, $currentPermissions)) ||
            !empty(array_diff($currentPermissions, $permissions));

        if (!$permissionsChanged) {
            $user = $employee->user;
            $user->type = $role->name;
            $user->syncRoles([$role->name]);
            $user->save();

            Flasher::addSuccess('Existing role assigned');
            return response()->json(['success' => true, 'flash' => true]);
        }
        // Create a new dynamic role if permissions changed
        $dynamicRoleName = $role->name . ' ' . $employee->first_name . ' ' . $employee->last_name;
        $newRole = Role::firstOrCreate(['name' => $dynamicRoleName]);
        // Use only the new permissions instead of merging with current permissions
        $newRole->syncPermissions($permissions);
        $user = $employee->user;
        $user->roles()->detach();
        $user->type = $role->name;
        $user->syncRoles([$newRole->name]);
        $user->save();

        Flasher::addSuccess('New role created and assigned');
        return response()->json([
            'success' => true,
            'flash' => true,
            'role' => $role->name,
            'permissions' => $permissions,
        ]);
    }

    // public function updateUserPermission(Request $request, $id)
    // {
    //     $employee = Employee::findOrFail($id);
    //     $currentRole = Role::find($request->RoleID);
    //     $dynamicRoleName = $currentRole->name . ' ' . $employee->first_name . ' ' . $employee->last_name;
    //     $newRole = Role::firstOrCreate(['name' => $dynamicRoleName]);

    //     if (!$currentRole) {
    //         Flasher::addError('User has no role assigned.');
    //         return response()->json(['success' => false, 'flash' => true]);
    //     }

    //     $permissions = $request->input('permissions', []);


    //     $validPermissions = array_filter($permissions, function ($permission) {
    //         return is_numeric($permission) && Permission::find($permission);
    //     });


    //     $newRole->syncPermissions($validPermissions);
    //     $user = $employee->user;
    //     $user->type = $currentRole->name;
    //     $user->syncRoles([$newRole->name]);
    //     $user->save();
    //     Flasher::addSuccess('Permissions updated');
    //     return response()->json([
    //         'success' => true,
    //         'flasher' => Flasher::render(),
    //         'role' => $currentRole->name,
    //         'permissions' => $validPermissions,
    //     ]);
    // }

    public function updateUserPermission(Request $request, $id)
    {
        // Start transaction for atomic operations
        DB::beginTransaction();

        try {
            $employee = Employee::with('user')->findOrFail($id);
            $currentRole = Role::findOrFail($request->RoleID);

            // Check if user exists
            if (!$employee->user) {
                throw new \Exception("User not found for this employee");
            }

            $dynamicRoleName = $currentRole->name . ' ' . $employee->first_name . ' ' . $employee->last_name;

            // More efficient role handling
            $newRole = Role::firstOrCreate(
                ['name' => $dynamicRoleName],
            );

            $permissionIds = $request->input('permissions', []);

            // Validate all permissions in single query
            $validPermissions = Permission::whereIn('id', $permissionIds)->get();

            // Sync permissions
            $newRole->syncPermissions($validPermissions);

            // Update user
            $employee->user->type = $currentRole->name;
            $employee->user->syncRoles([$newRole->name]);
            $employee->user->save();

            DB::commit();

            Flasher::addSuccess('Permissions updated');
            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
                'role' => $currentRole->name,
                'permissions' => $validPermissions,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Flasher::addError('Error updating permissions: ' . $e->getMessage());
            return response()->json(['success' => false, 'flash' => Flasher::render()]);
        }
    }

    public function updateRoleAndPermission(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $roleId = $request->input('privilege');
        $permissionIds = $request->input('permissions', []);

        // Ensure permissions are valid
        // $permissions = array_filter($permissions, function ($permission) {
        //     return is_numeric($permission) && Permission::find($permission);
        // });

        $permissions = Permission::whereIn('id', $permissionIds)->get();

        $permissions = $permissions ?: []; // Default to empty array

        // Validate role
        if (!$roleId) {
            Flasher::addError('No valid role selected.');
            return response()->json(['success' => false, 'flasher' => Flasher::render(),]);
        }

        $role = Role::find($roleId);
        if (!$role) {
            Flasher::addError('Invalid role selected.');
            return response()->json(['success' => false, 'flasher' => Flasher::render(),]);
        }

        // Check if permissions have changed
        $newPermissionIds = $permissions->pluck('id')->toArray();
        $currentPermissions = $role->permissions->pluck('id')->toArray();
        // dd($currentPermissions);
        $permissionsChanged = !empty(array_diff($newPermissionIds, $currentPermissions)) ||
            !empty(array_diff($currentPermissions, $newPermissionIds));

        if (!$permissionsChanged) {
            $user = $employee->user;
            $user->type = $role->name;
            $user->syncRoles([$role->name]);
            $user->save();

            Flasher::addSuccess('Existing role assigned');
            return response()->json(['success' => true, 'flasher' => Flasher::render(),]);
        }
        // Create a new dynamic role if permissions changed
        $dynamicRoleName = $role->name . ' ' . $employee->first_name . ' ' . $employee->last_name;
        $newRole = Role::firstOrCreate(['name' => $dynamicRoleName]);
        // Use only the new permissions instead of merging with current permissions
        $newRole->syncPermissions($permissions);
        $user = $employee->user;
        $user->type = $role->name;
        $user->syncRoles([$newRole->name]);
        $user->save();

        Flasher::addSuccess('New role created and assigned');
        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(),
            'role' => $role->name,
            'permissions' => $permissions,
        ]);
    }

    public function handleUserAction(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $selectedAction = $request->input('user_actions');
        // dd($selectedAction);

        if (!$selectedAction) {
            Flasher::addError('No action selected.');
            return response()->json(['success' => false, 'flash' => Flasher::render()]);
        }

        return $this->handleSpecialActions($employee, $selectedAction, $request);
    }





    private function handleSpecialActions($employee, $action, $request)
    {
        //        dd($action);
        if ($action === 'Reset password') {
            try {
                $email = $employee->email ?? null;
                Flasher::addSuccess('Password reset email sent');
                $this->sendResetPasswordEmail($email);
            } catch (\Exception $e) {
                Flasher::addError($e->getMessage());
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        } elseif ($action === 'Delete session') {
            try {
                $user_id = $employee->user_id ?? null;
                $this->deleteUserSessions($user_id, $request);
                Flasher::addSuccess('User logged out from all sessions');
            } catch (\Exception $e) {
                Flasher::addError($e->getMessage());
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        } elseif ($action === 'Block IP') {
            $this->blockUserIp($employee, $request);
            Flasher::addSuccess('User IP blocked');
        } elseif ($action === 'Delete staff') {
            $employee->is_active = 0;
            $employee->save();
            Flasher::addSuccess('Employee deactivated');
        } elseif ($action === 'Activate staff') {
            $employee->is_active = 1;
            $employee->save();
            Flasher::addSuccess('Employee activated');
        } elseif ($action === 'Permanent delete staff') {
            $employee->delete();
            Flasher::addSuccess('Employee permanently deleted.');
        } elseif ($action === 'Bypass Proxy') {
            $employee->bypass_proxy = 1;
            $employee->save();
            Flasher::addSuccess('Bypass Proxy activated');
        } elseif ($action === 'Forget device') {
            $userDevices = UserDevice::where('user_id', $employee->user_id)->get();

            foreach ($userDevices as $device) {
                $device->delete();
            }
            Flasher::addSuccess('User devices forgotten');
        }

        return response()->json(['success' => true, 'flash' => true]);
    }

    private function sendResetPasswordEmail($email)
    {
        if (!$email) {
            throw new \Exception('Email not found for the user.');
        }

        $name = optional(User::where('email', $email)->first())->name ?? 'User';
        Mail::send('email.password_reset', [
            'name' => $name,
            'resetUrl' => route('password.reset.form', ['email' => $email]) // adjust your route as needed
        ], function ($message) use ($email) {
            $message->to($email)->subject('Reset Your Password');
        });
    }




    public function showLoginMap()
    {
        $thirtyMinutesAgo = now()->subMinutes(30);

        $loginLocations = DB::table('user_logs as l1')
            ->join('users', 'l1.user_id', '=', 'users.id')
            ->select(
                'l1.latitude',
                'l1.longitude',
                'l1.created_at',
                'l1.event',
                'users.name as user_name',
                DB::raw('(
                    SELECT event
                    FROM user_logs as l2
                    WHERE l2.user_id = l1.user_id
                    ORDER BY l2.created_at DESC
                    LIMIT 1
                ) as last_event')
            )
            ->whereNotNull('l1.latitude')
            ->whereNotNull('l1.longitude')
            ->where(function ($query) use ($thirtyMinutesAgo) {
                $query->where('l1.event', '=', 'login')
                    ->orWhere(function ($q) use ($thirtyMinutesAgo) {
                        $q->where('l1.event', '=', 'logout')
                            ->where('l1.created_at', '>=', $thirtyMinutesAgo);
                    });
            })
            ->get();

        //        dd($loginLocations);

        return view('login-map', compact('loginLocations'));
    }


    public function deleteUserSessions($user_id, $request)
    {
        // Find all sessions in DB
        if ($user_id) {
            DB::table('sessions')->where('user_id', $user_id)->delete();

            //            $ip = request()->ip();
            //
            //
            //            $location = Location::get($ip);
            //
            //            DB::table('user_logs')->insert([
            //                'user_id' => $user_id,
            //                'event' => 'logout',  // Make sure this is exactly 'logout'
            //                'ip_address' => $ip,
            //                'latitude' => $location ? $location->latitude : null,
            //                'longitude' => $location ? $location->longitude : null,
            //                'city' => $location ? $location->cityName : null,
            //                'country' => $location ? $location->countryName : null,
            //                'created_at' => now()
            //            ]);

            return true;
        }
    }

    //    private function deleteUserSessions($employee)
    //    {
    //        $user = $employee->user;
    //
    //        if ($user) {
    //            // Delete only sessions belonging to the specific user
    //            DB::table('sessions')->where('user_id', $user->id)->delete();
    //
    //            return true;
    //        }
    //
    //        throw new \Exception("User not found.");
    //    }

    private function blockUserIp($employee, $request)
    {
        $ipAddress = $request->ip(); // Fetch current IP address (you can adjust if needed)

        // Check if the IP is already blocked
        if (BlockedIP::where('ip_address', $ipAddress)->exists()) {
            throw new \Exception("This IP is already blocked.");
        }

        // Save the IP to the database
        BlockedIP::create([
            'user_id' => $employee->user->id,
            'ip_address' => $ipAddress
        ]);
        return true;
    }


    public function showUserLogs($id)
    {
        $logs = DB::table('user_logs as l')
            ->join('users as u', 'l.user_id', '=', 'u.id')
            ->select(
                'l.*',
                'u.name as user_name'
            )
            ->where('l.user_id', $id)
            ->orderBy('l.created_at', 'desc')
            ->get();

        $modules = Module::where('parent_id', 0)->orderBy('subname')->get();
        $submodules = Module::orderBy('subname')->get();

        return view('pages.user-logs', compact('logs', 'modules', 'submodules', 'id'));
    }

    public function LogData(Request $request)
    {

        $query = UserActivity::where('user_id', $request->user_id)->latest()->with(['module', 'module.parent', 'module.parent.parent', 'module.parent.parent.parent']);



        if ($request->has('module_id') || $request->has('submodule_id')) {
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

                // 2. Handle Submodule Filter (EXACT matches only)
                if ($request->has('submodule_id')) {
                    $submoduleIds = (array)$request->submodule_id;

                    // Get only valid submodules (must have parent_id)
                    $validSubmodules = Module::whereIn('id', $submoduleIds)
                        ->whereNotNull('parent_id')
                        ->pluck('id');

                    $filterIds = $filterIds->merge($validSubmodules);
                }

                // Apply the final filter
                if ($filterIds->isNotEmpty()) {
                    $q->whereIn('module_id', $filterIds->unique()->toArray());
                }
            });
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
        $query = UserVisitActivity::where('user_id', $request->user_id)->latest()->with(['module', 'module.parent', 'module.parent.parent', 'module.parent.parent.parent']);

        if ($request->has('module_id')) {
            $query->where(function ($q) use ($request) {
                $filterIds = collect();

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

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('pages.apps.user-management.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }

    public function profile()
    {
        $user = auth()->user();
        return view('pages.apps.user-management.profile', compact('user'));
    }
}
