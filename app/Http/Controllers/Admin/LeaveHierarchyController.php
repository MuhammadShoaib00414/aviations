<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LeaveHierarchy;
use App\Models\Department;
use App\Models\Position;



class LeaveHierarchyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        // $positions = Position::with('department', 'employees')->get();
        // $departments = Department::all(); // Assuming you need to pass departments for the dropdown
        $leaveHierarchy = LeaveHierarchy::all()->keyBy('position_id'); // Group by position_id for easy access

        $positions = Position::with('department')->orderBy('name',)->get();
        $departments = Department::all(); // Assuming you need to pass departments for the dropdown

        return view('pages.apps.leave-hierarchy.index', compact('positions', 'departments', 'leaveHierarchy'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());
        // Find the position or fail
        $position = Position::findOrFail($id);
        // Validate the incoming request data
        // $request->validate([
        //     'leave_approved_by' => 'nullable|exists:hrm_employees,id',
        //     'final_approver' => 'nullable|exists:hrm_employees,id',
        //     'leave_override' => 'nullable|exists:hrm_employees,id',
        // ]);

        // Retrieve or create the LeaveHierarchy instance
        $leaveHierarchy = LeaveHierarchy::firstOrNew(['position_id' => $position->id]);

        // Update fields based on request data
        if ($request->has('leave_approved_by')) {
            $leaveHierarchy->leave_approved_by = $request->leave_approved_by;
        }

        if ($request->has('final_approver')) {
            $leaveHierarchy->final_approver = $request->final_approver;
        }

        if ($request->has('leave_override')) {
            $leaveHierarchy->leave_override = $request->leave_override;
        }

        // Set additional fields
        $leaveHierarchy->user_id = \Auth::id();
        $leaveHierarchy->position_id = $request->position_id ?? $position->id; // Ensure position_id is set

        // Update department_id if position_id is provided
        if ($request->position_id) {
            $leaveHierarchy->department_id = $position->department_id;
        }

        // Save the updated LeaveHierarchy instance
        $leaveHierarchy->save();

        // Redirect with success message
        return redirect()->back()->with('success', 'Position and Leave Hierarchy updated successfully.');
    }

    public function updatePositionName(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Find the position by ID
        $position = Position::findOrFail($id);

        // Update the position name
        $position->name = $request->input('name');

        // Save the changes
        $position->save();

        // Redirect or return a response
        return redirect()->back()->with('success', 'Position name updated successfully.');
    }





    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
