<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role as ModelsRole;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {

        $positions = Position::with('department' , 'role')->orderBy('name')->get();
        $departments = Department::all(); // Assuming you need to pass departments for the dropdown
//        $roles = ModelsRole::all();
         $roles = DB::table('hrm_roles')->select('id', 'name')->get();



//        $filteredRoles = $roles->filter(function ($role) {
//            return !preg_match('/ [A-Za-z]+ [A-Za-z]+$/', $role->name) && $role->name !== 'Super Admin';
//        });
        return view('pages.apps.Department.inner-position', compact('positions', 'departments' , 'roles'));
    }

    public function SepratePositions(Request $request, $id)
    {
        // Retrieve positions that belong to the specified department
        $positions = Position::with('department')->where('department_id', $id)->get();

        // Retrieve all departments, assuming you need this for the dropdown
        $departments = Department::all();

        $roles = DB::table('hrm_roles')->select('id', 'name')->get();
        // Pass the filtered positions and departments to the view
        return view('pages.apps.Department.inner-position', compact('positions', 'departments','roles'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd( $request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'department' => 'required|integer',
            'type' => 'required|string|max:255',
            'is_head' => 'nullable|boolean',
            'role_id' => 'nullable',
        ]);

        $position = new Position();
        $position->name = $request->input('name');
        $position->department_id = $request->input('department');
        $position->type = $request->input('type');
        $position->is_head = $request->has('is_head');
        $position->role_id = $request->has('role_id');
        $position->save();

        return redirect()->back()->with('success', 'Position added successfully.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Request $request,Position $position ,$id)
    {

        $position =  Position::find($id);
//        dd($position);

        return response()->json($position);
    }

    public function update(Request $request, Position $position,$id)
    {

        $position =  Position::find($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'type' => 'required|string',
            'is_head' => 'nullable|boolean',
            'role_id' => 'nullable',
        ]);

        // Set default value of 'is_head' to 0 if not present in request
        $data = $request->only('name', 'department_id', 'type' , 'role_id');
        $data['is_head'] = $request->input('is_head', 0);

        $position->update($data);

        return redirect()->back()->with('success', 'Position updated successfully');
    }

    public function destroy(Position $position,$id)
    {
        // $position->delete();
        $department = Position::findOrFail($id);
        $department->delete();


        return redirect()->back()->with('success', 'Position deleted successfully');
    }
    public function updateReportTo(Request $request, $id)
    {
        // Validate request
        $request->validate([
            'report_to' => 'nullable|exists:positions,name',
            'alternate_report_to' => 'nullable|exists:positions,name',
        ]);

        // Find the position
        $position = Position::find($id);
        if (!$position) {
            return redirect()->back()->with('error', 'Position not found');
        }

        // Update report_to field
        if ($request->has('report_to')) {
            $position->report_to = $request->report_to ?: null;
        }

        // Update alternate_report_to field
        if ($request->has('alternate_report_to')) {
            $position->alternate_report_to = $request->alternate_report_to ?: null;
        }

        // Save the updated position
        $position->save();

        return redirect()->back()->with('success', 'Report to updated successfully')->with('reload', true);
    }


}
