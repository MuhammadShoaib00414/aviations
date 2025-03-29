<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\SubDepartment;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::with('employees')->get();
        return view('pages.apps.Department.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('departments.create');
    }
    /**
     * Store a newly created resource in storage.
     */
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
        $request->validate([
            'name' => 'required|string|max:255',
            'library' => 'nullable|boolean',
            'sub_department' => 'nullable|boolean',
            'sub_department_name' => 'nullable|string|max:255',
        ]);

        $department = Department::findOrFail($id);
        $department->name = $request->name;
        $department->abbr = $request->abbr;
        $department->library = $request->has('library');
        $department->sub_department = $request->has('sub_department');
        $department->save();

        if ($department->sub_department) {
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

        return redirect()->back()->with('success', 'Department updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    // Soft delete a department
    public function destroy($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();

        return redirect()->back()->with('success', 'Department deleted successfully!');
    }
    public function getSubDepartments($id)
    {
        $subDepartments = SubDepartment::where('department_id', $id)->get();

        return response()->json($subDepartments->map(function ($subDepartment) {
            return [
                'id' => $subDepartment->id,
                'name' => $subDepartment->name,
                'position' => $subDepartment->position,
                'updated_at' => $subDepartment->updated_at,
            ];
        }));
    }

    public function storesubdepartments(Request $request, $departmentId)
    {

        // Validate incoming request
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            // Add more validation rules as needed
        ]);

        // Assuming you have a Department and Subdepartment model relationship
        $department = Department::findOrFail($departmentId);

        // Create new sub-department
        $subdepartment = new Subdepartment();
        $subdepartment->department_id =$departmentId;
        $subdepartment->name = $validatedData['name'];
        $subdepartment->position =$request->position;
        // Assign other attributes as needed
        $subdepartment->save();

        return redirect()->back()->with('success', 'Sub Department Created successfully!');

    }
    public function destroySubdepartment($id)
    {
            $subDepartment = SubDepartment::findOrFail($id);
            $subDepartment->delete();
            return redirect()->back()->with('success', 'Sub-department deleted successfully');
    }
    public function updatesubdepartment(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
        ]);

        $subDepartment = SubDepartment::findOrFail($id);
        // dd($subDepartment);

        $subDepartment->name = $request->input('name');
        $subDepartment->position = $request->input('position');
        $subDepartment->save();

        return redirect()->back()->with('success', 'Sub-department updated successfully.');

    }

}
