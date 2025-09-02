<?php

namespace App\Http\Controllers;

use App\Models\Admin\Aircraft;
use App\Models\Admin\Engine;
use App\Models\Admin\OtherOperator;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use App\Models\Admin\MasterAircraftType;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use App\Models\Admin\SubFleet;
use App\Models\AirlineSetting;
use App\Models\AirlineCabin;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class AircraftTypeController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {
        $this->employeePermissionService =  new EmployeePermissionService();
    }

    /**
     * Display a listing of the resource.
     */
    //    public function index(Request $request)
    //    {
    //
    //
    //        if ($request->ajax()) {
    //            $data = AircraftType::with([
    //                'aircraft' => function ($query) {
    //                    $query->select('id', 'aircraft_type_id', 'flexi_config');
    //                }
    //            ])->orderBy('id', 'DESC')->get();
    //            return DataTables::of($data)
    //                ->addIndexColumn()
    //                ->editColumn('iata', function ($row) {
    //                    return $row->iata_name ?: '-';
    //                })
    //                ->editColumn('icao', function ($row) {
    //                    $icao = $row->icao;
    //
    //                    if (!$icao) {
    //                        return '-';
    //                    }
    //
    //                    $skybraryUrl = 'https://skybrary.aero/aircraft/' . urlencode($icao);
    //                    $eurocontrolUrl = 'https://contentzone.eurocontrol.int/aircraftperformance/details.aspx?ICAO=' . $icao;
    //
    //                    return '<p class="w-30px mb-0 d-inline-flex"> '.$icao .'</p>
    //                        <a href="' . $skybraryUrl . '" target="_blank" title="View on Skybrary" style="margin-left: 8px; margin-right: 6px;">
    //                            <i class="fas fa-plane-departure text-success"></i>
    //                        </a>
    //                        <a href="' . $eurocontrolUrl . '" target="_blank" title="View on Eurocontrol">
    //                            <i class="fas fa-tachometer-alt text-primary"></i>
    //                        </a>
    //                    ';
    //                })
    //                ->addColumn('airline', function ($row) {
    //                    $airline = "-";
    //                    if (!empty($row->airline)) {
    //                        $airline = '<a href="' . route('admin.airline-list.index', ['id' => $row->airline->id]) . '" target="_blank">' . $row->airline->name . '</a>';
    //                    }
    //                    return $airline;
    //                })
    //                ->addColumn('airline_iata', function ($row) {
    //                    $airline_iata = "-";
    //                    if (!empty($row->airline)) {
    //                        $airline_iata = '<a href="' . route('admin.airline-list.index', ['id' => $row->airline->id]) . '" target="_blank">' . ($row->airline->iata ?? '-') . '</a>';
    //                    }
    //                    return $airline_iata;
    //                })
    //                ->addColumn('airline_icao', function ($row) {
    //                    $airline_icao = "-";
    //                    if (!empty($row->airline)) {
    //                        $airline_icao = '<a href="' . route('admin.airline-list.index', ['id' => $row->airline->id]) . '" target="_blank">' . ($row->airline->icao ?? '-') . '</a>';
    //                    }
    //                    return $airline_icao;
    //                })
    //
    //                ->addColumn('count', function ($row) {
    //                    $count = Aircraft::where('aircraft_type_id', $row->id)->count();
    //                    return $count;
    //                })
    //
    //                ->addColumn('body_type', function ($row) {
    //                    return $row->body_type ?: '-';
    //                })
    //
    //                ->addColumn('flexi_config', function ($row) {
    //                    return $row->aircraft->contains('flexi_config', 1) ? 1 : 0;
    //                })
    //
    //                ->addColumn('action', function ($row) {
    //                    $canEdit = \Auth::user()->can('Aircraft Type Edit');
    //                    $canDelete = \Auth::user()->can('Aircraft Type Delete');
    //
    //
    //                    $buttons = '';
    //                    if ($canEdit) {
    //                        $buttons .= '<button id="editBtn_' . $row->id .
    //                            '" class="w-45px rounded-start editBtn" onclick="editAircraftType(' .
    //                            $row->id . ')">Edit</button>';
    //                    }
    //
    //                    if ($canDelete) {
    //                        $buttons .= '<button id="deleteBtn_' . $row->id .
    //                            '" class="w-45px rounded-end deleteBtn delAircraftBtn " data-id="' . $row->id .
    //                            '">Delete</button>';
    //                    }
    //
    //
    //                    return $buttons ?: '-';
    //                })
    //                ->rawColumns(['airline','icao', 'airline_iata', 'airline_icao', 'body_type', 'action'])
    //                ->make(true);
    //        }
    //
    //        $airlines = Airline::select('id', 'name', 'iata', 'icao')->orderBy('name','asc')->get();
    //        $master_aircraft_types = MasterAircraftType::select('id', 'name', 'iata', 'icao')->get();
    //        $sub_fleets = SubFleet::select('id', 'name')->get();
    //        $canEdit = \Auth::user()->can('Aircraft Type Edit');
    //        $canDelete = \Auth::user()->can('Aircraft Type Delete');
    //
    //
    //        $data = [
    //            'airlines' => $airlines,
    //            'master_aircraft_types' => $master_aircraft_types,
    //            'sub_fleets' => $sub_fleets,
    //            'canEdit' => $canEdit,
    //            'canDelete' => $canDelete,
    //        ];
    //
    //        return view('pages.apps.aircraft-type.index', $data);
    //    }

    public function index(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        if ($request->ajax()) {
            $user = \Auth::user();
            $canEdit = $user->can('Aircraft Type Edit');
            $canDelete = $user->can('Aircraft Type Delete');

            // Save User Page Activity
            $module = Module::where('name', 'Aircraft Type')->first();


            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path(),
            ]);


            /*$data = AircraftType::with([
                'aircraft:id,aircraft_type_id,flexi_config',
                'airline:id,name,iata,icao',
            ])
                ->withCount('aircraft')
                ->get();*/

            $data = AircraftType::whereIn('airline_id',$AuthEmployeeAirlineIds)->with([
                'aircraft:id,aircraft_type_id,flexi_config',
                'airline:id,name,iata,icao',
                'airline.setting.cabins:id,airline_setting_id,cabin_type,symbol'
            ])
                ->select('aircraft_types.*')
                ->where('aircraft_types.parent', 0)
                // ->where('aircraft_types.airline_id', $id)
                ->addSelect([
                    'count' => function ($q) {
                        $q->selectRaw('COUNT(*)')
                            ->from('aircraft')
                            ->whereNull('deleted_at')
                            // ->where('airline_id', $id)
                            ->whereIn('aircraft_type_id', function ($sub) {
                                $sub->select('id')
                                    ->from('aircraft_types as at2')
                                    ->whereColumn('at2.parent', 'aircraft_types.id')
                                    ->orWhereColumn('at2.id', 'aircraft_types.id');
                            });
                    }
                ])
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()


                ->editColumn('name', function ($row) {
                    return '<a href="' . route('admin.aircraft.registrations.byType', $row->id) . '" class="aircraft-detail-link" target="_blank">' . ($row->name ?: '-') . '</a>';
                })
                ->editColumn('iata', function ($row) {
                    return '<a href="' . route('admin.aircraft.registrations.byType', $row->id) . '" class="aircraft-detail-link" target="_blank">' . ($row->iata_name ?: '-') . '</a>';
                })
                ->editColumn('icao', function ($row) {
                    $icao = $row->icao ?: '-';

                    if ($icao === '-') {
                        return $icao;
                    }

                    $url = route('admin.aircraft.registrations.byType', $row->id);


                    return '
                         <div class="d-flex align-items-center">
                            <a href="' . $url . '" class="aircraft-detail-link fw-bold me-3"  target="_blank">
                                ' . $icao . '
                            </a>

                        </div>
                       ';
                })

                ->addColumn('airline', function ($row) {
                    return $row->airline
                        ? '<a href="' . route('admin.airline-list.index', ['id' => $row->airline->id]) . '" target="_blank">' . e($row->airline->name) . '</a>'
                        : '-';
                })

                ->addColumn(
                    'airline_iata',
                    fn($row) =>
                    $row->airline
                        ? '<a href="' . route('admin.airline-list.index', ['id' => $row->airline->id]) . '" target="_blank">' . ($row->airline->iata ?: '-') . '</a>'
                        : '-'
                )

                ->addColumn(
                    'airline_icao',
                    fn($row) =>
                    $row->airline
                        ? '<a href="' . route('admin.airline-list.index', ['id' => $row->airline->id]) . '" target="_blank">' . ($row->airline->icao ?: '-') . '</a>'
                        : '-'
                )

                ->addColumn('performance_data', function ($row) {
                    $icao = $row->icao;

                    if (!$icao) {
                        return '-';
                    }

                    $skybraryUrl = 'https://skybrary.aero/aircraft/' . urlencode($icao);
                    $eurocontrolUrl = 'https://contentzone.eurocontrol.int/aircraftperformance/details.aspx?ICAO=' . $icao;

                    return '
                        <a href="' . $skybraryUrl . '" target="_blank" title="View on Skybrary" style="margin-left: 8px; margin-right: 6px;">
                            <i class="fas fa-plane-departure text-success"></i>
                        </a>
                        <a href="' . $eurocontrolUrl . '" target="_blank" title="View on Eurocontrol">
                            <i class="fas fa-tachometer-alt text-primary"></i>
                        </a>
                    ';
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



                ->addColumn('count', fn($row) => $row->count)

                ->addColumn('body_type', fn($row) => $row->body_type ?: '-')

                ->addColumn(
                    'flexi_config',
                    fn($row) =>
                    $row->aircraft->contains('flexi_config', 1) ? 1 : 0
                )

                ->addColumn('action', function ($row) use ($canEdit, $canDelete) {
                    $buttons = '';
                    if ($canEdit) {
                        $buttons .= '<button id="editBtn_' . $row->id .
                            '" class="w-45px rounded-start editBtn" onclick="editAircraftType(' .
                            $row->id . ')">Edit</button>';
                    }

                    if ($canDelete) {
                        $buttons .= '<button id="deleteBtn_' . $row->id .
                            '" class="w-45px rounded-end deleteBtn delAircraftBtn" data-id="' . $row->id .
                            '">Delete</button>';
                    }

                    return $buttons ?: '-';
                })

                ->rawColumns(['airline', 'name', 'iata', 'icao', 'airline_iata', 'airline_icao', 'body_type', 'performance_data', 'action'])
                ->make(true);
        }

        // Static page load
        $data = [
            'airlines' => Airline::whereIn('id',$AuthEmployeeAirlineIds)->select('id', 'name', 'iata', 'icao')->orderBy('name', 'asc')->get(),
            'master_aircraft_types' => MasterAircraftType::select('id', 'name', 'iata', 'icao')->get(),
            'sub_fleets' => SubFleet::select('id', 'name')->get(),
            'canEdit' => \Auth::user()->can('Aircraft Type Edit'),
            'canDelete' => \Auth::user()->can('Aircraft Type Delete'),
        ];

        return view('pages.apps.aircraft-type.index', $data);
    }

    public function updateConfigValue(Request $request) {


        if ($request->value == '-') {
            return;
        }

        $aircraftType = AircraftType::findOrFail($request->id);
        $aircraftType->{$request->column} = $request->value;
        $aircraftType->save();

        Flasher::addSuccess('Data updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);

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

    public function airlineSubFleets(Request $request)
    {
        //        dd($request->all());

        // Get SubFleet based on airline_id
        $edit_id = "";
        $ac = AircraftType::select('sub_fleet_id')->where('id', $request->edit_id)->first();
        if (!empty($ac)) {
            $edit_id = $ac->sub_fleet_id;
        }
        $sub_fleets = SubFleet::where('airline_id', $request->airline_id)->get();
        $response = "<option selected disabled value=''>Select Sub Fleet</option>";
        if (isset($sub_fleets) && count($sub_fleets) > 0) {
            foreach ($sub_fleets as $key => $sub_fleet) {
                $sltd = "";
                if ($edit_id == $sub_fleet->id) {
                    $sltd = "selected";
                }
                $response .= "<option $sltd value='" . $sub_fleet->id . "'>" . $sub_fleet->name . "</option>";
            }
        }

        // Get Airline Cabin Configurations
        $airlineSetting = AirlineSetting::where('airline_id', $request->airline_id)->pluck('id');

        $airlineCabins = AirlineCabin::whereIn('airline_setting_id', $airlineSetting)->get();
        //        dd($airlineCabins);


        return $response;
    }



    public function subFleetSave(Request $request)
    {
        $sf = SubFleet::create([
            'airline_id' => $request->airline_id,
            'name' => $request->sub_fleet_name,
            'created_by' => auth()->user()->id ?? 0,
        ]);

        $sub_fleets = SubFleet::where('airline_id', $request->airline_id)->get();
        $options = "<option selected disabled value=''>Select Sub Fleet</option>";

        foreach ($sub_fleets as $sub_fleet) {
            $selected = $sf->id == $sub_fleet->id ? 'selected' : '';
            $options .= "<option $selected value='{$sub_fleet->id}'>{$sub_fleet->name}</option>";
        }
        Flasher::addSuccess('Sub Fleet created successfully.');


        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
            'options' => $options
        ]);
    }


    public function save(Request $request)
    {


        try {
            $validatedData = $request->validate([
                'airline_id' => 'required',
                'aircraft_type_master_id' => 'required',
                'name' => 'required|string',
                'iata' => 'required|string',
                'icao' => 'required|string',
            ]);




            $aircraft_type = new AircraftType();
            $aircraft_type->name = $request->name;
            $aircraft_type->airline_id = $request->airline_id;
            $aircraft_type->aircraft_type_master_id = $request->aircraft_type_master_id;
            $aircraft_type->iata_name = $request->iata;
            $aircraft_type->icao = $request->icao;
            $aircraft_type->sub_fleet_id = $request->sub_fleet_id;
            $aircraft_type->min_ccm = $request->ccmMin;
            $aircraft_type->policy_ccm = $request->ccmPolicy;
            $aircraft_type->min_fcm = $request->fcmMin;
            $aircraft_type->policy_fcm = $request->fcmPolicy;
            $aircraft_type->crew = $request->crew;
            $aircraft_type->passenger = $request->passenger;
            $aircraft_type->speed = $request->speed;
            $aircraft_type->ceiling = $request->ceiling;
            $aircraft_type->range = $request->range;
            $aircraft_type->mtow = $request->mtow;
            $aircraft_type->landing_weight = $request->landing_weight;

            $config = $request->config;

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

            if ($config) {
                foreach ($config as $item) {
                    if (isset($item['type'], $item['value']) && isset($typeMap[$item['type']])) {
                        $field = $typeMap[$item['type']];
                        $configValues[$field] = $item['value'];
                    }
                }

                $aircraft_type->config_a = $configValues['config_a'];
                $aircraft_type->config_c = $configValues['config_c'];
                $aircraft_type->config_w = $configValues['config_w'];
                $aircraft_type->config_y = $configValues['config_y'];
            } else {
                $aircraft_type->config_a = $request->f;
                $aircraft_type->config_c = $request->c;
                $aircraft_type->config_w = $request->w;
                $aircraft_type->config_y = $request->y;
            }


            $aircraft_type->save();

            $sub_fleet = SubFleet::create([
                'airline_id' => $request->airline_id,
                'name' => $request->sub_fleet_name,
                'created_by' => auth()->user()->id ?? 0,
            ]);

            AircraftType::where('id', $aircraft_type->id)->update(['sub_fleet_id' => $sub_fleet->id]);

            Flasher::addSuccess('Aircraft type created');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    public function edit($id)
    {
        try {
            $aircraft_type = AircraftType::findOrFail($id);

            $config = [
                'first class' => $aircraft_type->config_a,
                'business class' => $aircraft_type->config_c,
                'premium economy' => $aircraft_type->config_w,
                'economy class' => $aircraft_type->config_y,
            ];

            return response()->json([
                'id' => $aircraft_type->id,
                'name' => $aircraft_type->name,
                'airline_id' => $aircraft_type->airline_id,
                'aircraft_type_master_id' => $aircraft_type->aircraft_type_master_id,
                'iata_name' => $aircraft_type->iata_name,
                'icao' => $aircraft_type->icao,
                'config_a' => $aircraft_type->config_a,
                'config_c' => $aircraft_type->config_c,
                'config_w' => $aircraft_type->config_w,
                'config_y' => $aircraft_type->config_y,
                'config' => $config,
                'min_fcm' => $aircraft_type->min_fcm,
                'policy_fcm' => $aircraft_type->policy_fcm,
                'min_ccm' => $aircraft_type->min_ccm,
                'policy_ccm' => $aircraft_type->policy_ccm,
                'crew' => $aircraft_type->crew,
                'passenger' => $aircraft_type->passenger,
                'speed' => $aircraft_type->speed,
                'ceiling' => $aircraft_type->ceiling,
                'range' => $aircraft_type->range,
                'mtow' => $aircraft_type->mtow,
                'landing_weight' => $aircraft_type->landing_weight,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aircraft type not found'], 404);
        }
    }

    public function update(Request $request, $id)
    {


        $aircraft_type = AircraftType::findOrFail($id);
        $aircraft_type->name = $request->name;
        $aircraft_type->airline_id = $request->airline_id;
        $aircraft_type->aircraft_type_master_id = $request->aircraft_type_master_id;
        $aircraft_type->iata_name = $request->iata;
        $aircraft_type->icao = $request->icao;
        $aircraft_type->sub_fleet_id = $request->sub_fleet_id;

        $aircraft_type->min_ccm = $request->ccmMin;
        $aircraft_type->policy_ccm = $request->ccmPolicy;
        $aircraft_type->min_fcm = $request->fcmMin;
        $aircraft_type->policy_fcm = $request->fcmPolicy;
        $aircraft_type->crew = $request->crew;
        $aircraft_type->passenger = $request->passenger;
        $aircraft_type->speed = $request->speed;
        $aircraft_type->ceiling = $request->ceiling;
        $aircraft_type->range = $request->range;
        $aircraft_type->mtow = $request->mtow;
        $aircraft_type->landing_weight = $request->landing_weight;

        $config = $request->config;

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

        if ($config) {
            foreach ($config as $item) {
                if (isset($item['type'], $item['value']) && isset($typeMap[$item['type']])) {
                    $field = $typeMap[$item['type']];
                    $configValues[$field] = $item['value'];
                }
            }

            $aircraft_type->config_a = $configValues['config_a'];
            $aircraft_type->config_c = $configValues['config_c'];
            $aircraft_type->config_w = $configValues['config_w'];
            $aircraft_type->config_y = $configValues['config_y'];
        } else {
            $aircraft_type->config_a = $request->f;
            $aircraft_type->config_c = $request->c;
            $aircraft_type->config_w = $request->w;
            $aircraft_type->config_y = $request->y;
        }


        $aircraft_type->save();


        if ($request->sub_fleet_id == null) {
            $sub_fleet = SubFleet::create([
                'airline_id' => $request->airline_id,
                'name' => $request->sub_fleet_name,
                'created_by' => auth()->user()->id ?? 0,
            ]);
            AircraftType::where('id', $aircraft_type->id)->update(['sub_fleet_id' => $sub_fleet->id]);
        } else {
            $subfleet = SubFleet::findOrFail($request->sub_fleet_id);
            $subfleetname = $request->sub_fleet_name;
            if ($subfleetname == null) {
                $subfleet->name = $subfleet->name;
            } else {
                $subfleet->name = $subfleetname;
            }
            $subfleet->save();
        }

        //        AircraftType::where('id',$aircraft_type->id)->update(['sub_fleet_id' => $sub_fleet->id]);

        Flasher::addSuccess('Aircraft type updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }

    public function delete(Request $request, $id)
    {
        try {
            $aircraftType = AircraftType::findOrFail($id);
            $aircraftType->delete();

            Flasher::addSuccess('Aircraft Type deleted');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        } catch (\Exception $e) {
            Flasher::addError('Erorr occur');
            $response = [
                'flasher' => Flasher::render(),
                'success' => false,
            ];
            return response()->json($response);
        }
    }

    // Controller method for aircraft by type
    public function showAircraftByType(Request $request, $type_id)
    {

        $airlines = Airline::orderBy('name', 'asc')->get();
        $engines = Engine::paginate(10);
        $other_operators = OtherOperator::all();

        $aircraftType = AircraftType::findOrFail($type_id);
        return view(
            'pages.apps.aircraft_registration.byType_aircraft_reg',
            compact('aircraftType', 'airlines', 'other_operators', 'engines')
        );
    }

    public function showAircraftReg($id)
    {
        $ids = AircraftType::where('id', $id)
            ->orWhere('parent', $id)
            ->pluck('id');

        $data = Aircraft::with([
            'airline:id,name,iata,icao',
            'aircraft_type.sub_fleet',
            'engine:id,name'
        ])
            ->select(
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
            )
            ->whereIn('aircraft_type_id', $ids)
            ->whereNull('type')
            ->orderBy('id', 'desc')
            ->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('id', function ($row) {
                return $row->id;
            })

            ->addColumn('aircraft_name', function ($row) {
                return $row->aircraft_type->name ?? '-';
            })

            ->editColumn('iata', function ($row) {
                if ($row->aircraft_type) {
                    return $row->aircraft_type->iata_name;
                } else {
                    return '-';
                }
            })

            ->editColumn('icao', function ($row) {
                $icao = optional($row->aircraft_type)->icao;

                if (!$icao) {
                    return '-';
                }

                return '<p class="w-35px mb-0 d-inline-flex"> ' . $icao . '</p>

                ';
            })


            ->addColumn('airline_name', function ($row) {
                $airline_name =  "-";
                if ($row->airline) {
                    $airline_name = $row->airline->name;
                    $link = route('admin.airline-list.index', ['id' => $row->airline->id]);
                }
                return $airline_name;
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
            ->addColumn('body_type', function ($row) {
                return $row->body_type ? $row->body_type : '';
            })
            ->rawColumns(['icao', 'aircraft_name'])
            ->make(true);
    }

    public function updateConfig(Request $request)
    {

        $aircraft = Aircraft::find($request->id);
        $aircraft->{$request->key} = $request->value;
        $aircraft->save();

        Flasher::addSuccess('Configuration updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }
}
