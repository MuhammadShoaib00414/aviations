<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Helpers\RESTAPIHelper;
use App\Models\ClientConfiguration;
use App\Models\Employee;
use App\Models\EmployeeOffDay;
use App\Models\PublicHoliday;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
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


//        $validator = Validator::make($request->all(), [
//            'start_date' => 'required|date',
//            'end_date' => 'required|date|after_or_equal:start_date',
//        ]);
//
//        if ($validator->fails()) {
//            $errors = $validator->errors()->toArray();
//            foreach ($errors as $error) {
//                return RESTAPIHelper::response($error[0], false, 'validation_error');
//            }
//        }
//
//        $start = Carbon::parse($request->start_date);
//        $end = Carbon::parse($request->end_date);
//
//        $user = Auth::user()->id;
//
//        $employee = Employee::where('user_id', $user)->select('id')->first();
//        $employeeId = $employee->id;
//
//
//
//        $employee = Employee::where('id', $employeeId)->select('user_id')->first();
//        $user_id = $employee->user_id;
//        $totalDays = 0;
//        $clientConfig = ClientConfiguration::first();
//        $leaveType = strtolower($clientConfig->leave_type);
//
//        if ($leaveType === 'calendar_days') {
//            $totalDays = $start->diffInDays($end) + 1;
//        } elseif ($leaveType === 'working_days') {
//            // Get Public Holidays
//            $publicHolidays = PublicHoliday::where('user_id', $user_id)
//                ->whereBetween('date', [$start, $end])
//                ->get(['date'])
//                ->map(fn($holiday) => Carbon::parse($holiday->date)->toDateString())
//                ->toArray();
//
//            // Get employee's weekly off days
//            $employeeOff = EmployeeOffDay::where('employee_id', $employeeId)->first();
//            $offDays = [];
//            if ($employeeOff) {
//                $offDays = is_array($employeeOff->off_days)
//                    ? $employeeOff->off_days
//                    : json_decode($employeeOff->off_days, true);
//            }
//
//            // Loop through date range and count valid working days
//            $totalDays = 0;
//            $current = $start->copy();
//
//
//            // Make sure to include the end date in the calculation
//            while ($current->lte($end)) {
//                $isHoliday = in_array($current->toDateString(), $publicHolidays);
//                $isOffDay = in_array($current->format('l'), $offDays);
//
//                if (!$isHoliday && !$isOffDay) {
//                    $totalDays++;
//                }
//
//                $current->addDay();
//            }
//        }
//
//        return RESTAPIHelper::response($totalDays, true, 'Total Days Get Successfully!');

    }


}
