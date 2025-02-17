<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\StaffAttendance;
use App\Models\HRM\Employee;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Jenssegers\Agent\Agent;


class AttendaceController extends Controller
{
    public function checkVpn($ip)
    {
        $apiKey = config('services.vpn_checker.key');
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

    //
    public function storeTimeIn(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();



//        $ip = "51.158.61.253";
        $ip = $request->ip();
//
        if (self::checkVpn($ip)) {
            Flasher::addError('You are using a VPN or proxy. Please disable it to record your time in.');
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => false,
            ]);
        }



        $time_in = Carbon::parse($request->time_in)->format('H:i');
        $date = now()->format('Y-m-d');




        StaffAttendance::create([
            'employee_id' => $employee->id,
            'date' => $date,
            'time_in' => $time_in,
            'status' => 'time_in',
        ]);

        Flasher::addSuccess('Time In recorded successfully');
        return response()->json([
            'flasher' =>Flasher::render(),
            'success' => true,
        ]);

    }

    public function checkTimeIn()
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        $date = now()->format('Y-m-d');


        $attendance = StaffAttendance::where('employee_id', $employee->id)
            ->where('date', $date)
            ->orderBy('id', 'desc')
            ->first();


//        $existingRecord = StaffAttendance::where('employee_id', $employee->id)
//            ->where('date', $date)
//            ->exists(); // Check if a record exists

        if (!$attendance) {
            return response()->json([
                'time_in_exists' => false, // No time in
                'status' => 'no_record'
            ]);
        } elseif ($attendance->status == 'time_out') {
            return response()->json([
                'time_in_exists' => true,
                'status' => 'time_out'
            ]);
        }

        return response()->json([
            'time_in_exists' => true,
            'status' => 'time_in'
        ]);

    }


    // Attendance Time In And Time Out in Profile
    public function timeIn(Request $request)
    {
        //        dd($request->all());

        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        $attendance = new StaffAttendance();
        $attendance->employee_id = $employee->id;
        $attendance->date = now()->format('Y-m-d');
        $attendance->time_in = Carbon::now()->format('H:i');
        $attendance->status = 'time_in';
        $attendance->save();
        return redirect()->back()->with('success', 'Time In recorded successfully.');
    }

    public function timeOut(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();


        // Find today's attendance record
        $attendance = StaffAttendance::where('employee_id', $employee->id)
            ->where('date', now()->format('Y-m-d')) // Format today's date to match stored format
            ->orderBy('id', 'desc')
            ->first();

        $attendance->time_out = Carbon::now()->format('H:i');
        $attendance->status = 'time_out';
        $attendance->save();

        return redirect()->back()->with('success', 'Time Out recorded successfully.');
    }

//    public function getLatestAttendance()
//    {
//        $user = Auth::user();
//        $employee = Employee::where('user_id', $user->id)->first();
//        $latestAttendance = StaffAttendance::where('employee_id', $employee->id)
//            ->orderBy('id', 'desc')
//            ->first();
//
//        if (!$latestAttendance) {
//            return response()->json(['show_time_in' => true, 'show_time_out' => false]);
//        } elseif ($latestAttendance->time_in && !$latestAttendance->time_out) {
//            return response()->json(['show_time_in' => false, 'show_time_out' => true]);
//        }
//
//        // Ensure a default response is always returned
//        return response()->json(['show_time_in' => false, 'show_time_out' => false]);
//    }


    private function checkVpnUsage($ip)
    {
//        dd($ip);
        // Debug line to see the IP
        \Log::info('Checking IP: ' . $ip);

        // Check if cached result exists
        $cachedResult = Cache::get('vpn_check_' . $ip);
        \Log::info('Cached Result: ', ['result' => $cachedResult]);

        return Cache::remember('vpn_check_' . $ip, 60, function () use ($ip) {
            try {
                // Debug API call
                \Log::info('Making API call for IP: ' . $ip);

                $response = Http::get("https://www.ipqualityscore.com/api/json/ip/5tDA59h7ECl58YaJ6rfKf25d7w4xyLIO/" . $ip, [
                    'strictness' => 1,
                    'allow_public_access_points' => 'true'
                ]);

                $result = $response->json();
                \Log::info('API Response: ', $result);

                return false; // Temporarily return false to allow all access

            } catch (\Exception $e) {
                \Log::error('VPN check failed: ' . $e->getMessage());
                return false;
            }
        });
    }




}
