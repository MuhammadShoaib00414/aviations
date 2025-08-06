<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\RESTAPIHelper;
use App\Http\Controllers\Controller;
use App\Models\HRM\Employee;
use App\Models\HRM\RosterServiceClient;
use App\Models\HRM\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $user_id = Auth::id(); // cleaner
        $employee = Employee::where('user_id', $user_id)->first();

        if (!$employee) {
            return RESTAPIHelper::response(null, false, 'Employee record not found.');
        }

        $todayDate = now()->toDateString(); // no need to use Carbon::now()
        $todayDayName = now()->format('l');

        $todayDuties = RosterServiceClient::query()
            ->where('employee_id', $employee->id)
            ->where('is_active', 1)
            ->whereDate('date', $todayDate)
            ->with(['rosterService.flight', 'rosterService.slaService'])
            ->orderBy('time_in', 'asc')
            ->get();

        $todayStartTime = $todayDuties->first()->time_in ?? null;
        $todayEndTime = $todayDuties->sortByDesc('time_out')->first()->time_out ?? null;

        $totalDutyMinutes = 0;

        foreach ($todayDuties as $duty) {
            if ($duty->time_in && $duty->time_out) {
                $start = Carbon::parse($duty->time_in);
                $end = Carbon::parse($duty->time_out);
                $totalDutyMinutes += $end->diffInMinutes($start);
            }
        }

        $dutyHours = floor($totalDutyMinutes / 60);
        $dutyMinutes = $totalDutyMinutes % 60;

        $formattedDutyTime = ($dutyHours ? $dutyHours . 'h ' : '') . ($dutyMinutes ? $dutyMinutes . 'min' : '0min');

        $todayRoster = [
            'date' => $todayDate,
            'day_name' => $todayDayName,
            'start_time' => $todayStartTime,
            'end_time' => $todayEndTime,
            'total_duty_minutes' => $totalDutyMinutes,
            'formatted_duty_time' => $formattedDutyTime,
            'duties' => $todayDuties,
        ];

        return RESTAPIHelper::response($todayRoster, true, 'Today roster fetched successfully.');
    }


//    public function todayRoster(Request $request)
//    {
//        $user_id = Auth::user()->id;
//        $employee = Employee::where('user_id', $user_id)->first();
//        $todayDate = Carbon::now()->toDateString();
//        $todayDayName = Carbon::parse($todayDate)->format('l');
//
//        $todayDuties = RosterServiceClient::query()
//            ->where('employee_id', $employee->id)
//            ->where('is_active', 1)
//            ->whereDate('date', $todayDate)
//            ->with([
//                'rosterService.flight',
//                'rosterService.slaService'
//            ])
//            ->orderBy('time_in', 'asc')
//            ->get();
//
//
//        $todayStartTime = $todayDuties->sortBy('time_in')->first()->time_in ?? null;
//        $todayEndTime = $todayDuties->sortByDesc('time_out')->first()->time_out ?? null;
//        $TodaytotalDutyMinutes = 0;
//
//        foreach ($todayDuties as $duty) {
//            if ($duty->time_in && $duty->time_out) {
//                $start = Carbon::parse($duty->time_in);
//                $end = Carbon::parse($duty->time_out);
//                $TodaytotalDutyMinutes += $end->diffInMinutes($start);
//            }
//        }
//
//        $TodaydutyHours = floor($TodaytotalDutyMinutes / 60);
//        $TodaydutyMinutes = $TodaytotalDutyMinutes % 60;
//        $TodayformattedDutyTime = ($TodaydutyHours ? $TodaydutyHours . 'h ' : '') . ($TodaydutyMinutes ? $TodaydutyMinutes . 'min' : '');
//
//        $todayRoster = [
//            'date' => $todayDate,
//            'day_name' => $todayDayName,
//            'start_time' => $todayStartTime,
//            'end_time' => $todayEndTime,
//            'total_duty_minutes' => $TodaytotalDutyMinutes,
//            'formatted_duty_time' => $TodayformattedDutyTime,
//            'duties' => $todayDuties
//        ];
//
//        return RESTAPIHelper::response($todayRoster, true, 'Today Roster Get successfully');
//
//
//    }

}
