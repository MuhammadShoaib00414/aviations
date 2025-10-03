<?php

namespace App\Http\Controllers\HRM;

use DatePeriod;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Module;
use App\Models\Utility;
use App\Models\Employee;
use App\Models\LeaveLog;
use App\Models\Position;
use Carbon\CarbonPeriod;
use App\Models\HRM\Leave;
use Illuminate\Support\Str;
use App\Exports\LeaveExport;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use App\Models\HRM\LeaveType;
use App\Models\LeaveApproval;
use App\Models\LeaveHierarchy;
use App\Models\ReviewRequired;
use App\Imports\EmployeesImport;
use App\Models\Admin\Department;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\DB;
use Flasher\Laravel\Facade\Flasher;
use App\Http\Controllers\Controller;
use App\Models\EmployeeAvailability;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\HRM\Leave as LocalLeave;
use Yajra\DataTables\Facades\DataTables;
use App\Models\HRM\Employee as HRMEmployee;
use App\Services\EmployeePermissionService;
use App\Services\EmployeeServiceTransection;
use Spatie\GoogleCalendar\Event as GoogleEvent;
use App\Models\EmployeeServiceTransection as EmployeeServiceTransections;

class LeaveController extends Controller
{
    protected $firebaseService;

    private EmployeeServiceTransection $employeeServiceTransection;
    private EmployeePermissionService $employeePermissionService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->employeeServiceTransection = new EmployeeServiceTransection();
        $this->employeePermissionService =  new EmployeePermissionService();
        $this->firebaseService = $firebaseService;
    }

    public function index(Request $request)
    {
        // if (!\Auth::user()->can('Manage Leave')) {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }

        // Save User Page Visit Activity


        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $module = Module::where('name', 'Leave Management')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->pluck('iata_code', 'id');
        return view('pages.apps.hr-module.leave-management.index', compact('airports'));
    }


    public function getUserLeaveDates($user_id)
    {
        $leaves = Leave::where('employee_id', $user_id)->whereNotIn('status', ['BidLeave', 'Declined'])->get(['start_date', 'end_date']);

        $dates = [];

        foreach ($leaves as $leave) {
            $period = Carbon::parse($leave->start_date)->toPeriod($leave->end_date);

            foreach ($period as $date) {
                $dates[] = $date->format('Y-m-d');
            }
        }

        // Fetch off days (like Saturday, Sunday) from the DB
        $offDays = DB::table('employee_off_days')
            ->where('employee_id', $user_id)
            ->value('off_days');

        $offDays = $offDays ? json_decode($offDays) : [];



        return response()->json([
            'leaveDates' => array_values(array_unique($dates)),
            'offDays' => $offDays,
        ]);
    }

    public function entitlementData(Request $request)
    {
        $airportId = $request->input('airport_id');


        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        // Save User Visit Activity

        if ($request->has('airport_id') && $request->input('airport_id') == null) {
            $module = Module::where('name', 'Entitlements')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'hr/leave-management/Entitlements/All',
            ]);
        }

        if ($request->filled('airport_id')) {
            // Save User Visit Activity

            $Airport = Airport::find($request->airport_id, ['iata_code']);
            $module = Module::where('name', 'Entitlements')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'hr/leave-management/Entitlements/' . ($Airport != null ? $Airport->iata_code : "")
            ]);
        }

        // Get all leave types
        $leaveTypes = LeaveType::all();

        // Fetch employees and filter by airport if provided
        $employeesQuery = HRMEmployee::whereIn('airport_id', $AuthEmployeeAirportIds)->with(['leave.leaveType', 'user.airport', 'department', 'designation']);

        if ($airportId) {
            $employeesQuery->whereHas('user.airport', function ($query) use ($airportId) {
                $query->where('id', $airportId);
            });
        }

        $employees = $employeesQuery->get();

        $formattedLeaves = [];

        foreach ($employees as $index => $employee) {
            $user = $employee->user ?? null;
            $airport = $user->airport ?? null;
            $first_name = $employee->first_name ?? '-';
            $last_name = $employee->last_name ?? '-';
            foreach ($leaveTypes as $leaveType) {
                // Get entitlement for this leave type
                $entitlementDays = $leaveType->days ?? 0;

                // Approved leaves for this specific leave type
                //                 dd($employee->leave);
                $approvedLeaves = $employee->leave->where('leave_type_id', $leaveType->id)->where('status', 'Approved');
                $pendingLeaves = $employee->leave->where('leave_type_id', $leaveType->id)->where('status', 'Pending');

                //                $usedDays = $employee->leave->sum('total_leave_days');
                $usedDays = $approvedLeaves->sum('total_leave_days');
                $pendingDays = $pendingLeaves->sum('total_leave_days');
                $balanceDays = $entitlementDays - $usedDays;
                $profileImage = $employee->user?->avatar
                    ? asset('uploads/avatar/' . $employee->user->avatar)
                    : asset('uploads/avatar/' . ($employee->gender === 'Female' ? 'female.jpg' : 'male.jpg'));

                $formattedLeaves[] = [
                    'DT_RowIndex' => count($formattedLeaves) + 1,
                    'picture' => $employee->user && $employee->user->avatar
                        ? "<img src=\"{$profileImage}\" style=\"width:35px; height:35px;\" />"
                        : "<img src=\"{$profileImage}\" style=\"width:35px; height:35px;\" />",
                    'first_name' => '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) . '" target="_blank">' . $first_name . '</a>',
                    'last_name' => '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) . '" target="_blank">' . $last_name . '</a>',
                    'station' => $airport->iata_code ?? '',
                    'department' => $employee->department->name ?? '',
                    'position' => $employee->designation->name ?? '',
                    'work_type' => $employee->work_type ?? '',
                    'leave_type' => $leaveType->title ?? '',
                    'entitlement_days' => $entitlementDays,
                    'used_days' => $usedDays,
                    'pending_days' => $pendingDays,
                    'balance_days' => $balanceDays
                ];
            }
        }

        return response()->json([
            'data' => $formattedLeaves
        ]);
    }


    public function LeaveApproval()
    {

        // if (\Auth::user()->can('Manage Leave')) {

        $leaves = LocalLeave::with(['approvals', 'employees', 'leaveType'])->get();
        return view('leave.leave-approval', compact('leaves'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function LeaveHierarchy()
    {

        // if (\Auth::user()->can('Manage Leave')) {
        //     $leaves = LocalLeave::with(['approvals','employees', 'leaveType'])->get();
        //     return view('leave.leave-hierarchy', compact('leaves'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
        // if (\Auth::user()->can('Manage Leave')) {
        if (\Auth::user()->type == 'employee') {
            $user = \Auth::user();
            $employee = Employee::where('user_id', '=', $user->id)->first();
            $leaves = LocalLeave::where('employee_id', '=', $employee->id)->get();
        } else {
            $leaves = LocalLeave::with(['employees', 'leaveType'])->get();
        }

        return view('leave.leave-hierarchy', compact('leaves'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function create()
    {
        if (\Auth::user()->can('Create Leave')) {
            if (Auth::user()->type == 'employee') {
                $employees = Employee::where('user_id', '=', \Auth::user()->id)->first();
            } else {
                $employees = Employee::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id');
            }
            $leavetypes = LeaveType::get();
            // $leavetypes_days = LeaveType::where('created_by', '=', \Auth::user()->creatorId())->get();

            return view('leave.create', compact('employees', 'leavetypes'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }
    public function store(Request $request)
    {

        //                 dd($request->all());


        // if (\Auth::user()->can('Create Leave')) {
        $validator = \Validator::make(
            $request->all(),
            [
                'employee_id' => 'required',
                'leave_type_id' => 'required',
                'start_dates' => 'required',
                'end_dates' => 'required',
                // 'leave_reason' => 'required',
                // 'remark' => 'required',
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return redirect()->back()->with('error', $messages->first());
        }

        $conflictingLeave = LocalLeave::where('employee_id', $request->employee_id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_dates, $request->end_dates])
                    ->orWhereBetween('end_date', [$request->start_dates, $request->end_dates])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_date', '<=', $request->start_dates)
                            ->where('end_date', '>=', $request->end_dates);
                    });
            })
            ->first();

        if ($conflictingLeave) {
            $message = 'You have already taken leave from ' .
                Carbon::parse($conflictingLeave->start_date)->format('d M Y') . ' to ' .
                Carbon::parse($conflictingLeave->end_date)->format('d M Y');
            return redirect()->back()->with('error', $message);
        }


        // $employee = Employee::where('created_by', '=', \Auth::user()->id)->first();
        $leave_type = LeaveType::find($request->leave_type_id);

        $startDate = new \DateTime($request->start_dates);
        $endDate = new \DateTime($request->end_dates);
        $endDate->add(new \DateInterval('P1D'));
        // $total_leave_days = !empty($startDate->diff($endDate)) ? $startDate->diff($endDate)->days : 0;
        $date = Utility::AnnualLeaveCycle();

        if (\Auth::user()->type == 'employee') {
            // Leave day
            $leaves_used = LocalLeave::where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Approved')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');

            $leaves_pending = LocalLeave::where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Pending')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');
        } else {
            // Leave day
            $leaves_used = LocalLeave::where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Approved')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');

            $leaves_pending = LocalLeave::where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Pending')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');
        }

        $total_leave_days = $request->total_leave_days;

        $return = $leave_type->days - $leaves_used;
        if ($total_leave_days > $return) {
            return redirect()->back()->with('error', __('You are not eligible for leave.'));
        }
        if (!empty($leaves_pending) && $leaves_pending + $total_leave_days > $return) {
            return redirect()->back()->with('error', __('Multiple leave entry is pending.'));
        }
        if ($leave_type->days >= $total_leave_days) {
            $leave = new LocalLeave();
            if (\Auth::user()->type == "employee") {
                $leave->employee_id = $request->employee_id;
            } else {
                $leave->employee_id = $request->employee_id;
            }
            $leave->leave_type_id = $request->leave_type_id;
            $leave->applied_on = date('Y-m-d');
            $leave->start_date = $request->start_dates;
            $leave->end_date = $request->end_dates;
            $leave->total_leave_days = $total_leave_days;
            $leave->leave_reason = $request->leave_reason;
            // $leave->remark           = $request->remark;
            $leave->status = 'Pending';
            $leave->created_by = \Auth::id();

            // Handle file upload
            if ($request->hasFile('profile')) {
                $file = $request->file('profile');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/leave-attachment'), $filename);
                $leave->leave_attachment = $filename;
            }

            $leave->save();

            // Save User Activity Here

            $LeaveType = $request->filled('leave_type_id') ? LeaveType::where('id', $request->leave_type_id)->first() : null;


            $CreatedValue = [
                ['key' => 'Leave Type', 'value' =>  $LeaveType  != null ? $LeaveType->title : 'N/A'],
                ['key' => 'Document', 'value' =>  $request->hasFile('profile') ? 'Attached' : 'Unattached'],
                ['key' => 'Applied Date', 'value' =>  date('Y-m-d')],
                ['key' => 'Start Date', 'value' =>  $request->filled('start_dates')  ? Carbon::parse($request->start_dates)->format('Y-m-d') : 'N/A'],
                ['key' => 'End Date', 'value' =>  $request->filled('end_dates')  ? Carbon::parse($request->end_dates)->format('Y-m-d') : 'N/A'],
                ['key' => 'Total Days', 'value' =>  $request->filled('total_leave_days')  ? $total_leave_days . ' Days' : 'N/A'],
                ['key' => 'Reason', 'value' =>  $request->filled('leave_reason')  ? $request->leave_reason : 'N/A'],

            ];

            $module = Module::where('name', 'Leave Information Request Leave')->first();


            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  $LeaveType  != null ? $LeaveType->title : '',
                    'staffId' => $request->employee_id,
                ]
            );

            $emp = Employee::where('id', $request->employee_id)->select('id', 'airport_id')->first();



            $leaveApproved = LeaveHierarchy::where('position_id', $request->designation_id)->first();
            //            dd($leaveApproved);
            if ($leaveApproved) {
                $leave_approved_by = Position::where('name', $leaveApproved->leave_approved_by)->first();
                $final_approver = Position::where('name', $leaveApproved->final_approver)->first();
                $leave_override = Position::where('name', $leaveApproved->leave_override)->first();
                // Check if any position is null
                //                if (!$leave_approved_by) {
                //                    return redirect()->back()->with('error', __('Leave approved by position is not found'));
                //                }

                //                if (!$final_approver) {
                //                    return redirect()->back()->with('error', __('Final approver position is not found'));
                //                }

                //                if (!$leave_override) {
                //                    return redirect()->back()->with('error', __('Leave override position is not found'));
                //                }
                $employee1 = null;
                $employee2 = null;
                $employee3 = null;

                // Fetch employees based on positions
                if ($leave_approved_by) {
                    $employee1 = HRMEmployee::where('designation_id', $leave_approved_by->id)->where('airport_id', $emp->airport_id)->select('user_id')->first();
                }

                if ($final_approver) {
                    $employee2 = HRMEmployee::where('designation_id', $final_approver->id)->where('airport_id', $emp->airport_id)->select('user_id')->first();
                }

                if ($leave_override) {
                    $employee3 = HRMEmployee::where('designation_id', $leave_override->id)->where('airport_id', $emp->airport_id)->select('user_id')->first();
                }

                // Fetch employees in those positions


                //  dd($employees);
                // Check if any employee is null
                //                if (!$employee1) {
                //                    return redirect()->back()->with('error', __('No employee found for leave approved by position'));
                //                }
                //
                //                if (!$employee2) {
                //                    return redirect()->back()->with('error', __('No employee found for final approver position'));
                //                }
                //
                //                if (!$employee3) {
                //                    return redirect()->back()->with('error', __('No employee found for leave override position'));
                //                }

                // Create and save leave approval
                $leaveApproval = new LeaveApproval([
                    'leave_id' => $leave->id,
                    'leave_approved_by' => $employee1 ? $employee1->user_id : null, // or any other appropriate approver ID
                    'final_approver' => $employee2 ? $employee2->user_id : null, // or any other appropriate approver ID
                    'leave_override' => $employee3 ? $employee3->user_id : null, // or any other appropriate approver ID
                    'status' => 'Pending',
                    'level' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $leaveApproval->save();

                //                $employees = collect([
                //                    HRMEmployee::where('designation_id', $leave_override->id)->first(),
                //                    // HRMEmployee::where('designation_id', $final_approver->id)->first(),
                //                    HRMEmployee::where('designation_id', $leave_approved_by->id)->first(),
                //                ])->filter()->unique('user_id');

                $employees = collect([
                    $leave_override ? HRMEmployee::where('designation_id', $leave_override->id)->first() : null,
                    // $final_approver ? HRMEmployee::where('designation_id', $final_approver->id)->first() : null,
                    $leave_approved_by ? HRMEmployee::where('designation_id', $leave_approved_by->id)->first() : null,
                ])->filter()->unique('user_id');

                foreach ($employees as $employee) {
                    $Nuser = User::where('id', $employee->user_id)->first();
                    $username = auth()->user()->name;

                    if ($Nuser && $Nuser->fcm_token) {
                        $message = "{$username} has applied for leave from {$request->start_dates} to {$request->end_dates} total {$total_leave_days} days";

                        // Send Firebase notification
                        $this->firebaseService->sendNotification('Leave Management', $message, $Nuser->fcm_token);

                        // Create notification in database
                        Notification::create([
                            'user_id' => $employee->user_id,
                            'title' => 'Leave Management',
                            'notification' => $message,
                            'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                            'document' => null,
                        ]);
                    }
                }
            } else {
                return redirect()->back()->with('error', __('No leave hierarchy is found'));
            }
            $user = auth()->user();
            $device_token = $user->fcm_token;
            $employee_id = HRMEmployee::where('user_id', $user->id)->first();
            $response = $this->firebaseService->sendNotification('Leave Management', 'You have applied for leave from ' . $request->start_dates . ' to ' . $request->end_dates . ' Total ' . $total_leave_days . ' Days', $device_token);
            Notification::create([
                'user_id' => auth()->id(),
                'title' => 'Leave Management',
                'notification' => 'You have applied for leave from ' . $request->start_dates . ' to ' . $request->end_dates . ' Total ' . $total_leave_days . ' Days',
                'url' =>  url('/hr/profileview/' . encrypt($employee_id->id)) . '#my_leave_information',
                'document' => null,
            ]);
            return redirect()->back()->with('success', 'Leave created.');
        } else {
            return redirect()->back()->with('error', 'Leave type ' . $leave_type->title . ' is provide maximum ' . $leave_type->days . "  days please make sure your selected days is under " . $leave_type->days . ' days..');
        }
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function storeBidLeave(Request $request)
    {

        //                 dd($request->all());


        // if (\Auth::user()->can('Create Leave')) {
        $validator = \Validator::make(
            $request->all(),
            [
                'employee_id' => 'required',
                'leave_type_id' => 'required',
                'start_dates' => 'required',
                'end_dates' => 'required',
                // 'leave_reason' => 'required',
                // 'remark' => 'required',
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return redirect()->back()->with('error', $messages->first());
        }

        $conflictingLeave = LocalLeave::where('employee_id', $request->employee_id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_dates, $request->end_dates])
                    ->orWhereBetween('end_date', [$request->start_dates, $request->end_dates])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_date', '<=', $request->start_dates)
                            ->where('end_date', '>=', $request->end_dates);
                    });
            })
            ->first();

        if ($conflictingLeave) {
            $message = 'You have already taken leave from ' .
                Carbon::parse($conflictingLeave->start_date)->format('d M Y') . ' to ' .
                Carbon::parse($conflictingLeave->end_date)->format('d M Y');
            return redirect()->back()->with('error', $message);
        }


        // $employee = Employee::where('created_by', '=', \Auth::user()->id)->first();
        $leave_type = LeaveType::find($request->leave_type_id);

        $startDate = new \DateTime($request->start_dates);
        $endDate = new \DateTime($request->end_dates);
        $endDate->add(new \DateInterval('P1D'));
        // $total_leave_days = !empty($startDate->diff($endDate)) ? $startDate->diff($endDate)->days : 0;
        $date = Utility::AnnualLeaveCycle();

        if (\Auth::user()->type == 'employee') {
            // Leave day
            $leaves_used = LocalLeave::where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Approved')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');

            $leaves_pending = LocalLeave::where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Pending')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');
        } else {
            // Leave day
            $leaves_used = LocalLeave::where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Approved')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');

            $leaves_pending = LocalLeave::where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Pending')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');
        }

        $total_leave_days = $request->total_leave_days;

        $return = $leave_type->days - $leaves_used;
        if ($total_leave_days > $return) {
            return redirect()->back()->with('error', __('You are not eligible for leave.'));
        }
        if (!empty($leaves_pending) && $leaves_pending + $total_leave_days > $return) {
            return redirect()->back()->with('error', __('Multiple leave entry is pending.'));
        }
        if ($leave_type->days >= $total_leave_days) {
            $leave = new LocalLeave();
            if (\Auth::user()->type == "employee") {
                $leave->employee_id = $request->employee_id;
            } else {
                $leave->employee_id = $request->employee_id;
            }
            $leave->leave_type_id = $request->leave_type_id;
            $leave->applied_on = date('Y-m-d');
            $leave->start_date = $request->start_dates;
            $leave->end_date = $request->end_dates;
            $leave->total_leave_days = $total_leave_days;
            $leave->leave_reason = $request->leave_reason;
            // $leave->remark           = $request->remark;
            $leave->status = 'BidLeave';
            $leave->created_by = \Auth::id();

            // Handle file upload
            if ($request->hasFile('profile')) {
                $file = $request->file('profile');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/leave-attachment'), $filename);
                $leave->leave_attachment = $filename;
            }

            $leave->save();

            // Save User Activity Here

            $LeaveType = $request->filled('leave_type_id') ? LeaveType::where('id', $request->leave_type_id)->first() : null;


            $CreatedValue = [
                ['key' => 'Leave Type', 'value' =>  $LeaveType  != null ? $LeaveType->title : 'N/A'],
                ['key' => 'Document', 'value' =>  $request->hasFile('profile') ? 'Attached' : 'Unattached'],
                ['key' => 'Applied Date', 'value' =>  date('Y-m-d')],
                ['key' => 'Start Date', 'value' =>  $request->filled('start_dates')  ? Carbon::parse($request->start_dates)->format('Y-m-d') : 'N/A'],
                ['key' => 'End Date', 'value' =>  $request->filled('end_dates')  ? Carbon::parse($request->end_dates)->format('Y-m-d') : 'N/A'],
                ['key' => 'Total Days', 'value' =>  $request->filled('total_leave_days')  ? $total_leave_days . ' Days' : 'N/A'],
                ['key' => 'Reason', 'value' =>  $request->filled('leave_reason')  ? $request->leave_reason : 'N/A'],
                ['key' => 'Status', 'value' =>  'Bid For Leave'],

            ];

            $module = Module::where('name', 'Leave Information Request Leave')->first();


            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' =>  $LeaveType  != null ? $LeaveType->title : '',
                    'staffId' => $request->employee_id,
                ]
            );


            $leaveApproved = LeaveHierarchy::where('position_id', $request->designation_id)->first();
            //            dd($leaveApproved);
            if ($leaveApproved) {
                $leave_approved_by = Position::where('name', $leaveApproved->leave_approved_by)->first();
                $final_approver = Position::where('name', $leaveApproved->final_approver)->first();
                $leave_override = Position::where('name', $leaveApproved->leave_override)->first();
                // Check if any position is null
                //                if (!$leave_approved_by) {
                //                    return redirect()->back()->with('error', __('Leave approved by position is not found'));
                //                }

                //                if (!$final_approver) {
                //                    return redirect()->back()->with('error', __('Final approver position is not found'));
                //                }

                //                if (!$leave_override) {
                //                    return redirect()->back()->with('error', __('Leave override position is not found'));
                //                }
                $employee1 = null;
                $employee2 = null;
                $employee3 = null;

                // Fetch employees based on positions
                if ($leave_approved_by) {
                    $employee1 = HRMEmployee::where('designation_id', $leave_approved_by->id)->where('airport_id', auth()->user()->airport_id)->select('user_id')->first();
                }

                if ($final_approver) {
                    $employee2 = HRMEmployee::where('designation_id', $final_approver->id)->where('airport_id', auth()->user()->airport_id)->select('user_id')->first();
                }

                if ($leave_override) {
                    $employee3 = HRMEmployee::where('designation_id', $leave_override->id)->where('airport_id', auth()->user()->airport_id)->select('user_id')->first();
                }
                // Fetch employees in those positions


                //  dd($employees);
                // Check if any employee is null
                //                if (!$employee1) {
                //                    return redirect()->back()->with('error', __('No employee found for leave approved by position'));
                //                }
                //
                //                if (!$employee2) {
                //                    return redirect()->back()->with('error', __('No employee found for final approver position'));
                //                }
                //
                //                if (!$employee3) {
                //                    return redirect()->back()->with('error', __('No employee found for leave override position'));
                //                }

                // Create and save leave approval
                $leaveApproval = new LeaveApproval([
                    'leave_id' => $leave->id,
                    'leave_approved_by' => $employee1 ? $employee1->user_id : null, // or any other appropriate approver ID
                    'final_approver' => $employee2 ? $employee2->user_id : null, // or any other appropriate approver ID
                    'leave_override' => $employee3 ? $employee3->user_id : null, // or any other appropriate approver ID
                    'status' => 'Pending',
                    'level' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $leaveApproval->save();

                //                $employees = collect([
                //                    HRMEmployee::where('designation_id', $leave_override->id)->first(),
                //                    // HRMEmployee::where('designation_id', $final_approver->id)->first(),
                //                    HRMEmployee::where('designation_id', $leave_approved_by->id)->first(),
                //                ])->filter()->unique('user_id');

                $employees = collect([
                    $leave_override ? HRMEmployee::where('designation_id', $leave_override->id)->first() : null,
                    // $final_approver ? HRMEmployee::where('designation_id', $final_approver->id)->first() : null,
                    $leave_approved_by ? HRMEmployee::where('designation_id', $leave_approved_by->id)->first() : null,
                ])->filter()->unique('user_id');

                foreach ($employees as $employee) {
                    $Nuser = User::where('id', $employee->user_id)->first();
                    $username = auth()->user()->name;

                    if ($Nuser && $Nuser->fcm_token) {
                        $message = "{$username} has applied for leave from {$request->start_dates} to {$request->end_dates} total {$total_leave_days} days";

                        // Send Firebase notification
                        $this->firebaseService->sendNotification('Leave Management', $message, $Nuser->fcm_token);

                        // Create notification in database
                        Notification::create([
                            'user_id' => $employee->user_id,
                            'title' => 'Leave Management',
                            'notification' => $message,
                            'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                            'document' => null,
                        ]);
                    }
                }
            } else {
                return redirect()->back()->with('error', __('No leave hierarchy is found'));
            }
            $user = auth()->user();
            $device_token = $user->fcm_token;
            $employee_id = HRMEmployee::where('user_id', $user->id)->first();
            $response = $this->firebaseService->sendNotification('Leave Management', 'You have applied for leave from ' . $request->start_dates . ' to ' . $request->end_dates . ' Total ' . $total_leave_days . ' Days', $device_token);
            Notification::create([
                'user_id' => auth()->id(),
                'title' => 'Leave Management',
                'notification' => 'You have applied for leave from ' . $request->start_dates . ' to ' . $request->end_dates . ' Total ' . $total_leave_days . ' Days',
                'url' =>  url('/hr/profileview/' . encrypt($employee_id->id)) . '#my_leave_information',
                'document' => null,
            ]);
            return redirect()->back()->with('success', 'Leave created.');
        } else {
            return redirect()->back()->with('error', 'Leave type ' . $leave_type->title . ' is provide maximum ' . $leave_type->days . "  days please make sure your selected days is under " . $leave_type->days . ' days..');
        }
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }


    // app/Http/Controllers/LeaveController.php
    public function getLeaveDetails($leaveId)
    {
        //         dd($leaveId);
        // Retrieve all reviews related to the specified leave ID
        $reviews = LeaveLog::with('user', 'leave')->where('leave_id', $leaveId)->get();
        if ($reviews->isEmpty()) {
            return response()->json([
                'leaveDetails' => [],
                'message' => 'No record found for this leave request.'
            ]);
        }

        // Map through each review to format the leave details
        $leaveDetails = $reviews->map(function ($review) use ($leaveId) {
            $station = Airport::find(User::find($review->user->id)->airport_id)->iata_code ?? '-';
            $leaveTypeinfo = LocalLeave::find($leaveId);
            $leaveType = LeaveType::find($leaveTypeinfo->leave_type_id)->title ?? '-';
            $approvers = HrmEmployee::where('user_id', $review->user_id)->first();
            // var_dump($review->status);

            if ($review->status === 'Declined') {
                $status = 'Declined';
            } elseif ($review->status === 'review-required') {
                $status = 'Review Required';
            } else {
                $status = $review->status;
            }

            //            dd($status);
            return [
                'no' => $review->id,
                'pending_with' => $review->user->name,
                'station' => $station,
                'position' => Position::find($approvers->designation_id)->name ?? '-',
                'message' => $review->status_notes ?? '-',
                'leaveType' => $leaveType,
                'notes' => '-' . $status . ' (' . $review->user->name . ', ' . $review->created_at->format('d M y H:i') . ')',
                'reviewed_at' => $review->created_at->format('d M y H:i'),
                'status' => $status,
                'remark' => $review->remark ?? '-'
            ];
        });
        // exit;
        // Get the leave information and leave type
        $leaveInfo = LocalLeave::find($leaveId);
        $leaveType = LeaveType::find($leaveInfo->leave_type_id)->title ?? '-';
        $employee = HrmEmployee::find($leaveInfo->employee_id);

        // Return the leave details along with other relevant information
        return response()->json([
            'leaveDetails' => $leaveDetails,
            'user_name' => $employee->name,
            'leave_type' => $leaveType,
            'start_date' => $leaveInfo->start_date,
            'end_date' => $leaveInfo->end_date

        ]);
    }

    public function getUserLeaveDetails($leaveId)
    {
        // Retrieve all LeaveApproval records where the leave_id matches
        $leaveApprovals = LeaveApproval::where('leave_id', $leaveId)->get();

        if ($leaveApprovals->isEmpty()) {
            // Return "No record found" if no approvals have been made
            return response()->json([
                'leaveDetails' => [],
                'message' => 'No record found for this leave request.'
            ]);
        }

        // Fetch employee details for approved_by, final_approver, and leave_override
        $approverIds = $leaveApprovals->pluck('leave_approved_by')
            ->merge($leaveApprovals->pluck('final_approver'))
            ->merge($leaveApprovals->pluck('leave_override'))
            ->unique()
            ->filter(); // Remove null values


        $approvers = HrmEmployee::whereIn('user_id', $approverIds)->get()->keyBy('user_id');

        $leaveDetails = [];

        foreach ($leaveApprovals as $leaveApproval) {
            // Skip the record if it's "Approved" and the first approver (level 1)
            if ($leaveApproval->status === 'Approved' && $leaveApproval->leave_approved_by) {
                continue;
            }

            // Define approver types and their corresponding statuses
            $approvalStages = [
                'Approver' => [
                    'id' => $leaveApproval->leave_approved_by,
                    'status' => $leaveApproval->status,
                ],
                'Final Approver' => [
                    'id' => $leaveApproval->final_approver,
                    'status' => $leaveApproval->status,
                ],
                'Override Approver' => [
                    'id' => $leaveApproval->leave_override,
                    'status' => $leaveApproval->status,
                ],
            ];

            foreach ($approvalStages as $role => $data) {
                if ($data['id'] && isset($approvers[$data['id']])) {
                    $employee = $approvers[$data['id']];
                    $station = Airport::find(User::find($employee->user_id)->airport_id)->iata_code ?? '-';
                    $leaveType = LocalLeave::find($leaveId);
                    $leaveDetails[] = [
                        'role' => $role,
                        'pending_with' => $employee->name,
                        'station' => $station,
                        'position' => Position::find($employee->designation_id)->name ?? '-',
                        'message' => $leaveType->leave_reason ?? '',
                        'leaveType' => LeaveType::find($leaveType->leave_type_id)->title ?? '-',
                        'notes' => '-' . $data['status'] . ' (' . $employee->name . ', ' . $leaveApproval->created_at->format('d M y H:i') . ')',
                        'reviewed_at' => $leaveApproval->created_at->format('d M y H:i'),
                        'status' => $data['status']
                    ];
                }
            }
        }

        // Get the leave information
        $leaveInfo = LocalLeave::withTrashed()->find($leaveId);
        $employee = HrmEmployee::find($leaveInfo->employee_id);

        return response()->json([
            'leaveDetails' => $leaveDetails,
            'user_name' => $employee->name,
            'leave_type' => LeaveType::find($leaveInfo->leave_type_id)->title,
            'start_date' => $leaveInfo->start_date,
            'end_date' => $leaveInfo->end_date,
        ]);
    }



    public function getUserLeaveDetailApproval($leaveId)
    {
        //        $leaveApprovals = LeaveApproval::where('leave_id', $leaveId)
        //            ->whereNotNull('leave_approved_by')
        //            ->whereNotNull('final_approver')
        //            ->whereNotNull('leave_override')
        //            ->get();

        $leaveApprovals = LeaveApproval::where('leave_id', $leaveId)
            ->get();



        // Step 2: Retrieve ReviewRequired records
        $reviewRequiredRecords = ReviewRequired::where('leave_id', $leaveId)->get();

        // Step 3: Extract user IDs from both records and ensure they are unique
        $leaveApprovalIds = $leaveApprovals->pluck('leave_approved_by')
            ->merge($leaveApprovals->pluck('final_approver'))
            // ->merge($leaveApprovals->pluck('leave_override'))
            ->unique(); // Ensure IDs are unique

        $reviewRequiredIds = $reviewRequiredRecords->pluck('employee_id')->unique();
        // dd( $reviewRequiredIds);
        // Step 4: Merge and remove duplicates
        $combinedIdss = $leaveApprovalIds->merge($reviewRequiredIds)->unique()->toArray();

        $combinedIds = array_filter($combinedIdss);
        // dd( array_filter($combinedIds));

        // Check if the combined IDs array is empty
        if (empty($combinedIds)) {
            // Return "No record found" if no approvals or reviews have been made
            return response()->json([
                'leaveDetails' => [],
                'message' => 'No record found for this leave request.'
            ]);
        }

        $approvers = HrmEmployee::whereIn('user_id', $combinedIds)->get()->keyBy('user_id');
        $leaveDetails = [];
        // Step 6: Process LeaveApprovals
        foreach ($leaveApprovals as $leaveApproval) {
            $approvalStages = [
                'Approver' => $leaveApproval->leave_approved_by,
                'Final Approver' => $leaveApproval->final_approver,
                'Override Approver' => $leaveApproval->leave_override,
            ];

            foreach ($combinedIds as $role => $userId) {
                if ($userId && isset($approvers[$userId])) {
                    $employee = $approvers[$userId];
                    $station = Airport::find(User::find($employee->user_id)->airport_id)->iata_code ?? '-';
                    $leaveType = LocalLeave::withTrashed()->find($leaveId);
                    $leaveStatus = $reviewRequiredRecords->firstWhere('user_id', $userId);

                    if ($leaveStatus && $leaveStatus->status == 'Declined') {
                        $status = 'Declined';
                    } else {
                        $status = $leaveStatus ? $leaveStatus->status : null;
                    }


                    $leaveDetails[] = [
                        'pending_with' => $employee->name,
                        'station' => $station,
                        'position' => Position::find($employee->designation_id)->name ?? '-',
                        'message' => $leaveType->leave_reason ?? '',
                        'leaveType' => LeaveType::find($leaveType->leave_type_id)->title ?? '-',
                        'notes' => '-' . $status . ' (' . $employee->name . ', ' . $leaveApproval->created_at->format('d M y H:i') . ')',
                        'reviewed_at' => $leaveApproval->created_at->format('d M y H:i'),
                        'status' => $leaveStatus->status ?? 'Pending',
                    ];
                }
            }
        }

        // Step 7: Process ReviewRequired
        foreach ($reviewRequiredRecords as $reviewRequired) {
            if (isset($approvers[$reviewRequired->user_id])) {
                $employee = $approvers[$reviewRequired->user_id];
                $station = Airport::find(User::find($employee->user_id)->airport_id)->iata_code ?? '-';
                $leaveType = LocalLeave::withTrashed()->find($leaveId);

                // Check if a record with this user ID already exists in leaveDetails
                $exists = false;
                foreach ($leaveDetails as $detail) {
                    if ($detail['pending_with'] === $employee->name) {
                        $exists = true;
                        break;
                    }
                }

                if ($leaveStatus && $leaveStatus->status == 'Declined') {
                    $status = 'Declined';
                } else {
                    $status = $leaveStatus ? $leaveStatus->status : null;
                }


                // If the record does not exist, add it to leaveDetails
                if (!$exists) {
                    $leaveDetails[] = [
                        'pending_with' => $employee->name,
                        'station' => $station,
                        'position' => Position::find($employee->designation_id)->name ?? '-',
                        'message' => $leaveType->leave_reason ?? '',
                        'leaveType' => LeaveType::find($leaveType->leave_type_id)->title ?? '-',
                        'notes' => '-' . $status . ' (' . $employee->name . ', ' . $reviewRequired->created_at->format('d M y H:i') . ')',
                        'reviewed_at' => $reviewRequired->created_at->format('d M y H:i'),
                        'status' => $reviewRequired->status ?? 'Pending',
                    ];
                }
            }
        }


        // Get the leave information
        $leaveInfo = LocalLeave::withTrashed()->find($leaveId);
        $employee = HrmEmployee::find($leaveInfo->employee_id);

        return response()->json([
            'leaveDetails' => $leaveDetails,
            'user_name' => $employee->name,
            'leave_type' => LeaveType::find($leaveInfo->leave_type_id)->title,
            'start_date' => $leaveInfo->start_date,
            'end_date' => $leaveInfo->end_date,
        ]);
    }


    public function show($id)
    {
        //        if (\Auth::user()->can('Manage Leave')) {
        $airportFilter = $id;

        if (\Auth::user()->type == 'employee') {
            $user = \Auth::user();
            $employee = Employee::where('user_id', '=', $user->id)->first();
            $leaves = LocalLeave::where('employee_id', '=', $employee->id);

            if ($airportFilter) {
                $leaves = $leaves->whereHas('employees.user', function ($query) use ($airportFilter) {
                    $query->where('airport_id', $airportFilter);
                });
            }

            $leaves = $leaves->get();
        } else {
            $leaves = LocalLeave::where('created_by', '=', \Auth::id())->with(['employees', 'leaveType']);

            if ($airportFilter) {
                $leaves = $leaves->whereHas('employees.user', function ($query) use ($airportFilter) {
                    $query->where('airport_id', $airportFilter);
                });
            }

            $leaves = $leaves->get();
        }

        $airports = \DB::table('airports')->where('handling_airport', 1)->get();
        return view('pages.apps.hr-module.leave-management.index', compact('leaves', 'airports', 'airportFilter'));
        //        } else {
        //            return redirect()->back()->with('error', __('Permission denied.'));
        //        }
    }

    public function edit(LocalLeave $leave)
    {

        if (\Auth::user()->can('Edit Leave')) {
            if ($leave->created_by == \Auth::user()->creatorId()) {

                if (Auth::user()->type == 'employee') {
                    $employees = Employee::where('employee_id', '=', \Auth::user()->creatorId())->first();
                } else {
                    $employees = Employee::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id');
                }

                // $employees = Employee::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id');

                // $leavetypes = LeaveType::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('title', 'id');
                $leavetypes = LeaveType::where('created_by', '=', \Auth::user()->id)->get();

                return view('leave.edit', compact('leave', 'employees', 'leavetypes'));
            } else {
                return response()->json(['error' => __('Permission denied.')], 401);
            }
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function update(Request $request, $leave)
    {

        //   dd($request->all());
        $leave = LocalLeave::find($leave);
        // dd($leave->employee_id);
        //        if (\Auth::user()->can('Edit Leave')) {
        if ($leave->created_by == Auth::user()->id) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'leave_type_id' => 'required',
                    'start_date' => 'required',
                    'end_date' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }
            $leave_type = LeaveType::find($request->leave_type_id);
            $employee = HRMEmployee::where('user_id', '=', \Auth::user()->id)->first();


            $startDate = new \DateTime($request->start_date);
            $endDate = new \DateTime($request->end_date);
            $endDate->add(new \DateInterval('P1D'));
            // $total_leave_days = !empty($startDate->diff($endDate)) ? $startDate->diff($endDate)->days : 0;
            $date = Utility::AnnualLeaveCycle();

            if (\Auth::user()->type == 'employee') {
                // Leave day
                // dd($employee);
                $leaves_used = LocalLeave::whereNotIn('id', [$leave->id])->where('employee_id', '=', $employee->id)->where('leave_type_id', $leave_type->id)->where('status', 'Approved')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');

                $leaves_pending = LocalLeave::whereNotIn('id', [$leave->id])->where('employee_id', '=', $employee->id)->where('leave_type_id', $leave_type->id)->where('status', 'Pending')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');
            } else {
                // Leave day
                $leaves_used = LocalLeave::whereNotIn('id', [$leave->id])->where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Approved')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');

                $leaves_pending = LocalLeave::whereNotIn('id', [$leave->id])->where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Pending')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');
            }

            $total_leave_days = !empty($startDate->diff($endDate)) ? $startDate->diff($endDate)->days : 0;

            $return = $leave_type->days - $leaves_used;
            if ($total_leave_days > $return) {
                return redirect()->back()->with('error', __('You are not eligible for leave.'));
            }

            if (!empty($leaves_pending) && $leaves_pending + $total_leave_days > $return) {
                return redirect()->back()->with('error', __('Multiple leave entry is pending.'));
            }

            if ($leave_type->days >= $total_leave_days) {
                if (\Auth::user()->type == 'employee') {
                    $leave->employee_id = $leave->employee_id;
                } else {
                    $leave->employee_id = $leave->employee_id;
                }
                $leave->leave_type_id = $request->leave_type_id;
                $leave->start_date = $request->start_date;
                $leave->end_date = $request->end_date;
                $leave->total_leave_days = $total_leave_days;
                $leave->leave_reason = $request->leave_reason;
                // $leave->remark           = $request->remark;
                // $leave->status           = $request->status;
                if ($request->hasFile('profile')) {
                    $file = $request->file('profile');
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/leave-attachment'), $filename);
                    $leave->leave_attachment = $filename;
                }

                // Check if a record already exists for the given leave_id
                $existingRecord = ReviewRequired::where('leave_id', $leave->id)->first();
                $existingRecordLeave = LocalLeave::where('id', $leave->id)->first();
                $leaveApproval = LeaveApproval::where('leave_id', $leave->id)->first();

                $currentEmployee = HRMEmployee::where('user_id', Auth::user()->id)->first();

                if ($existingRecordLeave) {
                    // Update the status to 'Pending' if the leave record exists
                    $existingRecordLeave->status = 'Pending';
                    $existingRecordLeave->save();
                }

                if ($leaveApproval) {
                    // Update the status to 'Pending' if the leave record exists
                    $leaveApproval->status = 'Pending';
                    $leaveApproval->level = 1; // Assuming 'level' needs to be updated
                    $leaveApproval->save();
                }

                if ($existingRecord) {
                    // Update the existing ReviewRequired record
                    $existingRecord->level = 1; // Assuming 'level' needs to be updated
                    $existingRecord->status = 'Pending'; // Assuming 'level' needs to be updated
                    $existingRecord->save();

                    // Optionally create a new ReviewRequired record (if needed)
                    $reviewRequired = new LeaveLog();
                    $reviewRequired->user_id = $currentEmployee->user_id; // Use the correct user_id
                    $reviewRequired->leave_id = $existingRecord->leave_id;
                    $reviewRequired->status_notes = $existingRecord->status_notes;
                    $reviewRequired->status = 'Pending';

                    $reviewRequired->level = 3; // Set the level to 1 if required
                    $reviewRequired->save();
                } else {
                    // If no existing record, create a new one
                    // $reviewRequired = new ReviewRequired();
                    // $reviewRequired->user_id = Auth::user()->id;
                    // $reviewRequired->leave_id = $leave->id;
                    // $reviewRequired->status_notes = $leave->leave_reason;
                    // $reviewRequired->status = 'Pending';
                    // $reviewRequired->level = 1;
                    // $reviewRequired->save();
                }

                $leave->save();
                // dd($leaveApproval);
                $employees = collect([
                    HRMEmployee::where('user_id', $leaveApproval->leave_approved_by)->first(),
                    // HRMEmployee::where('designation_id', $final_approver->id)->first(),
                    HRMEmployee::where('user_id', $leaveApproval->leave_override)->first(),
                ])->filter()->unique('user_id');

                foreach ($employees as $employee) {
                    $Nuser = User::where('id', $employee->user_id)->first();
                    $username = auth()->user()->name;

                    if ($Nuser && $Nuser->fcm_token) {
                        $message = "{$username} has applied for leave from {$request->start_dates} to {$request->end_dates} total {$total_leave_days} days";

                        // Send Firebase notification
                        $this->firebaseService->sendNotification('Leave Management', $message, $Nuser->fcm_token);

                        // Create notification in database
                        Notification::create([
                            'user_id' => $employee->user_id,
                            'title' => 'Leave Management',
                            'notification' => $message,
                            'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                            'document' => null,
                        ]);
                    }
                }
                $user = auth()->user();
                $device_token = $user->fcm_token;
                $employee_id = HRMEmployee::where('user_id', $user->id)->first();
                $response = $this->firebaseService->sendNotification('Leave Management', 'You have applied for leave from ' . $request->start_dates . ' to ' . $request->end_dates . ' Total ' . $total_leave_days . ' Days', $device_token);
                Notification::create([
                    'user_id' => auth()->id(),
                    'title' => 'Leave Management',
                    'notification' => 'You have applied for leave from ' . $request->start_dates . ' to ' . $request->end_dates . ' Total ' . $total_leave_days . ' Days',
                    'url' =>  url('/hr/profileview/' . encrypt($employee_id->id)) . '#my_leave_information',
                    'document' => null,
                ]);
                Flasher::addSuccess('Leave updated');
                return response()->json([
                    // 'flasher' => Flasher::render(),
                    'success' => true,
                ]);
            } else {
                Flasher::addError('Leave type ' . $leave_type->name . ' is provide maximum ' . $leave_type->days . "  days please make sure your selected days is under " . $leave_type->days . ' days.');
                return response()->json([
                    'flasher' => Flasher::render(),
                    'error' => true,
                ]);
            }
        } else {
            Flasher::addError('Permission denied.');
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
        }
        //        } else {
        //            return redirect()->back()->with('error', __('Permission denied.'));
        //        }
    }

    // Delete Leave
    public function destroy(Request $request,  $id)
    {


        $leave = LocalLeave::findOrFail($id);
        $emp_id = $leave->employee_id;
        $start_date = $leave->start_date;
        $end_date = $leave->end_date;
        // Current Approval, Final Approver, and Override checks
        $currentApproval = LeaveApproval::where('leave_id', $id)
            ->first();


        //if (Auth::user()->can('Delete Leave')) {

        if ($leave->created_by == Auth::user()->id) {

            $leave->status = 'Cancelled';
            $leave->remark = $request->remark;

            if ($leave->save()) {

                $leave_approval = LeaveApproval::where('leave_id', $leave->id)->first();
                $leave_approval->status = 'Cancelled';
                $leave_approval->level = 0;
                $leave_approval->save();

                $leaveLog = new LeaveLog();
                $leaveLog->user_id = Auth::user()->id;
                $leaveLog->leave_id = $leave->id;
                $leaveLog->status_notes = Auth::user()->name . ' cancelled the leave';
                $leaveLog->status = 'Cancelled';
                $leaveLog->remark = $request->remark;
                $leaveLog->save();
                //                    $leave->delete();
                $user = auth()->user();
                $device_token = $user->fcm_token;
                $employee_id = HRMEmployee::where('user_id', $user->id)->first();
                $message = "You cancellled the leave request for the period between {$start_date} to {$end_date}.";
                $response = $this->firebaseService->sendNotification('Leave Management', $message, $device_token);
                Notification::create([
                    'user_id' => auth()->id(),
                    'title' => 'Leave Management',
                    'notification' => $message,
                    'url' => url('/hr/profileview/' . encrypt($employee_id->id)) . '#my_leave_information',
                    'document' => null,
                ]);

                // First Approval Notification
                $first_app_message = "{$user->name} has cancelled the leave request for the period between {$start_date} to {$end_date}.";
                $first_approval = User::where('id', $currentApproval->leave_approved_by)->first();
                $response = $this->firebaseService->sendNotification('Leave Management', $first_app_message, $first_approval->fcm_token);
                $first_employee_id = HRMEmployee::where('user_id', $currentApproval->leave_approved_by)->first();

                Notification::create([
                    'user_id' => $currentApproval->leave_approved_by,
                    'title' => 'Leave Management',
                    'notification' => $first_app_message,
                    'url' => url('/hr/leave-management') . '#tabLeaveRequest-VoidLeaves',
                    'document' => null,
                ]);
                // Overrider Approval Notification
                $last_approval = User::where('id', $currentApproval->leave_override)->first();
                if ($last_approval) {
                    $response = $this->firebaseService->sendNotification('Leave Management', $first_app_message, $last_approval->fcm_token);
                    $last_employee_id = HRMEmployee::where('user_id', $currentApproval->leave_override)->first();

                    Notification::create([
                        'user_id' => $currentApproval->leave_override,
                        'title' => 'Leave Management',
                        'notification' => $first_app_message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-VoidLeaves',
                        'document' => null,
                    ]);
                }


                Flasher::addSuccess('Leave cancelled');
                return response()->json([
                    'flasher' => Flasher::render(),
                    'success' => true,
                ]);
            } else {
                Flasher::addError('Failed to update leave status.');
                return response()->json([
                    'flasher' => Flasher::render(),
                    'error' => true,
                ]);
            }
        } else {
            Flasher::addError('Permission denied. You can only cancel your own leave.');
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
        }
        //        } else {
        //            return response()->json(['error' => __('Permission denied.')], 403);
        //        }
    }


    public function export()
    {
        $name = 'leave_' . date('Y-m-d i:h:s');
        $data = Excel::download(new LeaveExport(), $name . '.xlsx');

        return $data;
    }

    public function getActionData($id)
    {
        $leave = LocalLeave::with('approvals', 'approvals.approver')->find($id);

        $employee = Employee::with(['department', 'devicedesignation'])->find($leave->employee_id);
        $leavetype = LeaveType::find($leave->leave_type_id);

        $station = Airport::where('id', $employee->airport_id)->select('iata_code')->first();
        $iata_code = $station->iata_code ?? '-';



        return response()->json([
            'employee' => $employee,
            'leavetype' => $leavetype,
            'leave' => $leave,
            'total_days' => $leave->total_leave_days,
            'employee_station' => $iata_code,

        ]);
    }



    public function changeAction(Request $request)
    {
        //                dd($request->all());

        $leave = LocalLeave::find($request->leave_id);
        $emp_id = $leave->employee_id;
        $start_date = $leave->start_date;
        $end_date = $leave->end_date;

        if ($request->staff_id) {

            $employee = HRMEmployee::where('id', $request->staff_id)->select('user_id', 'name')->first();
            $userId = $employee->user_id;
            $userName = $employee->name;
        } else {
            $user = auth()->user();
            $userId = $user->id;
            $userName = $user->name;
        }



        // Current Approval, Final Approver, and Override checks
        $currentApproval = LeaveApproval::where('leave_id', $request->leave_id)
            ->where('leave_approved_by', $userId)
            ->first();

        $final_approver = LeaveApproval::where('leave_id', $request->leave_id)
            ->where('final_approver', $userId)
            ->first();

        $leave_override = LeaveApproval::where('leave_id', $request->leave_id)
            ->where('leave_override', $userId)
            ->first();

        $getUserid = HRMEmployee::where('user_id', Auth::user()->id)->first();


        if ($request->status && $request->status == 'review-required') {

            $reviewRequired = new ReviewRequired();
            $reviewRequired->user_id = $userId;
            $reviewRequired->leave_id = $request->leave_id;
            $reviewRequired->status = 'review-required';
            $reviewRequired->status_notes = $userName . ' requested review';


            $reviewRequired->save();

            if ($currentApproval) {


                $currentApproval->level = 1;
                $currentApproval->status = 'review-required';
                $currentApproval->save();
                LeaveLog::create([
                    'user_id' => $userId,
                    'leave_id' => $request->leave_id,
                    'status_notes' => $userName . ' requested review',
                    'status' => $request->status,
                    'remark' => $request->remark,
                    'level' => 1,
                ]);

                // Sending Notification and Saving Notification
                $user = auth()->user();
                $device_token = $user->fcm_token;
                $employee_detail = HRMEmployee::where('id', $emp_id)->first();
                $end_employee_details = User::where('id', $employee_detail->user_id)->first();
                $end_employee_fcm_token = $end_employee_details->fcm_token;
                // For First Approval user
                $message = "You have requested {$employee_detail->name} to change the leave request for the period between {$start_date} to {$end_date}.";
                $response = $this->firebaseService->sendNotification('Leave Management', $message, $device_token);
                Notification::create([
                    'user_id' => auth()->id(),
                    'title' => 'Leave Management',
                    'notification' => $message,
                    'url' => url('/hr/leave-management') . '#tabLeaveRequest-OverrideLeaves',
                    'document' => null,
                ]);
                // For Aprroved Request user
                $message_enduser = "{$user->name} has requested you to change your leave request for the period between {$start_date} to {$end_date}";
                $response = $this->firebaseService->sendNotification('Leave Management', $message_enduser, $end_employee_fcm_token);
                Notification::create([
                    'user_id' => $end_employee_details->id,
                    'title' => 'Leave Management',
                    'notification' => $message_enduser,
                    'url' => url('/hr/profileview/' . encrypt($employee_detail->id)) . '#my_leave_information',
                    'document' => null,
                ]);

                // For Final Approval User
                $overider_employee = User::where('id', $currentApproval->leave_override)->first();

                if ($overider_employee) {
                    $over_device_token = $overider_employee->fcm_token;
                    $over_message = "{$user->name} have requested {$employee_detail->name} to change the leave request for the period between {$start_date} to {$end_date}.";
                    $response = $this->firebaseService->sendNotification('Leave Management', $over_message, $over_device_token);
                    Notification::create([
                        'user_id' => $overider_employee->id,
                        'title' => 'Leave Management',
                        'notification' => $over_message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-OverrideLeaves',
                        'document' => null,
                    ]);
                }
            } elseif ($final_approver) {



                $final_approver->level = 2;
                $final_approver->status = 'review-required';
                $final_approver->save();
                LeaveLog::create([
                    'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                    'leave_id' => $request->leave_id,
                    'status_notes' => $userName . ' requested review',
                    'status' => $request->status,
                    'remark' => $request->remark,
                    'level' => 2,
                ]);
                // Sending Notification and Saving Notification
                $user = auth()->user();
                $device_token = $user->fcm_token;
                $employee_detail = HRMEmployee::where('id', $emp_id)->first();
                $end_employee_details = User::where('id', $employee_detail->user_id)->first();
                $end_employee_fcm_token = $end_employee_details->fcm_token;

                // For First Approval user
                $message = "You have requested {$employee_detail->name} to change the leave request for the period between {$start_date} to {$end_date}.";
                $response = $this->firebaseService->sendNotification('Leave Management', $message, $device_token);

                Notification::create([
                    'user_id' => auth()->id(),
                    'title' => 'Leave Management',
                    'notification' => $message,
                    'url' => url('/hr/leave-management') . '#tabLeaveRequest-OverrideLeaves',
                    'document' => null,
                ]);
                // For Aprroved Request user
                $message_enduser = "{$user->name} has requested you to change your leave request for the period between {$start_date} to {$end_date}";
                $response = $this->firebaseService->sendNotification('Leave Management', $message_enduser, $end_employee_fcm_token);
                Notification::create([
                    'user_id' => $end_employee_details->id,
                    'title' => 'Leave Management',
                    'notification' => $message_enduser,
                    'url' => url('/hr/profileview/' . encrypt($employee_detail->id)) . '#my_leave_information',
                    'document' => null,
                ]);

                // // For Final Approval User
                $Final_employee_detail = User::where('id', $final_approver->leave_approved_by)->first();
                // $employee_final_detail = HRMEmployee::where('user_id', $Final_employee_detail->id)->first();
                $Final_device_token = $Final_employee_detail->fcm_token;
                $Final_message = "{$user->name} have requested {$employee_detail->name} to change the leave request for the period between {$start_date} to {$end_date}.";
                $response = $this->firebaseService->sendNotification('Leave Management', $Final_message, $Final_device_token);
                Notification::create([
                    'user_id' => $Final_employee_detail->id,
                    'title' => 'Leave Management',
                    'notification' => $Final_message,
                    'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                    'document' => null,
                ]);

                // // For Final Approval User
                $overider_employee = User::where('id', $final_approver->leave_override)->first();
                // $overider_employee_details = HRMEmployee::where('user_id', $overider_employee->id)->first();
                $over_device_token = $overider_employee->fcm_token;
                $over_message = "{$user->name} have requested {$employee_detail->name} to change the leave request for the period between {$start_date} to {$end_date}.";
                $response = $this->firebaseService->sendNotification('Leave Management', $over_message, $over_device_token);
                Notification::create([
                    'user_id' => $overider_employee->id,
                    'title' => 'Leave Management',
                    'notification' => $over_message,
                    'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                    'document' => null,
                ]);
            } elseif ($leave_override) {


                $leave_override->level = 3;
                // $leave_override->employee_id = Auth::user()->id;
                $leave_override->status = 'review-required';
                $leave_override->save();
                LeaveLog::craete([
                    'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                    'leave_id' => $request->leave_id,
                    'status_notes' => $userName . ' requested review',
                    'status' => 'review-required',
                    'remark' => $request->remark,
                    'level' => 3,
                ]);


                // Sending Notification and Saving Notification
                $user = auth()->user();
                $device_token = $user->fcm_token;
                $employee_detail = HRMEmployee::where('id', $emp_id)->first();
                $end_employee_details = User::where('id', $employee_detail->user_id)->first();
                $end_employee_fcm_token = $end_employee_details->fcm_token;
                // For First Approval user
                $message = "You have requested {$employee_detail->name} to change the leave request for the period between {$start_date} to {$end_date}.";
                $response = $this->firebaseService->sendNotification('Leave Management', $message, $device_token);

                Notification::create([
                    'user_id' => auth()->id(),
                    'title' => 'Leave Management',
                    'notification' => $message,
                    'url' => url('/hr/leave-management') . '#tabLeaveRequest-OverrideLeaves',
                    'document' => null,
                ]);
                // For Aprroved Request user
                $message_enduser = "{$user->name} has requested you to change your leave request for the period between {$start_date} to {$end_date}.";
                $response = $this->firebaseService->sendNotification('Leave Management', $message_enduser, $end_employee_fcm_token);
                Notification::create([
                    'user_id' => $end_employee_details->id,
                    'title' => 'Leave Management',
                    'notification' => $message_enduser,
                    'url' => url('/hr/profileview/' . encrypt($employee_detail->id)) . '#my_leave_information',
                    'document' => null,
                ]);

                // // For Final Approval User
                $Final_employee_detail = User::where('id', $leave_override->leave_approved_by)->first();
                // $employee_final_detail = HRMEmployee::where('user_id', $Final_employee_detail->id)->first();
                $Final_device_token = $Final_employee_detail->fcm_token;
                $Final_message = "{$user->name} has approved {$employee_detail->name}'s leave request for the period between {$start_date} to {$end_date}.";
                $response = $this->firebaseService->sendNotification('Leave Management', $Final_message, $Final_device_token);
                Notification::create([
                    'user_id' => $Final_employee_detail->id,
                    'title' => 'Leave Management',
                    'notification' => $Final_message,
                    'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                    'document' => null,
                ]);

                // // For Final Approval User
                $overider_employee = User::where('id', $leave_override->final_approver)->first();
                // $overider_employee_details = HRMEmployee::where('user_id', $overider_employee->id)->first();
                $over_device_token = $overider_employee->fcm_token;
                $over_message = "{$user->name} has approved {$employee_detail->name}'s leave request for the period between {$start_date} to {$end_date}.";
                $response = $this->firebaseService->sendNotification('Leave Management', $over_message, $over_device_token);
                Notification::create([
                    'user_id' => $overider_employee->id,
                    'title' => 'Leave Management',
                    'notification' => $over_message,
                    'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                    'document' => null,
                ]);
            }
            $leave->status = 'review-required';
            $leave->remark = $request->remark;
            $leave->save();

            Flasher::addSuccess('Leave updated');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);

            //            return redirect()->back()->with('success', __('Leave successfully updated.'));
        }
        if ($request->status) {

            // Handle approval or other status changes
            if ($request->status == 'Approved') {

                if ($currentApproval) {

                    $currentApproval->status = $request->status;
                    $currentApproval->level = 1;
                    $currentApproval->save();

                    LeaveLog::create([
                        'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                        'leave_id' => $request->leave_id,
                        'status_notes' => $userName . ' approved the leave',
                        'status' => $request->status,
                        'remark' => $request->remark,
                        'level' => 1,
                    ]);
                    ReviewRequired::create([
                        'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                        'leave_id' => $request->leave_id,
                        'status_notes' => $userName . ' approved the leave',
                        'status' => $request->status,
                        'remark' => $request->remark,
                        'level' => 1,
                    ]);

                    // Sending Notification and Saving Notification
                    // For Approval User
                    $user = auth()->user();
                    $device_token = $user->fcm_token;
                    $employee_detail = HRMEmployee::where('id', $emp_id)->first();
                    $message = "You have approved {$employee_detail->name} leave for the period between {$start_date} to {$end_date}.";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message, $device_token);
                    Notification::create([
                        'user_id' => auth()->id(),
                        'title' => 'Leave Management',
                        'notification' => $message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-ApprovedLeaves',
                        'document' => null,
                    ]);

                    // For Final Approval User
                    $Final_employee_detail = User::where('id', $currentApproval->final_approver)->first();
                    // $employee_final_detail = HRMEmployee::where('user_id', $Final_employee_detail->id)->first();
                    if ($Final_employee_detail) {
                        $Final_device_token = $Final_employee_detail->fcm_token;
                        $Final_message = "{$user->name} has approved {$employee_detail->name}'s leave request for the period between {$start_date} to {$end_date}.";
                        $response = $this->firebaseService->sendNotification('Leave Management', $Final_message, $Final_device_token);

                        Notification::create([
                            'user_id' => $Final_employee_detail->id,
                            'title' => 'Leave Management',
                            'notification' => $Final_message,
                            'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                            'document' => null,
                        ]);
                    }

                    // For Final Approval User
                    $overider_employee = User::where('id', $currentApproval->leave_override)->first();
                    // $overider_employee_details = HRMEmployee::where('user_id', $overider_employee->id)->first();
                    if ($overider_employee) {
                        $over_device_token = $overider_employee->fcm_token;
                        $over_message = "{$user->name} has approved {$employee_detail->name}'s leave request for the period between {$start_date} to {$end_date}.";
                        $response = $this->firebaseService->sendNotification('Leave Management', $over_message, $over_device_token);
                        Notification::create([
                            'user_id' => $overider_employee->id,
                            'title' => 'Leave Management',
                            'notification' => $over_message,
                            'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                            'document' => null,
                        ]);
                    }




                    $dateRange = CarbonPeriod::create($start_date, $end_date);

                    $existingHistory = DB::table('employee_service_transections')
                        ->where('employee_id', $emp_id)
                        ->whereDate('date', '>=', $start_date)
                        ->whereDate('date', '<=', $end_date)
                        ->first();

                    if ($existingHistory) {
                        DB::table('employee_service_transections')
                            ->where('id', $existingHistory->id)  // Make sure to target the correct row
                            ->update([
                                'is_leave' => true,  // Mark as leave
                            ]);
                    } else {
                        foreach ($dateRange as $date) {

                            $this->employeeServiceTransection->saveEmployeeHistory(
                                employee_id: $emp_id,
                                date: $date->toDateString(), // Insert each matching date individually
                                is_off: false, // Adjust as needed
                                is_leave: true, // Adjust as needed
                                is_not_available: false, // Mark as not available
                                is_partially_available: false, // Adjust based on your logic
                                partially_not_available: null
                            );
                        }
                    }
                } elseif ($final_approver) {

                    $final_approver->status = $request->status;
                    $final_approver->level = 2;
                    $final_approver->save();
                    LeaveLog::create([
                        'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                        'leave_id' => $request->leave_id,
                        'status_notes' => $userName . ' approved the leave',
                        'status' => $request->status,
                        'remark' => $request->remark,
                        'level' => 2,
                    ]);
                    ReviewRequired::create([
                        'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                        'leave_id' => $request->leave_id,
                        'status_notes' => $userName . ' approved the leave',
                        'status' => $request->status,
                        'remark' => $request->remark,
                        'level' => 2,
                    ]);

                    // For Approval User
                    $user = auth()->user();
                    $device_token = $user->fcm_token;
                    $employee_detail = HRMEmployee::where('id', $emp_id)->first();
                    $message = "You have approved {$employee_detail->name} leave for the period between {$start_date} to {$end_date}.";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message, $device_token);
                    Notification::create([
                        'user_id' => auth()->id(),
                        'title' => 'Leave Management',
                        'notification' => $message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-ApprovedLeaves',
                        'document' => null,
                    ]);
                    // For Final Approval User
                    $Requested_final_detail = HRMEmployee::where('id', $emp_id)->first();
                    $Requested_employee_detail = User::where('id', $Requested_final_detail->user_id)->first();
                    $Final_device_token = $Requested_employee_detail->fcm_token;
                    $Final_message = "Your Leave request for the period between {$start_date} to {$end_date} has been approved by {$user->name}";
                    $response = $this->firebaseService->sendNotification('Leave Management', $Final_message, $Final_device_token);
                    Notification::create([
                        'user_id' => $Requested_employee_detail->id,
                        'title' => 'Leave Management',
                        'notification' => $Final_message,
                        'url' => url('/hr/profileview/' . encrypt($Requested_final_detail->id)) . '#my_leave_information',
                        'document' => null,
                    ]);

                    // // For Final Approval User
                    $Final_employee_detail = User::where('id', $final_approver->leave_approved_by)->first();
                    // $employee_final_detail = HRMEmployee::where('user_id', $Final_employee_detail->id)->first();
                    if ($Final_employee_detail) {
                        $Final_device_token = $Final_employee_detail->fcm_token;
                        $Final_message = "{$user->name} has approved {$employee_detail->name}'s leave request for the period between {$start_date} to {$end_date}.";
                        $response = $this->firebaseService->sendNotification('Leave Management', $Final_message, $Final_device_token);
                        Notification::create([
                            'user_id' => $Final_employee_detail->id,
                            'title' => 'Leave Management',
                            'notification' => $Final_message,
                            'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                            'document' => null,
                        ]);
                    }

                    // // For Final Approval User
                    $overider_employee = User::where('id', $final_approver->leave_override)->first();
                    // $overider_employee_details = HRMEmployee::where('user_id', $overider_employee->id)->first();

                    if ($overider_employee) {
                        $over_device_token = $overider_employee->fcm_token;
                        $over_message = "{$user->name} has approved {$employee_detail->name}'s leave request for the period between {$start_date} to {$end_date}.";
                        $response = $this->firebaseService->sendNotification('Leave Management', $over_message, $over_device_token);
                        Notification::create([
                            'user_id' => $overider_employee->id,
                            'title' => 'Leave Management',
                            'notification' => $over_message,
                            'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                            'document' => null,
                        ]);
                    }

                    $dateRange = CarbonPeriod::create($start_date, $end_date);

                    $existingHistory = DB::table('employee_service_transections')
                        ->where('employee_id', $emp_id)
                        ->whereDate('date', '>=', $start_date)
                        ->whereDate('date', '<=', $end_date)
                        ->first();

                    if ($existingHistory) {
                        DB::table('employee_service_transections')
                            ->where('id', $existingHistory->id)  // Make sure to target the correct row
                            ->update([
                                'is_leave' => true,  // Mark as leave
                            ]);
                    } else {
                        foreach ($dateRange as $date) {

                            $this->employeeServiceTransection->saveEmployeeHistory(
                                employee_id: $emp_id,
                                date: $date->toDateString(), // Insert each matching date individually
                                is_off: false, // Adjust as needed
                                is_leave: true, // Adjust as needed
                                is_not_available: false, // Mark as not available
                                is_partially_available: false, // Adjust based on your logic
                                partially_not_available: null
                            );
                        }
                    }
                } elseif ($leave_override) {

                    $leave_override->status = $request->status;
                    $leave_override->level = 3;
                    $leave->remark = $request->remark;
                    $leave_override->save();

                    // Create a new record in the ReviewRequired table
                    ReviewRequired::create([
                        'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                        'leave_id' => $request->leave_id,
                        'status_notes' => $userName . ' approved the leave',
                        'status' => $request->status,
                        'remark' => $request->remark,
                        'employee_id' => $userId,
                        'level' => 3,
                    ]);

                    LeaveLog::create([
                        'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                        'leave_id' => $request->leave_id,
                        'status_notes' => $userName . ' approved the leave',
                        'status' => $request->status,
                        'remark' => $request->remark,
                        'level' => 3,
                    ]);

                    // For Approval User
                    $user = auth()->user();
                    $device_token = $user->fcm_token;
                    $employee_detail = HRMEmployee::where('id', $emp_id)->first();
                    $message = "You have approved {$employee_detail->name} leave for the period between {$start_date} to {$end_date}.";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message, $device_token);
                    Notification::create([
                        'user_id' => auth()->id(),
                        'title' => 'Leave Management',
                        'notification' => $message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-ApprovedLeaves',
                        'document' => null,
                    ]);

                    // For Final Approval User
                    // $Requested_final_detail = HRMEmployee::where('id', $emp_id)->first();
                    $Requested_employee_detail = User::where('id', $employee_detail->user_id)->first();
                    $Final_device_token = $Requested_employee_detail->fcm_token;
                    $Final_message = "Your Leave request for the period between {$start_date} to {$end_date} has been approved by {$user->name}";
                    $response = $this->firebaseService->sendNotification('Leave Management', $Final_message, $Final_device_token);

                    Notification::create([
                        'user_id' => $Requested_employee_detail->id,
                        'title' => 'Leave Management',
                        'notification' => $Final_message,
                        'url' => url('/hr/profileview/' . encrypt($employee_detail->id)) . '#my_leave_information',
                        'document' => null,
                    ]);

                    // // For Final Approval User
                    $Final_employee_detail = User::where('id', $leave_override->leave_approved_by)->first();
                    // $employee_final_detail = HRMEmployee::where('user_id', $Final_employee_detail->id)->first();
                    $Final_device_token = $Final_employee_detail->fcm_token;
                    $Final_message = "{$user->name} has approved {$employee_detail->name}'s leave request for the period between {$start_date} to {$end_date}.";
                    $response = $this->firebaseService->sendNotification('Leave Management', $Final_message, $Final_device_token);
                    Notification::create([
                        'user_id' => $Final_employee_detail->id,
                        'title' => 'Leave Management',
                        'notification' => $Final_message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                        'document' => null,
                    ]);

                    // // For Final Approval User
                    $overider_employee = User::where('id', $leave_override->final_approver)->first();
                    // $overider_employee_details = HRMEmployee::where('user_id', $overider_employee->id)->first();
                    $over_device_token = $overider_employee->fcm_token;
                    $over_message = "{$user->name} has approved {$employee_detail->name}'s leave request for the period between {$start_date} to {$end_date}.";
                    $response = $this->firebaseService->sendNotification('Leave Management', $over_message, $over_device_token);
                    Notification::create([
                        'user_id' => $overider_employee->id,
                        'title' => 'Leave Management',
                        'notification' => $over_message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-pendingLeaves',
                        'document' => null,
                    ]);

                    $dateRange = CarbonPeriod::create($start_date, $end_date);

                    $existingHistory = DB::table('employee_service_transections')
                        ->where('employee_id', $emp_id)
                        ->whereDate('date', '>=', $start_date)
                        ->whereDate('date', '<=', $end_date)
                        ->first();

                    if ($existingHistory) {
                        DB::table('employee_service_transections')
                            ->where('id', $existingHistory->id)  // Make sure to target the correct row
                            ->update([
                                'is_leave' => true,  // Mark as leave
                            ]);
                    } else {
                        foreach ($dateRange as $date) {

                            $this->employeeServiceTransection->saveEmployeeHistory(
                                employee_id: $emp_id,
                                date: $date->toDateString(), // Insert each matching date individually
                                is_off: false, // Adjust as needed
                                is_leave: true, // Adjust as needed
                                is_not_available: false, // Mark as not available
                                is_partially_available: false, // Adjust based on your logic
                                partially_not_available: null
                            );
                        }
                    }
                }
                // Inserting Employee Availablity data for leave
                $period = \Carbon\CarbonPeriod::create($start_date, $end_date);
                foreach ($period as $date) {
                    $existing = EmployeeAvailability::where('employee_id', $emp_id)
                        ->where('date', $date->toDateString())
                        ->first();
                    // If there is existing data with status 'off', don't change it
                    if ($existing && $existing->status === 'off') {
                        continue;
                    }
                    EmployeeAvailability::updateOrCreate([
                        'employee_id' => $emp_id,
                        'date' => $date->toDateString(),
                    ], [
                        'status' => 'leave',
                        'off_reason' => 'leave',
                    ]);
                }




            } else {

                if ($currentApproval) {

                    $currentApproval->status = $request->status;
                    $currentApproval->level = 1;
                    $currentApproval->save();
                    LeaveLog::create([
                        'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                        'leave_id' => $request->leave_id,
                        'status_notes' => $userName . ' declined the leave',
                        'status' => $request->status,
                        'remark' => $request->remark,
                        'level' => 1,
                    ]);
                    ReviewRequired::create([
                        'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                        'leave_id' => $request->leave_id,
                        'status_notes' => $userName . ' declined the leave',
                        'status' => $request->status,
                        'remark' => $request->remark,
                        'level' => 1,
                    ]);

                    //                    // Sending Notification and Saving Notification
                    $user = auth()->user();
                    $device_token = $user->fcm_token;
                    $employee_detail = HRMEmployee::where('id', $emp_id)->first();
                    $end_employee_details = User::where('id', $employee_detail->user_id)->first();
                    $end_employee_fcm_token = $end_employee_details->fcm_token;

                    // For First Approval user
                    $message = "You have Declined {$employee_detail->name} leave for the period between {$start_date} to {$end_date}";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message, $device_token);
                    Notification::create([
                        'user_id' => auth()->id(),
                        'title' => 'Leave Management',
                        'notification' => $message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-DeclinedLeaves',
                        'document' => null,
                    ]);
                    // For Aprroved Request user
                    $employee = HRMEmployee::where('user_id', $currentApproval->leave_approved_by)->first();

                    $message_enduser = "Your Leave request for the period between {$start_date} to {$end_date} has been declined by {$employee->name}";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message_enduser, $end_employee_fcm_token);
                    Notification::create([
                        'user_id' => $end_employee_details->id,
                        'title' => 'Leave Management',
                        'notification' => $message_enduser,
                        'url' => url('/hr/profileview/' . encrypt($employee_detail->id)) . '#my_leave_information',
                        'document' => null,
                    ]);

                    $fn_employee_detail = HRMEmployee::where('user_id', $currentApproval->final_approver)->first();

                    if ($fn_employee_detail) {
                        $fn_end_employee_details = User::where('id', $fn_employee_detail->user_id)->first();
                        $fn_end_employee_fcm_token = $fn_end_employee_details->fcm_token;

                        // For First Approval user
                        $message = "{$employee->name} Declined {$employee_detail->name} leave for the period between {$start_date} to {$end_date}";
                        $response = $this->firebaseService->sendNotification('Leave Management', $message, $fn_end_employee_fcm_token);
                        Notification::create([
                            'user_id' => $fn_employee_detail->user_id,
                            'title' => 'Leave Management',
                            'notification' => $message,
                            'url' => url('/hr/leave-management') . '#tabLeaveRequest-DeclinedLeaves',
                            'document' => null,
                        ]);
                    }
                } elseif ($final_approver) {

                    $final_approver->status = $request->status;
                    $final_approver->level = 2;
                    $final_approver->save();
                    $leave->status = $request->status;
                    $leave->save();
                    // $firstReview->status =  $request->status;
                    // $firstReview->save();

                    ReviewRequired::create([
                        'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                        'leave_id' => $request->leave_id,
                        'status_notes' => $userName . ' declined the leave',
                        'status' => $request->status,
                        'remark' => $request->remark,
                        'employee_id' => $userId,
                        'level' => 2,
                    ]);

                    LeaveLog::create([
                        'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                        'leave_id' => $request->leave_id,
                        'status_notes' => $userName . ' declined the leave',
                        'status' => $request->status,
                        'remark' => $request->remark,
                        'level' => 2,
                    ]);

                    // Sending Notification and Saving Notification
                    $user = auth()->user();
                    $device_token = $user->fcm_token;
                    $employee_detail = HRMEmployee::where('id', $emp_id)->first();
                    $end_employee_details = User::where('id', $employee_detail->user_id)->first();
                    $end_employee_fcm_token = $end_employee_details->fcm_token;

                    // For First Approval user
                    $message = "You have Declined {$employee_detail->name} leave for the period between {$start_date} to {$end_date}";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message, $device_token);

                    Notification::create([
                        'user_id' => auth()->id(),
                        'title' => 'Leave Management',
                        'notification' => $message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-DeclinedLeaves',
                        'document' => null,
                    ]);
                    // For Aprroved Request user
                    $employee = HRMEmployee::where('user_id', $final_approver->final_approver)->first();

                    $message_enduser = "Your Leave request for the period between {$start_date} to {$end_date} has been declined by {$employee->name}";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message_enduser, $end_employee_fcm_token);

                    Notification::create([
                        'user_id' => $end_employee_details->id,
                        'title' => 'Leave Management',
                        'notification' => $message_enduser,
                        'url' => url('/hr/profileview/' . encrypt($employee_detail->id)) . '#my_leave_information',
                        'document' => null,
                    ]);

                    // $fn_employee_detail = HRMEmployee::where('id', $final_approver->leave_approved_by)->first();
                    $fn_end_employee_details = User::where('id', $final_approver->leave_approved_by)->first();
                    $fn_end_employee_fcm_token = $fn_end_employee_details->fcm_token;
                    // For First Approval user
                    $message = "{$employee->name} Declined {$employee_detail->name} leave for the period between {$start_date} to {$end_date}";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message, $fn_end_employee_fcm_token);
                    Notification::create([
                        'user_id' => $final_approver->leave_approved_by,
                        'title' => 'Leave Management',
                        'notification' => $message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-DeclinedLeaves',
                        'document' => null,
                    ]);

                    $ov_end_employee_details = User::where('id', $final_approver->leave_override)->first();
                    $ov_end_employee_fcm_token = $ov_end_employee_details->fcm_token;
                    // For First Approval user
                    $message = "{$employee->name} Declined {$employee_detail->name} leave for the period between {$start_date} to {$end_date}";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message, $ov_end_employee_fcm_token);
                    Notification::create([
                        'user_id' => $final_approver->leave_override,
                        'title' => 'Leave Management',
                        'notification' => $message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-DeclinedLeaves',
                        'document' => null,
                    ]);
                } elseif ($leave_override) {

                    $leave_override->level = 3;
                    $leave_override->status = $request->status;
                    $leave_override->save();

                    LeaveLog::create([
                        'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                        'leave_id' => $request->leave_id,
                        'status_notes' => $userName . ' declined the leave',
                        'status' => $request->status,
                        'level' => 3,
                    ]);
                    ReviewRequired::create([
                        'user_id' => $userId, // Auth::id() is a shorthand for Auth::user()->id
                        'leave_id' => $request->leave_id,
                        'status_notes' => $userName . ' declined the leave',
                        'status' => $request->status,
                        'employee_id' => $userId,
                        'level' => 3,
                    ]);

                    // Sending Notification and Saving Notification
                    $user = auth()->user();
                    $device_token = $user->fcm_token;
                    $employee_detail = HRMEmployee::where('id', $emp_id)->first();
                    $end_employee_details = User::where('id', $employee_detail->user_id)->first();
                    $end_employee_fcm_token = $end_employee_details->fcm_token;

                    // For First Approval user
                    $message = "You have Declined {$employee_detail->name} leave for the period between {$start_date} to {$end_date}";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message, $device_token);

                    Notification::create([
                        'user_id' => auth()->id(),
                        'title' => 'Leave Management',
                        'notification' => $message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-DeclinedLeaves',
                        'document' => null,
                    ]);
                    // For Aprroved Request user
                    $employee = HRMEmployee::where('user_id', $leave_override->leave_override)->first();

                    $message_enduser = "Your Leave request for the period between {$start_date} to {$end_date} has been declined by {$employee->name}";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message_enduser, $end_employee_fcm_token);
                    Notification::create([
                        'user_id' => $end_employee_details->id,
                        'title' => 'Leave Management',
                        'notification' => $message_enduser,
                        'url' => url('/hr/profileview/' . encrypt($employee_detail->id)) . '#my_leave_information',
                        'document' => null,
                    ]);

                    // $cn_employee_detail = HRMEmployee::where('id', $leave_override->leave_approved_by)->first();
                    $cn_end_employee_details = User::where('id', $leave_override->leave_approved_by)->first();
                    $cn_end_employee_fcm_token = $cn_end_employee_details->fcm_token;

                    // For First Approval user
                    $message = "{$employee->name} Declined {$employee_detail->name} leave for the period between {$start_date} to {$end_date}";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message, $cn_end_employee_fcm_token);

                    Notification::create([
                        'user_id' => $cn_end_employee_details->id,
                        'title' => 'Leave Management',
                        'notification' => $message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-DeclinedLeaves',
                        'document' => null,
                    ]);

                    // $fn_employee_detail = HRMEmployee::where('id', $leave_override->final_approver)->first();
                    $fn_end_employee_details = User::where('id', $leave_override->final_approver)->first();
                    $fn_end_employee_fcm_token = $fn_end_employee_details->fcm_token;
                    // dd($fn_end_employee_fcm_token);

                    // For First Approval user
                    $message = "{$employee->name} Declined {$employee_detail->name} leave for the period between {$start_date} to {$end_date}";
                    $response = $this->firebaseService->sendNotification('Leave Management', $message, $fn_end_employee_fcm_token);
                    Notification::create([
                        'user_id' => $fn_end_employee_details->id,
                        'title' => 'Leave Management',
                        'notification' => $message,
                        'url' => url('/hr/leave-management') . '#tabLeaveRequest-DeclinedLeaves',
                        'document' => null,
                    ]);
                }
            }

            $leave->status = $request->status;
            $leave->remark = $request->remark;
            $leave->save();

            Flasher::addSuccess('Leave updated');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);

            //            return redirect()->back()->with('success', 'Leave successfully updated.');
        }
    }





    public function jsoncount(Request $request)
    {
        $date = Utility::AnnualLeaveCycle();
        $leave_counts = LeaveType::select(\DB::raw('COALESCE(SUM(leaves.total_leave_days),0) AS total_leave, hrm_leave_types.title, hrm_leave_types.days,hrm_leave_types.id'))
            ->leftjoin(
                'leaves',
                function ($join) use ($request, $date) {
                    $join->on('hrm_leaves.leave_type_id', '=', 'hrm_leave_types.id');
                    $join->where('hrm_leaves.employee_id', '=', $request->employee_id);
                    $join->where('hrm_leaves.status', '=', 'Approved');
                    $join->whereBetween('hrm_leaves.created_at', [$date['start_date'], $date['end_date']]);
                }
            )->where('hrm_leave_types.created_by', '=', \Auth::user()->creatorId())->groupBy('hrm_leave_types.id')->get();
        return $leave_counts;
    }

    public function calender(Request $request)
    {
        $created_by = \Auth::user()->creatorId();
        $Meetings = LocalLeave::where('created_by', $created_by)->get();

        $today_date = date('m');
        $current_month_event = LocalLeave::select('id', 'start_date', 'employee_id', 'created_at')->whereRaw('MONTH(start_date)=' . $today_date)->get();

        $arrMeeting = [];

        foreach ($Meetings as $meeting) {
            $arr['id'] = $meeting['id'];
            $arr['employee_id'] = $meeting['employee_id'];
            // $arr['leave_type_id']     = date('Y-m-d', strtotime($meeting['start_date']));
        }

        $leaves = LocalLeave::where('created_by', '=', \Auth::user()->creatorId())->get();
        if (\Auth::user()->type == 'employee') {
            $user = \Auth::user();
            $employee = Employee::where('user_id', '=', $user->id)->first();
            $leaves = LocalLeave::where('employee_id', '=', $employee->id)->get();
        } else {
            $leaves = LocalLeave::where('created_by', '=', \Auth::user()->creatorId())->get();
        }

        return view('leave.calender', compact('leaves'));
    }

    public function get_leave_data(Request $request)
    {
        $arrayJson = [];
        if ($request->get('calender_type') == 'google_calender') {
            $type = 'leave';
            $arrayJson = Utility::getCalendarData($type);
        } else {
            $data = LocalLeave::where('created_by', \Auth::user()->creatorId())->get();

            foreach ($data as $val) {
                $end_date = date_create($val->end_date);
                date_add($end_date, date_interval_create_from_date_string("1 days"));
                $arrayJson[] = [
                    "id" => $val->id,
                    "title" => !empty(\Auth::user()->getLeaveType($val->leave_type_id)) ? \Auth::user()->getLeaveType($val->leave_type_id)->title : '',
                    "start" => $val->start_date,
                    "end" => date_format($end_date, "Y-m-d H:i:s"),
                    "className" => $val->color,
                    "textColor" => '#FFF',
                    "allDay" => true,
                    "url" => route('leave.action', $val['id']),
                ];
            }
        }

        return $arrayJson;
    }

    public function showLeaveRequest(Request $request)
    {
        if (!\Auth::user()->can('Leave Requests')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $user = \Auth::user();

        // Fetch the pending leaves for the manager, final approver, or leave override approver
        //        $pendingLeaves = LeaveApproval::where(function ($query) use ($user) {
        //            $query->where('leave_approved_by', $user->id)
        //                ->orWhere('leave_override', $user->id);
        //        })
        //            ->where('status', 'Pending')
        //            ->where('level', 1)
        //            ->with('leave', 'leave.employee', 'leave.leaveType')
        //            ->get();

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

        //        $inlineLeaves = LeaveApproval::where(function ($query) use ($user) {
        //            $query->where('final_approver', $user->id);
        //        })
        //            ->where('status', 'Pending')
        //            ->where('level', 1)
        //            ->with('leave', 'leave.employee', 'leave.leaveType')
        //            ->get();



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



        return view(
            'pages.apps.hr-module.leave-management.management-leave-request',
            compact(
                'pendingApprovalDeclineLeaves',
                'reviewOverridenLeaves',
                'approvedLeaves',
                'declinedLeaves',
                'voidLeaves',
                'allLeaves',
                'finalApprovalApprovedLeaves',
                'finalApprovalDeclinedLeaves'
            )
        );
    }

    // Pending Leaves
    public function pendingLeaves(Request $request)
    {

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        if ($request->staff_id) {

            $employee = HRMEmployee::where('id', $request->staff_id)->select('user_id')->first();
            $userId = $employee->user_id;
        } else {
            $user = auth()->user();
            $userId = $user->id;
        }


        // Save User Visit Activity

        $module = Module::where('name', 'Leave Requests')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => '/hr/leave-management/leave-requests/pending',
        ]);

        //        $leaveApprovals = LeaveApproval::where(function ($query) use ($userId) {
        //            $query
        //
        //                // Requirement 1
        //                ->orWhere(function ($q) use ($userId) {
        //                    $q->where('leave_approved_by', $userId)
        //                        ->where('level', 1)
        //                        ->where('status', 'Pending');
        //                })
        //
        //                // Requirement 2
        //                ->orWhere(function ($q) {
        //                    $q->whereNull('final_approver')
        //                        ->whereNull('leave_override')
        //                        ->where('status', 'Pending');
        //                })
        //
        //                // Requirement 3
        //                ->orWhere(function ($q) use ($userId) {
        //                    $q->where('final_approver', $userId)
        //                        ->where('level', 1)
        //                        ->where('status', 'Approved');
        //                })
        //
        //                // Requirement 4
        //                ->orWhere(function ($q) use ($userId) {
        //                    $q->where('leave_override', $userId)
        //                        ->where('level', 1)
        //                        ->where('status', 'Pending');
        //                });
        //        })
        //            ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
        //                $query->whereHas('leave', function ($leaveQuery) use ($fromDate, $toDate) {
        //                    $leaveQuery->where(function ($q) use ($fromDate, $toDate) {
        //                        $q->whereBetween('start_date', [
        //                            date('Y-m-d', strtotime($fromDate)),
        //                            date('Y-m-d', strtotime($toDate))
        //                        ])
        //                            ->orWhereBetween('end_date', [
        //                                date('Y-m-d', strtotime($fromDate)),
        //                                date('Y-m-d', strtotime($toDate))
        //                            ])
        //                            ->orWhere(function ($q) use ($fromDate, $toDate) {
        //                                $q->where('start_date', '<=', date('Y-m-d', strtotime($fromDate)))
        //                                    ->where('end_date', '>=', date('Y-m-d', strtotime($toDate)));
        //                            });
        //                    });
        //                });
        //            })
        //            ->with(['leave', 'leave.employee.airport', 'leave.leaveType'])
        //            ->orderBy('id', 'desc')
        //            ->get();

        $leaveApprovals = LeaveApproval::where(function ($query) use ($userId) {
            $query
                // Requirement 1: User is approver, pending at level 1
                ->orWhere(function ($q) use ($userId) {
                    $q->where('leave_approved_by', $userId)
                        ->where('level', 1)
                        ->where('status', 'Pending');
                })

                // Requirement 2: For user, final approver & override not yet set, pending
                ->orWhere(function ($q) use ($userId) {
                    $q->whereNull('final_approver')
                        ->whereNull('leave_override')
                        ->where('status', 'Pending')
                        ->where('leave_approved_by', $userId); // 👈 yahan bind karna zaroori
                })

                // Requirement 3: User is final approver
                ->orWhere(function ($q) use ($userId) {
                    $q->where('final_approver', $userId)
                        ->where('level', 1)
                        ->where('status', 'Approved');
                })

                // Requirement 4: User is override approver
                ->orWhere(function ($q) use ($userId) {
                    $q->where('leave_override', $userId)
                        ->where('level', 1)
                        ->where('status', 'Pending');
                });
        })
            ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
                $query->whereHas('leave', function ($leaveQuery) use ($fromDate, $toDate) {
                    $leaveQuery->where(function ($q) use ($fromDate, $toDate) {
                        $q->whereBetween('start_date', [
                            date('Y-m-d', strtotime($fromDate)),
                            date('Y-m-d', strtotime($toDate))
                        ])
                            ->orWhereBetween('end_date', [
                                date('Y-m-d', strtotime($fromDate)),
                                date('Y-m-d', strtotime($toDate))
                            ])
                            ->orWhere(function ($q) use ($fromDate, $toDate) {
                                $q->where('start_date', '<=', date('Y-m-d', strtotime($fromDate)))
                                    ->where('end_date', '>=', date('Y-m-d', strtotime($toDate)));
                            });
                    });
                });
            })
            ->with(['leave', 'leave.employee.airport', 'leave.leaveType'])
            ->orderBy('id', 'desc')
            ->get();



        // Map data for DataTables
        $data = $leaveApprovals->map(function ($leaveApproval, $index) {


            $leave = $leaveApproval->leave;
            $employee = $leave->employee->name;

            $airport = Airport::where('id', $leave->employee->airport_id)->select('iata_code')->first();
            $station = $airport->iata_code ?? '';

            $status = $leaveApproval->status;

            if ($leaveApproval && $leaveApproval->level == 1 && $leaveApproval->status == 'Approved') {
                $status = 'Pending';
            }




            return [
                'DT_RowIndex' => $index + 1,

                'approval' => '<div class="seeApproval text-light text-center rounded w-75px fs-8 cursor-pointer"
                                 data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                 data-leave-id="' . $leave->id . '">
                                  See Approval
                                </div>',

                'status' => '<div class="editBtn h-15px pb-5 text-light text-center rounded w-75px cursor-pointer"
                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                data-leave-id="' . $leave->id . '">'
                    . $status . '
                            </div>',

                'leave_type' => $leave->leaveType->title ?? 'N/A',
                'period' => \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') . ' - ' . \Carbon\Carbon::parse($leave->end_date)->format('d-M-y'),
                'total_days' => $leave->total_leave_days,
                'employee' => '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($leave->employee->id)]) . '" target="_blank">' . $employee . '</a>',
                'station' => $station ?? '',
                'document' => $leave->leave_attachment
                    ? '<a href="javascript:void(0)" class="viewDocumentBtn border-0 bg-transparent" data-name="' . $employee . '" data-url="' . $leave->leave_attachment . '"  style="margin-right:10px;" title="View">
                            <i class="fa fa-eye"></i>
                       </a>
                       <a href="' . $leave->leave_attachment . '" download title="Download">
                            <i class="fa fa-download"></i>
                       </a>'
                    : 'N/A',
                'leave_reason' => $leave->leave_reason,
                'last_update' => $leave->updated_at->format('d-M-y'),

                'action' => '<div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                <button type="button"
                                    class="blueBtn rounded-start px-1 pb-1-1 fs-7 w-75px h-25px"
                                    data-bs-toggle="modal"
                                    data-bs-target="#manageaction"
                                    data-id="' . $leave->id . '">
                                    Manage
                                </button>
                                 <button class="greenBtn approveSave-btn rounded-end px-1 pb-1-1 fs-7 w-75px h-25px" data-id="' . $leave->id . '">Approve</button>
                            </div>',

            ];
        });

        return response()->json(['data' => $data]);
    }

    // Override Leaves
    public function overrideLeaves(Request $request)
    {

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        if ($request->staff_id) {

            $employee = HRMEmployee::where('id', $request->staff_id)->select('user_id')->first();
            $userId = $employee->user_id;
            $user = User::where('id', $userId)->first();
        } else {
            $user = auth()->user();
            $userId = $user->id;
        }

        // Save User Visit Activity

        $module = Module::where('name', 'Leave Requests')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => '/hr/leave-management/leave-requests/review-overriden',
        ]);

        $isOverrideApprover = LeaveApproval::where('leave_override', $userId)->exists();


        $reviewOverridenLeaves = LeaveApproval::where(function ($query) use ($user) {
            $query->where('leave_approved_by', $user->id)
                ->orWhere('final_approver', $user->id)
                ->orWhere('leave_override', $user->id);
        })
            ->where('level', 3)
            ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
                $query->whereHas('leave', function ($leaveQuery) use ($fromDate, $toDate) {
                    $leaveQuery->where(function ($q) use ($fromDate, $toDate) {
                        $q->whereBetween('start_date', [
                            date('Y-m-d', strtotime($fromDate)),
                            date('Y-m-d', strtotime($toDate))
                        ])
                            ->orWhereBetween('end_date', [
                                date('Y-m-d', strtotime($fromDate)),
                                date('Y-m-d', strtotime($toDate))
                            ])
                            ->orWhere(function ($q) use ($fromDate, $toDate) {
                                $q->where('start_date', '<=', date('Y-m-d', strtotime($fromDate)))
                                    ->where('end_date', '>=', date('Y-m-d', strtotime($toDate)));
                            });
                    });
                });
            })
            ->with(['leave', 'leave.employee.airport', 'leave.leaveType'])
            ->orderBy('id', 'desc')
            ->get();

        //        dd($reviewOverridenLeaves);

        // Map data for DataTables
        $data = $reviewOverridenLeaves->map(function ($leaveApproval, $index) use ($isOverrideApprover) {
            $leave = $leaveApproval->leave;
            $employee = $leave->employee->name;

            $airport = Airport::where('id', $leave->employee->airport_id)->select('iata_code')->first();
            $station = $airport->iata_code ?? '';


            return [
                'DT_RowIndex' => $index + 1,
                'approval' => '<div class="seeApproval text-light text-center rounded w-75px fs-8 cursor-pointer"
                                 data-bs-toggle="modal"data-bs-target="#userApprovalDetails"
                                 data-leave-id="' . $leave->id . '">
                                  See Approval
                                </div>',

                'status' => '<div class="bg-info text-light text-center rounded w-75px cursor-pointer"
                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                data-leave-id="' . $leave->id . '">'
                    . $leaveApproval->status . '
                            </div>',

                'leave_type' => $leave->leaveType->title ?? 'N/A',
                'period' => \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') . ' - ' . \Carbon\Carbon::parse($leave->end_date)->format('d-M-y'),
                'total_days' => $leave->total_leave_days,
                'employee' => '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($leave->employee->id)]) . '" target="_blank">' . $employee . '</a>',
                'station' => $station ?? '',
                'document' => $leave->leave_attachment
                    ? '<a href="javascript:void(0)" class="viewDocumentBtn border-0 bg-transparent" data-name="' . $employee . '" data-url="' . $leave->leave_attachment . '"  style="margin-right:10px;" title="View">
                            <i class="fa fa-eye"></i>
                       </a>
                       <a href="/uploads/leave-attachment/' . $leave->leave_attachment . '" download title="Download">
                            <i class="fa fa-download"></i>
                       </a>'
                    : 'N/A',
                'leave_reason' => $leave->leave_reason,
                'last_update' => $leave->updated_at->format('d-M-y'),
                'action' => $isOverrideApprover
                    ? '<div class="btn-group btn-group-sx" role="group">
                            <button type="button" class="blueBtn rounded-start px-1 pb-1-1 fs-7 w-75px h-25px"
                                data-bs-toggle="modal" data-bs-target="#manageaction"
                                data-id="' . $leaveApproval->leave_id . '">Manage</button>

                             <button class="greenBtn rounded-end px-1 pb-1-1 fs-7 w-75px h-25px approveSave-btn" data-id="' . $leave->id . '">Approve</button>
                        </div>'

                    : '',


            ];
        });

        return response()->json(['data' => $data]);
    }


    // InLine Leaves
    public function inLineLeaves(Request $request)
    {
        //        $user = auth()->user();

        if ($request->staff_id) {

            $employee = HRMEmployee::where('id', $request->staff_id)->select('user_id')->first();
            $userId = $employee->user_id;
            $user = User::where('id', $userId)->first();
        } else {
            $user = auth()->user();
        }

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        // Save User Visit Activity

        $module = Module::where('name', 'Leave Requests')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => '/hr/leave-management/leave-requests/in-line',
        ]);

        // Role checks
        //        $inlineLeaves = LeaveApproval::where(function ($query) use ($user) {
        //            $query->where('final_approver', $user->id);
        //        })
        //            ->where('status', 'Pending')
        //            ->where('level', 1)
        //            ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
        //                $query->whereHas('leave', function ($leaveQuery) use ($fromDate, $toDate) {
        //                    $leaveQuery->where(function ($q) use ($fromDate, $toDate) {
        //                        $q->whereBetween('start_date', [
        //                            date('Y-m-d', strtotime($fromDate)),
        //                            date('Y-m-d', strtotime($toDate))
        //                        ])
        //                            ->orWhereBetween('end_date', [
        //                                date('Y-m-d', strtotime($fromDate)),
        //                                date('Y-m-d', strtotime($toDate))
        //                            ])
        //                            ->orWhere(function ($q) use ($fromDate, $toDate) {
        //                                $q->where('start_date', '<=', date('Y-m-d', strtotime($fromDate)))
        //                                    ->where('end_date', '>=', date('Y-m-d', strtotime($toDate)));
        //                            });
        //                    });
        //                });
        //            })
        //            ->with(['leave', 'leave.employee.airport', 'leave.leaveType'])
        //            ->orderBy('id', 'desc')
        //            ->get();

        $inlineLeaves = LeaveApproval::where('final_approver', $user->id)
            ->where('status', 'Pending')
            ->where('level', 1)
            ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
                $query->whereHas('leave', function ($leaveQuery) use ($fromDate, $toDate) {
                    $leaveQuery->where(function ($q) use ($fromDate, $toDate) {
                        $q->whereBetween('start_date', [
                            date('Y-m-d', strtotime($fromDate)),
                            date('Y-m-d', strtotime($toDate))
                        ])
                            ->orWhereBetween('end_date', [
                                date('Y-m-d', strtotime($fromDate)),
                                date('Y-m-d', strtotime($toDate))
                            ])
                            ->orWhere(function ($q) use ($fromDate, $toDate) {
                                $q->where('start_date', '<=', date('Y-m-d', strtotime($fromDate)))
                                    ->where('end_date', '>=', date('Y-m-d', strtotime($toDate)));
                            });
                    });
                });
            })
            ->with(['leave', 'leave.employee.airport', 'leave.leaveType'])
            ->orderBy('id', 'desc')
            ->get();

        // Map data for DataTables
        $data = $inlineLeaves->map(function ($leaveApproval, $index) {
            $leave = $leaveApproval->leave;
            $employee = $leave->employee->name;

            $airport = Airport::where('id', $leave->employee->airport_id)->select('iata_code')->first();
            $station = $airport->iata_code ?? '';




            return [
                'DT_RowIndex' => $index + 1,
                'approval' => '<div class="seeApproval text-light text-center rounded w-75px fs-8 cursor-pointer"
                                 data-bs-toggle="modal"data-bs-target="#userApprovalDetails"
                                 data-leave-id="' . $leave->id . '">
                                  See Approval
                                </div>',

                'status' => '<div class="editBtn h-15px pb-5 text-light text-center rounded w-75px cursor-pointer"
                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                data-leave-id="' . $leave->id . '">'
                    . $leaveApproval->status . '
                            </div>',

                'leave_type' => $leave->leaveType->title ?? 'N/A',
                'period' => \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') . ' - ' . \Carbon\Carbon::parse($leave->end_date)->format('d-M-y'),
                'total_days' => $leave->total_leave_days,
                'employee' => '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($leave->employee->id)]) . '" target="_blank">' . $employee . '</a>',
                'station' => $station ?? '',
                'document' => $leave->leave_attachment
                    ? '<a href="javascript:void(0)" class="viewDocumentBtn border-0 bg-transparent" data-name="' . $employee . '" data-url="' . $leave->leave_attachment . '"  style="margin-right:10px;" title="View">
                            <i class="fa fa-eye"></i>
                       </a>
                       <a href="/uploads/leave-attachment/' . $leave->leave_attachment . '" download title="Download">
                            <i class="fa fa-download"></i>
                       </a>'
                    : 'N/A',
                'leave_reason' => $leave->leave_reason,
                'last_update' => $leave->updated_at->format('d-M-y'),
                'action' => '',


            ];
        });

        return response()->json(['data' => $data]);
    }

    // Approved Leaves
    public function approvedLeaves(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        //        $user = auth()->user();
        //        $userId = $user->id;

        if ($request->staff_id) {

            $employee = HRMEmployee::where('id', $request->staff_id)->select('user_id')->first();
            $userId = $employee->user_id;
            $user = User::where('id', $userId)->first();
        } else {
            $user = auth()->user();
            $userId = $user->id;
        }

        // Save User Visit Activity

        $module = Module::where('name', 'Leave Requests')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => '/hr/leave-management/leave-requests/approved',
        ]);

        //        $leaveApprovals = LeaveApproval::where(function ($query) use ($userId) {
        //            $query
        //
        //                // Requirement 1
        //                ->orWhere(function ($q) {
        //                    $q->whereNull('final_approver')
        //                        ->whereNull('leave_override')
        //                        ->where('status', 'Approved');
        //                })
        //
        //                ->orWhere(function ($q) use ($userId) {
        //                    $q->where('final_approver', $userId)
        //                        ->where('level', 2)
        //                        ->where('status', 'Approved');
        //                })
        //
        //                ->orWhere(function ($q) use ($userId) {
        //                    $q->where('leave_override', $userId)
        //                        ->where('level', 3)
        //                        ->where('status', 'Approved');
        //                });
        //        })
        //            ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
        //                $query->whereHas('leave', function ($leaveQuery) use ($fromDate, $toDate) {
        //                    $leaveQuery->where(function ($q) use ($fromDate, $toDate) {
        //                        $q->whereBetween('start_date', [
        //                            date('Y-m-d', strtotime($fromDate)),
        //                            date('Y-m-d', strtotime($toDate))
        //                        ])
        //                            ->orWhereBetween('end_date', [
        //                                date('Y-m-d', strtotime($fromDate)),
        //                                date('Y-m-d', strtotime($toDate))
        //                            ])
        //                            ->orWhere(function ($q) use ($fromDate, $toDate) {
        //                                $q->where('start_date', '<=', date('Y-m-d', strtotime($fromDate)))
        //                                    ->where('end_date', '>=', date('Y-m-d', strtotime($toDate)));
        //                            });
        //                    });
        //                });
        //            })
        //            ->with(['leave', 'leave.employee.airport', 'leave.leaveType'])
        //            ->orderBy('id', 'desc')
        //            ->get();

        $leaveApprovals = LeaveApproval::where(function ($query) use ($userId) {
            $query
                // Requirement 1: User is first approver and no final approver/override set
                ->orWhere(function ($q) use ($userId) {
                    $q->whereNull('final_approver')
                        ->whereNull('leave_override')
                        ->where('status', 'Approved')
                        ->where('leave_approved_by', $userId); // 👈 bind with user
                })

                // Requirement 2: User is final approver at level 2
                ->orWhere(function ($q) use ($userId) {
                    $q->where('final_approver', $userId)
                        ->where('level', 2)
                        ->where('status', 'Approved');
                })

                // Requirement 3: User is override approver at level 3
                ->orWhere(function ($q) use ($userId) {
                    $q->where('leave_override', $userId)
                        ->where('level', 3)
                        ->where('status', 'Approved');
                });
        })
            ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
                $query->whereHas('leave', function ($leaveQuery) use ($fromDate, $toDate) {
                    $leaveQuery->where(function ($q) use ($fromDate, $toDate) {
                        $q->whereBetween('start_date', [
                            date('Y-m-d', strtotime($fromDate)),
                            date('Y-m-d', strtotime($toDate))
                        ])
                            ->orWhereBetween('end_date', [
                                date('Y-m-d', strtotime($fromDate)),
                                date('Y-m-d', strtotime($toDate))
                            ])
                            ->orWhere(function ($q) use ($fromDate, $toDate) {
                                $q->where('start_date', '<=', date('Y-m-d', strtotime($fromDate)))
                                    ->where('end_date', '>=', date('Y-m-d', strtotime($toDate)));
                            });
                    });
                });
            })
            ->with(['leave', 'leave.employee.airport', 'leave.leaveType'])
            ->orderBy('id', 'desc')
            ->get();


        // Map data for DataTables
        $data = $leaveApprovals->map(function ($leaveApproval, $index) use ($userId) {
            $leave = $leaveApproval->leave;
            $employee = $leave->employee->name;

            $airport = Airport::where('id', $leave->employee->airport_id)->select('iata_code')->first();
            $station = $airport->iata_code ?? '';

            $isOverrideApprover = LeaveApproval::where('leave_override', $userId)->exists();

            return [
                'DT_RowIndex' => $index + 1,
                'approval' => '<div class="seeApproval text-light text-center rounded w-75px fs-8 cursor-pointer"
                                 data-bs-toggle="modal"data-bs-target="#userApprovalDetails"
                                 data-leave-id="' . $leave->id . '">
                                  See Approval
                                </div>',

                'status' => '<div class="greenBtn text-light text-center rounded w-75px h-15px pb-5 cursor-pointer"
                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                data-leave-id="' . $leave->id . '">'
                    . $leaveApproval->status . '
                            </div>',

                'leave_type' => $leave->leaveType->title ?? 'N/A',
                'period' => \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') . ' - ' . \Carbon\Carbon::parse($leave->end_date)->format('d-M-y'),
                'total_days' => $leave->total_leave_days,
                'employee' => '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($leave->employee->id)]) . '" target="_blank">' . $employee . '</a>',
                'station' => $station ?? '',
                'document' => $leave->leave_attachment
                    ? '<a href="/uploads/leave-attachment/' . $leave->leave_attachment . '" download>
                        <i class="fa fa-download"><img src="/uploads/leave-attachment/' . $leave->leave_attachment . '" style="width:20%" alt=""></i>
                    </a>' : 'N/A',
                'leave_reason' => $leave->leave_reason,
                'last_update' => $leave->updated_at->format('d-M-y'),

                'action' => $isOverrideApprover ? '<div class="btn-group btn-group-sx" role="group">
                            <button type="button"
                                class="blueBtn rounded-start px-1 pb-1-1 fs-7 w-75px h-25px"
                                data-bs-toggle="modal"
                                data-bs-target="#manageaction"
                                data-id="' . $leave->id . '">
                                Manage
                            </button>
                             <button class="greenBtn rounded-end px-1 pb-1-1 fs-7 w-75px h-25px approveSave-btn" data-id="' . $leave->id . '">Approve</button>
                        </div>' : '',


            ];
        });

        return response()->json(['data' => $data]);
    }

    // Declined Leaves
    public function declinedLeaves(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        //        $user = auth()->user();
        //        $userId = $user->id;

        if ($request->staff_id) {

            $employee = HRMEmployee::where('id', $request->staff_id)->select('user_id')->first();
            $userId = $employee->user_id;
            $user = User::where('id', $userId)->first();
        } else {
            $user = auth()->user();
            $userId = $user->id;
        }

        // Save User Visit Activity

        $module = Module::where('name', 'Leave Requests')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => '/hr/leave-management/leave-requests/declined',
        ]);

        //        $leaveApprovals = LeaveApproval::where(function ($query) use ($userId) {
        //            $query
        //
        //                // Requirement 1
        //                ->orWhere(function ($q) {
        //                    $q->whereNull('final_approver')
        //                        ->whereNull('leave_override')
        //                        ->where('status', 'Declined');
        //                })
        //
        //                ->orWhere(function ($q) use ($userId) {
        //                    $q->where('final_approver', $userId)
        //                        ->where('level', 2)
        //                        ->where('status', 'Declined');
        //                })
        //
        //                ->orWhere(function ($q) use ($userId) {
        //                    $q->where('leave_override', $userId)
        //                        ->where('level', 3)
        //                        ->where('status', 'Declined');
        //                });
        //        })
        //            ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
        //                $query->whereHas('leave', function ($leaveQuery) use ($fromDate, $toDate) {
        //                    $leaveQuery->where(function ($q) use ($fromDate, $toDate) {
        //                        $q->whereBetween('start_date', [
        //                            date('Y-m-d', strtotime($fromDate)),
        //                            date('Y-m-d', strtotime($toDate))
        //                        ])
        //                            ->orWhereBetween('end_date', [
        //                                date('Y-m-d', strtotime($fromDate)),
        //                                date('Y-m-d', strtotime($toDate))
        //                            ])
        //                            ->orWhere(function ($q) use ($fromDate, $toDate) {
        //                                $q->where('start_date', '<=', date('Y-m-d', strtotime($fromDate)))
        //                                    ->where('end_date', '>=', date('Y-m-d', strtotime($toDate)));
        //                            });
        //                    });
        //                });
        //            })
        //            ->with(['leave', 'leave.employee.airport', 'leave.leaveType'])
        //            ->orderBy('id', 'desc')
        //            ->get();

        $leaveApprovals = LeaveApproval::where(function ($query) use ($userId) {
            $query
                // Requirement 1: User was the approver but no final approver/override set
                ->orWhere(function ($q) use ($userId) {
                    $q->whereNull('final_approver')
                        ->whereNull('leave_override')
                        ->where('status', 'Declined')
                        ->where('leave_approved_by', $userId); // 👈 user filter added
                })

                // Requirement 2: User is final approver at level 2
                ->orWhere(function ($q) use ($userId) {
                    $q->where('final_approver', $userId)
                        ->where('level', 2)
                        ->where('status', 'Declined');
                })

                // Requirement 3: User is override approver at level 3
                ->orWhere(function ($q) use ($userId) {
                    $q->where('leave_override', $userId)
                        ->where('level', 3)
                        ->where('status', 'Declined');
                });
        })
            ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
                $query->whereHas('leave', function ($leaveQuery) use ($fromDate, $toDate) {
                    $leaveQuery->where(function ($q) use ($fromDate, $toDate) {
                        $q->whereBetween('start_date', [
                            date('Y-m-d', strtotime($fromDate)),
                            date('Y-m-d', strtotime($toDate))
                        ])
                            ->orWhereBetween('end_date', [
                                date('Y-m-d', strtotime($fromDate)),
                                date('Y-m-d', strtotime($toDate))
                            ])
                            ->orWhere(function ($q) use ($fromDate, $toDate) {
                                $q->where('start_date', '<=', date('Y-m-d', strtotime($fromDate)))
                                    ->where('end_date', '>=', date('Y-m-d', strtotime($toDate)));
                            });
                    });
                });
            })
            ->with(['leave', 'leave.employee.airport', 'leave.leaveType'])
            ->orderBy('id', 'desc')
            ->get();


        // Map data for DataTables
        $data = $leaveApprovals->map(function ($leaveApproval, $index) use ($userId) {
            $leave = $leaveApproval->leave;

            $employee = $leave->employee->name;

            $airport = Airport::where('id', $leave->employee->airport_id)->select('iata_code')->first();
            $station = $airport->iata_code ?? '';

            $isOverrideApprover = LeaveApproval::where('leave_override', $userId)->exists();

            return [
                'DT_RowIndex' => $index + 1,
                'approval' => '<div class="seeApproval text-light text-center rounded w-75px fs-8 cursor-pointer"
                                 data-bs-toggle="modal"data-bs-target="#userApprovalDetails"
                                 data-leave-id="' . $leave->id . '">
                                  See Approval
                                </div>',

                'status' => '<div class="deleteBtn text-light text-center rounded w-75px h-15px pb-5 cursor-pointer"
                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                data-leave-id="' . $leave->id . '">'
                    . $leaveApproval->status . '
                            </div>',

                'leave_type' => $leave->leaveType->title ?? 'N/A',
                'period' => \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') . ' - ' . \Carbon\Carbon::parse($leave->end_date)->format('d-M-y'),
                'total_days' => $leave->total_leave_days,
                'employee' => '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($leave->employee->id)]) . '" target="_blank">' . $employee . '</a>',
                'station' => $station ?? '',
                'document' => $leave->leave_attachment
                    ? '<a href="javascript:void(0)" class="viewDocumentBtn border-0 bg-transparent" data-name="' . $employee . '" data-url="' . $leave->leave_attachment . '"  style="margin-right:10px;" title="View">
                            <i class="fa fa-eye"></i>
                       </a>
                       <a href="/uploads/leave-attachment/' . $leave->leave_attachment . '" download title="Download">
                            <i class="fa fa-download"></i>
                       </a>'
                    : 'N/A',
                'leave_reason' => $leave->leave_reason,
                'last_update' => $leave->updated_at->format('d-M-y'),

                'action' => $isOverrideApprover ? '<div class="btn-group btn-group-sx" role="group">
                            <button type="button"
                                class="blueBtn rounded px-1 pb-1-1 fs-7 w-75px h-25px"
                                data-bs-toggle="modal"
                                data-bs-target="#manageaction"
                                data-id="' . $leave->id . '">
                                Manage
                            </button>
                        </div>' : '',


            ];
        });

        return response()->json(['data' => $data]);
    }

    // Void Leaves
    public function voidLeaves(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        if ($request->staff_id) {

            $employee = HRMEmployee::where('id', $request->staff_id)->select('user_id')->first();
            $userId = $employee->user_id;
            $user = User::where('id', $userId)->first();
        } else {
            $user = auth()->user();
        }

        // Save User Visit Activity

        $module = Module::where('name', 'Leave Requests')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => '/hr/leave-management/leave-requests/cancelled',
        ]);

        $voidLeaves = LeaveApproval::where(function ($query) use ($user) {
            $query->where('leave_approved_by', $user->id)
                ->orWhere('final_approver', $user->id)
                ->orWhere('leave_override', $user->id);
        })
            ->where('status', 'Cancelled')
            ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
                $query->whereHas('leave', function ($leaveQuery) use ($fromDate, $toDate) {
                    $leaveQuery->where(function ($q) use ($fromDate, $toDate) {
                        $q->whereBetween('start_date', [
                            date('Y-m-d', strtotime($fromDate)),
                            date('Y-m-d', strtotime($toDate))
                        ])
                            ->orWhereBetween('end_date', [
                                date('Y-m-d', strtotime($fromDate)),
                                date('Y-m-d', strtotime($toDate))
                            ])
                            ->orWhere(function ($q) use ($fromDate, $toDate) {
                                $q->where('start_date', '<=', date('Y-m-d', strtotime($fromDate)))
                                    ->where('end_date', '>=', date('Y-m-d', strtotime($toDate)));
                            });
                    });
                });
            })
            ->with(['leave', 'leave.employee.airport', 'leave.leaveType'])
            ->orderBy('id', 'desc')
            ->get();



        $data = $voidLeaves->map(function ($leaveApproval, $index) {
            $leave = $leaveApproval->leave;
            $employee = $leave->employee->name;

            $airport = Airport::where('id', $leave->employee->airport_id)->select('iata_code')->first();
            $station = $airport->iata_code ?? '';

            return [
                'DT_RowIndex' => $index + 1,
                'approval' => '<div class="seeApproval text-light text-center rounded w-75px fs-8 cursor-pointer" data-bs-toggle="modal" data-bs-target="#userApprovalDetails" data-leave-id="' . $leaveApproval->id . '">See Approval</div>',

                'status' => '<div class="bg-danger text-light text-center rounded w-75px cursor-pointer"
                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                data-leave-id="' . $leave->id . '">'
                    . $leaveApproval->status . '
                            </div>',
                'leave_type' => $leave->leaveType->title ?? 'N/A',
                'period' => \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') . ' - ' . \Carbon\Carbon::parse($leave->end_date)->format('d-M-y'),
                'total_days' => $leave->total_leave_days ?? 'N/A',
                'employee' => '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($leave->employee->id)]) . '" target="_blank">' . $employee . '</a>',
                'station' => $station ?? '',
                'document' => $leave->leave_attachment
                    ? '<a href="javascript:void(0)" class="viewDocumentBtn border-0 bg-transparent" data-name="' . $employee . '" data-url="' . $leave->leave_attachment . '"  style="margin-right:10px;" title="View">
                            <i class="fa fa-eye"></i>
                       </a>
                       <a href="/uploads/leave-attachment/' . $leave->leave_attachment . '" download title="Download">
                            <i class="fa fa-download"></i>
                       </a>'
                    : 'N/A',
                'leave_reason' => $leave->leave_reason ?? 'N/A',
                'last_update' => $leaveApproval->updated_at->format('d-M-y'),
            ];
        });

        return response()->json(['data' => $data]);
    }

    // All Leaves
    public function allLeaves(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        //        $user = auth()->user();
        //        $userId = $user->id;

        if ($request->staff_id) {

            $employee = HRMEmployee::where('id', $request->staff_id)->select('user_id')->first();
            $userId = $employee->user_id;
            $user = User::where('id', $userId)->first();
        } else {
            $user = auth()->user();
            $userId = $user->id;
        }

        // Save User Visit Activity

        $module = Module::where('name', 'Leave Requests')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => '/hr/leave-management/leave-requests/All',
        ]);

        // Check if user is involved in approvals
        $currentApproval = LeaveApproval::where('leave_approved_by', $userId)->exists();
        $final_approver = LeaveApproval::where('final_approver', $userId)->exists();
        $isOverrideApprover = LeaveApproval::where('leave_override', $userId)->exists();

        // Fetch all leave approvals where the user is involved
        $allLeaves = LeaveApproval::where(function ($query) use ($userId) {
            $query->where('leave_approved_by', $userId)
                ->orWhere('final_approver', $userId)
                ->orWhere('leave_override', $userId);
        })
            ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
                $query->whereHas('leave', function ($leaveQuery) use ($fromDate, $toDate) {
                    $leaveQuery->where(function ($q) use ($fromDate, $toDate) {
                        $q->whereBetween('start_date', [
                            date('Y-m-d', strtotime($fromDate)),
                            date('Y-m-d', strtotime($toDate))
                        ])
                            ->orWhereBetween('end_date', [
                                date('Y-m-d', strtotime($fromDate)),
                                date('Y-m-d', strtotime($toDate))
                            ])
                            ->orWhere(function ($q) use ($fromDate, $toDate) {
                                $q->where('start_date', '<=', date('Y-m-d', strtotime($fromDate)))
                                    ->where('end_date', '>=', date('Y-m-d', strtotime($toDate)));
                            });
                    });
                });
            })
            ->with(['leave', 'leave.employee.airport', 'leave.leaveType'])
            ->orderBy('id', 'desc')
            ->get();

        if ($allLeaves->isEmpty()) {
            return response()->json(['data' => []]);
        }

        $formattedLeaves = [];
        $i = 1;

        foreach ($allLeaves as $leaveApproval) {
            $leave = $leaveApproval->leave;
            $employee = $leave->employee->name;

            $airport = Airport::where('id', $leave->employee->airport_id)->select('iata_code')->first();
            $station = $airport->iata_code ?? '';

            // Custom status badge logic based on user role and approval level
            $status = $leaveApproval->status;

            //             dd($leaveApproval);


            $secondApprover = $leaveApproval->final_approver;

            if ($secondApprover && $leaveApproval->level == 1 && $status == 'Approved') {
                $statusBadge = '<div class="editBtn h-15px pb-5 text-light text-center rounded w-75px cursor-pointer"
                            data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails" data-leave-id="' . $leave->id . '">Pending</div>';
            } else {
                $statusBadge = match ($status) {
                    'Approved' => '<div class="greenBtn text-light text-center rounded w-75px h-15px pb-5 cursor-pointer" data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails" data-leave-id="' . $leave->id . '">' . $status . '</div>',
                    'Declined' => '<div class="deleteBtn text-light text-center rounded w-75px h-15px pb-5 cursor-pointer" data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails" data-leave-id="' . $leave->id . '">' . $status . '</div>',
                    'Cancelled' => '<div class="bg-danger text-center text-light rounded w-75px" data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails" data-leave-id="' . $leave->id . '">' . $status . '</div>',
                    'Pending' => '<div class="editBtn h-15px pb-5 text-light text-center rounded w-75px cursor-pointer" data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails" data-leave-id="' . $leave->id . '">' . $status . '</div>',
                    'review-required' => '<div class="bg-info text-center text-light px-2 rounded text-nowrap cursor-pointer" data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails" data-leave-id="' . $leave->id . '">Review Required</div>',
                    default => '<div class="bg-secondary text-light text-center rounded w-75px cursor-pointer">Unknown</div>',
                };
            }

            // Airport code




            // Manage button logic
            // Manage button logic
            $canManage = false;

            if ($currentApproval && $leaveApproval->level == 1) {
                if (!in_array($status, ['Cancelled', 'Approved', 'Declined', 'review-required'])) {
                    $canManage = true;
                }
            } elseif ($final_approver && $leaveApproval->level == 1) {
                if (!in_array($status, ['Cancelled', 'review-required', 'Pending', 'Declined'])) {
                    $canManage = true;
                }
            } elseif ($isOverrideApprover) {
                if ($status != 'Cancelled') {
                    $canManage = true;
                }
            }

            $manageButton = $canManage
                ? '<div class="btn-group btn-group-sx" role="group">
                    <button type="button" class="blueBtn rounded-start px-1 pb-1-1 fs-7 w-75px h-25px"
                        data-bs-toggle="modal" data-bs-target="#manageaction"
                        data-id="' . $leave->id . '">Manage</button>
                         <button class="greenBtn rounded-end px-1 pb-1-1 fs-7 w-75px h-25px approveSave-btn" data-id="' . $leave->id . '">Approve</button>
                    </div>'
                : ' ';


            // Prepare formatted data
            $formattedLeaves[] = [
                'DT_RowIndex' => $i++,
                'approval' => '<div class="seeApproval text-center text-light rounded w-75px fs-8" data-bs-toggle="modal" data-bs-target="#userApprovalDetails" data-leave-id="' . $leave->id . '">See Approval</div>',
                'status' => $statusBadge,
                'leave_type' => $leave->leaveType?->title ?? 'N/A',
                'period' => \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') . ' - ' . \Carbon\Carbon::parse($leave->end_date)->format('d-M-y'),
                'total_days' => $leave->total_leave_days,
                'employee' => '<a href="' . route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($leave->employee->id)]) . '" target="_blank">' . $employee . '</a>',
                'station' => $station ?? '',
                'document' => $leave->leave_attachment
                    ? '<a href="javascript:void(0)" class="viewDocumentBtn border-0 bg-transparent" data-name="' . $employee . '" data-url="' . $leave->leave_attachment . '"  style="margin-right:10px;" title="View">
                            <i class="fa fa-eye"></i>
                       </a>
                       <a href="/uploads/leave-attachment/' . $leave->leave_attachment . '" download title="Download">
                            <i class="fa fa-download"></i>
                       </a>'
                    : 'N/A',
                'leave_reason' => $leave->leave_reason,
                'last_update' => $leave->updated_at->format('d-M-y'),
                'action' => $manageButton
            ];
        }

        return response()->json(['data' => $formattedLeaves]);
    }


    // My Leave Report Work is Here

    public function LeaveReport(Request $request)
    {
        $module = Module::where('name', 'Leave Report')->first();
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $departments = Department::where('deleted_at', null)->select('id', 'name')->orderBy('name', 'asc')->get();
        $handling = Airport::select('id', 'icao_code', 'iata_code')->whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->orderBy('iata_code', 'asc')->get();

        return view('pages.apps.hr-module.leave-management.leave-report', compact('departments', 'handling'));
    }


    public function getMonthButtonsAndTheadData(Request $request)
    {
        $filterOption = $request->filterOption;
        $fromDate = $request->fromDate;
        $toDate = $request->toDate;
        $months = $request->months ?? [];
        $years = $request->year;
        $period = $request->period;
        $SelectedMonth = $request->SelectedMonth;
        $SelectedYear = $request->SelectedYear;

        $module = Module::where('name', 'Leave Detailed Report')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'LeaveDetailedData',
        ]);

        $leaveTypes = LeaveType::where("deleted_at", null)->get();

        $monthList = [];
        $periodData = [];
        $leaveData = [];

        if ($SelectedMonth && $SelectedYear) {
            $clickedMonth = (int)$SelectedMonth;
            $clickedYear = (int)$SelectedYear;

            // FromToDate filter active?

            if ($filterOption === 'FromToDate' && $fromDate && $toDate) {
                $globalFrom = Carbon::parse($fromDate);
                $globalTo = Carbon::parse($toDate);


                $monthStart = Carbon::createFromDate($clickedYear, $clickedMonth, 1)->startOfDay();
                $monthEnd = $monthStart->copy()->endOfMonth()->endOfDay();

                // Adjust start and end dates inside global range

                $start = $monthStart->greaterThan($globalFrom) ? $monthStart : $globalFrom;
                $end = $monthEnd->lessThan($globalTo) ? $monthEnd : $globalTo;
            } else {
                // YearMonth Filter case: full month range

                $start = Carbon::createFromDate($clickedYear, $clickedMonth, 1)->startOfMonth();
                $end = $start->copy()->endOfMonth();
            }

            $monthList[] = [
                'month' => $clickedMonth,
                'year' => $clickedYear,
                'sort_key' => $start->format('Y-m-d')
            ];



            $leaveData = $this->LeaveReportData($start, $end, $request);
            $periodData = $this->generatePeriodData($start, $end, $period);

            $table = view('pages.apps.hr-module.leave-management.partials.leave-table', [
                'data' => [
                    'periodData' => $periodData,
                    'periodType' => $period,
                    'leavesData' => $leaveData,
                    'leaveTypes' => $leaveTypes,
                    'status' => $request->status,
                ]
            ])->render();


            return response()->json([
                'table' => $table,
            ]);
        }


        // --- CASE 1: FromToDate Filter ---

        if ($filterOption === 'FromToDate' && $fromDate && $toDate) {
            $start = Carbon::parse($fromDate)->startOfMonth();
            $end = Carbon::parse($toDate)->endOfMonth();
            // Get all months between start and end

            while ($start <= $end) {
                $monthList[] = ['month' => $start->month, 'year' => $start->year];
                $start->addMonth();
            }


            // Determine table structure based on period
            if ($period === 'weekly') {
                $periodData = $this->generatePeriodData(Carbon::parse($fromDate), Carbon::parse($toDate), $period);
                $periodKeys = array_column($periodData, 'label');
                $leaveData = $this->LeaveReportData(Carbon::parse($fromDate), Carbon::parse($toDate), $request, $periodKeys);
            } else if ($period === 'monthly') {
                $firstMonth = $monthList[0] ?? null;

                if ($firstMonth) {
                    $month = $firstMonth['month'];
                    $year = $firstMonth['year'];

                    $firstDay = Carbon::createFromDate($year, $month, 1);
                    $lastDay = $firstDay->copy()->endOfMonth();

                    // Adjust for custom from/to dates
                    if ($month == Carbon::parse($fromDate)->month && $year == Carbon::parse($fromDate)->year) {
                        $firstDay = Carbon::parse($fromDate);
                    }

                    if ($month == Carbon::parse($toDate)->month && $year == Carbon::parse($toDate)->year) {
                        $lastDay = Carbon::parse($toDate);
                    }
                    $leaveData = $this->LeaveReportData($firstDay, $lastDay, $request);
                    $periodData = $this->generatePeriodData($firstDay, $lastDay, $period);
                }
            } else if ($period === 'yearly') {
                // For yearly period with FromToDate filter
                $startYear = Carbon::parse($fromDate)->year;
                $endYear = Carbon::parse($toDate)->year;

                // Generate period data for each year in the range
                $periodData = $this->generatePeriodData(
                    Carbon::parse($fromDate),
                    Carbon::parse($toDate),
                    $period
                );

                // Get leave data for the entire date range
                $leaveData = $this->LeaveReportData(
                    Carbon::parse($fromDate),
                    Carbon::parse($toDate),
                    $request
                );
            }
        }

        // --- CASE 2: YearMonth Filter ---
        if ($filterOption === 'YearMonth' && !empty($months) && !empty($years)) {

            foreach ($years as $year) {
                foreach ($months as $month) {
                    $monthList[] = [
                        'month' => (int)$month,
                        'year' => (int)$year,
                        'sort_key' => Carbon::createFromDate($year, $month, 1)->format('Y-m-d')
                    ];
                }
            }

            // Sort monthList by date
            usort($monthList, function ($a, $b) {
                return strtotime($a['sort_key']) - strtotime($b['sort_key']);
            });

            if ($period === 'weekly') {
                $firstDate = Carbon::create($monthList[0]['year'], $monthList[0]['month'], 1);
                $lastDate = Carbon::create(end($monthList)['year'], end($monthList)['month'], 1)->endOfMonth();
                $periodData = $this->generatePeriodData($firstDate, $lastDate, $period, $years, $months);
                $periodKeys = array_keys($periodData);
                $leaveData = $this->LeaveReportData($firstDate, $lastDate, $request, $periodKeys);
            } else if ($period === 'monthly') {
                $firstMonth = $monthList[0] ?? null;
                if ($firstMonth) {
                    $date = Carbon::create($firstMonth['year'], $firstMonth['month'], 1);
                    $start = $date->copy();
                    $end = $date->copy()->endOfMonth();


                    $leaveData = $this->LeaveReportData($start, $end, $request);
                    $periodData = $this->generatePeriodData($start, $end, $period);
                }
            } else if ($period === 'yearly') {
                // For yearly period with YearMonth filter
                $firstDate = Carbon::create($monthList[0]['year'], $monthList[0]['month'], 1);
                $lastDate = Carbon::create(end($monthList)['year'], end($monthList)['month'], 1)->endOfMonth();

                $periodData = $this->generatePeriodData(
                    $firstDate,
                    $lastDate,
                    $period,
                    $years,
                    $months
                );

                $leaveData = $this->LeaveReportData(
                    $firstDate,
                    $lastDate,
                    $request
                );
            }
        }


        // --- Load Blade Partials ---

        if ($period === 'monthly') {
            $button = $button = view('pages.apps.hr-module.leave-management.partials.leave-button', compact('monthList'))->render();
        } else {
            $button = "";
        }



        $table = view('pages.apps.hr-module.leave-management.partials.leave-table', [
            'data' => [
                'periodData' => $periodData,
                'periodType' => $period,
                'leavesData' => $leaveData,
                'leaveTypes' => $leaveTypes,
                'status' => $request->status,
            ]
        ])->render();



        return response()->json([
            'monthButtonsHtml' => $button,
            'table' => $table,
            'firstMonth' => $monthList[0] ?? null
        ]);
    }

    // private function LeaveReportData($startDate, $endDate, $request)
    // {
    //     $allLeaveTypes = LeaveType::whereNull("deleted_at")->get(['id', 'title', 'days', 'color']);

    //     $leavesQuery = Leave::with([
    //         'employee:id,name,airport_id,department_id,designation_id',
    //         'employee.department:id,name',
    //         'employee.position:id,name',
    //         'employee.airport:id,iata_code',
    //         'HRMleaveType:id,title,days,color'
    //     ])
    //         ->whereHas('employee')
    //         ->whereHas('HRMleaveType');


    //     if ($request->filled('status')) {
    //         $status = Str::lower($request->status);

    //         if ($status === "approved") {
    //             $leavesQuery->whereRaw('LOWER(status) = ?', ['approved']);
    //         } else if ($status === "approved-pending") {
    //             $leavesQuery->where(function ($query) {
    //                 $query->whereRaw('LOWER(status) = ?', ['approved'])
    //                     ->orWhereRaw('LOWER(status) = ?', ['pending']);
    //             });
    //         }
    //     }

    //     if ($request->filled('department')) {
    //         $leavesQuery->whereHas('employee', function ($q) use ($request) {
    //             $q->whereIn('department_id', (array)$request->department);
    //         });
    //     }

    //     if ($request->filled('station')) {
    //         $leavesQuery->whereHas('employee.airport', function ($q) use ($request) {
    //             $q->whereIn('iata_code', (array)$request->station);
    //         });
    //     }


    //     $groupedLeaves = $leavesQuery->get()->groupBy('employee_id');

    //     $reportData = $groupedLeaves->map(function ($employeeLeaves) use ($startDate, $endDate, $request, $allLeaveTypes) {
    //         $employee = $employeeLeaves->first()->employee;

    //         $dateWiseLeaves = [];
    //         $leaveDates = [];
    //         $weeklyDetails = [];
    //         $leaveTypeStats = [];
    //         $leaveStatuses = [];
    //         $totalBalance = 0;
    //         $totalPendingLeaves = 0;

    //         foreach ($allLeaveTypes as $type) {
    //             $leaveTypeStats[$type->id] = [
    //                 'title' => $type->title,
    //                 'color' => $type->color,
    //                 'allocated_days' => $type->days,
    //                 'used_days' => 0,
    //                 'remaining_days' => $type->days
    //             ];
    //             $totalBalance += $type->days;
    //         }

    //         $start = Carbon::parse($startDate);
    //         $end = Carbon::parse($endDate);

    //         if ($request->period === 'monthly') {
    //             for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
    //                 $dateWiseLeaves[$date->format('Y-m-d')] = null;
    //             }
    //         } elseif ($request->period === 'weekly') {
    //             $dateWiseLeaves = [];

    //             if ($request->filterOption === 'FromToDate') {
    //                 $currentWeek = $start->copy()->startOfWeek();
    //                 while ($currentWeek->lte($end)) {
    //                     $weekEnd = $currentWeek->copy()->endOfWeek();
    //                     $weekKey = $currentWeek->format('Y-m-d') . '|' . $weekEnd->format('Y-m-d');
    //                     $dateWiseLeaves[$weekKey] = [];
    //                     $currentWeek->addWeek();
    //                 }
    //             } elseif ($request->filterOption === 'YearMonth' && !empty($request->year) && !empty($request->months)) {
    //                 foreach ($request->year as $year) {
    //                     foreach ($request->months as $month) {
    //                         $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
    //                         $monthEnd = $monthStart->copy()->endOfMonth();

    //                         $currentWeek = $monthStart->copy()->startOfWeek();
    //                         while ($currentWeek->lte($monthEnd)) {
    //                             $weekEnd = $currentWeek->copy()->endOfWeek();
    //                             $weekKey = $currentWeek->format('Y-m-d') . '|' . $weekEnd->format('Y-m-d');


    //                             if (!isset($dateWiseLeaves[$weekKey])) {
    //                                 $dateWiseLeaves[$weekKey] = [];
    //                             }

    //                             $currentWeek->addWeek();
    //                         }
    //                     }
    //                 }

    //                 // Sort weeks by start date
    //                 uksort($dateWiseLeaves, function ($a, $b) {
    //                     $aStart = explode('|', $a)[0];
    //                     $bStart = explode('|', $b)[0];
    //                     return strcmp($aStart, $bStart);
    //                 });
    //             }
    //         } elseif ($request->period === 'yearly') {
    //             $dateWiseLeaves = [];

    //             if ($request->filterOption === 'FromToDate') {
    //                 $currentMonth = $start->copy()->startOfMonth();
    //                 while ($currentMonth->lte($end)) {
    //                     $monthEnd = $currentMonth->copy()->endOfMonth();

    //                     if ($currentMonth->lte($end) && $monthEnd->gte($start)) {
    //                         $monthKey = $currentMonth->format('n-Y');
    //                         $dateWiseLeaves[$monthKey] = null;
    //                     }
    //                     $currentMonth->addMonth();
    //                 }
    //             } elseif ($request->filterOption === 'YearMonth' && !empty($request->year) && !empty($request->months)) {

    //                 foreach ($request->year as $year) {
    //                     foreach ($request->months as $month) {
    //                         $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
    //                         $monthEnd = $monthStart->copy()->endOfMonth();


    //                         if ($monthStart->lte($end) && $monthEnd->gte($start)) {
    //                             $monthKey = $monthStart->format('n-Y');
    //                             $dateWiseLeaves[$monthKey] = null;
    //                         }
    //                     }
    //                 }


    //                 uksort($dateWiseLeaves, function ($a, $b) {
    //                     list($aMonth, $aYear) = explode('-', $a);
    //                     list($bMonth, $bYear) = explode('-', $b);

    //                     if ($aYear == $bYear) {
    //                         return $aMonth <=> $bMonth;
    //                     }
    //                     return $aYear <=> $bYear;
    //                 });
    //             }
    //         }

    //         foreach ($employeeLeaves as $leave) {

    //             $leaveStatuses[$leave->id] = [
    //                 'leave_id' => $leave->id,
    //                 'status' => $leave->status,
    //                 'start_date' => $leave->start_date,
    //                 'end_date' => $leave->end_date,
    //                 'type' => $leave->HRMleaveType->title
    //             ];



    //             $leaveTypeId = $leave->HRMleaveType->id;
    //             $leaveStart = Carbon::parse($leave->start_date);
    //             $leaveEnd = Carbon::parse($leave->end_date);

    //             if ($request->period === 'monthly') {
    //                 for ($date = $leaveStart->copy(); $date->lte($leaveEnd); $date->addDay()) {
    //                     $dateStr = $date->format('Y-m-d');
    //                     if (array_key_exists($dateStr, $dateWiseLeaves)) {
    //                         $dateWiseLeaves[$dateStr] = $leaveTypeId;
    //                         $leaveDates[] = $dateStr;

    //                         if (isset($leaveTypeStats[$leaveTypeId])) {
    //                             $leaveTypeStats[$leaveTypeId]['used_days']++;
    //                             $leaveTypeStats[$leaveTypeId]['remaining_days']--;
    //                         }



    //                         if (strtolower($leave->status) == "pending") {
    //                             $totalPendingLeaves++;
    //                         }
    //                     }
    //                 }
    //             } elseif ($request->period === 'weekly') {
    //                 foreach ($dateWiseLeaves as $weekKey => &$weekData) {
    //                     list($weekStart, $weekEnd) = explode('|', $weekKey);
    //                     $weekStart = Carbon::parse($weekStart);
    //                     $weekEnd = Carbon::parse($weekEnd);

    //                     // Check if leave overlaps with this week
    //                     if ($leaveStart->lte($weekEnd) && $leaveEnd->gte($weekStart)) {
    //                         $overlapStart = max($leaveStart, $weekStart);
    //                         $overlapEnd = min($leaveEnd, $weekEnd);


    //                         $leaveDatesInWeek = [];
    //                         $currentDay = $overlapStart->copy();

    //                         while ($currentDay->lte($overlapEnd)) {

    //                             if ($currentDay->between($start, $end)) {
    //                                 $leaveDatesInWeek[] = $currentDay->toDateString();
    //                             }
    //                             $currentDay->addDay();
    //                         }


    //                         if (!in_array($leaveTypeId, $weekData)) {
    //                             $weekData[] = $leaveTypeId;
    //                         }


    //                         $weeklyDetails[$weekKey][$leaveTypeId] = [
    //                             'days_count' => count($leaveDatesInWeek),
    //                             'dates' => $leaveDatesInWeek
    //                         ];


    //                         if (isset($leaveTypeStats[$leaveTypeId])) {
    //                             $leaveTypeStats[$leaveTypeId]['used_days'] += count($leaveDatesInWeek);
    //                             $leaveTypeStats[$leaveTypeId]['remaining_days'] -= count($leaveDatesInWeek);
    //                         }

    //                         if (strtolower($leave->status) == "pending") {
    //                             $totalPendingLeaves += count($leaveDatesInWeek);
    //                         }
    //                     }
    //                 }
    //             } elseif ($request->period === 'yearly') {
    //                 foreach ($employeeLeaves as $leave) {
    //                     $leaveTypeId = $leave->HRMleaveType->id;
    //                     $leaveStart = Carbon::parse($leave->start_date);
    //                     $leaveEnd = Carbon::parse($leave->end_date);

    //                     foreach ($dateWiseLeaves as $monthKey => &$monthData) {
    //                         list($monthNumber, $year) = explode('-', $monthKey);
    //                         $monthStartDate = Carbon::create($year, $monthNumber, 1)->startOfMonth();
    //                         $monthEndDate = $monthStartDate->copy()->endOfMonth();


    //                         $monthStartDate = $monthStartDate->greaterThan($start) ? $monthStartDate : $start;
    //                         $monthEndDate = $monthEndDate->lessThan($end) ? $monthEndDate : $end;

    //                         if ($leaveStart->lte($monthEndDate) && $leaveEnd->gte($monthStartDate)) {
    //                             $overlapStart = max($leaveStart, $monthStartDate);
    //                             $overlapEnd = min($leaveEnd, $monthEndDate);


    //                             if ($monthData === null) {
    //                                 $monthData = [
    //                                     'total_days' => 0,
    //                                     'leave_types' => [],
    //                                     'unique_dates' => []
    //                                 ];
    //                             }


    //                             $currentDay = $overlapStart->copy();
    //                             $uniqueDates = [];

    //                             while ($currentDay->lte($overlapEnd)) {
    //                                 $dateStr = $currentDay->format('Y-m-d');
    //                                 if (!in_array($dateStr, $monthData['unique_dates'])) {
    //                                     $monthData['unique_dates'][] = $dateStr;
    //                                     $uniqueDates[] = $dateStr;
    //                                 }
    //                                 $currentDay->addDay();
    //                             }

    //                             $actualDays = count($uniqueDates);


    //                             $monthData['total_days'] += $actualDays;


    //                             if (!isset($monthData['leave_types'][$leaveTypeId])) {
    //                                 $monthData['leave_types'][$leaveTypeId] = [
    //                                     'days' => 0,
    //                                     'dates' => []
    //                                 ];
    //                             }

    //                             $monthData['leave_types'][$leaveTypeId]['days'] += $actualDays;
    //                             $monthData['leave_types'][$leaveTypeId]['dates'] = array_merge(
    //                                 $monthData['leave_types'][$leaveTypeId]['dates'],
    //                                 $uniqueDates
    //                             );


    //                             if (isset($leaveTypeStats[$leaveTypeId])) {
    //                                 $leaveTypeStats[$leaveTypeId]['used_days'] += $actualDays;
    //                                 $leaveTypeStats[$leaveTypeId]['remaining_days'] -= $actualDays;
    //                             }

    //                             if (strtolower($leave->status) == "pending") {
    //                                 $totalPendingLeaves += $actualDays;
    //                             }
    //                         }
    //                     }
    //                 }
    //             }
    //         }




    //         $totalUsedDays = array_reduce($leaveTypeStats, function ($carry, $item) {
    //             return $carry + $item['used_days'];
    //         }, 0);


    //         return [
    //             'employee_id' => $employee->id,
    //             'employee_name' => $employee->name,
    //             'department' => $employee->department->name ?? 'N/A',
    //             'position' => $employee->position->name ?? 'N/A',
    //             'station' => $employee->airport->iata_code ?? 'N/A',
    //             'totalPendingLeaves' => $totalPendingLeaves,
    //             'leaveStatus' => $leaveStatuses,
    //             'date_wise_leaves' => $dateWiseLeaves,
    //             'leave_dates' => array_unique($leaveDates),
    //             'weekly_details' => $weeklyDetails,
    //             'leave_type_stats' => $leaveTypeStats,
    //             'total_used_days' => $totalUsedDays,
    //             'total_remaining_days' => $totalBalance - $totalUsedDays
    //         ];
    //     });

    //     return [
    //         'report_data' => $reportData->values(),
    //         'leave_types' => $allLeaveTypes->pluck('title', 'id'),
    //         'meta' => [
    //             'start_date' => $startDate,
    //             'end_date' => $endDate,
    //             'period_type' => $request->period,
    //             'filters' => $request->only(['department', 'station'])
    //         ]
    //     ];
    // }

    private function LeaveReportData($startDate, $endDate, $request)
    {
        $allLeaveTypes = LeaveType::whereNull("deleted_at")->get(['id', 'title', 'days', 'color']);
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $leavesQuery = Leave::with([
            'employee:id,name,airport_id,department_id,designation_id',
            'employee.department:id,name',
            'employee.position:id,name',
            'employee.airport:id,iata_code',
            'HRMleaveType:id,title,days,color'
        ])
            ->whereHas('employee', function ($query) use ($AuthEmployeeAirportIds) {
                $query->WhereIn('airport_id', $AuthEmployeeAirportIds);
            })
            ->whereHas('HRMleaveType');

        if ($request->filled('status')) {
            $status = Str::lower($request->status);

            if ($status === "approved") {
                $leavesQuery->whereRaw('LOWER(status) = ?', ['approved']);
            } else if ($status === "approved-pending") {
                $leavesQuery->where(function ($query) {
                    $query->whereRaw('LOWER(status) = ?', ['approved'])
                        ->orWhereRaw('LOWER(status) = ?', ['pending']);
                });
            }
        }

        if ($request->filled('department')) {
            $leavesQuery->whereHas('employee', function ($q) use ($request) {
                $q->whereIn('department_id', (array)$request->department);
            });
        }

        if ($request->filled('station')) {
            $leavesQuery->whereHas('employee.airport', function ($q) use ($request) {
                $q->whereIn('iata_code', (array)$request->station);
            });
        }

        $groupedLeaves = $leavesQuery->get()->groupBy('employee_id');

        $reportData = $groupedLeaves->map(function ($employeeLeaves) use ($startDate, $endDate, $request, $allLeaveTypes) {
            $employee = $employeeLeaves->first()->employee;

            $sortedLeaves = $employeeLeaves->sortBy('date');

            $dateWiseLeaves = [];
            $leaveDates = [];
            $weeklyDetails = [];
            $leaveTypeStats = [];
            $leaveStatuses = [];
            $totalBalance = 0;
            $totalPendingLeaves = 0;

            // Initialize leave type stats
            foreach ($allLeaveTypes as $type) {
                $leaveTypeStats[$type->id] = [
                    'title' => $type->title,
                    'color' => $type->color,
                    'allocated_days' => $type->days,
                    'used_days' => 0,
                    'remaining_days' => $type->days,
                    'processed_dates' => []
                ];
                $totalBalance += $type->days;
            }

            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);

            // Initialize date structure based on period
            if ($request->period === 'monthly') {
                for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                    $dateWiseLeaves[$date->format('Y-m-d')] = null;
                }
            } elseif ($request->period === 'weekly') {
                $dateWiseLeaves = [];

                if ($request->filterOption === 'FromToDate') {
                    $currentWeek = $start->copy()->startOfWeek();
                    while ($currentWeek->lte($end)) {
                        $weekEnd = $currentWeek->copy()->endOfWeek();
                        $weekKey = $currentWeek->format('Y-m-d') . '|' . $weekEnd->format('Y-m-d');
                        $dateWiseLeaves[$weekKey] = [];
                        $currentWeek->addWeek();
                    }
                } elseif ($request->filterOption === 'YearMonth' && !empty($request->year) && !empty($request->months)) {
                    foreach ($request->year as $year) {
                        foreach ($request->months as $month) {
                            $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
                            $monthEnd = $monthStart->copy()->endOfMonth();

                            $currentWeek = $monthStart->copy()->startOfWeek();
                            while ($currentWeek->lte($monthEnd)) {
                                $weekEnd = $currentWeek->copy()->endOfWeek();
                                $weekKey = $currentWeek->format('Y-m-d') . '|' . $weekEnd->format('Y-m-d');

                                if (!isset($dateWiseLeaves[$weekKey])) {
                                    $dateWiseLeaves[$weekKey] = [];
                                }
                                $currentWeek->addWeek();
                            }
                        }
                    }
                    uksort($dateWiseLeaves, function ($a, $b) {
                        $aStart = explode('|', $a)[0];
                        $bStart = explode('|', $b)[0];
                        return strcmp($aStart, $bStart);
                    });
                }
            } elseif ($request->period === 'yearly') {
                $dateWiseLeaves = [];

                if ($request->filterOption === 'FromToDate') {
                    $currentMonth = $start->copy()->startOfMonth();
                    while ($currentMonth->lte($end)) {
                        $monthEnd = $currentMonth->copy()->endOfMonth();
                        $monthKey = $currentMonth->format('n-Y');
                        $dateWiseLeaves[$monthKey] = null;
                        $currentMonth->addMonth();
                    }
                } elseif ($request->filterOption === 'YearMonth' && !empty($request->year) && !empty($request->months)) {
                    foreach ($request->year as $year) {
                        foreach ($request->months as $month) {
                            $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
                            $monthEnd = $monthStart->copy()->endOfMonth();
                            $monthKey = $monthStart->format('n-Y');
                            $dateWiseLeaves[$monthKey] = null;
                        }
                    }
                    uksort($dateWiseLeaves, function ($a, $b) {
                        list($aMonth, $aYear) = explode('-', $a);
                        list($bMonth, $bYear) = explode('-', $b);
                        return $aYear == $bYear ? $aMonth <=> $bMonth : $aYear <=> $bYear;
                    });
                }
            }

            // Track all processed dates to prevent duplicates
            $allProcessedDates = [];

            foreach ($sortedLeaves as $leave) {
                $leaveStatuses[$leave->id] = [
                    'leave_id' => $leave->id,
                    'status' => $leave->status,
                    'start_date' => $leave->start_date,
                    'end_date' => $leave->end_date,
                    'type' => $leave->HRMleaveType->title,
                    'applied_date' => $leave->date
                ];

                $leaveTypeId = $leave->HRMleaveType->id;
                $leaveStart = Carbon::parse($leave->start_date);
                $leaveEnd = Carbon::parse($leave->end_date);

                if ($request->period === 'monthly') {
                    for ($date = $leaveStart->copy(); $date->lte($leaveEnd); $date->addDay()) {
                        $dateStr = $date->format('Y-m-d');

                        // Only process if date is in range and not already processed
                        if ($date->between($start, $end) && !in_array($dateStr, $allProcessedDates)) {
                            $allProcessedDates[] = $dateStr;
                            $dateWiseLeaves[$dateStr] = $leaveTypeId;

                            // Update leave type stats if not already counted
                            if (!isset($leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr])) {
                                $leaveTypeStats[$leaveTypeId]['used_days']++;
                                $leaveTypeStats[$leaveTypeId]['remaining_days']--;
                                $leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr] = true;

                                if (strtolower($leave->status) == "pending") {
                                    $totalPendingLeaves++;
                                }
                            }
                        }
                    }
                } else if ($request->period === 'weekly') {
                    foreach ($dateWiseLeaves as $weekKey => &$weekData) {
                        list($weekStart, $weekEnd) = explode('|', $weekKey);
                        $weekStart = Carbon::parse($weekStart);
                        $weekEnd = Carbon::parse($weekEnd);

                        if ($leaveStart->lte($weekEnd) && $leaveEnd->gte($weekStart)) {
                            $overlapStart = max($leaveStart, $weekStart);
                            $overlapEnd = min($leaveEnd, $weekEnd);

                            $leaveDatesInWeek = [];
                            $currentDay = $overlapStart->copy();

                            while ($currentDay->lte($overlapEnd)) {
                                $dateStr = $currentDay->format('Y-m-d');

                                if ($currentDay->between($start, $end) && !in_array($dateStr, $allProcessedDates)) {
                                    $leaveDatesInWeek[] = $dateStr;
                                    $allProcessedDates[] = $dateStr;

                                    if (!in_array($leaveTypeId, $weekData)) {
                                        $weekData[] = $leaveTypeId;
                                    }

                                    // Update leave type stats
                                    if (!isset($leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr])) {
                                        $leaveTypeStats[$leaveTypeId]['used_days']++;
                                        $leaveTypeStats[$leaveTypeId]['remaining_days']--;
                                        $leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr] = true;

                                        if (strtolower($leave->status) == "pending") {
                                            $totalPendingLeaves++;
                                        }
                                    }
                                }
                                $currentDay->addDay();
                            }

                            // Store weekly details for each leave type
                            if (!empty($leaveDatesInWeek)) {
                                if (!isset($weeklyDetails[$weekKey][$leaveTypeId])) {
                                    $weeklyDetails[$weekKey][$leaveTypeId] = [
                                        'days_count' => 0,
                                        'dates' => []
                                    ];
                                }

                                $weeklyDetails[$weekKey][$leaveTypeId]['days_count'] += count($leaveDatesInWeek);
                                $weeklyDetails[$weekKey][$leaveTypeId]['dates'] = array_merge(
                                    $weeklyDetails[$weekKey][$leaveTypeId]['dates'],
                                    $leaveDatesInWeek
                                );
                            }
                        }
                    }
                } elseif ($request->period === 'yearly') {
                    foreach ($dateWiseLeaves as $monthKey => &$monthData) {
                        list($monthNumber, $year) = explode('-', $monthKey);
                        $monthStartDate = Carbon::create($year, $monthNumber, 1)->startOfMonth();
                        $monthEndDate = $monthStartDate->copy()->endOfMonth();

                        if ($leaveStart->lte($monthEndDate) && $leaveEnd->gte($monthStartDate)) {
                            $overlapStart = max($leaveStart, $monthStartDate);
                            $overlapEnd = min($leaveEnd, $monthEndDate);

                            $currentDay = $overlapStart->copy();
                            while ($currentDay->lte($overlapEnd)) {
                                $dateStr = $currentDay->format('Y-m-d');

                                // Only process if date is in range and not already processed
                                if ($currentDay->between($start, $end) && !in_array($dateStr, $allProcessedDates)) {
                                    $allProcessedDates[] = $dateStr;

                                    if ($monthData === null) {
                                        $monthData = [
                                            'total_days' => 0,
                                            'leave_types' => [],
                                            'unique_dates' => []
                                        ];
                                    }

                                    $monthData['total_days']++;
                                    $monthData['unique_dates'][] = $dateStr;

                                    if (!isset($monthData['leave_types'][$leaveTypeId])) {
                                        $monthData['leave_types'][$leaveTypeId] = [
                                            'days' => 0,
                                            'dates' => []
                                        ];
                                    }

                                    $monthData['leave_types'][$leaveTypeId]['days']++;
                                    $monthData['leave_types'][$leaveTypeId]['dates'][] = $dateStr;

                                    // Update leave type stats if not already counted
                                    if (!isset($leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr])) {
                                        $leaveTypeStats[$leaveTypeId]['used_days']++;
                                        $leaveTypeStats[$leaveTypeId]['remaining_days']--;
                                        $leaveTypeStats[$leaveTypeId]['processed_dates'][$dateStr] = true;

                                        if (strtolower($leave->status) == "pending") {
                                            $totalPendingLeaves++;
                                        }
                                    }
                                }
                                $currentDay->addDay();
                            }
                        }
                    }
                }
            }

            // Calculate totals
            $totalUsedDays = count($allProcessedDates);
            $totalRemainingDays = $totalBalance - $totalUsedDays;

            // Prepare final output
            return [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'department' => $employee->department->name ?? 'N/A',
                'position' => $employee->position->name ?? 'N/A',
                'station' => $employee->airport->iata_code ?? 'N/A',
                'totalPendingLeaves' => $totalPendingLeaves,
                'leaveStatus' => $leaveStatuses,
                'date_wise_leaves' => $dateWiseLeaves,
                'leave_dates' => array_unique($allProcessedDates),
                'weekly_details' => $weeklyDetails,
                'leave_type_stats' => $leaveTypeStats,
                'total_used_days' => $totalUsedDays,
                'total_remaining_days' => $totalRemainingDays
            ];
        });

        return [
            'report_data' => $reportData->values(),
            'leave_types' => $allLeaveTypes->pluck('title', 'id'),
            'meta' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'period_type' => $request->period,
                'filters' => $request->only(['department', 'station'])
            ]
        ];
    }



    public function GetLeaveSummaryTable(Request $request)
    {
        $filterOption = $request->filterOption;
        $fromDate = $request->fromDate;
        $toDate = $request->toDate;
        $months = $request->months ?? [];
        $years = $request->year ?? [];
        $period = $request->period;

        $start = null;
        $end = null;
        $dateRanges = null;

        $module = Module::where('name', 'Leave Summary Report')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        if ($filterOption === 'FromToDate') {
            $start = Carbon::parse($fromDate);
            $end = Carbon::parse($toDate);
        } elseif ($filterOption === 'YearMonth') {
            // Validate years and months
            if (empty($years) || empty($months)) {
                return response()->json(['error' => 'Please select at least one year and month'], 400);
            }

            // Create date ranges for each year-month combination
            $dateRanges = [];
            foreach ($years as $year) {
                foreach ($months as $month) {
                    $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
                    $monthEnd = $monthStart->copy()->endOfMonth();

                    $dateRanges[] = [
                        'start' => $monthStart->format('Y-m-d'),
                        'end' => $monthEnd->format('Y-m-d'),
                    ];
                }
            }

            // Set global start/end for any additional processing
            $start = Carbon::create(min($years), min($months), 1)->startOfMonth();
            $end = Carbon::create(max($years), max($months), 1)->endOfMonth();
        }

        $periodData = $this->LeaveSummaryPeriodData($start, $end, $period, $dateRanges);
        $leaveData = $this->LeaveSummaryReportData($request);

        $table = view(
            'pages.apps.hr-module.leave-management.partials.leave-summary-table',
            compact('periodData', 'leaveData')
        )->render();

        return response()->json([
            'table' => $table,
            'periodData' => $periodData
        ]);
    }



    private function LeaveSummaryPeriodData($start, $end, $period, $dateRanges = null)
    {
        $data = [];
        $usedWeeks = [];
        $usedQuarters = [];

        $processPeriod = function ($periodStart, $periodEnd) use (&$data, $period, &$usedWeeks, &$usedQuarters) {
            $current = $periodStart->copy();

            switch ($period) {
                case "monthly":
                    $current->startOfMonth();
                    $periodEnd->endOfMonth();

                    while ($current <= $periodEnd) {
                        $data[] = [
                            'label' => $current->format('M Y'),
                            'key' => $current->format('Y_m'),
                            'year' => $current->year,
                            'month' => $current->month,
                            'month_name' => $current->monthName,
                            'start_date' => $current->copy()->startOfMonth()->format('Y-m-d'),
                            'end_date' => $current->copy()->endOfMonth()->format('Y-m-d')
                        ];
                        $current->addMonth()->startOfMonth();
                    }
                    break;

                case "weekly":
                    $current->startOfWeek();
                    $periodEnd->endOfWeek();

                    while ($current <= $periodEnd) {
                        $weekStart = $current->copy()->startOfWeek();
                        $weekEnd = $current->copy()->endOfWeek();
                        $weekNumber = $current->isoWeek();
                        $year = $current->isoWeekYear();
                        $key = $weekStart->format('Y_m_d') . '|' . $weekEnd->format('Y_m_d');
                        $weekKey = $weekNumber . '_' . $year;

                        if (!in_array($weekKey, $usedWeeks)) {
                            $data[] = [
                                'label' => 'Week ' . $weekNumber . ' ' . $year,
                                'key' => $key,
                                'start_date' => $weekStart->format('Y-m-d'),
                                'end_date' => $weekEnd->format('Y-m-d')
                            ];
                            $usedWeeks[] = $weekKey;
                        }
                        $current->addWeek();
                    }
                    break;

                case "quarterly":
                    $current->startOfQuarter();
                    $periodEnd->endOfQuarter();

                    while ($current <= $periodEnd) {
                        $quarter = ceil($current->month / 3);
                        $year = $current->year;
                        $quarterKey = $year . '_Q' . $quarter;

                        if (!in_array($quarterKey, $usedQuarters)) {
                            $data[] = [
                                'label' => 'Q' . $quarter . ' ' . $year,
                                'key' => $quarterKey,
                                'start_date' => $current->copy()->startOfQuarter()->format('Y-m-d'),
                                'end_date' => $current->copy()->endOfQuarter()->format('Y-m-d')
                            ];
                            $usedQuarters[] = $quarterKey;
                        }
                        $current->addMonths(3)->startOfQuarter();
                    }
                    break;

                case "daily":
                    $current->startOfDay();
                    $periodEnd->endOfDay();

                    while ($current <= $periodEnd) {
                        $data[] = [
                            'label' => $current->format('d M'),
                            'key' => $current->format('Y_m_d'),
                            'start_date' => $current->format('Y-m-d'),
                            'end_date' => $current->format('Y-m-d')
                        ];
                        $current->addDay();
                    }
                    break;
            }
        };

        if ($dateRanges && is_array($dateRanges)) {
            foreach ($dateRanges as $range) {
                $rangeStart = Carbon::parse($range['start']);
                $rangeEnd = Carbon::parse($range['end']);
                $processPeriod($rangeStart, $rangeEnd);
            }
        } else {
            $processPeriod($start, $end);
        }

        // Sort data based on period
        usort($data, function ($a, $b) use ($period) {
            if ($period === 'weekly') {
                $aStart = explode('|', $a['key'])[0];
                $bStart = explode('|', $b['key'])[0];
                return strcmp($aStart, $bStart);
            }
            return strcmp($a['key'], $b['key']);
        });

        return $data;
    }

    // private function LeaveSummaryReportData($request)
    // {
    //     $leaves = Leave::with([
    //         'employee:id,name,airport_id,department_id,designation_id',
    //         'employee.department:id,name',
    //         'employee.position:id,name',
    //         'employee.airport:id,iata_code',
    //         'HRMleaveType:id,title'
    //     ])
    //         ->whereHas('employee')
    //         ->whereHas('HRMleaveType');



    //     $filterOption = $request->filterOption;
    //     $period = $request->period;
    //     $months = $request->months ?? [];
    //     $years = $request->year ?? [];
    //     $fromDate = $request->fromDate;
    //     $toDate = $request->toDate;


    //     if ($request->filled('status')) {
    //         $status = Str::lower($request->status);

    //         if ($status === "approved") {
    //             $leaves->whereRaw('LOWER(status) = ?', ['approved']);
    //         } else if ($status === "approved-pending") {
    //             $leaves->where(function ($query) {
    //                 $query->whereRaw('LOWER(status) = ?', ['approved'])
    //                     ->orWhereRaw('LOWER(status) = ?', ['pending']);
    //             });
    //         }
    //     }

    //     // Common variables for both filter options
    //     $globalStart = null;
    //     $globalEnd = null;

    //     if ($filterOption === 'FromToDate' && $fromDate && $toDate) {
    //         $globalStart = Carbon::parse($fromDate);
    //         $globalEnd = Carbon::parse($toDate);

    //         $leaves->where(function ($q) use ($globalStart, $globalEnd) {
    //             $q->whereBetween('start_date', [$globalStart, $globalEnd])
    //                 ->orWhereBetween('end_date', [$globalStart, $globalEnd])
    //                 ->orWhere(function ($query) use ($globalStart, $globalEnd) {
    //                     $query->where('start_date', '<=', $globalStart)
    //                         ->where('end_date', '>=', $globalEnd);
    //                 });
    //         });
    //     } elseif ($filterOption === 'YearMonth' && !empty($months) && !empty($years)) {
    //         $leaves->where(function ($q) use ($months, $years) {
    //             foreach ($years as $year) {
    //                 foreach ($months as $month) {
    //                     $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
    //                     $end = Carbon::createFromDate($year, $month, 1)->endOfMonth();

    //                     $q->orWhere(function ($query) use ($start, $end) {
    //                         $query->whereDate('start_date', '<=', $end)
    //                             ->whereDate('end_date', '>=', $start);
    //                     });
    //                 }
    //             }
    //         });

    //         // Set global range for column generation
    //         $globalStart = Carbon::create(min($years), min($months), 1)->startOfMonth();
    //         $globalEnd = Carbon::create(max($years), max($months), 1)->endOfMonth();
    //     }


    //     // Optional filters
    //     if ($request->department) {
    //         $leaves->whereHas('employee', function ($query) use ($request) {
    //             $query->whereIn('department_id', $request->department);
    //         });
    //     }

    //     if ($request->station) {
    //         $leaves->whereHas('employee.airport', function ($query) use ($request) {
    //             $query->whereIn('iata_code', $request->station);
    //         });
    //     }

    //     $TotalLeaves = $leaves->get();
    //     $grouped = [];
    //     $columnKeys = [];

    //     foreach ($TotalLeaves as $leave) {
    //         $type = $leave->HRMleaveType?->title ?? 'Unknown';
    //         $employeeId = $leave->employee_id;

    //         $start = Carbon::parse($leave->start_date);
    //         $end = Carbon::parse($leave->end_date);

    //         // Use correct date range based on filter option
    //         $effectiveStart = $globalStart ? $start->greaterThan($globalStart) ? $start : $globalStart->copy() : $start;
    //         $effectiveEnd = $globalEnd ? $end->lessThan($globalEnd) ? $end : $globalEnd->copy() : $end;

    //         if ($effectiveEnd->lessThan($effectiveStart)) continue;

    //         $currentDate = $effectiveStart->copy();
    //         while ($currentDate->lte($effectiveEnd)) {

    //             if (in_array($currentDate->month, $months)) {
    //                 // Determine grouping key by period
    //                 switch ($period) {
    //                     case 'daily':
    //                         $key = $currentDate->format('Y_m_d');
    //                         break;
    //                     case 'monthly':
    //                         $key = $currentDate->format('Y_m');
    //                         break;
    //                     case 'quarterly':
    //                         $quarter = ceil($currentDate->month / 3);
    //                         $key = $currentDate->year . '_Q' . $quarter;
    //                         break;
    //                     case 'weekly':
    //                         $weekStart = $currentDate->copy()->startOfWeek()->format('Y_m_d');
    //                         $weekEnd = $currentDate->copy()->endOfWeek()->format('Y_m_d');
    //                         $key = $weekStart . '|' . $weekEnd;
    //                         break;
    //                 }

    //                 $columnKeys[$key] = true;

    //                 if (!isset($grouped[$type])) {
    //                     $grouped[$type] = ['leave_type' => $type, 'total_leaves' => 0];
    //                 }
    //                 if (!isset($grouped[$type][$key])) {
    //                     $grouped[$type][$key] = 0;
    //                 }

    //                 $grouped[$type][$key]++;
    //                 $grouped[$type]['total_leaves']++;
    //             }


    //             $currentDate->addDay();
    //         }
    //     }



    //     // Generate all columns based on period and filter
    //     $allColumns = [];

    //     if ($filterOption === 'YearMonth' && !empty($months) && !empty($years)) {
    //         foreach ($years as $year) {
    //             foreach ($months as $month) {
    //                 $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
    //                 $monthEnd = $monthStart->copy()->endOfMonth();

    //                 switch ($period) {
    //                     case 'daily':
    //                         $current = $monthStart->copy();
    //                         while ($current->lte($monthEnd)) {
    //                             $allColumns[] = $current->format('Y_m_d');
    //                             $current->addDay();
    //                         }
    //                         break;

    //                     case 'weekly':
    //                         $current = $monthStart->copy()->startOfWeek();
    //                         while ($current->lte($monthEnd)) {
    //                             $weekKey = $current->format('Y_m_d') . '|' . $current->copy()->endOfWeek()->format('Y_m_d');
    //                             $allColumns[] = $weekKey;
    //                             $current->addWeek();
    //                         }

    //                         break;

    //                     case 'monthly':
    //                         $allColumns[] = $monthStart->format('Y_m');
    //                         break;

    //                     case 'quarterly':
    //                         $quarter = ceil($month / 3);
    //                         $key = $year . '_Q' . $quarter;
    //                         if (!in_array($key, $allColumns)) {
    //                             $allColumns[] = $key;
    //                         }
    //                         break;
    //                 }
    //             }
    //         }
    //     } else {
    //         // FromToDate filter case
    //         $current = $globalStart->copy();

    //         switch ($period) {
    //             case 'daily':
    //                 while ($current->lte($globalEnd)) {
    //                     $allColumns[] = $current->format('Y_m_d');
    //                     $current->addDay();
    //                 }
    //                 break;

    //             case 'weekly':
    //                 $current = $current->startOfWeek();
    //                 $endOfRange = $globalEnd->copy()->endOfWeek();
    //                 while ($current->lte($endOfRange)) {
    //                     $weekKey = $current->format('Y_m_d') . '|' . $current->copy()->endOfWeek()->format('Y_m_d');
    //                     $allColumns[] = $weekKey;
    //                     $current->addWeek();
    //                 }
    //                 break;

    //             case 'monthly':
    //                 $current = $current->startOfMonth();
    //                 while ($current->lte($globalEnd)) {
    //                     $allColumns[] = $current->format('Y_m');
    //                     $current->addMonth();
    //                 }
    //                 break;

    //             case 'quarterly':
    //                 $current = $current->startOfQuarter();
    //                 while ($current->lte($globalEnd)) {
    //                     $quarter = ceil($current->month / 3);
    //                     $allColumns[] = $current->year . '_Q' . $quarter;
    //                     $current->addMonths(3)->startOfQuarter();
    //                 }
    //                 break;
    //         }
    //     }

    //     // Sort columns based on period
    //     switch ($period) {
    //         case 'daily':
    //             usort($allColumns, function ($a, $b) {
    //                 return strtotime(str_replace('_', '-', $a)) <=> strtotime(str_replace('_', '-', $b));
    //             });
    //             break;

    //         case 'weekly':
    //             usort($allColumns, function ($a, $b) {
    //                 $startA = explode('|', $a)[0];
    //                 $startB = explode('|', $b)[0];
    //                 return strtotime(str_replace('_', '-', $startA)) <=> strtotime(str_replace('_', '-', $startB));
    //             });
    //             break;

    //         case 'monthly':
    //             usort($allColumns, function ($a, $b) {
    //                 return strtotime(str_replace('_', '-', $a . '_01')) <=> strtotime(str_replace('_', '-', $b . '_01'));
    //             });
    //             break;

    //         case 'quarterly':
    //             usort($allColumns, function ($a, $b) {
    //                 [$yearA, $qA] = explode('_Q', $a);
    //                 [$yearB, $qB] = explode('_Q', $b);
    //                 return ($yearA * 10 + $qA) <=> ($yearB * 10 + $qB);
    //             });
    //             break;
    //     }
    //     // Ensure all columns exist in grouped data

    //     foreach ($grouped as &$row) {
    //         foreach ($allColumns as $col) {
    //             if (!isset($row[$col])) {
    //                 $row[$col] = 0;
    //             }
    //         }

    //         // Sort row keys
    //         uksort($row, function ($a, $b) {
    //             if ($a === 'leave_type') return -1;
    //             if ($b === 'leave_type') return 1;
    //             if ($a === 'total_leaves') return 1;
    //             if ($b === 'total_leaves') return -1;
    //             return strcmp($a, $b);
    //         });
    //     }



    //     $data = [
    //         'columns' => array_merge(['Leave Type'], $allColumns, ['Total']),
    //         'data' => array_values($grouped),
    //     ];

    //     return $data;
    // }


    private function LeaveSummaryReportData($request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $leaves = Leave::with([
            'employee:id,name,airport_id,department_id,designation_id',
            'employee.department:id,name',
            'employee.position:id,name',
            'employee.airport:id,iata_code',
            'HRMleaveType:id,title'
        ])
            ->whereHas('employee', function ($query) use ($AuthEmployeeAirportIds) {
                $query->whereIn('airport_id', $AuthEmployeeAirportIds);
            })
            ->whereHas('HRMleaveType');



        $filterOption = $request->filterOption;
        $period = $request->period;
        $months = $request->months ?? [];
        $years = $request->year ?? [];
        $fromDate = $request->fromDate;
        $toDate = $request->toDate;


        if ($request->filled('status')) {
            $status = Str::lower($request->status);

            if ($status === "approved") {
                $leaves->whereRaw('LOWER(status) = ?', ['approved']);
            } else if ($status === "approved-pending") {
                $leaves->where(function ($query) {
                    $query->whereRaw('LOWER(status) = ?', ['approved'])
                        ->orWhereRaw('LOWER(status) = ?', ['pending']);
                });
            }
        }

        // Common variables for both filter options
        $globalStart = null;
        $globalEnd = null;

        if ($filterOption === 'FromToDate' && $fromDate && $toDate) {
            $globalStart = Carbon::parse($fromDate);
            $globalEnd = Carbon::parse($toDate);

            $months = range($globalStart->month, $globalEnd->month);

            $leaves->where(function ($q) use ($globalStart, $globalEnd) {
                $q->whereBetween('start_date', [$globalStart, $globalEnd])
                    ->orWhereBetween('end_date', [$globalStart, $globalEnd])
                    ->orWhere(function ($query) use ($globalStart, $globalEnd) {
                        $query->where('start_date', '<=', $globalStart)
                            ->where('end_date', '>=', $globalEnd);
                    });
            });
        } elseif ($filterOption === 'YearMonth' && !empty($months) && !empty($years)) {
            $leaves->where(function ($q) use ($months, $years) {
                foreach ($years as $year) {
                    foreach ($months as $month) {
                        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
                        $end = Carbon::createFromDate($year, $month, 1)->endOfMonth();

                        $q->orWhere(function ($query) use ($start, $end) {
                            $query->whereDate('start_date', '<=', $end)
                                ->whereDate('end_date', '>=', $start);
                        });
                    }
                }
            });

            // Set global range for column generation
            $globalStart = Carbon::create(min($years), min($months), 1)->startOfMonth();
            $globalEnd = Carbon::create(max($years), max($months), 1)->endOfMonth();
        }


        // Optional filters
        if ($request->department) {
            $leaves->whereHas('employee', function ($query) use ($request) {
                $query->whereIn('department_id', $request->department);
            });
        }

        if ($request->station) {
            $leaves->whereHas('employee.airport', function ($query) use ($request) {
                $query->whereIn('iata_code', $request->station);
            });
        }

        $TotalLeaves = $leaves->get()->sortBy('date');

        $grouped = [];
        $columnKeys = [];
        $processedDates = [];

        foreach ($TotalLeaves as $leave) {
            $type = $leave->HRMleaveType?->title ?? 'Unknown';
            $employeeId = $leave->employee_id;

            if (!isset($processedDates[$employeeId])) {
                $processedDates[$employeeId] = [];
            }

            $start = Carbon::parse($leave->start_date);
            $end = Carbon::parse($leave->end_date);

            $effectiveStart = $globalStart ? $start->greaterThan($globalStart) ? $start : $globalStart->copy() : $start;
            $effectiveEnd = $globalEnd ? $end->lessThan($globalEnd) ? $end : $globalEnd->copy() : $end;
            if ($effectiveEnd->lessThan($effectiveStart)) continue;

            $currentDate = $effectiveStart->copy();
            while ($currentDate->lte($effectiveEnd)) {
                $dateStr = $currentDate->format('Y-m-d');

                // Modified condition to work with both filter types
                if (($filterOption === 'FromToDate' || in_array($currentDate->month, $months)) &&
                    !in_array($dateStr, $processedDates[$employeeId])
                ) {

                    $processedDates[$employeeId][] = $dateStr;

                    // Rest of the existing code remains same
                    switch ($period) {
                        case 'daily':
                            $key = $currentDate->format('Y_m_d');
                            break;
                        case 'monthly':
                            $key = $currentDate->format('Y_m');
                            break;
                        case 'quarterly':
                            $quarter = ceil($currentDate->month / 3);
                            $key = $currentDate->year . '_Q' . $quarter;
                            break;
                        case 'weekly':
                            $weekStart = $currentDate->copy()->startOfWeek()->format('Y_m_d');
                            $weekEnd = $currentDate->copy()->endOfWeek()->format('Y_m_d');
                            $key = $weekStart . '|' . $weekEnd;
                            break;
                    }

                    $columnKeys[$key] = true;

                    if (!isset($grouped[$type])) {
                        $grouped[$type] = ['leave_type' => $type, 'total_leaves' => 0];
                    }
                    if (!isset($grouped[$type][$key])) {
                        $grouped[$type][$key] = 0;
                    }

                    $grouped[$type][$key]++;
                    $grouped[$type]['total_leaves']++;
                }

                $currentDate->addDay();
            }
        }



        // Generate all columns based on period and filter
        $allColumns = [];

        if ($filterOption === 'YearMonth' && !empty($months) && !empty($years)) {
            foreach ($years as $year) {
                foreach ($months as $month) {
                    $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
                    $monthEnd = $monthStart->copy()->endOfMonth();

                    switch ($period) {
                        case 'daily':
                            $current = $monthStart->copy();
                            while ($current->lte($monthEnd)) {
                                $allColumns[] = $current->format('Y_m_d');
                                $current->addDay();
                            }
                            break;

                        case 'weekly':
                            $current = $monthStart->copy()->startOfWeek();
                            while ($current->lte($monthEnd)) {
                                $weekKey = $current->format('Y_m_d') . '|' . $current->copy()->endOfWeek()->format('Y_m_d');
                                $allColumns[] = $weekKey;
                                $current->addWeek();
                            }

                            break;

                        case 'monthly':
                            $allColumns[] = $monthStart->format('Y_m');
                            break;

                        case 'quarterly':
                            $quarter = ceil($month / 3);
                            $key = $year . '_Q' . $quarter;
                            if (!in_array($key, $allColumns)) {
                                $allColumns[] = $key;
                            }
                            break;
                    }
                }
            }
        } else {
            // FromToDate filter case
            $current = $globalStart->copy();

            switch ($period) {
                case 'daily':
                    while ($current->lte($globalEnd)) {
                        $allColumns[] = $current->format('Y_m_d');
                        $current->addDay();
                    }
                    break;

                case 'weekly':
                    $current = $current->startOfWeek();
                    $endOfRange = $globalEnd->copy()->endOfWeek();
                    while ($current->lte($endOfRange)) {
                        $weekKey = $current->format('Y_m_d') . '|' . $current->copy()->endOfWeek()->format('Y_m_d');
                        $allColumns[] = $weekKey;
                        $current->addWeek();
                    }
                    break;

                case 'monthly':
                    $current = $current->startOfMonth();
                    while ($current->lte($globalEnd)) {
                        $allColumns[] = $current->format('Y_m');
                        $current->addMonth();
                    }
                    break;

                case 'quarterly':
                    $current = $current->startOfQuarter();
                    while ($current->lte($globalEnd)) {
                        $quarter = ceil($current->month / 3);
                        $allColumns[] = $current->year . '_Q' . $quarter;
                        $current->addMonths(3)->startOfQuarter();
                    }
                    break;
            }
        }

        // Sort columns based on period
        switch ($period) {
            case 'daily':
                usort($allColumns, function ($a, $b) {
                    return strtotime(str_replace('_', '-', $a)) <=> strtotime(str_replace('_', '-', $b));
                });
                break;

            case 'weekly':
                usort($allColumns, function ($a, $b) {
                    $startA = explode('|', $a)[0];
                    $startB = explode('|', $b)[0];
                    return strtotime(str_replace('_', '-', $startA)) <=> strtotime(str_replace('_', '-', $startB));
                });
                break;

            case 'monthly':
                usort($allColumns, function ($a, $b) {
                    return strtotime(str_replace('_', '-', $a . '_01')) <=> strtotime(str_replace('_', '-', $b . '_01'));
                });
                break;

            case 'quarterly':
                usort($allColumns, function ($a, $b) {
                    [$yearA, $qA] = explode('_Q', $a);
                    [$yearB, $qB] = explode('_Q', $b);
                    return ($yearA * 10 + $qA) <=> ($yearB * 10 + $qB);
                });
                break;
        }

        foreach ($grouped as &$row) {
            foreach ($allColumns as $col) {
                if (!isset($row[$col])) {
                    $row[$col] = 0;
                }
            }

            uksort($row, function ($a, $b) {
                if ($a === 'leave_type') return -1;
                if ($b === 'leave_type') return 1;
                if ($a === 'total_leaves') return 1;
                if ($b === 'total_leaves') return -1;
                return strcmp($a, $b);
            });
        }



        $data = [
            'columns' => array_merge(['Leave Type'], $allColumns, ['Total']),
            'data' => array_values($grouped),
        ];

        return $data;
    }


    private function generatePeriodData($startDate, $endDate, $period, $selectedYears = [], $selectedMonths = [])
    {
        $data = [];

        $startDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate)->endOfDay();



        if ($period === 'monthly') {
            for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
                $data[] = [
                    'day' => $date->day,
                    'date' => $date->toDateString(),
                    'day_name' => $date->format('D'),
                ];
            }
        } elseif ($period === 'weekly') {
            $current = $startDate->copy()->startOfWeek(Carbon::MONDAY);
            $loopUntil = $endDate->copy()->endOfWeek(Carbon::SUNDAY);
            $useFilter = !empty($selectedYears) && !empty($selectedMonths);

            while ($current <= $loopUntil) {
                $weekStart = $current->copy();
                $weekEnd = $current->copy()->endOfWeek(Carbon::SUNDAY);

                if ($weekEnd >= $startDate && $weekStart <= $endDate) {
                    $labelMonth = $this->determineWeekMonth($weekStart, $weekEnd, $startDate, $endDate, $useFilter, $selectedYears, $selectedMonths);

                    if ($labelMonth) {
                        if (!isset($data[$labelMonth])) {
                            $data[$labelMonth] = [];
                        }

                        $daysInRange = $this->getDaysInRange($weekStart, $weekEnd, $startDate, $endDate);
                        if (count($daysInRange) > 0) {
                            $data[$labelMonth][] = [
                                'week' => $weekStart->isoWeek(),
                                'week_start' => $weekStart->format('Y-m-d'),
                                'week_end' => $weekEnd->format('Y-m-d'),
                                'days_in_range' => $daysInRange
                            ];
                        }
                    }
                }
                $current->addWeek();
            }

            // Add empty months if filter is used
            if ($useFilter) {
                $this->addEmptyMonths($data, $selectedYears, $selectedMonths);
            }
        } elseif ($period === 'yearly') {

            $useFilter = !empty($selectedYears) && !empty($selectedMonths);

            if ($useFilter) {
                // YearMonth filter case - use only selected years and months
                foreach ($selectedYears as $year) {
                    foreach ($selectedMonths as $month) {
                        $monthDate = Carbon::create($year, $month, 1);
                        $monthKey = $monthDate->format('M Y'); // "Jan 2025" format
                        $monthEnd = $monthDate->copy()->endOfMonth();

                        // Adjust start/end if they fall within our global range
                        $monthStart = $monthDate->greaterThan($startDate) ? $monthDate : $startDate;
                        $monthEnd = $monthEnd->lessThan($endDate) ? $monthEnd : $endDate;

                        if ($monthStart <= $monthEnd) {
                            $data[$monthKey] = [
                                'label' => $monthKey,
                                'start_date' => $monthStart->format('Y-m-d'),
                                'end_date' => $monthEnd->format('Y-m-d'),
                                'year' => $year,
                                'month' => $month
                            ];
                        }
                    }
                }
            } else {
                // FromToDate filter case - include all months in range
                $current = $startDate->copy()->startOfMonth();
                while ($current <= $endDate) {
                    $monthKey = $current->format('M Y'); // "Jan 2025" format
                    $monthEnd = $current->copy()->endOfMonth();

                    // Adjust start/end if they fall within our global range
                    $monthStart = $current->greaterThan($startDate) ? $current : $startDate;
                    $monthEnd = $monthEnd->lessThan($endDate) ? $monthEnd : $endDate;

                    if ($monthStart <= $monthEnd) {
                        $data[$monthKey] = [
                            'label' => $monthKey,
                            'start_date' => $monthStart->format('Y-m-d'),
                            'end_date' => $monthEnd->format('Y-m-d'),
                            'year' => $current->year,
                            'month' => $current->month
                        ];
                    }
                    $current->addMonth();
                }
            }

            // Sort the data chronologically
            uasort($data, function ($a, $b) {
                $dateA = Carbon::create($a['year'], $a['month'], 1);
                $dateB = Carbon::create($b['year'], $b['month'], 1);
                return $dateA <=> $dateB;
            });
        }

        return $data;
    }

    private function determineWeekMonth($weekStart, $weekEnd, $startDate, $endDate, $useFilter, $selectedYears, $selectedMonths)
    {
        // Find the first day of this week that falls in selected range
        $day = $weekStart->copy();
        while ($day <= $weekEnd) {
            if ($day >= $startDate && $day <= $endDate) {
                if (
                    !$useFilter ||
                    (in_array($day->format('Y'), $selectedYears) &&
                        in_array($day->format('m'), $selectedMonths))
                ) {
                    return $day->format('F Y');
                }
            }
            $day->addDay();
        }
        return null;
    }

    private function getDaysInRange($weekStart, $weekEnd, $startDate, $endDate)
    {
        $days = [];
        $day = $weekStart->copy();
        while ($day <= $weekEnd) {
            if ($day >= $startDate && $day <= $endDate) {
                $days[] = $day->format('Y-m-d');
            }
            $day->addDay();
        }
        return $days;
    }

    private function addEmptyMonths(&$data, $selectedYears, $selectedMonths)
    {
        foreach ($selectedYears as $year) {
            foreach ($selectedMonths as $month) {
                $label = Carbon::createFromDate($year, $month, 1)->format('F Y');
                if (!isset($data[$label])) {
                    $data[$label] = [];
                }
            }
        }
    }
}
