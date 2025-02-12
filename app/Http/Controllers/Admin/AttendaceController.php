<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\StaffAttendance;
use App\Models\HRM\Employee;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AttendaceController extends Controller
{
    //
    public function storeTimeIn(Request $request)
    {


        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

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

        $existingRecord = StaffAttendance::where('employee_id', $employee->id)
            ->where('date', $date)
            ->exists(); // Check if a record exists

        return response()->json([
            'time_in_exists' => $existingRecord // Returns true if Time In exists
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




}
