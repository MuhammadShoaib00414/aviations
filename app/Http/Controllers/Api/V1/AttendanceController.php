<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Admin\StaffAttendance;
use App\Models\ClientConfiguration;
use App\Models\HRM\Employee;
use App\Models\UserDevice;
use App\Services\DeviceFingerprintService;
use Illuminate\Http\Request;
use App\Helpers\RESTAPIHelper;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Stevebauman\Location\Facades\Location;
use Validator;


class AttendanceController extends Controller
{
     // Check Location through System Settings

    /**
     * @OA\Post(
     *     path="/api/v1/attendance/check-location",
     *     operationId="checkLocation",
     *     tags={"Attendance"},
     *     summary="Check Location",
     *     description="Check Location through System Settings , Vpn Allow  and  User IP.",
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


    public function checkLocation(Request $request){
        $config = ClientConfiguration::first();

        if(!$config) {
            return RESTAPIHelper::response('Configuration not found', false, 'Configuration not found');
        }

        if($config->location_required === null ){
            $locationRequired = 'no';
        } else {
            $locationRequired = $config->location_required;
        }


        $data = [
            'location_required' => $locationRequired,
            'attendance_proxy' => $config->attendance_proxy,
            'ip_require' => $config->ip_require,
        ];

        return RESTAPIHelper::response($data , true, 'Location settings retrieved successfully');
    }

    // Track Attendance

    /**
     * @OA\Post(
     *     path="/api/v1/attendance/track-attendance",
     *     operationId="trackAttendance",
     *     tags={"Attendance"},
     *     summary="Track Attendance",
     *     description="Track Attendance.",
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


    public function trackAttendance(Request $request){


        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        $attendance = StaffAttendance::where('employee_id', $employee->id)
            ->where('date', now()->format('Y-m-d'))
            ->orderBy('id', 'desc')
            ->first();

        $clockIn = $attendance?->time_in;
        $clockOut = $attendance?->time_out;

        if ($clockIn && !$clockOut) {
            $status = 'time_in';
        } elseif ($clockIn && $clockOut) {
            $status = 'time_out';
        } else {
            $status = 'no_record';
        }





        if ($clockIn && $clockOut) {

            $timeIn = Carbon::createFromFormat('H:i', $attendance->time_in);
            $timeOut = Carbon::createFromFormat('H:i', $attendance->time_out);

            if ($timeOut->lessThan($timeIn)) {
                $timeOut->addDay();
            }

            $totalMinutes = $timeIn->diffInMinutes($timeOut);
            $totalHours = $totalMinutes / 60;


            // Convert to H:i format
            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;
            $totalFormatted = sprintf('%02d:%02d', $hours, $minutes);
        }else{
            $totalHours = null;
            $totalFormatted = null;
        }

        $data = [
            'clock_in' => $clockIn ?? null,
            'clock_out' => $clockOut ?? null,
            'status' => $status,
            'total_hours' => $totalFormatted,
        ];

        return RESTAPIHelper::response($data, true, 'Attendance tracked successfully');
    }



    // Time In

    /**
     * @OA\Post(
     *     path="/api/v1/attendance/time-in",
     *     operationId="timeIn",
     *     tags={"Attendance"},
     *     summary="Time In",
     *     description="This endpoint allows users to clock in their attendance.",
     *     security={{ "bearerAuth": {} }},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Time In Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Time In Created",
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

    public function timeIn(Request $request)
    {

        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        $ip = $request->ip();
//        $ip ="39.63.231.190";

//                $ip = "51.159.225.189";

        $config = ClientConfiguration::first();

        // Check if the user is using a VPN or proxy
        $usingProxy = self::checkVpn($ip); // returns true or false
        $usedProxyStatus = $usingProxy ? 'yes' : 'no';

        if ($config->attendance_proxy === 'not_allowed' && $usingProxy) {
            return RESTAPIHelper::response('You are using a VPN or proxy. Please disable it to record your time in.', false, 'You are using a VPN or proxy. Please disable it to record your time in.');
        }

        // Check if location is required
        $location = null;
        if ($config->location_required === 'yes') {
            $location = Location::get($ip);

            if (!$location) {
                return RESTAPIHelper::response('Unable to detect your location. Please try again.', false, 'Unable to detect your location. Please try again');
            }
        }


        $ip_address = null;
        if ($config->ip_require === 'yes') {
            $ip_address = $ip;
        }

        // Check User Device name
        $fingerprintdata = app(DeviceFingerprintService::class)->createFingerprint($request);
        $fingerprint = $fingerprintdata['fingerprint'];
        // Check if this fingerprint already exists for the current user
        $existingDevice = UserDevice::where('user_id', auth()->id())
            ->where('device_fingerprint', $fingerprint)
            ->whereNull('deleted_at')
            ->first();


        $attendance = new StaffAttendance();
        $attendance->employee_id = $employee->id;
        $attendance->date = now()->format('Y-m-d');
        $attendance->time_in = Carbon::now()->format('H:i');
        $attendance->status = 'time_in';
        $attendance->device_name = $existingDevice->device_name ?? null;
        $attendance->ip_address = $ip_address ?? null;
        $attendance->longitude = $location->longitude ?? null;
        $attendance->latitude = $location->latitude ?? null;
        $attendance->regionName = $location->regionName ?? null;
        $attendance->cityName = $location->cityName ?? null;
        $attendance->zipCode = $location->zipCode ?? null;
        $attendance->used_proxy = $usedProxyStatus;
        $attendance->save();

        $data = [
            'clock in' => $attendance->time_in,
            'clock out' => null,
            'status' => $attendance->status,
            'total_hours' => null,
        ];

        return RESTAPIHelper::response($data , true, 'Clock In recorded');


    }

   // Time Out

    /**
     * @OA\Post(
     *     path="/api/v1/attendance/time-out",
     *     operationId="timeOut",
     *     tags={"Attendance"},
     *     summary="Time Out",
     *     description="This endpoint allows users to clock out their attendance.",
     *     security={{ "bearerAuth": {} }},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Time Out Successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Time Out Successfully",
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

    public function timeOut(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        $config = ClientConfiguration::first();

        $ip = $request->ip();

//                $ip ="39.63.231.190";


        // Check if the user is using a VPN or proxy
        $usingProxy = self::checkVpn($ip); // returns true or false
        $usedProxyStatus = $usingProxy ? 'yes' : 'no';

        if ($config->attendance_proxy === 'not_allowed' && $usingProxy) {
            return RESTAPIHelper::response('You are using a VPN or proxy. Please disable it to record your time in.', false, 'You are using a VPN or proxy. Please disable it to record your time in.');
        }


        $ip_address = null;
        if ($config->ip_require === 'yes') {
            $ip_address = $ip;
        }

        $location = null;
        if ($config->location_required === 'yes') {
            $location = Location::get($ip);

            if (!$location) {
                return RESTAPIHelper::response('Unable to detect your location. Please try again.', false, 'Unable to detect your location. Please try again');
            }
        }



        // Find today's attendance record
        $attendance = StaffAttendance::where('employee_id', $employee->id)
            ->where('date', now()->format('Y-m-d')) // Format today's date to match stored format
            ->orderBy('id', 'desc')
            ->first();


        // Check Device name
        $fingerprintdata = app(DeviceFingerprintService::class)->createFingerprint($request);
        $fingerprint = $fingerprintdata['fingerprint'];
        // Check if this fingerprint already exists for the current user
        $existingDevice = UserDevice::where('user_id', auth()->id())
            ->where('device_fingerprint', $fingerprint)
            ->whereNull('deleted_at')
            ->first();

        $attendance->time_out = Carbon::now()->format('H:i');
        $attendance->status = 'time_out';
        $attendance->time_out_ip = $ip_address;
        $attendance->time_out_device = $existingDevice->device_name ?? null;
        $attendance->time_out_longitude = $location->longitude ?? null;
        $attendance->time_out_latitude = $location->latitude ?? null;
        $attendance->time_out_regionName = $location->regionName ?? null;
        $attendance->time_out_cityName = $location->cityName ?? null;
        $attendance->save();

        $timeIn = Carbon::createFromFormat('H:i', $attendance->time_in);
        $timeOut = Carbon::createFromFormat('H:i', $attendance->time_out);

        if ($timeOut->lessThan($timeIn)) {
            $timeOut->addDay();
        }

        $total_hours = $timeIn->diffInMinutes($timeOut) / 60;

        $data = [
            'clock in' => null,
            'clock out' => $attendance->time_out,
            'status' => $attendance->status,
            'total_hours' => round($total_hours, 2),
        ];

        return RESTAPIHelper::response($data, true, 'Clock Out recorded');

    }


    public function checkVpn($ip)
    {
        $apiKey = '2ca3540e548d4fa8b897a750c897dd71'; // your key
        //        $apiKey = config('services.vpn_checker.key');
        $url = "https://vpnapi.io/api/{$ip}?key={$apiKey}";

        $response = Http::get($url);

        if ($response->successful()) {
            $data = $response->json();

            if ($data['security']['vpn'] || $data['security']['proxy'] || $data['security']['tor']) {
                return true;
            }
        }

        return false;
    }

}
