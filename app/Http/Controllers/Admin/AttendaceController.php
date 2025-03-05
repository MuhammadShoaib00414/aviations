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
use Yajra\DataTables\Facades\DataTables;


class AttendaceController extends Controller
{

    //
    public function storeTimeIn(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();



//        $ip = "51.158.61.253";
        $ip = $request->ip();

//        if (self::checkVpn($ip)) {
//            Flasher::addError('You are using a VPN or proxy. Please disable it to record your time in.');
//            return response()->json([
//                'flasher' =>Flasher::render(),
//                'success' => false,
//            ]);
//        }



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

        $ip = $request->ip();

        if (self::checkVpn($ip)) {
            Flasher::addError('You are using a VPN or proxy. Please disable it to record your time in.');
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => false,
            ]);
        }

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

    public function attendanceReport(Request $request)
    {
        $attendances = StaffAttendance::with('employee')
            ->orderBy('employee_id', 'asc')
            ->get()
            ->groupBy(function ($attendance) {
                return $attendance->date . '_' . $attendance->employee_id;
            });
        return view('pages.apps.attendance.index', compact('attendances'));
    }



    // Get Attendance Report in Profile

    public function getAttendanceProfileData(Request $request)
    {
        $user_id = Auth::user()->id;
        $employee = Employee::where('user_id', $user_id)->select('id')->first();


        $data = StaffAttendance::with('employee')
            ->where('employee_id', $employee->id)
            ->when(request()->has('from_date') && request()->has('to_date'), function ($query) {
                $query->whereBetween('date', [request('from_date'), request('to_date')]);
            })
            ->get();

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
            ->addColumn('attendance_info', function ($row) {
                return '<button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent">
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
            'station_id' => $attendance->station_id,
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

        $attendance->station_id = $request->station_id;
        $attendance->date = $request->date;
        $attendance->time_in = $request->clock_in;
        $attendance->time_out = $request->clock_out;
        $attendance->reason = $request->reason;
        $attendance->remarks = $request->remarks;
        $attendance->save();

        Flasher::addSuccess('Attendance record updated successfully');
        return response()->json([
            'flasher' =>Flasher::render(),
            'success' => true,
        ]);


    }





//    public function getAttendanceData(Request $request)
//    {
//        if ($request->ajax()) {
//            $attendances = StaffAttendance::with('employee')
//                ->orderBy('employee_id', 'asc')
//                ->get()
//                ->groupBy(function ($attendance) {
//                    return $attendance->date . '_' . $attendance->employee_id;
//                });
//
//            $flattenedData = [];
//            foreach ($attendances as $group) {
//                foreach ($group as $index => $row) {
//                    $flattenedData[] = [
//                        'id' => $row->id,
//                        'date' => $row->date,
//                        'day' => date('l', strtotime($row->date)),
//                        'staff_name' => $row->employee->name ?? 'N/A',
//                        'station' => 'FRA' ?? 'N/A',
//                        'time_in' => $row->time_in,
//                        'time_out' => $row->time_out,
//                        'total_hours' => $row->time_in && $row->time_out ? round((strtotime($row->time_out) - strtotime($row->time_in)) / 3600, 2) : 'N/A',
//                        'updated_by' => $row->updated_by ?? '-',
//                        'updated_at' => $row->updated_at ? date('Y-m-d H:i:s', strtotime($row->updated_at)) : '-',
//                        'attendance_info' => '<button data-bs-toggle="modal" data-bs-target="#deviceInfo" class="outline-0 border-0 bg-transparent">
//                                            <i class="fa-solid fa-circle-info mt-3" style="color: rgb(71, 69, 69) !important"></i>
//                                         </button>',
//                        'action' => '<div class="btn-group btn-group-sm" role="group">
//                                        <button class="editBtn rounded-start w-45px h-20px">Edit</button>
//
//                                        <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
//
//                                </div>',
//                        'rowspan' => $index === 0 ? count($group) : 0 // Only the first entry of each group gets rowspan
//                    ];
//                }
//            }
//
//            return response()->json(['data' => $flattenedData]);
//        }
//    }





//    public function getAttendanceData(Request $request)
//    {
//        $attendances = StaffAttendance::with('employee')->get()->groupBy('date');
//
//        $formattedAttendances = $attendances->map(function ($attendanceGroup, $groupKey) {
//            $first = $attendanceGroup->first();
//            $rowspan = $attendanceGroup->count();
//
//            return [
//                'id' => $first->id,
//                'date' => $first->date,
//                'day' => date('l', strtotime($first->date)),
//                'rowspan' => $rowspan,
//                'records' => $attendanceGroup->map(function ($attendance) {
//                    return [
//                        'employee_name' => $attendance->employee->name ?? 'N/A',
//                        'station' => $attendance->station ?? 'N/A',
//                        'time_in' => $attendance->time_in ?? 'N/A',
//                        'time_out' => $attendance->time_out ?? 'N/A',
//                        'hours_worked' => ($attendance->time_in && $attendance->time_out)
//                            ? number_format((strtotime($attendance->time_out) - strtotime($attendance->time_in)) / 3600, 2)
//                            : 'N/A',
//                        'updated_by' => $attendance->updated_by ?? 'N/A',
//                        'updated_at' => $attendance->updated_at ? $attendance->updated_at->format('Y-m-d H:i:s') : 'N/A',
//                        'attendance_info' => '<button data-bs-toggle="modal" data-bs-target="#deviceInfo" class="outline-0 border-0 bg-transparent">
//                                            <i class="fa-solid fa-circle-info mt-3" style="color: rgb(71, 69, 69) !important"></i>
//                                         </button>',
//                        'action' => '<div class="btn-group btn-group-sm" role="group">
//                                        <button class="editBtn rounded-start w-45px h-20px">Edit</button>
//
//                                        <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
//
//                                </div>',
//
//                    ];
//                })->values(),
//            ];
//        })->values();
//
//        return response()->json($formattedAttendances);
//    }



    public function getAttendanceData()
    {
        $attendances = StaffAttendance::with('employee')
            ->orderBy('employee_id', 'asc')
            ->get()
            ->groupBy(function ($attendance) {
                return $attendance->date . '_' . $attendance->employee_id;
            });


        $html = view('pages.apps.attendance.partials.attendance_rows', compact('attendances'))->render();

        return response()->json(['html' => $html]);
    }






}
