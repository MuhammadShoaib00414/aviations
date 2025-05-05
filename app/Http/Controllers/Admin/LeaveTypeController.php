<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HRM\Leave;
use App\Models\HRM\LeaveType;
use App\Models\HRM\LeaveApproval;
use Illuminate\Http\Request;
use App\Models\HRM\Leave as LocalLeave;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;


class LeaveTypeController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('Leave Type')) {

            //            $leaveTypes = LeaveType::where('created_by', '=', \Auth::user()->id)->get();
            $leaveTypes = LeaveType::all();

            return view('pages.apps.leave-type.index', compact('leaveTypes'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {

        if (\Auth::user()->can('Create Leave Type')) {
            return view('leavetype.create');
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function store(Request $request)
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
        return redirect()->back()->with('success', 'Leave type  successfully created.');
        //        } else {
        //            return redirect()->back()->with('error', __('Permission denied.'));
        //        }
    }



    public function update(Request $request, LeaveType $leaveType)
    {
        //        if (\Auth::user()->can('Edit Leave Type')) {
        if ($leaveType->created_by == \Auth::id()) {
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

            $leaveType->title = $request->title;
            $leaveType->days  = $request->days;
            $leaveType->color       = $request->color;
            $leaveType->save();
            return redirect()->back()->with('success', 'Leave Type successfully updated.');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
        //        } else {
        //            return redirect()->back()->with('error', __('Permission denied.'));
        //        }
    }

    public function destroy($id)
    {

        $leaveType = LeaveType::find($id);
        if (\Auth::user()->can('Delete Leave Type')) {

            $leave     = Leave::where('leave_type_id', $id)->get();
            // dd($leave);
            if (count($leave) == 0) {
                $leaveType->delete();
            } else {
                return redirect()->back()->with('error', 'This leave Type has leave. Please remove the leave from this leave Type.');
            }
            return redirect()->back()->with('success', 'Leave Type successfully deleted.');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    // Profile Leave Request
    public function getLeaveRequest(Request $request)
    {
        $user_id =  $request->staff_id;

        $leaves = LocalLeave::where('employee_id', $user_id)
            ->with(['leaveType'])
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

        $allLeave = $allLeaveQuery->get();

        //        dd($allLeave);

        return DataTables::of($allLeave)

            ->addIndexColumn()
            ->addColumn('employee', function ($row) {
                return \Auth::user()->type != 'employee' ? ($row->employees->name ?? '-') : '-';
            })
            ->addColumn('notes', function ($row) {
                return '<div class="bg-dark bg-opacity-50 text-center text-light rounded w-75px fs-8" data-bs-toggle="modal"
                data-bs-target="#userInfoApprovalDetails" data-leave-id="' . $row->id . '">See Approval</div>';
            })
            ->addColumn('status', function ($row) {
                $leaveApproval = LeaveApproval::where('leave_id', $row->id)->first();
                //                dd($leaveApproval);

                $status = $row->status;

                // Custom override for level 1
                if ($leaveApproval && $leaveApproval->level == 1 && $leaveApproval->status == 'Approved') {
                    $status = 'Pending';
                }

                $class = match ($status) {
                    'Pending' => 'label-warning-ActStaff',
                    'Approved' => 'greenBtn',
                    'Cancelled' => 'bg-dark bg-opacity-50',
                    'Declined' => 'action-btn bg-danger',
                    default => 'bg-secondary'
                };

                if ($row->status === 'review-required') {
                    return '<a data-bs-toggle="modal" data-bs-target="#pendingInfoLeavesDetails"
                                data-leave-id="' . $row->id . '"
                                class="bg-info text-light text-center px-2 rounded text-nowrap"
                                style="padding-top: 0.05rem; padding-bottom:0.05rem">
                                Review Required
                    </a>';
                }

                return '<div class="'.$class.' text-light text-center rounded w-75px" data-bs-toggle="modal"
                data-bs-target="#pendingInfoLeavesDetails" data-leave-id="'.$row->id.'">'.$status.'</div>';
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
                    return '<a href="/uploads/leave-attachment/' . $row->leave_attachment . '" download>
                    <i class="fa fa-download"></i>
                    <img src="/uploads/leave-attachment/' . $row->leave_attachment . '" alt=""
                         style="width: 20px; ">
                </a>';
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
                        $editBtn = '<button type="button" class="editBtn leaveEditBtn rounded-start" data-bs-toggle="modal"
                            data-bs-target="#editPositionModal" data-id="' . $row->id . '">Edit</button>';
                        //                        }

                        //                        if (auth()->user()->can('Delete Leave')) {
                        $deleteBtn = '<button type="button" class="action-btn bg-danger align-items-center deleteBtn leaveDelBtn text-white rounded-end ps-1 pe-2"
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
}
