<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\HRM\Leave;
use App\Models\HRM\LeaveType;
use App\Models\HRM\LeaveApproval;
use Illuminate\Http\Request;
use App\Models\HRM\Leave as LocalLeave;
use App\Models\Employee;
use App\Models\ClientConfiguration;
use App\Models\PublicHoliday;
use App\Models\EmployeeOffDay;
use App\Models\Module;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;


class LeaveTypeController extends Controller
{
    public function index(Request $request)
    {
        if (\Auth::user()->can('Leave Type View')) {

            //            $leaveTypes = LeaveType::where('created_by', '=', \Auth::user()->id)->get();
            $leaveTypes = LeaveType::orderBy('title', 'asc')->get();

            $module = Module::where('name', 'Leave Type')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path(),
            ]);

            return view('pages.apps.leave-type.index', compact('leaveTypes'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {

        if (\Auth::user()->can('Leave Type Create')) {
            return view('leavetype.create');
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function storeLeaveType(Request $request)
    {

        //        if (\Auth::user()->can('Create Leave Type')) {

        $validator = \Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'days' => 'required|gt:0',
                'color' => 'required'
            ]
        );

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        $leaveType             = new LeaveType();
        $leaveType->title      = $request->title;
        $leaveType->days       = $request->days;
        $leaveType->color       = $request->color;
        $leaveType->created_by = \Auth::id();
        $leaveType->save();

        // Save User Activity Here

        $CreatedValue = [
            ['key' => 'Title', 'value' => ucwords($request->title)],
            ['key' => 'Days', 'value' => $request->days . ' Days'],
            ['key' => 'Color', 'value' => $request->color],
        ];

        $module = Module::where('name', 'Leave Type')->first();



        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' => ucwords($request->title)
            ]
        );

        return redirect()->back()->with('success', 'Leave type created.');
        //        } else {
        //            return redirect()->back()->with('error', __('Permission denied.'));
        //        }
    }



