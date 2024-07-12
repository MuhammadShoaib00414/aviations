<?php

namespace App\Http\Controllers\HRM;

use App\Models\HRM\Department;
use App\Models\HRM\Designation;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class DesignationController extends Controller
{
    public function index()
    {

        if (\Auth::user()->can('Manage Designation')) {
            $designations = Designation::where('created_by',\Auth::user()->id)->with('department')->get();

            $departments = Department::where('created_by',\Auth::user()->id)->get();
            $departments = $departments->pluck('name', 'id');
            $disgnated_approvels = Employee::with(['designation', 'branch'])->where('designated_approver', 1)->pluck('name', 'id');

            return view('pages.apps.hr-module.designation.index', compact('designations','departments','disgnated_approvels'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('Create Designation')) {
            $departments = Department::where('created_by',\Auth::user()->id)->get();
            $departments = $departments->pluck('name', 'id');

            return view('pages.apps.hr-module.designation.create', compact('departments'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function store(Request $request)
    {
        // dd($request->all());

        if (\Auth::user()->can('Create Designation')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'department_id' => 'required',
                    'name' => 'required|max:20',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $designation                = new Designation();
            $designation->department_id = $request->department_id;
            $designation->name          = $request->name;
            $designation->created_by    = \Auth::user()->id;

            $designation->save();
            session()->flash('success', 'Designation  successfully created.');

            return redirect()->route('hr.designation.index')->with('success', __('Designation  successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show(Designation $designation)
    {
        return redirect()->route('designation.index');
    }

    public function edit(Designation $designation)
    {

        if (\Auth::user()->can('Edit Designation')) {
            if ($designation->created_by == \Auth::user()->creatorId()) {

                $departments = Department::where('id', $designation->department_id)->first();
                $departments = $departments->pluck('name', 'id');
                $disgnated_approvels = Employee::with(['designation', 'branch'])->where('designated_approver', 1)->pluck('name', 'id');

                return view('designation.edit', compact('designation', 'departments', 'disgnated_approvels'));
            } else {
                return response()->json(['error' => __('Permission denied.')], 401);
            }
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function update(Request $request, Designation $designation)
    {

        if (\Auth::user()->can('Edit Designation')) {
            if ($designation->created_by == \Auth::user()->id) {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'department_id' => 'required',
                        'name' => 'required|max:20',
                    ]
                );
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }
                $designation->name          = $request->name;
                $designation->second_approvel = $request->second_approvel;
                $designation->third_approvel = $request->third_approvel;
                $designation->fourth_approvel = $request->fourth_approvel;
                $designation->save();
                session()->flash('success', 'Designation  successfully created.');

                return redirect()->route('hr.designation.index')->with('success', __('Designation  successfully updated.'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy(Designation $designation)
    {
        if (\Auth::user()->can('Delete Designation')) {
            $employee     = Employee::where('designation_id', $designation->id)->get();
            if (count($employee) == 0) {
                if ($designation->created_by == \Auth::user()->creatorId()) {
                    $designation->delete();

                    return redirect()->route('designation.index')->with('success', __('Designation successfully deleted.'));
                } else {
                    return redirect()->back()->with('error', __('Permission denied.'));
                }
            } else {
                return redirect()->route('designation.index')->with('error', __('This designation has employees. Please remove the employee from this designation.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
