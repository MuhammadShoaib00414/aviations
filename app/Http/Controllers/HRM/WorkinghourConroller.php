<?php

namespace App\Http\Controllers\HRM;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\HRM\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WorkinghourConroller extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('Manage Branch')) {
            // Retrieve the settings from the database
            $maxHour = Setting::where('name', 'max_hour')->value('value');
            $minHours = Setting::where('name', 'min_hours')->value('value');
            // Now you can use $maxHour and $minHours in your controller logic
            // For example:
            // dd($maxHour);
            return view('pages.apps.hr-module.workingHours.index', [
                'maxHour' => $maxHour,
                'minHours' => $minHours,
            ]);
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function store(Request $request)
    {

        // dd($request->all());
        if (\Auth::user()->can('Edit Branch')) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'max_hour' => 'required',
                    'min_hours' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            // Update the settings in the database
            Setting::where('name', 'max_hour')->update(['value' => $request->max_hour]);
            Setting::where('name', 'min_hours')->update(['value' => $request->min_hours]);

            session()->flash('success', 'Working hours updated successfully!');

            // return response()->json(['message' => 'working hours successfully updated.']);

            return redirect()->route('hr.working-hours.index')->with('success', __('working hours successfully updated.'));

        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy(Branch $branch)
    {
        if (\Auth::user()->can('Delete Branch')) {
            if ($branch->created_by == \Auth::user()->creatorId()) {
                $employee     = Employee::where('branch_id', $branch->id)->get();
                if (count($employee) == 0) {
                    $department = Department::where('branch_id', $branch->id)->first();
                    if (!empty($department)) {
                        $designation = Designation::where('department_id', $department->id)->first();
                    }
                    if (isset($department)) {
                        Designation::where('department_id', $department->branch_id)->delete();
                        $department->delete();
                    }
                    if (isset($designation)) {
                        Designation::where('department_id', $department->branch_id)->delete();
                        $designation->delete();
                    }
                    $branch->delete();
                } else {
                    return redirect()->route('branch.index')->with('error', __('This branch has employees. Please remove the employee from this branch.'));
                }

                return redirect()->route('branch.index')->with('success', __('Branch successfully deleted.'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function getdepartment(Request $request)
    {
        if ($request->branch_id == 0) {
            $departments = Department::get()->pluck('name', 'id')->toArray();
        } else {
            $departments = Department::where('branch_id', $request->branch_id)->get()->pluck('name', 'id')->toArray();
        }

        return response()->json($departments);
    }

    public function getemployee(Request $request)
    {
        if (in_array('0', $request->department_id)) {
            $employees = Employee::get()->pluck('name', 'id')->toArray();
        } else {
            $employees = Employee::whereIn('department_id', $request->department_id)->get()->pluck('name', 'id')->toArray();
        }

        return response()->json($employees);
    }
}