    public function updateLeaveType(Request $request, $id)
    {


        $validator = \Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'days' => 'required',
                'color' => 'required'
            ]
        );

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        $leaveType = LeaveType::find($id);


        // Save User Activity Here

        $oldValues = [
            'Title' => ucwords($leaveType->title),
            'Days' => $leaveType->days . ' Days',
            'Color' => $leaveType->color,
        ];

        $newValues = [
            'Title' => ucwords($request->title),
            'Days' => $request->days . ' Days',
            'Color' => $request->color,
        ];

        $changedValues = [];

        foreach ($newValues as $key => $newValue) {
            if ($oldValues[$key] != $newValue) {
                $changedValues[] = [
                    'key' => $key,
                    'old_value' => $oldValues[$key],
                    'new_value' => $newValue
                ];
            }
        }

        if (!empty($changedValues)) {
            $module = Module::where('name', 'Leave Type')->first();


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

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'createdValue' =>  $previousValues,
                    'updatedValue' =>   $updatedValues,
                    'name' => ucwords($request->title)
                ]
            );
        }


        $leaveType->title = $request->title;
        $leaveType->days  = $request->days;
        $leaveType->color       = $request->color;
        $leaveType->created_by = \Auth::id();
        $leaveType->save();
        return redirect()->back()->with('success', 'Leave Type updated.');
    }

    public function deleteLeaveType($id)
    {

        $leaveType = LeaveType::find($id);
        $leave  = Leave::where('leave_type_id', $id)->get();
        if (count($leave) == 0) {

            // Save User Activity Here

            $module = Module::where('name', 'Leave Type')->first();

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Deleted',
                    'name' => ucwords($leaveType->title)
                ]
            );

            $leaveType->delete();
        } else {
            return redirect()->back()->with('error', 'This leave Type has leave. Please remove the leave from this leave Type.');
        }
        return redirect()->back()->with('success', 'Leave Type deleted.');
    }

    // Profile Leave Request
    public function getLeaveRequest(Request $request)
    {
        $user_id =  $request->staff_id;

        $leaves = LocalLeave::where('employee_id', $user_id)
            ->with('leaveType')
            ->orderBy('id', 'desc')
            ->get();



        return DataTables::of($leaves)
            ->addIndexColumn()
            ->addColumn('year', function ($row) {
                return \Carbon\Carbon::parse($row->created_at)->format('Y');
            })
            ->addColumn('entitlement', function ($row) {
                return $row->leaveType->days ?? '-';
            })
            ->addColumn('leave_type', function ($row) {
                return $row->leaveType->title ?? '-';
            })
            ->addColumn('pending', function ($row) {
                return $row->status == 'Approved' ? 0 : $row->total_leave_days;
            })
            ->addColumn('used', function ($row) {
                return $row->status == 'Approved' ? $row->total_leave_days : 0;
            })
            ->addColumn('balance', function ($row) {
                return $row->status == 'Approved'
                    ? ($row->leaveType->days - $row->total_leave_days)
                    : $row->leaveType->days;
            })
            ->addColumn('leave_reason', function ($row) {
                return $row->leave_reason ?? '-';
            })
            ->rawColumns(['leave_reason'])
            ->make(true);
    }

    // Profile Leave Information
    public function getMyInformationData(Request $request)
    {
        //        dd($request->all());

        $user_id =  $request->staff_id;

        $allLeaveQuery = LocalLeave::query()
            ->leftJoin('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
            ->where('hrm_leaves.employee_id', $user_id)
            ->select('hrm_leaves.*')
            ->selectSub(
                function ($query) {
                    $query->from('leave_approvals')
                        ->whereColumn('leave_approvals.leave_id', 'hrm_leaves.id')
                        ->orderByDesc('leave_approvals.id') // Assuming 'id' is auto-incremented and higher means latest
                        ->limit(1)
                        ->select('leave_approvals.leave_approved_by');
                },
                'leave_approved_by'
            )
            ->withTrashed();


        $allLeave = $allLeaveQuery->orderBy('hrm_leaves.id', 'desc')->get();



        return DataTables::of($allLeave)

            ->addIndexColumn()
            ->addColumn('employee', function ($row) {
                return \Auth::user()->type != 'employee' ? ($row->employees->name ?? '-') : '-';
            })
            ->addColumn('notes', function ($row) {
                return '<div class="seeApproval text-center text-light rounded w-75px fs-8 cursor-pointer" data-bs-toggle="modal"
                data-bs-target="#userInfoApprovalDetails" data-leave-id="' . $row->id . '">See Approval</div>';
            })
            ->addColumn('status', function ($row) {
                $leaveApproval = LeaveApproval::where('leave_id', $row->id)->first();
                //                                dd($leaveApproval);

                $status = $row->status;

                // Custom override for level 1
//                if (
//                    (int) $leaveApproval->leave_approved_by === (int) $leaveApproval->final_approver  // dono same ho
//                ) {
//                    $status = 'Approved';
//                } elseif ($leaveApproval && $leaveApproval->level == 1 && $leaveApproval->status == 'Approved' && $leaveApproval->final_approver != null) {
//                    $status = 'Pending';
//                }

                if (
                    $leaveApproval->status === 'Approved'
                    && (int) $leaveApproval->leave_approved_by === (int) $leaveApproval->final_approver
                ) {
                    // ✅ Final approver approve kar chuka
                    $status = 'Approved';

                } elseif (
                    $leaveApproval->status === 'Approved'
                    && (int) $leaveApproval->level === 1
                    && !empty($leaveApproval->final_approver)
                ) {
                    // ✅ Level 1 approve hua hai, final approver abhi pending hai
                    $status = 'Pending';
                }



                $class = match ($status) {
                    'Pending' => 'editBtn',
                    'Approved' => 'greenBtn',
                    'Cancelled' => 'bg-danger',
                    'Declined' => 'deleteBtn',
                    default => 'bg-secondary'
                };

                if ($row->status === 'review-required') {
                    return '<a data-bs-toggle="modal" data-bs-target="#pendingInfoLeavesDetails"
                                data-leave-id="' . $row->id . '"
                                class="bg-info text-light text-center px-2 rounded text-nowrap cursor-pointer"
                                style="padding-top: 0.05rem; padding-bottom:0.05rem">
                                Review Required
                    </a>';
                }

                return '<div class="' . $class . ' text-light text-center rounded w-75px h-15px pb-5" data-bs-toggle="modal"
                data-bs-target="#pendingInfoLeavesDetails" data-leave-id="' . $row->id . '">' . $status . '</div>';
            })

            ->addColumn('leave_type', function ($row) {
                return $row->leaveType->title ?? '-';
            })
            ->addColumn('total_days', function ($row) {
                return $row->total_leave_days ?? '-';
            })
            ->addColumn('applied_on', function ($row) {
                return \Auth::user()->dateFormat($row->applied_on);
            })
            ->addColumn('start_date', function ($row) {
                return \Auth::user()->dateFormat($row->start_date);
            })
            ->addColumn('end_date', function ($row) {
                return \Auth::user()->dateFormat($row->end_date);
            })

            ->addColumn('document', function ($row) {
                if ($row->leave_attachment) {
                    $fileUrl = '/uploads/leave-attachment/' . $row->leave_attachment;

                    return '
                    <a href="' . $fileUrl . '" download title="Download">
                        <i class="fa fa-download" style="margin-right: 5px;"></i>
                    </a>
                    <button class="viewDocumentBtn border-0 bg-transparent" data-name="' . $row->employees?->name . '" data-url="' . $row->leave_attachment . '"  title="View">
                        <i class="fa fa-eye"></i>
                    </button>';
                }

                return '<span>N/A</span>';
            })

            ->addColumn('leave_reason', function ($row) {
                return $row->leave_reason ?? '-';
            })
            ->addColumn('last_update', function ($row) {
                return \Auth::user()->dateFormat($row->updated_at);
            })
            ->addColumn('action', function ($row) {
                if ($row->status == 'Pending' || $row->status == 'review-required') {
                    $editBtn = '';
                    $deleteBtn = '';

                    if ($row->status != 'Approved') {
                        //                        if (auth()->user()->can('Edit Leave')) {
                        $editBtn = '<button type="button" class="editBtn leaveEditBtn w-55px text-center rounded-start" data-bs-toggle="modal"
                            data-bs-target="#editPositionModal" data-id="' . $row->id . '">Edit</button>';
                        //                        }

                        //                        if (auth()->user()->can('Delete Leave')) {
                        $deleteBtn = '<button type="button" class="action-btn deleteBtn align-items-center deleteBtn leaveDelBtn text-white w-55px text-center rounded-end ps-2"
                             data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-form-id="' . $row->id . '">Cancel</button>';
                        //                        }
                    }

                    return '<div class="btn-group btn-group-sx">' . $editBtn . $deleteBtn . '</div>';
                }

                return '';
            })

            ->rawColumns(['notes', 'status', 'document', 'action'])
            ->make(true);
    }

    // Calculate Total Days

    public function calculateTotalDays(Request $request)
    {
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);

        $user = Auth::user()->id;
        $staff_id = $request->staff_id;

        if ($staff_id) {
            $employeeId = $request->staff_id;
        } else {
            $employee = Employee::where('user_id', $user)->select('id')->first();
            $employeeId = $employee->id;
        }


        $employee = Employee::where('id', $employeeId)->select('user_id')->first();
        $user_id = $employee->user_id;
        $totalDays = 0;
        $clientConfig = ClientConfiguration::first();
        $leaveType = strtolower($clientConfig->leave_type);

        if ($leaveType === 'calendar_days') {
            $totalDays = $start->diffInDays($end) + 1;
        } elseif ($leaveType === 'working_days') {
            // Get Public Holidays
            $publicHolidays = PublicHoliday::where('user_id', $user_id)
                ->whereBetween('date', [$start, $end])
                ->get(['date'])
                ->map(fn($holiday) => Carbon::parse($holiday->date)->toDateString())
                ->toArray();

            // Get employee's weekly off days
            $employeeOff = EmployeeOffDay::where('employee_id', $employeeId)->first();
            $offDays = [];
            if ($employeeOff) {
                $offDays = is_array($employeeOff->off_days)
                    ? $employeeOff->off_days
                    : json_decode($employeeOff->off_days, true);
            }

            // Loop through date range and count valid working days
            $totalDays = 0;
            $current = $start->copy();


            // Make sure to include the end date in the calculation
            while ($current->lte($end)) {
                $isHoliday = in_array($current->toDateString(), $publicHolidays);
                $isOffDay = in_array($current->format('l'), $offDays);

                if (!$isHoliday && !$isOffDay) {
                    $totalDays++;
                }

                $current->addDay();
            }
        }

        return response()->json(['total_days' => $totalDays]);
    }
}
