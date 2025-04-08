<?php

namespace App\Http\Controllers\HRM;

use Carbon\Carbon;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\HRM\Shift;
use App\Models\Department;
use App\Models\SubDepartment;
use App\Models\Designation;
use Illuminate\Http\Request;
use App\Models\HRM\Condition;
use Flasher\Laravel\Facade\Flasher;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class DepartmentController extends Controller
{
    public function index()
    {
        // dd('sa');
        // if (\Auth::user()->can('Manage Department')) {
        $departments = Department::get();
        $department = Department::first();
        $branch = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');

        return view('pages.apps.Department.index', compact('departments', 'department', 'branch'));
        // } else {
        // return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function create()
    {
        if (\Auth::user()->can('Department Create')) {
            $branch = Branch::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');

            return view('department.create', compact('branch'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'library' => 'nullable|boolean',
            'sub_department' => 'nullable|boolean',
            'sub_department_name' => 'nullable|string|max:255',
        ]);

        $department = new Department();
        $department->name = $request->name;
        $department->abbr = $request->abbr;
        $department->library = $request->has('library');
        $department->sub_department = $request->has('sub_department');

        $department->save();

        // Check if sub_department is true and sub_department_name is provided
        if ($department->sub_department && $request->filled('sub_department_name')) {
            $subDepartment = new SubDepartment();
            $subDepartment->department_id = $department->id;
            $subDepartment->name = $request->sub_department_name;
            $subDepartment->save();
        }

        return redirect()->back()->with('success', 'Department added successfully!');
    }

    public function show(Department $department)
    {
        return redirect()->route('department.index');
    }

    public function edit($id)
    {
        $department = Department::with('subDepartments')->find($id);
        if (!$department) {
            return response()->json(null, 404);
        }

        return response()->json([
            'id' => $department->id,
            'name' => $department->name,
            'abbr' => $department->abbr,
            'library' => (bool) $department->library,
            'sub_department' => $department->subDepartments->isNotEmpty(), // True if there are sub-departments
            'sub_departments' => $department->subDepartments->pluck('name'), // Returns an array of sub-department names
        ]);
    }

    public function update(Request $request, $id)
    {
//         dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $department = Department::findOrFail($id);
        $department->name = $request->name;
        $department->abbr = $request->abbr;
        $department->library = $request->has('library');
        $department->sub_department = $request->has('sub_department');
        $department->save();

        if ($department->sub_department == "1" && $request->filled('sub_department_name')) {
            if ($department->sub_department == "1") {
                $subDepartment = $department->subDepartments()->first();

                if ($subDepartment) {
                    $subDepartment->name = $request->sub_department_name;
                    $subDepartment->save();
                } else {
                    $subDepartment = new SubDepartment();
                    $subDepartment->department_id = $department->id;
                    $subDepartment->name = $request->sub_department_name;
                    $subDepartment->save();
                }
            }
        }elseif ($request->sub_department == "0") {
            $subDepartment = $department->subDepartments()->first();
            if ($subDepartment) {
                $subDepartment->delete();
            }

            Department::where('id', $id)->update(['sub_department' => 0]);
        }

        return redirect()->back()->with('success', 'Department updated successfully!');
    }

    public function destroy($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();

        return redirect()->back()->with('success', 'Department deleted successfully!');
    }


    public function shift_index()
    {
        // Fetch all the shift records from the database
        $shifts = Shift::all();
        return view('pages.apps.hr-module.shifts.index', compact('shifts'));
    }

    public function shift_store(Request $request)
    {
        // Use the validator to handle validation for AJAX requests
        $validator = Validator::make($request->all(), [
            'shift_name' => 'required|string|max:255',
            'shift_type' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' =>  'required|date_format:H:i',

        ]);

        // Return validation errors if validation fails
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $start_time = Carbon::createFromFormat('H:i', $request->start_time)->format('H:i');
        $end_time = Carbon::createFromFormat('H:i', $request->end_time)->format('H:i');
        // Store the shift in the database
        $shift = Shift::create([
            'shift_name' => $request->shift_name,
            'shift_type' => $request->shift_type,
            'start_time' => $start_time,
            'end_time' => $end_time,
            'status' => 'active',
            'user_name' => auth()->user()->name,
        ]);
        // Add success message to the flasher
        Flasher::addSuccess('Shift created successfully!');

        return response()->json([
            'success' => true,
            'flasher' => Flasher::render(), // Render the flasher script
        ]);
        // Return success response
        // return redirect()->route('hr.shift.index')->with('success', 'Shift created successfully!');
    }

    public function shift_update(Request $request, $id)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'shift_name' => 'required|string|max:255',
            'shift_type' => 'required|string|max:255',
            // 'start_time' => 'required|date_format:Y-m-d H:i',
            // 'end_time' => 'required|date_format:Y-m-d H:i|after:start_time',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $shift = Shift::findOrFail($id);
        $shift->update([
            'shift_name' => $request->shift_name,
            'shift_type' => $request->shift_type,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return response()->json(['success' => 'Shift updated successfully!']);
    }

    public function shift_destroy($id)
    {
        $shift = Shift::findOrFail($id);
        $shift->delete(); // Soft delete
        return redirect()->back()->with('success', 'Shift deleted successfully.');
    }

    public function condition_store(Request $request)
    {
        $request->validate([
            'condition_name' => 'required|string|max:255',
        ]);
        $condition = Condition::create([
            'name' => $request->input('condition_name'),
            'user_name' => auth()->user()->name,
        ]);

        session()->flash('success', 'Condition successfully added!');

        Flasher::addSuccess('Condition successfully added!');

        return response()->json([
            'id' => $condition->id,
            'flasher' => Flasher::render(),

            'name' => $condition->name,
            'message' => 'Condition successfully added!'
        ]);
    }
    public function getConditionsData()
    {
        $conditions = Condition::select('id', 'name')->get();
        return response()->json(['data' => $conditions]);
    }


    public function condition_update(Request $request, $id)
    {
        $request->validate([
            'condition_name' => 'required|string|max:255',
        ]);

        $condition = Condition::findOrFail($id);
        $condition->update([
            'name' => $request->input('condition_name'),
        ]);

        // return response()->json(['message' => 'Condition updated successfully!']);
        session()->flash('success', 'Condition successfully updated!');

        return response()->json([
            'id' => $condition->id,
            'name' => $condition->name,
            'message' => 'Condition Successfully updated!'
        ]);
    }
}
