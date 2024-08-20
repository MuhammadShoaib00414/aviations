<?php

namespace App\Http\Controllers\HRM;

use App\Models\Employee;
use App\Models\HRM\Leave as LocalLeave;
use App\Models\HRM\LeaveType;
use App\Mail\LeaveActionSend;
use App\Models\Position;
use App\Models\LeaveHierarchy;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Imports\EmployeesImport;
use App\Exports\LeaveExport;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\GoogleCalendar\Event as GoogleEvent;
use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use App\Models\HRM\Employee as HRMEmployee;
use App\Models\LeaveApproval;
use App\Models\ReviewRequired;
use App\Models\User;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        if (!\Auth::user()->can('Manage Leave')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $user = \Auth::user();
        $query = LocalLeave::query();
        $from_date = $request->input('from_date');
        $to_date = $request->input('to_date');

        // Apply date filters if provided
        if ($from_date && $to_date) {
            $query->whereBetween('start_date', [$from_date, $to_date]);
        }

        if ($user->type == 'employee') {
            $employee = HRMEmployee::where('user_id', $user->id)->first();
            if ($employee) {
                $query->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
                    ->where('leave_approvals.leave_approved_by', $user->id)
                    ->where('leave_approvals.status', 'pending');
            }
        } else {
            $query->where('created_by', $user->id);
        }

        // Fetch the filtered results
        $leaves = $query->get();

        // Fetch airports, leave types, and initialize other variables
        $airports = \DB::table('airports')->where('handling_airport', 1)->get();
        $leavetypes = LeaveType::get();
        $airportFilter = 0;
        $userId = $user->id;

        return view('pages.apps.hr-module.leave-management.index', compact('leaves', 'airports', 'airportFilter', 'leavetypes', 'from_date', 'to_date', 'userId'));
    }
    public function LeaveApproval()
    {

        if (\Auth::user()->can('Manage Leave')) {
            // if (\Auth::user()->type == 'employee') {
            //     $user     = \Auth::user();
            //     $employee = Employee::where('user_id', '=', $user->id)->first();
            //     $leaves = LocalLeave::where('employee_id', '=', $employee->id)->get();
            // } else {
            //     $leaves = LocalLeave::where('created_by', '=', \Auth::user()->creatorId())->with(['employees', 'leaveType'])->get();
            // }
            $leaves = LocalLeave::with(['approvals', 'employees', 'leaveType'])->get();
            return view('leave.leave-approval', compact('leaves'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    public function LeaveHierarchy()
    {

        // if (\Auth::user()->can('Manage Leave')) {
        //     $leaves = LocalLeave::with(['approvals','employees', 'leaveType'])->get();
        //     return view('leave.leave-hierarchy', compact('leaves'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
        if (\Auth::user()->can('Manage Leave')) {
            if (\Auth::user()->type == 'employee') {
                $user     = \Auth::user();
                $employee = Employee::where('user_id', '=', $user->id)->first();
                $leaves = LocalLeave::where('employee_id', '=', $employee->id)->get();
            } else {
                $leaves = LocalLeave::with(['employees', 'leaveType'])->get();
            }

            return view('leave.leave-hierarchy', compact('leaves'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('Create Leave')) {
            if (Auth::user()->type == 'employee') {
                $employees = Employee::where('user_id', '=', \Auth::user()->id)->first();
            } else {
                $employees = Employee::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id');
            }
            $leavetypes      = LeaveType::get();
            // $leavetypes_days = LeaveType::where('created_by', '=', \Auth::user()->creatorId())->get();

            return view('leave.create', compact('employees', 'leavetypes'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function store(Request $request)
    {
        // dd($request->all());
        if (\Auth::user()->can('Create Leave')) {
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
            // $employee = Employee::where('created_by', '=', \Auth::user()->id)->first();
            $leave_type = LeaveType::find($request->leave_type_id);

            $startDate = new \DateTime($request->start_dates);
            $endDate = new \DateTime($request->end_dates);
            $endDate->add(new \DateInterval('P1D'));
            // $total_leave_days = !empty($startDate->diff($endDate)) ? $startDate->diff($endDate)->days : 0;
            $date = Utility::AnnualLeaveCycle();

            if (\Auth::user()->type == 'employee') {
                // Leave day
                $leaves_used   = LocalLeave::where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Approved')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');

                $leaves_pending  = LocalLeave::where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Pending')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');
            } else {
                // Leave day
                $leaves_used   = LocalLeave::where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Approved')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');

                $leaves_pending  = LocalLeave::where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Pending')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');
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
                $leave    = new LocalLeave();
                if (\Auth::user()->type == "employee") {
                    $leave->employee_id = $request->employee_id;
                } else {
                    $leave->employee_id = $request->employee_id;
                }
                $leave->leave_type_id    = $request->leave_type_id;
                $leave->applied_on       = date('Y-m-d');
                $leave->start_date       = $request->start_dates;
                $leave->end_date         = $request->end_dates;
                $leave->total_leave_days = $total_leave_days;
                $leave->leave_reason     = $request->leave_reason;
                // $leave->remark           = $request->remark;
                $leave->status           = 'Pending';
                $leave->created_by       = \Auth::id();

                // Handle file upload
                if ($request->hasFile('profile')) {
                    $file = $request->file('profile');
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/leave-attachment'), $filename);
                    $leave->leave_attachment = $filename;
                }

                $leave->save();

                $leaveApproved = LeaveHierarchy::where('position_id', $request->designation_id)->first();
                if ($leaveApproved) {
                    $leave_approved_by = Position::where('name', $leaveApproved->leave_approved_by)->first();
                    $final_approver = Position::where('name', $leaveApproved->final_approver)->first();
                    $leave_override = Position::where('name', $leaveApproved->leave_override)->first();

                    // Check if any position is null
                    if (!$leave_approved_by) {
                        return redirect()->back()->with('error', __('Leave approved by position is not found'));
                    }

                    if (!$final_approver) {
                        return redirect()->back()->with('error', __('Final approver position is not found'));
                    }

                    if (!$leave_override) {
                        return redirect()->back()->with('error', __('Leave override position is not found'));
                    }

                    // Fetch employees based on positions
                    $employee1 = HRMEmployee::where('designation_id', $leave_approved_by->id)->first();
                    $employee2 = HRMEmployee::where('designation_id', $final_approver->id)->first();
                    $employee3 = HRMEmployee::where('designation_id', $leave_override->id)->first();

                    // Check if any employee is null
                    if (!$employee1) {
                        return redirect()->back()->with('error', __('No employee found for leave approved by position'));
                    }

                    if (!$employee2) {
                        return redirect()->back()->with('error', __('No employee found for final approver position'));
                    }

                    if (!$employee3) {
                        return redirect()->back()->with('error', __('No employee found for leave override position'));
                    }

                    // Create and save leave approval
                    $leaveApproval = new LeaveApproval([
                        'leave_id' => $leave->id,
                        'leave_approved_by' => $employee1->user_id, // or any other appropriate approver ID
                        'final_approver' => $employee2->user_id, // or any other appropriate approver ID
                        'leave_override' => $employee3->user_id, // or any other appropriate approver ID
                        'status' => 'Pending',
                        'level' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $leaveApproval->save();
                } else {
                    return redirect()->back()->with('error', __('No leave hierarchy is found'));
                }


                // $employee = Employee::with('designation')->find($request->employee_id);
                // if ($employee && $employee->report_id) {
                //     $leave->approvals()->create([
                //         'approver_id' => $employee->report_id,
                //         'level' => 'first',
                //         'status' => 'pending',
                //     ]);
                // }
                // if (!empty($employee->designation)) {
                //     if (!empty($employee->designation->second_approvel)) {
                //         $leave->approvals()->create([
                //             'approver_id' => $employee->designation->second_approvel,
                //             'level' => 'second',
                //             'status' => 'pending',
                //         ]);
                //     }
                //     if (!empty($employee->designation->third_approvel)) {
                //         $leave->approvals()->create([
                //             'approver_id' => $employee->designation->third_approvel,
                //             'level' => 'third',
                //             'status' => 'pending',
                //         ]);
                //     }
                //     if (!empty($employee->designation->fourth_approvel)) {
                //         $leave->approvals()->create([
                //             'approver_id' => $employee->designation->fourth_approvel,
                //             'level' => 'fourth',
                //             'status' => 'pending',
                //         ]);
                //     }
                // }
                // Google celander
                // if ($request->get('synchronize_type')  == 'google_calender') {

                //     $type = 'leave';
                //     $request1 = new GoogleEvent();
                //     $request1->title = !empty(\Auth::user()->getLeaveType($leave->leave_type_id)) ? \Auth::user()->getLeaveType($leave->leave_type_id)->title : '';
                //     $request1->start_date = $request->start_date;
                //     $request1->end_date = $request->end_date;
                //     Utility::addCalendarData($request1, $type);
                // }

                return redirect()->back()->with('success', 'Leave successfully created.');
            } else {
                return redirect()->back()->with('error', 'Leave type ' . $leave_type->title . ' is provide maximum ' . $leave_type->days . "  days please make sure your selected days is under " . $leave_type->days . ' days..');
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    // app/Http/Controllers/LeaveController.php
    public function getLeaveDetails($leaveId)
    {
        // Retrieve all reviews related to the specified leave ID
        $reviews = ReviewRequired::with('user', 'leave')->where('leave_id', $leaveId)->get();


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

            if ($review->status === 'Reject') {
                $status = 'Declined';
            } elseif ($review->status === 'review-required') {
                $status = 'Review Required';
            } else {
                $status = $review->status;
            }

            return [
                'no' => $review->id,
                'pending_with' => $review->user->name,
                'station' => $station,
                'position' => Position::find($approvers->designation_id)->name ?? '-',
                'message' => $review->status_notes ?? '-',
                'leaveType' => $leaveType,
                'notes' => '-' . $review->status  . ' (' . $review->user->name . ', ' . $review->created_at->format('d M y H:i') . ')',
                'reviewed_at' => $review->created_at->format('d M y H:i'),
                'status' => $status,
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
        $leaveInfo =  LocalLeave::withTrashed()->find($leaveId);
        $employee = HrmEmployee::find($leaveInfo->employee_id);

        return response()->json([
            'leaveDetails' => $leaveDetails,
            'user_name' => $employee->name,
            'leave_type' => LeaveType::find($leaveInfo->leave_type_id)->title,
            'start_date' => $leaveInfo->start_date,
            'end_date' => $leaveInfo->end_date,
        ]);
    }


    //     public function getUserLeaveDetailApproval($leaveId)
    //     {
    //         // Retrieve LeaveApproval records where all approvers are not null
    //         $leaveApprovals = LeaveApproval::where('leave_id', $leaveId)
    //             ->whereNotNull('leave_approved_by')
    //             ->whereNotNull('final_approver')
    //             ->whereNotNull('leave_override')
    //             ->get();


    //         if ($leaveApprovals->isEmpty()) {
    //             // Return "No record found" if no approvals have been made
    //             return response()->json([
    //                 'leaveDetails' => [],
    //                 'message' => 'No record found for this leave request.'
    //             ]);
    //         }



    //         // Fetch employee details for approved_by, final_approver, and leave_override
    //         $approverIds = $leaveApprovals->pluck('leave_approved_by')
    //             ->merge($leaveApprovals->pluck('final_approver'))
    //             ->merge($leaveApprovals->pluck('leave_override'))

    //             ->unique()
    //             ->filter(); // Remove null values
    // // dd( $approverIds);
    //         $approvers = HrmEmployee::whereIn('user_id', $approverIds)->get()->keyBy('user_id');

    //         $leaveDetails = [];

    //         foreach ($leaveApprovals as $leaveApproval) {
    //             // Define approver types and their corresponding statuses
    //             $approvalStages = [
    //                 'Approver' => [
    //                     'id' => $leaveApproval->leave_approved_by,
    //                     'status' => $leaveApproval->status,
    //                 ],
    //                 'Final Approver' => [
    //                     'id' => $leaveApproval->final_approver,
    //                     'status' => $leaveApproval->status,
    //                 ],
    //                 'Override Approver' => [
    //                     'id' => $leaveApproval->leave_override,
    //                     'status' => $leaveApproval->status,
    //                 ],
    //             ];

    //             foreach ($approvalStages as $role => $data) {
    //                 if ($data['id'] && isset($approvers[$data['id']])) {
    //                     $employee = $approvers[$data['id']];
    //                     $station = Airport::find(User::find($employee->user_id)->airport_id)->iata_code ?? '-';
    //                     $leaveType = LocalLeave::find($leaveId);
    //                     $leaveStatus = ReviewRequired::where('leave_id', $leaveId)->where('user_id', $data['id'])->first();


    //                     // if ($leaveStatus && $leaveStatus->status === 'Reject') {
    //                     //     $status = 'Declined';
    //                     // } elseif ($leaveStatus && $leaveStatus->status === 'review-required') {
    //                     //     $status = 'Review Required';
    //                     // } else {
    //                     //     $status = 'Pending';
    //                     // }

    //                     $leaveDetails[] = [
    //                         'role' => $role,
    //                         'pending_with' => $employee->name,
    //                         'station' => $station,
    //                         'position' => Position::find($employee->designation_id)->name ?? '-',
    //                         'message' => $leaveType->leave_reason ?? '',
    //                         'leaveType' => LeaveType::find($leaveType->leave_type_id)->title ?? '-',
    //                         'notes' => '-' . $data['status'] . ' (' . $employee->name . ', ' . $leaveApproval->created_at->format('d M y H:i') . ')',
    //                         'reviewed_at' => $leaveApproval->created_at->format('d M y H:i'),
    //                         'status' => $leaveStatus->status ?? 'Pending'
    //                     ];
    //                 }
    //             }
    //         }

    //         // Get the leave information
    //         $leaveInfo = LocalLeave::find($leaveId);
    //         $employee = HrmEmployee::find($leaveInfo->employee_id);

    //         return response()->json([
    //             'leaveDetails' => $leaveDetails,
    //             'user_name' => $employee->name,
    //             'leave_type' => LeaveType::find($leaveInfo->leave_type_id)->title,
    //             'start_date' => $leaveInfo->start_date,
    //             'end_date' => $leaveInfo->end_date,
    //         ]);
    //     }
    public function getUserLeaveDetailApproval($leaveId)
    {
        // Step 1: Retrieve LeaveApproval records where all approvers are not null
        $leaveApprovals = LeaveApproval::where('leave_id', $leaveId)
            ->whereNotNull('leave_approved_by')
            ->whereNotNull('final_approver')
            ->whereNotNull('leave_override')
            ->get();

        // Step 2: Retrieve ReviewRequired records
        $reviewRequiredRecords = ReviewRequired::where('leave_id', $leaveId)->get();

        // Step 3: Extract user IDs from both records and ensure they are unique
        $leaveApprovalIds = $leaveApprovals->pluck('leave_approved_by')
            ->merge($leaveApprovals->pluck('final_approver'))
            ->merge($leaveApprovals->pluck('leave_override'))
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



                    $leaveDetails[] = [
                        'pending_with' => $employee->name,
                        'station' => $station,
                        'position' => Position::find($employee->designation_id)->name ?? '-',
                        'message' => $leaveType->leave_reason ?? '',
                        'leaveType' => LeaveType::find($leaveType->leave_type_id)->title ?? '-',
                        'notes' => '-' . $leaveApproval->status . ' (' . $employee->name . ', ' . $leaveApproval->created_at->format('d M y H:i') . ')',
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

                // If the record does not exist, add it to leaveDetails
                if (!$exists) {
                    $leaveDetails[] = [
                        'pending_with' => $employee->name,
                        'station' => $station,
                        'position' => Position::find($employee->designation_id)->name ?? '-',
                        'message' => $leaveType->leave_reason ?? '',
                        'leaveType' => LeaveType::find($leaveType->leave_type_id)->title ?? '-',
                        'notes' => '-' . $reviewRequired->status . ' (' . $employee->name . ', ' . $reviewRequired->created_at->format('d M y H:i') . ')',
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
        if (\Auth::user()->can('Manage Leave')) {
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
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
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
                $leavetypes      = LeaveType::where('created_by', '=', \Auth::user()->id)->get();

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

        // dd($leave);
        $leave = LocalLeave::find($leave);
        // dd($leave->employee_id);
        if (\Auth::user()->can('Edit Leave')) {
            if ($leave->created_by == Auth::user()->id) {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        // 'employee_id' => 'required',
                        'leave_type_id' => 'required',
                        'start_date' => 'required',
                        'end_date' => 'required',
                        // 'leave_reason' => 'required',
                        // 'remark' => 'required',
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
                    $leaves_used   = LocalLeave::whereNotIn('id', [$leave->id])->where('employee_id', '=', $employee->id)->where('leave_type_id', $leave_type->id)->where('status', 'Approved')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');

                    $leaves_pending  = LocalLeave::whereNotIn('id', [$leave->id])->where('employee_id', '=', $employee->id)->where('leave_type_id', $leave_type->id)->where('status', 'Pending')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');
                } else {
                    // Leave day
                    $leaves_used   = LocalLeave::whereNotIn('id', [$leave->id])->where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Approved')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');

                    $leaves_pending  = LocalLeave::whereNotIn('id', [$leave->id])->where('employee_id', '=', $request->employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Pending')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');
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
                        $leave->employee_id      = $leave->employee_id;
                    }
                    $leave->leave_type_id    = $request->leave_type_id;
                    $leave->start_date       = $request->start_date;
                    $leave->end_date         = $request->end_date;
                    $leave->total_leave_days = $total_leave_days;
                    $leave->leave_reason     = $request->leave_reason;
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

                    if ($existingRecordLeave) {
                        // Update the status to 'Pending' if the leave record exists
                        $existingRecordLeave->status = 'Pending';
                        $existingRecordLeave->save();
                    }

                    if ($existingRecord) {
                        // Update the existing ReviewRequired record
                        $existingRecord->level = 1; // Assuming 'level' needs to be updated
                        $existingRecord->save();

                        // Optionally create a new ReviewRequired record (if needed)
                        $reviewRequired = new ReviewRequired();
                        $reviewRequired->user_id = $existingRecord->user_id; // Use the correct user_id
                        $reviewRequired->leave_id = $existingRecord->leave_id;
                        $reviewRequired->status_notes = $existingRecord->status_notes;
                        $reviewRequired->status = 'Pending';
                        $reviewRequired->level = 1; // Set the level to 1 if required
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

                    return redirect()->back()->with('success', __('Leave successfully updated.'));
                } else {
                    return redirect()->back()->with('error', __('Leave type ' . $leave_type->name . ' is provide maximum ' . $leave_type->days . "  days please make sure your selected days is under " . $leave_type->days . ' days.'));
                }
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    // LeaveController.php
    public function destroy($id)
    {
        $leave = LocalLeave::findOrFail($id);

        if (\Auth::user()->can('Delete Leave')) {
            if ($leave->created_by == \Auth::user()->id) {
                // Update the status of the leave
                $leave->status = 'Cancelled';
                $leave->save();

                $reviewRequired = new ReviewRequired();
                $reviewRequired->user_id = Auth::user()->id;
                $reviewRequired->leave_id = $leave->id;
                $reviewRequired->status_notes = Auth::user()->name . 'Cancelled Leave';
                $reviewRequired->status = 'Cancelled';
                $reviewRequired->employee_id =  Auth::user()->id;
                $reviewRequired->save();


                // Soft delete the leave
                $leave->delete();

                return response()->json(['success' => __('Leave status successfully updated to Cancelled and review status updated.')]);
            } else {
                return response()->json(['error' => __('Permission denied.')], 403);
            }
        } else {
            return response()->json(['error' => __('Permission denied.')], 403);
        }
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

        $employee = Employee::find($leave->employee_id);
        $leavetype = LeaveType::find($leave->leave_type_id);
        // dd($employee);
        return response()->json([
            'employee' => $employee,
            'leavetype' => $leavetype,
            'leave' => $leave,
        ]);
    }


    // public function changeaction(Request $request)
    // {

    //     $leave = LocalLeave::find($request->leave_id);

    //     $leave->status = $request->status;
    //     if ($leave->status == 'Approved') {
    //         $startDate               = new \DateTime($leave->start_date);
    //         $endDate                 = new \DateTime($leave->end_date);
    //         $endDate->add(new \DateInterval('P1D'));
    //         // $total_leave_days        = $startDate->diff($endDate)->days;
    //         $total_leave_days        = !empty($startDate->diff($endDate)) ? $startDate->diff($endDate)->days : 0;
    //         $leave->total_leave_days = $total_leave_days;
    //         $leave->status           = 'Approved';
    //     }

    //     $leave->save();

    //     // twilio
    //     $setting = Utility::settings(\Auth::user()->creatorId());
    //     $emp = Employee::find($leave->employee_id);
    //     if (isset($setting['twilio_leave_approve_notification']) && $setting['twilio_leave_approve_notification'] == 1) {
    //         // $msg = __("Your leave has been") . ' ' . $leave->status . '.';

    //         $uArr = [
    //             'leave_status' => $leave->status,
    //         ];


    //         Utility::send_twilio_msg($emp->phone, 'leave_approve_reject', $uArr);
    //     }

    //     $setings = Utility::settings();

    //     if ($setings['leave_status'] == 1) {
    //         $employee     = Employee::where('id', $leave->employee_id)->where('created_by', '=', \Auth::user()->creatorId())->first();

    //         $uArr = [
    //             'leave_email' => $employee->email,
    //             'leave_status_name' => $employee->name,
    //             'leave_status' => $request->status,
    //             'leave_reason' => $leave->leave_reason,
    //             'leave_start_date' => $leave->start_date,
    //             'leave_end_date' => $leave->end_date,
    //             'total_leave_days' => $leave->total_leave_days,

    //         ];
    //         $resp = Utility::sendEmailTemplate('leave_status', [$employee->email], $uArr);
    //         return redirect()->route('leave.index')->with('success', __('Leave status successfully updated.') . ((!empty($resp) && $resp['is_success'] == false && !empty($resp['error'])) ? '<br> <span class="text-danger">' . $resp['error'] . '</span>' : ''));
    //     }

    //     return redirect()->route('leave.index')->with('success', __('Leave status successfully updated.'));
    // }

    // public function changeAction(Request $request)
    // {
    //     // dd($request->all());
    //     $leave = LocalLeave::find($request->leave_id);
    //     $currentApproval = LeaveApproval::where('leave_id', $request->leave_id)
    //         ->where('leave_approved_by', \Auth::user()->id)
    //         ->first();
    //     $final_approver = LeaveApproval::where('leave_id', $request->leave_id)
    //         ->where('final_approver', \Auth::user()->id)
    //         ->first();
    //     $leave_override = LeaveApproval::where('leave_id', $request->leave_id)
    //         ->where('leave_override', \Auth::user()->id)
    //         ->first();
    //     $leave = LocalLeave::where('id', $request->leave_id)->first();
    //     if ($request->status && $request->status != 'Reject') {
    //         if ($currentApproval) {
    //             $currentApproval->status = $request->status;
    //             $currentApproval->save();
    //             if ($request->status == 'Approved' && $currentApproval) {
    //                 $nextApproval = new LeaveApproval();
    //                 $nextApproval->leave_id = $request->leave_id;
    //                 $nextApproval->final_approver = $currentApproval->final_approver; // Get the final approver's ID
    //                 $nextApproval->status = 'Pending';
    //                 $nextApproval->level = 2;
    //                 $nextApproval->save();
    //             }
    //         } elseif ($final_approver) {
    //             $final_approver->status = $request->status;
    //             $final_approver->save();
    //             if ($request->status == 'Approved' && $final_approver) {
    //                 $nextApproval = new LeaveApproval();
    //                 $nextApproval->leave_id = $request->leave_id;
    //                 $nextApproval->leave_override = $final_approver->leave_override;
    //                 $nextApproval->status = 'Pending';
    //                 $nextApproval->level = 3;
    //                 $nextApproval->save();
    //             }
    //         } elseif ($leave_override) {
    //             $leave_override->status = $request->status;
    //             $leave_override->save();

    //             $leave->status = 'Approved';
    //             $leave->save();
    //         }

    //         $reviewRequired = new ReviewRequired();
    //         $reviewRequired->user_id = Auth::user()->id;
    //         $reviewRequired->leave_id = $request->leave_id;
    //         $reviewRequired->status_notes = $leave->leave_reason;
    //         $reviewRequired->$request->status;
    //         $reviewRequired->save();
    //     }

    //     if ($request->status && $request->status == 'Reject') {
    //         if ($currentApproval) {
    //             $currentApproval->status = $request->status;
    //             $currentApproval->save();
    //             $nextApproval = new LeaveApproval();
    //             $nextApproval->leave_id = $request->leave_id;
    //             $nextApproval->leave_override = $currentApproval->leave_override; // Get the final approver's ID
    //             $nextApproval->level = 3;
    //             $nextApproval->save();
    //         } elseif ($final_approver) {
    //             $final_approver->status = $request->status;
    //             $final_approver->save();
    //             $nextApproval = new LeaveApproval();
    //             $nextApproval->leave_id = $request->leave_id;
    //             $nextApproval->leave_override = $final_approver->leave_override; // Get the final approver's ID
    //             $nextApproval->level = 3;
    //             $nextApproval->save();
    //         } elseif ($leave_override) {
    //             $leave_override->level = 3;
    //             $leave_override->status = $request->status;
    //             $leave_override->save();
    //             $leave->status = 'Reject';
    //             $leave->save();
    //         }
    //         $reviewRequired = new ReviewRequired();
    //         $reviewRequired->user_id = Auth::user()->id;
    //         $reviewRequired->leave_id = $request->leave_id;
    //         $reviewRequired->status_notes = $leave->leave_reason;
    //         $reviewRequired = $request->status;
    //         $reviewRequired->save();
    //     }

    //     if ($request->changeStatus && $request->changeStatus == 'changeStatus') {
    //         $reviewRequired = new ReviewRequired();
    //         $reviewRequired->user_id = Auth::user()->id;
    //         $reviewRequired->leave_id = $request->leave_id;
    //         $reviewRequired->status_notes = $request->remark;
    //         $reviewRequired->save();
    //         if ($currentApproval) {
    //             $currentApproval->level = 1;
    //             $currentApproval->status = 'review-required';
    //             $currentApproval->save();
    //         } elseif ($final_approver) {
    //             $final_approver->level = 2;
    //             $final_approver->status = 'review-required';
    //             $final_approver->save();
    //         } elseif ($leave_override) {
    //             $leave_override->level = 3;
    //             $leave_override->status = 'review-required';
    //             $leave_override->save();
    //         }

    //         $leave->status = 'review-required';
    //         $leave->save();
    //         // $leave->status = 'review-required';
    //         // $leave->save();
    //     }


    //     return redirect()->back()->with('success', __('Leave successfully updated.'));

    // $reviewRequired = new ReviewRequired();
    // $reviewRequired->user_id = Auth::user()->id;
    // $reviewRequired->leave_id = $request->leave_id;
    // $reviewRequired-> = $request->status;
    // $reviewRequired->save();
    // dd($currentApproval, $final_approver, $leave_override);
    // Check the existence of each approver and set the level accordingly
    // if ($request->changeStatus && $request->changeStatus == 'changeStatus') {
    //     $reviewRequired = new ReviewRequired();
    //     $reviewRequired->user_id = Auth::user()->id;
    //     $reviewRequired->leave_id = $request->leave_id;
    //     $reviewRequired->status_notes = $request->remark;

    //     if ($currentApproval) {
    //         $currentApproval->level = 1;
    //         $currentApproval->status = 'review-required';
    //         $currentApproval->save();
    //     } elseif ($final_approver) {
    //         $final_approver->level = 2;
    //         $final_approver->status = 'review-required';
    //         $final_approver->save();
    //     } elseif ($leave_override) {
    //         $leave_override->level = 3;
    //         $leave_override->status = 'review-required';
    //         $leave_override->save();
    //     }

    //     $reviewRequired->save();

    //     $leave->status = 'review-required';
    //     $leave->save();

    //     return redirect()->back()->with('success', __('Leave status successfully updated.'));
    // } elseif ($request->status && $request->status == 'Reject') {
    //     if ($currentApproval) {
    //         $currentApproval->level = 1;
    //         $currentApproval->status = $request->status;
    //         $currentApproval->save();
    //     } elseif ($final_approver) {
    //         $final_approver->level = 2;
    //         $final_approver->status = $request->status;
    //         $final_approver->save();
    //     } elseif ($leave_override) {
    //         $leave_override->level = 3;
    //         $leave_override->status = $request->status;
    //         $leave_override->save();
    //     }

    //     if ($request->status == 'Reject' && $currentApproval) {
    //         $nextApproval = new LeaveApproval();
    //         $nextApproval->leave_id = $request->leave_id;
    //         $nextApproval->leave_override = $currentApproval->leave_override; // Get the final approver's ID
    //         $nextApproval->status =  $request->status;
    //         $nextApproval->level = 3;
    //         $nextApproval->save();
    //     }

    //     if ($leave) {
    //         $leave->status = $request->status;
    //         $leave->save();
    //     }
    //     return redirect()->back()->with('success', __('Leave successfully updated.'));
    // } else if ($request->status == 'Reject' && $leave_override) {
    //     $leave_override->level = 3;
    //     $leave_override->status = $request->status;
    //     $leave_override->save();
    //     if ($leave) {
    //         $leave->status = $request->status;
    //         $leave->save();
    //     }
    //     return redirect()->back()->with('success', __('Leave successfully updated.'));
    // } else {

    //     if ($leave) {
    //         $leave->status = $request->status;
    //         $leave->save();
    //     }
    //     // dd($request->all(), $currentApproval);
    //     if ($currentApproval) {
    //         $currentApproval->status = $request->status;
    //         $currentApproval->save();
    //     }

    //     if ($currentApproval) {
    //         $currentApproval->level = 1;
    //         $currentApproval->status = $request->status;
    //         $currentApproval->save();
    //     } elseif ($final_approver) {
    //         $final_approver->level = 2;
    //         $final_approver->status = $request->status;
    //         $final_approver->save();
    //     } elseif ($leave_override) {
    //         $leave_override->level = 3;
    //         $leave_override->status = $request->status;
    //         $leave_override->save();
    //     }

    //     // Insert a new entry for the second approval if the current status is approved
    //     // Insert a new entry for the second approval only if `leave_override` is not approved
    //     if ($request->status == 'Approved' && !$leave_override) {
    //         $nextApproval = new LeaveApproval();
    //         $nextApproval->leave_id = $request->leave_id;
    //         $nextApproval->leave_approved_by = $currentApproval->final_approver; // Get the final approver's ID
    //         $nextApproval->final_approver = $currentApproval->final_approver; // Get the final approver's ID
    //         $nextApproval->leave_override = $currentApproval->final_approver; // Get the final approver's ID

    //         $nextApproval->status = 'Pending';
    //         $nextApproval->level = 2;
    //         $nextApproval->save();
    //     }
    // return redirect()->back()->with('success', __('Leave successfully updated.'));

    // return redirect()->route('leave.index')->with('success', __('Leave status successfully updated.'));
    // return response()->json(['success' => true, 'message' => 'Leave successfully updated.']);
    // }
    // }



    public function changeAction(Request $request)
    {

        $leave = LocalLeave::find($request->leave_id);

        // Current Approval, Final Approver, and Override checks
        $currentApproval = LeaveApproval::where('leave_id', $request->leave_id)
            ->where('leave_approved_by', \Auth::user()->id)
            ->first();
        $final_approver = LeaveApproval::where('leave_id', $request->leave_id)
            ->where('final_approver', \Auth::user()->id)
            ->first();
        $leave_override = LeaveApproval::where('leave_id', $request->leave_id)
            ->where('leave_override', \Auth::user()->id)
            ->first();

        $getUserid = HRMEmployee::where('id', Auth::user()->id)->first();



        // Handle change status to "review-required"
        if ($request->changeStatus && $request->changeStatus == 'changeStatus') {
            // dd('sa');
            $reviewRequired = new ReviewRequired();
            $reviewRequired->user_id = Auth::user()->id;
            $reviewRequired->leave_id = $request->leave_id;
            $reviewRequired->status = 'review-required';
            $reviewRequired->status_notes = $request->remark;
            $reviewRequired->employee_id = $getUserid->id;
            $reviewRequired->save();

            if ($currentApproval) {
                $currentApproval->level = 1;
                $currentApproval->status = 'review-required';
                $currentApproval->save();
            } elseif ($final_approver) {
                $final_approver->level = 2;
                $final_approver->status = 'review-required';
                $final_approver->save();
            } elseif ($leave_override) {
                $leave_override->level = 3;
                $leave_override->status = 'review-required';
                $leave_override->save();
            }

            $leave->status = 'review-required';
            $leave->save();
            return redirect()->back()->with('success', __('Leave successfully updated.'));
        }
        if ($request->status) {
            // Handle approval or other status changes
            if ($request->status !== 'Rejected') {
                if ($currentApproval) {
                    $currentApproval->status = $request->status;
                    $currentApproval->save();

                    if ($request->status === 'Approved') {
                        $nextApproval = new LeaveApproval();
                        $nextApproval->leave_id = $request->leave_id;
                        $nextApproval->final_approver = $currentApproval->final_approver;
                        $nextApproval->status = 'Pending';
                        $nextApproval->level = 2;
                        $nextApproval->save();
                    }
                    if ($leave->status == 'Approved') {
                        $leave->status = $request->status;
                        $leave->save();
                    }
                } elseif ($final_approver) {
                    $final_approver->status = $request->status;
                    $final_approver->save();

                    if ($request->status === 'Approved') {
                        $nextApproval = new LeaveApproval();
                        $nextApproval->leave_id = $request->leave_id;
                        $nextApproval->leave_override = $final_approver->leave_override;
                        $nextApproval->status = 'Pending';
                        $nextApproval->level = 3;
                        $nextApproval->save();
                    }
                    if ($leave->status == 'Pending') {
                        $leave->status = $request->status;
                        $leave->save();
                    }
                } elseif ($leave_override) {
                    $leave_override->status = $request->status;
                    $leave_override->save();

                    $leave->status = 'Approved';
                    $leave->save();
                }

                $reviewRequired = new ReviewRequired();
                $reviewRequired->user_id = Auth::user()->id;
                $reviewRequired->leave_id = $request->leave_id;
                $reviewRequired->status_notes = $leave->leave_reason;
                $reviewRequired->status = $request->status;
                $reviewRequired->save();
            } else {

                // Handle rejection
                if ($currentApproval) {
                    $currentApproval->status = $request->status;
                    $currentApproval->save();

                    $nextApproval = new LeaveApproval();
                    $nextApproval->leave_id = $request->leave_id;
                    $nextApproval->leave_override = $currentApproval->leave_override;
                    $nextApproval->level = 3;
                    $currentApproval->status = $request->status;
                    $nextApproval->save();

                    $reviewRequired = new ReviewRequired();
                    $reviewRequired->user_id = Auth::user()->id;
                    $reviewRequired->leave_id = $request->leave_id;
                    $reviewRequired->status_notes = $leave->leave_reason;
                    $reviewRequired->status = $request->status;
                    $reviewRequired->save();
                } elseif ($final_approver) {
                    // $leave_id = $request->leave_id;
                    // $user_id = $final_approver->leave_approved_by; // Assuming this is the correct way to get the approver's ID

                    // $firstReview = ReviewRequired::where('leave_id', $leave_id)
                    //                              ->where('user_id', $user_id)
                    //                              ->first();
                    // dd( $firstReview);
                    $final_approver->status = $request->status;
                    $final_approver->save();
                    $leave->status = $request->status;
                    $leave->save();
                    // $firstReview->status =  $request->status;
                    // $firstReview->save();

                    $reviewRequired = new ReviewRequired();
                    $reviewRequired->user_id = Auth::user()->id;
                    $reviewRequired->leave_id = $request->leave_id;
                    $reviewRequired->status_notes = $leave->leave_reason;
                    $reviewRequired->status = $request->status;
                    $reviewRequired->save();
                    // $nextApproval = new LeaveApproval();
                    // $nextApproval->leave_id = $request->leave_id;
                    // $nextApproval->leave_override = $final_approver->leave_override;
                    // $nextApproval->level = 3;
                    // $nextApproval->save();
                } elseif ($leave_override) {
                    $leave_override->level = 3;
                    $leave_override->status = $request->status;
                    $leave_override->save();

                    $leave->status = 'Rejected';
                    $leave->save();
                }
            }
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
            $arr['id']        = $meeting['id'];
            $arr['employee_id']     = $meeting['employee_id'];
            // $arr['leave_type_id']     = date('Y-m-d', strtotime($meeting['start_date']));
        }

        $leaves = LocalLeave::where('created_by', '=', \Auth::user()->creatorId())->get();
        if (\Auth::user()->type == 'employee') {
            $user     = \Auth::user();
            $employee = Employee::where('user_id', '=', $user->id)->first();
            $leaves   = LocalLeave::where('employee_id', '=', $employee->id)->get();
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
            $arrayJson =  Utility::getCalendarData($type);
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
        // dd(Auth::user()->id);
        if (!\Auth::user()->can('Manage Leave')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $user = \Auth::user();
        $query = LocalLeave::query();
        $from_date = $request->input('from_date');
        $to_date = $request->input('to_date');

        // Query to fetch all leave requests
        // $allLeaveQuery = LocalLeave::query()->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id');
        // $allLeave = $allLeaveQuery->get();
        $allLeaveQuery = LocalLeave::query()
            ->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
            ->select('hrm_leaves.*')
            ->distinct()
            ->where(function ($query) {
                $query->where('leave_approvals.leave_approved_by', Auth::user()->id)
                    ->orWhere('leave_approvals.final_approver', Auth::user()->id)
                    ->orWhere('leave_approvals.leave_override', Auth::user()->id);
            })
            ->withTrashed();

        $allLeave = $allLeaveQuery->get();

        // dd(Auth::user()->id,$allLeave);
        // void leave
        // $voidLeave = LocalLeave::where('created_by', Auth::id())
        //     ->whereNotNull('deleted_at')
        //     ->withTrashed()
        //     ->get();
        $allLeaveQuerydata = LocalLeave::query()
            ->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
            ->select('hrm_leaves.*') // Selecting all columns from hrm_leaves
            ->distinct('hrm_leaves.id') // Ensuring distinct leave_id
            ->whereNotNull('hrm_leaves.deleted_at')
            ->withTrashed();
        $voidLeave = $allLeaveQuerydata->get();


        $allLeaveQueryInline = LocalLeave::query()->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
            ->where('leave_approvals.status', 'Pending')
            ->where('leave_approvals.level', 1)
            ->where('leave_approvals.final_approver', $user->id);
        $allLeaveInline = $allLeaveQueryInline->get();

        // $declinedLeaveQuery = LocalLeave::query()->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
        //     ->where('leave_approvals.status', 'Reject')
        //     ->where('leave_approvals.level', 1)
        //     ->where('leave_approvals.final_approver', $user->id);

        $declinedLeaveQuery = LocalLeave::query()->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
            ->where('leave_approvals.status', 'Reject')
            // ->where('leave_approvals.level', 1)
            ->distinct('hrm_leaves.id') // Ensuring distinct leave_id
            ->where('leave_approvals.final_approver', $user->id);


        $declinedLeave = $allLeaveQueryInline->get();
        // dd( $declinedLeave);

        // $allApprovedLeaveQuery = LocalLeave::query()
        //     ->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
        //     ->where(function ($query) {
        //         $userId = Auth::user()->id;

        //         // Condition for first approver: Show only pending leaves
        //         $query->where(function ($q) use ($userId) {
        //             $q->where('leave_approvals.leave_approved_by', $userId)
        //                 ->where('leave_approvals.status', 'Pending');
        //         })
        //             // Condition for approved leaves based on user role (first, final, or override)
        //             ->orWhere(function ($q) use ($userId) {
        //                 $q->where('leave_approvals.leave_approved_by', $userId)
        //                     ->orWhere('leave_approvals.final_approver', $userId)
        //                     ->orWhere('leave_approvals.leave_override', $userId)
        //                     ->where('hrm_leaves.status', 'Approved');
        //             });
        //     })
        //     ->distinct('hrm_leaves.id')
        //     ->select(
        //         'hrm_leaves.*',
        //         'leave_approvals.status as approval_status',
        //         'leave_approvals.level',
        //         'leave_approvals.leave_approved_by',
        //         'leave_approvals.final_approver',
        //         'leave_approvals.leave_override'
        //     );
        $leaveId = LocalLeave::pluck('id');
        $allApprovedLeave = ReviewRequired::with('user', 'leave')
            ->whereIn('leave_id', $leaveId)
            ->get()
            ->unique('leave_id');
        // $allApprovedLeave = $allApprovedLeaveQuery->get();

        // dd($allApprovedLeave);

        $allLeaveOverrideQuery = LocalLeave::query()
            ->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
            ->select('hrm_leaves.*', 'leave_approvals.level') // Selecting all columns from hrm_leaves and level from leave_approvals
            ->where('hrm_leaves.status', 'Approved')
            ->where('leave_approvals.level', 3)
            ->where(function ($query) {
                $userId = Auth::user()->id;
                $query->where('leave_approvals.leave_approved_by', $userId)
                    ->orWhere('leave_approvals.final_approver', $userId)
                    ->orWhere('leave_approvals.leave_override', $userId);
            })
            ->distinct() // Ensuring distinct leave records
            ->withTrashed();

        $allLeaveOverride = $allLeaveOverrideQuery->get();

        // dd($allLeaveOverride);
        // $allLeaveDeclinedQuery = LocalLeave::query()
        //     ->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
        //     ->select('hrm_leaves.*', 'leave_approvals.level', 'leave_approvals.leave_approved_by', 'leave_approvals.final_approver', 'leave_approvals.leave_override') // Selecting all columns from hrm_leaves
        //     ->distinct('hrm_leaves.id') // Ensuring distinct leave_id
        //     ->where('hrm_leaves.status', 'Reject');
        $leaveId = LocalLeave::pluck('id');
        $allLeaveDeclinedQuery = ReviewRequired::with('user', 'leave')->whereIn('leave_id', $leaveId);

        $allLeaveDeclined = $allLeaveDeclinedQuery->get();
        // dd($allLeaveDeclined);
        // Apply date filters if provided
        if ($from_date && $to_date) {
            $query->whereBetween('start_date', [$from_date, $to_date]);
        }
        // dd($user->type);
        // if ($user->type == 'employee' || $user->type == 'company') {
        //     $employee = HRMEmployee::where('user_id', $user->id)->first();
        //     // dd($user->id);
        //     if ($employee) {
        //         $query = LocalLeave::query();
        //         $query->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
        //             ->where('leave_approvals.final_approver', $user->id)
        //             ->where('leave_approvals.status', 'Approved')
        //             ->orwhere('leave_approvals.status', 'Pending')
        //             // ->where('leave_approvals.level', '1')
        //             ->distinct('hrm_leaves.id')
        //             ->select('hrm_leaves.*',  'leave_approvals.status', 'leave_approvals.level', 'leave_approvals.leave_approved_by', 'leave_approvals.final_approver', 'leave_approvals.leave_override'); // Select specific columns if needed
        //     }
        // } else {
        //     $query->where('status', 'Pending');
        //     $query->where('created_by', $user->id);
        // }

        //pending leave show
        // $query = LocalLeave::query();
        // $currentApproval = LeaveApproval::where('leave_approved_by', \Auth::user()->id)->first();
        // $final_approver = LeaveApproval::where('final_approver', \Auth::user()->id)->first();
        // $leave_override = LeaveApproval::where('leave_override', \Auth::user()->id)->first();

        // if ($currentApproval) {
        //     // For first approver: Show only pending leaves
        //     $query->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
        //         ->where('leave_approvals.leave_approved_by', \Auth::user()->id)
        //         ->where('leave_approvals.status', 'Pending')
        //         ->distinct('hrm_leaves.id')
        //         ->select('hrm_leaves.*', 'leave_approvals.status', 'leave_approvals.level', 'leave_approvals.leave_approved_by', 'leave_approvals.final_approver', 'leave_approvals.leave_override');
        // } elseif ($final_approver) {
        //     // For final approver: Show only approved leaves
        //     $query->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
        //         // ->where('leave_approvals.final_approver', \Auth::user()->id)
        //         ->where('leave_approvals.status', 'Approved')
        //         ->distinct('hrm_leaves.id')
        //         ->select('hrm_leaves.*', 'leave_approvals.status', 'leave_approvals.level', 'leave_approvals.leave_approved_by', 'leave_approvals.final_approver', 'leave_approvals.leave_override');
        // } elseif ($leave_override) {
        //     // For leave override approver: Show only leaves overridden by this user
        //     $query->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
        //         ->where('leave_approvals.leave_override', \Auth::user()->id)
        //         ->where('leave_approvals.status', 'Pending')
        //         ->distinct('hrm_leaves.id')

        //         ->select('hrm_leaves.*', 'leave_approvals.status', 'leave_approvals.level', 'leave_approvals.leave_approved_by', 'leave_approvals.final_approver', 'leave_approvals.leave_override');
        // }
        // $query = LocalLeave::query();

        // // Check for the current user's role in the approval process
        // $currentApproval = LeaveApproval::where('leave_approved_by', \Auth::user()->id)->exists();
        // $final_approver = LeaveApproval::where('final_approver', \Auth::user()->id)->exists();
        // $leave_override = LeaveApproval::where('leave_override', \Auth::user()->id)->exists();

        // if ($currentApproval) {
        //     // First Approval: Show all pending leave requests
        //     $query->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
        //         ->where('leave_approvals.leave_approved_by', \Auth::user()->id)
        //         ->where('leave_approvals.status', 'Pending')
        //         ->distinct('hrm_leaves.id')
        //         ->select('hrm_leaves.*', 'leave_approvals.status', 'leave_approvals.level');
        // } elseif ($final_approver) {
        //     // Final Approval: Show leaves approved by first approver and pending final approval
        //     $query->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
        //         ->where('leave_approvals.final_approver', \Auth::user()->id)
        //         // ->where('leave_approvals.status', 'Pending')
        //         ->where(function ($query) {
        //             $query->where('leave_approvals.level', 1)
        //                 ->where('leave_approvals.status', 'Approved');
        //         })
        //         ->distinct('hrm_leaves.id')
        //         ->select('hrm_leaves.*', 'leave_approvals.status', 'leave_approvals.level');
        // } elseif ($leave_override) {
        //     // Second Approval: Show leaves that are pending second approval, but not already approved by second approver
        //     $query->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
        //         ->where('leave_approvals.leave_override', \Auth::user()->id)
        //         // ->where('leave_approvals.status', 'Pending')
        //         ->where(function ($query) {
        //             $query->where('leave_approvals.status', 'Pending')
        //                 ->where('leave_approvals.status', 'Pending')
        //                 ->orwhere('leave_approvals.status', 'Approved');

        //         })
        //         ->distinct('hrm_leaves.id')
        //         ->select('hrm_leaves.*', 'leave_approvals.status', 'leave_approvals.level');
        // } else {
        //     // Other Cases: No leaves should be displayed if all approvals have been granted
        //     $query->whereDoesntHave('leave_approvals', function ($query) {
        //         $query->where('leave_approvals.status', 'Approved');
        //     });
        // }

        // $leaves = $query->get();

        $leaves = LocalLeave::get();
        // $allPendingLeave = ReviewRequired::with('user', 'leave')->whereIn('leave_id', $leaveId);

        // Fetch the filtered results
        // $leaves = $allPendingLeave->get();
        // dd($leaves);

        // Fetch airports, leave types, and initialize other variables
        $airports = \DB::table('airports')->where('handling_airport', 1)->get();
        $leavetypes = LeaveType::get();
        $airportFilter = 0;
        $userId = $user->id;

        return view('pages.apps.hr-module.leave-management.management-leave-request', compact('leaves', 'airports', 'airportFilter', 'leavetypes', 'from_date', 'to_date', 'userId', 'allLeave', 'allLeaveInline', 'voidLeave', 'allApprovedLeave', 'declinedLeave', 'allLeaveOverride', 'allLeaveDeclined'));
    }
}
