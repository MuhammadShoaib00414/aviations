<?php

namespace App\Http\Controllers;

use App\DataTables\AircraftDataTable;
use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Flight;
use App\Models\Admin\AircraftDimension;
use App\Models\Admin\MasterAircraftType;
use App\Models\Admin\OtherOperator;
use App\Models\Admin\SubFleet;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Engine;
use App\Models\Admin\AircraftClass;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Cache;

class AircraftController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }


    public function Aircraft_reg_index(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        // Cache time ko kam karein
        $airlines = Cache::remember('airlines_list', 30 * 60, function () use ($AuthEmployeeAirlineIds) {
            return Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('id', 'name', 'iata', 'icao')->orderBy('name')->get();
        });

        $engines = Cache::remember('engines_list', 30 * 60, function () {
            return Engine::select('id', 'name')->get();
        });

        $other_operators = Cache::remember('other_operators_list', 30 * 60, function () {
            return OtherOperator::select('id', 'name')->get();
        });

        if (!$request->ajax()) {
            // Save User Page Visit Activity

            $module = Module::where('name', 'Aircraft Registrations')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path(),
            ]);
        }

        if ($request->ajax()) {
            // Save User Page Visit Activity

            $module = Module::where('name', 'Aircraft Registrations')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'admin/aircraft_registration/aircraft/airline',
            ]);

            $data = Aircraft::whereIn('airline_id', $AuthEmployeeAirlineIds)->with([
                'airline:id,name,iata,icao',
                'aircraft_type:id,name,iata_name,icao,sub_fleet_id',
                'aircraft_type.sub_fleet:id,name',
                'engine:id,name',
                'airline.setting.cabins:id,airline_setting_id,cabin_type,symbol',
            ])
                ->select([
                    'id',
                    'name',
                    'airline_id',
                    'aircraft_type_id',
                    'engine_id',
                    'mvt_name',
                    'hex_code',
                    'delivery_date',
                    'line_number',
                    'first_flight',
                    'msn',
                    'config_a',
                    'config_c',
                    'config_w',
                    'config_y',
                    'flexi_config',
                    'airframe_status',
                    'body_type',
                    'email_recipients',
                    'stop_emails'
                ])
                ->whereNull('type');


            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('id', function ($row) {
                    return $row->id;
                })
                ->addColumn('aircraft_name', function ($row) {
                    return $row->aircraft_type->name ?? '-';
                })
                ->editColumn('iata', function ($row) {
                    return $row->aircraft_type ? $row->aircraft_type->iata_name : '-';
                })
                ->editColumn('icao', function ($row) {
                    $icao = optional($row->aircraft_type)->icao;
                    if (!$icao) {
                        return '-';
                    }

                    // URLs ko cache mein store karein
                    $skybraryUrl = 'https://skybrary.aero/aircraft/' . urlencode($icao);
                    $eurocontrolUrl = 'https://contentzone.eurocontrol.int/aircraftperformance/details.aspx?ICAO=' . $icao;

                    return '<p class="w-35px mb-0 d-inline-flex">' . $icao . '</p>
                    <a href="' . $skybraryUrl . '" target="_blank" title="View on Skybrary" style="margin-left: 8px; margin-right: 6px;">
                        <i class="fas fa-plane-departure text-success"></i>
                    </a>
                    <a href="' . $eurocontrolUrl . '" target="_blank" title="View on Eurocontrol">
                        <i class="fas fa-tachometer-alt text-primary"></i>
                    </a>';
                })
                ->addColumn('airline_name', function ($row) {
                    return $row->airline ? $row->airline->name : "-";
                })
                ->addColumn('airline_iata', function ($row) {
                    return $row->airline ? $row->airline->iata : '';
                })
                ->addColumn('airline_icao', function ($row) {
                    return $row->airline ? $row->airline->icao : '';
                })
                ->addColumn('type_iata_code', function ($row) {
                    return $row->aircraft_type ? $row->aircraft_type->iata_name : '';
                })
                ->addColumn('type_icao_code', function ($row) {
                    return $row->aircraft_type ? $row->aircraft_type->icao : '';
                })
                ->addColumn('type_subfleet', function ($row) {
                    return $row->aircraft_type && $row->aircraft_type->sub_fleet
                        ? $row->aircraft_type->sub_fleet->name
                        : '';
                })
                ->addColumn('engine_name', function ($row) {
                    return $row->engine ? $row->engine->name : '';
                })

                ->addColumn('config_a', function ($row) {
                    $cabins = optional($row->airline->setting)->cabins ?? collect();


                    $firstCabins = $cabins->where('cabin_type', 'First class');

                    if ($row->config_a === null || $firstCabins->isEmpty()) {
                        return '-';
                    }


                    $symbols = $firstCabins->pluck('symbol')->implode('/');

                    return $symbols . ' ' . $row->config_a;
                })
                ->addColumn('config_c', function ($row) {
                    $cabins = optional($row->airline->setting)->cabins ?? collect();

                    $businessCabins = $cabins->where('cabin_type', 'Business class');

                    if ($row->config_c === null || $businessCabins->isEmpty()) {
                        return '-';
                    }

                    $symbols = $businessCabins->pluck('symbol')->implode('/');

                    return $symbols . ' ' . $row->config_c;
                })
                ->addColumn('config_w', function ($row) {
                    $cabins = optional($row->airline->setting)->cabins ?? collect();

                    $premiumCabins = $cabins->where('cabin_type', 'Premium economy');

                    if ($row->config_w === null || $premiumCabins->isEmpty()) {
                        return '-';
                    }

                    $symbols = $premiumCabins->pluck('symbol')->implode('/');

                    return $symbols . ' ' . $row->config_w;
                })
                ->addColumn('config_y', function ($row) {
                    $cabins = optional($row->airline->setting)->cabins ?? collect();

                    $economyCabins = $cabins->where('cabin_type', 'Economy class'); // 👈 lagta hai aapne galti se "Premium economy" likha tha

                    if ($row->config_y === null || $economyCabins->isEmpty()) {
                        return '-';
                    }

                    $symbols = $economyCabins->pluck('symbol')->implode('/');

                    return $symbols . ' ' . $row->config_y;
                })

                ->addColumn('body_type', function ($row) {
                    return $row->body_type ? $row->body_type : '';
                })
                // Search filter configuration - specify which columns can be searched
                ->filterColumn('iata', function ($query, $keyword) {
                    $query->whereHas('aircraft_type', function ($q) use ($keyword) {
                        $q->where('iata_name', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('icao', function ($query, $keyword) {
                    $query->whereHas('aircraft_type', function ($q) use ($keyword) {
                        $q->where('icao', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('aircraft_name', function ($query, $keyword) {
                    $query->whereHas('aircraft_type', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('airline_name', function ($query, $keyword) {
                    $query->whereHas('airline', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('airline_iata', function ($query, $keyword) {
                    $query->whereHas('airline', function ($q) use ($keyword) {
                        $q->where('iata', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('airline_icao', function ($query, $keyword) {
                    $query->whereHas('airline', function ($q) use ($keyword) {
                        $q->where('icao', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('type_subfleet', function ($query, $keyword) {
                    $query->whereHas('aircraft_type.sub_fleet', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('engine_name', function ($query, $keyword) {
                    $query->whereHas('engine', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->rawColumns(['icao', 'aircraft_name'])
                ->make(true);
        }

        return view(
            'pages.apps.aircraft_registration.aircraft-registration-home',
            compact('airlines', 'engines', 'other_operators')
        );
    }

    // Show Aircraft Reg list in Airline Side
    public function airlineAircraftRegIndex($id)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        $other_operators = OtherOperator::all();
        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->select('id', 'name', 'alias', 'iata', 'icao',  'picture')->get();
        $engines = Engine::all();
        $subfleets = SubFleet::select('id', 'name', 'airline_id')->where('airline_id', $id)->get();

        return view(
            'pages.apps.airlines.partials.airline.partials.aircraft_reg',
            compact('id', 'other_operators', 'airlines', 'engines', 'subfleets')
        );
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
            $iata = $request->input('iata');
            $icao = $request->input('icao');
            $owner_operator_id = $request->input('owner_operator_id');
            $body_type = $request->input('body_type');
            $subfleet_id = $request->input('subfleet_id');

            $config = $request->input('config');

            $typeMap = [
                'First class' => 'config_a',
                'Business class' => 'config_c',
                'Premium economy' => 'config_w',
                'Economy class' => 'config_y',
            ];

            $configValues = [
                'config_a' => null,
                'config_c' => null,
                'config_w' => null,
                'config_y' => null,
            ];



            $fInput = $request->input('f_input');
            $cInput = $request->input('c_input');
            $wInput = $request->input('w_input');
            $yInput = $request->input('y_input');


            $flexiConfig = $request->input('flexi_config');

            foreach ($ids as $id) {
                $aircraft = Aircraft::find($id);

                if ($aircraft) {

                    if ($airlineId != null) {
                        $aircraft->airline_id = $airlineId;
                    }
                    if ($aircraftType != null) {
                        $aircraft->aircraft_type_id = $aircraftType;
                    }

                    if ($iata != null) {
                        $aircraft->iata_name = $iata;
                    }

                    if ($icao != null) {
                        $aircraft->icao = $icao;
                    }

                    if ($owner_operator_id != null) {
                        $aircraft->owner_operator_id = $owner_operator_id;
                        $aircraft->type = 'operator';
                    }

                    if ($flexiConfig != null) {
                        $aircraft->flexi_config = $flexiConfig;
                    }

                    if ($body_type != null) {
                        $aircraft->body_type = $body_type;
                    }

                    if ($config) {
                        foreach ($config as $item) {
                            if (isset($item['type'], $item['value']) && isset($typeMap[$item['type']])) {
                                $field = $typeMap[$item['type']];
                                $configValues[$field] = $item['value'];
                            }
                        }

                        $aircraft->config_a = $configValues['config_a'];
                        $aircraft->config_c = $configValues['config_c'];
                        $aircraft->config_w = $configValues['config_w'];
                        $aircraft->config_y = $configValues['config_y'];
                    } else {
                        if ($fInput != null) {
                            $aircraft->config_a = $fInput;
                        }

                        if ($cInput != null) {
                            $aircraft->config_c = $cInput;
                        }
                        if ($wInput != null) {
                            $aircraft->config_w = $wInput;
                        }

                        if ($yInput != null) {
                            $aircraft->config_y = $yInput;
                        }
                    }



                    if ($flexiConfig != null) {
                        $aircraft->flexi_config = $flexiConfig;
                    }
                    $aircraft->save();

                    if ($body_type !== null && $aircraft->aircraft_type_id) {
                        $aircraft_type = AircraftType::find($aircraft->aircraft_type_id);


                        if ($aircraft_type) {
                            $aircraft_type->body_type = $body_type;
                            $aircraft_type->$sub_fleet_id = $subfleet_id;
                            $aircraft_type->save();

                            if ($aircraft_type->aircraft_type_master_id) {
                                MasterAircraftType::where('id', $aircraft_type->aircraft_type_master_id)
                                    ->update(['body_type' => $body_type]);
                            }
                        }
                    }
                }
            }

            Flasher::addSuccess('Aircraft updated');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        } catch (\Exception $e) {
            Flasher::addError('Failed to update aircraft');
            $response = [
                'flasher' => Flasher::render(),
                'success' => false,
            ];
            return response()->json($response);
        }
    }


    public function aircraftBulkDelete(Request $request)
    {


        if ($request->has('ids')) {

            Aircraft::whereIn('id', $request->ids)->delete();
            Flasher::addSuccess('Aircraft deleted');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        }

        return response()->json(['error' => 'No aircraft selected'], 500);
    }

    public function Aircraftreg_save(Request $request)
    {


        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'airline_id' => 'required',

        ]);

        // Save the aircraft general details

        $aircraft = new Aircraft();
        $aircraft->name = $request->name;
        $aircraft->mvt_name = $request->mvt_name;
        $aircraft->hex_code = $request->hex_code;
        if ($request->owner_operator_id != null) {
            $aircraft->owner_operator_id = $request->owner_operator_id;
            $aircraft->type = 'operator';
        }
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

        Flasher::addSuccess('Aircraft saved');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);

        //            return response()->json(['message' => 'Aircraft saved'], 201);

    }

    public function Aircraftreg_update(Request $request, $id)
    {

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Find the aircraft by ID
        $aircraft = Aircraft::findOrFail($id);

        // Update the aircraft information
        $aircraft->name = $request->name;
        $aircraft->mvt_name = $request->mvt_name;
        $aircraft->hex_code = $request->hex_code;
        $aircraft->owner_operator_id = $request->owner_operator_id;
        if ($request->airline_id != null) {
            $aircraft->airline_id = $request->airline_id;
        }
        if ($request->type_select != null) {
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

        // Save or update class-specific detailsstoreUploadAircraft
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

        Flasher::addSuccess('Aircraft updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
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
            return redirect()->back()->with('success', 'Aircraft Regstration deleted.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Aircraft Regstration not found');
        }
    }

    public function aircraftShowFlight($id)
    {
        $aircraft_id = $id;
        $count_flights = Flight::where('aircraft_id', $aircraft_id)->where('status', 'Active')->count();
        $flights = Flight::where('aircraft_id', $aircraft_id)
            ->where('status', 'Active')->paginate(5);
        return view(
            'pages.apps.aircraft_registration.aircraft-show-flight',
            compact('flights', 'count_flights', 'aircraft_id')
        );
    }

    // Delete Aircraft_id from Fight Table
    public function deleteAircraftIdFromFlight($id)
    {

        try {
            $aircraft_id = $id;
            $flights = Flight::where('aircraft_id', $aircraft_id)->get();
            if ($flights->count() == 0) {
                return response()->json(['error' => 'No flight found'], 404);
            }
            foreach ($flights as $fl) {
                $fl->aircraft_id = null;
                $fl->save();
            }
            return response()->json(['message' => 'Aircraft removed from flight'], 200);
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

            return response()->json(['message' => 'Engine added'], 200);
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

            return response()->json(['message' => 'Engine updated'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update engine'], 500);
        }
    }

    public function destroy($id)
    {

        try {
            $engine = Engine::findOrFail($id);
            $engine->delete();

            return response()->json(['message' => 'Engine deleted'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete engine'], 500);
        }
    }


    public function aircraftOtherOperator(Request $request)
    {

        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {
            // Save User Page Visit Activity

            $module = Module::where('name', 'Aircraft Registrations')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'admin/aircraft_registration/aircraft/other-operator',
            ]);

            $data = Aircraft::with(['airline', 'aircraft_type.sub_fleet', 'engine'])->where('type', 'operator')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('id', function ($row) {
                    return $row->id;
                })
                ->addColumn('airline_name', function ($row) {
                    $airline_name =  "-";
                    if ($row->airline) {
                        $airline_name = $row->airline->name;
                        $link = route('admin.airline-list.index', ['id' => $row->airline->id]);
                    }
                    return $airline_name;
                })
                ->addColumn('aircraft_name', function ($row) {
                    return $row->name ?? '-'; // assuming 'name' holds the aircraft name
                })
                ->addColumn('owner_operator_name', function ($row) {
                    $owner_operator_name =  "";
                    if ($row->owner_operator_id) {
                        $name = OtherOperator::where('id', $row->owner_operator_id)->value('name');
                        $owner_operator_name = $name;
                    }
                    return $owner_operator_name;
                })
                ->addColumn('owner_operator_iata', function ($row) {
                    $iata = OtherOperator::where('id', $row->owner_operator_id)->value('iata');
                    return $iata ? $iata : '';
                })
                ->addColumn('owner_operator_icao', function ($row) {
                    $airline_icao = OtherOperator::where('id', $row->owner_operator_id)->value('icao');
                    return $airline_icao ? $airline_icao : '';
                })
                ->addColumn('type_iata_code', function ($row) {
                    return $row->aircraft_type ? $row->aircraft_type->iata_name : '';
                })
                ->addColumn('type_icao_code', function ($row) {
                    return $row->aircraft_type ? $row->aircraft_type->icao : '';
                })

                ->addColumn('type_subfleet', function ($row) {
                    return $row->aircraft_type && $row->aircraft_type->sub_fleet
                        ? $row->aircraft_type->sub_fleet->name
                        : '';
                })

                ->addColumn('engine_name', function ($row) {
                    return $row->engine ? $row->engine->name : '';
                })
                ->make(true);
        }
    }


    public function updateFlexiConfig(Request $request)
    {

        //        dd($request->all());

        if ($request->aircraftType == 'aircraft_type') {
            $aircraft = Aircraft::where('aircraft_type_id', $request->id)->first();
        } else {
            $aircraft = Aircraft::find($request->id);
        }



        $aircraft->flexi_config = $request->flexi_config;
        $aircraft->save();

        Flasher::addSuccess('Flexi Configuration updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }

    public function updateAirframeStatus(Request $request)
    {
        //        dd($request->all());
        $aircraft = Aircraft::find($request->id);

        $aircraft->airframe_status = $request->airframe_status;
        $aircraft->save();

        Flasher::addSuccess('Airframe Status updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }



    public function uploadAircraft(Request $request)
    {
        return view('pages.apps.aircraft_registration.upload-aircraft');
    }

    public function storeUploadAircraft(Request $request)
    {
        $file = $request->file('file');
        if (!$file) {
            return response()->json(['error' => 'No file uploaded'], 400);
        }

        $spreadsheet = IOFactory::load($file->getPathname());
        $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        // Get Airline ID

        $iata =  'WS';
        $airline = Airline::where('iata', $iata)->first();
        $airline_id = !empty($airline) ? $airline->id : null;
        $country_id = !empty($airline) ? $airline->country_id : null;

        $aircraft = [];
        foreach ($sheetData as $key => $row) {
            if ($key == 1) {
                continue;  // Skip the header row
            }

            // Replace - with empty string  N-266JB to this N266JB
            $aircraft_name = $row['A'];
            $aircraft_reg = str_replace('-', '', $aircraft_name);
            $aircraft_reg = strtoupper($aircraft_reg);

            //            // convert  N266JB to this N-266JB
            //                        $aircraft_reg = $row['A']; // Example: "N266JB"
            //                        $aircraft_name = str_replace('-', '', $aircraft_reg);
            //                        $aircraft_name = substr($aircraft_reg, 0, 1) . '-' . substr($aircraft_name, 1);

            //            dd($aircraft_reg,$aircraft_name);

            $cabin_configuration = $row['C'];
            $date_registered = $row['D'];

            $aircraft_type = $row['B'];
            $master_aircraft = MasterAircraftType::updateOrCreate(
                ['name' => $aircraft_type],
                [
                    'name' => $aircraft_type
                ]
            );

            // Get the first letter of the aircraft code
            $explode_ar = explode('-', $row['A']);
            $prefix_id = null;
            if (count($explode_ar) > 0) {
                $getFirstLetter = $explode_ar[0];
                $prefix_id = DB::table('aircraft_registration_prefix')
                    ->where('prefix', $getFirstLetter)
                    ->where('country_id', $country_id)
                    ->value('id');
                if (!$prefix_id) {
                    $prefix_id = DB::table('aircraft_registration_prefix')->insertGetId([
                        'prefix'        => $getFirstLetter,
                        'country_id'    =>  $country_id,
                    ]);
                }
            }

            // Aircraft Type
            //            //  Configurations
            //            preg_match('/F(\d+)/', $cabin_configuration, $matchA);
            //            preg_match('/J(\d+)/', $cabin_configuration, $matchB);
            //            preg_match('/C(\d+)/', $cabin_configuration, $matchC);
            //            preg_match('/W(\d+)/', $cabin_configuration, $matchW);
            //            preg_match('/M(\d+)/', $cabin_configuration, $matchY);

            preg_match('/F(\d+)/', $cabin_configuration, $matchA); // First
            preg_match('/J(\d+)/', $cabin_configuration, $matchB); // Business J
            preg_match('/C(\d+)/', $cabin_configuration, $matchC); // Business C
            preg_match('/W(\d+)/', $cabin_configuration, $matchW); // Premium
            preg_match('/Y(\d+)/', $cabin_configuration, $matchY); // Economy Y
            preg_match('/M(\d+)/', $cabin_configuration, $matchM); // Economy M

            $config_a = $matchA[1] ?? null;
            $config_c = $matchB[1] ?? $matchC[1] ?? null;
            $config_w = $matchW[1] ?? null;
            $config_y = $matchY[1] ?? $matchM[1] ?? null;

            //            $config_a = $matchA[1] ?? 0;
            //            $config_c = $matchB[1] ?? $matchC[1] ?? 0;
            //            $config_w = $matchW[1] ?? 0;
            //            $config_y = $matchY[1] ?? 0;


            //            $aircraft_type_check = AircraftType::firstOrNew([
            //                'name' => $aircraft_type,
            //                'airline_id' => $airline_id
            //            ]);
            //
            //            $aircraft_type_check->aircraft_type_master_id = $master_aircraft->id;
            //            $aircraft_type_check->save();

            $aircraft_type_check = AircraftType::firstOrNew([
                'name' => $aircraft_type,
                'airline_id' => $airline_id
            ]);

            $aircraft_type_check->airline_id = $airline_id;
            $aircraft_type_check->aircraft_type_master_id = $master_aircraft->id;
            $aircraft_type_check->iata_name = $master_aircraft->iata;
            $aircraft_type_check->icao = $master_aircraft->icao;
            //            $aircraft_type_check->config_a = $config_a;
            //            $aircraft_type_check->config_c = $config_c;
            //            $aircraft_type_check->config_w = $config_w;
            //            $aircraft_type_check->config_y = $config_y;
            $aircraft_type_check->save();


            $hex_code = $row['G'] ?? null;
            $hex_code = trim($hex_code, '"');


            // Aircraft Registration
            $aircraftReg = Aircraft::where(['name' => $aircraft_name, 'airline_id' => $airline_id])->first();
            if (!empty($aircraftReg)) {
                $aircraftReg->update(
                    [
                        'prefix_id' => $prefix_id,
                        'name' => $aircraft_name,
                        'iata_code' => $aircraft_reg,
                        'icao_code' => $aircraft_name,
                        'airline_id' => $airline_id,
                        'date_registered' => $date_registered,
                        'aircraft_type_id' => $aircraft_type_check->id,
                        'mvt_name' => $aircraft_reg,
                        'hex_code' => $hex_code,
                        'config_a' => $config_a,
                        'config_c' => $config_c,
                        'config_w' => $config_w,
                        'config_y' => $config_y,
                        'airframe_status' => 1,
                    ]
                );
            } else {
                Aircraft::create([
                    'prefix_id' => $prefix_id,
                    'name' => $aircraft_name,
                    'iata_code' => $aircraft_reg,
                    'icao_code' => $aircraft_name,
                    'airline_id' => $airline_id,
                    'date_registered' => $date_registered,
                    'aircraft_type_id' => $aircraft_type_check->id,
                    'mvt_name' => $aircraft_reg,
                    'hex_code' => $hex_code,
                    'config_a' => $config_a,
                    'config_c' => $config_c,
                    'config_w' => $config_w,
                    'config_y' => $config_y,
                    'airframe_status' => 1,
                ]);
            }
            $aircraft[] = [
                'ac_reg' => $aircraft_reg ?? '',
                'ac_type' => $aircraft_type ?? '',
                'config' => $cabin_configuration ?? '',
                //                'data_registered' => $data_registered ?? '',
                'hex_code' => $hex_code ?? '',
            ];
        }

        return response()->json(['data' => $aircraft]);
    }

    public function storeSetData(Request $request)
    {


        $aircraft_master = MasterAircraftType::where('name', $request->name)
            ->where('iata', $request->iata)
            ->where('icao', $request->icao)
            ->first();

        if (!$aircraft_master) {
            $aircraft_master = MasterAircraftType::create([
                'name' => $request->name,
                'iata' => $request->iata,
                'icao' => $request->icao,
            ]);
        }

        $aircraftData = $request->aircraft_type_id;

        $firstAircraftId = $request->aircraft_type_id[0];
        $aircraft = AircraftType::find($firstAircraftId);

        if ($aircraft) {
            $air = AircraftType::create([
                'name' => $request->name,
                'airline_id' => $aircraft->airline_id,
                'aircraft_type_master_id' => $aircraft_master->id,
                'iata_name' => $request->iata,
                'icao' => $request->icao,
                'config_a' => $aircraft->config_a,
                'config_c' => $aircraft->config_c,
                'config_w' => $aircraft->config_w,
                'config_y' => $aircraft->config_y,
            ]);

            // If you want to assign this new parent to all old aircraft IDs:
            AircraftType::whereIn('id', $request->aircraft_type_id)->update(['parent' => $air->id]);
        }



        return response()->json(['message' => 'Data saved successfully']);
    }

    //    public function storeUploadAircraft(Request $request)
    //    {
    //
    //
    //
    //        // Validate if a file is uploaded
    //        $file = $request->file('file');
    //        if (!$file) {
    //            return response()->json(['error' => 'No file uploaded'], 400);
    //        }
    //
    //        $spreadsheet = IOFactory::load($file->getPathname());
    //        $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
    //
    ////        dd($sheetData);
    //
    //
    //        $aircraft = [];
    //        foreach ($sheetData as $key => $row) {
    //            if ($key == 1) {
    //                continue;  // Skip the header row
    //            }
    //
    //            $name = $row['A'];
    //            $iata = $row['C'];
    //            $icao = $row['B'];
    //            $subfleet = $row['D'];
    //            $aircraft_class = $row['E'];
    //            $body_type =  $row['F'];
    //            $hex_code = $row['G'];
    //            $aircraft_model = $row['H'];
    //            $aircraft_technical = $row['I'];
    //            $airline = $row['L'];
    //            $cabin_type = $row['N'];
    //            $cabin_configuration = $row['O'];
    //            $engine = $row['P'];
    //            $data_registered = $row['Q'];
    //            $msn = $row['R'];
    //            $acars = $row['S'];
    //            $adsb = $row['T'];
    //            $built = $row['U'];
    //            $wtc =  $row['V'];
    //            $approach_category = $row['W'];
    //
    //
    //
    //
    //            // Get Airline ID
    //            $airline_id = Airline::where('name', 'LIKE', "%{$airline}%")->value('id');
    //
    //            // Get Subfleet ID
    //            $subfleet_id = SubFleet::where('name', 'LIKE', "%{$subfleet}%")->value('id');
    //            if (!$subfleet_id) {
    //                $subfleet_id = SubFleet::create([
    //                    'name' => $subfleet,
    //                    'airline_id' => $airline_id,
    //                ])->id;
    //            }
    //
    //            // Get Engine ID
    //            $engine_id = Engine::where('name', 'LIKE', "%{$engine}%")->value('id');
    //            if (!$engine_id) {
    //                $engine_id = Engine::create([
    //                    'name' => $engine,
    //                ])->id;
    //            }
    //
    //            // Get the first letter of the aircraft code
    //            $getFirstLetter = substr($row['A'], 0, 1);
    //            $air_prefix_reg = DB::table('aircraft_registration_prefix')
    //                ->where('prefix', $getFirstLetter)
    //                ->value('id');
    //            if (!$air_prefix_reg) {
    //                $air_prefix_reg = DB::table('aircraft_registration_prefix')->insertGetId([
    //                    'prefix' => $getFirstLetter
    //                ]);
    //            }
    //
    //            // Master Aircraft Type
    //            $master_aircraft_id = MasterAircraftType::updateOrCreate(
    //                ['iata' => $iata], // Condition to find an existing record
    //                ['icao' => $icao]  // Fields to update or insert
    //            );
    //
    //            // Aircraft Type
    //
    //            // Get Flexi Config Value
    //            $flexi_config = stripos($cabin_type, 'fix') === 0 ? 1 : 0;
    //
    //            //  Configurations
    //            preg_match('/F(\d+)/', $cabin_configuration, $matchA);
    //            preg_match('/J(\d+)/', $cabin_configuration, $matchB);
    //            preg_match('/C(\d+)/', $cabin_configuration, $matchC);
    //            preg_match('/W(\d+)/', $cabin_configuration, $matchW);
    //            preg_match('/M(\d+)/', $cabin_configuration, $matchY);
    //
    //
    //            $config_a = $matchA[1] ?? 0;
    //            $config_c = $matchB[1] ?? $matchC[1] ?? 0;
    //            $config_w = $matchW[1] ?? 0;
    //            $config_y = $matchY[1] ?? 0;
    //
    //
    //
    ////            $aircraft_type = AircraftType::updateOrCreate(
    ////                ['iata_name' => $iata],
    ////                [
    ////                    'airline_id' => $airline_id,
    ////                    'aircraft_type_master_id' => $master_aircraft_id->id,
    ////                    'iata_name' => $iata,
    ////                    'icao' => $icao,
    ////                    'sub_fleet_id' => $subfleet_id,
    ////                    'flexi_config' => $flexi_config,
    ////                    'config_a' => $config_a,
    ////                    'config_c' => $config_c,
    ////                    'config_w' => $config_w,
    ////                    'config_y' => $config_y,
    ////                    'type'    =>  $body_type,
    ////                    'acars'   => $acars,
    ////                    'adsb'    => $adsb,
    ////                    'built'   => $built,
    ////                    'wtc'     => $wtc,
    ////                    'approach_category' => $approach_category,
    ////                    'A/C Class' => $aircraft_class,
    ////                    'A/C Model' => $aircraft_model,
    ////                    'A/C Technical' => $aircraft_technical,
    ////                    'data_registered' => $data_registered,
    ////                    'cabin_configuration' => $cabin_configuration,
    ////                ]
    ////            );
    //
    //            $aircraft_type = AircraftType::updateOrCreate(
    //                [
    //                    'iata_name' => $iata,
    //                    'airline_id' => $airline_id
    //                ],
    //                [
    //                    'aircraft_type_master_id' => $master_aircraft_id->id,
    //                    'icao' => $icao,
    //                    'flexi_config' => $flexi_config,
    //                    'config_a' => $config_a,
    //                    'config_c' => $config_c,
    //                    'config_w' => $config_w,
    //                    'config_y' => $config_y,
    //                    'type' => $body_type,
    //                    'acars' => $acars,
    //                    'adsb' => $adsb,
    //                    'built' => $built,
    //                    'wtc' => $wtc,
    //                    'approach_category' => $approach_category,
    //                    'aircraft_class' => $aircraft_class,
    //                    'aircraft_model' => $aircraft_model,
    //                    'aircraft_technical' => $aircraft_technical,
    //                    'data_registered' => $data_registered,
    //                    'cabin_configuration' => $cabin_configuration,
    //                ]
    //            );
    //
    //
    //
    //            // Aircraft Registration
    //
    //
    //            $mvt_name = str_replace('-', '', $name);
    //
    //
    //
    //            Aircraft::updateOrCreate(
    //                ['name' => $name,
    //                'airline_id' => $airline_id
    //
    //                ], // Search condition (Use a unique field like 'name' or 'hex_code')
    //                [
    //                    'prefix_id' => $air_prefix_reg,
    //                    'name' => $name,
    //                    'iata_code' => $iata,
    //                    'icao_code' => $icao,
    //                    'airline_id' => $airline_id,
    //                    'mvt_name' => $mvt_name,
    //                    'hex_code' =>  $hex_code,
    //                    'aircraft_type_id' => $aircraft_type->id,
    //                    'engine_id' => $engine_id,
    //                    'flexi_config' => $flexi_config,
    //                    'config_a' => $config_a,
    //                    'config_c' => $config_c,
    //                    'config_w' => $config_w,
    //                    'config_y' => $config_y,
    //                    'msn'     => $msn,
    //                    'type'    =>  $body_type,
    //                    'acars'   => $acars,
    //                    'adsb'    => $adsb,
    //                    'built'   => $built,
    //                    'wtc'     => $wtc,
    //                    'approach_category' => $approach_category,
    //                    'A/C Class' => $aircraft_class,
    //                    'A/C Model' => $aircraft_model,
    //                    'A/C Technical' => $aircraft_technical,
    //                    'data_registered' => $data_registered,
    //                    'cabin_configuration' => $cabin_configuration,
    //                    'airframe_status' => 1,
    //                    'body_type' => $body_type,
    //                ]
    //            );
    //            $aircraft[] = [
    //                'name' => $name ?? '',
    //                'iata' => $iata ?? '',
    //                'icao' => $icao ?? '',
    //                'subfleet' => $subfleet ?? '',
    //                'aircraft_class' => $aircraft_class ?? '',
    //                'body_type' => $body_type ?? '',
    //                'hex_code' => $hex_code ?? '',
    //                'aircraft_model' => $aircraft_model ?? '',
    //                'aircraft_technical' => $aircraft_technical ?? '',
    //                'airline' => $airline ?? '',
    //                'cabin_type' => $cabin_type ?? '',
    //                'cabin_configuration' => $cabin_configuration ?? '',
    //                'engine' => $engine ?? '',
    //                'data_registered' => $data_registered ?? '',
    //                'msn' => $msn ?? '',
    //                'acars' => $acars ?? '',
    //                'adsb' => $adsb ?? '',
    //                'built' => $built ?? '',
    //                'wtc' => $wtc ?? '',
    //                'approach_category' => $approach_category ?? '',
    //            ];
    //        }
    //
    //        return response()->json(['data' => $aircraft]);
    //
    //
    //    }


    //    public function addCapacityFromFlight(Request $request){
    //
    //        $airlines = Airline::all();
    //
    //        foreach($airlines as $airline) {
    //            $aircrafts = Aircraft::where('airline_id', $airline->id)->get();
    ////            dd($aircrafts);
    //            foreach ($aircrafts as $aircraft) {
    //                $flights = Flight::where('aircraft_id', $aircraft->id)
    //                    ->where('status', 'Active')
    //                    ->orderBy('created_at', 'desc')
    //                    ->get();
    //
    //                if ($flights->isEmpty()) {
    //                    continue; // Skip if no flights found for this aircraft
    //                }
    //
    //                foreach($flights as $flight) {
    //
    //                    $aircraft = Aircraft::find($flight->aircraft_id);
    //                    if (!$aircraft) {
    //                        continue; // Skip if aircraft not found
    //                    }
    //
    //                    preg_match('/F(\d+)/', $flight->capacity_f, $matchA);
    //                    preg_match('/J(\d+)/', $flight->capacity_j, $matchB);
    //                    preg_match('/C(\d+)/', $flight->capacity_c, $matchC);
    //                    preg_match('/W(\d+)/', $flight->capacity_w, $matchW);
    //                    preg_match('/M(\d+)/', $flight->capacity_m, $matchM);
    //                    preg_match('/Y(\d+)/', $flight->capacity_y, $matchy);
    //
    //                    $config_a = $matchA[1] ?? 0;
    //                    $config_c = $matchB[1] ?? $matchC[1] ?? 0;
    //                    $config_w = $matchW[1] ?? 0;
    //                    $config_y = $matchy[1] ?? $matchM[1] ?? 0;
    //
    //                    // Update the aircraft's configuration
    //                    $aircraft->config_a = $config_a;
    //                    $aircraft->config_c = $config_c;
    //                    $aircraft->config_w = $config_w;
    //                    $aircraft->config_y = $config_y;
    //                    $aircraft->save();
    //
    //                }
    //
    //
    //
    //
    //            }
    //        }
    //    }

    public function addCapacityFromFlight(Request $request)
    {
        $airlines = Airline::all();

        foreach ($airlines as $airline) {
            $aircrafts = Aircraft::where('airline_id', $airline->id)->get();

            foreach ($aircrafts as $aircraft) {
                $flight = Flight::where('aircraft_id', $aircraft->id)
                    ->where('status', 'Active')
                    ->orderBy('id', 'desc')
                    ->where(function ($query) {
                        $query->orWhereNotNull('capacity_f')
                            ->orWhereNotNull('capacity_j')
                            ->orWhereNotNull('capacity_c')
                            ->orWhereNotNull('capacity_w')
                            ->orWhereNotNull('capacity_m')
                            ->orWhereNotNull('capacity_y');
                    })
                    ->first();



                if (!$flight) {
                    continue;
                }

                preg_match('/F(\d+)/', $flight->capacity_f ?? '', $matchA);
                preg_match('/J(\d+)/', $flight->capacity_j ?? '', $matchB);
                preg_match('/C(\d+)/', $flight->capacity_c ?? '', $matchC);
                preg_match('/W(\d+)/', $flight->capacity_w ?? '', $matchW);
                preg_match('/M(\d+)/', $flight->capacity_m ?? '', $matchM);
                preg_match('/Y(\d+)/', $flight->capacity_y ?? '', $matchY);

                $aircraft->config_a = $matchA[1] ?? '';
                $aircraft->config_c = $matchB[1] ?? $matchC[1] ?? '';
                $aircraft->config_w = $matchW[1] ?? '';
                $aircraft->config_y = $matchY[1] ?? $matchM[1] ?? '';

                $aircraft->save();
            }
        }

        return response()->json(['message' => 'Aircraft capacity updated successfully.']);
    }
}
