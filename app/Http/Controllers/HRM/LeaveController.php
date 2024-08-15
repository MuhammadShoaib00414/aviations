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
use App\Models\HRM\Employee as HRMEmployee;
use App\Models\LeaveApproval;
use App\Models\ReviewRequired;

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
        $leave = ReviewRequired::with('user', 'leave')->where('leave_id', $leaveId)->get();

        // Map through each review to format the leave details
        $leaveDetails = $leave->map(function ($review) {
            return [
                'no' => $review->id,
                'pending_with' => $review->user->name,
                'message' => $review->status_notes,
                'notes' => '- Review Required'  . ' (' . $review->user->name . ', ' . $review->created_at->format('d M y H:i') . ')',
                'reviewed_at' => $review->created_at->format('d M y H:i'),
                'status' => 'review-required',
            ];
        });

        // Get the leave information and leave type
        $leaveInfo = LocalLeave::find($leaveId);
        $leaveType = LeaveType::find($leaveInfo->leave_type_id)->title;

        // Return the leave details along with other relevant information
        return response()->json([
            'leaveDetails' => $leaveDetails, // This contains multiple records if they exist
            'user_name' => Auth::user()->name,
            'leave_type' => $leaveType,
            'start_date' => $leaveInfo->start_date,
            'end_date' => $leaveInfo->end_date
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
                $leave->status = 'Cancelled';
                $leave->save();
                $leave->delete();  // Soft delete or if using a soft delete, you can just set the status

                return response()->json(['success' => __('Leave status successfully updated to Cancelled.')]);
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

    public function changeAction(Request $request)
    {
        // dd($request->all());
        $leave = LocalLeave::find($request->leave_id);
        $currentApproval = LeaveApproval::where('leave_id', $request->leave_id)
            ->where('leave_approved_by', \Auth::user()->id)
            ->first();
        $final_approver = LeaveApproval::where('leave_id', $request->leave_id)
            ->where('final_approver', \Auth::user()->id)
            ->first();
        $leave_override = LeaveApproval::where('leave_id', $request->leave_id)
            ->where('leave_override', \Auth::user()->id)
            ->first();

        $reviewRequired = new ReviewRequired();
        $reviewRequired->user_id = Auth::user()->id;
        $reviewRequired->leave_id = $request->leave_id;
        $reviewRequired->status_notes = $request->status;
        $reviewRequired->save();
        // dd($currentApproval, $final_approver, $leave_override);
        // Check the existence of each approver and set the level accordingly
        if ($request->changeStatus && $request->changeStatus == 'changeStatus') {
            $reviewRequired = new ReviewRequired();
            $reviewRequired->user_id = Auth::user()->id;
            $reviewRequired->leave_id = $request->leave_id;
            $reviewRequired->status_notes = $request->remark;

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

            $reviewRequired->save();

            $leave->status = 'review-required';
            $leave->save();

            return redirect()->back()->with('success', __('Leave status successfully updated.'));
        } elseif ($request->status && $request->status == 'Reject') {
            if ($currentApproval) {
                $currentApproval->level = 1;
                $currentApproval->status = $request->status;
                $currentApproval->save();
            } elseif ($final_approver) {
                $final_approver->level = 2;
                $final_approver->status = $request->status;
                $final_approver->save();
            } elseif ($leave_override) {
                $leave_override->level = 3;
                $leave_override->status = $request->status;
                $leave_override->save();
            }

            if ($request->status == 'Reject' && $currentApproval) {
                $nextApproval = new LeaveApproval();
                $nextApproval->leave_id = $request->leave_id;
                $nextApproval->leave_override = $currentApproval->leave_override; // Get the final approver's ID
                $nextApproval->status =  $request->status;
                $nextApproval->level = 3;
                $nextApproval->save();
            }

            if ($leave) {
                $leave->status = $request->status;
                $leave->save();
            }
            return redirect()->back()->with('success', __('Leave successfully updated.'));
        } else if ($request->status == 'Reject' && $leave_override) {
            $leave_override->level = 3;
            $leave_override->status = $request->status;
            $leave_override->save();
            if ($leave) {
                $leave->status = $request->status;
                $leave->save();
            }
            return redirect()->back()->with('success', __('Leave successfully updated.'));
        } else {

            if ($leave) {
                $leave->status = $request->status;
                $leave->save();
            }
            // dd($request->all(), $currentApproval);
            if ($currentApproval) {
                $currentApproval->status = $request->status;
                $currentApproval->save();
            }

            if ($currentApproval) {
                $currentApproval->level = 1;
                $currentApproval->status = $request->status;
                $currentApproval->save();
            } elseif ($final_approver) {
                $final_approver->level = 2;
                $final_approver->status = $request->status;
                $final_approver->save();
            } elseif ($leave_override) {
                $leave_override->level = 3;
                $leave_override->status = $request->status;
                $leave_override->save();
            }

            // Insert a new entry for the second approval if the current status is approved
            // Insert a new entry for the second approval only if `leave_override` is not approved
            if ($request->status == 'Approved' && !$leave_override) {
                $nextApproval = new LeaveApproval();
                $nextApproval->leave_id = $request->leave_id;
                $nextApproval->leave_approved_by = $currentApproval->final_approver; // Get the final approver's ID
                $nextApproval->final_approver = $currentApproval->final_approver; // Get the final approver's ID
                $nextApproval->leave_override = $currentApproval->final_approver; // Get the final approver's ID

                $nextApproval->status = 'Pending';
                $nextApproval->level = 2;
                $nextApproval->save();
            }
            return redirect()->back()->with('success', __('Leave successfully updated.'));

            // return redirect()->route('leave.index')->with('success', __('Leave status successfully updated.'));
            // return response()->json(['success' => true, 'message' => 'Leave successfully updated.']);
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
            ->select('hrm_leaves.*') // Selecting all columns from hrm_leaves
            ->distinct() // Ensuring distinct leave_id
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

        $allApprovedLeaveQuery = LocalLeave::query()
            ->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
            ->select('hrm_leaves.*') // Selecting all columns from hrm_leaves
            ->where(function ($query) {
                $userId = Auth::user()->id;
                $query->where('leave_approvals.leave_approved_by', $userId)
                    ->orWhere('leave_approvals.final_approver', $userId)
                    ->orWhere('leave_approvals.leave_override', $userId);
            })
            ->where('hrm_leaves.status', 'Approved')
            ->distinct() // Ensuring distinct leave records
            ->withTrashed();

        $allApprovedLeave = $allApprovedLeaveQuery->get();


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
        $allLeaveDeclinedQuery = LocalLeave::query()
            ->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
            ->select('hrm_leaves.*', 'leave_approvals.level', 'leave_approvals.leave_approved_by', 'leave_approvals.final_approver', 'leave_approvals.leave_override') // Selecting all columns from hrm_leaves
            ->distinct('hrm_leaves.id') // Ensuring distinct leave_id
            ->where('hrm_leaves.status', 'Reject');

        $allLeaveDeclined = $allLeaveDeclinedQuery->get();
        // dd($allLeaveDeclined);
        // Apply date filters if provided
        if ($from_date && $to_date) {
            $query->whereBetween('start_date', [$from_date, $to_date]);
        }
        // dd($user->type);
        if ($user->type == 'employee' || $user->type == 'company') {
            $employee = HRMEmployee::where('user_id', $user->id)->first();
            // dd($user->id);
            if ($employee) {
                $query->join('leave_approvals', 'hrm_leaves.id', '=', 'leave_approvals.leave_id')
                    ->where('leave_approvals.leave_approved_by', $user->id)
                    ->orwhere('leave_approvals.leave_override', $user->id)
                    ->where('leave_approvals.status', 'Pending')
                    ->orwhere('leave_approvals.status', 'review-required');
                // ->orwhere('leave_approvals.status', 'Reject');
            }
        } else {
            $query->where('status', 'Pending');
            $query->where('created_by', $user->id);
        }

        // Fetch the filtered results
        $leaves = $query->get();
        // dd( $leaves);
        // Fetch airports, leave types, and initialize other variables
        $airports = \DB::table('airports')->where('handling_airport', 1)->get();
        $leavetypes = LeaveType::get();
        $airportFilter = 0;
        $userId = $user->id;

        return view('pages.apps.hr-module.leave-management.management-leave-request', compact('leaves', 'airports', 'airportFilter', 'leavetypes', 'from_date', 'to_date', 'userId', 'allLeave', 'allLeaveInline', 'voidLeave', 'allApprovedLeave', 'declinedLeave', 'allLeaveOverride', 'allLeaveDeclined'));
    }
}
