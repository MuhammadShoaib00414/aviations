<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\MasterAircraftType;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use App\Models\Admin\SubFleet;
use Yajra\DataTables\Facades\DataTables;

class AircraftTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = AircraftType::orderBy('id')->get();
            return DataTables::of($data)
                ->addColumn('airline', function ($row) {
                    $airline = "-";
                    if (!empty($row->airline)) {

                            $name = $row->airline->name;
                            // if (strlen($name) > 2) {
                            //     $name = substr($name, 0, 30) . '...';
                            // }
                       


                        $airline = $name.' | '.$row->airline->iata.' | '.$row->airline->icao;
                    }
                    return $airline;
                })
                ->addColumn('sub_fleet', function ($row) {
                    $sub_fleet = "-";
                    if (!empty($row->sub_fleet)) {
                        $sub_fleet = $row->sub_fleet->name;
                    }
                    return $sub_fleet;
                })
                ->rawColumns(['airline','sub_fleet'])
                ->make(true);
        }

        $airlines = Airline::select('id','name','iata','icao')->get();
        $master_aircraft_types = MasterAircraftType::select('id','name','iata','icao')->get();
        $sub_fleets = SubFleet::select('id','name')->get();
        $data   =   [
            'airlines'  =>  $airlines,
            'master_aircraft_types' => $master_aircraft_types,
            'sub_fleets'    =>  $sub_fleets,
        ];
        return view('pages.apps.aircraft-type.index',$data);
    }

    public function masterAircraftTypeDetails(Request $request)
    {
        try {
            $id = $request->aircraft_type_master_id;
            $masterAircrafttype = MasterAircraftType::findOrFail($id);
            return response()->json($masterAircrafttype);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Master aircraft not found'], 404);
        }
    }

    public function subFleetSave(Request $request)
    {
        $sf = SubFleet::create([
            'name'  =>  $request->sub_fleet_name,
            'created_by'    =>  auth()->user()->id??0,
        ]);

        $sub_fleets =  SubFleet::all();
        $response = "<option selected disabled value=''>Select Sub Fleet</option>";
        if (isset($sub_fleets) && count($sub_fleets) > 0) {
            foreach ($sub_fleets as $key => $sub_fleet) {
                $sltd = "";
                if ($sf->id == $sub_fleet->id) {
                    $sltd = "selected";
                }
                $response .= "<option $sltd  value='".$sub_fleet->id."'>".$sub_fleet->name  ."</option>";
            }
        }
        return $response;
    }


    public function save(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'airline_id'    =>  'required',
                'aircraft_type_master_id'    =>  'required',
                'name' => 'required|string',
                'iata' => 'required|string',
                'icao' => 'required|string',
                'f' => 'nullable|integer',
                'c' => 'nullable|integer',
                'w' => 'nullable|integer',
                'y' => 'nullable|integer',
                'fcmMin' => 'nullable|string',
                'fcmPolicy' => 'nullable|string',
                'ccmMin' => 'nullable|string',
                'ccmPolicy' => 'nullable|string',
            ]);

            AircraftType::create([
                'name'  =>  $request->name,
                'airline_id'  =>  $request->airline_id,
                'aircraft_type_master_id'  =>  $request->aircraft_type_master_id,
                'iata_name'  =>  $request->iata,
                'icao'  =>  $request->icao,
                'sub_fleet_id'  =>  $request->sub_fleet_id,
                'config_a'  =>  $request->f,
                'config_c'  =>  $request->c,
                'config_w'  =>  $request->w,
                'min_ccm'  =>  $request->ccmMin,
                'policy_ccm'  =>  $request->ccmPolicy,
                'min_fcm'  =>  $request->fcmMin,
                'policy_fcm'  =>  $request->fcmPolicy,
            ]);

            return response()->json(['message' => 'Aircraft type saved successfully'], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal server error'], 500);
        }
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
