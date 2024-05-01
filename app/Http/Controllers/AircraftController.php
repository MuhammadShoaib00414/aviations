<?php

namespace App\Http\Controllers;

use App\DataTables\AircraftDataTable;
use App\Models\Admin\Aircraft;
use App\Models\Admin\MasterAircraftType;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use Yajra\DataTables\Facades\DataTables;

class AircraftController extends Controller
{
    public function index(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            $data = Aircraft::all();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('actions', function ($row) {

                    return '<a href="" class="btn btn-sm btn-primary">Edit</a>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="' . $row->id . '">Delete</button>';
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('pages.apps.aircraft.aircraft-home');
    }
    
    

    public function Aircraft_reg_index(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        $airlines = Airline::all();
        if ($request->ajax()) {
            $data = Aircraft::with('airline')->get(); 
    
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('airline_name', function ($row) {
                    if ($row->airline) {
                        return $row->airline->name;
                    } else {
                        return '';
                    }
                })
                ->addColumn('airline_iata', function ($row) {
                    if ($row->airline) {
                        return $row->airline->iata;
                    } else {
                        return '';
                    }
                })
                ->addColumn('airline_icao', function ($row) {
                    if ($row->airline) {
                        return $row->airline->icao;
                    } else {
                        return '';
                    }
                })
                // ->addColumn('actions', function ($row) {
                //     return '<a href="' . url('/show-flight') . '"><button type="button" class="blueBtn rounded-start">Show Flight</button></a>' .
                //            '<a href="' . route('admin.AircraftReg_edit', $row->id) . '" class="editBtn">Edit</a>' .
                //             '<button type="button" class="greenBtn">View</button>' .
                //            '<button type="button" class="editBtn" data-toggle="modal" data-target="#quickeditaircraft">Quick Edit</button>' .
                //            '<button type="button" class="deleteBtn rounded-end">Remove</button>';
                // })
                
                
                // ->rawColumns(['actions'])
                ->make(true);
        }
    
        return view('pages.apps.aircraft_registration.aircraft-registration-home', compact('airlines'));
    }

    public function Aircraftreg_save(Request $request)
    {
        dd($request->all());
        try {
            $validatedData = $request->validate([
             
            ]);

           

            return response()->json(['message' => 'Aircraft type saved successfully'], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }
    public function Aircraftreg_update(Request $request, $id)
    {
      
        dd($request->all());
        try {
            $validatedData = $request->validate([
               
            ]);

            $aircraftType = MasterAircraftType::findOrFail($id);


            return response()->json(['message' => 'Aircraft type updated successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }
    public function AircraftReg_edit($id)
    {
        try {
            $aircraftreg = Aircraft::findOrFail($id);
            return response()->json($aircraftreg);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aircraft not found'], 404);
        }
    }


}
