<?php

namespace App\Http\Controllers;

use App\DataTables\AircraftTypeDataTable;
use App\Models\Admin\AircraftType;
use Illuminate\Http\Request;

class AircraftTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(AircraftTypeDataTable $dataTable)
    {
        return  $dataTable->render('pages.apps.aircraft-type.list');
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
    public function show(AircraftType $aircraftType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AircraftType $aircraftType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AircraftType $aircraftType)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AircraftType $aircraftType)
    {
        //
    }
}
