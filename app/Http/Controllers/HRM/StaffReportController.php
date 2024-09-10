<?php

namespace App\Http\Controllers\HRM;

use App\Http\Controllers\Controller;
use App\Models\Admin\LicenseApproval;
use App\Models\HRM\AttachLicense;
use App\Models\HRM\Employee;
use Illuminate\Http\Request;

class StaffReportController extends Controller
{
    public function index()
    {
        $hrm_employees = Employee::with(['position', 'department', 'user.airport'])->get();

        $license_approvals = LicenseApproval::all();
        return view('pages.apps.hr-module.Staff-Report.Staff-Reports', compact('hrm_employees', 'license_approvals'));
    }
    public function updateLicenseDate(Request $request)
    {

        $formattedDate = \Carbon\Carbon::createFromFormat('Y-m-d', $request->date)->format('Y-m-d');

        $request->validate([
            'license_id' => 'required|integer',
            'employee_id' => 'required|integer',
            'field' => 'required|string|in:doi,dex',
             'date' => 'required|date_format:Y-m-d'
        ]);

        $license = AttachLicense::where('license_id', $request->license_id)
            ->where('employee_id', $request->employee_id)
            ->first();

        if (!$license) {
            $license = new AttachLicense();
            $license->license_id = $request->license_id;
            $license->employee_id = $request->employee_id;
            $license->status = 'Pending';
        }

        $license->{$request->field} = $formattedDate;
        if (is_null($license->status)) {
            $license->status = 'Pending'; 
        }
        $license->save();

        return response()->json(['success' => true]);
    }
}
