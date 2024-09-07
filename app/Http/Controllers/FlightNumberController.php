<?php

namespace App\Http\Controllers;

use App\Models\Admin\FlightNumber;
use App\Models\Admin\Flighttype;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Admin\Airline;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class FlightNumberController extends Controller
{
   
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $airlineId = $request->input('airline_id');
                $data = FlightNumber::with('airline','departureAirport','arrivalAirport')->get();
                // $data = FlightNumber::select(
                //         'flight_numbers.*',
                //         'airline.name as airline_name',
                //         'departure_airports.name as departure_airport_name',
                //         'arrival_airports.name as arrival_airport_name',
                //         'flight_types.name as flight_type_name'
                //     )
                //     ->join('airline', 'flight_numbers.airline_id', '=', 'airline.id')
                //     ->join('airports as departure_airports', 'flight_numbers.departure_airport_id', '=', 'departure_airports.id')
                //     ->join('airports as arrival_airports', 'flight_numbers.arrival_airport_id', '=', 'arrival_airports.id')
                //     ->join('flight_types', 'flight_numbers.flight_type_id', '=', 'flight_types.id')
                //     ->where('flight_numbers.airline_id', $airlineId)
                //     ->get();

                return DataTables::of($data)
                    ->addColumn('sel', function ($row) {
                        return '<input type="checkbox" class="select-fn-checkbox" value="' . $row->id . '">';
                    })
                    ->addColumn('airline_name', function ($row) {
                        $airline_name = "";
                        if (!empty($row->airline)) {
                            $airline_name =  $row->airline->name;
                        }
                        return  $airline_name;
                    })
                    ->addColumn('flight_info', function ($row) {
                            $flight_info =  $row->flight_info;
                        return  $flight_info;
                    })
                    ->addColumn('flight_type', function($row){
                        return "-";
                    })
                    ->addColumn('departure_airport', function ($row) {
                        $departure_airport = "";
                        if (!empty($row->departureAirport)) {
                            $departure_airport =  $row->departureAirport->name;
                        }
                        return  $departure_airport;
                    })
                    ->addColumn('arrival_airport', function ($row) {
                        $departure_airport = "";
                        if (!empty($row->arrivalAirport)) {
                            $departure_airport =  $row->arrivalAirport->name;
                        }
                        return  $departure_airport;
                    })
                    // ->addColumn('flight_type_name', function ($row) {
                    //     return $row->flight_type_name;
                    // })
                    ->addColumn('actions', function ($row) {
                        return '<td>
                            <div class="btn-group btn-group-sx" role="group" aria-label="Basic example" style="padding: 0px;">
                            <button type="button" id="editBtn_'.$row->id.'" class="editBtn" data-service-id="'.$row->id.'" style="width: 148%;">Edit</button>
                            <button type="button" id="deleteBtn_'.$row->id.'" class="deleteBtn deleteFlightNumber" data-id="'.$row->id.'">Delete</button>
                        </div>
                        </td>';
                    })
                    ->addIndexColumn()
                    ->rawColumns(['sel','airline_name','flight_info','flight_type','departure_airport','arrival_airport', 'actions'])
                    ->make(true);
            }
        } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function add(Request $request)
    {   
        $validator = Validator::make($request->all(),[
            'airline_id'        =>  ['required'],
            'flight_number'        =>  ['required'],
            'arrival_airport_id'        =>  ['required'],
            'arrival_airport_id'        =>  ['required'],
        ]);

        if($validator->fails()){
            $errors = $validator->errors()->toArray();
            foreach($errors as $error){
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $airline = Airline::where('id',$request->airline_id)->first();
            $flt_no = $request->flight_number;
            
            $parts = preg_split("/[\s-]+/", $flt_no, 2); 
            if (count($parts) > 1) {
                $fn     =   trim($parts[1]);
            } else {
                $fn     =   $flt_no;
            }

            $flight_info    =   $fn;
            if (!empty($airline)) {
                if (!empty($airline->iata)) {
                    $flight_info    =   $airline->iata.' '.$fn;
                } elseif (!empty($airline->icao)) {
                    $flight_info    =   $airline->icao.' '.$fn;
                }
            }

            $flight_number  =   FlightNumber::where([
                'flight_info'               =>  $flight_info,
                'airline_id'                =>  $airline->id,
                'departure_airport_id'      =>  $request->departure_airport_id,
                'arrival_airport_id'        =>  $request->arrival_airport_id,
            ])->first();

            if (empty($flight_number)) {
                $flight_number     =   FlightNumber::create([
                    'flight_number'         =>  $fn,
                    'flight_info'           =>  $flight_info,
                    'airline_id'            =>  $airline->id,
                    'departure_airport_id'  =>  $request->departure_airport_id,
                    'arrival_airport_id'    =>  $request->arrival_airport_id,
                    'bound'                 =>  $request->bound,
                    'duration'              =>  $request->duration,
                    'distance'              =>  $request->distance,
                ]);
                if (!empty($flight_number)) {
                    $reply  =   1;
                    $msg    =   "Flight number added successfully"; 
                } else {
                    $msg    =   "Flight number not creat.";
                }
            } else {
                $msg    =   "Flight number Already exist";
            }
            
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response($msg, true, '');
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
        /*try {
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
        }*/
    }

    public function edit($id) {
        $flightnumber = FlightNumber::find($id);
        return response()->json($flightnumber);
    }

    public function delete($id) 
    {
        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $FlightNumber = FlightNumber::where('id',$id)->first();
            if (!empty($FlightNumber)) {
                $FlightNumber->delete();
                $reply = 1;
                $msg = "Flight Number has been deleted.";
            } else {
                $msg = "Flight number not found.";
            }
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }

        // $flight_number = FlightNumber::find($id);
        // if (!$flight_number) {
        //     return response()->json(['message' => 'Flight Number not found'], 404);
        // }
    
        // $flight_number->delete();
    
        // return response()->json(['message' => 'Flight Number deleted successfully']);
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
        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $ids = $request->input('ids');
            FlightNumber::whereIn('id', $ids)->delete();
            $reply = 1;
            $msg = "Flight Number has been deleted.";
        } catch (\Exception $e) {
            DB::rollback();
            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return ajax_form_response($msg, false, 'error_exception');
        }
        /*try {
            $ids = $request->input('ids');
            FlightNumber::whereIn('id', $ids)->delete();
            return response()->json(['success' => true, 'message' => 'Selected data deleted successfully']);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error deleting selected data']);
        }*/
    }

   
}
