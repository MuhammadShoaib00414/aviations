<?php

namespace App\Http\Controllers\HRM;

use File;
use Carbon\Carbon;
use App\Models\NOC;
use App\Models\User;
use App\Models\Branch;
use App\Mail\UserCreate;
use App\Models\HRM\Plan;
use App\Models\Position;
use App\Models\HRM\Asset;
use App\Models\HRM\Leave;
use App\Models\HRM\Shift;
use App\Models\Department;
use App\Models\HRM\Roster;
use App\Models\Designation;
use App\Models\HRM\Airline;
use App\Models\HRM\Company;
use App\Models\HRM\PaySlip;
use App\Models\HRM\Service;
use App\Models\HRM\Setting;
use App\Models\HRM\Utility;
use App\Models\LoginDetail;
use App\Models\Termination;
use App\Imports\StaffImport;
use App\Models\HRM\Contract;
use App\Models\HRM\Document;
use App\Models\HRM\Employee;
use App\Models\StaffAirport;
use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use App\Models\HRM\Condition;
use App\Models\HRM\LeaveType;
use App\Models\JoiningLetter;
use App\Models\LeaveApproval;
use App\Models\Admin\Aircraft;
use App\Models\EmployeeOffDay;
use App\Models\HRM\Attendance;
use App\Models\HRM\StaffBreak;
use Illuminate\Validation\Rule;
use App\Exports\EmployeesExport;
use App\Imports\EmployeesImport;
use App\Mail\NewUserAccountMail;
use App\Models\Admin\ReadAndSign;
use App\Models\HRM\AttachLicense;
use Illuminate\Support\Facades\DB;
use App\Models\ClientConfiguration;
use App\Models\HRM\StaffAirlineSla;
use Flasher\Laravel\Facade\Flasher;
use App\Http\Controllers\Controller;
use App\Models\HRM\EmployeeDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Admin\LicenseApproval;
use App\Models\ExperienceCertificate;
use Illuminate\Support\Facades\Crypt;
use App\Models\Admin\AirlineSlaService;
use App\Models\HRM\Leave as LocalLeave;
use App\Models\HRM\RosterServiceClient;
use App\Models\HRM\AttachLicenseHistory;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Models\HRM\EmployeeNotAvailability;
use App\Models\Admin\ClientAirportAirlineMapping;
use App\Http\Controllers\StaffModulePermissionController;
use App\Models\EmployeeAvailability;
use App\Models\Gender;
use App\Models\Module;
use App\Models\RosterServiceEvent;
use App\Services\EmployeePermissionService;
use Exception;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class StaffController extends Controller
{

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {
        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        if (Auth::user()->type == 'employee') {
            $employees = Employee::with('staffcompany', 'gender')->where('user_id', '=', Auth::user()->id)->get();
            $airports = Airport::where('handling_airport', 1)->whereIn('id', $AuthEmployeeAirportIds)->pluck('iata_code', 'id');
            $departments = Department::get()->pluck('abbr', 'id');
        } else {
            $employees = Employee::with('staffcompany')->with(['branch', 'department', 'designation', 'user', 'gender'])->get();
            $airports = Airport::where('handling_airport', 1)
                ->orWhere('handling_airport', 2)
                ->whereIn('id', $AuthEmployeeAirportIds)->pluck('iata_code', 'id');
            $departments = Department::get()->pluck('abbr', 'id');
        }

        $module = Module::where('name', 'Staff List')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $authUser = Auth::user()->load([
            'role:id,name,role_level',
            'employee:id,user_id,first_name,last_name'
        ]);

        if (!$authUser->role) {
            Flasher::addError('Error: Please assign a role to the user.');
            return response()->json(['error' => 'Role not found'], 403);
        }


        $roleLevel = $authUser->role->role_level;
        $airportId = $authUser->airport_id;


        // Select only necessary columns
        $employeesQuery = Employee::select([
            'id',
            'first_name',
            'last_name',
            'name',
            'branch_id',
            'company',
            'company_doj',
            'min_hours',
            'max_hours',
            'annual_leave',
            'email',
            'employee_id',
            'airport_id',
            'company_id',
            'department_id',
            'user_id',
            'gender_id',
            'address',
            'designation_id',
            'staff_no',
            'work_type',
            'gender'

        ])
            ->with([
                'staffcompany:id,name',
                'airport:id,iata_code',
                'department:id,name',
                'position:id,name',
                'gender:id,name',
                'user:id,email,avatar,is_active,is_disable',
                'user.role:id,role_level'
            ])->whereNull('deleted_at')
            ->whereIn('airport_id', $AuthEmployeeAirportIds)
            ->orderBy('name', 'ASC');

        // if ($roleLevel > 2) {
        //     $employeesQuery->whereHas('user.role', function ($query) use ($roleLevel) {
        //         $query->where('role_level', '>=', $roleLevel)
        //             ->orWhere('role_level', '<', $roleLevel);
        //     })
        //         ->where('airport_id', $airportId);
        // }

        if ($request->filled('airport_id')) {
            $employeesQuery->where('airport_id', $request->airport_id);
        }

        if ($request->filled('department_id')) {
            $employeesQuery->where('department_id', $request->department_id);
        }

        $employees = $employeesQuery->paginate(500);

        $canEdit = auth()->user()->can('Staff List');

        $usedLeaves = LocalLeave::where('status', 'Approved')
            ->groupBy('employee_id')
            ->selectRaw('employee_id, SUM(total_leave_days) as used_leave_days')
            ->pluck('used_leave_days', 'employee_id');





        // Precompute URLs outside loop
        $editRoutes = [];
        $impersonateRoutes = [];
        $deleteRoutes = [];

        foreach ($employees as $employee) {
            $editRoutes[$employee->id] = route('hr.profile.user', Crypt::encrypt($employee->id));
            $impersonateRoutes[$employee->user_id] = route('hr.user.admin.impersonate', $employee->user_id);
            $deleteRoutes[$employee->id] = route('hr.staff.destroy', $employee->id);
        }

        $data = $employees->map(function ($employee, $key) use ($editRoutes, $impersonateRoutes, $deleteRoutes, $canEdit, $roleLevel, $usedLeaves) {

            $used_leave_days = $usedLeaves[$employee->id] ?? 0;
            $annual_leave = $employee->annual_leave ?? 0;
            $remaining_leave = $annual_leave - $used_leave_days;
            $leave_data = "{$used_leave_days}/{$annual_leave}";


            $profileImage = asset('uploads/avatar/' . ($employee->user?->avatar ?? ($employee->gender != null && $employee->gender === 'Female' ? 'female.jpg' : 'male.jpg')));

            $picture = "
            <span class='theme-avtar'>
                <a href='{$editRoutes[$employee->id]}' class='text-white rounded-start ps-2 pe-1'>
                    <img id='blah' width='35'  height='h-35px' class='rounded-circle' src='{$profileImage}' />
                </a>
            </span>
        ";

            $isActive = $employee->user?->is_active && $employee->user?->is_disable;

            // Action buttons
            $actionButtons = $isActive
                ? "<div class='btn-group btn-group-sx p-0' role='group'>"
                : "<i class='ti ti-lock'></i>";

            if ($isActive) {
                $actionButtons = '<div class="btn-group" role="group">';

                // Edit Button with permission check
                if (auth()->user()->can('All Current Staff Edit')) {
                    $actionButtons .= "<a href='{$editRoutes[$employee->id]}' target='_blank'>
            <button class='editBtn text-white rounded-start w-50px text-center'>Edit</button>
        </a>";
                }

                // Delete Button with permission check
                if (auth()->user()->can('All Current Staff Delete')) {
                    $actionButtons .= "
                        <button type='button'
                                class='bs-pass-para staffDelBtn  deleteBtn text-white rounded-end w-50px text-center'
                                data-id='{$employee->id}'>
                            Delete
                        </button>
                    ";
                }

                $actionButtons .= "</div>";
            }



            return [
                'sel' => '<input type="checkbox" class="select-CS-checkbox" value="' . $employee->id . '">',
                'no' => $key + 1,
                'picture' => $picture,
                'first_name' => "<a href='{$editRoutes[$employee->id]}' class='ps-2 pe-1' target='_blank'>{$employee->first_name}</a>",
                'last_name' => "<a href='{$editRoutes[$employee->id]}' class='ps-2 pe-1' target='_blank'>{$employee->last_name}</a>",
                'branch_id' => $employee->branch_id ?? 'N/A',
                'station' => $employee->airport?->iata_code ?? '',
                'work_type' => match ($employee->work_type) {
                    'full_time' => 'F',
                    'part_time' => 'P',
                    'student' => 'S',
                    'mini_jobber' => 'M',
                    default => '',
                },
                'company' => $company = $employee->staffcompany?->name ?? $employee->company,
                'department' => $employee->department?->name ?? '',
                'position' => $employee->position?->name ?? '',
                //                'staff_no' => '#EMP00' . $employee->id,
                'staff_no' => $employee->staff_no ?? '',
                'email' => "<span>{$employee->user?->email}<br>" .
                    (auth()->user()->can('All Current Staff Edit') ?
                        "<a href='{$impersonateRoutes[$employee->user_id]}' target='_blank' class='greenBtn rounded px-1 pb-1-1 fs-7'>Login as user</a>" :
                        ''
                    ) .
                    "</span>",
                'company_doj' => $employee->company_doj ?? 'N/A',
                'min_hours' => $employee->min_hours ?? 0,
                'max_hours' => $employee->max_hours ?? 0,
                'annual_leave' => $leave_data,
                'actions' => $actionButtons
            ];
        });

        //   return response()->json(['data' => $data]);
        //        dd($airports);

        return view('pages.apps.hr-module.staff-list.index', compact('employees', 'airports', 'departments', 'data'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }




    //    public function getEmployeeData(Request $request)
    //    {
    //        $authUser = Auth::user();
    //        $employee = Employee::with('user.role')->where('user_id', $authUser->id)->first();
    //        if (!$employee?->user?->role) {
    //            Flasher::addError('Error: Please assign a role to the user.');
    //            return response()->json(['error' => 'Role not found'], 403);
    //        }

    //        $roleLevel = $employee->user->role->role_level;
    //        $airportId = $employee->user->airport_id;


    //    $employeesQuery = Employee::select(['id', 'first_name','last_name', 'branch_id', 'company_doj',
    //            'min_hours', 'max_hours', 'annual_leave','email','employee_id','airport_id','company_id','department_id',
    //            'user_id','gender','address','designation_id'
    //        ])
    //            ->with(['staffcompany:id,name', 'airport:id,iata_code',
    //                'department:id,name', 'position:id,name', 'user:id,email,avatar,is_active,is_disable'
    //            ])
    //        ->whereNull('deleted_at');

    //        if ($roleLevel > 2) {
    //            $employeesQuery->whereHas('user.role', function ($query) use ($roleLevel) {
    //                $query->where('role_level', '>=', $roleLevel)
    //                    ->orWhere('role_level', '<', $roleLevel);
    //            })->whereHas('user', function ($query) use ($airportId) {
    //                $query->where('airport_id', $airportId);
    //            });
    //        }


    //    if (request()->has('airport_id') && request()->airport_id) {
    //        $employeesQuery->where('airport_id', request()->airport_id);
    //    }

    //    if ($request->has('department_id') && $request->department_id) {
    //        $employeesQuery->where('department_id', $request->department_id);
    //    }


    //    $employees = $employeesQuery->get();


    //        return DataTables::of($employees)
    //            ->addIndexColumn()
    //            ->editColumn('picture', function ($employee) {
    //                $editUrl = route('hr.profile.user', Crypt::encrypt($employee->id));
    //                $profileImage = $employee->user?->avatar
    //                    ? asset('uploads/avatar/' . $employee->user->avatar)
    //                    : asset('uploads/avatar/' . ($employee->gender === 'Female' ? 'female.jpg' : 'male.jpg'));

    //                return "
    //                <span class='theme-avtar'>
    //                    <a href='{$editUrl}' class='text-white rounded-start ps-2 pe-1'>
    //                        <img id='blah' width='35' src='{$profileImage}' />
    //                    </a>
    //                </span>
    //            ";
    //            })
    //            ->editColumn('first_name', function ($employee) {
    //                $editUrl = route('hr.profile.user', Crypt::encrypt($employee->id));
    //                return "<a href='{$editUrl}' class='text-black ps-2 pe-1'>{$employee->first_name}</a>";
    //            })
    //            ->editColumn('last_name', function ($employee) {
    //                $editUrl = route('hr.profile.user', Crypt::encrypt($employee->id));
    //                return "<a href='{$editUrl}' class='text-black ps-2 pe-1'>{$employee->last_name}</a>";
    //            })
    //            ->editColumn('branch_id', function ($employee) {
    //                return $employee->branch_id ?? '';
    //            })

    //            ->editColumn('station', function ($employee) {
    //                return $employee->airport?->iata_code ?? '';
    //            })
    //            ->editColumn('company', function ($employee) {
    //                return $employee->staffcompany?->name ?? '';
    //            })

    //            ->editColumn('department', function ($employee) {
    //                return $employee->department?->name ?? '';
    //            })
    //            ->editColumn('position', function ($employee) {
    //                return $employee->position?->name ?? '';
    //            })
    //            ->editColumn('staff_no', function ($employee) {
    //                return '#EMP00' . $employee->id;
    //            })

    //            ->editColumn('email', function ($employee) {
    //                $impersonateUrl = route('hr.user.admin.impersonate', $employee->user_id);
    //                return "<span>{$employee->user?->email}<br>
    //                        <a href='{$impersonateUrl}' target='_blank' class='greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end'>Login as user</a>
    //                    </span>";
    //            })
    //            ->editColumn('company_doj', function ($employee) {
    //                return $employee->company_doj ?? '';
    //            })


    //            ->editColumn('min_hours', function ($employee) {
    //                return $employee->min_hours ?? 0;
    //            })
    //            ->editColumn('max_hours', function ($employee) {
    //                return $employee->max_hours ?? 0;
    //            })
    //            ->editColumn('annual_leave', function ($employee) {
    //                return $employee->annual_leave ?? 0;
    //            })
    //            ->addColumn('actions', function ($employee) use ($roleLevel) {
    //                $editUrl = route('hr.profile.user', Crypt::encrypt($employee->id));
    //                $deleteUrl = route('hr.staff.destroy', $employee->id);
    //                $isActive = $employee->user?->is_active == 1 && $employee->user?->is_disable == 1;

    //                if ($employee->user?->role?->role_level < $roleLevel) {
    //                    $editUrl = '#';
    //                }

    //                $buttons = "<div class='btn-group btn-group-sm p-0' role='group'>";
    //                if ($isActive) {
    //                    if (auth()->user()->can('Staff List')) {
    //                        $buttons .= "<a href='{$editUrl}' class='editBtn text-white rounded-start w-50px text-center' style='line-height:2.2' data-bs-original-title='Edit'>Edit</a>";
    //                    }
    //                    if (auth()->user()->can('Staff List')) {
    //                        $buttons .= "<form method='POST' action='{$deleteUrl}' id='delete-form-{$employee->id}' style='display: inline;'>
    //                                        " . csrf_field() . method_field('DELETE') . "
    //                                        <button type='button' class='align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2 w-50px text-center' style='line-height:2.2'
    //                                                data-bs-toggle='modal' data-bs-target='#confirmDeleteModal'
    //                                                data-form-id='{$employee->id}' data-bs-original-title='Delete'>
    //                                            Delete
    //                                        </button>
    //                                    </form>";
    //                    }
    //                } else {
    //                    $buttons .= "<i class='ti ti-lock'></i>";
    //                }
    //                $buttons .= "</div>";
    //                return $buttons;
    //            })
    //            ->rawColumns(['picture', 'first_name', 'last_name', 'email', 'actions'])
    //            ->make(true);
    //    }


    // public function getEmployeeData(Request $request)
    // {

    //     $authUser = Auth::user()->load([
    //         'role:id,name,role_level',
    //         'employee:id,user_id,first_name,last_name'
    //     ]);

    //     if (!$authUser->role) {
    //         Flasher::addError('Error: Please assign a role to the user.');
    //         return response()->json(['error' => 'Role not found'], 403);
    //     }

    //     $roleLevel = $authUser->role->role_level;
    //     $airportId = $authUser->airport_id;

    //     $employeesQuery = Employee::select(['id', 'first_name','last_name', 'branch_id', 'company_doj',
    //         'min_hours', 'max_hours', 'annual_leave','email','employee_id','airport_id','company_id','department_id',
    //         'user_id','gender','address','designation_id'
    //     ])
    //         ->with(['staffcompany:id,name', 'airport:id,iata_code',
    //             'department:id,name', 'position:id,name', 'user:id,email,avatar,is_active,is_disable'
    //         ]);

    //     if ($roleLevel > 2) {
    //         $employeesQuery->whereHas('user.role', function ($query) use ($roleLevel) {
    //             $query->where('role_level', '>=', $roleLevel)
    //                 ->orWhere('role_level', '<', $roleLevel);
    //         })->whereHas('user', function ($query) use ($airportId) {
    //             $query->where('airport_id', $airportId);
    //         });
    //     }


    //     if (request()->has('airport_id') && request()->airport_id) {
    //         $employeesQuery->where('airport_id', request()->airport_id);
    //     }

    //     if ($request->has('department_id') && $request->department_id) {
    //       $employeesQuery->where('department_id', $request->department_id);
    //     }

    //     $employees = $employeesQuery->paginate(500);




    //     // Data formatting
    //     $data = $employees->map(function ($employee, $key) use ($request, $roleLevel) {
    //         $editUrl = route('hr.profile.user', Crypt::encrypt($employee->id));
    //         $impersonateUrl = route('hr.user.admin.impersonate', $employee->user_id);
    //         $deleteUrl = route('hr.staff.destroy', $employee->id);

    //         if ($employee->user?->role?->role_level < $roleLevel) {
    //             $editUrl = $editUrl;
    //         }

    //         $profileImage = $employee->user?->avatar
    //             ? asset('uploads/avatar/' . $employee->user->avatar)
    //             : asset('uploads/avatar/' . ($employee->gender === 'Female' ? 'female.jpg' : 'male.jpg'));



    //         $picture = "
    //             <span class='theme-avtar'>
    //                 <a href='{$editUrl}' class='text-white rounded-start ps-2 pe-1' data-bs-original-title='Edit'>
    //                     <img id='blah' width='35' src='{$profileImage}' />
    //                 </a>
    //             </span>
    //         ";

    //         // Action Buttons
    //         $isActive = $employee->user?->is_active == 1 && $employee->user?->is_disable == 1;
    //         $actionButtons = $isActive ? "<div class='btn-group btn-group-sx p-0' role='group'>" : "<i class='ti ti-lock'></i>";

    //         if ($isActive) {
    //             if (auth()->user()->can('Staff List')) {
    //                 $actionButtons .= "<a href='{$editUrl}' class='editBtn text-white rounded-start w-50px text-center' style='line-height:2.2' data-bs-original-title='Edit'>Edit</a>";
    //             }

    //             if (auth()->user()->can('Staff List')) {
    //                 $actionButtons .= "<form method='POST' action='{$deleteUrl}' id='delete-form-{$employee->id}' style='display: inline;'>
    //                                     " . csrf_field() . method_field('DELETE') . "
    //                                     <button type='button' class='bs-pass-para deleteBtn text-white rounded-end w-50px text-center'
    //                                             data-bs-toggle='modal' data-bs-target='#confirmDeleteModal'
    //                                             data-form-id='{$employee->id}' title='Delete'>Delete</button>
    //                                 </form>";
    //             }
    //             $actionButtons .= "</div>";
    //         }

    //         return [
    //             'no' => $key + 1,
    //             'picture' => $picture,
    //             'first_name' => "<a href='{$editUrl}' class='text-black ps-2 pe-1'>{$employee->first_name}</a>",
    //             'last_name' => "<a href='{$editUrl}' class='text-black ps-2 pe-1'>{$employee->last_name}</a>",
    //             'branch_id' => $employee->branch_id ?? 'N/A',
    //             'station' => $employee->airport?->iata_code ?? '',
    //             'company' => $employee->staffcompany?->name ?? '',
    //             'department' => $employee->department?->name ?? '',
    //             'position' => $employee->position?->name ?? '',
    //             'staff_no' => '#EMP00' . $employee->id,
    //             'email' => "<span>{$employee->user?->email}<br>
    //                         <a href='{$impersonateUrl}' target='_blank' class='greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end'>Login as user</a>
    //                     </span>",
    //             'company_doj' => $employee->company_doj ?? 'N/A',
    //             'min_hours' => $employee->min_hours ?? 0,
    //             'max_hours' => $employee->max_hours ?? 0,
    //             'annual_leave' => $employee->annual_leave ?? 0,
    //             'actions' => $actionButtons
    //         ];
    //     });

    //     return response()->json(['data' => $data]);
    // }




    //sssssssssssssss

    public function getEmployeeData(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $authUser = Auth::user()->load([
            'role:id,name,role_level',
            'employee:id,user_id,first_name,last_name'
        ]);

        if (!$authUser->role) {
            Flasher::addError('Error: Please assign a role to the user.');
            return response()->json(['error' => 'Role not found'], 403);
        }

        $roleLevel = $authUser->role->role_level;
        $airportId = $authUser->airport_id;

        // Select only necessary columns
        $employeesQuery = Employee::where('deleted_at', null)->select([
            'id',
            'first_name',
            'last_name',
            'branch_id',
            'company_doj',
            'min_hours',
            'max_hours',
            'annual_leave',
            'email',
            'employee_id',
            'airport_id',
            'company_id',
            'department_id',
            'user_id',
            'gender_id',
            'address',
            'designation_id',
            'gender'
        ])
            ->whereIn('airport_id', $AuthEmployeeAirportIds)
            ->with([
                'staffcompany:id,name',
                'airport:id,iata_code',
                'department:id,name',
                'gender:id,name',
                'position:id,name',
                'user:id,email,avatar,is_active,is_disable',
                'user.role:id,role_level'
            ]);

        // if ($roleLevel > 2) {
        //     $employeesQuery->whereHas('user.role', function ($query) use ($roleLevel) {
        //         $query->where('role_level', '>=', $roleLevel)
        //             ->orWhere('role_level', '<', $roleLevel);
        //     })
        //         ->where('airport_id', $airportId);
        // }

        // Save User Visit Activity

        if ($request->has('airport_id') && $request->input('airport_id') == null) {
            $module = Module::where('name', 'Staff By Station')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'hr/staff/by-station/All',
            ]);
        }

        if ($request->filled('airport_id')) {

            $employeesQuery->where('airport_id', $request->airport_id);


            // Save User Visit Activity

            $Airport = Airport::find($request->airport_id, ['iata_code']);
            $module = Module::where('name', 'Staff By Station')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'hr/staff/by-station/' . ($Airport != null ? $Airport->iata_code : "")
            ]);
        }

        // Save User Visit Activity

        if ($request->has('department_id') && $request->input('department_id') == null) {
            $module = Module::where('name', 'Staff By Department')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'hr/staff/by-department/All',
            ]);
        }


        if ($request->filled('department_id')) {
            $employeesQuery->where('department_id', $request->department_id);

            // Save User Visit Activity
            $Department = Department::find($request->department_id, ['abbr']);

            $module = Module::where('name', 'Staff By Department')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'hr/staff/by-department/' . ($Department != null ? $Department->abbr : "")
            ]);
        }

        $employees = $employeesQuery->paginate(500);

        $canEdit = auth()->user()->can('Staff List');
        $EditPermission = null;

        // Precompute URLs outside loop
        $editRoutes = [];
        $impersonateRoutes = [];
        $deleteRoutes = [];

        foreach ($employees as $employee) {
            $editRoutes[$employee->id] = route('hr.profile.user', Crypt::encrypt($employee->id));
            $impersonateRoutes[$employee->user_id] = route('hr.user.admin.impersonate', $employee->user_id);
            $deleteRoutes[$employee->id] = route('hr.staff.destroy', $employee->id);
        }

        $data = $employees->map(function ($employee, $key) use ($editRoutes, $impersonateRoutes, $deleteRoutes, $canEdit, $EditPermission, $roleLevel, $request) {
            $profileImage = asset('uploads/avatar/' . ($employee->user?->avatar ?? ($employee->gender != null && $employee->gender === 'Female' ? 'female.jpg' : 'male.jpg')));

            $picture = "
            <span class='theme-avtar'>
                <a href='{$editRoutes[$employee->id]}' class='text-white rounded-start ps-2 pe-1'>
                    <img id='blah' width='35' height='h-35px' class='rounded-circle' src='{$profileImage}' />
                </a>
            </span>
        ";

            $isActive = $employee->user?->is_active && $employee->user?->is_disable;

            // Action buttons
            $actionButtons = $isActive
                ? "<div class='btn-group btn-group-sx p-0' role='group'>"
                : "<i class='ti ti-lock'></i>";

            if ($isActive && $canEdit) {
                if ($request->filled('airport_id') || $request->request_type == 'by_station') {
                    if (auth()->user()->can('Staff By Station Edit')) {
                        $actionButtons .= "<a href='{$editRoutes[$employee->id]}' target='_blank'><button class='editBtn text-white rounded-start w-50px text-center'>Edit</button></a>";
                    }

                    if (auth()->user()->can('Staff By Station Delete')) {
                        $actionButtons .= "
                        <button type='button'
                                class='bs-pass-para staffDelBtn  deleteBtn text-white rounded-end w-50px text-center'
                                data-id='{$employee->id}'>
                            Delete
                        </button>
                    ";
                    }
                    $actionButtons .= "</div>";
                    $EditPermission = auth()->user()->can('Staff By Station Edit');
                } else if ($request->filled('department_id') || $request->request_type == 'by_department') {

                    if (auth()->user()->can('Staff By Department Edit')) {
                        $actionButtons .= "<a href='{$editRoutes[$employee->id]}' target='_blank'><button class='editBtn text-white rounded-start w-50px text-center'>Edit</button></a>";
                    }

                    if (auth()->user()->can('Staff By Department Delete')) {
                        $actionButtons .= "
                            <button type='button'
                                class='bs-pass-para staffDelBtn  deleteBtn text-white rounded-end w-50px text-center'
                                data-id='{$employee->id}'>
                                  Delete
                            </button>";
                    }
                    $actionButtons .= "</div>";
                    $EditPermission = auth()->user()->can('Staff By Department Edit');
                }

                //     $actionButtons .= "
                //     <a href='{$editRoutes[$employee->id]}' target='_blank'><button class='editBtn text-white rounded-start w-50px text-center'>Edit</button></a>
                //     <form method='POST' action='{$deleteRoutes[$employee->id]}' id='delete-form-{$employee->id}' style='display: inline;'>
                //         " . csrf_field() . method_field('DELETE') . "
                //         <button type='button' class='bs-pass-para deleteBtn text-white rounded-end w-50px text-center'
                //                 data-bs-toggle='modal' data-bs-target='#confirmDeleteModal'
                //                 data-form-id='{$employee->id}' title='Delete'>Delete</button>
                //     </form>
                // ";
                //     $actionButtons .= "</div>";
            }
            //            dd($EditPermission);
            return [
                'sel' => '<input type="checkbox" class="select-Staff-checkbox" value="' . $employee->id . '">',
                'no' => $key + 1,
                'picture' => $picture,
                'first_name' => "<a href='{$editRoutes[$employee->id]}' class='ps-2 pe-1' target='_blank'>{$employee->first_name}</a>",
                'last_name' => "<a href='{$editRoutes[$employee->id]}' class='ps-2 pe-1' target='_blank'>{$employee->last_name}</a>",
                'branch_id' => $employee->branch_id ?? 'N/A',
                'station' => $employee->airport?->iata_code ?? '',
                'company' => $employee->staffcompany?->name ?? '',
                'department' => $employee->department?->name ?? '',
                'position' => $employee->position?->name ?? '',
                'staff_no' => '#EMP00' . $employee->id,
                'email' => "<span>{$employee->user?->email}<br>" .
                    ($EditPermission ? " <a href='{$impersonateRoutes[$employee->user_id]}' target='_blank' class='greenBtn rounded px-1 pb-1-1 fs-7'>Login as user</a>"  : "") .
                    "</span>",
                'company_doj' => $employee->company_doj ?? 'N/A',
                'min_hours' => $employee->min_hours ?? 0,
                'max_hours' => $employee->max_hours ?? 0,
                'annual_leave' => $employee->annual_leave ?? 0,
                'actions' => $actionButtons
            ];
        });

        return response()->json(['data' => $data]);
    }





















    // public function getEmployeeData(Request $request)
    // {
    //     $authUser = Auth::user()->load(['role:id,name,role_level']);

    //     if (!$authUser->role) {
    //         return response()->json(['error' => 'Role not found'], 403);
    //     }

    //     $roleLevel = $authUser->role->role_level;
    //     $airportId = $authUser->airport_id;

    //     // ✅ Fetch only necessary data, indexed fields, and eager load key relationships
    //     $query = Employee::with([
    //         'staffcompany:id,name',
    //         'airport:id,iata_code',
    //         'department:id,name',
    //         'position:id,name',
    //         'user:id,email,avatar,is_active,is_disable'
    //     ])
    //         ->where('airport_id', $airportId)  // ✅ Indexed column
    //         ->when($roleLevel > 2, function ($q) use ($roleLevel) {
    //             return $q->whereHas('user.role', function ($query) use ($roleLevel) {
    //                 $query->where('role_level', '>=', $roleLevel)
    //                     ->orWhere('role_level', '<', $roleLevel);
    //             });
    //         })
    //         ->when($request->filled('airport_id'), function ($q) use ($request) {
    //             return $q->where('airport_id', $request->airport_id);
    //         })
    //         ->when($request->filled('department_id'), function ($q) use ($request) {
    //             return $q->where('department_id', $request->department_id);
    //         });

    //     // ✅ Use fast pagination (reduce overhead)
    //     $employees = $query->simplePaginate(500);  // Use `cursorPaginate(500)` for even better performance

    //     // ✅ Transform & return optimized JSON response
    //     return response()->json([
    //         'data' => $employees->map(function ($employee) {
    //             return [
    //                 'no' => $employee->id,
    //                 'picture' => $employee->id,
    //                 'id' => $employee->id,
    //                 'first_name' => $employee->first_name,
    //                 'last_name' => $employee->last_name,
    //                 'branch_id' => $employee->branch_id ?? 'N/A',
    //                 'station' => $employee->airport?->iata_code ?? '',
    //                 'company' => $employee->staffcompany?->name ?? '',
    //                 'department' => $employee->department?->name ?? '',
    //                 'position' => $employee->position?->name ?? '',
    //                 'staff_no' => '#EMP00' . $employee->id,
    //                 'email' => $employee->user?->email,
    //                 'company_doj' => $employee->company_doj ?? 'N/A',
    //                 'min_hours' => $employee->min_hours ?? 0,
    //                 'max_hours' => $employee->max_hours ?? 0,
    //                 'annual_leave' => $employee->annual_leave ?? 0,
    //             ];
    //         }),
    //         'pagination' => [
    //             'current_page' => $employees->currentPage(),
    //             'next_page_url' => $employees->nextPageUrl(),
    //             'per_page' => 500
    //         ]
    //     ]);
    // }


    // public function getEmployeeData(Request $request)
    // {
    //     $authUser = Auth::user()->load(['role:id,name,role_level']);

    //     if (!$authUser->role) {
    //         return response()->json(['error' => 'Role not found'], 403);
    //     }

    //     $roleLevel = $authUser->role->role_level;
    //     $airportId = $authUser->airport_id;

    //     // ✅ Fetch only necessary data, indexed fields, and eager load key relationships
    //     $query = Employee::with([
    //         'staffcompany:id,name',
    //         'airport:id,iata_code',
    //         'department:id,name',
    //         'position:id,name',
    //         'user:id,email,avatar,is_active,is_disable,gender'
    //     ])
    //         ->where('airport_id', $airportId)  // ✅ Indexed column
    //         ->when($roleLevel > 2, function ($q) use ($roleLevel) {
    //             return $q->whereHas('user.role', function ($query) use ($roleLevel) {
    //                 $query->where('role_level', '>=', $roleLevel)
    //                     ->orWhere('role_level', '<', $roleLevel);
    //             });
    //         })
    //         ->when($request->filled('airport_id'), fn($q) => $q->where('airport_id', $request->airport_id))
    //         ->when($request->filled('department_id'), fn($q) => $q->where('department_id', $request->department_id));

    //     // ✅ Use fast pagination (reduce overhead)
    //     $employees = $query->simplePaginate(500);

    //     // ✅ Transform & return optimized JSON response
    //     return response()->json([
    //         'data' => $employees->map(function ($employee, $key) {
    //             // ✅ Optimize Profile Image Generation (avoiding multiple function calls)
    //             $defaultImage = $employee->gender === 'Female' ? 'female.jpg' : 'male.jpg';
    //             $profileImage = $employee->user?->avatar
    //                 ? asset('uploads/avatar/' . $employee->user->avatar)
    //                 : asset('uploads/avatar/' . $defaultImage);

    //             return [
    //                 'no' => $key + 1, // ✅ Maintain numbering
    //                 'picture' => "<span class='theme-avtar'>
    //                 <a href='" . route('hr.profile.user', Crypt::encrypt($employee->id)) . "'
    //                    class='text-white rounded-start ps-2 pe-1' data-bs-original-title='Edit'>
    //                     <img id='blah' width='35' src='{$profileImage}' />
    //                 </a>
    //             </span>", // ✅ Keep optimized picture HTML

    //                 'first_name' => $employee->first_name,
    //                 'last_name' => $employee->last_name,
    //                 'branch_id' => $employee->branch_id ?? 'N/A',
    //                 'station' => $employee->airport?->iata_code ?? '',
    //                 'company' => $employee->staffcompany?->name ?? '',
    //                 'department' => $employee->department?->name ?? '',
    //                 'position' => $employee->position?->name ?? '',
    //                 'staff_no' => '#EMP00' . $employee->id,
    //                 'email' => $employee->user?->email,
    //                 'company_doj' => $employee->company_doj ?? 'N/A',
    //                 'min_hours' => $employee->min_hours ?? 0,
    //                 'max_hours' => $employee->max_hours ?? 0,
    //                 'annual_leave' => $employee->annual_leave ?? 0,
    //                 'actions' => '',
    //             ];
    //         }),
    //         'pagination' => [
    //             'current_page' => $employees->currentPage(),
    //             'next_page_url' => $employees->nextPageUrl(),
    //             'per_page' => 500
    //         ]
    //     ]);
    // }


    // public function getEmployeeData(Request $request)
    // {
    //     $authUser = Auth::user()->load(['role:id,name,role_level']);

    //     if (!$authUser->role) {
    //         return response()->json(['error' => 'Role not found'], 403);
    //     }

    //     $roleLevel = $authUser->role->role_level;
    //     $airportId = $authUser->airport_id;

    //     // ✅ Optimized Query: Select only required fields
    //     $query = Employee::with([
    //         'staffcompany:id,name',
    //         'airport:id,iata_code',
    //         'department:id,name',
    //         'position:id,name',
    //         'user:id,email,avatar,is_active,is_disable,gender'
    //     ])
    //         ->where('airport_id', $airportId) // ✅ Uses Index
    //         ->when($roleLevel > 2, function ($q) use ($roleLevel) {
    //             return $q->whereHas('user.role', function ($query) use ($roleLevel) {
    //                 $query->where('role_level', '>=', $roleLevel)
    //                     ->orWhere('role_level', '<', $roleLevel);
    //             });
    //         })
    //         ->when($request->filled('airport_id'), fn($q) => $q->where('airport_id', $request->airport_id))
    //         ->when($request->filled('department_id'), fn($q) => $q->where('department_id', $request->department_id));

    //     // ✅ Use chunk() for high performance
    //     $employeesData = [];
    //     $query->chunk(500, function ($employees) use (&$employeesData, $roleLevel) {
    //         foreach ($employees as $key => $employee) {
    //             $editUrl = route('hr.profile.user', Crypt::encrypt($employee->id));
    //             $impersonateUrl = route('hr.user.admin.impersonate', $employee->user_id);
    //             $deleteUrl = route('hr.staff.destroy', $employee->id);
    //             $defaultImage = $employee->gender === 'Female' ? 'female.jpg' : 'male.jpg';
    //             $profileImage = $employee->user?->avatar
    //                 ? asset('uploads/avatar/' . $employee->user->avatar)
    //                 : asset('uploads/avatar/' . $defaultImage);

    //             // ✅ Profile Picture
    //             $picture = "<span class='theme-avtar'>
    //                 <a href='{$editUrl}' class='text-white rounded-start ps-2 pe-1' data-bs-original-title='Edit'>
    //                     <img id='blah' width='35' src='{$profileImage}' />
    //                 </a>
    //             </span>";

    //             // ✅ Action Buttons
    //             $isActive = $employee->user?->is_active == 1 && $employee->user?->is_disable == 1;
    //             $actionButtons = $isActive ? "<div class='btn-group btn-group-sx p-0' role='group'>" : "<i class='ti ti-lock'></i>";

    //             if ($isActive) {
    //                 if (auth()->user()->can('Staff List')) {
    //                     $actionButtons .= "<a href='{$editUrl}' class='editBtn text-white rounded-start w-50px text-center' style='line-height:2.2' data-bs-original-title='Edit'>Edit</a>";
    //                 }

    //                 if (auth()->user()->can('Staff List')) {
    //                     $actionButtons .= "<form method='POST' action='{$deleteUrl}' id='delete-form-{$employee->id}' style='display: inline;'>
    //                                     " . csrf_field() . method_field('DELETE') . "
    //                                     <button type='button' class='bs-pass-para deleteBtn text-white rounded-end w-50px text-center'
    //                                             data-bs-toggle='modal' data-bs-target='#confirmDeleteModal'
    //                                             data-form-id='{$employee->id}' title='Delete'>Delete</button>
    //                                 </form>";
    //                 }
    //                 $actionButtons .= "</div>";
    //             }

    //             // ✅ Add Employee Data to Response
    //             $employeesData[] = [
    //                 'no' => count($employeesData) + 1, // ✅ Maintains numbering
    //                 'picture' => $picture,
    //                 'first_name' => "<a href='{$editUrl}' class='text-black ps-2 pe-1'>{$employee->first_name}</a>",
    //                 'last_name' => "<a href='{$editUrl}' class='text-black ps-2 pe-1'>{$employee->last_name}</a>",
    //                 'branch_id' => $employee->branch_id ?? 'N/A',
    //                 'station' => $employee->airport?->iata_code ?? '',
    //                 'company' => $employee->staffcompany?->name ?? '',
    //                 'department' => $employee->department?->name ?? '',
    //                 'position' => $employee->position?->name ?? '',
    //                 'staff_no' => '#EMP00' . $employee->id,
    //                 'email' => "<span>{$employee->user?->email}<br>
    //                         <a href='{$impersonateUrl}' target='_blank' class='greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end'>Login as user</a>
    //                     </span>",
    //                 'company_doj' => $employee->company_doj ?? 'N/A',
    //                 'min_hours' => $employee->min_hours ?? 0,
    //                 'max_hours' => $employee->max_hours ?? 0,
    //                 'annual_leave' => $employee->annual_leave ?? 0,
    //                 'actions' => $actionButtons
    //             ];
    //         }
    //     });

    //     return response()->json(['data' => $employeesData]);
    // }











    public function getDeleteStaffData(Request $request)
    {
        $authUser = Auth::user();
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        $employeesQuery = Employee::select([
            'id',
            'first_name',
            'last_name',
            'branch_id',
            'company_doj',
            'min_hours',
            'max_hours',
            'annual_leave',
            'email',
            'employee_id',
            'airport_id',
            'company_id',
            'department_id',
            'user_id',
            'gender',
            'address',
            'designation_id',
            'deleted_at'
        ])
            ->with([
                'staffcompany:id,name',
                'airport:id,iata_code',
                'department:id,name',
                'position:id,name',
                'user:id,email,avatar,is_active,is_disable'
            ])
            ->whereIn('airport_id', $AuthEmployeeAirportIds)
            ->withTrashed()
            ->whereNotNull('deleted_at');

        $employees = $employeesQuery->get();

        // Save User Page Activity

        $module = Module::where('name', 'Deleted Staff')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'hr/staff/deleted-staff',
        ]);

        return DataTables::of($employees)
            ->addIndexColumn()
            ->editColumn('picture', function ($employee) {
                $editUrl = route('hr.profile.user', Crypt::encrypt($employee->id));
                $profileImage = $employee->user?->avatar
                    ? asset('uploads/avatar/' . $employee->user->avatar)
                    : asset('uploads/avatar/' . ($employee->gender === 'Female' ? 'female.jpg' : 'male.jpg'));

                return "
                <span class='theme-avtar'>
                    <a href='{$editUrl}' class='text-white rounded-start ps-2 pe-1'>
                        <img id='blah' width='35' height='h-35px' class='rounded-circle'src='{$profileImage}' />
                    </a>
                </span>
            ";
            })
            ->editColumn('first_name', function ($employee) {
                $editUrl = route('hr.profile.user', Crypt::encrypt($employee->id));
                return "<a href='{$editUrl}' class='text-black ps-2 pe-1'>{$employee->first_name}</a>";
            })
            ->editColumn('last_name', function ($employee) {
                $editUrl = route('hr.profile.user', Crypt::encrypt($employee->id));
                return "<a href='{$editUrl}' class='text-black ps-2 pe-1'>{$employee->last_name}</a>";
            })
            ->editColumn('branch_id', function ($employee) {
                return $employee->branch_id ?? '';
            })

            ->editColumn('station', function ($employee) {
                return $employee->airport?->iata_code ?? '';
            })
            ->editColumn('company', function ($employee) {
                return $employee->staffcompany?->name ?? '';
            })

            ->editColumn('department', function ($employee) {
                return $employee->department?->name ?? '';
            })
            ->editColumn('position', function ($employee) {
                return $employee->position?->name ?? '';
            })
            ->editColumn('staff_no', function ($employee) {
                return '#EMP00' . $employee->id;
            })

            ->editColumn('email', function ($employee) {
                $impersonateUrl = route('hr.user.admin.impersonate', $employee->user_id);
                return "<span>{$employee->user?->email}<br> " .
                    (auth()->user()->can('Deleted Staff Edit') ?
                        "<a href='{$impersonateUrl}' target='_blank' class='greenBtn rounded px-1 pb-1-1 fs-7 '>Login as user</a>" :
                        ''
                    ) .
                    "</span>";
            })
            ->editColumn('company_doj', function ($employee) {
                return $employee->company_doj ?? '';
            })


            ->editColumn('min_hours', function ($employee) {
                return $employee->min_hours ?? 0;
            })
            ->editColumn('max_hours', function ($employee) {
                return $employee->max_hours ?? 0;
            })
            ->editColumn('annual_leave', function ($employee) {
                return $employee->annual_leave ?? 0;
            })
            ->editColumn('deleted_at', function ($employee) {
                $deleted_at = Carbon::parse($employee->deleted_at)->format('d-M-Y');
                return $deleted_at;
            })
            ->editColumn('action', function ($employee) {
                return ' <button class="blueBtn StaffRestoreBtn rounded" data-id="' . $employee->id . '">Restore</button>';
            })
            ->rawColumns(['picture', 'first_name', 'last_name', 'email', 'action'])
            ->make(true);
    }

    public function restoreStaff(Request $request)
    {

        $employee = Employee::withTrashed()->where('id', $request->id)->first();

        if ($employee == null) {
            Flasher::addError("Employee Not Found");

            return response()->json([
                'status' => true,
                'flasher' => Flasher::render(),
            ]);
        }

        $user = User::withTrashed()->where('id', $employee->user_id)->first();

        if ($user == null) {
            Flasher::addError("User Not Found");

            return response()->json([
                'status' => true,
                'flasher' => Flasher::render(),
            ]);
        }

        $user->restore();
        $employee->restore();

        Flasher::addSuccess("Staff Restored");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
        ]);
    }

    public function MultipleStaffDelete(Request $request)
    {


        try {
            DB::beginTransaction();

            $ids = $request->input('ids');
            $employees = Employee::whereIn('id', $ids)->get();

            foreach ($employees as $employee) {
                $user = User::where('id', '=', $employee->user_id)->first();
                if (!$user) {
                    throw new \Exception("User not found for employee ID: {$employee->id}");
                }

                $emp_documents = EmployeeDocument::where('employee_id', $employee->employee_id)->get();
                $ContractEmployee = Contract::where('employee_name', '=', $employee->user_id)->get();
                $payslips = PaySlip::where('created_by', $employee->id)->get();

                // Soft delete employee and user
                $employee->deleted_at = now();
                $user->deleted_at = now();
                $employee->save();
                $user->save();

                // Delete contracts
                foreach ($ContractEmployee as $contractdelete) {
                    if (!$contractdelete->delete()) {
                        throw new \Exception("Failed to delete contract ID: {$contractdelete->id}");
                    }
                }

                // Delete payslips
                foreach ($payslips as $payslip) {
                    if (!$payslip->delete()) {
                        throw new \Exception("Failed to delete payslip ID: {$payslip->id}");
                    }
                }

                // Handle documents
                $dir = storage_path('uploads/document/');
                foreach ($emp_documents as $emp_document) {
                    if (!$emp_document->delete()) {
                        throw new \Exception("Failed to delete document record ID: {$emp_document->id}");
                    }

                    if (!empty($emp_document->document_value)) {
                        $file_path = 'uploads/document/' . $emp_document->document_value;
                        $result = Utility::changeStorageLimit(\Auth::user()->creatorId(), $file_path);

                        // If you want to rollback on file operation failures, uncomment:
                        // if (!$result) {
                        //     throw new \Exception("Failed to update storage limit for document: {$emp_document->document_value}");
                        // }
                    }
                }
            }

            DB::commit();

            Flasher::addSuccess("Employee Deleted");

            return response()->json([
                'status' => true,
                'msg' => 'Employee Deleted',
                'flasher' => Flasher::render(),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Flasher::addError("Failed to delete employee: " . $e->getMessage());

            return response()->json([
                'status' => false,
                'msg' => 'Failed to delete staff',
                'error' => $e->getMessage(),
                'flasher' => Flasher::render(),
            ], 500);
        }
    }

    public function getTerminatedStaffData(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $employeesQuery = Employee::select([
            'id',
            'first_name',
            'last_name',
            'branch_id',
            'company_doj',
            'min_hours',
            'max_hours',
            'annual_leave',
            'email',
            'employee_id',
            'airport_id',
            'company_id',
            'department_id',
            'user_id',
            'gender',
            'address',
            'designation_id',
            'reason_of_termination',
            'date_of_termination'
        ])
            ->with([
                'staffcompany:id,name',
                'airport:id,iata_code',
                'department:id,name',
                'position:id,name',
                'user:id,email,avatar,is_active,is_disable'
            ])
            ->whereIn('airport_id', $AuthEmployeeAirportIds)
            ->whereNotNull('date_of_termination');

        $employees = $employeesQuery->get();

        // Save User Page Activity

        $module = Module::where('name', 'Terminated Staff')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'hr/staff/terminated-staff',
        ]);

        return DataTables::of($employees)
            ->addIndexColumn()
            ->editColumn('picture', function ($employee) {
                $editUrl = route('hr.profile.user', Crypt::encrypt($employee->id));
                $profileImage = $employee->user?->avatar
                    ? asset('uploads/avatar/' . $employee->user->avatar)
                    : asset('uploads/avatar/' . ($employee->gender === 'Female' ? 'female.jpg' : 'male.jpg'));

                return "
                <span class='theme-avtar'>
                    <a href='{$editUrl}' class='text-white rounded-start ps-2 pe-1'>
                        <img id='blah' width='35' height='h-35px' class='rounded-circle'src='{$profileImage}' />
                    </a>
                </span>
            ";
            })
            ->editColumn('first_name', function ($employee) {
                $editUrl = route('hr.profile.user', Crypt::encrypt($employee->id));
                return "<a href='{$editUrl}' class='text-black ps-2 pe-1'>{$employee->first_name}</a>";
            })
            ->editColumn('last_name', function ($employee) {
                $editUrl = route('hr.profile.user', Crypt::encrypt($employee->id));
                return "<a href='{$editUrl}' class='text-black ps-2 pe-1'>{$employee->last_name}</a>";
            })
            ->editColumn('branch_id', function ($employee) {
                return $employee->branch_id ?? '';
            })

            ->editColumn('station', function ($employee) {
                return $employee->airport?->iata_code ?? '';
            })
            ->editColumn('company', function ($employee) {
                return $employee->staffcompany?->name ?? '';
            })

            ->editColumn('department', function ($employee) {
                return $employee->department?->name ?? '';
            })
            ->editColumn('position', function ($employee) {
                return $employee->position?->name ?? '';
            })
            ->editColumn('staff_no', function ($employee) {
                return '#EMP00' . $employee->id;
            })

            ->editColumn('email', function ($employee) {
                $impersonateUrl = route('hr.user.admin.impersonate', $employee->user_id);
                return "<span>{$employee->user?->email}<br>" .
                    (auth()->user()->can('Terminated Staff Edit') ?
                        "<a href='{$impersonateUrl}' target='_blank' class='greenBtn rounded px-1 pb-1-1 fs-7'>Login as user</a>" :
                        ''
                    ) .
                    "</span>";
            })
            ->editColumn('company_doj', function ($employee) {
                return $employee->company_doj ?? '';
            })


            ->editColumn('min_hours', function ($employee) {
                return $employee->min_hours ?? 0;
            })
            ->editColumn('max_hours', function ($employee) {
                return $employee->max_hours ?? 0;
            })
            ->editColumn('annual_leave', function ($employee) {
                return $employee->annual_leave ?? 0;
            })
            ->editColumn('terminated_at', function ($employee) {
                $terminated_at = Carbon::parse($employee->date_of_termination)->format('d-M-Y');
                return $terminated_at;
            })
            ->editColumn('reasonTermination', function ($employee) {
                return $employee->reason_of_termination ?? '';
            })
            ->rawColumns(['picture', 'first_name', 'last_name', 'email'])
            ->make(true);
    }







    public function create(Request $request)
    {
        // dd('sa');
        // if (\Auth::user()->can('Create Employee')) {
        // Save User Visit Activity Here
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $module = Module::where('name', 'Add New Staff')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);


        $company_settings = Utility::settings();
        $documents = Document::where('created_by', \Auth::user()->id)->get();
        $branches = Branch::where('created_by', \Auth::user()->id)->get()->pluck('name', 'id');
        $departments = Department::orderBy('name', 'asc')->get()->pluck('name', 'id');
        $genders = Gender::where('deleted_at', null)->get();

        $shift = Shift::get();
        // $designations     = Designation::get()->pluck('name', 'id');
        $designations = Position::orderBy('name', 'asc')->get()->pluck('name', 'id');

        $employees = User::where('created_by', \Auth::user()->id)->get();
        $employeesId = \Auth::user()->employeeIdFormat($this->employeeNumber());
        $users = Employee::with(['designation', 'branch'])->where('designated_approver', 1)->get();

        $maxHour = Setting::where('name', 'max_hour')->value('value');
        $minHours = Setting::where('name', 'min_hours')->value('value');
        $leaveType = LeaveType::get()->toArray();
        $airports = DB::table('airports')->whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->orwhere('handling_airport', 2)->get();
        $companies = Company::where('status', 1)->get();
        $logo = ClientConfiguration::first();
        return view('pages.apps.hr-module.staff-list.create', compact('logo', 'genders', 'companies', 'leaveType', 'maxHour', 'minHours', 'users', 'airports', 'employees', 'employeesId', 'departments', 'designations', 'documents', 'branches', 'company_settings', 'shift'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function store(Request $request)
    {

        // dd(\Auth::user()->can('Staff List Create'));
        // if (\Auth::user()->can('Staff List Create')) {
        //         dd($request->all());

        $validator = \Validator::make(
            $request->all(),
            [
                'first_name' => 'required',
                'last_name' => 'required',
                'name' => 'required',
                'email' => 'required|unique:users',
                'airports_id' => 'required',
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->withInput()->with('error', $messages->first());
        }




        $position = Position::find($request['designation_id']);

        $role = null;
        if ($position != null) {
            $role = Role::find($position->role_id);
        } else {
            $role = Role::where('name', 'User')->first();
        }

        if ($role == null) {
            return redirect()->back()->with('error', 'No role is allocated with selected position');
        }

        // Check Cross Report Employee
        $report_id = null;
        $getEmpPositions = Employee::where('designation_id', $request['report_id'])
            ->whereNull('deleted_at')
            ->get();


        $cross_report = $position->cross_reporting;

        if ($cross_report == 1 && $getEmpPositions->count() > 0) {
            $aiport_id = $request['airports_id'];

            // Pehle same airport ka try karo
            $matched = $getEmpPositions->firstWhere('airport_id', $aiport_id);

            if ($matched) {
                $report_id = $matched->id;
            } else {
                $fallback = $getEmpPositions->first();
                if ($fallback) {
                    $report_id = $fallback->id;
                }
            }
        } else {

            $stationCheckEmp = Employee::where('airport_id', $request['airports_id'])
                ->where('designation_id', $request['report_id'])
                ->whereNull('deleted_at')
                ->first();

            if ($stationCheckEmp != null) {
                $report_id = $stationCheckEmp->id;
            }
        }



        $objUser = User::find(\Auth::user()->id);

        $total_employee = $objUser->countEmployees();
        $plan = 1;
        $date = date("Y-m-d H:i:s");
        $default_language = DB::table('settings')->select('value')->where('name', 'default_language')->where('created_by', \Auth::user()->creatorId())->first();

        // new company default language
        if ($default_language == null) {
            $default_language = DB::table('settings')->select('value')->where('name', 'default_language')->first();
        }

        if ($request->hasFile('document')) {
            foreach ($request->document as $key => $document) {

                $image_size = $request->file('document')[$key]->getSize();
                $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $image_size);

                if ($result == 1) {
                    $filenameWithExt = $request->file('document')[$key]->getClientOriginalName();
                    $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                    $extension = $request->file('document')[$key]->getClientOriginalExtension();
                    $fileNameToStore = $filename . '_' . time() . '.' . $extension;
                    $dir = 'uploads/document/';

                    $image_path = $dir . $fileNameToStore;

                    $path = \App\Models\Utility::upload_coustom_file($request, 'document', $fileNameToStore, $dir, $key, []);

                    if ($path['flag'] == 1) {
                        $url = $path['url'];
                    } else {
                        // return redirect()->back()->with('error', __($path['msg']));
                        return redirect()->back()->with('error', __($path['msg']));
                    }
                }
            }
        }
        // if ($total_employee < $plan->max_employees || $plan->max_employees == -1) {
        $user = User::create(
            [
                'name' => $request['name'],
                'first_name' => $request['first_name'],
                'last_name' => $request['last_name'],
                'email' => $request['email'],
                'password' => Hash::make($request['password']),
                'type' => 'employee',
                'lang' => !empty($default_language) ? $default_language->value : 'en',
                'created_by' => \Auth::user()->id,
                'email_verified_at' => $date,
                'min_hours' => $request['min_hours'],
                'max_hours' => $request['max_hours'],
                'airport_id' => $request['airports_id'],
                'type' => $request['role_name'],
                'work_type' => $request['work_type'],
            ]
        );
        $user->save();
        Mail::to($user->email)
            ->queue((new NewUserAccountMail($user))->onQueue('user_email'));
        // $user->assignRole('Employee');
        // } else {
        //     return redirect()->back()->with('error', __('Your employee limit is over, Please upgrade plan.'));
        // }
        // dd($request['gender']);


        if (!empty($request->document) && !is_null($request->document)) {
            $document_implode = implode(',', array_keys($request->document));
        } else {
            $document_implode = null;
        }
        // dd($this->employeeNumber());
        $request['contractor'] = $request['contractor'] == 'yes' ? 1 : 0;
        $employee = Employee::create(
            [
                'user_id' => $user->id,
                'name' => $request['name'],
                'first_name' => $request['first_name'],
                'airport_id' => $request['airports_id'],
                'last_name' => $request['last_name'],
                'company' => $request['contractor'] == 0 ? $request['company'] : null,
                'company_id' => $request['contractor'] == 1 ? $request['company_id'] : null,
                'id_card_number' => $request['id_card_number'],
                'id_card_expiry' => $request['id_card_expiry'],
                'contractor' => $request['contractor'],
                'dob' => $request['dob'],
                'gender' => 'null',
                'gender_id' => $request['gender'] ?? 0,
                'phone' => $request->input('phone'),
                'personal_mobile' => $request->input('personal_mobile'),
                'mobile_company' => $request->input('mobile_company'),
                'address' => $request['address'],
                'email' => $request['email'],
                'password' => Hash::make($request['password']),
                'employee_id' => $this->employeeNumber(),
                'branch_id' => $request['city'],
                'department_id' => $request['department_id'],
                'designation_id' => $request['designation_id'],
                'company_doj' => $request['company_doj'],
                'documents' => $document_implode,
                'account_holder_name' => $request['account_holder_name'],
                'account_number' => $request['account_number'],
                'bank_name' => $request['bank_name'],
                'bank_identifier_code' => $request['bank_identifier_code'],
                'branch_location' => $request['branch_location'],
                'tax_payer_id' => $request['tax_payer_id'],
                'unpaid_leave' => 0,
                'annual_leave' => $request['annual_leave'],
                'max_hours' => $request['max_hours'],
                'min_hours' => $request['min_hours'],
                'report_id' => $report_id,
                'alternate_report_to' => $request['alternate_report_to'],
                'created_by' => Auth::user()->id,
                'emergency_contact_name' => $request->input('emergency_contact_name'),
                'emergency_contact_number' => $request->input('emergency_contact_number'),
                'work_type' => $request['work_type'],
                'shift_id' => $request['shift_id'],
                // 'designated_approver' => $request->input('designated_approver'),jn

            ]

        );

        // Assigned Role And Permission Here



        $role_has_permissions = DB::table('role_has_permissions')->where('role_id', $role->id)->pluck('permission_id')->toArray();
        $dynamicRoleName = $role->name . ' ' . $employee->first_name . ' ' . $employee->last_name;
        $newRole = Role::firstOrCreate(['name' => $dynamicRoleName]);
        $newRole->syncPermissions($role_has_permissions);

        $user->type = $role->name;
        $user->syncRoles([$newRole->name]);
        $user->save();

        // Save User Activity Here

        // Save User Activity Here
        $Gender = $request->filled('gender') ? Gender::find($request->gender) : null;
        $Shift = $request->filled('shift_id') ? Shift::find($request->shift_id) : null;
        $Department = $request->filled('department_id') ? Department::find($request->department_id) : null;
        $Position = $request->filled('designation_id') ? Position::find($request->designation_id) : null;
        $ReportToPosition = $request->filled('report_id') ? Position::find($request->report_id) : null;
        $ALternateReportToPosition = $request->filled('alternate_report_to') ? Position::find($request->alternate_report_to) : null;
        $Station = $request->filled('airports_id') ? Airport::find($request->airports_id) : null;

        $CreatedValue = [
            ['key' => 'First Name', 'value' =>  $request->filled('first_name') ? $request->input('first_name') : 'N/A'],
            ['key' => 'Last Name', 'value' =>  $request->filled('last_name') ? $request->input('last_name') : 'N/A'],
            ['key' => 'Full Name', 'value' =>  $request->filled('name') ? $request->input('name') : 'N/A'],
            ['key' => 'Date Of Birth', 'value' =>  $request->filled('dob') ? Carbon::parse($request->input('dob'))->format('Y-m-d') : 'N/A'],
            ['key' => 'Date Of Joining', 'value' =>  $request->filled('company_doj') ? Carbon::parse($request->input('company_doj'))->format('Y-m-d') : 'N/A'],
            ['key' => 'Email', 'value' =>  $request->filled('email') ? $request->input('email') : 'N/A'],
            ['key' => 'Password', 'value' =>  $request->filled('password') ? $request->input('password') : 'N/A'],
            ['key' => 'Annual Leave', 'value' =>  $request->filled('annual_leave') ? $request->input('annual_leave') : 'N/A'],
            ['key' => 'Max Hours', 'value' =>  $request->filled('max_hours') ? $request->input('max_hours') : 'N/A'],
            ['key' => 'Min Hours', 'value' =>  $request->filled('min_hours') ? $request->input('min_hours') : 'N/A'],
            ['key' => 'Gender', 'value' =>  $Gender != null ? $Gender->name : 'N/A'],
            ['key' => 'ID Card Number', 'value' =>  $request->filled('id_card') ? $request->input('id_card') : 'N/A'],
            ['key' => 'ID Card Expiry', 'value' =>  $request->filled('id_card_expiry') ? Carbon::parse($request->input('id_card_expiry'))->format('Y-m-d') : 'N/A'],
            ['key' => 'Address', 'value' =>  $request->filled('address') ? $request->input('address') : 'N/A'],
            ['key' => 'Employee ID', 'value' =>  $request->filled('employee_id') ? $request->input('employee_id') : 'N/A'],
            ['key' => 'Work Type', 'value' =>  $request->filled('work_type') ? $request->input('work_type') : 'N/A'],
            ['key' => 'Shift', 'value' =>  $Shift != null ? $Shift->shift_name : 'N/A'],
            ['key' => 'Phone', 'value' =>  $request->filled('phone') ? $request->input('phone') : 'N/A'],
            ['key' => 'Mobile (Personal)', 'value' =>  $request->filled('personal_mobile') ? $request->input('personal_mobile') : 'N/A'],
            ['key' => 'Mobile (Company)', 'value' =>  $request->filled('mobile_company') ? $request->input('mobile_company') : 'N/A'],
            ['key' => 'Emergency Contact Name', 'value' =>  $request->filled('emergency_contact_name') ? $request->input('emergency_contact_name') : 'N/A'],
            ['key' => 'Emergency Contact No', 'value' =>  $request->filled('emergency_contact_number') ? $request->input('emergency_contact_number') : 'N/A'],
            ['key' => 'Department', 'value' =>  $Department != null ? $Department->name : 'N/A'],
            ['key' => 'Position', 'value' =>  $Position != null ? $Position->name : 'N/A'],
            ['key' => 'Report To', 'value' =>  $ReportToPosition != null ? $ReportToPosition->name : 'N/A'],
            ['key' => 'Alternate Report To', 'value' =>  $ALternateReportToPosition != null ? $ALternateReportToPosition->name : 'N/A'],
            ['key' => 'Station/Airport', 'value' =>  $Station != null ? $Station->iata_code : 'N/A'],
            ['key' => 'Location (City)', 'value' =>  $request->filled('city') ? $request->input('city') : 'N/A'],
            ['key' => 'Company', 'value' =>  $request->filled('company') ? $request->input('company') : 'N/A'],
            ['key' => 'Contractor', 'value' =>  $request->filled('contractor') && $request->input('contractor') ? 'Yes' : 'No'],
        ];

        $module = Module::where('name', 'Add New Staff')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $request->filled('name') ? $request->input('name') : '',
            ]
        );



        // $employee->airports()->attach($request['airports_id']);
        // $daysOfWeek = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        // foreach ($daysOfWeek as $day) {

        //     // Create a new EmployeeNotAvailability instance for each day
        //     $availability = new EmployeeNotAvailability([
        //         'employee_id' => $employee->id,
        //         'days' => $day,
        //     ]);

        //     // Save the EmployeeNotAvailability instance
        //     $availability->save();
        // }

        if ($request->hasFile('document')) {
            foreach ($request->document as $key => $document) {

                $image_size = $request->file('document')[$key]->getSize();
                $result = Utility::updateStorageLimit(\Auth::user()->id, $image_size);

                if ($result == 1) {
                    $filenameWithExt = $request->file('document')[$key]->getClientOriginalName();
                    $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                    $extension = $request->file('document')[$key]->getClientOriginalExtension();
                    $fileNameToStore = $filename . '_' . time() . '.' . $extension;
                    $dir = 'uploads/document/';

                    $image_path = $dir . $fileNameToStore;

                    $path = \App\Models\Utility::upload_coustom_file($request, 'document', $fileNameToStore, $dir, $key, []);

                    if ($path['flag'] == 1) {
                        $url = $path['url'];
                    } else {
                        return redirect()->back()->with('error', __($path['msg']));
                    }
                    $employee_document = EmployeeDocument::create(
                        [
                            'employee_id' => $employee['employee_id'],
                            'document_id' => $key,
                            'document_value' => $path['url'],
                            'created_by' => \Auth::user()->creatorId(),
                        ]
                    );
                    $employee_document->save();
                }
            }
        }
        $setings = \App\Models\Utility::settings();
        if ($setings['new_employee'] == 1) {
            $department = Department::find($request['department_id']);
            $branch = Branch::find($request['branch_id']);
            $designation = Designation::find($request['designation_id']);
            $uArr = [
                'employee_email' => $user->email,
                'employee_password' => $request->password,
                'employee_name' => $request['name'],
                'employee_branch' => !empty($branch->name) ? $branch->name : '',
                'department_id' => !empty($department->name) ? $department->name : '',
                'designation_id' => !empty($designation->name) ? $designation->name : '',
            ];
            $resp = \App\Models\HRM\Utility::sendEmailTemplate('new_employee', [$user->id => $user->email], $uArr);

            return redirect('/hr/staff')->with('success', __('Employee created.') . ((!empty($resp) && $resp['is_success'] == false && !empty($resp['error'])) ? '<br> <span class="text-danger">' . $resp['error'] . '</span>' : '') . ((isset($result) && $result != 1) ? '<br> <span class="text-danger">' . $result . '</span>' : ''));
        }
        return redirect('/hr/staff')->with('success', __('Employee created.'));
        // return redirect()->route('employee.index')->with('success', __('Employee created.') . ((isset($result) && $result != 1) ? '<br> <span class="text-danger">' . $result . '</span>' : ''));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function getRole(Position $position)
    {
        return response()->json([
            'role' => $position->role
        ]);
    }

    public function hrLeaveDetails($id)
    {

        $id = Crypt::decrypt($id);

        // if (\Auth::user()->can('Edit Employee')) {
        $documents = Document::where('created_by', \Auth::user()->id)->get();
        $branches = Branch::where('created_by', \Auth::user()->id)->get()->pluck('name', 'id');
        $departments = Department::get()->pluck('name', 'id');
        $positionName = Department::get()->pluck('name', 'id');
        //$designations = Designation::where('created_by', \Auth::user()->id)->get()->pluck('name', 'id');
        $employee = Employee::find($id);

        $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);
        $assets = Asset::where('employee_id', '=', $id)->get();
        $userDetail = Employee::with('user', 'airports')->find($id);
        // Employee Leave Request
        $user = \Auth::user();

        $pendingLeaves = LeaveApproval::where(function ($query) use ($user) {
            $query->where('leave_approved_by', $user->id)
                ->orWhere('leave_override', $user->id);
        })
            ->where('status', 'Pending')
            ->where('level', 1)
            ->with('leave', 'leave.employee', 'leave.leaveType')
            ->get();
        $pendingApprovalDeclineLeaves = LeaveApproval::where(function ($query) use ($user) {
            $query->where('final_approver', $user->id);
        })
            ->where(function ($query) {
                $query->where('status', 'Approved')
                    ->orWhere('status', 'Declined');
            })
            ->where('level', 1)
            ->with('leave', 'leave.employee', 'leave.leaveType')
            ->get();

        $reviewOverridenLeaves = LeaveApproval::where(function ($query) use ($user) {
            $query->where('leave_approved_by', $user->id)
                ->orWhere('final_approver', $user->id)
                ->orWhere('leave_override', $user->id);
        })
            ->where('level', 3)
            ->with('leave', 'leave.employee', 'leave.leaveType')
            ->get();

        $inlineLeaves = LeaveApproval::where(function ($query) use ($user) {
            $query->where('final_approver', $user->id);
        })
            ->where('status', 'Pending')
            ->where('level', 1)
            ->with('leave', 'leave.employee', 'leave.leaveType')
            ->get();

        $approvedLeaves = LeaveApproval::where(function ($query) use ($user) {
            $query->where('leave_approved_by', $user->id)
                ->orWhere('final_approver', $user->id)
                ->orWhere('leave_override', $user->id);
        })
            ->where('status', 'Approved')
            ->with('leave', 'leave.employee', 'leave.leaveType')
            ->get();

        $finalApprovalApprovedLeaves = LeaveApproval::where(function ($query) use ($user) {
            $query->where('final_approver', $user->id);
        })
            ->where('status', 'Approved')
            ->where('level', 2)
            ->with('leave', 'leave.employee', 'leave.leaveType')
            ->get();

        $declinedLeaves = LeaveApproval::where(function ($query) use ($user) {
            $query->where('leave_approved_by', $user->id)
                ->orWhere('final_approver', $user->id)
                ->orWhere('leave_override', $user->id);
        })
            ->where('status', 'Declined')
            ->with('leave', 'leave.employee', 'leave.leaveType')
            ->get();

        $finalApprovalDeclinedLeaves = LeaveApproval::where(function ($query) use ($user) {
            $query->where('final_approver', $user->id);
        })
            ->where('status', 'Declined')
            ->where('level', 2)
            ->with('leave', 'leave.employee', 'leave.leaveType')
            ->get();

        $voidLeaves = LeaveApproval::where(function ($query) use ($user) {
            $query->where('leave_approved_by', $user->id)
                ->orWhere('final_approver', $user->id)
                ->orWhere('leave_override', $user->id);
        })
            ->where('status', 'Cancelled')
            ->with('leave', 'leave.employee', 'leave.leaveType')
            ->get();
        $allLeaves = LeaveApproval::where(function ($query) use ($user) {
            $query->where('leave_approved_by', $user->id)
                ->orWhere('final_approver', $user->id)
                ->orWhere('leave_override', $user->id);
        })
            ->with('leave', 'leave.employee', 'leave.leaveType')
            ->get();

        // End Employee Leave Request

        // Show Attandanc
        //            $attendances = Attendance::where('employee_id', $id)
        //                ->with(['employee']) // Load related data
        //                ->get();


        $designations = Position::get()->pluck('name', 'id');
        // dd($designations);
        $reportto = Employee::with('user')->where('id', $userDetail->report_id)->first();

        $employeenotavailability = EmployeeNotAvailability::where('employee_id', $id)->where('from_date_time', '=', null)
            ->where('to_date_time', '=', null)
            ->orderByRaw("FIELD(days, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')")
            ->orderBy('time_index')
            ->get();

        $employeenotavailabilityDate = EmployeeNotAvailability::where('employee_id', $id)->where('from_date_time', '!=', null)
            ->orwhere('to_date_time', '!=', null)
            ->orderBy('time_index')
            ->get();
        $leaves = LocalLeave::where('employee_id', '=', $id)->with(['employees', 'leaveType'])->get();

        $allLeaveQuery = LocalLeave::query()
            ->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
            ->where('hrm_leaves.employee_id', $id)
            ->select('hrm_leaves.*', \DB::raw('MAX(leave_approvals.leave_approved_by) as leave_approved_by')) // Using MAX to handle the non-aggregated column
            ->withTrashed()
            ->groupBy('hrm_leaves.id'); // Group by hrm_leaves.id to ensure unique results

        $allLeave = $allLeaveQuery->get(); // Execute the query and retrieve the results

        $airports = DB::table('airports')->where('handling_airport', 1)->get();
        $companies = Company::where('status', 1)->get();

        $employees_airport = Employee::whereHas('airports', function ($query) {
            $query->where('handling_airport', 1);
        })->with('airports')->get();
        $allAirports = Airport::where('handling_airport', 1)->get();

        $users = Employee::with(['designation', 'branch'])->where('designated_approver', 1)->get();
        $employeeassets = Employee::where('id', '=', $id)->get()->pluck('name', 'id');

        $reportToPositionId = $userDetail->report_id;

        //   Fetch employees reporting to these positions
        $employeesReportingTo = Employee::where('designation_id', $reportToPositionId)
            // ->where('user_id','!=',$id)
            ->first();
        $leavetypes = LeaveType::get();
        $day_off = EmployeeOffDay::where('employee_id', $id)->first();
        $user = \Auth::user();



        return view(
            'pages.apps.hr-module.staff-list.roaster-profile.my_leave_information',
            compact(
                'positionName',
                'allLeave',
                'employeesReportingTo',
                'employeeassets',
                'users',
                'allAirports',
                'employees_airport',
                'companies',
                'reportto',
                'airports',
                'leaves',
                'employeenotavailability',
                'employeenotavailabilityDate',
                'userDetail',
                'assets',
                'employee',
                'employeesId',
                'branches',
                'departments',
                'designations',
                'documents',
                'leavetypes',
                'pendingLeaves',
                'pendingApprovalDeclineLeaves',
                'reviewOverridenLeaves',
                'inlineLeaves',
                'approvedLeaves',
                'declinedLeaves',
                'voidLeaves',
                'allLeaves',
                'finalApprovalApprovedLeaves',
                'finalApprovalDeclinedLeaves',
                'day_off'
            )
        );
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }

    }

    //    public function edit($id)
    //    {
    //        $id = Crypt::decrypt($id);
    //
    //        // if (\Auth::user()->can('Edit Employee')) {
    //        $documents = Document::where('created_by', \Auth::user()->id)->get();
    //        $branches = Branch::where('created_by', \Auth::user()->id)->get()->pluck('name', 'id');
    //        $departments = Department::get()->pluck('name', 'id');
    //        $positionName = Department::get()->pluck('name', 'id');
    //        //$designations = Designation::where('created_by', \Auth::user()->id)->get()->pluck('name', 'id');
    //        $employee = Employee::find($id);
    //
    //        $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);
    //        $assets = Asset::where('employee_id', '=', $id)->get();
    //        $userDetail = Employee::with('user', 'airports')->find($id);
    //        // Employee Leave Request
    //        $user = \Auth::user();
    //
    //        $pendingLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('leave_approved_by', $user->id)
    //                ->orWhere('leave_override', $user->id);
    //        })
    //            ->where('status', 'Pending')
    //            ->where('level', 1)
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //        $pendingApprovalDeclineLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('final_approver', $user->id);
    //        })
    //            ->where(function ($query) {
    //                $query->where('status', 'Approved')
    //                    ->orWhere('status', 'Declined');
    //            })
    //            ->where('level', 1)
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $reviewOverridenLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('leave_approved_by', $user->id)
    //                ->orWhere('final_approver', $user->id)
    //                ->orWhere('leave_override', $user->id);
    //        })
    //            ->where('level', 3)
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $inlineLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('final_approver', $user->id);
    //        })
    //            ->where('status', 'Pending')
    //            ->where('level', 1)
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $approvedLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('leave_approved_by', $user->id)
    //                ->orWhere('final_approver', $user->id)
    //                ->orWhere('leave_override', $user->id);
    //        })
    //            ->where('status', 'Approved')
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $finalApprovalApprovedLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('final_approver', $user->id);
    //        })
    //            ->where('status', 'Approved')
    //            ->where('level', 2)
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $declinedLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('leave_approved_by', $user->id)
    //                ->orWhere('final_approver', $user->id)
    //                ->orWhere('leave_override', $user->id);
    //        })
    //            ->where('status', 'Declined')
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $finalApprovalDeclinedLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('final_approver', $user->id);
    //        })
    //            ->where('status', 'Declined')
    //            ->where('level', 2)
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $voidLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('leave_approved_by', $user->id)
    //                ->orWhere('final_approver', $user->id)
    //                ->orWhere('leave_override', $user->id);
    //        })
    //            ->where('status', 'Cancelled')
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //        $allLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('leave_approved_by', $user->id)
    //                ->orWhere('final_approver', $user->id)
    //                ->orWhere('leave_override', $user->id);
    //        })
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //
    //
    //
    //        $designations = Position::get()->pluck('name', 'id');
    //        // dd($designations);
    //        $reportto = Employee::with('user')->where('id', $userDetail->report_id)->first();
    //
    //        $employeenotavailability = EmployeeNotAvailability::where('employee_id', $id)->where('from_date_time', '=', null)
    //            ->where('to_date_time', '=', null)
    //            ->orderByRaw("FIELD(days, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')")
    //            ->orderBy('time_index')
    //            ->get();
    //
    //        $employeenotavailabilityDate = EmployeeNotAvailability::where('employee_id', $id)->where('from_date_time', '!=', null)
    //            ->orwhere('to_date_time', '!=', null)
    //            ->orderBy('time_index')
    //            ->get();
    //        //     dd($employeenotavailabilityDate,$id);
    //        $employeenotavailabilityDate = EmployeeNotAvailability::where('employee_id', $id)
    //            ->where(function ($query) {
    //                $query->where('from_date_time', '!=', null)
    //                    ->orWhere('to_date_time', '!=', null);
    //            })
    //            ->orderBy('time_index')
    //            ->get();
    //        // dd($employeenotavailabilityDate,$id);
    //        $leaves = LocalLeave::where('employee_id', '=', $id)->with(['employees', 'leaveType'])->get();
    //
    ////        $allLeaveQuery = LocalLeave::query()
    ////            ->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
    ////            ->where('hrm_leaves.employee_id', $id)
    ////            ->select('hrm_leaves.*', \DB::raw('MAX(leave_approvals.leave_approved_by) as leave_approved_by')) // Using MAX to handle the non-aggregated column
    ////            ->withTrashed()
    ////            ->groupBy('hrm_leaves.id'); // Group by hrm_leaves.id to ensure unique results
    ////
    ////        $allLeave = $allLeaveQuery->get(); // Execute the query and retrieve the results
    //
    //        $airports = DB::table('airports')->where('handling_airport', 1)->get();
    //        $companies = Company::where('status', 1)->get();
    //
    //        $employees_airport = Employee::whereHas('airports', function ($query) {
    //            $query->where('handling_airport', 1);
    //        })->with('airports')->get();
    //
    //        $allAirports = Airport::where('handling_airport', 1)
    //            ->orwhere('handling_airport', 2)->get();
    //        $users = Employee::with(['designation', 'branch'])->where('designated_approver', 1)->get();
    //        $employeeassets = Employee::where('id', '=', $id)->get()->pluck('name', 'id');
    //
    //        $reportToPositionId = $userDetail->report_id;
    //
    //        //   Fetch employees reporting to these positions
    //        $employeesReportingTo = Employee::where('designation_id', $reportToPositionId)
    //            // ->where('user_id','!=',$id)
    //            ->first();
    //        $leavetypes = LeaveType::get();
    //        $day_off = EmployeeOffDay::where('employee_id', $id)->first();
    //        $user = \Auth::user();
    //
    //
    //        if ($user->type === 'user') {
    //            return view('pages.apps.hr-module.staff-list.user-profile.user-view-profile', compact(
    //                'positionName',
    //                'employeesReportingTo',
    //                'employeeassets',
    //                'users',
    //                'allAirports',
    //                'employees_airport',
    //                'companies',
    //                'reportto',
    //                'airports',
    //                'leaves',
    //                'employeenotavailability',
    //                'employeenotavailabilityDate',
    //                'userDetail',
    //                'assets',
    //                'employee',
    //                'employeesId',
    //                'branches',
    //                'departments',
    //                'designations',
    //                'documents',
    //                'leavetypes',
    //                'pendingLeaves',
    //                'pendingApprovalDeclineLeaves',
    //                'reviewOverridenLeaves',
    //                'inlineLeaves',
    //                'approvedLeaves',
    //                'declinedLeaves',
    //                'voidLeaves',
    //                'allLeaves',
    //                'finalApprovalApprovedLeaves',
    //                'finalApprovalDeclinedLeaves',
    //                'day_off'
    //            ));
    //        } elseif ($user->type === 'roaster') {
    //            return view('pages.apps.hr-module.staff-list.roaster-profile.roaster-view-profile', compact(
    //                'positionName',
    //                'employeesReportingTo',
    //                'employeeassets',
    //                'users',
    //                'allAirports',
    //                'employees_airport',
    //                'companies',
    //                'reportto',
    //                'airports',
    //                'leaves',
    //                'employeenotavailability',
    //                'employeenotavailabilityDate',
    //                'userDetail',
    //                'assets',
    //                'employee',
    //                'employeesId',
    //                'branches',
    //                'departments',
    //                'designations',
    //                'documents',
    //                'leavetypes',
    //                'pendingLeaves',
    //                'pendingApprovalDeclineLeaves',
    //                'reviewOverridenLeaves',
    //                'inlineLeaves',
    //                'approvedLeaves',
    //                'declinedLeaves',
    //                'voidLeaves',
    //                'allLeaves',
    //                'finalApprovalApprovedLeaves',
    //                'finalApprovalDeclinedLeaves',
    //                'day_off'
    //            ));
    //        } else {
    //            return view('pages.apps.hr-module.staff-list.edit', compact(
    //                'positionName',
    //                'employeesReportingTo',
    //                'employeeassets',
    //                'users',
    //                'allAirports',
    //                'employees_airport',
    //                'companies',
    //                'reportto',
    //                'airports',
    //                'leaves',
    //                'employeenotavailability',
    //                'employeenotavailabilityDate',
    //                'userDetail',
    //                'assets',
    //                'employee',
    //                'employeesId',
    //                'branches',
    //                'departments',
    //                'designations',
    //                'documents',
    //                'leavetypes',
    //                'pendingLeaves',
    //                'pendingApprovalDeclineLeaves',
    //                'reviewOverridenLeaves',
    //                'inlineLeaves',
    //                'approvedLeaves',
    //                'declinedLeaves',
    //                'voidLeaves',
    //                'allLeaves',
    //                'finalApprovalApprovedLeaves',
    //                'finalApprovalDeclinedLeaves',
    //                'day_off'
    //            ));
    //        }
    //    }
    //    public function userProile($id)
    //    {
    //        // return view('pages.apps.hr-module.staff-profile.user-profile');
    //        $id = Crypt::decrypt($id);
    //
    //        // if (\Auth::user()->can('Edit Employee')) {
    //        $documents = Document::where('created_by', \Auth::user()->id)->get();
    //        $branches = Branch::where('created_by', \Auth::user()->id)->get()->pluck('name', 'id');
    //        $departments = Department::get()->pluck('name', 'id');
    //        $positionName = Department::get()->pluck('name', 'id');
    //        //$designations = Designation::where('created_by', \Auth::user()->id)->get()->pluck('name', 'id');
    //        $employee = Employee::find($id);
    //
    //        $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);
    //        $assets = Asset::where('employee_id', '=', $id)->get();
    //        $userDetail = Employee::with('user', 'airports')->find($id);
    //        // Employee Leave Request
    //        $user = \Auth::user();
    //
    //        $pendingLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('leave_approved_by', $user->id)
    //                ->orWhere('leave_override', $user->id);
    //        })
    //            ->where('status', 'Pending')
    //            ->where('level', 1)
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //        $pendingApprovalDeclineLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('final_approver', $user->id);
    //        })
    //            ->where(function ($query) {
    //                $query->where('status', 'Approved')
    //                    ->orWhere('status', 'Declined');
    //            })
    //            ->where('level', 1)
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $reviewOverridenLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('leave_approved_by', $user->id)
    //                ->orWhere('final_approver', $user->id)
    //                ->orWhere('leave_override', $user->id);
    //        })
    //            ->where('level', 3)
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $inlineLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('final_approver', $user->id);
    //        })
    //            ->where('status', 'Pending')
    //            ->where('level', 1)
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $approvedLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('leave_approved_by', $user->id)
    //                ->orWhere('final_approver', $user->id)
    //                ->orWhere('leave_override', $user->id);
    //        })
    //            ->where('status', 'Approved')
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $finalApprovalApprovedLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('final_approver', $user->id);
    //        })
    //            ->where('status', 'Approved')
    //            ->where('level', 2)
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $declinedLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('leave_approved_by', $user->id)
    //                ->orWhere('final_approver', $user->id)
    //                ->orWhere('leave_override', $user->id);
    //        })
    //            ->where('status', 'Declined')
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $finalApprovalDeclinedLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('final_approver', $user->id);
    //        })
    //            ->where('status', 'Declined')
    //            ->where('level', 2)
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        $voidLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('leave_approved_by', $user->id)
    //                ->orWhere('final_approver', $user->id)
    //                ->orWhere('leave_override', $user->id);
    //        })
    //            ->where('status', 'Cancelled')
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //        $allLeaves = LeaveApproval::where(function ($query) use ($user) {
    //            $query->where('leave_approved_by', $user->id)
    //                ->orWhere('final_approver', $user->id)
    //                ->orWhere('leave_override', $user->id);
    //        })
    //            ->with('leave', 'leave.employee', 'leave.leaveType')
    //            ->get();
    //
    //        // End Employee Leave Request
    //
    //        // Show Attandanc
    //        //            $attendances = Attendance::where('employee_id', $id)
    //        //                ->with(['employee']) // Load related data
    //        //                ->get();
    //
    //
    //        $designations = Position::get()->pluck('name', 'id');
    //        // dd($designations);
    //        $reportto = Employee::with('user')->where('id', $userDetail->report_id)->first();
    //
    //        $employeenotavailability = EmployeeNotAvailability::where('employee_id', $id)->where('from_date_time', '=', null)
    //            ->where('to_date_time', '=', null)
    //            ->orderByRaw("FIELD(days, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')")
    //            ->orderBy('time_index')
    //            ->get();
    //
    //        $employeenotavailabilityDate = EmployeeNotAvailability::where('employee_id', $id)->where('from_date_time', '!=', null)
    //            ->orwhere('to_date_time', '!=', null)
    //            ->orderBy('time_index')
    //            ->get();
    //
    //        $leaves = LocalLeave::where('employee_id', '=', $id)->with(['employees', 'leaveType'])->get();
    //
    //        $allLeaveQuery = LocalLeave::query()
    //            ->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
    //            ->where('hrm_leaves.employee_id', $id)
    //            ->select('hrm_leaves.*', \DB::raw('MAX(leave_approvals.leave_approved_by) as leave_approved_by')) // Using MAX to handle the non-aggregated column
    //            ->withTrashed()
    //            ->groupBy('hrm_leaves.id'); // Group by hrm_leaves.id to ensure unique results
    //
    //        $allLeave = $allLeaveQuery->get(); // Execute the query and retrieve the results
    //
    //        $airports = DB::table('airports')->where('handling_airport', 1)->get();
    //        $companies = Company::where('status', 1)->get();
    //
    //        $employees_airport = Employee::whereHas('airports', function ($query) {
    //            $query->where('handling_airport', 1);
    //        })->with('airports')->get();
    //        $allAirports = Airport::where('handling_airport', 1)->get();
    //        $users = Employee::with(['designation', 'branch'])->where('designated_approver', 1)->get();
    //        $employeeassets = Employee::where('id', '=', $id)->get()->pluck('name', 'id');
    //
    //        $reportToPositionId = $userDetail->report_id;
    //
    //        //   Fetch employees reporting to these positions
    //        $employeesReportingTo = Employee::where('designation_id', $reportToPositionId)
    //            // ->where('user_id','!=',$id)
    //            ->first();
    //        // dd($employeesReportingTo);
    //
    //        $leavetypes = LeaveType::get();
    //
    //        $day_off = EmployeeOffDay::where('employee_id', $id)->first();
    //        return view('pages.apps.hr-module.staff-profile.user-profile', compact(
    //            'positionName',
    //            'allLeave',
    //            'employeesReportingTo',
    //            'employeeassets',
    //            'users',
    //            'allAirports',
    //            'employees_airport',
    //            'companies',
    //            'reportto',
    //            'airports',
    //            'leaves',
    //            'employeenotavailability',
    //            'employeenotavailabilityDate',
    //            'userDetail',
    //            'assets',
    //            'employee',
    //            'employeesId',
    //            'branches',
    //            'departments',
    //            'designations',
    //            'documents',
    //            'leavetypes',
    //            'pendingLeaves',
    //            'pendingApprovalDeclineLeaves',
    //            'reviewOverridenLeaves',
    //            'inlineLeaves',
    //            'approvedLeaves',
    //            'declinedLeaves',
    //            'voidLeaves',
    //            'allLeaves',
    //            'finalApprovalApprovedLeaves',
    //            'finalApprovalDeclinedLeaves',
    //            'day_off'
    //        ));
    //        // } else {
    //        //     return redirect()->back()->with('error', __('Permission denied.'));
    //        // }
    //    }

    public function modulepermission($id)
    {

        $id = Crypt::decrypt($id);

        // if (\Auth::user()->can('Edit Employee')) {
        $documents = Document::where('created_by', \Auth::user()->creatorId())->get();
        $branches = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $departments = Department::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $designations = Designation::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $employee = Employee::find($id);
        $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);
        $assets = Asset::where('created_by', '=', \Auth::user()->creatorId())->get();
        // dd($assets );
        $userDetail = Employee::with('user', 'user.airport', 'user.staffAirlineServices')->find($id);
        $employeenotavailability = EmployeeNotAvailability::where('employee_id', $id)->get();

        $leaves = LocalLeave::where('employee_id', '=', $id)->with(['employees', 'leaveType'])->get();

        $instance = Airline::query()->orderBy('picture', 'desc');

        // if ($request->has('filter_status')) {
        //     $instance->whereActive($request->get('filter_status'));
        // } else {
        //     $instance->whereActive('Y');
        // }
        $services = Service::distinct('abbr')->get();
        $airlineData = Airline::with('country')
            ->orderByDesc('picture')->get();

        // return view('assets.index', compact('assets'));
        return view('employee.module-permission', compact('airlineData', 'services', 'instance', 'leaves', 'employeenotavailability', 'userDetail', 'assets', 'employee', 'employeesId', 'branches', 'departments', 'designations', 'documents'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function staffservice($id)
    {

        $id = Crypt::decrypt($id);

        // // if (\Auth::user()->can('Edit Employee')) {
        // $documents = Document::where('created_by', \Auth::user()->creatorId())->get();
        // $branches = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        // $departments = Department::get()->pluck('name', 'id');
        // $designations = Designation::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        // $employee = Employee::find($id);
        // // $employeesId = \Auth::user()->employee->idFormat($employee->employee_id);
        // $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);
        // $assets = Asset::where('created_by', '=', \Auth::user()->creatorId())->get();
        // // dd($assets );
        // $userDetail = Employee::with('user', 'user.airport', 'user.staffAirlineServices')->find($id);
        // $employeenotavailability = EmployeeNotAvailability::where('employee_id', $id)->get();

        // $leaves = LocalLeave::where('employee_id', '=', $id)->with(['employees', 'leaveType'])->get();

        // $instance = Airline::query()->orderBy('picture', 'desc');

        // // if ($request->has('filter_status')) {
        // //     $instance->whereActive($request->get('filter_status'));
        // // } else {
        // //     $instance->whereActive('Y');
        // // }
        // $services = Service::distinct('abbr')->get();

        // $staffAirlineSlaIds = DB::table('staff_airline_slas')
        //     ->where('staff_id', $employee->user_id)
        //     // ->groupBy('staff_id')
        //     ->pluck('airline_id')
        //     ->toArray();
        // $airlineData = Airline::with('country', 'airlineSlas')
        //     ->orderByDesc('picture')
        //     ->whereIn('id', $staffAirlineSlaIds)
        //     ->get();
        // // dd($airlineData);
        // $employees_airports = DB::table('client_airport_airline_mapping as caam')
        //     ->join('airports as a', 'caam.airport_id', '=', 'a.id')
        //     ->join('users as u', 'u.airport_id', '=', 'a.id')
        //     ->join('hrm_employees as e', 'e.user_id', '=', 'u.id')
        //     ->select('e.id as employee_id', 'a.iata_code as airport_iata', DB::raw('CONCAT(e.first_name, " ", e.last_name) as employee_name'))
        //     ->whereIn('caam.airline_id', $staffAirlineSlaIds)
        //     // ->whereNotIn('u.id', $staffAirlineSlaIds)
        //     ->get();
        // // dd($airlineData[0]->airlineSlas);
        // $userDetail = Employee::with('user', 'airports')->find($id);
        // $reportToPositionId = $userDetail->report_id;
        // $employeesReportingTo = Employee::where('report_id', $reportToPositionId)
        //     ->where('id', '!=', $id)
        //     ->first();
        // $staffapproservices = Service::select('name', 'id', 'abbr')->get();

        // $staff_airline_ids = StaffAirport::where('employee_id', $id)->pluck('airline_id');
        // //    dd($staff_airline_ids->isNotEmpty());
        // if ($staff_airline_ids->isNotEmpty()) {
        //     $airlineId = Airline::where('id', $staff_airline_ids[0])->first(['id', 'name']);

        //     $airlineAirportMappingIds = ClientAirportAirlineMapping::where('airline_id', $airlineId->id)->pluck('airport_id')->toArray();
        //     $airlineAirports = Airport::select('id', 'name', 'iata_code', 'icao_code')->whereIn('id', $airlineAirportMappingIds)->get();
        //     $customOrder = ['CKIN', 'CKIN-T', 'Gate', 'GATE-T', 'Admn', 'ADMN-T', 'SPVR', 'SPVR-T', 'TRC', 'TRC-T', 'LOFO', 'LOFO-T'];
        //     $query = AirlineSlaService::query();

        //     $query->with('airlineSlaServiceConfigs');

        //     $query->whereHas('airlineSla', function ($subquery) use ($airlineId, $airlineAirportMappingIds) {
        //         $subquery->where('airline_id', $airlineId->id);
        //         if ($airlineAirportMappingIds && $airlineAirportMappingIds != 'all_airports') {
        //             $subquery->whereIn('airport_id', $airlineAirportMappingIds);
        //         }
        //     });
        //     $orderByCase = [];
        //     foreach ($customOrder as $index => $abbr) {
        //         $orderByCase[] = "WHEN abbr = '{$abbr}' THEN {$index}";
        //     }

        //     $orderByQuery = implode(' ', $orderByCase);

        //     $staffServiceedit = $query->where('status', 'Active')
        //         ->orderByRaw("CASE {$orderByQuery} ELSE 99 END") // Use ELSE for items not in the array
        //         ->get();

        //     $airport_ids = DB::table('airline_sla')->where('airline_id', $airlineId->id)->distinct()->pluck('airport_id')->toArray();
        //     $staffServiceedit_ids = DB::table('airline_sla')
        //         ->whereIn('airport_id', $airport_ids)
        //         ->where('airline_id', $airlineId->id)
        //         ->pluck('service_id')
        //         ->toArray();

        //     $staffServiceedit = DB::table('services')
        //         ->whereIn('id', $staffServiceedit_ids)
        //         ->get();

        //     $servicesGroupedByUser = DB::table('staff_airline_slas')
        //         ->where('airline_id', $airlineId->id)
        //         ->select('service_id')
        //         ->groupBy('service_id')
        //         ->pluck('service_id')
        //         ->toArray();
        // }




        // // Create a CASE statement for ordering


        return view('pages.apps.hr-module.staff-list.staff-services');


        // return compact('staffAirlineSlaIds', 'staffapproservices', 'employees_airports', 'employeesReportingTo', 'airlineData', 'services', 'instance', 'leaves', 'employeenotavailability', 'userDetail', 'assets', 'employee', 'employeesId', 'branches', 'departments', 'designations', 'documents');

        // return view('assets.index', compact('assets'));
        // return view('pages.apps.hr-module.staff-list.staff-services', compact('staffAirlineSlaIds', 'staffapproservices', 'employees_airports', 'employeesReportingTo', 'airlineData', 'services', 'instance', 'leaves', 'employeenotavailability', 'userDetail', 'assets', 'employee', 'employeesId', 'branches', 'departments', 'designations', 'documents'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function storeStaffservice(Request $request)
    {
        // $validatedData = $request->validate([
        //     'airport_id' => 'required|exists:airports,id',
        // ], [
        //     'airport_id.required' => 'The staff has not been allocated to any airport.',
        //     'airport_id.exists' => 'The selected airport is invalid or does not exist.',
        // ]);

        $isChecked = $request->input('isChecked') === 'true';

        $data = [
            'staff_id' => $request->input('staff_id'),
            'service_id' => $request->input('service_id'),
            'airline_id' => $request->input('airline_id'),
            // 'airport_id' => $request->input('airport_id'),
        ];

        if ($isChecked) {
            // Save the record if isChecked is true
            StaffAirlineSla::create($data);
            return response()->json(['message' => 'Service updated'], 200);
        } else {
            // Remove the record if isChecked is false
            StaffAirlineSla::where($data)->delete();
            return response()->json(['message' => 'Service updated'], 200);
        }
    }


    public function storeStaffAllServices(Request $request)
    {
        // dd($request->all());
        foreach ($request->allCheckboxes as $data) {
            $isChecked = $data['isChecked'];

            $recordData = [
                'staff_id' => $data['userId'],
                'service_id' => $data['serviceId'],
                'airline_id' => $data['airlineId'],
                'airport_id' => $data['airportId'], // Include airport_id
            ];

            // Check if the record exists in the staff_airport table

            if ($isChecked) {
                // $employeeId = Employee::select('id')->where('user_id', $data['userId'])->first();

                $recordDataStaff = [
                    'employee_id' => $data['userId'],
                    'airline_id' => $data['airlineId'],
                    'airport_id' => $data['airportId'], // Include airport_id
                ];

                $exists = StaffAirport::where([
                    'employee_id' => $recordDataStaff['employee_id'],
                    'airline_id' => $recordDataStaff['airline_id'],
                    'airport_id' => $recordDataStaff['airport_id']
                ])->exists();


                // Insert into staff_airline_slas table
                StaffAirlineSla::updateOrCreate($recordData);
                if (!$exists) {
                    // Insert into staff_airport table if not exists
                    StaffAirport::create($recordDataStaff);
                }
            } else {
                // Delete the record if the checkbox is unchecked
                StaffAirlineSla::where($recordData)->delete();
            }
        }


        Flasher::addSuccess('Service updated.');

        return response()->json(['success' => 'Service updated'], 200);
    }




    public function update(Request $request, $id)
    {


        // if (\Auth::user()->can('Edit Employee')) {
        $validator = \Validator::make(
            $request->all(),
            [
                'name' => 'required',
                //                'dob' => 'required',
                // 'gender' => 'required',
                // 'phone' => 'required|numeric',
                'address' => 'required',
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        $employee = Employee::findOrFail($id);

        if ($request->document) {

            foreach ($request->document as $key => $document) {
                $employee_document = EmployeeDocument::where('employee_id', $employee->employee_id)->where('document_id', $key)->first();
                if (!empty($document)) {

                    //storage limit
                    $dir = 'uploads/document/';
                    $file_path = $dir . $employee_document->document_value;
                    $image_size = $request->file('document')[$key]->getSize();
                    $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $image_size);

                    if ($result == 1) {
                        Utility::changeStorageLimit(\Auth::user()->creatorId(), $file_path);

                        $filenameWithExt = $request->file('document')[$key]->getClientOriginalName();
                        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                        $extension = $request->file('document')[$key]->getClientOriginalExtension();
                        $fileNameToStore = $filename . '_' . time() . '.' . $extension;
                        $dir = 'uploads/document/';

                        $image_path = $dir . $fileNameToStore;

                        $path = \App\Models\Utility::upload_coustom_file($request, 'document', $fileNameToStore, $dir, $key, []);
                        if (!empty($employee_document)) {
                            if ($employee_document->document_value) {
                                \File::delete(storage_path('uploads/document/' . $employee_document->document_value));
                            }
                            $employee_document->document_value = $fileNameToStore;
                            $employee_document->save();
                        } else {
                            $employee_document = new EmployeeDocument();
                            $employee_document->employee_id = $employee->employee_id;
                            $employee_document->document_id = $key;
                            $employee_document->document_value = $fileNameToStore;
                            $employee_document->save();
                        }

                        if ($path['flag'] == 1) {
                            $url = $path['url'];
                        } else {
                            return redirect()->back()->with('error', __($path['msg']));
                        }
                    }
                }
            }
        }

        $employee = Employee::findOrFail($id);
        $input = $request->all();
        $employee->fill($input)->save();
        if ($request->salary) {
            return redirect()->route('setsalary.index')->with('success', 'Employee updated.');
        }

        if (\Auth::user()->type != 'employee') {
            // return redirect()->route('employee.index')->with('success', 'Employee updated.');
            return redirect()->route('employee.index')->with('success', __('Employee updated.') . ((isset($result) && $result != 1) ? '<br> <span class="text-danger">' . $result . '</span>' : ''));
        } else {
            return redirect()->route('employee.show', \Illuminate\Support\Facades\Crypt::encrypt($employee->id))->with('success', __('Employee updated.') . ((isset($result) && $result != 1) ? '<br> <span class="text-danger">' . $result . '</span>' : ''));
        }
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function destroy($id)
    {

        // if (Auth::user()->can('Delete Employee')) {
        $employee = Employee::findOrFail($id);
        $user = User::where('id', '=', $employee->user_id)->first();
//        $emp_documents = EmployeeDocument::where('employee_id', $employee->employee_id)->get();
//        $ContractEmployee = Contract::where('employee_name', '=', $employee->user_id)->get();
        //        $payslips = PaySlip::where('created_by', $id)->get();

        $employee->deleted_at =  now();
        $user->deleted_at =  now();
        $employee->save();
        $user->save();
        //        $employee->delete();
        //        $user->delete();

//        foreach ($ContractEmployee as $contractdelete) {
//            $contractdelete->delete();
//        }

        //        foreach ($payslips as $payslip) {
        //            $payslip->delete();
        //        }

//        $dir = storage_path('uploads/document/');
//        foreach ($emp_documents as $emp_document) {
//
//            $emp_document->delete();
//            // \File::delete(storage_path('uploads/document/' . $emp_document->document_value));
//            if (!empty($emp_document->document_value)) {
//
//                $file_path = 'uploads/document/' . $emp_document->document_value;
//                $result = Utility::changeStorageLimit(\Auth::user()->creatorId(), $file_path);
//
//                // unlink($dir . $emp_document->document_value);
//            }
//        }

        Flasher::addSuccess('Employee deleted.');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);


        //        return redirect('/hr/staff')->with('success', 'Employee deleted.');
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }


    public function show($id)
    {

        // if (\Auth::user()->can('Show Employee')) {
        try {
            $empId = \Illuminate\Support\Facades\Crypt::decrypt($id);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', __('Employee not avaliable'));
        }
        $documents = Document::where('created_by', \Auth::user()->creatorId())->get();
        $branches = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $departments = Department::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $designations = Designation::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $employee = Employee::find($empId);
        $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);
        $empId = Crypt::decrypt($id);

        //     $employee     = Employee::find($empId);
        // $branch= Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');

        return view('employee.show', compact('employee', 'employeesId', 'branches', 'departments', 'designations', 'documents'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }


    function employeeNumber()
    {
        $latest = Employee::where('created_by', '=', \Auth::user()->creatorId())->latest('id')->first();
        if (!$latest) {
            return 1;
        }

        return $latest->id + 1;
    }

    public function export()
    {
        $name = 'employee_' . date('Y-m-d i:h:s');
        $data = Excel::download(new EmployeesExport(), $name . '.xlsx');


        return $data;
    }

    public function importFile()
    {

        return view('pages.apps.hr-module.staff-list.hr.import');
    }

    public function import(Request $request)
    {
        $rules = [
            'file' => 'required|mimes:csv,txt',
        ];

        $validator = \Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        $employees = (new EmployeesImport())->toArray(request()->file('file'))[0];
        $totalCustomer = count($employees) - 1;
        $errorArray = [];

        for ($i = 1; $i <= count($employees) - 1; $i++) {

            $employee = $employees[$i];
            $employeeByEmail = Employee::where('email', $employee[5])->first();
            $userByEmail = User::where('email', $employee[5])->first();

            if (!empty($employeeByEmail) && !empty($userByEmail)) {
                $employeeData = $employeeByEmail;
            } else {
                $user = new User();
                $user->name = $employee[0];
                $user->email = $employee[5];
                $user->password = Hash::make($employee[6]);
                $user->type = 'employee';
                $user->lang = 'en';
                $user->created_by = \Auth::user()->creatorId();
                $user->email_verified_at = date("Y-m-d H:i:s");
                $user->save();
                $user->assignRole('Employee');
                $employeeData = new Employee();
                $employeeData->employee_id = $this->employeeNumber();
                $employeeData->user_id = $user->id;
            }


            $employeeData->name = $employee[0];
            $employeeData->dob = $employee[1];
            $employeeData->gender = $employee[2];
            $employeeData->phone = $employee[3];
            $employeeData->address = $employee[4];
            $employeeData->email = $employee[5];
            $employeeData->password = \Hash::make($employee[6]);
            $employeeData->employee_id = $this->employeeNumber();
            $employeeData->branch_id = $employee[8];
            $employeeData->department_id = $employee[9];
            $employeeData->designation_id = $employee[10];
            $employeeData->company_doj = $employee[11];
            $employeeData->account_holder_name = $employee[12];
            $employeeData->account_number = $employee[13];
            $employeeData->bank_name = $employee[14];
            $employeeData->bank_identifier_code = $employee[15];
            $employeeData->branch_location = $employee[16];
            $employeeData->tax_payer_id = $employee[17];
            $employeeData->created_by = \Auth::user()->creatorId();

            if (empty($employeeData)) {

                $errorArray[] = $employeeData;
            } else {

                $employeeData->save();
            }
        }

        $errorRecord = [];

        if (empty($errorArray)) {
            $data['status'] = 'success';
            $data['msg'] = __('Record imported');
        } else {
            $data['status'] = 'error';
            $data['msg'] = count($errorArray) . ' ' . __('Record imported fail out of' . ' ' . $totalCustomer . ' ' . 'record');


            foreach ($errorArray as $errorData) {

                $errorRecord[] = implode(',', $errorData);
            }

            \Session::put('errorArray', $errorRecord);
        }

        return redirect()->back()->with($data['status'], $data['msg']);
    }


    // public function getreportouser(Request $request)
    // {

    //     $report_to_id = Position::find($request->designation_id);
    //     $report_to = Position::where('name',$report_to_id->report_to)->first();

    //     $employees = Employee::where('designation_id', $report_to->id)->get(['id', 'name']);

    //     return response()->json($employees);
    // }
    public function getreportouser(Request $request)
    {

        $selectedPosition = Position::find($request->designation_id);

        $reportToPosition = Position::where('name', !empty($selectedPosition) ? $selectedPosition->report_to : "")->first();
        $alternateReportToPosition = Position::where('name', !empty($selectedPosition) ? $selectedPosition->alternate_report_to : "")->first();

        $reportToPositionId = $selectedPosition ? $reportToPosition->id : null;
        $alternateReportToPositionId = $alternateReportToPosition ? $alternateReportToPosition->id : null;

        $formattedEmployees = [
            'id' => !empty($selectedPosition) ? $selectedPosition->id : "",
            'reportToPositionId' => $reportToPositionId,
            'alternateReportToPositionId' => $alternateReportToPositionId,
            'name_position' => !empty($selectedPosition) ? $selectedPosition->report_to : "",
            'alternate_name_position' => !empty($selectedPosition) ? $selectedPosition->alternate_report_to : "", // Initialize alternate name position as empty
        ];

        return response()->json($formattedEmployees);
    }

    public function selecedPositions(Request $request)
    {

        $selectedPosition = Position::find($request->designation_id);
        $reportToPosition = Position::where('name', $selectedPosition->report_to)->first();
        $alternateReportToPosition = Position::where('name', $selectedPosition->alternate_report_to)->first();

        $reportToPositionId = $selectedPosition ? $reportToPosition->id : null;
        $alternateReportToPositionId = $alternateReportToPosition ? $alternateReportToPosition->id : null;
        $formattedEmployees = [
            'id' => $selectedPosition->id,
            'selectedPosition' => $selectedPosition,
            'reportToPositionId' => $reportToPositionId,
            'alternateReportToPositionId' => $alternateReportToPositionId,
            'name_position' => $selectedPosition->report_to,
            'alternate_name_position' => $selectedPosition->alternate_report_to, // Initialize alternate name position as empty
        ];

        return response()->json($formattedEmployees);
    }

    public function getPositions(Request $request)
    {

        // $selectedPosition = Position::where('department_id', $request->department_id)->get();
        $selectedPosition = Position::orderBy('name', 'asc')->with('role')
            ->where('department_id', $request->department_id)
            ->get();
        return response()->json($selectedPosition);
    }

    public function getRoleForPosition(Request $request)
    {
        $request->validate([
            'position_id' => 'required|exists:positions,id',
        ]);

        $position = Position::with('role')->find($request->position_id);

        if ($position && $position->role) {
            return response()->json([
                'role' => $position->role
            ]);
        }

        return response()->json(['role' => null]);
    }



    public function profile(Request $request)
    {
        // if (\Auth::user()->can('Manage Employee Profile')) {
        $employees = Employee::where('created_by', \Auth::user()->creatorId())->with(['designation', 'user']);
        if (!empty($request->branch)) {
            $employees->where('branch_id', $request->branch);
        }
        if (!empty($request->department)) {
            $employees->where('department_id', $request->department);
        }
        if (!empty($request->designation)) {
            $employees->where('designation_id', $request->designation);
        }
        $employees = $employees->get();

        $brances = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $brances->prepend('All', '');

        $departments = Department::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $departments->prepend('All', '');

        $designations = Designation::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $designations->prepend('All', '');

        return view('employee.profile', compact('employees', 'departments', 'designations', 'brances'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }


    public function profileShow($id)
    {
        // if (\Auth::user()->can('Show Employee Profile')) {
        $empId = Crypt::decrypt($id);
        $documents = Document::where('created_by', \Auth::user()->creatorId())->get();
        $branches = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $departments = Department::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $designations = Designation::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $employee = Employee::find($empId);
        if ($employee == null) {
            $employee = Employee::where('user_id', $empId)->first();
        }

        $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);

        return view('employee.show', compact('employee', 'employeesId', 'branches', 'departments', 'designations', 'documents'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function lastLogin(Request $request)
    {
        $users = User::where('created_by', \Auth::user()->creatorId())->get();

        $time = date_create($request->month);
        $firstDayofMOnth = (date_format($time, 'Y-m-d'));
        $lastDayofMonth = \Carbon\Carbon::parse($request->month)->endOfMonth()->toDateString();
        $objUser = \Auth::user();

        $usersList = User::where('created_by', '=', $objUser->creatorId())
            ->whereNotIn('type', ['super admin', 'company'])->get()->pluck('name', 'id');
        $usersList->prepend('All', '');
        if ($request->month == null) {
            $userdetails = DB::table('hrm_login_details')
                ->join('users', 'hrm_login_details.user_id', '=', 'users.id')
                ->select(DB::raw('hrm_login_details.*, users.id as user_id , users.name as user_name , users.email as user_email ,users.type as user_type'))
                ->where(['hrm_login_details.created_by' => \Auth::user()->creatorId()])
                ->whereMonth('date', date('m'))->whereYear('date', date('Y'));
        } else {
            $userdetails = DB::table('hrm_login_details')
                ->join('users', 'hrm_login_details.user_id', '=', 'users.id')
                ->select(DB::raw('hrm_login_details.*, users.id as user_id , users.name as user_name , users.email as user_email ,users.type as user_type'))
                ->where(['hrm_login_details.created_by' => \Auth::user()->creatorId()]);
        }
        if (!empty($request->month)) {
            $userdetails->where('date', '>=', $firstDayofMOnth);
            $userdetails->where('date', '<=', $lastDayofMonth);
        }
        if (!empty($request->employee)) {
            $userdetails->where(['user_id' => $request->employee]);
        }
        $userdetails = $userdetails->get();

        return view('employee.lastLogin', compact('users', 'usersList', 'userdetails'));
    }

    public function employeeJson(Request $request)
    {
        $employees = Employee::where('branch_id', $request->branch)->get()->pluck('name', 'id')->toArray();

        return response()->json($employees);
    }

    public function joiningletterPdf($id)
    {
        $users = \Auth::user();

        $currantLang = $users->currentLanguage();
        $joiningletter = JoiningLetter::where('lang', $currantLang)->where('created_by', \Auth::user()->creatorId())->first();
        $date = date('Y-m-d');
        $employees = Employee::where('id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $settings = \App\Models\Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);
        $obj = [
            'date' => \Auth::user()->dateFormat($date),
            'app_name' => env('APP_NAME'),
            'employee_name' => $employees->name,
            'address' => !empty($employees->address) ? $employees->address : '',
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
            'start_date' => !empty($employees->company_doj) ? $employees->company_doj : '',
            'branch' => !empty($employees->Branch->name) ? $employees->Branch->name : '',
            'start_time' => !empty($settings['company_start_time']) ? $settings['company_start_time'] : '',
            'end_time' => !empty($settings['company_end_time']) ? $settings['company_end_time'] : '',
            'total_hours' => $result,
        ];

        $joiningletter->content = JoiningLetter::replaceVariable($joiningletter->content, $obj);
        return view('employee.template.joiningletterpdf', compact('joiningletter', 'employees'));
    }

    public function joiningletterDoc($id)
    {
        $users = \Auth::user();

        $currantLang = $users->currentLanguage();
        $joiningletter = JoiningLetter::where('lang', $currantLang)->where('created_by', \Auth::user()->creatorId())->first();
        $date = date('Y-m-d');
        $employees = Employee::where('id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $settings = \App\Models\Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);


        $obj = [
            'date' => \Auth::user()->dateFormat($date),

            'app_name' => env('APP_NAME'),
            'employee_name' => $employees->name,
            'address' => !empty($employees->address) ? $employees->address : '',
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
            'start_date' => !empty($employees->company_doj) ? $employees->company_doj : '',
            'branch' => !empty($employees->Branch->name) ? $employees->Branch->name : '',
            'start_time' => !empty($settings['company_start_time']) ? $settings['company_start_time'] : '',
            'end_time' => !empty($settings['company_end_time']) ? $settings['company_end_time'] : '',
            'total_hours' => $result,
            //

        ];
        $joiningletter->content = JoiningLetter::replaceVariable($joiningletter->content, $obj);
        return view('employee.template.joiningletterdocx', compact('joiningletter', 'employees'));
    }

    public function ExpCertificatePdf($id)
    {
        $currantLang = \Cookie::get('LANGUAGE');
        if (!isset($currantLang)) {
            $currantLang = 'en';
        }
        $termination = Termination::where('employee_id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $experience_certificate = ExperienceCertificate::where('lang', $currantLang)->where('created_by', \Auth::user()->creatorId())->first();
        $date = date('Y-m-d');
        $employees = Employee::where('id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $settings = \App\Models\Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);
        $date1 = date_create($employees->company_doj);
        $date2 = date_create($employees->termination_date);
        $diff = date_diff($date1, $date2);
        $duration = $diff->format("%a days");

        if (!empty($termination->termination_date)) {

            $obj = [
                'date' => \Auth::user()->dateFormat($date),
                'app_name' => env('APP_NAME'),
                'employee_name' => $employees->name,
                'payroll' => !empty($employees->salaryType->name) ? $employees->salaryType->name : '',
                'duration' => $duration,
                'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',

            ];
        } else {
            return redirect()->back()->with('error', __('Termination date is required.'));
        }


        $experience_certificate->content = ExperienceCertificate::replaceVariable($experience_certificate->content, $obj);
        return view('employee.template.ExpCertificatepdf', compact('experience_certificate', 'employees'));
    }

    public function ExpCertificateDoc($id)
    {
        $currantLang = \Cookie::get('LANGUAGE');
        if (!isset($currantLang)) {
            $currantLang = 'en';
        }
        $termination = Termination::where('employee_id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $experience_certificate = ExperienceCertificate::where('lang', $currantLang)->where('created_by', \Auth::user()->creatorId())->first();
        $date = date('Y-m-d');
        $employees = Employee::where('id', $id)->where('created_by', \Auth::user()->creatorId())->first();;
        $settings = \App\Models\Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);
        $date1 = date_create($employees->company_doj);
        $date2 = date_create($employees->termination_date);
        $diff = date_diff($date1, $date2);
        $duration = $diff->format("%a days");
        if (!empty($termination->termination_date)) {
            $obj = [
                'date' => \Auth::user()->dateFormat($date),
                'app_name' => env('APP_NAME'),
                'employee_name' => $employees->name,
                'payroll' => !empty($employees->salaryType->name) ? $employees->salaryType->name : '',
                'duration' => $duration,
                'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',

            ];
        } else {
            return redirect()->back()->with('error', __('Termination date is required.'));
        }

        $experience_certificate->content = ExperienceCertificate::replaceVariable($experience_certificate->content, $obj);
        return view('employee.template.ExpCertificatedocx', compact('experience_certificate', 'employees'));
    }

    public function NocPdf($id)
    {
        $users = \Auth::user();

        $currantLang = $users->currentLanguage();
        $noc_certificate = NOC::where('lang', $currantLang)->where('created_by', \Auth::user()->creatorId())->first();
        $date = date('Y-m-d');
        $employees = Employee::where('id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $settings = \App\Models\Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);


        $obj = [
            'date' => \Auth::user()->dateFormat($date),
            'employee_name' => $employees->name,
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
            'app_name' => env('APP_NAME'),
        ];

        $noc_certificate->content = NOC::replaceVariable($noc_certificate->content, $obj);
        return view('employee.template.Nocpdf', compact('noc_certificate', 'employees'));
    }

    public function NocDoc($id)
    {
        $users = \Auth::user();

        $currantLang = $users->currentLanguage();
        $noc_certificate = NOC::where('lang', $currantLang)->where('created_by', \Auth::user()->creatorId())->first();
        $date = date('Y-m-d');
        $employees = Employee::where('id', $id)->where('created_by', \Auth::user()->creatorId())->first();
        $settings = \App\Models\Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);


        $obj = [
            'date' => \Auth::user()->dateFormat($date),
            'employee_name' => $employees->name,
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
            'app_name' => env('APP_NAME'),
        ];

        $noc_certificate->content = NOC::replaceVariable($noc_certificate->content, $obj);
        return view('employee.template.Nocdocx', compact('noc_certificate', 'employees'));
    }

    public function getdepartment(Request $request)
    {
        if ($request->branch_id == 0) {
            $departments = Department::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id')->toArray();
        } else {
            $departments = Department::where('created_by', '=', \Auth::user()->creatorId())->where('branch_id', $request->branch_id)->get()->pluck('name', 'id')->toArray();
        }
        return response()->json($departments);
    }

    public function json(Request $request)
    {
        if ($request->department_id == 0) {
            $designations = Designation::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id')->toArray();
        }
        $designations = Designation::where('department_id', $request->department_id)->get()->pluck('name', 'id')->toArray();

        return response()->json($designations);
    }

    public function view($id)
    {
        $users = LoginDetail::find($id);
        return view('employee.user_log', compact('users'));
    }

    public function logindestroy($id)
    {
        $employee = LoginDetail::where('user_id', $id)->delete();
        return redirect()->back()->with('success', 'Employee deleted.');
    }

    public function impersonate(User $user)
    {
        if ($this->impersonateUser($user)) {
            return redirect('dashboard');
        } else {
            return redirect()->route('users.index')->with('error', 'Something went wrong.');
        }
    }

    public function stopImpersonate()
    {
        if ($this->stopImpersonateUser()) {
            return redirect('dashboard');
        } else {
            return redirect()->route('dashboard')->with('error', 'Something went wrong.');
        }
    }

    public function impersonateUser(User $user)
    {
        session(['adminId' => auth()->id()]);
        auth()->login($user);
        return true;
    }

    public function stopImpersonateUser()
    {
        auth()->logout();
        auth()->loginUsingId(session('adminId'));
        session()->forget('adminId');
        return true;
    }

    // Read&Sign
    public function readsign($id)
    {

        $id = Crypt::decrypt($id);

        // if (\Auth::user()->can('Edit Employee')) {

        $employee = Employee::find($id);
        $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);
        $userDetail = Employee::with('user', 'airports')->find($id);
        $reportToPositionId = $userDetail->report_id;
        $employeesReportingTo = Employee::where('report_id', $reportToPositionId)
            ->where('id', '!=', $id)
            ->first();

        $readAndSigns = ReadAndSign::with('library')->where('employee_id', $employee->id)->get();

        return view('pages.apps.hr-module.staff-list.staff-redesign', compact('userDetail', 'employee', 'employeesId', 'employeesReportingTo', 'readAndSigns'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function getReadAndSignsData($id)
    {
        // $id = Crypt::decrypt($id);

        $readAndSigns = ReadAndSign::with('library')->where('employee_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        $mappedData = $readAndSigns->map(function ($read, $index) {
            $library = $read->library; // Avoid multiple calls

            return [
                'no' => $index + 1,
                'name' => $library ? $library->name : '-',
                'airline' => ($library && $library->airline_id)
                    ? (Airline::find($library->airline_id)->name ?? 'N/A')
                    : 'N/A',
                'created' => $read->created_at ? date('Y-m-d h:i A', strtotime($read->created_at)) : '-',
                'last_viewed' => $read->viewed_at ? date('Y-m-d', strtotime($read->viewed_at)) : ' ❌',
                'actions' => $library && $library->document
                    ?  $library->document
                    : null,
                "viewed_signed" => $read->signed_at ? date('Y-m-d', strtotime($read->signed_at)) : null,
                "read_id" => $read->id // Needed for checkbox & button actions

            ];
        });

        return response()->json(['data' => $mappedData]);
    }

    public function updateReadDate($id)
    {
        // Find the ReadAndSign record by ID
        $readAndSign = ReadAndSign::findOrFail($id);

        // Update the "viewed_at" or any other date field
        $readAndSign->viewed_at = now();  // Set the current time as the "viewed_at" date
        $readAndSign->save();

        return response()->json(['success' => true, 'message' => 'Date updated']);
    }

    public function profiles($id)
    {

      


        $id = Crypt::decrypt($id);
        $edit_user_id = $id;

        $branches = Branch::where('created_by', $id)->get()->pluck('name', 'id');
        $departments = Department::get()->pluck('name', 'id');
        $positionName = Department::get()->pluck('name', 'id');
        //        $employee = Employee::find($id);
        $shift = Shift::get();
        $employee = Employee::select('id', 'name', 'airport_id', 'employee_id', 'user_id', 'gender_id', 'gender')->where('id', $id)->with(['user:id,type,avatar', 'gender:id,name'])->first();

        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($employee->id);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($employee->id);

        $role = Role::where('name', $employee->user->type)->select('id', 'name')->first();
        $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);
        $userDetail = Employee::with('user', 'airports')->find($id);
        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->where('deleted_at', null)->orderBy('name', 'asc')->select('id', 'name', 'iata', 'icao')->get();
        $allAirlines = Airline::where('deleted_at', null)->orderBy('name', 'asc')->select('id', 'name', 'iata', 'icao')->get();

        // Get Attach License IDs against current Employee

        $attachedLicenseIds = AttachLicense::where('employee_id', $id)
            ->pluck('license_id')
            ->toArray();

        $licenseApprovals = LicenseApproval::select('id', 'name')
            ->whereNotIn('id', $attachedLicenseIds)
            ->orderBy('name')
            ->get();

        $designations = Position::select('id', 'name')->get()->pluck('name', 'id');
        //        $reportto = Employee::with('user')->where('id', $userDetail->report_id)->first();


        $allDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        $rawAvailabilities = EmployeeNotAvailability::where('employee_id', $id)
            ->where('from_date_time', '=', null)
            ->where('to_date_time', '=', null)
            ->orderBy('time_index')
            ->get();

        // Group by day
        $grouped = $rawAvailabilities->groupBy('days');

        // Normalize
        $employeenotavailability = collect();

        foreach ($allDays as $day) {
            if ($grouped->has($day)) {
                $employeenotavailability = $employeenotavailability->merge($grouped[$day]);
            } else {
                // Add dummy record for that day
                $employeenotavailability->push((object)[
                    'days' => $day,
                    'time_index' => 0,
                    'from' => '',
                    'to' => ''
                ]);
            }
        }

        //        $employeenotavailability = EmployeeNotAvailability::where('employee_id', $id)->where('from_date_time', '=', null)
        //            ->where('to_date_time', '=', null)
        //            ->orderByRaw("FIELD(days, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')")
        //            ->orderBy('time_index')
        //            ->get();

        //        dd($employeenotavailability);


        $employeenotavailabilityDate = EmployeeNotAvailability::where('employee_id', $id)
            ->where(function ($query) {
                $query->where('from_date_time', '!=', null)
                    ->orWhere('to_date_time', '!=', null);
            })
            ->orderBy('time_index')
            ->get();

        $airports = DB::table('airports')->select('id', 'icao_code', 'iata_code')
            ->where('handling_airport', 1)->get();

        $companies = Company::select('id', 'name')->where('status', 1)->get();

        //        $employees_airport = Employee::whereHas('airports', function ($query) {
        //            $query->where('handling_airport', 1);
        //        })->with('airports')->get();

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthUserAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $airportData = Airport::whereIn('id', $AuthUserAirportIds)->select('id', 'iata_code', 'icao_code')
            ->whereIn('handling_airport', [1, 2])->get();


        //        $users = Employee::with(['designation', 'branch'])->where('designated_approver', 1)->get();

        $employeeassets = Employee::where('id', '=', $id)->get()->pluck('name', 'id');
        $reportToPositionId = $userDetail->report_id;

        //   Fetch employees reporting to these positions
        //        $employeesReportingTo = Employee::where('designation_id', $reportToPositionId)->where('airport_id', $userDetail->airport_id)->select(
        //            'id',
        //            'user_id',
        //            'name',
        //            'designation_id',
        //            'email',
        //            'airport_id'
        //        )->first();
        $employeesReportingTo = Employee::where('id', $reportToPositionId)->select(
            'id',
            'user_id',
            'name',
            'designation_id',
            'email',
            'airport_id',
        )->first();


        $leavetypes = LeaveType::select('id', 'title', 'days')->get();

        $day_off = EmployeeOffDay::where('employee_id', $id)->first();

        $logo = ClientConfiguration::first();

        $BidExist = false;
        if ($logo != null) {
            try {
                $startDate = $logo->bid_start_date;
                $endDate = $logo->bid_end_date;
                $current = Carbon::now();

                $start = Carbon::parse($startDate);
                $end = Carbon::parse($endDate);

                // Check if dates are valid
                if ($start && $end) {
                    $BidExist = $current->between($start, $end);
                } else {
                    $BidExist = false;
                }

                // Main condition

            } catch (Exception $e) {
                // Handle invalid dates
                Log::error("Date comparison failed: " . $e->getMessage());
                $BidExist = false;
            }
        }

        $handlingairports = DB::table('airports')->whereIn('id', $AuthEmployeeAirportIds)->select('id', 'iata_code', 'icao_code')
            ->orderBy('iata_code', 'asc')
            ->where('handling_airport', 1)->get();

        $AllHandlingairports = DB::table('airports')->select('id', 'iata_code', 'icao_code')
            ->orderBy('iata_code', 'asc')
            ->whereIn('handling_airport', [1, 2])->get();



        // Duties Fetch Here

        $todayDate = Carbon::now()->toDateString();
        $todayDayName = Carbon::parse($todayDate)->format('l');
        $EmployeeId = $employee->id;
        $services = Service::orderBy('name', 'asc')->get();



        // Today Duties Fetch Here


        $todayDuties = RosterServiceClient::query()
            ->where('employee_id', $employee->id)
            ->where('is_active', 1)
            ->whereDate('date', $todayDate)
            ->with([
                'rosterService.flight',
                'rosterService.slaService'
            ])
            ->orderBy('time_in', 'asc')
            ->get();

        $TodayRosterServicesEvent = RosterServiceEvent::select(
            'roster_service_events.id as event_id',
            'roster_service_events.roster_id',
            'roster_service_events.employee_id',
            'roster_service_events.abbr',
            'roster_service_events.type',
            'roster_service_events.sla_time_in',
            'roster_service_events.sla_time_out',
            'roster_service_events.time_in',
            'roster_service_events.time_out',
            'roster_service_events.terminal_name',
            DB::raw(
                '(
                        SELECT employee_id
                        FROM roster_service_employee
                        WHERE roster_service_employee.roster_id = roster_service_events.roster_id
                        AND roster_service_employee.employee_id IS NOT NULL
                        LIMIT 1) as linked_employee_id'
            )
        )->whereDate('time_in', $todayDate)
            ->where('roster_service_events.employee_id', $employee->id)
            ->orderBy('roster_service_events.time_in')
            ->get();


        $todayDuties = $todayDuties->concat($TodayRosterServicesEvent)->sortBy('time_in')->values();



        $isonLeave = Leave::where('employee_id', $employee->id)
            ->whereDate('start_date', '<=', $todayDate)
            ->whereDate('end_date', '>=', $todayDate)
            ->where('status', 'Approved')
            ->exists();


        $EmployeeDayOff = EmployeeAvailability::where('employee_id', $employee->id)
            ->where('status', 'off')
            ->whereDate('date', $todayDate)
            ->first();

        $employeeNotAvailable = EmployeeNotAvailability::where('employee_id', $employee->id)
            ->where(function ($query) use ($todayDate, $todayDayName) {
                $query->where(function ($q) use ($todayDate) {
                    $q->whereDate('from_date_time', '<=', $todayDate)
                        ->whereDate('to_date_time', '>=', $todayDate);
                })
                    ->orWhere(function ($q) use ($todayDayName) {
                        $q->where('days', $todayDayName)
                            ->where('from_date_time', null)
                            ->where('to_date_time', null);
                    });
            })
            ->exists();


        $todayStartTime = $todayDuties->sortBy('time_in')->first()->time_in ?? null;
        $todayEndTime = $todayDuties->sortByDesc('time_out')->first()->time_out ?? null;
        $todaytotalPeriodHours = $todayStartTime &&  $todayEndTime ? Carbon::parse($todayStartTime)->floatDiffInHours(Carbon::parse($todayEndTime)) : 0;
        $TodaytotalDutyMinutes = 0;

        $TodaytotalDutyBreakMinutes = 0;
        $TodayBreak = $todayDuties->where('is_break', 1)->first();

        if ($TodayBreak) {
            $start = Carbon::parse($TodayBreak->time_in);
            $end = Carbon::parse($TodayBreak->time_out);
            $TodaytotalDutyBreakMinutes += $end->diffInMinutes($start);
        }


        foreach ($todayDuties->where('is_break', 0) as $duty) {
            if ($duty->time_in && $duty->time_out) {
                $start = Carbon::parse($duty->time_in);
                $end = Carbon::parse($duty->time_out);
                $TodaytotalDutyMinutes += $end->diffInMinutes($start);
            }
        }

        $TodaydutyHours = floor($TodaytotalDutyMinutes / 60);
        $TodaydutyMinutes = $TodaytotalDutyMinutes % 60;
        $TodayformattedDutyTime = ($TodaydutyHours ? $TodaydutyHours . 'h ' : '') . ($TodaydutyMinutes ? $TodaydutyMinutes . 'min' : '');

        $TodaydutyBreakHours = floor($TodaytotalDutyBreakMinutes / 60);
        $TodaydutyBreakMinutes = $TodaytotalDutyBreakMinutes % 60;
        $TodayformattedDutyBreakTime = ($TodaydutyBreakHours ? $TodaydutyBreakMinutes . 'h ' : '') . ($TodaydutyBreakMinutes ? $TodaydutyBreakMinutes . 'min' : '');

        $todayShiftHours = floor($todaytotalPeriodHours);
        $todayShiftMinutes = round(($todaytotalPeriodHours - $todayShiftHours) * 60);
        $todayShiftFormattedTime = ($todayShiftHours ? $todayShiftHours . ' hr ' : '') . ($todayShiftMinutes ? $todayShiftMinutes . ' min' : '');


        $TodayDutiesRecord = [
            'todayDuties' => $todayDuties,
            'todayDate' => $todayDate,
            'todayStartTime' => $todayStartTime,
            'todayEndTime' => $todayEndTime,
            'TodayFormattedDutyTime' => $TodayformattedDutyTime,
            'isOnLeave' => $isonLeave,
            'EmployeeDayOff' => $EmployeeDayOff,
            'EmployeeHolidayOff' => $EmployeeDayOff ? $EmployeeDayOff->is_holiday : false,
            'EmployeeNotAvailable' => $employeeNotAvailable,
            'TodayFormattedDutyBreakTime' => $TodayformattedDutyBreakTime,
            'todayShiftFormattedTime' => $todayShiftFormattedTime,
        ];


        $genders = Gender::where('deleted_at', null)->get();

        $ExcludeStaffAirportIds = [];
        $employeeFirstPriorityAirlineAndAirportIds = StaffAirlineSla::where('staff_id', $employee->id)
            ->whereNull('deleted_at')
            ->where('priority_level', 1)
            ->select('airline_id', 'airport_id')
            ->get()
            ->unique(function ($item) {
                return $item->airline_id . '-' . $item->airport_id;
            })
            ->map(function ($item) {
                return [
                    'airline_id' => $item->airline_id,
                    'airport_id' => $item->airport_id
                ];
            })
            ->pluck('airport_id', 'airline_id')
            ->toArray();

        $employeeFirstPriorityAirlineAirport = StaffAirport::with('employee', 'airport', 'airline')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereIn('airport_id', $AuthEmployeeAirportIds)
            ->whereIn('airport_id',  array_values($employeeFirstPriorityAirlineAndAirportIds))
            ->whereIn('airline_id', array_keys($employeeFirstPriorityAirlineAndAirportIds))
            ->where('employee_id', $employee->id)
            ->get();

        $employeeFirstPriorityAirlineAirportIds = $employeeFirstPriorityAirlineAirport->pluck('id')->toArray();

        $employeeSecondPriorityAirlineAndAirportIds = StaffAirlineSla::where('staff_id', $employee->id)
            ->whereNull('deleted_at')
            ->where('priority_level', 2)
            ->select('airline_id', 'airport_id')
            ->get()
            ->unique(function ($item) {
                return $item->airline_id . '-' . $item->airport_id;
            })
            ->map(function ($item) {
                return [
                    'airline_id' => $item->airline_id,
                    'airport_id' => $item->airport_id
                ];
            })
            ->pluck('airport_id', 'airline_id')
            ->toArray();

        $employeeSecondPriorityAirlineAirport = StaffAirport::with('employee', 'airport', 'airline')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereIn('airport_id', $AuthEmployeeAirportIds)
            ->whereIn('airport_id',  array_values($employeeSecondPriorityAirlineAndAirportIds))
            ->whereIn('airline_id', array_keys($employeeSecondPriorityAirlineAndAirportIds))
            ->where('employee_id', $employee->id)
            ->get();

        $employeeSecondPriorityAirlineAirportIds = $employeeSecondPriorityAirlineAirport->pluck('id')->toArray();


        $employeeThirdPriorityAirlineAndAirportIds = StaffAirlineSla::where('staff_id', $employee->id)
            ->whereNull('deleted_at')
            ->where('priority_level', 3)
            ->select('airline_id', 'airport_id')
            ->get()
            ->unique(function ($item) {
                return $item->airline_id . '-' . $item->airport_id;
            })
            ->map(function ($item) {
                return [
                    'airline_id' => $item->airline_id,
                    'airport_id' => $item->airport_id
                ];
            })
            ->pluck('airport_id', 'airline_id')
            ->toArray();

        $employeeThirdPriorityAirlineAirport = StaffAirport::with('employee', 'airport', 'airline')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereIn('airport_id', $AuthEmployeeAirportIds)
            ->whereIn('airport_id',  array_values($employeeThirdPriorityAirlineAndAirportIds))
            ->whereIn('airline_id', array_keys($employeeThirdPriorityAirlineAndAirportIds))
            ->where('employee_id', $employee->id)
            ->get();

        $employeeThirdPriorityAirlineAirportIds = $employeeThirdPriorityAirlineAirport->pluck('id')->toArray();

        $ExcludeStaffAirportIds = array_merge($employeeFirstPriorityAirlineAirportIds, $employeeSecondPriorityAirlineAirportIds, $employeeThirdPriorityAirlineAirportIds);

        $employeeAirlineAirport = StaffAirport::with('airport', 'airline')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereIn('airport_id', $AuthEmployeeAirportIds)
            ->whereNotIn('id', $ExcludeStaffAirportIds)
            ->where('employee_id', $employee->id)
            ->get();

        $employeePermissionService = $this->employeePermissionService;


        return view('pages.apps.hr-module.staff-list.staffprofile', array_merge(
            compact(
                'positionName',
                'genders',
                'employeesReportingTo',
                'employeeassets',
                //                'users',
                'logo',
                'airportData',
                //                'employees_airport',
                'companies',
                //                'reportto',
                'airports',
                'employeenotavailability',
                'employeenotavailabilityDate',
                'userDetail',
                'employee',
                'employeesId',
                'branches',
                'departments',
                'designations',
                'leavetypes',
                'day_off',
                'handlingairports',
                'airlines',
                'licenseApprovals',
                'edit_user_id',
                'role',
                'EmployeeId',
                'TodayDutiesRecord',
                'shift',
                'BidExist',
                "services",
                'AllHandlingairports',
                'allAirlines',
                'employeeAirlineAirport',
                'employeeFirstPriorityAirlineAirport',
                'employeeSecondPriorityAirlineAirport',
                'employeeThirdPriorityAirlineAirport',
                'employeePermissionService',
            )
            //

        ));
    }

    public function ProfileMonthlyDuties(Request $request)
    {
        // Last Four Week Duties Data Fetch Here

        $employee_id = $request->employeeId;
        $today = Carbon::today();
        $services = Service::orderBy('name', 'asc')->get();
        $weeksData = [];
        // Get data for each week
        for ($i = 0; $i < 5; $i++) {
            $weekStart = $today->copy()->addWeeks($i)->startOfWeek();
            $weekEnd = $weekStart->copy()->endOfWeek();

            $weekData = [
                'week_number' => $weekStart->weekOfYear,
                'start_date' => $weekStart->format('Y-m-d'),
                'end_date' => $weekEnd->format('Y-m-d'),
                'days' => []
            ];

            // Get data for each day of the week
            for ($date = $weekStart->copy(); $date->lte($weekEnd); $date->addDay()) {
                $dayName = $date->format('l');
                $dateStr = $date->format('Y-m-d');

                // Get duties for the day
                $duties = RosterServiceClient::query()
                    ->where('employee_id', $employee_id)
                    ->where('is_active', 1)
                    ->whereDate('date', $dateStr)
                    ->with(['rosterService.flight', 'rosterService.slaService'])
                    ->orderBy('time_in', 'asc')
                    ->get();

                $RosterServicesEvent = RosterServiceEvent::select(
                    'roster_service_events.id as event_id',
                    'roster_service_events.roster_id',
                    'roster_service_events.employee_id',
                    'roster_service_events.abbr',
                    'roster_service_events.type',
                    'roster_service_events.sla_time_in',
                    'roster_service_events.sla_time_out',
                    'roster_service_events.time_in',
                    'roster_service_events.time_out',
                    'roster_service_events.terminal_name',
                    DB::raw(
                        '(
                        SELECT employee_id
                        FROM roster_service_employee
                        WHERE roster_service_employee.roster_id = roster_service_events.roster_id
                        AND roster_service_employee.employee_id IS NOT NULL
                        LIMIT 1) as linked_employee_id'
                    )
                )->whereDate('time_in', $dateStr)
                    ->where('roster_service_events.employee_id', $employee_id)
                    ->orderBy('roster_service_events.time_in')
                    ->get();


                $duties = $duties->concat($RosterServicesEvent)->sortBy('time_in')->values();



                $EmployeeBreaks = StaffBreak::query()
                    ->where('employee_id', $employee_id)
                    ->whereDate('date', $dateStr)
                    ->get();


                $totalBreakMinutes = 0;

                foreach ($EmployeeBreaks as $break) {
                    if ($break->from && $break->to) {
                        $start = Carbon::parse($break->from);
                        $end = Carbon::parse($break->to);
                        $totalBreakMinutes += $end->diffInMinutes($start);
                    }
                }

                // Calculate final hours and minutes
                $breakHours = floor($totalBreakMinutes / 60);
                $breakMinutes = $totalBreakMinutes % 60;


                // Check leave for the day
                $onLeave = Leave::where('employee_id', $employee_id)
                    ->whereDate('start_date', '<=', $dateStr)
                    ->whereDate('end_date', '>=', $dateStr)
                    ->where('status', 'Approved')
                    ->exists();

                // Check day Off for the day
                $WeekEmployeeDayOff = EmployeeAvailability::where('employee_id', $employee_id)
                    ->where('status', 'off')
                    ->whereDate('date', $dateStr)
                    ->first();


                // check not avaibility for the day
                $employeeNotAvailable = EmployeeNotAvailability::where('employee_id', $employee_id)
                    ->where(function ($query) use ($dateStr, $dayName) {
                        $query->where(function ($q) use ($dateStr) {
                            $q->whereDate('from_date_time', '<=', $dateStr)
                                ->whereDate('to_date_time', '>=', $dateStr);
                        })
                            ->orWhere(function ($q) use ($dayName) {
                                $q->where('days', $dayName)
                                    ->where('from_date_time', null)
                                    ->where('to_date_time', null);
                            });
                    })
                    ->exists();


                $StartTime = $duties->sortBy('time_in')->first()->time_in ?? null;
                $EndTime = $duties->sortByDesc('time_out')->first()->time_out ?? null;
                $totalPeriodHours = 0;
                $start = Carbon::parse($StartTime);
                $end = Carbon::parse($EndTime);
                $totalPeriodHours = $start && $end ?  $start->floatDiffInHours($end) : 0;

                $totalDutyMinutes = 0;
                $totalDutyBreakMinutes = 0;
                $Break = $duties->where('is_break', 1)->first();

                if ($Break) {
                    $start = Carbon::parse($Break->time_in);
                    $end = Carbon::parse($Break->time_out);
                    $totalDutyBreakMinutes += $end->diffInMinutes($start);
                }


                foreach ($duties as $duty) {
                    if ($duty->time_in && $duty->time_out) {
                        $start = Carbon::parse($duty->time_in);
                        $end = Carbon::parse($duty->time_out);
                        $totalDutyMinutes += $end->diffInMinutes($start);
                    }
                }

                $dutyHours = floor($totalDutyMinutes / 60);
                $dutyMinutes = $totalDutyMinutes % 60;
                $formattedDutyTime = ($dutyHours ? $dutyHours . 'h ' : '') . ($dutyMinutes ? $dutyMinutes . 'min' : '');

                $shiftHours = floor($totalPeriodHours);
                $shiftMinutes = round(($totalPeriodHours - $shiftHours) * 60);
                $shiftFormattedTime = ($shiftHours ? $shiftHours . ' hr ' : '') . ($shiftMinutes ? $shiftMinutes . ' min' : '');


                $dutyBreakHours = floor($totalDutyBreakMinutes / 60);
                $dutyBreakMinutes = $totalDutyBreakMinutes % 60;
                $formattedDutyBreakTime = ($dutyBreakHours ? $dutyBreakHours . 'h ' : '') . ($dutyBreakMinutes ? $dutyBreakMinutes . 'min' : '');


                $weekData['days'][] = [
                    'date' => $dateStr,
                    'day_name' => $date->format('D'),
                    'breakHours' => $breakHours,
                    'breakMinutes' => $breakMinutes,
                    'dd' => $totalBreakMinutes,
                    'duties' => $duties,
                    'on_leave' => $onLeave,
                    'StartTime' => $StartTime,
                    'EndTime' => $EndTime,
                    'is_day_off' => $WeekEmployeeDayOff,
                    'is_holiday_off' => $WeekEmployeeDayOff ? $WeekEmployeeDayOff->is_holiday : false,
                    'is_not_available' => $employeeNotAvailable,
                    'total_duty_hours' => $formattedDutyTime,
                    'total_period_hours' => number_format($totalPeriodHours, 2),
                    'shiftFormattedTime' => $shiftFormattedTime,
                    'formattedDutyBreakTime' => $formattedDutyBreakTime,
                    'has_duties' => $duties->isNotEmpty()
                ];
            }


            $weeksData[] = $weekData;
        }

        $view = view('pages.apps.hr-module.staff-list.profile.duties.partial.monthly-roster', compact('weeksData', 'employee_id', 'services'))->render();


        return response()->json([
            'status' => true,
            'view' => $view,
        ]);
    }

    public function ProfileCustomRangeDuties(Request $request)
    {


        $Validation = Validator::make($request->all(), [
            'fromDate' => 'required|date',
            'toDate' => 'required|date|after_or_equal:fromDate'
        ]);


        if ($Validation->fails()) {

            $errors = $Validation->errors();
            if (!empty($errors)) {
                $firstFieldErrors = reset($errors);
                $firstErrorMessage = reset($firstFieldErrors);
                Flasher::addError($firstErrorMessage[0]);
            }

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
            ]);
        }

        $employee = Employee::find($request->employeeId);
        $EmployeeId = $employee->id;
        $fromDate = Carbon::parse($request->fromDate)->startOfDay();
        $toDate = Carbon::parse($request->toDate)->endOfDay();

        $weeksData = [];

        $currentWeekStart = $fromDate->copy()->startOfWeek();
        $currentWeekEnd = $currentWeekStart->copy()->endOfWeek();

        while ($currentWeekStart <= $toDate) {
            $weekStart = $currentWeekStart->lt($fromDate) ? $fromDate->copy() : $currentWeekStart;
            $weekEnd = $currentWeekEnd->gt($toDate) ? $toDate->copy() : $currentWeekEnd;

            $weekData = [
                'week_number' => $weekStart->weekOfYear,
                'start_date' => $weekStart->format('Y-m-d'),
                'end_date' => $weekEnd->format('Y-m-d'),
                'days' => []
            ];

            for ($date = $weekStart->copy(); $date->lte($weekEnd); $date->addDay()) {
                $dayName = $date->format('l');
                $dateStr = $date->format('Y-m-d');

                $duties = RosterServiceClient::query()
                    ->where('employee_id', $employee->id)
                    ->where('is_active', 1)
                    ->whereDate('date', $dateStr)
                    ->with(['rosterService.flight', 'rosterService.slaService'])
                    ->orderBy('time_in', 'asc')
                    ->get();



                $RosterServicesEvent = RosterServiceEvent::select(
                    'roster_service_events.id as event_id',
                    'roster_service_events.roster_id',
                    'roster_service_events.employee_id',
                    'roster_service_events.abbr',
                    'roster_service_events.type',
                    'roster_service_events.sla_time_in',
                    'roster_service_events.sla_time_out',
                    'roster_service_events.time_in',
                    'roster_service_events.time_out',
                    'roster_service_events.terminal_name',
                    DB::raw(
                        '(
                        SELECT employee_id
                        FROM roster_service_employee
                        WHERE roster_service_employee.roster_id = roster_service_events.roster_id
                        AND roster_service_employee.employee_id IS NOT NULL
                        LIMIT 1) as linked_employee_id'
                    )
                )->whereDate('time_in', $dateStr)
                    ->where('roster_service_events.employee_id', $employee->id)
                    ->orderBy('roster_service_events.time_in')
                    ->get();


                $duties = $duties->concat($RosterServicesEvent)->sortBy('time_in')->values();


                $EmployeeBreaks = StaffBreak::query()
                    ->where('employee_id', $employee->id)
                    ->whereDate('date', $dateStr)
                    ->get();


                $totalBreakMinutes = 0;

                foreach ($EmployeeBreaks as $break) {
                    if ($break->from && $break->to) {
                        $start = Carbon::parse($break->from);
                        $end = Carbon::parse($break->to);
                        $totalBreakMinutes += $end->diffInMinutes($start);
                    }
                }

                // Calculate final hours and minutes
                $breakHours = floor($totalBreakMinutes / 60);
                $breakMinutes = $totalBreakMinutes % 60;

                $onLeave = Leave::where('employee_id', $employee->id)
                    ->whereDate('start_date', '<=', $dateStr)
                    ->whereDate('end_date', '>=', $dateStr)
                    ->where('status', 'Approved')
                    ->exists();

                $isDayOff = EmployeeAvailability::where('employee_id', $employee->id)
                    ->where('status', 'off')
                    ->whereDate('date', $dateStr)
                    ->first();

                // check not avaibility for the day
                $employeeNotAvailable = EmployeeNotAvailability::where('employee_id', $employee->id)
                    ->where(function ($query) use ($dateStr, $dayName) {
                        $query->where(function ($q) use ($dateStr) {
                            $q->whereDate('from_date_time', '<=', $dateStr)
                                ->whereDate('to_date_time', '>=', $dateStr);
                        })
                            ->orWhere(function ($q) use ($dayName) {
                                $q->where('days', $dayName)
                                    ->where('from_date_time', null)
                                    ->where('to_date_time', null);
                            });
                    })
                    ->exists();


                $StartTime = $duties->sortBy('time_in')->first()->time_in ?? null;
                $EndTime = $duties->sortByDesc('time_out')->first()->time_out ?? null;
                $totalPeriodHours = 0;
                $start = Carbon::parse($StartTime);
                $end = Carbon::parse($EndTime);
                $totalPeriodHours = $start && $end ?  $start->floatDiffInHours($end) : 0;

                $totalDutyMinutes = 0;
                $totalDutyBreakMinutes = 0;
                $Break = $duties->where('is_break', 1)->first();

                if ($Break) {
                    $start = Carbon::parse($Break->time_in);
                    $end = Carbon::parse($Break->time_out);
                    $totalDutyBreakMinutes += $end->diffInMinutes($start);
                }

                foreach ($duties->where('is_break', 0) as $duty) {
                    if ($duty->time_in && $duty->time_out) {
                        $start = Carbon::parse($duty->time_in);
                        $end = Carbon::parse($duty->time_out);
                        $totalDutyMinutes += $end->diffInMinutes($start);
                    }
                }
                $dutyHours = floor($totalDutyMinutes / 60);
                $dutyMinutes = $totalDutyMinutes % 60;
                $formattedDutyTime = ($dutyHours ? $dutyHours . 'h ' : '') . ($dutyMinutes ? $dutyMinutes . 'min' : '');

                $shiftHours = floor($totalPeriodHours);
                $shiftMinutes = round(($totalPeriodHours - $shiftHours) * 60);
                $shiftFormattedTime = ($shiftHours ? $shiftHours . ' hr ' : '') . ($shiftMinutes ? $shiftMinutes . ' min' : '');

                $dutyBreakHours = floor($totalDutyBreakMinutes / 60);
                $dutyBreakMinutes = $totalDutyBreakMinutes % 60;
                $formattedDutyBreakTime = ($dutyBreakHours ? $dutyBreakHours . 'h ' : '') . ($dutyBreakMinutes ? $dutyBreakMinutes . 'min' : '');

                $weekData['days'][] = [
                    'date' => $dateStr,
                    'day_name' => $date->format('D'),
                    'breakHours' => $breakHours,
                    'breakMinutes' => $breakMinutes,
                    'duties' => $duties,
                    'on_leave' => $onLeave,
                    'StartTime' => $StartTime,
                    'EndTime' => $EndTime,
                    'is_day_off' => $isDayOff,
                    'is_holiday_off' => $isDayOff ? $isDayOff->is_holiday : false,
                    'is_not_available' => $employeeNotAvailable,
                    'total_duty_hours' => $formattedDutyTime,
                    'total_period_hours' => number_format($totalPeriodHours, 2),
                    'shiftFormattedTime' => $shiftFormattedTime,
                    'formattedDutyBreakTime' => $formattedDutyBreakTime,
                    'has_duties' => $duties->isNotEmpty()
                ];
            }

            $weeksData[] = $weekData;

            $currentWeekStart->addWeek();
            $currentWeekEnd = $currentWeekStart->copy()->endOfWeek();
        }


        $view = view('pages.apps.hr-module.my-duties.partial.custom-range-duty', compact('weeksData', 'EmployeeId'))->render();


        return response()->json([
            'status' => true,
            'view' => $view,
        ]);
    }

    //    public function profiles($id)
    //    {
    //
    //        $id = Crypt::decrypt($id);
    //        $edit_user_id = $id;
    //
    //        // if (\Auth::user()->can('Edit Employee')) {
    //        $documents = Document::where('created_by', \Auth::user()->id)->get();
    //        $branches = Branch::where('created_by', \Auth::user()->id)->get()->pluck('name', 'id');
    //        $departments = Department::get()->pluck('name', 'id');
    //        $positionName = Department::get()->pluck('name', 'id');
    //        $employee = Employee::find($id);
    //
    //        // $employeesId = \Auth::user()->employee->idFormat($employee->employee_id);
    //        $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);
    //        $userDetail = Employee::with('user', 'airports')->find($id);
    //        $airlines = Airline::all();
    //
    //        $licenseApprovals  = LicenseApproval::select('id', 'name')->get();
    //
    //
    //        $designations = Position::get()->pluck('name', 'id');
    //        // dd($designations);
    //        $reportto = Employee::with('user')->where('id', $userDetail->report_id)->first();
    //
    //        $employeenotavailability = EmployeeNotAvailability::where('employee_id', $id)->where('from_date_time', '=', null)
    //            ->where('to_date_time', '=', null)
    //            ->orderByRaw("FIELD(days, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')")
    //            ->orderBy('time_index')
    //            ->get();
    //
    //        $employeenotavailabilityDate = EmployeeNotAvailability::where('employee_id', $id)->where('from_date_time', '!=', null)
    //            ->orwhere('to_date_time', '!=', null)
    //            ->orderBy('time_index')
    //            ->get();
    //        //     dd($employeenotavailabilityDate,$id);
    //        $employeenotavailabilityDate = EmployeeNotAvailability::where('employee_id', $id)
    //            ->where(function ($query) {
    //                $query->where('from_date_time', '!=', null)
    //                    ->orWhere('to_date_time', '!=', null);
    //            })
    //            ->orderBy('time_index')
    //            ->get();
    //
    //
    //        $airports = DB::table('airports')->where('handling_airport', 1)->get();
    //        //        dd($airports);
    //
    //        $companies = Company::where('status', 1)->get();
    //
    //        $employees_airport = Employee::whereHas('airports', function ($query) {
    //            $query->where('handling_airport', 1);
    //        })->with('airports')->get();
    //
    //        //        $allAirports = Airport::where('handling_airport', 1)
    //        //            ->orwhere('handling_airport', 2)->get();
    //
    //        $airportData = Airport::select('id', 'iata_code')
    //            ->where('handling_airport', 1)->orwhere('handling_airport', 2)->get();
    //
    //
    //        $users = Employee::with(['designation', 'branch'])->where('designated_approver', 1)->get();
    //        $employeeassets = Employee::where('id', '=', $id)->get()->pluck('name', 'id');
    //
    //        $reportToPositionId = $userDetail->report_id;
    //
    //        //   Fetch employees reporting to these positions
    //        $employeesReportingTo = Employee::where('designation_id', $reportToPositionId)
    //            // ->where('user_id','!=',$id)
    //            ->first();
    //        $leavetypes = LeaveType::get();
    //        $day_off = EmployeeOffDay::where('employee_id', $id)->first();
    //        $user = \Auth::user();
    //
    //
    //
    //        $data = $this->staffservice(Crypt::encrypt($id));
    //
    //        $logo = ClientConfiguration::first();
    //
    ////        $staffserviceData = [
    ////            'staffAirlineSlaIds' => $data['staffAirlineSlaIds'],
    ////            'staffapproservices' => $data['staffapproservices'],
    ////            'employees_airports' => $data['employees_airports'],
    ////            'airlineData' => $data['airlineData'],
    ////            'services' => $data['services'],
    ////            'instance' => $data['instance'],
    ////            'userDetail' => $data['userDetail'],
    ////        ];
    //
    //
    //
    //        $handlingairports = DB::table('airports')->where('handling_airport', 1)->get();
    //
    //        if ($user->type === 'user') {
    //            return view('pages.apps.hr-module.staff-list.user-profile.user-view-profile', compact(
    //                'positionName',
    //                'employeesReportingTo',
    //                'employeeassets',
    //                'users',
    //                //                'allAirports',
    //                'airportData',
    //                'employees_airport',
    //                'companies',
    //                'reportto',
    //                'airports',
    //                'employeenotavailability',
    //                'employeenotavailabilityDate',
    //                'userDetail',
    //                'employee',
    //                'employeesId',
    //                'branches',
    //                'departments',
    //                'designations',
    //                'documents',
    //                'leavetypes',
    //                'day_off',
    //                'licenseApprovals',
    //                'edit_user_id'
    //            ));
    //        } elseif ($user->type === 'roaster') {
    //            return view('pages.apps.hr-module.staff-list.roaster-profile.roaster-view-profile', compact(
    //                'positionName',
    //                'employeesReportingTo',
    //                'employeeassets',
    //                'users',
    //                //                'allAirports',
    //                'airportData',
    //                'employees_airport',
    //                'companies',
    //                'reportto',
    //                'airports',
    //                'employeenotavailability',
    //                'employeenotavailabilityDate',
    //                'userDetail',
    //                'employee',
    //                'employeesId',
    //                'branches',
    //                'departments',
    //                'designations',
    //                'documents',
    //                'leavetypes',
    //                'day_off',
    //                'licenseApprovals',
    //                'edit_user_id'
    //            ));
    //        } else {
    //            return view('pages.apps.hr-module.staff-list.staffprofile', array_merge(
    //                compact(
    //                    'positionName',
    //                    'employeesReportingTo',
    //                    'employeeassets',
    //                    'users',
    //                    'logo',
    //                    'airportData',
    //                    'employees_airport',
    //                    'companies',
    //                    'reportto',
    //                    'airports',
    //                    'employeenotavailability',
    //                    'employeenotavailabilityDate',
    //                    'userDetail',
    //                    'employee',
    //                    'employeesId',
    //                    'branches',
    //                    'departments',
    //                    'designations',
    //                    'documents',
    //                    'leavetypes',
    //                    'day_off',
    //                    'handlingairports',
    //                    'airlines',
    //                    'licenseApprovals',
    //                    'edit_user_id'
    //                ),
    ////                $staffserviceData,
    //
    //            ));
    //        }
    //        // return view('pages.apps.hr-module.staff-list.staffprofile', compact('userDetail', 'employee', 'employeesId', 'employeesReportingTo', 'readAndSigns'));
    //    }




    public function getLeaveEntitlementData(Request $request)
    {
        $user_id =  $request->staff_id;
        $leaves = LocalLeave::where('employee_id', $user_id)
            ->with(['employees', 'leaveType'])
            ->get();

        $leaveData = [];
        $previousBalances = [];

        foreach ($leaves as $leave) {
            $year = \Carbon\Carbon::parse($leave->created_at)->format('Y');
            $leaveType = $leave->leave_type_id;

            if (!isset($previousBalances[$leaveType])) {
                $previousBalances[$leaveType] = 0;
            }

            if (!isset($leaveData[$year][$leaveType])) {
                $leaveData[$year][$leaveType] = [
                    'year' => $year,
                    'entitlement' => $leave->leaveType->days ?? 0,
                    'leave_type' => $leave->leaveType->title ?? '-',
                    'pending' => 0,
                    'used' => 0,
                    'carry_forward' => $previousBalances[$leaveType],
                    'balance' => 0,
                ];
            }

            if ($leave->status == 'Approved') {
                $leaveData[$year][$leaveType]['used'] += $leave->total_leave_days;
            } else {
                $leaveData[$year][$leaveType]['pending'] += $leave->total_leave_days;
            }

            $leaveData[$year][$leaveType]['balance'] =
                $leaveData[$year][$leaveType]['entitlement']
                - $leaveData[$year][$leaveType]['used']
                + $leaveData[$year][$leaveType]['carry_forward'];

            $previousBalances[$leaveType] = $leaveData[$year][$leaveType]['balance'];
        }

        // Flatten the array for DataTables
        $flattenedData = [];
        foreach ($leaveData as $year => $types) {
            foreach ($types as $type) {
                $flattenedData[] = $type;
            }
        }

        return DataTables::of($flattenedData)
            ->addIndexColumn()
            ->make(true);
    }

    public function getEmployeeAirlineAirports(Request $request, $id)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $employeeAirlineAirport = StaffAirport::with('airport', 'airline')
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereIn('airport_id', $AuthEmployeeAirportIds)
            ->where('employee_id', $id)
            ->get();

        $data = [];
        foreach ($employeeAirlineAirport as $index => $item) {


            if (!$item->airline) {
                continue; // or log and skip invalid entry
            }

            $airline = $item->airline;
            $airlineName = '
                    <div class="airline-option" style="display: inline-flex; align-items: center;  gap: 3px; width:fit-content;">
                        <span class="airline-option-iata">' . $airline->iata . '</span>
                        <span>|</span>
                        <span class="airline-option-icao">' . $airline->icao . '</span>
                        <span>|</span>
                        <span>' . $airline->name . '</span>
                    </div>';

            $airlineNameWithUrl = '<a href="' . route('admin.airline-list.index', ['id' => $airline->id, 'mode' => 'edit'])  . '">' . $airlineName . '</a>';
            // $airlineName =  $airline->iata . ' | ' . $airline->icao . ' | ' . $airline->name;
            // $airlineNameWithUrl = '<a href="' . url('/admin/airlines/list/' . $airline->id) . '">' . e($airlineName) . '</a>';



            $data[] = [
                'id' => $item->id,
                'no' => $index + 1,
                'airline_name' => $airlineNameWithUrl,
                'airports' => $item?->airport?->iata_code ?? '-',
            ];
        }

        return DataTables::of($data)
            ->addColumn('action', function ($row) {
                return '<button class="deleteBtn AirportDeleteBtn rounded w-45px" data-id="' . $row['id'] . '">Delete</button>';
            })
            ->rawColumns(['airline_name', 'action'])
            //            ->rawColumns(['action'])
            ->toJson();
    }

    public function updateLastViewedReadSign(Request $request)
    {
        $readAndSign = ReadAndSign::find($request->read_id);
        if ($readAndSign) {
            $readAndSign->viewed_at = now();
            $readAndSign->save();
        }
        //        $readAndSign->viewed_at = now();
        //        $readAndSign->save();
    }

    public function updateSignReadSign(Request $request)
    {
        //        dd($request->all());
        $readAndSign = ReadAndSign::find($request->read_id);
        $readAndSign->signed_at = now();
        $readAndSign->save();

        // Save User Activity Here


        $CreatedValue = [
            ['key' => 'Document Last Viewed At', 'value' =>  $readAndSign?->viewed_at != null ? Carbon::parse($readAndSign?->viewed_at)->format('Y-m-d') : 'N/A'],
            ['key' => 'Viewed And Signed At', 'value' =>  $readAndSign?->signed_at  != null ? Carbon::parse($readAndSign?->signed_at)->format('Y-m-d') : 'N/A'],
            ['key' => 'Status', 'value' =>  '✅ Confirmed'],

        ];

        $module = Module::where('name', 'Staff Profile Read & Sign')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  'Read & Sign',
                'staffId' => $readAndSign?->employee_id,
            ]
        );

        Flasher::addSuccess('Document Signed');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);

        //        return redirect()->back()->with('success', 'Signed document');
    }


    public function getAttachLicensesData($id)
    {
        $id = Crypt::decrypt($id);
        $licenses = AttachLicense::with('license')
            ->where('employee_id', $id)
            ->latest()
            ->get();



        return datatables()->of($licenses)
            ->addIndexColumn()
            ->editColumn('license_name', function ($row) {
                return optional($row->license)->name ?? '-';
            })
            ->editColumn('abbr', function ($row) {
                return optional($row->license)->abbr ? strtoupper(optional($row->license)->abbr) : '-';
            })
            ->editColumn('doi', function ($row) {
                return $row->doi ? date('d-M-Y', strtotime($row->doi)) : '-';
            })
            ->editColumn('dex', function ($row) {
                return $row->dex ? date('d-M-Y', strtotime($row->dex)) : '-';
            })

            ->addColumn('remove', function ($row) {
                return $row->id;
            })

            ->addColumn('status', function ($row) {
                $status = 'Expired';

                $dex = $row->dex ? \Carbon\Carbon::parse($row->dex) : null;
                $doi = $row->doi ? \Carbon\Carbon::parse($row->doi) : null;

                if ($dex && $dex->isFuture()) {
                    $status = 'Valid';
                } elseif (!$dex && $doi && $doi->isPast()) {
                    $status = 'Valid';
                }

                return $status;
            })


            ->addColumn('actions', function ($row) {
                if ($row->document) {
                    return $row->document;
                }
                return null;
            })
            ->addColumn('upload', function ($row) {
                return $row->document ?: '-';
            })

            ->addColumn('created', function ($row) {
                return $row->created_by ? Carbon::parse($row->created_by)->format('d-M-Y H:i') : '-';
            })
            ->addColumn('updated', function ($row) {
                return $row->updated_by ? Carbon::parse($row->updated_by)->format('d-M-Y H:i') : '-';
            })
            ->addColumn('history', function ($row) {
                return url('hr/attach-licenses/history', $row->id);
            })
            ->rawColumns(['actions', 'upload', 'history']) // for HTML rendering
            ->make(true);
    }




    // Update Dex

    public function updateDex(Request $request)
    {

        $attachLicense = AttachLicense::where('id', $request->license_id)->first();
        $attachLicense->dex = $request->dex_date;
        $attachLicense->save();

        Flasher::addSuccess('DEX updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }

    // Staff License Approval
    public function hrLicenseApprovals($id)
    {

        $id = Crypt::decrypt($id);

        // if (\Auth::user()->can('Edit Employee')) {
        $employee = Employee::find($id);
        $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);
        $userDetail = Employee::with('user', 'airports')->find($id);
        $reportToPositionId = $userDetail->report_id;
        $employeesReportingTo = Employee::where('report_id', $reportToPositionId)
            ->where('id', '!=', $id)
            ->first();

        $licenseApprovals = LicenseApproval::all();
        // Show License Attachments
        $attachLicenses = AttachLicense::where('employee_id', $id)->get();

        return
            compact(
                'userDetail',
                'employeesReportingTo',
                'employee',
                'employeesId',
                'licenseApprovals',
                'attachLicenses'
            );
    }




    public function hrAttachLicense(Request $request)
    {
        $employeeId = Auth::user()->id;
        $employee = Employee::where('user_id', $employeeId)->first();

        if ($employee == null) {
            return redirect()->back()->withErrors('Employee does not exist in the HRM system.');
        }

        $attachLicense = new AttachLicense();
        $attachLicense->license_id = $request->license_id;
        $attachLicense->employee_id = $employee->id;
        $attachLicense->doi = Carbon::parse($request->doi)->format('Y-m-d');
        $attachLicense->dex = Carbon::parse($request->dex)->format('Y-m-d');
        $attachLicense->created_by = now();
        $attachLicense->save();

        $getLicenseName = LicenseApproval::where('id', $request->license_id)->first();
        $licenseName = $getLicenseName->name;

        $attachLicenseHistory = new AttachLicenseHistory();
        $attachLicenseHistory->attach_license_id = $attachLicense->id;
        $attachLicenseHistory->previous = 'Added';
        $attachLicenseHistory->new = 'License: ' . $licenseName . '|'
            . ' Date of Issue: ' . $attachLicense->doi . '|'
            . ' Date of Expiry: ' . $attachLicense->dex;
        $attachLicenseHistory->created_by = $employee->id;
        $attachLicenseHistory->date = now();
        $attachLicenseHistory->save();

        // Save User Activity Here



        $CreatedValue = [
            ['key' => 'Staff', 'value' =>  $employee != null ? $employee->name : 'N/A'],
            ['key' => 'License', 'value' =>  $licenseName  != null ? $licenseName : 'N/A'],
            ['key' => 'DOI', 'value' =>  $request->filled('doi') ? Carbon::parse($request->doi)->format('Y-m-d') : 'N/A'],
            ['key' => 'DEX', 'value' =>  $request->filled('dex')  ? Carbon::parse($request->dex)->format('Y-m-d') : 'N/A'],

        ];

        $module = Module::where('name', 'Staff Profile License Approvals')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  'Attach License',
                'staffId' => $employee->id,
            ]
        );

        Flasher::addSuccess('License attached');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }

    // Upload Document For License
    public function uploadDocument(Request $request)
    {
        $employeeId = Auth::user()->id;
        $employee = Employee::where('user_id', $employeeId)->first();

        $attachLicense = AttachLicense::find($request->attach_license_id);
        $previousDocument = $attachLicense->document ?: 'no file';

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/attach-license-document'), $filename);
            $attachLicense->document = $filename;
            $attachLicense->updated_by = now();
            $attachLicense->save();


            $history = new AttachLicenseHistory();
            $history->attach_license_id = $attachLicense->id;
            $history->previous = $previousDocument;
            $history->new = 'Attachment File: ' . $filename;
            $history->created_by = $attachLicense->employee_id;
            $history->date = now();
            $history->save();


            // Save User Activity Here
            $getLicenseName = $attachLicense->license_id != null ? LicenseApproval::where('id', $attachLicense->license_id)->first() : null;


            $CreatedValue = [
                ['key' => 'Staff', 'value' =>  $employee != null ? $employee->name : 'N/A'],
                ['key' => 'License', 'value' =>  $getLicenseName  != null ? $getLicenseName->name : 'N/A'],
                ['key' => 'Document', 'value' =>  $request->hasFile('document')  != null ? 'Attached' : 'N/A'],

            ];

            $module = Module::where('name', 'Staff Profile License Approvals')->first();


            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  'Attach Document',
                    'staffId' => $employee->id,
                ]
            );

            Flasher::addSuccess('Document uploaded');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        }

        return redirect()->back()->with('error', 'No file selected or invalid file');
    }

    // Remove Document For License
    public function removeDocument(Request $request)
    {
        $employeeId = Auth::user()->id;
        $employee = Employee::where('user_id', $employeeId)->first();

        $attachLicense = AttachLicense::find($request->attach_license_id);
        $previousDocument = $attachLicense->document;
        if ($attachLicense) {

            $filePath = public_path('uploads/attach-license-document/' . $previousDocument);
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            $attachLicense->document = null;
            $attachLicense->save();

            $history = new AttachLicenseHistory();
            $history->attach_license_id = $attachLicense->id;
            $history->previous = $previousDocument;
            $history->new = 'Removed';
            $history->created_by = $employee->id;
            $history->date = now();
            $history->save();

            $getLicenseName = $attachLicense->license_id != null ? LicenseApproval::where('id', $attachLicense->license_id)->first() : null;


            $CreatedValue = [
                ['key' => 'Staff', 'value' =>  $employee != null ? $employee->name : 'N/A'],
                ['key' => 'License', 'value' =>  $getLicenseName  != null ? $getLicenseName->name : 'N/A'],
                ['key' => 'Document', 'value' =>  'Removed'],

            ];

            $module = Module::where('name', 'Staff Profile License Approvals')->first();


            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Deleted',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  'Removed Document',
                    'staffId' => $employee->id,
                ]
            );

            Flasher::addSuccess('Document removed');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        }

        return redirect()->back()->with('error', 'Document not found');
    }

    // Delete Attach License
    public function deleteAttachLicense($id)
    {
        $attachLicense = AttachLicense::find($id);
        if (!$attachLicense) {
            return redirect()->back()->with('error', 'License not found');
        }
        // Save User Activity

        $employee = $attachLicense->employee_id != null ? Employee::where('id', $attachLicense->employee_id)->first() : null;
        $getLicenseName = $attachLicense->license_id != null ? LicenseApproval::where('id', $attachLicense->license_id)->first() : null;

        $module = Module::where('name', 'Staff Profile License Approvals')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  $getLicenseName != null ? $getLicenseName->name : '',
                'staffId' => $employee->id,
            ]
        );

        $attachLicense->delete();

        // Optionally add logic to track the deletion in history
        //        $history = new AttachLicenseHistory();
        //        $history->attach_license_id = $attachLicense->id;
        //        $history->previous = json_encode($attachLicense);
        //        $history->new = 'Deleted';
        //        $history->created_by = Auth::user()->id;
        //        $history->date = now();
        //        $history->save();

        Flasher::addSuccess('License deleted');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }

    // Show History
    public function showHistory($id)
    {
        $attachLicenseHistory = AttachLicenseHistory::where('attach_license_id', $id)->get();
        return view(
            'pages.apps.hr-module.staff-list.license-history',
            compact('attachLicenseHistory')
        );
    }

    // Staff Roster Hours

    public function staffRosterHour($id)
    {
        $id = Crypt::decrypt($id);

        // if (\Auth::user()->can('Edit Employee')) {
        $employee = Employee::find($id);
        $employeesId = \Auth::user()->employeeIdFormat($employee->employee_id);
        $userDetail = Employee::with('user', 'airports')->find($id);
        $reportToPositionId = $userDetail->report_id;
        $employeesReportingTo = Employee::where('report_id', $reportToPositionId)
            ->where('id', '!=', $id)
            ->first();

        $rosterType = '1';
        $rosterEmployees = RosterServiceClient::where('employee_id', $employee->id)
            ->with(['rosterService.flight', 'rosterService.slaService'])
            ->whereHas('roster', function ($query) use ($rosterType) {
                $query->where('type', '=', $rosterType);
                $query->where('status', '=', '1');
            })->get();

        return view(
            'pages.apps.hr-module.staff-list.staff-roster-hours',
            compact(
                'userDetail',
                'employeesReportingTo',
                'employee',
                'employeesId',
                'rosterEmployees'
            )
        );
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }

    }

    // Office Duties Report


    public function staffOfficeDuties(Request $request)
    {

        $user_id =  $request->staff_id;

        $employee = Employee::where('id', $user_id)->first();


        // Default date range: last 30 days
        $from_date = $request->from_date ? Carbon::parse($request->from_date) : Carbon::now()->subDays(30);
        //        dd($from_date);
        $to_date = $request->to_date ? Carbon::parse($request->to_date) : Carbon::now();
        $currentYear = Carbon::now()->year;

        // Apply year filter if provided
        if ($request->has('year') && !empty($request->year)) {
            $from_date = Carbon::parse($request->year . '-01-01');
            $to_date = Carbon::parse($request->year . '-12-31');
        }

        // Apply month filter if provided
        if ($request->has('month') && !empty($request->month)) {
            $from_date = Carbon::parse(($request->year ?? $currentYear) . '-' . $request->month . '-01');
            $to_date = $from_date->copy()->endOfMonth();
        }

        // Apply period filter if provided
        if ($request->has('period') && !empty($request->period)) {
            $period = $request->period;
            if (str_contains($period, 'monthly')) {
                $from_date = Carbon::parse(($request->year ?? $currentYear) . '-' . $request->month . '-01');
                $to_date = $from_date->copy()->endOfMonth();
            }
            if (str_contains($period, 'bi-monthly-1-15')) {
                $from_date = Carbon::parse(($request->year ?? $currentYear) . '-' . $request->month . '-01');
                $to_date = Carbon::parse(($request->year ?? $currentYear) . '-' . $request->month . '-15 23:59:59');
            }
            if (preg_match('/bi-monthly-16-(\d+)/', $period, $matches)) {
                $endOfMonth = $matches[1];
                $from_date = Carbon::parse(($request->year ?? $currentYear) . '-' . $request->month . '-16');
                $to_date = Carbon::parse(($request->year ?? $currentYear) . '-' . $request->month . '-' . $endOfMonth . ' 23:59:59');
            }
        }
        $from_date_leave = $from_date->copy();
        $to_date_leave = $to_date->copy();

        $employeeOffDays = \DB::table('employee_off_days')
            ->where('employee_id', $employee->id)
            ->value('off_days');
        $offDays = $employeeOffDays ? json_decode($employeeOffDays, true) : [];
        $data = [];
        $currentDate = $from_date->copy();

        while ($currentDate->lte($to_date)) {
            $currentDayOfWeek = $currentDate->format('l'); // 'l' returns full day name (e.g., "Saturday")

            $duties = RosterServiceClient::where('employee_id', $employee->id)
                ->where('is_active', 1)
                ->where('is_break', 0)
                ->where('is_travel', 0)
                ->whereDate('date', $currentDate->format('Y-m-d'))
                ->with(['rosterService.flight', 'rosterService.slaService'])
                ->orderBy('time_in')
                ->get();

            if ($duties->isNotEmpty()) {
                foreach ($duties as $duty) {
                    $roster = Roster::where('id', $duty->roster_id)->first();
                    // dd($duty);
                    if ($duty->roster_type_id == 1) {
                        //                        $flight = $duty->rosterService->flight;
                        $rosterService = $duty->rosterService;
                        $flight = $rosterService?->flight;
                        if ($flight) {
                            $flight_info = $flight->flight_info;

                            $departureAirport = Airport::where('id', $flight->departure_airport_id)->first();
                            $arrivalAirport = Airport::where('id', $flight->arrival_airport_id)->first();

                            $slaService = $duty->rosterService->slaService;
                            if ($slaService && $slaService->turnaround_service == 1) {
                                $serviceType = 'TURNAROUND';
                                $scheduledTime = date('d-M-Y h:i', strtotime($flight->scheduled_departure_time));
                            } elseif ($slaService && $slaService->departure_service == 1) {
                                $serviceType = 'DEPARTURE';
                                $scheduledTime = date('d-M-Y h:i', strtotime($flight->scheduled_departure_time));
                            } elseif ($slaService && $slaService->arrival_service == 1) {
                                $serviceType = 'ARRIVAL';
                                $scheduledTime = date('d-M-Y h:i', strtotime($flight->scheduled_arrival_time));
                            } else {
                                $serviceType = '-';
                                $scheduledTime = '-';
                            }

                            $detail = $flight_info . ' ' . $departureAirport->iata_code . ' - ' . $arrivalAirport->iata_code . '<br>' .
                                '<div class="d-flex">' .
                                '<div class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 me-2 ">' .
                                $serviceType . '</div>' . $scheduledTime . '</div>';

                            $airline = Airline::where('id', $flight->airline_id)->first();
                            $airline_icao = $airline->icao ?? '-';
                            $service_abbr = $slaService->abbr ?? '-';
                        }
                    } else {
                        $condition = Condition::where('id', $duty->condition_id)->first();
                        $condition_name = $condition->name ?? 'Office Duty';
                        $detail = $condition_name;

                        $airline = Airline::where('id', $duty->airline_id)->first();
                        $airline_icao = $airline->icao ?? '-';
                        // $service = Service::where('id', $duty->sla_id)->first();
                        $service_abbr =  $duty->airlineSla?->services?->abbr ?? '-';
                    }

                    $timeIn = date('d-M-Y h:i', strtotime($duty->time_in));
                    $actualTimeIn = $duty->actual_time_in ? date('d-M-Y h:i', strtotime($duty->actual_time_in)) : '-';
                    $timeOut = date('d-M-Y h:i', strtotime($duty->time_out));
                    $actualTimeOut = $duty->actual_time_out ? date('d-M-Y h:i', strtotime($duty->actual_time_out)) : '-';

                    $totalBreakMinutes = 0;
                    $breaks = StaffBreak::where('roster_service_employee_id', $duty->id)->get();
                    foreach ($breaks as $break) {
                        $breakStart = Carbon::parse($break->from);
                        $breakEnd = Carbon::parse($break->to);
                        $totalBreakMinutes += $breakEnd->diffInMinutes($breakStart);
                    }
                    $totalBreakTime = sprintf('%02d:%02d', floor($totalBreakMinutes / 60), $totalBreakMinutes % 60);
                    $isDayOff = in_array($currentDayOfWeek, $offDays);

                    $data[] = [
                        'date' => $currentDate->format('d-M-Y') . ($isDayOff ? ' (Day Off)' : ''),
                        'detail' => $detail,
                        'airline' => $airline_icao,
                        'service' => $service_abbr,
                        'pln_start_datetime' => $timeIn,
                        'act_start_datetime' => $actualTimeIn,
                        'pln_release_datetime' => $timeOut,
                        'act_release_datetime' => $actualTimeOut,
                        'break_time' => $totalBreakTime,
                        'rmks' => $duty->remark ?? '-',
                    ];
                }
            } else {
                // Handle day off or leave
                if (in_array($currentDayOfWeek, $offDays)) {
                    $data[] = [
                        'date' => $currentDate->format('d-M-Y'),
                        'detail' => '-',
                        'airline' => '-',
                        'service' => '-',
                        'pln_start_datetime' => '-',
                        'act_start_datetime' => 'Day Off',
                        'pln_release_datetime' => '-',
                        'act_release_datetime' => '-',
                        'break_time' => '-',
                        'rmks' => '-',
                    ];
                }

                $onLeaves = $this->isOnLeaveDuringUserReport($from_date_leave, $to_date_leave, $employee);

                foreach ($onLeaves as $leave) {
                    $start_date = Carbon::parse($leave->start_date);
                    $end_date = Carbon::parse($leave->end_date);

                    for ($date = $start_date; $date->lte($end_date); $date->addDay()) {
                        if ($date->between($from_date_leave, $to_date_leave)) {
                            $formattedDate = $date->format('d-M-Y');
                            if (!collect($data)->contains('date', $formattedDate)) {
                                $data[] = [
                                    'date' => $formattedDate,
                                    'detail' => ' ',
                                    'airline' => ' ',
                                    'service' => ' ',
                                    'pln_start_datetime' => ' ',
                                    'act_start_datetime' => 'On Leave',
                                    'pln_release_datetime' => ' ',
                                    'act_release_datetime' => ' ',
                                    'break_time' => ' ',
                                    'rmks' => ' ',
                                ];
                            }
                        }
                    }
                }
            }

            $currentDate->addDay();
        }

        return response()->json($data);
    }



    public function isOnLeaveDuringUserReport($from_date, $to_date, $employee)
    {
        $employee_id = $employee->id;

        // Retrieve leave records that overlap with the specified date range
        return Leave::where('employee_id', $employee_id)
            ->where('status', 'Approved')
            ->where(function ($query) use ($from_date, $to_date) {
                $query->whereBetween('start_date', [$from_date, $to_date])
                    ->orWhereBetween('end_date', [$from_date, $to_date])
                    ->orWhere(function ($subquery) use ($from_date, $to_date) {
                        $subquery->where('start_date', '<=', $from_date)
                            ->where('end_date', '>=', $to_date);
                    });
            })
            ->get();
    }




    // Total Roster Hours Report
    public function getTotalRosterHours(Request $request)
    {


        // Get the current authenticated user and their employee record
        $user_id = Auth::user();
        $employee = Employee::where('user_id', $user_id->id)->first();

        $from_date = date('Y-m-d', strtotime($request->from_date));
        $to_date = date('Y-m-d', strtotime($request->to_date));

        // Get Office Duty
        $rosterType = '2'; // Example roster type for office duties

        $officeDuty = RosterServiceClient::where('employee_id', $employee->id)
            ->with(['rosterService.flight', 'rosterService.slaService'])
            ->where('is_active', '1')
            ->whereBetween('date', [$from_date, $to_date])
            ->whereHas('roster', function ($query) use ($rosterType) {
                $query->where('type', '=', $rosterType);
                $query->where('status', '=', '1');
            })->get();


        //  Calculate Office Planned and Actual Hours
        $plannedOfficeService = [];
        $actualOfficeService = [];

        foreach ($officeDuty as $rosterEmployee) {
            $startTime = Carbon::parse($rosterEmployee->time_in);
            $endTime = Carbon::parse($rosterEmployee->time_out);
            $actualTime = Carbon::parse($rosterEmployee->actual_time_in);
            $actualEndTime = Carbon::parse($rosterEmployee->actual_time_out);


            // Collect start and end times for planned hours
            $plannedOfficeService[] = [
                'start_datetime' => $startTime,
                'end_datetime' => $endTime,
            ];

            // Collect start and end times for actual hours
            $actualOfficeService[] = [
                'start_datetime' => $actualTime,
                'end_datetime' => $actualEndTime,
            ];
        }

        // Calculate Office overlap time for planned hours
        $totalOfficePlannedOverlap = $this->calculateOverlapTime($plannedOfficeService);
        $totalOfficeActualOverlap = $this->calculateOverlapTime($actualOfficeService);

        // Format times into hours and minutes for Office Hours
        $plannedOfficeWithOverlap = sprintf('%02d:%02d', floor($totalOfficePlannedOverlap / 60), $totalOfficePlannedOverlap % 60);
        $actualOfficeWithOverlap = sprintf('%02d:%02d', floor($totalOfficeActualOverlap / 60), $totalOfficeActualOverlap % 60);


        // Get Roster Duty
        $rostype = 1;

        $rosterDuty = RosterServiceClient::where('employee_id', $employee->id)
            ->with(['rosterService.flight', 'rosterService.slaService'])
            ->whereBetween('date', [$from_date, $to_date])
            ->where('is_active', '1')
            ->whereHas('roster', function ($query) use ($rostype) {
                $query->where('type', '=', $rostype);
                $query->where('status', '=', '1');
            })->get();

        $plannedServices = [];
        $actualServices = [];

        foreach ($rosterDuty as $rosterEmployee) {
            $startTime = Carbon::parse($rosterEmployee->time_in);
            $endTime = Carbon::parse($rosterEmployee->time_out);
            $actualTime = Carbon::parse($rosterEmployee->actual_time_in);
            $actualEndTime = Carbon::parse($rosterEmployee->actual_time_out);


            // Collect start and end times for planned hours
            $plannedServices[] = [
                'start_datetime' => $startTime,
                'end_datetime' => $endTime,
            ];

            // Collect start and end times for actual hours
            $actualServices[] = [
                'start_datetime' => $actualTime,
                'end_datetime' => $actualEndTime,
            ];
        }

        // Calculate overlap time for planned and actual roster hours
        $totalPlannedOverlap = $this->calculateOverlapTime($plannedServices);
        $totalActualOverlap = $this->calculateOverlapTime($actualServices);

        $plannedWithOverlap = sprintf('%02d:%02d', floor($totalPlannedOverlap / 60), $totalPlannedOverlap % 60);
        $actualWithOverlap = sprintf('%02d:%02d', floor($totalActualOverlap / 60), $totalActualOverlap % 60);

        // Total Planned hours
        $plannedOfficeMinutes = $totalOfficePlannedOverlap;
        $plannedRosterMinutes = $totalPlannedOverlap;
        $totalPlannedMinutes = $plannedOfficeMinutes + $plannedRosterMinutes;

        $totalPlannedHours = sprintf('%02d:%02d', floor($totalPlannedMinutes / 60), $totalPlannedMinutes % 60);

        // Total Actual hours
        $actualOfficeMinutes = $totalOfficeActualOverlap;
        $actualRosterMinutes = $totalActualOverlap;
        $totalActualMinutes = $actualOfficeMinutes + $actualRosterMinutes;

        $totalActualHours = sprintf('%02d:%02d', floor($totalActualMinutes / 60), $totalActualMinutes % 60);

        // Prepare the data for DataTables
        $data = [
            'total_office_planned_hours' => $plannedOfficeWithOverlap,
            'total_office_actual_hours' => $actualOfficeWithOverlap,
            'total_roster_planned_hours' => $plannedWithOverlap,
            'total_roster_actual_hours' => $actualWithOverlap,
            'total_planned_hours' => $totalPlannedHours,
            'total_actual_hours' => $totalActualHours,
            'normal_hours' => '-',
            'night_shift' => '-',
            'weekend' => '-',
            'public_holiday' => '-',
        ];

        return response()->json([
            'data' => [$data] // Since it's a single row of totals, we return an array with one element
        ]);
    }

    private function calculateOverlapTime($services)
    {
        // Sort services by start time
        usort($services, function ($a, $b) {
            return $a['start_datetime']->lt($b['start_datetime']) ? -1 : 1;
        });

        // Calculate overlap time
        $totalTimeSpentMinutes = 0;
        $lastEndTime = Carbon::createFromTimestamp(0);

        foreach ($services as $service) {
            $start = $service['start_datetime'];
            $end = $service['end_datetime'];

            if ($lastEndTime !== null && $start->lt($lastEndTime)) {
                $start = $lastEndTime;
            }

            if ($start->lt($end)) {
                $totalTimeSpentMinutes += $start->diffInMinutes($end);
            }

            $lastEndTime = $end->gt($lastEndTime) ? $end : $lastEndTime;
        }

        return $totalTimeSpentMinutes;
    }

    // My Duties
    public function myDuties(Request $request)
    {

        $module = Module::where('name', 'My Duties Report')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'hr/my-duties-report',
        ]);

        $user_id = Auth::user()->id;
        $employee = Employee::where('user_id', $user_id)->first();

        $fromDate = null;
        $toDate = null;


        $query = RosterServiceClient::where('employee_id', $employee->id)
            ->with(['rosterService.flight', 'rosterService.slaService'])
            ->where('is_active', 1);
        // Check if dates are provided
        if ($request->has('from_date') && $request->has('to_date')) {
            $fromDate = date('Y-m-d', strtotime($request->input('from_date')));
            $toDate = date('Y-m-d', strtotime($request->input('to_date')));

            // Filter by date range
            $query->whereBetween('date', [$fromDate, $toDate]);
        }

        $rosterEmployees = $query->get();


        return view('pages.apps.hr-module.my-duties.index', compact(
            'rosterEmployees',
            'fromDate',
            'toDate'
        ));
    }

    public function storeMyDuties(Request $request)
    {

        $rosterEmployee = RosterServiceClient::with(['rosterService.flight', 'rosterService.slaService'])->find($request->roster_id);

        if ($rosterEmployee) {
            // Update the roster service client details
            $rosterEmployee->actual_time_in = $request->actual_start ?? $rosterEmployee->actual_time_in;
            $rosterEmployee->actual_time_out = $request->actual_end ?? $rosterEmployee->actual_time_out;
            $rosterEmployee->remark = $request->remark ?? $rosterEmployee->remark;
            $rosterEmployee->save();



            // Save User Activity Here
            $Name = 'N/A';
            $condition_id = $rosterEmployee->condition_id;
            $condition = Condition::where('id', $condition_id)->first();
            if ($condition) {
                $condition_name = $condition->abbr;
            } else {
                $condition_name = '-';
            }
            $rosterService = $rosterEmployee?->rosterService;
            $slaService = $rosterService ? $rosterService->slaService : null;

            if ($rosterEmployee->roster_type_id == 1) {
                $Name = $slaService && $slaService->abbr ? $slaService->abbr : 'N/A';
            } else if ($rosterEmployee->roster_type_id == 2) {
                $Name = $condition_name ? $condition_name : 'N/A';
            }

            $CreatedValue = [
                ['key' => 'Condition', 'value' =>  $Name],
                ['key' => 'Plan Start Time', 'value' =>  $rosterEmployee?->time_in != null ? Carbon::parse($rosterEmployee?->time_in)->format('Y-m-d (H:i)')  : 'N/A'],
                ['key' => 'ACT Start Time', 'value' =>  $rosterEmployee?->actual_time_in != null ? Carbon::parse($rosterEmployee?->actual_time_in)->format('Y-m-d (H:i)')  : 'N/A'],
                ['key' => 'Plan End Time', 'value' =>  $rosterEmployee?->time_out != null ? Carbon::parse($rosterEmployee?->time_out)->format('Y-m-d (H:i)')  : 'N/A'],
                ['key' => 'ACT End Time', 'value' =>  $rosterEmployee?->actual_time_out != null ? Carbon::parse($rosterEmployee?->actual_time_out)->format('Y-m-d (H:i)')  : 'N/A'],
            ];


            $module = Module::where('name', 'My Duties')->first();



            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  $Name,
                    'staffId' => $rosterEmployee?->employee_id
                ]
            );

            // Save break details if both "from" and "to" times are provided
            if (!empty($request->from) && !empty($request->to)) {
                $break = new StaffBreak();
                $break->roster_service_employee_id = $rosterEmployee->id;
                $break->employee_id = $rosterEmployee->employee_id;
                $break->date = Carbon::parse($request->from)->format('Y-m-d');
                // $break->date = now();
                $break->from = $request->from;
                $break->to = $request->to;
                $break->save();
            }

            return redirect()->back()->with('success', 'Duties updated.');
        } else {
            return redirect()->back()->with('error', 'Roster Service Client not found.');
        }
    }

    public function updateActualTimes(Request $request)
    {
        $employee = RosterServiceClient::where('user_id', $request->user_id)
            ->where('id', $request->roster_service_id)
            ->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Record not found.');
        }

        if ($request->filled('actual_time_in')) {
            $employee->actual_time_in = $request->actual_time_in;
        }
        if ($request->filled('actual_time_out')) {
            $employee->actual_time_out = $request->actual_time_out;
        }
        if ($request->filled('remark')) {
            $employee->remark = $request->remark;
        }

        // Save the changes to the database
        $employee->save();

        return redirect()->back()->with('success', 'Record updated');
    }



    // Upload Staff

    public function uploadStaff(Request $request)
    {
        $module = Module::where('name', 'Upload Staff List')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        return view('pages.apps.hr-module.staff-list.upload-staff');
    }

    public function storeUploadStaff(Request $request)
    {

        $staffData = Excel::toArray(new StaffImport, $request->file('file'));


        foreach ($staffData[0] as $key => $row) {

            if ($key == 0) {
                continue;
            }

            if (is_numeric($row[3])) { // DOB - Date of Birth
                $row[3] = Date::excelToDateTimeObject($row[3])->format('Y-m-d'); // Convert to 'Y-m-d' format
            }

            if (is_numeric($row[4])) { // DOJ - Date of Joining
                $row[4] = Date::excelToDateTimeObject($row[4])->format('Y-m-d'); // Convert to 'Y-m-d' format
            }


            $staffData[0][$key] = $row;


            // Save User data
            $user = User::create([
                'name' => $row[1] . ' ' . $row[2],  // Full Name
                'email' => $row[7],                 // Email
                'gender' => $row[10],               // Gender
                'dob' => $row[3],                   // Date of Birth
                'doj' => $row[4],                   // Date of Joining
                'airport_id' => Airport::where('iata_code', $row[6])->first()->id ?? null,  // Station (airport)
                'password' => Hash::make('123456'), // Default Papssword
                'type' => 'Admin',                // User Type
            ]);

            // Save Employee data
            Employee::create([
                'user_id' => $user->id,
                'first_name' => $row[1],            // First Name
                'last_name' => $row[2],             // Last Name
                'name' => $row[1] . ' ' . $row[2],  // Full Name
                'dob' => $row[3],                   // Date of Birth
                'airport_id' => Airport::where('iata_code', $row[6])->first()->id ?? null,
                'gender' => $row[10],               // Gender
                'email' => $row[7],                 // Email
                'department_id' => Department::where('name', $row[8])->first()->id ?? null,  // Department
                'designation_id' => Position::where('name', $row[9])->first()->id ?? null,     // Position
                'password' => Hash::make('123456'), // Default Password for Employee
                'created_by' => $user->id,          // Created by
            ]);
        }

        return response()->json($staffData[0]);
    }


    // public function StaffServices(Request $request)
    // {
    //     $emp_id = $request->input('id');
    //     $airlines = Airline::with(['airlineSlas'])->orderBy('name', 'asc')->get();
    //     $services = Service::get();
    //     $airports = Airport::where('handling_airport', 1)->get();

    //     $staffAssignments = StaffAirport::where('employee_id', $emp_id)->get();

    //     $staffairlineIds = $staffAssignments->unique('airline_id')->pluck('airline_id')->toArray();
    //     $staffairports = $staffAssignments->unique('airport_id')->pluck('airport_id')->toArray();



    //     $data = [];
    //     foreach ($airlines as $airline) {
    //         if (in_array($airline->id, $staffairlineIds)) {
    //             $airportCount = 0;
    //             $validAirportRows = [];

    //             foreach ($airports as $airport) {
    //                 if (in_array($airport->id, $staffairports)) {
    //                     $row = [
    //                         'DT_RowIndex' => $airportCount + 1, // Added for DataTable index
    //                         'id' => null, // Default to null; set if necessary for first valid row
    //                         'name' => null,
    //                         'iata' => null,
    //                         'icao' => null,
    //                         'airport' => $airport->icao_code . ' | ' . $airport->iata_code,
    //                         'picture' => null,
    //                         'rowspan' => 0 // Default; will update for grouped rows
    //                     ];
    //                 }
    //                 $hasAssignedService = false;
    //                 foreach ($services as $service) {
    //                     $assigned = $airline->airlineSlas()
    //                         ->where('service_id', $service->id)
    //                         ->where('airport_id', $airport->id)
    //                         ->exists();
    //                     $row['service_' . $service->id] = $assigned ? true : false;

    //                     if ($assigned) {
    //                         $hasAssignedService = true;
    //                     }
    //                 }

    //                 // Only add the row if at least one service is assigned
    //                 if ($hasAssignedService) {
    //                     $validAirportRows[] = $row;
    //                 }

    //                 $airportCount++;
    //             }

    //             if (count($validAirportRows) > 0) {
    //                 $validAirportRows[0]['id'] = $airline->id;
    //                 $validAirportRows[0]['name'] = $airline->name;
    //                 $validAirportRows[0]['iata'] = $airline->iata;
    //                 $validAirportRows[0]['icao'] = $airline->icao;
    //                 $validAirportRows[0]['picture'] = asset('storage/airline_img/' . ($airline->picture ?? 'no_logo.png'));
    //                 $validAirportRows[0]['rowspan'] = count($validAirportRows);

    //                 $data = array_merge($data, $validAirportRows);
    //             }
    //         }
    //     }

    //     return response()->json($data);
    // }
    public function StaffServices(Request $request)
    {
        //        $emp_id = $request->input('id');
        //        $airlines = Airline::with(['airlineSlas'])->orderBy('name', 'asc')->get();
        //        $services = Service::get();

        //        $staffAssignments = StaffAirport::where('employee_id', $emp_id)->get();
        //
        //        $staffairlineIds = $staffAssignments->unique('airline_id')->pluck('airline_id')->toArray();
        //        $staffairports = $staffAssignments->unique('airport_id')->pluck('airport_id')->toArray();
        //
        //        $data = [];
        //        foreach ($airlines as $airline) {
        //            if (in_array($airline->id, $staffairlineIds)) {
        //                $airportCount = 0;
        //                $validAirportRows = [];
        //                // Get the airports assigned to this airline and employee
        //                $staffAirports = StaffAirport::where('employee_id', $emp_id)
        //                    ->where('airline_id', $airline->id)
        //                    ->get();
        //
        //                $airportIds = $staffAirports->pluck('airport_id')->toArray();
        //                // Fetch only the airports assigned to this employee for this airline
        //                $airports = Airport::whereIn('id', $airportIds)->where('handling_airport', 1)->get();
        //
        //                foreach ($airports as $airport) {
        //                    $row = [
        //                        'DT_RowIndex' => $airportCount + 1,
        //                        'id' => null,
        //                        'name' => null,
        //                        'iata' => null,
        //                        'icao' => null,
        //                        'airport' => $airport->icao_code . ' | ' . $airport->iata_code,
        //                        'picture' => null,
        //                        'rowspan' => 0,
        //                        'airline_id' => $airline->id,
        //                        'airport_id' => $airport->id
        //                    ];
        //
        //                    $hasAssignedService = false;
        //                    foreach ($services as $service) {
        //                        $assigned = $airline->airlineSlas()
        //                            ->where('service_id', $service->id)
        //                            ->where('airport_id', $airport->id)
        //                            ->exists();
        //                        $row['service_' . $service->id] = $assigned ? true : false;
        //
        //                        if ($assigned) {
        //                            $hasAssignedService = true;
        //                        }
        //                    }
        //
        //                    // Only add if the airport has a valid service assigned
        //                    if ($hasAssignedService) {
        //                        $validAirportRows[] = $row;
        //                    }
        //
        //                    $airportCount++;
        //                }
        //
        //                if (count($validAirportRows) > 0) {
        //                    $validAirportRows[0]['id'] = $airline->id;
        //                    $validAirportRows[0]['name'] = $airline->name;
        //                    $validAirportRows[0]['iata'] = $airline->iata;
        //                    $validAirportRows[0]['icao'] = $airline->icao;
        //                    $validAirportRows[0]['picture'] = asset('storage/airline_img/' . ($airline->picture ?? 'no_logo.png'));
        //                    $validAirportRows[0]['rowspan'] = count($validAirportRows);
        //
        //                    $data = array_merge($data, $validAirportRows);
        //                }
        //            }
        //        }




        //        return response()->json([
        //            'data' => $data,
        //            'staffairports' => $staffairports // Pass staffairports here
        //        ]);
    }

    public function deleteEmployeeAirline(Request $request)
    {
        // dd('sa');
        $employeeId = $request->input('employee_id');
        $airlineId = $request->input('airline_id');
        // dd($request->all());
        $user = Employee::where('id', $employeeId)->first();
        // dd($user->user_id);
        // Perform the deletion logic here. For example:
        DB::table('staff_airport')
            ->where('employee_id', $employeeId)
            ->where('airline_id', $airlineId)
            ->delete();
        DB::table('staff_airline_slas')
            ->where('airline_id', $airlineId)
            ->where('staff_id', $user->id)
            ->delete();

        Flasher::addSuccess('Employee Airline deleted.');
        // , 'data' => $newData
        return response()->json(['success' => 'Employee Airline deleted'], 200);
    }


    public function deleteBulkApprovedStaff(Request $request)
    {
        $staffRecords = $request->input('staff', []);

        if (empty($staffRecords)) {
            return response()->json(['error' => 'No staff selected for deletion'], 400);
        }

        foreach ($staffRecords as $staff) {
            $employeeId = $staff['staff_id'] ?? null;
            $airlineId = $staff['airline_id'] ?? null;

            if (!$employeeId || !$airlineId) {
                continue; // skip if any required field is missing
            }

            $user = Employee::find($employeeId);

            if ($user) {
                DB::table('staff_airport')
                    ->where('employee_id', $employeeId)
                    ->where('airline_id', $airlineId)
                    ->delete();

                DB::table('staff_airline_slas')
                    ->where('airline_id', $airlineId)
                    ->where('staff_id', $user->id)
                    ->delete();
            }
        }

        Flasher::addSuccess('Selected staff have been deleted.');
        return response()->json(['success' => 'Selected staff deleted successfully.'], 200);
    }



    public function MyDutiesReport(Request $request)
    {

        $module = Module::where('name', 'My Duties')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $user_id = Auth::user()->id;
        $employee = Employee::where('user_id', $user_id)->first();
        $todayDate = Carbon::now()->toDateString();
        $todayDayName = Carbon::parse($todayDate)->format('l');
        $EmployeeId = $employee->id;
        $services = Service::orderBy('name', 'asc')->get();



        // Today Duties Fetch Here


        $todayDuties = RosterServiceClient::query()
            ->where('employee_id', $employee->id)
            ->where('is_active', 1)
            ->whereDate('date', $todayDate)
            ->with([
                'rosterService.flight',
                'rosterService.slaService'
            ])
            ->orderBy('time_in', 'asc')
            ->get();

        $TodayRosterServicesEvent = RosterServiceEvent::select(
            'roster_service_events.id as event_id',
            'roster_service_events.roster_id',
            'roster_service_events.employee_id',
            'roster_service_events.abbr',
            'roster_service_events.type',
            'roster_service_events.sla_time_in',
            'roster_service_events.sla_time_out',
            'roster_service_events.time_in',
            'roster_service_events.time_out',
            'roster_service_events.terminal_name',
            DB::raw(
                '(
                        SELECT employee_id
                        FROM roster_service_employee
                        WHERE roster_service_employee.roster_id = roster_service_events.roster_id
                        AND roster_service_employee.employee_id IS NOT NULL
                        LIMIT 1) as linked_employee_id'
            )
        )->whereDate('time_in', $todayDate)
            ->where('roster_service_events.employee_id', $employee->id)
            ->orderBy('roster_service_events.time_in')
            ->get();


        $todayDuties = $todayDuties->concat($TodayRosterServicesEvent)->sortBy('time_in')->values();


        $isonLeave = Leave::where('employee_id', $employee->id)
            ->whereDate('start_date', '<=', $todayDate)
            ->whereDate('end_date', '>=', $todayDate)
            ->where('status', 'Approved')
            ->exists();


        $EmployeeDayOff = EmployeeAvailability::where('employee_id', $employee->id)
            ->where('status', 'off')
            ->whereDate('date', $todayDate)
            ->first();

        $employeeNotAvailable = EmployeeNotAvailability::where('employee_id', $employee->id)
            ->where(function ($query) use ($todayDate, $todayDayName) {
                $query->where(function ($q) use ($todayDate) {
                    $q->whereDate('from_date_time', '<=', $todayDate)
                        ->whereDate('to_date_time', '>=', $todayDate);
                })
                    ->orWhere(function ($q) use ($todayDayName) {
                        $q->where('days', $todayDayName)
                            ->where('from_date_time', null)
                            ->where('to_date_time', null);
                    });
            })
            ->exists();




        $todayStartTime = $todayDuties->sortBy('time_in')->first()->time_in ?? null;
        $todayEndTime = $todayDuties->sortByDesc('time_out')->first()->time_out ?? null;
        $todaytotalPeriodHours = $todayStartTime &&  $todayEndTime ? Carbon::parse($todayStartTime)->floatDiffInHours(Carbon::parse($todayEndTime)) : 0;
        $TodaytotalDutyMinutes = 0;

        $TodaytotalDutyBreakMinutes = 0;
        $TodayBreak = $todayDuties->where('is_break', 1)->first();

        if ($TodayBreak) {
            $start = Carbon::parse($TodayBreak->time_in);
            $end = Carbon::parse($TodayBreak->time_out);
            $TodaytotalDutyBreakMinutes += $end->diffInMinutes($start);
        }

        foreach ($todayDuties->where('is_break', 0) as $duty) {
            if ($duty->time_in && $duty->time_out) {
                $start = Carbon::parse($duty->time_in);
                $end = Carbon::parse($duty->time_out);
                $TodaytotalDutyMinutes += $end->diffInMinutes($start);
            }
        }

        $TodaydutyHours = floor($TodaytotalDutyMinutes / 60);
        $TodaydutyMinutes = $TodaytotalDutyMinutes % 60;
        $TodayformattedDutyTime = ($TodaydutyHours ? $TodaydutyHours . 'h ' : '') . ($TodaydutyMinutes ? $TodaydutyMinutes . 'min' : '');

        $TodaydutyBreakHours = floor($TodaytotalDutyBreakMinutes / 60);
        $TodaydutyBreakMinutes = $TodaytotalDutyBreakMinutes % 60;
        $TodayformattedDutyBreakTime = ($TodaydutyBreakHours ? $TodaydutyBreakMinutes . 'h ' : '') . ($TodaydutyBreakMinutes ? $TodaydutyBreakMinutes . 'min' : '');

        $todayShiftHours = floor($todaytotalPeriodHours);
        $todayShiftMinutes = round(($todaytotalPeriodHours - $todayShiftHours) * 60);
        $todayShiftFormattedTime = ($todayShiftHours ? $todayShiftHours . ' hr ' : '') . ($todayShiftMinutes ? $todayShiftMinutes . ' min' : '');


        $TodayDutiesRecord = [
            'todayDuties' => $todayDuties,
            'todayDate' => $todayDate,
            'todayStartTime' => $todayStartTime,
            'todayEndTime' => $todayEndTime,
            'TodayFormattedDutyTime' => $TodayformattedDutyTime,
            'isOnLeave' => $isonLeave,
            'EmployeeDayOff' => $EmployeeDayOff,
            'EmployeeHolidayOff' => $EmployeeDayOff ? $EmployeeDayOff->is_holiday : false,
            'EmployeeNotAvailable' => $employeeNotAvailable,
            'TodayFormattedDutyBreakTime' => $TodayformattedDutyBreakTime,
            'todayShiftFormattedTime' => $todayShiftFormattedTime,
        ];

        // Last Four Week Duties Data Fetch Here

        $today = Carbon::today();

        $weeksData = [];

        // dd(RosterServiceClient::where('id',4202)->with('StaffBreak')->first()->StaffBreak->from,RosterServiceClient::where('id',4202)->with('StaffBreak')->first()->StaffBreak->to);


        // Get data for each week
        for ($i = 0; $i < 5; $i++) {
            $weekStart = $today->copy()->addWeeks($i)->startOfWeek();
            $weekEnd = $weekStart->copy()->endOfWeek();

            $weekData = [
                'week_number' => $weekStart->weekOfYear,
                'start_date' => $weekStart->format('Y-m-d'),
                'end_date' => $weekEnd->format('Y-m-d'),
                'days' => []
            ];

            // Get data for each day of the week
            for ($date = $weekStart->copy(); $date->lte($weekEnd); $date->addDay()) {
                $dayName = $date->format('l');
                $dateStr = $date->format('Y-m-d');

                // Get duties for the day
                $duties = RosterServiceClient::query()
                    ->where('employee_id', $employee->id)
                    ->where('is_active', 1)
                    ->whereDate('date', $dateStr)
                    ->with(['rosterService.flight', 'rosterService.slaService'])
                    ->orderBy('time_in', 'asc')
                    ->get();

                $RosterServicesEvent = RosterServiceEvent::select(
                    'roster_service_events.id as event_id',
                    'roster_service_events.roster_id',
                    'roster_service_events.employee_id',
                    'roster_service_events.abbr',
                    'roster_service_events.type',
                    'roster_service_events.sla_time_in',
                    'roster_service_events.sla_time_out',
                    'roster_service_events.time_in',
                    'roster_service_events.time_out',
                    'roster_service_events.terminal_name',
                    DB::raw(
                        '(
                        SELECT employee_id
                        FROM roster_service_employee
                        WHERE roster_service_employee.roster_id = roster_service_events.roster_id
                        AND roster_service_employee.employee_id IS NOT NULL
                        LIMIT 1) as linked_employee_id'
                    )
                )->whereDate('time_in', $dateStr)
                    ->where('roster_service_events.employee_id', $employee->id)
                    ->orderBy('roster_service_events.time_in')
                    ->get();


                $duties = $duties->concat($RosterServicesEvent)->sortBy('time_in')->values();



                $EmployeeBreaks = StaffBreak::query()
                    ->where('employee_id', $employee->id)
                    ->whereDate('date', $dateStr)
                    ->get();


                $totalBreakMinutes = 0;

                foreach ($EmployeeBreaks as $break) {
                    if ($break->from && $break->to) {
                        $start = Carbon::parse($break->from);
                        $end = Carbon::parse($break->to);
                        $totalBreakMinutes += $end->diffInMinutes($start);
                    }
                }

                // Calculate final hours and minutes
                $breakHours = floor($totalBreakMinutes / 60);
                $breakMinutes = $totalBreakMinutes % 60;





                // Check leave for the day
                $onLeave = Leave::where('employee_id', $employee->id)
                    ->whereDate('start_date', '<=', $dateStr)
                    ->whereDate('end_date', '>=', $dateStr)
                    ->where('status', 'Approved')
                    ->exists();

                // Check day off for the day
                $WeekEmployeeDayOff = EmployeeAvailability::where('employee_id', $employee->id)
                    ->where('status', 'off')
                    ->whereDate('date', $dateStr)
                    ->first();

                // check not avaibility for the day
                $employeeNotAvailable = EmployeeNotAvailability::where('employee_id',  $employee->id)
                    ->where(function ($query) use ($dateStr, $dayName) {
                        $query->where(function ($q) use ($dateStr) {
                            $q->whereDate('from_date_time', '<=', $dateStr)
                                ->whereDate('to_date_time', '>=', $dateStr);
                        })
                            ->orWhere(function ($q) use ($dayName) {
                                $q->where('days', $dayName)
                                    ->where('from_date_time', null)
                                    ->where('to_date_time', null);
                            });
                    })
                    ->exists();



                $StartTime = $duties->sortBy('time_in')->first()->time_in ?? null;
                $EndTime = $duties->sortByDesc('time_out')->first()->time_out ?? null;
                $totalPeriodHours = 0;
                $start = Carbon::parse($StartTime);
                $end = Carbon::parse($EndTime);
                $totalPeriodHours = $start->floatDiffInHours($end);

                $totalDutyMinutes = 0;
                $totalDutyBreakMinutes = 0;
                $Break = $duties->where('is_break', 1)->first();

                if ($Break) {
                    $start = Carbon::parse($Break->time_in);
                    $end = Carbon::parse($Break->time_out);
                    $totalDutyBreakMinutes += $end->diffInMinutes($start);
                }

                foreach ($duties as $duty) {
                    if ($duty->time_in && $duty->time_out) {
                        $start = Carbon::parse($duty->time_in);
                        $end = Carbon::parse($duty->time_out);
                        $totalDutyMinutes += $end->diffInMinutes($start);
                    }
                }

                $dutyHours = floor($totalDutyMinutes / 60);
                $dutyMinutes = $totalDutyMinutes % 60;
                $formattedDutyTime = ($dutyHours ? $dutyHours . 'h ' : '') . ($dutyMinutes ? $dutyMinutes . 'min' : '');

                $shiftHours = floor($totalPeriodHours);
                $shiftMinutes = round(($totalPeriodHours - $shiftHours) * 60);
                $shiftFormattedTime = ($shiftHours ? $shiftHours . ' hr ' : '') . ($shiftMinutes ? $shiftMinutes . ' min' : '');


                $dutyBreakHours = floor($totalDutyBreakMinutes / 60);
                $dutyBreakMinutes = $totalDutyBreakMinutes % 60;
                $formattedDutyBreakTime = ($dutyBreakHours ? $dutyBreakHours . 'h ' : '') . ($dutyBreakMinutes ? $dutyBreakMinutes . 'min' : '');


                $weekData['days'][] = [
                    'date' => $dateStr,
                    'day_name' => $date->format('D'),
                    'breakHours' => $breakHours,
                    'breakMinutes' => $breakMinutes,
                    'dd' => $totalBreakMinutes,
                    'duties' => $duties,
                    'on_leave' => $onLeave,
                    'StartTime' => $StartTime,
                    'EndTime' => $EndTime,
                    'is_day_off' => $WeekEmployeeDayOff,
                    'is_holiday_off' => $WeekEmployeeDayOff ? $WeekEmployeeDayOff->is_holiday : false,
                    'is_not_available' => $employeeNotAvailable,
                    'total_duty_hours' => $formattedDutyTime,
                    'total_period_hours' => number_format($totalPeriodHours, 2),
                    'shiftFormattedTime' => $shiftFormattedTime,
                    'formattedDutyBreakTime' => $formattedDutyBreakTime,
                    'has_duties' => $duties->isNotEmpty()
                ];
            }


            $weeksData[] = $weekData;
        }

        return view('pages.apps.hr-module.my-duties.detail', compact("EmployeeId", "TodayDutiesRecord", "weeksData", "services"));
    }

    public function CustomRangeDuties(Request $request)
    {


        $Validation = Validator::make($request->all(), [
            'fromDate' => 'required|date',
            'toDate' => 'required|date|after_or_equal:fromDate'
        ]);


        if ($Validation->fails()) {

            $errors = $Validation->errors();
            if (!empty($errors)) {
                $firstFieldErrors = reset($errors);
                $firstErrorMessage = reset($firstFieldErrors);
                Flasher::addError($firstErrorMessage[0]);
            }

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
            ]);
        }


        $module = Module::where('name', 'Load And Publish')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'My-duties/custome-range/' . $request->fromDate . '-' . $request->toDate,
        ]);

        $user_id = Auth::user()->id;
        $employee = Employee::where('user_id', $user_id)->first();
        $EmployeeId = $employee->id;
        $fromDate = Carbon::parse($request->fromDate)->startOfDay();
        $toDate = Carbon::parse($request->toDate)->endOfDay();

        $weeksData = [];

        $currentWeekStart = $fromDate->copy()->startOfWeek();
        $currentWeekEnd = $currentWeekStart->copy()->endOfWeek();

        while ($currentWeekStart <= $toDate) {
            $weekStart = $currentWeekStart->lt($fromDate) ? $fromDate->copy() : $currentWeekStart;
            $weekEnd = $currentWeekEnd->gt($toDate) ? $toDate->copy() : $currentWeekEnd;

            $weekData = [
                'week_number' => $weekStart->weekOfYear,
                'start_date' => $weekStart->format('Y-m-d'),
                'end_date' => $weekEnd->format('Y-m-d'),
                'days' => []
            ];

            for ($date = $weekStart->copy(); $date->lte($weekEnd); $date->addDay()) {
                $dayName = $date->format('l');
                $dateStr = $date->format('Y-m-d');

                $duties = RosterServiceClient::query()
                    ->where('employee_id', $employee->id)
                    ->where('is_active', 1)
                    ->whereDate('date', $dateStr)
                    ->with(['rosterService.flight', 'rosterService.slaService'])
                    ->orderBy('time_in', 'asc')
                    ->get();

                $RosterServicesEvent = RosterServiceEvent::select(
                    'roster_service_events.id as event_id',
                    'roster_service_events.roster_id',
                    'roster_service_events.employee_id',
                    'roster_service_events.abbr',
                    'roster_service_events.type',
                    'roster_service_events.sla_time_in',
                    'roster_service_events.sla_time_out',
                    'roster_service_events.time_in',
                    'roster_service_events.time_out',
                    'roster_service_events.terminal_name',
                    DB::raw(
                        '(
                        SELECT employee_id
                        FROM roster_service_employee
                        WHERE roster_service_employee.roster_id = roster_service_events.roster_id
                        AND roster_service_employee.employee_id IS NOT NULL
                        LIMIT 1) as linked_employee_id'
                    )
                )->whereDate('time_in', $dateStr)
                    ->where('roster_service_events.employee_id', $employee->id)
                    ->orderBy('roster_service_events.time_in')
                    ->get();


                $duties = $duties->concat($RosterServicesEvent)->sortBy('time_in')->values();


                $EmployeeBreaks = StaffBreak::query()
                    ->where('employee_id', $employee->id)
                    ->whereDate('date', $dateStr)
                    ->get();


                $totalBreakMinutes = 0;

                foreach ($EmployeeBreaks as $break) {
                    if ($break->from && $break->to) {
                        $start = Carbon::parse($break->from);
                        $end = Carbon::parse($break->to);
                        $totalBreakMinutes += $end->diffInMinutes($start);
                    }
                }

                // Calculate final hours and minutes
                $breakHours = floor($totalBreakMinutes / 60);
                $breakMinutes = $totalBreakMinutes % 60;

                $onLeave = Leave::where('employee_id', $employee->id)
                    ->whereDate('start_date', '<=', $dateStr)
                    ->whereDate('end_date', '>=', $dateStr)
                    ->where('status', 'Approved')
                    ->exists();

                $isDayOff = EmployeeAvailability::where('employee_id', $employee->id)
                    ->where('status', 'off')
                    ->whereDate('date', $dateStr)
                    ->first();

                // check not avaibility for the day
                $employeeNotAvailable = EmployeeNotAvailability::where('employee_id', $employee->id)
                    ->where(function ($query) use ($dateStr, $dayName) {
                        $query->where(function ($q) use ($dateStr) {
                            $q->whereDate('from_date_time', '<=', $dateStr)
                                ->whereDate('to_date_time', '>=', $dateStr);
                        })
                            ->orWhere(function ($q) use ($dayName) {
                                $q->where('days', $dayName)
                                    ->where('from_date_time', null)
                                    ->where('to_date_time', null);
                            });
                    })
                    ->exists();


                $StartTime = $duties->sortBy('time_in')->first()->time_in ?? null;
                $EndTime = $duties->sortByDesc('time_out')->first()->time_out ?? null;
                $totalPeriodHours = 0;
                $start = Carbon::parse($StartTime);
                $end = Carbon::parse($EndTime);
                $totalPeriodHours = $start->floatDiffInHours($end);

                $totalDutyMinutes = 0;
                $totalDutyBreakMinutes = 0;
                $Break = $duties->where('is_break', 1)->first();

                if ($Break) {
                    $start = Carbon::parse($Break->time_in);
                    $end = Carbon::parse($Break->time_out);
                    $totalDutyBreakMinutes += $end->diffInMinutes($start);
                }


                foreach ($duties as $duty) {
                    if ($duty->time_in && $duty->time_out) {
                        $start = Carbon::parse($duty->time_in);
                        $end = Carbon::parse($duty->time_out);
                        $totalDutyMinutes += $end->diffInMinutes($start);
                    }
                }

                $dutyHours = floor($totalDutyMinutes / 60);
                $dutyMinutes = $totalDutyMinutes % 60;
                $formattedDutyTime = ($dutyHours ? $dutyHours . 'h ' : '') . ($dutyMinutes ? $dutyMinutes . 'min' : '');

                $shiftHours = floor($totalPeriodHours);
                $shiftMinutes = round(($totalPeriodHours - $shiftHours) * 60);
                $shiftFormattedTime = ($shiftHours ? $shiftHours . ' hr ' : '') . ($shiftMinutes ? $shiftMinutes . ' min' : '');

                $dutyBreakHours = floor($totalDutyBreakMinutes / 60);
                $dutyBreakMinutes = $totalDutyBreakMinutes % 60;
                $formattedDutyBreakTime = ($dutyBreakHours ? $dutyBreakHours . 'h ' : '') . ($dutyBreakMinutes ? $dutyBreakMinutes . 'min' : '');


                $weekData['days'][] = [
                    'date' => $dateStr,
                    'day_name' => $date->format('D'),
                    'breakHours' => $breakHours,
                    'breakMinutes' => $breakMinutes,
                    'duties' => $duties,
                    'on_leave' => $onLeave,
                    'StartTime' => $StartTime,
                    'EndTime' => $EndTime,
                    'is_day_off' => $isDayOff,
                    'is_holiday_off' => $isDayOff ? $isDayOff->is_holiday : false,
                    'is_not_available' => $employeeNotAvailable,
                    'total_duty_hours' => $formattedDutyTime,
                    'total_period_hours' => number_format($totalPeriodHours, 2),
                    'shiftFormattedTime' => $shiftFormattedTime,
                    'formattedDutyBreakTime' => $formattedDutyBreakTime,
                    'has_duties' => $duties->isNotEmpty()
                ];
            }

            $weeksData[] = $weekData;

            $currentWeekStart->addWeek();
            $currentWeekEnd = $currentWeekStart->copy()->endOfWeek();
        }


        $view = view('pages.apps.hr-module.my-duties.partial.custom-range-duty', compact('weeksData', 'EmployeeId'))->render();


        return response()->json([
            'status' => true,
            'view' => $view,
        ]);
    }

    public function GetBreakTime(Request $request)
    {

        $date = $request->date;
        $employeeId = $request->employeeId;

        $EmployeeBreaks = StaffBreak::query()
            ->where('employee_id', $employeeId)
            ->whereDate('date', $date)
            ->orderBy('from', 'asc')
            ->get();

        return response()->json([
            "status" => true,
            "data" => $EmployeeBreaks,
        ]);
    }
    public function StoreBreakTime(Request $request)
    {

        $date = $request->break_date;
        $employeeId = $request->employee_Id;
        $breakTimes = $request->break_times;


        $todayDuties = RosterServiceClient::query()
            ->where('employee_id', $employeeId)
            ->where('is_active', 1)
            ->whereDate('date', $date)
            ->orderBy('time_in', 'asc')
            ->get();

        $TodayRosterServicesEvent = RosterServiceEvent::select(
            'roster_service_events.id as event_id',
            'roster_service_events.roster_id',
            'roster_service_events.employee_id',
            'roster_service_events.abbr',
            'roster_service_events.type',
            'roster_service_events.sla_time_in',
            'roster_service_events.sla_time_out',
            'roster_service_events.time_in',
            'roster_service_events.time_out',
            'roster_service_events.terminal_name',
            DB::raw(
                '(
                        SELECT employee_id
                        FROM roster_service_employee
                        WHERE roster_service_employee.roster_id = roster_service_events.roster_id
                        AND roster_service_employee.employee_id IS NOT NULL
                        LIMIT 1) as linked_employee_id'
            )
        )->whereDate('time_in', $date)
            ->where('roster_service_events.employee_id', $employeeId)
            ->orderBy('roster_service_events.time_in')
            ->get();

        $todayDuties = $todayDuties->concat($TodayRosterServicesEvent)->sortBy('time_in')->values();

        if ($todayDuties->isEmpty()) {
            Flasher::addError("No active duty found for the selected date");
            return response()->json([
                "status" => false,
                'flasher' => Flasher::render(),
            ]);
        }


        $todayStartTime = $todayDuties->sortBy('time_in')->first()->time_in ? date('H:i', strtotime($todayDuties->sortBy('time_in')->first()->time_in)) : null;
        $todayEndTime = $todayDuties->sortByDesc('time_out')->first()->time_out ? date('H:i', strtotime($todayDuties->sortByDesc('time_out')->first()->time_out)) : null;



        // 1. Existing breaks fetch karo
        $existingBreaks = StaffBreak::where('employee_id', $employeeId)
            ->whereDate('date', $date)
            ->get();

        // Helper function to extract time (HH:MM) from datetime
        $getTime = function ($datetime) {
            return date('H:i', strtotime($datetime));
        };

        // 2. Validate new breaks
        foreach ($breakTimes as $newBreak) {
            $newStart = $getTime($newBreak['start_time']);
            $newEnd = $getTime($newBreak['end_time']);

            if ($newStart < $todayStartTime || $newEnd > $todayEndTime) {
                Flasher::addError("Break time ($newStart - $newEnd) must be within duty time ($todayStartTime - $todayEndTime   )");
                return response()->json([
                    "status" => false,
                    'flasher' => Flasher::render(),
                ]);
            }

            // 2.1. Check against existing breaks
            foreach ($existingBreaks as $existing) {
                $existingStart = $getTime($existing->from);
                $existingEnd = $getTime($existing->to);

                if (($newStart >= $existingStart && $newStart < $existingEnd) ||
                    ($newEnd > $existingStart && $newEnd <= $existingEnd) ||
                    ($newStart <= $existingStart && $newEnd >= $existingEnd)
                ) {

                    Flasher::addError("Time conflict with existing break ($existingStart - $existingEnd)");
                    return response()->json([
                        "status" => false,
                        'flasher' => Flasher::render(),
                    ]);
                }
            }

            // 2.2. Check within same request breaks
            foreach ($breakTimes as $otherBreak) {
                if ($newBreak !== $otherBreak) {
                    $otherStart = $getTime($otherBreak['start_time']);
                    $otherEnd = $getTime($otherBreak['end_time']);

                    if (($newStart >= $otherStart && $newStart < $otherEnd) ||
                        ($newEnd > $otherStart && $newEnd <= $otherEnd) ||
                        ($newStart <= $otherStart && $newEnd >= $otherEnd)
                    ) {

                        Flasher::addError("Multiple breaks cannot overlap ($newStart-$newEnd vs $otherStart-$otherEnd)");
                        return response()->json([
                            "status" => false,
                            'flasher' => Flasher::render(),
                        ]);
                    }
                }
            }
        }


        // Save User Activity Here

        $OldStaffBreaks = StaffBreak::where('employee_id', $employeeId)
            ->whereDate('date', $date)
            ->get();

        $existingBreaksCount = count($OldStaffBreaks);

        $oldValues = [];

        if (!empty($OldStaffBreaks)) {
            foreach ($OldStaffBreaks as $index => $break) {
                $oldValues['Break ' . ($index + 1) . ' Start Time'] = $break?->from != null ? Carbon::parse($break?->from)->format('H:i') : 'N/A';
                $oldValues['Break ' . ($index + 1) . ' End Time'] = $break?->to != null ? Carbon::parse($break?->to)->format('H:i') : 'N/A';
            }
        }

        $newValues = [];


        // 3. Save all breaks if validation passes
        foreach ($breakTimes as $index => $break) {
            StaffBreak::create([
                'employee_id' => $employeeId,
                'date' => $date,
                'from' => $break['start_time'],
                'to' => $break['end_time']
            ]);

            $breakNumber = $existingBreaksCount + $index + 1;
            $newValues['Break ' . $breakNumber . ' Start Time'] = $break['start_time'] != null ? Carbon::parse($break['start_time'])->format('H:i') : 'N/A';
            $newValues['Break ' . $breakNumber . ' End Time'] = $break['end_time'] != null ? Carbon::parse($break['end_time'])->format('H:i') : 'N/A';
        }

        $allKeys = array_unique(array_merge(array_keys($oldValues), array_keys($newValues)));
        $changedValues = [];

        foreach ($allKeys as $key) {
            $oldValue = $oldValues[$key] ?? 'N/A';
            $newValue = $newValues[$key] ?? 'Same Time';

            // Compare values
            if ($oldValue != $newValue) {
                $changedValues[] = [
                    'key' => $key,
                    'old_value' => $oldValue,
                    'new_value' => $newValue
                ];
            }
        }

        if (!empty($changedValues)) {


            $previousValues = [];
            $updatedValues = [];

            foreach ($changedValues as $change) {
                $previousValues[] = [
                    'key' => $change['key'],
                    'value' => $change['old_value']
                ];

                $updatedValues[] = [
                    'key' => $change['key'],
                    'value' => $change['new_value']
                ];
            }

            $module = Module::where('name', 'My Duties')->first();

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'createdValue' =>  $previousValues,
                    'updatedValue' =>   $updatedValues,
                    'name' => "Staff Break " . ($date ? Carbon::parse($date)->format('Y m d') : 'N/A'),
                    'staffId' => $employeeId,
                ]
            );
        }

        Flasher::addSuccess('All breaks added');
        return response()->json([
            "status" => true,
            'flasher' => Flasher::render(),
        ]);
    }
}
