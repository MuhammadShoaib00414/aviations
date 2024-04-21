<?php

namespace App\Http\Controllers;

use App\Models\Admin\FlightNumber;
use App\Models\Admin\Flighttype;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Admin\Airline;
use Illuminate\Support\Facades\Log;
class FlightNumberController extends Controller
{
   
    public function index(Request $request)
{
    try {
        if ($request->ajax()) {
            $airlineId = $request->input('airline_id');
            $data = FlightNumber::select(
                    'flight_numbers.*',
                    'airline.name as airline_name',
                    'departure_airports.name as departure_airport_name',
                    'arrival_airports.name as arrival_airport_name',
                    'flight_types.name as flight_type_name'
                )
                ->join('airline', 'flight_numbers.airline_id', '=', 'airline.id')
                ->join('airports as departure_airports', 'flight_numbers.departure_airport_id', '=', 'departure_airports.id')
                ->join('airports as arrival_airports', 'flight_numbers.arrival_airport_id', '=', 'arrival_airports.id')
                ->join('flight_types', 'flight_numbers.flight_type_id', '=', 'flight_types.id')
                ->where('flight_numbers.airline_id', $airlineId)
                ->get();

            return DataTables::of($data)
                ->addColumn('sel', function ($row) {
                    return '<input type="checkbox" class="select-checkbox" value="' . $row->id . '">';
                })
                ->addColumn('airline_name', function ($row) {
                    return $row->airline_name;
                })
                ->addColumn('departure_airport_name', function ($row) {
                    return $row->departure_airport_name;
                })
                ->addColumn('arrival_airport_name', function ($row) {
                    return $row->arrival_airport_name;
                })
                ->addColumn('flight_type_name', function ($row) {
                    return $row->flight_type_name;
                })
                ->addColumn('actions', function ($row) {
                    return '<td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example" style="padding: 0px;">
                        <button type="button" id="editBtn_'.$row->id.'" class="editBtn" data-service-id="'.$row->id.'" style="width: 148%;">Edit</button>
                        <button type="button" id="deleteBtn_'.$row->id.'" class="deleteBtn" data-service-id="'.$row->id.'">Delete</button>
                    </div>
                    </td>';
                })
                ->addIndexColumn()
                ->rawColumns(['sel', 'actions'])
                ->make(true);
        }
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


    public function add(Request $request)
    {   
        try {
            $id = $request->input('id');
            $data = [
                'id' => $request->id,
                'flight_type_id' => $request->flight_type_id,
                'airline_id' => $request->airline_id,
                'flight_number' => $request->flight_number,
                'departure_airport_id' => $request->departure_airport_id,
                'arrival_airport_id' => $request->arrival_airport_id,
                'bound' => $request->bound,
                'duration' => $request->duration,
                'distance' => $request->distance,
            ];

            if ($id) {
                FlightNumber::where('id', $id)->update($data);
                $message = 'Flight Number updated successfully';
            } else {
             
                FlightNumber::create($data);
                $message = 'Flight Number created successfully';
            }
          

            return response()->json(['message' => 'Flight Number created successfully']);
        } catch (\Exception $e) {
         
            return response()->json(['message' => 'Error creating record: ' . $e->getMessage()], 500);
        }
    }
    public function edit($id) {
        $flightnumber = FlightNumber::find($id);
        return response()->json($flightnumber);
    }

    public function delete($id) {
        
        $flight_number = FlightNumber::find($id);
        if (!$flight_number) {
            return response()->json(['message' => 'Flight Number not found'], 404);
        }
    
        $flight_number->delete();
    
        return response()->json(['message' => 'Flight Number deleted successfully']);
    }

    public function add_flight_type(Request $request)
    {
        $request->validate([
            'name' => 'required', 
            'code' => 'required',
        ]);
    
    
        $flightType = Flighttype::create([
            'name' => $request->name,
            'code' => $request->code,
        ]);
    
    
        return response()->json(['success' => true, 'message' => 'Flight type added successfully']);
    }
    public function delete_selected(Request $request)
{
    try {
        $ids = $request->input('ids');
        FlightNumber::whereIn('id', $ids)->delete();
        return response()->json(['success' => true, 'message' => 'Selected data deleted successfully']);
    } catch (\Exception $e) {
        Log::error($e->getMessage());
        return response()->json(['success' => false, 'message' => 'Error deleting selected data']);
    }
}

   
}
