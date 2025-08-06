<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\RESTAPIHelper;
use App\Http\Controllers\Controller;
use App\Models\Admin\Airline;
use App\Models\EmployeeOffDay;
use App\Models\HRM\Condition;
use App\Models\HRM\Employee;
use App\Models\HRM\Roster;
use App\Models\HRM\RosterServiceClient;
use App\Models\HRM\Service;
use App\Models\HRM\Leave ;
use App\Models\HRM\StaffBreak;
use Carbon\Carbon;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;


class MyRosterController extends Controller
{
    //
    /**
     * @OA\Post(
     *     path="/api/v1/my-roster/services",
     *     operationId="services",
     *     tags={"My Roster"},
     *     summary="Get All Services",
     *     description="Get All Services.",
     *     security={{ "bearerAuth": {} }},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Data Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Data Get Successfully",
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

     public function services()
     {
         $services = Service::select('id','name','abbr','color')->orderBy('name', 'asc')->get();
         return RESTAPIHelper::response($services , true, 'Services Get successfully');
     }


    /**
     * @OA\Post(
     *     path="/api/v1/my-roster/today-roster",
     *     operationId="todayRoster",
     *     tags={"My Roster"},
     *     summary="Get Today Roster",
     *     description="Get Today Roster.",
     *     security={{ "bearerAuth": {} }},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Data Get Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Data Get Successfully",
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


    public function todayRoster(Request $request)
    {
        $user_id = Auth::id();
        $employee = Employee::where('user_id', $user_id)->select('id','user_id','name')->first();

        if (!$employee) {
            return RESTAPIHelper::response(null, false, 'Employee record not found.');
        }

        $todayDate = now()->toDateString();
        $todayDayName = now()->format('l');


        $todayDuties = RosterServiceClient::select(
            'id', 'roster_id', 'roster_service_id', 'employee_id', 'date',
            'time_in','actual_time_in','time_out','actual_time_out', 'sla_id', 'airline_id', 'flight_id','condition_id',
            'airport_id', 'dep_service', 'arr_service', 'turn_around_service','roster_type_id'
        )
            ->where('employee_id', $employee->id)
            ->where('is_active', 1)
            ->whereDate('date', $todayDate)
            ->with([
                'rosterService.flight:id,flight_info',
                'rosterService.slaService:id,airline_sla_id,abbr',
            ])
            ->orderBy('time_in', 'asc')
            ->get();



        $todayStartTime = $todayDuties->first()->time_in ?? null;
        $todayEndTime = $todayDuties->sortByDesc('time_out')->first()->time_out ?? null;

        $totalDutyMinutes = 0;

        $duties = [];


        foreach ($todayDuties as $duty) {
            if ($duty->time_in && $duty->time_out) {
                $start = Carbon::parse($duty->time_in);
                $end = Carbon::parse($duty->time_out);
                $totalDutyMinutes += $end->diffInMinutes($start);
            }

           // Show Type of Service
            $type = null;

            if($duty->arr_service == 1){
                $type = 'A';
            }elseif ($duty->dep_service == 1) {
                $type = 'D';
            }elseif($duty->turn_around_service == 1){
                 $type = 'T';
            }

           // Show Terminal
            $airline = Airline::where('id', $duty->airline_id)
                ->select('id')
                ->with([
                    'airlineHandlingAirports.airlineAirportTerminals',
                ])->first();

            $terminal_name = null; // Default fallback

            if ($airline) {
                $airlineHandlingAirport = $airline->airlineHandlingAirports
                    ->where('airport_id', $duty->airport_id)
                    ->first();

                if ($airlineHandlingAirport) {
                    $assignedTerminals = $airlineHandlingAirport->airlineAirportTerminals;
                    $firstTerminal = $assignedTerminals->last(); // or first() based on your logic

                    if ($firstTerminal) {
                        $terminal_id = $firstTerminal->airport_terminal_id;
                        $terminal = \App\Models\AirportTerminal::find($terminal_id);
                        $terminal_name = $terminal?->terminal_name;
                    }
                }
            }

            // Show Service Data

            if($duty->roster_type_id == 1) {
                $name = optional($duty->rosterService->slaService)->abbr ?? null;
                $service = Service::where('abbr', $name)->select('color')->first();
                $color = $service ? $service->color : null;
                $flight_info = optional($duty->rosterService->flight)->flight_info ?? null;


            }else{
                $name = Condition::where('id', $duty->condition_id)
                    ->value('name') ?? null;

                $color = null;
                $flight_info = null; // No flight info for conditions
            }


            $duties[] = [
                'id' => $duty->id,
                'type' => $type,
                'terminal' => $terminal_name,
                'name' => $name,
                'color' =>$color,
                'flight_info' => $flight_info,
                'time_in' => $duty->time_in,
                'actual_time_in' => $duty->actual_time_in,
                'time_out' => $duty->time_out,
                'actual_time_out' => $duty->actual_time_out,
            ];


        }

        $dutyHours = floor($totalDutyMinutes / 60);
        $dutyMinutes = $totalDutyMinutes % 60;
        $formattedDutyTime = ($dutyHours ? $dutyHours . 'h ' : '') . ($dutyMinutes ? $dutyMinutes . 'min' : '0min');

        // Detect Leave (you may already have logic for this)
        $onLeave = Leave::where('employee_id', $employee->id)
            ->whereDate('start_date', '<=', $todayDate)
            ->whereDate('end_date', '>=', $todayDate)
            ->where('status', 'Approved')
            ->exists();

        // Detect Day Off
        $hasDayOff =  EmployeeOffDay::where('employee_id', $employee->id)
            ->whereJsonContains('off_days', $todayDayName)
            ->exists();

        // Get Service Colors
        $services = Service::select('abbr', 'color')->get();

        $todayRoster = [
            'employee_id' => $employee->id,
            'date' => $todayDate,
            'day_name' => $todayDayName,
            'start_time' => $todayStartTime,
            'end_time' => $todayEndTime,
            'total_duty_minutes' => $totalDutyMinutes,
            'formatted_duty_time' => $formattedDutyTime,
            'duties' => $duties,
            'is_on_leave' => $onLeave,
            'is_day_off' => $hasDayOff,
            'services' => $services,
        ];

        return RESTAPIHelper::response($todayRoster, true, 'Today roster fetched successfully.');
    }

   // Mark Duty

    /**
     * @OA\Post(
     *     path="/api/v1/my-roster/mark-duty",
     *     operationId="markDuty",
     *     tags={"My Roster"},
     *     summary="Store Mark Duty",
     *     description="Store Mark Duty",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *                 required={"id"},
     *                 @OA\Property(
     *                     property="id",
     *                     type="number",
     *                     description="Duty ID",
     *                     format="int",
     *                     example="2530"
     *                 ),
     *                 @OA\Property(
     *                      property="actual_time_in",
     *                      type="string",
     *                      format="datetime",
     *                      description="Actual time in for the duty",
     *                      example="2025-08-05 05:25"
     *                  ),
     *                  @OA\Property(
     *                      property="actual_time_out",
     *                      type="string",
     *                      format="datetime",
     *                      description="Actual time out for the duty",
     *                      example="2025-08-05 06:49"
     *                  )
     *
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Data Store Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Data Store Successfully",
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

    public function markDuty(Request $request){

        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $duty = RosterServiceClient::find($request->id);

        if (!$duty) {
            return RESTAPIHelper::response(null, false, 'Duty not found.');
        }

        if ($request->has('actual_time_in')) {
            $duty->actual_time_in = $request->actual_time_in;
        }

        if ($request->has('actual_time_out')) {
            $duty->actual_time_out = $request->actual_time_out;
        }

        $duty->save();

         $data = [
             'message' => 'Duty marked successfully.',
         ];

        return RESTAPIHelper::response($data, true, 'Duty marked successfully.');
    }

    // Store Break Time

    /**
     * @OA\Post(
     *     path="/api/v1/my-roster/add-break-time",
     *     operationId="breakTime",
     *     tags={"My Roster"},
     *     summary="Store break times for an employee",
     *     description="Enter Multiple Break Time for Duty",
     *     security={{ "bearerAuth": {} }},
     *
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             required={"employee_Id"},
     *             @OA\Property(
     *                 property="employee_Id",
     *                 type="integer",
     *                 example=565
     *             ),
     *             @OA\Property(
     *                 property="break_date",
     *                 type="string",
     *                 format="date",
     *                 example="2025-08-05"
     *             ),
     *             @OA\Property(
     *                 property="break_times",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     required={"start_time", "end_time"},
     *                     @OA\Property(
     *                         property="start_time",
     *                         type="string",
     *                         example="05:55"
     *                     ),
     *                     @OA\Property(
     *                         property="end_time",
     *                         type="string",
     *                         example="06:05"
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Break times stored successfully"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad request"
     *     )
     * )
     */

