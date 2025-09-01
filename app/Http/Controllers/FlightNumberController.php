<?php

namespace App\Http\Controllers;

use App\Models\Admin\FlightNumber;
use App\Models\Admin\Flighttype;
use App\Models\Admin\Flight;
use App\Services\EmployeePermissionService;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Module;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class FlightNumberController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {
        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {
        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        try {
            if ($request->ajax()) {
                $handlingAirportIds = $AuthEmployeeAirportIds;
                $airlineId = $request->input('airline_id');

                $data = FlightNumber::with('airline', 'departureAirport', 'arrivalAirport', 'flightType')
                    ->where('airline_id', $airlineId)
                    ->where(function ($q) use ($handlingAirportIds) {
                        $q->whereIn('departure_airport_id', $handlingAirportIds)
                            ->orWhereIn('arrival_airport_id', $handlingAirportIds);
                    });


                $data = $data->get();

                return DataTables::of($data)
                    ->addColumn('sel', function ($row) {
                        return '<input type="checkbox" class="FlightNumberCheckBox select-fn-checkbox" value="' . $row->id . '">';
                    })
                    ->addColumn('airline_name', function ($row) {
                        $airline_name = "";
                        if (!empty($row->airline)) {
                            $airline_name =  $row->airline->name;
                        }
                        return  $airline_name;
                    })
                    ->addColumn('flight_info', function ($row) {
                        $flight_info = $row->flight_info;
                        $flight = Flight::where('master_id', $row->id)->select('id')->first();

                        if ($flight) {
                            return '<a href="/flight-tracker-history/' . $flight->id . '" target="_blank">' . $flight_info . '</a>';
                        } else {
                            return '<a href="" target="_blank">' . $flight_info . '</a>';
                        }
                    })
                    ->addColumn('flight_type', function ($row) {
                        $flight_type = "";
                        if (!empty($row->flightType)) {
                            $flight_type =  $row->flightType->code;
                        }
                        return  $flight_type;
                    })
                    ->addColumn('departure_airport', function ($row) {
                        $departure_airport = "";
                        if (!empty($row->departureAirport)) {
                            $departure_airport =  $row->departureAirport->iata_code;
                        }
                        return  $departure_airport;
                    })
                    ->addColumn('arrival_airport', function ($row) {
                        $departure_airport = "";
                        if (!empty($row->arrivalAirport)) {
                            $departure_airport =  $row->arrivalAirport->iata_code;
                        }
                        return  $departure_airport;
                    })
                    // ->addColumn('actions', function ($row) {
                    //     return '<td>
                    //         <div class="btn-group btn-group-sx" style="padding: 0px;">
                    //         <button type="button" id="editBtn_'.$row->id.'" class="editBtn editFlightNumber rounded-start" data-id="'.$row->id.'">Edit</button>
                    //         <button type="button" id="deleteBtn_'.$row->id.'" class="deleteBtn deleteFlightNumber rounded-end" data-id="'.$row->id.'">Delete</button>
                    //     </div>
                    //     </td>';
                    // })
                    ->addColumn('actions', function ($row) {
                        $editButton = '';
                        $deleteButton = '';

                        // Check if the user has permission to edit flight numbers
                        if (auth()->user()->can('Airline Detail Flight Numbers Edit')) {
                            $editButton = '<button type="button" id="editBtn_' . $row->id . '" class="editBtn editFlightNumber w-45px rounded-start" data-id="' . $row->id . '">Edit</button>';
                        }

                        // Check if the user has permission to delete flight numbers
                        if (auth()->user()->can('Airline Detail Flight Numbers Delete')) {
                            $deleteButton = '<button type="button" id="deleteBtn_' . $row->id . '" class="deleteBtn deleteFlightNumber w-45px rounded-end" data-id="' . $row->id . '">Delete</button>';
                        }

                        // Only return buttons that the user has permission for
                        return '<td>
                                    <div class="btn-group btn-group-sx" style="padding: 0px;">'
                            . $editButton . $deleteButton .
                            '</div>
                                </td>';
                    })

                    ->addIndexColumn()
                    ->rawColumns(['sel', 'airline_name', 'flight_info', 'flight_type', 'departure_airport', 'arrival_airport', 'actions'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function add(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'airline_id'        =>  ['required'],
            'flight_number'        =>  ['required'],
            'arrival_airport_id'        =>  ['required'],
            'arrival_airport_id'        =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $flight_type_id = null;
            if (!empty($request->flight_type_name)) {
                $flight_type = Flighttype::create([
                    'name'  =>  $request->flight_type_name,
                    'code'  =>  $request->flight_type_code,
                ]);
                if (!empty($flight_type)) {
                    $flight_type_id     =   $flight_type->id;
                }
            } else if ($request->flight_type_id) {
                $flight_type_id = $request->flight_type_id;
            }

            $airline = Airline::where('id', $request->airline_id)->first();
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
                    $flight_info    =   $airline->iata . ' ' . $fn;
                } elseif (!empty($airline->icao)) {
                    $flight_info    =   $airline->icao . ' ' . $fn;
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
                    'flight_type_id'        =>  $flight_type_id,
                    'flight_number'         =>  $fn,
                    'flight_info'           =>  $flight_info,
                    'airline_id'            =>  $airline->id,
                    'departure_airport_id'  =>  $request->departure_airport_id,
                    'arrival_airport_id'    =>  $request->arrival_airport_id,
                    'bound'                 =>  $request->bound,
                    // 'duration'              =>  $request->duration,
                    'distance'              =>  $request->distance,
                ]);

                // Save User Activity Here

                $depAirport = $request->filled('departure_airport_id') ? Airport::find($request->departure_airport_id) : null;
                $arrAirport = $request->filled('arrival_airport_id') ? Airport::find($request->arrival_airport_id) : null;
                $flightType = $flight_type_id != null ? Flighttype::find($flight_type_id) : null;

                $CreatedValue = [
                    ['key' => 'Airline', 'value' => $airline != null ? ($airline->name != null ? ucwords($airline->name) : strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')')  : 'N/A'],
                    ['key' => 'Flight Number', 'value' =>  $flight_info ? $flight_info : 'N/A'],
                    ['key' => 'Direction', 'value' =>  $request->bound ? $request->bound : 'N/A'],
                    ['key' => 'Departure Airport', 'value' =>  $depAirport ? ($depAirport->name != null ? ucwords($depAirport->name) : strtoupper($depAirport->iata_code) . ' (' . strtoupper($depAirport->icao_code) . ')') : 'N/A'],
                    ['key' => 'Arrival Airport', 'value' =>  $arrAirport ? ($arrAirport->name != null ? ucwords($arrAirport->name) : strtoupper($arrAirport->iata_code) . ' (' . strtoupper($arrAirport->icao_code) . ')') : 'N/A'],
                    ['key' => 'Distance', 'value' =>  $request->distance ? $request->distance . ' Km' : 'N/A'],
                    ['key' => 'Flight type', 'value' =>  $flightType ? $flightType->code : 'N/A'],
                ];

                $module = null;
                if ($request->filled('module') && $request->module == 'Operation') {
                    $module = Module::where('name', 'Flight Numbers')->first();
                } else if ($request->filled('module') && $request->module == 'Admin') {
                    $module = Module::where('name', 'Airline Detail Flight Numbers')->first();
                }



                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id ?? null,
                        'action' =>  'Created',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  $flight_info ? $flight_info : 'N/A',
                        'airlineId' => $airline->id,
                    ]
                );

                if (!empty($flight_number)) {
                    $reply  =   1;
                    Flasher::addSuccess('Flight number added.');
                } else {
                    Flasher::addError('Flight number not create');
                    //                    $msg    =   "Flight number not creat.";
                }
            } else {
                Flasher::addError('Flight number Already exist!');
                //                $msg    =   "Flight number Already exist";
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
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
                $message = 'Flight Number updated';
            } else {
                FlightNumber::create($data);
                $message = 'Flight Number created';
            }


            return response()->json(['message' => 'Flight Number created']);
        } catch (\Exception $e) {

            return response()->json(['message' => 'Error creating record: ' . $e->getMessage()], 500);
        }*/
    }

    public function edit($id)
    {
        $authEmployeeId = FacadesAuth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $flight_number = FlightNumber::where('id', $id)->first();
        //        dd($flight_number);
        $flighttypes = Flighttype::all();

        $airlines = Airline::select('id', 'name', 'alias', 'iata', 'icao', 'callsign', 'country_id', 'picture', 'active')->orderBy('name', 'asc')->whereIn('id', $AuthEmployeeAirlineIds)->get();
        $airports = Airport::select('id', 'name', 'iata_code', 'icao_code', 'latitude', 'longitude')->whereIn('id', $AuthEmployeeAirportIds)->get();
        $handling_airports = Airport::select('id', 'name', 'iata_code', 'icao_code', 'latitude', 'longitude')->whereIn('id', $AuthEmployeeAirportIds)->get();
        // dd(Airport::whereNull('handling_airport')->pluck('name')->toArray());

        return view('pages.apps.airlines.partials.airline.edit_flight_number', [
            'flighttypes'   =>  $flighttypes,
            'airlines'      =>  $airlines,
            'flight_number' =>  $flight_number,
            'airports'      =>  $airports,
            'handling_airports' =>  $handling_airports,
        ]);
        // $flightnumber = FlightNumber::find($id);
        // return response()->json($flightnumber);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'                =>  ['required'],
            'airline_id'        =>  ['required'],
            'flight_number'        =>  ['required'],
            //            'arrival_airport_id'        =>  ['required'],
            //            'arrival_airport_id'        =>  ['required'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->toArray();
            foreach ($errors as $error) {
                return ajax_form_response($error[0], false, 'error_exception');
            }
        }

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $id     =   $request->id;
            $FlightNumber   =   FlightNumber::where('id', $id)->first();
            if (!empty($FlightNumber)) {
                $flight_type_id = null;
                if (!empty($request->flight_type_name)) {
                    $flight_type = Flighttype::create([
                        'name'  =>  $request->flight_type_name,
                        'code'  =>  $request->flight_type_code,
                    ]);
                    if (!empty($flight_type)) {
                        $flight_type_id     =   $flight_type->id;
                    }
                } else if ($request->flight_type_id) {
                    $flight_type_id = $request->flight_type_id;
                }

                $airline = Airline::where('id', $request->airline_id)->first();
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
                        $flight_info    =   $airline->iata . ' ' . $fn;
                    } elseif (!empty($airline->icao)) {
                        $flight_info    =   $airline->icao . ' ' . $fn;
                    }
                }

                // $flight_number  =   FlightNumber::where([
                //     'flight_info'               =>  $flight_info,
                //     'airline_id'                =>  $airline->id,
                //     'departure_airport_id'      =>  $request->departure_airport_id,
                //     'arrival_airport_id'        =>  $request->arrival_airport_id,
                // ])->first();

                // if (empty($flight_number)) {


                // Save User Activity Here

                $oldFlightNumber = FlightNumber::where('id', $id)->first();
                $olddepAirport = Airport::find($oldFlightNumber->departure_airport_id);
                $oldarrAirport = Airport::find($oldFlightNumber->arrival_airport_id);
                $oldflightType = Flighttype::find($oldFlightNumber->flight_type_id);

                $oldValues = [
                    'Airline' => $airline != null ? ($airline->name != null ? ucwords($airline->name) : strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')')  : 'N/A',
                    'Flight Number' => $oldFlightNumber->flight_info ? $oldFlightNumber->flight_info : 'N/A',
                    'Direction' => $oldFlightNumber->bound ? $oldFlightNumber->bound : 'N/A',
                    'Departure Airport' => $olddepAirport ? ($olddepAirport->name != null ? ucwords($olddepAirport->name) : strtoupper($olddepAirport->iata_code) . ' (' . strtoupper($olddepAirport->icao_code) . ')') : 'N/A',
                    'Arrival Airport' => $oldarrAirport ? ($oldarrAirport->name != null ? ucwords($oldarrAirport->name) : strtoupper($oldarrAirport->iata_code) . ' (' . strtoupper($oldarrAirport->icao_code) . ')') : 'N/A',
                    'Distance' => $oldFlightNumber->distance ? $oldFlightNumber->distance : 'N/A',
                    'Flight type' => $oldflightType ? $oldflightType->code : 'N/A',

                ];

                $newdepAirport = Airport::find($request->departure_airport_id);
                $newarrAirport = Airport::find($request->arrival_airport_id);
                $newflightType = Flighttype::find($flight_type_id);



                $newValues = [
                    'Airline' => $airline != null ? ($airline->name != null ? ucwords($airline->name) : strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')')  : 'N/A',
                    'Flight Number' => $flight_info ? $flight_info : 'N/A',
                    'Direction' => $request->bound ? $request->bound : 'N/A',
                    'Departure Airport' => $newdepAirport ? ($newdepAirport->name != null ? ucwords($newdepAirport->name) : strtoupper($newdepAirport->iata_code) . ' (' . strtoupper($newdepAirport->icao_code) . ')') : 'N/A',
                    'Arrival Airport' => $newarrAirport ? ($newarrAirport->name != null ? ucwords($newarrAirport->name) : strtoupper($newarrAirport->iata_code) . ' (' . strtoupper($newarrAirport->icao_code) . ')') : 'N/A',
                    'Distance' => $request->distance ? $request->distance : 'N/A',
                    'Flight type' => $newflightType ? $newflightType->code : 'N/A',
                ];


                $changedValues = [];
                foreach ($newValues as $key => $newValue) {
                    if ($oldValues[$key] != $newValue) {
                        $changedValues[] = [
                            'key' => $key,
                            'old_value' => $oldValues[$key],
                            'new_value' => $newValue
                        ];
                    }
                }


                if (!empty($changedValues)) {
                    $module = null;
                    if ($request->filled('module') && $request->module == 'Operation') {
                        $module = Module::where('name', 'Flight Numbers')->first();
                    } else if ($request->filled('module') && $request->module == 'Admin') {
                        $module = Module::where('name', 'Airline Detail Flight Numbers')->first();
                    }


                    $previousValues = [];
                    $updatedValues = [];

                    foreach ($changedValues as $change) {
                        $previousValues[] = [
                            'key' => $change['key'],
                            'value' => $change['old_value']
                        ];

                        $updatedValues[] = [
                            'key' => $change['key'],
                            'value' => $change['new_value']
                        ];
                    }

                    SaveUserActivity(
                        [
                            'moduleId' =>  $module->id ?? null,
                            'action' =>  'Updated',
                            'createdValue' =>  $previousValues,
                            'updatedValue' =>   $updatedValues,
                            'name' => $flight_info ? $flight_info : 'N/A',
                            'airlineId' => $airline->id,
                        ]
                    );
                }

                $flight_number     =   FlightNumber::where('id', $id)->update([
                    'flight_type_id'        =>  $flight_type_id,
                    'flight_number'         =>  $fn,
                    'flight_info'           =>  $flight_info,
                    'airline_id'            =>  $airline->id,
                    'departure_airport_id'  =>  $request->departure_airport_id,
                    'arrival_airport_id'    =>  $request->arrival_airport_id,
                    'bound'                 =>  $request->bound,
                    // 'duration'              =>  $request->duration,
                    'distance'              =>  $request->distance,
                ]);
                if (!empty($flight_number)) {
                    $reply  =   1;
                    Flasher::addSuccess('Flight number updated');
                } else {
                    Flasher::addError('Flight number not create');
                }
            } else {
                Flasher::addError('No flight number found!');
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
        }
    }

    public function delete($id, Request $request)
    {
        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $FlightNumber = FlightNumber::where('id', $id)->first();
            if (!empty($FlightNumber)) {



                // Save User Activity Here

                $module = null;
                if ($request->filled('module') && $request->module == 'Operation') {
                    $module = Module::where('name', 'Flight Numbers')->first();
                } else if ($request->filled('module') && $request->module == 'Admin') {
                    $module = Module::where('name', 'Airline Detail Flight Numbers')->first();
                }
                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id ?? null,
                        'action' =>  'Deleted',
                        'name' =>  $FlightNumber->flight_info,
                        'airlineId' => $FlightNumber->airline_id,
                    ]
                );

                $FlightNumber->delete();
                $reply = 1;
                Flasher::addSuccess('Flight number deleted');
            } else {
                Flasher::addError('Flight number not found!');
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
            //            return ajax_form_response($e->getMessage(), false, 'error_exception');
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
            //            return ajax_form_response([], true, $msg);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
            //            return ajax_form_response($msg, false, 'error_exception');
        }

        // $flight_number = FlightNumber::find($id);
        // if (!$flight_number) {
        //     return response()->json(['message' => 'Flight Number not found'], 404);
        // }

        // $flight_number->delete();

        // return response()->json(['message' => 'Flight Number deleted']);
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


        return response()->json(['success' => true, 'message' => 'Flight type added']);
    }
    public function delete_selected(Request $request)
    {
        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $ids = $request->input('ids');
            // Save User Activity Here

            $FlightNumbers =  FlightNumber::whereIn('id', $ids)->pluck('flight_info')->toArray();
            $module = null;
            if ($request->filled('airlineId')) {
                $module = Module::where('name', 'Airline Detail Flight Numbers')->first();
            } else {
                $module = Module::where('name', 'Flight Numbers')->first();
            }

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Deleted',
                    'name' =>  implode(', ', $FlightNumbers),
                    'airlineId' => $request->airlineId,
                ]
            );
            FlightNumber::whereIn('id', $ids)->delete();
            $reply = 1;
            Flasher::addSuccess('Flight number deleted');
        } catch (\Exception $e) {
            DB::rollback();
            Flasher::addError('Flight number not found!');
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
        }
        /*try {
            $ids = $request->input('ids');
            FlightNumber::whereIn('id', $ids)->delete();
            return response()->json(['success' => true, 'message' => 'Selected data deleted']);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error deleting selected data']);
        }*/
    }

    public function flight_type_update(Request $request)
    {

        $msg    =   "";
        $reply  =   0;
        $data   =   [];
        DB::beginTransaction();
        try {
            $ids = $request->input('ids');
            $FlightTypeId = $request->FlightTypeId;
            FlightNumber::whereIn('id', $ids)->update(['flight_type_id' => $FlightTypeId]);
            // $flightNumbers = FlightNumber::whereIn('id', $ids)->get();

            $reply = 1;
            Flasher::addSuccess('Flight Type Updated');
        } catch (\Exception $e) {
            DB::rollback();
            Flasher::addError('Flight number not found!');
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
        }

        if ($reply == 1) {
            DB::commit();
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
        } else {
            DB::rollback();
            return response()->json([
                'flasher' => Flasher::render(),
                'error' => true,
            ]);
        }
    }
}
