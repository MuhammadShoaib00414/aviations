<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Helpers\RESTAPIHelper;
use App\Models\ClientConfiguration;
use App\Models\Employee;
use App\Models\EmployeeOffDay;
use App\Models\HRM\Employee as HRMEmployee;
use App\Models\HRM\Leave as LocalLeave;
use App\Models\LeaveApproval;
use App\Models\LeaveHierarchy;
use App\Models\Notification;
use App\Models\Position;
use App\Models\PublicHoliday;
use App\Models\HRM\LeaveType;
use App\Models\User;
use App\Models\Utility;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

class LeaveController extends Controller
{

    // Get Leave Types

    /**
     * @OA\Post(
     *     path="/api/v1/leave/get-leave-types",
     *     operationId="getLeaveTypes",
     *     tags={"Leave"},
     *     summary="Get Leave Types",
     *     description="Get Leave Types",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="Total Days Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Total Days Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Unprocessable Entity",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(response=400, description="Bad request"),
     *     @OA\Response(response=404, description="Resource Not Found"),
     * )
     */

    public function getLeaveTypes(Request $request)
    {

        $leavetypes = LeaveType::where('deleted_at', null)
            ->select('id', 'title', 'deleted_at')
            ->get();

        $data = $leavetypes->map(function ($leaveType) {
            return [
                'id' => $leaveType->id,
                'title' => $leaveType->title,
            ];

        });

        return RESTAPIHelper::response($data, true, 'Leave Types Retrieved Successfully!');

    }


    // Calculate the number of days between two dates

    /**
     * @OA\Post(
     *     path="/api/v1/leave/calculate-totalDays",
     *     operationId="calculateTotalDays",
     *     tags={"Leave"},
     *     summary="Calculate Total Days",
     *     description="Calculate the total number of days between two dates, considering public holidays and employee off days.",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *                 required={"start_date", "end_date"},
     *                 @OA\Property(
     *                     property="start_date",
     *                     type="string",
     *                     format="date",
     *                     example="2025-06-02"
     *                 ),
     *                 @OA\Property(
     *                  property="end_date",
     *                  type="string",
     *                  format="date",
     *                  example="2025-06-05"
     *                 ),
     *
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Total Days Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Total Days Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Unprocessable Entity",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(response=400, description="Bad request"),
     *     @OA\Response(response=404, description="Resource Not Found"),
     * )
     */

    public function calculateLeaveTotalDays(Request $request) {


        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);

        $user = Auth::user()->id;

        $employee = Employee::where('user_id', $user)->select('id')->first();
        $employeeId = $employee->id;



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

