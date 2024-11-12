<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Position;

class OrganizationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $positions = Position::with('employees')->get()->groupBy('is_head');

        $departments = Department::all();


        $heads = $positions->get(1) ?? collect();
        $others = $positions->get(0) ?? collect();
        $id = 'all';

        return view('pages.apps.Department.inner-organisation', compact('heads', 'others', 'departments','id'));
    }

    public function SeprateOrganisation(Request $request, $id = null)
    {
        // Fetch positions based on department_id or get all positions if 'All' is selected
        if ($id === 'all' || $id === null) {
            $positions = Position::with('employees')->get()->groupBy('is_head');
        } else {
            $positions = Position::with('employees')
                ->where('department_id', $id)
                ->get()
                ->groupBy('is_head');
        }

        // Fetch all departments
        $departments = Department::all();
// dd($positions);
        // Group heads and others
        $heads = $positions->get(1) ?? collect();
        $others = $positions->get(0) ?? collect();

        // Pass the current department ID to the view
        return view('pages.apps.Department.inner-organisation', compact('heads', 'others', 'departments', 'id'));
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
