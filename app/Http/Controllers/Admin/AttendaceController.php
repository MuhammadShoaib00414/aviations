<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use App\Models\ClientConfiguration;
use App\Models\Admin\StaffAttendance;
use App\Models\HRM\Employee;
use App\Models\UserDevice;
use App\Models\HRM\RosterServiceClient;
use App\Models\Module;
use App\Services\DeviceFingerprintService;
use App\Services\EmployeePermissionService;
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

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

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
                'success' => true,
            ]);
        }

        //Check if location is required
        $location = null;
        if ($config->location_required === 'yes') {
            $location = Location::get($ip);
            if (!$location) {
                Flasher::addError('Location is required to mark Time In..');
                return response()->json([
                    'flasher' => Flasher::render(),
                    'success' => true,
                ]);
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

        $time_in = Carbon::parse($request->time_in)->format('H:i');
        $date = now()->format('Y-m-d');


        StaffAttendance::create([
            'employee_id' => $employee->id,
            'station_id' => $employee->airport_id ? $employee->airport_id : null,
            'date' => $date,
            'time_in' => $time_in,
            'status' => 'time_in',
            'device_name' => $existingDevice->device_name ?? null,
            'ip_address' => $ip_address ?? null,
            'longitude' => $location->longitude ?? null,
            'latitude' => $location->latitude ?? null,
            'regionName' => $location->regionName ?? null,
            'cityName' => $location->cityName ?? null,
            'zipCode' => $location->zipCode ?? null,
            'used_proxy' => $usedProxyStatus,
        ]);

        Flasher::addSuccess('Time In recorded');
        return response()->json([
            'flasher' => Flasher::render(),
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

        if ($serviceData) {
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
        }


        //            return response()->json([
        //                'time_in_exists' => true,
        //                'status' => 'time_in'
        //            ]);

    }


    // Attendance Time In And Time Out in  Menu Profile
    public function timeIn(Request $request)
    {
        //        dd($request->all());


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
                'error' => true,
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
                    'error' => true,
                ]);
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
        $attendance->station_id = $employee->airport_id ? $employee->airport_id : null;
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
        return redirect()->back()->with('success', 'Time In recorded.');
    }

    public function timeOut(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        $config = ClientConfiguration::first();

        $ip = $request->ip();

        $ip_address = null;
        if ($config->ip_require === 'yes') {
            $ip_address = $ip;
        }

        $location = null;
        if ($config->location_required === 'yes') {
            $location = Location::get($ip);

            if (!$location) {
                Flasher::addError('Unable to detect your location. Please try again.');
                return response()->json([
                    'flasher' => Flasher::render(),
                    'error' => true,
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

        return redirect()->back()->with('success', 'Time Out recorded.');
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
        $module = Module::where('name', 'Attendance')->first();

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $employees = Employee::whereIn('airport_id', $AuthEmployeeAirportIds)->where('deleted_at', null)->select('id', 'name')->get();
        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->select('id', 'icao_code', 'iata_code')->get();
        //        dd($airports);
        return view('pages.apps.attendance.index', compact('employees', 'airports'));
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
            'created_by_time' => now(),
        ]);

        // Save User Activity Here
        $employee = $request->filled('employee_id') ? Employee::where('id', $request->employee_id)->first() : null;
        $airport = $request->filled('airport_id') ? Airport::where('id', $request->airport_id)->first() : null;

        $CreatedValue = [
            ['key' => 'Employee', 'value' =>  $employee ? ucwords($employee->name) : 'N/A'],
            ['key' => 'Station', 'value' =>  $airport ? $airport->iata_code : 'N/A'],
            ['key' => 'Date', 'value' =>  $request->filled('date') ? Carbon::parse($request->date)->format('Y-m-d') : 'N/A'],
            ['key' => 'Clock In', 'value' =>  $request->filled('clock_in') ? Carbon::parse($request->clock_in)->format('H:i') : 'N/A'],
            ['key' => 'Clock Out', 'value' =>  $request->filled('clock_out') ? Carbon::parse($request->clock_out)->format('H:i') : 'N/A'],
            ['key' => 'Reason', 'value' =>  $request->filled('reason') ? $request->input('reason') : 'N/A'],
            ['key' => 'Remark', 'value' =>  $request->filled('remarks') ? $request->input('remarks') : 'N/A'],
        ];

        $module = Module::where('name', 'Attendance')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  'Manual Entry',
                'staffId' => $employee->id,
            ]
        );


        Flasher::addSuccess('Attendance record updated');
        return response()->json([
            'flasher' => Flasher::render(),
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
                return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i') : '';
            })

            ->addColumn('attendance_info', function ($row) {
                return '<button class="attendance-info-btn outline-0 border-0 bg-transparent" data-id="' . $row->id . '">
                            <i class="fa-solid fa-circle-info mt-3" style="color: rgb(71, 69, 69) !important"></i>
                        </button>';
            })
        ->addColumn('action', function ($row) {

    $buttons = [];

    // Edit button
    if (auth()->user()->can('Rosters / Hours Attendance Edit')) {
        $buttons[] = '<button class="editBtn editAttendanceBtn w-45px" data-id="' . $row->id . '">Edit</button>';
    }

    // Delete button
    if (auth()->user()->can('Rosters / Hours Attendance Delete')) {
        $buttons[] = '<button class="deleteBtn delAttendanceBtn w-45px" data-id="' . $row->id . '">Delete</button>';
    }

    // Apply rounded classes dynamically
    if (count($buttons) === 1) {
        $buttons[0] = str_replace('w-45px', 'w-45px rounded', $buttons[0]);
    } elseif (count($buttons) === 2) {
        $buttons[0] = str_replace('w-45px', 'w-45px rounded-start', $buttons[0]);
        $buttons[1] = str_replace('w-45px', 'w-45px rounded-end', $buttons[1]);
    }

    return '<div class="btn-group btn-group-sm" role="group">' . implode('', $buttons) . '</div>';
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

        // Save User Activity Here

        $module = Module::where('name', 'Attendance')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  '',
                'staffId' => $attendance->employee_id ? $attendance->employee_id : null,
            ]
        );

        $attendance->delete();
        Flasher::addSuccess('Attendance record deleted');
        return response()->json([
            'flasher' => Flasher::render(),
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

        // Save User Activity Here

        $OldEmployee = $attendance->employee_id ? Employee::where('id', $attendance->employee_id)->first() : null;
        $OldAirport = $attendance->station_id ? Airport::where('id', $attendance->station_id)->first() : null;

        $oldValues = [
            'Employee' => $OldEmployee ? ucwords($OldEmployee->name) : 'N/A',
            'Station' => $OldAirport ? $OldAirport->iata_code : 'N/A',
            'Date' => $attendance->date ? Carbon::parse($attendance->date)->format('Y-m-d') : 'N/A',
            'Clock In' => $attendance->time_in ? Carbon::parse($attendance->time_in)->format('H:i') : 'N/A',
            'Clock Out' => $attendance->time_out ? Carbon::parse($attendance->time_out)->format('H:i') : 'N/A',
            'Reason' => $attendance->reason ? $attendance->reason : 'N/A',
            'Remark' => $attendance->remarks ? $attendance->remarks : 'N/A',
        ];


        $NewEmployee = $request->filled('employee_id') ? Employee::where('id', $request->input('employee_id'))->first() : null;
        $NewAirport = $request->filled('station_id') ? Airport::where('id', $request->input('station_id'))->first() : null;

        $newValues = [
            'Employee' => $NewEmployee ? ucwords($NewEmployee->name) : 'N/A',
            'Station' => $NewAirport ? $NewAirport->iata_code : 'N/A',
            'Date' => $request->filled('date') ? Carbon::parse($request->input('date'))->format('Y-m-d') : 'N/A',
            'Clock In' => $request->filled('clock_in') ? Carbon::parse($request->input('clock_in'))->format('H:i') : 'N/A',
            'Clock Out' => $request->filled('clock_out') ? Carbon::parse($request->input('clock_out'))->format('H:i') : 'N/A',
            'Reason' => $request->filled('reason') ? $request->input('reason') : 'N/A',
            'Remark' => $request->filled('remarks') ? $request->input('remarks') : 'N/A',
        ];


        $changedValues = [];
        foreach ($newValues as $key => $newValue) {
            if ($oldValues[$key] != $newValue) {
                $changedValues[] = [
                    'key' => $key,
                    'old_value' => $oldValues[$key],
                    'new_value' => $newValue
                ];
            }
        }


        if (!empty($changedValues)) {
            $module = Module::where('name', 'Attendance')->first();


            $previousValues = [];
            $updatedValues = [];

            foreach ($changedValues as $change) {
                $previousValues[] = [
                    'key' => $change['key'],
                    'value' => $change['old_value']
                ];

                $updatedValues[] = [
                    'key' => $change['key'],
                    'value' => $change['new_value']
                ];
            }

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'createdValue' =>  $previousValues,
                    'updatedValue' =>   $updatedValues,
                    'name' =>  '',
                    'staffId' => $NewEmployee->id,
                ]
            );
        }


        $attendance->employee_id = $request->employee_id;
        $attendance->station_id = $request->station_id;
        $attendance->date = $request->date;
        $attendance->time_in = $request->clock_in;
        $attendance->time_out = $request->clock_out;
        $attendance->reason = $request->reason;
        $attendance->remarks = $request->remarks;
        $attendance->updated_by = Auth::user()->id;
        $attendance->updated_by_time = now();
        $attendance->save();

        Flasher::addSuccess('Attendance record updated');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
    }

    public function getAttendanceData(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        $query = StaffAttendance::with([
            'employee:id,name',
            'station:id,iata_code'
        ])
            ->whereIn('station_id', $AuthEmployeeAirportIds)
            ->orderBy('date', 'asc')
            ->orderBy('employee_id', 'asc');

        if ($request->has('employee_id') && $request->employee_id != '') {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->has('airport_id') && $request->airport_id != '') {
            $query->where('station_id', $request->airport_id);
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
            'time_out_ip' => $attendance->time_out_ip,
            'time_out_device' => $attendance->time_out_device,
            'time_out_latitude' => $attendance->time_out_latitude,
            'time_out_longitude' => $attendance->time_out_longitude,
            'time_out_regionName' => $attendance->time_out_regionName,
            'time_out_cityName' => $attendance->time_out_cityName,
            'time_out_used_proxy' => $attendance->time_out_used_proxy,
        ]);
    }
}