        return RESTAPIHelper::response($totalDays, true, 'Total Days Get Successfully!');

    }


    // Send Leave Request

    /**
     * @OA\Post(
     *     path="/api/v1/leave/request-leave",
     *     operationId="requestLeave",
     *     tags={"Leave"},
     *     summary="Request Leave",
     *     description="Request leave by providing start date, end date, and leave type.",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *              required={"leave_type_id", "start_date", "end_date", "leave_reason"},
     *
     *                 @OA\Property(
     *                      property="leave_type_id",
     *                      type="integer",
     *                      description="ID of the selected leave type",
     *                      example=1
     *                  ),
     *                 @OA\Property(
     *                      property="profile",
     *                      type="string",
     *                      format="binary",
     *                      description="Attach document (optional)"
     *                  ),
     *
     *                 @OA\Property(
     *                     property="start_date",
     *                     type="string",
     *                     format="date",
     *                     example="2025-06-02"
     *                 ),
     *                 @OA\Property(
     *                  property="end_date",
     *                  type="string",
     *                  format="date",
     *                  example="2025-06-05"
     *                 ),
     *
     *                  @OA\Property(
     *                      property="total_leave_days",
     *                      type="number",
     *                      format="float",
     *                      example=3,
     *                      description="Total leave days (auto-calculated on frontend)"
     *                  ),
     *                  @OA\Property(
     *                      property="leave_reason",
     *                      type="string",
     *                      example="Family medical emergency",
     *                      description="Reason for leave"
     *                  )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Total Days Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Total Days Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Unprocessable Entity",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(response=400, description="Bad request"),
     *     @OA\Response(response=404, description="Resource Not Found"),
     * )
     */

    public function requestLeave(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        // Employee Id
        $employee = HRMEmployee::where('user_id', \Auth::id())->select('id', 'name')->first();
        $employee_id = $employee->id;


        $leave_type = LeaveType::find($request->leave_type_id);

        $startDate = new \DateTime($request->start_date);
        $endDate = new \DateTime($request->end_date);

        $endDate->add(new \DateInterval('P1D'));

        $date = Utility::AnnualLeaveCycle();



        // Leave day
        $leaves_used = LocalLeave::where('employee_id', '=', $employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Approved')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');

        $leaves_pending = LocalLeave::where('employee_id', '=', $employee_id)->where('leave_type_id', $leave_type->id)->where('status', 'Pending')->whereBetween('created_at', [$date['start_date'], $date['end_date']])->sum('total_leave_days');


        $total_leave_days = $request->total_leave_days;

        $return = $leave_type->days - $leaves_used;
        if ($total_leave_days > $return) {
            return RESTAPIHelper::response('You are not eligible for leave', false, 'You are not eligible for leave.');
        }
        if (!empty($leaves_pending) && $leaves_pending + $total_leave_days > $return) {
             return RESTAPIHelper::response('Multiple leave entry is pending', false, 'Multiple leave entry is pending.');

        }
        if ($leave_type->days >= $total_leave_days) {
            $leave = new LocalLeave();
            if (\Auth::user()->type == "employee") {
                $leave->employee_id = $employee_id;
            } else {
                $leave->employee_id = $employee_id;
            }
            $leave->leave_type_id = $request->leave_type_id;
            $leave->applied_on = date('Y-m-d');
            $leave->start_date = $request->start_date;
            $leave->end_date = $request->end_date;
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

            $leaveApproved = LeaveHierarchy::where('position_id', $request->designation_id)->first();
            if ($leaveApproved) {
                $leave_approved_by = Position::where('name', $leaveApproved->leave_approved_by)->first();
                $final_approver = Position::where('name', $leaveApproved->final_approver)->first();
                $leave_override = Position::where('name', $leaveApproved->leave_override)->first();
                // Check if any position is null
                if (!$leave_approved_by) {
                    return RESTAPIHelper::response('Leave approved by position is not found', false, 'Leave approved by position is not found');
                }

                if (!$final_approver) {
                    return RESTAPIHelper::response('Final approver position is not found', false, 'Final approver position is not found');
                }

                if (!$leave_override) {
                    return RESTAPIHelper::response('Leave override position is not found', false, 'Leave override position is not found');
                }

                // Fetch employees based on positions
                $employee1 = HRMEmployee::where('designation_id', $leave_approved_by->id)->first();
                $employee2 = HRMEmployee::where('designation_id', $final_approver->id)->first();
                $employee3 = HRMEmployee::where('designation_id', $leave_override->id)->first();
                // Fetch employees in those positions


                if (!$employee1) {
                    return RESTAPIHelper::response('No employee found for leave approved by position', false, 'No employee found for leave approved by position');
                }

                if (!$employee2) {
                    return RESTAPIHelper::response('No employee found for final approver position', false, 'No employee found for final approver position');
                }

                if (!$employee3) {
                    return RESTAPIHelper::response('No employee found for leave override position', false, 'No employee found for leave override position');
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

                $employees = collect([
                    HRMEmployee::where('designation_id', $leave_override->id)->first(),
                    // HRMEmployee::where('designation_id', $final_approver->id)->first(),
                    HRMEmployee::where('designation_id', $leave_approved_by->id)->first(),
                ])->filter()->unique('user_id');

                foreach ($employees as $employee) {
                    $Nuser = User::where('id', $employee->user_id)->first();
                    $username = auth()->user()->name;

                    if ($Nuser && $Nuser->fcm_token) {
                        $message = "{$username} has applied for leave from {$request->start_date} to {$request->end_dates} total {$total_leave_days} days";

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
                // If no leave hierarchy is found, return an error response
                return RESTAPIHelper::response('No leave hierarchy is found', false, 'No leave hierarchy is found');
            }
            $user = auth()->user();
            $device_token = $user->fcm_token;
            $employee_id = HRMEmployee::where('user_id', $user->id)->first();
            $response = $this->firebaseService->sendNotification('Leave Management', 'You have applied for leave from ' . $request->start_date . ' to ' . $request->end_date . ' Total ' . $total_leave_days . ' Days', $device_token);
            Notification::create([
                'user_id' => auth()->id(),
                'title' => 'Leave Management',
                'notification' => 'You have applied for leave from ' . $request->start_date . ' to ' . $request->end_date . ' Total ' . $total_leave_days . ' Days',
                'url' =>  url('/hr/profileview/' . encrypt($employee_id->id)) . '#my_leave_information',
                'document' => null,
            ]);

            return RESTAPIHelper::response('Leave created successfully', true, 'Leave created successfully');

        } else {
            return RESTAPIHelper::response('Leave type ' . $leave_type->title . ' is provide maximum ' . $leave_type->days . "  days please make sure your selected days is under " . $leave_type->days . ' days.', false, 'Leave type limit exceeded');
        }

    }




}
