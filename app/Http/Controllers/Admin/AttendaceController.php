<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use App\Models\ClientConfiguration;
use App\Models\Admin\StaffAttendance;
use App\Models\HRM\Employee;
use App\Models\UserDevice;
use App\Models\HRM\RosterServiceClient;
use App\Services\DeviceFingerprintService;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;
use Stevebauman\Location\Facades\Location;



class AttendaceController extends Controller
{

    //
    public function storeTimeIn(Request $request)
    {
//        dd($request->all());
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        $ip = $request->ip();


//        $ip = "51.159.225.197";

        $config = ClientConfiguration::first();

        // Check if the user is using a VPN or proxy
        $usingProxy = self::checkVpn($ip); // returns true or false
        $usedProxyStatus = $usingProxy ? 'yes' : 'no';


        if ($config->attendance_proxy === 'not_allowed' && $usingProxy) {
            Flasher::addError('You are using a VPN or proxy. Please disable it to record your time in.');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => false,
            ]);
        }

        // Check if location is required
//        $location = null;
//        if ($config->location_required === 'yes') {
//            $location = Location::get($ip);
//
//            if (!$location) {
//                Flasher::addError('Unable to detect your location. Please try again.');
//                return response()->json([
//                    'flasher' => Flasher::render(),
//                    'success' => false,
//                ]);
//            }
//        }

        if ($config->location_required === 'yes') {
            if (!$request->has('browser_latitude') || !$request->has('browser_longitude')) {
                Flasher::addError('Browser location is required for attendance. Please enable location services in your browser and try again.');
                return response()->json([
                    'flasher' => Flasher::render(),
                    'success' => false,
                ]);
            }

            // Use browser coordinates
            $longitude = $request->browser_longitude;
            $latitude = $request->browser_latitude;



            $ipLocation = Location::get($ip);
            if ($ipLocation) {
                $regionName = $ipLocation->regionName;
                $cityName = $ipLocation->cityName;
                $zipCode = $ipLocation->zipCode;
            } else {
                $regionName = null;
                $cityName = null;
                $zipCode = null;
            }
        } else {
            // Location not required, try IP based location
            $location = Location::get($ip);

            if ($location) {
                $longitude = $location->longitude;
                $latitude = $location->latitude;
                $regionName = $location->regionName;
                $cityName = $location->cityName;
                $zipCode = $location->zipCode;
            } else {
                $longitude = null;
                $latitude = null;
                $regionName = null;
                $cityName = null;
                $zipCode = null;
            }
        }


      $ip_address = null;
       if($config->ip_require === 'yes') {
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

        $time_in = Carbon::parse($request->time_in)->format('H:i');
        $date = now()->format('Y-m-d');


        StaffAttendance::create([
            'employee_id' => $employee->id,
            'date' => $date,
            'time_in' => $time_in,
            'status' => 'time_in',
            'device_name' => $existingDevice->device_name ?? null,
//            'ip_address' => $ip_address ?? null,
//            'longitude' => $location->longitude ?? null,
//            'latitude' => $location->latitude ?? null,
//            'regionName' => $location->regionName ?? null,
//            'cityName' => $location->cityName ?? null,
//            'zipCode' => $location->zipCode ?? null,
            'ip_address' => $ip_address,
            'longitude' => $longitude,
            'latitude' => $latitude,
            'regionName' => $regionName,
            'cityName' => $cityName,
            'zipCode' => $zipCode,
            'used_proxy' => $usedProxyStatus,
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

        $serviceData = RosterServiceClient::where('employee_id', $employee->id)
            ->where('date', $date)
            ->first();



        $attendance = StaffAttendance::where('employee_id', $employee->id)
            ->where('date', $date)
            ->orderBy('id', 'desc')
            ->first();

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

//        if($serviceData){
////            return response()->json([
////                'time_in_exists' => true,
////                'status' => 'time_in'
////            ]);
//            if (!$attendance) {
//                return response()->json([
//                    'time_in_exists' => false, // No time in
//                    'status' => 'no_record'
//                ]);
//            } elseif ($attendance->status == 'time_out') {
//                return response()->json([
//                    'time_in_exists' => true,
//                    'status' => 'time_out'
//                ]);
//            }
//        }

    }


    // Attendance Time In And Time Out in Profile
    public function timeIn(Request $request)
    {


        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        $ip = $request->ip();

//        $ip = "51.159.225.189";

        $config = ClientConfiguration::first();

        // Check if the user is using a VPN or proxy
        $usingProxy = self::checkVpn($ip); // returns true or false
        $usedProxyStatus = $usingProxy ? 'yes' : 'no';

        if ($config->attendance_proxy === 'not_allowed' && $usingProxy) {
            Flasher::addError('You are using a VPN or proxy. Please disable it to record your time in.');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => false,
            ]);
        }

        // Check if location is required
        $location = null;
        if ($config->location_required === 'yes') {
            $location = Location::get($ip);

            if (!$location) {
                Flasher::addError('Unable to detect your location. Please try again.');
                return response()->json([
                    'flasher' => Flasher::render(),
                    'success' => false,
                ]);
            }
        }


        $ip_address = null;
        if($config->ip_require === 'yes') {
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
        return redirect()->back()->with('success', 'Time In recorded successfully.');
    }

    public function timeOut(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        $config = ClientConfiguration::first();

        $ip = $request->ip();

        $ip_address = null;
        if($config->ip_require === 'yes') {
            $ip_address = $ip;
        }

        $location = null;
        if ($config->location_required === 'yes') {
            $location = Location::get($ip);

            if (!$location) {
                Flasher::addError('Unable to detect your location. Please try again.');
                return response()->json([
                    'flasher' => Flasher::render(),
                    'success' => false,
                ]);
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

        return redirect()->back()->with('success', 'Time Out recorded successfully.');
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

    public function attendanceReport(Request $request)
    {
        $employees = Employee::select('id', 'name')->get();
        $airports = Airport::where('handling_airport', 1)->select('id', 'icao_code', 'iata_code')->get();
//        dd($airports);
        return view('pages.apps.attendance.index',compact('employees','airports'));
    }


//     Get Airport Against Employee
    public function getEmployeeAirport($id)
    {

        $employee = Employee::where('id', $id)
            ->select('airport_id')
            ->with('airport:id,iata_code')
            ->first();
        if ($employee && $employee->airport) {
            return response()->json([
                'airport_id' => $employee->airport_id,
                'iata' => $employee->airport->iata_code
            ]);


        }
        return response()->json(['airport' => 'Not found'], 404);
    }

    //  Store Attendance Admin side

    public function attandanceManualEntry(Request $request)
    {


        StaffAttendance::create([
            'employee_id' => $request->employee_id,
            'station_id' => $request->airport_id,
            'date' => $request->date,
            'time_in' => $request->clock_in,
            'time_out' => $request->clock_out,
            'reason' => $request->reason,
            'remarks' => $request->remarks,
            'created_by' => Auth::user()->id,
        ]);

        Flasher::addSuccess('Attendance record updated successfully');
        return response()->json([
            'flasher' =>Flasher::render(),
            'success' => true,
        ]);
    }



    // Get Attendance Report in Profile

    public function getAttendanceProfileData(Request $request)
    {

        $user_id =  $request->staff_id;
        $fromDate = $request->from_date;
        $toDate = $request->to_date;


        $query = StaffAttendance::with('employee')
            ->where('employee_id', $user_id);

        if ($fromDate && $toDate) {
            $query->whereBetween('date', [$fromDate, $toDate]);
        }
        $data = $query->get();


        $totalHours = 0;
        foreach ($data as $row) {
            if ($row->time_in && $row->time_out) {
                $timeIn = strtotime($row->time_in);
                $timeOut = strtotime($row->time_out);
                $totalHours += round(abs($timeOut - $timeIn) / 3600, 2);
            }
        }

        $result = DataTables::of($data)
            ->addIndexColumn() // "No" column ke liye auto-incremented index
            ->addColumn('date', fn($row) => date('Y-m-d', strtotime($row->date)))
            ->addColumn('day', fn($row) => date('l', strtotime($row->date))) // Weekday name
            ->addColumn('clock_in', fn($row) => $row->time_in ?? 'N/A')
            ->addColumn('clock_out', fn($row) => $row->time_out ?? 'N/A')
            ->addColumn('total_hours', function ($row) {
                if ($row->time_in && $row->time_out) {
                    $timeIn = strtotime($row->time_in);
                    $timeOut = strtotime($row->time_out);
                    return round(abs($timeOut - $timeIn) / 3600, 2); // Hours difference
                }
                return 'N/A';
            })
            ->addColumn('updated_by', function ($row) {
                $emp = Employee::where('user_id', $row->updated_by)->first();
                return $emp ? $emp->name : '';
            })
            ->addColumn('updated_at', function ($row) {
                return $row->updated_at ? date('Y-m-d H:i:s', strtotime($row->updated_at)) : '';
            })

            ->addColumn('attendance_info', function ($row) {
                return '<button class="attendance-info-btn outline-0 border-0 bg-transparent" data-id="' . $row->id . '">
                            <i class="fa-solid fa-circle-info mt-3" style="color: rgb(71, 69, 69) !important"></i>
                        </button>';
            })
            ->addColumn('action', function ($row) {
                return '<div class="btn-group btn-group-sm" role="group">
                        <button class="editBtn editAttendanceBtn rounded-start w-45px h-20px" data-id="' . $row->id . '">Edit</button>
                        <button class="deleteBtn delAttendanceBtn rounded-end w-45px h-20px" data-id="' . $row->id . '">Delete</button>
                    </div>';
            })
            ->rawColumns(['attendance_info', 'action']);

        $result = $result->with([
            'totalHours' => number_format($totalHours, 2)
        ]);

        return $result->toJson();

    }

    public function deleteProfileAttendance($id)
    {

        $attendance = StaffAttendance::find($id);
        if (!$attendance) {
            return response()->json(['error' => 'Record not found'], 404);
        }

        $attendance->delete();
        Flasher::addSuccess('Attendance record deleted successfully');
        return response()->json([
            'flasher' =>Flasher::render(),
            'success' => true,
        ]);
    }

    public function editProfileAttendance($id)
    {
        $attendance = StaffAttendance::find($id);

        if (!$attendance) {
            return response()->json(['error' => 'Record not found'], 404);
        }

        return response()->json([
            'id' => $attendance->id,
            'employee_id' => $attendance->employee_id,
            'airport_id' => $attendance->station_id,
            'date' => date('Y-m-d', strtotime($attendance->date)),
            'clock_in' => $attendance->time_in,
            'clock_out' => $attendance->time_out,
            'reason' => $attendance->reason,
            'remarks' => $attendance->remarks,
        ]);
    }

    public function updateProfileAttendance(Request $request)
    {


        $attendance = StaffAttendance::find($request->id);

        if (!$attendance) {
            return response()->json(['error' => 'Record not found'], 404);
        }

        $attendance->employee_id = $request->employee_id;
        $attendance->station_id = $request->station_id;
        $attendance->date = $request->date;
        $attendance->time_in = $request->clock_in;
        $attendance->time_out = $request->clock_out;
        $attendance->reason = $request->reason;
        $attendance->remarks = $request->remarks;
        $attendance->updated_by = Auth::user()->id;
        $attendance->save();

        Flasher::addSuccess('Attendance record updated successfully');
        return response()->json([
            'flasher' =>Flasher::render(),
            'success' => true,
        ]);


    }

    public function getAttendanceData(Request $request) {

        $query = StaffAttendance::
        with([
            'employee:id,name',
            'station:id,iata_code'
        ])
            ->orderBy('date', 'asc')
            ->orderBy('employee_id', 'asc');

        if ($request->has('employee_id') && $request->employee_id != '') {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->has('airport_id') && $request->airport_id != '') {
            $query->where('airport_id', $request->airport_id);
        }

        if ($request->has('from_date') && $request->from_date != '') {
            $query->whereDate('date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date != '') {
            $query->whereDate('date', '<=', $request->to_date);
        }

        $attendances = $query->get();



//        $attendances = StaffAttendance::with('employee')
//            ->orderBy('date', 'asc')
//            ->orderBy('employee_id', 'asc')
//            ->get()
//            ->groupBy(function ($attendance) {
//                return $attendance->date . '_' . $attendance->employee_id;
//            });

        // Pass the data to the view
        $html = view('pages.apps.attendance.partials.attendance_rows', compact('attendances'))->render();

        return response()->json(['html' => $html]);
    }

    // Get Attendance Info
    public function showInfo($id)
    {

        $attendance = StaffAttendance::findOrFail($id);

        return response()->json([
            'ip_address' => $attendance->ip_address,
            'device_name' => $attendance->device_name,
            'used_proxy' => $attendance->used_proxy,
            'city' => $attendance->cityName,
            'region' => $attendance->regionName,
            'latitude' => $attendance->latitude,
            'longitude' => $attendance->longitude,
            'remarks' => $attendance->remarks,
            'reason' => $attendance->reason,
            'time_out_ip'=> $attendance->time_out_ip,
            'time_out_device'=> $attendance->time_out_device,
            'time_out_latitude'=> $attendance->time_out_latitude,
            'time_out_longitude'=> $attendance->time_out_longitude,
            'time_out_regionName'=> $attendance->time_out_regionName,
            'time_out_cityName'=> $attendance->time_out_cityName,
            'time_out_used_proxy'=> $attendance->time_out_used_proxy,
        ]);

    }





}
