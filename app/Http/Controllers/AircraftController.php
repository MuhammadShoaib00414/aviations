<?php

namespace App\Http\Controllers;

use App\DataTables\AircraftDataTable;
use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Flight;
use App\Models\Admin\MasterAircraftType;
use App\Models\Admin\SubFleet;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Engine;
use App\Models\Admin\AircraftClass;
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

    public function Aircraft_save(Request $request)
    {
        dd($request->all());
    }

    public function Fleet_save(Request $request)
    {
        dd($request->all());
    }


    public function Aircraft_reg_index(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');


        $airlines = Airline::all();
        $engines = Engine::paginate(10);


        if ($request->ajax()) {
            $data = Aircraft::with('airline', 'aircraft_type.sub_fleet', 'engine')->get();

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
                ->addColumn('type_iata_code', function ($row) {
                    if ($row->aircraft_type) {
                        return $row->aircraft_type->iata_name;
                    } else {
                        return '';
                    }
                })
                ->addColumn('type_icao_code', function ($row) {
                    if ($row->aircraft_type) {
                        return $row->aircraft_type->icao;
                    } else {
                        return '';
                    }
                })
                ->addColumn('type_subfleet', function ($row) {
                    return $row->aircraft_type && $row->aircraft_type->sub_fleet
                        ? $row->aircraft_type->sub_fleet->name
                        : '';
                })
                ->addColumn('engine_name', function ($row) {
                    return $row->engine ? $row->engine->name : '';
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

        return view('pages.apps.aircraft_registration.aircraft-registration-home',
            compact('airlines', 'engines'));
    }



    // Aircraft types and airline status based on the airline ID
    public function getTypesByAirline($airlineId)
    {
        $types = AircraftType::where('airline_id', $airlineId)->get();

        // Fetch the airline status
        $airline = Airline::find($airlineId);
        $airline_status = $airline ? $airline->active : null;

        // Return both aircraft types and airline status in the JSON response
        return response()->json([
            'types' => $types,
            'airline_status' => $airline_status,
        ]);
    }

    //    Aircraft types for Bulk Change
    public function getAircraftTypes($airlineId)
    {
        // Fetch aircraft types based on the airline ID
        $types = AircraftType::where('airline_id', $airlineId)->get();

        return response()->json($types);
    }

    public function applyBulkChange(Request $request)
    {
        try {

            $ids = $request->input('ids');
            $airlineId = $request->input('airline_id');
            $aircraftType = $request->input('aircraft_type');
            $fInput = $request->input('f_input');
            $cInput = $request->input('c_input');
            $wInput = $request->input('w_input');
            $yInput = $request->input('y_input');
            $flexiConfig = $request->input('flexi_config');

            foreach ($ids as $id) {
                $aircraft = Aircraft::find($id);
                if ($aircraft) {

                    if ($airlineId !=null) {
                        $aircraft->airline_id = $airlineId;
                    }
                    if($aircraftType !=null) {
                        $aircraft->aircraft_type_id = $aircraftType;
                    }
                    if($fInput !=null) {
                        $aircraft->config_a = $fInput;
                    }

                    if($cInput !=null) {
                        $aircraft->config_c = $cInput;
                    }
                    if($wInput !=null) {
                        $aircraft->config_w = $wInput;
                    }

                    if($yInput !=null) {
                        $aircraft->config_y = $yInput;
                    }

                    if($flexiConfig !=null) {
                        $aircraft->flexi_config = $flexiConfig;
                    }
                    $aircraft->save();
                }
            }
            return response()->json(['message' => 'Aircraft type updated successfully'], 200);
        }
        catch
            (\Exception $e) {
                return response()->json(['error' => 'Internal server error'], 500);
            }

    }
    
    public function Aircraftreg_save(Request $request)
    {

        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'airline_id' => 'required',

            ]);

            // Save the aircraft general details

            $aircraft = new Aircraft();
            $aircraft->name = $request->name;
            $aircraft->mvt_name = $request->mvt_name;
            $aircraft->hex_code = $request->hex_code;
            $aircraft->airline_id = $request->airline_id;
            $aircraft->aircraft_type_id = $request->type_select;
            $aircraft->engine_id = $request->engine_id;
            $aircraft->delivery_date = $request->delivery_date;
            $aircraft->description = $request->description;
            $aircraft->line_number = $request->line_number;
            $aircraft->first_flight = $request->first_flight;
            $aircraft->noise_category = $request->noise_category;
            $aircraft->msn = $request->msn;
            $status = $request->has('status_select') ? 1 : 0;
            $aircraft->airframe_status = $status;
            $aircraft->cargo_compartments = $request->cargo_compartments;
            $aircraft->cargo_volume = $request->cargo_volume;
            $aircraft->hourly_fuel_consumption = $request->hourly_fuel_consumption;
            $aircraft->email_recipients = $request->email_recipients;
            $stop_emails = $request->has('stop_emails') ? 1 : 0;
            $aircraft->stop_emails = $stop_emails;
            $aircraft->save();



            // Save class-specific details
            $classes = [
                'First Class' => [
                    'capacity' => $request->input('fcapacity'),
                    'row_starts' => $request->input('frowStarts'),
                    'row_ends' => $request->input('frowEnd'),
                    'seat_letters' => json_encode($request->input('fseatLetters')),
                    'empty_rows' => $request->input('femptyRows'),
                    'empty_seats' => $request->input('femptySeats'),
                    'extra_space' => $request->boolean('fextraSpace'),
                    'flexi_config' => $request->boolean('fflexiConfig'),
                    'number_decks' => $request->input('fnumberDecks'),
                    'default_configuration' => $request->boolean('fdefaultConfig'),
                ],
                'Business Class' => [
                    'capacity' => $request->input('bcapacity'),
                    'row_starts' => $request->input('browStarts'),
                    'row_ends' => $request->input('browEnd'),
                    'seat_letters' => json_encode($request->input('bseatLetters')),
                    'empty_rows' => $request->input('bemptyRows'),
                    'empty_seats' => $request->input('bemptySeats'),
                    'extra_space' => $request->boolean('bextraSpace'),
                    'flexi_config' => $request->boolean('bflexiConfig'),
                    'number_decks' => $request->input('bnumberDecks'),
                    'default_configuration' => $request->boolean('bdefaultConfig'),
                ],
                'Premium Economy' => [
                    'capacity' => $request->input('pcapacity'),
                    'row_starts' => $request->input('prowStarts'),
                    'row_ends' => $request->input('prowEnd'),
                    'seat_letters' => json_encode($request->input('pseatLetters')),
                    'empty_rows' => $request->input('pemptyRows'),
                    'empty_seats' => $request->input('pemptySeats'),
                    'extra_space' => $request->boolean('pextraSpace'),
                    'flexi_config' => $request->boolean('pflexiConfig'),
                    'number_decks' => $request->input('pnumberDecks'),
                    'default_configuration' => $request->boolean('pdefaultConfig'),
                ],
                'Economy' => [
                    'capacity' => $request->input('ecapacity'),
                    'row_starts' => $request->input('erowStarts'),
                    'row_ends' => $request->input('erowEnd'),
                    'seat_letters' => json_encode($request->input('eseatLetters')),
                    'empty_rows' => $request->input('eemptyRows'),
                    'empty_seats' => $request->input('eemptySeats'),
                    'extra_space' => $request->boolean('eextraSpace'),
                    'flexi_config' => $request->boolean('eflexiConfig'),
                    'number_decks' => $request->input('enumberDecks'),
                    'default_configuration' => $request->boolean('edefaultConfig'),
                ],
            ];
//            dd($classes);

            foreach ($classes as $classType => $classData) {
                if (!empty($classData['capacity'])) { // Save only if class has data
                    $aircraftClass = new AircraftClass();
                    $aircraftClass->aircraft_id = $aircraft->id;
                    $aircraftClass->class_type = $classType;
                    $aircraftClass->capacity = $classData['capacity'];
                    $aircraftClass->row_starts = $classData['row_starts'];
                    $aircraftClass->row_end = $classData['row_ends'];
                    $aircraftClass->seat_letters = $classData['seat_letters'];
                    $aircraftClass->empty_rows = $classData['empty_rows'];
                    $aircraftClass->empty_seats = $classData['empty_seats'];
                    $aircraftClass->extra_space = $classData['extra_space'];
                    $aircraftClass->flexi_config = $classData['flexi_config'];
                    $aircraftClass->number_decks = $classData['number_decks'];
                    $aircraftClass->set_aircraft_default = $classData['default_configuration'];
                    $aircraftClass->save();

                }
            }

            return response()->json(['message' => 'Aircraft type saved successfully'], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    public function Aircraftreg_update(Request $request, $id)
    {

        try {

            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                 'airline_id' => 'required',
            ]);

            // Find the aircraft by ID
            $aircraft = Aircraft::findOrFail($id);

            // Update the aircraft information
            $aircraft->name = $request->name;
            $aircraft->mvt_name = $request->mvt_name;
            $aircraft->hex_code = $request->hex_code;
            if($request->airline_id != null) {
                $aircraft->airline_id = $request->airline_id;
            }
            if($request->type_select != null) {
                $aircraft->aircraft_type_id = $request->type_select;
            }

            $aircraft->engine_id = $request->engine_id;
            $aircraft->delivery_date = $request->delivery_date;
            $aircraft->description = $request->description;
            $aircraft->line_number = $request->line_number;
            $aircraft->first_flight = $request->first_flight;
            $aircraft->noise_category = $request->noise_category;
            $aircraft->msn = $request->msn;
            $aircraft->airframe_status = $request->has('status_select') ? 1 : 0;
            $aircraft->cargo_compartments = $request->cargo_compartments;
            $aircraft->cargo_volume = $request->cargo_volume;
            $aircraft->hourly_fuel_consumption = $request->hourly_fuel_consumption;
            $aircraft->email_recipients = $request->email_recipients;
            $aircraft->stop_emails = $request->has('stop_emails') ? 1 : 0;
            $aircraft->save();

            // Define class-specific details
            $classes = [
                'First Class' => [
                    'capacity' => $request->input('fcapacity'),
                    'row_starts' => $request->input('frowStarts'),
                    'row_end' => $request->input('frowEnd'),
                    'seat_letters' => json_encode($request->input('fseatLetters')),
                    'empty_rows' => $request->input('femptyRows'),
                    'empty_seats' => $request->input('femptySeats'),
                    'extra_space' => $request->boolean('fextraSpace'),
                    'flexi_config' => $request->boolean('fflexiConfig'),
                    'number_decks' => $request->input('fnumberDecks'),
                    'default_configuration' => $request->boolean('fdefaultConfig'),
                ],
                'Business Class' => [
                    'capacity' => $request->input('bcapacity'),
                    'row_starts' => $request->input('browStarts'),
                    'row_end' => $request->input('browEnd'),
                    'seat_letters' => json_encode($request->input('bseatLetters')),
                    'empty_rows' => $request->input('bemptyRows'),
                    'empty_seats' => $request->input('bemptySeats'),
                    'extra_space' => $request->boolean('bextraSpace'),
                    'flexi_config' => $request->boolean('bflexiConfig'),
                    'number_decks' => $request->input('bnumberDecks'),
                    'default_configuration' => $request->boolean('bdefaultConfig'),
                ],
                'Premium Economy' => [
                    'capacity' => $request->input('pcapacity'),
                    'row_starts' => $request->input('prowStarts'),
                    'row_end' => $request->input('prowEnd'),
                    'seat_letters' => json_encode($request->input('pseatLetters')),
                    'empty_rows' => $request->input('pemptyRows'),
                    'empty_seats' => $request->input('pemptySeats'),
                    'extra_space' => $request->boolean('pextraSpace'),
                    'flexi_config' => $request->boolean('pflexiConfig'),
                    'number_decks' => $request->input('pnumberDecks'),
                    'default_configuration' => $request->boolean('pdefaultConfig'),
                ],
                'Economy' => [
                    'capacity' => $request->input('ecapacity'),
                    'row_starts' => $request->input('erowStarts'),
                    'row_end' => $request->input('erowEnd'),
                    'seat_letters' => json_encode($request->input('eseatLetters')),
                    'empty_rows' => $request->input('eemptyRows'),
                    'empty_seats' => $request->input('eemptySeats'),
                    'extra_space' => $request->boolean('eextraSpace'),
                    'flexi_config' => $request->boolean('eflexiConfig'),
                    'number_decks' => $request->input('enumberDecks'),
                    'default_configuration' => $request->boolean('edefaultConfig'),
                ],
            ];

            // Delete existing class records for the aircraft
            AircraftClass::where('aircraft_id', $aircraft->id)->delete();

            // Save or update class-specific details
            foreach ($classes as $classType => $classData) {
                if (!empty($classData['capacity'])) { // Save only if class has data
                    $aircraftClass = new AircraftClass();
                    $aircraftClass->aircraft_id = $aircraft->id;
                    $aircraftClass->class_type = $classType;
                    $aircraftClass->capacity = $classData['capacity'];
                    $aircraftClass->row_starts = $classData['row_starts'];
                    $aircraftClass->row_end = $classData['row_end'];
                    $aircraftClass->seat_letters = $classData['seat_letters'];
                    $aircraftClass->empty_rows = $classData['empty_rows'];
                    $aircraftClass->empty_seats = $classData['empty_seats'];
                    $aircraftClass->extra_space = $classData['extra_space'];
                    $aircraftClass->flexi_config = $classData['flexi_config'];
                    $aircraftClass->number_decks = $classData['number_decks'];
                    $aircraftClass->set_aircraft_default = $classData['default_configuration'];
                    $aircraftClass->save();
                }
            }

            return response()->json(['message' => 'Aircraft type updated successfully'], 200);
        } catch (\Exception $e) {
            // Log the error message if needed
            // Log::error($e->getMessage());
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }


    public function AircraftReg_edit($id)
    {
        try {
            $aircraftreg = Aircraft::findOrFail($id);

            $aircraftClasses = AircraftClass::where('aircraft_id', $id)->get();

            // Prepare an array to hold class-specific data
            foreach ($aircraftClasses as $class) {
                 $seat_letters = json_decode($class->seat_letters);
            }
            return response()->json([
                'aircraftreg' => $aircraftreg,
                'aircraftClass' => $aircraftClasses,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aircraft not found'], 404);
        }
    }

    public function delete(Request $request, $id)
    {
        try {
            $aircraft = Aircraft::findOrFail($id);

            $aircraftClasses = AircraftClass::where('aircraft_id', $id)->get();
            if ($aircraftClasses) {
                foreach ($aircraftClasses as $aircraftClass) {
                    $aircraftClass->delete();
                }
            }

            $aircraft->delete();

            return response()->json(['message' => 'Aircraft type deleted successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete aircraft'], 500);
        }
    }

    public function aircraftShowFlight($id)
    {
        $aircraft_id = $id;
        $count_flights = Flight::where('aircraft_id', $aircraft_id)->where('status', 'Active')->count();
        $flights = Flight::where('aircraft_id', $aircraft_id)
            ->where('status', 'Active')->paginate(5);
        return view('pages.apps.aircraft_registration.aircraft-show-flight',
            compact('flights', 'count_flights','aircraft_id'));
    }

    // Delete Aircraft_id from Fight Table
    public function deleteAircraftIdFromFlight($id)
    {

        try {
            $aircraft_id = $id;
            $flights = Flight::where('aircraft_id', $aircraft_id)->get();
           if($flights->count() == 0){
               return response()->json(['error' => 'No flight found'], 404);
              }
            foreach ($flights as $fl) {
                $fl->aircraft_id = null;
                $fl->save();
            }
            return response()->json(['message' => 'Aircraft removed from flight successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to remove aircraft from flight'], 500);
        }
    }

    // Store Engine

    public function engineIndex(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            $data = Engine::all();

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
        return view('pages.apps.aircraft.aircraft-home');
    }
    public function storeEngine(Request $request)
    {
        try {
            $engine = new Engine();
            $engine->name = $request->name;
            $engine->created_by = auth()->user()->id;
            $engine->save();

            return response()->json(['message' => 'Engine added successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to add Engine'], 500);
        }
    }

    public function edit($id)
    {

        $engine = Engine::findOrFail($id);
        return response()->json(['engine' => $engine]);
    }

    public function update(Request $request, $id)
    {
        try {
            $engine = Engine::findOrFail($id);
            $engine->name = $request->name;
            $engine->updated_by = auth()->user()->id;
            $engine->save();

            return response()->json(['message' => 'Engine updated successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update engine'], 500);
        }
    }

    public function destroy($id)
    {

        try {
            $engine = Engine::findOrFail($id);
            $engine->delete();

            return response()->json(['message' => 'Engine deleted successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete engine'], 500);
        }
    }





}
