<?php

namespace App\Http\Controllers\HRM;

use App\Models\HRM\Branch;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
class LocationController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('Manage Branch')) {
            $branches = Branch::get();
            return view('pages.apps.hr-module.locations.index', compact('branches'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }



    public function create()
    {

        if (\Auth::user()->can('Create Branch')) {
            return view('branch.create');
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function store(Request $request)
    {
        // dd(\Auth::user()->can('Create Branch'));
        if (\Auth::user()->can('Create Branch')) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $branch             = new Branch();
            $branch->name       = $request->name;
            $branch->created_by = \Auth::user()->id;
            $branch->save();

            return redirect()->route('hr.location.index')->with('success', __('Branch  successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show(Branch $branch)
    {
        return redirect()->route('location.index');
    }

    public function edit(Branch $branch)
    {
        if (\Auth::user()->can('Edit Branch')) {
            if ($branch->created_by == \Auth::user()->creatorId()) {

                return view('branch.edit', compact('branch'));
            } else {
                return response()->json(['error' => __('Permission denied.')], 401);
            }
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('Edit Branch')) {
            $branch = Branch::findOrFail($id);

            // if ($branch->created_by == \Auth::user()->creatorId()) {
                // dd( $branch);
                $validator = \Validator::make($request->all(), [
                    'name' => 'required',
                ]);

                if ($validator->fails()) {
                    return response()->json(['error' => $validator->errors()->first()], 400);
                }

                $branch->name = $request->name;
                $branch->created_by = \Auth::user()->id;
                $branch->save();

                return response()->json(['message' => 'Branch successfully updated.']);
            } else {
                return response()->json(['error' => 'Permission denied.'], 403);
            }
        // } else {
        //     return response()->json(['error' => 'Permission denied.'], 403);
        // }
    }


    public function destroy(Branch $branch , $id)
    {

        if (\Auth::user()->can('Delete Branch')) {
            // if ($branch->created_by == \Auth::user()->creatorId()) {

            //     Branch::where('id', $id)->delete();

            //     $employee     = Employee::where('branch_id', $id)->get();

            //     if (count($employee) == 0) {
            //         $department = Department::where('branch_id', $branch->id)->first();
            //         if (!empty($department)) {
            //             $designation = Designation::where('department_id', $department->id)->first();
            //         }
            //         if (isset($department)) {
            //             Designation::where('department_id', $department->branch_id)->delete();
            //             $department->delete();
            //         }
            //         if (isset($designation)) {
            //             Designation::where('department_id', $department->branch_id)->delete();
            //             $designation->delete();
            //         }
            //         $branch->delete();
            //     } else {
            //         return redirect()->route('hr.location.index')->with('error', __('This branch has employees. Please remove the employee from this branch.'));
            //     }

            //     return redirect()->route('hr.location.index')->with('success', __('Branch successfully deleted.'));
            // } else {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
            $location = Branch::findOrFail($id);

            $location->delete();

            return response()->json(['success' => __('Branch successfully deleted.')]);

            // return redirect()->route('hr.location.index')->with('success', __('Branch successfully deleted.'));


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