    public function storeBreakTime(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_Id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return RESTAPIHelper::response($error[0], false, 'validation_error');
            }
        }

        $date = $request->break_date;
        $employeeId = $request->employee_Id;
        $breakTimes = $request->break_times;

        $todayDuties = RosterServiceClient::query()
            ->where('employee_id', $employeeId)
            ->where('is_active', 1)
            ->whereDate('date', $date)
            ->orderBy('time_in', 'asc')
            ->get();

        if ($todayDuties->isEmpty()) {
            return RESTAPIHelper::response(null, false, 'No duties found for the given date.');
        }

        $todayStartTime = $todayDuties->sortBy('time_in')->first()->time_in ? date('H:i', strtotime($todayDuties->sortBy('time_in')->first()->time_in)) : null;
        $todayEndTime = $todayDuties->sortByDesc('time_out')->first()->time_out ? date('H:i', strtotime($todayDuties->sortByDesc('time_out')->first()->time_out)) : null;

        $existingBreaks = StaffBreak::where('employee_id', $employeeId)
            ->whereDate('date', $date)
            ->get();

        // Helper function to extract time (HH:MM) from datetime
        $getTime = function ($datetime) {
            return date('H:i', strtotime($datetime));
        };

        foreach ($breakTimes as $newBreak) {
            $newStart = $getTime($newBreak['start_time']);
            $newEnd = $getTime($newBreak['end_time']);

            if ($newStart < $todayStartTime || $newEnd > $todayEndTime) {
                return RESTAPIHelper::response(null, false, "Break time ($newStart - $newEnd) must be within duty time ($todayStartTime - $todayEndTime)");

            }

            // 2.1. Check against existing breaks
            foreach ($existingBreaks as $existing) {
                $existingStart = $getTime($existing->from);
                $existingEnd = $getTime($existing->to);

                if (($newStart >= $existingStart && $newStart < $existingEnd) ||
                    ($newEnd > $existingStart && $newEnd <= $existingEnd) ||
                    ($newStart <= $existingStart && $newEnd >= $existingEnd)
                ) {
                    return RESTAPIHelper::response(null, false, "Time conflict with existing break ($existingStart - $existingEnd)");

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

                        return RESTAPIHelper::response(null, false, "Multiple breaks cannot overlap ($newStart-$newEnd vs $otherStart-$otherEnd)");
                    }
                }
            }
        }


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

        return RESTAPIHelper::response(null, true, 'Break marked successfully.');
    }




}
